<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		 
		 $query_prt="select * from partners";
		 $rs_prt = mysql_query($query_prt, $db) or die (mysql_error($db));
		 $ref = '';
		 while($row_prt = mysql_fetch_array($rs_prt))
		 {
		 $ref .= '<option>'.$row_prt['partner_id'].'</option>';
		 }
	 
/*	
	function sendsms($number,$msg)
{
$domain="smsby2.in";//set your domain here
$username="mdlusm";//set your username here
$password="***REDACTED***";//set your password here
$route="T";//set your route here
$sender="MDLUSM";//set your sender id here
$url="http://$domain/sendsms.php?username=$username&password=$password&sender=$sender&mobile=".urlencode($number)."&message=".urlencode($msg)."&route=$route";
$aa=file_get_contents($url);
}
*/	 
	if (isset($_POST['cmpnysubmit']))
	{
		$query1="insert into lic_trans (partner_id,lic_cre,price,date) 
			values ('".mysql_real_escape_string($_POST['p_id'])."','".mysql_real_escape_string($_POST['clic_no'])."','".mysql_real_escape_string($_POST['price'])."' ,'".mysql_real_escape_string($_POST['s_date'])."')";
		$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

		$query2="update partners set licence_no=licence_no+'".mysql_real_escape_string($_POST['clic_no'])."' where partner_id='".mysql_real_escape_string($_POST['p_id'])."'";
		$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));

		if($rstrans && $rstrans2)
		{				
			print'<script>alert ("Company Licence added successfully");</script>';  			 
		}
		else
		{
			print'<script>alert("Please try again");</script>';   
		}
		 

	}
	if (isset($_POST['usersubmit']))
	{
		$query1="insert into lic_trans (partner_id,user_cre,price,date) 
			values ('".mysql_real_escape_string($_POST['p_id'])."','".mysql_real_escape_string($_POST['ulic_no'])."','".mysql_real_escape_string($_POST['price'])."' ,'".mysql_real_escape_string($_POST['e_date'])."')";
		$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

		$query2="update partners set user_no=user_no+'".mysql_real_escape_string($_POST['ulic_no'])."' where partner_id='".mysql_real_escape_string($_POST['p_id'])."'";
		$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));

		if($rstrans && $rstrans2)
		{				
			print'<script>alert ("User Licence added successfully");</script>';  			 
		}
		else
		{
			print'<script>alert("Please try again");</script>';   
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
	.ui-datepicker
	{
		position: absolute;
		top: 253.6px !important;
		left: 416.917px;
		z-index: 1;
		display: block;
		padding:0px !important; 
		border:0px !important; 
		background:#DDDfFC !important; 
	}
	</style>
  
  </head>
  <body>
    <?php include_once('header.php'); ?>
	<?php include_once('menu.php'); ?>
	<?php include_once('submenu.php'); ?>
	
	<div id="page-content-wrapper">
	
	

        <div class="container">
		
		
        <div class="row centered-form">
        <center>
			<!-- ====================== Company License ============================ -->
            <div class="col-xs-6 col-sm-6 col-md-6">
        	    <div class="panel panel-default">
        		    <div class="panel-heading">
			    		<h3 class="panel-title">Company Licence </h3>
			 		</div>
			 		<div class="panel-body">
			    		<form role="form" method="post" action="add_licence.php?p=1">
							<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
							<label>Select Partner ID</label>
							 <select name="p_id" id="p_id" class="form-control input-sm" required><option value="">Select Partner ID</option><?php echo $ref; ?></select>
							</div> 
							
							<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
							<label>No. of Licence</label>
								<input type="number" name="clic_no" min='0' id="clic_no" class="form-control input-sm" placeholder="No. of Licence" required>
							</div>
							
							<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
							<label>Total Price</label>
								<input type="number" name="price" id="cprice" class="form-control input-sm" placeholder="Total Price" required>
							</div>
							
							<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
							<label>Select Date</label>
								<input type="text" name="s_date" id="s_date" class="form-control input-sm" placeholder="Select Date" required>
							</div>
									
							<div class="form-group col-xs-4 col-sm-4 col-md-4 col-md-offset-1 col-offset-7">
								<input type="submit" name="cmpnysubmit" value="Add Licence" class="btn btn-success btn-block">
							</div>
			    		</form>
			    	</div>
	    		</div>
    		</div>
			<!-- ====================== User License ============================ -->
			<div class="col-xs-6 col-sm-6 col-md-6">
        	    <div class="panel panel-default">
        		    <div class="panel-heading">
			    		<h3 class="panel-title">User Licence </h3>
			 		</div>
			 		<div class="panel-body">
			    		<form role="form" method="post" action="add_licence.php?p=1">
							<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
							<label>Select Partner ID</label>
							 <select name="p_id" id="p_id" class="form-control input-sm" required><option value="">Select Partner ID</option><?php echo $ref; ?></select>
							</div> 
							
							<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
							<label>No. of Licence</label>
								<input type="number" name="ulic_no" min='0' id="ulic_no"  class="form-control input-sm" placeholder="No. of Licence" required>
							</div>
							
							<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
							<label>Total Price</label>
								<input type="number" name="price" id="uprice" class="form-control input-sm" placeholder="Total Price" required>
							</div>
							
							<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
							<label>Select Date</label>
								<input type="text" name="e_date" id="e_date" class="form-control input-sm" placeholder="Select Date" required>
							</div>
									
							<div class="form-group col-xs-4 col-sm-4 col-md-4 col-md-offset-1 col-offset-7">
								<input type="submit" name="usersubmit" value="Add Licence" class="btn btn-success btn-block">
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
	<script>
	function calculateprice($type){
		if($type == "user"){
			$unit  = $('#ulic_no').val();
			Total  = $unit * 500 ; if(Total == 0){Total = ""; }
			$("#uprice").val(Total); // sets the total price input to the quantity * price
		}
		if($type == "company"){
			$unit  = $('#clic_no').val();
			Total  = $unit * 5000 ;  if(Total == 0){Total = ""; }
			$("#cprice").val(Total); // sets the total price input to the quantity * price
		}
		   
	}

	</script>
  </body>
</html>
<?php
}
	 ?>

