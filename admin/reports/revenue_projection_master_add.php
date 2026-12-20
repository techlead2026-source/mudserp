<!DOCTYPE html>
<?php
include_once('chklogin.php');
	if ($val == 1){
	visited($_SERVER['REMOTE_ADDR'], 'Visited:Add Revenue Projection Master Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 
	 
	
	
	if (isset($_POST['submit'])) {

		$master_status = isset($_POST['master_status'])
			? trim(mysql_real_escape_string($_POST['master_status']))
			: '';

		$month_from_creation = isset($_POST['month_from_creation'])
			? (int) $_POST['month_from_creation']
			: 0;

		if ($master_status == '') {
			echo "<script>
					alert('Please select Master Status.');
					window.history.back();
				  </script>";
			exit;
		}

		/*
		 * Check duplicate master status for the same company.
		 * LOWER + TRIM prevents duplicates caused by case or extra spaces.
		 */
		$duplicate_query = "
			SELECT id
			FROM revenue_projection_master
			WHERE company_id = '" . mysql_real_escape_string($_SESSION['company_id']) . "'
			  AND LOWER(TRIM(master_status)) = LOWER(TRIM('" . $master_status . "'))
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

		$query = "
			INSERT INTO revenue_projection_master
			(
				month_from_creation,
				company_id,
				status,
				created_at,
				master_status
			)
			VALUES
			(
				'" . $month_from_creation . "',
				'" . mysql_real_escape_string($_SESSION['company_id']) . "',
				'1',
				NOW(),
				'" . $master_status . "'
			)
		";

		mysql_query($query, $db) or die(mysql_error($db));

		visited(
			$_SERVER['REMOTE_ADDR'],
			'Added: Revenue Projection Master Added',
			$_SERVER['REQUEST_URI'],
			isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : ''
		);

		echo "<script>
				alert('Revenue Projection Master added successfully.');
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
          <h1>Add Revenue Projection Master</h1>
        </section>
        
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Add Revenue Projection Master
                        </div>
                      </div>
                      <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form method="post" action="revenue_projection_master_add.php" class="horizontal-form">
                          <div class="form-body">
                            <div class="row">
								
								
								
								<div class="col-md-6">
									<div class="form-group">
										<label class="control-label">Master Status</label>
										<select class="form-control no-border-radius select2" name="master_status" required>
											<option value="">--Select Master Status--</option>
											<?php 
												$qry_master = "select * from master_stage_status where company_id = '".$_SESSION['company_id']."' order by master_status";
												$rs_master = mysqli_query($conn,$qry_master);
												while($row_master = mysqli_fetch_assoc($rs_master)){
													
													?>
													<option value="<?php echo $row_master['master_status']?>" ><?php echo $row_master['master_status']?></option>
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
											required
										/> 
									</div>
								</div>
							</div>
							 
                           
                            <div class="form-actions right" style="text-align:right;">
								<button type="submit" name="submit" class="btn blue no-border-radius">Add</button>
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

    $('#stage_number').on('change', function () {

        var stage = $(this).val();

        if (stage == '') {
            $('#stage_status').html('<option value="">Select Stage Status</option>');
            return;
        }

        $.ajax({
            url: 'revenue_projection_master_stagestatus_ajax.php',
            type: 'POST',
            data: {
                stage: stage
            },
            success: function(response) {
                $('#stage_status').html(response);
            }
        });

    });

});
</script>
<!----------------------- End : Your page Content ----------------------->
 <?php include_once("footer.php"); 
}

	 ?>
	 