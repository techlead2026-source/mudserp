<?php 

//

require_once('../config.php');
// Connects to your Database 


$call_start_time="2021-10-09 10:59:45";
$call_end_time="2021-10-09 10:59:21";
$caller_number="8743871980";
$executive_name="Sunil";
$executive_number="8929964062";
$call_status="Cancelled";
$call_duration="1200";
$api_key="muds7656134mmpl";

$caller_number = ltrim($caller_number, "0");
$executive_number = ltrim($executive_number, "0");

$remarks = "
Call Start Time:- ".$call_start_time."
Call End Time:- ".$call_end_time."
Caller Number:- ".$caller_number."
Executive Number:- ".$executive_number."
Call Status:- ".$call_status."
Call Duration:- ".$call_duration;


//=============
$sqlUsrs = "SELECT * FROM user WHERE mobile='".$executive_number."' AND company_id = '527' limit 0,1";
$findUser = mysql_query($sqlUsrs)or die(mysql_error());
while($rowUsr = mysql_fetch_assoc($findUser)){
	$userid=$rowUsr['userid'];
    $contact=$rowUsr['mobile'];
    $person_name=$rowUsr['name'];
    $company = $rowUsr['company'];
}

$lead_bal="0";
$usr_sno = "0";
$sqlUsrs = "SELECT sno, lead_bal FROM user WHERE company_id = '527' AND level = 'admin' limit 0,1";
$findUser = mysql_query($sqlUsrs)or die(mysql_error());
while($rowUsr = mysql_fetch_assoc($findUser)){
	$lead_bal=$rowUsr['lead_bal'];
    $usr_sno = $rowUsr['sno'];
}
$rem_bal =$lead_bal-1;

// Update Or Add Lead......
$leadSno = "0";
$sqlLead = "SELECT sno FROM lead_info WHERE contact = '".$caller_number."' limit 0,1";
$sqlLead = mysql_query($sqlLead)or die(mysql_error());
while($rowLead = mysql_fetch_assoc($sqlLead)){
	$leadSno=$rowLead['sno'];
}

if($leadSno > '0'){
    $remarks_log = "Again Call From Customer - <br> ".$remarks."";
    $query1="update lead_info set `last_update`='".date('Y-m-d H:i:s')."' where sno='".$leadSno."' ";
    $query_6="insert into lead_logs_trans (lead_id,user_id,comment,company) values ('".$leadSno."','".$userid."', '".$remarks_log."','".$company."')";
    
} else {
    $query1 = "INSERT INTO `lead_info`(`lead_company`, `person_name`, `lead_adder`, `assign_to`, `contact`, `date`, `source`, `status`, `remark`, `company`, `add_date`, `last_update`, `extra_col2`) 
    VALUES ('".$company."', '".$person_name."','".$person_name."','".$person_name."','".$caller_number."', '".date('Y-m-d')."', 'CallAPI', '".$call_status."', '".$remarks."', '".$company."', '".date('Y-m-d H:i:s')."', '".date('Y-m-d H:i:s')."', 'callAPI')"; 
    $query_6="update user set lead_bal='".$rem_bal."' where sno='".$usr_sno."' and company='527'";
}

if(!empty($userid)){
    $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
    $rstrans1 = mysql_query($query_6, $db) or die (mysql_error($db));
}

// Delete From Here Later----
$query2="insert into tbl_call_api (call_start_time,call_end_time,caller_number,executive_name,executive_number,call_status,call_duration,api_key,add_date) 
	values ('".mysql_real_escape_string($call_start_time)."','".mysql_real_escape_string($call_end_time)."', '".mysql_real_escape_string($caller_number)."', '".mysql_real_escape_string($executive_name)."', '".mysql_real_escape_string($executive_number)."', '".mysql_real_escape_string($call_status)."', '".mysql_real_escape_string($call_duration)."', '".$api_key."','".date('Y-m-d H:i:s')."')";
$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
if($rstrans2){
	echo "Submited";
} else {
	echo "Something went wrong!!";
}





 ?>