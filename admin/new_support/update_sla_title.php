<?php
include_once('chklogin.php');

$id  = (int)$_POST['id'];
$sla_title = trim(mysqli_real_escape_string($db,$_POST['sla_title']));

// Duplicate Check
$qry = mysqli_query($db,"
SELECT id
FROM tbl_sla_title
WHERE LOWER(title)=LOWER('$sla_title')
AND company_id='".$_SESSION['company_id']."'
AND id<>'$id'
LIMIT 1
");

if(mysqli_num_rows($qry)>0){
    echo "This SLA Title already exists.";
    exit;
}

mysqli_query($db,"
UPDATE tbl_sla_title
SET title='$sla_title'
WHERE id='$id'
AND company_id='".$_SESSION['company_id']."'
LIMIT 1
");

echo "1";
?>