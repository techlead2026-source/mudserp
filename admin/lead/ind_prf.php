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

    if(isset($_GET['s_date'])){
      $start_date = date('d',strtotime($_GET['s_date']));
    } else {
      $start_date="01";
    }
    if($_GET['e_date'] !=''){
      $end_date = date('d',strtotime($_GET['e_date']));
    } else{
      if(!empty($_GET['years'])){
        $getYear1 = $_GET['years'];
      } else {
        $getYear1 = date('Y');
      }
      if(!empty($_GET['month_name'])){
        $getMonth1 = $_GET['month_name'];
      } else {
        $getMonth1 = date('m');
      }
      $s_date123 = $getYear1."-".$getMonth1."-01";
      $end_date= date("t", strtotime($s_date123));
    }

    $curDateMonth="";
    if( !empty($_GET['month_name'])){
      if(!empty($_GET['years'])){
        $getYear = $_GET['years'];
      } else {
        $getYear = date('Y');
      }
      $search_start_date = date($getYear.'-'.$_GET['month_name'].'-'.$start_date);
      $search_end_date = date($getYear.'-'.$_GET['month_name'].'-'.$end_date);
      $curDateMonth=" and (date BETWEEN '".$search_start_date."' AND '".$search_end_date."')";
      $curDateMonth1=" and (p_date BETWEEN '".$search_start_date."' AND '".$search_end_date."')";
    }

    // Shree My Functions Start Here ======*/
    function getLead_Target_Reported($emp_id, $month, $year){
      $sql = "SELECT l_trg_report from emp_target where emp_id = '{$emp_id}' AND company_id = '{$_SESSION['company_id']}'";
      if( !empty($month)){
        $sql = $sql . " AND month = {$month}";
      }
      if( !empty($year)){
        $sql = $sql . " AND Year = {$year}";
      }
      $sql_run = mysql_query($sql);
      while($row= mysql_fetch_array($sql_run)){
         $l_trg_report = $row['l_trg_report'];
      }

      return $l_trg_report;
    }

    function getLead_Target_Converted($emp_id, $month, $year){
      $sql = "SELECT l_trg_convert from emp_target where emp_id = '{$emp_id}' AND company_id = '{$_SESSION['company_id']}'";
      if( !empty($month)){
        $sql = $sql . " AND month = {$month}";
      }
      if( !empty($year)){
        $sql = $sql . " AND Year = {$year}";
      }
      $sql_run = mysql_query($sql);
      while($row= mysql_fetch_array($sql_run)){
         $l_trg_convert = $row['l_trg_convert'];
      }

      return $l_trg_convert;
    }
    function getS_conv_ratio($emp_id, $month, $year){
      $sql = "SELECT s_conv_ratio from emp_target where emp_id = '{$emp_id}' AND company_id = '{$_SESSION['company_id']}'";
      if( !empty($month)){
        $sql = $sql . " AND month = {$month}";
      }
      if( !empty($year)){
        $sql = $sql . " AND Year = {$year}";
      }
      $sql_run = mysql_query($sql);
      while($row= mysql_fetch_array($sql_run)){
         $s_conv_ratio = $row['s_conv_ratio'];
      }

      return $s_conv_ratio;
    }

    function getLeadReportedActual($name,$cc_ser){
      $sql = "SELECT count(sno) as sno from lead_info where lead_adder = '".$name."'  and $cc_ser and company='".$_SESSION['company']."'";
      
      $sql_run = mysql_query($sql);
      while($row= mysql_fetch_array($sql_run)){
         $sno = $row['sno'];
      }
      return $sno;
    }


    function startsWith ($string, $startString) { 
        $len = strlen($startString); 
        return (substr($string, 0, $len) === $startString); 
    }

    // Shree My Functions #END Here ======*/
		
		// start query for employee list
		$qry_emp="select name,userid from user  where (level='user' or level='admin_right') and company='".$_SESSION['company']."' order by name";
		$rs_emp = mysql_query($qry_emp);
		$emp='';
		while($row_emp= mysql_fetch_array($rs_emp))
		{
		  $emp .="<option value='".$row_emp['name']."'>".$row_emp['name']."(".$row_emp['userid'].")</option>"; 
		}
		// end query for employee list
		 
                $cc_ser='';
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
                            $cc_emp='';
                            $employee =$_REQUEST['employee']; 
                             if($employee !='')
                             {
                                $cc_ser .= "lead_adder = '".$employee."' and";
                                $cc_emp .= "name = '".$employee."' and";
                             }
                             $cc_ser .= "(date between '".$s_date."' and '".$e_date."')";
                        }
                        else{
                             $s_date= date('Y-m')."-01";
                            $e_date= date('Y-m-d'); 
//                           $s_date= date('Y-m')."-01";
//                            $e_date = date('Y-m-d');
                           $cc_ser .= "(date between '".$s_date."' and '".$e_date."')";
                        }
		 $cc_ser2 .= "(converted_date between '".$s_date."' and '".$e_date."')";
		//start total lead

                  $qry_emp ='select * from user where '.$cc_emp.' company="'.$_SESSION['company'].'" and user_status="active"';

                 $emp_total=mysql_query($qry_emp);
                 while ($emp_row = mysql_fetch_array($emp_total))
                {
                      $total_rec_data[] = $emp_row;
                }
		//start total lead
                $qry_total="select * from lead_info where $cc_ser and company='".$_SESSION['company']."'";
		$qry_total_1="select * from lead_info where $cc_ser and company='".$_SESSION['company']."' ";
		$qry_total1="select * from lead_info where $cc_ser and company='".$_SESSION['company']."' group by lead_adder";
		 $rs_total=mysql_query($qry_total1);
