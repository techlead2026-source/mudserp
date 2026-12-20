<?php 
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); // Allow requests from NS1
header("Access-Control-Allow-Methods: GET");

include "config.php";


$sql = "SELECT script_namee,last_pricee FROM script_master_bouns_year"; 
$result = $conn->query($sql);

$data = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode(["status" => "success", "data" => $data]);
$conn->close();
?>