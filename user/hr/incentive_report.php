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
			<form class="mart15" method="get" action="incentive_report.php" style="float:right; width:100%">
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

	
	$get_sno = "select sno,display_username from user where userid = '".$_SESSION['user_id']."'";
$rs_sno = mysql_query($get_sno,$db);
$row_sno = mysql_fetch_assoc($rs_sno);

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
WHERE emp_id = '".$row_sno['sno']."'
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



$qry = "SELECT 
    i.order_by,

    IFNULL(NULLIF(sp.milestone_stage,''),'No Milestone') AS milestone_stage,

    SUM(CASE WHEN YEAR(s.p_date) > 2025 AND MONTH(s.p_date)=4  THEN (sp.amt - sp.dis_amt) ELSE 0 END) AS april,
    SUM(CASE WHEN YEAR(s.p_date) > 2025 AND MONTH(s.p_date)=5  THEN (sp.amt - sp.dis_amt) ELSE 0 END) AS may,
    SUM(CASE WHEN YEAR(s.p_date) > 2025 AND MONTH(s.p_date)=6  THEN (sp.amt - sp.dis_amt) ELSE 0 END) AS june,
    SUM(CASE WHEN YEAR(s.p_date) > 2025 AND MONTH(s.p_date)=7  THEN (sp.amt - sp.dis_amt) ELSE 0 END) AS july,
    SUM(CASE WHEN YEAR(s.p_date) > 2025 AND MONTH(s.p_date)=8  THEN (sp.amt - sp.dis_amt) ELSE 0 END) AS august,
    SUM(CASE WHEN YEAR(s.p_date) > 2025 AND MONTH(s.p_date)=9  THEN (sp.amt - sp.dis_amt) ELSE 0 END) AS september,
    SUM(CASE WHEN YEAR(s.p_date) > 2025 AND MONTH(s.p_date)=10 THEN (sp.amt - sp.dis_amt) ELSE 0 END) AS october,
    SUM(CASE WHEN YEAR(s.p_date) > 2025 AND MONTH(s.p_date)=11 THEN (sp.amt - sp.dis_amt) ELSE 0 END) AS november,
    SUM(CASE WHEN YEAR(s.p_date) > 2025 AND MONTH(s.p_date)=12 THEN (sp.amt - sp.dis_amt) ELSE 0 END) AS december,
    SUM(CASE WHEN YEAR(s.p_date) > 2025 AND MONTH(s.p_date)=1  THEN (sp.amt - sp.dis_amt) ELSE 0 END) AS january,
    SUM(CASE WHEN YEAR(s.p_date) > 2025 AND MONTH(s.p_date)=2  THEN (sp.amt - sp.dis_amt) ELSE 0 END) AS february,
    SUM(CASE WHEN YEAR(s.p_date) > 2025 AND MONTH(s.p_date)=3  THEN (sp.amt - sp.dis_amt) ELSE 0 END) AS march,

    SUM(CASE WHEN YEAR(s.p_date) > 2025 THEN (sp.amt - sp.dis_amt) ELSE 0 END) AS total

FROM sales s
JOIN sales_pre sp ON sp.maxid = s.maxid
JOIN invoice i ON i.invoice_no = s.invoice

WHERE 
s.p_date >= '$currentYears-04-01'
AND s.p_date <= '$nextYears-03-31'
AND i.company = '".$_SESSION['company']."'
AND sp.company_id = '".$_SESSION['company_id']."'
AND i.order_by = '".$_SESSION['user_id']."'
AND i.order_by IS NOT NULL
AND i.order_by <> ''

GROUP BY i.order_by, milestone_stage
ORDER BY i.order_by, milestone_stage";

$rs = mysql_query($qry, $db);
$prev_order = '';


$tot_april = $tot_may = $tot_june = $tot_july = 0;
$tot_august = $tot_september = $tot_october = 0;
$tot_november = $tot_december = 0;
$tot_january = $tot_february = $tot_march = 0;
$grand_total = 0;

