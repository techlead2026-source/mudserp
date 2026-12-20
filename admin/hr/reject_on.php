<?php 
include_once('chklogin.php');

$od_id = $_GET['id'];
$emp_id = $_GET['emp_id'];
$date = $_GET['date'];
$qry_dlt = "DELETE FROM biometric_attendance_logs WHERE od_id = '$od_id'";
mysql_query($qry_dlt, $db);

$qry_update = "UPDATE emp_on_duty 
               SET status = 'Rejected' 
               WHERE id = '$od_id'";
$ss = mysql_query($qry_update, $db);



$qry_emp = "select * from employee where eid = '$emp_id'";
$rs_emp = mysql_query($qry_emp,$db);
$row_emp = mysql_fetch_assoc($rs_emp);


$name = $row_emp['name'];
$serial_no_in = $row_emp['serial_no_in'];
$serial_no_out = $row_emp['serial_no_out'];
$biometric_employee_code = $row_emp['biometric_employee_code'];



$serial_no = "('$serial_no_in','$serial_no_out')";
// echo "http://mudserp.co.in/cron_jobs/biometric_atten_copy.php?date=$date&emp_code=$biometric_employee_code&serial_no=$serial_no";
// die;
	if($ss){
		file_get_contents("http://mudserp.co.in/cron_jobs/biometric_atten_copy.php?date=$date&emp_code=$biometric_employee_code&serial_no=$serial_no");
		
		
		$qry = "SELECT id, date, punch_in, punch_out 
        FROM attendance 
        WHERE date = '$date' and empid = '$empid';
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

			// Handle night shift (out < in)
			if ($last_out < $first_in) {
				$last_out = strtotime('+1 day', $last_out);
			}

			// Total seconds
			$total_seconds = $last_out - $first_in;

			// ===== YOUR LOGIC =====
			$total_minutes = floor($total_seconds / 60);

			$hours   = floor($total_minutes / 60);
			$minutes = $total_minutes % 60;

			$work_hour_format = sprintf("%02d:%02d", $hours, $minutes);

			// Update query
			echo $qry_update = "UPDATE attendance SET 
							work_hour   = '$work_hour_format',
							work_minute = '$total_minutes'
						   WHERE id = '$id' ";
			echo "<br>";
			mysql_query($qry_update, $db);

		}
	}




$back_url = $_SERVER['HTTP_REFERER'];
//echo $back_url; die;
echo "<script>
alert('status updated successfully');
window.location.href='$back_url';
</script>";
?>