<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 helpers */

/*
 * Stage 4 / Stage 5 Customer High Receivable Report
 *
 * PHP 5.4 compatible
 *
 * LOGIC:
 *
 * 1. Find latest Stage 4 record for every ticket.
 * 2. Find latest Stage 5 record for every ticket.
 * 3. Keep tickets where:
 *       Stage 4 = IEPF
 *       OR
 *       Stage 4 = NON IEPF CASE AND Stage 5 = NON IEPF SCAN
 *
 * 4. Find customers belonging to those qualifying tickets.
 * 5. Load ALL tickets of those customers.
 * 6. Calculate receivable for every ticket:
 *
 *       AMC
 *       - Received
 *       - Refund Debit
 *
 * 7. SUM all ticket receivables customer-wise.
 * 8. Keep customer only when total receivable >= Rs.100,000.
 * 9. Update Stage 4 of ALL distinct tickets of every qualifying
 *    customer to UPDATE AGREEMENT.
 * 10. Display all customer tickets with their update result.
 *
 * IMPORTANT:
 * Rs.100,000 condition is CUSTOMER LEVEL, NOT TICKET LEVEL.
 *
 * PDC RECEIVED and UPDATE AGREEMENT records are protected.
 */

include_once('../config.php');

date_default_timezone_set('Asia/Kolkata');
set_time_limit(0);

$company_id = 527;
$minimum_receivable = 50000;
$company_name = 'Muds Management Private Limited';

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
 * Update Stage 4 to UPDATE AGREEMENT.
 *
 * Safety rule:
 * Never update or insert a log when Stage 4 is already
 * PDC RECEIVED or UPDATE AGREEMENT.
 */
function updateStage4ToHoldForCheque($conn, $ticket_id, $company_id)
{
	// return null;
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

        if (isset($latest_log['new_del_date']))
        {
            $old_delivery_date = $latest_log['new_del_date'];
        }
    }

    mysqli_free_result($rs_latest_log);


    $protected_statuses = array(
        'PDC RECEIVED',
        'UPDATE AGREEMENT'
    );


    if (
        in_array($master_status, $protected_statuses) ||
        in_array($log_status, $protected_statuses)
    )
    {
        $protected_status = in_array(
            $master_status,
            $protected_statuses
        )
            ? $master_status
            : $log_status;

        return array(
            'status' => 'skipped',
            'message' => 'Already '.$protected_status
        );
    }


    $last_status = $log_status != ''
        ? $log_status
        : $master_status;

    $last_status_sql = mysqli_real_escape_string(
        $conn,
        $last_status
    );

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
            cruent_status = 'UPDATE AGREEMENT',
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

        return array(
            'status' => 'error',
            'message' => $error
        );
    }


    if ($master_row)
    {
        $qry_update_master = "
            UPDATE stage_master_status
            SET stage4 = 'UPDATE AGREEMENT'
            WHERE cust_id = '".$ticket_id_sql."'
            AND company_id = '".$company_id."'
        ";
    }
    else
    {
        $qry_update_master = "
            INSERT INTO stage_master_status
            SET stage4 = 'UPDATE AGREEMENT',
                cust_id = '".$ticket_id_sql."',
                company_id = '".$company_id."'
        ";
    }


    if (!mysqli_query($conn, $qry_update_master))
    {
        $error = mysqli_error($conn);

        mysqli_rollback($conn);
        mysqli_autocommit($conn, true);

        return array(
            'status' => 'error',
            'message' => $error
        );
    }


    mysqli_commit($conn);
    mysqli_autocommit($conn, true);


    return array(
        'status' => 'updated',
        'message' => 'Stage 4 updated to UPDATE AGREEMENT'
    );
}


/* =========================================================
   STEP 1
   FIND QUALIFYING STAGE 4 + STAGE 5 TICKETS
   ========================================================= */

/*
 * Qualifying condition:
 *
 * Latest Stage 4:
 *      IEPF
 *      OR
 *      NON IEPF CASE
 *
 * AND
 *
 * Latest Stage 5:
 *      NON IEPF SCAN
 */

$stage4_map = array();
$stage_ticket_ids = array();


