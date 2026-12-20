<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */

header('Content-Type: application/json');

$config_link = $_SERVER['DOCUMENT_ROOT'].'/config.php';
include($config_link);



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




$data = array();

$qry = "
    SELECT
        sno,
        p_type,
        name,
        full_name,
        dob,
        gender,
        join_date,
        designation,
        department,
        status,
        contact,
        email,
        eid
    FROM employee
    WHERE company = 'Muds Management Private Limited'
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

        'source_employee_id' => (int)$row['sno'],

        'p_type'             => $row['p_type'],
        'name'               => $row['name'],
        'full_name'          => $row['full_name'],
        'dob'                => $row['dob'],
        'gender'             => $row['gender'],
        'join_date'          => $row['join_date'],
        'designation'        => $row['designation'],
        'department'         => $row['department'],
        'status'             => $row['status'],
        'contact'            => $row['contact'],
        'email'              => $row['email'],
        'eid'              => $row['eid']
    );
}

echo json_encode(array(
    'status'    => true,
    'count'     => php8_count($data),
    'employees' => $data
));

?>