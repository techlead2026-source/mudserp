<!DOCTYPE html>
<?php
include_once('chklogin.php');

//                     $qry_total="select * from lead_info where company='" . $_SESSION['company'] . "'";
//                    $data = mysqli_query($conn, $qry_total);
//                    $total_records = mysqli_num_rows($data);

if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:View All Task Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

    /*********************************
     * BEGIN Company wise leadId
     *********************************/
    
    $qry_clead_id = "SELECT * FROM lead_info where company='".$_SESSION['company']."' order by sno";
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

    $qrytra = "select * from customer where company='" . $_SESSION['company'] . "' order by name";
    $rstr = mysql_query($qrytra) or die(mysql_error($db));
    $cus_list = '';
    while ($rst = mysql_fetch_assoc($rstr)) {
        $cus_list.='<option value="' . $rst['sno'] . '">' . $rst['name'] . '</option>';
    }

    $qrytra = "select * from user where company='" . $_SESSION['company'] . "' and level ='user' order by name";
    $rstr = mysql_query($qrytra) or die(mysql_error($db));
    $emp_list = '';
    while ($rst = mysql_fetch_assoc($rstr)) {
        $emp_list.='<option value="' . $rst['userid'] . '">' . display_usernamebyuserid($rst['name']) . '</option>';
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
     ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
				<li><a href="index.php">Marketing & Sales</a></li>
                <li class="active">Manage All Tasks</li><?php
}else{
    ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li class="active">Manage All Tasks</li><?php
}
                
                ?>
            
            
           
                
            </ol>
        </section>
        <section class="content-header">
            <h1>Manage All Tasks</h1>
            <ul class="nav navbar-nav navbar-right">
                 
                 <?php
                if($_SESSION['product_type']=='ERP'){
     ?> <li class="cus-btn"><a href="add_task.php?p=1"><i class="fa fa-plus"></i></a> </li> <?php
}else{
    ?> <li class="cus-btn"><a href="<?php echo $page_link;?>/lead/add_task.php?p=1"><i class="fa fa-plus"></i></a> </li> <?php
}
                
                ?> 
