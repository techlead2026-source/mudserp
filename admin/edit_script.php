<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 visited($_SERVER['REMOTE_ADDR'], 'Visited:Update Service Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	
		$qrycat="select * from pr_category where company='".$_SESSION['company']."' order by name";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
	  while($rowcat = mysql_fetch_assoc($rscat))
      {
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
	  }
		 
	
	  
	  if (isset($_POST['cancel']))
         {
			 echo "<script language=javascript>window.location = 'services.php?p=1'</script>";
		 }
	  
	 if (isset($_POST['submit']))
         {
		 
    	$_POST['script_name'] = str_replace("'", "", $_POST['script_name']);
			$query1="update script_master set script_name = '".mysql_real_escape_string($_POST['script_name'])."', registered_address='".mysql_real_escape_string($_POST['registered_address'])."',script_code='".mysql_real_escape_string($_POST['script_code'])."',price_base='".mysql_real_escape_string($_POST['price_base'])."', rta_name='".mysql_real_escape_string($_POST['rta_name'])."', rta_contact='".mysql_real_escape_string($_POST['rta_contact'])."', rta_email='".mysql_real_escape_string($_POST['rta_email'])."', rta_address='".mysql_real_escape_string($_POST['rta_address'])."', rta_pin_code='".mysql_real_escape_string($_POST['rta_pin_code'])."' where sno='".$_POST['cid']."' and company='".$_SESSION['company']."'";
			$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
			visited($_SERVER['REMOTE_ADDR'], 'Service updated', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	
				print'<script>alert ("Updated Successfully");</script>';  
			 echo "<script language=javascript>window.location = 'script_master.php?p=1'</script>"; 

		}
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
 $qrytransv="select * from script_master where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv);
 ?>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			<li><a href="index.php">Marketing & Sales</a></li>
			<li class="active">View Script</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Update Script</h1>
        </section>
        <!--BEGIN TAB SECTION-->
<!--        <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                  <li class="active">
                    <a href="Script.php?p=1">View Service</a>
                  </li>
				  <li class="">
                    <a href="service_add.php">Add New Service</a>
                  </li>
                
                </ul>
              </div>
            </div>
          </div>
        </section>-->
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Update Script
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form method="post" action="edit_script.php?p=1" class="horizontal-form">
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Script Name</label>
								  <input type="hidden" name="cid" id="cid" class="form-control input-sm" readonly="true" value="<?php echo $rowre['sno'] ?>">
                                  <input name="script_name" id="script_name" class="form-control no-border-radius"  value="<?php echo $rowre['script_name']; ?>" type="text" required>
								</div>
                              </div>
							  <div class="col-md-6">
                  <div class="form-group">
                    <label class="control-label">Registered Address</label>
                    <input name="registered_address" id="registered_address" class="form-control no-border-radius" value="<?php echo $rowre['registered_address']; ?>" type="text" required>
								  </div>
                </div>


                <div class="col-md-6">
                  <div class="form-group">
                    <label class="control-label">Script Code</label>
                    <input name="script_code" id="script_code" class="form-control no-border-radius" value="<?php echo $rowre['script_code']; ?>" type="text" required>
                  </div>
                </div>


                <div class="col-md-6">
                  <div class="form-group">
                    <label class="control-label">Rta Base on formula</label>
                    <input name="price_base" id="price_base" class="form-control no-border-radius" value="<?php echo $rowre['price_base']; ?>" type="text" required>
                  </div>
                </div>


                <div class="col-md-6">
                  <div class="form-group">
                    <label class="control-label">Rta Name</label>
                    <input name="rta_name" id="rta_name" class="form-control no-border-radius" value="<?php echo $rowre['rta_name']; ?>" type="text" required>
                  </div>
                </div>




<div class="col-md-6">
                  <div class="form-group">
                    <label class="control-label">Rta Contact</label>
                    <input name="rta_contact" id="rta_contact" class="form-control no-border-radius" value="<?php echo $rowre['rta_contact']; ?>" type="text" required>
                  </div>
                </div>


<div class="col-md-6">
                  <div class="form-group">
                    <label class="control-label">Rta Email ID</label>
                    <input name="rta_email" id="rta_email" class="form-control no-border-radius" value="<?php echo $rowre['rta_email']; ?>" type="text" required>
                  </div>
                </div>


<div class="col-md-6">
                  <div class="form-group">
                    <label class="control-label">Rta Address</label>
                    <input name="rta_address" id="rta_address" class="form-control no-border-radius" value="<?php echo $rowre['rta_address']; ?>" type="text" required>
                  </div>
                </div>


<div class="col-md-6">
                  <div class="form-group">
                    <label class="control-label">RTA Pin Code
</label>
                    <input name="rta_pin_code" id="rta_pin_code" class="form-control no-border-radius" value="<?php echo $rowre['rta_pin_code']; ?>" type="text" required>
                  </div>
                </div>


                               
                              <!--/row-->
							                <!--/row-->
							  
							  </div>
                              <!--/row-->

                            
                           
                            <div class="form-actions right" style="text-align:right;">
							<button type="submit" name="submit" class="btn blue no-border-radius"> Update Script</button>
                              <button type="reset" class="btn default no-border-radius">Reset</button>
                              
                            </div>
                          </div>
                        </form>
                        <!-- END FORM-->
                      </div>
                    </div>
                  </div>
                </div>
              
            </div>
          <!-- Important Note about page -->
        <div class="box box-default no-border-radius">
		<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title">User Guidelines:</h3>
		</div>
		<div class="box-body" >
		1.	Based on nature of business, Enterprise can define either products or services or both.  Example: Enterprises which are not dealing with Services can leave Services as optional.
		<br>2.	Select  the defined category &  name the Service belonging to the same.
		<br>3.	Brief description & features of Service is needed to generate quote/proposal  to share with prospects.
		
		</div>
		</div>
		<!-- /Important Note about page -->
		  </div>
        </section>
      
	  </div>
	  <script src="//cdn.ckeditor.com/4.5.7/full/ckeditor.js"></script>
<!----------------------- End : Your page Content ----------------------->
 <?php include_once("footer.php"); ?>
 <?php
}

	 ?>