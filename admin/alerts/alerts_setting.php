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
       $push_w =$_POST['push_wttsup'];
       $push_e =$_POST['push_email'];
       $push_sms =$_POST['push_sms'];
       
  $query = "update user set push_ivr_email='" . mysqli_real_escape_string($conn,$_POST['push_ivr_email']) . "', push_ivr_sndr='" . mysqli_real_escape_string($conn,$_POST['push_ivr_sndr']) . "',push_email='" . mysqli_real_escape_string($conn,$_POST['push_email']) . "',push_mobile='" . mysqli_real_escape_string($conn,$_POST['push_sms']) . "',push_wttsup='$push_w',deliver_wt_sms='" . mysqli_real_escape_string($conn,$_POST['deliver_wt_sms']) . "',deliver_email_sms='" . mysqli_real_escape_string($conn,$_POST['deliver_email_sms']) . "' where level='admin' and company='" . $_SESSION['company'] . "'"; 
    $rstran = mysqli_query($conn,$query) or die(mysqli_error($conn));


    
 

    visited($_SERVER['REMOTE_ADDR'], 'Alert Setting', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

    print '<script>alert ("Settings Updated Successfully");</script>';
    echo "<script language=javascript>window.location = 'alerts_setting.php'</script>";
  }
  $qrytransv = "select * from user where level='admin' and company='" . $_SESSION['company'] . "'";
  $rstransv = mysqli_query($conn,$qrytransv) or die(mysqli_error($conn));
  $rowre = mysqli_fetch_assoc($rstransv);
  $push_wttsup=$rowre['push_wttsup'];
  $push_email=$rowre['push_email'];
  $push_sms=$rowre['push_mobile'];

  ?>
<html lang="en">

<head>
<style>
.portlet.box > .portlet-body {
	padding:0;
}
.form-section{
	margin-top:0;
}
.note-editable{
	height: 150px !important;
}
	@media screen and (max-width:768px){
		.nav-tabs > li{	    
			width: 50%;
			text-align: center;
			margin-bottom:5px;
		}
		.col-md-1 .input-group{
			margin-top:-10px;
		}
		.btn.blue, .btn.default{
			margin-right:5px;
		}
		.content-header h1 {
			font-size: 26px;
		}
		.content-header{
		  margin-top:50px;
	  }
	}
	@media screen and (max-width:365px){
		.content-header h1 {
			font-size: 22px;
			margin-top:13px !important;
		}
		
	}
	</style>

</head>


<div style="min-height: 903px;" class="content-wrapper">
    <section class="content-bar">
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <!---   <li><a href="index.php">Marketing & Sales</a></li> -->
            <li class="active"><a>Setting-Push alert</a></li>
        </ol>
    </section>
    <section class="content-header">
        <h1>Setting-Push alert</h1>
		

    </section>






    <div class="container-fluid">

        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12">
                <div class="portlet box yellow">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="fa fa-gears"></i>
                            Setting-Push alert
							</div>
                    </div>
                    <div class="portlet-body form">
                        <form role="form" method="post" class="horizontal-form" action="alerts_setting.php"
                            enctype="multipart/form-data">
                            <div class="form-body">
                                <h3 class="form-section">Email & Mobile Alert Settings:</h3>

                                <input type="hidden" name="cid" id="cid" value="<?php echo $rowre['sno'] ?>">

                                
                                <div class="row">
				<div class="col-md-4">
    <div class="form-group">
        <label class="control-label">Whatsapp Alert Setting:</label>
        <div class="input-group">
            <input type="radio" name="push_wttsup" id="" value="Yes" 
                <?php if ($push_wttsup == "Yes") echo 'checked'; ?>>
            <span style="font-family:verdana; font-size:12px;">Activate</span>
            &nbsp;&nbsp;&nbsp;
            <input type="radio" name="push_wttsup" id="" value="No" 
                <?php if ($push_wttsup == "No") echo 'checked'; ?>>
            <span style="font-family:verdana; font-size:12px;">Deactivate</span>
        </div>
    </div>
</div>

				<div class="col-md-4">
    <div class="form-group">
        <label class="control-label">Email Alert Setting:</label>
        <div class="input-group">
            <input type="radio" name="push_email" id="" value="Yes" 
                <?php if ($push_email == "Yes") echo 'checked'; ?>>
            <span style="font-family:verdana; font-size:12px;">Activate</span>
            &nbsp;&nbsp;&nbsp;
            <input type="radio" name="push_email" id="" value="No" 
                <?php if ($push_email == "No") echo 'checked'; ?>>
            <span style="font-family:verdana; font-size:12px;">Deactivate</span>
        </div>
    </div>
</div>

									
									
                                   
                                    <!--/span-->
                                    <div class="col-md-4">
    <div class="form-group">
        <label class="control-label">Mobile Alert Setting:</label>
        <div class="input-group">
            <input type="radio" name="push_sms" id="" value="Yes" 
                <?php if ($push_sms == "Yes") echo 'checked'; ?>>
            <span style="font-family:verdana; font-size:12px;">Activate</span>
            &nbsp;&nbsp;&nbsp;
            <input type="radio" name="push_sms" id="" value="No" 
                <?php if ($push_sms == "No") echo 'checked'; ?>>
            <span style="font-family:verdana; font-size:12px;">Deactivate</span>
        </div>
    </div>							
    </div>							
   
	
								
	
    </div>

                                <div class="row">
                                   <!-- <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Email Alert Sender:</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    <i class="fa fa-envelope"></i>
                                                </span>
                                                <input type="text" name="push_ivr_email" id="ivr_email" class="form-control"
                                                    placeholder="Ex-sales@unifiedsmemanager.com"
                                                    value="<?php echo $rowre['push_ivr_email'] ?>">
                                            </div>
                                        </div>
                                    </div>-->
                                    <!--/span-->
                                    <!--<div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Mobile alert Sender:</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    <i class="fa fa-phone"></i>
                                                </span>
                                                <input type="text" name="push_ivr_sndr" id="ivr_sndr" class="form-control"
                                                    placeholder="Ex-MDLUSM" maxlength="6" pattern=".{6,6}"
                                                    value="<?php echo $rowre['push_ivr_sndr'] ?>">
                                            </div>
                                        </div>
                                    </div>-->
                                    <!--/span-->
                                
								
								<div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Deliver Whatsapp Msz Per Min:</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    <i class="fa fa-count"></i>
                                                </span>
                                                <input type="number" name="deliver_wt_sms" id="" class="form-control"
                                                    placeholder="" min="1"
                                                    value="<?php echo $rowre['deliver_wt_sms'] ?>">
                                            </div>
                                        </div>
										
    </div>
	
	
									<div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Deliver Email Per Min:</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    <i class="fa fa-count"></i>
                                                </span>
                                                <input type="number" name="deliver_email_sms" id="" class="form-control"
                                                    placeholder="" min="1"
                                                    value="<?php echo $rowre['deliver_email_sms'] ?>">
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
<!--<script src="https://cdn.ckeditor.com/4.13.1/standard-all/ckeditor.js"></script>-->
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