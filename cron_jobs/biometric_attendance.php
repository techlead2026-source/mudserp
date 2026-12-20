<?php

ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);
// die;

include_once "../config.php";
$yesterday = date("Y-m-d", strtotime("-1 day"));
$current_date = date("Y-m-d");
// $from_date = '2026-04-23'; 

if(isset($_GET['date']) && $_GET['date'] != ''){
	$current_date = date('Y-m-d', strtotime($_GET['date']));
$url = "http://38.156.88.195:88/api/WebAPI/GetAttendanceBetweenDates?AppKey=2716110845347&StartDate=$current_date&EndDate=$current_date";
}else{
	
$url = "http://38.156.88.195:88/api/WebAPI/GetAttendanceBetweenDates?AppKey=2716110845347&StartDate=$yesterday&EndDate=$current_date";
}



echo $url;
echo "<br>";
$response = file_get_contents($url);
$data = json_decode($response, true);
echo "<pre>";
print_r($data);
// die;
foreach ($data as $row) {
	$device_log_id = $row["DeviceLogId"];
	$device_id = $row["DeviceId"];
	$user_id = $row["UserId"];
	$employee_code = $row["EmployeeCode"];
	$employee_name = $row["EmployeeName"];

	$log_date = date("Y-m-d H:i:s", strtotime($row["LogDate"]));
	$attendance_date = date("Y-m-d", strtotime($row["AttendanceDate"]));
	$attendance_time = $row["AttendanceTime"];

	$location = $row["Location"];
	$direction = $row["Direction"];
	$atten_direction = $row["AttDirection"];
	$device_name = $row["DeviceName"];
	$serial_number = $row["SerialNumber"];
	$ip_address = $row["IpAddress"];
	$status = $row["Status"];

	$check = mysqli_query(
		$conn,
		"SELECT device_log_id FROM biometric_attendance_logs WHERE device_log_id='$device_log_id' and log_date = '$log_date'"
	);
	if (mysqli_num_rows($check) == 0) {
		$sql = "INSERT INTO biometric_attendance_logs 
			(device_log_id,device_id,userid,employee_code,employee_name,log_date,attendance_date,attendance_time,location,direction,atten_direction,device_name,serial_no,ip_address,status)
			VALUES
			('$device_log_id','$device_id','$user_id','$employee_code','$employee_name','$log_date','$attendance_date','$attendance_time','$location','$direction','$atten_direction','$device_name','$serial_number','$ip_address','$status')";
		mysqli_query($conn, $sql);
	}
}


//===========================Attendance Update Second Floor End================================//

$qry_sele = "
			SELECT 
				employee_code,attendance_date,serial_no,

				MIN(CASE WHEN direction = 'in' THEN log_date END) AS first_in,
				MAX(CASE WHEN direction = 'out' THEN log_date END) AS last_out

			FROM biometric_attendance_logs  

			WHERE attendance_date = '$current_date' and serial_no IN ('NFZ8234501961','NFZ8234501980')

			GROUP BY employee_code, attendance_date

			ORDER BY attendance_date, employee_code
			";

$row_sele = mysql_query($qry_sele, $db);

if (!$row_sele) {
	die(mysql_error());
}

while ($row = mysql_fetch_assoc($row_sele)) {
	
	$emp_code = $row["employee_code"];
	$serial_no = $row["serial_no"];
	$attendance_date = $row["attendance_date"];

	$first_in_full = $row["first_in"];
	$last_out_full = $row["last_out"];

	$first_in = !empty($first_in_full)
		? date("H:i:s", strtotime($first_in_full))
		: "";
	$last_out = !empty($last_out_full)
		? date("H:i:s", strtotime($last_out_full))
		: "";

	if (empty($first_in) && empty($last_out)) {
		continue;
	}

	$qry_emp = "SELECT * FROM employee WHERE biometric_employee_code = '$emp_code' AND (serial_no_in = '$serial_no' OR serial_no_out = '$serial_no')";
	

	$rs_emp = mysql_query($qry_emp, $db);
	$row_emp = mysql_fetch_assoc($rs_emp);

	if (!$row_emp) {
		continue;
	}

	$employee_name = $row_emp["name"];
	$employee_eid = $row_emp["eid"];

	$day = date("d", strtotime($attendance_date));
	$month = date("m", strtotime($attendance_date));
	$year = date("Y", strtotime($attendance_date));

	$qry_logs = "SELECT log_date,device_name,direction 
    FROM biometric_attendance_logs 
    WHERE employee_code = '$emp_code' 
    AND attendance_date = '$attendance_date' AND serial_no IN ('NFZ8234501961','NFZ8234501980')
    ORDER BY log_date ASC";

	$rs_logs = mysql_query($qry_logs, $db);

	$total_seconds = 0;
	$last_in_time = "";

	while ($log = mysql_fetch_assoc($rs_logs)) {
		$log_time = strtotime($log["log_date"]);
		$type = $log["direction"];

		if ($type == "in") {
			$last_in_time = $log_time;
		}

		if ($type == "out" && !empty($last_in_time)) {
			if ($log_time > $last_in_time) {
				$total_seconds += $log_time - $last_in_time;
			}

			$last_in_time = "";
		}
	}

	// ===== NEW LOGIC =====
	$total_minutes = floor($total_seconds / 60);

	$hours = floor($total_minutes / 60);
	$minutes = $total_minutes % 60;

	// Format HH:MM
	$work_hour_format = sprintf("%02d:%02d", $hours, $minutes);

	$qry_atte = "SELECT * FROM attendance 
    WHERE empid ='$employee_eid' 
    AND date = '$attendance_date'";

	$rs_atte = mysql_query($qry_atte, $db);

	if (mysql_num_rows($rs_atte) > 0) {
		$qry_update_atten = "UPDATE attendance SET 
        punch_in = '$first_in',
        punch_out = '$last_out',
        work_hour = '$work_hour_format',
        work_minute = '$total_minutes',
        bio_atten ='Yes'
        WHERE empid ='$employee_eid' 
        AND date = '$attendance_date'";

		mysql_query($qry_update_atten, $db);
	} else {
		$qry_ins = "INSERT INTO attendance SET 
        company_id = '527',
        empid ='$employee_eid',
        name = '$employee_name',
        date = '$attendance_date',
        punch_in = '$first_in',
        punch_out = '$last_out',
        day = '$day',
        month = '$month',
        year ='$year',
        work_hour = '$work_hour_format',
        work_minute = '$total_minutes', 
        bio_atten = 'Yes'";
		if($first_in != ''){
			mysql_query($qry_ins, $db);
		}
	}
}
//===========================Attendance Update Second Floor End================================//



