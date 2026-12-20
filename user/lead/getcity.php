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
		$qrycty="select * from cities WHERE state_id = '".$q."'";
      $rscty = mysql_query($qrycty,$db) or die (mysql_error($db));
      $cty='<option value="">Select City</option>';
	  while($rowcty = mysql_fetch_assoc($rscty))
      {
          $cty.='<option value="'.$rowcty['name'].'">'.$rowcty['name'].'</option>';
	  }

$cty .='<option>Others</option>';
echo $cty;

mysql_close($db);
	 }
?>
</body>
</html>
