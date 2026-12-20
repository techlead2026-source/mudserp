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
        /*$query = "update user set task_ivr_email='" . mysql_real_escape_string($_POST['task_ivr_email']) . "', task_ivr_sndr='" . mysql_real_escape_string($_POST['task_ivr_sndr']) . "',task_email='" . mysql_real_escape_string($_POST['task_email']) . "',task_sms='" . mysql_real_escape_string($_POST['task_sms']) . "'  where level='admin' and company='" . $_SESSION['company'] . "'";
        $rstran = mysql_query($query, $db) or die(mysql_error($db));*/


        /*$qrytransv = "select * from user_task where company='" . $_SESSION['company'] . "'";
        $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
        $rowtransv = mysql_num_rows($rstransv);
        if ($rowtransv > 0) {
          $qryupdate = "update user_task set receive_email_alert='" . mysql_real_escape_string($_POST['receive_email_alert']) . "',email_id_receive='" . mysql_real_escape_string($_POST['email_id_receive']) . "' where company='" . $_SESSION['company'] . "'";
          $result = mysql_query($qryupdate, $db) or die(mysql_error($db));
        } else {
          $qryupdate = "insert into user_task (company) values( '" . mysql_real_escape_string($_SESSION['company']) . "')";
          $result = mysql_query($qryupdate, $db) or die(mysql_error($db));
        }


         visited($_SERVER['REMOTE_ADDR'], 'Updated Setting', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

         print '<script>alert ("Settings Updated Successfully");</script>';
         echo "<script language=javascript>window.location = 'task_settings.php'</script>";
          }
          $qrytransv = "select * from user where level='admin' and company='".$_SESSION['company']."'";
          $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
          $row_info = mysql_fetch_assoc($rstransv);

          $qry_wlcm = "select * from user_task where company='" . $_SESSION['company'] . "'";
          $rs_wlcm = mysql_query($qry_wlcm, $db) or die(mysql_error($db));
          $row_wlcm = mysql_fetch_assoc($rs_wlcm);*/

        $queryck="select * from user_task where company_id='".$_SESSION['company_id']."'";
        $rstrans = mysql_query($queryck);
        $num= mysql_num_rows($rstrans);


        if ($num==0)
        {
            /*echo "@@";
            echo "<pre>";
            print_r($num);die;*/
            //$logo=$_SERVER['DOCUMENT_ROOT']."/support/images/".$_SESSION['company_id'].".jpg";
            $query1="insert into user_task (email_alert_user, sender_email_name, sender_email, sms_alert_user, sms_senderid, userid, company_id,screenshot_interval) 
            values ('".$_POST['support_email']."','".$_POST['sender_email_name']."', '".$_POST['sender_email']."', '".$_POST['support_sms']."','".$_POST['sms_senderid']."','".mysql_real_escape_string($_SESSION['user_id'])."','".$_SESSION['company_id']."','".$_POST['screenshot_interval']."')";
            mysql_query($query1);
        }
        else
        {
            /*echo "@@";
            echo "<pre>";
            print_r($_POST);die;*/
            $query1="update user_task set sender_email_name='".$_POST['sender_email_name']."', task_wttsup = '".$_POST['task_wttsup']."',sender_email='".$_POST['sender_email']."', email_alert_user='".$_POST['support_email']."',sms_senderid='".$_POST['sms_senderid']."', receive_email_alert= '".$_POST['receive_email_alert']."',email_receiver='".$_POST['email_receiver']."', sms_alert_user='".$_POST['support_sms']."',screenshot_interval = '".$_POST['screenshot_interval']."' where company_id='".$_SESSION['company_id']."' limit 1";
            mysql_query($query1);

           /* $query1="update user_task set sender_email_name='".$_POST['sender_email_name']."', sender_email='".$_POST['sender_email']."', email_alert_user='".$_POST['support_email']."',sms_senderid='".$_POST['sms_senderid']."', email_receiver='".$_POST['email_receiver']."', reply_to='".$_POST['reply_to']."',sms_alert_user='".$_POST['support_sms']."' where company_id='".$_SESSION['company_id']."' limit 1";
            mysql_query($query1);*/
        }
        print'<script>alert ("Your Task Settings Updated Successfully");</script>';  
    }
    $qry_info="select * from user_task where company_id='".$_SESSION['company_id']."' limit 1";
    $rs_info = mysql_query($qry_info, $db) or die (mysql_error($db));
    $row_info = mysql_fetch_assoc($rs_info);
    $row_num = mysql_num_rows($rs_info);
  ?>
<html lang="en">
<head>
</head>

