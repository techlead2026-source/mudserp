<?php



// error_reporting(E_ALL);
// ini_set('display_errors', 1);
include_once('chklogin.php');

if ($val == 1) {
    require_once('../config.php');
	

    ini_set('max_execution_time', 300); // Set timeout limit
    ini_set('memory_limit', '512M');    // Increase memory limit

    $Use_Title = 1;
    $now_date = DATE('m-d-Y H:i');
    $title = "Lead Details";
    $file_type = "vnd.ms-excel";
    $file_ending = "xls";

    header("Content-Type: application/$file_type");
    header("Content-Disposition: attachment; filename=Revenue_Dues.$file_ending");
    header("Pragma: no-cache");

    echo 	"S.No\t"."Ticket ID\t"."Customer Name\t"."AMC Contract\t"."Bill Amt\t"."Received Amt\t"."Customer Email\t"."Customer Phone\t"."Department\t"."Category\t"."Service\t"."Subject\t"."Status\t"."Priority\t"."Stage7\t"."Country Name\t"."State Name\t"."Date Opened\t"."Creator\t"."Assignee\t"."Previous Follow Date\t"."Next Follow Date\t"."Case Type\t"."Milestone Date\t"."Milestone Stage\t"."Milestone Amt.\t"."Total Milestone Amt.\t"."Milestone Due\t"."Milestone not due\t"."Milestone Received\t"."Total Balance Receivable\t"."Final Payment Dues\t"."Payment Received Till Date\n";

    // Fetch ticket details
	$aaa = $_POST['aaa'];
     $qrytrans = "SELECT add_by,tkt_id, cust_id, assign_to, sub_ticket, script_id, date, department, category, service, subject, status, level, country_name, state_name, prev_follow_up_date, next_follow_up_date FROM support_tktdetails  $aaa ORDER BY tkt_id DESC";
    $result1 = mysqli_query($conn, $qrytrans);

    // Fetch customer and user info in batches for optimization 
    $customerData = []; 
    $userData = [];

    // Collect Customer Data
    $qryCust = "SELECT email, name, contact FROM customer WHERE company='" . $_SESSION['company'] . "'";
    $resultCust = mysqli_query($conn, $qryCust);
    while ($rowCust = mysqli_fetch_assoc($resultCust)) {
        $customerData[$rowCust['email']] = ['name' => $rowCust['name'], 'contact' => $rowCust['contact']];
    }

    // Collect User Data
    $qryUser = "SELECT userid, name FROM user WHERE company='" . $_SESSION['company'] . "'";
    $resultUser = mysqli_query($conn, $qryUser);
    while ($rowUser = mysqli_fetch_assoc($resultUser)) {
        $userData[$rowUser['userid']] = $rowUser['name'];
    }

    // Loop through the ticket records
    $i = 1;
	
				$milestone_amt_due = 0;
				$milestone_not_due = 0;
				$total_milestone = 0;
				$total_receivable = 0;
				 $stage7 = '';
				 $amc_value = 0;
				 $invoice_balance = 0;
				 $bank_trans_balance = 0;
    while ($rowtrans = mysqli_fetch_assoc($result1)) {
		$milestone_amt_due = 0;
		$milestone_not_due = 0;
		$total_milestone = 0;
		$total_receivable = 0;
		$milestone_received = 0; 
		$milestone_not_received = 0;
		
		$stage7 = '';
		$amc_value = 0;
		$invoice_balance = 0;
		$bank_trans_balance = 0;
        $cno = $rowtrans['tkt_id'];

        // Get customer and assigned user data from cached data
        $customer_name = isset($customerData[$rowtrans['cust_id']]['name']) ? $customerData[$rowtrans['cust_id']]['name'] : 'Unknown';
        $customer_phone = isset($customerData[$rowtrans['cust_id']]['contact']) ? $customerData[$rowtrans['cust_id']]['contact'] : 'Unknown';
        $assign_to_cust = isset($userData[$rowtrans['assign_to']]) ? $userData[$rowtrans['assign_to']] : 'Not Assigned';
		if ($rowtrans['sub_ticket']) {
			# code...
			if ($rowtrans['sub_ticket'] == ' A') {
				  $tkt_id = $rowtrans['tkt_id'].$rowtrans['sub_ticket'];
				  // $tkt_id = $rowtrans['tkt_id'];
			}else{

			 $tkt_id = $rowtrans['sub_ticket'];
			 // $tkt_id = $rowtrans['tkt_id'];
			}
		  }else{
			 $tkt_id = $rowtrans['tkt_id'];
		  }
		 
        // Fetch financial and AMC details
        $invoice_balance_data = fetchInvoiceBalance($tkt_id);
		
		$invoice_balance = $invoice_balance_data['invoice_balance'];
		$gst_amount = $invoice_balance_data['gst_amount'];
		
        $bank_trans_balance = fetchBankTransBalance($tkt_id);
        $amc_value = fetchAMCValue($customer_name, $tkt_id, $rowtrans['sub_ticket']);
		if($bank_trans_balance > $gst_amount){
			$bank_trans_balance = $bank_trans_balance - $gst_amount;
		}
			
        $stage7 = fetchStageStatus($tkt_id);
		
			$qry_milestone1 = "SELECT milestone_date, milestone_stage, milestone_amount 
                   FROM stage_milestone 
                   WHERE agreement_id = '" . $rowtrans['script_id'] . "'";
		$rowre_milestone = mysqli_query($conn, $qry_milestone1);    


		//case type 
		$qry_casetype= "select case_type_n from agreement_variable where sno='".$rowtrans['script_id']."'";
		$rowre_casetype= mysqli_query($conn, $qry_casetype);
		$row_casetype= mysqli_fetch_assoc($rowre_casetype);
		$case_type= $row_casetype['case_type_n'];
		//case type 

		// Reset the milestones array for each agreement_id
		$milestones123 = [];
		while ($milestone_data = mysqli_fetch_assoc($rowre_milestone)) {
			$milestones123[] = [
				'milestone_date1' => $milestone_data['milestone_date'],
				'milestone_stage1' => $milestone_data['milestone_stage'],
				'milestone_amount1' => $milestone_data['milestone_amount'],
			];
		}
		
		
				$ticket_id = $tkt_id;
				$original_date = $rowtrans['date']; // e.g. "2025-08-13"
				$after_30days = date('Y-m-d', strtotime($original_date . ' +30 days'));
				$after_60days = date('Y-m-d', strtotime($original_date . ' +60 days'));
				$after_90days = date('Y-m-d', strtotime($original_date . ' +90 days'));
				
				$milestone_date_row = '';
				$milestone_stage_row = '';
				$milestone_amt_row = '';
				
				foreach ($milestones123 as $milestone): 
				
					$milestone_date_row .= $milestone['milestone_date1']." | ";
					$milestone_stage_row .= $milestone['milestone_stage1']." | ";
					$milestone_amt_row .= $milestone['milestone_amount1']." | ";
					
					$total_milestone += $milestone['milestone_amount1'];
				if($milestone['milestone_stage1'] == 'ISR Forms'){
					 $qry_stage_log="SELECT * FROM stage_status_log WHERE stage_number = 2 AND ticket_id = '$ticket_id' AND (cruent_status = 'CUSTOMER PENDING' OR cruent_status = 'CP (7 Days)' OR cruent_status = 'CP (15 Days)' OR cruent_status = 'CP (30 Days)' OR cruent_status = 'CP (60 Days)' )";
					$rs_stage_log = mysqli_query($conn, $qry_stage_log) or die (mysqli_error($conn));
					$row_stage_log = mysqli_fetch_assoc($rs_stage_log);
				
					if(!empty($row_stage_log) ){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					//=======milestone received or not ==============//
					$query_ml_rc="select * from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'ISR Forms' order by sno DESC"; 
						$rs_ml_rc = mysqli_query($conn, $query_ml_rc) or die(mysqli_error($conn));
						$row_ml_rc = mysqli_fetch_assoc($rs_ml_rc);
					   if($row_ml_rc){
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;			
					}else{
						$milestone_not_received += $milestone['milestone_amount1'];	
					}
					//=======milestone received or not ==============//
					
					
					
				}else if($milestone['milestone_stage1'] == 'RTA Confirmation'){
					 $qry_stage_log="SELECT * FROM stage_status_log WHERE stage_number = 2 AND ticket_id = '$ticket_id' AND (cruent_status = 'DONE' )";
					$rs_stage_log = mysqli_query($conn, $qry_stage_log) or die (mysqli_error($conn));
					$row_stage_log = mysqli_fetch_assoc($rs_stage_log);
					if(!empty($row_stage_log) ){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					//=======milestone received or not ==============//
					$query_ml_rc="select * from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'RTA Confirmation' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   $row_ml_rc = mysql_fetch_assoc($rs_ml_rc);
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;		
					}else{
						$milestone_not_received += $milestone['milestone_amount1'];	
					}
					//=======milestone received or not ==============//
					
					
				}else if($milestone['milestone_stage1'] == 'SRN Filing'){
					 $qry_stage_log="SELECT * FROM stage_status_log WHERE stage_number = 2 AND ticket_id = '$ticket_id' AND (cruent_status = 'VR PENDING')";
					$rs_stage_log = mysqli_query($conn, $qry_stage_log) or die (mysqli_error($conn));
					$row_stage_log = mysqli_fetch_assoc($rs_stage_log);
					if(!empty($row_stage_log) ){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					//=======milestone received or not ==============//
					$query_ml_rc="select * from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'SRN Filing' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   $row_ml_rc = mysql_fetch_assoc($rs_ml_rc);
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;			
					}else{
						$milestone_not_received += $milestone['milestone_amount1'];	
					}
					//=======milestone received or not ==============//
					
				}else if($milestone['milestone_stage1'] == 'Within 30 Days'){
					 
					if(date('Y-m-d') > $after_30days){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					
					//=======milestone received or not ==============//
					$query_ml_rc="select * from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 30 Days' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   $row_ml_rc = mysql_fetch_assoc($rs_ml_rc);
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;			
					}else{
						$milestone_not_received += $milestone['milestone_amount1'];	
					}
					//=======milestone received or not ==============//
					
				}else if($milestone['milestone_stage1'] == 'Within 60 Days'){
					if(date('Y-m-d') > $after_60days){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					
					//=======milestone received or not ==============//
					$query_ml_rc="select * from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 60 Days' order by sno DESC"; 
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   $row_ml_rc = mysql_fetch_assoc($rs_ml_rc);
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;			
					}else{
						$milestone_not_received += $milestone['milestone_amount1'];	  
					}
					//=======milestone received or not ==============//
					
					
				}else if($milestone['milestone_stage1'] == 'Within 90 Days'){ 
					 if(date('Y-m-d') > $after_90days){
						$milestone_amt_due += $milestone['milestone_amount1'];
					}else{
						$milestone_not_due += $milestone['milestone_amount1'];
					}
					
					
					//=======milestone received or not ==============//
					$query_ml_rc="select * from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' and milestone_stage = 'Within 90 Days' order by sno DESC";  
						$rs_ml_rc = mysql_query($query_ml_rc, $db) or die (mysql_error($db));
					   $row_ml_rc = mysql_fetch_assoc($rs_ml_rc);
					   if($row_ml_rc){
						   
						   $taxable = $row_ml_rc['credit'] / (1 + ($row_ml_rc['gst_percent'] / 100));
							$gst = $row_ml_rc['credit'] - $taxable;

							$milestone_received += $taxable;		 	
					}else{
						$milestone_not_received += $milestone['milestone_amount1'];	
					}
					//=======milestone received or not ==============//
					
					
				}
				endforeach;
				
				$final_payment_due = 0;
				$total_receivable = $amc_value-$bank_trans_balance;
				$qry_final_due = "SELECT * FROM stage_status_log WHERE stage_number = 7 AND ticket_id = '$ticket_id' AND (cruent_status = 'LOC RECEIVED' OR cruent_status = 'CREDITED')";
				$rs_final_due = mysqli_query($conn, $qry_final_due) or die(mysqli_error($conn));
				$row_final_due = mysqli_fetch_assoc($rs_final_due);
				if($row_final_due){
					$final_payment_due = $amc_value-$bank_trans_balance; 
				}
			
       echo 	$i."\t" 
			. $tkt_id . "\t"
			. $customer_name . "\t"
			. $amc_value . "\t"
			. $invoice_balance . "\t"
			. $bank_trans_balance . "\t"
			. $rowtrans['cust_id'] . "\t"
			. $customer_phone . "\t"
			. $rowtrans['department'] . "\t"
			. $rowtrans['category'] . "\t"
			. $rowtrans['service'] . "\t"
			. $rowtrans['subject'] . "\t"
			. $rowtrans['status'] . "\t"
			. $rowtrans['level'] . "\t"
			. $stage7 . "\t"
			. $rowtrans['country_name'] . "\t"
			. $rowtrans['state_name'] . "\t"
			. $rowtrans['date'] . "\t"
			. creator_name($rowtrans['add_by']) . "\t"
			. $assign_to_cust . "\t"
			. $rowtrans['prev_follow_up_date'] . "\t"
			. $rowtrans['next_follow_up_date'] . "\t"
			. $case_type . "\t"
			. "\"$milestone_date_row\"" . "\t"   // 👈 multiline in one cell
			. "\"$milestone_stage_row\"" . "\t"   // 👈 multiline in one cell
			. "\"$milestone_amt_row\"" . "\t"   // 👈 multiline in one cell
			. $total_milestone . "\t"
			. $milestone_amt_due . "\t"
			. $milestone_not_due . "\t"
			. $milestone_received . "\t"
			. $total_receivable . "\t"
			. $final_payment_due . "\t"
			. $bank_trans_balance . "\n";

 
        $i++; 
        ob_flush();
        flush();
    }
}

// Helper functions to fetch related data
function fetchInvoiceBalance($tkt_id) {
    global $conn;
    $invoice_balance = 0;
    $gst_amount = 0;
	$data = [];
    $query = "SELECT amt, cgst_amt, sgst_amt, igst_amt, dis_amt FROM sales_pre WHERE ticket_id = '$tkt_id' AND company_id= '" . $_SESSION['company_id'] . "'";
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)) {
        // $invoice_balance += ($row['amt'] + $row['cgst_amt'] + $row['sgst_amt'] + $row['igst_amt']) - $row['dis_amt'];
        $invoice_balance += $row['amt'] - $row['dis_amt'];
		$gst_amount = $row['cgst_amt'] + $row['sgst_amt'] + $row['igst_amt'];
    }
	$data = ['invoice_balance'=>$invoice_balance,'gst_amount'=>$gst_amount];
    return $data;
}