// $qry_stage4 = "
    // SELECT
        // ss4.id,
        // ss4.ticket_id,
        // ss4.cruent_status,
        // ss4.cruent_updated
    // FROM stage_status_log AS ss4

    // INNER JOIN
    // (
        // SELECT
            // ticket_id,
            // MAX(id) AS max_id
        // FROM stage_status_log
        // WHERE stage_number = '4'
        // AND status_type = '0'
        // GROUP BY ticket_id
    // ) AS latest4
        // ON latest4.max_id = ss4.id

    // INNER JOIN
    // (
        // SELECT
            // ticket_id,
            // MAX(id) AS max_id
        // FROM stage_status_log
        // WHERE stage_number = '5'
        // AND status_type = '0'
        // GROUP BY ticket_id
    // ) AS latest5
        // ON latest5.ticket_id = ss4.ticket_id

    // INNER JOIN stage_status_log AS ss5
        // ON ss5.id = latest5.max_id

    // WHERE ss4.stage_number = '4'
    // AND ss4.status_type = '0'

    // AND UPPER(TRIM(ss4.cruent_status)) IN
    // (
        // 'IEPF',
        // 'NON IEPF CASE'
    // )

    // AND ss5.stage_number = '5'
    // AND ss5.status_type = '0'

    // AND UPPER(TRIM(ss5.cruent_status)) = 'NON IEPF SCAN'
// ";

$qry_stage4 = "
    SELECT
        ss4.id,
        ss4.ticket_id,
        ss4.cruent_status,
        ss4.cruent_updated
    FROM stage_status_log AS ss4

    INNER JOIN
    (
        SELECT
            ticket_id,
            MAX(id) AS max_id
        FROM stage_status_log
        WHERE stage_number = '4'
        AND status_type = '0'
        GROUP BY ticket_id
    ) AS latest4
        ON latest4.max_id = ss4.id

    LEFT JOIN
    (
        SELECT
            s5.ticket_id,
            s5.cruent_status
        FROM stage_status_log AS s5

        INNER JOIN
        (
            SELECT
                ticket_id,
                MAX(id) AS max_id
            FROM stage_status_log
            WHERE stage_number = '5'
            AND status_type = '0'
            GROUP BY ticket_id
        ) AS latest5
            ON latest5.max_id = s5.id

        WHERE s5.stage_number = '5'
        AND s5.status_type = '0'

    ) AS ss5
        ON ss5.ticket_id = ss4.ticket_id

    WHERE ss4.stage_number = '4'
    AND ss4.status_type = '0'

    AND
    (
        /*
         * CASE 1:
         * Stage 4 = IEPF
         */
        UPPER(TRIM(ss4.cruent_status)) = 'IEPF'

        OR

        /*
         * CASE 2:
         * Stage 4 = NON IEPF CASE
         * AND latest Stage 5 = NON IEPF SCAN
         */
        (
            UPPER(TRIM(ss4.cruent_status)) = 'NON IEPF CASE'

            AND

            UPPER(TRIM(ss5.cruent_status)) = 'NON IEPF SCAN'
        )
    )
";


$rs_stage4 = mysqli_query($conn, $qry_stage4);

if (!$rs_stage4)
{
    die(
        'STAGE 4 / STAGE 5 QUERY ERROR: ' .
        mysqli_error($conn)
    );
}


while ($stage = mysqli_fetch_assoc($rs_stage4))
{
    $ticket_id = trim($stage['ticket_id']);

    if ($ticket_id == '')
    {
        continue;
    }

    $status = strtoupper(
        trim($stage['cruent_status'])
    );


    $stage4_map[$ticket_id] = array(
        'status' => $status,
        'updated_at' => $stage['cruent_updated']
    );

    $stage_ticket_ids[$ticket_id] = $ticket_id;
}


mysqli_free_result($rs_stage4);


/*
 * No qualifying tickets.
 */
if (empty($stage_ticket_ids))
{
    echo '<h3>Stage 4 / Stage 5 Customer High Receivable Report</h3>';

    echo '<p>
        No ticket found where latest Stage 4 is
        IEPF / NON IEPF CASE and latest Stage 5 is
        NON IEPF SCAN.
    </p>';

    exit;
}


/* =========================================================
   STEP 2
   FIND CUSTOMERS OF QUALIFYING TICKETS
   ========================================================= */

$stage_ticket_in = cronSqlInValues(
    $conn,
    $stage_ticket_ids
);


