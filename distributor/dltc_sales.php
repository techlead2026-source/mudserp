<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	  
        $qrytransv="delete from dis_invoice where id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."'";
        $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
        $qrytransv1="delete from dis_invoice_trans where dis_invoice_id='".$_GET['id']."'";
        $rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
        $qrytransv21="delete from distributor_inventory where invoice_id='".$_GET['id']."' and company_id='".$_SESSION['company_id']."'";
        $rstransv21 = mysql_query($qrytransv21, $db) or die (mysql_error($db));
	  
	  	  
    print'<script>alert ("Deleted Successfully");</script>'; 

 echo "<script language=javascript>window.location = 'sales.php?p=1'</script>"; 


	 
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
