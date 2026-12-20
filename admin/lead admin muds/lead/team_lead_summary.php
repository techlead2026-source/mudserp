<!DOCTYPE html>
<?php require_once __DIR__.'/../../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');
if ($val == 1) {
	
	// $qrytotalleads = "select sno,status from lead_info where  assign_to like '%Minakshi%' and company LIKE '%".$_SESSION['company']."%'";
	// $rstotalleads = mysql_query($qrytotalleads, $db) or die(mysql_error($db));
	// $rowtotalleads = mysql_fetch_assoc($rstotalleads);
	// echo "<pre>";
	// while ($row_cat1 = mysql_fetch_assoc($rstotalleads)) {
		// print_r($row_cat1);
	// }
	
	// die;
       // visited($_SERVER['REMOTE_ADDR'], 'Visited:Analytical Reports/Team lead Summary Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
    // BEGIN select list code of reports
    $select_report = '<option value="">Select Report Type</option>';

    $qry_cust = "select * from sales_setup where company_id='" . $_SESSION['company_id'] . "'";
    $rs_cust = mysql_query($qry_cust, $db) or die(mysql_error($db));
    $row_cust = mysql_fetch_assoc($rs_cust);
    if ($row_cust['sales_setup_custom'] == 'Activate') {
        $qrycat1 = "select * from custom_lead_status where company_id='" . $_SESSION['company_id'] . "'";
        $rscat1 = mysql_query($qrycat1) or die(mysql_error($db));
        $lead_st = '';
        $lead_field = '';
        $ipi = 0;
        $select_report .="<option value='report_person.php?p=1'>Stats by Sales Person</option>
						<option value='report_followup.php?p=1'>Unattended Leads Details</option>
						<option value='report_lead_assign.php?p=1'>Lead Assigned to Person</option>
						<option value='report_source.php?p=1'>Stats by Source</option>
						<option value='report_demography.php?p=1'>Stats by Demography</option>
						<option value='report_category.php?p=1'>Stats by Category/Project</option>
						<option value='report_service.php?p=1'>Stats by Product/Service</option>
						<option value='state_by_status.php?p=1'>Stats by Status</option>
						<option value='report_converted.php?p=1'>Converted Leads</option>
						<option value='report_today_followup_done.php?p=1'>Today's Followup Done</option>
						<option value='team_lead_summary.php?p=1'>Team Lead Summary</option>
						<option value='report_follow.php?p=1'>New Leads</option>";
        $page_custom = 'custome_status_lead.php';
        while ($row_cat1 = mysql_fetch_assoc($rscat1)) {
            $lead_field = $row_cat1['field_name'];
            $df =  json_decode($row_cat1['status_data']);
            foreach ($df as $re) {
                $select_report .= '<option value="' . $page_custom . '?status=' . $re . '">' . $re . '</option>';
            }
        }
    } else {
        $qry_report = "select report_name,page_name from report_select";
        $rs_report = mysql_query($qry_report) or die(mysql_error($db));

        while ($row_report = mysql_fetch_assoc($rs_report)) {
            $select_report .= '<option value="' . $row_report['page_name'] . '">' . $row_report['report_name'] . '</option>';
        }
    }
    // END select list code of reports
    /*********************************
     * BEGIN Company wise leadId
     *********************************/
    $qry_clead_id = "SELECT * FROM lead_info where company='" . $_SESSION['company'] . "' order by sno";
    $rs_clead_id =  mysql_query($qry_clead_id);
    $ci = 1;
    $clead = '';
    while ($row_clead_id = mysql_fetch_array($rs_clead_id)) {
        $sn = $row_clead_id['sno'];
        if ($ci == 1) {

            $clead_id = array($row_clead_id['sno'] => $ci);
            //echo $clead_id[$sn];
            $clead .= '<option value="' . $row_clead_id['sno'] . '">' . $ci . '</option>';
        } else {
            $clead_id += array($row_clead_id['sno'] => $ci);
            //echo $clead_id[$sn];
            $clead .= '<option value="' . $row_clead_id['sno'] . '">' . $ci . '</option>';
        }

        $ci++;
    }
    //print_r($clead_id);
    /*********************************
     * END Company wise leadId
     *********************************/



    /*********************************
     * start : Assign To Option value  *
     *********************************/
    $qrytra = "select distinct lead_company from lead_info where lead_company<>'' and company='" . $_SESSION['company'] . "' and status='Converted' order by lead_company";
    $rstr = mysql_query($qrytra) or die(mysql_error($db));
    
    $company = '';
    while ($rst = mysql_fetch_assoc($rstr)) {
        $company .= '<option value="' . $rst['lead_company'] . '">' . $rst['lead_company'] . '</option>';
    }

    $qrytra = "select distinct product from lead_info where company='" . $_SESSION['company'] . "' and status ='Converted' order by product";
    $rstr = mysql_query($qrytra) or die(mysql_error($db));

    $product = '';
    while ($rst = mysql_fetch_assoc($rstr)) {

        $product .= '<option value="' . $rst['product'] . '">' . $rst['product'] . '</option>';
    }

    $qrytra = "select distinct assign_to from lead_info where company='" . $_SESSION['company'] . "'  order by assign_to";
    $rstr = mysql_query($qrytra) or die(mysql_error($db));

    $assign_to = '';
    while ($rst = mysql_fetch_assoc($rstr)) {

        $assign_to .= '<option value="' . $rst['assign_to'] . '">' . $rst['assign_to'] . '</option>';
    }
    /*********************************
     * end : Assign To Option value  *
     *********************************/

    $qrytra =  "select distinct lead_company from lead_info where lead_company<>'' and company='" . $_SESSION['company'] . "' and status='Converted' order by lead_company";
    $rstr = mysql_query($qrytra) or die(mysql_error($db));
    $company = '';

    while ($rst = mysql_fetch_assoc($rstr)) {
        $company .= '<option value="' . $rst['lead_company'] . '">' . $rst['lead_company'] . '</option>';
    }

    $qrytra = "select distinct product from lead_info where company='" . $_SESSION['company'] . "' and product <>'' order by product";
    $rstr = mysql_query($qrytra) or die(mysql_error($db));

    $product = '';
    while ($rst = mysql_fetch_assoc($rstr)) {

        $product .= '<option value="' . $rst['product'] . '">' . $rst['product'] . '</option>';
    }

    $qrytra = "select distinct assign_to from lead_info where company='" . $_SESSION['company'] . "' order by assign_to";
    $rstr = mysql_query($qrytra) or die(mysql_error($db));

    $assign_to = '';
    while ($rst = mysql_fetch_assoc($rstr)) {

        $assign_to .= '<option value="' . $rst['assign_to'] . '">' . $rst['assign_to'] . '</option>';
    }
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */
    include_once("head.php");  /* ---------- */
    /* ------------- */
    include_once("header.php");  /* ---------- */
    /* ------------- */
    include_once("sidebar.php");  /* ---------- */
    //==============================================================// 
	
    $s_date = date('Y-m-d', strtotime($_GET['s_date']));

    if (isset($_GET['e_date'])) {
        $e_date = date('Y-m-d', strtotime($_GET['e_date']));
    } else {
        $e_date = date('Y-m-d');
    }
    ?>
<!----------------------- Start : Your page Content ----------------------->

<!-- Content Wrapper. Contains page content -->
<div style="min-height: 903px;" class="content-wrapper">
    <section class="content-bar">
        <ol class="breadcrumb">
            <?php
                if ($_SESSION['product_type'] == 'ERP') {
                    ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php">Marketing & Sales</a></li>
            <li><a href="ana_rpts.php">Analytical Reports</a></li>
            <li class="active"><a href="team_lead_summary.php?p=1">Team Lead Summary</a></li><?php
              } else {
		?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="ana_rpts.php">Analytical Reports</a></li>
            <li class="active"><a href="team_lead_summary.php?p=1">Team Lead Summary</a></li><?php
                                                                                                }

                                                                                                ?>


        </ol>
    </section>
    <?php
        if (isset($_GET['submit'])) {

            $aaa = "and add_date between '" . $s_date . "' and '" . $e_date . "'";
			
        } else {
            $aaa = "";
			
        }
		
		
        ?>
    <?php
        /**********************************
         *BEGIN Data form excel download form
         **********************************/
        if (isset($_GET['L_id'])) {
            $L_id_select = $_GET['L_id'];
        } else {
            $L_id_select = '%%';
        }
        if (isset($_GET['lead_company'])) {
            $lead_company_select = $_GET['lead_company'];
        } else {
            $lead_company_select = '%%';
        }
        if (isset($_GET['product'])) {
            $product_select = $_GET['product'];
        } else {
            $product_select = '%%';
        }
        if (isset($_GET['assign_to'])) {
            $assignTo_select = $_GET['assign_to'];
        } else {
            $assignTo_select = '%%';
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

        /**********************************
         *END Data form excel download form
         **********************************/
        ?>

    <script>
        $(function() {
            $('#s_date').datepick({
                dateFormat: 'dd-mm-yyyy'
            });
            $('#e_date').datepick({
                dateFormat: 'dd-mm-yyyy'
            });
            $('#s_date').datepick();
            $('#e_date').datepick();
        });
    </script>
    <section class="content-header">
        <div class="row">
            <div class="col-md-5 col-sm-5 col-xs-5">
                <h1 style="float:left;">Team Lead Summary</h1>
            </div>
            <div class="col-md-7 col-sm-7 col-xs-7">
                <ul class="nav navbar-nav navbar-right">
                    <!--                <li>
                    <div class="col-md-2">
                                <div class="form-group">
                                    <button class="btn blue" style="margin-top:5px;;">Leads Count: <?php echo $t_leads;  ?></button>
                            
                                </div>
                            </div>
                </li>-->
                    <!--Add Customer Modal box-->
                    <li class="">
                        <!---------------------PRINT STATEMENT : START --------------------------------------->
                        <!------------------------------------------------------------>
                        <form role="form" method="get" action="team_lead_summary_print.php" target="_blank">
                            <!--<input type="hidden" name="p" value="1">
                            <input type="hidden" name="L_id" id="L_id" value="<?php echo $L_id_select; ?>">
                            <input type="hidden" name="lead_company" id="lead_company" value="<?php echo $lead_company_select; ?>">
                            <input type="hidden" name="product" id="product" value="<?php echo $product_select; ?>">
                            <input type="hidden" name="assignTo" id="assignTo" value="<?php echo $assignTo_select; ?>">-->
                            <input type="hidden" name="s_date" id="s_date1" value="<?php echo $excel_s_date; ?>">
                            <input type="hidden" name="e_date" id="e_date1" value="<?php echo $excel_e_date; ?>">
                            <button type="submit" name="export" class="dow-btn" style="background-color: #26A69A;"><i class="fa fa-print"></i></button>
                        </form>
                    </li>
                    <!---/ Add Customer Modal box-->
                    <li class="">
                        <form role="form" method="get" action="team_lead_summary_download.php" style="float:right; margin-right:10px;">
                            <!-- <input type="hidden" name="p" value="1">
                            <input type="hidden" name="L_id" id="L_id" value="<?php echo $L_id_select; ?>">
                            <input type="hidden" name="lead_company" id="lead_company" value="<?php echo $lead_company_select; ?>">
                            <input type="hidden" name="product" id="product" value="<?php echo $product_select; ?>">
                            <input type="hidden" name="assignTo_select" id="assignTo_select" value="<?php echo $assignTo_select; ?>">-->
                            <input type="hidden" name="s_date" id="s_date1" value="<?php echo $excel_s_date; ?>">
                            <input type="hidden" name="e_date" id="e_date1" value="<?php echo $excel_e_date; ?>">
                            <button type="submit" name="export" class="dow-btn"><i class="fa fa-download"></i></button>
                        </form>
                    </li>
                    <!---/ bulk Modal box-->
                </ul>
                <form class="mart15" method="post" action="report_select.php" style="float:right;">
                    <div class="col-md-9">
                        <div class="form-group">
                            <select name="select_report" class="form-control" style="width:350px" onchange="this.form.submit()" required>
                                <?php echo $select_report; ?>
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
                    <form class="mart15" method="get" action="team_lead_summary.php?p=1">
                        <!-- <div class="col-md-1 no-padding">
                            <div class="form-group">
                                <input type="hidden" name="p" value="1">
                                <select name="clead" id="clead" class="form-control">
                                    <option value="%%">LID</option><?php echo $clead ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="form-group">
                                <input type="text" name="L_id" id="L_id" class="form-control" placeholder="Tracking Id">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <select name="lead_company" id="lead_company" class="form-control" placeholder="Customer Name">
                                    <option value="%%">Company Name</option><?php echo $company ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <select name="product" id="product" class="form-control" placeholder="Product/service">
                                    <option value="%%">Product/service</option><?php echo $product ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <select name="assign_to" id="assign_to" class="form-control" placeholder="Assigned To">
                                    <option value="%%">Assigned To</option><?php echo $assign_to ?>
                                </select>
                            </div>
                        </div>-->
                        <div class="col-md-3 no-padding">
                            <div class="form-group" style="width:45%; float:left;">
                                <input type="text" name="s_date" id="s_date" class="form-control" autocomplete="off" placeholder="Select Start Date">
                            </div>

                            <div class="form-group" style="width:45%; margin-left:5%;float:left;">
                                <input type="text" name="e_date" id="e_date" class="form-control" autocomplete="off" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date">
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="form-group">
                                <input type="submit" name="submit" value="Search" class="btn blue">
                            </div>
                        </div>

                    </form>

                </div>
                <?php
                   $dealsize=0;
                  $qrydeal="select dealsize from lead_info where company='".$_SESSION['company']."' $aaa";
                    $rdeal = mysql_query($qrydeal) or die (mysql_error($db));
                     while($row = mysql_fetch_assoc($rdeal)){
                     $dealsize=$row['dealsize']+$dealsize;
                     }
                     ?>

                <div class="col-md-12 col-sm-12 col-xs-12">
                    <!--BEGIN SAMPLE TABLE PORTLET-->
                    <div class="portlet box yellow">
                        <div class="portlet-title">
                            <div class="caption pull-left">
                                <i class="fa fa-cogs"></i>Team Lead Summary
                            </div>
                            <div class="tools caption pull-right" style="display:none"> Leads Count: <?php echo $t_leads;  ?>
                                
                            </div>
                            <div class="caption pull-right" style="display:none">
								Total Deal Size: INR <?php echo $dealsize; ?> &nbsp;
							</div>
                        </div>
                        <div class="portlet-body">
                            <div class="table-scrollable" style="overflow-x:scroll;">
                                <table class="table table-hover table-bordered" id="lead_info">
                                    <thead>
                                        <tr>
                                            <th>User name</th>
                                            <th>User Id</th>
											<th>Total Leads</th>
											<?php 
												$qrystatus = "select * from custom_lead_status where company_id = '".$_SESSION['company_id']."' ";
												$rsstatus = mysql_query($qrystatus, $db) or die(mysql_error($db));
												$rowstatus = mysql_fetch_assoc($rsstatus);
												$status = json_decode($rowstatus['status_data']);
												
												for($i=0 ;$i < php8_count($status) ;$i++){
													echo "<th>".$status[$i]."</th>";
												}
											?>
											<th>Contacted</th>
                                        </tr>
										<tr>
											<th></th>
                                            <th></th>
											<?php 
												$qrytt = "select COUNT(*) AS total_lead from lead_info where  company LIKE '%".$_SESSION['company']."%' and status != 'Contacted' $aaa";
												
													$rstt = mysql_query($qrytt, $db) or die(mysql_error($db));
													$rowtt = mysql_fetch_assoc($rstt);
											?> 
											<th><?= $rowtt['total_lead']?></th> 
											<?php 
												$statuses = str_replace('[','',$rowstatus['status_data']);
												$statuses = str_replace(']','',$statuses);
												$statuses = str_replace('"',"'",$statuses);
												
												for($i=0 ;$i < php8_count($status) ;$i++){
													$qrytotalleads = "select COUNT(*) AS total_lead from lead_info where status LIKE '%".$status[$i]."%' and company LIKE '%".$_SESSION['company']."%' and status IN (".$statuses.") $aaa";
													$rstotalleads = mysql_query($qrytotalleads, $db) or die(mysql_error($db));
													$rowtotalleads = mysql_fetch_assoc($rstotalleads);
													echo "<th style='text-align:right;'>".$rowtotalleads['total_lead']."</th>";
												}
												
												$qrytotalleads = "select COUNT(*) AS total_lead from lead_info where status LIKE '%Contacted%' and company LIKE '%".$_SESSION['company']."%' $aaa";
													$rstotalleads = mysql_query($qrytotalleads, $db) or die(mysql_error($db));
													$rowtotalleads = mysql_fetch_assoc($rstotalleads);
												echo '<th>'.$rowtotalleads['total_lead'].'</th>';
											?>
										</tr>
									</thead>
                                    <tbody>
                                        <?php
                                            // --- MAIN QUERY FOR RESULT STARTS HERE
                                            $qrytrans = "select * from user where level = 'user' and company = '".$_SESSION['company']."' and company_id = '".$_SESSION['company_id']."' order by name asc";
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
                                            $qrytrans = "select * from user where level = 'user' and company = '".$_SESSION['company']."' and company_id = '".$_SESSION['company_id']."' order by name asc limit $s,15";
                                            $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
                                            $i = 1;
                                            $o = 0;
                                            while ($rowtrans = mysql_fetch_array($rstrans)) {
                                                $j = (($_REQUEST['p'] - 1) * 15) + $i;
                                                $cno = $rowtrans['sno'];
												echo "<tr>";
                                                echo "<th>" . mb_substr($rowtrans['name'], 0, 12) . "</th><th>" . $rowtrans['userid'] . "</th>";
												
												
												
												$qrytotallead = "select COUNT(*) AS total_lead from lead_info where assign_to LIKE '%".$rowtrans['name']."%' and company LIKE '%".$_SESSION['company']."%' $aaa";
												// print_r($qrytotallead);
												$rstotallead = mysql_query($qrytotallead, $db) or die(mysql_error($db));
												$rowtotallead = mysql_fetch_assoc($rstotallead);
												
                                                echo "<td style='text-align:right;' >".$rowtotallead['total_lead']."</td>";
												for($a=0 ;$a < php8_count($status) ;$a++){
													$qryleadcount = "select COUNT(*) AS total_lead from lead_info where assign_to LIKE '%".$rowtrans['name']."%' and status LIKE '%".$status[$a]."%' and company LIKE '%".$_SESSION['company']."%'  $aaa ";
													$rsleadcount = mysql_query($qryleadcount, $db) or die(mysql_error($db));
													$rowleadcount = mysql_fetch_assoc($rsleadcount);
												
													echo "<td style='text-align:right;'>".$rowleadcount['total_lead']."</td>";
												}
												
												$qryleadcount = "select COUNT(*) AS total_lead from lead_info where assign_to LIKE '%".$rowtrans['name']."%' and status LIKE '%Contacted%' and company LIKE '%".$_SESSION['company']."%'  $aaa";
													$rsleadcount = mysql_query($qryleadcount, $db) or die(mysql_error($db));
													$rowleadcount = mysql_fetch_assoc($rsleadcount);
												echo '<td>'.$rowleadcount['total_lead'].'</td>';
                                                echo '</tr>';
                                                $i++;
                                            }
                                            ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="row">
                                <div class="col-md-5 col-sm-12">
                                    <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                                        <?php
                                            $start = $s + 1;
                                            if ($a > $start + 15) {
                                                $end = $start + 14;
                                            } else {
                                                $end = $a;
                                            }
                                            echo "Showing $start to $end of $a entries";
                                            ?>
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

                                                    echo "<li class='prev'><a href='" . str_replace($pag, $amla, $change) . "' title='Prev'><i class='fa fa-angle-left'></i></a></li>";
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
                                                        echo "<li class=$active><a href='" . str_replace($pag, $aml, $change) . "'>";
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
<!-- View lead Modal -->
<div class="modal fade" id="viewmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

        </div>
    </div>
</div>
<!-- /view lead Model -->
<!-- End : Your page Content -->
<?php include_once("footer.php"); ?>

<?php
} //end of check login if condition
?>