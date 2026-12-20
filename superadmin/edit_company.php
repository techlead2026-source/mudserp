<?php
include_once ('chklogin.php');
if ($val == 1){



  $target_dir = "../admin/images/";
$file_name = basename($_FILES["logo"]["name"]);
$target_file = $target_dir . basename($_FILES["logo"]["name"]);
$target_file1 = $target_dir ."logo".$_POST['cid'].".jpg";

$file_names = basename($_FILES["stamp"]["name"]);
$target_files = $target_dir . basename($_FILES["stamp"]["name"]);
$target_file1s = $target_dir ."stamp".$_POST['cid'].".jpg";
$uploadOk = 1;
$imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
$imageFileTypes = pathinfo($target_files,PATHINFO_EXTENSION);
	  
	 if (isset($_POST['submit']))
         {
			 
			 if((isset($_FILES['logo']) && !empty($_FILES['logo']['name'])) || (isset($_FILES['stamp']) && !empty($_FILES['stamp']['name'])))
{
			 
			 if($imageFileType != "jpg" && $imageFileTypes != "jpg") {
    echo"<script>alert('Sorry, only jpg files are allowed.')</script>";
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
 
$sms_alert="lead_sms_user_id='".$_POST['lead_sms_user_id']."',lead_sms_password='".$_POST['lead_sms_password']."',lead_sms_sender_id='".$_POST['lead_sms_sender_id']."',lead_sms_mobile='".$_POST['lead_sms_mobile']."',lead_sms_api='".$_POST['lead_sms_api']."',lead_sms_data='".$_POST['lead_sms_data']."',api_sms_alert='".$_POST['api_sms_alert']."',api_email_alert='".$_POST['api_email_alert']."',";	
$query="update user set name='".$_POST['name']."',userid='".$_POST['userid']."', password='".$_POST['password']."',company='".$_POST['company']."',address='".$_POST['address']."',mobile='".$_POST['mobile']."',email='".$_POST['email']."', b_email='".mysql_real_escape_string($_POST['b_email'])."', senderid='".mysql_real_escape_string($_POST['senderid'])."',tax_no='".$_POST['tax']."',pan_no='".$_POST['pan']."',tin_no='".$_POST['tin']."',size='".$_POST['size']."',nature='".$_POST['nature']."',type='".$_POST['type']."',s_date='".$_POST['s_date']."',e_date='".$_POST['e_date']."',user_no='".$_POST['user_no']."',inv_ser='".$_POST['inv_ser']."',inv_int='".$_POST['inv_int']."',inv_cnt='".$_POST['inv_cnt']."',inv_mail='".$_POST['inv_mail']."',inv_place='".$_POST['inv_place']."',inv_court='".$_POST['inv_court']."',sms_alert='".$_POST['s_alert']."',email_alert='".$_POST['e_alert']."',od_sms_alert='".$_POST['od_sms_alert']."',od_email_alert='".$_POST['od_email_alert']."',lead_sms_alert='".$_POST['lead_sms_alert']."',lead_email_alert='".$_POST['lead_email_alert']."',ivr_sndr='".mysql_real_escape_string($_POST['ivr_sndr'])."',ivr_msg='".mysql_real_escape_string($_POST['ivr_msg'])."',ivr_uid='".mysql_real_escape_string($_POST['ivr_uid'])."',ivr_pswd='".mysql_real_escape_string($_POST['ivr_pswd'])."' where sno='".$_POST['cid']."'";
$rstran = mysql_query($query, $db) or die (mysql_error($db));

$query1="update user set e_date='".$_POST['e_date']."' where company='".$_POST['company']."'";
$rstran1 = mysql_query($query1, $db) or die (mysql_error($db));

$qrytransv="select * from user_lead where company='".$_POST['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
	  $rowtransv = mysql_num_rows($rstransv);
	  if($rowtransv > 0)
	  {

$query2="update user_lead set $sms_alert lead_add_sms='".mysql_real_escape_string($_POST['lead_add_sms'])."',mis_uid='".mysql_real_escape_string($_POST['mis_uid'])."',mis_pwd='".mysql_real_escape_string($_POST['mis_pwd'])."',mis_snd='".mysql_real_escape_string($_POST['mis_snd'])."' where company='".$_POST['company']."'";
$rstran2 = mysql_query($query2, $db) or die (mysql_error($db));
}
	  else
	  {
	  $query2="insert into user_lead (lead_add_sms,mis_uid,mis_pwd,mis_snd,lead_sms_api,lead_sms_user_id,lead_sms_password,lead_sms_sender_id,lead_sms_mobile,lead_sms_data,api_sms_alert,api_email_alert,company)values('".mysql_real_escape_string($_POST['lead_add_sms'])."','".mysql_real_escape_string($_POST['mis_uid'])."','".mysql_real_escape_string($_POST['mis_pwd'])."','".mysql_real_escape_string($_POST['mis_snd'])."' ,'".mysql_real_escape_string($_POST['lead_sms_api'])."' ,'".mysql_real_escape_string($_POST['lead_sms_user_id'])."' ,'".mysql_real_escape_string($_POST['lead_sms_password'])."' ,'".mysql_real_escape_string($_POST['lead_sms_sender_id'])."' ,'".mysql_real_escape_string($_POST['lead_sms_mobile'])."' ,'".mysql_real_escape_string($_POST['lead_sms_data'])."' ,'".mysql_real_escape_string($_POST['api_sms_alert'])."' ,'".mysql_real_escape_string($_POST['api_email_alert'])."' ,'".$_POST['company']."')";
$rstran2 = mysql_query($query2, $db) or die (mysql_error($db));
	  
	  }
          
          //support manager query
          $qry_id = "select company_id from company_info where company_name='".$_POST['company']."'";
	  $rs_id = mysql_query($qry_id,$db) or die (mysql_error($db));
	  $row_id = mysql_fetch_array($rs_id);
          
          $qry_support = "select * from user_support where company_id='".$row_id['company_id']."'";
	  $rs_support = mysql_query($qry_support,$db) or die (mysql_error($db));
	  $row_support = mysql_fetch_array($rs_support);
          
          $qry_support = "select * from user_support where company_id='".$row_id['company_id']."'";
	  $rs_support = mysql_query($qry_support,$db) or die (mysql_error($db));
	  $row_num = mysql_num_rows($rs_support);
	  if($row_num > 0)
	  {

                $query2="update user_support set amc_msg='".$_POST['amc_msg']."', email_alert_sup='".$_POST['support_email_alert']."',sms_alert_sup='".$_POST['support_sms_alert']."',sms_senderid='".$_POST['suprt_sndr']."',sms_userid='".$_POST['suprt_uid']."',sms_pswd='".$_POST['suprt_pswd']."' where company_id='".$row_id['company_id']."'";
              $rstran2 = mysql_query($query2, $db) or die (mysql_error($db));
            }
            else
            {
              $query2="insert into user_support (email_alert_sup,amc_msg,sms_alert_sup,sms_senderid,sms_userid,sms_pswd,userid,company_id)values"
                    . "('".$_POST['support_email_alert']."','".$_POST['amc_msg']."','".$_POST['support_sms_alert']."','".$_POST['suprt_sndr']."','".$_POST['suprt_uid']."','".$_POST['suprt_pswd']."','".$_POST['userid']."' ,'".$row_id['company_id']."')";
                  $rstran2 = mysql_query($query2, $db) or die (mysql_error($db));

            }
             if($_POST['e_date__1']) {
          $lic_query="update licence_info set  acc_exp='".mysql_real_escape_string($_POST['e_date__1'])."', "
            . "lead_exp='".mysql_real_escape_string($_POST['e_date__1'])."', "
            . "support_exp='".mysql_real_escape_string($_POST['e_date__1'])."', "
            . "task_exp='".mysql_real_escape_string($_POST['e_date__1'])."', "
            . "hr_exp='".mysql_real_escape_string($_POST['e_date__1'])."'"
            . " where company_id='".$row_id['company_id']."'";
            $rstran = mysql_query($lic_query, $db) or die (mysql_error($db));
            
            $qry_lic = "select * from user_license_info where lic_key ='".$_POST['lic_key']."' and comp_type='company' and company='".$_POST['company']."'";
            $rs_lic = mysql_query($qry_lic,$db) or die (mysql_error($db));
            $row_num_lic = mysql_num_rows($rs_lic);
            if($row_num_lic > 0)
            {
                $lic_query="update user_license_info  set  expired_date='".mysql_real_escape_string($_POST['e_date__1'])."'"
                . " where lic_key ='".$_POST['lic_key']."'  and comp_type='company' and company='".$_POST['company']."'";
                $rstran = mysql_query($lic_query, $db) or die (mysql_error($db));
            }
        }

          $qry_inventory = "select * from inventory_setting where company_id='".$row_id['company_id']."'";
	  $rs_inventory = mysql_query($qry_inventory,$db) or die (mysql_error($db));
	  $row_num_inv = mysql_num_rows($rs_inventory);
	  if($row_num_inv > 0)
	  {

                  $query2="update inventory_setting set inventory_msg='".$_POST['sms_content']."',"
                       . " email_alert_sup='".$_POST['inventory_email_alert']."',"
                       . "sms_alert_sup='".$_POST['inventory_sms_alert']."',"
                       . "sms_senderid='".$_POST['inventory_sender_id']."',"
                       . "sms_userid='".$_POST['inventory_id']."',sms_pswd='".$_POST['inventory_password']."' where company_id='".$row_id['company_id']."'";
              $rstran2 = mysql_query($query2, $db) or die (mysql_error($db));
            }
            else
            {
         
               $query2="insert into inventory_setting "
                     . "(email_alert_sup,"
                     . "inventory_msg,"
                     . "sms_alert_sup,sms_senderid,"
                    . "sms_userid,sms_pswd,userid,company_id)values"
                    . "('".$_POST['inventory_email_alert']."','".$_POST['sms_content']."','".$_POST['inventory_sms_alert']."',"
                    . "'".$_POST['inventory_sender_id']."','".$_POST['inventory_id']."','".$_POST['inventory_password']."','".$_POST['userid']."' ,'".$row_id['company_id']."')";
                  $rstran2 = mysql_query($query2, $db) or die (mysql_error($db));

            }
//          --------------------------
           $qry_inventory = "select * from hr_setting  where company_id='".$row_id['company_id']."'";
	  $rs_inventory = mysql_query($qry_inventory,$db) or die (mysql_error($db));
	  $row_num_inv = mysql_num_rows($rs_inventory);
	  if($row_num_inv > 0)
	  {

                  $query2="update hr_setting  set hr_msg='".$_POST['hr_sms_content']."',"
                       . " email_alert_sup='".$_POST['hr_email_alert']."',"
                       . "sms_alert_sup='".$_POST['hr_sms_alert']."',"
                       . "sms_senderid='".$_POST['hr_sender_id']."',"
                       . "sms_userid='".$_POST['hr_id']."',sms_pswd='".$_POST['hr_password']."' where company_id='".$row_id['company_id']."'";
              $rstran2 = mysql_query($query2, $db) or die (mysql_error($db));
            }
            else
            {
         
               $query2="insert into hr_setting "
                     . "(email_alert_sup,"
                     . "hr_msg,"
                     . "sms_alert_sup,sms_senderid,"
                    . "sms_userid,sms_pswd,userid,company_id)values"
                    . "('".$_POST['hr_email_alert']."','".$_POST['hr_sms_content']."','".$_POST['hr_sms_alert']."',"
                    . "'".$_POST['hr_sender_id']."','".$_POST['hr_id']."','".$_POST['hr_password']."','".$_POST['userid']."' ,'".$row_id['company_id']."')";
                  $rstran2 = mysql_query($query2, $db) or die (mysql_error($db));

            }
//          --------------------------
            
          /********************************
           * BEGIN Comapny Main Email and SMS alert Settings
           ********************************/
          
          $qry_info="update company_info set email_alert_sup='".$_POST['company_email_alert']."',sms_alert_sup='".$_POST['company_sms_alert']."',sms_senderid='".$_POST['company_sndr']."',sms_userid='".$_POST['company_uid']."',sms_pswd='".$_POST['company_pswd']."' where company_id='".$row_id['company_id']."'";
$exe_info = mysql_query($qry_info, $db) or die (mysql_error($db));
          
          /********************************
           * END Comapny Main Email and SMS alert Settings
           ********************************/
 $qry_comp = "select * from company_config_setting where comp_id='".$row_id['company_id']."'";
	  $rs_comp= mysql_query($qry_comp,$db) or die (mysql_error($db));
	  $row_num_comp = mysql_num_rows($rs_comp);
	  if($row_num_comp > 0)
	  {
            $qry_info="update company_config_setting set user_id='".$row_id['sms_userid']."',password='".$row_id['sms_pswd']."',sender_id='".$row_id['sms_senderid']."',api_url='http://smsby2.in/sendsms.php?username=[@username]&password=[@password]&sender=[@sender]&mobile=[@number]&message=[@msg]&route=T' where comp_id='".$row_id['company_id']."'";
            $exe_info = mysql_query($qry_info, $db) or die (mysql_error($db)); 
          }else{
               $query2="INSERT INTO `company_config_setting` (`sno`, `comp_id`, `user_id`, `password`, `sender_id`, `api_url`, `brand_name`) VALUES "
                       . "(NULL, '".$row_id['company_id']."', '".$row_id['sms_userid']."', '".$row_id['sms_pswd']."', '".$row_id['sms_senderid']."', 'http://smsby2.in/sendsms.php?username=[@username]&password=[@password]&sender=[@sender]&mobile=[@number]&message=[@msg]&route=T', '".$row_id['company_name']."');";
                  $rstran2 = mysql_query($query2, $db) or die (mysql_error($db));
          }
    print'<script>alert ("Updated Successfully");</script>';  
 echo "<script language=javascript>window.location = 'edit_company.php?id=".$_GET['id']."'</script>"; 

}
    
          
$qrytransv="select * from user where sno='".$_GET['id']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv);
	  
	   
	  $qry_lead = "select * from user_lead where company='".$rowre['company']."'";
	  $rs_lead = mysql_query($qry_lead,$db) or die (mysql_error($db));
	  $row_lead = mysql_fetch_array($rs_lead);
          
          $qry_id = "select * from company_info where company_name='".$rowre['company']."'";
	  $rs_id = mysql_query($qry_id,$db) or die (mysql_error($db));
	  $row_id = mysql_fetch_array($rs_id);
          
          if($row_id['email_alert_sup']==1)
          {
              $email_alert_com_val=1;
              $email_alert_com_name='Yes';
          }
          else{
              $email_alert_com_val=0;
              $email_alert_com_name='No';
          }
          
          if($row_id['sms_alert_sup']==1)
          {
              $sms_alert_com_val=1;
              $sms_alert_com_name='Yes';
          }
          else{
              $sms_alert_com_val=0;
              $sms_alert_com_name='No';
          }
          
         $qry_support = "select * from user_support where company_id='".$row_id['company_id']."'";
	  $rs_support = mysql_query($qry_support,$db) or die (mysql_error($db));
	  $row_support = mysql_fetch_array($rs_support);
	 
          if($row_support['email_alert_sup']==1)
          {
              $email_alert_sup_val=1;
              $email_alert_sup_name='Yes';
          }
          else{
              $email_alert_sup_val=0;
              $email_alert_sup_name='No';
          }
          
          if($row_support['sms_alert_sup']==1)
          {
              $sms_alert_sup_val=1;
              $sms_alert_sup_name='Yes';
          }
          else{
              $sms_alert_sup_val=0;
              $sms_alert_sup_name='No';
          }
          $qry_inv1= "select * from inventory_setting where company_id='".$row_id['company_id']."'";
	  $rs_inv1 = mysql_query($qry_inv1,$db) or die (mysql_error($db));
	  $row_inv1 = mysql_fetch_array($rs_inv1);
          
          $qry_hr= "select * from hr_setting where company_id='".$row_id['company_id']."'";
	  $rs_hr = mysql_query($qry_hr,$db) or die (mysql_error($db));
	  $row_hr = mysql_fetch_array($rs_hr);
	 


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
            <li class="active">Update Company</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Update Company</h1>
        </section>
    
        <div class="container-fluid">
            <div class="row">
             <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow no-border-radius">
                      <div class="portlet-title">
                        <div class="caption">
                        <i class="fa fa-gift"></i>
                        Update Company
                      </div>
                    </div>
                      <div class="portlet-body form">
                      <!------ Main Content Here------>
                      <form role="form" method="post" action="edit_company.php?id=<?php echo $_GET['id']; ?>" enctype="multipart/form-data">
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label">Company:</label>
										</div>
										<div class="form-group col-xs-3 col-sm-3 col-md-3">
											<input type="hidden" name="cid" id="cid" class="form-control input-sm" readonly="true" value="<?php echo $rowre['sno'] ?>">
											<input type="text" name="company" id="company" class="form-control input-sm" readonly="true" value="<?php echo $rowre['company'] ?>">
										</div>
									
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Name:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			                <input type="text" name="name" id="name" class="form-control input-sm" value="<?php echo $rowre['name'] ?>">
			    					</div>
									</div>
									
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> User ID:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			                <input type="text" name="userid" id="userid" class="form-control input-sm" value="<?php echo $rowre['userid'] ?>" readonly="true">
			    					</div>
									
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Password:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			                <input type="text" name="password" id="password" class="form-control input-sm" value="<?php echo $rowre['password'] ?>">
			    					</div>
									</div>
			    													
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Contact No:</label>
										</div>
			    													<div class="form-group col-xs-3 col-sm-3 col-md-3">
			    				<input type="text" name="mobile" id="mobile" class="form-control input-sm" value="<?php echo $rowre['mobile'] ?>">
			    			</div>
									
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Email:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			                <input type="email" name="email" id="email" class="form-control input-sm" value="<?php echo $rowre['email'] ?>">
			    					</div>
									</div>
			    							    				
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> VAT/S.Tax No:</label>
										</div>
									
																			<div class="form-group col-xs-3 col-sm-3 col-md-3">
			    						<input type="text" name="tax" id="tax" class="form-control input-sm" value="<?php echo $rowre['tax_no'] ?>">
			    					</div>
									
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> PAN No:</label>
										</div>
									
																			<div class="form-group col-xs-3 col-sm-3 col-md-3">
			    						<input type="text" name="pan" id="pan" class="form-control input-sm" value="<?php echo $rowre['pan_no'] ?>" >
			    					</div>
									</div>
									
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Company Size:</label>
										</div>
									
																			<div class="form-group col-xs-3 col-sm-3 col-md-3">
			    						<input type="text" name="size" id="size" class="form-control input-sm" value="<?php echo $rowre['size'] ?>" >
			    					</div>
									
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Business Nature:</label>
										</div>
			    													<div class="form-group col-xs-3 col-sm-3 col-md-3">
			    				<input type="text" name="nature" id="nature" class="form-control input-sm" value="<?php echo $rowre['nature'] ?>" >
			    			</div>
									</div>
									
									
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Company Type:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			                <select name="type" id="type" class="form-control input-sm" >
										<option><?php echo $rowre['type'] ?></option>
										<option>Partnership</option>
										<option>Private Limited</option>
										<option>Proprietary</option>
										<option>Public Limited</option>
										</select>
			    					</div>
									
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Cre. Date:</label>
										</div>
			    													<div class="form-group col-xs-3 col-sm-3 col-md-3">
			    				<input type="text" name="s_date" id="s_date" class="form-control input-sm" value="<?php echo $rowre['s_date'] ?>" >
			    			</div>
									</div>
									
									
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Module Exp. Date:</label>
										</div>
									<?php
                                                                         $expired_date='';
                                                                            $company = $rowre['company'];
                                                                            $lic_key = $rowre['lic_key'];
                                                                             $lic_q="SELECT * FROM user_license_info WHERE comp_type='company' and company='$company' and lic_key='".mysql_real_escape_string($lic_key)."' limit 0,1";
                                                                               $check = mysql_query($lic_q)or die(mysql_error());
                                                                              $check2 = mysql_num_rows($check);
                                                                              if ($check2 == 1) {
                                                                                  while($info = mysql_fetch_array( $check )) 	
                                                                                  {
                                                                                      $expired_date =$info['expired_date'];
                                                                                  }
                                                                              }
                                                                        ?>
                                                                            <div class="form-group col-xs-3 col-sm-3 col-md-3">
                                                                                <input type="hidden" name="e_date"  value="<?php echo $rowre['e_date'] ?>" >
                                                                                <input type="hidden" name="lic_key"  value="<?php echo $rowre['lic_key'] ?>" >
                                                                                <input type="hidden" name="lic_key"  value="<?php echo $rowre['lic_key'] ?>" >
                                                                            <input type="text" name="e_date__1" id="e_date" class="form-control input-sm" value="<?php echo $expired_date; ?>" >
			    					</div>
									
									<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> No. of User:</label>
										</div>
			    													<div class="form-group col-xs-3 col-sm-3 col-md-3">
			    				<input type="text" name="user_no" id="user_no" class="form-control input-sm" placeholder="Enter Number of User Allowed" value="<?php echo $rowre['user_no'] ?>" >
			    			</div>
									</div>
									
									
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label">Daily SMS Alert:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			                <select name="s_alert" id="s_alert" class="form-control input-sm" value="<?php echo $rowre['sms_alert'] ?>" ><option value="<?php echo $rowre['sms_alert'] ?>"><?php echo $rowre['sms_alert'] ?></option>
							<option value="Yes">Yes</option>
								<option value="No">No</option>
							</select>
			    					</div>
									
									<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label">Daily Email Alert:</label>
										</div>
			    													<div class="form-group col-xs-3 col-sm-3 col-md-3">
			    				<select name="e_alert" id="e_alert" class="form-control input-sm" ><option value="<?php echo $rowre['email_alert'] ?>"><?php echo $rowre['email_alert'] ?></option>
								
								<option value="Yes">Yes</option>
								<option value="No">No</option>
								</select>
			    			</div>
									</div>
									
									
									
									
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label">OD SMS Alert:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			                <select name="od_sms_alert" id="od_sms_alert" class="form-control input-sm" value="<?php echo $rowre['od_sms_alert'] ?>" ><option value="<?php echo $rowre['od_sms_alert'] ?>"><?php echo $rowre['od_sms_alert'] ?></option>
							<option value="Yes">Yes</option>
								<option value="No">No</option>
							</select>
			    					</div>
									
									<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label">OD Email Alert:</label>
										</div>
			    													<div class="form-group col-xs-3 col-sm-3 col-md-3">
			    				<select name="od_email_alert" id="od_email_alert" class="form-control input-sm" ><option value="<?php echo $rowre['od_email_alert'] ?>"><?php echo $rowre['od_email_alert'] ?></option>
								
								<option value="Yes">Yes</option>
								<option value="No">No</option>
								</select>
			    			</div>
									</div>
									
									
										<div class="row">
																			
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Billing Email:</label>
										</div>
			    													<div class="form-group col-xs-3 col-sm-3 col-md-3">
			    				<input type="text" name="b_email" id="b_email" class="form-control input-sm" value="<?php echo $rowre['b_email'] ?>">
			    			</div>
									
									<div class="col-xs-2 col-sm-2 col-md-2  col-md-offset-1">
										<label class="control-label"> Sender ID:</label>
										</div>
									
			    						<div class="form-group col-xs-3 col-sm-3 col-md-3">
										<input type="text" name="senderid" id="senderid" class="form-control input-sm" maxlength="6" pattern=".{6,6}"  value="<?php echo $rowre['senderid'] ?>">
			                
							
			    					
									</div>	
									
									</div>
									
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> TIN No:</label>
										</div>
									
																			<div class="form-group col-xs-3 col-sm-3 col-md-3">
			    						<input type="text" name="tin" id="tin" class="form-control input-sm" value="<?php echo $rowre['tin_no'] ?>">
			    					</div>									
										
									<div class="col-xs-2 col-md-offset-1">
										<label class="control-label"> Address:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
																			<textarea name="address" id="address" class="form-control input-sm"><?php echo $rowre['address'] ?></textarea>
			                
							
			    					
									</div>	
									
									</div>
									<div class="form-group col-xs-12 col-sm-12 col-md-12">
			    						Enter Invoice Details(For Account Manager)
			    					</div>
									
									
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> VAT/S.Tax %:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			                <input type="text" name="inv_ser" id="inv_ser" class="form-control input-sm" value="<?php echo $rowre['inv_ser'] ?>">
			    					</div>
									
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Interest %:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			                <input type="text" name="inv_int" id="inv_int" class="form-control input-sm" value="<?php echo $rowre['inv_int'] ?>">
			    					</div>
									</div>
									
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Contact No:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			                <input type="text" name="inv_cnt" id="inv_cnt" class="form-control input-sm" value="<?php echo $rowre['inv_cnt'] ?>">
			    					</div>
									
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Email:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			                <input type="email" name="inv_mail" id="inv_mail" class="form-control input-sm" value="<?php echo $rowre['inv_mail'] ?>">
			    					</div>
									</div>
									
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Bank City:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			                <input type="text" name="inv_place" id="inv_place" class="form-control input-sm" value="<?php echo $rowre['inv_place'] ?>">
			    					</div>
									
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Judiciary Place:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			                <input type="text" name="inv_court" id="inv_court" class="form-control input-sm" value="<?php echo $rowre['inv_court'] ?>">
			    					</div>
									</div>
									
									
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Upload Logo:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			                <input type="file" name="logo" id="logo" class="form-control input-sm" value="<?php echo $rowre['logo'] ?>">
			    					</div>
									
										<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> Upload Stamp:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			                <input type="file" name="stamp" id="stamp" class="form-control input-sm" value="<?php echo $rowre['stamp'] ?>">
			    					</div>
									</div>
									
									<div class="form-group col-xs-12 col-sm-12 col-md-12" style="text-align:left;">
			    						<b>Enter Details For Lead Manager:</b>
			    					</div>
									
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label">Lead Manager SMS Alert </label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			                <select name="lead_sms_alert" id="lead_sms_alert" class="form-control input-sm" value="<?php echo $rowre['lead_sms_alert'] ?>" ><option value="<?php echo $rowre['lead_sms_alert'] ?>"><?php echo $rowre['lead_sms_alert'] ?></option>
							<option value="Yes">Yes</option>
								<option value="No">No</option>
							</select>
			    					</div>
									
									<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label">New Lead Email Alert (Manually Added):</label>
										</div>
			    													<div class="form-group col-xs-3 col-sm-3 col-md-3">
			    				<select name="lead_email_alert" id="lead_email_alert" class="form-control input-sm" ><option value="<?php echo $rowre['lead_email_alert'] ?>"><?php echo $rowre['lead_email_alert'] ?></option>
								
								<option value="Yes">Yes</option>
								<option value="No">No</option>
								</select>
			    			</div>
									</div>
									
									
								<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label">SMS Account Userid:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			                <input type="text" name="ivr_uid" id="ivr_uid" class="form-control input-sm" value="<?php echo $rowre['ivr_uid'] ?>" >
			    					</div>
									
									<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label">SMS Account Password:</label>
										</div>
			    													<div class="form-group col-xs-3 col-sm-3 col-md-3">
			    				<input type="text" name="ivr_pswd" id="ivr_pswd" class="form-control input-sm" value="<?php echo $rowre['ivr_pswd'] ?>">
								
			    			</div>
									</div>	
									
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Sender ID:</label>
										</div>
									
																			<div class="form-group col-xs-3 col-sm-3 col-md-3">
			    						<input type="text" name="ivr_sndr" id="ivr_sndr" class="form-control input-sm" maxlength="6" pattern=".{6,6}" value="<?php echo $rowre['ivr_sndr'] ?>">
			    					</div>									
										
									<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label"> New Lead SMS:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
																			<textarea name="lead_add_sms" id="lead_add_sms" class="form-control input-sm"><?php echo $row_lead['lead_add_sms']; ?></textarea>
			                
							
			    					
									</div>	
									
									</div>
									
									<div class="form-group col-xs-12 col-sm-12 col-md-12" style="text-align:left;">
			    						<b>Mis Call Lead Alert Setting:</b>
			    					</div>
									
									
									<!-- Mis Call Settings -->
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label">SMS Account Userid:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
			                <input type="text" name="mis_uid" id="mis_uid" class="form-control input-sm" value="<?php echo $row_lead['mis_uid']; ?>">
			    					</div>
									
									<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label">SMS Account Password:</label>
										</div>
			    													<div class="form-group col-xs-3 col-sm-3 col-md-3">
			    				<input type="text" name="mis_pwd" id="mis_pwd" class="form-control input-sm" value="<?php echo $row_lead['mis_pwd']; ?>">
								
			    			</div>
									</div>	
									
									<div class="row">
										<div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label"> Sender ID:</label>
										</div>
									
																			<div class="form-group col-xs-3 col-sm-3 col-md-3">
			    						<input type="text" name="mis_snd" id="mis_snd" class="form-control input-sm" maxlength="6" pattern=".{6,6}" value="<?php echo $row_lead['mis_snd']; ?>">
			    					</div>									
										
									<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label">New Lead SMS:</label>
										</div>
									
			    															<div class="form-group col-xs-3 col-sm-3 col-md-3">
																			<textarea name="ivr_msg" id="ivr_msg" class="form-control input-sm"><?php echo $rowre['ivr_msg'] ?></textarea>
			                
							
			    					
									</div>	
									
									</div>
									<!--------------------Start Lead API Details------------->
                                                                        <div class="form-group col-xs-12 col-sm-12 col-md-12" style="text-align:left;">
			    						<b>Lead API Alert Setting:</b>
			    					</div>
									
									
									<!-- Mis Call Settings -->
									<div class="row">
                                                                            <div class="col-xs-2 col-sm-2 col-md-2">
                                                                                <label class="control-label">Userid:</label>
                                                                            </div>									
                                                                            <div class="form-group col-xs-3 col-sm-3 col-md-3">
                                                                                <input type="text" name="lead_sms_user_id" class="form-control input-sm" value="<?php echo $row_lead['lead_sms_user_id']; ?>">
                                                                            </div>
									
                                                                            <div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label">Password:</label>
                                                                            </div>
                                                                            <div class="form-group col-xs-3 col-sm-3 col-md-3">
                                                                                <input type="text" name="lead_sms_password" class="form-control input-sm" value="<?php echo $row_lead['lead_sms_password']; ?>">
                                                                            </div>
									</div>	
									<div class="row">
                                                                            <div class="col-xs-2 col-sm-2 col-md-2">
                                                                                <label class="control-label">Sender ID:</label>
                                                                            </div>									
                                                                            <div class="form-group col-xs-3 col-sm-3 col-md-3">
                                                                                <input type="text" name="lead_sms_sender_id" class="form-control input-sm" value="<?php echo $row_lead['lead_sms_sender_id']; ?>">
                                                                            </div>
									
                                                                            <div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
                                                                                <label class="control-label" style="line-height: 13px;">Mobile Number <Br><span style="margin-top: -7px;font-size: 9px;">(If company alert is required)</span>:</label>
                                                                            </div>
                                                                            <div class="form-group col-xs-3 col-sm-3 col-md-3">
                                                                                <input type="text" name="lead_sms_mobile" class="form-control input-sm" value="<?php echo $row_lead['lead_sms_mobile']; ?>">
                                                                            </div>
									</div>	
									
									<div class="row">
                                                                            <div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label">API URL:</label>
                                                                            </div>									
                                                                            <div class="form-group col-xs-3 col-sm-3 col-md-3">
                                                                                <textarea name="lead_sms_api" class="form-control"><?php echo $row_lead['lead_sms_api']; ?></textarea>
                                                                                <!--<input type="text" name="mis_snd" id="mis_snd" class="form-control input-sm" maxlength="6" pattern=".{6,6}" value="">-->
                                                                            </div>									
                                                                            <div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label">Lead SMS:</label>
                                                                            </div>									
                                                                            <div class="form-group col-xs-3 col-sm-3 col-md-3">
                                                                                <textarea name="lead_sms_data" class="form-control"><?php echo $row_lead['lead_sms_data']; ?></textarea>
                                                                                <!--<input type="text" name="mis_snd" id="mis_snd" class="form-control input-sm" maxlength="6" pattern=".{6,6}" value="">-->
                                                                            </div>						
										
                                                                            <div class="col-xs-2 col-sm-2 col-md-2">
										<label class="control-label">SMS Alert:</label>
                                                                            </div>
                                                                            <?php $rt=''; if($row_lead['api_sms_alert']=='0'){$rt='selected';} ?>
                                                                            <div class="form-group col-xs-3 col-sm-3 col-md-3">
                                                                                <select name="api_sms_alert" class="form-control input-sm" > 
                                                                                    <option value="1">Yes</option>
                                                                                    <option <?php echo $rt;?> value="0">No</option>
                                                                                </select>
                                                                            </div>
                                                                            <div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
										<label class="control-label">Email Alert:</label>
                                                                            </div>
                                                                            <?php $rt=''; if($row_lead['api_email_alert']=='0'){$rt='selected';} ?>
                                                                            <div class="form-group col-xs-3 col-sm-3 col-md-3">
                                                                                <select name="api_email_alert" class="form-control input-sm" > 
                                                                                    <option value="1">Yes</option>
                                                                                    <option <?php echo $rt;?> value="0">No</option>
                                                                                </select>
                                                                            </div>
									</div>
									<!--------------------End Lead API Details------------->
									<div class="form-group col-xs-12 col-sm-12 col-md-12" style="text-align:left;">
			    						<b>Enter Details For Support Manager:</b>
			    					</div>
									
		<div class="row">
		<div class="col-xs-2 col-sm-2 col-md-2">
		<label class="control-label">Support Manager Email Alert </label>
		</div>
                <div class="form-group col-xs-3 col-sm-3 col-md-3">
                <select name="support_email_alert" class="form-control input-sm" ><option value="<?php echo $email_alert_sup_val; ?>"><?php echo $email_alert_sup_name; ?></option>
		<option value="1">Yes</option>
		<option value="0">No</option>
		</select>
		</div>
		
                <div class="col-xs-2 col-md-offset-1">
		<label class="control-label">Support Manager SMS Alert </label>
		</div>
                <div class="form-group col-xs-3 col-sm-3 col-md-3">
                <select name="support_sms_alert" class="form-control input-sm" ><option value="<?php echo $sms_alert_sup_val; ?>"><?php echo $sms_alert_sup_name; ?></option>
		<option value="1">Yes</option>
		<option value="0">No</option>
		</select>
		</div>
                </div>
                                                                        
                <div class="row">
		<div class="col-xs-2 col-sm-2 col-md-2">
		<label class="control-label">SMS Account Userid:</label>
		</div>
                <div class="form-group col-xs-3 col-sm-3 col-md-3">
		<input type="text" name="suprt_uid" class="form-control input-sm" value="<?php echo $row_support['sms_userid'] ?>">
                </div>
		
                <div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
		<label class="control-label">SMS Account Password:</label>
		</div>
                <div class="form-group col-xs-3 col-sm-3 col-md-3">
		<input type="text" name="suprt_pswd" class="form-control input-sm" value="<?php echo $row_support['sms_pswd'] ?>">
                </div>
		</div>	
									
		<div class="row">
		<div class="col-xs-2 col-sm-2 col-md-2">
		<label class="control-label"> Sender ID:</label>
		</div>
		<div class="form-group col-xs-3 col-sm-3 col-md-3">
		<input type="text" name="suprt_sndr" class="form-control input-sm" maxlength="6" pattern=".{6,6}" value="<?php echo $row_support['sms_senderid'] ?>">
		</div>
		<div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
                    <label class="control-label"> AMC Expiry Alert SMS:</label>
		</div>
		<div class="form-group col-xs-3 col-sm-3 col-md-3">
                    <textarea name="amc_msg" class="form-control input-sm" ><?php echo $row_support['amc_msg']; ?></textarea>
		</div>
                </div>
			
                <!-- Vconnect Email and SMS Settings -->
                 
                <div class="form-group col-xs-12 col-sm-12 col-md-12" style="text-align:left;">
		<b>Enter Details For Vconnect SMS & Email Settings:</b>
		</div>
									
		<div class="row">
		<div class="col-xs-2 col-sm-2 col-md-2">
		<label class="control-label">Vconnect Email Alert </label>
		</div>
                <div class="form-group col-xs-3 col-sm-3 col-md-3">
                <select name="company_email_alert" class="form-control input-sm" ><option value="<?php echo $email_alert_com_val; ?>"><?php echo $email_alert_com_name; ?></option>
		<option value="1">Yes</option>
		<option value="0">No</option>
		</select>
		</div>
		
                <div class="col-xs-2 col-md-offset-1">
		<label class="control-label">Vconnect SMS Alert </label>
		</div>
                <div class="form-group col-xs-3 col-sm-3 col-md-3">
                <select name="company_sms_alert" class="form-control input-sm" ><option value="<?php echo $sms_alert_com_val; ?>"><?php echo $sms_alert_com_name; ?></option>
		<option value="1">Yes</option>
		<option value="0">No</option>
		</select>
		</div>
                </div>
                                                                        
                <div class="row">
		<div class="col-xs-2 col-sm-2 col-md-2">
		<label class="control-label">SMS Account Userid:</label>
		</div>
                <div class="form-group col-xs-3 col-sm-3 col-md-3">
		<input type="text" name="company_uid" class="form-control input-sm" value="<?php echo $row_id['sms_userid'] ?>">
                </div>
		
                <div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
		<label class="control-label">SMS Account Password:</label>
		</div>
                <div class="form-group col-xs-3 col-sm-3 col-md-3">
		<input type="text" name="company_pswd" class="form-control input-sm" value="<?php echo $row_id['sms_pswd'] ?>">
                </div>
		</div>	
									
		<div class="row">
		<div class="col-xs-2 col-sm-2 col-md-2">
		<label class="control-label"> Sender ID:</label>
		</div>
		<div class="form-group col-xs-3 col-sm-3 col-md-3">
		<input type="text" name="company_sndr" class="form-control input-sm" maxlength="6" pattern=".{6,6}" value="<?php echo $row_id['sms_senderid'] ?>">
		</div>
                </div>
                <div class="row">
                    <div class="col-md-12" style="    text-align: left;padding-bottom: 30px;"> Inventory Settings :<br></div>
                    <!--<label class="control-label col-md-12"> Inventory Setting</label>-->
                    <div class="col-xs-2">
                        <label class="control-label">SMS Alert </label>
                    </div>
                    <div class="form-group col-xs-3 col-sm-3 col-md-3">
                        <select name="inventory_sms_alert" class="form-control input-sm" >
                            <option value="<?php echo $row_inv1['sms_alert_sup'];?>"><?php if($row_inv1['sms_alert_sup'] == '1') { echo "yes"; } else { echo "No"; }?></option>
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                    <div class="col-xs-2 col-md-offset-1">
                        <label class="control-label">Email Alert </label>
                    </div>
                    <div class="form-group col-xs-3 col-sm-3 col-md-3 ">
                        <select name="inventory_email_alert" class="form-control input-sm" >
                            <option value="<?php echo $row_inv1['email_alert_sup'];?>"><?php if($row_inv1['email_alert_sup'] == '1') { echo "yes"; } else { echo "No"; }?></option>
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                     
                </div>
                <div class="row"> 
                    <div class="col-xs-2">
                        <label class="control-label">SMS Account Userid</label>
                    </div>
                    <div class="form-group col-xs-3 col-sm-3 col-md-3">
                       <input type="text" value="<?php echo $row_inv1['sms_userid'];?>" name="inventory_id" class="form-control" />
                    </div>
                    <div class="col-xs-2 col-md-offset-1">
                        <label class="control-label">SMS Account Password: </label>
                    </div>
                    <div class="form-group col-xs-3 col-sm-3 col-md-3 ">
                        <input type="text" value="<?php echo $row_inv1['sms_pswd'];?>" name="inventory_password" class="form-control" />
                    </div>
                    <div class="col-xs-2 col-sm-2 col-md-2">
                        <label class="control-label"> Sender ID:</label>
                    </div>
                    <div class="form-group col-xs-3 col-sm-3 col-md-3">
                        <input type="text" name="inventory_sender_id" class="form-control input-sm" maxlength="6" pattern=".{6,6}" value="<?php echo $row_inv1['sms_senderid'];?>">
                    </div>
                     <div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
                        <label class="control-label"> SMS Content</label>
                    </div>
                    <div class="form-group col-xs-3 col-sm-3 col-md-3">
                        <textarea name="sms_content" class="form-control input-sm"><?php echo $row_inv1['inventory_msg'];?></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12" style="    text-align: left;padding-bottom: 30px;"> HR Settings :<br></div>
                    <!--<label class="control-label col-md-12"> Inventory Setting</label>-->
                    <div class="col-xs-2">
                        <label class="control-label">SMS Alert </label>
                    </div>
                    <div class="form-group col-xs-3 col-sm-3 col-md-3">
                        <select name="hr_sms_alert" class="form-control input-sm" >
                            <option value="<?php echo $row_hr['sms_alert_sup'];?>"><?php if($row_hr['sms_alert_sup'] == '1') { echo "yes"; } else { echo "No"; }?></option>
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                    <div class="col-xs-2 col-md-offset-1">
                        <label class="control-label">Email Alert </label>
                    </div>
                    <div class="form-group col-xs-3 col-sm-3 col-md-3 ">
                        <select name="hr_email_alert" class="form-control input-sm" >
                            <option value="<?php echo $row_hr['email_alert_sup'];?>"><?php if($row_hr['email_alert_sup'] == '1') { echo "yes"; } else { echo "No"; }?></option>
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                     
                </div>
                <div class="row"> 
                    <div class="col-xs-2">
                        <label class="control-label">SMS Account Userid</label>
                    </div>
                    <div class="form-group col-xs-3 col-sm-3 col-md-3">
                       <input type="text" value="<?php echo $row_hr['sms_userid'];?>" name="hr_id" class="form-control" />
                    </div>
                    <div class="col-xs-2 col-md-offset-1">
                        <label class="control-label">SMS Account Password: </label>
                    </div>
                    <div class="form-group col-xs-3 col-sm-3 col-md-3 ">
                        <input type="text" value="<?php echo $row_hr['sms_pswd'];?>" name="hr_password" class="form-control" />
                    </div>
                    <div class="col-xs-2 col-sm-2 col-md-2">
                        <label class="control-label"> Sender ID:</label>
                    </div>
                    <div class="form-group col-xs-3 col-sm-3 col-md-3">
                        <input type="text" name="hr_sender_id" class="form-control input-sm" maxlength="6" pattern=".{6,6}" value="<?php echo $row_hr['sms_senderid'];?>">
                    </div>
                     <div class="col-xs-2 col-sm-2 col-md-2 col-md-offset-1">
                        <label class="control-label"> SMS Content</label>
                    </div>
                    <div class="form-group col-xs-3 col-sm-3 col-md-3">
                        <textarea name="hr_sms_content" class="form-control input-sm"><?php echo $row_hr['hr_msg'];?></textarea>
                    </div>
                </div>
                
                <!-- /Vconnect main Email and SMS Settings -->
                                                                        
									<input type="submit" name="submit" value="Update" class="btn btn-info btn-block">
									</div>
			    						    			
			    			
			    		
			    		</form>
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
