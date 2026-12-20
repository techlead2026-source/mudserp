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
     
  
	  
	 if (isset($_POST['submit']))
         { 
            $qrytransv="select * from sales_setup where company_id='".$_SESSION['company_id']."'";
            $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
            $rowre = mysql_fetch_assoc($rstransv); 
            if($rowre){ 
                  $query="update sales_setup set 
                  deal_size='".$_REQUEST['deal_size']."',
                  phone_no_c='".$_REQUEST['phone_no_c']."', 
                  email_id_c='".$_REQUEST['email_id_c']."', 
                  company_person_c='".$_REQUEST['company_person_c']."', 
                  phone_no_duplicate='".$_REQUEST['phone_no_duplicate']."', 
                  company_duplicate='".$_REQUEST['company_duplicate']."', 
                  email_duplicate='".$_REQUEST['email_duplicate']."', 
                  reporting_date_c='".$_REQUEST['reporting_date_c']."',
                  product='".$_REQUEST['product']."', 
                  sales_setup_custom='".$_REQUEST['sales_setup_custom']."', 
                  lead_status='".$_REQUEST['lead_status']."',
                  lead='".$_POST['lead']."',
                  greeting='".$_POST['greeting']."',
                  address='".$_POST['address']."',
                  other_info='".$_POST['other_info']."' 
                  where company_id='".$_SESSION['company_id']."'";
                $rstran = mysql_query($query, $db) or die (mysql_error($db));
            }else{
               
                $sales_setup_custom =$_REQUEST['sales_setup_custom'];
                $product =$_REQUEST['product'];
                $lead_status =$_REQUEST['lead_status'];
                
                $lead =$_REQUEST['lead'];
                $greeting =$_REQUEST['greeting'];
                $address =$_REQUEST['address'];
                $other_info =$_REQUEST['other_info'];
                $deal_size =$_REQUEST['deal_size'];
                $phone_no_duplicate=$_REQUEST['phone_no_duplicate'];
                $company_duplicate=$_REQUEST['company_duplicate'];
                $email_duplicate=$_REQUEST['email_duplicate'];
                
                $phone_no_c =$_REQUEST['phone_no_c'];
                $email_id_c =$_REQUEST['email_id_c'];
                $company_person_c =$_REQUEST['company_person_c'];
                $reporting_date_c =$_REQUEST['reporting_date_c'];
                $comp_id =$_SESSION['company_id'];
                $query ="INSERT INTO sales_setup (deal_size,phone_no_c,email_id_c,company_person_c,reporting_date_c,product,sales_setup_custom,lead_status, lead, greeting, address, other_info, phone_no_duplicate, email_duplicate, company_duplicate, company_id)
VALUES ('$deal_size','$phone_no_c','$email_id_c','$company_person_c','$reporting_date_c','$product','$sales_setup_custom','$lead_status','$lead','$greeting','$address', '$other_info', '$phone_no_duplicate', '$email_duplicate', '$company_duplicate', '$comp_id')";
                $rstran = mysql_query($query, $db) or die (mysql_error($db));
            }
            

    print'<script>alert ("Sales Setup Updated Successfully");</script>';  
     print'<script>window.location="sales_setup.php?p=1";</script>';
         }
    $qrytransv="select * from sales_setup where company_id='".$_SESSION['company_id']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv); 
      if($rowre){
//          print_r($rowre);
      }
