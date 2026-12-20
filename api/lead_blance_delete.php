<?php

require_once "../config.php";
// $date = date('Y-m-d H:i:s', strtotime('-5 minutes'));
$date = date("Y-m-d H:i:s");

$sql5 =
    "select * from assign_lead_autoo WHERE Balance <  '0' or Balance = '0' "; 
($checkProduct = mysql_query($sql5)) or die(mysql_error());
$checkProduct1 = mysql_num_rows($checkProduct);

while ($info = mysql_fetch_array($checkProduct)) {

$sql = "DELETE FROM assign_lead_autoo WHERE id='".$info['id']."'";
$result1=  mysqli_query($conn, $sql);

}