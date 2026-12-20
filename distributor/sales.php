<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/List Invoice Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	

	 
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 
         $qrytra="select * from customer where company='".$_SESSION['company']."' and adder='".$_SESSION['user_id']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $cus='';
    $id='';
    $cus.='<option value="CASH">CASH</option>';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
      $id.='<option value="'.$rst['sno'].'">'.$rst['sno'].'</option>';
      }
		$s_date = date('Y-m-d',strtotime($_POST['s_date']));
		
		if(isset($_POST['e_date']))
		{
		$e_date = date('Y-m-d',strtotime($_POST['e_date']));
		}
		else
		{
		$e_date = date('Y-m-d');
		}
    
    /*******************************
     * Begin Search Condition Code 
     ********************************/
    if(isset($_POST['search']))
              {
        $lpp='';
        if($_POST['s_date']){
            $lpp = "s_date between '".$s_date."' and '".$e_date."' and";
        }
    			 //--N.K. BHARTI - 22-Mar-2017
                         
                  //$cashinv = $_POST['cashinv'] != "" ? ($_POST['cashinv'] == 1 ? "and customer == 'CASH'"  : "customer != 'CASH'") : "";
                  $aaa="where $lpp invoice_to like '%".$_POST['userid']."%' and invoice_no like '%".$_POST['invoice_no']."%' and id like '%".$_POST['s_id']."%' and dis_id ='".$_SESSION['user_id']."' and company_id='".$_SESSION['company_id']."'";
                  
              }
              else {
                  $aaa="where dis_id ='".$_SESSION['user_id']."' and company_id='".$_SESSION['company_id']."'";
                
              }
    /*******************************
     * End Search Condition Code 
     ********************************/
    
    /**************************************
     * Begin Total Calculation of amount, paid, od, unit, tds etc
     **************************************/
   
	/**************************************
     * Begin Total Calculation of amount, paid, od, unit, tds etc
     **************************************/         
              
   
    ?>
    <!----------------------- Start : Your page Content ----------------------->


    <!-- Content Wrapper. Contains page content -->
    <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="index.php"><i class="fa fa-pencil"></i>Accounting & Finance</a></li>
                <li class="active">List Invoice</li>
            </ol>
        </section>
        <section class="content-header">
            <h1>List Invoice</h1>
        </section>
        <!-- BEGIN TAB SECTION-->
<!--        <section class="tab-sec">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <ul class="nav nav-tabs">
							  <li>
								<a href="invoice.php">Generate Invoice</a>
							  </li>
							  <li>
								<a href="cash_bill.php">Generate Cash Bill</a>
							  </li>
							  <li class="active">
								<a href="sales.php?p=1">Invoice List</a>
							  </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>-->
        <!--END TAB SECTION-->


        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <form class="mart15" method="post" action="sales.php?p=1">
                            <div class="col-md-2 no-padding">
                                <div class="form-group">
                                    <input type="text" name="s_id" id="s_id" class="form-control" placeholder="Sale ID">
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <input type="text" name="invoice_no" id="invoice_no" class="form-control" placeholder="Invoice No.">
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                   <input type="hidden" name="p" value="1">
									<select name="userid" id="userid" class="form-control" placeholder="Customer Name"><option value=""> Select Customer Name</option><?php echo $cus ?></select>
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
							<div class="col-md-2">
                                <div class="form-group">
                                    <input type="submit" name="search" value="Search" class="btn blue">
                                </div>
                            </div>
                        </form>
                    </div>
