<?php
include_once "chklogin.php";
set_time_limit(0);
ini_set('memory_limit', '-1');
     if ($val==1)
     {

$Use_Title = 1;
$now_date = DATE('m-d-Y H:i');
$title = "Download Revenue Dues Master";                            
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="Download Revenue Dues Master.csv"');
header('Pragma: no-cache');
header('Expires: 0');

$csv_output = fopen('php://output', 'w');

// UTF-8 BOM makes Excel display special characters correctly.
fwrite($csv_output, "\xEF\xBB\xBF");

	if($_GET['submit'] == '1'){
    
    $selected_month = $_GET['select_month'];
    $selected_year = $_GET['select_year'];
    
    $from_date = $selected_year . '-' . $selected_month . '-01';
    $to_date   = $selected_year . '-' . $selected_month . '-31';
}
else{
	$selected_month = date('m');
    $selected_year = date('Y');
    
    $from_date = $selected_year . '-' . $selected_month . '-01';
    $to_date   = $selected_year . '-' . $selected_month . '-31';
}

//echo $selected_month; die;

$company_id = $_SESSION['company_id'];


$milestoneData = array();

$qry_milestone = "
    SELECT agreement_id,
           milestone_date,
           milestone_stage,
           milestone_amount
    FROM stage_milestone
";

$rs_milestone = mysqli_query($conn,$qry_milestone);

while($r = mysqli_fetch_assoc($rs_milestone)){

    $milestoneData[$r['agreement_id']][] = array(

        'milestone_date'   => $r['milestone_date'],
        'milestone_stage'  => $r['milestone_stage'],
        'milestone_amount' => $r['milestone_amount']
    );
}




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
	 
	
	if (!isset($contractTktData[$tkt_id])) {

		$contractTktData[$tkt_id] = array();
	}
	
	// latest first because DESC
	$contractTktData[$tkt_id] =  $row['receivable_amt'] ; 
}

				
function fetchAMCValue_old($customer_name, $tkt_id, $sub_ticket, $script_id) {

    global $contractData, $milestoneData;

    $amc_value = '';
    $amc_id = '';
    $milestones = array();

    $tkt_text_val = trim(
        preg_replace("/[0-9]/", "", $tkt_id)
    );

    /* ================= AMC VALUE ================= */

    if ($tkt_text_val) {

        foreach($contractData as $row){

            if(
                $row['distributor'] == $customer_name
                &&
                preg_match(
                    "/".$tkt_text_val."/i",
                    $row['sub_contract']
                )
            ){

                $amc_value = $row['receivable_amt'];
                $amc_id = $row['sno'];

                break;
            }
        }
    }


    /* ================= MILESTONES ================= */

    if ($script_id) {

        $milestones = isset($milestoneData[$script_id])
            ? $milestoneData[$script_id]
            : array();
    }


    /* ================= RETURN ================= */

    return array(

        'amc_value' => $amc_value,
        'milestones' => $milestones

    );
}

function fetchAMCValue($customer_name, $tkt_id, $sub_ticket,$script_id,$contractTktData) {
											
	// global $contractTktData;


	// customer not found
	if (!isset($contractTktData[$tkt_id])) {
		return 0;
	}else{
		return $contractTktData[$tkt_id];
	}
	

}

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

// function getSettlement($conn, $tkt_id, $stage) {
    // $query = "SELECT COALESCE(SUM(settlement_amount), 0) AS settlement_amount 
              // FROM milestone_adjustment 
              // WHERE admin_approval = '1' 
              // AND sub_ticket = '$tkt_id' 
              // AND milestone_stage = '$stage'";
    
    // $result = mysqli_query($conn, $query);
    // $row = mysqli_fetch_assoc($result);

    // return $row['settlement_amount'];
// }

$settlementAmountData = array();

$qry_settlement_amt = "
    SELECT sub_ticket,
           milestone_stage,
           SUM(settlement_amount) as settlement_amount
    FROM milestone_adjustment
    WHERE admin_approval='1'
    AND company_id='".$_SESSION['company_id']."'
    GROUP BY sub_ticket,milestone_stage
";

$rs_settlement_amt = mysqli_query($conn,$qry_settlement_amt);

while($row_settlement_amt = mysqli_fetch_assoc($rs_settlement_amt)){

    $settlementAmountData[
        $row_settlement_amt['sub_ticket']
    ][
        $row_settlement_amt['milestone_stage']
    ] = $row_settlement_amt['settlement_amount'];
}

function getSettlement($conn,$tkt_id, $stage) {

    global $settlementAmountData;

    $tkt_id = trim($tkt_id);
    $stage = trim($stage);

    return isset($settlementAmountData[$tkt_id][$stage])
        ? (float)$settlementAmountData[$tkt_id][$stage]
        : 0;
}


// function getReceivedAmount($tkt_id, $stage) {
    // $tables = ['bank_trans_with_ticket', 'bank_trans_with_ticket_split'];
    // $total = 0;

    // foreach ($tables as $table) {
        // $query = "SELECT credit, gst_percent,invoice_id 
                  // FROM $table 
                  // WHERE ticket_id = '$tkt_id' 
                  // AND milestone_stage = '$stage'";

        // $rs = mysql_query($query);

        // while ($row = mysql_fetch_assoc($rs)) {
			// if (strpos($row['invoice_id'], 'MMPL') !== false) {
				// $taxable = $row['credit'] / 1.18;
			// }else{
				// $taxable = $row['credit'] ;
			// }
				
            // $total += $taxable;
        // }
    // }

    // return $total;
// }




$receivedAmountData = array();

/* MAIN TABLE */

$qry_received1 = "
    SELECT ticket_id,
           milestone_stage,
           credit,
           invoice_id
    FROM bank_trans_with_ticket
    WHERE company = '".$_SESSION['company']."'
";

$rs_received1 = mysqli_query($conn,$qry_received1);

while($row_received1 = mysqli_fetch_assoc($rs_received1)){

    $ticket_id = trim($row_received1['ticket_id']);
    $stage     = trim($row_received1['milestone_stage']);

    if(strpos($row_received1['invoice_id'],'MMPL') !== false){

        $amount = $row_received1['credit'] / 1.18;

    }else{

        $amount = $row_received1['credit'];
    }

    if(!isset($receivedAmountData[$ticket_id][$stage])){

        $receivedAmountData[$ticket_id][$stage] = 0;
    }

    $receivedAmountData[$ticket_id][$stage] += $amount;
}


/* SPLIT TABLE */

$qry_received2 = "
    SELECT ticket_id,
           milestone_stage,
           credit,
           invoice_id
    FROM bank_trans_with_ticket_split
    WHERE company = '".$_SESSION['company']."'
";

$rs_received2 = mysqli_query($conn,$qry_received2);

while($row_received2 = mysqli_fetch_assoc($rs_received2)){

    $ticket_id = trim($row_received2['ticket_id']);
    $stage     = trim($row_received2['milestone_stage']);

    if(strpos($row_received2['invoice_id'],'MMPL') !== false){

        $amount = $row_received2['credit'] / 1.18;

    }else{

        $amount = $row_received2['credit'];
    }

    if(!isset($receivedAmountData[$ticket_id][$stage])){

        $receivedAmountData[$ticket_id][$stage] = 0;
    }

    $receivedAmountData[$ticket_id][$stage] += $amount;
}

function getReceivedAmount($conn,$tkt_id, $stage) {

    global $receivedAmountData;

    $tkt_id = trim($tkt_id);
    $stage  = trim($stage);

    return isset($receivedAmountData[$tkt_id][$stage])
        ? $receivedAmountData[$tkt_id][$stage]
        : 0;
}

function isDue($stage, $row_stage_log, $dates)
{
    switch ($stage) {

        case 'ISR Forms':
            foreach ($row_stage_log as $log) {
                if (
                    $log['stage_number'] == 2 &&
                    in_array($log['cruent_status'], [
                        'CUSTOMER PENDING',
                        'CP (7 Days)',
                        'CP (15 Days)',
                        'CP (30 Days)',
                        'CP (60 Days)'
                    ])
                ) {
                    return true;
                }
            }
            return false;

        case 'RTA Confirmation':
            foreach ($row_stage_log as $log) {
                if (
                    $log['stage_number'] == 2 &&
                    $log['cruent_status'] == 'DONE'
                ) {
                    return true;
                }
            }
            return false;

        case 'SRN Filing':
            foreach ($row_stage_log as $log) {
                if (
                    $log['stage_number'] == 2 &&
                    $log['cruent_status'] == 'VR PENDING'
                ) {
                    return true;
                }
            }
            return false;

        case 'SRN Approved':
            foreach ($row_stage_log as $log) {
                if (
                    $log['stage_number'] == 3 &&
                    $log['cruent_status'] == 'DONE'
                ) {
                    return true;
                }
            }
            return false;

        case 'Within 30 Days':
            return date('Y-m-d') > $dates['30'];

        case 'Within 60 Days':
            return date('Y-m-d') > $dates['60'];

        case 'Within 90 Days':
            return date('Y-m-d') > $dates['90'];

        case 'Within 120 Days':
            return date('Y-m-d') > $dates['120'];

        case 'Within 150 Days':
            return date('Y-m-d') > $dates['150'];

        case 'Within 180 Days':
            return date('Y-m-d') > $dates['180'];

        default:
            return false;
    }
}


