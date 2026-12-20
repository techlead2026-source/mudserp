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
	

   
    ?>
    <!----------------------- Start : Your page Content ----------------------->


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
                                  <table class="table table-hover table-bordered" id="">
									<thead>

									<tr>
										<th>Sno</th>
										<th>Person</th>
										<th>Within 15 Days</th>
										<th>Within 30 Days</th>
										<th>Within 45 Days</th>
										<th>Within 60 Days</th>
										<th>Older Than 60 Days</th>
										<th>Total</th>
									</tr>

									
									</thead>

									<?php 
									
										
										$qry = "
SELECT
    s.assign_to,

    SUM(CASE
        WHEN DATEDIFF(CURDATE(), ilc.last_call_date) <= 15
        THEN 1 ELSE 0
    END) AS WD15,

    SUM(CASE
        WHEN DATEDIFF(CURDATE(), ilc.last_call_date) > 15
         AND DATEDIFF(CURDATE(), ilc.last_call_date) <= 30
        THEN 1 ELSE 0
    END) AS WD30,

    SUM(CASE
        WHEN DATEDIFF(CURDATE(), ilc.last_call_date) > 30
         AND DATEDIFF(CURDATE(), ilc.last_call_date) <= 45
        THEN 1 ELSE 0
    END) AS WD45,

    SUM(CASE
        WHEN DATEDIFF(CURDATE(), ilc.last_call_date) > 45
         AND DATEDIFF(CURDATE(), ilc.last_call_date) <= 60
        THEN 1 ELSE 0
    END) AS WD60,

    SUM(CASE
        WHEN DATEDIFF(CURDATE(), ilc.last_call_date) > 60
        THEN 1 ELSE 0
    END) AS OT60,

    COUNT(DISTINCT s.tkt_id) AS TOTAL

FROM support_tktdetails s

LEFT JOIN customer c
    ON c.email = s.cust_id
   AND c.company_id = s.company_id

LEFT JOIN ivr_last_call ilc
   ON c.contact_clean = ilc.contact_no
   AND ilc.company_id = c.company_id

WHERE s.company_id = '".$_SESSION['company_id']."'
AND s.assign_to <> 'Not Assigned'

GROUP BY s.assign_to
ORDER BY s.assign_to
";

										$rs = mysqli_query($conn, $qry);

	


									// ================= TOTALS ================= //
									$gt_d15 = $gt_d30 = $gt_d60 = $gt_ot60= $gt_total = 0;
									?>

									<tbody>

									<?php 
									$i = 1;

		
									
									$grand_total = 0;
									
									$gt_d15 = $gt_d30 = $gt_d45 = $gt_d60 = $gt_ot60 = 0;

									while($row = mysqli_fetch_assoc($rs)){
										// print_r($row);
										
										$row_total = 
											$row['WD15'] +
											$row['WD30'] +
											$row['WD45'] +
											$row['WD60'] +
											$row['OT60'];
											
											
											 // Column totals
											$gt_d15   += $row['WD15'];
											$gt_d30   += $row['WD30'];
											$gt_d45   += $row['WD45'];
											$gt_d60   += $row['WD60'];
											$gt_ot60 += $row['OT60'];
											$total_customer += $row['TOTAL'];
											$grand_total_customer += $total_customer;

										$grand_total += $row_total;
										
										
									?>

									<tr>
									<td><?php echo $i ?></td>
									<td><?php echo display_usernamebyuserid($row['assign_to']); ?>(<?= $row['assign_to']?>)</td>
									<td><?php echo $row['WD15']; ?></td>
									<td><?php echo $row['WD30']; ?></td>
									<td><?php echo $row['WD45']; ?></td>
									<td><?php echo $row['WD60']; ?></td>
									<td><?php echo $row['OT60']; ?></td>
									<td><?php // echo $row['OT150'];?> <?= ($row['WD15'] + $row['WD30'] + $row['WD45'] + $row['WD60']  + $row['OT60'])?></td>
									
									</tr>

									<?php 
									$i++;
										}
									// }
									?>

									<!-- Total Row -->
									<tr style="font-weight:bold; background:#f1f1f1;">
    <td colspan="2" style="text-align:center">Total</td>
    <td><?php echo $gt_d15; ?></td>
    <td><?php echo $gt_d30; ?></td>
    <td><?php echo $gt_d45; ?></td>
    <td><?php echo $gt_d60; ?></td>
    <td><?php echo $gt_ot60; ?></td>
    <td><?php echo ($gt_d15 + $gt_d30 + $gt_d45 + $gt_d60 + $gt_ot60); ?></td>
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





