<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		$msg = "Are you sure to Delete Bank Transaction Log Id ".$_GET['id']."?";
		$confirm = "dltc_banking_log.php?id=".$_GET['id'];
		$cncl = "banking.php?p=".$_GET['p'];
	 ?>
<html lang="en">
  <head>
  
  <script>
   
function myFunction() {
	
    var x;
    if (confirm("<?php echo $msg;?>") == true) {
        window.location = "<?php echo $confirm;?>"; 
    } else {
       window.location = "<?php echo $cncl;?>"; 
	  
    }
    
}
</script>
    <?php include_once('head.php'); ?>
	
  </head>
  <body onload="myFunction()">
   
  </body>
</html>
<?php
}
	 ?>


