<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Send Mail/Greeting Email Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
	  	  
	  if (isset($_POST['submit']))
         {
		
		$qrytransv="select * from user_lead where company='".$_SESSION['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
	  $rowtransv = mysql_num_rows($rstransv);
	  if($rowtransv > 0)
	  {
	  $qryupdate = "update user_lead set lead_add_email='".mysql_real_escape_string($_POST['editor1'])."',lead_add_email_id='".mysql_real_escape_string($_POST['f_email'])."',lead_add_email_sub='".mysql_real_escape_string($_POST['subject'])."' where company='".$_SESSION['company']."'";
	  $result = mysql_query($qryupdate, $db) or die(mysql_error($db));
	  }
	  else
	  {
	  $qryupdate = "insert into user_lead (lead_add_email,lead_add_email_id,lead_add_email_sub,company) values('".mysql_real_escape_string($_POST['editor1'])."','".mysql_real_escape_string($_POST['f_email'])."','".mysql_real_escape_string($_POST['subject'])."','".mysql_real_escape_string($_SESSION['company'])."')";
	  $result = mysql_query($qryupdate, $db) or die(mysql_error($db));
	  }
	  
	  if(isset($result))
	  {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Send Mail/Greeting Email/Greeting Email Saved', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

        print'<script>alert ("Greeting Email for new lead saved successfully");</script>';  
	  }
	  else
	  {
		print'<script>alert ("There is some error, please try again");</script>';
	  }
 
 
}
$qrytransv="select * from user_lead where company='".$_SESSION['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
	  $rowtransv1 = mysql_fetch_array($rstransv);
 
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
			<li><a href="send_email.php"><i class="fa fa-hand-o-up"></i>Send Email</a></li>
            <li class="active">Greeting Email (New Lead)</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Greeting Email (New Lead)</h1>
        </section>
        <!--BEGIN TAB SECTION-->
        <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                  <li class="">
                    <a href="send_email.php">Send Email</a>
                  </li>
                  <li class="">
                    <a href="welcome_note.php">Compose Welcome Note</a>
                  </li>
				  <li class="active">
                    <a href="new_lead_email.php">Greeting Email (New Lead)</a>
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
                          <i class="fa fa-gift"></i>Greeting Email (New Lead)
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form action="new_lead_email.php" class="horizontal-form" method="post">
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Sender Email ID</label>
                                  <input type="email" name="f_email" id="f_email" value="<?php echo $rowtransv1['lead_add_email_id']; ?>" class="form-control no-border-radius" placeholder="Sender Email ID" required>
								</div>
                              </div>
							  </div><!--/row-->
							  
							  <div class="row">
							  <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Subject</label>
                                  <input type="text" name="subject" id="subject" value="<?php echo $rowtransv1['lead_add_email_sub']; ?>" class="form-control no-border-radius" placeholder="Subject" required>
								</div>
                              </div>
							  </div><!--/row-->
							  
							  <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Compose Greeting Email</label>
								  <textarea class="ckeditor" name="editor1"><?php echo $rowtransv1['lead_add_email']; ?></textarea>
                                </div>
                              </div>
                              <!--/row-->
							  
                            </div>
                            
                           
                            <div class="form-actions right">
                              
                              <button type="submit" name="submit" class="btn blue no-border-radius">Greeting Email</button>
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