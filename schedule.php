<?php
set_time_limit(300);
require_once "config.php";

$today = date("Y-m-d");
$time = date("H:i:s");
$stime = "07:50:00";
$stime1 = "08:40:00";


$stime1_1 = "07:50:00";
$stime_1 = "08:40:00";

// $courier_mail_type_start_time = "07:50:00";
// $courier_mail_type_end_time = "08:40:00";

if ($time >= $stime && $time < $stime1) {

      require_once('admin/support/email_triger_in_and_out_courier.php');

}



$tuesday_ros_mail = "12:20:00";
$courier_mail_type_end_time = "01:10:00";
$cruent_week_day = date('l');


if ($time >= $stime && $time < $stime1 && $cruent_week_day == "Tuesday" ) {

      // include_once('admin/support/email_triger_ros_weekly_new.php');

}




$rta_pending_ten_days = date('d');

if($rta_pending_ten_days == "01" or $rta_pending_ten_days == "11" or $rta_pending_ten_days == "21"){

if ($time >= $stime && $time < $stime1) {

      include_once('admin/support/rta_pending_stge2_stage5_every_10days.php');

  }

}


$loc_stage_7 = date('d');

if($loc_stage_7 == "01" or $loc_stage_7 == "16" ){

if ($time >= $stime && $time < $stime1) {

      include_once('admin/support/email_triger_loc_stage7_15_days.php');

  }

}
$current_hour = (int) date('G'); // 0 to 23 (24-hour format)

if ($current_hour % 3 === 0) {
    $url = 'http://rosapp.mudserp.co.in/update_company_filters.php';

    $response = file_get_contents($url);
    if ($response === FALSE) {
        echo "❌ Failed to run update_company_filters.php at " . date('Y-m-d H:i:s') . "\n";
    } else {
        echo "✅ Script ran successfully at " . date('Y-m-d H:i:s') . "\n";
        echo $response;
    }
} else {
    echo "⏱ Not time to run yet. Current hour: $current_hour\n";
}


//================update user inactive===================//

    $url_inactive = 'https://mudserp.co.in/cron_jobs/update_user.php';

    $response_inactive = file_get_contents($url_inactive);
	
//================update user inactive===================//

//================update matched status in lead_info_pre table===================//

    $url_leadinfopre = 'https://mudserp.co.in/cron_jobs/lead_info_pre.php';

    $response_leadinfopre = file_get_contents($url_leadinfopre);
	
//================update matched status in lead_info_pre table===================//


// die;


$night_scheduling = "20:00:00";
$night_scheduling2 = "20:45:00";

//$stime1 = "19:14:00";
//echo $time;
//echo $stime;
//echo $stime1;

/*
// Here we are add static api key. if you want add this api somewhere else you have to keep in mind this....
function leadofy_mail_api($api_key, $subject, $emails, $type, $template, $url, $sender_name, $sender_email){
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'http://bulkmail.smsby2.in/api.html');
    curl_setopt($ch, CURLOPT_HEADER, FALSE);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
    $payload = array(
        'api_key' => "YjMzYzNjMTE0MjgwZDg0YjdkNzNlNmM0YThhOTE0NDI=",
        'subject' => $subject,
        'sender_name' => $sender_name,
        'sender_email' => $sender_email,
        'emails' => $emails,
        'type' => $type,
        'template' => $template,
        'url' => $url
    );
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
    $response = curl_exec($ch);
    curl_close($ch);
}
*/

function sendsms_bzy($number, $msg)
{
    global $sms_api;
    $api = $sms_api; //set your api here
    global $userid;
    $username = $userid; //set your username here
    global $pswd;
    $password = $pswd; //set your password here
    global $senderid;
    $sender = $senderid; //set your sender id here

    $number = urlencode($number);
    //echo $number = urlencode("8506009077");
    $msg = urlencode($msg);
    $api = str_replace("[@username]", $username, $api);
    $api = str_replace("[@password]", $password, $api);
    $api = str_replace("[@sender]", $sender, $api);
    $api = str_replace("[@number]", $number, $api);
    $api = str_replace("[@msg]", $msg, $api);
    $url = $api;
    $aa = file_get_contents($url);
    //echo $aa;
}
$company = "";
$comp_mails = "info@goodpickborg.com";
$date = date("Y-m-d", strtotime("-1 days"));
//echo $date;


$night_scheduling = "20:00:00";
$night_scheduling2 = "20:45:00";

