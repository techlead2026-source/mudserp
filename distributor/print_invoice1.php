<!DOCTYPE html>
<?php 
include_once('chklogin.php');
     if ($val==1)
     {
$qry_currency = "select currency from company_info where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
$currency = $row_currency['currency'];   
		  $qrytra="select * from dis_invoice where invoice_no='".$_REQUEST['nid']."' and  dis_id = '".$_SESSION['user_id']."' and company_id='".$_SESSION['company_id']."'";
//	  $qrytra="select * from invoice where invoice_no='".$_REQUEST['nid']."' and invoice_to<>'CASH' and company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $rst = mysql_fetch_array($rstr);
	  $name = $rst['invoice_to'];
	  
	  $qrytra1="select * from customer where name='".$name."' and company='".$_SESSION['company']."'";
      $rstr1 = mysql_query($qrytra1) or die (mysql_error($db));
      $rst1 = mysql_fetch_array($rstr1);
      
        $qrytransv="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
        $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
        $rowre = mysql_fetch_assoc($rstransv);
                
       $select_distributor="SELECT * FROM distributors WHERE id='".$rowre['sno']."'"; 
//        $qrytra2="select * from user where level='admin' and company='".$_SESSION['company']."'";
        $rstr2 = mysql_query($select_distributor) or die (mysql_error($db));
        $rst2 = mysql_fetch_array($rstr2);
	  
	 
?>
<html>
<head>
<?php include_once('head.php'); ?>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<script src="../js/toword.js" type="text/javascript"></script>
<link href="../css/print.css" rel="stylesheet" type="text/css" media="print" />
<style type="text/css" media="screen">

body {
	margin-left: auto;
        margin-right: auto;
	height: 942px;
        width: auto;
	font-size:12px;
	padding-right:auto !important;
	margin-right:auto !important;
	}
	
.style2 {font-family: Arial, Helvetica, sans-serif; font-size: 11px; font-weight: bold; text-decoration:none; }


</style>

</head>
<body style="margin-left:45px;">
<div style="width:615px; margin:auto; border:1px solid grey; padding: 10px;">
<div>
<table style="width:593px;">
<tr>
<td style="width:296px; padding-left:8px; vertical-align: top;">
    <img src="images/logo<?php echo $rowre['sno'] ?>.jpg" style="max-height:64px; max-width:120px; " >
</td>
<td style="vertical-align: top; width:296px; padding-left:15px; border-left: 1px solid #dae6f0; ">
<?php 
if($rst2['add_loc']!='bottom')
{
?>
M/S <?php echo $_SESSION['company']; ?>
<pre style="border:0px; background-color:white; margin-top:-10px;margin-left:-10px;"><?php print_r($rst2['address']); ?></pre>
<?php } ?>

</td>
</tr>
</table>
</div>
    <hr style="margin:5px 0px;">

<?php 
if($rst['invoice_type']=='Product')
{
?>
<table>
<tr>
<td style="width:50px; float:left;margin:0px;"><b style="width:120px;">TIN : </b></td>

<td><?php echo $rst2['tin']; ?></td></tr>
 <tr><td style="width:50px; float:left;margin:0px;"><b style="width:120px;">CST : </b></td>

<td><?php echo $rst2['cst']; ?></td>
</tr>


</table>
    <hr style="margin:5px 0px;">
<table style="text-align:center; width: 593px; margin: 0px;"><tr><td><pre style="border:0px; margin:0px; background-color: white;"><?php echo $rst2['inv_head']; ?></pre></td></tr></table>
<hr style="margin:5px 0px;">
<?php
}
?>
<div>
<h3 style="text-align:center;"><U><b>INVOICE</b></U></h3>
</div>
<div>
<p style="background-color:#dae6f0; width:593px; padding-left:8px; border:1px solid #F2F2F2;">
<b>INVOICE # <?php print_r($rst['invoice_no']); ?><br /></b>
<table style="background-color:#dae6f0; border:1px solid #F2F2F2; width:593px;"><tr><td style="width:150px;">
<b>&nbsp;&nbsp;Invoice Date: </b></td><td style="width:150px;"><b><?php echo date("d/m/Y", strtotime($rst['s_date'])); ?></b></td>
<td style="width:120px; border-left: 1px solid #F2F2F2; padding-left: 10px;"><b>Purchase Order: </b></td><td><b><?php echo $rst['inv_orderno']; ?></b></td></tr>
<tr><td style="width:150px;">
<b>&nbsp;&nbsp;Due Date: </b></td><td style="width:150px;"><b><?php echo date("d/m/Y", strtotime($rst['due_date'])); ?></b></td>
<td style="width:120px; border-left: 1px solid #F2F2F2; padding-left: 10px;"><b>Ordered By: </b></td><td><b><?php echo $rst['order_by']; ?></b></td></tr></table>
</b></p>
</div>

<div style="margin-top:10px;">
<table style="background-color:#dae6f0; border:1px solid #F2F2F2; width:593px;">
<tr>
<td style="background-color:#dae6f0; width:295px; padding-left:8px;">
<b>Invoice To:</b><br />
M/S <?php echo $name; ?><br />
<?php echo $rst1['address']; ?>
</td>

<td style="background-color:#dae6f0; width:300px; padding-left:8px;  vertical-align:top;">
<?php 
//echo $rst['invoice_type']."kkr";
if($rst['invoice_type']=='Product')
{
?>
    <table style="border-left: 1px solid #F2F2F2;"><tr>
<td style="width:100px; float:left;margin:0px;  padding-left: 10px;"><b style="width:120px;">VAT No.</b></td>

<td><?php echo $rst2['vat']; ?></td></tr>
<tr>
<td style="width:100px; float:left;margin:0px;  padding-left: 10px;"><b style="width:120px;">TIN No.</b></td>

<td><?php echo $rst2['tin']; ?></td>
</tr>
<tr>

<td style="width:100px; float:left; margin:0px;  padding-left: 10px;"><b style="width:120px;">PAN No. </b></td>
<td><?php echo $rst2['pan']; ?></td></tr>

</table>
<?php
}
else {
?>
<table><tr>

<td style="width:120px; float:left; margin:0px;"><b style="width:120px;">PAN Card No. </b></td>
<td><?php echo $rst2['pan_no']; ?></td></tr>
<tr>
<td style="width:120px; float:left;margin:0px;"><b style="width:120px;">Service Tax No.</b></td>

<td><?php echo $rst2['s_tax']; ?></td></tr>
<tr>
<td style="width:120px; float:left;margin:0px;"><b style="width:120px;">TIN No.</b></td>

<td><?php echo $rst2['tin']; ?></td>
</tr>
</table>
<?php
}
?>
</td>
</tr>


</table>
</div>


<div style="margin-top:20px;">
<table border=1 style="background-color:#dae6f0; border:1px solid #F2F2F2; width:593px;">
<tr><th style="text-align:center; border:1px solid #F2F2F2;">S.N.</th><th colspan="2" style="text-align:center; border:1px solid #F2F2F2;">Particulars</th>
<?php
if($rst['invoice_type']=='Service')
{
	$colspan1=4;
	$colspan2=3;
        $colspan3=4;
        echo'<th style="text-align:center; border:1px solid #F2F2F2; width:35%;">Description</th>';
}
else
{
$colspan1=8;
$colspan2=6;
$colspan3=6;
echo'<th style="text-align:center; border:1px solid #F2F2F2;">Tax %</th><th style="text-align:center; border:1px solid #F2F2F2;">Unit Price</th><th style="text-align:center; border:1px solid #F2F2F2;">Quantity</th><th style="text-align:center; border:1px solid #F2F2F2;">Net Value</th><th style="text-align:center; border:1px solid #F2F2F2;">Tax Amt</th>';
}
?>
<th style="text-align:center; border:1px solid #F2F2F2;">Amount(<?php echo $currency; ?>)</th></tr>
<?php
$i=1;
   $qry_pre="select * from dis_invoice_trans where dis_invoice_id='".$rst['id']."'";
    $rs_pre=mysql_query($qry_pre,$db) or die(mysql_error($db));
    while($row_pre=mysql_fetch_array($rs_pre))
    {
        $total_amt1 = $row_pre['quantity'] * $row_pre['rate'];
        $total_amt +=$total_amt1;
        
        $dis_amt1 = ($total_amt1*$row_pre['discount_percent'])/100;
       $dis_amt +=$dis_amt1;
       
       $tax_amt1 = ($total_amt1*$row_pre['tax_percent'])/100;
       $tax_amt +=$tax_amt1;
       
       $net_pay = $total_amt+$tax_amt;
//       $net_pay = $total_amt+$tax_amt-$dis_amt;
       $net_pay1 = $total_amt1+$tax_amt1;
//       $net_pay1 = $total_amt1+$tax_amt1-$dis_amt1;
       
       $total1 = $net_pay1+$tax_amt1;
       $total = $net_pay+$tax_amt;
echo"<tr><td style='text-align:center; border:1px solid #F2F2F2; width:5%'>".$i."</td><td colspan=2 style='text-align:left; border:1px solid #F2F2F2;'>&nbsp;&nbsp;".$row_pre['Particulars']."</td>";
    if($rst['invoice_type']=='Service')
    {
    echo "<td style='text-align:center; border:1px solid #F2F2F2;'>".$row_pre['description']."</td><td style='text-align:center; border:1px solid #F2F2F2;'>".$total_amt1."</td></tr>";
    }
    else
    {
//        $total=$row_pre['tax_amt']+$row_pre['amt'];
    echo"<td style='text-align:center; border:1px solid #F2F2F2;'>".$row_pre['tax_percent']."</td><td style='text-align:center; border:1px solid #F2F2F2;'>".number_format($row_pre['rate'],2)."</td><td style='text-align:center; border:1px solid #F2F2F2;'>".$row_pre['quantity']."</td><td style='text-align:center; border:1px solid #F2F2F2;'>".$total_amt1."</td><td style='text-align:center; border:1px solid #F2F2F2;'>".$tax_amt1."</td><td style='text-align:center; border:1px solid #F2F2F2;'>".$net_pay1."</td></tr>";
    }

    $i++;
    }

if($rst['invoice_type']=='Service')
{
echo "<tr style='height:25px; font-size:12px; font-weight:bold;'><td colspan=$colspan3 style='background-color:#dae6f0; border:1px solid #F2F2F2; text-align:right; padding-right:10px;'>Total</td><td style='background-color:#dae6f0; border:1px solid #F2F2F2; text-align:center;'>".$total_amt."</td></tr>";  
}
else
{
echo "<tr style='height:25px; font-size:12px; font-weight:bold;'><td colspan=$colspan3 style='background-color:#dae6f0; border:1px solid #F2F2F2; text-align:right; padding-right:10px;'>Total</td><td style='background-color:#dae6f0; border:1px solid #F2F2F2; text-align:center;'>".$total_amt."</td><td style='background-color:#dae6f0; border:1px solid #F2F2F2; text-align:center;'>".$tax_amt."</td><td style='background-color:#dae6f0; border:1px solid #F2F2F2; text-align:center;'>".$net_pay."</td></tr>";   
}

?>


<?php 
//$qrytrans1="select sum(inv_dis) as inv_dis from sales where invoice='".$rst['invoice_no']."' and customer<>'CASH'  and company='".$_SESSION['company']."'";
//      $rstrans1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
//	  $rowtrans1 = mysql_fetch_array($rstrans1);
//if($rowtrans1['inv_dis']!=0)
//{
	?>
<tr><td colspan="<?php echo $colspan1; ?>" style="background-color:#dae6f0; border:1px solid #F2F2F2; text-align:right;">
Discount &nbsp;
</td>

<td style="background-color:#dae6f0; border:1px solid #F2F2F2; text-align:center;">
<?php echo $dis_amt; ?>
</td>
</tr>
<?php
//}
?>

<?php 
if($rst['invoice_type']=='Service')
{
?>
<tr><td colspan="<?php echo $colspan1; ?>" style="background-color:#dae6f0; border:1px solid #F2F2F2; text-align:right;">
VAT/S. Tax &nbsp;
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2; text-align:center;">
<?php echo $tax_amt; ?>
</td>
</tr>
<?php
}
?>

<tr><td colspan="<?php echo $colspan1; ?>" style="background-color:#dae6f0; border:1px solid #F2F2F2; text-align:right;">
<b>Grand Total &nbsp;</b>
</td>
<td style="background-color:#dae6f0; border:1px solid #F2F2F2; text-align:center;">
<b><?php echo $net_pay-$dis_amt; ?></b>
</td>
</tr>
</table>

<table border=1 style="background-color:#dae6f0; border:1px solid #F2F2F2; width:593px;">
<tr><td style="background-color:#dae6f0; border:1px solid #F2F2F2; padding-left:8px;">
<b>Amount in Words</b>
</td>
<td colspan="<?php echo $colspan2; ?>" style="background-color:#dae6f0; border:1px solid #F2F2F2;">
<i><?php echo $rst['inwords']; ?></i>
</td>
</tr>

<tr><td style="background-color:#dae6f0; border:1px solid #F2F2F2; padding-left:8px;">
<b>Payment Mode </b>
</td>
<td colspan="<?php echo $colspan2; ?>" style="background-color:#dae6f0; border:1px solid #F2F2F2;">
<i><?php echo $rst['mode']; ?></i>
</td>
</tr>

</table>

<div style="margin-top:20px;width:593px;">
<p style="width:595px;">
    
<pre style="background-color:#dae6f0; font-family:verdana; font-size:10px;">
<b>Note:</b>
<?php print_r($rst['inv_note']); ?>
</pre>

</p>
</div>
</div>
<div style="text-align:right;width:595px;">
<img src="images/stamp<?php echo $rowre['sno']; ?>.jpg" width="165px"  alt="">
</div>

<p style="text-align:center; margin-bottom:0px; font-size:11px;">

<?php 
if($rst2['add_loc']=='bottom')
{
?>
M/S <?php echo $_SESSION['company']; ?><br />
<?php print_r($rst2['address']); ?><br />
<?php } ?>


Ph- <?php print_r($rst2['inv_cnt']); ?>, Email- <?php print_r($rst2['inv_mail']); ?>
</p>


			<table align="center" border="0" cellpadding="0" cellspacing="0" width="50%" class="width" style="font-size:11px;">
              <tr>
                <td class="style2" style="width:38%"><a href="invoice_email.php?nid=<?php echo $rst['invoice_no'] ?>">Send Email</a></td>
                <td class="style2" style="width:38%"><div align="center" class="style2"> <a class="style2 exclude" href="#" onclick="window.print();">Print</a></div></td>
                <td class="style2"><a href="invoice_pdf.php?nid=<?php echo $rst['invoice_no'] ?>" download="Invoice">Save as PDF</a></td>
				
                </tr>
            </table>
			<!--
			<div><p style="margin-left:250px; font-size:10px;">Accounts Managed by Macrodel Unified SME Manager(USM)</p></div>
			-->
			</div>
</body>
</html>
<?php
}
	 ?>