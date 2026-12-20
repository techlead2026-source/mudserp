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
            <h1 style="float:left;">Monthly Sales Driver MIS Report</h1>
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
#lead_info td:nth-child(2) {
    position: sticky;
    left: 0;
    background: #fff;
    z-index: 2;
}

#lead_info th:nth-child(2),
#lead_info td:nth-child(2) {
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

        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                  
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Monthly Sales Driver MIS Report
                                </div>

                            </div>
                            <div class="portlet-body">
                                
                                <div style="overflow-x:auto;">
    <table class="table table-hover table-bordered" id="">
<thead>
<tr>
    <th>Sno</th>
    <th>Name</th>
    <th>Target Amount</th>
    <th>Fresh Amount</th>
    <!--<th>ISR Forms</th>
    <th>RTA Confirmation</th>
    <th>SRN Filing</th>
    <th>SRN Approved</th>
    <th>Within 30 days</th>
    <th>Within 90 days</th>
    <th>Within 90 days</th>
    <th>Within 120 days</th>
    <th>Within 150 days</th>
    <th>Within 180 days</th>
    <th>Final Payment</th>
    <th>Legal Heir</th>
    <th>Stamp Paper</th>
    <th>Gazette</th>
    <th>Sucession</th>
    <th>No Milestone</th>-->
    <th>Sales Amount</th>
    <th>Associate Payments (Broker)</th>
    <th>Net Sale</th>
    <th>Ticket Created Count</th>
    <th>Achieved Target(%)</th>
    <th>Incentive Details</th>
    <th>CREDIT NOTE</th>
   <!-- <th>Refund Amount</th>-->
    <th>Net Sale of person</th>
    <th>INCENTIVE REFUND (CREDIT NOTE)</th>
    <th>Incentive Earned (%)</th>
    <th>Final Incentive Amount</th>
    
</tr>
</thead>

<tbody>

<?php 

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if($page < 1){
    $page = 1;
}

$limit = 10;
$offset = ($page - 1) * $limit;
if(empty($_GET['select_order_by'])){
// $total_qry = "SELECT COUNT(*) as total 
// FROM user 
// WHERE user_status ='Active' 
// AND company_id ='".$_SESSION['company_id']."'";

$total_qry = "
SELECT COUNT(*) as total
FROM user u
INNER JOIN emp_target e 
    ON e.emp_id = u.sno
WHERE u.user_status = 'Active'
AND u.company_id = '".$_SESSION['company_id']."'
AND e.month = '$selected_month'
AND e.year = '$selected_year'
";

}
else{
$total_qry = "SELECT COUNT(*) as total 
FROM user 
WHERE user_status ='Active' 
AND company_id ='".$_SESSION['company_id']."' and sno = '".$_GET['select_order_by']."'";	
}

$rs_total = mysqli_query($conn, $total_qry);
$row_total = mysqli_fetch_assoc($rs_total);

$total_records = $row_total['total'];
$total_pages = ceil($total_records / $limit);


$i = 1;

if(!empty($_GET['select_order_by'])){
$qry_users = "select sno,display_username,userid from user where user_status ='Active' and sno = '".$_GET['select_order_by']."' and company_id ='".$_SESSION['company_id']."'";
}
else{
	 $qry_users = "
		SELECT 
			u.sno,
			u.display_username,
			u.userid,
			e.month,
			e.year,
			e.target_amt   
		FROM user u
		INNER JOIN emp_target e 
			ON e.emp_id = u.sno
			AND e.month = '$selected_month'
			AND e.year = '$selected_year'
		WHERE u.user_status = 'Active'
		AND u.company_id = '".$_SESSION['company_id']."'
		ORDER BY u.sno DESC
		LIMIT $offset, $limit
		";
// $qry_users = "select sno,display_username,userid from user where user_status ='Active' and company_id ='".$_SESSION['company_id']."' ORDER BY sno DESC LIMIT $offset, $limit";	
}
$rs_users = mysql_query($qry_users,$db);

