<?php
require_once('../../config.php');
header("Content-Type: application/json;charset=utf-8"); 
$company_id=$_REQUEST['company_id'];
$qrycat="SELECT * FROM lead_source WHERE company_id=0 or company_id='".$company_id."'";
$rscat = mysql_query($qrycat) or die (mysql_error($db));
$source_list = array();
while($rowcat = mysql_fetch_assoc($rscat))
{
  $source_list[]=array('source_name'=>$rowcat['name']);
}
echo json_encode($source_list);