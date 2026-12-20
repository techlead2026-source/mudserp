<?php
require_once './DBConnector.php';
//$link=  DBConnector::connect();

//echo $_REQUEST['to'];
session_start();
$rollno=$_SESSION['rollno'];
$to=$_REQUEST['to'];
$sql="SELECT * FROM `user` where sno ='".$to."' limit 1";
$result=  mysql_query($sql);
$numCount = mysql_num_rows($result);
$data = "";

//=======================start update status of seen msgs======
//$qry_update = "UPDATE `chat` SET msgonstatus=1 WHERE msgonstatus=0 AND `from`='".$to."' AND `to`='".$rollno."'  AND `msgfrom`='adminToTeacher'";
$qry_update = "UPDATE goodpickborg_chat.`chat` SET msgonstatus=1 WHERE msgonstatus=0 AND `from`='".$to."' AND `to`='".$rollno."'  AND ((`msgfrom` = 'adminToTeacher') or (`msgfrom` = 'teacherToAdmin') or (`msgfrom` = 'teacher'))";
mysql_query($qry_update);
//=======================End update status of seen msgs======

if($numCount == 1){
	$row = mysql_fetch_assoc($result);
		echo "( ".$row['name']." )";


}
else{
	echo "double entry ";
}


?>