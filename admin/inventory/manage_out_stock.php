<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/Inventory List Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 


 
/*========= Customer Name ==========*/
$cust='';
$cust.='<option value="CASH">CASH</option>';
$cust.='<option value="">---Distributers---</option>';
$qrydist="select id, enterprise_name from distributors where company_id='".$_SESSION['company_id']."' order by enterprise_name ASC";
$rsdist = mysql_query($qrydist) or die (mysql_error($db));
  while($rowdist = mysql_fetch_assoc($rsdist))
{
  $cust.='<option value="1-'.$rowdist['id'].'">'.$rowdist['enterprise_name'].'</option>';
}
$cust.='<option value="">---Customers---</option>';
$qrydist2="select sno, name from customer where company_id='".$_SESSION['company_id']."' order by name ASC";
$rsdist2 = mysql_query($qrydist2) or die (mysql_error($db)); 
  while($rowdist2 = mysql_fetch_assoc($rsdist2))
{
  $cust.='<option value="2-'.$rowdist2['sno'].'">'.$rowdist2['name'].'</option>';
}
/*========= Customer Name #END ==========*/

	 
	$qrycat="select name from pr_category where company='".$_SESSION['company']."' order by name ASC";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
        while($rowcat = mysql_fetch_assoc($rscat))
      {
        $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
      }
      
      $qry_sub_cat="select distinct sub_category from products where company='".$_SESSION['company']."'and sub_category<>'' order by sub_category ASC";
      $rs_sub_cat = mysql_query($qry_sub_cat) or die (mysql_error($db));
      $sub_cat='';
        while($row_sub_cat = mysql_fetch_assoc($rs_sub_cat))
      {
        $sub_cat.='<option value="'.$row_sub_cat['sub_category'].'">'.$row_sub_cat['sub_category'].'</option>';
      }
      
      $qry_product="select distinct product from products where company='".$_SESSION['company']."'and product<>'' order by product ASC";
      $rs_product = mysql_query($qry_product) or die (mysql_error($db));
      $product='';
        while($row_product = mysql_fetch_assoc($rs_product))
      {
        $product.='<option value="'.$row_product['product'].'">'.$row_product['product'].'</option>';
      }
  $qry_vehicle="select vehcle_no  from products_trans where company='".$_SESSION['company']."'and vehcle_no<>'';";
      $rs_vehicle = mysql_query($qry_vehicle) or die (mysql_error($db));
      $vehicle='';
        while($row_vehicle= mysql_fetch_assoc($rs_vehicle))
      {
        $vehicle.='<option value="'.$row_vehicle['vehcle_no'].'">'.$row_vehicle['vehcle_no'].'</option>';
      }
	     
      if(isset($_GET['search']))
              {
                    $s_date =$_GET['s_date'];
             $e_date = $_GET['e_date'];

            if(!empty($_GET['w_name'])){
              $ware_s = " and warehouse = '".$_GET['w_name']."' ";
            } else {
              $ware_s = "";
            }

            $vehcle_nos = $_GET['vehcle_no'];
            $vehcle_nos = str_replace(' ','',$vehcle_nos); 
            $vehcle_nos = preg_replace('/\s+/','',$vehcle_nos);
            $vehcle_nos = strtoupper($vehcle_nos);


                  $aaa=" and order_id LIKE '%".$_GET['order']."%' {$ware_s} AND cate_name like '%".$_GET['category']."%' and product_name like '%".$_GET['product']."%' AND customer_id LIKE '%".$_GET['customer']."%' and remarks = 'Out Stock' and vehcle_no like '%".$vehcle_nos."%' and date(date) between '".$s_date."' and '".$e_date."'";

                  $bbb=" and order_id LIKE '%".$_GET['order']."%' {$ware_s} AND cate_name like '%".$_GET['category']."%' and product_name like '%".$_GET['product']."%' AND customer_id LIKE '%".$_GET['customer']."%' and remarks = 'Locked Stock' and vehcle_no like '%".$vehcle_nos."%' and date(date) between '".$s_date."' and '".$e_date."'";
                  
                  
              } else {
                //$aaa=" and ((balance!=0) && (quantity!=0))";
                 $s_date="";
                 $e_date = date('Y-m-d');
                $aaa=" and remarks = 'Out Stock'";
                $bbb=" and remarks = 'Locked Stock'";
                
              }
$tot_lock = 0;
$tot_out = 0;

// ==== Find Total

