<?php  
require_once('../../config.php');
 header("Content-Type: application/json;charset=utf-8"); 
 // Connects to your Database 
 
$userid=$_REQUEST['userid'];
$emp_id=$_REQUEST['emp_id'];
$assign_emp_id=$_REQUEST['assign_emp_id'];
$apikey=$_REQUEST['apikey'];
$date = date('Y-m-d');

$check = mysql_query("SELECT * FROM user WHERE userid='".mysql_real_escape_string($userid)."' and apikey='".mysql_real_escape_string($apikey)."' limit 0,1")or die(mysql_error());
$check2 = mysql_num_rows($check);
if ($check2 == 0) {
 echo json_encode(array('title'=>'Invalid Authentication','msg'=>"invalid",'company_id'=>'','company'=>''));
}
else{
    while($info = mysql_fetch_array( $check )) 	
    {  
//        $qryuser="select * from user where userid='".$emp_id."' and company='".$info['company']."'";
//      $rsuser = mysql_query($qryuser) or die (mysql_error($db));
//      $rowuser = mysql_fetch_assoc($rsuser); 
        $p_date = date('Y-m-d',strtotime($_REQUEST['assign_date']));
  $query1="insert into task_details (task_adder,emp_id,customer_id,assign_date,task_cnt,sales_input,review,company_id) 
	values ('".mysql_real_escape_string($emp_id)."','".mysql_real_escape_string($assign_emp_id)."','".mysql_real_escape_string($_REQUEST['customer_id'])."','".$p_date."',
		'".mysql_real_escape_string($_REQUEST['task_cnt'])."' ,'".mysql_real_escape_string($_REQUEST['sales_input'])."','".mysql_real_escape_string($_REQUEST['review'])."','".$info['company_id']."')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
      
      
        echo json_encode(array('title'=>'Task Add Successfully','msg'=>"valid",'company_id'=>$info['company_id'],'company'=>$info['company']));

    }
  }


 ?>