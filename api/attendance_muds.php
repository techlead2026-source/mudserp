<?php
require_once('../config.php');
// Connects to your Database 
$post = file_get_contents('php://input');
$data = json_decode($post, true); 

$api_exits = "0";
$machine_id=$data['machine_id'];
$punch_time=$data['punch_time'];
$employee_id=$data['employee_id'];
$api_key = $data['api_key'];
$user_ip = $data['user_ip'];
$punch_type = $data['punch_type'];
$api_key_exist = "YTg3MTgwYzkyNmRjMWRkNzJjNzMyYTgzMjk4ODNhOWY=";

if($api_key_exist == $api_key){
	$api_exits = "1";
} else {
	$json = json_encode(["msg" => 'Invalid API Key!!!']);
}

$queryInAtt="insert into tbl_att_muds (machine_id,punch_time,employee_id,date, user_ip, punch_type) 
values ('".$machine_id."','".$punch_time."','".$employee_id."','".date('Y-m-d H:i:s')."', '".$user_ip."', '".$punch_type."')";
if($api_exits == '1'){
	

	// 
	
	// Save Attendance in Attendance Table--
	// For Weekly Off / Company Holidays
	$qrytrans="select attance_setting, weekly_off from public_settings where company='Muds Management Private Limited'";  
	$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
	while ($rowtrans = mysql_fetch_array($rstrans)){
		$attance_setting = $rowtrans['attance_setting'];
		$weekly_off = $rowtrans['weekly_off'];
	}
	$attance_setting = explode(",",$attance_setting);
	$weekly_off = explode(",",$weekly_off);

	$dayNo = date('w', strtotime($_POST['date']));
	if($dayNo == '0'){
		$dayNo = '7';
	}

	if( in_array("2", $attance_setting)){ 
		$addAttendance = "2";
	} else {
		if( in_array($dayNo, $weekly_off)){ 
			$addAttendance = "1";
		} else {
			$addAttendance = "2";
		}
	}
	// For Weekly Off #END

	// Company Holidays-
	if( in_array("1", $attance_setting)){ 
		$addAttendanceHolidays = "1";
	} else {
		$addAttendanceHolidays = "2";
	}


	$query_name="SELECT eid, name, company FROM employee WHERE emp_bio_id='".$employee_id."' AND company = 'Muds Management Private Limited'";
	$rs_name=$conn->query($query_name);
	$row_name=$rs_name->fetch_assoc();
	$name=$row_name['name'];
	$eid = $row_name['eid'];
	$company = $row_name['company'];

	// Company ID
	$query_cname="SELECT company_id  FROM company_info WHERE company_name='".$company."'";
	$c_name=$conn->query($query_cname);
	$row_cname=$c_name->fetch_assoc();
	$company_id=$row_cname['company_id'];

	$attCheck = "select id, name, punch_in from attendance where empid = '".$eid."' and date = '".date('Y-m-d',strtotime($punch_time))."' and company_id='". $company_id . "'";
	$a_name=$conn->query($attCheck);
	$row_aname=$a_name->fetch_assoc();
	$punch_in=$row_aname['punch_in'];
	$att_id=$row_aname['id'];
	$attCheckRun = mysql_query($attCheck) or die(mysql_error($db));
	if( mysql_num_rows($attCheckRun) > 0){
		// Update Attendance
		$out_time = $punch_time;
		$in_time = date("Y-m-d", strtotime($punch_time))." ". $punch_in;
		$to_time = strtotime($out_time);

		$from_time = strtotime($in_time);
		$work_min = round(abs($to_time - $from_time) / 60,2);
		$work_hour = $work_min / 60;
		$work_min = $work_min % 60;
		$work_hour = (int)$work_hour;
		$work_min = (int)$work_min;
		$work_hour = $work_hour.':'.$work_min;

		$out_time1 = date("H:i", strtotime($punch_time));
		$in_time1 = $punch_in;

		$query1 = "UPDATE `attendance` SET `empid`='".$eid."',`name`='".$name."',`date`='".date('Y-m-d',strtotime($punch_time))."',`punch_in`='".$punch_in."',`punch_out`='".$out_time1."',`work_hour`='".$work_hour."' WHERE id = '".$att_id."'";
		// Holidays Leave
		if($addAttendanceHolidays == "1"){
			//Weekly Off
			if($addAttendance == '2'){
				$rstrans = $conn->query($query1);
			}
		} else {
			$sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($punch_time))."' AND `e_date` >= '".date('Y-m-d',strtotime($punch_time))."' AND company_id = '".$company_id."'";
			$sqlLeave = mysql_query($sqlLeave);
			if( mysql_num_rows($sqlLeave) > 0){
					
			} else {
				//Weekly Off
				if($addAttendance == '2'){
					$rstrans = $conn->query($query1);
				}
			}
		}
		
	} else {
		// Insert Attendance
		$out_time = $punch_time;
		$in_time = $punch_time;
		$to_time = strtotime($out_time);

		$from_time = strtotime($in_time);
		$work_min = round(abs($to_time - $from_time) / 60,2);
		$work_hour = $work_min / 60;
		$work_min = $work_min % 60;
		$work_hour = (int)$work_hour;
		$work_min = (int)$work_min;
		$work_hour = $work_hour.':'.$work_min;

		$out_time1 = date("H:i:s", strtotime($punch_time));
		$in_time1 = date("H:i:s", strtotime($punch_time));

		if(!empty($eid)){
			$query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$eid."','".$name."','".date('Y-m-d',strtotime($punch_time))."','".$in_time1."','".$out_time1."','".$work_hour."','".$company_id."')";
			// Holidays Leave
			if($addAttendanceHolidays == "1"){
				//Weekly Off
				if($addAttendance == '2'){
					$rstrans = $conn->query($query1);
				}
			} else {
				$sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($punch_time))."' AND `e_date` >= '".date('Y-m-d',strtotime($punch_time))."' AND company_id = '".$company_id."'";
				$sqlLeave = mysql_query($sqlLeave);
				if( mysql_num_rows($sqlLeave) > 0){
					
				} else {
					//Weekly Off
					if($addAttendance == '2'){
						$rstrans = $conn->query($query1);
					}
				}
			}
			
		}
		
	}

	$rstrans = mysql_query($queryInAtt, $db) or die (mysql_error($db));
	



	if($rstrans){
		$json = json_encode(["msg" => 'Data Store Successfully!!!']);
	} else {
		$json = json_encode(["msg" => 'Something Went Weong!!!']);
	}
}

echo $json;


