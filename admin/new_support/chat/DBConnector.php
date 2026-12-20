<?php require_once __DIR__.'/../../../db_config.php'; require_once __DIR__.'/../../../mysql_compat.php'; /* PHP8 mysql_* compat */
include $_SERVER['DOCUMENT_ROOT']."/config.php";
 

//$db = mysqli_connect($HOST, $USER, $PASS) or die (mysqli_error($db));
$conn = db_connect_mysqli_proc('goodpickborg__gsumer');// $conn connection
if (mysqli_connect_errno()){
	echo "Failed to connect to MySQL: " . mysqli_connect_error();
}
 
?>