// if ($time >= $stime && $time < $stime1) {
if ($time >= $night_scheduling && $time < $night_scheduling2) {
// if (1==1) {
    $qrytrans =
        "select * from user where level = 'admin' and company_id = '527' and email_alert='Yes' AND user_status = 'Active'";
    ($rstrans = mysql_query($qrytrans, $db)) or die(mysql_error($db));
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        $email = $rowtrans["email"];
        $company = $rowtrans["company"];
        $partner_id = $rowtrans["r_type"];

        /***************
         *BEGIN Selecting Business Partner Email And URL
         ****************/

        $qry_partner =
            "SELECT * from partners where partner_id='" .
            mysql_real_escape_string($partner_id) .
            "'";
        $rs_partner = mysql_query($qry_partner, $db);
        $row_partner = mysql_fetch_array($rs_partner);
        $partner_email = $row_partner["alert_email"];
        //$partner_url=$row_partner['url'];
        $partner_url = $row_partner["brand_name"];
        //$partner_url="BORG SUITE";

        /***************
         *END Selecting Business Partner Email And URL
         ****************/

        $qrytransv =
            "select sum(total) as sales_sum from sales where company='" .
            $company .
            "' and p_date='" .
            $date .
            "'";
        ($rstransv = mysql_query($qrytransv, $db)) or die(mysql_error($db));
        $rowre = mysql_fetch_assoc($rstransv);
        $sales = $rowre["sales_sum"];

        $qrytransp =
            "select sum(total) as purchase_sum from purchase where company='" .
            $company .
            "' and p_date='" .
            $date .
            "'";
        ($rstransp = mysql_query($qrytransp, $db)) or die(mysql_error($db));
        $rowrp = mysql_fetch_assoc($rstransp);
        $purchase = $rowrp["purchase_sum"];

        $qrytranse =
            "select sum(payment) as expense_sum from emp_expenses where company='" .
            $company .
            "' and date='" .
            $date .
            "'";
        ($rstranse = mysql_query($qrytranse, $db)) or die(mysql_error($db));
        $rowree = mysql_fetch_assoc($rstranse);
        $expenses = $rowree["expense_sum"];

        $qrytranss =
            "select sum(total_payable_salary) as salary_sum from salary where company='" .
            $company .
            "' and date='" .
            $date .
            "'";
        ($rstranss = mysql_query($qrytranss, $db)) or die(mysql_error($db));
        $rowres = mysql_fetch_assoc($rstranss);
        $salary = $rowres["salary_sum"];

        $qrytransv1 =
            "select sum(total) as sales_sum,sum(paid) as sales_paid from sales where company='" .
            $company .
            "' and p_date='" .
            $date .
            "'";
        ($rstransv1 = mysql_query($qrytransv1, $db)) or die(mysql_error($db));
        $rowre1 = mysql_fetch_assoc($rstransv1);
        $sales1 = $rowre1["sales_sum"];
        $sales2 = $rowre1["sales_paid"];

        $qrytransp1 =
            "select sum(total) as purchase_sum,sum(paid) as purchase_paid from purchase where company='" .
            $company .
            "' and p_date='" .
            $date .
            "'";
        ($rstransp1 = mysql_query($qrytransp1, $db)) or die(mysql_error($db));
        $rowrp1 = mysql_fetch_assoc($rstransp1);
        $purchase1 = $rowrp1["purchase_sum"];
        $purchase2 = $rowrp1["purchase_paid"];

        $totaldebt = $purchase2 + $expenses2 + $salary2;

        //$message1 .= "Payment Credited: Rs".number_format($sales2,2).", ";
        //$message1 .= "Payment Debited: Rs".number_format($totaldebt,2).", ";

        $abc_style_td = "style='border-top: 1px solid #ddd;'";
        $subject = $partner_url . " Daily Account Statement - $company";
        $message =
            $partner_url .
            " Accounts Details for " .
            $company .
            " on Dated:" .
            $date .
            "<br/><br/>";
        $message .=
            '<table class="tr" width="100%">' .
            "<tr><td " .
            $abc_style_td .
            ">Sales/Service Billing </td><td " .
            $abc_style_td .
            ">Rs." .
            number_format($sales, 2) .
            "</td></tr>" .
            "<tr><td " .
            $abc_style_td .
            ">Purchase Billing </td><td " .
            $abc_style_td .
            ">Rs." .
            number_format($purchase, 2) .
            "</td></tr>" .
            "<tr><td " .
            $abc_style_td .
            ">General Expenses </td><td " .
            $abc_style_td .
            ">Rs." .
            number_format($expenses, 2) .
            "</td></tr>" .
            "<tr><td " .
            $abc_style_td .
            ">Employees Salary Credited </td><td " .
            $abc_style_td .
            ">Rs." .
            number_format($salary, 2) .
            "</td></tr>" .
            "<tr><td " .
            $abc_style_td .
            ">Payment  Credited</td><td " .
            $abc_style_td .
            ">Rs." .
            number_format($sales2, 2) .
            "</td></tr>" .
            "<tr><td " .
            $abc_style_td .
            ">Payment Debited </td><td " .
            $abc_style_td .
            ">Rs." .
            number_format($totaldebt, 2) .
            "</td></tr>" .
            "<tr><td " .
            $abc_style_td .
            ' colspan="2"></td></tr>' .
            "</table>";
        $message .= "<b><br>Happy Business Day<br><br>
        Regards<br>
        Team - $partner_url </b>";
        $message = str_replace("#mail_data", $message, $a_temp_message);

        $headers = "From:" . $partner_url . " <" . $partner_email . ">";
        //mail($email,$subject,$message, $headers);
        //curl_mail($message, $subject, $email, $partner_email, $partner_url);
        leadofy_mail_api(
            "ODc1MTYwMjhmNzRmODQ3MTA3ZTViNTVkZTRjOGI5OTE=",
            $subject,
            $email,
            "1",
            $message,
            "#",
            $partner_url,
            $partner_email,
            $partner_url,
            $partner_email
        );
		
		leadofy_mail_api(
            "ODc1MTYwMjhmNzRmODQ3MTA3ZTViNTVkZTRjOGI5OTE=",
            $subject,
            'manish@muds.co.in',
            "1",
            $message,
            "#",
            $partner_url,
            $partner_email,
            $partner_url,
            $partner_email
        );
		
        usleep(100);
        //echo $email;
        //echo ' - '.$subject;
        //echo ' - '.$message;
        //echo ' - '.$partner_url;
        //echo ' - '.$partner_email.'<br>';

        $email = "";
        $subject = "";
        $message = "";
        $partner_url = "";
        $partner_email = "";
        $headers = "";
    }

    //=======================Lead Email Alert User Wise======================
    $k_lead_alert =
        "select * from user where level='admin' and company_id = '527' and  lead_sms_alert = 'Yes' and lead_sms='Activate' AND user_status = 'Active'";
    ($k_rs_lead = mysql_query($k_lead_alert, $db)) or die(mysql_error($db));
    while ($k_lead_row = mysql_fetch_array($k_rs_lead)) {
        $l_company1 = $k_lead_row["company"];
        $partner_id = $k_lead_row["r_type"];
        $date1 = date("Y-m-d");
        $k_emp_qry =
            "select * from user where company='" .
            $l_company1 .
            "' and company_id = '527' and user_status='Active'";
        ($k_emp_rs = mysql_query($k_emp_qry, $db)) or die(mysql_error($db));
        while ($k_emp_row = mysql_fetch_array($k_emp_rs)) {
            $l_name = $k_emp_row["name"];
            $emp_email = $k_emp_row["email"];

            $k_qry_partner =
                "SELECT * from partners where partner_id='" .
                mysql_real_escape_string($partner_id) .
                "'";
            $k_rs_partner = mysql_query($k_qry_partner, $db);
            $k_row_partner = mysql_fetch_array($k_rs_partner);
            $from_email = $k_row_partner["alert_email"];
            $partner_url = $k_row_partner["brand_name"];

            if ($emp_email) {
                $abc_style_td = "style='border-top: 1px solid #ddd;'";
                $subject = "List of Today's Followup Leads - $l_company1";
                $message = "Hey $l_name,<br>
                Here is your list of today's followup leads:<br>
                Start followup now & Increase your conversion Rate.<br><hr><br>";
                $io = 1;

                $k_lead_qry =
                    "select * from lead_info where assign_to='" .
                    $l_name .
                    "' and next_call='" .
                    $date1 .
                    "' and company='" .
                    $l_company1 .
                    "'";
                ($k_lead_rs = mysql_query($k_lead_qry, $db)) or
                    die(mysql_error($db));
                $check2 = mysql_num_rows($k_lead_rs);
                if ($check2 > 0) {
                    $message .= '<table class="tr" width="100%">';
                    while ($k_row = mysql_fetch_array($k_lead_rs)) {
                        $le_name = $k_row["person_name"];
                        $le_number = $k_row["contact"];
                        $le_company = $k_row["lead_company"];
                        $le_email = $k_row["email"];
                        $message .=
                            "<tr><td " .
                            $abc_style_td .
                            ">Followup Lead-" .
                            $io .
                            "</td><td " .
                            $abc_style_td .
                            ">&nbsp;</td></tr>" .
                            "<tr><td " .
                            $abc_style_td .
                            ">Person Name-</td><td " .
                            $abc_style_td .
                            ">" .
                            $le_name .
                            "</td></tr>" .
                            "<tr><td " .
                            $abc_style_td .
                            ">Contact Number-</td><td " .
                            $abc_style_td .
                            ">" .
                            $le_number .
                            "</td></tr>" .
                            "<tr><td " .
                            $abc_style_td .
                            ">Company Name-</td><td " .
                            $abc_style_td .
                            ">" .
                            $le_company .
                            "</td></tr>" .
                            "<tr><td " .
                            $abc_style_td .
                            ">Email Id-</td><td " .
                            $abc_style_td .
                            ">" .
                            $le_email .
                            "</td></tr>" .
                            "<tr><td " .
                            $abc_style_td .
                            ' colspan="2"><hr></td></tr>';
                        $io++;
                    }

                    $message .= "</table>";
                    $message = str_replace(
                        "#mail_data",
                        $message,
                        $a_temp_message
                    );
                    //                $from_email =$emp_email;
                    //                echo "KKR INDIA";
                    $message .
                        "<br>" .
                        $subject .
                        "<br>" .
                        $emp_email .
                        "<br>" .
                        $from_email .
                        "<br>" .
                        $l_company1 .
                        "<br>";
                    //                echo "KKR INDIA<br>";
                    //curl_mail($message, $subject, $emp_email, $from_email, $l_company1);
                    leadofy_mail_api(
                        "ODc1MTYwMjhmNzRmODQ3MTA3ZTViNTVkZTRjOGI5OTE=",
                        $subject,
                        $emp_email,
                        "1",
                        $message,
                        "#",
                        $l_company1,
                        $from_email,
                        $l_company1,
                        $from_email
                    );
                    usleep(100);
                }
            }
        }
        //    echo "KKR INDIA <br><br>";
    }
    //=======================Lead Email Alert User Wise======================

    $qrytrans1 =
        "select * from user where level = 'admin' and company_id = '527' and sms_alert='Yes'  AND user_status = 'Active'";
    ($rstrans1 = mysql_query($qrytrans1, $db)) or die(mysql_error($db));
    while ($rowtrans1 = mysql_fetch_array($rstrans1)) {
        $mobile = $rowtrans1["mobile"];
        $company1 = $rowtrans1["company"];
        $partner_id = $rowtrans1["r_type"];

        /***************
         *BEGIN Selecting Business Partner sms account details And URL
         ****************/

        $qry_partner =
            "SELECT * from partners where partner_id='" .
            mysql_real_escape_string($partner_id) .
            "'";
        $rs_partner = mysql_query($qry_partner, $db);
        $row_partner = mysql_fetch_array($rs_partner);
        $userid = $row_partner["sms_userid"];
        $pswd = $row_partner["sms_password"];
        $senderid = $row_partner["sms_senderid"];
        $sms_api = $row_partner["sms_api"];
        $company_name = $row_partner["company"];
        //$partner_url=$row_partner['url'];
        $partner_url = $row_partner["brand_name"];
        //$partner_url="BORG SUITE";//$row_partner['url'];

        /***************
         *END Selecting Business Partner sms account details And URL
         ****************/

        $qrytransv1 =
            "select sum(total) as sales_sum,sum(paid) as sales_paid from sales where company='" .
            $company1 .
            "' and p_date='" .
            $date .
            "'";
        ($rstransv1 = mysql_query($qrytransv1, $db)) or die(mysql_error($db));
        $rowre1 = mysql_fetch_assoc($rstransv1);
        $sales1 = $rowre1["sales_sum"];
        $sales2 = $rowre1["sales_paid"];

        $qrytransp1 =
            "select sum(total) as purchase_sum,sum(paid) as purchase_paid from purchase where company='" .
            $company1 .
            "' and p_date='" .
            $date .
            "'";
        ($rstransp1 = mysql_query($qrytransp1, $db)) or die(mysql_error($db));
        $rowrp1 = mysql_fetch_assoc($rstransp1);
        $purchase1 = $rowrp1["purchase_sum"];
        $purchase2 = $rowrp1["purchase_paid"];

        $qrytranse1 =
            "select sum(total) as expense_sum,sum(payment) as expense_payment from emp_expenses where company='" .
            $company1 .
            "' and date='" .
            $date .
            "'";
        ($rstranse1 = mysql_query($qrytranse1, $db)) or die(mysql_error($db));
        $rowree1 = mysql_fetch_assoc($rstranse1);
        $expenses1 = $rowree1["expense_sum"];
        $expenses2 = $rowree1["expense_payment"];

        $qrytranss1 =
            "select sum(nsc) as salary_sum,sum(payment) as salary_payment from salary where company='" .
            $company1 .
            "' and date='" .
            $date .
            "'";
        ($rstranss1 = mysql_query($qrytranss1, $db)) or die(mysql_error($db));
        $rowres1 = mysql_fetch_assoc($rstranss1);
        $salary1 = $rowres1["salary_sum"];
        $salary2 = $rowres1["salary_payment"];

        $totalexp = $purchase1 + $expenses1 + $salary1;
        $totaldebt = $purchase2 + $expenses2 + $salary2;

        $message1 =
            $partner_url .
            " Account Statement as on " .
            $date .
            " for " .
            $company1 .
            "- ";
        $message1 .= "Sales/Service: Rs" . number_format($sales1, 2) . ", ";
        $message1 .= "Expenses: Rs" . number_format($totalexp, 2) . ", ";
        $message1 .= "Payment Credited: Rs" . number_format($sales2, 2) . ", ";
        $message1 .=
            "Payment Debited: Rs" . number_format($totaldebt, 2) . ", ";

        //echo $mobile;
        //echo ' - '.$message1;
        //echo ' - '.$userid;
        //echo ' - '.$pswd;
        //echo ' - '.$senderid;
        //echo ' - '.$partner_url.'<br>';

        sendsms_bzy($mobile, $message1);

        $mobile = "";
        $message1 = "";
        $userid = "";
        $pswd = "";
        $senderid = "";
        $sms_api = "";
        $partner_url = "";
        $company_name = "";

        usleep(100);
    }

    //code for sending lead follow up sms starts

    $qrylead = "select * from lead_info where next_call=CURDATE()";
    ($rslead = mysql_query($qrylead, $db)) or die(mysql_error($db));
    while ($rowlead = mysql_fetch_array($rslead)) {
        $contact_lead = $rowlead["contact"];
        $company_lead = $rowlead["company"];
        $person_name = $rowlead["person_name"];
        $product = $rowlead["product"];
        $assign_to = $rowlead["assign_to"];
        $company = $rowlead["lead_company"];
        $company_user = $rowlead["company"];
        $leadid = $rowlead["sno"];

        $qry_pid =
            "select * from user where level = 'admin' and company_id = '527' and company='" .
            $company_lead .
            "'  AND user_status = 'Active'";
        ($rs_pid = mysql_query($qry_pid, $db)) or die(mysql_error($db));
        $row_pid = mysql_fetch_array($rs_pid);
        $partner_id = $row_pid["r_type"];

        /***************
         *BEGIN Selecting Business Partner sms account details And URL
         ****************/

        $qry_partner =
            "SELECT * from partners where partner_id='" .
            mysql_real_escape_string($partner_id) .
            "'";
        $rs_partner = mysql_query($qry_partner, $db);
        $row_partner = mysql_fetch_array($rs_partner);
        $userid = $row_partner["sms_userid"];
        $pswd = $row_partner["sms_password"];
        $senderid = $row_partner["sms_senderid"];
        $sms_api = $row_partner["sms_api"];
        //$partner_url=$row_partner['url'];
        $partner_url = $row_partner["brand_name"];
        //$partner_url="BORG SUITE";//$row_partner['url'];

        /***************
         *END Selecting Business Partner sms account details And URL
         ****************/

        $qrysales =
            "select * from user where name='" .
            $assign_to .
            "' and company_id = '527' and company='" .
            $company_user .
            "'  AND user_status = 'Active' LIMIT 1";
        ($rssales = mysql_query($qrysales, $db)) or die(mysql_error($db));
        while ($rowsales = mysql_fetch_array($rssales)) {
            $mobile_lead = $rowsales["mobile"];
        }
        $message_lead = $partner_url . "-";
        $message_lead .= " Today's Follow ups:";
        $message_lead .= "TrackingID-" . $leadid . ", ";
        $message_lead .= $person_name . ", ";
        $message_lead .= "Contact No-" . $contact_lead . ", ";
        $message_lead .= "for " . $product . ", ";
        $message_lead .= "Company-" . $company;

        //echo "Mobile No- ".$mobile_lead."<br />";
        //echo "Message- ".$message_lead;
        //echo $mobile_lead;
        //echo ' - '.$message_lead;
        //echo ' - '.$userid;
        //echo ' - '.$pswd;
        //echo ' - '.$senderid;
        //echo ' - '.$partner_url.'<br>';
        sendsms_bzy($mobile_lead, $message_lead);

        $mobile_lead = "";
        $message_lead = "";
        $userid = "";
        $pswd = "";
        $senderid = "";
        $sms_api = "";
        $partner_url = "";

        usleep(100);
    }

    //code for sending lead follow up sms ends

    $qry_customer =
        "SELECT name,company,email FROM customer where company = 'Muds Management Private Limited' ";
    ($rs_customer = mysql_query($qry_customer, $db)) or die(mysql_error($db));
    while ($row_customer = mysql_fetch_array($rs_customer)) {
        $qrysales =
            "select sum(od) as od,due_date as due_date from sales where due_date <='" .
            $date .
            "' and customer='" .
            mysql_real_escape_string($row_customer["name"]) .
            "' and company='" .
            $row_customer["company"] .
            "'";
        //echo $qrysales;
        ($rssales = mysql_query($qrysales, $db)) or die(mysql_error($db));
        while ($rowsales = mysql_fetch_array($rssales)) {
            $qryusremail =
                "select * from user where company='" .
                $row_customer["company"] .
                "' and company_id = '527' and level='admin' AND user_status = 'Active'";
            ($reusremail = mysql_query($qryusremail, $db)) or
                die(mysql_error($db));
            $rowusremail = mysql_fetch_assoc($reusremail);

            $comp_name = mb_substr($row_customer['company'], 0, 50);
            //$message = <<<MSG
            $message = "<p style='line-height: 23px;
    font-size: 17px;'> 
Dear Customer,<br><br>

This is with Reference to our Sale/Service Invoice, We are here to request for the payment due against your order/s placed with us.
<br><br>
<strong>Over Draft Payment Details:</strong>
<br><br>
Overdraft Balance: Rs. $rowsales[od]
<br><br>
Due Date:  Immediate.
<br><br>
Kindly Clear your dues by due Date.
<br><br>

Note:   If already Paid, Please ignore this mail alert.
<br>
<br><strong>
Thanks
<br>
Sincerely,
<br>
$row_customer[company]
</strong><br><br>
The alert has been sent to the registered e-mail ID against your aforementioned account. In case you wish to register an alternate e-mail ID or any Correction in the registration details, Please intimate to sales/support Manager.
</p>";
        

            $message = str_replace("#mail_data", $message, $a_temp_message1);
            $message = str_replace("#Company_name", $comp_name, $message);

            $from_name = $row_customer["company"];
            $subject = "Pending payment Reminder-" . $from_name;

            $from_mail = $rowusremail["b_email"];
            $header = "From: " . $from_name . " <" . $from_mail . ">\r\n";
           
        //             print_r($message);

        // die;
        
            //                 echo $row_customer['name']."-";
            //                 echo $rowsales['od']."-";
            //                 echo $row_customer['email']."-";
            //                 echo $rowusremail['b_email']."<br>";
            //                 echo "Subject".$subject." ".$from_name." ".$from_mail."<br>";
            //                 echo $message;
            //                 echo $rowsales['due_date'].'<br>';
            //                 echo $row_freq['od_alrt_freq'].'<br>';
            //                 echo $freq.'<br>';



            //                 die;



            if ($rowusremail["od_email_alert"] == "Yes") {
                if ($rowusremail["od_email"] == "Activate") {
                    $now = time(); // or your date as well
                    $your_date = strtotime($rowsales["due_date"]);
                    $datediff = $now - $your_date;
                    $freq = floor($datediff / (60 * 60 * 24));

                    $qry_freq =
                        "select od_alrt_freq from user where company='" .
                        $row_customer["company"] .
                        "' and company_id = '527' and level='admin' AND user_status = 'Active'";
                    ($rs_freq = mysql_query($qry_freq, $db)) or
                        die(mysql_error($db));
                    $row_freq = mysql_fetch_assoc($rs_freq);

                    if ($freq % $row_freq["od_alrt_freq"] == 0) {
                        if ($rowsales["od"] > 1) {
                            //mail($row_customer['email'],$subject,$message,$header);
                            //curl_mail($message, $subject, $row_customer['email'], $from_mail, $from_name);
                            leadofy_mail_api(
                                "ODc1MTYwMjhmNzRmODQ3MTA3ZTViNTVkZTRjOGI5OTE=",
                                $subject,
                                $row_customer["email"],
                                // 'techsupport1@muds.co.in',
                                "1",
                                $message,
                                "#",
                                $from_name,
                                $from_mail,
                                $from_name,
                                $from_mail
                            );
                            usleep(100);
                            //echo $row_customer['name']."-";
                            //echo $rowsales['od']."-";
                            //echo $row_customer['email']."-";
                            //echo $rowusremail['b_email']."<br>";
                            //echo $subject." ".$from_name." ".$from_mail."<br>";
                            //echo $message;
                            //echo $rowsales['due_date'].'<br>';
                            //echo $row_freq['od_alrt_freq'].'<br>';
                            //echo $freq.'<br>';
                        }
                    }
                }
            }
        }
    }
}




