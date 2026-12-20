<?php
//session_start();
require_once('config.php');
visited($_SERVER['REMOTE_ADDR'], 'Logout from USMERP', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

$qry4chat="UPDATE user SET userstatus='0' WHERE userid='".$_SESSION['user_id']."' and company_id='".$_SESSION['company_id']."'";
$res4chat = mysql_query($qry4chat, $db) or die (mysql_error($db));

$hour = time()-3600; 


setcookie('user_id', "", time()-3600); 
setcookie('id_lock',"", time()-3600); 
setcookie('id',"", time()-3600);

echo "<script language=javascript>alert('logged out Successfully');</script>";
if(!empty($_SESSION['red_url'])){
	$url = $_SESSION['red_url'];
        unset($_SESSION); 
$_SESSION = array(); 
	$_SESSION['red_url'] = '';
	echo "<script language=javascript>window.location.href = '$url'</script>";   
}else{
    unset($_SESSION); 
$_SESSION = array(); 
	echo "<script language=javascript>window.location = './index.php'</script>"; 
}
//unset($_SESSION); 
//$_SESSION = array(); 
//echo "<script language=javascript>window.location = './index.php'</script>";  
session_destroy();

?>
