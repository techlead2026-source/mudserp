<!DOCTYPE html>
<html>
<head>

</head>
<body>

<?php
include_once('chklogin.php');
	if ($val==1)
     {
$q = intval($_REQUEST['q']);

    	$qryacc_n="select * from account_name WHERE type = '".$q."'";
      $rsacc_n = mysql_query($qryacc_n,$db) or die (mysql_error($db));
      $acc_n='<option style="font-weight:bold;" value="%%">-- Account Name --</option>';
	  while($rowacc_n = mysql_fetch_assoc($rsacc_n))
      {
          $acc_n.='<option style="font-weight:bold;" title="'.$rowacc_n['tooltip'].'" value="'.$rowacc_n['name'].'">'.$rowacc_n['name'].'</option>';
	  }

$sql="SELECT * FROM account_name WHERE type = '".$q."'";
$result = mysql_query($sql,$db);
echo $acc_n;

mysql_close($db);
}
?>
</body>
</html>

