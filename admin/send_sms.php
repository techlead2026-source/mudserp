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
                  $qrytransv="select * from sms_templates where  sno =$temp_sno and comp_id in ('".$comp_li."')"; 
                   $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
                   while($rowre = mysql_fetch_assoc($rstransv))
                     {
                     $temp_data= $rowre['content']; 
                     } 
                  }
                  
//                  =================
                  function sms_len($message){
                      $sms_cou = (int) strlen($message);//mb_strlen($message); 
                        $sms_count =$sms_cou/160;
                        if( $sms_cou <= 160)
                        {
                            $sms_count1 = 1;
                        }
                        if($sms_cou > 160 && $sms_cou <= 50000)
                        { 
                            $sms_count1 =ceil($sms_cou/153); 
                        } 
                        return $sms_count1;
                  }
//                  =================
	  	  $customer_list='';
     $qrytransv="select * from customer where contact!='' and company_id='".$_SESSION['company_id']."'";
   //        $qrytransv="select  person_name,email from lead_info where company='".$_SESSION['company']."' group by email";
           $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
           while($rowre = mysql_fetch_assoc($rstransv))
             {
             $customer_list .= '<option value="'.$rowre['contact'].'">'.$rowre['name'].'</option> '; 
             } 
           $qry_comp="select * from company_config_setting where comp_id='".$_SESSION['company_id']."'";
           $rs_comp = mysql_query($qry_comp, $db) or die (mysql_error($db));
           while($rowr = mysql_fetch_assoc($rs_comp))
             {
               $sender =$rowr['sender_id'];
               $password =$rowr['password'];
               $username =$rowr['user_id'];
               $api =$rowr['api_url'];
             } 
