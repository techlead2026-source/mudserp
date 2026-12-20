<?php
	include_once('chklogin.php');
		if($_GET['id'])
		{
			$id=$_GET['id'];
			$next_follow_up_date=$_GET['next_follow_up_date'];
		    $id = mysqli_escape_string($conn, $id);
		}
		// $next_follow_up_date = date("d-m-Y", strtotime($next_follow_up_date));

$qry_name = "select * from support_tktdetails where tkt_id = '".$id."' ";
  $rs_name = mysqli_query($conn, $qry_name);
  $row_name = mysqli_fetch_array($rs_name);

$del = "Update support_tktdetails set   prev_follow_up_date = '".$row_name['next_follow_up_date']."' , next_follow_up_date = '".$next_follow_up_date."'  where tkt_id = '".$id."'  ";

echo $del;
$result = mysqli_query($conn, $del);


$del11 = "Insert into  stage_status_log set   last_update = '".$row_name['next_follow_up_date']."' , next_follow_date = '".$next_follow_up_date."',ticket_id = '".$id."',created_by = '".$_SESSION['user']."'    ";

// echo $del;
$result = mysqli_query($conn, $del11);

?>