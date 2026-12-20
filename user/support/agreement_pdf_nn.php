<?php 
include_once('chklogin.php');
 
$get_sno_decode = $_REQUEST['id'];
$company = base64_decode($_REQUEST['company'], TRUE);        

// Fetch SLA HTML content from DB
include("../config.php"); // Make sure DB connection is included

$qrytransv = "SELECT * FROM support_sla WHERE company_id='{$_SESSION['company_id']}' AND sno = '{$get_sno_decode}'";
$rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
$rowtransv1 = mysql_fetch_array($rstransv);

// Set headers to download as Word document
header("Content-type: application/vnd.ms-word");
header("Content-Disposition: attachment;Filename=Agreement_Letter.doc");
header("Pragma: no-cache");
header("Expires: 0");

// Start outputting Word-readable HTML
?>
<html>
<head>
    <meta charset="utf-8">
    <title>Agreement Letter</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 8px; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
<?php
echo $rowtransv1['sla']; // This should contain your agreement HTML
?>
</body>
</html>