$fresh_april = $fresh_may = $fresh_june = $fresh_july = 0;
$fresh_august = $fresh_september = $fresh_october = 0;
$fresh_november = $fresh_december = 0;
$fresh_january = $fresh_february = $fresh_march = 0;


while ($row = mysql_fetch_assoc($rs)) {
	
	if(strtolower($row['milestone_stage']) == 'fresh'){
    
    $fresh_april = $row['april'];
    $fresh_may = $row['may'];
    $fresh_june = $row['june'];
    $fresh_july = $row['july'];
    $fresh_august = $row['august'];
    $fresh_september = $row['september'];
    $fresh_october = $row['october'];
    $fresh_november = $row['november'];
    $fresh_december = $row['december'];
    $fresh_january = $row['january'];
    $fresh_february = $row['february'];
    $fresh_march = $row['march'];
}

if($prev_order != $row['order_by']) {
?>

<tr style="background:#e6d3d3;font-weight:bold;">
<td colspan="16"><?php echo $row['order_by']; ?> (<?php echo $row_sno['display_username'];?>)</td>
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

<?php
$prev_order = $row['order_by'];
}
?>


<tr>
<td><?php echo $row['milestone_stage']; ?></td>
<td><?php echo number_format($row['april'],2); ?></td>
<td><?php echo number_format($row['may'],2); ?></td>
<td><?php echo number_format($row['june'],2); ?></td>
<td><?php echo number_format($row['july'],2); ?></td>
<td><?php echo number_format($row['august'],2); ?></td>
<td><?php echo number_format($row['september'],2); ?></td>
<td><?php echo number_format($row['october'],2); ?></td>
<td><?php echo number_format($row['november'],2); ?></td>
<td><?php echo number_format($row['december'],2); ?></td>
<td><?php echo number_format($row['january'],2); ?></td>
<td><?php echo number_format($row['february'],2); ?></td>
<td><?php echo number_format($row['march'],2); ?></td>
<td><b><?php echo number_format($row['total'],2); ?></b></td>
</tr>

<?php
   
    $tot_april += $row['april'];
    $tot_may += $row['may'];
    $tot_june += $row['june'];
    $tot_july += $row['july'];
    $tot_august += $row['august'];
    $tot_september += $row['september'];
    $tot_october += $row['october'];
    $tot_november += $row['november'];
    $tot_december += $row['december'];
    $tot_january += $row['january'];
    $tot_february += $row['february'];
    $tot_march += $row['march'];
    $grand_total += $row['total'];
}
?>

<tr style="background:#d3e6d3;font-weight:bold;">
    <td>Total</td>
    <td><?php echo number_format($tot_april,2); ?></td>
    <td><?php echo number_format($tot_may,2); ?></td>
    <td><?php echo number_format($tot_june,2); ?></td>
    <td><?php echo number_format($tot_july,2); ?></td>
    <td><?php echo number_format($tot_august,2); ?></td>
    <td><?php echo number_format($tot_september,2); ?></td>
    <td><?php echo number_format($tot_october,2); ?></td>
    <td><?php echo number_format($tot_november,2); ?></td>
    <td><?php echo number_format($tot_december,2); ?></td>
    <td><?php echo number_format($tot_january,2); ?></td>
    <td><?php echo number_format($tot_february,2); ?></td>
    <td><?php echo number_format($tot_march,2); ?></td>
    <td><b><?php echo number_format($grand_total,2); ?></b></td>
</tr>




<?php 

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

// WHERE s.assign_to = '".$_SESSION['user_id']."'
// AND e.type = 'Commissions and fees'
// AND e.date >= '$currentYears-04-01'
// AND e.date <= '$nextYears-03-31'

// ";

$qry_emp_exp = "

SELECT  

