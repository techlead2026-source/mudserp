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
	
$target_dir = $_SERVER['DOCUMENT_ROOT']."/support/images/";
$file_name = basename($_FILES["logo"]["name"]);
$target_file = $target_dir . basename($_FILES["logo"]["name"]);
$target_file1 = $target_dir ."logo".$_SESSION['company_id'].".png";

$uploadOk = 1;
$imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
             
if(isset($_FILES['logo']) && !empty($_FILES['logo']['name']))
{
    if($imageFileType != "jpg" && $imageFileType != "png") {
    echo"<script>alert('Sorry, only jpg and png files are allowed.')</script>";
    $uploadOk = 0;
}

if ($uploadOk == 0) {
    echo"<script>alert('your logo is not uploaded');</script>";

} 

else {  
 
move_uploaded_file($_FILES["logo"]["tmp_name"], $target_file1);
 }
 
}

$queryck="select * from user_support where company_id='".$_SESSION['company_id']."'";
$rstrans = mysql_query($queryck);
$num= mysql_num_rows($rstrans);
if ($num==0)
{
$logo=$_SERVER['DOCUMENT_ROOT']."/support/images/".$_SESSION['company_id'].".jpg";
$query1="insert into user_support (email_alert_user,emailer_name,sms_alert_user,sms_receiver,userid,url,logo,company_id) 
	values ('".$_POST['support_email']."','".$_POST['emailer_name']."','".$_POST['support_sms']."','".$_POST['sms_receiver']."','".mysql_real_escape_string($_SESSION['user_id'])."','".$_POST['url']."','".$logo."','".$_SESSION['company_id']."')";
mysql_query($query1);
}
else
{
$query1="update user_support set url='".mysql_real_escape_string($_POST['url'])."',emailer_name='".$_POST['emailer_name']."',email_alert_user='".$_POST['support_email']."',sms_receiver='".$_POST['sms_receiver']."',sms_alert_user='".$_POST['support_sms']."' where company_id='".$_SESSION['company_id']."' limit 1";
mysql_query($query1);
}
print'<script>alert ("Your Support Manager Settings Updated Successfully");</script>';  
}
$qry_info="select * from user_support where company_id='".$_SESSION['company_id']."' limit 1";
$rs_info = mysql_query($qry_info, $db) or die (mysql_error($db));
$row_info = mysql_fetch_assoc($rs_info);
$row_num = mysql_num_rows($rs_info);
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
			    		<h3 class="panel-title" style="text-align:left; color:white;"><b>Support Manager >> Settings </b></h3>
			 			</div>
			 		<div class="panel-body">
			    		<form role="form" method="post" action="settings.php" enctype="multipart/form-data">
					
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
                                            
                                        <div class="row">
                                        <div class="col-xs-2 col-md-offset-1">
										<label class="control-label"> Email Alert Setting:</label>
										</div>
			    						<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="radio" name="support_email" value="1" <?php echo $act_e; echo $disabled_e; ?>><span style="font-family:verdana; font-size:12px;">Activate</span> &nbsp;&nbsp;&nbsp;
<input type="radio" name="support_email" value="0" <?php echo $dact_e; echo $disabled_e; ?>><span style="font-family:verdana; font-size:12px;">Deactivate</span>
										</div>
                                            
                                        <div class="col-xs-2">
										<label class="control-label"> Email Sender Name:</label>
										</div>
			    						<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="text" name="emailer_name" class="form-control input-sm" placeholder="Ex: Support Team" value="<?php echo $row_info['emailer_name'] ?>">
										</div>
                                        </div>
                                            
                                        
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
                                        
                                        if($row_num==0)
                                        {
                                            $disabled_s = '';
                                        }
                                        ?>
                                      
                                            <div class="row">
                                        <div class="col-xs-2 col-md-offset-1">
										<label class="control-label"> SMS Alert Setting:</label>
										</div>
			    						<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="radio" name="support_sms" value="1" <?php echo $act_s; echo $disabled_s; ?>><span style="font-family:verdana; font-size:12px;">Activate</span> &nbsp;&nbsp;&nbsp;
<input type="radio" name="support_sms" value="0" <?php echo $dact_s; echo $disabled_s; ?>><span style="font-family:verdana; font-size:12px;">Deactivate</span>
										</div>
                                            
                                        <div class="col-xs-2">
										<label class="control-label"> Mobile no. for receive alert:</label>
										</div>
			    						<div class="form-group col-xs-3 col-sm-3 col-md-3">
                                                                            <input type="number" max="9999999999" min="1000000000"  name="sms_receiver" class="form-control input-sm" value="<?php echo $row_info['sms_receiver'] ?>">
										</div>
                                        </div>
                                        
                                            
                                        <div class="row">
					<div class="col-xs-5 col-md-offset-1">
                                            <label class="control-label"> Upload Logo:</label></br>
					<input type="file" name="logo" class="form-control input-sm">
					</div>
									
					<div class="col-xs-5">
					<label class="control-label"> Your Support Panel URL:</label>
                                        <input type="text" name="url" class="form-control input-sm" value="<?php echo $row_info['url'] ?>">
					</div>
					</div>
                                            
                                       
					<br />				
					<div class="row">				
					<div class="form-group col-xs-2 col-sm-2 col-md-2 col-md-offset-3">                                                       <input type="submit" name="cancel" value="Cancel" class="btn btn-primary btn-block">
					</div>
							
					<div class="form-group col-xs-2 col-sm-2 col-md-2">                                                                        <input type="reset" name="reset" value="Reset" class="btn btn-primary btn-block">
					</div>
						
			    		<div class="form-group col-xs-2 col-sm-2 col-md-2">                                                                       <input type="submit" name="submit" value="Update" class="btn btn-primary btn-block">                                        </div>
					</div>		
					<div class="form-group col-xs-12 col-sm-12 col-md-12 col-md-offset-1">
			    		<b style="float:left;">Note-  Logo image file type must be JPG format.</b>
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