//                 $total=mysql_num_rows($rs_total);
		 $rs_total_2=mysql_query($qry_total_1);
                 $total=mysql_num_rows($rs_total_2);
                  while ($rowtrans = mysql_fetch_array($rs_total))
                    {
//                      $total_rec_data[] = $rowtrans;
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
            <li class="active">Monthly Sales Performance</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Monthly Sales Performance</h1>
          <ul class="nav navbar-nav navbar-right">
            <!--
              <li><button class="dow-btn" style="width: 220px;">Total Lead Reported: <?php echo $total; ?></button> &nbsp;&nbsp;</li>
            -->
              <li class=""> 
                  <form role="form" method="get" action="export_ind_prf.php" style="float:right; margin-right:10px;">
                      <input type="hidden" name="target" value="<?php echo $_GET['target']; ?>">
                      <input type="hidden" name="employee" value="<?php echo $_GET['employee']; ?>">
                      <input type="hidden" name="month_name" value="<?php echo $_GET['month_name']; ?>">
                      <input type="hidden" name="years" id="e_date1" value="<?php echo $_GET['years']; ?>">
                      <button type="submit" name="export" class="dow-btn"  value="Export CDR"><i class="fa fa-download"></i></button>
                  </form>
              </li>
          </ul>
        </section>
        <section class="tab-info">
            <div class="container-fluid">
              <div class="row">
                <div class="tab-content">
                  <div id="lead" class="tab-pane fade  in active ">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                      <form class="form-inline" method="get" action="ind_prf.php">
                        <!--
                        <div class="form-group">
                            <select class="form-control" name="employee" style="padding:3px;min-width:250px;">
								<option value="">Select Employee</option>
								<?php echo $emp; ?>
                            </select>
							<span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  left: 188px; top: 5px;" id="span_leadlevel"> Required !</span><! ---Alredy exists  ! - - >
                        </div>

                        -->
            <div class="form-group">
                <select class="form-control" name="target" style="width:180px;" onchange="changeTargetType1(this.value)">
                      <option value="">Please Select Type</option> 
                      <option value="1">Sales Person</option>
                      <option value="2">Product/Service</option>
                      <option value="3">Product Category</option>
                      <option value="4">Lead Source</option>
                </select>
            </div>
            <div class="form-group" id="t_type">
                <select name="employee" id="type2" class="form-control select2" style="width: 200px;">
                  <option value="">Please Select</option>
                </select>
            </div>

            <div class="form-group">
                  <select name="yesrs" class="form-control" id="yesrs" onchange="fillDate()" >
                                         <option value="">Please Select Years</option>
                                        <?php
                                        for($ik=0;$ik<5;$ik++){
                                             $year=date('Y');
                                            $year=$year-$ik;
                                            echo "<option value='$year'>".$year."</option>";
                                        }
                                        ?>
                                    </select>
            </div>

						<div class="form-group">
                <select name="month_name" id="month_name" onchange="fillDate()" class="form-control"  >
                  <option value="">Please Select Month Name</option>
                                        <?php
                                        for($ii=1;$ii<13;$ii++){
                                            echo "<option value='$ii'>".date('F', mktime(0, 0, 0, $ii, 10))."</option>";
                                        }
                                        ?>
                                                     </select>
						</div>
						
            <div class="form-group">
              <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date">
            </div>
            <div class="form-group">
              <input type="text" name="e_date" class="form-control" id="e_date"  placeholder="Select End Date">
            </div>
                        <div class="form-group">
                            <button class="btn blue" type="submit" name="submit" value="submit">Search</button>
                        </div>
                      </form>
					  
					  
                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                      <div class="portlet box yellow" style="display:inline-block;">
                        <div class="portlet-title">
                          <div class="caption pull-left">
                            <i class="fa fa-bricks"></i>
                           Monthly Sales Performance 
                          </div>
                        </div>
						<div class="portlet-body">
                        
                      <div class="col-md-12" style="max-width: 100%; overflow: auto;">
                      <?php
                            $qry_currency = "select currency from company_info where company_id='".$_SESSION['company_id']."'";
                            $rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
                            $row_currency = mysql_fetch_assoc($rs_currency);
                            $currency = $row_currency['currency'];  
                      ?>
                      <div class="clearfix"></div>
                      <!--------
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
                            function all_sales_amt($all_cus,$to_date,$from_date,$db)
                            {
                                 $toal_amt=0;
                                  $all_cus = implode("','", $all_cus);
                                $query = "select sum(amt) as t_salesamt from sales where customer in ('$all_cus') and ";
                                  $query .= "(p_date between '".$to_date."' and '".$from_date."') and company='".$_SESSION['company']."'";
//                                $cc_ser .= "(date between '".$s_date."' and '".$e_date."')";
                                 // echo $query;
                                $rstrans_3 = mysql_query($query, $db) or die (mysql_error($db));
                                while ($row_2 = mysql_fetch_array($rstrans_3))
                                {
                                    $toal_amt = $row_2['t_salesamt'];
                                }
//                                $toal_amt=0;
                                if($toal_amt){
                                    return $toal_amt;
                                }
                                return 0;
                            }
                            function get_all_cust($lead_ad,$db){
                                $all_cus = array();
                                 $qrytrans="select * from customer where converter='".$lead_ad."' and company='".$_SESSION['company']."' order by source";
                                // echo $qrytrans;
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
                                   $emp_id= $row_o['sno'];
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
                                   $all_cus = get_all_cust($lead_adder_name['userid'],$db);
                                   if($all_cus){
//                                       echo $s_date;
//                                       echo $e_date;
                                    //print_r( $all_cus );
                                       $total_sales = all_sales_amt($all_cus,$s_date,$e_date,$db); 
                                      
                                   }
                                    $user_add_id=get_user_id($lead_adder_name['name'],$db);
                                    $sales_target = get_sales_target($user_add_id,$month_name,$yesrs,$db);
                       // print_r($total_sales); 
                                 echo "<tr>";
                               // $total_sales = cal_customer_sales($lead_adder_name['email']);
                                 echo "<td>".$lead_adder_name['name']."</td>"; ?>
                                 <td><?php echo getLead_Target_Converted($user_add_id, $_GET['month_name'], $_GET['years']);?></td>
                                 <td><?php echo getLeadReportedActual($lead_adder_name['name'],$cc_ser);?></td>
                                 <td><?php echo getLead_Target_Reported($user_add_id, $_GET['month_name'], $_GET['years']);?></td>
                                 <?php 
//                                 echo "<td>".$lead_adder_name['lead_adder']."</td>";
                                // $qry_d="select count(*) as status from lead_info where status='Converted' and lead_adder = '".$lead_adder_name['name']."'  and $cc_ser2 and company='".$_SESSION['company']."'";
                                 $qry_d="select count(*) as status from lead_info where status='Payment Received' and lead_adder = '".$lead_adder_name['name']."'  and $cc_ser2 and company='".$_SESSION['company']."'";
                                $rst_e = mysql_query($qry_d, $db) or die (mysql_error($db));
                                $row_cont = mysql_fetch_assoc($rst_e); 
                                $satusCount = $row_cont['status'];
                                 echo "<td>".$satusCount."</td>";
                                 ?> 

                                 <td><?php echo getS_conv_ratio($user_add_id, $_GET['month_name'], $_GET['years']);?>%</td>
                                 <td>
                                  <?php 
                                    echo $convRatio = ($satusCount/getLeadReportedActual($lead_adder_name['name'],$cc_ser))*100;

                                  ?>%
                                 </td>

                                 <td><?=$total_sales;?>
                                   <?php
                                  // print_r($all_cus);
                                   ?>
                                 </td>

                                 <?php
                                 echo "<td>".$sales_target."</td>";
                                 echo "</tr>";  
                               }
                            ?>
                              </tbody>
                            </table>
---------->


                            <!---- Lead Convertor Table =-------->


<?php


function all_sales_amt1($all_cus,$to_date,$from_date, $curDateMonth, $db){
  $toal_amt=0;
  $all_cus = implode("','", $all_cus);
  $query = "select sum(amt) as t_salesamt from sales where customer in ('$all_cus') and s_cancel != 'cancel' and ";
  $query .= "(p_date between '".$to_date."' and '".$from_date."') and company='".$_SESSION['company']."' $curDateMonth ";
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

function all_po_amt1($all_cus,$to_date,$from_date, $curDateMonth, $db){
  $toal_amt=0;
  $all_cus = implode("','", $all_cus);
  $query = "select sum(amt) as t_salesamt from po_sales where customer in ('$all_cus') and ";
  $query .= "(p_date between '".$to_date."' and '".$from_date."') and company='".$_SESSION['company']."' $curDateMonth ";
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
$LeadConverter1 = 0; $LeadConverter2 = 0; $LeadConverter3 = 0; $LeadConverter4 = 0; $LeadConverter5 = 0; $LeadConverter6 = 0; $LeadConverter7 = 0; $LeadConverter71=0; $LeadConverter8 = 0;

$ProdService1 = 0; $ProdService2 = 0; $ProdService3 = 0; $ProdService4 = 0; $ProdService5 = 0; $ProdService6 = 0; $ProdService7 = 0; $ProdService71 = 0; $ProdService8 = 0;

$ProdCategory1 = 0; $ProdCategory2 = 0; $ProdCategory3 = 0; $ProdCategory4 = 0; $ProdCategory5 = 0; $ProdCategory6 = 0; $ProdCategory7 = 0; $ProdCategory71 = 0; $ProdCategory8 = 0;

$LeadSource1 = 0; $LeadSource2 = 0; $LeadSource3 = 0; $LeadSource4 = 0; $LeadSource5 = 0; $LeadSource6 = 0; $LeadSource7 = 0; $LeadSource71 = 0; $LeadSource8 = 0;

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
                      <th>PO(<?php echo $currency; ?>)</th>
                      <th>Sales Target(<?php echo $currency; ?>)</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
$sql1 = "SELECT * FROM emp_target where target_type='1' AND company_id = '".$_SESSION['company_id']."'";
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
    $qry_emp="select sno, name,display_username,userid from user where sno='".$row['emp_id']."' and company_id='".$_SESSION['company_id']."' and user_status='Active'";
    $rs_emp = mysql_query($qry_emp,$db);
    $row_emp=mysql_fetch_array($rs_emp);
    echo $row_emp['display_username']."-(".$row_emp['userid'].")";
    $sevce = $row_emp['name'];
    $sevce_id = $row_emp['userid'];

                    ?></td>
                    <td>
                      <?php 
                        echo $row['l_trg_report'];
                        $LeadConverter1 += $row['l_trg_report'];
                      ?>
                      </td>
                    <td><?php 
    $qry_emp="select count(sno) as sno from lead_info where lead_adder = '".$sevce."'  and $cc_ser and company='".$_SESSION['company']."' $curDateMonth";
    $rs_emp = mysql_query($qry_emp,$db);
    $row_emp=mysql_fetch_array($rs_emp);
    echo $conv_act = $row_emp['sno'];
    $LeadConverter2 += $row_emp['sno'];
                    ?>
                    </td>
                    <td><?php echo $row['l_trg_convert'];
                    $LeadConverter3 += $row['l_trg_convert'];
                    ?></td>
                    <td><?php
      //$qry_emp="select count(sno) as status from lead_info where status='Converted' and assign_to = '".$sevce."'  and $cc_ser2 and company='".$_SESSION['company']."' $curDateMonth";
      $qry_emp="select count(sno) as status from lead_info where status='Payment Received' and assign_to = '".$sevce."'  and $cc_ser2 and company='".$_SESSION['company']."' $curDateMonth";
    $rs_emp = mysql_query($qry_emp,$db);
    $row_emp=mysql_fetch_array($rs_emp);
    echo $satusCount = $row_emp['status'];
    $LeadConverter4 += $row_emp['status'];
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
    $total_sales1 = all_sales_amt1($all_cus1,$s_date,$e_date, $curDateMonth1, $db); 
  }
  echo $total_sales1;
  $LeadConverter7 += $total_sales1;


                      ?>
                    </td>
                    <td>
                      <?php 
  $total_po1=0;
  $all_cus1 = get_all_cust1($sevce_id,$db);
  if($all_cus1){
    $total_po1 = all_po_amt1($all_cus1,$s_date,$e_date, $curDateMonth1, $db); 
  }
  echo $total_po1;
  $LeadConverter71 += $total_po1;


                      ?>
                    </td>
                    <td><?=$row['target_amt'];
                    $LeadConverter8 += $row['target_amt'];
                    ?></td> 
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
                    <td><b><?=$LeadConverter71;?></b></td>
                    <td><b><?=$LeadConverter8;?></b></td>
                    </tr>
                  </tbody>
                </table>
            <!------ Lead Convertor Table #END ------>




                            <!---- Service Product Table =-------->

            <div class="clearfix"></div>
              <table class="table table-bordered table-hover product_service" id="leveltable2" style="width:100%; display: <?php if(!empty($_GET['target'])){ if($_GET['target'] == '2'){ echo "block;"; } else { echo "none;"; }  } ?>;">
                  <thead>
                    <tr>
                      <th>Product/Service</th>
                      <th>Lead Target(Reported)</th>
                      <th>Lead Reported(Actual)</th>
                      <th>Lead Target(Converted)</th>
                      <th>Lead Converted(Actual)</th>
                      <th>Set Conversion Ratio</th>
                      <th>Conversion Ratio(Actual)</th>
                      <th>Achieved Target(<?php echo $currency; ?>)</th>
                      <th>PO(<?php echo $currency; ?>)</th>
                      <th>Sales Target(<?php echo $currency; ?>)</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
$sql1 = "SELECT * FROM emp_target where target_type='2' AND company_id = '".$_SESSION['company_id']."'";
if(!empty($_GET['employee'])){ 
  if(startsWith($_GET['employee'],"P")){
    $emp_list = substr($_GET['employee'], 2);
  } else if( startsWith($_GET['employee'], 'S') ){
    $emp_list = substr($_GET['employee'], 2);
  }
  $sql1 = $sql1 . " and emp_id = '".$emp_list."'";  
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
if($row['emp_type'] == 's'){
    $qry_emp="select sno, service from services  where sno='".$row['emp_id']."' and company='".$_SESSION['company']."'";
    $rs_emp = mysql_query($qry_emp,$db);
    $row_emp=mysql_fetch_array($rs_emp);
    echo $row_emp['service']." (S)";
    $sevce = $row_emp['service'];
} else {
    $qry_emp="select sno, product from products  where sno='".$row['emp_id']."' and company='".$_SESSION['company']."'";
    $rs_emp = mysql_query($qry_emp,$db);
    $row_emp=mysql_fetch_array($rs_emp);
    echo $row_emp['product']." (P)";
    $sevceP = $row_emp['product'];
}

                    ?></td>
                    <td><?php echo $row['l_trg_report'];
                    $ProdService1 += $row['l_trg_report']; ?></td>
                    <td><?php 
$qry_emp="select count(sno) as sno from lead_info where product = '".$sevce."' and $cc_ser and company='".$_SESSION['company']."' $curDateMonth";
    

$rs_emp = mysql_query($qry_emp,$db);
$row_emp=mysql_fetch_array($rs_emp);
echo $row_emp['sno'];
$conv_act = $row_emp['sno'];
$ProdService2 += $row_emp['sno'];
                    ?>
                    </td>
                    <td><?php echo $row['l_trg_convert'];
                      $ProdService3 += $row['l_trg_convert'];
                    ?></td>
                    <td><?php
//$qry_emp="select count(sno) as status from lead_info where status='Converted' and product = '".$sevce."'  and $cc_ser2 and company='".$_SESSION['company']."' $curDateMonth";
$qry_emp="select count(sno) as status from lead_info where status='Payment Received' and product = '".$sevce."'  and $cc_ser2 and company='".$_SESSION['company']."' $curDateMonth";
$rs_emp = mysql_query($qry_emp,$db);
$row_emp=mysql_fetch_array($rs_emp);
echo $satusCount = $row_emp['status'];

$ProdService4 += $row_emp['status'];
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
if($row['emp_type'] == 's'){
  $s_type = 'Service';
   $sevce_s_p = $sevce;
} else {
  $s_type = 'Product';
   $sevce_s_p = $sevceP;
}

 $query = "select sum(amt) as t_salesamt from sales where service = '".$sevce_s_p."' and s_cancel != 'cancel' and ";
 $query = $query . " (p_date between '".$s_date."' and '".$e_date."') and company='".$_SESSION['company']."' $curDateMonth1";
$rstrans_3 = mysql_query($query, $db) or die (mysql_error($db));
while ($row_2 = mysql_fetch_array($rstrans_3))
{
  $toal_amt = $row_2['t_salesamt'];
  if( $toal_amt ){
    echo $toal_amt;
  } else{
    echo 0;
  }
}

$ProdService7 += $toal_amt;


                      ?>
                    </td>
                    <td>
                      <?php 
if($row['emp_type'] == 's'){
  $s_type = 'Service';
   $sevce_s_p = $sevce;
} else {
  $s_type = 'Product';
   $sevce_s_p = $sevceP;
}

 $query = "select sum(amt) as t_salesamt from po_sales where service = '".$sevce_s_p."' and  ";
 $query = $query . " (p_date between '".$s_date."' and '".$e_date."') and company='".$_SESSION['company']."' $curDateMonth1";
$rstrans_3 = mysql_query($query, $db) or die (mysql_error($db));
while ($row_2 = mysql_fetch_array($rstrans_3))
{
  $toal_po = $row_2['t_salesamt'];
  if( $toal_po ){
    echo $toal_po;
  } else{
    echo 0;
  }
}

$ProdService71 += $toal_po;


                      ?>
                    </td>
                    <td><?=$row['target_amt'];

                    $ProdService8 += $row['target_amt'];?></td> 
                  </tr>
<?php } ?>
                  <tr>
                    <td><b>Total</b></td>
                    <td><b><?=$ProdService1;?></b></td>
                    <td><b><?=$ProdService2;?></b></td>
                    <td><b><?=$ProdService3;?></b></td>
                    <td><b><?=$ProdService4;?></b></td>
                    <td><b><?=$ProdService5;?></b></td>
                    <td><b><?=$ProdService6;?></b></td>
                    <td><b><?=$ProdService7;?></b></td>
                    <td><b><?=$ProdService71;?></b></td>
                    <td><b><?=$ProdService8;?></b></td>
                    </tr>
                  </tbody>
                </table>
            <!------ Service/Product Table #END ------>


            <!---- Product Category Table =-------->

            <div class="clearfix"></div>
              <table class="table table-bordered table-hover prod_category" id="leveltable2" style="width:100%; display: <?php if(!empty($_GET['target'])){ if($_GET['target'] == '3'){ echo "block;"; } else { echo "none;"; }  } ?>;">
                  <thead>
                    <tr>
                      <th>Product Category</th>
                      <th>Lead Target(Reported)</th>
                      <th>Lead Reported(Actual)</th>
                      <th>Lead Target(Converted)</th>
                      <th>Lead Converted(Actual)</th>
                      <th>Set Conversion Ratio</th>
                      <th>Conversion Ratio(Actual)</th>
                      <th>Achieved Target(<?php echo $currency; ?>)</th>
                      <th>PO(<?php echo $currency; ?>)</th>
                      <th>Sales Target(<?php echo $currency; ?>)</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
$sql1 = "SELECT * FROM emp_target where target_type='3' AND company_id = '".$_SESSION['company_id']."'";
if(!empty($_GET['employee'])){ 
  if(startsWith($_GET['employee'],"P")){
    $emp_list = substr($_GET['employee'], 2);
  } else if( startsWith($_GET['employee'], 'S') ){
    $emp_list = substr($_GET['employee'], 2);
  }
  $sql1 = $sql1 . " and emp_id = '".$emp_list."'";  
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
if($row['emp_type'] == 's'){
  $cat_table = 'services';
} else {
  $cat_table = 'products';
}
$qry_emp="select sno, category from `".$cat_table."` where sno='".$row['emp_id']."' and company='".$_SESSION['company']."'";
$rs_emp = mysql_query($qry_emp,$db);
$row_emp=mysql_fetch_array($rs_emp);
echo $prod_cat = $row_emp['category'];

                    ?></td>
                    <td><?php echo $row['l_trg_report'];
                    $ProdCategory1 += $row['l_trg_report']; ?></td>
                    <td><?php 
                    
$qry_emp="select count(sno) as sno from lead_info  where product_s = '".$prod_cat."'  and $cc_ser and company='".$_SESSION['company']."' $curDateMonth";
$rs_emp = mysql_query($qry_emp,$db);
$row_emp=mysql_fetch_array($rs_emp);
echo $conv_act = $row_emp['sno'];
$ProdCategory2 += $row_emp['sno'];

                    ?>
                    </td>
                    <td><?php echo $row['l_trg_convert'];

$ProdCategory3 += $row['l_trg_convert'];
                    ?></td>
                    <td><?php
//$qry_emp="select count(sno) as status from lead_info where product_s = '".$prod_cat."'  and status='Converted' and $cc_ser2 and company='".$_SESSION['company']."' $curDateMonth";
$qry_emp="select count(sno) as status from lead_info where product_s = '".$prod_cat."'  and status='Payment Received' and $cc_ser2 and company='".$_SESSION['company']."' $curDateMonth";
$rs_emp = mysql_query($qry_emp,$db);
$row_emp=mysql_fetch_array($rs_emp);
echo $satusCount = $row_emp['status'];

$ProdCategory4 += $row_emp['status'];

                    ?></td>
                    <td><?php echo $row['s_conv_ratio'];?>%</td>
                    <td>
                    <?php 
                      $convRatio = ($satusCount/$conv_act)*100;
                      echo round($convRatio);
                    ?>%
                    </td>
                    <td>
                      <?php 

$query = "select sum(amt) as t_salesamt from sales where category = '".$prod_cat."' and s_cancel != 'cancel' and ";
 $query = $query . " (p_date between '".$s_date."' and '".$e_date."') and company='".$_SESSION['company']."' $curDateMonth1 ";
$rstrans_3 = mysql_query($query, $db) or die (mysql_error($db));
while ($row_2 = mysql_fetch_array($rstrans_3))
{
  $toal_amt = $row_2['t_salesamt'];
  if( $toal_amt ){
    echo $toal_amt;
  } else{
    echo 0;
  }
}


$ProdCategory7 += $toal_amt;


                      ?>
                    </td>
                    <td>
                      <?php 
$query = "select sum(amt) as t_salesamt from po_sales where category = '".$prod_cat."' and ";
 $query = $query . " (p_date between '".$s_date."' and '".$e_date."') and company='".$_SESSION['company']."' $curDateMonth1 ";
$rstrans_3 = mysql_query($query, $db) or die (mysql_error($db));
while ($row_2 = mysql_fetch_array($rstrans_3))
{
  $toal_po2 = $row_2['t_salesamt'];
  if( $toal_po2 ){
    echo $toal_po2;
  } else{
    echo 0;
  }
}


$ProdCategory71 += $toal_po2;


                      ?>
                    </td>
                    <td><?=$row['target_amt'];

$ProdCategory8 += $row['target_amt'];
                    ?></td> 
                  </tr>
<?php } ?>
                  <tr>
                    <td><b>Total</b></td>
                    <td><b><?=$ProdCategory1;?></b></td>
                    <td><b><?=$ProdCategory2;?></b></td>
                    <td><b><?=$ProdCategory3;?></b></td>
                    <td><b><?=$ProdCategory4;?></b></td>
                    <td><b><?=$ProdCategory5;?></b></td>
                    <td><b><?=$ProdCategory6;?></b></td>
                    <td><b><?=$ProdCategory7;?></b></td>
                    <td><b><?=$ProdCategory71;?></b></td>
                    <td><b><?=$ProdCategory8;?></b></td>
                    </tr>
                  </tbody>
                </table>
            <!------ Product Category Table #END ------>

            <!---- Lead Source Table =-------->

            <div class="clearfix"></div>
              <table class="table table-bordered table-hover lead_source" id="leveltable2" style="width:100%; display: <?php if(!empty($_GET['target'])){ if($_GET['target'] == '4'){ echo "block;"; } else { echo "none;"; }  } ?>;">
                  <thead>
                    <tr>
                      <th>Lead Source</th>
                      <th>Lead Target(Reported)</th>
                      <th>Lead Reported(Actual)</th>
                      <th>Lead Target(Converted)</th>
                      <th>Lead Converted(Actual)</th>
                      <th>Set Conversion Ratio</th>
                      <th>Conversion Ratio(Actual)</th>
                      <th>Achieved Target(<?php echo $currency; ?>)</th>
                      <th>PO(<?php echo $currency; ?>)</th>
                      <th>Sales Target(<?php echo $currency; ?>)</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
$sql1 = "SELECT * FROM emp_target where target_type='4' AND company_id = '".$_SESSION['company_id']."'";
if(!empty($_GET['employee'])){ 
  $sql1 = $sql1 . " and lead = '".$_GET['employee']."'";  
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
                    <td><?php echo $row['lead'];?></td>
                    <td><?php echo $row['l_trg_report'];
                    $LeadSource1 += $row['l_trg_report'];?></td>
                    <td><?php 
$qry_emp="select count(sno) as sno from lead_info  where source = '".$row['lead']."'  and $cc_ser and company='".$_SESSION['company']."' $curDateMonth";
$rs_emp = mysql_query($qry_emp,$db);
$row_emp=mysql_fetch_array($rs_emp);
echo $conv_act = $row_emp['sno'];
$LeadSource2 += $row_emp['sno'];

                    ?>
                    </td>
                    <td><?php echo $row['l_trg_convert']; 
                    $LeadSource3 += $row['l_trg_convert'];?></td>
                    <td><?php
//$qry_emp="select count(sno) as status from lead_info where status='Converted' and source = '".$row['lead']."' and $cc_ser2 and company='".$_SESSION['company']."' $curDateMonth";
$qry_emp="select count(sno) as status from lead_info where status='Payment Received' and source = '".$row['lead']."' and $cc_ser2 and company='".$_SESSION['company']."' $curDateMonth";
$rs_emp = mysql_query($qry_emp,$db);
$row_emp=mysql_fetch_array($rs_emp);
echo $satusCount = $row_emp['status'];
$LeadSource4 += $row_emp['status'];

                    ?></td>
                    <td><?php echo $row['s_conv_ratio'];?>%</td>
                    <td>
                    <?php $convRatio = ($satusCount/$conv_act)*100;
                      echo round($convRatio);
                    ?>%
                    </td>
                    <td>
                      <?php 

$rowotht = 0;
   $cusoth = "select name from customer where source='".$row['lead']."' and company='".$_SESSION['company']."'";
  $custoth = mysql_query($cusoth, $db) or die (mysql_error($db));
  
  while ($custmoth = mysql_fetch_array($custoth))
  {
     $qryoth="select sum(amt) as total from sales where customer='".$custmoth['name']."' and s_cancel != 'cancel' ";
     $qryoth = $qryoth . " and ( p_date between '".$s_date."' and '".$e_date."') and company='".$_SESSION['company']."' $curDateMonth1";
      $rstoth = mysql_query($qryoth, $db) or die (mysql_error($db));
      $rowoth = mysql_fetch_assoc($rstoth);
    $rowotht += $rowoth['total'];
    
  }
  echo $rowotht;
  $LeadSource7 += $rowotht;


                      ?>
                    </td>
                    <td>
                      <?php 

$rowotht1 = 0;
   $cusoth = "select name from customer where source='".$row['lead']."' and company='".$_SESSION['company']."'";
  $custoth = mysql_query($cusoth, $db) or die (mysql_error($db));
  
  while ($custmoth = mysql_fetch_array($custoth))
  {
     $qryoth="select sum(amt) as total from po_sales where customer='".$custmoth['name']."'  ";
     $qryoth = $qryoth . " and ( p_date between '".$s_date."' and '".$e_date."') and company='".$_SESSION['company']."' $curDateMonth1";
      $rstoth1 = mysql_query($qryoth, $db) or die (mysql_error($db));
      $rowoth = mysql_fetch_assoc($rstoth1);
    $rowotht1 += $rowoth['total'];
    
  }
  echo $rowotht1;
  $LeadSource71 += $rowotht1;


                      ?>
                    </td>
                    <td><?=$row['target_amt'];
                    $LeadSource8 += $row['target_amt'];?></td> 
                  </tr>
<?php } ?>
                    <tr>
                      <td><b>Total</b></td>
                      <td><b><?=$LeadSource1;?></b></td>
                      <td><b><?=$LeadSource2;?></b></td>
                      <td><b><?=$LeadSource3;?></b></td>
                      <td><b><?=$LeadSource4;?></b></td>
                      <td><b><?=$LeadSource5;?></b></td>
                      <td><b><?=$LeadSource6;?></b></td>
                      <td><b><?=$LeadSource7;?></b></td>
                      <td><b><?=$LeadSource71;?></b></td>
                      <td><b><?=$LeadSource8;?></b></td>
                    </tr>
                  </tbody>
                </table>
            <!------ Lead Source Table #END ------>
			   
						</div>

<section class="content-header">
  <h1>Lead Reported Summary</h1>
</section>

            <?php
            $fReport = 0;
            $sReport = 0;
            $tReport = 0;
            $foReport = 0;
            ?>
            <div class="col-md-12">
              <div class="row">
                <div class="col-md-3">
                  <table class="table table-bordered table-hover" id="leveltable" style="width:100%; float:left;">
                    <thead>
                      <tr>
                        <th colspan="2">Status Wise</th>
                      </tr>
                    </thead>
                    <tbody>
                  <?php 
                  $qrytrans="select distinct status from lead_info where $cc_ser and company='".$_SESSION['company']."' order by status";
                              $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
                              while ($rowtrans = mysql_fetch_array($rstrans))
                              {
                                      $qrytransv="select count(*) as status from lead_info where status='".$rowtrans['status']."' and $cc_ser and company='".$_SESSION['company']."'";
                                      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
                                      $rowre = mysql_fetch_assoc($rstransv);
                                      $fReport += $rowre['status'];
                                      echo '<tr><td>'.$rowtrans['status'].'</td>';
                                      echo '<td>'.$rowre['status'].'</td></tr>';

                              }
      
      
    ?>
                      <tr>
                        <td><b>Total</b></td>
                        <td><b><?=$fReport;?></b></td>
                      </tr>
                    </tbody>
                  </table>
    
    
                </div>
                <div class="col-md-3">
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
        $sReport += $rowre['source'];
        echo '<tr><td>'.$rowtrans['source'].'</td>';
        echo '<td>'.$rowre['source'].'</td></tr>';
        
      }
      
      
    ?>
                    <tr>
                        <td><b>Total</b></td>
                        <td><b><?=$sReport;?></b></td>
                    </tr>
                    </tbody>
                  </table>
                </div>
                <div class="col-md-3">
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
                  $tReport += $rowre['product_s'];
                  echo '<tr><td>'.$rowtrans['product_s'].'</td>';
                  echo '<td>'.$rowre['product_s'].'</td></tr>';
                }
              ?>
                          <tr>
                            <td><b>Total</b></td>
                            <td><b><?=$tReport;?></b></td>
                          </tr>
                              </tbody>
                            </table>
                </div>

                <div class="col-md-3">
                  <table class="table table-bordered table-hover" id="leveltable" style="width:100%">
                              <thead>
                                <tr>
                                  <th colspan="2">Product Wise</th>
                                </tr>
                              </thead>
                              <tbody>
                            <?php
                $qrytrans="select distinct product from lead_info where $cc_ser and company='".$_SESSION['company']."' order by product";
                $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
                while ($rowtrans = mysql_fetch_array($rstrans))
                {
                  $qrytransv="select count(*) as product from lead_info where product='".$rowtrans['product']."' and $cc_ser and company='".$_SESSION['company']."'";
                  $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
                  $rowre = mysql_fetch_assoc($rstransv);
                  $foReport += $rowre['product'];
                  echo '<tr><td>'.$rowtrans['product'].'</td>';
                  echo '<td>'.$rowre['product'].'</td></tr>';
                }
              ?>
                      <tr>
                        <td><b>Total</b></td>
                        <td><b><?=$foReport;?></b></td>
                      </tr>
                              </tbody>
                            </table>
                </div>
              </div>
                             
               
                            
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

 
 <script type="text/javascript">
   function changeTargetType1(tragetType){
    var tragetType = tragetType;
    if(tragetType == '1'){
      $('.sales_person').css('display', 'block');
      $('.product_service').css('display', 'none');
      $('.prod_category').css('display', 'none');
      $('.lead_source').css('display', 'none');
    } else if(tragetType == '2'){
      $('.sales_person').css('display', 'none');
      $('.product_service').css('display', 'block');
      $('.prod_category').css('display', 'none');
      $('.lead_source').css('display', 'none');
    } else if(tragetType == '3'){
      $('.sales_person').css('display', 'none');
      $('.product_service').css('display', 'none');
      $('.prod_category').css('display', 'block');
      $('.lead_source').css('display', 'none');
    } else if(tragetType == '4'){
      $('.sales_person').css('display', 'none');
      $('.product_service').css('display', 'none');
      $('.prod_category').css('display', 'none');
      $('.lead_source').css('display', 'block');
    }
    $.ajax({
        url: 'ajax_target_type.php',
        type: 'post',
        dataType: 'html',
        data:{tragetType:tragetType},
        success: function(response) {
          $("#type2").html(response);
        }
    });
  }
 </script>
 
 <script type="text/javascript">
   function fillDate(){
    var month_name = $('#month_name').val();
    var years = $('#yesrs').val();
    if(month_name < 10){
      month_name = '0'+month_name;
    } else{
      month_name = month_name;
    }

    var dateObj = new Date();
    var month = ('0' + (dateObj.getMonth() + 1)).slice(-2);
    var date = ('0' + dateObj.getDate()).slice(-2);
    var year = dateObj.getFullYear();

    if( month_name == '' ){
      month_name = month;
    } else {
      month_name = month_name;
    }

    if( years == '' ){
      years = year;
    } else {
      years = years;
    }

    var shortDate = '01' + '-' + month_name + '-' + years;
    $('#s_date').val(shortDate);
    var shortDate1 = '30' + '-' + month_name + '-' + years;
    $('#e_date').val(shortDate1);

   }
 </script>
 
 
 
 

 
 
 