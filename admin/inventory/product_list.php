<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
  visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/List Product Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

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

  $qry_product = "select distinct product from products where company='" . $_SESSION['company'] . "'and product<>'';";
  $rs_product = mysql_query($qry_product) or die(mysql_error($db));
  $product = '';
  while ($row_product = mysql_fetch_assoc($rs_product)) {
    $product .= '<option value="' . $row_product['product'] . '">' . $row_product['product'] . '</option>';
  }


  if (isset($_GET['search'])) {

    $aaa = "and category like '%" . $_GET['category'] . "%' and sub_category like '%" . $_GET['sub_category'] . "%' and product like '%" . $_GET['product'] . "%'";
  } else {
    $aaa = "";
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

<!-- Content Wrapper. Contains page content -->
<div style="min-height: 903px;" class="content-wrapper">
  <section class="content-bar">
    <ol class="breadcrumb">
      <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
      <li><a href="index.php"><i class="fa fa-cubes"></i>Inventory & SCM</a></li>
      <li class="active">View Products</li>
    </ol>
  </section>
  <section class="content-header">
    <h1>View Products</h1>
    <ul class="nav navbar-nav navbar-right">
        <li class="cus-btn" data-toggle="tooltip" title="Add Products" data-placement="left"><a href="add_product.php"><i class="fa fa-plus"></i></a></li>


        <li data-toggle="tooltip" title="Print Products" data-placement="left">
            <!---------------------PRINT STATEMENT : START --------------------------------------->
            <!------------------------------------------------------------>
            <form role="form" method="get" action="exports/product_print.php" target="_blank" style="margin-right:10px;float:right;">
                <input type="hidden" name="p" value="1">
                <input type="hidden" name="category" value="<?php echo $_GET['category']; ?>">
                <input type="hidden" name="sub_category" value="<?php echo $_GET['sub_category']; ?>">
                <input type="hidden" name="product" value="<?php echo $_GET['product']; ?>">
                <input type="hidden" name="search" value="<?php echo $_GET['search']; ?>">
                <button type="submit" name="prod_print"  class="dow-btn" style="background-color: #26A69A;" value="Print Product"><i class="fa fa-print"></i></button>
            </form>
        </li>
        <!---/ Add Customer Modal box-->
        <!--- bulk Modal box-->
        <li data-toggle="tooltip" title="Download Products" data-placement="left">
            <form role="form" method="get" action="exports/product.php" style="float:right; margin-right:10px;">
                <input type="hidden" name="p" value="1">
                <input type="hidden" name="category" value="<?php echo $_GET['category']; ?>">
                <input type="hidden" name="sub_category" value="<?php echo $_GET['sub_category']; ?>">
                <input type="hidden" name="product" value="<?php echo $_GET['product']; ?>">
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
          <form class="mart15" method="get" action="product_list.php?p=1">
            <div class="col-md-2 no-padd-rht">
              <div class="form-group">
                <input type="hidden" name="p" value="1">
                <select name="category" class="form-control">
                  <option value="%%">Category</option>
                  <?php echo $cat ?>
                </select>
              </div>
            </div>
            <div class="col-md-2 no-padd-rht">
              <div class="form-group">
                <select name="sub_category" class="form-control">
                  <option value="%%">Sub-Category</option>
                  <?php echo $sub_cat ?>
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
            <div class="col-md-2">
              <div class="form-group">
                <input type="submit" name="search" value="Search" class="btn blue">
              </div>
            </div>
          </form>
        </div>
        <div class="col-md-12 col-sm-12 col-xs-12">
          <div class="portlet box yellow">
            <div class="portlet-title">
              <div class="caption pull-left">
                <i class="fa fa-cubes"></i>
                View Products List
              </div>
            </div>
            <div class="portlet-body">
              <div class="table-scrollable">
                <table class="table table-hover">
                  <thead>
                    <tr>
                      <th>P-ID</th>
                      <th>Category</th>
                      <th>Sub-Category</th>
                      <th>Product Name/Grade</th>
                      <th>HSN</th>
                      <!--<th>Quantity</th>-->
                      <th>MSQ</th>
                      <th>MOQ</th>
                      <!--<th>Asset Value</th>-->
                      <th>Last Update Date</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>

                    <?php
                      $qrytrans = "select * from products where company='" . $_SESSION['company'] . "' $aaa";
                      $result1 =  mysql_query($qrytrans);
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
                      $qrytrans = "select * from products where company='" . $_SESSION['company'] . "' $aaa order by sno DESC limit $s,15";
                      $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));

                      $i = 1;
                      $o = 0;
                      while ($rowtrans = mysql_fetch_array($rstrans)) {
                        $j = (($_REQUEST['p'] - 1) * 15) + $i;
                        $qry = "select * from products_trans where product_id='" . $rowtrans['sno'] . "' and company='" . $_SESSION['company'] . "'";
                        $rs = mysql_query($qry, $db) or die(mysql_error($db));
                        $asset = 0;
                        while ($row = mysql_fetch_array($rs)) {
                          $asset += ($row['balance'] * $row['price']);
                        }


                        echo "<tr><td>" . $rowtrans['sno'] . "</td><td>" . $rowtrans['category'] . "</td>"
                          . "<td>";
                        echo mb_substr($rowtrans['sub_category'], 0, 25);
                        //            $rowtrans['sub_category'].
                        echo "</td>"
                          . "<td>" . mb_substr($rowtrans['product'], 0, 25) . "</td>"
                          //            . "<td>".$rowtrans['quantity']."</td>"
                          . "<td>" . $rowtrans['hsn'] . "</td>"
                          . "<td>" . $rowtrans['msq'] . "</td>"
                          . "<td>" . $rowtrans['moq'] . "</td>"
                          //            . "<td>".$asset."</td>"
                          . "<td>" . date('Y-m-d', strtotime($rowtrans['add_date'])) . "</td>"
                          . "<td>"
                          . "<a href=edit_pro.php?id=" . $rowtrans['sno'] . " class='btn btn-default btn-xs' title='Edit'><i class='fa fa-pencil'></i></a> "
                          . "<a href=delete_pro.php?id=" . $rowtrans['sno'] . " class='btn btn-default btn-xs' title='Delete'><i class='fa fa-trash'></i></a>"
                          . "</td>";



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

                          echo "<li class='prev'><a href='" . str_replace($pag, $amla, $change) . "' title='Prev'><i class='fa fa-angle-left'></i></a></li>";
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
                            echo "<li class=$active><a href='" . str_replace($pag, $aml, $change) . "'>";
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
  $(document).ready(function() {
        $("#tip1").attr("aria-hidden", "true");
        $("#tip2").attr("aria-hidden", "true");
        $("#tip1").addClass("hidden");
        $("#tip2").addClass("hidden");
</script>
<?php
} //end of check login if condition
?>