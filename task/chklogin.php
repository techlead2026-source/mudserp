
<?php 
require_once('../config.php');

	// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

 // Connects to your Database 

// $check = mysqli_query("SELECT * FROM user WHERE userid like '".$_SESSION['user_id']."' and (level='admin' or level='admin_right') limit 0,1")or die(mysqli_error());
 $check = mysqli_query($conn,"SELECT * FROM user WHERE userid like '".$_SESSION['user_id']."' limit 0,1")or die(mysqli_error($conn));



 //Gives error if user dosen't exist

 $check2 = mysqli_num_rows($check);

 if ($check2 == 0) {

 echo "<script language=javascript>alert('please login to continue')</script>";
echo "<script language=javascript>window.location = '../index.php'</script>";
//write('invalid user login attempt by'. $_POST['id'].'');
 				}
 else{
      $info = mysqli_fetch_assoc( $check );

 //print_r($info);
//gives error if the password is wrong
if ($_SESSION['id_lock'] != md5($info['password'])) {
    //echo '1';
 //echo "<script language=javascript>alert('incorrect username/password')</script>";
echo "<script language=javascript>window.location = '../index.php'</script>";
 	}
else
{
	$qry_exp = "select acc_exp from licence_info where company='".$_SESSION['company']."' limit 1";
	$rs_exp = mysqli_query($conn,$qry_exp);
	
	while($row_exp = mysqli_fetch_array($rs_exp))
	{
		$exp_date = $row_exp['acc_exp'];
	}
	if($exp_date >= date("Y-m-d"))
	{
	if($info['task_m']=='yes')
	{
		
		
		
    $val=1;
	}
	else{
		echo "<script language=javascript>alert('Access to this module is disabled . Pls contact Administrator.');history.back();</script>";
		}
	}
	else {
		echo '<script>alert ("Sorry!! Plz buy license for this service.");history.back();</script>';
	}
}
 }  


function has_permissions($permissionss){ 
	$conn = $GLOBALS['conn'];
	// return true;
	$querys = "SELECT permissions FROM user_permissions WHERE user_id = '" . $_SESSION['user_sno'] . "'";
	$rs_selects = mysqli_query($conn,$querys) or die(mysqli_error($$conn));;

	$rows = mysqli_fetch_assoc($rs_selects);
	
	if(!empty($rows)){
		$permissions_arrayss = explode(',',$rows['permissions']);
	}else{
		$query = "SELECT permissions FROM user_permissions WHERE user_id = '0'";
		$rs_select = mysqli_query($conn,$query) or die(mysqli_error($conn));;
		$row = mysqli_fetch_assoc($rs_select);
		$permissions_arrayss = explode(',',$row['permissions']);
	}
	if (in_array($permissionss,$permissions_arrayss) || ($_SESSION['level'] == 'admin') || ($_SESSION['level'] == 'admin_right')) {
		return true; 
	} else {
		return false;  
	}
} 
                                
                                ?>


