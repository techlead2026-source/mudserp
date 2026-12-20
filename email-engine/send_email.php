<!DOCTYPE html>
<?php
include_once('../chklogin.php');
$menu_active = 'select_template';
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited:Send email Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
	  	  $temp_list='';
	  	  $temp_data='';
                  if($_REQUEST['temp_id'] !='') {
                     $temp_sno= $_REQUEST['temp_id'];
                     $comp_list =array('0',$_SESSION['company_id']);
                  $comp_li =implode("','", $comp_list);
                  $qrytransv="select * from email_templates where  sno =$temp_sno and comp_id in ('".$comp_li."')"; 
                   $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
                   while($rowre = mysql_fetch_assoc($rstransv))
                     {
                     $temp_data= $rowre['content']; 
                     } 
                  }
	  	  $customer_list='';
     $qrytransv="select * from customer where email!='' and company_id='".$_SESSION['company_id']."' GROUP BY email order by name asc";

           $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
           while($rowre = mysql_fetch_assoc($rstransv))
             {
             $customer_list .= '<option value="'.$rowre['email'].'">'.$rowre['name'].'</option> '; 
             } 
             $email_bal=0;
         $qrybal="select (sum(cr)-sum(dr)) as total_email from email_balance where comp_id='".$_SESSION['company_id']."'";
           $rst_bal = mysql_query($qrybal, $db) or die (mysql_error($db));
           while($rowre = mysql_fetch_assoc($rst_bal))
             {
             $email_bal = $rowre['total_email'];
             } 
	   $email_bal;

     if( $email_bal <= 0 ){
        print'<script>alert ("Your do not have Sufficient Balance");</script>'; 
        echo "<script>window.location.assign('select_templates.php');</script>";
     }


	  if (isset($_POST['submit'])){
     
      print_r($_POST);

    $api_key = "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";

    $mail_count = 0;
    $emails=array();
      
      if( $_POST['send_type'] == 'all'){
        
        if(!empty($_POST['status'])){
          $status2 = "";
          foreach ($_POST['status'] as $stat) {
             $status2 = $status2 ." '".$stat."',";
          }

          $status2 = rtrim($status2, ',');
          echo $qrytransv="SELECT email, person_name FROM `lead_info` WHERE `status` in ({$status2}) AND email != '' AND company = '".$_SESSION['company']."' AND status != '' group by email";
          $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
          while($rowre = mysql_fetch_assoc($rstransv)){
            $mail_count = $mail_count + 1;
            $emails += [ $rowre['email'] => $rowre['person_name'] ];
          }
        }


        if(!empty($_POST['customer'])){
          foreach ($_POST['customer'] as $u_email) {
            $mail_count = $mail_count + 1;
            $emails += [ $u_email => "Name" ];
          }
        }


      } else if( $_POST['send_type'] == 'lead'){
        if(!empty($_POST['status'])){
          $status1 = "";
          foreach ($_POST['status'] as $status) {
             $status1 = $status1 ." '".$status."',";
          }

          $status1 = rtrim($status1, ',');
          $qrytransv="SELECT email, person_name FROM `lead_info` WHERE `status` in ({$status1}) AND email != '' AND company = '".$_SESSION['company']."' AND status != '' group by email";
          $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
          while($rowre = mysql_fetch_assoc($rstransv)){
            $mail_count = $mail_count + 1;
            $emails += [ $rowre['email'] => $rowre['person_name'] ];
          }
        }

      } else if( $_POST['send_type'] == 'customer' ){
        if(!empty($_POST['customer'])){
          foreach ($_POST['customer'] as $u_email) {
            $mail_count = $mail_count + 1;
            $emails += [ $u_email => "Name" ];
          }
        }
      }


      require '../../sendgrid/vendor/autoload.php';
      $email = new \SendGrid\Mail\Mail(); 
      $email->setFrom($_POST['f_email'], $_POST['f_name']);
      $tos = $emails;
      $email->addTos($tos);
      $email->setSubject($_POST['subject']);
      $email->addContent(
          "text/html", $_POST['editor1']
      );
      $sendgrid = new \SendGrid($api_key);
      if( $sendgrid->send($email) ){
          print'<script>alert ("Your Email sent successfully");</script>';
      } else {
          print'<script>alert ("Your Email Not sent successfully");</script>';
      }

      $query1="INSERT INTO `email_balance` (`comp_id`, `cr`, `dr`) VALUES ( '".$_SESSION['company_id']."', '0', '".$mail_count."');";
      $rstrans = $conn->query($query1);
    
    
     
    echo "<script>window.location.assign('send_email.php?temp_id=".$_POST['temp_id']."');</script>";

          	 
visited($_SERVER['REMOTE_ADDR'], 'Email Sent', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  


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
		<!---	<li><a href="index.php">Marketing & Sales</a></li>  -->
			<li class="active">Compose E-mail</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Compose E-mail</h1>
        </section>
        <!--BEGIN TAB SECTION-->
     
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Compose E-mail
                        </div>
                          <div class="pull-right" style="padding-right:35px";><p style="padding: 11px 0px 0px; font-size:14px"><strong>Available E-mail Balance : <?php echo $email_bal; ?></strong></p></div>
                          <script>
                          function change_type()
                            {
                      var cus_type=document.getElementById("send_type").value;  
                      if(cus_type == 'lead')
                        {
                            $('#lead_customer').show(); 
                            $('#list_customer').hide(); 
                        }
                      else if(cus_type == 'customer')
                        {
                          $('#list_customer').show();   
                          $('#lead_customer').hide();   
                        } else{
                           $('#list_customer').show(); 
                           $('#lead_customer').show(); 
                        }
                            }
                          </script>
<!--                          <div class="pull-right">
                              
                          </div>-->
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form action="send_email.php" class="horizontal-form" method="post">
                          <input type="hidden" name="temp_id" value="<?=$_GET['temp_id']?>">
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Select Mailing List Type</label>
                                    <select id="send_type" name="send_type" onchange="change_type();" class="form-control no-border-radius">
                                        <option value="all">Customer + Lead List Both</option>
                                        <option value="lead">Lead List Only</option>
                                        <option value="customer">Customer List Only</option>
                                    </select>
                                </div>
                              </div>
                               
                              </div>
                              <div class="row">
                              <div class="col-md-6" id="list_customer">
                                <div class="form-group">
                                  <label class="control-label">Select Customer</label>
                                    <select  name="customer[]" class="form-control no-border-radius makeMultiple" >
                                      <option value="">Select Customer</option>
                                        <?php echo $customer_list; ?>
                                    </select>
                                </div>
                              </div>
                              <div class="col-md-6" id="lead_customer">
                                <div class="form-group">
                                  <label class="control-label">Select Lead Status</label>
                                  <select name="status[]" class="form-control no-border-radius makeMultiple1" >
                  <option value="">Select Lead</option>
									<option value="New Lead">New Lead</option>
  								<option value="Not contacted">Not contacted</option>
  								<option value="Not interested">Not interested</option>
  								<option value="Contacted">Contacted</option>
  								<option value="Confirm">Confirm</option>
  								<option value="Possible">Possible</option>
  								<option value="Attempted to contact">Attempted to contact</option>
  								<option value="To be Contacted later">To be Contacted later</option>
  								<option value="Quotation Sent">Quotation Sent</option>
  								<option value="Junk Lead">Junk Lead</option>
  								<option value="Lost Lead">Lost Lead</option>
    							<option value="Converted">Converted</option>
									</select>
                                </div>
                              </div>
                            
                              </div>
							  
							   <div class="row">
                
                <div class="col-md-6">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                          <label class="control-label">Sender Email ID</label>
                          <input type="email" name="f_email" id="f_email" class="form-control no-border-radius" placeholder="Sender Email ID" required>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                          <label class="control-label">Sender Name</label>
                          <input type="text" name="f_name"  class="form-control no-border-radius" placeholder="Sender Name" required>
                      </div>
                    </div>
                  </div>
                                
                              </div>
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Subject</label>
                                  <input type="text" name="subject" id="subject" class="form-control no-border-radius" placeholder="Subject" required>
								</div>
                              </div>
							  </div><!--/row-->
							  <div class="row">
                              <div class="col-md-12">
                                <div class="form-group">
                                  <label class="control-label">Compose Your E-Mail ( Note: Don't Change #Cust_Name Variable as it will pick up your customer name)</label>
                                    <textarea class="ckeditor" id="temp_data" name="editor1"><?php echo $temp_data; ?></textarea>
                                </div>
                              </div>
                              							 
                            </div><!--/row-->
                            
                           
                            <div class="row">
                            <div class="form-actions right" style="text-align:right;">
                              <button type="submit" name="submit" class="btn blue no-border-radius"> Send Email</button>
                            <button type="reset" class="btn default no-border-radius">Reset</button>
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
<link rel="stylesheet" type="text/css" href="multiselect.css">
 <?php include_once("footer.php"); ?>
 <?php
}

	 ?>
<script src="https://code.jquery.com/jquery-3.4.1.js"></script>
<script src="multiselect.js"></script>


