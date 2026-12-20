<!DOCTYPE html>
<html>
<head>

</head>
<body>

<?php

$q = $_REQUEST['q'];

include_once('chklogin.php');
	if ($val==1)
     {
		$qrypro="select * from products WHERE category = '".mysql_real_escape_string($q)."' and company='".mysql_real_escape_string($_COOKIE['company'])."'";
      $rspro = $conn->query($qrypro);
      $pro='<option value="">-- Select Product/Service --</option>';
	  while($rowpro = $rspro->fetch_assoc())
      {
          $pro.='<option value="'.$rowpro['product'].'">'.$rowpro['product'].'</option>';
	  }
	
	$qryser="select * from services WHERE category = '".mysql_real_escape_string($q)."' and company='".mysql_real_escape_string($_COOKIE['company'])."'";
      $rsser = $conn->query($qryser);
      
	  while($rowser = $rsser->fetch_assoc())
      {
          $pro.='<option value="'.$rowser['service'].'">'.$rowser['service'].'</option>';
	  }

echo $pro;

	 }
	 
?>
</body>
</html>
