<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

$data = json_decode(file_get_contents("php://input"), true);

include('../config.php');
$c = 0;
foreach($data['data'] as $stock){

    $security_code = $conn->real_escape_string($stock['security_code']);
    $price  = $stock['current_rate'];

    // ✅ Validate price
    if ($price === "#N/A" || $price === "" || is_null($price) || !is_numeric($price) || $price <= 0) {
        continue;
    }

    $price = floatval($price);

    // ✅ Single query to update BOTH tables
      $query = "
        UPDATE script_master sm
        LEFT JOIN script_master_bouns_year sbym 
            ON sm.sno = sbym.script_no
        SET 
            sm.last_price = '$price',
            sm.updated_at = NOW(),
            sbym.updated_at = NOW(),
            sbym.last_pricee = '$price'
        WHERE sm.script_code = '$security_code'
    ";

    $conn->query($query);
	// echo "<br>";
	// print_r($conn);
	// echo "<br>";
    // Debug (optional)
    // echo "Updated: $security_code → $price <br>";
	
	// if($c == 10){
		// die;
	// }
	$c++ ;
	
}

echo json_encode(["status"=>"success ".$c." row updated"]);

?>