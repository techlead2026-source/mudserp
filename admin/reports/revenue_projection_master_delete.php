<?php
include_once('chklogin.php');

if ($val == 1) {

    $id = (int)$_POST['id'];
    $company_id = (int)$_SESSION['company_id'];

    $qry = "DELETE FROM revenue_projection_master
            WHERE id='$id'
            AND company_id='$company_id'";

    $rs = mysqli_query($conn, $qry) or die(mysqli_error($conn));
}
?>