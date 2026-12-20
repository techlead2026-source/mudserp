<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
	
	// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/List Invoice Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	

    $qrycat="select * from pr_category where company='".$_SESSION['company']."' order by name";
      $rscat = mysql_query($qrycat,$db) or die (mysql_error());
      $cat='';
	  while($rowcat = mysql_fetch_assoc($rscat))
      {
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
	  }
		
	  $qryacc_n="select * from account_name order by name";
      $rsacc_n = mysql_query($qryacc_n,$db) or die (mysql_error());
      $acc_n='';
	  while($rowacc_n = mysql_fetch_assoc($rsacc_n))
      {
          $acc_n.='<option value="'.$rowacc_n['name'].'">'.$rowacc_n['name'].'</option>';
	  }
	 
	  $qryacc_t="select * from account_type order by name";
      $rsacc_t = mysql_query($qryacc_t,$db) or die (mysql_error());
      $acc_t='';
	  while($rowacc_t = mysql_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option value="'.$rowacc_t['name'].'">'.$rowacc_t['name'].'</option>';
	  }
	  
	 
	 $qrypro="select * from products where company='".$_SESSION['company']."' order by product";
      $rspro = mysql_query($qrypro,$db) or die (mysql_error());
      $pro='';
	  while($rst = mysql_fetch_assoc($rspro))
      {
          $pro.='<option value="'.$rst['product'].'">'.$rst['product'].'</option>';
	  }
	 
	 
	 $qrytra="select * from services where company='".$_SESSION['company']."' order by service";
      $rstr = mysql_query($qrytra,$db) or die (mysql_error());
      
	  while($rst = mysql_fetch_assoc($rstr))
      {
          $pro.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
	  }
	  
	  $qrytra="select * from customer where company='".$_SESSION['company']."' order by name";
      $rstr = mysql_query($qrytra,$db) or die (mysql_error());
      $cus='';
	  $id='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  $id.='<option value="'.$rst['sno'].'">'.$rst['sno'].'</option>';
      }
	  
	  $qrytra="select * from bank where company='".$_SESSION['company']."' order by name";
      $rstr = mysql_query($qrytra,$db) or die (mysqli_error());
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
  $where = " WHERE company='".$_SESSION['company']."'";

$where .= " AND p_date BETWEEN '".$s_date."' AND '".$e_date."'";


if(!empty($_REQUEST['userid'])){
    $userid = mysqli_real_escape_string($conn, $_REQUEST['userid']);
    $where .= " AND customer = '".$userid."'";
}


if(!empty($_REQUEST['s_id'])){
    $sid = mysqli_real_escape_string($conn, $_REQUEST['s_id']);
    $where .= " AND sno = '".$sid."'";
}


if(!empty($_REQUEST['service'])){
    $service = mysqli_real_escape_string($conn, $_REQUEST['service']);
    $where .= " AND service = '".$service."'";
}

// Credit type filter
if(!empty($_REQUEST['credit_type'])){
    $ctype = mysqli_real_escape_string($conn, $_REQUEST['credit_type']);
    $where .= " AND credit_type = '".$ctype."'";
}

    /*******************************
     * End Search Condition Code 
     ********************************/
    
    /**************************************
     * Begin Total Calculation of amount, paid, od, unit, tds etc
     **************************************/
 //    $qrytrans1="select sum(total) as total, sum(paid) as paid, sum(od) as od, sum(unit) as unit, sum(samt) as samt, sum(tds) as tds from sales $aaa and s_cancel!='cancel'";
 //      $rstrans1 = mysqli_query($qrytrans1, $db) or die (mysqli_error($db));
	// $rowtrans1 = mysqli_fetch_array($rstrans1);
	// $total=0.00+$rowtrans1['total'];
	// $paid =0.00+$rowtrans1['paid'];
	// $od =0.00+$rowtrans1['od'];
	// $unit=0.00+$rowtrans1['unit'];
	// $samt =0.00+$rowtrans1['samt'];
	// $tds =0.00+$rowtrans1['tds'];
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

 $('.amountmanager').trigger('keyup'); 
