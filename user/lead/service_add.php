<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Products/Add Service Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
	 	 
	 $qrycat="select * from pr_category where company='".$_SESSION['company']."' order by name";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
	  while($rowcat = mysql_fetch_assoc($rscat))
      {
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
	  }
	 
	 if (isset($_POST['submit']))
         {
		
$queryck="select * from services where service= '".mysql_real_escape_string($_POST['service'])."' and category= '".mysql_real_escape_string($_POST['category'])."' and company='".$_SESSION['company']."'";
$rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
$num=  mysql_num_rows($rstrans);

if ($num==0 && $_POST['service']!='' && $_POST['service']!=' ')
{

$query1="insert into services (service, category, feature, remark,company,company_id) values ('".mysql_real_escape_string($_POST['service'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['editor1'])."','".mysql_real_escape_string($_POST['remark'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
visited($_SERVER['REMOTE_ADDR'], 'Lead Manager/New Service Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  


print'<script>alert ("Service ('.$_POST['service'].') added");</script>';
print'<script>window.location = "service.php?p=1"</script>';    
 

 
}
else
{
    print'<script>
        alert ("Service ('.$_POST['service'].') already added");
</script>'; 
print'<script>window.location = "service.php?p=1"</script>';  
}}
	 	 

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
            <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
			<li><a href="index.php"><i class="fa fa-hand-o-up"></i>Lead Manager</a></li>
            <li class="active">Add New Service</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Add Service</h1>
        </section>
        <!--BEGIN TAB SECTION-->
        <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                  <li class="active">
                    <a href="service_add.php">Add New Service</a>
                  </li>
                  <li class="">
                    <a href="service.php?p=1">View Service</a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </section>
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Add New Service
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form action="service_add.php" class="horizontal-form" method="post">
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Select Service Category</label>
                                  <select name="category" id="category" class="form-control no-border-radius" required>
								  <option value="">Select Service Category</option>
									<?php echo $cat; ?>
									</select>
								</div>
                              </div>
							  <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Service Name</label>
                                  <input type="text" name="service" id="service" class="form-control no-border-radius" placeholder="Service Name" required>
								</div>
                              </div>
							  </div><!--/row-->
							  
							  <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Service Description & Features</label>
								  <textarea class="ckeditor" name="editor1"></textarea>
                                </div>
                              </div>
                              <!--/row-->
							  <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Remark</label>
                                  <textarea name="remark" id="remark" class="form-control no-border-radius" placeholder="Remark(if any)"></textarea>
								</div>
                              </div>
							  </div><!--/row-->
                            </div>
                            
                           
                            <div class="form-actions right">
                              
                              <button type="submit" name="submit" class="btn blue no-border-radius"> Add Service</button>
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
          </div>
        </section>
      </div>
	  <script src="//cdn.ckeditor.com/4.5.7/basic/ckeditor.js"></script>
<!----------------------- End : Your page Content ----------------------->
 <?php include_once("footer.php"); ?>
 <?php
}

	 ?>