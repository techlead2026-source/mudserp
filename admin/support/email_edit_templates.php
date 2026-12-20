<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Send Mail/Greeting Email Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
	  	  
	  if (isset($_POST['submit']))
         {
		
		$qrytransv="select * from stage_email_template where sno = '".$_GET['id']."' and company_id='".$_SESSION['company_id']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
	  $rowtransv = mysql_num_rows($rstransv);
	  if($rowtransv > 0)
	  {
	  $qryupdate = "update stage_email_template set text='".mysql_real_escape_string($_POST['editor1'])."',template_name = '".$_POST['template_name']."' ,sender_email='".mysql_real_escape_string($_POST['f_email'])."',sender_name='".mysql_real_escape_string($_POST['sender_name'])."',subject='".mysql_real_escape_string($_POST['subject'])."'  where sno = '".$_GET['id']."' and company_id='".$_SESSION['company_id']."'";
	  $result = mysql_query($qryupdate, $db) or die(mysql_error($db));
	  }
	  
	  
	  if(isset($result))
	  {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Send Mail/Greeting Email/Greeting Email Saved', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

        print'<script>alert ("Greeting Email for Updated successfully");</script>';  
	  }
	  else
	  {
		print'<script>alert ("There is some error, please try again");</script>';
	  }
 
 
}
$qrytransv="select * from stage_email_template where sno= '".$_GET['id']."' and company_id='".$_SESSION['company_id']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
	  $rowtransv1 = mysql_fetch_array($rstransv);
 
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//==============================================================// 

 ?>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
     
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			      <li><a href="#">Set Notification Email</a></li>
            <li class="active">Stage Email</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Stage Email</h1>
        </section>
        <!--BEGIN TAB SECTION-->
        <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
               <!--  <ul class="nav nav-tabs">
                  <li class="active">
                    <a href="set_notification_email.php">Stage Email</a>
                  </li>
                  <li class="">
                    <a href="welcome_note.php">Compose Welcome Note</a>
                  </li>
                  <li class="">
                    <a href="set_not_track_order.php">Track Order Email</a>
                  </li>
                  
                </ul> -->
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
                          <i class="fa fa-gift"></i>Stage Email
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form action="email_edit_templates.php?id=<?php echo $_GET['id'] ?>" class="horizontal-form" method="post">
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="control-label">Template Name</label>
                                        <input readonly type="text" name="template_name" id="template_name" value="<?php echo $rowtransv1['template_name']; ?>" class="form-control no-border-radius" hidden placeholder="Sender Name" required>
                                    </div>
                                </div>
                                 <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">Sender Name</label>
                                        <input type="text" name="sender_name" id="sender_name" value="<?php echo $rowtransv1['sender_name']; ?>" class="form-control no-border-radius" placeholder="Sender Name" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">Sender Email ID</label>
                                        <input type="email" name="f_email" id="f_email" value="<?php echo $rowtransv1['sender_email']; ?>" class="form-control no-border-radius" placeholder="Sender Email ID" required>
                                    </div>
                                </div>
                               
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label">Subject</label>
                                        <input type="text" name="subject" id="subject" value="<?php echo $rowtransv1['subject']; ?>" class="form-control no-border-radius" placeholder="Subject" required>
                                    </div>
                                </div>
                            </div><!--/row-->
							 
                            <div class="row">
                              <div class="col-md-12">
                                <div class="form-group">
                                  <label class="control-label">Compose Greeting Email</label>
                                <textarea class="ckeditor" name="editor1"><?php echo $rowtransv1['text']; ?></textarea>
                                </div>
                              </div>
                              <!--/row-->
							  
                            </div>
                            
                           
                            <div class="row">
                              <div class="col-md-12">
                            <div class="form-actions right" style="text-align:right;">
                              <button type="submit" name="submit" class="btn blue no-border-radius">Update</button>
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
        <div class="row">
        <div class="col-md-12">
		<div class="box box-default no-border-radius">
		<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title">User Guidelines:</h3>
		</div>
		<div class="box-body" >
		1.	This mail allows enterprise to share basic information about company &amp; products by admin/super Greeting mail is very effective to have positive impression on prospect/lead after having sort of conversation user.
		<br>2.	We need to set content of the Greeting Email &amp; would be delivered to prospect automatically when sales person submit “Add New Lead” form.
		<br>3.	Email alerts to be activated given in the setting on the right top by admin/super user.
		</div>
		</div>
		</div>
		</div>
		<!-- /Important Note about page -->
		  </div>
        </section>
      </div>

<!----------------------- End : Your page Content ----------------------->

<style>
/*
 * Common CSS me #cke_1_contents = 120px !important hai.
 * Sirf is page par usko override kar rahe hain.
 */
#cke_1_contents {
    height: 400px !important;
    min-height: 400px !important;
}
</style>

<script src="//cdn.ckeditor.com/4.5.7/full/ckeditor.js"></script>

<script>
var editor = CKEDITOR.replace('editor1', {

    // Email template ka HTML/CSS preserve rahe
    allowedContent: true,
    fullPage: true,

    autoParagraph: false,
    fillEmptyBlocks: false,

    entities: false,
    entities_latin: false,
    entities_greek: false
});
</script>
 <?php include_once("footer.php"); ?>
 <?php
}

	 ?>