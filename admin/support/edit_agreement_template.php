<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Edit Agreement Template Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  	 
	if (isset($_POST['submit'])){
	
	  $qryupdate = "UPDATE `agreement_template` SET `name`='".$_POST['name']."',`service`='".$_POST['service']."',`sub_company`='".$_POST['sub_company']."',`content`='".$_POST['editor1']."' WHERE id = '".$_POST['id']."' ";
	  $result = mysqli_query($conn, $qryupdate) or die(mysqli_error($conn));
	  
	 
	  if(isset($result)){
        visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Agreement Template Update', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
        print'<script>alert ("Template Update successfully");</script>';  
	  } else {
		    print'<script>alert ("There is some error, please try again");</script>';
	  }
 
 
}
    $qrytransv="select * from agreement_template where id='".$_GET['id']."'";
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
                                  <i class="fa fa-cogs"></i>Update Agreement Template
                                </div>
                            </div>
                            <div class="box-body" style="display: block;">
                                <form role="form" method="post" action="">
                                    <input type="hidden" name="id" value="<?=$rowtransv1['id'];?>">
									<div class="row">
										<div class="col-md-4">
											<label> Template Name </label>
											<input type="text" name="name" class="form-control" placeholder="Subject" value="<?=$rowtransv1['name'];?>">
										</div>
										
										<div class="col-md-4">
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
									<div class="col-md-4">
										<label> Sub Company </label>
										<select name="sub_company" class="form-control select2" required>
											<option value="">-- Select Sub Company --</option>
											<?php
												$qryservice = "select id,short_company from company_invoice_master where company_id='".$_SESSION['company_id']."' order by short_company ASC";
												$rsservice = mysqli_query($conn, $qryservice) or die(mysqli_error($conn));
												while ($rowservice = mysqli_fetch_array($rsservice))
												{
													$selecteds = ($rowservice['id']==$rowtransv1['sub_company']) ? 'selected' : '';
													?>
													<option <?= $selecteds?> value="<?=$rowservice['id'];?>"><?=$rowservice['short_company'];?></option>
													<?php
												}
											?>
										</select>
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