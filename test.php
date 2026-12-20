<?php
set_time_limit(300);
require_once('config.php');

$today = date('Y-m-d');
$time = date('H:i:s');
$stime = "12:20:00";
$stime1 = "12:40:00";





$comp_mails = "info@goodpickborg.com";
echo $date = date("Y-m-d", strtotime("-1 days"));
//echo $date;
//if ($time >= $stime && $time < $stime1) {
    $qrytrans = "select * from user where level = 'admin' and email_alert='Yes' AND user_status = 'Active'";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        $email = $rowtrans['email'];
        $company = $rowtrans['company'];
        $partner_id = $rowtrans['r_type'];

        /***************
         *BEGIN Selecting Business Partner Email And URL
         ****************/

        $qry_partner = "SELECT * from partners where partner_id='" . mysql_real_escape_string($partner_id) . "'";
        $rs_partner = mysql_query($qry_partner, $db);
        $row_partner = mysql_fetch_array($rs_partner);
        $partner_email = $row_partner['alert_email'];
        //$partner_url=$row_partner['url'];
        $partner_url = $row_partner['brand_name'];
        //$partner_url="BORG SUITE";

        /***************
         *END Selecting Business Partner Email And URL
         ****************/

        $qrytransv = "select sum(total) as sales_sum from sales where company='" . $company . "' and p_date='" . $date . "'";
        $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
        $rowre = mysql_fetch_assoc($rstransv);
        $sales = $rowre['sales_sum'];

        $qrytransp = "select sum(total) as purchase_sum from purchase where company='" . $company . "' and p_date='" . $date . "'";
        $rstransp = mysql_query($qrytransp, $db) or die(mysql_error($db));
        $rowrp = mysql_fetch_assoc($rstransp);
        $purchase = $rowrp['purchase_sum'];


        $qrytranse = "select sum(payment) as expense_sum from emp_expenses where company='" . $company . "' and date='" . $date . "'";
        $rstranse = mysql_query($qrytranse, $db) or die(mysql_error($db));
        $rowree = mysql_fetch_assoc($rstranse);
        $expenses = $rowree['expense_sum'];

        $qrytranss = "select sum(payment) as salary_sum from salary where company='" . $company . "' and date='" . $date . "'";
        $rstranss = mysql_query($qrytranss, $db) or die(mysql_error($db));
        $rowres = mysql_fetch_assoc($rstranss);
        $salary = $rowres['salary_sum'];

        $qrytransv1 = "select sum(total) as sales_sum,sum(paid) as sales_paid from sales where company='" . $company1 . "' and p_date='" . $date . "'";
        $rstransv1 = mysql_query($qrytransv1, $db) or die(mysql_error($db));
        $rowre1 = mysql_fetch_assoc($rstransv1);
        $sales1 = $rowre1['sales_sum'];
        $sales2 = $rowre1['sales_paid'];


        $qrytransp1 = "select sum(total) as purchase_sum,sum(paid) as purchase_paid from purchase where company='" . $company1 . "' and p_date='" . $date . "'";
        $rstransp1 = mysql_query($qrytransp1, $db) or die(mysql_error($db));
        $rowrp1 = mysql_fetch_assoc($rstransp1);
        $purchase1 = $rowrp1['purchase_sum'];
        $purchase2 = $rowrp1['purchase_paid'];

        $totaldebt = $purchase2 + $expenses2 + $salary2;

        //$message1 .= "Payment Credited: Rs".number_format($sales2,2).", "; 
        //$message1 .= "Payment Debited: Rs".number_format($totaldebt,2).", "; 

        $abc_style_td = "style='border-top: 1px solid #ddd;'";
        $subject = $partner_url . " Daily Account Statement - $company";
        $message = $partner_url . " Accounts Details for " . $company . " on Dated:" . $date . "<br/><br/>";
        $message .= '<table class="tr" width="100%">'
            . '<tr><td ' . $abc_style_td . '>Sales/Service Billing </td><td ' . $abc_style_td . '>Rs.' . number_format($sales, 2) . '</td></tr>'
            . '<tr><td ' . $abc_style_td . '>Purchase Billing </td><td ' . $abc_style_td . '>Rs.' . number_format($purchase, 2) . '</td></tr>'
            . '<tr><td ' . $abc_style_td . '>General Expenses </td><td ' . $abc_style_td . '>Rs.' . number_format($expenses, 2) . '</td></tr>'
            . '<tr><td ' . $abc_style_td . '>Employees Salary Credited </td><td ' . $abc_style_td . '>Rs.' . number_format($salary, 2) . '</td></tr>'
            . '<tr><td ' . $abc_style_td . '>Payment  Credited</td><td ' . $abc_style_td . '>Rs.' . number_format($sales2, 2) . '</td></tr>'
            . '<tr><td ' . $abc_style_td . '>Payment Debited </td><td ' . $abc_style_td . '>Rs.' . number_format($totaldebt, 2) . '</td></tr>'
            . '<tr><td ' . $abc_style_td . ' colspan="2"></td></tr>'
            . '</table>';
        $message .= "<b><br>Happy Business Day<br><br>
