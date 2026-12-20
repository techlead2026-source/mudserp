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
	$selected = ($selectedYear == '1970') ? " selected='selected'" : "";
    $options .= "<option value='1970'".$selected.">All Data</option>\n";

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
	 
	 if($currentYears == '1970'){
		$nextYears = date('Y') + 1; 
	 }
	 else{
	$nextYears = $currentYears + 1;
	 }
	
		visited($_SERVER['REMOTE_ADDR'], "Visited:MIS Report Management/Remarks MIS Report Page | Year Selected: ".$currentYears."-".$nextYears, $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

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
.table-remark{
    width:auto !important;
    display:inline-table;
}

.table-remark th,
.table-remark td{
    white-space:nowrap;
}

.table-remark th:last-child,
.table-remark td:last-child{
    width:80px;
}
</style>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">


               <section class="content-header md_dvice">
		<div class="row">
         <div class="col-md-6 col-sm-5 col-xs-12">
            <h1 style="float:left;">Remarks Dropdown All Data</h1>
		 </div>
		 </div>
		 
		 
		<div class="row">
		<form class="mart15" method="get" action="remarks_mis.php" style="float:right; width:100%">
		
			<div class="col-md-2">
						<div class="form-group">
							

	<select name="assign_to" class="form-control select2" style="" required>
	<option selected disabled>--Select RM--</option>
				<?php 
		$qry_user = "select userid,display_username from user where company_id ='".$_SESSION['company_id']."' and LOWER(user_status) ='active'";
				$rs_user = mysqli_query($conn,$qry_user);
				while($row_user = mysqli_fetch_assoc($rs_user)){
					
					?>
					
					<option value="<?php echo $row_user['userid']?>" <?php if($_GET['assign_to'] == $row_user['userid']){echo 'selected';}?>><?php echo $row_user['display_username']?></option>
					<?php
				}
					?>				
		<option></option>

							</select>
					
						</div>
					</div>
					
					
					
					
			<div class="col-md-2">
						<div class="form-group">
							<?php
$current_year = date('Y');
$selected_year = isset($_POST['select_year']) ? $_POST['select_year'] : $current_year;
?>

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
		
		
		<?php

$remarks = [];

$qry_remark = "
SELECT DISTINCT remarks
FROM revenue_due_master
WHERE company_id='".$_SESSION['company_id']."'
AND remarks IS NOT NULL
AND remarks!=''
ORDER BY remarks
";

$rs_remark = mysqli_query($conn,$qry_remark);

while($row_remark = mysqli_fetch_assoc($rs_remark)){
    $remarks[] = $row_remark['remarks'];
}

?>


        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                  
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Remarks Dropdown All Data (FY <?php echo $currentYears."-".$nextYears?>)
                                </div>

                            </div>
                            <div class="portlet-body">
                                
                              <div style="overflow-x:auto;">
                               <table class="table table-hover table-bordered"
       style="width:auto !important; display:inline-table;">

<thead>
<tr>
    <th>RM</th>

    <?php
	$column_totals = array();
    foreach($remarks as $remark){
		 $column_totals[$remark] = 0;
        echo "<th>".$remark."</th>";
    }
    ?>
	  <th>Total</th>
</tr>
</thead>

<tbody>
<?php 

if(empty($_GET['assign_to'])){
$qry_tkt = "
SELECT
    assign_to,
    GROUP_CONCAT(DISTINCT tkt_id) AS tkt_ids
FROM support_tktdetails
WHERE DATE(date) BETWEEN '$currentYears-04-01' AND '$nextYears-03-31'
AND company_id = '".$_SESSION['company_id']."'
GROUP BY assign_to
";
}
else{
 $qry_tkt = "
SELECT
    assign_to,
    GROUP_CONCAT(DISTINCT tkt_id) AS tkt_ids
FROM support_tktdetails
WHERE DATE(date) BETWEEN '$currentYears-04-01' AND '$nextYears-03-31'
AND company_id = '".$_SESSION['company_id']."' AND assign_to ='".$_GET['assign_to']."'
GROUP BY assign_to
";	
}

$rs_tkt = mysqli_query($conn,$qry_tkt);

while($row_tkt = mysqli_fetch_assoc($rs_tkt))
{
    $assign_to = $row_tkt['assign_to'];

    // saari ticket ids
    $tkt_ids = $row_tkt['tkt_ids']; // 101,102,103,104

    //echo $assign_to."<br>";

    // baad me use karne ke liye
    $tkt_ids_array = explode(',', $tkt_ids);
	?>
	<tr>
<td><?php echo display_usernamebyuserid($assign_to); ?></td>

<?php
$row_total = 0;
foreach($remarks as $remark)
{
    $qry_count = "
    SELECT COUNT(*) AS total
    FROM revenue_due_master
    WHERE company_id='".$_SESSION['company_id']."'
    AND remarks='".mysqli_real_escape_string($conn,$remark)."'
    AND tkt_id IN ($tkt_ids)
    ";

    $rs_count = mysqli_query($conn,$qry_count);
    $row_count = mysqli_fetch_assoc($rs_count);
	 $count = $row_count['total'];
	  $row_total += $count; // row total

    // Column total add
    $column_totals[$remark] += $count;

    echo "<td>".$row_count['total']."</td>";
}
?>

<td><b><?php echo $row_total; ?></b></td>

</tr>
	
	<?php 
}
?>

<tr style="font-weight:bold;">
    <td>Total</td>

    <?php

    $grand_total = 0;

    foreach($remarks as $remark)
    {
        echo "<td>".$column_totals[$remark]."</td>";
        $grand_total += $column_totals[$remark];
    }
    ?>

    <td><?php echo $grand_total; ?></td>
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





