<!DOCTYPE html>
<?php 
include_once('chklogin.php');
     if ($val==1)
     {
        $qry_currency = "select currency from company_info where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
$currency = $row_currency['currency']; 

              if(isset($_GET['submit']))
              {
                $aaa="and date between '".$_GET['ps_date']."' and '".$_GET['pe_date']."' and company='".$_SESSION['company']."'";
                $sdate=date_create($_GET['ps_date']);
                $edate=date_create($_GET['pe_date']);    
            }
	$qrytra2="select * from user where level='admin' and company='".$_SESSION['company']."'";
      $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
      $rst2 = mysql_fetch_array($rstr2);
		 
	
 $qrytrans1="select sum(amount) as income from profit_loss where acc_type='Income' $aaa";
      $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
	$rowtrans1 = mysql_fetch_array($rstrans1);
$income = $rowtrans1['income'];

$qrytrans2="select sum(amount) as oth_income from profit_loss where acc_type='Other Income' $aaa";
      $rstrans2 = mysql_query($qrytrans2, $db) or die (mysql_error($db));
	$rowtrans2 = mysql_fetch_array($rstrans2);
$oth_income = $rowtrans2['oth_income'];

$profit = $income + $oth_income;

$qrytrans3="select sum(amount) as expenses from profit_loss where acc_type='Expenses' $aaa";
      $rstrans3 = mysql_query($qrytrans3, $db) or die (mysql_error($db));
	$rowtrans3 = mysql_fetch_array($rstrans3);
$expenses = $rowtrans3['expenses'];

$qrytrans4="select sum(amount) as oth_expenses from profit_loss where acc_type='Other Expenses' $aaa";
      $rstrans4 = mysql_query($qrytrans4, $db) or die (mysql_error($db));
	$rowtrans4 = mysql_fetch_array($rstrans4);
$oth_expenses = $rowtrans4['oth_expenses'];


$qrytrans5="select sum(amount) as purchase from profit_loss where acc_type='Purchase' $aaa";
      $rstrans5 = mysql_query($qrytrans5, $db) or die (mysql_error($db));
	$rowtrans5 = mysql_fetch_array($rstrans5);
$purchase = $rowtrans5['purchase'];


$ttl_exp = $expenses + $oth_expenses;

$net_pro = $profit - $ttl_exp - $purchase;			



// Tax Calculation Starts
$qrytrans6="select type from user where level='admin' and company='".$_SESSION['company']."'";
      $rstrans6 = mysql_query($qrytrans6, $db) or die (mysql_error($db));
	$rowtrans6 = mysql_fetch_array($rstrans6);
	
	if($net_pro <= 0)
	{
			$tax = 0;
	}
	else{
	if($rowtrans6['type']=='Proprietary')
	{
		if($net_pro > 1000000)
		{
		$slab4 = ($net_pro - 1000000) * .3;
		$slab3 = 500000 * .2;
		$slab2 = 250000 * .1;
		}
		elseif($net_pro > 500000 && $net_pro <= 1000000)
		{
			$slab4 = 0;
			$slab3 = ($net_pro - 500000) * .2;
			$slab2 = 250000 * .1;
		}
		elseif($net_pro > 250000 && $net_pro <= 500000)
		{
			$slab4 = 0;
			$slab3 = 0;
			$slab2 = ($net_pro - 250000) * .1;
		}
		elseif($net_pro > 0 && $net_pro <= 250000)
		{
			$slab4 = 0;
			$slab3 = 0;
			$slab2 = 0;
		}
		$tax = $slab4 + $slab3 + $slab2;
		
	}
	else{
	$tax = $net_pro * .3;
	}	
	}	  
// Tax Calculation Ends	  
	 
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
        width: 595px;
        padding-right:auto !important;
	margin-right:auto !important;
	}
	
#page {
	
	margin:21px auto;
	height: 800px;
	width: 595px;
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
<body>

<div id="page" style="margin:40px auto 0px; height:auto; width:595px;">
    <b>M/S <?php echo $_SESSION['company']; ?></b><br />
<?php print_r($rst2['address']); ?><br />
<hr margin:0px;>
<div style="text-align: center;">
    <br><br><br><br>
    <b>Profit and Loss Statement from <?php echo date_format($sdate,'d-M-Y'); ?> to <?php echo date_format($edate,'d-M-Y');; ?></b>
<?php
echo "<table cellspacing=0px border=1 cellpadding=4px width=80% align=center style='border:1px solid lightgrey; margin:15px 10%; line-height:35px;'>";
			  
			   echo "<tr><td style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Revenue from Operations (Income)</td><th style='text-align:center'>".$currency." ".number_format($income,2)."</td></tr>";
			   echo "<tr><td style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Other Income</td><th style='text-align:center'>".$currency." ".number_format($oth_income,2)."</td></tr>";
			   echo "<tr><b><th style='text-align:left;'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;A. Gross Profit:</th><th style='text-align:center'>".$currency." ".number_format($profit,2)."</th></b></tr>";
			   
			   echo "<tr><td style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Purchase</td><th style='text-align:center'>".$currency." ".number_format($purchase,2)."</td></tr>";
			   echo "<tr><b><th style='text-align:left;'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;B. Total Purchase:</th><th style='text-align:center'>".$currency." ".number_format($purchase,2)."</th></b></tr>";
			   
			   echo "<tr><td style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Expenses</td><th style='text-align:center'>".$currency." ".number_format($expenses,2)."</td></tr>";
			   echo "<tr><td style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Other Expenses</td><th style='text-align:center'>".$currency." ".number_format($oth_expenses,2)."</td></tr>";
			   echo "<tr><b><th style='text-align:left;'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;C. Total Expenses:</th><th style='text-align:center'>".$currency." ".number_format($ttl_exp,2)."</th></b></tr>";
			   
			   
			   
			   echo "<tr><b><th style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Net Profit/Loss before Tax{A-(B+C)}:</th><th style='text-align:center'>".$currency." ".number_format($net_pro,2)."</th></b></tr>";
			  
			  
			 echo "<tr><b><th style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Current Tax:</th><th style='text-align:center'>".$currency." ".number_format($tax,2)."</th></b></tr>";

			echo "<tr><b><th style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Net Profit/Loss:</th><th style='text-align:center'>".$currency." ".number_format($net_pro-$tax,2)."</th></b></tr></table>";
		?>

<table align="center" border="0" cellpadding="0" cellspacing="0" width="20%" class="width">
              <tr>
               <td class="style2" style="width:100%"><div align="center" class="style2"> <a class="style2 exclude" href="#" onclick="window.print();return false;">Print This Document</a></td>
                <!--<td><a href="profit_pdf.php?id=<?php echo $rst['sno'] ?>" download="Profit-Loss">Save as PDF</a></td>-->
		</tr>
            </table>
			
			</div>
			<!--
			<div><hr margin:0px;><p style="float:right; font-size:10px;">Accounts Managed by Macrodel Unified SME Manager(USM)</p></div>
			-->
</body>
</html>
<?php
}
	 ?>