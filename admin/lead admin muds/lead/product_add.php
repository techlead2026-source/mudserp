<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Products/Add Products Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
	 
	 $qrycat="select * from pr_category where company='".$_SESSION['company']."' order by name";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      $cat='';
	  while($rowcat = mysql_fetch_assoc($rscat))
      {
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
	  }
	 
	 
	 if (isset($_POST['submit']))
         {
		
$queryck="select * from products where product= '".mysql_real_escape_string($_POST['product'])."' and category='".$_POST['category']."' and company='".$_SESSION['company']."'";
$rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
$num=  mysql_num_rows($rstrans);

if ($num==0 && $_POST['product']!='' && $_POST['product']!=' ')
{

$query1="insert into products (product,category, feature, remark,company,company_id) values ('".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['category'])."','".mysql_real_escape_string($_POST['editor1'])."','".mysql_real_escape_string($_POST['remark'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

visited($_SERVER['REMOTE_ADDR'], 'New Product Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

print'<script>
        alert ("product ('.$_POST['product'].') successfully added");
		
</script>'; 
print'<script>window.location="product_list.php?p=1"</script>'; 
     
}
else
{
    print'<script>
        alert ("product ('.$_POST['product'].') already added");
		
</script>'; 
print'<script>window.location="product_list.php?p=1"</script>';  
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
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			<li><a href="index.php">Marketing & Sales</a></li>
			<li class="active">Add New Product</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Add Product</h1>
        </section>
        <!--BEGIN TAB SECTION-->
        <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                  <li class="">
                    <a href="product_list.php?p=1">View Product</a>
                  </li>
				  <li class="active">
                    <a href="product_add.php">Add New Product</a>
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
                          <i class="fa fa-gift"></i>Add New Product
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form action="product_add.php" class="horizontal-form" method="post">
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Select Product Category</label>
                                  <select name="category" id="category" class="form-control no-border-radius" required>
								  <option value="">Select Product Category</option>
									<?php echo $cat; ?>
									</select>
                                </div>
                              </div>
							  <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Product Name</label>
                                  <input type="text" name="product" id="product" class="form-control no-border-radius" placeholder="Product Name" required>
								</div>
                              </div>
							  </div><!--/row-->
							  
							  <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Product Description & Features</label>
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
                            
                           
                            <div class="form-actions right" style="text-align:right;">
							  <button type="submit" name="submit" class="btn blue no-border-radius"> Add Product</button>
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
		1.	Based on nature of business, Enterprise can define either products or services or both.  Example: Enterprises which are not dealing with products can leave products as optional.
		<br>2.	Select  the defined category &  name the products belonging to the same.
		<br>3.	Brief description & features of Product  is needed to generate quote/proposal  to share with prospects.
		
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