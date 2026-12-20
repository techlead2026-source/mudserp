<?php
require_once('../../config.php');
header("Content-Type: application/json;charset=utf-8"); 
$company=$_REQUEST['company'];
$qrycat="select * from pr_category where company='".$company."'";
$rscat = mysql_query($qrycat) or die (mysql_error($db));
$cat = array();
while($rowcat = mysql_fetch_assoc($rscat))
{
  $cat[]=array('category_name'=>$rowcat['name']);
}
echo json_encode($cat);