$eligible_customer_ids = array();


$qry_eligible_customers = "
    SELECT DISTINCT
        s.cust_id
    FROM support_tktdetails AS s
    WHERE s.company_id = '".(int)$company_id."'
    AND
    (
        s.tkt_id IN (".$stage_ticket_in.")
        OR
        s.sub_ticket IN (".$stage_ticket_in.")
    )
    AND s.cust_id IS NOT NULL
    AND TRIM(s.cust_id) != ''
";


$rs_eligible_customers = mysqli_query(
    $conn,
    $qry_eligible_customers
);


if (!$rs_eligible_customers)
{
    die(
        'ELIGIBLE CUSTOMER QUERY ERROR: ' .
        mysqli_error($conn)
    );
}


while ($eligible_customer = mysqli_fetch_assoc(
    $rs_eligible_customers
))
{
    $cust_id = trim(
        $eligible_customer['cust_id']
    );

    if ($cust_id != '')
    {
        $eligible_customer_ids[$cust_id] = $cust_id;
    }
}


mysqli_free_result($rs_eligible_customers);


if (empty($eligible_customer_ids))
{
    echo '<h3>Stage 4 / Stage 5 Customer High Receivable Report</h3>';

    echo '<p>
        No customer found for qualifying Stage 4 / Stage 5 tickets.
    </p>';

    exit;
}


/* =========================================================
   STEP 3
   LOAD ALL TICKETS OF ELIGIBLE CUSTOMERS
   ========================================================= */

$customer_id_in = cronSqlInValues(
    $conn,
    $eligible_customer_ids
);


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
    WHERE s.company_id = '".(int)$company_id."'
    AND s.cust_id IN (".$customer_id_in.")
";


$rs_tickets = mysqli_query(
    $conn,
    $qry_tickets
);


if (!$rs_tickets)
{
    die(
        'SUPPORT TICKET QUERY ERROR: ' .
        mysqli_error($conn)
    );
}


while ($ticket = mysqli_fetch_assoc($rs_tickets))
{
    $main_ticket = trim(
        $ticket['tkt_id']
    );

    $sub_ticket = '';

    if (isset($ticket['sub_ticket']))
    {
        $sub_ticket = trim(
            $ticket['sub_ticket']
        );
    }


    $listing_ticket = cronBuildListingTicket(
        $main_ticket,
        $sub_ticket
    );


    if ($listing_ticket == '')
    {
        continue;
    }


    /*
     * Is this one of the qualifying
     * Stage 4 + Stage 5 tickets?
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


    $ticket['main_ticket'] = $main_ticket;
    $ticket['listing_ticket'] = $listing_ticket;

    /*
     * stage_key will be empty for normal tickets.
     * They are still required because their receivable
     * must be included in customer total.
     */
    $ticket['stage_key'] = $stage_key;


    /*
     * Include customer ID in the array for grouping.
     */
    $ticket['customer_id'] = trim(
        $ticket['cust_id']
    );


    /*
     * Use unique listing ticket as key.
     */
    $tickets[$listing_ticket] = $ticket;


    $listing_ticket_ids[$listing_ticket] =
        $listing_ticket;

    $main_ticket_ids[$main_ticket] =
        $main_ticket;


    /*
     * Customer preload keys.
     */
    $cust_id = trim(
        $ticket['cust_id']
    );

    if ($cust_id != '')
    {
        $customer_emails[$cust_id] =
            $cust_id;
    }


    /*
     * Contract preload keys.
     */
    $script_id = trim(
        $ticket['script_id']
    );

    if ($script_id != '')
    {
        $script_ids[$script_id] =
            $script_id;
    }
}


mysqli_free_result($rs_tickets);


