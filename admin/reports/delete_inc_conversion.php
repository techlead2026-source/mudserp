<?php 

include "chklogin.php";

$qry_delete = "delete from tbl_incentive_master where emp_id = '".$_GET['emp_id']."' and month = '".$_GET['month']."' and year =  '".$_GET['year']."'";
mysqli_query($conn,$qry_delete);
echo "<script>alert('Records Deleted Successfully');window.location.href='incentive_conversion.php?p=1';</script>";
?>