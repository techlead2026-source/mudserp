<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		 
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);     

       visited($_SERVER['REMOTE_ADDR'], 'Visited:Leave Calender Page | Human Resource Manager', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
        
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
    
    // ======



//================================Functions for HRMS Module================================================//
//=============function for getting total working hours ====================//
		function get_total_company_working_hour($month, $year,$emp_code) {
			
			global $db;
			global $conn;
			$company = logged_userdata('company');

			$qrytrans11 = "SELECT weekly_off, Punch_in, Punch_out FROM public_settings WHERE company='$company' LIMIT 1";
			$rs4ddc11 = mysqli_query($conn,$qrytrans11) or die (mysqli_error($conn));
			$settings = mysqli_fetch_assoc($rs4ddc11);

			$weekly_off = explode(",", $settings['weekly_off']);
			$punch_in = $settings['Punch_in'];   // e.g., "09:30"
			$punch_out = $settings['Punch_out']; // e.g., "18:30"

			// Convert punch times to timestamps to calculate working hours
			$in_time = strtotime($punch_in);
			$out_time = strtotime($punch_out);
			$daily_working_seconds = $out_time - $in_time;
			$daily_half_working_seconds = $daily_working_seconds/2;

			// Total days in month
			$total_days = cal_days_in_month(CAL_GREGORIAN, $month, $year);
			$total_working_seconds = 0;

			for ($day = 1; $day <= $total_days; $day++) {
				$date_str = "$year-$month-$day";
				$timestamp = strtotime($date_str);
				$day_of_week = date('N', $timestamp); // 1 (Mon) to 7 (Sun)
				$week_of_month = ceil($day / 7);

				$is_off = false;

				foreach ($weekly_off as $off) {
					$off = (int)$off;
					if ($off >= 1 && $off <= 7) {
						if ($day_of_week == $off) {
							$is_off = true;
							break;
						}
					} elseif ($off == 8 && $day_of_week == 6) { // Saturday
						if ($week_of_month == 2 || $week_of_month == 4) {
							$is_off = true;
							break;
						}
					} elseif ($off == 9 && $day_of_week == 6) { // Saturday
						if ($week_of_month == 1 || $week_of_month == 3) {
							$is_off = true;
							break;
						}
					}
				}
				$c_date = $year.'-'.$month.'-'.$day;
				$query = "SELECT * FROM `leave` WHERE s_date >= '$c_date' AND e_date <= '$c_date' AND company_id = ".$_SESSION['company_id']." and week_off_day = 0;";
				$result = mysqli_query($conn, $query) or die(mysqli_error($conn));
				$num_rows = mysqli_num_rows($result);
 
				$query1 = "SELECT * FROM `request_leave` WHERE '$c_date'  BETWEEN s_date AND e_date AND company_id = ".$_SESSION['company_id']." and status = 'approved' and user_id = '$emp_code';"; 
				$result1 = mysqli_query($conn, $query1) or die(mysqli_error($conn));
				$row1 = mysqli_fetch_assoc($result1);
				$num_rows1 = mysqli_num_rows($result1);
				
				if (!$is_off && $num_rows == 0 && $num_rows1 == 0) { 
					$total_working_seconds += $daily_working_seconds;
				}
				if($num_rows1 > 0 && $row1['type'] == 'HD-CL'){
					$total_working_seconds += $daily_half_working_seconds ;
				}
			}

			// Convert total seconds to HH:MM format
			$total_hours = floor($total_working_seconds / 3600);
			$total_minutes = floor(($total_working_seconds % 3600) / 60);

			return sprintf('%02d:%02d', $total_hours, $total_minutes);
		}

		//=============function for getting total working hours ====================//
		
		function get_total_company_working_hour_till_today($month, $year,$emp_code) {

			global $db;
			global $conn;

			$company = logged_userdata('company');

			$qry = "SELECT weekly_off, Punch_in, Punch_out 
					FROM public_settings 
					WHERE company='$company' 
					LIMIT 1";
			$res = mysqli_query($conn, $qry) or die(mysqli_error($conn));
			$settings = mysqli_fetch_assoc($res);

			$weekly_off = explode(",", $settings['weekly_off']);
			$punch_in   = $settings['Punch_in'];   // 09:30
			$punch_out  = $settings['Punch_out'];  // 18:30

			// Daily working seconds
			$in_time  = strtotime($punch_in);
			$out_time = strtotime($punch_out);
			$daily_working_seconds = $out_time - $in_time;
			$daily_half_working_seconds = $daily_working_seconds/2;

			// Total days in month
			$total_days = cal_days_in_month(CAL_GREGORIAN, $month, $year);

			// 🔥 If current month & year → calculate till today
			$current_month = date('n');
			$current_year  = date('Y');

			if ($month == $current_month && $year == $current_year) {
				$total_days = date('j'); // today day number
			}

			$total_working_seconds = 0;

			for ($day = 1; $day <= $total_days; $day++) {

				$date_str = "$year-$month-$day";
				$timestamp = strtotime($date_str);
				$day_of_week = date('N', $timestamp); // 1=Mon ... 7=Sun
				$week_of_month = ceil($day / 7);

				$is_off = false;

				foreach ($weekly_off as $off) {
					$off = (int)$off;

					// Normal weekly off (Mon-Sun)
					if ($off >= 1 && $off <= 7 && $day_of_week == $off) {
						$is_off = true;
						break;
					}

					// 2nd & 4th Saturday
					if ($off == 8 && $day_of_week == 6 && in_array($week_of_month, [2,4])) {
						$is_off = true;
						break;
					}

					// 1st & 3rd Saturday
					if ($off == 9 && $day_of_week == 6 && in_array($week_of_month, [1,3])) {
						$is_off = true;
						break;
					}
				}
				$c_date = $year.'-'.$month.'-'.$day;
				$query = "SELECT * FROM `leave` WHERE s_date >= '$c_date' AND e_date <= '$c_date' AND company_id = ".$_SESSION['company_id']." and week_off_day = 0;";
				$result = mysqli_query($conn, $query) or die(mysqli_error($conn));
				$num_rows = mysqli_num_rows($result);

				$query1 = "SELECT * FROM `request_leave` WHERE  '$c_date'  BETWEEN s_date AND e_date
				AND company_id = ".$_SESSION['company_id']." and status = 'approved' and user_id = '$emp_code';"; 
				$result1 = mysqli_query($conn, $query1) or die(mysqli_error($conn));
				$row1 = mysqli_fetch_assoc($result1);
				$num_rows1 = mysqli_num_rows($result1);
				
				if (!$is_off && $num_rows == 0 && $num_rows1 == 0) { 
					$total_working_seconds += $daily_working_seconds;
				}
				if($num_rows1 > 0 && $row1['type'] == 'HD-CL'){
					$total_working_seconds += $daily_half_working_seconds ;
				}
			}

			// Convert seconds → HH:MM
			$hours   = floor($total_working_seconds / 3600);
			$minutes = floor(($total_working_seconds % 3600) / 60);

			return sprintf('%02d:%02d', $hours, $minutes);
		}


//================================Functions for HRMS Module================================================//
	
 
	function check_attendance($conn, $emp_id, $company_id, $date) {
		$q = "SELECT Punch_in FROM attendance WHERE empid='$emp_id' AND company_id='$company_id' AND date='$date' LIMIT 1";
		$res = mysqli_query($conn, $q);
		return ($res && mysqli_num_rows($res) > 0);
	}
	
	function is_holiday($conn, $company_id, $date) {
		 $sql = "SELECT * FROM `leave` 
				WHERE company_id='$company_id' 
				AND '$date' BETWEEN s_date AND e_date 
				LIMIT 1";

		$res = mysqli_query($conn, $sql);
		return (mysqli_num_rows($res) > 0);
	}

	
	function getMonthlyWeekoffCount($conn, $emp_id, $month, $year, $joining_date, $resigning_date, $weekoffs_str) {

		$company_id = $_SESSION['company_id'];

		$weekoffs = explode(',', $weekoffs_str);

		$weekdays = array_filter($weekoffs, function ($w) {
			$w = (int)$w;
			return ($w >= 1 && $w <= 7);
		});

		$include_2_4_sat = in_array('8', $weekoffs);
		$include_1_3_sat = in_array('9', $weekoffs);

		$include_1_sat = in_array('10', $weekoffs);
		$include_2_sat = in_array('11', $weekoffs);
		$include_3_sat = in_array('12', $weekoffs);
		$include_4_sat = in_array('13', $weekoffs);
		$include_5_sat = in_array('14', $weekoffs);

		$month = str_pad($month, 2, '0', STR_PAD_LEFT);

		$start_of_month = new DateTime($year . '-' . $month . '-01');
		// $end_of_month = clone $start_of_month;
		// $end_of_month->modify('last day of this month');
		$end_of_month = clone $start_of_month;
		$end_of_month->modify('last day of this month');

		$joining = new DateTime($joining_date);
		$resigning = empty($resigning_date) ? clone $end_of_month : new DateTime($resigning_date);

		$start = ($joining > $start_of_month) ? $joining : $start_of_month;
		$end = ($resigning < $end_of_month) ? $resigning : $end_of_month;
		$end->modify('+1 day');

		$interval = new DateInterval('P1D');
		$daterange = new DatePeriod($start, $interval, $end);

		$total = 0;

		foreach ($daterange as $date) {

			$dayOfWeek = (int)$date->format('N');
			$dayOfMonth = (int)$date->format('j');
			$isWeekoff = false;

			if (in_array($dayOfWeek, $weekdays)) {
				$isWeekoff = true;
			}

			if ($dayOfWeek == 6) {
				$weekNum = ceil($dayOfMonth / 7);

				if (($weekNum == 2 || $weekNum == 4) && $include_2_4_sat) $isWeekoff = true;
				if (($weekNum == 1 || $weekNum == 3) && $include_1_3_sat) $isWeekoff = true;

				if ($weekNum == 1 && $include_1_sat) $isWeekoff = true;
				if ($weekNum == 2 && $include_2_sat) $isWeekoff = true;
				if ($weekNum == 3 && $include_3_sat) $isWeekoff = true;
				if ($weekNum == 4 && $include_4_sat) $isWeekoff = true;
				if ($weekNum == 5 && $include_5_sat) $isWeekoff = true;
			}

			if ($isWeekoff) {

				$prev_date = clone $date;
				$prev_date->modify('-1 day');
				$prev_day = $prev_date->format('Y-m-d');

				$next_date = clone $date;
				$next_date->modify('+1 day');
				$next_day = $next_date->format('Y-m-d');

				/*
				 * Agar is weekoff ke immediate pehle aur immediate baad
				 * wale din dono hi holiday hain (jaise Sat=Holiday,
				 * Sun=Weekoff, Mon=Holiday), to sandwich check hi nahi
				 * lagega — ye ek normal/valid weekoff maana jayega,
				 * chahe aage-peeche (Friday/Tuesday) attendance kuch
				 * bhi ho.
				 */
				$prev_is_holiday = is_holiday($conn, $company_id, $prev_day);
				$next_is_holiday = is_holiday($conn, $company_id, $next_day);

				if ($prev_is_holiday && $next_is_holiday) {
					$total++;
					continue;
				}

				$prev_att = check_attendance($conn, $emp_id, $company_id, $prev_day);
				$next_att = check_attendance($conn, $emp_id, $company_id, $next_day);

				if (!$prev_att && !$next_att) {
					continue;
				}

				$total++;
			}
		}

		return $total;
	}


 
    function total_weekly_off($month,$year,$day){
      $sundays=0;
      $total_days=cal_days_in_month(CAL_GREGORIAN, $month, $year);
      for($i=1;$i<=$total_days;$i++)
      if(date('N',strtotime($year.'-'.$month.'-'.$i))==$day)
      $sundays++;
      return $sundays;
    }

    function total_weekly_off1($month,$year,$day,$join_date){
      $sundays=0;
      $total_days=cal_days_in_month(CAL_GREGORIAN, $month, $year);
      for($i=1;$i<=$total_days;$i++){
        if(date('N',strtotime($year.'-'.$month.'-'.$i))==$day){
          if($i <= $join_date){
            $sundays++;
          }
        }
      }
      return $sundays;
    }

    $a_date = $_REQUEST['s_date'];
    $emp_sno = $_REQUEST['emp'];
    $emp_code = $_REQUEST['emp_code'];
    $name='';
	
	
    $qry4ddc ="select * from employee where sno ='".$emp_sno."' ";	
    $rs4ddc = mysqli_query($conn,$qry4ddc) or die (mysqli_error($conn));
    while ($row_data = mysqli_fetch_array($rs4ddc)) {
      $name 		 = $row_data['name'];
      $employee_join_date = $row_data['join_date'];
      $reg_date = $row_data['reg_date'];
    }

    $qrytrans="select weekly_off,after_11_punch_in from public_settings where company='".$_SESSION['company']."'";
    $rstrans = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
    while ($rowtrans = mysqli_fetch_array($rstrans)){    
       $weekly_off = $rowtrans['weekly_off'];
       $after_11_punch_in=$rowtrans['after_11_punch_in'];
    }
	
    $qry4ddc = "select ind_weekly_off from employee_sal_setting where company_id='" . $_SESSION['company_id'] . "' and emp_id ='" . $emp_sno . "' ";
    $rs4ddc = mysqli_query($conn,$qry4ddc) or die(mysqli_error($conn));
    while ($row_data = mysqli_fetch_array($rs4ddc)) {
		$ind_weekly_off = $row_data['ind_weekly_off'];
		
		if($ind_weekly_off){
			$weekly_off = $ind_weekly_off;
		}
    }

    $month = date('m', strtotime($_GET['s_date']));
    $year = date('Y', strtotime($_GET['s_date']));
	
	
	$tot_num_sundays = getMonthlyWeekoffCount($conn,$emp_code,$month,$year,$employee_join_date,$reg_date,$weekly_off);



    $num_sundays = $tot_num_sundays; 
    


	?>

 <style> 
.al-table-4 tr td{
	padding:13px 15px;
	color:#333;
	border:1px solid #fff;
	/*text-align:center;*/
	width:14.28% !important;
}

.al-table-4 tr td a{
	color:#333;
	font-size:22px;
	font-weight:bold;
}


            .cal_ps{
                    display: grid;    
					width: auto;
            }
			.ac_date{
				padding:5px;
				background:#f8c75e;
				color:#fff !important;		
				font-size:22px !important;
			}
                        .day_0{
                            background: #f0ad4e;
							color:#fff !important;
                        }
						.day_1{
                            background: #f0ad4e;
							color:#fff !important;
                        }
						.day_2{
                            background: #f0ad4e;
							color:#fff !important;
                        }
						.day_3{
                            background: #f0ad4e;
							color:#fff !important;
                        }
						.day_4{
                            background: #f0ad4e;
							color:#fff !important;
                        }
						.day_5{
                            background: #f0ad4e;
							color:#fff !important;
                        }
						.day_6{
                            background: #f0ad4e;
							color:#fff !important;
                        }
                        .color_gray{
                                padding: 14px;
								background: gray;
								color: #fff !important;
								font-size: 14px !important;
                        }
                        .color_red{
                                padding: 14px;
								background: #eb5850;
								color: #fff !important;
								font-size: 14px !important;
                        }
                        .color_orange{
                            background: #f8c75e;
                            padding: 14px;color: #fff !important;
							font-size: 14px !important;
                        }
                        .color_green{
                            background: #4ea36f;
                            padding: 14px;color: #fff !important;
							font-size: 14px !important;
                        }
                        .color_light_green{
                            background: #F0E059;
                            padding: 14px;color: #fff !important;
							font-size: 14px !important;
                        }
                        .color_sun{
                            background: #dd4b39;
                            padding: 14px;color: #fff !important;
							font-size: 14px !important;
                        }
						
						.color_half_day{
                            background: #00cfd1;
                            padding: 14px;color: #fff !important;
							font-size: 14px !important;
                        }
						
                        .color_gray1{
							background: gray;
							padding: 33px;
							padding-top: 0px;
							padding-bottom: 0px;
                        }
                        .color_red1{
                                
							background: #eb5850;
							padding: 33px;
							position: relative;
							top: 0;
							padding-top: 0px;
							padding-bottom: 0px;
                        }
						
						 .half_day{
                                
							background: #00cfd1;
							padding: 33px;
							position: relative;
							top: 0;
							padding-top: 0px;
							padding-bottom: 0px;
                        }
						
						
                        .color_orange1{
                            background: #f8c75e;
                            padding: 33px;
							padding-top: 0px;
							padding-bottom: 0px;
                        }
                        .light_green1{
                            background: #F0E059;
                            padding: 33px;
							padding-top: 0px;
							padding-bottom: 0px;
                        }
                        .color_green1{
                            background: #4ea36f;
                            padding: 33px;
							padding-top: 0px;
							padding-bottom: 0px;
                        }
                        .color_sun1{
                            background: #dd4b39;
                            padding: 33px;
							padding-top: 0px;
							padding-bottom: 0px;
                        }
						
                        .ac_calss{ background: #333;}
							.ac_calss a { color:#fff;  text-decoration: none;}
										.col-md-8 {
								width: 72.666667%;
								padding-left: 1px;
							}
        </style>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
            <li><a href="attendance.php?p=1">Manage Attendance</a></li>
            <li class="active">Monthly Attendance</li>
          </ol>
        </section>
        <section class="content-header">
            <h1>Monthly Attendance </h1>
            

            
        </section>
          
          <?php
       
          
          ?>
        <section class="leave-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i> Employee Name:- <?php echo $name;?>
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="al-table-4">
                    	<?php
                        
                        
                    $ad1 =explode('-', $a_date);
                    $a_to = date('d');
                    $next_month1 = date("Y-m-d", strtotime("$a_date +1 month")); 
                    $prev_month1 = date("Y-m-d", strtotime("$a_date -1 month")); 
                    $prev_month_1 = date("d-M-Y", strtotime("$prev_month1")); 
                    $next_month_1 = date("d-M-Y", strtotime("$next_month1")); 
                    $a_date_33 = date("d-M-Y", strtotime("$a_date")); 
                    $da = date("Y-m-t", strtotime($a_date));
                    $ad =explode('-', $da);
                    $cal_last_date = $ad['2'];
                    //echo ceil($cal_last_date/7);
                    echo "<table style='width:100%;'>";
                    echo "<tr><td colspan='2' style='background:#4ea36f;color:#fff;'><a href='emp_calendar.php?s_date=$prev_month1&emp=$emp_sno&emp_code=$emp_code' style='color:#fff; font-weight:bold;'>".$prev_month_1."</a></td><td style='background:#f8c75e; color:#fff; font-weight:bold; font-size:22px;' colspan='3'>".$a_date_33."</td><td colspan='2' style='background:#eb5850;color:#fff;'><a href='emp_calendar.php?s_date=$next_month1&emp=$emp_sno&emp_code=$emp_code' style='color:#fff; font-weight:bold;'>".$next_month_1."</a></td></tr>";
function draw_calendar($month,$year,$resultA,$a_date,$emp_sno,$emp_code,$conn)
{ 


	$qrytrans="select weekly_off from public_settings where company='".$_SESSION['company']."'";
	$rstrans = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
	while ($rowtrans = mysqli_fetch_array($rstrans)){    
		$weekly_off = explode(',',$rowtrans['weekly_off']);
	}
	
	
    $qry4ddc = "select ind_weekly_off from employee_sal_setting where company_id='" . $_SESSION['company_id'] . "' and emp_id ='" . $emp_sno . "' ";
    $rs4ddc = mysqli_query($conn,$qry4ddc) or die(mysqli_error($conn));
    while ($row_data = mysqli_fetch_array($rs4ddc)) {
		$ind_weekly_off = $row_data['ind_weekly_off'];
		
		if($ind_weekly_off){
			$weekly_off = explode(",",$ind_weekly_off);
		}
    }
	

$total_company_working_hour = get_total_company_working_hour((int)$month,(int)$year,$emp_code);
$total_company_working_hour_till_today = get_total_company_working_hour_till_today((int)$month,(int)$year,$emp_code);

//    $a_date="2018-06-01";
 $ad1 =explode('-', $a_date);
$to_day = date('d');
  /* draw table */
  $calendar = '';
//  $calendar = '<table cellpadding="0" cellspacing="0" class="calendar">';

  /* table headings */
  $headings = array('Sun','Mon','Tue','Wed','Thu','Fri','Sat');
  $calendar.= '<tr class="calendar-row"><td class="calendar-day-head">'.implode('</td><td class="calendar-day-head">',$headings).'</td></tr>';

  /* days and weeks vars now ... */
  $running_day = date('w',mktime(0,0,0,$month,1,$year));
  $days_in_month = date('t',mktime(0,0,0,$month,1,$year));

  $days_in_this_week = 1;
  $day_counter = 0;
	$total_day = date("t", strtotime($a_date));
	$sun_day = []; // will hold all counted weekoff dates

	$company_id = $_SESSION['company_id'];
	
	/* Commented on 25-08-2026 by nirmal
		// print_r($weekly_off);
	for ($pp = 0; $pp < $total_day; $pp++) {	
		$t_date = date('Y-m-d', strtotime('+' . $pp . ' day', strtotime($a_date)));
		$dayOfWeek = date('N', strtotime($t_date)); // 1=Mon ... 7=Sun
		$dayOfMonth = (int)date('j', strtotime($t_date));
		$isWeekoff = false;

		$weekoffs = $weekly_off;
		// $weekdays = array_filter($weekoffs, fn($w) => $w >= 1 && $w <= 7);
		$weekdays = array_filter($weekoffs, function ($w) {
			$w = (int)$w;
			return ($w >= 1 && $w <= 7);
		});


		// Old special rules
		$include_2_4_sat = in_array('8', $weekoffs); // 2nd/4th Saturday
		$include_1_3_sat = in_array('9', $weekoffs); // 1st/3rd Saturday

		// New explicit Saturday rules
		$include_1_sat = in_array('10', $weekoffs);
		$include_2_sat = in_array('11', $weekoffs);
		$include_3_sat = in_array('12', $weekoffs);
		$include_4_sat = in_array('13', $weekoffs);
		$include_5_sat = in_array('14', $weekoffs);

		// Normal weekoffs
		if (in_array($dayOfWeek, $weekdays)) {
			$isWeekoff = true;
		}

		// Saturday logic
		if ($dayOfWeek == 6) {
			$weekNum = ceil($dayOfMonth / 7);

			// Old combined rules
			if (($weekNum == 2 || $weekNum == 4) && $include_2_4_sat) $isWeekoff = true;
			if (($weekNum == 1 || $weekNum == 3) && $include_1_3_sat) $isWeekoff = true;

			// New explicit rules
			if ($weekNum == 1 && $include_1_sat) $isWeekoff = true;
			if ($weekNum == 2 && $include_2_sat) $isWeekoff = true;
			if ($weekNum == 3 && $include_3_sat) $isWeekoff = true;
			if ($weekNum == 4 && $include_4_sat) $isWeekoff = true;
			if ($weekNum == 5 && $include_5_sat) $isWeekoff = true;
		}

		if ($isWeekoff) {
			// Sandwich rule
			$prev_day = date('Y-m-d', strtotime('-1 day', strtotime($t_date)));
			$next_day = date('Y-m-d', strtotime('+1 day', strtotime($t_date)));
			
			// $prev_date = clone $date;
			// $prev_date->modify('-1 day');
			// $prev_day = $prev_date->format('Y-m-d');

			// $next_date = clone $date;
			// $next_date->modify('+1 day');
			// $next_day = $next_date->format('Y-m-d');

			$prev_att = check_attendance($conn, $emp_code, $company_id, $prev_day);
			$next_att = check_attendance($conn, $emp_code, $company_id, $next_day);

			if ($prev_att || $next_att) {
				$sun_day[] = date('d', strtotime($t_date));
			}
		}
	}
*/

// print_r($weekly_off);

for ($pp = 0; $pp < $total_day; $pp++) {

    $t_date = date(
        'Y-m-d',
        strtotime('+' . $pp . ' day', strtotime($a_date))
    );

    $dayOfWeek = date('N', strtotime($t_date)); // 1=Mon ... 7=Sun
    $dayOfMonth = (int)date('j', strtotime($t_date));

    $isWeekoff = false;

    $weekoffs = $weekly_off;

    /*
     * Normal weekdays
     * 1 = Monday ... 7 = Sunday
     */
    $weekdays = array_filter($weekoffs, function ($w) {
        $w = (int)$w;
        return ($w >= 1 && $w <= 7);
    });


    /*
     * Old special Saturday rules
     */
    $include_2_4_sat = in_array('8', $weekoffs); // 2nd/4th Saturday
    $include_1_3_sat = in_array('9', $weekoffs); // 1st/3rd Saturday


    /*
     * New explicit Saturday rules
     */
    $include_1_sat = in_array('10', $weekoffs);
    $include_2_sat = in_array('11', $weekoffs);
    $include_3_sat = in_array('12', $weekoffs);
    $include_4_sat = in_array('13', $weekoffs);
    $include_5_sat = in_array('14', $weekoffs);


    /*
     * Normal weekoffs
     */
    if (in_array($dayOfWeek, $weekdays)) {
        $isWeekoff = true;
    }


    /*
     * Saturday logic
     */
    if ($dayOfWeek == 6) {

        $weekNum = ceil($dayOfMonth / 7);


        /*
         * Old combined rules
         */
        if (
            ($weekNum == 2 || $weekNum == 4)
            && $include_2_4_sat
        ) {
            $isWeekoff = true;
        }

        if (
            ($weekNum == 1 || $weekNum == 3)
            && $include_1_3_sat
        ) {
            $isWeekoff = true;
        }


        /*
         * New explicit rules
         */
        if ($weekNum == 1 && $include_1_sat) {
            $isWeekoff = true;
        }

        if ($weekNum == 2 && $include_2_sat) {
            $isWeekoff = true;
        }

        if ($weekNum == 3 && $include_3_sat) {
            $isWeekoff = true;
        }

        if ($weekNum == 4 && $include_4_sat) {
            $isWeekoff = true;
        }

        if ($weekNum == 5 && $include_5_sat) {
            $isWeekoff = true;
        }
    }


    /*
     * =========================================================
     * WEEKOFF
     * =========================================================
     */
    if ($isWeekoff) {


        /*
         * =====================================================
         * IMMEDIATE NEIGHBOURS BOTH HOLIDAY -> NO SANDWICH
         *
         * Agar is weekoff ke turant pehle wala aur turant baad
         * wala din dono hi holiday hain (jaise Sat=Holiday,
         * Sun=Weekoff, Mon=Holiday), to sandwich rule yahan
         * apply nahi hoga — walk-past-holiday wali search
         * (jo aage Friday/Tuesday tak chali jaati hai) bhi
         * nahi chalegi. Ye din seedha ek valid/normal weekoff
         * maan kar $sun_day mein add ho jayega.
         * =====================================================
         */

        $immediate_prev_day = date(
            'Y-m-d',
            strtotime('-1 day', strtotime($t_date))
        );
        $immediate_next_day = date(
            'Y-m-d',
            strtotime('+1 day', strtotime($t_date))
        );

        $immediate_prev_is_holiday = is_holiday($conn, $company_id, $immediate_prev_day);
        $immediate_next_is_holiday = is_holiday($conn, $company_id, $immediate_next_day);

        if ($immediate_prev_is_holiday && $immediate_next_is_holiday) {
            // Dono immediate neighbour holiday hain — isko direct
            // valid weekoff maan lo, walk-past-holiday search skip.
            $sun_day[] = date('d', strtotime($t_date));
            goto weekoff_sandwich_done;
        }


        /*
         * =====================================================
         * FIND PREVIOUS ACTUAL WORKING DAY
         *
         * Skip:
         * 1. Holiday
         * 2. Weekoff
         *
         * Example:
         *
         * Friday    = Holiday
         * Saturday  = Weekoff
         * Sunday    = Weekoff
         * Monday    = Holiday
         * Tuesday   = Working Day
         *
         * Previous working day = Thursday
         * Next working day     = Tuesday
         * =====================================================
         */

        $prev_day = date(
            'Y-m-d',
            strtotime('-1 day', strtotime($t_date))
        );

        while (true) {

            /*
             * Check holiday
             */
            $prev_is_holiday = is_holiday(
                $conn,
                $company_id,
                $prev_day
            );


            /*
             * Check whether previous day is a configured weekoff
             */
            $prev_day_of_week = date('N', strtotime($prev_day));
            $prev_day_of_month = (int)date('j', strtotime($prev_day));

            $prev_is_weekoff = false;


            /*
             * Normal weekoff
             */
            if (in_array($prev_day_of_week, $weekdays)) {
                $prev_is_weekoff = true;
            }


            /*
             * Saturday weekoff
             */
            if ($prev_day_of_week == 6) {

                $prev_week_num = ceil($prev_day_of_month / 7);


                /*
                 * Old 2nd / 4th Saturday
                 */
                if (
                    ($prev_week_num == 2 || $prev_week_num == 4)
                    && $include_2_4_sat
                ) {
                    $prev_is_weekoff = true;
                }


                /*
                 * Old 1st / 3rd Saturday
                 */
                if (
                    ($prev_week_num == 1 || $prev_week_num == 3)
                    && $include_1_3_sat
                ) {
                    $prev_is_weekoff = true;
                }


                /*
                 * New Saturday rules
                 */
                if ($prev_week_num == 1 && $include_1_sat) {
                    $prev_is_weekoff = true;
                }

                if ($prev_week_num == 2 && $include_2_sat) {
                    $prev_is_weekoff = true;
                }

                if ($prev_week_num == 3 && $include_3_sat) {
                    $prev_is_weekoff = true;
                }

                if ($prev_week_num == 4 && $include_4_sat) {
                    $prev_is_weekoff = true;
                }

                if ($prev_week_num == 5 && $include_5_sat) {
                    $prev_is_weekoff = true;
                }
            }


            /*
             * If holiday OR weekoff,
             * continue moving backwards.
             */
            if ($prev_is_holiday || $prev_is_weekoff) {

                $prev_day = date(
                    'Y-m-d',
                    strtotime('-1 day', strtotime($prev_day))
                );

                continue;
            }


            /*
             * Found actual working day
             */
            break;
        }


        /*
         * =====================================================
         * FIND NEXT ACTUAL WORKING DAY
         *
         * Skip:
         * 1. Holiday
         * 2. Weekoff
         * =====================================================
         */

        $next_day = date(
            'Y-m-d',
            strtotime('+1 day', strtotime($t_date))
        );

        while (true) {

            /*
             * Check holiday
             */
            $next_is_holiday = is_holiday(
                $conn,
                $company_id,
                $next_day
            );


            /*
             * Check weekoff
             */
            $next_day_of_week = date('N', strtotime($next_day));
            $next_day_of_month = (int)date('j', strtotime($next_day));

            $next_is_weekoff = false;


            /*
             * Normal weekoff
             */
            if (in_array($next_day_of_week, $weekdays)) {
                $next_is_weekoff = true;
            }


            /*
             * Saturday weekoff
             */
            if ($next_day_of_week == 6) {

                $next_week_num = ceil($next_day_of_month / 7);


                /*
                 * Old 2nd / 4th Saturday
                 */
                if (
                    ($next_week_num == 2 || $next_week_num == 4)
                    && $include_2_4_sat
                ) {
                    $next_is_weekoff = true;
                }


                /*
                 * Old 1st / 3rd Saturday
                 */
                if (
                    ($next_week_num == 1 || $next_week_num == 3)
                    && $include_1_3_sat
                ) {
                    $next_is_weekoff = true;
                }


                /*
                 * New Saturday rules
                 */
                if ($next_week_num == 1 && $include_1_sat) {
                    $next_is_weekoff = true;
                }

                if ($next_week_num == 2 && $include_2_sat) {
                    $next_is_weekoff = true;
                }

                if ($next_week_num == 3 && $include_3_sat) {
                    $next_is_weekoff = true;
                }

                if ($next_week_num == 4 && $include_4_sat) {
                    $next_is_weekoff = true;
                }

                if ($next_week_num == 5 && $include_5_sat) {
                    $next_is_weekoff = true;
                }
            }


            /*
             * If holiday OR weekoff,
             * continue moving forward.
             */
            if ($next_is_holiday || $next_is_weekoff) {

                $next_day = date(
                    'Y-m-d',
                    strtotime('+1 day', strtotime($next_day))
                );

                continue;
            }


            /*
             * Found actual working day
             */
            break;
        }


        /*
         * =====================================================
         * CHECK ATTENDANCE
         * =====================================================
         */

        $prev_att = check_attendance(
            $conn,
            $emp_code,
            $company_id,
            $prev_day
        );

        $next_att = check_attendance(
            $conn,
            $emp_code,
            $company_id,
            $next_day
        );


        /*
         * =====================================================
         * SANDWICH RULE
         *
         * If employee was present on either side,
         * count the weekoff.
         *
         * Example:
         *
         * Thursday = Present
         * Friday   = Holiday
         * Saturday = Weekoff
         * Sunday   = Holiday
         * Monday   = Absent
         *
         * Thursday is found as previous working day.
         *
         * Present on Thursday
         * => Saturday will be counted.
         * =====================================================
         */

        if ($prev_att || $next_att) {

            $sun_day[] = date(
                'd',
                strtotime($t_date)
            );
        }

        weekoff_sandwich_done:
    }
}


	// $sun_day now contains all valid weekoff days according to your rules
	// print_r($sun_day);


   // die;
//--------------------SQL Query----------------- 
   $company_id =$_SESSION['company_id'];
    $month=date('Y-m',strtotime("$a_date")) ;
 $aaa="(s_date like '%" . $month . "%')";
 
	$qrytrans="select * from `leave` where company_id='".$company_id."' and $aaa order by id DESC";              
	$rstr = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
	while($rowtrans = mysqli_fetch_assoc($rstr)){
		$start = strtotime($rowtrans['s_date']);
		$end = strtotime($rowtrans['e_date']);
		// Loop through each day between start and end
		for ($date = $start; $date <= $end; $date = strtotime("+1 day", $date)) {
			$ho_day[] = date('d', $date); // store day (e.g., 01, 02, ..., 31)
		}
     }
	 
	 
	 
	// Initialize leave arrays
	$leav_day = [];
	$leav_day_lwp = [];
	$half_day_leave = [];

	// Fetch employee leave data
	$qrytrans = "SELECT * FROM `request_leave_data` WHERE emp_id='" . $emp_sno . "' AND $aaa ORDER BY sno DESC";
	$rstr = mysqli_query($conn, $qrytrans) or die(mysqli_error($conn));

	while ($rowtrans = mysqli_fetch_assoc($rstr)) {
		$qrytrans_l = "SELECT * FROM `request_leave` WHERE id='" . $rowtrans['leave_id'] . "'";
		$leave_check = mysqli_query($conn, $qrytrans_l) or die(mysqli_error($conn));
		$lev_avl = mysqli_fetch_assoc($leave_check);

		$leave_date = $rowtrans['s_date'];
		$dayOfWeek = date('N', strtotime($leave_date)); // 1=Mon ... 7=Sun
		$dayOfMonth = (int)date('j', strtotime($leave_date));
		$isWeekoff = in_array($dayOfWeek, $weekdays);

		// Saturday rules
		if ($dayOfWeek == 6) {
			$weekNum = ceil($dayOfMonth / 7);
			if (($weekNum == 2 || $weekNum == 4) && $include_2_4_sat) $isWeekoff = true;
			if (($weekNum == 1 || $weekNum == 3) && $include_1_3_sat) $isWeekoff = true;
			if ($weekNum == 1 && $include_1_sat) $isWeekoff = true;
			if ($weekNum == 2 && $include_2_sat) $isWeekoff = true;
			if ($weekNum == 3 && $include_3_sat) $isWeekoff = true;
			if ($weekNum == 4 && $include_4_sat) $isWeekoff = true;
			if ($weekNum == 5 && $include_5_sat) $isWeekoff = true;
		}

		if ($lev_avl['type'] == 'LWP') {
			$leav_day_lwp[] = date('d', strtotime($leave_date));
		} elseif ($lev_avl['type'] == 'HD-CL') {
			// Half-day leave
			$half_day_leave[] = date('d', strtotime($leave_date));
		} else {
			// Sandwich rule for normal leaves
			$prev_date = date('Y-m-d', strtotime('-1 day', strtotime($leave_date)));
			$next_date = date('Y-m-d', strtotime('+1 day', strtotime($leave_date)));

			$qry_prev = "SELECT * FROM `attendance` WHERE empid='$emp_code' AND date='$prev_date' ORDER BY id DESC";
			$res_prev = mysqli_query($conn, $qry_prev);
			$row_prev = mysqli_fetch_assoc($res_prev);

			$qry_next = "SELECT * FROM `attendance` WHERE empid='$emp_code' AND date='$next_date' ORDER BY id DESC";
			$res_next = mysqli_query($conn, $qry_next);
			$row_next = mysqli_fetch_assoc($res_next);

			if (!($isWeekoff && empty($row_prev) && empty($row_next))) {
				$leav_day[] = date('d', strtotime($leave_date));
			}
		}
	}





// print_r($half_day_leave);


      // print_r($leav_day);

     // $qrytrans="select * from `attendance` where empid='".$emp_code."' and date like '%" . $month . "%' order by id DESC";              
    // $rstr = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
    // while($rowtrans = mysqli_fetch_assoc($rstr))
      // {
		  
        // $pre_day[]=date('d',strtotime($rowtrans['date'])); 

      // }
	  
//=============Logic for Present Day Start====================// 
		$company_working_hours = 9; // change if needed
		$min_required_hours    = $company_working_hours - 1;
		$min_required_half_day_hours    = $min_required_hours/2;

		$qrytrans = "SELECT * FROM `attendance` 
					 WHERE empid='".$emp_code."' 
					 AND date LIKE '%".$month."%' 
					 ORDER BY id DESC";

		$rstr = mysqli_query($conn, $qrytrans) or die(mysqli_error($conn));

		$pre_day = array();

		while ($rowtrans = mysqli_fetch_assoc($rstr)) {

			$punch_in  = $rowtrans['punch_in'];   // e.g. 09:49
			$punch_out = $rowtrans['punch_out'];  // e.g. 18:47

			if ($punch_in != '' && $punch_out != '') {

				$in  = strtotime($punch_in);
				$out = strtotime($punch_out);

				// night shift handling
				if ($out < $in) {
					$out = $out + (24 * 60 * 60);
				}

				$seconds = $out - $in;
				$worked_hours = $seconds / 3600; // decimal hours

				if ($worked_hours >= $min_required_hours) {
					$pre_day[] = date('d', strtotime($rowtrans['date']));
				}
				if($worked_hours >= $min_required_half_day_hours && $worked_hours <= $min_required_hours){
					$half_day_leave[] = date('d', strtotime($rowtrans['date'])); 
				}
				$after_11_punch_in = 'Yes';
				if($after_11_punch_in == 'Yes'){
					$company_id = $_SESSION['company_id'];
					$date = $rowtrans['date'];
					$leave_q = "
						SELECT leave_shift
						FROM request_leave
						WHERE user_id='$emp_code'
						  AND type='HD-CL'
						  AND company_id='$company_id'
						  AND s_date='$date'
						  AND leave_shift='1'
						  AND status='approved'
					";
					$leave_res = mysqli_query($conn, $leave_q);
					$first_half_on_leave = (mysqli_num_rows($leave_res) > 0);
					$punch_in = date('H:i',strtotime($punch_in));
					// Count late ONLY if first half was working and first punch after 11
					if (!$first_half_on_leave && $punch_in > '11:00' && $worked_hours >= $min_required_half_day_hours) {
						$half_day_leave[] = date('d', strtotime($rowtrans['date']));
					}
				}
				
			}
		}

//=============Logic for Present Day End====================//

$total_working_second  = 0;

//--------------------SQL Query-----------------
       $company_total_working_hr = 0;
  /* row for week one */
  $calendar.= '<tr class="calendar-row">';

  /* print "blank" days until the first of the current week */
  for($x = 0; $x < $running_day; $x++):
    $calendar.= '<td class="calendar-day-np">&nbsp;</td>';
    $days_in_this_week++;
  endfor;

  /* keep going with days.... */



  $d = $month.'-'.$list_day;
 
$qry4ddc ="select * from employee where sno ='".$_GET['emp']."' ";  
$rstr11 = mysqli_query($conn,$qry4ddc) or die (mysqli_error($conn));
    $row_data = mysqli_fetch_assoc($rstr11);
    $reg_date = $row_data['reg_date'];

$c = date('Y-m',strtotime($_GET['s_date']));
$c1 = date('Y-m',strtotime($reg_date));
$c2 = date('d',strtotime($reg_date));


// if ($c == $c1) {
  // $days_in_month = $c2;
// }else{
  // $days_in_month= $days_in_month;
// }
//echo $days_in_month; die;


$green_colorss=0;
$absent_count=0;
$orange_count=0;
$holiday_count=0;
$sundaycount=0;
$half_day_count = 0;
$resultA = [];
	for($list_day = 1; $list_day <= $days_in_month; $list_day++):
		$formatted_day = sprintf("%02d", $list_day);
		// echo "<br>";
		// echo $days_in_month;
		$qrytrans="select * from `attendance` where empid='".$emp_code."' and date = '".$month.'-'.$formatted_day."' order by id DESC";              
		$rstr = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
		$rowtrans = mysqli_fetch_assoc($rstr);

		if ($rowtrans['punch_in']) {
			$punch_in=  $rowtrans['punch_in']; 
		}else{
			$punch_in=  '00:00'; 
		}
		if ($rowtrans['punch_out']) {
			$punch_out=$rowtrans['punch_out']; 
		}else{
			$punch_out=  '00:00'; 
        }
		
		// convert to timestamp (today's date assumed)
		$in  = strtotime($punch_in);
		$out = strtotime($punch_out);

		// night shift support (out next day)
		if ($out < $in) {
			$out = $out + (24 * 60 * 60);
		}

		$seconds = $rowtrans['work_minute'] * 60;

		$hours   = floor($seconds / 3600);
		$minutes = floor(($seconds % 3600) / 60);

		$total_working_time = sprintf('%02d:%02d', $hours, $minutes);
		
		$work_hour = $total_working_time;
		
		
          
        $total_working_second += $seconds;
		

		$calendar.= '<td class="calendar-day">';

		$aa='';


		$ho_day = isset($ho_day) ? $ho_day : []; // Initialize if not already set 
		$leav_day_lwp = isset($leav_day_lwp) ? $leav_day_lwp : []; // Initialize if not already set 
		$pre_day = isset($pre_day) ? $pre_day : []; // Initialize if not already set 
		$sun_day = isset($sun_day) ? $sun_day : []; // Initialize if not already set 
		$half_day_leave = isset($half_day_leave) ? $half_day_leave : []; // Initialize if not already set 
		$leav_day = isset($leav_day) ? $leav_day : []; // Initialize if not already set  
		if($list_day == $to_day){ $aa ='ac_date';  }
		
		$date_r = $ad1['0']."-".$ad1['1']."-".sprintf("%02d", $list_day);
		$page_day_url = "#";
		
		// if (in_array($list_day,$ho_day)){
			// $aa_11 ="color_gray";
			// $holiday_count++;
		// }elseif(in_array($list_day,$half_day_leave)){
			// $aa_11="color_half_day";
			// $half_day_count += 0.5;
		// }elseif (in_array($list_day,$leav_day)){
			// $aa_11="color_orange";
			// $company_total_working_hr += 8;
			// $orange_count++;
		// }elseif (in_array($list_day,$leav_day_lwp)){
			// $aa_11="color_light_green";
			// $company_total_working_hr += 8;
		// }elseif (in_array($list_day,$pre_day)){
			// $aa_11="color_green";
			// $company_total_working_hr += 8;
			// $green_colorss++;
		// }elseif (in_array($list_day,$sun_day)){
			// $aa_11="color_sun";
			// $sundaycount++;
		// }else{
			// $aa_11="color_red";
			// $company_total_working_hr += 8;
			// $absent_count++;
		// } 
		
		$aa_11 = '';
		$is_working_day = true;

		if (in_array($list_day, $ho_day)) {
			// Holiday
			$aa_11 = "color_gray";
			$holiday_count++;
			$is_working_day = false;

		} elseif (in_array($list_day, $sun_day)) {
			// Sunday / Weekly Off
			$aa_11 = "color_sun";
			$sundaycount++;
			$is_working_day = false;

		} elseif (in_array($list_day, $half_day_leave)) {
			// Half day leave
			$aa_11 = "color_half_day";
			$half_day_count += 0.5;
			$company_total_working_hr += 4;
 
		} elseif (in_array($list_day, $leav_day)) {
			// Paid Leave
			$aa_11 = "color_orange";
			$orange_count++;
			$company_total_working_hr += 8;

		} elseif (in_array($list_day, $leav_day_lwp)) {
			// Leave Without Pay
			$aa_11 = "color_light_green";
			$company_total_working_hr += 8;

		} elseif (in_array($list_day, $pre_day)) {
			// Present
			$aa_11 = "color_green";
			$green_colorss++;
			$company_total_working_hr += 8;

		} else {
			// Absent
			$aa_11 = "color_red";
			$absent_count++;
			$company_total_working_hr += 8;
		}


    



      $calendar.= '<div class="day-number '.$aa_11.'">  

      <div class="col-md-8">
      <span >In : '.$punch_in.' <br>
      Out: '.$punch_out.'<br>
       WH: '.$work_hour.'
      </span> 
      </div>
      <div class=col-md-4"">
      <a href="'.$page_day_url.'">'.$list_day.'</a><br><br>
      </div>
      </div>';

       $date = date('Y-m-d', mktime(0, 0, 0, intval($month), intval($list_day), intval($year)));


        $tdHTML='';   
			
        if(isset($resultA[$date])) $tdHTML=$resultA[$date];

      $calendar.=$tdHTML;      

    $calendar.= '</td>';

    if($running_day == 6):
      $calendar.= '</tr>';
      if(($day_counter+1) != $days_in_month):
        $calendar.= '<tr class="calendar-row">';
      endif;
      $running_day = -1;
      $days_in_this_week = 0;
    endif;
    $days_in_this_week++; $running_day++; $day_counter++;
  endfor;


  /* finish the rest of the days in the week */
  if($days_in_this_week < 8):
    for($x = 1; $x <= (8 - $days_in_this_week); $x++):
      $calendar.= '<td class="calendar-day-np">&nbsp;</td>';
    endfor;
  endif;
?>
<input type="hidden" id="greenDaysCount" value="<?php echo $green_colorss; ?>">
<input type="hidden" id="absentDaysCount" value="<?php echo $absent_count; ?>">
<input type="hidden" id="orangeDaysCount" value="<?php echo $orange_count; ?>">
<input type="hidden" id="holidayCount" value="<?php echo $holiday_count; ?>">
<input type="hidden" id="half_day_count" value="<?php echo $half_day_count; ?>">
<input type="hidden" id="sundayCount" value="<?php echo $sundaycount; ?>">
<?php 

  /* final row */
  $calendar.= '</tr>';



  /* end the table */
  $calendar.= '';
  function format_working_hour_difference($worked, $company) {

    // Convert HH:MM → seconds
    list($wh, $wm) = explode(':', $worked);
    list($ch, $cm) = explode(':', $company);

    $worked_seconds  = ($wh * 3600) + ($wm * 60);
    $company_seconds = ($ch * 3600) + ($cm * 60);

    $diff_seconds = $worked_seconds - $company_seconds;

    $sign = ($diff_seconds >= 0) ? '+' : '-';
    $diff_seconds = abs($diff_seconds);

    $hours   = floor($diff_seconds / 3600);
    $minutes = floor(($diff_seconds % 3600) / 60);

    $time = sprintf('%02d:%02d', $hours, $minutes);

    // Color output
    if ($sign === '+') {
        return "<span style='color:green;font-weight:600;'>+$time</span>";
    } else {
        return "<span style='color:red;font-weight:600;'>-$time</span>";
    }
}

$hours   = floor($total_working_second / 3600);
$minutes = floor(($total_working_second % 3600) / 60);

$total_working_hours = sprintf('%02d:%02d', $hours, $minutes);


// $total_working_hours = round($total_working_second/ 3600,2);
 

$short_hrs = format_working_hour_difference(
    $total_working_hours,
    $total_company_working_hour_till_today
);   

$calendar.= "<lable class='pull-right'> <strong>  Working Hours : $short_hrs | Till-Last Check-Out: $total_working_hours / $total_company_working_hour_till_today | This Month :   ".$total_working_hours.  " / ".$total_company_working_hour." </strong>"; 
  
  /* all done, return result */
   
  return $calendar;



}

print_r($resultA);

 $ad1 =explode('-', $a_date);

     echo draw_calendar($ad1[1],$ad1[0],$resultA,$a_date,$emp_sno,$emp_code,$conn);    
     echo "</table>";

 
                        ?> 
                        <table class="pull-right">
                         
                            <tr >
                                <th><span class="color_gray1"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th> 
                                <th id="holidayscount">Holiday</th> 
                            </tr>
                            <tr>
                                <th><span class="color_orange1"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th> 
                                <th id="orangecount">Leave</th> 
                            </tr>
                            <tr>
                                <th><span class="light_green1"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th> 
                                <th>LWP Leave</th> 
                            </tr>
                            <tr>
                                <th><span class="color_green1"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th> 
                                <th id="presentCount">Present</th>  
                            </tr>
                            <tr>
                                <th><span class="color_sun1"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th> 
                                <th id="sundaysscount">Weekly Off (<?=$tot_num_sundays;?>)</th> 
                            </tr>
                            <tr>
                                <th><span class="color_red1"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th> 
                                <th id="absentcount">Absent</th>  
                            </tr>   

							 <tr>
                                <th><span class="half_day"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th> 
                                <th id="half_day_count1">Half Day</th>   
                            </tr>   
                              

                        </table>
                        <!-- <tr>
                                <th><strong>Total Employee Hrs. : </strong></th> 
                                <th><?php  echo $total_working_hours; ?></th> <br>
                            
                                <th><strong>Total Company Hrs. : </strong></th> 
                                <th><?php  echo $company_total_working_hr; ?></th> <br>
                            </tr>       
 -->
                        <div class="clearfix"></div>
                    </div>			 
                  </div>
                </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
          </div>
        </section>
      </div> 
<?php include_once("footer.php"); ?>
 <script>
 
    window.onload = function() {
     
        const greenDaysCount = document.getElementById('greenDaysCount').value;
        const absentDaysCount = document.getElementById('absentDaysCount').value;
        const orangeDaysCount = document.getElementById('orangeDaysCount').value;
        const holidayCount = document.getElementById('holidayCount').value;
        const half_day_count = document.getElementById('half_day_count').value;
        const sundayCount = document.getElementById('sundayCount').value;
        document.getElementById('presentCount').innerText = `Present (${greenDaysCount})`;
         document.getElementById('absentcount').innerText = `Absent (${absentDaysCount})`;
         document.getElementById('orangecount').innerText = `Leave (${orangeDaysCount})`;
         document.getElementById('holidayscount').innerText = `Holiday (${holidayCount})`;
         document.getElementById('half_day_count1').innerText = `Half day (${half_day_count})`;
         document.getElementById('sundaysscount').innerText = `Weekly off (${sundayCount})`;
    };
</script>

</body>
</html>

<?php } ?>