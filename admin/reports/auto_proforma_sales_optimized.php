<!DOCTYPE html>
<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');
if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/List Invoice Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

    $qrycat="select * from pr_category where company='".$_SESSION['company']."' order by name";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
	  while($rowcat = mysql_fetch_assoc($rscat))
      {
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
	  }

	  $qryacc_n="select * from account_name order by name";
      $rsacc_n = mysql_query($qryacc_n) or die (mysql_error($db));
      $acc_n='';
	  while($rowacc_n = mysql_fetch_assoc($rsacc_n))
      {
          $acc_n.='<option value="'.$rowacc_n['name'].'">'.$rowacc_n['name'].'</option>';
	  }

	  $qryacc_t="select * from account_type order by name";
      $rsacc_t = mysql_query($qryacc_t) or die (mysql_error($db));
      $acc_t='';
	  while($rowacc_t = mysql_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option value="'.$rowacc_t['name'].'">'.$rowacc_t['name'].'</option>';
	  }


	 $qrypro="select * from products where company='".$_SESSION['company']."' order by product";
      $rspro = mysql_query($qrypro) or die (mysql_error($db));
      $pro='';
	  while($rst = mysql_fetch_assoc($rspro))
      {
          $pro.='<option value="'.$rst['product'].'">'.$rst['product'].'</option>';
	  }


	 $qrytra="select * from services where company='".$_SESSION['company']."' order by service";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));

	  while($rst = mysql_fetch_assoc($rstr))
      {
          $pro.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
	  }

	  $qrytra="select * from customer where company='".$_SESSION['company']."' order by name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $cus='';
	  $id='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  $id.='<option value="'.$rst['sno'].'">'.$rst['sno'].'</option>';
      }

	  $qrytra="select * from bank where company='".$_SESSION['company']."' order by name";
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
//		$s_date = date('Y-m-d',strtotime($_REQUEST['s_date']));
                if (date('m') <= 3) {//Upto June 2014-2015
//                   echo  $financial_year = (date('Y')-1) . '-' . date('Y');
                    $s_date = (date('Y')-1)."-03-31";
                    $e_date = date('Y')."-04-01";
                } else {//After June 2015-2016
//                    echo $financial_year = date('Y') . '-' . (date('Y') + 1);
                     $s_date = date('Y')."-03-31";
                    $e_date = (date('Y')+1)."-04-01";
                }
		if(isset($_REQUEST['e_date']))
		{
                    $e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));
		}
		if($_REQUEST['s_date'] !='')
		{
		$s_date = date('Y-m-d',strtotime($_REQUEST['s_date']));
		}

