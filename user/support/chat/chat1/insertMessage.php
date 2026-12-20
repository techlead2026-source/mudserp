<?php
require_once './DBConnector.php';
DBConnector::connect();
$msg=$_GET['msg'];
$to=$_GET['to'];
//print($msg ." " .$to);
session_start();
//print($_SESSION['name']." ".$_SESSION['rollno']);
$rollno=$_SESSION['rollno'];
$date=date('d-m-y');
//print($date);
$sql="insert into chat values(NULL,'$date','$rollno','$to','$msg',NULL)";
$result= mysql_query($sql);
$n=mysql_affected_rows();
print($n);
?>