</script>
<style>
.select2-container .select2-selection--single {
			height: 34px !important;
	}
 #s_id {
			width: 92%;
            margin-left: 15px;
		  }
@media only screen and (max-width: 768px) {
    
	.content-header{
		
		padding-left:0px;
	}
	.content-header .navbar-nav{
		margin: -10px 0px 0px 15px;
	}
	#ravi{
		margin-top:-48px;
	}
	.modal.fade .modal-dialog td,th{
		padding:5px;
	} 
	.no-padd-rht{
		padding:0;
	}
	#s_id{
		width: 100%;
		margin-left: 0px;
	}
	.btn-download{
		padding-left:0;
	}
	#open_srch{
		margin-top:6px;
	}
}
.btn-group-xs > .btn, .btn-xs {
	margin:2px;
}
@media screen and (max-width:425px){
		
	}
</style>
    <!-- Content Wrapper. Contains page content -->
    <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
        <?php
                if($_SESSION['product_type']=='ERP'){
     ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="index.php"><i class="fa fa-pencil"></i>Accounting & Finance</a></li>
                <li class="active">Manage Credit Note</li><?php
}else{
    ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                  <li class="active">Manage Credit Note</li><?php
}
                
                ?>          
                               
                
            </ol>
        </section>
        <section class="content-header">
            <div class="col-md-8 col-sm-6 col-xs-12">
                <h1>Manage Credit Note</h1>
				
            </div>
			<div class="col-md-4 col-sm-6 col-xs-12 btn-download">

                          <ul class="nav navbar-nav navbar-right">

<li class="cus-btn">


  <form role="form" method="get" action="credit_note_download.php" style="float:right; margin-right:0px;">
                            <input type="hidden" name="expo" value="<?=$_GET['search'];?>">
                            <input type="hidden" name="p" value="1">
                            <input type="hidden" name="s_id" value="<?php echo $_GET['s_id'];?>">
                            <input type="hidden" name="userid" value="<?php echo $_GET['userid'];?>">
                            <input type="hidden" name="credit_type" value="<?php echo $_GET['credit_type']; ?>">
                             <input type="hidden" name="s_date" value="<?php echo $_GET['s_date']; ?>">
                            <input type="hidden" name="e_date" value="<?php echo $_GET['e_date']; ?>"> 
                            <button type="submit" name="export" class="dow-btn"  value="Export CDR"><i class="fa fa-download"></i></button>
                        </form>

   </li>


