<?php
/*
|---------------------------------------------------------------
| Revenue Due Report Cache Update
|---------------------------------------------------------------
| This file updates revenue_due_report_cache in small batches.
| Run again and again through browser/cron until pending records are 0.
|
| Example:
| revenue_due_report_cache_update.php?company_id=527&batch=100
*/

include_once('../../config.php');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Asia/Calcutta');

/*
| Some project files use $db as mysqli connection and some use $conn.
| This report uses mysqli_* functions, so make sure $conn is available.
*/
if (!isset($conn) && isset($db)) {
    $conn = $db;
}

if (!isset($conn) || !$conn) {
    die('Database connection not found. Please check config.php connection variable.');
}

$company_id = isset($_GET['company_id']) ? (int)$_GET['company_id'] : 0;
$batch      = isset($_GET['batch']) ? (int)$_GET['batch'] : 100;
$offset     = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;

if ($company_id <= 0) {
    die('company_id is required');
}

if ($batch <= 0) {
    $batch = 100;
}

if ($batch > 500) {
    $batch = 500;
}

function esc($conn, $value)
{
    return mysqli_real_escape_string($conn, (string)$value);
}

function num($value)
{
    return is_numeric($value) ? (float)$value : 0;
}

function getMasterDropdown($conn, $company_id, $stage_row)
{
    $master_dropdown = '';

    for ($i = 7; $i >= 1; $i--) {
        $stage_value = isset($stage_row['stage'.$i]) ? trim($stage_row['stage'.$i]) : '';

        if ($stage_value != '' && $stage_value != 'NA' && $stage_value != 'STAGE NOT REACHED') {
            $stage_value_safe = esc($conn, $stage_value);

            $qry_mapping = "
                SELECT master_stage_status_name
                FROM master_stage_mapping
                WHERE company_id = '$company_id'
                AND stage_number = '$i'
                AND stage_name = '$stage_value_safe'
                LIMIT 1
            ";

            $rs_mapping = mysqli_query($conn, $qry_mapping);
            $row_mapping = mysqli_fetch_assoc($rs_mapping);

            if (!empty($row_mapping['master_stage_status_name'])) {
                $master_dropdown = $row_mapping['master_stage_status_name'];
                break;
            }
        }
    }

    return $master_dropdown;
}

function isMilestoneDue($stage, $stage_logs, $dates)
{
    if ($stage == 'ISR Forms') {
        foreach ($stage_logs as $log) {
            if (
                $log['stage_number'] == 2 &&
                in_array($log['cruent_status'], array(
                    'CUSTOMER PENDING',
                    'CP (7 Days)',
                    'CP (15 Days)',
                    'CP (30 Days)',
                    'CP (60 Days)'
                ))
            ) {
                return true;
            }
        }
        return false;
    }

    if ($stage == 'RTA Confirmation') {
        foreach ($stage_logs as $log) {
            if ($log['stage_number'] == 2 && $log['cruent_status'] == 'DONE') {
                return true;
            }
        }
        return false;
    }

    if ($stage == 'SRN Filing') {
        foreach ($stage_logs as $log) {
            if ($log['stage_number'] == 2 && $log['cruent_status'] == 'VR PENDING') {
                return true;
            }
        }
        return false;
    }

    if ($stage == 'SRN Approved') {
        foreach ($stage_logs as $log) {
            if ($log['stage_number'] == 3 && $log['cruent_status'] == 'DONE') {
                return true;
            }
        }
        return false;
    }

    if ($stage == 'Within 30 Days') {
        return date('Y-m-d') > $dates['30'];
    }

    if ($stage == 'Within 60 Days') {
        return date('Y-m-d') > $dates['60'];
    }

    if ($stage == 'Within 90 Days') {
        return date('Y-m-d') > $dates['90'];
    }

    if ($stage == 'Within 120 Days') {
        return date('Y-m-d') > $dates['120'];
    }

    if ($stage == 'Within 150 Days') {
        return date('Y-m-d') > $dates['150'];
    }

    if ($stage == 'Within 180 Days') {
        return date('Y-m-d') > $dates['180'];
    }

    return false;
}

