<?php 

include_once('chklogin.php');                   
//echo $_POST['serid']."<br>";
//echo $_POST['service']."<br>";
//echo $_POST['category']."<br>";
//echo $_POST['remark'];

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
//echo $url.'<br>';
$aa=file_get_contents($url);
}


if($_POST['datafor'] == "send_email") {
	$json = array();
	// send_email , customer , email , subject , emailMsg 
		$qry_info="select * from company_info where company_id='".$_SESSION['company_id']."'";
		$rs_info = mysql_query($qry_info, $db) or die (mysql_error($db));
		$row_info = mysql_fetch_assoc($rs_info);
					  
		if($row_info['email_alert_sup']==1)
		{
			if($row_info['email_alert_user']==1)
		    {
	
			  $from_name = $_SESSION['company'];
			  $from_mail = $_POST['email'];
			  $headers = "From: ".$from_name." <".$from_mail.">\r\n";
			  $headers .= "Content-type: text/html\r\n";
			  $subject = $_POST['subject'];
			  $message = $_POST['emailMsg']; 

			  if($_POST['customer']=='All')
			  {
				  $qry_mail="select email from customer where company_id='".$_SESSION['company_id']."'";
				  $rs_mail = mysql_query($qry_mail, $db) or die (mysql_error($db));
				while($row_mail = mysql_fetch_assoc($rs_mail))
				{
					$to = $row_mail['email'];
					//echo $to;
					mail($to,$subject,$message,$headers);
				} 
			  }
		      else{
					$to = $_POST['customer'];
					//echo $to;
					mail($to,$subject,$message,$headers);
			  }
			  visited($_SERVER['REMOTE_ADDR'], 'Visited:admin dashboard / Vconnect /Email Sent', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 
			  $error = 3; // Your Email sent successfully");</script>';  
			}
			else{
				$error = 2;  // Your Email Setting for vconnect is Deactivated, Please activate it first then try again.");window.location="edit_profile.php"</script>';     
			}
		}
		else{
			$error = 1; //Your Email Setting for vconnect is Deactivated, Please contact USM Support.");</script>';     
		}
	
	$json[] = $error;
	echo json_encode($json);
	die;
} 




if($_POST['datafor'] == "payment_alert") {
	$json = array();
	// payment_alert , customer , services 
		$qry_info="select * from company_info where company_id='".$_SESSION['company_id']."'";
		$rs_info = mysql_query($qry_info, $db) or die (mysql_error($db));
		$row_info = mysql_fetch_assoc($rs_info);

	if($row_info['sms_alert_sup']==1)
	{
		if($row_info['sms_alert_user']==1)
		{
			$date = date("Y-m-d");
			$senderid = $row_info['sms_senderid'];
			$userid = $row_info['sms_userid'];
			$pswd = $row_info['sms_pswd'];
		    if($_POST['customer']=='All')
		    {
			    $qry_name="select name,userid,contact from customer where company_id='".$_SESSION['company_id']."'";
				//echo $qry_name;
				$rs_name=mysql_query($qry_name) or die(mysql_error($db));
				while($row_name=mysql_fetch_array($rs_name))
				{
					$qrysales="select sum(od) as od from sales where od > 1.00 and due_date <='".$date."' and due_date<>'0000-00-00' and customer='".$row_name['name']."' and service like '%".$_POST['service']."%' and company='".$_SESSION['company']."'";
					$rssales = mysql_query($qrysales, $db) or die (mysql_error($db));
					$rowsales = mysql_fetch_array($rssales);

					if($rowsales['od']>=1)
					{
						$message = 'Dear '.$row_name['userid'].', please pay your due balance Rs'.$rowsales['od'].' in time. Please ignore if already paid. Thanks -'.$_SESSION['company'];
						$mobile = $row_name['contact'];

						//echo $mobile."<br>";
						//echo $message."<br>";
						//echo $senderid."<br>";
						//echo $userid."<br>";
						//echo $pswd."<br>";

						/****************************************
						*Begin selecting business partner SMS API
						*****************************************/

						$qry_api="SELECT partners.sms_api as api FROM partners,user WHERE partners.partner_id=user.r_type and user.company_id='".$_SESSION['company_id']."'";
						//echo $qry_api;
						$rs_api=$conn->query($qry_api);
						$row_api=$rs_api->fetch_assoc();
						$sms_api=$row_api['api'];

						/****************************************
						*End selecting business partner SMS API
						*****************************************/

						sendsms($mobile,$message);
					}
				}
			}
		    else {
				 /**********************
				 * SMS code
				 **********************/
				$qry_name="select name,userid,contact from customer where email='".$_POST['customer']."' and company_id='".$_SESSION['company_id']."'";
				//echo $qry_name;
				$rs_name=mysql_query($qry_name) or die(mysql_error($db));
				$row_name=mysql_fetch_array($rs_name);
				//echo $row_name['userid']."<br>";
				$qrysales="select sum(od) as od from sales where od > 1.00 and due_date <='".$date."' and due_date<>'0000-00-00' and customer='".$row_name['name']."' and service like '%".$_POST['service']."%' and company='".$_SESSION['company']."'";
				$rssales = mysql_query($qrysales, $db) or die (mysql_error($db));
				$rowsales = mysql_fetch_array($rssales);
				//echo $rowsales['od']."<br>";
				if($rowsales['od']>=1)
				{
					$message = 'Dear '.$row_name['userid'].', please pay your due balance Rs'.$rowsales['od'].' in time. Please ignore if already paid. Thanks -'.$_SESSION['company'];
					$mobile = $row_name['contact'];
					sendsms($mobile,$message);
				}
		    }
		    //visited($_SERVER['REMOTE_ADDR'], 'Visited:admin dashboard / Vconnect /Payment Alert sms Sent', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 

		    $error = 3; //Your SMS sent successfully.  
		}
		else{
			$error = 2; //Your SMS Setting for vconnect is Deactivated, Please activate it first then try again.   
		}
	}
	else{
		$error = 1; //Your SMS Setting for vconnect is Deactivated, Please contact USM Support.     
	}

  
	
	$json[] = $error;
	echo json_encode($json);
	die;
} 




if($_POST['datafor'] == "other_sms") {
	$json = array();
	// other_sms , customer , message 
	$qry_info="select * from company_info where company_id='".$_SESSION['company_id']."'";
	$rs_info = mysql_query($qry_info, $db) or die (mysql_error($db));
	$row_info = mysql_fetch_assoc($rs_info);

	if($row_info['sms_alert_sup']==1)
	{
		if($row_info['sms_alert_user']==1)
		{
		  $senderid = $row_info['sms_senderid'];
		  $userid = $row_info['sms_userid'];
		  $pswd = $row_info['sms_pswd'];
		  $message = $_POST['message'];
		  if($_POST['customer']=='All')
		  {
			$qry_name="select name,userid,contact from customer where company_id='".$_SESSION['company_id']."'";
			//echo $qry_name;
			$rs_name=mysql_query($qry_name) or die(mysql_error($db));
			while($row_name=mysql_fetch_array($rs_name))
			{

				$mobile = $row_name['contact'];

				/****************************************
				*Begin selecting business partner SMS API
				*****************************************/

					$qry_api="SELECT partners.sms_api as api FROM partners,user WHERE partners.partner_id=user.r_type and user.company_id='".$_SESSION['company_id']."'";
					//echo $qry_api;
					$rs_api=$conn->query($qry_api);
					$row_api=$rs_api->fetch_assoc();
					$sms_api=$row_api['api'];

				/****************************************
				*End selecting business partner SMS API
				*****************************************/

				sendsms($mobile,$message);
			}
		  }
		  else {
				 /**********************
				 * SMS code
				 **********************/
				$qry_name="select name,userid,contact from customer where email='".$_POST['customer']."' and company_id='".$_SESSION['company_id']."'";
				//echo $qry_name;
				$rs_name=mysql_query($qry_name) or die(mysql_error($db));
				$row_name=mysql_fetch_array($rs_name);

				$mobile = $row_name['contact'];

				sendsms($mobile,$message);
			}
		  visited($_SERVER['REMOTE_ADDR'], 'Visited:Vconnect/Other SMS/SMS Sent', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);      
		  $error = 3; //Your SMS sent successfully");</script>';  
	    }
	    else{
			$error = 2; //Your SMS Setting for vconnect is Deactivated, Please activate it first then try again.");window.location="edit_profile.php"</script>';     
	    }
	}
	else{
		$error = 1; //Your SMS Setting for vconnect is Deactivated, Please contact USM Support.");</script>';     
	}	
	
	$json[] = $error;
	echo json_encode($json);
	die;
} 
?>