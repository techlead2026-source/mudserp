<?php
require_once('../config.php');
//$q = intval($_REQUEST['q']);
$q = $_REQUEST['q'];
$type='<option value="">Select Transaction Sub-Type</option>';

if($q == 'Deposit')
{
    $type.='<option title="" data-id="21" value="Cash in hand">Cash in hand</option>';
}
else{
   $sub = array();
$qryacc_n1="select * from account_type WHERE account_sub_type = '".$q."'";
$rsacc_n1 = mysql_query($qryacc_n1);
while($rowacc = mysql_fetch_assoc($rsacc_n1))
 {
    $sub[] = $rowacc['sno'];
 }
 
// print_r($sub);
$qryacc_n="select * from account_name WHERE type in (". implode(',', $sub).") ORDER BY `account_name`.`name` ASC";
      $rsacc_n = mysql_query($qryacc_n);
      
	  while($rowacc_n = mysql_fetch_assoc($rsacc_n))
      {
          $type.='<option title="'.$rowacc_n['tooltip'].'" data-id="'.$rowacc_n['type'].'" value="'.$rowacc_n['name'].'">'.$rowacc_n['name'].'</option>';
	  }

}
echo $type; 
?>

