<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		$msg = "Are you sure to Delete News Id ".$_GET['id']."?";
		$confirm = "news_dltc.php?id=".$_GET['id'];
		$cncl = "index.php?p=1";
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
