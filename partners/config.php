<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 mysql_* compat */
date_default_timezone_set('Asia/Calcutta');
ini_set('session.gc_maxlifetime', 90);
session_start();
ignore_user_abort(true);
$ht=$_SERVER['HTTP_HOST'];
$iplp = gethostbyname($ht);
$HOST = 'localhost';
//$USER = 'birkhera';
//$PASS = 'Kp_G00d@210502';
$USER = "gsumer";
$PASS = "Kp_Sumer@09876";

$db = mysql_connect($HOST, $USER, $PASS) or die (mysql_error($db));
mysql_select_db('management', $db) or die (mysql_error($db));

/***************************************
 * BEGIN function for user Email API for  Send Mail 
 ***************************************/

function send_mail($message,$subject,$e_mail,$comp_mails)
{
    if($comp_mails=='') { $comp_mails = "noreply@goodpickborg.com"; }
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'http://demo1.salesboss.in/mail_api/index.php');
    curl_setopt($ch, CURLOPT_HEADER, FALSE);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE); 
    $payload = Array(
        'message' => $message,
        'subject' => $subject, 
        'email' => $e_mail,
        'comp_mails' => $comp_mails
    );
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
    $response = curl_exec($ch);
    curl_close($ch);  
//    echo "<script>alert('testt);</script>";
}

?>