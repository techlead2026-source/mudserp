<?php
require_once('../../config.php');
 header("Content-Type: application/json;charset=utf-8"); 
$company=$_REQUEST['company'];
$company_id=$_REQUEST['company_id'];
$emp_id=$_REQUEST['emp_id'];
if(($company!='') && ($company_id!='') &&($emp_id!='')) {
   $qryuser_33_q="select * from user where level='admin' and userid='".$emp_id."' and company='".$company."'";
$qryuser_33 = mysql_query($qryuser_33_q) or die (mysql_error($db));
$check3 = mysql_num_rows($qryuser_33);
if ($check3 == 1) {
     $emp_d ='';
}else{
    $qryuser="select name,userid from user where userid='".$emp_id."' and company='".$company."'";
      $rsuser1 = mysql_query($qryuser) or die (mysql_error($db));
      $rsuser = mysql_fetch_assoc($rsuser1);
	  $userid = "'".$rsuser['userid']."'";
	  $qryuser="select name,userid from user where manager='".$rsuser['name']."' and company='".$company."'";
      $rsuser = mysql_query($qryuser) or die (mysql_error($db));
      while($rowuser = mysql_fetch_array($rsuser))
	  {
	  $i=1;
	  $userid .= ','."'".$rowuser['userid']."'";
	  if($i=1)
	  {
	  $manager2 = "'".$rowuser['name']."'";
	  }
	  else{
	  $manager2 .= ','."'".$rowuser['name']."'";
	  }
	  $i++;
	  }
        $rowuser_no = mysql_num_rows($rsuser);
	if(isset($manager2))
	  {
	 $qryuser1="select name,userid from user where manager IN (".$manager2.") and company='".$company."'";
	  $rsuser1 = mysql_query($qryuser1) or die (mysql_error($db));
      while($rowuser1 = mysql_fetch_array($rsuser1))
	  {
	  $userid .= ','."'".$rowuser1['userid']."'";
	  }
        }
        if(empty($userid)){
             $emp_d ="a.emp_id IN (".$userid.") and";
        }else{
             $emp_d ="";
        }
    
    
}
 

$qrylead="select a.sno as task_id, a.emp_id,a.assign_date,a.task_cnt as task_content, a.sales_input, a.review, b.name, b.userid as customer_name,b.contact,b.email from task_details a join customer b on b.sno = a.customer_id $emp_d and a.company_id='".$company_id."' order by a.assign_date desc";
$rslead = mysql_query($qrylead) or die (mysql_error($db));
$check3 = mysql_num_rows($rslead);
if($check3<=0){
    echo json_encode(array('title'=>'No Task Found','msg'=>"invalid",'company_id'=>'','company'=>''));
}else{
    while($info = mysql_fetch_assoc( $rslead )) 	
    {
         
        $rowlead[] = $info;
    } 
   echo json_encode($rowlead);
}

 
}
 else{
    echo json_encode(array('title'=>'No Task Found','msg'=>"invalid",'company_id'=>'','company'=>'')); 
 }