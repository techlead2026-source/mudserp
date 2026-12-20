<?php 
		include_once('chklogin.php');
//                echo $page_link."kkrr";
                function siteURL()
{
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
    $domainName = $_SERVER['HTTP_HOST'].'/';
    return $protocol.$domainName;
}
 $page_link =siteURL();
//echo $page_link;
                function send_mail2($message,$subject,$e_mail,$comp_mails,$comp_name)
{
    if($comp_mails=='') { $comp_mails = "no-reply@borgsoftware.com"; }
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
//    echo "<script>alert('testt);</script>";
}
                 $invoice_no1=$_REQUEST['nid'];
                 $company1=$_REQUEST['company'];
	    $invoice_no = base64_decode($invoice_no1, TRUE);
	    $company = base64_decode($company1, TRUE);
//	    $qrytra="select * from invoice where invoice_no='".$invoice_no."' and invoice_to<>'CASH' and company='".$company."'";
	    $qrytra="select * from po_invoice where invoice_no='".$invoice_no."'  and company='".$company."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $rst = mysql_fetch_array($rstr);
	  $name = $rst['invoice_to'];
	  $invoice_cat = $rst['invoice_cat'];
	 if($invoice_cat ==''){
             $qrytra1="select email from vendor where name='".$name."' and company='".$company."'";
         }else{
	  $qrytra1="select email,address from customer where name='".$name."' and company='".$company."'";
         }
         $rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
      $rst1 = mysql_fetch_array($rstr1);
	 
	  $qrytra2="select * from user where level='admin' and company='".$company."'";
      $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
      $rst2 = mysql_fetch_array($rstr2);
 
  $mailto = $rst1['email'];
//echo $mailto = "kkumarsingh1993@gmail.com";
//echo $mailto = "kpsingh@goodpickmart.com";
$from_name = $company;
$from_mail = $rst2['b_email'];
$replyto = $rst2['b_email'];
$uid = md5(uniqid(time())); 
$subject = 'Please Find Invoice#'.$rst['invoice_no'];
//echo "<br><br>";
  $message = $rst['e_note'];
$download_link= "https://".$_SERVER['HTTP_HOST']."/admin/accounts/all_pdf/download_pdf_po.php?nid=$invoice_no1&company=$company1";
$message .= "<p><a href='$download_link' download='Invoicefile' >Download Invoice</a></p>";
 
  $message2 = str_replace("#mail_data", $message, $a_temp_message1); 
    $message3 = str_replace("#Company_name", $from_name, $message2); 
//    echo $message3;
    send_mail2($message3,$subject,$mailto,$from_mail,$from_name); 
//     send_mail($message3,$subject,$rowcus['email'],$from_mail,$from_name); 
//-----------
print'<script>alert ("Invoice Sent Successfully at ('.$rst1['email'].')");</script>';
echo "<script language=javascript>window.history.back();</script>"; 
//$mpdf->Output();
//exit;

?>

