<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {

visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/SLA Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	 

	if (isset($_POST['submit'])){
	
	  $qryupdate = "UPDATE `template_stage2` SET `type`='".$_POST['name']."',`text`='".$_POST['editor1']."',`stage`='".$_POST['stage']."',`order_no`='".$_POST['order_no']."',`active_status`='".$_POST['active_status']."' WHERE id = '".$_POST['id']."' ";
	  $result = mysql_query($qryupdate, $db) or die(mysql_error($db)); 
	  
	 
	  if(isset($result)){
        visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Template Update', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
        print'<script>alert ("Template Update successfully");</script>';  
	  } else {
		    print'<script>alert ("There is some error, please try again");</script>';
	  }
 
 
}


    $qrytransv="select * from template_stage2 where id='".$_GET['id']."'";
    $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
	  $rowtransv1 = mysql_fetch_array($rstransv);

		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//==============================================================// 
         
	?>

<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      
       
        
        <section class="cus-list">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                     <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="box box-primary mar-t-20">

                            <div class="box-header">
                                <div class="caption pull-left">
                                  <i class="fa fa-cogs"></i>Update Stage Template
                                </div>
                            </div>

                            <div class="box-body" style="display: block;">
                                <form role="form" method="post" action="">
                                    <input type="hidden" name="id" value="<?=$rowtransv1['id'];?>">
									<div class="row" >
										<div class="col-md-3" >
											<label class="">Name</label> 
											<input type="text" name="name" class="form-control" placeholder="Subject" value="<?=$rowtransv1['type'];?>" readonly />
										</div>
										
										<div class="col-md-3" >
											<label class="">Stage</label> 
											<select class="form-control" name="stage">
												<option <?= ($rowtransv1['stage'] == "") ? 'selected' : '';?> value="">Select Stage</option>
												<option <?= ($rowtransv1['stage'] == "2") ? 'selected' : '';?> value="2">Stage 2</option>
												<option <?= ($rowtransv1['stage'] == "3") ? 'selected' : '';?> value="3">Stage 3</option> 
											</select>
										</div>
										
										<div class="col-md-3" >
											<label class="">Order</label> 
											<input type="text" name="order_no" class="form-control" placeholder="Order" value="<?=$rowtransv1['order_no'];?>"  />
										</div> 
										 
										<div class="col-md-3" > 
											<label class="">Active Status</label> 
											<select class="form-control" name="active_status">
												<option <?= ($rowtransv1['active_status'] == "") ? 'selected' : '';?> value="">Select Status</option>
												<option <?= ($rowtransv1['active_status'] == "Active") ? 'selected' : '';?> value="Active">Active</option>
												<option <?= ($rowtransv1['active_status'] == "Inactive") ? 'selected' : '';?> value="Inactive">Inactive</option> 
											</select>
										</div>
									</div>
									
									 
									 
                                    <br>
                                    <textarea class="ckeditor" name="editor1" id="editor1"><?=$rowtransv1['text'];?></textarea>
                                   <br>
									<div class="form-actions right" style="text-align:right;">
							  <button type="submit" name="submit" class="btn btn-primary blue no-border-radius">Update Template</button>
                              <button type="reset" class="btn default no-border-radius">Reset</button>
                              
                            </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
      </div>
<!-- End : Your page Content -->
<script src="//cdn.ckeditor.com/4.5.7/full/ckeditor.js"></script>
<?php include_once("footer.php"); ?>


<?php
}

	 ?>