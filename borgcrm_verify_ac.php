<?php
include 'config.php';
 
if(isset($_POST['submit']))
    {
    $otp_pass=$_POST['otp_pass']; 
    $user_id=$_POST['user_id']; 
    $queryck="select * from borg_crm_demo where sno= '".$user_id."' and otp_password='".$otp_pass."'";
    $rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
    $num=  mysql_num_rows($rstrans); 
    if ($num==1){ 
        $e_mail='';
        while($row_t = mysql_fetch_assoc($rstrans))
      {
            $query="update borg_crm_demo set ac_st='done' where sno= '".$user_id."' and otp_password='".$otp_pass."'";
            $rstrans = mysql_query($query, $db) or die (mysql_error($db)); 
        $queryck_ck="select * from user where userid= '".$row_t['userid']."' and company= '".$row_t['comp_name']."' and mobile= '".$row_t['mobile']."' and email='".$row_t['email']."'";
    $rstrans_ck = mysql_query($queryck_ck, $db) or die (mysql_error($db));
    $num_ck=  mysql_num_rows($rstrans_ck); 
    if ($num_ck !=0)
    {
        echo "<script language=javascript>alert('Kindly check your provided Companay Name, Mobile No, Email ID, User id as any of them is already registered with another borg account. Thanks ');window.location ='http://goodpickborg.com/crm/' </script>"; 
//        echo "<script language=javascript>alert('Invalid OTP');window.location ='http://goodpickborg.com/crm/verify_account.php?u=$user_id' </script>"; 
    } 
        
            $acc_cre =date('Y-m-d');
            $acc_exp =date('Y-m-d', strtotime('+365 day', strtotime($acc_cre)));
         $query1="insert into user (name,userid,password,level,company,address,mobile,email,s_date,e_date,acc_exp,user_status,product_type,ac_type,inv_lim,lead_lim,account,lead,support,work,hr) "
            . "values ('".$row_t['contact_name']."','".$row_t['userid']."','".$row_t['password']."','admin','".$row_t['comp_name']."','".$row_t['billing_add']."','".$row_t['mobile']."','".$row_t['email']."',"
                 . "'".$acc_cre."','".$acc_exp."','".$acc_exp."','active','CRM','free','10','20','yes','yes','yes','yes','yes')";
                $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
                $e_mail =$row_t['email'];
        $user_name =$row_t['userid'];
        $user_pass =$row_t['password'];
      }
      $message = " BORG CRM Demo Request has been Received, Kindly coordinate the same";//$_REQUEST['comment'];
$message .= "<br> User ID:".$user_name;
$message .= "<br> Password:".$user_pass;
$subject="Your Password from BORG CRM";
//$e_mail="kpsingh@goodpickmart.com";
//$e_mail1="sales@goodpickmart.com";
$comp_mails="sales@goodpickmart.com";
$comp_name="Goodpick Technologies Pvt Ltd";

$message = str_replace("#mail_data", $message, $a_temp_message1); 
$message = str_replace("#Company_name", $comp_name, $message); 
if($e_mail){
send_mail($message,$subject,$e_mail,$comp_mails,$comp_name);
}

         echo "<script language=javascript>alert('OTP has been verified Successfully ');window.location ='http://borgcrm.in/' </script>";  
    }else{
      echo "<script language=javascript>alert('Invalid OTP');window.location ='http://goodpickborg.com/crm/verify_account.php?u=$user_id' </script>";    
    }
}
//echo rand_pass(); 
   

 