Regards<br>
Team - $partner_url </b>";
        $message = str_replace("#mail_data", $message, $a_temp_message);

        $headers  = "From:" . $partner_url . " <" . $partner_email . ">";
        //mail($email,$subject,$message, $headers);
        //curl_mail($message, $subject, $email, $partner_email, $partner_url);
        ###leadofy_mail_api('YTQ2YjFkYTJmMThhMGI5ZWM2MjBjMGU3ZTg5OTRjZWM=', $subject, $email, '1', $message, '#', $partner_url, $partner_email);
        usleep(100);
        //echo $email;
        //echo ' - '.$subject;
        //echo ' - '.$message;
        //echo ' - '.$partner_url;
        //echo ' - '.$partner_email.'<br>';

        $email = '';
        $subject = '';
        $message = '';
        $partner_url = '';
        $partner_email = '';
        $headers = '';
    }


    //=======================Lead Email Alert User Wise======================
    echo $k_lead_alert = "select * from user where level='admin' and  lead_sms_alert = 'Yes' and lead_sms='Activate' AND user_status = 'Active'"; echo "<br>";
    $k_rs_lead = mysql_query($k_lead_alert, $db) or die(mysql_error($db));
    while ($k_lead_row = mysql_fetch_array($k_rs_lead)) {
        $l_company1 = $k_lead_row['company'];
        $partner_id = $k_lead_row['r_type'];
        $date1 = date('Y-m-d');
        $k_emp_qry = "select * from user where company='" . $l_company1 . "' and user_status='Active'";
       
        $k_emp_rs = mysql_query($k_emp_qry, $db) or die(mysql_error($db));
        while ($k_emp_row = mysql_fetch_array($k_emp_rs)) {
            $l_name = $k_emp_row['name'];
            $emp_email = $k_emp_row['email'];


            $k_qry_partner = "SELECT * from partners where partner_id='" . mysql_real_escape_string($partner_id) . "'";
            $k_rs_partner = mysql_query($k_qry_partner, $db);
            $k_row_partner = mysql_fetch_array($k_rs_partner);
            $from_email = $k_row_partner['alert_email'];
            $partner_url = $k_row_partner['brand_name'];

            if ($emp_email) {
                $abc_style_td = "style='border-top: 1px solid #ddd;'";
                $subject = "List of Today's Followup Leads - $l_company1";
                $message = "Hey $l_name,<br>
                Here is your list of today's followup leads:<br>
                Start followup now & Increase your conversion Rate.<br><hr><br>";
                $io = 1;

                echo $k_lead_qry = "select * from lead_info where assign_to='" . $l_name . "' and next_call='" . $date1 . "' and company='" . $l_company1 . "'";

                echo "<br>";
                $k_lead_rs = mysql_query($k_lead_qry, $db) or die(mysql_error($db));
                $check2 = mysql_num_rows($k_lead_rs);
                if ($check2 > 0) {
                    $message .= '<table class="tr" width="100%">';
                    while ($k_row = mysql_fetch_array($k_lead_rs)) {
                        $le_name = $k_row['person_name'];
                        $le_number = $k_row['contact'];
                        $le_company = $k_row['lead_company'];
                        $le_email = $k_row['email'];
                        $message .=  '<tr><td ' . $abc_style_td . '>Followup Lead-' . $io . '</td><td ' . $abc_style_td . '>&nbsp;</td></tr>'
                            . '<tr><td ' . $abc_style_td . '>Person Name-</td><td ' . $abc_style_td . '>' . $le_name . '</td></tr>'
                            . '<tr><td ' . $abc_style_td . '>Contact Number-</td><td ' . $abc_style_td . '>' . $le_number . '</td></tr>'
                            . '<tr><td ' . $abc_style_td . '>Company Name-</td><td ' . $abc_style_td . '>' . $le_company . '</td></tr>'
                            . '<tr><td ' . $abc_style_td . '>Email Id-</td><td ' . $abc_style_td . '>' . $le_email . '</td></tr>'
                            . '<tr><td ' . $abc_style_td . ' colspan="2"><hr></td></tr>';
                        $io++;
                    }

                    $message .= "</table>";
                    $message = str_replace("#mail_data", $message, $a_temp_message);
                    //                $from_email =$emp_email;
                    //                echo "KKR INDIA";
                    $message . "<br>" . $subject . "<br>" . $emp_email . "<br>" . $from_email . "<br>" . $l_company1 . "<br>";
                    //                echo "KKR INDIA<br>";
                    //curl_mail($message, $subject, $emp_email, $from_email, $l_company1);

                    echo $subject; echo "<br>";
                    echo $message; echo "<br>";
                    echo $emp_email;

                     echo "<br>";
                      echo "<br>";

                    ###leadofy_mail_api('YTQ2YjFkYTJmMThhMGI5ZWM2MjBjMGU3ZTg5OTRjZWM=', $subject, $emp_email, '1', $message, '#', $l_company1, $from_email);
                    usleep(100);
                }
            }
        }
        //    echo "KKR INDIA <br><br>";
    }
    //=======================Lead Email Alert User Wise======================

    
//}





