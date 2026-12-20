<?php 
require_once('../config.php');
 // Connects to your Database 
 
 $campid=$_REQUEST['api_key'];
 
 $lead_adder=$_REQUEST['dispnumber'];
$lead_adder = substr($lead_adder, -10);
 $mobile=$_REQUEST['caller_id'];
$mobile = substr($mobile, -10);


$extension=$_REQUEST['extension'];
$call_duration=$_REQUEST['call_duration'];
$destination=$_REQUEST['destination'];
$action=$_REQUEST['action'];
//$pwd=$_REQUEST['pwd'];
//$PWD=$_REQUEST['PWD'];
//$password=$_REQUEST['password'];
//$PASSWORD=$_REQUEST['PASSWORD'];
//$call_id=$_REQUEST['call_id'];
$callid=$_REQUEST['callid'];
$start_time=$_REQUEST['start_time'];
$end_time=$_REQUEST['end_time'];
$timezone=$_REQUEST['timezone'];
$resource_url=$_REQUEST['resource_url'];
$type=$_REQUEST['type'];
//$uid=$_REQUEST['uid'];
//$UID=$_REQUEST['UID'];
//$userid=$_REQUEST['userid'];
//$USERID=$_REQUEST['USERID'];
//$apikey=$_REQUEST['apikey'];
//$api_key=$_REQUEST['api_key'];



/*
 $date=urlencode($_REQUEST['date']);
 $date = str_replace("%0A","+",$date);
 $date=  urldecode($date);
*/

 $check = mysql_query("SELECT * FROM user WHERE ivrid like '".$campid."' limit 0,1")or die(mysql_error());
 //Gives error if user dosen't exist
 $check2 = mysql_num_rows($check);
 if ($check2 == 0) {
echo "user doesnot exist!!";
    }
else{
	
while($info = mysql_fetch_array( $check )) 	
{
	
	
$query12="insert into lead_ivr(campid,mobile,extension,date,company) values('".$campid."','".$mobile."','".$extension."',date(now()),'".$info['company']."')";
$check2 = mysql_query($query12)or die(mysql_error());

//$query123="insert into lead_info(contact,date,company,source_ivr,lead_adder,assign_to,status) values('".$mobile."',date(now()),'".$info['company']."','yes','$lead_adder','NA','New Lead')";
//$check123 = mysql_query($query123)or die(mysql_error());


//sendsms($mobile,$message1);
}
echo "success";
}

 
 


 ?>