<?php
// Show PHP errors on screen (for debugging)
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once '../../config.php';

if (isset($_REQUEST['last_id'])) {
    $type    = $_REQUEST['type'] ? $_REQUEST['type'] : '';
    $last_id = intval($_REQUEST['last_id']);
    $newVal  = floatval($_REQUEST['valuation_result']);

    if ($type === 'update') {
        // Direct update
        $queryUpdate = "UPDATE lead_info SET dealsize = $newVal WHERE sno = $last_id";
        if ($conn->query($queryUpdate)) {
            echo 'updated';
        } else {
            echo 'error: ' . $conn->error;
        }
    } else {
        // Get current dealsize
        $querySelect = "SELECT dealsize FROM lead_info WHERE sno = $last_id";
        $result = $conn->query($querySelect);

        if ($result && $row = $result->fetch_assoc()) {
            $currentDealSize = floatval($row['dealsize']);
            $updatedDealSize = $currentDealSize + $newVal;

            // Update DB
            $queryUpdate = "UPDATE lead_info SET dealsize = $updatedDealSize WHERE sno = $last_id";
            if ($conn->query($queryUpdate)) {
                echo 'updated';
            } else {
                echo 'error: ' . $conn->error;
            }
        } else {
            echo 'no record found';
        }
    }

    $conn->close();
}
?>
