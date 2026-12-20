<!DOCTYPE html>
<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');
if ($val == 1) {


       
      
	 if (isset($_POST['submit']))
         {
		 $p_date = date('Y-m-d',strtotime($_POST['p_date']));

			$milestone_dates = $_POST['milestone_date'];
			$milestone_stages = $_POST['milestone_stage'];
			$milestone_amounts = $_POST['milestone_amount'];
			// $customer_id = $distributor;  
			$agreement_id = $_POST['agreement_id'];  

			$qry_agreement = "SELECT customer.name,customer.sno FROM agreement_variable JOIN customer ON agreement_variable.cust_id = customer.sno WHERE agreement_variable.sno = '$agreement_id'";
			
			$rs_agreement = mysql_query($qry_agreement); 
			$row_agreement = mysql_fetch_assoc($rs_agreement); 
			$customer = $row_agreement['name'];
			$customer_id = $row_agreement['sno'];

			for ($i = 0; $i < php8_count($milestone_dates); $i++) {
				$milestone_date = date('Y-m-d', strtotime($milestone_dates[$i]));
				$milestone_stage = $milestone_stages[$i];
				$milestone_amount = $milestone_amounts[$i];

				
				$milestone_id = $_POST['milestone_id'][$i]; 

				if (!empty($milestone_id)) {
					
					$qry_update = "UPDATE stage_milestone 
								   SET milestone_date = '$milestone_date', milestone_stage = '$milestone_stage', milestone_amount = '$milestone_amount' 
								   WHERE id = '$milestone_id'";
					mysql_query($qry_update);
				} else {
					// If 'id' doesn't exist, insert a new record
					$qry_insert = "INSERT INTO stage_milestone (milestone_date, milestone_stage, milestone_amount, customer_id, agreement_id, company_id,cust_id) 
								   VALUES ('$milestone_date', '$milestone_stage', '$milestone_amount', '$customer', '$agreement_id', '".$_SESSION['company_id']."','$customer_id')";
					mysql_query($qry_insert);  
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



//=================Get milestone stages=============================//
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
//=================Get milestone stages=============================//
	

 ?>
<!----------------------- Start : Your page Content ----------------------->
      <!-- Content Wrapper. Contains page content -->
      
        
        <div style="min-height: 903px;" class="content-wrapper">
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
											
											<input type="hidden" value="<?= $data['id']?>" name="milestone_id[]">
											<tr>
												<td class="column2">
													<input type="date" name="milestone_date[]" id="milestone_date1" class="form-control" value="<?= $data['milestone_date'] ?>" style="" placeholder="Milestone Date">
												</td>

												<td class="column1">
													<select class="form-control" name="milestone_stage[]" id="milestone_stage1">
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
											<input type="hidden" value="" name="milestone_id[]"> <!-- Hidden field with empty value -->
											<tr>
												<td class="column2">
													<input type="date" name="milestone_date[]" id="milestone_date1" class="form-control" placeholder="Milestone Date">
												</td>

												<td class="column1">
													<select class="form-control" name="milestone_stage[]" id="milestone_stage1">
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