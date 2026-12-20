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
| USER DATA
|--------------------------------------------------------------------------
*/

$data = array();

$qry = "
    SELECT
        sno,
        name,
        userid,
        display_username,
        level,
        company,
        company_id,
        mobile,
        email
    FROM user
    WHERE company_id = '527'
	AND LOWER(TRIM(level)) != 'admin'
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


/*
|--------------------------------------------------------------------------
| PREPARE RESPONSE
|--------------------------------------------------------------------------
*/

while ($row = mysqli_fetch_assoc($rs)) {

    $data[] = array(

        'source_user_id'   => (int)$row['sno'],

        'name'             => $row['name'],

        'userid'           => $row['userid'],

        'display_username' => $row['display_username'],

        'level'            => $row['level'],

        'company'          => $row['company'],

        'company_id'       => (int)$row['company_id'],

        'mobile'           => $row['mobile'],

        'email'            => $row['email']
    );
}


/*
|--------------------------------------------------------------------------
| FINAL RESPONSE
|--------------------------------------------------------------------------
*/

echo json_encode(array(

    'status' => true,

    'count' => php8_count($data),

    'users' => $data
));

?>