<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	   
         $qrytransv1="delete from products where sno='".$_GET['id']."'";
        $rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
	  
	  visited($_SERVER['REMOTE_ADDR'], 'Visited inventory/Products List Page/Products Deleted.', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	  
    print'<script>alert ("Deleted Successfully");</script>'; 

 echo "<script language=javascript>window.location = 'product_list.php?p=1'</script>"; 


	 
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
