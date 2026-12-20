<!DOCTYPE html>
<!-- Page added by deepak jangir on 30/07/2015 code for importing using csv file -->
<?php
include_once('chklogin.php');
include_once('employee_sync_function.php');
     if ($val==1)
     {
		
if (isset($_POST['upload']))
         {
			 
			 visited($_SERVER['REMOTE_ADDR'], 'Uploaded:Human Resource/Add Bulk Employee', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  

			
    
	$filename=$_FILES["file"]["tmp_name"];
	$target_file = basename($_FILES["file"]["name"]);
	$FileType = pathinfo($target_file,PATHINFO_EXTENSION);
	if($FileType != "csv") {
           
    echo"<script>alert('Sorry, only csv files are allowed.');history.back();</script>";
    
}
	elseif($_FILES["file"]["size"] > 0)
    {
           
            $p_type = $_REQUEST['job_type'];
            $status = $_REQUEST['status'];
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
				

				
				$qryemp="select sno from employee where eid='".$emapData[0]."' and company='".$_SESSION['company']."' LIMIT 0, 1";
      			$rsemp = mysql_query($qryemp) or die (mysql_error($db));
				$emp_count = mysql_num_rows($rsemp);
				$sync_employee_id = 0;
				if($emp_count > 0){
					while ($row_emp = mysql_fetch_array($rsemp)){
						$query1="UPDATE `employee` SET 
						eid='".mysql_real_escape_string($emapData[0])."',
						name='".mysql_real_escape_string($emapData[1])."',
						full_name='".mysql_real_escape_string($emapData[1])."',
						dob='".mysql_real_escape_string($dob)."',
						gender='".mysql_real_escape_string($emapData[3])."',
						report_to='".mysql_real_escape_string($emapData[4])."' ,
						p_type= '".mysql_real_escape_string($p_type)."',
						join_date='".mysql_real_escape_string($join_date)."',
						contact='".mysql_real_escape_string($emapData[7])."' ,
						e_name='".mysql_real_escape_string($emapData[8])."',
						e_contact='".mysql_real_escape_string($emapData[9])."',
						designation='".mysql_real_escape_string($emapData[10])."',
						department='".mysql_real_escape_string($emapData[11])."',
						grade='".mysql_real_escape_string($emapData[12])."' ,
						location='".mysql_real_escape_string($emapData[13])."',
						b_salary='".mysql_real_escape_string($emapData[14])."',
						hra='".mysql_real_escape_string($emapData[15])."' ,
						ea='".mysql_real_escape_string($emapData[16])."',
						ta='".mysql_real_escape_string($emapData[17])."',
						emp_tBouns='".mysql_real_escape_string($emapData[18])."' ,
						emp_tCompensatory='".mysql_real_escape_string($emapData[19])."',
						emp_tVehicle_maintenance1= '".mysql_real_escape_string($emapData[20])."',
						emp_tVehicle_maintenance2='".mysql_real_escape_string($emapData[21])."' ,
						emp_tVehicle_maintenance='".mysql_real_escape_string($emapData[22])."',
						f_name='".mysql_real_escape_string($emapData[23])."',
						email='".mysql_real_escape_string($emapData[24])."',
						status='".mysql_real_escape_string($status)."',
						confirmation_date='".mysql_real_escape_string($emapData[26])."',
						pf='".mysql_real_escape_string($emapData[27])."',
						esi='".mysql_real_escape_string($emapData[28])."',
						pf_condition='pfCond2',
						sal_by= '".mysql_real_escape_string($emapData[29])."',
						bank_name= '".mysql_real_escape_string($emapData[30])."',
						acc_no= '".mysql_real_escape_string($emapData[31])."',
						ifsc_code= '".mysql_real_escape_string($emapData[32])."'
						WHERE eid = '".$emapData[0]."' AND company = '".$_SESSION['company']."' AND sno = '".$row_emp['sno']."'";
						
						 $sync_employee_id = (int)$row_emp['sno'];
					}
				} else {
					$query1="insert into employee (eid,name,full_name,dob,gender,report_to,p_type,join_date,contact,e_name,e_contact,designation,department,grade,location,b_salary,hra,ea,ta,emp_tBouns,emp_tCompensatory,emp_tVehicle_maintenance1, emp_tVehicle_maintenance2, emp_tVehicle_maintenance, f_name,email,status,confirmation_date,pf,esi,pf_condition, sal_by, bank_name, acc_no, ifsc_code, company) 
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
						'".mysql_real_escape_string($emapData[29])."',
						'".mysql_real_escape_string($emapData[30])."',
						'".mysql_real_escape_string($emapData[31])."',
						'".mysql_real_escape_string($emapData[32])."',
						'".$_SESSION['company']."')";
				}
  
				$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
				
				/*
|--------------------------------------------------------------------------
| INSERT CASE -> GET NEW EMPLOYEE SNO
|--------------------------------------------------------------------------
*/

if ($emp_count == 0)
{
    $sync_employee_id = mysql_insert_id($db);
}

/*
|--------------------------------------------------------------------------
| SYNC TO NS9
|--------------------------------------------------------------------------
*/

if ($sync_employee_id > 0)
{
    sync_employee_to_ns9($sync_employee_id);
}
				
$count_2++;
            } 

	}
}
//$count_2 =$count-1;
 print'<script>alert("'.$count_2.'  Employee have been uplaoded successfully");window.location="emp_list.php?p=1";</script>';   
	}
	else { print'<script>alert ("Please first select lead details file for upload");history.back();</script>'; }
}

}
?>