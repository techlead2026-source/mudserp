<?php
require_once './DBConnector.php';
//$link=  DBConnector::connect();
//print_r($_SESSION);
if(!isset($_SESSION['rollno']))
{
    print("User not logged in");
    return;
}
$rollno=$_SESSION['rollno'];
$onlineUsers ='';

//======================start unread msg from user listing=============
$qry = "SELECT distinct `from` FROM goodpickborg_chat.`chat` WHERE `to`=".$rollno." AND  `msgonstatus` =0 AND  `msgfrom` =  'teacher'";
$rs = mysql_query($qry);
while($row = mysql_fetch_assoc($rs)){
$qry_count = "SELECT count(*) as msg_count  FROM goodpickborg_chat.`chat` WHERE `from` = '".$row['from']."' AND `to`=".$rollno." AND `msgonstatus` = 0 AND `msgfrom` = 'teacher'";
$rs_count = mysql_query($qry_count);
$row_count = mysql_fetch_array($rs_count);
$count = $row_count['msg_count'];
//echo 'count:'.$count; 
$sql="SELECT * FROM `user` WHERE company_id ='".$_SESSION['company_id']."' and (level='user')  and sno='".$row['from']."' ";
$result=  mysql_query($sql);
$n=1;
while($row = mysql_fetch_assoc($result)){
    $rollno=$row['sno'];
    $name=$row['name'];//
    $department=$row['department'];//
	if($row['userstatus'] == 1 ){ $iconClass = "chocolate";} else{ $iconClass = "green"; }
   //<li><a href=""><span class="user_chat_name"><i class="fa fa-circle"></i>Asoka</span><span class="user_chat_id">789</a></li>
   $onlineUsers .="<li><a href='javascript:selectMeForChat(\"".$rollno."\")' title='Chat with ".$name."' ><span class='user_chat_name'><i class='fa fa-comment' style='color:green;font-size:12px;'><b> ".$count."</b></i>".$name."</span><span class='user_chat_id'>".$department."</a></li>";
    $n++;
}
 
}

//======================end unread msg from user listing=============


//$sql="SELECT * FROM `customer` where RollNo<>'$rollno' order by `name` ";
$sql="SELECT * FROM `user` WHERE company_id ='".$_SESSION['company_id']."' and (level='user') and support='yes' order by `name` ";
$result=  mysql_query($sql);
$n=1;
while($row = mysql_fetch_assoc($result)){
    $rollno=$row['sno'];
    $name=$row['name'];//
    $department=$row['department'];//
	if($row['userstatus'] == 1 ){ $iconClass = "chocolate";} else{ $iconClass = "green"; }
   //<li><a href=""><span class="user_chat_name"><i class="fa fa-circle"></i>Asoka</span><span class="user_chat_id">789</a></li>
   $onlineUsers .="<li><a href='javascript:selectMeForChat(\"".$rollno."\")' title='Chat with ".$name."' ><span class='user_chat_name'><i class='fa fa-circle ".$iconClass."'></i>".$name."</span><span class='user_chat_id'>".$department."</a></li>";
    $n++;
}
echo $onlineUsers;
?>
