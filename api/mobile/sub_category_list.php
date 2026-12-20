<?php
require_once('../../config.php');
header("Content-Type: application/json;charset=utf-8"); 
$company=$_REQUEST['company'];
$category=$_REQUEST['category'];
$cat = array();
$qryser="select * from services WHERE category = '".$category."' and company='".$company."'";
$rsser = mysql_query($qryser,$db) or die (mysql_error($db));
    while($rowser = mysql_fetch_assoc($rsser))
    {
        $cat[]=array('sub_category'=>$rowser['service']);
    }

$qrypro="select * from products WHERE category = '".$category."' and company='".$company."'";
$rspro = mysql_query($qrypro,$db) or die (mysql_error($db));
    while($rowpro = mysql_fetch_assoc($rspro))
    {
        $cat[]=array('sub_category'=>$rowpro['product']);
    }

 if(!empty($cat)){
  echo json_encode($cat);   
 }else{
      $cat[]=array('sub_category'=>'');
      echo json_encode($cat); 
 }
