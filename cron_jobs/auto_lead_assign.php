<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once('../config.php');
echo "<pre>";
echo "========================================\n";
echo "OFF-TIME LEAD AUTO ASSIGN CRON START\n";
echo date('Y-m-d H:i:s') . "\n";
echo "========================================\n";


/*
|--------------------------------------------------------------------------
| DATE / TIME
|--------------------------------------------------------------------------
*/

$today     = date('Y-m-d');
$yesterday = date('Y-m-d', strtotime('-1 day'));
$day_before = date('Y-m-d', strtotime('-2 day'));
$before_3_day = date('Y-m-d 00:00:00', strtotime('-3 day'));

$company_id = '527';
$company = 'Muds Management Private Limited';

echo "Today       : ".$today."\n";
echo "Yesterday   : ".$yesterday."\n";
echo "Day Before  : ".$day_before."\n";


/*
|--------------------------------------------------------------------------
| GET OFF-TIME LEADS
|--------------------------------------------------------------------------
|
| We are checking yesterday + day before yesterday.
|
| Off-time:
|
| 18:30:00 onwards
| OR
| 00:00:00 to 10:29:59
|
| Only leads currently assigned to MUDSEX003
| and status New Lead.
|
*/

$sql_leads = "
    SELECT
        sno,
        lead_company,
        person_name,
        contact,
        email,
        company,
        product_s,
        product,
        source,
        status,
        assign_to,
        date,
        last_update
    FROM lead_info
    WHERE
        assign_to = 'MUDSEX003'
        AND status = 'New Lead'
		AND company = '$company'
        AND add_date >= '$before_3_day'
    ORDER BY add_date ASC
";


$rs_leads = mysql_query($sql_leads, $db) or die(
    "Lead Query Error: " . mysql_error($db)
);

$total_leads = mysql_num_rows($rs_leads);

echo "Total off-time leads found: ".$total_leads."\n\n";
// die ;

if ($total_leads == 0) {

    echo "No off-time leads found.\n";
    echo "CRON FINISHED.\n";

    exit;
}


/*
|--------------------------------------------------------------------------
| PROCESS EACH LEAD
|--------------------------------------------------------------------------
*/

$assigned_count = 0;
$failed_count   = 0;
$skipped_count  = 0;


