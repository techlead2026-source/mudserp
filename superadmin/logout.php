<?php
require_once('../config.php');
visited($_SERVER['REMOTE_ADDR'], 'Logout from USMERP', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
$hour = time()-3600; 
setcookie('user_id', "123", time()-3600); 
setcookie('id_lock',"132", time()-3600); 
setcookie('id',"132", time()-3600); 
unset($_SESSION); 
$_SESSION = array(); 
echo "<script language=javascript>alert('logged out Successfully');</script>";
echo "<script language=javascript>window.location = '../index.php'</script>"; 
session_destroy();  
?>