//	$qrytransv="select * from user where level='admin' and company='".$_SESSION['company']."'";
//      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
//      $rowre = mysql_fetch_assoc($rstransv); 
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
            <li class="active"><a >Make your Custom Lead Form</a></li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Make your Custom Lead Form</h1>
        </section>
  
  <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
                  <?php 
                  $live_page=$page_link;
                if($_SESSION['product_type']=='ERP'){  
                    $live_page=$page_link."/admin/";
                }
                ?>
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                   <li class="active">
                      <a href="<?php echo $live_page;?>sales_setup.php">Custom Lead Form</a>
                  </li>
                  <li class="">
                      <a href="<?php echo $live_page;?>customer_setup.php">Custom Customer Form</a>
                  </li>
               <!---   <li class="">
                      <a href="accounts_settings.php?p=1">Accounting & Finance</a>
                  </li>   --->
                <?php 
                if($_SESSION['product_type']=='ERP'){  
                ?>
                 <li class="">
                      <a href="<?php echo $live_page;?>select_module.php">Module Setup</a>
                  </li>
                  
           <!---           
                <li class="">
                      <a href="inventory_settings.php?p=1">Inventory & SCM</a>
                   </li>
                
                <li class="">
                      <a href="hr_settings.php?p=1">Human Resource</a>
                   </li>  --->
                <?php } ?>
                    <li class="">
                      <a href="<?php echo $live_page;?>customer_order_status.php">Custom Order Status</a>
                    </li>

                    <li class="">
                      <a href="<?php echo $live_page;?>add_lead_status1.php?select=1">Stage Status</a>
                    </li>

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
                  Make your Custom Lead Form
                </div>
              </div>
  
            <div class="portlet-body form">
                <form role="form" method="post" class="form-horizontal" action="sales_setup.php" enctype="multipart/form-data">
                     <div class="col-md-10 col-md-offset-1">
                        <p>&nbsp;</p>
                         <?php 
                          $a_s=""; $d_s='checked';
                         if($rowre['sales_setup_custom'] =='Activate'){ $a_s="checked"; $d_s='';}
                         ?>
                          <label class="col-md-4"> Need Custom Lead Form ? </label>
                    <div class="form-group col-md-6">
                        <span><input name="sales_setup_custom" type="radio" <?php echo $a_s;?> value="Activate"> Activate</span>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span><input  name="sales_setup_custom" type="radio" <?php echo $d_s;?> value="Deactivate"> Deactivate</span>
