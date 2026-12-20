<?php 

require_once('../config.php');
// Connects to your Database 


$caller_number=$_REQUEST['SourceNumber'];
$destinationnumber=$_REQUEST['DestinationNumber'];
$executive_number=$_REQUEST['DialWhomNumber'];
$call_duration=$_REQUEST['CallDuration'];
$coins=$_REQUEST['coins'];
$call_status=$_REQUEST['Status'];
$call_start_time=$_REQUEST['StartTime'];
$call_end_time=$_REQUEST['EndTime'];
$callsid=$_REQUEST['CallSid'];
$callrecordingurl=$_REQUEST['CallRecordingUrl'];
$direction=$_REQUEST['Direction'];
$campid=$_REQUEST['campid'];
$talkduration=$_REQUEST['TalkDuration'];

$key=$_REQUEST['key'];

$caller_number = substr($caller_number, -10);
$executive_number = substr($executive_number, -10);

/*
$remarks = "
Source Number :- ".$_REQUEST['SourceNumber']."
Destination Number:- ".$_REQUEST['DestinationNumber']."
Executive Number:- ".$_REQUEST['DialWhomNumber']."
Call Duration:- ".$_REQUEST['CallDuration']."
Coins:- ".$_REQUEST['coins']."
Call Status:- ".$_REQUEST['Status']."
Call Start Time:- ".$_REQUEST['StartTime']."
Call End Time:- ".$_REQUEST['EndTime']."
Callsid:- ".$_REQUEST['CallSid']."
Direction:- ".$_REQUEST['Direction']."
Campid:-".$_REQUEST['campid']."
Talk Duration:-".$_REQUEST['TalkDuration'];
*/

$remarks = "Call Status:- ".$_REQUEST['Status']."/ Call Start Time:- ".$_REQUEST['StartTime']."/ Call End Time:- ".$_REQUEST['EndTime'];


//=============
$sqlUsrs = "SELECT * FROM user WHERE mobile='".$executive_number."' limit 0,1";
$findUser = mysql_query($sqlUsrs)or die(mysql_error());
while($rowUsr = mysql_fetch_assoc($findUser)){
	$userid=$rowUsr['userid'];
    $contact=$rowUsr['mobile'];
    $person_name=$rowUsr['name'];
    $company = $rowUsr['company'];
    $company_id = $rowUsr['company_id'];
}

// Check IVR Settings 
$ivr_id = "";
$ivr_name = "";
$qry_exist = "select ivr_id, ivr_name from tbl_ivr_settings where ivr_id = '".$key."' AND company_id = '".$company_id."'";
$dataExist = mysql_query($qry_exist);
while($info = mysql_fetch_assoc( $dataExist )){
    $ivr_id = $info['ivr_id'];
    $ivr_name = $info['ivr_name'];
}

// Insert into Lead
if($ivr_name == 'Marketing & Sales'){

    $lead_bal="0";
    $usr_sno = "0";
    $sqlUsrs = "SELECT sno, lead_bal FROM user WHERE company_id = '".$company_id."' AND level = 'admin' limit 0,1";
    $findUser = mysql_query($sqlUsrs)or die(mysql_error());
    while($rowUsr = mysql_fetch_assoc($findUser)){
        $lead_bal=$rowUsr['lead_bal'];
        $usr_sno = $rowUsr['sno'];
    }
    $rem_bal =$lead_bal-1;


    // Update Or Add Lead......
    $leadSno = "0";
    $sqlLead = "SELECT sno FROM lead_info WHERE contact = '".$caller_number."' AND company = '".$company."' limit 0,1";
    $sqlLead = mysql_query($sqlLead)or die(mysql_error());
    while($rowLead = mysql_fetch_assoc($sqlLead)){
        $leadSno=$rowLead['sno'];
    }

    if($leadSno > '0'){
        $remarks_log = "Again Call From Customer - <br> ".$remarks."";
        $query1="update lead_info set `last_update`='".date('Y-m-d H:i:s')."' where sno='".$leadSno."' ";
        $query_6="insert into lead_logs_trans (lead_id,user_id,comment,company,recording_url) values ('".$leadSno."','".$userid."','".$remarks_log."','".$company."', '".$callrecordingurl."')";

        // Save Recording
        $query_61="insert into lead_info_call_recording (lead_id,recordings,reco_time,type) values ('".$leadSno."','".$callrecordingurl."','".date('Y-m-d H:i:s')."','IN')";
        
    } else {
        $query1 = "INSERT INTO `lead_info`(`lead_company`, `person_name`, `lead_adder`, `assign_to`, `contact`, `date`, `source`, `caller_status`, `remark`, `company`, `add_date`, `last_update`, `recording_url`, `next_call`, `status`) 
        VALUES ('".$company."', '".$person_name."','Telephony','".$person_name."','".$caller_number."', '".date('Y-m-d')."', 'CallAPICallerDesk', '".$call_status."', '".$remarks."', '".$company."', '".date('Y-m-d H:i:s')."', '".date('Y-m-d H:i:s')."', '".$callrecordingurl."', '".date('Y-m-d')."', 'New Lead')"; 
        $query_6="update user set lead_bal='".$rem_bal."' where sno='".$usr_sno."' and company_id='".$company_id."'";

        // Save Recording
        $query_61="";
    }


    if(!empty($userid)){
        $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
        $rstrans1 = mysql_query($query_6, $db) or die (mysql_error($db));

        if(!empty($query_61)){
            ###$rstrans11 = mysql_query($query_61, $db) or die (mysql_error($db));
        }
    }
}
// Insert into Lead #END

// Delete From Here Later----
$query2="insert into tbl_call_api (call_start_time,call_end_time,caller_number,executive_name,executive_number,call_status,call_duration,api_key,add_date,destinationnumber,coins,callsid,callrecordingurl,direction,campid,talkduration,abi_by) 
	values ('".mysql_real_escape_string($call_start_time)."','".mysql_real_escape_string($call_end_time)."', '".mysql_real_escape_string($caller_number)."', '".mysql_real_escape_string($executive_name)."', '".mysql_real_escape_string($executive_number)."', '".mysql_real_escape_string($call_status)."', '".mysql_real_escape_string($call_duration)."', '".$key."','".date('Y-m-d H:i:s')."', '".mysql_real_escape_string($destinationnumber)."', '".mysql_real_escape_string($coins)."', '".mysql_real_escape_string($callsid)."', '".mysql_real_escape_string($callrecordingurl)."', '".mysql_real_escape_string($direction)."', '".mysql_real_escape_string($campid)."', '".mysql_real_escape_string($talkduration)."', '1')";
$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
if($rstrans2){
	echo "Submited";
} else {
	echo "Something went wrong!!";
}





 ?>