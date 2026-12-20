<?php 
		include_once('chklogin.php');
	  
	  $qrytra="select * from salary where sno='".$_REQUEST['sno']."' and company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $rst = mysql_fetch_array($rstr);
	  $name = $rst['name'];
	  
	  $qrytra1="select * from employee where name='".$name."' and company='".$_SESSION['company']."'";
      $rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
      $rst1 = mysql_fetch_array($rstr1);

include("../mpdf/mpdf.php");
$mpdf=new mPDF('win-1252','A4','','',30,25,31,25,25,25);//A4 page in portrait for landscape add -L.
$mpdf->SetHeader('');
$mpdf->SetTitle('Salary Slip');
$mpdf->setFooter('{PAGENO}');// Giving page number to your footer.
$mpdf->useOnlyCoreFonts = true;    // false is default
$mpdf->SetDisplayMode('fullpage');
// Buffer the following html with PHP so we can store it to a variable later
ob_start();
?>
<?php 
$page = "print_salary.php";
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
$mailto = $rst1['email'];
$from_name = $_SESSION['company'];
$from_mail = 'noreply@macrodel.co.in';
$replyto = 'noreply@macrodel.co.in';
$uid = md5(uniqid(time())); 
$subject = 'Salary Slip';
$message = 'Your Salary Slip';
$filename = 'Salary Slip.pdf';

$header = "From: ".$from_name." <".$from_mail.">\r\n";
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
print'<script>alert ("Salary Slip Sent Successfully");</script>';
echo "<script language=javascript>window.history.back();</script>"; 
//$mpdf->Output();
exit;

?>