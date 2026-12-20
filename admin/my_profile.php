<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited Update Profile Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 		 
	 $qrytransv="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv);
	  
	  $qrytransv1="select * from user where level='admin' and company='".$_SESSION['company']."'";
      $rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
      $rowre1 = mysql_fetch_assoc($rstransv1);
	  
	   $company_160_logo = $rowre1['company_logo'];
     $leadofy_active = $rowre1['leadofy_active'];
     $leadofy_api_key = $rowre1['leadofy_api_key'];
	  
	  if (isset($_POST['cancel']))
         {
			echo"<script>window.location='index.php'</script>"; 
		 }
	  
	 if (isset($_POST['submit']))
         {
/********************************
* BEGIN Comapny info update
********************************/
$qry_com="update user set type='".mysql_real_escape_string($_POST['c_type'])."',  address='".mysql_real_escape_string($_POST['address'])."', "
        . "tin_no='".mysql_real_escape_string($_POST['tin'])."',cst='".mysql_real_escape_string($_POST['cst'])."',"
        . "tax_no='".mysql_real_escape_string($_POST['tax'])."'," 
        . " inv_cnt='".mysql_real_escape_string($_POST['inv_cnt'])."', inv_mail='".mysql_real_escape_string($_POST['inv_mail'])."', pan_no='".mysql_real_escape_string($_POST['pan'])."' where level='admin' and company_id='".$_SESSION['company_id']."'";
$rs_com = mysql_query($qry_com, $db) or die (mysql_error($db));
/********************************
* END Comapny info update
********************************/


/********************************
* BEGIN Personal info update
********************************/
 
$query="update user set  name='".mysql_real_escape_string($_POST['name'])."',designation='".mysql_real_escape_string($_POST['designation'])."',dob='".date('Y-m-d',strtotime($_POST['p_date']))."', password='".mysql_real_escape_string($_POST['password'])."', mobile='".mysql_real_escape_string($_POST['mobile'])."', email='".mysql_real_escape_string($_POST['email'])."' where userid='".$_SESSION['user_id']."' and company_id='".$_SESSION['company_id']."'";
$rstran = mysql_query($query, $db) or die (mysql_error($db));


/********************************
* END Personal info update
********************************/


/********************************
* BEGIN Comapny Main Email and SMS alert Settings
********************************/
$qry_update="update company_info set email_alert_user='".$_POST['vconnect_email']."',sms_alert_user='".$_POST['vconnect_sms']."',currency='".$_POST['currency']."' where company_name='".$_SESSION['company']."'";
mysql_query($qry_update, $db) or die (mysql_error($db));
/********************************
* END Comapny Main Email and SMS alert Settings
********************************/
	
visited($_SERVER['REMOTE_ADDR'], 'Updated his/her Profile', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);	

    print'<script>alert ("Your Profile Updated Successfully");window.location = "my_profile.php"</script>';  


}
	
	  $qry_user="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
      $rs_user = mysql_query($qry_user, $db) or die (mysql_error($db));
      $row_user = mysql_fetch_assoc($rs_user); 
      
      $qry_company="select * from user where level='admin' and company='".$_SESSION['company']."'";
      $rs_company = mysql_query($qry_company, $db) or die (mysql_error($db));
      $row_company = mysql_fetch_assoc($rs_company); 
            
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
            <li class="active">Manage Profile</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Manage Profile</h1>
        </section>
        <div class="container-fluid">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="portlet box yellow">
              <div class="portlet-title">
                <div class="caption">
                  <i class="fa fa-user"></i>
                  Manage Profile
                </div>
              </div>
              <div class="portlet-body form">
                  
                <form role="form" method="post" class="horizontal-form" action="my_profile.php" enctype="multipart/form-data">
                  <div class="form-body">
                    <h3 class="form-section">Personal Information</h3>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Name</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-user"></i>
                            </span>
                            <input type="text" name="name" id="name" readonly="true" class="form-control" value="<?php echo $row_user['name'] ?>">
                          </div>
                        </div>
                      </div>
                      <!--/span-->
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Designation</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-user"></i>
                            </span>
                            <input type="text" name="designation" id="designation" class="form-control" value="<?php echo $row_user['designation'] ?>">
                          </div>
                        </div>
                      </div>
                      <!--/span-->
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Date Of Birth</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-calendar"></i>
                            </span>
                            <input type="text" name="p_date" id="p_date" class="form-control" value="<?php echo date('d-m-Y',strtotime($row_user['dob']));    ?>">
                          </div>
                        </div>
                      </div>
                      <!--/span-->
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Email</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-envelope"></i>
                            </span>
                            <input type="email" name="email" id="email" class="form-control" value="<?php echo $row_user['email'] ?>">
                          </div>
                        </div>
                      </div>
                      <!--/span-->
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Contact No.</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-phone"></i>
                            </span>
                            <input type="text" name="mobile" id="mobile" class="form-control" value="<?php echo $row_user['mobile'] ?>">
                          </div>
                        </div>
                      </div>
                      <!--/span-->
                    </div>

                    <!-- Begin V-connect email and sms settings -->
                    
        <!-- End V-connect email and sms settings -->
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
        
        ?>
       <!------------------ vconnect Settings-------------------->
       
