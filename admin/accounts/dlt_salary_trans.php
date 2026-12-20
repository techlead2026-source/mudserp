<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		$msg = "Are you sure to Delete Salary Trans Id ".$_GET['id']."?";
		$confirm = "dltc_salary_trans.php?id=".$_GET['id'];
		
		$qrytrans="select sal_id from salary_trans where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
	  $rowtrans = mysql_fetch_assoc($rstrans);
		
		$cncl = "salary_trans.php?id=".$rowtrans['sal_id']."&p=1";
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


