<!DOCTYPE html>
<?php 
include_once('chklogin.php');
  if ($val==1){

		 
	  $qrytra="select * from lead_quotepro where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
    $rstr = mysql_query($qrytra) or die (mysql_error($db));
    $rst = mysql_fetch_array($rstr);
	  $lead_id = $rst['lead_id'];
    $q_no = $rst['q_no'];
    $cre_date = date('d M, Y', strtotime($rst['cre_date']));
    $q_note = $rst['q_note'];
    $e_cc = $rst['e_cc'];
    $e_subject = $rst['e_sub'];
	  
	  
	  
	  $qrytra2="select * from user where level='admin' and company='".$_SESSION['company']."'";
    $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
    $rst2 = mysql_fetch_array($rstr2);
	  
	  $qrytra3="select * from lead_info where sno='".$lead_id."' and company='".$_SESSION['company']."'";
    $rstr3 = mysql_query($qrytra3) or die (mysql_error($db));
    $rst3 = mysql_fetch_array($rstr3);

    $product_s = $rst3['product_s'];
    $lead_company = $rst3['lead_company'];
    $person_name = $rst3['person_name'];
    $email_to = $rst3['email'];
    $address = $rst3['address'] . "<br>". $rst3['city'] . ", " .$rst3['state'];


   
	 
?>
<html>
<head>
<?php include_once('head.php'); ?>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<script src="../js/toword.js" type="text/javascript"></script>
<link href="../css/print.css" rel="stylesheet" type="text/css" media="print" />

</head>
<body style="margin-left:20px;">
<?php
$table = "<table border=1 style='background-color:#ccc; border:1px solid #F2F2F2; width:100%;'>";
$table .= "<thead>";
$table .= "<tr>";
$table .= "<th colspan='3' style='text-align:center; border:1px solid #F2F2F2;'>Particulars</th>";
$table .= "<th style='text-align:center; border:1px solid #F2F2F2;'>Quantity</th>";
$table .= "<th style='text-align:center; border:1px solid #F2F2F2;'>Rate(INR)</th>";
$table .= "<th style='text-align:center; border:1px solid #F2F2F2;'>GST %</th>";
$table .= "<th style='text-align:center; border:1px solid #F2F2F2;'>Amount(INR)</th>";
$table .= "</tr>";
$table .= "</thead>";
$table .= "<tbody>";

$i=1;

$qrytrans="select * from lead_quotepro_trans where q_id='".$_REQUEST['id']."' and company='".$_SESSION['company']."' order by sno";
$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
	  
while ($rowtrans = mysql_fetch_array($rstrans)){
	$table .= "<tr><td style='text-align:center; border:1px solid #F2F2F2;'>".$i."</td><td colspan=2 style='text-align:left; border:1px solid #F2F2F2;'>&nbsp;&nbsp;".$rowtrans['product']."</td><td style='text-align:center; border:1px solid #F2F2F2;'>".$rowtrans['quantity']."</td><td style='text-align:center; border:1px solid #F2F2F2;'>".$rowtrans['rate']."</td><td style='text-align:center; border:1px solid #F2F2F2;'>".$rowtrans['tax_prst']."</td><td style='text-align:center; border:1px solid #F2F2F2;'>".$rowtrans['amount']."</td></tr>";
 	$i++;   
}
$table .= "</tbody>";
$table .= "</table>";
?>


<?php
$i=1;
$serviceList = "";
$qryService="select * from lead_quotepro_trans where q_id='".$_REQUEST['id']."' and company='".$_SESSION['company']."' order by sno";
$rsService = mysql_query($qryService, $db) or die (mysql_error($db)); 
while ($rowservice = mysql_fetch_array($rsService)){
	$serviceList .=  "<tr><td>".$i."</td><td>&nbsp;&nbsp;".$rowservice['product']."</td><td>".$rowservice['quantity']."</td><td>".$rowservice['rate']."</td><td>".$rowservice['tax_prst']."</td><td>".$rowservice['amount']."</td></tr>";
 	$i++;
}

?>
<?php 

$contentVal =	str_replace("tr_service_product_list",$table,$contentVal);

$contentVal =	str_replace("last_quotation_number",$q_no,$contentVal);
$contentVal =	str_replace("product_service_category",$product_s,$contentVal);
$contentVal =	str_replace("company_name",$lead_company,$contentVal);
$contentVal =	str_replace("contact_person",$person_name,$contentVal);
$contentVal =	str_replace("email_id_to",$email_to,$contentVal);
$contentVal =	str_replace("email_id_cc",$e_cc,$contentVal);
$contentVal =	str_replace("email_subject",$e_subject,$contentVal);
$contentVal =	str_replace("quotation_notes",$q_note,$contentVal);
$contentVal =	str_replace("lead_address",$address,$contentVal);
$contentVal =	str_replace("quotation_date",$cre_date,$contentVal);

echo $contentVal;
?>

<br><hr><br>
<?php 
$invoice_no1 = base64_encode($rst['sno']);
$company = base64_encode($_SESSION['company']);
?>
<table align="center" border="0" cellpadding="0" cellspacing="0" width="80%" class="width">
              <tr>
                <td class="style2" style="width:38%"><a href="quotation_pro_email.php?id=<?php echo $invoice_no1."&company=".$company; ?>">Send Email</a></td>
                <td class="style2" style="width:38%"><div align="center" class="style2"> <a class="style2 exclude" href="#" onclick="window.print();return false;">Print This Document</a></td>
                <td><a href="quotation_pro_pdf.php?id=<?php echo $rst['sno'] ?>" download="Quotation">Save as PDF</a></td>
				
                </tr>
            </table>
			
			</div>
			<div><hr margin:0px;></div>
</div>
</body>
</html>
<?php
}
	 ?>