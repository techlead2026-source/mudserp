<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
function sendsms($number,$msg){
$domain="smsby2.in";//set your domain here
$username="mdlusm";//set your username here
$password="1234";//set your password here
$route="T";//set your route here
$sender="USMERP";//set your sender id here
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

$qry_cmpy="insert into company_info(company_name) value('".mysql_real_escape_string($_POST['company'])."')";
$exe_cmpy= mysql_query($qry_cmpy, $db)  or die (mysql_error($db));

$qry_id="select max(company_id) as company_id from company_info where company_name='".mysql_real_escape_string($_POST['company'])."'";
$rs_id=mysql_query($qry_id, $db) or die(mysql_error($db));
$row_id=mysql_fetch_array($rs_id);
$company_id=$row_id['company_id'];
 
$query1="insert into user (name,userid,password,level,company,company_id,address,mobile,email,b_email,senderid,tax_no,pan_no,size,nature,type,s_date,e_date,user_no,inv_ser,inv_int,inv_cnt,inv_mail,inv_place,inv_court,sms_alert,email_alert,account,lead) 
	values ('".mysql_real_escape_string($_POST['name'])."','".mysql_real_escape_string($_POST['userid'])."','".mysql_real_escape_string($_POST['password'])."','admin' ,'".mysql_real_escape_string($_POST['company'])."','".$company_id."','".$_POST['address']."','".$_POST['contact']."','".$_POST['mail']."','".$_POST['b_email']."','".$_POST['senderid']."','".$_POST['tax']."','".$_POST['pan']."','".$_POST['size']."','".$_POST['nature']."','".$_POST['type']."','".$_POST['s_date']."','".$_POST['e_date']."','".$_POST['user_no']."','".$_POST['inv_ser']."','".$_POST['inv_int']."','".$_POST['inv_cnt']."','".$_POST['inv_mail']."','".$_POST['inv_place']."','".$_POST['inv_court']."','".$_POST['s_alert']."','".$_POST['e_alert']."','yes','yes')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

$query2="insert into licence_info (company,company_id,partner_id) 
	values ('".mysql_real_escape_string($_POST['company'])."','".$company_id."','".mysql_real_escape_string($_COOKIE['user_id'])."')";
$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));


$mobile = $_POST['contact'];
$message1 = "Welcome to the Macrodel USM Network in India. Your Username- ".$_POST['userid']." And password- ".$_POST['password'].". www.unifiedsmemanager.com";

$message = <<<MSG
Dear Customer,

Macrodel Unified SME Manager (USM) welcomes you to be part of USM Network in India.

Your registration details are as mentioned below-

Company Name - $_POST[name] 
Service TAX No- $_POST[tax]
PAN Card No- $_POST[pan]
Password- $_POST[password]
Licence activated for- < Account Manager> 
Creation Date- $_POST[s_date]
Expiry Date- $_POST[e_date]

Note-  Kindly Verify & updates your Invoice details after login in to account in the "Edit Profile" Tab of Main Dashboard as these details are to be used to prepare Sales/Service billing INVOICE.


Thanks

Sincerely,

Macrodel Unified SME Manager (USM)
MSG;
$subject = 'New Registration';
	
$header = "From: Macrodel USM <'registration@unifiedsmemanager.com'>\r\n";	

}	

   if($rstrans)
{
	sendsms($mobile,$message1);
	mail($_POST['mail'],$subject,$message,$header);	
    print'<script>alert ("This Company added successfully");</script>';  
 
}
else
{
    print'<script>
        alert ("Please try again");
</script>';   
}
 

}
	 
	 ?>




