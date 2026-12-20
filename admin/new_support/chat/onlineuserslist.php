<?php

	
require_once './DBConnector.php';
//$link=  DBConnector::connect();
session_start();

if(!isset($_SESSION['rollno']))
{
    print("User not logged in");
    return;
}
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
$rollno=$_SESSION['rollno'];
$onlineUsers ='';

//======================start unread msg from user listing=============
$qry = "SELECT distinct `from` FROM goodpickborg_chat.`chat` WHERE `to`=".$rollno." AND  `msgonstatus` =0 AND  `msgfrom` =  'teacherToAdmin'";
$rs = mysqli_query($conn, $qry);
while($row = mysqli_fetch_assoc($rs)){
$qry_count = "SELECT count(*) as msg_count  FROM goodpickborg_chat.`chat` WHERE `from` = '".$row['from']."' AND `to`=".$rollno." AND `msgonstatus` = 0 AND `msgfrom` = 'teacherToAdmin'";
$rs_count = mysqli_query($db, $qry_count);
$row_count = mysqli_fetch_array($rs_count);
$count = $row_count['msg_count'];
//echo 'count:'.$count; 
$sql="SELECT * FROM `user` WHERE company_id ='".$_SESSION['company_id']."' and (level='user' or level='admin_right') and sno='".$row['from']."' ";
$result=  mysqli_query($db, $sql);
$n=1;
while($row = mysqli_fetch_assoc($result)){
    $rollno=$row['sno'];
    $name=$row['display_username'];
	$department=$row['department'];
	if($row['userstatus'] == 1 ){ $iconClass = "chocolate";} else{ $iconClass = ""; }
   //<li><a href=""><span class="user_chat_name"><i class="fa fa-circle"></i>Asoka</span><span class="user_chat_id">789</a></li>
   $onlineUsers .="<li><a href='javascript:selectMeForChat(\"".$rollno."\")' title='Chat with ".$name."' ><span class='user_chat_name'><i class='fa fa-comment' style='color:green; font-size:12px;'><b> ".$count."</b></i>".$name."</span><span class='user_chat_id'>".$department."</a></li>";
    $n++;
}
 
}

function display_department_name1($department_id)
{
    global $conn;

    if (empty($department_id)) {
        return '';
    }

    $department_id = mysqli_real_escape_string($conn, $department_id);

    $qry_department = "
        SELECT name 
        FROM tbl_department_list 
        WHERE sno = '$department_id'
        LIMIT 1
    ";

    $res_department = mysqli_query($conn, $qry_department);

    if ($row_department = mysqli_fetch_assoc($res_department)) {
        return $row_department['name'];
    }

    return '';
}

//======================end unread msg from user listing============= 

//$sql="SELECT * FROM `customer` where RollNo<>'$rollno' order by `name` ";
$sql="SELECT * FROM `user` WHERE company_id ='".$_SESSION['company_id']."' and sno !='".$_SESSION['user_sno']."' and (level='user' or level='admin_right' or level='admin') and user_status = 'Active' order by `name` ";
$result=  mysqli_query($conn, $sql);
$n=1;
while($row = mysqli_fetch_assoc($result)){
    $rollno=$row['sno'];
    $name=$row['name'];
	
	//for department user employee query 
	if(!empty($row['userid'])){
	$qry_dep = "select department from employee where eid='".$row['userid']."' AND company='".$_SESSION['company']."'";
	$rs_dep = mysqli_query($conn,$qry_dep);
	$row_dep = mysqli_fetch_assoc($rs_dep);
	}
	//employe query end
	$department=display_department_name1($row_dep['department']);
	if($row['userstatus'] == 1 ){ $iconClass = "chocolate";} else{ $iconClass = ""; }
    //<li><a href=""><span class="user_chat_name"><i class="fa fa-circle"></i>Asoka</span><span class="user_chat_id">789</a></li>
    $onlineUsers .="<li><a href='javascript:selectMeForChat(\"".$rollno."\")' title='Chat with ".$name."' ><span class='user_chat_name'><i class='fa fa-circle ".$iconClass."'></i>".$name."</span><span class='user_chat_id'>".$department."</a></li>";
    $n++;
}
echo $onlineUsers;
?>
