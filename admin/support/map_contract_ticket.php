<?php
include_once('../../config.php');



				
function fetchAMCValue($customer_name, $tkt_id, $sub_ticket,$script_id) {
    global $conn;
    $amc_value = '';
	$amc_id='';
	 $milestones = []; 
     $tkt_text_val = trim(preg_replace("/[0-9]/", "", $tkt_id));
    if ($tkt_text_val) { 
		$query = "SELECT sno,receivable_amt FROM contract WHERE distributor = '$customer_name' AND sub_contract REGEXP '$tkt_text_val' AND company = '" . $_SESSION['company'] . "' ORDER BY sno DESC LIMIT 1";
        $result = mysqli_query($conn,$query);
        $row = mysqli_fetch_assoc($result);
        $amc_value = $row ? $row['receivable_amt'] : '';
        $amc_sno = $row ? $row['sno'] : '';
    }
    if ($row) {
		echo "<br>"; 
        echo $qry_milestone = "UPDATE contract SET ticket_id = '$tkt_id', script_id = '$script_id' WHERE sno = '$amc_sno'";
						  
				
        $rowre_milestone = mysqli_query($conn, $qry_milestone);
        
         
    }
    
}


$qrytrans="select * from support_tktdetails order by tkt_id DESC ";
$rstrans = mysqli_query($conn, $qrytrans) or die (mysqli_error($conn));   

while ($row = mysqli_fetch_array($rstrans))
{
	$qry_name = "select name, userid from customer where email='".$row['cust_id']."' AND company_id = '527'";
	$rs_name = mysqli_query($conn, $qry_name);
	$row_name = mysqli_fetch_array($rs_name);
	
	if ($row['sub_ticket']) {
		if ($row['sub_ticket'] == ' A') {
			$tkt_id = $row['tkt_id'].$row['sub_ticket'];
		}else{
			$tkt_id = $row['sub_ticket'];
		}
	}else{
		$tkt_id = $row['tkt_id'];
	}

	$customer_name = $row_name['name'];
	$datass = fetchAMCValue($customer_name, $tkt_id, '',$row['script_id']);
	print_r($datass);
}