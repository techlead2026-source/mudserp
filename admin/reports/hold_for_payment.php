<!DOCTYPE html>
<?php

// error_reporting(E_ALL);
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');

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
	
	function generateFinancialYearOptions($startYear = 2015, $selectedYear = 'all'){
		$currentYear = date('Y');

		// default selected year
		if ($selectedYear === null) {
			$selectedYear = $currentYear;
		}

		$options = "<option value=''>Please Select Year</option>\n";
		$options .= "<option  selected value='all'>All Data</option>\n";

		for ($year = $currentYear; $year >= $startYear; $year--) {
			$nextYear = $year + 1;

			if ($year == $selectedYear) {
				$selected = "selected='selected'";
			} else {
				$selected = "";
			}

			$options .= "<option value='".$year."'".$selected.">".$year."-".$nextYear."</option>\n";
		}

		return $options;
	}


	if(isset($_GET['submit'])){
		if($_GET['select_year'] == 'all'){
			$currentYears= '2000'; 
			$nextYears = date('Y')+1;
		}else{
			$currentYears= $_GET['select_year']; 
			$nextYears = $currentYears + 1;
		}
			visited($_SERVER['REMOTE_ADDR'], "Visited:MIS Report Management/Milestone Revenue_recovery MIS Report Page | Year Selected: ".$currentYears."-".$nextYears, $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

	}else {
		$currentYears= '2000'; 
		$nextYears = date('Y')+1;
		
	}
	
	
	
    ?>
    <!----------------------- Start : Your page Content ----------------------->

    <!-- Content Wrapper. Contains page content -->
    
	<div class="content-wrapper">
		<section class="content-header md_dvice">
			<div class="row">
				<div class="col-md-6 col-sm-5 col-xs-12">
					<h1 style="float:left;">Hold For Payment</h1>
				</div>
				<div class="col-md-3 col-sm-3 col-xs-12">
					<form class="mart15" method="get" action="hold_for_payment.php" style="float:right; width:100%">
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
											$selectedYear = 'all';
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
                                    <i class="fa fa-cogs"></i>Hold For Payment(FY: <?php echo $currentYears;?> - <?php echo $nextYears?>)
                                </div>
                            </div>
                            <div class="portlet-body">   
								<div class="table-scrollable" style="overflow-x:scroll;">
									<table class="table table-hover table-bordered" id="" style="font-size:12px">
										<thead>
										<tr>
											<th>#</th>
											<th>Stage</th>
											<th>No. of Tickets</th>
											<th>No. of Customers</th>
											<th>Value of Customers</th>
										</tr>
										</thead>

										<tbody>

										<?php

											$from_date  = $currentYears . "-04-01";
											$to_date    = $nextYears . "-03-31";
											$company_id = $_SESSION['company_id'];
											
											$All_tickets = $ticketIds = $realticketIds = $scriptIds = array();

											$qry = "SELECT 
													std.tkt_id,
													std.sub_ticket,
													std.script_id,
													std.status,
													std.cust_id,
													std.no_of_shares,
													std.assign_to,
													std.date,
													ssm.stage2,
													ssm.stage3,
													ssm.stage5
												FROM stage_master_status ssm
												INNER JOIN support_tktdetails std 
													ON std.tkt_id = ssm.cust_id
												WHERE ssm.company_id = '$company_id'
												AND DATE(std.date) BETWEEN '$from_date' AND '$to_date'
												AND (
													ssm.stage2 = 'Hold For Payment' 
													OR ssm.stage3 = 'Hold For Payment' 
													OR ssm.stage5 = 'Hold For Payment'
												)";

											$res = mysqli_query($conn, $qry);

											$data = [
												'stage2' => ['ticket_count' => 0, 'customer_count' => 0, 'tickets' => []],
												'stage3' => ['ticket_count' => 0, 'customer_count' => 0, 'tickets' => []],
												'stage5' => ['ticket_count' => 0, 'customer_count' => 0, 'tickets' => []]
											];

											while ($row = mysqli_fetch_assoc($res)) {

												foreach ([2,3,5] as $s) {
													// echo $row['stage'.$s];
													if ($row['stage'.$s] == 'HOLD FOR PAYMENT') {

														$key = 'stage'.$s;

														$data[$key]['ticket_count']++;

														if (substr($row['sub_ticket'], -1) == 'A') {
															$data[$key]['customer_count']++;
														}

														$data[$key]['tickets'][] = [
															'tkt_id' => $row['tkt_id'],
															'sub_ticket' => $row['sub_ticket']
														];
														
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

														
														// $all_tickets[] = $tkt_id; 
														$realticketIds[] = $row['tkt_id'];
														$scriptIds[] = $row['script_id'];
														$all_tickets[] = $row;
													}
												}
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
												$bankData[$r['ticket_id']] = 
													(isset($bankData[$r['ticket_id']]) ? $bankData[$r['ticket_id']] : 0) + $r['credit'];

												// Store details for each milestone stage
												$milestonePayments[$r['ticket_id']][$r['milestone_stage']][] = [
													'credit'      => $r['credit'],
													'gst_percent' => $r['gst_percent'],
													'invoice_id'  => $r['invoice_id']
												];
											}
											// echo "<pre>";
											// print_r($all_tickets);
											
											$total_due_arr = [];
											$total_due = $total_received  = $total_pending  = 0;
											foreach ($all_tickets as $t) {

												$tkt_id = $t['tkt_id'];
												$script_id = $t['script_id'];
												$sub_ticket = $t['sub_ticket'];
												$original_date = $t['date'];

												/* DATE CALC */
												$after30  = date('Y-m-d', strtotime($original_date.' +30 days'));
												$after60  = date('Y-m-d', strtotime($original_date.' +60 days'));
												$after90  = date('Y-m-d', strtotime($original_date.' +90 days'));
												$after120 = date('Y-m-d', strtotime($original_date.' +120 days'));
												$after150 = date('Y-m-d', strtotime($original_date.' +150 days'));
												$after180 = date('Y-m-d', strtotime($original_date.' +180 days'));

												/* STAGE ADJUSTMENT MAP */
												$stage_adjustment = array();

												if (isset($milestone_adjustment[$tkt_id])) {
													foreach ($milestone_adjustment[$tkt_id] as $adj) {
														$stage = $adj['milestone_stage'];
														$stage_adjustment[$stage] = isset($stage_adjustment[$stage]) 
															? $stage_adjustment[$stage] + $adj['settlement_amount']
															: $adj['settlement_amount'];

														$total_adjustment += $adj['settlement_amount'];
													}
												}
												
												if (isset($milestone_adjustment['Final Payment'])) {
													foreach ($milestone_adjustment[$tkt_id] as $adj) {
														$stage = 'Final Payment';
														$stage_adjustment[$stage] = isset($stage_adjustment[$stage]) 
															? $stage_adjustment[$stage] + $adj['settlement_amount']
															: $adj['settlement_amount'];

														$final_payment_adjustment += $adj['settlement_amount'];
													}
												}

												$logs = isset($stageLogs[$tkt_id]) ? $stageLogs[$tkt_id] : array();
												$used_adjustment = array();

												if (!empty($milestones[$script_id])) {
													foreach ($milestones[$script_id] as $m) {

														$stage = $m['milestone_stage'];
														$amount = $m['milestone_amount'];

														/* APPLY ADJUSTMENT */
														if (isset($stage_adjustment[$stage])) {

															if (!isset($used_adjustment[$stage])) {
																$used_adjustment[$stage] = 0;
															}

															$remaining = $stage_adjustment[$stage] - $used_adjustment[$stage];

															if ($remaining > 0) {
																$deduct = min($amount, $remaining);
																$amount -= $deduct;
																$used_adjustment[$stage] += $deduct;
															}
														}

														/* DUE LOGIC */
														$due = false;

														foreach ($logs as $log) {
															if ($log['stage_number'] == 2) {

																if ($stage == 'ISR Forms' && in_array($log['cruent_status'],
																	array('CUSTOMER PENDING','CP (7 Days)','CP (15 Days)','CP (30 Days)','CP (60 Days)'))) {
																	$due = true;
																}

																if ($stage == 'RTA Confirmation' && $log['cruent_status'] == 'DONE') {
																	$due = true;
																}

																if ($stage == 'SRN Filing' && $log['cruent_status'] == 'VR PENDING') {
																	$due = true;
																}
															}
															if ($log['stage_number'] == 3) {
																if ($stage == 'SRN Approved' && $log['cruent_status'] == 'DONE') {
																	$due = true;
																}
															}
														}

														/* DATE BASED */
														if ($stage == 'Within 30 Days' && date('Y-m-d') > $after30) $due = true;
														if ($stage == 'Within 60 Days' && date('Y-m-d') > $after60) $due = true;
														if ($stage == 'Within 90 Days' && date('Y-m-d') > $after90) $due = true;
														if ($stage == 'Within 120 Days' && date('Y-m-d') > $after120) $due = true;
														if ($stage == 'Within 150 Days' && date('Y-m-d') > $after150) $due = true;
														if ($stage == 'Within 180 Days' && date('Y-m-d') > $after180) $due = true;

														/* FINAL ADD */
														if ($due) {
															if($amount > 0){
																$total_due += $amount;
															}
														} else {
															if($amount > 0){
																$total_not_due += $amount;
															}
														}
														
														
														
													}
												}
												$total_due_arr[$tkt_id] = $total_due; 
											}  
											
											
											foreach ([2,3,5] as $s) {
											?>
											<tr>
												<td><?= $s ?></td>
												<td><?= "Stage ".$s ?></td>
												<td><?= $data['stage'.$s]['ticket_count'] ?></td>
												<td><?= $data['stage'.$s]['customer_count'] ?></td>
												<td>
													<?php
													$amm = 0;
													foreach ($data['stage'.$s]['tickets'] as $t) {
														$amm += $t['tkt_id'];
													}
													echo $amm;
													
													$tick_count += $data['stage'.$s]['ticket_count'];
													$cust_count += $data['stage'.$s]['customer_count'];
													$total_amm += $amm;
													
													?>
												</td>
											</tr>
											<?php } ?>
											<tr>
												<th>Total</th>
												<td></td>
												<td><b><?= $tick_count?></b></td>
												<td><b><?= $cust_count?></b></td>
												<td><b><?= $total_amm?></b></td>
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





