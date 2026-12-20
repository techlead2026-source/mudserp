<?php 
include_once('chklogin.php');
//header("Content-type:application/pdf");
$get_sno_decode=$_REQUEST['id'];


// print_r($get_sno_decode);
// die;
$company=$_REQUEST['company'];
 // $get_sno_decode = base64_decode($get_sno_decode, TRUE);
 $company = base64_decode($company, TRUE);        
set_time_limit(60);
include("../mpdf/mpdf.php");
set_time_limit(60);
$mpdf = new mPDF('win-1252' , 'A4' , '' , '' , 10 , 10 , 5 , 5 , 0 , 0); 
$mpdf->SetHeader('');
$mpdf->SetTitle('Agreement Latter');
$mpdf->setFooter('{PAGENO}');// Giving page number to your footer.
$mpdf->useOnlyCoreFonts = false;    // false is default
$mpdf->SetDisplayMode('fullpage');
ob_start();
$page = "all_pdf/pro_pdf_file.php";
include ("$page");


			
 $qrytransv="select * from support_sla where company_id='".$_SESSION['company_id']."' and sno = '".$get_sno_decode."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
    $rowtransv1 = mysql_fetch_array($rstransv);


// print_r($rowtransv1);
// die;

$html = $rowtransv1['sla'];
ob_end_clean();
$mpdf->WriteHTML($html);
$content = $mpdf->Output('', 'I');
exit;
?>
