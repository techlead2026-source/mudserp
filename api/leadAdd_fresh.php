<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once('../config.php');

date_default_timezone_set('Asia/Kolkata');


/********************************
 * Start function for sending SMS
 ********************************/
function sendsms_api($number, $msg)
{
    global $sms_api;
    global $userid;
    global $pswd;
    global $senderid;

    $api      = $sms_api;
    $username = $userid;
    $password = $pswd;
    $sender   = $senderid;

    $number = urlencode($number);
    $msg    = urlencode($msg);

    $api = str_replace("[@username]", $username, $api);
    $api = str_replace("[@password]", $password, $api);
    $api = str_replace("[@sender]", $sender, $api);
    $api = str_replace("[@number]", $number, $api);
    $api = str_replace("[@msg]", $msg, $api);

    @file_get_contents($api);
}
/********************************
 * Stop function for sending SMS
 ********************************/


/*
|--------------------------------------------------------------------------
| GET API PARAMETERS
|--------------------------------------------------------------------------
*/

$userid  = isset($_REQUEST['userid']) ? $_REQUEST['userid'] : '';
$apikey  = isset($_REQUEST['apikey']) ? $_REQUEST['apikey'] : '';
$mobile  = isset($_REQUEST['mobile']) ? $_REQUEST['mobile'] : '';

$mobile1 = $mobile;

$countryCode = '';

$mobile_10 = substr($mobile, -10);

$lead_source = isset($_REQUEST['lead_source'])
    ? $_REQUEST['lead_source']
    : '';

$date = date('Y-m-d');

$dateTime = date('Y-m-d H:i:s');

$utm_source = isset($_REQUEST['utm_source'])
    ? $_REQUEST['utm_source']
    : '';

$utm_medium = isset($_REQUEST['utm_medium'])
    ? $_REQUEST['utm_medium']
    : '';

$utm_campaign = isset($_REQUEST['utm_campaign'])
    ? $_REQUEST['utm_campaign']
    : '';

$campaign_id = isset($_REQUEST['campaign_id'])
    ? $_REQUEST['campaign_id']
    : '';

$campaign_name = isset($_REQUEST['campaign_name'])
    ? $_REQUEST['campaign_name']
    : '';

$facebook_lead_id = isset($_REQUEST['facebook_lead_id'])
    ? $_REQUEST['facebook_lead_id']
    : '';

$status = isset($_REQUEST['lead_status'])
    ? $_REQUEST['lead_status']
    : 'New Lead';

$product = isset($_REQUEST['product'])
    ? $_REQUEST['product']
    : '';

$product_s = isset($_REQUEST['product_s'])
    ? $_REQUEST['product_s']
    : '';

$company_name = isset($_REQUEST['company_name'])
    ? $_REQUEST['company_name']
    : '';

$person_name = isset($_REQUEST['person_name'])
    ? $_REQUEST['person_name']
    : '';

$email = isset($_REQUEST['email'])
    ? $_REQUEST['email']
    : '';

$state = isset($_REQUEST['state'])
    ? $_REQUEST['state']
    : '';

$city = isset($_REQUEST['city'])
    ? $_REQUEST['city']
    : '';

$address = isset($_REQUEST['address'])
    ? $_REQUEST['address']
    : '';

$remark = isset($_REQUEST['remark'])
    ? $_REQUEST['remark']
    : '';

$product_s_final = '';
$product_final   = '';


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

$userid_sql = mysql_real_escape_string($userid, $db);
$apikey_sql = mysql_real_escape_string($apikey, $db);

$check = mysql_query(
    "SELECT *
     FROM user
     WHERE userid = '".$userid_sql."'
     AND apikey = '".$apikey_sql."'
     LIMIT 1",
    $db
) or die(mysql_error($db));

if (mysql_num_rows($check) == 0) {
    echo "Invalid Authentication!!";
    exit;
}

$info = mysql_fetch_assoc($check);


/*
|--------------------------------------------------------------------------
| INSERT INTO lead_info_pre
|--------------------------------------------------------------------------
*/

