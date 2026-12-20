<?php 
include_once('chklogin.php');
	if ($val==1)
	{
		if(isset($_POST['vals'])){
			$sno = $_POST['sno'];
			$sql = "UPDATE `employee` SET `status`= '".$_POST['vals']."', `p_type`= '".$_POST['vals']."' WHERE sno = '".$sno."'";
			if ($result = $conn->query($sql)) {
			
			}
		}
	}


?>