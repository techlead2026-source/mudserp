<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
	 visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Catagory_Project/Add Catagory Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	
	 if (isset($_POST['submit']))
         {
		
$queryck="select * from pr_category where name= '".mysql_real_escape_string($_POST['category'])."' and company='".$_SESSION['company']."'";
$rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
$num=  mysql_num_rows($rstrans);

if ($num==0 && $_POST['category']!='' && $_POST['category']!=' ')
{

 $query1="insert into pr_category (name, remark,company,company_id) values ('".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['editor1'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Catagory_Project/Add Catagory/catagory Added Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	 if (isset($_POST['submit']))

print'<script>alert ("Product/Service Category ('.$_POST['category'].') added");
window.location="category_list.php?p=1";
</script>';
         	

 
}
else
{
    print'<script>
        alert ("Product/Service Category ('.$_POST['category'].') already added");
		window.location="category_list.php?p=1";
</script>';   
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
            <li class="active">Add New Category</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Add Category</h1>
        </section>
        <!--BEGIN TAB SECTION-->
        <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                  <li class="active">
                    <a href="category.php">Add New Category</a>
                  </li>
                  <li class="">
                    <a href="category_list.php?p=1">View Category</a>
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
                          <i class="fa fa-gift"></i>Add New Category
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form action="category.php" class="horizontal-form" method="post">
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Category Name</label>
                                  <input name="category" id="category" class="form-control no-border-radius" placeholder="Category Name" type="text" required>
                                </div>
                              </div>
							  </div>
                              <!--/span-->
							  <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Category Description & Features</label>
								  <textarea class="ckeditor" name="editor1"></textarea>
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            
                           
                            <div class="form-actions right">
                              
                              <button type="submit" name="submit" class="btn blue no-border-radius"> Add Category</button>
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