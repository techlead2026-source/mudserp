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
                <li class="active"><a href="report_salary.php?p=1">Salary Statistics</a></li>
            </ol>
        </section>
        

      
        <section class="content-header">
		<div class="row">
         <div class="col-md-5 col-sm-5 col-xs-5">
            <h1 style="float:left;">Salary Statistics </h1>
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
                                    <i class="fa fa-cogs"></i>Salary Statistics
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
                                      $qrytra="select distinct(code) from salary where company='".$_SESSION['company']."'" ;    
                                    $rstr = mysql_query($qrytra) or die (mysql_error($db));
                                    $employee = $ecode = '';
                                    while($rst = mysql_fetch_assoc($rstr))
                                    { 
                                        $ecode.='<option value="'.$rst['code'].'">'.$rst['code'].'</option>';

                                    } 
                                     $chart_data = array();
                                              
             //                                distinct(empid)
                                              if(isset($_POST['submit']))  {
                                                  $aaa='';
                                                     $mo_num = $_POST['months'];                                                    
                                                    $yr = $_POST['years']; 
                                                   $emp_code = $_POST['empcode']; 
                                                    if($mo_num !='%%') { $aaa .= "month(date)='".$mo_num."' and";}
                                                    if($yr !='%%') {  $aaa .= "year(date)='".$yr."' and";}
                                                    if($emp_code !='%%') { $aaa .=  " code = '".$_POST['empcode']."' and";}
                                                    $aaa .= " company='" . $_SESSION['company'] . "'";
                                                }  
                                                else{
                                                     $yr = date('Y');
                                                     $mo_num = date('m'); 
                                                $aaa = "year(date)='".$yr."' and month(date)='".$mo_num."' and company='" . $_SESSION['company'] . "'";
//                                                    $aaa="company='".$_SESSION['company']."'"; 
                                                } 
                                        ?>
                                     <form class="mart15" method="post" action="report_salary.php?p=1">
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
                                                <select class="form-control" name="months" >
                                                    <option value="%%">-Months Name-</option>
                                                    <?php 
                                                    for($i=1;$i<=12;$i++) {
                                                        $monthName = date('F', mktime(0, 0, 0, $i, 10));
                                                        echo "<option value='$i'>$monthName</option>";
                                                    } ?>
                                                </select>
                                            </div> 
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <select class="form-control" name="years" >
                                                    <option value="%%">-Years-</option>
                                                    <?php 
                                                    $cr_yr = date('Y'); 
                                                    $pr_yr = $cr_yr-7;
                                                    for($ii=$pr_yr;$ii<=$cr_yr;$ii++) { 
                                                        echo "<option value='$ii'>$ii</option>";
                                                    } ?>
                                                </select>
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
                                                  <th>Salary ID</th>
                                                  <th>Name</th>
                                                  <th>Date</th> 
                                                  <th>Amount</th> 
                                              </tr>
                                            </thead>
                                           <tbody> 
                                               	<?php
					  
                                        $qrytrans="select * from `salary` where ".$aaa;
                                       $sal_data = array();
                                             $rstrans = $conn->query($qrytrans); 
                                             while ($rowtrans = $rstrans->fetch_assoc())
                                                 { 
                                                 echo "<tr>";
                                                    echo '<td>'.$rowtrans['code'].'</td>';
                                                    echo '<td>'.$rowtrans['name'].'</td>'; 
                                                    echo '<td>'.$rowtrans['date'].'</td>'; 
                                                    echo '<td>'.$rowtrans['nsc'].'</td>'; 
                                                    echo " </tr>";
                                                    array_push($sal_data, array('emp_id'=>$rowtrans['code'],'name'=>$rowtrans['name'],'Emp_sal'=>$rowtrans['nsc'])); 
                                                    $all_id[]=$rowtrans['code'];
                                                    ?>
                                                 <?php
                                                 }
                                             ?>

                                           </tbody> 
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                   <?php 
                                   $ch_data = array();
                                    $uniqueid = array_unique($all_id);
                                       
                                    foreach($uniqueid as $emp_id) 
                                     {
                                        $emp_salary=0;
                                        foreach($sal_data as $all_d)
                                        {
                                            if($emp_id == $all_d['emp_id'] )
                                            {
                                                $emp_salary += $all_d['Emp_sal']."<br>";
                                                $emp_name = $all_d['name'];
                                            }
                                        }
                                        $data2 [] = array("Name"=>$emp_name,"salary"=>$emp_salary); 
                                     }  
                                    ?>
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
                  
                  [["Name","Amount"],
                       <?php 
                       $i=0;
                      $ab= php8_count($data2);
                      foreach($data2 as $num_count)
                      {
                         ++$i;
                        if($i == $ab)
                        {
                         echo '["'.$num_count['Name'].'",'.$num_count['salary'].']]';   
                        }
                        else{
                           echo '["'.$num_count['Name'].'",'.$num_count['salary'].'],';   
                        }
                      }
                      ?> 
          );

        var options = {
          title: 'Salary Statistics',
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