</ul>
             
            </div>
        </section>
        
        
        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12" id="hideshow">
                        <form class="mart15" method="get" action="credit_note.php?p=1">
                            <div class="col-md-2 no-padding">
                                <div class="form-group">
                                    <input type="text" name="s_id" id="s_id" class="form-control" placeholder="Sale ID">
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                   <input type="hidden" name="p" value="1">
									<select name="userid" id="userid" class="form-control select2-class"  placeholder="Customer Name"><option value=""> Select Customer Name</option><?php echo $cus ?></select>
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
									<select name="service"  id="service" class="form-control select2-class"><option value="">Select Product/Service</option><?php echo $pro ?></select>
                                </div>
                            </div>
                        	<!-- New filter : N.K.Bharti -->
                        <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
									<select name="credit_type" id="credit_type" class="form-control">
                                    	<option value="">Select Credit type</option>
                                        <option value="Sales Return"> Sales Return </option>
                                        <option value="Post-sales discount"> Post-sales discount </option>
                                	</select>
                                </div>
                            </div>
                        
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <input type="text"  name="s_date" id="s_date" class="form-control" placeholder="Select Start Date">
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                   <input type="text"  name="e_date" id="e_date" class="form-control" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date">
                                </div>
                            </div>
							<div class="col-md-1">
                                <div class="form-group">
                                    <input id="ravi"  type="submit" name="search" value="Search" class="btn blue">
                                </div>
                            </div>
                        </form>
                        <style>
						@media (max-width: 768px) {
							#rahul {
								width: 75%;
							}
							#ravi{margin-right: 0px;}
						}
						</style>
                    </div>
					
					
					<?php 
					$qrytrans = "select sum(amt) as total_amt from credit_not $where and b_id=0";
				$result1 = mysql_query($qrytrans,$db);
			$row = mysql_fetch_assoc($result1); 
				$row_tot = $row['total_amt'];
					?>
                    
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Manage Credit Note 
                                </div>
                                <div class="tools pull-right">
                                   
                                        Total Credit Amt.: <?php echo $row_tot;?></i> 
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="table-scrollable" style="overflow-x:scroll;">
                                    <table class="table table-hover" id="lead_info">
                                        <thead>
                                            <tr>
                                                <th>CN ID</th>
                                               <th>Credit Note No.</th> 
                                                <th>Invoice</th>
                                                <th>Customer Name</th>
                                                <th>Credit Not Type</th>
                                               <th>Order By</th> 
                                                <th>CN Date</th>
																																					<!--<th>Units</th>-->

                                            	<th>Total Price</th>
                                            	<th>Total GST</th>
                                                 <th>Net Sale</th>
                                                <!--<th>Remark</th>-->
                                                 <th style="    width: 150px;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
    <?php
    // --- MAIN QUERY FOR RESULT STARTS HERE
     $qrytrans = "select * from credit_not $where and b_id=0";
    $result1 = mysql_query($qrytrans,$db);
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
      $qrytrans = "select * from credit_not $where and b_id=0 order by sno DESC limit $s,15";

     // print_r($qrytrans);
    $rstrans = mysql_query($qrytrans,$db) or die(mysql_error());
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
                
                if(mysql_real_escape_string($rowtrans['customer'])=='CASH')
                {
                    $print='print_cash_bill.php?nid="'.$rowtrans['invoice'].'"';
                }
                else
                {
                    $invoice_no = base64_encode($rowtrans['invoice']);
                    $company = base64_encode($_SESSION['company']);
//                    $print='print_invoice.php';
                    $print='erp_invoice.php?nid='.$invoice_no.'&company='.$company;
                }
		
	$qry_cus="select sno from customer where name='".mysql_real_escape_string($rowtrans['customer'],$db)."' and company='".$_SESSION['company']."'";
	$rs_cus=mysql_query($qry_cus,$db) or die(mysql_error());
	$row_cus=mysql_fetch_array($rs_cus);

        $j = (($_REQUEST['p'] - 1) * 15) + $i;
        echo"<tr><td>".$rowtrans['sno']."</td>";
        echo"<td>".$rowtrans['credit_not_no']."</td>";
		//echo"<td><a href=$editpage?id=".$rowtrans['sno']."&p=".$_REQUEST['p']." class='btn btn-primary btn-sm'><i class='fa fa-pencil'></i></a></td>";
    $dfdfdf="";
      if($rowtrans['s_cancel'] =='cancel') {  $dfdfdf="CAN"; }

      ?>
<td>
    <?php
        if(mysql_real_escape_string($rowtrans['customer'])=='CASH'){
            $invoice_no = base64_encode($rowtrans['invoice']);
            ?>
            <a target="_blank" href="print_cash_bill.php?nid=<?=$invoice_no;?>"><?=$rowtrans['invoice'];?></a>
            <?php   
            //$print='print_cash_bill.php?nid="'.$rowtrans['invoice'].'"';
        } else {
            $invoice_no = $rowtrans['invoice'];
            $company = $_SESSION['company'];
            ?>
            <a target="_blank" href="credit_note_invoice.php?id=<?=$rowtrans['sno'];?>&company=<?=$company;?>"><?=$rowtrans['invoice'];?><?=$dfdfdf;?></a>
            <?php
            //$print='erp_invoice.php?nid='.$invoice_no.'&company='.$company;
        }
    ?>
