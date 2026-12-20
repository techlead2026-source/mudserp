<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 helpers */

/*
 * Stage 4 High Receivable Report - Optimized
 *
 * PHP 5.4 compatible
 *
 * Logic:
 * 1. Get latest Stage 4 record for every ticket.
 * 2. Keep only latest status = IEPF / NON IEPF CASE.
 * 3. Preload related support tickets.
 * 4. Preload customers.
 * 5. Preload contracts.
 * 6. Preload received amounts.
 * 7. Preload refund amounts.
 * 8. Calculate receivable completely in PHP arrays.
 * 9. Update matching Stage 4 records to HOLD FOR CHEQUE.
 *
 * PDC RECEIVED and HOLD FOR CHEQUE records are protected.
 */

include_once('../config.php');

date_default_timezone_set('Asia/Kolkata');
set_time_limit(0);

$company_id = 527;
$minimum_receivable = 50000;

$start_time = microtime(true);


/* =========================================================
   HELPERS
   ========================================================= */

function cronHtml($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}


/*
 * Build a safe SQL IN list.
 */
function cronSqlInValues($conn, $values)
{
    $result = array();

    foreach ($values as $value)
    {
        $value = trim($value);

        if ($value != '')
        {
            $result[] = "'" .
                mysqli_real_escape_string($conn, $value) .
                "'";
        }
    }

    $result = array_unique($result);

    if (empty($result))
    {
        return "''";
    }

    return implode(',', $result);
}


/*
 * Build listing ticket.
 */
function cronBuildListingTicket($main_ticket, $sub_ticket)
{
    $main_ticket = trim($main_ticket);
    $sub_ticket = trim($sub_ticket);

    if ($sub_ticket == '')
    {
        return $main_ticket;
    }

    if (preg_match('/^[A-Za-z]$/', $sub_ticket))
    {
        return trim($main_ticket . ' ' . $sub_ticket);
    }

    return $sub_ticket;
}


/*
 * Update Stage 4 to HOLD FOR CHEQUE.
 *
 * Safety rule:
 * Never update or insert a log when Stage 4 is already
 * PDC RECEIVED or HOLD FOR CHEQUE.
 */
 
