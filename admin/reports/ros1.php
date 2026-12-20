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
    <th>Status</th>
    <th>Pendency Older Than 30 Days</th>
    <th>Pendency Older Than 15 Days</th>
    <th>Pendency Older Than 10 Days</th>
    <th>Pendency Older Than 3 Days</th>
    <th>Pendency within 3 Days</th>
    <th>Total</th>
</tr>

 <tr>
    <th></th>
    <th><input type="text" placeholder="Search Stage"></th>
    <th><input type="text" placeholder="Search Status"></th>
    <th></th>
    <th></th>
    <th></th>
    <th></th>
    <th></th>
    <th></th>
</tr>
</thead>

<tbody>
<?php 

// $qry_stage_log = "
// ============== Latest status per ticket ============ //
// SELECT s.cruent_updated, s.ticket_id, s.cruent_status, s.stage_number
// FROM stage_status_log s
// WHERE s.stage_number IS NOT NULL 
// AND s.stage_number != ''
// AND s.cruent_status IS NOT NULL 
// AND s.cruent_status != ''
// AND s.id IN (
    // SELECT MAX(id) 
    // FROM stage_status_log 
    // GROUP BY ticket_id
// )
// ";

// $qry_stage_log = "
// SELECT s.cruent_updated, s.ticket_id, s.cruent_status, s.stage_number
// FROM stage_status_log s
// INNER JOIN (
    // SELECT ticket_id, stage_number, MAX(id) as max_id
    // FROM stage_status_log
    // GROUP BY ticket_id, stage_number
// ) t 
// ON s.id = t.max_id

// WHERE s.stage_number IS NOT NULL 
// AND s.stage_number != ''
// AND s.cruent_status IS NOT NULL 
// AND s.cruent_status != ''

// AND (


    // (s.stage_number = 2 AND s.cruent_status IN (
        // 'MUDS PENDING',
        // 'DOCS REC IN OFFICE',
        // 'STAMP PAPER ON WAY',
        // 'RTA DOCS REC',
        // 'RTA Query Resolved',
        // 'RTA LETTER NOT REC',
        // 'RTA QUERY',
        // 'RTA NOTARY PENDING',
        // 'RTA Docs Prepared'
    // ))

    // OR


    // (s.stage_number = 3 AND s.cruent_status IN (
        // 'DOCS REC IN OFFICE',
        // 'DRAFT GENERATED',
        // 'NOTARY PENDING',
        // 'STAMP PAPER ON WAY',
        // 'STAMP PAPER PENDING',
        // 'STAMP PAPER DONE',
        // 'MUDS PENDING'
    // ))

    // OR


    // (s.stage_number = 4 AND s.cruent_status IN (
        // 'IEPF'
    // ))

    // OR


    // (s.stage_number = 5 AND s.cruent_status IN (
        // 'DOC REC IN OFFICE',
        // 'MUDS PENDING',
        // 'IEPF Docs Rec',
        // 'STAMP PAPER PENDING'
    // ))

    // OR

    // (s.stage_number IN (1,6,7))

// )
// ";


$qry_stage_log = "
SELECT s.cruent_updated, s.ticket_id, s.cruent_status, s.stage_number
FROM stage_status_log s
INNER JOIN (
    SELECT ticket_id, stage_number, MAX(id) as max_id
    FROM stage_status_log
    GROUP BY ticket_id, stage_number
) t 
ON s.id = t.max_id

WHERE s.stage_number IS NOT NULL 
AND s.stage_number != ''
AND s.cruent_status IS NOT NULL 
AND s.cruent_status != ''

