<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
	visited($_SERVER['REMOTE_ADDR'], 'Assigned Lead', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

	if (isset($_POST['update'])) { //to run PHP script on submit
		if (!empty($_POST['check_list'])) {

			// Loop to store and display values of individual checked checkbox.
			$i = 0;
			//echo "<script>alert ('slect check box ') ;</script>"

			foreach ($_POST['check_list'] as $selected) {
				$query3 = "update lead_info set assign_to='" . mysql_real_escape_string($_POST['s_name']) . "',assign_date='" . date('Y-m-d H:i:s') . "' where sno ='" . $selected . "' and company='" . $_SESSION['company'] . "'";
				//echo $query3;
				$rstrans3 = mysql_query($query3, $db) or die(mysql_error($db));
			}
			echo "<script>alert('Lead Assigned Successfully');</script>";
			echo "<script>history.back();</script>";
		} else {
			echo "<script>alert('Please select atleast one lead to assign.');</script>";
			echo "<script>history.back();</script>";
		}
	}
}

?>