<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
 visited($_SERVER['REMOTE_ADDR'], 'Visited:Partner/Edit Profile Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
	 
		  
	  if (isset($_POST['cancel']))
         {
			echo"<script>window.location='index.php'</script>"; 
		 }
	  
	 if (isset($_POST['submit']))
         {
	

$query="update user set name='".mysql_real_escape_string($_POST['name'])."',password='".mysql_real_escape_string($_POST['password'])."', address='".mysql_real_escape_string($_POST['address'])."', mobile='".mysql_real_escape_string($_POST['mobile'])."', email='".mysql_real_escape_string($_POST['email'])."' where userid='".$_COOKIE['user_id']."' and company='".$_COOKIE['company']."'";
$rstran = mysql_query($query, $db) or die (mysql_error($db));

 visited($_SERVER['REMOTE_ADDR'], 'Visited:Partner/Edit Profile/Profile Updated', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

    print'<script>alert ("Your Profile Updated Successfully");</script>';  


}
	$qrytransv="select * from user where userid='".$_COOKIE['user_id']."' and company='".$_COOKIE['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv); 
	 ?>
<html lang="en">
  <head>
    <?php include_once('head.php'); ?>
	
	 <script>
function checkInvoice(str,elementid) {
	str = encodeURIComponent(str);
    if (str == "") {
        document.getElementById(elementid).innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("psw_rspns").value = xmlhttp.responseText;
				validpsw();
            }
        }
        xmlhttp.open("GET","password_check.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>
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
			    		<h3 class="panel-title" style="text-align:left; color:white;"><b>Company Profile >> Update </b></h3>
			 			</div>
			 			<div class="panel-body">
			    		<form role="form" method="post" action="edit_profile.php" enctype="multipart/form-data">
									<div class="row">
									
									</div>
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Name:</label>
										</div>
									
			    						<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="text" name="name" id="name" class="form-control input-sm" value="<?php echo $rowre['name'] ?>">
										</div>
									
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label" style="text-align:left;">Company:</label>
										</div>
										<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="hidden" name="cid" id="cid" class="form-control input-sm" readonly="true" value="<?php echo $rowre['sno'] ?>">
										<input type="text" name="company" id="company" class="form-control input-sm" value="<?php echo $rowre['company'] ?>">
										</div>
									
									</div>
									
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label" style="text-align:left; float:left;"> Partner ID:</label>
										</div>
										<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="text" name="userid" id="userid" class="form-control input-sm" readonly="true" value="<?php echo $rowre['userid'] ?>">
										</div>
									
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Password:</label>
										</div>
										<div class="form-group col-xs-3 col-sm-3 col-md-3">
											<div class="row">
											  <div style="width:44%; float:left;">
												<input type="password" style="font-size:14px;" name="password" id="password" class="form-control input-sm" value="<?php echo $rowre['password'] ?>" readonly />
											  </div>
											  <div style="width:54%; float:right;">
												<input type="button" name="chang_psw" value="Change Password" style="color:white; font-size:12px; font-weight:bold;" data-toggle="modal" data-target="#myModal" class="btn btn-success btn-block">
											  </div>
											</div>
										</div>
										
																		
									</div>
									
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Contact No:</label>
										</div>
									
			    						<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="text" name="mobile" id="mobile" class="form-control input-sm" value="<?php echo $rowre['mobile'] ?>">
								    	</div>
										
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Email:</label>
										</div>
									
			    						<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="email" name="email" id="email" class="form-control input-sm" value="<?php echo $rowre['email'] ?>">
										</div>
									</div>
									
									
									<div class="row">
										
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Address:</label>
										</div>
										<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<textarea name="address" id="address" class="form-control input-sm"><?php echo $rowre['address'] ?></textarea>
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
	
	
   <!------------------------------------------------------------------------Start : Change Password Modal -->	
  <div style="background-color:rgba(0, 0, 0, 0.25); " class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog"  style="max-width:350px !important;">
    
      <!-- Modal content-->
      <div class="modal-content"  >
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title" style="color:chocolate; font-weight:bold;" >Change Your Password</h4>
        </div>
        <div class="modal-body" style="color:grey;font-weight:bold;">
					<!------------------ Start :Change Passsword Form -------style="position:absolute;z-index:-15"------->
				<form action="" name="changePassword" id="changePassword" method="post"   >
					<div class="form-group" style="max-width:300px;max-height:60px; margin-bottom:0px !importatnt;" style="position:relative;">
						<label for="password" class="control-label">Current Password:</label><br />
						<input type="password" style="font-weight:normal;font-size:12px;" class="form-control" id="old_psw" placeholder="Type Your Current Password Here." onkeyup="checkInvoice(this.value,'old_psw');validpsw();"  autocomplete="off"  />
						<span style="color:green; position:absolute; font-size:10px; margin-top:5px;" id="oldPsw"></span>
						<input type="text" style="width:100%; height:0px; border:0px; padding:0px; margin-top:-5px;opacity:0;z-index:-5;" name="psw_rspns" id="psw_rspns" title="Old Password does not match." required> <br />
					</div>
					<div class="form-group" style="max-width:300px;max-height:60px;margin-bottom:0px !importatnt;">
						<label for="password" class="control-label">New Password:</label><br />
						<input type="password" style="font-weight:normal;font-size:12px;"  class="form-control"  onKeyUp="newPsw();" name="new_psw" id="new_psw" placeholder="Type Your New Passsword Here." autocomplete="off" value="" / >
						<span style="color:green; position:absolute; font-size:10px; margin-top:5px;" id="newPsw"></span>
						<input type="text" style="width:100%; height:0px; border:0px; padding:0px; margin-top:-5px;opacity:0;z-index:-5;" name="newPsw_rspns" id="newPsw_rspns" title="New Password must be atleast 8 characters." required> <br />				
					</div>
					<div class="form-group" style="max-width:300px;max-height:60px;margin-bottom:0px !importatnt;">
						<label for="password" class="control-label">Confirm New Password:</label><br />
						<input type="password" style="font-weight:normal;font-size:12px;" class="form-control" name="renew_psw"  id="renew_psw" onkeyUp="renewPsw();btnEnable();" placeholder="type Your confirm Passsword Here."  autocomplete="off"  / >
						<span style="color:green; position:absolute; font-size:10px; margin-top:5px;" id="renewPsw"></span>
						<input type="text" style="width:100%; height:0px; border:0px; padding:0px; margin-top:-5px;opacity:0;z-index:-5;" name="renewPsw_rspns" id="renewPsw_rspns" title="Confirm Password does not match." required> <br />				
					</div>
					<?php 
					if(isset($_POST['change_psw']))
					{
						//echo "<script>$('form#changePassword').submit(function (evt) {   evt.preventDefault();  window.history.back();});</script>"; 
					
					}
					
					?>
					<script>
					
					
					var error_psw = false;
					function  validpsw()
					{
						var x = $("#psw_rspns").val();
						var val1 = $("#old_psw").val();
						if(parseInt(x) == 1){
						//alert("Helo");
							$("span#oldPsw").css("color","blue");
							$("span#oldPsw").text("Success : Current Password is right. Good ! ");
							error_psw = true;
						}
						else if(val1 == "" ){
							$("span#oldPsw").css("color","red");
							$("span#oldPsw").text("Error : Current Password can't be empty. !!");
							error_psw = false;
						}
						else{
							$("span#oldPsw").css("color","red");
							$("span#oldPsw").text("Error : Current Password does not match. !!");
							error_psw = false;
						}
					}
					function  newPsw()							// ---- VALIDATION FOR NEW PASSWORD
					{
						var y = $("#new_psw").val();
						if( y.length > 4 ){
						//alert("Helo");
							$("span#newPsw").css("color","blue");
							$("span#newPsw").text("Success : New Password is right. Good !");
							$("input#newPsw_rspns").val("1") ;
							error_psw = true;
						}
						else if(y == "" ){
							$("span#newPsw").css("color","red");
							$("span#newPsw").text("Error : New Password can't be empty. !!");
							$("input#newPsw_rspns").val("") ;
							error_psw = false;
						}
						else{
							$("span#newPsw").css("color","red");
							$("span#newPsw").text("Error : New Password must be atleast 8 characters !!");
							$("input#newPsw_rspns").val("") ;
							error_psw = false;
						}
					}
					function  renewPsw()							// ---- VALIDATION FOR RENEW PASSWORD
					{
						var z = $("#renew_psw").val();
						var n = $("#new_psw").val();
						if(z == n){
						//alert("Helo");
							$("span#renewPsw").css("color","blue");
							$("span#renewPsw").text("Success : Confirm Password is right. Good ! ");
							$("input#renewPsw_rspns").val("1") ;
							error_psw = true;   // ENABLING BUTTON
							
						}
						else if(z == "" ){
							$("span#renewPsw").css("color","red");
							$("span#renewPsw").text("Error : Confirm Password can't be empty. !!");
							$("input#renewPsw_rspns").val("") ;
							error_psw = false;
						}
						else {
							$("span#renewPsw").css("color","red");
							$("span#renewPsw").text("Error : Confirm Password does not match.");
							$("input#renewPsw_rspns").val("") ;
							error_psw = false;
							
						}
					}
					
					function btnEnable(){
						if( error_psw == false)
						{
							 $('input#change_pswBtn[type="submit"]').attr('disabled','disabled');
						}
						else{
							$('input#change_pswBtn[type="submit"]').removeAttr('disabled');
						}
					}
					
				
					
					</script>
					<?php 
					if(isset($_POST['change_pswBtn']))
					{
						
						/********************************
						* BEGIN Comapny info update
						********************************/
						$qry_com="update user set `password` ='".$_POST['new_psw']."' WHERE userid='".$_SESSION['user_id']."' and company_id='".$_SESSION['company_id']."' ";
						$rs_user = mysql_query($qry_com, $db);
						$qry_com="update partners set `password` ='".$_POST['new_psw']."' WHERE company='".$_SESSION['company']."' ";
						$rs_user = mysql_query($qry_com, $db);
						 $hour = time() + 3600; 
						$pass = Md5($_POST['new_psw']); 
						 setcookie('id_lock', $pass, $hour); 
						 $_SESSION['id_lock']=$pass;
						echo $rs_user;
						if(isset($rs_user)){echo "<script>alert('New Password has been set successfully !!');window.location='edit_profile.php';</script>";}
						else{echo "<script>alert('Something is really wrong here !!');window.location='edit_profile.php';</script>";}
						/********************************
						* END Comapny info update
						********************************/
					
					}


					?>
					<!------------------ End :  Change Passsword Form -------------->
        </div>
		<div class="modal-footer">
					<input type="submit" name="change_pswBtn" id="change_pswBtn" class="btn btn-primary" disabled="disabled" value="Change Password" />
				</form>
          <button type="button" class="btn btn-success" data-dismiss="modal">Cancel</button>
        </div>
      </div>
      
    </div>
  </div>	
						
<!------------------------------------------------------------------------end : Change Password Modal -->			
	
  </body>
</html>
<?php
}
	 ?>



