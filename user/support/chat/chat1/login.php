<?php
date_default_timezone_set('Asia/Kolkata');
require_once './DBConnector.php';
$rollno=$_POST['rollno'];
$pass=$_POST['pass'];
$link=  DBConnector::connect();
$sql="SELECT *FROM `loginwa` WHERE `rollno`=$rollno AND `password`='$pass';";
$r= mysql_query($sql);
if($row= mysql_fetch_assoc($r))
{
    session_start();
   
    $_SESSION['rollno']=$rollno;
    header('Location:chatwindow.php');
}
else
    header("Location:index.php?msg=Wrong Credential");
?>
