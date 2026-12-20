<?php
include_once('chklogin.php');
if ($val == 1) {
	$customer_sno = $_POST['customer_sno'];
	$ticket_id    = isset($_POST['ticket_id']) ? $_POST['ticket_id'] : '';

	if (!empty($ticket_id)) {

		$query = "SELECT av.sno,
						 av.name_of_script,
						 av.shares,
						 std.script_id
				  FROM agreement_variable av
				   JOIN support_tktdetails std
						 ON std.script_id = av.sno
						AND std.tkt_id = '$ticket_id'
				  WHERE av.cust_id = '$customer_sno'";

	} else {
		
		$query = "SELECT sno,name_of_script,shares FROM agreement_variable WHERE cust_id = '$customer_sno' ";
	}
	$result = mysqli_query($conn, $query);
	$script = '<option value="">Select Script</option> ';
	if (mysqli_num_rows($result) > 0) {
		while ($row = mysqli_fetch_assoc($result)) {	 
		$sno = $row['sno'];
		$name_of_script = $row['name_of_script'];
		$shares = $row['shares'];
			if(isset($_POST['select_script_id']) && $_POST['select_script_id'] == $sno){
				$ss = 'selected';
			}else{
				$ss = "";
			}
			$script .= "<option  $ss value='$sno'>$name_of_script [$shares]</option>"; 
		}
	}
	echo $script; 
}