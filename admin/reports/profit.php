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
            <h1 style="float:left;">Net Profit Report</h1>
		 </div>
		 <div class="col-md-3 col-sm-3 col-xs-12">
	
		</div>
		 <div class="col-md-3 col-sm-3 col-xs-12">
			<form class="mart15" method="get" action="profit.php" style="float:right; width:100%">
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
                                    <i class="fa fa-cogs"></i>Net Profit Report (FY: <?php echo $currentYears;?> - <?php echo $nextYears?>)
                                </div>

                            </div>
                            <div class="portlet-body">
                                
                                <div class="table-scrollable" style="overflow-x:scroll;">
  <table class="table table-hover table-bordered" id="lead_info">
<thead>
<tr>
    <th>Sales</th>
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
    SUM(amt) AS total_amt
FROM sales
WHERE company = '".$_SESSION['company']."'
AND p_date BETWEEN '$currentYear-04-01' AND '$nextYear-03-31'
AND b_id = 0
AND invoice LIKE '%/%/%'
AND invoice NOT REGEXP '^[0-9]+'
AND invoice NOT LIKE 'PI%'
GROUP BY company_code, MONTH(p_date)
ORDER BY company_code, MONTH(p_date)
";

$rs = mysql_query($qry, $db) or die(mysql_error($db));

$salesData = array();

while($row = mysql_fetch_assoc($rs)){
    $company = $row['company_code'];
    $month   = $row['month_no'];

    if(!isset($salesData[$company])){
        $salesData[$company] = array();
    }

    $salesData[$company][$month] = $row['total_amt'];
}


$qry_exp = "
SELECT 
    company_emp,
    MONTH(date) AS month_no,
    SUM(amt) AS total_amt
FROM emp_expenses
WHERE company = '".$_SESSION['company']."'
AND date BETWEEN '$currentYear-04-01' AND '$nextYear-03-31'
AND expenses_type != 'Fixed Assets'
AND b_id = 0
GROUP BY company_emp, MONTH(date)
";

$rs_exp = mysql_query($qry_exp, $db) or die(mysql_error($db));

$expenseData = array();

while($row = mysql_fetch_assoc($rs_exp)){
    $company = $row['company_emp'];
    $month   = $row['month_no'];

    if(!isset($expenseData[$company])){
        $expenseData[$company] = array();
    }

    $expenseData[$company][$month] = $row['total_amt'];
}




 $qry_purchase = "
SELECT 
    company_pur,
    MONTH(p_date) AS month_no,
    SUM(amt) AS total_amt
FROM purchase
WHERE company = '".$_SESSION['company']."'
AND p_date BETWEEN '$currentYear-04-01' AND '$nextYear-03-31'
AND b_id = 0
GROUP BY company_pur, MONTH(p_date)
";

$rs_pur = mysql_query($qry_purchase, $db) or die(mysql_error($db));

$purchaseData = array();

while($row = mysql_fetch_assoc($rs_pur)){
    $company = $row['company_pur'];
    $month   = $row['month_no'];

    if(!isset($purchaseData[$company])){
        $purchaseData[$company] = array();
    }

    $purchaseData[$company][$month] = $row['total_amt'];
}


$columnTotal = array();
$grandTotal  = 0;

foreach($salesData as $company => $months){

    $rowTotal = 0;

    echo "<tr>";
    echo "<td>".$company."</td>";

    for($m = 4; $m <= 12; $m++){

        $saleVal = isset($months[$m]) ? $months[$m] : 0;
        $expense = isset($expenseData[$company][$m]) ? $expenseData[$company][$m] : 0;
        $purchase = isset($purchaseData[$company][$m]) ? $purchaseData[$company][$m] : 0;

        $finalVal = $saleVal - $expense - $purchase;

        $rowTotal += $finalVal;

        if(!isset($columnTotal[$m])){
            $columnTotal[$m] = 0;
        }
        $columnTotal[$m] += $finalVal;

        echo "<td>".number_format($finalVal,2)."</td>";
    }

  
    for($m = 1; $m <= 3; $m++){

        $saleVal = isset($months[$m]) ? $months[$m] : 0;
        $expense = isset($expenseData[$company][$m]) ? $expenseData[$company][$m] : 0;
		$purchase = isset($purchaseData[$company][$m]) ? $purchaseData[$company][$m] : 0;

        $finalVal = $saleVal - $expense - $purchase;

        $rowTotal += $finalVal;

        if(!isset($columnTotal[$m])){
            $columnTotal[$m] = 0;
        }
        $columnTotal[$m] += $finalVal;

        echo "<td>".number_format($finalVal,2)."</td>";
    }

    $grandTotal += $rowTotal;

    echo "<td><strong>".number_format($rowTotal,2)."</strong></td>";
    echo "</tr>";
}
?>


<?php 
$qry_credit_note = "
SELECT 
    MONTH(p_date) AS month_no,
    SUM(amt) AS total_amt
FROM credit_not
WHERE company = '".$_SESSION['company']."'
AND p_date BETWEEN '$currentYear-04-01' AND '$nextYear-03-31' AND b_id=0
GROUP BY MONTH(p_date)
";

