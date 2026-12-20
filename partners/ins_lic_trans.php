<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 helpers */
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
$aa=file_get_contents($url);
}
//    	 function sendsms($number,$msg)
//		{
//		$domain="smsby2.in";//set your domain here
//		$username="mdlusm";//set your username here
//		$password="***REDACTED***";//set your password here
//		$route="T";//set your route here
//		$sender="USMERP";//set your sender id here
//		$url="http://$domain/sendsms.php?username=$username&password=$password&sender=$sender&mobile=".urlencode($number)."&message=".urlencode($msg)."&route=$route";
//		$aa=file_get_contents($url);
//		}
    if (isset($_POST['submit']))
    {
        $company =$_POST['company'];
        $product_type =$_POST['product_type'];
        $lic_snod =$_POST['check_list'];
        $total_row = php8_count($lic_snod);
        $new_cre = date('Y-m-d');
        $qry_prt = "select * from partners where partner_id='".$_COOKIE['user_id']."' limit 1";
        $rsqry_prt = mysql_query($qry_prt,$db) or die(mysql_error($db));
        while($row_prt=mysql_fetch_array($rsqry_prt))
        {
            $licence_no = $row_prt['licence_no'];
            $used_lic = $row_prt['used_lic'];
            $user_no = $row_prt['user_no'];
            $used_user = $row_prt['used_user'];
            $brand_name = $row_prt['brand_name'];
        }
        if($user_no >=$total_row)
        {
            $no_user = $total_row;
            $cr_date = date('Y-m-d');
              $qrytrans="select * from partner_license_info where partner_id='".$_COOKIE['user_id']."' and status='Unassigned' and expired_date>='$cr_date' order by sno";
            //echo "KKR1";
            $rsupqry = mysql_query($qrytrans,$db) or die(mysql_error($db));
            $abcc =  mysql_num_rows($rsupqry);
           if($abcc >=$no_user )
           {
                 $upqry = "update partners set used_user=".$used_user."+".$total_row.", user_no=".$user_no."-".$total_row." where partner_id='".$_COOKIE['user_id']."'";
                //echo "KKR2";
                $rsupqry = mysql_query($upqry,$db) or die(mysql_error($db));

                $qry = "update user set user_no=user_no+'".$total_row."' where company='".$_POST['company']."' and level='admin'";
               // echo "KKR3";
                $rsqry = mysql_query($qry,$db) or die(mysql_error($db));

        //-----------------------------Old Code
                 $select_id = "select * from lic_trans where partner_id='".$_COOKIE['user_id']."' and lic_cre >= lic_used order by sno limit 1";
                 //echo "KKR4";   
                 $rs_id = mysql_query($select_id,$db) or die(mysql_error($db));
                    $user_used = $total_row;
                    while($row_id = mysql_fetch_array($rs_id))
                    {				
                        $left_users = $row_id['user_cre'] - $row_id['user_used']; 
                        $trans_id = $row_id['sno'];
                        if($user_used > 0){
                            if($user_used > $left_users){
                                $qry_trans   = "update lic_trans set user_used=user_used+$left_users where partner_id='".$_SESSION['user_id']."' and sno = '$trans_id' ";
                                $rsqry_trans = mysql_query($qry_trans,$db) or die(mysql_error($db));
                                $user_used   = $user_used - $left_users;
                            }
                            else{
                                $qry_trans = "update lic_trans set user_used=user_used+$user_used where partner_id='".$_SESSION['user_id']."' and sno = '$trans_id' ";
                                $rsqry_trans = mysql_query($qry_trans,$db) or die(mysql_error($db));
                                $user_used = $user_used - $user_used;
                            } 
                           // echo "<br>KKKRRR";
                            $qry_lic = "insert into partner_lic_trans(lic_trans_id,partner_id,company,user_cre,date) values ('".$trans_id."','".$_COOKIE['user_id']."','".$_POST['company']."',".$_POST['duration'].",'".$new_cre."')";
                            $rsqry_lic = mysql_query($qry_lic,$db) or die(mysql_error($db));
                              //echo "<br>KKKRRR";
                            break;
                        }  
                    }
                    for($ii=0;$ii<$total_row;$ii++){
                    $lic_sno=  $lic_snod[$ii];
        //                               ------------------------New Code-----------------
                    $qrytrans="select * from partner_license_info where partner_id='".$_COOKIE['user_id']."' and status='Unassigned' and expired_date>=$cr_date and sno=$lic_sno"; // order by sno limit $no_user";
                    $rsupqry = mysql_query($qrytrans,$db) or die(mysql_error($db));
                    while ($rowtrans = mysql_fetch_array($rsupqry))
                    {
                        $lic_key = $rowtrans['lic_key'];
                        $licexpired_date = $rowtrans['expired_date']; 
                         $qry_lic = "insert into user_license_info(lic_trans_id,partner_id,company,lic_key,expired_date,status,cre_date,product_type,comp_type)"
                                 . " values ('".$lic_sno."','".$_COOKIE['user_id']."',"
                                 . "'".$_POST['company']."',"
                                 . "'".$lic_key."',"
                                 . "'".$licexpired_date."','Unused','".date('Y-m-d H:i:s')."','".$product_type."','user')";
                         $rsqry_lic = mysql_query($qry_lic,$db) or die(mysql_error($db)); 
                    $qry = "update partner_license_info set status='Assigned' where partner_id='".$_COOKIE['user_id']."' and lic_key='".$lic_key."'";
                    $rsqry = mysql_query($qry,$db) or die(mysql_error($db));    
                    }
                }
                
                   $qry_api="SELECT partners.sms_api as api,sms_senderid,sms_userid,sms_password FROM partners,user WHERE partners.partner_id=user.r_type and user.company_id='".$_SESSION['company_id']."'";
//echo $qry_api;
$rs_api=$conn->query($qry_api);
$row_api=$rs_api->fetch_assoc();
$sms_api=$row_api['api'];
$userid = $row_api['sms_userid'];
$senderid = $row_api['sms_senderid'];
$pswd = $row_api['sms_password'];
//$senderid = $info['ivr_sndr'];
        //                                ---------------Mail & MSG Code-------------------------- 
                    $qry_acc="select email,mobile from user where company='".$_POST['company']."' and level='admin'";
        $rs_acc=mysql_query($qry_acc, $db) or die (mysql_error($db));
        $row_acc=mysql_fetch_array($rs_acc);

        $email = $row_acc['email'];
        $mobile = $row_acc['mobile'];
        $subject = $brand_name.' License Credit Notification';
//        $subject = 'Borg Suite License Transaction Alert';
        $from_name = $brand_name; //Borg Suite';
        $from_mail = '';	
        //$header = "From: ".$from_name." <".$from_mail.">\r\n";
        $acc_exp = date("d-m-Y", strtotime($licexpired_date));

        $msg_mail = "
        Hi,<br>

        This is to confirm that Your $brand_name account for  $_POST[company] has been assigned $_POST[user_no] users License successfully and has been scheduled to expire on dated $acc_exp<br> <br>    
        <b>Keep Managing -  Keep Optimizing - Keep Enjoying managed Business Growth</b><br><br> 	  
        $brand_name drives all critical business operations effortlessly to stay at the forefront of evolving technologies.<br><br>  

        <b>Thanks<br>
        Wishing you Happy Business Day !!<br>
        Team- $brand_name </b>";
        $msgs1 = str_replace("#mail_data", $msg_mail, $a_temp_message);

        $message_acc="Hi, Wish you to confirm that ".$_POST['company']." has been assigned ".$_POST['user_no']." users successfully. Team-$brand_name. Thanks";	
        //        sendsms('8882399578',$message_acc);  
        sendsms($mobile,$message_acc);  
        //send_mail($msgs1,$subject,$email,$from_mail,$from_name);
        leadofy_mail_api("YTQ2YjFkYTJmMThhMGI5ZWM2MjBjMGU3ZTg5OTRjZWM=", $subject, $email, '1', $msgs1, "#", $from_name, $from_mail);
        echo '<script>alert("Licence assigned successfully");</script>';
        echo "<script language=javascript>window.location = 'view_users.php?p=1'</script>";
        //                                ---------------Mail & MSG Code-------------------------- 
        //                              
           }
           else{
               echo '<script>alert("Sorry, You do not have enough licence to assign");</script>'; 
                echo "<script language=javascript>window.location = 'view_users.php?p=1'</script>";
           }			  
        }
        else {
        echo '<script>alert("Sorry, You do not have enough licence to assign.");</script>';
         echo "<script language=javascript>window.location = 'view_users.php?p=1'</script>";
        }
            
    }
     }

