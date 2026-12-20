<!DOCTYPE html>
<?php
include_once('chklogin.php');
    
	if ($val==1){

		$qrytrans="select * from salary_trans where sal_id='".$_GET['id']."' and company='".$_SESSION['company']."'";
		$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
		while($rowtrans = mysql_fetch_assoc($rstrans)){

			$banktrans="delete from bank_trans where c_id='".$_GET['id']."' and salary_id='".$rowtrans['sno']."' and credit='0.00' and debit='".$rowtrans['sp']."' and company='".$_SESSION['company']."'";
			$bnktrans = mysql_query($banktrans, $db) or die (mysql_error($db));
			
		}

		$salestransv="delete from salary_trans where sal_id='".$_GET['id']."' and company='".$_SESSION['company']."'";
		$saletransv = mysql_query($salestransv, $db) or die (mysql_error($db));

		$qrytransv="delete from salary where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
		$rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));

		$protransv="delete from profit_loss where salary_id ='".$_GET['id']."' and company='".$_SESSION['company']."'";
		$proftransv = mysql_query($protransv, $db) or die (mysql_error($db));

		$qry_expense ="delete from emp_expenses where salary_id='".$_GET['id']."' and company ='".$_SESSION['company']."'";
		$rs_expense = mysql_query($qry_expense, $db) or die (mysql_error($db));

		$qry_ledger="delete from tbl_ledger where ref_ids ='".$_GET['id']."' and name = 'Salaries and Wages'  and company='".$_SESSION['company']."'";
		$rs_ledger = mysql_query($qry_ledger, $db) or die (mysql_error($db));


		print'<script>alert ("Deleted Successfully");</script>'; 

		echo "<script language=javascript>window.location = 'salary.php?p=1'</script>"; 


	 
	 ?>
<html lang="en">
  <head>
  
    <?php include_once('head.php'); ?>
	
  </head>
  <body>
    
  </body>
</html>
<?php
}
	 ?>


