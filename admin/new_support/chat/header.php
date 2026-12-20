 <?php
/**************************************
 * Begin selecting currency of company
 **************************************/
$qry_currency = "select currency from company_info where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysqli_query($db, $qry_currency) or die (mysqli_error($db));
$row_currency = mysqli_fetch_assoc($rs_currency);
$currency = $row_currency['currency'];   
/**************************************
 * End selecting currency of company
 **************************************/
 
/************Get user data by key **************/
function logged_userdata($key){ 
	$db = $GLOBALS['db'];
	// return true;
	$querys = "SELECT $key FROM user WHERE sno = '" . $_SESSION['user_sno'] . "'";
	$rs_selects = mysqli_query($db,$querys) or die(mysqli_error($db));;

	$row = mysqli_fetch_assoc($rs_selects);
	
	return $row[$key];
}
/************Get user data by key **************/
 
function has_permissions($permissionss){ 
	$db = $GLOBALS['db'];
	// return true;
	$querys = "SELECT permissions FROM user_permissions WHERE user_id = '" . $_SESSION['user_sno'] . "'";
	$rs_selects = mysqli_query($db,$querys) or die(mysqli_error($db));;

	$rows = mysqli_fetch_assoc($rs_selects);
	
	if(!empty($rows)){
		$permissions_arrayss = explode(',',$rows['permissions']);
	}else{
		$query = "SELECT permissions FROM user_permissions WHERE user_id = '0'";
		$rs_select = mysqli_query($db,$query) or die(mysqli_error($db));;
		$row = mysqli_fetch_assoc($rs_select);
		$permissions_arrayss = explode(',',$row['permissions']);
	}
	if (in_array($permissionss,$permissions_arrayss) || ($_SESSION['level'] == 'admin') || ($_SESSION['level'] == 'admin_right')) {
		return true; 
	} else {
		return false;  
	}
}
//echo $_SESSION['product_type'];
//echo "KKR INDIA";
if($_SESSION['product_type']=='ERP'){
//    include_once('../menu/lead_header.php');
    include_once('../../menu/erp.php');
}else{
   include_once('../../menu/crm.php');  
}
?>
 
         
       