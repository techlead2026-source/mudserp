<!DOCTYPE html>
<?php
include_once "chklogin.php";

if ($val == 1) {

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
	
	function generateFinancialYearOptions($startYear = 2015, $selectedYear = null){
		$currentYear = date('Y');

		// default selected year
		if ($selectedYear === null) {
			$selectedYear = $currentYear;
		}

		$options = "<option value=''>Please Select Year</option>\n";
		$options .= "<option value='all'>All Data</option>\n";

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
		if($_GET['select_year'] == 'all'){
			$currentYears= '1970'; 
			$nextYears = date('Y')+1;
		}else{
			$currentYears= $_GET['select_year']; 
			$nextYears = $currentYears + 1;
		}
			visited($_SERVER['REMOTE_ADDR'], "Visited:MIS Report Management/Milestone Revenue_recovery MIS Report Page | Year Selected: ".$currentYears."-".$nextYears, $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

	}else {
		$currentMonth = date('n');
		if ($currentMonth >= 4) {
			$currentYears = date('Y'); // Current year
			$nextYears = $currentYears + 1; // Next year
		} else {
			$currentYears = date('Y') - 1; // Previous year
			$nextYears = $currentYears + 1; // Adjust for next year
		}
	}
	
	
	
    ?>
    <!----------------------- Start : Your page Content ----------------------->

    <!-- Content Wrapper. Contains page content -->
    
	<div class="content-wrapper">
		<section class="content-header md_dvice">
			<div class="row">
				<div class="col-md-6 col-sm-5 col-xs-12">
					<h1 style="float:left;">Milestone Wise Receivable</h1>
				</div>
				<div class="col-md-3 col-sm-3 col-xs-12">
					<form class="mart15" method="get" action="milestone_wise_receivable.php" style="float:right; width:100%">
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
                                    <i class="fa fa-cogs"></i>Milestone Wise Receivable(FY: <?php echo $currentYears;?> - <?php echo $nextYears?>)
                                </div>
                            </div>
                            <div class="portlet-body">   
								<div class="table-scrollable" style="overflow-x:scroll;">
									<table class="table table-hover table-bordered" id="" style="font-size:12px">
										<thead>
										<tr>
											<th>Milestone Stage</th>
											<th>Total Milestone</th>
											<th>Milestone Due</th>
											<th>Milestone Not Due</th>
											<th>Milestone Received</th>
										</tr>
										</thead>

										<tbody>

										<?php

										
										/* ================= CONTRACT DATA ================= */
										$contractData = [];

										$qry = "SELECT distributor, sub_contract, receivable_amt 
												FROM contract 
												WHERE company='" . $_SESSION['company'] . "' 
												ORDER BY sno DESC";

										$res = mysqli_query($conn, $qry);

										while ($row = mysqli_fetch_assoc($res)) {
											$key = $row['distributor'] . '|' . $row['sub_contract'];

											// store latest only (because DESC order)
											if (!isset($contractData[$key])) {
												$contractData[$key] = $row['receivable_amt'];
											}
										}

										// function fetchAMCValue($customer_name, $sub_ticket) {
											// global $contractData;

											// $amc_value = '';
											// $tkt_text_val = trim(preg_replace("/[0-9]/", "", $sub_ticket));

											// if ($tkt_text_val) {
												// foreach ($contractData as $key => $value) {
													// list($dist, $sub_contract) = explode('|', $key);

													// if ($dist == $customer_name && preg_match("/$tkt_text_val/", $sub_contract)) {
														// $amc_value = $value;
														// break; // stop at first match
													// }
												// }
											// }

											// return $amc_value;
										// }

										
										function fetchAMCValue($customer_name, $tkt_id, $sub_ticket) {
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
										
										
										$sum_milestone = $sum_milestone_adj = $sum_milestone_due = $sum_milestone_not_due = $sum_milestone_received = $sum_milestone_pending = $sum_final_payment_due = $sum_final_payment_received = $sum_total_received_till_date = 0;
										
										$from_date = "$currentYears-04-01";
										$to_date = "$nextYears-03-31";

										/* ================= PRELOAD TICKETS ================= */
										$query1 = "SELECT status, script_id, cust_id, tkt_id, no_of_shares, sub_ticket, assign_to, date
												   FROM support_tktdetails 
												   WHERE company_id = '".$_SESSION['company_id']."' 
												   AND DATE(date) BETWEEN '$from_date' AND '$to_date' order by tkt_id desc";

										$result1 = mysqli_query($conn, $query1);

										$All_tickets = $ticketIds = $realticketIds = $scriptIds = array();
										$rr = 1 ;
										while ($row = mysqli_fetch_assoc($result1)) {

											if ($row['sub_ticket']) {
												if ($row['sub_ticket'] == ' A') {
													$tkt_id = $row['tkt_id'].$row['sub_ticket'];
												} else {
													$tkt_id = $row['sub_ticket'];
												}
											} else {
												$tkt_id = $row['tkt_id'];
											}

											$row['sub_ticket'] = $tkt_id;

											$All_tickets[] = $row;
											
											$ticketIds[] = $tkt_id; 
											$realticketIds[] = $row['tkt_id'];
											$scriptIds[] = $row['script_id'];
										}
										
										/* ================= CUSTOMER DATA ================= */
										$customerData = [];
										$qryCust = "SELECT email,name,contact FROM customer WHERE company='" . $_SESSION['company'] . "'";
										$res = mysqli_query($conn, $qryCust);
										while ($row = mysqli_fetch_assoc($res)) {
											$customerData[$row['email']] = $row;
										}
										// echo "<pre>";
										// print_r($customerData);
										// die;
										
										/* ================= STAGE LOGS ================= */
										$stageLogs = array();
										$res = mysqli_query($conn, "SELECT ticket_id,stage_number,cruent_status 
																   FROM stage_status_log 
																   WHERE ticket_id IN ('".implode("','",$realticketIds)."')");

										while ($r = mysqli_fetch_assoc($res)) {
											$stageLogs[$r['ticket_id']][] = $r;
										}

										/* ================= ADJUSTMENTS ================= */
										$milestone_adjustment = array();
										$res = mysqli_query($conn, "SELECT * FROM milestone_adjustment 
																   WHERE ticket_id IN ('".implode("','",$realticketIds)."') 
																   AND admin_approval = 1");

										while ($r = mysqli_fetch_assoc($res)) {
											$milestone_adjustment[$r['ticket_id']][] = $r;
										}
										

										/* ================= MILESTONES ================= */
										$milestones = array();
										$res = mysqli_query($conn, "SELECT agreement_id,milestone_stage,milestone_amount 
																   FROM stage_milestone 
																   WHERE agreement_id IN ('".implode("','",$scriptIds)."')");

										while ($r = mysqli_fetch_assoc($res)) {
											$milestones[$r['agreement_id']][] = $r;
										}
										
										/* ================= REGULATORY EXPENSE AMOUNT ================= */
	
										$qry_reg_expenses = "SELECT * FROM regulatory_expenses WHERE agreement_id IN ('" . implode("','",$scriptIds) . "') and company_id = '".$_SESSION['company_id']."'";
										$rs_reg_expenses = mysqli_query($conn, $qry_reg_expenses);   

										// Reset the milestones array for each agreement_id
										$regulatory_expenses = [];
										while ($reg_expenses = mysqli_fetch_assoc($rs_reg_expenses)) {
											$regulatory_expenses[$reg_expenses['agreement_id']][] = $reg_expenses;
										}
										/* ================= RECEIVED AMOUNT ================= */
										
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
												if (strpos($r['invoice_id'], 'MMPL') !== false) {
													$credit = $r['credit'] / 1.18;
												} else {
													$credit = $r['credit'] ;
												}
												$bankData[$r['ticket_id']] = (isset($bankData[$r['ticket_id']]) ? $bankData[$r['ticket_id']] : 0) + $credit;

												// Store details for each milestone stage
												if (!isset($milestonePayments[$r['ticket_id']][$r['milestone_stage']])) {
														$milestonePayments[$r['ticket_id']][$r['milestone_stage']] = 0;
													}

													$milestonePayments[$r['ticket_id']][$r['milestone_stage']] += $credit;
											}


										/* ================= MAIN LOOP ================= */
										$milestone_stages = [
											'Within 30 Days',
											'Within 60 Days',
											'Within 90 Days',
											'Within 120 Days',
											'Within 150 Days',
											'Within 180 Days',
											'ISR Forms',
											'RTA Confirmation',
											'SRN Approved',
											'SRN Filing'
										];

										$stageSummary = [];


										foreach($milestone_stages as $st){
											$stageSummary[$st] = [
												'total' => 0,
												'due' => 0,
												'not_due' => 0,
												'received' => 0
											];
										

											// $assignee = $row['assign_to'];
											$assignee_name = display_usernamebyuserid($assignee);
											$total_milestone = $row['total'];
											$total_pending = 0;
											$total_due = 0;
											$total_not_due = 0;
											$total_adjustment = 0;
											$total_received = 0;
											$total_received_till_date = 0;
											$final_due = 0;
											$total_amc = 0;
											$final_amount_received = $final_amt = 0;

											// $tickets = isset($All_tickets[$assignee]) ? $All_tickets[$assignee] : array();

											$milestone_stages = [
												'fresh',
												'Within 30 Days',
												'Within 60 Days',
												'Within 90 Days',
												'Within 120 Days',
												'Within 150 Days',
												'Within 180 Days',
												'ISR Forms',
												'RTA Confirmation',
												'SRN Approved',
												'SRN Filing','Final Payment','Legal Heir','Stamp Paper','Gazette','Sucession',''
											];

											$stageSummary = [];

											foreach($milestone_stages as $st){
												$stageSummary[$st] = [
													'total' => 0,
													'adjustment' => 0,
													'due' => 0,
													'not_due' => 0,
													'received' => 0
												];
											}

											/* ALL ASSIGNEES */
											// foreach($All_tickets as $assignee => $tickets){
											
											if(1 == 1){
												foreach($All_tickets as $t){

													$tkt_id       = $t['tkt_id'];
													$script_id    = $t['script_id'];
													$sub_ticket   = $t['sub_ticket'];
													
													$original_date= $t['date'];

													$after30  = date('Y-m-d', strtotime($original_date.' +30 days'));
													$after60  = date('Y-m-d', strtotime($original_date.' +60 days'));
													$after90  = date('Y-m-d', strtotime($original_date.' +90 days'));
													$after120 = date('Y-m-d', strtotime($original_date.' +120 days'));
													$after150 = date('Y-m-d', strtotime($original_date.' +150 days'));
													$after180 = date('Y-m-d', strtotime($original_date.' +180 days'));

													$logs = isset($stageLogs[$tkt_id]) ? $stageLogs[$tkt_id] : [];

													if(!empty($milestones[$script_id])){
														$amount = 0;

														foreach($milestones[$script_id] as $m){

															$stage  = $m['milestone_stage'];
															$amount = (int)$m['milestone_amount'];

															$due = false;

															foreach($logs as $log){

																if($log['stage_number']==2){

																	if($stage=='ISR Forms' &&
																	   in_array($log['cruent_status'],[
																		   'CUSTOMER PENDING',
																		   'CP (7 Days)',
																		   'CP (15 Days)',
																		   'CP (30 Days)',
																		   'CP (60 Days)'
																	   ])){
																		$due = true;
																	}

																	if($stage=='RTA Confirmation' && $log['cruent_status']=='DONE'){
																		$due = true;
																	}

																	if($stage=='SRN Filing' && $log['cruent_status']=='VR PENDING'){
																		$due = true;
																	}
																}
																
																if ($log['stage_number'] == 3) {
																	if ($stage == 'SRN Approved' && $log['cruent_status'] == 'DONE') {
																		$due = true;
																	}
																}
															}

															if($stage=='Within 30 Days' && date('Y-m-d')>$after30) $due=true;
															if($stage=='Within 60 Days' && date('Y-m-d')>$after60) $due=true;
															if($stage=='Within 90 Days' && date('Y-m-d')>$after90) $due=true;
															if($stage=='Within 120 Days' && date('Y-m-d')>$after120) $due=true;
															if($stage=='Within 150 Days' && date('Y-m-d')>$after150) $due=true;
															if($stage=='Within 180 Days' && date('Y-m-d')>$after180) $due=true;
															
															
															if (isset($milestone_adjustment[$tkt_id])) {
																foreach ($milestone_adjustment[$tkt_id] as $adj) {
																	// print_r($adj);
																	$stage = $adj['milestone_stage'];
																	$stage_adjustment[$stage] = isset($stage_adjustment[$stage]) 
																		? $stage_adjustment[$stage] + $adj['settlement_amount']
																		: $adj['settlement_amount'];
																	$amount -= $adj['settlement_amount'];
																	$stageSummary[$stage]['adjustment'] += $adj['settlement_amount'];
																	$total_adjustment += $adj['settlement_amount'];
																}
															}
															
															if($amount < 0 ){
																$amount = 0;
															}
															
															/* SUMMARY */
															$stageSummary[$stage]['total'] += $amount;
															
															$taxable = $milestonePayments[$sub_ticket][$stage] ? $milestonePayments[$sub_ticket][$stage] : 0;
															if($stage){
																$amount -= $taxable;
															}
															if($amount < 0){
																$amount = 0;
															}
															
															
															if($due){
																$stageSummary[$stage]['due'] += $amount;
															}else{
																$stageSummary[$stage]['not_due'] += $amount;
															}

															/* RECEIVED 
															if(!empty($milestonePayments[$sub_ticket][$stage])){

																$last = end($milestonePayments[$sub_ticket][$stage]);

																if(strpos($last['invoice_id'],'MMPL') !== false){
																	$taxable = $last['credit'] / 1.18;
																}else{
																	$taxable = $last['credit'];
																}

																$taxable = (int)$taxable;

																if($taxable > 0 && $due){
																}
															}*/
															
															$stageSummary[$stage]['received'] += $taxable;
														}
													}
												}
											}

											$pending = $total_due - $total_received;
											if($total_milestone > 0){
												$sum_milestone += $total_milestone;
											}
											$sum_milestone_adj += $total_adjustment;
											$sum_milestone_due += $total_due;
											$sum_milestone_not_due += $total_not_due;
											$sum_milestone_received += $total_received;
											$sum_milestone_pending += $total_pending;
											$sum_final_payment_due += $final_due;
											$sum_final_payment_received += $final_amount_received;
											$sum_total_received_till_date += $total_received_till_date;
											
											// $milestone_stages = ['Within 30 Days','Within 60 Days','Within 90 Days','Within 120 Days','Within 150 Days','Within 180 Days','ISR Forms','RTA Confirmation','SRN Approved','SRN Filing'];
										?>

										<?php } ?>
										
										<?php
										// print_r($stageSummary);
											$grandTotal = $grandDue = $grandNotDue = $grandReceived = 0;

											foreach($milestone_stages as $stage){

												$total     = $stageSummary[$stage]['total'];
												$due       = $stageSummary[$stage]['due'];
												$not_due   = $stageSummary[$stage]['not_due'];
												$received  = $stageSummary[$stage]['received'];

												$grandTotal += $total;
												$grandDue += $due;
												$grandNotDue += $not_due;
												$grandReceived += $received;

												echo "<tr>";
												echo "<td>$stage</td>";
												echo "<td>".round($total,2)."</td>";
												echo "<td>".round($due,2)."</td>";
												echo "<td>".round($not_due,2)."</td>";
												echo "<td>".round($received,2)."</td>";
												echo "</tr>";
											}
											?>

											<tr>
												<th>Total</th>
												<th><?= round($grandTotal,2) ?></th>
												<th><?= round($grandDue,2) ?></th>
												<th><?= round($grandNotDue,2) ?></th>
												<th><?= round($grandReceived,2) ?></th>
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





