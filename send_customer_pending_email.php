
<?php
// include_once('chklogin.php');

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

         $qrycat="select * from stage_master_status where  cust_email = 'lalitsing971@gmail.com' and stage1 = 'CUSTOMER PENDING'";
                        $rscat = mysql_query($qrycat) or die (mysql_error($db));
                        $row_cat = mysql_fetch_assoc($rscat);  
                          

                    while ($row_cat = mysql_fetch_array($rscat)) {

                        $qrycat1="select * from support_tktdetails where  tkt_id = '".$row_cat['cust_id']."' ";
                        $rscat1 = mysql_query($qrycat1) or die (mysql_error($db));
                        $row_cat1 = mysql_fetch_assoc($rscat1);
                        $company1 = $_SESSION['company_id'];
                        $from_email = 'customercare@muds.co.in';
                        // $to_email = $row_cat['cust_email'];                      
                        $to_email = 'sauravdahiya870@gmail.com';
                        echo $row_cat1['subject'];

                        // print_r($row_cat1);

                        // die;
                        // $abc_style_td = "style='border-top: 1px solid #ddd;'";
        $subject = "Weekly Update ";
        $message = "<b>Ticket ID : " . $row_cat['cust_id'] . "<br/>";
        $message .= "Company Name:  " . $row_cat1['name_of_script'] . "<br/>";
        $message .= "Dear:  " . $row_cat1['subject'] . "</b><br/><br/>";
        $message .= "Greetings of the day!! <br/><br></b>";
        $message .= "We would like to inform you that there are few documents  pending on stage 1  from your end <br/><br></b>";
        $message .= "Kindly Connect Your Relationship Mangaer ASAP because until you will not provide the Document we are unable to proceed further to claim your shares from IEPF authority. <br/><br></b>";
        $message .= "Therefore you are requested to arrange the Documet to expedite the process.<br/><br></b>";
        $message .= "<b>Thanks & Regards,<br/><br></b>";
        // $message .= $data_html;
        $message .= "<b><br>Customer care team<br><br>
 MUDs Management Pvt. Ltd.<br> </b>";
        // $message = str_replace("#mail_data", $message, $a_temp_message);


        // echo $message;
        $headers  = "From:" . $company1 . " <" . $from_email . ">";
        //mail($to_email,$subject,$message, $headers);
        //curl_mail($message, $subject, $to_email, $from_email, $company1);
        leadofy_mail_api('MzY0Y2FhMTA5NTIzZmQ0YzQwMzU1YWQ1ZTczMmQxNzY=', $subject, $to_email, '1', $message, '#', $company1, $from_email, $company1, $from_email);
print_r($row_cat);
    }
                      
 
	 ?>

