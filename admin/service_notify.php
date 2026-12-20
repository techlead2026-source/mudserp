<!DOCTYPE html>
<?php

include_once($_SERVER['DOCUMENT_ROOT']."/admin/chklogin.php");
if ($val == 1) {
	
	// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);
	
	visited($_SERVER['REMOTE_ADDR'], 'Visited:Whatsapp Setting Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
	
	//------------------ HEAD , HEADER , & SIDEBAR PAGE INCLUDE -----------------//  
	//---------------------------------------------------------------------------// 
	/*----*/include_once($_SERVER['DOCUMENT_ROOT']."/admin/head.php");/*---------*/
	/*----*/include_once($_SERVER['DOCUMENT_ROOT']."/admin/header.php");/*-------*/
	/*----*/include_once($_SERVER['DOCUMENT_ROOT']."/admin/sidebar.php");/*------*/
	//===========================================================================//

	if (isset($_POST['cancel'])) {
	echo "<script>window.location='index.php'</script>";
	}
	

	if (isset($_POST['submit'])){
		// Sanitize the input
		
		
	// for($i = 0;$i<count($_POST['content']);$i++){ 
			$content = mysqli_real_escape_string($conn, $_POST['content']);
			$template_name = mysqli_real_escape_string($conn, $_POST['template_name']);
			$type = mysqli_real_escape_string($conn, $_POST['type']);
			$company_id = $_SESSION['company_id'];
			$company = $_SESSION['company'];
 
			// Check if the record exists
			$qry_chk = "SELECT * FROM whatsapp_template 
						WHERE type = '$type' 
						AND company_id = '$company_id'";
			$rs_chk = mysqli_query($conn, $qry_chk);

			if (!$rs_chk) {
				die("Query failed: " . mysqli_error($conn));
			}

			if (mysqli_num_rows($rs_chk) == 0) {
				// Insert new template if not exists
			 $source_insert = "INSERT INTO whatsapp_template (type, content, company, company_id, template_name) 
								  VALUES ('$type', '$content', '$company', '$company_id', '$template_name')"; 
			} else {  
				// Update existing template
				$source_insert = "UPDATE whatsapp_template 
								  SET content = '$content',template_name= '$template_name' 
								  WHERE type = '$type' 
								  AND company_id = '$company_id'"; 
			}

			$rs_source_insert = mysqli_query($conn, $source_insert);

			if (!$rs_source_insert) {
				die("Query failed: " . mysqli_error($conn));
			}
		//}
		// Log the visit
		visited($_SERVER['REMOTE_ADDR'], 'Updated Setting', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

		// Alert the user and redirect
		echo '<script>alert("Template Updated Successfully");</script>';
		echo "<script>window.location = 'service_notify.php';</script>"; 
	}

	?>
<html lang="en">
<style>
	.portlet.box > .portlet-body {
		padding:0;
	}
	.form-section{
		margin-top:0;
	}
	@media screen and (max-width:768px){
		.nav-tabs > li{	    
			width: 50%;
			text-align: center;
			margin-bottom:5px;
		}
		.col-md-1 .input-group{
			margin-top:-10px;
		}
		.btn.blue, .btn.default{
			margin-right:5px;
		}
	}
</style>

<div style="min-height: 903px;" class="content-wrapper">
    <section class="content-bar">
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active"><a>Service Desk Module</a></li>
        </ol>
    </section>
    <section class="content-header">
        <h1>Service Desk What's App Alert Template</h1>
    </section>

    <section class="tab-sec">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <!--<ul class="nav nav-tabs">
                        <li class="">
                            <a href="lead_notify.php">Marketing & Sales</a> 
                        </li>
                        <li class="">
                            <a href="accounts_notify.php?p=1">Accounting & Finance</a>
                        </li>-->
                        <?php
                          if ($_SESSION['product_type'] == 'ERP') {
                        ?>
						<!--	<li class="active">
								<a href="service_notify.php?p=1">Service Desk</a>
							</li>

							<li class="">
								<a href="inventory_notify.php?p=1">Inventory & SCM</a>
							</li>
							<li class="">
								<a href="hr_notify.php?p=1">Human Resource</a>
							</li>
							<li class="">
								<a href="task_notify.php?p=1">Task Force</a>
							</li>-->
                        <?php } ?>
                    <!--</ul>-->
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
                           Service Desk What's App Alert Template
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <form role="form" method="post" class="horizontal-form" action="service_notify.php?p=1"
                            enctype="multipart/form-data">
                            <div class="form-body">
								<div class="row">
									<?php 
										$qry_chk="SELECT * FROM whatsapp_template WHERE type = 'customer_pending' AND company_id = '".$_SESSION['company_id']."'";
										$rs_chk = mysqli_query($conn,$qry_chk) or die (mysqli_error($conn));
										$row_chk = mysqli_fetch_assoc($rs_chk);
										// echo send_whatsapp_msg('9179382686','borg_img_update',$type,$message); 
						 
										if(empty($row_chk)){
													
													$qry_chk="SELECT * FROM whatsapp_template WHERE type = 'customer_pending' AND company_id = '0'";
										$rs_chk = mysqli_query($conn,$qry_chk) or die (mysqli_error($conn));
										$row_chk = mysqli_fetch_assoc($rs_chk);
												} 
						 
									?>
									<div class="col-md-6">
										<div class="form-group">
											<label class="control-label">Template</label>
											<select class="form-control" name="template_name" required>
												<option value="" >Select Template</option>
												<?php 
													$qry_i_tem="SELECT * FROM interakt_template";
													$rs_i_tem = mysqli_query($conn,$qry_i_tem) or die (mysqli_error($conn));
													while($row_i_tem = mysqli_fetch_assoc($rs_i_tem)){
														echo $selected = ($row_chk['template_name'] == $row_i_tem['template_name']) ? 'selected' : '';
														echo '<option '.$selected.' value="'.$row_i_tem['template_name'].'">'.$row_i_tem['lable_name'].'</option>';
													}
												?>
											</select>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label class="control-label">Customer Pending:</label>
											<input type="hidden" name="type" value="customer_pending">
											<textarea name="content" id="content" class="form-control"><?= $row_chk['content']?></textarea>
										</div>
									</div>
								</div>
								
								
					
								
								
								
								
								
								
					
					
					
								
                                <div class="form-actions left" style="text-align:right;">
                                    <input type="submit" name="submit" value="Update" class="btn blue no-border-radius">
                                    <input type="reset" name="reset" value="Reset" class="btn default no-border-radius">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div> 
        <!-- Important Note about page -->
        <div class="row">
            <div class="col-md-12">
                <div class="box box-default no-border-radius">
                    <div style="cursor: move;" class="box-header ui-sortable-handle">
                        <h3 class="box-title">Note-</h3>
                    </div>
                    <div class="box-body">
                        1. Select only single variable template.

                    </div>
                </div>
            </div>
        </div>
		<!-- /Important Note about page -->
    </div>
</div>
<!----------------------- End : Your page Content ----------------------->
<?php include_once($_SERVER['DOCUMENT_ROOT']."/admin/footer.php"); 
}

?>