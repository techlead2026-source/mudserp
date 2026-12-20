 <?php
/**************************************
 * Begin selecting currency of company
 **************************************/
$qry_currency = "select currency from company_info where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
$currency = $row_currency['currency'];   
/**************************************
 * End selecting currency of company
 **************************************/
//echo $_SESSION['product_type'];
//echo "KKR INDIA";
/*if($_SESSION['product_type']=='ERP'){
	//    include_once('../menu/lead_header.php');
    include_once('../menu/erp.php');
}else{
   include_once('../menu/crm.php');  
}*/
//echo "@@@@".$_SESSION['product_type'];
if($_SESSION['product_type']=='ERP'){
	//include_once('../menu/lead_header.php');
    include_once('../menu/erp.php');
}else if($_SESSION['product_type']=='DESK'){
	include_once('../menu/desk.php');
}else{
   include_once('../menu/crm.php');  
}
?>
 
         
       