<?php
require_once('../../config.php');
 header("Content-Type: application/json;charset=utf-8"); 
 header('Access-Control-Allow-Origin: *');
	header("Access-Control-Allow-Headers: X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method");
	header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
	$method = $_SERVER['REQUEST_METHOD'];
	if($method == "OPTIONS" || $method == "GET") {
		
		###echo json_encode(array('title'=>'Invalid Authentication method','msg'=>"invalid"));
		###exit();
	} else {
		$data = file_get_contents('php://input');
		###echo $data;
	}
	###exit();
		
$company=$_REQUEST['company'];
$emp_id=$_REQUEST['emp_id'];
 $qryuser_34_q="select * from user where userid='".$emp_id."' and company='".$company."'";
$qryuser_34 = mysql_query($qryuser_34_q) or die (mysql_error($db));
$check4 = mysql_num_rows($qryuser_34);
if($check4 == 1){
    $qryuser_33_q="select * from user where level='admin' and userid='".$emp_id."' and company='".$company."'";
$qryuser_33 = mysql_query($qryuser_33_q) or die (mysql_error($db));
$check3 = mysql_num_rows($qryuser_33);
if ($check3 == 1) {
     $emp_d ='';
}else{
    $qryuser="select name from user where userid='".$emp_id."' and company='".$company."'";
      $rsuser1 = mysql_query($qryuser) or die (mysql_error($db));
      $rsuser = mysql_fetch_assoc($rsuser1);
	  $userid = "'".$rsuser['name']."'";
	  $qryuser="select name from user where manager='".$rsuser['name']."' and company='".$company."'";
      $rsuser = mysql_query($qryuser) or die (mysql_error($db));
      while($rowuser = mysql_fetch_array($rsuser))
	  {
	  $i=1;
	  $userid .= ','."'".$rowuser['name']."'";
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
	  $qryuser1="select name from user where manager IN (".$manager2.") and company='".$company."'";
	  $rsuser1 = mysql_query($qryuser1) or die (mysql_error($db));
      while($rowuser1 = mysql_fetch_array($rsuser1))
	  {
	  $userid .= ','."'".$rowuser1['name']."'";
	  }
        }

    
     $emp_d ="assign_to IN (".$userid.") and";
}

  $a_sql ="SELECT * FROM lead_info WHERE  $emp_d company='".mysql_real_escape_string($company)."' order by last_update DESC ";
   // $a_sql ="SELECT * FROM lead_info WHERE status='New Lead' AND $emp_d company='".mysql_real_escape_string($company)."' order by last_update DESC ";
$check = mysql_query($a_sql)or die(mysql_error());
$check2 = mysql_num_rows($check);
if ($check2 == 0) {
    echo json_encode(array('title'=>'Invalid Authentication','msg'=>"invalid",'company_id'=>'','company'=>''));
}
else{	
    while($info = mysql_fetch_array( $check )) 	
    {
        $lead_company = $info['lead_company'];
        $person_name = 	$info['person_name'];
        $company = 	$info['company'];
        $contact = 	$info['contact'];
        $lead_id = 	$info['sno'];
        $rep_date =date('d-m-Y',strtotime($info['date']));
        $next_call =date('d-m-Y',strtotime($info['next_call']));
        $status =$info['status'];
        $data_d[] =array('lead_id'=>$lead_id,'name'=>$person_name,'contact'=>$contact,'lead_company'=>$lead_company,'status'=>$status,'rep_date'=>$rep_date,'next_call'=>$next_call,'company'=>$company);
    } 
    echo json_encode($data_d);
}

}else{
    echo json_encode(array('title'=>'Invalid Authentication','msg'=>"invalid",'company_id'=>'','company'=>''));
}
 