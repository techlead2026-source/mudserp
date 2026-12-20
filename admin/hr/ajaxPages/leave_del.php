<?php 


include_once('chklogin.php');
	if ($val==1)
	{
		
		if(isset($_POST['datafor']) && $_POST['datafor'] == "xxYzc")
		{
			$id = $_REQUEST['id'];
			$qry = "DELETE FROM `leave` WHERE `leave`.`id` =".$id." AND `company_id`=".$_SESSION['company_id']."";
			
			//echo $qry;
			$result = $conn->query($qry);
			
			if ($result) 
			{
				visited($_SERVER['REMOTE_ADDR'], 'Deleted:Human Resource/Deleted Holiday Calendar', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
				//echo 'Hi Everyone';
				//echo $id;
			}
		}
    
    	if(isset($_POST['datafor']) && $_POST['datafor'] == "lvUp")
		{
        	$sdate = date('Y-m-d', strtotime($_POST['sdate']));
        	$edate = date('Y-m-d', strtotime($_POST['edate']));



			$month_from = date('m',strtotime($sdate));
			$month_to = date('m',strtotime($edate));
			$year_from = date('Y',strtotime($sdate));

			if($month_from==$month_to){
				$query1="UPDATE `leave` SET `comment` = '".$_POST['comment']."',`s_date` = '$sdate',`e_date`  = '$edate' WHERE `id` =".$_POST['rowid'];
				$result = $conn->query($query1);
			}else{
				
				$last_day_from= date("Y-m-t", strtotime($sdate));
				$f_date_to=$year_from.'-'.$month_to.'-01';

				$query1="UPDATE `leave` SET `comment` = '".$_POST['comment']."',`s_date` = '$sdate',`e_date`  = '$last_day_from' WHERE `id` =".$_POST['rowid'];
				// $query1="insert into `leave`(`comment`,`s_date`,`e_date`,`company_id`)
				// VALUES('".$_POST['lev_com']."','".$date1."','".$last_day_from."','".$_SESSION['company_id']."')";
				$query2="insert into `leave`(`comment`,`s_date`,`e_date`,`company_id`)
				VALUES('".$_POST['comment']."','".$f_date_to."','".$edate."','".$_SESSION['company_id']."')";
				$result = $conn->query($query1);
				$result = $conn->query($query2);
			}
			// $qry = "UPDATE `leave` SET `comment` = '".$_POST['comment']."',`s_date` = '$sdate',`e_date`  = '$edate' WHERE `id` =".$_POST['rowid'];
        	// $result = $conn->query($qry);
        
			if ($result){
				visited($_SERVER['REMOTE_ADDR'], 'Updated:Human Resource/Updated Holiday Calendar', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
				echo 1;
			}else{
            	echo 0;
            }
		}
	}
	


?>
