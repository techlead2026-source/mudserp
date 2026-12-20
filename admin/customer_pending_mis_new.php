<?php 
include_once('chklogin.php');
if ($val==1)
    {
		visited($_SERVER['REMOTE_ADDR'], 'Visited Main Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
			
		$tday=date("Y-m-d");
		$yday=date("Y-m-d",strtotime("-1 days"));
		//-------------------------------------------------------//
		//************** Service Category List ******************//  
		//-------------------------------------------------------// 
		$qrycat="select * from pr_category where company_id='".$_SESSION['company_id']."';";
		$rscat = mysql_query($qrycat) or die (mysql_error($db));
		$cat='<option value="" > Select any category</option>';
		while($rowcat = mysql_fetch_assoc($rscat))
		{
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
		}
		//===========================Close===============================// 
		
		
		//-------------------------------------------------------//
		//************** Service UOM List ******************//  
		//-------------------------------------------------------// 
		$qryuom="select * from pr_uom where company_id='".$_SESSION['company_id']."';";
		$rsuom = mysql_query($qryuom) or die (mysql_error($db));
		$uom='<option value="" > Select any uom</option>';
		while($rowuom = mysql_fetch_assoc($rsuom))
		{
          $uom.='<option value="'.$rowuom['name'].'">'.$rowuom['name'].'</option>';
		}
		//===========================Close===============================// 
		
		
		
		
		//-------------------------------------------------------//
		//************** Service Category List ******************//  
		//-------------------------------------------------------// 
		
		//===========================Close===============================// 
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//============================Close===============================// 
 ?>
 
 <?php

$qrycat = "
    SELECT ss.text
    FROM stage_status ss
    INNER JOIN (
        SELECT stage, MAX(id) AS max_id
        FROM stage_status
        WHERE company_id = '".$_SESSION['company_id']."'
          AND stage IN ('1','2','3','4','5','6','7')
        GROUP BY stage
    ) latest ON latest.max_id = ss.id
    WHERE ss.company_id = '".$_SESSION['company_id']."'
";

$rscat = mysql_query($qrycat) or die(mysql_error());

$all_stages = array();

while ($row_cat = mysql_fetch_assoc($rscat)) {

    $statuses = json_decode($row_cat['text']);

    if (is_array($statuses)) {
        foreach ($statuses as $status) {

            $status = trim($status);

            if ($status != '') {
                $all_stages[$status] = $status;
            }
        }
    }
}

sort($all_stages);

$stage_options = '<option value="">Select Stage Status</option>';

foreach ($all_stages as $status) {
    $stage_options .= '<option value="'.htmlspecialchars($status).'">'
                    . htmlspecialchars($status)
                    . '</option>';
}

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

 
					  
					  
							<?php
if (isset($_GET['c_search'])) {
    // Check if 'year' is set and not empty
    if (!empty($_GET['year'])) {
        $y = $_GET['year'];
    } else {
        // Set default year to the current year if 'year' is not set or is empty
        $y = date('Y');
    }

    // Check if 'stage' is set and not empty
    if (!empty($_GET['stage'])) {
        $stage = $_GET['stage'];
    } else {
        // Set default stage to 'stage1' if 'stage' is not set or is empty
        $stage = 'stage1';
    }
	
	if (!empty($_GET['stage_status'])) {
        $stage_status = $_GET['stage_status'];
    } else {
        $stage_status = 'Customer Pending';
    }
	
} else {
    // 'c_search' is not set, so set default values
    $y = date('Y'); // Default year to current year
    $stage = 'stage1'; // Default stage to 'stage1'
	$stage_status = 'Customer Pending';
}

// Continue with your logic, using $y and $stage as needed
?>

                        


            
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active"><?= $stage_status?> <?php echo ucfirst($stage)?> Report</li>
          </ol>
        </section>
        
        <!--CONTENT HEADER BEGINS-->
        <section class="content-header">
          <h1><?= $stage_status?> <?php echo ucfirst($stage)?> Report</h1>
          <ul class="nav navbar-nav navbar-right">
		 
            <li>
                <form class="form-inline" method='get' action='' style="float:right; padding-right:30px;">
                   <input type="hidden" name="p" value="1">
				
				 <div class="form-group">


                   <select class="form-control" name="stage" style="width:260px;">
                    <option <?= ($stage == '' ? 'selected' : '' )?> value="">Select Stage</option>
                     <option <?= ($stage == 'stage1' ? 'selected' : '' )?> value="stage1">Stage 1</option>
                     <option <?= ($stage == 'stage2' ? 'selected' : '' )?> value="stage2">Stage 2</option>
                     <option <?= ($stage == 'stage3' ? 'selected' : '' )?> value="stage3">Stage 3</option>
                     <option <?= ($stage == 'stage4' ? 'selected' : '' )?> value="stage4">Stage 4</option>
                     <option <?= ($stage == 'stage5' ? 'selected' : '' )?> value="stage5">Stage 5</option>
                     <option <?= ($stage == 'stage6' ? 'selected' : '' )?> value="stage6">Stage 6</option>
                     <option <?= ($stage == 'stage7' ? 'selected' : '' )?> value="stage7">Stage 7</option>
                    
                   </select>



               </div>
			   <div class="form-group">
				 <select name="stage_status" id="stage_status" class="form-control">
					<?php echo $stage_options; ?>
				</select>
               </div>
			   
                 <div class="form-group">


					<select class="form-control" name="year" style="width:260px;">
						<option value="">Select year</option>

						<?php
						$currentYear = date('Y');

						for ($year = $currentYear; $year >= 2015; $year--) {
						?>
							<option value="<?php echo $year; ?>">
								<?php echo $year; ?>
							</option>
						<?php
						}
						?>
					</select>



                   <input type="hidden" name="p" value="1">
               </div>
                 
               <div class="form-group">
                   <button class="btn blue" type="submit" name="c_search">Search</button>
               </div>
				   </form>
           </li>   
          
            <!---/ bulk Modal box-->
          </ul>
        </section>
        <!--CONTENT HEADER ENDS-->

        <!--BEGINS SERVICES LISTS-->
        <section class="ser-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i><?= $stage_status?> <?php echo ucfirst($stage)?> Report
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                        <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">

                     

                      <div class="col-md-12">
                        
                      <table class="table table-bordered  table-hover" style="white-space:nowrap">
                        <thead>
                          <tr>
                            <th > Name</th>
                            <th style="width: 1200px;">Jan (  <?php echo $y ?> )</th>
                            <th style="width: 1200px;">Feb (  <?php echo $y ?> )</th>
                            <th style="width: 1200px;">Mar  (  <?php echo $y ?> )</th>
                            <th style="width: 1200px;">Apr (  <?php echo $y ?> )</th>
                            <th style="width: 1200px;">May (  <?php echo $y ?> )</th>
                            <th style="width: 1200px;">Jun (  <?php echo $y ?> )</th>
                            <th style="width: 1200px;">Jul (  <?php echo $y ?> )</th>
                            <th style="width: 1200px;">Aug (  <?php echo $y ?> )</th>
                            <th style="width: 1200px;">Sep (  <?php echo $y ?> )</th>
                            <th style="width: 1200px;">Oct (  <?php echo $y ?> )</th>
                            <th style="width: 1200px;">Nov (  <?php echo $y ?> )</th>
                            <th style="width: 1200px;">Dec (  <?php echo $y ?> )</th>
							 <th > Total</th>
                         
                        
                          </tr>
                        </thead>
                        <tbody class="bg-same">
        <?php
        $monthly_totals = array_fill(1, 12, 0);
        $qrytrans = "SELECT id, cust_id FROM stage_master_status WHERE $stage = '$stage_status' and company_id = '".$_SESSION['company_id']."'"; 
        $result1 = mysqli_query($conn, $qrytrans) or die(mysqli_error($conn));
        $assign_to_array = []; 

        while ($rowtrans = mysqli_fetch_array($result1)) {  
            $cust_id = $rowtrans['cust_id'];
            $cus = "WHERE tkt_id='$cust_id' AND company_id = '".$_SESSION['company_id']."'";

            $qry_name = "SELECT DISTINCT assign_to FROM support_tktdetails $cus";
            $rs_name = mysqli_query($conn, $qry_name);
            while ($row_name = mysqli_fetch_array($rs_name)) {
                $assign_to = $row_name['assign_to'];
                if (!in_array($assign_to, $assign_to_array)) {
                    $assign_to_array[] = $assign_to;
                }
            }
        }

        foreach ($assign_to_array as $assign_to) {
            echo '<tr><td>' . $assign_to . '</td>';

            $row_total = 0;

            // Loop through each month
            for ($month = 1; $month <= 12; $month++) {
                $values = str_pad($month, 2, '0', STR_PAD_LEFT);
                $yvalue = $y . $values; // Assuming $y is defined and is the year
				
				
                $qrytrans1 = "select COUNT(support_tktdetails.date) AS c from stage_master_status left join support_tktdetails on support_tktdetails.tkt_id =  stage_master_status.cust_id
                              WHERE stage_master_status.$stage = '$stage_status' 
                              AND support_tktdetails.assign_to = '$assign_to'
                              AND DATE_FORMAT(support_tktdetails.date, '%Y%m') = '$yvalue' and stage_master_status.company_id = '".$_SESSION['company_id']."' "; 
                $result11 = mysqli_query($conn, $qrytrans1) or die(mysqli_error($conn));
                $rowtrans11 = mysqli_fetch_array($result11);
                $count = $rowtrans11['c'] ? $rowtrans11['c'] : 0;
                echo '<td>' . $count . '</td>';
                
                $row_total += $count;
                $monthly_totals[$month] += $count;
            }

            echo '<td><b>' . $row_total . '</b></td>';
            echo '</tr>';
			$grand_total += $row_total; // Add to grand tota
        }
		

        // Display the monthly totals
        echo '<tr><td><b>Total<b></td>';
        foreach ($monthly_totals as $total) {
            echo '<td><b>' . $total . '</b></td>';
        }
      echo '<td><b>' . $grand_total . '</b></td>';
        echo '</tr>';
		
        ?>
    </tbody>
</table>



                    </div>
                    </div>
                      <div class="row">
                      <div class="col-md-5 col-sm-6">
                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                         <?php $start=$s+1; if($a>$start+15){$end=$start+14; } else{$end=$a;} echo "Showing $start to $end of $a entries"; ?>
                        </div>
                      </div>
                      <div class="col-md-7 col-sm-6">
                        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                          <ul style="visibility: visible;" class="pagination">
                            <?php
							$change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
							$pag='p='.$_REQUEST['p'];
							$lop=$_REQUEST['p']-1;
							$pop=$_REQUEST['p']+1;
							$amla='p='.$lop;
							$amlp='p='.$pop;
							$frt ='p=1';
							$lst='p='.$max;

							echo "<li class='prev'><a href='".str_replace($pag, $frt, $change)."' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
							if ($_REQUEST['p']>1)
							{ 

							echo"<li class='prev'><a href='".str_replace($pag, $amla, $change)."' title='Prev'><i class='fa fa-angle-left'></i></a></li>"; 
							}
							for($i=1; $i<=$max; $i++)
							{ 
								 if($i>=($_REQUEST['p']-4) && $i<=($_REQUEST['p']+4) )
								  {
								$pag='p='.$_REQUEST['p'];
								  $aml='p='.$i;
								  if($i==$_REQUEST['p'])
								  {
								  $active='active';
								  }
								  else{$active='';}
								 echo"<li class=$active><a href='".str_replace($pag, $aml, $change)."'>";
								  echo $i;
								  
								  echo "</a></li>";
								}
								}

							if ($_REQUEST['p']<$max)
							{ 
							echo "<li class='next'><a href='".str_replace($pag, $amlp, $change)."' title='Next'><i class='fa fa-angle-right'></i></a></li>"; 
							}

							 echo "<li class='next'><a href='".str_replace($pag, $lst, $change)."' title='Last'><i class='fa fa-angle-double-right'></i></a></li>"; 

								?>
                          </ul>
                        </div>
                      </div>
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
        <section class="content-header">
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
		</section>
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
 