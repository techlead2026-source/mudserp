<?php 
include_once "chklogin.php";
if ($val == 1) {
	
	//====================FINANCIAL YEAR OPTIONS START===========================//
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
	//====================FINANCIAL YEAR OPTIONS END===========================//
	
	//====================FETCH REAL AMC VALUE START===========================//
	
	function fetchAMCValue_old($customer_name, $tkt_id, $sub_ticket) {
		global $conn;
		$amc_value = '';
		 $tkt_text_val = trim(preg_replace("/[0-9]/", "", $sub_ticket));
		if ($tkt_text_val) { 
			$query = "SELECT receivable_amt FROM contract WHERE tkt_id = '$tkt_id' AND company = '" . $company . "' ORDER BY sno DESC LIMIT 1";
			$result = mysqli_query($conn,$query);
			$row = mysqli_fetch_assoc($result);
			$amc_value = $row ? $row['receivable_amt'] : '';
		}
		return $amc_value;
	} 
	//====================FETCH REAL AMC VALUE END===========================//
	
	//====================FETCH AMC VALUE BY TICKET START===========================//
	
	function fetchAMCValue($customer_name,$tkt_id, $sub_ticket,$contractTktData) {

		// global $contractTktData;

		// customer not found
		if (!isset($contractTktData[$tkt_id])) {
			return 0;
		}else{
			return $contractTktData[$tkt_id];
		}

	}
	//====================FETCH AMC VALUE BY TICKET END===========================//
	
	//====================FETCH AMC VALUE BY TICKET START===========================//
	
	
	function fetchAMCValue_new($customer_id, $sub_ticket,$contractData){
		// global ;

		$tkt_text_val = trim(preg_replace("/[0-9]/", "", $sub_ticket));

		if (empty($tkt_text_val)) {
			return '';
		}

		if (!isset($contractData[$customer_id])) {
			return '';
		}

		foreach ($contractData[$customer_id] as $contract) {

			if (preg_match("/".preg_quote($tkt_text_val, '/')."/", $contract['sub_contract'])) {
				return $contract['receivable_amt'];   // first match (latest because DESC)
			}
		}

		return '';
	}
	//====================FETCH AMC VALUE BY TICKET END===========================//
	
	
	//====================IS MILESTONE DUE START===========================//
	function isMilestoneDue($milestone_stage, $tkt_id, $ticket_date, $stageLogs){
		$today = date('Y-m-d');

		switch ($milestone_stage) {

			case 'ISR Forms':

				if (!empty($stageLogs[$tkt_id])) {
					foreach ($stageLogs[$tkt_id] as $log) {
						if (
							$log['stage_number'] == 2 &&
							in_array($log['cruent_status'], array(
								'CUSTOMER PENDING',
								'CP (7 Days)',
								'CP (15 Days)',
								'CP (30 Days)',
								'CP (60 Days)'
							))
						) {
							return true;
						}
					}
				}

				break;

			case 'RTA Confirmation':

				if (!empty($stageLogs[$tkt_id])) {
					foreach ($stageLogs[$tkt_id] as $log) {
						if (
							$log['stage_number'] == 2 &&
							$log['cruent_status'] == 'DONE'
						) {
							return true;
						}
					}
				}

				break;

			case 'SRN Filing':

				if (!empty($stageLogs[$tkt_id])) {
					foreach ($stageLogs[$tkt_id] as $log) {
						if (
							$log['stage_number'] == 2 &&
							$log['cruent_status'] == 'VR PENDING'
						) {
							return true;
						}
					}
				}

				break;

			case 'SRN Approved':

				if (!empty($stageLogs[$tkt_id])) {
					foreach ($stageLogs[$tkt_id] as $log) {
						if (
							$log['stage_number'] == 3 &&
							$log['cruent_status'] == 'DONE'
						) {
							return true;
						}
					}
				}

				break;

			case 'Within 30 Days':
				return ($today > date('Y-m-d', strtotime($ticket_date.' +30 days')));

			case 'Within 60 Days':
				return ($today > date('Y-m-d', strtotime($ticket_date.' +60 days')));

			case 'Within 90 Days':
				return ($today > date('Y-m-d', strtotime($ticket_date.' +90 days')));

			case 'Within 120 Days':
				return ($today > date('Y-m-d', strtotime($ticket_date.' +120 days')));

			case 'Within 150 Days':
				return ($today > date('Y-m-d', strtotime($ticket_date.' +150 days')));

			case 'Within 180 Days':
				return ($today > date('Y-m-d', strtotime($ticket_date.' +180 days')));

			default:
				return false;
		}

		return false;
	}
	//====================IS MILESTONE DUE END===========================//
	 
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
}


?>