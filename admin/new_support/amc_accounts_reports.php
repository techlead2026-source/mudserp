<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
    
  visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/Manager Inventory/Add Inventory Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
  $qrycat1="select distinct(distributor) from contract where company='".$_SESSION['company']."' order by distributor ASC";
  $rscat1 = mysqli_query($qrycat1) or die (mysqli_error($db));
  $Distributor='';
  while($rowcat1 = mysqli_fetch_assoc($rscat1)){
      $Distributor.='<option value="'.$rowcat1['distributor'].'">'.$rowcat1['distributor'].'</option>';
  } 
 
  //visited($_SERVER['REMOTE_ADDR'], 'Inventory Manager/Inventory Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
  // BEGIN select list code of reports
  $qry_report="select report_name,page_name from support_report_select";
  $rs_report = mysqli_query($qry_report) or die (mysqli_error($db));
  $select_report='<option value="">Select Report Type</option>';
  while($row_report = mysqli_fetch_assoc($rs_report)){
    $select_report.='<option value="'.$row_report['page_name'].'">'.$row_report['report_name'].'</option>';
  }
  // END select list code of reports

  $menu_active="";
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar1.php");  /* ---------- */
//==============================================================// 
 ?>
 <script>
function sum() {
            var txtFirstNumberValue = document.getElementById('s_year').value;
            
            var result = parseFloat(txtFirstNumberValue) + 1;
            if (!isNaN(result)) {
                document.getElementById('e_year').value = result;
            }
        }
</script>
 <?php

 //=================
 $aaa="";
 if(isset($_GET['search'])){
    $s_date =$_GET['s_year']."-04-01";
    $e_date =$_GET['e_year']."-03-31";
    $aaa.="distributor like '%".$_REQUEST['Distributor']."%' and ";
    $aaa.=" c_date >=  '".$s_date."' AND e_date <= '".$e_date."' AND ";
    //$aaa.="p_date between '".$s_date."' and '".$e_date ."' and customer like '%".$_GET['customer']."%' and company='".$_SESSION['company']."'";
    $start_date=$s_date; 
    $end_date=$e_date;
          
  } else {
    $yr1 = date("Y");
    $month = date("m");
    if (date('m') <= 3) {
        $start_date = (date('Y')-1)."-04-01";
        $end_date = date('Y')."-03-31"; 
    } else {
        $start_date = date('Y')."-04-01";
        $end_date = (date('Y')+1)."-03-31"; 
    } 
    $aaa.=" c_date >=  '".$start_date."' AND e_date <= '".$end_date."' AND ";
    //$customer='%%';
    //$aaa="company='".$_SESSION['company']."' and p_date between '".$start_date."' and '".$end_date."'";
                            
  }

  $to_date=date('Y-m', strtotime("-12 months $start_date"))."-01";
  $from_date=date('Y-m', strtotime("-01 months $start_date"))."-31";

  $aaa_1=" company='".$_SESSION['company']."' and p_date between '".$to_date."' and '".$from_date."'";
  $bbb_1=" company='".$_SESSION['company']."' and p_date between '".$to_date."' and '".$from_date."'";
  $ccc_1=" company='".$_SESSION['company']."' and date between '".$to_date."' and '".$from_date."'";
  $ddd_1=" company='".$_SESSION['company']."' and date between '".$to_date."' and '".$from_date."'";

  $date1 = (date('Y-m-d')-1);
  $start_date15 = (date('Y')+1)."-04-01";
  $end_date15 = (date('Y')+1)."-03-31"; 
  $to_date15=date('Y-m', strtotime("-12 months $start_date15"))."-01";
  $from_date15=date('Y-m', strtotime("-01 months $start_date15"))."-31";
  $ddd_12=" company='".$_SESSION['company']."' and date between '".$to_date15."' and '".$from_date15."'";

//======
?>
<!----------------------- Start : Your page Content ----------------------->
 <!----- Pagination ---->
 
 	<style>
.sm_dev{
	display:none;
}

@media screen and (max-width:700px){
	.sm_dev{
	display:block;
	margin-top:10px;
}
.lg_dev{
	display:none;
}

.res_devv{
		  margin-top:-40px;
	  } 

}

</style>

