<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

  visited($_SERVER['REMOTE_ADDR'], 'Visited:Setting Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);


  //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
  //---------------------------------------------------------------// 
  /*-------------*/
  include_once("head.php");    /*----------*/
  /*-------------*/
  include_once("header.php");   /*----------*/
  /*-------------*/
  include_once("sidebar.php");   /*----------*/
  //==============================================================//

  if (isset($_POST['cancel'])) {
    echo "<script>window.location='index.php'</script>";
  }

  if (isset($_POST['submit'])) {
       
       
    $query = "update user set ivr_email='" . mysql_real_escape_string($_POST['ivr_email']) . "', ivr_sndr='" . mysql_real_escape_string($_POST['ivr_sndr']) . "',lead_email='" . mysql_real_escape_string($_POST['lead_email']) . "',lead_sms='" . mysql_real_escape_string($_POST['lead_sms']) . "',ivrid='" . mysql_real_escape_string($_POST['ivrid']) . "',quo_note='" . mysql_real_escape_string($_POST['quo_note']) . "',quo_prefix='" . mysql_real_escape_string($_POST['quo_prefix'])."'  where level='admin' and company='" . $_SESSION['company'] . "'";
    $rstran = mysql_query($query, $db) or die(mysql_error($db));


    $qrytransv = "select * from user_lead where company='" . $_SESSION['company'] . "'";
    $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
    $rowtransv = mysql_num_rows($rstransv);
    if ($rowtransv > 0) {
      $qryupdate = "update user_lead set wlcm_note_activate='" . mysql_real_escape_string($_POST['wlcm_note']) . "',mis_mobile='" . mysql_real_escape_string($_POST['mis_mobile']) . "',receive_email_alert='" . mysql_real_escape_string($_POST['receive_email_alert']) . "',email_id_receive='" . mysql_real_escape_string($_POST['email_id_receive']) . "' where company='" . $_SESSION['company'] . "'";
      $result = mysql_query($qryupdate, $db) or die(mysql_error($db));
    } else {
      $qryupdate = "insert into user_lead (wlcm_note_activate,mis_mobile,company) values('" . mysql_real_escape_string($_POST['wlcm_note']) . "','" . mysql_real_escape_string($_POST['mis_mobile']) . "','" . mysql_real_escape_string($_SESSION['company']) . "')";
      $result = mysql_query($qryupdate, $db) or die(mysql_error($db));
    }


    visited($_SERVER['REMOTE_ADDR'], 'Updated Setting', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

    print '<script>alert ("Settings Updated Successfully");</script>';
    echo "<script language=javascript>window.location = 'lead_settings.php'</script>";
  }
  $qrytransv = "select * from user where level='admin' and company='" . $_SESSION['company'] . "'";
  $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
  $rowre = mysql_fetch_assoc($rstransv);

  $qry_wlcm = "select * from user_lead where company='" . $_SESSION['company'] . "'";
  $rs_wlcm = mysql_query($qry_wlcm, $db) or die(mysql_error($db));
  $row_wlcm = mysql_fetch_assoc($rs_wlcm);
  ?>
<html lang="en">

<head>


</head>


<div style="min-height: 903px;" class="content-wrapper">
    <section class="content-bar">
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <!---   <li><a href="index.php">Marketing & Sales</a></li> -->
            <li class="active"><a>Setting-Sales & Marketing</a></li>
        </ol>
    </section>
    <section class="content-header">
        <h1>Setting-Sales & Marketing</h1>
    </section>

    <section class="tab-sec">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <ul class="nav nav-tabs">
                        <li class="active">
                            <a href="lead_settings.php">Marketing & Sales</a>
                        </li>
                        <li class="">
                            <a href="accounts_settings.php?p=1">Accounting & Finance</a>
                        </li>
                        <?php
                          if ($_SESSION['product_type'] == 'ERP') {
                        ?>
                        <li class="">
                            <a href="service_settings.php?p=1">Service Desk</a>
                        </li>

                        <li class="">
                            <a href="inventory_settings.php?p=1">Inventory & SCM</a>
                        </li>
                        <li class="">
                            <a href="hr_settings.php?p=1">Human Resource</a>
                        </li>
                        <li class="">
                            <a href="task_settings.php?p=1">Task Force</a>
                        </li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>




    <div class="container-fluid">

        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="portlet box yellow">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="fa fa-gears"></i>
                            Setting-Sales & Marketing
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <form role="form" method="post" class="horizontal-form" action="lead_settings.php"
                            enctype="multipart/form-data">
                            <div class="form-body">
                                <h3 class="form-section">Email & Mobile Alert Settings:</h3>

                                <input type="hidden" name="cid" id="cid" value="<?php echo $rowre['sno'] ?>">

                                <?php

                                  if ($row_wlcm['wlcm_note_activate'] == 'Yes') {
                                    $act_wlcm = 'checked';
                                    $dact_wlcm = '';
                                  } else {
                                    $act_wlcm = '';
                                    $dact_wlcm = 'checked';
                                  }
                                  if ($row_wlcm['receive_email_alert'] == 'Activate') {
                                    $act_wlcm1 = 'checked';
                                    $dact_wlcm1 = '';
                                  } else {
                                    $act_wlcm1 = '';
                                    $dact_wlcm1 = 'checked';
                                  }



                                  if ($rowre['lead_email'] == 'Deactivate') {
                                    $act_e = '';
                                    $dact_e = 'checked';
                                  } else {
                                    $act_e = 'checked';
                                    $dact_e = '';
                                  }

                                  if ($rowre['lead_sms'] == 'Deactivate') {
                                    $act_s = '';
                                    $dact_s = 'checked';
                                  } else {
                                    $act_s = 'checked';
                                    $dact_s = '';
                                  }

                                  if ($rowre['lead_email_alert'] != 'Yes') {
                                    $disabled_e = 'disabled';
                                    $act_e = '';
                                    $dact_e = '';
                                  } else {
                                    $disabled_e = '';
                                  }

                                  if ($rowre['lead_sms_alert'] != 'Yes') {
                                    $disabled_s = 'disabled';
                                    $act_s = '';
                                    $dact_s = '';
                                  } else {
                                    $disabled_s = '';
                                  }
                                  ?>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Email Alert Setting:</label>
                                            <div class="input-group">

                                                <input type="radio" name="lead_email" id="lead_email" value="Activate"
                                                    <?php echo $act_e;
                                                                                                  echo $disabled_e; ?>><span style="font-family:verdana; font-size:12px;">Activate</span>
                                                &nbsp;&nbsp;&nbsp;
                                                <input type="radio" name="lead_email" id="lead_email" value="Deactivate"
                                                    <?php echo $dact_e;
                                                                                                    echo $disabled_e; ?>><span
                                                    style="font-family:verdana; font-size:12px;">Deactivate</span>
                                            </div>
                                        </div>
                                    </div>
                                    <!--/span-->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Mobile alert Setting:</label>
                                            <div class="input-group">

                                                <input type="radio" name="lead_sms" id="lead_sms" value="Activate"
                                                    <?php echo $act_s;
                                                                                              echo $disabled_s; ?>><span style="font-family:verdana; font-size:12px;">Activate</span>
                                                &nbsp;&nbsp;&nbsp;
                                                <input type="radio" name="lead_sms" id="lead_sms" value="Deactivate"
                                                    <?php echo $dact_s;
                                                                                                echo $disabled_s; ?>><span
                                                    style="font-family:verdana; font-size:12px;">Deactivate</span>
                                            </div>
                                        </div>
                                    </div>
                                    <!--/span-->
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Email Alert Sender:</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    <i class="fa fa-envelope"></i>
                                                </span>
                                                <input type="text" name="ivr_email" id="ivr_email" class="form-control"
                                                    placeholder="Ex-sales@unifiedsmemanager.com"
                                                    value="<?php echo $rowre['ivr_email'] ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <!--/span-->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Mobile alert Sender:</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    <i class="fa fa-phone"></i>
                                                </span>
                                                <input type="text" name="ivr_sndr" id="ivr_sndr" class="form-control"
                                                    placeholder="Ex-MDLUSM" maxlength="6" pattern=".{6,6}"
                                                    value="<?php echo $rowre['ivr_sndr'] ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <!--/span-->
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Welcome Note Email:</label>
                                            <div class="input-group">
                                                <input type="radio" name="wlcm_note" id="wlcm_note" value="Yes"
                                                    <?php echo $act_wlcm; ?>><span
                                                    style="font-family:verdana; font-size:12px;">Activate</span>
                                                &nbsp;&nbsp;&nbsp;
                                                <input type="radio" name="wlcm_note" id="wlcm_note" value="No"
                                                    <?php echo $dact_wlcm; ?>><span
                                                    style="font-family:verdana; font-size:12px;">Deactivate</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <!--/span-->

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Mobile No to receive Missed Call New lead
                                                reported Alert:</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    <i class="fa fa-phone"></i>
                                                </span>
                                                <input type="text" name="mis_mobile" id="mis_mobile"
                                                    class="form-control" placeholder="Enter 10 digit mobile no."
                                                    pattern="[6-9]{1}\d{9}"
                                                    value="<?php echo $row_wlcm['mis_mobile'] ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Missed Call Activation Code:</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    <i class="fa fa-key"></i>
                                                </span>
                                                <input type="text" name="ivrid" id="ivrid" readonly="true"
                                                    class="form-control" value="<?php echo $rowre['ivrid'] ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <h3>Lead Summary Daily Alert Mail:</h3>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Email Alert:</label>
                                            <div class="input-group">
                                                <input type="radio" name="receive_email_alert" id="receive_email_alert"
                                                    value="Activate" <?php echo $act_wlcm1; ?>><span
                                                    style="font-family:verdana; font-size:12px;">Activate</span>
                                                &nbsp;&nbsp;&nbsp;
                                                <input type="radio" name="receive_email_alert" id="receive_email_alert"
                                                    value="Deactivate" <?php echo $dact_wlcm1; ?>><span
                                                    style="font-family:verdana; font-size:12px;">Deactivate</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Email for Receiving Daily Lead Summary:</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    <i class="fa fa-key"></i>
                                                </span>
                                                <input type="text" name="email_id_receive" id="email_id_receive"
                                                    class="form-control"
                                                    value="<?php echo $row_wlcm['email_id_receive'] ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <h3 class="form-section">Enter Quotation Details:</h3>


                                <div class="row">

                                    <!--/span-->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Quotation Note:</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    <i class="fa fa-pencil"></i>
                                                </span>
                                                <textarea name="quo_note" id="quo_note"
                                                    class="form-control input-sm"><?php echo $rowre['quo_note'] ?></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!--/span-->
                                </div>

                                <div class="row">

                                    <!--/span-->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Quotation Prefix:</label>
                                            <div class="input-group">
                                                <input name="quo_prefix" id="quo_prefix"
                                                    class="form-control allownumericwithaplhpa"
                                                    placeholder="QUOTATION PREFIX" maxlength="10"
                                                    value="<?php echo $rowre['quo_prefix'] ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <!--/span-->
                                </div>

                                <div class="form-actions left" style="text-align:right;">
                                    <input type="submit" name="submit" value="Update" class="btn blue no-border-radius">
                                    <input type="reset" name="reset" value="Reset" class="btn default no-border-radius">
                                </div>


                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Important Note about page -->
        <div class="row">
            <div class="col-md-12">
                <div class="box box-default no-border-radius">
                    <div style="cursor: move;" class="box-header ui-sortable-handle">
                        <h3 class="box-title">Note-</h3>
                    </div>
                    <div class="box-body">
                        1. Mobile sender has to be approved before activating mobile alerts.


                    </div>
                </div>
            </div>
        </div>
        <!-- /Important Note about page -->
    </div>
</div>
<!----------------------- End : Your page Content ----------------------->
<?php include_once("footer.php"); ?>
<script src="js/customersScript.js"></script>
<script src="https://cdn.ckeditor.com/4.13.1/standard-all/ckeditor.js"></script>
<script>
CKEDITOR.replace('quo_note', {

    extraPlugins: 'colorbutton',
    colorButton_colors: 'CF5D4E,454545,FFF,CCC,DDD,CCEAEE,66AB16,   FFFFFF,C0C0C0,808080,000000,FF0000,800000,FFFF00,808000,00FF00,008000,00FFFF,   008080,0000FF,000080,FF00FF,800080',
    colorButton_enableAutomatic: true
});
</script>

<?php
}

?>