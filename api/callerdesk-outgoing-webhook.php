<?php 

require_once('../config.php');
// Connects to your Database
    $myfile = fopen("newfile3.txt", "w") or die("Unable to open file!");
$txt = "John Doe\n";
fwrite($myfile, $txt);
fclose($myfile);


$SourceNumber=$_REQUEST['SourceNumber'];
$DestinationNumber=$_REQUEST['DestinationNumber'];
$DialWhomNumber=$_REQUEST['DialWhomNumber'];
$CallDuration=$_REQUEST['CallDuration'];
$coins=$_REQUEST['coins'];
$Status=$_REQUEST['Status'];
$StartTime=$_REQUEST['StartTime'];
$EndTime=$_REQUEST['EndTime'];
$CallSid=$_REQUEST['CallSid'];
$CallRecordingUrl=$_REQUEST['CallRecordingUrl'];
$Direction=$_REQUEST['Direction'];
$campid=$_REQUEST['campid'];
$TalkDuration=$_REQUEST['TalkDuration'];
$group_name = $_REQUEST['Callgroup'];
$key=$_REQUEST['key'];
$authcode=$_REQUEST['authcode'];

$caller_number = substr($SourceNumber, -10);
$executive_number = substr($DialWhomNumber, -10);

$company="";
$userid ="";

$myfile = fopen("newfile.txt", "w") or die("Unable to open file!");
$txt = "John Doe\n";
fwrite($myfile, $txt);
fclose($myfile);


$qry_exist1 = "select * from tbl_ivr_acc_setting where deskphone = '".$_REQUEST['DestinationNumber']."'";
    $dataExist1 = mysql_query($qry_exist1);
    while($info1 = mysql_fetch_assoc( $dataExist1 )){
        // $acc_activate = $info['acc_activate'];
        // $deskphone = $info['deskphone'];
        $companwww = $info1['company'];
        $companwwweeee = $info1['company_id'];
    }

// For Incoming API.....
$remarks = "Call Status:- ".$_REQUEST['Status']."/ Call Start Time:- ".$_REQUEST['StartTime']."/ Call End Time:- ".$_REQUEST['EndTime'];
if($Direction == 'IVR'){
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
    // if($ivr_name == 'Marketing & Sales'){
    if(1==1){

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
        $sqlLead = "SELECT sno FROM lead_info WHERE contact = '".$caller_number."' AND company = '".$companwww."' limit 0,1";
        $sqlLead = mysql_query($sqlLead)or die(mysql_error());
        while($rowLead = mysql_fetch_assoc($sqlLead)){
            $leadSno=$rowLead['sno'];
        }

        if($leadSno > '0'){
            $remarks_log = "Again Call From Customer - <br> ".$remarks."";
            $query1="update lead_info set `last_update`='".date('Y-m-d H:i:s')."' where sno='".$leadSno."' ";
            $query_6="insert into lead_logs_trans (lead_id,user_id,comment,company,recording_url) values ('".$leadSno."','".$userid."','".$remarks_log."','".$companwww."', '".$CallRecordingUrl."')";

            // Save Recording
            $query_61="insert into lead_info_call_recording (lead_id,recordings,reco_time,type) values ('".$leadSno."','".$CallRecordingUrl."','".date('Y-m-d H:i:s')."','IN')";
            
        } else {
            $query1 = "INSERT INTO `lead_info`(`product_ss`,`product_s`,`product`,`lead_company`, `person_name`, `lead_adder`, `assign_to`, `contact`, `date`, `source`, `caller_status`, `remark`, `company`, `add_date`, `last_update`, `recording_url`, `next_call`, `status`) 
            VALUES ('Service','Legal','Recovery Of Shares','".$companwww."', '".$person_name."','Telephony','".$person_name."','".$caller_number."', '".date('Y-m-d')."', 'CallAPICallerDesk', '".$call_status."', '".$remarks."', '".$companwww."', '".date('Y-m-d H:i:s')."', '".date('Y-m-d H:i:s')."', '".$CallRecordingUrl."', '".date('Y-m-d')."', 'New Lead')"; 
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

    // Insert Into Service Desk ....
    if($ivr_name == 'Service Desk'){

    }
    // Insert Into Service Desk....

}

// Insert Into 

// For Incoming Call API #END....

// For Outgoing Call API...

if($Direction == 'WEBOBD'){
    $sqlUsrs = "SELECT * FROM user WHERE mobile='".$executive_number."' limit 0,1";
    $findUser = mysql_query($sqlUsrs)or die(mysql_error());
    while($rowUsr = mysql_fetch_assoc($findUser)){
        $userid=$rowUsr['userid'];
        $contact=$rowUsr['mobile'];
        $person_name=$rowUsr['name'];
        $company = $rowUsr['company'];
        $company_id = $rowUsr['company_id'];
    }

    // Update Or Add Lead......
    $leadSno = "0";
    $sqlLead = "SELECT sno FROM lead_info WHERE contact = '".$caller_number."' AND company = '".$companwww."' limit 0,1";
    $sqlLead = mysql_query($sqlLead)or die(mysql_error());
    while($rowLead = mysql_fetch_assoc($sqlLead)){
        $leadSno=$rowLead['sno'];
    }

    if($leadSno > '0'){
        $remarks_log = "Outgoing Call To Customer - <br> ".$remarks."";
        $query1="update lead_info set `last_update`='".date('Y-m-d H:i:s')."' where sno='".$leadSno."' ";
        $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
        $query_6="insert into lead_logs_trans (lead_id,user_id,comment,company,recording_url) values ('".$leadSno."','".$userid."','".$remarks_log."','".$companwww."', '".$CallRecordingUrl."')"; 
        $rstrans1 = mysql_query($query_6, $db) or die (mysql_error($db)); 
    }
    // Insert into Lead #END

}

// For Outgoing Call API #END ...
 $qry_exist = "select * from tbl_ivr_acc_setting where authcode = '".$authcode."'";
    $dataExist = mysql_query($qry_exist);
    while($info = mysql_fetch_assoc( $dataExist )){
        // $acc_activate = $info['acc_activate'];
        // $deskphone = $info['deskphone'];
        $company_i = $info['company_id'];
    }

    $qry_exist = "select * from user where company_id = '".$company_i."'";
    $dataExist = mysql_query($qry_exist);
    while($info = mysql_fetch_assoc( $dataExist )){
        // $acc_activate = $info['acc_activate'];
        // $deskphone = $info['deskphone'];
        $compan = $info['company'];
    }

$query_6="insert into tbl_call_api_outgoing (company_id,source_no,destination_no,dial_whom,call_duration,coins,status,start_time,end_time,call_sid, recording_url, direction, camp_id, talk_duration, call_group, api_key,lead_id,company,agent_name) values ('".$companwwweeee."',
    '".$SourceNumber."','".$DestinationNumber."','".$DialWhomNumber."','".$CallDuration."', '".$coins."', '".$Status."', '".$StartTime."', '".$EndTime."','".$CallSid."', '".$CallRecordingUrl."', '".$Direction."', '".$campid."', '".$TalkDuration."', '".$group_name."', '".$key."', '".$leadSno."','".$companwww."', '".$userid."')";
$rstrans1 = mysql_query($query_6, $db) or die (mysql_error($db));


 ?>
