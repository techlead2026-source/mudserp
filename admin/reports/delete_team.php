<?php 
require_once('../config.php');

$qry_dlt = "delete from team_management where id ='".$_GET['id']."'";
mysqli_query($conn,$qry_dlt);
echo "<script>alert('deleted Successfuly');window.location.href='user_list.php?p=1';</script>"; 

?>