/***********************************
 * alert AMC starts
 ***********************************/
//$evening21 = "22:00:00";
//$evening22 = "23:30:00";
$evening21 = "06:00:00";
$evening22 = "06:30:00";
if ($time >= $evening21 && $time < $evening22) {
    //    echo "werewr";
    $qry_amc_details =
        "select * from user_support  where company_id = '527' and sms_alert_sup = '1' and sms_alert_user='1'";
    ($rs_amc_details = mysql_query($qry_amc_details, $db)) or
        die(mysql_error($db));
    while ($row_amc_details = mysql_fetch_array($rs_amc_details)) {
        $company_id = $row_amc_details["company_id"];
        $sms_receiver = $row_amc_details["sms_receiver"];
        $amc_receiver = $row_amc_details["amc_receiver"];
        $amc_msg = $row_amc_details["amc_msg"];

        $p_userid = $row_amc_details["sms_userid"];
        $p_pswd = $row_amc_details["sms_pswd"];
        $p_senderid = $row_amc_details["sms_senderid"];
        //    echo "<br><br>";
        $qry_comp_details =
            "select * from company_info  where company_id = '" .
            $company_id .
            "'";
        ($rs_comp_details = mysql_query($qry_comp_details, $db)) or
            die(mysql_error($db));
        while ($row_comp_details = mysql_fetch_array($rs_comp_details)) {
            $company_name = $row_comp_details["company_name"];
            $company_brand_name = $row_comp_details["brand_name"];
        }

        if (empty($company_brand_name)) {
            $company_brand_name = $company_name;
        }

        // Get AMC Reciver
        $qry_amc_rec =
            "select amc_receiver, amc_exp_alert from user_support  where company_id = '" .
            $company_id .
            "'";
        ($qry_amc_rec = mysql_query($qry_amc_rec, $db)) or
            die(mysql_error($db));
        while ($row_amc = mysql_fetch_array($qry_amc_rec)) {
            $amc_receiver = $row_amc["amc_receiver"];
            $amc_exp_alert = $row_amc["amc_exp_alert"];
        }

        $qrytrans1 =
            "select * from user where level = 'admin' and company_id = '527' and company_id = '" .
            $company_id .
            "' AND user_status = 'Active'";
        ($rstrans1 = mysql_query($qrytrans1, $db)) or die(mysql_error($db));
        while ($rowtrans1 = mysql_fetch_array($rstrans1)) {
            $mobile = $rowtrans1["mobile"];
            $company1 = $rowtrans1["company"];
            $partner_id = $rowtrans1["r_type"];

            /***************
             *BEGIN Selecting Business Partner sms account details And URL
             ****************/

            $qry_partner =
                "SELECT * from partners where partner_id='" .
                mysql_real_escape_string($partner_id) .
                "'";
            $rs_partner = mysql_query($qry_partner, $db);
            $row_partner = mysql_fetch_array($rs_partner);
            $p_sms_api = $row_partner["sms_api"];
            //    $p_partner_url=$row_partner['url'];
            $p_partner_url = "BROG SUITE";
            $partner_url = $row_partner["brand_name"];

            $api = str_replace("[@username]", $p_userid, $p_sms_api);
            $api = str_replace("[@password]", $p_pswd, $api);
            $user_api = str_replace("[@sender]", $p_senderid, $api);
            //    echo $user_api;
            //    $sms_url = "http://smsby2.in/sendsms.php?username=$userid&password=$pswd&sender=[@sender]&mobile=[@number]&message=[@msg]&route=T";
        }

        $cr_date = date("Y-m-d");
        $pre_date1 = date("Y-m-d", strtotime("+1 day", strtotime($cr_date)));
        $pre_date2 = date("Y-m-d", strtotime("+2 day", strtotime($cr_date)));
        $pre_date3 = date("Y-m-d", strtotime("+3 day", strtotime($cr_date)));
        $pre_date4 = date("Y-m-d", strtotime("+7 day", strtotime($cr_date)));
        $qry_contract_details =
            "select * from contract  where company = '" .
            $company_name .
            "' and (e_date='" .
            $cr_date .
            "' or e_date='" .
            $pre_date1 .
            "' or e_date='" .
            $pre_date2 .
            "' or e_date='" .
            $pre_date3 .
            "' or e_date='" .
            $pre_date4 .
            "')";
        ($rs_contract_details = mysql_query($qry_contract_details, $db)) or
            die(mysql_error($db));
        while (
            $row_contract_details = mysql_fetch_array($rs_contract_details)
        ) {
            $customer_name = $row_contract_details["distributor"];
            $exp_date = $row_contract_details["e_date"];
            $qrydist2 =
                "select * from customer where name='" .
                $customer_name .
                "' and company_id='" .
                $company_id .
                "';";
            ($rsdist2 = mysql_query($qrydist2)) or die(mysql_error($db));
            while ($rowdist2 = mysql_fetch_assoc($rsdist2)) {
                $user_phone = $rowdist2["contact"];
                $to_mail = $rowdist2["email"];
            }
            if ($user_phone != "") {
                if ($exp_date == $cr_date) {
                    $query2 =
                        "update contract  SET status='Expired' where sno='" .
                        $row_contract_details["sno"] .
                        "'";
                    ($rstrans2 = mysql_query($query2, $db)) or
                        die(mysql_error($db));
                }
                $comp_names = $amc_receiver . "" . $company_brand_name;
                //$cu_msg = "Dear Customer, AMC with contract-".$row_contract_details['sno']." For ".$row_contract_details['category']." is scheduled to expire on ".$exp_date.". Plz renew on or before ".$exp_date.".Thanks. ".$comp_names;
                $cu_msg =
                    "Dear Customer,AMC with contract " .
                    $row_contract_details["sno"] .
                    " For " .
                    $row_contract_details["category"] .
                    " is scheduled to expire on " .
                    $exp_date .
                    ". Plz renew on or before " .
                    $exp_date .
                    ". Thanks. " .
                    $comp_names;
                if ($amc_exp_alert == "1") {
                    sendsms_bzx($user_phone, $cu_msg, $user_api);
                }
                $con_id = $row_contract_details["sno"];
                $con_serv = $row_contract_details["category"];
                $mail_msg =
                    '<p>Dear Customer,<br><br>
                It is to inform that your Annual Maintenance Contact Id- "' .
                    $con_id .
                    '" for service- "' .
                    $con_serv .
                    '" has been scheduled to expire on Dated "' .
                    $exp_date .
                    '". <br><br>
                Kindly Renew your contract on or before expiry date to enjoy continued services.<br>
                <br><br><strong>
                Happy Business Day !!
                <br><br>
                Thanks<br>
                Regards<br>
                Team -' .
                    $company_brand_name .
                    "</strong><br><p>";
                $subject = "AMC Expiry Notification Alert";
                $from_mail = "admin@borgerp.com";
                $message = str_replace(
                    "#mail_data",
                    $mail_msg,
                    $a_temp_message1
                );
                $message = str_replace(
                    "#Company_name",
                    $company_name,
                    $message
                );
                //echo $message;
                //curl_mail($message, $subject, $to_mail, $from_mail, $company_name);
                if ($amc_exp_alert == "1") {
                    leadofy_mail_api(
                        "ODc1MTYwMjhmNzRmODQ3MTA3ZTViNTVkZTRjOGI5OTE=",
                        $subject,
                        $to_mail,
                        "1",
                        $message,
                        "#",
                        $company_name,
                        $from_mail,
                        $company_name,
                        $from_mail
                    );
                }
            }
            $amc_msg .= "-Contact Id:" . $row_contract_details["sno"];
            //sendsms_bzx($amc_receiver, $amc_msg, $user_api);
        }
    }
}

