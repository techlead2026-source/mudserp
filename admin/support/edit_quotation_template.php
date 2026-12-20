<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Edit Quotation Template Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
 	 					  	 
	if (isset($_POST['submit'])) {

		// Get service name from services table
		$qryservice = "
			SELECT service
			FROM services
			WHERE sno = '" . mysqli_real_escape_string($conn, $_POST['service_sno']) . "'
			AND company_id = '" . $_SESSION['company_id'] . "'
			LIMIT 1
		";

		$rsservice = mysqli_query($conn, $qryservice) or die(mysqli_error($conn));
		$rowservice = mysqli_fetch_assoc($rsservice);

		$service = isset($rowservice['service']) ? $rowservice['service'] : '';

		// Update quotation template
		$qryupdate = "
			UPDATE quotation_template 
			SET 
				name = '" . mysqli_real_escape_string($conn, $_POST['name']) . "',
				service_sno = '" . mysqli_real_escape_string($conn, $_POST['service_sno']) . "',
				service = '" . mysqli_real_escape_string($conn, $service) . "',
				health = '" . mysqli_real_escape_string($conn, $_POST['health']) . "',
				content = '" . mysqli_real_escape_string($conn, $_POST['editor1']) . "',
				updated_at = NOW()
			WHERE id = '" . mysqli_real_escape_string($conn, $_POST['id']) . "'
		";

		$result = mysqli_query($conn, $qryupdate) or die(mysqli_error($conn));

		if ($result) {

			visited(
				$_SERVER['REMOTE_ADDR'],
				'Visited:Support Manager/Quotation Template Update',
				$_SERVER['REQUEST_URI'],
				$_SERVER['HTTP_REFERER']
			);

			print '<script>
				alert("Template updated successfully");
				window.location.href="quotation_template.php?p=1";
			</script>';

		} else {

			print '<script>
				alert("There is some error, please try again");
			</script>';
		}
	}
    $qrytransv="select * from quotation_template where id='".$_GET['id']."'";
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
                                  <i class="fa fa-cogs"></i>Update Quotation Template
                                </div>
                            </div>
                            <div class="box-body" style="display: block;">
                                <form role="form" method="post" action="">
                                    <input type="hidden" name="id" value="<?=$rowtransv1['id'];?>">
									<div class="row">
										
										
										<div class="col-md-6">
											<label> Service </label>
											<select name="service_sno" class="form-control select2" required>
												<option value="">-- Select Service --</option>
												<?php
													$qryservice = "select sno, service from services where company_id='".$_SESSION['company_id']."' order by service ASC";
													$rsservice = mysqli_query($conn, $qryservice) or die(mysqli_error($conn));
													while ($rowservice = mysqli_fetch_array($rsservice))
													{
														$selected = ($rowservice['sno']==$rowtransv1['service_sno']) ? 'selected' : '';
														?>
														<option value="<?=$rowservice['sno'];?>" <?=$selected;?>><?=$rowservice['service'];?></option>
														<?php
													}
												?>
											</select>
										</div>
									</div>
									<div class="row" style="margin: 20px -15px;">
										<div class="col-md-12">
											<label> Plan Name </label>
											<input type="text" name="name" class="form-control" placeholder="FOOD, HEALTH & SAFETY LICENCES" value="<?=$rowtransv1['name'];?>">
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
	 