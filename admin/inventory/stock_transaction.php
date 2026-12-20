<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
    

//========= Customers =======

$cust='';
$cust.='<option value="Opening Balance">Opening Balance</option>';
$cust.='<option value="">---Vendors---</option>';
$qryware = "select sno, name from vendor where company_id='".$_SESSION['company_id']."' order by name ASC";
$rsware = mysql_query($qryware) or die(mysql_error($db));
while ($rowware = mysql_fetch_assoc($rsware)) {
  $cust.='<option value="'.$rowware['sno'].'">'.$rowware['name'].'</option>';
}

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
  while($rowdist2 = mysql_fetch_assoc($rsdist2)){
  $cust.='<option value="2-'.$rowdist2['sno'].'">'.$rowdist2['name'].'</option>';
}

//==== Customers #END ======






$qry_report="select report_name,page_name from inventory_report_select";
  $rs_report = mysql_query($qry_report) or die (mysql_error($db));
  $select_report='<option value="">Select Report Type</option>';
   while($row_report = mysql_fetch_assoc($rs_report))
   {
	 $select_report.='<option value="'.$row_report['page_name'].'">'.$row_report['report_name'].'</option>';
   }
   
visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/Manager Inventory/Add Inventory Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

    $qrycat="select distinct(product) from track_order where company='".$_SESSION['company']."' order by product ASC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $product_name='';
        while($rowcat = mysql_fetch_assoc($rscat))
        {
          $product_name.='<option value="'.$rowcat['product'].'">'.$rowcat['product'].'</option>';
        } 
    $qrycat1="select distinct(distributor) from track_order where company='".$_SESSION['company']."' order by distributor ASC";
    $rscat1 = mysql_query($qrycat1) or die (mysql_error($db));
    $Distributor='';
        while($rowcat1 = mysql_fetch_assoc($rscat1))
        {
          $Distributor.='<option value="'.$rowcat1['distributor'].'">'.$rowcat1['distributor'].'</option>';
        } 
    $qry_vehicle="select vehcle_no  from products_trans where company='".$_SESSION['company']."'and vehcle_no<>'';";
      $rs_vehicle = mysql_query($qry_vehicle) or die (mysql_error($db));
      $vehicle='';
        while($row_vehicle= mysql_fetch_assoc($rs_vehicle))
      {
        $vehicle.='<option value="'.$row_vehicle['vehcle_no'].'">'.$row_vehicle['vehcle_no'].'</option>';
      }
 
//visited($_SERVER['REMOTE_ADDR'], 'Inventory Manager/Inventory Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
			 

    
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar.php");  /* ---------- */
//==============================================================// 
 ?>
<!----------------------- Start : Your page Content ----------------------->
 <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php"><i class="fa fa-cubes"></i>Inventory & SCM</a></li>
            <li class="active">Stock Transaction </li>
          </ol>
        </section>
<!--        <section class="content-header">
          <h1>Track  Order</h1>
        </section>-->
     <section class="content-header">
		<div class="row">
         <div class="col-md-12 col-sm-12 col-xs-12">
            <h1>Stock Transaction </h1>
            <ul class="nav navbar-nav navbar-right">
          

          <li data-toggle="tooltip" title="Download" data-placement="left">
            <form role="form" method="get" action="exports/stock_trasaction.php" style="float:right; margin-right:10px;">
                <input type="hidden" name="p" value="1">
                <input type="hidden" name="order" value="<?=$_GET['order'];?>">
                <input type="hidden" name="customer" value="<?php echo $_GET['customer']; ?>">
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
		 </div>
		  
		</div>
        </section>
     <?php 
       $qry_sub_cat="select  distinct(product_name) from stock_trans where company='".$_SESSION['company']."';";
      $rs_sub_cat = mysql_query($qry_sub_cat) or die (mysql_error($db));
      $sub_cat='';
        while($row_sub_cat = mysql_fetch_assoc($rs_sub_cat))
      {
        $sub_cat.='<option value="'.$row_sub_cat['product_name'].'">'.$row_sub_cat['product_name'].'</option>';
      }
      if(isset($_REQUEST['search']))
        {
             $s_date =$_REQUEST['s_date'];
             $e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));

             if(!empty($_GET['w_name'])){
                $ware_s = " warehouse = '".$_GET['w_name']."' and ";
              } else {
                $ware_s = "";
              }

             $vehcle_nos = $_GET['vehcle_no'];
            $vehcle_nos = str_replace(' ','',$vehcle_nos); 
            $vehcle_nos = preg_replace('/\s+/','',$vehcle_nos);
            $vehcle_nos = strtoupper($vehcle_nos);
            //$cashinv = $_POST['cashinv'] != "" ? ($_POST['cashinv'] == 1 ? "and customer == 'CASH'"  : "customer != 'CASH'") : "";
            $aaa=" $ware_s order_id LIKE '%".$_GET['order']."%' and product_name like '%".$_REQUEST['product']."%' and company='".$_SESSION['company']."' AND (customer_id like '%".$_GET['customer']."%' OR vendor like '%".$_GET['customer']."%') AND vehcle_no like '%".$vehcle_nos."%' and date(add_date) between '".$s_date."' and '".$e_date."'";

        }
        else {
             $e_date = date('Y-m-d');
//            $aaa="date(add_date) between '".$s_date."' and '".$e_date."' and company='".$_SESSION['company']."'";
            $aaa=" company='".$_SESSION['company']."'";

        }