function getBankReceivedAmount($conn, $company, $ticket_id, $milestone_stage)
{
    $ticket_id_safe = esc($conn, $ticket_id);
    $stage_safe = esc($conn, $milestone_stage);
    $company_safe = esc($conn, $company);

    $total = 0;

    $tables = array('bank_trans_with_ticket', 'bank_trans_with_ticket_split');

    foreach ($tables as $table) {
        $qry = "
            SELECT credit, invoice_id
            FROM $table
            WHERE ticket_id = '$ticket_id_safe'
            AND company = '$company_safe'
            AND milestone_stage = '$stage_safe'
        ";

        $rs = mysqli_query($conn, $qry);

        while ($row = mysqli_fetch_assoc($rs)) {
            if (strpos($row['invoice_id'], 'MMPL') !== false) {
                $total += num($row['credit']) / 1.18;
            } else {
                $total += num($row['credit']);
            }
        }
    }

    return $total;
}

function getTotalBankReceived($conn, $company, $ticket_id)
{
    $ticket_id_safe = esc($conn, $ticket_id);
    $company_safe = esc($conn, $company);

    $total = 0;
    $tables = array('bank_trans_with_ticket', 'bank_trans_with_ticket_split');

    foreach ($tables as $table) {
        $qry = "
            SELECT credit, invoice_id
            FROM $table
            WHERE ticket_id = '$ticket_id_safe'
            AND company = '$company_safe'
        ";

        $rs = mysqli_query($conn, $qry);

        while ($row = mysqli_fetch_assoc($rs)) {
            if (strpos($row['invoice_id'], 'MMPL') !== false) {
                $total += num($row['credit']) / 1.18;
            } else {
                $total += num($row['credit']);
            }
        }
    }

    return $total;
}

function getTicketDisplayId($row)
{
    if (!empty($row['sub_ticket'])) {
        if ($row['sub_ticket'] == ' A') {
            return $row['tkt_id'].$row['sub_ticket'];
        }

        return $row['sub_ticket'];
    }

    return $row['tkt_id'];
}

$qry_company = "SELECT name FROM company WHERE sno = '$company_id' LIMIT 1";
$rs_company = mysqli_query($conn, $qry_company);
$row_company = mysqli_fetch_assoc($rs_company);
$company = isset($row_company['name']) ? $row_company['name'] : '';

if ($company == '') {
    /*
    | If your project stores company name in session only, then set it here.
    | Example:
    | $company = 'MUDS MANAGEMENT PRIVATE LIMITED';
    */
    $company = isset($_SESSION['company']) ? $_SESSION['company'] : '';
}

$qry_total = "
    SELECT COUNT(*) AS total
    FROM support_tktdetails
    WHERE company_id = '$company_id'
";
$rs_total = mysqli_query($conn, $qry_total);
$row_total = mysqli_fetch_assoc($rs_total);
$total_tickets = (int)$row_total['total'];

$qry_tickets = "
    SELECT *
    FROM support_tktdetails
    WHERE company_id = '$company_id'
    ORDER BY tkt_id ASC
    LIMIT $offset, $batch
";

$rs_tickets = mysqli_query($conn, $qry_tickets) or die(mysqli_error($conn));

$updated = 0;

