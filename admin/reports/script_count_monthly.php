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
            <h1 style="float:left;">Script Count Monthly</h1>
		 </div>
		 </div>
		 
		 
		<div class="row">
		<form class="mart15" method="get" action="script_count_monthly.php" style="float:right; width:100%">
			<div class="col-md-3">
						<div class="form-group">
							<?php
$current_year = date('Y');
$selected_year = isset($_POST['select_year']) ? $_POST['select_year'] : $current_year;
?>

<select name="select_year" class="form-control select2" required>
<?php
for($year = $current_year; $year >= 2020; $year--){
    
    $selected = ($year == $selected_year) ? "selected" : "";
    
    echo "<option value='$year' $selected>$year</option>";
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
                                    <i class="fa fa-cogs"></i>Script Count Monthly (FY <?php echo $currentYears."-".$nextYears?>)
                                </div>

                            </div>
                            <div class="portlet-body">
                                
                               <div style="overflow-x:auto;">
                                  <table class="table table-hover table-bordered" id="">
<thead>

 
		
<tr>
    <th>Script Month</th>
    <th>Total Scripts</th>
    <th>Total Customer</th>
</tr> 
</thead>

<tbody>

<?php 
$qry = "
SELECT 
    DATE_FORMAT(date, '%M') AS month_name,
    DATE_FORMAT(date, '%Y-%m') AS month_order,
    COUNT(*) AS total_tickets,
    COUNT(DISTINCT CASE 
        WHEN TRIM(sub_ticket) LIKE '% A' THEN cust_id 
    END) AS unique_customers
FROM support_tktdetails
WHERE date(date) BETWEEN '$currentYears-04-01' AND '$currentYears-12-31'
AND company_id = '527'
GROUP BY DATE_FORMAT(date, '%Y-%m')
ORDER BY month_order
";

$result = mysqli_query($conn, $qry);


while($row = mysqli_fetch_assoc($result)){
	
	?>
	
	
   <tr>
    <td><b><?php echo $row['month_name'] ?></b></td>
   <td><?php echo $row['total_tickets']?></td>
    <td><?php echo $row['unique_customers']?></td>
   </tr>
   
   <?php
}
?>

<?php 
 $qry2 = "
SELECT 
    DATE_FORMAT(date, '%M') AS month_name,
    DATE_FORMAT(date, '%Y-%m') AS month_order,
    COUNT(*) AS total_tickets,
    COUNT(DISTINCT CASE 
        WHEN TRIM(sub_ticket) LIKE '% A' THEN cust_id 
    END) AS unique_customers
FROM support_tktdetails
WHERE date(date) BETWEEN '$nextYears-01-01' AND '$nextYears-03-31'
AND company_id = '527'
GROUP BY DATE_FORMAT(date, '%Y-%m')
ORDER BY month_order
";

$result2 = mysqli_query($conn, $qry2);


while($row2 = mysqli_fetch_assoc($result2)){
	
	?>
	
	
   <tr>
    <td><b><?php echo $row2['month_name'] ?></b></td>
   <td><?php echo $row2['total_tickets']?></td>
    <td><?php echo $row2['unique_customers']?></td>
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

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    

<script>
$(document).ready(function() {

    var table = $('#lead_info').DataTable({
        scrollX: true,
        scrollCollapse: true,
        paging: true,
        pageLength: 30,
        lengthMenu: [30, 50, 80, 100],
        ordering: true,
        searching: true,
        fixedHeader: true,
        initComplete: function () {

            this.api().columns().every(function (i) {
                var column = this;

                $('input', this.header()).on('keyup change clear', function () {
                    if (column.search() !== this.value) {
                        column.search(this.value).draw();
                    }
                });

            });

        }
    });

});
</script>

    <?php
}

//end of check login if condition
?>





