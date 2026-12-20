<?php
require('chklogin.php');
 visited($_SERVER['REMOTE_ADDR'], 'Visited:Support/Logged out ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
 $query11="update customer  set userstatus='0' where sno='".$_SESSION['rollno']."' and company_id='".$_SESSION['company_id']."' and company_id='".$_SESSION['company_id']."'";
mysql_query($query11, $db) or die (mysql_error($db));  
$redUrl = $_SESSION['red_url'];
$hour = time()-3600; 
setcookie('user_id', "", time()-3600); 
setcookie('id_lock',"", time()-3600); 
setcookie('id',"", time()-3600);




echo "<script language=javascript>alert('logged out Successfully');</script>";
echo "<script language=javascript>window.location = 'https://mudserp.co.in//support/'</script>"; 
unset($_SESSION); 
$_SESSION = array();  
session_destroy();

?>
