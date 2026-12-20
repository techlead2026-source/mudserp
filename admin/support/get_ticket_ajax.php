<?php
include_once('chklogin.php');
if ($val == 1) {
	$customer_sno = $_POST['customer_sno'];
	$company = $_SESSION['company'];
	$company_id = $_SESSION['company_id'];

	$query1 = "SELECT email FROM customer WHERE sno = '$customer_sno' AND company='$company'";
	$result1 = mysqli_query($conn, $query1);
	$row1 = mysqli_fetch_assoc($result1);
	$customer_email = $row1['email']; 
	 
	$query = "SELECT tkt_id,sub_ticket FROM support_tktdetails WHERE cust_id = '$customer_email' AND company_id='$company_id'";
	$result = mysqli_query($conn, $query);
	$ticket = '<option value="">Select Ticket</option> ';
	if (mysqli_num_rows($result) > 0) {
		while ($row = mysqli_fetch_assoc($result)) {	 
		$ticket_id = $row['tkt_id'];
			if($row['sub_ticket']){
				if ($row['sub_ticket'] == ' A') {
					$tkt_id = $row['tkt_id'].$row['sub_ticket'];
				}else{
					$tkt_id = $row['sub_ticket'];
				}
			}else{
				$tkt_id = $row['tkt_id'];
			}
			
			if(isset($_POST['select_ticket_id']) && $_POST['select_ticket_id'] == $ticket_id){
				$ss = 'selected';
			}else{
				$ss = "";
			}
			
			$ticket .= "<option $ss value='$ticket_id'>$tkt_id</option>";
		}
	}
	echo $ticket; 
}