while($row_user = mysql_fetch_assoc($rs_users)){
	
	
	//new concept for tl atl incentive 
	
	$person_id = $row_user['sno'];

    // user level
    $qry_team = "SELECT user_level 
    FROM team_management 
    WHERE user_sno ='$person_id' 
    ORDER BY id DESC LIMIT 1";

    $rs_team = mysqli_query($conn,$qry_team);
    $row_team = mysqli_fetch_assoc($rs_team);
    $user_level = $row_team['user_level'];

    // incentive %
    $inc_above = 0;
    $inc_below = 0;

    if($user_level == '2'){
        $qry_inc_percentage = "SELECT incentive_percentage, incentive_percentage_below 
        FROM team_incentive 
        WHERE atl = '$person_id'
        AND month='$selected_month' 
        AND year ='$selected_year'";

        $rs_inc = mysqli_query($conn, $qry_inc_percentage);
        $row_inc = mysqli_fetch_assoc($rs_inc);

        if($row_inc){
            $inc_above = $row_inc['incentive_percentage'];
            $inc_below = $row_inc['incentive_percentage_below'];
        }
    }

    if($user_level == '3'){
        $qry_inc_percentage = "SELECT incentive_percentage, incentive_percentage_below 
        FROM team_incentive 
        WHERE tl = '$person_id'
        AND month='$selected_month' 
        AND year ='$selected_year'";

        $rs_inc = mysqli_query($conn, $qry_inc_percentage);
        $row_inc = mysqli_fetch_assoc($rs_inc);

        if($row_inc){
            $inc_above = $row_inc['incentive_percentage'];
            $inc_below = $row_inc['incentive_percentage_below'];
        }
    }

    // reporting users
    $qry_reporting = "SELECT user_sno,userid 
    FROM team_management 
    WHERE reporting_level = '$user_level' 
    AND reporting_manager='$person_id'";

    $rs_reporting = mysqli_query($conn,$qry_reporting);
	
	$team_data = array();

    while($row_reporting = mysqli_fetch_assoc($rs_reporting)){

        $user_sno = $row_reporting['user_sno'];
        $user_id = $row_reporting['userid'];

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

        // target
        $getTargetQuery = "SELECT * 
        FROM emp_target 
        WHERE month='$selected_month' 
        AND year ='$selected_year'
        AND emp_id = '".$user_sno."'";

        $rsTarget = mysqli_query($conn,$getTargetQuery);
        $rowTarget = mysqli_fetch_assoc($rsTarget);

        $totalTarget = 0;
        if(!empty($rowTarget)){
            foreach($rowTarget as $val){
                if(is_numeric($val)){
                    $totalTarget += $val;
                }
            }
        }

        // milestone totals
        $total_milestone_amt_in = 0;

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
                    $milestone_totals_in[$stageName] += $rateValue;
                    $total_milestone_amt_in += $rateValue;
                }
            }
        }

        // expense
        $qry_emp_exp_team = "
        SELECT SUM(e.amt) AS february
        FROM emp_expenses e
        JOIN support_tktdetails s 
        ON e.ticket_id = 
        CASE 
            WHEN s.sub_ticket = 'A' THEN CONCAT(s.tkt_id,'A')
            WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
            ELSE s.sub_ticket
        END
        WHERE s.add_by = '".$user_sno."' 
        AND e.type = 'Commissions and fees'
        AND MONTH(e.date) = '$selected_month'
        AND YEAR(e.date) = '$selected_year'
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
        $net_sale = $total_milestone_amt_in - $expense;
		
		
		// incentive calculation
$incentive_amt = 0;
$used_percentage = 0;

