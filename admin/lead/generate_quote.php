<!DOCTYPE html>
<?php
include_once('chklogin.php');
 include_once('../menu/check_free_ac.php');
//                     $qry_total="select * from lead_info where company='" . $_SESSION['company'] . "'";
//                    $data = mysqli_query($conn, $qry_total);
//                    $total_records = mysqli_num_rows($data);

if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:View All Lead Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

    /*********************************
     * BEGIN Company wise leadId
     *********************************/
    
    // $qry_clead_id = "SELECT * FROM lead_info where company='".$_SESSION['company']."' order by sno";
    // $rs_clead_id = mysql_query($qry_clead_id);
    // $ci = 1;
    // $clead = '';
    // while ($row_clead_id = mysql_fetch_array($rs_clead_id)) {
        // $sn = $row_clead_id['sno'];
        // if ($ci == 1) {

            // $clead_id = array($row_clead_id['sno'] => $ci);
            // //echo $clead_id[$sn];
            // $clead.='<option value="' . $row_clead_id['sno'] . '">' . $ci . '</option>';
        // } else {
            // $clead_id += array($row_clead_id['sno'] => $ci);
            // //echo $clead_id[$sn];
            // $clead.='<option value="' . $row_clead_id['sno'] . '">' . $ci . '</option>';
        // }

        // $ci++;
    // }
