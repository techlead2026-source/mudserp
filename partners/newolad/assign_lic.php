<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
$myqry = "select * from user where r_type='".$_COOKIE['user_id']."'";
		$rs = mysql_query($myqry,$db);
		$userid = '';
		while($row = mysql_fetch_array($rs))
		{
		$userid .= '<option>'.$row['userid'].'</option>';
		}
		
		if(isset($_POST['submit']))
		{
			$qry_prt = "select * from partners where partner_id='".$_COOKIE['user_id']."' limit 1";
			$rsqry_prt = mysql_query($qry_prt,$db) or die(mysql_error($db));
			while($row_prt=mysql_fetch_array($rsqry_prt))
			{
			$licence_no = $row_prt['licence_no'];
			$used_lic = $row_prt['used_lic'];
			}
			
			if($licence_no > 0)
			{
			
			
			if($_POST['manager']=='Account')
			{
			$type = 'account';
			}
			elseif($_POST['manager']=='Lead')
			{
			$type = 'lead';
			}
			elseif($_POST['manager']=='Support')
			{
			$type = 'support';
			}
			elseif($_POST['manager']=='HR')
			{
			$type = 'hr';
			}
			elseif($_POST['manager']=='Task')
			{
			$type = 'work';
			}
			
			$qry_check = "select $type from user where userid='".$_POST['userid']."'";
			$rs_check = mysql_query($qry_check,$db);
			while($row_chk = mysql_fetch_array($rs_check))
			{
				$rowcheck = $row_chk["$type"];
			}
			
			if($rowcheck!='yes')
			{
			$upqry = "update partners set used_lic=".$used_lic."+".$_POST['duration'].", licence_no=".$licence_no."-".$_POST['duration']." where partner_id='".$_COOKIE['user_id']."'";
			$rsupqry = mysql_query($upqry,$db) or die(mysql_error($db));
			
			$qry = "update user set $type='yes' where userid='".$_POST['userid']."'";
			$rsqry = mysql_query($qry,$db) or die(mysql_error($db));
			
			echo '<script>alert("Licence assigned successfully");</script>';
			}
			else {
				echo '<script>alert("This licence already assigned to this user.");</script>';
			}
			
			
			}
			else {
				echo '<script>alert("Sorry, You do not have more licence to assign.");</script>';
			}
			
			
		} 
	 ?>
<html lang="en">
  <head>
    <?php include_once('head.php'); ?>
	<style>
	.form-group {
	text-align: left;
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
		
		<div class="container" style="padding-left:0px;">

<div class="col-xs-8 col-sm-8 col-md-8" style="color:#DF7401; padding:0px;">
<a href="list_company.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>List Company</b></span></a>&nbsp;&nbsp
<a href="add_company.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>Add Company </b></span></a>
<a href="view_lic.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>View Licence </b></span></a>
<a href="assign_lic.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none; padding:8px; border-top-right-radius:5px; border-top-left-radius:5px; background-color:#e1e8f0;"><span style="font-family:verdana; font-size:14px;"><b>Assign Licence </b></span></a>
</div>

</div>
		
        <div class="row centered-form">
		<div class="row centered-form" style="background-color:#e1e8f0; margin-bottom:15px; padding-top:20px; min-height:60px;">
		</div>
        <center>
        <div class="col-xs-6 col-sm-6 col-md-6 col-md-offset-3">
        	<div class="panel panel-default">
        		<div class="panel-heading" style="background-image: url(../images/panel.jpg);">
			    		<h3 class="panel-title" style="text-align:left; color:white;">Assign New Licence</h3>
			 			</div>
			 			<div class="panel-body">
			    		<form role="form" method="post" action="assign_lic.php?p=1">
			    			
			    					<div class="form-group col-xs-10 col-sm-10 col-md-10 col-md-offset-1">
									<label>Select User ID</label>
									<select name="userid" class="form-control input-sm" required>
									<option value="">Select User ID</option>
									<?php echo $userid; ?>
									</select>
			    					</div>
									
									<div class="form-group col-xs-10 col-sm-10 col-md-10 col-md-offset-1">
									<label>Select USM Manager</label>
			    					<select name="manager" class="form-control input-sm" required>
									<option value="">Select USM Manager</option>
									<option>Account</option>
									<option>Lead</option>
									<option>Support</option>
									<option>HR</option>
									<option>Task</option>
									</select>
			    					</div>
									 <div class="form-group col-xs-10 col-sm-10 col-md-10 col-md-offset-1">
									 <label>Validate For</label>
			    					<select name="duration" class="form-control input-sm" required>
									<option value="">Validate For</option>
									<option value="1">One Year</option>
									<option value="2">Two Years</option>
									<option value="3">Three Years</option>
									<option value="4">Four Years</option>
									<option value="5">Five Years</option>
									</select>
			    					</div> 
									
									
								<div class="form-group col-xs-4 col-sm-4 col-md-4 col-md-offset-2">
			    			<input type="reset" name="reset" value="Reset" class="btn btn-primary btn-block">
							</div>	
								<div class="form-group col-xs-4 col-sm-4 col-md-4">
			    			<input type="submit" name="submit" value="Assign Licence" class="btn btn-primary btn-block">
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