<?php
/*
function getMonthlyWeekoffCount($emp_id, $month, $year, $joining_date, $resigning_date, $weekoffs_str, $sandwitch_policy) {
	if($sandwitch_policy == ''){
		$sandwitch_policy = 'no';
	}
	global $conn;
	$company_id = $_SESSION['company_id'];

	$weekoffs = explode(',', $weekoffs_str);

	$weekdays = array_filter($weekoffs, function($w) {
		return ($w >= 1 && $w <= 7);
	});


    // Old special rules
    $include_2_4_sat = in_array('8', $weekoffs); // 2nd/4th Saturday
    $include_1_3_sat = in_array('9', $weekoffs); // 1st/3rd Saturday

    // New codes
    $include_1_sat = in_array('10', $weekoffs);
    $include_2_sat = in_array('11', $weekoffs);
    $include_3_sat = in_array('12', $weekoffs);
    $include_4_sat = in_array('13', $weekoffs);
    $include_5_sat = in_array('14', $weekoffs);

    $year = isset($year) ? (int)$year : date('Y');
    $month = isset($month) ? str_pad($month, 2, '0', STR_PAD_LEFT) : date('m');
	
	$start_of_month = new DateTime("$year-$month-01");

	$end_of_month = clone $start_of_month;
	$end_of_month->modify('last day of this month');


    $joining = new DateTime($joining_date);
    $resigning = empty($resigning_date) ? clone $end_of_month : new DateTime($resigning_date);

    // Adjust range
    $start = $joining > $start_of_month ? $joining : $start_of_month;
    $end = $resigning < $end_of_month ? $resigning : $end_of_month;
    $end->modify('+1 day'); // inclusive

    $interval = new DateInterval('P1D');
    $daterange = new DatePeriod($start, $interval, $end);

    $total = 0;

    foreach ($daterange as $date) {
        $dayOfWeek = $date->format('N'); // 1=Mon ... 7=Sun
        $dayOfMonth = (int)$date->format('j');
        $isWeekoff = false;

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
            if (strtolower($sandwitch_policy) === 'yes') {
                // Apply sandwich rule only if enabled// Previous day
				$temp = clone $date;
				$temp->modify('-1 day');
				$prev_day = $temp->format('Y-m-d');

				// Next day 
				$temp2 = clone $date;
				$temp2->modify('+1 day');
				$next_day = $temp2->format('Y-m-d');


                $prev_att = check_attendance($conn, $emp_id, $company_id, $prev_day);
                $next_att = check_attendance($conn, $emp_id, $company_id, $next_day);

                // If both absent and sandwich policy ON, skip counting this day
                if (!$prev_att && !$next_att) {
                    continue;
                }
            }

            $total++;
        }
    }

    return $total;
}
*/
 
// function get_after_11_punch_count($emp_code, $month_start_date, $month_end_date){
	
    // global $conn;
    // global $db;
	// $late_count = 0;
    // $company_id = $_SESSION['company_id'];
	
	 // $attendance_q = "
        // SELECT date, punch_in, punch_out
        // FROM attendance 
        // WHERE empid='$emp_code' 
          // AND company_id='$company_id' 
          // AND date BETWEEN '$month_start_date' AND '$month_end_date' AND punch_in > '11:00'
        // ORDER BY date ASC limit 1
    // ";
    // $attendance_res = mysqli_query($conn, $attendance_q);
 
    // while ($row = mysqli_fetch_assoc($attendance_res)) {
		// $aaaaaa="s_date = '" . $row['date']. "'";
		// $qrytrans="select * from `request_leave` where user_id='".$emp_id."' and type='HD-CL' and company_id = '".$_SESSION['company_id']."' and  ".$aaaaaa." order by id desc";              
		// $rstr = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
		// $row1 = mysqli_fetch_assoc($rstr);
		// if(empty($row1)){
			// $late_count += 1;
		// }
	// }
	// return $late_count;
// }


function get_after_11_punch_count($emp_code, $month_start_date, $month_end_date){
    global $conn;
    $late_count = 0;
    $company_id = $_SESSION['company_id'];

    // Get first punch_in per date
    $attendance_q = "
        SELECT *
        FROM attendance
        WHERE empid='$emp_code'
          AND company_id='$company_id'
          AND date BETWEEN '$month_start_date' AND '$month_end_date' AND STR_TO_DATE(punch_in, '%H:%i') > STR_TO_DATE('11:00', '%H:%i');
    ";
	// $attendance_q = "
        // SELECT date, MIN(punch_in) AS first_punch
        // FROM attendance
        // WHERE empid='$emp_code'
          // AND company_id='$company_id'
          // AND date BETWEEN '$month_start_date' AND '$month_end_date'
        // GROUP BY date
    // ";
    
    $attendance_res = mysqli_query($conn, $attendance_q);

    while ($row = mysqli_fetch_assoc($attendance_res)) {
        $date = $row['date'];
        $punch_in = $row['punch_in'];
        $work_hour = $row['work_hour'];

        // Check if employee has any leave on that date for first half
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
	
        // Count late ONLY if first half was working and first punch after 11
        if (!$first_half_on_leave && $punch_in > '11:00' &&  ($work_hour <= 5 || $work_hour >= 8) ) {
            $late_count += 1;
        }
    }

    return $late_count;
}
 
function get_hra($emp_id,$hra,$b_salary_12,$hra_type,$e_tds_set){
	$con_d_q1=0;
	$basicSalary_1 = $b_salary_12;
	$b_salary_12 =$b_salary_12*12;
	
	if($hra_type == '0'){
		$con_d1 = $b_salary_12*$hra/100; 
	}else{
		$con_d1 = $hra; 
	}

	$actual_rent_paid=$total_80c=$total_80d=$total_80d1=$hr_80ee=0;
	if($e_tds_set =='Yes') {                                       
		$qry5ddc ="select * from individual_setting where ser_type='rent' and company_id='".$_SESSION['company_id']."' and emp_id ='".$emp_id."' ";	
		$rs5ddc = mysqli_query($conn,$qry5ddc) or die (mysqli_error($conn));
		while ($row_data = mysqli_fetch_array($rs5ddc)) {
			$actual_rent_paid = $row_data['val_name'];
		} 
		$co_3=50;  
		  
		if($hra_type == '0'){
			$con_d_q1 = $basicSalary_1*$hra/100;
		} else {
			$con_d_q1 = $hra; 
		}
		$con_d2 = $actual_rent_paid-($b_salary_12*10/100); 
		$con_d3 = $b_salary_12*$co_3/100; 
		$hr_val=  min(array($con_d1,$con_d2,$con_d3));
	}else{
		$hr_val = $con_d1; 
	}
	
	if($hra_type == '0'){
		return   $hr_val1 =sprintf ("%.2f", $hr_val/12 );
	}else{
		return $hr_val1 = $hr_val;
	}
} 
 
 
function is_holiday($conn, $company_id, $date) {
     $sql = "SELECT * FROM `leave` 
            WHERE company_id='$company_id' 
            AND '$date' BETWEEN s_date AND e_date 
            LIMIT 1";

    $res = mysqli_query($conn, $sql);
    return (mysqli_num_rows($res) > 0);
}

