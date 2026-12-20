<!DOCTYPE html>
<?php 
include_once('chklogin.php');
     if ($val==1)
     {
        $invoice_no=$_REQUEST['nid'];
        

        



        $company=$_REQUEST['company'];
//          $invoice_no = base64_decode($invoice_no, TRUE);
//         $company = base64_decode($company, TRUE);  
$pdf_file_link = $_SERVER['DOCUMENT_ROOT'];
   $pdf_file_link .= "/admin/accounts/all_pdf/pdf_file.php";
//   echo $path_link;
   include_once($pdf_file_link);
   
//$str = $rst['invoice_no'];//'YmFzZTY0IGVuY29kZWQgc3RyaW5n';
$invoice_no = base64_encode($invoice_no);
$company = base64_encode($company);

?>

			<table align="center" border="0" cellpadding="0" cellspacing="0" width="50%" class="width print_act" style="font-size:11px;">
              <tr>
                <td class="style2" style="width:38%"><a href="invoice_email.php?nid=<?php echo $invoice_no."&company=".$company;  ?>">Send Email</a></td>
                 <td class="style2" style="width:38%"><a href="inv_print.php?nid=<?php echo $invoice_no."&company=".$company;  ?>">Print</a></td>
                <!--<td class="style2" style="width:38%"><div align="center" class="style2"> <a class="style2 exclude" href="#" onclick="btn_show();">Print</a></div></td>-->
                <td class="style2"><a href="invoice_pdf.php?nid=<?php echo $invoice_no."&company=".$company;  ?>" download="Invoice">Save as PDF</a></td>
                <td class="style2"><a class="btn btn-primary" href="https://mudserp.co.in/online_pay/razorpay/pay.php?nid=<?php  echo $invoice_no."&company=".$company;  ?>" >Pay Now</a></td>
                <!--<td class="style2"><a href="invoice_pdf.php?nid=<?php // echo $rst['invoice_no'] ?>" download="Invoice">Save as PDF</a></td>-->
				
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