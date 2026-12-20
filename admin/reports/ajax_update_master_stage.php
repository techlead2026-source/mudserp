<?php
include_once('chklogin.php');

$id = $_POST['id'];
$stage_name = mysql_real_escape_string($_POST['stage_name']);

$qry = "UPDATE master_stage_mapping 
        SET stage_name = '".$stage_name."' 
        WHERE id = '".$id."'";

mysql_query($qry) or die(mysql_error());

echo "Updated Successfully";
?>