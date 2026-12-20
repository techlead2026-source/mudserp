<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
     
  visited($_SERVER['REMOTE_ADDR'], 'Visited:Setting Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
	  	  
 
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================//     
     
 
	 $target_dir = "images/";
$file_name = basename($_FILES["logo"]["name"]);
$target_file = $target_dir . basename($_FILES["logo"]["name"]);
$target_file1 = $target_dir ."logo".$_POST['cid'].".jpg";

$file_names = basename($_FILES["stamp"]["name"]);
$target_files = $target_dir . basename($_FILES["stamp"]["name"]);
$target_file1s = $target_dir ."stamp".$_POST['cid'].".jpg";
$uploadOk = 1;
$imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
$imageFileTypes = pathinfo($target_files,PATHINFO_EXTENSION);

	  
	  if (isset($_POST['cancel']))
         {
			echo"<script>window.location='index.php'</script>"; 
		 }
	  
	 if (isset($_POST['submit']))
         {
	
	
if((isset($_FILES['logo']) && !empty($_FILES['logo']['name'])) || (isset($_FILES['stamp']) && !empty($_FILES['stamp']['name'])))
{
	if($imageFileType != "jpg" && $imageFileTypes != "jpg") {
//    echo"<script>alert('Sorry, only jpg files are allowed.')</script>";
     echo "<script>alert('Sorry, only jpg files are allowed.!');window.location.href='accounts_settings.php';</script>";
    $uploadOk = 0;
}

if ($uploadOk == 0) {
    echo"<script>alert('your logo & stamp is not uploaded');</script>";

} 

else {  
 
move_uploaded_file($_FILES["logo"]["tmp_name"], $target_file1);
move_uploaded_file($_FILES["stamp"]["tmp_name"], $target_file1s);
 }
 
}

    $query="update user set bank_details='".$_POST['bank_details']."', b_email='".mysql_real_escape_string($_POST['b_email'])."', senderid='".mysql_real_escape_string($_POST['senderid'])."',order_note='".mysql_real_escape_string($_POST['order_note'])."',inv_note='".mysql_real_escape_string($_POST['inv_note'])."',inv_head='".$_POST['inv_head']."',inv_cash_head='".$_POST['inv_cash_head']."',add_loc='".mysql_real_escape_string($_POST['add_loc'])."',od_email='".mysql_real_escape_string($_POST['od_email'])."',od_alrt_freq='".mysql_real_escape_string($_POST['od_alrt_freq'])."',od_sms='".mysql_real_escape_string($_POST['od_sms'])."',logo='../".$target_file1."',stamp='../".$target_file1s."' where level='admin' and company='".$_SESSION['company']."'";
    $rstran = mysql_query($query, $db) or die (mysql_error($db));
 
    $qry_ac_s="select * from select_module where company_id='".$_SESSION['company_id']."'";
    $rst_ac_s = mysql_query($qry_ac_s, $db) or die (mysql_error($db));
    $r_ac_s = mysql_fetch_assoc($rst_ac_s); 
    if($r_ac_s){ 
         $query="update select_module set gst_dis='".$_REQUEST['gst_dis']."' where company_id='".$_SESSION['company_id']."'";
        $rstran = mysql_query($query, $db) or die (mysql_error($db));
    }else{
        $gst_dis =$_REQUEST['gst_dis'];
        $comp_id =$_SESSION['company_id'];
        $query ="INSERT INTO select_module (ms,gst_dis, af, sd, iss, hr, company_id)
        VALUES ('Yes','$gst_dis','Yes','Yes','Yes', 'Yes',$comp_id)";
		$rstran = mysql_query($query, $db) or die (mysql_error($db));
    }

    print'<script>alert ("Account Settings Updated Successfully");</script>';  
  print'<script>window.location="accounts_settings.php?p=1";</script>';

}
	$qrytransv="select * from user where level='admin' and company='".$_SESSION['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv); 
	 ?>
<html lang="en">
  <head>
<!---
	<style>
	.control-label{
	text-align:left;
	float:left;
	}
	</style>
	--->
  </head>
  <body>
  
  <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
      <!---      <li><a href="index.php"><i class="fa fa-pencil"></i>Accounting & Finance</a></li> -->
            <li class="active"><a >Settings-Accounts & Finanace</a></li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Settings-Accounts & Finanace</h1>
        </section>
  
 <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                   <li class="">
                      <a href="lead_settings.php">Marketing & Sales</a>
                  </li>
                  <li class="active">
                      <a href="accounts_settings.php?p=1">Accounting & Finance</a>
                  </li>
                 <?php 
                if($_SESSION['product_type']=='ERP'){  
                ?>
                 <li class="">
                      <a href="service_settings.php?p=1">Service Desk</a>
                  </li>
                      
                <li class="">
                      <a href="inventory_settings.php?p=1">Inventory & SCM</a>
                   </li>
                
                <li class="">
                      <a href="hr_settings.php?p=1">Human Resource</a>
                   </li>
                <li class="">
                    <a href="task_settings.php?p=1">Task Force</a>
                </li>
                <?php } ?>
                </ul>
              </div>
            </div>
          </div>
        </section>
  
  
  
  
        <div class="container-fluid">
		
        <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
        	<div class="portlet box yellow">
              <div class="portlet-title">
                <div class="caption">
                  <i class="fa fa-gears"></i>
                  Settings-Accounts & Finanace
                </div>
              </div>
  
  <div class="portlet-body form">
			    		<form role="form" method="post" class="horizontal-form" action="accounts_settings.php" enctype="multipart/form-data">
						<div class="form-body">
						<h3 class="form-section">Email & Mobile Alert Settings:</h3>
  
  
 <!---- 
  
  <div id="main">
  
	
	<div id="page-content-wrapper">
	

        <div class="container">
		<div style="margin-bottom:20px;">


</div>
        <div class="row centered-form">
        <center>
		<div class="col-xs-12 col-sm-12 col-md-12">
        	<div class="panel panel-default">
        		<div class="panel-heading" style="background-image: url(../images/panel.jpg);">
			    		<h3 class="panel-title" style="text-align:left; color:white;"><b>Account Manager >> Settings </b></h3>
			 			</div>
			 			<div class="panel-body">
			    		<form role="form" method="post" action="settings.php" enctype="multipart/form-data">
									
									
									<div class="row">
										<div class="form-group col-xs-10 col-sm-10 col-md-10 col-md-offset-1" style="background-color:#de3c41;">
			    						<b style="float:left; color:white;">Email & Mobile Alert Settings:</b>
										</div>
									</div>
									
									<div class="row">
-->
										<?php 
																						
										if($rowre['od_email']=='Deactivate')
										{
										$act_e = '';
										$dact_e = 'checked';
										}
										else
										{
										$act_e = 'checked';
										$dact_e = '';
										}
										
										if($rowre['od_sms']=='Deactivate')
										{
										$act_s = '';
										$dact_s = 'checked';
										}
										else
										{
										$act_s = 'checked';
										$dact_s = '';
										}
										
											if($rowre['od_email_alert']!='Yes')
											{
											$disabled_e = 'disabled';
											$act_e = '';
										    $dact_e = '';
											}
											else{ $disabled_e = ''; }
											
											if($rowre['od_sms_alert']!='Yes')
											{
											$disabled_s = 'disabled';
											$act_s = '';
										    $dact_s = '';
											}
											else{ $disabled_s = ''; }
											?>
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Email Alert Setting:</label>
										</div>
			    						<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="hidden" name="cid" id="cid" class="form-control input-sm" value="<?php echo $rowre['sno'] ?>">
										<input type="radio" name="od_email" id="od_email" value="Activate" <?php echo $act_e; echo $disabled_e; ?>><span style="font-family:verdana; font-size:12px;">Activate</span> &nbsp;&nbsp;&nbsp;
<input type="radio" name="od_email" id="od_email" value="Deactivate" <?php echo $dact_e; echo $disabled_e; ?>><span style="font-family:verdana; font-size:12px;">Deactivate</span>
										</div>
									
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Mobile alert Setting:</label>
										</div>
									
			    						<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="radio" name="od_sms" id="od_sms" value="Activate" <?php echo $act_s; echo $disabled_s; ?>><span style="font-family:verdana; font-size:12px;">Activate</span> &nbsp;&nbsp;&nbsp;
<input type="radio" name="od_sms" id="od_sms" value="Deactivate" <?php echo $dact_s; echo $disabled_s; ?>><span style="font-family:verdana; font-size:12px;">Deactivate</span>
										</div>	
									</div>
                                            <div class="clearfix"></div>
									<div class="row">
																			
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Email Alert Sender:</label>
										</div>
			    						<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="text" name="b_email" id="b_email" class="form-control input-sm" placeholder="Ex-billing@yourcompany.com" value="<?php echo $rowre['b_email'] ?>">
										</div>
									
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Mobile alert Sender:</label>
										</div>
									
			    						<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="text" name="senderid" id="senderid" class="form-control input-sm" placeholder="Ex-MDLUSM" maxlength="6" pattern=".{6,6}" value="<?php echo $rowre['senderid'] ?>">
										</div>	
									</div>
									
                                            <div class="row">
										<div class="col-xs-3 col-md-offset-1">
										<label class="control-label">Frequency of Overdue email alert</label>
										</div>
										
										<?php 
										if($rowre['od_alrt_freq']=='15')
										{
										$one = '';
										$three = '';
                                                                                $seven = '';
                                                                                $fifteen = 'checked';
										}
										elseif($rowre['od_alrt_freq']=='7')
										{
										$one = '';
										$three = '';
                                                                                $seven = 'checked';
                                                                                $fifteen = '';
										}
                                                                                elseif($rowre['od_alrt_freq']=='3')
										{
										$one = '';
										$three = 'checked';
                                                                                $seven = '';
                                                                                $fifteen = '';
										}
                                                                                else
										{
										$one = 'checked';
										$three = '';
                                                                                $seven = '';
                                                                                $fifteen = '';
										}
										?>
										<div class="form-group col-xs-4">
										<input type="radio" name="od_alrt_freq" id="add_loc" value="1" <?php echo $one; ?>><span style="font-family:verdana; font-size:12px;">Daily</span> &nbsp;&nbsp;&nbsp;
<input type="radio" name="od_alrt_freq" id="add_loc" value="3" <?php echo $three; ?>><span style="font-family:verdana; font-size:12px;">3 days</span> &nbsp;&nbsp;&nbsp;
<input type="radio" name="od_alrt_freq" id="add_loc" value="7" <?php echo $seven; ?>><span style="font-family:verdana; font-size:12px;">7 days</span> &nbsp;&nbsp;&nbsp;
<input type="radio" name="od_alrt_freq" id="add_loc" value="15" <?php echo $fifteen; ?>><span style="font-family:verdana; font-size:12px;">15 days</span>
										</div>
									
										
									</div>
                                            
                                            
									<div class="form-body">
										<!--<div class="form-group col-xs-10 col-sm-10 col-md-10 col-md-offset-1" style="background-color:#53ad47;">
			    						<b style="float:left; color:white;">Enter Invoice Details(Applicable for Account Manager):</b>  
                                        
										</div> -->
                                    <h3 class="form-section">Invoice Settings:</h3>
                                    
									</div>
									
                                            <div class="row" >
                                                                            <label class="col-md-2 col-md-offset-1">  Discount Before GST</label>
                    <div class="form-group col-md-4">
                       
                        <select name="gst_dis"class="form-control input-sm" >
                            <option value="">-- Select  Discount Before GST--</option>
                            <option  <?php if($before_dis_gst =='Yes'){ echo "selected";}?> value="Yes">Yes</option>
                            <option  <?php if($before_dis_gst =='No'){ echo "selected";}?>  value="No">No</option>
                        </select>
                    </div>
                                                                            <div class="clearfix"></div>
                                                                            <div style="display: none;">
                                                                                
                                                                           
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Address Location:</label>
										</div>
										
										<?php 
										if($rowre['add_loc']=='bottom')
										{
										$abv = '';
										$btm = 'checked';
										}
										else
										{
										$abv = 'checked';
										$btm = '';
										}
										?>
										<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="radio" name="add_loc" id="add_loc" value="top" <?php echo $abv; ?>><span style="font-family:verdana; font-size:12px;">On the Top</span> &nbsp;&nbsp;&nbsp;
<input type="radio" name="add_loc" id="add_loc" value="bottom" <?php echo $btm; ?>><span style="font-family:verdana; font-size:12px;">On the Bottom</span>
										</div>
									 </div>
										
									</div>
									
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Upload Logo:</label>
										</div>
										<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="file" name="logo" id="logo" class="form-control input-sm" value="<?php echo $rowre['logo'] ?>">
										</div>
									
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Upload Signature:</label>
										</div>
										<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="file" name="stamp" id="stamp" class="form-control input-sm" value="<?php echo $rowre['stamp'] ?>">
										</div>
									</div>
									
                                    <!---        <div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Invoice(Product) Header:</label>
										</div>
										<div class="form-group col-xs-3">
										<textarea name="inv_head" id="inv_head" class="form-control input-sm"><?php echo $rowre['inv_head'] ?></textarea>
										</div>
									
                                                <div class="col-xs-2">
										<label class="control-label"> Invoice(Product) Cash Header:</label>
										</div>
										<div class="form-group col-xs-3">
										<textarea name="inv_cash_head" id="inv_cash_head" class="form-control input-sm"><?php echo $rowre['inv_cash_head'] ?></textarea>
										</div>
                                                
									</div>
                                    ---->        
									
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Invoice Note:</label>
										</div>
										<div class="form-group col-xs-6 col-sm-6 col-md-6">
										<textarea name="inv_note" id="inv_note" class="form-control input-sm"><?php echo $rowre['inv_note'] ?></textarea>
										</div>
									
									</div>
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Order Note:</label>
										</div>
										<div class="form-group col-xs-6 col-sm-6 col-md-6">
										<textarea name="order_note" id="order_note" class="form-control input-sm"><?php echo $rowre['order_note'] ?></textarea>
										</div>
									
									</div>
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Bank Details:</label>
										</div>
										<div class="form-group col-xs-6 col-sm-6 col-md-6">
										<textarea name="bank_details" id="bank_details" class="form-control input-sm"><?php echo $rowre['bank_details'] ?></textarea>
										</div>
									
									</div>
							
                              
                        <div class="form-actions left" style="text-align:right;">
							<input type="submit" name="submit" value="Update" class="btn blue no-border-radius">
							<input type="reset" name="reset" value="Reset" class="btn default no-border-radius">
							</div>
						
                        
						<!--			
							<div class="form-group col-xs-2 col-sm-2 col-md-2 col-md-offset-3">			    			
			    			<input type="submit" name="cancel" value="Cancel" class="btn btn-primary btn-block">
							</div>
							
							<div class="form-group col-xs-2 col-sm-2 col-md-2">			    			
			    			<input type="reset" name="reset" value="Reset" class="btn btn-primary btn-block">
							</div>
						
			    			<div class="form-group col-xs-2 col-sm-2 col-md-2">			    			
			    			<input type="submit" name="submit" value="Update" class="btn btn-primary btn-block">
							</div>
							
                            -->

							<!---<div class="form-group col-xs-12 col-sm-12 col-md-12 col-md-offset-1">
			    						<b style="float:left;">Note-  Mobile sender has to be approved before activating mobile alerts by sending request from "email support" from the main dashboard.</b>
			    					</div>
			    		
  
  --->
  
  
  </form>
			    	</div>
	    		</div>
    		</div>
			</center>
    	</div>
		
  <!-- Important Note about page -->
        <div class="row">
		<div class="col-md-12">
		<div class="box box-default no-border-radius">
		<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title">Note-</h3>
		</div>
		<div class="box-body" >
		1.	Mobile sender has to be approved before activating mobile alerts by sending request from "email support" from the main dashboard.
		
		
		</div>
		</div>
		</div>
		</div>
		<!-- /Important Note about page -->	
  
    </div>
      </div>
    <?php include_once('footer.php'); ?>
	</div>
  </body>
</html>
<?php
}
	 ?>




