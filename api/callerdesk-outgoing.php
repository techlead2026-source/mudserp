<?php 

require_once('../config.php');
// Connects to your Database 
$date = date('Y-m-d');

    $myfile = fopen("newfile5.txt", "w") or die("Unable to open file!");
$txt = "John Doe\n";
fwrite($myfile, $txt);
fclose($myfile);


$qry_exist = "select * from tbl_ivr_acc_setting where acc_activate = 1";
$dataExist = mysql_query($qry_exist);
while($info = mysql_fetch_assoc( $dataExist )){
    $company_id = $info['company_id'];
    $authcode = $info['authcode'];

    $jsonData = json_decode(file_get_contents('https://app.callerdesk.io/api/call_list?authcode='.$authcode.'&call_reciever=&current_page=1&per_page=100&start_date='.$date.'&end_date='.$date));
    echo "<pre>";
    print_r($jsonData);
    echo "</pre>";
    for($i=0; $i < $jsonData->total; $i++){
        if(!empty($jsonData)){
            if($jsonData->result[$i]->status == 'Click-to-call'){

                $leadSno = "0";
                $sqlLead = "SELECT id FROM tbl_call_api_outgoing WHERE api_id = '".$jsonData->result[$i]->id."' AND company_id = '".$company_id."' limit 0,1";
                $sqlLead = mysql_query($sqlLead)or die(mysql_error());
                while($rowLead = mysql_fetch_assoc($sqlLead)){
                    $leadSno=$rowLead['id'];
                }

                if( $leadSno <= 0 ){
                    $query_6="insert into tbl_call_api_outgoing (api_id,froms,tos,call_date,startdatetime,enddatetime,status,files,company_id, call_group) values (
                        '".$jsonData->result[$i]->id."','".$jsonData->result[$i]->from."','".$jsonData->result[$i]->to."','".$jsonData->result[$i]->call_date."', '".$jsonData->result[$i]->startdatetime."', '".$jsonData->result[$i]->enddatetime."', '".$jsonData->result[$i]->status."', '".$jsonData->result[$i]->file."', '".$company_id."','".$jsonData->result[$i]->call_group."')";
                    $rstrans1 = mysql_query($query_6, $db) or die (mysql_error($db));
                }
            }
        }
    }
}



// Save To Our Application

$sqlLead = "SELECT * FROM tbl_call_api_outgoing WHERE lead_status = '0' limit 0,30";
$sqlLead = mysql_query($sqlLead)or die(mysql_error());
while($rowLead = mysql_fetch_assoc($sqlLead)){
    $out_api_id=$rowLead['id'];
    $api_id=$rowLead['api_id'];
    $froms=substr($rowLead['froms'],-10);
    $tos=substr($rowLead['tos'],-10);
    $call_date=$rowLead['call_date'];
    $startdatetime=$rowLead['startdatetime'];
    $enddatetime=$rowLead['enddatetime'];
    $files=$rowLead['files'];
    $company_id=$rowLead['company_id'];
    $remarks = "Call Start Time:- ".$startdatetime."/ Call End Time:- ".$enddatetime;

    //=============
    $sqlUsrs = "SELECT userid, name, company FROM user WHERE mobile='".$tos."' AND company_id = '".$company_id."' limit 0,1";
    $findUser = mysql_query($sqlUsrs)or die(mysql_error());
    while($rowUsr = mysql_fetch_assoc($findUser)){
        $userid=$rowUsr['userid'];
        $person_name=$rowUsr['name'];
        $company = $rowUsr['company'];
    }

    // Lead Insert ===
    
    // Update Or Add Lead......
    $leadSno = "0";
    $sqlLead1 = "SELECT sno FROM lead_info WHERE contact = '".$froms."' AND company = '".$company."' limit 0,1";
    $sqlLead1 = mysql_query($sqlLead1)or die(mysql_error());
    while($rowLead1 = mysql_fetch_assoc($sqlLead1)){
        $leadSno=$rowLead1['sno'];
    }

    if($leadSno > '0'){
        $remarks_log = "Outgoing Call To Customer - <br> ".$remarks."";
        $query1="update lead_info set `last_update`='".date('Y-m-d H:i:s')."' where sno='".$leadSno."' ";
        $query_6="insert into lead_logs_trans (lead_id,user_id,comment,company,recording_url) values ('".$leadSno."','".$userid."','".$remarks_log."','".$company."', '".$files."')";
        if(!empty($files)){
            $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
            $rstrans1 = mysql_query($query_6, $db) or die (mysql_error($db));
        } 
    }

    // Change Status in API Outgoing Table
    $query2="update tbl_call_api_outgoing set `lead_status`='1', lead_id = '".$leadSno."' where id='".$out_api_id."' ";
    $rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));

    // Lead Insert #END -====
}



// Remove Data From API Outgoing Table -- tbl_call_api_outgoing


 ?>