function getMonthlyAbsentCount($emp_id, $month, $year, $joining_date, $resigning_date, $weekoffs_str)
{
    global $conn;
    $company_id = $_SESSION['company_id'];

    $weekoffs = explode(',', $weekoffs_str);

    // Weekdays 1–7
    $weekdays = array_filter($weekoffs, function($w){
        return ($w >= 1 && $w <= 7);
    });

    // Saturday rules
    $include_2_4_sat = in_array('8', $weekoffs);
    $include_1_3_sat = in_array('9', $weekoffs);

    $include_1_sat = in_array('10', $weekoffs);
    $include_2_sat = in_array('11', $weekoffs);
    $include_3_sat = in_array('12', $weekoffs);
    $include_4_sat = in_array('13', $weekoffs);
    $include_5_sat = in_array('14', $weekoffs);

    $month = str_pad($month, 2, '0', STR_PAD_LEFT);

    $start_of_month = new DateTime("$year-$month-01");
    $end_of_month = clone $start_of_month;
    $end_of_month->modify('last day of this month');

    $joining = new DateTime($joining_date);
    $resigning = empty($resigning_date)
        ? clone $end_of_month
        : new DateTime($resigning_date);

    $start = ($joining > $start_of_month) ? $joining : $start_of_month;
    $end   = ($resigning < $end_of_month) ? $resigning : $end_of_month;
    $end->modify('+1 day');

    $daterange = new DatePeriod(
        $start,
        new DateInterval('P1D'),
        $end
    );

    $absent_count = 0;

    foreach ($daterange as $date) {

        $current_date = $date->format('Y-m-d');
        $dayOfWeek = $date->format('N');
        $dayOfMonth = (int)$date->format('j');

        /* --------------------
           CHECK WEEKOFF
        ---------------------*/
        $isWeekoff = false;

        if (in_array($dayOfWeek, $weekdays)) {
            $isWeekoff = true;
        }

        if ($dayOfWeek == 6) {

            $weekNum = ceil($dayOfMonth / 7);

            if (($weekNum == 2 || $weekNum == 4) && $include_2_4_sat) {
                $isWeekoff = true;
            }

            if (($weekNum == 1 || $weekNum == 3) && $include_1_3_sat) {
                $isWeekoff = true;
            }

            if ($weekNum == 1 && $include_1_sat) $isWeekoff = true;
            if ($weekNum == 2 && $include_2_sat) $isWeekoff = true;
            if ($weekNum == 3 && $include_3_sat) $isWeekoff = true;
            if ($weekNum == 4 && $include_4_sat) $isWeekoff = true;
            if ($weekNum == 5 && $include_5_sat) $isWeekoff = true;
        }

        if ($isWeekoff) {
            continue;
        }

        /* --------------------
           HOLIDAY CHECK
        ---------------------*/
        if (is_holiday($conn, $company_id, $current_date)) {
            continue;
        }

        /* --------------------
           ATTENDANCE CHECK
        ---------------------*/
        if (check_attendance_absent($conn, $emp_id, $company_id, $current_date)) {
            continue;
        }

        /* --------------------
           LEAVE CHECK
        ---------------------*/
        if (is_leave_applied($emp_id, $current_date)) {
            continue;
        }

        /* --------------------
           ABSENT
        ---------------------*/
        $absent_count++;
    }

    return $absent_count;
}
function getMonthlyHalfDayCount($emp_id, $month, $year)
{
    global $conn;

    $company_id = $_SESSION['company_id'];

    $month = str_pad($month, 2, '0', STR_PAD_LEFT);

    $start_date = "$year-$month-01";
    $end_date   = date("Y-m-t", strtotime($start_date));

    $sql = mysqli_query($conn,"
        SELECT COUNT(*) AS total
        FROM attendance a
        WHERE a.empid='$emp_id'
        AND a.company_id='$company_id'
        AND a.date BETWEEN '$start_date' AND '$end_date'
        AND a.work_hour >= 4
        AND a.work_hour < 8

        AND NOT EXISTS (
            SELECT 1
            FROM request_leave rl
            WHERE rl.user_id = a.empid
            AND rl.company_id = a.company_id
            AND a.date BETWEEN rl.s_date AND rl.e_date
			AND rl.status  = 'approved'
            AND rl.type = 'HD-CL'
        )
    ");
	

    $row = mysqli_fetch_assoc($sql);

    return (int)$row['total'];
}


function getMonthlyWeekoffCount($emp_id, $month, $year, $joining_date, $resigning_date, $weekoffs_str, $sandwitch_policy) {

    global $conn;
    $company_id = $_SESSION['company_id'];

    if ($sandwitch_policy == '') $sandwitch_policy = 'no';

    $weekoffs = explode(',', $weekoffs_str);

    // Weekdays 1–7
    $weekdays = array_filter($weekoffs, function($w){
        return ($w >= 1 && $w <= 7);
    });

    // Old rules
    $include_2_4_sat = in_array('8', $weekoffs);
    $include_1_3_sat = in_array('9', $weekoffs);

    // New rules
    $include_1_sat = in_array('10', $weekoffs);
    $include_2_sat = in_array('11', $weekoffs);
    $include_3_sat = in_array('12', $weekoffs);
    $include_4_sat = in_array('13', $weekoffs);
    $include_5_sat = in_array('14', $weekoffs);

    $year = (int)$year;
    $month = str_pad($month, 2, '0', STR_PAD_LEFT);

    $start_of_month = new DateTime("$year-$month-01");
    $end_of_month = clone $start_of_month;
    $end_of_month->modify('last day of this month');

    $joining = new DateTime($joining_date);
    $resigning = empty($resigning_date) ? clone $end_of_month : new DateTime($resigning_date);

    $start = ($joining > $start_of_month) ? $joining : $start_of_month;
    $end   = ($resigning < $end_of_month) ? $resigning : $end_of_month;
    $end->modify('+1 day');

    $interval = new DateInterval('P1D');
    $daterange = new DatePeriod($start, $interval, $end);

    $total = 0;

    foreach ($daterange as $date) {

        $dayOfWeek = $date->format('N'); 
        $dayOfMonth = (int)$date->format('j');

        $isWeekoff = false;

        // Normal weekoffs
        if (in_array($dayOfWeek, $weekdays)) {
            $isWeekoff = true;
        }

        // Saturday logic
        if ($dayOfWeek == 6) {
            $weekNum = ceil($dayOfMonth / 7);

            if (($weekNum==2 || $weekNum==4) && $include_2_4_sat) $isWeekoff = true;
            if (($weekNum==1 || $weekNum==3) && $include_1_3_sat) $isWeekoff = true;

            if ($weekNum==1 && $include_1_sat) $isWeekoff = true;
            if ($weekNum==2 && $include_2_sat) $isWeekoff = true;
            if ($weekNum==3 && $include_3_sat) $isWeekoff = true;
            if ($weekNum==4 && $include_4_sat) $isWeekoff = true;
            if ($weekNum==5 && $include_5_sat) $isWeekoff = true;
        }

        if ($isWeekoff) {
			/*
            if (strtolower($sandwitch_policy) === 'yes') {

                // Previous date
                $prev_date = clone $date;
                $prev_date->modify('-1 day');
                $prev = $prev_date->format('Y-m-d');

                // Next date
                $next_date = clone $date;
                $next_date->modify('+1 day');
                $next = $next_date->format('Y-m-d');

                $prev_att = check_attendance($conn, $emp_id, $company_id, $prev);
                $next_att = check_attendance($conn, $emp_id, $company_id, $next);

                // Holiday treated as present
                $prev_holiday = is_holiday($conn, $company_id, $prev);
                $next_holiday = is_holiday($conn, $company_id, $next);

                // FINAL sandwich logic:
                if ((!$prev_att && !$prev_holiday) && (!$next_att && !$next_holiday)) {
                    // both are ABSENT and not holiday → DO NOT COUNT WEEKOFF
                    continue;
                }
            }
			*/
			
			if (strtolower($sandwitch_policy) === 'yes') {

				/*
				 * Agar is weekoff ke immediate (turant) pehle aur
				 * immediate baad wale din dono hi holiday hain
				 * (jaise Sat=Holiday, Sun=Weekoff, Mon=Holiday),
				 * to sandwich policy bilkul apply nahi hogi — walk-
				 * past-holiday wali search bhi nahi chalegi. Is din
				 * ko present/valid maan kar seedha count kar lenge,
				 * koi deduction nahi hoga.
				 */
				$immediate_prev_date = clone $date;
				$immediate_prev_date->modify('-1 day');
				$immediate_prev = $immediate_prev_date->format('Y-m-d');

				$immediate_next_date = clone $date;
				$immediate_next_date->modify('+1 day');
				$immediate_next = $immediate_next_date->format('Y-m-d');

				$immediate_prev_is_holiday = is_holiday($conn, $company_id, $immediate_prev);
				$immediate_next_is_holiday = is_holiday($conn, $company_id, $immediate_next);

				if ($immediate_prev_is_holiday && $immediate_next_is_holiday) {
					// Dono immediate neighbour holiday hain — seedha count
					// karo (present maan lo), sandwich check skip.
					$total++;
					continue;
				}

				/*
				 * Previous side:
				 * Holiday / Weekoff ko skip karke
				 * nearest actual working day find karenge.
				 */
				$prev_date = clone $date;

				while (true) {

					$prev_date->modify('-1 day');

					$prev = $prev_date->format('Y-m-d');

					// Holiday hai to aur peeche jao
					if (is_holiday($conn, $company_id, $prev)) {
						continue;
					}

					$prevDayOfWeek  = (int)$prev_date->format('N');
					$prevDayOfMonth = (int)$prev_date->format('j');

					$prevIsWeekoff = false;

					// Normal weekly off
					if (in_array($prevDayOfWeek, $weekdays)) {
						$prevIsWeekoff = true;
					}

					// Saturday rules
					if ($prevDayOfWeek == 6) {

						$prevWeekNum = ceil($prevDayOfMonth / 7);

						if (($prevWeekNum == 2 || $prevWeekNum == 4) && $include_2_4_sat) {
							$prevIsWeekoff = true;
						}

						if (($prevWeekNum == 1 || $prevWeekNum == 3) && $include_1_3_sat) {
							$prevIsWeekoff = true;
						}

						if ($prevWeekNum == 1 && $include_1_sat) $prevIsWeekoff = true;
						if ($prevWeekNum == 2 && $include_2_sat) $prevIsWeekoff = true;
						if ($prevWeekNum == 3 && $include_3_sat) $prevIsWeekoff = true;
						if ($prevWeekNum == 4 && $include_4_sat) $prevIsWeekoff = true;
						if ($prevWeekNum == 5 && $include_5_sat) $prevIsWeekoff = true;
					}

					// Weekly off hai to aur peeche jao
					if ($prevIsWeekoff) {
						continue;
					}

					break;
				}


				/*
				 * Next side:
				 * Holiday / Weekoff ko skip karke
				 * nearest actual working day find karenge.
				 */
				$next_date = clone $date;

				while (true) {

					$next_date->modify('+1 day');

					$next = $next_date->format('Y-m-d');

					// Holiday hai to aage jao
					if (is_holiday($conn, $company_id, $next)) {
						continue;
					}

					$nextDayOfWeek  = (int)$next_date->format('N');
					$nextDayOfMonth = (int)$next_date->format('j');

					$nextIsWeekoff = false;

					// Normal weekly off
					if (in_array($nextDayOfWeek, $weekdays)) {
						$nextIsWeekoff = true;
					}

					// Saturday rules
					if ($nextDayOfWeek == 6) {

						$nextWeekNum = ceil($nextDayOfMonth / 7);

						if (($nextWeekNum == 2 || $nextWeekNum == 4) && $include_2_4_sat) {
							$nextIsWeekoff = true;
						}

						if (($nextWeekNum == 1 || $nextWeekNum == 3) && $include_1_3_sat) {
							$nextIsWeekoff = true;
						}

						if ($nextWeekNum == 1 && $include_1_sat) $nextIsWeekoff = true;
						if ($nextWeekNum == 2 && $include_2_sat) $nextIsWeekoff = true;
						if ($nextWeekNum == 3 && $include_3_sat) $nextIsWeekoff = true;
						if ($nextWeekNum == 4 && $include_4_sat) $nextIsWeekoff = true;
						if ($nextWeekNum == 5 && $include_5_sat) $nextIsWeekoff = true;
					}

					// Weekly off hai to aage jao
					if ($nextIsWeekoff) {
						continue;
					}

					break;
				}


				// Nearest working days ki attendance check karo
				$prev_att = check_attendance(
					$conn,
					$emp_id,
					$company_id,
					$prev
				);

				$next_att = check_attendance(
					$conn,
					$emp_id,
					$company_id,
					$next
				);

				/*
				 * Dono nearest working days absent/leave hain
				 * to current weekly off sandwich me aa raha hai.
				 */
				if (!$prev_att && !$next_att) {
					continue;
				}
			}

            $total++;
        }
    }

    return $total;
}


function getMonthly_sandwitch_days($emp_id, $month, $year, $joining_date, $resigning_date, $weekoffs_str, $sandwitch_policy) {

    global $conn;
    $company_id = $_SESSION['company_id'];

    if ($sandwitch_policy == '') $sandwitch_policy = 'no';

    $weekoffs = explode(',', $weekoffs_str);

    // Weekdays 1–7
    $weekdays = array_filter($weekoffs, function($w){
        return ($w >= 1 && $w <= 7);
    });

    // Old rules
    $include_2_4_sat = in_array('8', $weekoffs);
    $include_1_3_sat = in_array('9', $weekoffs);

    // New rules
    $include_1_sat = in_array('10', $weekoffs);
    $include_2_sat = in_array('11', $weekoffs);
    $include_3_sat = in_array('12', $weekoffs);
    $include_4_sat = in_array('13', $weekoffs);
    $include_5_sat = in_array('14', $weekoffs);

    $year = (int)$year;
    $month = str_pad($month, 2, '0', STR_PAD_LEFT);

    $start_of_month = new DateTime("$year-$month-01");
    $end_of_month = clone $start_of_month;
    $end_of_month->modify('last day of this month');

    $joining = new DateTime($joining_date);
    $resigning = empty($resigning_date) ? clone $end_of_month : new DateTime($resigning_date);

    $start = ($joining > $start_of_month) ? $joining : $start_of_month;
    $end   = ($resigning < $end_of_month) ? $resigning : $end_of_month;
    $end->modify('+1 day');

    $interval = new DateInterval('P1D');
    $daterange = new DatePeriod($start, $interval, $end);

    $total = 0;

    foreach ($daterange as $date) {

        $dayOfWeek = $date->format('N'); 
        $dayOfMonth = (int)$date->format('j');

        $isWeekoff = false;

        // Normal weekoffs
        if (in_array($dayOfWeek, $weekdays)) {
            $isWeekoff = true;
        }

        // Saturday logic
        if ($dayOfWeek == 6) {
            $weekNum = ceil($dayOfMonth / 7);

            if (($weekNum==2 || $weekNum==4) && $include_2_4_sat) $isWeekoff = true;
            if (($weekNum==1 || $weekNum==3) && $include_1_3_sat) $isWeekoff = true;

            if ($weekNum==1 && $include_1_sat) $isWeekoff = true;
            if ($weekNum==2 && $include_2_sat) $isWeekoff = true;
            if ($weekNum==3 && $include_3_sat) $isWeekoff = true;
            if ($weekNum==4 && $include_4_sat) $isWeekoff = true;
            if ($weekNum==5 && $include_5_sat) $isWeekoff = true;
        }

        if ($isWeekoff) {
			/*
            if (strtolower($sandwitch_policy) === 'yes') {

                // Previous date
                $prev_date = clone $date;
                $prev_date->modify('-1 day');
                $prev = $prev_date->format('Y-m-d');

                // Next date
                $next_date = clone $date;
                $next_date->modify('+1 day');
                $next = $next_date->format('Y-m-d');

                $prev_att = check_attendance($conn, $emp_id, $company_id, $prev);
                $next_att = check_attendance($conn, $emp_id, $company_id, $next);

                // Holiday treated as present
                $prev_holiday = is_holiday($conn, $company_id, $prev);
                $next_holiday = is_holiday($conn, $company_id, $next);
				
				$c_date = $date->format('Y-m-d');
				 
				$is_leave_applied = is_leave_applied($emp_id, $c_date);

                // FINAL sandwich logic:
                if ((!$prev_att && !$prev_holiday) && (!$next_att && !$next_holiday) && !$is_leave_applied) {
                    // both are ABSENT and not holiday → DO NOT COUNT WEEKOFF
                     $total++;
                }
            }*/
			
			if (strtolower($sandwitch_policy) === 'yes') {
 
				/*
				 * Previous side:
				 * Holiday / Weekoff ko skip karke
				 * nearest actual working day find karenge.
				 */
				$prev_date = clone $date;

				while (true) {

					$prev_date->modify('-1 day');

					$prev = $prev_date->format('Y-m-d');

					// Holiday hai to aur peeche jao
					if (is_holiday($conn, $company_id, $prev)) {
						continue;
					}

					$prevDayOfWeek  = (int)$prev_date->format('N');
					$prevDayOfMonth = (int)$prev_date->format('j');

					$prevIsWeekoff = false;

					// Normal weekly off
					if (in_array($prevDayOfWeek, $weekdays)) {
						$prevIsWeekoff = true;
					}

					// Saturday rules
					if ($prevDayOfWeek == 6) {

						$prevWeekNum = ceil($prevDayOfMonth / 7);

						if (($prevWeekNum == 2 || $prevWeekNum == 4) && $include_2_4_sat) {
							$prevIsWeekoff = true;
						}

						if (($prevWeekNum == 1 || $prevWeekNum == 3) && $include_1_3_sat) {
							$prevIsWeekoff = true;
						}

						if ($prevWeekNum == 1 && $include_1_sat) $prevIsWeekoff = true;
						if ($prevWeekNum == 2 && $include_2_sat) $prevIsWeekoff = true;
						if ($prevWeekNum == 3 && $include_3_sat) $prevIsWeekoff = true;
						if ($prevWeekNum == 4 && $include_4_sat) $prevIsWeekoff = true;
						if ($prevWeekNum == 5 && $include_5_sat) $prevIsWeekoff = true;
					}

					// Weekly off hai to aur peeche jao
					if ($prevIsWeekoff) {
						continue;
					}

					break;
				}


				/*
				 * Next side:
				 * Holiday / Weekoff ko skip karke
				 * nearest actual working day find karenge.
				 */
				$next_date = clone $date;

				while (true) {

					$next_date->modify('+1 day');

					$next = $next_date->format('Y-m-d');

					// Holiday hai to aage jao
					if (is_holiday($conn, $company_id, $next)) {
						continue;
					}

					$nextDayOfWeek  = (int)$next_date->format('N');
					$nextDayOfMonth = (int)$next_date->format('j');

					$nextIsWeekoff = false;

					// Normal weekly off
					if (in_array($nextDayOfWeek, $weekdays)) {
						$nextIsWeekoff = true;
					}

					// Saturday rules
					if ($nextDayOfWeek == 6) {

						$nextWeekNum = ceil($nextDayOfMonth / 7);

						if (($nextWeekNum == 2 || $nextWeekNum == 4) && $include_2_4_sat) {
							$nextIsWeekoff = true;
						}

						if (($nextWeekNum == 1 || $nextWeekNum == 3) && $include_1_3_sat) {
							$nextIsWeekoff = true;
						}

						if ($nextWeekNum == 1 && $include_1_sat) $nextIsWeekoff = true;
						if ($nextWeekNum == 2 && $include_2_sat) $nextIsWeekoff = true;
						if ($nextWeekNum == 3 && $include_3_sat) $nextIsWeekoff = true;
						if ($nextWeekNum == 4 && $include_4_sat) $nextIsWeekoff = true;
						if ($nextWeekNum == 5 && $include_5_sat) $nextIsWeekoff = true;
					}

					// Weekly off hai to aage jao
					if ($nextIsWeekoff) {
						continue;
					}

					break;
				}


				// Nearest working days ki attendance check karo
				$prev_att = check_attendance(
					$conn,
					$emp_id,
					$company_id,
					$prev
				);

				$next_att = check_attendance(
					$conn,
					$emp_id,
					$company_id,
					$next
				);

				/*
				 * Dono nearest working days absent/leave hain
				 * to current weekly off sandwich me aa raha hai.
				 */
				if (!$prev_att && !$next_att) {
					continue;
				}
			}

           
        }
    }

    return $total;
}



// function check_attendance($conn, $emp_id, $company_id, $date) {
    // $q = "SELECT Punch_in,Punch_out FROM attendance WHERE empid='$emp_id' AND company_id='$company_id' AND date='$date' LIMIT 1";
    // $res = mysqli_query($conn, $q);
    // return ($res && mysqli_num_rows($res) > 0);
// }

function check_attendance($conn, $emp_id, $company_id, $date) {

    $q = "SELECT Punch_in, Punch_out 
          FROM attendance 
          WHERE empid='$emp_id' 
            AND company_id='$company_id' 
            AND date='$date' 
          LIMIT 1";

    $res = mysqli_query($conn, $q);

    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);

        // If any punch missing → absent
        if (empty($row['Punch_in']) || empty($row['Punch_out'])) {
            return false;
        }

        // Calculate worked hours
        $in_time  = strtotime($row['Punch_in']);
        $out_time = strtotime($row['Punch_out']);

        if ($out_time <= $in_time) {
            return false;
        }

        $worked_hours = ($out_time - $in_time) / 3600;

        // Attendance valid only if worked more than 4 hours
        return ($worked_hours >= 4);
    }

    return false;
}
 
 
 
 
 function check_attendance_absent($conn, $emp_id, $company_id, $date)
{
    $q = "SELECT id
          FROM attendance
          WHERE empid='$emp_id'
          AND company_id='$company_id'
          AND date='$date'
          LIMIT 1";

    $res = mysqli_query($conn, $q);

    return ($res && mysqli_num_rows($res) > 0);
}
 

