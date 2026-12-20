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
                  $aaa="p_date between '".$_GET['s_date']."' and '".$_GET['e_date']."' and customer like '%".$_GET['customer']."%' and company='".$_SESSION['company']."'";
				  $bbb="p_date between '".$_GET['s_date']."' and '".$_GET['e_date']."' and vendor like '%".$_GET['customer']."%' and company='".$_SESSION['company']."'";
				  $ccc="date between '".$_GET['s_date']."' and '".$_GET['e_date']."' and emp_name like '%".$_GET['customer']."%' and company='".$_SESSION['company']."'";
                  $ddd="date between '".$_GET['s_date']."' and '".$_GET['e_date']."' and name like '%".$_GET['customer']."%' and company='".$_SESSION['company']."'";
                  $eee="name like '%".$_GET['customer']."%'";
              
               $start_date=$_GET['s_date'];  
               $end_date=$_GET['e_date'];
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
//	 if($month <= 3)
//	 {
//	 $pyr = $yr1 -1;
//	 $yr = $pyr+1;
//	 }
//	elseif($month > 3)
//	{
//	$pyr = $yr1;
//	$yr = $pyr +1;
//	}
//				$start_date=$pyr."-04-01";  
//                                $end_date=$yr."-03-31";
                                $customer='%%';
                                $aaa="company='".$_SESSION['company']."' and p_date between '".$start_date."' and '".$end_date."'";
				$bbb="company='".$_SESSION['company']."' and p_date between '".$start_date."' and '".$end_date."'";
				$ccc="company='".$_SESSION['company']."' and date between '".$start_date."' and '".$end_date."'";
				$ddd="company='".$_SESSION['company']."' and date between '".$start_date."' and '".$end_date."'";
				$eee="name like '%%'";
                                
			  }

//echo $customer; echo "====<br>";
//    echo $aaa;echo "====<br>";
//    echo $bbb;echo "====<br>";
//    echo $ccc;echo "====<br>";
//    echo $ddd;echo "====<br>";
//    echo $eee;echo "====<br>";

//****total debtor calculation starts

