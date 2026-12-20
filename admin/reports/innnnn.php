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
        'team_amount'       => $row_sel['team_amount']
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
			<form class="mart15" method="get" action="innnnn.php" style="float:right; width:100%">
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
<tr>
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
    $qry_reporting = "select user_sno,userid from team_management where reporting_manager='$person_id'";
 $rs_reporting = mysqli_query($conn,$qry_reporting);
 $tl_incentive = 0;
 $teamMonthStatus = [];
 while($row_reporting = mysqli_fetch_assoc($rs_reporting)){
	 
	 
	  $user_sno = $row_reporting['user_sno'];
	  $user_id = $row_reporting['userid'];

 
 $monthsrep = [
    '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
    '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
];

 $milestoneData = [];
// NEW CONDITION CODE (RENAMED VARIABLES)

// user details
$getUserQuery = "SELECT display_username, userid FROM user WHERE sno = '$user_sno'";
$rsUser = mysql_query($getUserQuery, $db);
$rowUser = mysql_fetch_assoc($rsUser);

// employee join date
$getEmployeeQuery = "SELECT join_date FROM employee 
WHERE company = '".$_SESSION['company']."' 
AND eid = '".$rowUser['userid']."'";
$rsEmployee = mysqli_query($conn, $getEmployeeQuery);
$rowEmployee = mysqli_fetch_assoc($rsEmployee);

$dateOfJoining = date('Y-m-d', strtotime($rowEmployee['join_date']));

// target query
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
)";
$rsTarget = mysql_query($getTargetQuery, $db);
$rowTarget = mysql_fetch_assoc($rsTarget);

 // echo "Month : ".$rowTarget['month'];
    // echo " | Year : ".$rowTarget['year'];
    // echo " | Target : ".$rowTarget['target_amt'];
    // echo "<br>";

// total target
$totalTarget = array_sum($rowTarget);

// tickets
$getTicketsQuery = "SELECT * FROM support_tktdetails 
WHERE add_by = '".$user_sno."'
AND company_id ='".$_SESSION['company_id']."'
AND DATE(date) >= '$dateOfJoining'";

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

    // sales_pre
    $getSalesPreQuery = "SELECT maxid, rate FROM sales_pre WHERE ticket_id = '$ticketId'";
    $rsSalesPre = mysqli_query($conn, $getSalesPreQuery);

    while($rowSalesPre = mysqli_fetch_assoc($rsSalesPre)){

        $maxId = $rowSalesPre['maxid'];
        $rateValue  = $rowSalesPre['rate'];

        // sales
        $getSalesQuery = "SELECT p_date FROM sales 
        WHERE maxid = '$maxId' 
        AND p_date BETWEEN '$currentYears-04-01' AND '$nextYears-03-31'
        AND company = '".$_SESSION['company']."'";

        $rsSales = mysqli_query($conn, $getSalesQuery);

        while($rowSales = mysqli_fetch_assoc($rsSales)){
            $monthKey = date('m', strtotime($rowSales['p_date']));

            if(isset($monthsrep[$monthKey])){
                $monthsrep[$monthKey] += $rateValue;
            }
        }
    }

    // milestone logic
    $getMilestoneQuery = "SELECT maxid, rate, milestone_stage 
    FROM sales_pre 
    WHERE ticket_id = '$ticketId'";
    
    $rsMilestone = mysqli_query($conn, $getMilestoneQuery);

    while($rowMilestone = mysqli_fetch_assoc($rsMilestone)){

        $maxId = $rowMilestone['maxid'];
        $rateValue  = $rowMilestone['rate'];
        $stageName = trim($rowMilestone['milestone_stage']);

        if($stageName == '' || is_null($stageName)){
            $stageName = 'NO MILESTONE';
        }

        if(!isset($milestoneData[$stageName])){
            $milestoneData[$stageName] = [
                '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
                '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
            ];
        }

        $getSalesMilestoneQuery = "SELECT p_date FROM sales 
        WHERE maxid = '$maxId' 
        AND p_date BETWEEN '$currentYears-04-01' AND '$nextYears-03-31'
        AND company = '".$_SESSION['company']."'";

        $rsSalesMilestone = mysqli_query($conn, $getSalesMilestoneQuery);

        while($rowSales = mysqli_fetch_assoc($rsSalesMilestone)){
            $monthKey = date('m', strtotime($rowSales['p_date']));

            if(isset($milestoneData[$stageName][$monthKey])){
                $milestoneData[$stageName][$monthKey] += $rateValue;
            }
        }
    }
}
?>











