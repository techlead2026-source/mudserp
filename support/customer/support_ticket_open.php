<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {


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

  
       if(isset($_POST['submit']))
    {
      
    /** 
             require_once('recaptchalib.php');
  $privatekey = "6LfJowwTAAAAAA1qprLwzD0EzaqAwId8deK2K-lH";
  $resp = recaptcha_check_answer ($privatekey,
                                $_SERVER["REMOTE_ADDR"],
                                $_POST["recaptcha_challenge_field"],
                                $_POST["recaptcha_response_field"]);

  if (!$resp->is_valid) {
    // What happens when the CAPTCHA was entered incorrectly
   **/
                    
      $qry_name="select contact from customer where email='".$_SESSION['user_id']."' and company_id='".$_SESSION['company_id']."'";
    $rs_name=mysql_query($qry_name) or die(mysql_error($db));
    $row_name=mysql_fetch_array($rs_name);
   $allow_submit = true;
   if ($allow_submit == false) 
   {  //---Checking (if not) ticket submitted by form
				echo "<script>alert('Bad Url'); history.back();</script>";
   }
   else {
    
    //***file uploads code start

$target_dir = "../uploads/";
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
$imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);


// Check file size
if ($_FILES["fileToUpload"]["size"] == 0) {
    $uploadOk = 1;
}
elseif ($_FILES["fileToUpload"]["size"] > 500000) {
    //echo "Sorry, your file is too large.";
    echo "<script>alert('Sorry, your file is too large.'); history.back();</script>";
    $uploadOk = 0;
}
// Allow certain file formats
if ($_FILES["fileToUpload"]["size"] == 0) {
    $uploadOk = 1;
}
elseif($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
&& $imageFileType != "gif" && $imageFileType != "zip" && $imageFileType != "rar" ) {
    //echo "Sorry, only JPG, JPEG, PNG, ZIP, RAR & GIF files are allowed.";
    echo "<script>alert('Sorry, only JPG, JPEG, PNG, ZIP, RAR & GIF files are allowed.'); history.back();</script>";
    $uploadOk = 0;
}
// Check if $uploadOk is set to 0 by an error
if ($uploadOk == 0) {
    //echo "Sorry, your file was not uploaded.";
    echo "<script>alert('Sorry, your file was not uploaded.'); history.back();</script>";
// if everything is ok, try to upload file
} else {
    
    $today=date("Y-m-d H:i:s");

    
                
                $qry_name="select sno,name,userid from customer where email='".$_SESSION['user_id']."' and company_id='".$_SESSION['company_id']."'";
    $rs_name=mysql_query($qry_name) or die(mysql_error($db));
    $row_name=mysql_fetch_array($rs_name);
                
    $qry_tkt="insert into support_tktdetails (cust_id,add_by,subject,department,esc_lvl,assign_to,category,service,level,status,description,date,company_id) values ('".$_SESSION['user_id']."', '".$row_name['sno']."', '".mysql_real_escape_string($_POST['subject'])."','".mysql_real_escape_string($_POST['department'])."',1,'Not Assigned','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['service'])."','".mysql_real_escape_string($_POST['p_level'])."','Open','".mysql_real_escape_string($_POST['description'])."','".$today."','".$_SESSION['company_id']."')";
    $exe_tkt=$conn->query($qry_tkt);
                
                $qry_tkt_id="select max(tkt_id) as id from support_tktdetails where cust_id='".$_SESSION['user_id']."' and company_id='".$_SESSION['company_id']."'";
                $rs_tkt_id=$conn->query($qry_tkt_id);
                $row_tkt_id=$rs_tkt_id->fetch_assoc();
                $tkt_id=$row_tkt_id['id'];
                
//                $qry_tkt_trans="insert into support_tkt_trans (tkt_id,cust_id,department,esc_lvl,status,level,remark,remark_adder,company_id) values('".$tkt_id."','".$_SESSION['user_id']."','".mysql_real_escape_string($_POST['department'])."',1,'Open','".mysql_real_escape_string($_POST['p_level'])."','".mysql_real_escape_string($_POST['description'])."','".$row_name['userid']."','".$_SESSION['company_id']."')";
                $qry_tkt_trans="insert into support_tkt_trans (tkt_id,cust_id,department,esc_lvl,status,level,remark,remark_adder,company_id) values('".$tkt_id."','".$_SESSION['user_id']."','".mysql_real_escape_string($_POST['department'])."',1,'Open','".mysql_real_escape_string($_POST['p_level'])."','".mysql_real_escape_string($_POST['description'])."','Not Assigned','".$_SESSION['company_id']."')";
    $exe_qry_tkt=$conn->query($qry_tkt_trans);
    
                $qry_tkt_tid="select max(sno) as tid from support_tkt_trans where cust_id='".$_SESSION['user_id']."' and tkt_id='".$tkt_id."' and company_id='".$_SESSION['company_id']."'";
                $rs_tkt_tid=$conn->query($qry_tkt_tid);
                $row_tkt_tid=$rs_tkt_tid->fetch_assoc();
                $tkt_tid=$row_tkt_tid['tid'];
    
     $upload_name = $target_dir . $tkt_tid.'-'. date("Y-m-d-H-i-s").'.'.pathinfo($target_file,PATHINFO_EXTENSION);
     $file_name = $tkt_tid.'-'. date("Y-m-d-H-i-s").'.'.pathinfo($target_file,PATHINFO_EXTENSION);
    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $upload_name)) {
        
        $qry_update="update support_tkt_trans set file_name='".$file_name."' where sno='".$tkt_tid."' and tkt_id='".$tkt_id."' and company_id='".$_SESSION['company_id']."'";
$exe_update=$conn->query($qry_update);
             
        //echo "The file ". basename( $_FILES["fileToUpload"]["name"]). " has been uploaded.";
    } else {
        //echo "Sorry, there was an error uploading your file.";
    }
    
    
    /*
     * Email code
     */
$qry_info="select * from user_support where company_id='".$_SESSION['company_id']."'";
$rs_info = mysql_query($qry_info, $db) or die (mysql_error($db));
$row_info = mysql_fetch_assoc($rs_info);
    
if($row_info['email_alert_sup']==1)
{
    if($row_info['email_alert_user']==1)
    {
//    $qry_email="select email from user where level='admin' and company_id='".$_SESSION['company_id']."'";
//                $rs_email=$conn->query($qry_email);
//                $row_email=$rs_email->fetch_assoc();
//                $email=$row_email['email'];
//                
//    $qry_email1="select email from user where level='user' and department='".$_POST['department']."' and company_id='".$_SESSION['company_id']."'";
//        $rs_email1=$conn->query($qry_email1);
//        $email1='';
//        while($row_email1=$rs_email1->fetch_assoc())
//        {
//        $email1 .=','.$row_email1['email'];
//        }
//    $to=$_SESSION['user_id'].$email1;
//echo $to;

$subject = "Ticket Id-".$tkt_id." # ".$_POST['subject'];
//echo $subject;
$message = '';
$message .= '<span style=font-size:15px;>'.$_POST['description'].'</span>';
$message .= 'Priority: ' .$_POST['p_level'].'<br>';
$message .= 'Date/Time: '.date('Y-m-d H:i:s').'<br><br>';
$message .= 'Regards<br>';
$message .= $row_name['name'];
$message .= '<br><br><p>--------------------------------------------------------<br>To View/Update/Reply to Ticket, Please Login to our Service Desk at: http://'.$row_info['url'].'.<br>Note - Request you to open new ticket for any sales/service/billing communication. For any assistance, Contact to your account Manager.<br>-------------------------------------------------------<b></p>';
//$from = $_SESSION['user_id'];
$from = $row_info['reply_to'];//"reply_to";
//echo $message;
   $headers  = "From: ".$row_info['emailer_name']."<$from>\r\n"; 
   $headers .= "CC: ".$email."\r\n";
    $headers .= "Content-type: text/html\r\n";
    $message2 = str_replace("#mail_data", $message, $a_temp_message1); 
    $message3 = str_replace("#Company_name", $row_info['emailer_name'], $message2); 
   if($row_info['email_receiver'])
   {
       send_mail($message3,$subject,$row_info['email_receiver'],$from,$row_info['emailer_name']);  
   }  
   $toe= $_POST['email'];
    send_mail($message3,$subject,$toe,$from,$row_info['emailer_name']); 
//mail($to,$subject,$message,$headers);
}
}


/*
     * SMS code
     */

if($row_info['sms_alert_sup']==1)
{
    if($row_info['sms_alert_user']==1)
{
    
$message = 'New Ticket Info - Ticket ID:'.$tkt_id.', Subject:'.$_POST['subject'].', Company Name:'.$row_name['name'].', Customer Name:'.$row_name['userid'];
$mobile = $row_info['sms_receiver'];

//echo $mobile."<br>";
//echo $message."<br>";
//echo $senderid."<br>";
/****************************************
*Begin selecting business partner SMS API
*****************************************/

$qry_api="SELECT partners.sms_api as api,"
        . "partners.sms_password as sms_pswd,partners.sms_userid as sms_userid,partners.sms_senderid as sms_senderid "
        . "FROM partners,user WHERE partners.partner_id=user.r_type and user.company_id='".$_SESSION['company_id']."'";
//echo $qry_api;
$rs_api=$conn->query($qry_api);
$row_api=$rs_api->fetch_assoc();
$sms_api=$row_api['api'];
$senderid = $row_api['sms_senderid'];
$userid = $row_api['sms_userid'];
$pswd = $row_api['sms_pswd'];

/****************************************
*End selecting business partner SMS API
*****************************************/
sendsms($mobile,$message);
}
}
 visited($_SERVER['REMOTE_ADDR'], 'Visited:Support/Open Ticket/Ticket Submitted', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                 
    echo "<script>alert('Your Ticket submitted successfully'); window.location='list_ticket.php?p=1';</script>";
    }
  //echo 'success';
//***file uploads code start
    
    
  }
      
      
      
    }
    
    }
   ?>

