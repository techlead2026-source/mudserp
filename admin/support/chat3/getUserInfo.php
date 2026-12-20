<?php
require_once './DBConnector.php';
$link=  DBConnector::connect();

//echo $_REQUEST['to'];
$to=$_REQUEST['to'];
$sql="SELECT * FROM `user` where sno ='".$to."' limit 1";
$result=  mysql_query($sql);
$numCount = mysql_num_rows($result);
$data = "";
if($numCount == 1){
	$row = mysql_fetch_assoc($result);
		echo "( ".$row['name']." )";


}
else{
	echo "double entry ";
}


?>