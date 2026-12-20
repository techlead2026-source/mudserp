<?php 
include_once('chklogin.php');
//header("Content-type:application/pdf");
$invoice_no=$_REQUEST['nid'];
$company=$_REQUEST['company'];
 $invoice_no = base64_decode($invoice_no, TRUE);
 $company = base64_decode($company, TRUE);        
  
      
      set_time_limit(60);
include("../../admin/mpdf/mpdf.php");
set_time_limit(60);
$mpdf = new mPDF('win-1252' , 'A4' , '' , '' , 10 , 10 , 5 , 5 , 0 , 0); 
$mpdf->SetHeader('');
$mpdf->SetTitle('PO Invoice');
$mpdf->setFooter('{PAGENO}');// Giving page number to your footer.
$mpdf->useOnlyCoreFonts = false;    // false is default
$mpdf->SetDisplayMode('fullpage');
ob_start();
$page = "../../admin/accounts/all_pdf/po_invoice.php";
include ("$page");
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$content = $mpdf->Output('', 'I');
//$mpdf->SetProtection(array(), 'user', 'password'); uncomment to protect your pdf page with password.
exit;
?>
