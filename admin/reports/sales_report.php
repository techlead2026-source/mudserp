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
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">


               <section class="content-header md_dvice">
		<div class="row">
         <div class="col-md-6 col-sm-5 col-xs-12">
            <h1 style="float:left;">Sales MIS Report</h1>
		 </div>
		 <div class="col-md-3 col-sm-3 col-xs-12">
	
		</div>
		 <div class="col-md-3 col-sm-3 col-xs-12">
			<form class="mart15" method="get" action="sales_report.php" style="float:right; width:100%">
					<div class="col-md-9">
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
                                    <i class="fa fa-cogs"></i>Sales MIS Report (FY: <?php echo $currentYears;?> - <?php echo $nextYears?>)
                                </div>

                            </div>
                            <div class="portlet-body">
                                
                                <div class="table-scrollable" style="overflow-x:scroll;">
                                   <table class="table table-hover table-bordered" id="lead_info">
<thead>
<tr>
    <th>Sales</th>
    <th>Today</th>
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
$currentYear = $currentYears;
$nextYear    = $nextYears;

$qry = "
SELECT 
    SUBSTRING_INDEX(invoice,'/',1) AS company_code,
    MONTH(p_date) AS month_no,
    YEAR(p_date) AS year_no,
    SUM(amt) AS total_amt
FROM sales
WHERE company = '".$_SESSION['company']."'
AND p_date BETWEEN '$currentYear-04-01' AND '$nextYear-03-31'
AND b_id = 0
AND invoice LIKE '%/%/%'
AND invoice NOT REGEXP '^[0-9]+'
AND invoice NOT LIKE 'PI%'
GROUP BY company_code, year_no, month_no
ORDER BY company_code, year_no, month_no
";

$rs = mysql_query($qry, $db) or die(mysql_error($db));

$data = array();

while($row = mysql_fetch_assoc($rs)){
    $key   = $row['company_code'];
    $month = $row['month_no'];
    $data[$key][$month] = $row['total_amt'];
}

$qry_today = "
SELECT 
    SUBSTRING_INDEX(invoice,'/',1) AS company_code,
    SUM(amt) AS total_amt
FROM sales
WHERE company = '".$_SESSION['company']."'
AND DATE(p_date) = '".date('Y-m-d')."'
AND b_id = 0
AND invoice LIKE '%/%/%'
AND invoice NOT REGEXP '^[0-9]+'
AND invoice NOT LIKE 'PI%'
GROUP BY company_code
";

$rs_today = mysql_query($qry_today, $db);
$todayData = [];
while($row = mysql_fetch_assoc($rs_today)){
    $todayData[$row['company_code']] = $row['total_amt'];
}


$columnTotal = array();
$grandTotal  = 0;
$todayGrossTotal  = 0;

foreach($data as $company => $months){
    $rowTotal = 0;
?>
<tr>
    <td><?php echo $company; ?></td>
	
	<?php
// TODAY
$todayVal = isset($todayData[$company]) ? $todayData[$company] : 0;

$rowTotal += $todayVal;
$todayGrossTotal += $todayVal;

echo "<td>" . number_format($todayVal, 2) . "</td>";
?>


    <?php
    for($m = 4; $m <= 12; $m++){
        $val = isset($months[$m]) ? $months[$m] : 0;
        $rowTotal += $val;
        if(!isset($columnTotal[$m])){
            $columnTotal[$m] = 0;
        }
        $columnTotal[$m] += $val;
        echo "<td>".number_format($val,2)."</td>";
    }

    for($m = 1; $m <= 3; $m++){
        $val = isset($months[$m]) ? $months[$m] : 0;
        $rowTotal += $val;

        if(!isset($columnTotal[$m])){
            $columnTotal[$m] = 0;
        }
        $columnTotal[$m] += $val;

        echo "<td>".number_format($val,2)."</td>";
    }

    $grandTotal += $rowTotal;
    ?>

    <td><strong><?php echo number_format($rowTotal,2); ?></strong></td>
</tr>
<?php } ?>