<?php 

$tot_month_sale_rep = array_sum($monthsrep);

 $qry_emp_exp_team = "

SELECT  

SUM(CASE WHEN MONTH(e.date)=4  THEN e.amt ELSE 0 END) AS april,
SUM(CASE WHEN MONTH(e.date)=5  THEN e.amt ELSE 0 END) AS may,
SUM(CASE WHEN MONTH(e.date)=6  THEN e.amt ELSE 0 END) AS june,
SUM(CASE WHEN MONTH(e.date)=7  THEN e.amt ELSE 0 END) AS july,
SUM(CASE WHEN MONTH(e.date)=8  THEN e.amt ELSE 0 END) AS august,
SUM(CASE WHEN MONTH(e.date)=9  THEN e.amt ELSE 0 END) AS september,
SUM(CASE WHEN MONTH(e.date)=10 THEN e.amt ELSE 0 END) AS october,
SUM(CASE WHEN MONTH(e.date)=11 THEN e.amt ELSE 0 END) AS november,
SUM(CASE WHEN MONTH(e.date)=12 THEN e.amt ELSE 0 END) AS december,
SUM(CASE WHEN MONTH(e.date)=1  THEN e.amt ELSE 0 END) AS january,
SUM(CASE WHEN MONTH(e.date)=2  THEN e.amt ELSE 0 END) AS february,
SUM(CASE WHEN MONTH(e.date)=3  THEN e.amt ELSE 0 END) AS march,
SUM(e.amt) AS total

FROM emp_expenses e

JOIN support_tktdetails s 
ON e.ticket_id = 
CASE 
    WHEN s.sub_ticket = 'A' THEN CONCAT(s.tkt_id,'A')
    WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
    ELSE s.sub_ticket
END

WHERE s.add_by = '".$user_sno."' and date(s.date) >= '$date_of_joining'
AND e.type = 'Commissions and fees'
AND e.date >= '$currentYears-04-01'
AND e.date <= '$nextYears-03-31'

";
$result_emp_exp_team = mysqli_query($conn,$qry_emp_exp_team) or die(mysqli_error($conn));
$row_emp_exp_team = mysqli_fetch_assoc($result_emp_exp_team);

?>
<tr>




<?php 
$net_sale_april_team = ($monthsrep['04'] - $row_emp_exp_team['april']);
$net_sale_may_team = $monthsrep['05'] - $row_emp_exp_team['may'];
$net_sale_june_team = $monthsrep['06'] - $row_emp_exp_team['june'];
$net_sale_july_team= $monthsrep['07'] - $row_emp_exp_team['july'];
$net_sale_august_team = $monthsrep['08'] - $row_emp_exp_team['august'];
$net_sale_september_team = $monthsrep['09'] - $row_emp_exp_team['september'];
$net_sale_october_team = $monthsrep['10'] - $row_emp_exp_team['october'];
$net_sale_november_team = $monthsrep['11'] - $row_emp_exp_team['november'];
$net_sale_december_team = $monthsrep['12'] - $row_emp_exp_team['december'];
$net_sale_january_team = $monthsrep['01'] - $row_emp_exp_team['january'];
$net_sale_february_team = $monthsrep['02'] - $row_emp_exp_team['february'];
$net_sale_march_team = $monthsrep['03'] - $row_emp_exp_team['march'];



 $getTargetQuery = "
SELECT 
    month,
    target_amt
FROM emp_target
WHERE emp_id = '".$user_sno."'
AND (
        (year = '$currentYears' AND month >= 4)
        OR
        (year = '$nextYears' AND month <= 3)
    )
";

$rsTarget = mysql_query($getTargetQuery, $db);

