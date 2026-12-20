<?php


// ini_set('display_errors', '1');
	// ini_set('display_startup_errors', '1');
	// error_reporting(E_ALL); 
	
include_once("chklogin.php");

if ($val != 1) {
    die("Unauthorized access");
}
/*
|--------------------------------------------------------------------------
| Helper Functions
|--------------------------------------------------------------------------
*/


include_once("chklogin.php");

if ($val != 1) {
    die("Unauthorized access.");
}

date_default_timezone_set("Asia/Kolkata");

/*
|--------------------------------------------------------------------------
| Helper Functions
|--------------------------------------------------------------------------
*/

function salaryNumber($value)
{
    $maximum = 9999999999.99;

    if (
        $value === null
        || trim((string) $value) === ""
        || !is_numeric($value)
    ) {
        return 0.00;
    }

    $value = (float) $value;

    if (
        !is_finite($value)
        || $value < 0
        || $value > $maximum
    ) {
        return 0.00;
    }

    return round($value, 2);
}


function salaryPercentageNumber($value)
{
    $maximum = 100;

    if (
        $value === null
        || trim((string) $value) === ""
        || !is_numeric($value)
    ) {
        return 0.000000;
    }

    $value = (float) $value;

    if (
        !is_finite($value)
        || $value < 0
        || $value > $maximum
    ) {
        return 0.000000;
    }

    return round($value, 6);
}

function salaryDateValid($date)
{
    if (
        !preg_match(
            '/^\d{4}-\d{2}-\d{2}$/',
            $date
        )
    ) {
        return false;
    }

    $parts = explode("-", $date);

    return checkdate(
        (int) $parts[1],
        (int) $parts[2],
        (int) $parts[0]
    );
}

function salaryAmountDisplay($amount)
{
    return number_format(
        (float) $amount,
        2
    );
}

function salaryHtml($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        "UTF-8"
    );
}

/*
|--------------------------------------------------------------------------
| Company And Employee
|--------------------------------------------------------------------------
*/

$company_id = isset($_SESSION["company_id"])
    ? (int) $_SESSION["company_id"]
    : 0;
	
$company = isset($_SESSION["company"])
    ? $_SESSION["company"]
    : '';

$emp_sno = isset($_GET["id"])
    ? (int) $_GET["id"]
    : 0;

if ($company_id <= 0 || $emp_sno <= 0) {
    die("Invalid employee or company.");
}

/*
|--------------------------------------------------------------------------
| Logged-In User
|--------------------------------------------------------------------------
*/

$created_by = 0;

if (!empty($_SESSION["user_sno"])) {
    $created_by = (int) $_SESSION["user_sno"];
} elseif (!empty($_SESSION["userid"])) {
    $created_by = (int) $_SESSION["userid"];
} elseif (!empty($_SESSION["sno"])) {
    $created_by = (int) $_SESSION["sno"];
}


$revision_approved_by_sql = (
    $created_by > 0
)
    ? "'" . $created_by . "'"
    : "NULL";
/*
|--------------------------------------------------------------------------
| Employee Data
|--------------------------------------------------------------------------
*/

$employee_query = "
    SELECT
        sno,
        eid,
        name,
        b_salary,
		vda,
        hra,
        ea,
        ta,
        emp_tBouns,
        emp_tCompensatory,
        emp_tVehicle_maintenance1,
        emp_tVehicle_maintenance2,
        emp_tVehicle_maintenance,
        mobile_allownce,
        total_sal,
		location,
		skill_category,
        join_date
    FROM employee
    WHERE sno = '$emp_sno'
      AND company = '$company'
    LIMIT 1
";

$employee_result = mysqli_query(
    $conn,
    $employee_query
) or die(mysqli_error($conn));

$employee = mysqli_fetch_assoc(
    $employee_result
);

if (!$employee) {
    die("Employee not found.");
}


/*
|--------------------------------------------------------------------------
| Employee Branch Code and Skill Category
|--------------------------------------------------------------------------
*/

$employeeBranchCode = '';
$employeeSkillCategory = isset($employee['skill_category'])
    ? trim($employee['skill_category'])
    : '';

if ((int)$employee['location'] > 0) {

    $branchSql = "
        SELECT branch_code
        FROM branch_master
        WHERE id='".(int)$employee['location']."'
        AND company_id='".$company_id."'
        LIMIT 1
    ";

    $branchResult = mysqli_query($conn, $branchSql);

    if ($branchResult && mysqli_num_rows($branchResult) > 0) {

        $branchData = mysqli_fetch_assoc($branchResult);

        $employeeBranchCode = isset($branchData['branch_code'])
            ? trim($branchData['branch_code'])
            : '';
    }
}

/*
|--------------------------------------------------------------------------
| HR Settings
|--------------------------------------------------------------------------
|
| 0 = Percentage
| 1 = Fixed Amount
|
| Missing, NULL, blank or invalid setting = Fixed Amount
|--------------------------------------------------------------------------
*/
$salary_structure_mode = 'manual';
$is_auto_gross_structure = false;
$hra_type = 1;
$edu_all_type = 1;

$setting_query = "
    SELECT
        hra_type,
        edu_all_type,
        salary_structure_mode,
		hra_includes
    FROM hr_setting
    WHERE company_id = '$company_id'
    LIMIT 1
";

$setting_result = mysqli_query(
    $conn,
    $setting_query
) or die(mysqli_error($conn));

$setting = mysqli_fetch_assoc(
    $setting_result
);

if ($setting) {
	
	$salary_structure_mode = (
    isset($setting['salary_structure_mode'])
    && $setting['salary_structure_mode'] == 'auto_gross'
)
    ? 'auto_gross'
    : 'manual';

	$is_auto_gross_structure = (
		$salary_structure_mode == 'auto_gross'
	);

    $hra_type = (
        isset($setting["hra_type"])
        && trim(
            (string) $setting["hra_type"]
        ) === "0"
    ) ? 0 : 1;

    $edu_all_type = (
        isset($setting["edu_all_type"])
        && trim(
            (string) $setting["edu_all_type"]
        ) === "0"
    ) ? 0 : 1;
	
	$hra_includes = (
    isset($setting["hra_includes"])
    && trim(
        (string) $setting["hra_includes"]
    ) === "1"
) ? 1 : 0;
	
	
}

/*
|--------------------------------------------------------------------------
| Current Active Salary History
|--------------------------------------------------------------------------
*/

