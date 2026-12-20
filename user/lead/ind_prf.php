<?php
include_once('chklogin.php');
if ($val==1)
    {
		visited($_SERVER['REMOTE_ADDR'], 'Visited:Individual performance page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//============================Close===============================// 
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

$cc_ser .= "(date between '".$s_date."' and '".$e_date."')";
$cc_ser2 .= "(converted_date between '".$s_date."' and '".$e_date."')";
		
		// start query for employee name
		$qry_emp="select sno, name from user  where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
		$rs_emp = mysql_query($qry_emp);
		$row_emp=mysql_fetch_array($rs_emp);
		$emp_name=$row_emp['name'];
		// end query for employee name
		
		//start total lead
		 $qry_total="select * from lead_info where lead_adder = '".$row_emp['name']."' and (date between '".$s_date."' and '".$e_date."') and company='".$_SESSION['company']."'";
		 $rs_total=mysql_query($qry_total);
		 $total=mysql_num_rows($rs_total);
		//end total lead
 ?>
 <?php
                            $qry_currency = "select currency from company_info where company_id='".$_SESSION['company_id']."'";
                            $rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
                            $row_currency = mysql_fetch_assoc($rs_currency);
                            $currency = $row_currency['currency'];  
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
            
           <?php
                if($_SESSION['product_type']=='ERP'){
     ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
				<li><a href="index.php">Marketing & Sales</a></li>
                                <li><a href="lead_add.php?p=1">Add New Lead</a></li>
                                <li><a href="lead.php?p=1">Manage All Leads</a></li>
                                <li><a href="track_followup.php?p=1">Pending Followup</a></li>
                                <li><a href="quotation_list.php?p=1">Manage Quotation</a></li>
                                <li><a href="lead_assign.php">Lead Distribution</a></li>
                                 <li class="active">My Performance</li>
                                     <?php
}else{
    ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="lead_add.php?p=1">Add New Lead</a></li>
                <li><a href="lead.php?p=1">Manage All Leads</a></li>
                <li><a href="track_followup.php?p=1">Pending Followup</a></li>
                <li><a href="lead_assign.php?p=1">Lead Distribution</a></li>
                <li><a href="quotation_list.php?p=1">Manage Quotation</a></li>
                <li class="active">My Performance</li>
                    
                    <?php
}
?>  
          </ol>
        </section>
        <section class="content-header">
          <h1>My Performance</h1>
        </section>
        <section class="tab-info">
            <div class="container-fluid">
              <div class="row">
                <div class="tab-content">
                  <div id="lead" class="tab-pane fade  in active ">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                      <form class="form-inline" method="get" action="ind_prf.php">
                        <div class="form-group">
                            <select name="month_name" class="form-control"  >
                                         <option value="">Please Select Month Name</option>
                                        <?php
                                        for($ii=1;$ii<13;$ii++){
                                            echo "<option value='$ii'>".date('F', mktime(0, 0, 0, $ii, 10))."</option>";
                                        }
                                        ?>
                                                     </select>
<!--                            <input type="text" class="form-control" name="s_date" id="s_date" placeholder="Start Date" autocomplete="off">-->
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
                            <!--<input type="text" class="form-control" name="e_date" id="e_date" placeholder="End Date" value="<?php echo date('d-m-Y'); ?>" autocomplete="off">-->
						</div>
                        <div class="form-group">
                          <button class="btn blue" type="submit" >Submit</button>
                        </div>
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
//                                                    print_r();
                                 $sales_target = get_sales_target($_SESSION['user_sno'],$month_name,$yesrs,$db); 
                                        ?>	
						
						<div class="form-group" style="float:right;">
                          <button class="btn btn-info">Total Lead Reported: <?php echo $total; ?></button>
                        </div>&nbsp;&nbsp;
                          <div class="form-group" style="float:right;margin-right: 10px;">
                                                    <?php
                       
                                                    //                            =========================
                            function all_sales_amt($all_cus,$to_date,$from_date,$db)
                            {
                                 $toal_amt=0;
                                  $all_cus = implode("','", $all_cus);
                                $query = "select sum(total) as t_salesamt from sales where customer in ('$all_cus') and ";
                                 $query .= "(p_date between '".$to_date."' and '".$from_date."') and company='".$_SESSION['company']."'";
//                                $cc_ser .= "(date between '".$s_date."' and '".$e_date."')";
                                $rstrans_3 = mysql_query($query, $db) or die (mysql_error($db));
                                while ($row_2 = mysql_fetch_array($rstrans_3))
                                {
                                    $toal_amt = $row_2['t_salesamt'];
                                }
//                                $toal_amt=0;
                                return $toal_amt;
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
                            $total_sales=0;
                                   $all_cus = get_all_cust($row_emp['name'],$db);
                                   if($all_cus){
                                       $total_sales = all_sales_amt($all_cus,$s_date,$e_date,$db); 
                                   }
//                                   echo "KKR===".$total_sales;
//                            =========================
                                                    
                                                    ?>
                          <button class="btn btn-info">Total Sales (<?php echo $currency;?>): <?php echo $total_sales; ?></button>
                        </div>&nbsp;&nbsp;
                        <div class="form-group" style="float:right;margin-right: 10px;">
                          <button class="btn btn-info">Sales Target: <?php echo $sales_target; ?></button>
                        </div>
                      </form>
					  
					  
                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                      <div class="portlet box yellow" style="display:inline-block;">
                        <div class="portlet-title">
                          <div class="caption pull-left">
                            <i class="fa fa-bricks"></i>
                           My Performance 
                          </div>
                        </div>
						<div class="portlet-body">





<?php


function all_sales_amt1($all_cus,$to_date,$from_date,$db){
  $toal_amt=0;
  $all_cus = implode("','", $all_cus);
  $query = "select sum(amt) as t_salesamt from sales where customer in ('$all_cus') and s_cancel != 'cancel' and ";
   $query .= "(p_date between '".$to_date."' and '".$from_date."') and company='".$_SESSION['company']."'";
  //$cc_ser .= "(date between '".$s_date."' and '".$e_date."')";
  // echo $query;
  $rstrans_3 = mysql_query($query, $db) or die (mysql_error($db));
  while ($row_2 = mysql_fetch_array($rstrans_3)){
    $toal_amt = $row_2['t_salesamt'];
  }
  //$toal_amt=0;
  if($toal_amt){
    return $toal_amt;
  }
  return 0;
}

function get_all_cust1($lead_ad,$db){
  $all_cus = array();
   $qrytrans="select * from customer where converter='".$lead_ad."' and company='".$_SESSION['company']."' order by source";
  // echo $qrytrans;
  $rstrans_o = mysql_query($qrytrans, $db) or die (mysql_error($db));
  while ($row_o = mysql_fetch_array($rstrans_o)){
      $all_cus[] = $row_o['name'];
  }
  return $all_cus;
}

?>

<?php
$LeadConverter1 = 0; $LeadConverter2 = 0; $LeadConverter3 = 0; $LeadConverter4 = 0; $LeadConverter5 = 0; $LeadConverter6 = 0; $LeadConverter7 = 0; $LeadConverter8 = 0;

?>


            <div class="clearfix"></div>
              <table class="table table-bordered table-hover sales_person" id="leveltable2" style="width:100%; display: <?php if(!empty($_GET['target'])){ if($_GET['target'] == '1'){ echo "block;"; } else { echo "none;"; }  } ?>;">
                  <thead>
                    <tr>
                      <th>Lead Converter</th>
                      <th>Lead Target(Reported)</th>
                      <th>Lead Reported(Actual)</th>
                      <th>Lead Target(Converted)</th>
                      <th>Lead Converted(Actual)</th>
                      <th>Set Conversion Ratio</th>
                      <th>Conversion Ratio(Actual)</th>
                      <th>Achieved Target(<?php echo $currency; ?>)</th>
                      <th>Sales Target(<?php echo $currency; ?>)</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php

// ===========================
    // ===== Find User as manager and get all users name under this
    //============================
   

    $userid = "'" . $row_emp['sno'] . "'";
    
    $qryuser = "select sno, name from user where manager='" . $row_emp['name'] . "' and company='" . $_SESSION['company'] . "'";
    $rsuser = mysql_query($qryuser) or die(mysql_error($db));
    while ($rowuser = mysql_fetch_array($rsuser)) {
        $i = 1;
        $userid .= ',' . "'" . $rowuser['sno'] . "'";
        if ($i = 1) {
            $manager2 = "'" . $rowuser['name'] . "'";
        } else {
            $manager2 .= ',' . "'" . $rowuser['name'] . "'";
        }
        $i++;
    }

    if (isset($manager2)) {
        $qryuser1 = "select sno, name from user where manager IN (" . $manager2 . ") and company='" . $_SESSION['company'] . "'";
        //echo $qryuser1;
        $rsuser1 = mysql_query($qryuser1) or die(mysql_error($db));
        while ($rowuser1 = mysql_fetch_array($rsuser1)) {
            $userid .= ',' . "'" . $rowuser1['sno'] . "'";
        }
    }

    // ===========================
    // ===== Find User as manager and get all users name under this
    //============================


$sql1 = "SELECT * FROM emp_target where target_type='1' AND company_id = '".$_SESSION['company_id']."' AND emp_id IN (".$userid.")";
if(!empty($_GET['employee'])){
  $sql1 = $sql1 . " and emp_id = '".$_GET['employee']."'";  
}
if(!empty($_GET['month_name'])){ 
  $sql1 = $sql1 . " and month = '".$_GET['month_name']."'";  
} else {
  $sql1 = $sql1 . " and month = '".date('m')."'"; 
}
if(!empty($_GET['years'])){ 
  $sql1 = $sql1 . " and Year = '".$_GET['years']."'";  
} else {
  $sql1 = $sql1 . " and Year = '".date('Y')."'"; 
}
$sqlPS = mysql_query($sql1);
while($row = mysql_fetch_array($sqlPS)){
?>
                  <tr>
                    <td><?php 
    $qry_emp="select sno, name, userid from user where sno='".$row['emp_id']."' and company_id='".$_SESSION['company_id']."' and user_status='Active'";
    $rs_emp = mysql_query($qry_emp,$db);
    $row_emp1=mysql_fetch_array($rs_emp);
    echo $row_emp1['name']."-(".$row_emp1['userid'].")";
    $sevce = $row_emp1['name'];
    $sevce_id = $row_emp1['userid'];

  
                    ?></td>
                    <td><?php echo $row['l_trg_report'];
                    $LeadConverter1 += $row['l_trg_report'];
                    ?></td>
                    <td><?php 
  $qry_emp="select count(sno) as sno from lead_info where lead_adder = '".$sevce."'  and $cc_ser and company='".$_SESSION['company']."'";
    $rs_emp = mysql_query($qry_emp,$db);
    $row_emp1=mysql_fetch_array($rs_emp);
    echo $conv_act = $row_emp1['sno'];
    $LeadConverter2 += $row_emp1['sno'];
                    ?>
                    </td>
                    <td><?php echo $row['l_trg_convert'];
                    $LeadConverter3 += $row['l_trg_convert'];
                    ?></td>
                    <td><?php
      //$qry_emp="select count(sno) as status from lead_info where status='Converted' and assign_to = '".$sevce."'  and $cc_ser2 and company='".$_SESSION['company']."'";
      $qry_emp="select count(sno) as status from lead_info where status='Payment Received' and assign_to = '".$sevce."'  and $cc_ser2 and company='".$_SESSION['company']."'";
    $rs_emp = mysql_query($qry_emp,$db);
    $row_emp1=mysql_fetch_array($rs_emp);
    echo $satusCount = $row_emp1['status'];
    $LeadConverter4 += $row_emp1['status'];
                    ?></td>
                    <td><?php echo $row['s_conv_ratio'];
                    ?>%</td>
                    <td>
                    <?php 
                      $convRatio = ($satusCount/$conv_act)*100;
                      echo round($convRatio);
                    ?>%
                    </td>
                    <td>
                      <?php 
  $total_sales1=0;
  $all_cus1 = get_all_cust1($sevce_id,$db);
  if($all_cus1){
    $total_sales1 = all_sales_amt1($all_cus1,$s_date,$e_date,$db); 
  }
  echo $total_sales1;
  $LeadConverter7 += $total_sales1;


                      ?>
                    </td>
                    <td><?=$row['target_amt'];
                    $LeadConverter8 += $row['target_amt'];?></td> 
                  </tr>
<?php } ?>
                  <tr>
                    <td><b>Total</b></td>
                    <td><b><?=$LeadConverter1;?></b></td>
                    <td><b><?=$LeadConverter2;?></b></td>
                    <td><b><?=$LeadConverter3;?></b></td>
                    <td><b><?=$LeadConverter4;?></b></td>
                    <td><b><?=$LeadConverter5;?></b></td>
                    <td><b><?=$LeadConverter6;?></b></td>
                    <td><b><?=$LeadConverter7;?></b></td>
                    <td><b><?=$LeadConverter8;?></b></td>
                    </tr>
                  </tbody>
                </table>
            <!------ Lead Convertor Table #END ------>






<section class="content-header">
  <h1>Lead Reported Summary</h1>
</section>


                          <table class="table table-bordered table-hover" id="leveltable" style="width:25%; float:left;">
                              <thead>
                                <tr>
                                  <th colspan="2">Status Wise</th>
                                </tr>
                              </thead>
                              <tbody>
                            <?php
								$qrytrans="select distinct status from lead_info where lead_adder='".$row_emp['name']."' and (date between '".$s_date."' and '".$e_date."') and company='".$_SESSION['company']."' order by status";
								$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
								while ($rowtrans = mysql_fetch_array($rstrans))
								{
									$qrytransv="select count(*) as status from lead_info where status='".$rowtrans['status']."' and lead_adder='".$row_emp['name']."' and (date between '".$s_date."' and '".$e_date."') and company='".$_SESSION['company']."'";
									$rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
									$rowre = mysql_fetch_assoc($rstransv);
									
									echo '<tr><td>'.$rowtrans['status'].'</td>';
									echo '<td>'.$rowre['status'].'</td></tr>';
									
								}
								
								
							?>
                              </tbody>
                            </table>
							
							<table class="table table-bordered table-hover" id="leveltable" style="width:25%; float:left;">
                              <thead>
                                <tr>
                                  <th colspan="2">Lead Source Wise</th>
                                </tr>
                              </thead>
                              <tbody>
                            <?php

								$qrytrans="select distinct source from lead_info where lead_adder='".$row_emp['name']."' and (date between '".$s_date."' and '".$e_date."') and company='".$_SESSION['company']."' order by source";
								$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
								while ($rowtrans = mysql_fetch_array($rstrans))
								{
									$qrytransv="select count(*) as source from lead_info where source='".$rowtrans['source']."' and lead_adder='".$row_emp['name']."' and (date between '".$s_date."' and '".$e_date."') and company='".$_SESSION['company']."'";
									$rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
									$rowre = mysql_fetch_assoc($rstransv);
									
									echo '<tr><td>'.$rowtrans['source'].'</td>';
									echo '<td>'.$rowre['source'].'</td></tr>';
									
								}
								
								
							?>
                              </tbody>
                            </table>
               
						<table class="table table-bordered table-hover" id="leveltable" style="width:25%; float: left;">
                              <thead>
                                <tr>
                                  <th colspan="2">Category Wise</th>
                                </tr>
                              </thead>
                              <tbody>
                            <?php
								$qrytrans="select distinct product_s from lead_info where lead_adder='".$row_emp['name']."' and (date between '".$s_date."' and '".$e_date."') and company='".$_SESSION['company']."' order by product_s";
								$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
								while ($rowtrans = mysql_fetch_array($rstrans))
								{
									$qrytransv="select count(*) as product_s from lead_info where product_s='".$rowtrans['product_s']."' and lead_adder='".$row_emp['name']."' and (date between '".$s_date."' and '".$e_date."') and company='".$_SESSION['company']."'";
									$rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
									$rowre = mysql_fetch_assoc($rstransv);
									
									echo '<tr><td>'.$rowtrans['product_s'].'</td>';
									echo '<td>'.$rowre['product_s'].'</td></tr>';
									
								}
								
								
							?>
                              </tbody>
                            </table>
                      <table class="table table-bordered table-hover" id="leveltable" style="width:25%">
                              <thead>
                                <tr>
                                  <th colspan="2">Product Wise</th>
                                </tr>
                              </thead>
                              <tbody>
                            <?php
                $qrytrans="select distinct product from lead_info where lead_adder='".$row_emp['name']."' and (date between '".$s_date."' and '".$e_date."') and company='".$_SESSION['company']."' order by product";
                $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
                while ($rowtrans = mysql_fetch_array($rstrans))
                {
                  $qrytransv="select count(*) as product from lead_info where product='".$rowtrans['product']."' and lead_adder='".$row_emp['name']."' and (date between '".$s_date."' and '".$e_date."') and company='".$_SESSION['company']."'";
                  $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
                  $rowre = mysql_fetch_assoc($rstransv);
                  
                  echo '<tr><td>'.$rowtrans['product'].'</td>';
                  echo '<td>'.$rowre['product'].'</td></tr>';
                  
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
		1.	It�s too important for enterprise to have individual sales person performance to verify his/her productivity.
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

 
 
 
 
 
 
 
 
 
 
 
 