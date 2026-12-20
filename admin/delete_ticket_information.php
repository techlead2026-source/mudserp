<?php
session_start();
ignore_user_abort(true);
include_once('config.php');
$field_sno = $_REQUEST['field_sno'];
$customer = $_REQUEST['customer'];
$dat_table ='add_ticket_information';
$page_re='add_ticket_information.php';
if($customer){
    $dat_table ='add_ticket_information';
    $page_re='add_customer_ticket.php';
}
if($field_sno){
    $qrytrans="delete from  $dat_table where sno='".$field_sno."'";
    $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db)); 
      
    print'<script>alert ("Deleted Successfully");</script>'; 
    echo "<script language=javascript>window.location = '$page_re?p=1'</script>"; 

 visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Delete Extra Field Sno '.$field_sno, $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 
	 
}else{
   print'<script>alert ("Field ID does not exist");</script>'; 
    echo "<script language=javascript>window.location = '$page_re?p=1'</script>"; 
 
}