while ($ticket = mysqli_fetch_assoc($rs_tickets)) {
    $main_tkt_id = $ticket['tkt_id'];
    $ticket_id = getTicketDisplayId($ticket);
    $script_id = $ticket['script_id'];

    $main_tkt_id_safe = esc($conn, $main_tkt_id);
    $ticket_id_safe = esc($conn, $ticket_id);
    $script_id_safe = esc($conn, $script_id);
    $customer_email_safe = esc($conn, $ticket['cust_id']);

    $customer_name = '';

    $qry_customer = "
        SELECT name
        FROM customer
        WHERE email = '$customer_email_safe'
        AND company_id = '$company_id'
        LIMIT 1
    ";
    $rs_customer = mysqli_query($conn, $qry_customer);
    $row_customer = mysqli_fetch_assoc($rs_customer);

    if (!empty($row_customer['name'])) {
        $customer_name = $row_customer['name'];
    }

    $case_type = '';
    $fee_option = '';
    $total_amc = 0;

    $qry_agreement = "
        SELECT case_type_n, muds_fee_option, fixed_fee, value_of_shares
        FROM agreement_variable
        WHERE sno = '$script_id_safe'
        LIMIT 1
    ";
    $rs_agreement = mysqli_query($conn, $qry_agreement);
    $row_agreement = mysqli_fetch_assoc($rs_agreement);

    if ($row_agreement) {
        $case_type = $row_agreement['case_type_n'];
        $fee_option = ($row_agreement['muds_fee_option'] == '1') ? 'Fixed' : 'Percentage';

        if ($row_agreement['muds_fee_option'] == '1') {
            $total_amc = num($row_agreement['fixed_fee']);
        } else {
            $total_amc = num($row_agreement['value_of_shares']);
        }
    }

    /*
    | Share price, valuation and AMC percentage.
    | These were earlier calculated directly inside the report page.
    */
    $share_price = 0;
    $no_of_shares_agreement = isset($ticket['no_of_shares']) ? num($ticket['no_of_shares']) : 0;
    $no_of_shares_as_per_rta = 0;
    $valuation_agreement = 0;
    $valuation_rta = 0;
    $amc_percent = 0;

    if (!empty($ticket['name_of_script'])) {
        $script_name_safe = esc($conn, $ticket['name_of_script']);

        $qry_share_price = "
            SELECT last_pricee
            FROM script_master_bouns_year
            WHERE script_namee = '$script_name_safe'
            LIMIT 1
        ";

        $rs_share_price = mysqli_query($conn, $qry_share_price);
        $row_share_price = mysqli_fetch_assoc($rs_share_price);

        if (!empty($row_share_price['last_pricee'])) {
            $share_price = num($row_share_price['last_pricee']);
        }
    }

    /*
    | Same fallback as old report: contract receivable amount.
    */
    $tkt_text_val = trim(preg_replace("/[0-9]/", "", $ticket_id));
    if ($tkt_text_val != '' && $customer_name != '' && $company != '') {
        $customer_name_safe = esc($conn, $customer_name);
        $tkt_text_safe = esc($conn, $tkt_text_val);
        $company_safe = esc($conn, $company);

        $qry_contract = "
            SELECT receivable_amt
            FROM contract
            WHERE distributor = '$customer_name_safe'
            AND sub_contract REGEXP '$tkt_text_safe'
            AND company = '$company_safe'
            ORDER BY sno DESC
            LIMIT 1
        ";
        $rs_contract = mysqli_query($conn, $qry_contract);
        $row_contract = mysqli_fetch_assoc($rs_contract);

        if (!empty($row_contract['receivable_amt'])) {
            $total_amc = num($row_contract['receivable_amt']);
        }
    }

    $stage_row = array(
        'stage1' => '',
        'stage2' => '',
        'stage3' => '',
        'stage4' => '',
        'stage5' => '',
        'stage6' => '',
        'stage7' => ''
    );

    $qry_stage = "
        SELECT stage1, stage2, stage3, stage4, stage5, stage6, stage7, no_of_shares_as_per_rta
        FROM stage_master_status
        WHERE company_id = '$company_id'
        AND cust_id = '$main_tkt_id_safe'
        LIMIT 1
    ";
    $rs_stage = mysqli_query($conn, $qry_stage);
    $row_stage = mysqli_fetch_assoc($rs_stage);

    if ($row_stage) {
        $stage_row = $row_stage;

        if (!empty($row_stage['no_of_shares_as_per_rta'])) {
            $no_of_shares_as_per_rta = num($row_stage['no_of_shares_as_per_rta']);
        }
    }

    $valuation_agreement = $no_of_shares_agreement * $share_price;
    $valuation_rta = $no_of_shares_as_per_rta * $share_price;

    if ($valuation_agreement > 0) {
        $amc_percent = ($total_amc * 100) / $valuation_agreement;
    }

    /*
    | Last log updated.
    */
    $last_log_updated = '';

    $qry_last_log = "
        SELECT cruent_updated
        FROM stage_status_log
        WHERE ticket_id = '$main_tkt_id_safe'
        AND status_type = '0'
        ORDER BY id DESC
        LIMIT 1
    ";

    $rs_last_log = mysqli_query($conn, $qry_last_log);
    $row_last_log = mysqli_fetch_assoc($rs_last_log);

    if (!empty($row_last_log['cruent_updated'])) {
        $last_log_updated = $row_last_log['cruent_updated'];
    }

    /*
    | Previous follow up date and bucket.
    */
    $previous_followup_date = isset($ticket['prev_follow_up_date']) ? $ticket['prev_follow_up_date'] : '';
    $next_followup_date = isset($ticket['next_follow_up_date']) ? $ticket['next_follow_up_date'] : '';
    $previous_followup_timeline = '';
    $previous_follow_date_bucket = '';

    if (!empty($previous_followup_date) && $previous_followup_date != '0000-00-00') {
        $previous_followup_timeline = date('M Y', strtotime($previous_followup_date));

        $follow_time = strtotime($previous_followup_date);
        $today_time = strtotime(date('Y-m-d'));
        $diff_days = floor(($today_time - $follow_time) / (60 * 60 * 24));

        if ($diff_days <= 15) {
            $previous_follow_date_bucket = 'Within 15 Days';
        } elseif ($diff_days <= 30) {
            $previous_follow_date_bucket = 'Within 30 Days';
        } elseif ($diff_days <= 45) {
            $previous_follow_date_bucket = 'Within 45 Days';
        } elseif ($diff_days <= 60) {
            $previous_follow_date_bucket = 'Within 60 Days';
        } else {
            $previous_follow_date_bucket = 'Older Than 60 Days';
        }
    }

    $master_dropdown = getMasterDropdown($conn, $company_id, $stage_row);

    $master_status = '';
    $payment_type = '';
    $payment_date = '';
    $remarks = '';

    $qry_revenue_master = "
        SELECT master_status, payment_type, date, remarks
        FROM revenue_due_master
        WHERE company_id = '$company_id'
        AND tkt_id = '$main_tkt_id_safe'
        LIMIT 1
    ";
    $rs_revenue_master = mysqli_query($conn, $qry_revenue_master);
    $row_revenue_master = mysqli_fetch_assoc($rs_revenue_master);

    if ($row_revenue_master) {
        $master_status = $row_revenue_master['master_status'];
        $payment_type = $row_revenue_master['payment_type'];
        $payment_date = $row_revenue_master['date'];
        $remarks = $row_revenue_master['remarks'];
    }

    $invoice_amount = 0;
    $invoice_gst = 0;

    $qry_sales_pre = "
        SELECT amt, dis_amt, cgst_amt, sgst_amt, igst_amt
        FROM sales_pre
        WHERE company_id = '$company_id'
        AND ticket_id = '$ticket_id_safe'
    ";
    $rs_sales_pre = mysqli_query($conn, $qry_sales_pre);

    while ($row_sales_pre = mysqli_fetch_assoc($rs_sales_pre)) {
        $invoice_amount += num($row_sales_pre['amt']) - num($row_sales_pre['dis_amt']);
        $invoice_gst += num($row_sales_pre['cgst_amt']) + num($row_sales_pre['sgst_amt']) + num($row_sales_pre['igst_amt']);
    }

    $received_amount = getTotalBankReceived($conn, $company, $ticket_id);

    $stage_logs = array();

    $qry_stage_logs = "
        SELECT stage_number, cruent_status
        FROM stage_status_log
        WHERE ticket_id = '$main_tkt_id_safe'
        AND status_type = '0'
    ";
    $rs_stage_logs = mysqli_query($conn, $qry_stage_logs);

    while ($row_stage_log = mysqli_fetch_assoc($rs_stage_logs)) {
        $stage_logs[] = $row_stage_log;
    }

    $total_milestone = 0;
    $total_settlement = 0;
    $milestone_due = 0;
    $milestone_not_due = 0;
    $milestone_received = 0;

    $original_date = !empty($ticket['date']) ? $ticket['date'] : date('Y-m-d');

    $dates = array(
        '30' => date('Y-m-d', strtotime($original_date.' +30 days')),
        '60' => date('Y-m-d', strtotime($original_date.' +60 days')),
        '90' => date('Y-m-d', strtotime($original_date.' +90 days')),
        '120' => date('Y-m-d', strtotime($original_date.' +120 days')),
        '150' => date('Y-m-d', strtotime($original_date.' +150 days')),
        '180' => date('Y-m-d', strtotime($original_date.' +180 days'))
    );

    $qry_milestones = "
        SELECT milestone_stage, milestone_amount
        FROM stage_milestone
        WHERE agreement_id = '$script_id_safe'
    ";
    $rs_milestones = mysqli_query($conn, $qry_milestones);

    while ($row_milestone = mysqli_fetch_assoc($rs_milestones)) {
        $milestone_stage = $row_milestone['milestone_stage'];
        $milestone_amount = num($row_milestone['milestone_amount']);

        $total_milestone += $milestone_amount;

        $milestone_stage_safe = esc($conn, $milestone_stage);

        $qry_settlement = "
            SELECT COALESCE(SUM(settlement_amount), 0) AS settlement_amount
            FROM milestone_adjustment
            WHERE admin_approval = '1'
            AND sub_ticket = '$ticket_id_safe'
            AND milestone_stage = '$milestone_stage_safe'
            AND company_id = '$company_id'
        ";
        $rs_settlement = mysqli_query($conn, $qry_settlement);
        $row_settlement = mysqli_fetch_assoc($rs_settlement);
        $settlement_amount = num($row_settlement['settlement_amount']);

        $total_settlement += $settlement_amount;

        $balance_amount = $milestone_amount - $settlement_amount;

        $received_for_stage = getBankReceivedAmount($conn, $company, $ticket_id, $milestone_stage);
        $milestone_received += $received_for_stage;

        if ($received_for_stage < $balance_amount) {
            $balance_amount = $balance_amount - $received_for_stage;

            if (isMilestoneDue($milestone_stage, $stage_logs, $dates)) {
                $milestone_due += $balance_amount;
            } else {
                $milestone_not_due += $balance_amount;
            }
        }
    }

    $settlement_amount_tkt = 0;

    $qry_final_settlement = "
        SELECT COALESCE(SUM(settlement_amount), 0) AS settlement_amount
        FROM milestone_adjustment
        WHERE milestone_stage = 'Final Payment'
        AND sub_ticket = '$ticket_id_safe'
        AND admin_approval = '1'
        AND company_id = '$company_id'
    ";
    $rs_final_settlement = mysqli_query($conn, $qry_final_settlement);
    $row_final_settlement = mysqli_fetch_assoc($rs_final_settlement);
    $settlement_amount_tkt = num($row_final_settlement['settlement_amount']);

    $refund_amt = 0;

    $qry_refund = "
        SELECT COALESCE(SUM(debit), 0) AS refund_amt
        FROM bank_trans_with_ticket
        WHERE ticket_id = '$ticket_id_safe'
        AND company_id = '$company_id'
        AND credit_not_id IS NOT NULL
    ";
    $rs_refund = mysqli_query($conn, $qry_refund);
    $row_refund = mysqli_fetch_assoc($rs_refund);
    $refund_amt = num($row_refund['refund_amt']);

    $total_receivable = round($total_amc - $received_amount - $refund_amt, 2);
    if ($total_receivable < 0) {
        $total_receivable = 0;
    }

    $final_due = 0;

    $qry_final_due = "
        SELECT id
        FROM stage_status_log
        WHERE stage_number = 7
        AND status_type = '0'
        AND ticket_id = '$main_tkt_id_safe'
        AND (cruent_status = 'LOC RECEIVED' OR cruent_status = 'CREDITED')
        LIMIT 1
    ";
    $rs_final_due = mysqli_query($conn, $qry_final_due);
    $row_final_due = mysqli_fetch_assoc($rs_final_due);

    if ($row_final_due) {
        $final_due = round($total_amc - $received_amount - $settlement_amount_tkt, 2);
    }

    $final_not_due = round($total_receivable - ($total_milestone - $total_settlement), 2);
    if ($final_not_due < 0) {
        $final_not_due = 0;
    }

    $qry_cache = "
        INSERT INTO revenue_due_report_cache
        SET
            company_id = '$company_id',
            tkt_id = '$main_tkt_id_safe',
            customer_name = '".esc($conn, $customer_name)."',
            script_name = '".esc($conn, $ticket['name_of_script'])."',
            fee_option = '".esc($conn, $fee_option)."',
            case_type = '".esc($conn, $case_type)."',
            no_of_shares_agreement = '".round($no_of_shares_agreement, 2)."',
            no_of_shares_as_per_rta = '".round($no_of_shares_as_per_rta, 2)."',
            share_price = '".round($share_price, 2)."',
            valuation_agreement = '".round($valuation_agreement, 2)."',
            valuation_rta = '".round($valuation_rta, 2)."',
            amc_percent = '".round($amc_percent, 2)."',
            last_log_updated = '".esc($conn, $last_log_updated)."',
            previous_followup_date = ".(!empty($previous_followup_date) && $previous_followup_date != '0000-00-00' ? "'".esc($conn, $previous_followup_date)."'" : "NULL").",
            next_followup_date = ".(!empty($next_followup_date) && $next_followup_date != '0000-00-00' ? "'".esc($conn, $next_followup_date)."'" : "NULL").",
            previous_followup_timeline = '".esc($conn, $previous_followup_timeline)."',
            previous_follow_date_bucket = '".esc($conn, $previous_follow_date_bucket)."',
            stage1 = '".esc($conn, $stage_row['stage1'])."',
            stage2 = '".esc($conn, $stage_row['stage2'])."',
            stage3 = '".esc($conn, $stage_row['stage3'])."',
            stage4 = '".esc($conn, $stage_row['stage4'])."',
            stage5 = '".esc($conn, $stage_row['stage5'])."',
            stage6 = '".esc($conn, $stage_row['stage6'])."',
            stage7 = '".esc($conn, $stage_row['stage7'])."',
            master_dropdown = '".esc($conn, $master_dropdown)."',
            master_status = '".esc($conn, $master_status)."',
            payment_type = '".esc($conn, $payment_type)."',
            payment_date = ".(!empty($payment_date) && $payment_date != '0000-00-00' ? "'".esc($conn, $payment_date)."'" : "NULL").",
            remarks = '".esc($conn, $remarks)."',
            total_amc = '".round($total_amc, 2)."',
            invoice_amount = '".round($invoice_amount, 2)."',
            received_amount = '".round($received_amount, 2)."',
            total_milestone = '".round($total_milestone, 2)."',
            total_settlement = '".round($total_settlement, 2)."',
            milestone_due = '".round($milestone_due, 2)."',
            milestone_not_due = '".round($milestone_not_due, 2)."',
            milestone_received = '".round($milestone_received, 2)."',
            refund_amount = '".round($refund_amt, 2)."',
            final_due = '".round($final_due, 2)."',
            final_not_due = '".round($final_not_due, 2)."',
            total_receivable = '".round($total_receivable, 2)."',
            updated_at = NOW()
        ON DUPLICATE KEY UPDATE
            customer_name = VALUES(customer_name),
            script_name = VALUES(script_name),
            fee_option = VALUES(fee_option),
            case_type = VALUES(case_type),
            no_of_shares_agreement = VALUES(no_of_shares_agreement),
            no_of_shares_as_per_rta = VALUES(no_of_shares_as_per_rta),
            share_price = VALUES(share_price),
            valuation_agreement = VALUES(valuation_agreement),
            valuation_rta = VALUES(valuation_rta),
            amc_percent = VALUES(amc_percent),
            last_log_updated = VALUES(last_log_updated),
            previous_followup_date = VALUES(previous_followup_date),
            next_followup_date = VALUES(next_followup_date),
            previous_followup_timeline = VALUES(previous_followup_timeline),
            previous_follow_date_bucket = VALUES(previous_follow_date_bucket),
            stage1 = VALUES(stage1),
            stage2 = VALUES(stage2),
            stage3 = VALUES(stage3),
            stage4 = VALUES(stage4),
            stage5 = VALUES(stage5),
            stage6 = VALUES(stage6),
            stage7 = VALUES(stage7),
            master_dropdown = VALUES(master_dropdown),
            master_status = VALUES(master_status),
            payment_type = VALUES(payment_type),
            payment_date = VALUES(payment_date),
            remarks = VALUES(remarks),
            total_amc = VALUES(total_amc),
            invoice_amount = VALUES(invoice_amount),
            received_amount = VALUES(received_amount),
            total_milestone = VALUES(total_milestone),
            total_settlement = VALUES(total_settlement),
            milestone_due = VALUES(milestone_due),
            milestone_not_due = VALUES(milestone_not_due),
            milestone_received = VALUES(milestone_received),
            refund_amount = VALUES(refund_amount),
            final_due = VALUES(final_due),
            final_not_due = VALUES(final_not_due),
            total_receivable = VALUES(total_receivable),
            updated_at = NOW()
    ";

    mysqli_query($conn, $qry_cache) or die(mysqli_error($conn).'<br>'.$qry_cache);

    $updated++;
}

$next_offset = $offset + $batch;
$pending = $total_tickets - $next_offset;

if ($pending < 0) {
    $pending = 0;
}

echo "<h3>Revenue Due Cache Update</h3>";
echo "Company ID: ".$company_id."<br>";
echo "Batch Size: ".$batch."<br>";
echo "Current Offset: ".$offset."<br>";
echo "Updated In This Run: ".$updated."<br>";
echo "Total Tickets: ".$total_tickets."<br>";
echo "Pending: ".$pending."<br>";

if ($pending > 0) {
    echo "<br>";
    echo "<a href='revenue_due_report_cache_update.php?company_id=".$company_id."&batch=".$batch."&offset=".$next_offset."'>Run Next Batch</a>";

    echo "<script>
        setTimeout(function(){
            window.location.href = 'revenue_due_report_cache_update.php?company_id=".$company_id."&batch=".$batch."&offset=".$next_offset."';
        }, 1500);
    </script>";
} else {
    echo "<br><b>All cache data updated successfully.</b>";
}
?>