//                echo "dsfsdfsdf";

    /*******************************
     * Begin Search Condition Code
     ********************************/

    // Only show proforma sales that have an auto-generated ("auto proforma")
    // invoice against them (proforma_invoice.is_auto_pi = 1).
    $auto_pi_condition = "
        AND sno IN (
            SELECT sales_id
            FROM proforma_invoice
            WHERE is_auto_pi = 1
              AND company = '".mysql_real_escape_string($_SESSION['company'])."'
        )
    ";

    if(isset($_REQUEST['search']))
              {
				  $sub_company_condition = '';

					if (
						isset($_REQUEST['sub_company']) &&
						$_REQUEST['sub_company'] != ''
					) {
						$sub_company_condition = "
							AND sno IN (
								SELECT sales_id
								FROM proforma_invoice
								WHERE sub_company = '".(int)$_REQUEST['sub_company']."'
								  AND company = '".mysql_real_escape_string($_SESSION['company'])."'
							)
						";
					}
    			 //--N.K. BHARTI - 22-Mar-2017
                  //$cashinv = $_REQUEST['cashinv'] != "" ? ($_REQUEST['cashinv'] == 1 ? "and customer == 'CASH'"  : "customer != 'CASH'") : "";
                  $aaa = "
						WHERE p_date BETWEEN '".$s_date."' AND '".$e_date."'
						AND customer LIKE '%".mysql_real_escape_string($_REQUEST['userid'])."%'
						AND sno LIKE '%".mysql_real_escape_string($_REQUEST['s_id'])."%'
						AND service LIKE '%".mysql_real_escape_string($_REQUEST['service'])."%'
						AND company = '".mysql_real_escape_string($_SESSION['company'])."'
						$sub_company_condition
						$auto_pi_condition
					";
                 $cc_ser ="&s_date=".$s_date."&e_date=".$e_date."&customer=".$_REQUEST['userid']."&sales_id=".$_REQUEST['s_id']."&service=".$_REQUEST['service']."&sub_company=".(int)$_REQUEST['sub_company']."&search=search";

              }
              else {
                   $cc_ser ="&s_date=".$s_date."&e_date=".$e_date."&search=search1";
                  $aaa="where company='".$_SESSION['company']."' and p_date between '".$s_date."' and '".$e_date."' $auto_pi_condition";

              }
    /*******************************
     * End Search Condition Code
     ********************************/

    /**************************************
     * Begin Total Calculation of amount, paid, od, unit, tds etc
     **************************************/
    $qrytrans1="select sum(total) as total, sum(paid) as paid, sum(od) as od, sum(unit) as unit, sum(samt) as samt, sum(tds) as tds from proforma_sales $aaa";
      $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
	$rowtrans1 = mysql_fetch_array($rstrans1);
	$total=0.00+$rowtrans1['total'];
	$paid =0.00+$rowtrans1['paid'];
	$od =0.00+$rowtrans1['od'];
	$unit=0.00+$rowtrans1['unit'];
	$samt =0.00+$rowtrans1['samt'];
	$tds =0.00+$rowtrans1['tds'];
	/**************************************
     * Begin Total Calculation of amount, paid, od, unit, tds etc
     **************************************/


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
    <div style="min-height: 903px;" class="content-wrapper">

        <section class="content-header">
            <div class="col-md-8">
                <h1>Auto Generated PI From Stage 7 [CREDITED]</h1>
            </div>
            <div class="col-md-4">
                <ul class="nav navbar-nav navbar-right">

                           <?php
                if($_SESSION['product_type']=='ERP'){
     ?> <li class="cus-btn"><a href="proforma_invoice.php?p=1"><i class="fa fa-plus"></i></a> </li>  <?php
}else{
    ?> <li class="cus-btn"><a href="<?php echo $page_link;?>/accounts/proforma_invoice.php?p=1"><i class="fa fa-plus"></i></a> </li>  <?php
}

                ?>



<!-- 
                    <li class="dow-btn" style="background-color: #26A69A; color: #fff;">
                      <a style="background-color: #26A69A; color: #fff;" target="_blank" href="print_pdf.php?p=1<?php // echo $cc_ser; ?>" ><i class="fa fa-print"></i></a>
                      <br></li> -->

                        <li class="">
                            <form role="form" method="get" action="proforma_sales_exports.php" style="float:right; margin-right:10px;">
                                <input type="hidden" name="p" value="1">
                                <input type="hidden" name="s_id" value="<?php echo $_GET['s_id']; ?>">
                                <input type="hidden" name="userid" value="<?php echo $_GET['userid']; ?>">
                                <input type="hidden" name="service" value="<?php echo $_GET['service']; ?>">
                                <input type="hidden" name="cashinv" value="<?php echo $_GET['cashinv']; ?>">
                                <input type="hidden" name="s_date" value="<?php echo $_GET['s_date']; ?>">
                                <input type="hidden" name="e_date" value="<?php echo $_GET['e_date']; ?>">
                                <input type="hidden" name="search" value="<?php echo $_GET['search']; ?>">
                                <button type="submit" name="export" class="dow-btn"  value="Export CDR"><i class="fa fa-download"></i></button>
                            </form>
                        </li>


                </ul>
              </div>

        </section>
        <!-- BEGIN TAB SECTION-->
    <!---
        <section class="tab-sec">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <ul class="nav nav-tabs">
						<!---	  <li>
								<a href="invoice.php">Generate Invoice</a>
							  </li>
							  <li>
								<a href="cash_bill.php">Generate Cash Bill</a>
							  </li>
							  <li class="active">
								<a href="sales.php?p=1">View All Invoices</a>
							  </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
