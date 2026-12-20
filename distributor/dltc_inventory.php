<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	   
        $qrytransv1="delete from distributor_inventory where sno='".$_GET['id']."'";
        $rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
	  
	  	  
    print'<script>alert ("Deleted Successfully");</script>'; 

 echo "<script language=javascript>window.location = 'inventory_list.php?p=1'</script>"; 


	 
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
