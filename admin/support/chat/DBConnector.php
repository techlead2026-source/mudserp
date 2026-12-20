<?php require_once __DIR__.'/../../../mysql_compat.php'; /* PHP8 mysql_* compat */
include $_SERVER['DOCUMENT_ROOT']."/config.php";
 

//$db = mysql_connect($HOST, $USER, $PASS) or die (mysql_error($db));
$HOST = 'localhost';
$USER = 'gsumer';
$PASS = 'Kp_Sumer@09876';
$db = 'goodpickborg';
//$conn = mysqli_connect("localhost","goodpickborg","goodpick@123","goodpickborg");
$conn = mysqli_connect($HOST,$USER,$PASS,$db);// $conn connection
if (mysqli_connect_errno()){
	echo "Failed to connect to MySQL: " . mysqli_connect_error();
}
 
?>