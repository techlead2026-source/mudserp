<?php
include "chklogin.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"])) {
    $taskId = intval($_POST["id"]);
    
    $query = "DELETE FROM checklist_tasks WHERE id = '$taskId'";
    if (mysqli_query($db, $query)) {
        echo "success"; 
    } else {
        echo "error";
    }
}
?>
