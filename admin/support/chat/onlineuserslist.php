<?php
require_once './DBConnector.php';
//$link=  DBConnector::connect();
session_start();
if(!isset($_SESSION['rollno']))
{
    print("User not logged in");
    return;
}
$rollno=$_SESSION['rollno'];
$onlineUsers ='';

//======================start unread msg from user listing=============
$qry = "SELECT distinct `from` FROM goodpickborg_chat.`chat` WHERE `to`=".$rollno." AND  `msgonstatus` =0 AND  `msgfrom` =  'teacherToAdmin'";
$rs = mysql_query($qry);
while($row = mysql_fetch_assoc($rs)){
$qry_count = "SELECT count(*) as msg_count  FROM goodpickborg_chat.`chat` WHERE `from` = '".$row['from']."' AND `to`=".$rollno." AND `msgonstatus` = 0 AND `msgfrom` = 'teacherToAdmin'";
$rs_count = mysql_query($qry_count);
$row_count = mysql_fetch_array($rs_count);
$count = $row_count['msg_count'];
//echo 'count:'.$count; 
$sql="SELECT * FROM `user` WHERE company_id ='".$_SESSION['company_id']."' and (level='user' or level='admin_right') and sno='".$row['from']."' ";
$result=  mysql_query($sql);
$n=1;
while($row = mysql_fetch_assoc($result)){
    $rollno=$row['sno'];
    $name=$row['name'];
	$department=$row['department'];
	if($row['userstatus'] == 1 ){ $iconClass = "chocolate";} else{ $iconClass = ""; }
   //<li><a href=""><span class="user_chat_name"><i class="fa fa-circle"></i>Asoka</span><span class="user_chat_id">789</a></li>
   $onlineUsers .="<li><a href='javascript:selectMeForChat(\"".$rollno."\")' title='Chat with ".$name."' ><span class='user_chat_name'><i class='fa fa-comment' style='color:green; font-size:12px;'><b> ".$count."</b></i>".$name."</span><span class='user_chat_id'>".$department."</a></li>";
    $n++;
}
 
}

//======================end unread msg from user listing============= 

//$sql="SELECT * FROM `customer` where RollNo<>'$rollno' order by `name` ";
$sql="SELECT * FROM `user` WHERE company_id ='".$_SESSION['company_id']."' and sno !='".$_SESSION['user_sno']."' and (level='user' or level='admin_right' or level='admin') and user_status = 'Active' order by `name` ";
$result=  mysql_query($sql);
$n=1;
while($row = mysql_fetch_assoc($result)){
    $rollno=$row['sno'];
    $name=$row['name'];
	$department=$row['department'];
	if($row['userstatus'] == 1 ){ $iconClass = "chocolate";} else{ $iconClass = ""; }
    //<li><a href=""><span class="user_chat_name"><i class="fa fa-circle"></i>Asoka</span><span class="user_chat_id">789</a></li>
    $onlineUsers .="<li><a href='javascript:selectMeForChat(\"".$rollno."\")' title='Chat with ".$name."' ><span class='user_chat_name'><i class='fa fa-circle ".$iconClass."'></i>".$name."</span><span class='user_chat_id'>".$department."</a></li>";
    $n++;
}
echo $onlineUsers;
?>
