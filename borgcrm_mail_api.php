<?php
include 'config.php';
   if(isset($_POST['submit']))
            {

$mobile=$_POST['mobile'];
$person_name=$_POST['name'];
$email=$_POST['email'];
$message = " BORG CRM Demo Request has been Received, Kindly coordinate the same";//$_REQUEST['comment'];
$message .= "<br> Mobile:".$mobile;
$message .= "<br> Person Name :".$person_name;
$message .= "<br> Email:".$email;
$subject="New Lead Reported from BORG CRM";
$e_mail="kpsingh@goodpickmart.com";
$e_mail1="sales@goodpickmart.com";
$comp_mails="sales@goodpickmart.com";
$comp_name="Goodpick Technologies Pvt Ltd";

$message = str_replace("#mail_data", $message, $a_temp_message1); 
$message = str_replace("#Company_name", $comp_name, $message); 
send_mail($message,$subject,$e_mail,$comp_mails,$comp_name);
send_mail($message,$subject,$e_mail1,$comp_mails,$comp_name);
//--------------
$comp_name = urlencode('Goodpick Technologies Pvt Ltd'); 
$mobile=$_POST['mobile'];
$person_name=$_POST['name'];
$email=$_POST['email'];
$city='';
$remarks="BORG CRM";
$url ="http://app.goodpickborg.com/api/leadAdd.php?userid=goodpicktech&apikey=goodpicktech456987&company_name=$comp_name&mobile=$mobile&person_name=$person_name&email=$email&state=&city=$city&address=&remark=$remarks"; 
//$aa=file_get_contents($url);
//--------------
 echo "<script language=javascript>alert('Your Query has been Submitted Successfully');window.location ='http://goodpickborg.com/crm/' </script>"; 
}

