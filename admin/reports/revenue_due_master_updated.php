<!DOCTYPE html>
<?php
include_once('chklogin.php');

if ($val == 1)
{
    /*
    |---------------------------------------------------------------
    | Revenue Due Master - Cache Table Version
    |---------------------------------------------------------------
    | This file keeps the same report format, but reads calculated
    | values from revenue_due_report_cache.
    |
    | PHP 5.4 compatible.
    */

    if (!isset($conn) && isset($db)) {
        $conn = $db;
    }

    if (!isset($conn) || !$conn) {
        die('Database connection not found.');
    }

    function rd_esc($conn, $value)
    {
        return mysqli_real_escape_string($conn, trim((string)$value));
    }

    function rd_h($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    function rd_selected($current, $selected)
    {
        return ((string)$current == (string)$selected) ? 'selected' : '';
    }

    function rd_date_to_db($date)
    {
        if ($date == '') {
            return '';
        }

        $time = strtotime($date);

        if (!$time) {
            return '';
        }

        return date('Y-m-d', $time);
    }

    function rd_money($value)
    {
        return round((float)$value, 2);
    }

    function rd_col($row, $key, $default)
    {
        return isset($row[$key]) ? $row[$key] : $default;
    }

    function rd_get_options($conn, $qry, $field, $selected_value)
    {
        $html = '';
        $rs = mysqli_query($conn, $qry);

        if ($rs) {
            while ($row = mysqli_fetch_assoc($rs)) {
                if (isset($row[$field]) && trim($row[$field]) != '') {
                    $html .= '<option value="'.rd_h($row[$field]).'" '.rd_selected($row[$field], $selected_value).'>'.rd_h($row[$field]).'</option>';
                }
            }
        }

        return $html;
    }

    function rd_creator_name($conn, $company_id, $sno)
    {
        if ($sno == '') {
            return '';
        }

        $sno = rd_esc($conn, $sno);

        $qry = "
            SELECT userid, display_username, name
            FROM user
            WHERE sno = '$sno'
            AND company_id = '$company_id'
            LIMIT 1
        ";

        $rs = mysqli_query($conn, $qry);
        $row = mysqli_fetch_assoc($rs);

        if ($row) {
            if (function_exists('display_usernamebyuserid')) {
                return display_usernamebyuserid($row['userid']);
            }

            return $row['display_username'] != '' ? $row['display_username'] : $row['name'];
        }

        return '';
    }

    function rd_user_label($userid)
    {
        if ($userid == '') {
            return '';
        }

        if (function_exists('display_usernamebyuserid')) {
            return display_usernamebyuserid($userid).'('.$userid.')';
        }

        return $userid;
    }

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Revenue Due Master Cache Report', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

    $company_id = isset($_SESSION['company_id']) ? (int)$_SESSION['company_id'] : 0;

    $menu_active = "list_ticket";

    include_once("head.php");
    include_once("header.php");
    include_once("sidebar.php");

    $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
    if ($page <= 0) {
        $page = 1;
    }

    $r_page = isset($_GET['r_page']) ? (int)$_GET['r_page'] : 15;
    if ($r_page <= 0) {
        $r_page = 15;
    }
    if ($r_page > 500) {
        $r_page = 500;
    }

    $s = ($page - 1) * $r_page;

    $where = array();
    $where[] = "c.company_id = '".$company_id."'";

    if (!empty($_GET['keyword'])) {
        $keyword = rd_esc($conn, $_GET['keyword']);
        $where[] = "(
            c.tkt_id LIKE '%$keyword%'
            OR c.customer_name LIKE '%$keyword%'
            OR c.script_name LIKE '%$keyword%'
            OR t.subject LIKE '%$keyword%'
        )";
    }

    if (!empty($_GET['userid'])) {
        $userid = rd_esc($conn, $_GET['userid']);
        $where[] = "t.cust_id = '$userid'";
    }

    if (!empty($_GET['service'])) {
        $service = rd_esc($conn, $_GET['service']);
        $where[] = "t.service = '$service'";
    }

    if (!empty($_GET['assign_to'])) {
        $assign_to = rd_esc($conn, $_GET['assign_to']);

        if ($assign_to == 'Not Assigned') {
            $where[] = "(t.assign_to IS NULL OR t.assign_to = '')";
        } else {
            $where[] = "t.assign_to = '$assign_to'";
        }
    }

    if (!empty($_GET['add_by'])) {
        $add_by = rd_esc($conn, $_GET['add_by']);

        if ($add_by == 'blank') {
            $where[] = "(t.add_by IS NULL OR t.add_by = '' OR t.add_by = '0')";
        } else {
            $where[] = "t.add_by = '$add_by'";
        }
    }

    if (!empty($_GET['status'])) {
        $status = rd_esc($conn, $_GET['status']);
        $where[] = "t.status = '$status'";
    }

    for ($st = 1; $st <= 7; $st++) {
        if (!empty($_GET['stage'.$st])) {
            $stage_value = rd_esc($conn, $_GET['stage'.$st]);
            $where[] = "c.stage".$st." = '$stage_value'";
        }
    }

    if (!empty($_GET['master_status'])) {
        $master_status = rd_esc($conn, $_GET['master_status']);
        $where[] = "(c.master_dropdown = '$master_status' OR c.master_status = '$master_status')";
    }

    if (!empty($_GET['remarks'])) {
        $remarks = rd_esc($conn, $_GET['remarks']);

        if ($remarks == 'Blank') {
            $where[] = "(c.remarks IS NULL OR c.remarks = '')";
        } else {
            $where[] = "c.remarks = '$remarks'";
        }
    }

    if (!empty($_GET['payment'])) {
        $payment = rd_esc($conn, $_GET['payment']);

        if ($payment == 'Blank') {
            $where[] = "(c.payment_type IS NULL OR c.payment_type = '')";
        } else {
            $where[] = "c.payment_type = '$payment'";
        }
    }

    if (!empty($_GET['payment_date_blank']) && $_GET['payment_date_blank'] == 'Blank') {
        $where[] = "(c.payment_date IS NULL OR c.payment_date = '0000-00-00')";
    }

    if (!empty($_GET['payment_date_from'])) {
        $payment_date_from_db = rd_date_to_db($_GET['payment_date_from']);
        $payment_date_to_db = !empty($_GET['payment_date_to']) ? rd_date_to_db($_GET['payment_date_to']) : date('Y-m-d');

        if ($payment_date_from_db != '') {
            $where[] = "DATE(c.payment_date) BETWEEN '$payment_date_from_db' AND '$payment_date_to_db'";
        }
    }

    if (!empty($_GET['s_date'])) {
        $s_date_db = rd_date_to_db($_GET['s_date']);
        $e_date_db = !empty($_GET['e_date']) ? rd_date_to_db($_GET['e_date']) : date('Y-m-d');

        if ($s_date_db != '') {
            $where[] = "DATE(t.date) BETWEEN '$s_date_db' AND '$e_date_db'";
        }
    }

    if (!empty($_GET['l_date'])) {
        $l_date_db = rd_date_to_db($_GET['l_date']);
        $le_date_db = !empty($_GET['le_date']) ? rd_date_to_db($_GET['le_date']) : date('Y-m-d');

        if ($l_date_db != '') {
            $where[] = "EXISTS (
                SELECT 1
                FROM stage_status_log sl
                WHERE sl.ticket_id = c.tkt_id
                AND sl.status_type = '0'
                AND DATE(sl.cruent_updated) BETWEEN '$l_date_db' AND '$le_date_db'
            )";
        }
    }

    if (!empty($_GET['follow_date'])) {
        $follow_date = rd_esc($conn, $_GET['follow_date']);
        $where[] = "1=1"; // Add previous_follow_date_bucket column in cache table to enable this filter
    }

    if (!empty($_GET['milestone_stage'])) {
        $milestone_stage = rd_esc($conn, $_GET['milestone_stage']);
        $where[] = "EXISTS (
            SELECT 1
            FROM stage_milestone sm
            WHERE sm.agreement_id = t.script_id
            AND sm.milestone_stage = '$milestone_stage'
        )";
    }

    $where_sql = implode(' AND ', $where);

    $qry_count = "
        SELECT COUNT(*) AS total
        FROM revenue_due_report_cache c
        LEFT JOIN support_tktdetails t
            ON t.tkt_id = c.tkt_id
            AND t.company_id = c.company_id
        WHERE $where_sql
    ";

    $rs_count = mysqli_query($conn, $qry_count) or die(mysqli_error($conn));
    $row_count = mysqli_fetch_assoc($rs_count);
    $a = (int)$row_count['total'];

    $total_pages = ceil($a / $r_page);

    $qry_data = "
        SELECT
            c.*,
            t.cust_id,
            t.department,
            t.category,
            t.service,
            t.subject,
            t.status,
            t.level,
            t.country_name,
            t.state_name,
            t.date AS ticket_date,
            t.prev_follow_up_date,
            t.next_follow_up_date,
            t.add_by,
            t.assign_to,
            t.no_of_shares,
            t.name_of_script,
            t.script_id
        FROM revenue_due_report_cache c
        LEFT JOIN support_tktdetails t
            ON t.tkt_id = c.tkt_id
            AND t.company_id = c.company_id
        WHERE $where_sql
        ORDER BY c.tkt_id DESC
        LIMIT $s, $r_page
    ";

    $rstrans = mysqli_query($conn, $qry_data) or die(mysqli_error($conn));

    $selected_userid = isset($_GET['userid']) ? $_GET['userid'] : '';
    $selected_service = isset($_GET['service']) ? $_GET['service'] : '';
    $selected_assign = isset($_GET['assign_to']) ? $_GET['assign_to'] : '';
    $selected_add_by = isset($_GET['add_by']) ? $_GET['add_by'] : '';
    $selected_status = isset($_GET['status']) ? $_GET['status'] : '';
    $selected_master_status = isset($_GET['master_status']) ? $_GET['master_status'] : '';
    $selected_milestone_stage = isset($_GET['milestone_stage']) ? $_GET['milestone_stage'] : '';

    $customer_options = '';
    $qry_customer_options = "
        SELECT DISTINCT t.cust_id, c.customer_name
        FROM revenue_due_report_cache c
        INNER JOIN support_tktdetails t
            ON t.tkt_id = c.tkt_id
            AND t.company_id = c.company_id
        WHERE c.company_id = '$company_id'
        AND t.cust_id IS NOT NULL
        AND t.cust_id != ''
        ORDER BY c.customer_name
    ";
    $rs_customer_options = mysqli_query($conn, $qry_customer_options);
    while ($row_customer_option = mysqli_fetch_assoc($rs_customer_options)) {
        $customer_options .= '<option value="'.rd_h($row_customer_option['cust_id']).'" '.rd_selected($row_customer_option['cust_id'], $selected_userid).'>'.rd_h($row_customer_option['customer_name']).'</option>';
    }

    $service_options = rd_get_options(
        $conn,
        "SELECT DISTINCT service FROM support_tktdetails WHERE company_id = '$company_id' AND service IS NOT NULL AND service != '' ORDER BY service",
        'service',
        $selected_service
    );

    $status_options = rd_get_options(
        $conn,
        "SELECT DISTINCT status FROM support_tktdetails WHERE company_id = '$company_id' AND status IS NOT NULL AND status != '' ORDER BY status",
        'status',
        $selected_status
    );

    $assign_options = '';
    $add_by_options = '';
    $qry_user_options = "SELECT sno, userid, name, display_username FROM user WHERE company_id = '$company_id' ORDER BY name";
    $rs_user_options = mysqli_query($conn, $qry_user_options);
    while ($row_user_option = mysqli_fetch_assoc($rs_user_options)) {
        $user_label = $row_user_option['display_username'] != '' ? $row_user_option['display_username'] : $row_user_option['name'];
        $assign_options .= '<option value="'.rd_h($row_user_option['userid']).'" '.rd_selected($row_user_option['userid'], $selected_assign).'>'.rd_h($user_label).'('.rd_h($row_user_option['userid']).')</option>';
        $add_by_options .= '<option value="'.rd_h($row_user_option['sno']).'" '.rd_selected($row_user_option['sno'], $selected_add_by).'>'.rd_h($user_label).'('.rd_h($row_user_option['userid']).')</option>';
    }

    $stage_options = array();
    for ($st = 1; $st <= 7; $st++) {
        $selected_stage = isset($_GET['stage'.$st]) ? $_GET['stage'.$st] : '';
        $stage_options[$st] = rd_get_options(
            $conn,
            "SELECT DISTINCT stage".$st." FROM revenue_due_report_cache WHERE company_id = '$company_id' AND stage".$st." IS NOT NULL AND stage".$st." != '' ORDER BY stage".$st,
            'stage'.$st,
            $selected_stage
        );
    }

    $master_options = rd_get_options(
        $conn,
        "SELECT DISTINCT master_dropdown FROM revenue_due_report_cache WHERE company_id = '$company_id' AND master_dropdown IS NOT NULL AND master_dropdown != '' ORDER BY master_dropdown",
        'master_dropdown',
        $selected_master_status
    );

    $milestone_options = rd_get_options(
        $conn,
        "SELECT DISTINCT milestone_stage FROM stage_milestone WHERE company_id = '$company_id' AND milestone_stage IS NOT NULL AND milestone_stage != '' ORDER BY milestone_stage",
        'milestone_stage',
        $selected_milestone_stage
    );

    $payment_date_from = isset($_GET['payment_date_from']) ? $_GET['payment_date_from'] : '';
    $payment_date_to = isset($_GET['payment_date_to']) ? $_GET['payment_date_to'] : date('d-m-Y');
    $s_date = isset($_GET['s_date']) ? $_GET['s_date'] : '';
    $e_date = isset($_GET['e_date']) ? $_GET['e_date'] : date('d-m-Y');
