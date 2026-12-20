<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:View All Lead Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

    /*     * *******************************
     * BEGIN Company wise leadId
     * ******************************* */
    $qry_clead_id = "SELECT * FROM lead_info where company='" . $_SESSION['company'] . "' order by sno";
    $rs_clead_id = mysql_query($qry_clead_id);
    $ci = 1;
    $clead = '';
    while ($row_clead_id = mysql_fetch_array($rs_clead_id)) {
        $sn = $row_clead_id['sno'];
        if ($ci == 1) {

            $clead_id = array($row_clead_id['sno'] => $ci);
            //echo $clead_id[$sn];
            $clead.='<option value="' . $row_clead_id['sno'] . '">' . $ci . '</option>';
        } else {
            $clead_id += array($row_clead_id['sno'] => $ci);
            //echo $clead_id[$sn];
            $clead.='<option value="' . $row_clead_id['sno'] . '">' . $ci . '</option>';
        }

        $ci++;
    }
//print_r($clead_id);
    /*     * *******************************
     * END Company wise leadId
     * ******************************* */

    $qryuser="select name from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
      $rsuser1 = mysql_query($qryuser) or die (mysql_error($db));
      $rsuser = mysql_fetch_assoc($rsuser1);
	  //echo $rsuser['name'].'<br>';
	  
	  $userid = "'".$rsuser['name']."'";
	  $userid1 ='<option value="'.$rsuser['name'].'">'.$rsuser['name'].'</option>';
	  $qryuser="select name from user where manager='".$rsuser['name']."' and company='".$_SESSION['company']."'";
      $rsuser = mysql_query($qryuser) or die (mysql_error($db));
      while($rowuser = mysql_fetch_array($rsuser))
	  {
	  $i=1;
	  $userid .= ','."'".$rowuser['name']."'";
	  if($i=1)
	  {
	  $manager2 = "'".$rowuser['name']."'";
	  }
	  else{
	  $manager2 .= ','."'".$rowuser['name']."'";
	  }
	  $userid1 .='<option value="'.$rowuser['name'].'">'.$rowuser['name'].'</option>';
	  $i++;
	  }
			$rowuser_no = mysql_num_rows($rsuser);
			
	if(isset($manager2))
	  {
	  $qryuser1="select name from user where manager IN (".$manager2.") and company='".$_SESSION['company']."'";
      //echo $qryuser1;
	  $rsuser1 = mysql_query($qryuser1) or die (mysql_error($db));
      while($rowuser1 = mysql_fetch_array($rsuser1))
	  {
	  $userid .= ','."'".$rowuser1['name']."'";
	  $userid1 .='<option value="'.$rowuser1['name'].'">'.$rowuser1['name'].'</option>';
	  }
	  }

    $qrytra = "select distinct lead_company from lead_info where lead_company<>'' and company='" . $_SESSION['company'] . "' order by lead_company";
    $rstr = mysql_query($qrytra) or die(mysql_error($db));
    $company = '';

    while ($rst = mysql_fetch_assoc($rstr)) {
        $company.='<option value="' . $rst['lead_company'] . '">' . $rst['lead_company'] . '</option>';
    }

    $qrytra = "select distinct product from lead_info where company='" . $_SESSION['company'] . "' and product <>'' order by product";
    $rstr = mysql_query($qrytra) or die(mysql_error($db));

    $product = '';
    while ($rst = mysql_fetch_assoc($rstr)) {

        $product.='<option value="' . $rst['product'] . '">' . $rst['product'] . '</option>';
    }

    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 

		$s_date = date('Y-m-d',strtotime($_GET['s_date']));
		
		if(isset($_GET['e_date']))
		{
		$e_date = date('Y-m-d',strtotime($_GET['e_date']));
		}
		else
		{
		$e_date = date('Y-m-d');
		}

    /*     * ********************************
     * BEGIN Data form excel download form
     * ******************************** */
    if (isset($_GET['L_id'])) {
        $excel_l_id = $_GET['L_id'];
    } else {
        $excel_l_id = '';
    }

    if (isset($_GET['lead_company'])) {
        $excel_lead_company = $_GET['lead_company'];
    } else {
        $excel_lead_company = '%%';
    }

    if (isset($_GET['product'])) {
        $excel_product = $_GET['product'];
    } else {
        $excel_product = '%%';
    }

	if (isset($_GET['status'])) {
        $excel_status = $_GET['status'];
    } else {
        $excel_status = '%%';
    }
	
    if (isset($_GET['s_date'])) {
        $excel_s_date = $s_date;
    } else {
        $excel_s_date = '';
    }

    if (isset($_GET['e_date'])) {
        $excel_e_date = $e_date;
    } else {
        $excel_e_date = date("Y-m-d");
    }

    /*     * ********************************
     * END Data form excel download form
     * ******************************** */
    ?>
    <!----------------------- Start : Your page Content ----------------------->

    <!-- Content Wrapper. Contains page content -->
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
                <li class="active">Manage All Lead</li>
            </ol>
        </section>
        <section class="content-header">
            <h1>Manage All Lead</h1>
            <ul class="nav navbar-nav navbar-right">
                <!--Add Customer Modal box-->
                <li class="">
                    <!---------------------PRINT STATEMENT : START --------------------------------------->
                    <!------------------------------------------------------------>
                    <form role="form" method="get" action="lead_print.php" target="_blank" style="margin-right:10px;float:right;">
                        <input type="hidden" name="p" value="1">
                        <input type="hidden" name="L_id" id="L_id" value="<?php echo $excel_l_id; ?>">
                        <input type="hidden" name="lead_company" id="lead_company" value="<?php echo $excel_lead_company; ?>">
                        <input type="hidden" name="product" id="product" value="<?php echo $excel_product; ?>">
                        <input type="hidden" name="status" id="status" value="<?php echo $excel_status; ?>">
						<input type="hidden" name="s_date" id="s_date1" value="<?php echo $excel_s_date; ?>">
                        <input type="hidden" name="e_date" id="e_date1" value="<?php echo $excel_e_date; ?>">
                        <input type="hidden" name="lead_adder_cdr" id="lead_adder_cdr" value="%%">
                        <button type="submit" name="lead_print"  class="dow-btn" style="background-color: #26A69A;" value="Print Lead List"><i class="fa fa-print"></i></button>
                    </form>
                </li>
                <!---/ Add Customer Modal box-->
                <!--- bulk Modal box-->
                <li class="bul-btn"><a data-toggle="modal" data-toggle="modal" data-target="#bulkmodal" href=""><i class="fa fa-upload"></i></a>
                    <!-- Download Modal -->
                    <div class="modal fade" id="bulkmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header buk-bg">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <h4 class="modal-title" id="myModalLabel">Add Leads using Excel file</h4>
                                </div>
                                <div class="modal-body mart15">
                                    <form class="form-horizontal" method="post" action="import_cdr.php?p=1" enctype="multipart/form-data">
                                        <div class="form-body padlr20">
                                            <div class="form-group text-center">
                                                <input id="exampleInputFile1" type="file" name="file" title="Example : filename.csv " required>
                                            </div>
                                            <div class="form-group mart30">
                                                <div class="form-action">
                                                    <div class="">
                                                        
                                                        <input type="submit" name="upload" value="Upload File" class="btn btn-circle btn-success">
														<input type="reset" name="reset" value="Reset" class="btn btn-circle btn-info">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group mart30">
                                                <p class="note-dec">Note: Only CSV(Comma Separated) File Import.</p>
                                            </div>
                                            <div class="form-group">
                                                <a class="btn btn-default btn-outline" href="../sample lead.csv">Click here to download sample CSV file.</a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                <li class=""><!--<a href=""><i class="fa fa-download"></i></a></li>-->
                    <form role="form" method="get" action="export_cdr.php" style="float:right; margin-right:10px;">
                        <input type="hidden" name="p" value="1">
                        <input type="hidden" name="L_id" id="L_id" value="<?php echo $excel_l_id; ?>">
                        <input type="hidden" name="lead_company" id="lead_company" value="<?php echo $excel_lead_company; ?>">
                        <input type="hidden" name="product" id="product" value="<?php echo $excel_product; ?>">
                        <input type="hidden" name="status" id="status" value="<?php echo $excel_status; ?>">
						<input type="hidden" name="s_date" id="s_date1" value="<?php echo $excel_s_date; ?>">
                        <input type="hidden" name="e_date" id="e_date1" value="<?php echo $excel_e_date; ?>">
                        <input type="hidden" name="lead_adder_cdr" id="lead_adder_cdr" value="%%">
                        <button type="submit" name="export" class="dow-btn"  value="Export CDR"><i class="fa fa-download"></i></button>
                    </form>
                </li>
                <!---/ bulk Modal box-->
            </ul>
        </section>
        <!-- BEGIN TAB SECTION-->
    <!--
        <section class="tab-sec">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <ul class="nav nav-tabs">
                            <li class="active">
                                <a href="lead.php?p=1">View All Lead</a>
                            </li>
                            <li class="">
                                <a href="lead_mis.php?p=1">View Miss Call Lead</a>
                            </li>
                            <li class="">
                                <a href="lead_add.php">Add New Lead</a>
                            </li>
                            <li class="">
                                <a href="lead_assign.php?p=1">Assign Lead</a>
                            </li>
                            <li class="">
                                <a href="quotation_list.php?p=1">View Quotation</a>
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
                        <form class="mart15" method="get" action="lead.php?p=1">
                            <div class="col-md-1 no-padding">
                                <div class="form-group">
                                    <select class="form-control" name="clead" id="clead" >
                                        <option value="%%">-LID-</option>
										<?php echo $clead ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-1 no-padding">
                                <div class="form-group">
                                    <input class="form-control" type="text" name="L_id" id="L_id" placeholder="T-ID">
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <input type="hidden" name="p" value="1">
                                    <select name="lead_company" id="lead_company" class="form-control" >
                                        <option value="%%">Company Name</option>
										<?php echo $company ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 no-padding">
                                <div class="form-group">
                                    <select name="product" id="product" class="form-control" placeholder="Product/service">
                                        <option value="%%">Product/service</option>
										<?php echo $product ?>
                                    </select>
                                </div>
                            </div>
							<div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <select name="status" id="status" class="form-control" placeholder="Product/service">
									<option value="%%">Status</option>
									<option>New Lead</option>
                                    <option>Not contacted</option>
                                    <option>Not interested</option>
                                    <option>Contacted</option>
                                    <option>Confirm</option>
                                    <option>Possible</option>
                                    <option>Attempted to contact</option>
                                    <option>To be Contacted later</option>
                                    <option>Quotation Sent</option>
                                    <option>Junk Lead</option>
                                    <option>Lost Lead</option>
                                    <option>Converted</option>


                                      <option>Mandate received</option>
                                    <option>Documents under preparation</option>
                                    <option>Case Sent to IEPF</option>
                                    <option>Case Resolved</option>
                                    <option>Final Payment Received</option>
                                    <option>Case closed</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 no-padding">
                                <div class="form-group">
                                <input type="text" name="s_date" id="s_date" class="form-control" autocomplete="off" placeholder="Select Start Date" style="width:50%;float:left;">
                                <input type="text" name="e_date" id="e_date" class="form-control" autocomplete="off" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date" style="width:50%;">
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
                        <!-- common search -->
						<form class="form-inline" method='get' action='lead.php?p=1' style="float:right;">
                              <div class="form-group">
                                <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                                <input type="hidden" name="p" value="1">
                            </div>
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="c_search">Search</button>
                            </div>
						</form>
                        <!-- /common search -->
