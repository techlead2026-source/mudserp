<?php 
//include_once('chklogin.php');
include_once('../config.php');

// YmJhYTVjOGQwYjBmMGNlMDEyMTZmNzI0ZTVmN2VkNjU=	
$val = 1;
if($val == 1){

	$cruent_time = date('H:i:s');
	
	if($cruent_time < "09:00:00" or $cruent_time > "20:00:00"){
	$qrytransv = "select * from email_history where mail_status = 0  limit 100";
	}else{
	$qrytransv = "select * from email_history where mail_status = 0 and type != 'ROS weekly Update' limit 50";
	}

    $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
    while ($rowre = mysql_fetch_assoc($rstransv)) {
		$sno = $rowre['sno'];
		$subject = $rowre['subject'];
		$to_email = $rowre['to_email'];
		$message = $rowre['message'];
		$company1 = $rowre['company_id'];
		$from_email = $rowre['from_email'];  
		
		leadofy_mail_api('YmJhYTVjOGQwYjBmMGNlMDEyMTZmNzI0ZTVmN2VkNjU=', $subject, $to_email, '1', $message, '#', $company1, $from_email, $company1, $from_email);
		
		$qryupdate = "UPDATE email_history SET mail_status = 1, status = 'Delivered' WHERE sno = $sno";
		$rstransv1 = mysql_query($qryupdate, $db) or die(mysql_error($db)); 

		
	}

}  

?>	