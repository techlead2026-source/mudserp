<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 helpers */

include_once('../config.php');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

set_time_limit(300);

$company_id = 527;
$company    = 'Muds Management Private Limited';
$user_id    = 'techteam2';

/*
|--------------------------------------------------------------------------
| Settings
|--------------------------------------------------------------------------
*/

$required_distinct_names = 50000;
$bank_batch_size         = 1000000;
$sql_batch_size          = 500000;
$maximum_bank_batches    = 20000;
  
$required_distinct_names = 500000; 
$bank_batch_size         = 1000000;
$sql_batch_size          = 5000000;
$maximum_bank_batches    = 200000;
$start_time = microtime(true);

/*
|--------------------------------------------------------------------------
| Helper Functions
|--------------------------------------------------------------------------
*/

function safe_output($value)
{
    if ($value === null || $value === '') {
        return '-';
    }

    return htmlspecialchars(
        $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function normalize_value($value)
{
    return strtolower(trim($value));
}

function create_sql_in_values($conn, $values)
{
    $safe_values = array();

    foreach ($values as $value) {
        $safe_values[] = "'".mysqli_real_escape_string(
            $conn,
            $value
        )."'";
    }

    return implode(',', $safe_values);
}

function update_payment_received_leads($conn, $dry_run_rows, $company, $user_id, $batch_size)
{
    $ready_lead_ids = array();

    foreach ($dry_run_rows as $row) {
        if ($row['dry_run_result'] != 'Ready For Update') {
            continue;
        }

        $lead_id = (int) $row['lead_sno'];

        if ($lead_id > 0) {
            $ready_lead_ids[$lead_id] = $lead_id;
        }
    }

    if (empty($ready_lead_ids)) {
        return array(
            'success' => true,
            'candidate' => 0,
            'updated' => 0,
            'logs_inserted' => 0,
            'skipped' => 0,
            'message' => 'No Ready For Update leads found.'
        );
    }

    $company_safe = mysqli_real_escape_string($conn, $company);
    $user_id_safe = mysqli_real_escape_string($conn, $user_id);

    mysqli_query($conn, "DROP TEMPORARY TABLE IF EXISTS tmp_payment_received_update");

    $qry_create_temp = "
        CREATE TEMPORARY TABLE tmp_payment_received_update
        (
            lead_id BIGINT NOT NULL,
            PRIMARY KEY (lead_id)
        ) ENGINE = MEMORY
    ";

    if (!mysqli_query($conn, $qry_create_temp)) {
        return array(
            'success' => false,
            'candidate' => php8_count($ready_lead_ids),
            'updated' => 0,
            'logs_inserted' => 0,
            'skipped' => 0,
            'message' => 'Temporary table error: '.mysqli_error($conn)
        );
    }

    $lead_batches = array_chunk(array_values($ready_lead_ids), $batch_size);

    foreach ($lead_batches as $lead_batch) {
        $values = array();

        foreach ($lead_batch as $lead_id) {
            $values[] = '('.(int) $lead_id.')';
        }

        if (!empty($values)) {
            $qry_temp_insert = "
                INSERT IGNORE INTO tmp_payment_received_update (lead_id)
                VALUES ".implode(',', $values)."
            ";

            if (!mysqli_query($conn, $qry_temp_insert)) {
                mysqli_query($conn, "DROP TEMPORARY TABLE IF EXISTS tmp_payment_received_update");

                return array(
                    'success' => false,
                    'candidate' => php8_count($ready_lead_ids),
                    'updated' => 0,
                    'logs_inserted' => 0,
                    'skipped' => 0,
                    'message' => 'Candidate insert error: '.mysqli_error($conn)
                );
            }
        }
    }

    $original_candidate_count = php8_count($ready_lead_ids);
    mysqli_autocommit($conn, false);

    $qry_remove_invalid = "
        DELETE temp
        FROM tmp_payment_received_update AS temp
        LEFT JOIN lead_info AS li
            ON li.sno = temp.lead_id
        LEFT JOIN lead_logs_trans AS payment_log
            ON payment_log.lead_id = temp.lead_id
            AND payment_log.visits = 'Payment Received'
        WHERE li.sno IS NULL
        OR li.status IN ('Repeat New Lead', 'Duplicate Lead', 'Payment Received')
        OR payment_log.sno IS NOT NULL
    ";

    if (!mysqli_query($conn, $qry_remove_invalid)) {
        mysqli_rollback($conn);
        mysqli_autocommit($conn, true);
        mysqli_query($conn, "DROP TEMPORARY TABLE IF EXISTS tmp_payment_received_update");

        return array(
            'success' => false,
            'candidate' => $original_candidate_count,
            'updated' => 0,
            'logs_inserted' => 0,
            'skipped' => 0,
            'message' => 'Final validation error: '.mysqli_error($conn)
        );
    }

    $rs_valid_count = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM tmp_payment_received_update"
    );

    if (!$rs_valid_count) {
        mysqli_rollback($conn);
        mysqli_autocommit($conn, true);
        mysqli_query($conn, "DROP TEMPORARY TABLE IF EXISTS tmp_payment_received_update");

        return array(
            'success' => false,
            'candidate' => $original_candidate_count,
            'updated' => 0,
            'logs_inserted' => 0,
            'skipped' => 0,
            'message' => 'Candidate count error: '.mysqli_error($conn)
        );
    }

    $valid_count_row = mysqli_fetch_assoc($rs_valid_count);
    $valid_candidate_count = (int) $valid_count_row['total'];
    $inserted_logs = 0;
    $updated_leads = 0;

    if ($valid_candidate_count > 0) {
        $qry_insert_logs = "
            INSERT INTO lead_logs_trans
                (visits, lead_id, user_id, comment, company)
            SELECT
                'Payment Received',
                li.sno,
                '".$user_id_safe."',
                CONCAT(
                    'Lead status has been updated from ',
                    COALESCE(li.status, ''),
                    ' to Payment Received'
                ),
                '".$company_safe."'
            FROM tmp_payment_received_update AS temp
            INNER JOIN lead_info AS li
                ON li.sno = temp.lead_id
        ";

        if (!mysqli_query($conn, $qry_insert_logs)) {
            mysqli_rollback($conn);
            mysqli_autocommit($conn, true);
            mysqli_query($conn, "DROP TEMPORARY TABLE IF EXISTS tmp_payment_received_update");

            return array(
                'success' => false,
                'candidate' => $original_candidate_count,
                'updated' => 0,
                'logs_inserted' => 0,
                'skipped' => 0,
                'message' => 'Payment log insert error: '.mysqli_error($conn)
            );
        }

        $inserted_logs = mysqli_affected_rows($conn);

        $qry_update_leads = "
            UPDATE lead_info AS li
            INNER JOIN tmp_payment_received_update AS temp
                ON temp.lead_id = li.sno
            SET li.status = 'Payment Received'
        ";

        if (!mysqli_query($conn, $qry_update_leads)) {
            mysqli_rollback($conn);
            mysqli_autocommit($conn, true);
            mysqli_query($conn, "DROP TEMPORARY TABLE IF EXISTS tmp_payment_received_update");

            return array(
                'success' => false,
                'candidate' => $original_candidate_count,
                'updated' => 0,
                'logs_inserted' => 0,
                'skipped' => 0,
                'message' => 'Lead status update error: '.mysqli_error($conn)
            );
        }

        $updated_leads = mysqli_affected_rows($conn);
    }

    mysqli_commit($conn);
    mysqli_autocommit($conn, true);
    mysqli_query($conn, "DROP TEMPORARY TABLE IF EXISTS tmp_payment_received_update");

    return array(
        'success' => true,
        'candidate' => $original_candidate_count,
        'updated' => $updated_leads,
        'logs_inserted' => $inserted_logs,
        'skipped' => $original_candidate_count - $valid_candidate_count,
        'message' => 'Payment Received update completed successfully.'
    );
}

/*
|--------------------------------------------------------------------------
| STEP 1: Latest 500 distinct bank customer names preload
|--------------------------------------------------------------------------
|
| यहां GROUP BY नहीं लगेगा।
| sno DESC indexed reading होगी।
|
*/

$paid_customers    = array();
$last_sno          = 0;
$bank_batch_number = 0;
$bank_rows_checked = 0;
$bank_query_count  = 0;

while (
    php8_count($paid_customers) < $required_distinct_names
    && $bank_batch_number < $maximum_bank_batches
) {
    $bank_batch_number++;
    $bank_query_count++;

    $sno_condition = '';

    if ($last_sno > 0) {
        $sno_condition = "
            AND sno < '".$last_sno."'
        ";
    }

    $qry_bank = "
        SELECT
            sno,
            name
        FROM bank_trans_with_ticket
        WHERE company_id = '".$company_id."'
        AND name IS NOT NULL
        AND name != ''
        ".$sno_condition."
        ORDER BY sno DESC
        LIMIT ".$bank_batch_size."
    ";

    $rs_bank = mysqli_query($conn, $qry_bank);

    if (!$rs_bank) {
        die(
            'Bank transaction query error: '
            .mysqli_error($conn)
        );
    }

    $current_batch_rows = 0;

    while ($row_bank = mysqli_fetch_assoc($rs_bank)) {
        $current_batch_rows++;
        $bank_rows_checked++;

        $transaction_sno = (int) $row_bank['sno'];
        $customer_name   = $row_bank['name'];

        $last_sno = $transaction_sno;

        if ($customer_name == '') {
            continue;
        }

        $customer_key = normalize_value($customer_name);

        if (!isset($paid_customers[$customer_key])) {
            $paid_customers[$customer_key] = array(
                'customer_name'      => $customer_name,
                'transaction_sno'    => $transaction_sno
            );
        }

        if (
            php8_count($paid_customers)
            >= $required_distinct_names
        ) {
            break;
        }
    }

    /*
     * Further transactions available नहीं हैं।
     */
    if ($current_batch_rows < $bank_batch_size) {
        break;
    }
}

/*
|--------------------------------------------------------------------------
| STEP 2: Customer table preload
|--------------------------------------------------------------------------
*/

$customer_preload    = array();
$customer_query_count = 0;
$customer_names       = array();

foreach ($paid_customers as $paid_customer) {
    $customer_names[] = $paid_customer['customer_name'];
}

$customer_name_batches = array_chunk(
    $customer_names,
    $sql_batch_size
);

foreach ($customer_name_batches as $name_batch) {
    if (empty($name_batch)) {
        continue;
    }

    $customer_query_count++;

    $customer_name_list = create_sql_in_values(
        $conn,
        $name_batch
    );

    $qry_customer = "
        SELECT
            sno,
            name,
            email,
            contact
        FROM customer
        WHERE company_id = '".$company_id."'
        AND name IN (".$customer_name_list.")
    ";

    $rs_customer = mysqli_query(
        $conn,
        $qry_customer
    );

    if (!$rs_customer) {
        die(
            'Customer preload query error: '
            .mysqli_error($conn)
        );
    }

    while (
        $row_customer = mysqli_fetch_assoc($rs_customer)
    ) {
        $customer_key = normalize_value(
            $row_customer['name']
        );

        if (!isset($customer_preload[$customer_key])) {
            $customer_preload[$customer_key] = array();
        }

        $customer_preload[$customer_key][] = $row_customer;
    }
}

/*
|--------------------------------------------------------------------------
| STEP 3: Customer emails collect करो
|--------------------------------------------------------------------------
*/

$customer_emails = array();

foreach ($customer_preload as $customer_records) {
    foreach ($customer_records as $customer_record) {
        $email = trim($customer_record['email']);

        if ($email == '') {
            continue;
        }

        $email_key = normalize_value($email);

        if (!isset($customer_emails[$email_key])) {
            $customer_emails[$email_key] = $email;
        }
    }
}

/*
|--------------------------------------------------------------------------
| STEP 4: Lead table preload
|--------------------------------------------------------------------------
|
| Lead query email IN के through चलेगी।
| Contact exact matching PHP array में होगी।
|
*/

$lead_preload     = array();
$lead_query_count = 0;

$email_batches = array_chunk(
    array_values($customer_emails),
    $sql_batch_size
);

foreach ($email_batches as $email_batch) {
    if (empty($email_batch)) {
        continue;
    }

    $lead_query_count++;

    $email_list = create_sql_in_values(
        $conn,
        $email_batch
    );

    $qry_lead = "
        SELECT
            sno,
            email,
            contact,
            status
        FROM lead_info
        WHERE email IN (".$email_list.")
    ";

    $rs_lead = mysqli_query(
        $conn,
        $qry_lead
    );

    if (!$rs_lead) {
        die(
            'Lead preload query error: '
            .mysqli_error($conn)
        );
    }

    while ($row_lead = mysqli_fetch_assoc($rs_lead)) {
        $lead_key =
            normalize_value($row_lead['email'])
            .'|'.
            normalize_value($row_lead['contact']);

        if (!isset($lead_preload[$lead_key])) {
            $lead_preload[$lead_key] = array();
        }

        $lead_preload[$lead_key][] = $row_lead;
    }
}

/*
|--------------------------------------------------------------------------
| STEP 5: All matched lead IDs collect करो
|--------------------------------------------------------------------------
*/

$lead_ids = array();

foreach ($lead_preload as $lead_records) {
    foreach ($lead_records as $lead_record) {
        $lead_sno = (int) $lead_record['sno'];

        if ($lead_sno > 0) {
            $lead_ids[$lead_sno] = $lead_sno;
        }
    }
}

/*
|--------------------------------------------------------------------------
| STEP 6: Payment Received logs preload
|--------------------------------------------------------------------------
|
| केवल required lead IDs के logs load होंगे।
|
*/

$payment_log_preload = array();
$log_query_count     = 0;

$lead_id_batches = array_chunk(
    array_values($lead_ids),
    $sql_batch_size
);

foreach ($lead_id_batches as $lead_id_batch) {
    if (empty($lead_id_batch)) {
        continue;
    }

    $log_query_count++;

    $safe_lead_ids = array();

    foreach ($lead_id_batch as $lead_id) {
        $safe_lead_ids[] = (int) $lead_id;
    }

    $lead_id_list = implode(',', $safe_lead_ids);

    $qry_logs = "
        SELECT DISTINCT
            lead_id
        FROM lead_logs_trans
        WHERE visits = 'Payment Received'
        AND lead_id IN (".$lead_id_list.") AND company = 'Muds Management Private Limited'
    ";

    $rs_logs = mysqli_query(
        $conn,
        $qry_logs
    );

    if (!$rs_logs) {
        die(
            'Lead log preload query error: '
            .mysqli_error($conn)
        );
    }

    while ($row_log = mysqli_fetch_assoc($rs_logs)) {
        $log_lead_id = (int) $row_log['lead_id'];

        $payment_log_preload[$log_lead_id] = true;
    }
}

/*
|--------------------------------------------------------------------------
| STEP 7: Preloaded arrays से final dry-run result बनाओ
|--------------------------------------------------------------------------
|
| यहां से आगे कोई SQL query नहीं चलेगी।
|
*/

$dry_run_rows = array();

foreach ($paid_customers as $customer_key => $paid_customer) {
    $base_row = array(
        'customer_name'       => $paid_customer['customer_name'],
        'last_transaction_id' => $paid_customer['transaction_sno'],
        'customer_sno'        => '',
        'matched_customer_name' => '',
        'customer_email'      => '',
        'customer_contact'    => '',
        'lead_sno'            => '',
        'current_lead_status' => '',
        'dry_run_result'      => ''
    );

    /*
    |--------------------------------------------------------------------------
    | Customer not found
    |--------------------------------------------------------------------------
    */

    if (
        !isset($customer_preload[$customer_key])
        || empty($customer_preload[$customer_key])
    ) {
        $base_row['dry_run_result'] = 'Customer Not Found';

        $dry_run_rows[] = $base_row;

        continue;
    }

    /*
    |--------------------------------------------------------------------------
    | Same name के multiple customers possible हैं।
    |--------------------------------------------------------------------------
    */

    foreach (
        $customer_preload[$customer_key]
        as $customer_record
    ) {
        $customer_row = $base_row;

        $customer_row['customer_sno'] =
            $customer_record['sno'];

        $customer_row['matched_customer_name'] =
            $customer_record['name'];

        $customer_row['customer_email'] =
            $customer_record['email'];

        $customer_row['customer_contact'] =
            $customer_record['contact'];

        $lead_key =
            normalize_value($customer_record['email'])
            .'|'.
            normalize_value($customer_record['contact']);

        /*
        |--------------------------------------------------------------------------
        | Lead not found
        |--------------------------------------------------------------------------
        */

        if (
            !isset($lead_preload[$lead_key])
            || empty($lead_preload[$lead_key])
        ) {
            $customer_row['dry_run_result'] =
                'Lead Not Found';

            $dry_run_rows[] = $customer_row;

            continue;
        }

        /*
        |--------------------------------------------------------------------------
        | Same email/contact के multiple leads possible हैं।
        |--------------------------------------------------------------------------
        */

        foreach (
            $lead_preload[$lead_key]
            as $lead_record
        ) {
            $lead_row = $customer_row;

            $lead_sno   = (int) $lead_record['sno'];
            $lead_status = trim($lead_record['status']);

            $lead_row['lead_sno'] =
                $lead_sno;

            $lead_row['current_lead_status'] =
                $lead_status;

            if (
                $lead_status == 'Repeat New Lead'
                || $lead_status == 'Duplicate Lead'
            ) {
                $lead_row['dry_run_result'] =
                    'Excluded Lead Status';

            } elseif (
                $lead_status == 'Payment Received'
            ) {
                $lead_row['dry_run_result'] =
                    'Already Payment Received Status';

            } elseif (
                isset($payment_log_preload[$lead_sno])
            ) {
                $lead_row['dry_run_result'] =
                    'Payment Received Log Already Exists';

            } else {
                $lead_row['dry_run_result'] =
                    'Ready For Update';
            }

            $dry_run_rows[] = $lead_row;
        }
    }
}

/*
|--------------------------------------------------------------------------
| STEP 8: Transaction ID DESC sorting
|--------------------------------------------------------------------------
*/

usort(
    $dry_run_rows,
    function ($first_row, $second_row) {
        $first_id = (int)
            $first_row['last_transaction_id'];

        $second_id = (int)
            $second_row['last_transaction_id'];

        if ($first_id == $second_id) {
            return 0;
        }

        return ($first_id > $second_id) ? -1 : 1;
    }
);

/*
|--------------------------------------------------------------------------
| STEP 9: Update action
|--------------------------------------------------------------------------
*/

$update_result = array();

if (
    isset($_GET['update_payment_received'])
    && $_GET['update_payment_received'] == 'yes'
) {
    $update_result = update_payment_received_leads(
        $conn,
        $dry_run_rows,
        $company,
        $user_id,
        200
    );
 
    if ($update_result['success']) {
        $redirect_url = basename($_SERVER['PHP_SELF'])
            .'?update_success=1'
            .'&updated='.(int) $update_result['updated']
            .'&logs='.(int) $update_result['logs_inserted']
            .'&skipped='.(int) $update_result['skipped'];

        header('Location: '.$redirect_url);
        exit;
    }
}

/*
|--------------------------------------------------------------------------
| STEP 10: Summary counters
|--------------------------------------------------------------------------
*/

$total_rows            = 0;
$ready_count           = 0;
$customer_not_found    = 0;
$lead_not_found        = 0;
$already_status_count  = 0;
$already_log_count     = 0;
$excluded_status_count = 0;

foreach ($dry_run_rows as $count_row) {
    $total_rows++;

    $result = $count_row['dry_run_result'];

    if ($result == 'Ready For Update') {
        $ready_count++;

    } elseif ($result == 'Customer Not Found') {
        $customer_not_found++;

    } elseif ($result == 'Lead Not Found') {
        $lead_not_found++;

    } elseif (
        $result == 'Already Payment Received Status'
    ) {
        $already_status_count++;

    } elseif (
        $result
        == 'Payment Received Log Already Exists'
    ) {
        $already_log_count++;

    } elseif ($result == 'Excluded Lead Status') {
        $excluded_status_count++;
    }
}

$total_query_count =
    $bank_query_count
    + $customer_query_count
    + $lead_query_count
    + $log_query_count;

$execution_time = round(
    microtime(true) - $start_time,
    2
);

$displayed_rows = 0;

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <title>Payment Received Dry Run</title>

    <style>
        body {
            margin: 0;
            padding: 20px;
            color: #333333;
            background: #f5f6f8;
            font-family: Arial, sans-serif;
            font-size: 13px;
        }

        h2 {
            margin-top: 0;
        }

        .notice {
            padding: 12px 15px;
            margin-bottom: 15px;
            color: #856404;
            background: #fff3cd;
            border: 1px solid #ffeeba;
            border-radius: 4px;
        }

        .summary {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }

        .summary-box {
            min-width: 145px;
            padding: 12px 15px;
            background: #ffffff;
            border: 1px solid #dddddd;
            border-radius: 4px;
        }

        .summary-box strong {
            display: block;
            margin-bottom: 6px;
            color: #555555;
            font-size: 12px;
        }

        .summary-value {
            color: #222222;
            font-size: 18px;
            font-weight: bold;
        }

        .table-wrapper {
            width: 100%;
            max-height: 650px;
            overflow: auto;
            background: #ffffff;
            border: 1px solid #dddddd;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
        }

        th,
        td {
            padding: 8px;
            border: 1px solid #dddddd;
            text-align: left;
            white-space: nowrap;
        }

        th {
            position: sticky;
            top: 0;
            z-index: 2;
            color: #ffffff;
            background: #34495e;
        }

        tbody tr:hover {
            background: #f8f9fa;
        }

        .ready {
            color: #155724;
            background: #d4edda;
            font-weight: bold;
        }

        .empty-result {
            padding: 20px;
            color: #721c24;
            background: #f8d7da;
            text-align: center;
            font-weight: bold;
        }

        .update-success {
            padding: 12px 15px;
            margin-bottom: 15px;
            color: #155724;
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 4px;
        }

        .update-error {
            padding: 12px 15px;
            margin-bottom: 15px;
            color: #721c24;
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            border-radius: 4px;
        }

        .update-action {
            margin-bottom: 15px;
            padding: 15px;
            background: #ffffff;
            border: 1px solid #dddddd;
            border-radius: 4px;
        }

        .update-button {
            padding: 10px 18px;
            color: #ffffff;
            background: #28a745;
            border: 0;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        .update-button:hover {
            background: #218838;
        }

        .update-button:disabled {
            cursor: not-allowed;
            background: #999999;
        }
    </style>
</head>

<body>

<h2>Payment Received – Preloaded Dry Run</h2>

<?php if (isset($_GET['update_success'])) { ?>

    <div class="update-success">
        <strong>Update completed successfully.</strong><br>
        Updated Leads:
        <?php echo isset($_GET['updated']) ? (int) $_GET['updated'] : 0; ?>
        &nbsp; | &nbsp;
        Inserted Logs:
        <?php echo isset($_GET['logs']) ? (int) $_GET['logs'] : 0; ?>
        &nbsp; | &nbsp;
        Skipped During Final Check:
        <?php echo isset($_GET['skipped']) ? (int) $_GET['skipped'] : 0; ?>
    </div>

<?php } ?>

<?php if (!empty($update_result) && !$update_result['success']) { ?>

    <div class="update-error">
        <strong>Update failed:</strong>
        <?php echo safe_output($update_result['message']); ?>
    </div>

<?php } ?>

<div class="notice">
    <strong>Dry Run Only:</strong>
    No lead status has been updated and no log has been inserted.
    All matching is performed from preloaded PHP arrays.
</div>

<div class="summary">

    <div class="summary-box">
        <strong>Bank Rows Checked</strong>

        <div class="summary-value">
            <?php echo $bank_rows_checked; ?>
        </div>
    </div>

    <div class="summary-box">
        <strong>Distinct Paid Names</strong>

        <div class="summary-value">
            <?php echo php8_count($paid_customers); ?>
        </div>
    </div>

    <div class="summary-box">
        <strong>Customers Preloaded</strong>

        <div class="summary-value">
            <?php
            $customer_preload_count = 0;

            foreach (
                $customer_preload as $customer_records
            ) {
                $customer_preload_count +=
                    php8_count($customer_records);
            }

            echo $customer_preload_count;
            ?>
        </div>
    </div>

    <div class="summary-box">
        <strong>Leads Preloaded</strong>

        <div class="summary-value">
            <?php echo php8_count($lead_ids); ?>
        </div>
    </div>

    <div class="summary-box">
        <strong>Payment Logs Preloaded</strong>

        <div class="summary-value">
            <?php echo php8_count($payment_log_preload); ?>
        </div>
    </div>

    <div class="summary-box">
        <strong>Total SQL Queries</strong>

        <div class="summary-value">
            <?php echo $total_query_count; ?>
        </div>
    </div>

    <div class="summary-box">
        <strong>Total Result Rows</strong>

        <div class="summary-value">
            <?php echo $total_rows; ?>
        </div>
    </div>

    <div class="summary-box">
        <strong>Ready For Update</strong>

        <div class="summary-value">
            <?php echo $ready_count; ?>
        </div>
    </div>

    <div class="summary-box">
        <strong>Customer Not Found</strong>

        <div class="summary-value">
            <?php echo $customer_not_found; ?>
        </div>
    </div>

    <div class="summary-box">
        <strong>Lead Not Found</strong>

        <div class="summary-value">
            <?php echo $lead_not_found; ?>
        </div>
    </div>

    <div class="summary-box">
        <strong>Already Payment Status</strong>

        <div class="summary-value">
            <?php echo $already_status_count; ?>
        </div>
    </div>

    <div class="summary-box">
        <strong>Payment Log Exists</strong>

        <div class="summary-value">
            <?php echo $already_log_count; ?>
        </div>
    </div>

    <div class="summary-box">
        <strong>Excluded Status</strong>

        <div class="summary-value">
            <?php echo $excluded_status_count; ?>
        </div>
    </div>

    <div class="summary-box">
        <strong>Execution Time</strong>

        <div class="summary-value">
            <?php echo $execution_time; ?> sec
        </div>
    </div>

</div>

<div class="update-action">
    <form
        method="post"
        onsubmit="return confirm('Are you sure you want to update <?php echo (int) $ready_count; ?> leads to Payment Received?');"
    >
        <input
            type="hidden"
            name="update_payment_received"
            value="yes"
        >

        <button
            type="submit"
            class="update-button"
            <?php
            if ($ready_count == 0) {
                echo 'disabled="disabled"';
            }
            ?>
        >
            Update <?php echo (int) $ready_count; ?> Leads To Payment Received
        </button>
    </form>
</div>

<div class="table-wrapper">

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Transaction ID</th>
                <th>Bank Customer Name</th>
                <th>Customer ID</th>
                <th>Matched Customer</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Lead ID</th>
                <th>Current Lead Status</th>
                <th>Dry Run Result</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach ($dry_run_rows as $row) { ?>

            <?php
            /*
             * केवल Ready For Update records display होंगे।
             */
            if (
                $row['dry_run_result']
                != 'Ready For Update'
            ) {
                continue;
            }

            $displayed_rows++;
            ?>

            <tr>
                <td>
                    <?php echo $displayed_rows; ?>
                </td>

                <td>
                    <?php
                    echo safe_output(
                        $row['last_transaction_id']
                    );
                    ?>
                </td>

                <td>
                    <?php
                    echo safe_output(
                        $row['customer_name']
                    );
                    ?>
                </td>

                <td>
                    <?php
                    echo safe_output(
                        $row['customer_sno']
                    );
                    ?>
                </td>

                <td>
                    <?php
                    echo safe_output(
                        $row['matched_customer_name']
                    );
                    ?>
                </td>

                <td>
                    <?php
                    echo safe_output(
                        $row['customer_email']
                    );
                    ?>
                </td>

                <td>
                    <?php
                    echo safe_output(
                        $row['customer_contact']
                    );
                    ?>
                </td>

                <td>
                    <?php
                    echo safe_output(
                        $row['lead_sno']
                    );
                    ?>
                </td>

                <td>
                    <?php
                    echo safe_output(
                        $row['current_lead_status']
                    );
                    ?>
                </td>

                <td class="ready">
                    Ready For Update
                </td>
            </tr>

        <?php } ?>

        <?php if ($displayed_rows == 0) { ?>

            <tr>
                <td colspan="10" class="empty-result">
                    No Ready For Update records found.
                </td>
            </tr>

        <?php } ?>

        </tbody>
    </table>

</div>

</body>
</html>
