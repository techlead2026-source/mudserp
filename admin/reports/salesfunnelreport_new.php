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
            <h1 style="float:left;">Sales by Source</h1>
		 </div>
		</div>
        </section>


<?php 



	  

$currentYear  = date('Y');
$currentMonth = date('m');


$search_source = isset($_GET['source']) 
    ? mysqli_real_escape_string($conn, $_GET['source']) 
    : '';

$selected_month = isset($_GET['select_month']) && $_GET['select_month'] != ''
    ? $_GET['select_month']
    : $currentMonth;

$selected_year = isset($_GET['select_year']) && $_GET['select_year'] != ''
    ? $_GET['select_year']
    : $currentYear;



$from_date = $selected_year . '-' . $selected_month . '-01';

$to_date = date(
    "Y-m-t",
    strtotime($from_date)
);



$source_condition = "";

if(!empty($search_source)){

    $source_condition = " AND c.source = '".$search_source."' ";
}

?>


 
		
		

		
		    <section class="tab-info">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12"id="hideshow">
                    
                    <form class="mart15" method="get" action="salesfunnelreport_new.php">
                        <input type="hidden" name="p" value="<?= $_GET["p"] ?>">
                        
						
						<div class="col-md-2 no-padding-left">
                            <div class="form-group">
                               
                                <select name="source" class="form-control select2" style=""> 
								<option selected disabled>--Search By Source--</option>
								<?php 
								if(!empty($_GET['source'])){
								 $qry_cus= "select distinct(source) from customer where company_id='".$_SESSION['company_id']."' and source ='".$_GET['source']."'";
								}
								else{
								$qry_cus= "select distinct(source) from customer where company_id='".$_SESSION['company_id']."' and source!=''";	
								}
								
								
								$result_cus= mysqli_query($conn,$qry_cus);
								 while($row = mysqli_fetch_assoc($result_cus)){

                    $selected = '';

                    if($search_source == $row['source']){
                        $selected = 'selected';
                    }

                    ?>

                    <option 
                        value="<?php echo $row['source']?>"
                        <?php echo $selected; ?>
                    >
                        <?php echo $row['source']?>
                    </option>
					
					<?php 
								 }
								?>
								
							
							
							</select>
                            </div>
                        </div>
						

                        <div class="col-md-2 no-padding-left">
    <div class="form-group">

        <?php
        $current_month = date('m');
        ?>

        <select name="select_month" class="form-control select2">

                <?php

                $months = array(
                    "01" => "January",
                    "02" => "February",
                    "03" => "March",
                    "04" => "April",
                    "05" => "May",
                    "06" => "June",
                    "07" => "July",
                    "08" => "August",
                    "09" => "September",
                    "10" => "October",
                    "11" => "November",
                    "12" => "December"
                );

                foreach($months as $key => $month){

                    $selected = '';

                    if($selected_month == $key){
                        $selected = 'selected';
                    }

                    ?>

                    <option value="<?php echo $key; ?>" <?php echo $selected; ?>>
                        <?php echo $month; ?>
                    </option>

                    <?php
                }
                ?>

            </select>

    </div>
</div>

			<?php 
$currentYear = date("Y");
$selectedYear = isset($_GET['select_year']) && $_GET['select_year'] != '' 
    ? $_GET['select_year'] 
    : $currentYear;
?>

			  <div class="col-md-2 no-padding-left">
                            <div class="form-group">
                                <!-- <input type="text" name="search_deadline" value="" class="form-control no-border-radius" placeholder="Seach by deadline"> -->
                                <select name="select_year" class="form-control select2">

                <?php

                for($year = $currentYear; $year >= 2020; $year--){

                    $selected = '';

                    if($selected_year == $year){
                        $selected = 'selected';
                    }

                    ?>

                    <option value="<?php echo $year; ?>" <?php echo $selected; ?>>
                        <?php echo $year; ?>
                    </option>

                    <?php
                }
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

.report-table-wrapper{
    width:100%;
    overflow-x:auto;
    max-height:900px;
    overflow-y:auto;
}

.report-table{
    border-collapse: separate;
    border-spacing:0;
    min-width:max-content;
}

.report-table th,
.report-table td{
    white-space: nowrap;
    padding:10px;
    border:1px solid #ddd;
    background:#fff;
}

/* HEADER FIX */

.report-table thead th{
    position: sticky;
    top: 0;
    z-index: 5;
    background:#f5f5f5;
}

/* S.NO FIX */

