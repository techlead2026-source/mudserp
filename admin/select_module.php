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
              $qrytransv="select * from select_module where company_id='".$_SESSION['company_id']."'";
            $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
            $rowre = mysql_fetch_assoc($rstransv); 
            if($rowre){ 
                 $query="update select_module set task_s='".$_REQUEST['task_s']."', gst_dis='".$_REQUEST['gst_dis']."', ms='".$_REQUEST['ms']."', af='".$_REQUEST['af']."',"
                . "sd='".$_POST['sd']."',iss='".$_POST['is']."',hr='".$_POST['hr']."' where company_id='".$_SESSION['company_id']."'";
                $rstran = mysql_query($query, $db) or die (mysql_error($db));
            }else{
                $ms =$_REQUEST['ms'];
                $af =$_REQUEST['af'];
                $sd =$_REQUEST['sd'];
                $is =$_REQUEST['is'];
                $hr =$_REQUEST['hr'];
                $task_s =$_REQUEST['task_s'];
                $gst_dis =$_REQUEST['gst_dis'];
                $comp_id =$_SESSION['company_id'];
                  $query ="INSERT INTO select_module (task_s,ms,gst_dis, af, sd, iss, hr, company_id)
VALUES ('$task_s','$ms','$gst_dis','$af','$sd','$is', '$hr',$comp_id)";
                $rstran = mysql_query($query, $db) or die (mysql_error($db));
            }
            

    print'<script>alert ("Account Settings Updated Successfully");</script>';  
     print'<script>window.location="select_module.php?p=1";</script>';
         }
    $qrytransv="select * from select_module where company_id='".$_SESSION['company_id']."'";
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
            <li class="active"><a >Module Setup Options</a></li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Module Setup Options</h1>
        </section>
  <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <ul class="nav nav-tabs">
                   <li class="">
                      <a href="<?php echo $page_link."/admin/";?>sales_setup.php">Custom Lead Form</a>
                  </li>
                  <li class="">
                      <a href="<?php echo $page_link."/admin/";?>customer_setup.php">Custom Customer Form</a>
                  </li>
               <!---   <li class="">
                      <a href="accounts_settings.php?p=1">Accounting & Finance</a>
                  </li>   --->
                <?php 
                if($_SESSION['product_type']=='ERP'){  
                ?>
                 <li class="active">
                      <a href="<?php echo $page_link."/admin/";?>select_module.php">Module Setup</a>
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
                  Module Setup Options
                </div>
              </div>
  
            <div class="portlet-body form">
               
                    <form role="form" method="post" class="form-horizontal" action="select_module.php" enctype="multipart/form-data">
                    <div class="col-md-10 col-md-offset-1">
                        <p>&nbsp;</p>
                    <label class="col-md-4"> Marketing & Sales</label>
                    <div class="form-group col-md-6">                        
                        <select name="ms"class="form-control input-sm" >
                            <option value="">-- Select  Marketing & Sales--</option>
                            <option <?php if($rowre['ms'] =='Yes'){ echo "selected";}?> value="Yes">Yes</option>
                            <option <?php if($rowre['ms'] =='No'){ echo "selected";}?> value="No">No</option>
                        </select>
                    </div>
                    <label class="col-md-4"> Accounting & Finance</label>
                    <div class="form-group col-md-6">
                        
                        <select name="af"class="form-control input-sm" >
                            <option  value="">-- Select  Accounting & Finance--</option>
                            <option  <?php if($rowre['af'] =='Yes'){ echo "selected";}?> value="Yes">Yes</option>
                            <option  <?php if($rowre['af'] =='No'){ echo "selected";}?>  value="No">No</option>
                        </select>
                    </div>
                     <label class="col-md-4"> Service Desk</label>
                    <div class="form-group col-md-6">
                       
                        <select name="sd"class="form-control input-sm" >
                            <option value="">-- Select  Service Desk--</option>
                            <option  <?php if($rowre['sd'] =='Yes'){ echo "selected";}?> value="Yes">Yes</option>
                            <option  <?php if($rowre['sd'] =='No'){ echo "selected";}?>  value="No">No</option>
                        </select>
                    </div>
                      <label class="col-md-4"> Inventory & SCM</label>
                    <div class="form-group col-md-6">
                       
                        <select name="is"class="form-control input-sm" >
                            <option   value="">-- Select  Inventory & SCM--</option>
                            <option <?php if($rowre['iss'] =='Yes'){ echo "selected";}?> value="Yes">Yes</option>
                            <option  <?php if($rowre['iss'] =='No'){ echo "selected";}?>  value="No">No</option>
                        </select>
                    </div>
                    <label class="col-md-4"> Human Resource</label>
                    <div class="form-group col-md-6">
                      
                        <select name="hr"class="form-control input-sm" >
                            <option value="">-- Select  Human Resource--</option>
                            <option  <?php if($rowre['hr'] =='Yes'){ echo "selected";}?> value="Yes">Yes</option>
                            <option  <?php if($rowre['hr'] =='No'){ echo "selected";}?>  value="No">No</option>
                        </select>
                    </div>
                    <label class="col-md-4"> Task  Management</label>
                    <div class="form-group col-md-6">
                      
                        <select name="task_s"class="form-control input-sm" >
                            <option value="">-- Select  Task --</option>
                            <option  <?php if($rowre['task_s'] =='Yes'){ echo "selected";}?> value="Yes">Yes</option>
                            <option  <?php if($rowre['task_s'] =='No'){ echo "selected";}?>  value="No">No</option>
                        </select>
                    </div>
                    <div class="clearfix"></div>
                    <p>Other Details</p>
                    <label class="col-md-4"> Discount Before GST</label>
                    <div class="form-group col-md-6">
                       
                        <select name="gst_dis"class="form-control input-sm" >
                            <option value="">-- Select  Discount Before GST--</option>
                            <option  <?php if($rowre['gst_dis'] =='Yes'){ echo "selected";}?> value="Yes">Yes</option>
                            <option  <?php if($rowre['gst_dis'] =='No'){ echo "selected";}?>  value="No">No</option>
                        </select>
                    </div>
                       <div class="clearfix"></div> 
                    <div class="form-group col-md-4 pull-right">
                        <label style="width: 100%"> &nbsp;<br></label>
                            <input type="submit" name="submit" value="Update" class="btn blue no-border-radius">
                        
                        <!--<input type="reset" name="reset" value="Reset" class="btn default no-border-radius">-->
                    </div>
                    <div class="clearfix"></div>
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




