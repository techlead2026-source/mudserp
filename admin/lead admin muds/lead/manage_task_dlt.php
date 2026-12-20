<?php
include_once('chklogin.php');
if ($val==1){visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/List Task/Deleted Task', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 		
if($_POST['datafor'] == 'rowdelete' )
{ 
$qry_trans="delete from task_details where sno='".$_REQUEST['id']."' and company_id='".$_SESSION['company_id']."'";
$exe_trans = mysql_query($qry_trans, $db) or die (mysql_error($db));echo "Task deleted successfully";}

}
?>
