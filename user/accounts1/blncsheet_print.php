<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	  $qrytra="select * from services where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db)); 
      $ser='';
	  while($rst = mysql_fetch_assoc($rstr))
      {
          $ser.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
	  }
	  
	  $qrytra="select * from bank where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank='';
	  
      while($rst = mysql_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';		  
      }
	
	//+++++++++++++++ CURRENCY ++++++++++++++++++++++++++++
		$qry_currency = "select currency from company_info where company_id='".$_SESSION['company_id']."'";
		$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
		$row_currency = mysql_fetch_assoc($rs_currency);
		$currency = $row_currency['currency']; 
	//+++++++++++++++++++++++++++++++++++++++++++++++++++++
	 ?>
<html lang="en">
  <head>
    <?php include_once('head.php'); ?>
	<script>
function sum() {
            var txtFirstNumberValue = document.getElementById('s_year').value;
            
            var result = parseFloat(txtFirstNumberValue) + 1;
            if (!isNaN(result)) {
                document.getElementById('e_year').value = result;
            }
        }
</script>
<style>
body{padding:0px;}
table{padding:0px; width:75%; }

</style>


  </head>
  <body>
		<?php
		
		if(isset($_POST['submit']))
              {
				  
				  $yr = $_POST['e_year'];
				  $e_date = $yr."-03-31";
				  $pyr = $_POST['s_year'];
				  $s_date = $pyr."-04-01";
				  
				  $yr_p = $_POST['e_year']-1;
				  $e_date_p = $yr_p."-03-31";
				  $pyr_p = $_POST['s_year']-1;
				  $s_date_p = $pyr_p."-04-01";
					
                  $aaa="and date between '".$s_date."' and '".$e_date."' and company='".$_SESSION['company']."'";
                  $bbb="and date between '".$s_date_p."' and '".$e_date_p."' and company='".$_SESSION['company']."'";
              }
			  else
			  {
				  
	 $yr1 = date("Y");
	 $month = date("m");
	 
	 if($month <= 3)
	 {
	 $pyr = $yr1 -1;
	 $yr = $pyr+1;
	 
	 $yr_p = $pyr-1;
	 $pyr_p = $yr-1;
	 }
	elseif($month > 3)
	{
	$pyr = $yr1;
	$yr = $pyr +1;
	
	$yr_p = $pyr;
	 $pyr_p = $yr1-1;
	}
	$e_date = $yr."-03-31";
	$s_date = $pyr."-04-01";
	$e_date_p = $yr_p."-03-31";
	$s_date_p = $pyr_p."-04-01";
	
	
	
	
				$aaa="and date between '".$s_date."' and '".$e_date."' and company='".$_SESSION['company']."'";
				$bbb="and date between '".$s_date_p."' and '".$e_date_p."' and company='".$_SESSION['company']."'";
			  }
			  
		?>  

<div class="container" style="margin-top:10px;">		
<?php
echo "<br  />";
echo "<table cellspacing=0px cellpadding=2px  width=80% align=center style=' line-height:28px;margin:0px 20px;font-size:16px;'>";	
echo "<tr style='margin:0px;'><td colspan='2' style='text-align:left;  width:20%; padding:0px auto; margin:0px;'> <b>Balance Sheet</b></td>";
echo "						  <td colspan='2' style='text-align:right; width:80%; padding:0px auto; margin:0px;'><i>Financial Year ".$pyr." - ".$yr." </i>( ".$_SESSION['company']." )</td>	</tr></table>";
echo "<br  />";
echo "<table cellspacing=0px border=1 cellpadding=2px width=80% align=center style='border:1px solid lightgrey;  line-height:30px; margin:0px 20px;font-size:16px;'>";

echo "<tr><td style='text-align:left; '><b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Assets</b></td><th style='text-align:center'>Amount (In ".$currency.")</td></tr>";
echo "<tr><td style='text-align:left'><b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Current Assets</b></td><th style='text-align:center'></td></tr>";
$qrycast = 	"select distinct acc_name from profit_loss where (acc_type='Current Assets' or acc_type='Bank' or acc_type='Cash in hand') $aaa";
$rscast = mysql_query($qrycast, $db) or die(mysql_error($db));

$qrytrans12="select sum(od) as debtors from sales where p_date between '".$s_date."' and '".$e_date."' and company='".$_SESSION['company']."'";
      $rstrans12 = mysql_query($qrytrans12, $db) or die (mysql_error($db));
	$rowtrans12 = mysql_fetch_array($rstrans12);
$debtors = $rowtrans12['debtors'];

$qry_dbtr="select sum(amount) as credit, sum(debit) as debit from profit_loss where acc_name='Trade Receivable (Debtors)' $aaa";
$rs_dbtr = mysql_query($qry_dbtr, $db) or die (mysql_error($db));
	$row_dbtr = mysql_fetch_array($rs_dbtr);
