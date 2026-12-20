<?php 
require_once('../../config.php');
 // Connects to your Database 
 
$userid=$_REQUEST['userid'];
$apikey=$_REQUEST['apikey'];
$check = mysql_query("SELECT * FROM user WHERE userid='".mysql_real_escape_string($userid)."' and apikey='".mysql_real_escape_string($apikey)."' limit 0,1")or die(mysql_error());
$check2 = mysql_num_rows($check);
 if ($check2 == 0) {
    echo json_encode(array('title'=>'Invalid Authentication','msg'=>"invalid",'company_id'=>'','company'=>''));
    }
else{
    while($info = mysql_fetch_array( $check )) 	
    {
        $company_id = 	$info['company_id'];
        $empid = $_REQUEST['emp_id'];
        $longitude = $_REQUEST['longitude'];
        $latitude = $_REQUEST['latitude'];
        $address = $_REQUEST['address']; 
        $imei = $_REQUEST['imei']; 
        
        $qu ="INSERT INTO `gps_logs` (`emp_id`, `longitude`, `latitude`, `address`,`imei`, `company_id`)"
                . " VALUES ('$empid', '$longitude', '$latitude', '$address','$imei', '$company_id');";
        $rst = mysql_query($qu, $db) or die (mysql_error($db));
    } 
      echo json_encode(array('title'=>'GPS log add Successfully','msg'=>"valid",'company_id'=>$company_id));
}