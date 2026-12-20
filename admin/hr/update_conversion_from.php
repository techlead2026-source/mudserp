<?php
include("chklogin.php");
if($_POST['data'] == 'from_conversion'){
	$id = $_POST['id'];
	$from_conversion = $_POST['from_conversion'];

	$query="UPDATE tbl_incentive_master 
	SET from_conversion_count='$from_conversion' 
	WHERE id='$id'";

	mysqli_query($conn,$query);
}

echo "Updated";
?>