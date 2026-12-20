<!DOCTYPE html>
<?php
include_once "chklogin.php";


// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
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
	
	$all_users = array();
	function getTeamMembers($manager_sno, $month, $year, $conn, &$all_users)
{
    $qry = "
    SELECT u.sno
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
        $all_users[] = $row['sno'];

        // Is member ke niche jo members hain unko bhi lao
        getTeamMembers(
            $row['sno'],
            $month,
            $year,
            $conn,
            $all_users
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


$company_id = $_SESSION['company_id'];
		
		$selected_month1 = (int)$selected_month;
		  $qry_sel = "select * from tbl_wave_off where company_id = '$company_id' and month='$selected_month1' and year ='$selected_year' order by id ASC Limit 1";
			$rs_sel = mysqli_query($conn,$qry_sel);
			$row_sel = mysqli_fetch_assoc($rs_sel);
			$individual_amt = isset($row_sel['individual_amount']) ? $row_sel['individual_amount'] : 0;
$team_amount       = isset($row_sel['team_amount']) ? $row_sel['team_amount'] : 0;
$floor_amount      = isset($row_sel['floor_amount']) ? $row_sel['floor_amount'] : 0;
   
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
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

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
            <h1 style="float:left;">Monthly Sales Driver MIS</h1>
		 </div>
		 </div>
		 
		 
		<div class="row">
			<form class="mart15" method="get" action="monthly_sales_driver.php" style="float:right; width:100%">
			
<?php 
$currentMonth = date('m');


$selectedMonth = isset($_GET['select_month']) && $_GET['select_month'] != '' 
    ? $_GET['select_month'] 
    : $currentMonth;
?>

<div class="col-md-3">
    <div class="form-group">
        <select name="select_month" class="form-control select2" required>

            <option value="01" <?= ($selectedMonth == '01') ? 'selected' : '' ?>>January</option>
            <option value="02" <?= ($selectedMonth == '02') ? 'selected' : '' ?>>February</option>
            <option value="03" <?= ($selectedMonth == '03') ? 'selected' : '' ?>>March</option>
            <option value="04" <?= ($selectedMonth == '04') ? 'selected' : '' ?>>April</option>
            <option value="05" <?= ($selectedMonth == '05') ? 'selected' : '' ?>>May</option>
            <option value="06" <?= ($selectedMonth == '06') ? 'selected' : '' ?>>June</option>
            <option value="07" <?= ($selectedMonth == '07') ? 'selected' : '' ?>>July</option>
            <option value="08" <?= ($selectedMonth == '08') ? 'selected' : '' ?>>August</option>
            <option value="09" <?= ($selectedMonth == '09') ? 'selected' : '' ?>>September</option>
            <option value="10" <?= ($selectedMonth == '10') ? 'selected' : '' ?>>October</option>
            <option value="11" <?= ($selectedMonth == '11') ? 'selected' : '' ?>>November</option>
            <option value="12" <?= ($selectedMonth == '12') ? 'selected' : '' ?>>December</option>

        </select>
    </div>
</div>
					
					<?php 
$currentYear = date("Y");
$selectedYear = isset($_GET['select_year']) && $_GET['select_year'] != '' 
    ? $_GET['select_year'] 
    : $currentYear;
?>

<div class="col-md-3">
    <div class="form-group">
        <select name="select_year" class="form-control select2" required>

            <?php
            for($year = $currentYear; $year >= 2020; $year--){
            ?>
                <option value="<?= $year ?>" <?= ($year == $selectedYear) ? 'selected' : '' ?>>
                    <?= $year ?>
                </option>
            <?php } ?>

        </select>
    </div>
</div>
					
							<?php 
$selectedUser = isset($_GET['select_order_by']) ? $_GET['select_order_by'] : '';
?>

<div class="col-md-3">
    <div class="form-group">
        <select name="select_order_by" class="form-control select2">

            <option value="">--Sales Person--</option>

            <?php 
            $qry_invoice = "SELECT sno, display_username, userid 
                            FROM user 
                            WHERE company = '".$_SESSION['company']."' 
                            ORDER BY display_username ASC";

            $row_rs = mysqli_query($conn, $qry_invoice);

            while($row_inv = mysqli_fetch_assoc($row_rs)){

                $selected = ($selectedUser == $row_inv['sno']) ? 'selected' : '';
            ?>
                <option value="<?= $row_inv['sno'] ?>" <?= $selected ?>>
                    <?= $row_inv['display_username'] ?> (<?= $row_inv['userid'] ?>)
                </option>
            <?php } ?>

        </select>
    </div>
</div>
							
					<div class="col-md-3">
					<button class="btn btn-primary" name="submit" type="submit">Submit</button>
					</div>
		</form>
		</div>
		<?php if(has_permissions('incentive_enhance_export')){?>
		<div class="row">
            <div class="col-md-12">
             <form action="download_sales_driver.php" method="get"> 
			 <input type ="hidden" name="select_month" value="<?php echo $_GET['select_month'];?>">
			 <input type ="hidden" name="select_year" value="<?php echo $_GET['select_year'];?>">
			 <input type ="hidden" name="select_order_by" value="<?php echo $_GET['select_order_by'];?>">
			 <input type="hidden" name="submit" value="<?php echo isset($_GET['submit']) ? 1 : 0; ?>">
			  <button type="submit" class="dow-btn" title="All Data" value="Export Customer Details" style="float:right"><i class="fa fa-download"></i></button>
			</form>
          </div> 
         </div>
		<?php } ?>
		
        </section>

<style>
#lead_info_wrapper {
    overflow: hidden;
}

.dataTables_wrapper .dataTables_scroll {
    overflow: auto;
}

/* Freeze first 2 columns (Sno + Name) */
#lead_info th:nth-child(1),
#lead_info td:nth-child(1),
#lead_info th:nth-child(2),
#lead_info td:nth-child(2),
#lead_info th:nth-child(3),
#lead_info td:nth-child(3) {
    position: sticky;
    left: 0;
    background: #fff;
    z-index: 2;
}

#lead_info th:nth-child(2),
#lead_info td:nth-child(2) {
    left: 60px; 
}

#lead_info th:nth-child(3),
#lead_info td:nth-child(3) {
    left: 60px; 
}

/* Header fix */
#lead_info thead th {
    position: sticky;
    top: 0;
    background: #fff;
    z-index: 3;
}
</style>


<style>

.report-table-wrapper{
    width:100%;
    overflow-x:auto;
    max-height:1500px;
    overflow-y:auto;
}

.report-table{
    border-collapse: separate;
    border-spacing:0;
    min-width:max-content;
}

.report-table th,
.report-table td{
    white-space: nowrap;
    padding:10px;
    border:1px solid #ddd;
    background:#fff;
}

/* HEADER FIX */

.report-table thead th{
    position: sticky;
    top: 0;
    z-index: 5;
    background:#f5f5f5;
}

/* S.NO FIX */

.report-table th:nth-child(1),
.report-table td:nth-child(1){
    position: sticky;
    left: 0;
    z-index: 6;
    background: #f5f5f5;
    width:70px;
    min-width:70px;
    max-width:70px;
}

.report-table th:nth-child(2),
.report-table td:nth-child(2){
    position: sticky;
    left:70px;
    z-index: 6;
    background:#fff;
    width:300px;
    min-width:300px;
    max-width:300px;
}

.report-table th:nth-child(3),
.report-table td:nth-child(3){
    position: sticky;
    left:370px; /* 70 + 300 */
    z-index: 6;
    background:#fff;
    width:180px;
    min-width:180px;
}



/* TOP LEFT CORNER */

.report-table thead th:nth-child(1),
.report-table thead th:nth-child(2),
.report-table thead th:nth-child(3){
    z-index: 10;
}

</style>


        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                  
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Monthly Sales Driver MIS
                                </div>
								
			

                            </div>
                            <div class="portlet-body">
                                
                              <div class="table-scrollable" >
								<div class="table-responsive custom-freeze-table">
                                       <div class="report-table-wrapper">
							<table class="report-table">
<thead>
<tr>
    <th>Sno</th>
    <th>Name</th>
    <th>Date of Joining</th>
    <th>Status</th>
    <th>Fixed Target Amount</th>
    <th>Variable Target Amount</th>
    <th>Total Target Amount</th>
    <th>Fresh Amount</th>
    <th>Sales Amount</th>
    <th>Associate Payments (Broker)</th>
    <th>Net Sale</th>
    <th>Ticket Created Count</th>
    <th>Achieved Target(%)</th>
    <th>Incentive Details</th>
    <th>CREDIT NOTE</th>
   <!-- <th>Refund Amount</th>-->
    <th>Net Sale of person</th>
   

    
</tr>
</thead>

<tbody>

<?php 




// NEW CONDTION FOR WAVE OFF FOR FLOOR CONDTION  

 $gettargets = "
SELECT emp_id, target_amt
FROM emp_target 
WHERE month = '$selected_month' 
AND year = '$selected_year'
AND company_id = '".$_SESSION['company_id']."'
";

$rs_targets = mysqli_query($conn, $gettargets);


// TOTALS
$totalTarget  = 0;
$totalSales   = 0;
$totalExpense = 0;

$monthly_sales_amount_join = array(
    '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
    '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
);

$monthly_expense_amount_join = array(
    '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
    '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
);

