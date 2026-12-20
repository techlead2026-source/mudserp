<?php
include_once('chklogin.php');

if(isset($_POST['leave_shift']) && isset($_POST['sno'])){

    $leave_shift = mysqli_real_escape_string($conn, $_POST['leave_shift']);
    $sno = mysqli_real_escape_string($conn, $_POST['sno']);

    $query = "UPDATE request_leave 
              SET leave_shift = '$leave_shift' 
              WHERE id = '$sno'";

    if(mysqli_query($conn,$query)){
        echo "Updated Successfully";
    }else{
        echo "Error";
    }
}
?>