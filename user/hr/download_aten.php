<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		if(isset($_POST['submit']))
		{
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
		elseif ($_FILES["fileToUpload"]["size"] > 5000) {
			//echo "Sorry, your file is too large.";
			echo "<script>alert('Sorry, your file is larger than 4 KB.'); history.back();</script>";
			$uploadOk = 0;
		}
		// Allow certain file formats
		if ($_FILES["fileToUpload"]["size"] == 0) {
			$uploadOk = 1;
		}
		elseif($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" && $imageFileType != "zip" && $imageFileType != "rar" ) {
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
            $qry_name="select name,userid from customer where email='".$_POST['cust_id']."' and company_id='".$_SESSION['company_id']."'";
			$rs_name=mysqli_query($conn, $qry_name) or die(mysqli_error($conn));
			$row_name=mysqli_fetch_array($rs_name);
                
			$qry_tkt="insert into support_tktdetails (cust_id,user_id,add_by,subject,department,esc_lvl,assign_to,category,service,level,status,description,date, company_id) values ('".$_POST['cust_id']."','".$_SESSION['user_id']."','".$_SESSION['user_sno']."','".mysqli_real_escape_string($conn, $_POST['subject'])."','".mysqli_real_escape_string($conn, $_POST['department'])."',1,'Not Assigned','".mysqli_real_escape_string($conn, $_POST['category'])."','".mysqli_real_escape_string($conn, $_POST['service'])."','".mysqli_real_escape_string($conn, $_POST['p_level'])."','Open','".mysqli_real_escape_string($conn, $_POST['description'])."','".$today."','".$_SESSION['company_id']."')";
			$exe_tkt=$conn->query($qry_tkt);
		
                $qry_tkt_id="select max(tkt_id) as id from support_tktdetails where cust_id='".$_POST['cust_id']."' and company_id='".$_SESSION['company_id']."'";
                $rs_tkt_id=$conn->query($qry_tkt_id);
                $row_tkt_id=$rs_tkt_id->fetch_assoc();
                $tkt_id=$row_tkt_id['id'];
                
                $qry_tkt_trans="insert into support_tkt_trans (tkt_id,cust_id,department,esc_lvl,status,level,remark,remark_adder,company_id) values('".$tkt_id."','".$_POST['cust_id']."','".mysqli_real_escape_string($conn, $_POST['department'])."',1,'Open','".mysqli_real_escape_string($conn, $_POST['p_level'])."','".mysqli_real_escape_string($conn, $_POST['description'])."','".$row_name['userid']."','".$_SESSION['company_id']."')";
//                echo $qry_tkt_trans="insert into support_tkt_trans (tkt_id,cust_id,department,esc_lvl,status,level,remark,remark_adder,company_id) values('".$tkt_id."','".$_POST['cust_id']."','".mysqli_real_escape_string($conn, $_POST['department'])."',1,'Open','".mysqli_real_escape_string($conn, $_POST['p_level'])."','".mysqli_real_escape_string($conn, $_POST['description'])."','Not Assigned','".$_SESSION['company_id']."')";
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
    
if($row_info['email_alert_sup']==1)
{
    if($row_info['email_alert_user']==1)
{
    $qry_email="select email from user where level='admin' and company_id='".$_SESSION['company_id']."'";
                $rs_email=$conn->query($qry_email);
                $row_email=$rs_email->fetch_assoc();
                $email=$row_email['email'];
                
//    $qry_email1="select email from user where level='user' and department='".$_POST['department']."' and company_id='".$_SESSION['company_id']."'";
//                $rs_email1=$conn->query($qry_email1);
//                $email1='';
//                while($row_email1=$rs_email1->fetch_assoc())
//                {
//                $email1 .=','.$row_email1['email'];
//                }
//    $to=$_POST['cust_id'].$email1;
    $to=$_POST['cust_id'];
//echo $to;

$subject = "Ticket Id-".$tkt_id." # ".$_POST['subject'];
//echo $subject;
$message = '';
$message .= '<pre style=font-size:15px;>'.$_POST['description'].'</pre>';
$message .= 'Priority: ' .$_POST['p_level'].'<br>';
$message .= 'Date/Time: '.date('Y-m-d H:i:s').'<br>';
$message .= 'URL: '.$row_info['url'].'<br><br>';
$message .= 'Regards<br>';
$message .= $row_name['name'];
$message .= '<br><br><b>--------------------------------------------------------<br>To View/Update/Reply to Ticket, Please Login to our Service Desk at: http://'.$row_info['url'].'.<br>Note - Request you to open new ticket for any sales/service/billing communication. for any assistance, Contact to your account Manager.<br>-------------------------------------------------------<b>';
$from = $email;//$_POST['cust_id'];
//echo $from;
//echo $message;
//   $headers  = "From: ".$row_info['emailer_name']."<$from>\r\n"; 
//   $headers .= "CC: ".$email."\r\n";
   //echo $email;
//    $headers .= "Content-type: text/html\r\n";
     $message2 = str_replace("#mail_data", $message, $a_temp_message1); 
    $message3 = str_replace("#Company_name", $row_info['emailer_name'], $message2); 
//     echo $toe= $_POST['email'];
    send_mail($message3,$subject,$to,$from,$row_info['emailer_name']); 
//mail($to,$subject,$message,$headers);
}
}
visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Open New Ticket/Ticket Submitted', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	 


    echo "<script>alert('Your Ticket Submitted Successfully'); window.location='list_ticket.php?p=1';</script>";
    }
  
//***file uploads code start
    
  }
			
		}
		
		}
	 ?>

