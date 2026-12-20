<?php
require_once('../../config.php');
 header("Content-Type: application/json;charset=utf-8"); 
$company=$_REQUEST['company'];
$lead_id=$_REQUEST['lead_id'];

//$qrylead="select * from lead_logs_trans where lead_id='".$lead_id."' and company='".$company."'";
$qrylead="select a.sno, a.lead_id,a.user_id as emp_id,b.person_name, a.date, a.comment, a.company from lead_logs_trans a join lead_info b on b.sno = a.lead_id and a.lead_id='".$lead_id."' and a.company='".$company."' order by a.sno desc";
$rslead = mysql_query($qrylead) or die (mysql_error($db));
$check3 = mysql_num_rows($rslead);
if($check3<=0){
    echo json_encode(array('title'=>'No Logs Found','msg'=>"invalid",'company_id'=>'','company'=>''));
}else{
    while($info = mysql_fetch_assoc( $rslead )) 	
    {
         
        $rowlead[] = $info;
    } 
//   $rowlead = mysql_fetch_array($rslead); 
//   print_r($rowlead);
   echo json_encode($rowlead);
}

