<?php
//et_time_limit ( 300 );
require_once('config.php');
     $k_lead_alert="select * from user where level='admin' and  lead_sms_alert = 'Yes' and lead_sms='Activate'";
$k_rs_lead = mysql_query($k_lead_alert, $db) or die (mysql_error($db));
while($k_lead_row = mysql_fetch_array($k_rs_lead))
{
    $l_company1 =$k_lead_row['company'];
       $partner_id = $k_lead_row['r_type']; 
    $date1 =date('Y-m-d');
      $k_emp_qry="select * from user where company='".$l_company1."' and user_status='Active'";
    $k_emp_rs = mysql_query($k_emp_qry, $db) or die (mysql_error($db));
    while($k_emp_row = mysql_fetch_array($k_emp_rs)){
            $l_name = $k_emp_row['name'];
            $emp_email = $k_emp_row['email'];
           

              $k_qry_partner="SELECT * from partners where partner_id='".mysql_real_escape_string($partner_id)."'";
           $k_rs_partner=mysql_query($k_qry_partner, $db);
           $k_row_partner=mysql_fetch_array($k_rs_partner);
             $from_email=$k_row_partner['alert_email'];
             $partner_url=$k_row_partner['brand_name']; 
           
            if($emp_email){
                $abc_style_td="style='border-top: 1px solid #ddd;'";
                $subject = "List of Today's Followup Leads - $l_company1";
                $message = "Hey $l_name,<br>
                Here is your list of today's followup leads:<br>
                Start followup now & Increase your conversion Rate.<br><hr><br>";
                $io=1;
                
                $k_lead_qry="select * from lead_info where assign_to='".$l_name."' and next_call='".$date1."' and company='".$l_company1."'";
                $k_lead_rs = mysql_query($k_lead_qry, $db) or die (mysql_error($db));
                $check2 = mysql_num_rows($k_lead_rs);
            if($check2>0){
                $message .= '<table class="tr" width="100%">' ;
                while($k_row = mysql_fetch_array($k_lead_rs)){
                   $le_name=$k_row['person_name'];
                    $le_number=$k_row['contact'];
                    $le_company=$k_row['lead_company'];
                    $le_email=$k_row['email'];
                         $message .=  '<tr><td '.$abc_style_td.'>Followup Lead-'.$io.'</td><td '.$abc_style_td.'>&nbsp;</td></tr>'
                        . '<tr><td '.$abc_style_td.'>Person Name-</td><td '.$abc_style_td.'>'.$le_name.'</td></tr>'
                        . '<tr><td '.$abc_style_td.'>Contact Number-</td><td '.$abc_style_td.'>'.$le_number.'</td></tr>'
                        . '<tr><td '.$abc_style_td.'>Company Name-</td><td '.$abc_style_td.'>'.$le_company.'</td></tr>'
                        . '<tr><td '.$abc_style_td.'>Email Id-</td><td '.$abc_style_td.'>'.$le_email.'</td></tr>'
                    . '<tr><td '.$abc_style_td.' colspan="2"><hr></td></tr>' ;
                  $io++;      
                }
          
                $message .="</table>";
                $message = str_replace("#mail_data", $message, $a_temp_message);
//                $from_email =$emp_email;
//                echo "KKR INDIA";
                 $message."<br>".$subject."<br>".$emp_email."<br>".$from_email."<br>".$l_company1."<br>";
//                echo "KKR INDIA<br>";
                curl_mail($message,$subject,$emp_email,$from_email,$l_company1);
                usleep(100);
                }
            }
    }
//    echo "KKR INDIA <br><br>";
}
//=======================Lead Email Alert User Wise======================
function curl_mail($message,$subject,$e_mail,$comp_mails,$comp_name)
{
    if($comp_name==''){
        $comp_name ='BORG SUITE';
    }
    $ch = curl_init();
//    curl_setopt($ch, CURLOPT_URL, 'http://demo1.salesboss.in/mail_api/index.php');
    curl_setopt($ch, CURLOPT_URL, 'http://borgcrm.in/api/mail.php');
    curl_setopt($ch, CURLOPT_HEADER, FALSE);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE); 
    $payload = Array(
        'message' => $message,
        'subject' => $subject, 
        'email' => $e_mail,
        'comp_name' => $comp_name,
        'comp_mails' => $comp_mails
    );
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
    $response = curl_exec($ch);
    curl_close($ch);  
} 
?>
 