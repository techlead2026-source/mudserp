<?php
include_once('chklogin.php');
    $product_name = $_REQUEST['product_name'];
    $qryinv_trns="select * from products where product='".$product_name."' and company='".$_SESSION['company']."'";
    $rsinv_trns = mysql_query($qryinv_trns) or die (mysql_error($db)); 
    $num_rows = mysql_num_rows($rsinv_trns);
    if($num_rows>0)   
        {
        $json =array('respo'=>'true');
        }
        else{    $json =array('respo'=>'false');
        
        }
    header('Content-Type: application/json');
    echo json_encode($json,true);