$debtors += $row_dbtr['credit']-$row_dbtr['debit'];

echo "<tr><td style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Trade Receivable (Debtors)</td><th style='text-align:center'>".$currency." ".number_format($debtors,2)."</td></tr>";

$tcast=0;
while($rowcast = mysql_fetch_array($rscast))		  
{			  
 $qrytrans1="select sum(amount) as credit, sum(debit) as debit from profit_loss where acc_name='".$rowcast['acc_name']."' and acc_name<>'Trade Receivable (Debtors)' $aaa";
      $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
	$rowtrans1 = mysql_fetch_array($rstrans1);
$cast = $rowtrans1['credit'] - $rowtrans1['debit'];
$tcast += $cast;
//echo $rowcast['acc_name'] ."".$cast;
if($rowcast['acc_name']=='Trade Receivable (Debtors)')
{
 //no need to display, already counted in debtor   
}
else{
echo "<tr><td style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ".$rowcast['acc_name']."</td><th style='text-align:center'>".$currency." ".number_format($cast,2)."</td></tr>";
}

}
$tcast = $tcast+$debtors;
echo "<tr><td style='text-align:left'><b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Total Current Assets</b></td><th style='text-align:center'>".$currency." ".number_format($tcast,2)."</td></tr>";

echo "<tr><td style='text-align:left'><b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Non-Current Assets</b></td><th style='text-align:center'></td></tr>";
$qryncast = "select distinct acc_name from profit_loss where (acc_type='Non-Current Assets' or acc_type='Fixed Assets') $aaa";
$rsncast = mysql_query($qryncast, $db) or die(mysql_error($db));
$tncast=0;
while($rowncast = mysql_fetch_array($rsncast))		  
{			  
 $qrytrans2="select sum(amount) as credit, sum(debit) as debit from profit_loss where acc_name='".$rowncast['acc_name']."' $aaa";
      $rstrans2 = mysql_query($qrytrans2, $db) or die (mysql_error($db));
	$rowtrans2 = mysql_fetch_array($rstrans2);
$ncast = $rowtrans2['credit'] - $rowtrans2['debit'];
$tncast += $ncast;
//echo $rowcast['acc_name'] ."".$cast;
echo "<tr><td style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ".$rowncast['acc_name']."</td><th style='text-align:center'>".$currency." ".number_format($ncast,2)."</td></tr>";
}
echo "<tr><td style='text-align:left'><b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Total Non-Current Assets</b></td><th style='text-align:center'>".$currency." ".number_format($tncast,2)."</td></tr>";


//investment calculation
//by Deepak Jangir on 25-Aug-2015
echo "<tr><td style='text-align:left'><b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Investment</b></td><th style='text-align:center'></td></tr>";
$qry_invest = "select distinct acc_name from profit_loss where (acc_type='Investment') $aaa";
$rs_invest = mysql_query($qry_invest, $db) or die(mysql_error($db));
$tinvest=0;
while($row_invest = mysql_fetch_array($rs_invest))		  
{			  
 $qry_invest2="select sum(amount) as credit, sum(debit) as debit from profit_loss where acc_name='".$row_invest['acc_name']."' $aaa";
      $rs_invest2 = mysql_query($qry_invest2, $db) or die (mysql_error($db));
	$row_invest2 = mysql_fetch_array($rs_invest2);
$invest = $row_invest2['credit'] - $row_invest2['debit'];
$tinvest += $invest;
echo "<tr><td style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ".$row_invest['acc_name']."</td><th style='text-align:center'>".$currency." ".number_format($invest,2)."</td></tr>";
}
echo "<tr><td style='text-align:left'><b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Total Investment</b></td><th style='text-align:center'>".$currency." ".number_format($tinvest,2)."</td></tr>";



//total Assets and investment Calculation
//by Deepak Jangir on 25-Aug-2015
$tast = $tcast + $tncast + $tinvest;

echo "<tr style='background-color:#F2F2F2;'><td style='text-align:left'><b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Total Assets & Investment</b></td><th style='text-align:center'>".$currency." ".number_format($tast,2)."</td></tr>";

echo "<tr style='height:20px;'><td></td></tr>";

//******* Equity and Liabilities Starts

//reserve and surplus calculation starts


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

$surplus = $profit - $ttl_exp - $purchase;	
//reserve and surplus calculation ends