$total_fixed_target_amt = 0; 
$total_variable_target_amt = 0; 
$total_target_target_amt = 0; 
while($rowTargetData = mysqli_fetch_assoc($rs_targets)){

    $targetEmpId = $rowTargetData['emp_id'];
	
	// echo "<pre>";
	//echo $targetEmpId . "<br>";
	


    // USER ID
    $qryUserIdFetch = "SELECT userid FROM user WHERE sno = '$targetEmpId'";
    $rsUserIdFetch = mysqli_query($conn,$qryUserIdFetch);
    $rowUserIdFetch = mysqli_fetch_assoc($rsUserIdFetch);

    $targetUserId = $rowUserIdFetch['userid'];


    // JOIN DATE
    $qryEmployeeJoinDate = "
    SELECT join_date 
    FROM employee 
    WHERE company = '".$_SESSION['company']."' 
    AND eid = '".$targetUserId."'
    ";

    $rsEmployeeJoinDate = mysqli_query($conn, $qryEmployeeJoinDate);
    $rowEmployeeJoinDate = mysqli_fetch_assoc($rsEmployeeJoinDate);

    $employeeJoinDate = date('Y-m-d', strtotime($rowEmployeeJoinDate['join_date']));


    /*
    ===========================
    SALES CALCULATION (FIXED)
    ===========================
    */

    $qrySupportTickets = "
    SELECT * 
    FROM support_tktdetails 
    WHERE add_by = '".$targetEmpId."'
    AND company_id ='".$_SESSION['company_id']."'
    AND DATE(date) >= '$employeeJoinDate'
    ";

    $rsSupportTickets = mysqli_query($conn, $qrySupportTickets);

    while($rowSupportTicket = mysqli_fetch_assoc($rsSupportTickets)){

        // ticket id fix
        if ($rowSupportTicket['sub_ticket']) {

            if ($rowSupportTicket['sub_ticket'] == ' A') {
                $finalTicketId = trim($rowSupportTicket['tkt_id'].$rowSupportTicket['sub_ticket']);
            } else {
                $finalTicketId = trim($rowSupportTicket['sub_ticket']);
            }

        } else {
            $finalTicketId = trim($rowSupportTicket['tkt_id']);
        }


        // SALES PRE
        // $qrySalesPre = "
        // SELECT maxid, rate 
        // FROM sales_pre 
        // WHERE ticket_id = '$finalTicketId'
        // ";
		
		$qrySalesPre = "SELECT maxid, rate, milestone_stage 
FROM sales_pre
WHERE ticket_id = '$finalTicketId'
AND milestone_stage IS NOT NULL
AND milestone_stage <> ''
AND milestone_stage NOT IN ('Legal Heir','Stamp Paper','Gazette','Sucession')";

        $rsSalesPre = mysqli_query($conn, $qrySalesPre);

        while($rowSalesPre = mysqli_fetch_assoc($rsSalesPre)){

            $salesMaxId = $rowSalesPre['maxid'];
            $salesRate  = $rowSalesPre['rate'];

            // SALES TABLE (your query kept SAME)
            $qry_sales_join = "
            SELECT p_date
            FROM sales
            WHERE maxid = '".$salesMaxId."'
            AND MONTH(p_date) = '".$selected_month."'
            AND YEAR(p_date) = '".$selected_year."'
            AND company = '".$_SESSION['company']."'
            ";

            $rs_sales_join = mysqli_query($conn, $qry_sales_join);

            while($row_sales_join = mysqli_fetch_assoc($rs_sales_join)){

                $sales_month_join = date('m', strtotime($row_sales_join['p_date']));

                if(isset($monthly_sales_amount_join[$sales_month_join])){
                    $monthly_sales_amount_join[$sales_month_join] += $salesRate;
                }

                $totalSales += $salesRate;
            }
        }
    }


    /*
    ===========================
    EXPENSE CALCULATION (FIXED)
    ===========================
    */

    // $qryExpense = "
    // SELECT SUM(e.amt) AS total_expense_amount
    // FROM emp_expenses e
    // JOIN support_tktdetails s
    // ON e.ticket_id =
    // CASE
        // WHEN s.sub_ticket = ' A' THEN CONCAT(s.tkt_id,'A')
        // WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
        // ELSE s.sub_ticket
    // END
    // WHERE s.add_by = '".$targetEmpId."'
    // AND DATE(s.date) >= '".$employeeJoinDate."'
    // AND e.type = 'Commissions and fees'
    // AND MONTH(e.date) = '".$selected_month."'
    // AND YEAR(e.date) = '".$selected_year."'
    // ";
	
	$qryExpense = "
    SELECT SUM(pp.amt) AS total_expense_amount

    FROM purchase_pre pp

    INNER JOIN purchase p
        ON pp.maxid = p.maxid

    INNER JOIN support_tktdetails s
        ON pp.ticket_id =
        CASE
            WHEN s.sub_ticket = ' A' THEN CONCAT(s.tkt_id,'A')
            WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
            ELSE s.sub_ticket
        END

    WHERE s.add_by = '".$targetEmpId."'
    AND DATE(s.date) >= '".$employeeJoinDate."'

    AND pp.acc_n = 'Commissions and fees'

    AND MONTH(p.p_date) = '".$selected_month."'
    AND YEAR(p.p_date) = '".$selected_year."'
    ";

    $rsExpense = mysqli_query($conn,$qryExpense);
    $rowExpense = mysqli_fetch_assoc($rsExpense);

    $totalExpense += $rowExpense['total_expense_amount'];

    $monthly_expense_amount_join[str_pad($selected_month,2,'0',STR_PAD_LEFT)]
        += $rowExpense['total_expense_amount'];

    /*
    ===========================
    TARGET
    ===========================
    */
    $totalTarget += $rowTargetData['target_amt'];
}


/*
===========================
FINAL OUTPUT
===========================
*/

$monthNames = array(
    '04'=>'April','05'=>'May','06'=>'June','07'=>'July',
    '08'=>'August','09'=>'September','10'=>'October','11'=>'November',
    '12'=>'December','01'=>'January','02'=>'February','03'=>'March'
);


// SALES
// echo "<h2>SALES</h2>";
// foreach($monthNames as $k => $v){

    // $val = isset($monthly_sales_amount_join[$k]) 
           // ? $monthly_sales_amount_join[$k] 
           // : 0;

    // echo $v." : ".$val."<br>";
// }


// EXPENSE
// echo "<h2>EXPENSE</h2>";
// foreach($monthNames as $k => $v){

    // $val = isset($monthly_expense_amount_join[$k]) 
           // ? $monthly_expense_amount_join[$k] 
           // : 0;

    // echo $v." : ".$val."<br>";
// }


// NET
// echo "<h2>NET SALES</h2>";
// foreach($monthNames as $k => $v){

    // $sale = isset($monthly_sales_amount_join[$k]) 
            // ? $monthly_sales_amount_join[$k] 
            // : 0;

    // $exp  = isset($monthly_expense_amount_join[$k]) 
            // ? $monthly_expense_amount_join[$k] 
            // : 0;

    // $net = $sale - $exp;

    // echo $v." : ".$net."<br>";
// }


// FINAL TOTALS
// echo "<hr>";

// echo "TOTAL TARGET : ".$totalTarget."<br>";
// echo "TOTAL SALES  : ".$totalSales."<br>";
// echo "TOTAL EXP    : ".$totalExpense."<br>";

// echo "NET TOTAL    : ".($totalSales - $totalExpense)."<br>";

$net_sale_difference = $totalSales - $totalExpense;
 $sale_target_diff = $net_sale_difference - $totalTarget;
//echo $floor_amount ;





 $getTargetQuery_new = "
SELECT emp_id
FROM emp_target 
WHERE month = '$selected_month' 
AND year = '$selected_year'
AND company_id = '".$_SESSION['company_id']."'
AND target_amt IS NOT NULL
AND target_amt != '0'
";

$rsTarget_new = mysqli_query($conn, $getTargetQuery_new);

$targetEmpIds = array();

while($rowTarget_new = mysqli_fetch_assoc($rsTarget_new)){
    $targetEmpIds[] = $rowTarget_new['emp_id'];
}
$targetEmpIdsString = "'".implode("','", $targetEmpIds)."'";
?>

<?php 

$resigned_emp_ids = array();

$getresemp = "SELECT eid 
              FROM employee 
              WHERE status='Resigned' 
              AND company='".$_SESSION['company']."'";

$rsresemp = mysqli_query($conn, $getresemp);

while($rowresemp = mysqli_fetch_assoc($rsresemp)){
    $resigned_emp_ids[] = $rowresemp['eid'];
}
//$not_in = implode("','", $resigned_emp_ids);

$notInCondition = '';

if(!empty($resigned_emp_ids)){
    $notInCondition = " AND userid NOT IN ('" . implode("','", $resigned_emp_ids) . "')";
}



$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if($page < 1){
    $page = 1;
}

$limit = 100;
$offset = ($page - 1) * $limit;
if(empty($_GET['select_order_by'])){
$total_qry = "SELECT COUNT(*) as total 
FROM user 
WHERE user_status ='Active' 
AND company_id ='".$_SESSION['company_id']."' AND sno IN($targetEmpIdsString) $notInCondition";
}
else{

  $qry_all_users = "
SELECT reporting_level
FROM team_management
WHERE reporting_manager='".$_GET['select_order_by']."'
AND month='".(int)$selected_month1."'
AND year='$selected_year'
LIMIT 1";
$rs_all_users  = mysqli_query($conn,$qry_all_users);
$row_all_users = mysqli_fetch_assoc($rs_all_users);
$reporting_level_search = $row_all_users['reporting_level'];

	if($reporting_level_search > 1){
		 $max_level_search = $reporting_level_search - 1;

    
	
	getTeamMembers(
    $_GET['select_order_by'],
    $selected_month1,
    $selected_year,
    $conn,
    $all_users
);
	
	}
	
	$user_sno = $all_users;
	$search_sno = $_GET['select_order_by'];
$user_sno[] = $search_sno;
$user_sno_str = "'" . implode("','", array_unique($user_sno)) . "'";
	
$total_qry = "SELECT COUNT(*) as total 
FROM user 
WHERE sno IN ($user_sno_str) 
AND company_id ='".$_SESSION['company_id']."' AND sno IN($targetEmpIdsString)";	
}