--->
        <!--END TAB SECTION-->


        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <form class="mart15" method="get" action="auto_proforma_sales_optimized.php?p=1">
                            <div class="col-md-1 no-padding">
                                <div class="form-group">
                                    <input type="text" name="s_id" id="s_id" class="form-control" placeholder="Sale ID">
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                   <input type="hidden" name="p" value="1">
										<select name="userid" id="userid" class="form-control select2-class" placeholder="Customer Name"><option value=""> Select Customer Name</option><?php echo $cus ?></select>
                                </div>
                            </div>
																				<?php
							// sub company filter
							$qry_invoice_company = "
								SELECT id, company_id, short_company
								FROM company_invoice_master
								WHERE company_id = '".(int)$_SESSION['company_id']."'
								  AND short_company IS NOT NULL
								  AND short_company != ''
								ORDER BY short_company ASC
							";

							$rs_invoice_company = mysqli_query($conn, $qry_invoice_company)
								or die(mysqli_error($conn));

							?>

							<div class="col-md-2">
								<div class="form-group">



									<select
										name="sub_company"
										id="sub_company"
										class="form-control no-border-radius"
									>

										<option value="">Select Sub Company</option>

										<?php
										while ($row_invoice_company = mysqli_fetch_assoc($rs_invoice_company)) {
										?>
										   <option
											value="<?php echo (int)$row_invoice_company['id']; ?>"
											<?php
											if (
												isset($_REQUEST['sub_company']) &&
												(int)$_REQUEST['sub_company'] == (int)$row_invoice_company['id']
											) {
												echo 'selected="selected"';
											}
											?>
										>
											<?php echo htmlspecialchars($row_invoice_company['short_company']); ?>
										</option>
										<?php
										}
										?>

									</select>

								</div>
							</div>

                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
									<select name="service" id="service" class="form-control"><option value="">Select Product/Service</option><?php echo $pro ?></select>
                                </div>
                            </div>

                        	<!-- New filter : N.K.Bharti -->
                        <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
									<select name="cashinv" id="service" class="form-control">
                                    	<option value="">Seleck invoice type</option>
                                        <option value="1"> Cash </option>
                                        <option value="2"> Invoice </option>
                                	</select>
                                </div>
                            </div>

                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date">
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                   <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date">
                                </div>
                            </div>
							<div class="col-md-1">
                                <div class="form-group">
                                    <input type="submit" name="search" value="Search" class="btn blue">
                                </div>
                            </div>
                        </form>

                    </div>
                    <?php
                if($_SESSION['product_type']=='ERP'){
     ?>

      <div class="col-md-12 col-sm-12 col-xs-12">
							<div class="form-group col-md-3">
                                <button class="btn btn-success">Total Units: <?php echo $unit; ?></button>
                            </div>
                            <div class="form-group col-md-3">
                                <button class="btn blue">Net Payable: <?php echo $currency.' '.number_format($total,2); ?></button>
                            </div>
							<div class="form-group col-md-3">
                                <button class="btn btn-warning">Paid Amount: <?php echo $currency.' '.number_format($paid,2); ?></button>
                            </div>
							<div class="form-group col-md-3">
                                <button class="btn btn-info">Over Draft: <?php echo $currency.' '.number_format($od,2); ?></button>
                            </div>


                    </div>

         <?php
}else{
    ?>

 <div class="col-md-12 col-sm-12 col-xs-12">

							<div class="form-group col-md-4">
                                <button class="btn btn-success">Total Units Billed in the current fiscal Year: <?php echo $unit; ?></button>
                            </div>
                            <div class="form-group col-md-4">
                                <button class="btn blue">Net Billed Sale Amount in the current fiscal Year: <?php echo $currency.' '.number_format($total,2); ?></button>
                            </div>

                                               </div>

        <?php
}

                ?>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Auto Generated PI From Stage 7 [CREDITED]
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
                                                <th>Sale ID</th>
                                                <th>Invoice</th>
                                                <th>Customer Name</th>
												<th>Sub Company</th>
                                                <th>Product/Service</th>
                                                <th>Sale Date</th>
                                                <th>Due Date</th>


                                            	<th>Total Price</th>
                                                <th>Discount</th>
                                            	<th>Total GST</th>
                                                 <th>Net Payable</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
    <?php
    // --- MAIN QUERY FOR RESULT STARTS HERE
     $qrytrans = "select * from proforma_sales $aaa and b_id=0";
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
    $qrytrans = "select * from proforma_sales $aaa and b_id=0 order by p_date DESC limit $s,15";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;
    while ($rowtrans = mysql_fetch_array($rstrans)) {

       if($rowtrans['od'] == 0)
		{
		$page = 'auto_proforma_sales_optimized.php';
		}
		else
		{
		$page = 'update_od.php';
		}


		if($rowtrans['paid']+$rowtrans['tds'] == 0)
		{
			$editpage = 'proforma_sales_e.php';
		}
		else
		{
			$editpage = 'auto_proforma_sales_optimized.php';
		}

                if($rowtrans['customer']=='CASH')
                {
//                    $print='print_proforma_cash_bill.php';
                    $print='print_proforma_invoice.php';
                }
                else
                {
                    $print='print_proforma_invoice.php';
                }

	$qry_cus="select sno from customer where name='".$rowtrans['customer']."' and company='".$_SESSION['company']."'";
	$rs_cus=mysql_query($qry_cus) or die(mysql_error($db));
	$row_cus=mysql_fetch_array($rs_cus);

        $j = (($_REQUEST['p'] - 1) * 15) + $i;
        echo"<tr><td>".$rowtrans['sno']."</td>";
		
    echo "<td>".$rowtrans['invoice']."</td>";
        echo"<td title='".$rowtrans['customer']."'>".mb_substr($rowtrans['customer'],0,25)."</td>";

		/* ===== SUB COMPANY START ===== */

		$sub_company_name = '';

		$qry_sub_company = "
			SELECT cim.short_company
			FROM proforma_invoice pi
			LEFT JOIN company_invoice_master cim
				ON cim.id = pi.sub_company
			   AND cim.company_id = '".(int)$_SESSION['company_id']."'
			WHERE pi.sales_id = '".(int)$rowtrans['sno']."'
			  AND pi.company = '".mysql_real_escape_string($_SESSION['company'])."'
			  AND cim.status = 1
			LIMIT 1
		";

		$rs_sub_company = mysqli_query($conn, $qry_sub_company)
			or die(mysqli_error($conn));

		if ($row_sub_company = mysqli_fetch_assoc($rs_sub_company)) {
			$sub_company_name = $row_sub_company['short_company'];
		}

		echo "<td>".htmlspecialchars($sub_company_name)."</td>";

		/* ===== SUB COMPANY END ===== */

    /* ===== PRODUCT / SERVICE LIST START =====
       Multiple products/services under one sale are listed as <li> items
       in a single column (same style as the invoice print page), each
       showing the product/service name plus its description; a single
       product is shown as plain text + description. */
    $qry_pre_services = "select service, description, milestone_stage from proforma_pre
        where session_id='".mysql_real_escape_string($rowtrans['session_id'])."'
          and maxid='".(int)$rowtrans['maxid']."'
          and customer='".mysql_real_escape_string($rowtrans['customer'])."'";
    $rs_pre_services = mysql_query($qry_pre_services, $db) or die(mysql_error($db));
    $service_list = array();
    while ($row_service = mysql_fetch_assoc($rs_pre_services)) {
        $svc_name = trim((string) $row_service['service']);
        $svc_desc = trim((string) $row_service['description']);
        $svc_stage = trim((string) $row_service['milestone_stage']);
        if ($svc_name !== '' || $svc_desc !== '' || $svc_stage !== '') {
            $service_list[] = array('service' => $svc_name, 'description' => $svc_desc, 'stage' => $svc_stage);
        }
    }

    $format_service_line = function ($item) {
        $label = htmlspecialchars(mb_substr($item['service'], 0, 25));
        if ($item['description'] !== '') {
            $label .= ' - ' . htmlspecialchars(mb_substr($item['description'], 0, 40));
        }
        if ($item['stage'] !== '') {
            $label .= ' (' . htmlspecialchars($item['stage']) . ')';
        }
        return $label;
    };
    $format_service_title = function ($item) {
        $parts = array($item['service']);
        if ($item['description'] !== '') { $parts[] = $item['description']; }
        if ($item['stage'] !== '') { $parts[] = $item['stage']; }
        return htmlspecialchars(implode(' - ', $parts));
    };

    if (php8_count($service_list) > 1) {
        echo "<td><ul style='margin:0;padding-left:16px;text-align:left;'>";
        foreach ($service_list as $item) {
            echo "<li title='".$format_service_title($item)."'>".$format_service_line($item)."</li>";
        }
        echo "</ul></td>";
    } elseif (php8_count($service_list) === 1) {
        $item = $service_list[0];
        echo "<td title='".$format_service_title($item)."'>".$format_service_line($item)."</td>";
    } else {
        // Fallback to the sale's own service field if proforma_pre has nothing.
        echo "<td title='".htmlspecialchars((string) $rowtrans['service'])."'>".htmlspecialchars(mb_substr((string) $rowtrans['service'], 0, 25))."</td>";
    }
    /* ===== PRODUCT / SERVICE LIST END ===== */

	echo "<td>".date('d-M-Y',strtotime($rowtrans['p_date']))."</td><td>".date('d-M-Y',strtotime($rowtrans['due_date']))."</td>";
	/* ++++ Rate ++++ Unit
	if($rowtrans['service']=='Multiple')
	{
	    echo "<td>Multiple</td>";
        $unit_cnt = "Multiple";//echo "<td>Multiple</td>";
	}
	else
	{
		echo "<td>".$rowtrans['rate']."</td>";
    	$unit_cnt = $rowtrans['unit']; //echo "<td>".$rowtrans['unit']."</td>";
	}
    */
    echo "<td><span style='padding:2px !important;'>".$rowtrans['amt']."</span>"
            . "</td><td>".$rowtrans['inv_dis']."</td>"; // --- Total Discount
    echo "<td>".$rowtrans['samt']."</td>"
            . "<td>".$rowtrans['total']."</td>";		 // --- Net  Price



		//echo"<td title='".$rowtrans['remark']."'>".mb_substr($rowtrans['remark'],0,30)."</td>";
    	// Action column: Print only (view/edit/delete buttons removed).
    	echo "<td width='120px'>";
        echo '<a href="'.$print.'?nid='.$rowtrans['sno'].'" target="_blank" class="btn btn-default btn-xs" title="print invoice "><i class="fa fa-print"></i></a> ';
        echo "</td></tr>";

    $i++;
    }
    ?>
                                        </tbody>
                                    </table>
                                </div>

<!-- Modal for showing Multiple product -->
 <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-md" >
       <div class="modal-content">

       </div><!-- /.modal-content -->
   </div>
    <!-- /.modal-dialog -->
 </div>

<!-- Modal Ends -->

<!-- Modal for customer details-->
<div class="modal fade" id="myModalCus" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-sm">
       <div class="modal-content">

       </div><!-- /.modal-content -->
   </div>
    <!-- /.modal-dialog -->
 </div>
 <!-- /.modal -->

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
	<script>
	$(document).ready(function() {
		$('.select2-class').select2();
	});
	</script>
    <!-- End : Your page Content -->
<?php include_once("footer.php"); ?>

    <?php
} //end of check login if condition
?>