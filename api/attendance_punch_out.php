<?php
require_once('../config.php');
 // Connects to your Database 
 
$userid=$_REQUEST['userid'];
$apikey=$_REQUEST['apikey'];
$check = mysql_query("SELECT * FROM user WHERE userid='".mysql_real_escape_string($userid)."' and apikey='".mysql_real_escape_string($apikey)."' limit 0,1")or die(mysql_error());
$check2 = mysql_num_rows($check);
 if ($check2 == 0) {

echo "Invalid Authentication!!";
 				}
else{
	 
while($info = mysql_fetch_array( $check )) 	
{
$company_id = 	$info['company_id'];
$empid = $_REQUEST['empid'];
$name = $_REQUEST['name']; 
$date = $_REQUEST['date']; 
$punch_out = $_REQUEST['punch_out'];
$qrytrans="UPDATE employee SET punch_out='".$punch_out."' WHERE company_id='".$company_id."' and name='".$name."' and date='".$date."' and empid ='".$empid."' and punch_out='".$punch_out."'";
$restrans = $conn->query($qrytrans); 

}
echo "success";
}
