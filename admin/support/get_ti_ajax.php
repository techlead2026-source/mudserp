<?php
include_once('chklogin.php');
if ($val == 1) {
	$customer_sno = $_POST['customer_sno'];

	$script = '<option value="">Select TI</option> ';
	
	$query 	= "SELECT name FROM customer WHERE sno = '$customer_sno' ";
	$result = mysqli_query($conn, $query);
	$row 	= mysqli_fetch_assoc($result);
	$customer_name = $row['name'];
	
	if(!empty($row)){
		echo $query1 = "
				SELECT 
					sp.sno,
					sp.ticket_id,
					sp.milestone_stage,
					sp.amt,
					ps.invoice
				FROM sales_pre sp
				LEFT JOIN sales ps
					ON sp.maxid = ps.maxid
				WHERE sp.customer = '$customer_name'
				  AND sp.ticket_id IS NOT NULL
				  AND sp.ticket_id != ''
				";
		$result1 = mysqli_query($conn, $query1);
		if (mysqli_num_rows($result1) > 0) {
			while ($row1 = mysqli_fetch_assoc($result1)) {

				$sno             = $row1['sno'];
				$ticket_id       = $row1['ticket_id'];
				$milestone_stage = $row1['milestone_stage'];
				$amt             = $row1['amt'];
				$invoice         = $row1['invoice'];

				$ss = (isset($_POST['select_ti_id']) && $_POST['select_ti_id'] == $sno) ? 'selected' : '';

				$script .= "<option $ss value='$sno'>$invoice [$ticket_id] [$milestone_stage] [$amt] </option>";
			}
		}
	}
	echo $script; 
}