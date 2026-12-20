<?php

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);

include_once('chklogin.php');

if ($val == 1) {

    $query = "SELECT * FROM services
              WHERE service='".$_GET['service']."'
              AND company='".$_SESSION['company']."'";

    $result = $conn->query($query);

    if ($result && $result->num_rows > 0) {

        $service = $result->fetch_assoc();

        // echo '<pre>';
        // print_r($service);
        // echo '</pre>';

        echo $service['category'];
    } else {
        echo "No record found.";
    }
}