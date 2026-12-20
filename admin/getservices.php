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
		$qryser="select * from services WHERE category = '".$q."' and company='".$_SESSION['company']."'";
      $rsser = mysql_query($qryser,$db) or die (mysql_error($db));
      $ser='<option value="">-- Select Product/Service --</option>';
	  while($rowser = mysql_fetch_assoc($rsser))
      {
          $ser.='<option value="'.$rowser['service'].'">'.$rowser['service'].'</option>';
	  }
	  
	  $qrypro="select * from products WHERE category = '".$q."' and company='".$_SESSION['company']."'";
      $rspro = mysql_query($qrypro,$db) or die (mysql_error($db));
      while($rowpro = mysql_fetch_assoc($rspro))
      {
          $ser.='<option value="'.$rowpro['product'].'">'.$rowpro['product'].'</option>';
	  }


echo $ser;

mysql_close($db);
	 }
?>
</body>
</html>
