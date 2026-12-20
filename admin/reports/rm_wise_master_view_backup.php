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
									<table class="table table-hover table-bordered" id="" style="">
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
											<th>Final Receivable</th>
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

// $contractData = [];

// $qry = "SELECT distributor, sub_contract, receivable_amt 
        // FROM contract 
        // WHERE company='" . $_SESSION['company'] . "' 
        // ORDER BY sno DESC";

// $res = mysqli_query($conn, $qry);

// while ($row = mysqli_fetch_assoc($res)) {

    // $key = $row['distributor'] . '|' . $row['sub_contract'];

    // if (!isset($contractData[$key])) {
        // $contractData[$key] = $row['receivable_amt'];
    // }
// }

// $contractData = [];

// $qry = "SELECT distributor, sub_contract, receivable_amt 
        // FROM contract 
        // WHERE company='" . $_SESSION['company'] . "'";

// $res = mysqli_query($conn, $qry);

// while ($row = mysqli_fetch_assoc($res)) {

    // $contractData[] = [
        // 'distributor'    => trim($row['distributor']),
        // 'sub_contract'   => trim($row['sub_contract']),
        // 'receivable_amt' => $row['receivable_amt']
    // ];
// }

							$contractData = array();

								$qry = "SELECT distributor, sub_contract, receivable_amt
										FROM contract
										WHERE company='" . $_SESSION['company'] . "'
										ORDER BY sno DESC";

								$res = mysqli_query($conn, $qry);

								while ($row = mysqli_fetch_assoc($res)) {

									$distributor  = trim($row['distributor']);
									$sub_contract = trim($row['sub_contract']);

									// keep only latest record
									if (!isset($contractData[$distributor])) {

										$contractData[$distributor] = array();
									}

									// latest first because DESC
									$contractData[$distributor][] = array(
										'sub_contract'   => $sub_contract,
										'receivable_amt' => $row['receivable_amt']
									);
								}

/* ================= AMC FUNCTION ================= */

// function fetchAMCValue($customer_name, $tkt_id, $sub_ticket) {

    // global $conn;


    // $amc_value = '';

    // $tkt_text_val = trim(preg_replace("/[0-9]/", "", $sub_ticket));

    // if ($tkt_text_val) {

        // $query = "SELECT receivable_amt 
                  // FROM contract 
                  // WHERE distributor = '$customer_name' 
                  // AND sub_contract REGEXP '$tkt_text_val' 
                  // AND company = '" . $_SESSION['company'] . "' 
                  // ORDER BY sno DESC 
                  // LIMIT 1";

        // $result = mysqli_query($conn, $query);

        // $row = mysqli_fetch_assoc($result);

        // $amc_value = $row ? $row['receivable_amt'] : '';
    // }

    // return $amc_value;
// }

				function fetchAMCValue($customer_name, $tkt_id, $sub_ticket) {

								global $contractData;

								$customer_name = trim($customer_name);

								$tkt_text_val = trim(preg_replace("/[0-9]/", "", $sub_ticket));

								if (!$tkt_text_val) {
									return 0;
								}

								// customer not found
								if (!isset($contractData[$customer_name])) {
									return 0;
								}

								foreach ($contractData[$customer_name] as $contract) {

									if (stripos($contract['sub_contract'], $tkt_text_val) !== false) {

										// first match = latest match
										return $contract['receivable_amt'];
									}
								}

								return 0;
									}

/* ================= TOTAL VARIABLES ================= */

$sum_milestone = 0;
$sum_milestone_adj = 0;
$sum_milestone_due = 0;
$sum_milestone_not_due = 0;
$sum_milestone_received = 0;
$sum_milestone_pending = 0;
$sum_final_payment_due = 0;
$sum_final_payment_received = 0;
$sum_total_received_till_date = 0;
$sum_total_amc = 0;

$from_date = "$currentYears-04-01";
$to_date   = "$nextYears-03-31";

/* ================= FINAL STAGE DATA ================= */

$finalStageData = array();
$finalStageData1 = array();

