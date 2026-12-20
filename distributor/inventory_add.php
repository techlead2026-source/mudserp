<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

  visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/Manager Inventory/Add Inventory Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

  $qrypro = "select * from products where company='" . mysql_real_escape_string($_SESSION['company']) . "' group by product";
  $rspro = mysql_query($qrypro, $db) or die(mysql_error($db));
  while ($rowpro = mysql_fetch_assoc($rspro)) {
    $pro .= '<option value="' . $rowpro['sno'] . '">' . $rowpro['product'] . '</option>';
  }
  $qry_sub_cat = "select distinct sub_category from products where company='" . $_SESSION['company'] . "'and sub_category<>'';";
  $rs_sub_cat = mysql_query($qry_sub_cat) or die(mysql_error($db));
  $sub_cat = '';
  while ($row_sub_cat = mysql_fetch_assoc($rs_sub_cat)) {
    $sub_cat .= '<option value="' . $row_sub_cat['sub_category'] . '">' . $row_sub_cat['sub_category'] . '</option>';
  }

  if (isset($_POST['submit'])) {
    $p_date = date('Y-m-d', strtotime($_POST['p_date']));
    $query2 = "insert into distributor_inventory (product_id,quantity_cr,rate,date,remarks,dis_id,company_id) values ('" . $_POST['product'] . "','" . $_POST['unit'] . "','" . $_POST['rate'] . "','" . mysql_real_escape_string($p_date) . "','" . mysql_real_escape_string($_POST['remark']) . "','" . $_SESSION['user_id'] . "','" . $_SESSION['company_id'] . "')";
    $rstrans2 = mysql_query($query2, $db) or die(mysql_error($db));
    visited($_SERVER['REMOTE_ADDR'], 'Inventory Manager/Inventory Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
    print '<script>alert ("Product Inventory added successfully");window.location="inventory_list.php?p=1";</script>';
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
  function add() {
    var txtFirstNumberValue = document.getElementById('rate').value;
    var txtSecondNumberValue = document.getElementById('unit').value;
    var result = parseFloat(txtFirstNumberValue) * parseFloat(txtSecondNumberValue);
    if (!isNaN(result)) {
      document.getElementById('amt').value = result.toFixed(2);
    }
  }
</script>
<!-- Content Wrapper. Contains page content -->
<div style="min-height: 903px;" class="content-wrapper">
  <section class="content-bar">
    <ol class="breadcrumb">
      <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
      <li><a href="index.php"><i class="fa fa-cubes"></i>Inventory & SCM</a></li>
      <li class="active">Add Stock</li>
    </ol>
  </section>
  <section class="content-header">
    <h1>Add Stock</h1>
  </section>
  <section class="tab-info">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
          <div class="portlet box yellow">
            <div class="portlet-title">
              <div class="caption">
                <i class="fa fa-cubes"></i>Add Stock
              </div>
            </div>
            <div class="portlet-body form">
              <!-- BEGIN FORM-->
              <form method="post" action="inventory_add.php?p=1" class="form-horizontal">
                <div class="form-body">

                  <div class="form-group">
                    <label class="col-md-3 control-label">Product Name</label>
                    <div class="col-md-4">
                      <select id="product" name="product" class="form-control" required>

                        <option value="">-- Select Product/Service --</option><?php echo  $pro; ?>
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
                      <input class="form-control no-border-radius" type="number" step="0.01" name="rate" id="rate" onkeyup="add()" placeholder="Rate per Unit" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Asset Value(<?php echo $currency; ?>)</label>
                    <div class="col-md-4">
                      <input class="form-control no-border-radius" type="number" step="0.01" name="amt" readonly="" id="amt" placeholder="Asset Value" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-3 control-label">Date</label>
                    <div class="col-md-4">
                      <input class="form-control no-border-radius" required value="<?php echo date('d-m-Y'); ?>" type="text" name="p_date" id="p_date" placeholder="Select Date" autocomplete="off">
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
<script>
  $(document).ready(function() {
    $("#product").select2({
      maximumSelectionSize: 1
    });
  });
</script>

<script>
  $(function() {
    $('#p_date').datepick({
      dateFormat: 'dd-mm-yyyy'
    });
    $('#p_date').datepick();
  });
</script>
<?php
} //end of check login if condition
?>