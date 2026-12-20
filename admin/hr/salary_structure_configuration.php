<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');




if (isset($_POST['save_salary_structure'])) {

	$companyId = (int)$_SESSION['company_id'];

	$branchCode = isset($_POST['branch_code'])
		? trim($_POST['branch_code'])
		: '';

	$scopeType = 'branch';

	$componentCodes = isset($_POST['component_code'])
		? $_POST['component_code']
		: array();

	$componentNames = isset($_POST['component_name'])
		? $_POST['component_name']
		: array();

	$calculationTypes = isset($_POST['calculation_type'])
		? $_POST['calculation_type']
		: array();

	$calculationValues = isset($_POST['calculation_value'])
		? $_POST['calculation_value']
		: array();

	$monthlyCaps = isset($_POST['monthly_cap'])
		? $_POST['monthly_cap']
		: array();

	$metroHraPercent = isset($_POST['metro_hra_percent'])
		? $_POST['metro_hra_percent']
		: array();

	$nonMetroHraPercent = isset($_POST['non_metro_hra_percent'])
		? $_POST['non_metro_hra_percent']
		: array();

	$balanceComponents = isset($_POST['is_balance_component'])
		? $_POST['is_balance_component']
		: array();

	$statuses = isset($_POST['status'])
		? $_POST['status']
		: array();

	$remarksList = isset($_POST['remarks'])
		? $_POST['remarks']
		: array();

	$saveError = '';

	$balanceComponentCount = 0;

	foreach ($balanceComponents as $balanceComponent) {

		if ((int)$balanceComponent == 1) {
			$balanceComponentCount++;
		}
	}

	if ($branchCode == '') {

		$saveError = 'Please select a branch first.';

	} elseif (php8_count($componentCodes) == 0) {

		$saveError = 'Salary components are missing.';

	} elseif ($balanceComponentCount != 1) {

		$saveError = 'Exactly one Balance Component is required.';
	}

	if ($saveError == '') {

		$branchCodeSql = mysqli_real_escape_string(
			$conn,
			$branchCode
		);

		$createdBy = isset($_SESSION['user_sno'])
			? (int)$_SESSION['user_sno']
			: 0;

		$saveSuccessCount = 0;

		foreach ($componentCodes as $key => $componentCode) {

			$componentCode = trim($componentCode);

			if ($componentCode == '') {
				continue;
			}

			$componentName = isset($componentNames[$key])
				? trim($componentNames[$key])
				: '';

			$calculationType = isset($calculationTypes[$key])
				? trim($calculationTypes[$key])
				: 'fixed';

			$calculationValue = isset($calculationValues[$key])
				? (float)$calculationValues[$key]
				: 0;

			$monthlyCap = isset($monthlyCaps[$key])
				? (float)$monthlyCaps[$key]
				: 0;

			$metroPercent = isset($metroHraPercent[$key])
				? (float)$metroHraPercent[$key]
				: 0;

			$nonMetroPercent = isset($nonMetroHraPercent[$key])
				? (float)$nonMetroHraPercent[$key]
				: 0;

			$isBalanceComponent = isset($balanceComponents[$key])
				? (int)$balanceComponents[$key]
				: 0;

			$status = isset($statuses[$key])
				? (int)$statuses[$key]
				: 0;

			$remarks = isset($remarksList[$key])
				? trim($remarksList[$key])
				: '';

			$componentCodeSql = mysqli_real_escape_string(
				$conn,
				$componentCode
			);

			$componentNameSql = mysqli_real_escape_string(
				$conn,
				$componentName
			);

			$calculationTypeSql = mysqli_real_escape_string(
				$conn,
				$calculationType
			);

			$remarksSql = mysqli_real_escape_string(
				$conn,
				$remarks
			);

			$displayOrder = $key + 1;

			$qrySave = "
				INSERT INTO payroll_salary_breakup_master SET

					company_id='".$companyId."',
					branch_code='".$branchCodeSql."',
					scope_type='".$scopeType."',

					component_code='".$componentCodeSql."',
					component_name='".$componentNameSql."',

					calculation_type='".$calculationTypeSql."',
					calculation_value='".$calculationValue."',
					monthly_cap='".$monthlyCap."',

					metro_percentage='".$metroPercent."',
non_metro_percentage='".$nonMetroPercent."',

					is_balance_component='".$isBalanceComponent."',
					display_order='".$displayOrder."',
					status='".$status."',

					remarks='".$remarksSql."',
					created_by='".$createdBy."',
					updated_by='".$createdBy."',
					created_at=NOW(),
					updated_at=NOW()

				ON DUPLICATE KEY UPDATE

					component_name='".$componentNameSql."',

					calculation_type='".$calculationTypeSql."',
					calculation_value='".$calculationValue."',
					monthly_cap='".$monthlyCap."',

					metro_percentage='".$metroPercent."',
non_metro_percentage='".$nonMetroPercent."',

					is_balance_component='".$isBalanceComponent."',
					display_order='".$displayOrder."',
					status='".$status."',

					remarks='".$remarksSql."',
					updated_by='".$createdBy."',
					updated_at=NOW()
			";

			if (!mysqli_query($conn, $qrySave)) {

				$saveError = mysqli_error($conn);

				break;
			}

			$saveSuccessCount++;
		}
	}

	if ($saveError == '') {

		$successMessage = $saveSuccessCount
			.' salary component(s) saved successfully for '
			.$branchCode.'.';

	} else {

		$errorMessage = $saveError;
	}
}


