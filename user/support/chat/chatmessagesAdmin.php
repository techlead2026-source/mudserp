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

if(isset($_GET['to']) && $_GET['to'] != ""){
$to = $_GET['to'];

//--------USER MESSAGE
$sql="SELECT * FROM goodpickborg_chat.`chat` where (`to`='".$to."' and `from`='".$rollno."' and msgfrom='teacherToAdmin' ) or (`to`='".$rollno."' and `from`='".$to."' and msgfrom='adminToTeacher')  ";
$result=  $conn->query($sql);
$numOfMsg = $result->num_rows;
$n = 1;
	if($numOfMsg > 0){
		while ($row4msg =  $result->fetch_assoc())
		{
			$from=$row4msg['from'];
			$to=$row4msg['to'];
			//--------SENDER NAME 
			//$qrysql="SELECT * FROM `onlineusers` where RollNo ='".$to."' limit 1";
			//$qryres=   $conn->query($qrysql);
			//while($row4Name = $qryres->fetch_assoc()){
			//	$userName = $row4Name['name'];
			//}
			
			$msgid = $row4msg['from'];	
			if($msgid == $rollno){ $classname = "right-chat"; }else{$classname = "left-chat";}
			//<li class="left-chat">messaget<div class="time-info"><span class="fa fa-clock-o"></span>02:30</div></li>
			$message=$row4msg['msg'];
			$msgTime = strtotime($row4msg['msgtime']);
			$msgTime =  date('H:iA D M y',$msgTime); //message_box
			echo '<li class="'.$classname.'">'.$message.'<div class="time-info"><span class="fa fa-clock-o"></span>'.$msgTime.'</li>';
			  
			$n++;
		}
	}
	else if($numOfMsg == 0){
		echo '<li ><center>No Message yet !<h3 class="bg-primary" style="position:relative;padding:50px 10px; border-radius:5px;">Please start conversation.<span class="bg-success text-info" style="position:absolute;right:15px;bottom:10px;display:inline-block;Padding:5px;font-size:16px;">Write something.</span></h3></center></li>';	
	}
	

}
else{
			echo '<li ><center><h3 class="bg-primary" style="padding:50px 10px; border-radius:5px;">Please select Rapid Action Partner to start conversation. &nbsp;&nbsp;<i class="fa fa-share"></i></h3></center></li>';
	}
?>




