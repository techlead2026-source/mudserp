<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Edit Proposal Template Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	 
	if (isset($_POST['submit'])){
	
	  $qryupdate = "UPDATE `proposal_template` SET `name`='".$_POST['name']."',`service`='".$_POST['service']."',`health`='".$_POST['health']."',`plan_name`='".$_POST['plan_name']."',`plan_description`='".$_POST['plan_description']."',`plan_price`='".$_POST['plan_price']."',`plan_type`='".$_POST['plan_type']."',`content`='".$_POST['editor1']."',`updated_at`=NOW() WHERE id = '".$_POST['id']."' ";
	  $result = mysqli_query($conn, $qryupdate) or die(mysqli_error($conn));
	  
	 
	  if(isset($result)){
        visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Proposal Template Update', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
        print'<script>alert ("Template Update successfully");</script>';  
	  } else {
		    print'<script>alert ("There is some error, please try again");</script>';
	  }
 
 
}
    $qrytransv="select * from proposal_template where id='".$_GET['id']."'";
    $rstransv = mysqli_query($conn, $qrytransv) or die (mysqli_error($conn));
	  $rowtransv1 = mysqli_fetch_array($rstransv);
		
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
                                  <i class="fa fa-cogs"></i>Update Proposal Template
                                </div>
                            </div>
                            <div class="box-body" style="display: block;">
                                <form role="form" method="post" action="">
                                    <input type="hidden" name="id" value="<?=$rowtransv1['id'];?>">
									<div class="row">
										<div class="col-md-6">
											<label> Template Name </label>
											<input type="text" name="name" class="form-control" placeholder="Subject" value="<?=$rowtransv1['name'];?>">
										</div>
										
										<div class="col-md-6">
											<label> Service </label>
											<select name="service" class="form-control select2" required>
												<option value="">-- Select Service --</option>
												<?php
													$qryservice = "select sno, service from services where company_id='".$_SESSION['company_id']."' order by service ASC";
													$rsservice = mysqli_query($conn, $qryservice) or die(mysqli_error($conn));
													while ($rowservice = mysqli_fetch_array($rsservice))
													{
														$selected = ($rowservice['service']==$rowtransv1['service']) ? 'selected' : '';
														?>
														<option value="<?=$rowservice['service'];?>" <?=$selected;?>><?=$rowservice['service'];?></option>
														<?php
													}
												?>
											</select>
										</div>
									</div>
									<div class="row" style="margin: 20px -15px;">
										<div class="col-md-12">
											<label> FOOD, HEALTH & SAFETY LICENCES </label>
											<select name="health" class="form-control select2">
												<option value="">-- Select --</option>
												<?php
													$qryhealth = "select distinct health from quotation_template where company_id='".$_SESSION['company_id']."' and health!='' and health is not null order by health ASC";
													$rshealth = mysqli_query($conn, $qryhealth) or die(mysqli_error($conn));
													while ($rowhealth = mysqli_fetch_array($rshealth))
													{
														$selectedh = ($rowhealth['health']==$rowtransv1['health']) ? 'selected' : '';
														?>
														<option value="<?=$rowhealth['health'];?>" <?=$selectedh;?>><?=$rowhealth['health'];?></option>
														<?php
													}
												?>
											</select>
										</div>
									</div>
									<div class="row" style="margin: 20px -15px;">
										<div class="col-md-3">
											<label> Plan Name </label>
											<input type="text" name="plan_name" class="form-control" placeholder="Plan Name" value="<?=$rowtransv1['plan_name'];?>"onkeypress="return /[a-zA-Z\s]/.test(event.key)">
										</div>
										<!--<div class="col-md-3">
											<label> Plan Description </label>
											<input type="text" name="plan_description" class="form-control" placeholder="Plan Description" value="<?=$rowtransv1['plan_description'];?>">
										</div>-->
										<div class="col-md-3">
    <label> Plan Description </label>
    <textarea name="plan_description" class="form-control" placeholder="Plan Description"><?=$rowtransv1['plan_description'];?></textarea>
</div>
										<div class="col-md-3">
											<label> Plan Price </label>
											<input type="text" name="plan_price" class="form-control" placeholder="Plan Price" value="<?=$rowtransv1['plan_price'];?>" onkeypress="return /[0-9]/.test(event.key)">
										</div>
										<div class="col-md-3">
											<label> Plan Type </label>
											<input type="text" name="plan_type" class="form-control" placeholder="Plan Type" value="<?=$rowtransv1['plan_type'];?>"onkeypress="return /[a-zA-Z\s]/.test(event.key)">
										</div>
									</div>
									<div class="row" style="margin: 20px -15px;">
										<div class="col-md-12">
											<label> Agreement </label>
											<textarea class="ckeditor" name="editor1" id="editor1"><?=$rowtransv1['content'];?></textarea>
										</div>
									</div>
                                   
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