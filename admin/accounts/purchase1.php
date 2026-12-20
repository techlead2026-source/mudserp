<?php 
include_once('chklogin.php');
if ($val == 1) {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Purchase Bill Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

		 $qrycat="select * from pr_category where company='".$_SESSION['company']."'";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
	  while($rowcat = mysql_fetch_assoc($rscat))
      {
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
	  }
		 
		$qrypro="select distinct product from products where company='".$_SESSION['company']."' order by product";
      $rspro = mysql_query($qrypro) or die (mysql_error($db));
      $pro='';
	  while($rst = mysql_fetch_assoc($rspro))
      {
          $pro.='<option value="'.$rst['product'].'">'.$rst['product'].'</option>';
	  }
		 
		 
	$qrytra="select distinct service from services where company='".$_SESSION['company']."' order by service";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $ser='';
	  while($rst = mysql_fetch_assoc($rstr))
      {
          $ser.='<option value="'.$rst['service'].'">'.$rst['service'].'</option>';
	  }
	  
	  $qrytra="select * from vendor where company='".$_SESSION['company']."' order by name";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
      $ven='';
	  $id='';
      while($rst = mysql_fetch_assoc($rstr))
      {
          $ven.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
		  $id.='<option value="'.$rst['sno'].'">'.$rst['sno'].'</option>';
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
//		$s_date = date('Y-m-d',strtotime($_GET['s_date']));
		
//		if(isset($_GET['e_date']))
//		{
//		$e_date = date('Y-m-d',strtotime($_GET['e_date']));
//		}
//		else
//		{
//		$e_date = date('Y-m-d');
//		}
//                if($_REQUEST['s_date'] !='')
//		{
//		$s_date = date('Y-m-d',strtotime($_REQUEST['s_date']));
//		}
//		else
//		{
//		$s_date = date('Y');
//                $s_date = $s_date."-04-01";
//		}
//                ------------------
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
//                ------------------
if(isset($_GET['search']))
{
     $cc_ser ="&s_date=".$s_date."&e_date=".$e_date."&vendor=".$_REQUEST['userid']."&sno=".$_REQUEST['p_id']."&service=".$_REQUEST['service']."&search=search"; 
                   
    $aaa="where p_date between '".$s_date."' and '".$e_date."' and vendor like '%".$_GET['userid']."%' and sno like '%".$_GET['p_id']."%' and service like '%".  mysql_real_escape_string($_GET['service'])."%' and company='".$_SESSION['company']."'";
}
else {
    $aaa="where company='".$_SESSION['company']."'";
     $cc_ser ="&s_date=".$s_date."&e_date=".$e_date."&search=search1";
    $aaa="where company='".$_SESSION['company']."' and p_date between '".$s_date."' and '".$e_date."'";
                
}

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
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php"><i class="fa fa-pencil"></i>Accounting & Finance</a></li>
            <li><a href="purchase_add.php">Add Purchase Bill</a></li>
			<li class="active">Manage Purchase Bills</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Manage Purchase Bills</h1>
          <ul class="nav navbar-nav navbar-right" style="margin-bottom: 10px;">
              <li class="cus-btn"><a href="purchase_add.php"><i class="fa fa-plus"></i></a> </li>
                    <li class="dow-btn" style="background-color: #26A69A; color: #fff;">
                      <a style="background-color: #26A69A; color: #fff;" target="_blank" href="purchase_print_pdf.php?p=1<?php echo $cc_ser; ?>" ><i class="fa fa-print"></i></a>
                      <br></li> 
               <li>
                    <form role="form" method="get" action="purchase_download1.php" style="float:right; margin-right:10px;">
                        <input type="hidden" name="p_id" value="<?php echo $_GET['p_id']; ?>">
                        <input type="hidden" name="p" value="1">
                        <input type="hidden" name="userid" value="<?php echo $_GET['userid']; ?>">
                        <input type="hidden" name="service" value="<?php echo $_GET['service']; ?>">
                        <input type="hidden" name="s_date" value="<?php echo $s_date; ?>">
                        <input type="hidden" name="e_date" value="<?php echo $e_date; ?>">
                        <input type="hidden" name="search" value="<?php echo $_GET['search']; ?>">
                        <button type="submit" name="export" class="dow-btn"  value="Export CDR"><i class="fa fa-download"></i></button>
                    </form>
                </li>
                </ul>
        </section>
     <!---   <section class="tab-sec" style="margin-bottom:10px;">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-8">
                <ul class="nav nav-tabs">
                  <li class="">
                      <a href="purchase_add.php">Add Purchase Bill</a>
                  </li>
                  <li class="active">
                      <a href="purchase.php?p=1">Manage Purchase Bills</a>
                  </li>
                </ul>
                </div>             
                
             </div>
          </div>
        </section>--->
          <div class="container-fluid">
            <div class="row">
                <!--puc logs-->
                <div id="pur-logs">
                  <div class="col-md-12 col-sm-12">
                    <div class="bill-form extpad">
                      <form class="form-body" method="get" action="purchase.php?p=1">
                        <div class="col-md-2 no-padding">
                          <div class="form-group mar-zero">
                            <input type="text" name="p_id" id="p_id" class="form-control" placeholder="Pur. ID">
                          </div>
                        </div>
                        <div class="col-md-2 no-padd-rht">
                          <div class="form-group">
                            <input type="hidden" name="p" value="1">
                            <select name="userid" id="userid" class="form-control" placeholder="Vendor Name"><option value="">Vendor Name</option><?php echo $ven ?></select>
			  </div>
                        </div>
                        <div class="col-md-2 no-padd-rht">
                          <div class="form-group">
                            <select name="service" id="service" class="form-control" placeholder="Bank Details"><option value="">Product/Service</option><?php echo $ser ?></select>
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
                        <div class="col-md-2 no-padd-rht">
                          <div class="form-group">
                              <button type="submit" name="search" class="btn btn-primary btn-block no-border-radius">Submit</button>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>

<?php
$qrytrans1="select sum(total) as total, sum(paid) as paid, sum(od) as od, sum(unit) as unit, sum(samt) as samt, sum(tds) as tds from purchase $aaa";
$rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
$rowtrans1 = mysql_fetch_array($rstrans1);
$total=0.00+$rowtrans1['total'];
$paid =0.00+$rowtrans1['paid'];
$od =0.00+$rowtrans1['od'];
$unit=0.00+$rowtrans1['unit'];
$samt =0.00+$rowtrans1['samt'];
$tds =0.00+$rowtrans1['tds'];

?>
                   
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption pull-left">
                          <i class="fa fa-shopping-cart"></i>
                          View Purchase Bill
                        </div>
                        <div class="caption pull-right">
                         Total Net Payable:- 
                         <?php 
                         $netPayable = round($total);
                         echo number_format($netPayable);
                         ?>
                        </div>
                      </div>
                      <div class="portlet-body">
                        <div class="table-scrollable">
                          <table class="table table-hover">
                            <thead>
                              <tr>
                                <th>P.ID</th>
                                <th>Invoice</th>
                                <th>Vendor Name</th>
                                <!--<th>Product/Service</th>-->
                                <th>Purchase Date</th>
                                <th>Rate(INR)</th>
                                <!--<th>Units</th>-->
                                <th>Total Price</th>
                                <th>Total GST</th>
                                <th>Net Payable</th>
                                <!-- <th>Discount</th>
                               <th>Remark</th>-->
                                <!--<th>Edit</th>-->
                                <th>Action</th>
                              </tr>
                            </thead>
                            <tbody>
                            
<?php



$qrytrans="select * from purchase $aaa and b_id=0";
$result1=  mysql_query($qrytrans);          
$a = mysql_num_rows($result1);
$max= ceil($a/15);
if (isset($_GET['p']))
   { 
    if ($_GET['p']<1)
        { $p=1; }
        else{
    $p= $_REQUEST['p']; }}
else
   { $p=1; }

if ($p>=$max)
   { if ($p==1)
        { $q=$r=1; }
        
     else
        { $q= $p-1;
          $r= $p;
		}
   }
elseif ($p=="1") 
       { $q= $p;
         $r= $p;
       } 
else 
   { $q= $p-1;
     $r= $p;
   }

$s=($p-1)*15;
$t=($r*15);
$qrytrans="select * from purchase $aaa and b_id=0 order by p_date DESC limit $s,15";
$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
	  
$i=1;
$o=0;
      while ($rowtrans = mysql_fetch_array($rstrans))
{
    if($rowtrans['paid']+$rowtrans['tds'] == 0)
		{
			$editpage = 'purchase_s.php';
			
		}
		else
		{
			$editpage = 'purchase.php';
		}
		
		if($rowtrans['od'] == 0)
		{
		$page = 'purchase.php';
		}
		else
		{
		$page = 'update_odp.php';
		}
		
	$qry_ven="select sno from vendor where name='".$rowtrans['vendor']."' and company='".$_SESSION['company']."'";
	$rs_ven=mysql_query($qry_ven) or die(mysql_error($db));
	$row_ven=mysql_fetch_array($rs_ven);
		
    echo"<tr><td>".$rowtrans['sno']."</td><td>".$rowtrans['invoice']."</td><td title='".$rowtrans['vendor']."'><a data-toggle='modal' href='ven_details.php?id=".$row_ven['sno']."' data-target='#myModalVen' data-backdrop='static' data-keyboard='false'>".mb_substr($rowtrans['vendor'],0,35)."</a></td>";

//    if($rowtrans['service']=='Multiple')
//	{
//	echo"<td><a data-toggle='modal' href='purchase_mdetails.php?id=".$rowtrans['sno']."' data-target='#myModal' data-backdrop='static' data-keyboard='false'><b>".$rowtrans['service']."</b></a></td>";
//	}
//        else {
//    echo "<td title='".$rowtrans['service']."'>".mb_substr($rowtrans['service'],0,25)."</td>";
//}
    echo "<td>".date('d-m-Y',strtotime($rowtrans['p_date']))."</td>";

    
//if($rowtrans['service']=='Multiple')
//	{
//	    echo"<td>Multiple</td><td style='text-align:left;'>Multiple</td>";
//	}
//	else
//	{    
//    echo"<td>".$rowtrans['rate']."</td><td>".$rowtrans['unit']."</td>";
//}
  ?>

    <td>
      <?php $rate = round($rowtrans['rate']); echo number_format($rate); ?>
    </td>
    <td>
      <?php $amt = round($rowtrans['amt']); echo number_format($amt); ?>
    </td>
    <td> 
      <?php $samt = round($rowtrans['samt']); echo number_format($samt); ?>
    </td>
    <td>
      <?php $total = round($rowtrans['total']); echo number_format($total);?>
    </td>
    <?php
   // echo "<td  style='text-align:left;'>".$rowtrans['discount']."</td>";
	    
		
		
//    echo"<td title='".$rowtrans['remark']."'>".mb_substr($rowtrans['remark'],0,30)."</td>";
     echo"<td>"
    . "<a style='margin-right:5px;' data-toggle='modal' class='btn btn-default btn-xs' href='purchase_mdetails.php?id=".$rowtrans['sno']."' data-target='#myModal' data-backdrop='static' data-keyboard='false' title='View More'><b><i class='fa fa-eye'></i></b></a>";
    echo "<a style='margin-right:5px;' class='btn btn-default btn-xs' data-toggle='modal' data-backdrop='static' data-keyboard='false' href=$editpage?id=".$rowtrans['sno']."&p=".$_REQUEST['p']." title='View'><i class='fa fa-pencil'></i></a>";
        echo" <a style='margin-right:5px;' class='btn btn-default btn-xs' data-toggle='modal' data-backdrop='static' data-keyboard='false' href=dlt_purchase.php?id=".$rowtrans['sno']."&p=".$_REQUEST['p']." title='Delete'><i class='fa fa-remove'></i></a>";
        echo"</td></tr>";
//    echo"<td><a class='btn btn-default btn-xs' href=$editpage?id=".$rowtrans['sno']."&p=".$_REQUEST['p']."><i class='fa fa-pencil'></i></a>&nbsp;<a class='btn btn-default btn-xs' href=dlt_purchase.php?id=".$rowtrans['sno']."&p=".$_REQUEST['p']."><span class='fa fa-trash'></span></a></td></tr>";
    
    $i++;
}


?>
                            </tbody>
                          </table>
                        
                        </div>
                          <!-- Pagination code starts-->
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
                          <!-- Pagination code ends -->
                      </div>
                        
                    </div>
                  
                  </div>
                </div>
              </div>
          </div>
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
                    
<!-- Modal for vendor details-->
     <div class="modal fade" id="myModalVen" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-sm">
       <div class="modal-content">
   
       </div><!-- /.modal-content -->
   </div>
    <!-- /.modal-dialog -->
 </div>
 <!-- /.modal -->	

<!-- --------------------- End : Your page Content ---------------------- -->
 <?php include_once("footer.php"); ?>
    <?php
} //end of check login if condition
?>