$tot_in = 0;
$tot_lock = 0;
$tot_out = 0;

// ==== Find Total
$qrycat="select sum(lock_stock) as tot_lock, sum(product_dr) as tot_out, sum(product_cr) as tot_in from stock_trans where $aaa";
$rscat = mysql_query($qrycat) or die (mysql_error($db));
while($rowcat = mysql_fetch_assoc($rscat)){
  $tot_in = round($rowcat['tot_in'],3);
  $tot_lock = round($rowcat['tot_lock'],3);
  $tot_out = round($rowcat['tot_out'],3);
}
// Find Total #END
     ?>
        <div class="col-md-12 col-sm-12 col-xs-12">
               <form class="mart15" method="GET" action="stock_transaction.php?p=1">
                   <input type="hidden" name="p" value="1" />
                   <div class="col-md-2 no-padd-rht">
                        <div class="form-group">
                            <input type="text" name="order" placeholder="Enter Order ID" class="form-control"> 
                        </div>
                    </div>
                   <div class="col-md-2 no-padding-rht">
                                <div class="form-group">
                                    <input type="hidden" name="p" value="1">
                                    <select name="customer" class="form-control">
                                        <option value="%%">Vendor/Supplier/Customers</option>
                                        <?php echo $cust ?>
                                    </select>
                                </div>
                    </div>
                    <div class="col-md-2 no-padd-rht">
                        <div class="form-group">
                            <select name="product" class="form-control">
                                <option value="">Product Name/Grade </option>
                                <?php echo $sub_cat; ?>
                            </select> 
                        </div>
                    </div>
                    
                    <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <select name="w_name" class="form-control">
                                        <option value="">Warehouse</option>
            <?php
            $qryware = "select id, w_location from warehouse_location where company_id ='" . $_SESSION['company_id'] . "' order by w_location ASC";
            $rsware = mysql_query($qryware) or die(mysql_error($db));
            $wareh = '';
            while ($rowware = mysql_fetch_assoc($rsware)) { ?>
              <option value="<?=$rowware['id'];?>"><?=$rowware['w_location'];?></option>
            <?php } ?>
                                    </select>
                                </div>
                            </div>
                           <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                  <input type="text" name="vehcle_no" placeholder="Vehicle No" class="form-control">
                                </div>
                            </div>

                            <div class="col-md-2">
                          <div class="form-group">
                              <input type="submit" name="search" value="Search" class="btn blue">
                          </div>
                      </div>
                    <div class="col-md-2 no-padd-rht">
                        <div class="form-group">
                            <input type="text" name="s_date" id="s_date" class="form-control" value="<?php echo $s_date;?>" placeholder="Select Start Date">
                        </div>
                    </div>
                    <div class="col-md-2 no-padd-rht">
                        <div class="form-group">
                           <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo $e_date; ?>" placeholder="Select End Date">
                        </div>
                    </div>
							       
                  </form> 

        </div>
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12"><div class="portlet box yellow">
                    <div class="portlet-title">
                        <div class="caption pull-left">
                          <i class="fa fa-cubes"></i>Stock Transaction
                        </div>
                        <div class="caption pull-right">
                            Total Stock IN: <?=$tot_in;?> &nbsp;&nbsp;
                            Total Locked Stock: <?=$tot_lock;?> &nbsp;&nbsp;
                            Total Stock Out: <?=$tot_out;?> &nbsp;&nbsp;
                            Remaing Locked Qty: <?php echo $tot_lock-$tot_out;?>
                        </div>
                    </div>
                    <div class="portlet-body form">
                      <!-- BEGIN FORM-->
                   <div class="form-body"> 
                        <div class="table-scrollable">
                            <table class="table table-hover">
                                <tr>                                    
                                    <th>Sno.</th>
                                    <th>Vendor/Supplier/Customer</th>
                                    <th>Product Name/Grade</th>
                                    <th>Warehouse</th>
                                    <th>Vehicle No</th>
                                    <th>Date</th> 
                                    <th>Rate</th> 
                                    <th>In Stock</th>
                                    <th>Locked Stock</th> 
                                    <th>Out Stock</th> 
                                    <th>Trans Type</th> 
                                    
                                </tr>
                                <?php 
                            $qrytrans="select * from stock_trans where $aaa";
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
//                        $qrydist="select * from track_order where $aaa order by sno desc limit $s,15";
                       $qrydist="select * from stock_trans where $aaa  order by add_date desc limit $s,15";
