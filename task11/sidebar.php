 <?php 
$qry_currency = "select * from user where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
$comp_logo = "../admin/".$row_currency['company_logo'];   
//$comp_logo = str_replace('../', '', $comp_logo1);

include_once('../admin/menu/check_free_ac.php');
if($_SESSION['product_type']=='ERP'){
    include_once('../admin/menu/task_sidebar.php');
}else if($_SESSION['product_type']=='TASK'){
	include_once('../admin/menu/task_sidebar.php');
}else{
   include_once('../admin/menu/crm_sidebar.php');  
}
?>
