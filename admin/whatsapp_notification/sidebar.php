<?php 
$qry_currency = "select * from user where level='admin' and company_id='".$_SESSION['company_id']."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
//$comp_logo1 = $row_currency['logo'];   
//$comp_logo = str_replace('../', '', $comp_logo1);
$comp_logo = $row_currency['company_logo']; 

include_once('menu/check_free_ac.php');
if($_SESSION['product_type']=='ERP'){
    include_once('menu/erp_sidebar.php');
}else if($_SESSION['product_type']=='DESK'){
	include_once('menu/desk_sidebar.php');
}else if($_SESSION['product_type']=='TASK'){
	include_once('menu/task_sidebar.php');
}else if($_SESSION['product_type']=='SCM'){
	include_once('../user/menu/scm_sidebar.php');
}else{
   include_once('menu/crm_sidebar.php');  
}
?>
    