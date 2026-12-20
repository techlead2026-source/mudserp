<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 


		
		if (isset($_POST['submit']))
         {
		 
		 $qrystate="select * from states where sno='".$_POST['state']."'";
      $rsstate = mysql_query($qrystate) or die (mysql_error($db));
      $rowstate = mysql_fetch_assoc($rsstate);
      
$s_date = date('Y-m-d',strtotime($_POST['s_date']));
$p_date = date('Y-m-d',strtotime($_POST['p_date']));   

$source_chk = "SELECT * FROM lead_source WHERE name='".$_POST['source']."' and (company_id=0 or company_id='".$_SESSION['company_id']."')";
$rs_source_chk = mysql_query($source_chk);
$source_num = mysql_num_rows($rs_source_chk);
if($source_num == 0)
{
$source_insert = "INSERT INTO lead_source(name,company_id) values('".mysql_real_escape_string($_POST['source'])."','".$_SESSION['company_id']."')";
$rs_source_insert = mysql_query($source_insert);
}
$qrylead_k="select * from lead_info where  sno='".$_POST['id']."' and company='".$_SESSION['company']."'";
$rslead_k = mysql_query($qrylead_k) or die (mysql_error($db));
$rowlead_k = mysql_fetch_assoc($rslead_k);
if($_REQUEST['status'] != $rowlead_k['status']){
    $cnt_log="Lead status has been updated from ". $rowlead_k['status']."  to ".$_REQUEST['status'];
     $qryupdt1="insert into lead_logs_trans (visits,lead_id,user_id,comment,company) values ('".$_REQUEST['status']."','".$_POST['id']."','".$_SESSION['user_id']."','".$cnt_log."','".$_SESSION['company']."')";
      $rsupdt1 = mysql_query($qryupdt1) or die (mysql_error($db));  
}
if($_REQUEST['s_date'] != date('d-m-Y',strtotime($rowlead_k['next_call']))){
    $cnt_log1 ="Next follow up date has been updated from ".$rowlead_k['next_call']." to ".$s_date;
     $qryupdt1_k="insert into lead_logs_trans (lead_id,user_id,comment,company) values ('".$_POST['id']."','".$_SESSION['user_id']."','".$cnt_log1."','".$_SESSION['company']."')";
    $rsupdt1_k = mysql_query($qryupdt1_k) or die (mysql_error($db));  
}
$last_update= date('Y-m-d H:i:s');
$query1="update lead_info set last_update='".$last_update."', dealsize ='".mysql_real_escape_string($_POST['dealsize'])."', lead_company='".mysql_real_escape_string($_POST['lead_company'])."', person_name='".mysql_real_escape_string($_POST['person_name'])."', email='".mysql_real_escape_string($_POST['email'])."', product='".mysql_real_escape_string($_POST['product'])."', product_s='".mysql_real_escape_string($_POST['product_s'])."', source='".mysql_real_escape_string($_POST['source'])."', status='".mysql_real_escape_string($_POST['status'])."', next_call='".mysql_real_escape_string($s_date)."', date='".mysql_real_escape_string($p_date)."', state='".mysql_real_escape_string($rowstate['name'])."', city='".mysql_real_escape_string($_POST['city'])."', remark='".mysql_real_escape_string($_POST['remark'])."', address='".mysql_real_escape_string($_POST['address'])."' where sno='".$_POST['id']."' and company='".$_SESSION['company']."'";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

if($_POST['status']=='Converted')
{
	$queryck="select * from customer where name= '".mysql_real_escape_string($_POST['lead_company'])."' and company='".$_SESSION['company']."'";
$rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
$num=  mysql_num_rows($rstrans);

if ($num==0 && $_POST['lead_company']!='' && $_POST['lead_company']!=' ')
{

if($_POST['email']=='')
{
  $num_email=0;  
}
else{
   $qry_email="select * from customer where email='".$_POST['email']."'";
    $rs_email=mysql_query($qry_email, $db);
    $num_email=mysql_num_rows($rs_email);  
}

if($num_email==0)
{
  	
        $query1="insert into customer (name,userid,adder,converter,contact,email,address,source,company,company_id) 
	values ('".mysql_real_escape_string($_POST['lead_company'])."','".mysql_real_escape_string($_POST['person_name'])."',"
        . "'".mysql_real_escape_string($_POST['lead_adder'])."','".$_SESSION['company_id']."',
		'".mysql_real_escape_string($_POST['contact'])."' ,'".mysql_real_escape_string($_POST['email'])."','".mysql_real_escape_string($_POST['address'])."','".mysql_real_escape_string($_POST['source'])."','".$_SESSION['company']."','".$_SESSION['company_id']."')";
    $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
}
else{
    echo "<script>alert('Email ID Already Exists');</script>"; 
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
		
                //                -------------------old code-------------------
//		mail($to,$subject,$message,$headers);
//                 -------------------New Mail Function with api-------------------
                if(($message!='')&& ($subject!='') && ($to!='') && ($from_mail!=''))
                {
                    $message2 = str_replace("#mail_data", $message, $a_temp_message1); 
                 $message3 = str_replace("#Company_name", $from_name, $message2); 
                    send_mail($message3,$subject,$to,$from_mail,$from_name); 
                }
	  
//          echo "<script>alert('Test');</script>";


}
$page_url =$_REQUEST['page_url'];
visited($_SERVER['REMOTE_ADDR'], 'Updated Lead/ Lead ID '.$_GET['id'], $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
    print'<script>alert ("Lead successfully updated");</script>';  
	print'<script>window.location="'.$page_url.'"</script>';
 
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
		
$qrylead="select * from lead_info where sno='".$_GET['id']."'";
$rslead = mysql_query($qrylead) or die (mysql_error($db));
$rowlead = mysql_fetch_assoc($rslead);

$qrystate1="select * from states where name='".$rowlead['state']."'";
$rsstate1 = mysql_query($qrystate1) or die (mysql_error($db));
$rowstate1 = mysql_fetch_assoc($rsstate1);

/*********************
*start lead source list
**********************/
$qry_source="SELECT * FROM lead_source WHERE company_id=0 or company_id='".$_SESSION['company_id']."';";
$rs_source = mysql_query($qry_source) or die (mysql_error($db));
$source_list='';
while($row_source = mysql_fetch_assoc($rs_source))
{
  $source_list.="<option value='".$row_source['name']."'>";
}
/*********************
*stop lead source list
**********************/
visited($_SERVER['REMOTE_ADDR'], 'Visited:Update Lead Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

         //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 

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
            <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
			<li><a href="index.php">Marketing & Sales</a></li>
            <li><a href="lead.php?p=1">View All Lead</a></li>
            <li class="active">Update Lead</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Update Lead</h1>
        </section>
        <!-- BEGIN TAB SECTION-->
    <!---    <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                  <li class="active">
                      <a href="lead.php?p=1">View All Lead</a>
                  </li>
                  <li class="">
                      <a href="lead_mis.php?p=1">View Miss Call Lead</a>
                  </li>
                  <li class="">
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
        </section>  -->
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
                          <i class="fa fa-gift"></i>Update Lead
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form method="post" action="update_lead.php?p=1" class="horizontal-form">
                          <div class="form-body">
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Company or Person Name(Used for billing purpose)</label>
                                  <input type="hidden" name="p" id="p" value="<?php echo $_GET['p']; ?>">
                                    <input type="hidden" name="id" id="id" value="<?php echo $_GET['id']; ?>">
                                    <input type="hidden" name="lead_adder"  value="<?php echo $rowlead['lead_adder']; ?>"> 
                                    <input type="text" name="lead_company" id="lead_company" class="form-control" placeholder="Company Name" value="<?php echo $rowlead['lead_company']; ?>" >
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Contact Person</label>
                                  <input type="text" name="person_name" id="person_name" class="form-control" placeholder="Contact Person" value="<?php echo $rowlead['person_name']; ?>" >
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/row-->
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Contact No</label>
                                  <input type="text" name="contact" id="contact" class="form-control" readonly="true" placeholder="Contact No." value="<?php echo $rowlead['contact']; ?>" >
                                  <input type="hidden" name="page_url"  readonly="true" value="<?php echo $_SERVER['HTTP_REFERER']; ?>" >
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Email Id</label>
                                  <input type="email" name="email" id="email" class="form-control" placeholder="Email ID" value="<?php echo $rowlead['email']; ?>" >
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/row-->
                            <div class="row">
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Select Reporting Date</label>
                                  <input type="text" name="p_date" id="p_date" class="form-control" autocomplete="off" placeholder="Reporting Date" value="<?php echo date('d-m-Y',strtotime($rowlead['date'])); ?>" >
                                </div>
                              </div>
                              <div class="col-md-3">
                                <div class="form-group">
                                  <label class="control-label">Next Follow Date</label>
                                  <input type="text" name="s_date" id="s_date" class="form-control" autocomplete="off" value="<?php echo date('d-m-Y',strtotime($rowlead['next_call'])); ?>" placeholder="Next Follow Date">
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Deal Size</label>
                                  <input type="text" name="dealsize"  class="form-control" autocomplete="off" value="<?php echo $rowlead['dealsize']; ?>" placeholder="Deal Size">
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Select Category</label>
                                  <select name="product_s" id="product_s" class="form-control" onchange="showUser(this.value)" ><option><?php echo $rowlead['product_s']; ?></option><?php echo $cat ?></select>
                                </div>
                              </div>
                              <!--/span-->
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label">Select Product / Service</label>
                                  <select name="product" id="product" class="form-control" ><option><?php echo $rowlead['product']; ?></option><?php echo $ser ?></select>
                                </div>
                              </div>
                              <!--/span-->
                            </div>
                            <!--/row-->
                            <div class="row">
                              <!--
							  <div class="col-md-6">
                                <div class="form-group">
                                  <label>Select Lead Source</label>
                                  <select name="source" id="source" class="form-control" >
                                    <option><?php echo $rowlead['source']; ?></option>
                                   <?php echo $source_list; ?>
                                  </select>
                                </div>
                              </div>
							  -->
							  <div class="col-md-6">
                                <div class="form-group">
                                  <label>Select Lead Source</label>
                                  <input list="source" class="form-control no-border-radius" name="source" value="<?php echo $rowlead['source']; ?>">
								  <datalist name="source" id="source" >
                                    <?php echo $source_list; ?>
                                  </datalist>
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="form-group">
                                  <label class="control-label no-border-radius">Select Lead Status</label>
                                  <select name="status" id="status" class="form-control" ><option><?php echo $rowlead['status']; ?></option>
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
                                <select name="state" id="state" class="form-control" placeholder="State" onchange="showCity(this.value)"><option value="<?php echo $rowstate1['sno']; ?>"><?php echo $rowlead['state']; ?></option><?php echo $state; ?></select>
                              </div>
                            </div>
                            <!--/span-->
                            <div class="col-md-6">
                              <div class="form-group">
                                <label>Select City</label>
                                <select name="city" id="city" class="form-control" placeholder="City" ><option><?php echo $rowlead['city']; ?></option><?php echo $cty; ?><option>Others</option></select>
                              </div>
                            </div>
                            </div>
                            <div class="row">
                            <div class="col-md-6">
                              <div class="form-group">
                                <label>Address</label>
                                <textarea name="address" id="address" class="form-control no-border-radius" placeholder="Address"><?php echo $rowlead['address']; ?></textarea>
                              </div>
                            </div>
                            <div class="col-md-6">
                              <label>Remarks</label>
                              <textarea name="remark" id="remark" class="form-control no-border-radius" placeholder="Remark"><?php echo $rowlead['remark']; ?></textarea>
                            </div>
                            </div>
                            <div class="form-actions right" style="text-align:right">
                                <button type="submit" name="submit" class="btn blue no-border-radius">Update Lead</button>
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
          </div>
        </section>
        <!--END TAB INFO-->
      </div>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
  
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