$rowTarget = array(
    'april' => 0,
    'may' => 0,
    'june' => 0,
    'july' => 0,
    'august' => 0,
    'september' => 0,
    'october' => 0,
    'november' => 0,
    'december' => 0,
    'january' => 0,
    'february' => 0,
    'march' => 0
);

while($targetRow = mysql_fetch_assoc($rsTarget))
{
    $month = sprintf("%02d", $targetRow['month']);

    if($month == '04'){
        $rowTarget['april'] += $targetRow['target_amt'];
    }

    if($month == '05'){
        $rowTarget['may'] += $targetRow['target_amt'];
    }

    if($month == '06'){
        $rowTarget['june'] += $targetRow['target_amt'];
    }

    if($month == '07'){
        $rowTarget['july'] += $targetRow['target_amt'];
    }

    if($month == '08'){
        $rowTarget['august'] += $targetRow['target_amt'];
    }

    if($month == '09'){
        $rowTarget['september'] += $targetRow['target_amt'];
    }

    if($month == '10'){
        $rowTarget['october'] += $targetRow['target_amt'];
    }

    if($month == '11'){
        $rowTarget['november'] += $targetRow['target_amt'];
    }

    if($month == '12'){
        $rowTarget['december'] += $targetRow['target_amt'];
    }

    if($month == '01'){
        $rowTarget['january'] += $targetRow['target_amt'];
    }

    if($month == '02'){
        $rowTarget['february'] += $targetRow['target_amt'];
    }

    if($month == '03'){
        $rowTarget['march'] += $targetRow['target_amt'];
    }
}
$target = $rowTarget[$mName];
?>




<?php

foreach($monthMap as $mKey => $mName){

    $target = $rowTarget[$mName];

    $sales = $monthsrep[$mKey];

    $expense = $row_emp_exp_team[$mName];

    $netAchieved = $sales - $expense;

    $difference = $netAchieved - $target;
	
	 $team_amt = ${$mName.'_team_amt'};
	 
	// print_r($team_amt);

    // first employee
    if(!isset($teamMonthStatus[$mKey])){
        $teamMonthStatus[$mKey] = true;
    }

    // agar koi bhi employee fail hua
    if($difference < $team_amt){

        $teamMonthStatus[$mKey] = false;
    }
}

?>

<?php 

 }
 
 

$qualifiedMonths = [];

foreach($monthMap as $mKey => $mName){

    if(isset($teamMonthStatus[$mKey]) && $teamMonthStatus[$mKey] == true){

        $qualifiedMonths[] = $mKey;
    }
}

// echo "<h3>";
// echo implode(', ', $qualifiedMonths);
// echo "</h3>";





	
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


   $qry_tickets = "SELECT * FROM support_tktdetails 