$fields = array(
    'country_code',
    'lead_company',
    'person_name',
    'lead_adder',
    'assign_to',
    'contact',
    'email',
    'date',
    'last_update',
    'source',
    'status',
    'state',
    'city',
    'address',
    'remark',
    'company',
    'product_s',
    'product',
    'utm_source',
    'utm_medium',
    'utm_campaign',
    'campaign_id',
    'campaign_name',
    'facebook_lead_id'
);

$valuesArr = array(
    "'" . mysql_real_escape_string($countryCode, $db) . "'",
    "'" . mysql_real_escape_string($company_name, $db) . "'",
    "'" . mysql_real_escape_string($person_name, $db) . "'",
    "'" . mysql_real_escape_string($info['name'], $db) . "'",
    "''",
    "'" . mysql_real_escape_string($mobile, $db) . "'",
    "'" . mysql_real_escape_string($email, $db) . "'",
    "'" . mysql_real_escape_string($date, $db) . "'",
    "'" . mysql_real_escape_string($dateTime, $db) . "'",
    "'" . mysql_real_escape_string($lead_source, $db) . "'",
    "'" . mysql_real_escape_string($status, $db) . "'",
    "'" . mysql_real_escape_string($state, $db) . "'",
    "'" . mysql_real_escape_string($city, $db) . "'",
    "'" . mysql_real_escape_string($address, $db) . "'",
    "'" . mysql_real_escape_string($remark, $db) . "'",
    "'" . mysql_real_escape_string($company_name, $db) . "'",
    "'" . mysql_real_escape_string($product_s, $db) . "'",
    "'" . mysql_real_escape_string($product, $db) . "'",
    "'" . mysql_real_escape_string($utm_source, $db) . "'",
    "'" . mysql_real_escape_string($utm_medium, $db) . "'",
    "'" . mysql_real_escape_string($utm_campaign, $db) . "'",
    "'" . mysql_real_escape_string($campaign_id, $db) . "'",
    "'" . mysql_real_escape_string($campaign_name, $db) . "'",
    "'" . mysql_real_escape_string($facebook_lead_id, $db) . "'"
);

$query_lead_info_pre = "
    INSERT INTO lead_info_pre
    (" . implode(',', $fields) . ")
    VALUES
    (" . implode(',', $valuesArr) . ")
";

mysql_query($query_lead_info_pre, $db)
    or die(mysql_error($db));


/*
|--------------------------------------------------------------------------
| VALIDATE CATEGORY
|--------------------------------------------------------------------------
*/

if (!empty($product_s)) {

    $product_s_sql = mysql_real_escape_string($product_s, $db);
    $company_sql    = mysql_real_escape_string($company_name, $db);

    $sql2 = "
        SELECT *
        FROM pr_category
        WHERE company = '".$company_sql."'
        AND name = '".$product_s_sql."'
    ";

    $checkProductS = mysql_query($sql2, $db)
        or die(mysql_error($db));

    if (mysql_num_rows($checkProductS) == 0) {

        echo '<script>alert("Invalid Category Name!!");</script>';

        if (!empty($_GET['succ_url'])) {
            echo '<script>window.location="'.htmlspecialchars($_GET['succ_url']).'";</script>';
        }

        exit;

    } else {

        $product_s_final = $product_s;
    }
}


/*
|--------------------------------------------------------------------------
| VALIDATE PRODUCT / SERVICE
|--------------------------------------------------------------------------
*/

if (!empty($product)) {

    $product_sql = mysql_real_escape_string($product, $db);

    $sql5 = "
        SELECT *
        FROM services
        WHERE category = '".mysql_real_escape_string($product_s_final, $db)."'
        AND company = '".mysql_real_escape_string($company_name, $db)."'
        AND service = '".$product_sql."'
    ";

    $checkProduct = mysql_query($sql5, $db)
        or die(mysql_error($db));

    $checkProduct1 = mysql_num_rows($checkProduct);


    $sql6 = "
        SELECT *
        FROM products
        WHERE category = '".mysql_real_escape_string($product_s_final, $db)."'
        AND company = '".mysql_real_escape_string($company_name, $db)."'
        AND product = '".$product_sql."'
    ";

    $checkProduct3 = mysql_query($sql6, $db)
        or die(mysql_error($db));

    $checkProduct31 = mysql_num_rows($checkProduct3);


    if ($checkProduct1 == 0 && $checkProduct31 == 0) {

        echo '<script>alert("Invalid Product Name!!");</script>';

        if (!empty($_GET['succ_url'])) {
            echo '<script>window.location="'.htmlspecialchars($_GET['succ_url']).'";</script>';
        }

        exit;

    } else {

        $product_final = $product;
    }
}


