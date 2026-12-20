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
		//$qrypro="select distinct product from products WHERE category = '".mysqli_real_escape_string($db, $q)."' and company='".mysqli_real_escape_string($db, $_SESSION['company'])."'";
		$qrypro="select distinct product from products WHERE category = '".mysqli_real_escape_string($db, $q)."' and company='".mysqli_real_escape_string($db, $_SESSION['company'])."' order by product";
	 $rspro = mysqli_query($db, $qrypro) or die (mysqli_error($db));
      $pro='<option value="">Select Product/Service</option>';
	  while($rowpro = mysqli_fetch_assoc($rspro))
      {
          $pro.='<option value="'.$rowpro['product'].'">'.$rowpro['product'].'</option>';
	  }
	
	//$qryser="select distinct service from services WHERE category = '".mysqli_real_escape_string($db, $q)."' and company='".mysqli_real_escape_string($db,  $_SESSION['company'])."'";
      $qryser="select distinct service from services WHERE category = '".mysqli_real_escape_string($db, $q)."' and company='".mysqli_real_escape_string($db,  $_SESSION['company'])."' order by service";
	  $rsser = mysqli_query($db, $qryser) or die (mysqli_error($db));
      
	  while($rowser = mysqli_fetch_assoc($rsser))
      {
          $pro.='<option value="'.$rowser['service'].'">'.$rowser['service'].'</option>';
	  }

echo $pro;

mysqli_close($db); 
	 }
	 
?>
</body>
</html>
