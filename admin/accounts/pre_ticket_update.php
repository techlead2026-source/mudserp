<?php
    include_once('chklogin.php');
  if ($val==1){
  

      $id = $_REQUEST['id'];
      $ticket_id = $_REQUEST['ticket_id'];
    $queryck="update proforma_pre set ticket_id = '".$ticket_id."' where sno = '".$id."' ";
    $rstrans = mysql_query($queryck, $db) or die (mysql_error($db));
  


// print_r($sh);
  }
?>