function updateStage4ToHoldForCheque($conn, $ticket_id, $company_id)
{
    $ticket_id_sql = mysqli_real_escape_string($conn, $ticket_id);
    $company_id = (int)$company_id;

    $master_status = '';
    $log_status = '';
    $old_delivery_date = '';

    $qry_master = "
        SELECT stage4
        FROM stage_master_status
        WHERE cust_id = '".$ticket_id_sql."'
        AND company_id = '".$company_id."'
        ORDER BY id DESC
        LIMIT 1
    ";

    $rs_master = mysqli_query($conn, $qry_master);

    if (!$rs_master)
    {
        return array(
            'status' => 'error',
            'message' => mysqli_error($conn)
        );
    }

    $master_row = mysqli_fetch_assoc($rs_master);

    if ($master_row)
    {
        $master_status = strtoupper(trim($master_row['stage4']));
    }

    mysqli_free_result($rs_master);

    $qry_latest_log = "
        SELECT cruent_status, new_del_date
        FROM stage_status_log
        WHERE ticket_id = '".$ticket_id_sql."'
        AND stage_number = '4'
        AND status_type = '0'
        ORDER BY id DESC
        LIMIT 1
    ";

    $rs_latest_log = mysqli_query($conn, $qry_latest_log);

    if (!$rs_latest_log)
    {
        return array(
            'status' => 'error',
            'message' => mysqli_error($conn)
        );
    }

    $latest_log = mysqli_fetch_assoc($rs_latest_log);

    if ($latest_log)
    {
        $log_status = strtoupper(trim($latest_log['cruent_status']));
        $old_delivery_date = $latest_log['new_del_date'];
    }

    mysqli_free_result($rs_latest_log);

    $protected_statuses = array(
        'PDC RECEIVED',
        'HOLD FOR CHEQUE'
    );

    if (
        in_array($master_status, $protected_statuses) ||
        in_array($log_status, $protected_statuses)
    )
    {
        $protected_status = in_array($master_status, $protected_statuses)
            ? $master_status
            : $log_status;

        return array(
            'status' => 'skipped',
            'message' => 'Already '.$protected_status
        );
    }

    $last_status = $log_status != '' ? $log_status : $master_status;
    $last_status_sql = mysqli_real_escape_string($conn, $last_status);
    $old_delivery_date_sql = mysqli_real_escape_string(
        $conn,
        $old_delivery_date
    );
    $updated_at = date('Y-m-d h:i:sa');

    mysqli_autocommit($conn, false);

    $qry_insert_log = "
        INSERT INTO stage_status_log
        SET stage_number = '4',
            last_status = '".$last_status_sql."',
            cruent_status = 'HOLD FOR CHEQUE',
            cruent_updated = '".$updated_at."',
            ticket_id = '".$ticket_id_sql."',
            old_del_date = '".$old_delivery_date_sql."',
            created_by = 'ACCOUNTS TEAM',
            status_type = '0'
    ";

    if (!mysqli_query($conn, $qry_insert_log))
    {
        $error = mysqli_error($conn);
        mysqli_rollback($conn);
        mysqli_autocommit($conn, true);

        return array('status' => 'error', 'message' => $error);
    }

    if ($master_row)
    {
        $qry_update_master = "
            UPDATE stage_master_status
            SET stage4 = 'HOLD FOR CHEQUE'
            WHERE cust_id = '".$ticket_id_sql."'
            AND company_id = '".$company_id."'
        ";
    }
    else
    {
        $qry_update_master = "
            INSERT INTO stage_master_status
            SET stage4 = 'HOLD FOR CHEQUE',
                cust_id = '".$ticket_id_sql."',
                company_id = '".$company_id."'
        ";
    }

    if (!mysqli_query($conn, $qry_update_master))
    {
        $error = mysqli_error($conn);
        mysqli_rollback($conn);
        mysqli_autocommit($conn, true);

        return array('status' => 'error', 'message' => $error);
    }

    mysqli_commit($conn);
    mysqli_autocommit($conn, true);

    return array(
        'status' => 'updated',
        'message' => 'Stage 4 updated to HOLD FOR CHEQUE'
    );
}


/* =========================================================
   STEP 1
   PRELOAD LATEST STAGE 4 DATA
   ========================================================= */

/*
 * Instead of NOT EXISTS for every row, first find MAX(id)
 * for each ticket.
 *
 * This is generally much faster on large stage_status_log tables.
 */

$stage4_map = array();
$stage_ticket_ids = array();

$qry_stage4 = "
    SELECT
        sslt.id,
        sslt.ticket_id,
        sslt.cruent_status,
        sslt.cruent_updated
    FROM stage_status_log AS sslt

    INNER JOIN
    (
        SELECT
            ticket_id,
            MAX(id) AS max_id
        FROM stage_status_log
        WHERE stage_number = '4'
        AND status_type = '0'
        GROUP BY ticket_id
    ) AS latest
        ON latest.max_id = sslt.id

    WHERE sslt.stage_number = '4'
    AND sslt.status_type = '0'
    AND UPPER(TRIM(sslt.cruent_status)) IN
    (
        'IEPF',
        'NON IEPF CASE'
    )
";

$rs_stage4 = mysqli_query($conn, $qry_stage4);

if (!$rs_stage4)
{
    die('STAGE 4 QUERY ERROR: ' . mysqli_error($conn));
}

while ($stage = mysqli_fetch_assoc($rs_stage4))
{
    $ticket_id = trim($stage['ticket_id']);

    if ($ticket_id == '')
    {
        continue;
    }

    $status = strtoupper(trim($stage['cruent_status']));

    $stage4_map[$ticket_id] = array(
        'status' => $status,
        'updated_at' => $stage['cruent_updated']
    );

    $stage_ticket_ids[$ticket_id] = $ticket_id;
}

mysqli_free_result($rs_stage4);


/* No Stage 4 tickets */
if (empty($stage_ticket_ids))
{
    echo '<h3>Stage 4 High Receivable Report</h3>';
    echo '<p>No ticket has latest Stage 4 status IEPF or NON IEPF CASE.</p>';
    exit;
}


/* =========================================================
   STEP 2
   PRELOAD SUPPORT TICKETS
   ========================================================= */

