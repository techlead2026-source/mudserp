<?php
require_once('../../config.php');
 header("Content-Type: application/json;charset=utf-8"); 
 // Connects to your Database 
 $emp_id= $_REQUEST['emp_id'];
 $lead_id= $_REQUEST['lead_id'];
 $company= $_REQUEST['company'];

$qrytra="select * from lead_info where sno='".$lead_id."' and company='".$company."'";
$rstr = mysql_query($qrytra) or die (mysql_error($db));
      
$check2 = mysql_num_rows($rstr);
if ($check2 == 0) {
 echo json_encode(array('title'=>'Lead Not Found','msg'=>"invalid",'company_id'=>'','company'=>''));
}
else{
    $row_log = mysql_fetch_assoc($rstr);
	 
    $qry_user="select name from user where userid='".$emp_id."'";
    $rs_user=mysql_query($qry_user);
    $row_user=mysql_fetch_assoc($rs_user);
    $user_name=$row_user['name'];
    $n_log = mysql_real_escape_string($row_log['logs']."<b>Lead ID: ".$lead_id.", User Name: ".$user_name.", Time: ".date('h:i:sa d-m-Y')."</b><br>".$_REQUEST['logs_input']."<br>");
    $qryupdt="update lead_info set logs='".mysql_real_escape_string($n_log)."' where sno='".$lead_id."' and company='".$company."'";
    $rsupdt = mysql_query($qryupdt) or die (mysql_error($db));

    $qryupdt1="insert into lead_logs_trans (lead_id,user_id,comment,company) values ('".$lead_id."','".$emp_id."','".mysql_real_escape_string($_REQUEST['logs_input'])."','".$company."')";
    $rsupdt1 = mysql_query($qryupdt1) or die (mysql_error($db)); 
    
        echo json_encode(array('title'=>'Lead Log Add Successfully','msg'=>"valid",'company_id'=>$row_user['company_id'],'company'=>$company));

}
     