//print_r($clead_id);
    /*     * *******************************
     * END Company wise leadId
     * ******************************* */

    $qryuser = "select name from user where userid='" . $_SESSION['user_id'] . "' and company='" . $_SESSION['company'] . "'";
    $rsuser1 = mysql_query($qryuser) or die(mysql_error($db));
    $rsuser = mysql_fetch_assoc($rsuser1);
    //echo $rsuser['name'].'<br>';

    $userid = "'" . $rsuser['name'] . "'";
    $qryuser = "select name from user where manager='" . $rsuser['name'] . "' and company='" . $_SESSION['company'] . "'";
    $rsuser = mysql_query($qryuser) or die(mysql_error($db));
    while ($rowuser = mysql_fetch_array($rsuser)) {
        $userid .= ',' . "'" . $rowuser['name'] . "'";
    }

    // $qrytra = "select distinct lead_company from lead_info where lead_company<>'' and company='" . $_SESSION['company'] . "' order by lead_company";
    // $rstr = mysql_query($qrytra) or die(mysql_error($db));
    // $company = '';

    // while ($rst = mysql_fetch_assoc($rstr)) {
        // $company.='<option value="' . $rst['lead_company'] . '">' . $rst['lead_company'] . '</option>';
    // }

    $qrytra = "select distinct product from lead_info where company='" . $_SESSION['company'] . "' and product <>'' order by product";
    $rstr = mysql_query($qrytra) or die(mysql_error($db));

    $product = '';
    while ($rst = mysql_fetch_assoc($rstr)) {

        $product.='<option value="' . $rst['product'] . '">' . $rst['product'] . '</option>';
    }

    // All Templates
    $qrytra = "select id, heading from tbl_quot_temp where company_id ='" . $_SESSION['company_id'] . "' order by id DESC";
    $rstr = mysql_query($qrytra) or die(mysql_error($db));
    $all_template = '';

    while ($rst = mysql_fetch_assoc($rstr)) {
        $all_template.='<option value="'.$rst['id'].'">'.$rst['heading'].'</option>';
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

    /**********************************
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
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date').datepick();
$('#e_date').datepick();
});
</script>
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                
              <?php
                if($_SESSION['product_type']=='ERP'){
     ?>   <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
				<li><a href="quotation_list.php">Manage Quotation</a></li> 
                <li class="active">Generate Quote</li><?php
}else{
    ?>   <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
	                <li class="active">Generate Quote</li><?php
}
                
                ?>  
                
                
               
            </ol>
        </section>  
        <section class="content-header">
            <h1>Generate Quote</h1>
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
                        <button type="submit" name="lead_print"  class="dow-btn" style="background-color: red;" value="Print Lead List"><i class="fa fa-print"></i></button>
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
                                                        <input type="reset" name="reset" value="Reset" class="btn btn-circle btn-info">
                                                        <input type="submit" name="upload" value="Upload File" class="btn btn-circle btn-success">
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
             <?php 
           $cr_dat =date('Y-m');
           $qrytransv1="select * from lead_quotepro where date(cre_date) like '%".$cr_dat."%' and  company='".$_SESSION['company']."'";
            $rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
              $rowre1 = mysql_num_rows($rstransv1);
           if(($ac_type =='free') && ($rowre1 >=$inv_lim)){
               echo ' <div class="container-fluid">'. $lic_msg.'</div>';		  
           }else{
            ?>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <form class="mart15" method="get" action="generate_quote.php?p=1">
                            
							<!-- <div class="col-md-1 no-padding">
                                <div class="form-group">
                                    <select class="form-control" name="clead" id="clead" >
                                        <option value="%%">-LID-</option>
										<?php // echo $clead ?>
                                    </select>
                                </div>
                            </div>-->
                            <div class="col-md-1 no-padding">
                                <div class="form-group">
                                    <input class="form-control" type="text" name="L_id" id="L_id" placeholder="T-ID">
                                </div>
                            </div>
                            <!-- <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <input type="hidden" name="p" value="1">
                                    <select name="lead_company" id="lead_company" class="form-control" >
                                        <option value="%%">Company Name</option>
										<?php // echo $company ?>
                                    </select>
                                </div>
                            </div> -->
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
									<?php
                                                                       $company_id=$_SESSION['company_id'];
                                                                       $cs_lead= k_lead_setting_status($db,$company_id);
                                                                        if($cs_lead=='Yes'){
                                                                            echo k_lead_status_custom($db,$company_id);
                                                                        }else{    
                                                                        ?>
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
<?php }  ?>
                                                                        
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
						<form class="form-inline" method='get' action='generate_quote.php?p=1' style="float:right;">
                              <div class="form-group">
                                <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                                <input type="hidden" name="p" value="1">
                            </div>
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="c_search">Search</button>
                            </div>
						</form>
                        <!-- /common search -->
						
						<form class="form-inline" method='post' action='quotation_pro_ck.php'>
                            <div class="form-group">
                                <select name="q_type" id="q_type" class="form-control" required>
                                    <!-- <option value="">Select Quote Type</option>
                                    <option value="3">Custom Quote</option>
                                    <option value="1">Product Quote</option>-->
                                    <option selected value="2">Service Quote</option>
                                    <?=$all_template;?>
                                </select>
                            </div>
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="select">Generate Quote</button>
                            </div>

                    </div>

                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Generate Quote
                                </div>
                    <?php

                          if (isset($_GET['submit'])) {

                            $aaa = "date between '" . $s_date . "' and '" . $e_date . "' and lead_company like '%" . $_GET['lead_company'] . "%' and product like '%" . mysql_real_escape_string($_GET['product']) . "%' and status like '" . mysql_real_escape_string($_GET['status']) . "%' and sno like '%" . $_GET['L_id'] . "%' and sno like '" . $_GET['clead'] . "' and company='" . $_SESSION['company'] . "'";
                        }
                        elseif (isset($_GET['c_search'])) {

                            $aaa = "(lead_company like '%" . $_GET['keyword'] . "%' or person_name like '%" . $_GET['keyword'] . "%' or product like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or status like '" . mysql_real_escape_string($_GET['keyword']) . "%' or sno like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or lead_adder like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or assign_to like '%".mysql_real_escape_string($_GET['keyword'])."%' or contact like '%".mysql_real_escape_string($_GET['keyword'])."%' or email like '%".mysql_real_escape_string($_GET['keyword'])."%') and company='" . $_SESSION['company'] . "'";
                        }
                        else {
                            $aaa = "company='" . $_SESSION['company'] . "'";
                        }

                        $qry_total = "select * from lead_info where status<>'Junk Lead' AND $aaa order by sno DESC";
                        $data = mysqli_query($conn, $qry_total);
                        $total_records = mysqli_num_rows($data);
//                        print'<script>alert ("Total records= '. $total_records .'")</script>';
                           $dealsize=0;
                     $qrydeal="select dealsize from lead_info where company='".$_SESSION['company']."' AND $aaa";
                      $rdeal = mysql_query($qrydeal) or die (mysql_error($db));
                     while($row = mysql_fetch_assoc($rdeal)){
                     $dealsize=$row['dealsize']+$dealsize;
                         }

                    ?>                                
                                <div class="caption pull-right">
                        Total Records: <?php echo $total_records; ?>
                    </div>
                    <div class="caption pull-right">
                        Total Deal Size:<?php echo $dealsize;?> &nbsp;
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
                                                <th>Reporting Date</th>
                                                <th>Lead Status</th>
                                                <th>Ageing</th>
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

    $qrytrans = "select * from lead_info where status<>'Junk Lead' AND $aaa order by sno DESC";
    $result1 = mysql_query($qrytrans);
    $a = mysql_num_rows($result1);
    

    
    //$total_records=$a;
    //print'<script>alert ("Total records= '. $total_records .'")</script>';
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
    $qrytrans = "select * from lead_info where $aaa order by last_update DESC limit $s,15";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;
    while ($rowtrans = mysql_fetch_array($rstrans)) {
//        -------------------------------
        $name_user='';
        $qrytrans_1 = "select * from user where userid='".$rowtrans['lead_adder']."' limit 1";
        $rstrans_1 = mysql_query($qrytrans_1, $db) or die(mysql_error($db));
        while ($user_data = mysql_fetch_array($rstrans_1)) {
        $name_user =display_usernamebyuserid($user_data['name']); 
        }
        if($name_user==''){
            $name_user = display_usernamebyuserid($rowtrans['lead_adder']);
        }
//          $name_user = $rowtrans['lead_adder'];
//        -------------------------------
        $j = (($_REQUEST['p'] - 1) * 15) + $i;
        $cno = $rowtrans['sno'];
        //-------------Ageing calculation start -------         
        $age_day=0;
        $out_time = date('Y-m-d');
        $in_time =date('Y-m-d',strtotime($rowtrans['date']));
        $to_time = strtotime($out_time);
$from_time = strtotime($in_time);
//echo round(abs($to_time - $from_time) / 60,2). " minute";
$age_day = round(abs($to_time - $from_time) / 86400,2);
  //--------------------------Aging Calculation End ------   
       
        echo"<tr><td><input class='example' type='checkbox' name='check_list[]' value=".$rowtrans['sno']." style='height:13px;'></td>";
        echo"<td>" . $clead_id[$cno] . "</td>";
        echo "<td>" . $rowtrans['sno'] . "</td>";
        echo"<td title='".$name_user."'>" .mb_substr($name_user,0,10). "</td>";
        //echo"<td>" . mb_substr($name_user, 0, 10) . "</td>";
        //echo"<td>" . mb_substr($rowtrans['lead_adder'], 0, 10) . "</td>";
        echo"<td>" . mb_substr(display_usernamebyuserid($rowtrans['assign_to']), 0, 10) . "</td>";
        echo"<td>" . $rowtrans['contact'] . "</td>";
       
        //echo"<td>".$rowtrans['person_name']."</td>";
        echo'<td>' . $rowtrans['person_name'] . '</td>';
         echo"<td>" . $rowtrans['dealsize'] . "</td>";
        echo"<td>" . date('d-m-Y',strtotime($rowtrans['date'])) . "</td>";
        echo"<td>" . $rowtrans['status'] . "</td>";
         echo"<td>" . $age_day . "</td>";
		echo"<td><a style='margin-right:5px;' class='btn btn-default btn-xs' data-toggle='modal' data-backdrop='static' data-keyboard='false' data-target='#viewmodal' href='lead_view.php?id=" . $rowtrans['sno'] . "&p=" . $_REQUEST['p'] . "' title='View'><i class='fa fa-eye'></i></a>";
		echo"<a class='btn btn-default btn-xs' href='lead_chat.php?id=" . $rowtrans['sno'] . "&p=" . $_REQUEST['p'] . "' title='Add Log'><i class='fa fa-file-text'></i></a>";
        echo"<a style='margin-right:5px;' href='update_lead.php?id=".$rowtrans['sno']."&p=".$_REQUEST['p']."' class='btn btn-default btn-xs' title='Edit'><i class='fa fa-pencil'></i></a></td>"; //--- edit button
        
		echo '</tr>';
        $i++;
    }
    echo '</form>';
    ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Model for tacking log entry -->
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
		<br>2.	View all lead tab consists of all type of leads either added manually or reported directly from missed call, website, email campaign, SMS campaign etc by using API plugins facilitated by Goodpickborg.
		<br>3.	There are three action buttons given on the most right of each lead row for viewing more info about details, Add Tracking logs &amp; edit lead information respectively.
		<br>4.	Column named “Added by” shows the sales person name who adds the lead &amp; “Assign to” shows the name of sales person whom this lead has been assigned currently.
		<br>5.	Reporting Date is the Date when the lead has been either added manually or reported through API Plug-ins.
		
		</div>
		</div>
		</div>
		</div>
		<!-- /Important Note about page -->           
		   </div>
           <?php } ?>
		</section>
        <!--END TAB INFO-->
   
	</div>
    <!-- End : Your page Content -->
    <?php include_once("footer.php"); ?>
    <script src="js/leadScript.js"></script>  <!------------View All Leads Page Script ------------>  
    
    <script>
        
    //Script for selecting one check box at a time
        $(document).ready(function () {
            $('input.example').on('change', function () {
                $('input.example').not(this).prop('checked', false);
            });
        });
    </script> 

<!--    <script type="text/javascript">
        window.onload = function ()
        {
            // The plain javascript api is very similar to the jquery version with some exceptions.
            // There is no chaining like in the jquery api. So when you create a instance it
            // will return all methods and properties.
            //
            var $scrollbar = document.getElementById("scrollbar1")
                    , scrollbar = tinyscrollbar($scrollbar)
                    ;

            // You can now call methods liks scrollbar.update() or scrollbar.contentPosition

            // Here is a example how you can bind the move event to the scrollbar container.
            //
            $scrollbar.addEventListener("move", function ()
            {
                console.log(scrollbar.contentPosition);
            }, false);
        }
    </script>-->
    <?php
} //end of check login if condition
?>