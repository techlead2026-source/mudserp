<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

  visited($_SERVER['REMOTE_ADDR'], 'Visited:Inventory Manager/Manager Inventory/Add Warehouse location ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

  if (isset($_POST['submit'])) {

    if(!empty($_POST['w_location'])){
      $query2 = "insert into warehouse_location (w_location, contact_person, email, phone, company_id) values (
        '". mysql_real_escape_string($_POST['w_location'])."',
        '". mysql_real_escape_string($_POST['contact_person'])."',
        '". mysql_real_escape_string($_POST['email']) . "',
        '" . mysql_real_escape_string($_POST['phone']) . "',
        '" . $_SESSION['company_id'] . "')";
      $rstrans2 = mysql_query($query2, $db) or die(mysql_error($db));

      visited($_SERVER['REMOTE_ADDR'], 'Inventory Manager/Warehouse Location Add', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
      print '<script>alert ("Warehouse Location Add Successfully!!!");window.location="warehouse_location_add.php";</script>';
    } else {
      print '<script>alert ("Fill Warehouse Location First!!!");window.location="warehouse_location_add.php";</script>';
    }
  }

  // Update Values
  if(isset($_POST['update'])){
    if(!empty($_POST['w_location'])){
      $query2 = "UPDATE `warehouse_location` SET 
      `w_location`='". mysql_real_escape_string($_POST['w_location'])."',
      `contact_person`='". mysql_real_escape_string($_POST['contact_person'])."',
      `email`='". mysql_real_escape_string($_POST['email'])."',
      `phone`='". mysql_real_escape_string($_POST['phone'])."'
      WHERE `id`='".$_POST['id']."'";
      $rstrans2 = mysql_query($query2, $db) or die(mysql_error($db));

      print '<script>alert ("Warehouse Location Update Successfully!!!");window.location="warehouse_location.php?p=1";</script>';
    } else {
      print '<script>alert ("Fill Warehouse Location First!!!");window.location="warehouse_location.php?p=1";</script>';
    }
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

  if(!empty($_GET['id'])){
    $qrytrans = "select * from warehouse_location where company_id='" . $_SESSION['company_id'] . "' and id='" . $_GET['id'] . "'";
    $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
    while ($row = mysql_fetch_array($rstrans)) {
      $idD = $row['id'];
      $w_locationD = $row['w_location'];
      $contact_personD = $row['contact_person'];
      $emailD = $row['email'];
      $phoneD = $row['phone'];
    }
  } else {
    $idD = "";
    $w_locationD = "";
    $contact_personD = "";
    $emailD = "";
    $phoneD = "";
  }

  ?>
<!----------------------- Start : Your page Content ----------------------->

<!-- Content Wrapper. Contains page content -->
<div style="min-height: 903px;" class="content-wrapper">
  <section class="content-bar">
    <ol class="breadcrumb">
      <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
      <li><a href="index.php"><i class="fa fa-cubes"></i>Inventory & SCM</a></li>
      <?php if(!empty($_GET['id'])){ ?>
        <li class="active">Edit Warehouse Location</li>
      <?php } else { ?>
      <li class="active">Add New Warehouse Location</li>
      <?php } ?>
    </ol>
  </section>
  <section class="content-header">
    <h1 class="col-md-12">
      <?php if(!empty($_GET['id'])){ echo "Edit"; } else { echo "Add New";} ?>
      Warehouse Location
      <small class="pull-right">
      <a class="btn btn-primary btn-sm" href="warehouse_location.php?p=1">View Warehouse Location</a>
      </small>
    </h1>
  </section>
  <section class="tab-info">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
          <div class="portlet box yellow">
            <div class="portlet-title">
              <div class="caption">
                <i class="fa fa-cubes"></i><?php if(!empty($_GET['id'])){ echo "Edit"; } else { echo "Add New";} ?> Warehouse Location
              </div>
            </div>
            <div class="portlet-body form">
              <!-- BEGIN FORM-->
              <form method="post" action="warehouse_location_add.php" class="form-horizontal">
                <input type="hidden" name="id" value="<?=$idD;?>">
                <div class="form-body">
                  
                  <div class="form-group">
                    <label class="col-md-3 control-label">Warehouse Location</label>
                    <div class="col-md-4">
                      <input class="form-control no-border-radius" type="text" name="w_location" placeholder="Warehouse Location" autocomplete="off" value="<?=$w_locationD;?>">
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-md-3 control-label">Contact Person</label>
                    <div class="col-md-4">
                      <input class="form-control no-border-radius" type="text" name="contact_person" placeholder="Contact Person" autocomplete="off" value="<?=$contact_personD;?>">
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-md-3 control-label">Email</label>
                    <div class="col-md-4">
                      <input class="form-control no-border-radius" type="email" name="email" placeholder="Email" autocomplete="off" value="<?=$emailD;?>">
                    </div>
                  </div>

                  <div class="form-group">
                    <label class="col-md-3 control-label">Phone</label>
                    <div class="col-md-4">
                      <input class="form-control no-border-radius" type="text" name="phone" placeholder="Phone" autocomplete="off" value="<?=$phoneD;?>">
                    </div>
                  </div>
                  

                  <div class="form-actions" style="text-align:right;">
      <?php if(!empty($_GET['id'])){ ?>
        <button type="submit" name="update" class="btn blue">Update Warehouse</button>
      <?php } else { ?>
        <button type="submit" name="submit" class="btn blue">Add Warehouse</button>
        <button type="reset" class="btn default">Reset</button>
      <?php } ?>
                    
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