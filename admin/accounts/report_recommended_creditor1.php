<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Account Audit/My Report/Trade Recievable Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);       
// BEGIN select reports type
  $qry_report="select id,type from acc_report_type";
  $rs_report = mysql_query($qry_report) or die (mysql_error($db));
  $report_type='<option value="">Select Report Type</option>';
   while($row_report = mysql_fetch_assoc($rs_report))
   {
   $report_type.='<option value="'.$row_report['id'].'">'.$row_report['type'].'</option>';
   }
// END select reports type
  $qrytra="select * from services where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $ser='';
    while($rst = mysql_fetch_assoc($rstr))
      {
          $ser.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
    }
    
    $qrytra="(select name as name from customer where company='".$_SESSION['company']."') UNION ALL (select name as name from vendor where company='".$_SESSION['company']."') UNION ALL (select name as name from employee where company='".$_SESSION['company']."') ORDER BY name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $cus='';
    while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
    }
    
        
    $qrytra="select * from bank where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank='';
    
      while($rst = mysql_fetch_assoc($rstr))
      {
          $bank.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';      
      }
  
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 

   
if(isset($_GET['submit']))
              {
              $s_date =$_GET['s_year']."-04-01";
              $e_date =$_GET['e_year']."-03-31";
                  $aaa="p_date between '".$s_date."' and '".$e_date ."' and customer like '%".$_GET['customer']."%' and company='".$_SESSION['company']."'";
          $bbb="p_date between '".$s_date."' and '".$e_date ."' and vendor like '%".$_GET['customer']."%' and company='".$_SESSION['company']."'";
          $ccc="date between '".$s_date."' and '".$e_date ."' and emp_name like '%".$_GET['customer']."%' and company='".$_SESSION['company']."'";
                  $ddd="date between '".$s_date."' and '".$e_date ."' and name like '%".$_GET['customer']."%' and company='".$_SESSION['company']."'";
                  $eee="name like '%".$_GET['customer']."%'";
              
               $start_date=$s_date; //$_GET['s_date'];  
               $end_date=$e_date; //$_GET['e_date'];
               $customer=$_GET['customer'];
               
              }
        else
        {
                              $yr1 = date("Y");
   $month = date("m");
     if (date('m') <= 3) {//Upto June 2014-2015
//                   echo  $financial_year = (date('Y')-1) . '-' . date('Y');
                    $start_date = (date('Y')-1)."-04-01";
                    $end_date = date('Y')."-03-31"; 
                } else {//After June 2015-2016
//                    echo $financial_year = date('Y') . '-' . (date('Y') + 1);
                     $start_date = date('Y')."-04-01";
                    $end_date = (date('Y')+1)."-03-31"; 
                } 
//   if($month <= 3)
//   {
//   $pyr = $yr1 -1;
//   $yr = $pyr+1;
//   }
//  elseif($month > 3)
//  {
//  $pyr = $yr1;
//  $yr = $pyr +1;
//  }
//        $start_date=$pyr."-04-01";  
//                                $end_date=$yr."-03-31";
                $customer='%%';
                                 $aaa="company='".$_SESSION['company']."' and p_date between '".$start_date."' and '".$end_date."'";
        $bbb="company='".$_SESSION['company']."' and p_date between '".$start_date."' and '".$end_date."'";
        $ccc="company='".$_SESSION['company']."' and date between '".$start_date."' and '".$end_date."'";
        $ddd="company='".$_SESSION['company']."' and date between '".$start_date."' and '".$end_date."'";
        $eee="name like '%%'";
                                
        }
//                           echo "<br><br>KKRRR====";
//                echo  $aaa;
//                echo "Testing=====KKRRR<br><br>";
                
