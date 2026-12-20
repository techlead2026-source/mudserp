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
            <h1 style="float:left;">Sales-Milestone MIS Report</h1>
		 </div>
		 <div class="col-md-3 col-sm-3 col-xs-12">
	
		</div>
		 <div class="col-md-3 col-sm-3 col-xs-12">
			<form class="mart15" method="get" action="sales_milestone.php" style="float:right; width:100%">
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
                                    <i class="fa fa-cogs"></i>Sales-Milestone MIS Report (FY: <?php echo $currentYears;?> - <?php echo $nextYears?>)
                                </div>

                            </div>
                            <div class="portlet-body">
                                
                                <div class="table-scrollable" style="overflow-x:scroll;">
                                   <table class="table table-hover table-bordered" id="lead_info">
<thead>
<tr>
    <th>Sales-Milestonewise</th>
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
$qry = "
SELECT 
   CASE 
        WHEN sp.milestone_stage IS NULL OR sp.milestone_stage = '' 
        THEN 'No Milestone'
        ELSE sp.milestone_stage
    END AS milestone_stage,
	SUM(CASE WHEN DATE(s.p_date) = CURDATE() THEN sp.amt ELSE 0 END) AS today,
    SUM(CASE WHEN MONTH(s.p_date)=4  THEN sp.amt ELSE 0 END) AS april,
    SUM(CASE WHEN MONTH(s.p_date)=5  THEN sp.amt ELSE 0 END) AS may,
    SUM(CASE WHEN MONTH(s.p_date)=6  THEN sp.amt ELSE 0 END) AS june,
    SUM(CASE WHEN MONTH(s.p_date)=7  THEN sp.amt ELSE 0 END) AS july,
    SUM(CASE WHEN MONTH(s.p_date)=8  THEN sp.amt ELSE 0 END) AS august,
    SUM(CASE WHEN MONTH(s.p_date)=9  THEN sp.amt ELSE 0 END) AS september,
    SUM(CASE WHEN MONTH(s.p_date)=10 THEN sp.amt ELSE 0 END) AS october,
    SUM(CASE WHEN MONTH(s.p_date)=11 THEN sp.amt ELSE 0 END) AS november,
    SUM(CASE WHEN MONTH(s.p_date)=12 THEN sp.amt ELSE 0 END) AS december,
    SUM(CASE WHEN MONTH(s.p_date)=1  THEN sp.amt ELSE 0 END) AS january,
    SUM(CASE WHEN MONTH(s.p_date)=2  THEN sp.amt ELSE 0 END) AS february,
    SUM(CASE WHEN MONTH(s.p_date)=3  THEN sp.amt ELSE 0 END) AS march,

    SUM(sp.amt) AS total

FROM sales s
INNER JOIN sales_pre sp ON sp.maxid = s.maxid

WHERE s.company = '".$_SESSION['company']."'
AND sp.company_id = '".$_SESSION['company_id']."'
AND s.p_date BETWEEN '$currentYears-04-01' AND '$nextYears-03-31'
GROUP BY 
    CASE 
        WHEN sp.milestone_stage IS NULL OR sp.milestone_stage = '' 
        THEN 'No Milestone'
        ELSE sp.milestone_stage
    END
";

$rs = mysql_query($qry, $db);

$tot_today = 0;
$tot_april = $tot_may = $tot_june = $tot_july = 0;
$tot_august = $tot_september = $tot_october = 0;
$tot_november = $tot_december = 0;
$tot_january = $tot_february = $tot_march = 0;
$grand_total = 0;


while ($row = mysql_fetch_assoc($rs)) {
	$tot_april     += $row['april'];
    $tot_may       += $row['may'];
    $tot_june      += $row['june'];
    $tot_july      += $row['july'];
    $tot_august    += $row['august'];
    $tot_september += $row['september'];
    $tot_october   += $row['october'];
    $tot_november  += $row['november'];
    $tot_december  += $row['december'];
    $tot_january   += $row['january'];
    $tot_february  += $row['february'];
    $tot_march     += $row['march'];
    $grand_total   += $row['total'];
	$tot_today += $row['today'];

?>
<tr>
    <td><?php echo $row['milestone_stage']; ?></td>
	<td><?php echo number_format($row['today'],2); ?></td>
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


<?php } ?>

<tr style="background:#f5f5f5;font-weight:bold;">
    <td>Total</td>
    <td><?php echo number_format($tot_today,2); ?></td>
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
    <td><?php echo number_format($grand_total,2); ?></td>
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





