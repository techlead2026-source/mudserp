<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		
	
     
	  $qrytrans="select * from salary_trans where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
	  while($rowtrans = mysql_fetch_assoc($rstrans))
	  {
	  $banktrans="delete from bank_trans where salary_id='".$_GET['id']."' and credit='0.00' and debit='".$rowtrans['sp']."' and company='".$_SESSION['company']."'";
      $bnktrans = mysql_query($banktrans, $db) or die (mysql_error($db));
	  
	  $qrytransv="update salary set payment=payment-$rowtrans[sp] where sno='".$rowtrans['sal_id']."' and company='".$_SESSION['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
	  
	  $protransv="delete from profit_loss where salary_id='".$rowtrans['sal_id']."' and date='".$rowtrans['date']."' and debit='".$rowtrans['sp']."' and company='".$_SESSION['company']."'";
      $proftransv = mysql_query($protransv, $db) or die (mysql_error($db));
	  }
	  	  	  
	  $salestransv="delete from salary_trans where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
      $saletransv = mysql_query($salestransv, $db) or die (mysql_error($db));
    print'<script>alert ("Deleted Successfully");</script>'; 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Salary Trans Deleted Successfully '.$_GET['id'], $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 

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


