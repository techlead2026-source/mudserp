<?php
date_default_timezone_set('Asia/Kolkata');
require_once './DBConnector.php';
$rollno=$_POST['rollno'];
$pass=$_POST['pass'];
//$link=  DBConnector::connect();
 $sql="SELECT *FROM `user` WHERE `userid`='$rollno' AND `password`='$pass';";
$r= mysqli_query($sql) or die (mysqli_error($db)); 
if($row= mysqli_fetch_assoc($r))
{
    session_start();
   
    $_SESSION['rollno']=$rollno;
    $_SESSION['u_id']=$row['sno'];
    header('Location:chatwindow.php');
}
else
    header("Location:index.php?msg=Wrong Credential");
?>