// Tax Calculation Starts
$qrytrans6="select type from user where level='admin' and company='".$_SESSION['company']."'";
      $rstrans6 = mysql_query($qrytrans6, $db) or die (mysql_error($db));
	$rowtrans6 = mysql_fetch_array($rstrans6);
	
	if($surplus <= 0)
	{
			$tax = 0;
	}
	else{
	if($rowtrans6['type']=='Proprietary')
	{
		if($surplus > 1000000)
		{
		$slab4 = ($surplus - 1000000) * .3;
		$slab3 = 500000 * .2;
		$slab2 = 250000 * .1;
		}
		elseif($surplus > 500000 && $surplus <= 1000000)
		{
			$slab4 = 0;
			$slab3 = ($surplus - 500000) * .2;
			$slab2 = 250000 * .1;
		}
		elseif($surplus > 250000 && $surplus <= 500000)
		{
			$slab4 = 0;
			$slab3 = 0;
			$slab2 = ($surplus - 250000) * .1;
		}
		elseif($surplus > 0 && $surplus <= 250000)
		{
			$slab4 = 0;
			$slab3 = 0;
			$slab2 = 0;
		}
		$tax = $slab4 + $slab3 + $slab2;
		
	}
	else{
	$tax = $surplus * .3;
	}	
	}	  
// Tax Calculation Ends

echo "<tr><td style='text-align:left; font-size:16px;'><b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Equity and Liabilities</b></td><th style='text-align:center'></td></tr>";

echo "<tr><td style='text-align:left'><b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Equity</b></td><th style='text-align:center'></td></tr>";
$qryeqt = 	"select distinct acc_name from profit_loss where acc_type='Equity' $aaa";
$rseqt = mysql_query($qryeqt, $db) or die(mysql_error($db));
		  
echo "<tr><td style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Reserve and Surplus</td><th style='text-align:center'>".$currency." ".number_format($surplus-$tax,2)."</td></tr>";

$teqt=0;
while($roweqt = mysql_fetch_array($rseqt))		  
{			  
 $qrytrans5="select sum(amount) as credit, sum(debit) as debit from profit_loss where acc_name='".$roweqt['acc_name']."' $aaa";
      $rstrans5 = mysql_query($qrytrans5, $db) or die (mysql_error($db));
	$rowtrans5 = mysql_fetch_array($rstrans5);
$eqt = $rowtrans5['credit'] - $rowtrans5['debit'];
$teqt += $eqt;
//echo $rowcast['acc_name'] ."".$cast;
echo "<tr><td style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ".$roweqt['acc_name']."</td><th style='text-align:center'>".$currency." ".number_format($eqt,2)."</td></tr>";
}
$teqt = $teqt + $surplus - $tax;
echo "<tr><td style='text-align:left'><b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Total Equity</b></td><th style='text-align:center'>".$currency." ".number_format($teqt,2)."</td></tr>";


//******Loan Fund Calculation start
//Added by Deepak Jangir on 26-Aug-2015
echo "<tr><td style='text-align:left'><b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Loan Fund</b></td><th style='text-align:center'></td></tr>";
$qry_loan = "select distinct acc_name from profit_loss where acc_type='Loan Fund' $aaa";
$rs_loan = mysql_query($qry_loan, $db) or die(mysql_error($db));
$t_loan=0;
while($row_loan = mysql_fetch_array($rs_loan))		  
{			  
 $qry_loan1="select sum(amount) as credit, sum(debit) as debit from profit_loss where acc_name='".$row_loan['acc_name']."' $aaa";
      $rs_loan1 = mysql_query($qry_loan1, $db) or die (mysql_error($db));
	$row_loan1 = mysql_fetch_array($rs_loan1);
$loan = $row_loan1['credit'] - $row_loan1['debit'];
$t_loan += $loan;
//echo $rowcast['acc_name'] ."".$cast;
echo "<tr><td style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ".$row_loan['acc_name']."</td><th style='text-align:center'>".$currency." ".number_format($loan,2)."</td></tr>";
}
echo "<tr><td style='text-align:left'><b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Total Loan Fund</b></td><th style='text-align:center'>".$currency." ".number_format($t_loan,2)."</td></tr>";
//*****Loan Fund Calculation end


echo "<tr><td style='text-align:left'><b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Current Liabilities</b></td><th style='text-align:center'></td></tr>";
$qrylib = 	"select distinct acc_name from profit_loss where acc_type='Current Liabilities' $aaa";
$rslib = mysql_query($qrylib, $db) or die(mysql_error($db));




//calculation for trade payable starts

$qrytrans12="select sum(od) as creditors from emp_expenses where date between '".$s_date."' and '".$e_date."' and company='".$_SESSION['company']."'";
      $rstrans12 = mysql_query($qrytrans12, $db) or die (mysql_error($db));
	$rowtrans12 = mysql_fetch_array($rstrans12);
$creditors_exp = $rowtrans12['creditors'];

$qrytrans123="select sum(od) as creditors from purchase where p_date between '".$s_date."' and '".$e_date."' and company='".$_SESSION['company']."'";
      $rstrans123 = mysql_query($qrytrans123, $db) or die (mysql_error($db));
	$rowtrans123 = mysql_fetch_array($rstrans123);
