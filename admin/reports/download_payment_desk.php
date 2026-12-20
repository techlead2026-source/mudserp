<?php
include_once "chklogin.php";
set_time_limit(0);
ini_set('memory_limit', '-1');
     if ($val==1)
     {

$Use_Title = 1;
$now_date = DATE('m-d-Y H:i');
$title = "Download Revenue Dues Master";                            
$file_type = "vnd.ms-excel";
$file_ending = "xls";
HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=Download Revenue Dues Master .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");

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


// Retained for the unused legacy fetchAMCValue1() helper.
$milestoneData = array();




$contractData = array();
$contractAmcIndex = array();

$qry_contract = "
    SELECT distributor,
           sub_contract,
           receivable_amt,
           sno
    FROM contract
    WHERE company='".$_SESSION['company']."'
    ORDER BY sno DESC
";

$rs_contract = mysqli_query($conn,$qry_contract);

while($row_contract = mysqli_fetch_assoc($rs_contract)){

    $contractData[] = array(
        'distributor'    => $row_contract['distributor'],
        'sub_contract'   => $row_contract['sub_contract'],
        'receivable_amt' => $row_contract['receivable_amt'],
        'sno'            => $row_contract['sno']
    );

    // Index contract prefixes once for direct lookups in the ticket loop.
    $contract_text = trim($row_contract['sub_contract']);
    if(preg_match('/^[0-9\s]*([A-Z]+)[0-9\s]*$/iD', $contract_text, $contract_match))
    {
        $contract_letters = strtoupper($contract_match[1]);
        $distributor = $row_contract['distributor'];
        if(!isset($contractAmcIndex[$distributor][$contract_letters]) ||
           (int)$row_contract['sno'] > (int)$contractAmcIndex[$distributor][$contract_letters]['sno'])
        {
            $contractAmcIndex[$distributor][$contract_letters] = array(
                'receivable_amt' => $row_contract['receivable_amt'],
                'sno' => $row_contract['sno']
            );
        }
    }
}

				
function fetchAMCValue1($customer_name, $tkt_id, $sub_ticket, $script_id) {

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

function fetchAMCValue($customer_name, $tkt_id, $sub_ticket, $script_id)
{
    global $contractAmcIndex;

    $amc_value = '';
    $tkt_text_val = strtoupper(
        preg_replace('/[0-9\s]+/', '', trim($tkt_id))
    );

    if($tkt_text_val != '' && preg_match('/^[A-Z]+$/', $tkt_text_val) &&
       isset($contractAmcIndex[$customer_name][$tkt_text_val]))
    {
        $amc_value = $contractAmcIndex[$customer_name][$tkt_text_val]['receivable_amt'];
    }

    return array(
        'amc_value'  => $amc_value,
        'milestones' => array()
    );
}

function creator_name($sno){
	global $creatorUserPreload;
	return isset($creatorUserPreload[$sno])
		? $creatorUserPreload[$sno]
		: '';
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

function getSettlement($tkt_id, $stage) {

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

function getReceivedAmount($tkt_id, $stage) {

    global $receivedAmountData;

    $tkt_id = trim($tkt_id);
    $stage  = trim($stage);

    return isset($receivedAmountData[$tkt_id][$stage])
        ? $receivedAmountData[$tkt_id][$stage]
        : 0;
}

function isDue($stage, $stage_statuses, $dates)
{
    switch ($stage) {
        case 'ISR Forms':
            $pending_statuses = array('CUSTOMER PENDING', 'CP (7 Days)', 'CP (15 Days)', 'CP (30 Days)', 'CP (60 Days)');
            foreach($pending_statuses as $status) {
                if(isset($stage_statuses[2][$status])) return true;
            }
            return false;

        case 'RTA Confirmation':
            return isset($stage_statuses[2]['DONE']);

        case 'SRN Filing':
            return isset($stage_statuses[2]['VR PENDING']);

        case 'SRN Approved':
            return isset($stage_statuses[3]['DONE']);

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

?>
<?php 
echo "Ticket ID"."\t".
"Customer Name"."\t".
"Script Name"."\t".
"Muds Fee"."\t".
"No of Shares as per Agreement"."\t".
"No of Shares as per RTA"."\t".
"Share Price"."\t".
"Valuation as per Agreement"."\t".
"Valuation as per RTA"."\t".
"AMC %"."\t".
"AMC Contract"."\t".
"Bill Amt"."\t".
"Rcvd Amt"."\t".
"Department"."\t".
"Category"."\t".
"Service"."\t".
"Subject"."\t".
"Status"."\t".
"Priority"."\t".
"Stage 7"."\t".
"Country"."\t".
"State"."\t".
"Date Opened"."\t".
"Last Log Updated"."\t".
"Creator"."\t".
"Assignee"."\t".
"Previous Followup Date"."\t".
"Next Followup Date"."\t".
"Case Type"."\t".
"Milestone Date"."\t".
"Milestone Stage"."\t".
"Milestone Amt."."\t".
"Milestone Settlement"."\t".
"Regulatory Exp"."\t".
"Total Expenses"."\t".
"Stamp Paper Expenses"."\t".
"Legal Expenses"."\t".
"Courier Charges"."\t".
"Commission"."\t".
"Other Expenses"."\t".
"Legal Heir by Muds-Amount Due"."\t".
"Legal Heir by Muds-Amount Received"."\t".
"Stamp Paper By Muds-Due"."\t".
"Stamp Paper By Muds-Received"."\t".
"Gazette by Muds-Due"."\t".
"Gazette by Muds-Received"."\t".
"Sucession by Muds-Due"."\t".
"Sucession by Muds-Received"."\t".
"Regulatory Total Receivable"."\t".
"Total Milestone Amt."."\t".
"Total Milestone Settlement"."\t".
"Milestone Due"."\t".
"Milestone not due"."\t".
"Milestone Received"."\t".
"Milestone Balance Amount"."\t".
"Credit Note Amt"."\t".
"Refund Amt."."\t".
"Total Balance Receivable"."\t".
"Final Payment Dues"."\t".
"Final not Due"."\t".
"Payment Received Till Date"."\t".
"Stage1"."\t".
"Stage2"."\t".
"Stage3"."\t".
"Stage4"."\t".
"Stage5"."\t".
"Stage6"."\t".
"Stage7"."\t".
"Master Dropdown"."\t".
"Timeline from the date of opened"."\t".
"Ticket Created Date"."\t".
"Previous Follow Up Date"."\t".
"Previous Follow Date"."\t".
"Payment"."\t".
"Dated"."\t".
"Remarks"."\n";
?>


<?php 



$ivrData = array();

$qry_ivr = "
SELECT
    exective_no,
    test,
    test_date,
    id
FROM tbl_tata_ivr
ORDER BY id DESC
";

$rs_ivr = mysql_query($qry_ivr,$db);

while($r = mysql_fetch_assoc($rs_ivr))
{
    if(
        !empty($r['exective_no']) &&
        !isset($ivrData[$r['exective_no']])
    )
    {
        $ivrData[$r['exective_no']] = $r['test_date'];
    }

    if(
        !empty($r['test']) &&
        !isset($ivrData[$r['test']])
    )
    {
        $ivrData[$r['test']] = $r['test_date'];
    }
}


$last_logs = array();
$stage_log_preload = array();
$stage_status_preload = array();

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
       userid,contact
FROM customer
WHERE company_id = '".$_SESSION['company_id']."'
";

$rs_customer = mysqli_query($conn, $qry_customer);

while($row_customer = mysqli_fetch_assoc($rs_customer))
{
    $customer_preload[$row_customer['email']] = array(
        'name'   => $row_customer['name'],
        'userid' => $row_customer['userid'],
        'contact' => $row_customer['contact']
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
FROM sales_pre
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



$qry_stage = "
SELECT id, ticket_id, stage_number, cruent_status, cruent_updated
FROM stage_status_log
WHERE status_type = '0'
ORDER BY id DESC
";

$rs_stage = mysql_query($qry_stage, $db) or die(mysql_error($db));

while($row = mysql_fetch_assoc($rs_stage))
{
    $tkt = $row['ticket_id'];

    // Keep only the fields used later, and summarize stage statuses for O(1) due checks.
    $stage_log_preload[$tkt][] = $row;
    $stage_status_preload[$tkt][$row['stage_number']][$row['cruent_status']] = true;

    if(!isset($last_logs[$tkt]) || $row['cruent_updated'] > $last_logs[$tkt])
    {
        $last_logs[$tkt] = $row['cruent_updated'];
    }
}


$emp_expense_preload = array();
$purchase_preload = array();

$company = mysql_real_escape_string($_SESSION['company'], $db);
$company_id = (int)$_SESSION['company_id'];

/* Employee expenses: total + Stamp Paper */
$qry1 = "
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
    GROUP BY ticket_id
";

$rs1 = mysql_query($qry1, $db) or die(mysql_error($db));

while ($row = mysql_fetch_assoc($rs1)) {
    $emp_expense_preload[$row['ticket_id']] = array(
        'total' => (float)$row['total_expense'],
        'stamp_paper' => (float)$row['expense_stamp_paper']
    );
}

/* Purchase expenses: total + Legal, Courier and Commission */
$qry2 = "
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
    WHERE company_id = '$company_id'
    GROUP BY ticket_id
";

$rs2 = mysql_query($qry2, $db) or die(mysql_error($db));

while ($row = mysql_fetch_assoc($rs2)) {
    $purchase_preload[$row['ticket_id']] = array(
        'total' => (float)$row['total_purchase'],
        'legal' => (float)$row['expense_legal'],
        'courier' => (float)$row['expense_courier'],
        'commission' => (float)$row['expense_commission']
    );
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

/* Preload creators once, instead of querying user for every ticket. */
$creatorUserPreload = array();
$assigneeUserPreload = array();
$preload_company_id = (int)$_SESSION['company_id'];
$qry_creator_users = "
    SELECT sno, userid, display_username
    FROM user
    WHERE company_id = '$preload_company_id'
";
$rs_creator_users = mysqli_query($conn, $qry_creator_users) or die(mysqli_error($conn));
while($creator_user = mysqli_fetch_assoc($rs_creator_users))
{
    $creatorUserPreload[$creator_user['sno']] = $creator_user['display_username'];
    if($creator_user['userid'] !== '')
    {
        $assigneeUserPreload[$creator_user['userid']] = $creator_user['display_username'];
    }
}

/* Preload payment details once, instead of querying revenue_due_master per ticket. */
$revenueDueMasterPreload = array();
$qry_revenue_due_master = "
    SELECT tkt_id, payment_type, date, remarks, share_price
    FROM revenue_due_master
    WHERE company_id = '$preload_company_id'
";
$rs_revenue_due_master = mysqli_query($conn, $qry_revenue_due_master) or die(mysqli_error($conn));
while($due_master = mysqli_fetch_assoc($rs_revenue_due_master))
{
    $due_ticket_id = $due_master['tkt_id'];

    // Keep the first row returned, matching the previous fetch_assoc() behavior.
    if(!isset($revenueDueMasterPreload[$due_ticket_id]))
    {
        $revenueDueMasterPreload[$due_ticket_id] = $due_master;
    }
}

$stageMappingPreload = array();
$qry_stage_mapping = "
    SELECT stage_number, stage_name, master_stage_status_name
    FROM master_stage_mapping
    WHERE company_id = '$preload_company_id'
";
$rs_stage_mapping = mysqli_query($conn, $qry_stage_mapping) or die(mysqli_error($conn));
while($stage_mapping = mysqli_fetch_assoc($rs_stage_mapping))
{
    $stage_name_key = strtolower(trim($stage_mapping['stage_name']));
    $stageMappingPreload[$stage_mapping['stage_number']][$stage_name_key] =
        $stage_mapping['master_stage_status_name'];
}

$aaa = isset($_POST['aaa']) ? $_POST['aaa'] : '';

$qrytrans="select * from support_tktdetails $aaa";	

//echo $qrytrans; die;
$rstrans = mysqli_query($conn, $qrytrans) or die (mysqli_error($conn));


//$rstrans = $conn->query($qrytrans);
$i=1;
$o=0;
while ($row = mysqli_fetch_assoc($rstrans))
{
	
	$script_name = $row['name_of_script'];
	$no_of_shares = $row['no_of_shares'];
	$creator =  creator_name($row['add_by']);
	$assign_to = isset($assigneeUserPreload[$row['assign_to']])
		? $assigneeUserPreload[$row['assign_to']]
		: '';

	
	$ticket_id = $row['tkt_id'];
	
	
	$timeline = date('M Y', strtotime($row['date']));
	
	$ttt_id = $row['tkt_id'];
	
	




	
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

    if($stage_value != '' && $stage_value != 'NA' &&
       isset($stageMappingPreload[$i][strtolower(trim($stage_value))]) &&
       !empty($stageMappingPreload[$i][strtolower(trim($stage_value))]))
    {
        $master_dropdown = $stageMappingPreload[$i][strtolower(trim($stage_value))];
        break;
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

if(isset($customer_preload[$row['cust_id']]))
{
    $customer_name  = $customer_preload[$row['cust_id']]['name'];
    $contact_person = $customer_preload[$row['cust_id']]['userid'];
    $contactss = $customer_preload[$row['cust_id']]['contact'];
	$contactss = str_replace(' ', '', $contactss);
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
  $date_opened = date('d-m-Y h:i:sa',strtotime($row['date']));
 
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


 $datass = fetchAMCValue($customer_name, $tkt_id, '',$row['script_id']);
    $amc_value = htmlspecialchars($datass['amc_value']);
    // $milestones = $datass['milestones'];



//select payment date and remark details 

$row_master = isset($revenueDueMasterPreload[$ttt_id])
    ? $revenueDueMasterPreload[$ttt_id]
    : array(
        'payment_type' => '',
        'date' => '',
        'remarks' => '',
        'share_price' => 0
    );


// $qrytransv21 = "SELECT last_pricee FROM script_master_bouns_year where script_namee='".$script_name."'  ";
		// $rstransv21 = mysql_query($qrytransv21, $db) or die(mysql_error($db));
		// $row11 = mysql_fetch_assoc($rstransv21);
		// $valuation_result = $no_of_shares * $row11['last_pricee'];
		
	$row11 = array();

$row11['last_pricee'] = isset($row_master['share_price'])
    ? (float)$row_master['share_price']
    : 0;

$valuation_result = (float)$no_of_shares * $row11['last_pricee'];
		
		
		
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

$valuation_result_rta = round($row11['last_pricee'], 2)
    * (float)$row111['no_of_shares_as_per_rta'];
		
		// $amc_per = $amc_value*100/$valuation_result;
		$amc_per = ($valuation_result > 0)
		? ($amc_value * 100 / $valuation_result)
		: 0;
		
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

					// Received
					$received = 0; 
					$received = getReceivedAmount($tkt_id, $stage);
					$milestone_received += $received;

					// Stage log (only if needed)
					// $qry_stage_log = "SELECT id,ticket_id,stage_number,cruent_status FROM stage_status_log 
									  // WHERE ticket_id = '$ticket_id' AND status_type = '0'";
					// $rs_stage_log = mysqli_query($conn, $qry_stage_log);
					// $row_stage_log = mysqli_fetch_assoc($rs_stage_log);
					
					$row_stage_log = isset($stage_status_preload[$ticket_id])
    ? $stage_status_preload[$ticket_id]
    : array();
					
					// $row_stage_log = array();

					// while ($row = mysqli_fetch_assoc($rs_stage_log)) {
						// $row_stage_log[] = $row;
					// }
					
					// Due / Not Due
					if ($received < $amount) {
						$amount -= $received;
						if (isDue($stage, $row_stage_log, $dates)) {
							$milestone_amt_due += $amount;
						} else {
							$milestone_not_due += $amount;
						}
					}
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
			
			// $emp_expense = isset($emp_expense_preload[$tkt_id])
    // ? $emp_expense_preload[$tkt_id]
    // : 0;
	
		$emp_expense = isset($emp_expense_preload[$tkt_id])
			? $emp_expense_preload[$tkt_id]
			: array('total' => 0, 'stamp_paper' => 0);

		$purchase_expense = isset($purchase_preload[$tkt_id])
			? $purchase_preload[$tkt_id]
			: array('total' => 0, 'legal' => 0, 'courier' => 0, 'commission' => 0);

		$expense_stamp_paper = $emp_expense['stamp_paper'];
		$expense_legal = $purchase_expense['legal'];
		$expense_courier = $purchase_expense['courier'];
		$expense_commission = $purchase_expense['commission'];

		$totalExpense = $emp_expense['total'] + $purchase_expense['total'];

		$expense_other = round(
			$totalExpense
			- $expense_stamp_paper
			- $expense_legal
			- $expense_courier
			- $expense_commission,
			2
		);

// $purchase_amt = isset($purchase_preload[$tkt_id])
    // ? $purchase_preload[$tkt_id]
    // : 0;

// $totalExpense = $emp_expense + $purchase_amt;
			
			
			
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
	
$balance = round($milestone_amt_due - $milestone_received, 2); 
$balance = ($balance > 0) ? $balance : 0;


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
			
			if(isset($final_due_preload[$ticket_id]))
{
    $final_due = round($amc_value - $bank_trans_blance - $settlement_amount_tkt, 2);
}
else
{
    $final_due = 0;
}
			
			


$total_receivable = $amc_value-$bank_trans_blance-$refund_amt;
$value = round($total_receivable - ($total_milestone - $total_settlement), 2);
$final_not_due =  max(0, $value);

echo clean_export($tkt_id)."\t".
clean_export($customer_name)."\t".
clean_export($script_name)."\t".
clean_export($fee_option)."\t".
clean_export($no_of_shares)."\t".
clean_export($row111['no_of_shares_as_per_rta'])."\t".
clean_export($row11['last_pricee'])."\t".
number_format($valuation_result, 2, '.', '')."\t".
clean_export($valuation_result_rta)."\t".
number_format($amc_per, 2, '.', '')."\t".
clean_export($amc_value + $total_regexp)."\t".
round($invoice_blance,2)."\t".
round($bank_trans_blance,2)."\t".
clean_export($department)."\t".
clean_export($category)."\t".
clean_export($service)."\t".
clean_export($subject)."\t".
clean_export($status)."\t".
clean_export($level)."\t".
clean_export($stage7_1)."\t".
clean_export($country_name)."\t".
clean_export($state_name)."\t".
clean_export($date_opened)."\t".
clean_export($log_datetime)."\t".
clean_export($creator)."\t".
clean_export($assign_to)."\t".
clean_export($prev_follow_up_dates)."\t".
clean_export($next_follow_up_date)."\t".
clean_export($case_type)."\t".
clean_export($milestone_dates_str)."\t".
clean_export($milestone_stage1_str)."\t".
clean_export($milestone_amount_str)."\t".
clean_export($settlement_data_str)."\t".
clean_export($reg_exp_str)."\t".
round($totalExpense,2)."\t".
round($expense_stamp_paper, 2)."\t".
round($expense_legal, 2)."\t".
round($expense_courier, 2)."\t".
round($expense_commission, 2)."\t".
round($expense_other, 2)."\t".
clean_export($legal_heir_amt_due)."\t".
clean_export($legal_heir_amt_rec)."\t".
clean_export($stamp_paper_amt_due)."\t".
clean_export($stamp_paper_amt_rec)."\t".
clean_export($gazette_amt_due)."\t".
clean_export($gazette_amt_rec)."\t".
clean_export($sucession_amt_due)."\t".
clean_export($sucession_amt_rec)."\t".
clean_export($total_regexp_due)."\t".
clean_export($total_milestone)."\t".
clean_export($total_settlement)."\t".
clean_export($milestone_amt_due)."\t".
clean_export($milestone_not_due)."\t".
round($milestone_received,2)."\t".
clean_export($balance)."\t".
round($refund,2)."\t".
round($refund_amt,2)."\t".
round($amc_value-$bank_trans_blance-$refund_amt,2)."\t".
clean_export($final_due)."\t".
clean_export($final_not_due)."\t".
round($bank_trans_blance,2)."\t".
clean_export($stage1)."\t".
clean_export($stage2)."\t".
clean_export($stage3)."\t".
clean_export($stage4)."\t".
clean_export($stage5)."\t".
clean_export($stage6)."\t".
clean_export($stage7)."\t".
clean_export($master_dropdown)."\t".
clean_export($timeline)."\t".
clean_export($ticket_created_date)."\t".
clean_export($prev_follow_up_date_timeline)."\t".
clean_export($days_count)."\t".
clean_export($row_master['payment_type'])."\t".
clean_export($row_master['date'])."\t".
clean_export($row_master['remarks'])."\t".
"\n";

// if($i % 50 == 0){
    // ob_flush();
    // flush();
// }

}
 
?>


<?php
}
?>