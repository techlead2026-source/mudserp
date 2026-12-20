<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
        visited($_SERVER['REMOTE_ADDR'], 'Visited:Add New Quotation Template Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
      
  // Already Template Value ---
  $headingVal = "";
  $contentVal = "";
  $qry_clead_id = "select * from tbl_quot_temp WHERE id = '".$_GET['id']."'";
  $rs_clead_id =  mysql_query($qry_clead_id);
  while ($row_clead_id = mysql_fetch_array($rs_clead_id)){
    $headingVal = $row_clead_id['heading'];
    $contentVal = $row_clead_id['content'];
  }
    
  
  // Template Update
  if(isset($_POST['submit'])){
    $id = $_POST['id'];
    $heading = $_POST['name'];
    $content = $_POST['content'];
    $company_id = $_SESSION['company_id'];
    $qry_total = "UPDATE `tbl_quot_temp` SET `heading`='".mysql_real_escape_string($heading)."',`content`='".mysql_real_escape_string($content)."' WHERE id = '".$id."'";
    $rstrans = mysql_query($qry_total, $db) or die (mysql_error($db));
    print'<script>alert ("Template Update Successfully!!!");</script>';  
		print'<script>window.location="quotation_template.php?p='.$_GET['p'].'"</script>';
  }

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
            <li class="active">Edit Quotation Template</li> <?php
}else{
    ?><li><a href="#"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Edit Quotation Template</li><?php
}
          ?> 
              
            
          </ol>
        </section>
        <section class="content-header">
          <h1>Edit Quotation Template</h1>
        </section>
        <section class="tab-info">
             
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Edit Quotation Template
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form method="post" action="" class="horizontal-form">
                          <input type="hidden" name="id" value="<?=$_GET['id'];?>">
                          <div class="form-body">
                          
                            <!--/row-->
                            <div class="row">
                              
                           
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Name</label>
                                  <input type="text" name="name" class="form-control no-border-radius" placeholder="Name" value="<?=$headingVal;?>">
                                </div>
                              </div>
                              <div class="col-md-12">
                                <div class="form-group">
                                  <label class="control-label">Content</label>
                                  <textarea class="form-control" id="summernote" name="content"><?=$contentVal;?></textarea>
                                </div>
                              </div>
                            </div>
                            
                            <div class="form-actions right" style="text-align:right;">
							              <button type="submit" name="submit" class="btn blue no-border-radius"> Update Template</button>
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
        <div class="row">
        <div class="col-md-12">
		<div class="box box-default no-border-radius">
		<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title">User Guidelines:</h3>
		</div>
		<div class="box-body" >
      Some Predefined Keywords to add template:- <br>
		      1. "tr_service_product_list" to Add Service/Product list.
		  <br>2. "last_quotation_number"	to Display Quotation No.
		  <br>3. "product_service_category" To Display Product/Service Category.
      <br>4. "company_name" To Display Company Name.
      <br>5. "contact_person" To Display Contact Person.
      <br>6. "email_id_to" To Display Email Id(To).
      <br>7. "email_id_cc" To Display Email Id(CC)
      <br>8. "email_subject" To Display Email Subject
      <br>9. "quotation_notes" To Display Quotation Notes.
      <br>10. "lead_address" To Display Quotation Address.
      <br>11. "quotation_date" To Display Quotation Date.
		
		</div>
		</div>
		</div>
		</div>
		<!-- /Important Note about page --> 
		  </div>
          
        </section>
        <!--END TAB INFO-->
      </div>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
  
  	  

<?php
} //end of check login if condition
?>

<script type="text/javascript">
  $(document).ready(function() {
      $('#summernote').summernote({
          height: 200
      });
  });
</script>