<?php
die;  
exit; 
include('../../config.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);
ignore_user_abort(true);
set_time_limit(0);
ini_set('memory_limit', '1024M');
function get_dealsize($lead_id, $conn) {
    $idd = $lead_id;
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => "http://rosapp.mudserp.co.in/user/research/reserch_convert_lead_data.php?id=".$idd."&company_id=527",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'Cookie: PHPSESSID=qcpnlp4t77bgp00p53v5o5rs1e'
        ),
    ));

    $response = curl_exec($curl);
    curl_close($curl);

    $response = json_decode($response, true);
    if (!$response || !is_array($response)) return 0;

    $valuation_result = 0;
    foreach ($response as $row) {
        $row = json_decode($row, true);
        if (!isset($row['company_name'], $row['no_of_shares'])) continue;

        $qry = "SELECT last_pricee FROM script_master_bouns_year WHERE script_namee = '".mysqli_real_escape_string($conn, $row['company_name'])."'";
        $res = mysqli_query($conn, $qry);
        if ($res && mysqli_num_rows($res) > 0) {
            $data = mysqli_fetch_assoc($res);
            $valuation_result += $row['no_of_shares'] * $data['last_pricee'];
        }
    }

    return (int)$valuation_result;
}

// ===== Logic for tracking offset =====

$offsetFile = __DIR__ . '/batch_offset.txt';
$offset = file_exists($offsetFile) ? (int)file_get_contents($offsetFile) : 0;
$offset = 0;
$batchSize = 100;  // You can increase to 200-500 if server is powerful 

$cur_date = date('Y-m-d'); 
$query = "SELECT sno FROM lead_info 
          WHERE date BETWEEN '2025-01-01' AND '2026-02-23' 
          AND (product LIKE '%ROS HV%' OR product LIKE '%ROS Super HV%') 
          AND company = 'Muds Management Private Limited' AND dealsize = '0'
          ORDER BY sno ASC
          LIMIT $offset, $batchSize";

$result = mysqli_query($conn, $query) or die(mysqli_error($conn));

if (mysqli_num_rows($result) == 0) {
    // All data done — reset offset to 0
    file_put_contents($offsetFile, 0);
    echo "✅ All leads processed. Offset reset to 0.\n";
    exit;
}

$count = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $sno = $row['sno'];
    $new_dealsize = get_dealsize($sno, $conn);
	
	if($new_dealsize > 0){
		$update_query = "UPDATE lead_info SET dealsize = '$new_dealsize' WHERE sno = '$sno'";
		mysqli_query($conn, $update_query) or die(mysqli_error($conn));
		$count++;
	}
}

// Update offset
$newOffset = $offset + $batchSize;
file_put_contents($offsetFile, $newOffset);

echo "Updated $count leads. Next offset = $newOffset\n";
?>
