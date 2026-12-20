<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

   visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/My Report/Manage Payable Account/TDS Payable', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	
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
	  
	  $qrytra="select * from vendor where company='".$_SESSION['company']."'";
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
                  $aaa="and p_date between '".$_GET['s_date']."' and '".$_GET['e_date']."' and vendor like '%".$_GET['vendor']."%' and service like '%".$_GET['acc_for']."%' and invoice like '%".$_GET['bill']."%' and company='".$_SESSION['company']."'";
                  
              }
			  else
			  {
				$aaa="and company='".$_SESSION['company']."'";
				
			  }
$qrytrans1="select sum(total) as total, sum(tds) as tds from purchase where tds <> 0.00 $aaa";
      $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
	$rowtrans1 = mysql_fetch_array($rstrans1);
$total=0.00+$rowtrans1['total'];
$tds =0.00+$rowtrans1['tds'];
   ?>
    <!----------------------- Start : Your page Content ----------------------->

    <!-- Content Wrapper. Contains page content -->
    <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="index.php">Accounting & Finance</a></li>
                <li>Manage Payable Account</li>
                <li class="active">TDS Payable</li>
            </ol>
        </section>
        <section class="content-header">
         <div class="row">
         <div class="col-md-4 col-sm-4 col-xs-4">
			<h1>TDS Payable</h1>
		 </div>
		 <div class="col-md-8 col-sm-8 col-xs-8">
		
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
						  <li>
							<a href="report_recommended.php">Recommended Reports</a>
						  </li>
						  <li>
							<a href="report_management.php?p=1">Analytical Reports</a>
						  </li>
						  <li>
							<a href="report_receivable.php?p=1">Manage Receivable Account</a>
						  </li>
						  <li class="active">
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
                        <form class="mart15" method="get" action="report_payable_tds.php?p=1">
                            <div class="col-md-3 no-padding">
                                <div class="form-group">
                                    <input type="hidden" name="p" value="1">
			    					<select name="vendor" id="vendor" class="form-control"><option value="%%">Select Vendor Name</option><?php echo $ven; ?></select>
                                </div>
                            </div>
							<div class="col-md-2 no-padding">
                                <div class="form-group no-padd-rht">
                                    <Select name="acc_for" id="acc_for" class="form-control" placeholder="Select Account For"><option value="%%">Account For</option><?php echo $ser; ?></select>
                                </div>
                            </div>
							<div class="col-md-2 no-padding">
                                <div class="form-group no-padd-rht">
                                    <input type="text" name="bill" id="bill" class="form-control" placeholder="Bill/Invoice">
                                </div>
                            </div>
                            <div class="col-md-2 no-padding">
                                <div class="form-group no-padd-rht">
                                    <input type="date" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date">
                                </div>
                            </div>
							<div class="col-md-2 no-padding">
                                <div class="form-group no-padd-rht">
                                    <input type="date" name="e_date" id="e_date" class="form-control" value="<?php echo date("Y-m-d"); ?>" placeholder="Select End Date">
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <input type="submit" name="submit" value="Search" class="btn blue">
                                </div>
                            </div>
							
                        </form>
						<div class="col-md-4 no-padding">
                                <div class="form-group">
                                    <button class="btn btn-success" >Total Invoice Amount: <?php echo $currency." ".number_format($total,2); ?></button>
                                </div>
                            </div>
						<div class="col-md-4 no-padding">
                                <div class="form-group">
                                    <button class="btn btn-success" >Total TDS Amount: <?php echo $currency." ".number_format($tds,2); ?></button>
                                </div>
                            </div>	
                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>TDS Payable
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
												<th>Date</th>
												<th>T-Type</th>
												<th>T-ID</th>
												<th>Vendor Name</th>
												<th>Account For</th>
												<th>Bill/Invoice</th>
												<th>Invoice Amount(<?php echo $currency; ?>)</th>
												<th>TDS Amount(<?php echo $currency; ?>)</th>
											</tr>
                                        </thead>
                                        <tbody>
    <?php
    // --- MAIN QUERY FOR RESULT STARTS HERE

    
    $qrytrans = "select * from purchase where tds <> 0.00 $aaa order by p_date";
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
    $qrytrans = "select * from purchase where tds <> 0.00 $aaa order by p_date DESC limit $s,15";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;
    while ($rowtrans = mysql_fetch_array($rstrans)) {
    	
	echo"<tr><td>".$rowtrans['p_date']."</td><td>purchase</td><td>".$rowtrans['sno']."</td><td>".$rowtrans['vendor']."</td><td>".$rowtrans['service']."</td><td>".$rowtrans['invoice']."</td><td>".$rowtrans['total']."</td><td>".$rowtrans['tds']."</td></tr>";
    
    $i++;
    
    }
   
    ?>
                                        </tbody>
                                    </table>
                                </div>

                               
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
</script>
    <?php
} //end of check login if condition
?>