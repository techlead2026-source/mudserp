<!DOCTYPE html>
<!-- Page added by deepak jangir on 30/07/2015 code for importing using csv file -->
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		
if (isset($_POST['upload'])){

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
                    $work_hour=0;
                         $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                        $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
//                            echo "done Update";
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[3]."',punch_out='".$emapData[4]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                             $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[3]."','".$emapData[4]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[5]."',punch_out='".$emapData[6]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[5]."','".$emapData[6]."','".$work_hour."','".$_SESSION['company_id']."')";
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
//                              echo "done Update";
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[7]."',punch_out='".$emapData[8]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[7]."','".$emapData[8]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                    $work_hour=0;
                     $qrytrans_11="select * from `attendance` where empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";              
                        $rowtrans1 = mysql_query($qrytrans_11) or die (mysql_error($db));
                        $rstr11= mysql_fetch_array($rowtrans1);
                        if($rstr11){
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[9]."',punch_out='".$emapData[10]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[9]."','".$emapData[10]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[11]."',punch_out='".$emapData[12]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                        $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[11]."','".$emapData[12]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[13]."',punch_out='".$emapData[14]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[13]."','".$emapData[14]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[15]."',punch_out='".$emapData[16]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                        $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[15]."','".$emapData[16]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[17]."',punch_out='".$emapData[18]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[17]."','".$emapData[18]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[19]."',punch_out='".$emapData[20]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                        $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[19]."','".$emapData[20]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[21]."',punch_out='".$emapData[22]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[21]."','".$emapData[22]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[23]."',punch_out='".$emapData[24]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[23]."','".$emapData[24]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[25]."',punch_out='".$emapData[26]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[25]."','".$emapData[26]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[27]."',punch_out='".$emapData[28]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[27]."','".$emapData[28]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[29]."',punch_out='".$emapData[30]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[29]."','".$emapData[30]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[31]."',punch_out='".$emapData[32]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[31]."','".$emapData[32]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[33]."',punch_out='".$emapData[34]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[33]."','".$emapData[34]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[35]."',punch_out='".$emapData[36]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[35]."','".$emapData[36]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[37]."',punch_out='".$emapData[38]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[37]."','".$emapData[38]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[39]."',punch_out='".$emapData[40]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[39]."','".$emapData[40]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[41]."',punch_out='".$emapData[42]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[41]."','".$emapData[42]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[43]."',punch_out='".$emapData[44]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[43]."','".$emapData[44]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[45]."',punch_out='".$emapData[46]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[45]."','".$emapData[46]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[47]."',punch_out='".$emapData[48]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[47]."','".$emapData[48]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[49]."',punch_out='".$emapData[50]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[49]."','".$emapData[50]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[51]."',punch_out='".$emapData[52]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[51]."','".$emapData[52]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[53]."',punch_out='".$emapData[54]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[53]."','".$emapData[54]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[55]."',punch_out='".$emapData[56]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[55]."','".$emapData[56]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[57]."',punch_out='".$emapData[58]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[57]."','".$emapData[58]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[59]."',punch_out='".$emapData[60]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[59]."','".$emapData[60]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[61]."',punch_out='".$emapData[62]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[61]."','".$emapData[62]."','".$work_hour."','".$_SESSION['company_id']."')";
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
                            $qrytrans1="UPDATE attendance SET punch_in='".$emapData[63]."',punch_out='".$emapData[64]."' WHERE empid='".$emapData[1]."' and date='".$to_day."' and company_id='".$_SESSION['company_id']."'";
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
                            $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$emapData[1]."','".$emapData[2]."','".$to_day."','".$emapData[63]."','".$emapData[64]."','".$work_hour."','".$_SESSION['company_id']."')";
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