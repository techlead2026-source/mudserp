<?php
include_once('chklogin.php');




$company_id = $_SESSION['company_id'];
$status_name = mysqli_real_escape_string($db, $_POST['status_name']);

$chk = mysqli_query($db,
        "SELECT tkt_id FROM support_tktdetails 
         WHERE status='$status_name' 
         AND company_id='$company_id' LIMIT 1");

if (mysqli_num_rows($chk) > 0) {
    echo "IN_USE";
    exit;
}

$q = mysqli_query($db, 
        "SELECT * FROM custom_ticket_status 
         WHERE company_id='$company_id'");

$row = mysqli_fetch_assoc($q);

$list = json_decode($row['status_data'], true);

$new_list = [];
foreach ($list as $v) {
    if ($v != $status_name) {
        $new_list[] = $v;
    }
}
$new_json = json_encode($new_list);
$color_pairs = explode(",", $row['status_color']);
$new_color = [];

foreach ($color_pairs as $p) {
    list($n, $c) = explode(":", $p);
    if ($n != $status_name) {
        $new_color[] = $n . ":" . $c;
    }
}

$color_str = implode(",", $new_color);
mysqli_query($db, 
    "UPDATE custom_ticket_status 
     SET status_data='$new_json', status_color='$color_str' 
     WHERE company_id='$company_id'");
echo "DELETED";
  visited($_SERVER['REMOTE_ADDR'], 'Deleted:Admin/Deleted Task Color Code Status  ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

?>
