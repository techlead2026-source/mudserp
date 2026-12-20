<?php
require_once('./config.php');
session_start();


$query11="update user set last_login_time='0000-00-00 00:00:00',session_id=''  where sno='".$_SESSION['user_sno']."' and company_id='".$_SESSION['company_id']."' and company='".$_SESSION['company']."'";
mysql_query($query11, $db) or die (mysql_error($db));  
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
session_destroy();

?>
