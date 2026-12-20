<?php 

include_once('chklogin.php');

//echo $_POST['userid']."<br>";
//echo $_POST['password']."<br>";
//echo $_POST['mobile']."<br>";
//echo $_POST['email'];
//echo $_POST['cus_id'];
if($_POST['datafor'] == 'rowupdate' ) //-----------====Code runs for Edit Vendor===--------------
{
	$qry_email="select * from vendor where email='".$_POST['email']."' and sno<>'".$_POST['cus_id']."'";
	$rs_email=$conn->query($qry_email);
	$num_email=$rs_email->num_rows;
	if($num_email==0)
	{    	
		$query1="update vendor set contact='".mysqli_real_escape_string($_POST['mobile'])."' ,userid='".mysqli_real_escape_string($_POST['userid'])."' ,email='".mysqli_real_escape_string($_POST['email'])."' where sno='".$_POST['cus_id']."' and company='".$_SESSION['company']."'";
		$rstrans = $conn->query($query1);
		if($rstrans)
		{echo "Vendor (".$_POST['userid'].") information Updated.";}
		else
		{echo "something is wrong, Please try later !";}
	}
	else
	{
		print "This email is already exists, use another email";  
	}
}
else if($_POST['datafor'] == 'rowdelete' )  //-----------====Code runs for Delete Vendor===--------------
{
	//echo "Vendor(".$_POST['userid'].") information Deleted.";
	$qry_email="select * from vendor where email='".$_POST['email']."' and sno = '".$_POST['cus_id']."'";
	$rs_email=$conn->query($qry_email);
	$num_email=$rs_email->num_rows;
	//echo $num_email;
	if($num_email==1)
	{    
		$query1="DELETE FROM vendor WHERE sno='".$_POST['cus_id']."' and company='".$_SESSION['company']."'";
		$rstrans = $conn->query($query1);
		if($rstrans)
		{
			echo "Vendor (".$_POST['userid'].") Deleted !";
		}
		
	}
	
 
}
else if($_POST['datafor'] == 'cusAdd' )  //-----------====Code runs for Add Vendor===--------------
{
	//echo $_POST['name'];
	//echo $_POST['userid'];
	//echo $_POST['contact'];
	//echo $_POST['email'];
	//echo $_POST['address'];
  	
	$queryck="select * from Vendor where name= '".mysqli_real_escape_string($_POST['name'])."' and company_id='".$_SESSION['company_id']."'";
	$rstrans = $conn->query($queryck);
	$num=  $rstrans->num_rows;

	if ($num==0 && $_POST['name']!='' && $_POST['name']!=' ')
	{	 

		$qry_email="select * from Vendor where email='".$_POST['email']."'";
		$rs_email=$conn->query($qry_email);
		$num_email=$rs_email->num_rows;
		if($num_email==0)
		{
				
		$query1="insert into Vendor (name,userid,contact,email,password,address,company,company_id) 
		values ('".mysqli_real_escape_string($_POST['name'])."','".mysqli_real_escape_string($_POST['userid'])."',
			'".mysqli_real_escape_string($_POST['contact'])."' ,'".mysqli_real_escape_string($_POST['email'])."','NA','".mysqli_real_escape_string($_POST['address'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";

				$conn->query($query1);
			visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Customers/Add Vendor/Vendor Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
			print "Vendor successfully added";  
		}
		else
		{
			print "This email is already exists, use another email.";  
		}	
	}
	else
	{
		print "Vendor already exists"; 
	}
			 
	
	
 
}
else if($_POST['datafor'] == "validCusForm") {
$json = array();
   /* $res = $conn->query("SELECT * FROM user_post ORDER  BY post_date DESC"); while($row=$res->fetch_assoc()) {         $json[]=$row;   } */
 
	if ( $_POST['name']!='' && $_POST['name']!=' ') //------ name valid empty
	{	 
		$queryck="select * from vendor where name= '".mysqli_real_escape_string($_POST['name'])."' and company_id='".$_SESSION['company_id']."'";
		$rstrans = $conn->query($queryck);
		$num=  $rstrans->num_rows;
		
		if($num==0) //------ name valid exists
		{
			if ( $_POST['email']!='' && $_POST['email']!=' ') //------ email valid empty
			{
				//-------------------
				$qry_email="select * from vendor where email='".$_POST['email']."'";
				$rs_email=$conn->query($qry_email);
				$num_email=$rs_email->num_rows;
				if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) === false) //------ email valid exists
				{
					if($num_email==0)
					{
						
					$query1="insert into vendor (name,userid,contact,email,company,company_id) 
					values ('".mysqli_real_escape_string($_POST['name'])."','".mysqli_real_escape_string($_POST['userid'])."',
						'".mysqli_real_escape_string($_POST['contact'])."' ,'".mysqli_real_escape_string($_POST['email'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";

					$conn->query($query1);
					visited($_SERVER['REMOTE_ADDR'], 'Visited:Admin Dashboard/Vendors/Add Vendor/Vendor Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
					$error =  6 ; //----- Vendor Successfully added.
					$error1 = $_POST['name'];
					}
					else
					{
					$error =  5 ; //-----if Email already exists.
					}	
				}
				else
				{
				$error = 4; // invalid email
				}
				//--------------
			} 
			else 
			{
				$error = 3;// Email can't be empty .
			}
			
		}
		else
		{
			$error =  2 ;  //-----if Name Alredy exists .
		}

	}
	else{
		$error= 1; // Name can't be empty .
	}


	$json[] = $error;
	$json[] = $error1;

	//echo $_POST['datafor']."<br />".$_POST['name']."<br />".$_POST['userid'];
	echo json_encode($json);
	die;
} 

?>