<?php  
require_once('../../config.php');
 header("Content-Type: application/json;charset=utf-8"); 
 // Connects to your Database 
 
$task_id=$_REQUEST['task_id'];
$company_id=$_REQUEST['company_id'];
$date = date('Y-m-d');
$check = mysql_query("SELECT * FROM task_details WHERE sno='".mysql_real_escape_string($task_id)."' and company_id='".mysql_real_escape_string($company_id)."' limit 0,1")or die(mysql_error());
$check2 = mysql_num_rows($check);
if ($check2 == 0) {
 echo json_encode(array('title'=>'No task found','msg'=>"invalid",'company_id'=>'','company'=>''));
}
else{
    while($info = mysql_fetch_array( $check )) 	
    {   
        $p_date = date('Y-m-d',strtotime($_REQUEST['assign_date']));
        
        
$query1="update task_details set emp_id='".mysql_real_escape_string($_REQUEST['emp_id'])."',"
        . " customer_id='".mysql_real_escape_string($_REQUEST['customer_id'])."',"
        . " task_cnt='".mysql_real_escape_string($_REQUEST['task_cnt'])."',"
        . " sales_input='".mysql_real_escape_string($_REQUEST['sales_input'])."',"
        . " review='".mysql_real_escape_string($_REQUEST['review'])."',"
        . " assign_date='".mysql_real_escape_string($p_date)."'  where sno='".$task_id."' and company_id='".$company_id."'";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

 
      
      
        echo json_encode(array('title'=>'Task Update Successfully','msg'=>"valid",'company_id'=>$info['company_id'],'company'=>$company_id));

    }
  }


 ?>