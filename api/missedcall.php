<?php 


require_once('../config.php');
 // Connects to your Database 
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
 $campid=$_REQUEST['campid'];
 $mobile=$_REQUEST['mobile'];
$comp_phone = $_REQUEST['missed_call_number'];
if($comp_phone=='')
{
    $comp_phone = "Missed Call";
    $avver="";
}
else{
    $avver = "and missedcall_number='".mysql_real_escape_string($comp_phone)."'";
}
	/*
 $date=urlencode($_REQUEST['date']);
 $date = str_replace("%0A","+",$date);
 $date=  urldecode($date);
*/
$av="";
 $check = mysql_query("SELECT * FROM user WHERE ivrid like '".mysql_real_escape_string($campid)."' $avver limit 0,1")or die(mysql_error());
 //Gives error if user dosen't exist
 $check2 = mysql_num_rows($check);
 if ($check2 == 0) {
echo "user doesnot exist!!";
    }
else{
	
while($info = mysql_fetch_array( $check )) 	
{
if($info['level'] == 'admin')
{
    $av="";
  $assing_user ='NA';   
}
else{
    $av="userlevel";
  $assing_user = $info['name']; 
}
	
$query12="insert into lead_ivr(campid,mobile,date,company) values('".$campid."','".$mobile."',date(now()),'".$info['company']."')";
$check2 = mysql_query($query12)or die(mysql_error());

$query123="insert into lead_info(contact,date,company,source_ivr,lead_adder,assign_to,status) values('".$mobile."',date(now()),'".$info['company']."','yes','".$comp_phone."','".$assing_user."','New Lead')";
$check123 = mysql_query($query123)or die(mysql_error());
//--- Start code for sending SMS
if($info['lead_sms_alert'] == 'Yes')
{
if($info['lead_sms'] == 'Activate')
{
$qry_sms = "select * from user_lead where company='".$info['company']."'";
$rs_sms = mysql_query($qry_sms);
$row_sms = mysql_fetch_array($rs_sms);
$sms_customer = $row_sms['ivr_msg'];
$sms_company = $row_sms['sms_company'];
$mobile = $_REQUEST['mobile'];	
$mobile_company = $row_sms['mis_mobile'];
$senderid = $row_sms['mis_snd'];
$userid = $row_sms['mis_uid'];
$pswd = $row_sms['mis_pwd'];
//echo $mobile."<br>";
//echo $message."<br>";
//echo $senderid."<br>";

/****************************************
*Begin selecting business partner SMS API
*****************************************/

$qry_api="SELECT partners.sms_api as api FROM partners,user WHERE partners.partner_id=user.r_type and user.company_id='".$info['company_id']."'";
//echo $qry_api;
$rs_api=$conn->query($qry_api);
$row_api=$rs_api->fetch_assoc();
$sms_api=$row_api['api'];
//echo $sms_api;
/****************************************
*End selecting business partner SMS API
*****************************************/
if($mobile){
   sendsms($mobile,$sms_customer); 
}

if($av="userlevel")
{
//  sendsms($comp_phone,$sms_company);  
}
else{
// sendsms($mobile_company,$sms_company);   
}

}
}
//--- Stop code for sending SMS
echo "MIssed call success";
  }
  }

 ?>