<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

  visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/Manager Inventory/Add Inventory Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);


  // Inventory Settings--
  $vehicle_entry_sett=0;
  $qryinvSett="select vehicle_entry from inventory_setting where company_id='".$_SESSION['company_id']."'";
  $rsinvSett = mysql_query($qryinvSett) or die (mysql_error($db));
  while($rowinvSett = mysql_fetch_assoc($rsinvSett)){
    $vehicle_entry_sett = $rowinvSett['vehicle_entry'];
  }
  // Inventory Settings #END

  $qrycat = "select * from pr_category where company='" . $_SESSION['company'] . "';";
  $rscat = mysql_query($qrycat) or die(mysql_error($db));
  $cat = '';
  while ($rowcat = mysql_fetch_assoc($rscat)) {
    $cat .= '<option value="' . $rowcat['name'] . '">' . $rowcat['name'] . '</option>';
  }

  $qry_sub_cat = "select distinct sub_category from products where company='" . $_SESSION['company'] . "'and sub_category<>'';";
  $rs_sub_cat = mysql_query($qry_sub_cat) or die(mysql_error($db));
  $sub_cat = '';
  while ($row_sub_cat = mysql_fetch_assoc($rs_sub_cat)) {
    $sub_cat .= '<option value="' . $row_sub_cat['sub_category'] . '">' . $row_sub_cat['sub_category'] . '</option>';
  }

  if (isset($_POST['submit'])) {

    $p_date = date('Y-m-d', strtotime($_POST['p_date']));
    // Check Vehicle Details
    $vehcle_no = $_POST['vehcle_no'];
    $vehcle_no = str_replace(' ','',$vehcle_no); 
    $vehcle_no = preg_replace('/\s+/','',$vehcle_no);
    $vehcle_no = strtoupper($vehcle_no);

    if($vehicle_entry_sett == '2'){
      $qryVhcl = "select * from products_trans where date='".$p_date."' and vehcle_no='".$vehcle_no."' and company='" . $_SESSION['company'] . "'";
      $rsVhcl = mysql_query($qryVhcl) or die(mysql_error($db));
      $rsVhclCount = mysql_num_rows($rsVhcl);
      if($rsVhclCount > 0){
        print '<script>alert ("Vehicle No Already Exist!!");window.location="inventory_add.php";</script>';
        die();
      }
    }

    // Check Vehicle Details


    $qryinv = "select * from products where product='" . $_POST['product'] . "' and category='" . $_POST['category'] . "' and company='" . $_SESSION['company'] . "'";
    $rsinv = mysql_query($qryinv) or die(mysql_error($db));

    while ($rowinv = mysql_fetch_assoc($rsinv)) {
      $quantity = $rowinv['quantity'] + $_POST['unit'];
      $asset = $_POST['rate'] * $quantity;
      $query = "update products set quantity='" . $quantity . "',price='" . $_POST['rate'] . "', asset='" . $asset . "' where product='" . $_POST['product'] . "' and category='" . $_POST['category'] . "' and company='" . $_SESSION['company'] . "'";
      $rstran = mysql_query($query, $db) or die(mysql_error($db));

      if ($rowinv['quantity'] < 0) {
        $balance = $_POST['unit'] + $rowinv['quantity'];
      } else {
        $balance = $_POST['unit'];
      }
      //        if($balance<0)
      //        {
      //            $balance = 0;
      //        }

      $query2 = "insert into products_trans (product_id,product,quantity,balance,price,asset,category,date, remark,remarks_o,company,company_id, warehouse, `vehcle_no`, `vendor`) values ('" . mysql_real_escape_string($rowinv['sno']) . "','" . mysql_real_escape_string($rowinv['product']) . "','" . mysql_real_escape_string($_POST['unit']) . "','" . $balance . "','" . mysql_real_escape_string($_POST['rate']) . "','" . mysql_real_escape_string($_POST['amt']) . "','" . mysql_real_escape_string($_POST['category']) . "','" . mysql_real_escape_string($p_date) . "','Add Open Stock','" . mysql_real_escape_string($_POST['remark']) . "','" . $_SESSION['company'] . "','" . $_SESSION['company_id'] . "', '".$_POST['warehouse']."', '".$vehcle_no."', '".$_POST['vendor']."')";
      $rstrans2 = mysql_query($query2, $db) or die(mysql_error($db));

      $qry_maxid = "select max(sno) as salid from products_trans";
      $rs_maxid = mysql_query($qry_maxid, $db) or die(mysql_error($db));
      $row_maxid = mysql_fetch_array($rs_maxid);
      $products_trans_sno = $row_maxid['salid'];

      $query3 = "INSERT INTO `stock_trans` (`sno`,`products_trans_sno`,`remarks`,`remarks_o`,`price`, `cate_name`, `product_id`, `product_name`, `product_cr`, `product_dr`, `company`, `company_id`, `add_date`, `warehouse`, `vehcle_no`, `vendor`)"
        . " VALUES (NULL,'$products_trans_sno','Add Open Stock', '" . mysql_real_escape_string($_POST['remark']) . "','" . mysql_real_escape_string($_POST['rate']) . "','" . mysql_real_escape_string($_POST['category']) . "','" . $rowinv['sno'] . "', '" . mysql_real_escape_string($rowinv['product']) . "', '" . $_POST['unit'] . "', '', '" . $_SESSION['company'] . "','" . $_SESSION['company_id'] . "', CURRENT_TIMESTAMP, '".$_POST['warehouse']."', '".$vehcle_no."', '".$_POST['vendor']."');";
      $rstrans3 = mysql_query($query3, $db) or die(mysql_error($db));
    }
    visited($_SERVER['REMOTE_ADDR'], 'Inventory Manager/Inventory Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
    print '<script>alert ("Product Inventory added successfully");window.location="manage_opening_stock.php?p=1";</script>';
  }


  //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
  //---------------------------------------------------------------// 
  /* ------------- */
  include_once("head.php");  /* ---------- */
  /* ------------- */
  include_once("header.php");  /* ---------- */
  /* ------------- */
  include_once("sidebar.php");  /* ---------- */
  //==============================================================// 
  ?>
<!----------------------- Start : Your page Content ----------------------->
<script>
  $(function() {
    $('#p_date').datepick({
      dateFormat: 'dd-mm-yyyy'
    });
    $('#p_date').datepick();
  });
</script>
<script>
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
          document.getElementById("service").innerHTML = xmlhttp.responseText;
        }
      }
      xmlhttp.open("GET", "getcategory.php?q=" + str, true);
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
      <li class="active">Add New Stock</li>
    </ol>
  </section>
  <section class="content-header">
    <h1>Add New Stock</h1>
  </section>
  <section class="tab-info">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
          <div class="portlet box yellow">
            <div class="portlet-title">
              <div class="caption">
                <i class="fa fa-cubes"></i>Add New Stock
              </div>
            </div>
            <div class="portlet-body form">
              <!-- BEGIN FORM-->
              <form method="post" action="inventory_add.php?p=1" class="form-horizontal">
                <div class="form-body">
                  <div class="form-group ">
                    <label class="col-md-3 control-label">Select Vendor/Supplier</label>
                    <div class="col-md-4">
                      <select name="vendor" class="form-control no-border-radius" >
                        <option value="">Select Vendor/Supplier</option>
                        <option value="Opening Balance">Opening Balance</option>