function get_attendance($emp_code, $month_start_date, $month_end_date, $late_early_deduction, $Punch_limit, $late_early_count, $attendance_mode, $Punch_in, $Punch_out, $inc_late, $inc_extra, $overtime_appl) {
	if($late_early_deduction == ''){
		$late_early_deduction = 'no';
	}
    global $conn;
    $company_id = $_SESSION['company_id'];

    // Standard company timing
    $office_start = $Punch_in;
    $office_end   = $Punch_out;
    $min_working_hours = round((strtotime($office_end) - strtotime($office_start)) / 3600, 2); // company total hours


	$deduction_days = 0;
    $present_days = 0;
    $half_days = 0;
    $absent_days = 0;
    $late_count = 0;
    $early_count = 0;
    $short_hours = 0;
    $total_punching_days = 0;
    $total_overtime = 0; // total overtime hours for the month
    $total_worked_hours = 0;

    // Get attendance records for the month
    $attendance_q = "
        SELECT date, punch_in, punch_out,work_minute
        FROM attendance 
        WHERE empid='$emp_code' 
          AND company_id='$company_id' 
          AND date BETWEEN '$month_start_date' AND '$month_end_date'
        ORDER BY date ASC
    ";
    $attendance_res = mysqli_query($conn, $attendance_q);
 
    while ($row = mysqli_fetch_assoc($attendance_res)) {
        $in_time = $row['punch_in'];
        $out_time = $row['punch_out'];
		// echo $in_time;
		// echo "<br>";
		// echo $out_time;
		// echo "<br>";
		// echo $row['date'];
        // Skip if no punches
        if (empty($in_time) || empty($out_time)) {
            $absent_days++;
            continue;
        }

        // Convert times to timestamps
        $office_start_ts = strtotime($office_start);
        $office_end_ts   = strtotime($office_end);
        $in_ts  = strtotime($in_time);
        $out_ts = strtotime($out_time);

        // Calculate working hours for the day
        //$worked_hours = round(($out_ts - $in_ts) / 3600, 2);
		
		
		$worked_hours = round($row['work_minute'] / 60, 2);

        // ------------------------------
        // MODE 1: By Punch Time
        // ------------------------------
        if ($attendance_mode == 'punch_time') {
            if ($in_ts > ($office_start_ts + ($Punch_limit * 60))) {
                $late_count++;
            }
            if ($out_ts < ($office_end_ts - ($Punch_limit * 60))) {
                $early_count++;
            }

            if ($worked_hours < ($min_working_hours / 2)) {
                $absent_days++;
            } elseif ($worked_hours < $min_working_hours) {
                $half_days++;
            } else {
                $present_days++;
            }

        // ------------------------------
        // MODE 2: By Working Hours 
        // ------------------------------
        } elseif ($attendance_mode == 'working_hours') {
            if ($worked_hours < ($min_working_hours / 2)) {
                $absent_days++;
            } elseif ($worked_hours < $min_working_hours) {
                $half_days++;
            } else {
                $present_days++;
            }
        }elseif ($attendance_mode == 'monthly_hours') {
			$min_c_working_hours = 8; 
			// Daily rule based on worked hours
			if ($worked_hours >= $min_c_working_hours) {
				$present_days++;
			} elseif ($worked_hours >= ($min_c_working_hours / 2)) {
				$half_days++;
			} else {
				$absent_days++;
			}
			
			if ($worked_hours >= ($min_c_working_hours / 2) && $worked_hours < $min_c_working_hours) {
				$total_punching_days += 0.5;
			}elseif ($worked_hours >= $min_c_working_hours) {
				$total_punching_days += 1;
			}else{
			}
			
			// Keep total hours if you still need it
			$total_worked_hours += $worked_hours;
			$half_company_seconds = ($min_c_working_hours / 2) * 3600;
			$half_day_start_ts    = $office_start_ts + $half_company_seconds;
			
			$is_first_half_day = ($worked_hours >= 4 && $worked_hours < 8 );
			
			 // if ($in_ts > ($office_start_ts + ($Punch_limit * 60))) { 
                // $late_count++;
            // }
			
			if ($is_first_half_day) {
      
				// First half day → allowed in-time = office start + half working hours
				$half_day_in_time = $office_start_ts + (($min_c_working_hours / 2) * 3600)+ ($Punch_limit * 60);
				// echo 'www'.$half_day_in_time;
				if ($in_ts > $half_day_in_time) {
					$late_count++;
				}

			} else {


				// Full day → allowed in-time = office start + punch limit
				$normal_in_time = $office_start_ts + ($Punch_limit * 60);

				if ($in_ts > $normal_in_time) {
					$late_count++;
				}
			}

			
		}else {

        // ------------------------------
        // MODE 3: Auto Smart
        // ------------------------------
            if ($in_ts > ($office_start_ts + ($Punch_limit * 60)) && $worked_hours < $min_working_hours) {
                $half_days++;
            } elseif ($worked_hours < ($min_working_hours / 2)) {
                $absent_days++;
            } else {
                $present_days++;
            }
        }

        // ------------------------------
        // OVERTIME CALCULATION
        // ------------------------------
        if (strtolower($overtime_appl) != '' && $inc_extra == 1) {
            // Calculate overtime in seconds (total worked - company work duration)
            $company_work_seconds = $office_end_ts - $office_start_ts;
          //  $worked_seconds = $out_ts - $in_ts;
		  
           $worked_seconds = $row['work_minute'] * 60;
            $extra_seconds = $worked_seconds - $company_work_seconds;

            // Apply only if worked more than office hours and exceeds threshold minutes
            if ($extra_seconds > 0) {
                $overtime_threshold = (int)$overtime_appl * 60; // convert minutes to seconds
                if ($extra_seconds >= $overtime_threshold) {
                    $overtime_hours = round($extra_seconds / 3600, 2);
                    $total_overtime += $overtime_hours;
                }
            }
			
        }
		 
		
    }
	/* 
	// ------------------------------
		// MODE 4: Monthly Accumulation
		// ------------------------------
		if ($attendance_mode == 'monthly_hours') {

			// Total required hours for full present days
			$required_hours = $min_working_hours * date("d", strtotime($month_end_date));

			// Compare monthly worked hours vs required hours
			if ($total_worked_hours >= $required_hours) {
				// Full present
				$present_days = date("d", strtotime($month_end_date));
				$half_days = 0;
				$absent_days = 0;
			} else { 
				// Less hours → calculate equivalent present days
				$present_decimal = $total_worked_hours / $min_working_hours;

				$present_days = floor($present_decimal);
				$remaining_hours = $total_worked_hours - ($present_days * $min_working_hours);

				if ($remaining_hours >= ($min_working_hours / 2)) {
					$half_days = 1;
				} else {
					$half_days = 0;
				}

				$absent_days = date("d", strtotime($month_end_date)) - ($present_days + $half_days);
			}

			// Return summary immediately for this mode
			return [
				'present_days'       => $present_days,
				'half_days'          => $half_days,
				'absent_days'        => $absent_days,
				'late_count'         => $late_count,
				'early_count'        => $early_count,
				'deduction_days'     => 0,
				'total_overtime'     => $total_overtime,
				'total_payable_days' => $present_days + ($half_days * 0.5)
			];
		}
		*/

    // Apply late/early deduction if enabled
   
    $late_early_count = (int)$late_early_count;
    if (strtolower($late_early_deduction) == 'yes' && $inc_late == 0) {
        $total_late_early = $late_count + $early_count; 
        if ($late_early_count > 0) {
            $deduction_days = floor($total_late_early / $late_early_count) * 0.5;
        }
    }
	
	
	if ($attendance_mode == 'monthly_hours') {
		$m_attendance = $present_days + ($half_days*0.5);
		// $total_worked_hours = 0;
		$company_working_hours = $m_attendance*$min_working_hours;
		$short_hours =  $company_working_hours - $total_worked_hours ;
		if($short_hours > 0){
			$short_hours = $short_hours;
		}
		
		// Derived attendance from hours
		$calculatedAttendance = $total_worked_hours / 9;

		// HARD CAP by punching days
		
		$finalAttendance = min($calculatedAttendance, $total_punching_days);
		$present_days = round($finalAttendance,2);
		$half_days	= 0;
		
	}

    // Final Summary
    return [
        'present_days'       => $present_days,
        'total_punching_days'=> $total_punching_days,
        'half_days'          => $half_days,
        'absent_days'        => $absent_days,
        'late_count'         => $late_count,
        'early_count'        => $early_count,
        'deduction_days'     => $deduction_days,
        'short_hours'     	 => $short_hours,
        'total_overtime'     => $total_overtime, // total OT in hours
        'total_payable_days' => $present_days + ($half_days * 0.5) - $deduction_days
    ]; 
}
 
 

 