<!--                    <h3 class="form-section">Email And SMS Settings</h3>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Email Alert Setting</label>
                          <div class="radio-list">
                            <label class="radio-inline">
                              <div id="uniform-optionsRadios1" class="radio">
                                <span class="checked">
                                  <input type="radio" name="vconnect_email" value="1" <?php echo $act_e; echo $disabled_e; ?>>
                                  
                                </span>
                              </div>
                              Activate
                            </label>
                            <label class="radio-inline">
                              <div id="uniform-optionsRadios1" class="radio">
                                <span class="checked">
                                  <input type="radio" name="vconnect_email" value="0" <?php echo $dact_e; echo $disabled_e; ?>>
                                  
                                </span>
                              </div>
                              Deactivate
                            </label>
                          </div>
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
        
        ?>
       
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">SMS Alert Setting</label>
                          <div class="radio-list">
                            <label class="radio-inline">
                              <div id="uniform-optionsRadios1" class="radio">
                                <span class="checked">
                                  <input type="radio" name="vconnect_sms" value="1" <?php echo $act_s; echo $disabled_s; ?>>
                                </span>
                              </div>
                              Activate
                            </label>
                            <label class="radio-inline">
                              <div id="uniform-optionsRadios1" class="radio">
                                <span class="checked">
                                  <input type="radio" name="vconnect_sms" value="0" <?php echo $dact_s; echo $disabled_s; ?>>
                                  
                                </span>
                              </div>
                              Deactivate
                            </label>
                          </div>
                        </div>
                      </div>
                    </div>-->
       <!-------------------------------------->

                    <h3 class="form-section">Company Information</h3>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Company Name</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-building"></i>
                            </span>
                            <input type="hidden" name="cid" id="cid" value="<?php echo $row_company['sno'] ?>">
										<input type="text" name="company" id="company" class="form-control" readonly="true" value="<?php echo $row_company['company'] ?>">
										</div>
                        </div>
                      </div>
                      <!--/span-->
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">User ID</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-user"></i>
                            </span>
                            <input type="text" name="userid" id="userid" class="form-control" readonly="true" value="<?php echo $row_user['userid'] ?>">
                          </div>
                        </div>
                      </div>
                      <!--/span-->
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Contact No</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-phone"></i>
                            </span>
                            <input type="text" name="inv_cnt" id="inv_cnt" class="form-control" value="<?php echo $row_company['inv_cnt'] ?>">
                          </div>
                        </div>
                      </div>
                      <!--/span-->
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Email ID</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-envelope-o"></i>
                            </span>
                            <input type="email" name="inv_mail" id="inv_mail" class="form-control" value="<?php echo $row_company['inv_mail'] ?>">
                          </div>
                        </div>
                      </div>
                      <!--/span-->
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label padrt15">Password</label>
                            <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-key"></i>
                            </span>
                            <input type="password" style="font-size:14px;" name="password" id="password" class="form-control" value="<?php echo $row_user['password'] ?>" readonly />
                          </div>
                        </div>
                      </div>
                      <!--/span-->
            <!---        <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">TIN No</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-suitcase"></i>
                            </span>
                            <input type="text" name="tin" id="tin" class="form-control" value="<?php echo $row_company['tin_no'] ?>">
                          </div>
                        </div>
                      </div>  
                      <!--/span----
                    </div>   --->
                   <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">State Code</label>
