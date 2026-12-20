<?php 
require_once('../config.php');

$qry_dlt = "delete from team_incentive where id ='".$_GET['id']."'";
mysqli_query($conn,$qry_dlt);
echo "<script>alert('deleted Successfuly');window.location.href='team_incentive.php?p=1';</script>"; 

?>