</td>
      <?php
        //echo "<td><a href=$print target='_blank'>".$rowtrans['invoice']."$dfdfdf</a></td>";
        echo"<td >".mb_substr($rowtrans['customer'],0,21)."</a></td>";
        echo"<td >".mb_substr($rowtrans['credit_type'],0,21)."</a></td>";
        echo"<td >".display_usernamebyuserid($rowtrans['order_by'])."</a></td>";
    /* ++++ Product & Services 
    if($rowtrans['service']=='Multiple')
	{
	echo"<td><a data-toggle='modal' href='sales_mdetails.php?id=".$rowtrans['sno']."' data-target='#myModal' data-backdrop='static' data-keyboard='false'><b>".$rowtrans['service']."</b></a></td>";
	}
	else {
	echo"<td title='".$rowtrans['service']."'>".mb_substr($rowtrans['service'],0,25)."</td>";
    }
	*/
	echo "<td>".date('d-M-Y',strtotime($rowtrans['p_date']))."</td>";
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
            . "</td>"; // --- Total Discount
    echo "<td>".$rowtrans['samt']."</td>"
            . "<td>".$rowtrans['total']."</td>";		 // --- Net  Price
	    
		
		
		//echo"<td title='".$rowtrans['remark']."'>".mb_substr($rowtrans['remark'],0,30)."</td>";
    	echo "<td style='display:flex;'>
                    <a data-toggle='modal' href='sales_mdetails1.php?id=".$rowtrans['sno']."' data-target='#myModal' data-backdrop='static' data-keyboard='false' class='btn btn-default btn-xs' title='View'><i class='fa fa-eye'></i></a> ";
					
      if($rowtrans['s_cancel'] !='cancel') {
		  
		 

        $section = $rowtrans['sno'];
            $company = $_SESSION['company'];
		
			echo '<a href="credit_note_edit.php?id='.$rowtrans['sno'].'&p='.$_REQUEST['p'].'" class="btn btn-default btn-xs" title="Edit"><i class="fa fa-pencil"></i></a> ';
		 
		 
		  

    echo '<a href="credit_note_invoice.php?id='.$rowtrans['sno'].'&company='.$company.'" class="btn btn-default btn-xs" title="Edit"><i class="fa fa-print"></i></a> ';
	
	echo '<a 
    href="delete_credit_not.php?id='.$rowtrans['sno'].'&company='.$company.'" 
    class="btn btn-default btn-xs" 
    title="delete"
    onclick="return confirm(\'Are you sure you want to delete this credit note?\');"
>
    <i class="fa fa-trash"></i>
</a>';

		 
		 	 
      }
	  
// 		if(user_permission('AC_4')){
// 			echo '<a href="'.$print.'" target="_blank" class="btn btn-default btn-xs" title="print invoice "><i class="fa fa-print"></i></a> ';
// 		}
		
// 		if(user_permission('AC_5')){
//          echo '<a href="dlt_sales.php?id='.$rowtrans['sno'].'&p='.$_REQUEST['p'].'"  id="'.$row['tkt_id'].'" class="btn btn-default btn-xs" title="Click To Delete"><i class="fa fa-trash"></i></a> '; 
// 		}
		
		
		 
//         if($rowtrans['s_cancel'] !='cancel') {
// 			if(user_permission('AC_6')){
// 				echo '<a href="cancel_sales.php?id='.$rowtrans['sno'].'&p='.$_REQUEST['p'].'"  id="'.$row['tkt_id'].'" class="btn btn-default btn-xs" title="Click To Cancel"><i class="fa fa-remove"></i></a> ';
// 			}
		 
// //            echo "<a href='dlt_sales.php?id='.$rowtrans['sno'].'&p='".$_REQUEST['p']."' id='" . $row['tkt_id'] . "' title='Click To Delete' id='btn btn-default btn-xs' class='delbutton btn btn-default btn-xs'> <i class='fa fa-trash-o'></i></a>
         
// 		 }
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