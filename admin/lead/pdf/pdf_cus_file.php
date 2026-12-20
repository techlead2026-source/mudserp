<!DOCTYPE html>
<?php  $web_url="https://".$_SERVER['HTTP_HOST'];
   $invoice_no=$_REQUEST['nid'];
  $company=$_REQUEST['company'];
 $invoice_no = base64_decode($invoice_no, TRUE);
 $company = base64_decode($company, TRUE);
		 
	$qrytra="select * from lead_quotepro where sno='".$invoice_no."' and company='".$company."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $rst = mysql_fetch_array($rstr);
	  $lead_id = $rst['lead_id'];
	  
	  
	  
	  $qrytra2="select * from user where level='admin' and company='".$company."'";
      $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
      $rst2 = mysql_fetch_array($rstr2);
	  
	  $qrytra3="select * from lead_info where sno='".$lead_id."' and company='".$company."'";
      $rstr3 = mysql_query($qrytra3) or die (mysql_error($db));
      $rst3 = mysql_fetch_array($rstr3);
	$l_url = str_replace("../", "", $rst2['logo']); 
  $lo_url= $web_url."/admin/".$l_url; 
	 
?>
<html>
 <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <!-- Ionicons -->
    <!--<link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">-->
    <!-- Theme style -->
    <!--<link rel="stylesheet" href="dist/css/AdminLTE.min.css">-->
     <?php $page_url = "https://".$_SERVER['HTTP_HOST']."/admin"; ?>
    <link rel="stylesheet" href="<?php echo $page_url; ?>/dist/css/AdminLTE.min.css">
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,600' rel='stylesheet' type='text/css'>
    <!-- <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/bootstrap/latest/css/bootstrap.css" />-->
   <!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
	<!-- Bootstrap 3.3.5 -->
    <link rel="stylesheet" href="../../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../dist/css/skins/_all-skins.min.css">
    <!--<link rel="stylesheet" type="text/css" href="../css/style.css">-->
      <link rel="stylesheet" type="text/css" href="<?php echo $page_url; ?>/css/style.css">
    <!--<link rel="stylesheet" type="text/css" href="css/responsive.css">-->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.2/jquery.min.js"></script>
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
	
	<link href="../../datepicker/jquery.datepick.css" rel="stylesheet">
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<script src="../../js/toword.js" type="text/javascript"></script>
<link href="../../css/print.css" rel="stylesheet" type="text/css" media="print" /> 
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
<img src="<?php echo $lo_url ?>" height="75px">
</div>
<br><br>
<p style="padding-left:8px; font-size:16px; margin-top:100px;">

<h1 style="text-align:center;font-size:30px;"><U><b><?php echo $rst['category'] ?></b></U></h1>
<h2 style="text-align:center; margin-top:50px;font-size:25px;"><b>To: <?php print_r($rst3['lead_company']); ?></b></h2>
<h3 style="text-align:center; margin-top:50px;font-size:20px;"><b>By: <?php echo $company ?></b></h3>


<table style="width:695px; font-size:16px; margin-top:50px; text-align:center;"><tr>
<td style="width:149px; height:50px;">
<b>Quotation No. #:<?php print_r($rst['q_no']); ?></b></td></tr>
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
<img src="<?php echo $lo_url ?>" height="75px">
</div>
<?php
if($rst['chk_cat']=='yes')
{
	?>
<div>
<div style="background-color:white; font-family:verdana; font-size:13px; padding:20px;">
<h4 style="text-align:left; font-size:16px; margin-bottom:0px;"><b><?php echo $rst['category'] ?></b></h4><br>
<?php 
$qrycat="select * from pr_category where name='".$rst['category']."' and company='".$company."'";
      $rscat = mysql_query($qrycat, $db) or die (mysql_error($db));
	  $rowcat = mysql_fetch_array($rscat);
echo $rowcat['remark'];
 ?>
</div>
</div>
<br />
<?php } ?>


