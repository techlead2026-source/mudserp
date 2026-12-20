<?php
include_once('chklogin.php');
     if ($val==1)
     {
$web_url="https://".$_SERVER['HTTP_HOST'];
   $salary_id1=$_REQUEST['s_id'];
  $company1=$_REQUEST['company'];
  $company_id1=$_REQUEST['company_id'];
 $salary_id = base64_decode($salary_id1, TRUE);
 $company = base64_decode($company1, TRUE);
 $company_id = base64_decode($company_id1, TRUE);
$qry_currency = "select currency from company_info where company_id='".$company_id."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
$currency = $row_currency['currency']; 
	 
	$qrytra="select * from salary where sno='".$salary_id."' and company='".$company."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $rst = mysql_fetch_array($rstr);
	  $name = $rst['name'];
	  
	 echo  $qrytra1="select * from employee where name='".$name."' and company='".$company."'";
      $rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
      $rst1 = mysql_fetch_array($rstr1);
      
        function send_mail2($message,$subject,$e_mail,$comp_mails,$comp_name)
{
    if($comp_mails=='') { $comp_mails = "no-reply@borgsoftware.com"; }
//    echo $subject;
//    echo $message;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'http://demo1.salesboss.in/mail_api/index.php');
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
$message="Salary Slip";
    $download_link= "https://".$_SERVER['HTTP_HOST']."/admin/hr/pdf/download_salary_pdf.php?s_id=$salary_id1&company=$company1&company_id=$company_id1";
$message .= "<p><a href='$download_link' download='download' >Download Salary Slip</a></p>";
 
$message2 = str_replace("#mail_data", $message, $a_temp_message1); 
$message3 = str_replace("#Company_name", $from_name, $message2); 
//echo $message3;
  $mailto =$rst1['email'];
$subject="Salary Slip Details";
$from_name=$company;
if($mailto){
send_mail2($message3,$subject,$mailto,$from_mail,$from_name); 
}

print'<script>alert ("Quotation Sent Successfully at ('.$rst3['email'].', and CC: '.$rst['e_cc'].')");</script>';
echo "<script language=javascript>window.history.back();</script>"; 
}