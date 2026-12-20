<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:support customer Update Profile Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 		 
	   
	 
	  
	  if (isset($_POST['cancel']))
         {
			echo"<script>window.location='index.php'</script>"; 
		 }
	  
	 if (isset($_POST['submit']))
         {
            $qry_update="update customer set contact='".mysql_real_escape_string($_POST['contact'])."' ,userid='".mysql_real_escape_string($_POST['name'])."', address='".mysql_real_escape_string($_POST['address'])."' where sno='".$_POST['sno']."' and company='".$_SESSION['company']."'";
            //echo $qry_update;
			$rstrans = $conn->query($qry_update);
 visited($_SERVER['REMOTE_ADDR'], 'Visited:Support/Dashboard/Profile Updated Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
print'<script>alert ("Updated Successfully");</script>'; 
            
         }
	
	  	  
 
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
                          <label class="control-label">Company Name</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-user"></i>
                            </span>
                            <input type="text" name="company" value="<?php echo $row_name['name']; ?>" readonly="true" class="form-control" placeholder="Fill Your Name" required>
                            <input type="hidden" name="sno" value="<?php echo $row_name['sno']; ?>"required>
                          </div>
                        </div>
                      </div>
                      <!--/span-->
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Contact Person</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-user"></i>
                            </span>
                            <input type="text" name="name" value="<?php echo $row_name['userid']; ?>" class="form-control" placeholder="Company Name" required>
                          </div>
                        </div>
                      </div>
                      <!--/span-->
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Email ID</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-envelope"></i>
                            </span>
                            <input type="email" name="email" value="<?php echo $row_name['email']; ?>" readonly="true" class="form-control">
                          </div>
                        </div>
                      </div>
                      <!--/span-->
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Contact No.</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-phone"></i>
                            </span>
							<input type="text" name="contact" pattern="[0-9]{10}" maxlength="10" title="Enter 10 digit mobile No." value="<?php echo $row_name['contact']; ?>" class="form-control" placeholder="Contact No" required>									
                          </div>
                        </div>
                      </div>
                      <!--/span-->
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Address</label>
                          <div class="input-group">
                            <span class="input-group-addon">
                              <i class="fa fa-location-arrow"></i>
                            </span>
                            <textarea name="address" class="form-control" required><?php echo $row_name['address']; ?></textarea>
                          </div>
                        </div>
                      </div>
                      <!--/span-->
                    </div>
 
                  </div>
                  <div class="form-actions right">
                    <button type="submit" name="cancel" class="btn blue">Cancel</button>
                    <button type="reset" name="reset" class="btn blue">Reset</button>
                    <input type="submit" name="submit" value="Update" class="btn blue" type="submit">
												
							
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