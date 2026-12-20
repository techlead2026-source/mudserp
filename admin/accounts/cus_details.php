<?php 
require_once('../config.php');

	 $yr1 = date("Y");
	 $month = date("m");
	 
	 if($month <= 3)
	 {
	 $pyr = $yr1 -1;
	 $yr = $pyr+1;
	 }
	elseif($month > 3)
	{
	$pyr = $yr1;
	$yr = $pyr +1;
	}
	
	$from_date=$pyr.'-04-01';
	$to_date=$yr.'-03-31';

$qry_cus="select * from customer where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
$rs_cus=mysql_query($qry_cus) or die(mysql_error($db));
$row_cus=mysql_fetch_array($rs_cus);

$qry_ob="select sum(credit) as credit, sum(debit) as debit from opening_blnc where name='".mysql_real_escape_string($row_cus['name'])."' and date between '".$from_date."' and '".$to_date."' and company_id='".$_SESSION['company_id']."'";
$rs_ob=mysql_query($qry_ob) or die(mysql_error($db));
$row_ob=mysql_fetch_array($rs_ob);
$ob=$row_ob['credit']-$row_ob['debit'];

if($ob<0)
{
	$crdr='(Dr)';
}
else{
	$crdr='(Cr)';
}
?>

<div class="modal-header">
<button type="button" class="close" data-dismiss="modal" aria-hidden="true" onclick="javascript:window.location.reload(true)">&times;</button>
<h5 class="modal-title"><b><?php echo $row_cus['name']; ?></b></h5>
</div>
<div class="modal-body">
<table>
<tr style="border-bottom:1px solid grey;"><td style="width:50%; text-align:center;"><b>Opening Balance</b></td><td style="width:50%; text-align:center;"><b><?php echo $ob.$crdr; ?></b></td></tr>
<tr style="border-bottom:1px solid grey;"><td style="width:50%; text-align:center;"><b>Credit</b></td><td style="width:50%; text-align:center;"><b>Debit</b></td></tr>

<?php
$qry_sales="(select date as date, credit as credit, debit as debit from bank_trans where name='".mysql_real_escape_string($row_cus['name'])."' and date between '".$from_date."' and '".$to_date."' and (credit!=0 or debit!=0) and company='".$_SESSION['company']."')  UNION ALL (select p_date as date, NULL as credit, total as debit from sales where customer='".mysql_real_escape_string($row_cus['name'])."' and p_date between '".$from_date."' and '".$to_date."' and total!=0 and company='".$_SESSION['company']."') UNION ALL (select p_date as date, total as credit, NULL as debit from purchase where vendor='".mysql_real_escape_string($row_cus['name'])."' and p_date between '".$from_date."' and '".$to_date."' and total!=0 and company='".$_SESSION['company']."') UNION ALL (select date as date, total as credit, NULL as debit from emp_expenses where emp_name='".mysql_real_escape_string($row_cus['name'])."' and date between '".$from_date."' and '".$to_date."' and total!=0 and company='".$_SESSION['company']."') ORDER BY date";
$rs_sales=mysql_query($qry_sales,$db) or die(mysql_error($db));
$credit=0;
while($row_sales=mysql_fetch_array($rs_sales))
{
	echo "<tr style='border-bottom:1px solid grey;'><td style='width:50%; text-align:center;'>".$row_sales['credit']."</td><td style='width:50%; text-align:center;'>".$row_sales['debit']."</td></tr>";
	$credit+=$row_sales['credit']-$row_sales['debit'];
}

$closing_blnc=$ob+$credit;
if($closing_blnc<0)
{
	$crdr1='(Dr)';
}
else{
	$crdr1='(Cr)';
}

?>

<tr style="border-bottom:1px solid grey;"><td style="width:50%; text-align:center;"><b>Closing Balance</b></td><td style="width:50%; text-align:center;"><b><?php echo number_format($closing_blnc,2).$crdr1; ?></b></td></tr>
</table>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-default" data-dismiss="modal" onclick="javascript:window.location.reload(true)">Close</button>
</div>
