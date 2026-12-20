<!DOCTYPE html>
<?php
include_once "chklogin.php";
if ($val == 1) {

		// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);


// print_r($_SESSION);
// die;
    visited(
        $_SERVER["REMOTE_ADDR"],
        "Visited:Task Management/Dashboard Page ",
        $_SERVER["REQUEST_URI"],
        $_SERVER["HTTP_REFERER"]
    );

    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//
    //---------------------------------------------------------------//
    /*-------------*/ include_once "head.php"; /*----------*/
    /*-------------*/ include_once "header.php"; /*----------*/
    /*-------------*/ include_once "sidebar.php"; /*----------*/
    //==============================================================//

    ?>
<style>
.m_dev{
		float:right; 
		width:270px
	}
@media only screen and (max-width: 768px) {
	.search_icon {
		right: 85px;
	}
	.md_dvice{
	margin-top:50px;
	}
	.m_dev{
		float:right; 
		width:100%
	}
}
</style>

<div style="min-height: 903px;" class="content-wrapper">
    <section class="content-bar">
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active"></li>
        </ol>
    </section>

	
	        <section class="content-header md_dvice">
		<div class="row">
         	<div class="col-md-5 col-sm-12 col-xs-12">
            <h1 style="float:left;">Sales Contribution by Source</h1>
		 </div>
		</div>
        </section>


<?php 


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
	  

if (isset($_GET['search'])) {
	
	 $search_source = '';
    if (!empty($_GET['source'])) {
        $search_source = $_GET['source'];
    }
	
    $currentYears = $_GET['select_year']; 
    $nextYears = $currentYears + 1;
    
} else {
    $currentMonth = date('n');
    if ($currentMonth >= 4) {
        $currentYears = date('Y'); // Current year
        $nextYears = $currentYears + 1; // Next year
    } else {
        $currentYears = date('Y') - 1; // Previous year
        $nextYears = $currentYears + 1; // Adjust for next year
    }
   
    
}

$source_condition = "";
if (!empty($search_source)) {
    $safe_source = mysqli_real_escape_string($conn, $search_source);
    $source_condition = " AND c.source = '$safe_source'";
}

?>


 
		
		
		
		
		    <section class="tab-info">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12"id="hideshow">
                    
                    <form class="mart15" method="get" action="salesfunnelreport.php">
                        <input type="hidden" name="p" value="<?= $_GET["p"] ?>">
                        
						
						<div class="col-md-2 no-padding-left">
                            <div class="form-group">
                               
                                <select name="source" class="form-control select2" style=""> 
								<option selected disabled>--Search By Source--</option>
								<?php 
								$qry_cus= "select distinct(source) from customer where company_id='".$_SESSION['company_id']."' and source!=''";
								$result_cus= mysqli_query($conn,$qry_cus);
								while($row= mysqli_fetch_assoc($result_cus)){
									?>
									<option value="<?php echo $row['source']?>"><?php echo $row['source']?></option>
									<?php
								}
								?>
							
							</select>
                            </div>
                        </div>
						

                        <div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                <!-- <input type="text" name="search_deadline" value="" class="form-control no-border-radius" placeholder="Seach by deadline"> -->
                                <select name="select_year" class="form-control select2" style="" required>
										<?php 
				if(isset($_GET['select_year'])){
				$selectedYear = $_GET['select_year'];
			}else{
				$selectedYear = null;
			}
	  echo generateFinancialYearOptions(2015, $selectedYear); 
	?>
							</select>
                            </div>
                        </div>


                        <div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="search">Search</button>
                            
                
                       
     
        </div>
        </div>
		</form>
                </div>
				
            </div>
        </div>
    </section>

    
   
    




  


		<style>
						/* Default behavior for larger devices */
.box-body.table-scrollable {
    white-space: normal;
}

/* Apply white-space: nowrap on small devices */
@media (max-width: 768px) {
    .box-body.table-scrollable {
        white-space: nowrap;
    }
}

						</style>
						
					


						
    <div class="clearfix"></div>
    <section class="tab-info">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12" style="margin-top: 25px;">
                    <div class="box box-primary">
                        <div class="box-header">
                            <i class="ion ion-clipboard"></i>

                            <h3 class="box-title">Sales Contribution by Source</h3>
                            
                        </div>
						
                        <!-- /.box-header -->
						
						<?php



?>
						
						 <h4 class="text-center mb-4">Sales Contribution by Source (FY <?= $currentYears ?> - <?= $nextYears ?>)</h4>
                        <div class="box-body table-scrollable " style="overflow-x:scroll;">
						
                            <table class="table table-bordered table-hover">
                               <thead>
                                <tr>
                                 <th>S.No</th>
                            <th>Source</th>
                            <th>Total Amount</th>
                                                      
                                

                                </tr>
                              </thead>
                         <tbody class="bg-same">
						 
						 <?php 
						

$company_id = $_SESSION['company'];
$dataProvider = [];
$unknownTotal = 0;

// Source-wise sales query
$source_sales_qry = "
    SELECT c.source, SUM(s.amt) AS total 
    FROM customer c
    JOIN sales s ON c.name = s.customer AND c.company = s.company
    WHERE c.company = '$company_id'
      AND s.p_date BETWEEN '$currentYears-04-01' AND '$nextYears-03-31'
      AND TRIM(c.source) != '' AND c.source IS NOT NULL $source_condition
    GROUP BY c.source
";
$source_sales_res = mysqli_query($conn, $source_sales_qry) or die(mysqli_error($conn));
while ($row = mysqli_fetch_assoc($source_sales_res)) {
    $dataProvider[] = [
        'title' => $row['source'],
        'value' => (float)$row['total']
    ];
}

// Unknown source sales
if (empty($search_source)) {
$unknown_sales_qry = "
    SELECT SUM(s.amt) AS total 
    FROM customer c
    JOIN sales s ON c.name = s.customer AND c.company = s.company
    WHERE c.company = '$company_id'
      AND (TRIM(c.source) = '' OR c.source IS NULL)
      AND s.p_date BETWEEN '$currentYears-04-01' AND '$nextYears-03-31'
";
$unknown_sales_res = mysqli_query($conn, $unknown_sales_qry) or die(mysqli_error($conn));
$unknown_row = mysqli_fetch_assoc($unknown_sales_res);
$unknownTotal = (float)$unknown_row['total'];

if ($unknownTotal > 0) {
    $dataProvider[] = [
        'title' => 'Unknown',
        'value' => $unknownTotal
    ];
}
}


$i = 1;
                        foreach ($dataProvider as $row):
                         ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td><?= number_format($row['value'], 2) ?></td>
                            
                        </tr>
                        <?php endforeach; ?>
                        
						 
						
						 
						 
						 
 
</tbody>






				</table>
                            <div class="clearfix"></div>

                        </div>
                       
                    </div>

                </div>
            </div>

        </div>
		
    </section>
	
</div>










<link rel="stylesheet" href="<?php echo SITE_URL; ?>css/bootstrap-datetimepicker.min.css" />
<script src="<?php echo SITE_URL; ?>js/moment.min.js"></script>
<script src="<?php echo SITE_URL; ?>js/bootstrap-datetimepicker.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $("#start_date").datetimepicker({format: 'DD-MM-YYYY'});
        $("#end_date").datetimepicker({format: 'DD-MM-YYYY'});

        $("#search_deadline").change(function(){
            if($(this).val()=="Custom Date"){
                $('.display_date').removeClass('hide');
            }else{
                $('.display_date').addClass('hide');
            }
        });
    });
</script>
<?php include_once "footer.php"; ?>

<?php
}
?>
<script>
function searchDiv(){
    var x = document.getElementById("search_icon_div");
    if (x.style.display === "block") {
      $("#search_icon_div").slideUp("slow");
    } else {
      $("#search_icon_div").slideDown("slow");
    }
  }
</script>
 