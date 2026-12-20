<?php 
include_once('chklogin.php');

$id = $_POST['id'];
$punch_out = $_POST['punch_out'];

if($punch_out == ''){
    $punch_out = '00:00';
}

/* GET PUNCH IN */
$getQry = "SELECT punch_in FROM attendance WHERE id = '".$id."' LIMIT 1";
$getRs = $conn->query($getQry);
$getRow = $getRs->fetch_assoc();

$punch_in = $getRow['punch_in'];

/* DEFAULT VALUES */
$work_hour = 0;
$work_minute = 0;

/* CALCULATE WORKING TIME */

if($punch_out != '00:00' && $punch_in != ''){

    $out_time = date("Y-m-d").' '.$punch_out.':00';
    $in_time  = date("Y-m-d").' '.$punch_in.':00';

    $to_time = strtotime($out_time);
    $from_time = strtotime($in_time);

    $total_minutes = round(abs($to_time - $from_time) / 60);

    $work_hour = floor($total_minutes / 60);
    $work_minute = $total_minutes % 60;
}

/* UPDATE */

echo $query = "
UPDATE attendance 
SET 
    punch_out = '".$punch_out."',
    work_hour = '".$work_hour."',
    work_minute = '".$work_minute."'
WHERE id = '".$id."'
"; die;

$conn->query($query);

echo 'success';
?>