function fetchBankTransBalance($tkt_id) {
    global $conn;
    $bank_trans_balance = 0;
    $query = "SELECT credit FROM bank_trans_with_ticket WHERE ticket_id = '$tkt_id' AND company= '" . $_SESSION['company'] . "'";
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)) {
        $bank_trans_balance += $row['credit'];
    }
    return $bank_trans_balance;
}

function fetchAMCValue($customer_name, $tkt_id, $sub_ticket) {
    global $conn;
    $amc_value = '';
     $tkt_text_val = trim(preg_replace("/[0-9]/", "", $tkt_id));
    if ($tkt_text_val) { 
		$query = "SELECT receivable_amt FROM contract WHERE distributor = '$customer_name' AND sub_contract REGEXP '$tkt_text_val' AND company = '" . $_SESSION['company'] . "' ORDER BY sno DESC LIMIT 1";
        $result = mysqli_query($conn,$query);
        $row = mysqli_fetch_assoc($result);
        $amc_value = $row ? $row['receivable_amt'] : '';
    }
    return $amc_value;
}

function fetchStageStatus($tkt_id) {
    global $conn;
    $query = "SELECT stage_number, cruent_status FROM stage_status_log WHERE ticket_id = '$tkt_id' ORDER BY id DESC LIMIT 1";
    $result = mysqli_query($conn, $query);
	if($result){
		$row = mysqli_fetch_assoc($result);
		return ($row && $row['stage_number'] == '7') ? $row['cruent_status'] : '';
	}else{
		return '';
	}
}


function creator_name($sno){
	global $conn;
	$query = "SELECT userid FROM user WHERE sno = '$sno' AND company_id = '" . $_SESSION['company_id'] . "' ORDER BY sno DESC LIMIT 1";
	$result = mysqli_query($conn,$query);
	$row = mysqli_fetch_assoc($result);
	if($row){
		return $row['userid'];
	}else{
		return '';
	}
}
?>
