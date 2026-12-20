<?php require_once __DIR__.'/../../../mysql_compat.php'; /* PHP8 mysql_* compat */ 
header("Content-type:application/pdf");


date_default_timezone_set('Asia/Calcutta');
//session_start();
ignore_user_abort(true);
$ht=$_SERVER['HTTP_HOST'];
$iplp = gethostbyname($ht);
$HOST = 'localhost';
$USER = 'goodpickborg';
$PASS = 'goodpick@123';

$db = mysql_connect($HOST, $USER, $PASS) or die (mysql_error($db));
mysql_select_db('goodpickborg', $db) or die (mysql_error($db));
	  
	 $salary_id=$_REQUEST['s_id'];
  $company=$_REQUEST['company'];
  $company_id=$_REQUEST['company_id'];
 $salary_id = base64_decode($salary_id, TRUE);
 $company = base64_decode($company, TRUE);
 $company_id = base64_decode($company_id, TRUE);
$qry_currency = "select currency from company_info where company_id='".$company_id."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
$currency = $row_currency['currency']; 
	 
	$qrytra="select * from salary where sno='".$salary_id."' and company='".$company."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $rst = mysql_fetch_array($rstr);
	  $name = $rst['name'];
	  
	  $qrytra1="select * from employee where name='".$name."' and company='".$company."'";
      $rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
      $rst1 = mysql_fetch_array($rstr1);
	  
set_time_limit(60);
include("../mpdf/mpdf.php");
set_time_limit(60);
$mpdf=new mPDF('win-1252','A4','','',30,25,31,25,25,25);//A4 page in portrait for landscape add -L.
$mpdf->SetHeader('');
$mpdf->SetTitle('Salary Slip');
//$mpdf->setFooter('{PAGENO}');// Giving page number to your footer.
$mpdf->useOnlyCoreFonts = true;    // false is default
//$mpdf->SetDisplayMode('fullpage');
// Buffer the following html with PHP so we can store it to a variable later
ob_start();
?>
<?php 
$page = "pdf/salary_pdf.php";
include ("$page");
 //This is your php page
 ?>
<?php 
$html = ob_get_contents();
ob_end_clean();
// send the captured HTML from the output buffer to the mPDF class for processing
$mpdf->WriteHTML($html);
//$mpdf->SetProtection(array(), 'user', 'password'); uncomment to protect your pdf page with password.
$mpdf->Output('Salary-Slip.pdf','I');
exit;
?>