$rs_total = mysqli_query($conn, $total_qry);
$row_total = mysqli_fetch_assoc($rs_total);

$total_records = $row_total['total'];
$total_pages = ceil($total_records / $limit);


$i = 1;

if(!empty($_GET['select_order_by'])){
	
	 $qry_all_users = "
SELECT reporting_level
FROM team_management
WHERE reporting_manager='".$_GET['select_order_by']."'
AND month='".(int)$selected_month1."'
AND year='$selected_year'
LIMIT 1";
$rs_all_users  = mysqli_query($conn,$qry_all_users);
$row_all_users = mysqli_fetch_assoc($rs_all_users);
$reporting_level_search = $row_all_users['reporting_level'];

	if($reporting_level_search > 1){
		 $max_level_search = $reporting_level_search - 1;


getTeamMembers(
    $_GET['select_order_by'],
    $selected_month1,
    $selected_year,
    $conn,
    $all_users
);

	}
	
	$user_sno = $all_users;
	$search_sno = $_GET['select_order_by'];
$user_sno[] = $search_sno;
$user_sno_str = "'" . implode("','", array_unique($user_sno)) . "'";
// echo $user_sno_str;

$qry_users = "select sno,display_username,userid from user where sno IN ($user_sno_str) and company_id ='".$_SESSION['company_id']."' AND sno IN($targetEmpIdsString) order by display_username ASC";
}
else{
  $qry_users = "select sno,display_username,userid from user where user_status ='Active' and company_id ='".$_SESSION['company_id']."' AND sno IN($targetEmpIdsString) $notInCondition ORDER BY display_username ASC LIMIT $offset, $limit";	
}
$rs_users = mysql_query($qry_users,$db);

