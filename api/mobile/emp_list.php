<?php
require_once('../../config.php');
 header("Content-Type: application/json;charset=utf-8"); 
$company=$_REQUEST['company'];
$emp_id=$_REQUEST['emp_id'];
 $qryuser_34_q="select * from user where userid='".$emp_id."' and company='".$company."'";
$qryuser_34 = mysql_query($qryuser_34_q) or die (mysql_error($db));
$check4 = mysql_num_rows($qryuser_34);
if($check4 == 1)
    {
    $qryuser_33_q="select * from user where level='admin' and userid='".$emp_id."' and company='".$company."'";
$qryuser_33 = mysql_query($qryuser_33_q) or die (mysql_error($db));
$check3 = mysql_num_rows($qryuser_33);
if ($check3 == 1) 
    {
    
//    $qryuser="select userid as emp_id,name as emp_name from user where company='".$company."'";
    $qryuser="select userid as emp_id,name as emp_name from user where level='user'  and lead='Yes' and company='".$company."'";
    $rsuser1 = mysql_query($qryuser) or die (mysql_error($db));
     while($info = mysql_fetch_assoc( $rsuser1 )) 	
        {
            $rowlead_3[] = $info;
        } 
}
else{
    $qryuser="select userid,name from user where userid='".$emp_id."' and company='".$company."'";
      $rsuser1 = mysql_query($qryuser) or die (mysql_error($db));
      $rsuser = mysql_fetch_assoc($rsuser1);
//      $rowlead[] = $rsuser;
	  $userid = "'".$rsuser['name']."'";
	  $qryuser="select userid,name  from user where manager='".$rsuser['name']."' and company='".$company."'";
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
//          $rowlead[] = $rowuser;
	  $i++;
          
	  }
        $rowuser_no = mysql_num_rows($rsuser);
	if(isset($manager2))
	  {
	  $qryuser1="select userid,name  from user where manager IN (".$manager2.") and company='".$company."'";
	  $rsuser1 = mysql_query($qryuser1) or die (mysql_error($db));
      while($rowuser1 = mysql_fetch_array($rsuser1))
	  {
	  $userid .= ','."'".$rowuser1['name']."'";
//           $rowlead[] = $rowuser1;
	  }
	 
        }
         $qryuser1_3="select userid as emp_id,name as emp_name from user where manager IN (".$userid.") and company='".$company."'";
	  $rsuser1_3 = mysql_query($qryuser1_3) or die (mysql_error($db));
      while($rowuser13 = mysql_fetch_array($rsuser1_3))
	  {
           $rowlead_3[]=array('emp_id'=>$rowuser13['emp_id'],'emp_name'=>$rowuser13['emp_name']);
	  }

    
//     $emp_d ="assign_to IN (".$userid.") and";
}
//print_r($rowlead);
//echo "<br><br>?????<br>";
//print_r($rowlead_3);
 
 echo json_encode($rowlead_3);
}
else{
    echo json_encode(array('title'=>'Invalid Authentication','msg'=>"invalid",'company_id'=>'','company'=>''));
}
 

