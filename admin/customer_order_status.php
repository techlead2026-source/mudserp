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
                  track_order_status = '".$_REQUEST['track_order_status']."'
                  where company_id='".$_SESSION['company_id']."'";
                $rstran = mysql_query($query, $db) or die (mysql_error($db));
            }else{
               
                $track_order_status = $_REQUEST['track_order_status'];
                
                $comp_id =$_SESSION['company_id'];
                $query ="INSERT INTO sales_setup (company_id, track_order_status)
VALUES ('$comp_id', '$track_order_status')";
                $rstran = mysql_query($query, $db) or die (mysql_error($db));
            }
            

    print'<script>alert ("Sales Setup Updated Successfully");</script>';  
     print'<script>window.location="customer_order_status.php?p=1";</script>';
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
            <li class="active"><a >Make your Custom Order Status</a></li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Make your Custom Order Status</h1>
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
                
                <?php } ?>
                    <li class="active">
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
                  Make your Custom Order Status
                </div>
              </div>
  
            <div class="portlet-body form">
                <form role="form" method="post" class="form-horizontal" action="customer_order_status.php" enctype="multipart/form-data">
                     <div class="col-md-10 col-md-offset-1">
                        <p>&nbsp;</p>
                         
                    

                     <!------------>
                     <label class="col-md-4"> Select Track Order Status</label>
                    <div class="form-group col-md-6">
                        <select name="track_order_status"class="form-control input-sm" >
                            <option  value="">-- Select Lead Status--</option>
                            <option  <?php if($rowre['track_order_status'] =='Yes'){ echo "selected";}?> value="Yes">Yes</option>
                            <option  <?php if($rowre['track_order_status'] =='No'){ echo "selected";}?>  value="No">No</option>
                            <option <?php if($rowre['track_order_status'] =='3'){ echo "selected";}?> value="3">Required</option>
                            <!--<option <?php if($rowre['track_order_status'] =='4'){ echo "selected";}?> value="4">Un-editable</option>
                            <option <?php if($rowre['track_order_status'] =='5'){ echo "selected";}?> value="5">Both</option> -->
                        </select>
                    </div>
                     <div class="col-md-1"><span class="input-group"><a href="add_track_order_status.php"><i class="fa fa-plus"></i></a></span></div>

                     <!------------->
                    
                    

                
                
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