while($row_user = mysql_fetch_assoc($rs_users)){
	

	$qry_inv = "select Distinct(order_by) from invoice where order_by ='".$row_user['userid']."' AND company ='".$_SESSION['company']."'";
	$rs_inv = mysqli_query($conn,$qry_inv);
	$row_inv = mysqli_fetch_assoc($rs_inv);
	
	$order_by = $row_inv['order_by'];
	
	// echo "<br>";
	// echo $order_by;
	
	

    // =========================================
    // REPORTING MANAGER ID
    // =========================================

    $reporting_manager_id = $row_user['sno'];

    // =========================================
    // TEAM MONTH STATUS DEFAULT
    // =========================================

    $teamMonthStatus = true;

    // =========================================
    // TEAM INCENTIVE QUERY
    // =========================================

     $qry_team_incentive = "
    SELECT 
        incentive_percentage,
        incentive_percentage_below
    FROM team_incentive
    WHERE reporting_manager = '".$reporting_manager_id."'
    AND year = '".$selected_year."'
    AND month = '".$selected_month1."'
    ";

    $rs_team_incentive = mysqli_query($conn, $qry_team_incentive);

    $team_incentive_above = 0;
    $team_incentive_below = 0;

    if($row_team_incentive = mysqli_fetch_assoc($rs_team_incentive)){

        $team_incentive_above = $row_team_incentive['incentive_percentage'];

        $team_incentive_below = $row_team_incentive['incentive_percentage_below'];
    }

    // =========================================
    // TEAM MEMBERS
    // =========================================

     $qry_team_members = "
    SELECT user_sno, userid
    FROM team_management
    WHERE reporting_manager='".$reporting_manager_id."'  AND year = '".$selected_year."'
    AND month = '".$selected_month1."'
    ";

    $rs_team_members = mysqli_query($conn,$qry_team_members);
	
	if(mysqli_num_rows($rs_team_members) == 0){
    $teamMonthStatus = false;
}

    while($row_team_member = mysqli_fetch_assoc($rs_team_members)){

        // =========================================
        // MEMBER DETAILS
        // =========================================

        $team_member_sno = $row_team_member['user_sno'];

        $team_member_userid = $row_team_member['userid'];

        // =========================================
        // SALES ARRAY
        // =========================================

        $monthly_sales_amount = array(
            '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
            '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
        );

        // =========================================
        // USER DETAILS
        // =========================================

        $qry_user_details = "
        SELECT display_username, userid
        FROM user
        WHERE sno = '".$team_member_sno."'
        ";

        $rs_user_details = mysql_query($qry_user_details, $db);

        $row_user_details = mysql_fetch_assoc($rs_user_details);

        // =========================================
        // EMPLOYEE JOIN DATE
        // =========================================

        $qry_employee_details = "
        SELECT join_date
        FROM employee
        WHERE company = '".$_SESSION['company']."'
        AND eid = '".$row_user_details['userid']."'
        ";

        $rs_employee_details = mysqli_query($conn, $qry_employee_details);

        $row_employee_details = mysqli_fetch_assoc($rs_employee_details);

        $employee_join_date = date('Y-m-d', strtotime($row_employee_details['join_date']));

        // =========================================
        // TARGET QUERY
        // =========================================

        $qry_employee_target = "
        SELECT target_amt
        FROM emp_target
        WHERE month = '".$selected_month."'
        AND year = '".$selected_year."'
        AND emp_id = '".$team_member_sno."'
        ";

        $rs_employee_target = mysql_query($qry_employee_target, $db);

        $row_employee_target = mysql_fetch_assoc($rs_employee_target);

        $employee_target_amount = $row_employee_target['target_amt'];

        // =========================================
        // TICKETS
        // =========================================

        $qry_support_ticket = "
        SELECT *
        FROM support_tktdetails
        WHERE add_by = '".$team_member_sno."'
        AND company_id ='".$_SESSION['company_id']."'
        AND DATE(date) >= '".$employee_join_date."'
        ";

        $rs_support_ticket = mysqli_query($conn, $qry_support_ticket);

        while($row_support_ticket = mysqli_fetch_assoc($rs_support_ticket)){

            // =========================================
            // TICKET ID
            // =========================================

            if ($row_support_ticket['sub_ticket']) {

                if ($row_support_ticket['sub_ticket'] == ' A') {

                    $ticket_id = trim($row_support_ticket['tkt_id'].$row_support_ticket['sub_ticket']);

                } else {

                    $ticket_id = trim($row_support_ticket['sub_ticket']);
                }

            } else {

                $ticket_id = trim($row_support_ticket['tkt_id']);
            }

            // =========================================
            // SALES PRE
            // =========================================

            // $qry_sales_pre = "
            // SELECT maxid, rate
            // FROM sales_pre
            // WHERE ticket_id = '".$ticket_id."'
            // ";
			
			$qry_sales_pre = "SELECT maxid, rate, milestone_stage 
FROM sales_pre
WHERE ticket_id = '$ticket_id'
AND milestone_stage IS NOT NULL
AND milestone_stage <> ''
AND milestone_stage NOT IN ('Legal Heir','Stamp Paper','Gazette','Sucession')";

            $rs_sales_pre = mysqli_query($conn, $qry_sales_pre);

            while($row_sales_pre = mysqli_fetch_assoc($rs_sales_pre)){

                $sales_maxid = $row_sales_pre['maxid'];

                $sales_rate = $row_sales_pre['rate'];

                // =========================================
                // SALES
                // =========================================

                $qry_sales = "
                SELECT p_date
                FROM sales
                WHERE maxid = '".$sales_maxid."'
                AND MONTH(p_date) = '".$selected_month."'
                AND YEAR(p_date) = '".$selected_year."'
                AND company = '".$_SESSION['company']."'
                ";

                $rs_sales = mysqli_query($conn, $qry_sales);

                while($row_sales = mysqli_fetch_assoc($rs_sales)){

                    $sales_month = date('m', strtotime($row_sales['p_date']));

                    if(isset($monthly_sales_amount[$sales_month])){

                        $monthly_sales_amount[$sales_month] += $sales_rate;
                    }
                }
            }
        }

        // =========================================
        // EXPENSE QUERY
        // =========================================

        // $qry_team_member_expense = "

        // SELECT
        // SUM(e.amt) AS total_expense_amount

        // FROM emp_expenses e

        // JOIN support_tktdetails s
        // ON e.ticket_id =
        // CASE
            // WHEN s.sub_ticket = 'A' THEN CONCAT(s.tkt_id,'A')
            // WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
            // ELSE s.sub_ticket
        // END

        // WHERE s.add_by = '".$team_member_sno."'
        // AND DATE(s.date) >= '".$employee_join_date."'
        // AND e.type = 'Commissions and fees'
        // AND MONTH(e.date) = '".$selected_month."'
        // AND YEAR(e.date) = '".$selected_year."'

        // ";
		
		$qry_team_member_expense = "

SELECT
    SUM(pp.amt) AS total_expense_amount

FROM purchase_pre pp

INNER JOIN purchase p
    ON pp.maxid = p.maxid

INNER JOIN support_tktdetails s
    ON pp.ticket_id =
    CASE
        WHEN s.sub_ticket = ' A' THEN CONCAT(s.tkt_id,'A')
        WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
        ELSE s.sub_ticket
    END

WHERE s.add_by = '".$team_member_sno."'
AND DATE(s.date) >= '".$employee_join_date."'
AND pp.acc_n = 'Commissions and fees'
AND MONTH(p.p_date) = '".$selected_month."'
AND YEAR(p.p_date) = '".$selected_year."'

";

        $rs_team_member_expense = mysqli_query($conn,$qry_team_member_expense) or die(mysqli_error($conn));

        $row_team_member_expense = mysqli_fetch_assoc($rs_team_member_expense);

        $total_expense_amount = $row_team_member_expense['total_expense_amount'];

        // =========================================
        // FINAL TEAM CHECK
        // =========================================

        $current_month_sales = $monthly_sales_amount[$selected_month];

        $current_month_net_achieved = $current_month_sales - $total_expense_amount;

         $current_month_difference = $current_month_net_achieved - $employee_target_amount;

        // agar ek bhi employee fail hua
        if($current_month_difference < $team_amount){

            $teamMonthStatus = false;
        }
    }

    // =========================================
    // FINAL RESULT
    // =========================================

    // if($teamMonthStatus == true){

        // echo "TEAM CONDITION TRUE";

    // } else {

        // echo "TEAM CONDITION FALSE";
    // }



	
	
	//new concept for tl atl incentive 
	
	$person_id = $row_user['sno'];

    // user level
    $qry_team = "SELECT user_level 
    FROM team_management 
    WHERE user_sno ='$person_id' AND year = '".$selected_year."'
    AND month = '".$selected_month1."' 
    ORDER BY id DESC LIMIT 1";

    $rs_team = mysqli_query($conn,$qry_team);
    $row_team = mysqli_fetch_assoc($rs_team);
    $user_level = $row_team['user_level'];

    // incentive %
    $inc_above = 0;
    $inc_below = 0;
	
	 $qry_inc_percentage = "SELECT incentive_percentage, incentive_percentage_below,incentive_slabs 
        FROM team_incentive 
        WHERE reporting_manager = '$person_id'
        AND month='$selected_month' 
        AND year ='$selected_year'";

        $rs_inc = mysqli_query($conn, $qry_inc_percentage);
        $row_inc = mysqli_fetch_assoc($rs_inc);

        if($row_inc){
            $inc_above = $row_inc['incentive_percentage'];
            $inc_below = $row_inc['incentive_percentage_below'];
			
			$inc_slabs = json_decode($row_inc['incentive_slabs'],true);
        }

  

    // reporting users
    $qry_reporting = "SELECT user_sno,userid 
    FROM team_management 
    WHERE reporting_manager='$person_id' AND year = '".$selected_year."'
    AND month = '".$selected_month1."'";

    $rs_reporting = mysqli_query($conn,$qry_reporting);
	
	$team_data = array();
$grand_total_target_team = 0;
$grand_net_sales = 0;

$team_members = array();
    while($row_reporting = mysqli_fetch_assoc($rs_reporting)){

        $user_sno = $row_reporting['user_sno'];
        $user_id = $row_reporting['userid'];
		// echo "<br>";
		// echo display_usernamebyuserid($user_id);
		 $employee_name = display_usernamebyuserid($user_id);

        // user details
        $getUserQuery = "SELECT display_username, userid 
        FROM user WHERE sno = '$user_sno'";

        $rsUser = mysqli_query($conn,$getUserQuery);
        $rowUser = mysqli_fetch_assoc($rsUser);

        // joining date
        $getEmployeeQuery = "SELECT join_date 
        FROM employee 
        WHERE company = '".$_SESSION['company']."' 
        AND eid = '".$rowUser['userid']."'";

        $rsEmployee = mysqli_query($conn, $getEmployeeQuery);
        $rowEmployee = mysqli_fetch_assoc($rsEmployee);

        $dateOfJoining = '';
        if(!empty($rowEmployee['join_date'])){
            $dateOfJoining = date('Y-m-d', strtotime($rowEmployee['join_date']));
        }




$getTotalTargetQuery = "
SELECT 
    SUM(target_amt) AS total_target
FROM emp_target
WHERE month = '$selected_month'
AND year = '$selected_year'
AND emp_id = '".$user_sno."'";

$rsTotalTarget = mysql_query($getTotalTargetQuery,$db);

$row = mysql_fetch_assoc($rsTotalTarget);

$total_target = !empty($row['total_target']) 
    ? $row['total_target'] 
    : 0;
	
	//print_r($total_target); 
	
	
	// $team_members[] = array(
        // 'employee_name' => $employee_name,
        // 'target_amount' => $total_target
    // );

$grand_total_target_team += $total_target;


       $sales = 0;

         $getTicketsQuery = "
        SELECT *
        FROM support_tktdetails 
        WHERE add_by = '".$user_sno."'
        AND company_id ='".$_SESSION['company_id']."'
        AND DATE(date) >= '$dateOfJoining'
        ";

        $rsTickets = mysqli_query($conn, $getTicketsQuery);

        while($rowTicket = mysqli_fetch_assoc($rsTickets)){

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

                  $getSalesQuery = "
                SELECT p_date
                FROM sales 
                WHERE maxid = '$maxId'
                AND DATE_FORMAT(p_date,'%m') = '$selected_month' and DATE_FORMAT(p_date,'%Y') = '$selected_year'
                AND company = '".$_SESSION['company']."'
                ";

                $rsSales = mysqli_query($conn, $getSalesQuery);

                while($rowSales = mysqli_fetch_assoc($rsSales)){

                    $sales += $rateValue;
                }
            }
        }
		
		

		
		$qry_emp_exp_team = "

SELECT SUM(pp.amt) AS total

FROM purchase_pre pp

INNER JOIN purchase p
    ON pp.maxid = p.maxid

INNER JOIN support_tktdetails s 
    ON pp.ticket_id = 
    CASE 
        WHEN s.sub_ticket = ' A' THEN CONCAT(s.tkt_id,'A')
        WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' 
            THEN s.tkt_id
        ELSE s.sub_ticket
    END

WHERE s.add_by = '".$user_sno."'

AND DATE(s.date) >= '$dateOfJoining'

AND pp.acc_n = 'Commissions and fees'

AND DATE_FORMAT(p.p_date,'%m') = '$selected_month'
AND DATE_FORMAT(p.p_date,'%Y') = '$selected_year'

";

        $result_emp_exp_team = mysqli_query(
            $conn,
            $qry_emp_exp_team
        );

        $expense = $row_emp_exp_team['total'];
		
		
		 $net = $sales - $expense;
		  $grand_net_sales += $net;



		
		//total of every employee ends here 
		
		 $getTargetQuery = "SELECT target_amt 
    FROM emp_target 
    WHERE month = '$selected_month' 
    AND year = '$selected_year'
    AND emp_id = '".$user_sno."'";

    $rsTarget  = mysqli_query($conn, $getTargetQuery);
    $rowTarget = mysqli_fetch_assoc($rsTarget);

    // only target_amt value
    $totalTarget = !empty($rowTarget['target_amt']) 
        ? $rowTarget['target_amt'] 
        : 0;

  //  echo $rowUser['display_username'].' - '.$totalTarget.'<br>';

        // milestone totals
        $total_milestone_amt_in = 0;
        $final_payment_amt = 0;
        $legal_heir_amt = 0;
        $gazette_amt = 0;
        $sucession_amt = 0;
        $stamp_paper_amt = 0;
        $no_milestone_amt = 0;
      
        // $total_fresh_amount = 0;
        // $total_netsale_amount = 0;
        // $total_expense_amount = 0;
        // $total_final_sle = 0;
		
		

        $milestone_totals_in = array(
            'fresh'=>0,'ISR Forms'=>0,'RTA Confirmation'=>0,'SRN Filing'=>0,
            'SRN Approved'=>0,'Within 30 Days'=>0,'Within 60 Days'=>0,
            'Within 90 Days'=>0,'Within 120 Days'=>0,'Within 150 Days'=>0,
            'Within 180 Days'=>0,'Final Payment'=>0,'Legal Heir'=>0,
            'Stamp Paper'=>0,'Gazette'=>0,'Sucession'=>0,'NO MILESTONE'=>0
        );

        // tickets
        $getTicketsQuery = "SELECT * 
        FROM support_tktdetails 
        WHERE add_by = '".$user_sno."'
        AND company_id ='".$_SESSION['company_id']."'";

        if(!empty($dateOfJoining)){
            $getTicketsQuery .= " AND DATE(date) >= '$dateOfJoining'";
        }

        $rsTickets = mysqli_query($conn, $getTicketsQuery);

        while($rowTicket = mysqli_fetch_assoc($rsTickets)){

            // ticket id
            if ($rowTicket['sub_ticket']) {
                if (trim($rowTicket['sub_ticket']) == 'A') {
                    $ticketId = trim($rowTicket['tkt_id'].$rowTicket['sub_ticket']);
                } else {
                    $ticketId = trim($rowTicket['sub_ticket']);
                }
            } else {
                $ticketId = trim($rowTicket['tkt_id']);
            }

            // milestone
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

                if(!isset($milestone_totals_in[$stageName])){
                    $milestone_totals_in[$stageName] = 0;
                }

                $getSalesMilestoneQuery = "SELECT p_date 
                FROM sales 
                WHERE maxid = '$maxId' 
                AND p_date BETWEEN '$from_date' AND '$to_date' 
                AND company = '".$_SESSION['company']."'";

                $rsSalesMilestone = mysqli_query($conn, $getSalesMilestoneQuery);

                if(mysqli_num_rows($rsSalesMilestone) > 0){
					if($stageName == 'Final Payment'){
        $final_payment_amt += $rateValue;
    }
	
	if($stageName == 'Legal Heir'){
    $legal_heir_amt += $rateValue;
}

if($stageName == 'Stamp Paper'){
    $stamp_paper_amt += $rateValue;
}

if($stageName == 'Gazette'){
    $gazette_amt += $rateValue;
}

if($stageName == 'Sucession'){
    $sucession_amt += $rateValue;
}

if($stageName == 'NO MILESTONE'){
    $no_milestone_amt += $rateValue;
}
	
                    $milestone_totals_in[$stageName] += $rateValue;
                    $total_milestone_amt_in += $rateValue;
                }
            }
        }
		
		//echo "hii".$final_payment_amt;

    
		
		$qry_emp_exp_team = "
    SELECT SUM(pp.amt) AS february

    FROM purchase_pre pp

    INNER JOIN purchase p
        ON pp.maxid = p.maxid

    INNER JOIN support_tktdetails s
        ON pp.ticket_id =
        CASE
            WHEN s.sub_ticket = ' A' THEN CONCAT(s.tkt_id,'A')
            WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
            ELSE s.sub_ticket
        END

    WHERE s.add_by = '".$user_sno."'

    AND pp.acc_n = 'Commissions and fees'

    AND MONTH(p.p_date) = '$selected_month'
    AND YEAR(p.p_date) = '$selected_year'
    ";

        if(!empty($dateOfJoining)){
            $qry_emp_exp_team .= " AND DATE(s.date) >= '$dateOfJoining'";
        }

        $result_emp_exp_team = mysqli_query($conn,$qry_emp_exp_team);
        $row_emp_exp_team = mysqli_fetch_assoc($result_emp_exp_team);

        $expense = 0;
        if(!empty($row_emp_exp_team['february'])){
            $expense = $row_emp_exp_team['february'];
        }

        // net sale
        
		//$net_sale = $total_milestone_amt_in - $expense;
		$net_sale = $total_milestone_amt_in - $legal_heir_amt
    - $stamp_paper_amt
    - $gazette_amt
    - $sucession_amt
    - $no_milestone_amt - $expense;
		
		//$net_sale1 = ($total_milestone_amt_in - $expense) - $final_payment_amt;
		
		
		$team_members[] = array(
    'employee_name' => $employee_name,
    'sales_amount'  => $net_sale,
    'target_amount' => $total_target
);
		
		 // echo $rowUser['display_username'].' - '.$net_sale.'<br>';
		
		
		// incentive calculation
