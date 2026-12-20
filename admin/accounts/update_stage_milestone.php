<?php
    include_once('chklogin.php');
  if ($val==1){
  

      $id = $_REQUEST['id'];
      $stage_value = $_REQUEST['stage_value'];
    $queryck="update proforma_pre set milestone_stage = '".$stage_value."' where sno = '".$id."' ";
    $rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
  


// print_r($sh);
  }
?>