<?php require_once __DIR__.'/../../db_config.php'; require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 mysql_* compat */
date_default_timezone_set('Asia/Calcutta');
session_start();
ignore_user_abort(true);
$ht=$_SERVER['HTTP_HOST'];
$iplp = gethostbyname($ht);
$db = db_connect_mysqli_proc('goodpickborg__gsumer') or die(mysqli_connect_error());

$conn = db_connect_mysqli('goodpickborg__gsumer');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 

/***************************************
 * BEGIN function for user activity logs
 ***************************************/
function visited($ip, $action, $page, $redirect)

{
global $db;
        $query = "INSERT INTO `user_activity`(`ip_address`,`user_id`,`company_id`,`action_performed`,`page_visited`,`redirect_from`) VALUES ('".$ip."', '".$_SESSION['user_id']."', '".$_SESSION['company_id']."', '".$action."', '".$page."', '".$redirect."')";
//echo $query;
        mysqli_query($db, $query) or die (mysqli_error($db));

}

/***************************************
 * BEGIN function for user activity logs
 ***************************************/


?>