$incentive_amt = 0;


// $used_percentage = 0;

// if($net_sale > $totalTarget){
    // $used_percentage = $inc_above;
// } else {

    // $used_percentage = $inc_below;
// }

$achievement = ($totalTarget > 0)
    ? (($net_sale / $totalTarget) * 100)
    : 0;
	
$used_percentage = 0;

if($achievement > 100){

    $used_percentage = $inc_above;

}else{

    if(is_array($inc_slabs)){

        foreach($inc_slabs as $slab){

            if(
                $achievement >= $slab['from'] &&
                $achievement <= $slab['to']
            ){

                $used_percentage = $slab['percent'];
                break;
            }
        }
    }
}

// final incentive
$incentive_amt = ($net_sale * $used_percentage) / 100;


$team_data[] = array(
        'user_id' => $user_id,
       'net_sale' => $net_sale,
        'target' => $totalTarget,
        'incentive' => $incentive_amt
    );

    }




	  $total_team_incentive = 0;
$total_team_sale = 0;

foreach($team_data as $data){
    $total_team_incentive += $data['incentive'];
    $total_team_sale += $data['net_sale'];
}
 
 
	
	//concept end here 
	
	
	$qry_employee = "select join_date,status from employee where company = '".$_SESSION['company']."' and eid = '".$row_user['userid']."' ";
$result_employee = mysqli_query($conn,$qry_employee);
$row_employee = mysqli_fetch_assoc($result_employee);
 $date_of_joining = date('Y-m-d',strtotime($row_employee['join_date']));

    // target amount
    $qry_target = "select * from emp_target where month='$selected_month' and year ='$selected_year' and emp_id='".$row_user['sno']."'";
    $rs_target = mysql_query($qry_target,$db);
    $row_target = mysql_fetch_assoc($rs_target);
    $target_amt = isset($row_target['target_amt']) ? $row_target['target_amt'] : 0;
	
	$total_target_target_amt += $target_amt;
	
	//fixed target 
	 $qry_target_fixed = "select * from emp_target where month='$selected_month' and year ='$selected_year' and emp_id='".$row_user['sno']."'";
    $rs_target_fixed = mysql_query($qry_target_fixed,$db);
    $row_target_fixed = mysql_fetch_assoc($rs_target_fixed);
    $fixed_target_amt = isset($row_target_fixed['fixed_target_amt']) ? $row_target_fixed['fixed_target_amt'] : 0;
	
	$total_fixed_target_amt += $fixed_target_amt;
	
	//variable target 
	 $qry_target_variable = "select * from emp_target where month='$selected_month' and year ='$selected_year' and emp_id='".$row_user['sno']."'";
    $rs_target_variable = mysql_query($qry_target_variable,$db);
    $row_target_variable = mysql_fetch_assoc($rs_target_variable);
    $variable_target_amt = isset($row_target_variable['variable_target_amt']) ? $row_target_variable['variable_target_amt'] : 0;
	
	$total_variable_target_amt += $variable_target_amt;

  $total_milestone_amt = 0;
    $milestone_totals = [
        'fresh' => 0,
        'ISR Forms' => 0,
        'RTA Confirmation' => 0,
        'SRN Filing' => 0,
        'SRN Approved' => 0,
        'Within 30 Days' => 0,
        'Within 60 Days' => 0,
        'Within 90 Days' => 0,
        'Within 120 Days' => 0,
        'Within 150 Days' => 0,
        'Within 180 Days' => 0,
        'Final Payment' => 0,
        'Legal Heir' => 0,
        'Stamp Paper' => 0,
        'Gazette' => 0,
        'Sucession' => 0,
        'NO MILESTONE' => 0
    ];

    
	// if($order_by!=$row_user['userid']){
			// $qry_tickets = "SELECT * FROM support_tktdetails where 
         // add_by = '".$row_user['sno']."' and date(date) >= '$date_of_joining'
        // AND company_id ='".$_SESSION['company_id']."'";
	// }
	// else{
		// $qry_tickets = "SELECT * FROM support_tktdetails where 
         // assign_to = '".$row_user['userid']."' and date(date) >= '$date_of_joining'
        // AND company_id ='".$_SESSION['company_id']."'";
	// }

// echo $qry_tickets;

$qry_check = "SELECT tkt_id
FROM support_tktdetails
WHERE add_by = '".$row_user['sno']."'
AND DATE(date) >= '$date_of_joining'
AND company_id ='".$_SESSION['company_id']."'
LIMIT 1";

$rs_check = mysql_query($qry_check, $db);

if(mysql_num_rows($rs_check) > 0)
{
    $qry_tickets = "SELECT *
    FROM support_tktdetails
    WHERE add_by = '".$row_user['sno']."'
    AND DATE(date) >= '$date_of_joining'
    AND company_id ='".$_SESSION['company_id']."'";
}
else
{
	
	$invoice_no = array();
	$qry_ii = "select invoice_no from invoice where order_by = '".$row_user['userid']."'";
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
    WHERE assign_to = '".$row_user['userid']."'
    AND DATE(date) >= '$date_of_joining' AND tkt_id IN ($tkt_id_str)
    AND company_id ='".$_SESSION['company_id']."'";
}
// echo $qry_tickets;

    $rs_tickets = mysqli_query($conn,$qry_tickets);

$credit_ids = [];
$total_credit_amt = 0;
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

            if(!isset($milestone_totals[$stage])){
                $milestone_totals[$stage] = 0;
            }

//echo "<br>Ticket: ".$tkt_id." | Stage: ".$stage." | Rate: ".$rate;
             $qry_sales_milestone = "SELECT p_date FROM sales 
                WHERE maxid = '$maxid' 
                AND p_date BETWEEN '$from_date' AND '$to_date' 
                AND company = '".$_SESSION['company']."'";

            $rs_sales_milestone = mysqli_query($conn,$qry_sales_milestone);

           if(mysqli_num_rows($rs_sales_milestone) > 0){
    $milestone_totals[$stage] += $rate;
	$total_milestone_amt += $rate;
}
        }
		
		
		
// $qry_credit = "
// SELECT IFNULL(SUM(cnp.amt),0) AS total_credit_amt
// FROM credit_not_pre1 cnp
// JOIN credit_not cn 
    // ON cn.sno = cnp.credit_not_id
// WHERE cnp.ticket_id = '$tkt_id'
// AND cn.p_date BETWEEN '$from_date' AND '$to_date'
// AND cn.company = '".$_SESSION['company']."'
// ";

// $rs_credit = mysqli_query($conn,$qry_credit);
// $row_credit = mysqli_fetch_assoc($rs_credit);

// $total_credit_amt = $row_credit['total_credit_amt'];



// echo $tkt_id . "<br>";

$qry_cn_pre = "
SELECT credit_not_id, amt 
FROM credit_not_pre1
WHERE ticket_id = '$tkt_id'
";

$rs_cn_pre = mysqli_query($conn, $qry_cn_pre);    

while($row_cn_pre = mysqli_fetch_assoc($rs_cn_pre)){

    $credit_not_id = $row_cn_pre['credit_not_id'];
    $amount = $row_cn_pre['amt'];
    
    $qry_cn = "
    SELECT p_date 
    FROM credit_not
    WHERE sno = '$credit_not_id'
    AND p_date BETWEEN '$from_date' AND '$to_date'
    AND company = '".$_SESSION['company']."'
    ";
    
    $rs_cn = mysqli_query($conn, $qry_cn);

  
    if(mysqli_num_rows($rs_cn) > 0){
        
        while($row_cn = mysqli_fetch_assoc($rs_cn)){
            
           
            $total_credit_amt += $amount;

           
           // echo "CN ID: ".$credit_not_id." | AMT: ".$amount." | DATE: ".$row_cn['p_date']."<br>";
        }
    }
}
//echo $total_credit_amt;
	
    }
	
	

  // $qry_emp_exp = "

// SELECT  
// SUM(e.amt) AS february

// FROM emp_expenses e

// JOIN support_tktdetails s 
// ON e.ticket_id = 
// CASE 
    // WHEN s.sub_ticket = 'A' THEN CONCAT(s.tkt_id,'A')
    // WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
    // ELSE s.sub_ticket
// END

// WHERE s.add_by = '".$row_user['sno']."' and date(s.date) >= '$date_of_joining'
// AND e.type = 'Commissions and fees'
// AND MONTH(e.date) = '$selected_month'
// AND YEAR(e.date) = '$selected_year'

// ";


