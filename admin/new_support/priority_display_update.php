<?php
include_once('chklogin.php');

header('Content-Type: application/json; charset=utf-8');

$response = array(
    'status' => false,
    'message' => 'Something went wrong.'
);

$company_id = isset($_SESSION['company_id'])
    ? (int)$_SESSION['company_id']
    : 0;

$priority_id = isset($_POST['priority_id'])
    ? (int)$_POST['priority_id']
    : 0;

$display_priority = isset($_POST['display_priority'])
    ? trim($_POST['display_priority'])
    : '';
	$weight = trim($_POST['weight']);

if ($company_id <= 0) {

    $response['message'] = 'Company session not found.';

} elseif ($priority_id <= 0) {

    $response['message'] = 'Invalid priority selected.';

} elseif ($display_priority == '') {

    $response['message'] = 'Priority Display Name cannot be empty.';

} else {

    $display_priority_safe = mysqli_real_escape_string(
        $db,
        $display_priority
    );

    $qry_update = "
        UPDATE tbl_priority_master
        SET display_priority = '$display_priority_safe',weight='$weight'
        WHERE id = '$priority_id'
        AND company_id = '$company_id'
    ";

    if (mysqli_query($db, $qry_update)) {

        $response['status'] = true;
        $response['message'] = 'Priority Details updated successfully.';
        $response['display_priority'] = $display_priority;

    } else {

        $response['message'] = mysqli_error($db);
    }
}

echo json_encode($response);
exit;
?>