//                    $to_date=$start_date;
                    $to_date=date('Y-m', strtotime("-12 months $start_date"))."-01";
                    $from_date=date('Y-m', strtotime("-01 months $start_date"))."-31";
                    
                     $aaa_1="company='".$_SESSION['company']."' and p_date between '".$to_date."' and '".$from_date."'";
                    $bbb_1="company='".$_SESSION['company']."' and p_date between '".$to_date."' and '".$from_date."'";
                    $ccc_1="company='".$_SESSION['company']."' and date between '".$to_date."' and '".$from_date."'";
                    $ddd_1="company='".$_SESSION['company']."' and date between '".$to_date."' and '".$from_date."'";
                    $eee_1="name like '%%'";
          
          /*==== My Code Herer ====*/
          
          $date1 = (date('Y-m-d')-1);

          
                    

                    $start_date15 = (date('Y')+1)."-04-01";
                    $end_date15 = (date('Y')+1)."-03-31"; 

                    $to_date15=date('Y-m', strtotime("-12 months $start_date15"))."-01";
                    $from_date15=date('Y-m', strtotime("-01 months $start_date15"))."-31";
          
          $ddd_12="company='".$_SESSION['company']."' and date between '".$to_date15."' and '".$from_date15."'";


          //======== Current Year Result ======
          $aaa_12="company='".$_SESSION['company']."' and p_date between '".$to_date15."' and '".$from_date15."'";
          $bbb_12="company='".$_SESSION['company']."' and p_date between '".$to_date15."' and '".$from_date15."'";
          $ccc_12="company='".$_SESSION['company']."' and date between '".$to_date15."' and '".$from_date15."'";
          //==========

/*==== My Code Herer ====*/
          
//echo $customer; echo "====<br>";
//    echo $aaa;echo "RKRK====<br>";
//    echo $aaa_1;echo "New RKRK====<br>";
//    echo $bbb;echo "====<br>";
//    echo $ccc;echo "====<br>";
//    echo $ddd;echo "====<br>";
//    echo $eee;echo "====<br>";