WHERE  add_by = '".$_GET['select_order_by']."'
AND company_id ='".$_SESSION['company_id']."' and date(date) >= '$date_of_joining'";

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
	
	
	
	//get all creditnot id for aage jarurat padegi 
	
    $qry_cn_pre = "SELECT DISTINCT credit_not_id 
    FROM credit_not_pre1
    WHERE ticket_id = '$tkt_id'";
    $rs_cn_pre = mysqli_query($conn,$qry_cn_pre);
    while($row_cn_pre = mysqli_fetch_assoc($rs_cn_pre)){
        $credit_ids[] = $row_cn_pre['credit_not_id'];
    }
	
	





     $qry_sale_pre = "SELECT maxid, rate FROM sales_pre 
    WHERE ticket_id = '$tkt_id'";

    $rs_sale_pre = mysqli_query($conn,$qry_sale_pre);

    while($row_sale_pre = mysqli_fetch_assoc($rs_sale_pre)){

        $maxid = $row_sale_pre['maxid'];
        $rate  = $row_sale_pre['rate'];

    
        
		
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
	
	

$qry_sale_milestone = "SELECT maxid, rate, milestone_stage 
FROM sales_pre 
WHERE ticket_id = '$tkt_id'";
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

<tr>
<td>Target Amount</td>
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


<?php foreach($milestone_months as $stage => $data){ ?>

<tr>
    <td><?= $stage ?></td>

    <?php foreach($data as $val){ ?>
        <td><?= number_format($val,2) ?></td>
    <?php } ?>

    <td><?= array_sum($data) ?></td>
</tr>

<?php } ?>

<tr>
    <td>Sales Amount</td>

    <td><?= $months['04'] ?></td>
    <td><?= $months['05'] ?></td>
    <td><?= $months['06'] ?></td>
    <td><?= $months['07'] ?></td>
    <td><?= $months['08'] ?></td>
    <td><?= $months['09'] ?></td>
    <td><?= $months['10'] ?></td>
    <td><?= $months['11'] ?></td>
    <td><?= $months['12'] ?></td>
    <td><?= $months['01'] ?></td>
    <td><?= $months['02'] ?></td>
    <td><?= $months['03'] ?></td>

    <td><?= array_sum($months) ?></td>
</tr>

<?php 

$tot_month_sale = array_sum($months);

 $qry_emp_exp = "

SELECT  

SUM(CASE WHEN MONTH(e.date)=4  THEN e.amt ELSE 0 END) AS april,
SUM(CASE WHEN MONTH(e.date)=5  THEN e.amt ELSE 0 END) AS may,
SUM(CASE WHEN MONTH(e.date)=6  THEN e.amt ELSE 0 END) AS june,
SUM(CASE WHEN MONTH(e.date)=7  THEN e.amt ELSE 0 END) AS july,
SUM(CASE WHEN MONTH(e.date)=8  THEN e.amt ELSE 0 END) AS august,
SUM(CASE WHEN MONTH(e.date)=9  THEN e.amt ELSE 0 END) AS september,
SUM(CASE WHEN MONTH(e.date)=10 THEN e.amt ELSE 0 END) AS october,
SUM(CASE WHEN MONTH(e.date)=11 THEN e.amt ELSE 0 END) AS november,
SUM(CASE WHEN MONTH(e.date)=12 THEN e.amt ELSE 0 END) AS december,
SUM(CASE WHEN MONTH(e.date)=1  THEN e.amt ELSE 0 END) AS january,
SUM(CASE WHEN MONTH(e.date)=2  THEN e.amt ELSE 0 END) AS february,
SUM(CASE WHEN MONTH(e.date)=3  THEN e.amt ELSE 0 END) AS march,
SUM(e.amt) AS total

FROM emp_expenses e

JOIN support_tktdetails s 
ON e.ticket_id = 
CASE 
    WHEN s.sub_ticket = 'A' THEN CONCAT(s.tkt_id,'A')
    WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
    ELSE s.sub_ticket
END

WHERE s.add_by = '".$_GET['select_order_by']."' and date(s.date) >= '$date_of_joining'
AND e.type = 'Commissions and fees'
AND e.date >= '$currentYears-04-01'
AND e.date <= '$nextYears-03-31'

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
$net_sale_april = ($months['04'] - $row_emp_exp['april']);
$net_sale_may = $months['05'] - $row_emp_exp['may'];
$net_sale_june = $months['06'] - $row_emp_exp['june'];
$net_sale_july = $months['07'] - $row_emp_exp['july'];
$net_sale_august = $months['08'] - $row_emp_exp['august'];
$net_sale_september = $months['09'] - $row_emp_exp['september'];
$net_sale_october = $months['10'] - $row_emp_exp['october'];
$net_sale_november = $months['11'] - $row_emp_exp['november'];
$net_sale_december = $months['12'] - $row_emp_exp['december'];
$net_sale_january = $months['01'] - $row_emp_exp['january'];
$net_sale_february = $months['02'] - $row_emp_exp['february'];
$net_sale_march = $months['03'] - $row_emp_exp['march'];
?>
<td><?php echo number_format($months['04'] - $row_emp_exp['april'],2); ?></td>
<td><?php echo number_format($months['05'] - $row_emp_exp['may'],2); ?></td>
<td><?php echo number_format($months['06'] - $row_emp_exp['june'],2); ?></td>
<td><?php echo number_format($months['07'] - $row_emp_exp['july'],2); ?></td>
<td><?php echo number_format($months['08'] - $row_emp_exp['august'],2); ?></td>
<td><?php echo number_format($months['09'] - $row_emp_exp['september'],2); ?></td>
<td><?php echo number_format($months['10'] - $row_emp_exp['october'],2); ?></td>
<td><?php echo number_format($months['11'] - $row_emp_exp['november'],2); ?></td>
<td><?php echo number_format($months['12'] - $row_emp_exp['december'],2); ?></td>
<td><?php echo number_format($months['01'] - $row_emp_exp['january'],2); ?></td>
<td><?php echo number_format($months['02'] - $row_emp_exp['february'],2); ?></td>
<td><?php echo number_format($months['03'] - $row_emp_exp['march'],2); ?></td>
<td><b><?php echo number_format(array_sum($months) - $row_emp_exp['total'],2); ?></b></td>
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
$per_april = ($row_target['april'] > 0) ? ($net_sale_april/$row_target['april'])*100 : 0;
$per_may = ($row_target['may'] > 0) ? ($net_sale_may/$row_target['may'])*100 : 0;
$per_june = ($row_target['june'] > 0) ? ($net_sale_june/$row_target['june'])*100 : 0;
$per_july = ($row_target['july'] > 0) ? ($net_sale_july/$row_target['july'])*100 : 0;
$per_august = ($row_target['august'] > 0) ? ($net_sale_august/$row_target['august'])*100 : 0;
$per_september = ($row_target['september'] > 0) ? ($net_sale_september/$row_target['september'])*100 : 0;
$per_october = ($row_target['october'] > 0) ? ($net_sale_october/$row_target['october'])*100 : 0;
$per_november = ($row_target['november'] > 0) ? ($net_sale_november/$row_target['november'])*100 : 0;
$per_december = ($row_target['december'] > 0) ? ($net_sale_december/$row_target['december'])*100 : 0;
$per_january = ($row_target['january'] > 0) ? ($net_sale_january/$row_target['january'])*100 : 0;
$per_february = ($row_target['february'] > 0) ? ($net_sale_february/$row_target['february'])*100 : 0;
$per_march = ($row_target['march'] > 0) ? ($net_sale_march/$row_target['march'])*100 : 0;


$extra_april = $net_sale_april - $row_target['april'];
$extra_may = $net_sale_may - $row_target['may'];
$extra_june = $net_sale_june - $row_target['june'];
$extra_july = $net_sale_july - $row_target['july'];
$extra_august = $net_sale_august - $row_target['august'];
$extra_september = $net_sale_september - $row_target['september'];
$extra_october = $net_sale_october - $row_target['october'];
$extra_november = $net_sale_november - $row_target['november'];
$extra_december = $net_sale_december - $row_target['december'];
$extra_january = $net_sale_january - $row_target['january'];
$extra_february = $net_sale_february - $row_target['february'];
$extra_march = $net_sale_march - $row_target['march'];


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

<td><?php echo number_format($per_april,2); ?>%</td>
<td><?php echo number_format($per_may,2); ?>%</td>
<td><?php echo number_format($per_june,2); ?>%</td>
<td><?php echo number_format($per_july,2); ?>%</td>
<td><?php echo number_format($per_august,2); ?>%</td>
<td><?php echo number_format($per_september,2); ?>%</td>
<td><?php echo number_format($per_october,2); ?>%</td>
<td><?php echo number_format($per_november,2); ?>%</td>
<td><?php echo number_format($per_december,2); ?>%</td>
<td><?php echo number_format($per_january,2); ?>%</td>
<td><?php echo number_format($per_february,2); ?>%</td>
<td><?php echo number_format($per_march,2); ?>%</td>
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

    if(in_array(sprintf("%02d",$m), $qualifiedMonths)){

        $teamQualified = true;
    }

    /*
    STEP 3
    Agar dono FALSE hain
    tabhi conversion condition lagegi
    */

    if(!$individualQualified && !$teamQualified){

        $qry_incentive .= "
        AND $achieved_conversion >= from_conversion_count
        ";
    }

    $qry_incentive .= "
    ORDER BY from_percent DESC
    LIMIT 1
    ";


//echo $qry_incentive; 
	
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
    $qry_reporting = "select user_sno,userid from team_management where reporting_manager='$person_id'";
 $rs_reporting = mysqli_query($conn,$qry_reporting);
 $tl_incentive = 0;
 $teamMonthStatus = [];
 while($row_reporting = mysqli_fetch_assoc($rs_reporting)){
	 
	 
	  $user_sno = $row_reporting['user_sno'];
	  $user_id = $row_reporting['userid'];

 
 $monthsrep = [
    '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
    '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
];

 $milestoneData = [];
// NEW CONDITION CODE (RENAMED VARIABLES)

// user details
$getUserQuery = "SELECT display_username, userid FROM user WHERE sno = '$user_sno'";
$rsUser = mysql_query($getUserQuery, $db);
$rowUser = mysql_fetch_assoc($rsUser);

// employee join date
$getEmployeeQuery = "SELECT join_date FROM employee 
WHERE company = '".$_SESSION['company']."' 
AND eid = '".$rowUser['userid']."'";
$rsEmployee = mysqli_query($conn, $getEmployeeQuery);
$rowEmployee = mysqli_fetch_assoc($rsEmployee);

$dateOfJoining = date('Y-m-d', strtotime($rowEmployee['join_date']));

// target query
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
)";
$rsTarget = mysql_query($getTargetQuery, $db);
$rowTarget = mysql_fetch_assoc($rsTarget);

 // echo "Month : ".$rowTarget['month'];
    // echo " | Year : ".$rowTarget['year'];
    // echo " | Target : ".$rowTarget['target_amt'];
    // echo "<br>";

// total target
$totalTarget = array_sum($rowTarget);

// tickets
$getTicketsQuery = "SELECT * FROM support_tktdetails 
WHERE add_by = '".$user_sno."'
AND company_id ='".$_SESSION['company_id']."'
AND DATE(date) >= '$dateOfJoining'";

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

    // sales_pre
    $getSalesPreQuery = "SELECT maxid, rate FROM sales_pre WHERE ticket_id = '$ticketId'";
    $rsSalesPre = mysqli_query($conn, $getSalesPreQuery);

    while($rowSalesPre = mysqli_fetch_assoc($rsSalesPre)){

        $maxId = $rowSalesPre['maxid'];
        $rateValue  = $rowSalesPre['rate'];

        // sales
        $getSalesQuery = "SELECT p_date FROM sales 
        WHERE maxid = '$maxId' 
        AND p_date BETWEEN '$currentYears-04-01' AND '$nextYears-03-31'
        AND company = '".$_SESSION['company']."'";

        $rsSales = mysqli_query($conn, $getSalesQuery);

        while($rowSales = mysqli_fetch_assoc($rsSales)){
            $monthKey = date('m', strtotime($rowSales['p_date']));

            if(isset($monthsrep[$monthKey])){
                $monthsrep[$monthKey] += $rateValue;
            }
        }
    }

    // milestone logic
    $getMilestoneQuery = "SELECT maxid, rate, milestone_stage 
    FROM sales_pre 
    WHERE ticket_id = '$ticketId'";
    
    $rsMilestone = mysqli_query($conn, $getMilestoneQuery);

    while($rowMilestone = mysqli_fetch_assoc($rsMilestone)){

        $maxId = $rowMilestone['maxid'];
        $rateValue  = $rowMilestone['rate'];
        $stageName = trim($rowMilestone['milestone_stage']);

        if($stageName == '' || is_null($stageName)){
            $stageName = 'NO MILESTONE';
        }

        if(!isset($milestoneData[$stageName])){
            $milestoneData[$stageName] = [
                '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
                '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
            ];
        }

        $getSalesMilestoneQuery = "SELECT p_date FROM sales 
        WHERE maxid = '$maxId' 
        AND p_date BETWEEN '$currentYears-04-01' AND '$nextYears-03-31'
        AND company = '".$_SESSION['company']."'";

        $rsSalesMilestone = mysqli_query($conn, $getSalesMilestoneQuery);

        while($rowSales = mysqli_fetch_assoc($rsSalesMilestone)){
            $monthKey = date('m', strtotime($rowSales['p_date']));

            if(isset($milestoneData[$stageName][$monthKey])){
                $milestoneData[$stageName][$monthKey] += $rateValue;
            }
        }
    }
}
?>