if (empty($tickets))
{
    echo '<h3>Stage 4 / Stage 5 Customer High Receivable Report</h3>';

    echo '<p>
        No tickets found for eligible customers.
    </p>';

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


/* =========================================================
   STEP 3B
   PRELOAD LATEST STAGE 4 / STAGE 5 FOR ALL DISPLAY TICKETS
   ========================================================= */

$all_stage_ticket_ids = $main_ticket_ids + $listing_ticket_ids;
$all_stage_ticket_in = cronSqlInValues(
    $conn,
    $all_stage_ticket_ids
);

$all_stage4_map = array();
$all_stage5_map = array();

$qry_all_stages = "
    SELECT
        stsl.ticket_id,
        stsl.stage_number,
        stsl.cruent_status,
        stsl.cruent_updated
    FROM stage_status_log AS stsl

    INNER JOIN
    (
        SELECT
            ticket_id,
            stage_number,
            MAX(id) AS max_id
        FROM stage_status_log
        WHERE status_type = '0'
        AND stage_number IN ('4', '5')
        AND ticket_id IN (" . $all_stage_ticket_in . ")
        GROUP BY ticket_id, stage_number
    ) AS latest_stage
        ON latest_stage.max_id = stsl.id

    WHERE stsl.status_type = '0'
    AND stsl.stage_number IN ('4', '5')
";

$rs_all_stages = mysqli_query(
    $conn,
    $qry_all_stages
);

if (!$rs_all_stages)
{
    die(
        'ALL TICKET STAGE QUERY ERROR: ' .
        mysqli_error($conn)
    );
}

while ($all_stage = mysqli_fetch_assoc($rs_all_stages))
{
    $all_stage_ticket = trim($all_stage['ticket_id']);

    $all_stage_data = array(
        'status' => strtoupper(trim($all_stage['cruent_status'])),
        'updated_at' => $all_stage['cruent_updated']
    );

    if ($all_stage['stage_number'] == '4')
    {
        $all_stage4_map[$all_stage_ticket] = $all_stage_data;
    }
    elseif ($all_stage['stage_number'] == '5')
    {
        $all_stage5_map[$all_stage_ticket] = $all_stage_data;
    }
}

mysqli_free_result($rs_all_stages);


$customer_email_in = cronSqlInValues(
    $conn,
    $customer_emails
);


$script_id_in = cronSqlInValues(
    $conn,
    $script_ids
);


/* =========================================================
   STEP 4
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
        WHERE company_id = '".(int)$company_id."'
        AND email IN (".$customer_email_in.")
    ";


    $rs_customers = mysqli_query(
        $conn,
        $qry_customers
    );


    if (!$rs_customers)
    {
        die(
            'CUSTOMER QUERY ERROR: ' .
            mysqli_error($conn)
        );
    }


    while ($customer = mysqli_fetch_assoc(
        $rs_customers
    ))
    {
        $email_key = strtolower(
            trim($customer['email'])
        );

        $customer_map[$email_key] =
            $customer;
    }


    mysqli_free_result($rs_customers);
}


/* =========================================================
   STEP 5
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
        WHERE script_id IN (".$script_id_in.")
        ORDER BY sno DESC
    ";


    $rs_contracts = mysqli_query(
        $conn,
        $qry_contracts
    );


    if (!$rs_contracts)
    {
        die(
            'CONTRACT QUERY ERROR: ' .
            mysqli_error($conn)
        );
    }


    while ($contract = mysqli_fetch_assoc(
        $rs_contracts
    ))
    {
        $script_key = trim(
            $contract['script_id']
        );


        /*
         * Keep contracts grouped by script.
         */
        if ($script_key != '')
        {
            if (!isset(
                $contract_by_script[$script_key]
            ))
            {
                $contract_by_script[$script_key] =
                    array();
            }


            $contract_by_script[$script_key][] =
                $contract;
        }


        /*
         * Keep first/latest contract for ticket.
         *
         * ORDER BY sno DESC means first one is latest.
         */
        $contract_ticket_keys = array(
            trim($contract['tkt_id']),
            trim($contract['ticket_id'])
        );


        foreach (
            $contract_ticket_keys
            as $contract_ticket_key
        )
        {
            if (
                $contract_ticket_key != '' &&
                !isset(
                    $contract_by_ticket[
                        $contract_ticket_key
                    ]
                )
            )
            {
                $contract_by_ticket[
                    $contract_ticket_key
                ] = $contract;
            }
        }
    }


    mysqli_free_result($rs_contracts);
}


/* =========================================================
   STEP 6
   PRELOAD RECEIVED AMOUNT
   ========================================================= */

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

        WHERE company_id = '".(int)$company_id."'
        AND ticket_id IN (".$listing_ticket_in.")

        UNION ALL

        SELECT
            ticket_id,
            credit,
            invoice_id

        FROM bank_trans_with_ticket_split

        WHERE company_id = '".(int)$company_id."'
        AND ticket_id IN (".$listing_ticket_in.")

    ) AS all_transactions

    GROUP BY ticket_id
