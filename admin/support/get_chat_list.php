<?php
include_once('chklogin.php');     
$to = $_REQUEST['usr_id']; 
$rollno = $_REQUEST['cu_id']; 
$ad_name = $_REQUEST['cu_name']; 
$u_name = $_REQUEST['usr_name']; 
  $c_type = $_REQUEST['c_type']; 
//$sql="SELECT * FROM `chat` where (`to`='".$to."' and `from`='".$rollno."' and msgfrom='adminToTeacher' ) or (`to`='".$rollno."' and `from`='".$to."' and msgfrom='teacherToAdmin')  ";
$sql="SELECT * FROM goodpickborg_chat.`chat` where (`to`='".$to."' and `from`='".$rollno."' and msgfrom='teacherToAdmin' ) or (`to`='".$rollno."' and `from`='".$to."' and msgfrom='adminToTeacher')  ";
if($c_type =='customer'){
  $sql="SELECT * FROM goodpickborg_chat.`chat` where (`to`='".$to."' and `from`='".$rollno."' and msgfrom='teacher' ) or (`to`='".$rollno."' and `from`='".$to."' and msgfrom='student')  ";  
}
//echo $sql;
$result=  $conn->query($sql);
$numOfMsg = $result->num_rows;
$n = 1;
if($numOfMsg > 0){
    while ($row4msg =  $result->fetch_assoc())
    {
    $from=$row4msg['from'];
    $to=$row4msg['to'];
    $msgid = $row4msg['from'];	
    if($msgid == $rollno){ $cname=$ad_name; $classname = "left"; $classname2=''; $classname1 = "right"; }else{ $cname=$u_name; $classname = "right"; $classname2='right'; $classname1 = "left";}
    $message=$row4msg['msg'];
    $msgTime = strtotime($row4msg['msgtime']);
    $msgTime =  date('H:iA D M y',$msgTime);  
    echo '<div class="direct-chat-msg '.$classname2.'">
    <div class="direct-chat-info clearfix">
      <span class="direct-chat-name pull-'.$classname.'">'.$cname.'</span>
      <span class="direct-chat-timestamp pull-'.$classname1.'">'.$msgTime.'</span>
    </div>
    <img class="direct-chat-img" src="../dist/chat.png" alt="'.$cname.'"> 
    <div class="direct-chat-text"> '.$message.'</div>
  </div>';
    

    $n++;
    }
}

?> 

 