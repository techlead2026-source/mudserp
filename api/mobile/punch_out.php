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

        // ==== Punch In/Out Time Duration
        $in_time = $info['punch_in'];
        $out_time = $_REQUEST['punch_out'];
        $from_time = strtotime($in_time);
        $to_time = strtotime($out_time);
        $work_min_shree = round(abs($to_time - $from_time) / 60,2);
        $work_min = round(abs($to_time - $from_time) / 60,2);
        $work_hour = $work_min / 60;
        $work_min = $work_min % 60;
        $work_hour = (int)$work_hour;
        $work_min = (int)$work_min;
        $work_hour = $work_hour.':'.$work_min;
        // ==== Punch In/Out Time Duration

        $company_id = 	$info['company_id'];
        $empid = $_REQUEST['empid'];
        $name = $_REQUEST['name'];
        $date = $_REQUEST['date'];
        $punch_out = $_REQUEST['punch_out'];
         $longitude = $_REQUEST['longitude'];
        $latitude = $_REQUEST['latitude'];
        $address = $_REQUEST['address'];
        $imei = $_REQUEST['imei'];
        
//        $qrytrans="UPDATE employee SET punch_out='".$punch_out."' WHERE company_id='".$company_id."' and name='".$name."' and date='".$date."' and empid ='".$empid."' and punch_out='".$punch_out."'";
         $qrytrans="UPDATE attendance SET punch_out='".$punch_out."', work_hour = '".$work_hour."' WHERE company_id='".$company_id."' and name='".$name."' and date='".$date."' and empid ='".$empid."'";
        $restrans = $conn->query($qrytrans); 
        
        
        $qu ="INSERT INTO `gps_logs` (`emp_id`, `longitude`, `latitude`, `address`,`imei`, `company_id`)"
                . " VALUES ('$empid', '$longitude', '$latitude', '$address', '$imei','$company_id');";
        $rst = mysql_query($qu, $db) or die (mysql_error($db));

    } 
      echo json_encode(array('title'=>'Punch Out Successfully','msg'=>"valid",'company_id'=>$company_id));
}