/*
|--------------------------------------------------------------------------
| FACEBOOK CUSTOM FIELD MAPPING
|--------------------------------------------------------------------------
*/

$facebook_field_mapping = "
    SELECT *
    FROM facebook_field_mapping
    WHERE company_id = '".mysql_real_escape_string($info['company_id'], $db)."'
";

$row_fb = mysqli_query($conn, $facebook_field_mapping);

$insert_data = array();

if ($row_fb) {

    while ($rowre_fb = mysqli_fetch_assoc($row_fb)) {

        $fb_field_name     = $rowre_fb['fb_field_name'];
        $custom_field_name = $rowre_fb['custom_field_name'];

        if (isset($_REQUEST[$fb_field_name])) {

            $insert_data[$custom_field_name] =
                mysqli_real_escape_string(
                    $conn,
                    $_REQUEST[$fb_field_name]
                );
        }
    }
}


$columns = '';
$values  = '';

if (!empty($insert_data)) {

    $safe_columns = array();

    foreach ($insert_data as $key => $value) {

        /*
         * Field names are coming from your mapping table.
         */
        $safe_columns[] = $key;
    }

    $columns = ',' . implode(',', $safe_columns);

    $tmp_values = array();

    foreach ($insert_data as $value) {
        $tmp_values[] = "'" . $value . "'";
    }

    $values = ',' . implode(',', $tmp_values);
}


/*
|--------------------------------------------------------------------------
| COMPANY DUPLICATE SETTINGS
|--------------------------------------------------------------------------
*/

$qrytransv = "
    SELECT *
    FROM sales_setup
    WHERE company_id = '".mysql_real_escape_string($info['company_id'], $db)."'
";

$rstransv = mysql_query($qrytransv, $db)
    or die(mysql_error($db));

$rowre = mysql_fetch_assoc($rstransv);

$phone_no_duplicate = isset($rowre['phone_no_duplicate'])
    ? $rowre['phone_no_duplicate']
    : '';

$company_duplicate = isset($rowre['company_duplicate'])
    ? $rowre['company_duplicate']
    : '';

$email_duplicate = isset($rowre['email_duplicate'])
    ? $rowre['email_duplicate']
    : '';


/*
|--------------------------------------------------------------------------
| DUPLICATE CHECK
|
| IMPORTANT:
| Employee assignment happens ONLY AFTER this check.
|--------------------------------------------------------------------------
*/

$numEmail   = 0;
$numPhone   = 0;
$numCompany = 0;


/* Email duplicate */

if ($email_duplicate == '2') {

    $numEmail = 0;

} else {

    $email_sql = mysql_real_escape_string($email, $db);
    $company_sql = mysql_real_escape_string($info['company'], $db);

    if (!empty($email)) {

        $qrytrans = "
            SELECT sno
            FROM lead_info
            WHERE email = '".$email_sql."'
            AND company = '".$company_sql."'
            LIMIT 1
        ";

        $rstrans = mysql_query($qrytrans, $db)
            or die(mysql_error($db));

        $numEmail = mysql_num_rows($rstrans);
    }
}


/* Phone duplicate */

if ($mobile_10 != '') {

    if ($phone_no_duplicate == '2') {

        $numPhone = 0;

    } else {

        $mobile10_sql = mysql_real_escape_string($mobile_10, $db);
        $company_sql  = mysql_real_escape_string($info['company'], $db);

        $qrytrans = "
            SELECT sno
            FROM lead_info
            WHERE contact LIKE '%".$mobile10_sql."%'
            AND company = '".$company_sql."'
            LIMIT 1
        ";

        $rstrans = mysql_query($qrytrans, $db)
            or die(mysql_error($db));

        $numPhone = mysql_num_rows($rstrans);
    }

} else {

    $numPhone = 0;
}