function sendsms_bzx($user_phone, $cu_msg, $user_api)
{
    $number = urlencode($user_phone);
    $msg = urlencode($cu_msg);
    $api = str_replace("[@number]", $number, $user_api);
    $api = str_replace("[@msg]", $msg, $api);

    $url2 = $api;
    $aa = file_get_contents($url2);
}
/***********************************
 *lead alert AMC ends
 ***********************************/

//echo success1;

//USM expire schedule email code starts here
//code Added by Deepak Jangir, on dated 19-Aug-2015
$evening1 = "17:00:00";
$evening2 = "18:00:00";
if ($time >= $evening1 && $time < $evening2) {
    $todate = strtotime($today);
    $qry_expire = "select * from licence_info where  company_id = '527'";
    ($rs_expire = mysql_query($qry_expire, $db)) or die(mysql_error($db));
    while ($row_expire = mysql_fetch_array($rs_expire)) {
        $acc_fromdate = strtotime($row_expire["acc_exp"]);
        $acc_seconds = $acc_fromdate - $todate; // Number of seconds between the two dates
        $acc_days = floor($acc_seconds / (24 * 60 * 60)); // convert to days

        $t_sdate = date(
            "Y-m-d",
            strtotime("-15 day", strtotime($row_expire["acc_exp"]))
        );
        $partner_id = $row_expire["partner_id"];

        /***************
         *BEGIN Selecting Business Partner sms account details And URL
         ****************/

        $qry_partner =
            "SELECT * from partners where partner_id='" .
            mysql_real_escape_string($partner_id) .
            "'";
        $rs_partner = mysql_query($qry_partner, $db);
        $row_partner = mysql_fetch_array($rs_partner);
        $userid = $row_partner["sms_userid"];
        $pswd = $row_partner["sms_password"];
        $senderid = $row_partner["sms_senderid"];
        $sms_api = $row_partner["sms_api"];
        $partner_email = $row_partner["alert_email"];
        //$partner_url=$row_partner['url'];
        $partner_url = $row_partner["brand_name"];
        //$partner_url="BORG SUITE";

        /***************
         *END Selecting Business Partner sms account details And URL
         ****************/

        $subject = $partner_url . " :- Important Notification";
        $from_name = $partner_url;
        $from_mail = $partner_email;
        $header = "From: " . $from_name . " <" . $from_mail . ">\r\n";

        if (
            $acc_days == 1 ||
            $acc_days == 2 ||
            $acc_days == 3 ||
            $acc_days == 7
        ) {
            $qry_acc =
                "select email,mobile from user where company_id=" .
                $row_expire["company_id"] .
                " and company_id = '527' and level='admin' AND user_status = 'Active'";
            ($rs_acc = mysql_query($qry_acc, $db)) or die(mysql_error($db));
            $row_acc = mysql_fetch_array($rs_acc);

            $acc_Date = $row_expire["acc_exp"];
            $acc_exp = date("d-m-Y", strtotime($acc_Date));

            $message = "Dear Sir/Madam,<br>

                           It's hereby to update you that $partner_url account is going to expire on dated $acc_exp. <br>
                           Kindly get it renewed on time so that your business optimization process would get continued in order to accomplish expected business results.
                        <br>
                           $partner_url time bound Journey with Enterprises-<br>

                              0-2 Months -   Business Optimization<br>
                              2-3 Months -   Business Reform<br>
                              3rd month onwards-  Enjoy Managed Business with better growth<br>

                          $partner_url drives all critical business operations effortlessly to stay at the forefront of evolving technologies.  <br>
                          <br>
                          <strong>Thanks<br>
                          Wishing you Happy Business Day !!<br>
                          Team- $partner_url <strong><br>
                        Your Business Needs- To Improve Efficienncy & Effectiveness   | To Keep Connected  |  Auto Notification & Alerts | Analytical Reports";
            $msg_acc = str_replace("#mail_data", $message, $a_temp_message);
            //echo $subject." ".$from_name." ".$from_mail;
            //echo ' - '.$msg_acc;
            //echo ' - '.$row_acc['email']."<br>";

            //mail($row_acc['email'],$subject,$msg_acc,$header);
            //curl_mail($msg_acc, $subject, $row_acc['email'], $from_mail, $from_name);
            leadofy_mail_api(
                "ODc1MTYwMjhmNzRmODQ3MTA3ZTViNTVkZTRjOGI5OTE=",
                $subject,
                $row_acc["email"],
                "1",
                $msg_acc,
                "#",
                $from_name,
                $from_mail,
                $from_name,
                $from_mail
            );
            usleep(100);
            $message_acc =
                "Dear Customer, Kindly renew your " .
                $partner_url .
                " Account to enjoy managed business with better growth & accomplish expected business results.Team-" .
                $partner_url .
                ". Thanks";

            sendsms_bzy($row_acc["mobile"], $message_acc);

            $subject = "";
            $from_name = "";
            $from_mail = "";
            $msg_acc = "";
            $row_acc["email"] = "";
            $message_acc = "";
            $userid = "";
            $pswd = "";
            $senderid = "";
            $sms_api = "";
            $row_acc["mobile"] = "";
            $partner_url = "";

            usleep(100);
        }
        $t_cr_date = date("Y-m-d");
        if ($row_expire["acc_exp"] == $t_cr_date) {
            $qry_acc =
                "select email,mobile from user where company_id=" .
                $row_expire["company_id"] .
                " and level='admin' and company_id = '527' AND user_status = 'Active'";
            ($rs_acc = mysql_query($qry_acc, $db)) or die(mysql_error($db));
            $row_acc = mysql_fetch_array($rs_acc);
            $acc_Date = $row_expire["acc_exp"];
            $acc_exp = date("d-m-Y", strtotime($acc_Date));
            if ($t_sdate == $row_expire["acc_cre"]) {
                $message = "Hey,<br>
                             Congratulations !!  You have completed your trail of 15 days successfully today, Hope now, You would be on the better position to decide the best tool for your business.
                            <br>
                            We are excited to hear from your soon.<br>
                            We are happy to share that $partner_url is having wonderful refund policy for one month for 100% Refund.<br>
                            Get actiavted your account today & enhance revenue potential of your Business.<br>
                            $partner_url drives all critical business operations effortlessly to stay at the forefront of evolving technologies.  <br>
                          <br>
                          <strong>Thanks<br>
                          Wishing you Happy Business Day !!<br>
                          Team- $partner_url <strong><br>
                        Your Business Needs- To Improve Efficienncy & Effectiveness   | To Keep Connected  |  Auto Notification & Alerts | Analytical Reports";
            } else {
                $message = "Dear Sir/Madam,<br>
                        It's hereby to update you that $partner_url account has been expired Today. <br>
                        Kindly get it renewed on time so that your business optimization process would get continued in order to accomplish expected business results.
                     <br>
                       $partner_url drives all critical business operations effortlessly to stay at the forefront of evolving technologies.  <br>
                       <br>
                       <strong>Thanks<br>
                       Wishing you Happy Business Day !!<br>
                       Team- $partner_url <strong><br>
                     Your Business Needs- To Improve Efficienncy & Effectiveness   | To Keep Connected  |  Auto Notification & Alerts | Analytical Reports";
            }
            $msg_acc = str_replace("#mail_data", $message, $a_temp_message);
            //curl_mail($msg_acc, $subject, $row_acc['email'], $from_mail, $from_name);
            leadofy_mail_api(
                "ODc1MTYwMjhmNzRmODQ3MTA3ZTViNTVkZTRjOGI5OTE=",
                $subject,
                $row_acc["email"],
                "1",
                $msg_acc,
                "#",
                $from_name,
                $from_mail,
                $from_name,
                $from_mail
            );
            usleep(100);
            $message_acc =
                "Dear Customer, Kindly renew your " .
                $partner_url .
                " Account to enjoy managed business with better growth & accomplish expected business results.Team-" .
                $partner_url .
                ". Thanks";
            sendsms_bzy($row_acc["mobile"], $message_acc);
            $subject = "";
            $from_name = "";
            $from_mail = "";
            $msg_acc = "";
            $row_acc["email"] = "";
            $message_acc = "";
            $userid = "";
            $pswd = "";
            $senderid = "";
            $sms_api = "";
            $row_acc["mobile"] = "";
            $partner_url = "";
            usleep(100);
        }
    }
}

//----------------------user status
//$evening21 = "23:00:00";
$evening21 = "18:00:00";
$evening22 = "19:30:00";
if ($time >= $evening21 && $time < $evening22) {
    //     $qrydist2="select * from user where acc_exp<=now()";
    $qrydist2 =
        "select * from user where acc_exp<=now() and level NOT IN('admin','partner','superadmin') and user_status!='Expired' and company_id = '527' and user_status!='Disabled'  ";
    ($rsdist2 = mysql_query($qrydist2)) or die(mysql_error($db));
    while ($rowdist2 = mysql_fetch_assoc($rsdist2)) {
        $qry_update =
            "update user set user_status='Expired' where sno='" .
            $rowdist2["sno"] .
            "' ";
        mysql_query($qry_update, $db) or die(mysql_error($db));
    }
}
function curl_mail($message, $subject, $e_mail, $comp_mails, $comp_name)
{
    if ($comp_name == "") {
        $comp_name = "Muds Management Private Limited";
    }
    $ch = curl_init();
    //    curl_setopt($ch, CURLOPT_URL, 'http://demo1.salesboss.in/mail_api/index.php');
    curl_setopt($ch, CURLOPT_URL, "http://borgcrm.in/api/mail.php");
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    $payload = [
        "message" => $message,
        "subject" => $subject,
        "email" => $e_mail,
        "comp_name" => $comp_name,
        "comp_mails" => $comp_mails,
    ];
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
    $response = curl_exec($ch);
    curl_close($ch);
}

