<!DOCTYPE html>
<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');
if ($val == 1) {
	function milestoneLogValue($value)
	{
		return mysql_real_escape_string(trim((string)$value));
	}

	function addMilestoneAuditLog($data)
	{
		$sql = "INSERT INTO stage_milestone_logs
			(company_id, customer_id, customer_name, agreement_id, milestone_id,
			 action_type, milestone_stage, old_milestone_date, new_milestone_date,
			 old_milestone_stage, new_milestone_stage, old_milestone_amount,
			 new_milestone_amount, created_by, created_by_name, ip_address, created_at)
			VALUES
			('".milestoneLogValue($data['company_id'])."',
			 '".milestoneLogValue($data['customer_id'])."',
			 '".milestoneLogValue($data['customer_name'])."',
			 '".milestoneLogValue($data['agreement_id'])."',
			 '".milestoneLogValue($data['milestone_id'])."',
			 '".milestoneLogValue($data['action_type'])."',
			 '".milestoneLogValue($data['milestone_stage'])."',
			 ".($data['old_milestone_date'] === '' ? "NULL" : "'".milestoneLogValue($data['old_milestone_date'])."'").",
			 ".($data['new_milestone_date'] === '' ? "NULL" : "'".milestoneLogValue($data['new_milestone_date'])."'").",
			 ".($data['old_milestone_stage'] === '' ? "NULL" : "'".milestoneLogValue($data['old_milestone_stage'])."'").",
			 ".($data['new_milestone_stage'] === '' ? "NULL" : "'".milestoneLogValue($data['new_milestone_stage'])."'").",
			 ".($data['old_milestone_amount'] === '' ? "NULL" : "'".milestoneLogValue($data['old_milestone_amount'])."'").",
			 ".($data['new_milestone_amount'] === '' ? "NULL" : "'".milestoneLogValue($data['new_milestone_amount'])."'").",
			 '".milestoneLogValue($data['created_by'])."',
			 '".milestoneLogValue($data['created_by_name'])."',
			 '".milestoneLogValue($data['ip_address'])."', NOW())";

		mysql_query($sql) or die(mysql_error());
	}

	 if (isset($_POST['submit']))
         {
			$milestone_dates = isset($_POST['milestone_date']) ? $_POST['milestone_date'] : array();
			$milestone_stages = isset($_POST['milestone_stage']) ? $_POST['milestone_stage'] : array();
			$milestone_amounts = isset($_POST['milestone_amount']) ? $_POST['milestone_amount'] : array();
			$milestone_ids = isset($_POST['milestone_id']) ? $_POST['milestone_id'] : array();
			// $customer_id = $distributor;  
			$agreement_id = (int)$_POST['agreement_id'];  
			$company_id = (int)$_SESSION['company_id'];

			$qry_agreement = "SELECT customer.name, customer.sno
				FROM agreement_variable
				JOIN customer ON agreement_variable.cust_id = customer.sno
				WHERE agreement_variable.sno = '$agreement_id'
				LIMIT 1";
			
			$rs_agreement = mysql_query($qry_agreement); 
			$row_agreement = mysql_fetch_assoc($rs_agreement); 
			$customer = $row_agreement['name'];
			$customer_id = $row_agreement['sno'];

			$created_by = isset($_SESSION['user_sno']) ? (int)$_SESSION['user_sno'] : 0;
			$created_by_name = isset($_SESSION['display_username']) ? $_SESSION['display_username'] : '';
			if ($created_by > 0) {
				$qry_user = "SELECT display_username, userid FROM user WHERE sno='$created_by' LIMIT 1";
				$rs_user = mysql_query($qry_user);
				if ($rs_user && mysql_num_rows($rs_user) > 0) {
					$row_user = mysql_fetch_assoc($rs_user);
					$created_by_name = !empty($row_user['display_username']) ? $row_user['display_username'] : $row_user['userid'];
				}
			}
			if ($created_by_name == '') {
				$created_by_name = isset($_SESSION['username']) ? $_SESSION['username'] : 'Unknown User';
			}

			for ($i = 0; $i < php8_count($milestone_dates); $i++) {
				$milestone_date = !empty($milestone_dates[$i]) ? date('Y-m-d', strtotime($milestone_dates[$i])) : '';
				$milestone_stage = isset($milestone_stages[$i]) ? trim($milestone_stages[$i]) : '';
				$milestone_amount = isset($milestone_amounts[$i]) ? trim($milestone_amounts[$i]) : '0';

				if ($milestone_date == '' || $milestone_stage == '') {
					continue;
				}

				$milestone_date_db = mysql_real_escape_string($milestone_date);
				$milestone_stage_db = mysql_real_escape_string($milestone_stage);
				$milestone_amount_db = mysql_real_escape_string($milestone_amount);

				$milestone_id = isset($milestone_ids[$i]) ? (int)$milestone_ids[$i] : 0;

				if ($milestone_id > 0) {
					$qry_old = "SELECT * FROM stage_milestone
						WHERE id='$milestone_id' AND agreement_id='$agreement_id' AND company_id='$company_id' LIMIT 1";
					$rs_old = mysql_query($qry_old) or die(mysql_error());
					$old = mysql_fetch_assoc($rs_old);
					if (!$old) {
						continue;
					}

					$qry_update = "UPDATE stage_milestone 
						SET milestone_date='$milestone_date_db', milestone_stage='$milestone_stage_db', milestone_amount='$milestone_amount_db'
						WHERE id='$milestone_id' AND agreement_id='$agreement_id' AND company_id='$company_id'";
					mysql_query($qry_update) or die(mysql_error());

					if ($old['milestone_date'] != $milestone_date || $old['milestone_stage'] != $milestone_stage || $old['milestone_amount'] != $milestone_amount) {
						addMilestoneAuditLog(array(
							'company_id'=>$company_id, 'customer_id'=>$customer_id, 'customer_name'=>$customer,
							'agreement_id'=>$agreement_id, 'milestone_id'=>$milestone_id, 'action_type'=>'updated',
							'milestone_stage'=>$milestone_stage, 'old_milestone_date'=>$old['milestone_date'],
							'new_milestone_date'=>$milestone_date, 'old_milestone_stage'=>$old['milestone_stage'],
							'new_milestone_stage'=>$milestone_stage, 'old_milestone_amount'=>$old['milestone_amount'],
							'new_milestone_amount'=>$milestone_amount, 'created_by'=>$created_by,
							'created_by_name'=>$created_by_name, 'ip_address'=>$_SERVER['REMOTE_ADDR']
						));
					}
				} else {
					$qry_insert = "INSERT INTO stage_milestone (milestone_date, milestone_stage, milestone_amount, customer_id, agreement_id, company_id,cust_id) 
						VALUES ('$milestone_date_db', '$milestone_stage_db', '$milestone_amount_db', '".mysql_real_escape_string($customer)."', '$agreement_id', '$company_id', '".(int)$customer_id."')";
					mysql_query($qry_insert) or die(mysql_error());
					$milestone_id = mysql_insert_id();

					addMilestoneAuditLog(array(
						'company_id'=>$company_id, 'customer_id'=>$customer_id, 'customer_name'=>$customer,
						'agreement_id'=>$agreement_id, 'milestone_id'=>$milestone_id, 'action_type'=>'created',
						'milestone_stage'=>$milestone_stage, 'old_milestone_date'=>'',
						'new_milestone_date'=>$milestone_date, 'old_milestone_stage'=>'',
						'new_milestone_stage'=>$milestone_stage, 'old_milestone_amount'=>'',
						'new_milestone_amount'=>$milestone_amount, 'created_by'=>$created_by,
						'created_by_name'=>$created_by_name, 'ip_address'=>$_SERVER['REMOTE_ADDR']
					));
				}
			}




//==== Start Message #END ========

        visited($_SERVER['REMOTE_ADDR'], 'Visited:Support/Contract Details/Milestone data added successfully', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

			print '<script>alert("Milestone data added successfully");window.location="add_milestone.php?id=' . $agreement_id . '";</script>';  


}
    else{
        visited($_SERVER['REMOTE_ADDR'], 'Visited:Support/Contract Details/Edit Contract Details', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 

    }


    
    $menu_active="list_contract";
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar.php");  /* ---------- */
//==============================================================// 



$agreement_id = $_GET['id'];  

$qry_agreement = "SELECT shares FROM agreement_variable  WHERE sno = '$agreement_id'";

$rs_agreement = mysql_query($qry_agreement); 
$row_agreement = mysql_fetch_assoc($rs_agreement); 
$service = $row_agreement['shares'];

 $milestones = array();

	$query = "SELECT * 
			  FROM milestones
			  WHERE service = '$service' AND company_id = '".$_SESSION['company_id']."'
			  ORDER BY milestone_name ASC";

	$result = mysqli_query($conn, $query);

	while ($row = mysqli_fetch_assoc($result)) {
		$milestones[] = $row;
	}
	
	
 ?>
<!----------------------- Start : Your page Content ----------------------->
      <!-- Content Wrapper. Contains page content -->
      
        
        <div style="min-height: 903px; margin-left: 0 !important;" class="content-wrapper">
		<section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Add Milestone</li>
          </ol>
        </section>
       <section class="tab-info" style="margin-top:20px">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="box box-primary mar-t-20">
                    <div class="box-header">
                      <div class="caption pull-left">
                        <h4 class="box-title">Add Milestone Details</h4>
                      </div>
                      
                    </div>
                  <div class="box-body">
                      <form method="post" action="add_milestone.php?id=<?php echo $_GET['id']; ?>" class="form-horizontal">
                        <div class="form-body">
                            
                            <input type="hidden" name="agreement_id" value="<?= $_GET['id']?>">
										
							
							<div class="col-md-12 col-12">
							   <b>Milestone Details</b>
							   <span class="bg-primary" style="padding:10px 15px;" id="addrowss">Add Row</span>

							   <div class="">
								  <table class="table" id="addedRowss" style="margin-top:10px">
									 <thead>
									 
									 </thead>
									 <tbody id="tableBodys">
										<?php 
									   
										$qry_milestone = "SELECT * FROM stage_milestone WHERE agreement_id='" . $_GET['id'] . "'";
										$rowre_data = mysql_query($qry_milestone);

									   
										$milestone_found = false;
										while($data = mysql_fetch_assoc($rowre_data)) { 
											$milestone_found = true;
										?>
											
											<tr>
												<td style="display:none;"><input type="hidden" value="<?= (int)$data['id']?>" name="milestone_id[]"></td>
												<td class="column2">
													<input type="date" name="milestone_date[]" id="milestone_date1" class="form-control" value="<?= $data['milestone_date'] ?>" style="" placeholder="Milestone Date">
												</td>

												<td class="column1">
													<select class="form-control" name="milestone_stage[]" id="milestone_stage1" required>
														 <option value="" selected disabled>--Milestone Stage--</option>

															<?php
															
																
															

															if (!empty($milestones)) {
																foreach ($milestones as $milestone) {
																	?>
																	<option value="<?php echo $milestone['milestone_name']; ?>"
																		<?php if ($data['milestone_stage'] == $milestone['milestone_name']) echo 'selected'; ?>>
																		<?php echo $milestone['milestone_name']; ?>
																	</option>
																	<?php
																}
															}
    ?>
													</select>
												</td>

												<td class="column3">
													<input type="number" name="milestone_amount[]" id="milestone_amount1" class="form-control" placeholder="Milestone Amount" value="<?= $data['milestone_amount'] ?>" style="">
												</td>
											</tr>
										<?php } 

										
										if (!$milestone_found) { ?>
											<tr>
												<td style="display:none;"><input type="hidden" value="" name="milestone_id[]"></td>
												<td class="column2">
													<input type="date" name="milestone_date[]" id="milestone_date1" class="form-control" placeholder="Milestone Date">
												</td>

												<td class="column1">
													<select class="form-control" name="milestone_stage[]" id="milestone_stage1" required>
														<option value="" selected disabled>--Milestone Stage--</option>

														<?php
														// $milestones = getMilestones();

														foreach ($milestones as $milestone) {
														?>
															<option value="<?php echo $milestone['milestone_name']; ?>">
																<?php echo $milestone['milestone_name']; ?>
															</option>
														<?php
														}
														?>
													</select>
												</td>

												<td class="column3">
													<input type="number" name="milestone_amount[]" id="milestone_amount1" class="form-control" placeholder="Milestone Amount">
												</td>
											</tr>
										<?php } ?>
									 </tbody>
								  </table>
							   </div>
							</div>

                        
                      </div>
                      
                      <!-- END FORM-->
                    </div>
                    <div class="box-footer">
                      <div class="form-actions">
                        <button type="submit" name="submit" class="btn blue">Add </button>
                        <button type="reset"  class="btn default">Reset</button>
                      </div>
                    </div>
                    </form>
                  </div>
                </div>

				<div class="col-md-12 col-sm-12 col-xs-12">
					<div class="box box-info">
						<div class="box-header"><h4 class="box-title">Milestone Activity Log</h4></div>
						<div class="box-body table-responsive">
							<table class="table table-bordered table-striped">
								<thead>
									<tr>
										<th>Date & Time</th><th>Action</th><th>Created/Updated By</th>
										<th>Customer</th><th>Agreement ID</th><th>Milestone ID</th>
										<th>Milestone</th><th>Changes</th>
									</tr>
								</thead>
								<tbody>
								<?php
								$log_agreement_id = (int)$_GET['id'];
								$log_company_id = (int)$_SESSION['company_id'];
								$qry_logs = "SELECT * FROM stage_milestone_logs
									WHERE agreement_id='$log_agreement_id' AND company_id='$log_company_id'
									ORDER BY id DESC LIMIT 100";
								$rs_logs = mysql_query($qry_logs) or die(mysql_error());
								if (mysql_num_rows($rs_logs) == 0) {
									echo '<tr><td colspan="8" class="text-center">No activity found.</td></tr>';
								}
								while ($log = mysql_fetch_assoc($rs_logs)) {
									$changes = array();
									if ($log['action_type'] == 'created') {
										$changes[] = 'Date: '.date('d-m-Y', strtotime($log['new_milestone_date']));
										$changes[] = 'Amount: '.$log['new_milestone_amount'];
									} else {
										if ($log['old_milestone_date'] != $log['new_milestone_date']) $changes[] = 'Date: '.$log['old_milestone_date'].' → '.$log['new_milestone_date'];
										if ($log['old_milestone_stage'] != $log['new_milestone_stage']) $changes[] = 'Stage: '.$log['old_milestone_stage'].' → '.$log['new_milestone_stage'];
										if ($log['old_milestone_amount'] != $log['new_milestone_amount']) $changes[] = 'Amount: '.$log['old_milestone_amount'].' → '.$log['new_milestone_amount'];
									}
								?>
									<tr>
										<td><?= date('d-m-Y h:i A', strtotime($log['created_at'])) ?></td>
										<td><span class="label <?= $log['action_type']=='created' ? 'label-success' : 'label-warning' ?>"><?= ucfirst(htmlspecialchars($log['action_type'])) ?></span></td>
										<td><?= htmlspecialchars($log['created_by_name']) ?> (<?= (int)$log['created_by'] ?>)</td>
										<td><?= htmlspecialchars($log['customer_name']) ?> (<?= (int)$log['customer_id'] ?>)</td>
										<td><?= (int)$log['agreement_id'] ?></td><td><?= (int)$log['milestone_id'] ?></td>
										<td><?= htmlspecialchars($log['milestone_stage']) ?></td>
										<td><?= htmlspecialchars(implode(' | ', $changes)) ?></td>
									</tr>
								<?php } ?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
          </div>
        </section>
      </div>
<!----------------------- End : Your page Content ---------------------->
 <?php include_once("footer.php"); ?>
 

<script>
 
 

$(document).ready(function () {
    var counter = $('#addedRowss tr').length; // Initialize counter with existing rows

    $("#addrowss").on("click", function () {
		if (counter >= 6) { 
            alert("You can only add 6 rows."); 
            return; 
        }
		
        var sNo = counter + 1; // Increment the counter
        var newRow = $("<tr>");
        var cols = "";

        // Create input fields and dropdown for the new row
        cols += '<td style="display:none;"><input type="hidden" name="milestone_id[]" value=""></td>';
        cols += '<td><b><input class="form-control" id="milestone_date' + sNo + '" type="date" name="milestone_date[]" placeholder="Milestone Date" /></b></td>';
        cols += '<td><select class="form-control" name="milestone_stage[]" id="milestone_stage' + sNo + '" required>';
        cols += '<option value="" selected disabled>--Milestone Stage--</option>';
		<?php foreach ($milestones as $milestone) { ?>
		cols += '<option value="<?php echo addslashes($milestone["milestone_name"]); ?>"><?php echo addslashes($milestone["milestone_name"]); ?></option>';
		<?php } ?>
        cols += '</select></td>';
        cols += '<td><b><input class="form-control" id="milestone_amount' + sNo + '" type="number" name="milestone_amount[]" placeholder="Milestone Amount" /></b></td>';
        cols += '<td><a class="btn btn-default btn-xs fa fa-remove" id="ibtnDel"></a></td>';

        // Append the new row
        newRow.append(cols);
        $('#addedRowss').append(newRow);
        counter++;

        // Initialize Select2 for dynamically added select elements
        // $('#milestone_stage' + sNo).select2();
    });

    // Delete row functionality
    $("#addedRowss").on("click", "#ibtnDel", function () {
        $(this).closest("tr").remove();
		counter--; 
    });
});

</script>

    <?php
} //end of check login if condition
?>
