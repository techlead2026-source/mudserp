<?php

include_once('head.php');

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
if($_SESSION['product_type']=='ERP'){
    include_once('menu/erp.php');
}else if($_SESSION['product_type']=='DESK'){
    include_once('menu/desk.php');
}else if($_SESSION['product_type']=='TASK'){
    include_once('menu/task.php');
}else if($_SESSION['product_type']=='SCM'){
    include_once('menu/scm.php');
}else{
   include_once('menu/crm.php');  
}
?>
 