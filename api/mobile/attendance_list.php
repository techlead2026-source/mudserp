<?php
require_once('../../config.php');
 header("Content-Type: application/json;charset=utf-8"); 
$company_id=$_REQUEST['company_id'];
$emp_id=$_REQUEST['empid'];

$sDate=$_REQUEST['s_date'];
$eDate=$_REQUEST['e_date'];
if($sDate){
  $sDate = date('Y-m-d',strtotime($sDate));   
}
if($eDate){
  $eDate = date('Y-m-d',strtotime($eDate));   
}
 if(!$sDate){
    $sDate = date('Y-m')."-01";  
    $eDate = date('Y-m-d');  
 }
$aaa = "(date between '" . $sDate . "' and '" . $eDate . "')";
$check = mysql_query("SELECT * FROM user WHERE userid='".mysql_real_escape_string($emp_id)."' and level='admin' limit 0,1")or die(mysql_error());
$check2 = mysql_num_rows($check);
if ($check2 == 0) {
     $d_e="empid='$emp_id' and ";
}
else{
        $d_e=''; 
}
$a_sql ="SELECT * FROM attendance WHERE $d_e company_id='".mysql_real_escape_string($company_id)."' and $aaa";
$check = mysql_query($a_sql)or die(mysql_error());
$check2 = mysql_num_rows($check);
 
if ($check2 == 0) {
    echo json_encode(array('name'=>'','date'=>'','punch_in'=>'','punch_out'=>'','working_hr'=>''));
}
else{	
    while($info = mysql_fetch_array( $check )) 	
    {
        $date = date('Y-m-d',strtotime($info['datetime']));
        $punch_in = 	$info['punch_in'];
        $punch_out = 	$info['punch_out'];
        $name = 	$info['name'];
        $from_time = strtotime($punch_in);
        $to_time = strtotime($punch_out);
        $work_min = round(abs($to_time - $from_time) / 60,2);
        $work_hour = $work_min / 60;
        $work_min = $work_min % 60;
        $work_hour = (int)$work_hour;
        $work_min = (int)$work_min;
        $work_hour = $work_hour.':'.$work_min;
        if(!$punch_out){
            $work_hour='';
        }
        $data_d[] =array('name'=>$name,'date'=>$date,'punch_in'=>$punch_in,'punch_out'=>$punch_out,'working_hr'=>$work_hour);
    } 
    echo json_encode($data_d);
}