<?php 

$tot_month_sale_rep = array_sum($monthsrep);

 $qry_emp_exp_team = "

SELECT  

SUM(CASE WHEN MONTH(e.date)=4  THEN e.amt ELSE 0 END) AS april,
SUM(CASE WHEN MONTH(e.date)=5  THEN e.amt ELSE 0 END) AS may,
SUM(CASE WHEN MONTH(e.date)=6  THEN e.amt ELSE 0 END) AS june,
SUM(CASE WHEN MONTH(e.date)=7  THEN e.amt ELSE 0 END) AS july,
SUM(CASE WHEN MONTH(e.date)=8  THEN e.amt ELSE 0 END) AS august,
SUM(CASE WHEN MONTH(e.date)=9  THEN e.amt ELSE 0 END) AS september,
SUM(CASE WHEN MONTH(e.date)=10 THEN e.amt ELSE 0 END) AS october,
SUM(CASE WHEN MONTH(e.date)=11 THEN e.amt ELSE 0 END) AS november,
SUM(CASE WHEN MONTH(e.date)=12 THEN e.amt ELSE 0 END) AS december,
SUM(CASE WHEN MONTH(e.date)=1  THEN e.amt ELSE 0 END) AS january,
SUM(CASE WHEN MONTH(e.date)=2  THEN e.amt ELSE 0 END) AS february,
SUM(CASE WHEN MONTH(e.date)=3  THEN e.amt ELSE 0 END) AS march,
SUM(e.amt) AS total

