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
                $aaa="p_date between '".$_GET['ps_date']."' and '".$_GET['pe_date']."' and customer like '%".$_GET['customer']."%' and company='".$_SESSION['company']."'";
				  $bbb="p_date between '".$_GET['ps_date']."' and '".$_GET['pe_date']."' and vendor like '%".$_GET['customer']."%' and company='".$_SESSION['company']."'";
				  $ccc="date between '".$_GET['ps_date']."' and '".$_GET['pe_date']."' and emp_name like '%".$_GET['customer']."%' and company='".$_SESSION['company']."'";
                  $ddd="date between '".$_GET['ps_date']."' and '".$_GET['pe_date']."' and name like '%".$_GET['customer']."%' and company='".$_SESSION['company']."'";
                  $eee="name like '%".$_GET['customer']."%'";
               $sdate=date_create($_GET['ps_date']);
                $edate=date_create($_GET['pe_date']); 
                
                $start_date =$_GET['ps_date'];
                 $to_date=date('Y-m', strtotime("-12 months $start_date"))."-01";
                    $from_date=date('Y-m', strtotime("-01 months $start_date"))."-31";
                    
                     $aaa_1="company='".$_SESSION['company']."' and p_date between '".$to_date."' and '".$from_date."'";
                    $bbb_1="company='".$_SESSION['company']."' and p_date between '".$to_date."' and '".$from_date."'";
                    $ccc_1="company='".$_SESSION['company']."' and date between '".$to_date."' and '".$from_date."'";
                    $ddd_1="company='".$_SESSION['company']."' and date between '".$to_date."' and '".$from_date."'";
                    $eee_1="name like '%%'";
                    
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
    <b>USM-Debtor's Statement from <?php echo date_format($sdate,'d-M-Y'); ?> to <?php echo date_format($edate,'d-M-Y');; ?></b>
    <table align="center" border="0" cellpadding="0" cellspacing="0" width="20%" class="width">
