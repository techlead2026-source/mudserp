<?php
error_reporting(E_ALL ^ E_NOTICE); 
function curl_mail($message,$subject,$e_mail,$comp_mails,$comp_name)
{
    $ch = curl_init();
    echo $e_mail;
    curl_setopt($ch, CURLOPT_URL, 'http://borgcrm.in/api/k_email.php');
//    curl_setopt($ch, CURLOPT_URL, 'http://demo1.salesboss.in/mail_api/index.php');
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
   echo  $response = curl_exec($ch);;
//    if(curl_exec($ch) === FALSE) 
//    if($response === FALSE) 
//    {
//        die("Curl failed: " . curl_error($ch));  // Never goes here
//    } else {
//        
//    echo $response;
//        
//    }
    echo curl_error($ch);
    curl_close($ch);  
} 
  $msg_acc="Accounts Details for Jai INfotech on Dated:2017-08-03 Sales/Service Billing : Rs 0.00 Purchase Billing : Rs 0.00 General Expenses : Rs 0.00 Employees Salary Credited : Rs 0.00 Happy Business Day Regards Support";
$subject="Daily Alert";
//$remail="kpsingh@goodpickmart.com";
$remail="kkumarsingh_er1993@gmail.com";
$remail="kkumarsingh1993@gmail.com";
$from_mail="test@gmail.com";
$from_name="Test";
//curl_mail($msg_acc,$subject,$remail,$from_mail,$from_name);

 $message33 ="1. Have you paid:-".$_REQUEST['rent_deposit'];
        $message33 .="\n 2. 30 days of moving in? :-".$_REQUEST['deposit_pack'];
        $message33 .="\n 3. Did you landlord return your Rent Deposit:-".$_REQUEST['did_return'];
        $message33 .="\n 4. Your deposit amount:-".$_REQUEST['deposit'];
        $message33 .="\n 5. What is the number and postcode for the address where the deposit was paid?:-".$_REQUEST['deposit_paid'];
        $message33 .="\n 6. What was the start date of the tenancy?:-".$_REQUEST['tenancy'];
        $message33 .="";
        
//        echo $message33;
//        $l_comm = urlencode($message33);
//
//usleep(100);
curl_mail($msg_acc,$subject,$remail,$from_mail,$from_name);
//usleep(100);
        
            ini_set( 'display_errors', 1 );
    error_reporting( E_ALL );
    $from = "test@hostinger-tutorials.com";
    $to = $remail ;//"test@gmail.com";
    $subject = "Checking PHP mail";
    $message = "PHP mail works just fine";
    $headers = "From:" . $from;
    if(mail($to,$subject,$message, $headers)){
    echo "The email message was sent.";    
    }else{
        echo "The email message was Not sent.";
    }
    


//echo $url="http://borgcrm.in/api/mail.php";
//$aa = file_get_contents($url); 
//print_r($aa);
//echo $aa;
