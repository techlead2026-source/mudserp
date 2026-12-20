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
        $total_row =1; // count($lic_snod);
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
        if($licence_no >=$total_row)
        {
            $no_user = $total_row;
            $cr_date = date('Y-m-d');
            $qrytrans="select * from partner_license_info where partner_id='".$_COOKIE['user_id']."' and status='Unassigned' and expired_date>='$cr_date' and sno='$lic_snod' and comp_type='company' order by sno";
            //echo "KKR1";
            $rsupqry = mysql_query($qrytrans,$db) or die(mysql_error($db));
            $abcc =  mysql_num_rows($rsupqry);

        

           if($abcc ==$no_user )
           {
                while($row_pr=mysql_fetch_array($rsupqry))
                {
                    $new_exp = $row_pr['expired_date'];
                     $lic_key = $row_pr['lic_key'];
                        $licexpired_date = $row_pr['expired_date']; 
                         $qry_lic = "insert into user_license_info(lic_trans_id,partner_id,company,lic_key,expired_date,status,cre_date,product_type,comp_type)"
                                 . " values ('".$lic_snod."','".$_COOKIE['user_id']."',"
                                 . "'".$_POST['company']."',"
                                 . "'".$lic_key."',"
                                 . "'".$licexpired_date."','Used','".date('Y-m-d H:i:s')."','".$product_type."','company')";
                         $rsqry_lic = mysql_query($qry_lic,$db) or die(mysql_error($db)); 
                    $qry = "update partner_license_info set status='Assigned' where partner_id='".$_COOKIE['user_id']."' and lic_key='".$lic_key."'";
                    $rsqry = mysql_query($qry,$db) or die(mysql_error($db)); 
                }
               
//               =====================
               $upqry = "update partners set used_lic=".$used_lic."+".$total_row.", licence_no=".$licence_no."-".$total_row." where partner_id='".$_COOKIE['user_id']."'";
                $rsupqry = mysql_query($upqry,$db) or die(mysql_error($db));

                $qry = "update user set account='yes',lead='yes',support='yes',hr='yes',lic_key='".$lic_key."' where company='".$_POST['company']."' and level='admin'";
                $rsqry = mysql_query($qry,$db) or die(mysql_error($db));

                $select_id = "select sno from lic_trans where partner_id='".$_COOKIE['user_id']."' and lic_cre > lic_used order by sno limit 1";
                $rs_id = mysql_query($select_id,$db) or die(mysql_error($db));
                while($row_id = mysql_fetch_array($rs_id))
                {
                        $trans_id = $row_id['sno'];
                }

                $lic_used =$total_row; // $_POST['duration'];
                $qry_trans = "update lic_trans set lic_used=lic_used+$lic_used  where partner_id='".$_COOKIE['user_id']."' and lic_cre > lic_used order by sno limit 1";
                $rsqry_trans = mysql_query($qry_trans,$db) or die(mysql_error($db));
                
                
                $qry_lic = "insert into partner_lic_trans(lic_trans_id,partner_id,company,lic_cre,date) values ('".$trans_id."','".$_COOKIE['user_id']."','".$_POST['company']."',".$_POST['duration'].",'".$new_cre."')";
				$rsqry_lic = mysql_query($qry_lic,$db) or die(mysql_error($db));
				
                                $qry = "update licence_info set acc_cre='".$new_cre."', acc_exp='".$new_exp."',lead_cre='".$new_cre."', lead_exp='".$new_exp."',support_cre='".$new_cre."', support_exp='".$new_exp."',hr_cre='".$new_cre."', hr_exp='".$new_exp."',task_cre='".$new_cre."', task_exp='".$new_exp."' where company='".$_POST['company']."'  and partner_id='".$_COOKIE['user_id']."'";
                  
//				$qry = "update licence_info set acc_cre='".$new_cre."', acc_exp='".$new_exp."' where company='".$_POST['company']."' and partner_id='".$_COOKIE['user_id']."'";
				$rsqry = mysql_query($qry,$db) or die(mysql_error($db));
				
                                
                               $qry_api="SELECT partners.sms_api as api,sms_senderid,sms_userid,sms_password FROM partners,user WHERE partners.partner_id=user.r_type and user.company_id='".$_SESSION['company_id']."'";
//echo $qry_api;
$rs_api=$conn->query($qry_api);
$row_api=$rs_api->fetch_assoc();
$sms_api=$row_api['api'];
$userid = $row_api['sms_userid'];
$senderid = $row_api['sms_senderid'];
$pswd = $row_api['sms_password'];

				//sending email alert to user for renewal, edited by Deepak Jangir on 20-Aug-2015
				$qry_acc="select email,mobile from user where company='".$_POST['company']."' and level='admin'";
				$rs_acc=mysql_query($qry_acc, $db) or die (mysql_error($db));
				$row_acc=mysql_fetch_array($rs_acc);
			
				$email = $row_acc['email'];
				$subject = $brand_name.' License Credit Notification';
				$from_name = $brand_name;
				$from_mail = '';	
				//$header = "From: ".$from_name." <".$from_mail.">\r\n";
				$acc_exp = date("d-m-Y", strtotime($new_exp));
	$msg_mail = "
Hey,<br><br>
Requested $brand_name Company Licenses have been credited to your $brand_name Admin Account. If not Requested, Please Report to your Account Manager Immediately.
 <br> 
    <br><b>Keep Managing -  Keep Optimizing - Keep Enjoying managed Business Growth</b>
     <br> <br> 
     $brand_name drives all critical business operations effortlessly to stay at the forefront of evolving technologies.  <br><br>
  <b>Thanks<br>
  Wishing you Happy Business Day !!<br>
  Team- $brand_name </b>";
 $msgs1 = str_replace("#mail_data", $msg_mail, $a_temp_message);
  
$message_acc="Hi, Wish you to confirm that Company License for your $brand_name a/c has been Credited successfully. Team- $brand_name. Thanks";	
sendsms($row_acc['mobile'],$message_acc);  
send_mail($msgs1,$subject,$email,$from_mail,$from_name);
//               =====================
        //-----------------------------Old Code
                
        //         
        echo '<script>alert("Licence assigned successfully");</script>';
        echo "<script language=javascript>window.location = 'manage_comp_in_trans.php?p=1'</script>";
        //                                ---------------Mail & MSG Code-------------------------- 
        //                              
           }
           else{
               echo '<script>alert("Sorry, You do not have enough licence to assign");</script>'; 
                echo "<script language=javascript>window.location = 'manage_comp_in_trans.php?p=1'</script>";
           }			  
        }
        else {
        echo '<script>alert("Sorry, You do not have enough licence to assign.");</script>';
         echo "<script language=javascript>window.location = 'manage_comp_in_trans.php?p=1'</script>";
        }
            
    }
    
    
    
    
     }

