<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Banking Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	

    if(!empty($_GET['r_page'])){
        $r_page = $_GET['r_page'];
    } else {
        $r_page = "30";
    }
      
         if(date("m")>3)
	{
	$year = date("Y");
	$date = $year."-04-01";
	$cdate = date("Y-m-d");
	}
	else {
	$year = date("Y")-1;
	$date = $year."-04-01";
	$cdate = date("Y-m-d");
	}
	
	$qrytra="select * from customer where company='".$_SESSION['company']."' order by name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $cus='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  
      }
	  
	  $qrytra="select * from vendor where company='".$_SESSION['company']."' order by name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  
      }
	  
	  $qrytra="select * from employee where company='".$_SESSION['company']."' order by name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  
      }
	  
	  $qrytra="select * from expenses where company='".$_SESSION['company']."' order by expense";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['expense'].'">'.$rst['expense'].'</option>';
		  
      }
	  
	  $qrytra="select * from bank where company='".$_SESSION['company']."' order by name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $bank_list='';
	  while($rst = mysql_fetch_assoc($rstr))
      {
          $bank_list.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';	
		  
      }
	  
	  $qrytra="select distinct t_type from bank_trans where company='".$_SESSION['company']."' order by t_type";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $trans_type='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $trans_type.='<option value="'.$rst['t_type'].'">'.$rst['t_type'].'</option>';
      }
	
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 

    
    /*******************************
     * Begin Search Condition Code 
     ********************************/
    if(isset($_GET['submit']))
              {
				$sdate=date('Y-m-d',strtotime($_GET['s_date'])); 
                $edate=date('Y-m-d',strtotime($_GET['e_date']));
						 
                  $aaa="and date between '".$sdate."' and '".$edate."' and name like '%".$_GET['userid']."%' and bank like '%". mysql_real_escape_string($_GET['bank'])."%' and t_type like '". mysql_real_escape_string($_GET['type'])."%' and c_id like '%".$_GET['t_id']."%' and company='".$_SESSION['company']."'";
//                echo $aaa;
                  
                $userid=$_GET['userid'];
                $bank=$_GET['bank'];
                $type=$_GET['type'];
                $tid=$_GET['t_id'];
                
                  $aaa_1="p_date between '".$sdate."' and '".$edate."' and customer like '%".$_GET['userid']."%' and company='".$_SESSION['company']."'";
               $bbb="p_date between '".$sdate."' and '".$edate."' and vendor like '%".$_GET['userid']."%' and company='".$_SESSION['company']."'";
               $ccc="date between '".$sdate."' and '".$edate."' and emp_name like '%".$_GET['userid']."%' and company='".$_SESSION['company']."'";
               $ddd="date between '".$sdate."' and '".$edate."' and name like '%".$_GET['userid']."%' and company='".$_SESSION['company']."'";
               $eee="name like '%".$_GET['customer']."%'";
               
                
              }
              else {
                  $aaa="and date between '".$date."' and '".$cdate."' and company='".$_SESSION['company']."'";
                $sdate=$date;  
                $edate=$cdate;
                $userid='%%';
                $bank='%%';
                $type='%%';
                $tid='%%';
                $yr1 = date("Y");
	 $month = date("m");
	 
          if (date('m') <= 3) {//Upto June 2014-2015
//                   echo  $financial_year = (date('Y')-1) . '-' . date('Y');
                    $start_date = (date('Y')-1)."-04-01";
                    $end_date = date('Y')."-03-31";
//                    $start_date = (date('Y')-1)."-03-31";
//                    $end_date = date('Y')."-04-01";
                } else {//After June 2015-2016
//                    echo $financial_year = date('Y') . '-' . (date('Y') + 1);
                     $start_date = date('Y')."-04-01";
                    $end_date = (date('Y')+1)."-03-31";
//                     $start_date = date('Y')."-03-31";
//                    $end_date = (date('Y')+1)."-04-01";
                } 
                
	
           $customer='%%';         
		$aaa_1="company='".$_SESSION['company']."' and p_date between '".$start_date."' and '".$end_date."'";
		$bbb="company='".$_SESSION['company']."' and p_date between '".$start_date."' and '".$end_date."'";
		$ccc="company='".$_SESSION['company']."' and date between '".$start_date."' and '".$end_date."'";
		$ddd="company='".$_SESSION['company']."' and date between '".$start_date."' and '".$end_date."'";
		$eee="name like '%%'";
              }
    
    /*******************************
     * End Search Condition Code 
     ********************************/
    
 $qrytrans="(select name as name from customer where company='".$_SESSION['company']."' and $eee) UNION (select name as name from vendor where company='".$_SESSION['company']."' and $eee) UNION (select name as name from employee where company='".$_SESSION['company']."' and $eee)";
