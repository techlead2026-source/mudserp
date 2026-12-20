<?php

ini_set('display_errors', 0);
ini_set('log_errors', 1);
ob_start();

include_once('chklogin.php');

if ($val != 1 || !in_array($_SESSION['user_id'], array(
    'Dummy User', 'MUDSEX003', 'cstuser', 'Admin Test'
), true)) {
    exit;
}

function leadLogExportDate($value)
{
    if (!is_string($value)) {
        return false;
    }

    $value = trim($value);

    // Accept the browser's ISO format and the ERP date picker's format.
    if (preg_match('/^(\d{2})-(\d{2})-(\d{4})$/D', $value, $parts)) {
        $value = $parts[3] . '-' . $parts[2] . '-' . $parts[1];
    }

    if (!preg_match('/^([1-9]\d{3})-(\d{2})-(\d{2})$/D', $value, $parts) ||
        !checkdate((int)$parts[2], (int)$parts[3], (int)$parts[1])) {
        return false;
    }

    return $value;
}

$from_date = isset($_REQUEST['from_date']) && $_REQUEST['from_date'] !== ''
    ? leadLogExportDate($_REQUEST['from_date'])
    : '2020-01-01';

$to_date = isset($_REQUEST['to_date']) && $_REQUEST['to_date'] !== ''
    ? leadLogExportDate($_REQUEST['to_date'])
    : date('Y-m-d');

if ($from_date === false || $to_date === false || $from_date > $to_date) {
    ob_end_clean();
    http_response_code(400);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Select valid dates. From Date must be on or before To Date.');
}

visited(
    $_SERVER['REMOTE_ADDR'],
    'Visited:Lead Manager/Downloaded Call Activity Logs',
    $_SERVER['REQUEST_URI'],
    isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : ''
);

require_once('../config.php');

$company = mysql_real_escape_string($_SESSION['company']);

$qrytrans = "
    SELECT lead_id, user_id, date, comment, recording_url
    FROM lead_logs_trans
    WHERE company = '$company'
      AND date >= '$from_date 00:00:00'
      AND date <= '$to_date 23:59:59.999999'
      AND recording_url IS NOT NULL
      AND recording_url != ''
    ORDER BY date ASC, sno ASC
";

$result1 = mysql_query($qrytrans);
ob_end_clean();

if (!$result1) {
    error_log('Call_Activity_Logs export query failed: ' . mysql_error());
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Unable to download the report.');
}

$file_name = "Call_Activity_Logs_" . $from_date . "_to_" . $to_date . "_" . date('H-i-s') . ".xls";

header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=\"$file_name\"");
header("Pragma: no-cache");
header("Expires: 0");

function cleanData($str)
{
    $str = str_replace('"', '""', $str);
    return '"' . $str . '"';
}

echo cleanData("Lead ID") . "\t" .
     cleanData("Date & Time") . "\t" .
     cleanData("Call By") . "\t" .
     cleanData("Call Details") . "\t" .
     cleanData("Conversion Records") . "\n";

while ($rowtrans = mysql_fetch_array($result1)) {
    $comment = str_replace(
        array("<br>", "<br/>", "<br />", "\r", "\n", "\t"),
        " ",
        trim($rowtrans['comment'])
    );

    $datetime = !empty($rowtrans['date'])
        ? date('d-m-Y H:i:s', strtotime($rowtrans['date']))
        : '';
    $name = display_usernamebyuserid($rowtrans['user_id']);

    echo cleanData($rowtrans['lead_id']) . "\t" .
         cleanData($datetime) . "\t" .
         cleanData($name) . "\t" .
         cleanData($comment) . "\t" .
         cleanData($rowtrans['recording_url']) . "\n";
}

exit;
