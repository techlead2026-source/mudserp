<?php
include 'config.php';
   if(isset($_POST['submit']))
            {


$message = $_REQUEST['comment'];
$subject="New Lead Reported from Smsindelhi.com";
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
$remarks="smsindelhi.com";
//$url ="http://app.goodpickborg.com/api/leadAdd.php?userid=goodpicktech&apikey=goodpicktech456987&company_name=$comp_name&mobile=$mobile&person_name=$person_name&email=$email&state=&city=$city&address=&remark=$remarks"; 
//$aa=file_get_contents($url);
//--------------
 echo "<script language=javascript>alert('Your Query has Submitted Successfully');window.location ='http://smsindelhi.com/contact-us.php' </script>"; 
}
