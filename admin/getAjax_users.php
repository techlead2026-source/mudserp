<?php 

include_once('chklogin.php');                   
//echo $_POST['serid']."<br>";
//echo $_POST['service']."<br>";
//echo $_POST['category']."<br>";
//echo $_POST['remark'];
//-----------------------------------------------sms function 
//function sendsms($number,$msg)
//function sendsms($number,$msg,$userid,$pswd,$sms_api,$senderid)
//{
//
//global $sms_api;
//$api=$sms_api;//set your api here
////echo $api."<br>";
////$domain="smsby2.in";//set your domain here
//global $userid;
//$username=$userid;//set your username here
////echo $username."<br>";
//global $pswd;
//$password=$pswd;//set your password here
////echo $password."<br>";
////$route="T";//set your route here
//global $senderid;
//$sender=$senderid;//set your sender id here
////echo $sender."<br>";
//
//$number = urlencode($number);
////echo $number."<br>";
//$msg = urlencode($msg);
////echo $msg."<br>";
//
//$api = str_replace("[@username]",$username,$api);
////echo $api."<br>";
//$api = str_replace("[@password]",$password,$api);
////echo $api."<br>";
//$api = str_replace("[@sender]",$sender,$api);
////echo $api."<br>";
//$api = str_replace("[@number]",$number,$api);
////echo $api."<br>";
//$api = str_replace("[@msg]",$msg,$api);
//
//$url=$api;
////echo $url.'<br>';
////$aa=file_get_contents($url);
//$ch = curl_init();
//curl_setopt($ch, CURLOPT_URL, $url);
//curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//$output = curl_exec($ch);
//curl_close($ch);
////return $output;
//}

function sendsms($number,$msg)
{
global $sms_api;
$api=$sms_api;//set your api here
//echo $api."<br>";
//$domain="smsby2.in";//set your domain here
global $userid;
$username=$userid;//set your username here
//echo $username."<br>";
global $pswd;
$password=$pswd;//set your password here
//echo $password."<br>";
//$route="T";//set your route here
global $senderid;
$sender=$senderid;//set your sender id here
//echo $sender."<br>";

$number = urlencode($number);
//echo $number."<br>";
$msg = urlencode($msg);
//echo $msg."<br>";

$api = str_replace("[@username]",$username,$api);
//echo $api."<br>";
$api = str_replace("[@password]",$password,$api);
//echo $api."<br>";
$api = str_replace("[@sender]",$sender,$api);
//echo $api."<br>";
$api = str_replace("[@number]",$number,$api);
//echo $api."<br>";
$api = str_replace("[@msg]",$msg,$api);

$url=$api;
$aa=file_get_contents($url);
}

//-----------------------------------------------sms function 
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
					$phonenumber='';
					//-------------- FINDING USERID DUPLICACY -----------------------------
					$queryck="select * from user where userid= '".$_POST['userid']."'";
					$rsck = mysql_query($queryck, $db) or die (mysql_error($db));
					$num=  mysql_num_rows($rsck);
					if ($num==0)
					{
                                            $phonenumber = $_POST['contact'];
						$s_date = date('Y-m-d');
					$e_date = date('Y-m-d', strtotime('+1 year', strtotime($s_date)));	 
						$query1="insert into user (name,userid,department, password,level,company,company_id,mobile,email,manager,account,lead,support,work,hr,s_date,e_date) 
						values ('".mysql_real_escape_string($_POST['username'])."','".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['department'])."','".mysql_real_escape_string($_POST['psw'])."','user' ,'".mysql_real_escape_string($_SESSION['company'])."','".$rowre['company_id']."','".$_POST['contact']."','".$_POST['email']."','".$_POST['manager']."','".$rowre['account']."','".$rowre['lead']."','".$rowre['support']."','".$rowre['work']."','".$rowre['hr']."','".$s_date."','".$e_date."')";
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
                                        if($phonenumber!='')
                                        {
                                            $qryuser="select * from user where level='admin' and company='".$_SESSION['company']."'";
      $rsuser = mysql_query($qryuser, $db) or die (mysql_error($db));
      $rowuser = mysql_fetch_assoc($rsuser);
	    $senderid = $rowuser['ivr_sndr'];
            $qry_api="SELECT partners.sms_api as api,partners.sms_userid as userid,partners.sms_password as password FROM partners,user WHERE partners.partner_id=user.r_type and user.company_id='".$_SESSION['company_id']."'";
//echo $qry_api;

   $rs_api=mysql_query($qry_api,$db);
   $row_api=mysql_fetch_assoc($rs_api);
   $sms_api=$row_api['api'];
//                                echo $sms_api;
   $userid=$row_api['userid'];
   $pswd=$row_api['password'];
  $message = "Hey, Welcome to Goodpick BORG, Your User ".$_POST['userid']." & Passwprd-".$_POST['psw'].". Do not share your pwd to anyone to avoid misuse of your account. Thanks"; 
//   sendsms($number,$msg,$userid,$pswd,$sms_api,$senderid);   
   sendsms($phonenumber,$message);
   $error35="doneww";
                                        }


	$json[] = $error;
	$error1 = $_POST['userid']."ph".$phonenumber."er".$error35;
	$json[] = $error1;
	$json[] = $error35;

	//echo $_POST['datafor']."<br />".$_POST['name']."<br />".$_POST['userid'];
	echo json_encode($json);
	die;
} 
   
//                                echo $msg;
?>