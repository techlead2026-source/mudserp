<?php 
include_once('chklogin.php');
//header("Content-type:application/pdf");
$invoice_no=$_REQUEST['nid'];
$company=$_REQUEST['company'];


 // $invoice_no = base64_decode($invoice_no, TRUE);
 $company = base64_decode($company, TRUE);        
set_time_limit(60);
include("../mpdf/mpdf.php");
set_time_limit(60);
$mpdf = new mPDF('win-1252' , 'A4' , '' , '' , 10 , 10 , 5 , 5 , 0 , 0); 
$mpdf->SetHeader('');
$mpdf->SetTitle('Invoice');
$mpdf->setFooter('{PAGENO}');// Giving page number to your footer.
$mpdf->useOnlyCoreFonts = false;    // false is default
$mpdf->SetDisplayMode('fullpage');
ob_start();
 $pdf_file_link = $_SERVER['DOCUMENT_ROOT'];
   $pdf_file_link .= "/admin/accounts/all_pdf/pro_pdf_file.php";
// $page = "/admin/accounts/all_pdf/pro_pdf_file.php";
include ("$pdf_file_link");
$html = ob_get_contents();

// print_r($html);


// die;

ob_end_clean();

$mpdf->WriteHTML($html);
$content = $mpdf->Output('', 'I');
exit;
?>