//---------------------------Leave Cr---------------------------
$today = date("d");
$today_2 = date("d");
$today_1 = date("d-m");
$evening_21 = "23:30:00";
$evening_22 = "24:00:00";
if ($today_1 == "31-12" && $time >= $evening21 && $time < $evening22) {
    $qrytrans = "select * from employee where company = 'Muds Management Private Limited' ";
    ($rstrans = mysql_query($qrytrans, $db)) or die(mysql_error($db));
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        $company_name = $rowtrans["company"];
        $qrytrans1 = "select * from company_info where company_name ='$company_name'";
        ($rstrans1 = mysql_query($qrytrans1, $db)) or die(mysql_error($db));
        while ($row = mysql_fetch_array($rstrans1)) {
            $company_id = $row["company_id"];
        }
        $cl_limit = 0;
        $qrytrans_1 = "select * from public_settings where company ='$company_name'";
        ($rstrans_1 = mysql_query($qrytrans_1, $db)) or die(mysql_error($db));
        while ($row1 = mysql_fetch_array($rstrans_1)) {
            $cl_limit = $row1["cl_limit"];
        }
        $emp_id = $rowtrans["sno"];

        $cl = $pl = $sl = $lwp = $pal = $mal = 0;
        $cl_dr = $pl_dr = $sl_dr = $lwp_dr = $pal_dr = $mal_dr = 0;
        $date_c2 = $leave_months = date("Y-m-d");
        $qrytran_2 = "select * from `leave_details` where emp_id ='$emp_id' and date(leave_months)<='$date_c2'";
        $rstran_s2 = $conn->query($qrytran_2);
        while ($row2 = $rstran_s2->fetch_assoc()) {
            $cl += $row2["cl_cr"];
            $pl += $row2["pl_cr"];
            $sl += $row2["sl_cr"];
            $lwp += $row2["lwp_cr"];
            $pal += $row2["pal_cr"];
            $mal += $row2["mal_cr"];
        }
        $qrytran_1 = "select * from `leave_details` where emp_id ='$emp_id' and leave_months <='$date_c2'";
        $rstran_s1 = $conn->query($qrytran_1);
        while ($row1 = $rstran_s1->fetch_assoc()) {
            $cl_dr += $row1["cl_dr"];
            $pl_dr += $row1["pl_dr"];
            $sl_dr += $row1["sl_dr"];
            $lwp_dr += $row1["lwp_dr"];
            $pal_dr += $row1["pal_dr"];
            $mal_dr += $row1["mal_dr"];
        }
        //$leave_months ="2018-11-01";
        $cl_p = $cl - $cl_dr; //echo "=======CL";
        if ($cl_p < 0) {
            $cl_p = 0;
        }
        $pl_p = $pl - $pl_dr; //echo "====PL";
        if ($pl_p < 0) {
            $pl_p = 0;
        }
        $pl_p1 = $pl_p;
        if ($pl_p >= $cl_limit) {
            $pl_p1 = $cl_limit;
        }
        $sl_p = $sl - $sl_dr; //echo "====SL";
        if ($sl_p < 0) {
            $sl_p = 0;
        }
        $lwp_p = $lwp - $lwp_dr; //echo "====LWP";
        if ($lwp_p < 0) {
            $lwp_p = 0;
        }
        $pal_p = $pal - $pal_dr; //echo "====PAL";
        if ($pal_p < 0) {
            $pal_p = 0;
        }
        $mal_p = $mal - $mal_dr; //echo "====MAL";
        if ($mal_p < 0) {
            $mal_p = 0;
        }
        $pl_p2 = $pl_p - $pl_p1;
        //        echo "<br>KKR<br>";
        $sq_ins = "INSERT INTO `leave_details` (`sno`, `emp_id`, `cl_cr`, `cl_dr`, `pl_cr`, `pl_dr`, `sl_cr`, `sl_dr`, `lwp_cr`, `lwp_dr`, `pal_cr`, `pal_dr`, `mal_cr`, `mal_dr`,`company_id`,`leave_months`, `add_date`) VALUES (NULL, '$emp_id','-$cl_p', '', '-$pl_p2', '', '-$sl_p', '', '-$lwp_p', '', '-$pal_p', '', '-$mal_p', '', '$company_id','$leave_months',CURRENT_TIMESTAMP);";
        //    echo "<br>";
        mysql_query($sq_ins, $db) or die(mysql_error($db));
    }
}

/*$evening_23 = "01:30:00";
$evening_24 = "02:30:00";
if ($today_2 == "01" && $time >= $evening_23 && $time < $evening_24) { 
    $qrytrans = "select * from employee where company = 'Muds Management Private Limited' ";
    ($rstrans = mysql_query($qrytrans, $db)) or die(mysql_error($db));
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        $company_name = $rowtrans["company"];
        $qrytrans1 = "select * from company_info where company_name ='$company_name'";
        ($rstrans1 = mysql_query($qrytrans1, $db)) or die(mysql_error($db));
        while ($row = mysql_fetch_array($rstrans1)) {
            $company_id = $row["company_id"];
        }
        $cl_limit = 0;
        $emp_id = $rowtrans["sno"];
        $cl = $pl = $sl = $lwp = $pal = $mal = 0;
        $cl_dr = $pl_dr = $sl_dr = $lwp_dr = $pal_dr = $mal_dr = 0;
        $date_c2 = $leave_months = date("Y-m-d");
        // $date_c2 = $leave_months = '2026-03-31';
        $qrytran_2 = "select * from `leave_details` where emp_id ='$emp_id' and date(leave_months)<='$date_c2'";
        $rstran_s2 = $conn->query($qrytran_2);
        while ($row2 = $rstran_s2->fetch_assoc()) {
            $cl += $row2["cl_cr"];
            $pl += $row2["pl_cr"];
            $sl += $row2["sl_cr"];
            $lwp += $row2["lwp_cr"];
            $pal += $row2["pal_cr"];
            $mal += $row2["mal_cr"];
        }
        $qrytran_1 = "select * from `leave_details` where emp_id ='$emp_id' and leave_months <='$date_c2'";
        $rstran_s1 = $conn->query($qrytran_1);
        while ($row1 = $rstran_s1->fetch_assoc()) {
            $cl_dr += $row1["cl_dr"];
            $pl_dr += $row1["pl_dr"];
            $sl_dr += $row1["sl_dr"];
            $lwp_dr += $row1["lwp_dr"];
            $pal_dr += $row1["pal_dr"];
            $mal_dr += $row1["mal_dr"];
        }
        //$leave_months ="2018-11-01";
        $cl_p = $cl - $cl_dr; //echo "=======CL";
        if ($cl_p < 0) {
            $cl_p = 0;
        }
        $cl_p = $cl - $cl_dr; //echo "=======CL";
        $pl_p = $pl - $pl_dr; //echo "====PL";
        if ($pl_p < 0) {
            $pl_p = 0;
        }
        $pl_p1 = $pl_p;
        if ($pl_p >= $cl_limit) {
            $pl_p1 = $cl_limit;
        }
        $sl_p = $sl - $sl_dr; //echo "====SL";
        if ($sl_p > 0) {
            $sl_p = 0;
        }
        $lwp_p = $lwp - $lwp_dr; //echo "====LWP";
        if ($lwp_p > 0) {
            $lwp_p = 0;
        }
        $pal_p = $pal - $pal_dr; //echo "====PAL";
        if ($pal_p > 0) {
            $pal_p = 0;
        }
        $mal_p = $mal - $mal_dr; ////echo "====MAL";
        if ($mal_p > 0) {
            $mal_p = 0;
        }
        $pl_p2 = $pl_p - $pl_p1;
        //        echo "<br>KKR<br>";
        $sq_ins = "INSERT INTO `leave_details` (`sno`, `emp_id`, `cl_cr`, `cl_dr`, `pl_cr`, `pl_dr`, `sl_cr`, `sl_dr`, `lwp_cr`, `lwp_dr`, `pal_cr`, `pal_dr`, `mal_cr`, `mal_dr`,`company_id`,`leave_months`, `add_date`) VALUES (NULL, '$emp_id','$cl_p', '', '$pl_p2', '', '$sl_p', '', '$lwp_p', '', '$pal_p', '', '$mal_p', '', '$company_id','$leave_months',CURRENT_TIMESTAMP);";
        //    echo "<br>";
        mysql_query($sq_ins, $db) or die(mysql_error($db));
    }
}

*/
$evening_25 = "04:30:00";
$evening_26 = "05:30:00";
if ($today == "01" && $time >= $evening_25 && $time < $evening_26) {
	
	
$qry_pub = "SELECT * 
                FROM public_settings 
                WHERE company ='Muds Management Private Limited'";

    $rs_pub = mysqli_query($conn, $qry_pub);
    $rowre_pub = mysqli_fetch_assoc($rs_pub);

    
    $qry_company = "SELECT company_id 
                    FROM company_info 
                    WHERE company_name ='Muds Management Private Limited'";

    $rs_company = mysqli_query($conn, $qry_company);
    $row_company = mysqli_fetch_assoc($rs_company);

    $company_id = $row_company['company_id'];

   
    $leave_months = date("Y-m-01");
   

    
    $leave_types = array(

        "Permanent" => array(
            "cl"  => $rowre_pub['cl'],
            "pl"  => $rowre_pub['pl'],
            "sl"  => $rowre_pub['sl'],
            "lwp" => $rowre_pub['lwp'],
            "pal" => $rowre_pub['pal'],
            "mal" => $rowre_pub['mal']
        ),

        "Contract" => array(
            "cl"  => $rowre_pub['cl1'],
            "pl"  => $rowre_pub['pl1'],
            "sl"  => $rowre_pub['sl1'],
            "lwp" => $rowre_pub['lwp1'],
            "pal" => $rowre_pub['pal1'],
            "mal" => $rowre_pub['mal1']
        ),

        "Trainee" => array(
            "cl"  => $rowre_pub['cl2'],
            "pl"  => $rowre_pub['pl2'],
            "sl"  => $rowre_pub['sl2'],
            "lwp" => $rowre_pub['lwp2'],
            "pal" => $rowre_pub['pal2'],
            "mal" => $rowre_pub['mal2']
        )

    );

    
    foreach ($leave_types as $ptype => $leave_data) {

         $qrytrans = "SELECT sno 
                     FROM employee 
                     WHERE company = 'Muds Management Private Limited' 
                     AND p_type='$ptype'";

        $rstrans = mysqli_query($conn, $qrytrans);

        while ($rowtrans = mysqli_fetch_assoc($rstrans)) {

            $emp_id = $rowtrans["sno"];

            // Check Duplicate Entry
            $check_qry = "SELECT sno 
                          FROM leave_details 
                          WHERE emp_id='$emp_id' 
                          AND leave_months='$leave_months' AND leave_id IS NULL";

            $check_rs = mysqli_query($conn, $check_qry);

            if (mysqli_num_rows($check_rs) == 0) {

                $sq_ins = "INSERT INTO leave_details
                (
                    emp_id,
                    cl_cr,
                    cl_dr,
                    pl_cr,
                    pl_dr,
                    sl_cr,
                    sl_dr,
                    lwp_cr,
                    lwp_dr,
                    pal_cr,
                    pal_dr,
                    mal_cr,
                    mal_dr,
                    company_id,
                    leave_months,
                    add_date
                )
                VALUES
                (
                    '$emp_id',
                    '".$leave_data['cl']."',
                    '0',
                    '".$leave_data['pl']."',
                    '0',
                    '".$leave_data['sl']."',
                    '0',
                    '".$leave_data['lwp']."',
                    '0',
                    '".$leave_data['pal']."',
                    '0',
                    '".$leave_data['mal']."',
                    '0',
                    '$company_id',
                    '$leave_months',
                    NOW()
                )";

                mysqli_query($conn, $sq_ins) or die(mysqli_error($conn));
            }
        }
    }
	
}



