 
<?php 
require_once('./config.php');
 // Connects to your Database 
 //session_start();
function sendsms_bzy($number,$msg)
{
global $sms_api;
$api=$sms_api;//set your api here
global $userid;
$username=$userid;//set your username here
global $pswd;
$password=$pswd;//set your password here
global $senderid;
$sender=$senderid;//set your sender id here

$number = urlencode($number);
//echo $number = urlencode("8826117404");
$msg = urlencode($msg);
$api = str_replace("[@username]",$username,$api);
$api = str_replace("[@password]",$password,$api);
$api = str_replace("[@sender]",$sender,$api);
$api = str_replace("[@number]",$number,$api);
$api = str_replace("[@msg]",$msg,$api);
$url=$api;
$aa=file_get_contents($url);
//echo $aa;
}
  $check = mysql_query("SELECT * FROM user WHERE user_status='Active' and mobile='".mysql_real_escape_string($_POST['phone'])."' and email ='".mysql_real_escape_string($_POST['emailid'])."' limit 0,1")or die(mysql_error());

$xyz = "index.php";
 //Gives error if user dosen't exist
 $check2 = mysql_num_rows($check);

 if ($check2 == 0) {
 echo "<script language=javascript>alert('invalid Email ID/Phone Number!!!')</script>";
echo "<script language=javascript>window.location = 'index.php'</script>";
//write('invalid user login attempt by'. $_POST['id'].'');
 				}

 while($info = mysql_fetch_array( $check )) 
{
    $user_id = $info['userid'];
    $password = $info['password'];
    $mobile = $info['mobile'];
    $e_mail = $info['email'];
    $company1 = $info['company'];
    $partner_id = $info['r_type'];
  
    $qry_partner="SELECT * from partners where partner_id='".mysql_real_escape_string($partner_id)."'";
    $rs_partner=mysql_query($qry_partner, $db);
    $row_partner=mysql_fetch_array($rs_partner);
    $userid=$row_partner['sms_userid'];
    $pswd=$row_partner['sms_password'];
    $senderid=$row_partner['sms_senderid'];
    $sms_api=$row_partner['sms_api'];
    $partner_url=$row_partner['url'];
    $message1 = "Hey, Your password has been reset successfully. User id-$user_id, Pwd-$password. Team-BORG SUITE";
    sendsms_bzy($mobile,$message1);  
    
    $qryusremail="select * from user where company='".$company1."' and level='admin'";
    $reusremail = mysql_query($qryusremail, $db) or die (mysql_error($db));
    $rowusremail = mysql_fetch_assoc($reusremail);
    $comp_mails = $rowusremail['b_email'];
    $comp_name = "BORG SUITE";
//    curl_mail($message,$subject,$row_customer['email'],$from_mail,$from_name);
    $subject="Your New Password For BORG SUITE";
    $m_message="Dear Customer,

We thank you for choosing the BORG SUITE for your lovable Enterprise.

Your request for a reset of the password has been received and processed at our end.
Details of the same are as below:

User id/Login id: $user_id
Password: $password

Kindly note that the password is case sensitive.

For any further details/queries on the same kindly get in touch with us.

Thanks,
Team- BORG SUITE";
    send_mail($m_message,$subject,$e_mail,$comp_mails,$comp_name);
    usleep(100);
     echo "<script language=javascript>alert('Your Password Has Been Reset Successfully & Sent to Your Registered Email ID and Phone Number !!!')</script>";
echo "<script language=javascript>window.location = 'index.php'</script>";
}

 ?>