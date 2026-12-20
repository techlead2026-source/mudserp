<?php
require_once('../../config.php');
 header("Content-Type: application/json;charset=utf-8"); 
$company=$_REQUEST['company'];
$emp_id=$_REQUEST['emp_id'];
 $qryuser_34_q="select * from user where userid='".$emp_id."' and company='".$company."'";
$qryuser_34 = mysql_query($qryuser_34_q) or die (mysql_error($db));
$check4 = mysql_num_rows($qryuser_34);
if($check4 == 1){
    
 $a_sql ="SELECT * FROM lead_info WHERE  company='".mysql_real_escape_string($company)."' order by last_update DESC ";
$check = mysql_query($a_sql)or die(mysql_error());
$check2 = mysql_num_rows($check);
if ($check2 == 0) {
    echo json_encode(array('title'=>'Invalid Authentication','msg'=>"invalid",'company_id'=>'','company'=>''));
}
else{	
     
    echo json_encode($data_d);
}
}
else{
    echo json_encode(array('title'=>'Invalid Authentication','msg'=>"invalid",'company_id'=>'','company'=>''));
}
 