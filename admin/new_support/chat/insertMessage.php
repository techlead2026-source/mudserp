<?php require_once __DIR__.'/../../../mysql_compat.php'; /* PHP8 mysql_* compat */

	ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
	
require_once './DBConnector.php';
//DBConnector::connect();

session_start();
$msg=$_GET['msg'];
$to=$_GET['to'];
$rollno=$_SESSION['rollno'];
$u_id=$_SESSION['u_id'];
$date=date('d-m-y');


//$conn = mysqli_connect("localhost","root","","eduerp");// $conn connection
//if (mysqli_connect_errno()){
//	echo "Failed to connect to MySQL: " . mysqli_connect_error();
//}

//=======================start update status of seen msgs======
$qry_update = "UPDATE goodpickborg_chat.`chat` SET msgonstatus=1 WHERE msgonstatus=0 AND `from`='".$to."' AND `to`='".$rollno."'  AND `msgfrom`='teacherToAdmin'";
$conn->query($qry_update);
//=======================End update status of seen msgs======

$sql="SELECT user_status from user where sno = '".$to."'";
$res=  $conn->query($sql);
while ($row =  $res->fetch_assoc())
{
	$statusto = $row['user_status'];
}
if($statusto == "Active"){ $msgStatusTO = "1"; }else{ $msgStatusTO = "0"; }

 $sql="insert into goodpickborg_chat.chat values(NULL,'$date','$rollno','$to','$msg','0','adminToTeacher',NULL)";
//  $sql="insert into chat values(NULL,'$date','$rollno','$to','$msg')";
// $sql="insert into chat values(NULL,'$date','$u_id','$to','$msg')";
$result= mysqli_query($conn, $sql);
$n=mysqli_affected_rows();
print($n);
?>