$stage_ticket_in = cronSqlInValues($conn, $stage_ticket_ids);

$tickets = array();

$listing_ticket_ids = array();
$main_ticket_ids = array();

$customer_emails = array();
$script_ids = array();


$qry_tickets = "
    SELECT
        s.tkt_id,
        s.sub_ticket,
        s.cust_id,
        s.script_id,
        s.name_of_script
    FROM support_tktdetails AS s
    WHERE s.company_id = '" . (int)$company_id . "'
    AND
    (
        s.tkt_id IN (" . $stage_ticket_in . ")
        OR
        s.sub_ticket IN (" . $stage_ticket_in . ")
    )
";

$rs_tickets = mysqli_query($conn, $qry_tickets);

if (!$rs_tickets)
{
    die('SUPPORT TICKET QUERY ERROR: ' . mysqli_error($conn));
}


while ($ticket = mysqli_fetch_assoc($rs_tickets))
{
    $main_ticket = trim($ticket['tkt_id']);

    $sub_ticket = '';

    if (isset($ticket['sub_ticket']))
    {
        $sub_ticket = trim($ticket['sub_ticket']);
    }

    $listing_ticket = cronBuildListingTicket(
        $main_ticket,
        $sub_ticket
    );


    /*
     * Determine which ticket key belongs to Stage 4.
     */
    $stage_key = '';

    if (isset($stage4_map[$main_ticket]))
    {
        $stage_key = $main_ticket;
    }
    elseif (isset($stage4_map[$listing_ticket]))
    {
        $stage_key = $listing_ticket;
    }


    if ($listing_ticket == '' || $stage_key == '')
    {
        continue;
    }


    $ticket['main_ticket'] = $main_ticket;
    $ticket['listing_ticket'] = $listing_ticket;
    $ticket['stage_key'] = $stage_key;


    $tickets[$listing_ticket] = $ticket;

    $listing_ticket_ids[$listing_ticket] = $listing_ticket;
    $main_ticket_ids[$main_ticket] = $main_ticket;


    /*
     * Customer preload keys.
     */
    $cust_id = trim($ticket['cust_id']);

    if ($cust_id != '')
    {
        $customer_emails[$cust_id] = $cust_id;
    }


    /*
     * Contract preload keys.
     */
    $script_id = trim($ticket['script_id']);

    if ($script_id != '')
    {
        $script_ids[$script_id] = $script_id;
    }
}

mysqli_free_result($rs_tickets);


if (empty($tickets))
{
    echo '<h3>Stage 4 High Receivable Report</h3>';
    echo '<p>No related support ticket was found.</p>';
    exit;
}


$listing_ticket_in = cronSqlInValues(
    $conn,
    $listing_ticket_ids
);

$main_ticket_in = cronSqlInValues(
    $conn,
    $main_ticket_ids
);

$customer_email_in = cronSqlInValues(
    $conn,
    $customer_emails
);

$script_id_in = cronSqlInValues(
    $conn,
    $script_ids
);


/* =========================================================
   STEP 3
   PRELOAD CUSTOMERS
   ========================================================= */

$customer_map = array();


if (!empty($customer_emails))
{
    $qry_customers = "
        SELECT
            email,
            name
        FROM customer
        WHERE company_id = '" . (int)$company_id . "'
        AND email IN (" . $customer_email_in . ")
    ";

    $rs_customers = mysqli_query($conn, $qry_customers);

    if (!$rs_customers)
    {
        die('CUSTOMER QUERY ERROR: ' . mysqli_error($conn));
    }


    while ($customer = mysqli_fetch_assoc($rs_customers))
    {
        $email_key = strtolower(trim($customer['email']));

        $customer_map[$email_key] = $customer;
    }

    mysqli_free_result($rs_customers);
}


/* =========================================================
   STEP 4
   PRELOAD CONTRACT / AMC
   ========================================================= */

$contract_by_script = array();
$contract_by_ticket = array();


