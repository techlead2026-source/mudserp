<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val==1){
	visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/Add Quotation Template Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
	
	if (isset($_POST['submit'])){
		if (!empty($_POST['name'])) {

		// Get service name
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

		// Insert quotation template
		$qryupdate = "
			INSERT INTO quotation_template
			(
				name,
				service_sno,
				service,
				health,
				content,
				company_id,
				created_at
			)
			VALUES
			(
				'" . mysqli_real_escape_string($conn, $_POST['name']) . "',
				'" . mysqli_real_escape_string($conn, $_POST['service_sno']) . "',
				'" . mysqli_real_escape_string($conn, $service) . "',
				'" . mysqli_real_escape_string($conn, $_POST['health']) . "',
				'" . mysqli_real_escape_string($conn, $_POST['editor1']) . "',
				'" . $_SESSION['company_id'] . "',
				NOW()
			)
		";

		$result = mysqli_query($conn, $qryupdate) or die(mysqli_error($conn));

		print '<script>
			alert("Template saved successfully");
			window.location.href="quotation_template.php?p=1";
		</script>';

	} else {

		print '<script>
			alert("Please Enter Name");
		</script>';
	}
	}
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
                                <i class="fa fa-cogs"></i> Add Quotation Template
                                </div>
                            </div>
                            <div class="box-body" style="display: block;">
                                <form role="form" method="post" action="">
									<div class="row">
										
										
										<div class="col-md-6">
										<label> Service </label>
										<select name="service_sno" class="form-control select2" required>
											<option value="">-- Select Service --</option>
											<?php
												$qryservice = "select sno,service from services where company_id='".$_SESSION['company_id']."' order by service ASC";
												$rsservice = mysqli_query($conn, $qryservice) or die(mysqli_error($conn));
												while ($rowservice = mysqli_fetch_array($rsservice))
												{
													?>
													<option value="<?=$rowservice['sno'];?>"><?=$rowservice['service'];?></option>
													<?php
												}
											?>
										</select>
										</div>
									</div>
									<div class="row" style="margin: 20px -15px;">
										<div class="col-md-12">
											<label> Plan Name </label>
											<input type="text" name="name" class="form-control" placeholder="FOOD, HEALTH & SAFETY LICENCES">
										</div>
									</div>
									<!--
									<div class="row" style="margin: 20px -15px;">
										<div class="col-md-12">
											<label> Agreement </label>
											<textarea class="ckeditor" name="editor1" id="editor1"></textarea>
										</div>
									</div>
									-->
									<div class="form-actions right" style="text-align:right;">
										<button type="submit" name="submit" class="btn btn-primary blue no-border-radius">Save Template</button>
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
	 