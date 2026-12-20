<?php

include_once('chklogin.php');

$allowed_tables = array(
    'stage1_document',
    'stage2_document',
    'stage3_document',
    'stage4_document',
    'stage5_document'
);

$table = $_POST['table'];

if(!in_array($table,$allowed_tables)){
    die('Invalid Table');
}
$id = (int)$_POST['id'];
$document_name = mysql_real_escape_string(trim($_POST['document_name']));

$qry = "UPDATE $table
        SET document_name='$document_name'
        WHERE id='$id'";
mysql_query($qry);
echo "Updated Successfully";
?>