if (
    !empty($script_ids) ||
    !empty($main_ticket_ids) ||
    !empty($listing_ticket_ids)
)
{
    $qry_contracts = "
        SELECT
            sno,
            distributor,
            receivable_amt,
            sub_contract,
            ticket_id,
            script_id,
            customer_id,
            tkt_id
        FROM contract
        WHERE
        (
            script_id IN (" . $script_id_in . ")
            
        )
        ORDER BY sno DESC
    ";


    $rs_contracts = mysqli_query($conn, $qry_contracts);

    if (!$rs_contracts)
    {
        die('CONTRACT QUERY ERROR: ' . mysqli_error($conn));
    }


    while ($contract = mysqli_fetch_assoc($rs_contracts))
    {
        $script_key = trim($contract['script_id']);


        /*
         * Keep contracts grouped by script.
         */
        if ($script_key != '')
        {
            if (!isset($contract_by_script[$script_key]))
            {
                $contract_by_script[$script_key] = array();
            }

            $contract_by_script[$script_key][] = $contract;
        }


        /*
         * Keep first/latest contract for ticket.
         *
         * ORDER BY sno DESC means the first one is the latest.
         */
        $contract_ticket_keys = array(
            trim($contract['tkt_id']),
            trim($contract['ticket_id'])
        );


        foreach ($contract_ticket_keys as $contract_ticket_key)
        {
            if (
                $contract_ticket_key != '' &&
                !isset($contract_by_ticket[$contract_ticket_key])
            )
            {
                $contract_by_ticket[$contract_ticket_key] = $contract;
            }
        }
    }

    mysqli_free_result($rs_contracts);
}


/* =========================================================
   STEP 5
   PRELOAD RECEIVED AMOUNT
   ========================================================= */

/*
 * IMPORTANT:
 *
 * Instead of loading every transaction row and adding
 * them in PHP, aggregate SUM(credit) directly in MySQL.
 *
 * This can dramatically reduce the number of rows transferred.
 */

$received_map = array();


$qry_received = "
    SELECT
        ticket_id,
        SUM(
            CASE
                WHEN invoice_id IS NOT NULL
                AND invoice_id != ''
                AND invoice_id LIKE '%MMPL%'
                THEN credit / 1.18
                ELSE credit
            END
        ) AS total_credit
    FROM
    (
        SELECT
            ticket_id,
            credit,
            invoice_id
        FROM bank_trans_with_ticket
        WHERE company_id = '" . (int)$company_id . "'
        AND ticket_id IN (" . $listing_ticket_in . ")

        UNION ALL

        SELECT
            ticket_id,
            credit,
            invoice_id
        FROM bank_trans_with_ticket_split
        WHERE company_id = '" . (int)$company_id . "'
        AND ticket_id IN (" . $listing_ticket_in . ")
    ) AS all_transactions
    GROUP BY ticket_id
";


$rs_received = mysqli_query($conn, $qry_received);

if (!$rs_received)
{
    die('RECEIVED AMOUNT QUERY ERROR: ' . mysqli_error($conn));
}


while ($received = mysqli_fetch_assoc($rs_received))
{
    $ticket_id = trim($received['ticket_id']);

    $received_map[$ticket_id] = (float)$received['total_credit'];
}

mysqli_free_result($rs_received);


/* =========================================================
   STEP 6
   PRELOAD REFUND DEBIT
   ========================================================= */

$refund_map = array();


$qry_refunds = "
    SELECT
        ticket_id,
        COALESCE(SUM(debit), 0) AS refund_amount
    FROM bank_trans_with_ticket
    WHERE company_id = '" . (int)$company_id . "'
    AND credit_not_id IS NOT NULL
    AND ticket_id IN (" . $listing_ticket_in . ")
    GROUP BY ticket_id
";


$rs_refunds = mysqli_query($conn, $qry_refunds);

if (!$rs_refunds)
{
    die('REFUND QUERY ERROR: ' . mysqli_error($conn));
}


while ($refund = mysqli_fetch_assoc($rs_refunds))
{
    $refund_map[
        trim($refund['ticket_id'])
    ] = (float)$refund['refund_amount'];
}

mysqli_free_result($rs_refunds);


/* =========================================================
   STEP 7
   FINAL CALCULATION
   ========================================================= */

$matched_rows = array();


