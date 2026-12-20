<!DOCTYPE html>
<!-- page created by Deepak jangir on 24-July-2015 -->
<!-- page edited by deepak Jangir on 20-Aug-2015 -->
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

$query1="insert into user (name,userid,password,level,company,company_id,mobile,email,s_date,e_date,acc_exp,user_no,r_type,account,lead,support,work,hr,email_alert,sms_alert) 
	values ('".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['password'])."','admin' ,'".mysql_real_escape_string($_POST['company'])."','".$company_id."','".mysql_real_escape_string($_POST['contact'])."','".mysql_real_escape_string($_POST['mail'])."','".mysql_real_escape_string($s_date)."','".mysql_real_escape_string($e_date)."','2050-08-09',0,'".mysql_real_escape_string($_COOKIE['user_id'])."','yes','yes','yes','yes','yes','Yes','Yes')";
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


if($_COOKIE['user_id']=='partner001')
{
$message = <<<MSG
Dear Customer,

Goodpick BORG welcomes you to be part of BORG Network in India.

Your registration details are as mentioned below-

Company Name - $_POST[name] 
Username- $_POST[userid]
Password- $_POST[password]

Thanks
Sincerely,
Goodpickborg.com
MSG;
$subject = 'New Registration';
	
$header = "From: Goodpick BORG <'registration@goodpickborg.com'>\r\n";	
}
else{
$message = <<<MSG
Dear Customer,

$row_partner[company] welcomes you.

Your registration details are as mentioned below-

Company Name - $_POST[company] 
Name - $_POST[name]
Userid - $_POST[userid]
Password- $_POST[password]
Creation Date- $s_date

Note-  Kindly Verify & updates your details after login in the "Manage Profile" Tab.


Thanks

Sincerely,

$row_partner[company]
MSG;
$subject = 'New Registration';
	
$header = "From: ".$row_partner['company']." <'".$row_partner['alert_email']."'>\r\n";	
$header .= "BCC: ".$row_partner['alert_email']."\r\n";
}

sendsms($mobile,$message1);
	mail($_POST['mail'],$subject,$message,$header);	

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
	 
	 ?>
<html lang="en">
  <head>
    <?php include_once('head.php'); ?>
	<style>
	.form-group {
	text-align: left;
	}
	</style>
  </head>
  <body>
   <div id="main">
    <?php include_once('header.php'); ?>
	<?php include_once('menu.php'); ?>
	<?php include_once('submenu.php'); ?>
	
	<div id="page-content-wrapper">
	
	

        <div class="container">
		
		<div class="container" style="padding-left:0px;border:0px;margin:0px;padding:0px;">
<?php include_once('menu3.php'); ?>
<!--<div class="col-xs-10 col-sm-10 col-md-10" style="color:#DF7401; padding:0px;">
<a href="list_company.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>List Company</b></span></a>&nbsp;&nbsp
<a href="add_company.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none; padding:8px; border-top-right-radius:5px; border-top-left-radius:5px; background-color:#e1e8f0;"><span style="font-family:verdana; font-size:14px;"><b>Add Company </b></span></a>
<a href="view_lic.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>Company License</b></span></a>
<a href="view_users.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>User License</b></span></a>
<a href="in_trans.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>License In Trans</b></span></a>
<a href="out_trans.php?p=1" class="fa fa-hand-o-up" style="color:#FF8000;padding:8px; text-decoration:none;"><span style="font-family:verdana; font-size:14px;"><b>License Out Trans</b></span></a>
</div>-->

</div>
		
        <div class="row centered-form">
		<div class="row centered-form" style="background-color:#e1e8f0; margin-bottom:0px; padding-top:20px; min-height:60px;">
		</div>
		<div class="btn-group btn-breadcrumb" style="margin:5px 0px;">
            <a href="index.php" class="btn btn-primary"><i class="glyphicon glyphicon-home"></i></a>
            <a class="btn btn-info">Add Company</a>
        </div>
			<center>
			<div class="col-xs-12 col-sm-12 col-md-12">
				<div class="panel panel-default">
					<div class="panel-heading" style="background-image: url(../images/panel.jpg);">
							<h3 class="panel-title" style="text-align:left; color:white;">Add New Company </h3>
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
			</center>
    	</div>
		
    </div>
      </div>
    <?php include_once('footer.php'); ?>
	</div>
  </body>
</html>
<?php
}
	 ?>

