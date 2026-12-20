<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
require_once('../../config.php');

header('Content-Type: application/json');

$status  = mysql_real_escape_string($_POST['status']);
$product = 'ROS HV';

$query = "SELECT * FROM lead_info
          WHERE status = '$status'
          AND product = '$product'";

$result = mysql_query($query) or die(json_encode(array(
    'success' => false,
    'message' => mysql_error()
)));

$data = array();

while ($row = mysql_fetch_assoc($result)) {
    $data[] = $row;
}

if (php8_count($data) > 0) {
    echo json_encode(array(
        'success' => true,
        'count'   => php8_count($data),
        'data'    => $data
    ));
} else {
    echo json_encode(array(
        'success' => false,
        'message' => 'No leads found.',
        'data'    => array()
    ));
}
?>