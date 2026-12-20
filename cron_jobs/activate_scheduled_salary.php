<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 helpers */

/*
|--------------------------------------------------------------------------
| Database Connection
|--------------------------------------------------------------------------
*/

require_once "../config.php";
date_default_timezone_set("Asia/Kolkata");

if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Database connection not available.");
}

$today = date("Y-m-d");

$processed = 0;
$failed = 0;
$skipped = 0;
$failure_reasons = array();

/*
|--------------------------------------------------------------------------
| Get Due Scheduled Salary IDs
|--------------------------------------------------------------------------
*/

$due_query = "
    SELECT sno
    FROM employee_salary_history
    WHERE status = 2
      AND approval_status = 'approved'
      AND effective_from <= '$today'
    ORDER BY effective_from ASC, sno ASC
";

$due_result = mysqli_query($conn, $due_query);

if (!$due_result) {
    die(
        "Scheduled salary query failed: "
        . mysqli_error($conn)
    );
}

$scheduled_ids = array();

while ($due_row = mysqli_fetch_assoc($due_result)) {
    $scheduled_ids[] = (int)$due_row["sno"];
}

/*
|--------------------------------------------------------------------------
| Process Every Due Salary
|--------------------------------------------------------------------------
*/

foreach ($scheduled_ids as $history_sno) {
    $transaction_started = false;

    try {
        /*
        |--------------------------------------------------------------------------
        | Start Transaction (PHP 5.4 compatible)
        |--------------------------------------------------------------------------
        */

        if (!mysqli_autocommit($conn, FALSE)) {
            throw new Exception(
                "Could not start transaction: " . mysqli_error($conn)
            );
        }

        $transaction_started = true;

        /*
        |--------------------------------------------------------------------------
        | Lock Scheduled Salary
        |--------------------------------------------------------------------------
        */

        $scheduled_query = "
            SELECT *
            FROM employee_salary_history
            WHERE sno = '" . (int)$history_sno . "'
              AND status = 2
              AND approval_status = 'approved'
              AND effective_from <= '$today'
            LIMIT 1
            FOR UPDATE
        ";

        $scheduled_result = mysqli_query($conn, $scheduled_query);

        if (!$scheduled_result) {
            throw new Exception(
                "Scheduled salary query failed: " . mysqli_error($conn)
            );
        }

        $new_salary = mysqli_fetch_assoc($scheduled_result);

        if (!$new_salary) {
            mysqli_rollback($conn);
            $transaction_started = false;
            mysqli_autocommit($conn, TRUE);

            $skipped++;
            continue;
        } 

        $company = $new_salary["company"];
        $emp_sno = (int)$new_salary["emp_sno"];
        $effective_from = $new_salary["effective_from"];

        $previous_effective_to = date(
            "Y-m-d",
            strtotime($effective_from . " -1 day")
        );

        /*
        |--------------------------------------------------------------------------
        | Lock Employee
        |--------------------------------------------------------------------------
        */

        $employee_lock_query = "
            SELECT sno
            FROM employee
            WHERE sno = '$emp_sno'
              AND company = '$company'
            LIMIT 1
            FOR UPDATE
        ";

        $employee_lock_result = mysqli_query(
            $conn,
            $employee_lock_query
        );

        if (!$employee_lock_result) {
            throw new Exception(
                "Employee lock query failed: " . mysqli_error($conn)
            );
        }

        if (mysqli_num_rows($employee_lock_result) === 0) {
            throw new Exception("Employee not found.");
        }

        /*
        |--------------------------------------------------------------------------
        | Make Previous Current Salary Inactive
        |--------------------------------------------------------------------------
        */

        $previous_effective_to_db = mysqli_real_escape_string(
            $conn,
            $previous_effective_to
        );

        $close_previous_query = "
            UPDATE employee_salary_history
            SET
                effective_to = '$previous_effective_to_db',
                status = 0,
                updated_at = NOW()
            WHERE company = '$company'
              AND emp_sno = '$emp_sno'
              AND status = 1
              AND sno != '" . (int)$history_sno . "'
        ";

        if (!mysqli_query($conn, $close_previous_query)) {
            throw new Exception(
                "Closing previous salary failed: " . mysqli_error($conn)
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Activate Scheduled Salary
        |--------------------------------------------------------------------------
        */

        $activate_query = "
            UPDATE employee_salary_history
            SET
                effective_to = NULL,
                status = 1,
                updated_at = NOW()
            WHERE sno = '" . (int)$history_sno . "'
              AND company = '$company'
              AND emp_sno = '$emp_sno'
              AND status = 2
              AND approval_status = 'approved'
            LIMIT 1
        ";

        if (!mysqli_query($conn, $activate_query)) {
            throw new Exception(
                "Activating scheduled salary failed: "
                . mysqli_error($conn)
            );
        }

        if (mysqli_affected_rows($conn) !== 1) {
            throw new Exception(
                "Scheduled salary could not be activated."
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Salary Values
        |--------------------------------------------------------------------------
        */

        $basic_salary = (float)$new_salary["basic_salary"];
        $new_vda = (float)$new_salary["vda"];
        $hra_value = (float)$new_salary["hra_value"];
        $education_value = (float)$new_salary["education_allowance_value"];
        $transport = (float)$new_salary["transport_allowance"];
        $medical = (float)$new_salary["medical_allowance"];
        $compensatory = (float)$new_salary["compensatory_allowance"];
        $advance_bonus = (float)$new_salary["advance_bonus"];
        $insurance = (float)$new_salary["insurance"];
        $other_allowance = (float)$new_salary["other_allowance"];
        $mobile_allowance = (float)$new_salary["mobile_allowance"];
        $gross_monthly = (float)$new_salary["gross_monthly_salary"];

        /*
        |--------------------------------------------------------------------------
        | Update Employee Current Salary
        |--------------------------------------------------------------------------
        |
        | HRA and education allowance raw values are copied to the employee row.
        |--------------------------------------------------------------------------
        */

        $employee_update_query = "
            UPDATE employee
            SET
                b_salary = '$basic_salary',
                vda = '$new_vda',
                hra = '$hra_value',
                ea = '$education_value',
                ta = '$transport',
                emp_tBouns = '$medical',
                emp_tCompensatory = '$compensatory',
                emp_tVehicle_maintenance1 = '$advance_bonus',
                emp_tVehicle_maintenance2 = '$insurance',
                emp_tVehicle_maintenance = '$other_allowance',
                mobile_allownce = '$mobile_allowance',
                total_sal = '$gross_monthly'
            WHERE sno = '$emp_sno'
              AND company = '$company'
            LIMIT 1
        ";

        if (!mysqli_query($conn, $employee_update_query)) {
            throw new Exception(
                "Updating employee salary failed: " . mysqli_error($conn)
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Commit Activation
        |--------------------------------------------------------------------------
        */

        if (!mysqli_commit($conn)) {
            throw new Exception(
                "Transaction commit failed: " . mysqli_error($conn)
            );
        }

        $transaction_started = false;

        // mysqli_commit() does not restore autocommit mode.
        mysqli_autocommit($conn, TRUE);

        $processed++;

    } catch (Exception $exception) {
        if ($transaction_started) {
            mysqli_rollback($conn);
        }

        // Restore autocommit before processing the next scheduled salary.
        mysqli_autocommit($conn, TRUE);

        $failed++;

        $failure_message =
            "History ID " . (int)$history_sno . ": "
            . $exception->getMessage();

        $failure_reasons[] = $failure_message;

        error_log(
            "Scheduled salary activation failed. "
            . $failure_message
        );
    }
}

/*
|--------------------------------------------------------------------------
| Output Result
|--------------------------------------------------------------------------
*/

echo "Salary activation completed."
    . " Processed: "
    . $processed
    . "; Failed: "
    . $failed
    . "; Skipped: "
    . $skipped;

if (php8_count($failure_reasons) > 0) {
    echo "<br><br>Failure details:<br>";

    foreach ($failure_reasons as $failure_message) {
        echo htmlspecialchars(
            $failure_message,
            ENT_QUOTES,
            "UTF-8"
        ) . "<br>";
    }
} 
?>