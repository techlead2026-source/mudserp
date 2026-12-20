<!DOCTYPE html>
<?php
include_once "chklogin.php";

if ($val == 1) {
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
    visited(
        $_SERVER["REMOTE_ADDR"],
        "Visited:View sales report page",
        $_SERVER["REQUEST_URI"],
        $_SERVER["HTTP_REFERER"]
    );

    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//
    //---------------------------------------------------------------//
    /* ------------- */ include_once "head.php"; /* ---------- */
    /* ------------- */ include_once "header.php"; /* ---------- */
    /* ------------- */ include_once "sidebar.php"; /* ---------- */
    //==============================================================//
	
	function generateFinancialYearOptions($startYear = 2015, $selectedYear = null)
{
    $currentYear = date('Y');

    // default selected year
    if ($selectedYear === null) {
        $selectedYear = $currentYear;
    }

    $options = "<option value=''>Please Select Year</option>\n";
	$selected = ($selectedYear == '1970') ? " selected='selected'" : "";
    $options .= "<option value='1970'".$selected.">All Data</option>\n";

    for ($year = $currentYear; $year >= $startYear; $year--) {
        $nextYear = $year + 1;

        if ($year == $selectedYear) {
            $selected = " selected='selected'";
        } else {
            $selected = "";
        }

        $options .= "<option value='".$year."'".$selected.">".$year."-".$nextYear."</option>\n";
    }

    return $options;
}


if(isset($_GET['submit'])){
	
	 $currentYears= $_GET['select_year']; 
	 
	 if($currentYears == '1970'){
		$nextYears = date('Y') + 1; 
	 }
	 else{
	$nextYears = $currentYears + 1;
	 }
	
		visited($_SERVER['REMOTE_ADDR'], "Visited:MIS Report Management/Remarks MIS Report Page | Year Selected: ".$currentYears."-".$nextYears, $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

}

 else {
    $currentMonth = date('n');
    if ($currentMonth >= 4) {
        $currentYears = date('Y'); // Current year
        $nextYears = $currentYears + 1; // Next year
    } else {
        $currentYears = date('Y') - 1; // Previous year
        $nextYears = $currentYears + 1; // Adjust for next year
    }
    
}
	
	
	$status = ['Assigned','Closed','Reopen','Open'];
	
	$currentYear = $currentYears;
	$nextYear    = $nextYears;
	
	
	$Assigned 	= [];
	$Closed 	= [];
	$Reopen 	= [];
	$Open 	= [];
	$All_tickets 	= [];
	
	 $query1="select status,script_id,cust_id,tkt_id,no_of_shares,sub_ticket,date from support_tktdetails where company_id = '".$_SESSION['company_id']."' and DATE(date) between '$currentYears-04-01' and '$nextYears-03-31' and status IN ('Assigned','Closed','Reopen','Open')";
	$result1 = mysqli_query($conn, $query1) or die (mysqli_error($conn));
	while ($row = mysqli_fetch_assoc($result1)) {
		
		if ($row['sub_ticket']) {
			if ($row['sub_ticket'] == ' A') {
				  $tkt_id = $row['tkt_id'].$row['sub_ticket'];
			}else{

			 $tkt_id = $row['sub_ticket'];
			}
		  }else{
			 $tkt_id = $row['tkt_id'];
		  }
		  
		$row['sub_ticket'] = $tkt_id;
        $tickets[] = $row;
		
        $ticketIds[] = $tkt_id; 
        $realticketIds[] = $row['tkt_id'];
        $scriptIds[] = $row['script_id'];
        $scriptNames[] = $row['name_of_script'];
		

		$All_tickets[] = $row;
		
    }
	
	
	
	/* -------------------- PRELOAD SCRIPT PRICE -------------------- */

	$uniqueCompanies = array_unique($scriptNames);
	
	$last_pricees = [];
	$qrytransv21 = "SELECT last_pricee,script_namee FROM script_master_bouns_year where script_namee IN ('" . implode("','",$uniqueCompanies) . "')  "; 
	$rstransv21 = mysql_query($qrytransv21, $db) or die(mysql_error($db));
	while($row11 = mysql_fetch_assoc($rstransv21)){
		$last_pricees[$row11['script_namee']] = $row11['last_pricee'];
	}
	
	
	/* -------------------- PRELOAD RTA SHARES -------------------- */
	
	$no_of_shares_as_per_rtas = [];
	
	$qrytransv211 = "SELECT no_of_shares_as_per_rta,cust_id FROM stage_master_status where cust_id IN ('" . implode("','",$realticketIds) . "')  AND company_id = '".$_SESSION['company_id']."'";
	$rstransv211 = mysql_query($qrytransv211, $db) or die(mysql_error($db));
	while($row111 = mysql_fetch_assoc($rstransv211)){
		$no_of_shares_as_per_rtas[$row111['cust_id']] = ($row111['no_of_shares_as_per_rta'] != NULL) ? (float)$row111['no_of_shares_as_per_rta'] : 0; 
	}
	
	

    // 8) Preload stage logs
    $stageLogs = [];
    $query = "SELECT ticket_id,stage_number,cruent_status 
              FROM stage_status_log WHERE status_type = '0' AND ticket_id IN ('" . implode("','",$realticketIds) . "')";
    $res = mysqli_query($conn, $query);
    while ($r = mysqli_fetch_assoc($res)) {
        $stageLogs[$r['ticket_id']][] = $r;
    }
	
	
	/* -------------------- PRELOAD CUSTOMER DATA -------------------- */
    $customerData = [];
    $qryCust = "SELECT email,name,contact FROM customer WHERE company='" . $_SESSION['company'] . "'";
    $res = mysqli_query($conn, $qryCust);
    while ($row = mysqli_fetch_assoc($res)) {
        $customerData[$row['email']] = $row;
    }
	
	
    // 4) Preload invoices
    $invoiceData = [];
    $query = "SELECT ticket_id,amt,cgst_amt,sgst_amt,igst_amt,dis_amt 
              FROM sales_pre WHERE ticket_id IN ('" . implode("','",$ticketIds) . "')";
    $res = mysqli_query($conn, $query);
    while ($r = mysqli_fetch_assoc($res)) {
        $tid = $r['ticket_id'];
        if (!isset($invoiceData[$tid])) $invoiceData[$tid] = ['balance'=>0,'gst'=>0];
        $invoiceData[$tid]['balance'] += $r['amt'] - $r['dis_amt'];
        $invoiceData[$tid]['gst'] += $r['cgst_amt'] + $r['sgst_amt'] + $r['igst_amt'];
    }
	
	$ticketIdsStr = "'" . implode("','", $ticketIds) . "'";

	$query = "
		SELECT ticket_id, credit, milestone_stage, gst_percent, invoice_id
		FROM bank_trans_with_ticket
		WHERE ticket_id IN ($ticketIdsStr)

		UNION ALL

		SELECT ticket_id, credit, milestone_stage, gst_percent, invoice_id
		FROM bank_trans_with_ticket_split
		WHERE ticket_id IN ($ticketIdsStr)
	";

	$res = mysqli_query($conn, $query);

	$bankData = [];
	$milestonePayments = [];

	while ($r = mysqli_fetch_assoc($res)) {
		// Sum credit for each ticket
		$bankData[$r['ticket_id']] = 
			(isset($bankData[$r['ticket_id']]) ? $bankData[$r['ticket_id']] : 0) + $r['credit'];

		// Store details for each milestone stage
		$milestonePayments[$r['ticket_id']][$r['milestone_stage']][] = [
			'credit'      => $r['credit'],
			'gst_percent' => $r['gst_percent'],
			'invoice_id'  => $r['invoice_id']
		];
	}

	// Preload regulatory expenses
	
		$qry_reg_expenses = "SELECT * FROM regulatory_expenses WHERE agreement_id IN ('" . implode("','",$scriptIds) . "') and company_id = '".$_SESSION['company_id']."'";
		$rs_reg_expenses = mysqli_query($conn, $qry_reg_expenses);   

		// Reset the milestones array for each agreement_id
		$regulatory_expenses = [];
		$total_regexp = 0;
		while ($reg_expenses = mysqli_fetch_assoc($rs_reg_expenses)) {
			$regulatory_expenses[$reg_expenses['agreement_id']][] = $reg_expenses;
		}
		
		$ticketIdsStr = "'" . implode("','", $ticketIds) . "'";

	$query = "
		SELECT ticket_id, credit, milestone_stage, gst_percent, invoice_id
		FROM bank_trans_with_ticket
		WHERE ticket_id IN ($ticketIdsStr)

		UNION ALL

		SELECT ticket_id, credit, milestone_stage, gst_percent, invoice_id
		FROM bank_trans_with_ticket_split
		WHERE ticket_id IN ($ticketIdsStr)
	";

	$res = mysqli_query($conn, $query);

	$bankData = [];
	$milestonePayments = [];

	while ($r = mysqli_fetch_assoc($res)) {
		// Sum credit for each ticket
		$bankData[$r['ticket_id']] = 
			(isset($bankData[$r['ticket_id']]) ? $bankData[$r['ticket_id']] : 0) + $r['credit'];

		// Store details for each milestone stage
		$milestonePayments[$r['ticket_id']][$r['milestone_stage']][] = [
			'credit'      => $r['credit'],
			'gst_percent' => $r['gst_percent'],
			'invoice_id'  => $r['invoice_id']
		];
	}
	
	
	
											$query = "
											SELECT ticket_id, credit, milestone_stage, gst_percent, invoice_id
											FROM bank_trans_with_ticket
											WHERE ticket_id IN ($ticketIdsStr)

											UNION ALL

											SELECT ticket_id, credit, milestone_stage, gst_percent, invoice_id
											FROM bank_trans_with_ticket_split
											WHERE ticket_id IN ($ticketIdsStr)
										";

										$res = mysqli_query($conn, $query);
										
											$bankData = [];
											$milestonePayments_new = [];

											while ($r = mysqli_fetch_assoc($res)) {
												// Sum credit for each ticket
												if (strpos($r['invoice_id'], 'MMPL') !== false) {
													$credit = $r['credit'] / 1.18;
												} else {
													$credit = $r['credit'] ;
												}
												$bankData[$r['ticket_id']] = (isset($bankData[$r['ticket_id']]) ? $bankData[$r['ticket_id']] : 0) + $credit;

												// Store details for each milestone stage
												if (!isset($milestonePayments_new[$r['ticket_id']][$r['milestone_stage']])) {
														$milestonePayments_new[$r['ticket_id']][$r['milestone_stage']] = 0;
													}

													$milestonePayments_new[$r['ticket_id']][$r['milestone_stage']] += $credit;
											} 
	
	// 7) Preload milestones
    $milestones = [];
    $query = "SELECT agreement_id,milestone_date,milestone_stage,milestone_amount 
              FROM stage_milestone WHERE agreement_id IN ('" . implode("','",$scriptIds) . "')";
    $res = mysqli_query($conn, $query);
    while ($r = mysqli_fetch_assoc($res)) {
        $milestones[$r['agreement_id']][] = $r;
    }
	
	//milestone adjustment
	
$settlement_data = array();

$query2 = "SELECT * FROM milestone_adjustment 
           WHERE admin_approval = '1' 
           AND sub_ticket IN ('" . implode("','",$ticketIds) . "') 
           AND company_id = '".$_SESSION['company_id']."'";

$result2 = mysqli_query($conn, $query2) or die (mysqli_error($conn));

while($row2 = mysqli_fetch_assoc($result2)){
    
    if(isset($settlement_data[$row2['sub_ticket']])){
        $settlement_data[$row2['sub_ticket']] += $row2['settlement_amount'];
    } 
	
	// else {
        // $settlement_data[$row2['sub_ticket']] = $row2['settlement_amount'];
    // }
}
// print_r($settlement_data);
// die;

	$milestone_adjustment = array();
		$res = mysqli_query($conn, "SELECT * FROM milestone_adjustment 
			WHERE ticket_id IN ('".implode("','",$realticketIds)."') 
			AND admin_approval = 1");

					while ($r = mysqli_fetch_assoc($res)) {
			$milestone_adjustment[$r['ticket_id']][] = $r;
				}


	function fetchAMCValue_old($customer_name, $tkt_id, $sub_ticket) {
		global $conn;
		$amc_value = '';
		 $tkt_text_val = trim(preg_replace("/[0-9]/", "", $sub_ticket));
		if ($tkt_text_val) { 
			$query = "SELECT receivable_amt FROM contract WHERE distributor = '$customer_name' AND sub_contract REGEXP '$tkt_text_val' AND company = '" . $_SESSION['company'] . "' ORDER BY sno DESC LIMIT 1";
			$result = mysqli_query($conn,$query);
			$row = mysqli_fetch_assoc($result);
			$amc_value = $row ? $row['receivable_amt'] : '';
		}
		return $amc_value;
	} 
	
	
	function fetchAMCValue($customer_name, $tkt_id, $sub_ticket) {
		global $conn;
		$amc_value = '';
		 $tkt_text_val = trim(preg_replace("/[0-9]/", "", $sub_ticket));
		if ($tkt_text_val) { 
			$query = "SELECT receivable_amt FROM contract WHERE tkt_id = '$tkt_id' AND company = '" . $_SESSION['company'] . "' ORDER BY sno DESC LIMIT 1";
			$result = mysqli_query($conn,$query);
			$row = mysqli_fetch_assoc($result);
			$amc_value = $row ? $row['receivable_amt'] : '';
		}
		return $amc_value;
	} 
    
    ?>
    <!----------------------- Start : Your page Content ----------------------->
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date').datepick();
$('#e_date').datepick();
});
</script>
    <!-- Content Wrapper. Contains page content -->
    
	<div class="content-wrapper">
		<section class="content-header md_dvice">
			<div class="row">
				<div class="col-md-6 col-sm-5 col-xs-12">
					<h1 style="float:left;">Assignment Pause MIS</h1>
				</div>
				<div class="col-md-3 col-sm-3 col-xs-12">
					<form class="mart15" method="get" action="assignment_pause_mis.php" style="float:right; width:100%">
						<div class="col-md-9">
							<div class="form-group">
								<select name="select_year" class="form-control select2" style="" required>
									<?php
										$currentMonth = date('n'); 
										$currentYear  = date('Y');


										if ($currentMonth < 4) {
											$defaultFY = $currentYear - 1;
										} else {
											$defaultFY = $currentYear;
										}

										if (isset($_GET['select_year']) && $_GET['select_year'] != '') {
											$selectedYear = $_GET['select_year'];
										} else {
											$selectedYear = $defaultFY;
										}

										echo generateFinancialYearOptions(2015, $selectedYear);
									?>
								</select>
							</div>
						</div>
						<div class="col-md-3">
							<button class="btn btn-primary" name="submit" type="submit">Submit</button>
						</div>
					</form>
				</div>
			</div>
        </section>

        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Assignment Pause MIS(FY: <?php echo $currentYears;?> - <?php echo $nextYears?>)
                                </div>
                            </div>
                            <div class="portlet-body">   
								<div class="table-scrollable" style="overflow-x:scroll;">
									<table class="table table-hover table-bordered" id="">
										<thead>
											<tr>
												<th>Ticket Status</th>
												<th>Shares Value Agreement</th>
												<th>Shares Value RTA</th>
												<th>AMC</th>
												<th>Bank</th>
												<th>Milestone Due</th>
												<th>Milestone Settlement</th>
												<th>Milestone Not Due</th>
												<th>Final Due</th>
												<th>Final Not Due</th>
											</tr>
										</thead>
										<tbody>

										<?php
											foreach($status as $value){ 
											
												$agreement_value = 0;
												$rta_value = 0;
												$amc = 0;
												$total_bank_balance = 0;
												$total_milestone_amt_due = 0;
												$total_milestone_not_due = 0;
												$total_final_payment_due = 0;
												$total_adjustment = 0;
												foreach($All_tickets as $row){
													
													if($row['status'] == $value){
														/********************SHARES AS PER AGREEMENT START*******************/
														
														$last_pricee = isset($last_pricees[$row['name_of_script']]) ? $last_pricees[$row['name_of_script']] : 0;
														$valuation_result = $row['no_of_shares'] * $last_pricee; 
														$agreement_value += $valuation_result;
														
														/********************SHARES AS PER AGREEMENT END*******************/
														/********************SHARES AS PER RTA START*******************/
														$no_of_shares_as_per_rta = isset($no_of_shares_as_per_rtas[$row['tkt_id']])
														? $no_of_shares_as_per_rtas[$row['tkt_id']]
														: 0;

														$valuation_result_rta = (int)$last_pricee * (int)$no_of_shares_as_per_rta;
														$rta_value += $valuation_result_rta;
														/********************SHARES AS PER RTA END*******************/
														
														//settlement 
														
						$settlement_value = isset($settlement_data[$row['sub_ticket']])
					? $settlement_data[$row['sub_ticket']]
							: 0;
							
											$stage_adjustment = array();

							if (isset($milestone_adjustment[$row['tkt_id']])) {
						foreach ($milestone_adjustment[$row['tkt_id']] as $adj) {
						$stage = $adj['milestone_stage'];
						$stage_adjustment[$stage] = isset($stage_adjustment[$stage]) 
						? $stage_adjustment[$stage] + $adj['settlement_amount']
								: $adj['settlement_amount'];

						$total_adjustment += $adj['settlement_amount'];
													}
												}
														
														/********************AMC VALUE START*******************/
														$total_regexp = 0;
														if(!empty($regulatory_expenses[$row['script_id']])){
															foreach($regulatory_expenses[$row['script_id']] as $regulatory_expense){
																$document_name .= $regulatory_expense['document_type'].' '.$regulatory_expense['prepared_by'] .' '.$regulatory_expense['expense_amount'].' | ';
																$total_regexp += $regulatory_expense['expense_amount']; 
															}
														}
														
														$customer = $customerData[$row['cust_id']] ? $customerData[$row['cust_id']] : ['name'=>'Unknown','contact'=>'Unknown'];
														$tkt_id = $row['tkt_id'];
														$sub_ticket = $row['sub_ticket'];
														
														$script_id = $row['script_id'];
														
														$amc_value = fetchAMCValue($customer['name'],$tkt_id,$sub_ticket);
														$amc_value = $amc_value + $total_regexp;
														$amc += $amc_value;
														/********************AMC VALUE END*******************/
														
														/********************BANK BALANCE START*******************/
														
														$invoice_balance = $invoiceData[$sub_ticket]['balance'] ? $invoiceData[$sub_ticket]['balance'] : 0;
														$gst_amount = $invoiceData[$sub_ticket]['gst'] ? $invoiceData[$sub_ticket]['gst'] : 0;
														$bank_balance = isset($bankData[$sub_ticket]) ? $bankData[$sub_ticket] : 0;

														// $bank_balance = $bankData[$sub_ticket] ? $bankData[$sub_ticket] : 0; 
														if ($bank_balance > $gst_amount) $bank_balance -= $gst_amount;
														$total_bank_balance += $bank_balance; 
														/********************BANK BALANCE END*******************/
														
														
														/********************MILESTONE CALCULATION START*******************/
														// Milestone calculations
															$milestone_amt_due = $milestone_not_due = $milestone_received = 0;
															$total_milestone = 0;
															$milestone_date_row = $milestone_stage_row = $milestone_amt_row = "";

							if (!empty($milestones[$script_id])) {

    // Har ticket ke liye total received reset
    $total_received = 0;

      $original_date = $row['date'];
    $after30 = date('Y-m-d', strtotime($original_date . ' +30 days'));
    $after60 = date('Y-m-d', strtotime($original_date . ' +60 days'));
    $after90 = date('Y-m-d', strtotime($original_date . ' +90 days'));
    $after120 = date('Y-m-d', strtotime($original_date . ' +120 days'));
    $after150 = date('Y-m-d', strtotime($original_date . ' +150 days'));
    $after180 = date('Y-m-d', strtotime($original_date . ' +180 days'));
	
	
					

    foreach ($milestones[$script_id] as $m) {

        $milestone_date_row .= $m['milestone_date']." | ";
        $milestone_stage_row .= $m['milestone_stage']." | ";
        $milestone_amt_row .= $m['milestone_amount']." | ";
        $total_milestone += $m['milestone_amount'];

        $amount = $m['milestone_amount'];

        // ---------------- Due Logic ----------------
        $due = false;

        if ($m['milestone_stage'] == 'ISR Forms') {
            foreach (($stageLogs[$tkt_id] ? $stageLogs[$tkt_id] : array()) as $log) {
                if ($log['stage_number'] == 2 &&
                    in_array($log['cruent_status'], array('CUSTOMER PENDING','CP (7 Days)','CP (15 Days)','CP (30 Days)','CP (60 Days)'))) {
                    $due = true;
					
                }
            }
        } elseif ($m['milestone_stage'] == 'RTA Confirmation') {
            foreach (($stageLogs[$tkt_id] ? $stageLogs[$tkt_id] : array()) as $log) {
                if ($log['stage_number'] == 2 && $log['cruent_status'] == 'DONE') {
                    $due = true;
					
					// if($due){
						 // echo "<hr>";
        // echo "Sub Ticket : ".$sub_ticket."<br>";
					// }
			
                }
            }
        } 
		elseif ($m['milestone_stage'] == 'SRN Filing') {
            foreach (($stageLogs[$tkt_id] ? $stageLogs[$tkt_id] : array()) as $log) {
                if ($log['stage_number'] == 2 && $log['cruent_status'] == 'VR PENDING') {
                    $due = true;
					
					
							
                }
            }
			
        } 
		
		elseif ($m['milestone_stage'] == 'SRN Approved') {
            foreach (($stageLogs[$tkt_id] ? $stageLogs[$tkt_id] : array()) as $log) {
                if ($log['stage_number'] == 3 && $log['cruent_status'] == 'DONE') {
                    $due = true;
					
					
					
                }
            }
			
        } 
		
		elseif ($m['milestone_stage'] == 'Within 30 Days') {
            if (date('Y-m-d') > $after30) $due = true;
			// if (!isset($printedTickets[$sub_ticket])) {
					// echo "Original : ".$original_date."<br>";
// echo "After30  : ".$after30."<br>";
// echo "Today    : ".date('Y-m-d')."<br><hr>";
					// $printedTickets[$sub_ticket] = 1;
			// echo $sub_ticket . "<br>";
			// }
			
        } elseif ($m['milestone_stage'] == 'Within 60 Days') {
            if (date('Y-m-d') > $after60) $due = true;
				// if (!isset($printedTickets[$sub_ticket])) {
					// echo "Original : ".$original_date."<br>";
// echo "After60  : ".$after60."<br>";
// echo "Today    : ".date('Y-m-d')."<br><hr>";
					// $printedTickets[$sub_ticket] = 1;
			// echo $sub_ticket . "<br>";
			// }
        } elseif ($m['milestone_stage'] == 'Within 90 Days') {
            if (date('Y-m-d') > $after90) $due = true;
        } elseif ($m['milestone_stage'] == 'Within 120 Days') {
            if (date('Y-m-d') > $after120) $due = true;
        } elseif ($m['milestone_stage'] == 'Within 150 Days') {
            if (date('Y-m-d') > $after150) $due = true;
        } elseif ($m['milestone_stage'] == 'Within 180 Days') {
            if (date('Y-m-d') > $after180) $due = true;
        }

        // ---------------- Milestone Received ----------------
        if (!empty($m['milestone_stage']) && !empty($milestonePayments[$sub_ticket][$m['milestone_stage']])) {

            $last = end($milestonePayments[$sub_ticket][$m['milestone_stage']]);

            if (strpos($last['invoice_id'], 'MMPL') !== false) {
                $taxable = $last['credit'] / 1.18;
            } else {
                $taxable = $last['credit'] / (1 + ($last['gst_percent'] / 100));
            }

            $milestone_received += $taxable;
        }

        // ---------------- Received Amount ----------------
        $received = 0;

        if (isset($milestonepayments_new[$sub_ticket][$m['milestone_stage']])) {
            $received = $milestonepayments_new[$sub_ticket][$m['milestone_stage']];
        }

        if ($received > 0) {
            $total_received += $received;
        }

        // Remaining Amount
        if (!empty($m['milestone_stage'])) {
            $amount = $amount - $received;
        }

        if ($amount < 0) {
            $amount = 0;
        }

        // Due / Not Due Amount
        if ($due) {
            $milestone_amt_due += $amount;
        } else {
            $milestone_not_due += $amount;
        }
    }

    // Sirf ek baar print hoga har ticket ke liye
   // echo "Ticket : ".$sub_ticket." => Total Received : ".round($total_received,2)."<br>";
}

$total_milestone_amt_due += $milestone_amt_due;
$total_milestone_not_due += $milestone_not_due;
														
														$final_payment_due = 0;
														$total_receivable = $amc_value-$bank_balance;
														foreach ($stageLogs[$tkt_id] ? $stageLogs[$tkt_id] : [] as $log) {
															if ($log['stage_number']==7 && in_array($log['cruent_status'], ['LOC RECEIVED','CREDITED'])) {
																$final_payment_due = $total_receivable;
															}
														}
														$total_final_payment_due += $final_payment_due;
													}
													
												}
											
											?>

												<tr>
													<td><?= $value ?></td>
													<td><?= number_format($agreement_value,2,'.','') ?></td>
													<td><?= number_format($rta_value,2,'.','') ?></td>
													<td><?= number_format($amc,2,'.','') ?></td>
													<td><?= number_format($total_bank_balance,2,'.','') ?></td>
													<td><?= number_format($total_milestone_amt_due,2,'.','')?></td>
													<td><?= number_format($total_adjustment,2,'.','')?></td>
													<td><?= number_format($total_milestone_not_due,2,'.','')?></td>
													<td><?= number_format($total_final_payment_due,2,'.','') ?></td>
													<td></td>
												</tr>

											
											<?php 
											$sum_agreement_value += $agreement_value;
											$sum_rta_value += $rta_value;
											$sum_amc += $amc;
											$sum_total_bank_balance += $total_bank_balance;
											$sum_ttotal_milestone_amt_due += $total_milestone_amt_due;
											$sum_settlement_value += $settlement_value;
											$sum_total_milestone_not_due += $total_milestone_not_due;
											$sum_total_final_payment_due += $total_final_payment_due;
											
											
											
											} ?>
											
											
												<tr>
													<th>Total</th>
													<th><?= number_format($sum_agreement_value,2,'.','') ?></th>
													<th><?= number_format($sum_rta_value,2,'.','') ?></th>
													<th><?= number_format($sum_amc,2,'.','') ?></th>
													<th><?= number_format($sum_total_bank_balance,2,'.','') ?></th>
													<th><?= number_format($sum_total_milestone_amt_due,2,'.','')?></th>
													<th><?= number_format($sum_settlement_value,2,'.','')?></th>
													<th><?= number_format($sum_total_milestone_not_due,2,'.','')?></th>
													<th><?= number_format($sum_total_final_payment_due,2,'.','') ?></th>
													<th></th>
												</tr>
										</tbody>
									</table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
           </div>
        </section>
    </div>
    <?php include_once "footer.php"; ?>  
    <?php
}
?>