<section class="content-header col-md-12 res_devv">
<div class="row">
<?php 
        if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "15";
        }
        $qrytrans="select * from contract where  $aaa company='".$_SESSION['company']."' GROUP BY distributor";
        $result1=  mysqli_query($conn, $qrytrans);          
        $a = mysqli_num_rows($result1);
        $max= ceil($a/$r_page);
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

        $s=($p-1)*$r_page;
        $t=($r*$r_page);
        $start=$s+1; 
        if($a>$start+$r_page){
            $end=$start+($r_page-1); 
        } else{
            $end=$a;
        } 
        if($a=='0'){
            $start1 = '0';
        } else {
            $start1 = $start;
        }

        $change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
        $pag='p='.$_REQUEST['p'];
        $lop=$_REQUEST['p']-1;
        $pop=$_REQUEST['p']+1;
        $amla='p='.$lop;
        $amlp='p='.$pop;
        $frt ='p=1';
        $lst='p='.$max;
        ?>

 <div class="row">
        <div class="col-md-12 pagination_new">
          <div class="col-md-9 col-sm-7 col-xs-12 no-padding " style="margin:10px 0;">
           <div class="col-md-2  col-xs-3 ">
              <a href="<?=str_replace($pag, $frt, $change)?>"><i class="fa fa-fast-backward" aria-hidden="true"></i></a> &nbsp;&nbsp;&nbsp;&nbsp;
              <?php if($_REQUEST['p'] > 1){ ?>
              <a href="<?=str_replace($pag, $amla, $change);?>"><i class="fa fa-step-backward" aria-hidden="true"></i></a>
              <?php } ?>                 
            </div>
            <div class="col-md-7  col-xs-6 text-center">
              Page <?=$_REQUEST['p'];?> of <?=$max;?> (Total Contacts: <?=$a;?>)
            </div>
            <div class="col-md-2  col-xs-3 text-right">
                <?php if ($_REQUEST['p']<$max) {  ?>
                    <a href="<?=str_replace($pag, $amlp, $change);?>"><i class="fa fa-step-forward" aria-hidden="true"></i></a>
                <?php } ?>
                &nbsp;&nbsp;&nbsp;&nbsp;
                <a href="<?=str_replace($pag, $lst, $change);?>"><i class="fa fa-fast-forward" aria-hidden="true"></i></a>
            </div>
          </div>
           <div class="col-md-3 col-sm-5 col-xs-12 text-right" >
            <div class="row">
                <div class="col-xs-9 lg_dev">
                    <form method="post" action="report_select.php" >
                        <div class="form-group ">
                            <select name="select_report" class="form-control" onchange="this.form.submit()" required>
                            <?php echo $select_report; ?>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="col-xs-3 no-padding-left">
                  <button onclick="displaySubMenu()" class="btn btn-primary btn-sm actn_btn"><i class="fa fa-plus"></i> Action</button>
                  <ul class="list-unstyled actn_btn_menu" id="actn_btn_menu">
                    <li>
                      <form role="form" method="get" action="amc_accounts_reports_exports.php">
                          <input type="hidden" name="p" value="1">
                          <input type="hidden" name="Distributor" value="<?php echo $_REQUEST['Distributor'];?>">
                          <input type="hidden" name="s_year" value="<?php echo $_REQUEST['s_year'];?>">
                          <input type="hidden" name="e_year" value="<?php echo $_REQUEST['e_year'];?>">
                          <input type="hidden" name="search" value="<?php echo $_REQUEST['search'];?>">
                          <button type="submit" name="export" class="btn_download"  value="Export CDR"><i class="fa fa-download"></i> Excel Download</button>
                      </form>
                    </li>
                  </ul>
                </div>
            </div>
          </div>
        </div>
    </div>
        <!--- Pagination #END --->
        
<div class="row" style="margin-bottom:10px;">
        <div class="col-md-12">
		<div class="col-md-2 sm_dev">
	  <form method="post" action="report_select.php" >
            <div class="form-group">
                <select name="select_report" class="form-control" onchange="this.form.submit()" required>
                        <?php echo $select_report; ?>
                        </select>
            </div>
			</form>
        </div>
          <section class="search">
          
            <form method="get" action="amc_accounts_reports.php?p=1" name="seach-box" id="search-box">
              

              <input type="hidden" name="p" value="1">
              <div class="col-md-2 ">
                  <div class="form-group">
                      <select name="Distributor"  class="form-control">
                      <option value="">Select Customer </option>
                      <?php echo $Distributor ?></select>
                  </div>
              </div>
              <div class="col-md-2 ">
                <div class="form-group">
                    <select name="s_year" id="s_year" class="form-control" onchange="sum();" placeholder="Select Year">
                        <option>Select Financial Year</option>
                        <?php
                        $yre =date('Y');
                        for($t=0;$t<10;$t++){
                          $n_yr =$yre-$t;
                          $aer='';
                          if($yre==$n_yr){ $aer='selected';}
                            echo "<option $aer value='$n_yr'>$n_yr</option>";
                        }
                        ?>
                    </select>
                </div> 
              </div>
              <div class="col-md-2">
                <div class="form-group">
                    <input type="text" name="e_year" id="e_year" class="form-control" readonly="true" value="<?php echo $yre+1;?>" placeholder="Select Year">
                </div>
              </div>
              

              <div class="col-md-1 ">
                <div class="form-group">
                  <select class="form-control select2" name="r_page">
                    <option value="15"> 15 Records Per Page</option>
                    <option value="30"> 30 Records Per Page</option>
                    <option value="50"> 50 Records Per Page</option>
                  </select>
                </div>
              </div>
              
              <div class="col-md-1">
                <div class="form-group">
                  <input type="submit" name="search" value="Filter" class="btn blue">
                </form>
                
                </div>
              </div>

            

          </section>
        </div>
    </div>
    
        </div>
        </section>


