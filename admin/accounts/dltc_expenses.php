<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		
	
     
	  
	  $salestransv="delete from bank_trans where c_id='".$_GET['id']."' and t_type like 'Expense%' and company='".$_SESSION['company']."'";
      $saletransv = mysql_query($salestransv, $db) or die (mysql_error($db));

	  $qrytransv="delete from emp_expenses where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
	  
	  $protransv="delete from profit_loss where expence_id='".$_GET['id']."' and company='".$_SESSION['company']."'";
      $proftransv = mysql_query($protransv, $db) or die (mysql_error($db));

    
    // Delete From Ladger
    $qrytransv1="delete from tbl_ledger where ref_ids='".$_GET['id']."' AND ref_type = 'Expenses' and company='".$_SESSION['company']."'";
    $rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));


    print'<script>alert ("Deleted Successfully");</script>'; 
 visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Expenses Deleted Successfully '.$_GET['id'], $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 
 echo "<script language=javascript>window.location = 'expenses.php?p=1'</script>"; 


	 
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


