<?php
/**************************************
 * Begin selecting currency of company
 **************************************/
$qry_currency = "select currency from company_info where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysqli_query($qry_currency) or die (mysqli_error($db));
$row_currency = mysqli_fetch_assoc($rs_currency);
$currency = $row_currency['currency'];   
/**************************************
 * End selecting currency of company
 **************************************/
//if($_SERVER['HTTP_HOST']=='app.goodpickborg.in')
if($_SESSION['product_type']=='ERP'){
//    include_once('../menu/accounts_header.php');
    include_once('../menu/erp.php');
}else{
   include_once('../menu/crm.php');  
}
 ?>
 