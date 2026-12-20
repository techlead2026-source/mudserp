<!DOCTYPE html>
<?php
include_once('chklogin.php');
if (!empty($val) && $val == 1 && !empty($_SESSION['company']) && !empty($_SESSION['company_id'])) {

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
					";
              }
              else {
                  $aaa = "where company='".mysql_real_escape_string($_SESSION['company'], $db)."'
                          and p_date between '".$s_date."' and '".$e_date."'";
              }

    $company_id = (int) $_SESSION['company_id'];
    $auto_pi_column = mysql_query(
        "SHOW COLUMNS FROM proforma_invoice WHERE Field = 'is_auto_pi'",
        $db
    ) or die(mysql_error($db));
    $company_sql = "'" . mysql_real_escape_string($_SESSION['company'], $db) . "'";
    $legacy_auto_pi_sql = "
        SELECT legacy.sno AS sales_id
        FROM proforma_sales AS legacy
        INNER JOIN proforma_invoice AS pi
            ON pi.sales_id = legacy.sno AND pi.company = legacy.company
        WHERE legacy.company = $company_sql
          AND legacy.b_id = 0
          AND legacy.p_date BETWEEN '$s_date' AND '$e_date'
          AND legacy.remark = 'Automatically generated on Stage 7 CREDITED'
    ";

    if (mysql_num_rows($auto_pi_column) > 0) {
        $auto_pi_ids_sql = "
            SELECT pi.sales_id
            FROM proforma_invoice AS pi
            WHERE pi.company = $company_sql AND pi.is_auto_pi = 1
            UNION
            $legacy_auto_pi_sql
        ";
    } else {
        $auto_pi_ids_sql = "
            SELECT DISTINCT legacy_pi.sales_id
            FROM ($legacy_auto_pi_sql) AS legacy_pi
        ";
    }

    $auto_pi_from = "
        FROM proforma_sales
        INNER JOIN ($auto_pi_ids_sql) AS auto_pi ON auto_pi.sales_id = proforma_sales.sno
    ";
    $aaa .= " AND b_id = 0 ";
    /*******************************
     * End Search Condition Code 
     ********************************/
    
    /**************************************
     * Begin Total Calculation of amount, paid, od, unit, tds etc
     **************************************/
    $qrytrans1 = "
        SELECT COUNT(*) AS invoice_count, SUM(total) AS total, SUM(paid) AS paid,
               SUM(od) AS od, SUM(unit) AS unit, SUM(samt) AS samt, SUM(tds) AS tds
        $auto_pi_from $aaa
    ";
    $rstrans1 = mysql_query($qrytrans1, $db) or die(mysql_error($db));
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
                <h1>Auto Proforma Invoices</h1>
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
                        <form class="mart15" method="get" action="auto_proforma_sales.php">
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
                                    <i class="fa fa-cogs"></i>Auto Proforma Invoices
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
                                                <!--<th>Edit</th> -->
                                                <th>Invoice</th>
                                                <th>B2B Invoice</th>
                                                <th>Customer Name</th>
                                                <th>Description</th>
												<th>Sub Company</th>
                                                <!--<th>Product/Service</th> -->
                                                <th>Sale Date</th>
                                                <th>Due Date</th>
                                                <!--<th>Rate(INR)</th>-->
                                                <!--<th>Units</th>-->
                                               
                                            	
                                            	<th>Total Price</th>
                                                <th>Discount</th>
                                            	<th>Total GST</th>
                                                 <th>Net Payable</th>
                                                <!--<th>Remark</th>-->
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
    <?php
    $a = (int) $rowtrans1['invoice_count'];
    $max = max(1, (int) ceil($a / 15));
    $requested_page = isset($_GET['p']) && is_scalar($_GET['p']) ? (int) $_GET['p'] : 1;
    $p = min($max, max(1, $requested_page));
    $s = ($p - 1) * 15;

    $qrytrans = "SELECT proforma_sales.* $auto_pi_from $aaa ORDER BY p_date DESC, sno DESC LIMIT $s,15";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $page_rows = array();
    $sales_ids = array();
    while ($sale = mysql_fetch_assoc($rstrans)) {
        $page_rows[] = $sale;
        $sales_ids[] = (int) $sale['sno'];
    }

    $descriptions_by_sale = array();
    if ($sales_ids) {
        $sales_id_list = implode(',', $sales_ids);
        $description_sql = "
            SELECT ps.sno AS sale_id, prep.description
            FROM proforma_sales AS ps
            INNER JOIN proforma_pre AS prep
                ON prep.maxid = ps.maxid
               AND prep.session_id = ps.session_id
               AND prep.company_id = $company_id
            WHERE ps.sno IN ($sales_id_list)
              AND prep.description IS NOT NULL
              AND TRIM(prep.description) <> ''
            ORDER BY ps.sno, prep.milestone_stage, prep.description
        ";
        $description_result = mysql_query($description_sql, $db) or die(mysql_error($db));
        while ($line = mysql_fetch_assoc($description_result)) {
            $descriptions_by_sale[(int) $line['sale_id']][] = $line['description'];
        }
    }

    if (!$page_rows) {
        echo '<tr><td colspan="13" class="text-center">No auto proforma invoices found.</td></tr>';
    }

    $i = 1;
    foreach ($page_rows as $rowtrans) {
       if($rowtrans['od'] == 0)
		{
		$page = 'proforma_sales.php';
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
			$editpage = 'proforma_sales.php';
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
 
        $j = $s + $i;
        echo"<tr><td>".$rowtrans['sno']."</td>";
		//echo"<td><a href=$editpage?id=".$rowtrans['sno']."&p=".$p." class='btn btn-primary btn-sm'><i class='fa fa-pencil'></i></a></td>";
    echo "<td><a href=gen_pro_invoice.php?nid=".$rowtrans['sno']." target='_blank'>".$rowtrans['invoice']."</a></td>";
    echo "<td><a href=gen_pro_invoice_new.php?nid=".$rowtrans['sno']." target='_blank'>".$rowtrans['invoice']."</a></td>";
        echo"<td title='".$rowtrans['customer']."'>".mb_substr($rowtrans['customer'],0,25)."</td>";
		
        echo '<td>';
        $sale_id = (int) $rowtrans['sno'];
        if (!empty($descriptions_by_sale[$sale_id])) {
            echo '<ul class="mb-0" style="padding-left: 18px; margin-bottom: 0;">';
            foreach ($descriptions_by_sale[$sale_id] as $description) {
                echo '<li>' . htmlspecialchars($description, ENT_QUOTES, 'UTF-8') . '</li>';
            }
            echo '</ul>';
        } else {
            echo '&mdash;';
        }
        echo '</td>';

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
			LIMIT 1
		";

		$rs_sub_company = mysqli_query($conn, $qry_sub_company)
			or die(mysqli_error($conn));

		if ($row_sub_company = mysqli_fetch_assoc($rs_sub_company)) {
			$sub_company_name = $row_sub_company['short_company'];
		}

		echo "<td>".htmlspecialchars($sub_company_name)."</td>";

		/* ===== SUB COMPANY END ===== */

    /* ++++ Product & Services 
    if($rowtrans['service']=='Multiple')
	{
	echo"<td><a data-toggle='modal' href='sales_mdetails.php?id=".$rowtrans['sno']."' data-target='#myModal' data-backdrop='static' data-keyboard='false'><b>".$rowtrans['service']."</b></a></td>";
	}
	else {
	echo"<td title='".$rowtrans['service']."'>".mb_substr($rowtrans['service'],0,25)."</td>";
    }
	*/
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
    	echo "<td width='120px'>
                    <a data-toggle='modal' href='proforma_sales_mdetails.php?id=".$rowtrans['sno']."' data-target='#myModal' data-backdrop='static' data-keyboard='false' class='btn btn-default btn-xs'><i class='fa fa-eye'></i></a> ";
        echo '<a href="proforma_sales_e.php?id='.$rowtrans['sno'].'&p='.$p.'" class="btn btn-default btn-xs" title="Edit"><i class="fa fa-pencil"></i></a> ';
        echo '<a href="'.$print.'?nid='.$rowtrans['sno'].'" target="_blank" class="btn btn-default btn-xs" title="print invoice "><i class="fa fa-print"></i></a> ';
         echo '<a href="dlt_proforma_sales.php?id='.$rowtrans['sno'].'&p='.$p.'"  id="'.$row['tkt_id'].'" class="btn btn-default btn-xs" title="Click To Delete"><i class="fa fa-trash-o"></i></a> ';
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
                                            <?php
                                            $start = $a > 0 ? $s + 1 : 0;
                                            $end = min($s + 15, $a);
                                            echo "Showing $start to $end of $a entries";
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-md-7 col-sm-12">
                                        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                                            <ul style="visibility: visible;" class="pagination">
    <?php
    $page_url = function ($page_number) {
        $params = $_GET;
        $params['p'] = $page_number;

        return htmlspecialchars('auto_proforma_sales.php?' . http_build_query($params), ENT_QUOTES, 'UTF-8');
    };

    if ($max > 1) {
        echo '<li class="prev"><a href="' . $page_url(1) . '" title="First"><i class="fa fa-angle-double-left"></i></a></li>';
        if ($p > 1) {
            echo '<li class="prev"><a href="' . $page_url($p - 1) . '" title="Prev"><i class="fa fa-angle-left"></i></a></li>';
        }
        for ($page_number = max(1, $p - 4); $page_number <= min($max, $p + 4); $page_number++) {
            $active = $page_number === $p ? ' class="active"' : '';
            echo '<li' . $active . '><a href="' . $page_url($page_number) . '">' . $page_number . '</a></li>';
        }
        if ($p < $max) {
            echo '<li class="next"><a href="' . $page_url($p + 1) . '" title="Next"><i class="fa fa-angle-right"></i></a></li>';
        }
        echo '<li class="next"><a href="' . $page_url($max) . '" title="Last"><i class="fa fa-angle-double-right"></i></a></li>';
    }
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