<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		  if (!has_permissions('SD_14')) {
		$back = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
		echo "<script>
			alert('You do not have permission to access this page.');
			window.location.href = " . json_encode($back) . ";
		</script>";
		exit;
	}
		$msg = "Are you sure to Delete ticket Id ".$_GET['id']."?";
		$confirm = "deletec_list_ticket.php?id=".$_GET['id'];
		$cncl = "list_ticket.php?p=".$_GET['p'];
	 ?>
<html lang="en">
  <head>
  
  <script>
   
function myFunction() {
	
    var x;
    if (confirm("<?php echo $msg;?>") == true) {
        window.location = "<?php echo $confirm;?>"; 
    } else {
       window.history.back();
	  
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


