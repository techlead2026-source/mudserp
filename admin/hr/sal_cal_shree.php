<?php

  function total_weekly_off($month,$year,$day){
    $sundays=0;
    $total_days=cal_days_in_month(CAL_GREGORIAN, $month, $year);
    for($i=1;$i<=$total_days;$i++)
    if(date('N',strtotime($year.'-'.$month.'-'.$i))==$day)
    $sundays++;
    return $sundays;
  }

  function get_working_hr($emp_id,$years,$db){
    $month = date('m', strtotime($years));
    $year = date('Y', strtotime($years));

    

    $weekly_off = "";
    $qrytrans="select weekly_off, Punch_in, Punch_out, Punch_limit, late_early_count, late_early_amt, late_early_amt1 from public_settings where company='".$_SESSION['company']."'";
    $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
    while ($rowtrans = mysql_fetch_array($rstrans)){ 
      $weekly_off = $rowtrans['weekly_off'];
      $basic_in_time = $rowtrans['Punch_in'];
      $basic_out_time = $rowtrans['Punch_out'];
      $basic_late_inc = $rowtrans['Punch_limit'];
      $late_early_count = $rowtrans['late_early_count'];
      $late_early_amt = $rowtrans['late_early_amt'];
      $late_early_amt1 = $rowtrans['late_early_amt1'];
    }
    $to_time1 = strtotime($basic_in_time);
    $from_time1 = strtotime($basic_out_time);
    $per_day_working = round(abs($to_time1 - $from_time1) / 60,2);
    $per_day_hr_working = round(abs($per_day_working / 60),2);
    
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
  
    $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
    $lastDayPrevMonth = date($year.'-'.$month.'-d', strtotime('last day of last month'));
    $day_in_current_month =cal_days_in_month(CAL_GREGORIAN,$month,$year);

    // Total Attendance
    $attendance = "0";
    $comp_att="select COUNT(id) as workingDayss from `attendance` where empid = '".$emp_id."' AND company_id='".$_SESSION['company_id']."' and (`date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."') ";
    $ResEmpAtt=  mysql_query($comp_att);
    while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
        $attendance = $rowEmpAtt['workingDayss'];
    }

    // Total Paids Leaves
    $paid_days = "0";
    $comp_att="select COUNT(id) as leave_count FROM `request_leave` where status = 'approved' AND user_id = '".$emp_id."' AND type != 'LWP' AND company_id='".$_SESSION['company_id']."' and (`s_date` >= '".$firstDayPrevMonth."' AND `e_date` <= '".$lastDayPrevMonth."') ";
    $ResEmpAtt=  mysql_query($comp_att);
    while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
        $paid_days = $rowEmpAtt['leave_count'];
    }

    // Total Company Leaves
    $comp_leave="select id from `leave` where company_id='".$_SESSION['company_id']."' and (`s_date` >= '".$firstDayPrevMonth."' AND `e_date` <= '".$lastDayPrevMonth."') ";
    $ResCompLeave=  mysql_query($comp_leave);          
    $tot_comp_leave = mysql_num_rows($ResCompLeave);


    // Weekly Off--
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

    // Half Days
    $lateCount="0";
    ####$comp_att="select COUNT(id) as ids from `attendance` where name = '".$rowtrans['name']."' AND company_id='".$_SESSION['company_id']."' and (`date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."') AND (Punch_in > '".$dayStartTime."' OR Punch_out < '".$dayEndTime."') ";
    $comp_att="select COUNT(id) as ids from `attendance` where empid = '".$emp_id."' AND company_id='".$_SESSION['company_id']."' and (`date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."') AND Punch_in > '".$dayStartTime."' ";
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
    for($i=0; $i <= $day_in_current_month; $i++){
        $new_date = date('Y-m-d', strtotime("+$i day", strtotime($firstDayPrevMonth)));
        // Extra In
        
        $comp_att="select id, Punch_in from `attendance` where empid = '".$emp_id."' AND company_id='".$_SESSION['company_id']."' and `date` = '".$new_date."' AND Punch_in < '".$dayStartTime1."' ORDER BY id ASC LIMIT 0, 1 ";
        $ResEmpAtt=  mysql_query($comp_att);
        while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
          $to_time = strtotime("$basic_in_time");
          $newPunchIn = $rowEmpAtt['Punch_in'];
          $from_time = strtotime("$newPunchIn");
          $extraMin1 = abs($to_time - $from_time) / 60;
          $extraMin += $extraMin1;
        }
        // Extra Out
        $comp_att="select id, Punch_out from `attendance` where empid = '".$emp_id."' AND company_id='".$_SESSION['company_id']."' and `date` = '".$new_date."' AND Punch_out > '".$dayEndTime1."' ORDER BY id DESC LIMIT 0, 1 ";
        $ResEmpAtt=  mysql_query($comp_att);
        while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
          $to_time = strtotime("$basic_out_time");
          $newPunchOut = $rowEmpAtt['Punch_out'];
          $from_time = strtotime("$newPunchOut");
          $extraMin1 = abs($to_time - $from_time) / 60;
          $extraMin += $extraMin1;
        }
      }
      // ----------
      // ---------- Late Working --
      for($i=0; $i < $day_in_current_month; $i++){
        $new_date = date('Y-m-d', strtotime("+$i day", strtotime($firstDayPrevMonth)));
        // Late In
        $comp_att="select id, Punch_in from `attendance` where empid = '".$emp_id."' AND company_id='".$_SESSION['company_id']."' and `date` = '".$new_date."' AND Punch_in > '".$dayStartTime."' ORDER BY id ASC LIMIT 0, 1 ";
        $ResEmpAtt=  mysql_query($comp_att);
        while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
          $to_time = strtotime("$basic_in_time");
          $newPunchIn = $rowEmpAtt['Punch_in'];
          $from_time = strtotime("$newPunchIn");
          $lateMin += abs($to_time - $from_time) / 60;
        }
        // Early Out
        $comp_att="select id, Punch_out from `attendance` where empid = '".$emp_id."' AND company_id='".$_SESSION['company_id']."' and `date` = '".$new_date."' AND Punch_out < '".$dayEndTime."' ORDER BY id DESC LIMIT 0, 1 ";
        $ResEmpAtt=  mysql_query($comp_att);
        while ($rowEmpAtt = mysql_fetch_array($ResEmpAtt)){
          $to_time = strtotime("$basic_out_time");
          $newPunchOut = $rowEmpAtt['Punch_out'];
          $from_time = strtotime("$newPunchOut");
          $lateMin += abs($to_time - $from_time) / 60;
        }
      }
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
    

    ##$working_dayss = ($attendance + $paid_days + $tot_comp_leave + $num_sundays + $extraMinDay) - ( $halfDays + $lateMinDay); // Need to Update dynamic
    $working_dayss = ($attendance + $paid_days + $extraMinDay) - ( $halfDays + $lateMinDay);
    return round(($working_dayss*$per_day_hr_working),2);
}
function find_sun($years, $db){    
  
    $month = date('m', strtotime($years));
    $year = date('Y', strtotime($years));

    $weekly_off = "";
    $qrytrans="select weekly_off from public_settings where company='".$_SESSION['company']."'";
    $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
    while ($rowtrans = mysql_fetch_array($rstrans)){ 
      $weekly_off = $rowtrans['weekly_off'];
    }

    
   
    // Weekly Off--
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
    return $num_sundays;
}

