<?php 

require_once('../config.php');

$myfile = fopen("newfile34.txt", "w");
$txt = "John Doe\n";
fwrite($myfile, $txt);
fclose($myfile);

$rawPostData = file_get_contents("php://input");

// Decode JSON into an associative array
$post = json_decode($rawPostData, true);

// Immediately respond to Tata
http_response_code(200);
echo "OK";

// Send response to client
if (ob_get_level()) {
    ob_end_flush();
}
flush();

// Continue script even after client disconnects
ignore_user_abort(true);
set_time_limit(0);

// ==========================
// All your existing code starts here
// ==========================

// $post = $_POST;  
$serialized_array = serialize($post);




$caller_number = substr($post['caller_id_number'], -10);
$executive_number = substr($post['call_to_number'], -10);
if(isset($post['recording_url'])){
    $callrecordingurl  = $post['recording_url'];
} else {
    $callrecordingurl  = "";
}

if(!empty($post['answered_agent'])){
    $exec_no = $post['answered_agent'];
    $exec_no = serialize($exec_no);
    $exec_no1 = substr($post['answered_agent']['number'], -10);
} else {
    $exec_no = "";
    $exec_no1 = "";
}

if(!empty($post['missed_agent'])){
    $exec_missed = $post['missed_agent'];
    $exec_missed = serialize($exec_missed);
    $exec_missed1 = substr($post['missed_agent'][0]['number'], -10);
} else {
    $exec_missed = "Not Assigned";
    $exec_missed1 = "";
}

if(!empty($exec_no1)){
    $mobile_user = $exec_no1;
} else {
    $mobile_user = $exec_missed1;
}

$call_id = $post['call_id'];

// // For CDR ----
 $sqlUsrCDR = "SELECT sno FROM user WHERE support = 'yes' AND mobile='".$mobile_user."' AND company_id = '527'   limit 0,1";
$sqlUsrCDRs = mysql_query($sqlUsrCDR)or die(mysql_error());
if( mysql_num_rows($sqlUsrCDRs) > 0 ){
    $serviceCDR = "1";
} else {
    $serviceCDR = "0";
}
// For CDR #END ----

if(isset($post['start_stamp'])){
    $remarks = "Call Time:- ".$post['start_stamp'];
} else {
    $remarks = "";
}
// $call_status = "Hangup Call";
$call_status = $post['call_status'];

$call_start_time = $post['start_stamp'];
$duration = $post['duration'];

//=============
$exe_remark = "User Not Available";
//$sqlUsrs = "SELECT * FROM user WHERE 1 AND (mobile='".$executive_number."' OR mobile = '".$exec_no1."' OR mobile = '".$exec_missed1."') AND company_id = '527' limit 0,1";
$sqlUsrs = "SELECT * FROM user WHERE 1 AND mobile='".$mobile_user."' AND company_id = '527'   limit 0,1";
$findUser = mysql_query($sqlUsrs)or die(mysql_error());
while($rowUsr = mysql_fetch_assoc($findUser)){
	$userid=$rowUsr['userid'];
    $contact=$rowUsr['mobile'];
    $person_name=$rowUsr['name'];
    $company = $rowUsr['company'];
    $company_id = $rowUsr['company_id'];
    $exe_remark = "";
}

$query2="insert into tbl_tata_ivr (test, test_date, comments, exective_no, lead_id, recording_url, exec_no, exec_no1, exec_missed, exec_missed1, exe_remark, service_cdr, call_start_time, exective_name, duration, company_id,call_status) values 
('".$caller_number."', '".date('Y-m-d H:i:s')."', '".$serialized_array."', '".$executive_number."', '', '".$callrecordingurl."', '".$exec_no."', '".$exec_no1."', '".$exec_missed."', '".$exec_missed1."', 'Click to Call Save...', '".$serviceCDR."', '".$call_start_time."', '".$userid."', '".$duration."', '".$company_id."','$call_status')";
$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
if($rstrans2){
	echo "Submited";
	echo "<br>";
} else {
	echo "Something went wrong!!";
}

// ==============


//--------------------------Update followup date START-----------------------------//
$contact = $executive_number;
if($contact){
	$query_customer = "SELECT email FROM customer WHERE contact like '%$contact%' AND company_id ='527'";
	$rs_customer = $conn->query($query_customer) or die("Query failed: " . $conn->error);
	$customer = $rs_customer->fetch_assoc();
	$customer_email = $customer['email'];

	$today = date('Y-m-d');
	$future15 = date('Y-m-d', strtotime('+15 days'));
	
	if($customer_email && $call_status == 'answered'){
		$query_ticket = "UPDATE support_tktdetails SET prev_follow_up_date = '$today',next_follow_up_date = '$future15' WHERE cust_id = '$customer_email' AND company_id ='527'";
		$rs_ticket = $conn->query($query_ticket) or die("Query failed: " . $conn->error);
	} 
}
//--------------------------Update followup date END------------------------------// 




// Update Or Add Lead......
$leadSno = 0;
 $sqlLead = "SELECT sno FROM lead_info WHERE contact like '%".$executive_number."%' AND company = '".$company."' limit 0,1";
$sqlLead = mysql_query($sqlLead)or die(mysql_error());
while($rowLead = mysql_fetch_assoc($sqlLead)){
	$leadSno = $rowLead['sno'];
}

if($leadSno > 0){
    $remarks_log = "Outgoing Call For Customer - <br> ".$remarks."";
    $query1="update lead_info set `last_update`='".date('Y-m-d H:i:s')."' where sno='".$leadSno."' ";
    $rstrans = mysql_query($query1, $db) or die (mysql_error($db));

    $query_6="insert into lead_logs_trans (lead_id,user_id,comment,company, recording_url) values ('".$leadSno."','".$userid."', '".$remarks_log."','".$company."', '".$callrecordingurl."')";
    $rstrans1 = mysql_query($query_6, $db) or die (mysql_error($db));
	if($rstrans1){
		echo 'lead log added';
		echo "<br>";
	}

    
}





//==--////


// Insert Into Service Desk Table
if($serviceCDR == '1'){
    $sqlS = "INSERT INTO `tbl_tata_service`(
        `dial_whom`, `start_time`, `agent_name`, `status`, `call_sid`, `talk_duration`, `recording_url`, `direction`, `company`, `call_group`) VALUES (
        '".$caller_number."','".$call_start_time."','".$userid."','Click To Call','".$call_id."','".$duration."','".$callrecordingurl."','WEBOBD','".$company."', 'Service Team')";
    $sqlS = mysql_query($sqlS, $db) or die (mysql_error($db));
}
 ?>