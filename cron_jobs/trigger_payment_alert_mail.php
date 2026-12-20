<?php

include_once('../config.php');

date_default_timezone_set("Asia/Calcutta");

/*  
|--------------------------------------------------------------------------
| Settings
|--------------------------------------------------------------------------
*/

$dry_run = false;

// Testing ke liye apna email enter karo.
$test_email = 'goodpicktechteam@gmail.com';
$test_email = 'ayush@muds.co.in';
$test_email = 'sanyokta@borgerp.com';
 
$company_id = 527;

// Apne saved template ka exact name yahan enter karo.
// $template_name = 'Payment Safety & Anti-Fraud Alert'; 
$template_name = 'Diwali_Holiday_Calender'; 

$from_email = 'customercare@muds.co.in';
$created_date = date('Y-m-d');

$user_id = isset($_SESSION['user_id'])
    ? (string) $_SESSION['user_id']
    : '';

/*
|--------------------------------------------------------------------------
| Validate test email
|--------------------------------------------------------------------------
*/

$test_email = trim($test_email);

if ($dry_run && !filter_var($test_email, FILTER_VALIDATE_EMAIL)) {
    die("Please enter your valid test email in \$test_email.");
} 

/*
|--------------------------------------------------------------------------
| Fetch template once — no variable replacement
|--------------------------------------------------------------------------
*/

$template_name_sql = mysqli_real_escape_string($conn, $template_name);

$qry_template = "
    SELECT text, subject
    FROM stage_email_template
    WHERE template_name = '$template_name_sql'
    LIMIT 1
";

$rs_template = mysqli_query($conn, $qry_template);

if (!$rs_template) {
    die("Template query failed: " . mysqli_error($conn));
}

$get_template = mysqli_fetch_assoc($rs_template);

if (!$get_template) {
    die("Email template not found.");
}

$message_sql = mysqli_real_escape_string(
    $conn,
    (string) $get_template['text']
);

$subject_sql = mysqli_real_escape_string(
    $conn,
    (string) $get_template['subject']
);

$user_id_sql = mysqli_real_escape_string($conn, $user_id);
$from_email_sql = mysqli_real_escape_string($conn, $from_email);

/*
|--------------------------------------------------------------------------
| Fetch unique customer emails from eligible tickets
|--------------------------------------------------------------------------
*/

$qry_customers = "
    SELECT DISTINCT TRIM(sms.cust_email) AS cust_email
    FROM stage_master_status AS sms
    WHERE sms.company_id = '$company_id'
      AND sms.stage7 != 'PAYMENT RECEIVED'
      AND sms.stage7 != 'ORIGNAL TICKET'
      AND sms.cust_email IS NOT NULL
      AND TRIM(sms.cust_email) != ''
      AND EXISTS (
          SELECT 1
          FROM support_tktdetails AS st
          WHERE st.tkt_id = sms.cust_id
            AND st.company_id = sms.company_id
            AND st.assign_to IS NOT NULL
            AND TRIM(st.assign_to) NOT IN (
                'MUDSEX010',
                'MUDSEX021',
                'SHREYADIXIT',
                'Not Assigned',
                ''
            )
      )
    ORDER BY cust_email ASC
";

$rs_customers = mysqli_query($conn, $qry_customers);

if (!$rs_customers) {
    die("Customer query failed: " . mysqli_error($conn));
}

$processed_emails = array();
$total_inserted = 0;

while ($rowre = mysqli_fetch_assoc($rs_customers)) {

    $customer_email = trim($rowre['cust_email']);

    // Skip invalid email format.
    if (!filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
        continue;
    }

    // Skip emails starting with dot or hyphen.
    if (preg_match('/^[.-]/', $customer_email)) {
        continue;
    }

    // Skip duplicate emails regardless of capitalization.
    $email_key = strtolower($customer_email);

    if (isset($processed_emails[$email_key])) {
        continue;
    }

    $processed_emails[$email_key] = true;

    // Test mode: queue only to your test email.
    $to_email = $dry_run ? $test_email : $customer_email;

    $to_email_sql = mysqli_real_escape_string($conn, $to_email);

    /*
    |--------------------------------------------------------------------------
    | Insert same template into new table
    |--------------------------------------------------------------------------
    */

    $qry_insert = "
        INSERT INTO mudsborg_email_history.email_update
        SET
            ticket_id = '0',
            user_id = '$user_id_sql',
            `date` = '$created_date',
            type = '$template_name_sql',
            status = 'Queued',
            company_id = '$company_id',
            from_email = '$from_email_sql',
            to_email = '$to_email_sql',
            message = '$message_sql',
            subject = '$subject_sql',
            mail_status = 0
    ";

    $rs_insert = mysqli_query($conn, $qry_insert);

    if (!$rs_insert) {
        die("Insert failed: " . mysqli_error($conn));
    }

    $total_inserted++;

    echo "Queued: "
        . htmlspecialchars($to_email, ENT_QUOTES, 'UTF-8')
        . "<br>";

    // Test mode: stop after exactly one insertion.
    if ($dry_run) {
        break;
    }
}

echo "<br>Total emails queued: " . $total_inserted;

?>