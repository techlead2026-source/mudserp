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
        $empid = $_REQUEST['empid'];
        $name = $_REQUEST['name'];
        $date = $_REQUEST['date'];
        $longitude = $_REQUEST['longitude'];
        $latitude = $_REQUEST['latitude'];
        $address = $_REQUEST['address'];
        $punch_in = $_REQUEST['punch_in']; 
        $imei = $_REQUEST['imei']; 
         $query1="insert into attendance (company_id,empid,name,date,punch_in,punch_out,work_hour) 
                values ('".mysql_real_escape_string($company_id)."','".mysql_real_escape_string($empid)."','".mysql_real_escape_string($name)."','".mysql_real_escape_string($date)."','".$punch_in."','".$punch_in."', '0')";
        $rstrans = mysql_query($query1, $db) or die (mysql_error($db));
        
        $qu ="INSERT INTO `gps_logs` (`emp_id`, `longitude`, `latitude`, `address`,`imei`, `company_id`)"
                . " VALUES ('$empid', '$longitude', '$latitude', '$address', '$imei','$company_id');";
        $rst = mysql_query($qu, $db) or die (mysql_error($db));

    } 
      echo json_encode(array('title'=>'Punch In Successfully','msg'=>"valid",'company_id'=>$company_id));
}
