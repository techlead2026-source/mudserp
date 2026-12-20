<?php 

include_once('chklogin.php');                   
//echo $_REQUEST['serid']."<br>";
//echo $_REQUEST['service']."<br>";
//echo $_REQUEST['category']."<br>";
//echo $_REQUEST['remark'];
if($_REQUEST['datafor'] == 'rowupdate' ) //-----------====Code runs for Edit Service===--------------
{
	$qry_email="select * from services where service='".$_REQUEST['service']."' and sno<>'".$_REQUEST['serid']."' and company='".$_SESSION['company']."'";
//	echo $qry_email;
        $rs_email=$conn->query($qry_email);
	$num_email=$rs_email->num_rows;
	if($num_email==0)
	{    	
		 $query1="update services set service='".mysql_real_escape_string($_REQUEST['service'])."',category='".mysql_real_escape_string($_REQUEST['category'])."', remark='".mysql_real_escape_string($_REQUEST['remark'])."', sac='".mysql_real_escape_string($_REQUEST['sac'])."' where sno='".$_REQUEST['serid']."' and company='".$_SESSION['company']."'";
		$rstrans = $conn->query($query1);
		if($rstrans)
		{echo "Service (".$_REQUEST['service'].") information Updated.";}
		else
		{echo "something is wrong, Please try later !";}
	}
	else
	{
		print "This service is already exists, use another email";  
	}
}
else if($_REQUEST['datafor'] == 'rowdelete' )  //-----------====Code runs for Delete Service===--------------
{
	$qry_email="select * from services where service='".$_REQUEST['service']."' and sno = '".$_REQUEST['serid']."'";
	$rs_email=$conn->query($qry_email);
	$num_email=$rs_email->num_rows;
	//echo $num_email;
	if($num_email==1)
	{    
		$query1="DELETE FROM services WHERE sno='".$_REQUEST['serid']."' and company='".$_SESSION['company']."'";
		$rstrans = $conn->query($query1);
		if($rstrans)
		{
			echo "Serive (".$_REQUEST['service'].") Deleted !";
		}
		
	}
	
 
}
else if($_REQUEST['datafor'] == 'cusAdd' )  //-----------====Code runs for Add Service===--------------
{
	//echo $_REQUEST['name'];
	//echo $_REQUEST['userid'];
	//echo $_REQUEST['contact'];
	//echo $_REQUEST['email'];
	//echo $_REQUEST['address'];
  	
	$queryck="select * from Service where name= '".mysql_real_escape_string($_REQUEST['name'])."' and company_id='".$_SESSION['company_id']."'";
	$rstrans = $conn->query($queryck);
	$num=  $rstrans->num_rows;

	if ($num==0 && $_REQUEST['name']!='' && $_REQUEST['name']!=' ')
	{	 

		$qry_email="select * from Service where email='".$_REQUEST['email']."'";
		$rs_email=$conn->query($qry_email);
		$num_email=$rs_email->num_rows;
		if($num_email==0)
		{
				
		$query1="insert into Service (name,userid,contact,email,password,address,company,company_id) 
		values ('".mysql_real_escape_string($_REQUEST['name'])."','".mysql_real_escape_string($_REQUEST['userid'])."',
			'".mysql_real_escape_string($_REQUEST['contact'])."' ,'".mysql_real_escape_string($_REQUEST['email'])."','NA','".mysql_real_escape_string($_REQUEST['address'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";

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
else if($_REQUEST['datafor'] == "validCusForm") {
$json = array();
   //* --- $_REQUEST['category'] , $_REQUEST['new_category'] , $_REQUEST['service'] , $_REQUEST['remark'] ,  ,  ,   ----*/
	$queryck1="select distinct category from services where category= '".mysql_real_escape_string($_REQUEST['new_category'])."' and company='".$_SESSION['company']."'";
	$rstrans1 = mysql_query($queryck1, $db) or die (mysql_error($db));
	$num1=  mysql_num_rows($rstrans1);

	if ($num1==0)
	{
				 
			
			$queryck="select * from services where service= '".mysql_real_escape_string($_REQUEST['service'])."' and category= '".mysql_real_escape_string($_REQUEST['category'])."' and company='".$_SESSION['company']."'";
			$rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
			$num=  mysql_num_rows($rstrans);

			if ($num==0 && $_REQUEST['service']!='' && $_REQUEST['service']!=' ')
			{
			
				if($_REQUEST['category']!='' || $_REQUEST['category']==' ')	 
				{
					$query1="insert into services (service, category, remark, sac, company,company_id) values ('".mysql_real_escape_string($_REQUEST['service'])."','".mysql_real_escape_string($_REQUEST['category'])."','".mysql_real_escape_string($_REQUEST['remark'])."','".mysql_real_escape_string($_REQUEST['sac'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
					$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
					$error = 3 ;//Service  added ; 
				}
				elseif($_REQUEST['new_category']!='' || $_REQUEST['new_category']==' ')
				{
					$query3="insert into pr_category (name, company,company_id) values ('".mysql_real_escape_string($_REQUEST['new_category'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
					$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));
					$query2="insert into services (service, category, remark, sac, company,company_id) values ('".mysql_real_escape_string($_REQUEST['service'])."','".mysql_real_escape_string($_REQUEST['new_category'])."','".mysql_real_escape_string($_REQUEST['remark'])."','".mysql_real_escape_string($_REQUEST['sac'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
					$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
					//visited($_SERVER['REMOTE_ADDR'], 'Visited:Admin Dashboard /Services/Add Services/Service Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	 

					$error = 4; //alert  service  added
				}

			 
			}
			else
			{
				$error = 2; //alert  service  added
			}
	}
	else
	{
		$error = 1; //Service Category already exist, please select it from drop down")
	}

    


	$json[] = $error;
	$error1 = $_REQUEST['service'];
	$json[] = $error1;

	//echo $_REQUEST['datafor']."<br />".$_REQUEST['name']."<br />".$_REQUEST['userid'];
	echo json_encode($json);
	die;
} 

?>