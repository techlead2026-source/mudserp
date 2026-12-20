<?php
   include_once('chklogin.php');
     if ($val==1){

// ===== HR Setting For Flat/Percentage ---
$hr_sett_info="select hra_type, edu_all_type from hr_setting where company_id='".$_SESSION['company_id']."' limit 1";
$hr_info = mysql_query($hr_sett_info, $db) or die (mysql_error($db));
$row_hr_info = mysql_fetch_assoc($hr_info);
$row_hr_num = mysql_num_rows($hr_info);
if($row_hr_num > 0){
    $hra_type = $row_hr_info['hra_type'];
    $edu_all_type = $row_hr_info['edu_all_type'];
} else {
    $hra_type = '0';
    $edu_all_type = '0';
}

$qrytrans="select gross_sal_cal from salary_settings where company_id='".$_SESSION['company_id']."'"; 
$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
while ($rowtrans = mysql_fetch_array($rstrans)){    
   $gross_sal_cal=$rowtrans['gross_sal_cal'];
}
$gross_sal_cal = explode(",",$gross_sal_cal);

$qrytrans="select * from public_settings where company='".$_SESSION['company']."'"; 
$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
while ($rowtrans = mysql_fetch_array($rstrans)){ 
   // Attendance Setting
   $weekly_off = $rowtrans['weekly_off'];
   $atten_set=$rowtrans['atten_set'];
   $basic_in_time = $rowtrans['Punch_in'];
   $basic_out_time = $rowtrans['Punch_out'];
   $basic_late_inc = $rowtrans['Punch_limit'];
   $late_early_count = $rowtrans['late_early_count'];
   $late_early_amt = $rowtrans['late_early_amt'];
   $late_early_amt1 = $rowtrans['late_early_amt1'];
   $overtime_appl = $rowtrans['overtime_appl'];
}
$to_time1 = strtotime($basic_in_time);
$from_time1 = strtotime($basic_out_time);
$per_day_working = round(abs($to_time1 - $from_time1) / 60,2);

// For Exta Income
$dayStartBefore1 = strtotime("-$basic_late_inc minutes", strtotime($basic_in_time));
$dayStartTime1 = date('H:i:s', $dayStartBefore1);
$dayEndBefore1 = strtotime("+$basic_late_inc minutes", strtotime($basic_out_time));
$dayEndTime1 = date('H:i:s', $dayEndBefore1);

// For Late Deduct
$dayStartBefore = strtotime("+$basic_late_inc minutes", strtotime($basic_in_time));
$dayStartTime = date('H:i:s', $dayStartBefore);
$dayEndBefore = strtotime("-$basic_late_inc minutes", strtotime($basic_out_time));
$dayEndTime = date('H:i:s', $dayEndBefore);


$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
    $title = "Attendance Details Extra Hour";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   
   $file_type = "vnd.ms-excel";
   $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')
   HEADER("Content-Type: application/$file_type");
   HEADER("Content-Disposition: attachment; filename=Attendance Details .$file_ending");
   HEADER("Pragma: no-cache");
   HEADER("Expires: 0");
   


   
$current_date =date('Y-m-d');
$search_twr = " 1";
if( !empty($_GET['month'])){
	$month = $_GET['month'];
} else {
    $month = date('m');
}
if( !empty($_GET['year'])){
	$year = $_GET['year'];
} else {
    $year = date('Y');
}
?>
<?php


////========================////
if (isset($_REQUEST['submit'])) {

   $aaa="";
   if($_REQUEST['empname']){
       $aaa .= "name ='" . $_REQUEST['empname'] . "' and ";
   }
   if($_REQUEST['empcode']){
      $aaa .= "empid ='" . $_REQUEST['empcode'] . "' and ";
   } 
   $aaa .= "company_id='" . $_SESSION['company_id'] . "'";

   $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
   $lastDayPrevMonth = date($year.'-'.$month.'-d', strtotime('last day of last month'));
   $aaaSal="where a.date between '".$firstDayPrevMonth."' and '".$lastDayPrevMonth."' and a.company='".$_SESSION['company']."' and a.b_id=0";
} else {
   $to_day =date('Y-m-d');
   $aaa .= "company_id='" . $_SESSION['company_id'] . "'";
   $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
   $lastDayPrevMonth = date($year.'-'.$month.'-d', strtotime('last day of last month'));
   $aaaSal="where a.company='".$_SESSION['company']."' and a.b_id=0 and a.date between '".$firstDayPrevMonth."' and '".$lastDayPrevMonth."'";
}
$aaa .= " AND date BETWEEN '".date("$year-$month-01")."' AND '".date("$year-$month-31")."' ";

      
 $qrytrans="select * from `attendance` where $aaa AND (punch_out > '".$basic_out_time."' OR punch_in < '".$basic_in_time."') AND (punch_in != '' OR punch_out != '')";



//// ======================////


			  
         $result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
         echo $_SESSION['company']."\n";
     echo "\t\t\t".$title."\n";

   
  echo "sno" ."\t". "EMP.ID" ."\t". "NAME" ."\t". "Designation" ."\t". "DATE" ."\t". "PUNCH-IN" ."\t". "PUNCH-OUT" ."\t". "WORK HOUR" ."\t". "Extra HOUR" ."\t". "Late HOUR" ."\t". "Total Extra HOUR" ."\t". "Payable Hours"."\t". "Paid Amount"."\t". "Gross Salary"."\n";
    $i=1; 
      while ($rowtrans = mysql_fetch_array($result1)){
		  
		   $qry_desig = "select designation from employee where eid ='".$rowtrans['empid']."'";
								$rs_desig = mysqli_fetch_assoc(mysqli_query($conn,$qry_desig));
         
         ///=================================
        $extraMin1 = "0";
        $extraMin1_s = "0";
        $from_time_s1 = "0";
        $from_time_s2 = "0";

        $extraMin = "0";
        $lateMin = "0";
        $extraHours = "0";
        $lateHours = "0";
        $workingHours="0";


        //===========
        
        $to_time = strtotime("$basic_in_time");
        $newPunchIn = $rowtrans['punch_in'];
        $from_time = strtotime("$newPunchIn");
        if($to_time > $from_time){
           $extraMin1 = abs($to_time - $from_time) / 60;
           $extraMin += $extraMin1;
        }
        if($overtime_appl <= $extraMin){
           $extraMinIn = $extraMin;
        } else {
           $extraMinIn = 0;
        }
        
        $to_time_s = strtotime("$basic_out_time");
        $newPunchOut_s = $rowtrans['punch_out'];
        $from_time_s = strtotime("$newPunchOut_s");
        if($from_time_s > $to_time_s){
           $extraMin1_s = abs($from_time_s - $to_time_s) / 60;
           $extraMin += $extraMin1_s;
        }
        
       
        $to_time_s1 = strtotime("$basic_in_time");
        $newPunchIn_s1 = $rowtrans['punch_in'];
        $from_time_s1 = strtotime("$newPunchIn_s1");
        if($from_time_s1 > $to_time_s1){
           $lateMin12 = abs($from_time_s1 - $to_time_s1) / 60;
           $lateMin += $lateMin12;
        }

        $to_time_s2 = strtotime("$basic_out_time");
        $newPunchOut_s2 = $rowtrans['punch_out'];
        $from_time_s2 = strtotime("$newPunchOut_s2");
        if($to_time_s2 > $from_time_s2){
           $lateMin12 = abs($to_time_s2 - $from_time_s2) / 60;
           $lateMin += $lateMin12;
        }
        

        $newPunchOut_s2 = $rowtrans['punch_out'];
        $from_time_s2 = strtotime("$newPunchOut_s2");
        if($to_time_s2 > $from_time_s2){
           $lateMin12 = abs($to_time_s2 - $from_time_s2) / 60;
           $lateMin += $lateMin12;
        }

        if($lateMin > $extraMin){
           $tot_minutes = ($lateMin - $extraMin);
        } else {
           $tot_minutes = ($extraMin - $lateMin);
        }
       
        $workingHours = abs(strtotime($rowtrans['punch_out']) - strtotime($rowtrans['punch_in'])) / 60;
        $workingHour = date('H:i', mktime(0,$workingHours));
        $extraHours = date('H:i', mktime(0,$extraMin));
        $lateHours = date('H:i', mktime(0,$lateMin));
        $total_hours = date('H:i', mktime(0,$tot_minutes));
        if($lateMin > $extraMin){
           $total_hours = "-".$total_hours;
           $payable_hr = "0:00";
           $payable_min = 0;
        } else {
           $total_hours = $total_hours;
           if($overtime_appl <= $tot_minutes){
              $payable_hr = $total_hours;
              $payable_min = $tot_minutes;
           } else {
              $payable_hr = "0:00";
              $payable_min = 0;
           }
        }
        $per_min_amount = 0;

        $day_in_current_month =cal_days_in_month(CAL_GREGORIAN,$month,$year);
        $sqlEmp = "select b_salary, hra, ea, ta, emp_tBouns, emp_tVehicle_maintenance1, emp_tVehicle_maintenance2, emp_tVehicle_maintenance, emp_tCompensatory, mobile_allownce from employee WHERE company='".$_SESSION['company']."' AND eid = '".$rowtrans['empid']."' LIMIT 0, 1";
        $sqlEmp = $conn->query($sqlEmp);
        while ($rowEmp = $sqlEmp->fetch_assoc()){
        // Amount Calculation ---------
           if($edu_all_type == '0'){
               $eAllowance = $rowEmp['b_salary']*$rowEmp['ea']/100;
           } else {
               $eAllowance = $rowEmp['ea'];
           }
   
           if($hra_type == '0'){
               $hra = $rowEmp['b_salary']*$rowEmp['hra']/100; 
           } else {
               $hra = $rowEmp['hra']; 
           }
        
           $gross_salary="0";
           foreach($gross_sal_cal as $gCal){
               if($gCal == '1'){
                   $gross_salary += $rowEmp['b_salary'];
               }
               if($gCal == '2'){
                   $gross_salary += $hra;
               }
               if($gCal == '3'){
                   $gross_salary += $rowEmp['ta'];
               }
               if($gCal == '4'){
                   $gross_salary += $eAllowance;
               }
               if($gCal == '5'){
                   $gross_salary += $rowEmp['emp_tBouns'];
               }
               if($gCal == '6'){
                   $gross_salary += $rowEmp['emp_tVehicle_maintenance1'];
               }
               if($gCal == '7'){
                   $gross_salary += $rowEmp['emp_tVehicle_maintenance2'];
               }
               if($gCal == '8'){
                   $gross_salary += $rowEmp['emp_tVehicle_maintenance'];
               }
               if($gCal == '9'){
                   $gross_salary += $rowEmp['emp_tCompensatory'];
               }
               if($gCal == '10'){
                   $gross_salary += $rowEmp['incentive'];
               }
               if($gCal == '11'){
                   $gross_salary += $rowEmp['pss'];
               }
               if($gCal == '12'){
                   $gross_salary += $rowEmp['arrears'];
               }
               if($gCal == '13'){
                   $gross_salary += $rowEmp['mobile_allownce'];
               }
               
           }
        }
         $per_day_amount = ($gross_salary/$day_in_current_month);
         $per_min_amount = ($per_day_amount / $per_day_working);
         $per_min_amount = ($per_min_amount * $late_early_amt1);
         $total_amount = ($per_min_amount * $payable_min);
        // Amount Calculation #END -------




///===============================

         

	 echo $i."\t".$rowtrans['empid']."\t".$rowtrans['name']."\t".$rs_desig['designation']."\t".$rowtrans['date']."\t".$rowtrans['punch_in']."\t".$rowtrans['punch_out']."\t".$workingHour."\t".$extraHours."\t".$lateHours."\t".$total_hours."\t".$payable_hr."\t".number_format($total_amount,2)."\t".number_format($gross_salary,2)."\n";
    $i++; 
     
   }

   ?>



   <?php
   }
   ?>