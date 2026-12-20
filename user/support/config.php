<?php require_once __DIR__.'/../../db_config.php'; require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 mysql_* compat */
date_default_timezone_set('Asia/Calcutta');
session_start();
ignore_user_abort(true);
$ht=$_SERVER['HTTP_HOST'];
$iplp = gethostbyname($ht);
$db = db_connect_legacy('goodpickborg__gsumer');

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
        mysql_query($query, $db) or die (mysql_error($db));

}

/***************************************
 * BEGIN function for user activity logs
 ***************************************/


function leadofy_mail_api($api_key, $subject, $emails, $type, $template, $url, $sender_name, $sender_email){
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'http://bulkmail.smsby2.in/api.html');
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
        $payload = array(
                'api_key' => "YjMzYzNjMTE0MjgwZDg0YjdkNzNlNmM0YThhOTE0NDI=",
                'subject' => $subject,
                'sender_name' => $sender_name,
                'sender_email' => $sender_email,
                'emails' => $emails,
                'type' => $type,
                'template' => $template,
                'url' => $url
        );
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
        $response = curl_exec($ch);
        curl_close($ch);
}


?>