<?php
include_once('chklogin.php');
$id = $_POST['id'];

$individual_amount = $_POST['individual_amount'];
$team_amount       = $_POST['team_amount'];
$floor_amount      = $_POST['floor_amount'];


$qry = "UPDATE tbl_wave_off SET 
            individual_amount = '$individual_amount',
            team_amount = '$team_amount',
            floor_amount = '$floor_amount'
        WHERE id = '$id'";

mysqli_query($conn, $qry);

echo "success";


?>
