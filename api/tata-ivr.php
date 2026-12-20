<?php 

require_once('../config.php');

    $myfile = fopen("newfile23.txt", "w") or die("Unable to open file!");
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


// $post = $_REQUEST;


$serialized_array = serialize($post);

/*
$json_string = json_encode($_POST);
$file_handle = fopen('tata-ivr.json', 'w');
fwrite($file_handle, $json_string);
fclose($file_handle);
file_put_contents('tata-ivr.txt', file_get_contents('php://input'));
*/

$caller_number = substr($post['caller_id_number'], -10);
$executive_number = substr($post['call_to_number'], -10);
if(isset($post['recording_url'])){
    $callrecordingurl  = $post['recording_url'];
} else {
    $callrecordingurl  = "";
}

if(!empty($post["answered_agent"])){
    $exec_no = $post['answered_agent'];
    $exec_no = serialize($exec_no);
    $exec_no111 = $post['answered_agent']['number'];
    $exec_no1 = substr($exec_no111, -10);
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

$call_id = $post['call_id'];
$call_start_time = $post['start_stamp'];
$duration = $post['duration'];
$direction = $post['direction'];

if(isset($post['start_stamp'])){
    $remarks = "Call Time:- ".$post['start_stamp'];
} else {
    $remarks = "";
}
//$call_status = "Hangup Call";
$call_status = $post['call_status'];

if(!empty($exec_no1)){
    $mobile_user = $exec_no1;
	// echo '$exec_no1 = '. $exec_no1;
	// echo "<br>";
} else if(!empty($exec_missed1)) {
    $mobile_user = $exec_missed1;
	// echo '$exec_missed1 = '. $exec_missed1;
	// echo "<br>";
} else {
    $mobile_user = $executive_number;
	// echo '$executive_number = '. $executive_number;
	// echo "<br>";
} 

// ==============

// // For CDR ----
$sqlUsrCDR = "SELECT sno FROM user WHERE support = 'yes' AND mobile='".$mobile_user."' AND company_id = '527'   limit 0,1";
$sqlUsrCDRs = mysql_query($sqlUsrCDR)or die(mysql_error());
if( mysql_num_rows($sqlUsrCDRs) > 0 ){
    $serviceCDR = "1";
} else {
    $serviceCDR = "0";
}
// For CDR #END ----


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
    $exe_remark = "";
}

// Update Or Add Lead......
$leadSno = 0;
// echo "<br>"; 
 $sqlLead = "SELECT sno,status FROM lead_info WHERE contact LIKE '%".$caller_number."%' AND company = '".$company."' limit 0,1";
$sqlLead = mysql_query($sqlLead)or die(mysql_error());
while($rowLead = mysql_fetch_assoc($sqlLead)){
	$leadSno = $rowLead['sno'];
	$status = $rowLead['status'];
}
if($leadSno > 0){
	// echo $leadSno;  
    $remarks_log = "Again Call From Customer - <br> ".$remarks."";
	if ($status != 'Converted' && $status != 'Agreement Prepared' && $status != 'Payment Received' && $status != 'New Lead' && $status != 'In Discussion' && $status != 'Follow Up' && $status != 'Repeat New Lead' && $status != 'Potential' && $status != 'Process Started' && $status != 'Duplicate Lead'){
		$qry_lead_update ="update lead_info set status = 'Repeat New Lead', last_update='".date('Y-m-d H:i:s')."',date = '".date('Y-m-d')."' where sno ='".$leadSno."' ";
		$rstrans = mysql_query($qry_lead_update, $db) or die (mysql_error($db));
		if($rstrans){
			$remarks_log .= " Lead status has been updated from $status to Repeat New Lead";
		}
	} 
	
    // echo $query1="update lead_info set `last_update`='".date('Y-m-d H:i:s')."' where sno='".$leadSno."' ";
    // $rstrans = mysql_query($query1, $db) or die (mysql_error($db));

    $query_6="insert into lead_logs_trans (lead_id,user_id,comment,company, recording_url) values ('".$leadSno."','".$userid."', '".$remarks_log."','".$company."', '".$callrecordingurl."')";
    $rstrans1 = mysql_query($query_6, $db) or die (mysql_error($db)); 
	if($rstrans1){
		echo 'lead updated successfully';
		echo "<br>";
	}
} else {
    $query1 = "INSERT INTO `lead_info`(`product_ss`,`product_s`,`product`,`lead_company`, `person_name`, `lead_adder`, `assign_to`, `contact`, `date`,  `caller_status`, `remark`, `company`, `add_date`, `last_update`, `source`, `status`, `recording_url`) 
    VALUES ('Service','Legal','Recovery Of Shares','".$company."', '".$person_name."','Telephony','".$person_name."','".$caller_number."', '".date('Y-m-d')."', '".$call_status."', '".$remarks."', '".$company."', '".date('Y-m-d H:i:s')."', '".date('Y-m-d H:i:s')."', 'callAPI', 'New Lead', '".$callrecordingurl."')"; 
    $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
	$last_insert_id = mysql_insert_id($db);
	
    $remarks_log = "First Call From Customer - <br> ".$remarks."";
	 
	$query_6="insert into lead_logs_trans (lead_id,user_id,comment,company, recording_url) values ('".$last_insert_id."','".$userid."', '".$remarks_log."','".$company."', '".$callrecordingurl."')";
	$rstrans3 = mysql_query($query_6, $db) or die (mysql_error($db));
	if($rstrans3){
		echo 'lead added successfully';
		echo "<br>";
	}
	
}


// Delete From Here Later----
$query2="insert into tbl_tata_ivr (test, test_date, comments, exective_no, lead_id, recording_url, exec_no, exec_no1, exec_missed, exec_missed1, exe_remark,duration,company_id,direction,call_start_time,call_status) values ('".$caller_number."', '".date('Y-m-d H:i:s')."', '".$serialized_array."', '".$executive_number."', '".$leadSno."', '".$callrecordingurl."', '".$exec_no."', '".$exec_no1."', '".$exec_missed."', '".$exec_missed1."', '".$exe_remark."','$duration','527','$direction','$call_start_time','$call_status')";
$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
if($rstrans2){
	echo "Submited";
		echo "<br>";
} else {
	echo "Something went wrong!!";
		echo "<br>";
}
//==--//// 

//--------------------------Update followup date START-----------------------------//
$contact = $caller_number;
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




// Insert Into Service Desk Table
if($serviceCDR == '1'){
    $sqlS = "INSERT INTO `tbl_tata_service`(
        `dial_whom`, `start_time`, `agent_name`, `status`, `call_sid`, `talk_duration`, `recording_url`, `direction`, `company`, `call_group`) VALUES (
        '".$caller_number."','".$call_start_time."','".$userid."','".$call_status."','".$call_id."','".$duration."','".$callrecordingurl."','IVR','".$company."', 'Service Team')";
    $sqlS = mysql_query($sqlS, $db) or die (mysql_error($db));
	if($sqlS){
		// echo 'inserted into service desk';
		// echo "<br>"; 
	}
}






 ?>