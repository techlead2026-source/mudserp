<?php 


include_once('chklogin.php');
	if ($val==1)
	{
		
		if(isset($_POST['datafor']) && $_POST['datafor'] == "xxYzc")
		{
			$id = $_REQUEST['id'];
        	//$qry = "DELETE FROM `claim_trans` WHERE `id` =".$id." AND `company_id`=".$_SESSION['company_id']."";
			$qry = "DELETE FROM `claim_trans` WHERE `id` =".$id;
			//echo $qry;
			$result = $conn->query($qry);
			if ($result){
				echo 1;
			}else{
            	echo 0;
            }
		}
    
    	if(isset($_POST['datafor']) && $_POST['datafor'] == "rowupdate")
		{
        	$datemodified = date('Y-m-d', strtotime($_POST['tydate']));
			$qry = "UPDATE `claim_trans` SET `descrip` = '".$_POST['descrip']."',`date` = '$datemodified',`amount` = '".$_POST['amount']."' WHERE `id` =".$_POST['rowid'];
        	$result = $conn->query($qry);
			if ($result){
				echo 1;
			}else{
            	echo 0;
            }
		}
	}else{
    	echo "You don't have permission of this page.";
    }

?>