<?php
include_once('chklogin.php');

// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);
 
if ($val == 1) {
	$id = $_POST['id'];
	$status = $_POST['status'];
	$company_id = $_SESSION['company_id'];
	$company = $_SESSION['company'];
	$approved_by = $_SESSION['user_id'];	
	
	$query1 = "UPDATE milestone_adjustment SET admin_approval = '$status',approved_by = '$approved_by' WHERE id = '$id' AND company_id = '$company_id'";
	$result1 = mysqli_query($conn, $query1) or die (mysqli_error($conn));
	
	//insert into logs table 
	
	$qry_ins = "insert into milestone_adjustment_logs set milestone_adjustment_id='$id',approved_by='$approved_by',company_id='$company_id'";
	mysqli_query($conn,$qry_ins);
	if($result1){
		echo 'Success';
	}else{
		echo 'Failed';
	}
}