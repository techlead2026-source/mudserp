<?php 

include_once('chklogin.php');

$approved_by = $_SESSION['user_id'];

if($_GET['action']=='approved')
{
	visited($_SERVER['REMOTE_ADDR'], 'Visited:Human Resource / Leave Management Edit Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
$query1 ="UPDATE `request_leave` SET status='approved' , approved_by = '$approved_by' WHERE id='".$_GET['id']."'"; 
$conn->query($query1);
    // condition for leave type mange
    $qry_leave="select * from `request_leave`  WHERE id='".$_GET['id']."'";
    $rs_leave = $conn->query($qry_leave);
    $row_leave = $rs_leave->fetch_array();
    $leave_type=$row_leave['type'];
	//echo 'leave type '.$leave_type;
	if($leave_type=='PL')
	{
		$col_name='r_pl';
	}
     elseif($leave_type=='CL')
	 {
		$col_name='r_cl'; 
	}
	elseif($leave_type=='SL')
	   {
		$col_name='r_sl'; 
	  }
	  elseif($leave_type=='LWP')
	   {
		$col_name='r_lwp'; 
	  }
	  elseif($leave_type=='PAL')
	   {
		$col_name='r_pal'; 
	  }
	  elseif($leave_type=='MAL')
	   {
		$col_name='r_mal'; 
	  }
	  elseif($leave_type=='HD-CL')
	 {
		$col_name='r_cl'; 
	 }
	  
	 if($leave_type=='HD-CL'){
		 $no_of_days = 0.5;
	 } else {
		$startdate=strtotime($row_leave['s_date']);
		$enddate=strtotime($row_leave['e_date']);
		$no_of_days=($enddate-$startdate)/(60*60*24)+1;
	 }

	  
	  
	  /* $startdate=strtotime($row_leave['s_date']);
	   $enddate=strtotime($row_leave['e_date']);
	   $no_of_days=($enddate-$startdate)/(60*60*24)+1;
	   */
								 
// start code for updating leave balance
$qry_update = "UPDATE employee SET $col_name=$col_name-$no_of_days WHERE eid='".$row_leave['user_id']."' ";
//echo $qry_update;
$conn->query($qry_update);

$qry_emp_details="select * from employee  where eid = '".$row_leave['user_id']."'";
$rs_emp_details = mysql_query($qry_emp_details, $db) or die (mysql_error($db));
while($rst1 = mysql_fetch_assoc($rs_emp_details))
{
 $emp_id = $rst1['sno'];
}

if($_GET['action']=='approved'){
    $company_id = $_SESSION['company_id'];
    $cl = $pl = $sl = $lwp = $pal = $mal =0;
//    echo $leave_type."KKR";
    $no_of_days2=$no_of_days;
    if($leave_type =='CL'){ $cl =$no_of_days2; } 
    if($leave_type =='PL'){ $pl =$no_of_days2; } 
    if($leave_type =='SL'){ $sl =$no_of_days2; } 
    if($leave_type =='LWP'){ $lwp =$no_of_days2; } 
    if($leave_type =='PAL'){ $pal =$no_of_days2; } 
    if($leave_type=='MAL'){ $mal =$no_of_days2; }
	if($leave_type =='HD-CL'){ $cl =$no_of_days2; }
    $leave_id =$_GET['id'];
     $qry_amc_details="select * from leave_details  where leave_id = '".$leave_id."' and company_id = '".$_SESSION['company_id']."'";
        $rs_amc_details = mysql_query($qry_amc_details, $db) or die (mysql_error($db));
        if(mysql_fetch_array($rs_amc_details))
        {
//         echo "Done";   
        }else{
            $leave_months =$row_leave['s_date'];
     $sq_ins="INSERT INTO `leave_details` (`sno`,`leave_id`, `emp_id`, `cl_cr`, `cl_dr`, `pl_cr`, `pl_dr`, `sl_cr`, `sl_dr`, `lwp_cr`, `lwp_dr`, `pal_cr`, `pal_dr`, `mal_cr`, `mal_dr`,`company_id`,`leave_months`, `add_date`) VALUES (NULL,'$leave_id', '$emp_id','','$cl', '', '$pl', '', '$sl', '', '$lwp', '', '$pal', '', '$mal','$company_id','$leave_months', CURRENT_TIMESTAMP);";
    mysql_query($sq_ins, $db) or die (mysql_error($db));
    
        }
     $qry_amc_details="select * from request_leave_data  where leave_id = '".$leave_id."'";
        $rs_amc_details = mysql_query($qry_amc_details, $db) or die (mysql_error($db));
        if(mysql_fetch_array($rs_amc_details))
        {
//         echo "Done";   
        }else{
            for($jj=0;$jj<$no_of_days;$jj++){
                $leave_months =date('Y-m-d', strtotime($jj.' day', $startdate));
                $sq_ins="INSERT INTO `request_leave_data` (`sno`,`leave_id`, `emp_id`, `s_date`) VALUES (NULL,'$leave_id', '$emp_id','$leave_months');";
    mysql_query($sq_ins, $db) or die (mysql_error($db));
            } 
  
    
        }
}
// End code for updating leave balance

}
elseif($_GET['action']=='rejected')
{
    $query1 ="UPDATE `request_leave` SET status='rejected' , approved_by = '$approved_by' WHERE id='".$_GET['id']."'"; 
    $conn->query($query1);
    $query2 ="delete from `leave_details`  WHERE leave_id='".$_GET['id']."'"; 
    $conn->query($query2);
    $query3 ="delete from `request_leave_data`  WHERE leave_id='".$_GET['id']."'"; 
    $conn->query($query3);
}
elseif($_GET['action']=='review')
{
	$query1="UPDATE `request_leave` SET status='Modify' , approved_by = '$approved_by' WHERE id='".$_GET['id']."'";
	$conn->query($query1);
        $query2 ="delete from `leave_details`  WHERE leave_id='".$_GET['id']."'"; 
    $conn->query($query2);
    $query3 ="delete from `request_leave_data`  WHERE leave_id='".$_GET['id']."'"; 
    $conn->query($query3);
}
visited($_SERVER['REMOTE_ADDR'], 'Updated:Human Resource / Leave Management ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  

echo "<script>alert('Updated Successfully');history.back();</script>";








?> 