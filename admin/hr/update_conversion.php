<?php
include("chklogin.php");
if($_POST['data'] == 'conversion'){
	$id = $_POST['id'];
	$conversion = $_POST['conversion'];

	$query="UPDATE tbl_incentive_master 
	SET conversion_count='$conversion' 
	WHERE id='$id'";

	mysqli_query($conn,$query);
}

if($_POST['data'] == 'incentive_percent'){
	$id = $_POST['id'];
	$incentive_percent = $_POST['incentive_percent'];

	$query="UPDATE tbl_incentive_master 
	SET incentive_percent='$incentive_percent' 
	WHERE id='$id'";

	mysqli_query($conn,$query);
}

if($_POST['data'] == 'from_percent'){
	$id = $_POST['id'];
	$from_percent = $_POST['from_percent'];

	$query="UPDATE tbl_incentive_master 
	SET from_percent='$from_percent' 
	WHERE id='$id'";

	mysqli_query($conn,$query);
}

if($_POST['data'] == 'to_percent'){
	$id = $_POST['id'];
	$to_percent = $_POST['to_percent'];

	$query="UPDATE tbl_incentive_master 
	SET to_percent='$to_percent' 
	WHERE id='$id'";

	mysqli_query($conn,$query);
}

echo "Updated";
?>