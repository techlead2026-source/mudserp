<?php
     include_once('chklogin.php');
     if ($val==1)
     {
require_once('../config.php');
$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "Banking Statement from ".$_GET['s_date']." To ".$_GET['e_date'];
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')
HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Banking Statement .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
?>
<?php

 if(isset($_GET['submit']))
              {
				  
                  $aaa="and date between '".$_GET['s_date']."' and '".$_GET['e_date']."' and name like '%".$_GET['userid']."%' and bank like '%". mysql_real_escape_string($_GET['bank'])."%' and t_type like '". mysql_real_escape_string($_GET['type'])."%' and c_id like '%".$_GET['t_id']."%' and company='".$_SESSION['company']."'";
                  
              }
              else {
                  $aaa="and company='".$_SESSION['company']."'";
                
              }

$qrytrans="select * from bank_trans where (credit <> 0 or debit <> 0 or tds <> 0) and date between '".$_GET['s_date']."' and '".$_GET['e_date']."' and name like '%".$_GET['userid']."%' and bank like '%". mysql_real_escape_string($_GET['bank'])."%' and t_type like '". mysql_real_escape_string($_GET['type'])."%' and c_id like '%".$_GET['t_id']."%' and company='".$_SESSION['company']."' order by date ASC";
$result1=  mysql_query($qrytrans);
echo $_SESSION['company']."\n";
echo "\t\t\t".$title."\n";

$qrytrans1="select sum(credit) as credit, sum(debit) as debit from bank_trans where (credit <> 0 or debit <> 0 or tds <> 0) and date between '".$_GET['s_date']."' and '".$_GET['e_date']."' and name like '%".$_GET['userid']."%' and bank like '%". mysql_real_escape_string($_GET['bank'])."%' and t_type like '". mysql_real_escape_string($_GET['type'])."%' and c_id like '%".$_GET['t_id']."%' and company='".$_SESSION['company']."' order by date ASC ";
$rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
$rowtrans1 = mysql_fetch_array($rstrans1);
$credit=0.00+$rowtrans1['credit'];
$debit =0.00+$rowtrans1['debit'].'.00';
echo "\t\t\t\t\t"."Total Credit Rs".$credit."\t\t\t"."Total Debit Rs".$debit."\n\n";
echo "SNo" ."\t". "Transactions Type" ."\t". "Transactions Id" ."\t". "Bank" ."\t". "Date" ."\t". "Check/Draft No" ."\t". "Account For" ."\t". "Debited To/Credited From"."\t". "Credit(cr)" ."\t". "Debit(Dr)" ."\t". "Closing"."\n";
$i=1; 
while ($rowtrans = mysql_fetch_array($result1))
{
	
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
	if($rowtrans['t_type'] == 'Sale-TDS'){ 
		$credit_tds = $rowtrans['tds'];
	} else {
		$credit_tds = $rowtrans['credit'];
	}

	$credit_val = 0.00;

	if ($rowtrans['t_type'] == 'Sale-TDS') {
		$credit_val = (float) $rowtrans['tds'];
	} else {
		$credit_val = (float) $rowtrans['credit'];
	}

	$debit_val = (float) $rowtrans['debit'];

	$closing1 = $credit_val - $debit_val;

	$closing = (float)$closing + $closing1;
    
    echo $i."\t".$rowtrans['t_type']."\t";
      echo $tid."\t".$rowtrans['bank']."\t".$rowtrans['date']."\t".$rowtrans['draft']."\t".$rowtrans['service']."\t".$rowtrans['name']."\t".round($credit_tds,2)."\t".round($rowtrans['debit'],2)."\t".round($closing,2)."\n";

$i++; 
     
}

?>



<?php
}
?>