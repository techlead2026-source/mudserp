<?php

include_once('chklogin.php');

$company_id = isset($_SESSION['company_id'])
    ? (int)$_SESSION['company_id']
    : 0;

$source_title_id = isset($_GET['sla_title_id'])
    ? (int)$_GET['sla_title_id']
    : 0;

if ($company_id <= 0 || $source_title_id <= 0) {

    echo "<script>
            alert('Invalid duplication request.');
            window.location.href='sla_matrix.php?p=1';
          </script>";
    exit;
}


// Get existing SLA Title
$qry_source_title = "
    SELECT title
    FROM tbl_sla_title
    WHERE id = '$source_title_id'
      AND company_id = '$company_id'
    LIMIT 1
";

$rs_source_title = mysqli_query($db, $qry_source_title)
    or die(mysqli_error($db));

if (mysqli_num_rows($rs_source_title) == 0) {

    echo "<script>
            alert('SLA Title not found.');
            window.location.href='sla_matrix.php?p=1';
          </script>";
    exit;
}

$row_source_title = mysqli_fetch_assoc($rs_source_title);

$source_title = trim($row_source_title['title']);


// Generate unique copy title
$copy_title = $source_title . ' - Copy';
$counter = 2;

while (true) {

    $copy_title_safe = mysqli_real_escape_string($db, $copy_title);

    $qry_check_title = "
        SELECT id
        FROM tbl_sla_title
        WHERE title = '$copy_title_safe'
          AND company_id = '$company_id'
        LIMIT 1
    ";

    $rs_check_title = mysqli_query($db, $qry_check_title)
        or die(mysqli_error($db));

    if (mysqli_num_rows($rs_check_title) == 0) {
        break;
    }

    $copy_title = $source_title . ' - Copy ' . $counter;
    $counter++;
}


// Start transaction
mysqli_autocommit($db, false);

$copy_title_safe = mysqli_real_escape_string($db, $copy_title);


// Create new SLA Title
$qry_insert_title = "
    INSERT INTO tbl_sla_title
    (
        title,
        company_id
    )
    VALUES
    (
        '$copy_title_safe',
        '$company_id'
    )
";

if (!mysqli_query($db, $qry_insert_title)) {

    mysqli_rollback($db);
    mysqli_autocommit($db, true);

    die('Unable to duplicate SLA Title: ' . mysqli_error($db));
}

$new_title_id = mysqli_insert_id($db);


// Copy complete matrix
$qry_copy_matrix = "
    INSERT INTO tbl_sla_matrix
    (
        sla_title_id,
        priority,
        example,
        response_minutes,
        action_minutes,
        resolution_minutes,
        escalation_minutes,
        status,
        company_id,
        created_at
    )
    SELECT
        '$new_title_id',
        priority,
        example,
        response_minutes,
        action_minutes,
        resolution_minutes,
        escalation_minutes,
        status,
        '$company_id',
        NOW()
    FROM tbl_sla_matrix
    WHERE sla_title_id = '$source_title_id'
      AND company_id = '$company_id'
";

if (!mysqli_query($db, $qry_copy_matrix)) {

    mysqli_rollback($db);
    mysqli_autocommit($db, true);

    die('Unable to duplicate SLA Matrix: ' . mysqli_error($db));
}

$copied_rows = mysqli_affected_rows($db);

if ($copied_rows <= 0) {

    mysqli_rollback($db);
    mysqli_autocommit($db, true);

    echo "<script>
            alert('No matrix rules found under this SLA Title.');
            window.location.href='sla_matrix.php?p=1';
          </script>";
    exit;
}


// Commit transaction
mysqli_commit($db);
mysqli_autocommit($db, true);

echo "<script>
        alert('SLA duplicated successfully as " .
        addslashes($copy_title) .
        ".');
        window.location.href='sla_matrix.php?p=1';
      </script>";
exit;
?>