function clean_export($str)
{
    $str = str_replace(array("\t", "\r", "\n"), " ", $str);
    $str = str_replace(array('"', "'"), "", $str);
    return trim($str);
}

fputcsv($csv_output, array(
    'Ticket ID', 'Customer Name', 'Script Name', 'Muds Fee',
    'No of Shares as per Agreement', 'No of Shares as per RTA',
    'Share Price', 'Valuation as per Agreement', 'Valuation as per RTA',
    'AMC %', 'AMC Contract', 'Bill Amt', 'Rcvd Amt', 'Proforma Invoice',
    'Tax Invoice', "Tax Invoice Milestone's", 'Payment Invoice',
    'Department', 'Category', 'Service', 'Subject', 'Status', 'Priority',
    'Stage 7', 'Country', 'State', 'Date Opened', 'Last Log Updated',
    'Creator', 'Assignee', 'Previous Followup Date', 'Next Followup Date',
    'Case Type', 'Milestone Date', 'Milestone Stage', 'Milestone Amt.',
    'Milestone Settlement', 'Regulatory Exp', 'Expenses',
    'Legal Heir by Muds-Amount Due', 'Legal Heir by Muds-Amount Received',
    'Stamp Paper By Muds-Due', 'Stamp Paper By Muds-Received',
    'Gazette by Muds-Due', 'Gazette by Muds-Received',
    'Sucession by Muds-Due', 'Sucession by Muds-Received',
    'Regulatory Total Receivable', 'Total Milestone Amt.',
    'Total Milestone Settlement', 'Milestone Due', 'Milestone not due',
    'Milestone Received', 'Milestone Balance Amount', 'Credit Note Amt',
    'Refund Amt.', 'Total Balance Receivable', 'Final Payment Dues',
    'Payment Received Till Date', 'Stage1', 'Stage2', 'Stage3', 'Stage4',
    'Stage5', 'Stage6', 'Stage7', 'Master Dropdown',
    'Timeline from the date of opened', 'Ticket Created Date',
    'Previous Follow Up Date', 'Previous Follow Date', 'Payment', 'Dated',
    'Remarks'
));

$ivrData = array();

$qry_ivr = "
SELECT
    contact_no,
    last_call_date
FROM ivr_last_call
WHERE company_id='".$_SESSION['company_id']."'
";

$rs_ivr = mysqli_query($conn,$qry_ivr);

while($r = mysqli_fetch_assoc($rs_ivr))
{
    $contact = str_replace(' ','',trim($r['contact_no']));
    $ivrData[$contact] = $r['last_call_date'];
}

$last_logs = array();

$qry = "
SELECT ticket_id, MAX(cruent_updated) AS cruent_updated
FROM stage_status_log
WHERE status_type='0'
GROUP BY ticket_id
";

$rs = mysqli_query($conn,$qry);

while($row1 = mysqli_fetch_assoc($rs))
{
    $last_logs[$row1['ticket_id']] = $row1['cruent_updated'];
}


$agreement_data = array();

$qry = "
SELECT sno,case_type_n,muds_fee_option
FROM agreement_variable
";

$rs = mysqli_query($conn,$qry);

while($row1 = mysqli_fetch_assoc($rs))
{
    $agreement_data[$row1['sno']] = $row1;
}


$stage_master = array();

$qry = "
SELECT cust_id,stage1,stage2,stage3,stage4,stage5,stage6,stage7
FROM stage_master_status
WHERE company_id='".$_SESSION['company_id']."'
";

$rs = mysqli_query($conn,$qry);

while($row1 = mysqli_fetch_assoc($rs))
{
    $stage_master[$row1['cust_id']] = $row1;
}



$milestone_preload = array();

$qry_milestone = "
SELECT agreement_id,
       milestone_date,
       milestone_stage,
       milestone_amount
FROM stage_milestone
";

$rs_milestone = mysqli_query($conn, $qry_milestone);

while($milestone_data = mysqli_fetch_assoc($rs_milestone))
{
    $milestone_preload[$milestone_data['agreement_id']][] = array(
        'milestone_date1'   => $milestone_data['milestone_date'],
        'milestone_stage1'  => $milestone_data['milestone_stage'],
        'milestone_amount1' => $milestone_data['milestone_amount']
    );
}



$reg_exp_preload = array();
$reg_exp_total_preload = array();

$qry_reg_expenses = "
SELECT agreement_id,
       document_type,
       prepared_by,
       expense_amount
FROM regulatory_expenses
WHERE company_id = '".$_SESSION['company_id']."'
";

$rs_reg_expenses = mysqli_query($conn, $qry_reg_expenses);

while ($reg_expenses = mysqli_fetch_assoc($rs_reg_expenses))
{
    $agreement_id = $reg_expenses['agreement_id'];

    $reg_exp_preload[$agreement_id][] = array(
        'document_type1' => $reg_expenses['document_type'],
        'prepared_by1'   => $reg_expenses['prepared_by'],
        'expense_amount' => $reg_expenses['expense_amount']
    );

    if(!isset($reg_exp_total_preload[$agreement_id]))
    {
        $reg_exp_total_preload[$agreement_id] = 0;
    }

    $reg_exp_total_preload[$agreement_id] += $reg_expenses['expense_amount'];
}


$customer_preload = array();

$qry_customer = "
SELECT email,
       name,
       userid,contact,sno,contact_clean 
FROM customer
WHERE company_id = '".$_SESSION['company_id']."'
";

$rs_customer = mysqli_query($conn, $qry_customer);

while($row_customer = mysqli_fetch_assoc($rs_customer))
{
    $customer_preload[$row_customer['email']] = array(
        'sno'   => $row_customer['sno'],
        'name'   => $row_customer['name'],
        'userid' => $row_customer['userid'],
		//'contact' => $row_customer['contact'],
		'contact_clean' => $row_customer['contact_clean']
    ); 
}



$final_payment_settlement = array();

$qry_ms = "
SELECT 
    sub_ticket,
    SUM(settlement_amount) AS settlement_amount
FROM milestone_adjustment
WHERE milestone_stage = 'Final Payment'
AND admin_approval = '1'
AND company_id = '".$_SESSION['company_id']."'
GROUP BY sub_ticket
";

$rs_ms = mysqli_query($conn, $qry_ms);

while($row_ms = mysqli_fetch_assoc($rs_ms))
{
    $final_payment_settlement[$row_ms['sub_ticket']] = $row_ms['settlement_amount'];
}


$settlement_preload = array();

$qry_settlement = "
SELECT 
    sub_ticket,
    milestone_stage,
    settlement_amount
FROM milestone_adjustment
WHERE admin_approval = '1'
AND company_id = '".$_SESSION['company_id']."'
";

$rs_settlement = mysqli_query($conn, $qry_settlement);

while($row_settlement = mysqli_fetch_assoc($rs_settlement))
{
    $settlement_preload[$row_settlement['sub_ticket']][] =
        $row_settlement['milestone_stage']
        ." | ".
        $row_settlement['settlement_amount'];
}



$invoice_preload = array();

$qry_invoice = "
SELECT 
    ticket_id,
    SUM(amt - dis_amt) AS invoice_balance,
    SUM(cgst_amt + sgst_amt + igst_amt) AS total_gst
FROM sales_preadjustment
WHERE company_id = '".$_SESSION['company_id']."'
GROUP BY ticket_id
";

$rs_invoice = mysqli_query($conn, $qry_invoice);

while($row_invoice = mysqli_fetch_assoc($rs_invoice))
{
    $invoice_preload[$row_invoice['ticket_id']] = array(
        'invoice_balance' => $row_invoice['invoice_balance'],
        'total_gst'       => $row_invoice['total_gst']
    );
}


$bank_trans_preload = array();