<?php
$qryware = "select sno, name from vendor where company='" . $_SESSION['company'] . "'";
  $rsware = mysql_query($qryware) or die(mysql_error($db));
  while ($rowware = mysql_fetch_assoc($rsware)) { ?>
    <option value="<?=$rowware['sno'];?>"><?=$rowware['name'];?></option>
<?php  }
?>
                      </select>
                    </div>
                  </div>

                  <div class="form-group ">
                    <label class="col-md-3 control-label">Select Product Category <b class="text-danger">*</b></label>
                    <div class="col-md-4">
                      <select name="category" id="category" class="form-control no-border-radius" onchange="showCategory(this.value)" required>
                        <option value="">Select Product Category</option>
                        <?php echo $cat; ?>
                      </select>
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-md-3 control-label">Product Name/Grade <b class="text-danger">*</b></label>
                    <div class="col-md-4">
                      <select name="product" id="product" class="form-control" required>
                        <option value="">-- Select Product/Service --</option>
                      </select>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Product Quantity(Units)</label>
                    <div class="col-md-4">
                      <input class="form-control no-border-radius" type="number" step="0.001" name="unit" id="unit" onkeyup="add()" placeholder="Product Quantity(Units)" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Rate per Unit(<?php echo $currency; ?>)</label>
                    <div class="col-md-4">
                      <input class="form-control no-border-radius" type="number" step="0.001" name="rate" id="rate" onkeyup="add()" placeholder="Rate per Unit(<?php echo $currency; ?>)" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Warehouse Name <b class="text-danger">*</b></label>
                    <div class="col-md-4">
                      <select name="warehouse" class="form-control" required>
                        <option value="">-- Select Warehouse Name --</option>
<?php
$qryware = "select id, w_location from warehouse_location where company_id='" . $_SESSION['company_id'] . "'";
  $rsware = mysql_query($qryware) or die(mysql_error($db));
  while ($rowware = mysql_fetch_assoc($rsware)) { ?>
    <option value="<?=$rowware['id'];?>"><?=$rowware['w_location'];?></option>
<?php  }
?>
                      </select>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Asset Value(<?php echo $currency; ?>)</label>
                    <div class="col-md-4">
                      <input class="form-control no-border-radius" type="number" step="0.001" name="amt" readonly="" id="amt" placeholder="Asset Value(<?php echo $currency; ?>)" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Date<span class="text-danger">*</span></label>
                    <div class="col-md-4">
                      <input class="form-control no-border-radius" required value="<?php echo date('d-m-Y'); ?>" type="text" name="p_date" id="p_date" placeholder="Select Date" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Vehicle No(Optional)</label>
                    <div class="col-md-4">
                      <input class="form-control no-border-radius" type="text" name="vehcle_no" placeholder="Enter Vehicle No" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Remark</label>
                    <div class="col-md-4">

                      <textarea class="form-control input-circle" onkeyup="add()" name="remark" placeholder="Remark" type="text"></textarea>

                    </div>
                  </div>

                  <div class="form-actions" style="text-align:right;">
                    <button type="submit" name="submit" class="btn blue">Add Stock</button>
                    <button type="reset" class="btn default">Reset</button>
                  </div>
                </div>
              </form>
              <!-- END FORM-->
            </div>
          </div>
        </div>
      </div>
  </section>
</div>
<!----------------------- End : Your page Content ---------------------->
<?php include_once("footer.php"); ?>

<?php
} //end of check login if condition
?>