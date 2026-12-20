<?php 
include_once('chklogin.php');
	if ($val==1)
	{
		if(isset($_POST['datafor']) && $_POST['datafor'] == "ccZty"){
			$emp_id = $_POST['emp_id'];
			if ($result = $conn->query("SELECT p_type FROM employee WHERE sno='".$emp_id."' AND company='".$_SESSION['company']."'")) {
				$result = $result->fetch_assoc(); 
				if($result['p_type'] == 'Trainee'){
					echo "edit_trainee.php";
				}
				elseif($result['p_type'] == 'Contract'){
					echo "edit_contract.php";
				}
				elseif($result['p_type'] == 'Permanent'){
					echo "edit_permanent.php";
				}elseif($result['p_type'] == 'DailyWages'){
					echo "edit_daily_wages.php";
				}else{
				   echo "edit_employee.php"; 
				}
				
			}
		}
		elseif(isset($_POST['datafor']) && $_POST['datafor'] == "rmvimg"){
			$emp_id = $_POST['eid'];
			if ($result = $conn->query("UPDATE employee SET profile_pic='' WHERE sno='".$emp_id."' AND company='".$_SESSION['company']."'")) {
				if($result == true){
					echo "deleted";
				}
			}
		
		}
		
		
	}


?>