foreach ($tickets as $listing_ticket => $ticket)
{
    $main_ticket = $ticket['main_ticket'];

    $script_id = trim($ticket['script_id']);

    $customer_key = strtolower(
        trim($ticket['cust_id'])
    );


    /* -----------------------------------------------------
       Customer
       ----------------------------------------------------- */

    $customer_name = '';

    if (isset($customer_map[$customer_key]))
    {
        $customer_name = trim(
            $customer_map[$customer_key]['name']
        );
    }


    /* -----------------------------------------------------
       AMC / Contract
       ----------------------------------------------------- */

    $amc_value = 0;

    $ticket_text = trim(
        preg_replace('/[0-9]/', '', $listing_ticket)
    );


    /*
     * First try Script ID.
     */
    if (
        $script_id != '' &&
        isset($contract_by_script[$script_id])
    )
    {
        foreach (
            $contract_by_script[$script_id]
            as $contract
        )
        {
            $contract_customer = trim(
                $contract['distributor']
            );

            $sub_contract = trim(
                $contract['sub_contract']
            );


            /*
             * Customer validation.
             */
            if (
                $customer_name != '' &&
                $contract_customer != '' &&
                strcasecmp(
                    $customer_name,
                    $contract_customer
                ) != 0
            )
            {
                continue;
            }


            /*
             * Ticket text validation.
             */
            if (
                $ticket_text != '' &&
                $sub_contract != '' &&
                stripos(
                    $sub_contract,
                    $ticket_text
                ) === false
            )
            {
                continue;
            }


            $amc_value = (float)$contract['receivable_amt'];

            break;
        }
    }


    /*
     * Fallback: Listing ticket.
     */
    if (
        $amc_value == 0 &&
        isset($contract_by_ticket[$listing_ticket])
    )
    {
        $amc_value = (float)
            $contract_by_ticket[$listing_ticket]['receivable_amt'];
    }


    /*
     * Fallback: Main ticket.
     */
    if (
        $amc_value == 0 &&
        isset($contract_by_ticket[$main_ticket])
    )
    {
        $amc_value = (float)
            $contract_by_ticket[$main_ticket]['receivable_amt'];
    }


    /* -----------------------------------------------------
       Received
       ----------------------------------------------------- */

    $received_amount = 0;

    if (isset($received_map[$listing_ticket]))
    {
        $received_amount =
            (float)$received_map[$listing_ticket];
    }


    /* -----------------------------------------------------
       Refund
       ----------------------------------------------------- */

    $refund_amount = 0;

    if (isset($refund_map[$listing_ticket]))
    {
        $refund_amount =
            (float)$refund_map[$listing_ticket];
    }


    /* -----------------------------------------------------
       Balance Receivable
       ----------------------------------------------------- */

    /*
     * Formula:
     *
     * AMC
     * - Received
     * - Refund Debit
     */

    $total_receivable = round(
        $amc_value
        - $received_amount
        - $refund_amount,
        2
    );


    if ($total_receivable < 0)
    {
        $total_receivable = 0;
    }


    /*
     * Minimum receivable filter.
     */
    if ($total_receivable < $minimum_receivable)
    {
        continue;
    }


    /* -----------------------------------------------------
       Stage
       ----------------------------------------------------- */

    $stage_data =
        $stage4_map[$ticket['stage_key']];


    /* -----------------------------------------------------
       Update Stage 4
       ----------------------------------------------------- */

    // $update_result = updateStage4ToHoldForCheque(
        // $conn,
        // $main_ticket,
        // $company_id
    // );


    /* -----------------------------------------------------
       Store result
       ----------------------------------------------------- */

    $matched_rows[] = array(
        'main_ticket' =>
            $main_ticket,

        'listing_ticket' =>
            $listing_ticket,

        'customer_name' =>
            $customer_name,

        'script_name' =>
            $ticket['name_of_script'],

        'stage4_status' =>
            $stage_data['status'],

        'stage4_updated_at' =>
            $stage_data['updated_at'],

        'amc_value' =>
            $amc_value,

        'received_amount' =>
            $received_amount,

        'refund_amount' =>
            $refund_amount,

        'total_receivable' =>
            $total_receivable,

        'update_status' =>
            $update_result['status'],

        'update_message' =>
            $update_result['message']
    );
}


