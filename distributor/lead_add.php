<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Add New Lead Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
	
        //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 


function sendsms($number,$msg)
{
global $sms_api;
$api=$sms_api;//set your api here
//echo $api."<br>";
//$domain="smsby2.in";//set your domain here
global $userid;
$username=$userid;//set your username here
//echo $username."<br>";
global $pswd;
$password=$pswd;//set your password here
//echo $password."<br>";
//$route="T";//set your route here
global $senderid;
$sender=$senderid;//set your sender id here
//echo $sender."<br>";

$number = urlencode($number);
//echo $number."<br>";
$msg = urlencode($msg);
//echo $msg."<br>";

$api = str_replace("[@username]",$username,$api);
//echo $api."<br>";
$api = str_replace("[@password]",$password,$api);
//echo $api."<br>";
$api = str_replace("[@sender]",$sender,$api);
//echo $api."<br>";
$api = str_replace("[@number]",$number,$api);
//echo $api."<br>";
$api = str_replace("[@msg]",$msg,$api);

$url=$api;
//echo $url.'<br>';
$aa=file_get_contents($url);
}

		 
     
		
		if (isset($_POST['submit']))
         {
		 
		$qrystate="select * from states where sno='".$_POST['state']."'";
      $rsstate = mysql_query($qrystate) or die (mysql_error($db));
      $rowstate = mysql_fetch_assoc($rsstate);
	  
	   $qrytypep="select * from products where product='".$_POST['product']."' and company='".$_SESSION['company']."'";
      $rstypep = mysql_query($qrytypep) or die (mysql_error($db));
      $rowtypep = mysql_num_rows($rstypep);
	  
	  $qrytypes="select * from services where service='".$_POST['product']."' and company='".$_SESSION['company']."'";
      $rstypes = mysql_query($qrytypes) or die (mysql_error($db));
      $rowtypes = mysql_num_rows($rstypes);
	  
	  if($rowtypep != 0)
	  {
	  $type='Product';
	  }
	  elseif($rowtypes != 0)
      {
	  $type='Service';
	  }
		 
		 $qryuser="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
      $rsuser = mysql_query($qryuser) or die (mysql_error($db));
      $rowuser = mysql_fetch_assoc($rsuser);
		 
// start lead data insert in lead_info	
$p_date = date('Y-m-d',strtotime($_POST['p_date']));
$s_date = date('Y-m-d',strtotime($_POST['s_date']));
	 
 $query1="insert into lead_info (lead_company,person_name,lead_adder,assign_to,greeting_alert,contact,email,date,product,product_s,product_ss,source,status,next_call,state,city,address,remark,dealsize,company, last_update,gross_fee) 
	values ('".mysql_real_escape_string($_POST['lead_company'])."','".mysql_real_escape_string($_POST['person_name'])."','".$_SESSION['user_id']."','".$rowuser['name']."','".$_POST['alert']."',
		'".mysql_real_escape_string($_POST['contact'])."' ,'".mysql_real_escape_string($_POST['email'])."','".mysql_real_escape_string($p_date)."','".mysql_real_escape_string($_POST['product'])."','".mysql_real_escape_string($_POST['product_s'])."','".mysql_real_escape_string($type)."',
		'".mysql_real_escape_string($_POST['source'])."' ,'".mysql_real_escape_string($_POST['status'])."','".mysql_real_escape_string($s_date)."','".mysql_real_escape_string($rowstate['name'])."','".mysql_real_escape_string($_POST['city'])."','".mysql_real_escape_string($_POST['address'])."','".mysql_real_escape_string($_POST['remark'])."','".mysql_real_escape_string($_POST['dealsize'])."','".$_SESSION['company']."', '".date('Y-m-d H:i:s')."','".mysql_real_escape_string($_POST['gross_fee'])."')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
// end lead data insert in lead_info	

if($_POST['status']=='Converted')
{
	$queryck="select * from customer where name= '".mysql_real_escape_string($_POST['lead_company'])."' and company='".$_SESSION['company']."'";
$rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
 $num=  mysql_num_rows($rstrans);
//echo $_POST['lead_company']."pks1";
//echo $_POST['lead_company']."pks";
if ($num==0 && $_POST['lead_company']!='' && $_POST['lead_company']!=' ')
{	 
   
 $qry_email="select * from customer where email='".$_POST['email']."'";
$rs_email=mysql_query($qry_email, $db);
  $num_email=mysql_num_rows($rs_email);
if($num_email==0)
{   
    $query1="insert into customer (name,userid,adder,converter,contact,email,address,source,company,company_id) 
	values ('".mysql_real_escape_string($_POST['lead_company'])."','".mysql_real_escape_string($_POST['person_name'])."','".$_SESSION['user_id']."','".$_SESSION['user_id']."',
		'".mysql_real_escape_string($_POST['contact'])."' ,'".mysql_real_escape_string($_POST['email'])."','".mysql_real_escape_string($_POST['address'])."','".mysql_real_escape_string($_POST['source'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));
}
}
$qrytra2="select * from user_lead where company='".$_SESSION['company']."'";
      $rstr2 = mysql_query($qrytra2) or die (mysql_error($db));
      $rst2 = mysql_fetch_array($rstr2);
	  $from_name = $_SESSION['company'];
	  $from_mail = $rst2['wlcm_note_email'];
	  $headers = "From: ".$from_name." <".$from_mail.">\r\n";
	  $subject = $rst2['wlcm_note_sub'];
	  $message = $rst2['wlcm_note']; 
	  
	  $to = $_POST['email'];
	  
		
		$headers .= "Content-type: text/html\r\n";
		mail($to,$subject,$message,$headers);
	


}
$check = mysql_query("SELECT * FROM user WHERE company = '".mysql_real_escape_string($_SESSION['company'])."' and level='admin' limit 0,1")or die(mysql_error());
$info = mysql_fetch_array($check);

$check12 = mysql_query("SELECT * FROM user WHERE company = '".mysql_real_escape_string($_SESSION['company'])."' and userid='".mysql_real_escape_string($_SESSION['user_id'])."' limit 0,1")or die(mysql_error());
$info12 = mysql_fetch_array($check12);

if($_POST['alert'] == 'Yes')
{

if($info['lead_sms_alert'] == 'Yes')
{
	if($info['lead_sms'] == 'Activate')
{
	
	$qry_sms = "select * from user_lead where company='".$_SESSION['company']."'";
	$rs_sms = mysql_query($qry_sms);
	$row_sms = mysql_fetch_array($rs_sms);
	
	$sms = $row_sms['lead_add_sms'];
	
$mobile_s = $info['mobile'];
$message = $sms."-";
$message .= $info12['mobile'];
$mobile = $_POST['contact'];
$senderid = $info['ivr_sndr'];
$userid = $info['ivr_uid'];
$pswd = $info['ivr_pswd'];
//echo $mobile."<br>";
//echo $message."<br>";
//echo $senderid."<br>";

/****************************************
*Begin selecting business partner SMS API
*****************************************/

$qry_api="SELECT partners.sms_api as api FROM partners,user WHERE partners.partner_id=user.r_type and user.company_id='".$_SESSION['company_id']."'";
//echo $qry_api;
$rs_api=$conn->query($qry_api);
$row_api=$rs_api->fetch_assoc();
$sms_api=$row_api['api'];

/****************************************
*End selecting business partner SMS API
*****************************************/

sendsms($mobile,$message);
}
}

if($info['lead_email_alert'] == 'Yes')
{
	if($info['lead_email'] == 'Activate')
{
$qry_email = "select * from user_lead where company='".$_SESSION['company']."'";
	$rs_email = mysql_query($qry_email);
	$row_email = mysql_fetch_array($rs_email);

	  $from_name = $row_email['company'];
	  $from_mail = $row_email['lead_add_email_id'];
	  $header = "From: ".$from_name." <".$from_mail.">\r\n";
	  $subject = $row_email['lead_add_email_sub'];
	  $message1 = $row_email['lead_add_email']; 

$header .= "Content-type: text/html\r\n";

mail($_POST['email'],$subject,$message1,$header);
}
}

}
visited($_SERVER['REMOTE_ADDR'], 'New Lead Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
    print'<script>alert ("Lead successfully added");</script>';  
	print'<script>window.location="lead.php?p=1"</script>';
 
}

$qrycat="select * from pr_category where company='".$_SESSION['company']."'";
$rscat = mysql_query($qrycat) or die (mysql_error($db));
$cat='';
while($rowcat = mysql_fetch_assoc($rscat))
{
  $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
}

$qrystate="select * from states;";
$rsstate = mysql_query($qrystate) or die (mysql_error($db));
$state='';
while($rowstate = mysql_fetch_assoc($rsstate))
{
  $state.='<option value="'.$rowstate['sno'].'">'.$rowstate['name'].'</option>';
}

/*********************
*start lead source list
**********************/
$qry_source="SELECT * FROM lead_source WHERE company_id=0 or company_id='".$_SESSION['company_id']."';";
$rs_source = mysql_query($qry_source) or die (mysql_error($db));
$source_list='';
while($row_source = mysql_fetch_assoc($rs_source))
{
  $source_list.="<option>".$row_source['name']."</option>";
}
/*********************
*stop lead source list
**********************/
 ?>
<!----------------------- Start : Your page Content ----------------------->
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy'});
$('#p_date').datepick({dateFormat: 'dd-mm-yyyy'});
	$('#s_date').datepick();
	$('#p_date').datepick();
});
</script>
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			<li><a href="index.php">Marketing & Sales</a></li>
            <li class="active">Add New Lead</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Add New Lead</h1>
        </section>
        <!-- BEGIN TAB SECTION-->
  <!----      <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                  <li class="">
                      <a href="lead.php?p=1">View All Lead</a>
                  </li>
                  <li class="">
                      <a href="lead_mis.php?p=1">View Miss Call Lead</a>
                  </li>
                   <li class="active">
                      <a href="lead_add.php">Add New Lead</a>
                  </li>
                  <li class="">
                       <a href="lead_assign.php?p=1">Assign Lead</a>
                  </li>
                  <li class="">
                       <a href="quotation_list.php?p=1">View Quotation</a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </section>  --->
        <!--END TAB SECTION-->
        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Add New Lead
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form method="post" action="lead_add.php?p=1" class="horizontal-form">
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Company or Person Name(Used for billing purpose)</label>
                                  <input type="text" name="lead_company" id="lead_company" class="form-control no-border-radius" placeholder="Company or Person Name(Used for billing purpose)" type="text">
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Contact Person</label>
                                  <input name="person_name" id="person_name" class="form-control no-border-radius" placeholder="Contact Person" type="text">
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/row-->
                            <div class="row">
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Greeting Alert</label>
                                  <select class="form-control no-border-radius">
                                    <option value="">Greeting Alert</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Contact No</label>
                                  <input class="form-control no-border-radius" placeholder="Enter Contact No" type="number" min="1000000000" max="9999999999" name="contact" id="contact">
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Email Id</label>
                                  <input type="email" name="email" required="" id="email" class="form-control no-border-radius" placeholder="Enter email ID">
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/row-->
                            <div class="row">
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Select Reporting Date</label>
                                  <input class="form-control no-border-radius" type="text" name="p_date" id="p_date" autocomplete="off" placeholder="Select Date" required>
                                </div>
                              </div>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Next Follow Up Date</label>
                                  <input class="form-control no-border-radius" type="text" name="s_date" id="s_date" autocomplete="off" placeholder="Next Follow Date">
                                </div>
                              </div>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Deal Size</label>
                                  <input class="form-control no-border-radius" type="number" name="dealsize"  autocomplete="off" placeholder="Deal Size">
                                </div>
                              </div>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">GROSS FEE</label>
                                  <input class="form-control no-border-radius" type="number" name="gross_fee"  autocomplete="off" placeholder="GROSS FEE">
                                </div>
                              </div>



                            </div>
                            
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Select Category</label>
                                  <select class="form-control no-border-radius" name="product_s" id="product_s" onchange="showUser(this.value)">
                                    <option value="">Select Option</option>
                                    <?php echo $cat ?>  
                                  </select>
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Select Product / Service</label>
                                  <select class="form-control no-border-radius" name="product" id="product" >
                                    <option value="">Select Product / Service</option>
                                    <?php echo $ser ?>
                                  </select>
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/row-->
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label>Select Lead Source</label>
                                  <select class="form-control no-border-radius" name="source" id="source" >
                                    <option value="">Select Source</option>
                                    <?php echo $source_list; ?>
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label no-border-radius">Select Lead Status</label>
                                  <select class="form-control no-border-radius" name="status" id="status" >
                                    <option value="">Select Status</option>
                                    <option>New Lead</option>
                                    <option>Not contacted</option>
                                    <option>Not interested</option>
                                    <option>Contacted</option>
                                    <option>Visited</option>
                                    <option>Possible</option>
                                    <option>Attempted to contact</option>
                                    <option>To be Contacted later</option>
                                    <option>Quotation Sent</option>
                                    <option>Junk Lead</option>
                                    <option>Lost Lead</option>
                                    <option>Converted</option>

                                    <option>Mandate received</option>
                                    <option>Documents under preparation</option>
                                    <option>Case Sent to IEPF</option>
                                    <option>Case Resolved</option>
                                    <option>Final Payment Received</option>
                                    <option>Case closed</option>
				  </select>
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/span-->
                            <div class="row">
                            <div class="col-md-6">
                              <div class="form-group">
                                <label>Select state</label>
                                <select class="form-control no-border-radius" name="state" id="state" onchange="showCity(this.value)">
                                  <option value="">Select state</option>
                                  <?php echo $state; ?>
                                </select>
                              </div>
                            </div>
                            <!--/span-->
                            <div class="col-md-6">
                              <div class="form-group">
                                <label>Select City</label>
                                <select class="form-control no-border-radius" name="city" id="city" >
                                  <option value="">Select city</option>
                                  <?php echo $cty; ?>
                                </select>
                              </div>
                            </div>
                            </div>
                            <div class="row">
                            <div class="col-md-6">
                              <div class="form-group">
                                <label>Address</label>
                                <textarea name="address" id="address" class="form-control no-border-radius" placeholder="Address"></textarea>
                              </div>
                            </div>
                            <div class="col-md-6">
                              <label>Remarks</label>
                              <textarea name="remark" id="remark" class="form-control no-border-radius" placeholder="Remark"></textarea>
                            </div>
                            </div>
                            <div class="form-actions right" style="text-align:right;">
							 <button type="submit" name="submit" class="btn blue no-border-radius"> Add Lead</button>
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
           <!-- Important Note about page -->
        <div class="row">
        <div class="col-md-12">
		<div class="box box-default no-border-radius">
		<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title">User Guidelines:</h3>
		</div>
		<div class="box-body" >
		1.	“Add new Lead” tab displays a form to fill lead details to generate auto analytical reports for analysis &amp; follow-up by sales person.
		<br>2.	Goodpick BORG requests you to provide accurate lead details so that analytical reports can be useful &amp; must be correct report card of sales/ Marketing Team.
		<br>3.	Make sure that Company/Person Name, contact no &amp; Reporting Date must be entered correctly as it would not be editable once form is submitted.
		
		</div>
		</div>
		</div>
		</div>
		<!-- /Important Note about page --> 
		  </div>
        </section>
        <!--END TAB INFO-->
      </div>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
  <script src="jquery.datetimepicker.full.min.js"></script>
  <script src="tinyscrollbar.js"></script>
  <script type="text/javascript">
    jQuery('#datetimepicker').datetimepicker();
    jQuery('#datetimepicker2').datetimepicker();

  </script>
  	  <script>
function showUser(str) {
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("product").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getservices.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>

	  <script>
function showCity(str) {
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("city").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getcity.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>
   <script type="text/javascript">
            window.onload = function()
            {
                // The plain javascript api is very similar to the jquery version with some exceptions.
                // There is no chaining like in the jquery api. So when you create a instance it
                // will return all methods and properties.
                //
                var $scrollbar = document.getElementById("scrollbar1")
                ,   scrollbar  = tinyscrollbar($scrollbar)
                ;

                // You can now call methods liks scrollbar.update() or scrollbar.contentPosition

                // Here is a example how you can bind the move event to the scrollbar container.
                //
                $scrollbar.addEventListener("move", function()
                {
                    console.log(scrollbar.contentPosition);
                }, false);
            }
        </script>
        
<?php
} //end of check login if condition
?>