FROM emp_expenses e

JOIN support_tktdetails s 
ON e.ticket_id = 
CASE 
    WHEN s.sub_ticket = 'A' THEN CONCAT(s.tkt_id,'A')
    WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
    ELSE s.sub_ticket
END

WHERE s.add_by = '".$user_sno."' and date(s.date) >= '$date_of_joining'
AND e.type = 'Commissions and fees'
AND e.date >= '$currentYears-04-01'
AND e.date <= '$nextYears-03-31'

";
$result_emp_exp_team = mysqli_query($conn,$qry_emp_exp_team) or die(mysqli_error($conn));
$row_emp_exp_team = mysqli_fetch_assoc($result_emp_exp_team);

?>
<tr>




<?php 
$net_sale_april_team = ($monthsrep['04'] - $row_emp_exp_team['april']);
$net_sale_may_team = $monthsrep['05'] - $row_emp_exp_team['may'];
$net_sale_june_team = $monthsrep['06'] - $row_emp_exp_team['june'];
$net_sale_july_team= $monthsrep['07'] - $row_emp_exp_team['july'];
$net_sale_august_team = $monthsrep['08'] - $row_emp_exp_team['august'];
$net_sale_september_team = $monthsrep['09'] - $row_emp_exp_team['september'];
$net_sale_october_team = $monthsrep['10'] - $row_emp_exp_team['october'];
$net_sale_november_team = $monthsrep['11'] - $row_emp_exp_team['november'];
$net_sale_december_team = $monthsrep['12'] - $row_emp_exp_team['december'];
$net_sale_january_team = $monthsrep['01'] - $row_emp_exp_team['january'];
$net_sale_february_team = $monthsrep['02'] - $row_emp_exp_team['february'];
$net_sale_march_team = $monthsrep['03'] - $row_emp_exp_team['march'];



 $getTargetQuery = "