<tr style="font-weight:bold; background:#f3f3f3;">
    <td>GROSS TOTAL</td>
	 <td><?php echo number_format($todayGrossTotal,2); ?></td>

    <?php
    for($m = 4; $m <= 12; $m++){
        $val = isset($columnTotal[$m]) ? $columnTotal[$m] : 0;
        echo "<td>".number_format($val,2)."</td>";
    }

    for($m = 1; $m <= 3; $m++){
        $val = isset($columnTotal[$m]) ? $columnTotal[$m] : 0;
        echo "<td>".number_format($val,2)."</td>";
    }
    ?>

    <td><?php echo number_format($grandTotal,2); ?></td>
</tr>

<?php

$qry_cre = "
SELECT 
    MONTH(p_date) AS month_no,
    SUM(amt) AS total_amt
FROM credit_not
WHERE company = '".$_SESSION['company']."'
AND p_date BETWEEN '$currentYear-04-01' AND '$nextYear-03-31'
AND b_id = 0
GROUP BY month_no
";

$rs_cre = mysql_query($qry_cre, $db) or die(mysql_error($db));

$creditData = array();
while($row = mysql_fetch_assoc($rs_cre)){
    $creditData[$row['month_no']] = $row['total_amt'];
}


$creditTotal = 0;



$qry_cre_today = "
SELECT SUM(amt) AS total_amt
FROM credit_not
WHERE company = '".$_SESSION['company']."'
AND DATE(p_date) = '".date('Y-m-d')."'
AND b_id = 0
";
$rs_cre_today = mysql_query($qry_cre_today, $db) or die(mysql_error($db));
$rowre_credit = mysql_fetch_assoc($rs_cre_today);
$today_credit = 0;
if ($rowre_credit && !empty($rowre_credit['total_amt'])) {
    $today_credit = $rowre_credit['total_amt'];
}


?>

<tr style="font-weight:bold; background:#fff2f2; color:#b30000;">
    <td>CREDIT NOTE</td>
    <td><?php echo number_format($today_credit,2)?></td>

    <?php
    for($m = 4; $m <= 12; $m++){
        $val = isset($creditData[$m]) ? $creditData[$m] : 0;
        $creditTotal += $val;
        echo "<td>".number_format($val,2)."</td>";
    }

    for($m = 1; $m <= 3; $m++){
        $val = isset($creditData[$m]) ? $creditData[$m] : 0;
        $creditTotal += $val;
        echo "<td>".number_format($val,2)."</td>";
    }
    ?>

    <td><?php echo number_format($creditTotal,2); ?></td>
</tr>

<tr style="font-weight:bold; background:#e9f7ef; color:#0b6b3a;">
    <td>NET SALE</td>
	<?php $todayNetSale = $todayGrossTotal - $today_credit;?>
    <td><?php echo number_format($todayNetSale,2);?></td>

    <?php
    $netGrandTotal = 0;

    // April to December
    for($m = 4; $m <= 12; $m++){
        $gross  = isset($columnTotal[$m]) ? $columnTotal[$m] : 0;
        $credit = isset($creditData[$m]) ? $creditData[$m] : 0;

        $net = $gross - $credit;
        $netGrandTotal += $net;

        echo "<td>".number_format($net,2)."</td>";
    }

    // January to March
    for($m = 1; $m <= 3; $m++){
        $gross  = isset($columnTotal[$m]) ? $columnTotal[$m] : 0;
        $credit = isset($creditData[$m]) ? $creditData[$m] : 0;

        $net = $gross - $credit;
        $netGrandTotal += $net;

        echo "<td>".number_format($net,2)."</td>";
    }
    ?>

    <td><?php echo number_format($netGrandTotal,2); ?></td>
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
    <?php
}

//end of check login if condition
?>





