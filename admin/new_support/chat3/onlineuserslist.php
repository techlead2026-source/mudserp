<?php
require_once './DBConnector.php';
$link=  DBConnector::connect();
//session_start();
if(!isset($_SESSION['rollno']))
{
    print("User not logged in");
    return;
}
$rollno=$_SESSION['rollno'];
//$sql="SELECT * FROM `customer` where RollNo<>'$rollno' order by `name` ";
$sql="SELECT * FROM `user` WHERE company_id ='".$_SESSION['company_id']."' and (level='user' or level='admin_right') order by `name` ";
$result=  mysqli_query($sql);
$n=1;
$onlineUsers ='';
while($row = mysqli_fetch_assoc($result)){
    $rollno=$row['sno'];
    $name=$row['name'];
    $name1=substr($name,0,15)."..";
	$department=$row['department'];
	$department1=substr($department,0,20)."..";
	if($row['userstatus'] == 1 ){ $iconClass = "chocolate";} else{ $iconClass = ""; }
   //<li><a href=""><span class="user_chat_name"><i class="fa fa-circle"></i>Asoka</span><span class="user_chat_id">789</a></li>
   $onlineUsers .="<li><a href='javascript:selectMeForChat(\"".$rollno."\")' title='Chat with ".$name."' ><span class='user_chat_name'><i class='fa fa-circle ".$iconClass."'></i>".$name1."</span><span class='user_chat_id' title='".$department."'>".$department1."</a></li>";
    $n++;
}
echo $onlineUsers;

?>
