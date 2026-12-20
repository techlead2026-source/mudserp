<?php 
include_once('chklogin.php');

$get_sno_decode = $_REQUEST['id'];
$company = base64_decode($_REQUEST['company'], TRUE);

set_time_limit(60);

ob_start();
$page = "all_pdf/pro_pdf_file.php";
include($page); // This may contain required variables for $html

$qrytransv = "SELECT * FROM template_stage2 
              WHERE company_id='" . $_SESSION['company_id'] . "' 
              AND ticket_id = '" . $_GET['id'] . "' 
              AND download_type = '" . $_GET['t'] . "' 
              AND stage = '" . $_GET['type'] . "' 
              ORDER BY id DESC";

$rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
$rowtransv1 = mysql_fetch_array($rstransv);

// Prepare HTML content
$html = '
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Calibri, sans-serif; font-size: 16px; line-height: 1.5; }
    </style>
</head>
<body>' . $rowtransv1['text'] . '</body>
</html>';

// Replace page breaks for Word
$html = str_replace('<!-- pagebreak -->', '<br style="page-break-after:always;">', $html);

ob_end_clean();

// Set headers to force download as .doc
header("Content-type: application/vnd.ms-word");
header("Content-Disposition: attachment;Filename=Agreement_Letter.doc");
echo $html;
exit;
?>
