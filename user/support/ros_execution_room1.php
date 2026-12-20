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
    <div class="content-wrapper" style="margin-left:0px !important;">


               <section class="content-header md_dvice">
		<div class="row" style="margin-top:20px !important;">
         <div class="col-md-6 col-sm-5 col-xs-12">
            <h1 style="float:left;">ROS EXECUTION ROOM</h1>
		 </div>
		 </div>
		 
		 
		<div class="row">
		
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
                                    <i class="fa fa-cogs"></i>ROS EXECUTION ROOM 
                                </div>

                            </div>
                            <div class="portlet-body">
                                
                               <div style="overflow-x:auto;">
                                  <table class="table table-hover table-bordered" id="lead_info">
									<thead>

									<tr>
										<th>Sno</th>
										<th>Stage</th>
										<th>Person</th>
										<th>Status</th>
										<th>Within 30 Days</th>
										<th>Within 60 Days</th>
										<th>Within 90 Days</th>
										<th>Within 120 Days</th>
										<th>Within 150 Days</th>
										<th>Older Than 150 Days</th>
										<th>Total</th>
									</tr>

									<tr>
										<th></th>
										<th><input type="text" placeholder="Search Stage"></th>
										<th><input type="text" placeholder="Search Person"></th>
										<th><input type="text" placeholder="Search Status"></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
									</tr>

									</thead>

									<?php 
									// ================= FETCH TICKETS ================= //
									$tickets = [];

									 $qry_tkt = "SELECT tkt_id, assign_to 
												FROM support_tktdetails 
												WHERE company_id = '".$_SESSION['company_id']."' 
												AND assign_to = '".$_SESSION['user_id']."'";

									$rs_tkt = mysqli_query($conn, $qry_tkt);

									while($row = mysqli_fetch_assoc($rs_tkt)){
										$tickets[$row['tkt_id']] = $row['assign_to'];
									}

									// Prevent empty IN()
									if(empty($tickets)){
										echo "<tbody><tr><td colspan='11'>No Data Found</td></tr></tbody></table>";
										exit;
									}

									$tkt_ids = implode("','", array_keys($tickets));


									// ================= FETCH LATEST STAGE ================= //
									$qry_stage_log = "
									SELECT s.cruent_updated, s.ticket_id, s.cruent_status, s.stage_number
									FROM stage_status_log s
									INNER JOIN (
										SELECT ticket_id, MAX(id) as max_id
										FROM stage_status_log
										WHERE ticket_id IN ('$tkt_ids') AND status_type = '0'
										GROUP BY ticket_id
									) t 
									ON s.id = t.max_id

									WHERE s.ticket_id IN ('$tkt_ids')
									AND s.stage_number IS NOT NULL 
									AND s.cruent_status IS NOT NULL
									AND s.stage_number IN (1,2,3,4,5,6,7)
									";

									$rs_stage_log = mysqli_query($conn, $qry_stage_log);


									// ================= SUMMARY LOGIC ================= //
									$summary = [];
									$current_date = new DateTime();

									while($row = mysqli_fetch_assoc($rs_stage_log)){
										
										$ticket_id = $row['ticket_id'];

										$stage  = $row['stage_number'];
										$person = $tickets[$row['ticket_id']];
										$status = $row['cruent_status'];

										$key = $stage.'|'.$person.'|'.$status;

										if(!isset($summary[$key])){
											$summary[$key] = [
												'stage' => $stage,
												'person' => $person,
												'status' => $status,
												'd30' => 0,
												'd60' => 0,
												'd90' => 0,
												'd120' => 0,
												'd150' => 0,
												'd150p' => 0,
												 'd30_ids' => [],
										'd60_ids' => [],
										'd90_ids' => [],
										'd120_ids' => [],
										'd150_ids' => [],
										'd150p_ids' => []
											];
										}

										// safer day calculation
										$days = (int)$current_date->diff(new DateTime($row['cruent_updated']))->format("%a");

										if($days <= 30){
											$summary[$key]['d30']++;
										}
										elseif($days <= 60){
											$summary[$key]['d60']++;
										}
										elseif($days <= 90){
											$summary[$key]['d90']++;
											  $summary[$key]['d90_ids'][] = $ticket_id;
										}
										elseif($days <= 120){
											$summary[$key]['d120']++;
										}
										elseif($days <= 150){
											$summary[$key]['d150']++;
											 
										}
										else{
											$summary[$key]['d150p']++;
											 $summary[$key]['d150p_ids'][] = $ticket_id;
											
										}
									}


									// ================= TOTALS ================= //
									$gt_d30 = $gt_d60 = $gt_d90 = $gt_d120 = $gt_d150 = $gt_d150p = $gt_total = 0;
									?>

									<tbody>

									<?php 
									$i = 1;

									if(!empty($summary)){
										foreach($summary as $row){

											$row_total = $row['d30'] + $row['d60'] + $row['d90'] + $row['d120'] + $row['d150'] + $row['d150p'];

											$gt_d30 += $row['d30'];
											$gt_d60 += $row['d60'];
											$gt_d90 += $row['d90'];
											$gt_d120 += $row['d120'];
											$gt_d150 += $row['d150'];
											$gt_d150p += $row['d150p'];
											$gt_total += $row_total;
									?>

									<tr>
									<td><?php echo $i++; ?></td>
									<td><?php echo $row['stage']; ?></td>
									<td><?php echo display_usernamebyuserid($row['person']); ?></td>
									<td><?php echo $row['status']; ?></td>

									<td><?php echo $row['d30']; ?></td>
									<td><?php echo $row['d60']; ?></td>
									<td>

									<?php echo $row['d90']; 

									// if(!empty($row['d90_ids'])){
										// echo "<br><small style='color:red'>";
										// echo implode(',', $row['d90_ids']);
										// echo "</small>";
									// }

									?></td>
									<td><?php echo $row['d120']; ?></td>
									<td><?php echo $row['d150']; ?></td>
									<td><?php echo $row['d150p'];
									// if(!empty($row['d150p_ids'])){
										// echo "<br><small style='color:red'>";
										// echo implode(',', $row['d150p_ids']);
										// echo "</small>";
									// }
									 ?></td>

									<td><?php echo $row_total; ?></td>
									</tr>

									<?php 
										}
									}
									?>

									<tr style="font-weight:bold; background:#f2f2f2;">
									<td>Total</td>
									<td></td>
									<td></td>
									<td></td>

									<td><?php echo $gt_d30; ?></td>
									<td><?php echo $gt_d60; ?></td>
									<td><?php echo $gt_d90; ?></td>
									<td><?php echo $gt_d120; ?></td>
									<td><?php echo $gt_d150; ?></td>
									<td><?php echo $gt_d150p; ?></td>

									<td><?php echo $gt_total; ?></td>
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





