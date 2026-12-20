<!DOCTYPE html>
<!-- Page added by deepak jangir on 30/07/2015 code for importing using csv file -->
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		
if (isset($_POST['upload']))
         {
    
	$filename=$_FILES["file"]["tmp_name"];
	$target_file = basename($_FILES["file"]["name"]);
	$FileType = pathinfo($target_file,PATHINFO_EXTENSION);
	if($FileType != "csv") {
           
    echo"<script>alert('Sorry, only csv files are allowed.');history.back();</script>";
    
}
	elseif($_FILES["file"]["size"] > 0)
    {
           
            $p_type = "DailyWages";
            $status = "DailyWages";
	$file = fopen($filename, "r");
	$count = 0; 
        $count_2=0;
	while (($emapData = fgetcsv($file, 10000, ",")) !== FALSE)
{
	$count++;                                     

    if($count>1){
         
	$qryuser="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
      $rsuser = mysql_query($qryuser) or die (mysql_error($db));
      $rowuser = mysql_fetch_assoc($rsuser);
            if($emapData[2]==''){
				$dob = '';
            } else {
            	$date = strtotime($emapData[1]);
				$dob = date("Y-m-d",$date);
            }
            
            if($emapData[6]==''){
				$join_date = '';
            } else {
				$date = strtotime($emapData[6]);
				$join_date = date("Y-m-d",$date);
            }
            if(($emapData[0]!='') && ($emapData[7] !='')) {
  $query1="insert into employee (eid,name,full_name,dob,gender,report_to,p_type,join_date,contact,e_name,e_contact,designation,department,grade,location,b_salary,hra,ea,ta,emp_tBouns,emp_tCompensatory,emp_tVehicle_maintenance1, emp_tVehicle_maintenance2, emp_tVehicle_maintenance, f_name,email,status,confirmation_date,pf,esi,pf_condition,company) 
	values (
		'".mysql_real_escape_string($emapData[0])."',
		'".mysql_real_escape_string($emapData[1])."',
		'".mysql_real_escape_string($emapData[1])."',
		'".mysql_real_escape_string($dob)."',
		'".mysql_real_escape_string($emapData[3])."',
		'".mysql_real_escape_string($emapData[4])."' ,
		'".mysql_real_escape_string($p_type)."',
		'".mysql_real_escape_string($join_date)."',
		'".mysql_real_escape_string($emapData[7])."' ,
		'".mysql_real_escape_string($emapData[8])."',
		'".mysql_real_escape_string($emapData[9])."',
		'".mysql_real_escape_string($emapData[10])."',
		'".mysql_real_escape_string($emapData[11])."',
		'".mysql_real_escape_string($emapData[12])."' ,
		'".mysql_real_escape_string($emapData[13])."',
		'".mysql_real_escape_string($emapData[14])."',
		'".mysql_real_escape_string($emapData[15])."' ,
		'".mysql_real_escape_string($emapData[16])."',
		'".mysql_real_escape_string($emapData[17])."',
		'".mysql_real_escape_string($emapData[18])."' ,
		'".mysql_real_escape_string($emapData[19])."',
		'".mysql_real_escape_string($emapData[20])."',
		'".mysql_real_escape_string($emapData[21])."' ,
		'".mysql_real_escape_string($emapData[22])."',
		'".mysql_real_escape_string($emapData[23])."',
		'".mysql_real_escape_string($emapData[24])."',
		'".mysql_real_escape_string($status)."',
		'".mysql_real_escape_string($emapData[26])."',
		'".mysql_real_escape_string($emapData[27])."',
		'".mysql_real_escape_string($emapData[28])."',
		'pfCond2',
		'".$_SESSION['company']."')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
$count_2++;
            } 

	}
}
//$count_2 =$count-1;
 print'<script>alert("'.$count_2.'  Employee have been uplaoded successfully");window.location="daily_wages_details.php?p=1";</script>';   
	}
	else { print'<script>alert ("Please first select lead details file for upload");history.back();</script>'; }
}

}
?>