/* Company duplicate */

if ($company_duplicate == '2') {

    $numCompany = 0;

} else {

    $company_name_sql = mysql_real_escape_string($company_name, $db);
    $company_sql      = mysql_real_escape_string($info['company'], $db);

    $qrytrans = "
        SELECT sno
        FROM lead_info
        WHERE lead_company = '".$company_name_sql."'
        AND company = '".$company_sql."'
        LIMIT 1
    ";

    $rstrans = mysql_query($qrytrans, $db)
        or die(mysql_error($db));

    $numCompany = mysql_num_rows($rstrans);
}


/*
|--------------------------------------------------------------------------
| DUPLICATE FOUND
|--------------------------------------------------------------------------
|
| IMPORTANT:
| No employee assignment.
| No balance deduction.
| No new lead insertion.
|--------------------------------------------------------------------------
*/

if ($numCompany > 0 || $numPhone > 0 || $numEmail > 0) {

    /*
     * Existing lead found.
     * Update status to Repeat New Lead only when allowed.
     */

    $email_sql  = mysql_real_escape_string($email, $db);
    $mobile_sql = mysql_real_escape_string($mobile_10, $db);
    $company_sql = mysql_real_escape_string($info['company'], $db);

    $qrytrans = "
        SELECT sno, status
        FROM lead_info
        WHERE
            (
                contact LIKE '%".$mobile_sql."%'
                OR email = '".$email_sql."'
            )
            AND company = '".$company_sql."'
        ORDER BY sno DESC
        LIMIT 1
    ";

    $rstrans = mysql_query($qrytrans, $db)
        or die(mysql_error($db));

    $lead = mysql_fetch_assoc($rstrans);

    if ($lead) {

        $old_status = $lead['status'];

        if (
            $old_status != 'Converted' &&
            $old_status != 'Agreement Prepared' &&
            $old_status != 'Payment Received' &&
            $old_status != 'New Lead' &&
            $old_status != 'In Discussion' &&
            $old_status != 'Follow Up' &&
            $old_status != 'Repeat New Lead' &&
            $old_status != 'Potential' &&
            $old_status != 'Process Started' &&
            $old_status != 'Duplicate Lead'
        ) {

            $lead_sno = intval($lead['sno']);

            $qry_lead_update = "
                UPDATE lead_info
                SET
                    status = 'Repeat New Lead',
                    last_update = '".date('Y-m-d H:i:s')."',
                    date = '".date('Y-m-d')."'
                WHERE sno = '".$lead_sno."'
            ";

            mysql_query($qry_lead_update, $db)
                or die(mysql_error($db));
        }
    }

    /*
     * VERY IMPORTANT:
     * Duplicate lead does NOT consume assignment balance.
     */

    echo "Duplicate Lead";
    exit;
}


/*
|--------------------------------------------------------------------------
| NEW LEAD
|--------------------------------------------------------------------------
|
| From here only NEW leads are processed.
|
| We lock both tables so two simultaneous API requests
| cannot take the same employee balance.
|--------------------------------------------------------------------------
*/

$assignment_locked = false;

mysql_query(
    "LOCK TABLES
        lead_info WRITE,
        assign_lead_autoo WRITE,
        attendance READ",
    $db
) or die(mysql_error($db));

$assignment_locked = true;


/*
|--------------------------------------------------------------------------
| FIND AVAILABLE EMPLOYEE
|--------------------------------------------------------------------------
*/

$assign_name = '';
$emp_sno = 0;

$source = $lead_source;
$today  = date('Y-m-d');

$product_sql = mysql_real_escape_string($product, $db);
$source_sql  = mysql_real_escape_string($source, $db);
$company_id  = mysql_real_escape_string($info['company_id'], $db);


