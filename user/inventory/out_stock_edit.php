<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

  // Inventory Settings--
  $vehicle_entry_sett=0;
  $qryinvSett="select vehicle_entry from inventory_setting where company_id='".$_SESSION['company_id']."'";
  $rsinvSett = mysql_query($qryinvSett) or die (mysql_error($db));
  while($rowinvSett = mysql_fetch_assoc($rsinvSett)){
    $vehicle_entry_sett = $rowinvSett['vehicle_entry'];
  }
  // Inventory Settings #END

  // Fetch Data for Edit---
  $qryStock="select * from stock_trans where sno = '".$_GET['id']."' AND company_id='".$_SESSION['company_id']."'";
  $qryStock = mysql_query($qryStock) or die (mysql_error($db));
  while($rowStock = mysql_fetch_assoc($qryStock)){
    $customer_idE = $rowStock['customer_id'];
    $remarksE = $rowStock['remarks'];
    $remarks_oE = $rowStock['remarks_o'];
    $priceE = $rowStock['price'];
    $cate_nameE = $rowStock['cate_name'];
    $product_idE = $rowStock['product_id'];
    $product_nameE = $rowStock['product_name'];
    $product_crE = $rowStock['product_cr'];
    $product_drE = $rowStock['product_dr'];
    $add_dateE = $rowStock['add_date'];
    $warehouseE = $rowStock['warehouse'];
    $vehcle_noE = $rowStock['vehcle_no'];
    $dateE = $rowStock['date'];
    $order_idE = $rowStock['order_id'];
  }

  $assetsE = $priceE*$product_drE;
  // Fetch Data for Edit #END---


  // Update Values---

  if(isset($_POST['submit'])){


    $p_date = date('Y-m-d',strtotime($_POST['p_date']));
    // Check Vehicle Details
    $vehcle_no = $_POST['vehcle_no'];
    $vehcle_no = str_replace(' ','',$vehcle_no); 
    $vehcle_no = preg_replace('/\s+/','',$vehcle_no);
    $vehcle_no = strtoupper($vehcle_no);

    if($vehicle_entry_sett == '2'){
      $qryVhcl = "select sno from stock_trans where remarks = 'Out Stock' AND date='".$p_date."' and vehcle_no='".$vehcle_no."' and company='" . $_SESSION['company'] . "' AND sno != '".$_POST['sno_id']."'";
      $rsVhcl = mysql_query($qryVhcl) or die(mysql_error($db));
      $rsVhclCount = mysql_num_rows($rsVhcl);
      if($rsVhclCount > 0){
        print '<script>alert ("Vehicle No Already Exist!!");window.location="out-stock.php";</script>';
        die();
      }
    }
    // Check Vehicle Details


    $qryinv="select * from products where product='".$_POST['product']."' and category='".$_POST['category']."' and company='".$_SESSION['company']."'";
      $rsinv = mysql_query($qryinv) or die (mysql_error($db));
      while($rowinv = mysql_fetch_assoc($rsinv))
      {
        $quantity = $rowinv['quantity'] - $_POST['unit'];
        $asset = $_POST['rate'] * $quantity;
        $query="update products set quantity='".$quantity."',asset='".$asset."' where product='".$_POST['product']."' and category='".$_POST['category']."' and company='".$_SESSION['company']."'";
        //$rstran = mysql_query($query, $db) or die (mysql_error($db));     
        
         
        //===========================RemoveCode==================                   
      $qryinv_trns="select * from products_trans where product='".mysql_real_escape_string($_POST['product'])."' and category='".mysql_real_escape_string($_POST['category'])."' and balance>0 and company='".$_SESSION['company']."'";
      $rsinv_trns = mysql_query($qryinv_trns) or die (mysql_error($db));
      $unit = $_POST['unit'];
    $num_rows = mysql_num_rows($rsinv_trns);
      if($num_rows>0)
      {
      while($rowinv_trns = mysql_fetch_assoc($rsinv_trns))
      {
        if($unit>$rowinv_trns['balance'])
        {
        $unit = $unit-$rowinv_trns['balance'];
        $query="update products_trans set balance=0 where sno='".$rowinv_trns['sno']."'";

        $rstrans = mysql_query($query, $db) or die (mysql_error($db));
        }
        elseif($unit<=$rowinv_trns['balance'])
        {
        $balance = $rowinv_trns['balance'] - $unit;
        $query="update products_trans set balance='".$balance."' where sno='".$rowinv_trns['sno']."'";
        $rstrans = mysql_query($query, $db) or die (mysql_error($db));
        $unit = 0;
        }
      } 
      }
      else{
        $qryinv_trns="select * from products_trans where product='".mysql_real_escape_string($_POST['product'])."' and category='".mysql_real_escape_string($_POST['category'])."' and company='".$_SESSION['company']."'";
        $rsinv_trns = mysql_query($qryinv_trns) or die (mysql_error($db));
        while($rowinv_trns = mysql_fetch_assoc($rsinv_trns))
      {
            $unit = "-".$unit;
            $unit = $rowinv_trns['balance']+$unit;
            
        $query="update products_trans set balance=$unit where sno='".$rowinv_trns['sno']."'";
        $rstrans = mysql_query($query, $db) or die (mysql_error($db));
      }
      }
     //===========================RemoveCode========================                     
  
      
      $query_3="update stock_trans set 
          `customer_id` = '".$_POST['customer_id']."',
          `remarks_o` = '".$_POST['remark']."',
          `price` = '".$_POST['rate']."',
          `cate_name` = '".$_POST['category']."',
          `product_id` = '".$rowinv['sno']."',
          `product_name` = '".$rowinv['product']."',
          `product_dr` = '".$_POST['unit']."',
          `warehouse` = '".$_POST['warehouse']."',
          `vehcle_no` = '".$vehcle_no."',
          `date` = '".$p_date."',
          `order_id` = '".$_POST['order_id']."'
          where `sno` ='".$_POST['sno_id']."'";

      $rstrans3 = mysql_query($query_3, $db) or die (mysql_error($db));

    
                               
      } 
      visited($_SERVER['REMOTE_ADDR'], 'Inventory Manager/Inventory Out Stock', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);      
      print'<script>alert ("Product Out Stock successfully");window.location="manage_out_stock.php?p=1";</script>';  


      //============




  }



  // --====== Distributers  -====
     $dist='';
     $qrydist1="select id, enterprise_name from distributors where company_id='".$_SESSION['company_id']."'";
      $rsdist1 = mysql_query($qrydist1) or die (mysql_error($db));
      
        while($rowdist = mysql_fetch_assoc($rsdist1))
      {
            if($customer_idE == '1-'.$rowdist['id']) {
              $dist.='<option selected="" value="'.$rowdist['id'].'">'.$rowdist['enterprise_name'].'</option>';  
            } 
      }

      

      $qrydist2="select sno, name from customer where company_id='".$_SESSION['company_id']."'";
      $rsdist2 = mysql_query($qrydist2) or die (mysql_error($db)); 
        while($rowdist2 = mysql_fetch_assoc($rsdist2))
      {
        if($customer_idE == '2-'.$rowdist2['sno']) {
        $dist.='<option selected="" value="'.$rowdist2['sno'].'">'.$rowdist2['name'].'</option>';
        }
      }
      $dist.='<option value="">---Distributers---</option>';
      $qrydist="select id, enterprise_name from distributors where company_id='".$_SESSION['company_id']."' order by enterprise_name ASC";
      $rsdist = mysql_query($qrydist) or die (mysql_error($db));
        while($rowdist = mysql_fetch_assoc($rsdist))
      {
        $dist.='<option value="1-'.$rowdist['id'].'">'.$rowdist['enterprise_name'].'</option>';
      }
      $dist.='<option value="">---Customers---</option>';
     $qrydist2="select sno, name from customer where company_id='".$_SESSION['company_id']."' order by name ASC";
      $rsdist2 = mysql_query($qrydist2) or die (mysql_error($db)); 
        while($rowdist2 = mysql_fetch_assoc($rsdist2))
      {
        $dist.='<option value="2-'.$rowdist2['sno'].'">'.$rowdist2['name'].'</option>';
      }

      // --====== Distributers #END -====
    

      
    
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar.php");  /* ---------- */
//==============================================================// 
 ?>
