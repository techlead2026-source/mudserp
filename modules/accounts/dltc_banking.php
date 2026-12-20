<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		
	  $qrytrans="select * from borrowing_trans where brw_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."'";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
	  while($rowtrans = mysql_fetch_assoc($rstrans))
	  {
	  //echo $rowtrans['sno'];
	  //echo $rowtrans['payment'];
	  //echo $rowtrans['date'];
	  $banktrans="delete from bank_trans where c_id='".$_GET['id']."' and b_id='".$rowtrans['sno']."' and company_id='".$_SESSION['company_id']."'";
      $bnktrans = mysql_query($banktrans, $db) or die (mysql_error($db));
	  }
	  
	  $protransv="delete from profit_loss where (invest_id='".$_GET['id']."' or loan_id='".$_GET['id']."' or deposit_id='".$_GET['id']."' or withdraw_id='".$_GET['id']."' or adv_rcv_id='".$_GET['id']."' or adv_paid_id='".$_GET['id']."' or receiver_ob_id='".$_GET['id']."' or investment_ob_id='".$_GET['id']."' or loan_ob_id='".$_GET['id']."' or cptl_acc_id='".$_GET['id']."') and company_id='".$_SESSION['company_id']."'";
      $proftransv = mysql_query($protransv, $db) or die (mysql_error($db));
	  
	  $salestransv="delete from borrowing_trans where brw_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."'";
      $saletransv = mysql_query($salestransv, $db) or die (mysql_error($db));

	  $qrytransv="delete from borrowing where sno='".$_GET['id']."' and company_id='".$_SESSION['company_id']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
	  
	  $qry_ob="delete from opening_blnc where b_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."'";
	  $rs_ob = mysql_query($qry_ob, $db) or die (mysql_error($db));
	  
    print'<script>alert ("Deleted Successfully");</script>'; 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Borrowing List Deleted Successfully '.$_GET['id'], $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 
 echo "<script language=javascript>window.location = 'borrowing_list.php?p=1'</script>"; 


	 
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