<!--                <li class="">
                    <form role="form" method="get" action="lead_print.php" target="_blank" style="margin-right:10px;float:right;">
                        <input type="hidden" name="p" value="1">
                        <input type="hidden" name="L_id" id="L_id" value="<?php echo $excel_l_id; ?>">
                        <input type="hidden" name="lead_company" id="lead_company" value="<?php echo $excel_lead_company; ?>">
                        <input type="hidden" name="product" id="product" value="<?php echo $excel_product; ?>">
                        <input type="hidden" name="status" id="status" value="<?php echo $excel_status; ?>">
                        <input type="hidden" name="s_date" id="s_date1" value="<?php echo $excel_s_date; ?>">
                        <input type="hidden" name="e_date" id="e_date1" value="<?php echo $excel_e_date; ?>">
                        <input type="hidden" name="lead_adder_cdr" id="lead_adder_cdr" value="%%">
                        <button type="submit" name="lead_print"  class="dow-btn" style="background-color: #26A69A;" value="Print Task List"><i class="fa fa-print"></i></button>
                    </form>
                </li>
                <li class="bul-btn"><a data-toggle="modal" data-toggle="modal" data-target="#bulkmodal" href=""><i class="fa fa-upload"></i></a>
                    <div class="modal fade" id="bulkmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header buk-bg">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <h4 class="modal-title" id="myModalLabel">Add Tasks using Excel file</h4>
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
                </li>-->
                <li class=""> 
                    <form role="form" method="get" action="export_task.php" style="float:right; margin-right:10px;">
                        <input type="hidden" name="p" value="1">
                        <input type="hidden" name="emp_id" value="<?php echo $_REQUEST['emp_id']; ?>">
                        <input type="hidden" name="cus_id" value="<?php echo $_REQUEST['cus_id']; ?>">
                        <input type="hidden" name="e_date" id="e_date1" value="<?php echo $excel_e_date; ?>">
                        <button type="submit" name="export" class="dow-btn"  value="Export CDR"><i class="fa fa-download"></i></button>
                    </form>
                </li>
            </ul>
        </section>
        <!-- BEGIN TAB SECTION-->
     
        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <form class="mart15" method="get" action="manage_task.php?p=1"> 
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <input type="hidden" name="p" value="1">
                                    <select name="emp_id"  class="form-control" >
                                        <option value="">Employee List</option>
                                        <?php echo $emp_list; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <select name="cus_id"  class="form-control" placeholder="Customer List">
                                        <option value="">Customer List</option>
                                            <?php echo $cus_list ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 no-padd-rht">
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
						<form class="form-inline" method='get' action='manage_task.php?p=1' style="float:right;">
                              <div class="form-group">
                                <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                                <input type="hidden" name="p" value="1">
                            </div>
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="c_search">Search</button>
                            </div>
						</form>
                        <!-- /common search -->
						
						 

                    </div>

                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>View All Task
                                </div>
                    <?php

                          if (isset($_GET['submit'])) {
                              $emp_id=$_REQUEST['emp_id'];
                              $c_demp =$demp='';
                              if($emp_id){
                                  $demp="and a.emp_id='" . $emp_id . "'";
                              }
                              $customer_id=$_REQUEST['cus_id'];
                              if($customer_id){
                                   $c_demp=" and a.customer_id='" . $customer_id . "' ";
                              }
                            $aaa = "and a.assign_date between '" . $s_date . "' and '" . $e_date . "' $c_demp $demp  and a.company_id='".$_SESSION['company_id']."'";
                        }
                        elseif (isset($_GET['c_search'])) {

                            $aaa = " and (a.assign_date like '%" . $_GET['keyword'] . "%' or a.task_cnt like '%" . $_GET['keyword'] . "%') and a.company_id='" . $_SESSION['company_id'] . "'";
                        }
                        else {
                            $aaa = "and a.company_id='".$_SESSION['company_id']."'";
                        }
// --- MAIN QUERY FOR RESULT STARTS HERE
//    if (isset($_GET['submit'])) {
//
////        $aaa = "date between '" . $s_date . "' and '" . $e_date . "' and lead_company like '%" . $_GET['lead_company'] . "%' and product like '%" . mysql_real_escape_string($_GET['product']) . "%' and status like '" . mysql_real_escape_string($_GET['status']) . "%' and sno like '%" . $_GET['L_id'] . "%' and sno like '" . $_GET['clead'] . "' and company='" . $_SESSION['company'] . "'";
//     $aaa = "and a.company_id='".$_SESSION['company_id']."'";
//        
//    }
//    elseif (isset($_GET['c_search'])) {
//
////        $aaa = "(lead_company like '%" . $_GET['keyword'] . "%' or person_name like '%" . $_GET['keyword'] . "%' or product like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or status like '" . mysql_real_escape_string($_GET['keyword']) . "%' or sno like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or lead_adder like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or assign_to like '%".mysql_real_escape_string($_GET['keyword'])."%' or contact like '%".mysql_real_escape_string($_GET['keyword'])."%' or email like '%".mysql_real_escape_string($_GET['keyword'])."%') and company='" . $_SESSION['company'] . "'";
//     $aaa = "and a.company_id='".$_SESSION['company_id']."'";
//        
//    }
//	else {
//        $aaa = "and a.company_id='".$_SESSION['company_id']."'";
//    }
 

    $qrytrans = "select a.sno, a.emp_id,a.assign_date,a.task_cnt as task_content, a.sales_input, a.review, b.name, b.userid as customer_name,b.contact,b.email from task_details a join customer b on b.sno = a.customer_id $aaa ";
    $result1 = mysql_query($qrytrans);
    $a = mysql_num_rows($result1);
    $total_records = $a; 

                    ?>                                
                                <div class="caption pull-right">
                        Total Records: <?php echo $total_records; ?>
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
                                                <th>T-ID</th>
                                                <th>Emp Name ( Emp ID )</th>
                                                <th>Company Name</th>
                                                <th>Schedule Date</th>
                                                <th>Task Description</th>
