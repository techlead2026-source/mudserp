<?php
//require_once './DBConnector.php';
//$link=  DBConnector::connect();
//session_start();
//if(!isset($_SESSION['rollno']))
//{
//    print("User not logged in");
//    return;
//}
//echo "ee";
include_once('../../chklogin.php');
//print_r($_SESSION);
$rollno=$_SESSION['rollno'];
$onlineUsers ='';

//print_r($_SESSION);
//======================start unread msg from user listing=============
 $qry = "SELECT distinct `from` FROM goodpickborg_chat.`chat` WHERE `to`=".$rollno." AND  `msgonstatus` =0 AND  ((`msgfrom` = 'adminToTeacher') or (`msgfrom` = 'teacherToAdmin') or (`msgfrom` = 'teacher'))";
$rs = mysql_query($qry);
while($row = mysql_fetch_assoc($rs)){
 $qry_count = "SELECT count(*) as msg_count  FROM goodpickborg_chat.`chat` WHERE `from` = '".$row['from']."' AND `to`=".$rollno." AND `msgonstatus` = 0 AND ((`msgfrom` = 'adminToTeacher') or (`msgfrom` = 'teacherToAdmin') or (`msgfrom` = 'teacher'))";
$rs_count = mysql_query($qry_count);
$row_count = mysql_fetch_array($rs_count);
$count = $row_count['msg_count'];
//echo 'count:'.$count; 
//$sql="SELECT * FROM `user` WHERE company_id ='".$_SESSION['company_id']."' and level='admin' and sno='".$row['from']."' ";
$sql="SELECT * FROM `user` WHERE company_id ='".$_SESSION['company_id']."'  and sno='".$row['from']."' ";
$result=  mysql_query($sql);
while($row = mysql_fetch_assoc($result)){
    $rollno1=$row['sno'];
	$name=$row['name'];
	if($row['userstatus'] == 1 ){ $iconClass = "chocolate";} else{ $iconClass = ""; }
   //<li><a href=""><span class="user_chat_name"><i class="fa fa-circle"></i>Asoka</span><span class="user_chat_id">789</a></li>
   $onlineUsers .="<li><a href='javascript:selectAdminForChat(\"".$rollno1."\")' title='Chat with ".$name."' ><span class='user_chat_name'><i class='fa fa-comment' style='color:green; font-size:12px;'><b> ".$count."</b></i>".$name."</span><span class='user_chat_id'>Admin</a></li>";
   
}
 
}

$qry = "SELECT distinct `from` FROM goodpickborg_chat.`chat` WHERE `to`=".$rollno." AND  `msgonstatus` =0 AND  `msgfrom` =  'student'";
$rs = mysql_query($qry);
//echo $qry;
while($row = mysql_fetch_assoc($rs)){
$qry_count = "SELECT count(*) as msg_count  FROM goodpickborg_chat.`chat` WHERE `from` = '".$row['from']."' AND `to`=".$rollno." AND `msgonstatus` = 0 AND `msgfrom` = 'student'";
$rs_count = mysql_query($qry_count);
$row_count = mysql_fetch_array($rs_count);
$msg_count = $row_count['msg_count'];
//echo 'count:'.$count; 
$sql="SELECT * FROM `customer` WHERE company_id ='".$_SESSION['company_id']."' and sno='".$row['from']."' ";
$result=  mysql_query($sql);
while($row = mysql_fetch_assoc($result)){
    $rollno=$row['sno'];
    $name=$row['name'];//
	if($row['userstatus'] == 1 ){ $iconClass = "chocolate";} else{ $iconClass = "green"; }
   //<li><a href=""><span class="user_chat_name"><i class="fa fa-circle"></i>Asoka</span><span class="user_chat_id">789</a></li>
   $onlineUsers .="<li><a href='javascript:selectMeForChat(\"".$rollno."\")' title='Chat with ".$name."' ><span class='user_chat_name'><i class='fa fa-comment' style='color:green; font-size:12px;'><b> ".$msg_count."</b></i>".$name."</span><span class='user_chat_id'>".$rollno."</a></li>";
   
}
 
}

//======================end unread msg from user listing=============


//----------- query for admin listing -------------------
$sql="SELECT * FROM `user` WHERE company_id ='".$_SESSION['company_id']."' and sno !='".$rollno."'  order by `name` ";
//$sql="SELECT * FROM `user` WHERE company_id ='".$_SESSION['company_id']."' and level='admin' order by `name` ";
$result=  mysql_query($sql);
while($row = mysql_fetch_assoc($result)){
    $rollno1=$row['sno'];
    $name=$row['name'];//
     $department=$row['department'];
	if($row['userstatus'] == 1 ){ $iconClass = "chocolate";} else{ $iconClass = "green"; }
   //<li><a href=""><span class="user_chat_name"><i class="fa fa-circle"></i>Asoka</span><span class="user_chat_id">789</a></li>
   $onlineUsers .="<li><a href='javascript:selectAdminForChat(\"".$rollno1."\")' title='Chat with ".$name."' ><span class='user_chat_name'><i class='fa fa-circle ".$iconClass."'></i>".$name."</span><span class='user_chat_id'>".$department."</a></li>";

}
//-------------------------------------------------------


//$sql="SELECT * FROM `customer` where RollNo<>'$rollno' order by `name` ";
$sql="SELECT * FROM `customer` WHERE company_id ='".$_SESSION['company_id']."' order by `name` ";
$result=  mysql_query($sql);
$n=1;
while($row = mysql_fetch_assoc($result)){
    $rollno=$row['sno'];
    $name=$row['name'];//
	if($row['userstatus'] == 1 ){ $iconClass = "chocolate";} else{ $iconClass = "green"; }
   //<li><a href=""><span class="user_chat_name"><i class="fa fa-circle"></i>Asoka</span><span class="user_chat_id">789</a></li>
   $onlineUsers .="<li><a href='javascript:selectMeForChat(\"".$rollno."\")' title='Chat with ".$name."' ><span class='user_chat_name'><i class='fa fa-circle ".$iconClass."'></i>".$name."</span><span class='user_chat_id'>".$rollno."</a></li>";
    $n++;
}
echo $onlineUsers;
?>
