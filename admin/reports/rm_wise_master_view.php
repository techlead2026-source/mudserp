<!DOCTYPE html>
<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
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
					<h1 style="float:left;">Revenue Dues Master RM Wise</h1>
				</div>
				</div>
				
				<div class="row">
			<form class="mart15" method="get" action="rm_wise_master_view.php" style="float:right; width:100%">
					<div class="col-md-3">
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
							<div class="form-group">

        <select name="select_assignee" class="form-control select2" >

            <option value=''>--Sales Person--</option>

            <?php 

            $selected_assignee = isset($_GET['select_assignee']) 
                ? $_GET['select_assignee'] 
                : '';

            $qry_invoice = "SELECT sno,display_username,userid 
                            FROM user 
                            WHERE company = '".$_SESSION['company']."' 
                            ORDER BY display_username ASC";

            $row_rs = mysqli_query($conn,$qry_invoice);

            while($row_inv = mysqli_fetch_assoc($row_rs)){

                $selected = ($selected_assignee == $row_inv['userid']) 
                    ? 'selected' 
                    : '';

            ?>

                <option value="<?php echo $row_inv['userid']?>" <?php echo $selected; ?>>

                    <?php echo $row_inv['display_username']?> 
                    (<?php echo $row_inv['userid']?>)

                </option>

            <?php 
            }
            ?>

					</select>
					</div>
					</div>
							
							
					<div class="col-md-3">
					<button class="btn btn-primary" name="submit" type="submit">Submit</button>
					</div>
		</form>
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
                                    <i class="fa fa-cogs"></i>Revenue Dues Master RM Wise(FY: <?php echo $currentYears;?> - <?php echo $nextYears?>)
                                </div>
                            </div>
                            <div class="portlet-body">   
								<div class="table-scrollable" style="overflow-x:scroll;">
									<table class="table table-hover table-bordered">
    <thead>
        <tr>
            <th>Master Dropdown</th>
            <th>Total Tickets</th>
            <th>Total Customer</th>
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
			<th>Without Milestone</th>
			<th>0 Years</th>
			<th>1 Years</th>
			<th>2 Years</th>
			<th>3 Years</th>
			<th>4 Years</th>
			<th>5 Years</th>
			
        </tr>
    </thead>

    <tbody>

<?php

/* ================= CONTRACT DATA ================= */

$contractData = array();

$qry = "SELECT distributor, sub_contract, receivable_amt
        FROM contract
        WHERE company='" . $_SESSION['company'] . "'
        ORDER BY sno DESC";

$res = mysqli_query($conn, $qry);

while ($row = mysqli_fetch_assoc($res)) {

    $distributor = trim($row['distributor']);

    if (!isset($contractData[$distributor])) {
        $contractData[$distributor] = array();
    }

    $contractData[$distributor][] = array(
        'sub_contract'   => trim($row['sub_contract']),
        'receivable_amt' => $row['receivable_amt']
    );
}

function fetchAMCValue($customer_name, $sub_ticket)
{
    global $contractData;

    $customer_name = trim($customer_name);

    $tkt_text_val = trim(preg_replace("/[0-9]/", "", $sub_ticket));

    if (!$tkt_text_val) {
        return 0;
    }

    if (!isset($contractData[$customer_name])) {
        return 0;
    }

    foreach ($contractData[$customer_name] as $contract) {

        if (stripos($contract['sub_contract'], $tkt_text_val) !== false) {
            return $contract['receivable_amt'];
        }
    }

    return 0;
}


function getSettlement($conn, $tkt_id, $stage) {
    $query = "SELECT COALESCE(SUM(settlement_amount), 0) AS settlement_amount 
              FROM milestone_adjustment 
              WHERE admin_approval = '1' 
              AND sub_ticket = '$tkt_id' 
              AND milestone_stage = '$stage'";
    
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    return $row['settlement_amount'];
}

