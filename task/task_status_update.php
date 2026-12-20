<?php
include_once "chklogin.php";
if ($val == 1) {

	$sno=$_POST['id'];
	$task_status=$_POST['task_status'];
	$sql="UPDATE task_content SET show_to_customer = '".$task_status."' WHERE sno='".$sno."'";
	$respp = mysqli_query($db,$sql) or die(mysqli_error($db));
	if($respp){
		return true;
	}else{
		return false;
	}

}
?>
