<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
$protransv="delete from track_order where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
$proftransv = mysql_query($protransv, $db) or die (mysql_error($db));

$protransStock="delete from stock_trans where track_id='".$_GET['id']."' and company='".$_SESSION['company']."'";
$proftransv = mysql_query($protransStock, $db) or die (mysql_error($db));



      
      visited($_SERVER['REMOTE_ADDR'], 'Visited inventory/Track Order/inventory Track Order Deleted Successfully.', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);   
    print'<script>alert ("Deleted Successfully");</script>'; 

 echo "<script language=javascript>window.location = 'trackorder.php?p=1'</script>"; 


	 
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


