<!DOCTYPE html>
<!-- Page added by deepak jangir on 30/07/2015 code for importing using csv file -->
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		
if (isset($_POST['upload'])){
	visited($_SERVER['REMOTE_ADDR'], 'Uploaded:Human Resource/Bulk Attendance Upload', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

    // For Weekly Off / Company Holidays
    $qrytrans="select attance_setting, weekly_off from public_settings where company='".$_SESSION['company']."'";  
    $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
    while ($rowtrans = mysql_fetch_array($rstrans)){
        $attance_setting = $rowtrans['attance_setting'];
        $weekly_off = $rowtrans['weekly_off'];
    }
    $attance_setting = explode(",",$attance_setting);
    $weekly_off = explode(",",$weekly_off);

    $dayNo = date('w', strtotime($_POST['date']));
    if($dayNo == '0'){
        $dayNo = '7';
    }

    $sat_year = date('Y', strtotime($_POST['date']));
    $sat_month = date('F', strtotime($_POST['date']));
    $first_sat=date('Y-m-d', strtotime("first sat of $sat_month $sat_year"));
    $second_sat=date('Y-m-d', strtotime("second sat of $sat_month $sat_year"));
    $third_sat=date('Y-m-d', strtotime("third sat of $sat_month $sat_year"));
    $fourth_sat=date('Y-m-d', strtotime("fourth sat of $sat_month $sat_year"));

    if( in_array("2", $attance_setting)){ 
        $addAttendance = "2";
    } else {
        if( in_array($dayNo, $weekly_off)){ 
            $addAttendance = "1";
        } else {
            $addAttendance = "2";
        }
        if( in_array('8', $weekly_off)){
            if($second_sat == date('Y-m-d', strtotime($_POST['date']))){
                $addAttendance = "1";
            }
            if($fourth_sat == date('Y-m-d', strtotime($_POST['date']))){
                $addAttendance = "1";
            }
        }
		
		
        if( in_array('9', $weekly_off)){
            if($first_sat == date('Y-m-d', strtotime($_POST['date']))){
                $addAttendance = "1";
            }
            if($third_sat == date('Y-m-d', strtotime($_POST['date']))){
                $addAttendance = "1";
            }
        }
    }
    // For Weekly Off #END

    // Company Holidays-
    if( in_array("1", $attance_setting)){ 
        $addAttendanceHolidays = "1";
    } else {
        $addAttendanceHolidays = "2";
    }
    // For Weekly Off / Company Holidays #END...




    $company_id =$_SESSION['company_id'];
	$filename=$_FILES["file"]["tmp_name"];
	$target_file = basename($_FILES["file"]["name"]);
	$FileType = pathinfo($target_file,PATHINFO_EXTENSION);
	if($FileType != "csv") {
            echo"<script>alert('Sorry, only csv files are allowed.');history.back();</script>";

        }
	elseif($_FILES["file"]["size"] > 0)
        {
            $data_array =array();
            $ho_day = array();
          $s_months = $_POST['s_months'];  
          $s_year = $_POST['s_year'];  
          $att_date = "01-".$s_months."-".$s_year;  
//          $att_date = $_POST['a_date'];  
            $month_date=date('Y-m-01',strtotime("$att_date")) ;
           $month=date('Y-m',strtotime("$att_date")) ;
           $total_day =date("t", strtotime($month_date));
            for($pp=0;$pp<$total_day;$pp++){
               $t_date = date('Y-m-d', strtotime('+'.$pp.' day', strtotime($month_date)));
                    if(date('l',strtotime($t_date)) == 'Sunday')
                    { 
//                        echo $t_date.">>Sunday==";
                    }else{
                        $data_array[] = date('d', strtotime($t_date));
                    }
            }
             $aaa="(s_date like '%" . $month . "%')";
              $qrytrans="select * from `leave` where company_id='".$company_id."' and $aaa order by id DESC";              
                $rstr = mysql_query($qrytrans) or die (mysql_error($db));
                while($rowtrans = mysql_fetch_assoc($rstr))
                  {
                    $ho_day[]=date('d',strtotime($rowtrans['s_date'])); 
                  }
            
            $result=array_intersect($data_array,$ho_day);
//            echo "<br>Holiday <<br>";
//            print_r($ho_day);
             
//             echo "<br>diff array<<br>";
             $people = array_diff($data_array, $ho_day);
             
//             print_r(  $people);
            
//            echo "<br>br<<br>";
//            print_r($data_array);
//             echo "<br>diff array<<br>";
//               print_r($result);
               
               $file = fopen($filename, "r");
	$count = 0; 
        $count_2=0;
	while (($emapData = fgetcsv($file, 10000, ",")) !== FALSE)
        {
	        $count++;                          
                           
            if($count>2 && $emapData[0] != ''){
                $leav_day = array();
                $qrytrans="select * from `request_leave_data` where emp_id='".$emapData[0]."' and $aaa order by sno DESC";              
                $rstr = mysql_query($qrytrans) or die (mysql_error($db));
                while($rowtrans = mysql_fetch_assoc($rstr))
                  {
                    $leav_day[]=date('d',strtotime($rowtrans['s_date'])); 
                  }
                  $people1 = array_diff($people, $leav_day);
//                  echo "<pre>";
//                  print_r($people1);
//                  echo "</pre>";
                   if (in_array("01", $people1))
                    {
                    $to_day =$month."-01";
                   // $work_hour=0;
                         $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                        $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
//                            echo "done Update";

							$work_hour = 0;
							$work_minute = 0;

							if (!empty($emapData[3]) && !empty($emapData[4])) {

								$in  = strtotime($emapData[3]);
								$out = strtotime($emapData[4]);
								
								if ($in !== false && $out !== false && $out > $in) {

									$total_minutes = floor(($out - $in) / 60);

									$hours   = floor($total_minutes / 60);
									$minutes = $total_minutes % 60;

									
									$work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
									$work_minute = $total_minutes; 
								}
							}
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[3]."',punch_out='".$emapData[4]."',
							work_hour='".$work_hour."',work_minute ='".$work_minute."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
							
							
                            ###$restrans = $conn->query($qrytrans1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
} 
                        }else{
							
							$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[3]) && !empty($emapData[4])) {

    $in  = strtotime($emapData[3]);
    $out = strtotime($emapData[4]);
     if ($in !== false && $out !== false && $out > $in) {

        $total_minutes = floor(($out - $in) / 60);

        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;

 
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes; 
    }
}
//                         
                             $query1 = "INSERT INTO `attendance`
(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)
VALUES(
'".$emapData[1]."',
'".$emapData[2]."',
'".$to_day."',
'".$emapData[3]."',
'".$emapData[4]."',
'".$work_hour."',
'".$work_minute."',
'".$_SESSION['company_id']."'
)";
                            ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}
                        }

                    }
                   if (in_array("02", $people1))
                    { 
                   $to_day =$month."-02";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                        $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							
//                             echo "done Update";

                           $work_hour = 0;
							$work_minute = 0;

if (!empty($emapData[5]) && !empty($emapData[6])) {

    $in  = strtotime($emapData[5]);
    $out = strtotime($emapData[6]);
      if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}

                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[5]."',punch_out='".$emapData[6]."',
work_hour='".$work_hour."',
    work_minute='".$work_minute."'
							WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
}
                        }else{
//                             echo "Error Insert";

         $work_hour = 0;
$work_minute = 0;

if (!empty($emapData[5]) && !empty($emapData[6])) {

    $in  = strtotime($emapData[5]);
    $out = strtotime($emapData[6]);
 if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[5]."','".$emapData[6]."',
							
							'".$work_hour."',
							'".$work_minute."',
							
							'".$_SESSION['company_id']."')";
        //		echo "$query1";
                        ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}
                        }
                    }
                   if (in_array("03", $people1))
                    {
                    $to_day =$month."-03";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                       $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
//                              
							$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[7]) && !empty($emapData[8])) {

    $in  = strtotime($emapData[7]);
    $out = strtotime($emapData[8]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[7]."',punch_out='".$emapData[8]."',
work_hour='".$work_hour."',work_minute ='".$work_minute."'							
							
							WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1); 
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
}
                        }else{
//                             echo "Error Insert";

							$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[7]) && !empty($emapData[8])) {

    $in  = strtotime($emapData[7]);
    $out = strtotime($emapData[8]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}

                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[7]."','".$emapData[8]."',
							
							'".$work_hour."',
							'".$work_minute."',
							
							'".$_SESSION['company_id']."')";
        //		echo "$query1";
                        ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}
                        }
                    }
                   if (in_array("04", $people1))
                    {
                    $to_day =$month."-04";
                    
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                        $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							
							$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[9]) && !empty($emapData[10])) {

    $in  = strtotime($emapData[9]);
    $out = strtotime($emapData[10]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}

                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[9]."',punch_out='".$emapData[10]."',
							work_hour='".$work_hour."',work_minute ='".$work_minute."'

							WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ##$restrans = $conn->query($qrytrans1); 
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
}
                        }else{
							
$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[9]) && !empty($emapData[10])) {

    $in  = strtotime($emapData[9]);
    $out = strtotime($emapData[10]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}

                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[9]."','".$emapData[10]."',
							
							'".$work_hour."',
							'".$work_minute."',
							'".$_SESSION['company_id']."')";
        //		echo "$query1";
                        ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}

                        }
                    }
                   if (in_array("05", $people1))
                    {
                    $to_day =$month."-05";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                        $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[11]) && !empty($emapData[12])) {

    $in  = strtotime($emapData[11]);
    $out = strtotime($emapData[12]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}
	
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[11]."',punch_out='".$emapData[12]."',
work_hour='".$work_hour."',work_minute ='".$work_minute."'
							WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
} 
                        }else{
							
							$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[11]) && !empty($emapData[12])) {

    $in  = strtotime($emapData[11]);
    $out = strtotime($emapData[12]);
     if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}
	
                        $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[11]."','".$emapData[12]."',
						'".$work_hour."',
						'".$work_minute."',
						
						'".$_SESSION['company_id']."')";
    //		echo "$query1";
                    ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}
                        }
                    }
                   if (in_array("06", $people1))
                    {
                    $to_day =$month."-06";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                        $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							
	$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[13]) && !empty($emapData[14])) {

    $in  = strtotime($emapData[13]);
    $out = strtotime($emapData[14]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}

                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[13]."',punch_out='".$emapData[14]."',
							work_hour='".$work_hour."',work_minute ='".$work_minute."'
							WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
} 
                        }else{
							
								$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[13]) && !empty($emapData[14])) {

    $in  = strtotime($emapData[13]);
    $out = strtotime($emapData[14]);
     if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}

                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[13]."','".$emapData[14]."',
							
