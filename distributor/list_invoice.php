<!DOCTYPE html>
<?php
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

    
    /*******************************
     * Begin Search Condition Code 
     ********************************/
    if(isset($_GET['search']))
              {
                  $aaa="where s_date between '".$_GET['s_date']."' and '".$_GET['e_date']."' and invoice_to like '%".$_GET['userid']."%' and  invoice_type like '%".  mysql_real_escape_string($_GET['service'])."%' and company='".$_SESSION['company']."' and dis_id='".$_SESSION['user_id']."'";
                  
              }
              else {
                  $aaa="where company='".$_SESSION['company']."' and dis_id='".$_SESSION['user_id']."'";
                
              }
    /*******************************
     * End Search Condition Code 
     ********************************/
    
    /**************************************
     * Begin Total Calculation of amount, paid, od, unit, tds etc
     **************************************/
    $qrytrans1="select sum(total) as total, sum(credit) as paid, sum(unit) as unit, sum(samt) as samt from dis_invoice $aaa";
      $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
	$rowtrans1 = mysql_fetch_array($rstrans1);
	$total=0.00+$rowtrans1['total'];
	$paid =0.00+$rowtrans1['paid']; 
	$unit=0.00+$rowtrans1['unit'];
	$samt =0.00+$rowtrans1['samt']; 
	/**************************************
     * Begin Total Calculation of amount, paid, od, unit, tds etc
     **************************************/         
              
   
    ?>
    <!----------------------- Start : Your page Content ----------------------->

    <!-- Content Wrapper. Contains page content -->
    <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="index.php"><i class="fa fa-home"></i>Home</a></li>
                <li class="active">List Invoice</li>
            </ol>
        </section>
        <section class="content-header">
            <h1>List Invoice</h1>
        </section>
         <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <form class="mart15" method="get" action="list_invoice.php?p=1">
                            <div class="col-md-1 no-padding">
                                <div class="form-group">
                                    <input type="text" name="s_id" id="s_id" class="form-control" placeholder="Sale ID">
                                </div>
                            </div>
                            <div class="col-md-3 no-padd-rht">
                                <div class="form-group">
                                   <input type="hidden" name="p" value="1">
									<select name="userid" id="userid" class="form-control" placeholder="Customer Name"><option value="">-- Select Customer Name --</option><?php echo $cus ?></select>
                                </div>
                            </div>
                            <div class="col-md-3 no-padd-rht">
                                <div class="form-group">
									<select name="service" id="service" class="form-control"><option value="">-- Select Product/Service --</option><?php echo $pro ?></select>
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <input type="date" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date">
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                   <input type="date" name="e_date" id="e_date" class="form-control" value="<?php echo date("Y-m-d"); ?>" placeholder="Select End Date">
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
                                                <th>Sale Date</th>
                                                <th>Due Date</th>
                                                <!--<th>Rate(INR)</th>-->
                                                <!--<th>Units</th>-->
                                                <th>Net Payable</th>
                                            	<th>Discount</th>
                                            	<th>Total Price</th>
                                            	<th>VAT/S. Tax</th>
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
    $qrytrans = "select * from dis_invoice $aaa  order by id DESC limit $s,15";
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
                
                if($rowtrans['customer']=='CASH')
                {
                    $print='print_cash_bill.php';
                }
                else
                {
                    $print='print_invoice.php';
                }
		
	$qry_cus="select sno from customer where name='".$rowtrans['customer']."' and company='".$_SESSION['company']."'";
	$rs_cus=mysql_query($qry_cus) or die(mysql_error($db));
	$row_cus=mysql_fetch_array($rs_cus);
 
        $j = (($_REQUEST['p'] - 1) * 15) + $i;
        echo"<tr><td>".$rowtrans['sno']."</td>";
    
    
    echo "<td><a href=$print?nid=".$rowtrans['invoice']." target='_blank'>".$rowtrans['invoice']."</a></td>";
        echo"<td title='".$rowtrans['customer']."'><a data-toggle='modal' href='cus_details.php?id=".$row_cus['sno']."' data-target='#myModalCus' data-backdrop='static' data-keyboard='false'>".mb_substr($rowtrans['customer'],0,35)."</a></td>";
     
    /* ++++ Product & Services
    if($rowtrans['service']=='Multiple')
	{
	echo"<td><a data-toggle='modal' href='sales_mdetails.php?id=".$rowtrans['sno']."' data-target='#myModal' data-backdrop='static' data-keyboard='false'><b>".$rowtrans['service']."</b></a></td>";
	}
	else {
	echo"<td title='".$rowtrans['service']."'>".mb_substr($rowtrans['service'],0,25)."</td>";
    }
	*/
    
	echo "<td>".date($rowtrans['p_date'])."</td><td>".date('d-M-Y',strtotime($rowtrans['due_date']))."</td>";
	
    
    /* ++++ Rate ++++ Unit
	if($rowtrans['service']=='Multiple')
	{
	    echo"<td>Multiple</td><td>Multiple</td>";
	}
	else
	{
		echo"<td>".$rowtrans['rate']."</td><td>".$rowtrans['unit']."</td>";
	}
    
    */
    
    echo "<td>".$rowtrans['amt']."</td><td>".$rowtrans['samt']."</td><td>".$rowtrans['total']."</td><td>".$rowtrans['inv_dis']."</td>";
	    
		
		
		//echo"<td title='".$rowtrans['remark']."'>".mb_substr($rowtrans['remark'],0,30)."</td>";
    echo"<td>
    <a data-toggle='modal' href='sales_mdetails.php?id=".$rowtrans['sno']."' data-target='#myModal' data-backdrop='static' data-keyboard='false' class='btn btn-default btn-xs'><i class='fa fa-eye'></i></a> <!-- myModalView -->
    <a href=$editpage?id=".$rowtrans['sno']."&p=".$_REQUEST['p']." class='btn btn-default btn-xs'><i class='fa fa-pencil'></i></a>;
     <a href=dlt_sales.php?id=".$rowtrans['sno']."&p=".$_REQUEST['p']." class='delbutton btn btn-default btn-xs'><span class='fa fa-trash-o'></span></a></td></tr>";
    
    $i++;
    }
    ?>
                                        </tbody>
                                    </table>
                                </div>

<!-- Modal for showing Multiple product -->
 <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-md" style="position:fixed; top:0; right:20px;">
       <div class="modal-content">
   
       </div><!-- /.modal-content -->
   </div>
    <!-- /.modal-dialog -->
 </div>
									
<!-- Modal Ends -->
	
<!-- Modal for customer details-->
<div class="modal fade" id="myModalCus" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-sm" style="position:fixed; top:0; right:20px;">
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