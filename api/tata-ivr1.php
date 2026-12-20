<?php 

require_once('../config.php');
    $myfile = fopen("newfile4.txt", "w") or die("Unable to open file!");
$txt = "John Doe\n";
fwrite($myfile, $txt);
fclose($myfile);


$sql = "SELECT * FROM `tbl_tata_ivr` WHERE `id` = '1606'";
$findUser = mysql_query($sql)or die(mysql_error());
while($rowUsr = mysql_fetch_assoc($findUser)){
	$comments=$rowUsr['comments'];
	$caller_number = $rowUsr['test'];
	$exec_no1 = $rowUsr['exec_no1'];
	$exec_missed1 = $rowUsr['exec_missed1'];
	$executive_number = $rowUsr['exective_no'];
	$callrecordingurl = $rowUsr['recording_url'];
}

$remarks = "test";
$call_status = "Call Missed or Answered";

if(!empty($exec_no1)){
    $mobile_user = $exec_no1;
} else if( !empty($exec_missed1)) {
    $mobile_user = $exec_missed1;
} else {
    $mobile_user = $executive_number;
}


//=============
$exe_remark = "User Not Available";
//$sqlUsrs = "SELECT * FROM user WHERE 1 AND (mobile='".$executive_number."' OR mobile = '".$exec_no1."' OR mobile = '".$exec_missed1."') AND company_id = '527' limit 0,1";
$sqlUsrs = "SELECT * FROM user WHERE 1 AND mobile='".$mobile_user."' AND company_id = '527' limit 0,1";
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
$sqlLead = "SELECT sno FROM lead_info WHERE contact = '".$caller_number."' AND company = '".$company."' limit 0,1";
$sqlLead = mysql_query($sqlLead)or die(mysql_error());
while($rowLead = mysql_fetch_assoc($sqlLead)){
	$leadSno = $rowLead['sno'];
}

if($leadSno > 0){
    $remarks_log = "Again Call From Customer - <br> ".$remarks."";
    $query1="update lead_info set `last_update`='".date('Y-m-d H:i:s')."' where sno='".$leadSno."' ";
    //$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

    $query_6="insert into lead_logs_trans (lead_id,user_id,comment,company, recording_url) values ('".$leadSno."','".$userid."', '".$remarks_log."','".$company."', '".$callrecordingurl."')";
    //$rstrans1 = mysql_query($query_6, $db) or die (mysql_error($db));
    
} else {
    echo $query1 = "INSERT INTO `lead_info`(`lead_company`, `person_name`, `lead_adder`, `assign_to`, `contact`, `date`, `source`, `caller_status`, `remark`, `company`, `add_date`, `last_update`, `source`, `status`, `recording_url`) 
    VALUES ('".$company."', '".$person_name."','Telephony','".$person_name."','".$caller_number."', '".date('Y-m-d')."', 'CallAPI', '".$call_status."', '".$remarks."', '".$company."', '".date('Y-m-d H:i:s')."', '".date('Y-m-d H:i:s')."', 'callAPI', 'New Lead', '".$callrecordingurl."')"; 
    $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
    
}












 ?>