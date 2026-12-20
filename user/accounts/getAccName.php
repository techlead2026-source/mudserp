<!-- Page created by Deepak Jangir, on 04-Sep-2015 -->
<?php
require_once('../config.php');
$q = intval($_REQUEST['q']);

	
	  $type1='<option value="">Select Account Type</option>';
	  if($q==25)
	  {
		$type1.='<option value="10">Equity</option>';
	  }
	  else
	  {
	    $type1.='<option value="18">Bank</option><option value="19">Cash in hand</option>';
	  }
echo $type1;
?>