SUM(CASE WHEN YEAR(e.date) > 2025 AND MONTH(e.date)=4  THEN e.amt ELSE 0 END) AS april,
SUM(CASE WHEN YEAR(e.date) > 2025 AND MONTH(e.date)=5  THEN e.amt ELSE 0 END) AS may,
SUM(CASE WHEN YEAR(e.date) > 2025 AND MONTH(e.date)=6  THEN e.amt ELSE 0 END) AS june,
SUM(CASE WHEN YEAR(e.date) > 2025 AND MONTH(e.date)=7  THEN e.amt ELSE 0 END) AS july,
SUM(CASE WHEN YEAR(e.date) > 2025 AND MONTH(e.date)=8  THEN e.amt ELSE 0 END) AS august,
SUM(CASE WHEN YEAR(e.date) > 2025 AND MONTH(e.date)=9  THEN e.amt ELSE 0 END) AS september,
SUM(CASE WHEN YEAR(e.date) > 2025 AND MONTH(e.date)=10 THEN e.amt ELSE 0 END) AS october,
SUM(CASE WHEN YEAR(e.date) > 2025 AND MONTH(e.date)=11 THEN e.amt ELSE 0 END) AS november,
SUM(CASE WHEN YEAR(e.date) > 2025 AND MONTH(e.date)=12 THEN e.amt ELSE 0 END) AS december,
SUM(CASE WHEN YEAR(e.date) > 2025 AND MONTH(e.date)=1  THEN e.amt ELSE 0 END) AS january,
SUM(CASE WHEN YEAR(e.date) > 2025 AND MONTH(e.date)=2  THEN e.amt ELSE 0 END) AS february,
SUM(CASE WHEN YEAR(e.date) > 2025 AND MONTH(e.date)=3  THEN e.amt ELSE 0 END) AS march,

SUM(CASE WHEN YEAR(e.date) > 2025 THEN e.amt ELSE 0 END) AS total

FROM emp_expenses e

JOIN support_tktdetails s 
ON e.ticket_id = 
CASE 
    WHEN s.sub_ticket = 'A' THEN CONCAT(s.tkt_id,'A')
    WHEN s.sub_ticket IS NULL OR s.sub_ticket = '' THEN s.tkt_id
    ELSE s.sub_ticket
END

WHERE s.assign_to = '".$_SESSION['user_id']."'
AND e.type = 'Commissions and fees'
AND e.date >= '$currentYears-04-01'
AND e.date <= '$nextYears-03-31'

