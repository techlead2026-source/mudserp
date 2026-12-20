<?php
include_once('chklogin.php');
	set_time_limit(60);
function sendsms($number,$msg)
{
$domain="smsby2.in";//set your domain here
global $userid;
$username=$userid;//set your username here
global $pswd;
$password=$pswd;//set your password here
$route="T";//set your route here
global $senderid;
$sender=$senderid;//set your sender id here
$url="http://$domain/sendsms.php?username=$username&password=$password&sender=$sender&mobile=".urlencode($number)."&message=".urlencode($msg)."&route=$route";
$aa=file_get_contents($url);

//echo "<script>alert(".$url.")</script>";
}
	
if(isset($_POST['submit_pre']) and isset($_POST['userid']) and isset($_POST['company']) and isset($_POST['name']) and isset($_POST['submit_pre']) and isset($_POST['password']) and isset($_POST['contact']) and isset($_POST['mail']))
{
$password = $_POST['password'];	
$mail = $_POST['mail'];	
	
$queryck="select * from user where userid= '".mysql_real_escape_string($_POST['userid'])."' or company='".mysql_real_escape_string($_POST['company'])."'";
$rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
$num=  mysql_num_rows($rstrans);
if ($num==0){

$s_date=date("Y-m-d");
$exp_date=date("Y-m-d",strtotime("+7 days"));
$year = date("Y")+5;
$month = date("m-d");
$e_date = $year."-".$month;


$qry_cmpy="insert into company_info(company_name) value('".mysql_real_escape_string($_POST['company'])."')";
$exe_cmpy= mysql_query($qry_cmpy, $db)  or die (mysql_error($db));

$qry_id="select max(company_id) as company_id from company_info where company_name='".mysql_real_escape_string($_POST['company'])."'";
$rs_id=mysql_query($qry_id, $db) or die(mysql_error($db));
$row_id=mysql_fetch_array($rs_id);
$company_id=$row_id['company_id'];	

$check = mysql_query("SELECT partner_id FROM partners WHERE url like '".$_SERVER['HTTP_HOST']."'");
 $cnt=  mysql_num_rows($check);
 if ($cnt>0)
 {
     $row=  mysql_fetch_assoc($check);
     $partner=$row['partner_id'];
 }
else
{
    $partner='partner001';
}	
		
$query1="insert into user (r_type,name,userid,password,level,company,company_id,mobile,email,s_date,e_date,account,lead,support,user_no,email_alert,sms_alert) 
	values ('".$partner."','".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['password'])."','admin' ,'".mysql_real_escape_string($_POST['company'])."','".$company_id."','".mysql_real_escape_string($_POST['contact'])."','".mysql_real_escape_string($_POST['mail'])."','".$s_date."','".$e_date."','yes','yes','yes','0','Yes','Yes')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

$query2="insert into licence_info (company,company_id,partner_id,acc_cre,acc_exp,lead_cre,lead_exp,support_cre,support_exp) 
	values ('".mysql_real_escape_string($_POST['company'])."','".$company_id."','".$partner."','".$s_date."','".$exp_date."','".$s_date."','".$exp_date."','".$s_date."','".$exp_date."')";
$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));

/****************
 * SMS and email
 *******************/
$qry_partner="SELECT * FROM partners WHERE url like '".$_SERVER['HTTP_HOST']."'";
$rs_partner = mysql_query($qry_partner, $db) or die (mysql_error($db));
$row_partner = mysql_fetch_array($rs_partner);

$userid=$row_partner['sms_userid'];
$pswd=$row_partner['sms_password'];
$senderid=$row_partner['sms_senderid'];
$alert_email=$row_partner['alert_email'];


$mobile = $_POST['contact'];
$message1 = "Welcome to the ".$_SERVER['HTTP_HOST']." Network in India. Your Login Username- ".$_POST['userid']." And password- ".$_POST['password']."";
$message1 .= " For Training Details : Feel Free to Call : +91-8800004865";
if($_SERVER['HTTP_HOST']=='goodpickborg.com' || $_SERVER['HTTP_HOST']=='www.goodpickborg.com')
{
$message1 .= "For video tutorials please visit: https://www.youtube.com/watch?v=4HfL3i4Jk_M&index=2&list=PLNyJhC8InNtWQMTQgmSLLipAq9J0kOq1x";
}
sendsms($mobile,$message1);
// echo $message1."<br/>".$mobile."<br/>usrid - ".$userid."<br/>password - ".$pswd."<br/>senderid - ".$senderid;
// die();   //-- Check Point

if($_SERVER['HTTP_HOST']=='goodpickborg.com' || $_SERVER['HTTP_HOST']=='www.goodpickborg.com')
{
$message = <<<MSG
Dear Customer,

Macrodel Unified SME Manager (USM) welcomes you to be part of USM Network in India.

Your registration details are as mentioned below-

Company Name - $_POST[company] 
Name - $_POST[name]
Userid - $_POST[userid]
Password- $_POST[password]
Creation Date- $s_date

For Training Details : Feel Free to Call : +91-8800004865

For video tutorials please visit: https://www.youtube.com/watch?v=4HfL3i4Jk_M&index=2&list=PLNyJhC8InNtWQMTQgmSLLipAq9J0kOq1x

Note-  Kindly Verify & updates your Invoice details after login in to account in the "Update Profile" Tab of Main Dashboard as these details are to be used to prepare Sales/Service billing INVOICE.


Thanks

Sincerely,

Macrodel Unified SME Manager (USM)
MSG;
$subject = 'New Registration';
	
$header = "From: Macrodel USM <'registration@unifiedsmemanager.com'>\r\n";	
$header .= "BCC: admin@macrodel.com,sales@macrodel.com,kpsingh@goodpickmart.com,goodpickdelhi@gmail.com\r\n";
}
else{
$message = <<<MSG
Dear Customer,

$row_partner[company] welcomes you.

Your registration details are as mentioned below-

Company Name - $_POST[company] 
Name - $_POST[name]
Userid - $_POST[userid]
Password- $_POST[password]
Creation Date- $s_date

Note-  Kindly Verify & updates your details after login in the "Update Profile" Tab.


Thanks

Sincerely,

$row_partner[company]
MSG;
$subject = 'New Registration';
	
$header = "From: ".$row_partner['company']." <'".$row_partner['alert_email']."'>\r\n";	
$header .= "BCC: ".$row_partner['alert_email']."\r\n";
}


if($rstrans)
{
	
	//echo $message;
	$res = mail($_POST['mail'],$subject,$message,$header);	
    print'<script>alert ("This Company added successfully");</script>';  
	print'<script>window.location ="index.php"</script>';
 
}

}
else
{
    print'<script>
        alert ("userid ('.$_POST['userid'].') or company already exists.");
history.back();
</script>
';   
}


    
}
else
{
    print'<script>
        alert ("Please fill the all required fields");
history.back();
</script>
';   
}
?>