//                        $qrydist="select sum(product_dr) as total_sales,product_name from stock_trans where $aaa  GROUP BY product_name order by total_sales desc limit 0,10";
//                                 $qrydist="select * from track where company='".$_SESSION['company']."';";
                                $rsdist = mysql_query($qrydist) or die (mysql_error($db));
                                $dist='';
                                $i=1;
                                $o=0;
                                  while($rowdist = mysql_fetch_assoc($rsdist))
                                  {
                                      $j = (($_REQUEST['p'] - 1) * 15) + $i;
                                      echo "<tr>";
                                      echo "<td>".$i."</td>"; 

            ?>
            <td>
            <?php
            if($rowdist['remarks'] == 'Add Open Stock') {
              // IN Stock
              if($rowdist['vendor'] == 'Opening Balance'){
                echo "Opening Balance";
              } else {
                $vend="";
                $qryware = "select name from vendor where sno='" . $rowdist['vendor'] . "'";
                $rsware = mysql_query($qryware) or die(mysql_error($db));
                $wareh = '';
                while ($rowware = mysql_fetch_assoc($rsware)) {
                  $vend="y";
                  echo $rowware['name'];
                }
                if($vend==""){
                  echo "-";
                }
              }
            } else {

              if($rowdist['customer_id'] == 'CASH'){
                echo "CASH";
              } else {
                if(substr($rowdist['customer_id'], 0, 2) == '2-'){
                  $qryD="select name from customer where sno='".substr($rowdist['customer_id'], 2)."'";
                  $rsD = mysql_query($qryD) or die (mysql_error($db));
                    while($rowD = mysql_fetch_assoc($rsD)){
                    echo $rowD['name'];
                  }
                } else {
                  $qryD="select enterprise_name from distributors where id='".substr($rowdist['customer_id'], 2)."'";
                  $rsD = mysql_query($qryD) or die (mysql_error($db));
                    while($rowD = mysql_fetch_assoc($rsD)){
                    echo $rowD['enterprise_name'];
                  }
                }
              }



            }
            ?>
            </td>
            <?php



                                      echo "<td>"; 
//                                     echo  wordwrap($sdfdf, 2);
                                     echo mb_substr($rowdist['product_name'],0,20);
                                              echo "</td>";
            ?>
            <?php
            $qryware = "select w_location from warehouse_location where id='" . $rowdist['warehouse'] . "'";
            $rsware = mysql_query($qryware) or die(mysql_error($db));
            $wareh = '';
            while ($rowware = mysql_fetch_assoc($rsware)) {
              $wareh = 'y';
              echo "<td>".$rowware['w_location']."</td>";
            }
            if($wareh==''){
                echo "<td>-</td>";
              }

            echo "<td>".$rowdist['vehcle_no']."</td>"; 
            ?>
            <?php
                                      echo "<td>".$rowdist['add_date']."</td>"; 
                                        echo "<td>".$rowdist['price']."</td>"; 
                                      echo "<td>".$rowdist['product_cr']; 
            ?>
            <?php
            $qryware = "select uom from products where sno='" . $rowdist['product_id'] . "'";
            $rsware = mysql_query($qryware) or die(mysql_error($db));
            while ($rowware = mysql_fetch_assoc($rsware)) {
              echo $rowware['uom'];
            }
            echo "</td>";
            ?>
            <?php


            echo "<td>".$rowdist['lock_stock']; 
            ?>
            <?php
            $qryware = "select uom from products where sno='" . $rowdist['product_id'] . "'";
            $rsware = mysql_query($qryware) or die(mysql_error($db));
            while ($rowware = mysql_fetch_assoc($rsware)) {
              echo $rowware['uom'];
            }
            echo "</td>";
            ?>
            <?php


                                      echo "<td>".$rowdist['product_dr']; 
            ?>
            <?php
            $qryware = "select uom from products where sno='" . $rowdist['product_id'] . "'";
            $rsware = mysql_query($qryware) or die(mysql_error($db));
            while ($rowware = mysql_fetch_assoc($rsware)) {
              echo $rowware['uom'];
            }
            echo "</td>";
            ?>
            
            <td>
              <?php
                if($rowdist['remarks'] == 'Out Stock'){
                  echo "OS-";
                  echo $rowdist['order_id'];
                } else if($rowdist['remarks'] == 'Locked Stock'){
                  echo "LS-";
                  echo $rowdist['order_id'];
                } else {
                  echo $rowdist['remarks'];
                }
              ?>
            </td>
          <?php                     
          echo "</tr>"; 
                                  $i++;
                                        
                                  }
                                
                                ?>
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
                      <!-- END FORM-->
                    </div>
                  </div>
                </div>
          </div>
        </section>
      </div>
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'yyyy-mm-dd'});
$('#e_date').datepick({dateFormat: 'yyyy-mm-dd'});
$('#s_date').datepick();
$('#e_date').datepick();
});
</script>

 <?php include_once("footer.php"); ?>

    <?php
} //end of check login if condition
?>