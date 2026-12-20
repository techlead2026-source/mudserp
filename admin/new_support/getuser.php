<!DOCTYPE html>
<html>
<head>

</head>
<body>

<?php

$q = $_REQUEST['q'];
$r = $_REQUEST['r'];

include_once('chklogin.php');
	if ($val==1)
     {
	 $qry_user="select userid, name,display_username from user where (level='user' or level='admin' or level='admin_right') and department='".$q."' and esc_lvl='".$r."' and user_status='Active' and company='".$_SESSION['company']."'";
$rs_user=  mysqli_query($db, $qry_user);
$user='<option>Select User</option>';
while($row_user=  mysqli_fetch_array($rs_user))
{
   $user .='<option value='.$row_user['userid'].'>'.$row_user['display_username'].'</option>'; 
}

echo $user;

	 }
	 
?>
</body>
</html>
