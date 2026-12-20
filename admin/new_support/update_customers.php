<?php 

include_once('chklogin.php');

//echo $_POST['userid']."<br>";
//echo $_POST['password']."<br>";
//echo $_POST['mobile']."<br>";
//echo $_POST['email'];
//echo $_POST['cus_id'];
if($_POST['datafor'] == 'rowupdate' ) //-----------====Code runs for Edit customer===--------------
{
	$qry_email="select * from customer where email='".$_POST['email']."' and sno<>'".$_POST['cus_id']."'";
	$rs_email=$conn->query($qry_email);
	$num_email=$rs_email->num_rows;
	if($num_email==0)
	{    	
		$query1="update customer set contact='".mysqli_real_escape_string($conn, $_POST['mobile'])."' ,userid='".mysqli_real_escape_string($conn, $_POST['userid'])."' ,email='".mysqli_real_escape_string($conn, $_POST['email'])."',password='".mysqli_real_escape_string($conn,$_POST['password'])."' where sno='".$_POST['cus_id']."' and company='".$_SESSION['company']."'";
		$rstrans = $conn->query($query1);
		if($rstrans)
		{echo "Customer(".$_POST['userid'].") information Updated.";}
		else
		{echo "something is wrong, Please try later !";}
	}
	else
	{
		print "This email is already exists, use another email";  
	}
}
else if($_POST['datafor'] == 'rowdelete' )  //-----------====Code runs for Delete customer===--------------
{
	//echo "Customer(".$_POST['userid'].") information Deleted.";
	$qry_email="select * from customer where email='".$_POST['email']."' and sno = '".$_POST['cus_id']."'";
	$rs_email=$conn->query($qry_email);
	$num_email=$rs_email->num_rows;
	//echo $num_email;
	if($num_email==1)
	{    
		$query1="DELETE FROM customer WHERE sno='".$_POST['cus_id']."' and company='".$_SESSION['company']."'";
		$rstrans = $conn->query($query1);
		if($rstrans)
		{
			echo "Customer(".$_POST['userid'].") Deleted !";
		}
	 visited($_SERVER['REMOTE_ADDR'], 'Visited:Support/customers Details/Customers successfully Deleted'.$_POST['userid'], $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
	
	}
	
 
}
else if($_POST['datafor'] == 'cusAdd' )  //-----------====Code runs for Add customer===--------------
{
	//echo $_POST['name'];
	//echo $_POST['userid'];
	//echo $_POST['contact'];
	//echo $_POST['email'];
	//echo $_POST['address'];
  	
	$queryck="select * from customer where name= '".mysqli_real_escape_string($conn, $_POST['name'])."' and company_id='".$_SESSION['company_id']."'";
	$rstrans = $conn->query($queryck);
	$num=  $rstrans->num_rows;

	if ($num==0 && $_POST['name']!='' && $_POST['name']!=' ')
	{	 

		$qry_email="select * from customer where email='".$_POST['email']."'";
		$rs_email=$conn->query($qry_email);
		$num_email=$rs_email->num_rows;
		if($num_email==0)
		{
				
		$query1="insert into customer (name,userid,contact,email,password,address,company,company_id,converter) 
		values ('".mysqli_real_escape_string($conn, $_POST['name'])."','".mysqli_real_escape_string($conn, $_POST['userid'])."',
			'".mysqli_real_escape_string($_POST['contact'])."' ,'".mysqli_real_escape_string($_POST['email'])."','1234','".mysqli_real_escape_string($conn, $_POST['address'])."','".$_SESSION['company']."','".$_SESSION['company_id']."','".$_SESSION['user_id']."')";

				$conn->query($query1);
			visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Customers/Add Customer/Customer Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
			print "Customer successfully added";  
		}
		else
		{
			print "This email is already exists, use another email.";  
		}	
	}
	else
	{
		print "Customer already exists"; 
	}
			 

}
else if($_POST['datafor'] == "validCusForm") {
$json = array();
   /* $res = $conn->query("SELECT * FROM user_post ORDER  BY post_date DESC"); while($row=$res->fetch_assoc()) {         $json[]=$row;   } */
 
	if ( $_POST['name']!='' && $_POST['name']!=' ') //------ name valid empty
	{	 
		$queryck="select * from customer where name= '".mysqli_real_escape_string($conn, $_POST['name'])."' and company_id='".$_SESSION['company_id']."'";
		$rstrans = $conn->query($queryck);
		$num=  $rstrans->num_rows;
		
		if($num==0) //------ name valid exists
		{
			if ( $_POST['email']!='' && $_POST['email']!=' ') //------ email valid empty
			{
				//-------------------
				$qry_email="select * from customer where email='".$_POST['email']."'";
				$rs_email=$conn->query($qry_email);
				$num_email=$rs_email->num_rows;
				if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) === false) //------ email valid exists
				{
					if($num_email==0)
					{
						
					$query1="insert into customer (name,userid,contact,email,password,address,company,company_id) 
					values ('".mysqli_real_escape_string($conn, $_POST['name'])."','".mysqli_real_escape_string($conn, $_POST['userid'])."',
						'".mysqli_real_escape_string($conn, $_POST['contact'])."' ,'".mysqli_real_escape_string($conn, $_POST['email'])."','1234','".mysqli_real_escape_string($conn, $_POST['address'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";

					$conn->query($query1);
					visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Customers/Add Customer/Customer Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
					$error =  6 ; //----- Customer Successfully added.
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

	//echo $_POST['datafor']."<br />".$_POST['name']."<br />".$_POST['userid'];
	echo json_encode($json);
	die;
} 

?>