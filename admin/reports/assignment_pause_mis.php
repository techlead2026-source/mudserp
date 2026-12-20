
<?php
  
include_once "chklogin.php";

if ($val == 1) {
	
	$company_id = $_SESSION['company_id'];
	$company = $_SESSION['company'];
	 
	 
	include_once "includes/report_functions.php";
		
	// ini_set('display_errors', 1);
	// ini_set('display_startup_errors', 1);
	// error_reporting(E_ALL);

    visited(
        $_SERVER["REMOTE_ADDR"],
        "Visited:View Assignment Pause report page",
        $_SERVER["REQUEST_URI"],
        $_SERVER["HTTP_REFERER"]
    );

    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//
    //---------------------------------------------------------------//
    /* ------------- */ include_once "head.php"; /* ---------- */
    /* ------------- */ include_once "header.php"; /* ---------- */
    /* ------------- */ include_once "sidebar.php"; /* ---------- */
    //==============================================================//


	
	
	
	
	if(isset($_GET['submit'])){
		if($_GET['select_year'] == 'all'){
			$currentYears= '1970'; 
			$nextYears = date('Y')+1;
		}else{
			$currentYears= $_GET['select_year']; 
			$nextYears = $currentYears + 1;
		}
			visited($_SERVER['REMOTE_ADDR'], "Visited:MIS Report Management/Assignment Pause report Page | Year Selected: ".$currentYears."-".$nextYears, $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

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
	
	$status = [];
	 
	$query_status = "SELECT DISTINCT(status) FROM `support_tktdetails` WHERE company_id = '$company_id' ORDER BY status ASC;";
	$result_status = mysqli_query($conn, $query_status) or die (mysqli_error($conn));
	while ($row_status = mysqli_fetch_assoc($result_status)) {
		$status[] = $row_status['status'];
	}
	
	
	
	$currentYear = $currentYears;
	$nextYear    = $nextYears;
	
	
	$Assigned 			= [];
	$Closed 			= [];
	$Reopen 			= [];
	$Open 				= [];
	$All_tickets 		= [];
	
	
	$query1="select status,script_id,cust_id,tkt_id,no_of_shares,sub_ticket,date,name_of_script from support_tktdetails where company_id = '".$company_id."' and DATE(date) between '$currentYears-04-01' and '$nextYears-03-31' and status IN ('" . implode("','",$status) . "')";
	$result1 = mysqli_query($conn, $query1) or die (mysqli_error($conn));
	while ($row = mysqli_fetch_assoc($result1)) {
		
		if ($row['sub_ticket']) {
			if ($row['sub_ticket'] == ' A') {
				$sub_ticket = $row['tkt_id'].$row['sub_ticket'];
			}else{
				$sub_ticket = $row['sub_ticket'];
			}
		}else{
			$sub_ticket = $row['tkt_id'];
		}
		  
		$row['sub_ticket'] = $sub_ticket;
		
        $tickets[] = $row;
		
        $ticketIds[] = $sub_ticket; 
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
	
	$qrytransv211 = "SELECT no_of_shares_as_per_rta,cust_id FROM stage_master_status where cust_id IN ('" . implode("','",$realticketIds) . "')  AND company_id = '".$company_id."'";
	$rstransv211 = mysql_query($qrytransv211, $db) or die(mysql_error($db));
	while($row111 = mysql_fetch_assoc($rstransv211)){
		$no_of_shares_as_per_rtas[$row111['cust_id']] = ($row111['no_of_shares_as_per_rta'] != NULL) ? (float)$row111['no_of_shares_as_per_rta'] : 0; 
	}
	
	

    //=================== Preload stage logs ============================//
    $stageLogs = [];
    $query = "SELECT ticket_id,stage_number,cruent_status 
              FROM stage_status_log WHERE status_type = '0' AND ticket_id IN ('" . implode("','",$realticketIds) . "')";
    $res = mysqli_query($conn, $query);
    while ($r = mysqli_fetch_assoc($res)) {
        $stageLogs[$r['ticket_id']][] = $r;
    }
	
	
	/* -------------------- PRELOAD CUSTOMER DATA -------------------- */
    $customerData = [];
    $qryCust = "SELECT email,name,contact,sno FROM customer WHERE company='" . $company . "'";
    $res = mysqli_query($conn, $qryCust);
    while ($row = mysqli_fetch_assoc($res)) {
        $customerData[$row['email']] = $row;
    }
	
	
    //======================= Preload invoices ==================================//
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
	
	
	//=====================Bank data========================================//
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

	//======================= Preload regulatory expenses ================================//
	
	$qry_reg_expenses = "SELECT * FROM regulatory_expenses WHERE agreement_id IN ('" . implode("','",$scriptIds) . "') and company_id = '".$company_id."'";
	$rs_reg_expenses = mysqli_query($conn, $qry_reg_expenses);   

	// Reset the milestones array for each agreement_id
	$regulatory_expenses = [];
	$total_regexp = 0;
	while ($reg_expenses = mysqli_fetch_assoc($rs_reg_expenses)) {
		$regulatory_expenses[$reg_expenses['agreement_id']][] = $reg_expenses;
	}
	
	
	//==============================BANK DATA=======================//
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
	
	

	//================== Preload MILESTONES==============================//
    $milestones = [];
    $query = "SELECT agreement_id,milestone_date,milestone_stage,milestone_amount 
              FROM stage_milestone WHERE agreement_id IN ('" . implode("','",$scriptIds) . "')";
    $res = mysqli_query($conn, $query);
    while ($r = mysqli_fetch_assoc($res)) {
        $milestones[$r['agreement_id']][] = $r;
    }
	
	

	//================== Preload milestone adjustment ======================//

	$milestone_adjustment = array();
	$settlement_data = array(); 

	$res = mysqli_query($conn, "
		SELECT ticket_id, milestone_stage, settlement_amount
		FROM milestone_adjustment
		WHERE ticket_id IN ('".implode("','",$realticketIds)."')
		AND admin_approval = 1
	");

	while ($r = mysqli_fetch_assoc($res)) {

		// Total settlement per ticket
		if (isset($settlement_data[$r['ticket_id']])) {
			$settlement_data[$r['ticket_id']] += $r['settlement_amount'];
		} else {
			$settlement_data[$r['ticket_id']] = $r['settlement_amount'];
		}

		// Settlement per ticket + stage
		if (!isset($milestone_adjustment[$r['ticket_id']])) {
			$milestone_adjustment[$r['ticket_id']] = array();
		}

		if (isset($milestone_adjustment[$r['ticket_id']][$r['milestone_stage']])) {
			$milestone_adjustment[$r['ticket_id']][$r['milestone_stage']] += $r['settlement_amount'];
		} else {
			$milestone_adjustment[$r['ticket_id']][$r['milestone_stage']] = $r['settlement_amount'];
		}
	}
	
	// print_r($settlement_data);
	 
	 
	//=======================Preload Contract DATA=======================//
	
	$contractData = array();
	$contractTktData = array(); 

	$qry = "SELECT customer_id, distributor, sub_contract, receivable_amt,script_id,tkt_id
			FROM contract
			WHERE company='" . $_SESSION['company'] . "'
			ORDER BY sno DESC";

	$res = mysqli_query($conn, $qry);

	while ($row = mysqli_fetch_assoc($res)) {

		$customer_id  = trim($row['customer_id']);
		$sub_contract = trim($row['sub_contract']);
		$tkt_id = trim($row['tkt_id']);

		// keep only latest record
		if (!isset($contractData[$customer_id])) {

			$contractData[$customer_id] = array();
		}

		// latest first because DESC
		$contractData[$customer_id][] = array(
			'sub_contract'   => $sub_contract,
			'receivable_amt' => $row['receivable_amt']
		);
		 
		
	}
	
	

    
    ?>
    <!----------------------- Start : Your page Content ----------------------->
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
											$sum_agreement_value = 0 ;
											$sum_rta_value = 0 ;
											$sum_amc = 0 ;
											$sum_total_bank_balance = 0 ;
											$sum_total_milestone_amt_due = 0 ;
											$sum_settlement_value = 0 ;
											$sum_total_milestone_not_due = 0 ;
											$sum_total_final_payment_due = 0 ;
											 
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
														
														$tkt_id = $row['tkt_id'];
														$sub_ticket = $row['sub_ticket'];
														$script_id = $row['script_id'];
														
														/********************SHARES AS PER AGREEMENT START*******************/
														
														$last_pricee = isset($last_pricees[$row['name_of_script']]) ? $last_pricees[$row['name_of_script']] : 0;
														$valuation_result = $row['no_of_shares'] * $last_pricee; 
														$agreement_value += $valuation_result;
														
														/********************SHARES AS PER AGREEMENT END*******************/
														
														
														/********************SHARES AS PER RTA START*********************/
														
														$no_of_shares_as_per_rta = isset($no_of_shares_as_per_rtas[$row['tkt_id']]) ? $no_of_shares_as_per_rtas[$row['tkt_id']] : 0;
														$valuation_result_rta = (int)$last_pricee * (int)$no_of_shares_as_per_rta;
														$rta_value += $valuation_result_rta;
														
														/********************SHARES AS PER RTA END*******************/
														
														//===================Settlement  Amount START=======================//
														
														$total_adjustment += isset($settlement_data[$tkt_id]) ? $settlement_data[$tkt_id] : 0;
														
														

														//===================Settlement  Amount END=======================//
														
														
														/********************AMC VALUE START*******************/
														$total_regexp = 0;
														
														if(!empty($regulatory_expenses[$row['script_id']])){
															foreach($regulatory_expenses[$row['script_id']] as $regulatory_expense){
																$document_name .= $regulatory_expense['document_type'].' '.$regulatory_expense['prepared_by'] .' '.$regulatory_expense['expense_amount'].' | ';
																$total_regexp += $regulatory_expense['expense_amount']; 
															}
														}
														
														$customer = $customerData[$row['cust_id']] ? $customerData[$row['cust_id']] : ['name'=>'Unknown','contact'=>'Unknown','sno'=>'0'];
														
														
														
														$amc_value = fetchAMCValue_new($customer['sno'],$sub_ticket,$contractData);
														
														$amc_value = $amc_value + $total_regexp;
														
														$amc += $amc_value;
														
														
														
														/********************AMC VALUE END*******************/
														
														
														/********************BANK BALANCE START*******************/
														
														$invoice_balance = isset($invoiceData[$sub_ticket]['balance']) ? $invoiceData[$sub_ticket]['balance'] : 0;
														
														$gst_amount = isset($invoiceData[$sub_ticket]['gst']) ? $invoiceData[$sub_ticket]['gst'] : 0;
														
														$bank_balance = isset($bankData[$sub_ticket]) ? $bankData[$sub_ticket] : 0;

														$total_bank_balance += $bank_balance;
														
														/********************BANK BALANCE END*******************/
														
														
														/********************MILESTONE CALCULATION START*******************/
														
														// Har ticket ke liye total amount reset
														$total_received = $total_milestone = $milestone_amt_due = $milestone_not_due = $milestone_received = 0;

														if(!empty($milestones[$script_id])) {

															$original_date = $row['date'];
															$after30 = date('Y-m-d', strtotime($original_date . ' +30 days'));
															$after60 = date('Y-m-d', strtotime($original_date . ' +60 days'));
															$after90 = date('Y-m-d', strtotime($original_date . ' +90 days'));
															$after120 = date('Y-m-d', strtotime($original_date . ' +120 days'));
															$after150 = date('Y-m-d', strtotime($original_date . ' +150 days'));
															$after180 = date('Y-m-d', strtotime($original_date . ' +180 days'));
	
															foreach ($milestones[$script_id] as $m) {

																$amount = isset($m['milestone_amount']) ? (float)$m['milestone_amount'] : 0;

																$total_milestone += $amount;

																// Check whether this milestone is due
																$due = isMilestoneDue($m['milestone_stage'], $tkt_id, $row['date'], $stageLogs );

																// ---------------- Received Amount ----------------

																$received = 0;
																$adjustment = 0;

																if (isset($milestone_adjustment[$tkt_id][$m['milestone_stage']])) {
																	$adjustment = $milestone_adjustment[$tkt_id][$m['milestone_stage']];
																}

																if (!empty($m['milestone_stage']) && isset($milestonePayments[$sub_ticket][$m['milestone_stage']])) {
																	$received = (float)$milestonePayments[$sub_ticket][$m['milestone_stage']];
																}

																$total_received += $received;
																
																// Remaining Amount
																$balance = max(0, $amount - $received - $adjustment);

																// Due / Not Due
																if ($due) {
																	$milestone_amt_due += $balance;
																} else {
																	$milestone_not_due += $balance;
																}
															}

															// Sirf ek baar print hoga har ticket ke liye
														   // echo "Ticket : ".$sub_ticket." => Total Received : ".round($total_received,2)."<br>";
														}

														$total_milestone_amt_due += $milestone_amt_due;
														$total_milestone_not_due += $milestone_not_due;
														
														$final_due_amount = calculateFinalPaymentDue(
															$tkt_id,
															$sub_ticket,
															$amc_value,
															$bank_balance,
															$stageLogs,
															$milestone_adjustment,
															$milestonePayments
														);

														$final_due += $final_due_amount;;
														$total_final_payment_due += $final_due_amount;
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
											$sum_total_milestone_amt_due += $total_milestone_amt_due;
											$sum_settlement_value += $total_adjustment;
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