//---------------------------Leave Cr---------------------------
//---------------------------Last Login Alert---------------------------
$evening_login1 = "16:00:00";
$evening_login2 = "16:30:00";
function send_login_sms($api, $username, $password, $sender, $number, $msg)
{
    $number = urlencode($number);
    $msg = urlencode($msg);
    $api = str_replace("[@username]", $username, $api);
    $api = str_replace("[@password]", $password, $api);
    $api = str_replace("[@sender]", $sender, $api);
    $api = str_replace("[@number]", $number, $api);
    $api = str_replace("[@msg]", $msg, $api);
    $url = $api;
    $aa = file_get_contents($url);
}
function get_exp($company_id, $partner_id, $e_date, $db)
{
    $qrydist21 = "select * from licence_info where company_id='$company_id' and partner_id='$partner_id' and date(acc_exp)<='$e_date'";
    ($rsdist21 = mysql_query($qrydist21)) or die(mysql_error($db));
    $mail_d = "Yes";
    while ($row_l1 = mysql_fetch_assoc($rsdist21)) {
        $mail_d = "No";
    }
    return $mail_d;
}
if ($time >= $evening_login1 && $time < $evening_login2) {
    $brand_array = "";
    $company_array = "";
    $qrytra =
        "select brand_name,partner_id from partners where company_id = '527'";
    ($rstr = mysql_query($qrytra)) or die(mysql_error($db));
    while ($rst = mysql_fetch_assoc($rstr)) {
        $rst1 = $rst["partner_id"];
        $rst2 = $rst["brand_name"];
        $brand_array[$rst1] = $rst2;
    }
    $qrytra =
        "select r_type,company_id from user where level='admin' AND user_status = 'Active' and company_id = '527'";
    ($rstr = mysql_query($qrytra)) or die(mysql_error($db));
    while ($rst = mysql_fetch_assoc($rstr)) {
        $rst1 = $rst["company_id"];
        $rst2 = $rst["r_type"];
        $company_array[$rst1] = $rst2;
    }
    $date = date("Y-m-d", strtotime("-1 days"));
    $qrydist2 = "select * from user where level not in ('superadmin','partner') and user_status='Active' and company_id = '527' and last_login_time !='0000-00-00 00:00:0' and  date(last_login_time)<='$date'";
    ($rsdist2 = mysql_query($qrydist2)) or die(mysql_error($db));
    while ($row_l = mysql_fetch_assoc($rsdist2)) {
        $mail_send = "No";
        if ($row_l["level"] == "admin") {
            $company_id = $row_l["company_id"];
            $partner_id = $row_l["r_type"];
            //$mail_send='Yes';
            $mail_send = get_exp($company_id, $partner_id, $date, $db);

            $brand_name_ = $brand_array[$partner_id];
        } elseif ($row_l["level"] == "partner") {
            $mail_send = "Yes";
            $partner_id = $row_l["userid"];
            $brand_name_ = $brand_array[$partner_id];
        } else {
            $mail_send = "Yes";
            $company_id = $row_l["company_id"];
            $partner_id = $company_array[$company_id];
            $brand_name_ = $brand_array[$partner_id];
        }
        //    echo "Mail Type :".$mail_send;
        if ($mail_send = "Yes") {
            if (!$brand_name_) {
                $brand_name_ = "BORG SUITE";
            }

            $mobile = $row_l["mobile"];
            $emp_email = $row_l["email"];
            $l_company1 = $row_l["company"];
            $l_name = $row_l["name"];
            $l_data = date("Y-m-d", strtotime($row_l["last_login_time"]));
            if ($l_data == $date) {
                $d_cnt = "Today";
            } else {
                $now = time();
                $your_date = strtotime($l_data);
                $datediff = $now - $your_date;
                $day_cnt = round($datediff / (60 * 60 * 24));
                $day_cnt = $day_cnt - 1;
                $d_cnt = "From last " . $day_cnt . " Days";
            }
            $abc_style_td = "style='border-top: 1px solid #ddd;'";
            $subject = "$l_name - $brand_name_ Login Notice";

            $message =
                '<br><p class="MsoNormal"><span style="font-size:12.0pt;line-height:115%;font-family:
         &quot;Arial&quot;,&quot;sans-serif&quot;">Dear Patron,<o:p></o:p></span></p><p class="MsoNormal"><span style="font-size:12.0pt;line-height:115%;font-family:
         &quot;Arial&quot;,&quot;sans-serif&quot;"><o:p>&nbsp;</o:p></span></p><p class="MsoNormal"><b><span style="font-size:12.0pt;line-height:115%;
         font-family:&quot;Arial&quot;,&quot;sans-serif&quot;">We Noticed That You have not logged in your
         account ' .
                $d_cnt .
                '.<o:p></o:p></span></b></p><p class="MsoNormal"><span style="font-size:12.0pt;line-height:115%;font-family:
         &quot;Arial&quot;,&quot;sans-serif&quot;">We appreciate your queries if any. Do reach out to us. We
         are here to help you.<o:p></o:p></span></p><p class="MsoNormal"><span style="font-size:12.0pt;line-height:115%;font-family:
         &quot;Arial&quot;,&quot;sans-serif&quot;"><o:p>&nbsp;</o:p></span></p><p class="MsoNormal"><span style="font-size:12.0pt;line-height:115%;font-family:
         &quot;Arial&quot;,&quot;sans-serif&quot;">Warm Regards<o:p></o:p></span></p><p>
         </p><p class="MsoNormal"><span style="font-size:12.0pt;line-height:115%;font-family:
         &quot;Arial&quot;,&quot;sans-serif&quot;">Team – Product Management<o:p></o:p></span></p><br>';
            if ($brand_name_ == "BORG SUITE") {
                $message = str_replace("#mail_data", $message, $a_temp_message);
            } else {
                $message = str_replace(
                    "#mail_data",
                    $message,
                    $a_temp_message1
                );
                $message = str_replace("#Company_name", $brand_name_, $message);
            }
            $from_email = "admin@borgerp.com";
            $l_company1 = $brand_name_;
            //       echo $subject;
            if ($emp_email) {
                //            echo $message;
                //curl_mail($message, $subject, $emp_email, $from_email, $l_company1);
                leadofy_mail_api(
                    "ODc1MTYwMjhmNzRmODQ3MTA3ZTViNTVkZTRjOGI5OTE=",
                    $subject,
                    $emp_email,
                    "1",
                    $message,
                    "#",
                    $l_company1,
                    $from_email,
                    $l_company1,
                    $from_email
                );
                //usleep(100);
            }
            $qry_partner =
                "SELECT * from partners where partner_id='" . $partner_id . "'";
            $rs_partner = mysql_query($qry_partner, $db);
            $row_partner = mysql_fetch_array($rs_partner);
            $username = $row_partner["sms_userid"];
            $password = $row_partner["sms_password"];
            $sender = $row_partner["sms_senderid"];
            $api = $row_partner["sms_api"];
            $message1 = "Dear Patron, We Noticed That You have not logged in your account  $d_cnt. We appreciate your queries if any. Do reach out to us. We are here to help you. Team – $brand_name_";
            //                    echo $mobile;
            if ($mobile) {
                //                        echo $message1;
                send_login_sms(
                    $api,
                    $username,
                    $password,
                    $sender,
                    $mobile,
                    $message1
                );
            }
            usleep(100);
            $api = $username = $password = $sender = $mobile = $message1 = $message = $subject = $emp_email =
                "";
        }
    }
}


