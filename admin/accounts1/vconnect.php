<?php
include_once('chklogin.php');
if ($val==1)
    {
		visited($_SERVER['REMOTE_ADDR'], 'Visited Admin Dashboard /user security page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
			
		$tday=date("Y-m-d");
		$yday=date("Y-m-d",strtotime("-1 days"));
		//------------------- CUSTOMER LIST -----------------1---//
		  $qry_cus="select * from customer where userid<>'' and company_id='".$_SESSION['company_id']."'";
		  $rs_cus = mysql_query($qry_cus, $db) or die (mysql_error($db));
		  $customer='';
		  while($row_cus = mysql_fetch_assoc($rs_cus))
		  {
            $customer .= "<option value=".$row_cus['email'].">".$row_cus['userid']."</option>";
		  }  
		//-------------------------------------------------------// 
		
		//------------------- SERVICES LIST -----------------2---//
		  $qry_ser="select service from services where company_id='".$_SESSION['company_id']."'";
		  $rs_ser = mysql_query($qry_ser, $db) or die (mysql_error($db));
		  $service='';
		  while($row_ser = mysql_fetch_assoc($rs_ser))
		  {
			  $service .= "<option>".$row_ser['service']."</option>";
		  }
		  
		  $qry_pro="select product from products where company_id='".$_SESSION['company_id']."'";
		  $rs_pro = mysql_query($qry_pro, $db) or die (mysql_error($db));
		  while($row_pro = mysql_fetch_assoc($rs_pro))
		  {
			  $service .= "<option>".$row_pro['product']."</option>";
		  }
		//-------------------------------------------------------// 
		
		//------------------- USER ID DATA  -----------------3---//
		  $qry_info="select * from company_info where company_id='".$_SESSION['company_id']."'";
		  $rs_info = mysql_query($qry_info, $db) or die (mysql_error($db));
          $row_info = mysql_fetch_assoc($rs_info);
		  
		//-------------------------------------------------------// 
		
		
		
		
		//-----------------------------------------------------4--//
		//**************  ******************//  
		//-------------------------------------------------------// 
			
		//===========================Close===============================// 
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//============================Close===============================// 
 ?>

<!----------------------- Start : Your page Content ----------------------->
   <!-- Content Wrapper. Contains page content ---->
   <script>
	function countChar(txtBox,messageDiv)
    {
       
            
          count = txtBox.value.length;
          //alert (count);
            charLeft = count /160 ;
            if (count<161)
                {
                    charLeft=1;
                }
            if (count<307 && count>160)
                {
                    charLeft=2;
                }   
           if (count<460 && count>306)
                {
                    charLeft=3;
                }
           if (count<613 && count>459)
                {
                    charLeft=4;
                }  
           if (count<766 && count>612)
                {
                    charLeft=5;
                }
           if (count<919 && count>765)
                {
                    charLeft='6';
                }
     if(count>918 && count<1072)
        {
          charLeft='7';
        }
      if(count>1071 && count<1225)
        {
          charLeft='8';
        }
      if(count>1224 && count<1378)
       {
        charLeft='9';
        }
     
           document.getElementById("span_cnt").innerHTML = count + " : " +  charLeft ;
        
           
    }
   </script>
     <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
          <li><a href="index.php"><i class="fa fa-pencil"></i>Accounting & Finance</a></li>
            <li class="active">Vconnect</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Vconnect</h1>
        </section>
        <!-- new section starts here-->
        <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12">
                <ul class="nav nav-tabs">
                  <li class="active"><a data-toggle="pill" href="#email">Send Email</a></li>
                  <li><a data-toggle="pill" href="#sms" id="tab2">Payment Alert SMS</a></li>
                  <li><a data-toggle="pill" href="#other" id="tab3">Other SMS</a></li>
                </ul>
              </div>
            </div>
          </div>
        </section>
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              <div class="tab-content">
                <div id="email" class="tab-pane fade in active padd-15">
                  <div class="col-md-6 col-sm-10 col-xs-12">
                    <div class="portlet box yellow">
                        <div class="portlet-title">
                          <div class="caption pull-left">
                            <i class="fa fa-bricks"></i>
                            Send Email
                          </div>
                        </div>
                        <div class="portlet-body">
					<div class="form-group">
                      <label>Select Customer</label>
                      <select class="form-control" id="emailCustomers">
                        <option value="">Select Customer</option>
                        <option value="All">All Customers</option>
						<?php echo $customer; ?>
                      </select>
					  <span style="display:none;position:absolute;font-weight:bold;color:white;padding:4px;font-size: 11px;background-color:GREY;z-index: 17;  right: 35px; top: 30px;" id="span_email_customer"></span><!---Alredy exists  ! -->
                    </div>
                    <div class="form-group">
                      <label>Sender Email ID</label>
                      <input class="form-control" id="emailEmail" placeholder="Sender Email ID" type="email">
					  <span style="display:none;position:absolute;font-weight:bold;color:white;padding:4px;font-size: 11px;background-color:GREY;z-index: 17;  right: 35px; top: 104px;" id="span_email_email"></span><!---Alredy exists  ! -->
                    </div>
                    <div class="form-group">
                      <label>Subject</label>
                      <input class="form-control" id="emailSubject" placeholder="Subject" type="text">
					  <span style="display:none;position:absolute;font-weight:bold;color:white;padding:4px;font-size: 11px;background-color:GREY;z-index: 17;  right: 35px; top: 178px;" id="span_email_subject"></span><!---Alredy exists  ! -->
                    </div>
                    <div class="form-group">
					  <label>Message</label>
					  <textarea name="editor1" class="ckeditor" id="emailmessage"></textarea>
					  <span style="display:none;position:absolute;font-weight:bold;color:white;padding:4px;font-size: 11px;background-color:GREY;z-index: 17;  right: 35px; top: 293px;" id="span_email_message"></span><!---Alredy exists  ! -->
                    </div>
                    <div class="form-action" style="text-align:right;">
                      <button class="btn blue" type="button" onClick="sendEmail();">Send Email</button>
					  <button class="btn btn-default" type="reset">Reset</button>
                    </div>
                  </div>
                  </div>
                  </div>
                </div>
                <div id="sms" class="tab-pane fade padd-15">
                  <div class="col-md-6 col-sm-6 col-xs-12">
                <div class="portlet box yellow">
                        <div class="portlet-title">
                          <div class="caption pull-left">
                            <i class="fa fa-bricks"></i>
                            Payment Alert SMS
                          </div>
                        </div>
                        <div class="portlet-body">
				<div class="form-group">
                  <label>Customer Name</label>
                  <select class="form-control" name="select" id="paymentCustomers">
                    <option value="">Select Customer</option>
					<option value="All">All Customers</option>
					<?php echo $customer; ?>
                  </select>
				  <span style="display:none;position:absolute;font-weight:bold;color:white;padding:4px;font-size: 11px;background-color:GREY;z-index: 17;  right: 35px; top: 30px;" id="span_paymentCustomers"></span><!---Alredy exists  ! -->
                </div>
                <div class="form-group">
                  <label>Product/Service</label>
                  <select class="form-control" name="select" id="paymentServices">
                    <option value="">Select Product/Service</option>
					<option value="%%">All Product/Service</option>
					<?php echo $service; ?>
                  </select>
				  <span style="display:none;position:absolute;font-weight:bold;color:white;padding:4px;font-size: 11px;background-color:GREY;z-index: 17;  right: 35px; top: 104px;" id="span_paymentServices"></span><!---Alredy exists  ! -->
                </div>
                <div class="form-group">
                  <label>Sender ID</label>
                  <input class="form-control" placeholder="GUDPIK" maxlength="6" pattern=".{6,6}" value="<?php echo $row_info['sms_senderid'] ?>" readonly="true">
                </div>
                <div class="form-action" style="text-align:right">
                  <button class="btn blue" type="submit" onClick="paymentAlert()">Send SMS</button>
				  <button class="btn btn-default" type="reset">Reset</button>
                </div>
                </div>
                </div>
                </div>
                </div>
                <div id="other" class="tab-pane fade padd-15">
                  <div class="col-md-6 col-sm-6 col-xs-12">
                <div class="portlet box yellow">
                        <div class="portlet-title">
                          <div class="caption pull-left">
                            <i class="fa fa-bricks"></i>
                            Other SMS
                          </div>
                        </div>
                        <div class="portlet-body">
				<div class="form-group">
                  <label>Customer Name</label>
                  <select class="form-control" name="select" id="osCustomers">
                    <option value="">Select Customer</option>
					<option value="All">All Customers</option>
					<?php echo $customer; ?>
                  </select>
				  <span style="display:none;position:absolute;font-weight:bold;color:white;padding:4px;font-size: 11px;background-color:GREY;z-index: 17;  right: 35px; top: 30px;" id="span_osCustomers"></span><!---Alredy exists  ! -->
                </div>
                <div class="form-group">
                  <label>Sender ID</label>
                  <input class="form-control"  maxlength="6" pattern=".{6,6}" value="<?php echo $row_info['sms_senderid'] ?>" readonly="true">
                </div>
                <div class="form-group">
                  <label>Message</label>
                  <textarea name="editor1" class="ckeditor" id="osMessage" onkeyup="countChar(osMessage,span_cnt);"></textarea>
				  <span style="display:none;position:absolute;font-weight:bold;color:white;padding:4px;font-size: 11px;background-color:GREY;z-index: 17;  right: 35px; top: 220px;" id="span_osMessage"></span><!---Alredy exists  ! -->
				  <span style="display:inline-block;position:absolute;font-weight:bold;padding:4px;font-size: 12px;z-index: 17;  right: 17px; top: 393px;" id="span_cnt">0:1</span><!---Alredy exists  ! -->
                </div>
				
                <div class="form-action" style="text-align:right;">
                  <button class="btn blue" type="submit" onclick="othersms();">Send SMS</button>
                  <button class="btn btn-default" type="reset">Reset</button>
                </div>
                </div>
                </div>
                </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!--ends section here-->
      </div>

<!----------------------- End : Your page Content ----------------------->
<script src="//cdn.ckeditor.com/4.5.7/basic/ckeditor.js"></script><!------------ckeditor cdn  ------------>
<script src="../js/vconnectScript.js"></script>  <!------------Customers Page Script ------------>
		<?php include_once("footer.php");
		if($_GET['tab'] == "2"){
		echo "<script>$('a#tab2').click();</script>";
		}
		else if($_GET['tab'] == "3"){
		echo "<script>$('a#tab3').click();</script>";
		}
		
	}
 ?>
 <script type="text/javascript">
		
 $(document).ready(function(){	
	textbox = $("teaxtarea#osMessage");
	showbox = $("span#span_cnt");
	$("teaxtarea#osMessage").on("keyup",function(){
		count = $("span#span_cnt").val().length;
		if (count<161)
                {
                    charLeft=1;
                }
            if (count<307 && count>160)
                {
                    charLeft=2;
                }   
           if (count<460 && count>306)
                {
                    charLeft=3;
                }
           if (count<613 && count>459)
                {
                    charLeft=4;
                }  
           if (count<766 && count>612)
                {
                    charLeft=5;
                }
           if (count<919 && count>765)
                {
                    charLeft='6';
                }
		  if(count>918 && count<1072)
			{
			  charLeft='7';
			}
		  if(count>1071 && count<1225)
			{
			  charLeft='8';
			}
		  if(count>1224 && count<1378)
		   {
			charLeft='9';
			}
		$("span#span_cnt").text(count + " : " +  charLeft) ;
	});
 
	
});

 </script>