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
                <li class="active"><a href="report_reimb.php?p=1">Individual Reimbursement</a></li>
            </ol>
        </section>
        

      
        <section class="content-header">
		<div class="row">
         <div class="col-md-5 col-sm-5 col-xs-5">
            <h1 style="float:left;">Individual Reimbursement </h1>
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
                                    <i class="fa fa-cogs"></i>Individual Reimbursement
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
                                      $qrytra="select distinct(empcode) from claim_trans where company='".$_SESSION['company']."'" ;    
                                    $rstr = mysql_query($qrytra) or die (mysql_error($db));
                                    $employee = $ecode = '';
                                    while($rst = mysql_fetch_assoc($rstr))
                                    { 
                                        $ecode.='<option value="'.$rst['empcode'].'">'.$rst['empcode'].'</option>';

                                    } 
                                     $chart_data = array();
                                              
             //                                distinct(empid)
                                              if(isset($_POST['submit']))  {
                                                    $sDate = date('Y-m-d',strtotime($_POST['s_date']));
                                                    $eDate = isset($_POST['e_date']) && $_POST['e_date'] != NULL ? date('Y-m-d',strtotime($_POST['e_date'])) : date('Y-m-d');
//                                                    $aaa = "(join_date between '" . $sDate . "' and '" . $eDate . "' ) and (eid like '%" . $_POST['empcode'] . "%') and company='" . $_SESSION['company'] . "'";
                                                    $aaa = "(date between '" . $sDate . "' and '" . $eDate . "' ) and company='" . $_SESSION['company'] . "'";
                                                }  
                                                else{
                                                     $sDate = date('Y-m');
                                                $sDate = $sDate."-01";
                                                $eDate = date('Y-m-d'); 
                                                $aaa = "(date between '" . $sDate . "' and '" . $eDate . "' ) and company='" . $_SESSION['company'] . "'";
//                                                    $aaa="company='".$_SESSION['company']."'"; 
                                                } 
                                        ?>
                                     <form class="mart15" method="post" action="report_reimb.php?p=1">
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
                                    <div class="table-scrollable  table_scroll">
                                        <table id="table1" class="table table-hover">
                                            <thead>
                                              <tr>
                                                  <th>EMP ID</th>
                                                  <th>Name</th>
                                                  <th>Particular</th> 
                                              </tr>
                                            </thead>
                                           <tbody> 
                                               	<?php
					  
                                       $qrytrans="select * from `claim_trans` where ".$aaa;
                                             $rstrans = $conn->query($qrytrans); 
                                             while ($rowtrans = $rstrans->fetch_assoc())
                                                 { 
                                                 echo "<tr>";
                                                    echo '<td>'.$rowtrans['empcode'].'</td>';
                                                    echo '<td>'.$rowtrans['empname'].'</td>';
                                                 
                                                   
                                                    echo '</td>';
                                                    echo '<td>'.$rowtrans['particulars'].'</td>'; 
                                                    echo " </tr>";
                                                    $e_type[] = $rowtrans['particulars']; 
                                                    ?>
                                                 <?php
                                                 }
                                             ?>

                                           </tbody> 
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                   
                                         <div style="border:1px solid #E6E6E6; margin:1%; width: 48%; display:inline-block; float:left;">
    <div id="new_sale" style="height: 400px; width:198%;float:left;"></div>
	 
</div>  </div>
                                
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
                  
                  [["Type","Count"],
                      <?php 
                       $i=0;
//                       print_r($e_type);
                      
                      $data2 = array_unique($e_type);
//                       print_r($data2);
                       $ab= php8_count($data2)."<br>";
                      foreach($data2 as $num_count)
                      {
                        $variable=0;
                         foreach($e_type as $e_data)
                            {
                             if($e_data == $num_count){
                             $variable++; }
                            }
                             ++$i;
                        if($i == $ab)
                        {
                         echo '["'.$num_count.'",'.$variable.']]';   
                        }
                        else{
                           echo '["'.$num_count.'",'.$variable.'],';   
                        }
                      }
                      ?> 
          );

        var options = {
          title: 'Individual Reimbursement',
          //pieHole: 0.4,
        };

        var chart = new google.visualization.PieChart(document.getElementById('new_sale'));
        chart.draw(data, options);
      }
    </script>  
    <style>
    .table_scroll
    {
        max-height: 397px;
        overflow-y: auto;
        overflow-x: hidden;
        border: 1px solid #DDD;
        margin: 10px 0px !important;
    }
    </style>
    <?php
}  
?>