$night_scheduling11 = '22:30:00';
$night_scheduling22 = '23:30:00';
if (
    strtotime($time) >= strtotime($night_scheduling11) &&
    strtotime($time) < strtotime($night_scheduling22)
) {
    /***********************************
     *lead alert email starts
     ***********************************/
    /* chnage start */

    $qry_lead_details =
        "select * from user_lead where receive_email = 'Yes' and receive_email_alert='Activate' and company = 'Muds Management Private Limited' "; 
    ($rs_lead_details = mysql_query($qry_lead_details, $db)) or
        die(mysql_error($db));
    while ($row_lead_details = mysql_fetch_array($rs_lead_details)) {
        $company1 = $row_lead_details["company"];

        $to_email = $row_lead_details["email_id_receive"];
        // $company_qs = "select company_id from company_info where company_name ='" . $company1 . "'";
        // $company_result = mysql_query($company_qs, $db) or die(mysql_error($db));
        // $company_row = mysql_fetch_assoc($company_result);

        $qry_from_email =
            "select ivr_email from user where company = '" .
            $company1 .
            "' and level='admin' AND user_status = 'Active'";
        ($rs_from_email = mysql_query($qry_from_email, $db)) or
            die(mysql_error($db));
        $row_from_email = mysql_fetch_array($rs_from_email);
        $from_email = $row_from_email["ivr_email"];

        $today = date("Y-m-d");
        $date = date("Y-m-d");
        $yesterday = date("Y-m-d", strtotime("-1 day"));

        $current_month = date("m");
        $current_year = date("Y");
        if ($current_month >= 1 && $current_month <= 3) {
            $start_date_quarter = date(
                "Y-m-d",
                strtotime("1-January-" . $current_year)
            );
            $end_date_quarter = date(
                "Y-m-d",
                strtotime("1-April-" . $current_year)
            );
        } elseif ($current_month >= 4 && $current_month <= 6) {
            $start_date_quarter = date(
                "Y-m-d",
                strtotime("1-April-" . $current_year)
            );
            $end_date_quarter = date(
                "Y-m-d",
                strtotime("1-July-" . $current_year)
            );
        } elseif ($current_month >= 7 && $current_month <= 9) {
            $start_date_quarter = date(
                "Y-m-d",
                strtotime("1-July-" . $current_year)
            );
            $end_date_quarter = date(
                "Y-m-d",
                strtotime("1-October-" . $current_year)
            );
        } elseif ($current_month >= 10 && $current_month <= 12) {
            $start_date_quarter = date(
                "Y-m-d",
                strtotime("1-October-" . $current_year)
            );
            $end_date_quarter = date(
                "Y-m-d",
                strtotime("1-January-" . ($current_year + 1))
            );
        }
        $start_date_month = date("Y-m-01");
        $end_date_month = date("Y-m-t");

        // status wise
        $q_status_wise_t =
            "select status,COUNT(*) as counter from lead_info where date='" .
            $today .
            "' and company='" .
            $company1 .
            "' GROUP BY status";
        $r_status_wise_t = mysql_query($q_status_wise_t);

        $q_status_wise_y =
            "select status,COUNT(*) as counter from lead_info where date='" .
            $yesterday .
            "' and company='" .
            $company1 .
            "' GROUP BY status";
        $r_status_wise_y = mysql_query($q_status_wise_y);

        $q_status_wise_w =
            "select status,COUNT(*) as counter from lead_info where date between '" .
            $start_date_month .
            "' and '" .
            $end_date_month .
            "' and company='" .
            $company1 .
            "' GROUP BY status";
        $r_status_wise_w = mysql_query($q_status_wise_w);

        $q_status_wise_q =
            "select status,COUNT(*) as counter from lead_info where date between '" .
            $start_date_quarter .
            "' and '" .
            $end_date_quarter .
            "' and company='" .
            $company1 .
            "' GROUP BY status";
        $r_status_wise_q = mysql_query($q_status_wise_q);

        $array_status_wise = [];
        while ($w_status_wise_t = mysql_fetch_array($r_status_wise_t)) {
            $array_status_wise[$w_status_wise_t["status"]]["t"] =
                $w_status_wise_t["counter"];
        }
        while ($w_status_wise_y = mysql_fetch_array($r_status_wise_y)) {
            $array_status_wise[$w_status_wise_y["status"]]["y"] =
                $w_status_wise_y["counter"];
        }
        while ($w_status_wise_w = mysql_fetch_array($r_status_wise_w)) {
            $array_status_wise[$w_status_wise_w["status"]]["w"] =
                $w_status_wise_w["counter"];
        }
        while ($w_status_wise_q = mysql_fetch_array($r_status_wise_q)) {
            $array_status_wise[$w_status_wise_q["status"]]["q"] =
                $w_status_wise_q["counter"];
        }

        // end status wise
        // product wise
        $q_product_wise_t =
            "select product,COUNT(*) as counter from lead_info where date='" .
            $today .
            "' and company='" .
            $company1 .
            "' GROUP BY product";
        $r_product_wise_t = mysql_query($q_product_wise_t);

        $q_product_wise_y =
            "select product,COUNT(*) as counter from lead_info where date='" .
            $yesterday .
            "' and company='" .
            $company1 .
            "' GROUP BY product";
        $r_product_wise_y = mysql_query($q_product_wise_y);

        $q_product_wise_w =
            "select product,COUNT(*) as counter from lead_info where date between '" .
            $start_date_month .
            "' and '" .
            $end_date_month .
            "' and company='" .
            $company1 .
            "' GROUP BY product";
        $r_product_wise_w = mysql_query($q_product_wise_w);

        $q_product_wise_q =
            "select product,COUNT(*) as counter from lead_info where date between '" .
            $start_date_quarter .
            "' and '" .
            $end_date_quarter .
            "' and company='" .
            $company1 .
            "' GROUP BY product";

        $r_product_wise_q = mysql_query($q_product_wise_q);
        $q_product_wise_c_t =
            "select product,COUNT(*) as counter from lead_info where status='Converted' and date='" .
            $today .
            "' and company='" .
            $company1 .
            "' GROUP BY product";
        $r_product_wise_c_t = mysql_query($q_product_wise_c_t);

        $q_product_wise_c_y =
            "select product,COUNT(*) as counter from lead_info where status='Converted' and date='" .
            $yesterday .
            "' and company='" .
            $company1 .
            "' GROUP BY product";
        $r_product_wise_c_y = mysql_query($q_product_wise_c_y);

        $q_product_wise_c_w =
            "select product,COUNT(*) as counter from lead_info where status='Converted' and date between '" .
            $start_date_month .
            "' and '" .
            $end_date_month .
            "' and company='" .
            $company1 .
            "' GROUP BY product";
        $r_product_wise_c_w = mysql_query($q_product_wise_c_w);

        $q_product_wise_c_q =
            "select product,COUNT(*) as counter from lead_info where status='Converted' and date between '" .
            $start_date_quarter .
            "' and '" .
            $end_date_quarter .
            "' and company='" .
            $company1 .
            "' GROUP BY product";
        $r_product_wise_c_q = mysql_query($q_product_wise_c_q);

        $array_product_wise_c_t = [];
        while ($w_product_wise_c_t = mysql_fetch_array($r_product_wise_c_t)) {
            $array_product_wise_c_t[$w_product_wise_c_t["product"]] =
                $w_product_wise_c_t["counter"];
        }
        $array_product_wise_c_y = [];
        while ($w_product_wise_c_y = mysql_fetch_array($r_product_wise_c_y)) {
            $array_product_wise_c_y[$w_product_wise_c_y["product"]] =
                $w_product_wise_c_y["counter"];
        }
        $array_product_wise_c_w = [];
        while ($w_product_wise_c_w = mysql_fetch_array($r_product_wise_c_w)) {
            $array_product_wise_c_w[$w_product_wise_c_w["product"]] =
                $w_product_wise_c_w["counter"];
        }
        $array_product_wise_c_q = [];
        while ($w_product_wise_c_q = mysql_fetch_array($r_product_wise_c_q)) {
            $array_product_wise_c_q[$w_product_wise_c_q["product"]] =
                $w_product_wise_c_q["counter"];
        }
        echo "<pre>";
        // print_r($array_product_wise_c_q);
        echo "</pre>";

        $array_product_wise = [];
        while ($w_product_wise_t = mysql_fetch_array($r_product_wise_t)) {
            $convert = 0;
            if (
                array_key_exists(
                    $w_product_wise_t["product"],
                    $array_product_wise_c_t
                )
            ) {
                $convert =
                    $array_product_wise_c_t[$w_product_wise_t["product"]];
            }
            $array_product_wise[$w_product_wise_t["product"]]["t"] =
                $convert . "/" . $w_product_wise_t["counter"];
        }

        while ($w_product_wise_y = mysql_fetch_array($r_product_wise_y)) {
            $convert = 0;
            if (
                array_key_exists(
                    $w_product_wise_y["product"],
                    $array_product_wise_c_y
                )
            ) {
                $convert =
                    $array_product_wise_c_y[$w_product_wise_y["product"]];
            }
            $array_product_wise[$w_product_wise_y["product"]]["y"] =
                $convert . "/" . $w_product_wise_y["counter"];
        }
        while ($w_product_wise_w = mysql_fetch_array($r_product_wise_w)) {
            $convert = 0;
            if (
                array_key_exists(
                    $w_product_wise_w["product"],
                    $array_product_wise_c_w
                )
            ) {
                $convert =
                    $array_product_wise_c_w[$w_product_wise_w["product"]];
            }
            $array_product_wise[$w_product_wise_w["product"]]["w"] =
                $convert . "/" . $w_product_wise_w["counter"];
        }
        while ($w_product_wise_q = mysql_fetch_array($r_product_wise_q)) {
            $convert = 0;
            if (
                array_key_exists(
                    $w_product_wise_q["product"],
                    $array_product_wise_c_q
                )
            ) {
                $convert =
                    $array_product_wise_c_q[$w_product_wise_q["product"]];
            }
            $array_product_wise[$w_product_wise_q["product"]]["q"] =
                $convert . "/" . $w_product_wise_q["counter"];
        }

        // end product wise
        // source wise
        $q_source_wise_t =
            "select source,COUNT(*) as counter from lead_info where date='" .
            $today .
            "' and company='" .
            $company1 .
            "' GROUP BY source";
        $r_source_wise_t = mysql_query($q_source_wise_t);

        $q_source_wise_y =
            "select source,COUNT(*) as counter from lead_info where date='" .
            $yesterday .
            "' and company='" .
            $company1 .
            "' GROUP BY source";
        $r_source_wise_y = mysql_query($q_source_wise_y);

        $q_source_wise_w =
            "select source,COUNT(*) as counter from lead_info where date between '" .
            $start_date_month .
            "' and '" .
            $end_date_month .
            "' and company='" .
            $company1 .
            "' GROUP BY source";
        $r_source_wise_w = mysql_query($q_source_wise_w);

        $q_source_wise_q =
            "select source,COUNT(*) as counter from lead_info where date between '" .
            $start_date_quarter .
            "' and '" .
            $end_date_quarter .
            "' and company='" .
            $company1 .
            "' GROUP BY source";

        $r_source_wise_q = mysql_query($q_source_wise_q);
        $q_source_wise_c_t =
            "select source,COUNT(*) as counter from lead_info where status='Converted' and date='" .
            $today .
            "' and company='" .
            $company1 .
            "' GROUP BY source";
        $r_source_wise_c_t = mysql_query($q_source_wise_c_t);

        $q_source_wise_c_y =
            "select source,COUNT(*) as counter from lead_info where status='Converted' and date='" .
            $yesterday .
            "' and company='" .
            $company1 .
            "' GROUP BY source";
        $r_source_wise_c_y = mysql_query($q_source_wise_c_y);

        $q_source_wise_c_w =
            "select source,COUNT(*) as counter from lead_info where status='Converted' and date between '" .
            $start_date_month .
            "' and '" .
            $end_date_month .
            "' and company='" .
            $company1 .
            "' GROUP BY source";
        $r_source_wise_c_w = mysql_query($q_source_wise_c_w);

        $q_source_wise_c_q =
            "select source,COUNT(*) as counter from lead_info where status='Converted' and date between '" .
            $start_date_quarter .
            "' and '" .
            $end_date_quarter .
            "' and company='" .
            $company1 .
            "' GROUP BY source";
        $r_source_wise_c_q = mysql_query($q_source_wise_c_q);

        $array_source_wise_c_t = [];
        while ($w_source_wise_c_t = mysql_fetch_array($r_source_wise_c_t)) {
            $array_source_wise_c_t[$w_source_wise_c_t["source"]] =
                $w_source_wise_c_t["counter"];
        }
        $array_source_wise_c_y = [];
        while ($w_source_wise_c_y = mysql_fetch_array($r_source_wise_c_y)) {
            $array_source_wise_c_y[$w_source_wise_c_y["source"]] =
                $w_source_wise_c_y["counter"];
        }
        $array_source_wise_c_w = [];
        while ($w_source_wise_c_w = mysql_fetch_array($r_source_wise_c_w)) {
            $array_source_wise_c_w[$w_source_wise_c_w["source"]] =
                $w_source_wise_c_w["counter"];
        }
        $array_source_wise_c_q = [];
        while ($w_source_wise_c_q = mysql_fetch_array($r_source_wise_c_q)) {
            $array_source_wise_c_q[$w_source_wise_c_q["source"]] =
                $w_source_wise_c_q["counter"];
        }

        $array_source_wise = [];
        while ($w_source_wise_t = mysql_fetch_array($r_source_wise_t)) {
            $convert = 0;
            if (
                array_key_exists(
                    $w_source_wise_t["source"],
                    $array_source_wise_c_t
                )
            ) {
                $convert = $array_source_wise_c_t[$w_source_wise_t["source"]];
            }
            $array_source_wise[$w_source_wise_t["source"]]["t"] =
                $convert . "/" . $w_source_wise_t["counter"];
        }

        while ($w_source_wise_y = mysql_fetch_array($r_source_wise_y)) {
            $convert = 0;
            if (
                array_key_exists(
                    $w_source_wise_y["source"],
                    $array_source_wise_c_y
                )
            ) {
                $convert = $array_source_wise_c_y[$w_source_wise_y["source"]];
            }
            $array_source_wise[$w_source_wise_y["source"]]["y"] =
                $convert . "/" . $w_source_wise_y["counter"];
        }
        while ($w_source_wise_w = mysql_fetch_array($r_source_wise_w)) {
            $convert = 0;
            if (
                array_key_exists(
                    $w_source_wise_w["source"],
                    $array_source_wise_c_w
                )
            ) {
                $convert = $array_source_wise_c_w[$w_source_wise_w["source"]];
            }
            $array_source_wise[$w_source_wise_w["source"]]["w"] =
                $convert . "/" . $w_source_wise_w["counter"];
        }
        while ($w_source_wise_q = mysql_fetch_array($r_source_wise_q)) {
            $convert = 0;
            if (
                array_key_exists(
                    $w_source_wise_q["source"],
                    $array_source_wise_c_q
                )
            ) {
                $convert = $array_source_wise_c_q[$w_source_wise_q["source"]];
            }
            $array_source_wise[$w_source_wise_q["source"]]["q"] =
                $convert . "/" . $w_source_wise_q["counter"];
        }

        // end source wise
        // seles person wise
        $q_sales_person_wise_t =
            "select assign_to,COUNT(*) as counter from lead_info where date='" .
            $today .
            "' and company='" .
            $company1 .
            "' GROUP BY assign_to";
        $r_sales_person_wise_t = mysql_query($q_sales_person_wise_t);

        $q_sales_person_wise_y =
            "select assign_to,COUNT(*) as counter from lead_info where date='" .
            $yesterday .
            "' and company='" .
            $company1 .
            "' GROUP BY assign_to";
        $r_sales_person_wise_y = mysql_query($q_sales_person_wise_y);

        $q_sales_person_wise_w =
            "select assign_to,COUNT(*) as counter from lead_info where date between '" .
            $start_date_month .
            "' and '" .
            $end_date_month .
            "' and company='" .
            $company1 .
            "' GROUP BY assign_to";
        $r_sales_person_wise_w = mysql_query($q_sales_person_wise_w);

        $q_sales_person_wise_q =
            "select assign_to,COUNT(*) as counter from lead_info where date between '" .
            $start_date_quarter .
            "' and '" .
            $end_date_quarter .
            "' and company='" .
            $company1 .
            "' GROUP BY assign_to";

        $r_sales_person_wise_q = mysql_query($q_sales_person_wise_q);
        $q_sales_person_wise_c_t =
            "select assign_to,COUNT(*) as counter from lead_info where status='Converted' and date='" .
            $today .
            "' and company='" .
            $company1 .
            "' GROUP BY assign_to";
        $r_sales_person_wise_c_t = mysql_query($q_sales_person_wise_c_t);

        $q_sales_person_wise_c_y =
            "select assign_to,COUNT(*) as counter from lead_info where status='Converted' and date='" .
            $yesterday .
            "' and company='" .
            $company1 .
            "' GROUP BY assign_to";
        $r_sales_person_wise_c_y = mysql_query($q_sales_person_wise_c_y);

        $q_sales_person_wise_c_w =
            "select assign_to,COUNT(*) as counter from lead_info where status='Converted' and date between '" .
            $start_date_month .
            "' and '" .
            $end_date_month .
            "' and company='" .
            $company1 .
            "' GROUP BY assign_to";
        $r_sales_person_wise_c_w = mysql_query($q_sales_person_wise_c_w);

        $q_sales_person_wise_c_q =
            "select assign_to,COUNT(*) as counter from lead_info where status='Converted' and date between '" .
            $start_date_quarter .
            "' and '" .
            $end_date_quarter .
            "' and company='" .
            $company1 .
            "' GROUP BY assign_to";
        $r_sales_person_wise_c_q = mysql_query($q_sales_person_wise_c_q);

        $array_sales_person_wise_c_t = [];
        while (
            $w_sales_person_wise_c_t = mysql_fetch_array(
                $r_sales_person_wise_c_t
            )
        ) {
            $array_sales_person_wise_c_t[
                $w_sales_person_wise_c_t["assign_to"]
            ] = $w_sales_person_wise_c_t["counter"];
        }
        $array_sales_person_wise_c_y = [];
        while (
            $w_sales_person_wise_c_y = mysql_fetch_array(
                $r_sales_person_wise_c_y
            )
        ) {
            $array_sales_person_wise_c_y[
                $w_sales_person_wise_c_y["assign_to"]
            ] = $w_sales_person_wise_c_y["counter"];
        }
        $array_sales_person_wise_c_w = [];
        while (
            $w_sales_person_wise_c_w = mysql_fetch_array(
                $r_sales_person_wise_c_w
            )
        ) {
            $array_sales_person_wise_c_w[
                $w_sales_person_wise_c_w["assign_to"]
            ] = $w_sales_person_wise_c_w["counter"];
        }
        $array_sales_person_wise_c_q = [];
        while (
            $w_sales_person_wise_c_q = mysql_fetch_array(
                $r_sales_person_wise_c_q
            )
        ) {
            $array_sales_person_wise_c_q[
                $w_sales_person_wise_c_q["assign_to"]
            ] = $w_sales_person_wise_c_q["counter"];
        }

        $array_sales_person_wise = [];
        while (
            $w_sales_person_wise_t = mysql_fetch_array($r_sales_person_wise_t)
        ) {
            $convert = 0;
            if (
                array_key_exists(
                    $w_sales_person_wise_t["assign_to"],
                    $array_sales_person_wise_c_t
                )
            ) {
                $convert =
                    $array_sales_person_wise_c_t[
                        $w_sales_person_wise_t["assign_to"]
                    ];
            }
            $array_sales_person_wise[$w_sales_person_wise_t["assign_to"]]["t"] =
                $convert . "/" . $w_sales_person_wise_t["counter"];
        }

        while (
            $w_sales_person_wise_y = mysql_fetch_array($r_sales_person_wise_y)
        ) {
            $convert = 0;
            if (
                array_key_exists(
                    $w_sales_person_wise_y["assign_to"],
                    $array_sales_person_wise_c_y
                )
            ) {
                $convert =
                    $array_sales_person_wise_c_y[
                        $w_sales_person_wise_y["assign_to"]
                    ];
            }
            $array_sales_person_wise[$w_sales_person_wise_y["assign_to"]]["y"] =
                $convert . "/" . $w_sales_person_wise_y["counter"];
        }
        while (
            $w_sales_person_wise_w = mysql_fetch_array($r_sales_person_wise_w)
        ) {
            $convert = 0;
            if (
                array_key_exists(
                    $w_sales_person_wise_w["assign_to"],
                    $array_sales_person_wise_c_w
                )
            ) {
                $convert =
                    $array_sales_person_wise_c_w[
                        $w_sales_person_wise_w["assign_to"]
                    ];
            }
            $array_sales_person_wise[$w_sales_person_wise_w["assign_to"]]["w"] =
                $convert . "/" . $w_sales_person_wise_w["counter"];
        }
        while (
            $w_sales_person_wise_q = mysql_fetch_array($r_sales_person_wise_q)
        ) {
            $convert = 0;
            if (
                array_key_exists(
                    $w_sales_person_wise_q["assign_to"],
                    $array_sales_person_wise_c_q
                )
            ) {
                $convert =
                    $array_sales_person_wise_c_q[
                        $w_sales_person_wise_q["assign_to"]
                    ];
            }
            $array_sales_person_wise[$w_sales_person_wise_q["assign_to"]]["q"] =
                $convert . "/" . $w_sales_person_wise_q["counter"];
        }

        // end seles person wise

        $abc_style_td_new =
            "align='center' style='border-top: 1px solid #ddd;'";
        $caption_style =
            " style='text-align: left;color: white;margin-top: 2em;background: #3598DC;padding-top: 5px;padding-bottom: 5px;padding-left: 2px;margin-bottom: 0.5em;font-weight: 800;font-size: 17px;'";
        $abc_style_td = " style='border-top: 1px solid #ddd;'";
        $data_html = "";
        if (!empty($array_status_wise)) {
            $data_html .= '<br><table class="tr" width="100%">';
            $data_html .=
                "<caption " . $caption_style . ">Status Wise</caption>";
            $data_html .=
                '<tr><th align="left">Status</th><th>Today</th><th>Yesterday</th><th>Monthly</th><th>Quarterly</th></tr>';
            foreach ($array_status_wise as $key => $val) {
                $dtt = isset($val["t"]) ? $val["t"] : "0";
                $dty = isset($val["y"]) ? $val["y"] : "0";
                $dtw = isset($val["w"]) ? $val["w"] : "0";
                $dtq = isset($val["q"]) ? $val["q"] : "0";
                $data_html .=
                    "<tr><td " .
                    $abc_style_td .
                    ">" .
                    $key .
                    "</td><td " .
                    $abc_style_td_new .
                    ">" .
                    $dtt .
                    "</td><td " .
                    $abc_style_td_new .
                    ">" .
                    $dty .
                    "</td><td " .
                    $abc_style_td_new .
                    ">" .
                    $dtw .
                    "</td><td " .
                    $abc_style_td_new .
                    ">" .
                    $dtq .
                    "</td></tr>";
            }
            $data_html .= "</table>";
        }
        if (!empty($array_product_wise)) {
            $data_html .= '<br><table class="tr" width="100%">';
            $data_html .=
                "<caption " .
                $caption_style .
                ">Product/Service Wise (Converted/Total)</caption>";
            $data_html .=
                '<tr><th align="left">Product/Service</th><th>Today</th><th>Yesterday</th><th>Monthly</th><th>Quarterly</th></tr>';
            foreach ($array_product_wise as $key => $val) {
                $dtt = isset($val["t"]) ? $val["t"] : "0";
                $dty = isset($val["y"]) ? $val["y"] : "0";
                $dtw = isset($val["w"]) ? $val["w"] : "0";
                $dtq = isset($val["q"]) ? $val["q"] : "0";
                $data_html .=
                    "<tr><td " .
                    $abc_style_td .
                    ">" .
                    $key .
                    "</td><td " .
                    $abc_style_td_new .
                    ">" .
                    $dtt .
                    "</td><td " .
                    $abc_style_td_new .
                    ">" .
                    $dty .
                    "</td><td " .
                    $abc_style_td_new .
                    ">" .
                    $dtw .
                    "</td><td " .
                    $abc_style_td_new .
                    ">" .
                    $dtq .
                    "</td></tr>";
            }
            $data_html .= "</table>";
        }
        if (!empty($array_source_wise)) {
            $data_html .= '<br><table class="tr" width="100%">';
            $data_html .=
                "<caption " .
                $caption_style .
                ">Source Wise (Converted/Total)</caption>";
            $data_html .=
                '<tr><th align="left">Source</th><th>Today</th><th>Yesterday</th><th>Monthly</th><th>Quarterly</th></tr>';
            foreach ($array_source_wise as $key => $val) {
                $dtt = isset($val["t"]) ? $val["t"] : "0";
                $dty = isset($val["y"]) ? $val["y"] : "0";
                $dtw = isset($val["w"]) ? $val["w"] : "0";
                $dtq = isset($val["q"]) ? $val["q"] : "0";
                $data_html .=
                    "<tr><td " .
                    $abc_style_td .
                    ">" .
                    $key .
                    "</td><td " .
                    $abc_style_td_new .
                    ">" .
                    $dtt .
                    "</td><td " .
                    $abc_style_td_new .
                    ">" .
                    $dty .
                    "</td><td " .
                    $abc_style_td_new .
                    ">" .
                    $dtw .
                    "</td><td " .
                    $abc_style_td_new .
                    ">" .
                    $dtq .
                    "</td></tr>";
            }
            $data_html .= "</table>";
        }
        if (!empty($array_sales_person_wise)) {
            $data_html .= '<br><table class="tr" width="100%">';
            $data_html .=
                "<caption " .
                $caption_style .
                ">Sales Person Wise (Converted/Total)</caption>";
            $data_html .=
                '<tr><th align="left">Sales Person</th><th>Today</th><th>Yesterday</th><th>Monthly</th><th>Quarterly</th></tr>';
            foreach ($array_sales_person_wise as $key => $val) {
                $dtt = isset($val["t"]) ? $val["t"] : "0";
                $dty = isset($val["y"]) ? $val["y"] : "0";
                $dtw = isset($val["w"]) ? $val["w"] : "0";
                $dtq = isset($val["q"]) ? $val["q"] : "0";
                $data_html .=
                    "<tr><td " .
                    $abc_style_td .
                    ">" .
                    $key .
                    "</td><td " .
                    $abc_style_td_new .
                    ">" .
                    $dtt .
                    "</td><td " .
                    $abc_style_td_new .
                    ">" .
                    $dty .
                    "</td><td " .
                    $abc_style_td_new .
                    ">" .
                    $dtw .
                    "</td><td " .
                    $abc_style_td_new .
                    ">" .
                    $dtq .
                    "</td></tr>";
            }
            $data_html .= "</table>";
        }

        $abc_style_td = "style='border-top: 1px solid #ddd;'";
        $subject = "Daily Lead Summary - $company1";
        $message =
            "Marketing & Sales Module Update of " .
            $company1 .
            " on Dated:" .
            $date .
            "<br/><br/>";
        $message .=
            "<b>Leads Status of leads reported on date :" .
            $date .
            "<br/><br></b>";
        $message .= $data_html;
        $message .= "<b><br>Happy Business Day<br><br>
                 Regards<br>
                 Team - $company1 </b>";
        $message = str_replace("#mail_data", $message, $a_temp_message);

        // echo $message;
        $headers = "From:" . $company1 . " <" . $from_email . ">";
        //mail($to_email,$subject,$message, $headers);
        //curl_mail($message, $subject, $to_email, $from_email, $company1);
        // leadofy_mail_api('NzYwYzBkOGE0YzRlMmQxNWFmZWVhNDQ2YTU2MzNhOGQ=', $subject, $to_email, '1', $message, '#', $company1, $from_email, $company1, $from_email);
        leadofy_mail_api(
            "ODc1MTYwMjhmNzRmODQ3MTA3ZTViNTVkZTRjOGI5OTE=",
            $subject,
            $to_email,
            "1",
            $message,
            "#",
            $company1,
            $from_email,
            $company1,
            $from_email
        );
        usleep(100);
        //echo $to_email;
        //echo ' - '.$subject;
        //echo ' - '.$message;
        //echo ' - '.$company1;
        //echo ' - '.$from_email.'<br>';

        $to_email = "";
        $subject = "";
        $message = "";
        $company1 = "";
        $from_email = "";
        $headers = "";
    }

    // changed end
    /***********************************
     *lead alert email ends
     ***********************************/
}