<!----------------------- Start : Your page Content ----------------------->
<script>
$(function() {
$('#p_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#p_date').datepick();
});
</script>
<script type="text/javascript">
  function showCategory(str) {
    str = encodeURIComponent(str);
      if (str == "") {
          document.getElementById("txtHint").innerHTML = "";
          return;
      } else { 
          if (window.XMLHttpRequest) {
              // code for IE7+, Firefox, Chrome, Opera, Safari
              xmlhttp = new XMLHttpRequest();
          } else {
              // code for IE6, IE5
              xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
          }
          xmlhttp.onreadystatechange = function() {
              if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                  document.getElementById("product").innerHTML = xmlhttp.responseText;
              }
          }
          xmlhttp.open("GET","getcategory.php?q="+str,true);
          xmlhttp.send();
      }
  }

  function add() {
     var txtFirstNumberValue = document.getElementById('rate').value;
      var txtSecondNumberValue = document.getElementById('unit').value;
      var result = parseFloat(txtFirstNumberValue) * parseFloat(txtSecondNumberValue);
      if (!isNaN(result)) {
          document.getElementById('amt').value = result.toFixed(3);
      }
  }
</script>

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php"><i class="fa fa-cubes"></i>Inventory & SCM</a></li>
            <li class="active">Edit Out Stock</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Edit Out Stock</h1>
        </section>
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12"><div class="portlet box yellow">
                    <div class="portlet-title">
                      <div class="caption">
                        <i class="fa fa-cubes"></i>Edit Out Stock
                      </div>
                    </div>
                    <div class="portlet-body form">
