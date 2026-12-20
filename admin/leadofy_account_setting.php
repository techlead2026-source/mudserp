<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	 
visited($_SERVER['REMOTE_ADDR'], 'Visited Update Profile Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 		 
	 $qrytransv="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv);
	  
	  $qrytransv1="select * from user where level='admin' and company='".$_SESSION['company']."'";
      $rstransv1 = mysql_query($qrytransv1, $db) or die (mysql_error($db));
      $rowre1 = mysql_fetch_assoc($rstransv1);
	  
	   $company_160_logo = $rowre1['company_logo'];
     $leadofy_active = $rowre1['leadofy_active'];
     $leadofy_api_key = $rowre1['leadofy_api_key'];
	  
	  
	  
	
	
	  $qry_user="select * from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
      $rs_user = mysql_query($qry_user, $db) or die (mysql_error($db));
      $row_user = mysql_fetch_assoc($rs_user); 
      
      $qry_company="select * from user where level='admin' and company='".$_SESSION['company']."'";
      $rs_company = mysql_query($qry_company, $db) or die (mysql_error($db));
      $row_company = mysql_fetch_assoc($rs_company); 
            
      $qry_info = "select * from company_info where company_name='".$_SESSION['company']."'";
      $rs_info = mysql_query($qry_info,$db) or die (mysql_error($db));
      $row_info = mysql_fetch_array($rs_info);	
 	 	 					  
	  	  
 
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 

 ?>
<!----------------------- Start : Your page Content ----------------------->
<script src="BootstrapFormHelpers/dist/js/bootstrap-formhelpers.js" type="text/javascript"></script>


<link href="BootstrapFormHelpers/dist/css/bootstrap-formhelpers.css" rel="stylesheet" type="text/css" />
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Manage Leadofy Account Setting</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Manage Leadofy Account Setting</h1>
        </section>
        <div class="container-fluid">
        <div class="row">
          
          

          <!------------>
          <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="portlet box yellow">
              <div class="portlet-title">
                <div class="caption">
                  <i class="fa fa-envelope"></i>
                  Leadofy Email Account Setting
                </div>
              </div>
              <div class="portlet-body form">
                <form role="form" method="post" class="horizontal-form" action="leadofy_account_setting.php" enctype="multipart/form-data">
                  <div class="form-body"> 
                    <div class="row">
                      <div class="col-md-4">
                        <div class="form-group">
                          <label class="control-label">Activate Leadofy Account</label>
                          <div class="form-group">
                            <label><input type="radio" name="leadofy_active" value="Yes" <?php if($leadofy_active == 'Yes'){ echo "checked";} ?> > Yes </label> &nbsp;
                            <label> <input type="radio" name="leadofy_active" value="No" <?php if($leadofy_active != 'Yes'){ echo "checked";} ?>> No </label>
                          </div>
                        </div>
                      </div>

                      <div class="col-md-6">
                        <div class="form-group">
                          <label class="control-label">Leadofy API Key</label>
                          <div class="form-group">
                            <input type="text" name="leadofy_api_key" value="<?=$leadofy_api_key;?>" class="form-control">
                          </div>
                        </div>
                      </div>
                        
                       
                    </div>
                     
                    
                  </div>
                  <div class="form-actions right" style="text-align:right;">
                    <input type="submit" name="update_email_account" value="Update" class="btn blue" type="submit">
                        <button type="reset" name="reset" class="btn">Reset</button>
                 </div>
                </form>
              </div>
            </div>
          </div>

          <!------------->
        </div>
      </div>
      </div>
      
      

<?php
  if(isset($_POST['update_email_account'])){
    $qry_com1="update user set leadofy_active ='".$_POST['leadofy_active']."', leadofy_api_key = '".$_POST['leadofy_api_key']."' where level='admin' and company_id='".$_SESSION['company_id']."'";
    $rs_com1 = mysql_query($qry_com1, $db) or die (mysql_error($db));
    echo "<script>alert('Leadofy Account Updated Successfully!');window.location.href='leadofy_account_setting.php';</script>"; 
  }
?>
<!----------------------- End : Your page Content ----------------------->


 <?php include_once("footer.php"); ?>
<script>
$(document).ready(function () {
   
$('#p_date').datepick({dateFormat: 'dd-mm-yyyy'}); 
$('#p_date').datepick();
$('#e_date').datepick({dateFormat: 'dd-mm-yyyy'}); 
$('#e_date').datepick();

}); 
</script>
 <?php
}

	 ?>