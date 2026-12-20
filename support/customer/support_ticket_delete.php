<?php
	include_once('chklogin.php');
		
		if($_GET['id'])
		{
			$id=$_GET['id'];
		    $id = mysqli_escape_string($conn, $id);
		}
$del = "DELETE from support_tktdetails where tkt_id = '$id'";

$result = mysqli_query($conn, $del);
	
	/*if (isset($_GET['id']))
	{
		
		$sql_del = "delete from support_tktdetails where tkt_id=".$_GET['delete_id'];
		
		mysqli_query($conn, $sql_del);
		header("Location:list_ticket.php?p=1");
	}*/

?>