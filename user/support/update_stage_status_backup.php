
<?php
include_once('chklogin.php');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);  


if(isset($_POST['action']) && $_POST['action'] == 'corresponding_address_change')
{
    $ticket_id = $_POST['ticket_id'];
    $old_address = trim($_POST['old_address']);
    $new_address = trim($_POST['new_address']);
	
	if($old_address != $new_address)
    {
        $date = date("Y-m-d h:i:sa");
		   $comment = "Corresponding Address changed from '".$old_address."' to '".$new_address."'";

        $qry_update = "INSERT INTO stage_status_log SET
                        ticket_id = '".$ticket_id."',
                        cruent_updated = '".$date."',
                        created_by = '".$_SESSION['user_id']."',
						comment = '".mysql_real_escape_string($comment)."',
                        corresponding_address_old = '".mysql_real_escape_string($old_address)."',
                        corresponding_address_new = '".mysql_real_escape_string($new_address)."'";

        $exe_update = $conn->query($qry_update);
	}
}

if (isset($_POST['data'])) {
	$custom_data = $_POST['data'];
	$ticket_id = $_POST['ticket_id'];
	$stage = "stage".$_POST['stage'];

	if ($_POST['stage'] == 8) {
		
		$qry_update="update support_tktdetails set add_by='".$custom_data."' where tkt_id ='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";

		$exe_update=$conn->query($qry_update);
		json_encode(array('succes'=>$qry_update,'uom'=>''));

	}
	
	
	$comment = $_POST['data'];
	$date_of_del_new= $_POST['Date_of_del'];

	$cor= $_POST['cor'];
	$pod= $_POST['pod'];

	// $qrycat="select * from stage_status_log where created_by='".$_SESSION['user_id']."' and ticket_id = '".$ticket_id."' order by id DESC limit 0,1";
	
	$qrycat = "
		SELECT *
		FROM stage_status_log
		WHERE ticket_id = '" . (int)$ticket_id . "' 
		  AND stage_number = '".$_POST["stage"]."'
		  AND cruent_status IS NOT NULL
		  AND TRIM(cruent_status) != ''
		ORDER BY id DESC
		LIMIT 1
	";
	
	
	$rscat = mysql_query($qrycat) or die (mysql_error($db));
	$row_cat = mysql_fetch_assoc($rscat);

	
    if (!empty($row_cat["new_del_date"])) {
        $new_del_date = $row_cat["new_del_date"];
    } else {
        $new_del_date = "0000-00-00";
    }
    if (!empty($_POST["Date_of_del"])) {
        $date_of_del_new = $_POST["Date_of_del"];
    } else {
        $date_of_del_new = "0000-00-00";
    }
	 
	if(empty($row_cat) || $row_cat["cruent_status"] == '' ){
		$row_cat["cruent_status"] = 'NA';
	}

	
	$date = date("Y-m-d h:i:sa");
	$qry_update="Insert INTO stage_status_log set stage_number = '".$_POST['stage']."',last_status='".$row_cat['cruent_status']."', cruent_status ='".$comment."' ,cruent_updated = '".$date."', ticket_id='".$ticket_id."' ,old_del_date='".$row_cat['new_del_date']."',new_del_date='".$date_of_del_new."',courier_outward_rta='".$cor."',pod='".$pod."',created_by='".$_SESSION['user_id']."'";
	$exe_update=$conn->query($qry_update);
	
	json_encode(array('succes'=>$qry_update,'uom'=>''));
	
	// header('Location: stage_status_log.php?id='.$ticket_id);



	$qrycat="select * from stage_master_status where company_id='".$_SESSION['company_id']."' and cust_id = '".$ticket_id."'";
	$rscat = mysql_query($qrycat) or die (mysql_error($db));
	$row_cat = mysql_fetch_assoc($rscat);
	if ($row_cat) {
		$qry_update="update stage_master_status set ".$stage."='".$custom_data."' where cust_id='".$ticket_id."' and company_id='".$_SESSION['company_id']."'";

		$exe_update=$conn->query($qry_update);

	}else{
		$qry_update="Insert INTO stage_master_status set   ".$stage."='".$custom_data."' , cust_id='".$ticket_id."' , company_id='".$_SESSION['company_id']."'";

		$exe_update=$conn->query($qry_update);

	}


	if ($_POST['stage'] == 6 and $custom_data == "APPROVED" ) {
		include_once('email_triger_stage_6_approved.php?ticket_id='.$ticket_id);
	}




	json_encode(array('succes'=>$exe_update,'uom'=>''));


}
?>

