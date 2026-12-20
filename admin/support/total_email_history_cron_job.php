<?php 
// die;
//include_once('chklogin.php');
include_once('../config.php');

// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

// YmJhYTVjOGQwYjBmMGNlMDEyMTZmNzI0ZTVmN2VkNjU=	
$val = 1;
if($val == 1){
	
	ignore_user_abort(true);

	$cruent_time = date('H:i:s');
	
	// if($cruent_time < "09:00:00" or $cruent_time > "20:00:00"){
		
		$qrytransv = "select * from mudsborg_email_history.email_history where mail_status = 0 AND company_id = '527' AND  type != 'Auto Proforma Invoice Reminder' limit 200";
		
	// }else{
		// $qrytransv = "select * from mudsborg_email_history.email_history where mail_status = 0 and type != 'ROS weekly Update' limit 100";  
	// }
	// $qrytransv = "select * from mudsborg_email_history.email_history where mail_status = 0 limit 50"; 
 
    $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
    while ($rowre = mysql_fetch_assoc($rstransv)) { 
		$sno = $rowre['sno'];
		$subject = $rowre['subject'];
		$to_email = $rowre['to_email'];
		$cc_email = $rowre['cc_email'];
		$message = $rowre['message'];
		$company1 = $rowre['company_id'];
		$company = 'Muds Management Private Limited';
		$from_email = $rowre['from_email'];  
		$type = $rowre['type'];  
		
		if($type == 'RTA PENDING STAGE 2' || $type == 'RTA PENDING STAGE 5'){
			$api_key = 'MzQ0NGE4ODljNDk4ZDE0ZDJiM2M0YWY5MzU3YjQ2MGM=';
		}else{
			// $api_key = 'ODc1MTYwMjhmNzRmODQ3MTA3ZTViNTVkZTRjOGI5OTE=';// mail8506 api key
			$api_key = 'M2QwYjBjZTc5ZmM0ZDI0YTZjYjc3ZWJmMzYyMjIwZDg=';// New mail server mail8506 api key
		}
		
		$updated_at = date('Y-m-d H:i:s');
		$qryupdate = "UPDATE mudsborg_email_history.email_history SET mail_status = 1, status = 'Delivered',updated_at = NOW() WHERE sno = $sno";
		$rstransv1 = mysql_query($qryupdate, $db) or die(mysql_error($db)); 
		
		leadofy_mail_api($api_key, $subject, $to_email, '1', $message, '#', $company, $from_email, $company, $from_email,$cc_email); 
		

		 
	} 
	 if (date('H') <= "09" || date('H') >= "20") {
	//if (1 != 1) {
		$qrytransv = "SELECT * FROM mudsborg_email_history.email_history_new WHERE mail_status = 0 LIMIT 200"; 
		$rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
 
		while ($rowre = mysql_fetch_assoc($rstransv)) { 
			$sno = $rowre['sno'];
			$subject = $rowre['subject'];
			$to_email = $rowre['to_email'];
			$message = $rowre['message'];
			$company1 = $rowre['company_id'];
			$from_email = $rowre['from_email'];  

			// Attempt to update the row first
			$qryupdate = "UPDATE mudsborg_email_history.email_history_new 
						  SET mail_status = 1, status = 'Delivered', updated_at = NOW() 
						  WHERE sno = $sno AND mail_status = 0";

			$rstransv1 = mysql_query($qryupdate, $db) or die(mysql_error($db)); 
			
			// Only proceed if the update affected a row (i.e., not locked or already processed)
			if (mysql_affected_rows($db) > 0) {
				if (!$rstransv1) {
					// Table is likely locked
					$error = mysql_error($db);
					if (strpos($error, 'locked') !== false) {
						echo "Table is locked. Skipping email send.";
						exit;
					}
				}else{
				$api_key = 'M2QwYjBjZTc5ZmM0ZDI0YTZjYjc3ZWJmMzYyMjIwZDg='; // mail8506 api key

				// Now send the email
				leadofy_mail_api($api_key, $subject, $to_email, '1', $message, '#', $company1, $from_email, $company1, $from_email); 
				}
			} else {
				// Skip sending mail as the update didn't go through (possibly due to lock)
				// Optionally log or handle this
			}
		}
	}

	 if (date('H') <= "09" || date('H') >= "20") {
	//if (1 != 1) {
		$qrytransv = "SELECT * FROM mudsborg_email_history.email_history_new WHERE mail_status = 0 LIMIT 200"; 
		$rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
 
		while ($rowre = mysql_fetch_assoc($rstransv)) { 
			$sno = $rowre['sno'];
			$subject = $rowre['subject'];
			$to_email = $rowre['to_email'];
			$message = $rowre['message'];
			$company1 = $rowre['company_id'];
			$from_email = $rowre['from_email'];  

			// Attempt to update the row first
			$qryupdate = "UPDATE mudsborg_email_history.email_history_new 
						  SET mail_status = 1, status = 'Delivered', updated_at = NOW() 
						  WHERE sno = $sno AND mail_status = 0";

			$rstransv1 = mysql_query($qryupdate, $db) or die(mysql_error($db)); 
			
			// Only proceed if the update affected a row (i.e., not locked or already processed)
			if (mysql_affected_rows($db) > 0) {
				if (!$rstransv1) {
					// Table is likely locked
					$error = mysql_error($db);
					if (strpos($error, 'locked') !== false) {
						echo "Table is locked. Skipping email send.";
						exit;
					}
				}else{
				$api_key = 'M2QwYjBjZTc5ZmM0ZDI0YTZjYjc3ZWJmMzYyMjIwZDg='; // mail8506 api key

				// Now send the email
				leadofy_mail_api($api_key, $subject, $to_email, '1', $message, '#', $company1, $from_email, $company1, $from_email); 
				}
			} else {
				// Skip sending mail as the update didn't go through (possibly due to lock)
				// Optionally log or handle this
			}
		}
	}
	
	 // if (date('H') <= "09" || date('H') >= "20") {
	if (1 == 1) {
		$qrytransv = "SELECT * FROM mudsborg_email_history.email_update WHERE mail_status = 0 LIMIT 300"; 
		$rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
 
		while ($rowre = mysql_fetch_assoc($rstransv)) { 
			$sno = $rowre['sno'];
			$subject = $rowre['subject'];
			$to_email = $rowre['to_email'];
			$message = $rowre['message'];
			$company1 = $rowre['company_id'];
			$from_email = $rowre['from_email'];   

			// Attempt to update the row first
			$qryupdate = "UPDATE mudsborg_email_history.email_update 
						  SET mail_status = 1, status = 'Delivered', updated_at = NOW() 
						  WHERE sno = $sno AND mail_status = 0";

			$rstransv1 = mysql_query($qryupdate, $db) or die(mysql_error($db)); 
			
			// Only proceed if the update affected a row (i.e., not locked or already processed)
			if (mysql_affected_rows($db) > 0) {
				if (!$rstransv1) {
					// Table is likely locked
					$error = mysql_error($db);
					if (strpos($error, 'locked') !== false) {
						echo "Table is locked. Skipping email send.";
						exit;
					}
				}else{
				$api_key = 'M2QwYjBjZTc5ZmM0ZDI0YTZjYjc3ZWJmMzYyMjIwZDg='; // mail8506 api key

				// Now send the email
				leadofy_mail_api($api_key, $subject, $to_email, '1', $message, '#', $company1, $from_email, $company1, $from_email); 
				}
			} else {
				// Skip sending mail as the update didn't go through (possibly due to lock)
				// Optionally log or handle this
			}
		}
	}
}  

?>	