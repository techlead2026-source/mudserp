<?php
session_start();
$config_link = $_SERVER['DOCUMENT_ROOT'];
$config_link .= "/config.php";
include_once($config_link);
$customer_id = $_REQUEST['customer_id'];
$qrypro="select * from customer where sno='".$customer_id."' and company='".$_SESSION['company']."'";
$rspro = mysql_query($qrypro) or die (mysql_error($db));
$sh='';
while($rowpro = mysql_fetch_assoc($rspro))
{
    $sh= $rowpro['shipped_to'];
} 
echo $sh;

