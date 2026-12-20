<?php 
include_once('chklogin.php');

//echo "string"; die;



$od_id = intval($_GET['id']);
$qry_selc_data = "SELECT * FROM emp_on_duty WHERE id ='$od_id'";
$res_od = mysqli_query($conn, $qry_selc_data);

if(!$res_od || mysqli_num_rows($res_od) == 0){
    die("Invalid OD ID");
}

$rowre = mysqli_fetch_assoc($res_od);

$empid = $rowre['emp_id'];
$date = $rowre['date'];
$from_time = $rowre['from_time'];
$to_time = $rowre['to_time'];

$qry_emp = "SELECT * FROM employee 
            WHERE eid = '$empid' 
            AND company = '".$_SESSION['company']."'";

$res_emp = mysqli_query($conn, $qry_emp);
$row_emp = mysqli_fetch_assoc($res_emp);

$log_date_in  = date('Y-m-d H:i:s', strtotime("$date $from_time"));
$log_date_out = date('Y-m-d H:i:s', strtotime("$date $to_time"));


$name = $row_emp['name'];
$serial_no_in = $row_emp['serial_no_in'];
$serial_no_out = $row_emp['serial_no_out'];
$biometric_employee_code = $row_emp['biometric_employee_code'];


$sql_in = "INSERT INTO biometric_attendance_logs 
(device_log_id,device_id,userid,employee_code,employee_name,log_date,attendance_date,attendance_time,location,direction,atten_direction,device_name,serial_no,ip_address,status,od_id)
VALUES
(NULL,NULL,'$biometric_employee_code','$biometric_employee_code','$name','$log_date_in','$date','$from_time','','in','','on duty attendance request','$serial_no_in','','success','$od_id')";

if(!mysqli_query($conn, $sql_in)){
    echo "IN Insert Error: " . mysqli_error($conn);
}


$sql_out = "INSERT INTO biometric_attendance_logs 
(device_log_id,device_id,userid,employee_code,employee_name,log_date,attendance_date,attendance_time,location,direction,atten_direction,device_name,serial_no,ip_address,status,od_id)
VALUES
(NULL,NULL,'$biometric_employee_code','$biometric_employee_code','$name','$log_date_out','$date','$to_time','','out','','on duty attendance request','$serial_no_out','','success','$od_id')";

if(!mysqli_query($conn, $sql_out)){
    echo "OUT Insert Error: " . mysqli_error($conn);
}





$qry_update = "update emp_on_duty set status = 'Approved' where id = '$od_id'";
$ss = mysql_query($qry_update,$db);


$serial_no = "('$serial_no_in','$serial_no_out')";
	if($ss){
		file_get_contents("https://mudserp.co.in/cron_jobs/biometric_atten_copy.php?date=$date&emp_code=$biometric_employee_code&serial_no=$serial_no");
		
		//die;
		 $qry = "SELECT id, date, punch_in, punch_out 
        FROM attendance 
        WHERE date = '$date' and empid = '$empid'
        ORDER BY id";

		$rs = mysql_query($qry, $db);

		while ($row = mysql_fetch_assoc($rs)) {

			$id      = $row['id'];
			$date       = $row['date'];
			$punch_in   = $row['punch_in'];
			$punch_out  = $row['punch_out'];

			// Skip if empty
			if (empty($punch_in) || empty($punch_out)) {
				continue;
			}

			// Convert to timestamp
			$first_in  = strtotime($date . ' ' . $punch_in);
			$last_out  = strtotime($date . ' ' . $punch_out);
			
		//	echo $punch_in; die;

			// Handle night shift (out < in)
			if ($last_out < $first_in) {
				$last_out = strtotime('+1 day', $last_out);
			}
			// echo $punch_in; die;
			

			// Total seconds
			$total_seconds = $last_out - $first_in;

			// ===== YOUR LOGIC =====
			$total_minutes = floor($total_seconds / 60);

			$hours   = floor($total_minutes / 60);
			$minutes = $total_minutes % 60;

			$work_hour_format = sprintf("%02d:%02d", $hours, $minutes);
			
			   // ✅ OUTPUT (before update)
   // echo "ID: $id | Minutes: $total_minutes | Hours: $work_hour_format <br>"; die;

			// Update query
			  $qry_update = "UPDATE attendance SET 
							work_hour   = '$work_hour_format',
							work_minute = '$total_minutes'
						   WHERE id = '$id' "; 
			 "<br>";
			mysql_query($qry_update, $db);

		}
	}

$back_url = $_SERVER['HTTP_REFERER'];
echo "<script>
alert('status updated successfully');
window.location.href='$back_url';
</script>";


	
	


?>