$qry_maxid = "
    SELECT
        a.id,
        a.emp_name,
        a.Balance
    FROM assign_lead_autoo a
    WHERE
        a.product = '".$product_sql."'
        AND a.Source = '".$source_sql."'
        AND a.company_id = '".$company_id."'
        AND a.Balance > 0
        AND EXISTS (
            SELECT 1
            FROM attendance att
            WHERE
                att.empid = a.emp_name
                AND att.date = '".$today."'
                AND att.company_id = '".$company_id."'
        )
    ORDER BY
        a.last_assigned ASC,
        a.id ASC
    LIMIT 1
";

$rs_maxid = mysql_query($qry_maxid, $db)
    or die(mysql_error($db));


if (mysql_num_rows($rs_maxid) > 0) {

    $row_maxid = mysql_fetch_assoc($rs_maxid);

    $assign_name = $row_maxid['emp_name'];
    $emp_sno     = intval($row_maxid['id']);
}


/*
|--------------------------------------------------------------------------
| DEFAULT ASSIGNMENT
|--------------------------------------------------------------------------
*/

if (empty($assign_name) || $assign_name == '0') {

    $assign_name = 'MUDSEX003';
    $emp_sno = 0;
}


/*
|--------------------------------------------------------------------------
| INSERT NEW LEAD FIRST
|--------------------------------------------------------------------------
|
| We insert the lead while the tables are locked.
| After successful insertion, we deduct balance.
|--------------------------------------------------------------------------
*/

$countryCode_sql = mysql_real_escape_string($countryCode, $db);
$company_name_sql = mysql_real_escape_string($company_name, $db);
$person_name_sql = mysql_real_escape_string($person_name, $db);
$lead_adder_sql = mysql_real_escape_string($info['name'], $db);
$assign_name_sql = mysql_real_escape_string($assign_name, $db);
$mobile_sql = mysql_real_escape_string($mobile, $db);
$email_sql = mysql_real_escape_string($email, $db);
$date_sql = mysql_real_escape_string($date, $db);
$dateTime_sql = mysql_real_escape_string($dateTime, $db);
$lead_source_sql = mysql_real_escape_string($lead_source, $db);
$status_sql = mysql_real_escape_string($status, $db);
$state_sql = mysql_real_escape_string($state, $db);
$city_sql = mysql_real_escape_string($city, $db);
$address_sql = mysql_real_escape_string($address, $db);
$remark_sql = mysql_real_escape_string($remark, $db);
$company_info_sql = mysql_real_escape_string($info['company'], $db);
$product_s_final_sql = mysql_real_escape_string($product_s_final, $db);
$product_final_sql = mysql_real_escape_string($product_final, $db);
$utm_source_sql = mysql_real_escape_string($utm_source, $db);
$utm_medium_sql = mysql_real_escape_string($utm_medium, $db);
$utm_campaign_sql = mysql_real_escape_string($utm_campaign, $db);
$campaign_id_sql = mysql_real_escape_string($campaign_id, $db);
$campaign_name_sql = mysql_real_escape_string($campaign_name, $db);
$facebook_lead_id_sql = mysql_real_escape_string($facebook_lead_id, $db);


$query1 = "
    INSERT INTO lead_info
    (
        country_code,
        lead_company,
        person_name,
        lead_adder,
        assign_to,
        contact,
        email,
        date,
        last_update,
        source,
        status,
        state,
        city,
        address,
        remark,
        company,
        product_s,
        product,
        utm_source,
        utm_medium,
        utm_campaign,
        campaign_id,
        campaign_name,
        facebook_lead_id
        ".$columns."
    )
    VALUES
    (
        '".$countryCode_sql."',
        '".$company_name_sql."',
        '".$person_name_sql."',
        '".$lead_adder_sql."',
        '".$assign_name_sql."',
        '".$mobile_sql."',
        '".$email_sql."',
        '".$date_sql."',
        '".$dateTime_sql."',
        '".$lead_source_sql."',
        '".$status_sql."',
        '".$state_sql."',
        '".$city_sql."',
        '".$address_sql."',
        '".$remark_sql."',
        '".$company_info_sql."',
        '".$product_s_final_sql."',
        '".$product_final_sql."',
        '".$utm_source_sql."',
        '".$utm_medium_sql."',
        '".$utm_campaign_sql."',
        '".$campaign_id_sql."',
        '".$campaign_name_sql."',
        '".$facebook_lead_id_sql."'
        ".$values."
    )