<!--						<form class="form-inline" method='post' action='quotation_pro_ck.php'>
                            <div class="form-group">
                                <select name="q_type" id="q_type" class="form-control" required>
                                    <option value="">Select Quote Type</option>
                                    <option value="1">Product Quote</option>
                                    <option value="2">Service Quote</option>
                                    <option value="3">Custom Quote</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="select">Generate Quote</button>
                            </div>-->

                    </div>	
					
				
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Manage All Lead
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
                                              <th><!--<input type="checkbox" value="checkall" id="setall">-->Select</th>
                                                <th>L-ID</th>
                                                <th>T-ID</th>
                                                <th>Added By</th>
                                                <th>Assign To</th>
                                                <th>Contact No.</th>
                                                <th>Contact Person</th>
                                                <th>Deal Size</th>
                                                <th>Gross Fee</th>
                                                <th>Reporting Date</th>
                                                <th>Lead Status</th>
                                                <th>ACTION</th>
                                            </tr>
                                        </thead>
                                        <tbody>
    <?php
    // --- MAIN QUERY FOR RESULT STARTS HERE

    if (isset($_GET['submit'])) {

        $aaa = "date between '" . $s_date . "' and '" . $e_date . "' and lead_company like '%" . $_GET['lead_company'] . "%' and product like '%" . mysql_real_escape_string($_GET['product']) . "%' and status like '" . mysql_real_escape_string($_GET['status']) . "%' and sno like '%" . $_GET['L_id'] . "%' and sno like '" . $_GET['clead'] . "' and company='" . $_SESSION['company'] . "'";
    } 
	elseif (isset($_GET['c_search'])) {

        $aaa = "(lead_company like '%" . $_GET['keyword'] . "%' or person_name like '%" . $_GET['keyword'] . "%' or product like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or status like '" . mysql_real_escape_string($_GET['keyword']) . "%' or sno like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or lead_adder like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or assign_to like '%".mysql_real_escape_string($_GET['keyword'])."%' or contact like '%".mysql_real_escape_string($_GET['keyword'])."%' or email like '%".mysql_real_escape_string($_GET['keyword'])."%') and company='" . $_SESSION['company'] . "'";
    }
	else {
        $aaa = "company='" . $_SESSION['company'] . "'";
    }

    $qrytrans = "select * from lead_info where $aaa and assign_to IN (".$userid.") order by sno DESC";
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
    $qrytrans = "select * from lead_info where $aaa and assign_to IN (".$userid.") order by last_update DESC limit $s,15";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        $j = (($_REQUEST['p'] - 1) * 15) + $i;
        $cno = $rowtrans['sno'];
        echo"<tr><td><input class='example' type='checkbox' name='check_list[]' value=".$rowtrans['sno']." style='height:13px;'></td>";
        echo"<td>" . $clead_id[$cno] . "</td><td>" . $rowtrans['sno'] . "</td>";
        echo"<td>" . mb_substr($rowtrans['lead_adder'], 0, 12) . "</td>";
        echo"<td>" . mb_substr($rowtrans['assign_to'], 0, 12) . "</td>";
        echo"<td>" . $rowtrans['contact'] . "</td>";
        //echo"<td>".$rowtrans['person_name']."</td>";
        echo'<td>' . $rowtrans['person_name'] . '</td>';
          echo"<td>" . $rowtrans['dealsize'] . "</td>";
          echo"<td>" . $rowtrans['gross_fee   '] . "</td>";
        echo"<td>" . date('d-m-Y',strtotime($rowtrans['date'])) . "</td>";
        echo"<td>" . $rowtrans['status'] . "</td>";
        echo"<td><a style='margin-right:5px;' class='btn btn-default btn-xs' data-toggle='modal' data-backdrop='static' data-keyboard='false' data-target='#viewmodal' href='lead_view.php?id=" . $rowtrans['sno'] . "&p=" . $_REQUEST['p'] . "' title='View'><i class='fa fa-eye'></i></a>";
		echo"<a style='margin-right:5px;' data-toggle='modal' data-backdrop='static' data-keyboard='false' data-target='#chatmodal' href='lead_chat.php?id=" . $rowtrans['sno'] . "&p=" . $_REQUEST['p'] . "' class='btn btn-default btn-xs'><i class='fa fa-file-text'></i></a>";
        echo"<a href='update_lead.php?id=".$rowtrans['sno']."&p=".$_REQUEST['p']."' class='btn btn-default btn-xs'><i class='fa fa-pencil'></i></a></td>"; //--- edit button
        
        echo '</tr>';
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

								<!-- View lead Modal -->
                                <div class="modal fade" id="viewmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">

                                        </div>
                                    </div>
                                </div>
                                <!-- /view lead Model -->
								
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

                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Pending Follow-up Leads
                                </div>
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="table-scrollable" style="overflow:scroll; max-height:140px;">
                                    <table class="table table-hover" id="lead_info">
                                        <thead>
                                            <tr>
                                              <th><!--<input type="checkbox" value="checkall" id="setall">-->Select</th>
                                                <th>L-ID</th>
                                                <th>T-ID</th>
                                                <th>Added By</th>
                                                <th>Assign To</th>
                                                <th>Contact No.</th>
                                                <th>Contact Person</th>
                                                <th>Follow-up Date</th>
                                                <th>Lead Status</th>
												<th>ACTION</th>
                                           </tr>
                                        </thead>
                                        <tbody>
    <?php
    // --- MAIN QUERY FOR RESULT STARTS HERE



    $qrytrans = "select * from lead_info where company='" . $_SESSION['company'] . "' and assign_to IN (".$userid.") and next_call<='".date('Y-m-d')."' and next_call<>'1970-01-01' and next_call<>'0000-00-00' order by next_call DESC";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        $j = (($_REQUEST['p'] - 1) * 15) + $i;
        $cno = $rowtrans['sno'];
        echo"<tr><td><input class='example' type='checkbox' name='check_list[]' value=".$rowtrans['sno']." style='height:13px;'></td>";
        echo"<td>" . $clead_id[$cno] . "</td><td>" . $rowtrans['sno'] . "</td>";
        echo"<td>" . mb_substr($rowtrans['lead_adder'], 0, 12) . "</td>";
        echo"<td>" . mb_substr($rowtrans['assign_to'], 0, 12) . "</td>";
        echo"<td>" . $rowtrans['contact'] . "</td>";
        //echo"<td>".$rowtrans['person_name']."</td>";
        echo'<td>' . $rowtrans['person_name'] . '</td>';
        echo"<td>" . date('d-m-Y',strtotime($rowtrans['next_call'])) . "</td>";
        echo"<td>" . $rowtrans['status'] . "</td>";
		echo"<td><a style='margin-right:5px;' class='btn btn-default btn-xs' data-toggle='modal' data-backdrop='static' data-keyboard='false' data-target='#viewmodal' href='lead_view.php?id=" . $rowtrans['sno'] . "&p=" . $_REQUEST['p'] . "' title='View'><i class='fa fa-eye'></i></a>";
		echo"<a style='margin-right:5px;' class='btn btn-default btn-xs' data-toggle='modal' data-backdrop='static' data-keyboard='false' data-target='#chatmodal' href='lead_chat.php?id=" . $rowtrans['sno'] . "&p=" . $_REQUEST['p'] . "' title='Add Log'><i class='fa fa-file-text'></i></a>";
        echo"<a style='margin-right:5px;' href='update_lead.php?id=".$rowtrans['sno']."&p=".$_REQUEST['p']."' class='btn btn-default btn-xs' title='Edit'><i class='fa fa-pencil'></i></a></td>"; //--- edit button
        
		echo '</tr>';
        $i++;
    }
    echo '</form>';
    ?>
                                        </tbody>
                                    </table>
                                </div>


                            </div>
                        </div>
                        <!--END SAMPLE TABLE PORTLET-->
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
		1.	Leads added by any users from “Add New Lead” tab would be displayed in the “View all Lead” Tab.
		<br>2.	View all lead tab consists of all type of leads either added manually or reported directly from missed call, website, email campaign, SMS campaign etc by using API plugins facilitated by Goodpick BORG.
		<br>3.	There are three action buttons given on the most right of each lead row for viewing more info about details, Add Tracking logs &amp; edit lead information respectively.
		<br>4.	Column named “Added by” shows the sales person name who adds the lead &amp; “Assign to” shows the name of sales person whom this lead has been assigned currently.
		<br>5.	Reporting Date is the Date when the lead has been either added manually or reported through API Plug-ins.
		
		</div>
		</div>
		</div>
		</div>
		<!-- /Important Note about page -->            
		   </div>
        </section>
        <!--END TAB INFO-->
    </div>
    <!-- End : Your page Content -->
    <?php include_once("footer.php"); ?>
  <script>
        
    //Script for selecting one check box at a time
        $(document).ready(function () {
            $('input.example').on('change', function () {
                $('input.example').not(this).prop('checked', false);
            });
        });
    </script>   
    <?php
} //end of check login if condition
?>