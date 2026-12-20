<?php
session_start();
$hour = time()-3600; 


setcookie('user_id', "", time()-3600); 
setcookie('id_lock',"", time()-3600); 
setcookie('id',"", time()-3600);
unset($_SESSION); 
$_SESSION = array(); 
echo "<script language=javascript>alert('logged out Successfully');</script>";
echo "<script language=javascript>window.location = '../index.php'</script>";  
session_destroy();

?>