<div style="min-height: 903px;" class="content-wrapper">
    <section class="content-bar">
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <!---   <li><a href="index.php">Marketing & Sales</a></li> -->
            <li class="active"><a>Setting-Task Force</a></li>
        </ol>
    </section>
    <section class="content-header">
        <h1>Setting-Task Force</h1>
    </section>

    <section class="tab-sec">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <ul class="nav nav-tabs">
                        <li class="">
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
                        <li class="active">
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
                            Task Force
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <form role="form" method="post" class="horizontal-form" action="task_settings.php"
                            enctype="multipart/form-data">
                            <div class="form-body">
                                <h3 class="form-section">Email & Mobile Alert Settings:</h3>

                                <input type="hidden" name="cid" id="cid" value="<?php echo $rowre['sno'] ?>">

                                <?php
                                    if($row_info['email_alert_user']==1)
                                    {
                                        $act_e = 'checked';
                                        $dact_e = '';
                                    }
                                    else
                                    {
                                        $act_e = '';
                                        $dact_e = 'checked';
                                    }
                                                                                                
                                    if($row_info['email_alert_sup']!=1)
                                    {
                                        $disabled_e = 'disabled';
                                        $act_e = '';
                                        $dact_e = '';
                                    }
                                    else{ $disabled_e = ''; }
                                                        
                                    if($row_num==0)
                                    {
                                        $disabled_e = '';
                                    }
                                    ?>
                                    <?php
                                    if($row_info['sms_alert_user']==1)
                                    {
                                        $act_s = 'checked';
                                        $dact_s = '';
                                    }
                                    else
                                    {
                                        $act_s = '';
                                        $dact_s = 'checked';
                                    }
                                                                                                
                                    if($row_info['sms_alert_sup']!=1)
                                    {
                                        $disabled_s = 'disabled';
                                        $act_s = '';
                                        $dact_s = '';
                                    }
                                    else{ $disabled_s = ''; }

                                    if($row_info['receive_email_alert']!=1)
                                    {
                                        //$disabled_r_email = 'disabled';
                                        $act_r_e = '';
                                        $dact_r_e = 'checked';
                                    }
                                    else
                                    { 
                                        //$disabled_r_email = ''; 
                                        $act_r_e='checked'; $dact_r_e='';
                                    }
                                                        
                                    if($row_num==0)
                                    {
                                        $disabled_s = '';
                                    }
                                ?>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Email Alert Setting:</label>
                                            <div class="input-group">
                                                <input type="radio" name="support_email" id="support_email" value="1" <?php echo $act_e;echo $disabled_e; ?>>
                                                <span style="font-family:verdana; font-size:12px;">Activate</span> &nbsp;&nbsp;&nbsp;
                                                <input type="radio" name="support_email" id="support_email" value="0" <?php echo $dact_e;echo $disabled_e; ?>>
                                                <span style="font-family:verdana; font-size:12px;">Deactivate</span>
                                            </div>
                                        </div>
                                    </div>
									
									<div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Whatsapp Alert Setting:</label>
                                            <div class="input-group">
                                                <input type="radio" name="task_wttsup" id="task_wa" value="Yes" <?php if($row_info['task_wttsup'] == 'Yes'){echo 'checked';}?>>
                                                <span style="font-family:verdana; font-size:12px;">Activate</span>&nbsp;&nbsp;&nbsp;
                                                <input type="radio" name="task_wttsup" id="task_wa" value="No" <?php if($row_info['task_wttsup'] == 'No'){echo 'checked';}?>>
                                                <span style="font-family:verdana; font-size:12px;">Deactivate</span>
                                            </div>
                                        </div>
                                    </div>
									
                                    <!--/span-->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Mobile alert Setting:</label>
                                            <div class="input-group">
                                                <input type="radio" name="support_sms" id="support_sms" value="1" <?php echo $act_s; echo $disabled_s; ?>>
                                                <span style="font-family:verdana; font-size:12px;">Activate</span>&nbsp;&nbsp;&nbsp;
                                                <input type="radio" name="support_sms" id="support_sms" value="0" <?php echo $dact_s;  echo $disabled_s; ?>>
                                                <span style="font-family:verdana; font-size:12px;">Deactivate</span>
                                            </div>
                                        </div>
                                    </div>
                                    <!--/span-->
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Email Alert Sender Name :</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    <i class="fa fa-envelope"></i>
                                                </span>
                                                <input type="text" name="sender_email_name" id="sender_email_name" class="form-control" placeholder="Ex-sales@unifiedsmemanager.com" value="<?php echo $row_info['sender_email_name'] ?>">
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
                                                <input type="text" name="sms_senderid" id="sms_senderid" class="form-control"
                                                    placeholder="Ex-MDLUSM" maxlength="6" pattern=".{6,6}"
                                                    value="<?php echo $row_info['sms_senderid'] ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <!--/span-->

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Email Alert Sender Email:</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    <i class="fa fa-envelope"></i>
                                                </span>
                                                <input type="text" name="sender_email" id="sender_email" class="form-control" placeholder="Ex-sales@unifiedsmemanager.com" value="<?php echo $row_info['sender_email'] ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <h3>Task Summary Daily Alert Mail:</h3>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Email Alert:</label>
                                            <div class="input-group">
                                                <input type="radio" name="receive_email_alert" id="receive_email_alert" value="1" <?php echo $act_r_e; ?>>
                                                <span style="font-family:verdana; font-size:12px;">Activate</span>
                                                &nbsp;&nbsp;&nbsp;
                                                <input type="radio" name="receive_email_alert" id="receive_email_alert" value="0" <?php echo $dact_r_e; ?>>
                                                <span style="font-family:verdana; font-size:12px;">Deactivate</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Email for Receiving Daily Task Summary:</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    <i class="fa fa-key"></i>
                                                </span>
                                                <input type="text" name="email_receiver" id="email_receiver" class="form-control" value="<?php echo $row_info['email_receiver'] ?>" <?php echo $disabled_r_email; ?>>
                                            </div>
                                        </div>
                                    </div>
									
												  <div class="col-md-4">
                                        <div class="form-group">
                                           <label class="control-label">Screenshot Capture Interval (Minutes):</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    <i class="fa fa-key"></i>
                                                </span>
                                              <input type="number"
       name="screenshot_interval"
       id="screenshot_interval"
       class="form-control"
       value="<?php echo $row_info['screenshot_interval']; ?>" placeholder="Enter minutes (e.g. 3, 5, 10)">
                                            </div>
                                        </div>
                                    </div>
									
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

<?php
}

?>