if ($val == 1) {

    include_once('head.php');
    include_once('header.php');
    include_once('sidebar.php');

?>

<div class="content-wrapper">

    <section class="content-header" style="margin-top:50px;">
        <h1>
          Salary Structure Configuration 
            
        </h1>
    </section>

    <section class="content">

        <div class="portlet box yellow">

            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-calculator"></i>
                    Salary Structure Configuration
                </div>
            </div>

            <div class="portlet-body">
			
			
			
<?php if (isset($successMessage)) { ?>

	<div class="alert alert-success">
		<i class="fa fa-check-circle"></i>
		<?php echo htmlspecialchars($successMessage); ?>
	</div>

<?php } ?>

<?php if (isset($errorMessage)) { ?>

	<div class="alert alert-danger">
		<i class="fa fa-times-circle"></i>
		<?php echo htmlspecialchars($errorMessage); ?>
	</div>

<?php } ?>

<form method="post" action="">
<div class="row" style="margin-bottom:15px;">





<div class="col-md-4">

	<div class="form-group">

		<label class="control-label">
			Apply Salary Structure For Branch
		</label>

		<select
			class="form-control"
			name="branch_code"
			id="branch_code"
			onchange="loadSalaryStructure(this.value)"
			required
		>

			<option value="" selected disabled>
				-- Select Branch --
			</option>

			<?php

			$qryBranch = "
				SELECT branch_code,name
				FROM branch_master
				WHERE company_id='".(int)$_SESSION['company_id']."'
				AND branch_code IS NOT NULL
				AND branch_code != ''
				ORDER BY branch_code ASC
			";

			$rsBranch = mysqli_query($conn, $qryBranch);

		 while ($rowBranch = mysqli_fetch_assoc($rsBranch)) { ?>

    <option
        value="<?php echo htmlspecialchars($rowBranch['branch_code']); ?>"
        <?php
        if ($rowBranch['branch_code'] === 'HO-001') {
            echo 'selected';
        }
        ?>
    >
        <?php
        echo htmlspecialchars(
            $rowBranch['name']
            .' ('
            .$rowBranch['branch_code']
            .')'
        );
        ?>
    </option>

<?php } ?>

		</select>
		
		<div id="salary_structure_message"></div>

		<input
			type="hidden"
			name="scope_type"
			value="branch"
		>

	</div>

</div>




</div>


                <div class="table-responsive">

                    <table class="table table-bordered table-striped table-hover">

					<thead>
					<tr>
					<th>S.No.</th>
					<th>Component Code</th>
					<th>Component Name</th>
					<th>Calculation Type</th>
					<th>Value<br>% or ₹</th>
					<th>Monthly Cap<br>₹ / 0 = No Cap</th>
					
					<th>Balance Component</th>
					<th>Status</th>
					<th>Remarks</th>
					</tr>
					</thead>

					<tbody>

			<tr data-component-code="basic_salary">
			<td>1</td>

			<td><input type="text" class="form-control" name="component_code[]" value="basic_salary" readonly></td>

			<td>
	<input
		type="text"
		class="form-control"
		name="component_name[]"
		value="Basic Salary"
		readonly
	>
</td>

			<td>
	<select class="form-control" name="calculation_type[]">

		<option
			value="basic_vda_percentage_gross"
			selected
		>
			Basic + VDA % of Gross Salary
		</option>

		<option value="fixed">
			Fixed Basic Amount
		</option>

	</select>
</td>

			<td><input type="number" min="0" step="0.01" class="form-control" name="calculation_value[]" value="50"></td>

			<td><input type="number" min="0" step="0.01" class="form-control" name="monthly_cap[]" value="0"></td>

		

			<td>
	<input type="text" class="form-control" value="No" readonly>
	<input type="hidden" name="is_balance_component[]" value="0">
</td>

			<td><select class="form-control" name="status[]">
				<option value="1" selected>Active</option>
				<option value="0">Inactive</option>
				</select>
			</td>

			<td>
	<input
		type="text"
		class="form-control"
		name="remarks[]"
		value="When percentage is selected, this value means Basic + VDA combined percentage of Gross Salary."
		readonly
	>
</td>
			</tr>


			<tr data-component-code="vda">
			<td>2</td>

			<td><input type="text" class="form-control" name="component_code[]" value="vda" readonly></td>

			<td><input type="text" class="form-control" name="component_name[]" value="Variable Dearness Allowance (VDA)" readonly></td>

			<td><select class="form-control" name="calculation_type[]">
	<option value="minimum_wage_vda" selected>Minimum Wage VDA</option>
	<option value="fixed">Fixed Amount</option>
	</select>
</td>

			<td><input type="number" min="0" step="0.01" class="form-control" name="calculation_value[]" value="0"></td>

			<td><input type="number" min="0" step="0.01" class="form-control" name="monthly_cap[]" value="0"></td>

			

			<td>
	<input type="text" class="form-control" value="No" readonly>
	<input type="hidden" name="is_balance_component[]" value="0">
</td>

			<td><select class="form-control" name="status[]">
				<option value="1">Active</option>
				<option value="0" selected>Inactive</option>
				</select>
			</td>

			<td><input type="text" class="form-control" name="remarks[]" value="Enter applicable VDA amount as per minimum wage"></td>
			</tr>


			<tr data-component-code="hra">

	<td>3</td>

	<td>
		<input
			type="text"
			class="form-control"
			name="component_code[]"
			value="hra"
			readonly
		>
	</td>

	<td>
		<input
			type="text"
			class="form-control"
			name="component_name[]"
			value="House Rent Allowance (HRA)"
			readonly
		>
	</td>

	<td>
		<input
			type="text"
			class="form-control"
			value="Automatic HRA by Branch City"
			title="HRA is calculated automatically. Manual percentage is not required."
			readonly
		>

		<input
			type="hidden"
			name="calculation_type[]"
			value="hra_city"
		>
	</td>

	<td>
		<input
			type="text"
			class="form-control"
			value="Metro: 50% | Non-Metro: 40%"
			title="Branch Master decides whether the branch is Metro or Non-Metro."
			readonly
		>

		<input
			type="hidden"
			name="calculation_value[]"
			value="0"
		>
	</td>

	<td>
		<input
			type="text"
			class="form-control"
			value="No Monthly Cap"
			title="HRA amount does not have a monthly maximum limit in this configuration."
			readonly
		>

		<input
			type="hidden"
			name="monthly_cap[]"
			value="0"
		>
	</td>

	<td>
		<input
			type="text"
			class="form-control"
			value="No"
			readonly
		>

		<input
			type="hidden"
			name="is_balance_component[]"
			value="0"
		>
	</td>

	<td>
		<select class="form-control" name="status[]">
			<option value="1" selected>Active</option>
			<option value="0">Inactive</option>
		</select>
	</td>

	<td>
		<input
			type="text"
			class="form-control"
			name="remarks[]"
			value="Step 1: Branch Master selects Metro or Non-Metro. Step 2: Metro uses 50% and Non-Metro uses 40%. Step 3: HR Settings decides whether HRA is based on Basic only or Basic + VDA."
			readonly
		>
	</td>

</tr>
	

			<tr data-component-code="transport_allowance">
			<td>4</td>

			<td><input type="text" class="form-control" name="component_code[]" value="transport_allowance" readonly></td>

			<td><input type="text" class="form-control" name="component_name[]" value="Transport Allowance" readonly></td>

			<td><select class="form-control" name="calculation_type[]">
	<option value="percentage_gross" selected>% of Gross Salary</option>
	<option value="fixed">Fixed Amount</option>
	</select>
</td>

			<td><input type="number" min="0" step="0.01" class="form-control" name="calculation_value[]" value="4"></td>

			<td><input type="number" min="0" step="0.01" class="form-control" name="monthly_cap[]" value="1600"></td>

			

			<td>
	<input type="text" class="form-control" value="No" readonly>
	<input type="hidden" name="is_balance_component[]" value="0">
</td>

			<td><select class="form-control" name="status[]">
				<option value="1" selected>Active</option>
				<option value="0">Inactive</option>
				</select>
			</td>

			<td><input type="text" class="form-control" name="remarks[]" value="4% of gross salary, maximum ₹1,600"></td>
			</tr>


			<tr data-component-code="medical_allowance">
			<td>5</td>

			<td><input type="text" class="form-control" name="component_code[]" value="medical_allowance" readonly></td>

			<td><input type="text" class="form-control" name="component_name[]" value="Medical Allowance" readonly></td>

			<td><select class="form-control" name="calculation_type[]">
	<option value="percentage_gross" selected>% of Gross Salary</option>
	<option value="fixed">Fixed Amount</option>
	</select>
</td>

			<td><input type="number" min="0" step="0.01" class="form-control" name="calculation_value[]" value="3"></td>

			<td><input type="number" min="0" step="0.01" class="form-control" name="monthly_cap[]" value="1250"></td>

			

			<td>
	<input type="text" class="form-control" value="No" readonly>
	<input type="hidden" name="is_balance_component[]" value="0">
</td>

			<td><select class="form-control" name="status[]">
				<option value="1" selected>Active</option>
				<option value="0">Inactive</option>
				</select>
			</td>

			<td><input type="text" class="form-control" name="remarks[]" value="3% of gross salary, maximum ₹1,250"></td>
			</tr>


			<tr data-component-code="education_allowance">
			<td>6</td>

			<td><input type="text" class="form-control" name="component_code[]" value="education_allowance" readonly></td>

			<td><input type="text" class="form-control" name="component_name[]" value="Education Allowance" readonly></td>

			<td><select class="form-control" name="calculation_type[]">
	<option value="percentage_gross" selected>% of Gross Salary</option>
	<option value="fixed">Fixed Amount</option>
	</select>
</td>

			<td><input type="number" min="0" step="0.01" class="form-control" name="calculation_value[]" value="2"></td>

			<td><input type="number" min="0" step="0.01" class="form-control" name="monthly_cap[]" value="200"></td>

			

		<td>
	<input type="text" class="form-control" value="No" readonly>
	<input type="hidden" name="is_balance_component[]" value="0">
</td>

			<td><select class="form-control" name="status[]">
				<option value="1" selected>Active</option>
				<option value="0">Inactive</option>
				</select>
			</td>

			<td><input type="text" class="form-control" name="remarks[]" value="2% of gross salary, maximum ₹200"></td>
			</tr>


			<tr data-component-code="compensatory_allowance">
			<td>7</td>

			<td><input type="text" class="form-control" name="component_code[]" value="compensatory_allowance" readonly></td>

			<td><input type="text" class="form-control" name="component_name[]" value="Compensatory Allowance" readonly></td>

			<td><select class="form-control" name="calculation_type[]">
	<option value="percentage_gross" selected>% of Gross Salary</option>
	<option value="fixed">Fixed Amount</option>
	</select>
</td>

			<td><input type="number" min="0" step="0.01" class="form-control" name="calculation_value[]" value="0"></td>

			<td><input type="number" min="0" step="0.01" class="form-control" name="monthly_cap[]" value="0"></td>

			

			<td>
	<input type="text" class="form-control" value="No" readonly>
	<input type="hidden" name="is_balance_component[]" value="0">
</td>

			<td><select class="form-control" name="status[]">
				<option value="1">Active</option>
				<option value="0" selected>Inactive</option>
				</select>
			</td>

			<td><input type="text" class="form-control" name="remarks[]" value="Optional component. Configure percentage of gross salary or fixed amount when applicable."></td>
		</tr>


			<tr data-component-code="mobile_allowance">
			<td>8</td>

			<td><input type="text" class="form-control" name="component_code[]" value="mobile_allowance" readonly></td>

			<td><input type="text" class="form-control" name="component_name[]" value="Mobile Allowance" readonly></td>

			<td><select class="form-control" name="calculation_type[]">
	<option value="percentage_gross" selected>% of Gross Salary</option>
	<option value="fixed">Fixed Amount</option>
	</select>
</td>
			<td><input type="number" min="0" step="0.01" class="form-control" name="calculation_value[]" value="0"></td>

			<td><input type="number" min="0" step="0.01" class="form-control" name="monthly_cap[]" value="0"></td>

			

			<td>
	<input type="text" class="form-control" value="No" readonly>
	<input type="hidden" name="is_balance_component[]" value="0">
</td>

			<td><select class="form-control" name="status[]">
				<option value="1">Active</option>
				<option value="0" selected>Inactive</option>
				</select>
			</td>

		<td><input type="text" class="form-control" name="remarks[]" value="Optional component. Configure percentage of gross salary or fixed amount when applicable."></td>
			</tr>


			<tr data-component-code="advance_bonus">
			<td>9</td>

			<td><input type="text" class="form-control" name="component_code[]" value="advance_bonus" readonly></td>

			<td><input type="text" class="form-control" name="component_name[]" value="Advance Bonus" readonly></td>

			<td><select class="form-control" name="calculation_type[]">
	<option value="percentage_gross" selected>% of Gross Salary</option>
	<option value="fixed">Fixed Amount</option>
	</select>
</td>

			<td><input type="number" min="0" step="0.01" class="form-control" name="calculation_value[]" value="0"></td>

			<td><input type="number" min="0" step="0.01" class="form-control" name="monthly_cap[]" value="0"></td>

			

			<td>
	<input type="text" class="form-control" value="No" readonly>
	<input type="hidden" name="is_balance_component[]" value="0">
</td>

			<td><select class="form-control" name="status[]">
				<option value="1">Active</option>
				<option value="0" selected>Inactive</option>
				</select>
			</td>

			<td><input type="text" class="form-control" name="remarks[]" value="Optional component. Configure percentage of gross salary or fixed amount when applicable."></td>
			</tr>


			<tr data-component-code="insurance_allowance">
			<td>10</td>

			<td><input type="text" class="form-control" name="component_code[]" value="insurance_allowance" readonly></td>

			<td><input type="text" class="form-control" name="component_name[]" value="Insurance Allowance" readonly></td>

		<td><select class="form-control" name="calculation_type[]">
	<option value="percentage_gross" selected>% of Gross Salary</option>
	<option value="fixed">Fixed Amount</option>
	</select>
</td>

			<td><input type="number" min="0" step="0.01" class="form-control" name="calculation_value[]" value="0"></td>

			<td><input type="number" min="0" step="0.01" class="form-control" name="monthly_cap[]" value="0"></td>

			

			<td>
	<input type="text" class="form-control" value="No" readonly>
	<input type="hidden" name="is_balance_component[]" value="0">
</td>
			<td><select class="form-control" name="status[]">
				<option value="1">Active</option>
				<option value="0" selected>Inactive</option>
				</select>
			</td>

			<td><input type="text" class="form-control" name="remarks[]" value="Optional component. Configure percentage of gross salary or fixed amount when applicable."></td>
			</tr>


			<tr data-component-code="other_allowance">
			<td>11</td>

			<td><input type="text" class="form-control" name="component_code[]" value="other_allowance" readonly></td>

			<td><input type="text" class="form-control" name="component_name[]" value="Special / Other Allowance" readonly></td>

		<td>
	<input type="text" class="form-control" value="Balance Amount" readonly>
	<input type="hidden" name="calculation_type[]" value="balance">
</td>

			<td><input type="number" min="0" step="0.01" class="form-control" name="calculation_value[]" value="0" readonly></td>

			<td><input type="number" min="0" step="0.01" class="form-control" name="monthly_cap[]" value="0" readonly></td>

			

			<td>
	<input type="text" class="form-control" value="Yes" readonly>
	<input type="hidden" name="is_balance_component[]" value="1">
</td>

			<td><select class="form-control" name="status[]">
				<option value="1" selected>Active</option>
				<option value="0">Inactive</option>
				</select>
			</td>

			<td><input type="text" class="form-control" name="remarks[]" value="System assigns the remaining gross amount automatically" readonly></td>
			</tr>

			</tbody>

			</table>
			
			<div class="row" style="margin-top:20px;">

	<div class="col-md-12 text-left">

		<button
			type="submit"
			name="save_salary_structure"
			class="btn btn-success"
		>
			<i class="fa fa-save"></i>
			Save / Update Salary Structure
		</button>

	</div>

</div>
</form>
											</div>
											</div>
											</div>
											</section>
											</div>

<?php
    include_once('footer.php');
}
?>

