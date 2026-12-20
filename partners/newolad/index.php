<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		 
	$myqry2 = "select * from partners where partner_id='".$_SESSION['user_id']."'";
	$rs2 = mysql_query($myqry2,$db);
	while($row2 = mysql_fetch_array($rs2))
	{
	$avail_lic2=$row2['licence_no'];
	$used_lic2=$row2['used_lic'];
	$name=$row2['name'];
	$partner_id=$row2['partner_id'];
	$company=$row2['company'];
	$email=$row2['email'];
	$contact=$row2['contact'];
	$cre_date=$row2['cre_date'];
        $password=$row2['password'];
        $heading=$row2['heading'];
        $alert_email=$row2['alert_email'];
	}
	
	$myqry3 = "select sum(lic_cre) as pur_lic from lic_trans where partner_id='".$_SESSION['user_id']."'";
	$rs3 = mysql_query($myqry3,$db);
	while($row3 = mysql_fetch_array($rs3))
	{
		$lic_cre = $row3['pur_lic'];
	}
	
	$myqry4 = "select count(r_type) as reg_user from user where r_type='".$_SESSION['user_id']."'";
	$rs4 = mysql_query($myqry4,$db);
	while($row4 = mysql_fetch_array($rs4))
	{
		$reg_user = $row4['reg_user'];
	}
	
	$myqry5 = "select count(refral) as refral from partners where refral='".$_SESSION['user_id']."'";
	$rs5 = mysql_query($myqry5,$db);
	while($row5 = mysql_fetch_array($rs5))
	{
		$refral = $row5['refral'];
	}
	
		 
?>
<html lang="en">
  <head>
    <?php include_once('head.php'); ?>
	
  </head>
  <body>
  <div id="main"> 
    <?php include_once('header.php'); ?>
	<?php include_once('menu.php'); ?>
	<?php include_once('submenu.php'); ?>
	
	
	<div id="page-content-wrapper">
		<div class="container" style="min-height:470px;">
			 <div class="row centered-form">
		<div class="row centered-form" style="background-color:#e1e8f0; margin-bottom:15px; min-height:50px;">
		<h1 style="text-align:center; font-family:verdana; color:#2ECCFA;">"Hit the iron when it is hot"</h1>
		</div>
        <center>
        <div class="col-xs-6 col-sm-6 col-md-6">
        	<div class="panel panel-default">
        		<div class="panel-heading" style="background-image: url(../images/panel.jpg);">
			    		<h3 class="panel-title" style="text-align:left; color:white;">License Information </h3>
			 			</div>
			 			<div class="panel-body">
							<table class="table table-striped">
								<tr><td>Total Purchase License</td><td><?php echo $lic_cre+0; ?></td></tr>
								<tr><td>Total Available License</td><td><?php echo $avail_lic2; ?></td></tr>
								<tr><td>Total Used License</td><td><?php echo $used_lic2; ?></td></tr>
							</table>
						
						</div>
			</div>
		</div>
		
		<div class="col-xs-6 col-sm-6 col-md-6">
        	<div class="panel panel-default">
        		<div class="panel-heading" style="background-image: url(../images/panel.jpg);">
			    		<h3 class="panel-title" style="text-align:left; color:white;">General Information </h3>
			 			</div>
			 			<div class="panel-body">
							<table class="table table-striped">
								<tr><td>Total Registered Companies</td><td><?php echo $reg_user; ?></td></tr>
								<tr><td>Total Registered Business Partners</td><td><?php echo $refral; ?></td></tr>
								<tr><td>Total Seminar & Training Attended</td><td>--</td></tr>
							</table>
						
						</div>
			</div>
		</div>
		
		<div class="col-xs-12 col-sm-12 col-md-12">
        	<div class="panel panel-default">
        		<div class="panel-heading" style="background-image: url(../images/panel.jpg);">
                            <h3 class="panel-title" style="text-align:left; color:white;">Personal Information</h3>
                                        
			 			</div>
			 			<div class="panel-body">
							<table class="table table-striped">
								<tr><td style="width:25%">Name:</td><td style="width:30%"><?php echo $name; ?></td><td style="width:20%">Partner ID:</td><td style="width:25%"><?php echo $partner_id; ?></td></tr>
								<tr><td>Company Name:</td><td><?php echo $company; ?></td><td>Contact Number:</td><td><?php echo $contact; ?></td></tr>
								<tr><td>Account Creation Date:</td><td><?php echo $cre_date; ?></td><td>Email ID:</td><td><?php echo $email; ?></td></tr>
								
							</table>
						
						</div>
			</div>
		</div>
		</div>
		</div>
	</div>
     
      
  <!-- Modal for edit profile-->   <!--  <a href="" style="float: right; text-decoration: none;" data-toggle="modal" data-target="#myModal"><span class="fa fa-edit"></span>Update Profile</a>
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
        <h4 class="modal-title" id="myModalLabel">Update Your Profile</h4>
      </div>
      <div class="modal-body">
        form code starts 
		
		<div class="panel-body">
                    <form role="form" method="post" action="edit_profile.php?p=1">
			    			
									<div class="row">
			    						<div class="form-group col-xs-5 col-md-offset-1">
									<label>Contact Person Name</label>
									<input type="text" name="name" id="name" value="<?php echo $name; ?>" class="form-control input-sm" placeholder="Contact Person Name" required>
			    					</div>
									
									<div class="form-group col-xs-5 col-sm-5 col-md-5">
									<label>Password</label>
									<input type="password" name="password" id="password" value="<?php echo $password; ?>" class="form-control input-sm" placeholder="Password" required>
			    					</div>
																		
			    					</div>
									
									
									<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
									<label>Contact No</label>
			    					<input type="text" name="contact" id="contact" pattern="[0-9]{10}" maxlength="10" title="Enter 10 digit mobile No." value="<?php echo $contact; ?>" class="form-control input-sm" placeholder="Contact No" required>									
			    					</div>
									
									
									 <div class="form-group col-xs-5 col-sm-5 col-md-5">
									 <label>Email</label>
										<input type="email" name="email" id="mail" value="<?php echo $email; ?>" class="form-control input-sm" placeholder="Email ID" required>
									</div> 
									
								<div class="form-group col-xs-10 col-md-offset-1">
									<label>Main Page Banner Text</label>
			    					<input type="text" name="heading" id="heading" value="<?php echo $heading; ?>" class="form-control input-sm" placeholder="Main Page Banner Text" required>									
			    					</div>	
                        
                        <div class="form-group col-xs-10 col-md-offset-1">
									<label>Email ID For Alerts</label>
			    					<input type="email" name="alert_email" value="<?php echo $alert_email; ?>" class="form-control input-sm" placeholder="Email ID for Alerts" required>									
			    					</div>
									
									
							<div class="row">
							<div class="form-group col-xs-3 col-md-offset-3">			    			
			    			<input type="reset" name="reset" value="Reset" class="btn btn-primary btn-block">
							</div>
									
								<div class="form-group col-xs-3">
			    			<input type="submit" name="submit" value="Submit" class="btn btn-primary btn-block">
							</div>
							</div>
			    		</form>
			    	</div> -->
		
		<!--form code ends
		
				
      </div>
      <div class="modal-footer">
        
      </div>
    </div>
  </div>
</div>
		-->							
<!-- Modal Ends for edit profile-->
      
    <?php include_once('footer.php'); ?>
	</div>
  </body>
</html>
<?php
}

	 ?>