$qryStage = "SELECT 
                cust_id,

                CASE 
                    WHEN stage7 IS NOT NULL AND stage7 != '' AND stage7 != 'NA' AND stage7 != 'STAGE NOT REACHED' THEN stage7
                    WHEN stage6 IS NOT NULL AND stage6 != '' AND stage6 != 'NA' AND stage6 != 'STAGE NOT REACHED' THEN stage6
                    WHEN stage5 IS NOT NULL AND stage5 != '' AND stage5 != 'NA' AND stage5 != 'STAGE NOT REACHED' THEN stage5
                    WHEN stage4 IS NOT NULL AND stage4 != '' AND stage4 != 'NA' AND stage4 != 'STAGE NOT REACHED' THEN stage4
                    WHEN stage3 IS NOT NULL AND stage3 != '' AND stage3 != 'NA' AND stage3 != 'STAGE NOT REACHED' THEN stage3
                    WHEN stage2 IS NOT NULL AND stage2 != '' AND stage2 != 'NA' AND stage2 != 'STAGE NOT REACHED' THEN stage2
                    WHEN stage1 IS NOT NULL AND stage1 != '' AND stage1 != 'NA' AND stage1 != 'STAGE NOT REACHED' THEN stage1
                END AS final_stage,

                CASE 
                    WHEN stage7 IS NOT NULL AND stage7 != '' AND stage7 != 'NA' AND stage7 != 'STAGE NOT REACHED' THEN 7
                    WHEN stage6 IS NOT NULL AND stage6 != '' AND stage6 != 'NA' AND stage6 != 'STAGE NOT REACHED' THEN 6
                    WHEN stage5 IS NOT NULL AND stage5 != '' AND stage5 != 'NA' AND stage5 != 'STAGE NOT REACHED' THEN 5
                    WHEN stage4 IS NOT NULL AND stage4 != '' AND stage4 != 'NA' AND stage4 != 'STAGE NOT REACHED' THEN 4
                    WHEN stage3 IS NOT NULL AND stage3 != '' AND stage3 != 'NA' AND stage3 != 'STAGE NOT REACHED' THEN 3
                    WHEN stage2 IS NOT NULL AND stage2 != '' AND stage2 != 'NA' AND stage2 != 'STAGE NOT REACHED' THEN 2
                    WHEN stage1 IS NOT NULL AND stage1 != '' AND stage1 != 'NA' AND stage1 != 'STAGE NOT REACHED' THEN 1
                END AS stage_number

            FROM stage_master_status";

$rsStage = mysqli_query($conn, $qryStage);

while ($st = mysqli_fetch_assoc($rsStage)) {

    $mapQry = "SELECT stage_name, master_stage_status_name 
               FROM master_stage_mapping 
               WHERE stage_name = '" . $st['final_stage'] . "'
               AND stage_number = '" . $st['stage_number'] . "'
               LIMIT 1";

    $mapRs = mysqli_query($conn, $mapQry);

    if ($mapRow = mysqli_fetch_assoc($mapRs)) {

        $finalStageData[$st['cust_id']] = $mapRow['stage_name'];

        $finalStageData1[$st['cust_id']] = $mapRow['master_stage_status_name'];
    }
}

/* ================= PRELOAD TICKETS ================= */

if (empty($_GET['select_assignee'])) {

    $query1 = "SELECT status, script_id, cust_id, tkt_id, no_of_shares, sub_ticket, assign_to, date
               FROM support_tktdetails 
               WHERE company_id = '" . $_SESSION['company_id'] . "' 
               AND DATE(date) BETWEEN '$from_date' AND '$to_date'";

} else {

    $query1 = "SELECT status, script_id, cust_id, tkt_id, no_of_shares, sub_ticket, assign_to, date
               FROM support_tktdetails 
               WHERE company_id = '" . $_SESSION['company_id'] . "' 
               AND DATE(date) BETWEEN '$from_date' AND '$to_date'
               AND assign_to = '" . $_GET['select_assignee'] . "'";
}

$result1 = mysqli_query($conn, $query1);

$stageWiseTickets = array();

$ticketIds = [];
$realticketIds = [];
$scriptIds = [];
// $custIds = [];

while ($row = mysqli_fetch_assoc($result1)) {
	
	

    if ($row['sub_ticket']) {

        if ($row['sub_ticket'] == ' A') {

            $tkt_id = $row['tkt_id'] . $row['sub_ticket'];

        } else {

            $tkt_id = $row['sub_ticket'];
        }

    } else {

        $tkt_id = $row['tkt_id'];
    }

    $row['sub_ticket'] = $tkt_id;

    $stage_name = isset($finalStageData[$row['tkt_id']])
        ? $finalStageData[$row['tkt_id']]
        : 'Unknown';

    $stage_status_name = isset($finalStageData1[$row['tkt_id']])
        ? $finalStageData1[$row['tkt_id']]
        : 'Unknown';

    /* ================= GROUP BY MASTER STAGE STATUS ================= */

    $groupKey = $stage_status_name;

    $stageWiseTickets[$groupKey]['stage_status_name'] = $stage_status_name;
    $stageWiseTickets[$groupKey]['tickets'][] = $row;

    $ticketIds[] = $tkt_id;
    $realticketIds[] = $row['tkt_id'];
    $scriptIds[] = $row['script_id'];
    // $custIds[] = $row['cust_id'];
}