";


$rs_received = mysqli_query(
    $conn,
    $qry_received
);


if (!$rs_received)
{
    die(
        'RECEIVED AMOUNT QUERY ERROR: ' .
        mysqli_error($conn)
    );
}


while ($received = mysqli_fetch_assoc(
    $rs_received
))
{
    $ticket_id = trim(
        $received['ticket_id']
    );


    $received_map[$ticket_id] =
        (float)$received['total_credit'];
}


mysqli_free_result($rs_received);


/* =========================================================
   STEP 7
   PRELOAD REFUND DEBIT
   ========================================================= */

$refund_map = array();


$qry_refunds = "
    SELECT
        ticket_id,
        COALESCE(SUM(debit), 0) AS refund_amount

    FROM bank_trans_with_ticket

    WHERE company_id = '".(int)$company_id."'
    AND credit_not_id IS NOT NULL
    AND ticket_id IN (".$listing_ticket_in.")

    GROUP BY ticket_id
";


$rs_refunds = mysqli_query(
    $conn,
    $qry_refunds
);


if (!$rs_refunds)
{
    die(
        'REFUND QUERY ERROR: ' .
        mysqli_error($conn)
    );
}


while ($refund = mysqli_fetch_assoc(
    $rs_refunds
))
{
    $refund_ticket_id = trim(
        $refund['ticket_id']
    );


    $refund_map[$refund_ticket_id] =
        (float)$refund['refund_amount'];
}


mysqli_free_result($rs_refunds);


/* =========================================================
   STEP 8
   CALCULATE RECEIVABLE FOR ALL CUSTOMER TICKETS
   ========================================================= */

/*
 * This is the important change.
 *
 * We calculate EVERY ticket belonging to an eligible
 * customer, not only the qualifying Stage 4 / Stage 5 ticket.
 */

$customer_total_receivable = array();
$ticket_calculation = array();


foreach (
    $tickets
    as $listing_ticket => $ticket
)
{
    $main_ticket = $ticket['main_ticket'];

    $script_id = trim(
        $ticket['script_id']
    );


    $customer_id = trim(
        $ticket['customer_id']
    );


    if ($customer_id == '')
    {
        continue;
    }


    /*
     * Customer name.
     */
    $customer_key = strtolower(
        $customer_id
    );


    $customer_name = '';

    if (isset(
        $customer_map[$customer_key]
    ))
    {
        $customer_name = trim(
            $customer_map[$customer_key]['name']
        );
    }


    /*
     * -----------------------------------------------------
     * AMC / CONTRACT
     * -----------------------------------------------------
     */

    $amc_value = 0;


    $ticket_text = trim(
        preg_replace(
            '/[0-9]/',
            '',
            $listing_ticket
        )
    );


    /*
     * First try Script ID.
     */
    if (
        $script_id != '' &&
        isset(
            $contract_by_script[$script_id]
        )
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


            $amc_value =
                (float)$contract['receivable_amt'];

            break;
        }
    }


    /*
     * Fallback: Listing ticket.
     */
    if (
        $amc_value == 0 &&
        isset(
            $contract_by_ticket[$listing_ticket]
        )
    )
    {
        $amc_value =
            (float)
            $contract_by_ticket[
                $listing_ticket
            ]['receivable_amt'];
    }


    /*
     * Fallback: Main ticket.
     */
    if (
        $amc_value == 0 &&
        isset(
            $contract_by_ticket[$main_ticket]
        )
    )
    {
        $amc_value =
            (float)
            $contract_by_ticket[
                $main_ticket
            ]['receivable_amt'];
    }


    /*
     * -----------------------------------------------------
     * RECEIVED
     * -----------------------------------------------------
     */

    $received_amount = 0;


    if (isset(
        $received_map[$listing_ticket]
    ))
    {
        $received_amount =
            (float)
            $received_map[$listing_ticket];
    }


    /*
     * -----------------------------------------------------
     * REFUND
     * -----------------------------------------------------
     */

    $refund_amount = 0;


    if (isset(
        $refund_map[$listing_ticket]
    ))
    {
        $refund_amount =
            (float)
            $refund_map[$listing_ticket];
    }


    /*
     * -----------------------------------------------------
     * BALANCE RECEIVABLE
     * -----------------------------------------------------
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
     * -----------------------------------------------------
     * ADD TO CUSTOMER TOTAL
     * -----------------------------------------------------
     */

    if (!isset(
        $customer_total_receivable[$customer_id]
    ))
    {
        $customer_total_receivable[$customer_id] =
            0;
    }


    $customer_total_receivable[$customer_id] +=
        $total_receivable;


    /*
     * Store calculation for later.
     */
    $ticket_calculation[$listing_ticket] =
        array(
            'customer_id' =>
                $customer_id,

            'customer_name' =>
                $customer_name,

            'amc_value' =>
                $amc_value,

            'received_amount' =>
                $received_amount,

            'refund_amount' =>
                $refund_amount,

            'total_receivable' =>
                $total_receivable
        );
}


