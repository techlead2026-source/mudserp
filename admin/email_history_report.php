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
            <li class="active">Email Report</li>
          </ol>
        </section>
        
        <!--CONTENT HEADER BEGINS-->
        <section class="content-header">
          <h1>Email Report</h1>
          <ul class="nav navbar-nav navbar-right">
            <li>
                <form class="form-inline" method='get' action='email_history_report.php?p=1' style="float:right; padding-right:30px;">
                 <div class="form-group">


                   <select class="form-control" name="month" style="width:260px;">
                    <option value="">Select Month</option>
                     <option value="01">January</option>
                     <option value="02">February</option>
                     <option value="03">March</option>
                     <option value="04">April</option>
                     <option value="05">May</option>
                     <option value="06">June</option>
                     <option value="07">July</option>
                     <option value="08">August</option>
                     <option value="09">September</option>
                     <option value="10">October</option>
                     <option value="11">November</option>
					 <option value="12">December</option>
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
                      <i class="fa fa-cogs"></i>Email Report
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                        <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">

<?php
$ros_mail_type = 'ROS weekly Update';
$valid_month = isset($_GET['month']) && is_string($_GET['month'])
    && preg_match('/^(0[1-9]|1[0-2])$/D', $_GET['month']);

if ($valid_month) {
    $month_start = new DateTime(date('Y') . '-' . $_GET['month'] . '-01');
    $range_end = clone $month_start;
    $range_end->modify('+1 month');
} else {
    $month_start = new DateTime(date('Y-m-01'));
    $range_end = new DateTime('tomorrow');
}

$s_date = $month_start->format('Y-m-d');
$end_exclusive = $range_end->format('Y-m-d');
$date_range = new DatePeriod($month_start, new DateInterval('P1D'), $range_end);

$mail_types = array();
$result = mysql_query("
    SELECT DISTINCT type, LOWER(RTRIM(type)) AS type_key
    FROM mudsborg_email_history.email_history
    WHERE type NOT IN ('Demo1', 'INFORMATION ABOUT HOLIDAY', '$ros_mail_type')
", $db) or die(mysql_error($db));
while ($row = mysql_fetch_assoc($result)) {
    $mail_types[$row['type_key']] = $row['type'];
}
$ros_type_key = strtolower($ros_mail_type);
$mail_types[$ros_type_key] = $ros_mail_type;
asort($mail_types, SORT_STRING);

$daily_counts = array();
$result = mysql_query("
    SELECT LOWER(RTRIM(type)) AS type_key, DATE(`date`) AS mail_date, COUNT(*) AS mail_count
    FROM mudsborg_email_history.email_history
    WHERE `date` >= '$s_date' AND `date` < '$end_exclusive'
      AND type NOT IN ('Demo1', 'INFORMATION ABOUT HOLIDAY', '$ros_mail_type')
    GROUP BY type_key, mail_date
", $db) or die(mysql_error($db));
while ($row = mysql_fetch_assoc($result)) {
    $daily_counts[$row['type_key']][$row['mail_date']] = (int) $row['mail_count'];
}

$result = mysql_query("
    SELECT DATE(`date`) AS mail_date, COUNT(*) AS mail_count
    FROM mudsborg_email_history.email_history_new
    WHERE type = '$ros_mail_type'
      AND `date` >= '$s_date' AND `date` < '$end_exclusive'
    GROUP BY mail_date
", $db) or die(mysql_error($db));
while ($row = mysql_fetch_assoc($result)) {
    $daily_counts[$ros_type_key][$row['mail_date']] = (int) $row['mail_count'];
}

$report_dates = array();
foreach ($date_range as $date) {
    $report_dates[$date->format('Y-m-d')] = $date->format('j M Y');
}
$total_counts = array_fill_keys(array_keys($report_dates), 0);
?>
                        <table class="table table-bordered table-hover" style="white-space:nowrap;">
                          <thead>
                            <tr>
                              <th>Mail Type</th>
                              <?php foreach ($report_dates as $label) { ?>
                                  <th><?php echo $label; ?></th>
                              <?php } ?>
                            </tr>
                          </thead>
                          <tbody class="bg-same">
                            <?php foreach ($mail_types as $type_key => $mail_type) { ?>
                              <tr>
                                <td><?php echo htmlspecialchars($mail_type, ENT_QUOTES, 'UTF-8'); ?></td>
                                <?php foreach ($report_dates as $report_date => $label) {
                                    $count = isset($daily_counts[$type_key][$report_date])
                                        ? $daily_counts[$type_key][$report_date] : 0;
                                    $total_counts[$report_date] += $count;
                                ?>
                                    <td><?php echo $count; ?></td>
                                <?php } ?>
                              </tr>
                            <?php } ?>
                            <tr>
                              <td>Total Count</td>
                              <?php foreach ($total_counts as $count) { ?>
                                  <td><?php echo $count; ?></td>
                              <?php } ?>
                            </tr>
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
 