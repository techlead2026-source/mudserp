
<?php 
include_once('chklogin.php');
include_once('salary_add_functions.php');
     if ($val==1){
	
		// ini_set('display_errors', '1');
		// ini_set('display_startup_errors', '1');
		// error_reporting(E_ALL); 
 
	

$qry_currency = "select currency from company_info where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysqli_query($conn,$qry_currency) or die (mysqli_error($conn));
$row_currency = mysqli_fetch_assoc($rs_currency);
$currency = $row_currency['currency']; 

$qrytra="select * from salary where sno='".$_REQUEST['sno']."' and company='".$_SESSION['company']."'";
  $rstr = mysqli_query($conn,$qrytra) or die (mysqli_error($conn));
  
  $rst = mysqli_fetch_assoc($rstr);
  
$name = $salary_data['name'];
  $salary_data = selectSingleData('salary',['sno'=>$_REQUEST['sno'],'company'=>$_SESSION['company']]);

$qrytra1="select * from employee where name='".$name."' and company='".$_SESSION['company']."' ORDER BY sno DESC";
$rstr1 = mysqli_query($conn,$qrytra1) or die (mysqli_error($conn));
$rst1 = mysqli_fetch_array($rstr1);
$employee_join_date = $salary_data['join_date'];
$reg_date = $salary_data['reg_date'];




$fixed_salary = 0;
$inc_extra = 0;
$inc_late = 0;
$qry4ddc ="select * from employee_sal_setting where company_id='".$_SESSION['company_id']."' and emp_id ='".$salary_data['sno']."' ";	
$rs4ddc = mysqli_query($conn,$qry4ddc) or die (mysqli_error($conn));
while ($row_data = mysqli_fetch_array($rs4ddc)) {
    $fixed_salary = $row_data['fixed_salary'];
    $inc_extra = $row_data['inc_extra'];
    $inc_late = $row_data['inc_late'];
	$ind_weekly_off = $row_data['ind_weekly_off'];
	
}

$include_pf = "";
$include_esi = "";
$pan_number = "";
$esi_number = "";
$pf_number = "";
$qry4ddc ="select * from employee_pf_esi_pan where company_id='".$_SESSION['company_id']."' and emp_id ='".$salary_data['sno']."' ";	
$rs4ddc = mysqli_query($conn,$qry4ddc) or die (mysqli_error($conn));
while ($row_data = mysqli_fetch_array($rs4ddc)) {
    $include_pf = $row_data['include_pf'];
    $include_esi = $row_data['include_esi'];
    $pan_number = $row_data['pan_number'];
    $esi_number = $row_data['esi_number'];
    $pf_number = $row_data['pf_number'];
}


?>
<!DOCTYPE html>
<html>
  <head>
    <title>Salary Slip - <?=$name;?></title>
  <?php include_once('head.php'); ?>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
  </head>
  <body style="margin-left:45px;font-family: LatoRegular;">
    <div style="width:896px; margin:auto; border:0px solid #f5f5f5; padding: 0px;font-family: LatoRegular;border: 2px solid;
background: #ececec08; border-bottom: none;">
      <div>
        <table style="width:893px;position: absolute;
top: 24px;font-family: LatoRegular;">
          <tbody></tbody>
        </table>
      </div>
      <!--<hr style="margin:1px 0px;border-top: 1px solid #615858;">-->
      <div>
        <h4 style="text-align:center;font-family: LatoRegular;">
          <b> M/S <?php echo $_SESSION['company']; ?></b>
        </h4>
      </div>
      <h4 style="text-align:center;font-family: LatoRegular;">
        <b> Pay Slip for the month of <?php echo $salary_data['month']; ?></b>
      </h4>

      <?php
$qrytrans="select * from public_settings where company='".$_SESSION['company']."'";  //	
$rstrans = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
while ($rowtrans = mysqli_fetch_array($rstrans)){    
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
	
	$to_time1 = strtotime($basic_in_time);
	$from_time1 = strtotime($basic_out_time);
	$per_day_working = round(abs($to_time1 - $from_time1) / 60, 2);
	$per_day_hr_working = round($per_day_working / 60, 2);
	
   $basic_late_inc = $rowtrans['Punch_limit'];
   if(empty($basic_late_inc)){
	   $basic_late_inc=0;
   }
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

   $leave_app = $rowtrans['leave_app'];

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
if($basic_late_inc!=0){
$dayStartBefore = strtotime("+$basic_late_inc minutes", strtotime($basic_in_time));
$dayStartTime = date('H:i:s', $dayStartBefore);
$dayEndBefore = strtotime("-$basic_late_inc minutes", strtotime($basic_out_time));
$dayEndTime = date('H:i:s', $dayEndBefore);
}
else{
$dayStartTime=	$basic_in_time;
$dayEndTime=	$basic_out_time;
}


$month = date('m', strtotime($salary_data['date']));
$month1 = date('Y-m', strtotime($salary_data['date']));
$year = date('Y', strtotime($salary_data['date']));


$firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
$lastDayPrevMonth = date($year.'-'.$month.'-31');

// print_r($lastDayPrevMonth);

// die;
// Attendance
$attendance = "0";
$paid_days = "0";
 $comp_att="select COUNT(id) as workingDayss from `attendance` where empid = '".$salary_data['eid']."' AND company_id='".$_SESSION['company_id']."' and (`date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."') and (Punch_in <= '".$dayStartTime."' and Punch_out >= '".$dayEndTime."')";  
$ResEmpAtt = mysqli_query($conn,$comp_att) or die (mysqli_error($conn));

while ($rowEmpAtt = mysqli_fetch_array($ResEmpAtt)){
   $attendance = $rowEmpAtt['workingDayss'];
}


// ----------------------Paid Leave START---------------------//
// Opening Balannce  
$total_paid_leave_in_month = $opening_cl = $opening_pl = $opening_sl = $opening_lwp = $opening_pal = $opening_mal = 0; 

$cl = $pl = $sl = $lwp = $pal = $mal = $pl_last_year =0;
$cl_dr = $pl_dr = $sl_dr = $lwp_dr = $pal_dr = $mal_dr = $pl_last_year_dr =0;

$mnts = ($month-1);
$curr_mnts = $month;
if($mnts < 10){
    $mnts = '0'.$mnts;
} else {
    $mnts = $mnts;
}
$yrs = $year;
$prev_yrs = ($year-1);
$stat_date_year = date("$yrs-01-01");$last_date_prv_month = date("Y-m-d", strtotime("last day of $yrs-$mnts"));

$curr_month_one = date("$yrs-$curr_mnts-01");
$curr_month_last = date("Y-m-d", strtotime("last day of $yrs-$curr_mnts"));
$prev_yrs_frst = date("$prev_yrs-01-01");
$prev_yrs_last = date("$prev_yrs-12-31");

// Last Year pl get
$qrytran_2="select pl_cr, pl_dr from `leave_details` where `company_id` = '".$_SESSION['company_id']."' AND emp_id ='".$salary_data['sno']."' and (leave_months >= '$prev_yrs_frst' AND leave_months <= '$prev_yrs_last'  )";
$rstran_s2 = $conn->query($qrytran_2);
while ($row2 = $rstran_s2->fetch_assoc()) {
    $pl_last_year +=$row2['pl_cr'];  
    $pl_last_year_dr +=$row2['pl_dr'];
}

$last_year_pl_remain = ($pl_last_year - $pl_last_year_dr);
if($cl_limit < $last_year_pl_remain){
    $nxt_year_fwd = $cl_limit;
} else {
    $nxt_year_fwd = $last_year_pl_remain;
}
// Last Month Credit - debit
$qrytran_2="select * from `leave_details` where `company_id` = '".$_SESSION['company_id']."' AND emp_id ='".$salary_data['sno']."' and (leave_months >= '$stat_date_year' AND leave_months <= '$last_date_prv_month')";
$rstran_s2 = $conn->query($qrytran_2);
while ($row2 = $rstran_s2->fetch_assoc()) { 
    $cl +=$row2['cl_cr']; 
    $pl +=$row2['pl_cr']; 
    $sl +=$row2['sl_cr']; 
    $lwp +=$row2['lwp_cr']; 
    $pal +=$row2['pal_cr']; 
    $mal +=$row2['mal_cr'];
    $cl_dr +=$row2['cl_dr']; 
    $pl_dr +=$row2['pl_dr']; 
    $sl_dr +=$row2['sl_dr']; 
    $lwp_dr +=$row2['lwp_dr']; 
    $pal_dr +=$row2['pal_dr']; 
    $mal_dr +=$row2['mal_dr']; 
}

// Current month leave
$cl1 = $pl1 = $sl1 = $lwp1 = $pal1 = $mal1 = "0";
$cl_dr1 = $pl_dr1 = $sl_dr1 = $lwp_dr1 = $pal_dr1 = $mal_dr1 = "0";
  $qrytran_21="select * from `leave_details` where 1 AND `company_id` = '".$_SESSION['company_id']."' AND emp_id ='".$salary_data['sno']."' and (leave_months >= '$curr_month_one' AND leave_months <= '$curr_month_last' ) ";
$rstran_s21 = $conn->query($qrytran_21);
while ($row21 = $rstran_s21->fetch_assoc()) { 
    $cl1 +=$row21['cl_cr']; 
    $pl1 +=$row21['pl_cr']; 
    $sl1 +=$row21['sl_cr']; 
    $lwp1 +=$row21['lwp_cr']; 
    $pal1 +=$row21['pal_cr']; 
    $mal1 +=$row21['mal_cr'];
    $cl_dr1 +=$row21['cl_dr']; 
    $pl_dr1 +=$row21['pl_dr']; 
    $sl_dr1 +=$row21['sl_dr']; 
    $lwp_dr1 +=$row21['lwp_dr']; 
    $pal_dr1 +=$row21['pal_dr']; 
    $mal_dr1 +=$row21['mal_dr']; 
}

// ===== Opening Balance ======
$cl_cr_dr = ($cl - $cl_dr);
if($cl_cr_dr <= 0){
    $cl_cr_dr = 0;
} else {
    $cl_cr_dr = $cl_cr_dr;
}
$opening_cl = ($cl_cr_dr + $cl1);
//==
$pl_cr_dr = ($pl - $pl_dr);
if($pl_cr_dr <= 0){
    $pl_cr_dr = 0;
} else {
    $pl_cr_dr = $pl_cr_dr;
}
$opening_pl = ($pl_cr_dr + $pl1 + $nxt_year_fwd);
//==
$sl_cr_dr = ($sl - $sl_dr);
if($sl_cr_dr <= 0){
    $sl_cr_dr = 0;
} else {
    $sl_cr_dr = $sl_cr_dr;
}
$opening_sl = ($sl_cr_dr + $sl1);
//==
$lwp_cr_dr = ($lwp - $lwp_dr);
if($lwp_cr_dr <= 0){
    $lwp_cr_dr = 0;
} else {
    $lwp_cr_dr = $lwp_cr_dr;
}
$opening_lwp = ($lwp_cr_dr + $lwp1);
//==
$pal_cr_dr = ($pal - $pal_dr);
if($pal_cr_dr <= 0){
    $pal_cr_dr = 0;
} else {
    $pal_cr_dr = $pal_cr_dr;
}
$opening_pal = ($pal_cr_dr + $pal1);
//==
$mal_cr_dr = ($mal - $mal_dr);
if($mal_cr_dr <= 0){
    $mal_cr_dr = 0;
} else {
    $mal_cr_dr = $mal_cr_dr;
}
$opening_mal = ($mal_cr_dr + $mal1);
// ====== Opening Balance #End ==

//==== 
$cl_dr = $pl_dr = $sl_dr = $lwp_dr = $pal_dr = $mal_dr = 0;
$comp_att="select cl_dr, pl_dr, sl_dr, lwp_dr, pal_dr, mal_dr FROM `leave_details` where emp_id = '".$salary_data['sno']."' AND lwp_cr != '1' AND company_id='".$_SESSION['company_id']."' and (`leave_months` >= '".$firstDayPrevMonth."' AND `leave_months` <= '".$lastDayPrevMonth."') ";
$ResEmpAtt = mysqli_query($conn,$comp_att) or die (mysqli_error($conn));

while ($rowEmpAtt = mysqli_fetch_array($ResEmpAtt)){
   $cl_dr +=$rowEmpAtt['cl_dr']; 
   $pl_dr +=$rowEmpAtt['pl_dr']; 
   $sl_dr +=$rowEmpAtt['sl_dr']; 
   $lwp_dr +=$rowEmpAtt['lwp_dr']; 
   $pal_dr +=$rowEmpAtt['pal_dr']; 
   $mal_dr +=$rowEmpAtt['mal_dr'];
}

if($leave_app == '1'){
   $cl_comp=$opening_cl;
   $pl_comp=$opening_pl;
   $sl_comp=$opening_sl;
   $lwp_comp=$opening_lwp;
   $pal_comp=$opening_pal;
   $mal_comp=$opening_mal;
   
   $cl1_comp=$opening_cl;
   $pl1_comp=$opening_pl;
   $sl1_comp=$opening_sl;
   $lwp1_comp=$opening_lwp;
   $pal1_comp=$opening_pal;
   $mal1_comp=$opening_mal;
   
   $cl2_comp=$opening_cl;
   $pl2_comp=$opening_pl;
   $sl2_comp=$opening_sl;
   $lwp2_comp=$opening_lwp;
   $pal2_comp=$opening_pal;
   $mal2_comp=$opening_mal;
} 

if($salary_data['p_type'] == 'Contract'){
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
} else if($salary_data['p_type'] == 'Trainee'){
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

$total_paid_leave_in_month = ($cl_avl + $pl_avl + $sl_avl + $lwp_avl + $pal_avl + $mal_avl);
 // echo $total_paid_leave_in_month; 

// ----------------------Paid Leave END---------------------//
//=======================================Paid Days===============================================//

//Company Holidays --
$no_of_days_leave = 0; 
$employee_join_mon_yr = date('Y-m', strtotime($employee_join_date));
$cur_mon_yr = $year.'-'.$month;
if($cur_mon_yr == $employee_join_mon_yr){
	$comp_leave="select id, s_date, e_date from `leave` where company_id='".$_SESSION['company_id']."' and (`s_date` >= '".$employee_join_date."' AND `e_date` <= '".$lastDayPrevMonth."') ";
}else{
	$comp_leave="select id, s_date, e_date from `leave` where company_id='".$_SESSION['company_id']."' and (`s_date` >= '".$firstDayPrevMonth."' AND `e_date` <= '".$lastDayPrevMonth."') ";
}
$ResCompLeave1 = $conn->query($comp_leave);
while ($rowLeave = $ResCompLeave1->fetch_assoc()){
	 
    $startdate=strtotime($rowLeave['s_date']);
    $enddate=strtotime($rowLeave['e_date']);

    $qry4ddc ="select * from employee  where name='".$name."' and company='".$_SESSION['company']."'";
                $rstr11 = mysqli_query($conn,$qry4ddc) or die (mysqli_error($conn));
                $row_data = mysqli_fetch_assoc($rstr11);
                $reg_date = ($row_data['reg_date']) ? $row_data['reg_date'] : null;

    if ($reg_date !== null && strlen($reg_date) > 2) {
        if ($rowLeave['s_date'] <= $reg_date) {
            $no_of_days_leave += ($enddate - $startdate) / (60 * 60 * 24) + 1;
        }
    } else {
        $no_of_days_leave += ($enddate - $startdate) / (60 * 60 * 24) + 1;
    }
}
$tot_comp_leave = $no_of_days_leave;




// Company Holiday on Weekly Off
$weeklyOff_date = '';
$weekly_off1 = explode(",",$weekly_off);

$totWCL = 0;
$weeklyOff_date = trim($weeklyOff_date, ",");
$weeklyOff_date = explode(",", $weeklyOff_date);
foreach($weeklyOff_date as $dateW){
  $sqlWCount = "SELECT * FROM `leave` WHERE s_date >= '".$dateW."' AND e_date <= '".$dateW."' AND company_id='".$_SESSION['company_id']."'";
  $ResC = mysqli_query($conn,$sqlWCount) or die (mysqli_error($conn));

  $totWCL += mysqli_num_rows($ResC);
}

$tot_comp_leave = ($tot_comp_leave - $totWCL);
// Company Holiday on Sat Sunday 1,3,2,4
$month_name =  date('M',strtotime("$year-$month-01"));
$second_sat = date('Y-m-d', strtotime("$month_name $year second saturday"));
$fourth_sat = date('Y-m-d', strtotime("$month_name $year fourth saturday"));                                  
$first_sat = date('Y-m-d', strtotime("$month_name $year first saturday"));
$third_sat = date('Y-m-d', strtotime("$month_name $year third saturday"));

$weekly_off4 = explode(",",$weekly_off);
$totWCLS = 0;
foreach($weekly_off4 as $day){
   if($day == '8'){
      $sqlWCount = "SELECT * FROM `leave` WHERE s_date >= '".$second_sat."' AND e_date <= '".$second_sat."' AND company_id='".$_SESSION['company_id']."'";
        $ResC = mysqli_query($conn,$sqlWCount) or die (mysqli_error($conn));

      $totWCLS += mysqli_num_rows($ResC);
      $sqlWCount = "SELECT * FROM `leave` WHERE s_date >= '".$fourth_sat."' AND e_date <= '".$fourth_sat."' AND company_id='".$_SESSION['company_id']."'";
        $ResC = mysqli_query($conn,$sqlWCount) or die (mysqli_error($conn));

      $totWCLS += mysqli_num_rows($ResC);
   }
   if($day == '9'){
      $sqlWCount = "SELECT * FROM `leave` WHERE s_date >= '".$first_sat."' AND e_date <= '".$first_sat."' AND company_id='".$_SESSION['company_id']."'";
        $ResC = mysqli_query($conn,$sqlWCount) or die (mysqli_error($conn));

      $totWCLS += mysqli_num_rows($ResC);
      $sqlWCount = "SELECT * FROM `leave` WHERE s_date >= '".$third_sat."' AND e_date <= '".$third_sat."' AND company_id='".$_SESSION['company_id']."'";
        $ResC = mysqli_query($conn,$sqlWCount) or die (mysqli_error($conn));

      $totWCLS += mysqli_num_rows($ResC);
   }
   
   $tot_comp_leave = ($tot_comp_leave - $totWCLS);
}



// Company Holidays on WeekOff #END-------

// Weekly Off
// $weekly_off2 = explode(",",$weekly_off);
// $num_sundays="0";

// print_r($weekly_off2);

// foreach($weekly_off2 as $day){

//                     $num_sundays += total_weekly_off1($month,$year,$day);

//                     }

// }
    $a_date = $year."-".$month."-1";
 $total_day =date("t", strtotime($a_date));
$emp_code = $salary_data['eid'];

                             $total_hr =  get_working_hr1($conn,$emp_code,$a_date);  
							 $per_day_working;
							// echo "<br>";
							$total_working_days = $total_hr/($per_day_working/60); 

 


$employee_join_day = date('d', strtotime($employee_join_date));
$employee_join_month = date('Y', strtotime($employee_join_date));
$employee_join_month1 = date('Y-m', strtotime($employee_join_date));
if($month1 == $employee_join_month1){
  $num_sundays1="0";
  // echo "string";
  $weekly_off3 = explode(",",$weekly_off);
  foreach($weekly_off3 as $day){


    $num_sundays1 += total_weekly_off1($month,$year,$day,$employee_join_day);
    



  }

  $num_sundays = ($num_sundays - $num_sundays1);
}


$qrytra1="select * from employee where name='".$name."' and company='".$_SESSION['company']."'";
$rstr1 = mysqli_query($conn,$qrytra1) or die (mysqli_error($conn));
$rst1 = mysqli_fetch_array($rstr1);
$employee_join_date = $salary_data['join_date'];
$reg_date = $salary_data['reg_date'];


$reg_date1 = date('Y-m', strtotime($reg_date));
$reg_da = date('d', strtotime($reg_date));

if($month1 == $reg_date1){
  $num_sundays11="0";
  $weekly_off3 = explode(",",$weekly_off);
  foreach($weekly_off3 as $day){
    $num_sundays11 += total_weekly_off_reg($month,$year,$day,$reg_da);
  }
  $num_sundays = ($num_sundays - $num_sundays11);
}
if($ind_weekly_off != ''){
	$weekly_off = $ind_weekly_off;
}

$tot_num_sundays = getMonthlyWeekoffCount($conn,$emp_code,$month,$year,$employee_join_date,$reg_date,$weekly_off);

    

$month_name =  date('M',strtotime("$year-$month-01"));
$second_sat = date('Y-m-d', strtotime("$month_name $year second saturday"));
$fourth_sat = date('Y-m-d', strtotime("$month_name $year fourth saturday"));                                  
$first_sat = date('Y-m-d', strtotime("$month_name $year first saturday"));
$third_sat = date('Y-m-d', strtotime("$month_name $year third saturday"));
$sat_off = 0;
$weekly_off4 = explode(",",$weekly_off);
foreach($weekly_off4 as $day){
   if($day == '8'){
      $num_sundays += 2;
      if($employee_join_date >= $second_sat){
          $sat_off += 1;
      }
      if($employee_join_date >= $fourth_sat){
        $sat_off += 1;
      }
   }
   if($day == '9'){
      $num_sundays += 2;
      if($employee_join_date >= $first_sat){
        $sat_off += 1;
      }
      if($employee_join_date >= $third_sat){
        $sat_off += 1;
      }
   }
}


$num_sundays = ($num_sundays - $sat_off);







// Half Day Calculation --
$lateCount="0";
$comp_att="select COUNT(id) as ids from `attendance` where name = '".$salary_data['name']."' AND company_id='".$_SESSION['company_id']."' and (`date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."') AND Punch_in > '".$dayStartTime."' ";
  $ResEmpAtt = mysqli_query($conn,$comp_att) or die (mysqli_error($conn));

while ($rowEmpAtt = mysqli_fetch_array($ResEmpAtt)){
   $lateCount = $rowEmpAtt['ids'];
} 
if($lateCount > 0 && $late_early_count!=0 ){
   $lateDays123 = floor($lateCount/$late_early_count);
} else {
   $lateDays123 = 0;
}
if($lateDays123 > 0){
   $halfDays = ($lateDays123*0.5);
} else {
   $halfDays = 0; 
}

//=============get employee halfDays===============//

$half_working_day_hr = $per_day_hr_working/2;
$minus_two_working_day_hr = $per_day_hr_working - 2;

$emp_id = $salary_data['eid'];
	// Late Count for Half Days
	$query_half_day = "SELECT COUNT(*) as cnt FROM attendance WHERE empid='$emp_id' AND company_id='$company_id' AND date BETWEEN '$firstDayPrevMonth' AND '$lastDayPrevMonth' AND work_hour >= '$half_working_day_hr' and work_hour < '$minus_two_working_day_hr'";
	$half_day_count = mysqli_fetch_assoc(mysqli_query($conn, $query_half_day))['cnt'];
	$half_day_countss = $half_day_count*0.5;

//=============get employee halfDays===============//





// Extra/Late Calculation ===========
$day_in_current_month =cal_days_in_month(CAL_GREGORIAN,$month,$year);

// ---------- Extra Working
$extraMin="0";
$lateMin="0";

if($inc_extra == '1'){
  $dayStartTime_for_overtime = date("H:i:s", strtotime("$basic_in_time - $overtime_appl minutes") );
  $comp_att="select id, Punch_in from `attendance` where name = '".$rowtrans['name']."' AND company_id='".$_SESSION['company_id']."' and `date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."' AND Punch_in < '".$dayStartTime_for_overtime."' ORDER BY id ASC LIMIT 0, 1 ";
    $ResEmpAtt = mysqli_query($conn,$comp_att) or die (mysqli_error($conn));

  while ($rowEmpAtt = mysqli_fetch_array($ResEmpAtt)){
     $to_time = strtotime("$basic_in_time");
     $newPunchIn = $rowEmpAtt['Punch_in'];
     $from_time = strtotime("$newPunchIn");
     $extraMin1 = abs($to_time - $from_time) / 60;
     $extraMin += $extraMin1;
  }
  $dayEndTime_for_overtime = date("H:i:s", strtotime("$basic_out_time + $overtime_appl minutes") );
  $comp_att="select id, Punch_out from `attendance` where name = '".$rowtrans['name']."' AND company_id='".$_SESSION['company_id']."' and `date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."' AND Punch_out > '".$dayEndTime_for_overtime."' ORDER BY id DESC LIMIT 0, 1 ";
      $ResEmpAtt = mysqli_query($conn,$comp_att) or die (mysqli_error($conn));

  while ($rowEmpAtt = mysqli_fetch_array($ResEmpAtt)){
     $to_time = strtotime("$basic_out_time");
     $newPunchOut = $rowEmpAtt['Punch_out'];
     $from_time = strtotime("$newPunchOut");
     $extraMin1 = abs($to_time - $from_time) / 60;
     $extraMin += $extraMin1;
  }
}
if($inc_late == "1"){
  $comp_att="select id, Punch_in from `attendance` where name = '".$rowtrans['name']."' AND company_id='".$_SESSION['company_id']."' and `date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."' AND Punch_in > '".$dayStartTime."' ORDER BY id ASC LIMIT 0, 1 ";
      $ResEmpAtt = mysqli_query($conn,$comp_att) or die (mysqli_error($conn));

  while ($rowEmpAtt = mysqli_fetch_array($ResEmpAtt)){
     $to_time = strtotime("$basic_in_time");
     $newPunchIn = $rowEmpAtt['Punch_in'];
     $from_time = strtotime("$newPunchIn");
     $lateMin += abs($to_time - $from_time) / 60;
  }
  // Early Out
  $comp_att="select id, Punch_out from `attendance` where name = '".$rowtrans['name']."' AND company_id='".$_SESSION['company_id']."' and `date` >= '".$firstDayPrevMonth."' AND `date` <= '".$lastDayPrevMonth."' AND Punch_out < '".$dayEndTime."' ORDER BY id DESC LIMIT 0, 1 ";
      $ResEmpAtt = mysqli_query($conn,$comp_att) or die (mysqli_error($conn));

  while ($rowEmpAtt = mysqli_fetch_array($ResEmpAtt)){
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




 

if($fixed_salary == '1'){
    $paid_days = $day_in_current_month;
    $salary_days = $paid_days;
    $salary_days_extra = 0;
    $salary_days_late = 0;
 } else {

    $extra_dayss=0;
	
	
	$attendance += $half_day_countss;
	
    $paid_days = ($attendance + $total_paid_leave_in_month + $tot_comp_leave + $tot_num_sundays + $extraMinDay) - ( $halfDays + $lateMinDay);
 
	 
	  // echo "<br>";
	  // echo "attendance = $attendance";
	  // echo "<br>";
	  // echo "total_paid_leave_in_month = $total_paid_leave_in_month";
	  // echo "<br>";
	  // echo "tot_comp_leave = $tot_comp_leave";
	  // echo "<br>";
	  // echo "tot_num_sundays = $tot_num_sundays";
	  // echo "<br>";
	  // echo "extraMinDay = $extraMinDay";
	  // echo "<br>";
	  // echo "halfDays = $halfDays";
	  // echo "<br>";
	  // echo "lateMinDay = $lateMinDay";
	  // echo "<br>";
	  // echo "paid_days = $paid_days";
	  
	  // echo "<br>";

	
    $salary_days = ($attendance + $total_paid_leave_in_month + $tot_comp_leave + $tot_num_sundays);
	
	
    if($salary_days >= $day_in_current_month){
      $extra_dayss = ($salary_days-$day_in_current_month);
      $salary_days = $day_in_current_month;
      $paid_days = $day_in_current_month;
    }
    $salary_days_extra = ($extraMinDay + $extra_dayss);
    $salary_days_late = ($halfDays + $lateMinDay);
 }



 $gross_amount = gross_amount_without_bonus($salary_data['sno'], $salary_data['date'], $conn);
 // bonus seperated from month gross salary
 $total_bonus =  gross_amount_bonus($salary_data['sno'], $salary_data['date'], $conn); 
 // bonus seperated from month gross salary
 $perdayamount = ($gross_amount / $day_in_current_month);
 $tot_w_amount = ($perdayamount * $paid_days);

// echo $paid_days;die;


 $no_paid_amount_gross = ($gross_amount - $tot_w_amount);
  // $tot_w_amount = $tot_w_amount - $salary_data['other'];


 
 ?>
      <table style=" width:893px;  border: 2px solid #615858;font-family: LatoRegular; border-left: none; border-right: none;">
        <tbody>
          <tr style="border-top: 2px solid #615858; font-family: LatoRegular; vertical-align: top;">
			  <!-- Left Column -->
			  <td  style="width: 440px; padding: 16px 20px; border-top: 0;">
				<table style="width: 100%; border-collapse: collapse; line-height: 1.6;">
				  <tr><td style="width:40%" ><b>Employee ID:</b></td><td><?php echo ($salary_data['code']) ? $salary_data['code'] : '-'; ?></td></tr>
				  <tr><td><b>Employee No:</b></td><td><?php echo ($salary_data['code']) ? $salary_data['code'] : '-'; ?></td></tr>
				  <tr><td><b>Employee Name:</b></td><td><?php echo ($salary_data['name']) ? $salary_data['name'] : '-'; ?></td></tr>
				  <tr><td><b>Location:</b></td><td><?php echo ($salary_data['location']) ? $salary_data['location'] : '-'; ?></td></tr>
				  <tr><td><b>Salary Days:</b></td><td><?php echo round($salary_data['total_paid_days'], 2); ?></td></tr>
				  <?php if($salary_data['overtime_Day'] > 0){?>
				  <tr><td><b>Extra W. Days:</b></td><td><?php echo round($salary_data['overtime_Day'], 2); ?></td></tr>
				   <?php }?>
				  <tr><td><b>No Paid Leaves:</b></td><td><?php echo round($salary_data['nnpl'], 2); ?></td></tr>
				  
				  
				</table>
			  </td> 
 
			  <!-- Right Column -->
			  <td  style="width: 440px; padding: 16px 20px; border-left: 2px solid #615858; border-top: 0;">
				<table style="width: 100%; border-collapse: collapse; line-height: 1.6;">
				  <tr><td style="width:40%" ><b>UAN:</b></td><td><?php echo ($salary_data['uan']) ? $salary_data['uan'] : '-'; ?></td></tr>
				  <tr><td><b>PF Number:</b></td><td><?php echo ($salary_data['pf_number']) ? $salary_data['pf_number'] : '-'; ?></td></tr>
				  <tr><td><b>ESI Number:</b></td><td><?php echo ($salary_data['esi_number'])  ? $salary_data['esi_number'] : '-'; ?></td></tr>
				  <tr><td><b>PAN:</b></td><td><?php echo ($salary_data['pan_number']) ? $salary_data['pan_number'] : '-'; ?></td></tr>
				  <tr><td><b>Department:</b></td><td><?php echo ($salary_data['department']) ? $salary_data['department'] : '-'; ?></td></tr>
				  <tr><td><b>Designation:</b></td><td><?php echo ($salary_data['designation']) ? $salary_data['designation'] : '-'; ?></td></tr>
				</table>
			  </td>
			</tr>

          <tr style="border-top: 2px solid #615858; font-family: LatoRegular; vertical-align: top;">
		  <!-- Salary Components (Left Side) -->
		  <td  style="width: 480px; padding: 16px 20px; border-top: 0;">
			<table style="width: 100%; border-collapse: collapse; line-height: 1.6;">
			  <tr>
				<td><b>Salary Components</b></td>
				<td style="text-align:right;"><b>Amount (<?=$currency;?>)</b></td>
			  </tr>

			  <?php $total_sal_comp = 0; ?>

			  <?php
			  $components = [
				"Basic Salary" => 'basic',
				"HRA" => 'hra',
				"Transport Allowance" => 'ta',
				"Education Allowance" => 'ea',
				"Medical Allowance" => 'bonus',
				"Advance Bonus" => 'vm1',
				"Insurance" => 'vm2',
				"Other Allowance" => 'vm',
				"Statutory Bonus" => 'emp_tCompensatory',
				"Incentive" => 'incentive',
				"Performance Sharing Scheme" => 'pss',
				"Arrears" => 'arrears',
				"Mobile Allowance" => 'mobile_allownce'
			  ];

			  foreach ($components as $label => $field) {
				if (!empty($salary_data[$field]) && $salary_data[$field] > 0) {
				  echo "<tr><td>$label</td><td style='text-align:right;'>".number_format($salary_data[$field], 2)."</td></tr>";
				  $total_sal_comp += $salary_data[$field];
				}
			  }
			  ?>

			  <tr>
				<td><hr style="border: 1px solid #000; margin: 4px 0;"></td>
				<td><hr style="border: 1px solid #000; margin: 4px 0;"></td>
			  </tr>
			  <tr>
				<td><b>Total Gross Salary</b></td>
				<td style="text-align:right;"><b><?= number_format($total_sal_comp, 2); ?></b></td>
			  </tr>
			</table>
		  </td>

		  <!-- Deductions (Right Side) -->
		  <td  style="width: 480px; padding: 16px 20px; border-left: 2px solid #615858; border-top: 0;">
			<table style="width: 100%; border-collapse: collapse; line-height: 1.6;">
			  <tr>
				<td><b>Deductions</b></td>
				<td style="text-align:right;"><b>Amount (<?=$currency;?>)</b></td>
			  </tr>

			  <?php
			  $total_sal_deds = 0;

			  // PF
			  $pf_employee_amt = ($include_pf == '1') ? $salary_data['employee_pf'] : 0;
			  echo "<tr><td>Employee PF</td><td style='text-align:right;'>".number_format($salary_data['employee_pf'], 2)."</td></tr>";
			  $total_sal_deds += $salary_data['employee_pf'];

			  
			  $esi_employee_amt = ($include_esi == '1') ? $salary_data['employee_esi'] : 0;
			  echo "<tr><td>Employee ESI</td><td style='text-align:right;'>".number_format($salary_data['employee_esi'], 2)."</td></tr>";
			  $total_sal_deds += $salary_data['employee_esi'];
			  
			  
			  // $pf_employer_amt = ($include_pf == '1') ? $salary_data['employer_pf'] : 0;
			  // echo "<tr><td>Employer PF</td><td style='text-align:right;'>".number_format($salary_data['employer_pf'], 2)."</td></tr>";
			  // $total_sal_deds += $salary_data['employer_pf'];

			  
			  // $esi_employer_amt = ($include_esi == '1') ? $salary_data['employer_esi'] : 0;
			  
			  // echo "<tr><td>Employer ESI</td><td style='text-align:right;'>".number_format($salary_data['employer_esi'], 2)."</td></tr>";
			  // $total_sal_deds += $salary_data['employer_esi'];
			  
			  
			  echo "<tr><td>Employee State LWF</td><td style='text-align:right;'>".number_format($salary_data['emp_welf_amt'], 2)."</td></tr>";
			  $total_sal_deds += $salary_data['emp_welf_amt'];
			  
			  
			  // echo "<tr><td>Employer State LWF</td><td style='text-align:right;'>".number_format($salary_data['emplr_welf_amt'], 2)."</td></tr>";
			  // $total_sal_deds += $salary_data['emplr_welf_amt'];
			
				if($salary_data['tds'] > 0){
			  // TDS / Tax
			  echo "<tr><td>TDS / Tax</td><td style='text-align:right;'>".number_format($salary_data['tds'], 2)."</td></tr>";
				}
			  $total_sal_deds += $salary_data['tds'];

				if($salary_data['other'] > 0){
			  // Other Deduction 
			  echo "<tr><td>Other Deduction</td><td style='text-align:right;'>".number_format($salary_data['other'], 2)."</td></tr>";
				}
			  
			  $total_sal_deds += $salary_data['other'];

			  // No Paid Leaves
			  echo "<tr><td>No Paid Leaves</td><td style='text-align:right;'>".number_format($salary_data['npl'], 2)."</td></tr>";
			  $total_sal_deds += $salary_data['npl']; 
			  
			  
			  // No Paid Leaves
			  // echo "<tr><td>Admin Charges</td><td style='text-align:right;'>".number_format($salary_data['admin_charges'], 2)."</td></tr>";
			  // $total_sal_deds += $salary_data['admin_charges']; 

			  // Late Days (if applicable)
			  if ($salary_days_late > 0 && $inc_late == '1') {
				$salary_days_late_amount = ($salary_days_late * $perdayamount);
				echo "<tr><td>Late Days</td><td style='text-align:right;'>".number_format($salary_days_late_amount, 2)."</td></tr>";
				$total_sal_deds += $salary_days_late_amount;
			  }
			  ?>

			  <tr>
				<td><hr style="border: 1px solid #000; margin: 4px 0;"></td>
				<td><hr style="border: 1px solid #000; margin: 4px 0;"></td>
			  </tr>
			  <tr>
				<td><b>Total</b></td>
				<td style="text-align:right;"><b><?= number_format($total_sal_deds, 2); ?></b></td>
			  </tr>
			</table>
		  </td>
		</tr>

         <tr style="border-top: 2px solid #615858; border-bottom: 2px solid #615858; font-family: LatoRegular;">
			  <!-- Bank Details -->
			  <td   style=" vertical-align: top; border-right: 2px solid #615858; padding: 10px 15px;">
				<b>Bank Details</b><br>
				<table style="width: 100%; border-collapse: collapse; line-height: 1.6;">
				  <tr>
					<td><b>Bank Name :</b></td>
					<td><?php echo $salary_data['bank']; ?></td>
				  </tr>
				  <tr>
					<td><b>Bank Account :</b></td>
					<td><?php echo $salary_data['account_no']; ?></td>
				  </tr>
				  <tr>
					<td><b>IFSC Code :</b></td>
					<td><?php echo $salary_data['ifsc_code']; ?></td>
				  </tr>
				</table>
			  </td>

			  <!-- Salary Summary -->
			  <td  style="vertical-align: top; padding: 10px 15px;">
				<b>Salary Summary</b><br>
				<table style="width: 100%; border-collapse: collapse; line-height: 1.6; text-align: right;">
				  <tr>
					<td style="text-align: left;">Monthly Gross Salary :</td>
					<td><?php echo $currency . " " . number_format($total_sal_comp, 2); ?></td>
				  </tr>
				  
				  <tr>
					<td style="text-align: left;">Deduction :</td>
					<td><?php echo $currency . " " . number_format($total_sal_deds, 2); ?></td>
				  </tr>
 
				  <?php if($extra_dayss > 0){ 
					$extra_dayss_amount = $extra_dayss * $perdayamount; ?>
				  <tr>
					<td style="text-align: left;">Extra W. Days Payout :</td>
					<td><?php echo number_format($extra_dayss_amount, 2); ?></td>
				  </tr>
				  <?php } ?>

				  <?php if($salary_days_late > 0 && $inc_late == '1'){ ?>
				  <tr>
					<td style="text-align: left;">Late Days Payout :</td>
					<td><?php echo number_format($salary_days_late_amount, 2); ?></td>
				  </tr>
				  <?php } ?>

				  <tr>
					<td ><hr style="margin: 5px 0; border: 1px solid #000;"></td>
					<td ><hr style="margin: 5px 0; border: 1px solid #000;"></td>
				  </tr>
				  <tr>
					<td style="text-align: left;"><b>Net Payable :</b></td>
					<td><b> 
					  <?php
						$final_net_pay = ($net_payable_amt - $no_paid_amount_gross + $extra_dayss_amount - $salary_days_late_amount);
						echo $currency . " " . number_format($salary_data['total_payable_salary'], 2);
					  ?>
					</b></td>
				  </tr>
				</table>
			  </td>
			</tr>


           <tr style="border-bottom: 2px solid #615858;">
            <td colspan="2" style="border-top: 2px solid #615858;padding: 20px 20px;font-family: LatoRegular; text-align: center;vertical-align: top;">&nbsp; 
            <b>Net Pay:-</b>
            <?php
              // $number = $final_net_pay+$total_bonus;
			 function numberToWords($num) {
    $ones = ["", "one", "two", "three", "four", "five", "six", "seven", "eight", "nine"];
    $teens = ["", "eleven", "twelve", "thirteen", "fourteen", "fifteen", "sixteen", "seventeen", "eighteen", "nineteen"];
    $tens = ["", "ten", "twenty", "thirty", "forty", "fifty", "sixty", "seventy", "eighty", "ninety"];
    $thousands = ["", "thousand", "million", "billion"];

    if ($num == 0) return "zero";

    $numStr = (string) $num;
    $numParts = explode(".", $numStr);
    $wholeNum = $numParts[0];
    $decimalNum = isset($numParts[1]) ? $numParts[1] : null;

    $result = "";
    $place = 0;

    while (strlen($wholeNum) > 0) {
        $n = (int)substr($wholeNum, -3);  // Get last 3 digits
        $wholeNum = substr($wholeNum, 0, -3);  // Remove last 3 digits

        $str = "";
        if ($n > 99) $str .= $ones[(int)($n / 100)] . " hundred ";
        $n %= 100;
        if ($n > 10 && $n < 20) $str .= $teens[$n - 10] . " ";
        else {
            $str .= $tens[(int)($n / 10)] . " ";
            $n %= 10;
            $str .= $ones[$n] . " ";
        }

        $result = $str . $thousands[$place] . " " . $result;
        $place++;
    }

    $result = trim($result);

    // Handle decimal part
	if ($decimalNum) {
		$result .= " and " . implode(" ", array_map(function($n) use ($ones) {
			return $ones[$n];
		}, str_split($decimalNum))) . " cents";
	}


    return ucfirst($result) . " only";
}

$number = ($net_payable_amt - $no_paid_amount_gross + $extra_dayss_amount - $salary_days_late_amount) + $total_bonus;
// $number = ($net_payable_amt - $no_paid_amount_gross - $salary_data['other'] + $extra_dayss_amount - $salary_days_late_amount) + $total_bonus;
$formatted_number = round($number);

			
              echo numberToWords(round($salary_data['total_payable_salary'],2));
            ?>
            
            </td>
          </tr>


          
         <tr style="border-top: 2px solid #615858; border-bottom: 2px solid #615858; font-family: LatoRegular;">
  <!-- PF & ESI Employer Section --> 
  <td  style="vertical-align: top; border-right: 2px solid #615858; padding: 10px 15px;">
    <b>PF / ESI Employer Contribution</b><br><br>
    <table style="width: 100%; border-collapse: collapse; line-height: 1.6;">
      <tr>
        <td style="text-align: left;">PF Employer :</td>
        <td style="text-align: right;">
          <?php 
          if($include_pf == '1'){
            $pf_employer_amt = $salary_data['employer_pf']; 
            echo $currency . " " . number_format($pf_employer_amt, 2);
          } else {
            echo $currency . number_format($salary_data['employer_pf'],2);
          }
          ?>
        </td>
      </tr>  
      <tr>
        <td style="text-align: left;">ESI Employer :</td>
        <td style="text-align: right;">
          <?php 
          if($include_esi == '1'){
			echo $currency . " " . $salary_data['employer_esi']; 
          } else {
            echo $currency . number_format($salary_data['employer_esi'],2); 
          }
          ?>
        </td>
      </tr>
    </table>
  </td>
 
  <!-- Labour Welfare Fund Section -->
  <td  style=" vertical-align: top; padding: 10px 15px;">
    <b>Admin Charge & Labour Welfare Fund</b><br><br>
    <table style="width: 100%; border-collapse: collapse; line-height: 1.6;">
      <tr>
        <td style="text-align: left;">Admin Charges :</td>
        <td style="text-align: right;">
          <?php echo $currency . " " . number_format($salary_data['admin_charges'], 2); ?>
        </td>
      </tr>
      <tr>
        <td style="text-align: left;">Employer State Labour Welfare Fund :</td>
        <td style="text-align: right;">
          <?php echo $currency . " " . number_format($salary_data['emplr_welf_amt'], 2); ?>
        </td>
      </tr>
    </table>
  </td>
</tr>

         
        </tbody>
      </table>
    </div>
    <br><br><br>

    <?php 
$s_id = base64_encode($salary_data['sno']);
$company = base64_encode($_SESSION['company']);
$company_id = base64_encode($_SESSION['company_id']);

?>
<table align="center" border="0" cellpadding="0" cellspacing="0" width="900px" class="width print_act">
              <tr>
                <td class="style2" style="width:100%; text-align:center;">
                  <a href="salary_email.php?s_id=<?php echo $s_id."&company=".$company."&company_id=".$company_id; ?>">Send Email</a> &nbsp;&nbsp;&nbsp; | &nbsp;&nbsp;&nbsp; 
                  <a class="style2 exclude" href="#" onclick="btn_show();">Print This Document</a>
                </td>
                <!--
		 <td class="style2" style="width:38%"><a href="salary_email.php?s_id=<?php echo $s_id."&company=".$company."&company_id=".$company_id; ?>">Send Email</a></td>
                	  
                <td class="style2" style="width="38%"><div align="center" class="style2"> <a href="salary_email.php?sno=<?php echo $salary_data['sno'] ?>">Send Email</a></div></td>
               
                <td class="style2" style="width:38%"><div align="center" class="style2"> <a class="style2 exclude" href="#" onclick="window.print();return false;">Print This Document</a></div></td>
                <td class="style2" style="width:50%"><div align="right" class="style2"> <a class="style2 exclude" href="#" onclick="btn_show();">Print This Document</a></div></td>
				
				<td class="style2" style="width:50%"><div align="center">
                  <a href="salary_pdf.php?s_id=<?php echo $s_id."&company=".$company."&company_id=".$company_id; ?>" download="Salary Slip">Save as PDF</a> 
                  </div></td>
                  -->
                
                </tr>
            </table>
			<br /><br /><br /><br /><br />
     

<script>
function btn_show()
{
    $('.print_act').hide();
    $('div.wrapper').removeClass('slide-nav-toggle');
    window.print();
    $('.print_act').show();
    $('div.wrapper').addClass('slide-nav-toggle'); 
}

</script>
  </body>
</html>

<?php } ?>