<?php
echo "<table cellspacing=0px cellpadding=4px width=100%   style='border:1px solid lightgrey; text-align:left; margin:15px 0; '><tr style='height:30px;'><b><th style='text-align:left'> &nbsp;&nbsp; Debtor Name</th><th style='text-align:left'>Opening Balanc(".$currency.")</th><th style='text-align:left'>Debtor Amount(".$currency.")</th><th style='text-align:left'>Closing Balance(".$currency.")</th></b></tr>";
  $qrytrans = "(select name as name from customer where company='".$_SESSION['company']."' and $eee) UNION (select name as name from vendor where company='".$_SESSION['company']."' and $eee) UNION (select name as name from employee where company='".$_SESSION['company']."' and $eee) ORDER BY name";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;
    while ($rowtrans = mysql_fetch_array($rstrans)) {
           
		//sales overdraft
		$qry_sale="select sum(od) as od from sales where customer='".$rowtrans['name']."' and $aaa";
		$rs_sale = mysql_query($qry_sale, $db) or die (mysql_error($db));
		$row_sale = mysql_fetch_array($rs_sale);
		 $od_sale = $row_sale['od'];
//		echo ":New Bal";
		//purchase overdraft
		$qry_purchase="select sum(od) as od from purchase where vendor='".$rowtrans['name']."' and $bbb";
		$rs_purchase = mysql_query($qry_purchase, $db) or die (mysql_error($db));
		$row_purchase = mysql_fetch_array($rs_purchase);
		$od_purchase = 0-$row_purchase['od'];
		
		//expense overdraft
		$qry_expense="select sum(od) as od from emp_expenses where emp_name='".$rowtrans['name']."' and $ccc";
		$rs_expense = mysql_query($qry_expense, $db) or die (mysql_error($db));
		$row_expense = mysql_fetch_array($rs_expense);
		$od_expense = 0-$row_expense['od'];
		
		
		//salary overdraft
		$qry_salary="select sum(payment) as payment, sum(nsc) as nsc from salary where name='".$rowtrans['name']."' and $ddd";
		$rs_salary = mysql_query($qry_salary, $db) or die (mysql_error($db));
		$row_salary = mysql_fetch_array($rs_salary);
		$od_salary = $row_salary['payment'] - $row_salary['nsc'];
		
		//investment and loan overdraft
		$qry_inv="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Investment' or acc_t='Investment OB') and $ddd";
		$rs_inv = mysql_query($qry_inv, $db) or die (mysql_error($db));
		$row_inv = mysql_fetch_array($rs_inv);
		$od_inv = $row_inv['payment']-$row_inv['paid'];
		
		$qry_loan="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Loan Fund' or acc_t='Loan OB') and $ddd";
		$rs_loan = mysql_query($qry_loan, $db) or die (mysql_error($db));
		$row_loan = mysql_fetch_array($rs_loan);
		$od_loan = $row_loan['paid']-$row_loan['payment'];
		
		$debtor = $od_sale + $od_purchase + $od_expense + $od_salary + $od_inv + $od_loan;
	
//                ===================Closing====================
                	//sales overdraft
		$qry_sale_1="select sum(od) as od from sales where customer='".$rowtrans['name']."' and $aaa_1";
		$rs_sale_1 = mysql_query($qry_sale_1, $db) or die (mysql_error($db));
		$row_sale_1 = mysql_fetch_array($rs_sale_1);
		$od_sale_1 = $row_sale_1['od'];
//		echo ":old Bal";
		//purchase overdraft
		$qry_purchase_1="select sum(od) as od from purchase where vendor='".$rowtrans['name']."' and $bbb_1";
		$rs_purchase_1 = mysql_query($qry_purchase_1, $db) or die (mysql_error($db));
		$row_purchase_1 = mysql_fetch_array($rs_purchase_1);
		$od_purchase_1 = 0-$row_purchase_1['od'];
		
		//expense overdraft
		$qry_expense_1="select sum(od) as od from emp_expenses where emp_name='".$rowtrans['name']."' and $ccc_1";
		$rs_expense_1 = mysql_query($qry_expense_1, $db) or die (mysql_error($db));
		$row_expense_1 = mysql_fetch_array($rs_expense_1);
		$od_expense_1 = 0-$row_expense_1['od'];
		
		
		//salary overdraft
		$qry_salary_1="select sum(payment) as payment, sum(nsc) as nsc from salary where name='".$rowtrans['name']."' and $ddd_1";
		$rs_salary_1 = mysql_query($qry_salary_1, $db) or die (mysql_error($db));
		$row_salary_1 = mysql_fetch_array($rs_salary_1);
		$od_salary_1 = $row_salary_1['payment'] - $row_salary_1['nsc'];
		
		//investment and loan overdraft
		$qry_inv_1="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Investment' or acc_t='Investment OB') and $ddd_1";
		$rs_inv_1 = mysql_query($qry_inv_1, $db) or die (mysql_error($db));
		$row_inv_1 = mysql_fetch_array($rs_inv_1);
		$od_inv_1 = $row_inv_1['payment']-$row_inv_1['paid'];
		
		 $qry_loan_1="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Loan Fund' or acc_t='Loan OB') and $ddd_1";
		$rs_loan_1 = mysql_query($qry_loan_1, $db) or die (mysql_error($db));
		$row_loan_1 = mysql_fetch_array($rs_loan_1);
		$od_loan_1 = $row_loan_1['paid']-$row_loan_1['payment'];
//		echo "<br><br<br><br>";
		$debtor_1 = $od_sale_1 + $od_purchase_1 + $od_expense_1 + $od_salary_1 + $od_inv_1 + $od_loan_1;
	
//                ===================Closing====================
	if(($debtor>0) || ($debtor_1>0))
	{
		
	
//    $yr1 = date("Y");
//	 $month = date("m");
//	 
//	 if($month <= 3)
//	 {
//	 $pyr = $yr1 -1;
//	 $yr = $pyr+1;
//	 }
//	elseif($month > 3)
//	{
//	$pyr = $yr1;
//	$yr = $pyr +1;
//	}
//	
//	$from_date=$start_date; //$pyr.'-04-01';
////	$to_date=$yr.'-03-31';
//	$to_date=date('Y-m', strtotime("-13 months $start_date"))."-31";//$yr.'-03-31';
//
//echo $qry_ob="select sum(credit) as credit, sum(debit) as debit from opening_blnc where name='".$rowtrans['name']."' and date between '".$from_date."' and '".$to_date."' and company_id='".$_SESSION['company_id']."'";
//$rs_ob=mysql_query($qry_ob) or die(mysql_error($db));
//$row_ob=mysql_fetch_array($rs_ob);
//$ob=$row_ob['credit']-$row_ob['debit'];
//$cb=$ob-$debtor;   
    echo"<tr><td>".$rowtrans['name']."</td>"
//            . "<td>".$currency." ".number_format($ob,2)."</td>"
            . "<td>".$currency." ".number_format($debtor_1,2)."</td>"
            . "<td>".$currency." ".number_format($debtor+$debtor_1,2)."</td>"
            . "<td>".$currency." ".number_format($debtor+$debtor_1,2)."</td>"
//            . "<td>".$currency." ".number_format($cb,2)."</td>"
            . "</tr>";
    $i++;
}
    }
echo "</table>";

?>

<table align="center" border="0" cellpadding="0" cellspacing="0" width="20%" class="width">
              <tr>
               <td class="style2" style="width:100%"><div align="center" class="style2"> <a class="style2 exclude" href="#" onclick="window.print();return false;">Print This Document</a></td>
                <!--<td><a href="profit_pdf.php?id=<?php echo $rst['sno'] ?>" download="Profit-Loss">Save as PDF</a></td>-->
		</tr>
            </table>
			
			</div>
			<!--<div><hr margin:0px;><p style="float:right; font-size:10px;">Accounts Managed by Macrodel Unified SME Manager(USM)</p></div>-->

</body>
</html>
<?php
}
	 ?>
