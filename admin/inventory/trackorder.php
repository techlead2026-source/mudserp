<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
    
visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/Manager Inventory/Add Inventory Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

  // --====== Distributers  -====
     $Distributor='';
      $Distributor.='<option value="">---Distributers---</option>';
      $qrydist="select id, enterprise_name from distributors where company_id='".$_SESSION['company_id']."' order by enterprise_name ASC";
      $rsdist = mysql_query($qrydist) or die (mysql_error($db));
        while($rowdist = mysql_fetch_assoc($rsdist))
      {
        $Distributor.='<option value="1-'.$rowdist['id'].'">'.$rowdist['enterprise_name'].'</option>';
      }
      $Distributor.='<option value="">---Customers---</option>';
     $qrydist2="select sno, name from customer where company_id='".$_SESSION['company_id']."' order by name ASC";
      $rsdist2 = mysql_query($qrydist2) or die (mysql_error($db)); 
        while($rowdist2 = mysql_fetch_assoc($rsdist2))
      {
        $Distributor.='<option value="2-'.$rowdist2['sno'].'">'.$rowdist2['name'].'</option>';
      }

      // --====== Distributers #END -====


    $qrycat="select distinct(product) from track_order where company='".$_SESSION['company']."' order by product ASC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $product_name='';
        while($rowcat = mysql_fetch_assoc($rscat))
        {
          $product_name.='<option value="'.$rowcat['product'].'">'.$rowcat['product'].'</option>';
        }
    

  // status 
  $stat12="select distinct(status) from track_order where company='".$_SESSION['company']."' order by status ASC";
    $sttt = mysql_query($stat12) or die (mysql_error($db));
    $status_s='';
        while($rowStat = mysql_fetch_assoc($sttt))
        {
          $status_s.='<option value="'.$rowStat['status'].'">'.$rowStat['status'].'</option>';
        } 
 
//visited($_SERVER['REMOTE_ADDR'], 'Inventory Manager/Inventory Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
			 



if($_REQUEST['od_status'] != ''){
    $aav= "status = '".$_REQUEST['od_status']."' and"; 
}
if(isset($_GET['search'])){


  if(!empty($_REQUEST['s_date'])){
    $s_date = date('Y-m-d',strtotime($_REQUEST['s_date']));
  } else {
    $s_date = date('2000-m-d');
  }
  $e_date = date('Y-m-d',strtotime($_REQUEST['e_date']));

  if(!empty($_GET['w_name'])){
    $ware_s = " and warehouse = '".$_GET['w_name']."' ";
  } else {
    $ware_s = "";
  }

  $aaa = " order_id like '%".$_GET['order']."%' and distributor like '%".$_GET['Distributor']."%' and product like '%".$_GET['product_name']."%' and status like '%".  mysql_real_escape_string($_GET['status'])."%' and company='".$_SESSION['company']."' and date(date) between '".$s_date."' and '".$e_date."' $ware_s";

} else {
    $e_date = date('Y-m-d');
    $aaa=" company='".$_SESSION['company']."'";

}

$tot_qty = 0;

// ==== Find Total
$qrycat="select sum(quantity) as tot_qty from track_order where $aav $aaa";
$rscat = mysql_query($qrycat) or die (mysql_error($db));
while($rowcat = mysql_fetch_assoc($rscat)){
  $tot_qty = $rowcat['tot_qty'];
}
// Find Total #END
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
            <li class="active">Track Order</li>
          </ol>
        </section>
        <section class="content-header">
            <h1>Track  Order</h1>
            <ul class="nav navbar-nav navbar-right">
          

          <li data-toggle="tooltip" title="Download" data-placement="left">
            <form role="form" method="get" action="exports/trackorder.php" style="float:right; margin-right:10px;">
                <input type="hidden" name="p" value="1">
                <input type="hidden" name="order" value="<?=$_GET['order'];?>">
                <input type="hidden" name="Distributor" value="<?php echo $_GET['Distributor']; ?>">
                <input type="hidden" name="product_name" value="<?php echo $_GET['product_name']; ?>">
                <input type="hidden" name="w_name" value="<?php echo $_GET['w_name']; ?>">
                 <input type="hidden" name="status" value="<?php echo $_GET['status']; ?>">
                <input type="hidden" name="s_date" value="<?php echo $_GET['s_date']; ?>">
                <input type="hidden" name="e_date" value="<?php echo $_GET['e_date']; ?>">
                
                <input type="hidden" name="search" value="<?php echo $_GET['search']; ?>">
                <button type="submit" name="export" class="dow-btn"  value="Export CDR"><i class="fa fa-download"></i></button>
            </form>
        </li>
      </ul>
        </section>
        <div class="col-md-12 col-sm-12 col-xs-12">
               <form class="mart15" method="get" action="trackorder.php?p=1">
                  <input type="hidden" name="p" value="1">
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <input class="form-control" type="text" name="order" placeholder="Enter Order ID">
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <select name="Distributor"  class="form-control">
                                    <option value="">Distributors/Customers</option>
                                    <?php echo $Distributor ?></select>
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <select name="product_name"  class="form-control">
                                    <option value="">Product Name/Grade</option>
                                    <?php echo $product_name ?></select>
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                    <select name="w_name" class="form-control">
                                        <option value="">Warehouse</option>
            <?php
            $qryware = "select id, w_location from warehouse_location where company_id='" . $_SESSION['company_id'] . "'";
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
                                    <select name="status"  class="form-control">
                                      <option value="">Select Status</option>
                                      <?php echo $status_s;?></select>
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
                                    <input type="text" name="s_date" id="s_date" class="form-control" placeholder="Select Start Date">
                                </div>
                            </div>
                            <div class="col-md-2 no-padd-rht">
                                <div class="form-group">
                                   <input type="text" name="e_date" id="e_date" class="form-control" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date">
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
                          <i class="fa fa-cubes"></i>Track  Order
                        </div>
                        <div class="caption pull-right">
                            Total Quantity: <?=$tot_qty;?>
                        </div>
                    </div>
                    <div class="portlet-body form">
                      <!-- BEGIN FORM-->
                    <form method="post" action="neworder.php?p=1" class="form-horizontal">
                        <div class="form-body"> 
                        <div class="table-scrollable">
                            <table class="table table-hover">
                                <tr> 
                                    <th>Order Id</th>
                                    <th>Distributor/Customers</th>                                    
                                    <th>Product Name/Grade</th>
                                    <th>Warehouse</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>status</th>
                                    <th>Action</th>
                                </tr>
                                <?php 
                               
                     $qrytrans="select * from track_order where $aav $aaa  order by sno desc";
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
                        $qrydist="select * from track_order where $aav $aaa order by sno desc limit $s,15";
