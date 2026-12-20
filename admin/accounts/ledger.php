<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

    if(!empty($_GET['r_page'])){
        $r_page = $_GET['r_page'];
    } else {
        $r_page = "30";
    }

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Credit Debit Ledger Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
    // BEGIN select reports type
    $qry_report="select id,type from acc_report_type";
    $rs_report = mysql_query($qry_report) or die (mysql_error($db));
    $report_type='<option value="">Select Report Type</option>';
    while($row_report = mysql_fetch_assoc($rs_report))
    {
        $report_type.='<option value="'.$row_report['id'].'">'.$row_report['type'].'</option>';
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
	
	
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 

    
    /*******************************
     * Begin Search Condition Code 
     ********************************/
    if(isset($_GET['submit'])) {
		$sdate=date('Y-m-d',strtotime($_GET['s_date'])); 
        $edate=date('Y-m-d',strtotime($_GET['e_date']));
        $sqlSrchs = "";
        if(!empty($_GET['type'])){
            $sqlSrchs = " AND ref_type = '".$_GET['type']."'";
        }
        if(!empty($_GET['user'])){
            $sqlSrchs = " AND crdr_cstname = '".$_GET['user']."'";
        }
        $aaa=" and date_sdate between '".$sdate."' and '".$edate."' and (ref_type like '%".$_GET['keywords']."%' OR name like '%". mysql_real_escape_string($_GET['keywords'])."%' OR date_sdate like '". mysql_real_escape_string($_GET['keywords'])."%' OR mode_invoice like '%".$_GET['keywords']."%' OR ref_no like '%".$_GET['keywords']."%' OR account_for_remark like '%".$_GET['keywords']."%' OR crdr_cstname like '%".$_GET['keywords']."%') {$sqlSrchs} and company='".$_SESSION['company']."' AND (credit > 0 OR debit_payable > 0)";
    } else {
        $aaa=" and date_sdate between '".$date."' and '".$cdate."' and company='".$_SESSION['company']."' AND (credit > 0 OR debit_payable > 0) ";
    }
    
    /*******************************
     * End Search Condition Code 
     ********************************/

   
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
                <li class="active">Credit Debit Ledger</li>
            </ol>
        </section>
        <section class="content-header">
        <div class="row">
            <div class="col-md-4 col-sm-4 col-xs-4">
                <h1>Credit Debit Ledger</h1>
            </div>
            <div class="col-md-8 col-sm-8 col-xs-8">
            <ul class="nav navbar-nav navbar-right">
                
                <!--Add Customer Modal box-->
                
                <li class=""><!--<a href=""><i class="fa fa-download"></i></a></li>-->
                    <form role="form" method="get" action="ledger_download.php" style="float:right; margin-right:10px;">
                        <input type="hidden" name="keywords" value="<?php echo $_GET['keywords']; ?>">
                        <input type="hidden" name="type" value="<?php echo $_GET['type']; ?>">
                        <input type="hidden" name="user" value="<?php echo $_GET['user']; ?>">
                        <input type="hidden" name="s_date" value="<?php echo $sdate; ?>">
                        <input type="hidden" name="e_date" value="<?php echo $edate; ?>">
                        <button type="submit" name="submit" class="dow-btn"  value="Export CDR"><i class="fa fa-download"></i></button>
                    </form>
                </li>
                <!---/ bulk Modal box-->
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
        
        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <form class="mart15" method="get" action="ledger.php?p=1"">
                            <input type="hidden" name="p" value="1">
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <input type="text" name="keywords" class="form-control" placeholder="Keywords">
                                </div>
                            </div>
                            
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <select class="form-control" name="type">
                                        <option value="">Select Type</option>
                                        <?php
                                        $qrySrch = "select ref_type from tbl_ledger where 1 GROUP BY ref_type";
                                        $rsSrch = mysql_query($qrySrch, $db) or die(mysql_error($db));
                                        while ($rowSrch = mysql_fetch_array($rsSrch)) { ?>
                                        <option value="<?=$rowSrch['ref_type'];?>"><?=$rowSrch['ref_type'];?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <select class="form-control" name="user">
                                        <option value="">Select Creditor/Debitor</option>
                                        <?php
                                        $typesr="";
                                        if(!empty($_GET['type'])){
                                            $typesr = " AND ref_type = '".$_GET['type']."'";
                                        }
                                        $qrySrch = "select crdr_cstname from tbl_ledger where 1 {$typesr} AND company = '".$_SESSION['company']."' GROUP BY crdr_cstname";
                                        $rsSrch = mysql_query($qrySrch, $db) or die(mysql_error($db));
                                        while ($rowSrch = mysql_fetch_array($rsSrch)) { ?>
                                        <option value="<?=$rowSrch['crdr_cstname'];?>"><?=$rowSrch['crdr_cstname'];?></option>
                                        <?php } ?>
                                    </select>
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
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Ledger
                                </div>
                                <div class="tools pull-right">
                                    <?php
                                    $totCredit="0";
                                    $totDebit="0";
                                    $qryTot = "select SUM(credit) as tot_credit, SUM(debit_payable) as tot_debit from tbl_ledger where 1 $aaa";
                                    $rsTot = mysql_query($qryTot, $db) or die(mysql_error($db));
                                    while ($rowTot = mysql_fetch_array($rsTot)) {
                                        $totCredit = $rowTot['tot_credit'];
                                        $totDebit = $rowTot['tot_debit'];
                                    }
                                    ?>
                                    <button class="btn btn-primary btn-xs" type="button">Total Credit: <?=round($totCredit,2);?></button>
                                    <button class="btn btn-primary btn-xs" type="button">Total Debit: <?=round($totDebit,2);?></button>
                                    <button class="btn btn-primary btn-xs" type="button">Closing Balance: <?=round(($totCredit-$totDebit),2);?></button>
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="table-scrollable" style="overflow-x:scroll;">
                                    <table class="table table-hover" id="lead_info">
                                        <thead>
                                            <tr>
                                              <th>Type</th>
                                                <th>Bank Name/Sales</th>
                                                <th>Date</th>
                                                <th>Mode</th>
                                                <th>Ref No</th>
                                                <th>Credit(Cr)</th>
                                                <th>Debit(Dr)</th>
                                                <th>Closing</th>
                                                <th>Account For</th>
                                                <th>Creditor/Debitor</th>
                                            </tr>
                                        </thead>
                                        <tbody>
    <?php
    $closing = "0";
    // --- MAIN QUERY FOR RESULT STARTS HERE
    $qrytrans = "select * from tbl_ledger where 1 $aaa order by date_sdate ASC";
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
    $qrytrans = "select * from tbl_ledger where 1 $aaa order by date_sdate ASC limit $s,$r_page";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        
        echo"<tr><td>".$rowtrans['ref_type']."</td>";
        echo "<td>".$rowtrans['name']."</td>";
        echo"<td>".date('d-m-Y',strtotime($rowtrans['date_sdate']))."</td>"; ?>
        <td>
            <?php
            echo $rowtrans['mode_invoice'];
            ?>
        </td> 
        <?php echo"<td><span data-toggle='tooltip' data-placement='top' title='".$rowtrans['ref_no']."'>" .substr($rowtrans['ref_no'],0, 15). "</span></td>";
        echo"<td>" .round($rowtrans['credit'],2). "</td>";
        echo"<td>" .round($rowtrans['debit_payable'],2). "</td>"; ?>
        <td>
            <?php 
               $closing1 = ($rowtrans['credit']-$rowtrans['debit_payable']);
                $closing += $closing1;
               echo round($closing,2);
            ?>
        </td>
        <?php 
        echo"<td><span data-toggle='tooltip' data-placement='top' title='".$rowtrans['account_for_remark']."'>" .substr($rowtrans['account_for_remark'],0, 15). "</span></td>";
        echo"<td><span data-toggle='tooltip' data-placement='top' title='".$rowtrans['crdr_cstname']."'>" .substr($rowtrans['crdr_cstname'],0, 20). "</span></td>";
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