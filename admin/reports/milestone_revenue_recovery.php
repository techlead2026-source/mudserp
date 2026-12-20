<!DOCTYPE html>
<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once "chklogin.php";

if ($val == 1) {

    visited(
        $_SERVER["REMOTE_ADDR"],
        "Visited:MIS Reports : Milestone Revenue Recovery",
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
	
	
	 
	//====================IS FINAL PAYMENT DUE START====================//
	function calculateFinalPaymentDue(
		$tkt_id,
		$sub_ticket,
		$amc_value,
		$bank_balance,
		$stageLogs,
		$milestone_adjustment,
		$milestonePayments
	) {

		$total_receivable = 0;

		// Check whether Final Payment is due
		if (!empty($stageLogs[$tkt_id])) {

			foreach ($stageLogs[$tkt_id] as $log) {

				if (
					$log['stage_number'] == 7 &&
					in_array($log['cruent_status'], array('LOC RECEIVED', 'CREDITED'))
				) {

					$total_receivable = $amc_value - $bank_balance;
					break;
				}
			}
		}

		if ($total_receivable < 0) {
			$total_receivable = 0;
		}

		// Settlement Adjustment
		$adjustment = 0;

		if (isset($milestone_adjustment[$tkt_id]['Final Payment'])) {
			$adjustment = (float)$milestone_adjustment[$tkt_id]['Final Payment'];
		}

		// Final Payment Received
		$received = 0;

		if (isset($milestonePayments[$sub_ticket]['Final Payment'])) {
			$received = (float)$milestonePayments[$sub_ticket]['Final Payment'];
		}

		// Balance
		$balance = max(0, $total_receivable - $received - $adjustment);

		return $balance;
	}
	//====================IS FINAL PAYMENT DUE END====================//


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
	<style>
		.dt-buttons{
			display:none;
		}
	</style>
    <!----------------------- Start : Your page Content ----------------------->

    <!-- Content Wrapper. Contains page content -->
    
	<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
	<link rel="stylesheet" href="https://cdn.datatables.net/fixedcolumns/4.3.0/css/fixedColumns.dataTables.min.css">
	<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
	

	<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/fixedcolumns/4.3.0/js/dataTables.fixedColumns.min.js"></script> 
	<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
	 
	<div class="content-wrapper">
		<section class="content-header md_dvice">
			<div class="row">
				<div class="col-md-6 col-sm-5 col-xs-12">
					<h1 style="float:left;">Milestone Revenue Recovery MIS</h1>
				</div>
				<div class="col-md-3 col-sm-3 col-xs-12">
					<form class="mart15" method="get" action="milestone_revenue_recovery.php" style="float:right; width:100%">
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
		
		<?php if(has_permissions('download_milestone_revenue')){?>
		<div class="row">
            <div class="col-md-1" style="float:right">
			<!--
             <form action="download_milestone_revenue.php" method="GET"> 
			  <input type="hidden" name="select_year" value="<?php echo $_GET['select_year']; ?>">
			  <button type="submit" class="dow-btn" title="All Data" value="Export Customer Details"><i class="fa fa-download"></i></button>
			</form>-->
			<button type="button" id="downloadCSV" class="dow-btn">
				<i class="fa fa-download"></i>
			</button>
          </div> 
         </div>
		<?php } ?>

        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Milestone Revenue Recovery MIS(FY: <?php echo $currentYears;?> - <?php echo $nextYears?>)
                                </div>
                            </div>
                            <div class="portlet-body">   
								<div class="table-scrollable" style="overflow-x:scroll;">
									<table class="table table-hover table-bordered display nowrap" id="teamTable" style="width:100%">
										<thead>
										<tr>
											<th>Team</th>
											<th>Total AMC</th>
											<th>Payment Received Till Date</th>
											<th>Total Milestone</th>
											<th>Milestone Settlement</th>
											<th>Milestone Due</th>
											<th>Milestone Not Due</th>
											<th>Milestone Received</th>
											<th>Pending Milestone</th>
											<th>Final Payment Dues</th>
											<th>Final Payment Received</th>
											<th>Final Not Dues</th>
										</tr>
										</thead>

										<tbody>

										<?php


																/* ================= PRELOAD + ASSIGNEE TOTALS ================= */
						$companyId = (int)$_SESSION['company_id'];
						$companyName = mysqli_real_escape_string($conn, $_SESSION['company']);
						$fromDate = $currentYears . '-04-01';
						$toDate = $nextYears . '-03-31';
						$today = date('Y-m-d');

						function mr_fetch_rows($conn, $sql)
						{
							$result = mysqli_query($conn, $sql);
							if (!$result) {
								die(mysqli_error($conn));
							}
							$rows = array();
							while ($row = mysqli_fetch_assoc($result)) {
								$rows[] = $row;
							}
							return $rows;
						}

						function mr_in_list($conn, $values)
						{
							$clean = array();
							foreach ($values as $value) {
								$value = trim((string)$value);
								if ($value !== '') {
									$clean[$value] = "'" . mysqli_real_escape_string($conn, $value) . "'";
								}
							}
							return php8_count($clean) ? implode(',', $clean) : "''";
						}

						function mr_get_amc($customerName, $ticketId, $contractsByCustomer)
						{
							$letters = strtoupper(preg_replace('/[0-9\\s]+/', '', trim((string)$ticketId)));
							if ($letters === '' || !preg_match('/^[A-Z]+$/', $letters)) {
								return 0;
							}
							$key = strtolower(trim((string)$customerName));
							if (!isset($contractsByCustomer[$key])) {
								return 0;
							}
							$pattern = '/^[0-9\\s]*' . preg_quote($letters, '/') . '[0-9\\s]*$/iD';
							foreach ($contractsByCustomer[$key] as $contract) {
								if (preg_match($pattern, trim((string)$contract['sub_contract']))) {
									return (float)$contract['receivable_amt'];
								}
							}
							return 0;
						}

						/* One ticket list drives every preload and every aggregate. */
						$ticketsByAssignee = array();
						$allTicketIds = array();
						$realTicketIds = array();
						$scriptIds = array();
						$ticketRows = mr_fetch_rows($conn, "SELECT status, script_id, cust_id, tkt_id, no_of_shares, sub_ticket, assign_to, date
							FROM support_tktdetails
							WHERE company_id = '$companyId'
							AND DATE(date) BETWEEN '$fromDate' AND '$toDate'
							ORDER BY tkt_id DESC");

						foreach ($ticketRows as $ticket) {
							$displayTicket = trim((string)$ticket['tkt_id']);
							$subTicket = trim((string)$ticket['sub_ticket']);
							if ($subTicket !== '') {
								$displayTicket = ($subTicket === ' A') ? $displayTicket . $subTicket : $subTicket;
							}
							$ticket['display_ticket'] = $displayTicket;
							$ticket['sub_ticket'] = $displayTicket;
							$assignee = (string)$ticket['assign_to'];
							$ticketsByAssignee[$assignee][] = $ticket;
							$allTicketIds[] = $displayTicket;
							$realTicketIds[] = $ticket['tkt_id'];
							$scriptIds[] = $ticket['script_id'];
						}

						$ticketIdList = mr_in_list($conn, $allTicketIds);
						$realTicketIdList = mr_in_list($conn, $realTicketIds);
						$scriptIdList = mr_in_list($conn, $scriptIds);

						/* Customer names are used exactly as the Revenue Due Master contract lookup. */
						$customerByEmail = array();
						$customerRows = mr_fetch_rows($conn, "SELECT email, name, sno FROM customer WHERE company = '$companyName'");
						foreach ($customerRows as $customer) {
							$customerByEmail[trim((string)$customer['email'])] = $customer;
						}

						$contractsByCustomer = array();
						$contractRows = mr_fetch_rows($conn, "SELECT distributor, sub_contract, receivable_amt, sno
							FROM contract WHERE company = '$companyName' ORDER BY sno DESC");
						foreach ($contractRows as $contract) {
							$key = strtolower(trim((string)$contract['distributor']));
							if ($key !== '') {
								$contractsByCustomer[$key][] = $contract;
							}
						}

						$stageLogs = array();
						$stageRows = mr_fetch_rows($conn, "SELECT ticket_id, stage_number, cruent_status
							FROM stage_status_log WHERE status_type = '0' AND ticket_id IN ($realTicketIdList)");
						foreach ($stageRows as $stageRow) {
							$stageLogs[trim((string)$stageRow['ticket_id'])][] = $stageRow;
						}

						$milestonesByScript = array();
						$milestoneRows = mr_fetch_rows($conn, "SELECT agreement_id, milestone_stage, milestone_amount
							FROM stage_milestone WHERE agreement_id IN ($scriptIdList)");
						foreach ($milestoneRows as $milestone) {
							$milestonesByScript[trim((string)$milestone['agreement_id'])][] = $milestone;
						}

						$settlementsByTicketStage = array();
						$finalSettlementByTicket = array();
						$settlementRows = mr_fetch_rows($conn, "SELECT sub_ticket, milestone_stage, settlement_amount
							FROM milestone_adjustment
							WHERE admin_approval = '1' AND company_id = '$companyId'");
						foreach ($settlementRows as $settlement) {
							$keyTicket = trim((string)$settlement['sub_ticket']);
							$keyStage = trim((string)$settlement['milestone_stage']);
							if (!isset($settlementsByTicketStage[$keyTicket][$keyStage])) {
								$settlementsByTicketStage[$keyTicket][$keyStage] = 0;
							}
							$settlementsByTicketStage[$keyTicket][$keyStage] += (float)$settlement['settlement_amount'];
							if ($keyStage === 'Final Payment') {
								if (!isset($finalSettlementByTicket[$keyTicket])) {
									$finalSettlementByTicket[$keyTicket] = 0;
								}
								$finalSettlementByTicket[$keyTicket] += (float)$settlement['settlement_amount'];
							}
						}

						$paymentByTicketStage = array();
						$bankTotalByTicket = array();
						$paymentRows = mr_fetch_rows($conn, "SELECT ticket_id, credit, milestone_stage, invoice_id FROM bank_trans_with_ticket
							WHERE company = '$companyName' AND ticket_id IN ($ticketIdList)
							UNION ALL
							SELECT ticket_id, credit, milestone_stage, invoice_id FROM bank_trans_with_ticket_split
							WHERE company = '$companyName' AND ticket_id IN ($ticketIdList)");
						foreach ($paymentRows as $payment) {
							$keyTicket = trim((string)$payment['ticket_id']);
							$stage = trim((string)$payment['milestone_stage']);
							$credit = (float)$payment['credit'];
							if (strpos((string)$payment['invoice_id'], 'MMPL') !== false) {
								$credit = $credit / 1.18;
							}
							if (!isset($bankTotalByTicket[$keyTicket])) {
								$bankTotalByTicket[$keyTicket] = 0;
							}
							$bankTotalByTicket[$keyTicket] += $credit;
							if (!isset($paymentByTicketStage[$keyTicket][$stage])) {
								$paymentByTicketStage[$keyTicket][$stage] = 0;
							}
							$paymentByTicketStage[$keyTicket][$stage] += $credit;
						}

						$refundByTicket = array();
						$refundRows = mr_fetch_rows($conn, "SELECT ticket_id, SUM(debit) AS refund_amt
							FROM bank_trans_with_ticket
							WHERE company_id = '$companyId' AND credit_not_id IS NOT NULL AND ticket_id IN ($ticketIdList)
							GROUP BY ticket_id");
						foreach ($refundRows as $refund) {
							$refundByTicket[trim((string)$refund['ticket_id'])] = (float)$refund['refund_amt'];
						}

						$regExpenseByScript = array();
						$regRows = mr_fetch_rows($conn, "SELECT agreement_id, expense_amount FROM regulatory_expenses
							WHERE company_id = '$companyId' AND agreement_id IN ($scriptIdList)");
						foreach ($regRows as $regExpense) {
							$keyScript = trim((string)$regExpense['agreement_id']);
							if (!isset($regExpenseByScript[$keyScript])) {
								$regExpenseByScript[$keyScript] = 0;
							}
							$regExpenseByScript[$keyScript] += (float)$regExpense['expense_amount'];
						}

						$sum_milestone = $sum_milestone_adj = $sum_milestone_due = $sum_milestone_not_due = 0;
						$sum_milestone_received = $sum_milestone_pending = $sum_final_payment_due = 0;
						$sum_final_payment_received = $sum_total_received_till_date = $sum_total_amc = $sum_final_not_due = 0;

						foreach ($ticketsByAssignee as $assignee => $tickets) {
							$assignee_name = display_usernamebyuserid($assignee);
							$total_milestone = $total_adjustment = $total_due = $total_not_due = 0;
							$total_milestone_received = $total_bank_received = $total_amc = 0;
							$total_pending = $final_due = $final_amount_received = $final_not_due = 0;

							foreach ($tickets as $ticket) {
								$tkt_id = trim((string)$ticket['tkt_id']);
								$sub_ticket = trim((string)$ticket['display_ticket']);
								$script_id = trim((string)$ticket['script_id']);
								$customer = isset($customerByEmail[trim((string)$ticket['cust_id'])])
									? $customerByEmail[trim((string)$ticket['cust_id'])]
									: array('name' => '', 'email' => '', 'sno' => 0);
								$contractAmc = mr_get_amc($customer['name'], $sub_ticket, $contractsByCustomer);
								$regulatoryExpense = isset($regExpenseByScript[$script_id]) ? $regExpenseByScript[$script_id] : 0;
								$total_amc += $contractAmc + $regulatoryExpense;

								$bankReceived = isset($bankTotalByTicket[$sub_ticket]) ? $bankTotalByTicket[$sub_ticket] : 0;
								$refundAmt = isset($refundByTicket[$sub_ticket]) ? $refundByTicket[$sub_ticket] : 0;
								$total_bank_received += $bankReceived;

								$ticketMilestoneTotal = 0;
								$ticketSettlementTotal = 0;
								$ticketMilestoneDue = 0;
								$ticketMilestoneNotDue = 0;
								$ticketMilestoneReceived = 0;
								$originalDate = date('Y-m-d', strtotime($ticket['date']));
								$dates = array(
									'30' => date('Y-m-d', strtotime($originalDate . ' +30 days')),
									'60' => date('Y-m-d', strtotime($originalDate . ' +60 days')),
									'90' => date('Y-m-d', strtotime($originalDate . ' +90 days')),
									'120' => date('Y-m-d', strtotime($originalDate . ' +120 days')),
									'150' => date('Y-m-d', strtotime($originalDate . ' +150 days')),
									'180' => date('Y-m-d', strtotime($originalDate . ' +180 days'))
								);
								$logs = isset($stageLogs[$tkt_id]) ? $stageLogs[$tkt_id] : array();
								$ticketMilestones = isset($milestonesByScript[$script_id]) ? $milestonesByScript[$script_id] : array();

								foreach ($ticketMilestones as $milestone) {
									$stage = trim((string)$milestone['milestone_stage']);
									$amount = (float)$milestone['milestone_amount'];
									$ticketMilestoneTotal += $amount;
									$settlement = isset($settlementsByTicketStage[$sub_ticket][$stage]) ? $settlementsByTicketStage[$sub_ticket][$stage] : 0;
									$ticketSettlementTotal += $settlement;
									$amount -= $settlement;
									$received = isset($paymentByTicketStage[$sub_ticket][$stage]) ? $paymentByTicketStage[$sub_ticket][$stage] : 0;
									$ticketMilestoneReceived += $received;
									if ($received < $amount) {
										$amount -= $received;
										$isDue = false;
										foreach ($logs as $log) {
											if ($stage === 'ISR Forms' && $log['stage_number'] == 2 && in_array($log['cruent_status'], array('CUSTOMER PENDING', 'CP (7 Days)', 'CP (15 Days)', 'CP (30 Days)', 'CP (60 Days)'))) $isDue = true;
											if ($stage === 'RTA Confirmation' && $log['stage_number'] == 2 && $log['cruent_status'] === 'DONE') $isDue = true;
											if ($stage === 'SRN Filing' && $log['stage_number'] == 2 && $log['cruent_status'] === 'VR PENDING') $isDue = true;
											if ($stage === 'SRN Approved' && $log['stage_number'] == 3 && $log['cruent_status'] === 'DONE') $isDue = true;
										}
										if ($stage === 'Within 30 Days' && $today > $dates['30']) $isDue = true;
										if ($stage === 'Within 60 Days' && $today > $dates['60']) $isDue = true;
										if ($stage === 'Within 90 Days' && $today > $dates['90']) $isDue = true;
										if ($stage === 'Within 120 Days' && $today > $dates['120']) $isDue = true;
										if ($stage === 'Within 150 Days' && $today > $dates['150']) $isDue = true;
										if ($stage === 'Within 180 Days' && $today > $dates['180']) $isDue = true;
										if ($amount < 0) $amount = 0;
										if ($isDue) $ticketMilestoneDue += $amount;
										else $ticketMilestoneNotDue += $amount;
									}
								}

								$total_milestone += $ticketMilestoneTotal;
								$total_adjustment += $ticketSettlementTotal;
								$total_due += $ticketMilestoneDue;
								$total_not_due += $ticketMilestoneNotDue;
								$total_milestone_received += $ticketMilestoneReceived;
								$total_pending += max(0, round($ticketMilestoneDue - $ticketMilestoneReceived, 2));

								if (!empty($paymentByTicketStage[$sub_ticket]['Final Payment'])) {
									$final_amount_received += $paymentByTicketStage[$sub_ticket]['Final Payment'];
								}
								$hasFinalPaymentLog = false;
								foreach ($logs as $log) {
									if ($log['stage_number'] == 7 && in_array($log['cruent_status'], array('LOC RECEIVED', 'CREDITED'))) {
										$hasFinalPaymentLog = true;
										break;
									}
								}
								if ($hasFinalPaymentLog) {
									$finalSettlement = isset($finalSettlementByTicket[$sub_ticket]) ? $finalSettlementByTicket[$sub_ticket] : 0;
									$final_due += round($contractAmc - $bankReceived - $finalSettlement, 2);
								}

								$receivable = round($contractAmc - $bankReceived - $refundAmt, 2);
								if ($receivable < 0) $receivable = 0;
								$finalNotDueForTicket = max(0, round($receivable - ($ticketMilestoneTotal - $ticketSettlementTotal), 2));
								$final_not_due += $finalNotDueForTicket;
							}

							$sum_total_amc += $total_amc;
							$sum_total_received_till_date += $total_bank_received;
							$sum_milestone += $total_milestone;
							$sum_milestone_adj += $total_adjustment;
							$sum_milestone_due += $total_due;
							$sum_milestone_not_due += $total_not_due;
							$sum_milestone_received += $total_milestone_received;
							$sum_milestone_pending += $total_pending;
							$sum_final_payment_due += $final_due;
							$sum_final_payment_received += $final_amount_received;
							$sum_final_not_due += $final_not_due;

							?>
							<tr>
								<td><?php echo htmlspecialchars($assignee_name, ENT_QUOTES, 'UTF-8'); ?>(<?php echo htmlspecialchars($assignee, ENT_QUOTES, 'UTF-8'); ?>)</td>
								<td align="right"><?php echo round($total_amc, 2); ?></td>
								<td align="right"><?php echo round($total_bank_received, 2); ?></td>
								<td align="right"><?php echo round($total_milestone, 2); ?></td>
								<td align="right"><?php echo round($total_adjustment, 2); ?></td>
								<td align="right"><?php echo round($total_due, 2); ?></td>
								<td align="right"><?php echo round($total_not_due, 2); ?></td>
								<td align="right"><?php echo round($total_milestone_received, 2); ?></td>
								<td align="right"><?php echo round($total_pending, 2); ?></td>
								<td align="right"><?php echo round($final_due, 2); ?></td>
								<td align="right"><?php echo round($final_amount_received, 2); ?></td>
								<td align="right"><?php echo round($final_not_due, 2); ?></td>
							</tr>
							<?php
						}
						?>
						<tr style="font-weight:bold">
							<th>Total</th>
							<td align="right"><?php echo round($sum_total_amc, 2); ?></td>
							<td align="right"><?php echo round($sum_total_received_till_date, 2); ?></td>
							<td align="right"><?php echo round($sum_milestone, 2); ?></td>
							<td align="right"><?php echo round($sum_milestone_adj, 2); ?></td>
							<td align="right"><?php echo round($sum_milestone_due, 2); ?></td>
							<td align="right"><?php echo round($sum_milestone_not_due, 2); ?></td>
							<td align="right"><?php echo round($sum_milestone_received, 2); ?></td>
							<td align="right"><?php echo round($sum_milestone_pending, 2); ?></td>
							<td align="right"><?php echo round($sum_final_payment_due, 2); ?></td>
							<td align="right"><?php echo round($sum_final_payment_received, 2); ?></td>
							<td align="right"><?php echo round($sum_final_not_due, 2); ?></td>
						</tr>
						?>
						</tbody>
										
									</table>
									<?php 
									// echo "<h3>AMC DEBUG FIRST REPORT</h3>";
// echo "<textarea style='width:100%;height:350px;font-size:12px;'>";
// echo "REPORT=FIRST\n";
// echo "GRAND_TOTAL_AMC=" . round($sum_total_amc, 2) . "\n";
// echo "tkt_id|sub_ticket|script_id|customer_id|customer_name|amc|reg_exp|total_amc\n";
// echo implode("\n", $debug_amc_rows);
// echo "</textarea>";


?>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
           </div>
        </section>
    </div>     
	<script>  
		var table = $('#teamTable').DataTable({
			scrollX: true,
			scrollY: '500px',
			scrollCollapse: true,
			paging: false,
			searching: true,
			ordering: false,
			info: false,

			fixedHeader: true,

			fixedColumns: {
				leftColumns: 1
			},

			dom: 'Bfrtip',

			buttons: [
				{
					extend: 'csvHtml5',
					title: 'Milestone_Revenue_Recovery_MIS',
					exportOptions: {
						columns: ':visible'
					}
				}
			]
		});
		
		$('#downloadCSV').click(function () {
		table.button('.buttons-csv').trigger();
	});
	</script> 
    <?php include_once "footer.php"; ?>  
    <?php
}
?>