<!--                                                <th>Sales Input</th>
                                                <th>Review</th>-->
<!--                                                <th>Customer Name</th>
                                                <th>Mobile No.</th>
                                                <th>Email ID</th>-->
                                                <th>ACTION</th>
                                           </tr>
                                        </thead>
                                        <tbody>
    <?php
    

    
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
     $qrytrans = "select a.sno, a.emp_id,a.assign_date,a.task_cnt as task_content, a.sales_input, a.review, b.name, b.userid as customer_name,b.contact,b.email from task_details a join customer b on b.sno = a.customer_id $aaa  order by a.assign_date DESC limit $s,15";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;
    while ($rowtrans = mysql_fetch_array($rstrans)) {
//        -------------------------------
        $qryuser="select * from user where userid='".$rowtrans['emp_id'] ."' and company='".$_SESSION['company']."'";
      $rsuser = mysql_query($qryuser) or die (mysql_error($db));
      $rowuser = mysql_fetch_array($rsuser);
      
      $namee =display_usernamebyuserid($rowuser['name']);
//          $name_user = $rowtrans['lead_adder'];
//        -------------------------------
        $j = (($_REQUEST['p'] - 1) * 15) + $i;
        $cno = $rowtrans['sno'];
        echo "<tr>";
        echo"<td>" . $rowtrans['sno'] . "</td>";
        echo"<td>" . $namee . " (".$rowtrans['emp_id'].") </td>";
        echo"<td>" . $rowtrans['name'] . "</td>";
        echo"<td>" . $rowtrans['assign_date'] . "</td>";
        echo"<td>" . mb_substr($rowtrans['task_content'], 0, 50) . "</td>";
//        echo"<td>" . mb_substr($rowtrans['sales_input'], 0, 10) . "</td>";
//        echo"<td>" . mb_substr($rowtrans['review'], 0, 10) . "</td>";
//        echo"<td>" . mb_substr($rowtrans['customer_name'], 0, 10) . "</td>";
       
//        echo'<td>' . $rowtrans['contact'] . '</td>';
//        echo"<td>" . date('d-m-Y',strtotime($rowtrans['add_date'])) . "</td>";
//        echo"<td>" . $rowtrans['email'] . "</td>";
		echo"<td><a style='float: left;' class='btn btn-default btn-xs' data-toggle='modal' data-backdrop='static' data-keyboard='false' data-target='#viewmodal' href='task_view.php?id=" . $rowtrans['sno'] . "&p=" . $_REQUEST['p'] . "' title='View'><i class='fa fa-eye'></i></a>";
        echo"<a style='    float: left;
    margin-left: 5px;
' href='edit_task.php?id=".$rowtrans['sno']."&p=".$_REQUEST['p']."' class='btn btn-default btn-xs' title='Edit'><i class='fa fa-pencil'></i></a>"
                . '<button title="Delete" id="delbtn'.$rowtrans['sno'].'" onclick=delbtn('.$rowtrans['sno'].',\'delbtn'.$rowtrans['sno'].'\')  type="button" class="btn btn-default btn-xs"><i class="fa fa-trash"></i></button></td>';  
        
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
           
		   </div>
        
		</section>
        <!--END TAB INFO-->
   
	</div>
    <!-- End : Your page Content -->
    <?php include_once("footer.php"); ?>
    <script src="js/task_details.js"></script> 
    <script>
        $(document).ready(function () {
            $('input.example').on('change', function () {
                $('input.example').not(this).prop('checked', false);
            });
        });
    </script> 
 
    <?php
}  
?>