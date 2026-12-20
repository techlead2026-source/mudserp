<?php  require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');
if ($val==1)
    {
	visited($_SERVER['REMOTE_ADDR'], 'Visited Main Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	

	//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
	//---------------------------------------------------------------// 
	/*-------------*/   include_once("head.php");		/*----------*/
	/*-------------*/   include_once("header.php"); 	/*----------*/
	/*-------------*/   include_once("sidebar.php"); 	/*----------*/
	//==============================================================// 
 ?>
  
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">Admin Dashboard</li>
          </ol>
          
        </section>
        <section class="content-header">
          <h1>Admin Dashboard <small>reports & statistics</small></h1>
        </section>
        <!--BEGIN DASHBOARD ROW-->
        <div class="container-fluid">
          <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat blue-madison">
                <div class="visual">
                  <i class="fa fa-building-o"></i>
                </div>
                <div class="details">
                  <div class="number">
                         
                  <?php echo $totalcust; ?>      <!-- Total Customers -->
                
                  </div>
                  <div class="desc">
                     Total No of Customers
                  </div>
                </div>
                <a class="more" href="customers.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat red-intense">
                <div class="visual">
                  <i class="fa fa-usd"></i>
                </div>
                <div class="details">
                  <div class="number">
                     <?php echo round($total_receivable_payment,2); ?>
                  </div>
                  <div class="desc">
                     Total Receivable Payment
                  </div>
                </div>
                <a class="more" href="accounts/report_recommended_debtor.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat green-haze">
                <div class="visual">
                  <i class="fa fa-line-chart"></i>
                </div>
                <div class="details">
                  <div class="number">
                   <?php echo $converted; ?>      <!-- converted leads count -->
                  </div>
                  <div class="desc">
                     Total Leads Converted
                  </div>
                </div>
                <a class="more" href="lead/report_converted.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat purple-plum">
                <div class="visual">
                  <i class="fa fa-database"></i>
                </div>
                <div class="details">
                  <div class="number">
                   <?php echo $totoltkt; ?>  <!-----  Total Support Ticket --->
                                                     
                  </div>
                  <div class="desc">
                    Total Tickets Opened
                  </div>
                </div>
                <a class="more" href="support/list_ticket.php?p=1">
                View more <i class="m-icon-swapright m-icon-white"></i>

                </a>
              </div>          
            
             </div>  
  
          </div>
        <!-------------------------Start Sales Performance Report---------------------------------------------------->
        <div class="row"> 
            <div class="col-md-12"> 
                <div class="box box-success">
                   <div class="box-header with-border">
                       <form role="form" method="post" action="index.php?p=1">
                           <div class="form-group col-xs-2 col-sm-2 col-md-2">
                               <select name="s_year" id="s_year" class="form-control" onchange="sum();" placeholder="Select Year">
                                   <option>Select Year</option>
                                    <?php
                                   $c_yr =date('Y');
                                   $last_da = $c_yr-6;
                                   for($ik=$last_da;$ik<=$c_yr;$ik++)
                                   {
                                       if($ik == $pyr){
                                            echo "<option selected='' value='$ik'>$ik</option>"; 
                                       }else{ 
                                            echo "<option value='$ik'>$ik</option>"; 
                                       }

                                   }
                                   ?>
                               </select>
                           </div> 
                           <div class="form-group col-xs-2 col-sm-2 col-md-2">
                               <input type="text" name="e_year" id="e_year" class="form-control" readonly="true" value="<?php echo $yr;?>" placeholder="Select Year">
                           </div>									

                           <div class="form-group col-xs-2 col-sm-2 col-md-2">
                               <input type="submit" name="submit" value="Submit" class="btn btn-block btn-primary">
                           </div>
                        </form> 

                      <div class="box-tools pull-right">
                          <span class="text-blue"><strong>Sales Performance Report</strong></span>
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                        </button>
                        <!--<button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-times"></i></button>-->
                      </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body no-padding">
                      <div class="row">
                        <div class="col-md-12">
                          <div class="pad">
                            <!-- Map will be created here -->
                            <div id="columnchart_material1" style="height: 325px;"></div>
                          </div>
                        </div> 
                      </div>
                      <!-- /.row -->
                    </div>
                    <!-- /.box-body -->
                </div>
            </div>
         </div>
       <!-------------------------End Sales Performance Report---------------------------------------------------->
        <!-------------------------Start Leads Repoted Vs. Converted Report ---------------------------------------------------->
        <div class="row"> 
            <div class="col-md-12"> 
                <div class="box box-success">
                   <div class="box-header with-border">
                       <form role="form" method="post" action="index.php?p=1">
                           <div class="form-group col-xs-2 col-sm-2 col-md-2">
                               <select name="year1" id="s_year" class="form-control"  placeholder="Select Year">
                                   <option>Select Year</option>
                                    <?php
                                   $c_yr =date('Y');
                                   $last_da = $c_yr-6;
                                   for($ik=$last_da;$ik<=$c_yr;$ik++)
                                   {
                                       if($ik == $yer){
                                            echo "<option selected='' value='$ik'>$ik</option>"; 
                                       }else{ 
                                            echo "<option value='$ik'>$ik</option>"; 
                                       }

                                   }
                                   ?>
                               </select>
                           </div>  									

                           <div class="form-group col-xs-2 col-sm-2 col-md-2">
                               <input type="submit" name="submit1" value="Submit" class="btn btn-block btn-primary">
                           </div>
                        </form> 

                      <div class="box-tools pull-right">
                          <span class="text-blue"><strong>Leads Repoted Vs. Converted Report</strong></span>
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                        </button>
                      </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body no-padding">
                      <div class="row">
                        <div class="col-md-12">
                          <div class="pad">
                            <!-- Map will be created here -->
                            <div id="leads_charts" style="height: 325px;"></div>
                          </div>
                        </div> 
                      </div>
                      <!-- /.row -->
                    </div>
                    <!-- /.box-body -->
                </div>
            </div>
         </div>
       <!-------------------------End Leads Repoted Vs. Converted Report ---------------------------------------------------->
        <!-------------------------Start Customer Performance Report ---------------------------------------------------->
        <div class="row"> 
            <div class="col-md-12"> 
                <div class="box box-success">
                   <div class="box-header with-border">
                       <form role="form" method="post" action="index.php?p=1"> 
                           <div class="form-group col-xs-2 col-sm-2 col-md-2">
                               <select name="year2" class="form-control"  placeholder="Select Year">
                                   <option>Select Year</option>
                                    <?php
                                   $c_yr =date('Y');
                                   $last_da = $c_yr-6;
                                   for($ik=$last_da;$ik<=$c_yr;$ik++)
                                   {
                                       if($ik == $yer2){
                                            echo "<option selected='' value='$ik'>$ik</option>"; 
                                       }else{ 
                                            echo "<option value='$ik'>$ik</option>"; 
                                       }

                                   }
                                   ?>
                               </select>
                           </div>  									

                           <div class="form-group col-xs-2 col-sm-2 col-md-2">
                               <input type="submit" name="submit2" value="Submit" class="btn btn-block btn-primary">
                           </div>
                        </form> 

                      <div class="box-tools pull-right">
                          <span class="text-blue"><strong>Customer Performance Report</strong></span>
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                        </button>
                      </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body no-padding">
                      <div class="row">
                        <div class="col-md-12">
                          <div class="pad">
                            <!-- Map will be created here -->
                            <div id="customer_performance" style="height: 325px;"></div>
                          </div>
                        </div> 
                      </div>
                      <!-- /.row -->
                    </div>
                    <!-- /.box-body -->
                </div>
            </div>
         </div>
       <!-------------------------End Customer Performance Report ---------------------------------------------------->
        <!-------------------------Start Ticktes Performance Report ---------------------------------------------------->
        <div class="row"> 
            <div class="col-md-12"> 
                <div class="box box-success">
                   <div class="box-header with-border">
                       <form role="form" method="post" action="index.php?p=1"> 
                           <div class="form-group col-xs-2 col-sm-2 col-md-2">
                               <select name="year3" class="form-control"  placeholder="Select Year">
                                   <option>Select Year</option>
                                    <?php
                                   $c_yr =date('Y');
                                   $last_da = $c_yr-6;
                                   for($ik=$last_da;$ik<=$c_yr;$ik++)
                                   {
                                       if($ik == $yer3){
                                            echo "<option selected='' value='$ik'>$ik</option>"; 
                                       }else{ 
                                            echo "<option value='$ik'>$ik</option>"; 
                                       }

                                   }
                                   ?>
                               </select>
                           </div>  									

                           <div class="form-group col-xs-2 col-sm-2 col-md-2">
                               <input type="submit" name="submit3" value="Submit" class="btn btn-block btn-primary">
                           </div>
                        </form> 

                      <div class="box-tools pull-right">
                          <span class="text-blue"><strong>Desk Performance Report</strong></span>
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                        </button>
                      </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body no-padding">
                      <div class="row">
                        <div class="col-md-12">
                          <div class="pad">
                            <!-- Map will be created here -->
                            <div id="desk_performance" style="height: 325px;"></div>
                          </div>
                        </div> 
                      </div>
                      <!-- /.row -->
                    </div>
                    <!-- /.box-body -->
                </div>
            </div>
         </div>
       <!-------------------------End Ticktes Performance Report ---------------------------------------------------->
        </div>
        <!--end DASHBOARD ROW-->
      </div>
       	   
    <script type="text/javascript" src="https://www.google.com/jsapi"></script> 
    <!--------------------------Start Customer Performance  Report-------------------------------->
    <script type="text/javascript">
      google.load("visualization", "1.1", {packages:["corechart"]});
      google.setOnLoadCallback(drawChart);
      function drawChart() {
                <?php 
                $amt_avg = round($ab/6,2); 
                 $amt1=0;
                 $am_i =0;
                   for($amt_sal1 = 1;$amt_sal1<=6; $amt_sal1++)
                    {
                      $amt1 = $am_i*$amt_avg;
                       $amt2 =$amt_avg + ($am_i*$amt_avg);
                        $s_count=0; 
                       foreach($total_sales as $to_val)
                       {                        
                            if(($to_val>$amt1)&&($to_val<=$amt2))
                            {
                              ++$s_count;  
                            }
                       }
                       
                        ?>
                            var data11_<?php echo $amt_sal1 ?>=<?php echo $s_count ?>+0;  
                        <?php
                        $am_i++;
                    }
                ?> 
		   
		 var data1 = google.visualization.arrayToDataTable([
          ['Amount', 'Customer Performance'],
          
          <?php 
           
          $amt=0;
          for($amt_sal = 1;$amt_sal<=6; $amt_sal++)
          {
              $amt +=$amt_avg; 
             if($amt_sal !== 6)
             {
               echo "['".$amt."', data11_".$amt_sal."],";   
             }
             else{
               echo "['".$amt."', data11_".$amt_sal."]";   
             }
          }
          ?>          
        ]);

        var options1 = {
          chart: {
            title: 'Sales Report of <?php echo $yr; ?> Year',
            subtitle: '',
          }
        };

        var chart1 = new google.visualization.ColumnChart(document.getElementById('customer_performance'));

        chart1.draw(data1, options1);
      }
    </script>
     <!--------------------------End Customer Performance Report-------------------------------->
    <!--------------------------Start Sales Report-------------------------------->
    <script type="text/javascript">
      google.load("visualization", "1.1", {packages:["corechart"]});
      google.setOnLoadCallback(drawChart);
      function drawChart() {
                <?php 
                    foreach($graph_data as $mon_name) {
                        ++$i; ?>
                            var data_<?php echo $i ?>=<?php echo $mon_name ?>+0;  
                        <?php
                    }
                ?> 
		   
		 var data1 = google.visualization.arrayToDataTable([
          ['Months', 'Sales Report'],
          ['Apr', data_4],
          ['May', data_5],
          ['Jun', data_6],
          ['Jul', data_7],
          ['Aug', data_8],
          ['Sep', data_9],
          ['Oct', data_10],
          ['Nov', data_11],
          ['Dec', data_12],
          ['Jan', data_1],
          ['Feb', data_2],
          ['Mar', data_3]
        ]);

        var options1 = {
          chart: {
            title: 'Sales Report of <?php echo $pyr; ?> - <?php echo $yr; ?> Year',
            subtitle: '',
          }
        };

        var chart1 = new google.visualization.ColumnChart(document.getElementById('columnchart_material1'));

        chart1.draw(data1, options1);
      }
    </script>
     <!--------------------------End Sales Report-------------------------------->
    <script>
        function sum() {
            var txtFirstNumberValue = document.getElementById('s_year').value;
            
            var result = parseFloat(txtFirstNumberValue) + 1;
            if (!isNaN(result)) {
                document.getElementById('e_year').value = result;
            }
        }
    </script>
<!----------------Start Leads Charts--------------------->
    <!--------------------------Start Desk Report-------------------------------->
    <script type="text/javascript">
      google.load("visualization", "1.1", {packages:["corechart"]});
      google.setOnLoadCallback(drawChart);
      function drawChart() {
                <?php 
                 $tk_s_coun1 = php8_count($tkt_status);
                 if($tk_s_coun1<1)
                 {
//                     echo "kksd";
                    $tkt_status =  array('Reopen','Vendor Pending','Open','Customer Pending','Assigned');
                    $tk_s_count = php8_count($tkt_status);
                    $total_tkt  = array('0','0','0','0','0','0');
//                    print_r($tkt_status);
                 }
                 else{
                    $tk_s_count = $tk_s_coun1; 
                 }
                 $ti=0;
                    for($tki=1;$tki<=$tk_s_count;$tki++) {
                         ?>
                            var tkt_data_<?php echo $tki ?>=<?php echo $total_tkt[$ti] ?>+0;  
                        <?php   $ti++;
                    }
                ?> 
		   
		 var data1 = google.visualization.arrayToDataTable([
          ['Status', 'Desk Report'],
          <?php 
          $tk_ii=0;
           $tk_s_count;
          foreach($tkt_status as $tk_st)
          { 
               ++$tk_ii; 
          if($tk_ii != $tk_s_count)
          {             
              echo "['".$tk_st."', tkt_data_".$tk_ii."],"; 
          }
          else{
              echo "['".$tk_st."', tkt_data_".$tk_ii."]"; 
          }
            
          }
          ?> 
        ]);

        var options1 = {
          chart: {
            title: 'Desk Report of <?php echo $yer3; ?> Year',
            subtitle: '',
          }
        };

        var chart1 = new google.visualization.ColumnChart(document.getElementById('desk_performance'));

        chart1.draw(data1, options1);
      }
    </script>
     <!--------------------------End Sales Report-------------------------------->
    <script>
        function sum() {
            var txtFirstNumberValue = document.getElementById('s_year').value;
            
            var result = parseFloat(txtFirstNumberValue) + 1;
            if (!isNaN(result)) {
                document.getElementById('e_year').value = result;
            }
        }
    </script>
<!----------------Start Desk Charts--------------------->
<script type="text/javascript">
      google.load("visualization", "1.1", {packages:["bar"]});
      google.setOnLoadCallback(drawChart);
      function drawChart() {
		  <?php 
                  $k=0;
                  $ik=0;
                    foreach($total_leads as $lead_data) {
                        ++$ik; ?>
                        var total_lead_<?php echo $ik ?>=<?php echo $lead_data ?>+0;var data_con_<?php echo $ik ?>=<?php echo $converted_leads[$k] ?>+0;
                        <?php
                        $k++;
                    }
                ?> 
		  
		    
        var data = google.visualization.arrayToDataTable([
          ['Months', 'Total Leads', 'Converted Leads'],
          ['April', total_lead_4, data_con_4],
          ['May', total_lead_5, data_con_5],
          ['June', total_lead_6, data_con_6],
          ['July', total_lead_7, data_con_7],
          ['August', total_lead_8, data_con_8],
          ['Sept.', total_lead_9, data_con_9],
          ['Oct.', total_lead_10, data_con_10],
          ['Nov.', total_lead_11, data_con_11],
          ['Dec.', total_lead_12, data_con_12],
          ['Jan', total_lead_1, data_con_1],
          ['Feb.', total_lead_2, data_con_2],
          ['March', total_lead_3, data_con_3]
        ]);

        var options = {
          chart: {
            title: 'Leads, Converted Leads of <?php echo $yer; ?> Year',
            
            subtitle: '',
          }
        };

        var chart = new google.visualization.ColumnChart(document.getElementById('leads_charts'));

        chart.draw(data, options);
      }
    </script>
    <!--------------------------End Leads Charts-------------------------------->

<!----------------------- End : Your page Content ----------------------->
	 <?php include_once("footer.php");
	 
	}

 ?>
    <script>document.getElementById('conditions').click();</script> 