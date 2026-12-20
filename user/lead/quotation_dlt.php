<?php
include_once('chklogin.php');
if ($val==1){visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/List Quote/Deleted Quotation', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 		
if($_POST['datafor'] == 'rowdelete' )
{
$qry_cus="delete from lead_quotecus where q_no='".$_POST['id']."' and company='".$_SESSION['company']."'";
$exe_cus = mysql_query($qry_cus, $db) or die (mysql_error($db));
$qry_pro="delete from lead_quotepro where sno='".$_POST['id']."' and company='".$_SESSION['company']."'";
$exe_pro = mysql_query($qry_pro, $db) or die (mysql_error($db));
$qry_trans="delete from lead_quotepro_trans where q_id='".$_POST['id']."' and company='".$_SESSION['company']."'";
$exe_trans = mysql_query($qry_trans, $db) or die (mysql_error($db));echo "Quotation deleted successfully";}}
?>
