<?php 
include_once('chklogin.php');
	if ($val==1)
	{
		if(isset($_POST['datafor']) && $_POST['datafor'] == "xxYzc"){
			$emp_id = $_POST['emp_id'];
			if ($result = $conn->query("DELETE FROM employee WHERE sno='".$emp_id."' AND company='".$_SESSION['company']."'")) {
				echo 'Hi Everyone';
                        visited($_SERVER['REMOTE_ADDR'], 'Deleted:Human Resource/Employee Deleted '.$emp_id, $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
			}
		}
	}


?>