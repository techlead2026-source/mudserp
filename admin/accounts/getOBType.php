<?php
require_once('../config.php');
$q = intval($_REQUEST['q']);
        
        $type='<option value="">Select OB Sub-Type</option>';
	  if($q==1)
	  {
      $type.='<option value="1">Creditor(Cr)</option>';
      $type.='<option value="2">Debtor(Dr)</option>';
	  }
	  else if($q==3)
	  {
      $type.='<option value="5">Secured Loan</option>';
      $type.='<option value="6">Unsecured Loan</option>';
      }
	  else if($q==2)
	  {
      $type.='<option value="3">Less than 1 year</option>';
      $type.='<option value="4">More than 1 year</option>';
      }
echo $type;
?>

