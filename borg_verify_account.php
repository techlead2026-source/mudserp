<?php
include 'config.php';
function rand_pass(){
    $alphabet = "0123456789";
    $pass = array(); //remember to declare $pass as an array
    $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
    for ($i = 0; $i < 8; $i++) {
        $n = rand(0, $alphaLength);
        $pass[] = $alphabet[$n];
    }
   return implode($pass);
}
if(isset($_POST['submit']))
            {

$mobile=$_POST['mobile'];
$person_name=$_POST['contact_name'];
$email=$_POST['email'];
$comp_name1=$_POST['comp_name'];
$billing_add=$_POST['billing_add'];
$password=$_POST['password'];
$userid=$_POST['userid'];
$message = " BORG CRM Demo Request has been Received, Kindly coordinate the same";//$_REQUEST['comment'];
$message .= "<br> Company Name:".$comp_name1;
$message .= "<br> Mobile:".$mobile;
$message .= "<br> Person Name :".$person_name;
$message .= "<br> Email:".$email;
$message .= "<br> User Id:".$userid;
$message .= "<br> Password:".$password;
$message .= "<br> Billing Address:".$billing_add;
$subject="New Lead Reported from BORG CRM";
$e_mail="kpsingh@goodpickmart.com";
//$e_mail1="sales@goodpickmart.com";
$comp_mails="sales@goodpickmart.com";
$comp_name="Goodpick Technologies Pvt Ltd";

$message = str_replace("#mail_data", $message, $a_temp_message1); 
$message = str_replace("#Company_name", $comp_name, $message); 
send_mail($message,$subject,$e_mail,$comp_mails,$comp_name);
if($email) {
send_mail($message,$subject,$email,$comp_mails,$comp_name);
}
$otp_password =rand_pass();
 $query1="insert into borg_crm_demo (comp_name,contact_name,mobile,email,billing_add,otp_password,userid,password) "
            . "values ('".$comp_name1."','".$person_name."','".$mobile."','".$email."','".$billing_add."','".$otp_password."','".$userid."','".$password."')";
    $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
    
//    ================
    $msg21 ="Your OTP is:-".$otp_password;
     $user_id = "mdlusm";
    $user_password = "1234";
    $send_id = "BORGBA"; 
    $msg = urlencode($msg21);
    $url = "http://smsby2.in/sendsms.php?username=$user_id&password=$user_password&sender=$send_id&mobile=".$mobile."&message=".$msg."&route=T";
     $aa = file_get_contents($url); 
//    ================
    $qrytrans3p="select max(sno) as sid from borg_crm_demo";
    $result3p=  mysql_query($qrytrans3p); 
    while($row3p = mysql_fetch_array($result3p))
    {
    $sid = $row3p['sid'];
    }
//$sid=1;
 echo "<script language=javascript>alert('OTP has been sent on your mobile number, Kindly varify !!');window.location ='http://goodpickborg.com/crm/verify_account.php?u=$sid' </script>"; 
}
//echo rand_pass(); 
   

 