/* =========================================================
   STEP 8
   SORT
   ========================================================= */

usort(
    $matched_rows,
    function ($first, $second)
    {
        if (
            $first['total_receivable'] ==
            $second['total_receivable']
        )
        {
            return 0;
        }

        return (
            $first['total_receivable'] <
            $second['total_receivable']
        )
        ? 1
        : -1;
    }
);


/* =========================================================
   EXECUTION TIME
   ========================================================= */

$execution_time =
    round(
        microtime(true) - $start_time,
        4
    );

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>
Stage 4 High Receivable Report
</title>

<style>

body
{
    margin:20px;
    color:#222;
    font:13px Arial,sans-serif;
}

h2
{
    margin:0 0 8px;
}

.summary
{
    margin-bottom:15px;
    padding:10px;
    background:#f5f7fa;
    border:1px solid #d9dee7;
}

table
{
    width:100%;
    border-collapse:collapse;
}

th,
td
{
    padding:8px;
    border:1px solid #ccc;
    text-align:left;
    vertical-align:top;
}

th
{
    color:#fff;
    background:#34495e;
}

.number
{
    text-align:right;
    white-space:nowrap;
}

.receivable
{
    color:#c0392b;
    font-weight:bold;
}

.status
{
    color:#1565c0;
    font-weight:bold;
}

.empty
{
    padding:20px;
    text-align:center;
}

</style>

</head>

<body>

<h2>
Stage 4 High Receivable Report
</h2>

<div class="summary">

Company ID:
<b>

<?php echo (int)$company_id; ?>

</b>

  |  

Stage 4:
<b>
IEPF / NON IEPF CASE
</b>

  |  

Minimum Receivable:
<b>
Rs.

<?php echo number_format($minimum_receivable, 2); ?>

</b>

  |  

Matched:
<b>

<?php echo php8_count($matched_rows); ?>

</b>

  |  

Execution:
<b>

<?php echo $execution_time; ?>

sec
</b>

</div>

<table>

<thead>

<tr>

<th>S.No.</th>

<th>Main Ticket</th>

<th>Listing Ticket</th>

<th>Customer</th>

<th>Script</th>

<th>Latest Stage 4</th>

<th>Stage Updated On</th>

<th class="number">
AMC Value
</th>

<th class="number">
Received Amount
</th>

<th class="number">
Refund Debit
</th>

<th class="number">
Total Balance Receivable
</th>

<th>
Update Result
</th>

</tr>

</thead>

<tbody>

<?php if (empty($matched_rows)) { ?>

<tr>

<td colspan="12" class="empty">

No record matched both conditions.

</td>

</tr>

<?php } else { ?>

<?php foreach (
    $matched_rows
    as $index => $matched
) { ?>

<tr>

<td>
<?php echo $index + 1; ?>
</td>

<td>
<?php echo cronHtml(
    $matched['main_ticket']
); ?>
</td>

<td>
<?php echo cronHtml(
    $matched['listing_ticket']
); ?>
</td>

<td>
<?php echo cronHtml(
    $matched['customer_name']
); ?>
</td>

<td>
<?php echo cronHtml(
    $matched['script_name']
); ?>
</td>

<td class="status">
<?php echo cronHtml(
    $matched['stage4_status']
); ?>
</td>

<td>
<?php echo cronHtml(
    $matched['stage4_updated_at']
); ?>
</td>

<td class="number">
<?php echo number_format(
    $matched['amc_value'],
    2
); ?>
</td>

<td class="number">
<?php echo number_format(
    $matched['received_amount'],
    2
); ?>
</td>

<td class="number">
<?php echo number_format(
    $matched['refund_amount'],
    2
); ?>
</td>

<td class="number receivable">
<?php echo number_format(
    $matched['total_receivable'],
    2
); ?>
</td>

<td>
<b>
<?php echo cronHtml(
    strtoupper($matched['update_status'])
); ?>
</b>
<br>
<?php echo cronHtml(
    $matched['update_message']
); ?>
</td>

</tr>

<?php } ?>

<?php } ?>

</tbody>

</table>

<p>

<b>
REPORT COMPLETED:
</b>

<?php echo date(
    'd-m-Y h:i:s A'
); ?>

</p>

</body>

</html>