$qry_bank = "
SELECT 
    ticket_id,
    invoice_id,
    credit
FROM bank_trans_with_ticket
WHERE company = '".$_SESSION['company']."'
";

$rs_bank = mysqli_query($conn, $qry_bank);

while($row_bank = mysqli_fetch_assoc($rs_bank))
{
    $tkt = $row_bank['ticket_id'];

    if(!isset($bank_trans_preload[$tkt]))
    {
        $bank_trans_preload[$tkt] = 0;
    }

    if (strpos($row_bank['invoice_id'], 'MMPL') !== false) {
        $bank_trans_preload[$tkt] += $row_bank['credit'] / 1.18;
    } else {
        $bank_trans_preload[$tkt] += $row_bank['credit'];
    }
}


$bank_trans_split_preload = array();

$qry_bank_split = "
SELECT 
    ticket_id,
    invoice_id,
    credit
FROM bank_trans_with_ticket_split
WHERE company = '".$_SESSION['company']."'
";

$rs_bank_split = mysql_query($qry_bank_split, $db) or die(mysql_error($db));

while($row_bank = mysql_fetch_assoc($rs_bank_split))
{
    $tkt = $row_bank['ticket_id'];

    if(!isset($bank_trans_split_preload[$tkt]))
    {
        $bank_trans_split_preload[$tkt] = 0;
    }

    if (strpos($row_bank['invoice_id'], 'MMPL') !== false) {
        $bank_trans_split_preload[$tkt] += $row_bank['credit'] / 1.18;
    } else {
        $bank_trans_split_preload[$tkt] += $row_bank['credit'];
    }
}



$stage_log_preload = array();

$qry_stage = "
SELECT *
FROM stage_status_log
WHERE status_type = '0'
ORDER BY id DESC
";

$rs_stage = mysql_query($qry_stage, $db) or die(mysql_error($db));

while($row = mysql_fetch_assoc($rs_stage))
{
    $tkt = $row['ticket_id'];

    // pehli entry hi latest hoti hai (DESC order)
    if(!isset($stage_log_preload[$tkt]))
    {
        $stage_log_preload[$tkt] = array();
    }

    $stage_log_preload[$tkt][] = $row;
}


$stage_log_preload_last = array();

$qry_stage_log_last = "
SELECT id, ticket_id, stage_number, cruent_status
FROM stage_status_log
WHERE status_type = '0'
";

$rs_stage_log_last = mysqli_query($conn, $qry_stage_log_last);

while($row = mysqli_fetch_assoc($rs_stage_log_last))
{
    $stage_log_preload_last[$row['ticket_id']][] = array(
        'id'             => $row['id'],
        'ticket_id'      => $row['ticket_id'],
        'stage_number'   => $row['stage_number'],
        'cruent_status'  => $row['cruent_status']
    );
}


$emp_expense_preload = array();
$purchase_preload = array();

$company = $_SESSION['company'];
$company_id = $_SESSION['company_id'];

/* ---------------- EMP EXPENSES ---------------- */
$qry1 = "
SELECT 
    ticket_id,
    COALESCE(SUM(total),0) AS tot_expnse
FROM emp_expenses
WHERE company = '".$company."'
AND expenses_type != 'Fixed Assets'
AND b_id = 0
GROUP BY ticket_id
";

$rs1 = mysql_query($qry1, $db) or die(mysql_error($db));

while($row = mysql_fetch_assoc($rs1))
{
    $emp_expense_preload[$row['ticket_id']] = $row['tot_expnse'];
}

/* ---------------- PURCHASE PRE ---------------- */
$qry2 = "
SELECT 
    ticket_id,
    COALESCE(SUM(amt),0) AS tot_amt
FROM purchase_pre
WHERE company_id = '".$company_id."'
GROUP BY ticket_id
";

$rs2 = mysql_query($qry2, $db) or die(mysql_error($db));

while($row = mysql_fetch_assoc($rs2))
{
    $purchase_preload[$row['ticket_id']] = $row['tot_amt'];
}

$final_due_preload = array();

$qry_final_due = "
SELECT 
    ticket_id
FROM stage_status_log
WHERE stage_number = 7
AND status_type = '0'
AND (cruent_status = 'LOC RECEIVED' OR cruent_status = 'CREDITED')
";

$rs_final_due = mysqli_query($conn, $qry_final_due) or die(mysqli_error($conn));

while($row = mysqli_fetch_assoc($rs_final_due))
{
    $final_due_preload[$row['ticket_id']] = 1;
}


$refund_preload = array();

$qry_refund = "
SELECT 
    ticket_id,
    SUM(debit) AS refund_amt
FROM bank_trans_with_ticket
WHERE company_id = '".$_SESSION['company_id']."'
AND credit_not_id IS NOT NULL
GROUP BY ticket_id
";

$res_refund = mysqli_query($conn, $qry_refund);

while($row_refund = mysqli_fetch_assoc($res_refund))
{
    $refund_preload[$row_refund['ticket_id']] = $row_refund['refund_amt'];
}


$credit_note_preload = array();

$qry_credit_note = "
SELECT 
    ticket_id,
    SUM(amt) AS total_refund
FROM credit_not_pre1
WHERE company_id = '".$_SESSION['company_id']."'
GROUP BY ticket_id
";

$rs_credit_note = mysqli_query($conn, $qry_credit_note);

while($row_credit_note = mysqli_fetch_assoc($rs_credit_note))
{
    $credit_note_preload[$row_credit_note['ticket_id']] = $row_credit_note['total_refund'];
}


$script_price_preload = array();

$qry_script_price = "
SELECT script_namee, last_pricee
FROM script_master_bouns_year
";

$rs_script_price = mysql_query($qry_script_price, $db) or die(mysql_error($db));

while($row_script_price = mysql_fetch_assoc($rs_script_price))
{
    $script_price_preload[$row_script_price['script_namee']] = $row_script_price['last_pricee'];
}

$shares_rta_preload = array();

$qry_rta = "
SELECT cust_id, no_of_shares_as_per_rta
FROM stage_master_status
";

$rs_rta = mysql_query($qry_rta, $db) or die(mysql_error($db));

while($row_rta = mysql_fetch_assoc($rs_rta))
{
    $shares_rta_preload[$row_rta['cust_id']] = $row_rta['no_of_shares_as_per_rta'];
}


$reg_exp_due_preload = array();

$qry_reg_exp = "
SELECT ticket_id, description, amt
FROM sales_pre
WHERE service = 'Regulatory expenses'
AND company_id = '".$_SESSION['company_id']."'
";

$rs_reg_exp = mysqli_query($conn, $qry_reg_exp) or die(mysqli_error($conn));

