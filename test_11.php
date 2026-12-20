<?php require_once __DIR__.'/mysql_compat.php'; /* PHP8 mysql_* compat */
$HOST = 'localhost';
$USER = 'gsumer';
$PASS = 'Kp_Sumer@09876';

$db = mysql_connect($HOST, $USER, $PASS) or die (mysql_error($db));
mysql_select_db('mudsborg', $db) or die (mysql_error($db));


$qrytrans = "SELECT emails FROM `sm_campaign` WHERE id_hash = '2ba887fc7d11e7af78d14ea79d059888'";
$rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
while ($rowtrans = mysql_fetch_array($rstrans)) {
    $myString = $rowtrans['emails'];
}

echo "<hr>";

$qrytrans = "SELECT email FROM `sm_campaign_email` WHERE `camp_id` = '2ba887fc7d11e7af78d14ea79d059888'";
$rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
while ($rowtrans = mysql_fetch_array($rstrans)) {
    $emailss[] =  $rowtrans['email'];
}

$myArray = explode(',', $myString);

$arraDiff = array_diff($myArray, $emailss);

print_r($arraDiff);



