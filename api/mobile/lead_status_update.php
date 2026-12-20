<?php  
require_once('../../config.php');
 header("Content-Type: application/json;charset=utf-8"); 
 // Connects to your Database 
 
$lead_id=$_REQUEST['lead_id'];
$company=$_REQUEST['company'];
$user_id=$_REQUEST['emp_id'];
$date = date('Y-m-d');
$check = mysql_query("SELECT * FROM lead_info WHERE sno='".mysql_real_escape_string($lead_id)."' and company='".mysql_real_escape_string($company)."' limit 0,1")or die(mysql_error());
$check2 = mysql_num_rows($check);
if ($check2 == 0) {
 echo json_encode(array('title'=>'No Lead found','msg'=>"invalid",'company_id'=>'','company'=>''));
}
else{
    while($info = mysql_fetch_array( $check )) 	
    {   
         $s_date = date('Y-m-d',strtotime($_REQUEST['s_date']));
                $qrylead_k="select * from lead_info where  sno='".$lead_id."' and company='".$company."'";
$rslead_k = mysql_query($qrylead_k) or die (mysql_error($db));
$rowlead_k = mysql_fetch_assoc($rslead_k);
//print_r($rowlead_k);
if($_REQUEST['status'] != $rowlead_k['status']){
      $cnt_log="Lead status has been updated from ". $rowlead_k['status']."  to ".$_REQUEST['status'];
      $qryupdt1="insert into lead_logs_trans (visits,lead_id,user_id,comment,company) values ('".$_REQUEST['status']."','".$lead_id."','".$user_id."','".$cnt_log."','".$company."')";
      $rsupdt1 = mysql_query($qryupdt1) or die (mysql_error($db));  
}
if($_REQUEST['s_date'] != date('d-m-Y',strtotime($rowlead_k['next_call']))){
      $cnt_log1 ="Next follow up date has been updated from ".$rowlead_k['next_call']." to ".$s_date;
       $qryupdt1_k="insert into lead_logs_trans (lead_id,user_id,comment,company) values ('".$lead_id."','".$user_id."','".$cnt_log1."','".$company."')";
    $rsupdt1_k = mysql_query($qryupdt1_k) or die (mysql_error($db));  
}

  $query1="update lead_info set status='".mysql_real_escape_string($_REQUEST['status'])."', next_call='".mysql_real_escape_string($s_date)."' where sno='".$lead_id."' and company='".$company."'";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
         
        echo json_encode(array('title'=>'Lead Status Update Successfully','msg'=>"valid",'company'=>$company));

    }
  }


 ?>