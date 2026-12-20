<!DOCTYPE html>
<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');
if ($val == 1) {

// ini_set('display_errors', '1'); // Enable error display
// error_reporting(E_ALL); // Report all errors

     
      
if (isset($_POST['submit'])) {
    $document_type       = $_POST['document_type'];
    $document_mandatory  = $_POST['document_mandatory'];
    $prepared_by         = $_POST['prepared_by'];
    $expense_amount      = $_POST['expense_amount'];
    $agreement_id        = mysqli_real_escape_string($conn, $_POST['agreement_id']);
    $cust_id             = mysqli_real_escape_string($conn, $_POST['cust_id']);
    $company_id          = $_SESSION['company_id'];

    for ($i = 0; $i < php8_count($document_type); $i++) {
        $type       = mysqli_real_escape_string($conn, $document_type[$i]);
        $mandatory  = mysqli_real_escape_string($conn, $document_mandatory[$i]);
        $prepared   = mysqli_real_escape_string($conn, $prepared_by[$i]);
        $expense    = mysqli_real_escape_string($conn, $expense_amount[$i]);

        // Check if record already exists
        $check_q = "SELECT id FROM regulatory_expenses 
                    WHERE agreement_id='$agreement_id' 
                    AND cust_id='$cust_id'
                    AND document_type='$type'";
        $check_rs = mysqli_query($conn, $check_q);

        if (mysqli_num_rows($check_rs) > 0) {
            // Update existing
            $update_q = "UPDATE regulatory_expenses 
                         SET document_mandatory='$mandatory',
                             prepared_by='$prepared',
                             expense_amount='$expense',
                             company_id='$company_id'
                         WHERE agreement_id='$agreement_id' 
                         AND cust_id='$cust_id'
                         AND document_type='$type'";
            mysqli_query($conn, $update_q) or die('MySQL Update Error: ' . mysqli_error($conn));
        } else {
            // Insert new
            $insert_q = "INSERT INTO regulatory_expenses 
                         (agreement_id, document_type, document_mandatory, prepared_by, expense_amount, company_id, cust_id)
                         VALUES ('$agreement_id', '$type', '$mandatory', '$prepared', '$expense', '$company_id', '$cust_id')";
            mysqli_query($conn, $insert_q) or die('MySQL Insert Error: ' . mysqli_error($conn));
        }
    }

    echo '<script>alert("Regulatory Expenses updated successfully");
          window.location="add_regulatory_expenses.php?id=' . $agreement_id . '&cust_id='.$cust_id.'";</script>';
} else { 
    visited(
        $_SERVER['REMOTE_ADDR'],
        'Visited:Support/Regulatory Expenses Details',
        $_SERVER['REQUEST_URI'],
        $_SERVER['HTTP_REFERER']
    );
}


$agreement_id = mysqli_real_escape_string($conn, $_GET['id']);
$cust_id = mysqli_real_escape_string($conn, $_GET['cust_id']);

$existing_qry = "SELECT * FROM regulatory_expenses 
                 WHERE agreement_id='$agreement_id' AND cust_id='$cust_id'";
$existing_rs = mysqli_query($conn, $existing_qry);
$existing_data = [];
while ($row = mysqli_fetch_assoc($existing_rs)) {
    $existing_data[$row['document_type']] = $row; // Keyed by document_type
}

    
    $menu_active="list_contract";
//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
//---------------------------------------------------------------// 
/* ------------- */ include_once("head.php");  /* ---------- */
/* ------------- */ include_once("header.php");  /* ---------- */
/* ------------- */ include_once("sidebar.php");  /* ---------- */
//==============================================================// 

 ?>
<!----------------------- Start : Your page Content ----------------------->
      <!-- Content Wrapper. Contains page content -->
      
        
        <div style="min-height: 903px;" class="content-wrapper">
  <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Add Regulatory Expenses</li>
          </ol>
        </section>
        <section class="tab-info" style="margin-top:20px">
          <div class="container-fluid">
            <div class="row">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="box box-primary mar-t-20">
                    <div class="box-header">
                      <div class="caption pull-left">
                        <h4 class="box-title">Add Regulatory Expenses Details</h4>
                      </div>
                      
                    </div>
                  <div class="box-body">
                      <form method="post" action="add_regulatory_expenses.php?id=<?php echo $_GET['id']; ?>" class="form-horizontal">
                        <div class="form-body">
                            
                            <input type="hidden" name="agreement_id" value="<?= $_GET['id']?>">
                            <input type="hidden" name="cust_id" value="<?= $_GET['cust_id']?>">
										
							
							<div class="col-md-12 col-12">
							   <b>Regulatory Expenses Details</b>
							   
							   <div class="">
								  <table class="table" id="addedRowss" style="margin-top:10px">
									 <thead>
									 
									 </thead>
									 <tbody id="tableBodys">
										
											<tr>
												<th>Document Type</th>
												<th>Required </th>
												<th>Prepared By</th>
												<th style="width:25%">Expense (₹)</th> 
											</tr>
											<tr>
												<td>
													<input class="form-control" type="text" value="Legal Heir" name="document_type[]" readonly /> 
												</td> 
												<td>
													<select class="form-control" name="document_mandatory[]">
														<option value="Yes" <?php echo (isset($existing_data['Legal Heir']['document_mandatory']) && $existing_data['Legal Heir']['document_mandatory'] == 'Yes') ? 'selected' : ''; ?>>Yes</option>
														<option value="No" <?php echo (isset($existing_data['Legal Heir']['document_mandatory']) && $existing_data['Legal Heir']['document_mandatory'] == 'No') ? 'selected' : ''; ?>>No</option>
													</select>
												</td>  
												<td>
													<select class="form-control" name="prepared_by[]">
														<option value="NA" <?php echo (isset($existing_data['Legal Heir']['prepared_by']) && $existing_data['Legal Heir']['prepared_by'] == 'NA') ? 'selected' : ''; ?>>NA</option>
														<option value="By Client" <?php echo (isset($existing_data['Legal Heir']['prepared_by']) && $existing_data['Legal Heir']['prepared_by'] == 'By Client') ? 'selected' : ''; ?>>By Client</option>
														<option value="By MUDS" <?php echo (isset($existing_data['Legal Heir']['prepared_by']) && $existing_data['Legal Heir']['prepared_by'] == 'By MUDS') ? 'selected' : ''; ?>>By MUDS</option>
													</select> 
												</td> 
												<td >
													<input type="number" name="expense_amount[]" class="form-control" placeholder="Expense Amount" value="<?php echo htmlspecialchars(isset($existing_data['Legal Heir']['expense_amount']) ? $existing_data['Legal Heir']['expense_amount'] : ''); ?>">
												</td>
											</tr> 
											<tr>
												<td>
													<input class="form-control" type="text" value="Stamp Paper" name="document_type[]" readonly /> 
												</td> 
												<td>
													<select class="form-control" name="document_mandatory[]">
														<option value="Yes" <?php echo (isset($existing_data['Stamp Paper']['document_mandatory']) && $existing_data['Stamp Paper']['document_mandatory'] == 'Yes') ? 'selected' : ''; ?>>Yes</option>
													</select>
												</td>  
												<td>
													<select class="form-control" name="prepared_by[]">
														<option value="NA" <?php echo (isset($existing_data['Stamp Paper']['document_mandatory']) && $existing_data['Stamp Paper']['prepared_by'] == 'NA') ? 'selected' : ''; ?>>NA</option>
														<option value="By Client" <?php echo (isset($existing_data['Stamp Paper']['document_mandatory']) && $existing_data['Stamp Paper']['prepared_by'] == 'By Client') ? 'selected' : ''; ?>>By Client</option>
														<option value="By MUDS" <?php echo (isset($existing_data['Stamp Paper']['document_mandatory']) && $existing_data['Stamp Paper']['prepared_by'] == 'By MUDS') ? 'selected' : ''; ?>>By MUDS</option>
													</select>
												</td> 
												<td >
													<input type="number" name="expense_amount[]" class="form-control" placeholder="Expense Amount" value="<?php echo htmlspecialchars(isset($existing_data['Stamp Paper']['expense_amount']) ? $existing_data['Stamp Paper']['expense_amount'] : ''); ?>">
												</td>
											</tr> 
											<tr>
												<td>
													<input class="form-control" type="text" value="Gazette" name="document_type[]" readonly /> 
												</td> 
												<td>
													<select class="form-control" name="document_mandatory[]">
														<option value="Yes" <?php echo (isset($existing_data['Gazette']['document_mandatory']) && $existing_data['Gazette']['document_mandatory'] == 'Yes') ? 'selected' : ''; ?> >Yes</option>
														<option value="No" <?php echo (isset($existing_data['Gazette']['document_mandatory']) && $existing_data['Gazette']['document_mandatory'] == 'No') ? 'selected' : ''; ?>>No</option>
													</select>
												</td>  
												<td>
													<select class="form-control" name="prepared_by[]">
														<option value="NA" <?php echo (isset($existing_data['Gazette']['prepared_by']) && $existing_data['Gazette']['prepared_by'] == 'NA') ? 'selected' : ''; ?>>NA</option>
														<option value="By Client" <?php echo (isset($existing_data['Gazette']['prepared_by']) && $existing_data['Gazette']['prepared_by'] == 'By Client') ? 'selected' : ''; ?>>By Client</option>
														<option value="By MUDS" <?php echo (isset($existing_data['Gazette']['prepared_by']) && $existing_data['Gazette']['prepared_by'] == 'By MUDS') ? 'selected' : ''; ?>>By MUDS</option>
													</select>
												</td> 
												<td >
													<input type="number" name="expense_amount[]" class="form-control" placeholder="Expense Amount" value="<?php echo htmlspecialchars(isset($existing_data['Gazette']['expense_amount']) ? $existing_data['Gazette']['expense_amount'] : ''); ?>">
												</td>
											</tr>  
											<tr>
												<td>
													<input class="form-control" type="text" value="Sucession" name="document_type[]" readonly /> 
												</td> 
												<td>
													<select class="form-control" name="document_mandatory[]">
														<option value="Yes" <?php echo (isset($existing_data['Sucession']['document_mandatory']) && $existing_data['Sucession']['document_mandatory'] == 'Yes') ? 'selected' : ''; ?>>Yes</option>
														<option value="No" <?php echo (isset($existing_data['Sucession']['document_mandatory']) && $existing_data['Sucession']['document_mandatory'] == 'No') ? 'selected' : ''; ?>>No</option>
													</select>
												</td>  
												<td>
													<select class="form-control" name="prepared_by[]">
														<option value="NA" <?php echo (isset($existing_data['Sucession']['prepared_by']) && $existing_data['Sucession']['prepared_by'] == 'NA') ? 'selected' : ''; ?>>NA</option>
														<option value="By Client" <?php echo (isset($existing_data['Sucession']['prepared_by']) && $existing_data['Sucession']['prepared_by'] == 'By Client') ? 'selected' : ''; ?>>By Client</option>
														<option value="By MUDS" <?php echo (isset($existing_data['Sucession']['prepared_by']) && $existing_data['Sucession']['prepared_by'] == 'By MUDS') ? 'selected' : ''; ?>>By MUDS</option>
													</select>
												</td> 
												<td >
													<input type="number" name="expense_amount[]" class="form-control" placeholder="Expense Amount" value="<?php echo htmlspecialchars(isset($existing_data['Sucession']['expense_amount']) ? $existing_data['Sucession']['expense_amount'] : ''); ?>">
												</td>
											</tr> 
									 </tbody>
								  </table>
							   </div>
							</div>

                        
                      </div>
                      
                      <!-- END FORM-->
                    </div>
                    <div class="box-footer">
                      <div class="form-actions">
					  <?php if(empty($existing_data)){?>
                        <button type="submit" name="submit" class="btn blue">Add</button>
					  <?php }else{?>
                        <button type="submit" name="submit" class="btn blue">Update</button>
					  <?php }?>
                        <button type="reset"  class="btn default">Reset</button>
                      </div>
                    </div>
                    </form>
                  </div>
                </div>
          </div>
        </section>
      </div>
      </div>
<!----------------------- End : Your page Content ---------------------->
 <?php include_once("footer.php"); ?>
 
 
 <script>
$(function(){
  $('table').on('change', 'select[name="document_mandatory[]"], select[name="prepared_by[]"]', function(){
    const $row = $(this).closest('tr');
    const $mandatory = $row.find('select[name="document_mandatory[]"]');
    const $preparedBy = $row.find('select[name="prepared_by[]"]');
    const $expense = $row.find('input[name="expense_amount[]"]');

    // Toggle visibility and required attributes
    if ($mandatory.val() === 'Yes') {
      $preparedBy.show().prop('required', true); // prepared_by required

      if ($preparedBy.val() === 'By MUDS') {
        $expense.show().prop('required', true); // expense_amount required
      } else {
        $expense.hide().prop('required', false).val('');
      }
    } else {
      // Required = No
      $preparedBy.hide().prop('required', false).val('NA');
      $expense.hide().prop('required', false).val('');
    }
  });

  // Run on page load for all existing rows
  $('select[name="document_mandatory[]"], select[name="prepared_by[]"]').trigger('change');
}); 
</script>



    <?php
} //end of check login if condition
?>