/* =========================================================
   STEP 9
   CUSTOMER LEVEL >= Rs.100,000
   ========================================================= */

$matched_rows = array();
$ticket_update_results = array();


foreach (
    $tickets
    as $listing_ticket => $ticket
)
{
    /*
     * Display every ticket of a customer whose customer-wise
     * total satisfies the minimum receivable condition.
     *
     * stage_key is present only on the ticket that originally
     * satisfied the Stage 4 / Stage 5 eligibility condition.
     * Normal tickets of that customer must not be skipped.
     */


    $customer_id = trim(
        $ticket['customer_id']
    );


    if ($customer_id == '')
    {
        continue;
    }


    /*
     * Customer total receivable.
     */
    $customer_total = 0;


    if (isset(
        $customer_total_receivable[$customer_id]
    ))
    {
        $customer_total =
            round(
                $customer_total_receivable[
                    $customer_id
                ],
                2
            );
    }


    /*
     * IMPORTANT:
     *
     * Rs.100,000 condition is applied
     * CUSTOMER-WISE.
     */
    if (
        $customer_total <
        $minimum_receivable
    )
    {
        continue;
    }


    /*
     * Ticket calculation.
     */
    if (!isset(
        $ticket_calculation[$listing_ticket]
    ))
    {
        continue;
    }


    $calculation =
        $ticket_calculation[$listing_ticket];


    /*
     * Stage 4 information.
     */
    $stage_data = array(
        'status' => '',
        'updated_at' => ''
    );

    if (isset($all_stage4_map[$listing_ticket]))
    {
        $stage_data = $all_stage4_map[$listing_ticket];
    }
    elseif (isset($all_stage4_map[$ticket['main_ticket']]))
    {
        $stage_data = $all_stage4_map[$ticket['main_ticket']];
    }


    /*
     * Stage 5 status.
     *
     * We already filtered Stage 5 as
     * NON IEPF SCAN in Step 1.
     */
    $stage5_status = '';

    if (isset($all_stage5_map[$listing_ticket]))
    {
        $stage5_status =
            $all_stage5_map[$listing_ticket]['status'];
    }
    elseif (isset($all_stage5_map[$ticket['main_ticket']]))
    {
        $stage5_status =
            $all_stage5_map[$ticket['main_ticket']]['status'];
    }


    /*
     * -----------------------------------------------------
     * UPDATE STAGE 4 OF EVERY DISTINCT CUSTOMER TICKET
     * -----------------------------------------------------
     *
     * A customer can have multiple script rows with the same
     * main ticket. Update each main ticket only once and reuse
     * that result for its remaining script rows.
     */

    $update_ticket_id = trim(
        $ticket['main_ticket']
    );

    if (!isset(
        $ticket_update_results[$update_ticket_id]
    ))
    {
        // $ticket_update_results[$update_ticket_id] =
            // updateStage4ToHoldForCheque(
                // $conn,
                // $update_ticket_id,
                // $company_id
            // );
    }

    $update_result =
        $ticket_update_results[$update_ticket_id];


    /*
     * -----------------------------------------------------
     * STORE FINAL RESULT
     * -----------------------------------------------------
     */

    $matched_rows[] = array(

        'main_ticket' =>
            $ticket['main_ticket'],

        'listing_ticket' =>
            $listing_ticket,

        'customer_id' =>
            $customer_id,

        'customer_name' =>
            $calculation['customer_name'],

        'script_name' =>
            $ticket['name_of_script'],

        'stage4_status' =>
            $stage_data['status'],

        'stage5_status' =>
            $stage5_status,

        'stage4_updated_at' =>
            $stage_data['updated_at'],

        'amc_value' =>
            $calculation['amc_value'],

        'received_amount' =>
            $calculation['received_amount'],

        'refund_amount' =>
            $calculation['refund_amount'],

        'total_receivable' =>
            $calculation['total_receivable'],

        'customer_total_receivable' =>
            $customer_total,

        'update_status' =>
            $update_result['status'],

        'update_message' =>
            $update_result['message']
    );
}