";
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
<td><?php echo number_format($tot_april - $row_emp_exp['april'],2); ?></td>
<td><?php echo number_format($tot_may - $row_emp_exp['may'],2); ?></td>
<td><?php echo number_format($tot_june - $row_emp_exp['june'],2); ?></td>
<td><?php echo number_format($tot_july - $row_emp_exp['july'],2); ?></td>
<td><?php echo number_format($tot_august - $row_emp_exp['august'],2); ?></td>
<td><?php echo number_format($tot_september - $row_emp_exp['september'],2); ?></td>
<td><?php echo number_format($tot_october - $row_emp_exp['october'],2); ?></td>
<td><?php echo number_format($tot_november - $row_emp_exp['november'],2); ?></td>
<td><?php echo number_format($tot_december - $row_emp_exp['december'],2); ?></td>
<td><?php echo number_format($tot_january - $row_emp_exp['january'],2); ?></td>
<td><?php echo number_format($tot_february - $row_emp_exp['february'],2); ?></td>
<td><?php echo number_format($tot_march - $row_emp_exp['march'],2); ?></td>
<td><b><?php echo number_format($grand_total - $row_emp_exp['total'],2); ?></b></td>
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
WHERE add_by = '".$row_sno['sno']."'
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
$per_april = ($row_target['april'] > 0) ? ($fresh_april/$row_target['april'])*100 : 0;
$per_may = ($row_target['may'] > 0) ? ($fresh_may/$row_target['may'])*100 : 0;
$per_june = ($row_target['june'] > 0) ? ($fresh_june/$row_target['june'])*100 : 0;
$per_july = ($row_target['july'] > 0) ? ($fresh_july/$row_target['july'])*100 : 0;
$per_august = ($row_target['august'] > 0) ? ($fresh_august/$row_target['august'])*100 : 0;
$per_september = ($row_target['september'] > 0) ? ($fresh_september/$row_target['september'])*100 : 0;
$per_october = ($row_target['october'] > 0) ? ($fresh_october/$row_target['october'])*100 : 0;
$per_november = ($row_target['november'] > 0) ? ($fresh_november/$row_target['november'])*100 : 0;
$per_december = ($row_target['december'] > 0) ? ($fresh_december/$row_target['december'])*100 : 0;
$per_january = ($row_target['january'] > 0) ? ($fresh_january/$row_target['january'])*100 : 0;
$per_february = ($row_target['february'] > 0) ? ($fresh_february/$row_target['february'])*100 : 0;
$per_march = ($row_target['march'] > 0) ? ($fresh_march/$row_target['march'])*100 : 0;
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
$inc_april = $tot_april - $row_emp_exp['april'];
$inc_may = $tot_may - $row_emp_exp['may'];
$inc_june = $tot_june - $row_emp_exp['june'];
$inc_july = $tot_july - $row_emp_exp['july'];
$inc_august = $tot_august - $row_emp_exp['august'];
$inc_september = $tot_september - $row_emp_exp['september'];
$inc_october = $tot_october - $row_emp_exp['october'];
$inc_november = $tot_november - $row_emp_exp['november'];
$inc_december = $tot_december - $row_emp_exp['december'];
$inc_january = $tot_january - $row_emp_exp['january'];
$inc_february = $tot_february - $row_emp_exp['february'];
$inc_march = $tot_march - $row_emp_exp['march'];
?>

<?php
$months = array(
4=>'april',5=>'may',6=>'june',7=>'july',8=>'august',9=>'september',
10=>'october',11=>'november',12=>'december',1=>'january',2=>'february',3=>'march'
);
?>

<tr>
<td>Incentive Details</td>

<?php
foreach($months as $m=>$name){

    $achieved_conversion = $row_ticket_created[$name];
    $percentage = ${"per_".$name};

    $year_condition = ($m>=4) ? $currentYears : $nextYears;
	
	// $qry_incentive = "
    // SELECT *
    // FROM tbl_incentive_master
    // WHERE emp_id='".$_GET['select_order_by']."'
    // AND month='$m'
    // AND year='$year_condition'
    // AND $percentage >= from_percent
    // AND $achieved_conversion >= conversion_count
    // ORDER BY from_percent DESC
    // LIMIT 1
    // ";

    // $qry_incentive = "
    // SELECT *
    // FROM tbl_incentive_master
    // WHERE
     // $percentage >= from_percent
    // AND $achieved_conversion >= conversion_count
    // ORDER BY from_percent DESC
    // LIMIT 1
    // ";
	
	$qry_incentive = "
    SELECT *
    FROM tbl_incentive_master
    WHERE month='$m'
    AND year='$year_condition'
    AND $percentage >= from_percent
    AND $achieved_conversion >= conversion_count
    ORDER BY from_percent DESC
    LIMIT 1
    ";

    $rs_incentive = mysql_query($qry_incentive,$db);
    $row_incentive = mysql_fetch_assoc($rs_incentive);

    $sale_amount = ${"inc_".$name};   // inc_april, inc_may ...

    if(!empty($row_incentive['incentive_percent'])){

        $inc_amt = ($sale_amount * $row_incentive['incentive_percent'])/100;
        $inc_amt = number_format($inc_amt,2);

        echo "<td>".$inc_amt." (".$row_incentive['incentive_percent']."%)</td>";

    }else{

        echo "<td>0 (0%)</td>";
    }

}
?>
</tr>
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