$current_history_query = "
    SELECT *
    FROM employee_salary_history
    WHERE company = '$company'
      AND emp_sno = '$emp_sno'
      AND status = 1 AND approval_status = 'approved'
    ORDER BY effective_from DESC, sno DESC
    LIMIT 1
";

$current_history_result = mysqli_query(
    $conn,
    $current_history_query
) or die(mysqli_error($conn));

$current_history = mysqli_fetch_assoc(
    $current_history_result
);

if (!$current_history) {
    die(
        "Current salary history was not found for this employee."
    );
}

/*
|--------------------------------------------------------------------------
| Current Salary Values From Active Salary History
|--------------------------------------------------------------------------
| History is the source of truth.
| It safely converts old Flat / Percentage values for current HR setting.
|--------------------------------------------------------------------------
*/

$current_basic = salaryNumber(
	$current_history['basic_salary']
);

$current_vda = salaryNumber(
	isset($current_history['vda'])
		? $current_history['vda']
		: 0
);

$current_hra_history_type = (
	isset($current_history['hra_type'])
	&& (int)$current_history['hra_type'] === 0
) ? 0 : 1;

$current_hra_history_value = salaryNumber(
	isset($current_history['hra_value'])
		? $current_history['hra_value']
		: 0
);

$current_hra_amount = salaryNumber(
	isset($current_history['hra_amount'])
		? $current_history['hra_amount']
		: 0
);

/*
| Old incomplete history fallback.
*/
if (
	$current_hra_amount <= 0
	&& $current_hra_history_value > 0
) {
	$current_hra_amount = $current_hra_history_type === 0
		? round(
			($current_basic * $current_hra_history_value) / 100,
			6
		)
		: $current_hra_history_value;
}

/*
| Current HR setting decides what should be displayed in revision input.
*/
$current_hra_value = $hra_type === 0
	? (
		$current_basic > 0
			? round(
				($current_hra_amount * 100) / $current_basic,
				6
			)
			: 0
	)
	: $current_hra_amount;


$current_education_history_type = (
	isset($current_history['education_allowance_type'])
	&& (int)$current_history['education_allowance_type'] === 0
) ? 0 : 1;

$current_education_history_value = salaryNumber(
	isset($current_history['education_allowance_value'])
		? $current_history['education_allowance_value']
		: 0
);

$current_education_amount = salaryNumber(
	isset($current_history['education_allowance_amount'])
		? $current_history['education_allowance_amount']
		: 0
);

if (
	$current_education_amount <= 0
	&& $current_education_history_value > 0
) {
	$current_education_amount =
		$current_education_history_type === 0
			? round(
				(
					$current_basic
					* $current_education_history_value
				) / 100,
				6
			)
			: $current_education_history_value;
}

$current_education_value = $edu_all_type === 0
	? (
		$current_basic > 0
			? round(
				(
					$current_education_amount
					* 100
				) / $current_basic,
				6
			)
			: 0
	)
	: $current_education_amount;


$current_transport = salaryNumber(
	$current_history['transport_allowance']
);

$current_medical = salaryNumber(
	$current_history['medical_allowance']
);

$current_compensatory = salaryNumber(
	$current_history['compensatory_allowance']
);

$current_advance_bonus = salaryNumber(
	$current_history['advance_bonus']
);

$current_insurance = salaryNumber(
	$current_history['insurance']
);

$current_other = salaryNumber(
	$current_history['other_allowance']
);

$current_mobile = salaryNumber(
	$current_history['mobile_allowance']
);

$current_gross = salaryNumber(
	$current_history['gross_monthly_salary']
);

$message = "";
$error = "";

/*
|--------------------------------------------------------------------------
| Save Salary Revision
|--------------------------------------------------------------------------
*/