$updated_ticket_count = 0;
$skipped_ticket_count = 0;
$error_ticket_count = 0;

foreach ($ticket_update_results as $ticket_update_result)
{
    if ($ticket_update_result['status'] == 'updated')
    {
        $updated_ticket_count++;
    }
    elseif ($ticket_update_result['status'] == 'skipped')
    {
        $skipped_ticket_count++;
    }
    else
    {
        $error_ticket_count++;
    }
}


/* =========================================================
   STEP 10
   SORT
   ========================================================= */

usort(
    $matched_rows,
    function ($first, $second)
    {
        if (
            $first['customer_total_receivable'] ==
            $second['customer_total_receivable']
        )
        {
            return 0;
        }

        return (
            $first['customer_total_receivable'] <
            $second['customer_total_receivable']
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
Stage 4 / Stage 5 Customer High Receivable Report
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

.customer-total
{
    color:#8e44ad;
    font-weight:bold;
}

.status
{
    color:#1565c0;
    font-weight:bold;
}

.stage5
{
    color:#008000;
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
Stage 4 / Stage 5 Customer High Receivable Report
</h2>


<div class="summary">

Company:
<b>
<?php echo cronHtml($company_name); ?>
</b>

&nbsp; | &nbsp;

Company ID:
<b>
<?php echo (int)$company_id; ?>
</b>

&nbsp; | &nbsp;

Eligibility:
<b>
Stage 4 IEPF OR (Stage 4 NON IEPF CASE + Stage 5 NON IEPF SCAN)
</b>

&nbsp; | &nbsp;

Customer Minimum Receivable:
<b>
Rs.
<?php echo number_format(
    $minimum_receivable,
    2
); ?>
</b>

&nbsp; | &nbsp;

Matched Tickets:
<b>
<?php echo php8_count($matched_rows); ?>
</b>

&nbsp; | &nbsp;

Updated:
<b><?php echo $updated_ticket_count; ?></b>

&nbsp; | &nbsp;

Skipped:
<b><?php echo $skipped_ticket_count; ?></b>

&nbsp; | &nbsp;

Errors:
<b><?php echo $error_ticket_count; ?></b>

&nbsp; | &nbsp;

Execution:
<b>
<?php echo $execution_time; ?>
sec
</b>

</div>


<table>

<thead>

<tr>

<th>
S.No.
</th>

<th>
Main Ticket
</th>

<th>
Listing Ticket
</th>

<th>
Customer
</th>

<th>
Script
</th>

<th>
Latest Stage 4
</th>

<th>
Latest Stage 5
</th>

<th>
Stage 4 Updated On
</th>

<th class="number">
This Ticket AMC
</th>

<th class="number">
This Ticket Received
</th>

<th class="number">
This Ticket Refund
</th>

<th class="number">
This Ticket Balance
</th>

<th class="number">
Customer Total Receivable
</th>

<th>
Update Result
</th>

</tr>

</thead>


<tbody>


<?php if (empty($matched_rows)) { ?>

<tr>

<td
    colspan="14"
    class="empty"
>

No customer matched all conditions.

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
<b>
<?php echo cronHtml(
    $matched['customer_name']
); ?>
</b>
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


<td class="stage5">
<?php echo cronHtml(
    $matched['stage5_status']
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


<td class="number customer-total">
<?php echo number_format(
    $matched['customer_total_receivable'],
    2
); ?>
</td>


<td>

<b>
<?php echo cronHtml(
    strtoupper(
        $matched['update_status']
    )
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