<!--                    <div class="col-md-12 col-sm-12 col-xs-12">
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
                            
                    </div>-->
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Invoice List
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
                                                <th>Customer Name</th>
                                                <!--<th>Product/Service</th> -->
                                                <!--<th>HSN/SAC</th>-->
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
    // --- MAIN QUERY FOR RESULT STARTS HERE
     $qrytrans = "select * from dis_invoice $aaa";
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
    $qrytrans = "select * from dis_invoice $aaa order by s_date DESC limit $s,15";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        
       if($rowtrans['od'] == 0)
		{
		$page = 'sales.php';
		}
		else
		{
		$page = 'update_od.php';
		}
		
		
		if($rowtrans['paid']+$rowtrans['tds'] == 0)
		{
			$editpage = 'sales_e.php';
		}
		else
		{
			$editpage = 'sales.php';
		}
                
                if($rowtrans['invoice_to']=='CASH')
                {
                    $print='print_cash_bill.php';
                }
                else
                {
                    $print='print_invoice.php';
                }
		
 
        $j = (($_REQUEST['p'] - 1) * 15) + $i;
        echo"<tr><td>".$rowtrans['id']."</td>"; 
        echo "<td><a href=$print?nid=".$rowtrans['invoice_no']." target='_blank'>".$rowtrans['invoice_no']."</a></td>";
        echo "<td>".$rowtrans['invoice_to']."</td>";  
      
	  $qrytrans1="select * from dis_invoice_trans where  dis_invoice_id ='".$rowtrans['id']."'";
        $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
//	$rowtrans1 = mysql_fetch_array($rstrans1); 
        $total_amt=$dis_amt=$tax_amt=0;
        while ($rowtrans2 = mysql_fetch_array($rstrans1)) {
//            print_r($rowtrans2);
//            echo "sdfdsfsdf";
             $total_amt1 = $rowtrans2['quantity'] * $rowtrans2['rate'];
               $total_amt +=$total_amt1;
             $dis_amt1 = ($total_amt1*$rowtrans2['discount_percent'])/100;
              $dis_amt +=$dis_amt1;
              if($rowtrans2['gst_type'] == 'IGST')
              {
                 $tax_amt +=$rowtrans2['igst_amt']; 
              }
              elseif($rowtrans2['gst_type']=='UTGST')
              {
                $tax_amt +=$rowtrans2['utgst_amt'];  
              }
              else{
                $rt=$rowtrans2['sgst_amt']+$rowtrans2['cgst_amt'];//$sgst_amt+$cgst_amt;  
                $tax_amt +=$rt;
              }
//              $tax_amt1 = ($total_amt1*$rowtrans2['tax_percent'])/100;
//              $tax_amt +=$tax_amt1;
              $net_pay = $total_amt+$tax_amt-$dis_amt;
          } 
	echo "<td>".date('d-M-Y',strtotime($rowtrans['s_date']))."</td>";
	echo "<td>".date('d-M-Y',strtotime($rowtrans['due_date']))."</td>";
        echo "<td>".$total_amt."</td>";
      
        echo "<td>".$dis_amt."</td>";
       
        echo "<td>".$tax_amt."</td>";  
          echo "<td>".$net_pay."</td>";
    	echo "<td width='120px'>
                    <a data-toggle='modal' href='sales_mdetails.php?id=".$rowtrans['id']."' data-target='#myModal' data-backdrop='static' data-keyboard='false' class='btn btn-default btn-xs'><i class='fa fa-eye'></i></a> ";
        echo '<a href="sales_e.php?id='.$rowtrans['id'].'&p='.$_REQUEST['p'].'" class="btn btn-default btn-xs" title="Edit"><i class="fa fa-pencil"></i></a> ';
        echo '<a href="'.$print.'?nid='.$rowtrans['invoice_no'].'" target="_blank" class="btn btn-default btn-xs" title="print invoice "><i class="fa fa-print"></i></a> ';
        echo '<a href="dlt_sales.php?id='.$rowtrans['id'].'&p='.$_REQUEST['p'].'" class="btn btn-default btn-xs" title="Click To Delete"><i class="fa fa-trash-o"></i></a> ';
//					echo "<a href='dlt_sales.php?id='".$rowtrans['id']."'&p='".$_REQUEST['p']."' id='" . $row['id'] . "' title='Click To Delete' id='btn btn-default btn-xs' class='delbutton btn btn-default btn-xs'> <i class='fa fa-trash-o'></i></a>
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
    <!-- End : Your page Content -->
<?php include_once("footer.php"); ?>
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date').datepick();
$('#e_date').datepick();
});
</script>
    <?php
} //end of check login if condition
?>