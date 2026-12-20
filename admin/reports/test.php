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
			<form class="mart15" method="get" action="test.php" style="float:right; width:100%">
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

// ✅ STEP 0: INIT
$months = [
    '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
    '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
];

$milestone_months = [];

// ✅ STEP 1: MONTH-WISE TICKET ARRAY
$month_tickets = [
    '04'=>[],'05'=>[],'06'=>[],'07'=>[],'08'=>[],'09'=>[],
    '10'=>[],'11'=>[],'12'=>[],'01'=>[],'02'=>[],'03'=>[]
];

if(!empty($_GET['select_order_by'])){

    // user info
    $get_sno = "SELECT display_username, userid 
                FROM user 
                WHERE sno = '".intval($_GET['select_order_by'])."'";
    $rs_sno = mysqli_query($conn,$get_sno);
    $row_sno = mysqli_fetch_assoc($rs_sno);

    // ✅ STEP 2: FETCH TICKETS
    $qry_tickets = "
        SELECT tkt_id, sub_ticket, date 
        FROM support_tktdetails
        WHERE DATE(date) BETWEEN '$currentYears-04-01' AND '$nextYears-03-31'
        AND add_by = '".intval($_GET['select_order_by'])."'
        AND company_id ='".$_SESSION['company_id']."'
    ";

    $rs_tickets = mysqli_query($conn,$qry_tickets);

    while($row = mysqli_fetch_assoc($rs_tickets)){

        // ✅ SAME LOGIC (as your original)
        if ($row['sub_ticket']) {
            if ($row['sub_ticket'] == ' A') {
                $tkt_id = trim($row['tkt_id'].$row['sub_ticket']);
            } else {
                $tkt_id = trim($row['sub_ticket']);
            }
        } else {
            $tkt_id = trim($row['tkt_id']);
        }

        $month = date('m', strtotime($row['date']));

        // ✅ UNIQUE ticket per month
        if(!in_array($tkt_id, $month_tickets[$month])){
            $month_tickets[$month][] = $tkt_id;
        }
    }

    // ✅ STEP 3: CALCULATION
    foreach($month_tickets as $month => $tickets){

        foreach($tickets as $tkt_id){

            $qry_sale_pre = "
                SELECT maxid, rate, milestone_stage 
                FROM sales_pre 
                WHERE ticket_id = '$tkt_id'
            ";

            $rs_sale_pre = mysqli_query($conn,$qry_sale_pre);

            while($row_sale_pre = mysqli_fetch_assoc($rs_sale_pre)){

                $maxid = $row_sale_pre['maxid'];
                $rate  = $row_sale_pre['rate'];
                $stage = trim($row_sale_pre['milestone_stage']);

                if($stage == '' || is_null($stage)){
                    $stage = 'NO MILESTONE';
                }

                // ✅ ONLY CHECK (no multiplication)
               $qry_sales = "
    SELECT 1 
    FROM sales 
    WHERE maxid = '$maxid'
    AND MONTH(p_date) = '$month'
    AND YEAR(p_date) IN ('$currentYears','$nextYears')
    AND company = '".$_SESSION['company']."'
    LIMIT 1
";

                $rs_sales = mysqli_query($conn,$qry_sales);

                if(mysqli_num_rows($rs_sales) > 0){

                    // ✅ ADD ONCE
                    $months[$month] += $rate;

                    // milestone init
                    if(!isset($milestone_months[$stage])){
                        $milestone_months[$stage] = [
                            '04'=>0,'05'=>0,'06'=>0,'07'=>0,'08'=>0,'09'=>0,
                            '10'=>0,'11'=>0,'12'=>0,'01'=>0,'02'=>0,'03'=>0
                        ];
                    }

                    $milestone_months[$stage][$month] += $rate;
                }
            }
        }
    }
?>

<!-- ✅ USER HEADER -->
<tr>
    <td colspan='14'>
        <?= $row_sno['display_username'] ?> (<?= $row_sno['userid']?>)
    </td>
</tr>

<!-- ✅ MILESTONE TABLE -->
<?php foreach($milestone_months as $stage => $data){ ?>
<tr>
    <td><?= $stage ?></td>

    <?php foreach($data as $val){ ?>
        <td><?= number_format($val,2) ?></td>
    <?php } ?>

    <td><?= number_format(array_sum($data),2) ?></td>
</tr>
<?php } ?>

<!-- ✅ TOTAL SALES -->
<tr>
    <td><b>Sales Amount</b></td>

    <?php foreach($months as $val){ ?>
        <td><?= number_format($val,2) ?></td>
    <?php } ?>

    <td><b><?= number_format(array_sum($months),2) ?></b></td>
</tr>

<?php } ?>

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