";


$result_lead = mysql_query($query1, $db);

if (!$result_lead) {

    /*
     * Lead insertion failed.
     * Unlock tables before exiting.
     */

    mysql_query("UNLOCK TABLES", $db);

    die(mysql_error($db));
}


/*
|--------------------------------------------------------------------------
| GET INSERTED LEAD ID
|--------------------------------------------------------------------------
*/

$new_lead_id = mysql_insert_id();


/*
|--------------------------------------------------------------------------
| DEDUCT BALANCE
|--------------------------------------------------------------------------
|
| IMPORTANT:
| Balance is decreased directly by MySQL.
|
| We DO NOT use:
|
| $rem_bal = $lead_bal - 1
|
| This prevents stale balance problems.
|--------------------------------------------------------------------------
*/

if ($emp_sno > 0) {

    $update_balance = "
        UPDATE assign_lead_autoo
        SET
            Balance = Balance - 1,
            last_assigned = NOW()
        WHERE
            id = '".$emp_sno."'
            AND Balance > 0
    ";

    $result_balance = mysql_query($update_balance, $db)
        or die(mysql_error($db));


    /*
     * Exactly one row must be updated.
     */

    if (mysql_affected_rows() != 1) {

        /*
         * Balance could not be deducted.
         *
         * Since the tables are locked, we can safely
         * delete the lead that was just inserted.
         */

        mysql_query(
            "DELETE FROM lead_info WHERE sno = '".$new_lead_id."'",
            $db
        );

        mysql_query("UNLOCK TABLES", $db);

        die('Unable to update lead assignment balance.');
    }
}


/*
|--------------------------------------------------------------------------
| UNLOCK TABLES
|--------------------------------------------------------------------------
*/

mysql_query("UNLOCK TABLES", $db);


/*
|--------------------------------------------------------------------------
| FROM HERE ONWARD:
| Email / SMS / Campaign processing
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| ONE TIME EMAIL CAMPAIGN
|--------------------------------------------------------------------------
*/

$qry_sel_email = "
    SELECT *
    FROM mudsborg_ps_alert.email_key_ps
    WHERE company = 'Muds Management Private Limited'
    LIMIT 1
";

$rs_email_key = mysqli_query($conn, $qry_sel_email);

$rowre_email_key = array();

if ($rs_email_key) {
    $rowre_email_key = mysqli_fetch_assoc($rs_email_key);
}


/*
|--------------------------------------------------------------------------
| EMAIL CAMPAIGN
|--------------------------------------------------------------------------
*/

$company_id = '527';

$category = mysqli_real_escape_string($conn, $product_s_final);
$product_campaign = mysqli_real_escape_string($conn, $product_final);

$status_campaign = mysqli_real_escape_string($conn, $status);


$qry_sel_campaigns_email = "
    SELECT *
    FROM tbl_email_campaigns
    WHERE company_id = '".$company_id."'
    AND lead_status = '".$status_campaign."'
    AND category = '".$category."'
    AND FIND_IN_SET('".$product_campaign."', product)
    AND campaign_type = 'One Time'
";

$rs_campaigns_email = mysqli_query($conn, $qry_sel_campaigns_email);


