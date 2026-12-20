<?php
include_once('chklogin.php');

$id = $_GET['id'];


$qry = "Delete from master_stage_mapping WHERE id = '".$id."'";

mysql_query($qry) or die(mysql_error());

  echo "<script>
            alert('Deleted Successfully');
            window.location.href='master_stage_mapping.php?p=1';
          </script>";
?>