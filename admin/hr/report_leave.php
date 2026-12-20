<!DOCTYPE html>
<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');
if ($val == 1) {
// BEGIN select list code of reports
  $qry_report="select report_name,page_name from hr_report_select";
  $rs_report = mysql_query($qry_report) or die (mysql_error($db));
  $select_report='<option value="">Select Report Type</option>';
   while($row_report = mysql_fetch_assoc($rs_report))
   {
	 $select_report.='<option value="'.$row_report['page_name'].'">'.$row_report['report_name'].'</option>';
   }
// END select list code of reports
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Analytical Reports/Report Leave', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

	
 
	//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 
    ?>
    <!----------------------- Start : Your page Content ----------------------->

    <!-- Content Wrapper. Contains page content -->
    <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
				<li><a href="index.php">Human Resource</a></li>
                <li><a href="report_atten.php"></i>Analytical Reports</a></li>
                <li class="active"><a href="report_leave.php?p=1">Leave Statistics</a></li>
            </ol>
        </section>
        

      
        <section class="content-header">
		<div class="row">
         <div class="col-md-5 col-sm-5 col-xs-5">
            <h1 style="float:left;">Leave Statistics </h1>
		 </div>
		 <div class="col-md-7 col-sm-7 col-xs-7">
			<form class="mart15" method="post" action="hr_report_select.php" style="float:right;">
					<div class="col-md-9">
						<div class="form-group">
							<select name="select_report" class="form-control" style="width:350px" onchange="this.form.submit()" required>
							<?php echo $select_report; ?>
							</select>
						</div>
					</div>
		</form>
		</div>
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
                                    <i class="fa fa-cogs"></i>Leave Statistics
                                </div>
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body" style="display: inline-block;width: 100%">
                                <div class="col-md-12">
                                    <?php  
                                     //-- Employees & Emp-Code Name Query 
                                    $qrytra="select distinct(user_id) from request_leave where company_id='".$_SESSION['company_id']."'" ;    
                                    $rstr = mysql_query($qrytra) or die (mysql_error($db));
                                    $employee = $ecode = '';
                                    while($rst = mysql_fetch_assoc($rstr))
                                    { 
                                        $ecode.='<option value="'.$rst['user_id'].'">'.$rst['user_id'].'</option>';

                                    } 
                                    if(isset($_POST['submit']))  {
                                               $sDate = date('Y-m-d',strtotime($_POST['s_date']));
                                                $eDate = isset($_POST['e_date']) && $_POST['e_date'] != NULL ? date('Y-m-d',strtotime($_POST['e_date'])) : date('Y-m-d');
                                                $aaa = "((s_date between '" . $sDate . "' and '" . $eDate . "' ) or (s_date between '" . $sDate . "' and '" . $eDate . "' ))and (user_id like '%" . $_POST['empcode'] . "%') and company_id='" . $_SESSION['company_id'] . "'";
                                              
                                             }else{
                                                $sDate = date('Y-m');
                                                $sDate = $sDate."-01";
                                                $eDate = date('Y-m-d'); 
                                                $aaa="company_id='".$_SESSION['company_id']."'"; 
                                             }
                                        ?>
                                     <form class="mart15" method="post" action="report_leave.php?p=1">
                                         <div class="col-md-3 no-padd-rht">
                                            <div class="form-group">
                                                <select class="form-control" name="empcode" id="empcode" >
                                                    <option value="%%">-Employee Code-</option>
                                                    <?php echo $ecode ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2 no-padding">
                                            <div class="form-group">
                                                <input type="hidden" name="p" value="1">
                                                <input type="text" name="s_date" id="s_date_id" class="form-control" value="<?php echo date('d-m-Y',strtotime($sDate)); ?>" placeholder="Select From Date">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <input type="text" name="e_date" id="e_date_id" class="form-control" value="<?php echo date('d-m-Y',strtotime($eDate));  ; ?>" placeholder="Select To Date">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <input type="submit" name="submit" value="Search" class="btn blue">
                                            </div>
                                        </div>

                                    </form> 
                                </div>
                                <div class="col-md-6">
                                    <div class="table-scrollable" style="overflow-x:scroll;">
                                        <table id="table1" class="table table-hover">
                                            <thead>
                                              <tr>
                                                  <th>EMP ID</th>
                                                  <th>Name</th>
                                                  <th>Type</th>
                                                  <th>Days</th>  
                                              </tr>
                                            </thead>
                                           <tbody> 
                                               	<?php
					   $chart_data = array();
                                             $start = strtotime($sDate);
                                                $end = strtotime($eDate);

                                                 $days_between = ceil(abs($end - $start) / 86400);
                                                 $days_between = $days_between+1;
             //                                distinct(empid)
                                              if(isset($_POST['submit']))  {
                                                    $sDate = date('Y-m-d',strtotime($_POST['s_date']));
                                                    $eDate = isset($_POST['e_date']) && $_POST['e_date'] != NULL ? date('Y-m-d',strtotime($_POST['e_date'])) : date('Y-m-d');
                                                    $aaa = "((s_date between '" . $sDate . "' and '" . $eDate . "' ) or (s_date between '" . $sDate . "' and '" . $eDate . "' ))and (user_id like '%" . $_POST['empcode'] . "%') and company_id='" . $_SESSION['company_id'] . "'";
                                                }  
                                                else{
                                                    $aaa="company_id='".$_SESSION['company_id']."'"; 
                                                }
                                           $qrytrans="select * from `request_leave` where ".$aaa;
                                             $rstrans = $conn->query($qrytrans); 
                                             while ($rowtrans = $rstrans->fetch_assoc())
                                                 {
                                                 $startdate=strtotime($rowtrans['s_date']);
                                                    $enddate=strtotime($rowtrans['e_date']);
                                                    $no_of_days=($enddate-$startdate)/(60*60*24)+1;
                                                 echo "<tr>";
                                                    echo '<td>'.$rowtrans['user_id'].'</td>';
                                                 
                                                    echo '<td>';
                                                    $row_emp="select * from `employee` where eid = ".$rowtrans['user_id'];
                                                    $rs_em = $conn->query($row_emp);
                                                    while ($row_name = $rs_em->fetch_assoc())
                                                    {
                                                      $emp_name = $row_name['name'];    
                                                    }
                                                    echo $emp_name;
//                                                    $chart_data = array_push('name'=>$row_name['name'],'emp_id'=>$row_name['name']);
                                                    
                                                    echo '</td>';
                                                    echo '<td>'.$rowtrans['reason'].'</td>';
                                                    echo '<td>'.$no_of_days.'</td>';
                                                    echo " </tr>";
                                                    array_push($chart_data, array('name'=>$emp_name,'emp_id'=>$rowtrans['user_id'],'day_no'=>$no_of_days));
                                                    $all_id[]=$rowtrans['user_id'];
                                                    ?>
                                                 <?php
                                                 }
                                             ?>

                                           </tbody> 
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <?php $ch_data = array();
                                    $uniqueid = array_unique($all_id);
                                    $day_count =0;
                                     foreach($chart_data as $all_d) 
                                     {
                                        foreach($uniqueid as $emp_id)
                                        {
                                            if($emp_id == $all_d['emp_id'] )
                                            {
                                                $day_count += $all_d['day_no']."<br>";
                                            }
                                        }
//                                        echo $day_count."<br>";
                                     }  
                                     $ch_data = array();
                                    foreach($uniqueid as $emp_id) 
                                     {
                                        $day_count=0;
                                        foreach($chart_data as $all_d)
                                        {
                                            if($emp_id == $all_d['emp_id'] )
                                            {
                                                $day_count += $all_d['day_no']."<br>";
                                                $emp_name = $all_d['name'];
                                            }
                                        }
                                        $data2 [] = array("Name"=>$emp_name,"day_count"=>$day_count); 
                                     }  
                                    ?>
                                         <div style="border:1px solid #E6E6E6; margin:1%; width: 48%; display:inline-block; float:left;">
    <div id="new_sale" style="height: 400px; width:198%;float:left;"></div>
	 
</div>
                                    <!--<div id="new_sale" style="height: 400px; width:198%;float:left;"></div>-->
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    
                         
                     </div>
            </div>
        </section>
        <!--END TAB INFO-->
    </div>
    <!-- End : Your page Content -->
    <?php include_once("footer.php"); ?>
    <script>
$(function() {
$('#s_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date_id').datepick();
$('#e_date_id').datepick();
});
</script>
<script type="text/javascript" src="https://www.google.com/jsapi"></script> 
    <script type="text/javascript">
      google.load("visualization", "1", {packages:["corechart"]});
      google.setOnLoadCallback(drawChart);
      function drawChart() {
         
		  var data = google.visualization.arrayToDataTable( 
                  
                  [["Name","Days"],
                      <?php 
                       $i=0;
                      $ab= php8_count($data2);
                      foreach($data2 as $num_count)
                      {
                         ++$i;
                        if($i == $ab)
                        {
                         echo '["'.$num_count['Name'].'",'.$num_count['day_count'].']]';   
                        }
                        else{
                           echo '["'.$num_count['Name'].'",'.$num_count['day_count'].'],';   
                        }
                      }
                      ?> 
          );

        var options = {
          title: 'Leave Statistics',
          //pieHole: 0.4,
        };

        var chart = new google.visualization.PieChart(document.getElementById('new_sale'));
        chart.draw(data, options);
      }
    </script>   
    <?php
}  
?>