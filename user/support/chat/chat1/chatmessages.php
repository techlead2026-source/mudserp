<?php require_once __DIR__.'/../../../../db_config.php'; require_once __DIR__.'/../../../../mysql_compat.php'; /* PHP8 mysql_* compat */
/*
require_once './DBConnector.php';
$link=  DBConnector::connect();
session_start();
if(!isset($_SESSION['rollno']))
{
    print("User not logged in");
    return;
}

$conn = mysqli_connect("localhost","root","","hypatias_chat");
// Check connection
if (mysqli_connect_errno())
  {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
  }

$rollno=$_SESSION['rollno'];
$to = $_GET['to'];
$sql="SELECT * FROM `chat` where (`to`='".$to."' and `from`='".$rollno."' ) or (`to`='".$rollno."' and `from`='".$to."' ) ";
$result=  $conn->query($sql);
print("<table width='100%' >\n");
print("<tr><td>Sno</td><td>From</td><td>to</td><td>Message</td><td>Time</td></tr>\n");
$n = 1;
while ($row =  $result->fetch_assoc())
{
    $from=$row['from'];
    $to=$row['to'];
    $msg=$row['msg'];
	$msgTime = strtotime($row['msgtime']);
	$msgTime =  date('H:i A D M y',$msgTime);
	
    print("<tr bgcolor='lightblue'><td><h5>$n</h5></td><td><h5>$from</h5></td><td><h5>$to</h5></td><td><h5><i>$msg</i></h5></td><td>$msgTime</td></tr>\n");
    $n++;
}
print("</table>");
*/
?>
<?php
require_once './DBConnector.php';
$link=  DBConnector::connect();
session_start();
if(!isset($_SESSION['rollno']))
{
    print("User not logged in");
    return;
}

$conn = db_connect_mysqli_proc('hypatias_chat__root');
// Check connection
if (mysqli_connect_errno())
  {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
  }

$rollno=$_SESSION['rollno'];

if(isset($_GET['to'])){
$to = $_GET['to'];

//--------USER MESSAGE
$sql="SELECT * FROM `chat` where (`to`='".$to."' and `from`='".$rollno."' ) or (`to`='".$rollno."' and `from`='".$to."' ) ";
$result=  $conn->query($sql);

$n = 1;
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
	
    $message=$row4msg['msg'];
	$msgTime = strtotime($row4msg['msgtime']);
	$msgTime =  date('H:i A D M y',$msgTime); //message_box
	echo '
			<div class="shout_msg">
				<time>'.$msgTime.'</time>
				<span class="message">'.$message.'</span>
			</div>
		';
   
    $n++;
}
}
else{
	echo "Error Testing";
}
?>




