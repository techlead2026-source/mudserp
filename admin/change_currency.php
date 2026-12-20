<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited Change Currency Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 		 
	  
	  
	  if (isset($_POST['cancel']))
         {
			echo"<script>window.location='index.php'</script>"; 
		 }
	  
	 if (isset($_POST['submit']))
         {

/********************************
* BEGIN Comapny Main Email and SMS alert Settings
********************************/
//$qry_update="update company_info set email_alert_user='".$_POST['vconnect_email']."',sms_alert_user='".$_POST['vconnect_sms']."',currency='".$_POST['currency']."' where company_name='".$_SESSION['company']."'";
$qry_update="update company_info set currency='".$_POST['currency']."' where company_name='".$_SESSION['company']."'";
mysql_query($qry_update, $db) or die (mysql_error($db));
/********************************
* END Comapny Main Email and SMS alert Settings
********************************/
	
visited($_SERVER['REMOTE_ADDR'], 'Updated Currency', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);	

    print'<script>alert ("Currency Updated Successfully");</script>';  


}
//echo $qrydist2="select * from user where acc_exp='".date('Y-m-d')."' and company='".$_SESSION['company']."'";
//    $rsdist2 = mysql_query($qrydist2) or die (mysql_error($db)); 
//    while($rowdist2 = mysql_fetch_assoc($rsdist2))
//      {
//        echo $qry_update="update user set user_status='Expired' where sno='".$rowdist2['sno']."'";
//        mysql_query($qry_update, $db) or die (mysql_error($db));
//      }	
	  $qry_info = "select * from company_info where company_name='".$_SESSION['company']."'";
      $rs_info = mysql_query($qry_info,$db) or die (mysql_error($db));
      $row_info = mysql_fetch_array($rs_info);	
 	 	 					  
	  	  
 
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 

 ?>
<!----------------------- Start : Your page Content ----------------------->
<script src="BootstrapFormHelpers/dist/js/bootstrap-formhelpers.js" type="text/javascript"></script>
<link href="BootstrapFormHelpers/dist/css/bootstrap-formhelpers.css" rel="stylesheet" type="text/css" />
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Change Currency</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Change Currency</h1>
        </section>
        <div class="container-fluid">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="portlet box yellow">
              <div class="portlet-title">
                <div class="caption">
                  <i class="fa fa-user"></i>
                 Change Currency
                </div>
              </div>
              <div class="portlet-body form">
                <form role="form" method="post" class="horizontal-form" action="change_currency.php" enctype="multipart/form-data">
                  <div class="form-body">
                                  
                  
                <div class="row">
                      
					  <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Current Currency 3 Digit Format</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-usd"></i>
                            </span>
                            <input type="text" class="form-control bfh-currencies" value="<?php echo $row_info['currency']; ?>" data-flags="true" readonly="true">
                          </div>
                        </div>
                      </div>
					  
                      <!--/span-->
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Select Currency</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-usd"></i>
                            </span>
                            <select class="form-control bfh-currencies" name="currency" data-currency="<?php echo $row_info['currency']; ?>" data-flags="true">
                               <?php if($row_info['currency'] == 'INR') { $afr='selected';$afr1=''; }  else{  $afr1='selected';$afr=''; }?>
                                <option value="INR" <?php echo $afr; ?>>INR</option>
                                <option value="$" <?php echo $afr1; ?>>$</option>
                            </select>
                          </div>
                        </div>
                      </div>
                      <!--/span-->
                    </div>
                  </div>
                  <div class="form-actions right" style="text-align:right;">
                    <input type="submit" name="submit" value="Update" class="btn blue" type="submit">
					<button type="reset" name="reset" class="btn">Reset</button>
					<button type="submit" name="cancel" class="btn">Cancel</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
      </div>
<!----------------------- End : Your page Content ----------------------->
 <?php include_once("footer.php"); ?>
 <?php
}

	 ?>