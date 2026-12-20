<?php
include_once('chklogin.php');

header('Content-Type: application/json');

if ($val != 1) {
    echo json_encode(array(
        'status' => 'error',
        'message' => 'Unauthorized'
    ));
    exit;
}

function selected_option($current, $selected_value)
{
    return ($current == $selected_value) ? ' selected' : '';
}

function esc_html($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$response = array(
    'status' => 'success',
    'options' => array()
);

$company_id = $_SESSION['company_id'];
$company    = $_SESSION['company'];

/*
| Customer dropdown
*/
$selected_userid = isset($_GET['userid']) ? $_GET['userid'] : '';
$html = '';

$qry = "SELECT email, name FROM customer WHERE company = '$company' AND email != '' ORDER BY name";
$rs = mysqli_query($conn, $qry);

while ($row = mysqli_fetch_assoc($rs)) {
    $selected = selected_option($row['email'], $selected_userid);
    $html .= '<option value="'.esc_html($row['email']).'"'.$selected.'>'.esc_html($row['name']).'</option>';
}

$response['options']['userid'] = $html;

/*
| Product / Service dropdown
*/
$selected_service = isset($_GET['service']) ? $_GET['service'] : '';
$html = '';

$qry = "SELECT product FROM products WHERE company = '$company' ORDER BY product";
$rs = mysqli_query($conn, $qry);

while ($row = mysqli_fetch_assoc($rs)) {
    $selected = selected_option($row['product'], $selected_service);
    $html .= '<option value="'.esc_html($row['product']).'"'.$selected.'>'.esc_html($row['product']).'</option>';
}

$qry = "SELECT service FROM services WHERE company = '$company' ORDER BY service";
$rs = mysqli_query($conn, $qry);

while ($row = mysqli_fetch_assoc($rs)) {
    $selected = selected_option($row['service'], $selected_service);
    $html .= '<option value="'.esc_html($row['service']).'"'.$selected.'>'.esc_html($row['service']).'</option>';
}

$response['options']['service'] = $html;

/*
| Assign To and Added By dropdown
*/
$selected_assign_to = isset($_GET['assign_to']) ? $_GET['assign_to'] : '';
$selected_add_by    = isset($_GET['add_by']) ? $_GET['add_by'] : '';

$assign_html = '';
$added_html  = '';

$qry = "SELECT sno, name, userid, display_username FROM user WHERE company = '$company' ORDER BY name";
$rs = mysqli_query($conn, $qry);

while ($row = mysqli_fetch_assoc($rs)) {
    $selected_assign = selected_option($row['userid'], $selected_assign_to);

    $assign_html .= '<option value="'.esc_html($row['userid']).'"'.$selected_assign.'>';
    $assign_html .= esc_html(display_usernamebyuserid($row['name'])).'('.esc_html($row['userid']).')';
    $assign_html .= '</option>';

    $selected_added = selected_option($row['sno'], $selected_add_by);

    $added_html .= '<option value="'.esc_html($row['sno']).'"'.$selected_added.'>';
    $added_html .= esc_html($row['display_username']).'('.esc_html($row['userid']).')';
    $added_html .= '</option>';
}

$response['options']['assign_to'] = $assign_html;
$response['options']['add_by'] = $added_html;

/*
| Ticket status dropdown
*/
$selected_status = isset($_GET['status']) ? $_GET['status'] : '';
$html = '';

$qry = "SELECT status FROM support_tktdetails WHERE company_id = '$company_id' GROUP BY status";
$rs = mysqli_query($conn, $qry);

while ($row = mysqli_fetch_assoc($rs)) {
    $selected = selected_option($row['status'], $selected_status);
    $html .= '<option value="'.esc_html($row['status']).'"'.$selected.'>'.esc_html($row['status']).'</option>';
}

$response['options']['status'] = $html;

/*
| Stage 1 to Stage 7 dropdowns
*/
for ($i = 1; $i <= 7; $i++) {
    $selected_stage = isset($_GET['stage'.$i]) ? $_GET['stage'.$i] : '';
    $html = '';

    $qry = "
        SELECT DISTINCT cruent_status
        FROM stage_status_log
        WHERE stage_number = '$i'
        AND status_type = '0'
        AND cruent_status IS NOT NULL
        AND cruent_status != ''
        ORDER BY cruent_status
    ";

    $rs = mysqli_query($conn, $qry);

    while ($row = mysqli_fetch_assoc($rs)) {
        $selected = selected_option($row['cruent_status'], $selected_stage);
        $html .= '<option value="'.esc_html($row['cruent_status']).'"'.$selected.'>'.esc_html($row['cruent_status']).'</option>';
    }

    $response['options']['stage'.$i] = $html;
}

/*
| Master status dropdown
*/
$selected_master_status = isset($_GET['master_status']) ? $_GET['master_status'] : '';
$html = '';

$qry = "SELECT master_status FROM master_stage_status WHERE company_id = '$company_id' ORDER BY master_status";
$rs = mysqli_query($conn, $qry);

while ($row = mysqli_fetch_assoc($rs)) {
    $selected = selected_option($row['master_status'], $selected_master_status);
    $html .= '<option value="'.esc_html($row['master_status']).'"'.$selected.'>'.esc_html($row['master_status']).'</option>';
}

$response['options']['master_status'] = $html;

/*
| Milestone stage dropdown
*/
$selected_milestone_stage = isset($_GET['milestone_stage']) ? $_GET['milestone_stage'] : '';
$html = '';

$qry = "
    SELECT DISTINCT milestone_stage
    FROM stage_milestone
    WHERE company_id = '$company_id'
    AND milestone_stage IS NOT NULL
    AND TRIM(milestone_stage) <> ''
    ORDER BY milestone_stage
";

$rs = mysqli_query($conn, $qry);

while ($row = mysqli_fetch_assoc($rs)) {
    $selected = selected_option($row['milestone_stage'], $selected_milestone_stage);
    $html .= '<option value="'.esc_html($row['milestone_stage']).'"'.$selected.'>'.esc_html($row['milestone_stage']).'</option>';
}

$response['options']['milestone_stage'] = $html;

echo json_encode($response);
exit;
