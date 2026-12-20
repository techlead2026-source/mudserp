<?php
include_once('chklogin.php');

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
 
if ($val == 1) {
	$customer_sno = $_POST['customer_sno'];
	$milestone_stage = $_POST['milestone_stage'];
	$company_id = $_SESSION['company_id'];
	$script_id = $_POST['script_id'];
	
	$query1 = "SELECT sno,name FROM customer WHERE sno = '$customer_sno' ";
	$result1 = mysqli_query($conn, $query1);
	$row1 = mysqli_fetch_assoc($result1);
	$customer_name = $row1['name'];
	
	
	$query = "SELECT id,milestone_amount FROM stage_milestone WHERE customer_id = '$customer_name' AND company_id =  '$company_id' AND agreement_id = '$script_id' AND milestone_stage = '$milestone_stage'"; 
	$result = mysqli_query($conn, $query);
	$milestone_amount = 0;
	if (mysqli_num_rows($result) > 0) {
		$row = mysqli_fetch_assoc($result);
		$id = $row['id'];
		$milestone_amount = $row['milestone_amount'];
	}
	echo $milestone_amount; 
}