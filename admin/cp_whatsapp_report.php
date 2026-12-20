<?php 
include_once('chklogin.php');


if ($val==1)
    {
		visited($_SERVER['REMOTE_ADDR'], 'Visited Main Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
			
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//============================Close===============================// 
		
 ?>
<style>
.new-uom {
    width: 25px;
    height: 25px;
    line-height: 25px;
    text-align: center;
    display: inline-block;
}

.add-new_uom {
    display: none;
}
</style>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
     
         <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">CP Whatsapp Report</li>
          </ol>
        </section>
        
       
        <section class="ser-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>CP Whatsapp Report
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                        <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
				  
				  
				  <?php 
				  $records_per_page = 30;
					$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
					$start_from = ($current_page - 1) * $records_per_page;

					// Fetch total records
					$qry_total = "SELECT COUNT(*) AS total FROM chat_bot WHERE chat_Type='CUSTOMER PENDING'";
					$result_total = mysqli_query($conn, $qry_total);
					$total_records = mysqli_fetch_assoc($result_total)['total'];
					$total_pages = ceil($total_records / $records_per_page);

					// Fetch records for the current page
					$qry_chatbot= "SELECT * FROM `chat_bot` WHERE chat_Type='CUSTOMER PENDING' order by id DESC LIMIT $start_from, $records_per_page";
						$rowre_chatbot= mysqli_query($conn,$qry_chatbot);
				  ?>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">
                      <div class="col-md-12">
						<table class="table table-bordered  table-hover" style="white-space:nowrap;">
							<thead>
							  <tr>
								<th>S.no</th>
								<th>Message</th>
								<?php 
							if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
							?>
								<th>Mobile No.</th>
							<?php } ?>
								<th>Created At</th>
								<th>Status</th>
							  </tr>
							</thead>
							<tbody class="bg-same">
								<?php 
									$sno = $start_from + 1;
									while($row= mysqli_fetch_assoc($rowre_chatbot)){

									$response = json_decode($row['response'], true); 
									$response_result = isset($response['result']) ? ($response['result'] ? 'true' : 'false') : 'unknown';
								?>						
								<tr>
									<td><?= $sno++?></td>
									<td title="<?= $row['message']?>"><?= mb_substr($row['message'],0,30).'....'?></td>
									<?php 
							if($_SESSION['user_id'] =='Manish Gupta' || $_SESSION['user_id'] =='MMPL'){
							?>
									<td><?= $row['customer_id']?></td>
							<?php } ?>
									<td><?= $row['create_message']?></td>
									<td><?= $response_result ?></td> 
								</tr>
								<?php 
								}
								?>
							</tbody>
						</table>
                    </div>
				</div>
              
					<div class="row">
					  <div class="col-md-5">
						<!-- Showing records info -->
						<div class="col-md-5">
						  <?php
							// Calculate the start and end record numbers for display
							$start_record = $start_from + 1;
							$end_record = min($start_from + $records_per_page, $total_records);
						  ?>
						  <span>Showing <?= $start_record ?> to <?= $end_record ?> of <?= $total_records ?> records</span>
						</div>
						
						<!-- Pagination -->
						<div class="col-md-7" style="left:150%;position:relative">
						  <nav aria-label="Page navigation">
							<ul class="pagination justify-content-end">
							  <li class="page-item <?= $current_page == 1 ? 'disabled' : '' ?>">
								<a class="page-link" href="?page=<?= $current_page - 1 ?>" tabindex="-1">Previous</a>
							  </li>

							  <?php
								// Show first 4 pages
								for ($i = 1; $i <= min(4, $total_pages); $i++) {
								  echo '<li class="page-item ' . ($i == $current_page ? 'active' : '') . '">';
								  echo '<a class="page-link" href="?page=' . $i . '">' . $i . '</a>';
								  echo '</li>';
								}

								// If there are more than 4 pages, display '...'
								if ($total_pages > 4 && $current_page < $total_pages - 1) {
								  echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
								}

								// Show the last page if it's not already displayed
								if ($total_pages > 4 && $current_page < $total_pages - 1) {
								  echo '<li class="page-item ' . ($total_pages == $current_page ? 'active' : '') . '">';
								  echo '<a class="page-link" href="?page=' . $total_pages . '">' . $total_pages . '</a>';
								  echo '</li>';
								}
							  ?>

							  <li class="page-item <?= $current_page == $total_pages ? 'disabled' : '' ?>">
								<a class="page-link" href="?page=<?= $current_page + 1 ?>">Next</a>
							  </li>
							</ul>
						  </nav>
						</div>
					  </div>
					</div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
          </div>
        </section>
        <!--ENDS SERVICES LISTS-->
		
		<!-- Important Note about page -->
        <!-- <section class="content-header">
		<div class="row">
		<div class="col-md-12">
		<div class="box box-default no-border-radius">
		<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title">User Guidelines:</h3>
		</div>
		<div class="box-body" >
		1.	Based on nature of business, Enterprise can define either products or services or both.  Example: Enterprises which are not dealing with Services can leave Services as optional.
		<br>2.	Select  the defined category &  name the Service belonging to the same.
		<br>3.	Brief description & features of Service is needed to generate quote/proposal  to share with prospects.
		</div>
		</div>
		</div>
		</div>
		</section>-->
		<!-- /Important Note about page -->
		
      </div>
      
<!----------------------- End : Your page Content ----------------------->
<script src="js/servicesScript.js"></script>  <!------------Customers Page Script ------------>
		<?php include_once("footer.php");
	}

 ?>
 <script type="text/javascript">
 $(document).ready(function(){			//------- To show New Catgory Box 
    $(".new-cat").click(function(){
        $(".add-new").show();
		
    });
	
	$(".new-uom").click(function(){  //------- To show New UOM Box 
        $(".add-new_uom").show();
		
    });
	
	
	
	$('#n_cat').keyup( function() {		//------- To reset Cataegory List on choosing new category
		$("select#category > option:first").prop( 'selected', 'selected' );
		

	});
	
	$("#category").on('change',function(){//------- To hide New Catgory Box after selecting category
        category_value = $(this).val();
		if(category_value != ""){
			$('#n_cat').val("");
			$(".add-new").hide();
		}
    });
	
	
	
	$('#n_uom').keyup( function() {		//------- To reset Cataegory List on choosing new category
		$("select#uom > option:first").prop( 'selected', 'selected' );
		

	});
	
	
	$("#uom").on('change',function(){ //------- To hide New UOM Box after selecting category
        uom_value = $(this).val();
		if(uom_value != ""){
			$('#n_uom').val("");
			$(".add-new_uom").hide();
		}
    });
	
});

 </script>
 