'".$work_hour."',
'".$work_minute."',
							'".$_SESSION['company_id']."')";
        //		echo "$query1";
                        ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
} 
                        }
                    }
                   if (in_array("07", $people1))
                    {
                    $to_day =$month."-07";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                        $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[15]) && !empty($emapData[16])) {

    $in  = strtotime($emapData[15]);
    $out = strtotime($emapData[16]);
     if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}
		
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[15]."',punch_out='".$emapData[16]."'
,work_hour='".$work_hour."',work_minute ='".$work_minute."'							
							
							WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
}  
                        }else{
							
							$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[15]) && !empty($emapData[16])) {

    $in  = strtotime($emapData[15]);
    $out = strtotime($emapData[16]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}
                        $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[15]."','".$emapData[16]."',
						
						'".$work_hour."',
						'".$work_minute."',
						'".$_SESSION['company_id']."')";
    //		echo "$query1";
                    ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
} 
                        }
                    }
                   if (in_array("08", $people1))
                    {
                    $to_day =$month."-08";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                       $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[17]) && !empty($emapData[18])) {

    $in  = strtotime($emapData[17]);
    $out = strtotime($emapData[18]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[17]."',punch_out='".$emapData[18]."'
							,work_hour='".$work_hour."',work_minute ='".$work_minute."'
							WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
}  
                        }else{
							
							$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[17]) && !empty($emapData[18])) {

    $in  = strtotime($emapData[17]);
    $out = strtotime($emapData[18]);
   if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}

                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[17]."','".$emapData[18]."',
							
							'".$work_hour."',
							'".$work_minute."',
							'".$_SESSION['company_id']."')";
        //		echo "$query1";
                        ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
} 
                        }
                    }
                   if (in_array("09", $people1))
                    {
                    $to_day =$month."-09";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                        $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							
							$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[19]) && !empty($emapData[20])) {

    $in  = strtotime($emapData[19]);
    $out = strtotime($emapData[20]);
 if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[19]."',punch_out='".$emapData[20]."'
,work_hour='".$work_hour."',work_minute ='".$work_minute."'
							WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1); 
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
}
                        }else{
							
							$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[19]) && !empty($emapData[20])) {

    $in  = strtotime($emapData[19]);
    $out = strtotime($emapData[20]);
  if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}

                        $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[19]."','".$emapData[20]."',
						
					'".$work_hour."',
					'".$work_minute."',
						'".$_SESSION['company_id']."')";
    //		echo "$query1";
                    ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}
                        }
                    }
                   if (in_array("10", $people1))
                    {
                    $to_day =$month."-10";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                        $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[21]) && !empty($emapData[22])) {

    $in  = strtotime($emapData[21]);
    $out = strtotime($emapData[22]);
   if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}

                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[21]."',punch_out='".$emapData[22]."' 
							,work_hour='".$work_hour."',work_minute ='".$work_minute."'
							WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1); 
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
}
                        }else{
							
							$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[21]) && !empty($emapData[22])) {

    $in  = strtotime($emapData[21]);
    $out = strtotime($emapData[22]);
   if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}

                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[21]."','".$emapData[22]."',
							'".$work_hour."',
							'".$work_minute."',
							'".$_SESSION['company_id']."')";
        //		echo "$query1";
                        ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}
                        }
                    }
                   if (in_array("11", $people1))
                    {
                    $to_day =$month."-11";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                        $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							
														
							$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[23]) && !empty($emapData[24])) {

    $in  = strtotime($emapData[23]);
    $out = strtotime($emapData[24]);
   if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}

                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[23]."',punch_out='".$emapData[24]."'
							,work_hour='".$work_hour."',work_minute ='".$work_minute."'
							WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1); 
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1); 
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1); 
            }
        }
    }
    
}
                        }else{
							
							$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[23]) && !empty($emapData[24])) {

    $in  = strtotime($emapData[23]);
    $out = strtotime($emapData[24]);
   if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}

                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[23]."','".$emapData[24]."',
							
							'".$work_hour."',
							'".$work_minute."',
							'".$_SESSION['company_id']."')";
        //		echo "$query1";
                        ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}
                        }
                    }
                   if (in_array("12", $people1))
                    {
                    $to_day =$month."-12";
                    $work_hour=0;
                      $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                        $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[25]) && !empty($emapData[26])) {

    $in  = strtotime($emapData[25]);
    $out = strtotime($emapData[26]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}

                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[25]."',punch_out='".$emapData[26]."' 
							,work_hour='".$work_hour."',work_minute ='".$work_minute."'
							WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
} 
                        }else{
														$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[25]) && !empty($emapData[26])) {

    $in  = strtotime($emapData[25]);
    $out = strtotime($emapData[26]);
     if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[25]."','".$emapData[26]."',
							'".$work_hour."',
							'".$work_minute."',
							'".$_SESSION['company_id']."')";