?>

<script>
$(function() {
    $('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
    $('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
    $('#payment_date_from').datepick({dateFormat: 'dd-mm-yyyy'});
    $('#payment_date_to').datepick({dateFormat: 'dd-mm-yyyy'});
    $('#l_date').datepick({dateFormat: 'dd-mm-yyyy'});
    $('#le_date').datepick({dateFormat: 'dd-mm-yyyy'});
});
</script>

<style>
.report-table-wrapper{
    width:100%;
    overflow-x:auto;
    max-height:1000px;
    overflow-y:auto;
}
.report-table{
    border-collapse: separate;
    border-spacing:0;
    min-width:max-content;
}
.report-table th,
.report-table td{
    white-space: nowrap;
    padding:10px;
    border:1px solid #ddd;
    background:#fff;
}
.report-table thead th{
    position: sticky;
    top: 0;
    z-index: 5;
    background:#f5f5f5;
}
.report-table th:nth-child(1),
.report-table td:nth-child(1){
    position: sticky;
    left: 0;
    z-index: 6;
    background:#f5f5f5;
    min-width:70px;
}
.report-table th:nth-child(2),
.report-table td:nth-child(2){
    position: sticky;
    left: 70px;
    z-index: 6;
    background:#fff;
    min-width:180px;
}
.report-table th:nth-child(3),
.report-table td:nth-child(3){
    position: sticky;
    left: 200px;
    z-index: 6;
    background:#fff;
    min-width:200px;
}
.report-table thead th:nth-child(1),
.report-table thead th:nth-child(2),
.report-table thead th:nth-child(3){
    z-index: 10;
}
</style>

<div class="content-wrapper">
    <section class="content-header md_dvice">
        <h1>Revenue Dues Master</h1>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <section class="search">
                        <form method="get" action="revenue_due_master_updated.php?p=1" name="seach-box" id="search-box">
                            <input type="hidden" name="p" value="1">

                            <div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <input type="text" name="keyword" class="form-control" placeholder="Keywords" value="<?php echo isset($_GET['keyword']) ? rd_h($_GET['keyword']) : ''; ?>">
                                </div>
                            </div>

                            <div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <select name="userid" id="userid" class="form-control js-example-diacritics select2">
                                        <option value="">Select Customer Name</option>
                                        <?php echo $customer_options; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <select name="service" id="service" class="form-control select2">
                                        <option value="">Select Product / Service</option>
                                        <?php echo $service_options; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <select name="assign_to" id="assign_to" class="select2 form-control js-example-diacritics">
                                        <option value="">Select Assign Name</option>
                                        <option value="Not Assigned" <?php echo rd_selected('Not Assigned', $selected_assign); ?>>Not Assigned</option>
                                        <?php echo $assign_options; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <select name="add_by" id="add_by" class="form-control js-example-diacritics select2">
                                        <option value="">Select Creator Name</option>
                                        <option value="blank" <?php echo rd_selected('blank', $selected_add_by); ?>>None</option>
                                        <?php echo $add_by_options; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <select class="form-control js-example-diacritics" name="status" id="status">
                                        <option value="">Select Status</option>
                                        <?php echo $status_options; ?>
                                    </select>
                                </div>
                            </div>

                            <?php for ($st = 1; $st <= 7; $st++) { ?>
                                <div class="col-md-2 no-padding-left">
                                    <div class="form-group">
                                        <select name="stage<?php echo $st; ?>" id="stage<?php echo $st; ?>" class="form-control">
                                            <option value="">Select Stage <?php echo $st; ?></option>
                                            <?php echo $stage_options[$st]; ?>
                                        </select>
                                    </div>
                                </div>
                            <?php } ?>

                            <div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <select class="form-control select2" name="master_status" id="master_status" style="height:32px; padding:2px 8px;">
                                        <option value="">Select Master Dropdown</option>
                                        <?php echo $master_options; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <select class="form-control select2" name="follow_date" id="follow_date" style="height:32px; padding:2px 8px;">
                                        <option value="">Previous Follow Date</option>
                                        <option value="Within 15 Days" <?php echo rd_selected('Within 15 Days', isset($_GET['follow_date']) ? $_GET['follow_date'] : ''); ?>>Within 15 Days</option>
                                        <option value="Within 30 Days" <?php echo rd_selected('Within 30 Days', isset($_GET['follow_date']) ? $_GET['follow_date'] : ''); ?>>Within 30 Days</option>
                                        <option value="Within 45 Days" <?php echo rd_selected('Within 45 Days', isset($_GET['follow_date']) ? $_GET['follow_date'] : ''); ?>>Within 45 Days</option>
                                        <option value="Within 60 Days" <?php echo rd_selected('Within 60 Days', isset($_GET['follow_date']) ? $_GET['follow_date'] : ''); ?>>Within 60 Days</option>
                                        <option value="Older Than 60 Days" <?php echo rd_selected('Older Than 60 Days', isset($_GET['follow_date']) ? $_GET['follow_date'] : ''); ?>>Older Than 60 Days</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <select class="form-control select2" name="remarks">
                                        <option value="">--Select Remark--</option>
                                        <option value="Blank" <?php echo rd_selected('Blank', isset($_GET['remarks']) ? $_GET['remarks'] : ''); ?>>Blank</option>
                                        <?php
                                        $remarks_list = array(
                                            'RNR', 'CP 7 Days', 'CP 15 Days', 'CP 30 Days', 'MUDS PENDING',
                                            'RTA PENDING', 'VR SUBMITTED', 'CREDITED', 'SRN REJECTED',
                                            'OUT OF INDIA', 'REFUND', 'HOLD', 'DOC RECEIVED', 'DISPUTE',
                                            'NILL HOLDING', 'MILESTONE DUE- RESPONSE AWAITED',
                                            'MILESTONE NOT DUE- RESPONSE AWAITED', 'APPROVED',
                                            'HOLD BY CLIENT', 'HOLD BY MUDS', 'PAYMENT WITHIN 7 DAYS',
                                            'PAYMENT WITHIN 15 DAYS', 'PAYMENT WITHIN 30 DAYS',
                                            'PAYMENT PENDING DUE TO MULTIPLE SCRIPTS',
                                            'CLIENT DENIAL FOR THE PAYMENT',
                                            'PAYMENT PENDING DUE TO DIVIDEND',
                                            'PENDING FOR CREDITING SHARES',
                                            'FULL PAYMENT RECEIVED',
                                            'FULL PAYMENT RECEIVED AFTER SETTLEMENT'
                                        );

                                        $selected_remarks = isset($_GET['remarks']) ? $_GET['remarks'] : '';
                                        foreach ($remarks_list as $remark) {
                                            echo '<option value="'.rd_h($remark).'" '.rd_selected($remark, $selected_remarks).'>'.rd_h($remark).'</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <select class="form-control select2" name="payment">
                                        <option value="">--Select Payment--</option>
                                        <option value="Blank" <?php echo rd_selected('Blank', isset($_GET['payment']) ? $_GET['payment'] : ''); ?>>Blank</option>
                                        <option value="Milestone" <?php echo rd_selected('Milestone', isset($_GET['payment']) ? $_GET['payment'] : ''); ?>>Milestone</option>
                                        <option value="Final" <?php echo rd_selected('Final', isset($_GET['payment']) ? $_GET['payment'] : ''); ?>>Final</option>
                                        <option value="Full Payment Received" <?php echo rd_selected('Full Payment Received', isset($_GET['payment']) ? $_GET['payment'] : ''); ?>>Full Payment Received</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <select class="form-control select2" name="payment_date_blank">
                                        <option value="">--Select Blank Payment Date--</option>
                                        <option value="Blank" <?php echo rd_selected('Blank', isset($_GET['payment_date_blank']) ? $_GET['payment_date_blank'] : ''); ?>>Blank</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <select name="milestone_stage" id="milestone_stage" class="form-control select2">
                                        <option value="">Select Milestone Stage</option>
                                        <?php echo $milestone_options; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <input type="text" name="payment_date_from" id="payment_date_from" class="form-control" placeholder="Payment Start Date" value="<?php echo rd_h($payment_date_from); ?>" autocomplete="off">
                                </div>
                            </div>

                            <div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <input type="text" name="payment_date_to" id="payment_date_to" class="form-control" placeholder="Payment End Date" value="<?php echo rd_h($payment_date_to); ?>" autocomplete="off">
                                </div>
                            </div>

                            <div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date" autocomplete="off" value="<?php echo rd_h($s_date); ?>">
                                </div>
                            </div>

                            <div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo rd_h($e_date); ?>" placeholder="Select End Date">
                                </div>
                            </div>

                            <div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <input type="text" name="l_date" id="l_date" class="form-control" placeholder="Select Log Start Date" autocomplete="off" value="<?php echo isset($_GET['l_date']) ? rd_h($_GET['l_date']) : ''; ?>">
                                </div>
                            </div>

                            <div class="col-md-2 no-padding-left">
                                <div class="form-group">
                                    <input type="text" name="le_date" id="le_date" class="form-control" value="<?php echo isset($_GET['le_date']) ? rd_h($_GET['le_date']) : date('d-m-Y'); ?>" placeholder="Select End Date">
                                </div>
                            </div>

                            <div class="col-md-1 no-padding-left">
                                <div class="form-group">
                                    <select class="form-control select2" name="r_page">
                                        <option value="15" <?php echo rd_selected(15, $r_page); ?>>15 Records Per Page</option>
                                        <option value="30" <?php echo rd_selected(30, $r_page); ?>>30 Records Per Page</option>
                                        <option value="50" <?php echo rd_selected(50, $r_page); ?>>50 Records Per Page</option>
                                        <option value="100" <?php echo rd_selected(100, $r_page); ?>>100 Records Per Page</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-1 no-padding-left">
                                <div class="form-group">
                                    <input type="submit" name="search" value="Filter" class="btn blue">
                                </div>
                            </div>
                        </form>
                    </section>
                </div>

                <section class="cus-list">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <div class="box box-primary">
                                    <div class="box-header">
                                        <div class="caption pull-left">
                                            <h4 class="box-title">Revenue Dues Master</h4>
                                        </div>
                                        <div class="caption pull-right">
                                            <h4 class="box-title">Total Tickets:- <?php echo $a; ?></h4>
                                        </div>
                                    </div>

                                    <div class="box-body">
                                        <div class="report-table-wrapper">
                                            <table class="report-table">
                                                <thead>
                                                    <tr>
                                                        <th width="1">TicketID</th>
                                                        <th>Customer Name</th>
                                                        <th>Script Name</th>
                                                        <th>Muds Fee</th>
                                                        <th>No of Shares as per Agreement</th>
                                                        <th>No of Shares as per RTA</th>
                                                        <th>Share Price</th>
                                                        <th>Valuation as per Agreement</th>
                                                        <th>Valuation as per RTA</th>
                                                        <th>AMC %</th>
                                                        <th>AMC Contract</th>
                                                        <th>Bill Amt</th>
                                                        <th>Rcvd Amt</th>
                                                        <th>Invoice Details</th>
                                                        <th>Payment Invoice</th>
                                                        <th>Department</th>
                                                        <th>Category</th>
                                                        <th>Service</th>
                                                        <th>Subject</th>
                                                        <th>Status</th>
                                                        <th>Priority</th>
                                                        <th>Stage 7</th>
                                                        <th>Country</th>
                                                        <th>State</th>
                                                        <th>Date Opened</th>
                                                        <th>Last Log Updated</th>
                                                        <th>Creator</th>
                                                        <th>Assignee</th>
                                                        <th>Previous Followup Date</th>
                                                        <th>Next Followup Date</th>
                                                        <th>Case Type</th>
                                                        <th style="min-width: 140px;">Milestone Date</th>
                                                        <th style="min-width: 180px;">Milestone Stage</th>
                                                        <th style="min-width: 130px;">Milestone Amt.</th>
                                                        <th style="min-width: 130px;">Milestone Settlement</th>
                                                        <th style="min-width: 230px;">Regulatory Exp</th>
                                                        <th>Expenses</th>
                                                        <th>Legal Heir by Muds-Amount Due</th>
                                                        <th>Legal Heir by Muds-Amount Received</th>
                                                        <th>Stamp Paper By Muds-Due</th>
                                                        <th>Stamp Paper By Muds-Received</th>
                                                        <th>Gazette by Muds-Due</th>
                                                        <th>Gazette by Muds -Received</th>
                                                        <th>Sucession by Muds -Due</th>
                                                        <th>Sucession By Muds -Received</th>
                                                        <th>Regulatory Total Receivable</th>
                                                        <th>Total Milestone Amt.</th>
                                                        <th>Total Milestone Settlement</th>
                                                        <th>Milestone Due</th>
                                                        <th>Milestone not due</th>
                                                        <th>Milestone Received</th>
                                                        <th>Milestone Balance Amount</th>
                                                        <th>Credit Note Amt.</th>
                                                        <th>Refund Amt.</th>
                                                        <th>Settlement From Another Script</th>
                                                        <th>Total Balance Receivable</th>
                                                        <th>Final Payment Dues</th>
                                                        <th>Final Not Due</th>
                                                        <th>Payment Received Till Date</th>
                                                        <th>Stage1</th>
                                                        <th>Stage2</th>
                                                        <th>Stage3</th>
                                                        <th>Stage4</th>
                                                        <th>Stage5</th>
                                                        <th>Stage6</th>
                                                        <th>Stage7</th>
                                                        <th>Master Dropdown</th>
                                                        <th>Master Dropdown S</th>
                                                        <th>Timeline from the date of opened</th>
                                                        <th>Ticket Created Date</th>
                                                        <th>Previous Follow Up Date</th>
                                                        <th>Previous Follow Date</th>
                                                        <th>Payment</th>
                                                        <th>Dated</th>
                                                        <th>Remarks</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    while ($row = mysqli_fetch_assoc($rstrans)) {
                                                        $ticket_date = !empty($row['ticket_date']) ? date('d-m-Y h:i:sa', strtotime($row['ticket_date'])) : '';
                                                        $timeline = !empty($row['ticket_date']) ? date('M Y', strtotime($row['ticket_date'])) : '';
                                                        $ticket_created_date = '';

                                                        if (!empty($row['ticket_date'])) {
                                                            $created_date = new DateTime($row['ticket_date']);
                                                            $current_date = new DateTime();
                                                            $diff = $created_date->diff($current_date);
                                                            $ticket_created_date = $diff->y.' Years';
                                                        }

                                                        $last_log_updated = rd_col($row, 'last_log_updated', '');
                                                        $previous_followup_date = rd_col($row, 'previous_followup_date', '') != '' ? rd_col($row, 'previous_followup_date', '') : rd_col($row, 'prev_follow_up_date', '');
                                                        $next_followup_date = rd_col($row, 'next_followup_date', '') != '' ? rd_col($row, 'next_followup_date', '') : rd_col($row, 'next_follow_up_date', '');
                                                        $previous_follow_date_bucket = rd_col($row, 'previous_follow_date_bucket', '');

                                                        $milestone_balance = rd_money(rd_col($row, 'milestone_due', 0) - rd_col($row, 'milestone_received', 0));
                                                        if ($milestone_balance < 0) {
                                                            $milestone_balance = 0;
                                                        }

                                                        $payment_received_till_date = rd_money(rd_col($row, 'received_amount', 0));
                                                    ?>
                                                        <tr>
                                                            <td class="text-center"><?php echo rd_h(rd_col($row, 'tkt_id', '')); ?></td>
                                                            <td title="<?php echo rd_h(rd_col($row, 'customer_name', '')); ?>"><?php echo rd_h(mb_substr(rd_col($row, 'customer_name', ''), 0, 17)); ?></td>
                                                            <td><?php echo rd_h(rd_col($row, 'script_name', '')); ?></td>
                                                            <td><?php echo rd_h(isset($row['fee_option']) ? $row['fee_option'] : ''); ?></td>
                                                            <td><?php echo rd_h(rd_col($row, 'no_of_shares', '')); ?></td>
                                                            <td><?php echo rd_h(isset($row['no_of_shares_as_per_rta']) ? $row['no_of_shares_as_per_rta'] : ''); ?></td>
                                                            <td><?php echo rd_h(isset($row['share_price']) ? $row['share_price'] : ''); ?></td>
                                                            <td><?php echo rd_h(isset($row['valuation_agreement']) ? $row['valuation_agreement'] : ''); ?></td>
                                                            <td><?php echo rd_h(isset($row['valuation_rta']) ? $row['valuation_rta'] : ''); ?></td>
                                                            <td><?php echo rd_h(isset($row['amc_percent']) ? $row['amc_percent'] : ''); ?></td>
                                                            <td><?php echo rd_money(rd_col($row, 'total_amc', 0)); ?></td>
                                                            <td><?php echo rd_money(rd_col($row, 'invoice_amount', 0)); ?></td>
                                                            <td><?php echo rd_money(rd_col($row, 'received_amount', 0)); ?></td>
                                                            <td>
                                                                <button type="button" class="btn btn-info btn-sm invoice_details_btn" data-ticket="<?php echo rd_h(rd_col($row, 'tkt_id', '')); ?>">View Details</button>
                                                            </td>
                                                            <td><?php echo (rd_col($row, 'received_amount', 0) > 0) ? 'Yes' : 'No'; ?></td>
                                                            <td><?php echo rd_h(rd_col($row, 'department', '')); ?></td>
                                                            <td><?php echo rd_h(rd_col($row, 'category', '')); ?></td>
                                                            <td><?php echo rd_h(rd_col($row, 'service', '')); ?></td>
                                                            <td title="<?php echo rd_h(rd_col($row, 'subject', '')); ?>"><?php echo rd_h(mb_substr(rd_col($row, 'subject', ''), 0, 25)); ?></td>
                                                            <td><span class="active"><?php echo rd_h(rd_col($row, 'status', '')); ?></span></td>
                                                            <td><?php echo rd_h(rd_col($row, 'level', '')); ?></td>
                                                            <td><?php echo rd_h(rd_col($row, 'stage7', '')); ?></td>
                                                            <td><?php echo rd_h(rd_col($row, 'country_name', '')); ?></td>
                                                            <td><?php echo rd_h(rd_col($row, 'state_name', '')); ?></td>
                                                            <td><?php echo rd_h($ticket_date); ?></td>
                                                            <td><?php echo rd_h($last_log_updated); ?></td>
                                                            <td><?php echo rd_h(rd_creator_name($conn, $company_id, rd_col($row, 'add_by', ''))); ?></td>
                                                            <td><?php echo rd_h(rd_user_label(rd_col($row, 'assign_to', ''))); ?></td>
                                                            <td><?php echo rd_h($previous_followup_date); ?></td>
                                                            <td><?php echo rd_h($next_followup_date); ?></td>
                                                            <td><?php echo rd_h(isset($row['case_type']) ? $row['case_type'] : ''); ?></td>
                                                            <td><?php echo !empty($row['milestone_dates']) ? $row['milestone_dates'] : ''; ?></td>
                                                            <td><?php echo !empty($row['milestone_stages']) ? $row['milestone_stages'] : ''; ?></td>
                                                            <td><?php echo !empty($row['milestone_amounts']) ? $row['milestone_amounts'] : ''; ?></td>
                                                            <td><?php echo !empty($row['milestone_settlement_text']) ? $row['milestone_settlement_text'] : rd_money(rd_col($row, 'total_settlement', 0)); ?></td>
                                                            <td><?php echo !empty($row['regulatory_exp_text']) ? $row['regulatory_exp_text'] : ''; ?></td>
                                                            <td><?php echo rd_money(isset($row['expense_amount']) ? $row['expense_amount'] : 0); ?></td>
                                                            <td><?php echo rd_money(isset($row['legal_heir_due']) ? $row['legal_heir_due'] : 0); ?></td>
                                                            <td><?php echo rd_money(isset($row['legal_heir_received']) ? $row['legal_heir_received'] : 0); ?></td>
                                                            <td><?php echo rd_money(isset($row['stamp_paper_due']) ? $row['stamp_paper_due'] : 0); ?></td>
                                                            <td><?php echo rd_money(isset($row['stamp_paper_received']) ? $row['stamp_paper_received'] : 0); ?></td>
                                                            <td><?php echo rd_money(isset($row['gazette_due']) ? $row['gazette_due'] : 0); ?></td>
                                                            <td><?php echo rd_money(isset($row['gazette_received']) ? $row['gazette_received'] : 0); ?></td>
                                                            <td><?php echo rd_money(isset($row['sucession_due']) ? $row['sucession_due'] : 0); ?></td>
                                                            <td><?php echo rd_money(isset($row['sucession_received']) ? $row['sucession_received'] : 0); ?></td>
                                                            <td><?php echo rd_money(isset($row['regulatory_total_receivable']) ? $row['regulatory_total_receivable'] : 0); ?></td>
                                                            <td><?php echo rd_money(rd_col($row, 'total_milestone', 0)); ?></td>
                                                            <td><?php echo rd_money(rd_col($row, 'total_settlement', 0)); ?></td>
                                                            <td><?php echo rd_money(rd_col($row, 'milestone_due', 0)); ?></td>
                                                            <td><?php echo rd_money(rd_col($row, 'milestone_not_due', 0)); ?></td>
                                                            <td><?php echo rd_money(rd_col($row, 'milestone_received', 0)); ?></td>
                                                            <td><?php echo rd_money($milestone_balance); ?></td>
                                                            <td><?php echo rd_money(isset($row['credit_note_amount']) ? $row['credit_note_amount'] : 0); ?></td>
                                                            <td><?php echo rd_money(rd_col($row, 'refund_amount', 0)); ?></td>
                                                            <td><?php echo !empty($row['settlement_from_another_script']) ? $row['settlement_from_another_script'] : ''; ?></td>
                                                            <td><?php echo rd_money(rd_col($row, 'total_receivable', 0)); ?></td>
                                                            <td><?php echo rd_money(rd_col($row, 'final_due', 0)); ?></td>
                                                            <td><?php echo rd_money(rd_col($row, 'final_not_due', 0)); ?></td>
                                                            <td><?php echo rd_money($payment_received_till_date); ?></td>
                                                            <td><?php echo rd_h(rd_col($row, 'stage1', '')); ?></td>
                                                            <td><?php echo rd_h(rd_col($row, 'stage2', '')); ?></td>
                                                            <td><?php echo rd_h(rd_col($row, 'stage3', '')); ?></td>
                                                            <td><?php echo rd_h(rd_col($row, 'stage4', '')); ?></td>
                                                            <td><?php echo rd_h(rd_col($row, 'stage5', '')); ?></td>
                                                            <td><?php echo rd_h(rd_col($row, 'stage6', '')); ?></td>
                                                            <td><?php echo rd_h(rd_col($row, 'stage7', '')); ?></td>
                                                            <td><?php echo rd_h(rd_col($row, 'master_dropdown', '')); ?></td>
                                                            <td><?php echo rd_h(rd_col($row, 'master_status', '')); ?></td>
                                                            <td><?php echo rd_h($timeline); ?></td>
                                                            <td><?php echo rd_h($ticket_created_date); ?></td>
                                                            <td><?php echo rd_h(!empty($row['previous_followup_timeline']) ? $row['previous_followup_timeline'] : ''); ?></td>
                                                            <td><?php echo rd_h($previous_follow_date_bucket); ?></td>
                                                            <td>
                                                                <select class="form-control payment_type" data-id="<?php echo rd_h(rd_col($row, 'tkt_id', '')); ?>" style="width:200px;">
                                                                    <option value="">--Select--</option>
                                                                    <option value="Milestone" <?php echo rd_selected('Milestone', rd_col($row, 'payment_type', '')); ?>>Milestone</option>
                                                                    <option value="Final" <?php echo rd_selected('Final', rd_col($row, 'payment_type', '')); ?>>Final</option>
                                                                    <option value="Full Payment Received" <?php echo rd_selected('Full Payment Received', rd_col($row, 'payment_type', '')); ?>>Full Payment Received</option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <input type="date" class="form-control payment_date" value="<?php echo rd_h(rd_col($row, 'payment_date', '')); ?>" data-id="<?php echo rd_h(rd_col($row, 'tkt_id', '')); ?>" readonly>
                                                            </td>
                                                            <td><?php echo rd_h(rd_col($row, 'remarks', '')); ?></td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="col-md-12 pagination_new">
                                            <ul class="pagination">
                                                <?php
                                                $query_string = $_GET;
                                                $start_page = $page - 3;
                                                $end_page = $page + 3;

                                                if ($start_page < 1) {
                                                    $start_page = 1;
                                                }

                                                if ($end_page > $total_pages) {
                                                    $end_page = $total_pages;
                                                }

                                                for ($pg = $start_page; $pg <= $end_page; $pg++) {
                                                    $query_string['p'] = $pg;
                                                    $url = 'revenue_due_master_updated.php?'.http_build_query($query_string);

                                                    if ($pg == $page) {
                                                        echo '<li class="active"><a href="#">'.$pg.'</a></li>';
                                                    } else {
                                                        echo '<li><a href="'.rd_h($url).'">'.$pg.'</a></li>';
                                                    }
                                                }
                                                ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </section>
</div>

<script>
function searchDiv(){
    var x = document.getElementById("search_icon_div");
    if (x && x.style.display === "block") {
        $("#search_icon_div").slideUp("slow");
    } else if (x) {
        $("#search_icon_div").slideDown("slow");
    }
}

$(document).on('change', '.payment_type, .remark, .payment_date', function(){
    /*
    | Keep your existing update_payment.php handlers here if needed.
    | This cache report reads values from cache, so after any update,
    | run the cache updater for changed ticket.
    */
});
</script>

<?php
}
?>
