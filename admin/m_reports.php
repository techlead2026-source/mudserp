<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
    
visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/Manager Inventory/Add Inventory Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

    $qrycat="select distinct(service) from contract where company='".$_SESSION['company']."' order by sno";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $product_name='';
        while($rowcat = mysql_fetch_assoc($rscat))
        {
          $product_name.='<option value="'.$rowcat['service'].'">'.$rowcat['service'].'</option>';
        } 
    $qrycat1="select distinct(distributor) from contract where company='".$_SESSION['company']."' order by distributor ASC";
    $rscat1 = mysql_query($qrycat1) or die (mysql_error($db));
    $Distributor='';
        while($rowcat1 = mysql_fetch_assoc($rscat1))
        {
          $Distributor.='<option value="'.$rowcat1['distributor'].'">'.$rowcat1['distributor'].'</option>';
        } 
 
//visited($_SERVER['REMOTE_ADDR'], 'Inventory Manager/Inventory Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
			 

    
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar.php");  /* ---------- */
//==============================================================// 
 ?>
 <?php

function get_user_name_1($id,$conn)
{
    $name='';
    $qry_name="select * from user where userid='".$id."'";
    $rs_name=mysqli_query($conn, $qry_name) or die(mysqli_error($conn)); 
    if($rs_name)
    {
       $row_nam=mysqli_fetch_array($rs_name);   
        $name= $row_nam['name'];  
    } 
    return $name;
}

  if (isset($_POST['c_search'])) {

      $aaa ="(sno like '%".$_REQUEST['keyword']."%' or c_date like '%".$_REQUEST['keyword']."%' or distributor like '%".$_REQUEST['keyword']."%' or e_date like '%".$_REQUEST['keyword']."%' or service like '%".$_REQUEST['keyword']."%' or status like '%".  mysql_real_escape_string($_REQUEST['keyword'])."%') and ";
        
    
     }  
    if($_REQUEST['od_status'] != '')
    {
        $aav= "status = '".$_REQUEST['od_status']."' and"; 
    }
   if(isset($_REQUEST['search']))
    {
     $aaa.="distributor like '%".$_REQUEST['Distributor']."%' and ";
        $s_date = date('Y-m');
       $s_date =$s_date."-01";
       if($_REQUEST['s_date'] !='')
       {
        $s_date =  date('Y-m-d',strtotime($_REQUEST['s_date']));  
        $e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));  
         $aaa.="((c_date between '".$s_date."' and '".$e_date."') or (e_date between '".$s_date."' and '".$e_date."')) and";
       }

        $aaa.=" service like '%".$_REQUEST['product_name']."%' and status like '%".  mysql_real_escape_string($_REQUEST['status'])."%' and ";                                    

    }

?>
<!----------------------- Start : Your page Content ----------------------->
 <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Manage Contract</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Manage AMC Contract</h1>
          <ul class="nav navbar-nav navbar-right">
              <li>
                <form class="form-inline" method='post' action='m_reports.php?p=1' style="float:right; padding-right:30px;">
                 <div class="form-group">
                   <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                   <input type="hidden" name="p" value="1">
               </div>
               <div class="form-group">
                   <button class="btn blue" type="submit" name="c_search">Search</button>
               </div>
                                   </form>
           </li>

           <li class=""><!--<a href=""><i class="fa fa-download"></i></a></li>-->
                    <form role="form" method="get" action="export_m_reports.php" style="float:right; margin-right:10px;">
                        <input type="hidden" name="p" value="1">
                        <input type="hidden" name="Distributor" value="<?php echo $_REQUEST['Distributor'];?>">
                        <input type="hidden" name="product_name" value="<?php echo $_REQUEST['product_name'];?>">
                        <input type="hidden" name="status"  value="<?php echo $_REQUEST['status'];?>">
                        <input type="hidden" name="s_date" value="<?php echo $_REQUEST['s_date'];?>">
                        <input type="hidden" name="e_date" value="<?php echo $_REQUEST['e_date'];?>">
                        <input type="hidden" name="search" value="<?php echo $_REQUEST['search'];?>">
                        <button type="submit" name="export" class="dow-btn"  value="Export CDR"><i class="fa fa-download"></i></button>
                    </form>
                </li>
          </ul>
        </section>
        <div class="col-md-12 col-sm-12 col-xs-12">
               <form class="mart15" method="get" action="m_reports.php?p=1">
                            <input type="hidden" name="p" value="1">
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <select name="Distributor"  class="form-control">
                                    <option value="">Select Customer </option>
                                    <?php echo $Distributor ?></select>
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <select name="product_name"  class="form-control">
                                    <option value="">Select Service Name</option>
                                    <?php echo $product_name ?></select>
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <select name="status"  class="form-control">
                                        <option value="">Select Status</option>
                                        <option value="New-Open">New-Open</option>
                                        <option value="Progress">Progress</option>
                                        <option value="Renewed">Renewed</option>
                                        <option value="Expired">Expired</option>
                                        <option value="Closed">Closed</option>
                                        <option value="Pause">Pause</option>
                                        <option value="Resolved">Resolved</option>
                                     
                                    </select>
                                </div>
                            </div>
                   <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                   <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date" autocomplete="off">
                                </div>
                            </div>
							<div class="col-md-1">
                                <div class="form-group">
                                    <input type="submit" name="search" value="Search" class="btn blue">
                                </div>
                            </div>
                        </form> 

        </div>



