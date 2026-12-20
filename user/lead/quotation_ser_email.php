<?php 
		include_once('chklogin.php'); 
	  
	  $qrytra="select * from lead_quotepro where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $rst = mysql_fetch_array($rstr);
	  $lead_id = $rst['lead_id'];
	  
	  
	  
	  $qrytra2="select * from user where level='admin' and company='".$_SESSION['company']."'";
      $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
      $rst2 = mysql_fetch_array($rstr2);
	  
	  $qrytra3="select * from lead_info where sno='".$lead_id."' and company='".$_SESSION['company']."'";
      $rstr3 = mysql_query($qrytra3) or die (mysql_error($db));
      $rst3 = mysql_fetch_array($rstr3);
	  
set_time_limit(60);
include("../mpdf/mpdf.php");
set_time_limit(60); 
$mpdf=new mPDF('win-1252','A4','','',30,25,31,25,25,25);//A4 page in portrait for landscape add -L.
$mpdf->SetHeader('');
$mpdf->SetTitle('Quotation');
//$mpdf->setFooter('{PAGENO}');// Giving page number to your footer.
$mpdf->useOnlyCoreFonts = true;    // false is default
//$mpdf->SetDisplayMode('fullpage');
// Buffer the following html with PHP so we can store it to a variable later
ob_start();
?>
<?php 
$page = "quotation_ser_print.php";
include ("$page");
 //This is your php page
 ?>
<?php 
$html = ob_get_contents();
ob_end_clean();
// send the captured HTML from the output buffer to the mPDF class for processing
$mpdf->WriteHTML($html);

$content = $mpdf->Output('', 'S');

$content = chunk_split(base64_encode($content));
$mailto = $rst3['email'];
$from_name = $_SESSION['company'];
$from_mail = $rst2['ivr_email'];
$replyto = $rst2['ivr_email'];
$uid = md5(uniqid(time())); 
$subject = 'Quotation #'.$rst['q_no'];
$message = $rst['e_text'];

$filename = $subject.".pdf";

$header = "From: ".$from_name." <".$from_mail.">\r\n";
$header .= "CC: ".$rst['e_cc']."\r\n";
$header .= "Reply-To: ".$replyto."\r\n";
$header .= "MIME-Version: 1.0\r\n";
$header .= "Content-Type: multipart/mixed; boundary=\"".$uid."\"\r\n\r\n";
$header .= "This is a multi-part message in MIME format.\r\n";
$header .= "--".$uid."\r\n";
$header .= "Content-type:text/plain; charset=iso-8859-1\r\n";
$header .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
$header .= $message."\r\n\r\n";
$header .= "--".$uid."\r\n";
$header .= "Content-Type: application/pdf; name=\"".$filename."\"\r\n";
$header .= "Content-Transfer-Encoding: base64\r\n";
$header .= "Content-Disposition: attachment; filename=\"".$filename."\"\r\n\r\n";
$header .= $content."\r\n\r\n";
$header .= "--".$uid."--";
$is_sent = @mail($mailto, $subject, $message, $header);

print'<script>alert ("Quotation Sent Successfully at ('.$rst3['email'].', and CC: '.$rst['e_cc'].')");</script>';
echo "<script language=javascript>window.history.back();</script>"; 
//$mpdf->Output();
exit;

?>

