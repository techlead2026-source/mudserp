<?php
include_once ('chklogin.php');
if ($val == 1){
	function sendsms($number,$msg){
		$domain="smsby2.in";//set your domain here
		$username="mdlusm";//set your username here
		$password="1234";//set your password here
		$route="T";//set your route here
		$sender="BORGBA";//set your sender id here
		$url="http://$domain/sendsms.php?username=$username&password=$password&sender=$sender&mobile=".urlencode($number)."&message=".urlencode($msg)."&route=$route";
		$aa=file_get_contents($url);
	}
	 
			 $query_prt="select * from partners";
			 $rs_prt = mysql_query($query_prt, $db) or die (mysql_error($db));
			 $ref = '<option>Superadmin</option>';
			 while($row_prt = mysql_fetch_array($rs_prt))
			 {
			 $ref .= '<option>'.$row_prt['partner_id'].'</option>';
			 }
	 
		 if (isset($_POST['submit']))
			 {
			 
	$queryck="select * from user where userid= '".mysql_real_escape_string($_POST['userid'])."'";
	$rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
	$num=  mysql_num_rows($rstrans);
	if ($num==0)
	{
	$e_date = "2050-08-09";
	
	$query1="insert into user (name,userid,password,level,company,address,mobile,email,s_date,e_date,acc_exp) 
		values ('".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['password'])."','partner' ,'".mysql_real_escape_string($_POST['company'])."','".mysql_real_escape_string($_POST['address'])."','".mysql_real_escape_string($_POST['contact'])."','".mysql_real_escape_string($_POST['mail'])."',CURDATE(),'".$e_date."','".$e_date."')";
	$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
	
	$query2="insert into partners (name,partner_id,password,company,email,contact,address,refral,cre_date) 
		values ('".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['password'])."' ,'".mysql_real_escape_string($_POST['company'])."','".mysql_real_escape_string($_POST['mail'])."','".mysql_real_escape_string($_POST['contact'])."','".mysql_real_escape_string($_POST['address'])."','".mysql_real_escape_string($_POST['ref'])."',CURDATE())";
	$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));
	
	
	$mobile = $_POST['contact'];
	$message1 = "Welcome to be part of BORG PARTNER NETWORK. Your Partner id- ".$_POST['userid']." And password- ".$_POST['password'].". Change your password for security reason. Thanks. www.goodpickborg.com";
	
	//$message = <<<MSG
	$message = " 
	Hey,<br>
	<br>
	Welcome to be part of BORG PARTNER NETWORK. Your Partner id- $_POST[userid] and Password- $_POST[password]. Change your password for security reason.
	<br>
	BORG&reg; drives all critical business operations effortlessly to stay at the forefront of evolving technologies.
	<br><br><br>
	Thanks<br>
	Wishing you Happy Business Day !!
	<br>
	Team- BORG&reg; Software";
	$subject = 'BORG Software-New Business Partner Registration';
		
	$header = "From: B <'registration@usmerp.com'>\r\n";	
	}	
	
	   if($rstrans)
	{
		sendsms($mobile,$message1);
			$e_mail =$_POST['mail'];
			$comp_mails="";
			$comp_name="Goodpick Technologies Pvt Ltd";
			$message = str_replace("#mail_data", $message, $a_temp_message);
			send_mail($message,$subject,$e_mail,$comp_mails,$comp_name);
	//	mail($_POST['mail'],$subject,$message,$header);	
		print'<script>alert ("This Partner added successfully");</script>';  
	 
	}
	else
	{
		print'<script>
			alert ("Please try again");
	</script>';   
	}
	 
	
	}
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------
    include_once ("inc/head.php");
    include_once ("inc/header.php");
    include_once ("inc/sidebar.php");
    //==============================================================
    
?>
 
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li>Business Partners</li>
            <li class="active">Add New Partner</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Add New Partner</h1>
        </section>
    
        <div class="container-fluid">
            <div class="row">
             <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow no-border-radius">
                      <div class="portlet-title">
                        <div class="caption">
                        <i class="fa fa-gift"></i>
                        Add New Partner
                      </div>
                    </div>
                      <div class="portlet-body ">
                        <div class="row">
                          <div class="col-md-12">
                      <!------ Main Content Here------>
                      <form role="form" method="post" action="add_partner.php?p=1">
			    			
			    					<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
									<label>Company Name</label>
									<input type="text" name="company" id="company" class="form-control input-sm" placeholder="Company Name" required>
			    					</div>
									<div class="form-group col-xs-5 col-sm-5 col-md-5">
									<label>Contact Person Name</label>
			    						<input type="text" name="name" id="name" class="form-control input-sm" placeholder="Contact Person Name" required>
			    					</div>
									 <div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
									 <label>Partner ID</label>
			    						<input type="text" name="userid" id="userid" class="form-control input-sm" placeholder="Partner ID" required>
			    					</div> 
									<div class="form-group col-xs-5 col-sm-5 col-md-5">
									<label>Password</label>
			    						<input type="password" name="password" id="password" class="form-control input-sm" placeholder="Password" required>
			    					</div>
									
									<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
									<label>Contact No</label>
			    						<input type="number" name="contact" id="contact" class="form-control input-sm" placeholder="Contact No" required>
			    					</div>
									<div class="form-group col-xs-5 col-sm-5 col-md-5">
									<label>Email Address</label>
			    						<input type="email" name="mail" id="mail" class="form-control input-sm" placeholder="Email Address" required>
			    					</div>
									<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
									<label>Referral</label>
			    						<select name="ref" id="ref" class="form-control input-sm" placeholder="Referral" required><option value="">Select Referral</option><?php echo $ref; ?></select>
			    					</div>
									
									
									<div class="form-group col-xs-5 col-sm-5 col-md-5">
									<label>Address</label>
									<textarea name="address" id="address" class="form-control input-sm" placeholder="Address" required></textarea>
			    					</div>
									
									
									
								<div class="form-group col-xs-10 col-sm-10 col-md-10 col-md-offset-1">
			    			<input type="submit" name="submit" value="Add Partner" class="btn btn-info btn-block">
							</div>
			    		</form>
                      <!------ Main Content Here #END------>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
          </div>
       
      </div>
<!-- --------------------- End : Your page Content ---------------------- -->
 <?php include_once ("inc/footer.php"); ?>
    <?php
} //end of check login if condition

?>
