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


	  if (isset($_POST['submit'])){
     
      

    $api_key = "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";

    require '../sendgrid/vendor/autoload.php';
    $email = new \SendGrid\Mail\Mail();
    $email->setFrom($_POST['f_email'], $_POST['f_name']);
    $email->setSubject($_POST['subject']);
      
      if( $_POST['send_type'] == 'all'){
        
        if(!empty($_POST['status'])){
          $status2 = "";
          foreach ($_POST['status'] as $stat) {
             $status2 = $status2 ." '".$stat."',";
          }

          $status2 = rtrim($status2, ',');
          $qrytransv="SELECT email, person_name FROM `lead_info` WHERE `status` in ({$status2}) AND email != '' AND company = '".$_SESSION['company']."' AND status != '' group by email";
          $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
          while($rowre = mysql_fetch_assoc($rstransv)){
            
            $email->addTo($rowre['email'], $rowre['person_name']);
            $email->addContent(
                "text/html", $_POST['editor1']
            );
            $sendgrid = new \SendGrid($api_key);
            if( $sendgrid->send($email) ){
               //echo 'Mail sent';
            } else {
               // Error
            }
          }
        }


        if(!empty($_POST['customer'])){
          foreach ($_POST['customer'] as $u_email) {
            
            $email->addTo($u_email, "Name");
            $email->addContent(
                "text/html", $_POST['editor1']
            );
            $sendgrid = new \SendGrid($api_key);
            if( $sendgrid->send($email) ){
               //echo 'Mail sent';
            } else {
                // Error
            }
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
            $email->addTo($rowre['email'], $rowre['person_name']);
            $email->addContent(
                "text/html", $_POST['editor1']
            );
            $sendgrid = new \SendGrid($api_key);
            
            if( $sendgrid->send($email) ){
               // Mail sent
            } else {
               // Error
            }
          }
        }

      } else if( $_POST['send_type'] == 'customer' ){
        if(!empty($_POST['customer'])){
          foreach ($_POST['customer'] as $u_email) {
            $email->addTo($u_email, "Name");
            $email->addContent(
                "text/html", $_POST['editor1']
            );
            $sendgrid = new \SendGrid($api_key);
            
            if( $sendgrid->send($email) ){
               // mail send
            } else {
                // Error
            }
          }
        }
      }
    
    
    print'<script>alert ("Your Email sent successfully");</script>'; 
    echo "<script>window.location.assign('send_email.php?temp_id=".$_GET['temp_id']."');</script>";

          //die();
//            $qrytra2="select * from user where level='admin' and company='".$_SESSION['company']."'";
//            $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
//            $rst2 = mysql_fetch_array($rstr2);
/*
===== Old Code Here ====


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
		
==== Old Code Here #END ==
*/		 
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
<script src="https://code.jquery.com/jquery-3.4.1.js"></script>

<script type="text/javascript">
  $(document).ready(function () {
      $(".makeMultiple").CreateMultiCheckBox({ width: '400px', defaultText : 'Select Below', height:'250px' });
      $(".makeMultiple1").CreateMultiCheckBox({ width: '400px', defaultText : 'Select Below', height:'250px' });
  });
          $(document).ready(function () {
            $(document).on("click", ".MultiCheckBox", function () {
                var detail = $(this).next();
                detail.show();
            });

            $(document).on("click", ".MultiCheckBoxDetailHeader input", function (e) {
                e.stopPropagation();
                var hc = $(this).prop("checked");
                $(this).closest(".MultiCheckBoxDetail").find(".MultiCheckBoxDetailBody input").prop("checked", hc);
                $(this).closest(".MultiCheckBoxDetail").next().UpdateSelect();
            });

            $(document).on("click", ".MultiCheckBoxDetailHeader", function (e) {
                var inp = $(this).find("input");
                var chk = inp.prop("checked");
                inp.prop("checked", !chk);
                $(this).closest(".MultiCheckBoxDetail").find(".MultiCheckBoxDetailBody input").prop("checked", !chk);
                $(this).closest(".MultiCheckBoxDetail").next().UpdateSelect();
            });

            $(document).on("click", ".MultiCheckBoxDetail .cont input", function (e) {
                e.stopPropagation();
                $(this).closest(".MultiCheckBoxDetail").next().UpdateSelect();

                var val = ($(".MultiCheckBoxDetailBody input:checked").length == $(".MultiCheckBoxDetailBody input").length)
                $(".MultiCheckBoxDetailHeader input").prop("checked", val);
            });

            $(document).on("click", ".MultiCheckBoxDetail .cont", function (e) {
                var inp = $(this).find("input");
                var chk = inp.prop("checked");
                inp.prop("checked", !chk);

                var multiCheckBoxDetail = $(this).closest(".MultiCheckBoxDetail");
                var multiCheckBoxDetailBody = $(this).closest(".MultiCheckBoxDetailBody");
                multiCheckBoxDetail.next().UpdateSelect();

                var val = ($(".MultiCheckBoxDetailBody input:checked").length == $(".MultiCheckBoxDetailBody input").length)
                $(".MultiCheckBoxDetailHeader input").prop("checked", val);
            });

            $(document).mouseup(function (e) {
                var container = $(".MultiCheckBoxDetail");
                if (!container.is(e.target) && container.has(e.target).length === 0) {
                    container.hide();
                }
            });
        });

        var defaultMultiCheckBoxOption = { width: '400px', defaultText: 'Select Below', height: '200px' };

        jQuery.fn.extend({
            CreateMultiCheckBox: function (options) {

                var localOption = {};
                localOption.width = (options != null && options.width != null && options.width != undefined) ? options.width : defaultMultiCheckBoxOption.width;
                localOption.defaultText = (options != null && options.defaultText != null && options.defaultText != undefined) ? options.defaultText : defaultMultiCheckBoxOption.defaultText;
                localOption.height = (options != null && options.height != null && options.height != undefined) ? options.height : defaultMultiCheckBoxOption.height;

                this.hide();
                this.attr("multiple", "multiple");
                var divSel = $("<div class='MultiCheckBox'>" + localOption.defaultText + "<span class='k-icon k-i-arrow-60-down'><svg aria-hidden='true' focusable='false' data-prefix='fas' data-icon='sort-down' role='img' xmlns='http://www.w3.org/2000/svg' viewBox='0 0 320 512' class='svg-inline--fa fa-sort-down fa-w-10 fa-2x'><path fill='currentColor' d='M41 288h238c21.4 0 32.1 25.9 17 41L177 448c-9.4 9.4-24.6 9.4-33.9 0L24 329c-15.1-15.1-4.4-41 17-41z' class=''></path></svg></span></div>").insertBefore(this);
                divSel.css({ "width": localOption.width });

                var detail = $("<div class='MultiCheckBoxDetail'><div class='MultiCheckBoxDetailHeader'><input type='checkbox' class='mulinput' value='-1982' /><div>Select All</div></div><div class='MultiCheckBoxDetailBody'></div></div>").insertAfter(divSel);
                detail.css({ "width": parseInt(options.width) + 10, "max-height": localOption.height });
                var multiCheckBoxDetailBody = detail.find(".MultiCheckBoxDetailBody");

                this.find("option").each(function () {
                    var val = $(this).attr("value");

                    if (val == undefined)
                        val = '';

                    multiCheckBoxDetailBody.append("<div class='cont'><div><input type='checkbox' class='mulinput' value='" + val + "' /></div><div>" + $(this).text() + "</div></div>");
                });

                multiCheckBoxDetailBody.css("max-height", (parseInt($(".MultiCheckBoxDetail").css("max-height")) - 28) + "px");
            },
            UpdateSelect: function () {
                var arr = [];

                this.prev().find(".mulinput:checked").each(function () {
                    arr.push($(this).val());
                });

                this.val(arr);
            },
        });
</script>


<style type="text/css">
      .MultiCheckBox {
            border:1px solid #e2e2e2;
            padding: 5px;
            border-radius:4px;
            cursor:pointer;
        }

        .MultiCheckBox .k-icon{ 
            font-size: 15px;
            float: right;
            font-weight: bolder;
            margin-top: -7px;
            height: 10px;
            width: 14px;
            color:#787878;
        } 

        .MultiCheckBoxDetail {
            display:none;
            position:absolute;
            border:1px solid #e2e2e2;
            overflow-y:hidden;
            z-index: 999999;
            background-color: #fff;
        }

        .MultiCheckBoxDetailBody {
            overflow-y:scroll;
        }

            .MultiCheckBoxDetail .cont  {
                clear:both;
                overflow: hidden;
                padding: 2px;
            }

            .MultiCheckBoxDetail .cont:hover  {
                background-color:#cfcfcf;
            }

            .MultiCheckBoxDetailBody > div > div {
                float:left;
            }

        .MultiCheckBoxDetail>div>div:nth-child(1) {
        
        }

        .MultiCheckBoxDetailHeader {
            overflow:hidden;
            position:relative;
            height: 28px;
            background-color:#3d3d3d;
        }

            .MultiCheckBoxDetailHeader>input {
                position: absolute;
                top: 4px;
                left: 3px;
            }

            .MultiCheckBoxDetailHeader>div {
                position: absolute;
                top: 5px;
                left: 24px;
                color:#fff;
            }
    </style>