//                                 $qrydist="select * from track where company='".$_SESSION['company']."';";
                                $rsdist = mysql_query($qrydist) or die (mysql_error($db));
                                $dist='';
                                $i=1;
                                $o=0;
                                  while($rowdist = mysql_fetch_assoc($rsdist))
                                  {
                                      $j = (($_REQUEST['p'] - 1) * 15) + $i;
                                      echo "<tr>";
                                      echo "<td>".$rowdist['order_id']."</td>";
// == Distributers/ Customers
?>
<td>
<?php
if(substr($rowdist['distributor'], 0, 2) == '2-'){
  $qryD="select name from customer where sno='".substr($rowdist['distributor'], 2)."'";
  $rsD = mysql_query($qryD) or die (mysql_error($db));
    while($rowD = mysql_fetch_assoc($rsD)){
    echo $rowD['name'];
  }
} else {
  $qryD="select enterprise_name from distributors where id='".substr($rowdist['distributor'], 2)."'";
  $rsD = mysql_query($qryD) or die (mysql_error($db));
    while($rowD = mysql_fetch_assoc($rsD)){
    echo $rowD['enterprise_name'];
  }
}

?>
</td>
<?php
// == Distributers/ Customers #END                                  
                                      echo "<td>"; 
//                                     echo  wordwrap($sdfdf, 2);
                                     echo mb_substr($rowdist['product'],0,20);
                                              echo "</td>";
                                  ?>
            <?php
            $loc="";
            $qryware = "select w_location from warehouse_location where id='" . $rowdist['warehouse'] . "'";
            $rsware = mysql_query($qryware) or die(mysql_error($db));
            while ($rowware = mysql_fetch_assoc($rsware)) {
              $loc="y";
              echo "<td>".$rowware['w_location']."</td>";
            }
            if($loc==""){
              echo "<td>-</td>";
            }
            ?>
            <?php                          echo "<td>".$rowdist['quantity'];

            ?>
            <?php
            $qryware = "select uom from products where product='" . $rowdist['product'] . "' AND company_id = '".$_SESSION['company_id']."'";
            $rsware = mysql_query($qryware) or die(mysql_error($db));
            while ($rowware = mysql_fetch_assoc($rsware)) {
              echo $rowware['uom'];
            }
            echo "</td>";
            ?>
            <?php



                                      echo "<td>".$rowdist['price']."</td>";
                                      echo "<td>".$rowdist['balance']."</td>";
                                      echo "<td>".$rowdist['date']."</td>";
                                      echo "<td>".$rowdist['status']."</td>";
                                      echo "<td>"
                                      . "<a href='update_track_order.php?id=".$rowdist['sno']."' class='btn btn-default btn-xs' title='Edit'><i  class='fa fa-pencil'></i></a> "
                                      . "<a href='delete_track_order.php?id=".$rowdist['sno']."' class='btn btn-default btn-xs' title='Delete'><i  class='fa fa-trash'></i></a>"
                                              . "</td>";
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
                                            if($end == 0){
                                              $start=0;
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
                      </form>
                      <!-- END FORM-->
                    </div>
                  </div>
                </div>
          </div>
        </section>
      </div>
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date').datepick();
$('#e_date').datepick();
});
</script>
 <?php include_once("footer.php"); ?>

    <?php
} //end of check login if condition
?>