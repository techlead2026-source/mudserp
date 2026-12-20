<?php
require_once './DBConnector.php';
//DBConnector::connect();
$msg=urldecode($_GET['msg']);
$to=$_GET['to'];
//print($msg ." " .$to);
session_start();
//print($_SESSION['name']." ".$_SESSION['rollno']);
$rollno=$_SESSION['rollno'];
$date=date('d-m-y');
//print($date);

//=======================start update status of seen msgs======
  $qry_update = "UPDATE goodpickborg_chat.`chat` SET msgonstatus=1 WHERE msgonstatus=0 AND `from`='".$to."' AND `to`='".$rollno."'  AND `msgfrom`='teacher'";
$conn->query($qry_update);
//=======================End update status of seen msgs======

$sql    ="SELECT userstatus from user where sno = '".$to."'";
$res    =$conn->query($sql);
while ($row =  $res->fetch_assoc()){
	$statusto = $row['userstatus'];
}
if($statusto == "1"){ $msgStatusTO = "1"; }else{ $msgStatusTO = "0"; }


$sql="insert into goodpickborg_chat.chat values(NULL,'$date','$rollno','$to','$msg','0','student',NULL)";
$result= mysql_query($sql);
$n=mysql_affected_rows();
print($n);
?>
