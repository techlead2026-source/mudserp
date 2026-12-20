<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Admin/Inventory Sold', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	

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
	 
	 
//	 $qrytra="select * from services where company='".$_SESSION['company']."' order by service";
//      $rstr = mysql_query($qrytra) or die (mysql_error($db));
//      
//	  while($rst = mysql_fetch_assoc($rstr))
//      {
//          $pro.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
//	  }
           $customer_id=$_REQUEST['customer_id'];
	    $customer_id_1 = base64_decode($customer_id, TRUE);
             $qrytra="select * from customer where sno='".$customer_id_1."' and company='".$_SESSION['company']."' order by name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $cus=$customer_name='';
	  $id='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $customer_name=$rst['name'];
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  $id.='<option value="'.$rst['sno'].'">'.$rst['sno'].'</option>';
      }
         $product_name='';
	  $qrytra="select * from stock_trans where company='".$_SESSION['company']."' and cus_id='".$customer_name."' group by product_name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      
        while($rst = mysql_fetch_assoc($rstr))
        {
        $product_name.='<option value="'.$rst['product_name'].'">'.$rst['product_name'].'</option>';
        }
	  
	 
	  
        $qrytra="select * from stock_trans where company='".$_SESSION['company']."' and cus_id='".$customer_name."' group by cate_name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $cate_name='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cate_name.='<option value="'.$rst['cate_name'].'">'.$rst['cate_name'].'</option>';		  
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
    			 //--N.K. BHARTI - 22-Mar-2017
                  //$cashinv = $_REQUEST['cashinv'] != "" ? ($_REQUEST['cashinv'] == 1 ? "and customer == 'CASH'"  : "customer != 'CASH'") : "";
                $dd='';
                  if($_REQUEST['service']){
                      $dd .="product_name='".$_REQUEST['service']."' and ";
                  }
                  if($_REQUEST['cate_name']){
                      $dd .="cate_name='".$_REQUEST['cate_name']."' and ";
                  }
                $aaa="where add_date between '".$s_date."' and '".$e_date."' and $dd  cus_id like '%".$customer_name."%' and   company='".$_SESSION['company']."'";
//                 $cc_ser ="&s_date=".$s_date."&e_date=".$e_date."&customer=".$_REQUEST['userid']."&sales_id=".$_REQUEST['s_id']."&service=".$_REQUEST['service']."&search=search"; 
                         
              }
              else {
//                   $cc_ser ="&s_date=".$s_date."&e_date=".$e_date."&search=search1";
                  $aaa="where company='".$_SESSION['company']."'  and cus_id like '%".$customer_name."%' and add_date between '".$s_date."' and '".$e_date."'";
                
              } 
    /*******************************
     * End Search Condition Code 
     ********************************/
    
      
   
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
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="#"><i class="fa fa-home"></i>Dashboard</a></li>
                <li class="active">Manage Inventory Sold</li>
            </ol>
        </section>
        <section class="content-header">
            <div class="col-md-8">
                <h1>Manage Inventory Sold</h1>
            </div>
<!--            <div class="col-md-4">
                <ul class="nav navbar-nav navbar-right">
                    <li class="dow-btn" style="background-color: #26A69A; color: #fff;">
                      <a style="background-color: #26A69A; color: #fff;" target="_blank" href="print_pdf.php?p=1<?php echo $cc_ser; ?>" ><i class="fa fa-print"></i></a>
                      <br></li> 
                </ul>
              </div>-->
            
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
                        <form class="mart15" method="get" action="inventory-sold.php?p=1">
                             <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <select name="service" id="service" class="form-control">
                                        <option value="">Select Product/Service</option>
                                            <?php echo $product_name ?></select>
                                </div>
                            </div>
                             <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <select name="cate_name" id="cate_name" class="form-control">
                                        <option value="">Select Category</option>
                                            <?php echo $cate_name ?></select>
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                     <input type="hidden" name="p" value="1">
                                   <input type="hidden" name="customer_id" value="<?php echo $_REQUEST['customer_id'];?>">
                                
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
                    
   <?php $cus_sno = base64_encode($rowtrans['sno']); ?>                 
                    <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                   <li>
                      <a href="customers.php?p=1">Customer List Management</a>
                  </li>
                  <li class="">
                      <a href="customer_invoices.php?customer_id=<?php echo $_REQUEST['customer_id'];?>&p=1">Sales Invoices</a>
                  </li>
                                                 
                 <li class="">
                      <a href="tickets-history.php?customer_id=<?php echo $_REQUEST['customer_id'];?>&p=1">Service Tickets History</a>
                  </li>
                      
                <li class="active">
                      <a href="inventory-sold.php?customer_id=<?php echo $_REQUEST['customer_id'];?>&p=1">Inventory Sold</a>
                   </li>
                
                
                
                </ul>
              </div>
            </div>
          </div>
        </section>
    
      
                    
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Manage Inventory Sold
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
                                                <th>S.NO.</th>
                                                <!--<th>Edit</th> -->
                                                <th>Product Name</th>
                                                <th>Category Name</th> 
                                            	<th>QTY.</th> 
                                            </tr>
                                        </thead>
                                        <tbody>
    <?php
    // --- MAIN QUERY FOR RESULT STARTS HERE
     $qrytrans = "select * from stock_trans $aaa group by product_name";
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
      $qrytrans = "select sum(product_cr) as to_cr, sum(product_dr) as to_dr,product_name,cate_name from stock_trans $aaa group by product_name limit $s,15";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    $i = 1;
    $o = 0;
    while ($rowtrans = mysql_fetch_array($rstrans)) {
        
       $to_f =$rowtrans['to_dr']- $rowtrans['to_cr'];
 
        $j = (($_REQUEST['p'] - 1) * 15) + $i;
        echo"<tr><td>".$i."</td>";
    echo "<td> ".$rowtrans['product_name']."</td>"; // --- Total Discount
    echo "<td>".$rowtrans['cate_name']."</td>"
            . "<td>".$to_f."</td>";		 // --- Net  Price
         echo "</tr>";
    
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

    <?php
} //end of check login if condition
?>