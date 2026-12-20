<!DOCTYPE html>
<?php
include_once('chklogin.php');
  $page_re =$_SERVER['HTTP_REFERER'];
     if ($val==1)
     {
		$msg = "Are you sure to Delete PO Id ".$_GET['id']."?";
		$confirm = "dltc_po_sales.php?id=".$_GET['id']."&page_re=".$page_re;
		$cncl = $page_re; //"sales.php?p=".$_GET['p'];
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