while ($lead = mysql_fetch_assoc($rs_leads)) {

    $lead_id = $lead['sno'];

    $product = $lead['product'];
    $source  = $lead['source'];
    $company = $lead['company'];

    echo "----------------------------------------\n";
    echo "Lead ID   : ".$lead_id."\n";
    echo "Name      : ".$lead['person_name']."\n";
    echo "Product   : ".$product."\n";
    echo "Source    : ".$source."\n";
    echo "Created   : ".$lead['last_update']."\n";


    /*
    |--------------------------------------------------------------------------
    | GET COMPANY ID
    |--------------------------------------------------------------------------
    |
    | lead_info contains company name.
    | assign_lead_autoo contains company_id.
    |
    */

    $company_id_query = "
        SELECT company_id
        FROM user
        WHERE company = '".mysql_real_escape_string($company)."'
        LIMIT 1
    ";

    $company_result = mysql_query($company_id_query, $db);

    $company_row = false;

    if ($company_result) {
        $company_row = mysql_fetch_assoc($company_result);
    }

    if (!$company_row || empty($company_row['company_id'])) {

        echo "SKIPPED: Company ID not found for ".$company."\n";

        $skipped_count++;
        continue;
    }

    $lead_company_id = $company_row['company_id'];


    /*
    |--------------------------------------------------------------------------
    | START TRANSACTION
    |--------------------------------------------------------------------------
    */

    mysql_query("START TRANSACTION", $db);


    /*
    |--------------------------------------------------------------------------
    | LOCK THIS LEAD
    |--------------------------------------------------------------------------
    |
    | This prevents two cron processes from assigning the same lead.
    |
    */

    $check_lead_sql = "
        SELECT sno, assign_to, status
        FROM lead_info
        WHERE sno = '".$lead_id."'
        FOR UPDATE
    ";

    $check_lead_result = mysql_query($check_lead_sql, $db);

    if (!$check_lead_result) {

        mysql_query("ROLLBACK", $db);

        echo "FAILED: Could not lock lead.\n";

        $failed_count++;
        continue;
    }

    $current_lead = mysql_fetch_assoc($check_lead_result);

    if (!$current_lead) {

        mysql_query("ROLLBACK", $db);

        echo "SKIPPED: Lead no longer exists.\n";

        $skipped_count++;
        continue;
    }


    /*
    |--------------------------------------------------------------------------
    | CHECK AGAIN
    |--------------------------------------------------------------------------
    |
    | If another process already assigned this lead,
    | don't process it again.
    |
    */

    if (
        strtoupper($current_lead['assign_to']) != 'MUDSEX003'
        ||
        strtolower($current_lead['status']) != 'new lead'
    ) {

        mysql_query("ROLLBACK", $db);

        echo "SKIPPED: Lead already processed.\n";

        $skipped_count++;
        continue;
    }


    /*
    |--------------------------------------------------------------------------
    | FIND NEXT EMPLOYEE
    |--------------------------------------------------------------------------
    |
    | SAME ROUND ROBIN LOGIC AS YOUR API
    |
    | 1. Same product
    | 2. Same source
    | 3. Same company
    | 4. Balance != 0
    | 5. Employee has today's attendance
    | 6. Oldest last_assigned first
    |--------------------------------------------------------------------------
    */

    $product_esc = mysql_real_escape_string($product);
    $source_esc  = mysql_real_escape_string($source);

    $qry_employee = "
        SELECT
            a.id,
            a.emp_name,
            a.Balance,
            a.last_assigned
        FROM assign_lead_autoo a
        WHERE
            a.product = '".$product_esc."'
            AND a.Source = '".$source_esc."'
            AND a.company_id = '".$lead_company_id."'
            AND a.Balance > 0

            AND EXISTS (
                SELECT 1
                FROM attendance att
                WHERE
                    att.empid = a.emp_userid
                    AND att.date = '".$today."'
                    AND att.company_id = '".$lead_company_id."'
            )

        ORDER BY
            a.last_assigned ASC,
            a.id ASC

        LIMIT 1

        FOR UPDATE
    ";
	
	// $qry_employee = "
		// SELECT
			// a.id,
			// a.emp_name,
			// a.Balance,
			// a.last_assigned
		// FROM assign_lead_autoo a

		// INNER JOIN user u
			// ON u.name = a.emp_name
			// AND u.company_id = a.company_id

		// WHERE
			// a.product = '".$product_esc."'
			// AND a.Source = '".$source_esc."'
			// AND a.company_id = '".$lead_company_id."'
			// AND a.Balance > 0

			// AND EXISTS (
				// SELECT 1
				// FROM attendance att
				// WHERE
					// att.empid = u.userid
					// AND att.date = '".$today."'
					// AND att.company_id = '".$lead_company_id."'
			// )

		// ORDER BY
			// a.last_assigned ASC,
			// a.id ASC

		// LIMIT 1

		// FOR UPDATE
	// ";


    $employee_result = mysql_query($qry_employee, $db);

    if (!$employee_result) {

        mysql_query("ROLLBACK", $db);

        echo "FAILED: Employee query error: ".mysql_error($db)."\n";

        $failed_count++;
        continue;
    }


    if (mysql_num_rows($employee_result) == 0) {

        mysql_query("ROLLBACK", $db);

        echo "SKIPPED: No eligible employee found.\n";

        $skipped_count++;
        continue;
    }


    $employee = mysql_fetch_assoc($employee_result);

    $employee_id      = $employee['id'];
    $employee_name    = $employee['emp_name'];
    $employee_balance = (int)$employee['Balance'];


    echo "Assigning To : ".$employee_name."\n";
    echo "Old Balance  : ".$employee_balance."\n";


    /*
    |--------------------------------------------------------------------------
    | UPDATE LEAD
    |--------------------------------------------------------------------------
    */

    $update_lead = "
        UPDATE lead_info
        SET
            assign_to = '".mysql_real_escape_string($employee_name)."',
            last_update = NOW(),assign_date = NOW()
        WHERE
            sno = '".$lead_id."'
            AND assign_to = 'MUDSEX003'
            AND status = 'New Lead'
    ";


    $update_result = mysql_query($update_lead, $db);

    if (!$update_result) {

        mysql_query("ROLLBACK", $db);

        echo "FAILED: Lead update error: ".mysql_error($db)."\n";

        $failed_count++;
        continue;
    }


    /*
    |--------------------------------------------------------------------------
    | CHECK WHETHER LEAD WAS ACTUALLY UPDATED
    |--------------------------------------------------------------------------
    */

    if (mysql_affected_rows() != 1) {

        mysql_query("ROLLBACK", $db);

        echo "FAILED: Lead was not updated.\n";

        $failed_count++;
        continue;
    }


    /*
    |--------------------------------------------------------------------------
    | DEDUCT BALANCE + UPDATE ROUND ROBIN POINTER
    |--------------------------------------------------------------------------
    */

    $new_balance = $employee_balance - 1;

    $update_employee = "
        UPDATE assign_lead_autoo
        SET
            Balance = '".$new_balance."',
            last_assigned = NOW()
        WHERE
            id = '".$employee_id."'
            AND Balance > 0
    ";


    $employee_update_result = mysql_query(
        $update_employee,
        $db
    );


    if (!$employee_update_result) {

        mysql_query("ROLLBACK", $db);

        echo "FAILED: Employee balance update error: "
            .mysql_error($db)."\n";

        $failed_count++;
        continue;
    }


    /*
    |--------------------------------------------------------------------------
    | CHECK BALANCE UPDATE
    |--------------------------------------------------------------------------
    */

    if (mysql_affected_rows() != 1) {

        mysql_query("ROLLBACK", $db);

        echo "FAILED: Balance was not deducted.\n";

        $failed_count++;
        continue;
    }


    /*
    |--------------------------------------------------------------------------
    | COMMIT
    |--------------------------------------------------------------------------
    */

    mysql_query("COMMIT", $db);


    $assigned_count++;


    echo "SUCCESS\n";
    echo "New Balance : ".$new_balance."\n";
    echo "----------------------------------------\n\n";
}


/*
|--------------------------------------------------------------------------
| FINAL SUMMARY
|--------------------------------------------------------------------------
*/

echo "\n";
echo "========================================\n";
echo "OFF-TIME LEAD AUTO ASSIGN COMPLETED\n";
echo "========================================\n";

echo "Total Leads Found : ".$total_leads."\n";
echo "Assigned          : ".$assigned_count."\n";
echo "Skipped           : ".$skipped_count."\n";
echo "Failed            : ".$failed_count."\n";

echo "Finished At       : ".date('Y-m-d H:i:s')."\n";

echo "========================================\n";

?>