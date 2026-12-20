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
include($_SERVER['DOCUMENT_ROOT'].'/admin/mpdf/mpdf.php');
//include("../mpdf/mpdf.php");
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
$page = "quotation_pro_print.php";
include ("$page");
 //This is your php page
 ?>
<?php 
$html = ob_get_contents();
ob_end_clean();
// send the captured HTML from the output buffer to the mPDF class for processing
$mpdf->WriteHTML($html);
//$mpdf->SetProtection(array(), 'user', 'password'); uncomment to protect your pdf page with password.
$mpdf->Output('Quotation.pdf','I');
$mpdf->setContentType('application/pdf');
exit;
?>

