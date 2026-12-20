<?php
require_once('../../config.php');
 header("Content-Type: application/json;charset=utf-8"); 
$company=$_REQUEST['company'];

echo json_encode($company);
die;
$qrylead="select sno as customer_id,name from customer where company='".$company."'";
$rslead = mysql_query($qrylead) or die (mysql_error($db));
$check3 = mysql_num_rows($rslead);
if($check3<=0){
    echo json_encode(array('title'=>'No Customer Found','msg'=>"invalid",'company_id'=>'','company'=>''));
}else{
    while($info = mysql_fetch_assoc( $rslead )) 	
    {
         
        $rowlead[] = $info;
    } 
   echo json_encode($rowlead);
}

