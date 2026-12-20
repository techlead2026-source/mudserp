<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
$protransv="delete from support_tktdetails where tkt_id='".$_GET['id']."'";
      $proftransv = mysqli_query($db,$protransv) or die (mysqli_error($db));
    print'<script>alert ("Deleted Successfully");</script>'; 
 visited(
        $_SERVER['REMOTE_ADDR'],
        'Deleted: Help Desk Management /Deleted Ticket Ticket ID: '.$_GET['id'],
        $_SERVER['REQUEST_URI'],
        $_SERVER['HTTP_REFERER']
    );
 echo "<script language=javascript>window.history.back(-2);</script>"; 


	 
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


