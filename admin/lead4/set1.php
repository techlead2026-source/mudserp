<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
	  
	  if (isset($_POST['cancel']))
         {
			echo"<script>window.location='index.php'</script>"; 
		 }
	  
	 if (isset($_POST['submit']))
         {
	
$query="update user set ivr_email='".mysql_real_escape_string($_POST['ivr_email'])."', ivr_sndr='".mysql_real_escape_string($_POST['ivr_sndr'])."',lead_email='".mysql_real_escape_string($_POST['lead_email'])."',lead_sms='".mysql_real_escape_string($_POST['lead_sms'])."',ivrid='".mysql_real_escape_string($_POST['ivrid'])."',quo_note='".mysql_real_escape_string($_POST['quo_note'])."' where level='admin' and company='".$_SESSION['company']."'";
$rstran = mysql_query($query, $db) or die (mysql_error($db));


	  $qrytransv="select * from user_lead where company='".$_SESSION['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
	  $rowtransv = mysql_num_rows($rstransv);
	  if($rowtransv > 0)
	  {
	  $qryupdate = "update user_lead set wlcm_note_activate='".mysql_real_escape_string($_POST['wlcm_note'])."',receive_email_alert='".mysql_real_escape_string($_POST['receive_email_alert'])."',email_id_receive='".mysql_real_escape_string($_POST['email_id_receive'])."' where company='".$_SESSION['company']."'";
	  $result = mysql_query($qryupdate, $db) or die(mysql_error($db));
	  }
	  else
	  {
	  $qryupdate = "insert into user_lead (wlcm_note_activate,receive_email_alert,email_id_receive,company) values('".mysql_real_escape_string($_POST['wlcm_note'])."','".mysql_real_escape_string($_POST['receive_email_alert'])."','".mysql_real_escape_string($_POST['email_id_receive'])."','".mysql_real_escape_string($_SESSION['company'])."')";
	  $result = mysql_query($qryupdate, $db) or die(mysql_error($db));
	  }
	  


    print'<script>alert ("Your Profile Updated Successfully");</script>';  


}
	$qrytransv="select * from user where level='admin' and company='".$_SESSION['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv); 
	  
	  $qry_wlcm="select * from user_lead where company='".$_SESSION['company']."'";
      $rs_wlcm = mysql_query($qry_wlcm, $db) or die (mysql_error($db));
      $row_wlcm = mysql_fetch_assoc($rs_wlcm);
	 ?>
<html lang="en">
  <head>
    <?php include_once('head.php'); ?>
	<style>
	.control-label{
	text-align:left;
	float:left;
	}
	</style>
	
  </head>
  <body>
  <div id="main">
    <?php include_once('header.php'); ?>
	<?php include_once('menu.php'); ?>
	<?php include_once('submenu.php'); ?>
	
	<div id="page-content-wrapper">
	

        <div class="container">
		<div style="margin-bottom:20px;">


</div>
        <div class="row centered-form">
        <center>
		<div class="col-xs-12 col-sm-12 col-md-12">
        	<div class="panel panel-default">
        		<div class="panel-heading" style="background-image: url(../images/panel.jpg);">
			    		<h3 class="panel-title" style="text-align:left; color:white;"><b>Lead Manager >> Setting </b></h3>
			 			</div>
			 			<div class="panel-body">
			    		<form role="form" method="post" action="settings.php" enctype="multipart/form-data">
									<input type="hidden" name="cid" id="cid" class="form-control input-sm" value="<?php echo $rowre['sno'] ?>">									
									<div class="row">
										<div class="form-group col-xs-10 col-sm-10 col-md-10 col-md-offset-1" style="background-color:#de3c41;">
			    						<b style="float:left; color:white;">Email & Mobile Alert Settings:</b>
										</div>
									</div>
									
									<div class="row">
										<?php 
										
										if($row_wlcm['wlcm_note_activate']=='Yes')
										{
										$act_wlcm = 'checked';
										$dact_wlcm = '';
										}
										else
										{
										$act_wlcm = '';
										$dact_wlcm = 'checked';
										}
										
										
																						
											if($rowre['lead_email']=='Deactivate')
										{
										$act_e = '';
										$dact_e = 'checked';
										}
										else
										{
										$act_e = 'checked';
										$dact_e = '';
										}
										
										if($rowre['lead_sms']=='Deactivate')
										{
										$act_s = '';
										$dact_s = 'checked';
										}
										else
										{
										$act_s = 'checked';
										$dact_s = '';
										}
										
											if($rowre['lead_email_alert']!='Yes')
											{
											$disabled_e = 'disabled';
											$act_e = '';
										    $dact_e = '';
											}
											else{ $disabled_e = ''; }
											
											if($rowre['lead_sms_alert']!='Yes')
											{
											$disabled_s = 'disabled';
											$act_s = '';
										    $dact_s = '';
											}
											else{ $disabled_s = ''; }
											?>
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Email Alert Setting:</label>
										</div>
			    						<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="radio" name="lead_email" id="lead_email" value="Activate" <?php echo $act_e; echo $disabled_e; ?>><span style="font-family:verdana; font-size:12px;">Activate</span> &nbsp;&nbsp;&nbsp;
<input type="radio" name="lead_email" id="lead_email" value="Deactivate" <?php echo $dact_e; echo $disabled_e; ?>><span style="font-family:verdana; font-size:12px;">Deactivate</span>
										</div>
									
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Mobile alert Setting:</label>
										</div>
									
			    						<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="radio" name="lead_sms" id="lead_sms" value="Activate" <?php echo $act_s; echo $disabled_s; ?>><span style="font-family:verdana; font-size:12px;">Activate</span> &nbsp;&nbsp;&nbsp;
<input type="radio" name="lead_sms" id="lead_sms" value="Deactivate" <?php echo $dact_s; echo $disabled_s; ?>><span style="font-family:verdana; font-size:12px;">Deactivate</span>
										</div>	
									</div>
									
									<div class="row">
																			
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Email Alert Sender:</label>
										</div>
			    						<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="text" name="ivr_email" id="ivr_email" class="form-control input-sm" placeholder="Ex-sales@yourcompany.com" value="<?php echo $rowre['ivr_email'] ?>">
										</div>
									
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Mobile alert Sender:</label>
										</div>
									
			    						<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="text" name="ivr_sndr" id="ivr_sndr" class="form-control input-sm" placeholder="Ex-MDLUSM" maxlength="6" pattern=".{6,6}" value="<?php echo $rowre['ivr_sndr'] ?>">
										</div>	
									</div>
									
									<div class="row">
									<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Welcome Note Email</label>
										</div>
			    						<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="radio" name="wlcm_note" id="wlcm_note" value="Yes" <?php echo $act_wlcm; ?>><span style="font-family:verdana; font-size:12px;">Activate</span> &nbsp;&nbsp;&nbsp;
<input type="radio" name="wlcm_note" id="wlcm_note" value="No" <?php echo $dact_wlcm; ?>><span style="font-family:verdana; font-size:12px;">Deactivate</span>
										</div>
									</div>
									
									
									
									<?php 
										if($row_wlcm['receive_email_alert']=='Activate')
										{
										$receive_act_e = 'checked';
										$receive_dact_e = '';
										}
										else
										{
										$receive_act_e = '';
										$receive_dact_e = 'checked';
										}
											if($row_wlcm['receive_email']!='Yes')
											{
											$receive_disabled_e = 'disabled';
											$receive_act_e = '';
										    $receive_dact_e = '';
											}
											else{ $receive_disabled_e = ''; }
											
										
											?>
									
									<div class="row">
										<div class="form-group col-xs-10 col-sm-10 col-md-10 col-md-offset-1" style="background-color:#0095c7;">
			    						<b style="float:left; color:white;">Company Email Alert Receive Settings:</b>
										</div>
									</div>
									
									<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label">Receive Email Alert</label>
										</div>
			    						<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="radio" name="receive_email_alert" id="receive_email_alert" value="Activate" <?php echo $receive_act_e; echo $receive_disabled_e; ?>><span style="font-family:verdana; font-size:12px;">Activate</span> &nbsp;&nbsp;&nbsp;
<input type="radio" name="receive_email_alert" id="receive_email_alert" value="Deactivate" <?php echo $receive_dact_e; echo $receive_disabled_e; ?>><span style="font-family:verdana; font-size:12px;">Deactivate</span>
										</div>
										
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label">Email for Receiving</label>
										</div>
			    						<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="text" name="email_id_receive" id="email_id_receive" class="form-control input-sm" placeholder="Ex-name@yourcompany.com" value="<?php echo $row_wlcm['email_id_receive'] ?>">
										</div>
									
									
									<div class="row">
										<div class="form-group col-xs-10 col-sm-10 col-md-10 col-md-offset-1" style="background-color:skyblue;">
			    						<b style="float:left; color:white;">Enter Quotation Details(Applicable for Lead Manager):</b>
										</div>
									</div>
									
									<div class="row">
										<div class="col-xs-3 col-sm-3 col-md-3 col-md-offset-1">
										<label class="control-label"> Missed Call Activation Code:</label>
										</div>
										<div class="form-group col-xs-5 col-sm-5 col-md-5">
										<input type="text" name="ivrid" id="ivrid" readonly="true" class="form-control input-sm" value="<?php echo $rowre['ivrid'] ?>">
										</div>
									
									</div>
									
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Quotation Note:</label>
										</div>
										<div class="form-group col-xs-6 col-sm-6 col-md-6">
										<textarea name="quo_note" id="quo_note" class="form-control input-sm"><?php echo $rowre['quo_note'] ?></textarea>
										</div>
									
									</div>
							
							<div class="form-group col-xs-2 col-sm-2 col-md-2 col-md-offset-3">			    			
			    			<input type="submit" name="cancel" value="Cancel" class="btn btn-primary btn-block">
							</div>
							
							<div class="form-group col-xs-2 col-sm-2 col-md-2">			    			
			    			<input type="reset" name="reset" value="Reset" class="btn btn-primary btn-block">
							</div>
						
			    			<div class="form-group col-xs-2 col-sm-2 col-md-2">			    			
			    			<input type="submit" name="submit" value="Update" class="btn btn-primary btn-block">
							</div>
							
							<div class="form-group col-xs-12 col-sm-12 col-md-12 col-md-offset-1">
			    						<b style="float:left;">Note-  Mobile sender has to be approved before activating mobile alerts by sending request from "email support" from the main dashboard.</b>
			    					</div>
			    		</form>
			    	</div>
	    		</div>
    		</div>
			</center>
    	</div>
		
    </div>
      </div>
    <?php include_once('footer.php'); ?>
	</div>
  </body>
</html>
<?php
}
	 ?>