<!--                        <select name="sales_setup_custom" class="form-control input-sm" >
                            <option value="">-- Select  Sales Setup Custom--</option>
                            <option <?php if($rowre['sales_setup_custom'] =='Yes'){ echo "selected";}?> value="Yes">Yes</option>
                            <option <?php if($rowre['sales_setup_custom'] =='No'){ echo "selected";}?> value="No">No</option>
                        </select>-->
                        <!--<p>&nbsp;</p>-->
                    </div>
                    <label class="col-md-4"> Product / Service Info</label>
                    <div class="form-group col-md-6">
                        <select name="product"class="form-control input-sm" >
                            <option value="">-- Select  Product / Service Info--</option>
                            <option <?php if($rowre['product'] =='Yes'){ echo "selected";}?> value="Yes">Yes</option>
                            <option <?php if($rowre['product'] =='No'){ echo "selected";}?> value="No">No</option>
                            <option <?php if($rowre['product'] =='3'){ echo "selected";}?> value="3">Required</option>
                            <option <?php if($rowre['product'] =='4'){ echo "selected";}?> value="4">Un-editable</option>
                            <option <?php if($rowre['product'] =='5'){ echo "selected";}?> value="5">Both</option> 
                        </select>
                    </div>
                    <label class="col-md-4"> Deal Size</label>
                    <div class="form-group col-md-6">
                        <select name="deal_size"class="form-control input-sm" >
                            <option value="">-- Select  Deal Size--</option>
                            <option <?php if($rowre['deal_size'] =='Yes'){ echo "selected";}?> value="Yes">Yes</option>
                            <option <?php if($rowre['deal_size'] =='No'){ echo "selected";}?> value="No">No</option>
                            <option <?php if($rowre['deal_size'] =='3'){ echo "selected";}?> value="3">Required</option>
                            <option <?php if($rowre['deal_size'] =='4'){ echo "selected";}?> value="4">Un-editable</option>
                            <option <?php if($rowre['deal_size'] =='5'){ echo "selected";}?> value="5">Both</option> 
                        </select>
                    </div>
                   
                    <label class="col-md-4"> Select Lead Status</label>
                    <div class="form-group col-md-6">
                        <select name="lead_status"class="form-control input-sm" >
                            <option  value="">-- Select Lead Status--</option>
                            <option  <?php if($rowre['lead_status'] =='Yes'){ echo "selected";}?> value="Yes">Yes</option>
                            <option  <?php if($rowre['lead_status'] =='No'){ echo "selected";}?>  value="No">No</option>
                            <option <?php if($rowre['lead_status'] =='3'){ echo "selected";}?> value="3">Required</option>
                            <option <?php if($rowre['lead_status'] =='4'){ echo "selected";}?> value="4">Un-editable</option>
                            <option <?php if($rowre['lead_status'] =='5'){ echo "selected";}?> value="5">Both</option> 
                        </select>
                    </div>
                     <div class="col-md-1"><span class="input-group"><a href="add_lead_status.php"><i class="fa fa-plus"></i></a></span></div>
                    <label class="col-md-4"> Select Lead Source</label>
                    <div class="form-group col-md-6">
                        <select name="lead" class="form-control input-sm" >
                            <option value="">-- Select Lead Source--</option>
                            <option  <?php if($rowre['lead'] =='Yes'){ echo "selected";}?> value="Yes">Yes</option>
                            <option  <?php if($rowre['lead'] =='No'){ echo "selected";}?>  value="No">No</option>
                            <option <?php if($rowre['lead'] =='3'){ echo "selected";}?> value="3">Required</option>
                            <option <?php if($rowre['lead'] =='4'){ echo "selected";}?> value="4">Un-editable</option>
                            <option <?php if($rowre['lead'] =='5'){ echo "selected";}?> value="5">Both</option>
                        </select>
                        
                    </div>
                     <div class="col-md-1"><span class="input-group"><a href="add_lead_source.php"><i class="fa fa-plus"></i></a></span></div>


                     <!------------>
                     
                     <!------------->
                    <!------
                    <div class="col-md-1"><span class="input-group"><a href="add_lead_source.php"><i class="fa fa-plus"></i></a></span></div>
                   
                     <label class="col-md-4"> Greeting Alert</label>
                    <div class="form-group col-md-6">
                        <select name="greeting"class="form-control input-sm" >
                            <option   value="">-- Select  Greeting Alert--</option>
                            <option <?php if($rowre['greeting'] =='Yes'){ echo "selected";}?> value="Yes">Yes</option>
                            <option  <?php if($rowre['greeting'] =='No'){ echo "selected";}?>  value="No">No</option>
                        </select>
                    </div>
                    ---->
                    <label class="col-md-4"> Address Information</label>
                    <div class="form-group col-md-6">
                        <select name="address"class="form-control input-sm" >
                            <option value="">-- Select  Address Information--</option>
                            <option  <?php if($rowre['address'] =='Yes'){ echo "selected";}?> value="Yes">Yes</option>
                            <option  <?php if($rowre['address'] =='No'){ echo "selected";}?>  value="No">No</option>
                            <option <?php if($rowre['address'] =='3'){ echo "selected";}?> value="3">Required</option>
                            <option <?php if($rowre['address'] =='4'){ echo "selected";}?> value="4">Un-editable</option>
                            <option <?php if($rowre['address'] =='5'){ echo "selected";}?> value="5">Both</option> 
                        </select>
                    </div>
                    <label class="col-md-4"> Contact No</label>
                    <div class="form-group col-md-6">
                        <select name="phone_no_c"class="form-control input-sm" >
                            <option value="">-- Select  Contact No--</option>
                            <option <?php if($rowre['phone_no_c'] =='3'){ echo "selected";}?> value="3">Required</option>
                            <option <?php if($rowre['phone_no_c'] =='4'){ echo "selected";}?> value="4">Un-editable</option>
                            <option <?php if($rowre['phone_no_c'] =='5'){ echo "selected";}?> value="5">Both</option> 
                        </select>
                    </div>


                    <label class="col-md-4"> Duplicate Contact No</label>
                    <div class="form-group col-md-6">
                        <select name="phone_no_duplicate"class="form-control input-sm" >
                            <option value="">-- Select  Duplicate Contact No--</option>
                            <option <?php if($rowre['phone_no_duplicate'] =='1'){ echo "selected";}?> value="1">No</option>
                            <option <?php if($rowre['phone_no_duplicate'] =='2'){ echo "selected";}?> value="2">Yes</option>
                        </select>
                    </div>
                    <label class="col-md-4"> Duplicate Email Id</label>
                    <div class="form-group col-md-6">
                        <select name="email_duplicate"class="form-control input-sm" >
                            <option value="">-- Select  Duplicate Email Id--</option>
                            <option <?php if($rowre['email_duplicate'] =='1'){ echo "selected";}?> value="1">No</option>
                            <option <?php if($rowre['email_duplicate'] =='2'){ echo "selected";}?> value="2">Yes</option>
                        </select>
                    </div>
                    <label class="col-md-4"> Duplicate Company or Person Name(billing purpose)</label>
                    <div class="form-group col-md-6">
                        <select name="company_duplicate"class="form-control input-sm" >
                            <option value="">-- Select  Duplicate Company--</option>
                            <option <?php if($rowre['company_duplicate'] =='1'){ echo "selected";}?> value="1">No</option>
                            <option <?php if($rowre['company_duplicate'] =='2'){ echo "selected";}?> value="2">Yes</option>
                        </select>
                    </div>

                <div class="col-md-12">
                    <label class="col-md-4">Email Id</label>
                    
                    <div class="form-group col-md-6">
                        <select name="email_id_c"class="form-control input-sm" >
                            <option value="">-- Select Email Id--</option>
                            <option <?php if($rowre['email_id_c'] =='3'){ echo "selected";}?> value="3">Required</option>
                            <option <?php if($rowre['email_id_c'] =='4'){ echo "selected";}?> value="4">Un-editable</option>
                            <option <?php if($rowre['email_id_c'] =='5'){ echo "selected";}?> value="5">Both</option> 
                        </select>
                    </div>
                </div>
                <div class="row">
                    <label class="col-md-4">Company or Person Name</label>
                    <div class="form-group col-md-6">
                        <select name="company_person_c"class="form-control input-sm" >
                            <option value="">-- Select Company or Person Name--</option>
                            <option <?php if($rowre['company_person_c'] =='3'){ echo "selected";}?> value="3">Required</option>
                            <option <?php if($rowre['company_person_c'] =='4'){ echo "selected";}?> value="4">Un-editable</option>
                            <option <?php if($rowre['company_person_c'] =='5'){ echo "selected";}?> value="5">Both</option> 
                        </select>
                    </div>
                </div>
                    <label class="col-md-4">Reporting Date</label>
                    <div class="form-group col-md-6">
                        <select name="reporting_date_c"class="form-control input-sm" >
                            <option value="">-- Select Reporting Date--</option>
                            <option <?php if($rowre['reporting_date_c'] =='3'){ echo "selected";}?> value="3">Required</option>
                            <option <?php if($rowre['reporting_date_c'] =='4'){ echo "selected";}?> value="4">Un-editable</option>
                            <option <?php if($rowre['reporting_date_c'] =='5'){ echo "selected";}?> value="5">Both</option> 
                        </select>
                    </div>
                     <label class="col-md-4"> Additional Custom lead form</label>
                    <div class="form-group col-md-6">
                        
                        <select name="other_info"class="form-control input-sm" >
                            <option value="">-- Select Extra Information--</option>
                            <option  <?php if($rowre['other_info'] =='Yes'){ echo "selected";}?> value="Yes">Yes</option>
                            <option  <?php if($rowre['other_info'] =='No'){ echo "selected";}?>  value="No">No</option>
                        </select>
                    </div>
                     <div class="col-md-1"><span class="input-group"><a href="add_extra_information.php"><i class="fa fa-plus"></i></a></span></div>
                     </div>
                    <div class="clearfix"></div>
                    <div class="form-group col-md-4 pull-right">
                        <label style="width: 100%"> &nbsp;<br></label>
                            <input type="submit" name="submit" value="Update" class="btn blue no-border-radius">
                    </div>
                    
                </form>
                <div class="clearfix"></div>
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




