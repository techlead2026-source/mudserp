<?php
include("chklogin.php");


visited($_SERVER['REMOTE_ADDR'], 'Updated:Human Resource/Employee Biometric Detail', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  

if($_POST['data'] == 'serial_no_in'){
	$sno = $_POST['sno'];
	$serial_no_in = $_POST['serial_no_in'];
	$query="UPDATE employee 
	SET serial_no_in='$serial_no_in' 
	WHERE sno='$sno'";
	mysqli_query($conn,$query);
}

if($_POST['data'] == 'serial_no_out'){
	$sno = $_POST['sno'];
	$serial_no_out = $_POST['serial_no_out'];

	$query="UPDATE employee 
	SET serial_no_out='$serial_no_out' 
	WHERE sno='$sno'";

	mysqli_query($conn,$query);
}

if($_POST['data'] == 'biometric_employee_code'){
	$sno = $_POST['sno'];
	$biometric_employee_code = $_POST['biometric_employee_code'];

	$query="UPDATE employee 
	SET biometric_employee_code='$biometric_employee_code' 
	WHERE sno='$sno'";

	mysqli_query($conn,$query);
}


echo "Updated";
?>