.report-table th:nth-child(1),
.report-table td:nth-child(1){
    position: sticky;
    left: 0;
    z-index: 6;
    background:#f5f5f5;
    min-width:70px;
}

/* SERVICE FIX */

.report-table th:nth-child(2),
.report-table td:nth-child(2){
    position: sticky;
    left: 70px;
    z-index: 6;
    background:#fff;
    min-width:250px;
}

/* TOP LEFT CORNER */

.report-table thead th:nth-child(1),
.report-table thead th:nth-child(2){
    z-index: 10;
}

</style>
  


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

                            <h3 class="box-title">Sales by Source</h3>
                            
                        </div>
						
                        <!-- /.box-header -->
						
						<?php



?>
						
						<?php

				$month_name = date(
					"F",
					mktime(0,0,0,$selected_month,10)
				);

				?>

<h4 class="text-center mb-4">
    <?php echo $month_name; ?> Month Recovery Lead MIS - Product Wise & Source Wise
</h4>
                        <div class="report-table-wrapper">

<table class="report-table">

    <thead>
        <tr>

            <th>S.No</th>
            <th>Product</th>

            <?php

            $sources = array();

            $qry_src = "
                SELECT DISTINCT(source)
                FROM customer
                WHERE company_id='".$_SESSION['company_id']."'
                AND source IS NOT NULL
                AND TRIM(source) != ''
                ORDER BY source ASC
            ";

            $rs_src = mysqli_query($conn,$qry_src);

            while($row_src=mysqli_fetch_assoc($rs_src)){

                $sources[] = $row_src['source'];

                ?>
                <th><?php echo $row_src['source']; ?></th>
                <?php
            }
			$sources[] = 'Blank';
            ?>
			<th>Blank</th>
			<th>Total</th>

        </tr>
    </thead>

    <tbody>

<?php

$company_id = $_SESSION['company_id'];

/*
|--------------------------------------------------------------------------
| MAIN QUERY
|--------------------------------------------------------------------------
*/



$qry = "

SELECT 

    sp.service,

    CASE 
        WHEN c.source IS NULL 
             OR TRIM(c.source) = '' 
        THEN 'Blank'
        ELSE c.source
    END as source,

    SUM(sp.amt) as total_amt

FROM sales_pre sp

INNER JOIN sales s
    ON sp.maxid = s.maxid

INNER JOIN customer c
    ON c.name = s.customer
    AND c.company = s.company

WHERE sp.company_id = '".$company_id."'

AND s.p_date BETWEEN '".$from_date."' AND '".$to_date."'

$source_condition

GROUP BY sp.service, source

ORDER BY sp.service ASC

";

$rs = mysqli_query($conn,$qry) or die(mysqli_error($conn));

$data = array();
$column_totals = array();
$grand_total = 0;
while($row=mysqli_fetch_assoc($rs)){

    $service = $row['service'];
    $source  = $row['source'];
    $amt     = $row['total_amt'];

    $data[$service][$source] = $amt;
	
	 if(!isset($column_totals[$source])){
        $column_totals[$source] = 0;
    }

    $column_totals[$source] += $amt;
	
	 $grand_total += $amt;
}

/*
|--------------------------------------------------------------------------
| PRINT TABLE
|--------------------------------------------------------------------------
*/

$i=1;

foreach($data as $service_name => $source_data){
		$row_total = 0;
    ?>

    <tr>

        <td><?php echo $i++; ?></td>

        <td><?php echo $service_name; ?></td>

        <?php

        foreach($sources as $src){

            $amt = isset($source_data[$src])
                    ? $source_data[$src]
                    : 0;
					
					 $row_total += $amt;

            ?>

            <td align="right">
                <?php echo number_format($amt,2); ?>
            </td>

            <?php
        }
        ?>
		
		 <td align="right" style="font-weight:bold;">
            <?php echo number_format($row_total,2); ?>
        </td>

    </tr>

    <?php
}
?>

<tr style="font-weight:bold; background:#f5f5f5;">
<th></th>
    <th>
        Total
    </th>

    <?php

    foreach($sources as $src){

        $total = isset($column_totals[$src])
                ? $column_totals[$src]
                : 0;

        ?>

        <td align="right">
            <?php echo number_format($total,2); ?>
        </td>

        <?php
    }
    ?>
	
	 <td align="right">
        <?php echo number_format($grand_total,2); ?>
    </td>

</tr>

    </tbody>


</table>
</div>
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
 