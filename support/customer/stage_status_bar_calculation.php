<?php
	include_once('chklogin.php');
		

			$ticket_id=$_GET['ticket_id'];
			$stage=$_GET['stage'];

$query = "select * from stage_status_log where ticket_id = '".$ticket_id."' and stage_number = '".$stage."' ";

$result = mysqli_query($conn, $query);

	$DATA = "";	
	while($resul = mysqli_fetch_assoc($result)){

		// $data[$resul['last_status']] =  10;

		$data[] = [$resul['last_status'],10];

}

// $data1 = [];
	$data1 = array(['chart','abc']);

foreach ($data as $key => $value) {
	
	$data1[] =  array($value[0],$value[1]);
}

// echo $data1;
print_r(json_encode($data1));
	/*if (isset($_GET['id']))
	{
		
		$sql_del = "delete from support_tktdetails where tkt_id=".$_GET['delete_id'];
		
		mysqli_query($conn, $sql_del);
		header("Location:list_ticket.php?p=1");
	}*/

?>