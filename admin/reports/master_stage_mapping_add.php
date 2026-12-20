<?php
include_once('chklogin.php');
if ($val==1)
{
    visited($_SERVER['REMOTE_ADDR'], 'Visited Main Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);     
        
 
    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");       /*----------*/
    /*-------------*/   include_once("header.php");     /*----------*/
    /*-------------*/   include_once("sidebar.php");    /*----------*/
	
	
	
if(isset($_POST['submit'])){

    $master_status = mysql_real_escape_string($_POST['master_status']);
    $company_id = $_SESSION['company_id'];

    // Stage array
    $stages = array(
        1 => isset($_POST['stage1']) ? $_POST['stage1'] : array(),
        2 => isset($_POST['stage2']) ? $_POST['stage2'] : array(),
        3 => isset($_POST['stage3']) ? $_POST['stage3'] : array(),
        4 => isset($_POST['stage4']) ? $_POST['stage4'] : array(),
        5 => isset($_POST['stage5']) ? $_POST['stage5'] : array(),
        6 => isset($_POST['stage6']) ? $_POST['stage6'] : array(),
        7 => isset($_POST['stage7']) ? $_POST['stage7'] : array()
    );

    foreach($stages as $stage_number => $stage_values){

        if(!empty($stage_values)){

            foreach($stage_values as $stage_name){

                $stage_name = mysql_real_escape_string($stage_name);

                $qry_insert = "INSERT INTO master_stage_mapping SET
                                master_stage_status_name = '".$master_status."',
                                stage_name = '".$stage_name."',
                                stage_number = '".$stage_number."',
                                company_id = '".$company_id."'";

                mysql_query($qry_insert) or die(mysql_error());
            }
        }
    }

    echo "<script>
            alert('Added Successfully');
            window.location.href='master_stage_mapping.php?p=1';
          </script>";
}
	
	?>
	
	
	
	<div style="min-height: 903px;" class="content-wrapper">
	 <section class="user-info">
        <div class="container-fluid">
            <div class="row">
	<div class="col-md-12">
                            <div class="portlet box yellow">
                                <div class="portlet-title">
                                    <div class="caption">
                                        <i class="fa fa-user"></i> Add Master Stage Mapping
                                    </div>
                                </div>
                                <div class="portlet-body form">
	 <form class="horizontal-form" action="master_stage_mapping_add.php?p=1" id="" method="post">
                                     <div class="form-body">
                                      <div class="row">
									  
									  
                                      <div class="col-md-4">
                                       <div class="form-group">
                                     <label class="control-label">Select Master Status</label>
                                      <div class="input-group">
                                       <span class="input-group-addon">
                                       <i class="fa fa-user"></i>
                                       </span>
                                      <select class="form-control select2" name="master_status"
                                       id="master_status" required="" style="height:32px; padding:2px 8px;">
										<option selected disabled>--select--</option>
                                        <?php 
										$qry_master = "select * from master_stage_status where company_id = '".$_SESSION['company_id']."' order by master_status";
										$rs_master = mysqli_query($conn,$qry_master);
										while($row_master = mysqli_fetch_assoc($rs_master)){
											
											?>
											<option><?php echo $row_master['master_status']?></option>
											<?php
										}
										?>
															 
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
												
												
												
									
                                             
											 <div class="col-md-4">
    <div class="form-group">
        <label class="control-label">Select Stage1 Status</label>

        <div class="input-group">

            <span class="input-group-addon">
                <i class="fa fa-user"></i>
            </span>

            <select class="form-control select2" 
                    name="stage1[]" 
                    id="stage1" 
                    multiple 
                    >

                <?php 

                $qrycat = "select * from stage_status 
                           where company_id='".$_SESSION['company_id']."' 
                           and stage = '1'  
                           order by id DESC 
                           LIMIT 1";

                $rscat = mysql_query($qrycat) or die(mysql_error());

                $row_cat = mysql_fetch_assoc($rscat);

                $df = json_decode($row_cat['text'], true);

                if(!empty($df)){

                    foreach($df as $val){

                        echo '<option value="'.$val.'">'.$val.'</option>';
                    }
                }
                ?>

            </select>

        </div>
    </div>
</div>
												
												
															   <div class="col-md-4">
                                       <div class="form-group">
                                     <label class="control-label">Select Stage2 Status</label>
                                      <div class="input-group">
                                       <span class="input-group-addon">
                                       <i class="fa fa-user"></i>
                                       </span>
                                     <select class="form-control select2" name="stage2[]" id="stage2" multiple>

										<?php 

										$qrycat = "select * from stage_status 
												   where company_id='".$_SESSION['company_id']."' 
												   and stage = '2'  
												   order by id DESC 
												   LIMIT 1";

										$rscat = mysql_query($qrycat) or die(mysql_error());

										$row_cat = mysql_fetch_assoc($rscat);

										$df = json_decode($row_cat['text'], true);

										if(!empty($df)){

											foreach($df as $val){

												echo '<option value="'.$val.'">'.$val.'</option>';
											}
										}
										?>

										</select>
                                                        </div>
                                                    </div>
                                                </div>
												
										
													   <div class="col-md-4">
                                       <div class="form-group">
                                     <label class="control-label">Select Stage3 Status</label>
                                      <div class="input-group">
                                       <span class="input-group-addon">
                                       <i class="fa fa-user"></i>
                                       </span>
                                     <select class="form-control select2" name="stage3[]" multiple id="stage3">

										<?php 

										$qrycat = "select * from stage_status 
												   where company_id='".$_SESSION['company_id']."' 
												   and stage = '3'  
												   order by id DESC 
												   LIMIT 1";

										$rscat = mysql_query($qrycat) or die(mysql_error());

										$row_cat = mysql_fetch_assoc($rscat);

										$df = json_decode($row_cat['text'], true);

										if(!empty($df)){

											foreach($df as $val){

												echo '<option value="'.$val.'">'.$val.'</option>';
											}
										}
										?>

										</select>
                                                        </div>
                                                    </div>
                                                </div>
												
												
														   <div class="col-md-4">
                                       <div class="form-group">
                                     <label class="control-label">Select Stage4 Status</label>
                                      <div class="input-group">
                                       <span class="input-group-addon">
                                       <i class="fa fa-user"></i>
                                       </span>
                                     <select class="form-control select2" name="stage4[]" multiple id="stage4">

										<?php 

										$qrycat = "select * from stage_status 
												   where company_id='".$_SESSION['company_id']."' 
												   and stage = '4'  
												   order by id DESC 
												   LIMIT 1";

										$rscat = mysql_query($qrycat) or die(mysql_error());

										$row_cat = mysql_fetch_assoc($rscat);

										$df = json_decode($row_cat['text'], true);

										if(!empty($df)){

											foreach($df as $val){

												echo '<option value="'.$val.'">'.$val.'</option>';
											}
										}
										?>

										</select>
                                                        </div>
                                                    </div>
                                                </div>
												
                                       
                                              			   <div class="col-md-4">
                                       <div class="form-group">
                                     <label class="control-label">Select Stage5 Status</label>
                                      <div class="input-group">
                                       <span class="input-group-addon">
                                       <i class="fa fa-user"></i>
                                       </span>
                                     <select class="form-control select2" name="stage5[]" multiple id="stage5">

										<?php 

										$qrycat = "select * from stage_status 
												   where company_id='".$_SESSION['company_id']."' 
												   and stage = '5'  
												   order by id DESC 
												   LIMIT 1";

										$rscat = mysql_query($qrycat) or die(mysql_error());

										$row_cat = mysql_fetch_assoc($rscat);

										$df = json_decode($row_cat['text'], true);

										if(!empty($df)){

											foreach($df as $val){

												echo '<option value="'.$val.'">'.$val.'</option>';
											}
										}
										?>

										</select>
                                                        </div>
                                                    </div>
                                                </div>
												
												
															   <div class="col-md-4">
                                       <div class="form-group">
                                     <label class="control-label">Select Stage6 Status</label>
                                      <div class="input-group">
                                       <span class="input-group-addon">
                                       <i class="fa fa-user"></i>
                                       </span>
                                     <select class="form-control select2" name="stage6[]" multiple id="stage6">

										<?php 

										$qrycat = "select * from stage_status 
												   where company_id='".$_SESSION['company_id']."' 
												   and stage = '6'  
												   order by id DESC 
												   LIMIT 1";

										$rscat = mysql_query($qrycat) or die(mysql_error());

										$row_cat = mysql_fetch_assoc($rscat);

										$df = json_decode($row_cat['text'], true);

										if(!empty($df)){

											foreach($df as $val){

												echo '<option value="'.$val.'">'.$val.'</option>';
											}
										}
										?>

										</select>
                                                        </div>
                                                    </div>
                                                </div>
												
													   <div class="col-md-4">
                                       <div class="form-group">
                                     <label class="control-label">Select Stage7 Status</label>
                                      <div class="input-group">
                                       <span class="input-group-addon">
                                       <i class="fa fa-user"></i>
                                       </span>
                                     <select class="form-control select2" name="stage7[]" multiple id="stage7">

										<?php 

										$qrycat = "select * from stage_status 
												   where company_id='".$_SESSION['company_id']."' 
												   and stage = '7'  
												   order by id DESC 
												   LIMIT 1";

										$rscat = mysql_query($qrycat) or die(mysql_error());

										$row_cat = mysql_fetch_assoc($rscat);

										$df = json_decode($row_cat['text'], true);

										if(!empty($df)){

											foreach($df as $val){

												echo '<option value="'.$val.'">'.$val.'</option>';
											}
										}
										?>

										</select>
                                                        </div>
                                                    </div>
                                                </div>
                                                   
                                            </div>
                                        </div>
                                        <div class="form-actions" style="text-align:right;">
                                            <input type="submit" name="submit" value="Submit" class="btn blue">
                                           
                                            <button class="btn default" type="button">Reset</button>
                                        </div>
                                    </form>
									
									   </div>
                            </div>
                            </div>
                            </div>
                            </div>
                            </div>
	
	
	
   
   <script type="text/javascript">
function getatl(str) {
	//alert(str);
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
        return;
    } else {
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("atl_id").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET", "getatl.php?q=" + str, true);
        xmlhttp.send();
    }

}
</script>


<link rel="stylesheet" href="https://mudserp.co.in/css/bootstrap-multiselect.css">
<script src="https://mudserp.co.in/js/bootstrap-multiselect.js"></script>

<script>
$(document).ready(function() {
    $('#stage1').multiselect({
        includeSelectAllOption: true,
        enableFiltering: true,          // search feature
        enableCaseInsensitiveFiltering: true,
        buttonWidth: '100%',
        maxHeight: 160,
        nonSelectedText: '--Select Stage1 Status--'
    });
});
</script>

<script>
$(document).ready(function() {
			 $('#stage2').multiselect({
				includeSelectAllOption: true,
				enableFiltering: true,          // search feature
        enableCaseInsensitiveFiltering: true,
				buttonWidth: '100%',
				maxHeight: 160,
				nonSelectedText: '--Select Stage2 Status--'
			});
        });
		$(document).ready(function() {
			 $('#stage3').multiselect({
				includeSelectAllOption: true,
				enableFiltering: true,          // search feature
        enableCaseInsensitiveFiltering: true,
				buttonWidth: '100%',
				maxHeight: 160,
				nonSelectedText: '--Select Stage3 Status--'
			});
        });
		$(document).ready(function() {
			 $('#stage4').multiselect({
				includeSelectAllOption: true,
				enableFiltering: true,          // search feature
        enableCaseInsensitiveFiltering: true,
				buttonWidth: '100%',
				maxHeight: 160,
				nonSelectedText: '--Select Stage4 Status--'
			});
        });
		$(document).ready(function() {
			 $('#stage5').multiselect({
				includeSelectAllOption: true,
				enableFiltering: true,          // search feature
        enableCaseInsensitiveFiltering: true,
				buttonWidth: '100%',
				maxHeight: 160,
				nonSelectedText: '--Select Stage5 Status--'
			});
        });
		$(document).ready(function() {
			 $('#stage6').multiselect({
				includeSelectAllOption: true,
				enableFiltering: true,          // search feature
        enableCaseInsensitiveFiltering: true,
				buttonWidth: '100%',
				maxHeight: 160,
				nonSelectedText: '--Select Stage6 Status--'
			});
        });
		$(document).ready(function() {
			 $('#stage7').multiselect({
				includeSelectAllOption: true,
				enableFiltering: true,          // search feature
        enableCaseInsensitiveFiltering: true,
				buttonWidth: '100%',
				maxHeight: 160,
				nonSelectedText: '--Select Stage7 Status--'
			});
        });
</script>

<?php include_once("footer.php");?>


	<?php
	
}
   ?>