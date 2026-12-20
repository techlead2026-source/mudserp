<?php
include_once('chklogin.php');      
$abc = $_REQUEST['id']; 
if(empty($rowtrans))
{
  $qrytrans1="select * from products where sno='".$abc."' and company='".$_SESSION['company']."'";
    $rstrans1 = mysql_query($qrytrans1, $db) or die (mysql_error($db));
    while ($rowtrans1 = mysql_fetch_array($rstrans1))
    {
      echo $rowtrans1['hsn'];  
    }  
} 