function getReceivedAmount($tkt_id, $stage) {
	GLOBAL $conn;
    $tables = ['bank_trans_with_ticket', 'bank_trans_with_ticket_split'];
    $total = 0;

    foreach ($tables as $table) {
         $query = "SELECT credit, gst_percent,invoice_id 
                  FROM $table 
                  WHERE ticket_id = '$tkt_id' 
                  AND milestone_stage = '$stage'";

        $rs = mysql_query($query);

        while ($row = mysql_fetch_assoc($rs)) {
			if (strpos($row['invoice_id'], 'MMPL') !== false) {
				$taxable = $row['credit'] / 1.18;
			}else{
				$taxable = $row['credit'] ;
			}
				
            $total += $taxable;
        }
    }

    return $total;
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
		echo $dates['30'];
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




/* ================= DATE RANGE ================= */

$from_date = "$currentYears-04-01";
$to_date   = "$nextYears-03-31";

/* ================= STAGE MASTER ================= */

$finalStageData = array();

$qryStage = "
SELECT cust_id,
CASE
    WHEN stage7 IS NOT NULL AND stage7!='' AND stage7!='NA' AND stage7!='STAGE NOT REACHED' THEN stage7
    WHEN stage6 IS NOT NULL AND stage6!='' AND stage6!='NA' AND stage6!='STAGE NOT REACHED' THEN stage6
    WHEN stage5 IS NOT NULL AND stage5!='' AND stage5!='NA' AND stage5!='STAGE NOT REACHED' THEN stage5
    WHEN stage4 IS NOT NULL AND stage4!='' AND stage4!='NA' AND stage4!='STAGE NOT REACHED' THEN stage4
    WHEN stage3 IS NOT NULL AND stage3!='' AND stage3!='NA' AND stage3!='STAGE NOT REACHED' THEN stage3
    WHEN stage2 IS NOT NULL AND stage2!='' AND stage2!='NA' AND stage2!='STAGE NOT REACHED' THEN stage2
    WHEN stage1 IS NOT NULL AND stage1!='' AND stage1!='NA' AND stage1!='STAGE NOT REACHED' THEN stage1
END AS final_stage,

CASE
    WHEN stage7 IS NOT NULL AND stage7!='' AND stage7!='NA' AND stage7!='STAGE NOT REACHED' THEN 7
    WHEN stage6 IS NOT NULL AND stage6!='' AND stage6!='NA' AND stage6!='STAGE NOT REACHED' THEN 6
    WHEN stage5 IS NOT NULL AND stage5!='' AND stage5!='NA' AND stage5!='STAGE NOT REACHED' THEN 5
    WHEN stage4 IS NOT NULL AND stage4!='' AND stage4!='NA' AND stage4!='STAGE NOT REACHED' THEN 4
    WHEN stage3 IS NOT NULL AND stage3!='' AND stage3!='NA' AND stage3!='STAGE NOT REACHED' THEN 3
    WHEN stage2 IS NOT NULL AND stage2!='' AND stage2!='NA' AND stage2!='STAGE NOT REACHED' THEN 2
    WHEN stage1 IS NOT NULL AND stage1!='' AND stage1!='NA' AND stage1!='STAGE NOT REACHED' THEN 1
END AS stage_number

FROM stage_master_status WHERE company_id = '".$_SESSION['company_id']."'";

$rsStage = mysqli_query($conn, $qryStage);

while ($st = mysqli_fetch_assoc($rsStage)) {

    $mapQry = "
    SELECT master_stage_status_name
    FROM master_stage_mapping
    WHERE stage_name='" . $st['final_stage'] . "'
    AND stage_number='" . $st['stage_number'] . "'
    LIMIT 1";

    $mapRs = mysqli_query($conn, $mapQry);

    if ($mapRow = mysqli_fetch_assoc($mapRs)) {

        $finalStageData[$st['cust_id']]
            = $mapRow['master_stage_status_name'];
    }
}

/* ================= TICKETS ================= */

$query1 = "
SELECT
    cust_id,
    tkt_id,
    sub_ticket,
    assign_to,
	script_id,
    date
FROM support_tktdetails
WHERE company_id='" . $_SESSION['company_id'] . "'
AND DATE(date) BETWEEN '$from_date' AND '$to_date'";

if (!empty($_GET['select_assignee'])) {

    $query1 .= "
    AND assign_to='" . $_GET['select_assignee'] . "'";
}

$result1 = mysqli_query($conn, $query1);

$stageWiseTickets = array();
$ticketIds = array();
$scriptIds = array();
$realticketIds =array();
while ($row = mysqli_fetch_assoc($result1)) {

    if ($row['sub_ticket']) {

        if ($row['sub_ticket'] == ' A') {
            $sub_ticket = $row['tkt_id'] . $row['sub_ticket'];
        } else {
            $sub_ticket = $row['sub_ticket'];
        }

    } else {

        $sub_ticket = $row['tkt_id'];
    }

    $row['sub_ticket'] = $sub_ticket;
	$ticketIds[] = $sub_ticket;
	$scriptIds[] = $row['script_id'];
	$realticketIds[] = $row['tkt_id'];

    $groupKey = isset($finalStageData[$row['tkt_id']])
        ? $finalStageData[$row['tkt_id']]
        : 'Unknown';

    $stageWiseTickets[$groupKey][] = $row;
}


$stageLogs = array();

if (!empty($realticketIds)) {

    $qry = "
    SELECT ticket_id, stage_number, cruent_status
    FROM stage_status_log
    WHERE status_type = '0'
    AND ticket_id IN ('" . implode("','", $realticketIds) . "')
    ";

    $rs = mysqli_query($conn, $qry);

    while($row = mysqli_fetch_assoc($rs)){

        $stageLogs[$row['ticket_id']][] = array(
            'stage_number'  => $row['stage_number'],
            'cruent_status' => $row['cruent_status']
        );
    }
}




$milestonePayments = array();
$bankData = [];
if (!empty($ticketIds)) {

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
	
	// echo "<pre>";
// echo $query;
// echo "</pre>";

    $res = mysqli_query($conn, $query);

    while ($r = mysqli_fetch_assoc($res)) {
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
}

$refund_preload = array();

if (!empty($ticketIds)) {

    $ticketIdsStr = "'" . implode("','", $ticketIds) . "'";

    $qry_refund = "
        SELECT
            ticket_id,
            SUM(debit) AS refund_amt
        FROM bank_trans_with_ticket
        WHERE ticket_id IN ($ticketIdsStr)
          AND company_id = '" . $_SESSION['company_id'] . "'
          AND credit_not_id IS NOT NULL
        GROUP BY ticket_id
    ";

    $res_refund = mysqli_query($conn, $qry_refund);

    while ($row_refund = mysqli_fetch_assoc($res_refund)) {
        $refund_preload[$row_refund['ticket_id']] = $row_refund['refund_amt'];
    }
}


/* ================= ADJUSTMENTS ================= */

$milestone_adjustment = array();

if (!empty($realticketIds)) {

    $res = mysqli_query($conn, "SELECT * 
                                FROM milestone_adjustment 
                                WHERE ticket_id IN ('" . implode("','", $realticketIds) . "') 
                                AND admin_approval = 1");

    while ($r = mysqli_fetch_assoc($res)) {

        $milestone_adjustment[$r['ticket_id']][] = $r;
	}
}
		
		
		
$milestones = array();

// print_r($scriptIds);

if (!empty($scriptIds)) {

    $res = mysqli_query($conn, "SELECT agreement_id, milestone_stage, milestone_amount 
                                FROM stage_milestone 
                                WHERE agreement_id IN ('" . implode("','", $scriptIds) . "')");

    while ($r = mysqli_fetch_assoc($res)) {

        $milestones[$r['agreement_id']][] = $r;
    }
	
	$qry_reg_expenses = "SELECT * FROM regulatory_expenses WHERE agreement_id IN ('" . implode("','",$scriptIds) . "') and company_id = '".$_SESSION['company_id']."'";
			$rs_reg_expenses = mysqli_query($conn, $qry_reg_expenses);   

										// Reset the milestones array for each agreement_id
				$regulatory_expenses = [];
			while ($reg_expenses = mysqli_fetch_assoc($rs_reg_expenses)) {
				$regulatory_expenses[$reg_expenses['agreement_id']][] = $reg_expenses;
					}


}





/* ================= CUSTOMERS ================= */

$customerData = array();

$qryCust = "
SELECT email,name
FROM customer
WHERE company='" . $_SESSION['company'] . "'
AND email IS NOT NULL
AND TRIM(email) != ''";

$res = mysqli_query($conn, $qryCust);

while ($row = mysqli_fetch_assoc($res)) {

    $customerData[$row['email']] = $row;
}

/* ================= REPORT ================= */

$total_ticket_count = 0;
$total_customers_count = 0;
$sum_total_amc = 0;
$debug_amc_rows = array();
$debug_milestone_rows = array();
$sum_payment_rcvd_till_date = 0;
$sum_total_milestone = 0;
$sum_milestone_settlement = 0;
$sum_milestone_due = 0;
$sum_milestone_not_due = 0;
$sum_pending_milestone =0;
$sum_final_due =0;
$sum_without_milestone =0;
$sum_final_amount_received = 0;
$sum_final_not_due = 0;
$total_zero = 0;
	$total_one = 0;
	$total_two = 0;
	$total_three = 0;
	$total_four = 0;
	$total_five = 0;
$sum_milestone_rcvd =0;
foreach ($stageWiseTickets as $master_stage => $tickets) {
	$bucket = array(
    '0-1 Year' => 0,
    '1-2 Year' => 0,
    '2-3 Year' => 0,
    '3-4 Year' => 0,
    '4-5 Year' => 0,
    '5+ Year'  => 0
);

$milestone_amt_due = 0;
$milestone_not_due = 0;
$total_settlement = 0;

$total_amc = 0;
$total_received = 0;
$total_received_till_date = 0;
$total_milestone = 0;
$total_adjustment = 0;
$milestone_received = 0;
$final_amount_received = $final_amt = 0;

$total_receivable = 0; 
$refund_amt = 0;


$final_payment_adjustment = 0;
$final_due  = 0;


$customers = array();

foreach ($tickets as $t) {
	  $used_received = array();
	  
	$total_regexp = 0;
	
$final_payment_due = 0;
	$total_receivable = 0;
	
			 $ticket_date = new DateTime($t['date']);
$today = new DateTime();

$interval = $ticket_date->diff($today);
$years = $interval->y;
	
	//echo $t['date'] . " => " . $years . "<br>";

    if ($years < 1) {
		 //echo "-> 0-1 bucket<br>";
        $bucket['0-1 Year']++;
    } elseif ($years < 2) {
		// echo "-> 1-2 bucket<br>";
        $bucket['1-2 Year']++;
    } elseif ($years < 3) {
        $bucket['2-3 Year']++;
    } elseif ($years < 4) {
        $bucket['3-4 Year']++;
    } elseif ($years < 5) {
        $bucket['4-5 Year']++;
    } else {
        $bucket['5+ Year']++;
    }



$sub_ticket = $t['sub_ticket'];
$refund_amt = isset($refund_preload[$sub_ticket]) ? $refund_preload[$sub_ticket] : 0;
$customers[] = $t['cust_id'];

$customer = isset($customerData[$t['cust_id']])
? $customerData[$t['cust_id']]
: array('name' => '');

			
			


													if(!empty($regulatory_expenses[$t['script_id']])){
														foreach($regulatory_expenses[$t['script_id']] as $regulatory_expense){
															$document_name .= $regulatory_expense['document_type'].' '.$regulatory_expense['prepared_by'] .' '.$regulatory_expense['expense_amount'].' | ';
															$total_regexp += $regulatory_expense['expense_amount']; 
														}
													}
													
													
													
											$stage_adjustment = array();

											
												
												if (isset($milestone_adjustment['Final Payment'])) {
													foreach ($milestone_adjustment[$tkt_id] as $adj) {
														$stage = 'Final Payment';
														$stage_adjustment[$stage] = isset($stage_adjustment[$stage]) 
															? $stage_adjustment[$stage] + $adj['settlement_amount']
															: $adj['settlement_amount'];

														$final_payment_adjustment += $adj['settlement_amount'];
													}
												}
													

												$total_amc += fetchAMCValue($customer['name'], $t['sub_ticket']);
												
												$total_amc = $total_amc+$total_regexp;

												$amc_val = fetchAMCValue($customer['name'], $t['sub_ticket']);
												$amc_value = $amc_val + $total_regexp;
												$total_amc_1 += $amc_value;
												

											$debug_amc_rows[] =
    $t['tkt_id'] . "|" .
    $t['sub_ticket'] . "|" .
    $t['script_id'] . "|" .
    (isset($customer['sno']) ? $customer['sno'] : '') . "|" .
    str_replace("|", " ", $customer['name']) . "|" .
    round($amc_val, 2) . "|" .
    round($total_regexp, 2) . "|" .
    round($amc_value, 2);
												
												
																		
												$bank_balance = isset($bankData[$t['sub_ticket']]) ? $bankData[$t['sub_ticket']] : 0;
												
												// if ($bank_balance > $gst_amount) $bank_balance -= $gst_amount;
												
												
												
												$tkt_id = $t['tkt_id'];
												
												
												foreach ($stageLogs[$tkt_id] ? $stageLogs[$tkt_id] : [] as $log) {
													if ($log['stage_number'] == '7' && in_array($log['cruent_status'], ['LOC RECEIVED','CREDITED'])) {
													// print_r($log);
														
														$total_receivable = $amc_value - $bank_balance;
														$final_payment_due = $total_receivable;
													}
												}
												

												

												

											  if ($t['sub_ticket']) {
												# code...
												if ($t['sub_ticket'] == ' A') {
													  $ticket_no = $t['tkt_id'].$t['sub_ticket'];
													  // $tkt_id = $row['tkt_id'];
												}else{

												 $ticket_no = $t['sub_ticket'];
												 // $tkt_id = $row['tkt_id'];
												}
											  }else{
												 $ticket_no = $t['tkt_id'];
											  }
											  
											  

											if (!empty($milestonePayments[$ticket_no])) {

												foreach ($milestonePayments[$ticket_no] as $stage => $payments) {

													foreach ($payments as $ms) {

														$amt_rec = $ms;
													

														$total_received += $amt_rec;
														$total_received_till_date += $amt_rec;
													}
												}
											}

											$script_id = $t['script_id'];
											$tkt_id = $t['tkt_id'];

											$qry_milestone1 = "SELECT milestone_date, milestone_stage, milestone_amount
											FROM stage_milestone
											WHERE agreement_id = '$script_id'";

											$rowre_milestone = mysqli_query($conn, $qry_milestone1);

											$milestones123 = array();

											while ($milestone_data = mysqli_fetch_assoc($rowre_milestone)) {
											$milestones123[] = array(
											'milestone_stage1' => $milestone_data['milestone_stage'],
											'milestone_amount1' => $milestone_data['milestone_amount']
											);
											}

											if (!empty($milestones[$script_id])) {
											foreach ($milestones[$script_id] as $m) {
											$total_milestone += $m['milestone_amount'];
											}
											}

											if (!empty($milestone_adjustment[$tkt_id])) {
											foreach ($milestone_adjustment[$tkt_id] as $adj) {
											$total_adjustment += $adj['settlement_amount'];
											}
											}

											/* ================= FIXED PART START (IMPORTANT) ================= */
												$original_date = $t['date'];
												$after30 = date('Y-m-d', strtotime($original_date . ' +30 days'));
												$after60 = date('Y-m-d', strtotime($original_date . ' +60 days'));
												$after90 = date('Y-m-d', strtotime($original_date . ' +90 days'));
												$after120 = date('Y-m-d', strtotime($original_date . ' +120 days'));
												$after150 = date('Y-m-d', strtotime($original_date . ' +150 days'));
												$after180 = date('Y-m-d', strtotime($original_date . ' +180 days'));
												foreach ($milestones123 as $milestone) {

													$stage = $milestone['milestone_stage1'];
													// if($stage != ''){
													if(1 == 1){
														$amount = $milestone['milestone_amount1'];



														// settlement
														$settlement = getSettlement($conn, $ticket_no, $stage);
														$net_amount = $amount - $settlement;
													
													

														
														


															$row_stage_log = isset($stageLogs[$tkt_id]) ? $stageLogs[$tkt_id]: array();
														
														
																
																// --- Due / Not Due logic (simplified but same conditions) ---
																$due = false;
																if ($stage == 'ISR Forms') {
																	foreach ($stageLogs[$tkt_id] ? $stageLogs[$tkt_id] : [] as $log) {
																		if ($log['stage_number']==2 && 
																			in_array($log['cruent_status'], ['CUSTOMER PENDING','CP (7 Days)','CP (15 Days)','CP (30 Days)','CP (60 Days)'])) {
																			$due = true;
																		}
																	}
																} elseif ($stage == 'RTA Confirmation') {
																	foreach ($stageLogs[$tkt_id] ? $stageLogs[$tkt_id] : [] as $log) {
																		if ($log['stage_number']==2 && $log['cruent_status']=='DONE') $due = true;
																	}
																} elseif ($stage == 'SRN Filing') {
																	foreach ($stageLogs[$tkt_id] ? $stageLogs[$tkt_id] : [] as $log) {
																		if ($log['stage_number']==2 && $log['cruent_status']=='VR PENDING') $due = true;
																	}
																}elseif ($stage == 'SRN Approved') {
																	foreach ($stageLogs[$tkt_id] ? $stageLogs[$tkt_id] : [] as $log) {
																		if ($log['stage_number'] == '3' && $log['cruent_status']=='DONE') $due = true;
																	}
																} elseif ($stage == 'Within 30 Days') {
																	if (date('Y-m-d') > $after30) $due = true;
																} elseif ($stage == 'Within 60 Days') {
																	if (date('Y-m-d') > $after60) $due = true;
																} elseif ($stage == 'Within 90 Days') {
																	if (date('Y-m-d') > $after90) $due = true;
																}elseif ($stage == 'Within 120 Days') {
																	if (date('Y-m-d') > $after120) $due = true;
																}elseif ($stage == 'Within 150 Days') {
																	if (date('Y-m-d') > $after150) $due = true;
																}elseif ($stage == 'Within 180 Days') {
																	if (date('Y-m-d') > $after180) $due = true;
																}
																
																
																// received
																$received = getReceivedAmount($ticket_no, $stage);
																
																$mil_received = $milestonePayments[$sub_ticket][$stage] ? $milestonePayments[$sub_ticket][$stage] : 0;
																
																$milestone_received += $mil_received;
		
																if($stage){
																	$net_amount -= $received;
																} 
																
																if ($net_amount < 0) {
																	$net_amount = 0;
																}
																
																
																if ($due) {
																
																	$milestone_amt_due += $net_amount;
																	$debug_type = 'DUE';

																} else {
																	$milestone_not_due += $net_amount;
																	 $debug_type = 'NOT_DUE';
																}
																
																
																// if (trim($sub_ticket) == '34894 A' && trim($stage) == 'ISR Forms') {
    // echo "<pre style='background:#fff3cd;border:1px solid #ffc107;padding:10px;'>";
    // echo "DEBUG 34894 A ISR Forms\n";
    // echo "TICKET: " . $tkt_id . "\n";
    // echo "SUB TICKET: " . $sub_ticket . "\n";
    // echo "SCRIPT ID: " . $script_id . "\n";
    // echo "STAGE: " . $stage . "\n";
    // echo "MILESTONE AMOUNT: " . $amount . "\n";
    // echo "SETTLEMENT: " . $settlement . "\n";
    // echo "RECEIVED: " . $received . "\n";
    // echo "NET AMOUNT: " . $net_amount . "\n";
    // echo "TYPE: " . ($due ? 'DUE' : 'NOT_DUE') . "\n";
    // echo "</pre>";
// }
																
																$debug_milestone_rows[] =
																$t['tkt_id'] . "|" .
																$sub_ticket . "|" .
																$t['script_id'] . "|" .
																str_replace("|", " ", $customer['name']) . "|" .
																str_replace("|", " ", $stage) . "|" .
																round($m['milestone_amount'], 2) . "|" .
																round(isset($deduct) ? $deduct : 0, 2) . "|" .
																round(isset($stage_received) ? $stage_received : 0, 2) . "|" .
																round(isset($deduct_received) ? $deduct_received : 0, 2) . "|" .
																round($amount, 2) . "|" .
																$debug_type;

													
														}
												}
												//=============MILESTONE FOREACH CLOSE================//

												$final_amount_received = 0;
												
												if (!empty($milestonePayments[$sub_ticket]['Final Payment'])) {
														
													$final_amount_received += $milestonePayments[$sub_ticket]['Final Payment'] ? $milestonePayments[$sub_ticket]['Final Payment'] : 0;
													
												}
												
												if($final_payment_due > 0){
													
													$final_payment_due -= $final_payment_adjustment;
													// $final_due += $final_payment_due;
												}

												
												if($final_payment_due > 0){
													$final_payment_due -= $final_amount_received;
												}
												if($final_payment_due > 0){
													$final_due += $final_payment_due;
												}
												
												
												//===== Total Payment Received START =========//

												if (!empty($milestonePayments[$sub_ticket])) {
													foreach ($milestonePayments[$sub_ticket] as $stage => $payments) {
														$total_received_till_date += $payments ? $payments : 0;
													}
												}

												/* ================= FIXED PART END ================= */

												}

												$customers = array_unique($customers);

												$ticket_count = php8_count($tickets);
												$customer_count = php8_count($customers);

												$total_zero += $bucket['0-1 Year'];
													$total_one += $bucket['1-2 Year'];
													$total_two += $bucket['2-3 Year'];
													$total_three += $bucket['3-4 Year'];
													$total_four += $bucket['4-5 Year'];
													$total_five += $bucket['5+ Year'];

												$total_ticket_count += $ticket_count;
												$total_customers_count += $customer_count;
												
												$sum_payment_rcvd_till_date += $total_received_till_date;
												$sum_total_milestone += ($total_milestone);
												$sum_milestone_settlement += $total_adjustment;

												$sum_milestone_due += $milestone_amt_due;
												$sum_milestone_not_due += $milestone_not_due;

												$sum_milestone_rcvd += $milestone_received;

												$sum_final_amount_received += $final_amount_received;



												

												$pending_amount = $milestone_amt_due - $milestone_received;
												if($pending_amount > 0 ){
													$pending_amount = $pending_amount;
													$sum_pending_milestone += $pending_amount;
												}else{
													$pending_amount = 0;
												}
											
											
							
											
											
											$without_milestone = $final_amount_received - $total_milestone;
											
											if($without_milestone > 0 ){
												$without_milestone = $without_milestone;
												$sum_without_milestone += $without_milestone;
											}else{
												$without_milestone = 0;
											}
											
											// echo "<pre>";
// echo "FINAL NOT DUE DEBUG\n";
// echo "TOTAL AMC: " . $total_amc . "\n";
// echo "TOTAL RECEIVED TILL DATE: " . $total_received_till_date . "\n";
// echo "REFUND AMT: " . $refund_amt . "\n";
// echo "TOTAL MILESTONE: " . $total_milestone . "\n";
// echo "TOTAL ADJUSTMENT: " . $total_adjustment . "\n";
// echo "FORMULA VALUE: " . (($total_amc - $total_received_till_date - $refund_amt) - ($total_milestone - $total_adjustment)) . "\n";
// echo "</pre>";

												$sum_total_amc += $total_amc;
												// $total_milestone =  max(0, $total_milestone);
								// $total_adjustment =   max(0, $total_adjustment);
											// $final_not_due_total_receivable = $total_amc - $total_received_till_date - $refund_amt;
											// $final_not_due_total_receivable = max(0, $final_not_due_total_receivable);
											// $final_not_due_value = round($final_not_due_total_receivable - ($total_milestone - $total_adjustment), 2);
											// $final_not_due = max(0, $final_not_due_value);
											// $sum_final_not_due += $final_not_due;
											
											$final_not_due = max(0, ($total_amc - $total_received_till_date - $refund_amt) - ($total_milestone - $total_adjustment));
											 $sum_final_not_due += $final_not_due;
											$sum_final_due += $final_due;
											
										//	$refund_amt += $refund_amt;

?>

<tr>
<td><?php echo $master_stage; ?></td>
<td align="right"><?php echo $ticket_count; ?></td>
<td align="right"><?php echo $customer_count; ?></td>
<td align="right"><?php echo round($total_amc,2); ?></td>
<td align="right"><?php echo round($total_received_till_date,2); ?></td>
<td align="right"><?php echo round($total_milestone,2); ?></td>
<td align="right"><?php echo round($total_adjustment,2); ?></td>
<td align="right"><?php echo round($milestone_amt_due,2); ?></td>
<td align="right"><?php echo round($milestone_not_due,2); ?></td>
<td><?= round($milestone_received,2)?></td>
<td align="right"><?php echo round($pending_amount,2); ?></td>
<td><?php echo round($final_due,2);?></td>
<td><?php echo round($final_amount_received,2);?></td>
<td><?php echo round($final_not_due,2);?></td>
<td><?php echo round($without_milestone,2);?></td>
<td><?php echo isset($bucket['0-1 Year']) ? $bucket['0-1 Year'] : 0; ?></td>

<td><?php echo isset($bucket['1-2 Year']) ? $bucket['1-2 Year'] : 0; ?></td>

<td><?php echo isset($bucket['2-3 Year']) ? $bucket['2-3 Year'] : 0; ?></td>

<td><?php echo isset($bucket['3-4 Year']) ? $bucket['3-4 Year'] : 0; ?></td>

<td><?php echo isset($bucket['4-5 Year']) ? $bucket['4-5 Year'] : 0; ?></td>

<td><?php echo isset($bucket['5+ Year']) ? $bucket['5+ Year'] : 0; ?></td>
</tr>

<?php } ?>

<tr style="font-weight:bold">
<th>Total</th>
<th><?php echo $total_ticket_count; ?></th>
<th><?php echo $total_customers_count; ?></th>
<th><?php echo round($sum_total_amc,2); ?></th>
<th><?php echo round($sum_payment_rcvd_till_date,2); ?></th>
<th><?php echo round($sum_total_milestone,2); ?></th>
<th><?php echo round($sum_milestone_settlement,2); ?></th>
<th><?php echo round($sum_milestone_due,2); ?></th>
<th><?php echo round($sum_milestone_not_due,2); ?></th>
<th><?php echo round($sum_milestone_rcvd,2); ?></th>
<th><?php echo round($sum_pending_milestone,2); ?></th>
<th><?php echo round($sum_final_due,2);?></th>
<th><?php echo round($sum_final_amount_received,2)?></th>
<th><?php echo round($sum_final_not_due,2)?></th>
<th><?php echo round($sum_without_milestone,2)?></th>
<th><?php echo $total_zero; ?></th>
											<th><?php echo $total_one; ?></th>
											<th><?php echo $total_two; ?></th>
											<th><?php echo $total_three; ?></th>
											<th><?php echo $total_four; ?></th>
											<th><?php echo $total_five; ?></th>
</tr>

</tbody>
</table>
<?php 
// echo "<h3>AMC DEBUG SECOND REPORT</h3>";
// echo "<textarea style='width:100%;height:350px;font-size:12px;'>";
// echo "REPORT=SECOND\n";
// echo "GRAND_TOTAL_AMC=" . round($sum_total_amc, 2) . "\n";
// echo "tkt_id|sub_ticket|script_id|customer_id|customer_name|amc|reg_exp|total_amc\n";
// echo implode("\n", $debug_amc_rows);
// echo "</textarea>";
?>

<?php
// if ($sub_ticket == '34894 A' && $stage == 'ISR Forms') {
    // echo "<pre>";
    // echo "TICKET: " . $tkt_id . "\n";
    // echo "SUB TICKET: " . $sub_ticket . "\n";
    // echo "SCRIPT ID: " . $script_id . "\n";
    // echo "STAGE: " . $stage . "\n";
    // echo "MILESTONE AMOUNT: " . $amount . "\n";
    // echo "SETTLEMENT: " . $settlement . "\n";
    // echo "RECEIVED: " . $received . "\n";
    // echo "NET AMOUNT: " . $net_amount . "\n";
    // echo "TYPE: " . ($due ? 'DUE' : 'NOT_DUE') . "\n";
    // echo "</pre>";
// }
?>
										
								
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

<script>
$(document).ready(function() {
  $('.select2').select2();
});
</script>