<?php
  // Totals
  $total_amc=0;
  $qrytransT="select SUM(receivable_amt) as tot_amount from contract where $aav $aaa company='".$_SESSION['company']."'";
  $resultT=  mysql_query($qrytransT);

  $resultT = mysql_query($qrytransT) or die (mysql_error($db));
  while($rowdistT = mysql_fetch_assoc($resultT)){
      $total_amc = $rowdistT['tot_amount'];
  }
?>


        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12"><div class="portlet box yellow">
                    <div class="portlet-title">
                      <div class="caption">
                        <i class="fa fa-cubes"></i>Manage AMC Contract
                      </div>
                      <div class="caption pull-right">
                        Total AMC Contract: <?php echo $total_amc; ?>
                      </div>
                    </div>
                    <div class="portlet-body form">
                      <!-- BEGIN FORM-->
                      <div class="form-body"> 
                        <div class="table-scrollable">
                            <table class="table table-hover table-bordered">
                                <tr> 
                                    <th>Contract Id</th>
                                    <th>Ticket Id</th>
                                    <th>Customer</th>                                    
                                    <th>Service Name</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Assignment Closure Month</th>
                                   <th>Contract Value(<?php echo $currency; ?>)</th>
                                    <th>status</th>
                                    <th>Opening Balance</th>
                                    <th>Apr</th>
                                    <th>May</th>
                                    <th>June</th>
                                    <th>July</th>
                                    <th>Aug</th>
                                    <th>Sep</th>
                                    <th>Oct</th>
                                    <th>Nov</th>
                                    <th>Dec</th>
                                    <th>Jan</th>
                                    <th>Feb</th>
                                    <th>March</th>
                                    <th>Next Milestone</th>
                                    <th>Recovery Status</th>
                                    <th>Expense</th>
                                    <th>Assigned</th>
                                    <th>Sales/Account Manager</th>
                                    
                                    
                                </tr>
                                <?php
                               
                       $qrytrans="select * from contract where $aav $aaa company='".$_SESSION['company']."' order by sno desc";
                        $result1=  mysql_query($qrytrans);          
                        $a = mysql_num_rows($result1);
                        $max= ceil($a/15);
                        if (isset($_GET['p']))
                           { 
                            if ($_GET['p']<1)
                                { $p=1; }
                                else{
                            $p= $_REQUEST['p']; }}
                        else
                           { $p=1; }

                        if ($p>=$max)
                           { if ($p==1)
                                { $q=$r=1; }

                             else
                                { $q= $p-1;
                                  $r= $p;
                                        }
                           }
                        elseif ($p=="1") 
                               { $q= $p;
                                 $r= $p;
                               } 
                        else 
                           { $q= $p-1;
                             $r= $p;
                           }

                        $s=($p-1)*15;
                        $t=($r*15);
                            $qrydist="select * from contract where $aav $aaa company='".$_SESSION['company']."' order by sno desc limit $s,15";
                                $rsdist = mysql_query($qrydist) or die (mysql_error($db));
                                $dist='';
                                $i=1;
                                $o=0;
                                  while($rowdist = mysql_fetch_assoc($rsdist))
                                  {
                                      $j = (($_REQUEST['p'] - 1) * 15) + $i;
                ?>
                  <tr>
                      <td><?=$rowdist['sno'];?></td>
                      <td>
                          <?php
              $sql="select email, converter from customer where name='".$rowdist['distributor']."' AND company_id = '".$_SESSION['company_id']."'";
              $sqlRun = mysql_query($sql) or die (mysql_error($db));
              while($rowS = mysql_fetch_assoc($sqlRun)){
                $customer_email = $rowS['email'];
                $converterR = $rowS['converter'];
              }

              $sql1="select tkt_id, assign_to from support_tktdetails WHERE cust_id = '".$customer_email."' AND service = '".$rowdist['service']."' AND company_id = '".$_SESSION['company_id']."' order by tkt_id DESC LIMIT 0,1";
              $sql1Run = mysql_query($sql1) or die (mysqli_error($db));
              while($rowS1 = mysql_fetch_assoc($sql1Run)){
                echo $rowS1['tkt_id'];
              }
                          ?>
                      </td>
                      <td><?=mb_substr($rowdist['distributor'],0,20);?></td>                                      
                      <td> <?php echo mb_substr($rowdist['service'],0,20); ?></td>
                      <td> <?=$rowdist['c_date'];?></td>
                      <td><?=$rowdist['e_date'];?></td>
                      <td>
                          <?php
                            $time=strtotime($rowdist['e_date']);
                            echo $month=date("F",$time);
                          ?>
                      </td>
                      <td><?=$rowdist['receivable_amt'];?></td>                              
                      <td><?=$rowdist['status'];?></td>
                      <td class="text-center">-</td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(total) as total from sales WHERE Month(p_date)='4' && YEAR(p_date)='".date('Y')."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $apr = $rowSApr['total'];
      if(!empty($apr)){
        echo $apr = $apr;
      } else {
        echo $apr = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(total) as total from sales WHERE Month(p_date)='5' && YEAR(p_date)='".date('Y')."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $may = $rowSApr['total'];
      if(!empty($may)){
        echo $may = $may;
      } else {
        echo $may = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(total) as total from sales WHERE Month(p_date)='6' && YEAR(p_date)='".date('Y')."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $jun = $rowSApr['total'];
      if(!empty($jun)){
        echo $jun = $jun;
      } else {
        echo $jun = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(total) as total from sales WHERE Month(p_date)='7' && YEAR(p_date)='".date('Y')."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $jul = $rowSApr['total'];
      if(!empty($jul)){
        echo $jul = $jul;
      } else {
        echo $jul = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(total) as total from sales WHERE Month(p_date)='8' && YEAR(p_date)='".date('Y')."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $aug = $rowSApr['total'];
      if(!empty($aug)){
        echo $aug = $aug;
      } else {
        echo $aug = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(total) as total from sales WHERE Month(p_date)='9' && YEAR(p_date)='".date('Y')."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $sep = $rowSApr['total'];
      if(!empty($sep)){
        echo $sep = $sep;
      } else {
        echo $sep = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(total) as total from sales WHERE Month(p_date)='10' && YEAR(p_date)='".date('Y')."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $oct = $rowSApr['total'];
      if(!empty($oct)){
        echo $oct = $oct;
      } else {
        echo $oct = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(total) as total from sales WHERE Month(p_date)='11' && YEAR(p_date)='".date('Y')."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $nov = $rowSApr['total'];
      if(!empty($nov)){
        echo $nov = $nov;
      } else {
        echo $nov = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(total) as total from sales WHERE Month(p_date)='12' && YEAR(p_date)='".date('Y')."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $dec = $rowSApr['total'];
      if(!empty($dec)){
        echo $dec = $dec;
      } else {
        echo $dec = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(total) as total from sales WHERE Month(p_date)='1' && YEAR(p_date)='".date('Y')."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $jan = $rowSApr['total'];
      if(!empty($jan)){
        echo $jan = $jan;
      } else {
        echo $jan = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(total) as total from sales WHERE Month(p_date)='2' && YEAR(p_date)='".date('Y')."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $feb = $rowSApr['total'];
      if(!empty($feb)){
        echo $feb = $feb;
      } else {
        echo $feb = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(total) as total from sales WHERE Month(p_date)='3' && YEAR(p_date)='".date('Y')."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysql_query($salesApr, $db) or die(mysql_error($db));
    while ($rowSApr = mysql_fetch_array($salesAprRun)) {
      $mar = $rowSApr['total'];
      if(!empty($mar)){
        echo $mar = $mar;
      } else {
        echo $mar = '0';
      }
    }
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
                      echo ($rowdist['receivable_amt']-($jan+$feb+$mar+$apr+$may+$jun+$jul+$aug+$sep+$oct+$nov+$dec));
                      ?>
                      </td>
                      <td>
                      <?php
$qry_ins="select SUM(rcp_amt) as rcp_amt  from installment_details where amc_id='".$rowdist['sno']."' and company_id='".$_SESSION['company_id']."'";
$rs_inst = mysql_query($qry_ins) or die (mysql_error($db));
while($row_i = mysql_fetch_assoc($rs_inst)){
  echo $row_i['rcp_amt'];
}
                      ?>
                      </td>
                      <td>-</td>
                      <td>
                      
                      <?php
              
              $sql1="select assign_to from support_tktdetails WHERE cust_id = '".$customer_email."' AND service = '".$rowdist['service']."' AND company_id = '".$_SESSION['company_id']."' order by tkt_id DESC LIMIT 0,1";
              $sql1Run = mysql_query($sql1) or die (mysqli_error($db));
              while($rowS1 = mysql_fetch_assoc($sql1Run)){
                $userNames = get_user_name_1($rowS1['assign_to'],$conn);
                if(!empty($userNames)){
                  echo $userNames;
                } else {
                  echo "Not Assigned";
                }
              }
                          ?>
                      </td>
                      <td>
                      <?php
$access="select name from user where userid = '".$converterR."' AND lead = 'yes' AND company='".$_SESSION['company']."'";
$result2=  mysql_query($access);
while ($rowCnvt = mysql_fetch_array($result2)){ 
  echo $rowCnvt['name'];
} 
                      ?>
                      </td>
                  </tr>
                <?php $i++; } ?>
                          </table>
                        </div>
                            <!-- Pagination code starts-->
                                  <div class="row">
                                    <div class="col-md-5 col-sm-12">
                                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                                            <?php $start = $s + 1;
                                            if ($a > $start + 15) {
                                                $end = $start + 14;
                                            } else {
                                                $end = $a;
                                            } echo "Showing $start to $end of $a entries"; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-7 col-sm-12">
                                        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                                            <ul style="visibility: visible;" class="pagination">
    <?php
    $change = "http://" . $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI'];
    $pag = 'p=' . $_REQUEST['p'];
    $lop = $_REQUEST['p'] - 1;
    $pop = $_REQUEST['p'] + 1;
    $amla = 'p=' . $lop;
    $amlp = 'p=' . $pop;
    $frt = 'p=1';
    $lst = 'p=' . $max;

    echo "<li class='prev'><a href='" . str_replace($pag, $frt, $change) . "' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
    if ($_REQUEST['p'] > 1) {

        echo"<li class='prev'><a href='" . str_replace($pag, $amla, $change) . "' title='Prev'><i class='fa fa-angle-left'></i></a></li>";
    }
    for ($i = 1; $i <= $max; $i++) {
        if ($i >= ($_REQUEST['p'] - 4) && $i <= ($_REQUEST['p'] + 4)) {
            $pag = 'p=' . $_REQUEST['p'];
            $aml = 'p=' . $i;
            if ($i == $_REQUEST['p']) {
                $active = 'active';
            } else {
                $active = '';
            }
            echo"<li class=$active><a href='" . str_replace($pag, $aml, $change) . "'>";
            echo $i;

            echo "</a></li>";
        }
    }

    if ($_REQUEST['p'] < $max) {
        echo "<li class='next'><a href='" . str_replace($pag, $amlp, $change) . "' title='Next'><i class='fa fa-angle-right'></i></a></li>";
    }

    echo "<li class='next'><a href='" . str_replace($pag, $lst, $change) . "' title='Last'><i class='fa fa-angle-double-right'></i></a></li>";
    ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                          <!-- Pagination code ends -->
                        </div>
                      
                      <!-- END FORM-->
                    </div>
                  </div>
                </div>
          </div>
        </section>
      </div>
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
} //end of check login if condition
?>