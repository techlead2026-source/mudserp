<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');

if ($val == 1) {
    $menu_active = 'activity_logs';

    if (!isset($conn) || !($conn instanceof mysqli)) {
        die('Database connection is not available.');
    }

    if (!function_exists('erp_activity_escape')) {
        function erp_activity_escape($value)
        {
            return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
        }
    }

    if (!function_exists('erp_activity_identifier')) {
        function erp_activity_identifier($value)
        {
            return preg_match('/^[A-Za-z0-9_]+$/', $value) ? '`' . $value . '`' : '';
        }
    }

    if (!function_exists('erp_activity_label')) {
        function erp_activity_label($value)
        {
            return ucwords(str_replace('_', ' ', $value));
        }
    }

    if (!function_exists('erp_activity_excel_value')) {
        function erp_activity_excel_value($value)
        {
            $value = (string)$value;
            if ($value !== '' && preg_match('/^[=+@-]/', $value)) {
                $value = "'" . $value;
            }
            return erp_activity_escape($value);
        }
    }

    if (!function_exists('erp_activity_log_value')) {
        function erp_activity_log_value($row, $column)
        {
            if (
                $column === 'last_status' &&
                trim((string)(isset($row['last_status']) ? $row['last_status'] : '')) === '' &&
                isset($row['fallback_last_status'])
            ) {
                return $row['fallback_last_status'];
            }

            return isset($row[$column]) ? $row[$column] : '';
        }
    }

    /* Read the available log columns so the page can show all fields in this table. */
    $logColumns = array();
    $columnResult = mysqli_query($conn, "SHOW COLUMNS FROM `stage_status_log`");
    if (!$columnResult) {
        die('Unable to read stage_status_log columns: ' . erp_activity_escape(mysqli_error($conn)));
    }
    while ($columnRow = mysqli_fetch_assoc($columnResult)) {
        $logColumns[] = $columnRow['Field'];
    }

    $supportColumns = array();
    $supportColumnResult = mysqli_query($conn, "SHOW COLUMNS FROM `support_tktdetails`");
    if (!$supportColumnResult) {
        die('Unable to read support_tktdetails columns: ' . erp_activity_escape(mysqli_error($conn)));
    }
    while ($columnRow = mysqli_fetch_assoc($supportColumnResult)) {
        $supportColumns[] = $columnRow['Field'];
    }

    /* User table fields for the active-user dropdown. */
    $userTableColumns = array();
    $userTableColumnResult = mysqli_query($conn, "SHOW COLUMNS FROM `user`");
    if (!$userTableColumnResult) {
        die('Unable to read user table columns: ' . erp_activity_escape(mysqli_error($conn)));
    }
    while ($columnRow = mysqli_fetch_assoc($userTableColumnResult)) {
        $userTableColumns[] = $columnRow['Field'];
    }

    $supportTicketColumn = in_array('tktid', $supportColumns, true) ? 'tktid' :
        (in_array('tkt_id', $supportColumns, true) ? 'tkt_id' : '');

    if ($supportTicketColumn == '' || !in_array('cust_id', $supportColumns, true)) {
        die('Required ticket/customer columns were not found in support_tktdetails.');
    }

    $dateCandidates = array('created_at', 'created_on', 'activity_date', 'log_date', 'date_time', 'datetime', 'last_update', 'current_updated', 'cruent_updated', 'last_updated', 'updated_date', 'date', 'timestamp');
    $dateColumn = '';
    foreach ($dateCandidates as $candidate) {
        if (in_array($candidate, $logColumns, true)) {
            $dateColumn = $candidate;
            break;
        }
    }
	
    $dateColumn = 'cruent_updated';

    $userCandidates = array('user_name', 'userid', 'user_id', 'changed_by', 'created_by', 'add_by', 'updated_by', 'user');
    $userColumn = '';
    foreach ($userCandidates as $candidate) {
        if (in_array($candidate, $logColumns, true)) {
            $userColumn = $candidate;
            break;
        }
    }

    /* Load active users from this company. Use userid as the dropdown value. */
    $userConditions = array();
    $userConditions[] = "user_status='active'";
    if (in_array('company_id', $userTableColumns, true)) {
        $userConditions[] = "company_id='" . (int)$_SESSION['company_id'] . "'";
    } elseif (in_array('company', $userTableColumns, true)) {
        $sessionCompany = isset($_SESSION['company']) ? $_SESSION['company'] : '';
        $userConditions[] = "company='" . mysqli_real_escape_string($conn, $sessionCompany) . "'";
    } else {
        die('Company field was not found in the user table.');
    }

    $userListSql = "SELECT userid, display_username FROM `user` WHERE " .
        implode(' AND ', $userConditions) . " ORDER BY display_username ASC";
    $userListResult = mysqli_query($conn, $userListSql);
    if (!$userListResult) {
        die('Unable to load active users: ' . erp_activity_escape(mysqli_error($conn)));
    }
    $activeUsers = array();
    while ($activeUser = mysqli_fetch_assoc($userListResult)) {
        $activeUsers[] = $activeUser;
    }

    $preferredLogColumns = array(
        'created_by', 'stage_number', 'last_status',
        'cruent_status', 'current_status', 'cruent_updated', 'current_updated',
        'comment', 'status_type'
    );
    $displayLogColumns = array_values(array_unique(array_merge(
        array_intersect($preferredLogColumns, $logColumns),
        array_diff($logColumns, array('id', 'ticket_id','last_update','next_follow_date','new_del_date','stage_master_status_id',))
    )));
    $activityColumnLabels = array(
        'cruent_status' => 'To Status', 'current_status' => 'To Status',
        'cruent_updated' => 'Updated At', 'current_updated' => 'Updated At'
    );
    $activityStatusTypes = array(0 => 'Original', 1 => 'Reversed');

    $conditions = array();
    $companyId = isset($_SESSION['company_id']) ? (int)$_SESSION['company_id'] : 0;
    if ($companyId > 0 && in_array('company_id', $logColumns, true)) {
        $conditions[] = 'sslt.`company_id`=' . $companyId;
    } elseif ($companyId > 0 && in_array('company_id', $supportColumns, true)) {
        $conditions[] = 't.`company_id`=' . $companyId;
    }

    $fromDate = isset($_GET['from_date']) ? trim($_GET['from_date']) : '';
    $toDate = isset($_GET['to_date']) ? trim($_GET['to_date']) : '';
    $userSearch = isset($_GET['activity_user']) ? trim($_GET['activity_user']) : '';

    if ($dateColumn != '') {
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $fromDate)) {
            $conditions[] = 'DATE(sslt.' . erp_activity_identifier($dateColumn) . ") >= '" . mysqli_real_escape_string($conn, $fromDate) . "'";
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $toDate)) {
            $conditions[] = 'DATE(sslt.' . erp_activity_identifier($dateColumn) . ") <= '" . mysqli_real_escape_string($conn, $toDate) . "'";
        }
    }

    if ($userColumn != '' && $userSearch != '') {
        $conditions[] = 'CAST(sslt.' . erp_activity_identifier($userColumn) . " AS CHAR) LIKE '%" . mysqli_real_escape_string($conn, $userSearch) . "%'";
    }

    $whereSql = php8_count($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
    $joinSql = ' FROM `stage_status_log` sslt'
        . ' LEFT JOIN `support_tktdetails` t ON t.' . erp_activity_identifier($supportTicketColumn) . '=sslt.`ticket_id`'
        . ' LEFT JOIN `customer` c ON c.`email`=t.`cust_id`';

    $orderColumn = in_array('id', $logColumns, true) ? 'sslt.`id`' :
        ($dateColumn != '' ? 'sslt.' . erp_activity_identifier($dateColumn) : 'sslt.`ticket_id`');

    $isDownload = isset($_GET['download']) && $_GET['download'] == '1';
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) {
        $page = 1;
    }
    $pageSize = 50;
    $offset = ($page - 1) * $pageSize;

    $supportTicketSqlColumn = erp_activity_identifier($supportTicketColumn);
    if (in_array('sub_ticket', $supportColumns, true)) {
        $displayTicketIdSql = "CASE
            WHEN TRIM(COALESCE(t.`sub_ticket`, '')) = 'A'
                THEN CONCAT(t." . $supportTicketSqlColumn . ", t.`sub_ticket`)
            WHEN TRIM(COALESCE(t.`sub_ticket`, '')) = ''
                THEN t." . $supportTicketSqlColumn . "
            ELSE t.`sub_ticket`
        END";
    } else {
        $displayTicketIdSql = 't.' . $supportTicketSqlColumn;
    }

    $lastStatusFallbackSql = '';
    if (
        in_array('last_status', $logColumns, true) &&
        in_array('cruent_status', $logColumns, true) &&
        in_array('ticket_id', $logColumns, true) &&
        in_array('stage_number', $logColumns, true) &&
        in_array('id', $logColumns, true)
    ) {
        $lastStatusFallbackSql = ", (
            SELECT previous_log.`cruent_status`
            FROM `stage_status_log` previous_log
            WHERE previous_log.`ticket_id` = sslt.`ticket_id`
              AND previous_log.`stage_number` = sslt.`stage_number`
              AND previous_log.`id` < sslt.`id`
            ORDER BY previous_log.`id` DESC
            LIMIT 1
        ) AS `fallback_last_status`";
    }

    $selectSql = 'SELECT sslt.*, c.`name` AS `customer_name`, ' .
        $displayTicketIdSql . ' AS `display_ticket_id`' . $lastStatusFallbackSql . $joinSql . ' ' . $whereSql
        . ' ORDER BY ' . $orderColumn . ' DESC';

    if (!$isDownload) {
        $countSql = 'SELECT COUNT(*) AS total_rows' . $joinSql . ' ' . $whereSql;
        $countResult = mysqli_query($conn, $countSql);
        if (!$countResult) {
            die('Unable to count activity logs: ' . erp_activity_escape(mysqli_error($conn)));
        }
        $countRow = mysqli_fetch_assoc($countResult);
        $totalRows = (int)$countRow['total_rows'];
        $totalPages = max(1, (int)ceil($totalRows / $pageSize));

        /* A stale page number after applying filters can point past the last row. */
        if ($page > $totalPages) {
            $page = $totalPages;
        }
        $offset = ($page - 1) * $pageSize;
        $selectSql .= ' LIMIT ' . $pageSize . ' OFFSET ' . $offset;
    }

    $result = mysqli_query($conn, $selectSql);
    if (!$result) {
        die('Unable to load activity logs: ' . erp_activity_escape(mysqli_error($conn)));
    }

    if ($isDownload) {
        $filename = 'ERP_Activity_Logs_' . date('Ymd_His') . '.xls';
        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename=' . $filename);
        header('Pragma: no-cache');
        header('Expires: 0');
        echo "\xEF\xBB\xBF";
        echo '<table border="1"><thead><tr>';
        echo '<th>Log ID</th><th>Customer Name</th><th>Ticket ID</th><th>Original Ticket</th>';
        foreach ($displayLogColumns as $column) {
            echo '<th>' . erp_activity_escape((isset($activityColumnLabels[$column]) ? $activityColumnLabels[$column] : erp_activity_label($column))) . '</th>';
        }
        echo '</tr></thead><tbody>';
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<tr>';
            echo '<td>' . erp_activity_excel_value(isset($row['id']) ? $row['id'] : '') . '</td>';
            echo '<td>' . erp_activity_excel_value(isset($row['customer_name']) ? $row['customer_name'] : '') . '</td>';
            echo '<td>' . erp_activity_excel_value(isset($row['display_ticket_id']) ? $row['display_ticket_id'] : '') . '</td>';
            echo '<td>' . erp_activity_excel_value(isset($row['ticket_id']) ? $row['ticket_id'] : '') . '</td>';
            foreach ($displayLogColumns as $column) {
                echo '<td>' . erp_activity_excel_value(($column === 'status_type' && isset($row[$column], $activityStatusTypes[$row[$column]])) ? $activityStatusTypes[$row[$column]] : erp_activity_log_value($row, $column)) . '</td>';
            }
            echo '</tr>';
        }
        echo '</tbody></table>';
        exit;
    }

    /*
     * Save this page's rows before loading ERP header/sidebar files.
     * Those files may reuse generic variables such as $result and $row.
     */
    $erpActivityLogRows = array();
    while ($activityLogRow = mysqli_fetch_assoc($result)) {
        $erpActivityLogRows[] = $activityLogRow;
    }

    if (function_exists('visited')) {
        visited(
            isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '',
            'Visited: HRMS / Stage Status Logs',
            isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '',
            isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : ''
        );
    }

    include_once('head.php');
    include_once('header.php');
    include_once('sidebar1.php');

    $downloadQuery = $_GET;
    unset($downloadQuery['page']);
    $downloadQuery['download'] = 1;
    $downloadUrl = '?' . http_build_query($downloadQuery);
