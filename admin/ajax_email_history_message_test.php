<?php
ob_start();
include_once('chklogin.php');
ob_end_clean();

header('Content-Type: text/plain; charset=UTF-8');
header('Cache-Control: no-store');

$companyId = isset($_SESSION['company_id']) ? (int) $_SESSION['company_id'] : 0;
if (!isset($val) || $val != 1 || $companyId <= 0) {
    http_response_code(403);
    exit('You are not authorized to view this message.');
}

$sno = isset($_GET['sno']) && is_string($_GET['sno']) ? $_GET['sno'] : '';
if (!preg_match('/^[0-9]{1,20}$/D', $sno)) {
    http_response_code(400);
    exit('Invalid email message ID.');
}

$query = "SELECT message
          FROM mudsborg_email_history.email_history_test
          WHERE company_id = '$companyId' AND sno = $sno
          LIMIT 1";
$result = mysql_query($query, $db);
if (!$result) {
    error_log('Email history message query failed: ' . mysql_error($db));
    http_response_code(500);
    exit('Could not load this message. Please try again.');
}

$row = mysql_fetch_assoc($result);
mysql_free_result($result);
if (!$row) {
    http_response_code(404);
    exit('Email message not found.');
}

echo $row['message'];
