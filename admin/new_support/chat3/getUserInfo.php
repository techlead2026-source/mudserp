<?php
require_once './DBConnector.php';
$link=  DBConnector::connect();

//echo $_REQUEST['to'];
$to=$_REQUEST['to'];
$sql="SELECT * FROM `user` where sno ='".$to."' limit 1";
$result=  mysqli_query($sql);
$numCount = mysqli_num_rows($result);
$data = "";
if($numCount == 1){
	$row = mysqli_fetch_assoc($result);
		echo "( ".$row['name']." )";


}
else{
	echo "double entry ";
}


?>