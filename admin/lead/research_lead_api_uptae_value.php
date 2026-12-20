<!DOCTYPE html>
<?php
include_once '../../config.php';


	$query11 = "Update lead_info SET dealsize = '".$_REQUEST['valuation_result']."' where sno  = '".$_REQUEST['last_id']."' ";

	$rstrans = $conn->query($query11);
                    
	die;
?>
