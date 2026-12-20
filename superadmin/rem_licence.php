<?php
include_once ('chklogin.php');
if ($val == 1){

  $query_prt="select * from partners";
		 $rs_prt = mysql_query($query_prt, $db) or die (mysql_error($db));
		 $ref = '';
		 while($row_prt = mysql_fetch_array($rs_prt))
		 {
		 $ref .= '<option>'.$row_prt['partner_id'].'</option>';
		 }

     if (isset($_POST['submit']))
         {
$query1="insert into lic_trans (partner_id,lic_deb,user_deb,price,date) 
	values ('".mysql_real_escape_string($_POST['p_id'])."','".mysql_real_escape_string($_POST['lic_no'])."','".mysql_real_escape_string($_POST['user_no'])."','".mysql_real_escape_string($_POST['price'])."' ,'".mysql_real_escape_string($_POST['s_date'])."')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

$query2="update partners set licence_no=licence_no-'".mysql_real_escape_string($_POST['lic_no'])."',user_no=user_no-'".mysql_real_escape_string($_POST['user_no'])."' where partner_id='".mysql_real_escape_string($_POST['p_id'])."'";
$rstrans2 = mysql_query($query2, $db) or die (mysql_error($db));

   if($rstrans && $rstrans2)
{
	
    print'<script>alert ("Licence removed successfully");</script>';  
 
}
else
{
    print'<script>
        alert ("Please try again");
</script>';   
}
 

}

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
            <li>Business Partners</li>
            <li class="active">Remove Licence</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Remove Licence</h1>
        </section>
    
        <div class="container-fluid">
            <div class="row">
             <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow no-border-radius">
                      <div class="portlet-title">
                        <div class="caption">
                        <i class="fa fa-gift"></i>
                        Remove Licence
                      </div>
                    </div>
                      <div class="portlet-body ">
                        <div class="row">
                          <div class="col-md-12">
                      <!------ Main Content Here------>
                      <form role="form" method="post" action="rem_licence.php?p=1">
			    			
			    					
									 <div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
									 <label>Select Partner ID</label>
									 <select name="p_id" id="p_id" class="form-control input-sm" required><option value="">Select Partner ID</option><?php echo $ref; ?></select>
			    						
			    					</div> 
									<div class="form-group col-xs-3">
									<label>No. of Licence</label>
			    						<input type="number" name="lic_no" id="lic_no" class="form-control input-sm" placeholder="No. of Licence" required>
			    					</div>
									
									<div class="form-group col-xs-2">
									<label>No. of User Acc</label>
			    						<input type="number" name="user_no" id="user_no" class="form-control input-sm" placeholder="No. of User Acc" required>
			    					</div>
									
									<div class="form-group col-xs-5 col-sm-5 col-md-5 col-md-offset-1">
									<label>Total Price</label>
			    						<input type="number" name="price" id="price" class="form-control input-sm" placeholder="Total Price" required>
			    					</div>
									<div class="form-group col-xs-5 col-sm-5 col-md-5">
									<label>Select Date</label>
			    						<input type="text" name="s_date" id="s_date" class="form-control input-sm" placeholder="Select Date" required>
			    					</div>
									
								<div class="form-group col-xs-10 col-sm-10 col-md-10 col-md-offset-1">
			    			<input type="submit" name="submit" value="Remove Licence" class="btn btn-info btn-block">
							</div>
			    		</form>
                      <!------ Main Content Here #END------>
                          </div>
                        </div>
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
