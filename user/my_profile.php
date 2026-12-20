<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited Update Profile Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 		 
	   
	 
	  
	  if (isset($_POST['cancel']))
         {
			echo"<script>window.location='index.php'</script>"; 
		 }
	  
	 if (isset($_POST['submit']))
         {
	
visited($_SERVER['REMOTE_ADDR'], 'Updated his/her Profile', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);	
$query="update user set name='".mysql_real_escape_string($_POST['name'])."',display_username='".mysql_real_escape_string($_POST['display_username'])."',designation='".mysql_real_escape_string($_POST['designation'])."',dob='".mysql_real_escape_string($_POST['p_date'])."', password='".mysql_real_escape_string($_POST['password'])."', mobile='".mysql_real_escape_string($_POST['mobile'])."', email='".mysql_real_escape_string($_POST['email'])."' where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
$rstran = mysql_query($query, $db) or die (mysql_error($db));

    print'<script>alert ("Your Profile Updated Successfully");</script>';  


}
	$qrytransv="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv);
	  
	  $qrytransv1="select * from user where level='admin' and company='".$_SESSION['company']."'";
      $rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
      $rowre1 = mysql_fetch_assoc($rstransv1); 
	  	  
 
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
					
					 <div class="col-md-3"> 
                                  <div class="form-group">
                                    <label class="control-label">Display User/Employee Name</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-user"></i>
                                      </span>
									<input type="text" name="display_username" id="display_username" class="form-control" placeholder="User/Employee Name" value="<?php echo $rowre['display_username']; ?>" required><span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_username"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
								
								
                      <div class="col-md-3">
                        <div class="form-group">
                          <label class="control-label">Name(Non-Editable)</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-user"></i>
                            </span>
                            <input type="text" name="name" id="name" readonly="true" class="form-control" value="<?php echo $rowre['name'] ?>">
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
                            <input type="text" name="designation" id="designation" class="form-control" value="<?php echo $rowre['designation'] ?>">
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
                            <input type="date" name="p_date" id="p_date" class="form-control" value="<?php echo $rowre['dob'] ?>">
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
                            <input type="email" name="email" id="email" class="form-control" value="<?php echo $rowre['email'] ?>">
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
                            <input type="text" name="mobile" id="mobile" class="form-control" value="<?php  echo $rowre['mobile'];
                                  ?>">
                                                        
                          </div>
                        </div>
                      </div>
                      <!--/span-->
                    </div>

                    <h3 class="form-section">Company Information</h3>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Company Name</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-building"></i>
                            </span>
                            <input type="hidden" name="cid" id="cid" class="form-control" value="<?php echo $rowre['sno'] ?>">
							<input type="text" name="company" id="company" class="form-control" readonly="true" value="<?php echo $rowre['company'] ?>">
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
                            <input type="text" name="userid" id="userid" class="form-control" readonly="true" value="<?php echo $rowre['userid'] ?>">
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
                            <input type="text" name="inv_cnt" id="inv_cnt" readonly="true" class="form-control" value="<?php  echo $rowre1['inv_cnt'];
                                   ?>"> 
                            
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
                            <input type="email" name="inv_mail" id="inv_mail" readonly="true" class="form-control" value="<?php echo $rowre1['inv_mail'] ?>">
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
                            <input type="password" style="font-size:14px;" name="password" id="password" class="form-control" value="<?php echo $rowre['password'] ?>" readonly />
                          </div>
                        </div>
                      </div>
                      <!--/span-->
             <!---         <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">TIN No</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-suitcase"></i>
                            </span>
                            <input type="text" name="tax" id="tax" class="form-control" readonly="true" value="<?php echo $rowre1['tin_no'] ?>">
                          </div>
                        </div>
                      </div> -->
                      <!--/span-->
                   
                    
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">GSTIN</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-fax"></i>
                            </span>
                            <input type="text" name="tax" id="tax" class="form-control" readonly="true" value="<?php echo $rowre1['tax_no'] ?>">
                          </div>
                        </div>
                      </div>
                    <!--/span-->
                  </div>
                      
                   <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">PAN No</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-credit-card"></i>
                            </span>
                            <input type="text" name="pan" id="pan" class="form-control" readonly="true" value="<?php echo $rowre1['pan_no'] ?>">
                          </div>
                        </div>
                      </div>
                             
                   
                     <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Cre. Date</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-calendar"></i>
                            </span>
                            <input type="text" name="s_date1" id="s_date1" class="form-control" readonly="true" value="<?php echo $rowre1['s_date'] ?>">
                          </div>
                        </div>
                      </div>
                      <!--/span-->
                         </div>
                  
                   <div class="row">
                   		  <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Exp. Date</label>
                         <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-calendar"></i>
                            </span>
                            <input type="text" name="e_date1" id="e_date1" class="form-control" readonly="true" value="<?php echo $rowre1['e_date'] ?>">
                          </div>
                        </div>
                      </div> 
                   
                    <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Address</label>
                          <textarea name="address" id="address" readonly="true" class="form-control"><?php echo $rowre1['address'] ?></textarea>
                        </div>
                      </div>
                      <!--/span-->
                    </div>
              
			
                      <!--/span-->
                  </div>
             
                  <div class="form-actions right" style="text-align:right;">
                    <input type="submit" name="submit" value="Update" class="btn blue" type="submit">
                    <button type="reset" name="reset" class="btn btn-default">Reset</button>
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