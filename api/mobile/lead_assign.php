<?php  
require_once('../../config.php');
 header("Content-Type: application/json;charset=utf-8"); 
 // Connects to your Database 
 
$lead_id=$_REQUEST['lead_id'];
$company=$_REQUEST['company']; 
$assign_to=$_REQUEST['assign_to']; 
$check = mysql_query("SELECT * FROM lead_info WHERE sno='".mysql_real_escape_string($lead_id)."' and company='".mysql_real_escape_string($company)."' limit 0,1")or die(mysql_error());
$check2 = mysql_num_rows($check);
if ($check2 == 0) {
 echo json_encode(array('title'=>'No Lead found','msg'=>"invalid",'company_id'=>'','company'=>''));
}
else{
    while($info = mysql_fetch_array( $check )) 	
    {   
       $query3 = "update lead_info set assign_to='".mysql_real_escape_string($assign_to)."'"
               . " where sno ='".$lead_id."' and company='".$company."'";
	$rstrans3 = mysql_query($query3, $db) or die (mysql_error($db));
         
      
        echo json_encode(array('title'=>'lead Assign Successfully','msg'=>"valid",'company'=>$company));

    }
  }


 ?>