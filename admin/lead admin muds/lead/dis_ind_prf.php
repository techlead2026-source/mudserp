<?php
include_once('chklogin.php');
if ($val==1)
    {
		visited($_SERVER['REMOTE_ADDR'], 'Visited:Dashboard /Individual performance page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//============================Close===============================// 
		//echo date('Y-m-d',strtotime($_GET['s_date']));
		
		// start query for employee list
		$qry_emp="select name,userid from user  where (level='distributor') and company='".$_SESSION['company']."' order by name";
		$rs_emp = mysql_query($qry_emp);
		$emp='';
		while($row_emp= mysql_fetch_array($rs_emp))
		{
                    $all_dis_id [] =$row_emp['name'];
		  $emp .="<option value='".$row_emp['name']."'>".$row_emp['name']."(".$row_emp['userid'].")</option>"; 
		}
		// end query for employee list
		  $all_dis_id = implode("','", $all_dis_id);
                $cc_ser="";
                $month_name=date('m');
                $yesrs=date('Y');
                    if(isset($_REQUEST['submit']))
                        {
                        $month_name =$_REQUEST['month_name']; 
                        if(!$month_name){
                            $month_name =date('m');
                        }
                        $yesrs =$_REQUEST['yesrs']; 
                        if(!$yesrs){
                            $yesrs =date('Y');
                        }
                        $s_date = $yesrs."-".$month_name."-01";
                       $e_date= date("Y-m-t", strtotime($s_date));
//                            $s_date = date('Y-m-d',strtotime($_REQUEST['s_date']));
//                            $e_date = date('Y-m-d',strtotime($_REQUEST['e_date'])); 
                            
                            $employee =$_REQUEST['employee']; 
                             if($employee !='')
                             {
                                $cc_ser .= "lead_adder = '".$employee."' and";
                             }
                             $cc_ser .= "(date(last_update) between '".$s_date."' and '".$e_date."')";
//                             $cc_ser .= "(date between '".$s_date."' and '".$e_date."')";
                        }
                        else{
                             $s_date= date('Y-m')."-01";
                            $e_date= date('Y-m-d'); 
//                           $s_date= date('Y-m')."-01";
//                            $e_date = date('Y-m-d');
                           $cc_ser .= "lead_adder in ('$all_dis_id') and (date(last_update) between '".$s_date."' and '".$e_date."')";
                        }
		 $cc_ser2 .= "(date between '".$s_date."' and '".$e_date."')";
		//start total lead
                
		   $qry_total="select * from lead_info where $cc_ser and  company='".$_SESSION['company']."'";
		 $qry_total_1="select * from lead_info where $cc_ser and  company='".$_SESSION['company']."' ";
		$qry_total1="select * from lead_info where $cc_ser  and company='".$_SESSION['company']."' group by lead_adder";
		 $rs_total=mysql_query($qry_total1);
//                 $total=mysql_num_rows($rs_total);
		 $rs_total_2=mysql_query($qry_total_1);
                 $total=mysql_num_rows($rs_total_2);
                  while ($rowtrans = mysql_fetch_array($rs_total))
                    {
                      $total_rec_data[] = $rowtrans;
                      $customer_name[] = $rowtrans['lead_company'];
                      $lead_adder[] = $rowtrans['lead_adder'];
                    } 
//                echo "<pre>";
//                 print_r($total_rec_data);
//                echo "</pre>";
//                echo "<pre>";
//                 print_r($lead_adder);
//                echo "</pre>";
                  function cal_customer_sales($cus_name)
                  {
                      $acer ="145".$cus_name;
                      return $acer;
                  }
                $all_cus = implode("','", $customer_name);
		 $liv_customer="select * from customer where name in ('$all_cus') and company='".$_SESSION['company']."'";
                  $live_total=mysql_query($liv_customer);
                   while ($rowt = mysql_fetch_array($live_total))
                    {
                      $lv_customer[] = $rowt['name'];
                   }
                   
		//end total lead
 ?>

<!----------------------- Start : Your page Content ----------------------->

<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
	$('#e_date').datepick();
});
</script>
 <div class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			<li><a href="index.php">Marketing & Sales</a></li>
            <li class="active">Distributor Performance</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Distributor Performance</h1>
        </section>
        <section class="tab-info">
            <div class="container-fluid">
              <div class="row">
                <div class="tab-content">
                  <div id="lead" class="tab-pane fade  in active ">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                      <form class="form-inline" method="get" action="dis_ind_prf.php">
                        <div class="form-group">
                            <select class="form-control" name="employee" style="padding:3px;min-width:250px;">
								<option value="">Select Distributor</option>
								<?php echo $emp; ?>
                            </select>
							<span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  left: 188px; top: 5px;" id="span_leadlevel"> Required !</span><!---Alredy exists  ! -->
                        </div>
						<div class="form-group">
                                                     <select name="month_name" class="form-control"  >
                                         <option value="">Please Select Month Name</option>
                                        <?php
                                        for($ii=1;$ii<13;$ii++){
                                            echo "<option value='$ii'>".date('F', mktime(0, 0, 0, $ii, 10))."</option>";
                                        }
                                        ?>
                                                     </select>
                                                    <!--<input type="text" class="form-control" name="s_date" id="s_date" placeholder="Start Date" value="<?php echo $s_date;?>" autocomplete="off">-->
						</div>
						<div class="form-group">
                                                  <select name="yesrs" class="form-control"  >
                                         <option value="">Please Select Years</option>
                                        <?php
                                        for($ik=0;$ik<5;$ik++){
                                             $year=date('Y');
                                            $year=$year-$ik;
                                            echo "<option value='$year'>".$year."</option>";
                                        }
                                        ?>
                                    </select>
                            <!--<input type="text" class="form-control" name="e_date" id="e_date" placeholder="End Date" value="<?php echo $e_date; ?>" autocomplete="off">-->
						</div>
                        <div class="form-group">
                            <button class="btn blue" type="submit" name="submit" value="submit">Search</button>
                        </div>
						<div class="form-group" style="float:right;">
                          <button class="btn btn-info">Total Lead Reported: <?php echo $total; ?></button>
                        </div>
                      </form>
					  
					  
                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                      <div class="portlet box yellow" style="display:inline-block;">
                        <div class="portlet-title">
                          <div class="caption pull-left">
                            <i class="fa fa-bricks"></i>
                           Distributor Performance 
                          </div>
                        </div>
						<div class="portlet-body">
                                                    <div class="col-md-6">
                                                         <table class="table table-bordered table-hover" id="leveltable" style="width:100%; float:left;">
                              <thead>
                                <tr>
                                  <th colspan="2">Status Wise</th>
                                </tr>
                              </thead>
                              <tbody>
                            <?php             $qrytrans="select distinct status from lead_info where $cc_ser and company='".$_SESSION['company']."' order by status";
                                        $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
                                        while ($rowtrans = mysql_fetch_array($rstrans))
                                        {
                                                $qrytransv="select count(*) as status from lead_info where status='".$rowtrans['status']."' and $cc_ser and company='".$_SESSION['company']."'";
                                                $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
                                                $rowre = mysql_fetch_assoc($rstransv);

                                                echo '<tr><td>'.$rowtrans['status'].'</td>';
                                                echo '<td>'.$rowre['status'].'</td></tr>';

                                        }
								
								
							?>
                              </tbody>
                            </table>
							
							<table class="table table-bordered table-hover" id="leveltable" style="width:100%; float:left;">
                              <thead>
                                <tr>
                                  <th colspan="2">Lead Source Wise</th>
                                </tr>
                              </thead>
                              <tbody>
                            <?php
								$qrytrans="select distinct source from lead_info where $cc_ser and company='".$_SESSION['company']."' order by source";
								$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
								while ($rowtrans = mysql_fetch_array($rstrans))
								{
									$qrytransv="select count(*) as source from lead_info where source='".$rowtrans['source']."' and $cc_ser and company='".$_SESSION['company']."'";
									$rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
									$rowre = mysql_fetch_assoc($rstransv);
									
									echo '<tr><td>'.$rowtrans['source'].'</td>';
									echo '<td>'.$rowre['source'].'</td></tr>';
									
								}
								
								
							?>
                              </tbody>
                            </table>
               
                            <table class="table table-bordered table-hover" id="leveltable" style="width:100%">
                              <thead>
                                <tr>
                                  <th colspan="2">Category Wise</th>
                                </tr>
                              </thead>
                              <tbody>
                            <?php
								$qrytrans="select distinct product_s from lead_info where $cc_ser and company='".$_SESSION['company']."' order by product_s";
								$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
								while ($rowtrans = mysql_fetch_array($rstrans))
								{
									$qrytransv="select count(*) as product_s from lead_info where product_s='".$rowtrans['product_s']."' and $cc_ser and company='".$_SESSION['company']."'";
									$rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
									$rowre = mysql_fetch_assoc($rstransv);
									
									echo '<tr><td>'.$rowtrans['product_s'].'</td>';
									echo '<td>'.$rowre['product_s'].'</td></tr>';
								}
							?>
                              </tbody>
                            </table>
                                                    </div>
                                                    <div class="col-md-6">
                                                    <?php
                            $qry_currency = "select currency from company_info where company_id='".$_SESSION['company_id']."'";
                            $rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
                            $row_currency = mysql_fetch_assoc($rs_currency);
                            $currency = $row_currency['currency'];  
                                                    ?>
                                                    <div class="clearfix"></div>
                                                    <table class="table table-bordered table-hover" id="leveltable2" style="width:100%">
                              <thead>
                                <tr>
                                  <th>Lead Converter</th>
                                  <th>Converted Lead</th>
                                  <th>Amount (<?php echo $currency; ?>)</th>
                                  <th>Sales Target</th>
                                </tr>
                              </thead>
                              <tbody>
                            <?php 
                           
                            function get_sales_target($all_cus,$s_month,$s_year_date,$db)
                            {
                                $target_data="Target Not Set";
                                $query = "select * from emp_target where emp_id ='$all_cus' and month='$s_month' and Year='$s_year_date' and company_id='".$_SESSION['company_id']."'";
                                $rstrans_3 = mysql_query($query, $db) or die (mysql_error($db));
                                while ($row_2 = mysql_fetch_array($rstrans_3))
                                {
                                    $target_data = $row_2['target_amt'];
                                }
                                 return $target_data;;
                            }
                            function all_sales_amt($dis_id,$to_date,$from_date,$db)
                            {
                                 $toal_amt=0;
//                                  $all_cus = implode("','", $all_cus);
//                                $query = "select sum(total) as t_salesamt from sales where customer in ('$all_cus') and ";
                               $query = "select * from dis_invoice where dis_id ='".$dis_id."' and ";
                                  $query .= "(s_date between '".$to_date."' and '".$from_date."') and company_id='".$_SESSION['company_id']."'";
//                            echo     $cc_ser .= "(date between '".$s_date."' and '".$e_date."')";
                                $rstrans_3 = mysql_query($query, $db) or die (mysql_error($db));
                                while ($row_2 = mysql_fetch_array($rstrans_3))
                                {
                                    $all_c_inv[] = $row_2['id'];
                                }
//                                -------------------------------
                                 $all_inv = implode("','", $all_c_inv);
                                  $qrytrans1="select * from dis_invoice_trans where  dis_invoice_id in ('$all_inv')";
                                $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
                                $total_amt=$dis_amt=$tax_amt=$net_pay=0;
                                while ($rowtrans2 = mysql_fetch_array($rstrans1)) {
                                     $total_amt1 = $rowtrans2['quantity'] * $rowtrans2['rate'];
                                       $total_amt +=$total_amt1;
                                     $dis_amt1 = ($total_amt1*$rowtrans2['discount_percent'])/100;
                                      $dis_amt +=$dis_amt1;
                                      if($rowtrans2['gst_type'] == 'IGST')
                                      {
                                         $tax_amt +=$rowtrans2['igst_amt']; 
                                      }
                                      elseif($rowtrans2['gst_type']=='UTGST')
                                      {
                                        $tax_amt +=$rowtrans2['utgst_amt'];  
                                      }
                                      else{
                                        $rt=$rowtrans2['sgst_amt']+$rowtrans2['cgst_amt'];//$sgst_amt+$cgst_amt;  
                                        $tax_amt +=$rt;
                                      }
                        //              $tax_amt1 = ($total_amt1*$rowtrans2['tax_percent'])/100;
                        //              $tax_amt +=$tax_amt1;
                                      $net_pay += $total_amt+$tax_amt-$dis_amt;
                                  } 
//                                -------------------------------
//                                $toal_amt=0;
                                return $net_pay;
                            }
                            function get_all_cust($lead_ad,$db){
                                $all_cus = array();
                                $qrytrans="select * from customer where converter='".$lead_ad."' and company='".$_SESSION['company']."' order by source";
                                $rstrans_o = mysql_query($qrytrans, $db) or die (mysql_error($db));
                                while ($row_o = mysql_fetch_array($rstrans_o))
                                {
                                   $all_cus[] = $row_o['name'];
                                }
                                return $all_cus;
                            }
                            function get_user_id($assign_to,$db){
                                $qrytrans="select * from user where MD5(name)='".MD5($assign_to)."' and company='".$_SESSION['company']."'";
                                $rstrans_o = mysql_query($qrytrans, $db) or die (mysql_error($db));
                                while ($row_o = mysql_fetch_array($rstrans_o))
                                {
                                   $emp_id= $row_o['userid'];
                                }
                                return $emp_id;
                            }
