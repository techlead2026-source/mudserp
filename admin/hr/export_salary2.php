<style>
table tr td{
   border: 1px solid #ccc;
}

</style>

<?php
     include_once('chklogin.php');
     require_once('../config.php');
     if ($val==1){


       
   visited($_SERVER['REMOTE_ADDR'], 'Visited:Print Salary Downloaded Leads using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  


$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
$title = "Salary Slip";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
 $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')

/*
HEADER("Content-Type: application/$file_type");
HEADER("Content-Disposition: attachment; filename=SalarySlip .$file_ending");
HEADER("Pragma: no-cache");
HEADER("Expires: 0");
*/


?>
<?php

function total_weekly_off($month,$year,$day){
   $sundays=0;
   $total_days=cal_days_in_month(CAL_GREGORIAN, $month, $year);
   for($i=1;$i<=$total_days;$i++)
   if(date('N',strtotime($year.'-'.$month.'-'.$i))==$day)
   $sundays++;
   return $sundays;
}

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

$qrytrans="select * from salary_settings where company_id='".$_SESSION['company_id']."'";  //	
$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
while ($rowtrans = mysql_fetch_array($rstrans)){    
   $gross_sal_cal=$rowtrans['gross_sal_cal'];
   $pf_emp_cal = $rowtrans['pf_emp_cal'];
   $esi_emp_cal=$rowtrans['esi_emp_cal'];
   $pf_empyr_cal = $rowtrans['pf_empyr_cal'];
   $esi_empyr_cal = $rowtrans['esi_empyr_cal'];
   $net_sal_cal = $rowtrans['net_sal_cal'];
   $ctc_cal = $rowtrans['ctc_cal'];
}

$qrytrans="select * from public_settings where company='".$_SESSION['company']."'";  //	
$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
while ($rowtrans = mysql_fetch_array($rstrans)){    
   //PF Setting
   $pf_setting=$rowtrans['pf_setting'];
   $PF_val=$rowtrans['PF_val'];
   $pf_amount_limit = $rowtrans['pf_amount_limit'];
   $esi_amount_limit = $rowtrans['esi_amount_limit'];
   $pf_per = $rowtrans['pf_per'];
   $grs_lmt_emplr_pf = $rowtrans['grs_lmt_emplr_pf'];
   $emplr_pf_limit = $rowtrans['emplr_pf_limit'];
   $emplr_pf_per = $rowtrans['emplr_pf_per'];
   // ESI Setting
   $esi_setting = $rowtrans['esi_setting'];
   $esi = $rowtrans['esi'];
   $esi_per = $rowtrans['esi_per'];
   $grs_lmt_emplr_esi = $rowtrans['grs_lmt_emplr_esi'];
   $emplr_esi_per = $rowtrans['emplr_esi_per'];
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

   $emp_welf_amt = $rowtrans['emp_welf_amt'];
   $emplr_welf_amt = $rowtrans['emplr_welf_amt'];

   // Leave Holidays ---
   $cl_comp=$rowtrans['cl'];
   $pl_comp=$rowtrans['pl'];
   $sl_comp=$rowtrans['sl'];
   $lwp_comp=$rowtrans['lwp'];
   $pal_comp=$rowtrans['pal'];
   $mal_comp=$rowtrans['mal'];
   
   $cl1_comp=$rowtrans['cl1'];
   $pl1_comp=$rowtrans['pl1'];
   $sl1_comp=$rowtrans['sl1'];
   $lwp1_comp=$rowtrans['lwp1'];
   $pal1_comp=$rowtrans['pal1'];
   $mal1_comp=$rowtrans['mal1'];
   
   $cl2_comp=$rowtrans['cl2'];
   $pl2_comp=$rowtrans['pl2'];
   $sl2_comp=$rowtrans['sl2'];
   $lwp2_comp=$rowtrans['lwp2'];
   $pal2_comp=$rowtrans['pal2'];
   $mal2_comp=$rowtrans['mal2'];
}
$to_time1 = strtotime($basic_in_time);
$from_time1 = strtotime($basic_out_time);
$per_day_working = round(abs($to_time1 - $from_time1) / 60,2);
// ===== HR Setting For Flat/Percentage #END ---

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


// === SEARCH
$s_date = date('Y-m-d',strtotime($_GET['s_date']));
if(isset($_GET['e_date'])){
	$e_date = date('Y-m-d',strtotime($_GET['e_date']));
} else {
	$e_date = date('Y-m-d');
}

// if(!empty($_GET['search'])){
// 	$aaa="where a.date between '".$s_date."' and '".$e_date."' and a.name like '%".$_GET['userid']."%' and a.sno like '%".$_GET['sid']."%' and a.company='".$_SESSION['company']."' and a.b_id=0";
// } else {
// 	$aaa="where a.company='".$_SESSION['company']."' and a.b_id=0";
// }
if(!empty($_GET['search'])){
   if( !empty($_GET['month'])){
      $data['month_get'] = $_GET['month'];
      $month = $_GET['month'];
   } else{
      $data['month_get'] = date('m', strtotime("-1 month"));
      $month = date('m', strtotime("-1 month"));
   }
   if( !empty($_GET['year'])){
      $data['year_get'] = $_GET['year'];
      $year = $_GET['year'];
   } else{
      $data['year_get'] = date('Y');
      $year = date('Y');
   }

   $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
   $lastDayPrevMonth = date($year.'-'.$month.'-d', strtotime('last day of last month'));
	$aaa="where a.date between '".$firstDayPrevMonth."' and '".$lastDayPrevMonth."' and a.name like '%".$_GET['userid']."%' and a.sno like '%".$_GET['sid']."%' and a.company='".$_SESSION['company']."' and a.b_id=0";
} else {
	$month = date('m', strtotime("-1 month"));
   if($month == '12'){
   $year = date("Y",strtotime("-1 year"));
   } else {
   $year = date('Y');
   }
   $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
   $lastDayPrevMonth = date($year.'-'.$month.'-d', strtotime('last day of last month'));
   

   $aaa="where a.company='".$_SESSION['company']."' and a.b_id=0 and a.date between '".$firstDayPrevMonth."' and '".$lastDayPrevMonth."'";
}
// === SEARCH #END

$qrytrans="select a.*,  b.*, b.sno as emp_ids, b.report_to, b.department,b.location, b.join_date, b.uan,b.pf as pfemp from salary a join employee b ON b.eid = a.code  $aaa AND b.company = '".$_SESSION['company']."' AND b.p_type != 'DailyWages' GROUP BY a.sno order by a.date DESC";
$result1=  mysql_query($qrytrans);


echo $_SESSION['company']."<br>";
echo "\t\t\t".$title."<br>";

// Monthly off..                                    
$firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
$lastDayPrevMonth = date($year.'-'.$month.'-d', strtotime('last day of last month'));

$weekly_off = explode(",",$weekly_off);
$num_sundays="0";
foreach($weekly_off as $day){
   $num_sundays += total_weekly_off($month,$year,$day);
}

foreach($weekly_off as $day){
   if($day == '8'){
      $num_sundays += 2;
   }
   if($day == '9'){
      $num_sundays += 2;
   }
}

//Company Holidays --
$comp_leave="select id from `leave` where company_id='".$_SESSION['company_id']."' and (`s_date` >= '".$firstDayPrevMonth."' AND `e_date` <= '".$lastDayPrevMonth."') ";
$ResCompLeave=  mysql_query($comp_leave);          
$tot_comp_leave = mysql_num_rows($ResCompLeave);

$paid_leave = "0";

$day_in_current_month =cal_days_in_month(CAL_GREGORIAN,$month,$year);

?>


<table class="table table-bordered">
   <thead>
   <tr>
      <td>sno</td> 
      <td>Reporting Manager</td>
      <td>Employee ID</td>
      <td>User ID</td>
      <td>Employee Name</td>
      <td>Department</td>
      <td>Job Location</td>
      <td>D.O.J</td>
      <td>BANK NAME</td>
      <td>Account No</td>
      <td>IFSC Code</td>
      <td>UAN</td>
      <td>ESI</td>
      <td>Days in a Month</td>
      <td>Basic</td>
      <td>HRA</td>
      <td>Transport Allowance</td>
      <td>Education allowance</td>
      <td>Medical Allowance</td>
      <td>Advance Bonus</td>
      <td>Insurance</td>
      <td>Other Allowance</td>
      <td>Compensatory Allowance</td>
      <td>Incentive</td>
      <td>Performance Sharing Scheme</td>
      <td>Arrears</td>
      <td>Mobile Allownce</td>
      <td>TDS</td>
      <td>Other deduction</td>
      <td>Gross Salary</td>
      <td>PF EMP</td>
      <td>ESIC EMP</td>
      <td>State Welfare Employee Amount</td>
      <td>State Welfare Employer Amount</td>
      <td>Net Salary</td>
      <td>PF Employer</td>
      <td>ESI Employer</td>
      <td>CTC</td>
      <td>Paid Days</td>
      <td>Basic</td>
      <td>HRA</td>
      <td>Transport Allowance</td>
      <td>Education allowance</td>
      <td>Medical Allowance</td>
      <td>Advance Bonus</td>
      <td>Insurance</td>
      <td>Other Allowance</td>
      <td>Compensatory Allowance</td>
      <td>Incentive</td>
      <td>Performance Sharing Scheme</td>
      <td>Arrears</td>
      <td>Mobile Allownce</td>
      <td>TDS</td>
      <td>Other deduction</td>
      <td>Gross Salary</td>
      <td>PF EMP</td>
      <td>ESIC EMP</td>
      <td>Net Salary</td>
      <td>PF Employer</td>
      <td>ESI Employer</td>
      <td>CTC</td>
   </tr>
   </thead>
   <tbody>
   <?php
   $i=1; 
   $gross_salary ="0";
   $bonus="0";
   $pf_employee = "0";
   $esi_employee = "0";
   $net_salary = "0";
   $pf_employer = "0";
   $esi_employer = "0";
   $ctc = "0";
   $paid_days = "0";
   
   $basic1 = "0";
   $hra1 = "0";
   $conv1 = "0";
   $ma1 = "0";
   $ca1 = "0";
   $others1 = "0";
   $cca1 = "0";
   $gross_salary1 = "0";
   $bonus1 = "0";
   $pf_emp1 = "0";
   $esi_emp1 = "0";
   $net_salary1 = "0";
   $pf_employer1 = "0";
   $esi_employer1 = "0";
   $ctc1 = "0";
   $mobile_allownce = "0";
   $voluntory_ded_amount = "";
   $advance_ded = "";
   
   $net_salary2 = "";
   $total_ctc = "";
   $one_time_charge = "";
   $monthly_charge = "";
   $final_ctc = "";
   $igst = "";
   $invoice_amount = "";
   $attendance = "0";

   $gross_sal_cal = explode(",",$gross_sal_cal);
   $pf_emp_cal = explode(",", $pf_emp_cal);
   $esi_emp_cal = explode(",", $esi_emp_cal);
   $net_sal_cal = explode(",", $net_sal_cal);
   $pf_empyr_cal = explode(",", $pf_empyr_cal);
   $esi_empyr_cal = explode(",", $esi_empyr_cal);
   $ctc_cal = explode(",", $ctc_cal);
   
   while ($rowtrans = mysql_fetch_array($result1)){
      
      if($edu_all_type == '0'){
         $eAllowance = $rowtrans['basic']*$rowtrans['ea']/100;
      } else {
         $eAllowance = $rowtrans['ea'];
      }

      if($hra_type == '0'){
         $hra = $rowtrans['basic']*$rowtrans['hra']/100; 
      } else {
         $hra = $rowtrans['hra']; 
      }
   
      echo "<tr>";
      // Half Day Calculation
      $lateCount="0";
      ####$comp_att="select COUNT(id) as ids from `attendance` where name = '".$rowtrans['name']."' AND company_id='".$_SESSION['company_id']."' and (`date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."') AND (Punch_in > '".$dayStartTime."' OR Punch_out < '".$dayEndTime."') ";
      $comp_att="select COUNT(id) as ids from `attendance` where name = '".$rowtrans['name']."' AND company_id='".$_SESSION['company_id']."' and (`date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."') AND Punch_in > '".$dayStartTime."' ";
      $ResEmpAtt=  mysql_query($comp_att);
      while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
         $lateCount = $rowEmpAtt['ids'];
      }
      
      if($lateCount > 0){
         $lateDays123 = floor($lateCount/$late_early_count);
      } else {
         $lateDays123 = 0;
      }
      if($lateDays123 > 0){
         $halfDays = ($lateDays123*0.5);
      } else {
         $halfDays = 0; 
      }
      // Extra/Late Calculation ===========
      // ---------- Extra Working
      $extraMin="0";
      $lateMin="0";

      $dayStartTime_for_overtime = date("H:i:s", strtotime("$basic_in_time - $overtime_appl minutes") );
      $comp_att="select id, Punch_in from `attendance` where name = '".$rowtrans['name']."' AND company_id='".$_SESSION['company_id']."' and `date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."' AND Punch_in < '".$dayStartTime_for_overtime."' ORDER BY id ASC LIMIT 0, 1 ";
      $ResEmpAtt=  mysql_query($comp_att);
      while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
         $to_time = strtotime("$basic_in_time");
         $newPunchIn = $rowEmpAtt['Punch_in'];
         $from_time = strtotime("$newPunchIn");
         $extraMin1 = abs($to_time - $from_time) / 60;
         $extraMin += $extraMin1;
      }
      $dayEndTime_for_overtime = date("H:i:s", strtotime("$basic_out_time + $overtime_appl minutes") );
      $comp_att="select id, Punch_out from `attendance` where name = '".$rowtrans['name']."' AND company_id='".$_SESSION['company_id']."' and `date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."' AND Punch_out > '".$dayEndTime_for_overtime."' ORDER BY id DESC LIMIT 0, 1 ";
      $ResEmpAtt=  mysql_query($comp_att);
      while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
         $to_time = strtotime("$basic_out_time");
         $newPunchOut = $rowEmpAtt['Punch_out'];
         $from_time = strtotime("$newPunchOut");
         $extraMin1 = abs($to_time - $from_time) / 60;
         $extraMin += $extraMin1;
      }
      $comp_att="select id, Punch_in from `attendance` where name = '".$rowtrans['name']."' AND company_id='".$_SESSION['company_id']."' and `date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."' AND Punch_in > '".$dayStartTime."' ORDER BY id ASC LIMIT 0, 1 ";
      $ResEmpAtt=  mysql_query($comp_att);
      while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
         $to_time = strtotime("$basic_in_time");
         $newPunchIn = $rowEmpAtt['Punch_in'];
         $from_time = strtotime("$newPunchIn");
         $lateMin += abs($to_time - $from_time) / 60;
      }
      // Early Out
      $comp_att="select id, Punch_out from `attendance` where name = '".$rowtrans['name']."' AND company_id='".$_SESSION['company_id']."' and `date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."' AND Punch_out < '".$dayEndTime."' ORDER BY id DESC LIMIT 0, 1 ";
      $ResEmpAtt=  mysql_query($comp_att);
      while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
         $to_time = strtotime("$basic_out_time");
         $newPunchOut = $rowEmpAtt['Punch_out'];
         $from_time = strtotime("$newPunchOut");
         $lateMin += abs($to_time - $from_time) / 60;
      }
      /*
      for($i=0; $i <= $day_in_current_month; $i++){
         $new_date = date('Y-m-d', strtotime("+$i day", strtotime($firstDayPrevMonth)));
         // Extra In
         
         $comp_att="select id, Punch_in from `attendance` where name = '".$rowtrans['name']."' AND company_id='".$_SESSION['company_id']."' and `date` = '".$new_date."' AND Punch_in < '".$dayStartTime1."' ORDER BY id ASC LIMIT 0, 1 ";
         $ResEmpAtt=  mysql_query($comp_att);
         while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
           $to_time = strtotime("$basic_in_time");
           $newPunchIn = $rowEmpAtt['Punch_in'];
           $from_time = strtotime("$newPunchIn");
           $extraMin1 = abs($to_time - $from_time) / 60;
           $extraMin += $extraMin1;
         }
         // Extra Out
         echo "<br>";
         echo $comp_att="select id, Punch_out from `attendance` where name = '".$rowtrans['name']."' AND company_id='".$_SESSION['company_id']."' and `date` = '".$new_date."' AND Punch_out > '".$dayEndTime1."' ORDER BY id DESC LIMIT 0, 1 ";
         echo "<br>";
         $ResEmpAtt=  mysql_query($comp_att);
         while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
           $to_time = strtotime("$basic_out_time");
           $newPunchOut = $rowEmpAtt['Punch_out'];
           $from_time = strtotime("$newPunchOut");
           $extraMin1 = abs($to_time - $from_time) / 60;
           $extraMin += $extraMin1;
         }
      }
       echo "ExtraMin:- ". $extraMin;
      */
       // ----------
       // ---------- Late Working --
       /*
      for($i=0; $i < $day_in_current_month; $i++){
         $new_date = date('Y-m-d', strtotime("+$i day", strtotime($firstDayPrevMonth)));
         // Late In
         $comp_att="select id, Punch_in from `attendance` where name = '".$rowtrans['name']."' AND company_id='".$_SESSION['company_id']."' and `date` = '".$new_date."' AND Punch_in > '".$dayStartTime."' ORDER BY id ASC LIMIT 0, 1 ";
         $ResEmpAtt=  mysql_query($comp_att);
         while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
           $to_time = strtotime("$basic_in_time");
           $newPunchIn = $rowEmpAtt['Punch_in'];
           $from_time = strtotime("$newPunchIn");
           $lateMin += abs($to_time - $from_time) / 60;
         }
         // Early Out
         $comp_att="select id, Punch_out from `attendance` where name = '".$rowtrans['name']."' AND company_id='".$_SESSION['company_id']."' and `date` = '".$new_date."' AND Punch_out < '".$dayEndTime."' ORDER BY id DESC LIMIT 0, 1 ";
         $ResEmpAtt=  mysql_query($comp_att);
         while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
           $to_time = strtotime("$basic_out_time");
           $newPunchOut = $rowEmpAtt['Punch_out'];
           $from_time = strtotime("$newPunchOut");
           $lateMin += abs($to_time - $from_time) / 60;
         }
       }
      */
      // Extra/Late Calculation ===========
       $extraMin = ($extraMin * $late_early_amt1);
       $lateMin = ($lateMin * $late_early_amt);
       if($extraMin > 0){
         $extraMinDay = $extraMin/$per_day_working;
       } else {
         $extraMinDay = "0";
       }
       if($lateMin > 0){
         $lateMinDay = $lateMin/$per_day_working;
       } else {
         $lateMinDay = "0";
       }
       
      // Extra/Late Calculation #END ===========

      $attendance = "0";
      $paid_days = "0";
      $comp_att="select COUNT(id) as workingDayss from `attendance` where name = '".$rowtrans['name']."' AND company_id='".$_SESSION['company_id']."' and (`date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."') ";
      $ResEmpAtt=  mysql_query($comp_att);
      while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
         $attendance = $rowEmpAtt['workingDayss'];
      }
      
      // Paid Leave ---
      $cl_dr = $pl_dr = $sl_dr = $lwp_dr = $pal_dr = $mal_dr = 0;
      $comp_att="select cl_dr, pl_dr, sl_dr, lwp_dr, pal_dr, mal_dr FROM `leave_details` where emp_id = '".$rowtrans['emp_ids']."' AND lwp_cr != '1' AND company_id='".$_SESSION['company_id']."' and (`leave_months` >= '".$firstDayPrevMonth."' AND `leave_months` <= '".$lastDayPrevMonth."') ";
      $ResEmpAtt=  mysql_query($comp_att);
      while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
         $cl_dr +=$row2['cl_dr']; 
         $pl_dr +=$row2['pl_dr']; 
         $sl_dr +=$row2['sl_dr']; 
         $lwp_dr +=$row2['lwp_dr']; 
         $pal_dr +=$row2['pal_dr']; 
         $mal_dr +=$row2['mal_dr'];
      }
      if($rowtrans['p_type'] == 'Contract'){
         if($cl1_comp < $cl_dr){
            $cl_avl = $cl1_comp;
         } else {
            $cl_avl = $cl_dr;
         }
         if($pl1_comp < $pl_dr){
            $pl_avl = $pl1_comp;
         } else {
            $pl_avl = $pl_dr;
         }
         if($sl1_comp < $sl_dr){
            $sl_avl = $sl1_comp;
         } else {
            $sl_avl = $sl_dr;
         }
         if($lwp1_comp < $lwp_dr){
            $lwp_avl = $lwp1_comp;
         } else {
            $lwp_avl = $lwp_dr;
         }
         if($pal1_comp < $pal_dr){
            $pal_avl = $pal1_comp;
         } else {
            $pal_avl = $pal_dr;
         }
         if($mal1_comp < $mal_dr){
            $mal_avl = $mal1_comp;
         } else {
            $mal_avl = $mal_dr;
         }
      } else if($rowtrans['p_type'] == 'Trainee'){
         if($cl2_comp < $cl_dr){
            $cl_avl = $cl2_comp;
         } else {
            $cl_avl = $cl_dr;
         }
         if($pl2_comp < $pl_dr){
            $pl_avl = $pl2_comp;
         } else {
            $pl_avl = $pl_dr;
         }
         if($sl2_comp < $sl_dr){
            $sl_avl = $sl2_comp;
         } else {
            $sl_avl = $sl_dr;
         }
         if($lwp2_comp < $lwp_dr){
            $lwp_avl = $lwp2_comp;
         } else {
            $lwp_avl = $lwp_dr;
         }
         if($pal2_comp < $pal_dr){
            $pal_avl = $pal2_comp;
         } else {
            $pal_avl = $pal_dr;
         }
         if($mal2_comp < $mal_dr){
            $mal_avl = $mal2_comp;
         } else {
            $mal_avl = $mal_dr;
         }
      } else {
         if($cl_comp < $cl_dr){
            $cl_avl = $cl_comp;
         } else {
            $cl_avl = $cl_dr;
         }
         if($pl_comp < $pl_dr){
            $pl_avl = $pl_comp;
         } else {
            $pl_avl = $pl_dr;
         }
         if($sl_comp < $sl_dr){
            $sl_avl = $sl_comp;
         } else {
            $sl_avl = $sl_dr;
         }
         if($lwp_comp < $lwp_dr){
            $lwp_avl = $lwp_comp;
         } else {
            $lwp_avl = $lwp_dr;
         }
         if($pal_comp < $pal_dr){
            $pal_avl = $pal_comp;
         } else {
            $pal_avl = $pal_dr;
         }
         if($mal_comp < $mal_dr){
            $mal_avl = $mal_comp;
         } else {
            $mal_avl = $mal_dr;
         }
      }
      $total__paid_leave_in_month = ($cl_avl + $pl_avl + $sl_avl + $lwp_avl + $pal_avl + $mal_avl);

      // Gross Salry from Settings
      $gross_salary="0";
      foreach($gross_sal_cal as $gCal){
         if($gCal == '1'){
            $gross_salary += $rowtrans['basic'];
         }
         if($gCal == '2'){
            $gross_salary += $hra;
         }
         if($gCal == '3'){
            $gross_salary += $rowtrans['ta'];
         }
         if($gCal == '4'){
            $gross_salary += $eAllowance;
         }
         if($gCal == '5'){
            $gross_salary += $rowtrans['emp_tBouns'];
         }
         if($gCal == '6'){
            $gross_salary += $rowtrans['emp_tVehicle_maintenance1'];
         }
         if($gCal == '7'){
            $gross_salary += $rowtrans['emp_tVehicle_maintenance2'];
         }
         if($gCal == '8'){
            $gross_salary += $rowtrans['emp_tVehicle_maintenance'];
         }
         if($gCal == '9'){
            $gross_salary += $rowtrans['emp_tCompensatory'];
         }
         if($gCal == '10'){
            $gross_salary += $rowtrans['incentive'];
         }
         if($gCal == '11'){
            $gross_salary += $rowtrans['pss'];
         }
         if($gCal == '12'){
            $gross_salary += $rowtrans['arrears'];
         }
         if($gCal == '13'){
            $gross_salary += $rowtrans['mobile_allownce'];
         }
         if($gCal == '14'){
            $gross_salary -= $rowtrans['other'];
         }
         if($gCal == '15'){
            $gross_salary -= $rowtrans['tds'];
         }
      }
      

      //PF Employee --
      if(!empty($pf_emp_cal)){
         $pf_empVal = "0";
         foreach($pf_emp_cal as $gCal){
            if($gCal == '1'){
               $pf_empVal += $rowtrans['basic'];
            }
            if($gCal == '2'){
               $pf_empVal += $hra;
            }
            if($gCal == '3'){
               $pf_empVal += $rowtrans['ta'];
            }
            if($gCal == '4'){
               $pf_empVal += $eAllowance;
            }
            if($gCal == '5'){
               $pf_empVal += $rowtrans['emp_tBouns'];
            }
            if($gCal == '6'){
               $pf_empVal += $rowtrans['emp_tVehicle_maintenance1'];
            }
            if($gCal == '7'){
               $pf_empVal += $rowtrans['emp_tVehicle_maintenance2'];
            }
            if($gCal == '8'){
               $pf_empVal += $rowtrans['emp_tVehicle_maintenance'];
            }
            if($gCal == '9'){
               $pf_empVal += $rowtrans['emp_tCompensatory'];
            }
            if($gCal == '10'){
               $pf_empVal += $rowtrans['incentive'];
            }
            if($gCal == '11'){
               $pf_empVal += $rowtrans['pss'];
            }
            if($gCal == '12'){
               $pf_empVal += $rowtrans['arrears'];
            }
            if($gCal == '13'){
               $pf_empVal += $rowtrans['mobile_allownce'];
            }
            if($gCal == '14'){
               $pf_empVal -= $rowtrans['other'];
            }
            if($gCal == '15'){
               $pf_empVal -= $rowtrans['tds'];
            }
         }
         $tot_pf_employee = ($gross_salary - $pf_empVal);
      } else {
         $tot_pf_employee = $gross_salary;
      }
      
      if($tot_pf_employee > $PF_val){
         $pf_employee = $pf_amount_limit;
      } else {
         $pf_employee = ($tot_pf_employee*$pf_per)/100;
      }
      if($pf_setting == "Yes"){
         $pf_employee = $pf_employee;
      } else {
         $pf_employee = "0";
      }
      //ESI Employee
      if(!empty($esi_emp_cal)){
         $esi_empVal = "0";
         foreach($esi_emp_cal as $gCal){
            if($gCal == '1'){
               $esi_empVal += $rowtrans['basic'];
            }
            if($gCal == '2'){
               $esi_empVal += $hra;
            }
            if($gCal == '3'){
               $esi_empVal += $rowtrans['ta'];
            }
            if($gCal == '4'){
               $esi_empVal += $eAllowance;
            }
            if($gCal == '5'){
               $esi_empVal += $rowtrans['emp_tBouns'];
            }
            if($gCal == '6'){
               $esi_empVal += $rowtrans['emp_tVehicle_maintenance1'];
            }
            if($gCal == '7'){
               $esi_empVal += $rowtrans['emp_tVehicle_maintenance2'];
            }
            if($gCal == '8'){
               $esi_empVal += $rowtrans['emp_tVehicle_maintenance'];
            }
            if($gCal == '9'){
               $esi_empVal += $rowtrans['emp_tCompensatory'];
            }
            if($gCal == '10'){
               $esi_empVal += $rowtrans['incentive'];
            }
            if($gCal == '11'){
               $esi_empVal += $rowtrans['pss'];
            }
            if($gCal == '12'){
               $esi_empVal += $rowtrans['arrears'];
            }
            if($gCal == '13'){
               $esi_empVal += $rowtrans['mobile_allownce'];
            }
            if($gCal == '14'){
               $esi_empVal -= $rowtrans['other'];
            }
            if($gCal == '15'){
               $esi_empVal -= $rowtrans['tds'];
            }
         }
         $tot_esi_employee = ($gross_salary - $esi_empVal);
      } else {
         $tot_esi_employee = $gross_salary;
      }
      if($tot_esi_employee > $esi){
         $esi_employee = $esi_amount_limit;
      } else {
         $esi_employee = ($tot_esi_employee*$esi_per)/100;
      }
      if($esi_setting == "Yes"){
         $esi_employee = $esi_employee;
      } else {
         $esi_employee = "0";
      }
      //Net Salary --
      if(!empty($net_sal_cal)){
         $net_salVal = "0";
         foreach($net_sal_cal as $gCal){
            if($gCal == '1'){
               $net_salVal += $pf_employee;
            }
            if($gCal == '2'){
               $net_salVal += $esi_employee;
            }
            if($gCal == '3'){
               $net_salVal += $emp_welf_amt;
            }
            if($gCal == '4'){
               $net_salVal += $emplr_welf_amt;
            }
         }
         $net_salary = ($gross_salary - $net_salVal);
      } else {
         $net_salary = $gross_salary;
      }
      //PF Employer --
      if(!empty($pf_empyr_cal)){
         $pf_emplrVal = "0";
         foreach($pf_empyr_cal as $gCal){
            if($gCal == '1'){
               $pf_emplrVal += $rowtrans['basic'];
            }
            if($gCal == '2'){
               $pf_emplrVal += $hra;
            }
            if($gCal == '3'){
               $pf_emplrVal += $rowtrans['ta'];
            }
            if($gCal == '4'){
               $pf_emplrVal += $eAllowance;
            }
            if($gCal == '5'){
               $pf_emplrVal += $rowtrans['emp_tBouns'];
            }
            if($gCal == '6'){
               $pf_emplrVal += $rowtrans['emp_tVehicle_maintenance1'];
            }
            if($gCal == '7'){
               $pf_emplrVal += $rowtrans['emp_tVehicle_maintenance2'];
            }
            if($gCal == '8'){
               $pf_emplrVal += $rowtrans['emp_tVehicle_maintenance'];
            }
            if($gCal == '9'){
               $pf_emplrVal += $rowtrans['emp_tCompensatory'];
            }
            if($gCal == '10'){
               $pf_emplrVal += $rowtrans['incentive'];
            }
            if($gCal == '11'){
               $pf_emplrVal += $rowtrans['pss'];
            }
            if($gCal == '12'){
               $pf_emplrVal += $rowtrans['arrears'];
            }
            if($gCal == '13'){
               $pf_emplrVal += $rowtrans['mobile_allownce'];
            }
            if($gCal == '14'){
               $pf_emplrVal -= $rowtrans['other'];
            }
            if($gCal == '15'){
               $pf_emplrVal -= $rowtrans['tds'];
            }
         }
         $tot_pf_employer = ($gross_salary - $pf_emplrVal);
      } else {
         $tot_pf_employer = $gross_salary;
      }
      
      if($tot_pf_employer > $grs_lmt_emplr_pf){
         $pf_employer = $emplr_pf_limit;
      } else {
         $pf_employer = ($tot_pf_employer*$emplr_pf_per)/100;
      }
      if($pf_setting == "Yes"){
         $pf_employer = $pf_employer;
      } else {
         $pf_employer = "0";
      }
      //ESI Employee
      if(!empty($esi_empyr_cal)){
         $esi_emplrVal = "0";
         foreach($esi_empyr_cal as $gCal){
            if($gCal == '1'){
               $esi_emplrVal += $rowtrans['basic'];
            }
            if($gCal == '2'){
               $esi_emplrVal += $hra;
            }
            if($gCal == '3'){
               $esi_emplrVal += $rowtrans['ta'];
            }
            if($gCal == '4'){
               $esi_emplrVal += $eAllowance;
            }
            if($gCal == '5'){
               $esi_emplrVal += $rowtrans['emp_tBouns'];
            }
            if($gCal == '6'){
               $esi_emplrVal += $rowtrans['emp_tVehicle_maintenance1'];
            }
            if($gCal == '7'){
               $esi_emplrVal += $rowtrans['emp_tVehicle_maintenance2'];
            }
            if($gCal == '8'){
               $esi_emplrVal += $rowtrans['emp_tVehicle_maintenance'];
            }
            if($gCal == '9'){
               $esi_emplrVal += $rowtrans['emp_tCompensatory'];
            }
            if($gCal == '10'){
               $esi_emplrVal += $rowtrans['incentive'];
            }
            if($gCal == '11'){
               $esi_emplrVal += $rowtrans['pss'];
            }
            if($gCal == '12'){
               $esi_emplrVal += $rowtrans['arrears'];
            }
            if($gCal == '13'){
               $esi_emplrVal += $rowtrans['mobile_allownce'];
            }
            if($gCal == '14'){
               $esi_emplrVal -= $rowtrans['other'];
            }
            if($gCal == '15'){
               $esi_emplrVal -= $rowtrans['tds'];
            }
         }
         $tot_esi_employer = ($gross_salary - $esi_emplrVal);
      } else {
         $tot_esi_employer = $gross_salary;
      }
      if($tot_esi_employer > $grs_lmt_emplr_esi){
         $esi_employer = $emplr_esi_limit;
      } else {
         $esi_employer = ($tot_esi_employer*$emplr_esi_per)/100;
      }
      if($esi_setting == "Yes"){
         $esi_employer = $esi_employer;
      } else {
         $esi_employer = "0";
      }
      //CTC Amount --
      if(!empty($ctc_cal)){
         $ctcVal = "0";
         foreach($ctc_cal as $gCal){
            if($gCal == '1'){
               $ctcVal += $pf_employee;
            }
            if($gCal == '2'){
               $ctcVal += $esi_employee;
            }
         }
         $ctc = ($gross_salary + $ctcVal);
      } else {
         $ctc = $gross_salary;
      }

      // Update Exact Salary
      echo "Extra WDays:- ". $extraMinDay; echo "<br>";
      echo "Half Day:- " . $halfDays; echo "<br>";
      echo "Late WDay:- ". $lateMinDay; echo "<br>";
      $paid_days = ($attendance + $total__paid_leave_in_month + $tot_comp_leave + $num_sundays + $extraMinDay) - ( $halfDays + $lateMinDay);
      $basic1 = (($rowtrans['basic']/$day_in_current_month)*$paid_days);
      $hra1 = (($hra/$day_in_current_month)*$paid_days);
      $ta1 = (($rowtrans['ta']/$day_in_current_month)*$paid_days);
      $eAllowance1 = (($eAllowance/$day_in_current_month)*$paid_days);
      $medAll1 = (($rowtrans['emp_tBouns']/$day_in_current_month)*$paid_days);
      $advnceBonuce1 = (($rowtrans['emp_tVehicle_maintenance1']/$day_in_current_month)*$paid_days);
      $insurance1 = (($rowtrans['emp_tVehicle_maintenance2']/$day_in_current_month)*$paid_days);
      $other_all1 = (($rowtrans['emp_tVehicle_maintenance']/$day_in_current_month)*$paid_days);
      $compAll1 = (($rowtrans['emp_tCompensatory']/$day_in_current_month)*$paid_days);
      $incentive1 = (($rowtrans['incentive']/$day_in_current_month)*$paid_days);
      $pss1 = (($rowtrans['pss']/$day_in_current_month)*$paid_days);
      $arrears1 = (($rowtrans['arrears']/$day_in_current_month)*$paid_days);
      $mobile_allownce1 = (($rowtrans['mobile_allownce']/$day_in_current_month)*$paid_days);

      // New Gross Salary
      $gross_salary1="0";
      foreach($gross_sal_cal as $gCal){
         if($gCal == '1'){
            $gross_salary1 += $basic1;
         }
         if($gCal == '2'){
            $gross_salary1 += $hra1;
         }
         if($gCal == '3'){
            $gross_salary1 += $ta1;
         }
         if($gCal == '4'){
            $gross_salary1 += $eAllowance1;
         }
         if($gCal == '5'){
            $gross_salary1 += $medAll1;
         }
         if($gCal == '6'){
            $gross_salary1 += $advnceBonuce1;
         }
         if($gCal == '7'){
            $gross_salary1 += $insurance1;
         }
         if($gCal == '8'){
            $gross_salary1 += $other_all1;
         }
         if($gCal == '9'){
            $gross_salary1 += $compAll1;
         }
         if($gCal == '10'){
            $gross_salary1 += $incentive1;
         }
         if($gCal == '11'){
            $gross_salary1 += $pss1;
         }
         if($gCal == '12'){
            $gross_salary1 += $arrears1;
         }
         if($gCal == '13'){
            $gross_salary1 += $mobile_allownce1;
         }
         if($gCal == '14'){
            $gross_salary1 -= $rowtrans['other'];
         }
         if($gCal == '15'){
            $gross_salary1 -= $rowtrans['tds'];
         }
      }

      //New PF Employee --
      if(!empty($pf_emp_cal)){
         $pf_empVal1 = "0";
         foreach($pf_emp_cal as $gCal){
            if($gCal == '1'){
               $pf_empVal1 += $basic1;
            }
            if($gCal == '2'){
               $pf_empVal1 += $hra1;
            }
            if($gCal == '3'){
               $pf_empVal1 += $ta1;
            }
            if($gCal == '4'){
               $pf_empVal1 += $eAllowance1;
            }
            if($gCal == '5'){
               $pf_empVal1 += $medAll1;
            }
            if($gCal == '6'){
               $pf_empVal1 += $advnceBonuce1;
            }
            if($gCal == '7'){
               $pf_empVal1 += $insurance1;
            }
            if($gCal == '8'){
               $pf_empVal1 += $other_all1;
            }
            if($gCal == '9'){
               $pf_empVal1 += $compAll1;
            }
            if($gCal == '10'){
               $pf_empVal1 += $incentive1;
            }
            if($gCal == '11'){
               $pf_empVal1 += $pss1;
            }
            if($gCal == '12'){
               $pf_empVal1 += $arrears1;
            }
            if($gCal == '13'){
               $pf_empVal1 += $mobile_allownce1;
            }
            if($gCal == '14'){
               $pf_empVal1 -= $rowtrans['other'];
            }
            if($gCal == '15'){
               $pf_empVal1 -= $rowtrans['tds'];
            }
         }
         $tot_pf_employee1 = ($gross_salary1 - $pf_empVal1);
      } else {
         $tot_pf_employee1 = $gross_salary1;
      }
      
      if($tot_pf_employee1 > $PF_val){
         $pf_employee1 = $pf_amount_limit;
      } else {
         $pf_employee1 = ($tot_pf_employee1*$pf_per)/100;
      }
      if($pf_setting == "Yes"){
         $pf_employee1 = $pf_employee1;
      } else {
         $pf_employee1 = "0";
      }
      //New ESI Employee
      if(!empty($esi_emp_cal)){
         $esi_empVal1 = "0";
         foreach($esi_emp_cal as $gCal){
            if($gCal == '1'){
               $esi_empVal1 += $basic1;
            }
            if($gCal == '2'){
               $esi_empVal1 += $hra1;
            }
            if($gCal == '3'){
               $esi_empVal1 += $ta1;
            }
            if($gCal == '4'){
               $esi_empVal1 += $eAllowance1;
            }
            if($gCal == '5'){
               $esi_empVal1 += $medAll1;
            }
            if($gCal == '6'){
               $esi_empVal1 += $advnceBonuce1;
            }
            if($gCal == '7'){
               $esi_empVal1 += $insurance1;
            }
            if($gCal == '8'){
               $esi_empVal1 += $other_all1;
            }
            if($gCal == '9'){
               $esi_empVal1 += $compAll1;
            }
            if($gCal == '10'){
               $esi_empVal1 += $incentive1;
            }
            if($gCal == '11'){
               $esi_empVal1 += $pss1;
            }
            if($gCal == '12'){
               $esi_empVal1 += $arrears1;
            }
            if($gCal == '13'){
               $esi_empVal1 += $mobile_allownce1;
            }
            if($gCal == '14'){
               $esi_empVal1 -= $rowtrans['other'];
            }
            if($gCal == '15'){
               $esi_empVal1 -= $rowtrans['tds'];
            }
         }
         $tot_esi_employee1 = ($gross_salary1 - $esi_empVal1);
      } else {
         $tot_esi_employee1 = $gross_salary1;
      }
      if($tot_esi_employee1 > $esi){
         $esi_employee1 = $esi_amount_limit;
      } else {
         $esi_employee1 = ($tot_esi_employee1*$esi_per)/100;
      }
      if($esi_setting == "Yes"){
         $esi_employee1 = $esi_employee1;
      } else {
         $esi_employee1 = "0";
      }
      //New Net Salary --
      if(!empty($net_sal_cal)){
         $net_salVal1 = "0";
         foreach($net_sal_cal as $gCal){
            if($gCal == '1'){
               $net_salVal1 += $pf_employee1;
            }
            if($gCal == '2'){
               $net_salVal1 += $esi_employee1;
            }
         }
         $net_salary1 = ($gross_salary1 - $net_salVal1);
      } else {
         $net_salary1 = $gross_salary1;
      }
      //New PF Employer --
      if(!empty($pf_empyr_cal)){
         $pf_emplrVal1 = "0";
         foreach($pf_empyr_cal as $gCal){
            if($gCal == '1'){
               $pf_emplrVal1 += $basic1;
            }
            if($gCal == '2'){
               $pf_emplrVal1 += $hra1;
            }
            if($gCal == '3'){
               $pf_emplrVal1 += $ta1;
            }
            if($gCal == '4'){
               $pf_emplrVal1 += $eAllowance1;
            }
            if($gCal == '5'){
               $pf_emplrVal1 += $medAll1;
            }
            if($gCal == '6'){
               $pf_emplrVal1 += $advnceBonuce1;
            }
            if($gCal == '7'){
               $pf_emplrVal1 += $insurance1;
            }
            if($gCal == '8'){
               $pf_emplrVal1 += $other_all1;
            }
            if($gCal == '9'){
               $pf_emplrVal1 += $compAll1;
            }
            if($gCal == '10'){
               $pf_emplrVal1 += $incentive1;
            }
            if($gCal == '11'){
               $pf_emplrVal1 += $pss1;
            }
            if($gCal == '12'){
               $pf_emplrVal1 += $arrears1;
            }
            if($gCal == '13'){
               $pf_emplrVal1 += $mobile_allownce1;
            }
            if($gCal == '14'){
               $pf_emplrVal1 -= $rowtrans['other'];
            }
            if($gCal == '15'){
               $pf_emplrVal1 -= $rowtrans['tds'];
            }
         }
         $tot_pf_employer1 = ($gross_salary1 - $pf_emplrVal1);
      } else {
         $tot_pf_employer1 = $gross_salary1;
      }
      
      if($tot_pf_employer1 > $grs_lmt_emplr_pf){
         $pf_employer1 = $emplr_pf_limit;
      } else {
         $pf_employer1 = ($tot_pf_employer1*$emplr_pf_per)/100;
      }
      if($pf_setting == "Yes"){
         $pf_employer1 = $pf_employer1;
      } else {
         $pf_employer1 = "0";
      }
      //New ESI Employee
      if(!empty($esi_empyr_cal)){
         $esi_emplrVal1 = "0";
         foreach($esi_empyr_cal as $gCal){
            if($gCal == '1'){
               $esi_emplrVal1 += $basic1;
            }
            if($gCal == '2'){
               $esi_emplrVal1 += $hra1;
            }
            if($gCal == '3'){
               $esi_emplrVal1 += $ta1;
            }
            if($gCal == '4'){
               $esi_emplrVal1 += $eAllowance1;
            }
            if($gCal == '5'){
               $esi_emplrVal1 += $medAll1;
            }
            if($gCal == '6'){
               $esi_emplrVal1 += $advnceBonuce1;
            }
            if($gCal == '7'){
               $esi_emplrVal1 += $insurance1;
            }
            if($gCal == '8'){
               $esi_emplrVal1 += $other_all1;
            }
            if($gCal == '9'){
               $esi_emplrVal1 += $compAll1;
            }
            if($gCal == '10'){
               $esi_emplrVal1 += $incentive1;
            }
            if($gCal == '11'){
               $esi_emplrVal1 += $pss1;
            }
            if($gCal == '12'){
               $esi_emplrVal1 += $arrears1;
            }
            if($gCal == '13'){
               $esi_emplrVal1 += $mobile_allownce1;
            }
            if($gCal == '14'){
               $esi_emplrVal1 -= $rowtrans['other'];
            }
            if($gCal == '15'){
               $esi_emplrVal1 -= $rowtrans['tds'];
            }
         }
         $tot_esi_employer1 = ($gross_salary1 - $esi_emplrVal1);
      } else {
         $tot_esi_employer1 = $gross_salary1;
      }
      if($tot_esi_employer1 > $grs_lmt_emplr_esi){
         $esi_employer1 = $emplr_esi_limit;
      } else {
         $esi_employer1 = ($tot_esi_employer1*$emplr_esi_per)/100;
      }
      if($esi_setting == "Yes"){
         $esi_employer1 = $esi_employer1;
      } else {
         $esi_employer1 = "0";
      }
      //New CTC Amount --
      if(!empty($ctc_cal)){
         $ctcVal1 = "0";
         foreach($ctc_cal as $gCal){
            if($gCal == '1'){
               $ctcVal1 += $pf_employee1;
            }
            if($gCal == '2'){
               $ctcVal1 += $esi_employee1;
            }
         }
         $ctc1 = ($gross_salary1 + $ctcVal1);
      } else {
         $ctc1 = $gross_salary1;
      }
      
      
      
      
     
      echo "<td>".$i."</td>";
      echo "<td>".$rowtrans['report_to']."</td>";
      echo "<td>".$rowtrans['code']."</td>";
      echo "<td>".$rowtrans['userid']."</td>";
      echo "<td>".$rowtrans['name']."</td>";
      echo "<td>".$rowtrans['department']."</td>";
      echo "<td>".$rowtrans['location']."</td>";
      echo "<td>".$rowtrans['join_date']."</td>";
      echo "<td>".$rowtrans['bank_name']."</td>";
      echo "<td>".$rowtrans['acc_no']."</td>";
      echo "<td>".$rowtrans['ifsc_code']."</td>";
      echo "<td>".$rowtrans['uan']."</td>";
      echo "<td>".$rowtrans['esi']."</td>";
      echo "<td>".$day_in_current_month."</td>";
      echo "<td>".$rowtrans['basic']."</td>";
      echo "<td>".$hra."</td>";
      echo "<td>".$rowtrans['ta']."</td>";
      echo "<td>".$eAllowance."</td>";
      echo "<td>".$rowtrans['emp_tBouns']."</td>";
      echo "<td>".$rowtrans['emp_tVehicle_maintenance1']."</td>";
      echo "<td>".$rowtrans['emp_tVehicle_maintenance2']."</td>";
      echo "<td>".$rowtrans['emp_tVehicle_maintenance']."</td>";
      echo "<td>".$rowtrans['emp_tCompensatory']."</td>";
      echo "<td>".$rowtrans['incentive']."</td>";
      echo "<td>".$rowtrans['pss']."</td>";
      echo "<td>".$rowtrans['arrears']."</td>";
      echo "<td>".$rowtrans['mobile_allownce']."</td>";
      echo "<td>".$rowtrans['tds']."</td>";
      echo "<td>".$rowtrans['other']."</td>";
      echo "<td>".$gross_salary."</td>";
      echo "<td>".$pf_employee."</td>";
      echo "<td>".$esi_employee."</td>";
      echo "<td>".$emp_welf_amt."</td>";
      echo "<td>".$emplr_welf_amt."</td>";
      echo "<td>".$net_salary."</td>";
      echo "<td>".$pf_employer."</td>";
      echo "<td>".$esi_employer."</td>";
      echo "<td>".$ctc."</td>";

      echo "<td>".round($paid_days,2)."</td>";
   
      echo "<td>".$basic1."</td>";
      echo "<td>".$hra1."</td>";
      echo "<td>".$ta1."</td>";
      echo "<td>".$eAllowance1."</td>";
      echo "<td>".$medAll1."</td>";
      echo "<td>".$advnceBonuce1."</td>";
      echo "<td>".$insurance1."</td>";
      echo "<td>".$other_all1."</td>";
      echo "<td>".$compAll1."</td>";
      echo "<td>".$incentive1."</td>";
      echo "<td>".$pss1."</td>";
      echo "<td>".$arrears1."</td>";
      echo "<td>".$mobile_allownce1."</td>";
      echo "<td>".$rowtrans['tds']."</td>";
      echo "<td>".$rowtrans['other']."</td>";
      echo "<td>".$gross_salary1."</td>";

      echo "<td>".$pf_employee1."</td>";
      echo "<td>".$esi_employee1."</td>";
   
      echo "<td>".$net_salary1."</td>";

      echo "<td>".$pf_employer1."</td>";
      echo "<td>".$esi_employer1."</td>";

      echo "<td>".$ctc1."</td>";
   $i++; 
   echo "</tr>";
        
   }

   ?>
   </tbody>
</table>



<?php
}
?>


