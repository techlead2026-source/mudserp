<?php
$hour = time()-3600; 
setcookie('user_id', "123", time()-3600); 
setcookie('id_lock',"132", time()-3600); 
setcookie('id',"132", time()-3600); 
echo "<script language=javascript>window.location = '../logout.php'</script>";   
?>
