<?php 

include_once('chklogin.php');                   
//echo $_POST['serid']."<br>";
//echo $_POST['service']."<br>";
//echo $_POST['category']."<br>";
//echo $_POST['remark'];
if($_POST['datafor'] == 'rowupdate' ) //-----------====Code runs for Edit Service===--------------
	{								  // usersno // rights // manager // userid // psw // mobile // email
		if($_POST['rights']=='user')
		{
		   $query1="update user set level='".$_POST['rights']."', mobile='".mysql_real_escape_string($_POST['mobile'])."' ,email='".mysql_real_escape_string($_POST['email'])."',manager='".mysql_real_escape_string($_POST['manager'])."',password='".mysql_real_escape_string($_POST['psw'])."' where sno='".$_POST['usersno']."' and userid='".mysql_real_escape_string($_POST['userid'])."' and company='".$_SESSION['company']."'";
			$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
			visited($_SERVER['REMOTE_ADDR'], 'Visited: User Management/User Profile Updated ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
			print'Updated Successfully';
		}
		else
		{
		  $qrytransv1="select * from user where level='admin_right' and company='".$_SESSION['company']."'";
		  $rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
		  $rowre1 = mysql_num_rows($rstransv1);
			if($rowre1==0)
			{
				$query1="update user set name='".mysql_real_escape_string($_POST['name'])."', level='".$_POST['level']."', mobile='".mysql_real_escape_string($_POST['mobile'])."' ,email='".mysql_real_escape_string($_POST['email'])."',manager='".mysql_real_escape_string($_POST['manager'])."',password='".mysql_real_escape_string($_POST['password'])."' where sno='".$_POST['cid']."' and userid='".mysql_real_escape_string($_POST['userid'])."' and company='".$_SESSION['company']."'";
				$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

				print'Updated Successfully"'; 
			}
			else
			{
				print'Sorry,you Can not give Admin Rights to more than one user.'; 
			}
		}
		
	}
else if($_POST['datafor'] == 'rowdelete' )  //-----------====Code runs for Delete Service===--------------
{
	$qry_email="select * from user where userid ='".$_POST['userid']."' and sno ='".$_POST['usersno']."'";
	$rs_email=$conn->query($qry_email);
	$num_email=$rs_email->num_rows;
	//echo $num_email;
	if($num_email==1)
	{    
		$query1="DELETE FROM user WHERE sno='".$_POST['usersno']."' and company='".$_SESSION['company']."'";
		$rstrans = $conn->query($query1);
		if($rstrans)
		{
			echo "User (".$_POST['userid'].") Deleted !";
		}
		
	}
	
}
else if($_POST['datafor'] == 'cusAdd' )  //-----------====Code runs for Add Service===--------------
{
	//echo $_POST['name'];
	//echo $_POST['userid'];
	//echo $_POST['contact'];
	//echo $_POST['email'];
	//echo $_POST['address'];
  	
	$queryck="select * from Service where name= '".mysql_real_escape_string($_POST['name'])."' and company_id='".$_SESSION['company_id']."'";
	$rstrans = $conn->query($queryck);
	$num=  $rstrans->num_rows;

	if ($num==0 && $_POST['name']!='' && $_POST['name']!=' ')
	{	 

		$qry_email="select * from Service where email='".$_POST['email']."'";
		$rs_email=$conn->query($qry_email);
		$num_email=$rs_email->num_rows;
		if($num_email==0)
		{
				
		$query1="insert into Service (name,userid,contact,email,password,address,company,company_id) 
		values ('".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['userid'])."',
			'".mysql_real_escape_string($_POST['contact'])."' ,'".mysql_real_escape_string($_POST['email'])."','NA','".mysql_real_escape_string($_POST['address'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";

				$conn->query($query1);
			visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Customers/Add Service/Service Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
			print "Service successfully added";  
		}
		else
		{
			print "This email is already exists, use another email.";  
		}	
	}
	else
	{
		print "Service already exists"; 
	}

}

//-------------QUERY for add service --------------------------------------------------------------
else if($_POST['datafor'] == "userInsert") {
$json = array();
   //* --- username || contact|| userid || email || level || manager || psw 
					
					//-------------- FINDING COMPANY LICENSE FOR USER -----------------------------
					$qrytransv="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
					$rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
					$rowre = mysql_fetch_assoc($rstransv);
					//echo $rowre['user_no'];
					
					//-------------- FINDING USERID DUPLICACY -----------------------------
					$queryck="select * from user where userid= '".$_POST['userid']."'";
					$rsck = mysql_query($queryck, $db) or die (mysql_error($db));
					$num=  mysql_num_rows($rsck);
					if ($num==0)
					{
							 
						  $query1="insert into user (name,userid,password,level,company,company_id,mobile,email,manager,account,lead,support,task_m,work,hr,s_date,e_date) 
						values ('".mysql_real_escape_string($_POST['username'])."','".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['department'])."','".mysql_real_escape_string($_POST['psw'])."','user' ,'".mysql_real_escape_string($_SESSION['company'])."','".$rowre['company_id']."','".$_POST['contact']."','".$_POST['email']."','".$_POST['manager']."','".$rowre['account']."','".$rowre['lead']."','".$rowre['support']."','".$rowre['task_m']."','".$rowre['work']."','".$rowre['hr']."','".$rowre['s_date']."','".$rowre['e_date']."')";
						$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

						if($rstrans)
						{
							visited($_SERVER['REMOTE_ADDR'], 'Visited:User Management/Add User Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 
							$error = 2 ;
							//print'<script>alert ("This User added successfully");</script>';  
						 
						}
					}
					else
					{
						$error = 1;
						//print'<script>alert ("Userid already exists");</script>';   
					}


	$json[] = $error;
	$error1 = $_POST['userid'];
	$json[] = $error1;

	//echo $_POST['datafor']."<br />".$_POST['name']."<br />".$_POST['userid'];
	echo json_encode($json);
	die;
} 
//****************************************
//		getAjax for update user security
//**************************************
else if($_POST['datafor'] == "user_security") {
$json = array();
				//usersno // userid // account // lead // support // task // hr
				$sno = $_POST['usersno'];	
				$userid = $_POST['userid'];	
				$account = $_POST['account'] ;
				$support = $_POST['support'] ;
				$lead = $_POST['lead'] ;
				$work = $_POST['task'] ;
				$hr = $_POST['hr'] ;
				$task_m = $_POST['task_m'] ;
				$research = $_POST['research'] ;
				$stage_master_p = $_POST['stage_master_p'] ;
				$push_alert_p = $_POST['push_alert_p'] ;
				$mis_report = $_POST['mis_report'] ;
								 
				$query="update user set task_m='".$task_m."', account='".$account."',lead='".$lead."',support='".$support."',work='".$work."',hr='".$hr."',research='".$research."' , stage_master_p = '".$stage_master_p."',push_alert = '".$push_alert_p."',mis_report = '".$mis_report."' where sno='".$sno."'";
				$rstran = mysql_query($query, $db) or die (mysql_error($db));
				//echo $_POST['cid'];
			   if($rstran){
				   
				   
					// Prepare data array
					$postData = array(
						'sno' => $sno,
						'userid' => $userid,
						'account' => $account,
						'support' => $support,
						'lead' => $lead,
						'task' => $work,
						'hr' => $hr,
						'task_m' => $task_m,
						'research' => $research,
						'stage_master_p' => $stage_master_p
					);

					// Initialize cURL
					$ch = curl_init('http://rosapp.mudserp.co.in/api/user_security.php');

					// Set cURL options
					curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
					curl_setopt($ch, CURLOPT_POST, true);
					curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);

					// Execute request
					$response = curl_exec($ch);

					// Check for errors
					if (curl_errno($ch)) {
						// echo 'cURL Error: ' . curl_error($ch);
					} else {
						// echo 'API Response: ' . $response;
					}
  
					// Close connection
					curl_close($ch);

					$error = 2;
					
				}
				else
				{
					$error = 1;
					//print'<script>alert ("Please try again");</script>';   
				}

	$json[] = $error;
	$error1 = $_POST['userid'];
	$json[] = $error1;

	//echo $_POST['datafor']."<br />".$_POST['name']."<br />".$_POST['userid'];
	echo json_encode($json);
	die;
}
else if($_POST['datafor'] == "user_data_encript") {
$json = array();
				//usersno // userid // account // lead // support // task // hr
				$sno = $_POST['usersno'];	
				$userid = $_POST['userid'];	
				$email_p = $_POST['email_p'] ;
				$company_p = $_POST['company_p'] ;
				$phone_p = $_POST['phone_p'] ;
				$follio_p = $_POST['follio_p'] ;
				$script_p = $_POST['script_p'] ;
				$task_m = $_POST['task_m'] ;
				$lead_follio_encript = $_POST['lead_follio_encript'] ;
				$lead_company_encript = $_POST['lead_company_encript'] ;
								 
				$query="update user set email_p='".$email_p."' , phone_p = '".$phone_p."' , company_p = '".$company_p."' , follio_p = '".$follio_p."'  , script_p = '".$script_p."', lead_follio_encript = '".$lead_follio_encript."', lead_company_encript = '".$lead_company_encript."'   where sno='".$sno."'";
				$rstran = mysql_query($query, $db) or die (mysql_error($db));
				// echo $query;
				//echo $_POST['cid'];
				   if($rstran)
				{
					$error = 2;
					// print'<script>alert ("Successfully Updated");</script>';  
				 
				}
				else
				{
					$error = 1;
					//print'<script>alert ("Please try again");</script>';   
				}

	$json[] = $error;
	$error1 = $_POST['userid'];
	$json[] = $error1;

	//echo $_POST['datafor']."<br />".$_POST['name']."<br />".$_POST['userid'];
	echo json_encode($json);
	die;
} 
else if($_POST['datafor'] == "leadUpdate") {
				//usersno in array as 
			if(!empty($_POST['usersno'])){
				// Loop to store and display values of individual checked checkbox.
				//print_r($_POST['usersno']);
				foreach($_POST['usersno'] as $selected)
				{
					$query3 = "update user set lead_user_type='".$_POST['user_type']."' where sno ='".$selected."' and company='".$_SESSION['company']."'";
					$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));
				}

			}
		echo 'Lead Manager User Type Updated';
		visited($_SERVER['REMOTE_ADDR'], 'Visited:admin dashboard /User Security/Lead Manager Security type Updated', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 

} 
else if($_POST['datafor'] == "supportUpdate") {
				//usersno in array as 
			if(!empty($_POST['usersno'])){
				// Loop to store and display values of individual checked checkbox.
				//print_r($_POST['usersno']);
				foreach($_POST['usersno'] as $selected)
				{
					$query4 = "update user set department='".$_POST['department']."',esc_lvl='".$_POST['esc_lvl']."' where sno ='".$selected."' and company='".$_SESSION['company']."'";
					$rstrans4 = mysql_query($query4, $db) or die (mysql_error($db));
				}

			}
		echo 'Support Manager security type Updated';
		visited($_SERVER['REMOTE_ADDR'], 'Visited:admin dashboard /User Security/Support Manager Security Updated', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 

} 

?>