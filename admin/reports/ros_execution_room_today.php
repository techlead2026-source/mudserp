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
            <h1 style="float:left;">ROS EXECUTION TODAY</h1>
		 </div>
		 </div>
		 
		 
				<div class="row">
			<form class="mart15" method="get" action="ros_execution_room_today.php" style="float:right; width:100%">
			
					
							<div class="col-md-3">
						<div class="form-group">
							<select name="stage_number" class="form-control select2" required>

    <option value="2" 
        <?php 
        if(isset($_GET['stage_number'])){
            if($_GET['stage_number'] == '2'){
                echo 'selected';
            }
        }else{
            echo 'selected';
        }
        ?>>
        2
    </option>

    <option value="3" 
        <?php 
        if(isset($_GET['stage_number']) && $_GET['stage_number'] == '3'){
            echo 'selected';
        }
        ?>>
        3
    </option>

    <option value="4" 
        <?php 
        if(isset($_GET['stage_number']) && $_GET['stage_number'] == '4'){
            echo 'selected';
        }
        ?>>
        4
    </option>

    <option value="5" 
        <?php 
        if(isset($_GET['stage_number']) && $_GET['stage_number'] == '5'){
            echo 'selected';
        }
        ?>>
        5
    </option>

</select>
							</div>
					</div>
					
					<div class="col-md-3">
    <div class="form-group">

        <input type="date" 
               class="form-control" 
               name="from_date"

               value="<?php 
               
               if(isset($_GET['from_date']) && $_GET['from_date'] != ''){
                   echo $_GET['from_date'];
               }else{
                   echo date('Y-m-d');
               }
               
               ?>">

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
                                    <i class="fa fa-cogs"></i>ROS EXECUTION ROOM TODAY 
                                </div>

                            </div>
                            <div class="portlet-body">
                                
                               <div style="overflow-x:auto;">
                                <?php 

// ================= FILTER (PHP 5 SAFE) =================
if(isset($_GET['stage_number']) && $_GET['stage_number'] != ''){
    $stage_number = $_GET['stage_number'];
}else{
    $stage_number = 2;
}

// ================= DATE FILTER =================
if(isset($_GET['from_date']) && $_GET['from_date'] != ''){
    $from_date = $_GET['from_date'];
}else{
    $from_date = date('Y-m-d');
}

if(isset($_GET['from_date']) && $_GET['from_date'] != ''){
    $to_date = $_GET['from_date'];
}else{
    $to_date = date('Y-m-d');
}

// ================= STAGE CONFIG =================
$stages = array(
    2 => array(
        'DOCS REC IN OFFICE',
        'STAMP PAPER ON WAY',
        'RTA DOCS REC',
        'RTA QUERY RESOLVED',
        'RTA LETTER NOT REC',
        'RTA QUERY',
        'RTA NOTARY PENDING',
        'RTA DOCS PREPARED',
        'MUDS PENDING'
    ),
    3 => array(
        'DOCS REC IN OFFICE',
        'DRAFT GENERATED',
        'NOTARY PENDING',
        'STAMP PAPER ON WAY',
        'STAMP PAPER PENDING',
        'STAMP PAPER DONE',
        'MUDS PENDING'
    ),
    4 => array(
        'IEPF'
    ),
    5 => array(
        'DOC REC IN OFFICE',
        'MUDS PENDING',
        'IEPF Docs Rec',
        'STAMP PAPER PENDING'
    )
);

// ================= SAFETY =================
if(!isset($stages[$stage_number])){
    $stage_number = 2;
}

$statuses = $stages[$stage_number];

$sr = 1;

// ================= STAGE COLUMN MAP =================
if($stage_number == 3){
    $stage_column = 'stage3';
}
elseif($stage_number == 4){
    $stage_column = 'stage4';
}
elseif($stage_number == 5){
    $stage_column = 'stage5';
}
else{
    $stage_column = 'stage2';
}

// ================= MASTER QUERY =================
$status_list_sql = "'" . implode("','", $statuses) . "'";

 $qry = "SELECT cust_id 
        FROM stage_master_status 
        WHERE $stage_column IN ($status_list_sql)
        AND company_id = '527'";

$rs = mysqli_query($conn, $qry);

$master_rows = array();

while($row = mysqli_fetch_assoc($rs)){
    $master_rows[] = $row;
}

// ================= IDS =================
$ids = array();

foreach($master_rows as $m){
    $ids[] = $m['cust_id'];
}

// ================= LOG PRELOAD =================
$log_data = array();

if(!empty($ids)){

    $id_list = "'" . implode("','", $ids) . "'";

     // echo $qry_logs = "
        // SELECT 
            // ticket_id,
            // cruent_status,
            // last_status,
            // cruent_updated
        // FROM stage_status_log 
        // WHERE stage_number = '$stage_number'
        // AND ticket_id IN ($id_list)
        // AND DATE(cruent_updated) 
            // BETWEEN '$from_date' AND '$to_date'
    // ";
	
	  // $qry_logs = "
        // SELECT 
            // ticket_id,
            // cruent_status,
            // last_status,
            // cruent_updated
        // FROM stage_status_log 
        // WHERE stage_number = '$stage_number' AND status_type = '0'       
        // AND DATE(cruent_updated) 
            // BETWEEN '$from_date' AND '$to_date'
    // ";
	
$stage_column = "stage".$stage_number;

$stage_column = "stage".$stage_number;

$qry_logs = "
SELECT
    l.ticket_id,
    l.cruent_status,
    l.last_status,
    l.cruent_updated
FROM stage_status_log l
INNER JOIN stage_master_status s
    ON s.cust_id = l.ticket_id
WHERE
    l.stage_number = '$stage_number'
    AND l.status_type = '0'
    AND DATE(l.cruent_updated) BETWEEN '$from_date' AND '$to_date'
    AND l.cruent_status = s.$stage_column
";
    $rs_logs = mysqli_query($conn, $qry_logs);

  $log_data = array();
$seen = array();

while($log = mysqli_fetch_assoc($rs_logs)) {

    // Ticket + Current Status ke basis par duplicate hatao
    $key = $log['ticket_id'].'|'.trim($log['cruent_status']);

    if (!isset($seen[$key])) {
        $seen[$key] = true;
        $log_data[] = $log;
    }
}
}
?>

<table class="table table-hover table-bordered">

<thead>
<tr>
    <th>Sno</th>
    <th>Stage</th>
    <th>Status</th>
    <th>Current Status Count(in)</th>
    <th>Moved From This Status(out)</th>
</tr>
</thead>

<tbody>

<?php

foreach($statuses as $status){

    $current_count = 0;
    $previous_count = 0;

    foreach($log_data as $log){

        $current_status = strtoupper(trim($log['cruent_status']));
        $last_status    = strtoupper(trim($log['last_status']));

        // ================= CURRENT STATUS =================
        if($current_status == strtoupper($status)){
            $current_count++;
        }

        // ================= PREVIOUS STATUS =================
        if($last_status == strtoupper($status)){
            $previous_count++;
        }
    }
?>

<tr>
    <td><?php echo $sr++; ?></td>

    <td>Stage <?php echo $stage_number; ?></td>

    <td><?php echo $status; ?></td>

    <td><?php echo $current_count; ?></td>

    <td><?php echo $previous_count; ?></td>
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





