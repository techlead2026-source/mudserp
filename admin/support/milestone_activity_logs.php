<!DOCTYPE html>
<?php
include_once('chklogin.php');

if ($val == 1) {
    visited(
        $_SERVER['REMOTE_ADDR'],
        'Visited:Support/Contract Details/Milestone Activity Log',
        $_SERVER['REQUEST_URI'],
        isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : ''
    );

    $company_id = (int)$_SESSION['company_id'];
    $page = isset($_GET['page']) && (int)$_GET['page'] > 0 ? (int)$_GET['page'] : 1;
    $per_page = 25;

    $customer = isset($_GET['customer']) ? trim($_GET['customer']) : '';
    $agreement_id = isset($_GET['agreement_id']) ? (int)$_GET['agreement_id'] : 0;
    $action_type = isset($_GET['action_type']) ? trim($_GET['action_type']) : '';
    $from_date = isset($_GET['from_date']) ? trim($_GET['from_date']) : '';
    $to_date = isset($_GET['to_date']) ? trim($_GET['to_date']) : '';

    $where = array("company_id = '$company_id'");

    if ($customer != '') {
        $customer_db = mysql_real_escape_string($customer);
        $where[] = "(customer_name LIKE '%$customer_db%' OR customer_id = '$customer_db')";
    }
    if ($agreement_id > 0) {
        $where[] = "agreement_id = '$agreement_id'";
    }
    if (in_array($action_type, array('created', 'updated'))) {
        $where[] = "action_type = '".mysql_real_escape_string($action_type)."'";
    }
    if ($from_date != '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $from_date)) {
        $where[] = "DATE(created_at) >= '".mysql_real_escape_string($from_date)."'";
    }
    if ($to_date != '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $to_date)) {
        $where[] = "DATE(created_at) <= '".mysql_real_escape_string($to_date)."'";
    }

    $where_sql = implode(' AND ', $where);
    $qry_count = "SELECT COUNT(*) AS total FROM stage_milestone_logs WHERE $where_sql";
    $rs_count = mysql_query($qry_count) or die(mysql_error());
    $row_count = mysql_fetch_assoc($rs_count);
    $total_records = (int)$row_count['total'];
    $total_pages = max(1, (int)ceil($total_records / $per_page));

    if ($page > $total_pages) {
        $page = $total_pages;
    }

    $offset = ($page - 1) * $per_page;
    $qry_logs = "SELECT *
                 FROM stage_milestone_logs
                 WHERE $where_sql
                 ORDER BY created_at DESC, id DESC
                 LIMIT $offset, $per_page";
    $rs_logs = mysql_query($qry_logs) or die(mysql_error());

    function logPageUrl($page_number)
    {
        $params = $_GET;
        $params['page'] = $page_number;
        return 'milestone_activity_logs.php?'.http_build_query($params);
    }

    function displayLogDate($date)
    {
        if ($date == '' || $date == '0000-00-00') {
            return '-';
        }
        return date('d-m-Y', strtotime($date));
    }

    function displayLogAmount($amount)
    {
        return ($amount === null || $amount === '') ? '-' : number_format((float)$amount, 2);
    }

    $menu_active = 'milestone_activity_logs';
    include_once('head.php');
    include_once('header.php');
    include_once('sidebar1.php');
?>

<div style="min-height:903px;margin-left:0px !important" class="content-wrapper">
    <section class="content-bar">
        <!-- <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i> Dashboard</a></li>
            <li class="active">Milestone Activity Log</li>
        </ol>-->
    </section>

    <section class="content" style="margin-top:20px;">
        <div class="row">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Milestone Activity Log</h3>
                </div>

                <div class="box-body">
                    <form method="get" action="milestone_activity_logs.php" class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Customer</label>
                                <input type="text" name="customer" class="form-control"
                                       value="<?= htmlspecialchars($customer) ?>"
                                       placeholder="Customer name or ID">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Agreement ID</label>
                                <input type="number" name="agreement_id" class="form-control"
                                       value="<?= $agreement_id > 0 ? $agreement_id : '' ?>"
                                       placeholder="Agreement ID">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Action</label>
                                <select name="action_type" class="form-control">
                                    <option value="">All Actions</option>
                                    <option value="created" <?= $action_type == 'created' ? 'selected' : '' ?>>Created</option>
                                    <option value="updated" <?= $action_type == 'updated' ? 'selected' : '' ?>>Updated</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>From Date</label>
                                <input type="date" name="from_date" class="form-control"
                                       value="<?= htmlspecialchars($from_date) ?>">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>To Date</label>
                                <input type="date" name="to_date" class="form-control"
                                       value="<?= htmlspecialchars($to_date) ?>">
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn btn-primary btn-block">Filter</button>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <a href="milestone_activity_logs.php" class="btn btn-default">Reset Filters</a>
                        </div>
                    </form>

                    <hr>

                    <div class="clearfix" style="margin-bottom:10px;">
                        <strong class="pull-left">Total Logs: <?= number_format($total_records) ?></strong>
                        <span class="pull-right">Page <?= $page ?> of <?= $total_pages ?></span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Date & Time</th>
                                    <th>Action</th>
                                    <th>Created/Updated By</th>
                                    <th>Customer</th>
                                    <th>Agreement ID</th>
                                    <th>Milestone ID</th>
                                    <th>Milestone</th>
                                    <th>Changes</th>
                                    <th>IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            if (mysql_num_rows($rs_logs) == 0) {
                                echo '<tr><td colspan="10" class="text-center">No activity log found.</td></tr>';
                            }

                            $serial = $offset + 1;
                            while ($log = mysql_fetch_assoc($rs_logs)) {
                                $changes = array();

                                if ($log['action_type'] == 'created') {
                                    $changes[] = 'Date: '.displayLogDate($log['new_milestone_date']);
                                    $changes[] = 'Stage: '.$log['new_milestone_stage'];
                                    $changes[] = 'Amount: '.displayLogAmount($log['new_milestone_amount']);
                                } else {
                                    if ($log['old_milestone_date'] != $log['new_milestone_date']) {
                                        $changes[] = 'Date: '.displayLogDate($log['old_milestone_date']).' → '.displayLogDate($log['new_milestone_date']);
                                    }
                                    if ($log['old_milestone_stage'] != $log['new_milestone_stage']) {
                                        $changes[] = 'Stage: '.$log['old_milestone_stage'].' → '.$log['new_milestone_stage'];
                                    }
                                    if ($log['old_milestone_amount'] != $log['new_milestone_amount']) {
                                        $changes[] = 'Amount: '.displayLogAmount($log['old_milestone_amount']).' → '.displayLogAmount($log['new_milestone_amount']);
                                    }
                                }
                            ?>
                                <tr>
                                    <td><?= $serial++ ?></td>
                                    <td style="white-space:nowrap;"><?= date('d-m-Y h:i A', strtotime($log['created_at'])) ?></td>
                                    <td>
                                        <span class="label <?= $log['action_type'] == 'created' ? 'label-success' : 'label-warning' ?>">
                                            <?= ucfirst(htmlspecialchars($log['action_type'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($log['created_by_name']) ?>
                                        <small>(ID: <?= (int)$log['created_by'] ?>)</small>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($log['customer_name']) ?>
                                        <small>(ID: <?= (int)$log['customer_id'] ?>)</small>
                                    </td>
                                    <td><?= (int)$log['agreement_id'] ?></td>
                                    <td><?= (int)$log['milestone_id'] ?></td>
                                    <td><?= htmlspecialchars($log['milestone_stage']) ?></td>
                                    <td><?= htmlspecialchars(implode(' | ', $changes)) ?></td>
                                    <td><?= htmlspecialchars($log['ip_address']) ?></td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if ($total_pages > 1) { ?>
                        <div class="text-center">
                            <ul class="pagination">
                                <li class="<?= $page <= 1 ? 'disabled' : '' ?>">
                                    <?php if ($page > 1) { ?>
                                        <a href="<?= htmlspecialchars(logPageUrl($page - 1)) ?>">&laquo; Previous</a>
                                    <?php } else { ?>
                                        <span>&laquo; Previous</span>
                                    <?php } ?>
                                </li>

                                <?php
                                $start_page = max(1, $page - 2);
                                $end_page = min($total_pages, $page + 2);

                                if ($start_page > 1) {
                                    echo '<li><a href="'.htmlspecialchars(logPageUrl(1)).'">1</a></li>';
                                    if ($start_page > 2) {
                                        echo '<li class="disabled"><span>...</span></li>';
                                    }
                                }

                                for ($p = $start_page; $p <= $end_page; $p++) {
                                ?>
                                    <li class="<?= $p == $page ? 'active' : '' ?>">
                                        <a href="<?= htmlspecialchars(logPageUrl($p)) ?>"><?= $p ?></a>
                                    </li>
                                <?php
                                }

                                if ($end_page < $total_pages) {
                                    if ($end_page < $total_pages - 1) {
                                        echo '<li class="disabled"><span>...</span></li>';
                                    }
                                    echo '<li><a href="'.htmlspecialchars(logPageUrl($total_pages)).'">'.$total_pages.'</a></li>';
                                }
                                ?>

                                <li class="<?= $page >= $total_pages ? 'disabled' : '' ?>">
                                    <?php if ($page < $total_pages) { ?>
                                        <a href="<?= htmlspecialchars(logPageUrl($page + 1)) ?>">Next &raquo;</a>
                                    <?php } else { ?>
                                        <span>Next &raquo;</span>
                                    <?php } ?>
                                </li>
                            </ul>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include_once('footer.php'); ?>

<?php
}
?>
