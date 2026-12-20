<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/My Account Chart Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
	
	 $qryacc_n="select * from account_name where name<>''";
      $rsacc_n = mysql_query($qryacc_n) or die (mysql_error($db));
      $acc_n='';
	  while($rowacc_n = mysql_fetch_assoc($rsacc_n))
      {
          $acc_n.='<option title="'.$rowacc_n['tooltip'].'" value="'.$rowacc_n['name'].'">'.$rowacc_n['name'].'</option>';
	  }
	 
	  $qryacc_t="select * from account_type where name<>''";
      $rsacc_t = mysql_query($qryacc_t) or die (mysql_error($db));
      $acc_t='';
	  while($rowacc_t = mysql_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option title="'.$rowacc_t['tooltip'].'" value="'.$rowacc_t['sno'].'">'.$rowacc_t['name'].'</option>';
	  }
	  
	  
	
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 


    ?>
    <!----------------------- Start : Your page Content ----------------------->

<script>
function showUser1(str) {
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
                document.getElementById("acc_n").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getuser1.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>

		<script>
function showUser(str) {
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
                document.getElementById("acc_n").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getuser.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>
 <script>
$(function() {
$('#p_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#p_date').datepick();
$('#e_date').datepick();
});
</script>
    <!-- Content Wrapper. Contains page content -->
    <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="index.php"><i class="fa fa-home"></i>Accounting & Finance</a></li>
                <li class="active">My Account Notes</li>
            </ol>
        </section>
        <section class="content-header">
            <h1>My Account Notes</h1>
            <ul class="nav navbar-nav navbar-right">
                <!--Add Customer Modal box-->
                <li class="cus-btn"><a data-toggle="modal" data-target="#myModal" href=""><i class="fa fa-plus"></i></a>
              <!-- Modal -->
              <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header cus-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                      <h4 class="modal-title" id="myModalLabel">Add New Account</h4>
                    </div>
                    <div class="modal-body mart15">
                      <form class="form-horizontal" id="cusRes" action="add_acc_note.php?p=1" method="post"><!----------- STARTS : ADD CUSTOMER FORM ----------->
                        <div class="form-body">
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Select Account Type</label>
                            <div class="col-md-8">
                              <select name="acc_t" id="acc_t" class="form-control" onchange="showUser(this.value)" placeholder="Select Account Type" required><option value="">-- Select Account Type --</option><?php echo $acc_t ?></select>
								<span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 25px; top: 5px;" id="span_name"></span><!---Alredy exists  ! -->
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Select Account Name</label>
                            <div class="col-md-8">
                                <select name="acc_n" id="acc_n" class="form-control" placeholder="Select Account Name" required><option value="">-- Select Account Name --</option><?php echo $acc_n ?></select>
								<span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_userid"></span>
                           </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Amount(<?php echo $currency; ?>)</label>
                            <div class="col-md-8">
                                 <input type="text" name="acc_blnc" id="acc_blnc" class="form-control" placeholder="Amount(<?php echo $currency; ?>)" required>
								<span style="color:red; position:absolute;color: green;position: absolute;font-size: 11px;z-index: 17;  right: 45px; top: 5px;" id="span_contact"></span>
                             </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Select Date</label>
                            <div class="col-md-8">
                                <input type="date" name="s_date" id="s_date" class="form-control" autocomplete="off" placeholder="Select Date" required>
								<span style="display:none;font-weight:bold; position:absolute;color: white;border-radius:12px;position: absolute;font-size: 12px;background-color:grey;z-index: 17;  right: 25px; top: 5px;padding:4px;" id="span_email"></span>
                            </div>
                          </div>
                         <div class="form-group mart30">
                            <div class="form-action">
                              <div class="col-md-offset-2 col-md-9">
                                <input type="reset" id="reset" class="btn btn-circle default">
                                <input type="submit" name="submit" class="btn btn-circle blue" value="Add Account">
								
                              </div>
                            </div>
                          </div>
                        </div>
                      </form><!----------------------------- End : ADD CUSTOMER FORM ----------------->
                    </div>
                  </div>
                </div>
              </div>
            </li>
            </ul>
        </section>
        <!-- BEGIN TAB SECTION-->
        <section class="tab-sec">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <ul class="nav nav-tabs">
                            <li class="active">
                                <a href="acc_chart.php?p=1">My Account Notes</a>
                            </li>
                            <li class="">
                                <a href="acc_fund.php?p=1">Allocate Fund to Accounts</a>
                            </li>
                            
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <!--END TAB SECTION-->


        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <form class="mart15" method="get" action="acc_chart.php?p=1">
                            <div class="col-md-3 no-padding">
                                <div class="form-group">
                                    <select name="acc_t" id="acc_t" class="form-control" onchange="showUser1(this.value)"><option value="%%">-- Account Type --</option><?php echo $acc_t ?></select>
                                </div>
                            </div>
                            <div class="col-md-3 no-padd-rht">
                                <div class="form-group">
                                 <input type="hidden" name="p" value="1">
									<select name="acc_n" id="acc_n" class="form-control" ><option value="%%">-- Account Name --</option><?php echo $acc_n ?></select>
			    				</div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <input type="hidden" name="p" value="1">
                                   <input type="text" name="p_date" id="p_date" class="form-control" placeholder="Select Start Date">
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date">
                                </div>
                            </div>
                           
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="submit" name="submit" value="Search" class="btn blue">
                                </div>
                            </div>
                        </form>
                    </div>
                    
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>My Account Notes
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
                                              <th>Account Type</th>
                                                <th>Account Name</th>
                                                <th>USM Balance</th>
                                            </tr>
                                        </thead>
                                        <tbody>
    <?php
    // --- MAIN QUERY FOR RESULT STARTS HERE

   if(isset($_GET['submit']))
              {
		$p_date = date('Y-m-d',strtotime($_GET['p_date']));
		
		if(isset($_GET['e_date']))
		{
		$e_date = date('Y-m-d',strtotime($_GET['e_date']));
		}
		else
		{
		$e_date = date('Y-m-d');
		}						  
				  $qry5="select * from account_type where sno='".$_GET['acc_t']."'";
					$rs5 = mysql_query($qry5, $db) or die (mysql_error($db));
					$row5 = mysql_fetch_assoc($rs5);
				  
                  $aaa="and date between '".$p_date."' and '".$e_date."' and company='".$_SESSION['company']."'";
				   $bbb="and p_date between '".$p_date."' and '".$e_date."' and company='".$_SESSION['company']."'";
				   $ccc="and date between '".$p_date."' and '".$e_date."' and company='".$_SESSION['company']."'";
                  $ddd="and date between '".$p_date."' and '".$e_date."' and acc_name like '%".$_GET['acc_n']."%' and acc_type like '%". mysql_real_escape_string($row5['name'])."%' and company='".$_SESSION['company']."'";
              }
              else {
                  $aaa="and company='".$_SESSION['company']."'";
				  $bbb="and company='".$_SESSION['company']."'";
				  $ccc="and company='".$_SESSION['company']."'";
				  $ddd="and company='".$_SESSION['company']."'";
                
              }

$qrytrans1="select sum(amount) as credit, sum(debit) as debit from profit_loss where acc_type='Equity' $aaa";
      $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
	$rowtrans1 = mysql_fetch_array($rstrans1);
$equity=$rowtrans1['credit']-$rowtrans1['debit'];

$qrytrans2="select sum(amount) as credit, sum(debit) as debit from profit_loss where (acc_type='Income' or acc_type='Other Income') $aaa";
      $rstrans2 = mysql_query($qrytrans2, $db) or die (mysql_error($db));
	$rowtrans2 = mysql_fetch_array($rstrans2);
$income=$rowtrans2['credit']-$rowtrans2['debit'];

$qrytrans3="select sum(amount) as credit, sum(debit) as debit from profit_loss where (acc_type='Current Assets' or acc_type='Bank') $aaa";
      $rstrans3 = mysql_query($qrytrans3, $db) or die (mysql_error($db));
	$rowtrans3 = mysql_fetch_array($rstrans3);
$bank=$rowtrans3['credit']-$rowtrans3['debit'];

$qrytrans4="select sum(amount) as credit, sum(debit) as debit from profit_loss where (acc_type='Fixed Assets' or acc_type='Non-Current Assets') $aaa";
      $rstrans4 = mysql_query($qrytrans4, $db) or die (mysql_error($db));
	$rowtrans4 = mysql_fetch_array($rstrans4);
$nasset=$rowtrans4['credit']-$rowtrans4['debit'];

$qrytrans5="select sum(amount) as credit, sum(debit) as debit from profit_loss where acc_type='Current Liabilities' $aaa";
      $rstrans5 = mysql_query($qrytrans5, $db) or die (mysql_error($db));
	$rowtrans5 = mysql_fetch_array($rstrans5);
$liabilities=$rowtrans5['credit']-$rowtrans5['debit'];

$qrytrans6="select sum(amount) as credit, sum(debit) as debit from profit_loss where acc_type='Non Current Liabilities' $aaa";
      $rstrans6 = mysql_query($qrytrans6, $db) or die (mysql_error($db));
	$rowtrans6 = mysql_fetch_array($rstrans6);
$nliabilities=$rowtrans6['credit']-$rowtrans6['debit'];

$qrytrans7="select sum(amount) as credit, sum(debit) as debit from profit_loss where (acc_type='Other Expenses' or acc_type='Expenses') $aaa";
      $rstrans7 = mysql_query($qrytrans7, $db) or die (mysql_error($db));
	$rowtrans7 = mysql_fetch_array($rstrans7);
$expense=$rowtrans7['credit']-$rowtrans7['debit'];


$qrytrans1="select sum(amount) as income from profit_loss where acc_type='Income' $aaa";
      $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
	$rowtrans1 = mysql_fetch_array($rstrans1);
$income = $rowtrans1['income'];

$qrytrans2="select sum(amount) as oth_income from profit_loss where acc_type='Other Income' $aaa";
      $rstrans2 = mysql_query($qrytrans2, $db) or die (mysql_error($db));
	$rowtrans2 = mysql_fetch_array($rstrans2);
$oth_income = $rowtrans2['oth_income'];

$profit = $income + $oth_income;

$qrytrans3="select sum(amount) as expenses from profit_loss where acc_type='Expenses' $aaa";
      $rstrans3 = mysql_query($qrytrans3, $db) or die (mysql_error($db));
	$rowtrans3 = mysql_fetch_array($rstrans3);
$expenses = $rowtrans3['expenses'];

$qrytrans4="select sum(amount) as oth_expenses from profit_loss where acc_type='Other Expenses' $aaa";
      $rstrans4 = mysql_query($qrytrans4, $db) or die (mysql_error($db));
	$rowtrans4 = mysql_fetch_array($rstrans4);
$oth_expenses = $rowtrans4['oth_expenses'];


$qrytrans5="select sum(amount) as purchase from profit_loss where acc_type='Purchase' $aaa";
      $rstrans5 = mysql_query($qrytrans5, $db) or die (mysql_error($db));
	$rowtrans5 = mysql_fetch_array($rstrans5);
$purchase = $rowtrans5['purchase'];


$ttl_exp = $expenses + $oth_expenses;

$surplus = $profit - $ttl_exp - $purchase;
$equity = $equity + $surplus;


$qrytrans12="select sum(od) as debtors from sales where company='".$_SESSION['company']."' $bbb";
      $rstrans12 = mysql_query($qrytrans12, $db) or die (mysql_error($db));
	$rowtrans12 = mysql_fetch_array($rstrans12);
$debtors = $rowtrans12['debtors'];
$bank = $bank + $debtors;
		  

$qrytrans12="select sum(od) as creditors from emp_expenses where company='".$_SESSION['company']."' $ccc";
      $rstrans12 = mysql_query($qrytrans12, $db) or die (mysql_error($db));
	$rowtrans12 = mysql_fetch_array($rstrans12);
$creditors_exp = $rowtrans12['creditors'];

$qrytrans123="select sum(od) as creditors from purchase where company='".$_SESSION['company']."' $bbb";
      $rstrans123 = mysql_query($qrytrans123, $db) or die (mysql_error($db));
	$rowtrans123 = mysql_fetch_array($rstrans123);
$creditors_pur = $rowtrans123['creditors'];

$qrytrans124="select sum(nsc) as salary,sum(pf) as pf,sum(tds) as tds,sum(esi) as esi,sum(payment) as salary_p,sum(pf_cre) as pf_p,sum(tds_cre) as tds_p,sum(esi_cre) as esi_p from salary where company='".$_SESSION['company']."' $ccc";
      $rstrans124 = mysql_query($qrytrans124, $db) or die (mysql_error($db));
	$rowtrans124 = mysql_fetch_array($rstrans124);
$creditors_sal = $rowtrans124['salary'] + $rowtrans124['pf'] +$rowtrans124['tds'] + $rowtrans124['esi'] -$rowtrans124['salary_p'] - $rowtrans124['pf_p'] -$rowtrans124['tds_p'] - $rowtrans124['esi_p'];

$creditors = $creditors_exp + $creditors_pur + $creditors_sal;

$liabilities = $liabilities + $creditors;

    $qrytrans = "select distinct acc_name from profit_loss where company='".$_SESSION['company']."' $ddd";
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
    $qrytrans = "select distinct acc_name,acc_type from profit_loss where acc_name<>'' $ddd order by acc_type";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
   if(isset($_GET['submit']))
    {
        if($_REQUEST['acc_t'] == '2')
        {
          echo"<tr><td>Current Assets</td><td>Trade Receivable(Debtors)</td><td>".number_format($debtors,2)."</td></tr>";
        }
        if($_REQUEST['acc_t'] == '8')
        {
         echo"<tr><td>Current Liabilities</td><td>Trade Payable(Creditors)</td><td>".number_format($creditors,2)."</td></tr>";
        }
        if($_REQUEST['acc_t'] == '10')
        {
          echo"<tr><td>Equity</td><td>Reserve and Surplus</td><td>".number_format($surplus,2)."</td></tr>";
        }
       if(($_REQUEST['acc_t'] == '%%') && ($_REQUEST['acc_n'] == '%%'))
       {
        echo"<tr><td>Current Assets</td><td>Trade Receivable(Debtors)</td><td>".number_format($debtors,2)."</td></tr>";

        echo"<tr><td>Current Liabilities</td><td>Trade Payable(Creditors)</td><td>".number_format($creditors,2)."</td></tr>";
	echo"<tr><td>Equity</td><td>Reserve and Surplus</td><td>".number_format($surplus,2)."</td></tr>";
        }
    }
    else{
        echo"<tr><td>Current Assets</td><td>Trade Receivable(Debtors)</td><td>".number_format($debtors,2)."</td></tr>";

        echo"<tr><td>Current Liabilities</td><td>Trade Payable(Creditors)</td><td>".number_format($creditors,2)."</td></tr>";
	echo"<tr><td>Equity</td><td>Reserve and Surplus</td><td>".number_format($surplus,2)."</td></tr>";
    }
//   echo"<tr><td>Current Assets</td><td>Trade Receivable(Debtors)</td><td>".number_format($debtors,2)."</td></tr>";
//	echo"<tr><td>Current Liabilities</td><td>Trade Payable(Creditors)</td><td>".number_format($creditors,2)."</td></tr>";
//	echo"<tr><td>Equity</td><td>Reserve and Surplus</td><td>".number_format($surplus,2)."</td></tr>";
   
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        $qryblnc="select sum(amount) as credit, sum(debit) as debit from profit_loss where acc_name = '".$rowtrans['acc_name']."' and acc_name<>'' and company='".$_SESSION['company']."' $aaa";
        $rsblnc = mysql_query($qryblnc, $db) or die (mysql_error($db));
	    $rowblnc = mysql_fetch_array($rsblnc);
		$credit=$rowblnc['credit'];
		$debit=$rowblnc['debit'];
		$blnc=$credit - $debit;
		
	
	
    echo"<tr><td>".$rowtrans['acc_type']."</td><td>".$rowtrans['acc_name']."</td><td>".number_format($blnc,2)."</td></tr>";
    
    
    
    $i++;
    }
    echo '</form>';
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
    
    <?php
} //end of check login if condition
?>