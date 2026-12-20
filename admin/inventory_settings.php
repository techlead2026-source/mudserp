 
<?php
include_once('chklogin.php');
     if ($val==1)
     {
     visited($_SERVER['REMOTE_ADDR'], 'Visited:Setting Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
	  	  
 
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
     
     if (isset($_POST['cancel']))
         {
	echo"<script>window.location='index.php'</script>"; 
	}
	  
	 if (isset($_POST['submit']))
         {
	
$target_dir = $_SERVER['DOCUMENT_ROOT']."/admin/inventory/images/";
$file_name = basename($_FILES["logo"]["name"]);
$target_file = $target_dir . basename($_FILES["logo"]["name"]);
$target_file1 = $target_dir ."logo".$_SESSION['company_id'].".jpg";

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

$queryck="select * from inventory_setting where company_id='".$_SESSION['company_id']."'";
$rstrans = mysql_query($queryck);
$num= mysql_num_rows($rstrans);
if ($num==0)
{
    if($target_file1!='')
    {
        $logo = $target_file1;
    }
    else{
        $logo='';
    }
//$logo=$_SERVER['DOCUMENT_ROOT']."/admin/inventory/images/".$_SESSION['company_id'].".jpg";
 $query1="insert into inventory_setting (email_alert_user,emailer_name,sms_alert_user,sms_receiver,userid,logo,company_id, vehicle_entry) 
	values ('".$_POST['support_email']."','".$_POST['emailer_name']."','".$_POST['support_sms']."','".$_POST['sms_receiver']."','".mysql_real_escape_string($_SESSION['user_id'])."','".$logo."','".$_SESSION['company_id']."', '".$_POST['vehicle_entry']."')";
mysql_query($query1);
}
else
{
$query1="update inventory_setting set emailer_name='".$_POST['emailer_name']."',email_alert_user='".$_POST['support_email']."',sms_receiver='".$_POST['sms_receiver']."', sms_alert_user='".$_POST['support_sms']."', vehicle_entry='".$_POST['vehicle_entry']."' where company_id='".$_SESSION['company_id']."' limit 1";
mysql_query($query1);
}
print'<script>alert ("Your Support Manager Settings Updated Successfully");</script>';  
}
$qry_info="select * from inventory_setting where company_id='".$_SESSION['company_id']."' limit 1";
$rs_info = mysql_query($qry_info, $db) or die (mysql_error($db));
$row_info = mysql_fetch_assoc($rs_info);
$row_num = mysql_num_rows($rs_info);
?>
 
  
  <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
         <!--   <li><a href="index.php">Inventory</a></li>  -->
            <li class="active"><a>Settings-Inventory & SCM</a></li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Settings-Inventory & SCM</h1>
        </section>
  <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                <?php 
                if($_SESSION['product_type']=='SCM'){  
                ?>
                <li class="active">
                      <a href="inventory_settings.php?p=1">Inventory & SCM</a>
                </li>
                <?php } else { ?>
                   <li class="">
                      <a href="lead_settings.php">Marketing & Sales</a>
                  </li>
                  <li class="">
                      <a href="accounts_settings.php?p=1">Accounting & Finance</a>
                  </li>
                <?php } ?>
                <?php 
                if($_SESSION['product_type']=='ERP'){  
                ?>
                 <li class="">
                      <a href="service_settings.php?p=1">Service Desk</a>
                  </li>
                      
                <li class="active">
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
                  <i class="fa fa-gears"></i>Settings-Inventory & SCM</div>
              </div>
  
  
			 		<div class="portlet-body form">
			    		<form role="form" method="post" action="inventory_settings.php" enctype="multipart/form-data">
					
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
										<label class="control-label">Designated  Email ID for receiving Order Update alert:</label>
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
                                                <label class="control-label"> Designated Mobile no. for receiving Order Request alert:</label>
                                            </div>
                                            <div class="form-group col-xs-3 col-sm-3 col-md-3">
                                                <input type="number" max="9999999999" min="1000000000"  name="sms_receiver" class="form-control input-sm" value="<?php echo $row_info['sms_receiver'] ?>">
                                            </div>
                                             
                                        </div>
          <div class="row">

            <div class="col-xs-2 col-md-offset-1">
                  <label class="control-label"> Vehicle Entry at Multiple Location in a Day:</label>
              </div>
              <div class="form-group col-xs-3 col-sm-3 col-md-3">
                  <label>
                  <input <?php if($row_info['vehicle_entry'] == '1'){ echo "checked";} ?> type="radio" name="vehicle_entry" value="1"><span style="font-family:verdana; font-size:12px;"> Yes</span></label> &nbsp;&nbsp;&nbsp;
                  <label>
                  <input <?php if($row_info['vehicle_entry'] == '2'){ echo "checked";} ?> type="radio" name="vehicle_entry" value="2"><span style="font-family:verdana; font-size:12px;"> No</span></label>
              </div>
              <br><br>
          </div>
                                        
                                            
                                        <div class="row">
					<div class="col-xs-5 col-md-offset-1">
                                            <label class="control-label"> Upload Logo:</label></br>
					<input type="file" name="logo" class="form-control input-sm">
					</div>
					 
					</div>
                                            
                                       
					<br />				
					<div class="form-actions left" style="text-align:right;">
							<input type="submit" name="submit" value="Update" class="btn blue no-border-radius">
							<!--<input type="reset" name="reset" value="Reset" class="btn default no-border-radius">-->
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
		<div class="box-body" >
		1.	Note-  Logo image file type must be JPG format.
		
		
		</div>
		</div>
		</div>
		</div>
		<!-- /Important Note about page -->	


    </div>
      </div>
    <?php include_once('footer.php'); ?>
	 
<?php
}
	 ?>