<div class="row">
  <div class="col-md-8">
                      <!-- BEGIN FORM-->
                      <form method="post" action="out_stock_edit.php?p=1" class="form-horizontal">
                        <input type="hidden" name="sno_id" value="<?=$_GET['id'];?>">
                        <div class="form-body">
                          <div class="form-group ">
                            <label class="col-md-3 control-label">Distributer/Customer</label>
                            <div class="col-md-6">
                              <select name="customer_id" onchange="order_id_select(this.value)" class="form-control no-border-radius" placeholder="Customer Name" >
                                  <option value="">Select Distributor/Customer</option>
                                  <option <?php if($customer_idE == 'CASH'){ echo "selected";} ?> value="CASH">CASH</option>
                                 <?php echo $dist; ?>
                                </select>
                            </div>
                          </div>

                          <div class="form-group ">
                            <label class="col-md-3 control-label">Select Order ID</label>
                            <div class="col-md-6">
                              <select name="order_id" onchange="order_id_result(this.value)" class="form-control no-border-radius" placeholder="Customer Name" id="order_usr_details">
                                  <option value="">Select Order ID</option>
        <?php
        $qrytra="select order_id from track_order where company='".$_SESSION['company']."' AND status = 'Approved'";
        $rstr = mysql_query($qrytra) or die (mysql_error($db));
        while($rst = mysql_fetch_assoc($rstr)){ ?>
            <option <?php if($order_idE == $rst['order_id']){ echo "selected";} ?> value="<?=$rst['order_id'];?>"><?=$rst['order_id'];?></option>
        <?php } ?>
                                </select>
                            </div>
                          </div>


                          <div class="form-group ">
                            <label class="col-md-3 control-label">Select Product Category <b class="text-danger">*</b></label>
                            <div class="col-md-6">
                              <select name="category" id="category" class="form-control no-border-radius" onchange="showCategory(this.value)" required>
                                <option value="">Select Product Category</option>
        <?php
        $qrycat="select name from pr_category where company='".$_SESSION['company']."' order by name ASC";
        $rscat = mysql_query($qrycat) or die (mysql_error($db));
        while($rowcat = mysql_fetch_assoc($rscat)){ ?>
          <option <?php if($cate_nameE  == $rowcat['name']){ echo "selected"; } ?> value="<?=$rowcat['name'];?>"><?=$rowcat['name'];?></option>
        <?php } ?>
                              </select>
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Product Name/Grade <b class="text-danger">*</b></label>
                            <div class="col-md-6">
                              <select name="product" id="product" class="form-control" required>
                                <option value="">-- Select Product Name/Grade --</option>


        <?php
        $qrycat="select product from products WHERE category = '".$cate_nameE."' and company='".$_SESSION['company']."' order by product ASC";
        $rscat = mysql_query($qrycat) or die (mysql_error($db));
        while($rowcat = mysql_fetch_assoc($rscat)){ ?>
          <option <?php if($product_nameE  == $rowcat['product']){ echo "selected"; } ?> value="<?=$rowcat['product'];?>"><?=$rowcat['product'];?></option>
        <?php } ?>
                              </select>
                            </div>
                          </div>
              <div class="form-group">
                            <label class="col-md-3 control-label">Product Quantity(Units)</label>
                            <div class="col-md-6">
                              <input class="form-control no-border-radius" type="number" step="0.001" name="unit" id="unit" onkeyup="add()" placeholder="Product Quantity(Units)" autocomplete="off" value="<?=$product_drE;?>">
                            </div>
                          </div>
              <div class="form-group">
                            <label class="col-md-3 control-label">Rate per Unit(<?php echo $currency; ?>)</label>
                            <div class="col-md-6">
                              <input class="form-control no-border-radius" type="number" step="0.001" name="rate" id="rate" onkeyup="add()" placeholder="Rate per Unit(<?php echo $currency; ?>)" autocomplete="off" value="<?=$priceE;?>">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Warehouse Name <b class="text-danger">*</b></label>
                            <div class="col-md-6">
                              <select name="warehouse" class="form-control" required>
                                <option value="">-- Select Warehouse Name --</option>
        <?php
        $qryware = "select id, w_location from warehouse_location where company_id='" . $_SESSION['company_id'] . "' order by w_location ASC";
          $rsware = mysql_query($qryware) or die(mysql_error($db));
          while ($rowware = mysql_fetch_assoc($rsware)) { ?>
            <option <?php if($warehouseE  == $rowware['id']){ echo "selected"; } ?> value="<?=$rowware['id'];?>"><?=$rowware['w_location'];?></option>
        <?php  }
        ?>
                              </select>
                            </div>
                          </div>

                          <div class="form-group">
                            <label class="col-md-3 control-label">Asset Value(<?php echo $currency; ?>)</label>
                            <div class="col-md-6">
                                <input class="form-control no-border-radius" type="number" step="0.001" name="amt" readonly="" id="amt" placeholder="Asset Value(<?php echo $currency; ?>)" autocomplete="off" value="<?=$assetsE;?>">
                            </div>
                          </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Date</label>
                            <div class="col-md-6">
                              <input class="form-control no-border-radius" type="text" name="p_date" id="p_date" placeholder="Select Date" autocomplete="off" value="<?=$dateE;?>">
                            </div>
                          </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Vehicle No(Optional)</label>
                    <div class="col-md-6">
                      <input class="form-control no-border-radius" type="text" name="vehcle_no" placeholder="Enter Vehicle No" autocomplete="off" value="<?=$vehcle_noE;?>">
                    </div>
                  </div>
                          <div class="form-group">
                            <label class="col-md-3 control-label">Remark</label>
                            <div class="col-md-6">
                              
                                <textarea class="form-control input-circle" onkeyup="add()" name="remark" placeholder="Remark" type="text"><?=$remarks_oE;?></textarea>
                             
                            </div>
                          </div>
                        
                        <div class="form-actions" style="text-align:right;">
                          <button type="submit" name="submit" class="btn blue">Update Out Stock</button>
                            </div>
                      </div>
                      </form>
                      <!-- END FORM-->
  </div>
  <div class="col-md-4">
    <div id="order_details"></div>
  </div>
</div>
                    </div>
                  </div>
                </div>
          </div>
        </section>
      </div>
<!----------------------- End : Your page Content ---------------------->
 <?php include_once("footer.php"); ?>

 <script type="text/javascript">

  function order_id_select(user_id){

    var user_id = user_id;
      $.ajax({
        url: "find_user_orders.php",
        type: "POST",
        data: "user_id="+user_id,
        success: function (response) {
          $("#order_usr_details").html(response);
        }
      });

    }



   function order_id_result(order_id){
    var order_id = order_id;
    $.ajax({
      url: "find_order_detail.php",
      type: "POST",
      data: "order_id="+order_id,
      success: function (response) {
        $("#order_details").html(response);
      },
    });
   }
 </script>
 
    <?php
} //end of check login if condition
?>