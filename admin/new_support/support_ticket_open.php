<!DOCTYPE html>
<?php
include_once('chklogin.php');

     if ($val==1){
		 
		 // ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);


		 $cust_mobile="";
		if(isset($_POST['submit'])){
			if( !empty($_POST['subject']) && !empty($_POST['cust_id']) && !empty($_POST['department']) && !empty($_POST['service']) && !empty($_POST['category']) && !empty($_POST['p_level']) && !empty($_POST['description']) ){


         $allow_submit = true;   //---allowing ticket submission by verifying submit action        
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
                    
			/*$qrytransv="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
			$rstransv = mysqli_query($conn, $qrytransv) or die (mysqli_error($conn));
			$rowre = mysqli_fetch_assoc($rstransv);*/ 
			// Check registered Mobile Number
		if ($allow_submit == false) {  //---Checking (if not) ticket submitted by form
				echo "<script>alert('Bad Url'); history.back();</script>";
		} 
		else {
	  
        
			$target_dir = $_SERVER['DOCUMENT_ROOT']."/support/uploads/";
        
			$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);

			$uploadOk = 1;
			$imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);


		// Check file size
		if ($_FILES["fileToUpload"]["size"] == 0) {
			$uploadOk = 1;
		}
		elseif ($_FILES["fileToUpload"]["size"] > 1000000) {
			//echo "Sorry, your file is too large.";
			echo "<script>alert('Sorry, your file is larger than 1 MB.'); history.back();</script>";
			$uploadOk = 0;
		}
		// Allow certain file formats
		if ($_FILES["fileToUpload"]["size"] == 0) {
			$uploadOk = 1;
		}
		// elseif($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" && $imageFileType != "zip" && $imageFileType != "rar" ) {
			// echo "<script>alert('Sorry, only JPG, JPEG, PNG, ZIP, RAR & GIF files are allowed.'); history.back();</script>";
			// $uploadOk = 0;                     
		// }                    
		// Check if $uploadOk is set to 0 by an error
		if ($uploadOk == 0) {
			//echo "Sorry, your file was not uploaded.";
			echo "<script>alert('Sorry, your file was not uploaded.'); history.back();</script>";
		// if everything is ok, try to upload file
		} else {
			$today=date("Y-m-d H:i:s");
            $qry_name="select name,userid, contact, converter from customer where email='".$_POST['cust_id']."' and company_id='".$_SESSION['company_id']."'";
			//$qry_name="select name,userid, contact from customer where email='".$_POST['cust_id']."' and company_id='".$_SESSION['company_id']."'";
			$rs_name=mysqli_query($conn, $qry_name) or die(mysqli_error($conn));
			$row_name=mysqli_fetch_array($rs_name);
			
			//regards name
			
			

			$cust_mobile = $row_name['contact'];
			$cust_name = $row_name['name'];
               if($_POST['col_1']){
           $er.="extra_col1='".mysqli_real_escape_string($conn, $_POST['col_1'])."',";
          }
        if($_POST['col_2']){
           $er.="extra_col2='".mysqli_real_escape_string($conn, $_POST['col_2'])."',";
          }
        if($_POST['col_3']){
           $er.="extra_col3='".mysqli_real_escape_string($conn, $_POST['col_3'])."',";
          }
        if($_POST['col_4']){
           $er.="extra_col4='".mysqli_real_escape_string($conn, $_POST['col_4'])."',";
          }
        if($_POST['col_5']){
           $er.="extra_col5='".mysqli_real_escape_string($conn, $_POST['col_5'])."',";
          }
        if($_POST['col_6']){
           $er.="extra_col6='".mysqli_real_escape_string($conn, $_POST['col_6'])."',";
          }
        if($_POST['col_7']){
           $er.="extra_col7='".mysqli_real_escape_string($conn, $_POST['col_7'])."',";
          }
        if($_POST['col_8']){
           $er.="extra_col8='".mysqli_real_escape_string($conn, $_POST['col_8'])."',";
          }
        if($_POST['col_9']){
           $er.="extra_col9='".mysqli_real_escape_string($conn, $_POST['col_9'])."',";
          }
        if($_POST['col_10']){
           $er.="extra_col10='".mysqli_real_escape_string($conn, $_POST['col_10'])."',";
          }
        if($_POST['col_11']){
           $er.="extra_col11='".mysqli_real_escape_string($conn, $_POST['col_11'])."',";
          }
        if($_POST['col_12']){
           $er.="extra_col12='".mysqli_real_escape_string($conn, $_POST['col_12'])."',";
          }           
        if($_POST['col_13']){
           $er.="extra_col13='".mysqli_real_escape_string($conn, $_POST['col_13'])."',";
          }
        if($_POST['col_14']){
           $er.="extra_col14='".mysqli_real_escape_string($conn, $_POST['col_14'])."',";
          }
        if($_POST['col_15']){
           $er.="extra_col15='".mysqli_real_escape_string($conn, $_POST['col_15'])."',";
          }  
		  
		  
			$assign_to = !empty($row_name['converter']) ? $row_name['converter'] : $_SESSION['user_id'];
			
			$qry_tkt="insert into support_tktdetails SET $er cust_id='".$_POST['cust_id']."',add_by='".$_SESSION['user_sno']."',subject='".mysqli_real_escape_string($conn, $_POST['subject'])."',department='".mysqli_real_escape_string($conn, $_POST['department'])."',esc_lvl=1,assign_to='".$assign_to."',category='".mysqli_real_escape_string($conn, $_POST['category'])."',service='".mysqli_real_escape_string($conn, $_POST['service'])."',level='".mysqli_real_escape_string($conn, $_POST['p_level'])."',status='New Open',description='".mysqli_real_escape_string($conn, $_POST['description'])."',date='".$today."', company_id=".$_SESSION['company_id']." ";
			//$qry_tkt="insert into support_tktdetails SET $er cust_id='".$_POST['cust_id']."',add_by='".$_SESSION['user_sno']."',subject='".mysqli_real_escape_string($conn, $_POST['subject'])."',department='".mysqli_real_escape_string($conn, $_POST['department'])."',esc_lvl=1,assign_to='".$_SESSION['user_id']."',category='".mysqli_real_escape_string($conn, $_POST['category'])."',service='".mysqli_real_escape_string($conn, $_POST['service'])."',level='".mysqli_real_escape_string($conn, $_POST['p_level'])."',status='New Open',description='".mysqli_real_escape_string($conn, $_POST['description'])."',date='".$today."', company_id=".$_SESSION['company_id']." ";
			//$exe_tkt=$conn->query($qry_tkt);
			$exe_tkt= mysqli_query($db,$qry_tkt);
			if ($exe_tkt) {
			$last_id= mysqli_insert_id($db);  
			}
			
			
			
			$qry_ticket_history ="INSERT into ticket_history set assinee_name='".$_SESSION['user_id']."',tkt_id='$last_id',company_id='".$_SESSION['company_id']."'";
			mysqli_query($db,$qry_ticket_history);
			
			//whatsapp sms code 
			
			 $inserted_id = $conn->insert_id;
			 $com_name= "select name,contact,email from customer where email='".$_POST['cust_id']."'";
			 $com_details= mysqli_query($db,$com_name);
			$c_name= mysqli_fetch_assoc($com_details);
			$customer_name=$c_name['name'];   
			$contact=$c_name['contact'];   
			$t_level= $_POST['p_level'];
			$subject= $_POST['subject'];
			$cus_email= $c_name['email'];   
			
			
			$qry_info="select * from user_support where company_id='".$_SESSION['company_id']."' limit 1";
$rs_info = mysqli_query($db,$qry_info) or die (mysqli_error($db));
$row_info = mysqli_fetch_assoc($rs_info);
		
			if($row_info['service_wttsup'] == 'Yes') {
				 mysqli_set_charset($db, "utf8mb4");
 mysqli_set_charset($conn, "utf8mb4");
 
						 $qry_chk="SELECT * FROM whatsapp_template WHERE type = 'service_ticket' AND company_id = '".$_SESSION['company_id']."'"; 
						$rs_chk = mysqli_query($db,$qry_chk) or die (mysqli_error($db));
						$row_chk = mysqli_fetch_assoc($rs_chk);
						$type = $row_chk['type']; 
						 $messages = $row_chk['content'];
						 
						  $feedback_link = $domain."/admin/support/feedback_form.php?tkt_id=" . $last_id; 
						$messages = str_replace('#customer_name',$customer_name,$messages);
						$messages = str_replace('#ticket_id',$last_id,$messages);
						$messages = str_replace('#priority',display_priority_name($t_level),$messages);
						$messages = str_replace('#subject',$subject,$messages);
						$messages = str_replace('#status','New Open',$messages);  
						$messages = str_replace('#feedback_link',$feedback_link,$messages); 
						
						
						
						$template_name = $row_chk['template_name'];
						$mobile = $contact; 
						send_whatsapp_msg_queqe($mobile,$template_name,$type,$messages);
						
			}
						
						//end whatsapp sms code
						
						//email code starts now 
						
						if($row_info['email_alert_sup']==1)
{
    if($row_info['email_alert_user']==1){
		
		
		    	$qry_email="select email, leadofy_active, leadofy_api_key from user where level='admin' and company_id='".$_SESSION['company_id']."'";
                $rs_email=$conn->query($qry_email);
                $row_email=$rs_email->fetch_assoc();
                $email=$row_email['email'];
				$leadofy_active=$row_email['leadofy_active'];
				$leadofy_api_key=$row_email['leadofy_api_key'];

	if($leadofy_active == 'Yes'){                                  
		$leadofy_api_key = $leadofy_api_key;
	} else {
		$leadofy_api_key = "YjMzYzNjMTE0MjgwZDg0YjdkNzNlNmM0YThhOTE0NDI=";
	}
	
   
						
						$qry_email_temp = "
    SELECT * 
    FROM email_template 
    WHERE (company_id = '".$_SESSION['company_id']."' OR company_id = 0) 
      AND type = 'Ticket Add' 
    ORDER BY (company_id = '".$_SESSION['company_id']."' ) DESC, id DESC 
    LIMIT 1
";
						$rs_email_temp= mysqli_query($db,$qry_email_temp);
						$res_email_temp= mysqli_fetch_assoc($rs_email_temp);
						
						$type = $res_email_temp['type']; 
						 $email_messages = $res_email_temp['content'];
						 $email_messages = str_replace('#mail_data',$email_messages,$a_temp_message1);
						   $email_messages = str_replace("#Company_name", $row_info['emailer_name'], $email_messages);
						$email_messages = str_replace('#customer_name',$customer_name,$email_messages);
						$email_messages = str_replace('#ticket_id',$last_id,$email_messages);
						$email_messages = str_replace('#priority',display_priority_name($t_level),$email_messages);
						$email_messages = str_replace('#subject',$subject,$email_messages);
						
						
					//	echo $email_messages; die;

						$email_cus = $cus_email;
$api_key = getEmailApiKey($db);

 leadofy_mail_api($api_key, $res_email_temp['subject'], $email_cus, '1', $email_messages, "#", $row_info['emailer_name'], $email, $row_info['reply_to_name'],
							$row_info['reply_to_email']); 						
	}
}
						
			        
			// print_r($qry_tkt);
			// die;
                                   
                $qry_tkt_id="select max(tkt_id) as id from support_tktdetails where cust_id='".$_POST['cust_id']."' and company_id='".$_SESSION['company_id']."'";
                $rs_tkt_id=$conn->query($qry_tkt_id);
                $row_tkt_id=$rs_tkt_id->fetch_assoc();             
                $tkt_id=$row_tkt_id['id'];
                
             $qry_tkt_trans="insert into support_tkt_trans (tkt_id,cust_id,department,esc_lvl,status,level,remark,remark_adder,company_id,ticket_add_by) values('".$tkt_id."','".$_POST['cust_id']."','".mysqli_real_escape_string($conn, $_POST['department'])."',1,'Open','".mysqli_real_escape_string($conn, $_POST['p_level'])."','".mysqli_real_escape_string($conn, $_POST['description'])."','".$row_name['userid']."','".$_SESSION['company_id']."','".$_SESSION['user_sno']."')";
				$exe_qry_tkt=mysqli_query($conn, $qry_tkt_trans);                                                      
    
				$qry_tkt_tid="select max(sno) as tid from support_tkt_trans where cust_id='".$_POST['cust_id']."' and tkt_id='".$tkt_id."' and company_id='".$_SESSION['company_id']."'";
                $rs_tkt_tid=$conn->query($qry_tkt_tid);
                $row_tkt_tid=$rs_tkt_tid->fetch_assoc();
                $tkt_tid=$row_tkt_tid['tid'];
                                                                               
				$upload_name = $target_dir . $tkt_tid.'-'. date("Y-m-d-H-i-s").'.'.pathinfo($target_file,PATHINFO_EXTENSION);
				$file_name = $tkt_tid.'-'. date("Y-m-d-H-i-s").'.'.pathinfo($target_file,PATHINFO_EXTENSION);
			if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $upload_name)) {
        
				$qry_update="update support_tkt_trans set file_name='".$file_name."' where sno='".$tkt_tid."' and tkt_id='".$tkt_id."' and company_id='".$_SESSION['company_id']."'";
				$exe_update=$conn->query($qry_update);
             
					//echo "The file ". basename( $_FILES["fileToUpload"]["name"]). " has been uploaded.";
			} 
			else {
				//echo "Sorry, there was an error uploading your file.";
			}
    /*
     * Email code
     */

	$qry_info="select * from user_support where company_id='".$_SESSION['company_id']."'";
		$rs_info = mysqli_query($conn, $qry_info) or die (mysqli_error($conn));
$row_info = mysqli_fetch_assoc($rs_info);
//    echo $row_info['email_alert_sup']."dfdf";   
if($row_info['email_alert_sup']==1)
{
    if($row_info['email_alert_user']==1){
		
		$qry_com_names= "select Company_name from company_info where company_id='".$_SESSION['company_id']."'";
			$qryinfornames= mysqli_query($conn,$qry_com_names);
			$company_name_regards= mysqli_fetch_assoc($qryinfornames);
			
			
    	$qry_email="select email, leadofy_active, leadofy_api_key from user where level='admin' and company_id='".$_SESSION['company_id']."'";
                $rs_email=$conn->query($qry_email);
                $row_email=$rs_email->fetch_assoc();
                $email=$row_email['email'];
				$leadofy_active=$row_email['leadofy_active'];
				$leadofy_api_key=$row_email['leadofy_api_key'];
                
//    $qry_email1="select email from user where level='user' and department='".$_POST['department']."' and company_id='".$_SESSION['company_id']."'";
//                $rs_email1=$conn->query($qry_email1);
//                $email1='';
//                while($row_email1=$rs_email1->fetch_assoc())
//                {
//                $email1 .=','.$row_email1['email'];
//                }
//    echo $to=$_POST['cust_id'].$email1;
    $to=$_POST['cust_id'];
//echo $to;

// $subject = "Ticket Id-".$tkt_id." # ".$_POST['subject'];
// $message = '';
// $message .= '<span style=font-size:15px;>'.$_POST['description'].'</span>';
// $message .= 'Priority: ' .$_POST['p_level'].'<br>';
// $message .= 'Date/Time: '.date('Y-m-d H:i:s').'<br>';
// $message .= 'URL: '.$row_info['url'].'<br><br>';
// $message .= 'Regards<br>';
// $message .= $company_name_regards['Company_name']; 
// $message .= '<br><br><b>--------------------------------------------------------<br>To View/Update/Reply to Ticket, Please Login to our Service Desk at: http://'.$row_info['url'].'.<br>Note - Request you to open new ticket for any sales/service/billing communication. for any assistance, Contact to your account Manager.<br>-------------------------------------------------------<b>';
// $from = $email;

    // $message2 = str_replace("#mail_data", $message, $a_temp_message1); 
    // $message3 = str_replace("#Company_name", $row_info['emailer_name'], $message2); 

	// if($leadofy_active == 'Yes'){                                  
		// $leadofy_api_key = $leadofy_api_key;
	// } else {
		// $leadofy_api_key = "YjMzYzNjMTE0MjgwZDg0YjdkNzNlNmM0YThhOTE0NDI=";
	// }
	
    // leadofy_mail_api($leadofy_api_key, $subject, $to, '1', $message3, "#", $row_info['emailer_name'], $from, $row_info['emailer_name'], $from); 


     $qry_exist = "select intract_key from whatsapp_key where  company_id = '".$_SESSION['company_id']."'";
     $rs_email=$conn->query($qry_exist);
     $row_email=$rs_email->fetch_assoc();
     $token = $row_email['intract_key'];
 
    include_once '../intrecat_main_file.php';
    if($token){
    	// print_r($cust_name);
    	//intrecat_send_sms($cust_name,$cust_mobile,$message,$token,$db);

    }

         // print_r($message);
     // die;

//mail($to,$subject,$message,$headers);
	}

}


// ===== SMS Alert =========
if($row_info['sms_alert_sup']==1){
	if($row_info['sms_alert_user']==1){
		$sms_senderid = $row_info['sms_senderid'];
		$sms_userid = $row_info['sms_userid'];
		$sms_pswd = $row_info['sms_pswd'];
		$sms_receiver = $row_info['sms_receiver'];

		// Find Brand Name
		$brand_name="";
		$sqlBrand="SELECT `brand_name` FROM `company_info` WHERE `company_name` = '".$_SESSION['company']."'";
		$sqlBrand=mysqli_query($conn, $sqlBrand) or die(mysqli_error($conn));
		$sqlBrandRow=mysqli_fetch_array($sqlBrand);
		$brand_name = $sqlBrandRow['brand_name'];
 
		$compName = $sms_receiver."".$brand_name;
		//$cu_msg = "Dear Customer ,Your AMC Contract-".$tkt_id." has been renewed successfully and valid till ".$_POST['service'].".We Value your association.Thanks-".$compName;
		$cu_msg = "Dear Customer , Your service ticket is opened with ticket ID-".$tkt_id." for ".$_POST['service'].".Our service engineer will contact you soon.Thanks-".$compName;
		if(!empty($cust_mobile)){
			//sendsms($cust_mobile, $cu_msg, $sms_userid, $sms_pswd, $sms_senderid);
			// sendsms_wp($cust_mobile, $cu_msg, $sms_userid, $sms_pswd, $sms_senderid);
		}
	}
}
// ===== SMS Alert #END ====

visited($_SERVER['REMOTE_ADDR'], 'Added:Help Desk Management/Added New Ticket/Ticket Submitted', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	 


    echo "<script>alert('Your Ticket Submitted Successfully'); window.location='list_ticket.php?p=1';</script>";
    }
  
//***file uploads code start
    
  }

} else {
	echo "<script>alert('Please Fill All Details First!!!'); window.location='add_ticket.php';</script>";
}
			
		}
		
		}
	 ?>

<?php
// function sendsms_bzx($user_phone, $cu_msg, $user_api){
    // $number = urlencode($user_phone);
    // $msg = urlencode($cu_msg);
    // $api = str_replace("[@number]", $number, $user_api);
    // $api = str_replace("[@msg]", $msg, $api);

    // $url2 = $api;
    // $aa = file_get_contents($url2);
// }

// function sendsms($number, $msg, $username, $password, $sender){
	// $domain="smsby2.in";
	// $username= $username;
	// $password= $password;
	// $route="T";
	// $sender=$sender;
	// $url="http://$domain/sendsms.php?username=$username&password=$password&sender=$sender&mobile=".urlencode($number)."&message=".urlencode($msg)."&route=".$route;
	// $aa=file_get_contents($url);
// }













?>