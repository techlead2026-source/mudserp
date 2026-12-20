<?php
require_once('./config.php'); 

//$_SESSION['user_sno']=$user_sno;
//$_SESSION['user']=$xb;
//$_SESSION['user_id']=$xb;
//$_SESSION['id_lock']=$pass;
//$_SESSION['company']=$company;
//$_SESSION['company_id']=$company_id;
//$_SESSION['user_session']=$user_session;
  $qrytransv="select * from user where userid='".$_SESSION['user_id']."' and Md5(password)='".$_SESSION['id_lock']."'";
$rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
$rowre = mysql_fetch_assoc($rstransv);

$reset_pwd = $rowre['reset_pwd']; 

if($reset_pwd == '1'){
	$user = urlencode(base64_encode($_SESSION['user_id']));
echo "<script>
window.location.href='reset_pwd.php?u=".$user."';
</script>";
exit;
}
      
$query11="update user  set userstatus='1', session_id='".$_SESSION['user_session']."' ,last_login_time='".date('Y-m-d H:i:s')."' where sno='".$_SESSION['user_sno']."' and company_id='".$_SESSION['company_id']."' and company='".$_SESSION['company']."'";
mysql_query($query11, $db) or die (mysql_error($db));
//echo $rowre['level'];
//print_r($_SESSION['user_session']);



if($rowre['level']=='admin' || $rowre['level']=='admin_right')
		{
visited($_SERVER['REMOTE_ADDR'], 'Login into USMERP', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
echo "<script language=javascript>window.location = 'admin/index.php'</script>";        
        }
		elseif($rowre['level']=='user')
		{
visited($_SERVER['REMOTE_ADDR'], 'Login into USMERP', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
echo "<script language=javascript>window.location = 'user/index.php'</script>";        
        }
    	elseif($rowre['level']=='distributor')
		{
visited($_SERVER['REMOTE_ADDR'], 'Login into USMERP', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
echo "<script language=javascript>window.location = 'distributor/index.php'</script>";        
        }
		elseif($rowre['level']=='partner')
		{
visited($_SERVER['REMOTE_ADDR'], 'Login into USMERP', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
echo "<script language=javascript>window.location = 'partners/index.php'</script>";  
        }
		elseif($rowre['level']=='superadmin')
		{
visited($_SERVER['REMOTE_ADDR'], 'Login into USMERP', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
echo "<script language=javascript>window.location = 'superadmin/index.php'</script>";        
        }

?>
