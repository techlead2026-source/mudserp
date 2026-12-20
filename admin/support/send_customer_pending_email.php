
<?php
include_once('chklogin.php');

            require_once('config.php');

         $date = date("Y-m-d h:i:sa");
// function leadofy_mail_api($api_key, $subject, $emails, $type, $template, $url, $sender_name, $sender_email){
//     $ch = curl_init();
//     curl_setopt($ch, CURLOPT_URL, 'http://bulkmail.smsby2.in/api.html');
//     curl_setopt($ch, CURLOPT_HEADER, FALSE);
//     curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
//     curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
//     $payload = array(
//         'api_key' => "YjMzYzNjMTE0MjgwZDg0YjdkNzNlNmM0YThhOTE0NDI=",
//         'subject' => $subject,
//         'sender_name' => $sender_name,
//         'sender_email' => $sender_email,
//         'emails' => $emails,
//         'type' => $type,
//         'template' => $template,
//         'url' => $url
//     );
//     curl_setopt($ch, CURLOPT_POST, true);
//     curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
//     $response = curl_exec($ch);
//     print_r($response);
//     curl_close($ch);
// }
echo "string";

         // $qrycat="select * from stage_master_status where  cust_email = 'sauravdahiya870@gmail.com' and stage1 = 'CUSTOMER PENDING'";
         //                $rscat = mysql_query($qrycat) or die (mysql_error($db));
         //                $row_cat = mysql_fetch_assoc($rscat);

                        $company1 = $_SESSION['company_id'];
                        $from_email = 'sauravdahiya870@gmail.com';
                        $to_email = 'customercare@muds.co.in';
                                $abc_style_td = "style='border-top: 1px solid #ddd;'";
        $subject = "Daily Lead Summary - $company1";
        $message = "Marketing & Sales Module Update of " . $company1 . " on Dated:" . $date . "<br/><br/>";
        $message .= "<b>Leads Status of leads reported on date :" . $date . "<br/><br></b>";
        // $message .= $data_html;
        $message .= "<b><br>Happy Business Day<br><br>
 Regards<br>
 Team - $company1 </b>";
        $message = str_replace("#mail_data", $message, $a_temp_message);


        // echo $message;
        $headers  = "From:" . $company1 . " <" . $from_email . ">";
        //mail($to_email,$subject,$message, $headers);
        //curl_mail($message, $subject, $to_email, $from_email, $company1);
        leadofy_mail_api('YTQ2YjFkYTJmMThhMGI5ZWM2MjBjMGU3ZTg5OTRjZWM=', $subject, $to_email, '1', $message, '#', $company1, $from_email, $company1, $from_email);

                      print_r($row_cat);
 
	 ?>