if(isset($_GET['search_order'])) {
    $ord_tot_sql=" order_id like '%".$_GET['order']."%'";
} else {
  $ord_tot_sql="1";
}
$qrycat="select SUM(product_dr) as tot_out from stock_trans where 1 $aaa AND company='".$_SESSION['company']."'";
$rscat = mysql_query($qrycat) or die (mysql_error($db));
while($rowcat = mysql_fetch_assoc($rscat)){
  $tot_out = round($rowcat['tot_out'],3);
}
$qrycat="select sum(lock_stock) as tot_lock from stock_trans where 1 $bbb AND company='".$_SESSION['company']."'";
$rscat = mysql_query($qrycat) or die (mysql_error($db));
while($rowcat = mysql_fetch_assoc($rscat)){
  $tot_lock = round($rowcat['tot_lock'],3);
}
$totalRemain = $tot_lock-$tot_out;
// Find Total #END

        

      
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
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php"><i class="fa fa-cubes"></i>Inventory & SCM</a></li>
            <li class="active">Manage Stock OUT</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Manage Stock OUT</h1>

      <ul class="nav navbar-nav navbar-right">
          <li class="bul-btn" data-toggle="tooltip" title="Add Stock OUT" data-placement="left"><a href="out-stock.php"><i class="fa fa-plus"></i></a></li>

          <li data-toggle="tooltip" title="Download" data-placement="left">
            <form role="form" method="get" action="exports/out_stock.php" style="float:right; margin-right:10px;">
                <input type="hidden" name="p" value="1">
                <input type="hidden" name="order" value="<?=$_GET['order'];?>">
                <input type="hidden" name="customer" value="<?php echo $_GET['customer']; ?>">
                <input type="hidden" name="category" value="<?php echo $_GET['category']; ?>">
                <input type="hidden" name="product" value="<?php echo $_GET['product']; ?>">
                <input type="hidden" name="w_name" value="<?php echo $_GET['w_name']; ?>">
                <input type="hidden" name="s_date" value="<?php echo $_GET['s_date']; ?>">
                <input type="hidden" name="e_date" value="<?php echo $_GET['e_date']; ?>">
                <input type="hidden" name="vehcle_no" value="<?php echo $_GET['vehcle_no']; ?>">
                <input type="hidden" name="search" value="<?php echo $_GET['search']; ?>">
                <button type="submit" name="export" class="dow-btn"  value="Export CDR"><i class="fa fa-download"></i></button>
            </form>
        </li>
      </ul>

        </section>
         <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                        <form class="mart15" method="get" action="manage_out_stock.php?p=1">
                          <div class="col-md-2 no-padding-rht">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="order" placeholder="Enter Order ID">
                                </div>
                          </div>
                           <div class="col-md-2 no-padding-rht">
                                <div class="form-group">
                                    <input type="hidden" name="p" value="1">
                                    <select name="customer" class="form-control">
                                        <option value="%%">Distributor/Customers</option>
                                        <?php echo $cust ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <input type="hidden" name="p" value="1">
                                    <select name="category" class="form-control">
                                        <option value="%%">Product Category</option>
                                        <?php echo $cat ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <select name="product" class="form-control">
                                        <option value="%%">Product Name/Grade</option>
                                            <?php echo $product ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <select name="w_name" class="form-control">
                                        <option value="">Warehouse</option>
            <?php
            $qryware = "select id, w_location from warehouse_location where company_id='" . $_SESSION['company_id'] . "' order by w_location ASC";
            $rsware = mysql_query($qryware) or die(mysql_error($db));
            $wareh = '';
            while ($rowware = mysql_fetch_assoc($rsware)) { ?>
              <option value="<?=$rowware['id'];?>"><?=$rowware['w_location'];?></option>
            <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="submit" name="search" value="Search" class="btn blue">
                                </div>
                            </div>
                              <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                  <input type="text" class="form-control" name="vehcle_no" placeholder="Vehicle No.">
                                </div>
                            </div>

                              <div class="col-md-2 no-padd-rht">
                        <div class="form-group">
                            <input type="text" name="s_date" id="s_date" class="form-control" value="<?php echo $s_date;?>" placeholder="Select Start Date" autocomplete="off">
                        </div>
                    </div>
                    <div class="col-md-2 no-padd-rht">
                        <div class="form-group">
                           <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo $e_date; ?>" placeholder="Select End Date">
                        </div>
                    </div>
                             

                            
                            
                        </form>
                    </div>



                    


                    <div class="col-md-12 col-sm-12 col-xs-12">
                      <div class="portlet box yellow">

                      <div class="portlet-title">
                      <div class="caption pull-left">
                        <i class="fa fa-cubes"></i>Manage Stock OUT
                      </div>
                      
                      <div class="caption pull-right">
                          Total Out Stock: <?=$tot_out;?> &nbsp;&nbsp;&nbsp;
                          Total Locked Stock: <?=$tot_lock;?> &nbsp;&nbsp;&nbsp;
                          Total Remaining: <?=$totalRemain;?>
                      </div>
                      
                    </div>

                    <div class="portlet-body">
                      <div class="table-scrollable">
                        <table class="table table-hover">
                          <thead>
                            <tr>
                              <th>Invt. ID</th>
                              <th>Order ID</th>
                              <th>Distributor/Customer</th>
                              <th>Product Category</th>
                              <th>Product Name/Grade</th>
                              <th>Warehouse</th>
                              <th>Vehicle No.</th>
                              <th>Out Stock</th>
                              <th>Rate(<?php echo $currency; ?>)</th>
                              <th>Remark</th>
                              <th>Date</th>
                              <th>Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            
<?php
  $qrytrans="select * from stock_trans where company='".$_SESSION['company']."' $aaa";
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
function cate_name($product_id,$cate_name,$db){
    $qrytrans1="select * from stock_trans where company='".$_SESSION['company']."' and product_name='$product_id'";
    $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
        while ($row1 = mysql_fetch_array($rstrans1))
        {
            if($row1[$cate_name]){
            return $row1[$cate_name];
            }
        }
}
function price_avg($product_id,$cate_name,$db){
    $total_am =0;
    $pk=0;
    $qrytrans1="select * from stock_trans where company='".$_SESSION['company']."' and product_name='$product_id'";
    $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
        while ($row1 = mysql_fetch_array($rstrans1))
        {
             $total_am +=$row1[$cate_name];
            $pk++;
        }
        $avg_amt= $total_am/$pk;
//        echo $total_am."KKR".$pk."==============".round($avg_amt)."--<br>";
        
        return round($avg_amt);
}

$qrytrans="select * from stock_trans where company='".$_SESSION['company']."' $aaa order by sno DESC limit $s,15";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
      
$i=1;
$o=0;
      while ($rowtrans = mysql_fetch_array($rstrans))
{
    $j = (($_REQUEST['p'] - 1) * 15) + $i;
    

        $cate_name1=cate_name($rowtrans['product_name'],'cate_name',$db);
        $price_avg1=price_avg($rowtrans['product_name'],'price',$db);
        $totat_st = $rowtrans['pr_cr'] - $rowtrans['pr_dr'];
       echo"<tr><td>".$rowtrans['sno']."</td>";
       echo"<td>".$rowtrans['order_id']."</td>";

// == Distributers/ Customers
?>
<td>
<?php
if($rowtrans['customer_id'] == 'CASH'){
  echo "CASH";
} else {
  if(substr($rowtrans['customer_id'], 0, 2) == '2-'){
    $qryD="select name from customer where sno='".substr($rowtrans['customer_id'], 2)."'";
    $rsD = mysql_query($qryD) or die (mysql_error($db));
      while($rowD = mysql_fetch_assoc($rsD)){
      echo $rowD['name'];
    }
  } else {
    $qryD="select enterprise_name from distributors where id='".substr($rowtrans['customer_id'], 2)."'";
    $rsD = mysql_query($qryD) or die (mysql_error($db));
      while($rowD = mysql_fetch_assoc($rsD)){
      echo $rowD['enterprise_name'];
    }
  }
}

?>
</td>
<?php
// == Distributers/ Customers #END






       ?>
            
            <?php echo
                 "<td>".mb_substr($rowtrans['cate_name'],0,25)."</td>"
                . "<td>".mb_substr($rowtrans['product_name'],0,25)."</td>";
            ?>
            <?php
            $loc="";
            $qryware = "select w_location from warehouse_location where id='" . $rowtrans['warehouse'] . "'";
            $rsware = mysql_query($qryware) or die(mysql_error($db));
            while ($rowware = mysql_fetch_assoc($rsware)) {
              $loc="y";
              echo "<td>".$rowware['w_location']."</td>";
            }
            if($loc==""){
              echo "<td>-</td>";
            }
            ?>
            <td><?=$rowtrans['vehcle_no'];?></td>
            <?php echo
                 "<td>".$rowtrans['product_dr']; 
            ?>
            <?php
            $qryware = "select uom from products where sno='" . $rowtrans['product_id'] . "'";
            $rsware = mysql_query($qryware) or die(mysql_error($db));
            while ($rowware = mysql_fetch_assoc($rsware)) {
              echo $rowware['uom'];
            }
            echo "</td>";
            ?>
            <?php

            echo
                 "<td>".$rowtrans['price']."</td>"
                . "<td>".$rowtrans['remarks_o']."</td>"
                . "<td>".date('Y-m-d',strtotime($rowtrans['date']))."</td>";
	echo "<td>";
         echo '<a href="out_stock_edit.php?id='.$rowtrans['sno'].'&p='.$_REQUEST['p'].'" class="btn btn-default btn-xs" title="Edit"><i class="fa fa-pencil"></i></a> ';
    ?> 
    <a onclick="return confirm('Are you sure you want to delete this item?');" href="out_stock_del.php?id=<?=$rowtrans['sno'];?>&p=<?=$_REQUEST['p'];?>" class="btn btn-default btn-xs" title="Click To Delete"><i class="fa fa-trash-o"></i></a>

	</td> </tr>
  <?php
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
                                            } 

                                            if($end == '0'){
                                              $start = 0;
                                            }
                                            echo "Showing $start to $end of $a entries"; ?>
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
        </section>
      </div>
<!----------------------- End : Your page Content ---------------------->
 <?php include_once("footer.php"); ?>
 <script type="text/javascript">
 $(document).ready(function(){
  $("#tip1").attr("aria-hidden","true");
  $("#tip2").attr("aria-hidden","true");
  $("#tip1").addClass("hidden");
  $("#tip2").addClass("hidden");
 </script>

<script>
$(function() {
$('#s_date').datepick({dateFormat: 'yyyy-mm-dd'});
$('#e_date').datepick({dateFormat: 'yyyy-mm-dd'});
$('#s_date').datepick();
$('#e_date').datepick();
});
</script>
      <?php
} //end of check login if condition
?>