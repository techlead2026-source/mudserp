<?php
require_once('../config.php');
$q = intval($_REQUEST['q']);
$qryacc_n="select * from account_name WHERE type = '".$q."'";
      $rsacc_n = mysql_query($qryacc_n);
      $type='<option value="">Select Transaction Sub-Type</option>';
	  while($rowacc_n = mysql_fetch_assoc($rsacc_n))
      {
          $type.='<option title="'.$rowacc_n['tooltip'].'" value="'.$rowacc_n['name'].'">'.$rowacc_n['name'].'</option>';
	  }
echo $type;
?>

