<!DOCTYPE html>
<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once "chklogin.php";

	// ini_set('display_errors', '1');
	// ini_set('display_startup_errors', '1');
	// error_reporting(E_ALL); 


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
	
	function showHierarchy($manager_sno, $month, $year, $conn, $level = 1, &$team_snos)
	{
		 $qry = "
			SELECT
				tm.*,
				u.sno,
				u.userid,
				u.display_username
			FROM team_management tm
			LEFT JOIN user u
				ON u.userid = tm.userid
			WHERE tm.reporting_manager = '$manager_sno'
			AND tm.month = '$month'
			AND tm.year = '$year'
			ORDER BY tm.reporting_level DESC
		";

		$rs = mysqli_query($conn, $qry);

		while ($row = mysqli_fetch_assoc($rs))
		{
			// Current employee
			$team_snos[] = $row['sno'];

			// Recursive call
			showHierarchy(
				$row['sno'],
				$month,
				$year,
				$conn,
				$level + 1,
				$team_snos
			);
		}
	}


	function getTeamEmployees($manager_sno, $month, $year, $conn, &$team_snos)
	{
		$month = intval($month);
		$qry = "
			SELECT u.sno
			FROM team_management tm
			LEFT JOIN user u
				ON u.userid = tm.userid
			WHERE tm.reporting_manager = '$manager_sno'
			AND tm.month = '$month'
			AND tm.year = '$year'
		";

		$rs = mysqli_query($conn, $qry);

		if (!$rs) {
			die(mysqli_error($conn));
		}

		while ($row = mysqli_fetch_assoc($rs)) {

			if (!empty($row['sno'])) {
				$team_snos[] = $row['sno'];
			}

			getTeamEmployees(
				$row['sno'],
				$month,
				$year,
				$conn,
				$team_snos
			);
		}
	}


function getTeamMembersforadd(
    $manager_sno,
    $month,
    $year,
    $conn,
    &$team_users_for_add,
    $max_level
)
{
     $qry = "
    SELECT
        tm.user_level,
        u.sno
    FROM team_management tm
    INNER JOIN user u
        ON u.userid = tm.userid
    WHERE tm.reporting_manager = '$manager_sno'
    AND tm.month = '$month'
    AND tm.year = '$year'
    ";

    foreach (incentiveReportReadRows($conn, $qry) as $row)
    {
        // Sirf required level wale users add karo
        if($row['user_level'] <= $max_level)
        {
            $team_users_for_add[] = $row['sno'];
        }

        // Niche ki hierarchy bhi check karo
        getTeamMembersforadd(
            $row['sno'],
            $month,
            $year,
            $conn,
            $team_users_for_add,
            $max_level
        );
    }
}

// Reuse SELECT results within this report request. Bound the cache for large reports.
function incentiveReportReadRows($conn, $sql, $monthlyCounts = false)
{
    static $cache = array();
    static $cacheBytes = array(0, 0);
    $cachePool = (int) $monthlyCounts;

    if (isset($cache[$sql])) {
        return unserialize($cache[$sql]);
    }

    $result = mysqli_query($conn, $sql);
    if (!$result) {
        return array();
    }

    $rows = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    mysqli_free_result($result);

    $serializedRows = serialize($rows);
    $entryBytes = strlen($sql) + strlen($serializedRows) + 256;
    if ($cacheBytes[$cachePool] + $entryBytes <= 4 * 1024 * 1024) {
        $cache[$sql] = $serializedRows;
        $cacheBytes[$cachePool] += $entryBytes;
    }

    return $rows;
}

function incentiveReportMonthRowCount($conn, $sql, $month)
{
    foreach (incentiveReportReadRows($conn, $sql, true) as $row) {
        if ($row['report_month'] !== null && (string) $row['report_month'] === (string) $month) {
            return (int) $row['report_count'];
        }
    }

    return 0;
}

