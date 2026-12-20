<?php 

include_once('chklogin.php');                   
//echo $_POST['serid']."<br>";
//echo $_POST['service']."<br>";
//echo $_POST['category']."<br>";
//echo $_POST['remark'];
if($_POST['datafor'] == 'rowupdate' ) //-----------====Code runs for Edit Service===--------------
{
	$qry_email="select * from services where service='".$_POST['service']."' and sno<>'".$_POST['serid']."' and company='".$_SESSION['company']."'";
//	echo $qry_email;
        $rs_email=$conn->query($qry_email);
	$num_email=$rs_email->num_rows;
	if($num_email==0)
	{    	
		 $query1="update services set service='".mysql_real_escape_string($_POST['service'])."',category='".mysql_real_escape_string($_POST['category'])."', remark='".mysql_real_escape_string($_POST['remark'])."', sac='".mysql_real_escape_string($_POST['sac'])."' where sno='".$_POST['serid']."' and company='".$_SESSION['company']."'";
		$rstrans = $conn->query($query1);
		if($rstrans)
		{echo "Service (".$_POST['service'].") information Updated.";}
		else
		{echo "something is wrong, Please try later !";}
	}
	else
	{
		print "This service is already exists, use another email";  
	}
}
else if($_POST['datafor'] == 'rowdelete' )  //-----------====Code runs for Delete Service===--------------
{
	$qry_email="select * from services where service='".$_POST['service']."' and sno = '".$_POST['serid']."'";
	$rs_email=$conn->query($qry_email);
	$num_email=$rs_email->num_rows;
	//echo $num_email;
	if($num_email==1)
	{    
		$query1="DELETE FROM services WHERE sno='".$_POST['serid']."' and company='".$_SESSION['company']."'";
		$rstrans = $conn->query($query1);
		if($rstrans)
		{
			echo "Serive (".$_POST['service'].") Deleted !";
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
else if($_POST['datafor'] == "validCusForm") {
$json = array();
 $category  = $uom = '';

   //* --- $_POST['category'] , $_POST['new_category'] , $_POST['service'] , $_POST['remark'] ,  ,  ,   ----*/
	$queryck1="select distinct category from services where category= '".mysql_real_escape_string($_POST['new_category'])."' and company='".$_SESSION['company']."'";
	$rstrans1 = mysql_query($queryck1, $db) or die (mysql_error($db));
	$num1=  mysql_num_rows($rstrans1);
	
	
	$uomquery ="select distinct uom from services where uom= '".mysql_real_escape_string($_POST['new_uom'])."' and company='".$_SESSION['company']."'";
	$resuom = mysql_query($uomquery, $db) or die (mysql_error($db));
	$num_rows =  mysql_num_rows($resuom);
	
	
    
	
	##if ($num1==0 && $num_rows == 0){
	if ($num1==0 ){
				 
			
			$queryck="select * from services where service= '".mysql_real_escape_string($_POST['service'])."' and category= '".mysql_real_escape_string($_POST['category'])."' and company='".$_SESSION['company']."'";
			$rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
			$num=  mysql_num_rows($rstrans);

			if ($num==0 && $_POST['service']!='' && $_POST['service']!=' ')
			{
				
			
				if(isset($_POST['category']) && $_POST['category']!='')	 
				{
					$category  = trim($_POST['category']);
					
					/* $query1="insert into services (service, category, remark, sac, company,company_id) values ('".mysql_real_escape_string($_POST['service'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['remark'])."','".mysql_real_escape_string($_POST['sac'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
					$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
					$error = 3 ;//Service  added ;  */
				}
				elseif($_POST['new_category']!='' || $_POST['new_category']==' ')
				{
					
					$category  = trim($_POST['new_category']);
					
					/* inser category into database */
					$query3="insert into pr_category (name, company,company_id) values ('".mysql_real_escape_string($_POST['new_category'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
					$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));
					
					
					/* $query3="insert into pr_category (name, company,company_id) values ('".mysql_real_escape_string($_POST['new_category'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
					$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));
					$query2="insert into services (service, category, remark, sac, company,company_id) values ('".mysql_real_escape_string($_POST['service'])."','".mysql_real_escape_string($_POST['new_category'])."','".mysql_real_escape_string($_POST['remark'])."','".mysql_real_escape_string($_POST['sac'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
					$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
					
					//visited($_SERVER['REMOTE_ADDR'], 'Visited:Admin Dashboard /Services/Add Services/Service Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	 

					$error = 4; //alert  service  added */
				}
				/*====Shree
				if(isset($_POST['new_uom']) && $_POST['new_uom'] != '' ){
					$uom = trim($_POST['new_uom']);
					
					/  * inser uom into database *  /
					$query3="insert into pr_uom (name, company,company_id) values ('".mysql_real_escape_string($uom)."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
					$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));
					
				} else if(isset($_POST['uom']) && $_POST['uom'] != '' ){
					$uom = trim($_POST['uom']);
				}
				====*/
				
				
				##if($category != '' && $uom != '') {
				if($category != '') {
					
					/* inser data into services table .......*/
					
					$query2="insert into services (service, category,gst, remark, sac, company,company_id,uom) values ('".mysql_real_escape_string($_POST['service'])."','".mysql_real_escape_string($category)."','".mysql_real_escape_string($_POST['gst'])."','".mysql_real_escape_string($_POST['remark'])."','".mysql_real_escape_string($_POST['sac'])."','".$_SESSION['company']."','".$_SESSION['company_id']."','".mysql_real_escape_string($uom)."')";
					
					$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
					
					
					//visited($_SERVER['REMOTE_ADDR'], 'Visited:Admin Dashboard /Services/Add Services/Service Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	 

					$error = 3; //alert  service  added */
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
	$error1 = $_POST['service'];
	$json[] = $error1;

	//echo $_POST['datafor']."<br />".$_POST['name']."<br />".$_POST['userid'];
	echo json_encode($json);
	die;
} 

?>