$creditors_pur = $rowtrans123['creditors'];

$qrytrans124="select sum(nsc) as salary,sum(pf) as pf,sum(tds) as tds,sum(esi) as esi,sum(payment) as salary_p,sum(pf_cre) as pf_p,sum(tds_cre) as tds_p,sum(esi_cre) as esi_p from salary where date between '".$s_date."' and '".$e_date."' and company='".$_SESSION['company']."'";
      $rstrans124 = mysql_query($qrytrans124, $db) or die (mysql_error($db));
	$rowtrans124 = mysql_fetch_array($rstrans124);
$creditors_sal = $rowtrans124['salary'] -$rowtrans124['salary_p'];

$creditors = $creditors_exp + $creditors_pur + $creditors_sal;

$qry_crtr="select sum(amount) as credit, sum(debit) as debit from profit_loss where acc_name='Trade Payable (Creditors)' $aaa";
$rs_crtr = mysql_query($qry_crtr, $db) or die (mysql_error($db));
	$row_crtr = mysql_fetch_array($rs_crtr);
$creditors += $row_crtr['credit']-$row_crtr['debit'];

//calculation for trade payable ends

echo "<tr><td style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Trade Payable(Creditors)</td><th style='text-align:center'>".$currency." ".number_format($creditors,2)."</td></tr>";



echo "<tr><td style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Income Tax Payable</td><th style='text-align:center'>".$currency." ".number_format($tax,2)."</td></tr>";

$tlib=0;
while($rowlib = mysql_fetch_array($rslib))		  
{			  
 $qrytrans3="select sum(amount) as credit, sum(debit) as debit from profit_loss where acc_name='".$rowlib['acc_name']."' and acc_name<>'Trade Payable (Creditors)' $aaa";
      $rstrans3 = mysql_query($qrytrans3, $db) or die (mysql_error($db));
	$rowtrans3 = mysql_fetch_array($rstrans3);
$lib = $rowtrans3['credit'] - $rowtrans3['debit'];
$tlib += $lib;
//echo $rowcast['acc_name'] ."".$cast;
if($rowlib['acc_name']=='Trade Payable (Creditors)')
{
 //no need to display, already counted in creditor   
}
else{
echo "<tr><td style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ".$rowlib['acc_name']."</td><th style='text-align:center'>".$currency." ".number_format($lib,2)."</td></tr>";
}

}
$tlib = $tlib+$creditors+$tax;
echo "<tr><td style='text-align:left'><b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Total Current Liabilities</b></td><th style='text-align:center'>".$currency." ".number_format($tlib,2)."</td></tr>";

echo "<tr><td style='text-align:left'><b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Non-Current Liabilities</b></td><th style='text-align:center'></td></tr>";
$qrynlib = 	"select distinct acc_name from profit_loss where acc_type='Non Current Liabilities' $aaa";
$rsnlib = mysql_query($qrynlib, $db) or die(mysql_error($db));
$tnlib=0;
while($rownlib = mysql_fetch_array($rsnlib))		  
{			  
 $qrytrans4="select sum(amount) as credit, sum(debit) as debit from profit_loss where acc_name='".$rowncast['acc_name']."' $aaa";
      $rstrans4 = mysql_query($qrytrans4, $db) or die (mysql_error($db));
	$rowtrans4 = mysql_fetch_array($rstrans4);
$nlib = $rowtrans4['credit'] - $rowtrans4['debit'];
$tnlib += $nlib;
//echo $rowcast['acc_name'] ."".$cast;
echo "<tr><td style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ".$rownlib['acc_name']."</td><th style='text-align:center'>".$currency." ".number_format($nlib,2)."</td></tr>";
}
echo "<tr><td style='text-align:left'><b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Total Non-Current Liabilities</b></td><th style='text-align:center'>".$currency." ".number_format($tnlib,2)."</td></tr>";




echo "<tr style='background-color:#F2F2F2;'><td style='text-align:left'><b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Total Equity, Loan & Liabilities</b></td><th style='text-align:center'>".$currency." ".number_format($teqt+$tlib+$tnlib+$t_loan,2)."</td></tr>";

echo "</table>";

		?>

		<table align="center" border="0" cellpadding="0" cellspacing="0" width="20%" class="width" style="margin:0px 20px;">
            <tr>
               <td class="style2" style="width:100%"><div align="center" class="style2"> <a class="style2 exclude" href="#" onclick="window.print();return false;">Print This Document</a></div></td><!--<td><a href="profit_pdf.php?id=<?php echo $rst['sno'] ?>" download="Profit-Loss">Save as PDF</a></td>-->
			</tr>
        </table>

	</div>
  </body>
</html>
<?php
}
	 ?>



