<?php require_once __DIR__.'/../../../mysql_compat.php'; /* PHP8 mysql_* compat */  
header("Content-type:application/pdf");

require_once('../../config.php');
date_default_timezone_set('Asia/Calcutta');

//date_default_timezone_set('Asia/Calcutta');
////session_start();
//ignore_user_abort(true);
//$ht=$_SERVER['HTTP_HOST'];
//$iplp = gethostbyname($ht);
//$HOST = 'localhost';
//$USER = 'goodpickborg';
//$PASS = '***REDACTED***';

//$db = mysql_connect($HOST, $USER, $PASS) or die (mysql_error($db));
//mysql_select_db('goodpickborg', $db) or die (mysql_error($db));

  $invoice_no=$_REQUEST['nid'];
  $company=$_REQUEST['company'];
 $invoice_no = base64_decode($invoice_no, TRUE);
 $company = base64_decode($company, TRUE);        
 $qrytra="select * from po_invoice where invoice_no='".$invoice_no."' and company='".$company."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $rst = mysql_fetch_array($rstr);
	  $name = $rst['invoice_to'];
	  
	  $qrytra1="select address from customer where name='".$name."' and company='".$company."'";
      $rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
      $rst1 = mysql_fetch_array($rstr1);
	  
	  $qrytra2="select * from user where level='admin' and company='".$company."'";
      $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
      $rst2 = mysql_fetch_array($rstr2);
      
      set_time_limit(60);
include("../../mpdf/mpdf.php");
set_time_limit(60);
//$mpdf=new mPDF('win-1252','A4','','',30,25,10,10,25,05);//A4 page in portrait for landscape add -L.
//$mpdf = new mPDF('utf-8' , 'A4' , '' , '' , 0 , 0 , 0 , 0 , 0 , 0); 
$mpdf = new mPDF('win-1252' , 'A4' , '' , '' , 10 , 10 , 5 , 5 , 0 , 0); 
$mpdf->SetDisplayMode('fullpage');
    $mpdf->list_indent_first_level = 0;
$mpdf->SetHeader('');
$mpdf->SetTitle('Invoice');
$mpdf->setFooter('{PAGENO}');// Giving page number to your footer.
$mpdf->useOnlyCoreFonts = false;    // false is default
//$mpdf->useOnlyCoreFonts = true;    // false is default
$mpdf->SetDisplayMode('fullpage');
// Buffer the following html with PHP so we can store it to a variable later
ob_start();
?>
<?php 
$page = "po_invoice.php";
include ("$page");
 //This is your php page
 ?>
<?php 
$html = ob_get_contents();
ob_end_clean();
// send the captured HTML from the output buffer to the mPDF class for processing
$mpdf->WriteHTML($html);
//$mpdf->WriteHTML(utf8_encode($html));
$content = $mpdf->Output('', 'I');
//$mpdf->SetProtection(array(), 'user', 'password'); uncomment to protect your pdf page with password.
//$mpdf->Output('Invoice.pdf','I');
exit;
   
?>

