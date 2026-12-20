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
            <h1 style="float:left;">MMPL TAT MIS RM Wise and Year Wise						</h1>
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
                                    <i class="fa fa-cogs"></i>MMPL TAT MIS RM Wise and Year Wise						
                                </div>

                            </div>
                            <div class="portlet-body">
                                
                               <div style="overflow-x:auto;">
                     <table class="table table-hover table-bordered nowrap" id="lead_info" style="width:100%">

<thead>
<tr>
    <th>Sno</th>
    <th>RM</th>

    <?php for($y=0; $y<=5; $y++){ ?>
        <th><?php echo $y; ?> Year</th>
    <?php } ?>

    <th>Total</th>
</tr>
</thead>

<tbody>

<?php 
$i = 1;

$qry = "
SELECT 
    t.assign_to,
    t.tkt_id,
    t.date,
    s.cruent_updated

FROM support_tktdetails t

LEFT JOIN (
    SELECT ticket_id, MAX(id) as max_id
    FROM stage_status_log
    GROUP BY ticket_id
) last_log ON last_log.ticket_id = t.tkt_id

LEFT JOIN stage_status_log s 
    ON s.ticket_id = last_log.ticket_id 
    AND s.id = last_log.max_id

WHERE t.company_id = '".$_SESSION['company_id']."'
AND s.cruent_updated IS NOT NULL
";

$rs = mysqli_query($conn, $qry);

$data = [];

// ================= PROCESSING ================= //
while($row = mysqli_fetch_assoc($rs)){

    $rm = $row['assign_to'];

    $created = strtotime($row['date']);
    $updated = strtotime($row['cruent_updated']);

    if(!$created || !$updated) continue;

  
    $year = date_diff(
        date_create($row['date']),
        date_create($row['cruent_updated'])
    )->y;

    if($year < 0) continue;

    if(!isset($data[$rm])){
        $data[$rm] = array_fill(0, 6, 0); 
    }

    if($year > 5){
        $year = 5; 
    }

    $data[$rm][$year]++;
}

// ================= PRINT ================= //
foreach($data as $rm => $years){

    $total = array_sum($years);
?>
<tr>
    <td><?php echo $i++; ?></td>

    <td>
        <?php echo display_usernamebyuserid($rm); ?>
        (<?php echo $rm; ?>)
    </td>

    <?php for($y=0; $y<=5; $y++){ ?>
        <td><?php echo $years[$y]; ?></td>
    <?php } ?>

    <td><b><?php echo $total; ?></b></td>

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
$('#lead_info').DataTable({
    scrollX: true,
    scrollCollapse: true,
    autoWidth: false,   
    paging: true,
    pageLength: 10,
    lengthMenu: [10, 25, 50, 100],
    ordering: true,
    searching: true,
    fixedHeader: true
});
</script>
    

    <?php
}

//end of check login if condition
?>





