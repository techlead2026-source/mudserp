<?php 
include_once('chklogin.php');

$qry_dlt = "delete from emp_on_duty where id ='".$_GET['id']."'";
mysql_query($qry_dlt,$db);
echo "<script>alert('row deleted successfully');window.location.href='apply_on.php?p=1;';</script>";

?>