<?php
include('chklogin.php');

$branch_id = isset($_POST['branch_id']) ? (int)$_POST['branch_id'] : 0;

if ($branch_id <= 0) {
    echo '<option value="">-Employee Code-</option>';
    exit;
}

$company = mysqli_real_escape_string($conn, $_SESSION['company']);


// =========================
// Permanent Employee
// =========================

$qry_permanent = "
    SELECT sno, name, eid, p_type
    FROM employee
    WHERE branch_id = '$branch_id'
    AND company = '$company'
    AND p_type NOT IN ('contract', 'Trainee', 'DailyWages')
    AND status NOT IN ('Resigned', 'Terminated', 'Absconded', '')
    ORDER BY 
        CASE 
            WHEN TRIM(name) REGEXP '^[0-9]' THEN 0
            WHEN TRIM(name) REGEXP '^[^A-Za-z0-9]' THEN 1
            ELSE 2
        END,
        LOWER(TRIM(name)) ASC
";

$rs_permanent = mysqli_query($conn, $qry_permanent) or die(mysqli_error($conn));


// =========================
// Contract Employee
// =========================

$qry_contract = "
    SELECT sno, name, eid, p_type
    FROM employee
    WHERE branch_id = '$branch_id'
    AND company = '$company'
    AND p_type = 'contract'
    AND status NOT IN ('Resigned', 'Terminated', 'Absconded', '')
    ORDER BY 
        CASE 
            WHEN TRIM(name) REGEXP '^[0-9]' THEN 0
            WHEN TRIM(name) REGEXP '^[^A-Za-z0-9]' THEN 1
            ELSE 2
        END,
        LOWER(TRIM(name)) ASC
";

$rs_contract = mysqli_query($conn, $qry_contract) or die(mysqli_error($conn));


// =========================
// Trainee Employee
// =========================

$qry_trainee = "
    SELECT sno, name, eid, p_type
    FROM employee
    WHERE branch_id = '$branch_id'
    AND company = '$company'
    AND p_type = 'Trainee'
    AND status NOT IN ('Resigned', 'Terminated', 'Absconded', '')
    ORDER BY 
        CASE 
            WHEN TRIM(name) REGEXP '^[0-9]' THEN 0
            WHEN TRIM(name) REGEXP '^[^A-Za-z0-9]' THEN 1
            ELSE 2
        END,
        LOWER(TRIM(name)) ASC
";

$rs_trainee = mysqli_query($conn, $qry_trainee) or die(mysqli_error($conn));


// =========================
// Output
// =========================

echo '<option value="">NAME/EMP.ID</option>';


// Permanent
if (mysqli_num_rows($rs_permanent) > 0) {

    echo '<option value="" disabled>----- Permanent Employee -----</option>';

    while ($row = mysqli_fetch_assoc($rs_permanent)) {

        echo '<option value="' . $row['sno'] . '">'
            . htmlspecialchars($row['name'])
            . ' - (' . htmlspecialchars($row['eid']) . ')'
            . '</option>';
    }
}


// Contract
if (mysqli_num_rows($rs_contract) > 0) {

    echo '<option value="" disabled>----- Contract Employee -----</option>';

    while ($row = mysqli_fetch_assoc($rs_contract)) {

        echo '<option value="' . $row['sno'] . '">'
            . htmlspecialchars($row['name'])
            . ' - (' . htmlspecialchars($row['eid']) . ')'
            . '</option>';
    }
}


// Trainee
if (mysqli_num_rows($rs_trainee) > 0) {

    echo '<option value="" disabled>----- Trainee Employee -----</option>';

    while ($row = mysqli_fetch_assoc($rs_trainee)) {

        echo '<option value="' . $row['sno'] . '">'
            . htmlspecialchars($row['name'])
            . ' - (' . htmlspecialchars($row['eid']) . ')'
            . '</option>';
    }
}

?>