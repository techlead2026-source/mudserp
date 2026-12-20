<!DOCTYPE html>
<?php 
include_once('chklogin.php');
     if ($val==1)
     {
		 
		 // ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


        $invoice_no=$_REQUEST['id'];
        $company=$_REQUEST['company'];
//          $invoice_no = base64_decode($invoice_no, TRUE);
//         $company = base64_decode($company, TRUE);  
$pdf_file_link = $_SERVER['DOCUMENT_ROOT'];
   $pdf_file_link .= "/admin/accounts/all_pdf/pdf_file_credit_note.php";
//   echo $path_link;
   include_once($pdf_file_link);
   
//$str = $rst['invoice_no'];//'YmFzZTY0IGVuY29kZWQgc3RyaW5n';
// $invoice_no = base64_encode($invoice_no);
// $company = $company;

?>

			<table align="center" border="0" cellpadding="0" cellspacing="0" width="50%" class="width print_act" style="font-size:11px;">
              <tr>
                <!--<td class="style2" style="width:38%"><a href="invoice_email.php?nid=<?php echo $invoice_no."&company=".$company;  ?>">Send Email</a></td>-->
                 <td class="style2" style="width:38%"><a href="credit_print.php?id=<?php echo $invoice_no."&company=".$company;  ?>">Print</a></td>
               <!-- <td class="style2"><a href="generate_credit_note_pdf.php?id=<?php echo $invoice_no."&company=".$company;  ?>" download="Credit Note" >Save as PDF</a></td>-->
                </tr>
            </table>
			<!--
			<div><p style="margin-left:250px; font-size:10px;">Accounts Managed by Macrodel Unified SME Manager(USM)</p></div>
			-->
			</div>
</body>
</html>
<script>
function btn_show()
{
    $('.print_act').hide();
    $('div.wrapper').removeClass('slide-nav-toggle');
    window.print();
    $('.print_act').show();
    $('div.wrapper').addClass('slide-nav-toggle'); 
}

</script>
<?php
}
	 ?>