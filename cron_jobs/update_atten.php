<?php
// exit;
include('../config.php'); // DB connection
$cur_date = date('Y-m-d');
if(isset($_GET['date']) && $_GET['date'] != ''){
	$cur_date = $_GET['date'];
}
$last_month = date('Y-m',strtotime('-1 month'));
$last_month = $last_month.'-01';
$today = date('Y-m-d');

// Get all attendance from 1st March
$qry = "SELECT id, date, punch_in, punch_out 
        FROM attendance 
        WHERE date between '$last_month' and '$today'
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

echo "Attendance updated successfully from 1st March.";

?>