$rs_exp = mysql_query($qry_credit_note, $db) or die(mysql_error($db));

$april_total    = 0;
$may_total      = 0;
$june_total     = 0;
$july_total     = 0;
$august_total   = 0;
$september_total= 0;
$october_total  = 0;
$november_total = 0;
$december_total = 0;
$january_total  = 0;
$february_total = 0;
$march_total    = 0;

while($row = mysql_fetch_assoc($rs_exp)){
    switch($row['month_no']){
        case 4:  $april_total     = $row['total_amt']; break;
        case 5:  $may_total       = $row['total_amt']; break;
        case 6:  $june_total      = $row['total_amt']; break;
        case 7:  $july_total      = $row['total_amt']; break;
        case 8:  $august_total    = $row['total_amt']; break;
        case 9:  $september_total = $row['total_amt']; break;
        case 10: $october_total   = $row['total_amt']; break;
        case 11: $november_total  = $row['total_amt']; break;
        case 12: $december_total  = $row['total_amt']; break;
        case 1:  $january_total   = $row['total_amt']; break;
        case 2:  $february_total  = $row['total_amt']; break;
        case 3:  $march_total     = $row['total_amt']; break;
    }
}

// echo $april_total;

?>

<?php
$april_sales = $may_sales = $june_sales = $july_sales = 0;
$august_sales = $september_sales = $october_sales = 0;
$november_sales = $december_sales = $january_sales = 0;
$february_sales = $march_sales = 0;
?>

<tr style="font-weight:bold; background:#f5f5f5;">
    <td>NET Profit</td>

    <?php
    
    for($m = 4; $m <= 12; $m++){
        $val = isset($columnTotal[$m]) ? $columnTotal[$m] : 0;
		switch($m){
        case 4:  $april_sales = $val; break;
        case 5:  $may_sales = $val; break;
        case 6:  $june_sales = $val; break;
        case 7:  $july_sales = $val; break;
        case 8:  $august_sales = $val; break;
        case 9:  $september_sales = $val; break;
        case 10: $october_sales = $val; break;
        case 11: $november_sales = $val; break;
        case 12: $december_sales = $val; break;
    }
        echo "<td>".number_format($val,2)."</td>";
    }

   
    for($m = 1; $m <= 3; $m++){
        $val = isset($columnTotal[$m]) ? $columnTotal[$m] : 0;
		 switch($m){
        case 1: $january_sales = $val; break;
        case 2: $february_sales = $val; break;
        case 3: $march_sales = $val; break;
    }
        echo "<td>".number_format($val,2)."</td>";
    }
    ?>

    <td><?php echo number_format($grandTotal,2); ?></td>
</tr>


<?php

$total_credit_note = $april_total + $may_total + $june_total + $july_total +
                     $august_total + $september_total + $october_total +
                     $november_total + $december_total + $january_total +
                     $february_total + $march_total;
?>

<tr style="font-weight:bold; background:#f5f5f5;">
    <td>Credit Note</td>
    <td><?php echo $april_total; ?></td>
    <td><?php echo $may_total; ?></td>
    <td><?php echo $june_total; ?></td>
    <td><?php echo $july_total; ?></td>
    <td><?php echo $august_total; ?></td>
    <td><?php echo $september_total; ?></td>
    <td><?php echo $october_total; ?></td>
    <td><?php echo $november_total; ?></td>
    <td><?php echo $december_total; ?></td>
    <td><?php echo $january_total; ?></td>
    <td><?php echo $february_total; ?></td>
    <td><?php echo $march_total; ?></td>
    <td><strong><?php echo $total_credit_note; ?></strong></td>
</tr>


<?php
$net_april    = $april_sales - $april_total;
$net_may      = $may_sales - $may_total;
$net_june     = $june_sales - $june_total;
$net_july     = $july_sales - $july_total;
$net_august   = $august_sales - $august_total;
$net_september= $september_sales - $september_total;
$net_october  = $october_sales - $october_total;
$net_november = $november_sales - $november_total;
$net_december = $december_sales - $december_total;
$net_january  = $january_sales - $january_total;
$net_february = $february_sales - $february_total;
$net_march    = $march_sales - $march_total;

$net_total = $grandTotal - $total_credit_note;
?>

<tr style="font-weight:bold; background:#f5f5f5;">
    <td>Grand Net Profit</td>
    <td><?php echo number_format($net_april,2); ?></td>
    <td><?php echo number_format($net_may,2); ?></td>
    <td><?php echo number_format($net_june,2); ?></td>
    <td><?php echo number_format($net_july,2); ?></td>
    <td><?php echo number_format($net_august,2); ?></td>
    <td><?php echo number_format($net_september,2); ?></td>
    <td><?php echo number_format($net_october,2); ?></td>
    <td><?php echo number_format($net_november,2); ?></td>
    <td><?php echo number_format($net_december,2); ?></td>
    <td><?php echo number_format($net_january,2); ?></td>
    <td><?php echo number_format($net_february,2); ?></td>
    <td><?php echo number_format($net_march,2); ?></td>
    <td><strong><?php echo number_format($net_total,2); ?></strong></td>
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
    



    <?php
}

//end of check login if condition
?>





