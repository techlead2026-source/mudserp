<?php
require_once './DBConnector.php';
DBConnector::connect();

session_start();
$msg=$_GET['msg'];
$to=$_GET['to'];
$rollno=$_SESSION['rollno'];
$date=date('d-m-y');


$sql="SELECT userstatus from user where sno = '".$to."'";
$res=  $conn->query($sql);
while ($row =  $res->fetch_assoc())
{
	$statusto = $row['userstatus'];
}
if($statusto == "1"){ $msgStatusTO = "1"; }else{ $msgStatusTO = "0"; }

$sql="insert into chat values(NULL,'$date','$rollno','$to','$msg','$msgStatusTO','adminToTeacher',NULL)";
$result= mysqli_query($sql);
$n=mysqli_affected_rows();
print($n);
?>