function find_sun($years, $conn){    
	  
		$month = date('m', strtotime($years));
		$year = date('Y', strtotime($years));

		$weekly_off = "";
		$qrytrans="select weekly_off from public_settings where company='".$_SESSION['company']."'";
		$rstrans = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
		while ($rowtrans = mysqli_fetch_array($rstrans)){ 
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

function get_paid_leaves($conn,$eid,$year,$month,$cl_limit){
	

	global $conn;
	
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

	
	
	$company = $_SESSION['company'];

		// Get public settings once
		$qrytrans = "SELECT leave_app FROM public_settings WHERE company='$company' LIMIT 1";
		$settings = mysqli_fetch_assoc(mysqli_query($conn, $qrytrans));

		$leave_app = $settings['leave_app'];
		
		
	
	$qrytra1="select * from employee where eid='".$eid."' and company='".$_SESSION['company']."' ORDER BY sno DESC";
	$rstr1 = mysqli_query($conn,$qrytra1) or die (mysqli_error($conn));
	$rst1 = mysqli_fetch_assoc($rstr1);


$firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
$lastDayPrevMonth = date($year.'-'.$month.'-31');


$opening_cl = $opening_pl = $opening_sl = $opening_lwp = $opening_pal = $opening_mal = 0; 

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
$stat_date_year = date("$yrs-01-01");
$last_date_prv_month = date("Y-m-d", strtotime("last day of $yrs-$mnts"));

$curr_month_one = date("$yrs-$curr_mnts-01");
$curr_month_last = date("Y-m-d", strtotime("last day of $yrs-$curr_mnts"));
$prev_yrs_frst = date("$prev_yrs-01-01");
$prev_yrs_last = date("$prev_yrs-12-31");

// Last Year pl get
$qrytran_2="select pl_cr, pl_dr from `leave_details` where `company_id` = '".$_SESSION['company_id']."' AND emp_id ='".$rst1['sno']."' and (leave_months >= '$prev_yrs_frst' AND leave_months <= '$prev_yrs_last'  )";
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
/*
// Last Month Credit - debit
 $qrytran_2="select * from `leave_details` where `company_id` = '".$_SESSION['company_id']."' AND emp_id ='".$rst1['sno']."' and (leave_months >= '$stat_date_year' AND leave_months <= '$last_date_prv_month')";
 // $qrytran_2="select * from `leave_details` where `company_id` = '0' AND emp_id ='".$rst1['sno']."' and (leave_months >= '$stat_date_year' AND leave_months <= '$last_date_prv_month')";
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
*/
// Current month leave 
$cl1 = $pl1 = $sl1 = $lwp1 = $pal1 = $mal1 = "0";
$cl_dr1 = $pl_dr1 = $sl_dr1 = $lwp_dr1 = $pal_dr1 = $mal_dr1 = "0";
   $qrytran_21="select * from `leave_details` where 1 AND `company_id` = '".$_SESSION['company_id']."' AND emp_id ='".$rst1['sno']."' and (leave_months >= '$curr_month_one' AND leave_months <= '$curr_month_last' ) ";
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

$emp_id = $rst1['sno'];
$qrytran_2 = "
SELECT 
    DATE_FORMAT(leave_months,'%Y-%m') as leave_month,

    SUM(cl_cr) as cl_cr,
    SUM(cl_dr) as cl_dr,

    SUM(pl_cr) as pl_cr,
    SUM(pl_dr) as pl_dr,
    
    SUM(sl_cr) as sl_cr,
    SUM(sl_dr) as sl_dr,
    
    SUM(lwp_cr) as lwp_cr,
    SUM(lwp_dr) as lwp_dr,
    
    SUM(pal_cr) as pal_cr,
    SUM(pal_dr) as pal_dr,
    
    SUM(mal_cr) as mal_cr,
    SUM(mal_dr) as mal_dr

FROM leave_details

WHERE company_id = '".$_SESSION['company_id']."'
AND emp_id = '$emp_id'
AND leave_months >= '$stat_date_year'
AND leave_months <= '$last_date_prv_month'

GROUP BY DATE_FORMAT(leave_months,'%Y-%m')
ORDER BY leave_month ASC
";

$rstran_s2 = $conn->query($qrytran_2);

/* Opening balances */
$cl  = 0;
$pl  = 0;
$sl  = 0;
$lwp = 0;
$pal = 0;
$mal = 0;

while ($row2 = $rstran_s2->fetch_assoc()) { 

    // Monthly balance calculation
    $cl  = $cl + $row2['cl_cr']  - $row2['cl_dr'];
    $pl  = $pl + $row2['pl_cr']  - $row2['pl_dr'];
    $sl  = $sl + $row2['sl_cr']  - $row2['sl_dr'];
    $lwp = $lwp + $row2['lwp_cr'] - $row2['lwp_dr'];
    $pal = $pal + $row2['pal_cr'] - $row2['pal_dr'];
    $mal = $mal + $row2['mal_cr'] - $row2['mal_dr'];

    /*
      If balance becomes negative,
      deduct from salary and reset to 0
    */
    if($cl < 0){
        $cl = 0;
    }

    if($pl < 0){
        $pl = 0;
    }

    if($sl < 0){
        $sl = 0;
    }

    if($lwp < 0){
        $lwp = 0;
    }

    if($pal < 0){
        $pal = 0;
    }

    if($mal < 0){
        $mal = 0;
    }
}


// ===== Opening Balance ======
// $cl_cr_dr = ($cl - $cl_dr);
$cl_cr_dr = $cl ;

if($cl_cr_dr <= 0){
    $cl_cr_dr = 0;
} else {
    $cl_cr_dr = $cl_cr_dr;
}
 $cl1 ; $opening_cl = ($cl_cr_dr + $cl1);
//==
$pl_cr_dr = ($pl - $pl_dr);
if($pl_cr_dr <= 0){
    $pl_cr_dr = 0;
} else {
    $pl_cr_dr = $pl_cr_dr;
}
$opening_pl = ($pl_cr_dr + $pl1 + $nxt_year_fwd);
//==
$sl_cr_dr = $sl ;
if($sl_cr_dr <= 0){
    $sl_cr_dr = 0;
} else {
    $sl_cr_dr = $sl_cr_dr;
}
$opening_sl = ($sl_cr_dr + $sl1);
//==
$lwp_cr_dr = $lwp ;
if($lwp_cr_dr <= 0){
    $lwp_cr_dr = 0;
} else {
    $lwp_cr_dr = $lwp_cr_dr;
}
$opening_lwp = ($lwp_cr_dr + $lwp1);
//==
$pal_cr_dr = $pal ;
if($pal_cr_dr <= 0){
    $pal_cr_dr = 0;
} else {
    $pal_cr_dr = $pal_cr_dr;
}
$opening_pal = ($pal_cr_dr + $pal1);
//==
$mal_cr_dr = $mal ;
if($mal_cr_dr <= 0){
    $mal_cr_dr = 0;
} else {
    $mal_cr_dr = $mal_cr_dr;
}
$opening_mal = ($mal_cr_dr + $mal1);
// ====== Opening Balance #End ==

//==== 
$cl_dr = $pl_dr = $sl_dr = $lwp_dr = $pal_dr = $mal_dr = 0;
 $comp_att="select cl_dr, pl_dr, sl_dr, lwp_dr, pal_dr, mal_dr FROM `leave_details` where emp_id = '".$rst1['sno']."' AND lwp_cr != '1' AND company_id='".$_SESSION['company_id']."' and (`leave_months` >= '".$firstDayPrevMonth."' AND `leave_months` <= '".$lastDayPrevMonth."') ";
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

if($rst1['p_type'] == 'Contract'){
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
} else if($rst1['p_type'] == 'Trainee'){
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
return $total_paid_leave_in_month;
 // echo $total_paid_leave_in_month; 
//=======================================Paid Days===============================================//
} 
 
function getPaidLeaves($conn, $employeeId, $year, $month) {
    // Get company and company_id from session
    $companyId = $_SESSION['company_id'];
    $company = $_SESSION['company'];

    // Get leave policy (leave_app) from settings
    $settingsQuery = "SELECT leave_app FROM public_settings WHERE company = ? LIMIT 1";
    $stmt = $conn->prepare($settingsQuery);
    $stmt->bind_param("s", $company);
    $stmt->execute();
    $settings = $stmt->get_result()->fetch_assoc();
    $leaveApp = $settings['leave_app'];

    // Get employee details
    $empQuery = "SELECT * FROM employee WHERE eid = ? AND company = ? LIMIT 1";
    $stmt = $conn->prepare($empQuery);
    $stmt->bind_param("ss", $employeeId, $company);
    $stmt->execute();
    $employee = $stmt->get_result()->fetch_assoc();

    // Date ranges for current and previous months
    $firstDayPrevMonth = date("Y-m-01", strtotime("$year-$month -1 month"));
    $lastDayPrevMonth = date("Y-m-t", strtotime("$year-$month -1 month"));

    $firstDayCurrMonth = date("Y-m-01", strtotime("$year-$month-01"));
    $lastDayCurrMonth = date("Y-m-t", strtotime("$year-$month-01"));

    // Fetch leave credits and debits
    $leaveQuery = "SELECT cl_cr, cl_dr, pl_cr, pl_dr, sl_cr, sl_dr, lwp_cr, lwp_dr, pal_cr, pal_dr, mal_cr, mal_dr
                   FROM leave_details
                   WHERE emp_id = ? AND company_id = ? 
                   AND leave_months BETWEEN ? AND ?";
    $stmt = $conn->prepare($leaveQuery);
    $stmt->bind_param("iiss", $employee['sno'], $companyId, $firstDayPrevMonth, $lastDayCurrMonth);
    $stmt->execute();
	print_r($stmt);
    $results = $stmt->get_result();

    // Initialize totals
    $leaves = [
        'CL' => 0, 'PL' => 0, 'SL' => 0, 'LWP' => 0, 'PAL' => 0, 'MAL' => 0
    ];
    $leavesDr = [
        'CL' => 0, 'PL' => 0, 'SL' => 0, 'LWP' => 0, 'PAL' => 0, 'MAL' => 0
    ];

    while ($row = $results->fetch_assoc()) {
        $leaves['CL'] += $row['cl_cr'];
        $leaves['PL'] += $row['pl_cr'];
        $leaves['SL'] += $row['sl_cr'];
        $leaves['LWP'] += $row['lwp_cr'];
        $leaves['PAL'] += $row['pal_cr'];
        $leaves['MAL'] += $row['mal_cr'];

        $leavesDr['CL'] += $row['cl_dr'];
        $leavesDr['PL'] += $row['pl_dr'];
        $leavesDr['SL'] += $row['sl_dr'];
        $leavesDr['LWP'] += $row['lwp_dr'];
        $leavesDr['PAL'] += $row['pal_dr'];
        $leavesDr['MAL'] += $row['mal_dr'];
    }

    // Calculate available paid leaves
    $paidLeaves = 0;
    foreach ($leaves as $type => $cr) {
        $available = $cr - $leavesDr[$type];
        if ($available < 0) $available = 0;
        $paidLeaves += $available;
    }

    return $paidLeaves;
}



function getMonthlyHolidayCount($month, $year, $joining_date, $resigning_date) {
    global $conn;
    $company_id = $_SESSION['company_id'];

    // Month start and end
    $month_start = date('Y-m-01', strtotime("$year-$month-01"));
    $month_end   = date('Y-m-t', strtotime("$year-$month-01"));

    // Adjust by joining/resigning
    if (!empty($joining_date) && $joining_date > $month_start) {
        $month_start = $joining_date;
    }
    if (!empty($resigning_date) && $resigning_date < $month_end) {
        $month_end = $resigning_date;
    }

    // Query holidays in range
    $holiday_q = "
        SELECT s_date, e_date, week_off_day, public_holiday
        FROM `leave` 
        WHERE company_id = '$company_id'
          AND (
                (s_date BETWEEN '$month_start' AND '$month_end')
                OR (e_date BETWEEN '$month_start' AND '$month_end')
                OR ('$month_start' BETWEEN s_date AND e_date)
            )
    ";

    $res = mysqli_query($conn, $holiday_q);
    $total_holidays = 0;

    while ($row = mysqli_fetch_assoc($res)) {
        // --- CASE 1: Range holidays (e.g., Diwali vacation)
        $start = !empty($row['s_date']) ? $row['s_date'] : $month_start;
        $end   = !empty($row['e_date']) ? $row['e_date'] : $month_end;

        // Clip within month limits
        if ($start < $month_start) $start = $month_start;
        if ($end > $month_end) $end = $month_end;

        // Count date difference
        $diff_days = (strtotime($end) - strtotime($start)) / 86400 + 1;
        $total_holidays += $diff_days;
    }

   $public_q = "SELECT public_holiday FROM `leave` WHERE company_id='$company_id'";
	$res_pub = mysqli_query($conn, $public_q);

	if (!$res_pub) {
		die("SQL ERROR: " . mysqli_error($conn));
	}

	while ($r = mysqli_fetch_assoc($res_pub)) {
		if (!empty($r['public_holiday'])) {
			$public_days = explode(',', $r['public_holiday']);
			foreach ($public_days as $pd) {
				$pd = trim($pd);
				if ($pd >= $month_start && $pd <= $month_end) {
					$total_holidays++;
				}
			}
		}
	}
 

    return $total_holidays;
}



function get_holiday($conn,$company_id,$month){
	$no_of_days=0;
	$work_min=0;
	$aaa="(s_date like '%" . $month . "%' or e_date like '%" . $month . "%' )";
	$qrytrans="select * from `leave` where company_id='".$company_id."' and $aaa order by id DESC";              
	$rstr = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
	while($rowtrans = mysqli_fetch_assoc($rstr)){
		$startdate=strtotime($rowtrans['s_date']);
		$enddate=strtotime($rowtrans['e_date']);
		$no_of_days+=($enddate-$startdate)/(60*60*24)+1; 
	} 
	return $no_of_days;
} 
	
  function total_weekly_off($month,$year,$day){
    $sundays=0;
    $total_days=cal_days_in_month(CAL_GREGORIAN, $month, $year);
    for($i=1;$i<=$total_days;$i++)
    if(date('N',strtotime($year.'-'.$month.'-'.$i))==$day)
    $sundays++;
    return $sundays;
  }

	function get_working_hr1($conn, $emp_id, $years) {
		$paid_days = 0;
		$month = date('m', strtotime($years));
		$year = date('Y', strtotime($years));
		$company_id = $_SESSION['company_id'];
		$company = $_SESSION['company'];

		// Get public settings once
		$qrytrans = "SELECT weekly_off, Punch_in, Punch_out, Punch_limit, late_early_count, late_early_amt, late_early_amt1,overtime_appl FROM public_settings WHERE company='$company' LIMIT 1";
		$settings = mysqli_fetch_assoc(mysqli_query($conn, $qrytrans));

		$weekly_off = explode(",", $settings['weekly_off']);
		$basic_in_time = $settings['Punch_in'];
		$basic_out_time = $settings['Punch_out'];
		$basic_late_inc = $settings['Punch_limit'];
		$late_early_count = $settings['late_early_count'];
		$late_early_amt = $settings['late_early_amt'];
		$late_early_amt1 = $settings['late_early_amt1'];
		$overtime_appl = $settings['overtime_appl'];

		$to_time1 = strtotime($basic_in_time);
		$from_time1 = strtotime($basic_out_time);
		$per_day_working = round(abs($to_time1 - $from_time1) / 60, 2);
		$per_day_hr_working = round($per_day_working / 60, 2);

		$dayStartTime1 = date('H:i:s', strtotime("-{$basic_late_inc} minutes", $to_time1));
		$dayEndTime1 = date('H:i:s', strtotime("+{$basic_late_inc} minutes", $from_time1));

		$dayStartTime = date('H:i:s', strtotime("+{$basic_late_inc} minutes", $to_time1));
		$dayEndTime = date('H:i:s', strtotime("-{$basic_late_inc} minutes", $from_time1));

		$firstDay = date("$year-$month-01", strtotime("first day of $month"));
		$lastDay = date("Y-m-d", strtotime("last day of $year-$month"));

		$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

		// Attendance
		$attendance_q = "SELECT COUNT(*) as cnt FROM attendance WHERE empid='$emp_id' AND company_id='$company_id' AND date BETWEEN '$firstDay' AND '$lastDay'";
		$attendance = mysqli_fetch_assoc(mysqli_query($conn, $attendance_q))['cnt'];


		// Late Count for Half Days
		$late_q = "SELECT COUNT(*) as cnt FROM attendance WHERE empid='$emp_id' AND company_id='$company_id' AND date BETWEEN '$firstDay' AND '$lastDay' AND Punch_in > '$dayStartTime'";
		$lateCount = mysqli_fetch_assoc(mysqli_query($conn, $late_q))['cnt'];

		$halfDays = ($late_early_count && $lateCount > 0) ? floor($lateCount / $late_early_count) * 0.5 : 0;

		$extraMin = 0;
		$lateMin = 0;

		for ($i = 0; $i < $daysInMonth; $i++) {
			$new_date = date('Y-m-d', strtotime("+$i day", strtotime($firstDay)));

			$att_extra_q = "SELECT Punch_in, Punch_out FROM attendance 
							WHERE empid='$emp_id' AND company_id='$company_id' 
							AND date='$new_date' LIMIT 1"; 
			$att = mysqli_fetch_assoc(mysqli_query($conn, $att_extra_q));

			if ($att) {
				$dailyExtraMin = 0;
				$dailyLateMin = 0;

				// Early Punch In
				if ($att['Punch_in'] < $dayStartTime1) {
					$earlyInMin = abs(strtotime($basic_in_time) - strtotime($att['Punch_in'])) / 60;
					$dailyExtraMin += $earlyInMin;
				}

				// Late Punch Out
				if ($att['Punch_out'] > $dayEndTime1) {
					$lateOutMin = abs(strtotime($att['Punch_out']) - strtotime($basic_out_time)) / 60;
					$dailyExtraMin += $lateOutMin;
				}
				
				

				// Apply only if extra time exceeds 60 mins
				if ($dailyExtraMin >= $overtime_appl) {
					$extraMin += $dailyExtraMin;
					// echo $new_date.' = ';
					// echo $dailyExtraMin.' > '.$overtime_appl;   
					// echo "<br>";
				}
				
				

				// Late Punch In
				if ($att['Punch_in'] > $dayStartTime) {
					$lateInMin = abs(strtotime($att['Punch_in']) - strtotime($basic_in_time)) / 60;
					$dailyLateMin += $lateInMin;
				}

				// Early Punch Out
				if ($att['Punch_out'] < $dayEndTime) {
					$earlyOutMin = abs(strtotime($basic_out_time) - strtotime($att['Punch_out'])) / 60;
					$dailyLateMin += $earlyOutMin;
				}

				// Always count late time (no 60-minute threshold)
				$lateMin += $dailyLateMin;
			}
		}


		$extraMin = $extraMin * $late_early_amt1;
		$lateMin = $lateMin * $late_early_amt;
		if($per_day_working != 0){
		$extraMinDay = $extraMin / $per_day_working;
		$lateMinDay = $lateMin / $per_day_working;
		}else{
			$extraMinDay = $extraMin;
			$lateMinDay = $lateMin;
		}
		

		$working_dayss = ($attendance + $paid_days + $extraMinDay) - ($halfDays + $lateMinDay);

		return round($working_dayss * $per_day_hr_working, 2);
	} 

function is_leave_applied($emp_id, $date)
{
    global $conn;

    $qry = "
        SELECT id
        FROM request_leave
        WHERE user_id = '".$emp_id."'
        AND company_id = '".$_SESSION['company_id']."'
        AND '".$date."' BETWEEN s_date AND e_date
        LIMIT 1
    ";

    $res = mysqli_query($conn, $qry);

    return mysqli_num_rows($res) > 0;
}



function get_leave($emp_id,$sDate,$eDate){
	global $conn;
	$to_no=0; 
	$aaaaaa="((s_date between '" . $sDate . "' and '" . $eDate . "' ) or (s_date between '" . $sDate . "' and '" . $eDate . "' ))";
	$qrytrans="select * from `request_leave` where user_id='".$emp_id."' and type='LWP' and company_id = '".$_SESSION['company_id']."' and  ".$aaaaaa." order by id desc";              
	$rstr = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
	while($rowtrans = mysqli_fetch_assoc($rstr)){
		$startdate=strtotime($rowtrans['s_date']);
		$enddate=strtotime($rowtrans['e_date']);
		$no_of_days=($enddate-$startdate)/(60*60*24)+1;
		$to_no +=$no_of_days;
	}
	return $to_no;
}
		  
		  
function get_holiday_before_join($company_id,$month,$conn,$day){
    $no_of_days=0;
    $work_min=0;
    $aaa="(s_date >= '" . $month . "' AND e_date <= '" . $day . "' )";
    $qrytrans="select * from `leave` where company_id='".$company_id."' and $aaa order by id DESC";        
    $rstr = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
    while($rowtrans = mysqli_fetch_assoc($rstr))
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





    function pf_employee_amount($emp_sno, $date, $gross_salary){
		global $conn;
		global $conn;
        // == Public Setting -- 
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
            $esi_setting = $rowtrans['esi_setting'];
            $esi = $rowtrans['esi'];
            $esi_per = $rowtrans['esi_per'];
            $grs_lmt_emplr_esi = $rowtrans['grs_lmt_emplr_esi'];
            $emplr_esi_per = $rowtrans['emplr_esi_per'];
            $emp_welf_amt = $rowtrans['emp_welf_amt'];
            $emplr_welf_amt = $rowtrans['emplr_welf_amt'];
        }
       
        $qrytrans="select pf_emp_cal, gross_sal_cal from salary_settings where company_id='".$_SESSION['company_id']."'";	
        $rstrans = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
        while ($rowtrans = mysqli_fetch_array($rstrans)){ 
            $pf_emp_cal = $rowtrans['pf_emp_cal'];
            $gross_sal_cal=$rowtrans['gross_sal_cal'];
        }

        $gross_sal_cal = explode(",",$gross_sal_cal);
        $pf_emp_cal = explode(",", $pf_emp_cal);
       

        $month = date('m', strtotime($date));
        $year = date('Y', strtotime($date));
        $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
        $lastDayPrevMonth = date($year.'-'.$month.'-31');
      
        $qrytrans="select emp_tBouns, emp_tVehicle_maintenance1, emp_tVehicle_maintenance2, emp_tVehicle_maintenance, emp_tCompensatory, mobile_allownce, sno, hra, ta, ea, tds,b_salary as basic from employee where company = '".$_SESSION['company']."' AND sno = '".$emp_sno."'";

        $result1=  mysqli_query($conn, $qrytrans);
        while ($rowtrans = mysqli_fetch_array($result1)){
             

            //PF Employee --
            if(!empty($pf_emp_cal)){
                $pf_empVal = "0";
                foreach($pf_emp_cal as $gCal){
                    if($gCal == '1'){
                        $pf_empVal += $rowtrans['basic'];
                    }
                    if($gCal == '2'){
                        $pf_empVal += $rowtrans['hra'];
                    }
                    if($gCal == '3'){
                        $pf_empVal += $rowtrans['ta'];
                    }
                    if($gCal == '4'){
                        $pf_empVal += $rowtrans['ea'];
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
                    if($gCal == '13'){
                        $pf_empVal += $rowtrans['mobile_allownce'];
                    }
                    if($gCal == '15'){
                        $pf_empVal -= $rowtrans['tds'];
                    }
                }
                $tot_pf_employee = ($gross_salary - $pf_empVal);
            } else {
                $tot_pf_employee = $gross_salary;
            }
			// echo  $gross_salary.'asssss';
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

        }
        return $pf_employee;
      }


      function esi_employee_amount($emp_sno,$date,$gross_salary){
		  global $conn;
		  global $conn;

        // == Public Setting -- 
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

            $emp_welf_amt = $rowtrans['emp_welf_amt'];
            $emplr_welf_amt = $rowtrans['emplr_welf_amt'];
        }


		$qrytrans="select esi_emp_cal, gross_sal_cal from salary_settings where company_id='".$_SESSION['company_id']."'";	
        $rstrans = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
        while ($rowtrans = mysqli_fetch_array($rstrans)){ 
            $esi_emp_cal = $rowtrans['esi_emp_cal'];
            $gross_sal_cal=$rowtrans['gross_sal_cal'];
        }

        $gross_sal_cal = explode(",",$gross_sal_cal);
        $esi_emp_cal = explode(",", $esi_emp_cal);
       
          
        $month = date('m', strtotime($date));
        $year = date('Y', strtotime($date));
        $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
        $lastDayPrevMonth = date($year.'-'.$month.'-31');
		
        $qrytrans="select emp_tBouns, emp_tVehicle_maintenance1, emp_tVehicle_maintenance2, emp_tVehicle_maintenance, emp_tCompensatory, mobile_allownce, sno,b_salary as basic,ta, ea, tds from employee WHERE company = '".$_SESSION['company']."' AND sno = '".$emp_sno."' ";
        $result1 = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));

        while ($rowtrans = mysqli_fetch_array($result1)){
            
            //ESI Employee
            if(!empty($esi_emp_cal)){
                $esi_empVal = "0";
                foreach($esi_emp_cal as $gCal){
                if($gCal == '1'){
                    $esi_empVal += $rowtrans['basic'];
                }
                if($gCal == '2'){
                    $esi_empVal += $rowtrans['hra'];
                }
                if($gCal == '3'){
                    $esi_empVal += $rowtrans['ta'];
                }
                if($gCal == '4'){
                    $esi_empVal += $rowtrans['ea'];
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
                // if($gCal == '11'){
                    // $esi_empVal += $rowtrans['pss'];
                // }
                if($gCal == '12'){
                    $esi_empVal += $rowtrans['arrears'];
                }
                if($gCal == '13'){
                    $esi_empVal += $rowtrans['mobile_allownce'];
                }
                // if($gCal == '14'){
                    // $esi_empVal -= $rowtrans['other'];
                // }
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

        }
        return $esi_employee;
      }

      function pf_employer_amount($emp_sno,$date,$gross_salary){
		global $conn;
		global $conn;
        // == Public Setting -- 
        $qrytrans="select * from public_settings where company='".$_SESSION['company']."'";  //	
        $rstrans = mysqli_query($conn, $qrytrans) or die (mysqli_error($conn));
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

            $emp_welf_amt = $rowtrans['emp_welf_amt'];
            $emplr_welf_amt = $rowtrans['emplr_welf_amt'];
        }

        
        $qrytrans="select pf_empyr_cal from salary_settings where company_id='".$_SESSION['company_id']."'";	
        $rstrans = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
        while ($rowtrans = mysqli_fetch_array($rstrans)){ 
            $pf_empyr_cal = $rowtrans['pf_empyr_cal'];
        }
        $pf_empyr_cal = explode(",", $pf_empyr_cal);
       

        $month = date('m', strtotime($date));
        $year = date('Y', strtotime($date));
        $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
        $lastDayPrevMonth = date($year.'-'.$month.'-31');
		
		
        $qrytrans="select emp_tBouns, emp_tVehicle_maintenance1, emp_tVehicle_maintenance2, emp_tVehicle_maintenance, emp_tCompensatory, mobile_allownce, sno, hra, ta, ea, tds,b_salary as basic from employee where company = '".$_SESSION['company']."' AND sno = '".$emp_sno."'";
		
        $result1 = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
		

        while ($rowtrans = mysqli_fetch_array($result1)){
        //PF Employer --
          if(!empty($pf_empyr_cal)){
            $pf_emplrVal = "0";
            foreach($pf_empyr_cal as $gCal){
                if($gCal == '1'){
                  $pf_emplrVal += $rowtrans['basic'];
                }
                if($gCal == '2'){
                  $pf_emplrVal += $rowtrans['hra'];
                }
                if($gCal == '3'){
                  $pf_emplrVal += $rowtrans['ta'];
                }
                if($gCal == '4'){
                  $pf_emplrVal += $rowtrans['ea'];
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
                if($gCal == '13'){
                  $pf_emplrVal += $rowtrans['mobile_allownce'];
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
        }
        return $pf_employer;
      }

      function esi_employer_amount($emp_sno,$date,$gross_salary){
        global $conn;
        global $conn;
        // == Public Setting -- 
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
            $emplr_esi_limit = $rowtrans['emplr_esi_limit'];

            $emp_welf_amt = $rowtrans['emp_welf_amt'];
            $emplr_welf_amt = $rowtrans['emplr_welf_amt'];
        }

        
        $qrytrans="select esi_empyr_cal from salary_settings where company_id='".$_SESSION['company_id']."'";	
        $rstrans = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
        while ($rowtrans = mysqli_fetch_array($rstrans)){ 
            $esi_empyr_cal = $rowtrans['esi_empyr_cal'];
        }
        $esi_empyr_cal = explode(",", $esi_empyr_cal);
       

        $month = date('m', strtotime($date));
        $year = date('Y', strtotime($date));


        $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
        $lastDayPrevMonth = date($year.'-'.$month.'-31');
		
        $qrytrans="select emp_tBouns, emp_tVehicle_maintenance1, emp_tVehicle_maintenance2, emp_tVehicle_maintenance, emp_tCompensatory, mobile_allownce, sno, hra, ta, ea, tds,b_salary as basic FROM employee WHERE company = '".$_SESSION['company']."' AND sno = '".$emp_sno."'";
        $result1 = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
        while ($rowtrans = mysqli_fetch_array($result1)){
          //ESI Employee
          if(!empty($esi_empyr_cal)){
            $esi_emplrVal = "0";
            foreach($esi_empyr_cal as $gCal){
                if($gCal == '1'){
                  $esi_emplrVal += $rowtrans['basic'];
                }
                if($gCal == '2'){
                  $esi_emplrVal += $rowtrans['hra'];
                }
                if($gCal == '3'){
                  $esi_emplrVal += $rowtrans['ta'];
                }
                if($gCal == '4'){
                  $esi_emplrVal += $rowtrans['ea'];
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
                // if($gCal == '11'){
                  // $esi_emplrVal += $rowtrans['pss'];
                // }
                if($gCal == '12'){
                  $esi_emplrVal += $rowtrans['arrears'];
                }
                if($gCal == '13'){
                  $esi_emplrVal += $rowtrans['mobile_allownce'];
                }
                // if($gCal == '14'){
                  // $esi_emplrVal -= $rowtrans['other'];
                // }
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
        }
        return $esi_employer;
      }

      function gross_amount($sal_id, $date, $conn){


        $qrytrans="select gross_sal_cal from salary_settings where company_id='".$_SESSION['company_id']."'";	
        $rstrans = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
        while ($rowtrans = mysqli_fetch_array($rstrans)){ 
            $gross_sal_cal=$rowtrans['gross_sal_cal'];
        }

        $gross_sal_cal = explode(",",$gross_sal_cal);
       
        $month = date('m', strtotime($date));
        $year = date('Y', strtotime($date));
        $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
        $lastDayPrevMonth = date($year.'-'.$month.'-31');
        $aaa="where a.company='".$_SESSION['company']."' and a.b_id=0 and a.date between '".$firstDayPrevMonth."' and '".$lastDayPrevMonth."'";
        $qrytrans="select a.*,  b.emp_tBouns, b.emp_tVehicle_maintenance1, b.emp_tVehicle_maintenance2, b.emp_tVehicle_maintenance, b.mobile_allownce, b.sno as emp_ids from salary a join employee b ON b.eid = a.code  $aaa AND b.company = '".$_SESSION['company']."' AND a.sno = '".$sal_id."' GROUP BY a.sno order by a.date DESC";
        $result1 = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));

        while ($rowtrans = mysqli_fetch_array($result1)){

            
            $gross_salary="0";
            foreach($gross_sal_cal as $gCal){
                if($gCal == '1'){
                
                    $gross_salary += $rowtrans['basic'];
                }
                if($gCal == '2'){
                    $gross_salary += $rowtrans['hra'];
                }
                if($gCal == '3'){
                    $gross_salary += $rowtrans['ta'];
                }
                if($gCal == '4'){
                    $gross_salary += $rowtrans['ea'];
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
        }
        return $gross_salary;
      }
	  
	// bonus seperated from month gross salary
	function gross_amount_without_bonus($emp_sno, $date){
		 global $conn;
		 global $conn;
		 
		 
		$hr_sett_info="select hra_type, edu_all_type from hr_setting where company_id='".$_SESSION['company_id']."' limit 1";
		$hr_info = mysqli_query($conn,$hr_sett_info) or die (mysqli_error($conn));

		$row_hr_info = mysqli_fetch_assoc($hr_info);
		$row_hr_num = mysqli_num_rows($hr_info);
		if($row_hr_num > 0){
			$hra_type = $row_hr_info['hra_type'];
			$edu_all_type = $row_hr_info['edu_all_type'];
		} else {
			$hra_type = '0';
			$edu_all_type = '0';
		}

        $qrytrans="select gross_sal_cal from salary_settings where company_id='".$_SESSION['company_id']."'";	
        $rstrans = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
        while ($rowtrans = mysqli_fetch_array($rstrans)){ 
            $gross_sal_cal=$rowtrans['gross_sal_cal'];
        }

        $gross_sal_cal = explode(",",$gross_sal_cal);
       
        $month = date('m', strtotime($date));
        $year = date('Y', strtotime($date));
		
        $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
        $lastDayPrevMonth = date($year.'-'.$month.'-31');
		
        $aaa="where a.company='".$_SESSION['company']."' and a.b_id=0 and a.date between '".$firstDayPrevMonth."' and '".$lastDayPrevMonth."'";
        // $qrytrans="select a.*,  b.emp_tBouns, b.emp_tVehicle_maintenance1, b.emp_tVehicle_maintenance2, b.emp_tVehicle_maintenance, b.mobile_allownce, b.sno as emp_ids from salary a join employee b ON b.eid = a.code  $aaa AND b.company = '".$_SESSION['company']."' AND a.sno = '".$sal_id."' GROUP BY a.sno order by a.date DESC";
		
		 $qrytrans="SELECT * FROM employee WHERE company = '".$_SESSION['company']."' and sno = '".$emp_sno."' ";
		 
        $result1 = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
		
		$gross_salary = 0;
        while ($rowtrans = mysqli_fetch_assoc($result1)){
			$e_tds_set = $rowtrans['e_tds_set'];
			
			$con_d_q1=  0;
			$emp_id = $rowtrans['sno']; 
			$hra = $rowtrans['hra'];
			$b_salary_12 =$rowtrans['b_salary']*12;
			$basicSalary_1 =$rowtrans['b_salary'];
			if($hra_type == '0'){
				$con_d1 = $b_salary_12*$rowtrans['hra']/100; 
			} else {
				$con_d1 = $rowtrans['hra']; 
			}
			 
			   $actual_rent_paid=$total_80c=$total_80d=$total_80d1=$hr_80ee=0;
			if($e_tds_set =='Yes') {                                       
				$qry5ddc ="select * from individual_setting where ser_type='rent' and company_id='".$_SESSION['company_id']."' and emp_id ='".$emp_id."' ";	
				$rs5ddc = mysqli_query($conn,$qry5ddc) or die (mysqli_error($conn));
				while ($row_data = mysqli_fetch_array($rs5ddc)) {
					$actual_rent_paid = $row_data['val_name'];
				} 
			$co_3=50;   
			if($hra_type == '0'){
				$con_d_q1 = $basicSalary_1*$hra/100;
			} else {
				$con_d_q1 = $hra; 
			}
			 $con_d2 = $actual_rent_paid-($b_salary_12*10/100); 
			 $con_d3 = $b_salary_12*$co_3/100; 
					$hr_val=  min(array($con_d1,$con_d2,$con_d3));
			}else{
			  $hr_val = $con_d1; 
			}
			
		   if($hra_type == '0'){
			$rowtrans['hra'] =   $hr_val1 =sprintf ("%.2f", $hr_val/12 );
		   } else {
			   $rowtrans['hra'] = $hr_val1 = $hr_val;
		   }

            
            $gross_salary="0";
            foreach($gross_sal_cal as $gCal){
                if($gCal == '1'){
                
                    $gross_salary += $rowtrans['b_salary'];
                }
                if($gCal == '2'){
                    $gross_salary += $rowtrans['hra'];
                }
                if($gCal == '3'){
                    $gross_salary += $rowtrans['ta'];
                }
                if($gCal == '4'){
                    $gross_salary += $rowtrans['ea'];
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
				
                if($gCal == '13'){
                    $gross_salary += $rowtrans['mobile_allownce'];
                }
                if($gCal == '14'){
                    $gross_salary -= $rowtrans['tds'];
                }
				// if($gCal == '15'){
                    // $gross_salary -= $rowtrans['other'];
                // }
            }
        }
        return $gross_salary;
      }
	  
	   // bonus seperated from month gross salary
	  
	  function gross_amount_bonus($sal_id, $date, $conn){


        $qrytrans="select gross_sal_cal from salary_settings where company_id='".$_SESSION['company_id']."'";	
        $rstrans = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
        while ($rowtrans = mysqli_fetch_array($rstrans)){ 
            $gross_sal_cal=$rowtrans['gross_sal_cal'];
        }

        $gross_sal_cal = explode(",",$gross_sal_cal);
       
        $month = date('m', strtotime($date));
        $year = date('Y', strtotime($date));
        $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
        $lastDayPrevMonth = date($year.'-'.$month.'-31');
        $aaa="where a.company='".$_SESSION['company']."' and a.b_id=0 and a.date between '".$firstDayPrevMonth."' and '".$lastDayPrevMonth."'";
        $qrytrans="select a.*,  b.emp_tBouns, b.emp_tVehicle_maintenance1, b.emp_tVehicle_maintenance2, b.emp_tVehicle_maintenance, b.mobile_allownce, b.sno as emp_ids from salary a join employee b ON b.eid = a.code  $aaa AND b.company = '".$_SESSION['company']."' AND a.sno = '".$sal_id."' GROUP BY a.sno order by a.date DESC";
        $result1 = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));

        while ($rowtrans = mysqli_fetch_array($result1)){

            
            $bonus="0";
            foreach($gross_sal_cal as $gCal){
                
                if($gCal == '10'){
                    $bonus += $rowtrans['incentive'];
                } 
                if($gCal == '11'){
                    $bonus += $rowtrans['pss'];
                }
                if($gCal == '12'){
                    $bonus += $rowtrans['arrears'];
                } 
            }
        }
        return $bonus;
      }


      function net_payable($sal_id, $date, $gross_salary, $pf_employee, $esi_employee, $conn){

        // == Public Setting -- 
        $emp_welf_amt = "";
        $emplr_welf_amt = "";
        $qrytrans="select emp_welf_amt, emplr_welf_amt from public_settings where company='".$_SESSION['company']."'";  //	
        $rstrans = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
        while ($rowtrans = mysqli_fetch_array($rstrans)){    
            $emp_welf_amt = $rowtrans['emp_welf_amt'];
            $emplr_welf_amt = $rowtrans['emplr_welf_amt'];
        }

        $qrytrans="select net_sal_cal from salary_settings where company_id='".$_SESSION['company_id']."'";	
        $rstrans = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
        while ($rowtrans = mysqli_fetch_array($rstrans)){ 
            $net_sal_cal=$rowtrans['net_sal_cal'];
        }
        $net_sal_cal = explode(",",$net_sal_cal);
       
        $month = date('m', strtotime($date));
        $year = date('Y', strtotime($date));
        $firstDayPrevMonth= date($year.'-'.$month.'-d', strtotime('first day of last month'));
        $lastDayPrevMonth = date($year.'-'.$month.'-31');
        $aaa="where a.company='".$_SESSION['company']."' and a.b_id=0 and a.date between '".$firstDayPrevMonth."' and '".$lastDayPrevMonth."'";
        $qrytrans="select a.*,  b.emp_tBouns, b.emp_tVehicle_maintenance1, b.emp_tVehicle_maintenance2, b.emp_tVehicle_maintenance, b.emp_tCompensatory, b.mobile_allownce, b.sno as emp_ids from salary a join employee b ON b.eid = a.code  $aaa AND b.company = '".$_SESSION['company']."' AND a.sno = '".$sal_id."' GROUP BY a.sno order by a.date DESC";
        $result1 = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));

        while ($rowtrans = mysqli_fetch_array($result1)){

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
        }
        return $net_salary;
      }


	function generateYearOptions() {
    $currentYear = date('Y');
    $startYear = 2020;
    $options = "";

    for ($year = $currentYear; $year >= $startYear; $year--) {
        $selected = ($year == $currentYear) ? "selected" : "";
        $options .= "<option value='$year' $selected>$year</option>";
    }

    return $options; 
}

	
	


?>