$qry_check = "
SELECT 1
FROM support_tktdetails
WHERE add_by = '".$row_user['sno']."'
AND DATE(date) >= '$date_of_joining'
AND company_id ='".$_SESSION['company_id']."'
LIMIT 1
";

$rs_check = mysqli_query($conn,$qry_check);

if(mysqli_num_rows($rs_check) > 0)
{
    $condition = "s.add_by = '".$row_user['sno']."'";
}
else
{
    $condition = "s.assign_to = '".$row_user['userid']."' AND tkt_id IN ($tkt_id_str)";
}

// $qry_emp_exp = "

// SELECT
    // IFNULL(SUM(pp.amt),0) AS february

// FROM purchase_pre pp

// INNER JOIN purchase p
    // ON pp.maxid = p.maxid

// INNER JOIN support_tktdetails s
    // ON pp.ticket_id =
    // CASE
        // WHEN s.sub_ticket = ' A' THEN CONCAT(s.tkt_id,'A')
        // WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
        // ELSE s.sub_ticket
    // END

// WHERE s.add_by = '".$row_user['sno']."'
// AND DATE(s.date) >= '$date_of_joining'

// AND pp.acc_n = 'Commissions and fees'

// AND MONTH(p.p_date) = '$selected_month'
// AND YEAR(p.p_date) = '$selected_year'

// ";


$qry_emp_exp = "

SELECT
    IFNULL(SUM(pp.amt),0) AS february

FROM purchase_pre pp

INNER JOIN purchase p
    ON pp.maxid = p.maxid

INNER JOIN support_tktdetails s
    ON pp.ticket_id =
    CASE
        WHEN s.sub_ticket = ' A' THEN CONCAT(s.tkt_id,'A')
        WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
        ELSE s.sub_ticket
    END

WHERE $condition
AND DATE(s.date) >= '$date_of_joining'

AND pp.acc_n = 'Commissions and fees'

AND MONTH(p.p_date) = '$selected_month'
AND YEAR(p.p_date) = '$selected_year'

";


$result_emp_exp = mysqli_query($conn,$qry_emp_exp) or die(mysqli_error($conn));
$row_emp_exp = mysqli_fetch_assoc($result_emp_exp);
$total_expense_amount_final += (float)$row_emp_exp['february'];

// echo '<br>Current = '.$row_emp_exp['february'];
// echo '<br>Total Before = '.$total_expense_amount;


//ticket created count 


$qry_ticket_created = "
SELECT 
    IFNULL(COUNT(DISTINCT CONCAT(cust_id,'-',SUBSTRING_INDEX(sub_ticket,' ',1))),0) AS total
FROM support_tktdetails
WHERE add_by = '".$row_user['sno']."' and date(date) >= '$date_of_joining'
AND MONTH(date) = '".$selected_month."'
AND YEAR(date) = '".$selected_year."'
";

$rs_ticket_created = mysql_query($qry_ticket_created,$db);
$row_ticket_created = mysql_fetch_assoc($rs_ticket_created);


//acheived target 
//$net_sale = $total_milestone_amt-$row_emp_exp['february'];
$net_sale = (float)$total_milestone_amt
	- (float)(isset($milestone_totals['Final Payment']) ? $milestone_totals['Final Payment'] : 0)
    - (float)(isset($milestone_totals['Legal Heir']) ? $milestone_totals['Legal Heir'] : 0)
    - (float)(isset($milestone_totals['Stamp Paper']) ? $milestone_totals['Stamp Paper'] : 0)
    - (float)(isset($milestone_totals['Gazette']) ? $milestone_totals['Gazette'] : 0)
    - (float)(isset($milestone_totals['Sucession']) ? $milestone_totals['Sucession'] : 0)
    - (float)(isset($milestone_totals['NO MILESTONE']) ? $milestone_totals['NO MILESTONE'] : 0)
    - (float)(isset($row_emp_exp['february']) ? $row_emp_exp['february'] : 0);


$net_sale_final_payment =
    (float)$total_milestone_amt
    - (float)(isset($milestone_totals['Final Payment']) ? $milestone_totals['Final Payment'] : 0)
    - (float)(isset($milestone_totals['Legal Heir']) ? $milestone_totals['Legal Heir'] : 0)
    - (float)(isset($milestone_totals['Stamp Paper']) ? $milestone_totals['Stamp Paper'] : 0)
    - (float)(isset($milestone_totals['Gazette']) ? $milestone_totals['Gazette'] : 0)
    - (float)(isset($milestone_totals['Sucession']) ? $milestone_totals['Sucession'] : 0)
    - (float)(isset($milestone_totals['NO MILESTONE']) ? $milestone_totals['NO MILESTONE'] : 0)
    - (float)(isset($row_emp_exp['february']) ? $row_emp_exp['february'] : 0);


//acheive target final payemnt 

if($net_sale_final_payment > $target_amt){
    
   $acheived_target_final_payment = ($target_amt > 0) ? ($net_sale_final_payment/$target_amt)*100 : 0;

}else{

  $acheived_target_final_payment = ($fixed_target_amt > 0) ? ($net_sale_final_payment/$fixed_target_amt)*100 : 0;
}




if($net_sale > $target_amt){
    
   $acheived_target = ($target_amt > 0) ? ($net_sale/$target_amt)*100 : 0;

}else{

  $acheived_target = ($fixed_target_amt > 0) ? ($net_sale/$fixed_target_amt)*100 : 0;
}

//incentive amount 

//$inc_amt = $total_milestone_amt-$row_emp_exp['february'];

$inc_amt =
    (float)$total_milestone_amt
    - (float)(isset($milestone_totals['Legal Heir']) ? $milestone_totals['Legal Heir'] : 0)
    - (float)(isset($milestone_totals['Stamp Paper']) ? $milestone_totals['Stamp Paper'] : 0)
    - (float)(isset($milestone_totals['Gazette']) ? $milestone_totals['Gazette'] : 0)
    - (float)(isset($milestone_totals['Sucession']) ? $milestone_totals['Sucession'] : 0)
    - (float)(isset($milestone_totals['NO MILESTONE']) ? $milestone_totals['NO MILESTONE'] : 0)
    - (float)(isset($row_emp_exp['february']) ? $row_emp_exp['february'] : 0);
?>


<?php

$achieved_conversion = $row_ticket_created['total'];
$percentage = $acheived_target;
//$sale_amount = $total_milestone_amt - $row_emp_exp['february']; 
$sale_amount =
    (float)$total_milestone_amt
    - (float)(isset($milestone_totals['Legal Heir']) ? $milestone_totals['Legal Heir'] : 0)
    - (float)(isset($milestone_totals['Stamp Paper']) ? $milestone_totals['Stamp Paper'] : 0)
    - (float)(isset($milestone_totals['Gazette']) ? $milestone_totals['Gazette'] : 0)
    - (float)(isset($milestone_totals['Sucession']) ? $milestone_totals['Sucession'] : 0)
    - (float)(isset($milestone_totals['NO MILESTONE']) ? $milestone_totals['NO MILESTONE'] : 0)
    - (float)(isset($row_emp_exp['february']) ? $row_emp_exp['february'] : 0);

//echo $target_amt;

//echo $sale_amount;


if($sale_amount>=$target_amt){
$extra_sale_diff = $sale_amount - $target_amt;	
}
else{
$extra_sale_diff = $sale_amount - $fixed_target_amt;		
}

$extra_sale_diff = ($extra_sale_diff > 0) ? $extra_sale_diff : 0;


$year_condition = $selected_year;  

// if($extra_sale_diff < $individual_amt){
  // $qry_incentive = "
// SELECT *
// FROM tbl_incentive_master
// WHERE month = '$selected_month'
// AND year = '$year_condition'
// AND $percentage >= from_percent
 // AND $achieved_conversion >= from_conversion_count
// ORDER BY from_percent DESC
// LIMIT 1
// ";
// }
// else{
 // $qry_incentive = "
// SELECT *
// FROM tbl_incentive_master
// WHERE month = '$selected_month'
// AND year = '$year_condition'
// AND $percentage >= from_percent
// ORDER BY from_percent DESC
// LIMIT 1
// ";	
// }

//echo $extra_sale_diff;

if(
    $extra_sale_diff >= $individual_amt
    ||
    (
        $teamMonthStatus == true
        &&
        $extra_sale_diff >= $team_amount
    ) 
	||

    $sale_target_diff >= $floor_amount
){

    // conversion condition NAHI lagegi

     $qry_incentive = "
    SELECT *
    FROM tbl_incentive_master
    WHERE month = '$selected_month'
    AND year = '$year_condition'
    AND $percentage >= from_percent
    ORDER BY from_percent DESC
    LIMIT 1
    ";

}else{

    // conversion condition lagegi

      $qry_incentive = "
    SELECT *
    FROM tbl_incentive_master
    WHERE month = '$selected_month'
    AND year = '$year_condition'
    AND $percentage >= from_percent
    AND $achieved_conversion >= from_conversion_count
    ORDER BY from_percent DESC
    LIMIT 1
    ";
}
//echo $qry_incentive;

$rs_incentive = mysql_query($qry_incentive,$db);
$row_incentive = mysql_fetch_assoc($rs_incentive);

if(!empty($row_incentive['incentive_percent'])){
    $inc_amt = ($sale_amount * $row_incentive['incentive_percent'])/100;
    $per = $row_incentive['incentive_percent'];
}else{
    $inc_amt = 0;
    $per = 0;
}

// echo "hello".$per; 


//for refund amount 

// $qry_refund = "
// SELECT IFNULL(SUM(b.debit),0) AS total_refund
// FROM bank_trans_with_ticket b
// JOIN support_tktdetails s 
// ON b.ticket_id = 
    // CASE 
        // WHEN s.sub_ticket = ' A' THEN CONCAT(s.tkt_id,' A')
        // WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
        // ELSE s.sub_ticket
    // END
