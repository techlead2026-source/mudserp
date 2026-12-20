<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 mysql_* compat */
include_once('chklogin.php');
// $servername = "localhost";
//$username = "birkhera";
//$password = "***REDACTED***";
// $username = "gsumer";
// $password = "***REDACTED***";
// $dbname = "devborg";
// $conn = new mysqli($servername, $username, $password, $dbname);

/* ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);*/

$qry_info="select * from user_support where company_id='".$_SESSION['company_id']."' limit 1";
$rs_info = mysqli_query($db,$qry_info) or die (mysqli_error($db));
$row_info = mysqli_fetch_assoc($rs_info);
$api_key = getEmailApiKey($db);




	// function sendsms_apis($number, $msg, $username, $password, $sender){
		// $domain="smsby2.in";
		// $username= $username;
		// $password= $password;
		// $route="T";
		// $sender=$sender;
		// $url="http://$domain/sendsms.php?username=$username&password=$password&sender=$sender&mobile=".urlencode($number)."&message=".urlencode($msg)."&route=".$route;
		// $aa=file_get_contents($url);
	// }
		
		$tkt_id=$_POST['id'];
		

if (isset($_POST['ticket_priority'])) {

    $level = mysqli_real_escape_string(
        $conn,
        $_POST['ticket_priority']
    );

    $ticket_id = mysqli_real_escape_string($conn, $tkt_id);
    $company_id = (int)$_SESSION['company_id'];

    $sql_upd = "
        UPDATE support_tktdetails
        SET level = '$level'
        WHERE tkt_id = '$ticket_id'
        AND company_id = '$company_id'
    ";

    $result = mysqli_query($conn, $sql_upd);

    if ($result) {

        // Update all existing tasks linked to this ticket
        $task_priority = mysqli_real_escape_string(
            $db,
            $_POST['ticket_priority']
        );

        $task_ticket_id = mysqli_real_escape_string($db, $tkt_id);

        $qry_task_pri = "
            UPDATE task_content
            SET priority_id = '$task_priority'
            WHERE ticket_id = '$task_ticket_id'
            AND company_id = '$company_id'
        ";

        $task_result = mysqli_query($db, $qry_task_pri);

        if ($task_result) {

            $redirect_url = '../support/edit_ticket.php?id='
                . urlencode($tkt_id);

            echo "<script>
                alert('Priority updated successfully.');
                window.location.href = " . json_encode($redirect_url) . ";
            </script>";

        } else {
            die('Task priority update failed: ' . mysqli_error($db));
        }

    } else {
        die('Ticket priority update failed: ' . mysqli_error($conn));
    }
}

	if(isset($_POST['ticket_status']))
	{
		
		$old_status_name = $_POST['old_status_name'];
		$status = $_POST['ticket_status'];
        $tkt_id=$_POST['id'];
		
		
		$company_id = (int)$_SESSION['company_id'];
$current_datetime_new = date('Y-m-d H:i:s');

$customer_pending_update = '';


// Ticket enters Customer Pending
if (
    strtoupper($old_status_name) != 'CUSTOMER PENDING' &&
    strtoupper($status) == 'CUSTOMER PENDING'
) {
    $customer_pending_update = "
        customer_pending_in = '$current_datetime_new',
        customer_pending_out = NULL
    ";
}


// Ticket exits Customer Pending
elseif (
    strtoupper($old_status_name) == 'CUSTOMER PENDING' &&
    strtoupper($status) != 'CUSTOMER PENDING'
) {
    $customer_pending_update = "
        customer_pending_out = '$current_datetime_new'
    ";
}


// Query tabhi chalegi jab Customer Pending status change hua ho
if ($customer_pending_update != '') {

    $qry_update = "
        UPDATE support_tktdetails
        SET $customer_pending_update
        WHERE tkt_id = '$tkt_id'
          AND company_id = '$company_id'
    ";

    mysqli_query($db, $qry_update)
        or die(mysqli_error($db));
}
		
		
		
		$old_status_upper = strtoupper($old_status_name);
$new_status_upper = strtoupper($status);

$resolved_update = '';


// ==========================================
// Ticket Resolved hua
// ==========================================

if (
    $new_status_upper == 'RESOLVED' &&
    $old_status_upper != 'RESOLVED'
) {
    $resolved_update = "
        resolved_at = '$current_datetime_new'
    ";
}


// ==========================================
// Ticket direct Closed hua
// Agar resolved_at pehle se hai to preserve hoga
// Otherwise current datetime save hoga
// ==========================================

elseif (
    $new_status_upper == 'CLOSED' &&
    $old_status_upper != 'CLOSED'
) {
    $resolved_update = "
        resolved_at = IF(
            resolved_at IS NULL,
            '$current_datetime_new',
            resolved_at
        )
    ";
}


// ==========================================
// Resolved ya Closed ticket reopen hua
// ==========================================

elseif (
    (
        $old_status_upper == 'RESOLVED' ||
        $old_status_upper == 'CLOSED'
    ) &&
    $new_status_upper != 'RESOLVED' &&
    $new_status_upper != 'CLOSED'
) {
    $resolved_update = "
        resolved_at = NULL
    ";
}


// ==========================================
// Update only when required
// ==========================================

if ($resolved_update != '') {

    $tkt_id_safe = mysqli_real_escape_string(
        $db,
        $tkt_id
    );

    $qry_resolved_update = "
        UPDATE support_tktdetails
        SET $resolved_update
        WHERE tkt_id = '$tkt_id_safe'
          AND company_id = '$company_id'
    ";

    mysqli_query($db, $qry_resolved_update)
        or die(mysqli_error($db));
}
		
      
	  if($status=='Closed'){
		  
		
		  
		  
		  $user_id= $_SESSION['user_id'];
		  $currendatetime= date('Y-m-d H:i:s');
		  
		  $qry_chk_assingee= "select status,assign_to from support_tktdetails where tkt_id = '".$tkt_id."'";
		  $qry_chk_rowre= mysqli_query($db,$qry_chk_assingee);
		 $chk_assinee=  mysqli_fetch_assoc($qry_chk_rowre);
		 
		if (empty($chk_assinee['assign_to']) || $chk_assinee['assign_to'] === 'Not Assigned') {
    echo "<script>alert('Please Assign this ticket before closing');window.location='edit_ticket.php?id=$tkt_id';</script>";
    exit();
}

//for otp

if($row_info['service_otp_alert']=='Yes'){
mysqli_set_charset($db, "utf8mb4");
 mysqli_set_charset($conn, "utf8mb4");	
		$com_name1= "select subject,cust_id from support_tktdetails where tkt_id='".$tkt_id."'";
							 $com_details1 = $conn->query($com_name1);
			$c_name1= mysqli_fetch_assoc($com_details1);
			 $cust_id1= $c_name1['cust_id']; 
			 $subject1= $c_name1['subject']; 
			  
			 $com_name11= "select name,contact,company,userid from customer where email='$cust_id1'";
			 $com_details11 = $conn->query($com_name11);
			$c_name11= mysqli_fetch_assoc($com_details11);
			$customer_name1=$c_name11['name'];   
			$contact1=$c_name11['contact'];  
			$company1=$c_name11['company'];  
			
			if($_POST['entered_otp']==''){
			$otp = random_int(100000, 999999);
			 $_SESSION['otp'] = $otp;
			 $_SESSION['ticket_id'] = $tkt_id;
			
				$qry_chk="SELECT * FROM whatsapp_template WHERE type = 'closed_otp' AND company_id = '".$_SESSION['company_id']."'";
						 $rs_chk = $conn->query($qry_chk);
						$row_chk = mysqli_fetch_assoc($rs_chk);
						$type = $row_chk['type']; 
						$messages = $row_chk['content'];
						$messages = str_replace('#customer_name',$customer_name1,$messages);
						$messages = str_replace('#otp',$otp,$messages);
						$messages = str_replace('#tkt_id',$tkt_id,$messages);
						$messages = str_replace('#subject',$subject1,$messages);
						
						$template_name = $row_chk['template_name'];
						$mobile = $contact1;     
						send_whatsapp_msg_queqe($mobile,$template_name,$type,$messages);
						
				if($otp!=''){		
			echo "<script>alert('OTP send successfully pls enter otp for closed this ticket');window.location='../support/edit_ticket.php?id=".$tkt_id."';</script>";
exit;			
				}
			}
				
				
				
				  $entered_otp = $_POST['entered_otp']; 
    $session_otp = $_POST['session_otp'];

    if ($entered_otp != $_SESSION['otp']) {
        echo "<script>alert('Invalid OTP. Please try again.');window.location='edit_ticket.php?id=".$_POST['id']."';</script>";
        exit();
    }
    	
	
}     
	

		  
		  
		  $sql_upd = "update support_tktdetails set status = '".$status."',closed_date='$currendatetime',closed_user_id='$user_id' where tkt_id = '".$tkt_id."' ";  
							// $result=mysqli_query($db, $sql_upd) or die(mysqli_error($db));
							$result = $conn->query($sql_upd);
							
							if($row_info['service_otp_alert']=='Yes'){
							 unset($_SESSION['otp']);
							}       
							     
							
						
						
						
				$qry_time_hist = "SELECT * FROM ticket_history WHERE tkt_id = '$tkt_id' ORDER BY id DESC LIMIT 1";
$time_hist_qry = mysqli_query($db, $qry_time_hist);
$rowre_qry = mysqli_fetch_assoc($time_hist_qry);

if ($rowre_qry) {
    $create_datetime = strtotime($rowre_qry['created_at']); 
    $current_time = time(); 
    
   
    $created_date = date('Y-m-d', $create_datetime); 
    $current_date = date('Y-m-d', $current_time); 
    
    if ($created_date == $current_date) {
        $total_diff_sec = $current_time - $create_datetime;
    } else {
        $end_of_created_day = strtotime($created_date . ' 23:59:59');
        $diff_created_day = $end_of_created_day - $create_datetime;
        $start_of_current_day = strtotime($current_date . ' 00:00:00');
        $diff_current_day = $current_time - $start_of_current_day;
        $total_diff_sec = $diff_created_day + $diff_current_day;
    }
    $qry_update_ticket = "UPDATE ticket_history SET total_time = '$total_diff_sec' WHERE id = '".$rowre_qry['id']."'";
    mysqli_query($db, $qry_update_ticket);
}

				
							

							
		
	  }
	  else{
		 $currendatetime=''; 
		 
		 $sql_upd = "update support_tktdetails set status = '".$status."' where tkt_id = '".$tkt_id."' ";  
							// $result=mysqli_query($db, $sql_upd) or die(mysqli_error($db));
							$result = $conn->query($sql_upd);
	  }        
		
							
							//whatsapp sms
							
							 if($status !='Closed'){
							
							 $com_name= "select subject,cust_id,level from support_tktdetails where tkt_id='".$tkt_id."'";
							 $com_details = $conn->query($com_name);
			$c_name= mysqli_fetch_assoc($com_details);
			 $cust_id= $c_name['cust_id']; 
			 $subject= $c_name['subject']; 
			 $t_level= $c_name['level']; 
			  
			 $com_name1= "select name,contact,email,userid from customer where email='$cust_id'";
			 $com_details1 = $conn->query($com_name1);
			$c_name1= mysqli_fetch_assoc($com_details1);
			$customer_name=$c_name1['name'];   
			$contact=$c_name1['contact'];  
			$cus_email=$c_name1['email'];  
			// echo "string"; die;
			
			
		
			if($row_info['service_wttsup'] == 'Yes') {
				
				//echo "string"; die;  
				
				$feedback_link = $domain."/admin/support/feedback_form.php?tkt_id=" . $tkt_id; 
				
				mysqli_set_charset($db, "utf8mb4");
 mysqli_set_charset($conn, "utf8mb4");
					
							$qry_chk="SELECT * FROM whatsapp_template WHERE type = 'update_ticket' AND company_id = '".$_SESSION['company_id']."'";
						 $rs_chk = $conn->query($qry_chk);
						$row_chk = mysqli_fetch_assoc($rs_chk);
						$type = $row_chk['type']; 
						$messages = $row_chk['content'];
						
						
						$messages = str_replace('#customer_name',$customer_name,$messages);
						$messages = str_replace('#ticket_id',$tkt_id,$messages);
						$messages = str_replace('#priority',display_priority_name($t_level),$messages);
						$messages = str_replace('#subject',$subject,$messages);
						$messages = str_replace('#status',$status,$messages);
						$messages = str_replace('#feedback_link',$feedback_link,$messages);
						
						
						$template_name = $row_chk['template_name'];
						$mobile = $contact;     
						send_whatsapp_msg_queqe($mobile,$template_name,$type,$messages);
			}
			
			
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
      AND type = 'Update Ticket' 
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
						$email_messages = str_replace('#ticket_id',$tkt_id,$email_messages);
						$email_messages = str_replace('#subject',$subject,$email_messages);
						$email_messages = str_replace('#status',$status,$email_messages);
					
						$email_cus = $cus_email;


 leadofy_mail_api($api_key, $res_email_temp['subject'], $email_cus, '1', $email_messages, "#", $row_info['emailer_name'], $email, $row_info['reply_to_name'],$row_info['reply_to_email']); 						
	}
}
						
							 }
						
						//end whatsapp sms code



						
		if($result)
		{
                   
//                    $Quewr="SELECT * FROM `customer` WHERE `email` LIKE '%krishna@adisoftronics.in%' AND `company_id` = 23";
			//$result = $conn->query($sql);
			//header("Location:../support/edit_ticket.php?id=".$tkt_id."");
                   
//                    print_r($row);
                    if($status =='Closed'){
						
						
						 $com_name= "select subject,cust_id,level from support_tktdetails where tkt_id='".$tkt_id."'";
							 $com_details = $conn->query($com_name);
			$c_name= mysqli_fetch_assoc($com_details);
			 $cust_id= $c_name['cust_id']; 
			 $subject= $c_name['subject']; 
			 $t_level= $c_name['level']; 
			
			  
			 $com_name1= "select name,contact,email,company,userid from customer where email='$cust_id'";
			 $com_details1 = $conn->query($com_name1);
			$c_name1= mysqli_fetch_assoc($com_details1);
			$customer_name=$c_name1['name'];   
			$contact=$c_name1['contact'];  
			$company=$c_name1['company'];  
			$cus_email=$c_name1['email'];  
			
			$qry_info68="select * from user where company='$company' and level='admin' limit 1";
$rs_info124 = mysqli_query($db,$qry_info68) or die (mysqli_error($db));
$getemail= mysqli_fetch_assoc($rs_info124);
			
			$qry_info="select * from user_support where company_id='".$_SESSION['company_id']."' limit 1";
$rs_info = mysqli_query($db,$qry_info) or die (mysqli_error($db));
$row_info = mysqli_fetch_assoc($rs_info);
		  
			if($row_info['service_wttsup'] == 'Yes') {
				mysqli_set_charset($db, "utf8mb4");
 mysqli_set_charset($conn, "utf8mb4");
				
				 $domain=$_SERVER['SERVER_NAME']; 
							 $feedback_link = $domain."/admin/support/feedback_form.php?tkt_id=" . $tkt_id; 
							$qry_chk="SELECT * FROM whatsapp_template WHERE type = 'close_ticket' AND company_id = '".$_SESSION['company_id']."'";
						 $rs_chk = $conn->query($qry_chk);
						$row_chk = mysqli_fetch_assoc($rs_chk);
						$type = $row_chk['type']; 
						$messages = $row_chk['content'];
						
						
						$messages = str_replace('#customer_name',$customer_name,$messages);
						$messages = str_replace('#ticket_id',$tkt_id,$messages);
						$messages = str_replace('#priority',display_priority_name($t_level),$messages);
						$messages = str_replace('#subject',$subject,$messages);
						$messages = str_replace('#status',$status,$messages);
						$messages = str_replace('#feedback_link',$feedback_link,$messages); 
						
						
					

						
						$template_name = $row_chk['template_name'];
						$mobile = $contact; 
// print_r($messages);	 die;					
						send_whatsapp_msg_queqe($mobile,$template_name,$type,$messages);
			}
			
			//closed email wttsup
			
			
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
      AND type = 'Close Ticket' 
    ORDER BY (company_id = '".$_SESSION['company_id']."' ) DESC, id DESC 
    LIMIT 1
";
						$rs_email_temp= mysqli_query($db,$qry_email_temp);
						$res_email_temp= mysqli_fetch_assoc($rs_email_temp);
						
						$type = $res_email_temp['type']; 
						$close_email_messages = $res_email_temp['content'];
						$close_email_messages = str_replace('#mail_data',$close_email_messages,$a_temp_message1);
						  $close_email_messages = str_replace("#Company_name", $row_info['emailer_name'], $close_email_messages);
						$close_email_messages = str_replace('#ticket_id',$tkt_id,$close_email_messages);
						$close_email_messages = str_replace('#subject',$subject,$close_email_messages);  
						$close_email_messages = str_replace('#company_name',$customer_name,$close_email_messages);   
						$close_email_messages = str_replace('#feedback_link',$feedback_link,$close_email_messages);  
						$email_cus = $cus_email;


 leadofy_mail_api($api_key, $res_email_temp['subject'], $email_cus, '1', $close_email_messages, "#", $row_info['emailer_name'], $email, $row_info['reply_to_name'],  $row_info['reply_to_email']); 						
	}
}
			
			

						
                        $comp_id=$_SESSION['company_id'];
                        $query_data = "SELECT * FROM support_tktdetails join customer on support_tktdetails.cust_id=customer.email where customer.company_id = '$comp_id' and support_tktdetails.tkt_id = '$tkt_id'";
                        $data = mysqli_query($conn, $query_data);
                        $row = mysqli_fetch_array($data);
						$contacts_phone = $row['contact'];
