<?php 

include "chklogin.php";

$qry_delete = "delete from tbl_wave_off where id = '".$_GET['id']."'";
mysqli_query($conn,$qry_delete);
echo "<script>alert('Records Deleted Successfully');window.location.href='wave_off_view.php?p=1';</script>";
?>