// WHERE b.acc_n = 'Refund'
// AND s.add_by = '".$row_user['sno']."'
// AND b.date BETWEEN '$from_date' AND '$to_date'
// AND s.company_id = '".$_SESSION['company_id']."'
// ";

// $rs_refund = mysql_query($qry_refund,$db);
// $row_refund = mysql_fetch_assoc($rs_refund);

// $total_refund = $row_refund['total_refund'];

$net_sale_of_person = number_format($sale_amount - $milestone_totals['Final Payment'],2); 

?>


<?php 


$id_list = implode(",", $credit_ids);




$total_incentive = 0;
 $qry = "
SELECT 
    c.sno,
    c.amt,
    c.p_date,
    
    s.p_date AS sales_date,
    
    MONTH(s.p_date) AS month_used,
    t.year,
    t.incentive_percent,
    
    (c.amt * IFNULL(t.incentive_percent,0) / 100) AS final_incentive
    
FROM credit_not c

LEFT JOIN sales s 
    ON s.invoice = c.invoice

LEFT JOIN tbl_incentive_earned t 
    ON t.month = MONTH(s.p_date)
    AND t.user_id = '".$row_user['userid']."'
    AND t.year = YEAR(s.p_date)

WHERE 
    c.company = '".$_SESSION['company']."'
    AND c.p_date BETWEEN '$from_date' AND '$to_date'
    AND c.b_id = 0 
    AND c.sno IN ($id_list)
";


$rs = mysqli_query($conn, $qry);

while($row = mysqli_fetch_assoc($rs)){

    $sno = $row['sno'];
    $amt = $row['amt'];
    $c_date = $row['p_date'];
    $sales_date = $row['sales_date'];
    $month = $row['month_used'];
    $year = $row['year'];
    $percent = $row['incentive_percent'];
    $final = $row['final_incentive'];


    $total_incentive += $final;

}


$refund_incentive = $total_incentive;

?>




<?php 

 $qry_incentive_earned = "
SELECT IFNULL(incentive_percent,0) AS incentive_percent
FROM tbl_incentive_earned 
WHERE user_sno ='".$row_user['sno']."' 
AND month = '$selected_month'
AND year = '$selected_year'
LIMIT 1
";

$rs_inc = mysql_query($qry_incentive_earned,$db);
$row = mysql_fetch_assoc($rs_inc);

$earned_incentive_percent = isset($row['incentive_percent']) ? $row['incentive_percent'] : 0;



//final refund 

$final_value = $inc_amt;
$final_value = $final_value - $refund_incentive;

if($final_value < 0){
        $final_value = 0;
    }
	
	
	
	//for team 
	//for rohit mostly 
$person_id_last = $row_user['sno'];
$sel_month      = (int)$selected_month;
$sel_year       = $selected_year;

$total_target111        = 0;
$total_sales         = 0;
$total_final_payment = 0;

/* INCENTIVE SETTING */

 $qry_inc_percentage = "
SELECT
    incentive_percentage,
    incentive_percentage_below,
    incentive_slabs
FROM team_incentive
WHERE reporting_manager = '$person_id_last'
AND year = '$sel_year'
AND month = '$sel_month'
LIMIT 1";

$rs_inc  = mysqli_query($conn,$qry_inc_percentage);
$row_inc = mysqli_fetch_assoc($rs_inc);

$inc_above = $row_inc['incentive_percentage'];
$inc_below = $row_inc['incentive_percentage_below'];

$inc_slabs = json_decode(
    $row_inc['incentive_slabs'],
    true
);

/* CHECK MANAGER LEVEL */

$qry_nn = "
SELECT reporting_level
FROM team_management
WHERE reporting_manager='$person_id_last'
AND month='".(int)$sel_month."'
AND year='$sel_year'
LIMIT 1";

$rs_nn  = mysqli_query($conn,$qry_nn);
$row_nn = mysqli_fetch_assoc($rs_nn);

$reporting_level = $row_nn['reporting_level'];

	if($reporting_level > 2){
		 $max_level = $reporting_level - 2;
		 
		 
		 $team_users_for_add = array();

getTeamMembersforadd(
    $person_id_last,
    $sel_month,
    $sel_year,
    $conn,
    $team_users_for_add,
    $max_level
);

// echo "<pre>";
// print_r($team_users_for_add);
// echo "</pre>";


	

	
	

    $processed_users = array();
	   foreach($team_users_for_add as $user_sno)
    {

        // $user_sno = $row_level3_names['user_sno'];
		
		// echo ($user_sno);

        /* TARGET */

        if(!in_array($user_sno,$processed_users))
        {
            $processed_users[] = $user_sno;

             $getTargetQuery_last = "
            SELECT SUM(target_amt) AS total_target
            FROM emp_target
            WHERE emp_id='".$user_sno."'
            AND month='".$sel_month."'
            AND year='".$sel_year."'";

            $rsTarget  = mysqli_query($conn,$getTargetQuery_last);
            $rowTarget = mysqli_fetch_assoc($rsTarget);

            $total_target111 +=
                floatval($rowTarget['total_target']);
        }

        /* USER */

        $getUserQuery = "
        SELECT userid
        FROM user
        WHERE sno='$user_sno'";

        $rsUser  = mysqli_query($conn,$getUserQuery);
        $rowUser = mysqli_fetch_assoc($rsUser);

        /* DOJ */

        $getEmployeeQuery = "
        SELECT join_date
        FROM employee
        WHERE company='".$_SESSION['company']."'
        AND eid='".$rowUser['userid']."'";

        $rsEmployee  = mysqli_query($conn,$getEmployeeQuery);
        $rowEmployee = mysqli_fetch_assoc($rsEmployee);

        $dateOfJoining = date(
            'Y-m-d',
            strtotime($rowEmployee['join_date'])
        );

        $sales = 0;

        /* TICKETS */

        $getTicketsQuery = "
        SELECT *
        FROM support_tktdetails
        WHERE add_by='".$user_sno."'
        AND company_id='".$_SESSION['company_id']."'
        AND DATE(date) >= '$dateOfJoining'";

        $rsTickets = mysqli_query(
            $conn,
            $getTicketsQuery
        );

        while($rowTicket = mysqli_fetch_assoc($rsTickets))
        {

            if($rowTicket['sub_ticket'])
            {
                if($rowTicket['sub_ticket'] == ' A')
                {
                    $ticketId = trim(
                        $rowTicket['tkt_id'].
                        $rowTicket['sub_ticket']
                    );
                }
                else
                {
                    $ticketId = trim(
                        $rowTicket['sub_ticket']
                    );
                }
            }
            else
            {
                $ticketId = trim($rowTicket['tkt_id']);
            }
                
					
					
					       $getSalesPreQuery = "
            SELECT maxid,rate,milestone_stage
            FROM sales_pre
            WHERE ticket_id='$ticketId'
            AND milestone_stage IS NOT NULL
            AND milestone_stage <> ''
            AND milestone_stage NOT IN
            (
                'Legal Heir',
                'Stamp Paper',
                'Gazette',
                'Sucession'
            )";

            $rsSalesPre = mysqli_query($conn,$getSalesPreQuery);

            while($rowSalesPre = mysqli_fetch_assoc($rsSalesPre))
            {
                $maxId = $rowSalesPre['maxid'];
                $rateValue = $rowSalesPre['rate'];

                $milestone_stage =
                    trim(
                        $rowSalesPre['milestone_stage']
                    );

                $getSalesQuery = "
                SELECT p_date
                FROM sales
                WHERE maxid='$maxId'
                AND MONTH(p_date)='$sel_month'
                AND YEAR(p_date)='$sel_year'
                AND company='".$_SESSION['company']."'";

                $rsSales = mysqli_query(
                    $conn,
                    $getSalesQuery
                );

                while(mysqli_fetch_assoc($rsSales))
                {
                    $sales += $rateValue;

                    if(
                        strtolower($milestone_stage)
                        == 'final payment'
                    )
                    {
                        $total_final_payment +=
                            $rateValue;
                    }
                }
            }
        }

        /* EXPENSE */

        $qry_emp_exp_team = "
        SELECT SUM(pp.amt) AS total
        FROM purchase_pre pp

        INNER JOIN purchase p
            ON pp.maxid = p.maxid

        INNER JOIN support_tktdetails s
            ON pp.ticket_id = CASE
                WHEN s.sub_ticket=' A'
                THEN CONCAT(s.tkt_id,'A')
                WHEN s.sub_ticket IS NULL
                OR s.sub_ticket=''
                THEN s.tkt_id
                ELSE s.sub_ticket
            END

        WHERE s.add_by='".$user_sno."'

        AND DATE(s.date) >= '$dateOfJoining'

        AND pp.acc_n='Commissions and fees'

        AND MONTH(p.p_date)='$sel_month'
        AND YEAR(p.p_date)='$sel_year'";

        $result_emp_exp_team =
            mysqli_query(
                $conn,
                $qry_emp_exp_team
            );

        $row_emp_exp_team =
            mysqli_fetch_assoc(
                $result_emp_exp_team
            );

        $expense =
            floatval(
                $row_emp_exp_team['total']
            );

        $net_sales = $sales - $expense;

        $total_sales += $net_sales;
    }
}

/* ACHIEVED % */

$effective_sales =
    $total_sales -
    $total_final_payment;

$achieved_per = 0;

if($total_target111 > 0)
{
    $achieved_per =
        ($effective_sales / $total_target111)
        * 100;
}

/* INCENTIVE % */

$incentive_percent = 0;

if($achieved_per >= 100)
{
    $incentive_percent = $inc_above;
}
else
{
    if(!empty($inc_slabs))
    {
        foreach($inc_slabs as $slab)
        {
            if(
                $achieved_per >=
                (float)$slab['from']

                &&

                $achieved_per <=
                (float)$slab['to']
            )
            {
                $incentive_percent =
                    (float)$slab['percent'];

                break;
            }
        }
    }
    else
    {
        $incentive_percent =
            (float)$inc_below;
    }
}

