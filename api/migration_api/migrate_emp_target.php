<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */

header('Content-Type: application/json');

$config_link = $_SERVER['DOCUMENT_ROOT'].'/config.php';
include($config_link);


/*
|--------------------------------------------------------------------------
| API SECURITY
|--------------------------------------------------------------------------
*/

$api_key = isset($_SERVER['HTTP_X_API_KEY'])
    ? trim($_SERVER['HTTP_X_API_KEY'])
    : '';

$valid_api_key = 's3_ns9_2026_8Kx4pQ9mV2rT7wL5nH3cY6aF1zD0sJDevanshnirmal';

if ($api_key === '' || $api_key !== $valid_api_key) {

    http_response_code(401);

    echo json_encode(array(
        'status'  => false,
        'message' => 'Unauthorized request'
    ));

    exit;
}


/*
|--------------------------------------------------------------------------
| TARGET DATA
|--------------------------------------------------------------------------
*/

$data = array();

$qry = "
    SELECT
        sno,
        emp_id,
        month,
        Year,
        target_amt,
        fixed_target_amt,
        variable_target_amt,
        target_per,
        target_cr,
        l_trg_report,
        l_trg_convert,
        s_conv_ratio,
        target_type,
        emp_type,
        lead
    FROM emp_target
    WHERE company_id = '527'
    ORDER BY sno ASC
";

$rs = mysqli_query($conn, $qry);

if (!$rs) {

    http_response_code(500);

    echo json_encode(array(
        'status'  => false,
        'message' => 'Database error'
    ));

    exit;
}


while ($row = mysqli_fetch_assoc($rs)) {

    $data[] = array(

        'source_target_id'   => (int)$row['sno'],
        'emp_id'             => $row['emp_id'],
        'month'              => $row['month'],
        'year'               => $row['Year'],
        'target_amt'         => $row['target_amt'],
        'fixed_target_amt'   => $row['fixed_target_amt'],
        'variable_target_amt'=> $row['variable_target_amt'],
        'target_per'         => $row['target_per'],
        'target_cr'          => $row['target_cr'],
        'l_trg_report'       => $row['l_trg_report'],
        'l_trg_convert'      => $row['l_trg_convert'],
        's_conv_ratio'       => $row['s_conv_ratio'],
        'target_type'        => $row['target_type'],
        'emp_type'           => $row['emp_type'],
        'lead'               => $row['lead']
    );
}


echo json_encode(array(
    'status'  => true,
    'count'   => php8_count($data),
    'targets' => $data
));

?>