<?php
include_once('chklogin.php');      
$abc = $_REQUEST['id'];
header("Content-Type: application/json;charset=utf-8"); 
$qrytrans="select * from services where service='".$abc."' and company='".$_SESSION['company']."'";
$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
while ($rowtrans = mysql_fetch_array($rstrans))
{
    $hsn=$rowtrans['sac'];
 echo json_encode(array('hsn'=>$hsn,'uom'=>''));  
}
if(empty($rowtrans))
{
  $qrytrans1="select * from products where product='".$abc."' and company='".$_SESSION['company']."'";
    $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
    while ($rowtrans1 = mysql_fetch_array($rstrans1))
    {
      $hsn= $rowtrans1['hsn'];  
      $uom= $rowtrans1['uom'];  
      echo json_encode(array('hsn'=>$hsn,'uom'=>$uom));
    }  
} 
