<?php
/**
 * Update previous and next follow-up dates for tickets with recent IVR calls.
 * Checks calls from today and yesterday for customer and SPOC numbers.
 */
 
 // die;

date_default_timezone_set('Asia/Kolkata');

// Adjust this path if the cron file is placed in a different directory.
require_once __DIR__ . '/../config.php';

if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Database connection is not available.\n");
}

$company_id = 527;
$today = date('Y-m-d');
$yesterday = date('Y-m-d', strtotime('-1 day'));
$tomorrow = date('Y-m-d', strtotime('+1 day'));

$yesterday_sql = mysqli_real_escape_string($conn, $yesterday);
$tomorrow_sql = mysqli_real_escape_string($conn, $tomorrow);

/*
 * Checks calls from yesterday 00:00 through tomorrow 00:00,
 * so both yesterday and today are included.
 */
$call_dates_sql = "
    SELECT
        company_id,
        contact_no,
        MAX(last_call_date) AS last_call_date
    FROM ivr_last_call
    WHERE company_id = " . (int)$company_id . "
      AND last_call_date >= '" . $yesterday_sql . " 00:00:00'
      AND last_call_date < '" . $tomorrow_sql . " 00:00:00'
    GROUP BY company_id, contact_no
";

$latest_call_datetime = "CASE
    WHEN customer_call.last_call_date IS NULL
        THEN spoc_call.last_call_date
    WHEN spoc_call.last_call_date IS NULL
        THEN customer_call.last_call_date
    WHEN customer_call.last_call_date >= spoc_call.last_call_date
        THEN customer_call.last_call_date
    ELSE spoc_call.last_call_date
END";

$latest_previous_date = "DATE(" . $latest_call_datetime . ")";
$future_15_date = "DATE_ADD(" . $latest_previous_date . ", INTERVAL 15 DAY)";

$query = "
    UPDATE support_tktdetails AS s
    INNER JOIN customer AS c
        ON c.email = s.cust_id
       AND c.company_id = s.company_id

    LEFT JOIN (
        " . $call_dates_sql . "
    ) AS customer_call
        ON customer_call.company_id = s.company_id
       AND customer_call.contact_no = c.contact_clean

    LEFT JOIN (
        " . $call_dates_sql . "
    ) AS spoc_call
        ON spoc_call.company_id = s.company_id
       AND spoc_call.contact_no = RIGHT(
           REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(
               TRIM(c.spoc_contact), ' ', ''
           ), '+', ''), '-', ''), '(', ''), ')', ''),
           10
       )

    SET
        s.prev_follow_up_date = " . $latest_previous_date . ",
		  s.next_follow_up_date = CASE
			WHEN s.next_follow_up_date > " . $future_15_date . "
				THEN s.next_follow_up_date
			ELSE " . $future_15_date . "
		END

    WHERE s.company_id = " . (int)$company_id . "
      AND (
          customer_call.last_call_date IS NOT NULL
          OR spoc_call.last_call_date IS NOT NULL
      )
";

$result = mysqli_query($conn, $query);

if (!$result) {
    die(
        "Follow-up date update failed. "
        . "Error number: " . mysqli_errno($conn)
        . " | Error: " . mysqli_error($conn)
        . "\n"
    );
}

echo "Company ID: " . $company_id . "\n";
echo "Call window: " . $yesterday . " to " . $today . "\n";
echo "Tickets updated: " . mysqli_affected_rows($conn) . "\n";
?>