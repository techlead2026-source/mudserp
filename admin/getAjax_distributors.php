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
   //* --- username || enterprise_name || contact || userid || email || psw || vat || tin || s_tax || address 
					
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
					$s_date = date('Y-m-d');
					$e_date = date('Y-m-d', strtotime('+1 year', strtotime($s_date)));
						$query1="insert into user (name,userid,password,level,company,company_id,mobile,email,account,lead,support,work,hr,s_date,e_date) 
						values ('".mysql_real_escape_string($_POST['username'])."','".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['psw'])."','distributor' ,'".mysql_real_escape_string($_SESSION['company'])."','".$rowre['company_id']."','".$_POST['contact']."','".$_POST['email']."','".$rowre['account']."','".$rowre['lead']."','".$rowre['support']."','".$rowre['work']."','".$rowre['hr']."','".$s_date."','".$e_date."')";
						$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

						if($rstrans)
						{
						$select_id="SELECT sno FROM user WHERE userid='".mysql_real_escape_string($_POST['userid'])."'";
						$rs_id = mysql_query($select_id, $db);
						$row_id = mysql_fetch_array($rs_id);
						$id = $row_id['sno'];
						
						$insert_distributor="INSERT INTO distributors(id,enterprise_name,distributor_level,sales_manager,vat,tin,s_tax,address,company_id) values ('".$id."','".mysql_real_escape_string($_POST['enterprise_name'])."','".mysql_real_escape_string($_POST['distributor_level'])."','".mysql_real_escape_string($_POST['sales_manager'])."','".mysql_real_escape_string($_POST['vat'])."','".mysql_real_escape_string($_POST['tin'])."','".mysql_real_escape_string($_POST['s_tax'])."','".mysql_real_escape_string($_POST['address'])."','".$_SESSION['company_id']."')";
						$exe_insert=mysql_query($insert_distributor);
							visited($_SERVER['REMOTE_ADDR'], 'Visited:Distributor Management/Add Distributor Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 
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

?>