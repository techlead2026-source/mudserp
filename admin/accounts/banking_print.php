<!DOCTYPE html>
<?php 
include_once('chklogin.php');
     if ($val==1)
     {
         
              if(isset($_GET['submit']))
              {
                $aaa="and date between '".$_GET['ps_date']."' and '".$_GET['pe_date']."' and name like '%".$_GET['userid']."%' and bank like '%". mysql_real_escape_string($_GET['bank'])."%' and t_type like '". mysql_real_escape_string($_GET['type'])."%' and c_id like '%".$_GET['tid']."%' and company='".$_SESSION['company']."'";
                $sdate=date_create($_GET['ps_date']);
                $edate=date_create($_GET['pe_date']);    
            }
	$qrytra2="select * from user where level='admin' and company='".$_SESSION['company']."'";
      $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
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
	height: auto;
        width: 700px;
        padding-right:auto !important;
	margin-right:auto !important;
       	}
	
#page {
	
	margin:21px auto;
	height: 800px;
	width: 700px;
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
<body style="margin-left:5px;">

<div id="page" style="margin:40px auto 0px; height:auto; width:700px;">
    <b>M/S <?php echo $_SESSION['company']; ?></b><br />
<?php print_r($rst2['address']); ?><br />
<hr margin:0px;>
<div style="text-align: center;">
    <br><br>
    <b>Bank Statement from <?php echo date_format($sdate,'d-M-Y'); ?> to <?php echo date_format($edate,'d-M-Y');; ?></b>
<?php
$qrytrans="select * from bank_trans where (credit <> 0 or debit <> 0 or tds <> 0) $aaa order by date ASC";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
      echo "<table cellspacing=0px cellpadding=4px width=100% align=center style='border:1px solid lightgrey; margin:15px 0; text-align:center;'><tr style='height:30px;'><b><th style='text-align:left'>T-id</th><th style='text-align:left'> &nbsp;&nbsp; T-Type.</th><th style='text-align:left'>Bank Name</th><th>Date</th><th style='text-align:left'>Mode</th><th style='text-align:left'>Cheque/Ref</th><th style='text-align:left'>Credit(Cr)</th><th style='text-align:left'>Debit(Dr)</th><th style='text-align:left'>Closing</th></b></tr>";
$i=1;
$o=0;
      while ($rowtrans = mysql_fetch_array($rstrans))
{
    echo "<tr";
      if($rowtrans['trans_id']!='0' && $rowtrans['debit']=='0.00')
	{
		
		$salesid="select sales_id from sales_trans where sno = '".$rowtrans['trans_id']."' and company='".$_SESSION['company']."'";
      $sales = mysql_query($salesid, $db) or die (mysql_error($db));
	$sale = mysql_fetch_array($sales);
		
		$tid=$sale['sales_id'];
		//$type='Sale';
	}
	elseif($rowtrans['trans_id']!='0' && $rowtrans['credit']=='0.00')
	{
		
		$purchaseid="select purchase_id from purchase_trans where sno = '".$rowtrans['trans_id']."' and company='".$_SESSION['company']."'";
      $purchase = mysql_query($purchaseid, $db) or die (mysql_error($db));
	$purc = mysql_fetch_array($purchase);
		
		$tid=$purc['purchase_id'];
		//$type='Purchase';
	}
	elseif($rowtrans['exp_id']!='0')
	{
		$tid=$rowtrans['exp_id'];
		//$type='Expense';
	}
	elseif($rowtrans['b_id']!='0')
	{
		$tid=$rowtrans['b_id'];
		//$type='Borrowing';
	}
	elseif($rowtrans['salary_id']!='0')
	{
		
		$salaryid="select sal_id from salary_trans where sno = '".$rowtrans['salary_id']."' and company='".$_SESSION['company']."'";
      $salary = mysql_query($salaryid, $db) or die (mysql_error($db));
	$salary = mysql_fetch_array($salary);
		$tid=$salary['sal_id'];
		//$type='Salary';
	}
	
    echo"><td style='text-align:left;'>".$rowtrans['c_id']."</td><td style='text-align:left;'> &nbsp;&nbsp; ".$rowtrans['t_type']."</td><td style='text-align:left;'>".$rowtrans['bank']."</td><td style='text-align:left;'>".date($rowtrans['date'])."</td><td style='text-align:left;'>".$rowtrans['p_mode']."</td><td style='text-align:left;'>".$rowtrans['draft']."</td>";
	?>
        <?php if($rowtrans['t_type'] == 'Sale-TDS'){ ?>
            <td><?=$rowtrans['tds'];?></td>
        <?php } else { ?>
            <td><?=$rowtrans['credit'];?></td>
        <?php } ?>
        <?php
        echo"<td>" .$rowtrans['debit']. "</td>";
        ?>
        <td>
            <?php 
            $credit_val = (int) $rowtrans['credit'];
            if($rowtrans['t_type'] == 'Sale-TDS'){
                $credit_val = (int) $rowtrans['tds'];
            } else {
                $credit_val = (int) $rowtrans['credit'];
            }
            $debit_val = (int) $rowtrans['debit'];
            $closing1 = ( $credit_val - $debit_val );
            echo $closing += $closing1;
            ?>
        </td>
        <?php
    echo "";
	    echo"</tr>";
    
    
    $i++;
}
echo '</table>';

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