/* ================= CUSTOMER DATA ================= */

$customerData = [];

$qryCust = "SELECT email, name, contact 
            FROM customer 
            WHERE company='" . $_SESSION['company'] . "'";

$res = mysqli_query($conn, $qryCust);

while ($row = mysqli_fetch_assoc($res)) {

    $customerData[$row['email']] = $row;
}

/* ================= STAGE LOGS ================= */

$stageLogs = array();

if (!empty($realticketIds)) {

    $res = mysqli_query($conn, "SELECT ticket_id, stage_number, cruent_status 
                                FROM stage_status_log  
                                WHERE status_type = '0' AND ticket_id IN ('" . implode("','", $realticketIds) . "')");

    while ($r = mysqli_fetch_assoc($res)) {

        $stageLogs[$r['ticket_id']][] = $r;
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

/* ================= MILESTONES ================= */

$milestones = array();

if (!empty($scriptIds)) {

    $res = mysqli_query($conn, "SELECT agreement_id, milestone_stage, milestone_amount 
                                FROM stage_milestone 
                                WHERE agreement_id IN ('" . implode("','", $scriptIds) . "')");

    while ($r = mysqli_fetch_assoc($res)) {

        $milestones[$r['agreement_id']][] = $r;
    }
}

/* ================= BANK DATA ================= */

$bankData = [];
$milestonePayments = [];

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

    $res = mysqli_query($conn, $query);

    while ($r = mysqli_fetch_assoc($res)) {

        $bankData[$r['ticket_id']] =
            (isset($bankData[$r['ticket_id']]) ? $bankData[$r['ticket_id']] : 0)
            + $r['credit'];

        $milestonePayments[$r['ticket_id']][$r['milestone_stage']][] = [

            'credit'      => $r['credit'],
            'gst_percent' => $r['gst_percent'],
            'invoice_id'  => $r['invoice_id']
        ];
    }
}

/* ================= MAIN REPORT LOOP ================= */

$total_ticket_count = 0;
$total_customers_count = 0;
$total_zero = 0;
	$total_one = 0;
	$total_two = 0;
	$total_three = 0;
	$total_four = 0;
	$total_five = 0;

foreach ($stageWiseTickets as $master_stage => $stageData) {
	
	$bucket = array(
    '0-1 Year' => 0,
    '1-2 Year' => 0,
    '2-3 Year' => 0,
    '3-4 Year' => 0,
    '4-5 Year' => 0,
    '5+ Year'  => 0
);

    $stage_status_name = $stageData['stage_status_name'];
    $tickets = $stageData['tickets'];

    $total_milestone = 0;
    $total_adjustment = 0;
    $total_due = 0;
    $total_not_due = 0;
    $total_received = 0;
    $total_received_till_date = 0;
    $total_pending = 0;
    $final_due = 0;
    $final_amount_received = 0;
    $total_amc = 0;
	$total_customers = [];
	//$i = 1;
	
	


    foreach ($tickets as $t) {
		
		// echo "<br>";
		// echo $i++;
		// print_r($t['date']);
		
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

		

        $tkt_id = $t['tkt_id'];
        $script_id = $t['script_id'];
        $sub_ticket = $t['sub_ticket'];
		$total_customers[] = $t['cust_id'];

        /* ================= MILESTONE ================= */

        if (!empty($milestones[$script_id])) {

            foreach ($milestones[$script_id] as $m) {

                $total_milestone += $m['milestone_amount'];
            }
        }

        /* ================= ADJUSTMENT ================= */

        if (!empty($milestone_adjustment[$tkt_id])) {

            foreach ($milestone_adjustment[$tkt_id] as $adj) {

                $total_adjustment += $adj['settlement_amount'];
            }
        }

        /* ================= RECEIVED ================= */

        if (!empty($milestonePayments[$sub_ticket])) {

            foreach ($milestonePayments[$sub_ticket] as $stage => $payments) {

                foreach ($payments as $ms) {

                    if (strpos($ms['invoice_id'], 'MMPL') !== false) {

                        $amt = $ms['credit'] / 1.18;

                    } else {

                        $amt = $ms['credit'];
                    }

                    $total_received += $amt;
                    $total_received_till_date += $amt;
                }
            }
        }

        /* ================= PENDING ================= */

        $pending = ($total_milestone - $total_adjustment) - $total_received;

        if ($pending > 0) {

            $total_pending += $pending;
        }

        /* ================= CUSTOMER ================= */

        $customer = isset($customerData[$t['cust_id']])
            ? $customerData[$t['cust_id']]
            : ['name' => 'Unknown'];

        /* ================= AMC ================= */

        $amc_val = 0;

         $amc_val = fetchAMCValue($customer['name'], $tkt_id, $sub_ticket);

        $total_amc += $amc_val;
    }
	
	// echo "<pre>";
// print_r($bucket);
// echo "</pre>";
	//die;
	$total_customers = array_unique($total_customers);

    /* ================= GRAND TOTAL ================= */

    $sum_milestone += $total_milestone;
    $sum_milestone_adj += $total_adjustment;
    $sum_milestone_received += $total_received;
    $sum_total_received_till_date += $total_received_till_date;
    $sum_total_amc += $total_amc;
    $sum_milestone_pending += $total_pending;
	
	$total_ticket_count += php8_count($tickets);
	$total_customers_count += php8_count($total_customers);
	
	$total_zero += $bucket['0-1 Year'];
	$total_one += $bucket['1-2 Year'];
	$total_two += $bucket['2-3 Year'];
	$total_three += $bucket['3-4 Year'];
	$total_four += $bucket['4-5 Year'];
	$total_five += $bucket['5+ Year'];
	
	// echo "<b>FINAL BUCKET BEFORE PRINT</b><br>";
// print_r($bucket);

?>

<tr> 

    <td>
        <?php echo $stage_status_name; ?>
    </td>

    <td align="right">
        <?php echo php8_count($tickets); ?>
    </td>
	
    <td align="right">
        <?php echo php8_count($total_customers); ?>
    </td>
	
    <td align="right">
        <?php echo round($total_amc, 2); ?>
    </td>

    <td align="right">
        <?php echo round($total_received_till_date, 2); ?>
    </td>

    <td align="right">
        <?php echo round($total_milestone - $total_adjustment, 2); ?>
    </td>

    <td align="right">
        <?php echo round($total_adjustment, 2); ?>
    </td>

    <td align="right">
        <?php echo round($total_due, 2); ?>
    </td>

    <td align="right">
        <?php echo round($total_not_due, 2); ?>
    </td>

    <td align="right">
        <?php echo round($total_received, 2); ?>
    </td>

    <td align="right">
        <?php echo round($total_pending, 2); ?>
    </td>

    <td align="right">
        <?php echo round($final_due, 2); ?>
    </td>

    <td align="right">
        <?php echo round($final_amount_received, 2); ?>
    </td>
	<td></td>
	
	<td><?php echo isset($bucket['0-1 Year']) ? $bucket['0-1 Year'] : 0; ?></td>

<td><?php echo isset($bucket['1-2 Year']) ? $bucket['1-2 Year'] : 0; ?></td>

<td><?php echo isset($bucket['2-3 Year']) ? $bucket['2-3 Year'] : 0; ?></td>

<td><?php echo isset($bucket['3-4 Year']) ? $bucket['3-4 Year'] : 0; ?></td>

<td><?php echo isset($bucket['4-5 Year']) ? $bucket['4-5 Year'] : 0; ?></td>

<td><?php echo isset($bucket['5+ Year']) ? $bucket['5+ Year'] : 0; ?></td>
</tr>

<?php } ?>

										<tr style="font-weight:bold">
											<th><b>Total</b></th>
											 <td align="right">
									<?php echo $total_ticket_count; ?>
										</td>
											<td><?php echo $total_customers_count;?></td>
											<td align="right"><?php echo round($sum_total_amc,2); ?></td>
											<td align="right"><?php echo round($sum_total_received_till_date,2); ?></td>
											<td align="right"><?php echo round($sum_milestone,2); ?></td>
											<td align="right"><?php echo round($sum_milestone_adj,2); ?></td>
											<td align="right"><?php echo round($sum_milestone_due,2); ?></td>
											<td align="right"><?php echo round($sum_milestone_not_due,2); ?></td>
											<td align="right"><?php echo round($sum_milestone_received,2); ?></td>
											<td align="right"><?php echo round($sum_milestone_pending,2); ?></td>
											<td align="right"><?php echo round($sum_final_payment_due,2); ?></td>
											<td align="right"><?php echo round($sum_final_payment_received,2); ?></td>
											<td></td>
											<td><?php echo $total_zero; ?></td>
											<td><?php echo $total_one; ?></td>
											<td><?php echo $total_two; ?></td>
											<td><?php echo $total_three; ?></td>
											<td><?php echo $total_four; ?></td>
											<td><?php echo $total_five; ?></td>


											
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

<script>
$(document).ready(function() {
  $('.select2').select2();
});
</script>