//****total debtor calculation starts
/*###
 $qrytrans="(select name as name from customer where company='".$_SESSION['company']."' and $eee) UNION (select name as name from vendor where company='".$_SESSION['company']."' and $eee) UNION (select name as name from employee where company='".$_SESSION['company']."' and $eee)";
$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
$total_debtor=0;
while ($rowtrans = mysql_fetch_array($rstrans))
{
    
    //sales overdraft
    $qry_sale="select sum(od) as od from sales where s_cancel!='cancel' and customer='".$rowtrans['name']."' and $aaa";
    $rs_sale = mysql_query($qry_sale, $db) or die (mysql_error($db));
    $row_sale = mysql_fetch_array($rs_sale);
    $od_sale = 0-$row_sale['od'];
    
    //purchase overdraft
    $qry_purchase="select sum(od) as od from purchase where vendor='".$rowtrans['name']."' and $bbb";
    $rs_purchase = mysql_query($qry_purchase, $db) or die (mysql_error($db));
    $row_purchase = mysql_fetch_array($rs_purchase);
    $od_purchase = $row_purchase['od'];
    
    //expense overdraft
    $qry_expense="select sum(od) as od from emp_expenses where emp_name='".$rowtrans['name']."' and $ccc";
    $rs_expense = mysql_query($qry_expense, $db) or die (mysql_error($db));
    $row_expense = mysql_fetch_array($rs_expense);
    $od_expense = $row_expense['od'];
    
    
    //salary overdraft
    $qry_salary="select sum(payment) as payment, sum(nsc) as nsc from salary where name='".$rowtrans['name']."' and $ddd";
    $rs_salary = mysql_query($qry_salary, $db) or die (mysql_error($db));
    $row_salary = mysql_fetch_array($rs_salary);
    $od_salary = $row_salary['nsc'] - $row_salary['payment'];
    
    //investment and loan overdraft
    $qry_inv="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Investment' or acc_t='Investment OB') and $ddd";
    $rs_inv = mysql_query($qry_inv, $db) or die (mysql_error($db));
    $row_inv = mysql_fetch_array($rs_inv);
    $od_inv = $row_inv['paid']-$row_inv['payment'];
    
    $qry_loan="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Loan Fund' or acc_t='Loan OB') and $ddd";
    $rs_loan = mysql_query($qry_loan, $db) or die (mysql_error($db));
    $row_loan = mysql_fetch_array($rs_loan);
    $od_loan = $row_loan['payment']-$row_loan['paid'];
    
    $debtor = $od_sale + $od_purchase + $od_expense + $od_salary + $od_inv + $od_loan;
                //                ===================Closing====================
                  //sales overdraft
    $qry_sale_1="select sum(od) as od from sales where  s_cancel!='cancel' and customer='".$rowtrans['name']."' and $aaa_1";
    $rs_sale_1 = mysql_query($qry_sale_1, $db) or die (mysql_error($db));
    $row_sale_1 = mysql_fetch_array($rs_sale_1);
    $od_sale_1 = 0-$row_sale_1['od'];
//    echo ":old Bal";
    //purchase overdraft
    $qry_purchase_1="select sum(od) as od from purchase where vendor='".$rowtrans['name']."' and $bbb_1";
    $rs_purchase_1 = mysql_query($qry_purchase_1, $db) or die (mysql_error($db));
    $row_purchase_1 = mysql_fetch_array($rs_purchase_1);
    $od_purchase_1 = $row_purchase_1['od'];
    
    //expense overdraft
    $qry_expense_1="select sum(od) as od from emp_expenses where emp_name='".$rowtrans['name']."' and $ccc_1";
    $rs_expense_1 = mysql_query($qry_expense_1, $db) or die (mysql_error($db));
    $row_expense_1 = mysql_fetch_array($rs_expense_1);
    $od_expense_1 = $row_expense_1['od'];
    
    
    //salary overdraft
    $qry_salary_1="select sum(payment) as payment, sum(nsc) as nsc from salary where name='".$rowtrans['name']."' and $ddd_1";
    $rs_salary_1 = mysql_query($qry_salary_1, $db) or die (mysql_error($db));
    $row_salary_1 = mysql_fetch_array($rs_salary_1);
    $od_salary_1 = $row_salary_1['nsc'] - $row_salary_1['payment'];
    
    //investment and loan overdraft
    $qry_inv_1="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Investment' or acc_t='Investment OB') and $ddd_1";
    $rs_inv_1 = mysql_query($qry_inv_1, $db) or die (mysql_error($db));
    $row_inv_1 = mysql_fetch_array($rs_inv_1);
    $od_inv_1 = $row_inv_1['paid']-$row_inv_1['payment'];
    
     $qry_loan_1="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Loan Fund' or acc_t='Loan OB') and $ddd_1";
    $rs_loan_1 = mysql_query($qry_loan_1, $db) or die (mysql_error($db));
    $row_loan_1 = mysql_fetch_array($rs_loan_1);
    $od_loan_1 = $row_loan_1['payment']-$row_loan_1['paid'];
//    echo "<br><br<br><br>";
    $debtor_1 = $od_sale_1 + $od_purchase_1 + $od_expense_1 + $od_salary_1 + $od_inv_1 + $od_loan_1;
  
//                ===================Closing====================
  
  if(($debtor>0) || ($debtor_1>0))
  {
            $rtw =$debtor+$debtor_1;
    $total_debtor+=$rtw;
  }
  
  
}

*/

   ?>
    <!----------------------- Start : Your page Content ----------------------->

    <!-- Content Wrapper. Contains page content -->
    <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="index.php">Accounting & Finance</a></li>
                <li>Recommended Reports</li>
                <li class="active">Trade Payable(Creditor)</li>
            </ol>
        </section>
        <section class="content-header">
         <div class="row">
         <div class="col-md-4 col-sm-4 col-xs-4">
      <h1>Trade Payable(Creditor)</h1>
     </div>
     <div class="col-md-8 col-sm-8 col-xs-8">
       <ul class="nav navbar-nav navbar-right">
                <!--Add Customer Modal box-->
                <li class="">
                    <!---------------------PRINT STATEMENT : START --------------------------------------->
                    <!------------------------------------------------------------>
                    <form role="form" method="get" action="report_recommended_debtor_print.php" target="_blank" style="margin-right:10px;float:right;">
                        <input type='hidden' name='ps_date' value="<?php echo $start_date; ?>">
            <input type='hidden' name='pe_date' value="<?php echo $end_date; ?>">
            <input type='hidden' name='customer' value="<?php echo $customer; ?>">
                        <button type="submit" name="submit"  class="dow-btn" style="background-color: #26A69A;" value="Print Lead List"><i class="fa fa-print"></i></button>
                    </form>
                </li>
                
             </ul>
      <form class="mart15" method="post" action="report_select.php" style="float:right; width:90%">
          <div class="col-md-5">
            <div class="form-group">
              <select class="form-control" onchange="selectReport(this.value)" required>
              <?php echo $report_type; ?>
              </select>
            </div>
          </div>
          <div class="col-md-7">
            <div class="form-group">
              <select name="select_report" id="select_report" class="form-control" onchange="this.form.submit()" required>
              </select>
            </div>
          </div>
    </form>
    

       </div>
    </div>       
    </section>
        <!-- BEGIN TAB SECTION-->
        <!--
    <section class="tab-sec">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                       <ul class="nav nav-tabs">
              <li class="active">
              <a href="report_recommended.php">Recommended Reports</a>
              </li>
              <li>
              <a href="report_management.php?p=1">Analytical Reports</a>
              </li>
              <li>
              <a href="report_receivable.php?p=1">Manage Receivable Account</a>
              </li>
                      <li>
              <a href="report_payable.php?p=1">Manage Payable Account</a>
              </li>
              <li>
              <a href="report_payee.php?p=1">Payroll Reports</a>
              </li>
            </ul>
                    </div>
                </div>
            </div>
        </section>
    -->
        <!--END TAB SECTION-->


        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <form class="mart15" method="get" action="report_recommended_creditor1.php?p=1">
                             <div class="col-md-2 no-padding">
                                <div class="form-group">
                                    <input type="hidden" name="p" value="1">
                                    <select name="customer" class="form-control" id="select-box">
                                        <option value="%%">Select Creditor Name</option>
                                            <?php echo $cus; ?>
                                    </select>
                                </div>
                            </div> 
                            <div class="form-group col-xs-2 col-sm-2 col-md-2">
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
                            <div class="form-group col-xs-2 col-sm-2 col-md-2">
                                <input type="text" name="e_year" id="e_year" class="form-control" readonly="true" value="<?php echo $yre+1;?>" placeholder="Select Year">
                            </div>
                            <div class="form-group col-xs-2 col-sm-2 col-md-2">
                                <input type="submit" name="submit" value="Submit" class="btn btn-block btn-primary">
                            </div>
 
                            <div class="col-md-4">
                                <!--<div class="form-group">
                                    <button class="btn blue" >Total Credit Amount: <?php //echo $currency." ".number_format($total_debtor,2); ?></button>
                                </div>-->
                            </div>
                        </form>
                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Trade Payable(Creditor)
                                </div>
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="table-scrollable" style="overflow-x:scroll;">
                                    <table class="table table-hover" id="lead_info">
                                        <thead>
                                            <tr>
                                                <th>Creditor Name </th>
                                                <th>Opening Balance(<?php echo $currency; ?>)</th>
                                                <th>Credit Amount(<?php echo $currency; ?>)</th>
                                                <th>Closing Balance(<?php echo $currency; ?>)</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
    <?php
    // --- MAIN QUERY FOR RESULT STARTS HERE

    
    $qrytrans = "(select name as name from customer where company='".$_SESSION['company']."' and $eee) UNION (select name as name from vendor where company='".$_SESSION['company']."' and $eee) UNION (select name as name from employee where company='".$_SESSION['company']."' and $eee) ORDER BY name";
    //$qrytrans = "select name as name from customer where company='".$_SESSION['company']."' and $eee";
    $result1 = mysql_query($qrytrans);
    $a = mysql_num_rows($result1);
    $max = ceil($a / 15);
    if (isset($_GET['p'])) {
        if ($_GET['p'] < 1) {
            $p = 1;
        } else {
            $p = $_REQUEST['p'];
        }
    } else {
        $p = 1;
    }

    if ($p >= $max) {
        if ($p == 1) {
            $q = $r = 1;
        } else {
            $q = $p - 1;
            $r = $p;
        }
    } elseif ($p == "1") {
        $q = $p;
        $r = $p;
    } else {
        $q = $p - 1;
        $r = $p;
    }

    $s = ($p - 1) * 15;
    $t = ($r * 15);
    $qrytrans = "(select name as name,sno from customer where company='".$_SESSION['company']."' and $eee) UNION (select name as name,sno from vendor where company='".$_SESSION['company']."' and $eee) UNION (select name as name,sno from employee where company='".$_SESSION['company']."' and $eee) ORDER BY name LIMIT $s, 15";
    //$qrytrans = "select name as name,sno from customer where company='".$_SESSION['company']."' and $eee ORDER BY name LIMIT $s, 15";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;
    while ($rowtrans = mysql_fetch_array($rstrans)) {
           
    //sales overdraft
    $qry_sale="select sum(od) as od from sales where  s_cancel!='cancel' and customer='".$rowtrans['name']."' and $aaa";
    $rs_sale = mysql_query($qry_sale, $db) or die (mysql_error($db));
    $row_sale = mysql_fetch_array($rs_sale);
     $od_sale = 0-$row_sale['od'];
//    echo ":New Bal";
    //purchase overdraft
    $qry_purchase="select sum(od) as od from purchase where vendor='".$rowtrans['name']."' and $bbb";
    $rs_purchase = mysql_query($qry_purchase, $db) or die (mysql_error($db));
    $row_purchase = mysql_fetch_array($rs_purchase);
    $od_purchase = $row_purchase['od'];
    
    //expense overdraft
    $qry_expense="select sum(od) as od from emp_expenses where emp_name='".$rowtrans['name']."' and $ccc";
    $rs_expense = mysql_query($qry_expense, $db) or die (mysql_error($db));
    $row_expense = mysql_fetch_array($rs_expense);
    $od_expense = $row_expense['od'];
    
    
    //salary overdraft
    $qry_salary="select sum(payment) as payment, sum(nsc) as nsc from salary where name='".$rowtrans['name']."' and $ddd";
    $rs_salary = mysql_query($qry_salary, $db) or die (mysql_error($db));
    $row_salary = mysql_fetch_array($rs_salary);
    $od_salary = $row_salary['nsc'] - $row_salary['payment'];
    
    //investment and loan overdraft
    $qry_inv="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Investment' or acc_t='Investment OB') and $ddd";
    $rs_inv = mysql_query($qry_inv, $db) or die (mysql_error($db));
    $row_inv = mysql_fetch_array($rs_inv);
    $od_inv = $row_inv['paid']-$row_inv['payment'];
    
    $qry_loan="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Loan Fund' or acc_t='Loan OB') and $ddd";
    $rs_loan = mysql_query($qry_loan, $db) or die (mysql_error($db));
    $row_loan = mysql_fetch_array($rs_loan);
    $od_loan = $row_loan['payment']-$row_loan['paid'];
    
    // Giver / Reciver overdraft
    $qry_giv_rec1="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and acc_t='Giver/Receiver OB' and type='1' and $ddd";
    $rs_giver_revr_run2 = mysql_query($qry_giv_rec1, $db) or die (mysql_error($db));
    $rs_giver_revr_run11 = mysql_fetch_array($rs_giver_revr_run2);
    $od_giver_reciver1 = $rs_giver_revr_run11['payment']-$rs_giver_revr_run11['paid'];

    $qry_giv_rec12="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and acc_t='Giver/Receiver OB' and type='2' and $ddd";
    $rs_giver_revr_run22 = mysql_query($qry_giv_rec12, $db) or die (mysql_error($db));
    $rs_giver_revr_run112 = mysql_fetch_array($rs_giver_revr_run22);
    $od_giver_reciver2 = $rs_giver_revr_run112['paid']-$rs_giver_revr_run112['payment'];

    // paid - payment condition with creditor  (type-1)
    // payment - paid condition with debtor  (type-2)

    
    
    $debtor = $od_sale + $od_purchase + $od_expense + $od_salary + $od_inv + $od_loan + $od_giver_reciver1 + $od_giver_reciver2;

  
//                ===================Closing====================
                  //sales overdraft
    $qry_sale_1="select sum(od) as od from sales where  s_cancel!='cancel' and customer='".$rowtrans['name']."' and $aaa_1";
    $rs_sale_1 = mysql_query($qry_sale_1, $db) or die (mysql_error($db));
    $row_sale_1 = mysql_fetch_array($rs_sale_1);
    $od_sale_1 = 0-$row_sale_1['od'];
//    echo ":old Bal";
    //purchase overdraft
    $qry_purchase_1="select sum(od) as od from purchase where vendor='".$rowtrans['name']."' and $bbb_1";
    $rs_purchase_1 = mysql_query($qry_purchase_1, $db) or die (mysql_error($db));
    $row_purchase_1 = mysql_fetch_array($rs_purchase_1);
    $od_purchase_1 = $row_purchase_1['od'];
    
    //expense overdraft
    $qry_expense_1="select sum(od) as od from emp_expenses where emp_name='".$rowtrans['name']."' and $ccc_1";
    $rs_expense_1 = mysql_query($qry_expense_1, $db) or die (mysql_error($db));
    $row_expense_1 = mysql_fetch_array($rs_expense_1);
    $od_expense_1 = $row_expense_1['od'];
    
    
    //salary overdraft
    $qry_salary_1="select sum(payment) as payment, sum(nsc) as nsc from salary where name='".$rowtrans['name']."' and $ddd_1";
    $rs_salary_1 = mysql_query($qry_salary_1, $db) or die (mysql_error($db));
    $row_salary_1 = mysql_fetch_array($rs_salary_1);
    $od_salary_1 = $row_salary_1['nsc'] - $row_salary_1['payment'];
    
    //investment and loan overdraft
    $qry_inv_1="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Investment' or acc_t='Investment OB') and $ddd_12";
    $rs_inv_1 = mysql_query($qry_inv_1, $db) or die (mysql_error($db));
    $row_inv_1 = mysql_fetch_array($rs_inv_1);
    $od_inv_1 = $row_inv_1['paid']-$row_inv_1['payment'];
    
     $qry_loan_1="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Loan Fund' or acc_t='Loan OB') and $ddd_12";
    $rs_loan_1 = mysql_query($qry_loan_1, $db) or die (mysql_error($db));
    $row_loan_1 = mysql_fetch_array($rs_loan_1);
    $od_loan_1 = $row_loan_1['payment']-$row_loan_1['paid'];
    
    // Giver / Reciver overdraft
    $qry_giv_rec="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and acc_t='Giver/Receiver OB' and type='1' and $ddd_12";
    $rs_giver_revr_run = mysql_query($qry_giv_rec, $db) or die (mysql_error($db));
    $rs_giver_revr_run1 = mysql_fetch_array($rs_giver_revr_run);
    $od_giver_reciver = $rs_giver_revr_run1['payment']-$rs_giver_revr_run1['paid'];

    $qry_giv_rec5="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and acc_t='Giver/Receiver OB' and type='2' and $ddd_12";
    $rs_giver_revr_run5 = mysql_query($qry_giv_rec5, $db) or die (mysql_error($db));
    $rs_giver_revr_run15 = mysql_fetch_array($rs_giver_revr_run5);
    $od_giver_reciver5 = $rs_giver_revr_run15['paid']-$rs_giver_revr_run15['payment'];

    // paid - payment condition with creditor  (type-1)
    // payment - paid condition with debtor  (type-2)

     $debtor_1 = $od_sale_1 + $od_purchase_1 + $od_expense_1 + $od_salary_1 + $od_inv_1 + $od_loan_1 + $od_giver_reciver + $od_giver_reciver5; //echo '<br>';
  
//===================Closing====================


/* ======== Find debtor_1 of prevevious finacial year for display dabtor Amount =====*/

          //sales overdraft
    $qry_sale_2="select sum(od) as od from sales where  s_cancel!='cancel' and customer='".$rowtrans['name']."' and $aaa_1";
    $rs_sale_2 = mysql_query($qry_sale_2, $db) or die (mysql_error($db));
    $row_sale_2 = mysql_fetch_array($rs_sale_2);
    $od_sale_2 = 0-$row_sale_2['od'];
//    echo ":old Bal";
    //purchase overdraft
    $qry_purchase_2="select sum(od) as od from purchase where vendor='".$rowtrans['name']."' and $bbb_1";
    $rs_purchase_2 = mysql_query($qry_purchase_2, $db) or die (mysql_error($db));
    $row_purchase_2 = mysql_fetch_array($rs_purchase_2);
    $od_purchase_2 = $row_purchase_2['od'];
    
    //expense overdraft
    $qry_expense_2="select sum(od) as od from emp_expenses where emp_name='".$rowtrans['name']."' and $ccc_1";
    $rs_expense_2 = mysql_query($qry_expense_2, $db) or die (mysql_error($db));
    $row_expense_2 = mysql_fetch_array($rs_expense_2);
    $od_expense_2 = $row_expense_2['od'];
    
    
    //salary overdraft
    $qry_salary_2="select sum(payment) as payment, sum(nsc) as nsc from salary where name='".$rowtrans['name']."' and $ddd_1";
    $rs_salary_2 = mysql_query($qry_salary_2, $db) or die (mysql_error($db));
    $row_salary_2 = mysql_fetch_array($rs_salary_2);
    $od_salary_2 = $row_salary_2['nsc'] - $row_salary_2['payment'];
    
    //investment and loan overdraft
    $qry_inv_2="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Investment' or acc_t='Investment OB') and $ddd_1";
    $rs_inv_2 = mysql_query($qry_inv_2, $db) or die (mysql_error($db));
    $row_inv_2 = mysql_fetch_array($rs_inv_2);
    $od_inv_2 = $row_inv_2['paid']-$row_inv_2['payment'];
    
     $qry_loan_2="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Loan Fund' or acc_t='Loan OB') and $ddd_1";
    $rs_loan_2 = mysql_query($qry_loan_2, $db) or die (mysql_error($db));
    $row_loan_2 = mysql_fetch_array($rs_loan_2);
    $od_loan_2 = $row_loan_2['payment']-$row_loan_2['paid'];
    
    // Giver / Reciver overdraft
    $qry_giv_rec2="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and acc_t='Giver/Receiver OB' and type='1' and $ddd_1";
    $rs_giver_revr_run2 = mysql_query($qry_giv_rec2, $db) or die (mysql_error($db));
    $rs_giver_revr_run12 = mysql_fetch_array($rs_giver_revr_run2);
    $od_giver_reciver2 = $rs_giver_revr_run12['payment']-$rs_giver_revr_run12['paid'];

    $qry_giv_rec3="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and acc_t='Giver/Receiver OB' and type='2' and $ddd_1";
    $rs_giver_revr_run3 = mysql_query($qry_giv_rec3, $db) or die (mysql_error($db));
    $rs_giver_revr_run13 = mysql_fetch_array($rs_giver_revr_run3);
    $od_giver_reciver3 = $rs_giver_revr_run13['paid']-$rs_giver_revr_run13['payment'];

     $debtor_2 = $od_sale_2 + $od_purchase_2 + $od_expense_2 + $od_salary_2 + $od_inv_2 + $od_loan_2 + $od_giver_reciver2 + $od_giver_reciver3;


/* ======== Find debtor_1 of prevevious finacial year for display dabtor Amount #END =====*/
  ####if(($debtor>0) || ($debtor_1>0)){
    
  
//    $yr1 = date("Y");
//   $month = date("m");
//   
//   if($month <= 3)
//   {
//   $pyr = $yr1 -1;
//   $yr = $pyr+1;
//   }
//  elseif($month > 3)
//  {
//  $pyr = $yr1;
//  $yr = $pyr +1;
//  }
//  
//  $from_date=$start_date; //$pyr.'-04-01';
////  $to_date=$yr.'-03-31';
//  $to_date=date('Y-m', strtotime("-13 months $start_date"))."-31";//$yr.'-03-31';
//
//echo $qry_ob="select sum(credit) as credit, sum(debit) as debit from opening_blnc where name='".$rowtrans['name']."' and date between '".$from_date."' and '".$to_date."' and company_id='".$_SESSION['company_id']."'";
//$rs_ob=mysql_query($qry_ob) or die(mysql_error($db));
//$row_ob=mysql_fetch_array($rs_ob);
//$ob=$row_ob['credit']-$row_ob['debit'];
//$cb=$ob-$debtor; 
// if ( ($debtor>0) || ($debtor_1>0)) {
 
    echo"<tr><td>".$rowtrans['name']."</td>"
//            . "<td>".$currency." ".number_format($ob,2)."</td>"
            . "<td>".$currency." ".number_format($debtor_1,2)."</td>"
            . "<td>".$currency." ".number_format($debtor+$debtor_2,2)."</td>"
            . "<td>".$currency." ".number_format($debtor+$debtor_2,2)."</td>"
            . "<td><a href='debtor_log.php?id=".$rowtrans['sno']."&name=".$rowtrans['name']."&p=1'  class='btn btn-default btn-xs'  title='Add Log'><i class='fa fa-file-text'></i></a></td>"
//            . "<td>".$currency." ".number_format($cb,2)."</td>"
            . "</tr>";
    $i++;
// }
}
      
    ?>
                                        </tbody>
                                    </table>

                                </div>

                                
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
                                <center><button class="btn btn-danger" id="loaddata" onclick="loadData(0)">Load More...</button></center>
                            </div>
                        </div>

                        <!--END SAMPLE TABLE PORTLET-->
                    </div>


                </div>
            </div>
        </section>
        <!--END TAB INFO-->
    </div>
    <!-- End : Your page Content -->
                                                <?php include_once("footer.php"); ?>
