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
					<h1 style="float:left;">Monthly Revenue Stats MIS</h1>
				</div>
				<div class="col-md-3 col-sm-3 col-xs-12">
					<form class="mart15" method="get" action="monthly_revenue_stats.php" style="float:right; width:100%">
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
                                    <i class="fa fa-cogs"></i>Monthly Revenue Stats MIS(FY: <?php echo $currentYears;?> - <?php echo $nextYears?>)
                                </div>
                            </div>
                            <div class="portlet-body">   
								<div class="table-scrollable" style="overflow-x:scroll;">
									<table class="table table-hover table-bordered" id="" style="font-size:12px">
										<thead>
											<tr>
												<th>Monthly Stats</th>
												<?php
												$months = [
													'Apr-'.$currentYears,
													'May-'.$currentYears,
													'Jun-'.$currentYears,
													'Jul-'.$currentYears,
													'Aug-'.$currentYears,
													'Sep-'.$currentYears,
													'Oct-'.$currentYears,
													'Nov-'.$currentYears,
													'Dec-'.$currentYears,
													'Jan-'.$nextYears,
													'Feb-'.$nextYears,
													'Mar-'.$nextYears
												];

												foreach($months as $m){
													echo "<th>$m</th>";
												}
												?>
												<th>Total</th>
												
											</tr>
											</thead>

											<tbody>

											<?php
											/* ================= FUNCTIONS ================= */

											function getMonthKey($date,$currentYears,$nextYears){
												$m = date('n',strtotime($date));
												$y = date('Y',strtotime($date));

												if($m >= 4){
													return date('M',strtotime($date)).'-'.$y;
												}else{
													return date('M',strtotime($date)).'-'.$y;
												}
											}

											function fetchAMCValue($customer_id, $tkt_id, $sub_ticket) {
												global $conn;
												$amc_value = '';
												$tkt_text_val = trim(preg_replace("/[0-9]/", "", $sub_ticket));

												if ($tkt_text_val) {
													$query = "SELECT receivable_amt 
															  FROM contract 
															  WHERE customer_id = '$customer_id' 
															  AND sub_contract REGEXP '$tkt_text_val' 
															  AND company = '" . $_SESSION['company'] . "' 
															  ORDER BY sno DESC LIMIT 1";
															  
													// $query = "SELECT receivable_amt 
															  // FROM contract 
															  // WHERE tkt_id = '$tkt_id' 
															  // AND company = '" . $_SESSION['company'] . "' 
															  // ORDER BY sno DESC LIMIT 1";

													$result = mysqli_query($conn,$query);
													$row = mysqli_fetch_assoc($result);
													$amc_value = $row ? $row['receivable_amt'] : 0;
												}

												return $amc_value;
											}
											

											
											

											/* ================= MONTH ARRAY ================= */

											$reportRows = [
												'Valuation as per Agreement',
												'Valuation as per RTA',
												'AMC Contract',
												'Bill Amt',
												'Received Amt',
												'Milestone Amt.',
												'Milestone Settlement',
												'Balance Final Payment',
												'Monthly Script Count',
												'AMC %',
												'Average Advance %'
											];

											$report = [];

											foreach($reportRows as $r){
												foreach($months as $m){
													$report[$r][$m] = 0;
												}
											}

											/* ================= DATE RANGE ================= */

											$from_date = "$currentYears-04-01";
											$to_date   = "$nextYears-03-31";

											/* ================= TICKETS ================= */

											 $query1 = "SELECT status, script_id, cust_id, tkt_id, no_of_shares, sub_ticket, assign_to, date, name_of_script
													   FROM support_tktdetails
													   WHERE company_id = '".$_SESSION['company_id']."'
													   AND DATE(date) BETWEEN '$from_date' AND '$to_date'";

											$result1 = mysqli_query($conn,$query1);

											$AllTickets = [];
											$ticketIds = [];
											$realIds = [];
											$scriptIds = [];

											while($row = mysqli_fetch_assoc($result1)){

												if ($row['sub_ticket']) {
													if ($row['sub_ticket'] == ' A') {
														$ticketNo = $row['tkt_id'].$row['sub_ticket'];
													} else {
														$ticketNo = $row['sub_ticket'];
													}
												} else {
													$ticketNo = $row['tkt_id'];
												}

												$row['sub_ticket'] = $ticketNo;
												$AllTickets[] = $row;

												$ticketIds[] = $ticketNo;
												$realIds[] = $row['tkt_id'];
												$scriptIds[] = $row['script_id'];
												$scriptNames[] = $row['name_of_script'];
											}

											/* ================= CUSTOMER ================= */

											$customerData = [];
											$res = mysqli_query($conn,"SELECT email,name,sno FROM customer WHERE company='".$_SESSION['company']."'");
											while($r=mysqli_fetch_assoc($res)){
												$customerData[$r['email']] = $r;
											}

											/* ================= MILESTONES ================= */

											$milestones = [];
											$res = mysqli_query($conn,"SELECT agreement_id,milestone_stage,milestone_amount
																	  FROM stage_milestone
																	  WHERE agreement_id IN ('".implode("','",$scriptIds)."')");

											while($r=mysqli_fetch_assoc($res)){
												$milestones[$r['agreement_id']][] = $r;
											}

											/* ================= ADJUSTMENT ================= */

											$adjustments = [];
											$res = mysqli_query($conn,"SELECT ticket_id,milestone_stage,settlement_amount
																	  FROM milestone_adjustment
																	  WHERE admin_approval=1
																	  AND ticket_id IN ('".implode("','",$realIds)."')");

											while($r=mysqli_fetch_assoc($res)){
												$adjustments[$r['ticket_id']][] = $r;
											}

											/* ================= BANK ================= */

											$milestonePayments = [];
											$bankData = [];

											$ticketIdsStr = "'" . implode("','",$ticketIds) . "'";

											$q = "
											SELECT ticket_id,credit,milestone_stage,gst_percent,invoice_id
											FROM bank_trans_with_ticket
											WHERE ticket_id IN ($ticketIdsStr)

											UNION ALL

											SELECT ticket_id,credit,milestone_stage,gst_percent,invoice_id
											FROM bank_trans_with_ticket_split
											WHERE ticket_id IN ($ticketIdsStr)
											";

											$res = mysqli_query($conn,$q);

											while($r=mysqli_fetch_assoc($res)){
												if (strpos($r['invoice_id'], 'MMPL') !== false) {
													$credit = $r['credit'] / 1.18;
												} else {
													$credit = $r['credit'] ;
												}
												
												$bankData[$r['ticket_id']] =
													(isset($bankData[$r['ticket_id']]) ? $bankData[$r['ticket_id']] : 0)
													+ $credit;

												$milestonePayments[$r['ticket_id']][] = $r;
											}

											/* ================= Shares as per RTA ================= */
											
											$no_of_shares_as_per_rtas = [];
											
											$qrytransv211 = "SELECT no_of_shares_as_per_rta,cust_id FROM stage_master_status where cust_id IN ('" . implode("','",$realIds) . "')  ";
											$rstransv211 = mysql_query($qrytransv211, $db) or die(mysql_error($db));
											while($row111 = mysql_fetch_assoc($rstransv211)){
												$no_of_shares_as_per_rtas[$row111['cust_id']] = ($row111['no_of_shares_as_per_rta'] != NULL) ? (float)$row111['no_of_shares_as_per_rta'] : 0; 
											}
											// echo "<pre>";
											// print_r($no_of_shares_as_per_rtas);
											/* ================= INVOICE DATA ================= */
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
											/* ================= LIVE SHARE PRICE ================= */
											
											//==================== Preload regulatory expenses START============================//
	
											$qry_reg_expenses = "SELECT * FROM regulatory_expenses WHERE agreement_id IN ('" . implode("','",$scriptIds) . "') and company_id = '".$_SESSION['company_id']."'";
											$rs_reg_expenses = mysqli_query($conn, $qry_reg_expenses);   

											// Reset the milestones array for each agreement_id
											$regulatory_expenses = [];
											$total_regexp = 0;
											while ($reg_expenses = mysqli_fetch_assoc($rs_reg_expenses)) {
												$regulatory_expenses[$reg_expenses['agreement_id']][] = $reg_expenses;
											}
											
											//==================== Preload regulatory expenses END============================//
											
											
											
											$uniqueCompanies = array_unique($scriptNames);
											
											$last_pricees = [];
											$qrytransv21 = "SELECT last_pricee,script_namee FROM script_master_bouns_year where script_namee IN ('" . implode("','",$uniqueCompanies) . "')   "; 
											$rstransv21 = mysql_query($qrytransv21, $db) or die(mysql_error($db));
											while($row11 = mysql_fetch_assoc($rstransv21)){
												$last_pricees[$row11['script_namee']] = $row11['last_pricee'];
											}
											
											/* ================= MAIN LOOP ================= */

											foreach($AllTickets as $t){

												$monthKey = getMonthKey($t['date'],$currentYears,$nextYears);

												$tkt_id = $t['tkt_id'];
												$sub_ticket = $t['sub_ticket'];
												$script_id = $t['script_id'];

												$report['Monthly Script Count'][$monthKey]++;

												/* AMC */
												$customer = isset($customerData[$t['cust_id']]) ? $customerData[$t['cust_id']] : ['name'=>'Unknown'];
												$amc = fetchAMCValue($customer['sno'],$tkt_id,$sub_ticket);
												
												$total_regexp = 0;
												if(!empty($regulatory_expenses[$t['script_id']])){
													foreach($regulatory_expenses[$t['script_id']] as $regulatory_expense){
														$total_regexp += $regulatory_expense['expense_amount']; 
													}
												}
												$amc += $total_regexp;
												
												// echo  "<tr><td>$sub_ticket</td><td>$amc</td></tr>";
												
												
												$report['AMC Contract'][$monthKey] += $amc;

												/* Received Amt */
												if(isset($bankData[$sub_ticket])){
													$report['Received Amt'][$monthKey] += $bankData[$sub_ticket];
												}

												/* Milestone Amt */
												if(isset($milestones[$script_id])){
													foreach($milestones[$script_id] as $ms){
														$report['Milestone Amt.'][$monthKey] += $ms['milestone_amount'];
													}
												}

												/* Adjustment */
												if(isset($adjustments[$tkt_id])){
													foreach($adjustments[$tkt_id] as $adj){
														$report['Milestone Settlement'][$monthKey] += $adj['settlement_amount'];
													}
												}

												/* Final Payment Balance */
												$paid = isset($bankData[$sub_ticket]) ? $bankData[$sub_ticket] : 0;
												$bal = $amc - $paid;
												if($bal > 0){
													$report['Balance Final Payment'][$monthKey] += $bal;
												}
												
												 $invoice_balance = $invoiceData[$sub_ticket]['balance'] ? $invoiceData[$sub_ticket]['balance'] : 0;

												/* Bill Amt */
												$report['Bill Amt'][$monthKey] += $invoice_balance;

												/* Dummy Valuation */
												$last_pricee = isset($last_pricees[$t['name_of_script']]) ? $last_pricees[$t['name_of_script']] : 0;
												
												$report['Valuation as per Agreement'][$monthKey] += $t['no_of_shares'] * $last_pricee;
												$no_of_shares_as_per_rta = isset($no_of_shares_as_per_rtas[$tkt_id]) ? $no_of_shares_as_per_rtas[$tkt_id]	: 0;
												$report['Valuation as per RTA'][$monthKey] += $no_of_shares_as_per_rta;
											}

											/* ================= CALCULATED ROWS ================= */

											foreach($months as $m){

												if($report['AMC Contract'][$m] > 0){
													$report['AMC %'][$m] =
														round(($report['Received Amt'][$m] / $report['AMC Contract'][$m]) * 100,2);
												}

												if($report['Milestone Amt.'][$m] > 0){
													$report['Average Advance %'][$m] =
														round(($report['Received Amt'][$m] / $report['Milestone Amt.'][$m]) * 100,2);
												}
											}

											/* ================= PRINT ================= */

											foreach ($reportRows as $rowName) {

												$total = 0;

												echo "<tr>";
												echo "<th>".$rowName."</th>";

												foreach ($months as $m) {

													$val = isset($report[$rowName][$m]) ? $report[$rowName][$m] : 0;
													$total += $val;

													if ($rowName == 'AMC %' || $rowName == 'Average Advance %') {
														echo "<td align='right'>".round($val,2)."%</td>";
													} else {
														echo "<td align='right'>".round($val,2)."</td>";
													}
												}

												// Total column
												if ($rowName == 'AMC %' || $rowName == 'Average Advance %') {
													echo "<td align='right'><b>".round($total,2)."%</b></td>";
												} else {
													echo "<td align='right'><b>".round($total,2)."</b></td>";
												}

												echo "</tr>";
											}
											?>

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





