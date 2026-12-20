<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		  mysql_set_charset("utf8mb4");
		  
		  
		error_reporting(E_ALL);
		ini_set('display_errors', 1);


    visited($_SERVER['REMOTE_ADDR'], 'Visited:Push Alerts Management/Add Email Template Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
	  	  
	  if (isset($_POST['submit']))
         {
			 
			 

	  $qryupdate = "insert into alerts_email_template (template_name,text,subject,company_id) values('".$_POST['template_name']."','".mysql_real_escape_string($_POST['editor1'])."','".mysql_real_escape_string($_POST['subject'])."','".mysql_real_escape_string($_SESSION['company_id'])."')";
	  $result = mysql_query($qryupdate) or die(mysql_error());
	  
	  if(isset($result))
	  {
    visited($_SERVER['REMOTE_ADDR'], 'Added:Push Alerts Management/Added Email Template ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

        print'<script>alert ("Greeting Email saved successfully");window.location.href="email_template_stage.php?p=1";</script>';  
	  }
	  else
	  {
		print'<script>alert ("There is some error, please try again");window.location.href="email_template_stage.php?p=1";</script>';
	  }
 
 
}

	  
	  
	  


	  
	  
 
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 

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
          <h1>Add New E-mail Template </h1>
		  	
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
                          <i class="fa fa-gift"></i>Add New E-mail Template 
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form action="add_email_template.php" class="horizontal-form" method="post">
                          <div class="form-body">
                            <div class="row">
                                 <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label">Template Name</label>
                                        <input type="text" name="template_name" id="sender_name" value="" class="form-control no-border-radius" placeholder="Template name" required>
                                    </div>
                                </div>   
                               
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label">Subject</label>
                                        <input type="text" name="subject" id="subject" value="" class="form-control no-border-radius" placeholder="Subject" required>
                                    </div>
                                </div>
                            </div><!--/row-->
							 
                            <div class="row">
                              <div class="col-md-12">
                                <div class="form-group">
                                  <label class="control-label">Compose Greeting Email</label>
                                <textarea class="form-control"  name="editor1" id="summernote"></textarea>
                                </div>
                              </div>
                              <!--/row-->
							  
                            </div>
                            
                           
                            <div class="row">
                              <div class="col-md-12">
                            <div class="form-actions right" style="text-align:right;">
                              <button type="submit" name="submit" class="btn blue no-border-radius">Submit</button>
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
                        <h3 class="box-title">Important Note-</h3>
                    </div>
                    <div class="box-body">
This WhatsApp template is dynamic and supports the following variables only:
<h3>Lead Nurturing Template Variable</h3>
<ul>
<li>#lead_name-Name of the lead</li>
<li>#product_category-Category of the lead</li>  
<li>#product_service-Service of the lead</li>
<li>#lead_source-Source of the lead</li>
<li>#lead_status-status of the lead</li>
</ul>



⚠️ Please do not modify or add any other placeholders. These variables will be automatically replaced with actual lead data during message delivery.


                    </div>
                </div>
            </div>
        </div>
		<!-- /Important Note about page -->
		  </div>
        </section>
      </div>
	  
	  
	

 <?php include_once("footer.php"); ?>
 <?php
}

	 ?>     
	
