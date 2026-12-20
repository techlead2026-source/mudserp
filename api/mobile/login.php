<?php
require_once('../../config.php');  
 header("Content-Type: application/json;charset=utf-8"); 
$userid=$_REQUEST['userid'];
$password=$_REQUEST['password'];
$check = mysql_query("SELECT * FROM user WHERE user_status='Active' and userid='".mysql_real_escape_string($userid)."' and password='".mysql_real_escape_string($password)."' limit 0,1")or die(mysql_error());
$check2 = mysql_num_rows($check);
if ($check2 == 0) {
    echo json_encode(array('title'=>'Invalid Authentication','msg'=>"invalid",'apikey'=>'', 'userid'=>'','emp_id'=>'','name'=>'','company_id'=>'','company'=>''));
}
else{	
    while($info = mysql_fetch_array( $check )) 	
    {
          $company_id = 	$info['company_id'];
        $company = 	$info['company'];
        $emp_id = 	$info['userid'];
        $name = 	$info['name'];
        $check_2 = mysql_query("SELECT * FROM user WHERE user_status='Active' and level='admin' and company_id='".$company_id."' limit 0,1")or die(mysql_error());
        while($info_2 = mysql_fetch_array( $check_2 )) 	
        {
            $apikey = $info_2['apikey'];
            $userid = $info_2['userid'];
        }
      
        if($info['acc_exp']>=date('Y-m-d')){
               echo json_encode(array('title'=>'Login Successfully','msg'=>"valid",'apikey'=>$apikey, 'userid'=>$userid,'emp_id'=>$emp_id,'name'=>$name,'company_id'=>$company_id,'company'=>$company));
        }else{
              echo json_encode(array('title'=>'Account Expired','msg'=>"invalid",'apikey'=>'', 'userid'=>'','emp_id'=>'','name'=>'','company_id'=>'','company'=>''));
           
        }
    } 
}