//        		echo "$query1";
                        ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
} 
                        }
                    }
                   if (in_array("13", $people1))
                    {
                    $to_day =$month."-13";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                        $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
														$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[27]) && !empty($emapData[28])) {

    $in  = strtotime($emapData[27]);
    $out = strtotime($emapData[28]);
     if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}

                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[27]."',punch_out='".$emapData[28]."'
,work_hour='".$work_hour."',work_minute ='".$work_minute."'
							WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
}  
                        }else{
							
				$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[27]) && !empty($emapData[28])) {

    $in  = strtotime($emapData[27]);
    $out = strtotime($emapData[28]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}

                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[27]."','".$emapData[28]."',
							'".$work_hour."',
							'".$work_minute."',
							'".$_SESSION['company_id']."')";
        //		echo "$query1";
                        ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
} 
                        }
                    }
                   if (in_array("14", $people1))
                    {
                    $to_day =$month."-14";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                        $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							
								$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[29]) && !empty($emapData[30])) {

    $in  = strtotime($emapData[29]);
    $out = strtotime($emapData[30]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}

                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[29]."',punch_out='".$emapData[30]."' 
							,work_hour='".$work_hour."',work_minute ='".$work_minute."'
							WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
}
                        }else{
							$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[29]) && !empty($emapData[30])) {

    $in  = strtotime($emapData[29]);
    $out = strtotime($emapData[30]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}

                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[29]."','".$emapData[30]."','".$work_hour."','".$work_minute."','".$_SESSION['company_id']."')";
        //		echo "$query1";
                        ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}
                        }
                    }
                   if (in_array("15", $people1))
                    {
                    $to_day =$month."-15";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                        $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							
							$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[31]) && !empty($emapData[32])) {

    $in  = strtotime($emapData[31]);
    $out = strtotime($emapData[32]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}

                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[31]."',punch_out='".$emapData[32]."' ,work_hour='".$work_hour."',work_minute ='".$work_minute."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
}
                        }else{
							$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[31]) && !empty($emapData[32])) {

    $in  = strtotime($emapData[31]);
    $out = strtotime($emapData[32]);
     if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[31]."','".$emapData[32]."','".$work_hour."','".$work_minute."','".$_SESSION['company_id']."')";
        //		echo "$query1";
                        ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}
                        }
                    }
                   if (in_array("16", $people1))
                    {
                    $to_day =$month."-16";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                        $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							
						$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[33]) && !empty($emapData[34])) {

    $in  = strtotime($emapData[33]);
    $out = strtotime($emapData[34]);
     if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}

                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[33]."',punch_out='".$emapData[34]."',work_hour='".$work_hour."',work_minute ='".$work_minute."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
} 
                        }else{
							$work_hour = 0;
$work_minute = 0;

if (!empty($emapData[33]) && !empty($emapData[34])) {

    $in  = strtotime($emapData[33]);
    $out = strtotime($emapData[34]);
     if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[33]."','".$emapData[34]."','".$work_hour."','".$work_minute."','".$_SESSION['company_id']."')";
        //		echo "$query1";
                        ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
} 
                        }
                    }
                   if (in_array("17", $people1))
                    {
                    $to_day =$month."-17";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                       $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							
							$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[35]) && !empty($emapData[36])) {

    $in  = strtotime($emapData[35]);
    $out = strtotime($emapData[36]);
     if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}

                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[35]."',punch_out='".$emapData[36]."',work_hour='".$work_hour."',work_minute ='".$work_minute."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
} 
                        }else{
							
							$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[35]) && !empty($emapData[36])) {

    $in  = strtotime($emapData[35]);
    $out = strtotime($emapData[36]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[35]."','".$emapData[36]."','".$work_hour."','".$work_minute."','".$_SESSION['company_id']."')";
                            //echo "$query1";
                            ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
} 
                        }
                    }
                   if (in_array("18", $people1))
                    {
                    $to_day =$month."-18";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                       $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							
						$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[37]) && !empty($emapData[38])) {

    $in  = strtotime($emapData[37]);
    $out = strtotime($emapData[38]);
     if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}

                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[37]."',punch_out='".$emapData[38]."',work_hour='".$work_hour."',work_minute ='".$work_minute."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
} 
                        }else{
						$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[37]) && !empty($emapData[38])) {

    $in  = strtotime($emapData[37]);
    $out = strtotime($emapData[38]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[37]."','".$emapData[38]."','".$work_hour."','".$work_minute."','".$_SESSION['company_id']."')";
        //		echo "$query1";
                        ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}
                        }
                    }
                   if (in_array("19", $people1))
                    {
                    $to_day =$month."-19";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                        $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							
													$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[39]) && !empty($emapData[40])) {

    $in  = strtotime($emapData[39]);
    $out = strtotime($emapData[40]);
     if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
}

                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[39]."',punch_out='".$emapData[40]."',work_hour='".$work_hour."',work_minute ='".$work_minute."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
} 
                        }else{
							$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[39]) && !empty($emapData[40])) {

    $in  = strtotime($emapData[39]);
    $out = strtotime($emapData[40]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[39]."','".$emapData[40]."','".$work_hour."','".$work_minute."','".$_SESSION['company_id']."')";
        //		echo "$query1";
                        ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}
                        }
                    }
                   if (in_array("20", $people1))
                    {
                    $to_day =$month."-20";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                        $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							
							$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[41]) && !empty($emapData[42])) {

    $in  = strtotime($emapData[41]);
    $out = strtotime($emapData[42]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 

                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[41]."',punch_out='".$emapData[42]."',work_hour='".$work_hour."',work_minute ='".$work_minute."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
} 
                        }else{
							
					$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[41]) && !empty($emapData[42])) {

    $in  = strtotime($emapData[41]);
    $out = strtotime($emapData[42]);
     if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 

                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[41]."','".$emapData[42]."','".$work_hour."','".$work_minute."','".$_SESSION['company_id']."')";
        //		echo "$query1";
                        ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}
                        }
                    }
                   if (in_array("21", $people1))
                    {
                    $to_day =$month."-21";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                       $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[43]) && !empty($emapData[44])) {

    $in  = strtotime($emapData[43]);
    $out = strtotime($emapData[44]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 

                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[43]."',punch_out='".$emapData[44]."',work_hour='".$work_hour."',work_minute ='".$work_minute."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
} 
                        }else{
							$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[43]) && !empty($emapData[44])) {

    $in  = strtotime($emapData[43]);
    $out = strtotime($emapData[44]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[43]."','".$emapData[44]."','".$work_hour."','".$work_minute."','".$_SESSION['company_id']."')";
        //		echo "$query1";
                        ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}
                        }
                    }
                   if (in_array("22", $people1))
                    {
                    $to_day =$month."-22";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                        $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[45]) && !empty($emapData[46])) {

    $in  = strtotime($emapData[45]);
    $out = strtotime($emapData[46]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[45]."',punch_out='".$emapData[46]."',work_hour='".$work_hour."',work_minute ='".$work_minute."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
} 
                        }else{
							
							$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[45]) && !empty($emapData[46])) {

    $in  = strtotime($emapData[45]);
    $out = strtotime($emapData[46]);
   if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 

                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[45]."','".$emapData[46]."','".$work_hour."','".$work_minute."','".$_SESSION['company_id']."')";
        //		echo "$query1";
                            ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}
                        }
                    }
                   if (in_array("23", $people1))
                    {
                    $to_day =$month."-23";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                        $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							
							$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[47]) && !empty($emapData[48])) {

    $in  = strtotime($emapData[47]);
    $out = strtotime($emapData[48]);
     if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 

                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[47]."',punch_out='".$emapData[48]."',work_hour='".$work_hour."',work_minute ='".$work_minute."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1); 
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
}
                        }else{
							
							$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[47]) && !empty($emapData[48])) {

    $in  = strtotime($emapData[47]);
    $out = strtotime($emapData[48]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 

                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[47]."','".$emapData[48]."','".$work_hour."','".$work_minute."','".$_SESSION['company_id']."')";
        //		echo "$query1";
                            ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}
                        }
                    }
                   if (in_array("24", $people1))
                    {
                    $to_day =$month."-24";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                       $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							
							$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[49]) && !empty($emapData[50])) {

    $in  = strtotime($emapData[49]);
    $out = strtotime($emapData[50]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[49]."',punch_out='".$emapData[50]."',work_hour='".$work_hour."',work_minute ='".$work_minute."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
} 
                        }else{
							$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[49]) && !empty($emapData[50])) {

    $in  = strtotime($emapData[49]);
    $out = strtotime($emapData[50]);
     if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 

                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[49]."','".$emapData[50]."','".$work_hour."','".$work_minute."','".$_SESSION['company_id']."')";
        //		echo "$query1";
                            ###$rstrans = $conn->query($query1);
// Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}
                        }
                    }
                   if (in_array("25", $people1))
                    {
                    $to_day =$month."-25";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                        $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							
							$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[51]) && !empty($emapData[52])) {

    $in  = strtotime($emapData[51]);
    $out = strtotime($emapData[52]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 

                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[51]."',punch_out='".$emapData[52]."',work_hour='".$work_hour."',work_minute ='".$work_minute."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1);
                            // Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
} 
                        }else{
								
								
								$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[51]) && !empty($emapData[52])) {

    $in  = strtotime($emapData[51]);
    $out = strtotime($emapData[52]);
     if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[51]."','".$emapData[52]."','".$work_hour."','".$work_minute."','".$_SESSION['company_id']."')";
        //		echo "$query1";
                            ###$rstrans = $conn->query($query1);
                            // Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}
                        }
                    }
                   if (in_array("26", $people1))
                    {
                    $to_day =$month."-26";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                       $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							
						$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[53]) && !empty($emapData[54])) {

    $in  = strtotime($emapData[53]);
    $out = strtotime($emapData[54]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 
      
	  
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[53]."',punch_out='".$emapData[54]."',work_hour='".$work_hour."',work_minute ='".$work_minute."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1);
                            // Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
} 
                        }else{
							
							$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[53]) && !empty($emapData[54])) {

    $in  = strtotime($emapData[53]);
    $out = strtotime($emapData[54]);
     if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 

                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[53]."','".$emapData[54]."','".$work_hour."','".$work_minute."','".$_SESSION['company_id']."')";
        //		echo "$query1";
                            ###$rstrans = $conn->query($query1);
                            // Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}
                        }
                    }
                   if (in_array("27", $people1))
                    {
                    $to_day =$month."-27";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                       $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							
							$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[55]) && !empty($emapData[56])) {

    $in  = strtotime($emapData[55]);
    $out = strtotime($emapData[56]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 

                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[55]."',punch_out='".$emapData[56]."',work_hour='".$work_hour."',work_minute ='".$work_minute."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1);
                            // Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
} 
                        }else{
							
							$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[55]) && !empty($emapData[56])) {

    $in  = strtotime($emapData[55]);
    $out = strtotime($emapData[56]);
     if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 


                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[55]."','".$emapData[56]."','".$work_hour."','".$work_minute."','".$_SESSION['company_id']."')";
        //		echo "$query1";
                            ###$rstrans = $conn->query($query1);
                            // Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}
                        }
                    }
                   if (in_array("28", $people1))
                    {
                    $to_day =$month."-28";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                      $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							
							$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[57]) && !empty($emapData[58])) {

    $in  = strtotime($emapData[57]);
    $out = strtotime($emapData[58]);
     if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 

                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[57]."',punch_out='".$emapData[58]."',work_hour='".$work_hour."',work_minute ='".$work_minute."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1);
                            // Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
} 
                        }else{
							
							$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[57]) && !empty($emapData[58])) {

    $in  = strtotime($emapData[57]);
    $out = strtotime($emapData[58]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 


                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[57]."','".$emapData[58]."','".$work_hour."','".$work_minute."','".$_SESSION['company_id']."')";
        //		echo "$query1";
                            ###$rstrans = $conn->query($query1);
                            // Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}
                        }
                    }
                   if (in_array("29", $people1))
                    {
                    $to_day =$month."-29";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                       $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							
							$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[59]) && !empty($emapData[60])) {

    $in  = strtotime($emapData[59]);
    $out = strtotime($emapData[60]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 


                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[59]."',punch_out='".$emapData[60]."',work_hour='".$work_hour."',work_minute ='".$work_minute."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1); 
                            // Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
}
                        }else{
							
							$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[59]) && !empty($emapData[60])) {

    $in  = strtotime($emapData[59]);
    $out = strtotime($emapData[60]);
     if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 

                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[59]."','".$emapData[60]."','".$work_hour."','".$work_minute."','".$_SESSION['company_id']."')";
        //		echo "$query1";
                            ###$rstrans = $conn->query($query1);
                            // Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}
                        }
                    }
                   if (in_array("30", $people1))
                    {
                    $to_day =$month."-30";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                       $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							
							$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[61]) && !empty($emapData[62])) {

    $in  = strtotime($emapData[61]);
    $out = strtotime($emapData[62]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 

                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[61]."',punch_out='".$emapData[62]."',work_hour='".$work_hour."',work_minute ='".$work_minute."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1); 
                            // Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
}
                        }else{
							
														$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[61]) && !empty($emapData[62])) {

    $in  = strtotime($emapData[61]);
    $out = strtotime($emapData[62]);
     if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 

                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`work_minute`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[61]."','".$emapData[62]."','".$work_hour."','".$work_minute."','".$_SESSION['company_id']."')";
        //		echo "$query1";
                            ###$rstrans = $conn->query($query1);
                            // Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}
                        }
                    }
                   if (in_array("31", $people1))
                    {
                    $to_day =$month."-31";
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                        $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
							
							$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[63]) && !empty($emapData[64])) {

    $in  = strtotime($emapData[63]);
    $out = strtotime($emapData[64]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 



                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[63]."',punch_out='".$emapData[64]."',work_hour='".$work_hour."',work_minute ='".$work_minute."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
                            ###$restrans = $conn->query($qrytrans1);
                            // Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $restrans = $conn->query($qrytrans1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $restrans = $conn->query($qrytrans1);
            }
        }
    }
    
} 
                        }else{
							
							$work_hour = 0;
					$work_minute = 0;

if (!empty($emapData[63]) && !empty($emapData[64])) {

    $in  = strtotime($emapData[63]);
    $out = strtotime($emapData[64]);
    if ($in !== false && $out !== false && $out > $in) {
        $total_minutes = floor(($out - $in) / 60);
        $hours   = floor($total_minutes / 60);
        $minutes = $total_minutes % 60;
        $work_hour   = sprintf("%02d:%02d", $hours, $minutes); 
        $work_minute = $total_minutes;
    }
} 

                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[63]."','".$emapData[64]."','".$work_hour."','".$work_minute."','".$_SESSION['company_id']."')";
        //echo "$query1";
                            ###$rstrans = $conn->query($query1);
                            // Condition to Add Attenance ---
$sqlLeave = "SELECT id FROM `request_leave` WHERE `user_id` = '".$emapData[1]."' AND type != 'HD-CL' AND status = 'approved' AND `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
$sqlLeaveRun = mysql_query($sqlLeave) or die(mysql_error($db));
if( mysql_num_rows($sqlLeaveRun) > 0){
   // Today Leave Approved
} else {
    // Holidays Leave
    if($addAttendanceHolidays == "1"){
        //Weekly Off
        if($addAttendance == '2'){
            $rstrans = $conn->query($query1);
        }
    } else {
        $sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($to_day))."' AND `e_date` >= '".date('Y-m-d',strtotime($to_day))."' AND company_id = '".$_SESSION['company_id']."'";
        $sqlLeave = mysql_query($sqlLeave);
        if( mysql_num_rows($sqlLeave) > 0){
            //Today is Company Holiday. Can not Add Attendance!!!  
        } else {
            //Weekly Off
            if($addAttendance == '2'){
                $rstrans = $conn->query($query1);
            }
        }
    }
    
}
                        }
                    }
//                  echo "<br>br<<br>";
//            print_r($people1);
//             echo "<br>Live array<<br>";
//                echo $emapData[0]."SNO<br>";
                 unset($people1); 
                 unset($leav_day); 
                }
        
            }
			
		  
        $count_2 =$count-1;
//        echo "uplaoded successfully".$count_2;
         print'<script>alert("'.$count_2.'  Attendance  have been uplaoded successfully");window.location="attendance.php?p=1";</script>';  
	}
    else { 
        print'<script>alert ("Please first select Attendance details file for upload");history.back();</script>';
        }
}

}
?>