/* INCENTIVE AMOUNT */
/* FINAL PAYMENT INCLUDED */

$incentive_amount =
(
    $total_sales *
    $incentive_percent
) / 100;
	
	
	//for roti end 
	
	
	
	
	//$t_target =  $grand_total_target_team+$target_amt;
	$t_target =  $grand_total_target_team + $total_target111;
	$t_sales =  $grand_net_sales + $total_sales;
	$t_sales_for_achement =  $grand_net_sales + $effective_sales;
	
	//echo $t_sales;
	
	$qry_inc_percentage = "
SELECT 
    month, 
    incentive_percentage, 
    incentive_percentage_below,incentive_slabs 
FROM team_incentive 
WHERE reporting_manager = '$person_id'
AND month = '$selected_month' and year = '$selected_year'
";
$rs_inc = mysqli_query($conn, $qry_inc_percentage);
$row_inc = mysqli_fetch_assoc($rs_inc);


// $inc_below = !empty($row_inc['incentive_percentage_below']) 
    // ? $row_inc['incentive_percentage_below'] 
    // : 0;

// $inc_above = !empty($row_inc['incentive_percentage']) 
    // ? $row_inc['incentive_percentage'] 
    // : 0;
	
	// $inc_slabs[$month] = json_decode(
        // $row_inc['incentive_slabs'],
        // true
    // );
	
	// if($t_sales>=$t_target){
		// $t_incentive = ($t_sales*$inc_above)/100;
	// }
	// else{
	// $t_incentive = ($t_sales*$inc_below)/100;	
	// }
	
	//echo $t_incentive;
	
	$inc_above = !empty($row_inc['incentive_percentage'])
    ? $row_inc['incentive_percentage']
    : 0;

$inc_slabs = json_decode(
    $row_inc['incentive_slabs'],
    true
);

$achievement = ($t_target > 0)
    ? (($t_sales_for_achement / $t_target) * 100)
    : 0;

$percent = 0;

if($achievement > 100){

    $percent = $inc_above;

}else{

    if(is_array($inc_slabs)){

        foreach($inc_slabs as $slab){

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

$t_incentive = ($t_sales * $percent) / 100;



// print_r($team_members);

// echo '<pre>';
// print_r($team_members);
// echo '</pre>';
// die;


$getLeader = mysqli_query($conn, "
    SELECT display_username 
    FROM user 
    WHERE sno = '$person_id'
");

$rowLeader = mysqli_fetch_assoc($getLeader);

$leader_name = $rowLeader['display_username'];





// echo "Total Target: ".$total_target."<br>";
// echo "Total Sales: ".$total_sales."<br>";
// echo "Total Final Payment: ".$total_final_payment."<br>";
// echo "Achieved %: ".$achieved_per."<br>";
// echo "Incentive %: ".$incentive_percent."<br>";
// echo "Incentive Amount: ".$incentive_amount."<br>";

$total_fresh_amount += $milestone_totals['fresh'];
$total_netsale_amount += (
    $total_milestone_amt
    - $milestone_totals['Final Payment']
    - $milestone_totals['Legal Heir']
    - $milestone_totals['Stamp Paper']
    - $milestone_totals['Gazette']
    - $milestone_totals['Sucession']
    - $milestone_totals['NO MILESTONE']
);



$total_ticket_created += $row_ticket_created['total'];
$total_crdit_not_amt += $total_credit_amt;
$acheived_target_final_payment_total += $acheived_target_final_payment;
$inc_amt_final += $inc_amt;
$per_final += $per;
$total_net_sale_of_person += ($sale_amount - $milestone_totals['Final Payment']);

$total_final_sle += ($total_milestone_amt  - $milestone_totals['Final Payment'] - $milestone_totals['Legal Heir'] - $milestone_totals['Stamp Paper'] - $milestone_totals['Gazette'] - $milestone_totals['Sucession'] - $milestone_totals['NO MILESTONE'] - $row_emp_exp['february']);
?>




<tr>
    <td><?php echo $i++;?></td>
    <td><?php echo $row_user['display_username'];?>(<?= $row_user['userid']?>)</td>
	<td><?php echo $date_of_joining?></td>
	<td><?php echo $row_employee['status'];?></td>
    <td><?php echo number_format($fixed_target_amt,2);?></td>
    <td><?php echo number_format($variable_target_amt,2);?></td>
    <td><?php echo number_format($target_amt,2);?></td>
    <td><?php echo number_format($milestone_totals['fresh'],2);?></td>
    <td><?php echo number_format($total_milestone_amt - $milestone_totals['Final Payment'] - $milestone_totals['Legal Heir'] - $milestone_totals['Stamp Paper'] - $milestone_totals['Gazette'] - $milestone_totals['Sucession'] - $milestone_totals['NO MILESTONE'],2);?></td>
	<td><?php echo number_format($row_emp_exp['february'],2); ?></td>
	<td><?php echo number_format($total_milestone_amt  - $milestone_totals['Final Payment'] - $milestone_totals['Legal Heir'] - $milestone_totals['Stamp Paper'] - $milestone_totals['Gazette'] - $milestone_totals['Sucession'] - $milestone_totals['NO MILESTONE'] - $row_emp_exp['february'],2); ?></td>
	<td><?php echo $row_ticket_created['total']; ?></td>
	<td><?php echo number_format($acheived_target_final_payment,2); ?>%</td>
	 <td><?php echo number_format($inc_amt,2); ?> (<?php echo $per; ?>%)</td>
	 <td><?php echo number_format($total_credit_amt,2);?></td>
	<!-- <td><?php echo number_format($total_refund,2);?></td>-->
	 <td><?php echo $net_sale_of_person;?></td>
	 
	 

</tr>





<?php
}
?>

</tbody>

<tr>
<td></td>
<td style="text-align:center"><b>Total</b></td>
<td></td>
<td></td>
<td><b><?php echo number_format($total_fixed_target_amt,2);?></b></td>
<td><b><?php echo number_format($total_variable_target_amt,2);?></b></td>
<td><b><?php echo number_format($total_target_target_amt,2);?></b></td>
<td><b><?php echo number_format($total_fresh_amount,2);?></b></td>
<td><b><?php echo number_format($total_netsale_amount, 2);?></b></td>
<td><b><?php echo number_format($total_expense_amount_final, 2);?></b></td>
<td><b><?php echo number_format($total_final_sle, 2);?></b></td>
<td><b><?php echo $total_ticket_created;?></b></td>
<td><b><?php echo number_format($acheived_target_final_payment_total,2); ?>%</b></td>
<td><b><?php echo number_format($inc_amt_final,2); ?> (<?php echo $per_final; ?>%)</b></td>
<td><b><?php echo number_format($total_crdit_not_amt,2);?></b></td>
<td><b><?php echo number_format($total_net_sale_of_person,2);?></b></td>
</tr>

		</table>
          </div>
          </div>
          </div>
		  
		  
		  
<div class="modal fade" id="teamModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4>Team Members</h4>
      </div>

      <div class="modal-body" id="team_data">
        Loading...
      </div>

    </div>
  </div>
</div>  
		  

		  <style>
		  
		 
.pagination-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 6px;
    margin-top: 25px;
    flex-wrap: wrap;
}

.page-btn {
    padding: 6px 12px;
    border: 1px solid #ddd;
    color: #333;
    text-decoration: none;
    border-radius: 6px;
    font-size: 14px;
    transition: all 0.2s ease;
}

.page-btn:hover {
    background-color: #0d6efd;
    color: #fff;
    border-color: #0d6efd;
}

.page-btn.active {
    background-color: #0d6efd;
    color: #fff;
    border-color: #0d6efd;
    font-weight: bold;
}

.page-btn.prev,
.page-btn.next {
    font-weight: 500;
    padding: 6px 14px;
}
</style>
	
	
	<?php
// current GET params lo
$query_params = $_GET;

// function to build URL with page
function buildPageUrl($page, $params){
    $params['page'] = $page;
    return '?' . http_build_query($params);
}
?>
		  
<div class="pagination-wrapper">

<?php if($page > 1){ ?>
    <a class="page-btn prev" href="<?php echo buildPageUrl($page-1, $query_params); ?>">⟨ Prev</a>
<?php } ?>

<?php
for($i = 1; $i <= $total_pages; $i++){
    if($i == $page){
        echo "<span class='page-btn active'>$i</span>";
    } else {
        echo "<a class='page-btn' href='".buildPageUrl($i, $query_params)."'>$i</a>";
    }
}
?>

<?php if($page < $total_pages){ ?>
    <a class="page-btn next" href="<?php echo buildPageUrl($page+1, $query_params); ?>">Next ⟩</a>
<?php } ?>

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

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    
<script>
$(document).ready(function() {
  $('.select2').select2();
});
</script>
<script>
$(document).ready(function() {
    $('#lead_info').DataTable({
        "scrollX": true,
        "scrollCollapse": true,
        "paging": true,
        "pageLength": 10,
        "lengthMenu": [10, 25, 50, 100],
        "ordering": true,
        "searching": true,
        "fixedHeader": true
    });
});


</script>

<script>
$(document).on('click', '.open-team', function(){

    var user_id = $(this).data('id');

    var month = $(this).data('month');
    var year  = $(this).data('year');

    $.ajax({
        url: 'get_team.php',
        type: 'POST',
        data: {
            user_id: user_id,
            month: month,
            year: year
        },
        beforeSend: function(){
            $('#team_data').html('Loading...');
        },
        success: function(response){
            $('#team_data').html(response);
            $('#teamModal').modal('show');
        },
        error: function(){
            $('#team_data').html('Error loading data');
        }
    });

});
</script>

    <?php
}

//end of check login if condition
?>