//            $api = str_replace("[@username]",$username,$api);
//            $api = str_replace("[@password]",$password,$api);
//            $api = str_replace("[@sender]",$sender,$api);
             $sms_bal=0;
         $qrybal="select (sum(cr)-sum(dr)) as total_sms from sms_balance where comp_id='".$_SESSION['company_id']."'";
           $rst_bal = mysql_query($qrybal, $db) or die (mysql_error($db));
           while($rowre = mysql_fetch_assoc($rst_bal))
             {
             $sms_bal = $rowre['total_sms'];
             }
	  if (isset($_POST['submit']))
         {
            $from_name = $_SESSION['company'];
            $from_mail = $_POST['f_email'];
            $subject = $_POST['subject'];
            $message = $_POST['editor1']; 
            if($_POST['customer'] !=''){
                $total_len=0;
                $qrytransv="select * from customer where contact like '".$_POST['customer']."' and contact !='' and company_id='".$_SESSION['company_id']."'";
                $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
                while($rowre = mysql_fetch_assoc($rstransv))
                    {
                    $phone_no = $rowre['contact'];
                    $cus_name = $rowre['name'];                     
                    $message1 = str_replace("#cust_name", $cus_name, $message); 
                    $message = urlencode($message);
                    $total_len +=sms_len($message1);
                    $send_array[]= array('phone'=>$phone_no,'cus_msg'=>$message1);
//                    $api = str_replace("[@number]",$phone_no,$api);
//                    $api = str_replace("[@msg]",$message,$api);
                    $url=$api;
                    //send_sms($url);
                    
                    }
                    echo "<br>==============<br>";  echo "Total SMS :".$total_len;
//                     echo "<br>";
                     $send_api="http://borgcrm.in/bulk_sms/ajax_templates.php";
                      if($sms_bal >= $total_len) {
                     bulk_sms($send_api,$api,$sender,$username,$password,$send_array);
                      $query1="INSERT INTO `sms_balance` (`sno`, `comp_id`, `cr`, `dr`) VALUES (NULL, '".$_SESSION['company_id']."', '0', '".$total_len."');";
                    $rstrans = $conn->query($query1);
                     $xyz ="select_sms.php";
    print'<script>alert ("Your SMS sent successfully");</script>';  
 echo "<script language=javascript>window.location = '$xyz'</script>";  
                      }
                      else{
                    $xyz ="select_sms.php";
                    print'<script>alert ("You have insufficient balance");</script>';  
                    echo "<script language=javascript>window.location = '$xyz'</script>";    
                }
            }else{
                $qrytransv="select * from lead_info where status like '".$_POST['status']."' and contact!='' and company='".$_SESSION['company']."'";
                $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
                while($rowre = mysql_fetch_assoc($rstransv))
                    {
                        $cus_name = $rowre['person_name'];
                        $phone_no = $rowre['contact'];                     
                        $message = str_replace("#cust_name", $cus_name, $message); 
                        $message = urlencode($message);
                        $api = str_replace("[@number]",$phone_no,$api);
                        $api = str_replace("[@msg]",$message,$api);
                        $url=$api;


                        // die;
                        //send_sms($url);
                         
                    }   usleep(10);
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
			<li class="active">Compose Messages</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Compose Messages</h1>
        </section>
        
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Compose Messages
                          
                        </div><div class="pull-right" style="padding-right:35px";><p style="padding: 11px 0px 0px;"><strong>Available SMS Balance : <?php echo $sms_bal; ?></strong></p></div>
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
                        <form action="send_sms.php" class="horizontal-form" method="post">
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Select Messaging List Type</label>
                                    <select id="send_type" onchange="change_type();" class="form-control no-border-radius">
                                        <option value="all">Customer + Lead List Both </option>
                                        <option value="lead">Lead List Only</option>
                                        <option value="customer">Customer List Only</option>
                                    </select>
                                </div>
                              </div>
                               
                              </div>
                              <div class="row">
                              <div class="col-md-4" id="list_customer">
                                <div class="form-group">
                                  <label class="control-label">Select Customer</label>
                                    <select name="customer" id="customer" class="form-control no-border-radius" >
                                        <option value="">Select Customer</option>
                                        <option value="%">To Entire Customer List</option> 
                                        <?php echo $customer_list; ?>
                                    </select>
                                </div>
                              </div>
                              <div class="col-md-4" id="lead_customer">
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
                            <div class="col-md-4">
                                <div class="form-group">
                                  <label class="control-label">Sender ID</label>
                                  <input type="email" name="f_email" readonly="" value="<?php echo $sender;?>" class="form-control no-border-radius" placeholder="Sender ID" required>
								</div>
                            </div>
                              </div>
							  
							   
							  <div class="row">
                              <div class="col-md-12">
                                <div class="form-group">
                                  <label class="control-label">Compose Text Message ( Note: Don't Change #Cust_Name Variable as it will pick up your customer name)</label>
                                    <textarea class="form-control" rows="7" id="temp_data" name="editor1"><?php echo $temp_data; ?></textarea>
                                </div>
                                   <div class="btn-group btn-group-xs text-left" id="cnt1">                                
                                    <button type="button" id="char_count1" class="btn btn-default"><i class="fa fa-font"></i> 0</button>
                                    <button type="button" id="sms_count1" class="btn btn-default"><i class="fa fa-envelope"></i> 1</button>
                                </div>

                              </div>
                              							 
                            </div><!--/row-->
                            
                           
                            <div class="row">
                            <div class="form-actions right" style="text-align:right;">
                              <button type="submit" name="submit" class="btn blue no-border-radius"> Send SMS</button>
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
		1. This option plays great role to retain or maintain customers &amp; remain connected with old prospects who were not got converted. 
                2. Enterprise can share new product info/festival wishes etc to listed prospects.
		</div>
		</div>
		</div>
		</div>
		<!-- /Important Note about page --> 
		  </div>
        </section>
      </div>
      <script>
           sms_cnt();
           $(document).ready(function(){ 
        $('#temp_data').keyup(function(){     
                var msg='';
                var sms1=0;
               sms_cnt();
                  
            });    
        });
          function sms_cnt(){
                var str = document.getElementById("temp_data").value; 
              $.post('text_sms_count.php', {smstext:str}, function(result){
                msg = result.sms_len;
                sms1= result.msg_count;           
                if(msg>0)
                {
                    $('#char_count1').html('<i class="fa fa-font"></i> '+msg);
                    $('#sms_count1').html('<i class="fa fa-envelope"></i> '+sms1); 
                }
                else{
                    $('#char_count1').html('<i class="fa fa-font"></i> 0');
                    $('#sms_count1').html('<i class="fa fa-envelope"></i> 1'); 
                }
            });
          }
      </script>
<!--	  <script src="//cdn.ckeditor.com/4.5.7/full/ckeditor.js"></script>-->
<!----------------------- End : Your page Content ----------------------->
 <?php include_once("footer.php"); ?>
 <?php
}

	 ?>