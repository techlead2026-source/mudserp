<?php 
include_once('chklogin.php');
	if ($val==1)
	{
		if(isset($_POST['datafor']) && $_POST['datafor'] == "xxYzc"){
			echo $emp_id = $_POST['emp_id'];
			if ($result = $conn->query("DELETE FROM attendance WHERE id ='".$emp_id."' AND company_id='".$_SESSION['company_id']."'")) 
			{
				visited($_SERVER['REMOTE_ADDR'], 'Deleted:Human Resource/Deleted Attendance', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
				echo 'Hi Everyone';
			}
		}
	}


?>