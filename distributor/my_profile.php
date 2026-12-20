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
$query1="update user set name='".mysql_real_escape_string($_POST['name'])."', mobile='".mysql_real_escape_string($_POST['mobile'])."' ,email='".mysql_real_escape_string($_POST['email'])."' where sno='".$_POST['cid']."' and userid='".mysql_real_escape_string($_SESSION['user_id'])."' and company='".$_SESSION['company']."'";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

$update_distributor = "UPDATE distributors SET enterprise_name='".mysql_real_escape_string($_POST['enterprise_name'])."', vat='".mysql_real_escape_string($_POST['vat'])."', tin='".mysql_real_escape_string($_POST['tin'])."', s_tax='".mysql_real_escape_string($_POST['s_tax'])."', address='".mysql_real_escape_string($_POST['address'])."' WHERE id='".$_POST['cid']."' and company_id='".$_SESSION['company_id']."'";
$exe_distributor = mysql_query($update_distributor,$db);

visited($_SERVER['REMOTE_ADDR'], 'Visited: Distributor Management/Distributor Profile Updated ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
print'<script>alert ("Updated Successfully");</script>'; 

 echo "<script language=javascript>window.location = 'index.php'</script>";  
}
		// selecting data from user table start
		$qrytransv="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
		$rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
		$rowre = mysql_fetch_assoc($rstransv);
		// selecting data from user table end
	  
		// selecting data from distributor table start
		$select_distributor="SELECT * FROM distributors WHERE id='".$rowre['sno']."'";
		$rs_distributor = mysql_query($select_distributor, $db) or die (mysql_error($db));
		$row_distributor = mysql_fetch_array($rs_distributor);
		// selecting data from distributor table end
	  	  
 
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
                    <div class="row">
                                <div class="col-md-4">
                                  <div class="form-group">
                                    <label class="control-label">Enterprise Name</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-users"></i>
                                      </span>
                                      <input class="form-control" id="enterprise_name" name="enterprise_name" placeholder="Enter your distributor" type="text" value="<?php echo $row_distributor['enterprise_name']; ?>">
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_username"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
								<div class="col-md-4">
                                  <div class="form-group">
                                    <label class="control-label">Contact Person</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-user"></i>
                                      </span>
                                      <input type="hidden" name="cid" id="cid" class="form-control input-sm" value="<?php echo $rowre['sno'] ?>">
									<input type="hidden" name="p" id="p" class="form-control input-sm" value="<?php echo $_GET['p'] ?>">
									<input type="text" name="name" id="name" class="form-control" placeholder="Contact Person" value="<?php echo $rowre['name']; ?>" required><span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_username"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                                <div class="col-md-4">
                                  <div class="form-group">
                                    <label class="control-label">Contact No</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-phone"></i>
                                      </span>
                                      <input type="text" name="mobile" id="mobile" class="form-control" value="<?php echo $rowre['mobile']; ?>" placeholder="Contact No" pattern="[0-9]{10}" required>
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_contact"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                              
                                <div class="col-md-4">
                                  <div class="form-group">
                                    <label class="control-label">Login ID</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-user"></i>
                                      </span>
                                      <input type="text" name="userid" id="userid" class="form-control" readonly="true" value="<?php echo $rowre['userid']; ?>" placeholder="User ID/Employee Code" required>
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_userid"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                                <div class="col-md-4">
                                  <div class="form-group">
                                    <label class="control-label">Email ID</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-envelope-o"></i>
                                      </span>
                                      <input type="email" name="email" id="email" class="form-control" value="<?php echo $rowre['email']; ?>" placeholder="Email Address" required>
									  <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_email"></span><!---Alredy exists  ! -->
                                    </div>
                                  </div>
                                </div>
                          <!-----    
								<div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">VAT</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-tags"></i>
                                      </span>
                                       <input class="form-control" placeholder="VAT" id="vat" name="vat" type="text" value="<?php echo $row_distributor['vat']; ?>">
									</div>
                                  </div>
                                </div>
                              
                                <div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">TIN</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-tags"></i>
                                      </span>
                                       <input class="form-control" placeholder="TIN" id="tin" name="tin" type="text" value="<?php echo $row_distributor['tin']; ?>">
									</div>
                                  </div>
                                </div>

---->
<!--								<div class="col-md-6">
                                  <div class="form-group">
                                    <label class="control-label">GSTIN</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-tags"></i>
                                      </span>
                                       <input class="form-control" placeholder="s_tax" id="s_tax" name="s_tax" type="text" value="<?php echo $row_distributor['s_tax']; ?>">
									</div>
                                  </div>
                                </div>-->
                              <div class="col-md-4">
                                  <div class="form-group">
                                    <label class="control-label">State Code</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-tags"></i>
                                      </span>
                                       <input class="form-control" placeholder="state code" id="tin" name="tin" type="text" value="<?php echo $row_distributor['tin']; ?>">
									</div>
                                  </div>
                                </div>
								<div class="col-md-4">
                                  <div class="form-group">
                                    <label class="control-label">GSTIN</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-tags"></i>
                                      </span>
                                       <input class="form-control" placeholder="GSTIN" id="s_tax" name="s_tax" type="text" value="<?php echo $row_distributor['s_tax']; ?>">
									</div>
                                  </div>
                                </div>
                                <div class="col-md-4">
                                  <div class="form-group">
                                    <label class="control-label">Billing Address</label>
                                    <div class="input-group">
                                      <span class="input-group-addon">
                                        <i class="fa fa-map-marker"></i>
                                      </span>
                                       <textarea class="form-control" placeholder="Address" id="address" name="address"><?php echo $row_distributor['address']; ?></textarea>
									</div>
                                  </div>
                                </div>
                              </div>

                   
                  </div>
                  <div class="form-actions right">
                    <button class="btn blue" type="submit" name="submit">Update</button>
					<button class="btn default" type="reset">Reset</button>						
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