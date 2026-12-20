<?php
include_once('chklogin.php');

if (isset($_POST['value'], $_POST['sno'])) {
    $value = mysqli_real_escape_string($conn, $_POST['value']);
    $sno    = (int)$_POST['sno'];
    $key    = $_POST['key'];

    $sql = "UPDATE bank_trans_with_ticket2 
            SET $key = '$value' 
            WHERE sno = $sno";

    if (mysqli_query($conn, $sql)) {
        echo "success";
    } else {
        echo "error: " . mysqli_error($conn);
    }
}
?>
