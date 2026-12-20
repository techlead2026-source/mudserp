<!DOCTYPE html>
<?php
include_once('chklogin.php');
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
     $qrytransv="select * from customer where email!='' and company_id='".$_SESSION['company_id']."'";
   //        $qrytransv="select  person_name,email from lead_info where company='".$_SESSION['company']."' group by email";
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
	  if (isset($_POST['submit']))
         {
//            $qrytra2="select * from user where level='admin' and company='".$_SESSION['company']."'";
//            $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
//            $rst2 = mysql_fetch_array($rstr2);
            
            $from_name = $_SESSION['company'];
            $from_mail = $_POST['f_email'];
            $header = "From: ".$from_name." <".$from_mail.">\r\n";
            $subject = $_POST['subject'];
            $message = $_POST['editor1']; 
            if($_POST['customer'] !=''){
               $qrytransv="select * from customer where email like '".$_POST['customer']."' and email!='' and company_id='".$_SESSION['company_id']."'";
                $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
                $new_total=mysql_num_rows($rstransv);
//                $email_bal;
                //echo "<br>KKR<br>";
                if($email_bal >= $new_total) {
//                    ------------------
                    $query1="INSERT INTO `email_balance` (`sno`, `comp_id`, `cr`, `dr`) VALUES (NULL, '".$_SESSION['company_id']."', '0', '".$new_total."');";
                    $rstrans = $conn->query($query1);
//                    ------------------
                    while($rowre = mysql_fetch_assoc($rstransv))
                    {
                     $e_mail = $rowre['email'];
                       $cus_name = $rowre['name'];
                     
                        $message = str_replace("#cust_name", $cus_name, $message); 
                      send_mail($message,$subject,$e_mail,$from_mail,$from_name);
                      usleep(100);
                    } 
                    $xyz ="select_templates.php";
                    print'<script>alert ("Your Email sent successfully");</script>';  
                    echo "<script language=javascript>window.location = '$xyz'</script>";    
                }else{
                    $xyz ="select_templates.php";
                    print'<script>alert ("You have insufficient balance");</script>';  
                    echo "<script language=javascript>window.location = '$xyz'</script>";    
                }
                
            }else{
               $qrytransv="select * from lead_info where status like '".$_POST['status']."' and email!='' and company='".$_SESSION['company']."'";
                $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
                 $new_total=mysql_num_rows($rstransv);
                 if($email_bal >= $new_total) {
//                    ------------------
                    $query1="INSERT INTO `email_balance` (`sno`, `comp_id`, `cr`, `dr`) VALUES (NULL, '".$_SESSION['company_id']."', '0', '".$new_total."');";
                    $rstrans = $conn->query($query1);
                    
                    while($rowre = mysql_fetch_assoc($rstransv))
                    {
                      $e_mail = $rowre['email'];
                      $cus_name = $rowre['person_name'];
                    $message = str_replace("#cust_name", $cus_name, $message); 
                          //echo $to;
          //		$headers .= "Content-type: text/html\r\n";
          //		mail($to,$subject,$message,$headers);
                      send_mail($message,$subject,$e_mail,$from_mail,$from_name);
                       usleep(100);
                    }  
                    $xyz ="select_templates.php";
                    print'<script>alert ("Your Email sent successfully");</script>';  
                    echo "<script language=javascript>window.location = '$xyz'</script>";    
                 }
                 else{
                      $xyz ="select_templates.php";
                    print'<script>alert ("You have insufficient balance");</script>';  
                    echo "<script language=javascript>window.location = '$xyz'</script>"; 
                 }
                
            }
		
		 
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
     <!---   <section class="tab-sec">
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
        </section> --->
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
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Select Mailing List Type</label>
                                    <select id="send_type" onchange="change_type();" class="form-control no-border-radius">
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
                                    <select name="customer" id="customer" class="form-control no-border-radius" >
                                        <option value="">Select Customer</option>
                                        <option value="%">To Entire Customer List</option> 
                                        <?php echo $customer_list; ?>
                                    </select>
                                </div>
                              </div>
                              <div class="col-md-6" id="lead_customer">
                                <div class="form-group">
                                  <label class="control-label">Select Lead Status</label>
                                  <select name="status" id="status" class="form-control no-border-radius" >
									<option value="">Select Lead Customer</option>
									<option value="%">To Entire Leads List</option>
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
<!--								<option>Converted</option>-->
									</select>
                                </div>
                              </div>
                            
                              </div>
							  
							   <div class="row">
                                                               <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Sender Email ID</label>
                                  <input type="email" name="f_email" id="f_email" class="form-control no-border-radius" placeholder="Sender Email ID" required>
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
      <script>
          function get_temp(obj)
{
   var pat = $(obj).val();
//   var pat = $("#temp_type").val();
//   var pat2 = '#'+$(obj).data('id');
    $.post('ajax_templates.php', {temp_name:pat}, function(result){            
           $("#temp_data").html(result);
        });
}
//      function get_temp(obj)
//        {
//           var pat = $(obj).val();
//            $.post('ajax_templates.php', {temp_name:pat}, function(result){            
//            $("#temp_data").val(result);
//            }
//        }
      </script>
	  <script src="//cdn.ckeditor.com/4.5.7/full/ckeditor.js"></script>
<!----------------------- End : Your page Content ----------------------->
 <?php include_once("footer.php"); ?>
 <?php
}

	 ?>