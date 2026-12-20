<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
$protransv="delete from contract where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
      $proftransv = mysql_query($protransv, $db) or die (mysql_error($db));
    print'<script>alert ("Deleted Successfully");</script>'; 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Helpdesk Manager Page/Manage AMC Contract/Deleted Successfully', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                 

 echo "<script language=javascript>window.location = 'list_contract.php?p=1'</script>"; 


	 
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


