<?php
include_once '../config.php';

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

if (!empty($_REQUEST['script_code'])) {

    $script_code = $_REQUEST['script_code'];

    $stmt = $conn->prepare("
        SELECT sby.last_pricee
        FROM script_master sm
        INNER JOIN script_master_bouns_year sby 
            ON sm.sno = sby.script_no
        WHERE sm.script_code = ?
        LIMIT 1
    ");

    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $script_code);
    $stmt->execute();

    $stmt->bind_result($last_pricee);
    
    if ($stmt->fetch()) {
        echo (float)$last_pricee;
    } else {
        echo 0.0;
    }

    $stmt->close();
}
?>
