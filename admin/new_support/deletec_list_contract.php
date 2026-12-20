<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		 if (!has_permissions('SD_16')) {
		$back = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
		echo "<script>
			alert('You do not have permission to access this page.');
			window.location.href = " . json_encode($back) . ";
		</script>";
		exit;
	}
	
	 
$protransv="delete from contract where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
      $proftransv = mysqli_query($db,$protransv) or die (mysqli_error($db));

    print'<script>alert ("Deleted Successfully");</script>'; 
	    	visited($_SERVER['REMOTE_ADDR'], 'Deleted:Help Desk Management/Deleted Contract Details ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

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


