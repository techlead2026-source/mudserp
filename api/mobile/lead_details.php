<?php
require_once('../../config.php');
// header("Content-Type: application/json;charset=utf-8"); 
$company=$_REQUEST['company'];
$lead_id=$_REQUEST['lead_id'];

$qrylead="select * from lead_info where sno='".$lead_id."' and company='".$company."'";
$rslead = mysql_query($qrylead) or die (mysql_error($db));
$check3 = mysql_num_rows($rslead);
if($check3<=0){
    echo json_encode(array('title'=>'No Record Found','msg'=>"invalid",'company_id'=>'','company'=>''));
}else{
   $rowlead = mysql_fetch_assoc($rslead); 
   echo json_encode($rowlead);
}
//print_r($rowlead);

