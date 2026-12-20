<?php
include_once('chklogin.php');

header('Content-Type: application/json');

if ($val != 1) {
    echo json_encode(array(
        "status" => "error",
        "message" => "Unauthorized access."
    ));
    exit;
}

$milestone_name = isset($_POST['milestone_name']) ? trim($_POST['milestone_name']) : '';
$service = isset($_POST['service']) ? trim($_POST['service']) : '';

if ($milestone_name == '') {
    echo json_encode(array(
        "status" => "error",
        "message" => "Please enter milestone name."
    ));
    exit;
}

$milestone_name = mysqli_real_escape_string($conn, $milestone_name);

// Check duplicate
$check = mysqli_query($conn, "
    SELECT id
    FROM milestones
    WHERE milestone_name = '$milestone_name' AND service = '$service'
    LIMIT 1
");

if (mysqli_num_rows($check) > 0) {
    echo json_encode(array(
        "status" => "error",
        "message" => "Milestone already exists."
    ));
    exit;
}

// Insert milestone
$insert = mysqli_query($conn, "
    INSERT INTO milestones (milestone_name,service,created_by)
    VALUES ('$milestone_name','$service','".$_SESSION['user_id']."')
");

if ($insert) {
    echo json_encode(array(
        "status" => "success",
        "id" => mysqli_insert_id($conn),
        "name" => $milestone_name,
		"service"=> $service
    ));
} else {
    echo json_encode(array(
        "status" => "error",
        "message" => mysqli_error($conn)
    ));
}
?>