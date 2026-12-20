<?php
	include_once('chklogin.php');
		if($_GET['id'])
		{
			$id=$_GET['id'];
			$next_follow_up_date=$_GET['next_follow_up_date'];
			$date = new DateTime($next_follow_up_date);
			$date->modify('+15 days');
			$next_follow_up_date_plus_day = $date->format('Y-m-d');
		    $id = mysqli_escape_string($conn, $id);
		}
		// $next_follow_up_date = date("d-m-Y", strtotime($next_follow_up_date));

$qry_name = "select * from support_tktdetails where tkt_id = '".$id."' ";
  $rs_name = mysqli_query($conn, $qry_name);
  $row_name = mysqli_fetch_array($rs_name);

$del = "Update support_tktdetails set   prev_follow_up_date = '".$next_follow_up_date."' , next_follow_up_date = '".$next_follow_up_date_plus_day."'  where tkt_id = '".$id."'  ";

// echo $del;
$result = mysqli_query($conn, $del);


$del11 = "Insert into  stage_status_log set   last_update = '".$row_name['next_follow_up_date']."' , next_follow_date = '".$next_follow_up_date."',ticket_id = '".$id."',created_by = '".$_SESSION['user']."'    ";

// echo $del;
$result = mysqli_query($conn, $del11);

	/*if (isset($_GET['id']))
	{
		
		$sql_del = "delete from support_tktdetails where tkt_id=".$_GET['delete_id'];
		
		mysqli_query($conn, $sql_del);
		header("Location:list_ticket.php?p=1");
	}*/

?>