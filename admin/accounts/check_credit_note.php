<?php
include_once('chklogin.php');

if(isset($_POST['credit_not_no'])){
    $cn_no = mysqli_real_escape_string($conn, $_POST['credit_not_no']);

    $query = "SELECT * FROM credit_not WHERE credit_not_no = '$cn_no'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){
        echo "exists";
    } else {
        echo "not_exists";
    }
}
?>