//                        print_r($row);
                        if($row['contact'])
                        {
                            $qrytrans1="select * from user where level = 'admin' and company_id = '".$comp_id."'";
                            $rstrans1 = mysqli_query($db, $qrytrans1) or die (mysqli_error($db));
                            while($rowtrans1 = mysqli_fetch_array($rstrans1))
                            {
                            $mobile = $rowtrans1['mobile'];
                            $company1 = $rowtrans1['company'];
                            $partner_id = $rowtrans1['r_type'];
                             $a_userid = $rowtrans1['userid'];

                            /***************
                            *BEGIN Selecting Business Partner sms account details And URL
                            ****************/
//                         print_r($_SESSION);
                            $qry_partner="SELECT * from partners where partner_id='".mysqli_real_escape_string($db, $partner_id)."'";
                            $rs_partner=mysqli_query($db, $qry_partner);
                            $row_partner=mysqli_fetch_array($rs_partner);    
                            $p_sms_api=$row_partner['sms_api'];
                            
                            $qry_support="SELECT * from user_support where userid='".$a_userid."' and company_id = '".$comp_id."'";
//                            $qry_support="SELECT * from user_support where userid='".$_SESSION['user_id']."' and company_id = '".$comp_id."'";
                            $rs_support=mysqli_query($db, $qry_support);
                            $row_support=mysqli_fetch_array($rs_support); 
                            
                            $p_userid=$row_support['sms_userid'];
                            $p_pswd=$row_support['sms_pswd'];
                            $p_senderid=$row_support['sms_senderid'];
							$sms_receiver=$row_support['sms_receiver'];
                        //    $p_partner_url=$row_partner['url'];
                            $p_partner_url="BROG SUITE";
							
							/*
                            $api = str_replace("[@username]",$p_userid,$p_sms_api);
                            $api = str_replace("[@password]",$p_pswd,$api);
                            $user_api = str_replace("[@sender]",$p_senderid,$api);                             
                            $user_api = str_replace("[@number]",$row['contact'],$user_api); 
                           	//$message="Dear Customer,Ticket Id- ".$row['tkt_id']."   regarding ".$row['subject']."  has been resolved & closed. We value your association. Thanks- ".$row['company'];
						   	$compName = $_SESSION['company']."".$sms_receiver;
						   	$message="Dear Customer,Ticket Id- ".$row['tkt_id']."  regarding ".$row['subject']." for ".$row['service']." has been resolved & closed. We value your association. Thanks- ".$compName;
                          	$message = urlencode($message);
                           	$user_api = str_replace("[@msg]",$message,$user_api); 
							//echo $user_api;
                            $aa=file_get_contents($user_api);
                        	//$sms_url = "http://smsby2.in/sendsms.php?username=$userid&password=$pswd&sender=[@sender]&mobile=[@number]&message=[@msg]&route=T";
							*/
							
							
							
					// echo "hello"; die;		
			//sending mail for take feedback				
 $to = $cust_id; 
$subject = "Share Your Feedback regarding Ticket Id-" . $tkt_id;
$message = '';
$message .= "Hi, Ticket Id- $tkt_id has been processed for closure. Hope your incident has been solved, $customer_name. Please share your feedback by clicking on the given link:<br>";
$message .= '<a href="' . $feedback_link . '">' . $feedback_link . '</a><br>';
 $from = $getemail['email'];                

// Assuming $a_temp_message1 is already defined elsewhere in your code
$message2 = str_replace("#mail_data", $message, $a_temp_message1); 
$message3 = str_replace("#Company_name", $row_info['emailer_name'], $message2); 

if ($leadofy_active == 'Yes') {                                  
    $leadofy_api_key = $leadofy_api_key;
} else {
    $leadofy_api_key = "YjMzYzNjMTE0MjgwZDg0YjdkNzNlNmM0YThhOTE0NDI=";
}

leadofy_mail_api(
    $api_key, 
    $subject, 
    $to, 
    '1', 
    $message3, 
    "#", 
    $row_info['emailer_name'], 
    $from, 
    $row_info['reply_to_name'], 
    $row_info['reply_to_email'], 
);

	

							// Find Brand Name
							$brand_name="";
							$sqlBrand="SELECT `brand_name` FROM `company_info` WHERE `company_name` = '".$_SESSION['company']."'";
							$sqlBrand=mysqli_query($conn, $sqlBrand) or die(mysqli_error($conn));
							$sqlBrandRow=mysqli_fetch_array($sqlBrand);
							$brand_name = $sqlBrandRow['brand_name'];


							$compName = $sms_receiver."".$brand_name;
							$cu_msg = "Dear Customer, ticket ID ".$row['tkt_id']." regarding ".$row['subject']." for ".$row['service']." has been resolved & closed.We value your association.Thanks-".$compName;
							if(!empty($contacts_phone)){
								//sendsms_apis($contacts_phone, $cu_msg, $p_userid, $p_pswd, $p_senderid);
							}


							$qry_exist = "select intract_key from whatsapp_key where  company_id = '".$_SESSION['company_id']."'";
							     $rs_email=$conn->query($qry_exist);
							     $row_email=$rs_email->fetch_assoc();
							     $token = $row_email['intract_key'];
							    include_once '../intrecat_main_file.php';
							    if($token){
							    	// print_r($cust_name);
							    	if($cust_name){
							    		$cust_name = $cust_name;
							    	}else{
							    		$cust_name = "";
							    	}
							    	//intrecat_send_sms($cust_name,$contacts_phone,$cu_msg,$token,$db);

							    }




                            }
                        }
                    }

                    echo "<script>alert('DO YOU WANT TO UPDATE STATUS?');window.location='../support/edit_ticket.php?id=".$tkt_id."';</script>";
		}
		else
		{
			// echo "Updated not completed.".mysqli_error(die($conn));
		}
	}


	if(isset($_POST['assign']))
	{
		$department = $_POST['assign_department'];
		$esc_lvl = $_POST['assign_escalation'];
		$userid = $_POST['assign_user'];

	
		
		$sql_upd_assign = "update support_tktdetails, customer set support_tktdetails.department = '$department', support_tktdetails.esc_lvl = '$esc_lvl',customer.userid = '$userid' where support_tktdetails.tkt_id = '$tkt_id' and customer.email='$email'";

		//$sql_upd_user = "update customer set userid = '$userid' where email='".$row['cust_id']."' ";

		
		$result = mysqli_query($conn, $sql_upd_assign);

		

		if($result)
		{
			
			

			//$result = $conn->query($sql);
			echo "<script>alert('DO YOU WANT TO UPDATE RECORDS?');window.location='../support/edit_ticket.php?id=".$tkt_id."';</script>";
		}
		else
		{
			// echo "Updated not completed.".mysqli_error(die($conn));
		}
	}
	
?>