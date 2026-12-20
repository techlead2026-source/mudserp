<?php
require_once('../../config.php');
header("Content-Type: application/json;charset=utf-8"); 
$company_id=$_REQUEST['company_id'];
$qrycat="SELECT * FROM lead_status WHERE company_id=0 or company_id='".$company_id."'";
$rscat = mysql_query($qrycat) or die (mysql_error($db));
$status_list = array();
while($rowcat = mysql_fetch_assoc($rscat))
{
  $status_list[]=array('lead_status'=>$rowcat['name']);
}
echo json_encode($status_list);