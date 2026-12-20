<?php
require_once './DBConnector.php';
//DBConnector::connect();

session_start();
$msg=$_GET['msg'];
$to=$_GET['to'];
$rollno=$_SESSION['rollno'];
$date=date('d-m-y');


  $sql="SELECT userstatus from customer where sno = '".$to."'";
$res=  $conn->query($sql);
while ($row =  $res->fetch_assoc())
{
	$statusto = $row['userstatus'];
}
if($statusto == "1"){ $msgStatusTO = "1"; }else{ $msgStatusTO = "0"; }

/*
*selecting data from user admin for checking chat with admin or student
*/
$qry = "select level,company_id from user where sno = '".$to."'";
$rs = $conn->query($qry);
$row = $rs->fetch_assoc();

if($row['level']=='admin' && $row['company_id']==$_SESSION['company_id'])
{
//=======================start update status of seen msgs======
$qry_update = "UPDATE goodpickborg_chat.`chat` SET msgonstatus=1 WHERE msgonstatus=0 AND `from`='".$to."' AND `to`='".$rollno."'  AND `msgfrom`='adminToTeacher'";
$conn->query($qry_update);
//=======================End update status of seen msgs======
  
$sql="insert into goodpickborg_chat.chat values(NULL,'$date','$rollno','$to','$msg','0','teacherToAdmin',NULL)";
}
else{
//=======================start update status of seen msgs======
$qry_update = "UPDATE goodpickborg_chat.`chat` SET msgonstatus=1 WHERE msgonstatus=0 AND `from`='".$to."' AND `to`='".$rollno."'  AND `msgfrom`='student'";
$conn->query($qry_update);
//=======================End update status of seen msgs======

$sql="insert into goodpickborg_chat.chat values(NULL,'$date','$rollno','$to','$msg','0','teacher',NULL)";
}
//  echo $sql;
$result= mysql_query($sql);
$n=mysql_affected_rows();
print($n);
?>
