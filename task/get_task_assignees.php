<?php
include_once('chklogin.php');

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$task_id = $_GET['task_id'];

$q = mysqli_query($conn, "
    SELECT u.name, u.display_username
    FROM user u 
    INNER JOIN task_content ta 
        ON FIND_IN_SET(u.sno, ta.emp_id) > 0
    WHERE ta.sno = '$task_id'
");

$users = [];
while($row = mysqli_fetch_assoc($q)){
    $users[] = $row;
}

echo json_encode($users);
