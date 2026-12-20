<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
  visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/List Product Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);



  if(!empty($_GET['del_id'])){
    $sql = "DELETE FROM `warehouse_location` WHERE id=".$_GET['del_id'];
    $sqlRun = mysql_query($sql, $db) or die(mysql_error($db));
    print '<script>alert ("Warehouse Location Delete Successfully!!!");window.location="warehouse_location.php?p=1";</script>';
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
      <li class="active">View Warehouse Location</li>
    </ol>
  </section>
  <section class="content-header">
    <h1>View Warehouse Location</h1>
    <ul class="nav navbar-nav navbar-right">
          <li class="cus-btn" data-toggle="tooltip" title="Add Warehouse Location" data-placement="left"><a href="warehouse_location_add.php"><i class="fa fa-plus"></i></a></li>
    </ul>
  </section>
  <section class="tab-info">
    <div class="container-fluid">
      <div class="row">
        
        <div class="col-md-12 col-sm-12 col-xs-12">
          <div class="portlet box yellow">
            <div class="portlet-title">
              <div class="caption pull-left">
                <i class="fa fa-cubes"></i>
                View Warehouse Location
              </div>
            </div>
            <div class="portlet-body">
              <div class="table-scrollable">
                <table class="table table-hover">
                  <thead>
                    <tr>
                      <th>P-ID</th>
                      <th>Location</th>
                      <th>Contact Person</th>
                      <th>Email</th>
                      <th>Phone</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>

                    <?php
                      $qrytrans = "select * from warehouse_location where company_id='" . $_SESSION['company_id'] . "'";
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
                      $qrytrans = "select * from warehouse_location where company_id='" . $_SESSION['company_id'] . "' order by id DESC limit $s,15";
                      $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));

                      $i = 1;
                      $o = 0;
                      while ($rowtrans = mysql_fetch_array($rstrans)) {
                        $j = (($_REQUEST['p'] - 1) * 15) + $i;


                        echo "<tr><td>" . $rowtrans['id'] . "</td>"
                          . "<td>";
                        echo mb_substr($rowtrans['w_location'], 0, 25);
                        echo "</td>"
                          . "<td>".$rowtrans['contact_person']."</td>"
                          . "<td>" . $rowtrans['email'] . "</td>"
                          . "<td>" . $rowtrans['phone'] . "</td>"
                          . "<td>"
                          . "<a href=warehouse_location_add.php?id=" . $rowtrans['id'] . " class='btn btn-default btn-xs' title='Edit'><i class='fa fa-pencil'></i></a> ";
                          ?>
                          <a onclick="return confirm('Are you sure you want to delete this item?');" href="warehouse_location.php?del_id=<?=$rowtrans['id']?>" class="btn btn-default btn-xs" title="Delete"><i class="fa fa-trash"></i></a>
                          <?php 
                          echo "</td>";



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

<?php
} //end of check login if condition
?>