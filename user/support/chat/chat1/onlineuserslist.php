<?php
require_once './DBConnector.php';
$link=  DBConnector::connect();
session_start();
if(!isset($_SESSION['rollno']))
{
    print("User not logged in");
    return;
}
$rollno=$_SESSION['rollno'];
$sql="SELECT * FROM `onlineusers` where RollNo<>'$rollno' order by `name`,`RollNo`";
$result=  mysql_query($sql);
$n=1;
print("<table width='100%' border=1>\n");
print("<tr ><td>Name</td><td>Student ID</td></tr>\n");
while ($row =  mysql_fetch_row($result))
{
    $rollno=$row[0];
    $name=$row[1];
    print("<tr><td><a href='#' title='Chat with $name' onclick=\"selectMeForChat('$rollno')\">  $name</a></td><td>$rollno</td></tr>\n");
    
    $n++;
}
print("</table>");
?>