<?php



  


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
            <li class="active">Add Company</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Add Company</h1>
        </section>
    
        <div class="container-fluid">
            <div class="row">
             <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow no-border-radius">
                      <div class="portlet-title">
                        <div class="caption">
                        <i class="fa fa-gift"></i>
                        Add Company
                      </div>
                    </div>
                      <div class="portlet-body form">
                      <!------ Main Content Here------>
                      <div class="row">
                        <div class="col-md-12">
                      <form role="form" method="post" action="add_company.php?p=1">
                    
                        <div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
                      <input type="text" name="company" id="company" class="form-control input-sm" placeholder="Company Name" required>
                        </div>
                      <div class="form-group col-xs-5 col-sm-5 col-md-5">
                          <input type="text" name="name" id="name" class="form-control input-sm" placeholder="Contact Person Name" required>
                        </div>
                      <div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
                          <input type="text" name="userid" id="userid" class="form-control input-sm" placeholder="User ID" required>
                        </div> 
                      <div class="form-group col-xs-5 col-sm-5 col-md-5">
                          <input type="text" name="password" id="password" class="form-control input-sm" placeholder="Password" required>
                        </div>
                      
                      <div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
                          <input type="text" name="contact" id="contact" class="form-control input-sm" placeholder="Contact No" required>
                        </div>
                      <div class="form-group col-xs-5 col-sm-5 col-md-5">
                          <input type="email" name="mail" id="mail" class="form-control input-sm" placeholder="Email Address" required>
                        </div>
                      <div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
                          <input type="text" name="tax" id="tax" class="form-control input-sm" placeholder="Service Tax No." required>
                        </div>
                      <div class="form-group col-xs-5 col-sm-5 col-md-5">
                          <input type="text" name="pan" id="pan" class="form-control input-sm" placeholder="PAN Card No" required>
                        </div>
                      <div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
                          <input type="text" name="size" id="size" class="form-control input-sm" placeholder="Company Size" required>
                        </div>
                      <div class="form-group col-xs-5 col-sm-5 col-md-5">
                          <input type="text" name="nature" id="nature" class="form-control input-sm" placeholder="Nature of Business">
                        </div>
                      <div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
                          <select name="type" id="type" class="form-control input-sm" required>
                        <option value="">-- Select Company Type --</option>
                        <option>Partnership</option>
                        <option>Private Limited</option>
                        <option>Proprietary</option>
                        <option>Public Limited</option>
                        </select>
                        </div>
                      <div class="form-group col-xs-5 col-sm-5 col-md-5">
                          <input type="text" name="s_date" id="s_date" class="form-control input-sm" value="<?php echo date("Y-m-d"); ?>" placeholder="Select Start Date">
                        </div>
                      <div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
                          <input type="text" name="e_date" id="e_date" class="form-control input-sm" placeholder="Select End Date">
                        </div>
                      <div class="form-group col-xs-5 col-sm-5 col-md-5">
                        <input type="text" name="user_no" id="user_no" class="form-control input-sm" placeholder="Enter Number of User Allowed">
                          
                        </div>
                      
                      
                      <div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
                          <select name="e_alert" id="e_alert" class="form-control input-sm" required><option value="">Email Alert Permission</option>
                    
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                    </select>
                        </div>
                      <div class="form-group col-xs-5 col-sm-5 col-md-5">
                        <select name="s_alert" id="s_alert" class="form-control input-sm" required><option value="">SMS Alert Permission</option>
                    
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                    </select>
                          
                        </div>
                      
                      
                      <div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
                      <input type="text" name="b_email" id="b_email" class="form-control input-sm" placeholder="Billing Email Address" required>
                          
                        </div>
                      
                      <div class="form-group col-xs-5 col-sm-5 col-md-5">
                      <input type="text" name="senderid" id="senderid" class="form-control input-sm" maxlength="6" pattern=".{6,6}" required placeholder="Billing Sender ID">	
                        </div>
                      
                      <div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
                      <textarea name="address" id="address" class="form-control input-sm" placeholder="Billing Address" required></textarea>
                          
                        </div>
                      
                      <div class="form-group col-xs-12 col-sm-12 col-md-12">
                          Enter Invoice Details(For Account Manager)
                        </div>
                      
                      <div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
                      <input type="text" name="inv_ser" id="inv_ser" class="form-control input-sm" placeholder="Service Tax Applicable %">
                        </div>
                      <div class="form-group col-xs-5 col-sm-5 col-md-5">
                          <input type="text" name="inv_int" id="inv_int" class="form-control input-sm" placeholder="Interest Rate %">
                        </div>
                      <div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
                          <input type="text" name="inv_cnt" id="inv_cnt" class="form-control input-sm" placeholder="Contact Number">
                        </div> 
                      <div class="form-group col-xs-5 col-sm-5 col-md-5">
                          <input type="text" name="inv_mail" id="inv_mail" class="form-control input-sm" placeholder="Email ID">
                        </div>
                      
                      <div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
                          <input type="text" name="inv_place" id="inv_place" class="form-control input-sm" placeholder="Check/Draft Payable Place">
                        </div>
                      <div class="form-group col-xs-5 col-sm-5 col-md-5">
                          <input type="text" name="inv_court" id="inv_court" class="form-control input-sm" placeholder="Court Place">
                        </div>
                      
                    <div class="form-group col-xs-10 col-sm-10 col-md-10 col-md-offset-1">
                    <input type="submit" name="submit" value="Add Company" class="btn btn-info btn-block">
                  </div>
                  </form>
                    </div>
                    </div>
                      <!------ Main Content Here #END------>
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
