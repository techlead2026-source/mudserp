<?php 
include_once('chklogin.php');
	if ($val==1)
	{
		if(isset($_POST['datafor']) && $_POST['datafor'] == "xxYzc"){
			$emp_id = $_POST['emp_id'];
			if ($result = $conn->query("DELETE FROM attendance WHERE id ='".$emp_id."' AND company_id='".$_SESSION['company_id']."'")) 
			{
				echo 'Hi Everyone';
			}
		}
	}


?>