if($net_sale > $totalTarget){
    $used_percentage = $inc_above;
} else {

    $used_percentage = $inc_below;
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
	
	
	$qry_employee = "select join_date from employee where company = '".$_SESSION['company']."' and eid = '".$row_user['userid']."' ";
$result_employee = mysqli_query($conn,$qry_employee);
$row_employee = mysqli_fetch_assoc($result_employee);
 $date_of_joining = date('Y-m-d',strtotime($row_employee['join_date']));

    // target amount
    $qry_target = "select * from emp_target where month='$selected_month' and year ='$selected_year' and emp_id='".$row_user['sno']."'";
    $rs_target = mysql_query($qry_target,$db);
    $row_target = mysql_fetch_assoc($rs_target);
    $target_amt = isset($row_target['target_amt']) ? $row_target['target_amt'] : 0;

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

    
         $qry_tickets = "SELECT * FROM support_tktdetails where 
         add_by = '".$row_user['sno']."' and date(date) >= '$date_of_joining'
        AND company_id ='".$_SESSION['company_id']."'";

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
	
	

  $qry_emp_exp = "

SELECT  
SUM(e.amt) AS february

FROM emp_expenses e

JOIN support_tktdetails s 
ON e.ticket_id = 
CASE 
    WHEN s.sub_ticket = 'A' THEN CONCAT(s.tkt_id,'A')
    WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
    ELSE s.sub_ticket
END

WHERE s.add_by = '".$row_user['sno']."' and date(s.date) >= '$date_of_joining'
AND e.type = 'Commissions and fees'
AND MONTH(e.date) = '$selected_month'
AND YEAR(e.date) = '$selected_year'

";
$result_emp_exp = mysqli_query($conn,$qry_emp_exp) or die(mysqli_error($conn));
$row_emp_exp = mysqli_fetch_assoc($result_emp_exp);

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
$net_sale = $total_milestone_amt-$row_emp_exp['february'];
$acheived_target = ($target_amt > 0) ? ($net_sale/$target_amt)*100 : 0;

//incentive amount 

$inc_amt = $total_milestone_amt-$row_emp_exp['february'];
?>


<?php

$achieved_conversion = $row_ticket_created['total'];
$percentage = $acheived_target;
$sale_amount = $total_milestone_amt - $row_emp_exp['february']; 


$year_condition = $selected_year;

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

$rs_incentive = mysql_query($qry_incentive,$db);
$row_incentive = mysql_fetch_assoc($rs_incentive);

if(!empty($row_incentive['incentive_percent'])){
    $inc_amt = ($sale_amount * $row_incentive['incentive_percent'])/100;
    $per = $row_incentive['incentive_percent'];
}else{
    $inc_amt = 0;
    $per = 0;
}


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

$net_sale_of_person = number_format($sale_amount,2); 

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

?>




<tr>
    <td><?php echo $i++;?></td>
    <td><?php echo $row_user['display_username'];?>(<?= $row_user['userid']?>)</td>
    <td><?php echo number_format($target_amt,2);?></td>
    <td><?php echo number_format($milestone_totals['fresh'],2);?></td>
   <!-- <td><?php echo number_format($milestone_totals['ISR Forms'],2);?></td>
    <td><?php echo number_format($milestone_totals['RTA Confirmation'],2);?></td>
    <td><?php echo number_format($milestone_totals['SRN Filing'],2);?></td>
    <td><?php echo number_format($milestone_totals['SRN Approved'],2);?></td>
    <td><?php echo number_format($milestone_totals['Within 30 Days'],2);?></td>
    <td><?php echo number_format($milestone_totals['Within 60 Days'],2);?></td>
    <td><?php echo number_format($milestone_totals['Within 90 Days'],2);?></td>
    <td><?php echo number_format($milestone_totals['Within 120 Days'],2);?></td>
    <td><?php echo number_format($milestone_totals['Within 150 Days'],2);?></td>
    <td><?php echo number_format($milestone_totals['Within 180 Days'],2);?></td>
    <td><?php echo number_format($milestone_totals['Final Payment'],2);?></td>
    <td><?php echo number_format($milestone_totals['Legal Heir'],2);?></td>
    <td><?php echo number_format($milestone_totals['Stamp Paper'],2);?></td>
    <td><?php echo number_format($milestone_totals['Gazette'],2);?></td>
    <td><?php echo number_format($milestone_totals['Sucession'],2);?></td>
    <td><?php echo number_format($milestone_totals['NO MILESTONE'],2);?></td>-->
    <td><?php echo number_format($total_milestone_amt,2);?></td>
	<td><?php echo number_format($row_emp_exp['february'],2); ?></td>
	<td><?php echo number_format($total_milestone_amt-$row_emp_exp['february'],2); ?></td>
	<td><?php echo $row_ticket_created['total']; ?></td>
	<td><?php echo number_format($acheived_target,2); ?>%</td>
	 <td><?php echo number_format($inc_amt,2); ?> (<?php echo $per; ?>%)</td>
	 <td><?php echo number_format($total_credit_amt,2);?></td>
	<!-- <td><?php echo number_format($total_refund,2);?></td>-->
	 <td><?php echo $net_sale_of_person;?></td>
	 <td><?php echo number_format($refund_incentive,2)?></td>
	 <td><?php echo $earned_incentive_percent;?>%</td>
	 <td> <?= number_format($final_value + $total_team_incentive,2); ?></td>

</tr>
<?php
}
?>
</tbody>



		</table>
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

    <?php
}

//end of check login if condition
?>





