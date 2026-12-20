<?php
include_once('chklogin.php');      
header("Content-Type: application/json;charset=utf-8");   
$abc = $_REQUEST['id'];

$qrytrans="select * from user where lic_key='".$abc."' and user_status!='Disabled' and company='".$_SESSION['company']."'";
$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db)); 
$num=  mysql_num_rows($rstrans);
if ($num==0)
{
    $qrytrans="select * from user_license_info where lic_key='".$abc."' and expired_date>now() and status='Unused' and company='".$_SESSION['company']."'";
    $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
    $num1=  mysql_num_rows($rstrans);
    while ($rowtrans = mysql_fetch_array($rstrans))
    {
      $json['sts']=$rowtrans['expired_date'];  
    }
    if($num1==0)
    {
    $json['sts'] ="FALSE";   
    $json['val'] ="Not Matched License Key";   
    }
}
else{
   $json['sts']='FALSE'; 
   $json['val'] ="Already Used License Key"; 
}
echo json_encode($json); 