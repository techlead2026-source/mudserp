<!DOCTYPE html>
<?php
include_once "chklogin.php";

	// ini_set('display_errors', '1');
	// ini_set('display_startup_errors', '1');
	// error_reporting(E_ALL); 


if ($val == 1) {
	

	 
	
	$_GET['select_order_by'] == '824' ;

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

    $rs = mysqli_query($conn, $qry);

    while($row = mysqli_fetch_assoc($rs))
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
			<form class="mart15" method="get" action="individual_incentive.php" style="float:right; width:100%">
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
    $rsUserIdFetch = mysqli_query($conn,$qryUserIdFetch);
    $rowUserIdFetch = mysqli_fetch_assoc($rsUserIdFetch);

    $targetUserId = $rowUserIdFetch['userid'];

    // joining date
    $qryEmployeeJoinDate = "
    SELECT join_date 
    FROM employee 
    WHERE company = '".$_SESSION['company']."' 
    AND eid = '".$targetUserId."'
    ";

    $rsEmployeeJoinDate = mysqli_query($conn, $qryEmployeeJoinDate);
    $rowEmployeeJoinDate = mysqli_fetch_assoc($rsEmployeeJoinDate);

    $employeeJoinDate = date('Y-m-d', strtotime($rowEmployeeJoinDate['join_date']));

    // tickets
    $qrySupportTickets = "
    SELECT * 
    FROM support_tktdetails 
    WHERE add_by = '".$targetEmpId."'
    AND company_id ='".$_SESSION['company_id']."'
    AND DATE(date) >= '$employeeJoinDate'
    ";

    $rsSupportTickets = mysqli_query($conn, $qrySupportTickets);

    while($rowSupportTicket = mysqli_fetch_assoc($rsSupportTickets)){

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

        $rsSalesPreData = mysqli_query($conn, $qrySalesPreData);

        while($rowSalesPreData = mysqli_fetch_assoc($rsSalesPreData)){

            $salesMaxId = $rowSalesPreData['maxid'];
            $salesRateValue = $rowSalesPreData['rate'];

            // sales data
            $qrySalesData = "
            SELECT p_date 
            FROM sales 
            WHERE maxid = '$salesMaxId' 
            AND p_date BETWEEN '$currentYears-04-01' AND '$nextYears-03-31'
            AND company = '".$_SESSION['company']."'
            ";

            $rsSalesData = mysqli_query($conn, $qrySalesData);

            while($rowSalesData = mysqli_fetch_assoc($rsSalesData)){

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

    $result_emp_exp_join = mysqli_query($conn,$qry_emp_exp_join);
    $row_emp_exp_join = mysqli_fetch_assoc($result_emp_exp_join);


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

        $rsUser = mysql_query($getUserQuery, $db);
        $rowUser = mysql_fetch_assoc($rsUser);


        // JOIN DATE
        $getEmployeeQuery = "
        SELECT join_date 
        FROM employee 
        WHERE company = '".$_SESSION['company']."' 
        AND eid = '".$rowUser['userid']."'
        ";

        $rsEmployee = mysqli_query($conn, $getEmployeeQuery);
        $rowEmployee = mysqli_fetch_assoc($rsEmployee);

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

        $rsTarget = mysql_query($getTargetQuery, $db);
        $rowTarget = mysql_fetch_assoc($rsTarget);


        // TICKETS
        $getTicketsQuery = "
        SELECT * 
        FROM support_tktdetails 
        WHERE add_by = '".$user_sno."'
        AND company_id ='".$_SESSION['company_id']."'
        AND DATE(date) >= '$dateOfJoining'
        ";

        $rsTickets = mysqli_query($conn, $getTicketsQuery);


        while($rowTicket = mysqli_fetch_assoc($rsTickets)){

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

            $rsSalesPre = mysqli_query($conn, $getSalesPreQuery);

            while($rowSalesPre = mysqli_fetch_assoc($rsSalesPre)){

                $maxId = $rowSalesPre['maxid'];
                $rateValue = $rowSalesPre['rate'];


                // SALES
                $getSalesQuery = "
                SELECT p_date 
                FROM sales 
                WHERE maxid = '$maxId' 
                AND p_date BETWEEN '$currentYears-04-01' AND '$nextYears-03-31'
                AND company = '".$_SESSION['company']."'
                ";

                $rsSales = mysqli_query($conn, $getSalesQuery);

                while($rowSales = mysqli_fetch_assoc($rsSales)){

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

        $result_emp_exp_team = mysqli_query($conn,$qry_emp_exp_team) or die(mysqli_error($conn));

        $row_emp_exp_team = mysqli_fetch_assoc($result_emp_exp_team);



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
$rs_sno = mysql_query($get_sno,$db);
$row_sno = mysql_fetch_assoc($rs_sno);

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
$rs_target = mysql_query($qry_target,$db);
$row_target = mysql_fetch_assoc($rs_target);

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
$rs_target_fixed = mysql_query($qry_target_fixed,$db);
$row_target_fixed = mysql_fetch_assoc($rs_target_fixed);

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
$rs_target_variable = mysql_query($qry_target_variable,$db);
$row_target_variable = mysql_fetch_assoc($rs_target_variable);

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

$rs_check = mysql_query($qry_check, $db);

if(mysql_num_rows($rs_check) > 0)
{
    $qry_tickets = "SELECT *
    FROM support_tktdetails
    WHERE add_by = '".$_GET['select_order_by']."'
    AND DATE(date) >= '$date_of_joining'
    AND company_id ='".$_SESSION['company_id']."'";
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

        $rs_sub = mysqli_query($conn, $qry_sub);

        if($row_sub = mysqli_fetch_assoc($rs_sub))
        {
            $final_tkt_ids[] = $row_sub['tkt_id'];
        }
    }
}

$final_tkt_ids = array_unique($final_tkt_ids);
$tkt_id_str = "'" . implode("','", $final_tkt_ids) . "'";
	
     $qry_tickets = "SELECT *
    FROM support_tktdetails
    WHERE assign_to = '".$row_sno['userid']."'
    AND DATE(date) >= '$date_of_joining' AND tkt_id IN ($tkt_id_str)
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
    $rs_cn_pre = mysqli_query($conn,$qry_cn_pre);
    while($row_cn_pre = mysqli_fetch_assoc($rs_cn_pre)){
        $credit_ids[] = $row_cn_pre['credit_not_id'];
    }
	
	





    $qry_sale_pre = "SELECT maxid, rate, milestone_stage 
FROM sales_pre
WHERE ticket_id = '$tkt_id'
AND milestone_stage IS NOT NULL
AND milestone_stage <> ''
AND milestone_stage NOT IN ('Legal Heir','Stamp Paper','Gazette','Sucession')";

    $rs_sale_pre = mysqli_query($conn,$qry_sale_pre);

    while($row_sale_pre = mysqli_fetch_assoc($rs_sale_pre)){

        $maxid = $row_sale_pre['maxid'];
        $rate  = $row_sale_pre['rate'];
		 $stageName = trim($rowMilestone['milestone_stage']);

    
        
		
		 $qry_sales = "SELECT p_date FROM sales 
        WHERE maxid = '$maxid' 
        
    AND p_date between '$currentYears-04-01' and '$nextYears-03-31'
        AND company = '".$_SESSION['company']."'";

        $rs_sales = mysqli_query($conn,$qry_sales);

        while($row_sales = mysqli_fetch_assoc($rs_sales)){

            $month = date('m', strtotime($row_sales['p_date']));


            if(isset($months[$month])){
                $months[$month] += $rate;
            }
        }
	}
		
		
	$qry_cn_pre = "SELECT credit_not_id, amt 
    FROM credit_not_pre1
    WHERE ticket_id = '$tkt_id'";

    $rs_cn_pre = mysqli_query($conn,$qry_cn_pre);	
	while($row_cn_pre = mysqli_fetch_assoc($rs_cn_pre)){

        $credit_not_id = $row_cn_pre['credit_not_id'];
        $amount = $row_cn_pre['amt'];
		
		$qry_cn = "SELECT p_date 
        FROM credit_not
        WHERE sno = '$credit_not_id'
        AND p_date between '$currentYears-04-01' and '$nextYears-03-31'
        AND company = '".$_SESSION['company']."'";
		 $rs_cn = mysqli_query($conn,$qry_cn);

        while($row_cn = mysqli_fetch_assoc($rs_cn)){

            $month = date('m', strtotime($row_cn['p_date']));

            if(isset($credit_months[$month])){
                $credit_months[$month] += $amount;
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

$rs_sale_pre_milestone = mysqli_query($conn,$qry_sale_milestone);
while($row_sale_pre_milestone = mysqli_fetch_assoc($rs_sale_pre_milestone)){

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
    $qry_sales_milestone = "SELECT p_date FROM sales 
    WHERE maxid = '$maxid' 
    AND p_date between '$currentYears-04-01' and '$nextYears-03-31'
    AND company = '".$_SESSION['company']."'";

    $rs_sales_milestone = mysqli_query($conn,$qry_sales_milestone);

    while($row_sales = mysqli_fetch_assoc($rs_sales_milestone)){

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
$rs_ticket_created = mysql_query($qry_ticket_created,$db);
$row_ticket_created = mysql_fetch_assoc($rs_ticket_created);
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
	
    $rs_incentive = mysql_query($qry_incentive,$db);
    $row_incentive = mysql_fetch_assoc($rs_incentive);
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

  $qry_cre_dis = "
SELECT 
    MONTH(c.p_date) AS refund_month,
    SUM(c.amt * IFNULL(t.incentive_percent,0) / 100) AS refund_incentive

FROM credit_not c

LEFT JOIN sales s 
    ON s.invoice = c.invoice

LEFT JOIN tbl_incentive_earned t
    ON t.month = MONTH(s.p_date)
    AND t.user_id = '".$row_sno['userid']."'
    AND t.year = YEAR(s.p_date)

WHERE 
    c.company = '".$_SESSION['company']."'
    AND c.p_date BETWEEN '$currentYears-04-01' AND '$nextYears-03-31'
    AND c.b_id = 0 
    AND c.sno IN ($id_list)

GROUP BY refund_month
";

$rs = mysql_query($qry_cre_dis,$db);

while($row = mysql_fetch_assoc($rs)){
    $m = str_pad($row['refund_month'],2,'0',STR_PAD_LEFT);
    $refund_inc[$m] = $row['refund_incentive'];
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

$rs_inc = mysql_query($qry_incentive_earned,$db);

while($row = mysql_fetch_assoc($rs_inc)){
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


 
<?php 
if($_GET['select_order_by'] == '824'){
?>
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

<td><b><?= number_format($final_incentive_monthly['04'] + $monthly_incentive_total['04'] + $final_payment_april_1_percent - $credit_note_april_1_percent,2);?></b></td>

<td><b><?= number_format($final_incentive_monthly['05'] + $monthly_incentive_total['05'] + $final_payment_may_1_percent - $credit_note_may_1_percent,2);?></b></td>

<td><b><?= number_format($final_incentive_monthly['06'] + $monthly_incentive_total['06'] + $final_payment_june_1_percent - $credit_note_june_1_percent,2);?></b></td>

<td><b><?= number_format($final_incentive_monthly['07'] + $monthly_incentive_total['07'] + $final_payment_july_1_percent - $credit_note_july_1_percent,2);?></b></td>

<td><b><?= number_format($final_incentive_monthly['08'] + $monthly_incentive_total['08'] + $final_payment_august_1_percent - $credit_note_august_1_percent,2);?></b></td>

<td><b><?= number_format($final_incentive_monthly['09'] + $monthly_incentive_total['09'] + $final_payment_september_1_percent - $credit_note_september_1_percent,2);?></b></td>

<td><b><?= number_format($final_incentive_monthly['10'] + $monthly_incentive_total['10'] + $final_payment_october_1_percent - $credit_note_october_1_percent,2);?></b></td>

<td><b><?= number_format($final_incentive_monthly['11'] + $monthly_incentive_total['11'] + $final_payment_november_1_percent - $credit_note_november_1_percent,2);?></b></td>

<td><b><?= number_format($final_incentive_monthly['12'] + $monthly_incentive_total['12'] + $final_payment_december_1_percent - $credit_note_december_1_percent,2);?></b></td>

<td><b><?= number_format($final_incentive_monthly['01'] + $monthly_incentive_total['01'] + $final_payment_january_1_percent - $credit_note_january_1_percent,2);?></b></td>

<td><b><?= number_format($final_incentive_monthly['02'] + $monthly_incentive_total['02'] + $final_payment_february_1_percent - $credit_note_february_1_percent,2);?></b></td>

<td><b><?= number_format($final_incentive_monthly['03'] + $monthly_incentive_total['03'] + $final_payment_march_1_percent - $credit_note_march_1_percent,2);?></b></td>

</tr>

   
 
<?php
$months = array(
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

$manager_sno = intval($_GET['select_order_by']);
$outside_final_payment = array();
$outside_final_payment_totals = array();

foreach ($monthMap as $monthKey => $monthName) {
    $outside_final_payment_totals[$monthKey] = 0;
}

foreach ($months as $month => $monthName) {
    $year = (intval($month) >= 4) ? $currentYears : $nextYears;

    $team_snos = array();
    getTeamEmployees($manager_sno, $month, $year, $conn, $team_snos);

    $team_snos = array_unique(array_map('intval', $team_snos));
    $team_snos[] = $manager_sno;
    $team_snos = array_unique($team_snos);
    $team_snos_sql = implode(',', $team_snos);

    $qry_outside_final_payment = "
        SELECT
            u.sno AS user_sno,
            u.userid,
            COALESCE(NULLIF(u.display_username, ''), u.userid) AS display_name,
            SUM(sp.rate) AS final_payment_amount
        FROM user u
        INNER JOIN employee e
            ON e.eid = u.userid
            AND e.company = '".$_SESSION['company']."'
        INNER JOIN support_tktdetails std
            ON std.add_by = u.sno
            AND std.company_id = '".$_SESSION['company_id']."'
        INNER JOIN sales_pre sp
            ON sp.ticket_id = (
                CASE
                    WHEN std.sub_ticket IS NOT NULL AND std.sub_ticket <> '' THEN
                        CASE
                            WHEN std.sub_ticket = ' A' THEN TRIM(CONCAT(std.tkt_id, std.sub_ticket))
                            ELSE TRIM(std.sub_ticket)
                        END
                    ELSE TRIM(std.tkt_id)
                END
            )
        INNER JOIN sales s
            ON s.maxid = sp.maxid
            AND MONTH(s.p_date) = '".intval($month)."'
            AND YEAR(s.p_date) = '".$year."'
            AND s.company = '".$_SESSION['company']."'
        WHERE u.company_id = '".$_SESSION['company_id']."'
            AND u.sno NOT IN ($team_snos_sql)
			AND e.status = 'Resigned'
			AND std.date >= '$employeeJoinDate'
            AND sp.milestone_stage IS NOT NULL
            AND sp.milestone_stage <> ''
            AND LOWER(TRIM(sp.milestone_stage)) = 'final payment'
            AND TRIM(sp.service) = 'Recovery Of Shares'
        GROUP BY u.sno, u.userid, u.display_username
        HAVING SUM(sp.rate) > 0
        ORDER BY display_name ASC
    ";

    $rs_outside_final_payment = mysqli_query($conn, $qry_outside_final_payment);

    if (!$rs_outside_final_payment) {
        die(mysqli_error($conn));
    } 

    while ($row_outside_final_payment = mysqli_fetch_assoc($rs_outside_final_payment)) {
        $user_sno = (int)$row_outside_final_payment['user_sno'];
        $month_amount = (float)$row_outside_final_payment['final_payment_amount'];

        if (!isset($outside_final_payment[$user_sno])) {
            $outside_final_payment[$user_sno] = array(
                'userid' => $row_outside_final_payment['userid'],
                'display_name' => $row_outside_final_payment['display_name'],
                'months' => array_fill_keys(array_keys($monthMap), 0)
            );
        }

        $outside_final_payment[$user_sno]['months'][$month] += $month_amount;
        $outside_final_payment_totals[$month] += $month_amount;
    }
}

if (!empty($outside_final_payment)) {
    uasort($outside_final_payment, function ($a, $b) {
        return strcasecmp($a['display_name'], $b['display_name']);
    });

    foreach ($outside_final_payment as $employee_data) {
        $row_total = array_sum($employee_data['months']);

        if ($row_total <= 0) {
            continue;
        }
        ?>
        <tr>
            <td><?php echo htmlspecialchars($employee_data['display_name']); ?></td>
            <?php foreach ($monthMap as $monthKey => $monthName) { ?>
                <td><?php echo number_format($employee_data['months'][$monthKey], 2); ?></td>
            <?php } ?>
            <td><strong><?php echo number_format($row_total, 2); ?></strong></td>
        </tr>
        <?php
    }
}
?>

<tr style="background:#198754;color:#fff;">
    <td>
        <strong>Final Payment Sales - Employees Outside Team</strong>
    </td>
    <?php
    $outside_final_payment_grand_total = 0;

    foreach ($monthMap as $monthKey => $monthName) {
        $amount = isset($outside_final_payment_totals[$monthKey])
            ? $outside_final_payment_totals[$monthKey]
            : 0;
        $outside_final_payment_grand_total += $amount;
        ?>
        <td><strong><?php echo number_format($amount, 2); ?></strong></td>
        <?php
    }
    ?>
    <td>
        <strong><?php echo number_format($outside_final_payment_grand_total, 2); ?></strong>
    </td>
</tr>
 
<?php 

} // End of rohit gupta if condition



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





