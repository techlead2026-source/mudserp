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
$punch_in = $_REQUEST['punch_in']; 
  $query1="insert into attendance (company_id,empid,name,date,punch_in) 
	values ('".mysql_real_escape_string($company_id)."','".mysql_real_escape_string($empid)."','".mysql_real_escape_string($name)."','".mysql_real_escape_string($date)."','".$punch_in."')";
$rstrans = mysql_query($query1, $db) or die (mysql_error($db));

} 
echo "success";
}