if (isset($_POST["save_salary_revision"])) {
	

    $effective_from = isset(
        $_POST["effective_from"]
    )
        ? trim($_POST["effective_from"])
        : "";

    $revision_type = isset(
        $_POST["revision_type"]
    )
        ? trim($_POST["revision_type"])
        : "increment";

    $revision_reason = isset(
        $_POST["revision_reason"]
    )
        ? trim($_POST["revision_reason"])
        : "";

    $remarks = isset($_POST["remarks"])
        ? trim($_POST["remarks"])
        : "";

    $allowed_revision_types = [
        "increment",
        "decrement",
        "promotion",
        "correction",
        "allowance_change",
        "revised_labour_law"
    ];

    if (
        !in_array(
            $revision_type,
            $allowed_revision_types,
            true
        )
    ) {
        $revision_type = "increment";
    }

    /*
    |--------------------------------------------------------------------------
    | New Salary Values
    |--------------------------------------------------------------------------
    */

    $new_basic = salaryNumber(
        isset($_POST["new_basic_salary"])
            ? $_POST["new_basic_salary"]
            : 0
    );
	
	$new_vda = salaryNumber(
    isset($_POST["new_vda"])
        ? $_POST["new_vda"]
        : 0
);

    $new_hra_value = salaryNumber(
        isset($_POST["new_hra_value"])
            ? $_POST["new_hra_value"]
            : 0
    );

    $new_education_value = salaryNumber(
        isset($_POST["new_education_value"])
            ? $_POST["new_education_value"]
            : 0
    );

    $new_transport = salaryNumber(
        isset($_POST["new_transport_allowance"])
            ? $_POST["new_transport_allowance"]
            : 0
    );

    $new_medical = salaryNumber(
        isset($_POST["new_medical_allowance"])
            ? $_POST["new_medical_allowance"]
            : 0
    );

    $new_compensatory = salaryNumber(
        isset($_POST["new_compensatory_allowance"])
            ? $_POST["new_compensatory_allowance"]
            : 0
    );

    $new_advance_bonus = salaryNumber(
        isset($_POST["new_advance_bonus"])
            ? $_POST["new_advance_bonus"]
            : 0
    );

    $new_insurance = salaryNumber(
        isset($_POST["new_insurance"])
            ? $_POST["new_insurance"]
            : 0
    );

    $new_other = salaryNumber(
        isset($_POST["new_other_allowance"])
            ? $_POST["new_other_allowance"]
            : 0
    );

    $new_mobile = salaryNumber(
        isset($_POST["new_mobile_allowance"])
            ? $_POST["new_mobile_allowance"]
            : 0
    );

    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    if (!salaryDateValid($effective_from)) {

        $error = "Please enter a valid effective date.";

    } elseif (
        $effective_from
        <= $current_history["effective_from"]
    ) {

        $error =
            "Effective date must be after the current salary effective date.";

    } elseif ($new_basic <= 0) {

        $error =
            "Basic salary must be greater than zero.";

    } elseif (
        $hra_type === 0
        && $new_hra_value > 100
    ) {

        $error =
            "HRA percentage cannot be greater than 100%.";

    } elseif (
        $edu_all_type === 0
        && $new_education_value > 100
    ) {

        $error =
            "Education allowance percentage cannot be greater than 100%.";
    }

    /*
    |--------------------------------------------------------------------------
    | Calculate HRA And Education
    |--------------------------------------------------------------------------
    */

    if ($error === "") {

        $maximum_salary_amount =
            9999999999.99;

        if ($hra_type === 0) {

            $calculated_hra =
                (
                    $new_basic
                    * $new_hra_value
                ) / 100;

            if (
                !is_finite($calculated_hra)
                || $calculated_hra < 0
                || $calculated_hra
                    > $maximum_salary_amount
            ) {
                $new_hra_amount = 0.00;
            } else {
                $new_hra_amount = round(
                    $calculated_hra,
                    2
                );
            }

        } else {
            $new_hra_amount =
                $new_hra_value;
        }

        if ($edu_all_type === 0) {

            $calculated_education =
                (
                    $new_basic
                    * $new_education_value
                ) / 100;

            if (
                !is_finite(
                    $calculated_education
                )
                || $calculated_education < 0
                || $calculated_education
                    > $maximum_salary_amount
            ) {
                $new_education_amount = 0.00;
            } else {
                $new_education_amount = round(
                    $calculated_education,
                    2
                );
            }

        } else {
            $new_education_amount =
                $new_education_value;
        }

        /*
        |--------------------------------------------------------------------------
        | Calculate Gross
        |--------------------------------------------------------------------------
        */

        $calculated_gross =
            $new_basic
			 + $new_vda
            + $new_hra_amount
            + $new_education_amount
            + $new_transport
            + $new_medical
            + $new_compensatory
            + $new_advance_bonus
            + $new_insurance
            + $new_other
            + $new_mobile;

        if (
            !is_finite($calculated_gross)
            || $calculated_gross <= 0
            || $calculated_gross
                > $maximum_salary_amount
        ) {

            $error =
                "Calculated monthly gross salary is invalid.";

        } else {

            $new_gross_monthly = round(
                $calculated_gross,
                2
            );

            $calculated_annual =
                $new_gross_monthly * 12;

            if (
                !is_finite($calculated_annual)
                || $calculated_annual
                    > $maximum_salary_amount
            ) {

                $error =
                    "Calculated annual salary is out of range.";

            } else {

                $new_gross_annual = round(
                    $calculated_annual,
                    2
                );
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Save Scheduled Revision
    |--------------------------------------------------------------------------
    */

    if ($error === "") {

        /*
        | Every revision is initially scheduled.
        | Cron will activate it.
        */
		$new_status = 2;

		$transaction_started = false;
 
		try {
			/*
			|--------------------------------------------------------------------------
			| Start Transaction (PHP 5.4 compatible)
			|--------------------------------------------------------------------------
			*/

			if (!mysqli_autocommit($conn, FALSE)) {
				throw new Exception(mysqli_error($conn));
			}

			$transaction_started = true;

			/*
			|--------------------------------------------------------------------------
			| Escape Values Used in Queries
			|--------------------------------------------------------------------------
			*/

			$company_db = mysqli_real_escape_string($conn, $company);
			$emp_sno_db = mysqli_real_escape_string($conn, $emp_sno);
			$company_id_db = mysqli_real_escape_string($conn, $company_id);
			$effective_from_db = mysqli_real_escape_string($conn, $effective_from);
			$created_by_db = mysqli_real_escape_string($conn, $created_by);

			/*
			|--------------------------------------------------------------------------
			| Lock Current Salary
			|--------------------------------------------------------------------------
			*/

			$lock_query = "
				SELECT
					sno,
					effective_from
				FROM employee_salary_history
				WHERE company = '$company_db'
				  AND emp_sno = '$emp_sno_db'
				  AND status = 1
				ORDER BY effective_from DESC, sno DESC
				LIMIT 1
				FOR UPDATE
			";

			$lock_result = mysqli_query($conn, $lock_query);

			if (!$lock_result) {
				throw new Exception(mysqli_error($conn));
			}

			$locked_current = mysqli_fetch_assoc($lock_result);

			if (!$locked_current) {
				throw new Exception("Current salary history record was not found.");
			}

			if ($effective_from <= $locked_current["effective_from"]) {
				throw new Exception(
					"Effective date must be after the current salary effective date."
				);
			}

			/*
			|--------------------------------------------------------------------------
			| Check Existing Scheduled Revision
			|--------------------------------------------------------------------------
			*/

			$duplicate_query = "
				SELECT
					sno,
					effective_from
				FROM employee_salary_history
				WHERE company = '$company_db'
				  AND emp_sno = '$emp_sno_db'
				  AND (
						effective_from = '$effective_from_db'
						OR status = 2
				  )
				LIMIT 1
				FOR UPDATE
			";

			$duplicate_result = mysqli_query($conn, $duplicate_query);

			if (!$duplicate_result) {
				throw new Exception(mysqli_error($conn));
			}

			if (mysqli_num_rows($duplicate_result) > 0) {
				throw new Exception(
					"A salary revision already exists on this date or a scheduled revision is pending."
				);
			}

			/*
			|--------------------------------------------------------------------------
			| Set Current Salary Effective-To
			|--------------------------------------------------------------------------
			|
			| Current salary status remains 1.
			| Cron will change the status when the effective date arrives.
			|--------------------------------------------------------------------------
			*/

			$old_effective_to = date(
				"Y-m-d",
				strtotime($effective_from . " -1 day")
			);

			$old_effective_to_db = mysqli_real_escape_string(
				$conn,
				$old_effective_to
			);

			$update_current_period_query = "
				UPDATE employee_salary_history
				SET
					effective_to = '$old_effective_to_db',
					updated_by = '$created_by_db',
					updated_at = NOW()
				WHERE sno = '" . (int)$locked_current["sno"] . "'
				  AND status = 1
				LIMIT 1
			";

			if (!mysqli_query($conn, $update_current_period_query)) {
				throw new Exception(mysqli_error($conn));
			}

			/*
			|--------------------------------------------------------------------------
			| Escape Text Values for Insert
			|--------------------------------------------------------------------------
			*/

			$revision_type_db = mysqli_real_escape_string(
				$conn,
				$revision_type
			);

			$revision_reason_db = mysqli_real_escape_string(
				$conn,
				$revision_reason
			);

			$remarks_db = mysqli_real_escape_string(
				$conn,
				$remarks
			);

			$employee_code_db = mysqli_real_escape_string(
				$conn,
				$employee["eid"]
			);

			$hra_type_db = mysqli_real_escape_string(
				$conn,
				$hra_type
			);

			$hra_includes_db = mysqli_real_escape_string(
				$conn,
				$hra_includes
			);

			$edu_all_type_db = mysqli_real_escape_string(
				$conn,
				$edu_all_type
			);

			/*
			|--------------------------------------------------------------------------
			| Insert Scheduled History
			|--------------------------------------------------------------------------
			*/

			$insert_history_query = "
				INSERT INTO employee_salary_history
				(
					company_id,
					company,
					emp_sno,
					employee_code,

					effective_from,
					effective_to,

					basic_salary,
					vda,
					hra_type,
					hra_value,
					hra_amount,
					hra_includes,

					education_allowance_type,
					education_allowance_value,
					education_allowance_amount,

					transport_allowance,
					medical_allowance,
					compensatory_allowance,
					advance_bonus,
					insurance,
					other_allowance,
					mobile_allowance,

					gross_monthly_salary,
					gross_annual_salary,

					revision_type,
					revision_reason,
					remarks,

					status,
					approval_status,
					approved_by,
					approved_at,
					created_by,
					updated_by,
					created_at,
					updated_at
				)
				VALUES
				(
					'$company_id_db',
					'$company_db',
					'$emp_sno_db',
					'$employee_code_db',

					'$effective_from_db',
					NULL,

					'$new_basic',
					'$new_vda',
					'$hra_type_db',
					'$new_hra_value',
					'$new_hra_amount',
					'$hra_includes_db',

					'$edu_all_type_db',
					'$new_education_value',
					'$new_education_amount',

					'$new_transport',
					'$new_medical',
					'$new_compensatory',
					'$new_advance_bonus',
					'$new_insurance',
					'$new_other',
					'$new_mobile',

					'$new_gross_monthly',
					'$new_gross_annual',

					'$revision_type_db',
					'$revision_reason_db',
					'$remarks_db',

					'$new_status',
					'approved',
					$revision_approved_by_sql,
					NOW(),
					'$created_by_db',
					'$created_by_db',
					NOW(),
					NOW()
				)
			";

			if (!mysqli_query($conn, $insert_history_query)) {
				throw new Exception(mysqli_error($conn));
			}

			/*
			|--------------------------------------------------------------------------
			| Commit Transaction
			|--------------------------------------------------------------------------
			*/

			if (!mysqli_commit($conn)) {
				throw new Exception(mysqli_error($conn));
			}

			$transaction_started = false;

			// mysqli_commit() does not turn autocommit back on.
			mysqli_autocommit($conn, TRUE);

			$_SESSION["salary_success"] =
				"Salary revision scheduled successfully for "
				. date("d M Y", strtotime($effective_from))
				. ". It will be activated automatically on the effective date.";

			header("Location: salary_revision.php?id=" . urlencode($emp_sno));
			exit;

		} catch (Exception $exception) {
			if ($transaction_started) {
				mysqli_rollback($conn);
			}

			// Restore autocommit for later queries using this connection.
			mysqli_autocommit($conn, TRUE);

			$error = $exception->getMessage();
		}
    }
}

/*
|--------------------------------------------------------------------------
| Success Message
|--------------------------------------------------------------------------
*/

if (!empty($_SESSION["salary_success"])) {

    $message =
        $_SESSION["salary_success"];

    unset($_SESSION["salary_success"]);
}

/*
|--------------------------------------------------------------------------
| Reload Salary History
|--------------------------------------------------------------------------
*/

$history_query = "
    SELECT *
    FROM employee_salary_history
    WHERE company = '$company'
      AND emp_sno = '$emp_sno'
    ORDER BY effective_from DESC, sno DESC
";

$history_result = mysqli_query(
    $conn,
    $history_query
) or die(mysqli_error($conn));

?>

<?php
include_once "head.php";
include_once "header.php";
include_once "sidebar.php";
?>

    <style>
      

        .salary-page {
            padding: 20px;
            width: auto;
            margin: 0;
            box-sizing: border-box;
        }

        .salary-page .row {
            margin-left: -15px;
            margin-right: -15px;
        }

        .salary-page .form-control {
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
        }

        .salary-heading {
            margin-top: 0;
            margin-bottom: 20px;
        }

        .salary-summary {
            background: #ffffff;
            border: 1px solid #dddddd;
            border-left: 4px solid #c9a33f;
            padding: 15px;
            margin-bottom: 20px;
        }

        .salary-summary-value {
            font-size: 20px;
            font-weight: bold;
            margin-top: 5px;
        }

        .salary-panel {
            background: #ffffff;
            border: 1px solid #dddddd;
            margin-bottom: 20px;
        }

        .salary-panel-heading {
            color: #ffffff;
            background: #c9a33f;
            padding: 12px 15px;
            font-size: 17px;
        }

        .salary-panel-body {
            padding: 20px;
        }

        .salary-total-box {
            background: #f7f7f7;
            border: 1px solid #dddddd;
            padding: 15px;
            min-height: 90px;
        }

        .salary-total-value {
            font-size: 22px;
            font-weight: bold;
            margin-top: 7px;
        }

        .salary-increase {
            color: #23923d;
        }

        .salary-decrease {
            color: #d9534f;
        }

        .required {
            color: red;
        }

        .table > thead > tr > th {
            background: #eeeeee;
            white-space: nowrap;
        }

        .label-scheduled {
            background: #f0ad4e;
        }

        .input-help {
            color: #777777;
            font-size: 12px;
            margin-top: 4px;
        }

        @media (max-width: 991px) {
            .salary-page {
                padding: 15px;
            }

            .salary-panel-body {
                padding: 15px;
            }

            .salary-summary [class*="col-"] {
                margin-bottom: 15px;
            }
        }
    </style>
    <div style="min-height: 903px;" class="content-wrapper">
	 <div class="container-fluid"  style="margin-top:50px;">
<div class="page-container">

    

    <div class="page-content-wrapper">

        <div class="page-content">

<div class="container-fluid salary-page">

    <div class="row">

        <div class="col-md-12">

            <a
                href="edit_permanent.php?id=<?php
                    echo $emp_sno;
                ?>"
                class="btn btn-default"
                style="margin-bottom: 15px;"
            >
                <i class="fa fa-arrow-left"></i>
                Back to Employee
            </a>

            <h3 class="salary-heading">
                Salary Revision:
                <?php echo salaryHtml($employee["name"]); ?>

                <small>
                    (<?php echo salaryHtml($employee["eid"]); ?>)
                </small>
            </h3>

            <?php if ($message !== "") { ?>

                <div class="alert alert-success">
                    <?php echo salaryHtml($message); ?>
                </div>

            <?php } ?>

            <?php if ($error !== "") { ?>

                <div class="alert alert-danger">
                    <?php echo salaryHtml($error); ?>
                </div>

            <?php } ?>

        </div>

    </div>

    <div class="row salary-summary">

        <div class="col-md-3 col-sm-6">
            <div>Current Basic Salary</div>

            <div class="salary-summary-value">
                ₹<?php
                echo salaryAmountDisplay($current_basic);
                ?>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div>Current Monthly Gross</div>

            <div class="salary-summary-value">
                ₹<?php
                echo salaryAmountDisplay($current_gross);
                ?>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div>Current Annual Gross</div>

            <div class="salary-summary-value">
                ₹<?php
                echo salaryAmountDisplay(
                    $current_gross * 12
                );
                ?>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div>Current Salary Effective From</div>

            <div class="salary-summary-value">

                <?php
                if (
                    $current_history
                    && !empty(
                        $current_history["effective_from"]
                    )
                ) {
                    echo date(
                        "d M Y",
                        strtotime(
                            $current_history[
                                "effective_from"
                            ]
                        )
                    );
                } else {
                    echo "-";
                }
                ?>

            </div>
        </div>

    </div>

	<div class="row salary-summary">
    <form method="post" id="salaryRevisionForm">

        <div class="salary-panel">

            <div class="salary-panel-heading">
                <i class="fa fa-calendar"></i>
                Revision Details
            </div>

            <div class="salary-panel-body">

                <div class="row">
				

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>
                                Effective From
                                <span class="required">*</span>
                            </label>

                            <input
                                type="date"
                                name="effective_from"
                                id="effective_from"
                                class="form-control"
                                min="<?php
                                    echo $current_history
                                        ? date(
                                            "Y-m-d",
                                            strtotime(
                                                $current_history[
                                                    "effective_from"
                                                ] . " +1 day"
                                            )
                                        )
                                        : date("Y-m-d");
                                ?>"
                                value="<?php
                                    echo isset(
                                        $_POST["effective_from"]
                                    )
                                        ? salaryHtml(
                                            $_POST[
                                                "effective_from"
                                            ]
                                        )
                                        : date("Y-m-d");
                                ?>"
                                required
                            >

                         <div class="input-help">
    The new salary will be effective from this date.
</div>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>
                                Revision Type
                                <span class="required">*</span>
                            </label>

                            <select
                                name="revision_type"
                                class="form-control"
                                required
                            >
                                <option value="increment">
                                    Increment
                                </option>

                                <option value="decrement">
                                    Salary Decrement
                                </option>

                                <option value="promotion">
                                    Promotion
                                </option>

                                <option value="correction">
                                    Salary Correction
                                </option>

                                <option value="allowance_change">
                                    Allowance Change
                                </option>
								
								 <option value="revised_labour_law">
                                    Revised Labour Law
                                </option>
                            </select>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>Revision Reason</label>

                            <input
                                type="text"
                                name="revision_reason"
                                class="form-control"
                                maxlength="255"
                                value="<?php
                                    echo isset(
                                        $_POST["revision_reason"]
                                    )
                                        ? salaryHtml(
                                            $_POST[
                                                "revision_reason"
                                            ]
                                        )
                                        : "";
                                ?>"
                                placeholder="Example: Annual increment"
                            >

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>Remarks</label>

                            <textarea
                                name="remarks"
                                class="form-control"
                                rows="2"
                                placeholder="Optional remarks"
                            ><?php
                                echo isset($_POST["remarks"])
                                    ? salaryHtml(
                                        $_POST["remarks"]
                                    )
                                    : "";
                            ?></textarea>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="salary-panel">

            <div class="salary-panel-heading">
                <i class="fa fa-money"></i>
                New Salary Structure
            </div>

            <div class="salary-panel-body">

                <div class="row">
				
				
				<?php if ($is_auto_gross_structure) { ?>

	<div
		class="alert alert-info"
		style="margin-bottom:15px;"
	>
		<strong>Auto Gross Salary Breakup is enabled.</strong>
		Branch: <strong><?php echo salaryHtml($employeeBranchCode); ?></strong>
		&nbsp; | &nbsp;
		Skill Category:
		<strong><?php echo salaryHtml($employeeSkillCategory); ?></strong>
		<br>
		<small>
			Enter the revised monthly gross salary. Salary components will be
			calculated automatically from Branch Salary Structure and Minimum Wage settings.
		</small>
	</div>

	<div class="row">

		<div class="col-md-3">

			<div class="form-group">

				<label>
					New Monthly Gross Salary
					<span class="required">*</span>
				</label>

				<input
					type="number"
					step="0.01"
					min="0.01"
					name="auto_revision_gross_salary"
					id="auto_revision_gross_salary"
					class="form-control"
					value="<?php echo salaryHtml($current_gross); ?>"
					required
				>

				<div class="input-help">
					Annual Gross:
					₹<span id="auto_revision_annual_gross">
						<?php
						echo salaryAmountDisplay(
							$current_gross * 12
						);
						?>
					</span>
				</div>
				
				



				<div
					id="auto_revision_salary_message"
					style="margin-top:6px;"
				></div>

			</div>

		</div>
		
		<div class = "col-md-3" style="margin-top:16px;">
		<button
    type="button"
    id="recalculate_current_gross_button"
    class="btn btn-info btn-sm"
    style="margin-top:10px;"
>
    <i class="fa fa-refresh"></i>
    Recalculate Current Gross Using Updated Structure
</button>
</div>
		

	</div>

<?php } ?>

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>
                                Basic Salary
                                <span class="required">*</span>
                            </label>

                            <input
                                type="number"
                                step="0.01"
                                min="0.01"
                                name="new_basic_salary"
                                id="new_basic_salary"
                                class="form-control salary-component"
                                value="<?php
                                    echo salaryHtml(
                                        $current_basic
                                    );
                                ?>"
                                required
                            >

                        </div>

                    </div>
					
					
					<div class="col-md-3">

    <div class="form-group">

        <label>VDA</label>

        <input
            type="number"
            step="0.01"
            min="0"
            name="new_vda"
            id="new_vda"
            class="form-control salary-component"
            value="<?php
                echo salaryHtml($current_vda);
            ?>"
        >

        <div class="input-help">
            Variable Dearness Allowance
        </div>

    </div>

</div>

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>
                                HRA
                                <?php
                                echo $hra_type === 0
                                    ? "(% of Basic)"
                                    : "(Fixed INR)";
                                ?>
                            </label>

                            <input
                                type="number"
                                step="any"
                                min="0.01"
                                <?php
                                echo $hra_type === 0
                                    ? 'max="100"'
                                    : "";
                                ?>
                                name="new_hra_value"
                                id="new_hra_value"
                                class="form-control salary-component"
                                value="<?php
                                    echo salaryHtml(
                                        $current_hra_value
                                    );
                                ?>"
                            >

                            <div class="input-help">
                                Calculated HRA:
                                ₹<span id="calculated_hra">0.00</span>
                            </div>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>
                                Education Allowance
                                <?php
                                echo $edu_all_type === 0
                                    ? "(% of Basic)"
                                    : "(Fixed INR)";
                                ?>
                            </label>

                            <input
                                type="number"
                                step="any"
                                min="0.00"
                                <?php
                                echo $edu_all_type === 0
                                    ? 'max="100"'
                                    : "";
                                ?>
                                name="new_education_value"
                                id="new_education_value"
                                class="form-control salary-component"
                                value="<?php
                                    echo salaryHtml(
                                        $current_education_value
                                    );
                                ?>"
                            >

                            <div class="input-help">
                                Calculated Amount:
                                ₹<span id="calculated_education">
                                    0.00
                                </span>
                            </div>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>Transport Allowance</label>

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="new_transport_allowance"
								id="new_transport_allowance"
                                class="form-control salary-component"
                                value="<?php
                                    echo salaryHtml(
                                        $current_transport
                                    );
                                ?>"
                            >

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>Medical Allowance</label>

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="new_medical_allowance"
								id="new_medical_allowance"
                                class="form-control salary-component"
                                value="<?php
                                    echo salaryHtml(
                                        $current_medical
                                    );
                                ?>"
                            >

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>Compensatory Allowance</label>

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="new_compensatory_allowance"
								id="new_compensatory_allowance"
                                class="form-control salary-component"
                                value="<?php
                                    echo salaryHtml(
                                        $current_compensatory
                                    );
                                ?>"
                            >

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>Advance Bonus</label>

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="new_advance_bonus"
								id="new_advance_bonus"
                                class="form-control salary-component"
                                value="<?php
                                    echo salaryHtml(
                                        $current_advance_bonus
                                    );
                                ?>"
                            >

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>Insurance</label>

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="new_insurance"
								id="new_insurance"
                                class="form-control salary-component"
                                value="<?php
                                    echo salaryHtml(
                                        $current_insurance
                                    );
                                ?>"
                            >

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>Other Allowance</label>

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="new_other_allowance"
								id="new_other_allowance"
                                class="form-control salary-component"
                                value="<?php
                                    echo salaryHtml(
                                        $current_other
                                    );
                                ?>"
                            >

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>Mobile Allowance</label>

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="new_mobile_allowance"
                                class="form-control salary-component"
								id="new_mobile_allowance"
                                value="<?php
                                    echo salaryHtml(
                                        $current_mobile
                                    );
                                ?>"
                            >

                        </div>

                    </div>

                </div>

                <hr>

                <div class="row">

                    <div class="col-md-3">
                        <div class="salary-total-box">

                            Current Monthly Gross

                            <div class="salary-total-value">
                                ₹<span id="current_gross">
                                    <?php
                                    echo salaryAmountDisplay(
                                        $current_gross
                                    );
                                    ?>
                                </span>
                            </div>

                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="salary-total-box">

                            New Monthly Gross

                            <div class="salary-total-value">
                                ₹<span id="new_gross">0.00</span>
                            </div>

                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="salary-total-box">

                            Monthly Change

                            <div
                                class="salary-total-value"
                                id="change_amount_box"
                            >
                                ₹<span id="change_amount">0.00</span>
                            </div>

                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="salary-total-box">

                            Change Percentage

                            <div
                                class="salary-total-value"
                                id="change_percentage_box"
                            >
                                <span id="change_percentage">0.00</span>%
                            </div>

                        </div>
                    </div>

                </div>

                <div class="row" style="margin-top: 20px;">

                    <div class="col-md-12 text-right">

                        <a
                            href="edit_permanent.php?id=<?php
                                echo $emp_sno;
                            ?>"
                            class="btn btn-default"
                        >
                            Cancel
                        </a>

                       <button
    type="submit"
    name="save_salary_revision"
    value="1"
    id="save_salary_revision_button"
    class="btn btn-success"
    <?php
  if ($is_auto_gross_structure) {
    echo 'disabled';
}
    ?>
    onclick="
        return confirm(
            'Are you sure you want to save this salary revision?'
        );
    "
>
    <i class="fa fa-save"></i>
    Save Salary Revision
</button>

                    </div>

                </div>

            </div>

        </div>

    </form>

    <div class="salary-panel">

        <div class="salary-panel-heading">
            <i class="fa fa-history"></i>
            Salary Revision History
        </div>

        <div class="salary-panel-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>Effective From</th>
                            <th>Effective To</th>
                            <th>Revision</th>
                            <th>Basic</th>
                            <th>VDA</th>
                            <th>HRA</th>
                            <th>Education</th>
                            <th>Monthly Gross</th>
                            <th>Annual Gross</th>
                            <th>Status</th>
                            <th>Reason</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (
                        mysqli_num_rows($history_result) > 0
                    ) { ?>

                        <?php while (
                            $history = mysqli_fetch_assoc(
                                $history_result
                            )
                        ) { ?>

                            <tr>

                                <td>
                                    <?php
                                    echo date(
                                        "d M Y",
                                        strtotime(
                                            $history[
                                                "effective_from"
                                            ]
                                        )
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo empty(
                                        $history["effective_to"]
                                    )
                                        ? "-"
                                        : date(
                                            "d M Y",
                                            strtotime(
                                                $history[
                                                    "effective_to"
                                                ]
                                            )
                                        );
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    echo salaryHtml(
                                        ucwords(
                                            str_replace(
                                                "_",
                                                " ",
                                                $history[
                                                    "revision_type"
                                                ]
                                            )
                                        )
                                    );
                                    ?>
                                </td>

                                <td>
                                    ₹<?php
                                    echo salaryAmountDisplay(
                                        $history["basic_salary"]
                                    );
                                    ?>
                                </td>

								<td>
    ₹<?php
    echo salaryAmountDisplay(
        isset($history["vda"])
            ? $history["vda"]
            : 0
    );
    ?>
</td>
                                <td>
                                    ₹<?php
                                    echo salaryAmountDisplay(
                                        $history["hra_amount"]
                                    );
                                    ?>

                                    <?php if (
                                        (int) $history["hra_type"]
                                        === 0
                                    ) { ?>
                                        <br>
                                        <small>
                                            <?php
                                            echo salaryAmountDisplay(
                                                $history["hra_value"]
                                            );
                                            ?>%
                                        </small>
                                    <?php } ?>
                                </td>

                                <td>
                                    ₹<?php
                                    echo salaryAmountDisplay(
                                        $history[
                                            "education_allowance_amount"
                                        ]
                                    );
                                    ?>

                                    <?php if (
                                        (int) $history[
                                            "education_allowance_type"
                                        ] === 0
                                    ) { ?>
                                        <br>
                                        <small>
                                            <?php
                                            echo salaryAmountDisplay(
                                                $history[
                                                    "education_allowance_value"
                                                ]
                                            );
                                            ?>%
                                        </small>
                                    <?php } ?>
                                </td>

                                <td>
                                    <strong>
                                        ₹<?php
                                        echo salaryAmountDisplay(
                                            $history[
                                                "gross_monthly_salary"
                                            ]
                                        );
                                        ?>
                                    </strong>
                                </td>

                                <td>
                                    ₹<?php
                                    echo salaryAmountDisplay(
                                        $history[
                                            "gross_annual_salary"
                                        ]
                                    );
                                    ?>
                                </td>

                                <td>

                                    <?php if (
                                        (int) $history["status"] === 1
                                    ) { ?>

                                        <span class="label label-success">
                                            Current
                                        </span>

                                    <?php } elseif (
                                        (int) $history["status"] === 2
                                    ) { ?>

                                        <span
                                            class="label label-scheduled"
                                        >
                                            Scheduled
                                        </span>

                                    <?php } else { ?>

                                        <span class="label label-default">
                                            Previous
                                        </span>

                                    <?php } ?>

                                </td>

                                <td>
                                    <?php
                                    echo !empty(
                                        $history["revision_reason"]
                                    )
                                        ? salaryHtml(
                                            $history[
                                                "revision_reason"
                                            ]
                                        )
                                        : "-";
                                    ?>
                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="10" class="text-center">
                                No salary history found.
                            </td>
                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

        </div>

    </div>
    </div>
    </div>
    </div>

</div>
<?php include_once "footer.php"; ?>


<script>

(function () {

	var hraType = <?php echo (int) $hra_type; ?>;
	var educationType = <?php echo (int) $edu_all_type; ?>;

	var isAutoGrossStructure = <?php
		echo $is_auto_gross_structure ? 'true' : 'false';
	?>;

	var employeeBranchCode = <?php
		echo json_encode($employeeBranchCode);
	?>;

	var employeeSkillCategory = <?php
		echo json_encode($employeeSkillCategory);
	?>;

	var currentGross = <?php
		echo json_encode((float) $current_gross);
	?>;

	var autoCalculationTimer = null;

	function numberValue(selector)
	{
		var element = document.querySelector(selector);

		if (!element) {
			return 0;
		}

		var value = parseFloat(element.value);

		return isNaN(value) ? 0 : value;
	}

	function setNumberValue(id, value)
	{
		var element = document.getElementById(id);

		if (element) {
			element.value = parseFloat(value || 0).toFixed(2);
		}
	}

	function salaryCalculate()
	{
		var basic = numberValue("#new_basic_salary");
		var vda = numberValue("#new_vda");

		var hraValue = numberValue("#new_hra_value");
		var educationValue = numberValue(
			"#new_education_value"
		);

		/*
		| Auto mode mein AJAX already final HRA/Education amount deta hai.
		| Manual mode mein existing Percentage / Flat logic chalega.
		*/
		var hraAmount = isAutoGrossStructure
			? hraValue
			: (
				hraType === 0
					? (basic * hraValue / 100)
					: hraValue
			);

		var educationAmount = isAutoGrossStructure
			? educationValue
			: (
				educationType === 0
					? (basic * educationValue / 100)
					: educationValue
			);

		var transport = numberValue(
			"#new_transport_allowance"
		);

		var medical = numberValue(
			"#new_medical_allowance"
		);

		var compensatory = numberValue(
			"#new_compensatory_allowance"
		);

		var advanceBonus = numberValue(
			"#new_advance_bonus"
		);

		var insurance = numberValue(
			"#new_insurance"
		);

		var otherAllowance = numberValue(
			"#new_other_allowance"
		);

		var mobileAllowance = numberValue(
			"#new_mobile_allowance"
		);

		var newGross =
			basic
			+ vda
			+ hraAmount
			+ educationAmount
			+ transport
			+ medical
			+ compensatory
			+ advanceBonus
			+ insurance
			+ otherAllowance
			+ mobileAllowance;

		var changeAmount = newGross - currentGross;

		var changePercentage = currentGross > 0
			? (changeAmount / currentGross) * 100
			: 0;

		document.getElementById(
			"calculated_hra"
		).innerHTML = hraAmount.toFixed(2);

		document.getElementById(
			"calculated_education"
		).innerHTML = educationAmount.toFixed(2);

		document.getElementById(
			"new_gross"
		).innerHTML = newGross.toFixed(2);

		document.getElementById(
			"change_amount"
		).innerHTML = changeAmount.toFixed(2);

		document.getElementById(
			"change_percentage"
		).innerHTML = changePercentage.toFixed(2);

		var amountBox = document.getElementById(
			"change_amount_box"
		);

		var percentageBox = document.getElementById(
			"change_percentage_box"
		);

		amountBox.className = "salary-total-value";
		percentageBox.className = "salary-total-value";

		if (changeAmount > 0) {
			amountBox.className += " salary-increase";
			percentageBox.className += " salary-increase";
		} else if (changeAmount < 0) {
			amountBox.className += " salary-decrease";
			percentageBox.className += " salary-decrease";
		}
	}

	function autoRevisionMessage(message, type)
	{
		var messageBox = document.getElementById(
			"auto_revision_salary_message"
		);

		if (!messageBox) {
			return;
		}

		messageBox.innerHTML = message;

		if (type === "error") {
			messageBox.style.color = "#a94442";
		} else if (type === "success") {
			messageBox.style.color = "#3c763d";
		} else {
			messageBox.style.color = "#31708f";
		}
	}
	
	
	function setSalaryRevisionSaveButton(isAllowed)
{
    var saveButton = document.getElementById(
        "save_salary_revision_button"
    );

    if (!saveButton) {
        return;
    }

    saveButton.disabled = !isAllowed;
}

	function calculateAutoRevisionSalary()
	{
		    setSalaryRevisionSaveButton(false);
			
		if (!isAutoGrossStructure) {
			return;
		}

		var grossInput = document.getElementById(
			"auto_revision_gross_salary"
		);

		if (!grossInput) {
			return;
		}

		var grossSalary = parseFloat(grossInput.value);

		if (
			isNaN(grossSalary)
			|| grossSalary <= 0
		) {
			autoRevisionMessage(
				"Please enter a valid gross salary.",
				"error"
			);
			return;
		}

		if (employeeBranchCode === "") {
			autoRevisionMessage(
				"Employee branch is not available.",
				"error"
			);
			return;
		}

		if (employeeSkillCategory === "") {
			autoRevisionMessage(
				"Employee skill category is not available.",
				"error"
			);
			return;
		}

		autoRevisionMessage(
			"Calculating salary breakup...",
			"info"
		);

		var request = new XMLHttpRequest();

		request.open(
			"POST",
			"get_auto_salary_breakup.php",
			true
		);

		request.setRequestHeader(
			"Content-Type",
			"application/x-www-form-urlencoded; charset=UTF-8"
		);

		request.onreadystatechange = function ()
		{
			if (request.readyState !== 4) {
				return;
			}

			var response;

			try {
				response = JSON.parse(request.responseText);
			} catch (error) {
				autoRevisionMessage(
					"Unable to read automatic salary calculation response.",
					"error"
				);
				setSalaryRevisionSaveButton(false);
				return;
			}

			if (!response.success) {
				autoRevisionMessage(
					response.message || "Salary calculation failed.",
					"error"
				);
				setSalaryRevisionSaveButton(false);
				return;
			}

			var amounts = response.amounts || {};

			setNumberValue(
				"new_basic_salary",
				amounts.basic_salary
			);

			setNumberValue(
				"new_vda",
				amounts.vda
			);

			setNumberValue(
				"new_hra_value",
				amounts.hra
			);

			setNumberValue(
				"new_education_value",
				amounts.education_allowance
			);

			setNumberValue(
				"new_transport_allowance",
				amounts.transport_allowance
			);

			setNumberValue(
				"new_medical_allowance",
				amounts.medical_allowance
			);

			setNumberValue(
				"new_compensatory_allowance",
				amounts.compensatory_allowance
			);

			setNumberValue(
				"new_advance_bonus",
				amounts.advance_bonus
			);

			setNumberValue(
				"new_insurance",
				amounts.insurance_allowance
			);

			setNumberValue(
				"new_other_allowance",
				amounts.other_allowance
			);

			setNumberValue(
				"new_mobile_allowance",
				amounts.mobile_allowance
			);

			var annualGross = document.getElementById(
				"auto_revision_annual_gross"
			);

			if (annualGross) {
				annualGross.innerHTML = parseFloat(
					response.annual_salary || 0
				).toFixed(2);
			}

			salaryCalculate();

			autoRevisionMessage(
				"Auto breakup calculated from "
				+ response.loaded_from
				+ " salary structure.",
				"success"
			);
			
			setSalaryRevisionSaveButton(true);
		};

		request.send(
			"branch_code="
			+ encodeURIComponent(employeeBranchCode)
			+ "&gross_salary="
			+ encodeURIComponent(grossSalary)
			+ "&skill_category="
			+ encodeURIComponent(employeeSkillCategory)
		);
	}

	var fields = document.querySelectorAll(
		".salary-component"
	);

	for (var i = 0; i < fields.length; i++) {
		fields[i].addEventListener(
			"input",
			salaryCalculate
		);
	}

	if (isAutoGrossStructure) {

		for (var j = 0; j < fields.length; j++) {
			fields[j].readOnly = true;
			fields[j].style.backgroundColor = "#f5f5f5";
			fields[j].style.cursor = "not-allowed";
		}

		var autoGrossInput = document.getElementById(
			"auto_revision_gross_salary"
		);

		if (autoGrossInput) {

			autoGrossInput.addEventListener(
				"input",
				function () {

					clearTimeout(autoCalculationTimer);

					autoCalculationTimer = setTimeout(
						calculateAutoRevisionSalary,
						400
					);
				}
			);

			autoGrossInput.addEventListener(
				"change",
				calculateAutoRevisionSalary
			);
		}
		
		var recalculateCurrentGrossButton = document.getElementById(
    "recalculate_current_gross_button"
);

if (recalculateCurrentGrossButton) {

    recalculateCurrentGrossButton.addEventListener(
        "click",
        function () {

            /*
            | Existing approved gross ko hi input mein rakho.
            | Is click ke baad latest structure + minimum wage
            | validation se fresh calculation hogi.
            */
            if (autoGrossInput) {
                autoGrossInput.value = parseFloat(
                    currentGross || 0
                ).toFixed(2);
            }

            calculateAutoRevisionSalary();
        }
    );
}

		salaryCalculate();

	} else {
		salaryCalculate();
	}

})();

</script>
