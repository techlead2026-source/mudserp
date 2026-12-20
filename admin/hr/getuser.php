<!DOCTYPE html>
<html>
<head>

</head>
<body>

<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 mysql_* compat */
$q = intval($_REQUEST['q']); 
$con = mysql_connect('localhost','goodpickborg','goodpick@123');
if (!$con) {
    die('Could not connect: ' . mysql_error($con));
}

mysql_select_db("goodpickborg",$con);

		$qryacc_n="select * from account_name WHERE type = '".$q."'";
      $rsacc_n = mysql_query($qryacc_n,$con) or die (mysql_error($con));
      $acc_n='';
	  while($rowacc_n = mysql_fetch_assoc($rsacc_n))
      {
          $acc_n.='<option title="'.$rowacc_n['tooltip'].'" value="'.$rowacc_n['name'].'">'.$rowacc_n['name'].'</option>';
	  }

$sql="SELECT * FROM account_name WHERE type = '".$q."'";
$result = mysql_query($sql,$con);
echo $acc_n;

mysql_close($con);
?>
</body>
</html>
