<!DOCTYPE html>
<?php 
include_once('chklogin.php');
     if ($val==1)
     {

		 
	$qrytra="select * from lead_quotepro where sno='".$_REQUEST['id']."' and company='".$_COOKIE['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $rst = mysql_fetch_array($rstr);
	  $lead_id = $rst['lead_id'];
	  
	  
	  
	  $qrytra2="select * from user where level='admin' and company='".$_COOKIE['company']."'";
      $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
      $rst2 = mysql_fetch_array($rstr2);
	  
	  $qrytra3="select * from lead_info where sno='".$lead_id."' and company='".$_COOKIE['company']."'";
      $rstr3 = mysql_query($qrytra3) or die (mysql_error($db));
      $rst3 = mysql_fetch_array($rstr3);
	  
	 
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
	height: auto;
        width: auto;
        padding-right:auto !important;
	margin-right:auto !important;
	}
	
#page {
	
	margin:21px 0px;
	height: 800px;
	width: 695px;
}
p {
	text-align:justify;
	
}
div {
	text-align:justify;
	
}
.style2 {font-family: Arial, Helvetica, sans-serif; font-size: 12px; font-weight: bold; text-decoration:none; }


</style>



</head>
<body style="margin-left:20px;">
    <div style="width:695px; margin:auto;">
<div id="page" style="border:1px solid black; margin:40px 0px 0px; height:841px; width:695px;">
<div style="padding-left:20px; padding-top:20px;">
<img src="../images/logo<?php echo $rst2['sno'] ?>.jpg" height="75px">
</div>
<br><br>
<p style="padding-left:8px; font-size:16px; margin-top:100px;">

<h1 style="text-align:center;font-size:30px;"><U><b><?php echo $rst['category'] ?></b></U></h1>
<h2 style="text-align:center; margin-top:50px;font-size:25px;"><b>To: <?php print_r($rst3['lead_company']); ?></b></h2>
<h3 style="text-align:center; margin-top:50px;font-size:20px;"><b>By: <?php echo $_COOKIE['company'] ?></b></h3>


<h3 style="text-align:center; font-size:16px;">Email-Id: 
<?php echo isset($rst2['email']) ? $rst2['email'] : ''; ?></h3>


<h3 style="text-align:center;font-size:16px;">Mobile No: 
<?php echo isset($rst2['mobile']) ? $rst2['mobile'] : ''; ?></h3>

<h3 style="text-align:center; font-size:16px;">Name: 
<?php echo isset($rst2['name']) ? $rst2['name'] : ''; ?></h3>


<table style="width:695px; font-size:16px; margin-top:30px; text-align:center;">
<tr>
<td style="width:149px; height:50px;"><b>Quotation No. #:<?php print_r($rst['q_no']); ?></b></td>
</tr>

<tr>
<td style="width:149px;">
<b>Created on: <?php echo date("d/m/Y"); ?></b></td>

</tr>
</table>
</p>
</div>
<br><br>

<div id="page" style="margin:40px 0px 0px; height:auto; width:695px;">
<div style="padding-left:20px; padding-top:20px;">
<img src="../images/logo<?php echo $rst2['sno'] ?>.jpg" height="75px">
</div>
<?php
if($rst['chk_cat']=='yes')
{
	?>
<div>
<div style="background-color:white; font-family:verdana; font-size:13px; padding:20px;">
<h4 style="text-align:left; font-size:16px; margin-bottom:0px;"><b><?php echo $rst['category'] ?></b></h4><br>
<?php 
$qrycat="select * from pr_category where name='".$rst['category']."' and company='".$_COOKIE['company']."'";
      $rscat = mysql_query($qrycat, $db) or die (mysql_error($db));
	  $rowcat = mysql_fetch_array($rscat);
echo $rowcat['remark'];
 ?>
</div>
</div>
<br />
<?php } ?>


<div>



<?php
if($rst['chk_ser']=='yes')
{
	
$i=1;
$qryser="select distinct product from lead_quotepro_trans where q_id='".$_REQUEST['id']."' and company='".$_COOKIE['company']."' order by sno";
      $rsser = mysql_query($qryser, $db) or die (mysql_error($db));
	  
	  while ($rowser = mysql_fetch_array($rsser))
{
	if($rst3['product_ss']=='Service')
	{
	$qryser1="select * from services where service='".$rowser['product']."' and company='".$_COOKIE['company']."'";
      $rsser1 = mysql_query($qryser1, $db) or die (mysql_error($db));
	  $rowser1 = mysql_fetch_array($rsser1);
echo"<div style='background-color:white; font-family:verdana; font-size:13px; padding:20px;white-space: -moz-pre-wrap !important;  /* Mozilla, since 1999 */
    white-space: -pre-wrap;      /* Opera 4-6 */
    white-space: -o-pre-wrap;    /* Opera 7 */
    white-space: pre-wrap;       /* css-3 */
    word-wrap: break-word;       /* Internet Explorer 5.5+ */
    white-space: -webkit-pre-wrap; /* Newer versions of Chrome/Safari*/
    word-break: break-all; '><h4 style='font-size:16px;'><b>".$rowser['product']."</b></h4>".$rowser1['feature']."</div><br>";
	}
	elseif($rst3['product_ss']=='Product')
	{
		$qryser1="select * from products where product='".$rowser['product']."' and company='".$_COOKIE['company']."'";
      $rsser1 = mysql_query($qryser1, $db) or die (mysql_error($db));
	  $rowser1 = mysql_fetch_array($rsser1);
echo"<div style='background-color:white; font-family:verdana; font-size:13px; padding:20px;white-space: -moz-pre-wrap !important;  /* Mozilla, since 1999 */
    white-space: -pre-wrap;      /* Opera 4-6 */
    white-space: -o-pre-wrap;    /* Opera 7 */
    white-space: pre-wrap;       /* css-3 */
    word-wrap: break-word;       /* Internet Explorer 5.5+ */
    white-space: -webkit-pre-wrap; /* Newer versions of Chrome/Safari*/
    word-break: break-all; '><h4 style='font-size:16px;'><b>".$rowser['product']."</b></h4>".$rowser1['feature']."</div><br>";
	}
 $i++;   
}
	
}
?>

