<?php 
include_once('chklogin.php');
if ($val==1)
{
 visited($_SERVER['REMOTE_ADDR'], 'Visited:Partner/Manage Company/Add Company Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

function sendsms($number,$msg)
{
$domain="smsby2.in";//set your domain here
global $userid;
$username=$userid;//set your username here
global $pswd;
$password=$pswd;//set your password here
$route="T";//set your route here
global $senderid;
$sender=$senderid;//set your sender id here
$url="http://$domain/sendsms.php?username=$username&password=$password&sender=$sender&mobile=".urlencode($number)."&message=".urlencode($msg)."&route=$route";
$aa=file_get_contents($url);
}
	 
	 if (isset($_POST['submit']))
         {
		 
$queryck="select * from user where userid= '".mysql_real_escape_string($_POST['userid'])."' or company='".mysql_real_escape_string($_POST['company'])."'";
$rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
$num=  mysql_num_rows($rstrans);
if ($num==0)
{

$s_date = date("Y-m-d");
$exp_date=date("Y-m-d",strtotime("+15 days"));
$year = date("Y")+5;
$month = date("m-d");
$e_date = $year."-".$month;

$qry_cmpy="insert into company_info(company_name) value('".mysql_real_escape_string($_POST['company'])."')";
$exe_cmpy= mysql_query($qry_cmpy, $db)  or die (mysql_error($db));

$qry_id="select max(company_id) as company_id from company_info where company_name='".mysql_real_escape_string($_POST['company'])."'";
$rs_id=mysql_query($qry_id, $db) or die(mysql_error($db));
$row_id=mysql_fetch_array($rs_id);
$company_id=$row_id['company_id'];

$query1="insert into user (name,product_type,userid,password,level,company,company_id,mobile,email,s_date,e_date,acc_exp,user_no,r_type,account,lead,support,work,hr,email_alert,sms_alert) 
	values ('".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['product_type'])."','".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['password'])."','admin' ,'".mysql_real_escape_string($_POST['company'])."','".$company_id."','".mysql_real_escape_string($_POST['contact'])."','".mysql_real_escape_string($_POST['mail'])."','".mysql_real_escape_string($s_date)."','".mysql_real_escape_string($e_date)."','2050-08-09',0,'".mysql_real_escape_string($_COOKIE['user_id'])."','yes','yes','yes','yes','yes','Yes','Yes')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

$query2="insert into licence_info (company,company_id,partner_id,acc_cre,acc_exp,lead_cre,lead_exp,support_cre,support_exp,hr_cre,hr_exp,task_cre,task_exp) 
	values ('".mysql_real_escape_string($_POST['company'])."','".$company_id."','".mysql_real_escape_string($_COOKIE['user_id'])."','".$s_date."','".$exp_date."','".$s_date."','".$exp_date."','".$s_date."','".$exp_date."','".$s_date."','".$exp_date."','".$s_date."','".$exp_date."')";
$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));


/****************
 * SMS and email
 *******************/
$qry_partner="SELECT * FROM partners WHERE partner_id='".mysql_real_escape_string($_COOKIE['user_id'])."'";
$rs_partner = mysql_query($qry_partner, $db) or die (mysql_error($db));
$row_partner = mysql_fetch_array($rs_partner);

$userid=$row_partner['sms_userid'];
$pswd=$row_partner['sms_password'];
$senderid=$row_partner['sms_senderid'];
$alert_email=$row_partner['alert_email'];

$mobile = $_POST['contact'];
$message1 = "Welcome to the ".$_SERVER['HTTP_HOST']." Network in India. Your Username- ".$_POST['userid']." And password- ".$_POST['password']."";

 
$message ='<p>Dear Customer,<br><br>
Borg Suite welcomes you.<br>
Your registration details are as mentioned below-<br><br>
Company Name - '.$_POST[company].'<br>
Name - '.$_POST[name].'<br>
Userid - '.$_POST[userid].'<br>
Password- '.$_POST[password].'<br>
Creation Date- '.$s_date.'<br>
Note-  Kindly Verify & updates your details after login in the "Manage Profile" Tab.
<br><br>

Thanks<br><b>
Sincerely,<br>Team - Borg Suite</b></p>';
$subject = 'Borg Suite New Registration'; 
sendsms($mobile,$message1);
$message = str_replace("#mail_data", $message, $a_temp_message);
//send_mail($message,$subject,$_POST['mail'],$row_partner['alert_email'],$row_partner['company']);
leadofy_mail_api("YTQ2YjFkYTJmMThhMGI5ZWM2MjBjMGU3ZTg5OTRjZWM=", $subject, $_POST['mail'], '1', $message, "#", $row_partner['company'], $row_partner['alert_email']);
//mail($_POST['mail'],$subject,$message,$header);	

 visited($_SERVER['REMOTE_ADDR'], 'Visited:Partner/Manage Company/Add Comany/Company Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
    print'<script>alert ("This Company added successfully");</script>';  

}	

else
{
    print'<script>
        alert ("Company or userid already exists");
</script>';   
}
 

}
	
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
	//---------------------------------------------------------------// 
	/*-------------*/   include_once("head.php");		/*----------*/
	/*-------------*/   include_once("header.php"); 	/*----------*/
	/*-------------*/   include_once("sidebar.php"); 	/*----------*/
	//==============================================================// 
 ?>
  
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
         <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">Dashboard</li>
          </ol>
          
        </section>
        <section class="content-header">
         <h1>Add New Company </h1>
       
        </section>
        <!--BEGIN DASHBOARD ROW-->
        <div class="container-fluid">
            
		<div class="row centered-form" style="background-color:#e1e8f0; margin-bottom:15px; min-height:50px;">
		<h1 style="text-align:center; font-family:verdana; color:#2ECCFA;">"Hit the iron when it is hot"</h1>
		</div>
     <div class="col-xs-12 col-sm-12 col-md-12">
				<div class="panel panel-default">
					<div class="panel-heading" style="background-image: url(../images/panel.jpg);">
							<h3 class="panel-title" style="text-align:left; color:white;">Add New Company</h3>
							</div>
							<div class="panel-body">
							<form role="form" method="post" action="add_company.php?p=1">
								
										<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
										<label>Company Name</label>
										<input type="text" name="company" id="company" class="form-control input-sm" placeholder="Company Name" required>
										</div>
										<div class="form-group col-xs-5 col-sm-5 col-md-5">
										<label>Contact Person Name</label>
											<input type="text" name="name" id="name" class="form-control input-sm" placeholder="Contact Person Name" required>
										</div>
										 <div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
										 <label>User ID</label>
											<input type="text" name="userid" id="userid" class="form-control input-sm" placeholder="User ID" required>
										</div> 
										<div class="form-group col-xs-5 col-sm-5 col-md-5">
										<label>Password</label>
											<input type="text" name="password" id="password" class="form-control input-sm" placeholder="Password" required>
										</div>
										
										<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
										<label>Contact No</label>
											<input type="text" name="contact" id="contact" class="form-control input-sm" placeholder="Contact No" required>
										</div>
										<div class="form-group col-xs-5 col-sm-5 col-md-5">
										<label>Email Address</label>
											<input type="email" name="mail" id="mail" class="form-control input-sm" placeholder="Email Address" required>
										</div>
                                        <div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
											<label>Product Type</label>
											<select name="product_type" class="form-control">
												<option value="ERP">ERP</option>
												<option value="CRM">CRM</option>
												<option value="HRM">HRM</option>
												<option value="DESK">DESK</option>
												<option value="SCM">SCM</option>
												<option value="TASK">TASK</option>
											</select>
											<!--<input type="email" name="mail" id="mail" class="form-control input-sm" placeholder="Email Address" required>-->
										</div>
                                                            <div class="clearfix"></div>
									<div class="form-group col-xs-2 col-sm-2 col-md-2 col-md-offset-4">
								<input type="reset" name="reset" value="Reset" class="btn btn-primary btn-block">
								</div>	
									<div class="form-group col-xs-2 col-sm-2 col-md-2">
								<input type="submit" name="submit" value="Add Company" class="btn btn-primary btn-block">
								</div>
								
							</form>
						</div>
					</div>
				</div>
		 
</div> 
</div> 

	 <?php include_once("footer.php");
	 
	}

 ?>