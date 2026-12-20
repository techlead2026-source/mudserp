<?php 
		include_once('chklogin.php');
                echo $invoice_no=$_REQUEST['nid'];
                echo $company=$_REQUEST['company'];
	 echo  $invoice_no = base64_decode($invoice_no, TRUE);
	 echo  $company = base64_decode($company, TRUE);
	  echo $qrytra="select * from invoice where invoice_no='".$invoice_no."' and invoice_to<>'CASH' and company='".$company."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $rst = mysql_fetch_array($rstr);
	  $name = $rst['invoice_to'];
	 
	  $qrytra1="select email,address from customer where name='".$name."' and company='".$company."'";
      $rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
      $rst1 = mysql_fetch_array($rstr1);
	 
	  $qrytra2="select * from user where level='admin' and company='".$company."'";
      $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
      $rst2 = mysql_fetch_array($rstr2);
set_time_limit(60);
include("../mpdf/mpdf.php");
set_time_limit(60);
$mpdf = new mPDF('win-1252' , 'A4' , '' , '' , 10 , 10 , 5 , 5 , 0 , 0); 
$mpdf->SetDisplayMode('fullpage');
$mpdf->SetHeader('');
$mpdf->SetTitle('Invoice');
$mpdf->setFooter('{PAGENO}');// Giving page number to your footer.
$mpdf->useOnlyCoreFonts = true;    // false is default
//$mpdf->SetDisplayMode('fullpage');
// Buffer the following html with PHP so we can store it to a variable later
ob_start();
?>
<?php 
$page = "download_pdf_file.php";
include ("$page");
 //This is your php page
 ?>
<?php 
$html = ob_get_contents();
ob_end_clean();
// send the captured HTML from the output buffer to the mPDF class for processing
$mpdf->WriteHTML($html);
$mpdf->Output('all_pdf/'.$_REQUEST['nid'].'.pdf','F');
//$content = $mpdf->Output('', 'S');

//$content = chunk_split(base64_encode($content));
$mailto = $rst1['email'];
$from_name = $company;
$from_mail = $rst2['b_email'];
$replyto = $rst2['b_email'];
$uid = md5(uniqid(time())); 
$subject = 'Invoice#'.$rst['invoice_no'];
$message = $rst['e_note'];

//$filename = $subject.".pdf";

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
//-----------
//$message = $header;
  $message2 = str_replace("#mail_data", $message, $a_temp_message1); 
    $message3 = str_replace("#Company_name", $from_name, $message2); 
    echo $message3;
    send_mail($message3,$subject,$mailto,$from_mail,$from_name); 
//     send_mail($message3,$subject,$rowcus['email'],$from_mail,$from_name); 
//-----------
print'<script>alert ("Invoice Sent Successfully at ('.$rst1['email'].')");</script>';
//echo "<script language=javascript>window.history.back();</script>"; 
//$mpdf->Output();
exit;

?>