<div>
<div style="background-color:white; padding-bottom:10px;">
<?php
if($rst['chk_com']=='yes')
{
	?>
<table style="background-color:white; width:661px; margin-left:16px;">
<tr><th colspan="7" style="height:30px; margin-left:20px;"><h4 style="text-align:left; font-size:16px; font-family:verdana; margin-bottom:0px;"><b>Commercials</b></h4></th></tr></table>
<table border=1 style="background-color:white; border:1px solid #F2F2F2; width:661px; margin-left:16px;">
<tr><th colspan="3" style="text-align:center; width:25%; border:1px solid #F2F2F2;">Particulars</th><th style="text-align:center; width:28%; border:1px solid #F2F2F2;">Description</th><th style="text-align:center; border:1px solid #F2F2F2;">Price(INR)</th><th style="text-align:center; border:1px solid #F2F2F2;">GST %</th><th style="text-align:center; border:1px solid #F2F2F2;">Amount(INR)</th></tr>
<?php

$i=1;

$qrytrans="select * from lead_quotepro_trans where q_id='".$invoice_no."' and company='".$company."' order by sno";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
	  
	  while ($rowtrans = mysql_fetch_array($rstrans))
{
echo"<tr><td style='text-align:center; border:1px solid #F2F2F2;'>".$i."</td><td colspan=2 style='text-align:left; border:1px solid #F2F2F2;'>&nbsp;&nbsp;".$rowtrans['product']."</td><td style='text-align:center; border:1px solid #F2F2F2;'>".$rowtrans['description']."</td><td style='text-align:center; border:1px solid #F2F2F2;'>".$rowtrans['price']."</td><td style='text-align:center; border:1px solid #F2F2F2;'>".$rowtrans['tax_prst']."</td><td style='text-align:center; border:1px solid #F2F2F2;'>".$rowtrans['amount']."</td></tr>";
 $i++;   
}
?>

</table>
</div>
<br>
<?php } ?>

<?php
if($rst['chk_ser']=='yes')
{
	
$i=1;
$qryser="select distinct product from lead_quotepro_trans where q_id='".$invoice_no."' and company='".$company."' order by sno";
      $rsser = mysql_query($qryser, $db) or die (mysql_error($db));
	  
	  while ($rowser = mysql_fetch_array($rsser))
{
	if($rst3['product_ss']=='Service')
	{
	$qryser1="select * from services where service='".$rowser['product']."' and company='".$company."'";
      $rsser1 = mysql_query($qryser1, $db) or die (mysql_error($db));
	  $rowser1 = mysql_fetch_array($rsser1);
echo"<div style='background-color:white; font-family:verdana; font-size:13px; padding:20px;'><h4 style='font-size:16px;'><b>".$rowser['product']."</b></h4>".$rowser1['feature']."</div><br>";
	}
	elseif($rst3['product_ss']=='Product')
	{
		$qryser1="select * from products where product='".$rowser['product']."' and company='".$company."'";
      $rsser1 = mysql_query($qryser1, $db) or die (mysql_error($db));
	  $rowser1 = mysql_fetch_array($rsser1);
echo"<div style='background-color:white; font-family:verdana; font-size:13px; padding:20px;'><h4 style='font-size:16px;'><b>".$rowser['product']."</b></h4>".$rowser1['feature']."</div><br>";
	}
 $i++;   
}
	
}
?>

<?php

$i=1;

$qrycus="select * from lead_quotecus where q_no='".$invoice_no."' and company='".$company."' order by sno";
      $rscus = mysql_query($qrycus, $db) or die (mysql_error($db));
	  
	  while ($rowcus = mysql_fetch_array($rscus))
{
	
echo"<pre style='padding:0px; border:0px;'><div style='background-color:white; font-family:verdana; font-size:13px; padding:20px;'><h4 style='font-size:16px;'><b>".$rowcus['heading']."</b></h4>".$rowcus['content']."</div></pre>";
 $i++;   
}


?>

<?php
if($rst['chk_quo']=='yes')
{
	?>
<div style="margin-top:20px;">
<pre style="padding:0px; border:0px;white-space: pre-wrap;background-color:white;"><div style="background-color:white; font-family:verdana; font-size:13px; padding:0px 20px 10px;">
<b>Note:</b>
<?php print_r($rst['q_note']); ?>
</div></pre>

</div>
<?php } ?>
</div>
<br>
<div>
<p style="text-align:center;"><?php echo $company ?><br />
<?php print_r($rst2['address']); ?><br />
Ph- <?php print_r($rst2['inv_cnt']); ?>, Email- <?php print_r($rst2['inv_mail']); ?><br />
</p>
</div>
 
			
			</div>
			<div><hr margin:0px;></div>
</div>
</body>
</html> 