//===========================Attendance Update Ground Floor Start================================//

$qry_sele = "
			SELECT 
				employee_code,attendance_date,serial_no,

				MIN(CASE WHEN direction = 'in' THEN log_date END) AS first_in,
				MAX(CASE WHEN direction = 'out' THEN log_date END) AS last_out

			FROM biometric_attendance_logs  

			WHERE attendance_date = '$current_date' and serial_no IN ('NFZ8255300712','NFZ8255300693')

			GROUP BY employee_code, attendance_date

			ORDER BY attendance_date, employee_code
			";

$row_sele = mysql_query($qry_sele, $db);

if (!$row_sele) {
	die(mysql_error());
}

while ($row = mysql_fetch_assoc($row_sele)) {
	// print_r($row);
	$emp_code = $row["employee_code"];
	$serial_no = $row["serial_no"];
	$attendance_date = $row["attendance_date"];

	$first_in_full = $row["first_in"];
	$last_out_full = $row["last_out"];

	$first_in = !empty($first_in_full)
		? date("H:i:s", strtotime($first_in_full))
		: "";
	$last_out = !empty($last_out_full)
		? date("H:i:s", strtotime($last_out_full))
		: "";

	if (empty($first_in) && empty($last_out)) {
		continue;
	}

	$qry_emp = "SELECT * FROM employee WHERE biometric_employee_code = '$emp_code' AND (serial_no_in = '$serial_no' OR serial_no_out = '$serial_no')";
	

	$rs_emp = mysql_query($qry_emp, $db);
	$row_emp = mysql_fetch_assoc($rs_emp);

	if (!$row_emp) {
		continue;
	}

	$employee_name = $row_emp["name"];
	$employee_eid = $row_emp["eid"];

	$day = date("d", strtotime($attendance_date));
	$month = date("m", strtotime($attendance_date));
	$year = date("Y", strtotime($attendance_date));

	$qry_logs = "SELECT log_date,device_name,direction 
    FROM biometric_attendance_logs 
    WHERE employee_code = '$emp_code' 
    AND attendance_date = '$attendance_date' AND serial_no IN ('NFZ8255300712','NFZ8255300693')
    ORDER BY log_date ASC";

	$rs_logs = mysql_query($qry_logs, $db);

	$total_seconds = 0;
	$last_in_time = "";

	while ($log = mysql_fetch_assoc($rs_logs)) {
		$log_time = strtotime($log["log_date"]);
		$type = $log["direction"];

		if ($type == "in") {
			$last_in_time = $log_time;
		}

		if ($type == "out" && !empty($last_in_time)) {
			if ($log_time > $last_in_time) {
				$total_seconds += $log_time - $last_in_time;
			}

			$last_in_time = "";
		}
	}

	// ===== NEW LOGIC =====
	$total_minutes = floor($total_seconds / 60);

	$hours = floor($total_minutes / 60);
	$minutes = $total_minutes % 60;

	// Format HH:MM
	$work_hour_format = sprintf("%02d:%02d", $hours, $minutes);

	$qry_atte = "SELECT * FROM attendance 
    WHERE empid ='$employee_eid' 
    AND date = '$attendance_date'";

	$rs_atte = mysql_query($qry_atte, $db);

	if (mysql_num_rows($rs_atte) > 0) {
		$qry_update_atten = "UPDATE attendance SET 
        punch_in = '$first_in',
        punch_out = '$last_out',
        work_hour = '$work_hour_format',
        work_minute = '$total_minutes',
        bio_atten ='Yes'
        WHERE empid ='$employee_eid' 
        AND date = '$attendance_date'";

		mysql_query($qry_update_atten, $db);
	} else {
		$qry_ins = "INSERT INTO attendance SET 
        company_id = '527',
        empid ='$employee_eid',
        name = '$employee_name',
        date = '$attendance_date',
        punch_in = '$first_in',
        punch_out = '$last_out',
        day = '$day',
        month = '$month',
        year ='$year',
        work_hour = '$work_hour_format',
        work_minute = '$total_minutes', 
        bio_atten = 'Yes'";
		
		if($first_in != ''){
			mysql_query($qry_ins, $db);
		}
	}
}

file_get_contents("https://mudserp.co.in/cron_jobs/update_atten.php?date=$current_date");
//===========================Attendance Update Ground Floor End================================//

?>