$qrytrans="(select name as name from customer where company='".$_SESSION['company']."' and $eee) UNION (select name as name from vendor where company='".$_SESSION['company']."' and $eee) UNION (select name as name from employee where company='".$_SESSION['company']."' and $eee)";
$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
$total_debtor=0;
while ($rowtrans = mysql_fetch_array($rstrans))
{
    
		//sales overdraft
		$qry_sale="select sum(od) as od from sales where customer='".$rowtrans['name']."' and $aaa";
		$rs_sale = mysql_query($qry_sale, $db) or die (mysql_error($db));
		$row_sale = mysql_fetch_array($rs_sale);
		$od_sale = $row_sale['od'];
		
		//purchase overdraft
		$qry_purchase="select sum(od) as od from purchase where vendor='".$rowtrans['name']."' and $bbb";
		$rs_purchase = mysql_query($qry_purchase, $db) or die (mysql_error($db));
		$row_purchase = mysql_fetch_array($rs_purchase);
		$od_purchase = 0-$row_purchase['od'];
		
		//expense overdraft
		$qry_expense="select sum(od) as od from emp_expenses where emp_name='".$rowtrans['name']."' and $ccc";
		$rs_expense = mysql_query($qry_expense, $db) or die (mysql_error($db));
		$row_expense = mysql_fetch_array($rs_expense);
		$od_expense = 0-$row_expense['od'];
		
		
		//salary overdraft
		$qry_salary="select sum(payment) as payment, sum(nsc) as nsc from salary where name='".$rowtrans['name']."' and $ddd";
		$rs_salary = mysql_query($qry_salary, $db) or die (mysql_error($db));
		$row_salary = mysql_fetch_array($rs_salary);
		$od_salary = $row_salary['payment'] - $row_salary['nsc'];
		
		//investment and loan overdraft
		$qry_inv="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Investment' or acc_t='Investment OB') and $ddd";
		$rs_inv = mysql_query($qry_inv, $db) or die (mysql_error($db));
		$row_inv = mysql_fetch_array($rs_inv);
		$od_inv = $row_inv['payment']-$row_inv['paid'];
		
		$qry_loan="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Loan Fund' or acc_t='Loan OB') and $ddd";
		$rs_loan = mysql_query($qry_loan, $db) or die (mysql_error($db));
		$row_loan = mysql_fetch_array($rs_loan);
		$od_loan = $row_loan['paid']-$row_loan['payment'];
		
		$debtor = $od_sale + $od_purchase + $od_expense + $od_salary + $od_inv + $od_loan;
	
	if($debtor>0)
	{
		$total_debtor+=$debtor;
	}
	
	
}
 

   ?>
    <!----------------------- Start : Your page Content ----------------------->

    <!-- Content Wrapper. Contains page content -->
    <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="index.php">Accounting & Finance</a></li>
                <li>Recommended Reports</li>
                <li class="active">Trade Receivable(Debtor)</li>
            </ol>
        </section>
        <section class="content-header">
         <div class="row">
         <div class="col-md-4 col-sm-4 col-xs-4">
			<h1>Trade Receivable(Debtor)</h1>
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
                        <form class="mart15" method="get" action="report_recommended_debtor.php?p=1">
                            <div class="col-md-3 no-padding">
                                <div class="form-group">
                                    <input type="hidden" name="p" value="1">
			    						<select name="customer" class="form-control"><option value="%%">Select Debtor Name</option><?php echo $cus; ?></select>
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <input type="text" name="s_date" id="s_date" class="form-control input-sm" placeholder="Select Start Date" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <input type="text" name="e_date" id="e_date" class="form-control input-sm" value="<?php echo date("Y-m-d"); ?>" placeholder="Select End Date" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <input type="submit" name="submit" value="Search" class="btn blue">
                                </div>
                            </div>
							<div class="col-md-4">
                                <div class="form-group">
                                    <button class="btn blue" >Total Debtor Amount: <?php echo $currency." ".number_format($total_debtor,2); ?></button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Trade Receivable(Debtor)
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
					        <th>Debtor Name</th>
                                                <th>Opening Balance(<?php echo $currency; ?>)</th>
                                                <th>Debtor Amount(<?php echo $currency; ?>)</th>
                                                <th>Closing Balance(<?php echo $currency; ?>)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
    <?php
    // --- MAIN QUERY FOR RESULT STARTS HERE

    
    $qrytrans = "(select name as name from customer where company='".$_SESSION['company']."' and $eee) UNION (select name as name from vendor where company='".$_SESSION['company']."' and $eee) UNION (select name as name from employee where company='".$_SESSION['company']."' and $eee) ORDER BY name";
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
    $qrytrans = "(select name as name from customer where company='".$_SESSION['company']."' and $eee) UNION (select name as name from vendor where company='".$_SESSION['company']."' and $eee) UNION (select name as name from employee where company='".$_SESSION['company']."' and $eee) ORDER BY name";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;
    while ($rowtrans = mysql_fetch_array($rstrans)) {
           
		//sales overdraft
		$qry_sale="select sum(od) as od from sales where customer='".$rowtrans['name']."' and $aaa";
		$rs_sale = mysql_query($qry_sale, $db) or die (mysql_error($db));
		$row_sale = mysql_fetch_array($rs_sale);
		$od_sale = $row_sale['od'];
		
		//purchase overdraft
		$qry_purchase="select sum(od) as od from purchase where vendor='".$rowtrans['name']."' and $bbb";
		$rs_purchase = mysql_query($qry_purchase, $db) or die (mysql_error($db));
		$row_purchase = mysql_fetch_array($rs_purchase);
		$od_purchase = 0-$row_purchase['od'];
		
		//expense overdraft
		$qry_expense="select sum(od) as od from emp_expenses where emp_name='".$rowtrans['name']."' and $ccc";
		$rs_expense = mysql_query($qry_expense, $db) or die (mysql_error($db));
		$row_expense = mysql_fetch_array($rs_expense);
		$od_expense = 0-$row_expense['od'];
		
		
		//salary overdraft
		$qry_salary="select sum(payment) as payment, sum(nsc) as nsc from salary where name='".$rowtrans['name']."' and $ddd";
		$rs_salary = mysql_query($qry_salary, $db) or die (mysql_error($db));
		$row_salary = mysql_fetch_array($rs_salary);
		$od_salary = $row_salary['payment'] - $row_salary['nsc'];
		
		//investment and loan overdraft
		$qry_inv="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Investment' or acc_t='Investment OB') and $ddd";
		$rs_inv = mysql_query($qry_inv, $db) or die (mysql_error($db));
		$row_inv = mysql_fetch_array($rs_inv);
		$od_inv = $row_inv['payment']-$row_inv['paid'];
		
		$qry_loan="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Loan Fund' or acc_t='Loan OB') and $ddd";
		$rs_loan = mysql_query($qry_loan, $db) or die (mysql_error($db));
		$row_loan = mysql_fetch_array($rs_loan);
		$od_loan = $row_loan['paid']-$row_loan['payment'];
		
		$debtor = $od_sale + $od_purchase + $od_expense + $od_salary + $od_inv + $od_loan;
	
	if($debtor>0)
	{
		
	
    $yr1 = date("Y");
	 $month = date("m");
	 
	 if($month <= 3)
	 {
	 $pyr = $yr1 -1;
	 $yr = $pyr+1;
	 }
	elseif($month > 3)
	{
	$pyr = $yr1;
	$yr = $pyr +1;
	}
	
	$from_date=$pyr.'-04-01';
	$to_date=$yr.'-03-31';

$qry_ob="select sum(credit) as credit, sum(debit) as debit from opening_blnc where name='".$rowtrans['name']."' and date between '".$from_date."' and '".$to_date."' and company_id='".$_SESSION['company_id']."'";
$rs_ob=mysql_query($qry_ob) or die(mysql_error($db));
$row_ob=mysql_fetch_array($rs_ob);
$ob=$row_ob['credit']-$row_ob['debit'];
$cb=$ob-$debtor;   
    echo"<tr><td>".$rowtrans['name']."</td><td>".$currency." ".number_format($ob,2)."</td><td>".$currency." ".number_format($debtor,2)."</td><td>".$currency." ".number_format($cb,2)."</td></tr>";
    $i++;
}
    }
   
    ?>
                                        </tbody>
                                    </table>
                                </div>

                               <!-- 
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
								-->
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
    <?php
} //end of check login if condition
?>