$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
$total_creditor=0;
while ($rowtrans = mysql_fetch_array($rstrans))
{
    
		//sales overdraft
	$qry_sale="select sum(od) as od from sales where customer='".$rowtrans['name']."' and $aaa_1";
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
		$od_inv = $row_inv['paid'] - $row_inv['payment'];
		
		$qry_loan="select sum(payment) as payment, sum(paid) as paid from borrowing where name='".$rowtrans['name']."'  and (acc_t='Loan Fund' or acc_t='Loan OB') and $ddd";
		$rs_loan = mysql_query($qry_loan, $db) or die (mysql_error($db));
		$row_loan = mysql_fetch_array($rs_loan);
		$od_loan = $row_loan['payment'] - $row_loan['paid'];
		
		$creditor = $od_sale + $od_purchase + $od_expense + $od_salary + $od_inv + $od_loan;
	
	if($creditor>0)
	{
                        $total_creditor+=$creditor;
	}
	
	
}

//****total debtor calculation starts

 $qrytrans="(select name as name from customer where company='".$_SESSION['company']."' and $eee) UNION (select name as name from vendor where company='".$_SESSION['company']."' and $eee) UNION (select name as name from employee where company='".$_SESSION['company']."' and $eee)";
$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
$total_debtor=0;
while ($rowtrans = mysql_fetch_array($rstrans))
{
    
		//sales overdraft
		 $qry_sale="select sum(od) as od from sales where customer='".$rowtrans['name']."' and $aaa_1";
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
 
    /**************************************
     * Begin Total Credit & Debit Code
     **************************************/
    $qrytrans1="select sum(credit) as credit, sum(debit) as debit from bank_trans where (credit <> 0 or debit <> 0 or tds <> 0) $aaa ";
    $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
    $rowtrans1 = mysql_fetch_array($rstrans1);
    $credit=0.00+$rowtrans1['credit'];
    $debit =0.00+$rowtrans1['debit'];
    /**************************************
     * Begin Total Credit & Debit Code
     **************************************/         
              
   
    ?>
    <!----------------------- Start : Your page Content ----------------------->
<script>
$(function() {
$('#s_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date_id').datepick();
$('#e_date_id').datepick();
});
</script>
    <!-- Content Wrapper. Contains page content -->
    <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="index.php"><i class="fa fa-pencil"></i>Accounting & Finance</a></li>
                <li><a href="borrowing_add.php">Add Bank Transactions</a></li>
                <li class="active">Banking Transactions</li>
            </ol>
        </section>
        <section class="content-header">
            <h1>Banking Transactions</h1>
            <ul class="nav navbar-nav navbar-right">
                <li class="cus-btn"><a href="borrowing_add.php"><i class="fa fa-plus"></i></a> </li>
                <!--Add Customer Modal box-->
                <li class="">
                    <!---------------------PRINT STATEMENT : START --------------------------------------->
                    <!------------------------------------------------------------>
                    <form role="form" method="get" action="banking_print.php" target="_blank" style="margin-right:10px;float:right;">
                    <input type='hidden' name='ps_date' value="<?php echo $sdate; ?>">
                    <input type='hidden' name='pe_date' value="<?php echo $edate; ?>">
                    <input type='hidden' name='userid' value="<?php echo $userid; ?>">
                    <input type='hidden' name='bank' value="<?php echo $bank; ?>">
                    <input type='hidden' name='type' value="<?php echo $type; ?>">
                    <input type='hidden' name='tid' value="<?php echo $tid; ?>">
                    <button type="submit" name="submit"  class="dow-btn" style="background-color: #26A69A;" value="Print Lead List"><i class="fa fa-print"></i></button>
                    </form>
                </li>
                
                <li class=""><!--<a href=""><i class="fa fa-download"></i></a></li>-->
                    <form role="form" method="get" action="banking_download.php" style="float:right; margin-right:10px;">
                        <input type="hidden" name="userid" value="<?php echo $_GET['userid']; ?>">
                        <input type="hidden" name="bank" value="<?php echo $_GET['bank']; ?>">
                        <input type="hidden" name="type" value="<?php echo $_GET['type']; ?>">
                        <input type="hidden" name="t_id" value="<?php echo $_GET['t_id']; ?>">
                        <input type="hidden" name="s_date" value="<?php echo $sdate; ?>">
                        <input type="hidden" name="e_date" value="<?php echo $edate; ?>">
                        <button type="submit" name="export" class="dow-btn"  value="Export CDR"><i class="fa fa-download"></i></button>
                    </form>
                </li>
                <!---/ bulk Modal box-->
            </ul>
        </section>
        <!-- BEGIN TAB SECTION-->
      <!---  <section class="tab-sec">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <ul class="nav nav-tabs">
                        
                         <li class="">
                                <a href="borrowing_add.php?p=1">Add Bank Transactions</a>
                            </li>
<!--                         <li class="">
                                <a href="borrowing_list.php?p=1">List Bank Transactions</a>
                            </li>-->
                 <!--       <li class="active">
                                <a href="banking-2.php?p=1">List Bank Transactions</a>
                            </li>
                                                      
                            <li class="">
                                <a href="banking_ob.php?p=1">Add Opening Balance</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>  --->
        <!--END TAB SECTION-->


        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <form class="mart15" method="get" action="banking-2.php?p=1"">
                            <div class="col-md-1 no-padding">
                                <div class="form-group">
                                    <input type="text" name="t_id" id="t_id" class="form-control" placeholder="Tra. ID">
                                </div>
                            </div>
                            <div class="col-md-1 no-padd-rht">
                                <div class="form-group">
                                    <select name="type" id="type" class="form-control" required><option value="%%">Select Trans-Type</option><?php echo $trans_type; ?></select>
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <input type="hidden" name="p" value="1">
				<select name="userid" id="userid" class="form-control" placeholder="Customer Name"><option value="%%">Debited To/Credited From</option><?php echo $cus ?></select>
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <select name="bank" id="bank" class="form-control" placeholder="Bank Details"><option value="%%">Select Bank</option><?php echo $bank_list ?></select>
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <input type="text" name="s_date" id="s_date_id" class="form-control" autocomplete="off" placeholder="Select Start Date">
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <input type="text" name="e_date" id="e_date_id" class="form-control" autocomplete="off" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date">
                                </div>
                            </div>
                            <div class="col-md-1 no-padd-rht">
                                <div class="form-group">
                                    <select class="form-control" name="r_page">
                                        <option value="<?=$r_page;?>"><?=$r_page;?> Records Per Page</option>
                                        <option value="30">30 Records Per Page</option>
                                        <option value="50">50 Records Per Page</option>
                                        <option value="100">100 Records Per Page</option>
                                        <option value="200">200 Records Per Page</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <input type="submit" name="submit" value="Search" class="btn blue">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="col-md-3 no-padd-rht">   
                        <div class="form-group">
                                <button class="btn btn-success">Total Payable Amount: <?php echo $currency.' '.number_format($total_creditor,2); ?></button>
                            </div>
                            </div>
                        <div class="col-md-3 no-padd-rht"> 
                            <div class="form-group">
                                <button class="btn blue">Total Receivable Amount: <?php echo $currency.' '.number_format($total_debtor,2); ?></button>
                            </div>
                            </div>
                        <div class="col-md-3 no-padd-rht">   
                        <div class="form-group">
                                <button class="btn btn-success">Total Credit(Cr): <?php echo $currency.' '.number_format($credit,2); ?></button>
                            </div>
                            </div>
                            <div class="col-md-3 no-padd-rht">
                            <div class="form-group">
                                <button class="btn blue">Total Debit(Dr): <?php echo $currency.' '.number_format($debit,2); ?></button>
                            </div>
                            </div>
                            

                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Banking Logs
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
                                              <th>T-Type</th>
                                                <th>T-id</th>
                                                <th>Bank Name</th>
                                                <th>Date</th>
                                                <th>Mode</th>
                                                <th>Ref No</th>
                                                <th>Credit(Cr)</th>
                                                <th>Debit(Dr)</th>
                                                <th>Closing</th>
                                                <th>Account For</th>
                                                <th>Creditor/Debitor</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
    <?php
    $closing = "0";
    // --- MAIN QUERY FOR RESULT STARTS HERE
    $qrytrans = "select * from bank_trans where (credit <> 0 or debit <> 0 or tds <> 0) $aaa order by date";
    $result1 = mysql_query($qrytrans);
    $a = mysql_num_rows($result1);
    $max = ceil($a / $r_page);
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

    $s = ($p - 1) * $r_page;
    $t = ($r * $r_page);
    $qrytrans = "select * from bank_trans where (credit <> 0 or debit <> 0 or tds <> 0) $aaa order by date ASC limit $s,$r_page";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        
        
        /************************************
         * Begin T_id define code
         ************************************/
        if($rowtrans['trans_id']!='0' && $rowtrans['debit']=='0.00')
	{
		$salesid="select sales_id from sales_trans where sno = '".$rowtrans['trans_id']."' and company='".$_SESSION['company']."'";
      $sales = mysql_query($salesid, $db) or die (mysql_error($db));
	$sale = mysql_fetch_array($sales);
		
		$tid=$sale['sales_id'];
		//$type='Sale';
	}
	elseif($rowtrans['trans_id']!='0' && $rowtrans['credit']=='0.00')
	{
		
		$purchaseid="select purchase_id from purchase_trans where sno = '".$rowtrans['trans_id']."' and company='".$_SESSION['company']."'";
      $purchase = mysql_query($purchaseid, $db) or die (mysql_error($db));
	$purc = mysql_fetch_array($purchase);
		
		$tid=$purc['purchase_id'];
		//$type='Purchase';
	}
	elseif($rowtrans['exp_id']!='0')
	{
		$tid=$rowtrans['exp_id'];
		//$type='Expense';
	}
	elseif($rowtrans['b_id']!='0')
	{
		$tid=$rowtrans['b_id'];
		//$type='Borrowing';
	}
	elseif($rowtrans['salary_id']!='0')
	{
		
		$salaryid="select sal_id from salary_trans where sno = '".$rowtrans['salary_id']."' and company='".$_SESSION['company']."'";
      $salary = mysql_query($salaryid, $db) or die (mysql_error($db));
	$salary = mysql_fetch_array($salary);
		$tid=$salary['sal_id'];
		//$type='Salary';
	}
        /************************************
         * End T_id define code
         ************************************/
        
        $j = (($_REQUEST['p'] - 1) * $r_page) + $i;
        $cno = $rowtrans['sno'];
        echo"<tr><td>".$rowtrans['t_type']."</td>";
        echo"<td>".$rowtrans['c_id']."</td><td>".$rowtrans['bank']."</td>";
        echo"<td>".date('d-m-Y',strtotime($rowtrans['date']))."</td>";
        echo"<td >".$rowtrans['p_mode']."</td>"; 
        echo"<td><span data-toggle='tooltip' data-placement='top' title='".$rowtrans['draft']."'>" .substr($rowtrans['draft'],0, 15). "</span></td>";
        ?>
        <?php if($rowtrans['t_type'] == 'Sale-TDS'){ ?>
            <td><?=round($rowtrans['tds'],2);?></td>
        <?php } else { ?>
            <td><?=round($rowtrans['credit'],2);?></td>
        <?php } ?>
        <?php
        echo"<td>" .round($rowtrans['debit'],2). "</td>";
        ?>
        <td>
            <?php 
            $credit_val = (int) $rowtrans['credit'];
            if($rowtrans['t_type'] == 'Sale-TDS'){
                $credit_val = (int) $rowtrans['tds'];
            } else {
                $credit_val = (int) $rowtrans['credit'];
            }
            $debit_val = (int) $rowtrans['debit'];
            $closing1 = ( $credit_val - $debit_val );
            $closing += $closing1;
            echo round($closing,2);
            ?>
        </td>
        <?php
        echo"<td><span data-toggle='tooltip' data-placement='top' title='".$rowtrans['service']."'>" .substr($rowtrans['service'],0, 15). "</span></td>";
        echo"<td><span data-toggle='tooltip' data-placement='top' title='".$rowtrans['name']."'>" .substr($rowtrans['name'],0, 20). "</span></td>";
        echo "<td>";
        echo "<a href=dlt_banking_log.php?id=".$rowtrans['c_id']."&p=".$_REQUEST['p']."><span class='btn btn-default btn-xs fa fa-trash'></span></a>";
         echo "</td>";
        echo '</tr>';
        $i++;
    }
    ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Model for tacking log entry -->
                                <!-- Download Modal -->
                                <div class="modal fade" id="chatmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">

                                        </div>
                                    </div>
                                </div>
                                <!-- /Model for tracking log entry -->

                                <div class="row">
                                    <div class="col-md-5 col-sm-12">
                                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                                            <?php $start = $s + 1;
                                            if ($a > $start + $r_page) {
                                                $end = $start + ($r_page-1);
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

    <?php
} //end of check login if condition
?>