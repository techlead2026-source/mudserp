<!DOCTYPE html>
<?php
include_once($_SERVER['DOCUMENT_ROOT']."/admin/chklogin.php");
     if ($val==1)
     {
		 
		 // error_reporting(E_ALL);
		// ini_set('display_errors', 1);

	 
  	visited($_SERVER['REMOTE_ADDR'], 'Visited:Task/Edit E-mail Template Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
	  	  
	  if (isset($_POST['submit']))
         {
			 
			  mysqli_set_charset($conn, "utf8mb4");
			  
			  
			   $qry_select= "select * from email_template where type='".$_POST['type']."' and company_id='".$_SESSION['company_id']."'";
$res= mysqli_query($conn,$qry_select);
if(mysqli_num_rows($res)==0){
	 $qryinsert = "
INSERT into email_template 
SET 
   
    content = '" . mysqli_real_escape_string($conn, $_POST['editor1']) . "',
    subject = '" . mysqli_real_escape_string($conn, $_POST['subject']) . "',
    company_id = '" . mysqli_real_escape_string($conn, $_SESSION['company_id']) . "',
    company = '" . mysqli_real_escape_string($conn, $_SESSION['company']) . "',
type = '" . mysqli_real_escape_string($conn, $_POST['type']) . "',
module = 'Task' 
";
$result = mysqli_query($conn, $qryinsert) or die(mysqli_error($conn));
}
else{

	  $qryupdate = "
UPDATE email_template 
SET 
   
    content = '" . mysqli_real_escape_string($conn, $_POST['editor1']) . "',
    subject = '" . mysqli_real_escape_string($conn, $_POST['subject']) . "',
    company_id = '" . mysqli_real_escape_string($conn, $_SESSION['company_id']) . "',
    company = '" . mysqli_real_escape_string($conn, $_SESSION['company']) . "'
WHERE id = '" . mysqli_real_escape_string($conn, $_POST['id']) . "'
";

$result = mysqli_query($conn, $qryupdate) or die(mysqli_error($conn));
}

	  
	  if(isset($result))
	  {
  	visited($_SERVER['REMOTE_ADDR'], 'Updated:Task/Updated E-mail Template ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

        print'<script>alert ("Email updated successfully");window.location.href="task_notify.php?p=1";</script>';  
	  }
	  else
	  {
		print'<script>alert ("There is some error, please try again");window.location.href="task_notify.php?p=1";</script>';
	  }
 
 
}
$qrytransv="select * from email_template where id='".$_GET['id']."'";
      $rstransv = mysqli_query($conn,$qrytransv) or die (mysqli_error($conn));
	  $rowtransv1 = mysqli_fetch_array($rstransv);
 
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		 /*----*/include_once($_SERVER['DOCUMENT_ROOT']."/admin/head.php");/*---------*/
	/*----*/include_once($_SERVER['DOCUMENT_ROOT']."/admin/header.php");/*-------*/
	/*----*/include_once($_SERVER['DOCUMENT_ROOT']."/admin/sidebar.php");/*------*/

 ?>
 
 
<style>
	  @media screen and (max-width:700px){
		
	  .content-header{
		  margin-top:10px;
	  }
	  }
	 
	  </style>
	  
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			      <li><a href="#">Set Notification Email</a></li>
            <li class="active">Stage Email </li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Edit E-mail Template </h1>
		  	
        </section>
        <!--BEGIN TAB SECTION-->
        <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
            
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
                          <i class="fa fa-gift"></i>Edit E-mail Template 
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form action="task_email_edit_templates.php" class="horizontal-form" method="post">
						<input type="hidden" value="<?php echo $rowtransv1['id']?>" name="id">
						<input type="hidden" value="<?php echo $rowtransv1['type']?>" name="type">
                          <div class="form-body">
                            <div class="row">
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label">Email Subject</label>
                                        <input type="text" name="subject" id="subject"  class="form-control no-border-radius" placeholder="Subject" value="<?php echo $rowtransv1['subject']?>" required>
                                    </div>
                                </div>
                            </div><!--/row-->
							 
                            <div class="row">
                              <div class="col-md-12">
                                <div class="form-group">
                                  <label class="control-label">Compose Greeting Email</label><br>
                                <textarea class="form-control" name="editor1" id="temp_data" rows="10"><?php echo $rowtransv1['content']?></textarea>
                                </div>
                              </div>
                              <!--/row-->
							  
                            </div>
                            
                           
                            <div class="row">
                              <div class="col-md-12">
                            <div class="form-actions right" style="text-align:right;">
                              <button type="submit" name="submit" class="btn blue no-border-radius">update</button>
                            <button type="reset" class="btn default no-border-radius">Reset</button>
                              </div>
                              </div>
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

		<!-- /Important Note about page -->
		  </div>
        </section>
      </div>
	  
	
</script>
<?php include_once($_SERVER['DOCUMENT_ROOT']."/admin/footer.php"); ?>

 <?php
}

	 ?>
	 
	  <script>
		  $(document).ready(function() {
			$('#temp_data').summernote({
			  height: 200 // Set the height to 300 pixels
			});
		  });
</script>
	