<!------------>
        
        
        



<?php
  // Totals
  $total_amc=0;
  $qrytransT="select SUM(receivable_amt) as tot_amount from contract where $aaa company='".$_SESSION['company']."'";
  $resultT=  mysqli_query($qrytransT);

  $resultT = mysqli_query($qrytransT) or die (mysqli_error($db));
  while($rowdistT = mysqli_fetch_assoc($resultT)){
      $total_amc = $rowdistT['tot_amount'];
  }
?>


        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    
                    <div class="box box-primary">
                        <div class="box-header">
                            <div class="caption pull-left">
                              <h4 class="box-title">AMC Accounts Reports</h4>
                            </div>
                            <div class="caption pull-right">
                              Total AMC Contract: <?php echo $total_amc; ?>
                            </div>
                        </div>
                        <div class="box-body">
                      <!-- BEGIN FORM-->
                      <div class="form-body"> 
                        <div class="table-scrollable">
                            <table class="table table-hover">
                                
                                <tr> 
                                    <th>SNo</th>
                                    <th>Customer</th>
                                   <th>Contract Value(<?php echo $currency; ?>)</th>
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
                                    <th>Recovery Status</th>
                                    <th>Next Milestone</th>
                                    <th>Sales/Account Manager</th>
                                    
                                    
                                </tr>
                                <?php
                               
                       
                              $qrydist="select *, SUM(receivable_amt) as receivable_amt from contract where $aaa company='".$_SESSION['company']."' GROUP BY distributor limit $s,$r_page";
                                $rsdist = mysqli_query($qrydist) or die (mysqli_error($db));
                                $dist='';
                                $i=1;
                                $o=0;
                                  while($rowdist = mysqli_fetch_assoc($rsdist))
                                  {
                                      $j = (($_REQUEST['p'] - 1) * 15) + $i;



                                      $sql="select converter from customer where name='".$rowdist['distributor']."' AND company_id = '".$_SESSION['company_id']."'";
                                      $sqlRun = mysqli_query($sql) or die (mysqli_error($db));
                                      while($rowS = mysqli_fetch_assoc($sqlRun)){
                                        $converterR = $rowS['converter'];
                                      }
                ?>
                  <tr>
                      <td><?=$i;?></td>
                     
                      <td><?=mb_substr($rowdist['distributor'],0,20);?></td>
                      <td><?=$rowdist['receivable_amt'];?></td>
                      <td>
                      <?php
                      $debtor_1 = "0";
//===================Closing====================
//sales overdraft
$qry_sale_1="select sum(od) as od from sales where  s_cancel!='cancel' and customer='".$rowdist['distributor']."' and $aaa_1";
$rs_sale_1 = mysqli_query($qry_sale_1, $db) or die (mysqli_error($db));
$row_sale_1 = mysqli_fetch_array($rs_sale_1);
$od_sale_1 = $row_sale_1['od'];
//echo ":old Bal";
//purchase overdraft

$qry_purchase_1="select sum(od) as od from purchase where vendor='".$rowdist['distributor']."' and $bbb_1";
$rs_purchase_1 = mysqli_query($qry_purchase_1, $db) or die (mysqli_error($db));
$row_purchase_1 = mysqli_fetch_array($rs_purchase_1);
$od_purchase_1 = 0-$row_purchase_1['od'];

//expense overdraft
$qry_expense_1="select sum(od) as od from emp_expenses where emp_name='".$rowdist['distributor']."' and $ccc_1";
$rs_expense_1 = mysqli_query($qry_expense_1, $db) or die (mysqli_error($db));
$row_expense_1 = mysqli_fetch_array($rs_expense_1);
$od_expense_1 = 0-$row_expense_1['od'];

//salary overdraft
$qry_salary_1="select sum(payment) as payment, sum(nsc) as nsc from salary where name='".$rowdist['distributor']."' and $ddd_1";
$rs_salary_1 = mysqli_query($qry_salary_1, $db) or die (mysqli_error($db));
$row_salary_1 = mysqli_fetch_array($rs_salary_1);
$od_salary_1 = $row_salary_1['payment'] - $row_salary_1['nsc'];

//investment and loan overdraft
$qry_inv_1="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowdist['distributor']."'  and (acc_t='Investment' or acc_t='Investment OB') and $ddd_12";
$rs_inv_1 = mysqli_query($qry_inv_1, $db) or die (mysqli_error($db));
$row_inv_1 = mysqli_fetch_array($rs_inv_1);
$od_inv_1 = $row_inv_1['payment']-$row_inv_1['paid'];

$qry_loan_1="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowdist['distributor']."'  and (acc_t='Loan Fund' or acc_t='Loan OB') and $ddd_12";
$rs_loan_1 = mysqli_query($qry_loan_1, $db) or die (mysqli_error($db));
$row_loan_1 = mysqli_fetch_array($rs_loan_1);
$od_loan_1 = $row_loan_1['paid']-$row_loan_1['payment'];

// Giver / Reciver overdraft
$qry_giv_rec="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowdist['distributor']."'  and acc_t='Giver/Receiver OB' and type='1' and $ddd_12";
$rs_giver_revr_run = mysqli_query($qry_giv_rec, $db) or die (mysqli_error($db));
$rs_giver_revr_run1 = mysqli_fetch_array($rs_giver_revr_run);
$od_giver_reciver = $rs_giver_revr_run1['paid']-$rs_giver_revr_run1['payment'];

$qry_giv_rec5="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowdist['distributor']."'  and acc_t='Giver/Receiver OB' and type='2' and $ddd_12";
$rs_giver_revr_run5 = mysqli_query($qry_giv_rec5, $db) or die (mysqli_error($db));
$rs_giver_revr_run15 = mysqli_fetch_array($rs_giver_revr_run5);
$od_giver_reciver5 = $rs_giver_revr_run15['payment']-$rs_giver_revr_run15['paid'];

// paid - payment condition with creditor  (type-1)
// payment - paid condition with debtor  (type-2)

  echo $debtor_1 = $od_sale_1 + $od_purchase_1 + $od_expense_1 + $od_salary_1 + $od_inv_1 + $od_loan_1 + $od_giver_reciver + $od_giver_reciver5; //echo '<br>';

//===================Closing====================
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
    // Sales Month
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='4' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
    while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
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
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='5' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
    while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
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
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='6' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
    while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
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
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='7' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
    while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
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
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='8' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
    while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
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
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='9' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
    while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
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
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='10' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
    while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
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
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='11' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
    while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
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
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='12' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
    while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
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
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='1' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
    while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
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
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='2' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
    while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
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
    $salesApr = "select SUM(amt) as total from sales WHERE Month(p_date)='3' AND p_date between '".$start_date."' and '".$end_date."' AND customer = '".$rowdist['distributor']."' and b_id=0";
    $salesAprRun = mysqli_query($salesApr, $db) or die(mysqli_error($db));
    while ($rowSApr = mysqli_fetch_array($salesAprRun)) {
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
$recovery_status=0;
$r_status = "select SUM(credit) as credit from bank_trans where (credit <> 0 or debit <> 0) AND name = '".$rowdist['distributor']."' AND date between '".$start_date."' and '".$end_date."' GROUP BY name";
$r_statusRun = mysqli_query($r_status, $db) or die(mysqli_error($db));
while ($rowRS = mysqli_fetch_array($r_statusRun)) {
  $recovery_status = $rowRS['credit'];
}
echo $recovery_status;
                      ?>
                      </td>
                      <td class="text-center">
                      <?php
                      echo (($debtor_1+$jan+$feb+$mar+$apr+$may+$jun+$jul+$aug+$sep+$oct+$nov+$dec)-$recovery_status);
                      ?>
                      </td>
                      
                      
                      <td>
                      <?php
$access="select name from user where userid = '".$converterR."' AND lead = 'yes' AND company='".$_SESSION['company']."'";
$result2=  mysqli_query($access);
while ($rowCnvt = mysqli_fetch_array($result2)){ 
  echo $rowCnvt['name'];
} 
                      ?>
                      </td>
                  </tr>
                <?php ++$i; } ?>
                          </table>
                        </div>
                            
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

<script type="text/javascript">
  function displaySubMenu(){
    var x = document.getElementById("actn_btn_menu");
    if (x.style.display === "block") {
      $("#actn_btn_menu").slideUp("slow");
    } else {
      $("#actn_btn_menu").slideDown("slow");
    }
  }

  function displaySubMenu1(ids){
    var x = document.getElementById("tbl_actn_btn_menu"+ids);
    if (x.style.display === "block") {
      $("#tbl_actn_btn_menu"+ids).slideUp("slow");
    } else {
      $(".tbl_actn_btn_menu").slideUp("slow");
      $("#tbl_actn_btn_menu"+ids).slideDown("slow");
    }
  }

  function searchDiv(){
    var x = document.getElementById("search_icon_div");
    if (x.style.display === "block") {
      $("#search_icon_div").slideUp("slow");
    } else {
      $("#search_icon_div").slideDown("slow");
    }
  }

  
</script>