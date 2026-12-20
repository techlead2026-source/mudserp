<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:CDR Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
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
        $aaa=" and start_time between '".$sdate."' and '".$edate."' and (ref_type like '%".$_GET['keywords']."%' OR name like '%". mysql_real_escape_string($_GET['keywords'])."%' OR date_sdate like '". mysql_real_escape_string($_GET['keywords'])."%' OR mode_invoice like '%".$_GET['keywords']."%' OR ref_no like '%".$_GET['keywords']."%' OR account_for_remark like '%".$_GET['keywords']."%' OR crdr_cstname like '%".$_GET['keywords']."%') {$sqlSrchs} and company='".$_SESSION['company']."' ";
    } else {
        $aaa=" and start_time between '".$date."' and '".$cdate."' and company='".$_SESSION['company']."' ";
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
                <li class="active">Call Details Report</li>
            </ol>
        </section>
        <section class="content-header">
        <div class="row">
            <div class="col-md-4 col-sm-4 col-xs-4">
                <h1>Call Details Report</h1>
            </div>
            <div class="col-md-8 col-sm-8 col-xs-8">
            <ul class="nav navbar-nav navbar-right">
                
                <!--Add Customer Modal box-->
                
                <li class=""><!--<a href=""><i class="fa fa-download"></i></a></li>-->
                    <form role="form" method="get" action="cdr_download.php" style="float:right; margin-right:10px;">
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
            
        	</div>
        </div>
        </section>
        
        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <form class="mart15" method="get" action="cdr.php?p=1"">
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
                                    <i class="fa fa-cogs"></i>Call Details Report
                                </div>
                                
                            </div>
                            <div class="portlet-body">
                                <div class="table-scrollable" style="overflow-x:scroll;">
                                    <table class="table table-hover" id="lead_info">
                                        <thead>
                                            <tr>
                                              <th>From</th>
                                                <th>Date</th>
                                                <th>Time</th>
                                                <th>Result</th>
                                                <th>Call ID</th>
                                                <th>Duration</th>
                                                <th width="1">Recording</th>
                                            </tr>
                                        </thead>
                                        <tbody>
    <?php
    // --- MAIN QUERY FOR RESULT STARTS HERE
    $qrytrans = "select * from tbl_call_api_outgoing where 1 $aaa order by start_time";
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
    $qrytrans = "select * from tbl_call_api_outgoing where 1 $aaa order by start_time DESC limit $s,15";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        
        echo"<tr><td>".$rowtrans['destination_no']."</td>";
        echo"<td>".date('d-m-Y',strtotime($rowtrans['start_time']))."</td>"; ?>
        <td><?php echo date('H:i:s',strtotime($rowtrans['start_time']));?></td>
		<td>Call <?=$rowtrans['status'];?> By <?=$rowtrans['agent_name'];?> </td> 
        <?php 
        echo"<td>" .$rowtrans['call_sid']. "</td>";
        echo"<td>" .$rowtrans['talk_duration']. "</td>";
        echo"<td><pre style='margin:0px; height:100%;'><audio controls style='height: 10px;'>
			<source src=". $rowtrans['recording_url'] ." type='audio/ogg'>
			<source src=". $rowtrans['recording_url'] ." type='audio/mpeg'>
			<source src=". $rowtrans['recording_url'] ." type='audio/wav'>
			Your browser does not support the audio element.
		</audio></pre></td>";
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