SELECT 
    month,
    target_amt
FROM emp_target
WHERE emp_id = '".$user_sno."'
AND (
        (year = '$currentYears' AND month >= 4)
        OR
        (year = '$nextYears' AND month <= 3)
    )
";

$rsTarget = mysql_query($getTargetQuery, $db);

$rowTarget = array(
    'april' => 0,
    'may' => 0,
    'june' => 0,
    'july' => 0,
    'august' => 0,
    'september' => 0,
    'october' => 0,
    'november' => 0,
    'december' => 0,
    'january' => 0,
    'february' => 0,
    'march' => 0
);

while($targetRow = mysql_fetch_assoc($rsTarget))
{
    $month = sprintf("%02d", $targetRow['month']);

    if($month == '04'){
        $rowTarget['april'] += $targetRow['target_amt'];
    }

    if($month == '05'){
        $rowTarget['may'] += $targetRow['target_amt'];
    }

    if($month == '06'){
        $rowTarget['june'] += $targetRow['target_amt'];
    }

    if($month == '07'){
        $rowTarget['july'] += $targetRow['target_amt'];
    }

    if($month == '08'){
        $rowTarget['august'] += $targetRow['target_amt'];
    }

    if($month == '09'){
        $rowTarget['september'] += $targetRow['target_amt'];
    }

    if($month == '10'){
        $rowTarget['october'] += $targetRow['target_amt'];
    }

    if($month == '11'){
        $rowTarget['november'] += $targetRow['target_amt'];
    }

    if($month == '12'){
        $rowTarget['december'] += $targetRow['target_amt'];
    }

    if($month == '01'){
        $rowTarget['january'] += $targetRow['target_amt'];
    }

    if($month == '02'){
        $rowTarget['february'] += $targetRow['target_amt'];
    }

    if($month == '03'){
        $rowTarget['march'] += $targetRow['target_amt'];
    }
}
$target = $rowTarget[$mName];
?>





