<?php 
		include_once('chklogin.php'); 
	   $invoice_no1=$_REQUEST['id'];
  $company1=$_REQUEST['company'];
 $invoice_no = base64_decode($invoice_no1, TRUE);
 $company = base64_decode($company1, TRUE);
	  $qrytra="select * from lead_quotepro where sno='".$invoice_no."' and company='".$company."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $rst = mysql_fetch_array($rstr);
	  $lead_id = $rst['lead_id'];
	  
	  
	  
	  $qrytra2="select * from user where level='admin' and company='".$company."'";
      $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
      $rst2 = mysql_fetch_array($rstr2);
	  
	  $qrytra3="select * from lead_info where sno='".$lead_id."' and company='".$company."'";
      $rstr3 = mysql_query($qrytra3) or die (mysql_error($db));
      $rst3 = mysql_fetch_array($rstr3);
	    function send_mail2($message,$subject,$e_mail,$comp_mails,$comp_name)
{
    if($comp_mails=='') { $comp_mails = "no-reply@borgsoftware.com"; }
//    echo $subject;
//    echo $e_mail;
    $ch = curl_init();
   //curl_setopt($ch, CURLOPT_URL, 'http://demo1.salesboss.in/mail_api/index.php');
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
//    echo "<script>alert('testt);</script>";
}
 
$mailto = $rst3['email'];
$from_name = $company;
$from_mail = $rst2['ivr_email'];
$replyto = $rst2['ivr_email'];
$uid = md5(uniqid(time())); 
$subject = 'Quotation #'.$rst['q_no'];
$message = $rst['e_text'];
//
//$filename = $subject.".pdf";
//
//$header = "From: ".$from_name." <".$from_mail.">\r\n";
//$header .= "CC: ".$rst['e_cc']."\r\n";
//$header .= "Reply-To: ".$replyto."\r\n";
//$header .= "MIME-Version: 1.0\r\n";
//$header .= "Content-Type: multipart/mixed; boundary=\"".$uid."\"\r\n\r\n";
//$header .= "This is a multi-part message in MIME format.\r\n";
//$header .= "--".$uid."\r\n";
//$header .= "Content-type:text/plain; charset=iso-8859-1\r\n";
//$header .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
//$header .= $message."\r\n\r\n";
//$header .= "--".$uid."\r\n";
//$header .= "Content-Type: application/pdf; name=\"".$filename."\"\r\n";
//$header .= "Content-Transfer-Encoding: base64\r\n";
//$header .= "Content-Disposition: attachment; filename=\"".$filename."\"\r\n\r\n";
//$header .= $content."\r\n\r\n";
//$header .= "--".$uid."--";
//$is_sent = @mail($mailto, $subject, $message, $header);


$download_link= "https://".$_SERVER['HTTP_HOST']."/admin/lead/pdf/download_ser_file.php?nid=$invoice_no1&company=$company1";
$message .= "<p><a href='$download_link' download='Quotation' >Download Quotation</a></p>";
 
$message2 = str_replace("#mail_data", $message, $a_temp_message1); 
$message3 = str_replace("#Company_name", $from_name, $message2); 
//echo $message3;
send_mail2($message3,$subject,$mailto,$from_mail,$from_name); 

print'<script>alert ("Quotation Sent Successfully at ('.$rst3['email'].', and CC: '.$rst['e_cc'].')");</script>';
echo "<script language=javascript>window.history.back();</script>"; 
//$mpdf->Output();
exit;

?>

