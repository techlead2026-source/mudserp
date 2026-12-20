<?php
include_once('chklogin.php');

$company = mysqli_real_escape_string($conn, $_POST['company']);
$rowid   = (int)$_POST['rowid'];

$qry = "UPDATE employee
        SET company_name = '$company',company_updated_by = '".$_SESSION['user_id']."'
        WHERE sno = '$rowid'";

if(mysqli_query($conn, $qry))
{
    echo "1";
}
else
{
    echo "0";
}
?>