function get_holiday($company_id,$month,$db){
  $no_of_days=0;
  $work_min=0;
  $aaa="(s_date like '%" . $month . "%' or e_date like '%" . $month . "%' )";
  $qrytrans="select * from `leave` where company_id='".$company_id."' and $aaa order by id DESC";              
  $rstr = mysql_query($qrytrans) or die (mysql_error($db));
  while($rowtrans = mysql_fetch_assoc($rstr))
    {
      $startdate=strtotime($rowtrans['s_date']);
      $enddate=strtotime($rowtrans['e_date']);
      $no_of_days+=($enddate-$startdate)/(60*60*24)+1; 
         
    } 
    return $no_of_days;
}


// Before Join
function get_holiday_before_join($company_id,$month,$db,$day){
    $no_of_days=0;
    $work_min=0;
    $aaa="(s_date >= '" . $month . "' AND e_date <= '" . $day . "' )";
    $qrytrans="select * from `leave` where company_id='".$company_id."' and $aaa order by id DESC";        
    $rstr = mysql_query($qrytrans) or die (mysql_error($db));
    while($rowtrans = mysql_fetch_assoc($rstr))
      {
        $startdate=strtotime($rowtrans['s_date']);
        $enddate=strtotime($rowtrans['e_date']);
        $no_of_days+=($enddate-$startdate)/(60*60*24)+1; 
           
      } 
      return $no_of_days;
}
function find_sun_before_join($months,$years,$day){                                  
    $monthName = date("F", mktime(0, 0, 0, $months));
    $fromdt=date('Y-m-01 ',strtotime("First Day Of  $monthName $years")) . '<br/>';
    $total_day = date("t", strtotime($fromdt));
    $num_sundays=0;                
    for ($i = 1; $i <= $day; $i++)
    {
        $fromdt =$years."-".$months."-".$i;
        if(date('l',strtotime($fromdt)) == 'Sunday')
        {
            $num_sundays++;
        }
    }
    return $num_sundays;
}


