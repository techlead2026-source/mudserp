<?php
session_start();
$config_link = $_SERVER['DOCUMENT_ROOT'];
   $config_link .= "/config.php";
//   echo $path_link;
   include_once($config_link);
$customer_name = $_REQUEST['customer_name'];
$ctype = $_REQUEST['ctype'];
$total_inv_cnt=1;
if($ctype =='proforma'){
   $qry_inv_cnt='select * from proforma_invoice where invoice_to="'.$customer_name.'" and company="'.$_SESSION['company'].'"';
    $rs_inv_cnt = mysql_query($qry_inv_cnt, $db) or die (mysql_error($db));
    $total_inv_cnt += mysql_num_rows($rs_inv_cnt);
    echo "000".$total_inv_cnt; 
}else{
   $qry_inv_cnt='select * from invoice where invoice_to="'.$customer_name.'" and company="'.$_SESSION['company'].'"';
    $rs_inv_cnt = mysql_query($qry_inv_cnt, $db) or die (mysql_error($db));
    $total_inv_cnt += mysql_num_rows($rs_inv_cnt);
    echo "000".$total_inv_cnt; 
}

