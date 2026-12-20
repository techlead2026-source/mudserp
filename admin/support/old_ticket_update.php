<!DOCTYPE html>
<?php
include_once('../../config.php');
// if ($val == 1) {

   
	$qrycat="update stage_master_status set  cust_id = '".$_REQUEST['ticket_id']."' where id='".$_REQUEST['sno']."' ";

    echo $qrycat;
	$rscat = mysql_query($qrycat) or die (mysql_error($db));


    die;

  