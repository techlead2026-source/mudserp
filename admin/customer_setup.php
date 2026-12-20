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
              $qrytransv="select * from customer_setup where company_id='".$_SESSION['company_id']."'";
            $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
            $rowre = mysql_fetch_assoc($rstransv); 
            if($rowre){ 
                  $query="update customer_setup set setup_custom='".$_REQUEST['setup_custom']."',other_info='".$_POST['other_info']."',dob_set='".$_POST['dob_set']."',dom_set='".$_POST['dom_set']."' where company_id='".$_SESSION['company_id']."'";
                $rstran = mysql_query($query, $db) or die (mysql_error($db));
            }else{
                $setup_custom =$_REQUEST['setup_custom'];
                $dom_set =$_REQUEST['dom_set'];
                $dob_set =$_REQUEST['dob_set'];
                $other_info =$_REQUEST['other_info'];
                $comp_id =$_SESSION['company_id'];
                   $query ="INSERT INTO customer_setup (setup_custom, other_info, dob_set,dom_set,company_id)
VALUES ('$setup_custom', '$other_info','$dob_set','$dom_set',$comp_id)";
                $rstran = mysql_query($query, $db) or die (mysql_error($db));
            }
            

    print'<script>alert ("Setup Updated Successfully");</script>';  
     print'<script>window.location="customer_setup.php?p=1";</script>';
         }
    $qrytransv="select * from customer_setup where company_id='".$_SESSION['company_id']."'";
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
      <!---      <li><a href="index.php"><i class="fa fa-pencil"></i>Accounting & Finance</a></li> -->
            <li class="active"><a >Make your Customer's custom Form</a></li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Make your Customer's custom Form</h1>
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
                   <li class="">
                      <a href="<?php echo $live_page;?>sales_setup.php">Custom Lead Form</a>
                  </li>
                  <li class="active">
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
                  Make your Customer's Custom Form
                </div>
              </div>
  
            <div class="portlet-body form">
                <form role="form" method="post" class="form-horizontal" action="customer_setup.php" enctype="multipart/form-data">
                     <div class="col-md-10 col-md-offset-1">
                        <p>&nbsp;</p>
                         <?php 
                          $a_s=""; $d_s='checked';
                         if($rowre['setup_custom'] =='Activate'){ $a_s="checked"; $d_s='';}
                         ?>
                          <label class="col-md-4"> Need Custom Customer's Form ?</label>
                    <div class="form-group col-md-6">
                        <span><input name="setup_custom" type="radio" <?php echo $a_s;?> value="Activate"> Activate</span>&nbsp;&nbsp;&nbsp;&nbsp;
                        <span><input  name="setup_custom" type="radio" <?php echo $d_s;?> value="Deactivate"> Deactivate</span>
                    </div>
                    
                    <label class="col-md-4"> DOB</label>
                    <div class="form-group col-md-6">                        
                        <select name="dob_set" class="form-control input-sm" >
                            <option value="">-- Select DOB--</option>
                            <option  <?php if($rowre['dob_set'] =='Yes'){ echo "selected";}?> value="Yes">Yes</option>
                            <option  <?php if($rowre['dob_set'] =='No'){ echo "selected";}?>  value="No">No</option>
                        </select>
                    </div>
                    <label class="col-md-4"> DOM</label>
                    <div class="form-group col-md-6">                        
                        <select name="dom_set" class="form-control input-sm" >
                            <option value="">-- Select DOM--</option>
                            <option  <?php if($rowre['dom_set'] =='Yes'){ echo "selected";}?> value="Yes">Yes</option>
                            <option  <?php if($rowre['dom_set'] =='No'){ echo "selected";}?>  value="No">No</option>
                        </select>
                    </div>
                    <label class="col-md-4"> Additional Information</label>
                    <div class="form-group col-md-6">                        
                        <select name="other_info"class="form-control input-sm" >
                            <option value="">-- Select Extra Information--</option>
                            <option  <?php if($rowre['other_info'] =='Yes'){ echo "selected";}?> value="Yes">Yes</option>
                            <option  <?php if($rowre['other_info'] =='No'){ echo "selected";}?>  value="No">No</option>
                        </select>
                    </div>
                     <div class="col-md-1"><span class="input-group"><a href="add_customer_extra.php"><i class="fa fa-plus"></i></a></span></div>
<!--                    <label class="col-md-4"> Department Setting</label>
                    <div class="form-group col-md-6">  &nbsp;</div>
                     <div class="col-md-1"><span class="input-group"><a href="department_setting.php"><i class="fa fa-plus"></i></a></span></div>-->
                     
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




