<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');
if ($val == 1) {
    require_once('../config.php');
 
    ini_set('max_execution_time', 900);
    ini_set('memory_limit', '1024M');
 
    $filterKey = isset($_POST['export_filter']) && is_string($_POST['export_filter']) ? $_POST['export_filter'] : '';
    // if (!isset($_SESSION['revenue_export_filters'][$filterKey])) {
        // exit('Please reopen the revenue report and download again.');
    // }
    $aaa = $_REQUEST['aaa'];
    $companyId = (int)$_SESSION['company_id'];
    $companySql = mysqli_real_escape_string($conn, $_SESSION['company']);
    session_write_close();
    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=Revenue_Dues.csv");
    header("Pragma: no-cache");

    $out = fopen("php://output", "w");



	
	$userid = logged_userdata('userid');

	if($userid == 'MMPL' || $userid == 'Manish Gupta'){
		
		
		// CSV Header
		fputcsv($out, [
			"S.No","Ticket ID","Customer Name","Script Name","No of Shares as per Agreement","No of Shares as per RTA","Share Price","Valuation as per Agreement","Valuation as per RTA","AMC %","AMC Contract","Bill Amt","Received Amt","Customer Email","Customer Phone",
			"Department","Category","Service","Subject","Status","Priority","Stage7","Country Name","State Name","Date Opened",
			"Creator","Assignee","Previous Follow Date","Next Follow Date","Case Type","Milestone Date","Milestone Stage", "Milestone Amt.", "Milestone Settlement",
			"Regulatory Exp", "Total Expenses","Stamp Paper Expenses","Legal Expenses",
			"Courier Charges","Broker Payment","Other Expenses","Legal Heir by Muds-Amount Due", "Legal Heir by Muds-Amount Received" , "Stamp Paper By Muds-Due", "Stamp Paper By Muds-Received" , "Gazette by Muds-Due" , "Gazette by Muds -Received", "Sucession by Muds -Due", "Sucession By Muds -Received","Regulatory Total Receivable", "Total Milestone Amt.", "Milestone Due","Milestone not due","Milestone Received","Milestone Balance Amount",
			"Total Balance Receivable","Final Payment Dues","Payment Received Till Date","Final Payment Settlement"
		]);
	}else{
			
		// CSV Header
		fputcsv($out, [
			"S.No","Ticket ID","Customer Name","Script Name","No of Shares as per Agreement","No of Shares as per RTA","Share Price","Valuation as per Agreement","Valuation as per RTA","AMC %","AMC Contract","Bill Amt","Received Amt",
			"Department","Category","Service","Subject","Status","Priority","Stage7","Country Name","State Name","Date Opened",
			"Creator","Assignee","Previous Follow Date","Next Follow Date","Case Type","Milestone Date","Milestone Stage", "Milestone Amt.", "Milestone Settlement",
			"Regulatory Exp", "Total Expenses","Stamp Paper Expenses","Legal Expenses",
			"Courier Charges","Broker Payment","Other Expenses","Legal Heir by Muds-Amount Due", "Legal Heir by Muds-Amount Received" , "Stamp Paper By Muds-Due", "Stamp Paper By Muds-Received" , "Gazette by Muds-Due" , "Gazette by Muds -Received", "Sucession by Muds -Due", "Sucession By Muds -Received","Regulatory Total Receivable", "Total Milestone Amt.", "Milestone Due","Milestone not due","Milestone Received","Milestone Balance Amount",
			"Total Balance Receivable","Final Payment Dues","Payment Received Till Date"
		]);
	}
		
 
    // 1) Fetch tickets
    
	
	//echo $aaa; die;
   $qrytrans = "SELECT add_by,tkt_id,cust_id,assign_to,sub_ticket,script_id,date,department,category,service,
                        subject,status,level,country_name,state_name,prev_follow_up_date,next_follow_up_date,name_of_script,no_of_shares
                 FROM support_tktdetails $aaa ORDER BY tkt_id DESC";
    $result1 = mysqli_query($conn, $qrytrans);
    if (!$result1) { error_log(mysqli_error($conn)); exit; }

    function revenueSqlList($conn, $values) {
        $quoted = array();
        foreach (array_unique($values) as $value) {
            $quoted[] = "'" . mysqli_real_escape_string($conn, (string)$value) . "'";
        }
        return implode(',', $quoted);
    }

	function loadTicketExpenses($conn, $ticketIds)
	{
		$expenseData = array();

		if (empty($ticketIds)) {
			return $expenseData;
		}

		$safeTicketIds = array();

		foreach ($ticketIds as $ticketId) {
			$safeTicketIds[] = "'" . mysqli_real_escape_string($conn, $ticketId) . "'";
		}

		$ticketIdsSql = implode(',', $safeTicketIds);

		/* Initialize every ticket with zero values */
		foreach ($ticketIds as $ticketId) {
			$expenseData[$ticketId] = array(
				'total_expense'          => 0,
				'expense_stamp_paper'    => 0,
				'expense_legal'          => 0,
				'expense_courier'        => 0,
				'expense_commission'     => 0
			);
		}

		/* Preload employee expenses for all tickets */
		$company = mysqli_real_escape_string($conn, $_SESSION['company']);

		$query = "
			SELECT
				ticket_id,
				COALESCE(SUM(total), 0) AS total_expense,
				COALESCE(SUM(CASE
					WHEN LOWER(TRIM(emp_name)) = 'stamp paper' THEN total
					ELSE 0
				END), 0) AS expense_stamp_paper
			FROM emp_expenses
			WHERE company = '$company'
			  AND expenses_type != 'Fixed Assets'
			  AND b_id = 0
			  AND ticket_id IN ($ticketIdsSql)
			GROUP BY ticket_id
		";

		$result = mysqli_query($conn, $query) or die(mysqli_error($conn));

		while ($row = mysqli_fetch_assoc($result)) {
			$ticketId = $row['ticket_id'];

			$expenseData[$ticketId]['total_expense'] =
				(float)$row['total_expense'];

			$expenseData[$ticketId]['expense_stamp_paper'] =
				(float)$row['expense_stamp_paper'];
		}

		/* Preload purchase expenses for all tickets */
		$companyId = (int)$_SESSION['company_id'];

		$query = "
			SELECT
				ticket_id,
				COALESCE(SUM(amt), 0) AS total_purchase,
				COALESCE(SUM(CASE
					WHEN acc_n = 'Legal and professional fees' THEN amt
					ELSE 0
				END), 0) AS expense_legal,
				COALESCE(SUM(CASE
					WHEN acc_n = 'Postage and Delivery' THEN amt
					ELSE 0
				END), 0) AS expense_courier,
				COALESCE(SUM(CASE
					WHEN acc_n = 'Commissions and fees' THEN amt
					ELSE 0
				END), 0) AS expense_commission
			FROM purchase_pre
			WHERE company_id = '$companyId'
			  AND ticket_id IN ($ticketIdsSql)
			GROUP BY ticket_id
		";

		$result = mysqli_query($conn, $query) or die(mysqli_error($conn));

		while ($row = mysqli_fetch_assoc($result)) {
			$ticketId = $row['ticket_id'];

			$expenseData[$ticketId]['total_expense'] +=
				(float)$row['total_purchase'];

			$expenseData[$ticketId]['expense_legal'] =
				(float)$row['expense_legal'];

			$expenseData[$ticketId]['expense_courier'] =
				(float)$row['expense_courier'];

			$expenseData[$ticketId]['expense_commission'] =
				(float)$row['expense_commission'];
		}

		return $expenseData;
	}

    // 3) Preload user data
    $userData = [];
    $userCreatorData = [];
    $qryUser = "SELECT userid,name,sno FROM user WHERE company='$companySql'";
    $res = mysqli_query($conn, $qryUser);
    while ($row = mysqli_fetch_assoc($res)) {
        $userData[$row['userid']] = $row['name'];
        $userCreatorData[$row['sno']] = $row['name'];
    }

    $i = 1;
    while (true) {
    $tickets = $ticketIds = $realticketIds = $scriptIds = $scriptNames = $emails = array();
    while (php8_count($tickets) < 500 && ($row = mysqli_fetch_assoc($result1))) {
		if ($row['sub_ticket']) {
			if ($row['sub_ticket'] == ' A') {
				  $tkt_id = $row['tkt_id'].$row['sub_ticket'];
			}else{

			 $tkt_id = $row['sub_ticket'];
			}
		  }else{
			 $tkt_id = $row['tkt_id'];
		  }
		  
		  
		    $emails[] = $row['cust_id'];
		$row['sub_ticket'] = $tkt_id;
        $tickets[] = $row;
		
        $ticketIds[] = $tkt_id; 
        $realticketIds[] = $row['tkt_id'];
        $scriptIds[] = $row['script_id'];
        $scriptNames[] = $row['name_of_script'];
    }
    if (!$tickets) break;
    $emailSql = revenueSqlList($conn, $emails);
	$ticketExpenseData = loadTicketExpenses($conn, $ticketIds);
	
    // 2) Preload customer data
    $customerData = [];
    $qryCust = "SELECT email,name,contact FROM customer WHERE company='$companySql' AND email IN ($emailSql)";
    $res = mysqli_query($conn, $qryCust);
    while ($row = mysqli_fetch_assoc($res)) {
        $customerData[$row['email']] = $row;
    }

    // 4) Preload invoices
    $invoiceData = [];
    $query = "SELECT ticket_id,amt,cgst_amt,sgst_amt,igst_amt,dis_amt 
              FROM sales_pre WHERE ticket_id IN (" . revenueSqlList($conn, $ticketIds) . ")";
    $res = mysqli_query($conn, $query);
    while ($r = mysqli_fetch_assoc($res)) {
        $tid = $r['ticket_id'];
        if (!isset($invoiceData[$tid])) $invoiceData[$tid] = ['balance'=>0,'gst'=>0];
        $invoiceData[$tid]['balance'] += $r['amt'] - $r['dis_amt'];
        $invoiceData[$tid]['gst'] += $r['cgst_amt'] + $r['sgst_amt'] + $r['igst_amt'];
    }

	$ticketIdsStr = "" . revenueSqlList($conn, $ticketIds) . "";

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
		}else{
			$credit = $r['credit'] ;
		}
		
		$bankData[$r['ticket_id']] = 
			(isset($bankData[$r['ticket_id']]) ? $bankData[$r['ticket_id']] : 0) + $credit;

		// Store details for each milestone stage
		if (!isset($milestonePayments[$r['ticket_id']][$r['milestone_stage']])) {
			$milestonePayments[$r['ticket_id']][$r['milestone_stage']] = 0;
		}

		$milestonePayments[$r['ticket_id']][$r['milestone_stage']] += $credit;
	}

	
	


    // 6) Preload case type
    $caseTypes = [];
    $query = "SELECT sno,case_type_n FROM agreement_variable WHERE sno IN (" . revenueSqlList($conn, $scriptIds) . ")";
    $res = mysqli_query($conn, $query);
    while ($r = mysqli_fetch_assoc($res)) {
        $caseTypes[$r['sno']] = $r['case_type_n'];
    }

    // 7) Preload milestones
    $milestones = [];
    $query = "SELECT agreement_id,milestone_date,milestone_stage,milestone_amount 
              FROM stage_milestone WHERE agreement_id IN (" . revenueSqlList($conn, $scriptIds) . ")";
    $res = mysqli_query($conn, $query);
    while ($r = mysqli_fetch_assoc($res)) {
        $milestones[$r['agreement_id']][] = $r;
    }
	
	// Preload regulatory expenses
	
		$qry_reg_expenses = "SELECT * FROM regulatory_expenses WHERE agreement_id IN (" . revenueSqlList($conn, $scriptIds) . ") and company_id = '".$_SESSION['company_id']."'";
		$rs_reg_expenses = mysqli_query($conn, $qry_reg_expenses);   

		// Reset the milestones array for each agreement_id
		$regulatory_expenses = [];
		$total_regexp = 0;
		while ($reg_expenses = mysqli_fetch_assoc($rs_reg_expenses)) {
			$regulatory_expenses[$reg_expenses['agreement_id']][] = $reg_expenses;
		}
		
		

    // 8) Preload stage logs
    $stage7ByTicket = $dueStages = $finalEligible = array();
    $query = "SELECT ticket_id,stage_number,cruent_status 
              FROM stage_status_log WHERE status_type = '0' AND stage_number IN (2,3,7) AND ticket_id IN (" . revenueSqlList($conn, $realticketIds) . ")";
    $res = mysqli_query($conn, $query);
    while ($r = mysqli_fetch_assoc($res)) {
        $id = $r['ticket_id'];
        $status = $r['cruent_status'];
        if ($r['stage_number'] == 2) {
            if (in_array($status, array('CUSTOMER PENDING','CP (7 Days)','CP (15 Days)','CP (30 Days)','CP (60 Days)'))) $dueStages[$id]['ISR Forms'] = true;
            if ($status == 'DONE') $dueStages[$id]['RTA Confirmation'] = true;
            if ($status == 'VR PENDING') $dueStages[$id]['SRN Filing'] = true;
        } elseif ($r['stage_number'] == 3 && $status == 'DONE') {
            $dueStages[$id]['SRN Approved'] = true;
        } elseif ($r['stage_number'] == 7) {
            $stage7ByTicket[$id] = $status;
            if (in_array($status, array('LOC RECEIVED','CREDITED'))) $finalEligible[$id] = true;
        }
    }
	
	
	$settlement_data = [];
	$settlements = [];
	$query2 = "SELECT milestone_stage,ticket_id,settlement_amount FROM milestone_adjustment WHERE ticket_id IN (" . revenueSqlList($conn, $realticketIds) . ") and company_id = '".$_SESSION['company_id']."' AND admin_approval = 1";  
	$result2 = mysqli_query($conn, $query2) or die (mysqli_error($conn));
	while($row2 = mysqli_fetch_assoc($result2)){
		
		$ticket = $row2['ticket_id'];
		$stage  = $row2['milestone_stage'];

		// Sum settlement for same ticket + same milestone
		if (!isset($settlements[$ticket][$stage])) {
			$settlements[$ticket][$stage] = 0;
		}

		$settlements[$ticket][$stage] += $row2['settlement_amount'];
		
		$settlement_data[$row2['ticket_id']] = $row2['milestone_stage']." | ".$row2['settlement_amount'] ;
	};
	
	$no_of_shares_as_per_rtas = [];
	
	$qrytransv211 = "SELECT no_of_shares_as_per_rta,cust_id FROM stage_master_status where cust_id IN (" . revenueSqlList($conn, $realticketIds) . ")  ";
	$rstransv211 = mysqli_query($conn, $qrytransv211) or die(mysqli_error($conn));
	while($row111 = mysqli_fetch_assoc($rstransv211)){
		$no_of_shares_as_per_rtas[$row111['cust_id']] = ($row111['no_of_shares_as_per_rta'] != NULL) ? (float)$row111['no_of_shares_as_per_rta'] : 0; 
	}
	
	$uniqueCompanies = array_unique($scriptNames);
	
	$last_pricees = [];
	$qrytransv21 = "SELECT last_pricee,script_namee FROM script_master_bouns_year where script_namee IN (" . revenueSqlList($conn, $uniqueCompanies) . ")   "; 
	$rstransv21 = mysqli_query($conn, $qrytransv21) or die(mysqli_error($conn));
	while($row11 = mysqli_fetch_assoc($rstransv21)){
		$last_pricees[$row11['script_namee']] = $row11['last_pricee'];
	}

	

    $amc = $finalSettlement = $regBills = $regCredits = array();
    $result = mysqli_query($conn, "SELECT c.email, k.sub_contract, k.receivable_amt
        FROM customer c JOIN contract k ON k.company = c.company AND k.distributor = c.name
        WHERE c.company = '$companySql' AND c.email IN ($emailSql)
        ORDER BY k.sno DESC");
    while ($r = mysqli_fetch_assoc($result)) {
        if (preg_match('/^[0-9\s]*([A-Z]+)[0-9\s]*$/D', strtoupper(trim($r['sub_contract'])), $m)) {
            if (!isset($amc[$r['email']][$m[1]])) {
                $amc[$r['email']][$m[1]] = (float)$r['receivable_amt'];
            }
        }
    }
    $result = mysqli_query($conn, "SELECT sub_ticket, SUM(settlement_amount) AS amount
        FROM milestone_adjustment WHERE company_id = $companyId AND admin_approval = 1
        AND milestone_stage = 'Final Payment' AND sub_ticket IN ($ticketIdsStr)
        GROUP BY sub_ticket");
    while ($r = mysqli_fetch_assoc($result)) $finalSettlement[$r['sub_ticket']] = $r['amount'];

    $result = mysqli_query($conn, "SELECT ticket_id, description, amt FROM sales_pre
        WHERE company_id = $companyId AND service = 'Regulatory expenses' AND ticket_id IN ($ticketIdsStr)");
    while ($r = mysqli_fetch_assoc($result)) $regBills[$r['ticket_id']][] = $r;

    $result = mysqli_query($conn, "SELECT ticket_id, milestone_stage, SUM(credit) AS credit
        FROM bank_trans_with_ticket WHERE company = '$companySql' AND ticket_id IN ($ticketIdsStr)
        AND milestone_stage IN ('Legal Heir','Stamp Paper','Sucession','Gazette')
        GROUP BY ticket_id, milestone_stage");
    while ($r = mysqli_fetch_assoc($result)) $regCredits[$r['ticket_id']][] = $r;

    // ==== MAIN LOOP ====
    foreach ($tickets as $row) {
        $tkt_id = $row['tkt_id'];
        $sub_ticket = $row['sub_ticket'];
        $script_id = $row['script_id'];
		
		

        // Balances
        $invoice_balance = !empty($invoiceData[$sub_ticket]['balance']) ? $invoiceData[$sub_ticket]['balance'] : 0;
        $gst_amount = !empty($invoiceData[$sub_ticket]['gst']) ? $invoiceData[$sub_ticket]['gst'] : 0;
		$bank_balance = isset($bankData[$sub_ticket]) ? $bankData[$sub_ticket] : 0;

        // $bank_balance = !empty($bankData[$sub_ticket]) ? $bankData[$sub_ticket] : 0; 
        // if ($bank_balance > $gst_amount) $bank_balance -= $gst_amount;

        // Relations
        $customer = !empty($customerData[$row['cust_id']]) ? $customerData[$row['cust_id']] : ['name'=>'Unknown','contact'=>'Unknown'];
        $assign = !empty($userData[$row['assign_to']]) ? $userData[$row['assign_to']] : 'Not Assigned';
        $creator = !empty($userCreatorData[$row['add_by']]) ? $userCreatorData[$row['add_by']] : 'NA';
        $case_type = !empty($caseTypes[$script_id]) ? $caseTypes[$script_id] : '';

        // Stage7 status
        $stage7 = isset($stage7ByTicket[$tkt_id]) ? $stage7ByTicket[$tkt_id] : '';

        // Milestone calculations
        $milestone_amt_due = $milestone_not_due = $milestone_received = 0;
        $total_milestone = 0;
        $milestone_date_row = $milestone_stage_row = $milestone_amt_row = "";

        if (!empty($milestones[$script_id])) {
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

                // --- Due / Not Due logic (simplified but same conditions) ---
                $due = isset($dueStages[$tkt_id][$m['milestone_stage']]);
                if ($m['milestone_stage'] == 'Within 30 Days') {
                    if (date('Y-m-d') > $after30) $due = true;
                } elseif ($m['milestone_stage'] == 'Within 60 Days') {
                    if (date('Y-m-d') > $after60) $due = true;
                } elseif ($m['milestone_stage'] == 'Within 90 Days') {
                    if (date('Y-m-d') > $after90) $due = true;
                }elseif ($m['milestone_stage'] == 'Within 120 Days') {
                    if (date('Y-m-d') > $after120) $due = true;
                }elseif ($m['milestone_stage'] == 'Within 150 Days') {
                    if (date('Y-m-d') > $after150) $due = true;
                }elseif ($m['milestone_stage'] == 'Within 180 Days') {
                    if (date('Y-m-d') > $after180) $due = true;
                }
				
				    $stage = $m['milestone_stage'];
					$amount = $m['milestone_amount'];

					// Get settlement of same ticket + same milestone
					$settlement = isset($settlements[$tkt_id][$stage]) 	? $settlements[$tkt_id][$stage] : 0;

					$amount -= $settlement;

					if ($amount < 0) {
						$amount = 0;
					}

				
				$mil_received = 0;
				
				$mil_received = isset($milestonePayments[$sub_ticket][$stage]) ? $milestonePayments[$sub_ticket][$stage] : 0;
					if($stage){
						$amount -= $mil_received;
					} 
					
					if ($amount < 0) {
						$amount = 0;
					}
					
				$milestone_received += $mil_received; 
					
				
                if ($due) $milestone_amt_due += $amount;  else $milestone_not_due += $amount; 

            }
        }
		
		$print_settlement_data = isset($settlement_data[$tkt_id]) ? $settlement_data[$tkt_id] : '';
		
		
		$document_name = '';
		$total_regexp = 0;
		if(!empty($regulatory_expenses[$row['script_id']])){
			foreach($regulatory_expenses[$row['script_id']] as $regulatory_expense){
				$document_name .= $regulatory_expense['document_type'].' '.$regulatory_expense['prepared_by'] .' '.$regulatory_expense['expense_amount'].' | ';
				$total_regexp += $regulatory_expense['expense_amount']; 
			}
		}
		
		$amc_value = 0;
        $letters = strtoupper(preg_replace('/[0-9\s]+/', '', $sub_ticket));
        if (isset($amc[$row['cust_id']][$letters])) $amc_value = $amc[$row['cust_id']][$letters];
		$amc_value = $amc_value + $total_regexp;

        $total_receivable = 0; // if AMC value logic needed, preload contract table
        $final_payment_due = 0;
		$total_receivable = $amc_value - $bank_balance;
		
        if (isset($finalEligible[$tkt_id])) $final_payment_due = $total_receivable;
        $settlement_amount_tkt = isset($finalSettlement[$sub_ticket]) ? $finalSettlement[$sub_ticket] : 0;
        $final_payment_due -= $settlement_amount_tkt;
		
		if($final_payment_due < 0 ){
			$final_payment_due = 0;
		}
		  
		// $last_pricee = $last_pricees[$row['name_of_script']];
		
		$last_pricee = isset($last_pricees[$row['name_of_script']]) ? $last_pricees[$row['name_of_script']] : 0;

		
		$valuation_result = $row['no_of_shares'] * $last_pricee; 
		
		
		// $no_of_shares_as_per_rta = $no_of_shares_as_per_rtas[$row['tkt_id']];
		$no_of_shares_as_per_rta = isset($no_of_shares_as_per_rtas[$row['tkt_id']]) ? $no_of_shares_as_per_rtas[$row['tkt_id']] : 0;

		

		$valuation_result_rta = (int)$last_pricee * (int)$no_of_shares_as_per_rta;
		
		// $amc_per = $amc_value*100/$valuation_result;
		$amc_per = ($valuation_result > 0)  ? ($amc_value * 100 / $valuation_result) : 0;


			$expenseInfo = isset($ticketExpenseData[$sub_ticket])
				? $ticketExpenseData[$sub_ticket]
				: array(
					'total_expense'       => 0,
					'expense_stamp_paper' => 0,
					'expense_legal'       => 0,
					'expense_courier'     => 0,
					'expense_commission'  => 0
				);

			$totalExpense = $expenseInfo['total_expense'];
			$expense_stamp_paper = $expenseInfo['expense_stamp_paper'];
			$expense_legal = $expenseInfo['expense_legal'];
			$expense_courier_charges = $expenseInfo['expense_courier'];
			$expense_commision = $expenseInfo['expense_commission'];

			$expenses_tot = round($totalExpense, 2);
 
			$expense_other = round(
				$totalExpense -
				$expense_stamp_paper -
				$expense_legal -
				$expense_courier_charges -
				$expense_commision,
				2
			);
		
		
		$legal_heir_amt_due = $stamp_paper_amt_due = $gazette_amt_due = $sucession_amt_due = $total_regexp_due = 0;
		$legal_heir_amt_rec = $stamp_paper_amt_rec = $gazette_amt_rec = $sucession_amt_rec = 0;
		
		if(!empty($regulatory_expenses[$row['script_id']])){
			foreach (isset($regBills[$sub_ticket]) ? $regBills[$sub_ticket] : array() as $row_reg_exp) {
                if (!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Legal Heir') !== false) {
					$legal_heir_amt_due += $row_reg_exp['amt'];
				}elseif(!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Stamp Paper') !== false){
					$stamp_paper_amt_due += $row_reg_exp['amt'];
				}elseif(!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Sucession') !== false){
					$sucession_amt_due += $row_reg_exp['amt'];
				}elseif(!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Gazette') !== false){
					$gazette_amt_due += $row_reg_exp['amt'];
				}
			}
			$total_regexp_due = $legal_heir_amt_due + $stamp_paper_amt_due + $gazette_amt_due + $sucession_amt_due;
			
			foreach (isset($regCredits[$sub_ticket]) ? $regCredits[$sub_ticket] : array() as $row_expense_credit) {
                if($row_expense_credit['milestone_stage'] == 'Legal Heir'){
					$legal_heir_amt_rec += $row_expense_credit['credit'];
				}elseif($row_expense_credit['milestone_stage'] == 'Stamp Paper'){
					$stamp_paper_amt_rec += $row_expense_credit['credit'];
				}elseif($row_expense_credit['milestone_stage'] == 'Sucession'){
					$sucession_amt_rec += $row_expense_credit['credit'];
				}elseif($row_expense_credit['milestone_stage'] == 'Gazette'){
					$gazette_amt_rec += $row_expense_credit['credit'];
				}
					
			}
		}
		
		$balance = $milestone_amt_due - $milestone_received;
	 
		
	if($userid == 'MMPL' || $userid == 'Manish Gupta'){
		
        // Row output 
        fputcsv($out, [
            $i, $sub_ticket, $customer['name'],$row['name_of_script'],$row['no_of_shares'],$no_of_shares_as_per_rta,$last_pricee,number_format($valuation_result, 2, '.', ''),$valuation_result_rta, number_format($amc_per, 2, '.', ''),$amc_value, $invoice_balance,
            $bank_balance, $row['cust_id'], $customer['contact'],
            $row['department'], $row['category'], $row['service'],
            $row['subject'], $row['status'], $row['level'], $stage7,
            $row['country_name'], $row['state_name'], $row['date'],
            $creator, $assign, $row['prev_follow_up_date'],
            $row['next_follow_up_date'], $case_type,
            $milestone_date_row, $milestone_stage_row, $milestone_amt_row,$print_settlement_data,$document_name,round($totalExpense, 2),
			round($expense_stamp_paper, 2),
			round($expense_legal, 2),
			round($expense_courier_charges, 2),
			round($expense_commision, 2),
			$expense_other,$legal_heir_amt_due ,$legal_heir_amt_rec,$stamp_paper_amt_due ,$stamp_paper_amt_rec,$gazette_amt_due ,$gazette_amt_rec ,$sucession_amt_due ,$sucession_amt_rec,$total_regexp_due,
            $total_milestone, round($milestone_amt_due,2), round($milestone_not_due,2),
            round($milestone_received,2),round($balance,2), $total_receivable, $final_payment_due,
            $bank_balance,$settlement_amount_tkt
        ]);
		
	}else{  
		
        // Row output
        fputcsv($out, [
            $i, $sub_ticket, $customer['name'],$row['name_of_script'],$row['no_of_shares'],$no_of_shares_as_per_rta,$last_pricee,number_format($valuation_result, 2, '.', ''),$valuation_result_rta, number_format($amc_per, 2, '.', ''),$amc_value, $invoice_balance,
            $bank_balance,
            $row['department'], $row['category'], $row['service'],
            $row['subject'], $row['status'], $row['level'], $stage7,
            $row['country_name'], $row['state_name'], $row['date'],
            $creator, $assign, $row['prev_follow_up_date'],
            $row['next_follow_up_date'], $case_type,
            $milestone_date_row, $milestone_stage_row, $milestone_amt_row,$print_settlement_data,$document_name,round($totalExpense, 2),
			round($expense_stamp_paper, 2),
			round($expense_legal, 2),
			round($expense_courier_charges, 2),
			round($expense_commision, 2),
			$expense_other,$legal_heir_amt_due ,$legal_heir_amt_rec,$stamp_paper_amt_due ,$stamp_paper_amt_rec,$gazette_amt_due ,$gazette_amt_rec ,$sucession_amt_due ,$sucession_amt_rec,$total_regexp_due,
            $total_milestone, round($milestone_amt_due,2), round($milestone_not_due,2),
            round($milestone_received,2),round($balance,2), $total_receivable, $final_payment_due, 
            $bank_balance
        ]);
		
	}
        $i++;
    }

    fflush($out);
    flush();
    }
    fclose($out);
}
?>
  