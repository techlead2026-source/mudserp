<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Analytiacal Reports/Ticket summary - In details Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	 

   $qry_department="select distinct name from department where company_id='".$_SESSION['company_id']."' order by name";
      $rs_department = mysql_query($qry_department) or die (mysql_error($db));
      $department='';
	  while($row_department = mysql_fetch_assoc($rs_department))
          {
          $department.='<option value="'.$row_department['name'].'">'.$row_department['name'].'</option>';
	  }
          
          $qry_status="select distinct status from support_tktdetails where company_id='".$_SESSION['company_id']."' order by status";
      $rs_status = mysql_query($qry_status) or die (mysql_error($db));
      $status='';
	  while($row_status = mysql_fetch_assoc($rs_status))
          {
          $status.='<option value="'.$row_status['status'].'">'.$row_status['status'].'</option>';
	  }
          
          $qry_user="select distinct userid from user where company_id='".$_SESSION['company_id']."' order by userid";
      $rs_user = mysql_query($qry_user) or die (mysql_error($db));
      $user='';
	  while($row_user = mysql_fetch_assoc($rs_user))
          {
          $user.='<option value="'.$row_user['userid'].'">'.$row_user['userid'].'</option>';
	  }
         
      $qrycat="select * from pr_category where company='".$_SESSION['company']."' order by name";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
	  while($rowcat = mysql_fetch_assoc($rscat))
      {
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
	  }
		
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 
    ?>
    <!----------------------- Start : Your page Content ----------------------->

    <!-- Content Wrapper. Contains page content -->
    <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
                <li><a href="index.php"><i class="fa fa-home"></i>Support Manager</a></li>
                <li><a href="reports.php"></i>Analytical Reports</a></li>
                <li class="active">Ticket summary - In details</li>
            </ol>
        </section>
       <?php 
			if(isset($_GET['search']))
              {
                  $aaa="where date between '".$_GET['s_date']."' and '".$_GET['e_date']."' and status like '".$_GET['status']."%' and assign_to like '%".$_GET['userid']."%' and company_id='".$_SESSION['company_id']."' and category like '%".$_GET['category']."%'";
                  
              }
              else {
                  $aaa="where 1=0";
                
              }
			 
	$qrytrans1="select * from support_tktdetails $aaa";
      $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
	$rowtrans1 = mysql_num_rows($rstrans1);
			?> 
       
        
        <section class="content-header">
            <h1>Ticket summary - In details</h1>
            <ul class="nav navbar-nav navbar-right">
                <li>
                    <div class="col-md-2">
                                <div class="form-group">
                                    <button class="btn blue" style="margin-top:5px;;">Ticket Count: <?php echo $t_leads;  ?></button>
                            
                                </div>
                            </div>
                </li>
                <!--Add Customer Modal box-->
   
            </ul>
        </section>

        
        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <form class="mart15" method="get" action="reports_details.php?p=1">
                           
                            
                            <div class="form-group col-xs-2">
                                                                            <input type="hidden" name="p" value="1">
                                                                            <select name="status" class="form-control input-sm"><option value="">-- Select Status --</option><?php echo $status ?></select>
			    					</div> 
									<div class="form-group col-xs-2">
			    						<select name="userid" class="form-control input-sm"><option value="">-- Select User --</option><?php echo $user; ?></select>
			    					</div>
									<div class="form-group col-xs-2">
			    						<select name="category" class="form-control input-sm"><option value="">-- Select Category --</option><?php echo $cat ?></select>
			    					</div> 
                            
                            
                            <div class="col-md-3 no-padding">
                                <div class="form-group" style="width:45%; float:left;">
                                    <input type="date" name="s_date" id="s_date" class="form-control" autocomplete="off" placeholder="Select Start Date">
                                </div>
                            
                                <div class="form-group" style="width:45%; margin-left:5%;float:left;">
                                    <input type="date" name="e_date" id="e_date" class="form-control" autocomplete="off" value="<?php echo date("Y-m-d"); ?>" placeholder="Select End Date">
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <input type="submit" name="search" value="Search" class="btn blue">
                                </div>
                            </div>
                            
                        </form>
                        
                    </div>
                    
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Ticket summary - In details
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
                                                <th>Ticket ID</th>
                                                <th>Priority</th>
                                                <th>Date & Time</th>
                                                <th>Subject</th>
                                                <th>Status</th>
                                                <th>Department</th>
                                                <th>Assigned to</th>
                                                <th>Contact Person</th>
                                                <th>Company Name</th>
                                                <th>Service</th>
                                                <th>Category</th>
                                             
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // --- MAIN QUERY FOR RESULT STARTS HERE

                                           
                                            $qrytrans = "select * from support_tktdetails $aaa";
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
                                            $qrytrans = "select * from support_tktdetails $aaa order by tkt_id DESC limit $s,15";
                                            $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
                                            $i = 1;
                                            $o = 0;
                                            while ($rowtrans = mysql_fetch_array($rstrans)) {
                                                $j = (($_REQUEST['p'] - 1) * 15) + $i;
                                                $cno = $rowtrans['sno'];
                                                echo"<td>" . mb_substr($rowtrans['tkt_id'], 0, 12) . "</td>";
                                                echo"<td>" . mb_substr($rowtrans['level'], 0, 12) . "</td>";
                                                echo"<td>" . $rowtrans['date'] . "</td>";
                                                echo"<td>" . $rowtrans['status'] . "</td>";
                                                echo"<td>" . $rowtrans['department'] . "</td>";
                                                echo"<td>" . $rowtrans['assign_to'] . "</td>";
                                                echo"<td>" . $rowtrans['userid'] . "</td>";
                                                echo"<td>" . $rowtrans['name'] . "</td>";
                                                echo"<td>" . $rowtrans['service'] . "</td>";
                                                echo"<td>" . $rowtrans['category'] . "</td>";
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
                                            } echo "Showing $start to $end of $a entries";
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
    <script src="js/leadScript.js"></script>  <!------------View All Leads Page Script ------------>  
    <script src="jquery.datetimepicker.full.min.js"></script>
    <script src="tinyscrollbar.js"></script>
    <script src="//cdn.jsdelivr.net/webshim/1.14.5/polyfiller.js"></script>
    <script>
        webshims.setOptions('forms-ext', {types: 'date'});
        webshims.polyfill('forms forms-ext');

    //Script for selecting one check box at a time
        $(document).ready(function () {
            $('input.example').on('change', function () {
                $('input.example').not(this).prop('checked', false);
            });
        });
    </script> 

    <script type="text/javascript">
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
    </script>
    <?php
} //end of check login if condition
?>