<?php

$i=1;

 $qrycus="select * from lead_quotecus where q_no='".$_REQUEST['id']."' and company='".$_COOKIE['company']."' order by sno";
      $rscus = mysql_query($qrycus, $db) or die (mysql_error($db));
	  
	  while ($rowcus = mysql_fetch_array($rscus))
{
	
echo"<pre style='padding:0px; border:0px; white-space: -moz-pre-wrap !important;  /* Mozilla, since 1999 */
    white-space: -pre-wrap;      /* Opera 4-6 */
    white-space: -o-pre-wrap;    /* Opera 7 */
    white-space: pre-wrap;       /* css-3 */
    word-wrap: break-word;       /* Internet Explorer 5.5+ */
    white-space: -webkit-pre-wrap; /* Newer versions of Chrome/Safari*/
    word-break: break-all; '><div style='background-color:white; font-family:verdana; font-size:13px; padding:20px;'><h4 style='font-size:16px;'><b>".$rowcus['heading']."</b></h4>".$rowcus['content']."</div></pre>";
 $i++;   
}


?>

<?php
if($rst['chk_com']=='yes')
{?>
<div style="background-color:white; padding-bottom:10px;">
<table style="background-color:white; width:661px; margin-left:16px;">
<tr><th colspan="7" style="height:30px; margin-left:20px;"><h4 style="text-align:left; font-size:16px; font-family:verdana;"><b>Commercials:</b></h4></th></tr></table>

<table border=1 style="background-color:white; border:1px solid #F2F2F2; width:661px; margin-left:16px;">
<tr><th colspan="3" style="text-align:center; width:25%; border:1px solid #F2F2F2;">Particulars</th><th style="text-align:center; width:28%; border:1px solid #F2F2F2;">Description</th><th style="text-align:center; border:1px solid #F2F2F2;">Price(INR)</th><th style="text-align:center; border:1px solid #F2F2F2;">GST %</th><th style="text-align:center; border:1px solid #F2F2F2;">Amount(INR)</th></tr>
<?php

$i=1;
$tot_price=0;
$tot_gst=0;
$tot_amount=0;

$qrytrans="select * from lead_quotepro_trans where q_id='".$_REQUEST['id']."' and company='".$_COOKIE['company']."' order by sno";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
	  
	  while ($rowtrans = mysql_fetch_array($rstrans))
{ ?>
<tr>
	<td style="text-align:center; border:1px solid #F2F2F2;">
		<?=$i;?>
	</td>

	<td colspan=2 style="text-align:left; border:1px solid #F2F2F2;">
		&nbsp;&nbsp;<?=$rowtrans['product'];?>
	</td>

	<td style="text-align:center; border:1px solid #F2F2F2;">
		<?=$rowtrans['description'];?>
	</td>

	<td style="text-align:center; border:1px solid #F2F2F2;">
		<?=$rowtrans['price'];?>
		<?php $tot_price += $rowtrans['price']; ?>
	</td>

	<td style="text-align:center; border:1px solid #F2F2F2;">
		<?=$rowtrans['tax_prst'];?>
		<?php $tot_gst += $rowtrans['tax_prst']; ?>
	</td>

	<td style="text-align:center; border:1px solid #F2F2F2;">
		<?=$rowtrans['amount'];?>
		<?php $tot_amount += $rowtrans['amount']; ?>
	</td>

	</tr>
<?php
 $i++;   
}  
?>
	<tr>
		<td colspan="4" class="text-right">Total &nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td class="text-center"><?=$tot_price;?></td>
		<td class="text-center">-<?php //$tot_gst;?></td>
		<td class="text-center"><?=$tot_amount;?></td>
	</tr>
  
</table>
</div>
<br>   
<?php } ?>

<?php
if($rst['chk_quo']=='yes'){
	?>
<div style="margin-top:20px;">
<pre style="padding:0px; border:0px;white-space: pre-wrap;background-color:white;"><div style="background-color:white; font-family:verdana; font-size:13px; padding:0px 20px 10px;">
<b>Terms & Conditions:</b>
<?php print_r($rst['q_note']); ?>
</div></pre>

</div>
<?php } ?>
</div>
<br>
<div>
<p style="text-align:center;"><?php echo $_COOKIE['company'] ?><br />
<?php print_r($rst2['address']); ?><br />
Ph- <?php print_r($rst2['inv_cnt']); ?>, Email- <?php print_r($rst2['inv_mail']); ?><br />
</p>
</div>
<?php 
$invoice_no1 = base64_encode($rst['sno']);
$company = base64_encode($_SESSION['company']);

?>
<table align="center" border="0" cellpadding="0" cellspacing="0" width="80%" class="width">
              <tr>
                   <td class="style2" style="width:38%"><a href="quotation_cus_email.php?id=<?php echo $invoice_no1."&company=".$company; ?>">Send Email</a></td>
                <!--<td class="style2" style="width:38%"><a href="quotation_cus_email.php?id=<?php echo $rst['sno'] ?>">Send Email</a></td>-->
                <td class="style2" style="width:38%"><div align="center" class="style2"> <a class="style2 exclude" href="#" onclick="window.print();return false;">Print This Document</a></td>
                <td><a href="quotation_cus_pdf.php?id=<?php echo $rst['sno'] ?>" download="Quotation">Save as PDF</a></td>
				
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