<?php
die;  
exit;
include('../../config.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);
ignore_user_abort(true);
set_time_limit(0);
ini_set('memory_limit', '1024M');


$query = "SELECT sno,dealsize FROM lead_info_copy2 
          WHERE date BETWEEN '1970-01-01' AND '2024-01-01' 
          AND (product LIKE '%ROS HV%' OR product LIKE '%ROS Super HV%') 
          AND company = 'Muds Management Private Limited'
          ORDER BY sno ASC";

$result = mysqli_query($conn, $query) or die(mysqli_error($conn));

if (mysqli_num_rows($result) == 0) {
    echo "✅ All leads processed. Offset reset to 0.\n";
    exit;
}

$count = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $sno = $row['sno'];
    $new_dealsize = $row['dealsize'];
	echo $sno;
	echo "<br>";
	
    // $new_dealsize = get_dealsize($sno, $conn);
	if($sno){
		$update_query = "UPDATE lead_info SET dealsize = '$new_dealsize' WHERE sno = '$sno'";
		mysqli_query($conn, $update_query) or die(mysqli_error($conn));
	}
    $count++;
}
echo $count;


?>