AND (


    (s.stage_number = 2 AND s.cruent_status IN (
        'MUDS PENDING',
        'DOCS REC IN OFFICE',
        'STAMP PAPER ON WAY',
        'RTA DOCS REC',
        'RTA Query Resolved',
        'RTA LETTER NOT REC',
        'RTA QUERY',
        'RTA NOTARY PENDING',
        'RTA Docs Prepared'
    ))

    OR


    (s.stage_number = 3 AND s.cruent_status IN (
        'DOCS REC IN OFFICE',
        'DRAFT GENERATED',
        'NOTARY PENDING',
        'STAMP PAPER ON WAY',
        'STAMP PAPER PENDING',
        'STAMP PAPER DONE',
        'MUDS PENDING'
    ))

    OR


    (s.stage_number = 4 AND s.cruent_status IN (
        'IEPF'
    ))

    OR


    (s.stage_number = 5 AND s.cruent_status IN (
        'DOC REC IN OFFICE',
        'MUDS PENDING',
        'IEPF Docs Rec',
        'STAMP PAPER PENDING'
    ))

  
)
";

$rs_stage_log = mysqli_query($conn, $qry_stage_log);


// ============== Summary calculation ============ //
$summary = [];
$current_date = new DateTime();

while($row = mysqli_fetch_assoc($rs_stage_log)){

    $stage = $row['stage_number'];
    $status = $row['cruent_status'];

    $key = $stage.'|'.$status;

    if(!isset($summary[$key])){
        $summary[$key] = [
            'stage' => $stage,
            'status' => $status,
            'd30' => 0,
            'd15' => 0,
            'd10' => 0,
            'd3'  => 0,
            'd0'  => 0,
			'd30_tickets' => '',
            'total' => 0
        ];
    }

    // Date difference
    $updated_date = new DateTime($row['cruent_updated']);
    $diff = $current_date->diff($updated_date);
    $days = $diff->days;

    $summary[$key]['total']++;

    if($days >= 30){
        $summary[$key]['d30']++;  
			$summary[$key]['d30_tickets'] .= $row['ticket_id'] . ',';	
    }
    elseif($days >= 15){
        $summary[$key]['d15']++;        
    }
    elseif($days >= 10){
        $summary[$key]['d10']++;        
    }
    elseif($days >= 3){
        $summary[$key]['d3']++;        
    }
    else{
        $summary[$key]['d0']++;   
    }
	
	//echo $stage . " => " . $status . "<br>";
}


// ============== Grand Total ============ //
$gt_d30 = 0;
$gt_d15 = 0;
$gt_d10 = 0;
$gt_d3  = 0;
$gt_d0  = 0;
$gt_total = 0;
?>

<?php 
$i = 1;

if(!empty($summary)){
    foreach($summary as $row){

        $row_total = $row['d30'] + $row['d15'] + $row['d10'] + $row['d3'] + $row['d0'];

        $gt_d30 += $row['d30'];
        $gt_d15 += $row['d15'];
        $gt_d10 += $row['d10'];
        $gt_d3  += $row['d3'];
        $gt_d0  += $row['d0'];
        $gt_total += $row_total;
?>
<tr>
<td><?php echo $i++;?></td>
<td><?php echo $row['stage']?></td>
<td><?php echo $row['status']?></td>
<td>
<?php 
echo $row['d30'];

if(!empty($row['d30_tickets'])){
    echo "<br><small style='color:red'>";
    echo rtrim($row['d30_tickets'], ','); 
    echo "</small>";
}
?>
</td>
<td><?php echo $row['d15']?></td>
<td><?php echo $row['d10']?></td>
<td><?php echo $row['d3']?></td>
<td><?php echo $row['d0']?></td>
<td><?php echo $row_total?></td>
</tr>
<?php 
    }
}
?>

<tr style="font-weight:bold; background:#f2f2f2;">
<td>Total</td>
<td></td>
<td></td>
<td><?php echo $gt_d30;?></td>
<td><?php echo $gt_d15;?></td>
<td><?php echo $gt_d10;?></td>
<td><?php echo $gt_d3;?></td>
<td><?php echo $gt_d0;?></td>
<td><?php echo $gt_total;?></td>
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





