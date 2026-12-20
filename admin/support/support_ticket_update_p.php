<?php
	include_once('chklogin.php');
		
		$tkt_id=$_POST['id'];
		$status=$_POST['ticket_status'];
		$level=$_POST['ticket_priority'];

		$sql_upd = "update support_tktdetails set status = '$status', level = '$level' where tkt_id = '$tkt_id'";

		$result = mysqli_query($conn, $sql_upd);

		if($result)
		{

			//$result = $conn->query($sql);
			echo "<script>alert('DO YOU WANT TO UPDATE RECORDS?');window.location='../support/edit_ticket.php?id=".$tkt_id."';</script>";
		}
		else
		{
			echo "Updated not completed.".mysqli_error(die($conn));
		}
	
	
?>