while($row_reg_exp = mysqli_fetch_assoc($rs_reg_exp))
{
    $ticket_id = $row_reg_exp['ticket_id'];

    if(!isset($reg_exp_due_preload[$ticket_id]))
    {
        $reg_exp_due_preload[$ticket_id] = array(
            'legal_heir_amt_due'   => 0,
            'stamp_paper_amt_due'  => 0,
            'gazette_amt_due'      => 0,
            'sucession_amt_due'    => 0
        );
    }

    if(!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Legal Heir') !== false)
    {
        $reg_exp_due_preload[$ticket_id]['legal_heir_amt_due'] += $row_reg_exp['amt'];
    }
    elseif(!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Stamp Paper') !== false)
    {
        $reg_exp_due_preload[$ticket_id]['stamp_paper_amt_due'] += $row_reg_exp['amt'];
    }
    elseif(!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Sucession') !== false)
    {
        $reg_exp_due_preload[$ticket_id]['sucession_amt_due'] += $row_reg_exp['amt'];
    }
    elseif(!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Gazette') !== false)
    {
        $reg_exp_due_preload[$ticket_id]['gazette_amt_due'] += $row_reg_exp['amt'];
    }
}


$reg_exp_rec_preload = array();

$qry_rec = "
SELECT ticket_id, milestone_stage, SUM(credit) AS total_credit
FROM bank_trans_with_ticket
WHERE company = '".$_SESSION['company']."'
AND milestone_stage IN ('Legal Heir','Stamp Paper','Sucession','Gazette')
GROUP BY ticket_id, milestone_stage
";

$rs_rec = mysqli_query($conn, $qry_rec) or die(mysqli_error($conn));

while($row_rec = mysqli_fetch_assoc($rs_rec))
{
    $ticket_id = $row_rec['ticket_id'];

    if(!isset($reg_exp_rec_preload[$ticket_id]))
    {
        $reg_exp_rec_preload[$ticket_id] = array(
            'legal_heir_amt_rec'  => 0,
            'stamp_paper_amt_rec' => 0,
            'gazette_amt_rec'     => 0,
            'sucession_amt_rec'   => 0
        );
    }

    if($row_rec['milestone_stage'] == 'Legal Heir')
    {
        $reg_exp_rec_preload[$ticket_id]['legal_heir_amt_rec'] = $row_rec['total_credit'];
    }
    elseif($row_rec['milestone_stage'] == 'Stamp Paper')
    {
        $reg_exp_rec_preload[$ticket_id]['stamp_paper_amt_rec'] = $row_rec['total_credit'];
    }
    elseif($row_rec['milestone_stage'] == 'Sucession')
    {
        $reg_exp_rec_preload[$ticket_id]['sucession_amt_rec'] = $row_rec['total_credit'];
    }
    elseif($row_rec['milestone_stage'] == 'Gazette')
    {
        $reg_exp_rec_preload[$ticket_id]['gazette_amt_rec'] = $row_rec['total_credit'];
    }
}

$aaa = isset($_POST['aaa']) ? $_POST['aaa'] : '';

/*
| Load only the tickets included in this export first.
| All later preloads are restricted to these ticket/user IDs.
*/
$qrytrans = "SELECT * FROM support_tktdetails $aaa";
$rstrans = mysqli_query($conn, $qrytrans) or die(mysqli_error($conn));

$support_rows = array();
$export_ticket_ids = array();
$export_base_ticket_ids = array();
$export_creator_ids = array();
$export_assignee_ids = array();

while ($support_row = mysqli_fetch_assoc($rstrans))
{
    $support_rows[] = $support_row;
    $base_ticket_id = trim($support_row['tkt_id']);
    $actual_ticket_id = $base_ticket_id;

    if (!empty($support_row['sub_ticket']))
    {
        $actual_ticket_id = ($support_row['sub_ticket'] == ' A')
            ? $base_ticket_id.$support_row['sub_ticket']
            : trim($support_row['sub_ticket']);
    }

    if ($base_ticket_id != '') {
        $export_base_ticket_ids[$base_ticket_id] = $base_ticket_id;
    }
    if ($actual_ticket_id != '') {
        $export_ticket_ids[$actual_ticket_id] = $actual_ticket_id;
    }
    if ($support_row['add_by'] != '') {
        $export_creator_ids[$support_row['add_by']] = $support_row['add_by'];
    }
    if ($support_row['assign_to'] != '') {
        $export_assignee_ids[$support_row['assign_to']] = $support_row['assign_to'];
    }
}

$quoted_export_tickets = array();
foreach ($export_ticket_ids as $export_ticket_id) {
    $quoted_export_tickets[] = "'".mysqli_real_escape_string($conn, $export_ticket_id)."'";
}
$export_ticket_sql = !empty($quoted_export_tickets)
    ? implode(',', $quoted_export_tickets)
    : "'__NO_TICKET__'";

$quoted_base_tickets = array();
foreach ($export_base_ticket_ids as $base_ticket_id) {
    $quoted_base_tickets[] = "'".mysqli_real_escape_string($conn, $base_ticket_id)."'";
}
$export_base_ticket_sql = !empty($quoted_base_tickets)
    ? implode(',', $quoted_base_tickets)
    : "'__NO_TICKET__'";

$quoted_creator_ids = array();
foreach ($export_creator_ids as $creator_id) {
    $quoted_creator_ids[] = "'".mysqli_real_escape_string($conn, $creator_id)."'";
}
$export_creator_sql = !empty($quoted_creator_ids)
    ? implode(',', $quoted_creator_ids)
    : "'__NO_USER__'";

$quoted_assignee_ids = array();
foreach ($export_assignee_ids as $assignee_id) {
    $quoted_assignee_ids[] = "'".mysqli_real_escape_string($conn, $assignee_id)."'";
}
$export_assignee_sql = !empty($quoted_assignee_ids)
    ? implode(',', $quoted_assignee_ids)
    : "'__NO_USER__'";

/* PRELOAD USERS */
$user_by_sno = array();
$user_by_userid = array();

$qry_users = "
    SELECT sno, userid, display_username
    FROM user
    WHERE company_id = '".$_SESSION['company_id']."'
	  AND (sno IN ($export_creator_sql) OR userid IN ($export_assignee_sql))
";
$rs_users = mysqli_query($conn, $qry_users) or die(mysqli_error($conn));

while ($user_row = mysqli_fetch_assoc($rs_users))
{
    $display_name = trim($user_row['display_username']);
    if ($display_name == '') {
        $display_name = $user_row['userid'];
    }
    $user_by_sno[$user_row['sno']] = $display_name;
    $user_by_userid[$user_row['userid']] = $display_name;
}

/* PRELOAD MASTER STAGE MAPPINGS */
$master_stage_mapping_preload = array();

$qry_mapping_preload = "
    SELECT stage_number, stage_name, master_stage_status_name
    FROM master_stage_mapping
    WHERE company_id = '".$_SESSION['company_id']."'
";
$rs_mapping_preload = mysqli_query($conn, $qry_mapping_preload)
    or die(mysqli_error($conn));

while ($mapping_row = mysqli_fetch_assoc($rs_mapping_preload))
{
    $mapping_key = $mapping_row['stage_number'].'|'.$mapping_row['stage_name'];
    $master_stage_mapping_preload[$mapping_key] = $mapping_row['master_stage_status_name'];
}

/* PRELOAD PROFORMA INVOICE NUMBERS */
$proforma_invoice_preload = array();

$qry_proforma_invoice = "
    SELECT DISTINCT pp.ticket_id, ps.invoice
    FROM proforma_pre pp
    INNER JOIN proforma_sales ps ON ps.maxid = pp.maxid
    WHERE pp.company_id = '".$_SESSION['company_id']."'
	  AND pp.ticket_id IN ($export_ticket_sql)
      AND ps.invoice != ''
";
$rs_proforma_invoice = mysqli_query($conn, $qry_proforma_invoice)
    or die(mysqli_error($conn));

while ($proforma_row = mysqli_fetch_assoc($rs_proforma_invoice))
{
    $proforma_invoice_preload[$proforma_row['ticket_id']][] = $proforma_row['invoice'];
}

/* PRELOAD SALES MILESTONES */
$sales_milestone_preload = array();

$qry_sales_milestone = "
    SELECT ticket_id, milestone_stage
    FROM sales_pre
    WHERE company_id = '".$_SESSION['company_id']."'
	  AND ticket_id IN ($export_ticket_sql)
";
$rs_sales_milestone = mysqli_query($conn, $qry_sales_milestone)
    or die(mysqli_error($conn));

while ($sales_pre_row = mysqli_fetch_assoc($rs_sales_milestone))
{
    $sales_milestone_preload[$sales_pre_row['ticket_id']][] = $sales_pre_row['milestone_stage'];
}

/* PRELOAD TAX INVOICE NUMBERS */
$tax_invoice_preload = array();

$qry_tax_invoice = "
    SELECT DISTINCT sp.ticket_id, s.invoice
    FROM sales_pre sp
    INNER JOIN sales s ON s.maxid = sp.maxid
    WHERE sp.company_id = '".$_SESSION['company_id']."'
	  AND sp.ticket_id IN ($export_ticket_sql)
      AND s.invoice != ''
";
$rs_tax_invoice = mysqli_query($conn, $qry_tax_invoice)
    or die(mysqli_error($conn));

while ($tax_row = mysqli_fetch_assoc($rs_tax_invoice))
{
    $tax_invoice_preload[$tax_row['ticket_id']][] = $tax_row['invoice'];
}

/* PRELOAD REVENUE DUE MASTER */
$revenue_due_preload = array();

$qry_revenue_due = "
    SELECT tkt_id, payment_type, date, remarks
    FROM revenue_due_master
    WHERE company_id = '".$_SESSION['company_id']."'
	  AND tkt_id IN ($export_base_ticket_sql)
";
$rs_revenue_due = mysqli_query($conn, $qry_revenue_due)
    or die(mysqli_error($conn));

while ($revenue_row = mysqli_fetch_assoc($rs_revenue_due))
{
    if (!isset($revenue_due_preload[$revenue_row['tkt_id']]))
    {
        $revenue_due_preload[$revenue_row['tkt_id']] = $revenue_row;
    }
}

$i=1;
$o=0;
foreach ($support_rows as $row)
{
	
	$script_name = $row['name_of_script'];
	$no_of_shares = $row['no_of_shares'];
	$creator = isset($user_by_sno[$row['add_by']])
	    ? $user_by_sno[$row['add_by']]
	    : '';
	$assign_to = isset($user_by_userid[$row['assign_to']])
	    ? $user_by_userid[$row['assign_to']]
	    : '';
	$prev_follow_up_date = $row['prev_follow_up_date'];
	$next_follow_up_date = $row['next_follow_up_date'];
	
	$ticket_id = $row['tkt_id'];
	
	
	$timeline = date('M Y', strtotime($row['date']));
	$prev_follow_up_date_timeline = date('M Y', strtotime($row['prev_follow_up_date']));
	$ttt_id = $row['tkt_id'];
	
	

$follow_date = strtotime($row['prev_follow_up_date']);
$today = strtotime(date('Y-m-d'));

$diff_days = floor(($today - $follow_date) / (60 * 60 * 24));

if($diff_days <= 15){
    $days_count =  "Within 15 Days";
}
elseif($diff_days <= 30){
   $days_count = "Within 30 Days";
}
elseif($diff_days <= 45){
   $days_count = "Within 45 Days";
}
elseif($diff_days <= 60){
   $days_count = "Within 60 Days";
}
else{
    $days_count = "Older Than 60 Days";
}


	
	$created_date = new DateTime($row['date']);
$current_date = new DateTime();

$diff = $created_date->diff($current_date);

$ticket_created_date =  $diff->y . " Years";
	
	// $qry_last_log = "select cruent_updated from stage_status_log where ticket_id = '".$row['tkt_id']."' AND status_type = '0' order by id desc limit 1";
	// $rs_log = mysqli_query($conn,$qry_last_log);
	// $row_log = mysqli_fetch_assoc($rs_log);
	// $log_datetime = $row_log['cruent_updated'];
	
	$log_datetime = isset($last_logs[$row['tkt_id']])
    ? $last_logs[$row['tkt_id']]
    : '';
	
	//case type 
	// $qry_casetype= "select case_type_n,muds_fee_option from agreement_variable where sno='".$row['script_id']."'";
	// $rowre_casetype= mysqli_query($conn, $qry_casetype);
	// $row_casetype= mysqli_fetch_assoc($rowre_casetype);
	// $case_type= $row_casetype['case_type_n'];
	// $muds_fee_option= $row_casetype['muds_fee_option'];
	// if($muds_fee_option == '1'){
		// $fee_option = 'Fixed';
	// }
	// else{
		// $fee_option = 'Percentage';
	// }
	
	
	$case_type = '';
$fee_option = '';

if(isset($agreement_data[$row['script_id']]))
{
    $case_type = $agreement_data[$row['script_id']]['case_type_n'];

    $muds_fee_option = $agreement_data[$row['script_id']]['muds_fee_option'];

    $fee_option = ($muds_fee_option == '1')
        ? 'Fixed'
        : 'Percentage';
}


	//get data from stage_master_status table 
	
	// $qry_master_status = "select stage1,stage2,stage3,stage4,stage5,stage6,stage7 from stage_master_status where company_id ='".$_SESSION['company_id']."' and cust_id = '".$row['tkt_id']."'";
	// $rs_master_status = mysqli_query($conn,$qry_master_status);
	// $row_master_status = mysqli_fetch_assoc($rs_master_status);
	
	//me stages ki value yhi ek variable me store kara le rha hu jisse ki baad me compare krne me easy rhe
	
	// $stage1 = $row_master_status['stage1'];
	// $stage2 = $row_master_status['stage2'];
	// $stage3 = $row_master_status['stage3'];
	// $stage4 = $row_master_status['stage4'];
	// $stage5 = $row_master_status['stage5'];
	// $stage6 = $row_master_status['stage6'];
	// $stage7 = $row_master_status['stage7'];
	
	$stage1 = $stage2 = $stage3 = $stage4 = $stage5 = $stage6 = $stage7 = '';

if(isset($stage_master[$row['tkt_id']]))
{
    $stage1 = $stage_master[$row['tkt_id']]['stage1'];
    $stage2 = $stage_master[$row['tkt_id']]['stage2'];
    $stage3 = $stage_master[$row['tkt_id']]['stage3'];
    $stage4 = $stage_master[$row['tkt_id']]['stage4'];
    $stage5 = $stage_master[$row['tkt_id']]['stage5'];
    $stage6 = $stage_master[$row['tkt_id']]['stage6'];
    $stage7 = $stage_master[$row['tkt_id']]['stage7'];
}

	

$master_dropdown = '';

for($i = 7; $i >= 1; $i--){

   $stage_value = ${'stage'.$i};

    // skip if NA or empty
    if($stage_value != '' && $stage_value != 'NA'){

        $mapping_key = $i.'|'.$stage_value;

        if(!empty($master_stage_mapping_preload[$mapping_key])){

            $master_dropdown = $master_stage_mapping_preload[$mapping_key];

            break; 
        }
    }
}


	
	
	
	
	
	// $qry_milestone1 = "SELECT milestone_date, milestone_stage, milestone_amount 
                   // FROM stage_milestone 
                   // WHERE agreement_id = '" . $row['script_id'] . "'";
// $rowre_milestone = mysqli_query($conn, $qry_milestone1);   

// Reset the milestones array for each agreement_id
// $milestones123 = [];
// while ($milestone_data = mysqli_fetch_assoc($rowre_milestone)) {
    // $milestones123[] = [
        // 'milestone_date1' => $milestone_data['milestone_date'],
        // 'milestone_stage1' => $milestone_data['milestone_stage'],
        // 'milestone_amount1' => $milestone_data['milestone_amount'],
    // ];
// }

$milestones123 = isset($milestone_preload[$row['script_id']])
    ? $milestone_preload[$row['script_id']]
    : array();


// $qry_reg_expenses = "SELECT * FROM regulatory_expenses WHERE agreement_id = '" . $row['script_id'] . "' and company_id = '".$_SESSION['company_id']."'";
// $rs_reg_expenses = mysqli_query($conn, $qry_reg_expenses);   
// $reg_exp = [];
// $total_regexp = 0;
// while ($reg_expenses = mysqli_fetch_assoc($rs_reg_expenses)) {
	// $total_regexp += $reg_expenses['expense_amount'];
    // $reg_exp[] = [
        // 'document_type1' => $reg_expenses['document_type'],
        // 'prepared_by1' => $reg_expenses['prepared_by'],
        // 'expense_amount' => $reg_expenses['expense_amount']
    // ];
// }


$reg_exp = isset($reg_exp_preload[$row['script_id']])
    ? $reg_exp_preload[$row['script_id']]
    : array();

$total_regexp = isset($reg_exp_total_preload[$row['script_id']])
    ? $reg_exp_total_preload[$row['script_id']]
    : 0;
	
	//endcasetype
	
	


  // $qry_name = "select name, userid from customer where email='".$row['cust_id']."' AND company_id = '".$_SESSION['company_id']."'";
  // $rs_name = mysqli_query($conn, $qry_name);
  // $row_name = mysqli_fetch_array($rs_name);
 

$customer_name = '';
$contact_person = '';
$contactss = '';
$customer_id = 0;


if(isset($customer_preload[$row['cust_id']]))
{
    $customer_id  = $customer_preload[$row['cust_id']]['sno'];
    $customer_name  = $customer_preload[$row['cust_id']]['name'];
    $contact_person = $customer_preload[$row['cust_id']]['userid'];
	 $contactss = $customer_preload[$row['cust_id']]['contact_clean'];
//	$contactss = str_replace(' ', '', $contactss);
}


$tkt_id1 = $row['tkt_id'];
  $department = $row['department'];
  $category = $row['category'];
  $service = $row['service'];
  $subject = $row['subject'];
  $status = $row['status'];
  $country_name = $row['country_name'];
  $state_name = $row['state_name'];
  //$next_follow_up_date = $row['next_follow_up_date'];
  
  $pre = $row['prev_follow_up_date'];
	$next = $row['next_follow_up_date'];
	
	$sel_date_time = isset($ivrData[$contactss])
    ? $ivrData[$contactss]
    : '';

if ($sel_date_time) {
    $timestamp = strtotime($sel_date_time);
    $sel_date = $timestamp ? date('Y-m-d', $timestamp) : '';
} else {
    $sel_date = '';
}
	 
 $current_date= date('Y-m-d');	
 if($sel_date>=$current_date){
	 $prev_follow_up_dates=$sel_date;
 }elseif($pre>=$current_date){
	 $prev_follow_up_dates=$pre;
 }
 elseif(!empty($pre)){
	 $prev_follow_up_dates=$pre;
 }
 else{
	 $prev_follow_up_dates = !empty($pre) ? $pre : $sel_date;
 }
 

 
 $prev_follow_up_date_timeline = date('M Y', strtotime($prev_follow_up_dates));
 
if(
    !empty($prev_follow_up_dates) &&
    $prev_follow_up_dates != '0000-00-00' &&
    $prev_follow_up_dates != '1970-01-01' &&
    strtotime($prev_follow_up_dates) !== false
)
{
 $follow_date = strtotime($prev_follow_up_dates);
$today = strtotime(date('Y-m-d'));

$diff_days = floor(($today - $follow_date) / (60 * 60 * 24));

if($diff_days <= 15){
    $days_count =  "Within 15 Days";
}
elseif($diff_days <= 30){
   $days_count = "Within 30 Days";
}
elseif($diff_days <= 45){
   $days_count = "Within 45 Days";
}
elseif($diff_days <= 60){
   $days_count = "Within 60 Days";
}
else{
    $days_count = "Older Than 60 Days";
}
}
else
{
    $days_count = "No Call Found";  
}

  if (!empty($row['next_follow_up_date'])) {
   
		$next_follow_up_date = $row['next_follow_up_date'];
	}else{
		if($sel_date){
			$timestamp = strtotime($sel_date);
			$next_follow_up_date = date('Y-m-d', strtotime("+15 days", $timestamp));
		}else{
			$next_follow_up_date = '';
		}
	} 
  
  $level = $row['level'];
  $date = date('d-m-Y h:i:sa',strtotime($row['date']));
 
  if ($row['sub_ticket']) {
    # code...
    if ($row['sub_ticket'] == ' A') {
          $tkt_id = $row['tkt_id'].$row['sub_ticket'];
          // $tkt_id = $row['tkt_id'];
    }else{

     $tkt_id = $row['sub_ticket'];
     // $tkt_id = $row['tkt_id'];
    }
  }else{
     $tkt_id = $row['tkt_id'];
  }
  
  //get milestone settlement amount -->new  qry add  by deanshu agrawal on 21 april 2026 
  
  // $qry_ms = "SELECT SUM(settlement_amount) AS settlement_amount 
// FROM milestone_adjustment 
// WHERE milestone_stage = 'Final Payment' 
// AND sub_ticket ='$tkt_id' 
// AND admin_approval = '1' 
// AND company_id = '".$_SESSION['company_id']."'";

// $rs_ms = mysqli_query($conn, $qry_ms);
// $row_ms = mysqli_fetch_assoc($rs_ms);
// $settlement_amount_tkt = $row_ms['settlement_amount'];

$settlement_amount_tkt = isset($final_payment_settlement[$tkt_id])
    ? $final_payment_settlement[$tkt_id]
    : 0;
  
  
    //end -->new  qry add  by deanshu agrawal on 21 april 2026 



// $settlement_data = [];
// $query2 = "SELECT * FROM milestone_adjustment WHERE admin_approval = '1' and sub_ticket = '$tkt_id' and company_id = '".$_SESSION['company_id']."'";
// $result2 = mysqli_query($conn, $query2) or die (mysqli_error($conn));
// while($row2 = mysqli_fetch_assoc($result2)){
	// $settlement_data[] = $row2['milestone_stage']." | ".$row2['settlement_amount'] ;
// };

$settlement_data = isset($settlement_preload[$tkt_id])
    ? $settlement_preload[$tkt_id]
    : array();
	
	
	$ps_no_array_str = !empty($proforma_invoice_preload[$tkt_id])
	    ? implode("\n", array_unique($proforma_invoice_preload[$tkt_id]))
	    : 'No Proforma Invoice';

	$sales_pre_milestone_str = !empty($sales_milestone_preload[$tkt_id])
	    ? implode("\n", $sales_milestone_preload[$tkt_id])
	    : 'No Milestone Found';

	$invoice_no_array_str = !empty($tax_invoice_preload[$tkt_id])
	    ? implode("\n", array_unique($tax_invoice_preload[$tkt_id]))
	    : 'No Tax Invoice';
	
	
// $invoice_blance = 0;
 // $total_gst = 0;
  // $queryck11="select * from sales_pre where ticket_id = '$tkt_id' and company_id= '".$_SESSION['company_id']."' ";
    // $rstrans11 = mysql_query($queryck11, $db) or die (mysql_error($db));
   // while($rowpro11 = mysql_fetch_assoc($rstrans11))
// {
	
       // $invoice_blance += ($rowpro11['amt']-$rowpro11['dis_amt']);
	   // $total_gst += ($rowpro11['cgst_amt']+$rowpro11['sgst_amt']+$rowpro11['igst_amt']);
// } 

$invoice_blance = isset($invoice_preload[$tkt_id]['invoice_balance'])
    ? $invoice_preload[$tkt_id]['invoice_balance']
    : 0;

$total_gst = isset($invoice_preload[$tkt_id]['total_gst'])
    ? $invoice_preload[$tkt_id]['total_gst']
    : 0;


  



	// $bank_trans_blance = 0;
	
	// $queryck1="select credit,invoice_id from bank_trans_with_ticket where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' "; 
	// $rstrans1 = mysql_query($queryck1, $db) or die (mysql_error($db));
	// while($rowpro1 = mysql_fetch_assoc($rstrans1)){
		// if (strpos($rowpro1['invoice_id'], 'MMPL') !== false) {
			// $bank_trans_blance +=  $rowpro1['credit'] / 1.18;
		// }else{
		   // $bank_trans_blance += $rowpro1['credit'];
		// }
	// }
	
	// $bank_trans_blance = isset($bank_trans_preload[$tkt_id])
    // ? $bank_trans_preload[$tkt_id]
    // : 0;
	
	// ------------splited transaction -------------------//
	// $queryck1="select credit,invoice_id from bank_trans_with_ticket_split where ticket_id = '$tkt_id' and company= '".$_SESSION['company']."' ";  
	// $rstrans1 = mysql_query($queryck1, $db) or die (mysql_error($db));
	// while($rowpro1 = mysql_fetch_assoc($rstrans1)){
		// if (strpos($rowpro1['invoice_id'], 'MMPL') !== false) {
			// $bank_trans_blance += $rowpro1['credit'] / 1.18;
		// }else{
		   // $bank_trans_blance += $rowpro1['credit'];
		// }
	// }

// $bank_trans_blance = isset($bank_trans_split_preload[$tkt_id])
    // ? $bank_trans_split_preload[$tkt_id]
    // : 0;
	
// if($bank_trans_blance > $total_gst){
	// $bank_trans_blance = $bank_trans_blance - $total_gst;
// }


$bank_trans_blance = 0;

if(isset($bank_trans_preload[$tkt_id]))
{
    $bank_trans_blance += $bank_trans_preload[$tkt_id];
}

if(isset($bank_trans_split_preload[$tkt_id]))
{
    $bank_trans_blance += $bank_trans_split_preload[$tkt_id];
}


	$tkt_text_val = preg_replace("/[0-9]/", "", $tkt_id);


// if($_GET['stage7']){
	// $qry_stage="select * from stage_status_log where  ticket_id = '".$ticket_id."' and cruent_status='".$_GET['stage7']."' and stage_number='7' AND status_type = '0' order by id desc limit 1";
	// $rs_stage = mysql_query($qry_stage) or die (mysql_error($db));
// $row_stage = mysql_fetch_assoc($rs_stage);
// }
// else{
 // $qry_stage="select * from stage_status_log where  ticket_id = '".$ticket_id."' AND status_type = '0' order by id DESC limit 0,1";
	// $rs_stage = mysql_query($qry_stage) or die (mysql_error($db));
// $row_stage = mysql_fetch_assoc($rs_stage);
// }


$row_stage = array();

if(!empty($stage_log_preload[$ticket_id]))
{
    $logs = $stage_log_preload[$ticket_id];

    if(isset($_GET['stage7']) && $_GET['stage7'] != '')
    {
        foreach($logs as $log)
        {
            if($log['cruent_status'] == $_GET['stage7'] && $log['stage_number'] == '7')
            {
                $row_stage = $log;
                break;
            }
        }
    }
    else
    {
        // first record already latest because ORDER BY DESC
        $row_stage = $logs[0];
    }
}


 // $datass = fetchAMCValue($customer_name, $tkt_id, $row['sub_ticket'],$row['script_id'],$contractTktData);
 $amc_value = fetchAMCValue_new($customer_id, $row['sub_ticket'],$contractData);
 
    // $amc_value = htmlspecialchars($datass['amc_value']);
    // $milestones = $datass['milestones'];



// Payment date and remarks are already preloaded.
$row_master = isset($revenue_due_preload[$ttt_id])
    ? $revenue_due_preload[$ttt_id]
    : array('payment_type' => '', 'date' => '', 'remarks' => '');


// $qrytransv21 = "SELECT last_pricee FROM script_master_bouns_year where script_namee='".$script_name."'  ";
		// $rstransv21 = mysql_query($qrytransv21, $db) or die(mysql_error($db));
		// $row11 = mysql_fetch_assoc($rstransv21);
		// $valuation_result = $no_of_shares * $row11['last_pricee'];
		
		$row11 = array();
$row11['last_pricee'] = isset($script_price_preload[$script_name])
    ? $script_price_preload[$script_name]
    : 0;

$valuation_result = $no_of_shares * $row11['last_pricee'];
		
		
		
		// $qrytransv211 = "SELECT no_of_shares_as_per_rta FROM stage_master_status where cust_id='".$row['tkt_id']."'  ";
		// $rstransv211 = mysql_query($qrytransv211, $db) or die(mysql_error($db));
		// $row111 = mysql_fetch_assoc($rstransv211);
		// $valuation_result_rta = (int)$row11['last_pricee'] * (int)$row111['no_of_shares_as_per_rta'];
		
		$row111 = array();

if(isset($shares_rta_preload[$row['tkt_id']]))
{
    $row111['no_of_shares_as_per_rta'] = $shares_rta_preload[$row['tkt_id']];
}
else
{
    $row111['no_of_shares_as_per_rta'] = 0;
}

$valuation_result_rta = (int)$row11['last_pricee'] * (int)$row111['no_of_shares_as_per_rta'];
		
		$amc_per = $amc_value*100/$valuation_result;
		
	$stage7_1 = 	($row_stage['stage_number'] == '7') ? $row_stage['cruent_status'] : '';
	
	$milestone_dates = array();

foreach ($milestones123 as $milestone) {
    $milestone_dates[] = $milestone['milestone_date1'];
}

//$milestone_dates_str = implode(", ", $milestone_dates);


foreach ($milestones123 as $milestone) {
    $milestone_stage1[] = $milestone['milestone_stage1'];
}

//$milestone_stage1_str = implode(", ", $milestone_stage1);


				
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
				
				$isr_due = $rta_due = $srn_filing_due = $srn_approved_due = $after_30days_due = $after_60days_due = $after_90days_due = $after_120days_due = $after_150days_due = $after_180days_due = 0;
				
				$isr_received = $rta_received = $srn_filing_received = $srn_approved_received = $after_30days_received = $after_60days_received = $after_90days_received = $after_120days_received = $after_150days_received = $after_180days_received = $total_settlement = 0;
				
				$dates = [
					'30' => $after_30days,
					'60' => $after_60days,
					'90' => $after_90days,
					'120' => $after_120days,
					'150' => $after_150days,
					'180' => $after_180days
				];
				$milestone_amounts = array();
				foreach ($milestones123 as $milestone) {

						//echo "<li>" . htmlspecialchars($milestone['milestone_amount1']) . "</li>";
						$milestone_amounts[] = $milestone['milestone_amount1'];
						$stage = $milestone['milestone_stage1'];
						$amount = $milestone['milestone_amount1'];

						$total_milestone += $amount;

						// Settlement
						$settlement = getSettlement($conn, $tkt_id, $stage);
						$total_settlement += $settlement;
						$amount -= $settlement;


						// Stage log (only if needed)
						// $qry_stage_log = "SELECT id,ticket_id,stage_number,cruent_status FROM stage_status_log 
										  // WHERE ticket_id = '$ticket_id' AND status_type = '0'";
						// $rs_stage_log = mysqli_query($conn, $qry_stage_log);
						// $row_stage_log = mysqli_fetch_assoc($rs_stage_log);
						
						$row_stage_log = isset($stage_log_preload_last[$ticket_id])
						? $stage_log_preload_last[$ticket_id]
						: array();
						
						
						if($amount < 0){
							$amount = 0;
						}
						
					
						// Received
						$received = getReceivedAmount($conn,$tkt_id, $stage);
						$milestone_received += $received;
					
					
						if($stage){
							$amount -= $received;
						} 
						
						if ($amount < 0) {
							$amount = 0;
						}
						
					
					
					if (isDue($stage, $row_stage_log, $dates)) $milestone_amt_due += $amount;  else $milestone_not_due += $amount; 
				
					// Due / Not Due
					
				}
				
				//$milestone_amount_str = implode(", ", $milestone_amounts);
				
				
				$date_count = array_count_values($milestone_dates);
$temp_dates = [];

foreach($date_count as $date => $cnt)
{
    $temp_dates[] = $date." (".$cnt.")";
}

$milestone_dates_str = implode(", ", $temp_dates);


$stage_count = array_count_values($milestone_stage1);
$temp_stage = [];

foreach($stage_count as $stage => $cnt)
{
    $temp_stage[] = $stage." (".$cnt.")";
}

$milestone_stage1_str = implode(", ", $temp_stage);


$amount_count = array_count_values($milestone_amounts);
$temp_amount = [];

foreach($amount_count as $amount => $cnt)
{
    $temp_amount[] = $amount." (".$cnt.")";
}

$milestone_amount_str = implode(", ", $temp_amount);
				
				
			$settlement_data_arr = array();

if(!empty($settlement_data))
{
    foreach ($settlement_data as $settlement_d)
    {
        $settlement_data_arr[] = $settlement_d;
    }
}

$settlement_data_str = implode(", ", $settlement_data_arr);


$reg_exp_arr = array();

if(!empty($reg_exp))
{
    foreach ($reg_exp as $reg_exps)
    {
        $reg_exp_arr[] =
            $reg_exps['document_type1']
            ." | ".
            $reg_exps['prepared_by1']
            ." | ".
            $reg_exps['expense_amount'];
    }
}

$reg_exp_str = implode(", ", $reg_exp_arr);



// $totalExpense = 0;

			// $qrytrans2="select COALESCE(SUM(total), 0) AS tot_expnse from emp_expenses WHERE company = '".$_SESSION['company']."' and expenses_type!='Fixed Assets' and b_id=0 and ticket_id = '$tkt_id' ";
			// $rstrans2 = mysql_query($qrytrans2, $db) or die (mysql_error($db));
			// while ($rowtrans2 = mysql_fetch_array($rstrans2)){
				// $totalExpense += $rowtrans2['tot_expnse']; 
			// }
			// $query3 ="select COALESCE(SUM(amt), 0) AS tot_amt from purchase_pre WHERE company_id = '".$_SESSION['company_id']."'  and ticket_id = '$tkt_id' ";
			// $result3 = mysql_query($query3, $db) or die (mysql_error($db));
			// while ($row3 = mysql_fetch_array($result3)){
				// $totalExpense += $row3['tot_amt']; 
			// }
			
			$emp_expense = isset($emp_expense_preload[$tkt_id])
    ? $emp_expense_preload[$tkt_id]
    : 0;

$purchase_amt = isset($purchase_preload[$tkt_id])
    ? $purchase_preload[$tkt_id]
    : 0;

$totalExpense = $emp_expense + $purchase_amt;
			
			
			
			$legal_heir_amt_due = $stamp_paper_amt_due = $gazette_amt_due = $sucession_amt_due = $total_regexp_due = 0;
		
		
		// $qry_reg_exp = "select * from sales_pre where ticket_id = '$tkt_id' and service = 'Regulatory expenses' and company_id= '".$_SESSION['company_id']."'";
		// $rs_reg_exp = mysqli_query($conn, $qry_reg_exp) or die(mysqli_error($conn));
		// while($row_reg_exp = mysqli_fetch_assoc($rs_reg_exp)){
			// if (!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Legal Heir') !== false) {
				// $legal_heir_amt_due += $row_reg_exp['amt'];
			// }elseif(!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Stamp Paper') !== false){
				// $stamp_paper_amt_due += $row_reg_exp['amt'];
			// }elseif(!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Sucession') !== false){
				// $sucession_amt_due += $row_reg_exp['amt'];
			// }elseif(!empty($row_reg_exp['description']) && stripos($row_reg_exp['description'], 'Gazette') !== false){
				// $gazette_amt_due += $row_reg_exp['amt'];
			// }
		// }
		// $total_regexp_due = $legal_heir_amt_due + $stamp_paper_amt_due + $gazette_amt_due + $sucession_amt_due;
		
		
		
		$legal_heir_amt_due = 0;
$stamp_paper_amt_due = 0;
$gazette_amt_due = 0;
$sucession_amt_due = 0;

if(isset($reg_exp_due_preload[$tkt_id]))
{
    $legal_heir_amt_due  = $reg_exp_due_preload[$tkt_id]['legal_heir_amt_due'];
    $stamp_paper_amt_due = $reg_exp_due_preload[$tkt_id]['stamp_paper_amt_due'];
    $gazette_amt_due     = $reg_exp_due_preload[$tkt_id]['gazette_amt_due'];
    $sucession_amt_due   = $reg_exp_due_preload[$tkt_id]['sucession_amt_due'];
}

$total_regexp_due = $legal_heir_amt_due
                  + $stamp_paper_amt_due
                  + $gazette_amt_due
                  + $sucession_amt_due;
		
		// $tkt_id = $tkt_id;
		
		
		//$legal_heir_amt_rec = $stamp_paper_amt_rec = $gazette_amt_rec = $sucession_amt_rec = 0;
		$company = $_SESSION['company'];
 
		// $query_expense_credit = "
			// SELECT credit, gst_percent, milestone_stage 
			// FROM bank_trans_with_ticket 
			// WHERE ticket_id = '$tkt_id' 
			  // AND company = '$company'
			  // AND milestone_stage IN ('Legal Heir','Stamp Paper','Sucession','Gazette')
			// ORDER BY sno DESC
		// ";


		// $rs_expense_credit = mysqli_query($conn,$query_expense_credit) or die (mysqli_error($conn));
		// if($tkt_id != ''){
			// while($row_expense_credit = mysqli_fetch_assoc($rs_expense_credit)){
				// if($row_expense_credit['milestone_stage'] == 'Legal Heir'){
					// $legal_heir_amt_rec += $row_expense_credit['credit'];
				// }elseif($row_expense_credit['milestone_stage'] == 'Stamp Paper'){
					// $stamp_paper_amt_rec += $row_expense_credit['credit'];
				// }elseif($row_expense_credit['milestone_stage'] == 'Sucession'){
					// $sucession_amt_rec += $row_expense_credit['credit'];
				// }elseif($row_expense_credit['milestone_stage'] == 'Gazette'){
					// $gazette_amt_rec += $row_expense_credit['credit'];
				// }
					
			// }
		// }
		
		$legal_heir_amt_rec = 0;
$stamp_paper_amt_rec = 0;
$gazette_amt_rec = 0;
$sucession_amt_rec = 0;

if(isset($reg_exp_rec_preload[$tkt_id]))
{
    $legal_heir_amt_rec  = $reg_exp_rec_preload[$tkt_id]['legal_heir_amt_rec'];
    $stamp_paper_amt_rec = $reg_exp_rec_preload[$tkt_id]['stamp_paper_amt_rec'];
    $gazette_amt_rec     = $reg_exp_rec_preload[$tkt_id]['gazette_amt_rec'];
    $sucession_amt_rec   = $reg_exp_rec_preload[$tkt_id]['sucession_amt_rec'];
}

$total_regexp_due = $total_regexp_due - ($legal_heir_amt_rec - $stamp_paper_amt_rec - $gazette_amt_rec - $sucession_amt_rec); 
	
//$balance = round($milestone_amt_due - $milestone_received, 2);  ($balance > 0) ? $balance : 0;
$balance = max(0, round($milestone_amt_due - $milestone_received, 2));

// $refund = 0;

		// $stmt = $conn->prepare("SELECT SUM(amt) as total_refund 
								// FROM credit_not_pre1 
								// WHERE company_id = ? AND ticket_id = ?");
		// $stmt->bind_param("is", $_SESSION['company_id'], $tkt_id);
		// $stmt->execute();
		// $result = $stmt->get_result();
		// $row = $result->fetch_assoc();

		// $refund = $row['total_refund'] ? $row['total_refund'] : 0;
		
		$refund = isset($credit_note_preload[$tkt_id])
    ? $credit_note_preload[$tkt_id]
    : 0;
		
		// $qry_refund = "SELECT SUM(debit) AS refund_amt
               // FROM bank_trans_with_ticket
               // WHERE ticket_id='$tkt_id'
               // AND company_id='{$_SESSION['company_id']}'
               // AND credit_not_id IS NOT NULL";

// $res_refund = mysqli_query($conn, $qry_refund);
// $row_refund = mysqli_fetch_assoc($res_refund);

$refund_amt = isset($refund_preload[$tkt_id])
    ? $refund_preload[$tkt_id]
    : 0;


// $qry_final_due = "SELECT * FROM stage_status_log WHERE stage_number = 7 AND status_type = '0' AND ticket_id = '$ticket_id' AND (cruent_status = 'LOC RECEIVED' OR cruent_status = 'CREDITED')";
			// $rs_final_due = mysqli_query($conn, $qry_final_due) or die(mysqli_error($conn));
			// $row_final_due = mysqli_fetch_assoc($rs_final_due);
			// if($row_final_due){
				// $final_due =  round($amc_value-$bank_trans_blance-$settlement_amount_tkt,2); 
				
			// }
			// else{
				// $final_due = 0;
			// }
			$total_settlement += $settlement_amount_tkt;
			$amc_value += $total_regexp;
			if(isset($final_due_preload[$ticket_id]))
			{
				$final_due = round($amc_value - $bank_trans_blance - $settlement_amount_tkt, 2);
			}
			else
			{
				$final_due = 0;
			}
			
			if($final_due < 0){
				$final_due = 0;
			}
			
	
			 
			if($bank_trans_blance == '0'){
				$pp = "No";
			}
			else{
				$pp = "Yes";
			}


fputcsv($csv_output, array(
    clean_export($tkt_id),
    clean_export($customer_name),
    clean_export($script_name),
    clean_export($fee_option),
    clean_export($no_of_shares),
    clean_export($row111['no_of_shares_as_per_rta']),
    clean_export($row11['last_pricee']),
    number_format($valuation_result, 2, '.', ''),
    clean_export($valuation_result_rta),
    number_format($amc_per, 2, '.', ''),
    clean_export($amc_value),
    round($invoice_blance, 2),
    round($bank_trans_blance, 2),
    clean_export($ps_no_array_str),
    clean_export($invoice_no_array_str),
    clean_export($sales_pre_milestone_str),
    clean_export($pp),
    clean_export($department),
    clean_export($category),
    clean_export($service),
    clean_export($subject),
    clean_export($status),
    clean_export($level),
    clean_export($stage7_1),
    clean_export($country_name),
    clean_export($state_name),
    clean_export($date),
    clean_export($log_datetime),
    clean_export($creator),
    clean_export($assign_to),
    clean_export($prev_follow_up_dates),
    clean_export($next_follow_up_date),
    clean_export($case_type),
    clean_export($milestone_dates_str),
    clean_export($milestone_stage1_str),
    clean_export($milestone_amount_str),
    clean_export($settlement_data_str),
    clean_export($reg_exp_str),
    round($totalExpense, 2),
    clean_export($legal_heir_amt_due),
    clean_export($legal_heir_amt_rec),
    clean_export($stamp_paper_amt_due),
    clean_export($stamp_paper_amt_rec),
    clean_export($gazette_amt_due),
    clean_export($gazette_amt_rec),
    clean_export($sucession_amt_due),
    clean_export($sucession_amt_rec),
    clean_export($total_regexp_due),
    clean_export($total_milestone),
    clean_export($total_settlement),
    clean_export($milestone_amt_due),
    clean_export($milestone_not_due),
    round($milestone_received, 2),
    clean_export($balance),
    round($refund, 2),
    round($refund_amt, 2),
    //round($amc_value - $bank_trans_blance - $refund_amt, 2),
    max(0, round($amc_value - $bank_trans_blance - $refund_amt, 2)),
	clean_export($final_due),
    round($bank_trans_blance, 2),
    clean_export($stage1),
    clean_export($stage2),
    clean_export($stage3),
    clean_export($stage4),
    clean_export($stage5),
    clean_export($stage6),
    clean_export($stage7),
    clean_export($master_dropdown),
    clean_export($timeline),
    clean_export($ticket_created_date),
    clean_export($prev_follow_up_date_timeline),
    clean_export($days_count),
    clean_export($row_master['payment_type']),
    clean_export($row_master['date']),
    clean_export($row_master['remarks'])
));

// if($i % 50 == 0){
    // ob_flush();
    // flush();
// }

}

fclose($csv_output);

?>


<?php
}
?>