if ($rs_campaigns_email && mysqli_num_rows($rs_campaigns_email) > 0) {

    $row_cam = mysqli_fetch_assoc($rs_campaigns_email);


    $qry_fetc_temp_email = "
        SELECT *
        FROM alerts_email_template
        WHERE sno = '".mysqli_real_escape_string($conn, $row_cam['temp_id'])."'
    ";

    $rs_temp_email = mysqli_query($conn, $qry_fetc_temp_email);

    $row_temp_email = array();

    if ($rs_temp_email) {
        $row_temp_email = mysqli_fetch_assoc($rs_temp_email);
    }


    $check_1 = mysqli_query(
        $conn,
        "
        SELECT push_email
        FROM user
        WHERE company = 'Muds Management Private Limited'
        AND level = 'admin'
        LIMIT 1
        "
    );

    $info_1 = array();

    if ($check_1) {
        $info_1 = mysqli_fetch_assoc($check_1);
    }


    if (
        isset($info_1['push_email']) &&
        $info_1['push_email'] == 'Yes'
    ) {

        $message = isset($row_temp_email['text'])
            ? $row_temp_email['text']
            : '';

        $message = str_replace(
            '#lead_name',
            $person_name,
            $message
        );

        $message = str_replace(
            '#product_category',
            $product_s,
            $message
        );

        $message = str_replace(
            '#product_service',
            $product,
            $message
        );

        $message = str_replace(
            '#lead_source',
            $lead_source,
            $message
        );

        $message = str_replace(
            '#lead_status',
            $status,
            $message
        );


        $final_message = $message;


        if (!empty($rowre_email_key['email_key'])) {

            leadofy_bulk_mail_api_camp(
                $rowre_email_key['email_key'],
                $row_temp_email['subject'],
                $email,
                '1',
                nl2br($final_message),
                '#',
                'Muds',
                'customercare@muds.co.in',
                '',
                '',
                $company_id,
                $row_cam['id']
            );
        }
    }
}


/*
|--------------------------------------------------------------------------
| SMS / EMAIL ALERT
|--------------------------------------------------------------------------
*/

if (
    isset($info['lead_sms_alert']) &&
    $info['lead_sms_alert'] == 'Yes'
) {

    if (
        isset($info['lead_sms']) &&
        $info['lead_sms'] == 'Activate'
    ) {

        $qry_sms = "
            SELECT *
            FROM user_lead
            WHERE company = '".mysql_real_escape_string($info['company'], $db)."'
            LIMIT 1
        ";

        $rs_sms = mysql_query($qry_sms, $db);

        $row_sms = mysql_fetch_array($rs_sms);


        if ($row_sms) {

            $sms_customer = $row_sms['lead_sms_data'];

            $mobile_sms = $mobile;

            $sms_api = $row_sms['lead_sms_api'];
            $mobile_company = $row_sms['lead_sms_mobile'];
            $senderid = $row_sms['lead_sms_sender_id'];
            $userid = $row_sms['lead_sms_user_id'];
            $pswd = $row_sms['lead_sms_password'];


            /*
             * SMS API
             */

            if (
                $row_sms['api_sms_alert'] == '1' &&
                $sms_api != '' &&
                $senderid != '' &&
                $pswd != '' &&
                $userid != ''
            ) {

                if (!empty($mobile_sms)) {
                    sendsms_api($mobile_sms, $sms_customer);
                }


                if (!empty($mobile_company)) {

                    $sms_company =
                        "API lead Reported- Name:" .
                        $person_name .
                        ", Mobile:" .
                        $mobile_sms .
                        " Plz do follow up";

                    sendsms_api(
                        $mobile_company,
                        $sms_company
                    );
                }
            }


            /*
             * Email API
             */

            if ($row_sms['api_email_alert'] == '1') {

                $e_mail = $email;

                $comp_mails = $row_sms['lead_add_email_id'];
                $subject = $row_sms['lead_add_email_sub'];
                $message1 = $row_sms['lead_add_email'];
                $from_name = $row_sms['company'];

                $message = str_replace(
                    "#mail_data",
                    $message1,
                    isset($a_temp_message1) ? $a_temp_message1 : ''
                );

                $message = str_replace(
                    "#Company_name",
                    $from_name,
                    $message
                );


                leadofy_mail_api(
                    "YjMzYzNjMTE0MjgwZDg0YjdkNzNlNmM0YThhOTE0NDI=",
                    $subject,
                    $e_mail,
                    "1",
                    $message,
                    "#",
                    $from_name,
                    $comp_mails
                );
            }
        }
    }
}


/*
|--------------------------------------------------------------------------
| SUCCESS
|--------------------------------------------------------------------------
*/

if (!empty($_GET['succ_url'])) {

    echo '<script type="text/javascript">';
    echo 'window.location.assign("' .
         htmlspecialchars($_GET['succ_url']) .
         '");';
    echo '</script>';

} else {

    echo "Lead Added Successfully";
}

?>