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
// $(function() {
// $('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
// $('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
// $('#s_date').datepick();
// $('#e_date').datepick();
// });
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
            <h1 style="float:left;">Pending Follow Up Report From Last Call Log</h1>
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
                                    <i class="fa fa-cogs"></i>Pending Follow Up Report From Last Call Log 
                                </div>

                            </div>
                            <div class="portlet-body">
                                
                               <div style="overflow-x:auto;">
                                  <table class="table table-hover table-bordered" id="lead_info">
									<thead>

									<tr>
										<th>Sno</th>
										<th>Person</th>
										<th>Within 15 Days</th>
										<th>Within 30 Days</th>
										<th>Within 45 Days</th>
										<th>Within 60 Days</th>
										<th>Within 75 Days</th>
										<th>Within 90 Days</th>
										<th>Within 105 Days</th>
										<th>Within 120 Days</th>
										<th>Within 135 Days</th>
										<th>Within 150 Days</th>
										<th>Older Than 150 Days</th>
										<th>Total</th>
									</tr>

									<tr>
										<th></th>
										<th><input type="text" placeholder="Search Person"></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
										<th></th>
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
									// $qry = "
										// SELECT 
											// s.assign_to,

											// SUM(CASE WHEN DATEDIFF(CURDATE(), last_call.last_date) <= 15 THEN 1 ELSE 0 END) AS `WD15`,

											// SUM(CASE WHEN DATEDIFF(CURDATE(), last_call.last_date) > 15 
													  // AND DATEDIFF(CURDATE(), last_call.last_date) <= 30 THEN 1 ELSE 0 END) AS `WD30`,

											// SUM(CASE WHEN DATEDIFF(CURDATE(), last_call.last_date) > 30 
													  // AND DATEDIFF(CURDATE(), last_call.last_date) <= 45 THEN 1 ELSE 0 END) AS `WD45`,

											// SUM(CASE WHEN DATEDIFF(CURDATE(), last_call.last_date) > 45 
													  // AND DATEDIFF(CURDATE(), last_call.last_date) <= 60 THEN 1 ELSE 0 END) AS `WD60`,

											// SUM(CASE WHEN DATEDIFF(CURDATE(), last_call.last_date) > 60 
													  // AND DATEDIFF(CURDATE(), last_call.last_date) <= 75 THEN 1 ELSE 0 END) AS `WD75`,

											// SUM(CASE WHEN DATEDIFF(CURDATE(), last_call.last_date) > 75 
													  // AND DATEDIFF(CURDATE(), last_call.last_date) <= 90 THEN 1 ELSE 0 END) AS `WD90`,

											// SUM(CASE WHEN DATEDIFF(CURDATE(), last_call.last_date) > 90 
													  // AND DATEDIFF(CURDATE(), last_call.last_date) <= 105 THEN 1 ELSE 0 END) AS `WD105`,

											// SUM(CASE WHEN DATEDIFF(CURDATE(), last_call.last_date) > 105 
													  // AND DATEDIFF(CURDATE(), last_call.last_date) <= 120 THEN 1 ELSE 0 END) AS `WD120`,

											// SUM(CASE WHEN DATEDIFF(CURDATE(), last_call.last_date) > 120 
													  // AND DATEDIFF(CURDATE(), last_call.last_date) <= 135 THEN 1 ELSE 0 END) AS `WD135`,

											// SUM(CASE WHEN DATEDIFF(CURDATE(), last_call.last_date) > 135 
													  // AND DATEDIFF(CURDATE(), last_call.last_date) <= 150 THEN 1 ELSE 0 END) AS `WD150`,

											// SUM(CASE WHEN DATEDIFF(CURDATE(), last_call.last_date) > 150 THEN 1 ELSE 0 END) AS `OT150`

										// FROM support_tktdetails s

										// LEFT JOIN customer c 
											// ON c.email = s.cust_id

										// LEFT JOIN (
											
											// SELECT 
												// contact_no,
												// MAX(test_date) AS last_date
											// FROM (

												// SELECT 
													// test AS contact_no,
													// test_date
												// FROM tbl_tata_ivr

												// UNION ALL

												// SELECT 
													// exective_no AS contact_no,
													// test_date
												// FROM tbl_tata_ivr

											// ) a

											// GROUP BY contact_no

										// ) last_call
											// ON last_call.contact_no = c.contact

										// WHERE s.company_id = '".$_SESSION['company_id']."'
										// AND s.assign_to != 'Not Assigned'

										// GROUP BY s.assign_to

										// ORDER BY s.assign_to;
										// ";
										
										$qry = "
											SELECT 
												s.assign_to,

												COUNT(DISTINCT CASE 
													WHEN DATEDIFF(CURDATE(), last_call.last_date) <= 15 
													THEN s.tkt_id 
												END) AS `WD15`,

												COUNT(DISTINCT CASE 
													WHEN DATEDIFF(CURDATE(), last_call.last_date) > 15
													 AND DATEDIFF(CURDATE(), last_call.last_date) <= 30
													THEN s.tkt_id 
												END) AS `WD30`,

												COUNT(DISTINCT CASE 
													WHEN DATEDIFF(CURDATE(), last_call.last_date) > 30
													 AND DATEDIFF(CURDATE(), last_call.last_date) <= 45
													THEN s.tkt_id 
												END) AS `WD45`,

												COUNT(DISTINCT CASE 
													WHEN DATEDIFF(CURDATE(), last_call.last_date) > 45
													 AND DATEDIFF(CURDATE(), last_call.last_date) <= 60
													THEN s.tkt_id 
												END) AS `WD60`,

												COUNT(DISTINCT CASE 
													WHEN DATEDIFF(CURDATE(), last_call.last_date) > 60
													 AND DATEDIFF(CURDATE(), last_call.last_date) <= 75
													THEN s.tkt_id 
												END) AS `WD75`,

												COUNT(DISTINCT CASE 
													WHEN DATEDIFF(CURDATE(), last_call.last_date) > 75
													 AND DATEDIFF(CURDATE(), last_call.last_date) <= 90
													THEN s.tkt_id 
												END) AS `WD90`,

												COUNT(DISTINCT CASE 
													WHEN DATEDIFF(CURDATE(), last_call.last_date) > 90
													 AND DATEDIFF(CURDATE(), last_call.last_date) <= 105
													THEN s.tkt_id 
												END) AS `WD105`,

												COUNT(DISTINCT CASE 
													WHEN DATEDIFF(CURDATE(), last_call.last_date) > 105
													 AND DATEDIFF(CURDATE(), last_call.last_date) <= 120
													THEN s.tkt_id 
												END) AS `WD120`,

												COUNT(DISTINCT CASE 
													WHEN DATEDIFF(CURDATE(), last_call.last_date) > 120
													 AND DATEDIFF(CURDATE(), last_call.last_date) <= 135
													THEN s.tkt_id 
												END) AS `WD135`,

												COUNT(DISTINCT CASE 
													WHEN DATEDIFF(CURDATE(), last_call.last_date) > 135
													 AND DATEDIFF(CURDATE(), last_call.last_date) <= 150
													THEN s.tkt_id 
												END) AS `WD150`,

												COUNT(DISTINCT CASE 
													WHEN DATEDIFF(CURDATE(), last_call.last_date) > 150
													THEN s.tkt_id 
												END) AS `OT150`

											FROM support_tktdetails s

											LEFT JOIN customer c 
												ON c.email = s.cust_id

											LEFT JOIN (
												
												SELECT 
													contact_no,
													MAX(test_date) AS last_date
												FROM (

													SELECT 
														test AS contact_no,
														test_date
													FROM tbl_tata_ivr

													UNION ALL

													SELECT 
														exective_no AS contact_no,
														test_date
													FROM tbl_tata_ivr

												) a

												GROUP BY contact_no

											) last_call
												ON last_call.contact_no = c.contact

											WHERE s.company_id = '".$_SESSION['company_id']."'
											AND s.assign_to != 'Not Assigned'

											GROUP BY s.assign_to

											ORDER BY s.assign_to
											";

										$rs = mysqli_query($conn, $qry);

										// while($row = mysqli_fetch_assoc($rs)){

											// echo "<pre>";
											// print_r($row);
											// echo "</pre>";
										// }


									// ================= TOTALS ================= //
									$gt_d30 = $gt_d60 = $gt_d90 = $gt_d120 = $gt_d150 = $gt_d150p = $gt_total = 0;
									?>

									<tbody>

									<?php 
									$i = 1;

									// if(!empty($summary)){
										// foreach($summary as $row){

											// $row_total = $row['d30'] + $row['d60'] + $row['d90'] + $row['d120'] + $row['d150'] + $row['d150p'];

											// $gt_d30 += $row['d30'];
											// $gt_d60 += $row['d60'];
											// $gt_d90 += $row['d90'];
											// $gt_d120 += $row['d120'];
											// $gt_d150 += $row['d150'];
											// $gt_d150p += $row['d150p'];
											// $gt_total += $row_total;
									
									$grand_total = 0;
									
									$gt_d15 = $gt_d30 = $gt_d45 = $gt_d60 = $gt_d75 = $gt_d90 = $gt_d105 = $gt_d120 = $gt_d135 = $gt_d150 =  $ot150 = 0;

									while($row = mysqli_fetch_assoc($rs)){
										// print_r($row);
										
										$row_total = 
											$row['WD15'] +
											$row['WD30'] +
											$row['WD45'] +
											$row['WD60'] +
											$row['WD75'] +
											$row['WD90'] +
											$row['WD105'] +
											$row['WD120'] +
											$row['WD135'] +
											$row['WD150'] +
											$row['OT150'];
											
											 // Column totals
											$gt_d15   += $row['WD15'];
											$gt_d30   += $row['WD30'];
											$gt_d45   += $row['WD45'];
											$gt_d60   += $row['WD60'];
											$gt_d75   += $row['WD75'];
											$gt_d90   += $row['WD90'];
											$gt_d105  += $row['WD105'];
											$gt_d120  += $row['WD120'];
											$gt_d135  += $row['WD135'];
											$gt_d150  += $row['WD150'];
											$gt_ot150 += $row['OT150'];

										$grand_total += $row_total;
										
										
									?>

									<tr>
									<td><?php echo $i ?></td>
									<td><?php echo display_usernamebyuserid($row['assign_to']); ?>(<?= $row['assign_to']?>)</td>
									<td><?php echo $row['WD15']; ?></td>
									<td><?php echo $row['WD30']; ?></td>
									<td><?php echo $row['WD45']; ?></td>
									<td><?php echo $row['WD60']; ?></td>
									<td><?php echo $row['WD75']; ?></td>
									<td><?php echo $row['WD90']; ?></td>
									<td><?php echo $row['WD105']; ?></td>
									<td><?php echo $row['WD120']; ?></td>
									<td><?php echo $row['WD135']; ?></td>
									<td><?php echo $row['WD150']; ?></td>
									<td><?php echo $row['OT150'];?></td>
									<th><?php echo $row_total; ?></th>
									</tr>

									<?php 
									$i++;
										}
									// }
									?>

									<!-- Total Row -->
									<tr style="font-weight:bold; background:#f1f1f1;">
										<td>Total</td>
										<td> </td>
										<td><?php echo $gt_d15; ?></td>
										<td><?php echo $gt_d30; ?></td>
										<td><?php echo $gt_d45; ?></td>
										<td><?php echo $gt_d60; ?></td>
										<td><?php echo $gt_d75; ?></td>
										<td><?php echo $gt_d90; ?></td>
										<td><?php echo $gt_d105; ?></td>
										<td><?php echo $gt_d120; ?></td>
										<td><?php echo $gt_d135; ?></td>
										<td><?php echo $gt_d150; ?></td>
										<td><?php echo $gt_ot150; ?></td>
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





