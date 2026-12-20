<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		
	
     
	  
	  $salestransv="delete from profit_loss where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
      $saletransv = mysql_query($salestransv, $db) or die (mysql_error($db));

	  
    print'<script>alert ("Deleted Successfully");</script>'; 
//visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Expenses Deleted Successfully '.$_GET['id'], $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 
 echo "<script language=javascript>window.location = 'report_recommended_mngacct.php?p=1'</script>"; 


	 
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



