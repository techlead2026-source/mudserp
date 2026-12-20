

<?php

include_once('../config.php');
  
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
  
   
  
$aaa="where company_id='527'";  
// $aaa .= "and tkt_id like '35542'"; 
 $qrytrans="select * from support_tktdetails $aaa order by tkt_id DESC "; 
$rstrans = mysqli_query($conn, $qrytrans) or die (mysqli_error($conn));

while ($row = mysqli_fetch_array($rstrans)){
	
	$qry_milestone1 = "SELECT milestone_date, milestone_stage, milestone_amount FROM stage_milestone WHERE agreement_id = '" . $row['script_id'] . "'";
	$rowre_milestone = mysqli_query($conn, $qry_milestone1);   

	// Reset the milestones array for each agreement_id
	$milestones123 = [];
	while ($milestone_data = mysqli_fetch_assoc($rowre_milestone)) {
		$milestones123[] = [
			'milestone_date1' => $milestone_data['milestone_date'],
			'milestone_stage1' => $milestone_data['milestone_stage'],
			'milestone_amount1' => $milestone_data['milestone_amount'],
		];
	}
	
	$ticket_id = $row['tkt_id'];
	
	if ($row['sub_ticket']) {
		if ($row['sub_ticket'] == ' A') {
			$tkt_id = $row['tkt_id'].$row['sub_ticket'];
		}else{
			$tkt_id = $row['sub_ticket'];
		}
	}else{
		$tkt_id = $row['tkt_id'];
	}
	
	$date_opened = date('Y-m-d',strtotime($row['date']));
	$cust_email = $row['cust_id'];
	$stage_no = 3;
	
	$stage_master_status = getcurrentstatus($ticket_id, $cust_email);
	// $stage_master_status['stage3'];
	$total_received = getTotalReceivedAmount($tkt_id); 
	if($total_received < 9000 && $date_opened >= '2025-01-01' && $stage_master_status['stage3'] != 'HOLD FOR PAYMENT'){
		// update_stage2($ticket_id ,3);
		
		//Added on 04-12-2026 for do not update on reversed status
		$stamp_paper_ticket_id = mysqli_real_escape_string($conn, $ticket_id);
		$stamp_paper_reversal = mysqli_query($conn, "
			SELECT 1
			FROM stage_status_log
			WHERE ticket_id = '$stamp_paper_ticket_id'
			  AND stage_number = 3
			  AND cruent_status = 'HOLD FOR STAMP PAPER'
			  AND status_type = '1'
			LIMIT 1
		");

		if ($stamp_paper_reversal !== false && mysqli_num_rows($stamp_paper_reversal) === 0) {
			update_stage2($ticket_id ,3);
		}
		//Added on 04-12-2026 for do not update on reversed status
	}
	
	elseif(
    $total_received >= 9000 &&
    $stage_master_status['stage3'] == 'HOLD FOR STAMP PAPER'
){
	$cruent_updated = date("Y-m-d h:i:sa");
    mysqli_query($conn,"
        UPDATE stage_master_status
        SET stage3='MILESTONE RECEIVED'
        WHERE cust_id='$ticket_id'
        AND company_id='527'
    ");

    mysqli_query($conn,"
        INSERT INTO stage_status_log
        SET
            stage_number='3',
            last_status='HOLD FOR STAMP PAPER',
            cruent_status='MILESTONE RECEIVED',
            cruent_updated='$cruent_updated',
            ticket_id='$ticket_id',
            created_by='ACCOUNTS TEAM'
    ");
}
	
		$milestone_amt_due = 0;
		$milestone_not_due = 0;
		$total_milestone = 0;
		$milestone_received = 0;
		$milestone_not_received = 0;
		$original_date = $row['date']; // e.g. "2025-08-13"
		$after_30days = date('Y-m-d', strtotime($original_date . ' +30 days'));
		$after_60days = date('Y-m-d', strtotime($original_date . ' +60 days'));
		$after_90days = date('Y-m-d', strtotime($original_date . ' +90 days'));
		$after_120days = date('Y-m-d', strtotime($original_date . ' +120 days'));
		$after_150days = date('Y-m-d', strtotime($original_date . ' +150 days'));
		$after_180days = date('Y-m-d', strtotime($original_date . ' +180 days'));
		foreach ($milestones123 as $milestone): 
			$total_milestone += $milestone['milestone_amount1'];
			
		
			$isr_received = $rta_received = $srn_filing_received = $srn_approved_received = $after_30days_received = $after_60days_received = $after_90days_received = $after_120days_received = $after_150days_received = $after_180days_received = 0;
		
			
		if($milestone['milestone_stage1'] == 'ISR Forms'){
			
			$milestone_amt_due = $milestone_not_due = $total_milestone = $milestone_received = $milestone_not_received = $amt_due = $settlement_amt = 0;

			$qry_stage_log="SELECT * FROM stage_status_log WHERE status_type = '0' AND stage_number = 2 AND 
			ticket_id = '$ticket_id' AND 
			(cruent_status = 'CUSTOMER PENDING' OR cruent_status = 'CP (7 Days)' 
			OR cruent_status = 'CP (15 Days)' OR 
			cruent_status = 'CP (30 Days)' OR cruent_status = 'CP (60 Days)' )";
			$rs_stage_log = mysqli_query($conn, $qry_stage_log) or die (mysqli_error($conn));
			$row_stage_log = mysqli_fetch_assoc($rs_stage_log);
			
			$settlement_amt = getSettlementAmount($tkt_id, 'ISR Forms'); 
			$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amt ;
		
			if(!empty($row_stage_log) ){
				$milestone_amt_due = $milestone['milestone_amount1'];
			}else{
				$milestone_not_due += $milestone['milestone_amount1'];
			} 
			echo 'MILESTONE Due ='.$milestone_amt_due;
			echo "<br>";
			//======= milestone received or not (merged) ==============//
				echo 'MILESTONE received ='.$isr_received = getMilestoneReceivedAmount($tkt_id, 'ISR Forms'); 
				$milestone_received += $isr_received;
			echo "<br>";

			//=======milestone  received or not end==============//
			$amt_due = $milestone_amt_due - $isr_received;
			if($amt_due > 1000){
				update_stage($ticket_id ,2);
				echo $tkt_id.' -> '.$amt_due.' = ';
				echo "Stage 2 will update to Hold For Payment"; 
				echo "<br>";
				// exit;
			}else{
				update_stage_received($ticket_id ,2);
				echo "Stage 2 will update to MILESTONE RECEIVED"; 
				echo "<br>";
			}
			
		}else if($milestone['milestone_stage1'] == 'RTA Confirmation'){
			
			$milestone_amt_due = $milestone_not_due = $total_milestone = $milestone_received = $milestone_not_received = $amt_due = $settlement_amt = 0;

			echo $qry_stage_log="SELECT * FROM stage_status_log WHERE status_type = '0' AND stage_number = 2 AND ticket_id = '$ticket_id' AND (cruent_status = 'DONE' )";
			echo "<br>";
			$rs_stage_log = mysqli_query($conn, $qry_stage_log) or die (mysqli_error($conn));
			$row_stage_log = mysqli_fetch_assoc($rs_stage_log);
				$settlement_amt = getSettlementAmount($tkt_id, 'RTA Confirmation'); 
			$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amt ;
			
			if(!empty($row_stage_log) ){
				$milestone_amt_due = $milestone['milestone_amount1'];
			}else{
				$milestone_not_due += $milestone['milestone_amount1'];
			}
			
			//=======milestone received or not start==============//
				$rta_received = getMilestoneReceivedAmount($tkt_id, 'RTA Confirmation'); 
				$milestone_received += $rta_received;
			//=======milestone split received or not end==============//
			
			$amt_due = $milestone_amt_due - $rta_received ;
			echo " milestone_amt_due $milestone_amt_due";  
			if($amt_due > 1000){
				update_stage($ticket_id ,3);
				echo $tkt_id.' -> '.$milestone_amt_due.' = ';
				echo "Stage 3 will update to Hold For Payment"; 
				echo "<br>";
			}else{
				update_stage_received($ticket_id ,3);
				echo "Stage 3 will update to MILESTONE RECEIVED"; 
				echo "<br>";
			}
			 
		}else if($milestone['milestone_stage1'] == 'SRN Filing'){ 
			
			$milestone_amt_due = $milestone_not_due = $total_milestone = $milestone_received = $milestone_not_received = $amt_due = $settlement_amt = 0;

			$qry_stage_log="SELECT * FROM stage_status_log WHERE status_type = '0' AND stage_number = 2 AND ticket_id = '$ticket_id' AND (cruent_status = 'VR PENDING')";
			$rs_stage_log = mysqli_query($conn, $qry_stage_log) or die (mysqli_error($conn));
			$row_stage_log = mysqli_fetch_assoc($rs_stage_log);
			
				$settlement_amt = getSettlementAmount($tkt_id, 'SRN Filing'); 
			$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amt ;
			
			
			if(!empty($row_stage_log) ){
				$milestone_amt_due = $milestone['milestone_amount1'];
			}else{
				$milestone_not_due += $milestone['milestone_amount1'];
			}
			
			//=======milestone received or not start==============//
				$srn_filing_received = getMilestoneReceivedAmount($tkt_id, 'SRN Filing'); 
				$milestone_received += $srn_filing_received;
			//=======milestone split received or not end==============// 
			
			$amt_due = $milestone_amt_due - $srn_filing_received ;
			
			if($amt_due > 1000){
				update_stage($ticket_id ,5);
				echo $tkt_id.' -> '.$milestone_amt_due.' = ';
				echo "Stage 5 will update to Hold For Payment"; 
				echo "<br>";
			}else{
				update_stage_received($ticket_id ,5);
				echo "Stage 5 will update to MILESTONE RECEIVED"; 
				echo "<br>";
			}
			
		}else if($milestone['milestone_stage1'] == 'Within 30 Days'){
			
			$milestone_amt_due = $milestone_not_due = $total_milestone = $milestone_received = $milestone_not_received = $amt_due = $settlement_amt = 0;
			
				$settlement_amt = getSettlementAmount($tkt_id, 'Within 30 Days'); 
			$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amt ;
			
			if(date('Y-m-d') > $after_30days){
				$milestone_amt_due = $milestone['milestone_amount1'];
			}else{
				$milestone_not_due += $milestone['milestone_amount1'];
			}
			
			
			//=======milestone received or not start==============//
				$after_30days_received = getMilestoneReceivedAmount($tkt_id, 'Within 30 Days'); 
				$milestone_received += $after_30days_received;
			//=======milestone split received or not end==============//
			
			$amt_due = $milestone_amt_due - $after_30days_received  ;
				if($amt_due > 1000){
					update_stage($ticket_id ,2);
					echo $tkt_id.' -> '.$milestone_amt_due.' = ';
					echo "Stage 2 will update to Hold For Payment"; 
					echo "<br>";
				}else{
					update_stage_received($ticket_id ,2);
					echo "Stage 2 will update to MILESTONE RECEIVED"; 
					echo "<br>";
				}
			
		}else if($milestone['milestone_stage1'] == 'Within 60 Days'){
			
			$milestone_amt_due = $milestone_not_due = $total_milestone = $milestone_received = $milestone_not_received = $amt_due = $settlement_amt = 0;
			
				$settlement_amt = getSettlementAmount($tkt_id, 'Within 60 Days'); 
			$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amt ;
			
			if(date('Y-m-d') > $after_60days){
				$milestone_amt_due = $milestone['milestone_amount1'];
			}else{
				$milestone_not_due += $milestone['milestone_amount1'];
			}
			
			
			//=======milestone received or not start==============//
				$after_60days_received = getMilestoneReceivedAmount($tkt_id, 'Within 60 Days'); 
				$milestone_received += $after_60days_received;
			//=======milestone split received or not end==============//
			
			$amt_due = $milestone_amt_due - $after_60days_received ;
			
				if($amt_due > 1000){
					update_stage($ticket_id ,2);
					echo $tkt_id.' -> '.$milestone_amt_due.' = ';
					echo "Stage 2 will update to Hold For Payment"; 
					echo "<br>";
				}else{
					update_stage_received($ticket_id ,2);
					echo "Stage 2 will update to MILESTONE RECEIVED"; 
					echo "<br>";
				}
			
		}else if($milestone['milestone_stage1'] == 'Within 90 Days'){ 
			
			$milestone_amt_due = $milestone_not_due = $total_milestone = $milestone_received = $milestone_not_received = $amt_due = $settlement_amt = 0;
			
				$settlement_amt = getSettlementAmount($tkt_id, 'Within 90 Days'); 
			$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amt ;
			
			 if(date('Y-m-d') > $after_90days){
				$milestone_amt_due = $milestone['milestone_amount1'];
			}else{
				$milestone_not_due += $milestone['milestone_amount1'];
			}
			
			
			//=======milestone received or not start==============//
				$after_90days_received = getMilestoneReceivedAmount($tkt_id, 'Within 90 Days'); 
				$milestone_received += $after_90days_received;
			//=======milestone split received or not end==============//
			
			$amt_due = $milestone_amt_due - $after_90days_received;
		
			if($amt_due > 1000){
				update_stage($ticket_id ,3);
				echo $tkt_id.' -> '.$milestone_amt_due.' = ';
				echo "Stage 3 will update to Hold For Payment"; 
				echo "<br>";
			}else{
				update_stage_received($ticket_id ,3);
				echo "Stage 3 will update to MILESTONE RECEIVED"; 
				echo "<br>";
			}
			
		}else if($milestone['milestone_stage1'] == 'Within 120 Days'){ 
			
			$milestone_amt_due = $milestone_not_due = $total_milestone = $milestone_received = $milestone_not_received = $amt_due = $settlement_amt = 0;
			
				$settlement_amt = getSettlementAmount($tkt_id, 'Within 120 Days'); 
			$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amt ;
			
			 if(date('Y-m-d') > $after_120days){
				$milestone_amt_due = $milestone['milestone_amount1'];
			}else{
				$milestone_not_due += $milestone['milestone_amount1'];
			}
			
			
			//=======milestone received or not start==============//
			
				$after_120days_received = getMilestoneReceivedAmount($tkt_id, 'Within 120 Days'); 
				$milestone_received += $after_120days_received;
			//=======milestone split received or not end==============//
			$amt_due = $milestone_amt_due - $after_120days_received;
			
			if($amt_due > 1000){
				update_stage($ticket_id ,3);
				echo $tkt_id.' -> '.$milestone_amt_due.' = ';
				echo "Stage 3 will update to Hold For Payment"; 
				echo "<br>";
			}else{
				update_stage_received($ticket_id ,3);
				echo "Stage 3 will update to MILESTONE RECEIVED"; 
				echo "<br>";
			} 
			
		}else if($milestone['milestone_stage1'] == 'Within 150 Days'){
			
			$milestone_amt_due = $milestone_not_due = $total_milestone = $milestone_received = $milestone_not_received = $amt_due = $settlement_amt = 0;

				$settlement_amt = getSettlementAmount($tkt_id, 'Within 150 Days'); 
			$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amt ;
			
			 if(date('Y-m-d') > $after_150days){
				$milestone_amt_due = $milestone['milestone_amount1'];
			}else{
				$milestone_not_due += $milestone['milestone_amount1'];
			}
			
			
			//=======milestone received or not start==============//
				$after_150days_received = getMilestoneReceivedAmount($tkt_id, 'Within 150 Days'); 
				$milestone_received += $after_150days_received;
			//=======milestone split received or not end==============//
			
			$amt_due = $milestone_amt_due - $after_150days_received;
			if($amt_due > 1000){
				update_stage($ticket_id ,3);
				echo $tkt_id.' -> '.$milestone_amt_due.' = ';
				echo "Stage 3 will update to Hold For Payment"; 
				echo "<br>";
			}else{
				update_stage_received($ticket_id ,3);
				echo "Stage 3 will update to MILESTONE RECEIVED"; 
				echo "<br>";
			}
			
		}else if($milestone['milestone_stage1'] == 'Within 180 Days'){ 
			
			$milestone_amt_due = $milestone_not_due = $total_milestone = $milestone_received = $milestone_not_received = $amt_due = $settlement_amt = 0;
			 
				$settlement_amt = getSettlementAmount($tkt_id, 'Within 180 Days'); 
			$milestone['milestone_amount1'] = $milestone['milestone_amount1'] - $settlement_amt ; 
			
			 if(date('Y-m-d') > $after_180days){
				$milestone_amt_due = $milestone['milestone_amount1'];
			}else{
				$milestone_not_due += $milestone['milestone_amount1'];
			}
			
			 
			//=======milestone received or not start==============//
				$after_180days_received = getMilestoneReceivedAmount($tkt_id, 'Within 180 Days'); 
				$milestone_received += $after_180days_received;
			//=======milestone split received or not end==============//
			
			$amt_due = $milestone_amt_due - $after_180days_received;
			
			if($amt_due > 1000){
				update_stage($ticket_id ,5); 
				echo $tkt_id.' -> '.$milestone_amt_due.' = ';
				echo "Stage 5 will update to Hold For Payment"; 
				echo "<br>";
			}else{
				update_stage_received($ticket_id ,5);
				echo "Stage 5 will update to MILESTONE RECEIVED"; 
				echo "<br>";
			}
		} 
		 
	endforeach; 
}

function update_stage($ticket_id,$stage_no){
	// return 0; die;
	global $db;
	global $conn;
	
	$custom_data = 'HOLD FOR PAYMENT';
	// $ticket_id = $_POST['ticket_id'];
	
	$stage = "stage".$stage_no;

	
	$comment = 'HOLD FOR PAYMENT';
	
	$qrycat="select * from stage_master_status where company_id='527' and cust_id = '".$ticket_id."' AND ".$stage." = '".$custom_data."'";
	// echo "<br>";
	$rscat = mysql_query($qrycat) or die (mysql_error($db));
	$row_cat1 = mysql_fetch_assoc($rscat);
	 
	if(empty($row_cat1)){
		// print_r($row_cat1);
		// echo "come in condition"; 
		// die; 
			
		// $qrycat="select * from stage_status_log where created_by='ACCOUNTS TEAM' and ticket_id = '".$ticket_id."' order by id DESC limit 0,1";
		$qrycat="select * from stage_status_log where  status_type = '0' AND  ticket_id = '".$ticket_id."' order by id DESC limit 0,1";
		$rscat = mysql_query($qrycat) or die (mysql_error($db));
		$row_cat = mysql_fetch_assoc($rscat); 


		$date = date("Y-m-d h:i:sa");
		$qry_update="Insert INTO stage_status_log set stage_number = '".$stage_no."',last_status='".$row_cat['cruent_status']."', cruent_status ='".$comment."' ,cruent_updated = '".$date."', ticket_id='".$ticket_id."' ,old_del_date='".$row_cat['new_del_date']."',created_by='ACCOUNTS TEAM'";
		$exe_update=$conn->query($qry_update);
		// echo json_encode(array('succes'=>$qry_update,'uom'=>''));



		$qrycat="select * from stage_master_status where company_id='527' and cust_id = '".$ticket_id."'";
		$rscat = mysql_query($qrycat) or die (mysql_error($db));
		$row_cat = mysql_fetch_assoc($rscat);
		if ($row_cat) {
			$qry_update="update stage_master_status set ".$stage."='".$custom_data."' where cust_id='".$ticket_id."' and company_id='527'";

			$exe_update=$conn->query($qry_update);

		}else{
			$qry_update="Insert INTO stage_master_status set   ".$stage."='".$custom_data."' , cust_id='".$ticket_id."' , company_id='527'";

			$exe_update=$conn->query($qry_update);

		}
	} 




	// echo json_encode(array('succes'=>$exe_update,'uom'=>''));


	
} 


function update_stage2($ticket_id,$stage_no){
	// return 0; die;
	global $db;
	global $conn;
	
	$custom_data = 'HOLD FOR STAMP PAPER';
	// $ticket_id = $_POST['ticket_id'];
	
	$stage = "stage".$stage_no;

	
	$comment = 'HOLD FOR STAMP PAPER';
	
	
	/*
|--------------------------------------------------------------------------
| PRIORITY CHECK
|--------------------------------------------------------------------------
| HOLD FOR PAYMENT has higher priority than HOLD FOR STAMP PAPER.
| If current stage is already HOLD FOR PAYMENT,
| do not change it to HOLD FOR STAMP PAPER.
|--------------------------------------------------------------------------
*/

	$qry_priority = "
    SELECT *
    FROM stage_master_status
    WHERE company_id='527'
    AND cust_id='".$ticket_id."'
    AND ".$stage."='HOLD FOR PAYMENT'
    LIMIT 1
";

	$rs_priority = mysqli_query($conn, $qry_priority)
    or die(mysqli_error($conn));

	$row_priority = mysqli_fetch_assoc($rs_priority);

		if(!empty($row_priority)){
			return;
		}
	
	$qrycat="select * from stage_master_status where company_id='527' and cust_id = '".$ticket_id."' AND ".$stage." = '".$custom_data."' ";
	// echo "<br>";
	$rscat = mysql_query($qrycat) or die (mysql_error($db));
	$row_cat1 = mysql_fetch_assoc($rscat);
	 
	if(empty($row_cat1)){
		
		// $qrycat="select * from stage_status_log where created_by='ACCOUNTS TEAM' and ticket_id = '".$ticket_id."' order by id DESC limit 0,1";
		$qrycat="select * from stage_status_log where  status_type = '0' AND  ticket_id = '".$ticket_id."' order by id DESC limit 0,1";
		$rscat = mysql_query($qrycat) or die (mysql_error($db));
		$row_cat = mysql_fetch_assoc($rscat); 


		$date = date("Y-m-d h:i:sa");
		$qry_update="Insert INTO stage_status_log set stage_number = '".$stage_no."',last_status='".$row_cat['cruent_status']."', cruent_status ='".$comment."' ,cruent_updated = '".$date."', ticket_id='".$ticket_id."' ,old_del_date='".$row_cat['new_del_date']."',created_by='ACCOUNTS TEAM'";
		$exe_update=$conn->query($qry_update);
		// echo json_encode(array('succes'=>$qry_update,'uom'=>''));



		$qrycat="select * from stage_master_status where company_id='527' and cust_id = '".$ticket_id."'";
		$rscat = mysql_query($qrycat) or die (mysql_error($db));
		$row_cat = mysql_fetch_assoc($rscat);
		if ($row_cat) {
			$qry_update="update stage_master_status set ".$stage."='".$custom_data."' where cust_id='".$ticket_id."' and company_id='527'";

			$exe_update=$conn->query($qry_update);

		}else{
			$qry_update="Insert INTO stage_master_status set   ".$stage."='".$custom_data."' , cust_id='".$ticket_id."' , company_id='527'";

			$exe_update=$conn->query($qry_update);

		}
	} 




	// echo json_encode(array('succes'=>$exe_update,'uom'=>''));


	
}



function update_stage_received($ticket_id,$stage_no){
	global $db;
	global $conn;
	//return true;
	$old_data = 'HOLD FOR PAYMENT';
	$new_data = 'MILESTONE RECEIVED';
	$stage = "stage".$stage_no;
	
	 $qrycat="select * from stage_master_status where  cust_id = '".$ticket_id."' AND $stage = '$old_data' order by id DESC limit 0,1";
	$rscat = mysqli_query($conn,$qrycat) or die (mysqli_error($conn));
	$row_cat = mysqli_fetch_assoc($rscat);
	if(!empty($row_cat)){
		
		 $qry_update="update stage_master_status set ".$stage."='".$new_data."' where cust_id='".$ticket_id."' and company_id='527'";

		$exe_update=$conn->query($qry_update);
		
		if($exe_update){
			 $qrycat="select * from stage_status_log where  ticket_id = '".$ticket_id."' order by id DESC limit 0,1";
			$rscat = mysql_query($qrycat) or die (mysql_error($db));
			$row_cat = mysql_fetch_assoc($rscat); 


			$date = date("Y-m-d h:i:sa");
			 $qry_update="Insert INTO stage_status_log set stage_number = '".$stage_no."',last_status='".$row_cat['cruent_status']."', cruent_status ='".$new_data."' ,cruent_updated = '".$date."', ticket_id='".$ticket_id."' ,old_del_date='".$row_cat['new_del_date']."',created_by='ACCOUNTS TEAM'";
			$exe_update=$conn->query($qry_update);
		}
			
		echo $ticket_id." = Stage status  updated to $new_data";
		echo "<br>"; 
	}else{
		// echo $ticket_id." = Stage status is not $old_data";
		// echo "<br>"; 
	}
}




function getMilestoneReceivedAmount($tkt_id, $milestone_stage) {
	global $db;
	global $conn;
	$company_id = '527';
	$company = 'Muds Management Private Limited';

    $total_received = 0;

     $query = "
        SELECT credit, gst_percent,invoice_id  
        FROM bank_trans_with_ticket 
        WHERE ticket_id = '$tkt_id'
          AND company = '$company'
          AND company_id = '$company_id'
          AND milestone_stage = '$milestone_stage'

        UNION ALL

        SELECT credit, gst_percent,invoice_id 
        FROM bank_trans_with_ticket_split 
        WHERE ticket_id = '$tkt_id'
          AND company = '$company'
          AND company_id = '$company_id'
          AND milestone_stage = '$milestone_stage'
    ";

    $rs = mysql_query($query, $db) or die(mysql_error($db));

    while ($row = mysql_fetch_assoc($rs)) {

        if (strpos($row['invoice_id'], 'MMPL') !== false) {
			$taxable = $row['credit'] / 1.18;
		}else{
			$taxable = $row['credit'] ;
		}
        $total_received += $taxable;
    }

    return $total_received;
}
 
 
function getTotalReceivedAmount($tkt_id) {
	global $db;
	global $conn;
	$company_id = '527';
	$company = 'Muds Management Private Limited';

    $total_received = 0;

     $query = "
        SELECT credit, gst_percent 
        FROM bank_trans_with_ticket 
        WHERE ticket_id = '$tkt_id'
          AND company = '$company'
          AND company_id = '$company_id'

        UNION ALL

        SELECT credit, gst_percent 
        FROM bank_trans_with_ticket_split 
        WHERE ticket_id = '$tkt_id'
          AND company = '$company'
          AND company_id = '$company_id'
    ";

    $rs = mysql_query($query, $db) or die(mysql_error($db));

    while ($row = mysql_fetch_assoc($rs)) {

        $taxable = round($row['credit'] / (1 + ($row['gst_percent'] / 100)));
        $total_received += $taxable;
    }

    return $total_received;
}

function getcurrentstatus($ticket_id, $cust_email){
	global $db;
	global $conn;
	$query1 = "select * from stage_master_status where  cust_id = '".$ticket_id."' AND cust_email = '$cust_email' order by id DESC limit 0,1";
	$result1 = mysqli_query($conn,$query1) or die (mysqli_error($conn));
	$row1 = mysqli_fetch_assoc($result1);
	return $row1;
}

function getSettlementAmount($tkt_id, $milestone_stage) {
	global $db;
	global $conn;
	$company_id = '527';
	$company = 'Muds Management Private Limited';
	$settlement_amount = 0;
    $query1 = "SELECT COALESCE(SUM(settlement_amount), 0) AS settlement_amount FROM `milestone_adjustment` WHERE sub_ticket = '$tkt_id' AND milestone_stage = '$milestone_stage' and admin_approval = '1'";
	$result1 = mysqli_query($conn, $query1) or die (mysqli_error($conn));
	$row1 = mysqli_fetch_assoc($result1);
	$settlement_amount = $row1['settlement_amount'];

    return $settlement_amount; 
}