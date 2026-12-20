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
		 
	 $qrytransv="select * from services where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv);
	  
	  if (isset($_POST['cancel']))
         {
			 echo "<script language=javascript>window.location = 'services.php?p=1'</script>";
		 }
	  
	 if (isset($_POST['submit']))
         {
		 
    	
$query1="update services set sac = '".mysql_real_escape_string($_POST['sac_number'])."', service='".mysql_real_escape_string($_POST['service'])."',category='".mysql_real_escape_string($_POST['category'])."',feature='".mysql_real_escape_string($_POST['editor1'])."', remark='".mysql_real_escape_string($_POST['remark'])."' where sno='".$_POST['cid']."' and company='".$_SESSION['company']."'";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
visited($_SERVER['REMOTE_ADDR'], 'Service updated', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	
    print'<script>alert ("Updated Successfully");</script>';  
 echo "<script language=javascript>window.location = 'services.php?p=1'</script>"; 

}
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 

 ?>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
          <?php
                if($_SESSION['product_type']=='ERP'){
     ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			<li><a href="index.php">Marketing & Sales</a></li>
			<li class="active">View Service</li><?php
}else{
    ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                        <li class="active">View Service</li><?php
}
                
                ?>  
              
              
          </ol>
        </section>
        <section class="content-header">
          <h1>Update Service</h1>
        </section>
        <!--BEGIN TAB SECTION-->
<!--        <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                  <li class="active">
                    <a href="service.php?p=1">View Service</a>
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
                          <i class="fa fa-gift"></i>Update Service
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form method="post" action="edit_ser.php?p=1" class="horizontal-form">
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Service Name</label>
								  <input type="hidden" name="cid" id="cid" class="form-control input-sm" readonly="true" value="<?php echo $rowre['sno'] ?>">
                                  <input name="service" id="service" class="form-control no-border-radius" readonly="true" value="<?php echo $rowre['service']; ?>" type="text" required>
								</div>
                              </div>
							  <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">SAC Number</label>
                            <input name="sac_number" id="sac_number" class="form-control no-border-radius" value="<?php echo $rowre['sac']; ?>" type="text" required>
				 
								</div>
                              </div>
							  <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Category</label>
								  <select name="category" id="category" class="form-control no-border-radius">
							<option><?php echo $rowre['category']; ?></option>
							<?php echo $cat; ?>
							</select>
								</div>
                              </div>
                                <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Remark</label>
								  <textarea name="remark" id="remark" class="form-control no-border-radius"><?php echo $rowre['remark'] ?></textarea>
								</div>
                              </div>
							  </div>
                              <!--/row-->
							  <div class="row">
                              <div class="col-md-12">
                                <div class="form-group">
                                  <label class="control-label">Service Description & Features</label>
								  <textarea class="ckeditor" name="editor1"><?php echo $rowre['feature']; ?></textarea>
                                </div>
                              </div>
                              <!--/row-->
							  
							  </div>
                              <!--/row-->

                            
                           
                            <div class="form-actions right" style="text-align:right;">
							<button type="submit" name="submit" class="btn blue no-border-radius"> Update Service</button>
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