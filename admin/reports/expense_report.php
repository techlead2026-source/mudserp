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
            <h1 style="float:left;">Expense - Purchase MIS Report</h1>
		 </div>
		 <div class="col-md-3 col-sm-3 col-xs-12">
	
		</div>
		 <div class="col-md-3 col-sm-3 col-xs-12">
			<form class="mart15" method="get" action="expense_report.php" style="float:right; width:100%">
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
                                    <i class="fa fa-cogs"></i>Expense - Purchase MIS Report (FY: <?php echo $currentYears;?> - <?php echo $nextYears?>)
                                </div>

                            </div>
                            <div class="portlet-body">
                                
              <div class="table-scrollable" style="overflow-x:scroll;">
           <table class="table table-hover table-bordered" id="lead_info">
<thead>
<tr>
    <th>Expense</th>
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

$colTotals = array_fill(0, 12, 0);
$grandTotal = 0;

$qry_exp = "
SELECT type 
FROM emp_expenses 
WHERE company = '".$_SESSION['company']."'
AND date BETWEEN '$currentYear-04-01' AND '$nextYear-03-31'
AND expenses_type != 'Fixed Assets'
AND b_id = 0
GROUP BY type
";

$rs_emp = mysql_query($qry_exp, $db);

while($rowre = mysql_fetch_assoc($rs_emp)){
    $rowTotal = 0;
    $colIndex = 0;
?>
<tr>
    <td><?php echo $rowre['type']; ?></td>

<?php

for($m = 4; $m <= 12; $m++){

    $startDate = $currentYear . '-' . sprintf('%02d', $m) . '-01';
    $endDate   = date('Y-m-t', strtotime($startDate));

    $qry_month = "
    SELECT SUM(amt) AS total_amt
    FROM emp_expenses
    WHERE company = '".$_SESSION['company']."'
    AND date BETWEEN '$startDate' AND '$endDate'
    AND expenses_type != 'Fixed Assets'
    AND b_id = 0
    AND type = '".$rowre['type']."'
    ";

    $rs_month = mysql_query($qry_month, $db);
    $row_month = mysql_fetch_assoc($rs_month);

    $month_total = !empty($row_month['total_amt']) ? $row_month['total_amt'] : 0;

    echo "<td>".number_format($month_total,2)."</td>";

    $rowTotal += $month_total;
    $colTotals[$colIndex] += $month_total;
    $colIndex++;
}
for($m = 1; $m <= 3; $m++){

    $startDate = $nextYear . '-' . sprintf('%02d', $m) . '-01';
    $endDate   = date('Y-m-t', strtotime($startDate));

    $qry_month = "
    SELECT SUM(amt) AS total_amt
    FROM emp_expenses
    WHERE company = '".$_SESSION['company']."'
    AND date BETWEEN '$startDate' AND '$endDate'
    AND expenses_type != 'Fixed Assets'
    AND b_id = 0
    AND type = '".$rowre['type']."'
    ";

    $rs_month = mysql_query($qry_month, $db);
    $row_month = mysql_fetch_assoc($rs_month);

    $month_total = !empty($row_month['total_amt']) ? $row_month['total_amt'] : 0;

    echo "<td>".number_format($month_total,2)."</td>";

    $rowTotal += $month_total;
    $colTotals[$colIndex] += $month_total;
    $colIndex++;
}

echo "<td><strong>".number_format($rowTotal,2)."</strong></td>";
$grandTotal += $rowTotal;
?>
</tr>
<?php } ?>

<?php

$purchaseTotal = 0;

$qry_purchase = "
SELECT 
    MONTH(p_date) AS month_no,
    SUM(amt) AS total_amt
FROM purchase
WHERE company = '".$_SESSION['company']."'
AND p_date BETWEEN '$currentYear-04-01' AND '$nextYear-03-31'
AND b_id = 0
GROUP BY month_no
";

$rs_pur = mysql_query($qry_purchase, $db) or die(mysql_error($db));

$purchaseData = array();
while($row = mysql_fetch_assoc($rs_pur)){
    $purchaseData[$row['month_no']] = $row['total_amt'];
}

?>

<tr style="font-weight:bold; background:#fff2f2; color:#b30000;">
    <td>Total Purchase</td>
<?php
    $colIndex = 0;

for($m = 4; $m <= 12; $m++){
    $val = isset($purchaseData[$m]) ? $purchaseData[$m] : 0;
    $purchaseTotal += $val;

    // 🔥 ADD purchase into column total
    $colTotals[$colIndex] += $val;
    $colIndex++;

    echo "<td>".number_format($val,2)."</td>";
}

for($m = 1; $m <= 3; $m++){
    $val = isset($purchaseData[$m]) ? $purchaseData[$m] : 0;
    $purchaseTotal += $val;

    // 🔥 ADD purchase into column total
    $colTotals[$colIndex] += $val;
    $colIndex++;

    echo "<td>".number_format($val,2)."</td>";
}
?>


    <td><?php echo number_format($purchaseTotal,2); ?></td>
</tr>

<tr style="background:#f2f2f2;font-weight:bold;">
    <td>Total</td>
    <?php
    foreach($colTotals as $ct){
        echo "<td>".number_format($ct,2)."</td>";
    }
    ?>
   <?php
$finalGrandTotal = $grandTotal + $purchaseTotal;
?>

<td><?php echo number_format($finalGrandTotal,2); ?></td>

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