<script>
function selectReport(str) {
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("select_report").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","selectReport.php?q="+str,true);
        xmlhttp.send();
    }
}
$(document).ready(function () {
   
$('#s_date').datepick({dateFormat: 'yyyy-mm-dd'}); 
$('#s_date').datepick();
$('#e_date').datepick({dateFormat: 'yyyy-mm-dd'}); 
$('#e_date').datepick();

}); 
</script>
<script>
function sum() {
            var txtFirstNumberValue = document.getElementById('s_year').value;
            
            var result = parseFloat(txtFirstNumberValue) + 1;
            if (!isNaN(result)) {
                document.getElementById('e_year').value = result;
            }
        }
</script>


<script type="text/javascript">
   
    function loadData(nmbrs){
        var nmbrs = nmbrs;
        var newpage = (nmbrs + 1);

        $.ajax({    
            type: "GET",
            url: "ajax/text2.php?page="+newpage,             
            dataType: "html",                  
            success: function(data){ 
                $("#lead_info tbody").append(data); 
            }
        });

        var clickfun = $("#loaddata").attr("onClick");
        var funname = clickfun.substring(0,clickfun.indexOf("("));
        $("#loaddata").attr("onclick",funname+"("+newpage+")");
    }

</script>



    <?php
} //end of check login if condition
?>

<script type="text/javascript">
   $(document).ready(function(){

    // Load Table Data
    $("#select-box").change(function(){
      var customer = $(this).val();
      $("#lead_info tbody").html("");
      if (customer=="") {
      $("#lead_info tbody").html("");
      }else{
        $.ajax({
            method: "GET",
            url: "ajax/text2.php?customer="+customer,           
            dataType: "html", 
            
          success : function(data){

            $("#lead_info tbody").append(data);
            console.log("hii");
          }
        });
      }
    })
  });
</script>