?>

<div class="container-fluid">
    <section class="content-header">
        <h1>Stage Status Logs </h1>

</section>

<section class="content">
    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title">Activity Log Search</h3>
        </div>
        <div class="box-body">
            <form method="get" action="activity_logs.php" class="form-inline">

            <?php if ($userColumn != '') { ?>
                <div class="form-group" style="margin-right:10px;">
                    <label for="activity_user">User</label>
                    <select class="form-control select2" id="activity_user" name="activity_user">
                        <option value="">All Users</option>
                        <?php foreach ($activeUsers as $activeUser) { ?>
                            <option value="<?php echo erp_activity_escape($activeUser['userid']); ?>" <?php echo ((string)$userSearch === (string)$activeUser['userid']) ? 'selected="selected"' : ''; ?>>
                                <?php echo erp_activity_escape($activeUser['display_username']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
            <?php } ?>
			
            <?php if ($dateColumn != '') { ?>
                <div class="form-group" style="margin-right:10px;">
                    <label for="from_date">From</label>
                    <input type="date" class="form-control" id="from_date" name="from_date" value="<?php echo erp_activity_escape($fromDate); ?>">
                </div>
                <div class="form-group" style="margin-right:10px;">
                    <label for="to_date">To</label>
                    <input type="date" class="form-control" id="to_date" name="to_date" value="<?php echo erp_activity_escape($toDate); ?>">
                </div>
            <?php } ?>
            <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Search</button>
            <a href="activity_logs.php" class="btn btn-default">Clear</a>
            <a href="<?php echo erp_activity_escape($downloadUrl); ?>" style="float:right" class="btn btn-success"><i class="fa fa-download"></i> Download Excel</a>
        </form>
        <?php if ($dateColumn == '' || $userColumn == '') { ?>
            <p class="text-muted" style="margin-top:10px;">
                <?php if ($dateColumn == '') { ?>No recognized date/time column was found; date filtering is unavailable.<?php } ?>
                <?php if ($userColumn == '') { ?>No recognized user column was found; user filtering is unavailable.<?php } ?>
            </p>
        <?php } ?>
    </div>
</div>

<div class="box box-info">
    <div class="box-header with-border">
        <h3 class="box-title">Activity Records</h3>
        <div class="box-tools pull-right">
            <span class="label label-info"><?php echo number_format($totalRows); ?> records</span>
        </div>
    </div>
    <div class="box-body table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>Log ID</th>
                    <th>Customer Name</th>
                    <th>Ticket ID</th><th>Original Ticket</th>
                    <?php foreach ($displayLogColumns as $column) { ?>
                        <th><?php echo erp_activity_escape((isset($activityColumnLabels[$column]) ? $activityColumnLabels[$column] : erp_activity_label($column))); ?></th>
                    <?php } ?>
                </tr>
            </thead>
            <tbody>
                <?php if (php8_count($erpActivityLogRows) > 0) { ?>
                    <?php foreach ($erpActivityLogRows as $activityLogRow) { ?>
                        <tr>
                            <td><?php echo erp_activity_escape(isset($activityLogRow['id']) ? $activityLogRow['id'] : ''); ?></td>
                            <td><?php echo erp_activity_escape(isset($activityLogRow['customer_name']) ? $activityLogRow['customer_name'] : ''); ?></td>
                            <td><?php echo erp_activity_escape(isset($activityLogRow['display_ticket_id']) ? $activityLogRow['display_ticket_id'] : ''); ?></td>
                            <td><?php echo erp_activity_escape(isset($activityLogRow['ticket_id']) ? $activityLogRow['ticket_id'] : ''); ?></td>
                            <?php foreach ($displayLogColumns as $column) { ?>
                                <td><?php echo erp_activity_escape(($column === 'status_type' && isset($activityLogRow[$column], $activityStatusTypes[$activityLogRow[$column]])) ? $activityStatusTypes[$activityLogRow[$column]] : erp_activity_log_value($activityLogRow, $column)); ?></td>
                            <?php } ?>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr><td colspan="<?php echo php8_count($displayLogColumns) + 4; ?>" class="text-center">No activity logs found for the selected filters.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <?php if ($totalPages > 1) { ?>
        <div class="box-footer clearfix">
            <ul class="pagination pagination-sm no-margin pull-right">
                <?php
                $queryArgs = $_GET;
                unset($queryArgs['download']);
                if ($page > 1) {
                    $queryArgs['page'] = $page - 1;
                    echo '<li><a href="?' . erp_activity_escape(http_build_query($queryArgs)) . '">&laquo;</a></li>';
                }
                $startPage = max(1, $page - 3);
                $endPage = min($totalPages, $page + 3);
                for ($pageNumber = $startPage; $pageNumber <= $endPage; $pageNumber++) {
                    $queryArgs['page'] = $pageNumber;
                    $activeClass = $pageNumber == $page ? ' class="active"' : '';
                    echo '<li' . $activeClass . '><a href="?' . erp_activity_escape(http_build_query($queryArgs)) . '">' . $pageNumber . '</a></li>';
                }
                if ($page < $totalPages) {
                    $queryArgs['page'] = $page + 1;
                    echo '<li><a href="?' . erp_activity_escape(http_build_query($queryArgs)) . '">&raquo;</a></li>';
                }
                ?>
            </ul>
        </div>
    <?php } ?>
</div>

</section>

</div>
<?php
 include_once('footer.php');
}
?> 