// Single-row convenience wrapper over the same per-request cache — for the
// many places that do one query + one mysqli_fetch_assoc(). Preload-style
// reuse: if the exact same SQL (e.g. same user's join_date) is asked for
// again later in this request (another month, another section), it's
// served from memory instead of hitting MySQL again.
function incentiveReportReadRow($conn, $sql)
{
    $rows = incentiveReportReadRows($conn, $sql);
    return $rows ? $rows[0] : array();
}

	function generateFinancialYearOptions($startYear = 2015, $selectedYear = null)
{
    $currentYear = date('Y');

    // default selected year
    if ($selectedYear === null) {
        $selectedYear = $currentYear;
    }

    $options = "<option value=''>Please Select Year</option>\n";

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
	
	 $currentYears= $_GET['select_year']; 
	$nextYears = $currentYears + 1;
		visited($_SERVER['REMOTE_ADDR'], "Visited:MIS Report Management/Cash Flow MIS Report Page | Year Selected: ".$currentYears."-".$nextYears, $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

}

 else {
    $currentMonth = date('n');
    if ($currentMonth >= 4) {
        $currentYears = date('Y'); // Current year
        $nextYears = $currentYears + 1; // Next year
    } else {
        $currentYears = date('Y') - 1; // Previous year
        $nextYears = $currentYears + 1; // Adjust for next year
    }
    
}


$company_id = $_SESSION['company_id'];


		

$qry_sel = "
SELECT *
FROM tbl_wave_off
WHERE company_id = '$company_id'
AND (
    (year = '$currentYears' AND month >= 4)
    OR
    (year = '$nextYears' AND month <= 3)
)
ORDER BY year ASC, month ASC
";

$rs_sel = mysqli_query($conn, $qry_sel);

$wave_off = [];

while($row_sel = mysqli_fetch_assoc($rs_sel)){

    $month = str_pad($row_sel['month'], 2, '0', STR_PAD_LEFT);

    $wave_off[$month] = [
        'individual_amount' => $row_sel['individual_amount'],
        'team_amount'       => $row_sel['team_amount'],
        'floor_amount'       => $row_sel['floor_amount']
    ];
}


/* =========================
   INDIVIDUAL AMOUNT
========================= */



 $april_ind_amt     = isset($wave_off['04']['individual_amount']) ? $wave_off['04']['individual_amount'] : 0;
 $may_ind_amt       = isset($wave_off['05']['individual_amount']) ? $wave_off['05']['individual_amount'] : 0;
 $june_ind_amt      = isset($wave_off['06']['individual_amount']) ? $wave_off['06']['individual_amount'] : 0;
$july_ind_amt      = isset($wave_off['07']['individual_amount']) ? $wave_off['07']['individual_amount'] : 0;
$august_ind_amt    = isset($wave_off['08']['individual_amount']) ? $wave_off['08']['individual_amount'] : 0;
$september_ind_amt = isset($wave_off['09']['individual_amount']) ? $wave_off['09']['individual_amount'] : 0;
$october_ind_amt   = isset($wave_off['10']['individual_amount']) ? $wave_off['10']['individual_amount'] : 0;
$november_ind_amt  = isset($wave_off['11']['individual_amount']) ? $wave_off['11']['individual_amount'] : 0;
$december_ind_amt  = isset($wave_off['12']['individual_amount']) ? $wave_off['12']['individual_amount'] : 0;
$january_ind_amt   = isset($wave_off['01']['individual_amount']) ? $wave_off['01']['individual_amount'] : 0;
$february_ind_amt  = isset($wave_off['02']['individual_amount']) ? $wave_off['02']['individual_amount'] : 0;
$march_ind_amt     = isset($wave_off['03']['individual_amount']) ? $wave_off['03']['individual_amount'] : 0;


/* =========================
   TEAM AMOUNT
========================= */

$april_team_amt     = isset($wave_off['04']['team_amount']) ? $wave_off['04']['team_amount'] : 0;
$may_team_amt       = isset($wave_off['05']['team_amount']) ? $wave_off['05']['team_amount'] : 0;
$june_team_amt      = isset($wave_off['06']['team_amount']) ? $wave_off['06']['team_amount'] : 0;
$july_team_amt      = isset($wave_off['07']['team_amount']) ? $wave_off['07']['team_amount'] : 0;
$august_team_amt    = isset($wave_off['08']['team_amount']) ? $wave_off['08']['team_amount'] : 0;
$september_team_amt = isset($wave_off['09']['team_amount']) ? $wave_off['09']['team_amount'] : 0;
$october_team_amt   = isset($wave_off['10']['team_amount']) ? $wave_off['10']['team_amount'] : 0;
$november_team_amt  = isset($wave_off['11']['team_amount']) ? $wave_off['11']['team_amount'] : 0;
$december_team_amt  = isset($wave_off['12']['team_amount']) ? $wave_off['12']['team_amount'] : 0;
$january_team_amt   = isset($wave_off['01']['team_amount']) ? $wave_off['01']['team_amount'] : 0;
$february_team_amt  = isset($wave_off['02']['team_amount']) ? $wave_off['02']['team_amount'] : 0;
$march_team_amt     = isset($wave_off['03']['team_amount']) ? $wave_off['03']['team_amount'] : 0;


//floor amount 

$april_floor_amt     = isset($wave_off['04']['floor_amount']) ? $wave_off['04']['floor_amount'] : 0;
$may_floor_amt     = isset($wave_off['05']['floor_amount']) ? $wave_off['05']['floor_amount'] : 0;
$june_floor_amt     = isset($wave_off['06']['floor_amount']) ? $wave_off['06']['floor_amount'] : 0;
$july_floor_amt     = isset($wave_off['07']['floor_amount']) ? $wave_off['07']['floor_amount'] : 0;
$august_floor_amt     = isset($wave_off['08']['floor_amount']) ? $wave_off['08']['floor_amount'] : 0;
$september_floor_amt     = isset($wave_off['09']['floor_amount']) ? $wave_off['09']['floor_amount'] : 0;
$october_floor_amt     = isset($wave_off['10']['floor_amount']) ? $wave_off['10']['floor_amount'] : 0;
$november_floor_amt     = isset($wave_off['11']['floor_amount']) ? $wave_off['11']['floor_amount'] : 0;
$december_floor_amt     = isset($wave_off['12']['floor_amount']) ? $wave_off['12']['floor_amount'] : 0;
$january_floor_amt     = isset($wave_off['01']['floor_amount']) ? $wave_off['01']['floor_amount'] : 0;
$february_floor_amt     = isset($wave_off['02']['floor_amount']) ? $wave_off['02']['floor_amount'] : 0;
$march_floor_amt     = isset($wave_off['03']['floor_amount']) ? $wave_off['03']['floor_amount'] : 0;

?>


   

    <!----------------------- Start : Your page Content ----------------------->
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date').datepick();
$('#e_date').datepick();
});
</script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
.select2-container .select2-selection--single{
	height:34px !important;
}
</style>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">


               <section class="content-header md_dvice">
		<div class="row">
         <div class="col-md-6 col-sm-5 col-xs-12">
            <h1 style="float:left;">Incentive MIS Report</h1>
		 </div>
		 </div>
		 
		 
		<div class="row">
			<form class="mart15" method="get" action="incentive_report_yearly.php" style="float:right; width:100%">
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
							<select name="select_order_by" class="form-control select2" style="" required>
							<option value=''>--Sales Person--</option>
						
					<?php 
					$qry_invoice = "select sno,display_username,userid from user where company = '".$_SESSION['company']."' order by display_username ASC";
					$row_rs = mysqli_query($conn,$qry_invoice);
					while($row_inv = mysqli_fetch_assoc($row_rs)){
					
					?>
					<option value="<?php echo $row_inv['sno']?>"><?php echo $row_inv['display_username']?>(<?php echo $row_inv['userid']?>)</option>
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
                                    <i class="fa fa-cogs"></i>Incentive MIS Report (FY: <?php echo $currentYears;?> - <?php echo $nextYears?>)
                                </div>

                            </div>
                            <div class="portlet-body">
                                
                                <div class="table-scrollable" style="overflow-x:scroll;">
                                   <table class="table table-hover table-bordered" id="lead_info">
<thead>
<tr style="background-color:#d9EAF7">
    <th>Sales-Milestonewise</th>
    <th>April</th>
    <th>May</th>
    <th>June</th>
    <th>July</th>
    <th>August</th>
    <th>September</th>
    <th>October</th>
    <th>November</th>
    <th>December</th>
    <th>January</th>
    <th>February</th>
    <th>March</th>
    <th>Total</th>
</tr>
</thead>

<tbody>

<?php 





$months = [
    '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
    '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
];

$credit_months = [
    '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
    '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
];



$monthMap = [
    '04' => 'april', '05' => 'may', '06' => 'june', '07' => 'july',
    '08' => 'august', '09' => 'september', '10' => 'october',
    '11' => 'november', '12' => 'december',
    '01' => 'january', '02' => 'february', '03' => 'march'
];


if(!empty($_GET['select_order_by'])){
	
	
	
	//floor wali condtion apply krte hain ab 
	
	//phle me emp target se partiuclar finanicla year ka users niklaunga jiska target 0 na ho 
$gettargets = "
SELECT
emp_id,

IFNULL(SUM(CASE WHEN month = 4  AND target_amt > 0 THEN target_amt ELSE 0 END),0) AS april,
IFNULL(SUM(CASE WHEN month = 5  AND target_amt > 0 THEN target_amt ELSE 0 END),0) AS may,
IFNULL(SUM(CASE WHEN month = 6  AND target_amt > 0 THEN target_amt ELSE 0 END),0) AS june,
IFNULL(SUM(CASE WHEN month = 7  AND target_amt > 0 THEN target_amt ELSE 0 END),0) AS july,
IFNULL(SUM(CASE WHEN month = 8  AND target_amt > 0 THEN target_amt ELSE 0 END),0) AS august,
IFNULL(SUM(CASE WHEN month = 9  AND target_amt > 0 THEN target_amt ELSE 0 END),0) AS september,
IFNULL(SUM(CASE WHEN month = 10 AND target_amt > 0 THEN target_amt ELSE 0 END),0) AS october,
IFNULL(SUM(CASE WHEN month = 11 AND target_amt > 0 THEN target_amt ELSE 0 END),0) AS november,
IFNULL(SUM(CASE WHEN month = 12 AND target_amt > 0 THEN target_amt ELSE 0 END),0) AS december,
IFNULL(SUM(CASE WHEN month = 1  AND target_amt > 0 THEN target_amt ELSE 0 END),0) AS january,
IFNULL(SUM(CASE WHEN month = 2  AND target_amt > 0 THEN target_amt ELSE 0 END),0) AS february,
IFNULL(SUM(CASE WHEN month = 3  AND target_amt > 0 THEN target_amt ELSE 0 END),0) AS march

FROM emp_target

WHERE (
    (year = '$currentYears' AND month >= 4)
    OR
    (year = '$nextYears' AND month <= 3)
)

GROUP BY emp_id

HAVING
april > 0
OR may > 0
OR june > 0
OR july > 0
OR august > 0
OR september > 0
OR october > 0
OR november > 0
OR december > 0
OR january > 0
OR february > 0
OR march > 0
";

$rs_targets = mysqli_query($conn,$gettargets);

// Grand Totals
$total_april = 0;
$total_may = 0;
$total_june = 0;
$total_july = 0;
$total_august = 0;
$total_september = 0;
$total_october = 0;
$total_november = 0;
$total_december = 0;
$total_january = 0;
$total_february = 0;
$total_march = 0;

$totalSalesMonths = array(
    '04'=>0,
    '05'=>0,
    '06'=>0,
    '07'=>0,
    '08'=>0,
    '09'=>0,
    '10'=>0,
    '11'=>0,
    '12'=>0,
    '01'=>0,
    '02'=>0,
    '03'=>0
);

$totalExpenseMonths = array(
    '04'=>0,
    '05'=>0,
    '06'=>0,
    '07'=>0,
    '08'=>0,
    '09'=>0,
    '10'=>0,
    '11'=>0,
    '12'=>0,
    '01'=>0,
    '02'=>0,
    '03'=>0
);

while($rowTargetData = mysqli_fetch_assoc($rs_targets)){

  

    // userid fetch
     $targetEmpId = $rowTargetData['emp_id'];
	 
	 

    // userid fetch
    $qryUserIdFetch = "SELECT userid FROM user WHERE sno = '$targetEmpId'";
    $rowUserIdFetch = incentiveReportReadRow($conn, $qryUserIdFetch);

    $targetUserId = $rowUserIdFetch['userid'];

    // joining date
    $qryEmployeeJoinDate = "
    SELECT join_date 
    FROM employee 
    WHERE company = '".$_SESSION['company']."' 
    AND eid = '".$targetUserId."'
    ";

    $rowEmployeeJoinDate = incentiveReportReadRow($conn, $qryEmployeeJoinDate);

    $employeeJoinDate = date('Y-m-d', strtotime($rowEmployeeJoinDate['join_date']));

    // tickets
    $qrySupportTickets = "SELECT tkt_id, sub_ticket
FROM support_tktdetails
WHERE add_by = '$targetEmpId'
AND company_id = '".$_SESSION['company_id']."'
AND DATE(date) >= '$employeeJoinDate'";

    $rsSupportTickets = incentiveReportReadRows($conn, $qrySupportTickets);

    foreach ($rsSupportTickets as $rowSupportTicket){

        // ticket id
        if ($rowSupportTicket['sub_ticket']) {

            if ($rowSupportTicket['sub_ticket'] == ' A') {

                $finalTicketId = trim($rowSupportTicket['tkt_id'].$rowSupportTicket['sub_ticket']);

            } else {

                $finalTicketId = trim($rowSupportTicket['sub_ticket']);
            }

        } else {

            $finalTicketId = trim($rowSupportTicket['tkt_id']);
        }

        // sales pre
        // $qrySalesPreData = "
        // SELECT maxid, rate 
        // FROM sales_pre 
        // WHERE ticket_id = '$finalTicketId'
        // ";
		
		$qrySalesPreData = "SELECT maxid, rate, milestone_stage
FROM sales_pre
WHERE ticket_id = '$finalTicketId'
AND milestone_stage IS NOT NULL
AND milestone_stage <> ''
AND milestone_stage NOT IN ('Legal Heir','Stamp Paper','Gazette','Sucession')";

        $rsSalesPreData = incentiveReportReadRows($conn, $qrySalesPreData);

        foreach ($rsSalesPreData as $rowSalesPreData){

            $salesMaxId = $rowSalesPreData['maxid'];
            $salesRateValue = $rowSalesPreData['rate'];

            // sales data
            $qrySalesData = "
            SELECT p_date 
            FROM sales 
            WHERE maxid = '$salesMaxId' 
            AND p_date BETWEEN '$currentYears-04-01' AND '$nextYears-03-31'
            AND company = '".$_SESSION['company']."'
            AND EXISTS (
                SELECT 1
                FROM invoice inv
                WHERE inv.invoice_no = sales.invoice
                AND inv.order_by = '".$targetUserId."'
            )
            ";

            $rsSalesData = incentiveReportReadRows($conn, $qrySalesData);

            foreach ($rsSalesData as $rowSalesData){

                $salesMonthNumber = date('m', strtotime($rowSalesData['p_date']));

               $monthTargetMap = array(
    '04' => $rowTargetData['april'],
    '05' => $rowTargetData['may'],
    '06' => $rowTargetData['june'],
    '07' => $rowTargetData['july'],
    '08' => $rowTargetData['august'],
    '09' => $rowTargetData['september'],
    '10' => $rowTargetData['october'],
    '11' => $rowTargetData['november'],
    '12' => $rowTargetData['december'],
    '01' => $rowTargetData['january'],
    '02' => $rowTargetData['february'],
    '03' => $rowTargetData['march']
);

if(isset($monthTargetMap[$salesMonthNumber]) && $monthTargetMap[$salesMonthNumber] > 0){

    $totalSalesMonths[$salesMonthNumber] += $salesRateValue;

}
            }
        }
    }
	
	
	 // EXPENSE QUERY
         // $qry_emp_exp_join = "

    // SELECT  

    // SUM(CASE WHEN MONTH(e.date)=4  THEN e.amt ELSE 0 END) AS april,
    // SUM(CASE WHEN MONTH(e.date)=5  THEN e.amt ELSE 0 END) AS may,
    // SUM(CASE WHEN MONTH(e.date)=6  THEN e.amt ELSE 0 END) AS june,
    // SUM(CASE WHEN MONTH(e.date)=7  THEN e.amt ELSE 0 END) AS july,
    // SUM(CASE WHEN MONTH(e.date)=8  THEN e.amt ELSE 0 END) AS august,
    // SUM(CASE WHEN MONTH(e.date)=9  THEN e.amt ELSE 0 END) AS september,
    // SUM(CASE WHEN MONTH(e.date)=10 THEN e.amt ELSE 0 END) AS october,
    // SUM(CASE WHEN MONTH(e.date)=11 THEN e.amt ELSE 0 END) AS november,
    // SUM(CASE WHEN MONTH(e.date)=12 THEN e.amt ELSE 0 END) AS december,
    // SUM(CASE WHEN MONTH(e.date)=1  THEN e.amt ELSE 0 END) AS january,
    // SUM(CASE WHEN MONTH(e.date)=2  THEN e.amt ELSE 0 END) AS february,
    // SUM(CASE WHEN MONTH(e.date)=3  THEN e.amt ELSE 0 END) AS march

    // FROM emp_expenses e

    // JOIN support_tktdetails s 
    // ON e.ticket_id = 
    // CASE 
        // WHEN s.sub_ticket = 'A' THEN CONCAT(s.tkt_id,'A')
        // WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
        // ELSE s.sub_ticket
    // END

    // WHERE s.add_by = '".$targetEmpId."'
    // AND DATE(s.date) >= '$employeeJoinDate'
    // AND e.type = 'Commissions and fees'
    // AND e.date >= '$currentYears-04-01'
    // AND e.date <= '$nextYears-03-31'
    // ";
	
	
	 $qry_emp_exp_join = "

SELECT

SUM(CASE WHEN MONTH(p.p_date)=4  THEN pp.amt ELSE 0 END) AS april,
SUM(CASE WHEN MONTH(p.p_date)=5  THEN pp.amt ELSE 0 END) AS may,
SUM(CASE WHEN MONTH(p.p_date)=6  THEN pp.amt ELSE 0 END) AS june,
SUM(CASE WHEN MONTH(p.p_date)=7  THEN pp.amt ELSE 0 END) AS july,
SUM(CASE WHEN MONTH(p.p_date)=8  THEN pp.amt ELSE 0 END) AS august,
SUM(CASE WHEN MONTH(p.p_date)=9  THEN pp.amt ELSE 0 END) AS september,
SUM(CASE WHEN MONTH(p.p_date)=10 THEN pp.amt ELSE 0 END) AS october,
SUM(CASE WHEN MONTH(p.p_date)=11 THEN pp.amt ELSE 0 END) AS november,
SUM(CASE WHEN MONTH(p.p_date)=12 THEN pp.amt ELSE 0 END) AS december,
SUM(CASE WHEN MONTH(p.p_date)=1  THEN pp.amt ELSE 0 END) AS january,
SUM(CASE WHEN MONTH(p.p_date)=2  THEN pp.amt ELSE 0 END) AS february,
SUM(CASE WHEN MONTH(p.p_date)=3  THEN pp.amt ELSE 0 END) AS march,
SUM(pp.amt) AS total

FROM purchase_pre pp

INNER JOIN purchase p
    ON pp.maxid = p.maxid

INNER JOIN support_tktdetails s
    ON pp.ticket_id = CASE
                        WHEN s.sub_ticket = ' A'
                            THEN CONCAT(s.tkt_id,'A')
                        WHEN s.sub_ticket IS NULL
                             OR s.sub_ticket = ''
                            THEN s.tkt_id
                        ELSE s.sub_ticket
                      END

WHERE s.add_by = '".$targetEmpId."'
AND DATE(s.date) >= '$employeeJoinDate'
AND pp.acc_n = 'Commissions and fees'
AND p.p_date >= '$currentYears-04-01'
AND p.p_date <= '$nextYears-03-31'";

    $row_emp_exp_join = incentiveReportReadRow($conn, $qry_emp_exp_join);


    // EXPENSE TOTALS
    if($rowTargetData['april'] > 0){
    $totalExpenseMonths['04'] += $row_emp_exp_join['april'];
}

if($rowTargetData['may'] > 0){
    $totalExpenseMonths['05'] += $row_emp_exp_join['may'];
}

if($rowTargetData['june'] > 0){
    $totalExpenseMonths['06'] += $row_emp_exp_join['june'];
}

if($rowTargetData['july'] > 0){
    $totalExpenseMonths['07'] += $row_emp_exp_join['july'];
}

if($rowTargetData['august'] > 0){
    $totalExpenseMonths['08'] += $row_emp_exp_join['august'];
}

if($rowTargetData['september'] > 0){
    $totalExpenseMonths['09'] += $row_emp_exp_join['september'];
}

if($rowTargetData['october'] > 0){
    $totalExpenseMonths['10'] += $row_emp_exp_join['october'];
}

if($rowTargetData['november'] > 0){
    $totalExpenseMonths['11'] += $row_emp_exp_join['november'];
}

if($rowTargetData['december'] > 0){
    $totalExpenseMonths['12'] += $row_emp_exp_join['december'];
}

if($rowTargetData['january'] > 0){
    $totalExpenseMonths['01'] += $row_emp_exp_join['january'];
}

if($rowTargetData['february'] > 0){
    $totalExpenseMonths['02'] += $row_emp_exp_join['february'];
}

if($rowTargetData['march'] > 0){
    $totalExpenseMonths['03'] += $row_emp_exp_join['march'];
}


      $total_april += $rowTargetData['april'];
    $total_may += $rowTargetData['may'];
    $total_june += $rowTargetData['june'];
    $total_july += $rowTargetData['july'];
    $total_august += $rowTargetData['august'];
    $total_september += $rowTargetData['september'];
    $total_october += $rowTargetData['october'];
    $total_november += $rowTargetData['november'];
    $total_december += $rowTargetData['december'];
    $total_january += $rowTargetData['january'];
    $total_february += $rowTargetData['february'];
    $total_march += $rowTargetData['march'];

   // echo "<hr>";
}

// Final Grand Totals

// SALES TOTALS
// echo "<h2>SALES TOTAL</h2>";

// echo "March : ".$total_march."<br>";
// echo "April : ".$totalSalesMonths['04']."<br>";
// echo "May : ".$totalSalesMonths['05']."<br>";
// echo "June : ".$totalSalesMonths['06']."<br>";
// echo "July : ".$totalSalesMonths['07']."<br>";
 //echo "August : ".$totalSalesMonths['08']."<br>";
// echo "September : ".$totalSalesMonths['09']."<br>";
// echo "October : ".$totalSalesMonths['10']."<br>";
// echo "November : ".$totalSalesMonths['11']."<br>";
 //echo "December : ".$totalSalesMonths['12']."<br>";
// echo "January : ".$totalSalesMonths['01']."<br>";
// echo "February : ".$totalSalesMonths['02']."<br>";
// echo "March : ".$totalSalesMonths['03']."<br>";



// TARGET TOTALS
// echo "<h2>TARGET TOTAL</h2>";

// echo "April : ".$total_april."<br>";
// echo "May : ".$total_may."<br>";
// echo "June : ".$total_june."<br>";
// echo "July : ".$total_july."<br>";
 //echo "August : ".$total_august."<br>";
// echo "September : ".$total_september."<br>";
// echo "October : ".$total_october."<br>";
// echo "November : ".$total_november."<br>";
 //echo "December : ".$total_december."<br>";
// echo "January : ".$total_january."<br>";
// echo "February : ".$total_february."<br>";
// echo "March : ".$total_march."<br>";



// EXPENSE TOTALS
// echo "<h2>EXPENSE TOTAL</h2>";

// echo "April : ".$totalExpenseMonths['04']."<br>";
// echo "May : ".$totalExpenseMonths['05']."<br>";
// echo "June : ".$totalExpenseMonths['06']."<br>";
// echo "July : ".$totalExpenseMonths['07']."<br>";
 //echo "August : ".$totalExpenseMonths['08']."<br>";
// echo "September : ".$totalExpenseMonths['09']."<br>";
// echo "October : ".$totalExpenseMonths['10']."<br>";
// echo "November : ".$totalExpenseMonths['11']."<br>";
 //echo "December : ".$totalExpenseMonths['12']."<br>";
// echo "January : ".$totalExpenseMonths['01']."<br>";
// echo "February : ".$totalExpenseMonths['02']."<br>";
// echo "March : ".$totalExpenseMonths['03']."<br>";

// NET SALES TOTAL
//echo "<h2>NET SALES TOTAL</h2>";

$net_april = $totalSalesMonths['04'] - $totalExpenseMonths['04'];
$net_may = $totalSalesMonths['05'] - $totalExpenseMonths['05'];
$net_june = $totalSalesMonths['06'] - $totalExpenseMonths['06'];
$net_july = $totalSalesMonths['07'] - $totalExpenseMonths['07'];
$net_august = $totalSalesMonths['08'] - $totalExpenseMonths['08'];
$net_september = $totalSalesMonths['09'] - $totalExpenseMonths['09'];
$net_october = $totalSalesMonths['10'] - $totalExpenseMonths['10'];
$net_november = $totalSalesMonths['11'] - $totalExpenseMonths['11'];
$net_december = $totalSalesMonths['12'] - $totalExpenseMonths['12'];
$net_january = $totalSalesMonths['01'] - $totalExpenseMonths['01'];
$net_february = $totalSalesMonths['02'] - $totalExpenseMonths['02'];
$net_march = $totalSalesMonths['03'] - $totalExpenseMonths['03'];




	
	
	
	
	
	//floor wali condtion end yhn 
	
	
	
//icetive details 
$person_id = $_GET['select_order_by'];
$qry_team = "select user_level from team_management where user_sno ='$person_id' order by id desc limit 1";
$rs_team = mysqli_query($conn,$qry_team);
$row_team = mysqli_fetch_assoc($rs_team);
  $user_level = $row_team['user_level'];
 
 
   $qry_inc_percentage = "SELECT month, incentive_percentage, incentive_percentage_below 
FROM team_incentive 
WHERE reporting_manager = '$person_id'
AND (
    (year = '$currentYears' AND month >= 4)
    OR
    (year = '$nextYears' AND month <= 3)
)";
 

 


$rs_inc = mysqli_query($conn, $qry_inc_percentage);

$inc_above = [
    '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
    '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
];

$inc_below = [
    '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
    '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
];

while($row_inc = mysqli_fetch_assoc($rs_inc)){
    $month = str_pad($row_inc['month'], 2, '0', STR_PAD_LEFT);

    $inc_above[$month] = $row_inc['incentive_percentage'];
    $inc_below[$month] = $row_inc['incentive_percentage_below'];
}
	  
 
 //get reporitng mangaer kis kiska hai ye 
 
    //$qry_reporting = "select user_sno,userid from team_management where reporting_level = '$user_level' and reporting_manager='$person_id'";
   // $qry_reporting = "select user_sno,userid from team_management where reporting_manager='$person_id'";


$qry_reporting = "
SELECT 
    user_sno,
    userid,
    month,
    year
FROM team_management
WHERE reporting_manager = '$person_id'
AND (
    (year = '$currentYears' AND month >= 4)
    OR
    (year = '$nextYears' AND month <= 3)
)
";

$rs_reporting = mysqli_query($conn,$qry_reporting);

$teamEmployees = array();

while($row_reporting = mysqli_fetch_assoc($rs_reporting)){

    $monthKey = sprintf("%02d", $row_reporting['month']);

    if(!isset($teamEmployees[$monthKey])){
        $teamEmployees[$monthKey] = array();
    }

    $teamEmployees[$monthKey][] = array(
        'user_sno' => $row_reporting['user_sno'],
        'userid'   => $row_reporting['userid']
    );
}


$tl_incentive = 0;
$teamMonthStatus = array();

foreach($teamEmployees as $monthKey => $employees){

    foreach($employees as $emp){

        $user_sno = $emp['user_sno'];
        $user_id  = $emp['userid'];


        $monthsrep = array(
            '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
            '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
        );

        $milestoneData = array();


        // USER DETAILS
        $getUserQuery = "SELECT display_username, userid 
        FROM user 
        WHERE sno = '$user_sno'";

        $rowUser = incentiveReportReadRow($conn, $getUserQuery);


        // JOIN DATE
        $getEmployeeQuery = "
        SELECT join_date
        FROM employee
        WHERE company = '".$_SESSION['company']."'
        AND eid = '".$rowUser['userid']."'
        ";

        $rowEmployee = incentiveReportReadRow($conn, $getEmployeeQuery);

        $dateOfJoining = date('Y-m-d', strtotime($rowEmployee['join_date']));


        // TARGET QUERY
        $getTargetQuery = "
        SELECT
        IFNULL(SUM(CASE WHEN month = 4  THEN target_amt ELSE 0 END),0) AS april,
        IFNULL(SUM(CASE WHEN month = 5  THEN target_amt ELSE 0 END),0) AS may,
        IFNULL(SUM(CASE WHEN month = 6  THEN target_amt ELSE 0 END),0) AS june,
        IFNULL(SUM(CASE WHEN month = 7  THEN target_amt ELSE 0 END),0) AS july,
        IFNULL(SUM(CASE WHEN month = 8  THEN target_amt ELSE 0 END),0) AS august,
        IFNULL(SUM(CASE WHEN month = 9  THEN target_amt ELSE 0 END),0) AS september,
        IFNULL(SUM(CASE WHEN month = 10 THEN target_amt ELSE 0 END),0) AS october,
        IFNULL(SUM(CASE WHEN month = 11 THEN target_amt ELSE 0 END),0) AS november,
        IFNULL(SUM(CASE WHEN month = 12 THEN target_amt ELSE 0 END),0) AS december,
        IFNULL(SUM(CASE WHEN month = 1  THEN target_amt ELSE 0 END),0) AS january,
        IFNULL(SUM(CASE WHEN month = 2  THEN target_amt ELSE 0 END),0) AS february,
        IFNULL(SUM(CASE WHEN month = 3  THEN target_amt ELSE 0 END),0) AS march
        FROM emp_target
        WHERE emp_id = '".$user_sno."'
        AND (
            (year = '$currentYears' AND month >= 4)
            OR
            (year = '$nextYears' AND month <= 3)
        )
        ";

        $rowTarget = incentiveReportReadRow($conn, $getTargetQuery);


        // TICKETS
        $getTicketsQuery = "SELECT tkt_id, sub_ticket
FROM support_tktdetails
WHERE add_by = '$user_sno'
AND company_id = '".$_SESSION['company_id']."'
AND DATE(date) >= '$dateOfJoining'";

        $rsTickets = incentiveReportReadRows($conn, $getTicketsQuery);


        foreach ($rsTickets as $rowTicket){

            // ticket id logic
            if ($rowTicket['sub_ticket']) {

                if ($rowTicket['sub_ticket'] == ' A') {

                    $ticketId = trim($rowTicket['tkt_id'].$rowTicket['sub_ticket']);

                } else {

                    $ticketId = trim($rowTicket['sub_ticket']);
                }

            } else {

                $ticketId = trim($rowTicket['tkt_id']);
            }


            // SALES PRE
            // $getSalesPreQuery = "
            // SELECT maxid, rate 
            // FROM sales_pre 
            // WHERE ticket_id = '$ticketId'
            // ";

		$getSalesPreQuery = "SELECT maxid, rate, milestone_stage
FROM sales_pre
WHERE ticket_id = '$ticketId'
AND milestone_stage IS NOT NULL
AND milestone_stage <> ''
AND milestone_stage NOT IN ('Legal Heir','Stamp Paper','Gazette','Sucession')";

            $rsSalesPre = incentiveReportReadRows($conn, $getSalesPreQuery);

            foreach ($rsSalesPre as $rowSalesPre){

                $maxId = $rowSalesPre['maxid'];
                $rateValue = $rowSalesPre['rate'];


                // SALES
                $getSalesQuery = "
                SELECT p_date 
                FROM sales 
                WHERE maxid = '$maxId' 
                AND p_date BETWEEN '$currentYears-04-01' AND '$nextYears-03-31'
                AND company = '".$_SESSION['company']."'
                AND EXISTS (
                    SELECT 1
                    FROM invoice inv
                    WHERE inv.invoice_no = sales.invoice
                    AND inv.order_by = '".$rowUser['userid']."'
                )
                ";

                $rsSales = incentiveReportReadRows($conn, $getSalesQuery);

                foreach ($rsSales as $rowSales){

                    $saleMonthKey = date('m', strtotime($rowSales['p_date']));

                    if(isset($monthsrep[$saleMonthKey])){

                        $monthsrep[$saleMonthKey] += $rateValue;
                    }
                }
            }
        }



        // EXPENSE QUERY
        // $qry_emp_exp_team = "

        // SELECT  

        // SUM(CASE WHEN MONTH(e.date)=4  THEN e.amt ELSE 0 END) AS april,
        // SUM(CASE WHEN MONTH(e.date)=5  THEN e.amt ELSE 0 END) AS may,
        // SUM(CASE WHEN MONTH(e.date)=6  THEN e.amt ELSE 0 END) AS june,
        // SUM(CASE WHEN MONTH(e.date)=7  THEN e.amt ELSE 0 END) AS july,
        // SUM(CASE WHEN MONTH(e.date)=8  THEN e.amt ELSE 0 END) AS august,
        // SUM(CASE WHEN MONTH(e.date)=9  THEN e.amt ELSE 0 END) AS september,
        // SUM(CASE WHEN MONTH(e.date)=10 THEN e.amt ELSE 0 END) AS october,
        // SUM(CASE WHEN MONTH(e.date)=11 THEN e.amt ELSE 0 END) AS november,
        // SUM(CASE WHEN MONTH(e.date)=12 THEN e.amt ELSE 0 END) AS december,
        // SUM(CASE WHEN MONTH(e.date)=1  THEN e.amt ELSE 0 END) AS january,
        // SUM(CASE WHEN MONTH(e.date)=2  THEN e.amt ELSE 0 END) AS february,
        // SUM(CASE WHEN MONTH(e.date)=3  THEN e.amt ELSE 0 END) AS march,
        // SUM(e.amt) AS total

        // FROM emp_expenses e

        // JOIN support_tktdetails s 
        // ON e.ticket_id = 
        // CASE 
            // WHEN s.sub_ticket = 'A' THEN CONCAT(s.tkt_id,'A')
            // WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
            // ELSE s.sub_ticket
        // END

        // WHERE s.add_by = '".$user_sno."'
        // AND date(s.date) >= '$dateOfJoining'
        // AND e.type = 'Commissions and fees'
        // AND e.date >= '$currentYears-04-01'
        // AND e.date <= '$nextYears-03-31'

        // ";
		
		$qry_emp_exp_team = "

SELECT

SUM(CASE WHEN MONTH(p.p_date)=4  THEN pp.amt ELSE 0 END) AS april,
SUM(CASE WHEN MONTH(p.p_date)=5  THEN pp.amt ELSE 0 END) AS may,
SUM(CASE WHEN MONTH(p.p_date)=6  THEN pp.amt ELSE 0 END) AS june,
SUM(CASE WHEN MONTH(p.p_date)=7  THEN pp.amt ELSE 0 END) AS july,
SUM(CASE WHEN MONTH(p.p_date)=8  THEN pp.amt ELSE 0 END) AS august,
SUM(CASE WHEN MONTH(p.p_date)=9  THEN pp.amt ELSE 0 END) AS september,
SUM(CASE WHEN MONTH(p.p_date)=10 THEN pp.amt ELSE 0 END) AS october,
SUM(CASE WHEN MONTH(p.p_date)=11 THEN pp.amt ELSE 0 END) AS november,
SUM(CASE WHEN MONTH(p.p_date)=12 THEN pp.amt ELSE 0 END) AS december,
SUM(CASE WHEN MONTH(p.p_date)=1  THEN pp.amt ELSE 0 END) AS january,
SUM(CASE WHEN MONTH(p.p_date)=2  THEN pp.amt ELSE 0 END) AS february,
SUM(CASE WHEN MONTH(p.p_date)=3  THEN pp.amt ELSE 0 END) AS march,
SUM(pp.amt) AS total

FROM purchase_pre pp

INNER JOIN purchase p
    ON pp.maxid = p.maxid

INNER JOIN support_tktdetails s
    ON pp.ticket_id = CASE
                        WHEN s.sub_ticket = ' A'
                            THEN CONCAT(s.tkt_id,'A')
                        WHEN s.sub_ticket IS NULL
                             OR s.sub_ticket = ''
                            THEN s.tkt_id
                        ELSE s.sub_ticket
                      END

WHERE s.add_by = '".$user_sno."'
AND DATE(s.date) >= '$dateOfJoining'
AND pp.acc_n = 'Commissions and fees'
AND p.p_date >= '$currentYears-04-01'
AND p.p_date <= '$nextYears-03-31'

";

        $row_emp_exp_team = incentiveReportReadRow($conn, $qry_emp_exp_team);



        // CURRENT MONTH ONLY
        $mKey = $monthKey;
		//echo $mKey;

        $mName = $monthMap[$mKey];


        $target = $rowTarget[$mName];

        $sales = $monthsrep[$mKey];

        $expense = $row_emp_exp_team[$mName];

        $netAchieved = $sales - $expense;

        $difference = $netAchieved - $target;


        // MONTH WISE TEAM AMOUNT
        $team_amt = ${$mName.'_team_amt'};
		
	//print_r($team_amt);


        // first employee
        if(!isset($teamMonthStatus[$mKey])){

            $teamMonthStatus[$mKey] = true;
        }


        // if employee failed
        if($difference < $team_amt){

            $teamMonthStatus[$mKey] = false;
        }

    }
}



// FINAL QUALIFIED MONTHS
$qualifiedMonths = array();

foreach($monthMap as $mKey => $mName){

    if(isset($teamMonthStatus[$mKey]) && $teamMonthStatus[$mKey] == true){

        $qualifiedMonths[] = $mKey;
    }
}


// echo "<pre>";
// print_r($qualifiedMonths);
// echo "</pre>";


// echo "April : ".$net_april."<br>";
// echo "May : ".$net_may."<br>";
// echo "June : ".$net_june."<br>";
// echo "July : ".$net_july."<br>";
// echo "August : ".$net_august."<br>";
// echo "September : ".$net_september."<br>";
// echo "October : ".$net_october."<br>";
// echo "November : ".$net_november."<br>";
// echo "December : ".$net_december."<br>";
// echo "January : ".$net_january."<br>";
// echo "February : ".$net_february."<br>";
// echo "March : ".$net_march."<br>";



	
$get_sno = "select display_username,userid from user where sno = '".$_GET['select_order_by']."'";
$row_sno = incentiveReportReadRow($conn, $get_sno);

$qry_employee = "select join_date from employee where company = '".$_SESSION['company']."' and eid = '".$row_sno['userid']."' ";
$result_employee = mysqli_query($conn,$qry_employee);
$row_employee = mysqli_fetch_assoc($result_employee);
 $date_of_joining = date('Y-m-d',strtotime($row_employee['join_date']));


 $qry_target = "

SELECT
IFNULL(SUM(CASE WHEN month = 4  THEN target_amt ELSE 0 END),0) AS april,
IFNULL(SUM(CASE WHEN month = 5  THEN target_amt ELSE 0 END),0) AS may,
IFNULL(SUM(CASE WHEN month = 6  THEN target_amt ELSE 0 END),0) AS june,
IFNULL(SUM(CASE WHEN month = 7  THEN target_amt ELSE 0 END),0) AS july,
IFNULL(SUM(CASE WHEN month = 8  THEN target_amt ELSE 0 END),0) AS august,
IFNULL(SUM(CASE WHEN month = 9  THEN target_amt ELSE 0 END),0) AS september,
IFNULL(SUM(CASE WHEN month = 10 THEN target_amt ELSE 0 END),0) AS october,
IFNULL(SUM(CASE WHEN month = 11 THEN target_amt ELSE 0 END),0) AS november,
IFNULL(SUM(CASE WHEN month = 12 THEN target_amt ELSE 0 END),0) AS december,
IFNULL(SUM(CASE WHEN month = 1  THEN target_amt ELSE 0 END),0) AS january,
IFNULL(SUM(CASE WHEN month = 2  THEN target_amt ELSE 0 END),0) AS february,
IFNULL(SUM(CASE WHEN month = 3  THEN target_amt ELSE 0 END),0) AS march
FROM emp_target
WHERE emp_id = '".$_GET['select_order_by']."'
AND (
      (year = '$currentYears' AND month >= 4)
      OR
      (year = '$nextYears' AND month <= 3)
)";
$row_target = incentiveReportReadRow($conn, $qry_target);

$total = $row_target['april'] +
$row_target['may'] +
$row_target['june'] +
$row_target['july'] +
$row_target['august'] +
$row_target['september'] +
$row_target['october'] +
$row_target['november'] +
$row_target['december'] +
$row_target['january'] +
$row_target['february'] +
$row_target['march'];



//fixed total 

 $qry_target_fixed = "

SELECT
IFNULL(SUM(CASE WHEN month = 4  THEN fixed_target_amt ELSE 0 END),0) AS april,
IFNULL(SUM(CASE WHEN month = 5  THEN fixed_target_amt ELSE 0 END),0) AS may,
IFNULL(SUM(CASE WHEN month = 6  THEN fixed_target_amt ELSE 0 END),0) AS june,
IFNULL(SUM(CASE WHEN month = 7  THEN fixed_target_amt ELSE 0 END),0) AS july,
IFNULL(SUM(CASE WHEN month = 8  THEN fixed_target_amt ELSE 0 END),0) AS august,
IFNULL(SUM(CASE WHEN month = 9  THEN fixed_target_amt ELSE 0 END),0) AS september,
IFNULL(SUM(CASE WHEN month = 10 THEN fixed_target_amt ELSE 0 END),0) AS october,
IFNULL(SUM(CASE WHEN month = 11 THEN fixed_target_amt ELSE 0 END),0) AS november,
IFNULL(SUM(CASE WHEN month = 12 THEN fixed_target_amt ELSE 0 END),0) AS december,
IFNULL(SUM(CASE WHEN month = 1  THEN fixed_target_amt ELSE 0 END),0) AS january,
IFNULL(SUM(CASE WHEN month = 2  THEN fixed_target_amt ELSE 0 END),0) AS february,
IFNULL(SUM(CASE WHEN month = 3  THEN fixed_target_amt ELSE 0 END),0) AS march
FROM emp_target
WHERE emp_id = '".$_GET['select_order_by']."'
AND (
      (year = '$currentYears' AND month >= 4)
      OR
      (year = '$nextYears' AND month <= 3)
)";
$row_target_fixed = incentiveReportReadRow($conn, $qry_target_fixed);

$total_fixed = $row_target_fixed['april'] +
$row_target_fixed['may'] +
$row_target_fixed['june'] +
$row_target_fixed['july'] +
$row_target_fixed['august'] +
$row_target_fixed['september'] +
$row_target_fixed['october'] +
$row_target_fixed['november'] +
$row_target_fixed['december'] +
$row_target_fixed['january'] +
$row_target_fixed['february'] +
$row_target_fixed['march'];

//variable 
 $qry_target_variable = "

SELECT
IFNULL(SUM(CASE WHEN month = 4  THEN variable_target_amt ELSE 0 END),0) AS april,
IFNULL(SUM(CASE WHEN month = 5  THEN variable_target_amt ELSE 0 END),0) AS may,
IFNULL(SUM(CASE WHEN month = 6  THEN variable_target_amt ELSE 0 END),0) AS june,
IFNULL(SUM(CASE WHEN month = 7  THEN variable_target_amt ELSE 0 END),0) AS july,
IFNULL(SUM(CASE WHEN month = 8  THEN variable_target_amt ELSE 0 END),0) AS august,
IFNULL(SUM(CASE WHEN month = 9  THEN variable_target_amt ELSE 0 END),0) AS september,
IFNULL(SUM(CASE WHEN month = 10 THEN variable_target_amt ELSE 0 END),0) AS october,
IFNULL(SUM(CASE WHEN month = 11 THEN variable_target_amt ELSE 0 END),0) AS november,
IFNULL(SUM(CASE WHEN month = 12 THEN variable_target_amt ELSE 0 END),0) AS december,
IFNULL(SUM(CASE WHEN month = 1  THEN variable_target_amt ELSE 0 END),0) AS january,
IFNULL(SUM(CASE WHEN month = 2  THEN variable_target_amt ELSE 0 END),0) AS february,
IFNULL(SUM(CASE WHEN month = 3  THEN variable_target_amt ELSE 0 END),0) AS march
FROM emp_target
WHERE emp_id = '".$_GET['select_order_by']."'
AND (
      (year = '$currentYears' AND month >= 4)
      OR
      (year = '$nextYears' AND month <= 3)
)";
$row_target_variable = incentiveReportReadRow($conn, $qry_target_variable);

$total_variable = $row_target_variable['april'] +
$row_target_variable['may'] +
$row_target_variable['june'] +
$row_target_variable['july'] +
$row_target_variable['august'] +
$row_target_variable['september'] +
$row_target_variable['october'] +
$row_target_variable['november'] +
$row_target_variable['december'] +
$row_target_variable['january'] +
$row_target_variable['february'] +
$row_target_variable['march'];




   // $qry_tickets = "SELECT * FROM support_tktdetails 
// WHERE  add_by = '".$_GET['select_order_by']."'
// AND company_id ='".$_SESSION['company_id']."' and date(date) >= '$date_of_joining'";

 $qry_check = "SELECT tkt_id
FROM support_tktdetails
WHERE add_by = '".$_GET['select_order_by']."'
AND DATE(date) >= '$date_of_joining'
AND company_id ='".$_SESSION['company_id']."'
LIMIT 1";

$order_by_condition = false;
if(php8_count(incentiveReportReadRows($conn, $qry_check)) > 0)
{
    $qry_tickets = "SELECT *
    FROM support_tktdetails
    WHERE add_by = '".$_GET['select_order_by']."'
    AND DATE(date) >= '$date_of_joining'
    AND company_id ='".$_SESSION['company_id']."'";
	$order_by_condition = true;
}
else
{
	
		$invoice_no = array();
	 $qry_ii = "select invoice_no from invoice where order_by = '".$row_sno['userid']."'";
	$rs_li = mysqli_query($conn,$qry_ii);
	while($row_ii = mysqli_fetch_assoc($rs_li)){
		$invoice_no[] = $row_ii['invoice_no'];
	}
	$invoice_no_str = "'" . implode("','", $invoice_no) . "'";
	
	
	
	$maxid = array();
	 $qry_sales_ass = "select maxid from sales where invoice IN ($invoice_no_str)";
	$rs_li_sales = mysqli_query($conn,$qry_sales_ass);
	while($row_sales = mysqli_fetch_assoc($rs_li_sales)){
		$maxid[] = $row_sales['maxid'];
	}
	$maxid_str = "'" . implode("','", $maxid) . "'";
	
	
	$ticket_id_array = array();
	$qry_sales_pre_tkt = "select ticket_id from sales_pre where maxid IN ($maxid_str)";
	$qry_sales_pre1 = mysqli_query($conn,$qry_sales_pre_tkt);
	while($row_sales_pre_1 = mysqli_fetch_assoc($qry_sales_pre1)){
		$ticket_id_array[] = $row_sales_pre_1['ticket_id'];
	}
	
	$final_tkt_ids = array();

foreach($ticket_id_array as $ticket)
{
    $ticket = trim($ticket);

    if(substr($ticket, -1) == 'A')
    {
        $parts = explode(' ', $ticket);
        $final_tkt_ids[] = $parts[0];
    }
    else
    {
        $qry_sub = "
        SELECT tkt_id
        FROM support_tktdetails
        WHERE sub_ticket = '".$ticket."'
        LIMIT 1
        ";

        $row_sub = incentiveReportReadRow($conn, $qry_sub);

        if (!empty($row_sub))
        {
            $final_tkt_ids[] = $row_sub['tkt_id'];
        }
    }
}

$final_tkt_ids = array_unique($final_tkt_ids);
$tkt_id_str = "'" . implode("','", $final_tkt_ids) . "'";
	
     // $qry_tickets = "SELECT *
    // FROM support_tktdetails
    // WHERE assign_to = '".$row_sno['userid']."'
    // AND DATE(date) >= '$date_of_joining' AND tkt_id IN ($tkt_id_str)
    // AND company_id ='".$_SESSION['company_id']."'";
	
	 $qry_tickets = "SELECT *
    FROM support_tktdetails
    WHERE assign_to = '".$row_sno['userid']."'
     AND tkt_id IN ($tkt_id_str)
    AND company_id ='".$_SESSION['company_id']."'";
}

$rs_tickets = mysqli_query($conn,$qry_tickets);

$credit_ids = [];
$milestone_months = []; 

while($row_tickets = mysqli_fetch_assoc($rs_tickets)){

   
    if ($row_tickets['sub_ticket']) {
        if ($row_tickets['sub_ticket'] == ' A') {
            $tkt_id = trim($row_tickets['tkt_id'].$row_tickets['sub_ticket']);
        } else {
            $tkt_id = trim($row_tickets['sub_ticket']);
        }
    } else {
        $tkt_id = trim($row_tickets['tkt_id']);
    }
	
	
	
	//get all creditnote id for aage jarurat padegi 
	
    $qry_cn_pre = "SELECT DISTINCT credit_not_id 
    FROM credit_not_pre1
    WHERE ticket_id = '$tkt_id'";
    $rs_cn_pre = incentiveReportReadRows($conn, $qry_cn_pre);
    foreach ($rs_cn_pre as $row_cn_pre){
        $credit_ids[] = $row_cn_pre['credit_not_id'];
    }
	
	





    $qry_sale_pre = "SELECT maxid, rate, milestone_stage
FROM sales_pre
WHERE ticket_id = '$tkt_id'
AND milestone_stage IS NOT NULL
AND milestone_stage <> ''
AND milestone_stage NOT IN ('Legal Heir','Stamp Paper','Gazette','Sucession')";

    $rs_sale_pre = incentiveReportReadRows($conn, $qry_sale_pre);

    foreach ($rs_sale_pre as $row_sale_pre){

        $maxid = $row_sale_pre['maxid'];
        $rate  = $row_sale_pre['rate'];
		 $stageName = trim($rowMilestone['milestone_stage']);

    
        
		if($order_by_condition){
		 $qry_sales = "SELECT p_date FROM sales
WHERE maxid = '$maxid'
AND p_date BETWEEN '$currentYears-04-01' AND '$nextYears-03-31'
AND company = '".$_SESSION['company']."'
AND EXISTS (
    SELECT 1
    FROM invoice inv
    WHERE inv.invoice_no = sales.invoice
)";
		}else{
			$qry_sales = "SELECT p_date FROM sales
WHERE maxid = '$maxid'
AND p_date BETWEEN '$currentYears-04-01' AND '$nextYears-03-31'
AND company = '".$_SESSION['company']."'
AND EXISTS (
    SELECT 1
    FROM invoice inv
    WHERE inv.invoice_no = sales.invoice
    AND inv.order_by = '".$row_sno['userid']."'
)";
		}

        $rs_sales = incentiveReportReadRows($conn, $qry_sales);

        foreach ($rs_sales as $row_sales){

            $month = date('m', strtotime($row_sales['p_date']));


            if(isset($months[$month])){
                $months[$month] += $rate;
            }
        }
	}
		
		
	$qry_cn_pre = "
    SELECT 
        cnp.amt,
        c.p_date AS credit_note_date,
        s.p_date AS sale_date
    FROM credit_not_pre1 cnp
    INNER JOIN credit_not c
        ON c.sno = cnp.credit_not_id
    INNER JOIN sales s
        ON s.invoice = c.invoice
    INNER JOIN invoice inv
        ON inv.invoice_no = s.invoice
    WHERE cnp.ticket_id = '$tkt_id'
    AND c.company = '".$_SESSION['company']."'
    AND s.company = '".$_SESSION['company']."'
    AND inv.order_by = '".$row_sno['userid']."'
    AND c.p_date BETWEEN '$currentYears-04-01' AND '$nextYears-03-31'
    ";

    $rs_cn_pre = incentiveReportReadRows($conn, $qry_cn_pre);
	foreach ($rs_cn_pre as $row_cn_pre){

        $amount = $row_cn_pre['amt'];
        $sale_date = $row_cn_pre['sale_date'];
        $credit_note_date = $row_cn_pre['credit_note_date'];

        $august_credit_note_start_date = $currentYears . '-08-01';
        $august_credit_note_end_date = $currentYears . '-10-31';

        if(
            $credit_note_date >= $august_credit_note_start_date
            &&
            $credit_note_date <= $august_credit_note_end_date
        )
        {
            if(isset($credit_months['08'])){
                $credit_months['08'] += $amount;
            }
        }
        else
        {
            $credit_note_month = date('m', strtotime($credit_note_date));

            if(isset($credit_months[$credit_note_month])){
                $credit_months[$credit_note_month] += $amount;
            }
        }
    }
	
	

// $qry_sale_milestone = "SELECT maxid, rate, milestone_stage 
// FROM sales_pre 
// WHERE ticket_id = '$tkt_id'";

$qry_sale_milestone = "SELECT maxid, rate, milestone_stage
FROM sales_pre
WHERE ticket_id = '$tkt_id'
AND milestone_stage IS NOT NULL
AND milestone_stage <> ''
AND milestone_stage NOT IN ('Legal Heir','Stamp Paper','Gazette','Sucession')";

$rs_sale_pre_milestone = incentiveReportReadRows($conn, $qry_sale_milestone);
foreach ($rs_sale_pre_milestone as $row_sale_pre_milestone){

    $maxid = $row_sale_pre_milestone['maxid'];
    $rate  = $row_sale_pre_milestone['rate'];
    $stage = trim($row_sale_pre_milestone['milestone_stage']);
    if($stage == '' || is_null($stage)){
        $stage = 'NO MILESTONE';
    }

    if(!isset($milestone_months[$stage])){
        $milestone_months[$stage] = [
            '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
            '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
        ];
    }
	
	if($order_by_condition){
		$qry_sales_milestone = "SELECT p_date FROM sales
WHERE maxid = '$maxid'
AND p_date BETWEEN '$currentYears-04-01' AND '$nextYears-03-31'
AND company = '".$_SESSION['company']."'
AND EXISTS (
    SELECT 1
    FROM invoice inv
    WHERE inv.invoice_no = sales.invoice
)";
	}else{
		$qry_sales_milestone = "SELECT p_date FROM sales
WHERE maxid = '$maxid'
AND p_date BETWEEN '$currentYears-04-01' AND '$nextYears-03-31'
AND company = '".$_SESSION['company']."'
AND EXISTS (
    SELECT 1
    FROM invoice inv
    WHERE inv.invoice_no = sales.invoice
    AND inv.order_by = '".$row_sno['userid']."'
)";
	}
    

    $rs_sales_milestone = incentiveReportReadRows($conn, $qry_sales_milestone);

    foreach ($rs_sales_milestone as $row_sales){

        $month = date('m', strtotime($row_sales['p_date']));

        if(isset($milestone_months[$stage][$month])){
            $milestone_months[$stage][$month] += $rate;
        }
    }
}


}

?>
<tr>
<td colspan='14'><?= $row_sno['display_username']?>(<?= $row_sno['userid']?>)</td>
</tr>




<tr style="background:#fd7e14;color:#fff;">
<td>Fixed Target Amt.</td>
<td><?php echo number_format($row_target_fixed['april'],2); ?></td>
<td><?php echo number_format($row_target_fixed['may'],2); ?></td>
<td><?php echo number_format($row_target_fixed['june'],2); ?></td>
<td><?php echo number_format($row_target_fixed['july'],2); ?></td>
<td><?php echo number_format($row_target_fixed['august'],2); ?></td>
<td><?php echo number_format($row_target_fixed['september'],2); ?></td>
<td><?php echo number_format($row_target_fixed['october'],2); ?></td>
<td><?php echo number_format($row_target_fixed['november'],2); ?></td>
<td><?php echo number_format($row_target_fixed['december'],2); ?></td>
<td><?php echo number_format($row_target_fixed['january'],2); ?></td>
<td><?php echo number_format($row_target_fixed['february'],2); ?></td>
<td><?php echo number_format($row_target_fixed['march'],2); ?></td>
<td><?php echo number_format($total_fixed,2); ?></td>
</tr>


<tr style="background:#20c997;color:#fff;">
<td>Variable Target Amt.</td>
<td><?php echo number_format($row_target_variable['april'],2); ?></td>
<td><?php echo number_format($row_target_variable['may'],2); ?></td>
<td><?php echo number_format($row_target_variable['june'],2); ?></td>
<td><?php echo number_format($row_target_variable['july'],2); ?></td>
<td><?php echo number_format($row_target_variable['august'],2); ?></td>
<td><?php echo number_format($row_target_variable['september'],2); ?></td>
<td><?php echo number_format($row_target_variable['october'],2); ?></td>
<td><?php echo number_format($row_target_variable['november'],2); ?></td>
<td><?php echo number_format($row_target_variable['december'],2); ?></td>
<td><?php echo number_format($row_target_variable['january'],2); ?></td>
<td><?php echo number_format($row_target_variable['february'],2); ?></td>
<td><?php echo number_format($row_target_variable['march'],2); ?></td>
<td><?php echo number_format($total_variable,2); ?></td>
</tr>


<tr style="background:#0d6efd;color:#fff;font-weight:bold;">
<td>Total Target Amount</td>
<td><?php echo number_format($row_target['april'],2); ?></td>
<td><?php echo number_format($row_target['may'],2); ?></td>
<td><?php echo number_format($row_target['june'],2); ?></td>
<td><?php echo number_format($row_target['july'],2); ?></td>
<td><?php echo number_format($row_target['august'],2); ?></td>
<td><?php echo number_format($row_target['september'],2); ?></td>
<td><?php echo number_format($row_target['october'],2); ?></td>
<td><?php echo number_format($row_target['november'],2); ?></td>
<td><?php echo number_format($row_target['december'],2); ?></td>
<td><?php echo number_format($row_target['january'],2); ?></td>
<td><?php echo number_format($row_target['february'],2); ?></td>
<td><?php echo number_format($row_target['march'],2); ?></td>
<td><b><?php echo number_format($total,2); ?></b></td>
</tr>


<?php 
$final_payment_per_month = [];
?>
<?php foreach($milestone_months as $stage => $data){ ?>

<tr>
    <td><?= $stage ?></td>

 <?php foreach($data as $month => $val){?>
        <td><?= number_format($val,2) ?></td>
		<?php
		 // Store Final Payment in separate variable
        if ($stage === 'Final Payment') {
            $final_payment_per_month[$month] = $val;
        }
    } ?>
 

    <td><?= array_sum($data) ?></td>
</tr>

<?php } ?>



<tr>
    <td>Sales Amount</td>

    <td><?= $months['04'] - $final_payment_per_month['04']; ?></td>
    <td><?= $months['05'] - $final_payment_per_month['05'];?></td>
    <td><?= $months['06'] - $final_payment_per_month['06']; ?></td>
    <td><?= $months['07'] - $final_payment_per_month['07'];?></td>
    <td><?= $months['08'] - $final_payment_per_month['08'];?></td>
    <td><?= $months['09'] - $final_payment_per_month['09'];?></td>
    <td><?= $months['10'] - $final_payment_per_month['10'];?></td>
    <td><?= $months['11'] - $final_payment_per_month['11'];?></td>
    <td><?= $months['12'] - $final_payment_per_month['12'];?></td>
    <td><?= $months['01'] - $final_payment_per_month['01'];?></td>
    <td><?= $months['02'] - $final_payment_per_month['02'];?></td>
    <td><?= $months['03'] - $final_payment_per_month['03'];?></td>

    <td><?= array_sum($months) - array_sum($final_payment_per_month) ?></td>
</tr>

<?php 

$tot_month_sale = array_sum($months) - array_sum($final_payment_per_month);

 // $qry_emp_exp = "

// SELECT  

// SUM(CASE WHEN MONTH(e.date)=4  THEN e.amt ELSE 0 END) AS april,
// SUM(CASE WHEN MONTH(e.date)=5  THEN e.amt ELSE 0 END) AS may,
// SUM(CASE WHEN MONTH(e.date)=6  THEN e.amt ELSE 0 END) AS june,
// SUM(CASE WHEN MONTH(e.date)=7  THEN e.amt ELSE 0 END) AS july,
// SUM(CASE WHEN MONTH(e.date)=8  THEN e.amt ELSE 0 END) AS august,
// SUM(CASE WHEN MONTH(e.date)=9  THEN e.amt ELSE 0 END) AS september,
// SUM(CASE WHEN MONTH(e.date)=10 THEN e.amt ELSE 0 END) AS october,
// SUM(CASE WHEN MONTH(e.date)=11 THEN e.amt ELSE 0 END) AS november,
// SUM(CASE WHEN MONTH(e.date)=12 THEN e.amt ELSE 0 END) AS december,
// SUM(CASE WHEN MONTH(e.date)=1  THEN e.amt ELSE 0 END) AS january,
// SUM(CASE WHEN MONTH(e.date)=2  THEN e.amt ELSE 0 END) AS february,
// SUM(CASE WHEN MONTH(e.date)=3  THEN e.amt ELSE 0 END) AS march,
// SUM(e.amt) AS total

// FROM emp_expenses e

// JOIN support_tktdetails s 
// ON e.ticket_id = 
// CASE 
    // WHEN s.sub_ticket = 'A' THEN CONCAT(s.tkt_id,'A')
    // WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
    // ELSE s.sub_ticket
// END

// WHERE s.add_by = '".$_GET['select_order_by']."' and date(s.date) >= '$date_of_joining'
// AND e.type = 'Commissions and fees'
// AND e.date >= '$currentYears-04-01'
// AND e.date <= '$nextYears-03-31'

// ";


$qry_check = "
SELECT 1
FROM support_tktdetails
WHERE add_by = '".$_GET['select_order_by']."'
AND DATE(date) >= '$date_of_joining'
AND company_id ='".$_SESSION['company_id']."'
LIMIT 1
";

$rs_check = mysqli_query($conn,$qry_check);

if(mysqli_num_rows($rs_check) > 0)
{
    $condition = "s.add_by = '".$_GET['select_order_by']."'";
}
else
{
    $condition = "s.assign_to = '".$row_sno['userid']."' AND tkt_id IN ($tkt_id_str)";
}


  $qry_emp_exp = "

SELECT

SUM(CASE WHEN MONTH(p.p_date)=4  THEN pp.amt ELSE 0 END) AS april,
SUM(CASE WHEN MONTH(p.p_date)=5  THEN pp.amt ELSE 0 END) AS may,
SUM(CASE WHEN MONTH(p.p_date)=6  THEN pp.amt ELSE 0 END) AS june,
SUM(CASE WHEN MONTH(p.p_date)=7  THEN pp.amt ELSE 0 END) AS july,
SUM(CASE WHEN MONTH(p.p_date)=8  THEN pp.amt ELSE 0 END) AS august,
SUM(CASE WHEN MONTH(p.p_date)=9  THEN pp.amt ELSE 0 END) AS september,
SUM(CASE WHEN MONTH(p.p_date)=10 THEN pp.amt ELSE 0 END) AS october,
SUM(CASE WHEN MONTH(p.p_date)=11 THEN pp.amt ELSE 0 END) AS november,
SUM(CASE WHEN MONTH(p.p_date)=12 THEN pp.amt ELSE 0 END) AS december,
SUM(CASE WHEN MONTH(p.p_date)=1  THEN pp.amt ELSE 0 END) AS january,
SUM(CASE WHEN MONTH(p.p_date)=2  THEN pp.amt ELSE 0 END) AS february,
SUM(CASE WHEN MONTH(p.p_date)=3  THEN pp.amt ELSE 0 END) AS march,
SUM(pp.amt) AS total

FROM purchase_pre pp

INNER JOIN purchase p
    ON pp.maxid = p.maxid

INNER JOIN support_tktdetails s
    ON pp.ticket_id = CASE
                        WHEN s.sub_ticket = ' A'
                            THEN CONCAT(s.tkt_id,'A')
                        WHEN s.sub_ticket IS NULL
                             OR s.sub_ticket = ''
                            THEN s.tkt_id
                        ELSE s.sub_ticket
                      END

WHERE $condition
AND DATE(s.date) >= '$date_of_joining'
AND pp.acc_n = 'Commissions and fees'
AND p.p_date >= '$currentYears-04-01'
AND p.p_date <= '$nextYears-03-31'

";


$result_emp_exp = mysqli_query($conn,$qry_emp_exp) or die(mysqli_error($conn));
$row_emp_exp = mysqli_fetch_assoc($result_emp_exp);

?>
<tr>
<td>Associate Payments (Broker)</td>
<td><?php echo number_format($row_emp_exp['april'],2); ?></td>
<td><?php echo number_format($row_emp_exp['may'],2); ?></td>
<td><?php echo number_format($row_emp_exp['june'],2); ?></td>
<td><?php echo number_format($row_emp_exp['july'],2); ?></td>
<td><?php echo number_format($row_emp_exp['august'],2); ?></td>
<td><?php echo number_format($row_emp_exp['september'],2); ?></td>
<td><?php echo number_format($row_emp_exp['october'],2); ?></td>
<td><?php echo number_format($row_emp_exp['november'],2); ?></td>
<td><?php echo number_format($row_emp_exp['december'],2); ?></td>
<td><?php echo number_format($row_emp_exp['january'],2); ?></td>
<td><?php echo number_format($row_emp_exp['february'],2); ?></td>
<td><?php echo number_format($row_emp_exp['march'],2); ?></td>
<td><b><?php echo number_format($row_emp_exp['total'],2); ?></b></td>
</tr>

<tr style="background:green;color:white;">
<td>Net Sale</td>
<?php 
$net_sale_april = ($months['04'] - $final_payment_per_month['04'] - $row_emp_exp['april']);

$net_sale_may = $months['05'] - $final_payment_per_month['05'] - $row_emp_exp['may'];
$net_sale_june = $months['06'] - $final_payment_per_month['06'] - $row_emp_exp['june'];
$net_sale_july = $months['07'] - $final_payment_per_month['07'] - $row_emp_exp['july'];
$net_sale_august = $months['08'] - $final_payment_per_month['08'] - $row_emp_exp['august'];
$net_sale_september = $months['09'] - $final_payment_per_month['09'] - $row_emp_exp['september'];
$net_sale_october = $months['10'] - $final_payment_per_month['10'] - $row_emp_exp['october'];
$net_sale_november = $months['11'] - $final_payment_per_month['11'] - $row_emp_exp['november'];
$net_sale_december = $months['12'] - $final_payment_per_month['12'] - $row_emp_exp['december'];
$net_sale_january = $months['01'] - $final_payment_per_month['01'] - $row_emp_exp['january'];
$net_sale_february = $months['02'] - $final_payment_per_month['02'] - $row_emp_exp['february'];
$net_sale_march = $months['03'] - $final_payment_per_month['03'] - $row_emp_exp['march'];
?>
<td><?php echo number_format($months['04'] - $final_payment_per_month['04'] - $row_emp_exp['april'],2); ?></td>
<td><?php echo number_format($months['05'] - $final_payment_per_month['05'] - $row_emp_exp['may'],2); ?></td>
<td><?php echo number_format($months['06'] - $final_payment_per_month['06'] - $row_emp_exp['june'],2); ?></td>
<td><?php echo number_format($months['07'] - $final_payment_per_month['07'] - $row_emp_exp['july'],2); ?></td>
<td><?php echo number_format($months['08'] - $final_payment_per_month['08'] - $row_emp_exp['august'],2); ?></td>
<td><?php echo number_format($months['09'] - $final_payment_per_month['09'] - $row_emp_exp['september'],2); ?></td>
<td><?php echo number_format($months['10'] - $final_payment_per_month['10'] - $row_emp_exp['october'],2); ?></td>
<td><?php echo number_format($months['11'] - $final_payment_per_month['11'] - $row_emp_exp['november'],2); ?></td>
<td><?php echo number_format($months['12'] - $final_payment_per_month['12'] - $row_emp_exp['december'],2); ?></td>
<td><?php echo number_format($months['01'] - $final_payment_per_month['01'] - $row_emp_exp['january'],2); ?></td>
<td><?php echo number_format($months['02'] - $final_payment_per_month['02'] - $row_emp_exp['february'],2); ?></td>
<td><?php echo number_format($months['03'] - $final_payment_per_month['03'] - $row_emp_exp['march'],2); ?></td>
<td><b><?php echo number_format(array_sum($months) - array_sum($final_payment_per_month) - $row_emp_exp['total'],2); ?></b></td>
</tr>

<?php 
$qry_ticket_created = "
SELECT
IFNULL(COUNT(DISTINCT CASE WHEN MONTH(date)=4  THEN CONCAT(cust_id,'-',SUBSTRING_INDEX(sub_ticket,' ',1)) END),0) AS april,
IFNULL(COUNT(DISTINCT CASE WHEN MONTH(date)=5  THEN CONCAT(cust_id,'-',SUBSTRING_INDEX(sub_ticket,' ',1)) END),0) AS may,
IFNULL(COUNT(DISTINCT CASE WHEN MONTH(date)=6  THEN CONCAT(cust_id,'-',SUBSTRING_INDEX(sub_ticket,' ',1)) END),0) AS june,
IFNULL(COUNT(DISTINCT CASE WHEN MONTH(date)=7  THEN CONCAT(cust_id,'-',SUBSTRING_INDEX(sub_ticket,' ',1)) END),0) AS july,
IFNULL(COUNT(DISTINCT CASE WHEN MONTH(date)=8  THEN CONCAT(cust_id,'-',SUBSTRING_INDEX(sub_ticket,' ',1)) END),0) AS august,
IFNULL(COUNT(DISTINCT CASE WHEN MONTH(date)=9  THEN CONCAT(cust_id,'-',SUBSTRING_INDEX(sub_ticket,' ',1)) END),0) AS september,
IFNULL(COUNT(DISTINCT CASE WHEN MONTH(date)=10 THEN CONCAT(cust_id,'-',SUBSTRING_INDEX(sub_ticket,' ',1)) END),0) AS october,
IFNULL(COUNT(DISTINCT CASE WHEN MONTH(date)=11 THEN CONCAT(cust_id,'-',SUBSTRING_INDEX(sub_ticket,' ',1)) END),0) AS november,
IFNULL(COUNT(DISTINCT CASE WHEN MONTH(date)=12 THEN CONCAT(cust_id,'-',SUBSTRING_INDEX(sub_ticket,' ',1)) END),0) AS december,
IFNULL(COUNT(DISTINCT CASE WHEN MONTH(date)=1  THEN CONCAT(cust_id,'-',SUBSTRING_INDEX(sub_ticket,' ',1)) END),0) AS january,
IFNULL(COUNT(DISTINCT CASE WHEN MONTH(date)=2  THEN CONCAT(cust_id,'-',SUBSTRING_INDEX(sub_ticket,' ',1)) END),0) AS february,
IFNULL(COUNT(DISTINCT CASE WHEN MONTH(date)=3  THEN CONCAT(cust_id,'-',SUBSTRING_INDEX(sub_ticket,' ',1)) END),0) AS march
FROM support_tktdetails
WHERE add_by = '".$_GET['select_order_by']."' and date(date) >= '$date_of_joining'
AND date >= '$currentYears-04-01'
AND date <= '$nextYears-03-31'
";
$row_ticket_created = incentiveReportReadRow($conn, $qry_ticket_created);
?>
<tr>
<td>Ticket Created Count</td>
<td><?php echo $row_ticket_created['april']; ?></td>
<td><?php echo $row_ticket_created['may']; ?></td>
<td><?php echo $row_ticket_created['june']; ?></td>
<td><?php echo $row_ticket_created['july']; ?></td>
<td><?php echo $row_ticket_created['august']; ?></td>
<td><?php echo $row_ticket_created['september']; ?></td>
<td><?php echo $row_ticket_created['october']; ?></td>
<td><?php echo $row_ticket_created['november']; ?></td>
<td><?php echo $row_ticket_created['december']; ?></td>
<td><?php echo $row_ticket_created['january']; ?></td>
<td><?php echo $row_ticket_created['february']; ?></td>
<td><?php echo $row_ticket_created['march']; ?></td>

<td><b><?php echo $row_ticket_created['april']+$row_ticket_created['may']+$row_ticket_created['june']+$row_ticket_created['july']+$row_ticket_created['august']
+$row_ticket_created['september']+$row_ticket_created['october']+$row_ticket_created['november']+$row_ticket_created['december']+$row_ticket_created['january']+$row_ticket_created['february']+$row_ticket_created['march']?></b></td>
</tr>



<?php 

$april_target = ($net_sale_april >= $row_target['april']) 
    ? $row_target['april'] 
    : $row_target_fixed['april'];

$may_target = ($net_sale_may >= $row_target['may']) 
    ? $row_target['may'] 
    : $row_target_fixed['may'];

$june_target = ($net_sale_june >= $row_target['june']) 
    ? $row_target['june'] 
    : $row_target_fixed['june'];

$july_target = ($net_sale_july >= $row_target['july']) 
    ? $row_target['july'] 
    : $row_target_fixed['july'];

$august_target = ($net_sale_august >= $row_target['august']) 
    ? $row_target['august'] 
    : $row_target_fixed['august'];

$september_target = ($net_sale_september >= $row_target['september']) 
    ? $row_target['september'] 
    : $row_target_fixed['september'];

$october_target = ($net_sale_october >= $row_target['october']) 
    ? $row_target['october'] 
    : $row_target_fixed['october'];

$november_target = ($net_sale_november >= $row_target['november']) 
    ? $row_target['november'] 
    : $row_target_fixed['november'];

$december_target = ($net_sale_december >= $row_target['december']) 
    ? $row_target['december'] 
    : $row_target_fixed['december'];

$january_target = ($net_sale_january >= $row_target['january']) 
    ? $row_target['january'] 
    : $row_target_fixed['january'];

$february_target = ($net_sale_february >= $row_target['february']) 
    ? $row_target['february'] 
    : $row_target_fixed['february'];

$march_target = ($net_sale_march >= $row_target['march']) 
    ? $row_target['march'] 
    : $row_target_fixed['march'];
	
// echo 'Target of March is ' . $row_target_fixed['fixed_february'];
// die;
	
	
	
// $per_april = ($row_target['april'] > 0) ? ($net_sale_april/$row_target['april'])*100 : 0;
// $per_may = ($row_target['may'] > 0) ? ($net_sale_may/$row_target['may'])*100 : 0;
// $per_june = ($row_target['june'] > 0) ? ($net_sale_june/$row_target['june'])*100 : 0;
// $per_july = ($row_target['july'] > 0) ? ($net_sale_july/$row_target['july'])*100 : 0;
// $per_august = ($row_target['august'] > 0) ? ($net_sale_august/$row_target['august'])*100 : 0;
// $per_september = ($row_target['september'] > 0) ? ($net_sale_september/$row_target['september'])*100 : 0;
// $per_october = ($row_target['october'] > 0) ? ($net_sale_october/$row_target['october'])*100 : 0;
// $per_november = ($row_target['november'] > 0) ? ($net_sale_november/$row_target['november'])*100 : 0;
// $per_december = ($row_target['december'] > 0) ? ($net_sale_december/$row_target['december'])*100 : 0;
// $per_january = ($row_target['january'] > 0) ? ($net_sale_january/$row_target['january'])*100 : 0;
// $per_february = ($row_target['february'] > 0) ? ($net_sale_february/$row_target['february'])*100 : 0;
// $per_march = ($row_target['march'] > 0) ? ($net_sale_march/$row_target['march'])*100 : 0;


$per_april = ($april_target > 0) ? ($net_sale_april/$april_target)*100 : 0;

//echo $net_sale_april;
$per_may = ($may_target > 0) ? ($net_sale_may/$may_target)*100 : 0;
$per_june = ($june_target > 0) ? ($net_sale_june/$june_target)*100 : 0;
$per_july = ($july_target > 0) ? ($net_sale_july/$july_target)*100 : 0;
$per_august = ($august_target > 0) ? ($net_sale_august/$august_target)*100 : 0;
$per_september = ($september_target > 0) ? ($net_sale_september/$september_target)*100 : 0;
$per_october = ($october_target > 0) ? ($net_sale_october/$october_target)*100 : 0;
$per_november = ($november_target > 0) ? ($net_sale_november/$november_target)*100 : 0;
$per_december = ($december_target > 0) ? ($net_sale_december/$december_target)*100 : 0;
$per_january = ($january_target > 0) ? ($net_sale_january/$january_target)*100 : 0;
$per_february = ($february_target > 0) ? ($net_sale_february/$february_target)*100 : 0;
$per_march = ($march_target > 0) ? ($net_sale_march/$march_target)*100 : 0;


//for just showing only achieve target percentage 

$per_april_final_Target = ($april_target > 0) ? (($net_sale_april) / $april_target) * 100 : 0;
$per_may_final_Target = ($may_target > 0) ? (($net_sale_may) / $may_target) * 100 : 0;
$per_june_final_Target = ($june_target > 0) ? (($net_sale_june) / $june_target) * 100 : 0;
$per_july_final_Target = ($july_target > 0) ? (($net_sale_july) / $july_target) * 100 : 0;
$per_august_final_Target = ($august_target > 0) ? (($net_sale_august) / $august_target) * 100 : 0;
$per_september_final_Target = ($september_target > 0) ? (($net_sale_september) / $september_target) * 100 : 0;
$per_october_final_Target = ($october_target > 0) ? (($net_sale_october) / $october_target) * 100 : 0;
$per_november_final_Target = ($november_target > 0) ? (($net_sale_november) / $november_target) * 100 : 0;
$per_december_final_Target = ($december_target > 0) ? (($net_sale_december) / $december_target) * 100 : 0;
$per_january_final_Target = ($january_target > 0) ? (($net_sale_january) / $january_target) * 100 : 0;
$per_february_final_Target = ($february_target > 0) ? (($net_sale_february) / $february_target) * 100 : 0;
$per_march_final_Target = ($march_target > 0) ? (($net_sale_march) / $march_target) * 100 : 0;

//end


// $extra_april = $net_sale_april - $row_target['april'];
// $extra_may = $net_sale_may - $row_target['may'];
// $extra_june = $net_sale_june - $row_target['june'];
// $extra_july = $net_sale_july - $row_target['july'];
// $extra_august = $net_sale_august - $row_target['august'];
// $extra_september = $net_sale_september - $row_target['september'];
// $extra_october = $net_sale_october - $row_target['october'];
// $extra_november = $net_sale_november - $row_target['november'];
// $extra_december = $net_sale_december - $row_target['december'];
// $extra_january = $net_sale_january - $row_target['january'];
// $extra_february = $net_sale_february - $row_target['february'];
// $extra_march = $net_sale_march - $row_target['march'];


$extra_april = $net_sale_april - $april_target;
$extra_may = $net_sale_may - $may_target;
$extra_june = $net_sale_june - $june_target;
$extra_july = $net_sale_july - $july_target;
$extra_august = $net_sale_august - $august_target;
$extra_september = $net_sale_september - $september_target;
$extra_october = $net_sale_october - $october_target;
$extra_november = $net_sale_november - $november_target;
$extra_december = $net_sale_december - $december_target;
$extra_january = $net_sale_january - $january_target;
$extra_february = $net_sale_february - $february_target;
$extra_march = $net_sale_march - $march_target;

// Agar target se kam sale hui ho to 0 dikhao
$extra_april = ($extra_april > 0) ? $extra_april : 0;
$extra_may = ($extra_may > 0) ? $extra_may : 0;
$extra_june = ($extra_june > 0) ? $extra_june : 0;
$extra_july = ($extra_july > 0) ? $extra_july : 0;
$extra_august = ($extra_august > 0) ? $extra_august : 0;
$extra_september = ($extra_september > 0) ? $extra_september : 0;
$extra_october = ($extra_october > 0) ? $extra_october : 0;
$extra_november = ($extra_november > 0) ? $extra_november : 0;
$extra_december = ($extra_december > 0) ? $extra_december : 0;
$extra_january = ($extra_january > 0) ? $extra_january : 0;
$extra_february = ($extra_february > 0) ? $extra_february : 0;
$extra_march = ($extra_march > 0) ? $extra_march : 0;


// 10 Lakh se upar extra achievement wale months
$months_10_lakh_plus = array();

if($extra_april >= $april_ind_amt){
    $months_10_lakh_plus[] = "April";
}

if($extra_may >= $may_ind_amt){
    $months_10_lakh_plus[] = "May";
}

if($extra_june >= $june_ind_amt){
    $months_10_lakh_plus[] = "June";
}

if($extra_july >= $july_ind_amt){
    $months_10_lakh_plus[] = "July";
}

if($extra_august >= $august_ind_amt){
    $months_10_lakh_plus[] = "August";
}

if($extra_september >= $september_ind_amt){
    $months_10_lakh_plus[] = "September";
}

if($extra_october >= $october_ind_amt){
    $months_10_lakh_plus[] = "October";
}

if($extra_november >= $november_ind_amt){
    $months_10_lakh_plus[] = "November";
}

if($extra_december >= $december_ind_amt){
    $months_10_lakh_plus[] = "December";
}

if($extra_january >= $january_ind_amt){
    $months_10_lakh_plus[] = "January";
}

if($extra_february >= $february_ind_amt){
    $months_10_lakh_plus[] = "February";
}

if($extra_march >= $march_ind_amt){
    $months_10_lakh_plus[] = "March";
}
?>

<tr>
<td>Achieved Target(%)</td>

<td><?php echo number_format($per_april_final_Target,2); ?>%</td>
<td><?php echo number_format($per_may_final_Target,2); ?>%</td>
<td><?php echo number_format($per_june_final_Target,2); ?>%</td>
<td><?php echo number_format($per_july_final_Target,2); ?>%</td>
<td><?php echo number_format($per_august_final_Target,2); ?>%</td>
<td><?php echo number_format($per_september_final_Target,2); ?>%</td>
<td><?php echo number_format($per_october_final_Target,2); ?>%</td>
<td><?php echo number_format($per_november_final_Target,2); ?>%</td>
<td><?php echo number_format($per_december_final_Target,2); ?>%</td>
<td><?php echo number_format($per_january_final_Target,2); ?>%</td>
<td><?php echo number_format($per_february_final_Target,2); ?>%</td>
<td><?php echo number_format($per_march_final_Target,2); ?>%</td>
<td>--</td>
</tr>


<?php 
$inc_april = ($months['04'] - $row_emp_exp['april']);
$inc_may = $months['05'] - $row_emp_exp['may'];
$inc_june = $months['06'] - $row_emp_exp['june'];
$inc_july = $months['07'] - $row_emp_exp['july'];
$inc_august = $months['08'] - $row_emp_exp['august'];
$inc_september = $months['09'] - $row_emp_exp['september'];
$inc_october = $months['10'] - $row_emp_exp['october'];
$inc_november = $months['11'] - $row_emp_exp['november'];
$inc_december = $months['12'] - $row_emp_exp['december'];
$inc_january = $months['01'] - $row_emp_exp['january'];
$inc_february = $months['02'] - $row_emp_exp['february'];
$inc_march = $months['03'] - $row_emp_exp['march']; 
?>

<?php
$months = array(
4=>'april',5=>'may',6=>'june',7=>'july',8=>'august',9=>'september',
10=>'october',11=>'november',12=>'december',1=>'january',2=>'february',3=>'march'
);


$final_incentives = array();


foreach($months as $m=>$name){

    $achieved_conversion = $row_ticket_created[$name];

    $percentage = ${"per_".$name};

    $year_condition = ($m>=4) ? $currentYears : $nextYears;

    $extra_sale = ${"extra_".$name};
	$individual_amt = ${$name.'_ind_amt'};
	$team_amt = ${$name.'_team_amt'};
	//print_r($individual_amt);

    $qry_incentive = "
    SELECT *
    FROM tbl_incentive_master
    WHERE month='$m'
    AND year='$year_condition'
    AND $percentage >= from_percent
    ";

    /*
    STEP 1 → Individual check
    */

    $individualQualified = false;

   if($extra_sale >= $individual_amt){

        $individualQualified = true;
    }

    /*
    STEP 2 → Team month check
    */

    $teamQualified = false;

  if(
    in_array(sprintf("%02d",$m), $qualifiedMonths)
    &&
    ($extra_sale >= $team_amt)
){

    $teamQualified = true;
}
	
	/*
STEP 3 → Wave Off Check
*/

$waveOffQualified = false;

// month target
$currentTarget = ${"total_".$name};

// month net sale
$currentNetSale = ${"net_".$name};

// floor amount
$currentFloorAmount = ${$name."_floor_amt"};


// extra achieved amount
$extraAchievedSale = $currentNetSale - $currentTarget;


// condition
if(
    $currentTarget > 0
    &&
    $extraAchievedSale >= $currentFloorAmount
){
    $waveOffQualified = true;
}

    /*
    STEP 3
    Agar dono FALSE hain
    tabhi conversion condition lagegi
    */

if(
    !$individualQualified
    &&
    !$teamQualified
    &&
    !$waveOffQualified
){

    $qry_incentive .= "
    AND $achieved_conversion >= from_conversion_count
    ";
}

    $qry_incentive .= "
    ORDER BY from_percent DESC
    LIMIT 1
    ";


// $qry_incentive; 
	
    $row_incentive = incentiveReportReadRow($conn, $qry_incentive);
    $sale_amount = ${"inc_".$name};

    if(!empty($row_incentive['incentive_percent'])){
        $inc_amt = ($sale_amount * $row_incentive['incentive_percent'])/100;
		$per = $row_incentive['incentive_percent'];
	   $final_amt[$name] = $inc_amt;
    $final_per[$name] = $per;

    }else{
	  $final_amt[$name] = 0;
    $final_per[$name] = 0;
    }
}

?>

<tr>
<td>Incentive Details</td>
<?php
foreach($months as $m=>$name){
	?>
    <td><?php echo number_format($final_amt[$name],2)?> (<?php echo $final_per[$name].'%'?>)</td>
	<?php
}
?>
</tr>





<tr style="font-weight:bold; background:#fff2f2; color:#b30000;">
    <td>CREDIT NOTE</td>

    <td><?= $credit_months['04'] ?></td>
    <td><?= $credit_months['05'] ?></td>
    <td><?= $credit_months['06'] ?></td>
    <td><?= $credit_months['07'] ?></td>
    <td><?= $credit_months['08'] ?></td>
    <td><?= $credit_months['09'] ?></td>
    <td><?= $credit_months['10'] ?></td>
    <td><?= $credit_months['11'] ?></td>
    <td><?= $credit_months['12'] ?></td>
    <td><?= $credit_months['01'] ?></td>
    <td><?= $credit_months['02'] ?></td>
    <td><?= $credit_months['03'] ?></td>

    <td><?= array_sum($credit_months) ?></td>
</tr>


<?php 


$months_refund = [
    '04','05','06','07','08','09','10','11','12','01','02','03'
];

$monthly_refund = array();
foreach($months_refund as $m){
    $monthly_refund[$m] = 0;
}

// $qry_support_tktdetails = "
// SELECT * 
// FROM `support_tktdetails` 
// WHERE date(date) BETWEEN '$currentYears-04-01' AND '$nextYears-03-31' 
// AND add_by = '".$_GET['select_order_by']."' 
// AND sub_ticket IS NOT NULL 
// AND sub_ticket != '' 
// AND company_id = '".$_SESSION['company_id']."'
// ";

// $qry_support_tktdetails = "
// SELECT * 
// FROM `support_tktdetails` 
// WHERE  add_by = '".$_GET['select_order_by']."' 
// AND sub_ticket IS NOT NULL 
// AND sub_ticket != '' 
// AND company_id = '".$_SESSION['company_id']."'
// ";

// $rs_support_tktdetails = mysql_query($qry_support_tktdetails, $db) or die(mysql_error($db));

// while($row = mysql_fetch_assoc($rs_support_tktdetails)){


    // if ($row['sub_ticket']) {
        // if ($row['sub_ticket'] == ' A') {
            // $tct_id = $row['tkt_id'] . $row['sub_ticket'];
        // } else {
            // $tct_id = $row['sub_ticket'];
        // }
    // } else {
        // $tct_id = $row['tkt_id'];
    // }

  
     // $qry_refund = "
        // SELECT 
            // MONTH(date) as month,
            // SUM(debit) as refund 
        // FROM bank_trans_with_ticket 
        // WHERE acc_n = 'Refund' 
        // AND ticket_id = '$tct_id' 
        // AND date BETWEEN '$currentYears-04-01' AND '$nextYears-03-31'
        // GROUP BY MONTH(date)
    // ";

    // $rs_refund = mysql_query($qry_refund, $db);

    // while($row_refund = mysql_fetch_assoc($rs_refund)){
        // $m = str_pad($row_refund['month'], 2, '0', STR_PAD_LEFT);
        // $monthly_refund[$m] += $row_refund['refund'];
    // }
// }

// $refund_april    = $monthly_refund['04'];
// $refund_may      = $monthly_refund['05'];
// $refund_june     = $monthly_refund['06'];
// $refund_july     = $monthly_refund['07'];
// $refund_august   = $monthly_refund['08'];
// $refund_september= $monthly_refund['09'];
// $refund_october  = $monthly_refund['10'];
// $refund_november = $monthly_refund['11'];
// $refund_december = $monthly_refund['12'];
// $refund_january  = $monthly_refund['01'];
// $refund_february = $monthly_refund['02'];
// $refund_march    = $monthly_refund['03'];

// $total_refund = array_sum($monthly_refund);
?>

<!--<tr>
<td>Refund Amount</td>

<?php foreach($months_refund as $m){ ?>
    <td><?php echo $monthly_refund[$m]; ?></td>
<?php } ?>
<td><?php echo number_format($total_refund,2); ?></td>
</tr>-->


<tr style="background:green;color:white;">
<td>Net Sale of person</td>
<td><?php echo number_format($net_sale_april,2); ?></td>
<td><?php echo number_format($net_sale_may,2); ?></td>
<td><?php echo number_format($net_sale_june,2); ?></td>
<td><?php echo number_format($net_sale_july,2); ?></td>
<td><?php echo number_format($net_sale_august,2); ?></td>
<td><?php echo number_format($net_sale_september,2); ?></td>
<td><?php echo number_format($net_sale_october,2); ?></td>
<td><?php echo number_format($net_sale_november,2); ?></td>
<td><?php echo number_format($net_sale_december,2); ?></td>
<td><?php echo number_format($net_sale_january,2); ?></td>
<td><?php echo number_format($net_sale_february,2); ?></td>
<td><?php echo number_format($net_sale_march,2); ?></td>
<td><b><?php echo number_format($tot_month_sale,2); ?></b></td>
</tr>






<?php 

$id_list = implode(",", $credit_ids);



$refund_inc = [
    '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
    '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
];

if(!empty($credit_ids))
{
  $qry_cre_dis = "
SELECT 
    c.p_date AS credit_note_date,
    c.amt,
    s.p_date AS sale_date,
    IFNULL(t.incentive_percent,0) AS incentive_percent

FROM credit_not c

LEFT JOIN sales s 
    ON s.invoice = c.invoice

LEFT JOIN invoice inv
    ON inv.invoice_no = s.invoice

LEFT JOIN tbl_incentive_earned t
    ON t.month = MONTH(s.p_date)
    AND t.user_id = '".$row_sno['userid']."'
    AND t.year = YEAR(s.p_date)

WHERE 
    c.company = '".$_SESSION['company']."'
    AND c.p_date BETWEEN '$currentYears-04-01' AND '$nextYears-03-31'
    AND c.b_id = 0 
    AND c.sno IN ($id_list)
    AND inv.order_by = '".$row_sno['userid']."'
";

foreach (incentiveReportReadRows($conn, $qry_cre_dis) as $row) {
    $sale_date = $row['sale_date'];
    $credit_note_date = $row['credit_note_date'];
    $refund_incentive = ($row['amt'] * $row['incentive_percent']) / 100;

    $august_credit_note_start_date = $currentYears . '-08-01';
    $august_credit_note_end_date = $currentYears . '-10-31';

    if(
        $credit_note_date >= $august_credit_note_start_date
        &&
        $credit_note_date <= $august_credit_note_end_date
    )
    {
        if(isset($refund_inc['08'])){
            $refund_inc['08'] += $refund_incentive;
        }
    }
    else
    {
        $m = date('m', strtotime($credit_note_date));

        if(isset($refund_inc[$m])){
            $refund_inc[$m] += $refund_incentive;
        }
    }
}
}


?>

<tr style="background:#ffe6e6; font-weight:bold;">
    <td>INCENTIVE REFUND (CREDIT NOTE)</td>

    <td><?= number_format($refund_inc['04'],2) ?></td>
    <td><?= number_format($refund_inc['05'],2) ?></td>
    <td><?= number_format($refund_inc['06'],2) ?></td>
    <td><?= number_format($refund_inc['07'],2) ?></td>
    <td><?= number_format($refund_inc['08'],2) ?></td>
    <td><?= number_format($refund_inc['09'],2) ?></td>
    <td><?= number_format($refund_inc['10'],2) ?></td>
    <td><?= number_format($refund_inc['11'],2) ?></td>
    <td><?= number_format($refund_inc['12'],2) ?></td>
    <td><?= number_format($refund_inc['01'],2) ?></td>
    <td><?= number_format($refund_inc['02'],2) ?></td>
    <td><?= number_format($refund_inc['03'],2) ?></td>

    <td><?= array_sum($refund_inc) ?></td>
</tr>



<?php 


$earned_inc_months = [
    '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
    '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
];
// $qry_incentive_earned = "

// SELECT month, incentive_percent 
// FROM tbl_incentive_earned 
// WHERE user_sno ='".$_GET['select_order_by']."' 
// AND year BETWEEN '$currentYears' AND '$nextYears'
// ";

$qry_incentive_earned = "
SELECT month, year, incentive_percent 
FROM tbl_incentive_earned 
WHERE user_sno ='".$_GET['select_order_by']."' 
AND (
    (year = '$currentYears' AND month >= 4)
    OR 
    (year = '$nextYears' AND month <= 3)
)
ORDER BY year ASC, month ASC
";

foreach (incentiveReportReadRows($conn, $qry_incentive_earned) as $row) {
    $m = str_pad($row['month'], 2, '0', STR_PAD_LEFT);
    $earned_inc_months[$m] = $row['incentive_percent'];
}


?>

<tr style="background:#e6f7ff; font-weight:bold;">
    <td>Incentive Earned (%)</td>

    <td><?= $earned_inc_months['04'] ?>%</td>
    <td><?= $earned_inc_months['05'] ?>%</td>
    <td><?= $earned_inc_months['06'] ?>%</td>
    <td><?= $earned_inc_months['07'] ?>%</td>
    <td><?= $earned_inc_months['08'] ?>%</td>
    <td><?= $earned_inc_months['09'] ?>%</td>
    <td><?= $earned_inc_months['10'] ?>%</td>
    <td><?= $earned_inc_months['11'] ?>%</td>
    <td><?= $earned_inc_months['12'] ?>%</td>
    <td><?= $earned_inc_months['01'] ?>%</td>
    <td><?= $earned_inc_months['02'] ?>%</td>
    <td><?= $earned_inc_months['03'] ?>%</td>

    <td>--</td>
</tr>

 <!--<tr>
<td>Incentive Amt</td>-->

<?php

$final_incentive_monthly = [];
foreach($months as $m=>$name){

    $per = isset($final_per[$name]) ? $final_per[$name] : 0;
    $inc_amt = isset($final_amt[$name]) ? $final_amt[$name] : 0;
    $month_key = str_pad($m, 2, '0', STR_PAD_LEFT);

    //$refund_amt = isset($credit_months[$month_key]) ? $credit_months[$month_key] : 0;
    $refund_amt = isset($refund_inc[$month_key]) ? $refund_inc[$month_key] : 0;
    
	
	

    // Step calculations
   // $deduction = ($refund_amt * $per) / 100;
    $deduction = 0;
    $final_value = $inc_amt  - $deduction - $extra_refund - $refund_amt;

    if($final_value < 0){
        $final_value = 0;
    }
	$final_incentive_monthly[$month_key] = $final_value;
?>
    
    <!--<td>
       

    <?= number_format($final_value,2); ?>
    </td>-->

<?php
}
?>
<!--</tr>-->


<?php
$person_id = $_GET['select_order_by'];
$qry_team = "select user_level from team_management where user_sno ='$person_id' order by id desc limit 1";
$rs_team = mysqli_query($conn,$qry_team);
$row_team = mysqli_fetch_assoc($rs_team);
  $user_level = $row_team['user_level'];
 


$monthMap = array(
    '04' => 'april',
    '05' => 'may',
    '06' => 'june',
    '07' => 'july',
    '08' => 'august',
    '09' => 'september',
    '10' => 'october',
    '11' => 'november',
    '12' => 'december',
    '01' => 'january',
    '02' => 'february',
    '03' => 'march'
);


/* =====================================
   TEAM INCENTIVE PERCENTAGE
===================================== */

$qry_inc_percentage = "
SELECT 
    month,
    incentive_percentage,
    incentive_percentage_below,incentive_slabs
FROM team_incentive 
WHERE reporting_manager = '$person_id'
AND (
    (year = '$currentYears' AND month >= 4)
    OR
    (year = '$nextYears' AND month <= 3)
)
";

$rs_inc = mysqli_query($conn, $qry_inc_percentage);

$inc_above = array(
    '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
    '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
);

$inc_below = array(
    '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
    '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
);

$inc_slabs = array();
while($row_inc = mysqli_fetch_assoc($rs_inc)){

    $month = sprintf("%02d",$row_inc['month']);

    $inc_above[$month] = $row_inc['incentive_percentage'];

    $inc_below[$month] = $row_inc['incentive_percentage_below'];
	
	$inc_slabs[$month] = json_decode(
        $row_inc['incentive_slabs'],
        true
    );
}



/* =====================================
   MONTH WISE EMPLOYEES
===================================== */

 $qry_reporting = "
SELECT 
    user_sno,
    userid,
    month,
    year
FROM team_management
WHERE reporting_manager = '$person_id'
AND (
    (year = '$currentYears' AND month >= 4)
    OR
    (year = '$nextYears' AND month <= 3)
)
";

$rs_reporting = mysqli_query($conn,$qry_reporting);

$teamEmployees = array();

while($row_reporting = mysqli_fetch_assoc($rs_reporting)){
	
	

    $monthKey = sprintf("%02d",$row_reporting['month']);
    $yearKey = $row_reporting['year'];

    if(!isset($teamEmployees[$monthKey])){
        $teamEmployees[$monthKey] = array();
    }

    $teamEmployees[$monthKey][] = array(
        'user_sno' => $row_reporting['user_sno'],
        'userid'   => $row_reporting['userid']
    );
}


/* =====================================
   FINAL LOOP
===================================== */

$month_total_incentive = array();

foreach($monthMap as $mKey => $mName){

    $month_total_incentive[$mKey] = 0;
}


$grand_total_january_target   = 0;
$grand_total_february_target  = 0;
$grand_total_march_target     = 0;
$grand_total_april_target     = 0;
$grand_total_may_target       = 0;
$grand_total_june_target      = 0;
$grand_total_july_target      = 0;
$grand_total_august_target    = 0;
$grand_total_september_target = 0;
$grand_total_october_target   = 0;
$grand_total_november_target  = 0;
$grand_total_december_target  = 0;
$processedUsers = array();
$printedUsers = array();
$processedUsersMonth = array();
$targetAdded = array();
foreach($teamEmployees as $monthKey => $employees){

    foreach($employees as $emp){

        $user_sno = $emp['user_sno'];

        $user_id  = $emp['userid'];
		
		$uniqueKey = $monthKey.'_'.$emp['user_sno'];

        if(isset($processedUsersMonth[$uniqueKey])){
            continue;
        }

        $processedUsersMonth[$uniqueKey] = 1;
		
		 // if(isset($processedUsers[$user_sno])){
            // continue;
        // }

        // $processedUsers[$user_sno] = 1;

        $mName = $monthMap[$monthKey];


        /* =====================================
           USER DETAILS
        ===================================== */

        $getUserQuery = "
        SELECT display_username, userid 
        FROM user 
        WHERE sno = '$user_sno'
        ";

        $rowUser = incentiveReportReadRow($conn, $getUserQuery);


        /* =====================================
           JOIN DATE
        ===================================== */

        $getEmployeeQuery = "
        SELECT join_date
        FROM employee
        WHERE company = '".$_SESSION['company']."'
        AND eid = '".$rowUser['userid']."'
        ";

        $rowEmployee = incentiveReportReadRow($conn, $getEmployeeQuery);

        $dateOfJoining = date(
            'Y-m-d',
            strtotime($rowEmployee['join_date'])
        );


        /* =====================================
           TARGET
        ===================================== */

        $target = 0;

        $getTargetQuery = "
        SELECT target_amt
        FROM emp_target
        WHERE emp_id = '".$user_sno."'
        AND month = '".intval($monthKey)."'
        AND (
            (year = '$currentYears' AND month >= 4)
            OR
            (year = '$nextYears' AND month <= 3)
        )
        ";

        foreach (incentiveReportReadRows($conn, $getTargetQuery) as $rowTarget) {

            $target += $rowTarget['target_amt'];
        }
		
		
		
		$targetUniqueKey = $monthKey.'_'.$user_sno;

if(!isset($targetAdded[$targetUniqueKey]))
{
    $targetAdded[$targetUniqueKey] = true;

    switch($monthKey)
    {
        case 1:
            $grand_total_january_target += $target;
            break;

        case 2:
            $grand_total_february_target += $target;
            break;

        case 3:
            $grand_total_march_target += $target;
            break;

        case 4:
            $grand_total_april_target += $target;
            break;

        case 5:
            $grand_total_may_target += $target;
            break;

        case 6:
            $grand_total_june_target += $target;
            break;

        case 7:
            $grand_total_july_target += $target;
            break;

        case 8:
            $grand_total_august_target += $target;
            break;

        case 9:
            $grand_total_september_target += $target;
            break;

        case 10:
            $grand_total_october_target += $target;
            break;

        case 11:
            $grand_total_november_target += $target;
            break;

        case 12:
            $grand_total_december_target += $target;
            break;
    }
}


//ye code me total targte of every month team leader + all team member ka niklane ke liye likh rhh code
// $tot_monthly_target = array(
    // 1 => 0,
    // 2 => 0,
    // 3 => 0,
    // 4 => 0,
    // 5 => 0,
    // 6 => 0,
    // 7 => 0,
    // 8 => 0,
    // 9 => 0,
    // 10 => 0,
    // 11 => 0,
    // 12 => 0
// );

// $getTotalTargetQuery = "
// SELECT 
    // month,
    // SUM(target_amt) as total_target
// FROM emp_target
// WHERE emp_id = '".$user_sno."'
// AND
// (
    // (year = '$currentYears' AND month >= 4)
    // OR
    // (year = '$nextYears' AND month <= 3)
// )
// GROUP BY month
// ";

// $rsTotalTarget = mysql_query($getTotalTargetQuery, $db);

// $tot_monthly_target = array();

// while($rowTotalTarget = mysql_fetch_assoc($rsTotalTarget)){

    // $tot_monthly_target[$rowTotalTarget['month']] = $rowTotalTarget['total_target'];
// }


/* MONTH VARIABLES */

// $tot_january_target   = $tot_monthly_target[1];
// $tot_february_target  = $tot_monthly_target[2];
  // $tot_march_target     = $tot_monthly_target[3];
// $tot_april_target     = $tot_monthly_target[4];
// $tot_may_target       = $tot_monthly_target[5];
// $tot_june_target      = $tot_monthly_target[6];
// $tot_july_target      = $tot_monthly_target[7];
// $tot_august_target    = $tot_monthly_target[8];
// $tot_september_target = $tot_monthly_target[9];
// $tot_october_target   = $tot_monthly_target[10];
// $tot_november_target  = $tot_monthly_target[11];
// $tot_december_target  = $tot_monthly_target[12];

// if(!isset($targetAdded[$user_sno])){

    // $targetAdded[$user_sno] = true;
// $grand_total_january_target   += $tot_january_target;
// $grand_total_february_target  += $tot_february_target;
// $grand_total_march_target     += $tot_march_target;
// $grand_total_april_target     += $tot_april_target;
// $grand_total_may_target       += $tot_may_target;
// $grand_total_june_target      += $tot_june_target;
// $grand_total_july_target      += $tot_july_target;
// $grand_total_august_target    += $tot_august_target;
// $grand_total_september_target += $tot_september_target;
// $grand_total_october_target   += $tot_october_target;
// $grand_total_november_target  += $tot_november_target;
// $grand_total_december_target  += $tot_december_target;
// }


// echo "User=".$user_sno;
// echo " Jan=".$tot_january_target;
// echo "<br>";





$final_total_target_jan = $grand_total_january_target;
$final_total_target_feb =  $grand_total_february_target;
$final_total_target_mar =  $grand_total_march_target;
$final_total_target_apr =  $grand_total_april_target;
$final_total_target_may =  $grand_total_may_target;
$final_total_target_jun =  $grand_total_june_target;
$final_total_target_jul =  $grand_total_july_target;
$final_total_target_aug =  $grand_total_august_target;
$final_total_target_sep =  $grand_total_september_target;
$final_total_target_oct =  $grand_total_october_target;
$final_total_target_nov =  $grand_total_november_target;
$final_total_target_dec =  $grand_total_december_target;

//echo "<br>Processing User = ".$user_sno;



        /* =====================================
           SALES
        ===================================== */

        $sales = 0;
        $finalPaymentSales_new = 0;
        $monthwise_dt_cn = 0;
		$credit_ids_of_direct_team = [];
		$direct_final_payment_totals = [];
		

         $getTicketsQuery = "SELECT tkt_id, sub_ticket
FROM support_tktdetails
WHERE add_by = '$user_sno'
AND company_id = '".$_SESSION['company_id']."'
AND DATE(date) >= '$dateOfJoining'";

        $rsTickets = incentiveReportReadRows($conn, $getTicketsQuery);

        foreach ($rsTickets as $rowTicket){

            if ($rowTicket['sub_ticket']) {

                if ($rowTicket['sub_ticket'] == ' A') {

                    $ticketId = trim(
                        $rowTicket['tkt_id'].$rowTicket['sub_ticket']
                    );

                } else {

                    $ticketId = trim($rowTicket['sub_ticket']);
                }

            } else {

                $ticketId = trim($rowTicket['tkt_id']);
            }


             // $getSalesPreQuery = "
            // SELECT maxid, rate
            // FROM sales_pre
            // WHERE ticket_id = '$ticketId'
            // ";
			
			$getSalesPreQuery = "SELECT maxid, rate, milestone_stage, service
FROM sales_pre
WHERE ticket_id = '$ticketId'
AND milestone_stage IS NOT NULL
AND milestone_stage <> ''
AND milestone_stage NOT IN ('Legal Heir','Stamp Paper','Gazette','Sucession')";

            $rsSalesPre = incentiveReportReadRows($conn, $getSalesPreQuery);
			//$finalPaymentSales_new = 0;
			
            foreach ($rsSalesPre as $rowSalesPre){

                $maxId = $rowSalesPre['maxid'];
				$milestoneStage = trim($rowSalesPre['milestone_stage']);
				$service = trim($rowSalesPre['service']);
                $rateValue = $rowSalesPre['rate'];

                $getSalesQuery = "SELECT DATE_FORMAT(p_date,'%m') AS report_month, COUNT(*) AS report_count
                FROM sales
                WHERE maxid = '$maxId'
                AND DATE_FORMAT(p_date,'%Y') = '$yearKey'
                AND company = '".$_SESSION['company']."'
                AND EXISTS (
                    SELECT 1
                    FROM invoice inv
                    WHERE inv.invoice_no = sales.invoice
                )
                GROUP BY DATE_FORMAT(p_date,'%m')";
                //AND inv.order_by = '".$rowUser['userid']."'
                $reportRowCount = incentiveReportMonthRowCount($conn, $getSalesQuery, $monthKey);
                for ($reportRow = 0; $reportRow < $reportRowCount; $reportRow++) {

                    
					
					 if(strtolower(trim($milestoneStage)) == 'final payment' && $service == 'Recovery Of Shares'){
						$finalPaymentSales_new += $rateValue;
						$direct_final_payment_totals[$monthKey] += $rateValue;
					}else{
						$sales += $rateValue;
					}
                }
            }
			
			//===============Get Credit note amount of direct team start===================//
			
				
				$qry_cn_pre = "SELECT credit_not_id, amt 
				FROM credit_not_pre1
				WHERE ticket_id = '$ticketId'";

				$rs_cn_pre = incentiveReportReadRows($conn, $qry_cn_pre);
				$amount = 0;
				foreach ($rs_cn_pre as $row_cn_pre){

					$credit_not_id = $row_cn_pre['credit_not_id'];
					$amount = $row_cn_pre['amt'];
					
					// $qry_cn = "SELECT p_date 
					// FROM credit_not
					// WHERE sno = '$credit_not_id'
					// AND p_date between '$currentYears-04-01' and '$nextYears-03-31'
					// AND company = '".$_SESSION['company']."'";
					
					$qry_cn_dt = "SELECT DATE_FORMAT(p_date,'%m') AS report_month, COUNT(*) AS report_count
					FROM credit_not
					WHERE sno = '$credit_not_id'
					AND DATE_FORMAT(p_date,'%Y') = '$yearKey'
					AND company = '".$_SESSION['company']."'
					GROUP BY DATE_FORMAT(p_date,'%m')";
					$reportRowCount = incentiveReportMonthRowCount($conn, $qry_cn_dt, $monthKey);
					for ($reportRow = 0; $reportRow < $reportRowCount; $reportRow++) {

						$monthwise_dt_cn += $amount;
						$direct_credit_note_totals[$monthKey] += $amount;
						 
						// $month = date('m', strtotime($row_cn_dt['p_date']));
						
						// if(isset($credit_months[$month])){
							// $credit_months[$month] += $amount;
						// }
					}
					
					
				}
			//===============Get Credit note amount of direct team end===================//
			
        }
		
		
		
		
			/*
			//Get Refund of direct team //
			
			
			
				//get all creditnote id for aage jarurat padegi 
				
				$qry_cn_pre = "SELECT DISTINCT credit_not_id 
				FROM credit_not_pre1
				WHERE ticket_id = '$ticketId' AND service = 'Recovery'";
				$rs_cn_pre = mysqli_query($conn,$qry_cn_pre);
				while($row_cn_pre = mysqli_fetch_assoc($rs_cn_pre)){
					$credit_ids_of_direct_team[] = $row_cn_pre['credit_not_id'];
					
					
				}
				
			//Get Refund of direct team //
			
		
		if($user_sno == '1028'){
		// GEt refund amount from bank_trans_with_ticket table===========//
		
		
			if(!empty($credit_ids_of_direct_team)){
				print_r($credit_ids_of_direct_team);
				$credit_ids_of_direct_team_str = "'" . implode("','", $credit_ids_of_direct_team) . "'";
				
				echo $qry_direct_team_refund = "SELECT SUM(debit) as total_refund 
				FROM bank_trans_with_ticket
				WHERE credit_note_sno IN ($credit_ids_of_direct_team_str) ";
				$rs_direct_team_refund = mysqli_query($conn,$qry_direct_team_refund);
				$row_direct_team_refund = mysqli_fetch_assoc($rs_direct_team_refund);
				
				// echo $row_direct_team_refund['total_refund'];
				echo "<br>";
			}
		}
		*/
		// GEt refund amount from bank_trans_with_ticket table===========//
		


        /* =====================================
           EXPENSE
        ===================================== */


		
		
		$qry_emp_exp_team = "

SELECT SUM(pp.amt) AS total

FROM purchase_pre pp

INNER JOIN purchase p
    ON pp.maxid = p.maxid

INNER JOIN support_tktdetails s
    ON pp.ticket_id = CASE
                        WHEN s.sub_ticket = ' A'
                            THEN CONCAT(s.tkt_id,'A')
                        WHEN s.sub_ticket IS NULL
                             OR s.sub_ticket = ''
                            THEN s.tkt_id
                        ELSE s.sub_ticket
                      END

WHERE s.add_by = '".$user_sno."'

AND DATE(s.date) >= '$dateOfJoining'

AND pp.acc_n = 'Commissions and fees'

AND DATE_FORMAT(p.p_date,'%m') = '$monthKey'
AND DATE_FORMAT(p.p_date,'%Y') = '$yearkey'

";

        $result_emp_exp_team = mysqli_query(
            $conn,
            $qry_emp_exp_team
        );

        // $row_emp_exp_team = mysqli_fetch_assoc(
            // $result_emp_exp_team
        // );

        $expense = $row_emp_exp_team['total'];


        /* =====================================
           NET
        ===================================== */

        $net = $sales - $expense;
		
		$monthly_net_sales[$user_id][$monthKey] = $net;
		// echo "<br>";
		// print_r($monthly_net_sales);
		
		$monthly_final_payment[$user_id][$monthKey] = $finalPaymentSales_new;
		
		$monthly_dt_credit_note[$user_id][$monthKey] = $monthwise_dt_cn;

// echo "<br>";
// echo "Month=".$monthKey;
// echo " User=".$user_id;
// echo " Net=".$finalPaymentSales_new;

$monthly_total_net_sales[$monthKey] =
    (isset($monthly_total_net_sales[$monthKey]) ? $monthly_total_net_sales[$monthKey] : 0) + $net;
		
		//echo $net;


        /* =====================================
           PERCENT
        ===================================== */

        // if($sales >= $target){

            // $percent = $inc_above[$monthKey];

        // } else {

            // $percent = $inc_below[$monthKey];
        // }
		
		$achievement = ($target > 0)
    ? (($sales / $target) * 100)
    : 0;

$percent = 0;

if($achievement > 100){

    $percent = isset($inc_above[$monthKey])
        ? $inc_above[$monthKey]
        : 0;

} else {

    if(
        isset($inc_slabs[$monthKey]) &&
        is_array($inc_slabs[$monthKey])
    ){
        foreach($inc_slabs[$monthKey] as $slab){

            if(
                $achievement >= $slab['from'] &&
                $achievement <= $slab['to']
            ){
                $percent = $slab['percent'];
                break;
            }
        }
    }
}


        /* =====================================
           INCENTIVE
        ===================================== */

        $incentive = ($net * $percent) / 100;
		$monthly_percent[$user_id][$monthKey] = $percent;

        $monthly_incentive[$user_id][$monthKey] = $incentive;

        $month_total_incentive[$monthKey] += $incentive;
		
		
		// if(isset($printedUsers[$user_sno])){
    // continue;
// }

// $printedUsers[$user_sno] = 1;


$monthly_incentive[$user_id][$monthKey];
$monthly_percent[$user_id][$monthKey];
$monthly_net_sales[$user_id][$monthKey];
$monthly_final_payment[$user_id][$monthKey];
$monthly_dt_credit_note[$user_id][$monthKey];

// echo "<br>";
// print_r($monthly_final_payment);
		
		?>
		
		

<?php
    }
}

?>

<?php

foreach($monthly_net_sales as $user_id => $monthData){

?>

<tr style="background:#198754;color:#fff;">

    <td>
        Net Sales of <?php echo display_usernamebyuserid($user_id);?>
    </td>

    <?php

    $totalNetSales = 0;

    foreach($monthMap as $mKey => $mName){

        $netAmount = isset($monthly_net_sales[$user_id][$mKey])
            ? $monthly_net_sales[$user_id][$mKey]
            : 0;

        $totalNetSales += $netAmount;

        echo "<td>".number_format($netAmount,2)."</td>";
    }
    ?>

    <td>
        <b><?php echo number_format($totalNetSales,2); ?></b>
    </td>

</tr>

<tr style="background: #cb8819;color:#fff;">

    <td>
        Final Payment of <?php echo display_usernamebyuserid($user_id);?>
    </td>

    <?php

    $totalfinla = 0;

    foreach($monthMap as $mKey => $mName){

        $final_payment_amtt = isset($monthly_final_payment[$user_id][$mKey])
            ? $monthly_final_payment[$user_id][$mKey]
            : 0;

       

        $totalfinla += $final_payment_amtt;

        echo "<td>
                ".number_format($final_payment_amtt,2)."
               
              </td>";
    }
    ?>

    <td>
        <b><?php echo number_format($totalfinla,2); ?></b>
    </td>

</tr>

<!--
<tr style="background:#0b5ed7;color:#fff;">

    <td>
        Refund of <?php echo display_usernamebyuserid($user_id);?>
    </td>

    <?php

    $total_final_dt_credit_note_amtt = 0;

    foreach($monthMap as $mKey => $mName){

        $final_dt_credit_note_amtt = isset($monthly_dt_credit_note[$user_id][$mKey])
            ? $monthly_dt_credit_note[$user_id][$mKey]
            : 0;

       

        $total_final_dt_credit_note_amtt += $final_dt_credit_note_amtt;

        echo "<td>
                ".number_format($final_dt_credit_note_amtt,2)."
               
              </td>";
    }
    ?>

    <td>
        <b><?php echo number_format($total_final_dt_credit_note_amtt,2); ?></b>
    </td>

</tr>
-->
<!--<tr style="background:#0b5ed7;color:#fff;">

    <td>
        Incentive of <?php echo display_usernamebyuserid($user_id);?>
    </td>

    <?php

    $totalIncentive = 0;

    foreach($monthMap as $mKey => $mName){

        $amount = isset($monthly_incentive[$user_id][$mKey])
            ? $monthly_incentive[$user_id][$mKey]
            : 0;

        $percent = isset($monthly_percent[$user_id][$mKey])
            ? $monthly_percent[$user_id][$mKey]
            : 0;

        $totalIncentive += $amount;

        echo "<td>
                ".number_format($amount,2)."
                <br>
                <small style='color:yellow;'>
                    ({$percent}%)
                </small>
              </td>";
    }
    ?>

    <td>
        <b><?php echo number_format($totalIncentive,2); ?></b>
    </td>

</tr>-->

<?php
}
?>

<?php
$leader_net_sales = [];

$leader_net_sales['4'] = $net_sale_april;
$leader_net_sales['5'] = $net_sale_may;
$leader_net_sales['6'] = $net_sale_june;
$leader_net_sales['7'] = $net_sale_july;
$leader_net_sales['8'] = $net_sale_august;
$leader_net_sales['9'] = $net_sale_september;
$leader_net_sales['10'] = $net_sale_october;
$leader_net_sales['11'] = $net_sale_november;
$leader_net_sales['12'] = $net_sale_december;
$leader_net_sales['01'] = $net_sale_january;
$leader_net_sales['02'] = $net_sale_february;
$leader_net_sales['03'] = $net_sale_march;
?>


<tr style="background:#6f42c1;color:#fff;">

<td>
Total Target of Direct Team
</td>

<td><?php echo $final_total_target_apr;?></td>
<td><?php echo $final_total_target_may;?></td>
<td><?php echo $final_total_target_jun;?></td>
<td><?php echo $final_total_target_jul;?></td>
<td><?php echo $final_total_target_aug;?></td>
<td><?php echo $final_total_target_sep;?></td>
<td><?php echo $final_total_target_oct;?></td>
<td><?php echo $final_total_target_nov;?></td>
<td><?php echo $final_total_target_dec;?></td>
<td><?php echo $final_total_target_jan;?></td>
<td><?php echo $final_total_target_feb;?></td>
<td><?php echo $final_total_target_mar;?></td>

<td>
<b>
<?php
echo number_format(
    $final_total_target_apr +
    $final_total_target_may +
    $final_total_target_jun +
    $final_total_target_jul +
    $final_total_target_aug +
    $final_total_target_sep +
    $final_total_target_oct +
    $final_total_target_nov +
    $final_total_target_dec +
    $final_total_target_jan +
    $final_total_target_feb +
    $final_total_target_mar
,2);
?>
</b>
</td>

</tr>

<tr style="background:#1e3a8a;color:#fff;">
    <td><b>Net Sale of Direct Team</b></td>

    <?php
	
	
    $grandTotal = 0;
	
	$apr_team_total_sale = 0;
$may_team_total_sale = 0;
$jun_team_total_sale = 0;
$jul_team_total_sale = 0;
$aug_team_total_sale = 0;
$sep_team_total_sale = 0;
$oct_team_total_sale = 0;
$nov_team_total_sale = 0;
$dec_team_total_sale = 0;
$jan_team_total_sale = 0;
$feb_team_total_sale = 0;
$mar_team_total_sale = 0;

    foreach($monthMap as $mKey => $mName){

 //  echo $mKey . " => " . $mName . "<br>";
        $team = isset($monthly_total_net_sales[$mKey])
            ? $monthly_total_net_sales[$mKey]
            : 0;

        $leader = isset($leader_net_sales[$mKey])
            ? $leader_net_sales[$mKey]
            : 0;
			


        $amount = $team + $leader;
		
		
			    if($mKey == '04') $apr_team_total_sale = $amount;
if($mKey == '05') $may_team_total_sale = $amount;
if($mKey == '06') $jun_team_total_sale = $amount;
if($mKey == '07') $jul_team_total_sale = $amount;
if($mKey == '08') $aug_team_total_sale = $amount;
if($mKey == '09') $sep_team_total_sale = $amount;
if($mKey == '10') $oct_team_total_sale = $amount;
if($mKey == '11') $nov_team_total_sale = $amount;
if($mKey == '12') $dec_team_total_sale = $amount;
if($mKey == '01') $jan_team_total_sale = $amount;
if($mKey == '02') $feb_team_total_sale = $amount;
if($mKey == '03') $mar_team_total_sale = $amount;

        $grandTotal += $amount;

       echo "<td><b>" . number_format($amount, 2) . "</b></td>";
    }
    ?>

    <td><b><?php echo number_format($grandTotal, 2); ?></b></td>
</tr>

<tr style="background: #cb8819;color:#fff;">

    <td>
        <strong>Final Payment Total of Direct Employees</strong>
    </td>

    <?php
    $direct_final_payment_grand_total = 0;
	$direct_april_final_payment   = 0;
$direct_may_final_payment     = 0;
$direct_june_final_payment   = 0;
$direct_july_final_payment    = 0;
$direct_august_final_payment  = 0;
$direct_september_final_payment = 0;
$direct_october_final_payment = 0;
$direct_november_final_payment = 0;
$direct_december_final_payment = 0;
$direct_january_final_payment = 0;
$direct_february_final_payment = 0;
$direct_march_final_payment    = 0;

    foreach($monthMap as $mKey => $mName)
    {
        $amount = isset($direct_final_payment_totals[$mKey])
                ? $direct_final_payment_totals[$mKey]
                : 0;

        $direct_final_payment_grand_total += $amount;
		  switch($mKey)
    {
        case '04':
            $direct_april_final_payment = $amount;
            break;

        case '05':
            $direct_may_final_payment = $amount;
            break;

        case '06':
            $direct_june_final_payment = $amount;
            break;

        case '07':
            $direct_july_final_payment = $amount;
            break;

        case '08':
            $direct_august_final_payment = $amount;
            break;

        case '09':
            $direct_september_final_payment = $amount;
            break;

        case '10':
            $direct_october_final_payment = $amount;
            break;

        case '11':
            $direct_november_final_payment = $amount;
            break;

        case '12':
            $direct_december_final_payment = $amount;
            break;

        case '01':
            $direct_january_final_payment = $amount;
            break;

        case '02':
            $direct_february_final_payment = $amount;
            break;

        case '03':
            $direct_march_final_payment = $amount;
            break;
    }
    ?>

       <td>
            <strong><?php echo number_format($amount, 2); ?></strong>
        </td>

    <?php
    }
    ?>

  <td>
        <strong>
            <?php echo number_format($direct_final_payment_grand_total, 2); ?>
        </strong>
    </td>

</tr>


	<!--
<tr style="background:yellow;color:black;">

    <td>
        <strong>Refund Total of Direct Employees</strong>
    </td>

    <?php

    $direct_dt_credit_note_grand_total = 0;

    $direct_april_dt_credit_note     = 0;
    $direct_may_dt_credit_note       = 0;
    $direct_june_dt_credit_note      = 0;
    $direct_july_dt_credit_note      = 0;
    $direct_august_dt_credit_note    = 0;
    $direct_september_dt_credit_note = 0;
    $direct_october_dt_credit_note   = 0;
    $direct_november_dt_credit_note  = 0;
    $direct_december_dt_credit_note  = 0;
    $direct_january_dt_credit_note   = 0;
    $direct_february_dt_credit_note  = 0;
    $direct_march_dt_credit_note     = 0;

    foreach($monthMap as $mKey => $mName)
    {
        $amount = isset($direct_credit_note_totals[$mKey])
                ? $direct_credit_note_totals[$mKey]
                : 0;

        $direct_dt_credit_note_grand_total += $amount;

        switch($mKey)
        {
            case '04':
                $direct_april_dt_credit_note = $amount;
                break;

            case '05':
                $direct_may_dt_credit_note = $amount;
                break;

            case '06':
                $direct_june_dt_credit_note = $amount;
                break;

            case '07':
                $direct_july_dt_credit_note = $amount;
                break;

            case '08':
                $direct_august_dt_credit_note = $amount;
                break;

            case '09':
                $direct_september_dt_credit_note = $amount;
                break;

            case '10':
                $direct_october_dt_credit_note = $amount;
                break;

            case '11':
                $direct_november_dt_credit_note = $amount;
                break;

            case '12':
                $direct_december_dt_credit_note = $amount;
                break;

            case '01':
                $direct_january_dt_credit_note = $amount;
                break;

            case '02':
                $direct_february_dt_credit_note = $amount;
                break;

            case '03':
                $direct_march_dt_credit_note = $amount;
                break;
        } 
        ?>
 
        <td>
            <strong><?php echo number_format($amount, 2); ?></strong>
        </td>

        <?php
    }
    ?>

    <td>
        <strong>
            <?php echo number_format($direct_dt_credit_note_grand_total, 2); ?>
        </strong>
    </td>

</tr>
	-->

<?php

//echo "april sale".$apr_team_total_sale; 
$person_id = $_GET['select_order_by'];

/* =========================================
   GET USER LEVEL
========================================= */

$qry_team = "
SELECT user_level 
FROM team_management 
WHERE user_sno ='$person_id' 
ORDER BY id DESC 
LIMIT 1
";

$rs_team = mysqli_query($conn,$qry_team);

$row_team = mysqli_fetch_assoc($rs_team);

$user_level = $row_team['user_level'];


/* =========================================
   GET INCENTIVE PERCENTAGES
========================================= */

$qry_inc_percentage = "
SELECT 
    month, 
    incentive_percentage, 
    incentive_percentage_below,incentive_slabs 
FROM team_incentive 
WHERE reporting_manager = '$person_id'
AND (
    (year = '$currentYears' AND month >= 4)
    OR
    (year = '$nextYears' AND month <= 3)
)
";

$rs_inc = mysqli_query($conn, $qry_inc_percentage);


/* =========================================
   DEFAULT INCENTIVE ARRAYS
========================================= */

$inc_above = array(
    '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
    '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
);

$inc_below = array(
    '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
    '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
);

$inc_slabs = array();


/* =========================================
   STORE DB VALUES
========================================= */

while($row_inc = mysqli_fetch_assoc($rs_inc)){

    $month = str_pad(
        $row_inc['month'],
        2,
        '0',
        STR_PAD_LEFT
    );

    $inc_above[$month] =
        $row_inc['incentive_percentage'];

    $inc_below[$month] =
        $row_inc['incentive_percentage_below'];
		
		 $inc_slabs[$month] = json_decode(
        $row_inc['incentive_slabs'],
        true
    );
}
// echo "<pre>";
// print_r($inc_slabs);
// echo "</pre>";

/* =========================================
   LEADER MONTHLY SALES ARRAY
========================================= */

$leader_net_sales = array(
    '04' => $net_sale_april,
    '05' => $net_sale_may,
    '06' => $net_sale_june,
    '07' => $net_sale_july,
    '08' => $net_sale_august,
    '09' => $net_sale_september,
    '10' => $net_sale_october,
    '11' => $net_sale_november,
    '12' => $net_sale_december,
    '01' => $net_sale_january,
    '02' => $net_sale_february,
    '03' => $net_sale_march
);


/* =========================================
   TARGET ARRAY
========================================= */

$targetArr = array(
    '04' => $final_total_target_apr,
    '05' => $final_total_target_may,
    '06' => $final_total_target_jun,
    '07' => $final_total_target_jul,
    '08' => $final_total_target_aug,
    '09' => $final_total_target_sep,
    '10' => $final_total_target_oct,
    '11' => $final_total_target_nov,
    '12' => $final_total_target_dec,
    '01' => $final_total_target_jan,
    '02' => $final_total_target_feb,
    '03' => $final_total_target_mar
);

//echo $targetArr['03']; 

?>



<?php

$person_id_last = $_GET['select_order_by'];
$sel_year = $_GET['select_year'];

$next_year = $sel_year + 1;


$qry_inc_percentage = "
SELECT 
    month,
    incentive_percentage,
    incentive_percentage_below,incentive_slabs
FROM team_incentive 
WHERE reporting_manager = '$person_id_last'
AND (
    (year = '$sel_year' AND month >= 4)
    OR
    (year = '$next_year' AND month <= 3)
)
";
$rs_inc = mysqli_query($conn, $qry_inc_percentage);

$inc_above = array(
    '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
    '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
);

$inc_slabs = array();
while($row_inc = mysqli_fetch_assoc($rs_inc)){

    $month = sprintf("%02d",$row_inc['month']);

    $inc_above[$month] = $row_inc['incentive_percentage'];

    $inc_below[$month] = $row_inc['incentive_percentage_below'];
	
	$inc_slabs[$month] = json_decode(
        $row_inc['incentive_slabs'],
        true
    );
}

// echo "<pre>";

// print_r($inc_slabs);
// echo "</pre>";

$employee_sales = array();
$employee_final_payment = array();
$target_totals = array_fill(1,12,0);
$target_users = array();
 $final_payment_totals = array_fill(1,12,0);
 
 // echo "<br>";
 // print_r($final_payment_totals);

for($i=4;$i<=15;$i++)
{
    if($i<=12)
    {
        $month = $i;
        $year = $sel_year;
    }
    else
    {
        $month = $i-12;
        $year = $next_year;
    }
	
	$qry_nn = "SELECT *
    FROM team_management
    WHERE reporting_manager='$person_id_last'
    AND month='$month'
    AND year='$year' limit 1";
	$rs_nn = mysqli_query($conn,$qry_nn);
	$row_nn = mysqli_fetch_assoc($rs_nn);
	$reporting_level = $row_nn['reporting_level'];
	
	if($reporting_level > 2){
	
	  $max_level = $reporting_level - 2;
	  
	   $team_users_for_add = array();

getTeamMembersforadd(
    $person_id_last,
    $month,
    $year,
    $conn,
    $team_users_for_add,
    $max_level
);

    

     foreach($team_users_for_add as $user_sno)
    {
		
		
		$month_index = ($i <= 12) ? ($i - 3) : ($i - 3);

if(!isset($target_users[$month_index]))
{
$target_users[$month_index] = array();
}

if(!in_array($user_sno,$target_users[$month_index]))
{
$target_users[$month_index][] = $user_sno;

$target = 0;

$getTargetQuery = "
SELECT SUM(target_amt) AS total_target
FROM emp_target
WHERE emp_id='".$user_sno."'
AND month='".$month."'
AND year='".$year."'";

$rsTarget = mysqli_query($conn,$getTargetQuery);
$rowTarget = mysqli_fetch_assoc($rsTarget);

$target = $rowTarget['total_target'];

$target_totals[$month_index] += $target;
}
		
		
$getUserQuery = "
        SELECT display_username,userid
        FROM user
        WHERE sno='$user_sno'";

        $rowUser = incentiveReportReadRow($conn, $getUserQuery);

        // if(!isset($employee_sales[$user_sno]))
        // {
            // $employee_sales[$user_sno] = array(
                // 'userid'=>$rowUser['userid'],
                // 'months'=>array_fill(1,12,0)
            // );
			
			// $employee_final_payment[$user_sno] = array(
                // 'userid'=>$rowUser['userid'],
                // 'months'=>array_fill(1,12,0)
            // );
        // }
		
		if(!isset($employee_sales[$user_sno]))
{
    $employee_sales[$user_sno] = array(
    'userid' => $rowUser['userid'],
    'user_sno' => $user_sno,
    'months' => array_fill(1,12,0)
);
}

if(!isset($employee_final_payment[$user_sno]))
{
    $employee_final_payment[$user_sno] = array(
        'userid' => $rowUser['userid'],
        'months' => array_fill(1,12,0)
    );
}
		
		
		

        

        $getEmployeeQuery = "
        SELECT join_date
        FROM employee
        WHERE company='".$_SESSION['company']."'
        AND eid='".$rowUser['userid']."'";

        $rowEmployee = incentiveReportReadRow($conn, $getEmployeeQuery);

        $dateOfJoining = date(
            'Y-m-d',
            strtotime($rowEmployee['join_date'])
        );

        $sales = 0;
        $final_total_indirect_team = 0;
        $creditnote_total_indirect_team = 0;
		
		
		if(!isset($employee_final_payment[$user_sno]))
		{
			$employee_final_payment[$user_sno] = array(
				'userid' => $rowUser['userid'],
				'months' => array_fill(1,12,0)
			);
		}

        $getTicketsQuery = "SELECT tkt_id, sub_ticket
FROM support_tktdetails
WHERE add_by = '$user_sno'
AND company_id = '".$_SESSION['company_id']."'
AND DATE(date) >= '$dateOfJoining'";

        $rsTickets = incentiveReportReadRows($conn, $getTicketsQuery);

        foreach ($rsTickets as $rowTicket)
        {
            if($rowTicket['sub_ticket'])
            {
                if($rowTicket['sub_ticket']==' A')
                {
                    $ticketId = trim(
                        $rowTicket['tkt_id'].$rowTicket['sub_ticket']
                    );
                }
                else
                {
                    $ticketId = trim($rowTicket['sub_ticket']);
                }
            }
            else
            {
                $ticketId = trim($rowTicket['tkt_id']);
            }

            $getSalesPreQuery = "SELECT maxid, rate, milestone_stage, service
FROM sales_pre
WHERE ticket_id = '$ticketId'
AND milestone_stage IS NOT NULL
AND milestone_stage <> ''
AND milestone_stage NOT IN ('Legal Heir','Stamp Paper','Gazette','Sucession')";

            $rsSalesPre = incentiveReportReadRows($conn, $getSalesPreQuery);

            foreach ($rsSalesPre as $rowSalesPre)
            {
                $maxId = $rowSalesPre['maxid'];
                $rateValue = $rowSalesPre['rate'];
				$milestone_stage = trim($rowSalesPre['milestone_stage']);
				$service = trim($rowSalesPre['service']);

                $getSalesQuery = "SELECT MONTH(p_date) AS report_month, COUNT(*) AS report_count
                FROM sales
                WHERE maxid='$maxId'
                AND YEAR(p_date)='$year'
                AND company='".$_SESSION['company']."'
                AND EXISTS (
                    SELECT 1
                    FROM invoice inv
                    WHERE inv.invoice_no = sales.invoice
                )
                GROUP BY MONTH(p_date)";
                // AND inv.order_by='".$rowUser['userid']."'
                $reportRowCount = incentiveReportMonthRowCount($conn, $getSalesQuery, $month);
                for ($reportRow = 0; $reportRow < $reportRowCount; $reportRow++) {
					

					if(strtolower(trim($milestone_stage)) == 'final payment' && $service == 'Recovery Of Shares')
					{

						$final_total_indirect_team += $rateValue;
						$indirect_final_payment_totals[$monthKey] += $rateValue;
					}else{
						$sales += $rateValue;
					}

				} 
            }
			
			//==================Credit Note of indirect Team Start====================//
				
				
				$qry_cn_pre = "SELECT credit_not_id, amt 
				FROM credit_not_pre1
				WHERE ticket_id = '$ticketId'";

				$rs_cn_pre = incentiveReportReadRows($conn, $qry_cn_pre);
				$amount = 0;
				foreach ($rs_cn_pre as $row_cn_pre){

					$credit_not_id = $row_cn_pre['credit_not_id'];
					$amount = $row_cn_pre['amt'];
					
					
					$qry_cn_dt = "SELECT MONTH(p_date) AS report_month, COUNT(*) AS report_count
					FROM credit_not
					WHERE sno = '$credit_not_id'
					AND YEAR(p_date)='$year'
					AND company = '".$_SESSION['company']."'
					GROUP BY MONTH(p_date)";
					$reportRowCount = incentiveReportMonthRowCount($conn, $qry_cn_dt, $month);
					for ($reportRow = 0; $reportRow < $reportRowCount; $reportRow++) {

						$creditnote_total_indirect_team += $amount;
						$indirect_credit_note_totals[$monthKey] += $amount;
						 
						// $month = date('m', strtotime($row_cn_dt['p_date']));
						
						// if(isset($credit_months[$month])){
							// $credit_months[$month] += $amount;
						// }
					}
					
					
				}
			//==================Credit Note of indirect Team END====================//
        }

        $qry_emp_exp_team = "
        SELECT SUM(pp.amt) AS total
        FROM purchase_pre pp
        INNER JOIN purchase p
            ON pp.maxid = p.maxid
        INNER JOIN support_tktdetails s
            ON pp.ticket_id = CASE
                                WHEN s.sub_ticket = ' A'
                                THEN CONCAT(s.tkt_id,'A')
                                WHEN s.sub_ticket IS NULL
                                OR s.sub_ticket = ''
                                THEN s.tkt_id
                                ELSE s.sub_ticket
                              END
        WHERE s.add_by = '".$user_sno."'
        AND DATE(s.date) >= '$dateOfJoining'
        AND pp.acc_n = 'Commissions and fees'
        AND MONTH(p.p_date) = '$month'
        AND YEAR(p.p_date) = '$year'";

        $result_emp_exp_team = mysqli_query(
            $conn,
            $qry_emp_exp_team
        );

        $row_emp_exp_team = mysqli_fetch_assoc(
            $result_emp_exp_team
        );

        $expense = $row_emp_exp_team['total'] ?: 0;

        $net_sales = $sales - $expense;

        $month_index = ($i<=12) ? ($i-3) : ($i-3);

        $employee_sales[$user_sno]['months'][$month_index]
            = $net_sales;
			
		$employee_final_payment[$user_sno]['months'][$month_index]
            = $final_total_indirect_team;
			
			
		$employee_credit_note[$user_sno]['months'][$month_index]
            = $creditnote_total_indirect_team;
			
			
    }
}
}
?>

<?php

$column_totals = array_fill(1,12,0);
$grand_total = 0;

$column_final_payment_totals = array_fill(1,12,0);
$final_payment_grand_total = 0;

foreach($employee_sales as $emp)
{
    $row_total = 0;
?>

<!-- NORMAL SALES ROW -->
<tr style="background:#e6fffa;">

    <td>
        <?php echo display_usernamebyuserid($emp['userid']); ?>
    </td>

    <?php
    for($m=1; $m<=12; $m++)
    {
        $value = isset($emp['months'][$m])
               ? $emp['months'][$m]
               : 0;

        $row_total += $value;
        $column_totals[$m] += $value;
    ?>

        <td>
            <?php echo number_format($value,2); ?>
        </td>

    <?php
    }
    ?>

    <td>
        <strong><?php echo number_format($row_total,2); ?></strong>
    </td>

</tr>

<?php
$grand_total += $row_total;
?>


<!-- FINAL PAYMENT ROW -->
<tr style="background: #cb8819;color:#fff;">

    <td>
        Final Payment of 
        <?php echo display_usernamebyuserid($emp['userid']); ?>
    </td>

    <?php
    $final_payment_row_total = 0;

    for($m=1; $m<=12; $m++)
    {
        $final_payment_value = 0;

        if(isset($employee_final_payment[$emp['user_sno']]['months'][$m]))
        {
            $final_payment_value =
                $employee_final_payment[$emp['user_sno']]['months'][$m];
        }

        $final_payment_row_total += $final_payment_value;
        $column_final_payment_totals[$m] += $final_payment_value;
    ?>

        <td>
            <?php echo number_format($final_payment_value,2); ?>
        </td>

    <?php
    }
    ?>

    <td>
        <strong>
            <?php echo number_format($final_payment_row_total,2); ?>
        </strong>
    </td>

</tr> 


<!-- 
<tr style="background:yellow;color:#000;">

    <td>
        Refund of 
        <?php echo display_usernamebyuserid($emp['userid']); ?>
    </td>

    <?php
    $credit_note_row_total = 0;

    for($m=1; $m<=12; $m++)
    {
        $credit_note_value = 0;

        if(isset($employee_credit_note[$emp['user_sno']]['months'][$m]))
        {
            $credit_note_value =
                $employee_credit_note[$emp['user_sno']]['months'][$m];
        }

        $credit_note_row_total += $credit_note_value;
        $column_credit_note_totals[$m] += $credit_note_value;
    ?>

        <td>
            <?php echo number_format($credit_note_value,2); ?>
        </td>

    <?php
    }
    ?>

    <td>
        <strong>
            <?php echo number_format($credit_note_row_total,2); ?>
        </strong>
    </td>

</tr>

-->

<?php
	 $credit_note_grand_total += $credit_note_row_total;
    // Sab employees ka grand total
    $final_payment_grand_total += $final_payment_row_total;
}
?>

<tr style="background:#f5f5f5;font-weight:bold;">

    <td>Net Sale of Indirect Team</td>

    <?php
	$apr_sale = 0;
$may_sale = 0;
$jun_sale = 0;
$jul_sale = 0;
$aug_sale = 0;
$sep_sale = 0;
$oct_sale = 0;
$nov_sale = 0;
$dec_sale = 0;
$jan_sale = 0;
$feb_sale = 0;
$mar_sale = 0;
    for($m=1;$m<=12;$m++)
    {
		if($m == 1)  $apr_sale = $column_totals[$m];
    if($m == 2)  $may_sale = $column_totals[$m];
    if($m == 3)  $jun_sale = $column_totals[$m];
    if($m == 4)  $jul_sale = $column_totals[$m];
    if($m == 5)  $aug_sale = $column_totals[$m];
    if($m == 6)  $sep_sale = $column_totals[$m];
    if($m == 7)  $oct_sale = $column_totals[$m];
    if($m == 8)  $nov_sale = $column_totals[$m];
    if($m == 9)  $dec_sale = $column_totals[$m];
    if($m == 10) $jan_sale = $column_totals[$m];
    if($m == 11) $feb_sale = $column_totals[$m];
    if($m == 12) $mar_sale = $column_totals[$m];
	
    ?>
        <td>
            <?php
            echo number_format(
                $column_totals[$m],
                2
            );
            ?>
        </td>
    <?php
    }
    ?>
	


    <td>
        <?php echo number_format($grand_total,2); ?>
    </td>

</tr>

<tr style="background:#fff8dc;font-weight:bold;">

    <td>Total Target of Indirect Team</td>

    <?php
	
	 // echo '<pre>';
// print_r($target_totals);
// echo '</pre>';

    $grand_target = 0;

$apr_target = 0;
$may_target = 0;
$jun_target = 0;
$jul_target = 0;
$aug_target = 0;
$sep_target = 0;
$oct_target = 0;
$nov_target = 0;
$dec_target = 0;
$jan_target = 0;
$feb_target = 0;
$mar_target = 0;
    for($m=1;$m<=12;$m++)
    {
		
		
		$apr_target = isset($target_totals[1]) ? $target_totals[1] : 0;
$may_target = isset($target_totals[2]) ? $target_totals[2] : 0;
$jun_target = isset($target_totals[3]) ? $target_totals[3] : 0;
$jul_target = isset($target_totals[4]) ? $target_totals[4] : 0;
$aug_target = isset($target_totals[5]) ? $target_totals[5] : 0;
$sep_target = isset($target_totals[6]) ? $target_totals[6] : 0;
$oct_target = isset($target_totals[7]) ? $target_totals[7] : 0;
$nov_target = isset($target_totals[8]) ? $target_totals[8] : 0;
$dec_target = isset($target_totals[9]) ? $target_totals[9] : 0;
$jan_target = isset($target_totals[10]) ? $target_totals[10] : 0;
$feb_target = isset($target_totals[11]) ? $target_totals[11] : 0;
$mar_target = isset($target_totals[12]) ? $target_totals[12] : 0;
	
        $grand_target += $target_totals[$m];
    ?>

        <td>
            <?php echo number_format($target_totals[$m],2); ?>
        </td>

    <?php
    }
    ?>
	
		

    <td>
        <?php echo number_format($grand_target,2); ?>
    </td>

</tr>

<!--

<tr style="background:#0b5ed7;color:#fff;">

    <td>
        <strong>Refund Total of Indirect Employees</strong>
    </td>

    <?php
	

 
$indirect_april_credit_note      = 0;
$indirect_may_credit_note        = 0;
$indirect_june_credit_note       = 0;
$indirect_july_credit_note       = 0;
$indirect_august_credit_note     = 0;
$indirect_september_credit_note  = 0;
$indirect_october_credit_note    = 0;
$indirect_november_credit_note   = 0;
$indirect_december_credit_note   = 0;
$indirect_january_credit_note    = 0;
$indirect_february_credit_note   = 0;
$indirect_march_credit_note      = 0;

    for($m=1; $m<=12; $m++)
    {
        $amount = isset($column_credit_note_totals[$m])
                ? $column_credit_note_totals[$m]
                : 0;
				
				 $indirect_credit_note_grand_total += $amount;

    switch($m)
    {
        case 1:
            $indirect_april_credit_note = $amount;
            break;

        case 2:
            $indirect_may_credit_note = $amount;
            break;

        case 3:
            $indirect_june_credit_note = $amount;
            break;

        case 4:
            $indirect_july_credit_note = $amount;
            break;

        case 5:
            $indirect_august_credit_note = $amount;
            break;

        case 6:
            $indirect_september_credit_note = $amount;
            break;

        case 7:
            $indirect_october_credit_note = $amount;
            break;

        case 8:
            $indirect_november_credit_note = $amount;
            break;

        case 9:
            $indirect_december_credit_note = $amount;
            break;

        case 10:
            $indirect_january_credit_note = $amount;
            break;

        case 11:
            $indirect_february_credit_note = $amount;
            break;

        case 12:
            $indirect_march_credit_note = $amount;
            break;
    }
    ?>

		<td>
            <strong>
                <?php echo number_format($amount,2); ?>
            </strong>
        </td>

    <?php
    }
    ?>
 
    <td>
        <strong>
            <?php echo number_format($credit_note_grand_total,2); ?>
        </strong>
    </td>

</tr>

-->

<tr style="background: #cb8819;color:#fff;">

    <td>
        <strong>Final Payment Total of Indirect Employees</strong>
    </td>

    <?php
	


$indirect_april_final_payment      = 0;
$indirect_may_final_payment        = 0;
$indirect_june_final_payment       = 0;
$indirect_july_final_payment       = 0;
$indirect_august_final_payment     = 0;
$indirect_september_final_payment  = 0;
$indirect_october_final_payment    = 0;
$indirect_november_final_payment   = 0;
$indirect_december_final_payment   = 0;
$indirect_january_final_payment    = 0;
$indirect_february_final_payment   = 0;
$indirect_march_final_payment      = 0;

    for($m=1; $m<=12; $m++)
    {
        $amount = isset($column_final_payment_totals[$m])
                ? $column_final_payment_totals[$m]
                : 0;
				
				 $indirect_final_payment_grand_total += $amount;

    switch($m)
    {
        case 1:
            $indirect_april_final_payment = $amount;
            break;

        case 2:
            $indirect_may_final_payment = $amount;
            break;

        case 3:
            $indirect_june_final_payment = $amount;
            break;

        case 4:
            $indirect_july_final_payment = $amount;
            break;

        case 5:
            $indirect_august_final_payment = $amount;
            break;

        case 6:
            $indirect_september_final_payment = $amount;
            break;

        case 7:
            $indirect_october_final_payment = $amount;
            break;

        case 8:
            $indirect_november_final_payment = $amount;
            break;

        case 9:
            $indirect_december_final_payment = $amount;
            break;

        case 10:
            $indirect_january_final_payment = $amount;
            break;

        case 11:
            $indirect_february_final_payment = $amount;
            break;

        case 12:
            $indirect_march_final_payment = $amount;
            break;
    }
    ?>

        <td>
            <strong>
                <?php echo number_format($amount,2); ?>
            </strong>
        </td>

    <?php
    }
    ?>

   <td>
        <strong>
            <?php echo number_format($final_payment_grand_total,2); ?>
        </strong>
    </td>

</tr>


<tr style="background:#1e3a8a;color:#fff;font-weight:bold;">
    <td><b>Grand Net Sale of Team</b></td>

<td><?php echo number_format($apr_sale + $apr_team_total_sale, 2); ?></td>
<td><?php echo number_format($may_sale + $may_team_total_sale, 2); ?></td>
<td><?php echo number_format($jun_sale + $jun_team_total_sale, 2); ?></td>
<td><?php echo number_format($jul_sale + $jul_team_total_sale, 2); ?></td>
<td><?php echo number_format($aug_sale + $aug_team_total_sale, 2); ?></td>
<td><?php echo number_format($sep_sale + $sep_team_total_sale, 2); ?></td>
<td><?php echo number_format($oct_sale + $oct_team_total_sale, 2); ?></td>
<td><?php echo number_format($nov_sale + $nov_team_total_sale, 2); ?></td>
<td><?php echo number_format($dec_sale + $dec_team_total_sale, 2); ?></td>
<td><?php echo number_format($jan_sale + $jan_team_total_sale, 2); ?></td>
<td><?php echo number_format($feb_sale + $feb_team_total_sale, 2); ?></td>
<td><?php echo number_format($mar_sale + $mar_team_total_sale, 2); ?></td>

    <td>
<?php
echo number_format(
    ($apr_sale + $apr_team_total_sale) +
    ($may_sale + $may_team_total_sale) +
    ($jun_sale + $jun_team_total_sale) +
    ($jul_sale + $jul_team_total_sale) +
    ($aug_sale + $aug_team_total_sale) +
    ($sep_sale + $sep_team_total_sale) +
    ($oct_sale + $oct_team_total_sale) +
    ($nov_sale + $nov_team_total_sale) +
    ($dec_sale + $dec_team_total_sale) +
    ($jan_sale + $jan_team_total_sale) +
    ($feb_sale + $feb_team_total_sale) +
    ($mar_sale + $mar_team_total_sale),
    2
);
?>
</td>
</tr>




<tr style="background:#6f42c1;color:#fff;font-weight:bold;">
    <td><b>Grand Target of Team</b></td>

<td><?php echo number_format($apr_target + $final_total_target_apr, 2); ?></td>
<td><?php echo number_format($may_target + $final_total_target_may, 2); ?></td>
<td><?php echo number_format($jun_target + $final_total_target_jun, 2); ?></td>
<td><?php echo number_format($jul_target + $final_total_target_jul, 2); ?></td>
<td><?php echo number_format($aug_target + $final_total_target_aug, 2); ?></td>
<td><?php echo number_format($sep_target + $final_total_target_sep, 2); ?></td>
<td><?php echo number_format($oct_target + $final_total_target_oct, 2); ?></td>
<td><?php echo number_format($nov_target + $final_total_target_nov, 2); ?></td>
<td><?php echo number_format($dec_target + $final_total_target_dec, 2); ?></td>
<td><?php echo number_format($jan_target + $final_total_target_jan, 2); ?></td>
<td><?php echo number_format($feb_target + $final_total_target_feb, 2); ?></td>
<td><?php echo number_format($mar_target + $final_total_target_mar, 2); ?></td>

    <td>
<?php
echo number_format(
    ($apr_target + $final_total_target_apr) +
    ($may_target + $final_total_target_may) +
    ($jun_target + $final_total_target_jun) +
    ($jul_target + $final_total_target_jul) +
    ($aug_target + $final_total_target_aug) +
    ($sep_target + $final_total_target_sep) +
    ($oct_target + $final_total_target_oct) +
    ($nov_target + $final_total_target_nov) +
    ($dec_target + $final_total_target_dec) +
    ($jan_target + $final_total_target_jan) +
    ($feb_target + $final_total_target_feb) +
    ($mar_target + $final_total_target_mar),
    2
);
?>
</td>
</tr>


<?php 
 $team_target_achieve_april =  $apr_target + $final_total_target_apr;
 $team_target_achieve_may =  $may_target + $final_total_target_may;
 $team_target_achieve_june =  $jun_target + $final_total_target_jun;
 $team_target_achieve_july =  $jul_target + $final_total_target_jul;
 $team_target_achieve_august =  $aug_target + $final_total_target_aug;
 $team_target_achieve_september =  $sep_target + $final_total_target_sep;
 $team_target_achieve_october =  $oct_target + $final_total_target_oct;
 $team_target_achieve_november =  $nov_target + $final_total_target_nov;
 $team_target_achieve_december =  $dec_target + $final_total_target_dec;
 $team_target_achieve_january =  $jan_target + $final_total_target_jan;
 $team_target_achieve_february =  $feb_target + $final_total_target_feb;
 $team_target_achieve_march =  $mar_target + $final_total_target_mar;
 
 //sales achive total 
		 $team_sale_achieve_april =  $apr_sale + $apr_team_total_sale;
		 $team_sale_achieve_may =  	$may_sale + $may_team_total_sale;
		 $team_sale_achieve_june =  $jun_sale + $jun_team_total_sale;
		 $team_sale_achieve_july =  $jul_sale + $jul_team_total_sale;
		 $team_sale_achieve_august =  $aug_sale + $aug_team_total_sale;
		 $team_sale_achieve_september =  $sep_sale + $sep_team_total_sale;
		 $team_sale_achieve_october =  $oct_sale + $oct_team_total_sale;
		 $team_sale_achieve_november =  $nov_sale + $nov_team_total_sale;
		 $team_sale_achieve_december =  $dec_sale + $dec_team_total_sale;
		 $team_sale_achieve_january =  $jan_sale + $jan_team_total_sale;
		 $team_sale_achieve_february =  $feb_sale + $feb_team_total_sale;
		 $team_sale_achieve_march =  $mar_sale + $mar_team_total_sale;
		 
		 
		 $apr_percentage = ($team_target_achieve_april > 0)
    ? (($team_sale_achieve_april / $team_target_achieve_april) * 100)
    : 0;

$may_percentage = ($team_target_achieve_may > 0)
    ? (($team_sale_achieve_may / $team_target_achieve_may) * 100)
    : 0;

$jun_percentage = ($team_target_achieve_june > 0)
    ? (($team_sale_achieve_june / $team_target_achieve_june) * 100)
    : 0;

$jul_percentage = ($team_target_achieve_july > 0)
    ? (($team_sale_achieve_july / $team_target_achieve_july) * 100)
    : 0;

$aug_percentage = ($team_target_achieve_august > 0)
    ? (($team_sale_achieve_august / $team_target_achieve_august) * 100)
    : 0;

$sep_percentage = ($team_target_achieve_september > 0)
    ? (($team_sale_achieve_september / $team_target_achieve_september) * 100)
    : 0;

$oct_percentage = ($team_target_achieve_october > 0)
    ? (($team_sale_achieve_october / $team_target_achieve_october) * 100)
    : 0;

$nov_percentage = ($team_target_achieve_november > 0)
    ? (($team_sale_achieve_november / $team_target_achieve_november) * 100)
    : 0;

$dec_percentage = ($team_target_achieve_december > 0)
    ? (($team_sale_achieve_december / $team_target_achieve_december) * 100)
    : 0;

$jan_percentage = ($team_target_achieve_january > 0)
    ? (($team_sale_achieve_january / $team_target_achieve_january) * 100)
    : 0;

$feb_percentage = ($team_target_achieve_february > 0)
    ? (($team_sale_achieve_february / $team_target_achieve_february) * 100)
    : 0;

$mar_percentage = ($team_target_achieve_march > 0)
    ? (($team_sale_achieve_march / $team_target_achieve_march) * 100)
    : 0;
?>

<tr style="background:#20c997;color:#fff;font-weight:bold;">
<td><b>Grand Net(%) Achievement of Team</b></td>
<td><?php echo number_format($apr_percentage,2).'%';?></td>
<td><?php echo number_format($may_percentage,2).'%';?></td>
<td><?php echo number_format($jun_percentage,2).'%';?></td>
<td><?php echo number_format($jul_percentage,2).'%';?></td>
<td><?php echo number_format($aug_percentage,2).'%';?></td>
<td><?php echo number_format($sep_percentage,2).'%';?></td>
<td><?php echo number_format($oct_percentage,2).'%';?></td>
<td><?php echo number_format($nov_percentage,2).'%';?></td>
<td><?php echo number_format($dec_percentage,2).'%';?></td>
<td><?php echo number_format($jan_percentage,2).'%';?></td>
<td><?php echo number_format($feb_percentage,2).'%';?></td>
<td><?php echo number_format($mar_percentage,2).'%';?></td>
</tr>


<?php 
$grand_sale_apr1 = $apr_sale + $apr_team_total_sale + $net_sale_april;
$grand_sale_may1 = $may_sale + $may_team_total_sale + $net_sale_may;
$grand_sale_jun1 = $jun_sale + $jun_team_total_sale + $net_sale_june;
$grand_sale_jul1 = $jul_sale + $jul_team_total_sale + $net_sale_july;
$grand_sale_aug1 = $aug_sale + $aug_team_total_sale + $net_sale_august;
$grand_sale_sep1 = $sep_sale + $sep_team_total_sale + $net_sale_september;
$grand_sale_oct1 = $oct_sale + $oct_team_total_sale + $net_sale_october;
$grand_sale_nov1 = $nov_sale + $nov_team_total_sale + $net_sale_november;
$grand_sale_dec1 = $dec_sale + $dec_team_total_sale + $net_sale_december;
$grand_sale_jan1 = $jan_sale + $jan_team_total_sale + $net_sale_january;
$grand_sale_feb1 = $feb_sale + $feb_team_total_sale + $net_sale_february;
$grand_sale_mar1 = $mar_sale + $mar_team_total_sale + $net_sale_march;
?>
<tr style="background:#fbbf24;color:#000;font-weight:bold;font-size:14px;">
    <td><b>Grand Net Sale Including Leader</b></td>
<td><?php echo number_format($apr_sale + $apr_team_total_sale + $net_sale_april, 2); ?></td>
<td><?php echo number_format($may_sale + $may_team_total_sale + $net_sale_may, 2); ?></td>
<td><?php echo number_format($jun_sale + $jun_team_total_sale + $net_sale_june, 2); ?></td>
<td><?php echo number_format($jul_sale + $jul_team_total_sale + $net_sale_july, 2); ?></td>
<td><?php echo number_format($aug_sale + $aug_team_total_sale + $net_sale_august, 2); ?></td>
<td><?php echo number_format($sep_sale + $sep_team_total_sale + $net_sale_september, 2); ?></td>
<td><?php echo number_format($oct_sale + $oct_team_total_sale + $net_sale_october, 2); ?></td>
<td><?php echo number_format($nov_sale + $nov_team_total_sale + $net_sale_november, 2); ?></td>
<td><?php echo number_format($dec_sale + $dec_team_total_sale + $net_sale_december, 2); ?></td>
<td><?php echo number_format($jan_sale + $jan_team_total_sale + $net_sale_january, 2); ?></td>
<td><?php echo number_format($feb_sale + $feb_team_total_sale + $net_sale_february, 2); ?></td>
<td><?php echo number_format($mar_sale + $mar_team_total_sale + $net_sale_march, 2); ?></td>

    <td>
<?php
echo number_format(
    ($apr_sale + $apr_team_total_sale) +
    ($may_sale + $may_team_total_sale) +
    ($jun_sale + $jun_team_total_sale) +
    ($jul_sale + $jul_team_total_sale) +
    ($aug_sale + $aug_team_total_sale) +
    ($sep_sale + $sep_team_total_sale) +
    ($oct_sale + $oct_team_total_sale) +
    ($nov_sale + $nov_team_total_sale) +
    ($dec_sale + $dec_team_total_sale) +
    ($jan_sale + $jan_team_total_sale) +
    ($feb_sale + $feb_team_total_sale) +
    ($mar_sale + $mar_team_total_sale + $tot_month_sale),
    2
);
?>
</td>
</tr>

<?php 
$grand_target_apr1 = $apr_target + $final_total_target_apr + $row_target['april'];
$grand_target_may1 = $may_target + $final_total_target_may + $row_target['may'];
$grand_target_jun1 = $jun_target + $final_total_target_jun + $row_target['june'];
$grand_target_jul1 = $jul_target + $final_total_target_jul + $row_target['july'];
$grand_target_aug1 = $aug_target + $final_total_target_aug + $row_target['august'];
$grand_target_sep1 = $sep_target + $final_total_target_sep + $row_target['september'];
$grand_target_oct1 = $oct_target + $final_total_target_oct + $row_target['october'];
$grand_target_nov1 = $nov_target + $final_total_target_nov + $row_target['november'];
$grand_target_dec1 = $dec_target + $final_total_target_dec + $row_target['december'];
$grand_target_jan1 = $jan_target + $final_total_target_jan + $row_target['january'];
$grand_target_feb1 = $feb_target + $final_total_target_feb + $row_target['february'];
$grand_target_mar1 = $mar_target + $final_total_target_mar + $row_target['march'];
?>
<tr style="background:#2563eb;color:#fff;font-weight:bold;">
    <td><b>Grand Target Including Leader</b></td>
<td><?php echo number_format($apr_target + $final_total_target_apr + $row_target['april'], 2); ?></td>
<td><?php echo number_format($may_target + $final_total_target_may + $row_target['may'], 2); ?></td>
<td><?php echo number_format($jun_target + $final_total_target_jun + $row_target['june'], 2); ?></td>
<td><?php echo number_format($jul_target + $final_total_target_jul + $row_target['july'], 2); ?></td>
<td><?php echo number_format($aug_target + $final_total_target_aug + $row_target['august'], 2); ?></td>
<td><?php echo number_format($sep_target + $final_total_target_sep + $row_target['september'], 2); ?></td>
<td><?php echo number_format($oct_target + $final_total_target_oct + $row_target['october'], 2); ?></td>
<td><?php echo number_format($nov_target + $final_total_target_nov + $row_target['november'], 2); ?></td>
<td><?php echo number_format($dec_target + $final_total_target_dec + $row_target['december'], 2); ?></td>
<td><?php echo number_format($jan_target + $final_total_target_jan + $row_target['january'], 2); ?></td>
<td><?php echo number_format($feb_target + $final_total_target_feb + $row_target['february'], 2); ?></td>
<td><?php echo number_format($mar_target + $final_total_target_mar + $row_target['march'], 2); ?></td>
    <td>
<?php
echo number_format(
    ($apr_target + $final_total_target_apr + $row_target['april']) +
    ($may_target + $final_total_target_may + $row_target['may']) +
    ($jun_target + $final_total_target_jun + $row_target['june']) +
    ($jul_target + $final_total_target_jul + $row_target['july']) +
    ($aug_target + $final_total_target_aug + $row_target['august']) +
    ($sep_target + $final_total_target_sep + $row_target['september']) +
    ($oct_target + $final_total_target_oct + $row_target['october']) +
    ($nov_target + $final_total_target_nov + $row_target['november']) +
    ($dec_target + $final_total_target_dec + $row_target['december']) +
    ($jan_target + $final_total_target_jan + $row_target['january']) +
    ($feb_target + $final_total_target_feb + $row_target['february']) +
    ($mar_target + $final_total_target_mar + $row_target['march']),
    2
);
?>
</td>
</tr>


<?php 

$achieved_apr1 = ($grand_target_apr1 > 0) ? (($grand_sale_apr1 / $grand_target_apr1) * 100) : 0;
$achieved_may1 = ($grand_target_may1 > 0) ? (($grand_sale_may1 / $grand_target_may1) * 100) : 0;
$achieved_jun1 = ($grand_target_jun1 > 0) ? (($grand_sale_jun1 / $grand_target_jun1) * 100) : 0;
$achieved_jul1 = ($grand_target_jul1 > 0) ? (($grand_sale_jul1 / $grand_target_jul1) * 100) : 0;
$achieved_aug1 = ($grand_target_aug1 > 0) ? (($grand_sale_aug1 / $grand_target_aug1) * 100) : 0;
$achieved_sep1 = ($grand_target_sep1 > 0) ? (($grand_sale_sep1 / $grand_target_sep1) * 100) : 0;
$achieved_oct1 = ($grand_target_oct1 > 0) ? (($grand_sale_oct1 / $grand_target_oct1) * 100) : 0;
$achieved_nov1 = ($grand_target_nov1 > 0) ? (($grand_sale_nov1 / $grand_target_nov1) * 100) : 0;
$achieved_dec1 = ($grand_target_dec1 > 0) ? (($grand_sale_dec1 / $grand_target_dec1) * 100) : 0;
$achieved_jan1 = ($grand_target_jan1 > 0) ? (($grand_sale_jan1 / $grand_target_jan1) * 100) : 0;
$achieved_feb1 = ($grand_target_feb1 > 0) ? (($grand_sale_feb1 / $grand_target_feb1) * 100) : 0;
$achieved_mar1 = ($grand_target_mar1 > 0) ? (($grand_sale_mar1 / $grand_target_mar1) * 100) : 0;
?>

<tr style="background:#f59e0b;color:#000;font-weight:bold;">
    <td><b>Grand Acheived Including Leader</b></td>
<td><?php echo number_format($achieved_apr1, 2).'%'; ?></td>
<td><?php echo number_format($achieved_may1, 2).'%'; ?></td>
<td><?php echo number_format($achieved_jun1, 2).'%'; ?></td>
<td><?php echo number_format($achieved_jul1, 2).'%'; ?></td>
<td><?php echo number_format($achieved_aug1, 2).'%'; ?></td>
<td><?php echo number_format($achieved_sep1, 2).'%'; ?></td>
<td><?php echo number_format($achieved_oct1, 2).'%'; ?></td>
<td><?php echo number_format($achieved_nov1, 2).'%'; ?></td>
<td><?php echo number_format($achieved_dec1, 2).'%'; ?></td>
<td><?php echo number_format($achieved_jan1, 2).'%'; ?></td>
<td><?php echo number_format($achieved_feb1, 2).'%'; ?></td>
<td><?php echo number_format($achieved_mar1, 2).'%'; ?></td>

    <td>
	--
</td>
</tr>



<?php 
$grandSalesArr = array(
    '04' => ($apr_sale + $apr_team_total_sale),
    '05' => ($may_sale + $may_team_total_sale),
    '06' => ($jun_sale + $jun_team_total_sale),
    '07' => ($jul_sale + $jul_team_total_sale),
    '08' => ($aug_sale + $aug_team_total_sale),
    '09' => ($sep_sale + $sep_team_total_sale),
    '10' => ($oct_sale + $oct_team_total_sale),
    '11' => ($nov_sale + $nov_team_total_sale),
    '12' => ($dec_sale + $dec_team_total_sale),
    '01' => ($jan_sale + $jan_team_total_sale),
    '02' => ($feb_sale + $feb_team_total_sale),
    '03' => ($mar_sale + $mar_team_total_sale)
);
$grandTargetArr = array(
    '04' => ($apr_target + $final_total_target_apr),
    '05' => ($may_target + $final_total_target_may),
    '06' => ($jun_target + $final_total_target_jun),
    '07' => ($jul_target + $final_total_target_jul),
    '08' => ($aug_target + $final_total_target_aug),
    '09' => ($sep_target + $final_total_target_sep),
    '10' => ($oct_target + $final_total_target_oct),
    '11' => ($nov_target + $final_total_target_nov),
    '12' => ($dec_target + $final_total_target_dec),
    '01' => ($jan_target + $final_total_target_jan),
    '02' => ($feb_target + $final_total_target_feb),
    '03' => ($mar_target + $final_total_target_mar)
);

$achievedPercentArr = array(
    '04' => $achieved_apr1,
    '05' => $achieved_may1,
    '06' => $achieved_jun1,
    '07' => $achieved_jul1,
    '08' => $achieved_aug1,
    '09' => $achieved_sep1,
    '10' => $achieved_oct1,
    '11' => $achieved_nov1,
    '12' => $achieved_dec1,
    '01' => $achieved_jan1,
    '02' => $achieved_feb1,
    '03' => $achieved_mar1
);

?>

<tr style="background:#000;color:#fff;">
    <td>
        <b>Total Incentive of Team</b>
    </td>
    <?php
    $grandIncentive = 0;
    foreach($monthMap as $mKey => $mName){
        /* ==========================
           MONTH FORMAT
        ========================== */

        $monthFormatted = str_pad(
            $mKey,
            2,
            '0',
            STR_PAD_LEFT
        );


        /* ==========================
           TEAM SALES
        ========================== */

        // $teamSales = isset(
            // $monthly_total_net_sales[$monthFormatted]
        // )
        // ? $monthly_total_net_sales[$monthFormatted]
        // : 0;
		
		$teamSales = isset($grandSalesArr[$monthFormatted])
    ? $grandSalesArr[$monthFormatted]
    : 0;


        /* ==========================
           LEADER SALES
        ========================== */

        $leaderSales = isset(
            $leader_net_sales[$monthFormatted]
        )
        ? $leader_net_sales[$monthFormatted]
        : 0;


        /* ==========================
           TOTAL SALES
        ========================== */

        // $totalSales =
            // $teamSales + $leaderSales;
			
			  $totalSales =
           $teamSales;


        /* ==========================
           TARGET
        ========================== */

        // $target = isset(
            // $targetArr[$monthFormatted]
        // )
        // ? $targetArr[$monthFormatted]
        // : 0;
		
		$target = isset($grandTargetArr[$monthFormatted])
    ? $grandTargetArr[$monthFormatted]
    : 0;

		// echo "<br>";
		// echo $target;


        /* ==========================
           REMOVE COMMA
        ========================== */

        $totalSales = str_replace(
            ',',
            '',
            $totalSales
        );

        $target = str_replace(
            ',',
            '',
            $target
        );


        /* ==========================
           CONVERT FLOAT
        ========================== */

        $totalSales = (float)$totalSales;

        $target = (float)$target;
		 // echo "<br>";
		// echo $totalSales;
		
		 // echo "<br>";
		// echo $target;


        /* ==========================
           INCENTIVE PERCENT
        ========================== */

        // if($totalSales >= $target){

            // $percent = isset(
                // $inc_above[$monthFormatted]
            // )
            // ? $inc_above[$monthFormatted]
            // : 0;

        // } else {

            // $percent = isset(
                // $inc_below[$monthFormatted]
            // )
            // ? $inc_below[$monthFormatted]
            // : 0;
        // }
		
		
	// $achievement = ($target > 0)
    // ? (($totalSales / $target) * 100)
    // : 0;
	
	$achievement = isset($achievedPercentArr[$monthFormatted])
    ? (float)$achievedPercentArr[$monthFormatted]
    : 0;
	
	 // echo "<br>";
		// echo $achievement;
	// echo "<pre>";
// print_r($inc_slabs[$monthFormatted]);
// echo "</pre>";

$percent = 0;

if($achievement > 100)
{
    $percent = isset($inc_above[$monthFormatted])
        ? $inc_above[$monthFormatted]
        : 0;
}
else
{
    if(
        isset($inc_slabs[$monthFormatted]) &&
        is_array($inc_slabs[$monthFormatted])
    )
    {
        foreach($inc_slabs[$monthFormatted] as $slab)
        {
            if(
                $achievement >= $slab['from'] &&
                $achievement <= $slab['to']
            )
            {
                $percent = $slab['percent'];
                break;
            }
        }
    }
}
// echo "<br>";
// echo $percent;


        /* ==========================
           EMPTY CHECK
        ========================== */

        if(
            $percent == ''
            ||
            $percent == NULL
        ){
            $percent = 0;
        }


        $percent = (float)$percent;


        /* ==========================
           INCENTIVE
        ========================== */

        $incentive =
            ($totalSales * $percent) / 100;
			
			
			    $monthly_incentive_total[$monthFormatted]
            = $incentive;
			
			
		//echo $totalSales;


        /* ==========================
           GRAND TOTAL
        ========================== */

        $grandIncentive += $incentive;


        /* ==========================
           PRINT TD
        ========================== */

        echo "
        <td>
            <b>".number_format($incentive,2)."</b>
        </td>
        ";
    }

    ?>

    <td>
        <b>
            <?php
            echo number_format(
                $grandIncentive,
                2
            );
            ?>
        </b>
    </td>

</tr>


 
  <tr>
<td><b>Final Incentive Amt</b></td>
<td><b><?= number_format($final_incentive_monthly['04'] + $monthly_incentive_total['04'],2);?></b></td>
<td><b><?= number_format($final_incentive_monthly['05'] + $monthly_incentive_total['05'],2);?></b></td>
<td><b><?= number_format($final_incentive_monthly['06'] + $monthly_incentive_total['06'],2);?></b></td>
<td><b><?= number_format($final_incentive_monthly['07'] + $monthly_incentive_total['07'],2);?></b></td>
<td><b><?= number_format($final_incentive_monthly['08'] + $monthly_incentive_total['08'],2);?></b></td>
<td><b><?= number_format($final_incentive_monthly['09'] + $monthly_incentive_total['09'],2);?></b></td>
<td><b><?= number_format($final_incentive_monthly['10'] + $monthly_incentive_total['10'],2);?></b></td>
<td><b><?= number_format($final_incentive_monthly['11'] + $monthly_incentive_total['11'],2);?></b></td>
<td><b><?= number_format($final_incentive_monthly['12'] + $monthly_incentive_total['12'],2);?></b></td>
<td><b><?= number_format($final_incentive_monthly['01'] + $monthly_incentive_total['01'],2);?></b></td>
<td><b><?= number_format($final_incentive_monthly['02'] + $monthly_incentive_total['02'],2);?></b></td>
<td><b><?= number_format($final_incentive_monthly['03'] + $monthly_incentive_total['03'],2);?></b></td>
</tr>

 
 
 
<?php 
if($_GET['select_order_by'] == '824'){
?>




<?php

/* =========================================================
   MONTH ORDER
========================================================= */

$monthOrder = array(
    '04' => 'Apr',
    '05' => 'May',
    '06' => 'Jun',
    '07' => 'Jul',
    '08' => 'Aug',
    '09' => 'Sep',
    '10' => 'Oct',
    '11' => 'Nov',
    '12' => 'Dec',
    '01' => 'Jan',
    '02' => 'Feb',
    '03' => 'Mar'
);


$manager_sno = (int) $_GET['select_order_by'];
$outside_final_payment = array();
$outside_final_payment_totals = array_fill_keys(array_keys($monthOrder), 0);

$outsideCompanyId = (int) $_SESSION['company_id'];
$outsideCompany = mysqli_real_escape_string($conn, $_SESSION['company']);
$outsideJoiningDate = mysqli_real_escape_string($conn, $date_of_joining);
$outsideFiscalYear = (int) $currentYears;
$outsideNextYear = (int) $nextYears;
$outsideSalesStart = sprintf('%04d-04-01', $outsideFiscalYear);
$outsideSalesEnd = sprintf('%04d-04-01', $outsideNextYear);

// Keep the same ordered employee rows for every month.
$outsideEmployeeRows = array();
$outsideEmployeesResult = mysqli_query($conn, "
    SELECT u.sno, u.userid, u.display_username
    FROM user u
    INNER JOIN employee e ON e.eid = u.userid
    WHERE u.company_id = '$outsideCompanyId'
      AND e.company = '$outsideCompany'
      AND e.status = 'Resigned'
      AND e.join_date >= '$outsideJoiningDate'
    ORDER BY u.display_username ASC
");

if (!$outsideEmployeesResult) {
    die(mysqli_error($conn));
}
while ($outsideEmployeeRow = mysqli_fetch_assoc($outsideEmployeesResult)) {
    $outsideEmployeeRows[] = $outsideEmployeeRow;
}
mysqli_free_result($outsideEmployeesResult);

$outsideRowsByMonth = array();
$outsideEligibleUsers = array();

if ($outsideEmployeeRows) {
    // Load the reporting hierarchy once, then walk it in memory per month.
    $outsideChildrenByMonth = array();
    $outsideHierarchyResult = mysqli_query($conn, "
        SELECT tm.month, tm.reporting_manager, u.sno
        FROM team_management tm
        LEFT JOIN user u ON u.userid = tm.userid
        WHERE (tm.year = '$outsideFiscalYear' AND tm.month IN ('4','5','6','7','8','9','10','11','12'))
           OR (tm.year = '$outsideNextYear' AND tm.month IN ('1','2','3'))
    ");

    if (!$outsideHierarchyResult) {
        die(mysqli_error($conn));
    }

    while ($outsideHierarchyRow = mysqli_fetch_assoc($outsideHierarchyResult)) {
        $outsideMonth = (int) $outsideHierarchyRow['month'];
        $outsideParent = (string) $outsideHierarchyRow['reporting_manager'];
        $outsideChild = (string) $outsideHierarchyRow['sno'];
        $outsideChildrenByMonth[$outsideMonth][$outsideParent][] = $outsideChild;
    }
    mysqli_free_result($outsideHierarchyResult);

    foreach ($monthOrder as $monthKey => $monthName) {
        $outsideMonth = (int) $monthKey;
        $outsidePending = array($manager_sno);
        $outsideVisited = array();

        while ($outsidePending) {
            $outsideMember = array_pop($outsidePending);
            if (isset($outsideVisited[$outsideMember])) {
                continue;
            }

            $outsideVisited[$outsideMember] = true;
            if (isset($outsideChildrenByMonth[$outsideMonth][$outsideMember])) {
                foreach ($outsideChildrenByMonth[$outsideMonth][$outsideMember] as $outsideChild) {
                    $outsidePending[] = $outsideChild;
                }
            }
        }

        foreach ($outsideEmployeeRows as $outsideEmployeeRow) {
            $outsideUserSno = (int) $outsideEmployeeRow['sno'];
            if (isset($outsideVisited[$outsideUserSno])) {
                continue;
            }

            $outsideRowsByMonth[$monthKey][] = $outsideEmployeeRow;
            $outsideEligibleUsers[$outsideUserSno] = $outsideUserSno;
        }
    }
    unset($outsideChildrenByMonth, $outsideEmployeeRows);
}

// Retain every ticket occurrence per employee while looking up each sales key once.
$outsideLookupIdByTicket = array();
$outsideTicketKeys = array();
$outsideLookupIdsByUser = array();

foreach (array_chunk($outsideEligibleUsers, 500) as $outsideUserBatch) {
    $outsideUserList = "'" . implode("','", $outsideUserBatch) . "'";
    $outsideTicketsResult = mysqli_query($conn, "
        SELECT add_by, tkt_id, sub_ticket
        FROM support_tktdetails
        WHERE company_id = '$outsideCompanyId'
          AND add_by IN ($outsideUserList)
          AND DATE(date) >= '$outsideJoiningDate'
    ");

    if (!$outsideTicketsResult) {
        die(mysqli_error($conn));
    }

    while ($outsideTicketRow = mysqli_fetch_assoc($outsideTicketsResult)) {
        if (empty($outsideTicketRow['sub_ticket'])) {
            $outsideTicketId = trim($outsideTicketRow['tkt_id']);
        } elseif ($outsideTicketRow['sub_ticket'] == ' A') {
            $outsideTicketId = trim($outsideTicketRow['tkt_id'] . $outsideTicketRow['sub_ticket']);
        } else {
            $outsideTicketId = trim($outsideTicketRow['sub_ticket']);
        }

        if (!isset($outsideLookupIdByTicket[$outsideTicketId])) {
            $outsideLookupIdByTicket[$outsideTicketId] = php8_count($outsideTicketKeys);
            $outsideTicketKeys[] = $outsideTicketId;
        }

        $outsideUserSno = (int) $outsideTicketRow['add_by'];
        $outsideLookupIdsByUser[$outsideUserSno][] = $outsideLookupIdByTicket[$outsideTicketId];
    }
    mysqli_free_result($outsideTicketsResult);
}
unset($outsideLookupIdByTicket);

// Resolve ticket keys with SQL equality, preserving the invoice join's row counts.
$outsideSalesByLookup = array();
$outsideTicketMatch = 'ticket_lookup.ticket_id';

if ($outsideTicketKeys) {
    // Compare text keys with the same collation as sales_pre.ticket_id.
    $outsideColumnResult = mysqli_query($conn, "SHOW FULL COLUMNS FROM sales_pre WHERE Field = 'ticket_id'");
    if (!$outsideColumnResult) {
        die(mysqli_error($conn));
    }

    $outsideColumn = mysqli_fetch_assoc($outsideColumnResult);
    mysqli_free_result($outsideColumnResult);
    if (!empty($outsideColumn['Collation']) &&
        preg_match('/^([a-z0-9]+)_[a-z0-9_]+$/i', $outsideColumn['Collation'], $outsideCollationParts)) {
        $outsideTicketMatch = 'CONVERT(ticket_lookup.ticket_id USING ' . $outsideCollationParts[1]
            . ') COLLATE ' . $outsideColumn['Collation'];
    }
}

foreach (array_chunk($outsideTicketKeys, 250, true) as $outsideTicketBatch) {
    $outsideLookupSelects = array();
    foreach ($outsideTicketBatch as $outsideLookupId => $outsideTicketId) {
        $outsideEscapedTicket = mysqli_real_escape_string($conn, $outsideTicketId);
        $outsideLookupSelects[] = "SELECT $outsideLookupId AS lookup_id, '$outsideEscapedTicket' AS ticket_id";
    }
    $outsideLookupSql = implode("\nUNION ALL\n", $outsideLookupSelects);

    $outsideSalesResult = mysqli_query($conn, "
        SELECT ticket_lookup.lookup_id, MONTH(s.p_date) AS sale_month,
               SUM(sp.rate) AS final_payment_amount
        FROM ($outsideLookupSql) AS ticket_lookup
        INNER JOIN sales_pre sp ON sp.ticket_id = $outsideTicketMatch
        INNER JOIN sales s ON s.maxid = sp.maxid
        INNER JOIN invoice inv ON inv.invoice_no = s.invoice
        WHERE sp.milestone_stage = 'Final Payment'
          AND sp.service = 'Recovery Of Shares'
          AND s.company = '$outsideCompany'
          AND s.p_date >= '$outsideSalesStart'
          AND s.p_date < '$outsideSalesEnd'
        GROUP BY ticket_lookup.lookup_id, MONTH(s.p_date)
    ");

    if (!$outsideSalesResult) {
        die(mysqli_error($conn));
    }

    while ($outsideSaleRow = mysqli_fetch_assoc($outsideSalesResult)) {
        $outsideSalesByLookup[(int) $outsideSaleRow['lookup_id']][(int) $outsideSaleRow['sale_month']]
            = (float) $outsideSaleRow['final_payment_amount'];
    }
    mysqli_free_result($outsideSalesResult);
}
unset($outsideTicketKeys);

foreach ($outsideRowsByMonth as $monthKey => $outsideMonthRows) {
    $outsideMonth = (int) $monthKey;
    $outsideAmountsByUser = array();

    foreach ($outsideMonthRows as $outsideEmployeeRow) {
        $outsideUserSno = (int) $outsideEmployeeRow['sno'];
        if (!isset($outside_final_payment[$outsideUserSno])) {
            $outside_final_payment[$outsideUserSno] = array(
                'name' => $outsideEmployeeRow['display_username'],
                'userid' => $outsideEmployeeRow['userid'],
                'months' => array_fill(1, 12, 0)
            );
        }

        if (!isset($outsideAmountsByUser[$outsideUserSno])) {
            $outsideAmount = 0;
            if (isset($outsideLookupIdsByUser[$outsideUserSno])) {
                foreach ($outsideLookupIdsByUser[$outsideUserSno] as $outsideLookupId) {
                    if (isset($outsideSalesByLookup[$outsideLookupId][$outsideMonth])) {
                        $outsideAmount += $outsideSalesByLookup[$outsideLookupId][$outsideMonth];
                    }
                }
            }
            $outsideAmountsByUser[$outsideUserSno] = $outsideAmount;
        }

        $outside_final_payment[$outsideUserSno]['months'][$outsideMonth] = $outsideAmountsByUser[$outsideUserSno];
        $outside_final_payment_totals[$monthKey] += $outsideAmountsByUser[$outsideUserSno];
    }
}
unset($outsideRowsByMonth, $outsideLookupIdsByUser, $outsideSalesByLookup);


/* =========================================================
   REMOVE EMPLOYEES WHO HAVE ZERO IN ALL MONTHS
========================================================= */

foreach ($outside_final_payment as $user_sno => $employee) {

    $employeeTotal = 0;

    foreach ($employee['months'] as $amount) {

        $employeeTotal += floatval($amount);
    }

    if ($employeeTotal == 0) {

        unset(
            $outside_final_payment[$user_sno]
        );
    }
}

?>


<!-- =======================================================
     EMPLOYEE-WISE DISPLAY
======================================================= -->

<?php

$grandTotal = 0;

foreach (
    $outside_final_payment
    as $user_sno => $employee
) {

    $employeeTotal = 0;

    foreach (
        $monthOrder
        as $monthKey => $monthName
    ) {

        $month = intval($monthKey);

        $amount = isset(
            $employee['months'][$month]
        )
        ? $employee['months'][$month]
        : 0;

        $employeeTotal += floatval($amount);
    }


    $grandTotal += $employeeTotal;

?>

<tr style="background:#fbff69" >

    <!-- Employee Name -->

    <td>
        <?php
        echo htmlspecialchars(
            $employee['name']
        );
        ?>
    </td>


    <!-- User ID -->



    <!-- Month-wise Amount -->

    <?php

    foreach (
        $monthOrder
        as $monthKey => $monthName
    ) {

        $month = intval($monthKey);

        $amount = isset(
            $employee['months'][$month]
        )
        ? $employee['months'][$month]
        : 0;

    ?>

        <td>
            <?php
            echo number_format(
                $amount,
                2
            );
            ?>
        </td>

    <?php

    }

    ?>


    <!-- Employee Total -->

    <td>
        <strong>
            <?php
            echo number_format(
                $employeeTotal,
                2
            );
            ?>
        </strong>
    </td>

</tr>

<?php

}

?>


<!-- =======================================================
     MONTH-WISE TOTAL
======================================================= -->

<tr
    style="
        background:#198754;
        color:#fff;
        font-weight:bold;
    "
>

    <td >

        Final Payment Sales
        <br>

        <small>
            Resigned Employees
        </small>

    </td>


    <?php

    $outside_final_payment_grand_total = 0;


    foreach (
        $monthOrder
        as $monthKey => $monthName
    ) {

        $amount = isset(
            $outside_final_payment_totals[$monthKey]
        )
        ? $outside_final_payment_totals[$monthKey]
        : 0;


        $outside_final_payment_grand_total
            += floatval($amount);

    ?>

        <td>

            <?php
            echo number_format(
                $amount,
                2
            );
            ?>

        </td>

    <?php

    }

    ?>


    <!-- Grand Total -->

    <td>

        <?php

        echo number_format(
            $outside_final_payment_grand_total,
            2
        );

        ?>

    </td>

</tr>

<tr style="background:#e8f5e9;font-weight:bold;">

    <td>
        Final Payment Sales 1%
        <br>
        <small>Resigned Employees</small>
    </td>

    <?php

    $outside_final_payment_1_percent_grand_total = 0;

    foreach ($monthOrder as $monthKey => $monthName) {

        $amount = isset($outside_final_payment_totals[$monthKey])
            ? floatval($outside_final_payment_totals[$monthKey])
            : 0;

        // 1%
        $one_percent = ($amount * 1) / 100;

        // Grand total
        $outside_final_payment_1_percent_grand_total += $one_percent;

    ?>

        <td>
            <?php echo number_format($one_percent, 2); ?>
        </td>

    <?php } ?>

    <td>
        <strong>
            <?php
            echo number_format(
                $outside_final_payment_1_percent_grand_total,
                2
            );
            ?>
        </strong>
    </td>

</tr>



<tr style="background:#198754;color:#fff;">

    <td>
        <strong>Total Final Payment of Team</strong>
    </td>

    <?php
    $total_final_payment_all_team = 0;

    $final_payment_april =
        $direct_april_final_payment +
        $indirect_april_final_payment;

    $final_payment_may =
        $direct_may_final_payment +
        $indirect_may_final_payment;

    $final_payment_june =
        $direct_june_final_payment +
        $indirect_june_final_payment;

    $final_payment_july =
        $direct_july_final_payment +
        $indirect_july_final_payment;

    $final_payment_august =
        $direct_august_final_payment +
        $indirect_august_final_payment;

    $final_payment_september =
        $direct_september_final_payment +
        $indirect_september_final_payment;

    $final_payment_october =
        $direct_october_final_payment +
        $indirect_october_final_payment;

    $final_payment_november =
        $direct_november_final_payment +
        $indirect_november_final_payment;

    $final_payment_december =
        $direct_december_final_payment +
        $indirect_december_final_payment;

    $final_payment_january =
        $direct_january_final_payment +
        $indirect_january_final_payment;

    $final_payment_february =
        $direct_february_final_payment +
        $indirect_february_final_payment;

    $final_payment_march =
        $direct_march_final_payment +
        $indirect_march_final_payment;


    $all_final_payment_months = array(
        $final_payment_april,
        $final_payment_may,
        $final_payment_june,
        $final_payment_july,
        $final_payment_august,
        $final_payment_september,
        $final_payment_october,
        $final_payment_november,
        $final_payment_december,
        $final_payment_january,
        $final_payment_february,
        $final_payment_march
    );

    foreach($all_final_payment_months as $amount)
    {
        $total_final_payment_all_team += $amount;
    ?>
        <td>
            <strong>
                <?php echo number_format($amount, 2); ?>
            </strong>
        </td>
    <?php
    }
    ?>

    <td>
        <strong>
            <?php echo number_format($total_final_payment_all_team, 2); ?>
        </strong>
    </td>

</tr>


<tr style="background:#ffc107;color:#000;">

    <td>
        <strong>1% of Total Final Payment of Team</strong>
    </td>

    <?php

    $final_payment_april_1_percent =
        ($final_payment_april * 1) / 100;

    $final_payment_may_1_percent =
        ($final_payment_may * 1) / 100;

    $final_payment_june_1_percent =
        ($final_payment_june * 1) / 100;

    $final_payment_july_1_percent =
        ($final_payment_july * 1) / 100;

    $final_payment_august_1_percent =
        ($final_payment_august * 1) / 100;

    $final_payment_september_1_percent =
        ($final_payment_september * 1) / 100;

    $final_payment_october_1_percent =
        ($final_payment_october * 1) / 100;

    $final_payment_november_1_percent =
        ($final_payment_november * 1) / 100;

    $final_payment_december_1_percent =
        ($final_payment_december * 1) / 100;

    $final_payment_january_1_percent =
        ($final_payment_january * 1) / 100;

    $final_payment_february_1_percent =
        ($final_payment_february * 1) / 100;

    $final_payment_march_1_percent =
        ($final_payment_march * 1) / 100;


    $total_final_payment_1_percent =
        $final_payment_april_1_percent +
        $final_payment_may_1_percent +
        $final_payment_june_1_percent +
        $final_payment_july_1_percent +
        $final_payment_august_1_percent +
        $final_payment_september_1_percent +
        $final_payment_october_1_percent +
        $final_payment_november_1_percent +
        $final_payment_december_1_percent +
        $final_payment_january_1_percent +
        $final_payment_february_1_percent +
        $final_payment_march_1_percent;

    ?>

    <td>
        <strong><?php echo number_format($final_payment_april_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($final_payment_may_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($final_payment_june_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($final_payment_july_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($final_payment_august_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($final_payment_september_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($final_payment_october_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($final_payment_november_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($final_payment_december_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($final_payment_january_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($final_payment_february_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($final_payment_march_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($total_final_payment_1_percent, 2); ?></strong>
    </td>

</tr>


<?php 

$final_payment_resigned_1_percent_04 =
    ($outside_final_payment_totals['04'] * 1) / 100;

$final_payment_resigned_1_percent_05 =
    ($outside_final_payment_totals['05'] * 1) / 100;

$final_payment_resigned_1_percent_06 =
    ($outside_final_payment_totals['06'] * 1) / 100;

$final_payment_resigned_1_percent_07 =
    ($outside_final_payment_totals['07'] * 1) / 100;

$final_payment_resigned_1_percent_08 =
    ($outside_final_payment_totals['08'] * 1) / 100;

$final_payment_resigned_1_percent_09 =
    ($outside_final_payment_totals['09'] * 1) / 100;

$final_payment_resigned_1_percent_10 =
    ($outside_final_payment_totals['10'] * 1) / 100;

$final_payment_resigned_1_percent_11 =
    ($outside_final_payment_totals['11'] * 1) / 100;

$final_payment_resigned_1_percent_12 =
    ($outside_final_payment_totals['12'] * 1) / 100;

$final_payment_resigned_1_percent_01 =
    ($outside_final_payment_totals['01'] * 1) / 100;

$final_payment_resigned_1_percent_02 =
    ($outside_final_payment_totals['02'] * 1) / 100;

$final_payment_resigned_1_percent_03 =
    ($outside_final_payment_totals['03'] * 1) / 100;

?>

<tr style="background:#dd5435;color:#fff;">

    <td>
        <strong>Total Refund of Team</strong>
    </td>

    <?php
    $total_credit_note_all_team = 0;

    $credit_note_april =
        $direct_april_dt_credit_note +
        $indirect_april_credit_note;

    $credit_note_may =
        $direct_may_dt_credit_note +
        $indirect_may_credit_note;

    $credit_note_june =
        $direct_june_dt_credit_note +
        $indirect_june_credit_note;

    $credit_note_july =
        $direct_july_dt_credit_note +
        $indirect_july_credit_note;

    $credit_note_august =
        $direct_august_dt_credit_note +
        $indirect_august_credit_note;

    $credit_note_september =
        $direct_september_dt_credit_note +
        $indirect_september_credit_note;

    $credit_note_october =
        $direct_october_dt_credit_note +
        $indirect_october_credit_note;

    $credit_note_november =
        $direct_november_dt_credit_note +
        $indirect_november_credit_note;

    $credit_note_december =
        $direct_december_dt_credit_note +
        $indirect_december_credit_note;

    $credit_note_january =
        $direct_january_dt_credit_note +
        $indirect_january_credit_note;

    $credit_note_february =
        $direct_february_dt_credit_note +
        $indirect_february_credit_note;

    $credit_note_march =
        $direct_march_dt_credit_note +
        $indirect_march_credit_note;


    $all_credit_note_months = array(
        $credit_note_april,
        $credit_note_may,
        $credit_note_june,
        $credit_note_july,
        $credit_note_august,
        $credit_note_september,
        $credit_note_october,
        $credit_note_november,
        $credit_note_december,
        $credit_note_january,
        $credit_note_february,
        $credit_note_march
    );

    foreach($all_credit_note_months as $amount)
    {
        $total_credit_note_all_team += $amount;
    ?>
        <td>
            <strong>
                <?php echo number_format($amount, 2); ?>
            </strong>
        </td>
    <?php
    }
    ?>

    <td>
        <strong>
            <?php echo number_format($total_credit_note_all_team, 2); ?>
        </strong>
    </td>

</tr>


<tr style="background:#ffc107;color:#000;">

    <td>
        <strong>1% of Total Refund of Team</strong>
    </td>

    <?php

    $credit_note_april_1_percent =
        ($credit_note_april * 1) / 100;

    $credit_note_may_1_percent =
        ($credit_note_may * 1) / 100;

    $credit_note_june_1_percent =
        ($credit_note_june * 1) / 100;

    $credit_note_july_1_percent =
        ($credit_note_july * 1) / 100;

    $credit_note_august_1_percent =
        ($credit_note_august * 1) / 100;

    $credit_note_september_1_percent =
        ($credit_note_september * 1) / 100;

    $credit_note_october_1_percent =
        ($credit_note_october * 1) / 100;

    $credit_note_november_1_percent =
        ($credit_note_november * 1) / 100;

    $credit_note_december_1_percent =
        ($credit_note_december * 1) / 100;

    $credit_note_january_1_percent =
        ($credit_note_january * 1) / 100;

    $credit_note_february_1_percent =
        ($credit_note_february * 1) / 100;

    $credit_note_march_1_percent =
        ($credit_note_march * 1) / 100;


    $total_credit_note_1_percent =
        $credit_note_april_1_percent +
        $credit_note_may_1_percent +
        $credit_note_june_1_percent +
        $credit_note_july_1_percent +
        $credit_note_august_1_percent +
        $credit_note_september_1_percent +
        $credit_note_october_1_percent +
        $credit_note_november_1_percent +
        $credit_note_december_1_percent +
        $credit_note_january_1_percent +
        $credit_note_february_1_percent +
        $credit_note_march_1_percent;

    ?>

    <td>
        <strong><?php echo number_format($credit_note_april_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($credit_note_may_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($credit_note_june_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($credit_note_july_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($credit_note_august_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($credit_note_september_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($credit_note_october_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($credit_note_november_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($credit_note_december_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($credit_note_january_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($credit_note_february_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($credit_note_march_1_percent, 2); ?></strong>
    </td>

    <td>
        <strong><?php echo number_format($total_credit_note_1_percent, 2); ?></strong>
    </td>

</tr> 
<!--
<tr>
<td><b>Final Incentive Amt</b></td>

<td><b><?= number_format($final_incentive_monthly['04'] + $monthly_incentive_total['04'] + $final_payment_april_1_percent,2);?></b></td>

<td><b><?= number_format($final_incentive_monthly['05'] + $monthly_incentive_total['05'] + $final_payment_may_1_percent,2);?></b></td>

<td><b><?= number_format($final_incentive_monthly['06'] + $monthly_incentive_total['06'] + $final_payment_june_1_percent,2);?></b></td>

<td><b><?= number_format($final_incentive_monthly['07'] + $monthly_incentive_total['07'] + $final_payment_july_1_percent,2);?></b></td>

<td><b><?= number_format($final_incentive_monthly['08'] + $monthly_incentive_total['08'] + $final_payment_august_1_percent,2);?></b></td>

<td><b><?= number_format($final_incentive_monthly['09'] + $monthly_incentive_total['09'] + $final_payment_september_1_percent,2);?></b></td>

<td><b><?= number_format($final_incentive_monthly['10'] + $monthly_incentive_total['10'] + $final_payment_october_1_percent,2);?></b></td>

<td><b><?= number_format($final_incentive_monthly['11'] + $monthly_incentive_total['11'] + $final_payment_november_1_percent,2);?></b></td>

<td><b><?= number_format($final_incentive_monthly['12'] + $monthly_incentive_total['12'] + $final_payment_december_1_percent,2);?></b></td>

<td><b><?= number_format($final_incentive_monthly['01'] + $monthly_incentive_total['01'] + $final_payment_january_1_percent,2);?></b></td>

<td><b><?= number_format($final_incentive_monthly['02'] + $monthly_incentive_total['02'] + $final_payment_february_1_percent,2);?></b></td>

<td><b><?= number_format($final_incentive_monthly['03'] + $monthly_incentive_total['03'] + $final_payment_march_1_percent,2);?></b></td>

</tr>
-->
<tr>
    <td><b>Final Incentive Amt</b></td>

    <td>
        <b>
            <?= number_format(
                $final_incentive_monthly['04']
                + $monthly_incentive_total['04']
                + $final_payment_resigned_1_percent_04
				+ $final_payment_april_1_percent
                - $credit_note_april_1_percent,
                2
            );?>
        </b>
    </td>

    <td>
        <b>
            <?= number_format(
                $final_incentive_monthly['05']
                + $monthly_incentive_total['05']
                + $final_payment_resigned_1_percent_05
				+ $final_payment_may_1_percent
                - $credit_note_may_1_percent,
                2
            );?>
        </b>
    </td>

    <td>
        <b>
            <?= number_format(
                $final_incentive_monthly['06']
                + $monthly_incentive_total['06']
                + $final_payment_resigned_1_percent_06
				+ $final_payment_june_1_percent
                - $credit_note_june_1_percent,
                2
            );?>
        </b>
    </td> 

    <td>
        <b>
            <?= number_format(
                $final_incentive_monthly['07']
                + $monthly_incentive_total['07']
                + $final_payment_resigned_1_percent_07
				+ $final_payment_july_1_percent
                - $credit_note_july_1_percent,
                2
            );?>
        </b>
    </td>

    <td>
        <b>
            <?= number_format(
                $final_incentive_monthly['08']
                + $monthly_incentive_total['08']
                + $final_payment_resigned_1_percent_08
				+ $final_payment_august_1_percent
                - $credit_note_august_1_percent,
                2
            );?>
        </b>
    </td>

    <td>
        <b>
            <?= number_format(
                $final_incentive_monthly['09']
                + $monthly_incentive_total['09']
                + $final_payment_resigned_1_percent_09
				+ $final_payment_september_1_percent
                - $credit_note_september_1_percent,
                2
            );?>
        </b>
    </td>

    <td>
        <b>
            <?= number_format(
                $final_incentive_monthly['10']
                + $monthly_incentive_total['10']
                + $final_payment_resigned_1_percent_10
				+ $final_payment_october_1_percent
                - $credit_note_october_1_percent,
                2
            );?>
        </b>
    </td>

    <td>
        <b>
            <?= number_format(
                $final_incentive_monthly['11']
                + $monthly_incentive_total['11']
                + $final_payment_resigned_1_percent_11
				+ $final_payment_november_1_percent
                - $credit_note_november_1_percent,
                2
            );?>
        </b>
    </td>

    <td>
        <b>
            <?= number_format(
                $final_incentive_monthly['12']
                + $monthly_incentive_total['12']
                + $final_payment_resigned_1_percent_12
				+ $final_payment_december_1_percent
                - $credit_note_december_1_percent,
                2
            );?>
        </b>
    </td>
 
    <td>
        <b>
            <?= number_format(
                $final_incentive_monthly['01']
                + $monthly_incentive_total['01']
                + $final_payment_resigned_1_percent_01
				+ $final_payment_january_1_percent
                - $credit_note_january_1_percent,
                2
            );?>
        </b>
    </td>

    <td>
        <b>
            <?= number_format(
                $final_incentive_monthly['02']
                + $monthly_incentive_total['02']
                + $final_payment_resigned_1_percent_02
				+ $final_payment_february_1_percent
                - $credit_note_february_1_percent,
                2
            );?>
        </b>
    </td>

    <td>
        <b>
            <?= number_format(
                $final_incentive_monthly['03']
                + $monthly_incentive_total['03']
                + $final_payment_resigned_1_percent_03
                - $credit_note_march_1_percent,
                2
            );?>
        </b>
    </td>

</tr>
<?php 

}   



?>

 
<?php } //end of if select order by ?>
</tbody>



		</table>
          </div>
                               



                               
                              

                           
                            </div>
                        </div>
                        <!--END SAMPLE TABLE PORTLET-->
                    
                        <!--END SAMPLE TABLE PORTLET-->
                    </div>
                    
                </div>
         
           </div>
        
        </section>
        <!--END TAB INFO-->
   
    </div>
    <!-- End : Your page Content -->
    <?php include_once "footer.php"; ?>
    <script src="js/leadScript.js"></script>  <!------------View All Leads Page Script ------------>  
     
<script>
$(document).ready(function() {
  $('.select2').select2();
});
</script>

    <?php
}

//end of check login if condition
?>