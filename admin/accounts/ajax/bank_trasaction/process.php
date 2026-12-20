<?php


if(date("m")>3){
	$year = date("Y");
	$date = $year."-04-01";
	$cdate = date("Y-m-d");
} else {
	$year = date("Y")-1;
	$date = $year."-04-01";
	$cdate = date("Y-m-d");
} 

if($_GET['submit'] == "Search"){
	$sdate=date('Y-m-d',strtotime($_GET['s_date'])); 
	$edate=date('Y-m-d',strtotime($_GET['e_date']));
	$strt_date = $sdate; 
	$end_date = $edate; 
	$company= $_SESSION['company']; 
	$userid=$_GET['userid'];
	$bank=$_GET['bank'];
	$type=$_GET['type'];
	$t_id=$_GET['t_id'];
	$submit="search";				 
	$aaa="and date between '".$sdate."' and '".$edate."' and name like '%".$_GET['userid']."%' and bank like '%". mysql_real_escape_string($_GET['bank'])."%' and t_type like '". mysql_real_escape_string($_GET['type'])."%' and c_id like '%".$_GET['t_id']."%' and company='".$_SESSION['company']."'";   
} else {
	$strt_date = $date; 
	$end_date = $cdate; 
	$company= $_SESSION['company']; 
	$userid="";
	$bank="";
	$type="";
	$t_id="";
	$submit="";
	$aaa="and date between '".$date."' and '".$cdate."' and company='".$_SESSION['company']."'";
}

include('values.php');

$emp = new Emp();

if(!empty($_POST['action']) && $_POST['action'] == 'listEmp') {
	$emp->empList($strt_date, $end_date, $company, $userid,$bank,$type,$t_id,$submit);
}
?>