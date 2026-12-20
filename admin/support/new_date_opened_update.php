<?php
	include_once('chklogin.php');
		if($_GET['id'])
		{
			$id=$_GET['id'];
			$new_date_opened = $_GET['new_date_opened'];
		    $id = mysqli_escape_string($conn, $id);
		}
		
$qry_name = "select * from support_tktdetails where tkt_id = '".$id."' ";
  $rs_name = mysqli_query($conn, $qry_name);
  $row_name = mysqli_fetch_array($rs_name);

$del = "Update support_tktdetails set date = '".$new_date_opened."' where tkt_id = '".$id."'";

echo $del;
$result = mysqli_query($conn, $del);



?>