<tr style="background:#0b5ed7;color:#fff;">
<td>Incentive of <?php echo display_usernamebyuserid($user_id);?></td>

<?php

$monthMap = [
    '04' => 'april', '05' => 'may', '06' => 'june', '07' => 'july',
    '08' => 'august', '09' => 'september', '10' => 'october',
    '11' => 'november', '12' => 'december',
    '01' => 'january', '02' => 'february', '03' => 'march'
];

$onePercentTotal = 0;

if(!isset($month_total_incentive)){
    $month_total_incentive = [];
}

foreach($monthMap as $mKey => $mName){

    $target = $rowTarget[$mName];
	//print_r($target);
    $sales  = $monthsrep[$mKey];
    $net    = $sales - $row_emp_exp_team[$mName];

    if($sales >= $target){
        $percent = $inc_above[$mKey];
    } else {
        $percent = $inc_below[$mKey];
    }

    $incentive = ($net * $percent) / 100;
	
	 $monthly_incentive[$user_id][$mKey] = $incentive;
	 
	  if(!isset($month_total_incentive[$mKey])){
        $month_total_incentive[$mKey] = 0;
    }
	$month_total_incentive[$mKey] += $incentive;

    $onePercentTotal += $incentive; 

   
    echo "<td>
            ".number_format($incentive,2)."<br>
            <small style='color:yellow;'>(".$percent."%)</small>
          </td>";
}
?>

<td>
<b><?= number_format($onePercentTotal,2) ?></b>
</td>
</tr>


<?php 

 }
 
?>

 
  <tr>
<td><b>Total Incentive Amt</b></td>
<td><b><?= number_format($final_incentive_monthly['04'] + $month_total_incentive['04'],2);?></b></td>
<td><b><?= number_format($final_incentive_monthly['05'] + $month_total_incentive['05'],2);?></b></td>
<td><b><?= number_format($final_incentive_monthly['06'] + $month_total_incentive['06'],2);?></b></td>
<td><b><?= number_format($final_incentive_monthly['07'] + $month_total_incentive['07'],2);?></b></td>
<td><b><?= number_format($final_incentive_monthly['08'] + $month_total_incentive['08'],2);?></b></td>
<td><b><?= number_format($final_incentive_monthly['09'] + $month_total_incentive['09'],2);?></b></td>
<td><b><?= number_format($final_incentive_monthly['10'] + $month_total_incentive['10'],2);?></b></td>
<td><b><?= number_format($final_incentive_monthly['11'] + $month_total_incentive['11'],2);?></b></td>
<td><b><?= number_format($final_incentive_monthly['12'] + $month_total_incentive['12'],2);?></b></td>
<td><b><?= number_format($final_incentive_monthly['01'] + $month_total_incentive['01'],2);?></b></td>
<td><b><?= number_format($final_incentive_monthly['02'] + $month_total_incentive['02'],2);?></b></td>
<td><b><?= number_format($final_incentive_monthly['03'] + $month_total_incentive['03'],2);?></b></td>
</tr>
 


<?php 
}
?>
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