//                            echo "<pre>";
//                            print_r($total_rec_data);
//                            echo "</pre>";
                            
//                            echo "<br>================<br>";
                            foreach($total_rec_data as $lead_adder_name)
                                {
//                                echo $lead_adder_name['assign_to'];
                                   $total_sales=0;
//                                   $all_cus = get_all_cust($lead_adder_name['assign_to'],$db);
//                                   if($all_cus){
////                                       echo $s_date;
////                                       echo $e_date;
//                                       $total_sales = all_sales_amt($all_cus,$s_date,$e_date,$db); 
//                                      
//                                   }
                                    $user_add_id=get_user_id($lead_adder_name['assign_to'],$db);
                                    $total_sales = all_sales_amt($user_add_id,$s_date,$e_date,$db); 
                                   
                                    $sales_target = get_sales_target($user_add_id,$month_name,$yesrs,$db); 
                                 echo "<tr>";
//                                 $total_sales = cal_customer_sales($lead_adder_name['email']);
                                 echo "<td>".$lead_adder_name['assign_to']."</td>";
//                                 echo "<td>".$lead_adder_name['lead_adder']."</td>";
                                 $qry_d="select count(*) as status from lead_info where status='Converted' and lead_adder = '".$lead_adder_name['lead_adder']."'  and $cc_ser2 and company='".$_SESSION['company']."'";
                                $rst_e = mysql_query($qry_d, $db) or die (mysql_error($db));
                                $row_cont = mysql_fetch_assoc($rst_e); 
                                 echo "<td>".$row_cont['status']."</td>";
                                 echo "<td>$total_sales</td>";
                                 echo "<td>$sales_target</td>";
                                 echo "</tr>";  
                               }
                            ?>
                              </tbody>
                            </table>
			   
						</div>
						</div>
						
                      </div>
                    </div>
                  </div>
				  
				  
                </div>
              </div>
              <div class="row">
                <div class="tab-content">
                </div>
              </div>
              <div class="row">
                <div class="tab-content">
                </div>
              </div>
            <!-- Important Note about page -->
        <div class="row">
        <div class="col-md-12">
		<div class="box box-default no-border-radius">
		<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title">User Guidelines:</h3>
		</div>
		<div class="box-body" >
		1.	It is too important for enterprise to have individual sales person performance to verify his/her productivity.
		<br>2.	Provides quick overview in the definite interval by date range based on requirement.
		</div>
		</div>
		</div>
		</div>
		<!-- /Important Note about page --> 
			</div>
          </section>
        <!--ends section here---->
      </div>
      
      
<!----------------------- End : Your page Content ----------------------->
  <!------------Customers Page Script ------------>
<?php include_once("footer.php");
}
?>

 
 
 
 
 
 
 
 
 
 
 
 