<!--                          <label class="control-label">TIN No</label>-->
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-suitcase"></i>
                            </span>
                            <input type="text" name="tin" id="tin" class="form-control" value="<?php echo $row_company['tin_no'] ?>">
                          </div>
                        </div>
                      </div>  
                      <!--/span----> 
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">GSTIN</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-fax"></i>
                            </span>
                            <input type="text" name="tax" id="tax" class="form-control" value="<?php echo $row_company['tax_no'] ?>">
                          </div>
                        </div>
                      </div>
                   
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">PAN No</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-credit-card"></i>
                            </span>
                            <input type="text" name="pan" id="pan" class="form-control" value="<?php echo $row_company['pan_no'] ?>">
                          </div>
                        </div>
                      </div>
                      <!--/span-->
                    
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Company Type</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-building"></i>
                            </span>
                            <select name="c_type" id="c_type" class="form-control" value="<?php echo $row_company['type'] ?>">
										<option><?php echo $row_company['type'] ?></option>
										<option>Partnership</option>
										<option>Private Limited</option>
										<option>Proprietary</option>
										<option>Public Limited</option>
										</select>
                          </div>
                        </div>
                      </div>  
                 
         <!---           <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">CST</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-credit-card"></i>
                            </span>
                            <input type="text" name="cst" id="cst" class="form-control" value="<?php echo $row_company['cst'] ?>">
                          </div>
                        </div>
                      </div> -->
                      <!--/span-->
                  
                     <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Cre. Date</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-calendar"></i>
                            </span>
                            <input type="text" name="s_date1" id="s_date1" class="form-control" readonly="true" value="<?php echo $row_company['s_date'] ?>">
                          </div>
                        </div>
                      </div>
                      <div class="col-md-3" style="display: none;">
                        <div class="form-group">
                          <label class="control-label">Exp. Date</label>
                         <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-calendar"></i>
                            </span>
                            <input type="text" name="e_date1" id="e_date1" class="form-control" readonly="true" value="<?php echo $row_company['e_date'] ?>">
                          </div>
                        </div>
                      </div>
                      <!--/span-->
                    <div class="col-md-3">
                        <div class="form-group">
                          <label class="control-label"> License Key</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-key"></i>
                            </span>
                              <input class="form-control" id="lic_key" name="lic_key"  readonly="" value="<?php echo $lic_key = $row_company['lic_key'] ?>" placeholder="Enter your License Key" type="text">
                              <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 35px;" id="span_lic_key"></span><!---Alredy exists  ! -->
                          </div>
                        </div>
                    </div>
                      <?php
                      $expired_date='';
                      $company = $_SESSION['company'];
                       $check = mysql_query("SELECT * FROM user_license_info WHERE comp_type='company' and company='$company' and lic_key='".mysql_real_escape_string($lic_key)."' limit 0,1")or die(mysql_error());
                        $check2 = mysql_num_rows($check);
                        if ($check2 == 1) {
                            while($info = mysql_fetch_array( $check )) 	
                            {
                                $expired_date =$info['expired_date'];
                            }
                        }
                      ?>             
                    <div class="col-md-3">
                        <div class="form-group">
                          <label class="control-label">Expired Date</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-calendar"></i>
                            </span>
                              <input class="form-control" name="e_date__1" id="e_date__1" readonly="" value="<?php echo $expired_date; ?>" placeholder="Enter your Expired Date" type="text">
                              <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_expired_date"></span><!---Alredy exists  ! -->
                          </div>
                        </div>
                    </div>
                    
                   
               
                      <!--/span-->
                    
                      <!--/span-->
                   
                    
                      <!--
					  <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Currency</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-usd"></i>
                            </span>
                            <select class="form-control bfh-currencies" name="currency" data-currency="<?php echo $row_info['currency']; ?>" data-flags="true"></select>
                          </div>
                        </div>
                      </div>
					  -->
                      <!--/span-->
                      
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Billing Address</label>
                          <textarea name="address" id="address" class="form-control"><?php echo $row_company['address'] ?></textarea>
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
          <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="portlet box yellow">
              <div class="portlet-title">
                <div class="caption">
                  <i class="fa fa-user"></i>
                  Manage Profile Photo
                </div>
              </div>
              <div class="portlet-body form">
                <form role="form" method="post" class="horizontal-form" action="my_profile.php" enctype="multipart/form-data">
                  <div class="form-body"> 
                    <div class="row">
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="control-label">Profile Photo (160px X 160px)</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-photo"></i>
                            </span>
                              <input type="file" name="logo" class="form-control input-sm">
                            <!--<input type="file" name="name" id="name" readonly="true" class="form-control" value="<?php echo $row_user['name'] ?>">-->
                          </div>
                        </div>
                      </div>
                        <?php $page_url = "http://".$_SERVER['HTTP_HOST']."/admin"; ?>
                        <div class="col-md-4">
                            <img style="max-height: 150px;" src="<?php echo $page_url;?>/<?php echo $company_160_logo; ?>" class="img-responsive" />
                        </div>
                       
                    </div>
                     
                    
                  </div>
                  <div class="form-actions right" style="text-align:right;">
                    <input type="submit" name="update_photo" value="Update" class="btn blue" type="submit">
                        <button type="reset" name="reset" class="btn">Reset</button>
                 </div>
                </form>
              </div>
            </div>
          </div>

          <!------------
          <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="portlet box yellow">
              <div class="portlet-title">
                <div class="caption">
                  <i class="fa fa-envelope"></i>
                  Leadofy Email Account Setting
                </div>
              </div>
              <div class="portlet-body form">
                <form role="form" method="post" class="horizontal-form" action="my_profile.php" enctype="multipart/form-data">
                  <div class="form-body"> 
                    <div class="row">
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="control-label">Activate Leadofy Account</label>
                          <div class="form-group">
                            <label><input type="radio" name="leadofy_active" value="Yes" <?php if($leadofy_active == 'Yes'){ echo "checked";} ?> > Yes </label> &nbsp;
                            <label> <input type="radio" name="leadofy_active" value="No" <?php if($leadofy_active != 'Yes'){ echo "checked";} ?>> No </label>
                          </div>
                        </div>
                      </div>

                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Leadofy API Key</label>
                          <div class="form-group">
                            <input type="text" name="leadofy_api_key" value="<?=$leadofy_api_key;?>" class="form-control">
                          </div>
                        </div>
                      </div>
                        
                       
                    </div>
                     
                    
                  </div>
                  <div class="form-actions right" style="text-align:right;">
                    <input type="submit" name="update_email_account" value="Update" class="btn blue" type="submit">
                        <button type="reset" name="reset" class="btn">Reset</button>
                 </div>
                </form>
              </div>
            </div>
          </div>

          ----------->
        </div>
      </div>
      </div>
      
      <?php 
      
      
       if (isset($_POST['update_photo'])){
	 
 $target_file = basename($_FILES["logo"]["name"]); 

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
 $target_Path = "profile_logo/";
$target_Path = $target_Path.basename($_FILES['logo']['name'] );
move_uploaded_file( $_FILES['logo']['tmp_name'], $target_Path ); 
$qry_com1="update user set company_logo ='".$target_Path."' where level='admin' and company_id='".$_SESSION['company_id']."'";
$rs_com1 = mysql_query($qry_com1, $db) or die (mysql_error($db));
echo "<script>alert('Your Profile Photo Updated Successfully!');window.location.href='my_profile.php';</script>"; 

 }
 
} 
}

?>

<?php
  if(isset($_POST['update_email_account'])){
    $qry_com1="update user set leadofy_active ='".$_POST['leadofy_active']."', leadofy_api_key = '".$_POST['leadofy_api_key']."' where level='admin' and company_id='".$_SESSION['company_id']."'";
    $rs_com1 = mysql_query($qry_com1, $db) or die (mysql_error($db));
    echo "<script>alert('Leadofy Account Updated Successfully!');window.location.href='my_profile.php';</script>"; 
  }
?>
<!----------------------- End : Your page Content ----------------------->


 <?php include_once("footer.php"); ?>
<script>
$(document).ready(function () {
   
$('#p_date').datepick({dateFormat: 'dd-mm-yyyy'}); 
$('#p_date').datepick();
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'}); 
$('#e_date').datepick();

}); 
</script>
 <?php
}

	 ?>