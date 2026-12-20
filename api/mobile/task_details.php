<?php
require_once('../../config.php');
// header("Content-Type: application/json;charset=utf-8"); 
$company_id=$_REQUEST['company_id'];
$task_id=$_REQUEST['task_id'];

$qrylead="select * from task_details where sno='".$task_id."' and company_id='".$company_id."'";
$rslead = mysql_query($qrylead) or die (mysql_error($db));
$check3 = mysql_num_rows($rslead);
if($check3<=0){
    echo json_encode(array('title'=>'No Record Found','msg'=>"invalid",'company_id'=>'','company'=>''));
}else{
   $rowlead = mysql_fetch_assoc($rslead); 
   echo json_encode($rowlead);
}
//print_r($rowlead);

