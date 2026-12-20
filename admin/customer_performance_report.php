<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

  visited($_SERVER['REMOTE_ADDR'], 'Visited:Send email Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
  $temp_list = '';
  $comp_list = array('0', $_SESSION['company_id']);
  $comp_li = implode("','", $comp_list);



    if(isset($_POST['submit2']))
  {
  $yer2 = $_POST['year2'];     
  }
  else
  {
  $yer2 = date("Y");
  } 
         $sa_query = "SELECT DISTINCT (customer) FROM  `sales` where year(p_date)='".$yer2."' and company='".$_SESSION['company']."'";
        $r_sales = mysql_query($sa_query, $db) or die (mysql_error($db));
        while ($row_customer = mysql_fetch_array($r_sales)) {
           $customer[] = $row_customer['customer'];
        }
        foreach($customer as $customer_name)
        {
            $customer_sales_query = "SELECT sum(total) as total_sales FROM  `sales` where year(p_date)='".$yer2."' and customer='".mysql_real_escape_string($customer_name)."' and company='".$_SESSION['company']."'";            
           $c_sales= mysql_query($customer_sales_query, $db) or die (mysql_error($db));
            $customer_sales = mysql_fetch_assoc($c_sales); 
            $total_sales[] = $customer_sales['total_sales'] ;
        }

                $ab = max($total_sales); 



                  if(isset($_POST['submit1']))
  {
  $yer = $_POST['year1'];    
  }
  else
  {
  $yer = date("Y");
  } 
  for($mo_num1 = 1;$mo_num1<=12; $mo_num1++)
        {
            
             $qryleads="select count(sno) as total_leads from lead_info where year(date)='".$yer."' and month(date)='".$mo_num1."' and company='".$_SESSION['company']."'";
            $qryleadscon="select count(sno) as converted_leads from lead_info where `status` =  'Converted' and year(date)='".$yer."' and month(date)='".$mo_num1."' and company='".$_SESSION['company']."'";
            $rstleads= mysql_query($qryleads, $db) or die (mysql_error($db));
            $rowleads = mysql_fetch_assoc($rstleads); 
                $leads2 = $rowleads['total_leads'] ;
              $total_leads[] = $leads2; 
            $rsleadscon= mysql_query($qryleadscon, $db) or die (mysql_error($db));
            $rowconleads = mysql_fetch_assoc($rsleadscon); 
                $con_leads = $rowconleads['converted_leads'] ;
              $converted_leads[] = $con_leads; 
        } 


  //---------------------------------------------------------------// 
  /*-------------*/
  include_once("head.php");    /*----------*/
  /*-------------*/
  include_once("header.php");   /*----------*/
  /*-------------*/
  include_once("sidebar.php");   /*----------*/
  //==============================================================// 

?>
  <!----------------------- Start : Your page Content ----------------------->

  <!-- Content Wrapper. Contains page content -->



  <div style="min-height: 903px;" class="content-wrapper">
    <section class="content-bar">
      <ol class="breadcrumb">
        <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
        <!--- <li><a href="index.php">Marketing & Sales</a></li>  -->
        <li class="active">Customer Performance Report</li>



      </ol>
    </section>
    <section class="content-header">
      <h1>Customer Performance Report</h1>
	  
      <!-- <form class="form-inline" method='post' action='email_history.php?p=1' style="float:right; padding-right:30px;">
                              <div class="form-group">
                                <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                                <input type="hidden" name="p" value="1">
                            </div>
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="c_search">Search</button>
                            </div>
            </form>-->
    </section>
	
	          <div class="row"> 
            <div class="col-md-12"> 
                <div class="box box-success">
                   <div class="box-header with-border">
                       <form role="form" method="post" action="customer_performance_report.php?p=1"> 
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
  




        <!-------------------------Start Leads Repoted Vs. Converted Report ---------------------------------------------------->
        <div class="row"> 
            <div class="col-md-12"> 
                <div class="box box-success">
                   <div class="box-header with-border">
                       <form role="form" method="post" action="customer_performance_report.php?p=1">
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

            </div>
            </div>
          </div>
        </div>
        <!-- /Important Note about page -->
      </div>




















              </div>
            </div>
          </div>

        </div>

    </section>
  </div>
    <script type="text/javascript" src="https://www.google.com/jsapi"></script> 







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



  <script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
	$('#e_date').datepick();
});
</script>
  <?php include_once("footer.php"); ?>
<?php
}

?>