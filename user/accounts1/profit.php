<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

   visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Report Recommended/Profit and Loss Statement Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 		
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
	
	
	$qrytra="select * from services where company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $ser='';
	  while($rst = mysql_fetch_assoc($rstr))
      {
          $ser.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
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

	if(isset($_POST['submit']))
              {
                $aaa="and date between '".$_POST['s_date']."' and '".$_POST['e_date']."' and company='".$_SESSION['company']."'";
                $sdate=$_POST['s_date'];  
                $edate=$_POST['e_date'];
              }
		else
		{
		$aaa="and date between '".$date."' and '".$cdate."' and company='".$_SESSION['company']."'";
                $sdate=$date;  
                $edate=$cdate;
		}
			  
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

$net_pro = $profit - $ttl_exp - $purchase;			



// Tax Calculation Starts
$qrytrans6="select type from user where level='admin' and company='".$_SESSION['company']."'";
      $rstrans6 = mysql_query($qrytrans6, $db) or die (mysql_error($db));
	$rowtrans6 = mysql_fetch_array($rstrans6);
	
	if($net_pro <= 0)
	{
			$tax = 0;
	}
	else{
	if($rowtrans6['type']=='Proprietary')
	{
		if($net_pro > 1000000)
		{
		$slab4 = ($net_pro - 1000000) * .3;
		$slab3 = 500000 * .2;
		$slab2 = 250000 * .1;
		}
		elseif($net_pro > 500000 && $net_pro <= 1000000)
		{
			$slab4 = 0;
			$slab3 = ($net_pro - 500000) * .2;
			$slab2 = 250000 * .1;
		}
		elseif($net_pro > 250000 && $net_pro <= 500000)
		{
			$slab4 = 0;
			$slab3 = 0;
			$slab2 = ($net_pro - 250000) * .1;
		}
		elseif($net_pro > 0 && $net_pro <= 250000)
		{
			$slab4 = 0;
			$slab3 = 0;
			$slab2 = 0;
		}
		$tax = $slab4 + $slab3 + $slab2;
		
	}
	else{
	$tax = $net_pro * .3;
	}	
	}	  
// Tax Calculation Ends

   ?>
    <!----------------------- Start : Your page Content ----------------------->

    <!-- Content Wrapper. Contains page content -->
    <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
                <li><a href="index.php"><i class="fa fa-home"></i>Account Manager</a></li>
                <li><a href="report_recommended.php"><i class="fa fa-home"></i>Recommended Reports</a></li>
                <li class="active">Profit and Loss Statement</li>
            </ol>
        </section>
        <section class="content-header">
            <h1>Profit and Loss Statement</h1>
            <ul class="nav navbar-nav navbar-right">
                <!--Add Customer Modal box-->
                <li class="">
                    <!---------------------PRINT STATEMENT : START --------------------------------------->
                    <!------------------------------------------------------------>
                    <form role="form" method="get" action="profit_print.php" target="_blank" style="margin-right:10px;float:right;">
                        <input type="hidden" name="ps_date" value="<?php echo $sdate; ?>">
					   <input type="hidden" name="pe_date" value="<?php echo $edate; ?>">
					   <button type="submit" name="submit"  class="dow-btn" style="background-color: #26A69A;" value="Print Lead List"><i class="fa fa-print"></i></button>
                    </form>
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
							<a href="report_recommended.php">Recommended Reports</a>
						  </li>
						  <li>
							<a href="report_management.php?p=1">Analytical Reports</a>
						  </li>
						  <li>
							<a href="report_receivable.php?p=1">Manage Receivable Account</a>
						  </li>
											<li>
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
        <!--END TAB SECTION-->


        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <form class="mart15" method="post" action="profit.php">
                            <div class="col-md-2 no-padding">
                                <div class="form-group">
                                    <input type="date" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date" required>
                                </div>
                            </div>
                            <div class="col-md-2 no-padding">
                                <div class="form-group">
                                    <input type="date" name="e_date" id="e_date" class="form-control" value="<?php echo date("Y-m-d"); ?>" placeholder="Select End Date" required>
                                </div>
                            </div>
                           <div class="col-md-2">
                                <div class="form-group">
                                    <input type="submit" name="submit" value="Submit" class="btn blue">
                                </div>
                            </div>
						</form>
                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Profit and Loss Statement
                                </div>
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body">
                               
                                    
    <?php
  echo "<table cellspacing=0px border=1 cellpadding=4px width=50% align=center style='border:1px solid lightgrey; margin:15px auto; line-height:35px;'>";
			  
			   echo "<tr><td style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Revenue from Operations (Income)</td><th style='text-align:center'>".$currency." ".number_format($income,2)."</td></tr>";
			   echo "<tr><td style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Other Income</td><th style='text-align:center'>".$currency." ".number_format($oth_income,2)."</td></tr>";
			   echo "<tr><b><th style='text-align:left;'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;A. Gross Profit:</th><th style='text-align:center'>".$currency." ".number_format($profit,2)."</th></b></tr>";
			   
			   echo "<tr><td style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Purchase</td><th style='text-align:center'>".$currency." ".number_format($purchase,2)."</td></tr>";
			   echo "<tr><b><th style='text-align:left;'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;B. Total Purchase:</th><th style='text-align:center'>".$currency." ".number_format($purchase,2)."</th></b></tr>";
			   
			   echo "<tr><td style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Expenses</td><th style='text-align:center'>".$currency." ".number_format($expenses,2)."</td></tr>";
			   echo "<tr><td style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Other Expenses</td><th style='text-align:center'>".$currency." ".number_format($oth_expenses,2)."</td></tr>";
			   echo "<tr><b><th style='text-align:left;'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;C. Total Expenses:</th><th style='text-align:center'>".$currency." ".number_format($ttl_exp,2)."</th></b></tr>";
			   
			   
			   
			   echo "<tr><b><th style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Net Profit/Loss before Tax{A-(B+C)}:</th><th style='text-align:center'>".$currency." ".number_format($net_pro,2)."</th></b></tr>";
			  
			  
			 echo "<tr><b><th style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Current Tax:</th><th style='text-align:center'>".$currency." ".number_format($tax,2)."</th></b></tr>";

			echo "<tr><b><th style='text-align:left'> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Net Profit/Loss:</th><th style='text-align:center'>".$currency." ".number_format($net_pro-$tax,2)."</th></b></tr></table>";  
    ?>
                               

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