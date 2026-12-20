<?php
	include_once('chklogin.php');
		if($_GET['id'])
		{
			$id=$_GET['id'];
		    $id = mysqli_escape_string($conn, $id);
		}
		
			visited(
				$_SERVER["REMOTE_ADDR"],
				"Deleted:Service Desk ticket id $id deleted",
				$_SERVER["REQUEST_URI"],
				$_SERVER["HTTP_REFERER"]
			);
	
	
$del = "DELETE from support_tktdetails where tkt_id = '$id'";

$result = mysqli_query($conn, $del);
	$dell = "DELETE from stage_master_status where cust_id = '$id'";
$result = mysqli_query($conn, $dell);

	/*if (isset($_GET['id']))
	{
		
		$sql_del = "delete from support_tktdetails where tkt_id=".$_GET['delete_id'];
		
		mysqli_query($conn, $sql_del);
		header("Location:list_ticket.php?p=1");
	}*/

?>