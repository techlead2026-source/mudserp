<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Send email Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
	  
	  
	  if (isset($_POST['submit']))
         {
			 $qrytra2="select * from user where level='admin' and company='".$_SESSION['company']."'";
      $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
      $rst2 = mysql_fetch_array($rstr2);
	  $from_name = $_SESSION['company'];
	  $from_mail = $_POST['f_email'];
	  $header = "From: ".$from_name." <".$from_mail.">\r\n";
	  $subject = $_POST['subject'];
	  $message = $_POST['editor1']; 

		$qrytransv="select * from lead_info where status like '".$_POST['status']."' and company='".$_SESSION['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      while($rowre = mysql_fetch_assoc($rstransv))
	  {
	  $to = $rowre['email'];
	  
		//echo $to;
		$headers .= "Content-type: text/html\r\n";
		mail($to,$subject,$message,$headers);
	  } 
		 
visited($_SERVER['REMOTE_ADDR'], 'Email Sent', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  


    print'<script>alert ("Your Email sent successfully");</script>';  
 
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
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			<li><a href="index.php">Marketing & Sales</a></li>
			<li class="active">Email Notification</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Email Notification to Customers/Prospects</h1>
        </section>
        <!--BEGIN TAB SECTION-->
        <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                
                <li class="">
                    <a href="new_lead_email.php">Greeting Email(New Lead)</a>
                  </li>
                <li class="">
                    <a href="welcome_note.php">Compose Welcome Note</a>
                  </li>
                  <li class="active">
                    <a href="send_email.php">Email Notification</a>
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
                          <i class="fa fa-gift"></i>Email Notification
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form action="send_email.php" class="horizontal-form" method="post">
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Select Lead Customer</label>
                                  <select name="status" id="status" class="form-control no-border-radius" required>
									<option value="">Select Lead Customer</option>
									<option value="%">To All Leads</option>
									<option>New Lead</option>
								<option>Not contacted</option>
								<option>Not interested</option>
								<option>Contacted</option>
								<option>Confirm</option>
								<option>Possible</option>
								<option>Attempted to contact</option>
								<option>To be Contacted later</option>
								<option>Quotation Sent</option>
								<option>Junk Lead</option>
								<option>Lost Lead</option>
								<option>Converted</option>
									</select>
                                </div>
                              </div>
							  </div><!--/row-->
							  <div class="row">
							   <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Sender Email ID</label>
                                  <input type="email" name="f_email" id="f_email" class="form-control no-border-radius" placeholder="Sender Email ID" required>
								</div>
                              </div>
                              </div>
							  
							   <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Subject</label>
                                  <input type="text" name="subject" id="subject" class="form-control no-border-radius" placeholder="Subject" required>
								</div>
                              </div>
							  </div><!--/row-->
							  <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Compose Mail</label>
								  <textarea class="ckeditor" name="editor1"></textarea>
                                </div>
                              </div>
                              							 
                            </div><!--/row-->
                            
                           
                            <div class="row">
                              <div class="col-md-6">
                            <div class="form-actions right" style="text-align:right;">
                              <button type="submit" name="submit" class="btn blue no-border-radius"> Send Email</button>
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
		1.	This option plays great role to retain or maintain customers &amp; remain connected with old prospects who were not got converted.
		<br>2.	Enterprise can share new product info/festival wishes etc to listed prospects.
		</div>
		</div>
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