<script>

function loadSalaryStructure(branchCode)
{
	if (branchCode == '') {
		return;
	}

	$.ajax({
		url: 'get_salary_structure_branch.php',
		type: 'POST',
		dataType: 'json',
		data: {
			branch_code: branchCode
		},
		beforeSend: function()
		{
			$('#salary_structure_message').html(
				'<div class="alert alert-info">' +
				'<i class="fa fa-spinner fa-spin"></i> Loading salary structure...' +
				'</div>'
			);
		},
		success: function(response)
		{
			if (response.success == true) {

				$('tr[data-component-code]').each(function()
{
	var row = $(this);

	row.find('[name="calculation_value[]"]').val('');
	row.find('[name="monthly_cap[]"]').val('');
	row.find('[name="metro_hra_percent[]"]').val('0');
	row.find('[name="non_metro_hra_percent[]"]').val('0');
	row.find('[name="remarks[]"]').val('');
});

$.each(response.rows, function(index, item)
{
	var row = $(
		'tr[data-component-code="' +
		item.component_code +
		'"]'
	);

	if (row.length == 0) {
		return;
	}

	row.find('[name="calculation_type[]"]')
		.val(item.calculation_type);

	row.find('[name="calculation_value[]"]')
		.val(item.calculation_value);

	row.find('[name="monthly_cap[]"]')
		.val(item.monthly_cap);

	row.find('[name="metro_hra_percent[]"]')
		.val(item.metro_percentage);

	row.find('[name="non_metro_hra_percent[]"]')
		.val(item.non_metro_percentage);

	row.find('[name="is_balance_component[]"]')
		.val(item.is_balance_component);

	row.find('[name="status[]"]')
		.val(item.status);

	row.find('[name="remarks[]"]')
		.val(item.remarks);
});

				$('#salary_structure_message').html(
					'<div class="alert alert-success">' +
					'<i class="fa fa-check-circle"></i> ' +
					response.message +
					'</div>'
				);

			} else {

				$('#salary_structure_message').html(
					'<div class="alert alert-warning">' +
					'<i class="fa fa-warning"></i> ' +
					response.message +
					'</div>'
				);
			}
		},
		error: function()
		{
			$('#salary_structure_message').html(
				'<div class="alert alert-danger">' +
				'<i class="fa fa-times-circle"></i> Unable to load salary structure.' +
				'</div>'
			);
		}
	});
}

</script>


<script>
document.addEventListener('DOMContentLoaded', function () {

    var branchSelect = document.getElementById('branch_code');

    if (
        branchSelect
        && branchSelect.value !== ''
    ) {
        loadSalaryStructure(branchSelect.value);
    }

});
</script>