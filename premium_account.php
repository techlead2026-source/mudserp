<?php
include 'config.php';
function rand_pass(){
    $alphabet = "012ABCDERTYUPXCBMNL567abcdefghijklmnlopzx8934";
    $pass = array(); //remember to declare $pass as an array
    $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
    for ($i = 0; $i < 4; $i++) {
        $n = rand(0, $alphaLength);
        $pass[] = $alphabet[$n];
    }
   return implode($pass);
}
if(isset($_POST['submit']))
            {

$plan_type=$_POST['plan'];
if($plan_type =='3'){
    $plan_name ="Yearly PRO";
    $plan_price_m ="399";
    $plan_price_t="4788";
    $taxable_price="4788";
    $amount=$plan_price_t+$plan_price_t*18/100;
}
elseif($plan_type =='2'){
    $plan_name ="Quarterly PRO";
    $plan_price_m ="499";
    $plan_price_t="2994";
    $taxable_price="2994";
    $amount=$plan_price_t+$plan_price_t*18/100;
}
else{
   $plan_name ="Monthly PRO";
    $plan_price_m ="599";
    $plan_price_t="599";
    $taxable_price="599";
    $amount=$plan_price_t+$plan_price_t*18/100;
}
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
//send_mail($message,$subject,$email,$comp_mails,$comp_name);
}
$order_id =date('dmyhsi')."".rand_pass();
 $query1="insert into borg_crm_demo (comp_name,contact_name,mobile,email,billing_add,otp_password,userid,password,plan_type,order_id) "
            . "values ('".$comp_name1."','".$person_name."','".$mobile."','".$email."','".$billing_add."','".$otp_password."','".$userid."','".$password."','".$plan_type."','".$order_id."')";
    $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
    
//    ================
    $msg21 ="Your OTP is:-".$otp_password;
     $user_id = "mdlusm";
    $user_password = "1234";
    $send_id = "BORGBA"; 
    $msg = urlencode($msg21);
    $url = "http://smsby2.in/sendsms.php?username=$user_id&password=$user_password&sender=$send_id&mobile=".$mobile."&message=".$msg."&route=T";
//     $aa = file_get_contents($url); 
//    ================
    $qrytrans3p="select max(sno) as sid from borg_crm_demo";
    $result3p=  mysql_query($qrytrans3p); 
    while($row3p = mysql_fetch_array($result3p))
    {
    $sid = $row3p['sid'];
    }
//    $sid = base64_decode($sid);
    $sid = base64_encode($sid);
//$sid=1;
// echo "<script language=javascript>alert('Your Query has been Submitted Successfully');window.location ='http://goodpickborg.com/crm/pay.php?p_id=$sid' </script>"; 
 echo "<script language=javascript>window.location ='http://goodpickborg.com/crm/pay.php?p_id=$sid' </script>"; 
}
//echo rand_pass(); 
   

 