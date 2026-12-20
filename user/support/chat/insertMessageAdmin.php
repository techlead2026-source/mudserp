<?php require_once __DIR__.'/../../../mysql_compat.php'; /* PHP8 mysql_* compat */
require_once './DBConnector.php';
//DBConnector::connect();

session_start();
$msg=$_GET['msg'];
$to=$_GET['to'];
$rollno=$_SESSION['rollno'];
$date=date('d-m-y');
/*
$conn = mysqli_connect("localhost","root","","eduerp");// $conn connection
if (mysqli_connect_errno()){
	echo "Failed to connect to MySQL: " . mysqli_connect_error();
}
*/
//=======================start update status of seen msgs======
$qry_update = "UPDATE goodpickborg_chat.`chat` SET msgonstatus=1 WHERE msgonstatus=0 AND `from`='".$to."' AND `to`='".$rollno."'  AND `msgfrom`='adminToTeacher'";
$conn->query($qry_update);
//=======================End update status of seen msgs======


$sql="SELECT userstatus from user where sno = '".$to."'";
$res=  $conn->query($sql);
while ($row =  $res->fetch_assoc())
{
	$statusto = $row['userstatus'];
}
if($statusto == "1"){ $msgStatusTO = "1"; }else{ $msgStatusTO = "0"; }

$sql="insert into goodpickborg_chat.chat values(NULL,'$date','$rollno','$to','$msg','0','teacherToAdmin',NULL)";
$result= mysql_query($sql);
$n=mysql_affected_rows();
print($n);
?>
