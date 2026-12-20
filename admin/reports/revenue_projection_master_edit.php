<!DOCTYPE html>
<?php
include_once('chklogin.php');
	if ($val == 1){
		$qry = "SELECT * FROM revenue_projection_master
				WHERE id='".$_GET['id']."'
				AND company_id='".$_SESSION['company_id']."'";
		$rs = mysql_query($qry,$db) or die(mysql_error($db));
		$row = mysql_fetch_assoc($rs);
		
	visited($_SERVER['REMOTE_ADDR'], 'Visited:Edit Revenue Projection Master Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 
	 
	
	if (isset($_POST['submit'])) {

		$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

		$master_status = isset($_POST['master_status'])
			? trim(mysql_real_escape_string($_POST['master_status']))
			: '';

		$month_from_creation = isset($_POST['month_from_creation'])
			? (int) $_POST['month_from_creation']
			: 0;

		$company_id = (int) $_SESSION['company_id'];

		if ($id <= 0) {
			echo "<script>
					alert('Invalid record ID.');
					window.location='revenue_projection_master.php?p=1';
				  </script>";
			exit;
		}

		if ($master_status == '') {
			echo "<script>
					alert('Please select Master Status.');
					window.history.back();
				  </script>";
			exit;
		}

		/*
		 * Duplicate check:
		 * Same master status must not exist for another record
		 * of the same company.
		 */
		$duplicate_query = "
			SELECT id
			FROM revenue_projection_master
			WHERE company_id = '".$company_id."'
			  AND LOWER(TRIM(master_status)) = LOWER(TRIM('".$master_status."'))
			  AND id != '".$id."'
			LIMIT 1
		";

		$duplicate_result = mysql_query($duplicate_query, $db)
			or die(mysql_error($db));

		if (mysql_num_rows($duplicate_result) > 0) {
			echo "<script>
					alert('This Master Status already exists in Revenue Projection Master.');
					window.history.back();
				  </script>";
			exit;
		}

		/*
		 * Confirm that the current record belongs to this company.
		 */
		$record_query = "
			SELECT id
			FROM revenue_projection_master
			WHERE id = '".$id."'
			  AND company_id = '".$company_id."'
			LIMIT 1
		";

		$record_result = mysql_query($record_query, $db)
			or die(mysql_error($db));

		if (mysql_num_rows($record_result) == 0) {
			echo "<script>
					alert('Revenue Projection Master record not found.');
					window.location='revenue_projection_master.php?p=1';
				  </script>";
			exit;
		}

		$update_query = "
			UPDATE revenue_projection_master
			SET
				month_from_creation = '".$month_from_creation."',
				master_status = '".$master_status."'
			WHERE id = '".$id."'
			  AND company_id = '".$company_id."'
			LIMIT 1
		";

		mysql_query($update_query, $db)
			or die(mysql_error($db));

		visited(
			$_SERVER['REMOTE_ADDR'],
			'Updated Revenue Projection Master',
			$_SERVER['REQUEST_URI'],
			isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : ''
		);

		echo "<script>
				alert('Revenue Projection Master updated successfully.');
				window.location='revenue_projection_master.php?p=1';
			  </script>";
		exit;
	}
	
	//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
	//---------------------------------------------------------------// 
	/*-------------*/   include_once("head.php");		/*----------*/
	/*-------------*/   include_once("header.php"); 	/*----------*/
	/*-------------*/   include_once("sidebar.php"); 	/*----------*/
	//==============================================================// 
	
 $qrytransv="select * from services where sno='".$_GET['id']."' and company='".$_SESSION['company']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv);
 ?>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
       
        <section class="content-header">
          <h1>Edit Revenue Projection Master</h1>
        </section>
        
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-edit"></i> Edit Revenue Projection Master
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form method="post" action="revenue_projection_master_edit.php" class="horizontal-form">
                          <div class="form-body">
                            <div class="row">
								<div class="col-md-6">
									<div class="form-group">
										<input
											type="hidden"
											name="id"
											value="<?php echo (int) $row['id']; ?>"
										/>

										<label class="control-label">Master Status</label>
										<select class="form-control no-border-radius select2" name="master_status" required >
											<option value="">--Select Master Status--</option>
											<?php 
												$qry_master = "select * from master_stage_status where company_id = '".$_SESSION['company_id']."' order by master_status";
												$rs_master = mysqli_query($conn,$qry_master);
												while($row_master = mysqli_fetch_assoc($rs_master)){
													
													?>
													<option  <?= ($row['master_status'] == $row_master['master_status']) ? 'selected' : '' ?> value="<?php echo $row_master['master_status']?>" ><?php echo $row_master['master_status']?></option>
													<?php
												}
												?>
										</select>
									</div>
								</div>
							 
							 
								<div class="col-md-6">
									<div class="form-group">
										<label class="control-label">Months from Master Status Log Date</label>
										<input
											type="number"
											class="form-control no-border-radius"
											name="month_from_creation"
											min="0"
											value="<?php echo (int) $row['month_from_creation']; ?>"
											required
										/>
									</div>
								</div>
							 
							</div>
                              <!--/row-->
                           
                            <div class="form-actions right" style="text-align:right;">
								<button type="submit" name="submit" class="btn blue no-border-radius">Update</button>
								<button type="reset" class="btn default no-border-radius">Reset</button>
                            </div>
                          </div>
                        </form>
                        <!-- END FORM-->
                      </div>
                    </div>
                  </div>
                </div>
            </div>
		  </div>
        </section>
      
	  </div>
	 
<script>
$(document).ready(function () {

    function loadStageStatus(stage, selected_status)
    {
        if(stage=="")
        {
            $('#stage_status').html('<option value="">Select Stage Status</option>');
            return;
        }

        $.ajax({
            url:'revenue_projection_master_stagestatus_ajax.php',
            type:'POST',
            data:{
                stage:stage,
                selected:selected_status
            },
            success:function(data){
                $('#stage_status').html(data);
                $('#stage_status').trigger('change');
            }
        });
    }

    $('#stage_number').change(function(){

        loadStageStatus($(this).val(),'');

    });

    loadStageStatus(
        '<?php echo $row["stage_number"]; ?>',
        '<?php echo addslashes($row["stage_status"]); ?>'
    );

});
</script>
<!----------------------- End : Your page Content ----------------------->
 <?php include_once("footer.php"); 
}

	 ?>
	 