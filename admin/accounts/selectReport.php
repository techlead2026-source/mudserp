<?php
require_once('../config.php');
$q = intval($_REQUEST['q']);
$qryacc_n="select * from acc_report_select WHERE report_type = '".$q."' ORDER BY `acc_report_select`.`id` ASC";
      $rsacc_n = mysql_query($qryacc_n);
      $type='<option value="">Select Report</option>';
	  while($rowacc_n = mysql_fetch_assoc($rsacc_n))
      {
          $type.='<option value="'.$rowacc_n['page_name'].'">'.$rowacc_n['report_name'].'</option>';
	  }
	  $type.='<option value="closing_balance_register.php">Closing Balance Register</option>';
echo $type;
?>

