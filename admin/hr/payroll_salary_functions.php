<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
/*
 * ================================================================
 * EASY PAYROLL SALARY FUNCTIONS
 * ================================================================
 *
 * This file calculates salary preview before the final salary is saved.
 *
 * Main function to call:
 * ps_prepare_salary($db, $companyId, $employeeId, $year, $month)
 *
 * Calculation order (read this first):
 * 1. Find employee, branch, payroll settings and salary formula.
 * 2. Read attendance, weekly off, company holidays and approved leaves.
 * 3. Calculate paid days / unpaid days.
 * 4. Calculate earnings, PF, ESI, welfare and TDS.
 * 5. Add overtime and weekly-off work payment only in final net salary.
 *
 * Important: Do not change formula component codes unless the same code
 * is changed in payroll_salary_components and formula rules as well.
 *
 * This file is independent of salary_add_functions.php.
 * ================================================================
 */

/* ================================================================
   SECTION 1: SMALL COMMON HELPERS
   These helpers are used throughout this file.
   ================================================================ */

function ps_sql($db, $value) {
    return mysqli_real_escape_string($db, (string)$value);
}

function ps_number($value) {
    return is_numeric($value) ? (float)$value : 0.00;
}

function ps_yes($value) {
    $value = strtolower(trim((string)$value));
    return in_array($value, array('1', 'yes', 'y', 'true', 'on'), true);
}

function ps_one($db, $query) {
    $result = mysqli_query($db, $query);
    return $result && mysqli_num_rows($result) > 0 ? mysqli_fetch_assoc($result) : array();
}

function ps_rows($db, $query) {
    $rows = array();
    $result = mysqli_query($db, $query);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
    }
    return $rows;
}

function ps_month_dates($year, $month) {
    $month = str_pad((int)$month, 2, '0', STR_PAD_LEFT);
    $start = $year.'-'.$month.'-01';
    return array(
        'start' => $start,
        'end' => date('Y-m-t', strtotime($start)),
        'days' => (int)date('t', strtotime($start)),
        'key' => $year.'-'.$month
    );
}


function ps_employee_active_dates($dates, $employee) {

    $activeDates = $dates;

    $joiningDate = isset($employee['join_date'])
        ? trim($employee['join_date'])
        : '';

    /*
     * Employee agar selected salary month ke beech mein join hua hai,
     * to calculation joining date se start hogi.
     */
    if (
        $joiningDate !== ''
        && $joiningDate > $activeDates['start']
        && $joiningDate <= $activeDates['end']
    ) {
        $activeDates['start'] = $joiningDate;
    }

    /*
     * Future joining employee ke liye calculation days zero.
     */
    if ($joiningDate !== '' && $joiningDate > $dates['end']) {
        $activeDates['start'] = $dates['end'];
        $activeDates['end'] = date(
            'Y-m-d',
            strtotime($dates['end'] . ' -1 day')
        );
        $activeDates['days'] = 0;

        return $activeDates;
    }

    $activeDates['days'] =
        (int)((strtotime($activeDates['end']) - strtotime($activeDates['start'])) / 86400) + 1;

    return $activeDates;
}

/* ================================================================
   SECTION 2: COMPANY, BRANCH AND PAYROLL SETTING LOOKUP
   ================================================================ */

function ps_employee_branch_code($db, $companyId, $employee) {
    $location = isset($employee['location']) ? trim($employee['location']) : '';
    $companyId = (int)$_SESSION['company_id'];

    if ($location !== '') {
        $locationSql = ps_sql($db, $location);
        $branch = ps_one($db, "SELECT branch_Code FROM branch_master
            WHERE company_id='".$companyId."'
              AND (id='".$locationSql."' OR branch_Code='".$locationSql."')
            LIMIT 1");
        if (!empty($branch['branch_Code'])) {
            return $branch['branch_Code'];
        }
    }
    return 'HO-001';
}

function ps_payroll_setting($db, $companyId, $branchCode, $salaryDate) {
    $companyId = (int)$_SESSION['company_id'];
    $branchSql = ps_sql($db, $branchCode);
    $dateSql = ps_sql($db, $salaryDate);

    $setting = ps_one($db, "SELECT * FROM payroll_settings
        WHERE company_id='".$companyId."'
          AND branch_code='".$branchSql."'
          AND scope_type='branch'
          AND status='active'
          AND effective_from <= '".$dateSql."'
          AND (effective_to IS NULL OR effective_to='' OR effective_to >= '".$dateSql."')
        ORDER BY effective_from DESC, sno DESC LIMIT 1");
	
    if (empty($setting) && $branchCode !== 'HO-001') {
        $setting = ps_one($db, "SELECT * FROM payroll_settings
            WHERE company_id='".$companyId."'
              AND branch_code='HO-001'
              AND scope_type='branch'
              AND status='active'
              AND effective_from <= '".$dateSql."'
              AND (effective_to IS NULL OR effective_to='' OR effective_to >= '".$dateSql."')
            ORDER BY effective_from DESC, sno DESC LIMIT 1");
    }
    if (empty($setting)) {
        $setting = ps_one($db, "SELECT * FROM payroll_settings
            WHERE company_id='".$companyId."' AND branch_code=''
              AND scope_type='company' AND status='active'
            ORDER BY effective_from DESC, sno DESC LIMIT 1");
    }
    return $setting;
}

function ps_formula_profile($db, $companyId, $branchCode, $salaryDate) {
    $companyId = (int)$_SESSION['company_id'];
    $branchSql = ps_sql($db, $branchCode);
    $dateSql = ps_sql($db, $salaryDate);
    $profile = ps_one($db, "SELECT * FROM payroll_salary_formula_profiles
        WHERE company_id='".$companyId."'
          AND branch_code='".$branchSql."'
          AND scope_type='branch'
          AND status='active'
          AND is_default=1
          AND effective_from <= '".$dateSql."'
          AND (effective_to IS NULL OR effective_to='' OR effective_to >= '".$dateSql."')
        ORDER BY effective_from DESC, id DESC LIMIT 1");

    if (empty($profile) && $branchCode !== 'HO-001') {
        $profile = ps_one($db, "SELECT * FROM payroll_salary_formula_profiles
            WHERE company_id='".$companyId."'
              AND branch_code='HO-001'
              AND scope_type='branch'
              AND status='active'
              AND is_default=1
              AND effective_from <= '".$dateSql."'
              AND (effective_to IS NULL OR effective_to='' OR effective_to >= '".$dateSql."')
            ORDER BY effective_from DESC, id DESC LIMIT 1");
    }
    if (empty($profile)) {
        $profile = ps_one($db, "SELECT * FROM payroll_salary_formula_profiles
            WHERE company_id='".$companyId."' AND branch_code=''
              AND scope_type='company' AND status='active' AND is_default=1
              AND effective_from <= '".$dateSql."'
              AND (effective_to IS NULL OR effective_to='' OR effective_to >= '".$dateSql."')
            ORDER BY effective_from DESC, id DESC LIMIT 1");
    }
    return $profile;
}

function ps_formula_rules($db, $profileId) {
    $rules = array();
    $rows = ps_rows($db, "SELECT formula_type, component_code, operation
        FROM payroll_salary_formula_rules
        WHERE profile_id='".(int)$profileId."'
        ORDER BY formula_type, calculation_order, id");
    foreach ($rows as $row) {
        $rules[$row['formula_type']][] = $row;
    }
    return $rules;
}

/* ================================================================
   SECTION 3: EMPLOYEE SALARY AND EMPLOYEE-SPECIFIC SETTINGS
   ================================================================ */

function ps_salary_history($db, $companyId, $employee, $salaryDate) {
    $companyId = (int)$_SESSION['company_id'];
    $empSno = (int)$employee['sno'];
    $dateSql = ps_sql($db, $salaryDate);
    return ps_one($db, "SELECT * FROM employee_salary_history
        WHERE company_id='".$companyId."'
          AND emp_sno='".$empSno."'
          AND status=1
          AND approval_status='approved'
          AND effective_from <= '".$dateSql."'
          AND (effective_to IS NULL OR effective_to='' OR effective_to >= '".$dateSql."')
        ORDER BY effective_from DESC, sno DESC LIMIT 1");
}

function ps_salary_history_periods($db, $companyId, $employee, $dates) {
    return ps_rows($db, "SELECT * FROM employee_salary_history
        WHERE company_id='".(int)$_SESSION['company_id']."'
          AND emp_sno='".(int)$employee['sno']."'
          AND status=1
          AND approval_status='approved'
          AND effective_from <= '".ps_sql($db, $dates['end'])."'
          AND (effective_to IS NULL OR effective_to='' OR effective_to >= '".ps_sql($db, $dates['start'])."')
        ORDER BY effective_from ASC, sno ASC");
}

function ps_employee_flags($db, $companyId, $empSno) {
    $companyId = (int)$_SESSION['company_id'];
    $empSno = (int)$empSno;
    $flags = ps_one($db, "SELECT * FROM employee_pf_esi_pan
        WHERE company_id='".$companyId."' AND emp_id='".$empSno."'
        ORDER BY id DESC LIMIT 1");
    return array(
        'include_pf' => !empty($flags['include_pf']) ? 1 : 0,
        'include_esi' => !empty($flags['include_esi']) ? 1 : 0,
        'include_tds' => !empty($flags['tds_setting']) ? 1 : 0,
        'pf_number' => isset($flags['pf_number']) ? $flags['pf_number'] : '',
        'esi_number' => isset($flags['esi_number']) ? $flags['esi_number'] : '',
        'pan_number' => isset($flags['pan_number']) ? $flags['pan_number'] : ''
    );
}

function ps_employee_salary_setting($db, $companyId, $empSno) {
    $row = ps_one($db, "SELECT * FROM employee_sal_setting
        WHERE company_id='".(int)$_SESSION['company_id']."' AND emp_id='".(int)$empSno."'
        ORDER BY id DESC LIMIT 1");
    return array(
        'fixed_salary' => !empty($row['fixed_salary']) ? 1 : 0,
        'inc_extra' => !empty($row['inc_extra']) ? 1 : 0,
        'inc_late' => !empty($row['inc_late']) ? 1 : 0,
        'weekly_off' => isset($row['ind_weekly_off']) ? trim($row['ind_weekly_off']) : ''
    );
}



/* ================================================================
   EMPLOYEE SHIFT LOOKUP
   Employee shift first; payroll branch setting remains fallback.
   ================================================================ */

function ps_employee_shift($db, $companyId, $empSno, $salaryDate) {
    $companyId = (int)$_SESSION['company_id'];
    $empSno = (int)$empSno;
    $salaryDate = ps_sql($db, $salaryDate);

    return ps_one($db, "
        SELECT
            esa.shift_id,
            esa.effective_from,
            esa.effective_to,

            sm.shift_code,
            sm.shift_name,
            sm.punch_in,
            sm.punch_out,
            sm.crosses_midnight,
            sm.working_minutes,
            sm.late_relaxation_minutes,
            sm.overtime_after_minutes,
            sm.short_hours_multiplier,
            sm.overtime_multiplier

        FROM employee_shift_assignment esa

        INNER JOIN payroll_shift_master sm
            ON sm.id = esa.shift_id

        WHERE esa.company_id = '".$companyId."'
          AND esa.emp_sno = '".$empSno."'
          AND esa.is_active = '1'
          AND esa.effective_from <= '".$salaryDate."'
          AND (
                esa.effective_to IS NULL
                OR esa.effective_to = ''
                OR esa.effective_to = '0000-00-00'
                OR esa.effective_to >= '".$salaryDate."'
              )

        ORDER BY esa.effective_from DESC, esa.id DESC
        LIMIT 1
    ");
}


/*
| Shift fields override only attendance-related payroll settings.
| All statutory, leave, TDS and formula settings remain unchanged.
*/
function ps_apply_employee_shift($setting, $shift) {
    if (empty($shift)) {
        return $setting;
    }

    $setting['Punch_in'] = $shift['punch_in'];
    $setting['Punch_out'] = $shift['punch_out'];

    $setting['shift_working_minutes'] = (int)$shift['working_minutes'];
    $setting['shift_crosses_midnight'] = (int)$shift['crosses_midnight'];

    $setting['Punch_limit'] = (int)$shift['late_relaxation_minutes'];
    $setting['overtime_appl'] = (int)$shift['overtime_after_minutes'];

    $setting['late_early_amt'] = ps_number(
        $shift['short_hours_multiplier']
    );

    $setting['late_early_amt1'] = ps_number(
        $shift['overtime_multiplier']
    );

    return $setting;
}

function ps_weekoff_dates($year, $month, $weeklyOff) {
    $selected = array_filter(array_map('trim', explode(',', (string)$weeklyOff)), 'strlen');
    $dates = array();
    $days = (int)date('t', strtotime($year.'-'.$month.'-01'));

    for ($day = 1; $day <= $days; $day++) {
        $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
        $dayNumber = (int)date('N', strtotime($date)); /* Monday=1, Sunday=7 */
        $weekNumber = (int)ceil($day / 7);
        $isSaturday = $dayNumber === 6;
        if (in_array((string)$dayNumber, $selected, true)
            || ($isSaturday && in_array((string)(9 + $weekNumber), $selected, true))) {
            $dates[$date] = true;
        }
    }
    return $dates;
}

/* ================================================================
   SECTION 4: ATTENDANCE, HOLIDAY AND LEAVE DETAILS
   ================================================================ */

/* Company holiday master: leave.location stores branch_master.id.
   A holiday is paid, but it is not treated as a working/absence day. */
function ps_company_holiday_dates($db, $companyId, $branchId, $dates) {
    $branchId = trim((string)$branchId);
    if ($branchId === '') {
        return array();
    }
    $rows = ps_rows($db, "SELECT id,comment,s_date,e_date FROM `leave`
        WHERE company_id='".(int)$_SESSION['company_id']."'
          AND location='".ps_sql($db, $branchId)."'
          AND s_date <= '".ps_sql($db, $dates['end'])."'
          AND e_date >= '".ps_sql($db, $dates['start'])."'
        ORDER BY s_date,id");
    $holidayDates = array();
    foreach ($rows as $row) {
        if (empty($row['s_date']) || empty($row['e_date'])) {
            continue;
        }
        $start = max($row['s_date'], $dates['start']);
        $end = min($row['e_date'], $dates['end']);
        for ($date = $start; $date <= $end; $date = date('Y-m-d', strtotime($date.' +1 day'))) {
            $holidayDates[$date] = isset($row['comment']) ? $row['comment'] : 'Company Holiday';
        }
    }
    return $holidayDates;
}

/*
 * Convert a time value like 09:30 or 09:30:00 into minutes from midnight.
 * Return -1 when the time is missing or not in valid HH:MM format.
 */
function ps_time_to_minutes($timeValue) {
    $timeValue = trim((string)$timeValue);

    if (!preg_match('/^(\d{1,2}):(\d{2})(?::\d{2})?$/', $timeValue, $matches)) {
        return -1;
    }

    $hour = (int)$matches[1];
    $minute = (int)$matches[2];

    if ($hour > 23 || $minute > 59) {
        return -1;
    }

    return ($hour * 60) + $minute;
}

function ps_attendance_summary(
    $db,
    $companyId,
    $employeeCode,
    $dates,
    $setting,
    $includeLateDeduction,
    $weekoffDates = array(),
    $holidayDates = array()
) {
    /* Company shift timings, for example 09:30 to 18:30. */
    $shiftInMinutes = ps_time_to_minutes(isset($setting['Punch_in']) ? $setting['Punch_in'] : '');
    $shiftOutMinutes = ps_time_to_minutes(isset($setting['Punch_out']) ? $setting['Punch_out'] : '');

    /*
| Shift master ka working_minutes first priority hai.
| Example: General = 540, Long Shift = 720.
*/
$targetMinutes = isset($setting['shift_working_minutes'])
    ? (int)$setting['shift_working_minutes']
    : 0;

if ($targetMinutes <= 0) {

    if ($shiftInMinutes < 0 || $shiftOutMinutes < 0) {
        $targetMinutes = 540;
    } else {
        $targetMinutes = $shiftOutMinutes - $shiftInMinutes;

        /* Night shift: for example 09 PM to 06 AM */
        if ($targetMinutes <= 0) {
            $targetMinutes += 1440;
        }
    }
}

$targetMinutes = max(1, (int)$targetMinutes);
	
	
	
	
    $overtimeAfterMinutes = max(0, (int)ps_number($setting['overtime_appl']));

    /*
     * Late / early settings from payroll_settings.
     * Punch_limit: grace time in minutes.
     * late_early_count: after how many late/early events a half day applies.
     */
    $relaxationMinutes = max(0, (int)ps_number(isset($setting['Punch_limit']) ? $setting['Punch_limit'] : 0));
    $lateEarlyLimit = max(0, (int)ps_number(isset($setting['late_early_count']) ? $setting['late_early_count'] : 0));
    $lateEarlyDeductionYes = ps_yes(isset($setting['late_early_deduction']) ? $setting['late_early_deduction'] : 'No');
    $afterElevenYes = ps_yes(isset($setting['after_11_punch_in']) ? $setting['after_11_punch_in'] : 'No');
    $applyLateEarlyRule = $lateEarlyDeductionYes && !empty($includeLateDeduction);
	
	$shortHoursMultiplier = ps_number(
    isset($setting['late_early_amt'])
        ? $setting['late_early_amt']
        : 1
);

if ($shortHoursMultiplier <= 0) {
    $shortHoursMultiplier = 1;
}

$selectedAttendanceMode = strtolower(
    trim(
        isset($setting['attendance_mode'])
            ? $setting['attendance_mode']
            : 'working_hours'
    )
);

/* Monthly Hours mode me daily short-hours deduction nahi lagega */
$applyDailyShortHoursRule =
    $applyLateEarlyRule
    && $selectedAttendanceMode != 'monthly_hours';

    $rows = ps_rows($db, "SELECT date,punch_in,punch_out,work_minute
        FROM attendance
        WHERE company_id='".(int)$_SESSION['company_id']."'
          AND empid='".ps_sql($db, $employeeCode)."'
          AND date >= '".ps_sql($db, $dates['start'])."'
          AND date <= '".ps_sql($db, $dates['end'])."'
        ORDER BY date");

    $summary = array(
        'present_days'=>0.0,
        'half_days'=>0.0,
        'overtime_hours'=>0.0,
        'raw_overtime_hours'=>0.0,
		'short_hours_minutes' => 0,
'short_hours_deduction_days' => 0.0,
'short_hours_details' => array(),
        'total_work_minutes'=>0,
        'regular_work_minutes'=>0,
        'worked_dates'=>array(),
        'day_values'=>array(),
        'overtime_by_date'=>array(),
        'overtime_details'=>array(),

        /* Late / early proof for salary preview and print page. */
        'late_count'=>0,
        'early_count'=>0,
        'late_early_event_count'=>0,
        'late_early_half_days'=>0.0,
        'after_11_half_days'=>0.0,
        'late_early_details'=>array(),
        'half_day_details'=>array()
    );

    /* Number of completed late/early groups. Example: setting 3 = every 3 events. */
    $completedLateEarlyGroups = 0;

    foreach ($rows as $row) {
        $date = $row['date'];
        if ($date === '' || isset($summary['worked_dates'][$date])) {
            continue;
        }
        $minutes = ps_number($row['work_minute']);
        if ($minutes <= 0 && !empty($row['punch_in']) && !empty($row['punch_out'])) {
            $minutes = max(0, (strtotime($row['punch_out']) - strtotime($row['punch_in'])) / 60);
        }

        /*
         * Monthly Hours mode needs every worked minute of regular working days.
         * Weekly-off and holiday work is paid separately; do not include it here.
         */
        $summary['total_work_minutes'] += (int)$minutes;
        if (!isset($weekoffDates[$date]) && !isset($holidayDates[$date])) {
            $summary['regular_work_minutes'] += (int)$minutes;
        }

        if ($minutes < ($targetMinutes / 2)) {
            continue;
        }
        $summary['worked_dates'][$date] = true;
        if ($minutes >= $targetMinutes) {
            $summary['present_days'] += 1;
            $summary['day_values'][$date] = 1;

            $actualInMinutes = ps_time_to_minutes(isset($row['punch_in']) ? $row['punch_in'] : '');
            $actualOutMinutes = ps_time_to_minutes(isset($row['punch_out']) ? $row['punch_out'] : '');

            /*
             * Rule 4: When this setting is Yes, punch-in after 11:00 AM
             * immediately changes a full present day into a half day.
             */
            if ($afterElevenYes && $actualInMinutes > (11 * 60)) {
                $summary['present_days'] -= 0.5;
                $summary['half_days'] += 0.5;
                $summary['day_values'][$date] = 0.5;
                $summary['after_11_half_days'] += 0.5;
                $summary['half_day_details'][$date] = 'Half day: punch-in after 11:00 AM';
            }

            /*
             * Rules 1, 2 and 3:
             * - Late: actual punch-in is after shift in + relaxation time.
             * - Early: actual punch-out is before shift out - relaxation time.
             * - After configured number of events, current date becomes half day.
             *
             * A day already made half day due to 11 AM rule is not counted
             * again here. This avoids double deduction on the same date.
             */
            if ($applyLateEarlyRule && $summary['day_values'][$date] == 1) {
                $isLate = ($actualInMinutes >= 0 && $shiftInMinutes >= 0
                    && $actualInMinutes > ($shiftInMinutes + $relaxationMinutes));

                $isEarly = ($actualOutMinutes >= 0 && $shiftOutMinutes >= 0
                    && $actualOutMinutes < ($shiftOutMinutes - $relaxationMinutes));

                $eventCountForDate = 0;

                if ($isLate) {
                    $summary['late_count']++;
                    $eventCountForDate++;
                }

                if ($isEarly) {
                    $summary['early_count']++;
                    $eventCountForDate++;
                }

                if ($eventCountForDate > 0) {
                    $summary['late_early_event_count'] += $eventCountForDate;
                    $summary['late_early_details'][$date] = array(
                        'punch_in' => isset($row['punch_in']) ? $row['punch_in'] : '',
                        'punch_out' => isset($row['punch_out']) ? $row['punch_out'] : '',
                        'late' => $isLate ? 1 : 0,
                        'early' => $isEarly ? 1 : 0,
                        'event_count' => $eventCountForDate,
                        'deduction_applied' => 0
                    );

                    if ($lateEarlyLimit > 0) {
                        $newCompletedGroups = (int)floor($summary['late_early_event_count'] / $lateEarlyLimit);

                        if ($newCompletedGroups > $completedLateEarlyGroups) {
                            $completedLateEarlyGroups = $newCompletedGroups;
                            $summary['present_days'] -= 0.5;
                            $summary['half_days'] += 0.5;
                            $summary['day_values'][$date] = 0.5;
                            $summary['late_early_half_days'] += 0.5;
                            $summary['late_early_details'][$date]['deduction_applied'] = 1;
                            $summary['half_day_details'][$date] = 'Half day: late/early limit completed';
                        }
                    }
                }
            }

            if ($minutes > $targetMinutes) {
                $rawDayOvertimeHours = ($minutes - $targetMinutes) / 60;

                // Overtime is payable only when this single date crosses
                // the configured minimum extra-minute limit.
                if ($minutes >= ($targetMinutes + $overtimeAfterMinutes)) {
                    $summary['raw_overtime_hours'] += $rawDayOvertimeHours;
                    $summary['overtime_hours'] += $rawDayOvertimeHours;
                    $summary['overtime_by_date'][$date] = $rawDayOvertimeHours;
					$summary['overtime_details'][$date] = array(
    'worked_minutes' => (int)$minutes,
    'required_minutes' => (int)$targetMinutes,
    'extra_minutes' => (int)($minutes - $targetMinutes),
    'extra_hours' => round($rawDayOvertimeHours, 2)
);
                }
            }
       } else {

    if ($applyDailyShortHoursRule) {

        $shortMinutes = max(
            0,
            $targetMinutes - $minutes
        );

        $shortDayDeduction =
            ($shortMinutes / $targetMinutes)
            * $shortHoursMultiplier;

        $shortDayDeduction = min(
            1,
            $shortDayDeduction
        );

        $paidDayValue = max(
            0,
            1 - $shortDayDeduction
        );

        $summary['half_days'] += $paidDayValue;

        $summary['day_values'][$date] =
            round($paidDayValue, 4);

        $summary['short_hours_minutes'] +=
            (int)$shortMinutes;

        $summary['short_hours_deduction_days'] +=
            $shortDayDeduction;

        $summary['short_hours_details'][$date] = array(
            'worked_minutes' => (int)$minutes,
            'required_minutes' => (int)$targetMinutes,
            'short_minutes' => (int)$shortMinutes,
            'multiplier' => $shortHoursMultiplier,
            'deduction_days' => round($shortDayDeduction, 4),
            'paid_days' => round($paidDayValue, 4)
        );

    } else {

        /* Late/early deduction disabled: half-day-or-more is full paid day */
        $summary['present_days'] += 1;
        $summary['day_values'][$date] = 1;
    }
}
	}
    return $summary;
}

function ps_leave_balance(
    $db,
    $companyId,
    $empSno,
    $leaveType,
    $monthStart,
    $monthEnd
) {
    $column = strtolower(trim($leaveType));

    if (
        !in_array(
            $column,
            array('cl', 'pl', 'sl', 'lwp', 'pal', 'mal'),
            true
        )
    ) {
        return 0;
    }

    /*
     * Only current salary month leave credit.
     * Leave debit is applied later from approved request_leave.
     */
    $row = ps_one(
        $db,
        "SELECT
            COALESCE(
                SUM(" . $column . "_cr),
                0
            ) AS balance
        FROM leave_details
        WHERE company_id='" . (int)$_SESSION['company_id'] . "'
          AND emp_id='" . (int)$empSno . "'
          AND leave_months >= '" . ps_sql($db, $monthStart) . "'
          AND leave_months <= '" . ps_sql($db, $monthEnd) . "'"
    );

    return ps_number(
        isset($row['balance'])
            ? $row['balance']
            : 0
    );
}

function ps_approved_leave_summary($db, $companyId, $employee, $dates, $weekoffDates, $holidayDates) {
    $rows = ps_rows($db, "SELECT id,type,s_date,e_date,leave_shift
        FROM request_leave
        WHERE company_id='".(int)$_SESSION['company_id']."'
          AND user_id='".ps_sql($db, $employee['eid'])."'
          AND LOWER(status)='approved'
          AND s_date <= '".ps_sql($db, $dates['end'])."'
          AND e_date >= '".ps_sql($db, $dates['start'])."'
        ORDER BY s_date,id");
    $used = array('cl'=>0,'pl'=>0,'sl'=>0,'lwp'=>0,'pal'=>0,'mal'=>0,'compoff'=>0);
    $remaining = array();
    $paid = 0.0;
    $unpaid = 0.0;
	$paidDateValues = array();
$unpaidDateValues = array();

    foreach ($rows as $row) {
        $type = strtolower(str_replace('hd-', '', trim($row['type'])));
        if (!isset($used[$type])) {
            continue;
        }
        $start = max($row['s_date'], $dates['start']);
        $end = min($row['e_date'], $dates['end']);
    $leaveDateValues = array();

for (
    $date = $start;
    $date <= $end;
    $date = date('Y-m-d', strtotime($date . ' +1 day'))
) {
    if (
        !isset($weekoffDates[$date])
        && !isset($holidayDates[$date])
    ) {
        $leaveDateValues[$date] = 1;
    }
}

if (
    stripos($row['type'], 'HD-') === 0
    || strtolower($row['leave_shift']) === 'half day'
) {
    foreach ($leaveDateValues as $leaveDate => $leaveValue) {
        $leaveDateValues[$leaveDate] = 0.5;
        break;
    }
}

$days = array_sum($leaveDateValues);
        $used[$type] += $days;
        if ($type === 'lwp' || $type === 'compoff') {
            /* leave_details has no compoff columns. An approved compoff is
               therefore treated as paid leave directly. */
            if ($type === 'compoff') {
                $paid += $days;
            } else {
                $unpaid += $days;
            }
            continue;
        }
        if (!isset($remaining[$type])) {
         $remaining[$type] = ps_leave_balance(
    $db,
    $companyId,
    $employee['sno'],
    $type,
    $dates['start'],
    $dates['end']
);
        }
        $balance = $remaining[$type];
		
		
        $paidDays = min($days, $balance);
        $paid += $paidDays;
        $unpaid += max(0, $days - $paidDays);
        $remaining[$type] -= $paidDays;
		/* Date-wise paid / unpaid leave proof */
$paidDaysLeft = $paidDays;

foreach ($leaveDateValues as $leaveDate => $leaveValue) {

    $paidForThisDate = min(
        $leaveValue,
        $paidDaysLeft
    );

    if ($paidForThisDate > 0) {
        if (!isset($paidDateValues[$leaveDate])) {
            $paidDateValues[$leaveDate] = 0;
        }

        $paidDateValues[$leaveDate] += $paidForThisDate;
    }

    $unpaidForThisDate =
        $leaveValue - $paidForThisDate;

    if ($unpaidForThisDate > 0) {
        if (!isset($unpaidDateValues[$leaveDate])) {
            $unpaidDateValues[$leaveDate] = 0;
        }

        $unpaidDateValues[$leaveDate] +=
            $unpaidForThisDate;
    }

    $paidDaysLeft -= $paidForThisDate;
}
    }
    if ($used['lwp'] > 0) {
        $unpaid += $used['lwp'];
    }
 return array(
    'paid_leave' => $paid,
    'unpaid_leave' => $unpaid,
    'used' => $used,
    'paid_date_values' => $paidDateValues,
    'unpaid_date_values' => $unpaidDateValues
);
}

/*
 * Sandwich policy:
 * If a continuous weekly-off / company-holiday block has a no-attendance
 * working day on both sides, the off dates also become unpaid dates.
 *
 * Example: Friday absent, Saturday/Sunday off, Monday absent.
 * Saturday and Sunday are added as sandwich unpaid dates.
 */
function ps_sandwich_summary($dates, $attendance, $weekoffDates, $holidayDates, $setting) {
    $summary = array(
        'sandwich_dates' => array(),
        'sandwich_unpaid_days' => 0.0,
        'sandwich_blocks' => array()
    );

    if (!ps_yes(isset($setting['sandwich_policy']) ? $setting['sandwich_policy'] : 'No')) {
        return $summary;
    }

    $currentDate = $dates['start'];

    while ($currentDate <= $dates['end']) {
        $isOffDate = isset($weekoffDates[$currentDate]) || isset($holidayDates[$currentDate]);

        if (!$isOffDate) {
            $currentDate = date('Y-m-d', strtotime($currentDate.' +1 day'));
            continue;
        }

        /* Find one continuous block of weekly off / company holiday dates. */
        $blockStart = $currentDate;
        $blockDates = array();

        while ($currentDate <= $dates['end']
            && (isset($weekoffDates[$currentDate]) || isset($holidayDates[$currentDate]))) {
            $blockDates[] = $currentDate;
            $currentDate = date('Y-m-d', strtotime($currentDate.' +1 day'));
        }

        $blockEnd = end($blockDates);
        $previousWorkingDate = date('Y-m-d', strtotime($blockStart.' -1 day'));
        $nextWorkingDate = date('Y-m-d', strtotime($blockEnd.' +1 day'));

        /* Do not apply sandwich when one boundary is outside selected salary month. */
        if ($previousWorkingDate < $dates['start'] || $nextWorkingDate > $dates['end']) {
            continue;
        }

        /*
         * Sandwich is based on physical attendance. Approved CL/PL can pay
         * the boundary absence, but it does not stop the off block from being
         * counted as sandwich. This keeps: 4 affected days - 1 CL = 3 unpaid.
         */
        $previousAttendance = isset($attendance['day_values'][$previousWorkingDate])
            ? ps_number($attendance['day_values'][$previousWorkingDate]) : 0;
        $nextAttendance = isset($attendance['day_values'][$nextWorkingDate])
            ? ps_number($attendance['day_values'][$nextWorkingDate]) : 0;

        if ($previousAttendance > 0 || $nextAttendance > 0) {
            continue;
        }

        foreach ($blockDates as $sandwichDate) {
            $summary['sandwich_dates'][$sandwichDate] = true;
            $summary['sandwich_unpaid_days'] += 1;
        }

        $summary['sandwich_blocks'][] = array(
            'from_date' => $previousWorkingDate,
            'to_date' => $nextWorkingDate,
            'off_dates' => $blockDates,
            'affected_days' => php8_count($blockDates) + 2
        );
    }

    $summary['sandwich_unpaid_days'] = round($summary['sandwich_unpaid_days'], 2);
    return $summary;
}

function ps_extra_values($db, $companyId, $empSno, $monthKey) {
    $row = ps_one($db, "SELECT * FROM salary_extra_val
        WHERE company_id='".(int)$_SESSION['company_id']."'
          AND emp_sno='".(int)$empSno."'
          AND sal_month LIKE '".ps_sql($db, $monthKey)."%'
        ORDER BY sno DESC LIMIT 1");
    return array(
        'incentive'=>ps_number(isset($row['incentive']) ? $row['incentive'] : 0),
        'arrears'=>ps_number(isset($row['arrears']) ? $row['arrears'] : 0),
        'performance_sharing'=>ps_number(isset($row['pss']) ? $row['pss'] : 0),
        'other_deduction'=>ps_number(isset($row['other_deduction']) ? $row['other_deduction'] : 0)
    );
}

/* ================================================================
   SECTION 5: SALARY FORMULA, COMPONENTS AND TDS
   ================================================================ */

function ps_components($db, $companyId) {
    $rows = ps_rows($db, "SELECT * FROM payroll_salary_components
        WHERE is_active=1 AND company_id IN (0,'".(int)$_SESSION['company_id']."')
        ORDER BY company_id,display_order,id");
    $components = array();
    foreach ($rows as $row) {
        $components[$row['component_code']] = $row;
    }
    return $components;
}

function ps_sum_rules($rules, $formulaType, $amounts) {
    $total = 0.0;
    if (empty($rules[$formulaType])) return 0.0;
    foreach ($rules[$formulaType] as $rule) {
        $amount = isset($amounts[$rule['component_code']]) ? ps_number($amounts[$rule['component_code']]) : 0;
        $total += $rule['operation'] === 'minus' ? -$amount : $amount;
    }
    return round($total, 2);
}

function ps_tds_tax($db, $companyId, $branchCode, $financialYear, $regime, $taxableIncome) {
    $branchSql = ps_sql($db, $branchCode);
    $rows = ps_rows($db, "SELECT income_from,income_to,tax_rate FROM payroll_tds_slabs
        WHERE company_id='".(int)$_SESSION['company_id']."'
          AND scope_type='branch'
          AND branch_id='".$branchSql."'
          AND financial_year='".ps_sql($db, $financialYear)."'
          AND tax_regime='".ps_sql($db, $regime)."'
        ORDER BY sort_order,id");
    if (empty($rows) && $branchCode !== 'HO-001') {
        return ps_tds_tax($db, $companyId, 'HO-001', $financialYear, $regime, $taxableIncome);
    }
    if (empty($rows)) {
        $rows = ps_rows($db, "SELECT income_from,income_to,tax_rate FROM payroll_tds_slabs
            WHERE company_id='".(int)$_SESSION['company_id']."' AND scope_type='company'
              AND branch_id='' AND financial_year='".ps_sql($db, $financialYear)."'
              AND tax_regime='".ps_sql($db, $regime)."'
            ORDER BY sort_order,id");
    }
    $tax = 0.0;
    foreach ($rows as $row) {
        $from = ps_number($row['income_from']);
        $to = $row['income_to'] === null || $row['income_to'] === '' ? $taxableIncome : ps_number($row['income_to']);
        if ($taxableIncome > $from) {
            $tax += max(0, min($taxableIncome, $to) - $from) * ps_number($row['tax_rate']) / 100;
        }
    }
	
	// echo '<pre>';

// print_r(array(
    // 'tds_branch' => $branchCode,
    // 'tds_financial_year' => $financialYear,
    // 'tds_regime' => $regime,
    // 'slabs_found' => $rows,
    // 'calculated_tax' => $tax
// ));

// echo '</pre>';
// exit;
    return round($tax, 2);
}

/* ================================================================
   Employee-wise TDS declaration

   Only an Approved declaration is used in payroll calculation.
   If no approved declaration exists, payroll_settings default regime
   and old calculation continue exactly as before.
   ================================================================ */
function ps_employee_tds_declaration($db, $companyId, $empSno, $financialYear) {
    $row = ps_one($db, "SELECT * FROM employee_tds_declarations
        WHERE company_id='".(int)$_SESSION['company_id']."'
          AND emp_id='".(int)$empSno."'
          AND financial_year='".ps_sql($db, $financialYear)."'
          AND declaration_status='approved'
        ORDER BY id DESC LIMIT 1");

    return $row ? $row : array();
}


function ps_employee_tds_opening_balance(
    $db,
    $companyId,
    $empSno,
    $financialYear
) {
    return ps_one($db, "
        SELECT *
        FROM employee_tds_opening_balance
        WHERE company_id='" . (int)$_SESSION['company_id'] . "'
          AND emp_sno='" . (int)$empSno . "'
          AND financial_year='" . ps_sql($db, $financialYear) . "'
          AND status='active'
        ORDER BY id DESC
        LIMIT 1
    ");
}


/*
| Opening-balance period mein jo salary projection already add hui thi,
| uska gross nikalne ke liye.
*/
function ps_tds_projection_gross_between(
    $projectionMonths,
    $fromDate,
    $toDate
) {
    $total = 0;

    if (
        empty($fromDate)
        || empty($toDate)
        || $fromDate > $toDate
    ) {
        return 0;
    }

    foreach ($projectionMonths as $monthRow) {

        if (empty($monthRow['month'])) {
            continue;
        }

        $monthStart = $monthRow['month'] . '-01';
        $monthEnd = date(
            'Y-m-t',
            strtotime($monthStart)
        );

        $overlapStart = $monthStart > $fromDate
            ? $monthStart
            : $fromDate;

        $overlapEnd = $monthEnd < $toDate
            ? $monthEnd
            : $toDate;

        if ($overlapStart > $overlapEnd) {
            continue;
        }

        $daysInMonth = (int)date(
            't',
            strtotime($monthStart)
        );

        $overlapDays =
            (
                strtotime($overlapEnd)
                - strtotime($overlapStart)
            ) / 86400 + 1;

        $total += ps_number($monthRow['gross'])
            * $overlapDays
            / $daysInMonth;
    }

    return round($total, 2);
}

/*
   TDS annual projection helpers

   TDS needs a full financial-year income estimate.  We do NOT run attendance,
   PF or ESI again here.  For an unprocessed month, only approved salary
   history (Basic, HRA and Gross) is used as the expected salary.
*/
function ps_tds_saved_month_salary($db, $companyId, $empSno, $monthDates) {
    return ps_one($db, "SELECT gross_salary, basic, hra, date FROM salary
        WHERE company_id='".(int)$_SESSION['company_id']."'
          AND emp_sno='".(int)$empSno."'
          AND date >= '".ps_sql($db, $monthDates['start'])."'
          AND date <= '".ps_sql($db, $monthDates['end'])."'
        ORDER BY date DESC, sno DESC LIMIT 1");
}

function ps_tds_salary_history_amounts($db, $companyId, $employee, $monthDates) {
    $result = array('gross' => 0, 'basic' => 0, 'hra' => 0);
    $joiningDate = isset($employee['join_date']) ? trim($employee['join_date']) : '';

    if ($joiningDate !== '' && $joiningDate > $monthDates['end']) {
        return $result;
    }

    $periods = ps_salary_history_periods($db, $companyId, $employee, $monthDates);

    foreach ($periods as $period) {
        $periodStart = $period['effective_from'] > $monthDates['start']
            ? $period['effective_from'] : $monthDates['start'];
        $periodEnd = !empty($period['effective_to']) && $period['effective_to'] < $monthDates['end']
            ? $period['effective_to'] : $monthDates['end'];

        /* Joining month salary is estimated only from the joining date. */
        if ($joiningDate !== '' && $joiningDate > $periodStart) {
            $periodStart = $joiningDate;
        }

        if ($periodStart > $periodEnd) {
            continue;
        }

        $daysInThisPeriod = (strtotime($periodEnd) - strtotime($periodStart)) / 86400 + 1;
        $monthRatio = $daysInThisPeriod / $monthDates['days'];

        $result['gross'] += ps_number($period['gross_monthly_salary']) * $monthRatio;
        $result['basic'] += ps_number($period['basic_salary']) * $monthRatio;
        $result['hra'] += ps_number($period['hra_amount']) * $monthRatio;
    }

    $result['gross'] = round($result['gross'], 2);
    $result['basic'] = round($result['basic'], 2);
    $result['hra'] = round($result['hra'], 2);
    return $result;
}

function ps_tds_annual_projection($db, $companyId, $employee, $setting, $currentDates, $currentAmounts) {
    $projection = array(
        'annual_gross' => 0,
        'annual_basic' => 0,
        'annual_hra' => 0,
        'months' => array()
    );

    if (empty($setting['tax_financial_year']) || !preg_match('/^[0-9]{4}-[0-9]{2}$/', $setting['tax_financial_year'])) {
        return $projection;
    }

    $startYear = (int)substr($setting['tax_financial_year'], 0, 4);
    $financialStart = $startYear.'-04-01';
    $financialEnd = ($startYear + 1).'-03-31';

    for ($monthStart = $financialStart; $monthStart <= $financialEnd; $monthStart = date('Y-m-01', strtotime($monthStart.' +1 month'))) {
        $monthDates = ps_month_dates(date('Y', strtotime($monthStart)), date('n', strtotime($monthStart)));
        $amount = array('gross' => 0, 'basic' => 0, 'hra' => 0);
        $source = 'not_included';

        /* Current preview always uses the live salary calculation. */
        if ($monthDates['key'] === $currentDates['key']) {
            $amount['gross'] = ps_number($currentAmounts['gross']);
            $amount['basic'] = ps_number($currentAmounts['basic']);
            $amount['hra'] = ps_number($currentAmounts['hra']);
            $source = 'current_preview';
        } elseif ($monthDates['end'] < $currentDates['start']) {
            $saved = ps_tds_saved_month_salary($db, $companyId, $employee['sno'], $monthDates);

            if (!empty($saved)) {
                $amount['gross'] = ps_number($saved['gross_salary']);
                $amount['basic'] = ps_number($saved['basic']);
                $amount['hra'] = ps_number($saved['hra']);
                $source = 'saved_salary';
            } else {
                $amount = ps_tds_salary_history_amounts($db, $companyId, $employee, $monthDates);
                $source = 'salary_history_estimate';
            }
        } else {
            /* Future month: approved salary history, including any revision date. */
            $amount = ps_tds_salary_history_amounts($db, $companyId, $employee, $monthDates);
            $source = 'salary_history_estimate';
        }

        $projection['annual_gross'] += $amount['gross'];
        $projection['annual_basic'] += $amount['basic'];
        $projection['annual_hra'] += $amount['hra'];
        $projection['months'][] = array(
            'month' => $monthDates['key'],
            'gross' => round($amount['gross'], 2),
            'basic' => round($amount['basic'], 2),
            'hra' => round($amount['hra'], 2),
            'source' => $source
        );
    }

    $projection['annual_gross'] = round($projection['annual_gross'], 2);
    $projection['annual_basic'] = round($projection['annual_basic'], 2);
    $projection['annual_hra'] = round($projection['annual_hra'], 2);
    return $projection;
}

function ps_tds_monthly_amount(
    $db,
    $companyId,
    $empSno,
    $salaryDate,
    $setting,
    $annualTax,
    $externalTdsCredit
) {
    $externalTdsCredit = ps_number($externalTdsCredit);

    if (
        empty($setting['tax_financial_year'])
        || !preg_match(
            '/^[0-9]{4}-[0-9]{2}$/',
            $setting['tax_financial_year']
        )
    ) {
        return round(
            max(0, $annualTax - $externalTdsCredit) / 12,
            2
        );
    }

    $startYear = (int)substr(
        $setting['tax_financial_year'],
        0,
        4
    );

    $financialStart = $startYear . '-04-01';
    $financialEnd = ($startYear + 1) . '-03-31';

    $previousMonthEnd = date(
        'Y-m-d',
        strtotime(
            date('Y-m-01', strtotime($salaryDate))
            . ' -1 day'
        )
    );

    $alreadyPaid = ps_one($db, "
        SELECT COALESCE(SUM(tds),0) AS total_tds
        FROM salary
        WHERE company_id='" . (int)$_SESSION['company_id'] . "'
          AND emp_sno='" . (int)$empSno . "'
          AND date >= '" . ps_sql($db, $financialStart) . "'
          AND date <= '" . ps_sql($db, $previousMonthEnd) . "'
    ");

    $systemTdsPaid = ps_number(
        isset($alreadyPaid['total_tds'])
            ? $alreadyPaid['total_tds']
            : 0
    );

    $totalTdsPaid =
        $systemTdsPaid
        + $externalTdsCredit;

    $remainingTax = max(
        0,
        ps_number($annualTax) - $totalTdsPaid
    );

    if ($setting['tds_deduct_from'] === 'manual') {
        return 0;
    }

    if ($setting['tds_deduct_from'] === 'current_month') {
        return round($remainingTax, 2);
    }

    $monthsLeft = 0;

    for (
        $month = date('Y-m-01', strtotime($salaryDate));
        $month <= $financialEnd;
        $month = date(
            'Y-m-01',
            strtotime($month . ' +1 month')
        )
    ) {
        $monthsLeft++;
    }

    return $monthsLeft > 0
        ? round($remainingTax / $monthsLeft, 2)
        : round($remainingTax, 2);
}


function ps_tds_recovery_details(
    $db,
    $companyId,
    $empSno,
    $salaryDate,
    $setting,
    $annualTax,
    $externalTdsCredit
) {

    $details = array(
        'tds_deducted_till_date' => 0,
        'balance_tds' => round(ps_number($annualTax), 2),
        'remaining_months' => 0
    );

    if (
        empty($setting['tax_financial_year']) ||
        !preg_match('/^[0-9]{4}-[0-9]{2}$/', $setting['tax_financial_year'])
    ) {
        return $details;
    }

    $startYear = (int)substr($setting['tax_financial_year'], 0, 4);
    $financialStart = $startYear . '-04-01';
    $financialEnd = ($startYear + 1) . '-03-31';

    $previousMonthEnd = date(
        'Y-m-d',
        strtotime(date('Y-m-01', strtotime($salaryDate)) . ' -1 day')
    );

    $paidRow = ps_one($db, "
        SELECT COALESCE(SUM(tds), 0) AS total_tds
        FROM salary
        WHERE company_id='" . (int)$_SESSION['company_id'] . "'
          AND emp_sno='" . (int)$empSno . "'
          AND date >= '" . ps_sql($db, $financialStart) . "'
          AND date <= '" . ps_sql($db, $previousMonthEnd) . "'
    ");

    $alreadyDeducted = ps_number(
        isset($paidRow['total_tds']) ? $paidRow['total_tds'] : 0
    );
	
	$externalTdsCredit = ps_number($externalTdsCredit);

$totalDeductedTillDate =
    $alreadyDeducted
    + $externalTdsCredit;

    $monthsLeft = 0;

    for (
        $monthDate = date('Y-m-01', strtotime($salaryDate));
        $monthDate <= $financialEnd;
        $monthDate = date('Y-m-01', strtotime($monthDate . ' +1 month'))
    ) {
        $monthsLeft++;
    }

   $details['tds_deducted_till_date'] = round(
    $totalDeductedTillDate,
    2
);

$details['balance_tds'] = round(
    max(
        0,
        ps_number($annualTax)
        - $totalDeductedTillDate
    ),
    2
);
	
	
    $details['remaining_months'] = $monthsLeft;

    return $details;
}



function ps_save_salary_tds_details(
    $db,
    $salarySno,
    $companyId,
    $empSno,
    $tdsDetails
) {

    $salarySno = (int)$salarySno;
    $companyId = (int)$_SESSION['company_id'];
    $empSno = (int)$empSno;

    if ($salarySno <= 0 || $companyId <= 0 || $empSno <= 0) {
        return false;
    }

    $financialYear = isset($tdsDetails['financial_year'])
        ? $tdsDetails['financial_year']
        : '';

    /*
     * Salary table se FY ka saved month-wise TDS snapshot.
     * Current salary record is point par already save ho chuka hoga.
     */
    $monthWiseTds = array(
        'apr' => 0, 'may' => 0, 'jun' => 0, 'jul' => 0,
        'aug' => 0, 'sep' => 0, 'oct' => 0, 'nov' => 0,
        'dec' => 0, 'jan' => 0, 'feb' => 0, 'mar' => 0
    );

    if (preg_match('/^[0-9]{4}-[0-9]{2}$/', $financialYear)) {

        $startYear = (int)substr($financialYear, 0, 4);
        $financialStart = $startYear . '-04-01';
        $financialEnd = ($startYear + 1) . '-03-31';

        $tdsRows = ps_rows($db, "
            SELECT
                MONTH(date) AS salary_month,
                COALESCE(SUM(tds), 0) AS tds_amount
            FROM salary
            WHERE company_id='" . $companyId . "'
              AND emp_sno='" . $empSno . "'
              AND date >= '" . ps_sql($db, $financialStart) . "'
              AND date <= '" . ps_sql($db, $financialEnd) . "'
            GROUP BY MONTH(date)
        ");

        $monthMap = array(
            4 => 'apr', 5 => 'may', 6 => 'jun', 7 => 'jul',
            8 => 'aug', 9 => 'sep', 10 => 'oct', 11 => 'nov',
            12 => 'dec', 1 => 'jan', 2 => 'feb', 3 => 'mar'
        );

        foreach ($tdsRows as $tdsRow) {
            $monthNo = (int)$tdsRow['salary_month'];

            if (isset($monthMap[$monthNo])) {
                $monthWiseTds[$monthMap[$monthNo]] = round(
                    ps_number($tdsRow['tds_amount']),
                    2
                );
            }
        }
    }

    $tdsPaidMonthsJson = ps_sql(
        $db,
        json_encode($monthWiseTds)
    );

    $sql = "
        INSERT INTO salary_tds_details SET

            salary_sno='" . $salarySno . "',
            company_id='" . $companyId . "',
            emp_sno='" . $empSno . "',

            financial_year='" . ps_sql($db, $financialYear) . "',
            tax_regime='" . ps_sql($db, isset($tdsDetails['regime']) ? $tdsDetails['regime'] : '') . "',
            declaration_used='" . ps_sql($db, isset($tdsDetails['declaration_used']) ? $tdsDetails['declaration_used'] : 'No') . "',

            annual_salary='" . ps_number(isset($tdsDetails['annual_salary']) ? $tdsDetails['annual_salary'] : 0) . "',
            annual_basic='" . ps_number(isset($tdsDetails['annual_basic']) ? $tdsDetails['annual_basic'] : 0) . "',
            annual_hra_received='" . ps_number(isset($tdsDetails['annual_hra_received']) ? $tdsDetails['annual_hra_received'] : 0) . "',
            annual_other_earnings='" . ps_number(isset($tdsDetails['annual_other_earnings']) ? $tdsDetails['annual_other_earnings'] : 0) . "',

            section_10_exemption='" . ps_number(isset($tdsDetails['section_10_exemption']) ? $tdsDetails['section_10_exemption'] : 0) . "',
            previous_employer_income='" . ps_number(isset($tdsDetails['previous_employer_income']) ? $tdsDetails['previous_employer_income'] : 0) . "',
            other_income='" . ps_number(isset($tdsDetails['other_income']) ? $tdsDetails['other_income'] : 0) . "',

            standard_deduction='" . ps_number(isset($tdsDetails['standard_deduction']) ? $tdsDetails['standard_deduction'] : 0) . "',
            deduction_80c='" . ps_number(isset($tdsDetails['deduction_80c']) ? $tdsDetails['deduction_80c'] : 0) . "',
            deduction_80d_self='" . ps_number(isset($tdsDetails['deduction_80d_self']) ? $tdsDetails['deduction_80d_self'] : 0) . "',
            deduction_80d_parents='" . ps_number(isset($tdsDetails['deduction_80d_parents']) ? $tdsDetails['deduction_80d_parents'] : 0) . "',
            deduction_80ee='" . ps_number(isset($tdsDetails['deduction_80ee']) ? $tdsDetails['deduction_80ee'] : 0) . "',
            nps_deduction='" . ps_number(isset($tdsDetails['nps_deduction']) ? $tdsDetails['nps_deduction'] : 0) . "',
            home_loan_interest_deduction='" . ps_number(isset($tdsDetails['home_loan_interest_deduction']) ? $tdsDetails['home_loan_interest_deduction'] : 0) . "',
            chapter_via_deduction='" . ps_number(isset($tdsDetails['chapter_via_deduction']) ? $tdsDetails['chapter_via_deduction'] : 0) . "',

            annual_taxable_income='" . ps_number(isset($tdsDetails['annual_taxable_income']) ? $tdsDetails['annual_taxable_income'] : 0) . "',
            tax_before_rebate='" . ps_number(isset($tdsDetails['tax_before_rebate']) ? $tdsDetails['tax_before_rebate'] : 0) . "',
            rebate_amount='" . ps_number(isset($tdsDetails['rebate_amount']) ? $tdsDetails['rebate_amount'] : 0) . "',
            surcharge_amount='" . ps_number(isset($tdsDetails['surcharge_amount']) ? $tdsDetails['surcharge_amount'] : 0) . "',
            cess_amount='" . ps_number(isset($tdsDetails['cess_amount']) ? $tdsDetails['cess_amount'] : 0) . "',

            previous_employer_tds='" . ps_number(isset($tdsDetails['previous_employer_tds']) ? $tdsDetails['previous_employer_tds'] : 0) . "',
            yearly_tds='" . ps_number(isset($tdsDetails['yearly_tds']) ? $tdsDetails['yearly_tds'] : 0) . "',
            tds_deducted_till_date='" . ps_number(isset($tdsDetails['tds_deducted_till_date']) ? $tdsDetails['tds_deducted_till_date'] : 0) . "',
            balance_tds='" . ps_number(isset($tdsDetails['balance_tds']) ? $tdsDetails['balance_tds'] : 0) . "',
            remaining_months='" . (int)(isset($tdsDetails['remaining_months']) ? $tdsDetails['remaining_months'] : 0) . "',
            monthly_tds='" . ps_number(isset($tdsDetails['monthly_tds']) ? $tdsDetails['monthly_tds'] : 0) . "',

            tds_paid_months='" . $tdsPaidMonthsJson . "',
            updated_at=NOW()

        ON DUPLICATE KEY UPDATE

            financial_year=VALUES(financial_year),
            tax_regime=VALUES(tax_regime),
            declaration_used=VALUES(declaration_used),

            annual_salary=VALUES(annual_salary),
            annual_basic=VALUES(annual_basic),
            annual_hra_received=VALUES(annual_hra_received),
            annual_other_earnings=VALUES(annual_other_earnings),

            section_10_exemption=VALUES(section_10_exemption),
            previous_employer_income=VALUES(previous_employer_income),
            other_income=VALUES(other_income),

            standard_deduction=VALUES(standard_deduction),
            deduction_80c=VALUES(deduction_80c),
            deduction_80d_self=VALUES(deduction_80d_self),
            deduction_80d_parents=VALUES(deduction_80d_parents),
            deduction_80ee=VALUES(deduction_80ee),
            nps_deduction=VALUES(nps_deduction),
            home_loan_interest_deduction=VALUES(home_loan_interest_deduction),
            chapter_via_deduction=VALUES(chapter_via_deduction),

            annual_taxable_income=VALUES(annual_taxable_income),
            tax_before_rebate=VALUES(tax_before_rebate),
            rebate_amount=VALUES(rebate_amount),
            surcharge_amount=VALUES(surcharge_amount),
            cess_amount=VALUES(cess_amount),

            previous_employer_tds=VALUES(previous_employer_tds),
            yearly_tds=VALUES(yearly_tds),
            tds_deducted_till_date=VALUES(tds_deducted_till_date),
            balance_tds=VALUES(balance_tds),
            remaining_months=VALUES(remaining_months),
            monthly_tds=VALUES(monthly_tds),

            tds_paid_months=VALUES(tds_paid_months),
            updated_at=NOW()
    ";

    return mysqli_query($db, $sql);
}



/* ================================================================
   PROFESSIONAL TAX
   Finds branch slab first.
   If branch slab is not found, then HO-001 slab is used.
   Salary range is checked using prorated gross salary.
   ================================================================ */

function ps_professional_tax_amount(
    $db,
    $companyId,
    $branchCode,
    $grossSalary,
    $salaryDate,
    $employeeGender
) {
    $companyId = (int) $companyId;
    $branchCode = ps_sql($db, $branchCode);
    $grossSalary = ps_number($grossSalary);
    $salaryDate = ps_sql($db, $salaryDate);
	
	
	$employeeGender = strtolower(
    trim($employeeGender)
	);

	if (
		$employeeGender != "male"
		&& $employeeGender != "female"
	) {
		$employeeGender = "all";
	}

	$employeeGender = ps_sql(
		$db,
		$employeeGender
	);

    $salaryMonth = (int) date("n", strtotime($salaryDate));

    /* First: find slab for employee's own branch */
    $ptSlab = ps_one($db, "
        SELECT *
        FROM payroll_professional_tax_slabs
        WHERE company_id = '$companyId'
          AND branch_code = '$branchCode'
		  AND (
    applicable_gender = '$employeeGender'
    OR applicable_gender = 'all'
)
          AND status = 'active'
          AND effective_from <= '$salaryDate'
          AND (
                effective_to IS NULL
                OR effective_to = ''
                OR effective_to >= '$salaryDate'
              )
          AND salary_from <= '$grossSalary'
          AND (
                salary_to IS NULL
                OR salary_to = ''
                OR salary_to >= '$grossSalary'
              )
       ORDER BY
    CASE
        WHEN applicable_gender = '$employeeGender' THEN 1
        ELSE 2
    END ASC,
    effective_from DESC,
    salary_from DESC,
    id DESC LIMIT 1
    ");

    /*
       Second: if employee branch slab is missing,
       use Head Office (HO-001) slab as default.
    */
    if (empty($ptSlab) && $branchCode != "HO-001") {
        $ptSlab = ps_one($db, "
            SELECT *
            FROM payroll_professional_tax_slabs
            WHERE company_id = '$companyId'
              AND branch_code = 'HO-001'
			  AND (
    applicable_gender = '$employeeGender'
    OR applicable_gender = 'all'
)
              AND status = 'active'
              AND effective_from <= '$salaryDate'
              AND (
                    effective_to IS NULL
                    OR effective_to = ''
                    OR effective_to >= '$salaryDate'
                  )
              AND salary_from <= '$grossSalary'
              AND (
                    salary_to IS NULL
                    OR salary_to = ''
                    OR salary_to >= '$grossSalary'
                  )
           ORDER BY
    CASE
        WHEN applicable_gender = '$employeeGender' THEN 1
        ELSE 2
    END ASC,
    effective_from DESC,
    salary_from DESC,
    id DESC LIMIT 1
        ");
    }

    /* No slab found = no PT deduction */
    if (empty($ptSlab)) {
        return array(
            "amount" => 0,
            "slab" => array(),
            "source_branch" => ""
        );
    }

    /*
       February special amount is used only when entered in master.
       Otherwise normal monthly PT amount is used.
    */
    $professionalTax = ps_number($ptSlab["monthly_pt_amount"]);

    if (
        $salaryMonth == 2
        && $ptSlab["february_pt_amount"] != ""
        && $ptSlab["february_pt_amount"] != null
    ) {
        $professionalTax = ps_number(
            $ptSlab["february_pt_amount"]
        );
    }

    return array(
        "amount" => round($professionalTax, 2),
        "slab" => $ptSlab,
        "source_branch" => $ptSlab["branch_code"]
    );
}



function ps_bonus_minimum_wage(
    $db,
    $companyId,
    $employee,
    $salaryDate
) {
    $result = array(
        'found' => false,
        'basic_amount' => 0,
        'vda_amount' => 0,
        'total_basic_vda' => 0
    );

    $location = isset($employee['location'])
        ? trim($employee['location'])
        : '';

    $skillCategory = isset($employee['skill_category'])
        ? trim($employee['skill_category'])
        : '';

    if ($location === '' || $skillCategory === '') {
        return $result;
    }

    $branch = ps_one($db, "
        SELECT
            state,
            minimum_wage_employment_type,
            minimum_wage_zone
        FROM branch_master
        WHERE company_id='".(int)$_SESSION['company_id']."'
          AND id='".ps_sql($db, $location)."'
        LIMIT 1
    ");

    if (empty($branch)) {
        return $result;
    }

    $state = isset($branch['state'])
        ? trim($branch['state'])
        : '';

    $employmentType = isset(
        $branch['minimum_wage_employment_type']
    )
        ? trim($branch['minimum_wage_employment_type'])
        : '';

    $zone = isset($branch['minimum_wage_zone'])
        ? trim($branch['minimum_wage_zone'])
        : '';

    if (
        $state === ''
        || $employmentType === ''
        || $zone === ''
    ) {
        return $result;
    }

    $minimumWage = ps_one($db, "
        SELECT
            basic_amount,
            vda_amount
        FROM payroll_minimum_wage_master
        WHERE company_id='".(int)$_SESSION['company_id']."'
          AND state_name='".ps_sql($db, $state)."'
          AND employment_type='".ps_sql($db, $employmentType)."'
          AND zone_name='".ps_sql($db, $zone)."'
          AND skill_type='".ps_sql($db, $skillCategory)."'
          AND status=1
          AND verification_status='verified'
          AND effective_from <= '".ps_sql($db, $salaryDate)."'
          AND (
                effective_to IS NULL
                OR effective_to=''
                OR effective_to >= '".ps_sql($db, $salaryDate)."'
          )
        ORDER BY effective_from DESC, sno DESC
        LIMIT 1
    ");

    if (empty($minimumWage)) {
        return $result;
    }

    $result['found'] = true;

    $result['basic_amount'] = ps_number(
        $minimumWage['basic_amount']
    );

    $result['vda_amount'] = ps_number(
        $minimumWage['vda_amount']
    );

    $result['total_basic_vda'] = round(
        $result['basic_amount']
        + $result['vda_amount'],
        2
    );

    return $result;
}

function ps_prepare_salary($db, $company, $employeeId, $year, $month, $manualExtras = array()) {
    /* ============================================================
       STEP 1: Read employee, branch, setting and salary profile
       ============================================================ */
	   
	   
	   
    $dates = ps_month_dates($year, $month);
    $employee = ps_one($db, "SELECT * FROM employee WHERE sno='".(int)$employeeId."'
        AND company ='".$company."' LIMIT 1");
    if (empty($employee)) return array('error'=>'Employee not found.');
	
	/*
 * Full month dates salary proration ke liye rahengi.
 * Active dates attendance / weekly off / leave calculation ke liye.
 */
$activeDates = ps_employee_active_dates($dates, $employee);

    $branchCode = ps_employee_branch_code($db, $companyId, $employee);
    // $setting = ps_payroll_setting($db, $companyId, $branchCode, $dates['end']);
    // if (empty($setting)) return array('error'=>'Active Payroll Settings are missing for '.$branchCode.' and HO-001.');

    // $profile = ps_formula_profile($db, $companyId, $branchCode, $dates['end']);
	
	
	$setting = ps_payroll_setting(
    $db,
    $companyId,
    $branchCode,
    $dates['end']
);

if (empty($setting)) {
    return array(
        'error' => 'Active Payroll Settings are missing for ' .
        $branchCode . ' and HO-001.'
    );
}

/*
| Employee shift applies only if an active assignment exists
| for the salary month. Otherwise branch Payroll Settings remain active.
*/
$employeeShift = ps_employee_shift(
    $db,
    $companyId,
    $employee['sno'],
    $dates['end']
);

$setting = ps_apply_employee_shift(
    $setting,
    $employeeShift
);

$profile = ps_formula_profile(
    $db,
    $companyId,
    $branchCode,
    $dates['end']
);
	
	
    if (empty($profile)) return array('error'=>'Active Salary Formula Profile is missing for '.$branchCode.' and HO-001.');

    $history = ps_salary_history($db, $companyId, $employee, $dates['end']);
    if (empty($history)) return array('error'=>'Approved Salary Structure is missing for this employee and salary month.');

    /* ============================================================
       STEP 2: Read attendance, holidays, leave and manual amounts
       ============================================================ */
    $personal = ps_employee_salary_setting($db, $companyId, $employee['sno']);
$weeklyOff = $personal['weekly_off'] !== ''
    ? $personal['weekly_off']
    : $setting['weekly_off'];
	
	
    $weekoffDates = ps_weekoff_dates($year, $month, $weeklyOff);

/*
 * Joining date se pehle ke weekly offs remove honge.
 * Example: Join date 28 Sep hai, to 27 Sep Sunday count nahi hoga.
 */
foreach ($weekoffDates as $weekoffDate => $weekoffValue) {
    if (
        $weekoffDate < $activeDates['start']
        || $weekoffDate > $activeDates['end']
    ) {
        unset($weekoffDates[$weekoffDate]);
    }
}

/* Joining date ke baad wale company holidays hi count honge. */
$holidayDates = ps_company_holiday_dates(
    $db,
    $companyId,
    $employee['location'],
    $activeDates
);

/* Attendance, leave aur sandwich sirf active employment period ka. */
$attendance = ps_attendance_summary(
    $db,
    $companyId,
    $employee['eid'],
    $activeDates,
    $setting,
    $personal['inc_late'],
    $weekoffDates,
    $holidayDates
);

$leaves = ps_approved_leave_summary(
    $db,
    $companyId,
    $employee,
    $activeDates,
    $weekoffDates,
    $holidayDates
);

$sandwich = ps_sandwich_summary(
    $activeDates,
    $attendance,
    $weekoffDates,
    $holidayDates,
    $setting
);
	
	
	
    $flags = ps_employee_flags($db, $companyId, $employee['sno']);
    $extra = ps_extra_values($db, $companyId, $employee['sno'], $dates['key']);
    foreach (array('incentive','arrears','performance_sharing','other_deduction') as $extraKey) {
        if (array_key_exists($extraKey, $manualExtras) && is_numeric($manualExtras[$extraKey])) {
            $extra[$extraKey] = (float)$manualExtras[$extraKey];
        }
    }

    /* ============================================================
       STEP 3: Calculate regular paid days and unpaid days
       ============================================================ */
    $weeklyOffCount = php8_count($weekoffDates);
    $holidayCount = 0;
    foreach ($holidayDates as $holidayDate => $holidayName) {
        if (!isset($weekoffDates[$holidayDate])) {
            $holidayCount++;
        }
    }
    $present = $attendance['present_days'] + $attendance['half_days'];
    $attendancePaidDays = 0;
    foreach ($attendance['day_values'] as $attendanceDate => $attendanceValue) {
        if (!isset($weekoffDates[$attendanceDate]) && !isset($holidayDates[$attendanceDate])) {
            $attendancePaidDays += $attendanceValue;
        }
    }

    /*
     * Attendance Mode
     * - working_hours and punch_time currently use the same daily calculation.
     * - monthly_hours checks total regular working minutes for the full month.
     */
    $attendanceMode = strtolower(trim(isset($setting['attendance_mode']) ? $setting['attendance_mode'] : 'working_hours'));
    if ($attendanceMode === 'punch_time') {
        $attendanceMode = 'working_hours'; /* Current requested behaviour. */
    }

    $shiftInMinutes = ps_time_to_minutes(
    isset($setting['Punch_in']) ? $setting['Punch_in'] : ''
);

$shiftOutMinutes = ps_time_to_minutes(
    isset($setting['Punch_out']) ? $setting['Punch_out'] : ''
);

$requiredMinutesPerDay = isset($setting['shift_working_minutes'])
    ? (int)$setting['shift_working_minutes']
    : 0;

if ($requiredMinutesPerDay <= 0) {

    if ($shiftInMinutes < 0 || $shiftOutMinutes < 0) {
        $requiredMinutesPerDay = 540;
    } else {
        $requiredMinutesPerDay = $shiftOutMinutes - $shiftInMinutes;

        if ($requiredMinutesPerDay <= 0) {
            $requiredMinutesPerDay += 1440;
        }
    }
}

$requiredMinutesPerDay = max(1, (int)$requiredMinutesPerDay);

   $employmentCalendarDays = $activeDates['days'];

$regularWorkingDays = max(
    0,
    $employmentCalendarDays - $weeklyOffCount - $holidayCount
);
    $monthlyRequiredMinutes = 0;
    $monthlyWorkedMinutes = 0;

    if ($attendanceMode === 'monthly_hours') {
        $monthlyRequiredMinutes = $regularWorkingDays * $requiredMinutesPerDay;
        $monthlyWorkedMinutes = ps_number($attendance['regular_work_minutes']);

        $attendancePaidDays = $requiredMinutesPerDay > 0
            ? min($regularWorkingDays, $monthlyWorkedMinutes / $requiredMinutesPerDay)
            : 0;

        /*
         * Monthly hours can make the month complete, but late-rule half days
         * still apply separately so extra hours cannot bypass that policy.
         */
        $lateRuleHalfDays = ps_number($attendance['late_early_half_days'])
            + ps_number($attendance['after_11_half_days']);
        $attendancePaidDays = max(0, $attendancePaidDays - $lateRuleHalfDays);
        $attendancePaidDays = round($attendancePaidDays, 2);
    }

    $fixedSalary = $personal['fixed_salary'] || strtolower($setting['atten_set']) === 'no';
    $regularPaidDays = $fixedSalary
    ? $employmentCalendarDays
    : min(
        $employmentCalendarDays,
        $attendancePaidDays
        + $weeklyOffCount
        + $holidayCount
        + $leaves['paid_leave']
    );

    /* Sandwich policy can reduce even fixed monthly salary because it is a payroll policy. */
    $regularPaidDays = max(0, $regularPaidDays - $sandwich['sandwich_unpaid_days']);
   $unpaidDays = max(0, $employmentCalendarDays - $regularPaidDays);
	
	/* Date-wise unpaid days proof */
$unpaidDateProof = array();

$currentDate = $activeDates['start'];

while ($currentDate <= $activeDates['end']) {

    /* Weekly off aur company holiday paid hote hain */
    if (
        isset($weekoffDates[$currentDate])
        || isset($holidayDates[$currentDate])
    ) {
        $currentDate = date(
            'Y-m-d',
            strtotime($currentDate . ' +1 day')
        );
        continue;
    }

    $attendanceValue = 0;

    if (isset($attendance['day_values'][$currentDate])) {
        $attendanceValue =
            (float)$attendance['day_values'][$currentDate];
    }

    /* Approved paid leave, for example: 07-Aug CL */
    $paidLeaveValue = 0;

    if (isset($leaves['paid_date_values'][$currentDate])) {
        $paidLeaveValue =
            (float)$leaves['paid_date_values'][$currentDate];
    }

    /* Leave approved hai, but balance nahi bacha.
       Example: 29-Aug HD-CL = 0.5 unpaid */
    $unpaidLeaveValue = 0;

    if (isset($leaves['unpaid_date_values'][$currentDate])) {
        $unpaidLeaveValue =
            (float)$leaves['unpaid_date_values'][$currentDate];
    }

    if ($unpaidLeaveValue > 0) {
        $unpaidDateProof[] = array(
            'date' => $currentDate,
            'unpaid_day' => $unpaidLeaveValue,
            'reason' => 'Approved leave but leave balance is not available'
        );

        $currentDate = date(
            'Y-m-d',
            strtotime($currentDate . ' +1 day')
        );
        continue;
    }

    /* Attendance + paid leave, maximum one paid day */
    $totalPaidForDate = min(
        1,
        $attendanceValue + $paidLeaveValue
    );

    if ($totalPaidForDate < 1) {

        $unpaidForDate =
            round(1 - $totalPaidForDate, 2);

        if ($paidLeaveValue > 0) {
            $unpaidReason =
                'Partly covered by approved paid leave';
        } elseif ($attendanceValue > 0) {
            $unpaidReason =
                'Half day attendance';
        } else {
            $unpaidReason =
                'No attendance and no approved paid leave';
        }

        $unpaidDateProof[] = array(
            'date' => $currentDate,
            'unpaid_day' => $unpaidForDate,
            'reason' => $unpaidReason
        );
    }

    $currentDate = date(
        'Y-m-d',
        strtotime($currentDate . ' +1 day')
    );
}

/* Sandwich policy proof: these dates are normally paid off dates, but become unpaid. */
foreach ($sandwich['sandwich_dates'] as $sandwichDate => $isSandwichDate) {
    $unpaidDateProof[] = array(
        'date' => $sandwichDate,
        'unpaid_day' => 1,
        'reason' => 'Sandwich policy: off / holiday between two no-attendance working days'
    );
}



    $payRatio = $dates['days'] > 0 ? $regularPaidDays / $dates['days'] : 0;

    /* ============================================================
       STEP 4: Calculate overtime and off-day work payment

       Overtime is added only after regular net salary calculation.
       It does not change Gross, PF, ESI, CTC or regular paid days.
       ============================================================ */
    /*
| Same shift working hours used for overtime calculation.
| This also works correctly for 12-hour and night shifts.
*/
$targetMinutes = max(1, (int)$requiredMinutesPerDay);
    $overtimeMultiplier = ps_number($setting['late_early_amt1']);
    if ($overtimeMultiplier <= 0) {
        $overtimeMultiplier = 1;
    }
    $overtimePaidHours = 0;
    $overtimeDays = 0;
    $overtimePayment = 0;
    $overtimeBreakup = array();
    $weeklyOffWorkDays = 0;
    $weeklyOffWorkPayment = 0;
    $weeklyOffWorkBreakup = array();
    $historyPeriods = ps_salary_history_periods($db, $companyId, $employee, $dates);
    if (empty($historyPeriods)) $historyPeriods[] = $history;

    /*
     * Weekly off / company holiday is already a paid day in regular salary.
     * If employee actually works on that date, pay one additional day amount.
     * A full attendance pays one day; half-day attendance pays half day.
     */
    foreach ($attendance['day_values'] as $workedOffDate => $workedOffDayValue) {
        if (!isset($weekoffDates[$workedOffDate]) && !isset($holidayDates[$workedOffDate])) {
            continue;
        }

        $offDayHistory = $history;
        foreach ($historyPeriods as $historyPeriod) {
            $periodStart = $historyPeriod['effective_from'];
            $periodEnd = !empty($historyPeriod['effective_to']) ? $historyPeriod['effective_to'] : '9999-12-31';
            if ($workedOffDate >= $periodStart && $workedOffDate <= $periodEnd) {
                $offDayHistory = $historyPeriod;
                break;
            }
        }

        $offDayType = isset($weekoffDates[$workedOffDate]) && isset($holidayDates[$workedOffDate])
            ? 'Weekly Off + Company Holiday'
            : (isset($weekoffDates[$workedOffDate]) ? 'Weekly Off Worked' : 'Company Holiday Worked');

        $dailyGrossForOffDay = $dates['days'] > 0
            ? ps_number($offDayHistory['gross_monthly_salary']) / $dates['days']
            : 0;

        $offDayAmount = round($dailyGrossForOffDay * ps_number($workedOffDayValue), 2);
        $weeklyOffWorkDays += ps_number($workedOffDayValue);
        $weeklyOffWorkPayment += $offDayAmount;

        $weeklyOffWorkBreakup[] = array(
            'date' => $workedOffDate,
            'type' => $offDayType,
            'paid_days' => ps_number($workedOffDayValue),
            'amount' => $offDayAmount
        );
    }

    if (!empty($personal['inc_extra']) && $attendance['overtime_hours'] > 0 && $overtimeMultiplier > 0) {
        foreach ($attendance['overtime_by_date'] as $overtimeDate => $rawOvertimeHours) {
            $overtimeHistory = $history;
            foreach ($historyPeriods as $historyPeriod) {
                $periodStart = $historyPeriod['effective_from'];
                $periodEnd = !empty($historyPeriod['effective_to']) ? $historyPeriod['effective_to'] : '9999-12-31';
                if ($overtimeDate >= $periodStart && $overtimeDate <= $periodEnd) {
                    $overtimeHistory = $historyPeriod;
                    break;
                }
            }
            $paidHoursForDate = round(ps_number($rawOvertimeHours) * $overtimeMultiplier, 2);
            $paidDaysForDate = ($paidHoursForDate * 60) / $targetMinutes;
            $dailyGrossForDate = $dates['days'] > 0 ? ps_number($overtimeHistory['gross_monthly_salary']) / $dates['days'] : 0;
            $amountForDate = round($dailyGrossForDate * $paidDaysForDate, 2);
            $overtimePaidHours += $paidHoursForDate;
            $overtimeDays += $paidDaysForDate;
            $overtimePayment += $amountForDate;
           $dateOvertime = isset($attendance['overtime_details'][$overtimeDate])
    ? $attendance['overtime_details'][$overtimeDate]
    : array();

$overtimeBreakup[] = array(
    'date' => $overtimeDate,

    'worked_minutes' => isset($dateOvertime['worked_minutes'])
        ? $dateOvertime['worked_minutes'] : 0,

    'required_minutes' => isset($dateOvertime['required_minutes'])
        ? $dateOvertime['required_minutes'] : 0,

    'extra_minutes' => isset($dateOvertime['extra_minutes'])
        ? $dateOvertime['extra_minutes'] : 0,

    'extra_hours' => isset($dateOvertime['extra_hours'])
        ? $dateOvertime['extra_hours'] : 0,

    'salary_history_sno' => $overtimeHistory['sno'],
    'paid_hours' => $paidHoursForDate,
    'amount' => $amountForDate
);
        }
    }
    $overtimePaidHours = round($overtimePaidHours, 2);
    $overtimeDays = round($overtimeDays, 4);
    $overtimePayment = round($overtimePayment, 2);
    $weeklyOffWorkDays = round($weeklyOffWorkDays, 2);
    $weeklyOffWorkPayment = round($weeklyOffWorkPayment, 2);
    $paidDays = round($regularPaidDays, 2);

    /* ============================================================
       STEP 5: Create salary component amounts after paid-day proration
       These keys must match component_code in formula rule table.
       ============================================================ */
    $amounts = array(
        'basic_salary'=>ps_number($history['basic_salary']) * $payRatio,
		'vda'=>ps_number(isset($history['vda']) ? $history['vda'] : 0) * $payRatio,
        'hra'=>ps_number($history['hra_amount']) * $payRatio,
        'education_allowance'=>ps_number($history['education_allowance_amount']) * $payRatio,
        'transport_allowance'=>ps_number($history['transport_allowance']) * $payRatio,
        'medical_allowance'=>ps_number($history['medical_allowance']) * $payRatio,
        'compensatory_allowance'=>ps_number($history['compensatory_allowance']) * $payRatio,
        'advance_bonus'=>ps_number($history['advance_bonus']) * $payRatio,
        'insurance_allowance'=>ps_number($history['insurance']) * $payRatio,
        'other_allowance'=>ps_number($history['other_allowance']) * $payRatio,
        'mobile_allowance'=>ps_number($history['mobile_allowance']) * $payRatio,
        'incentive'=>$extra['incentive'],
        'performance_sharing'=>$extra['performance_sharing'],
        'arrears'=>$extra['arrears'],
        'overtime_payment'=>0,
        'other_deduction'=>$extra['other_deduction'],
        'leave_deduction'=>0,
        'loan_deduction'=>0,
        'professional_tax'=>0
    );
    $rules = ps_formula_rules($db, $profile['id']);
    $gross = ps_sum_rules($rules, 'gross', $amounts);
    $amounts['gross_salary'] = $gross;

    /* ============================================================
       STEP 6: Calculate PF, ESI, welfare and TDS deductions

       PF / ESI rule used below:
       1. Original monthly gross is checked against the saved limit.
       2. If original gross is above the limit, saved fixed amount is
          paid-days prorated.
       3. If original gross is within the limit, formula base is used
          with the saved percentage.
       Employee amount reduces Net Salary.
       Employer amount is only added in CTC.
       ============================================================ */
    $pfBase = ps_sum_rules($rules, 'pf_employee', $amounts);
    $esiBase = ps_sum_rules($rules, 'esi_employee', $amounts);
    $employerPfBase = ps_sum_rules($rules, 'pf_employer', $amounts);
    $employerEsiBase = ps_sum_rules($rules, 'esi_employer', $amounts);

    /*
       This is the employee's fixed monthly gross from salary history.
       It is not reduced because of unpaid days.
       Example: salary is 25,000 but paid-days gross is 20,161.
       We compare 25,000 with the PF/ESI limit.
    */
    $originalMonthlyGross = ps_number($history['gross_monthly_salary']);

    /* Fixed PF/ESI amount is reduced according to paid days. */
    $fixedAmountPayableRatio = $dates['days'] > 0
        ? $regularPaidDays / $dates['days']
        : 0;

    /* ---------------- Employee PF: deduct from Net Salary ---------------- */
    $employeePf = 0;
    if ($flags['include_pf'] && ps_yes($setting['pf_setting'])) {
        $employeePfGrossLimit = ps_number($setting['PF_val']);
        $employeePfFixedAmount = ps_number($setting['pf_amount_limit']);

        if ($employeePfGrossLimit > 0 && $originalMonthlyGross > $employeePfGrossLimit) {
            /* Above PF limit: fixed PF amount, prorated by paid days. */
            $employeePf = round($employeePfFixedAmount * $fixedAmountPayableRatio, 2);
        } else {
            /* Within PF limit: PF formula base multiplied by PF percentage. */
            $employeePf = round($pfBase * ps_number($setting['pf_per']) / 100, 2);
        }
    }

    /* ---------------- Employee ESI: deduct from Net Salary ---------------- */
    $employeeEsi = 0;
    if ($flags['include_esi'] && ps_yes($setting['esi_setting'])) {
        $employeeEsiGrossLimit = ps_number($setting['esi']);
        $employeeEsiFixedAmount = ps_number($setting['esi_amount_limit']);

        if ($employeeEsiGrossLimit > 0 && $originalMonthlyGross > $employeeEsiGrossLimit) {
            /* Above ESI limit: fixed ESI amount, prorated by paid days. */
            $employeeEsi = round($employeeEsiFixedAmount * $fixedAmountPayableRatio, 2);
        } else {
            /* Within ESI limit: ESI formula base multiplied by ESI percentage. */
            $employeeEsi = round($esiBase * ps_number($setting['esi_per']) / 100, 2);
        }
    }

    /* ---------------- Employer PF: add only in CTC ---------------- */
    $employerPf = 0;
    if ($flags['include_pf'] && ps_yes($setting['pf_setting'])) {
        $employerPfGrossLimit = ps_number($setting['grs_lmt_emplr_pf']);
        $employerPfFixedAmount = ps_number($setting['emplr_pf_limit']);

        if ($employerPfGrossLimit > 0 && $originalMonthlyGross > $employerPfGrossLimit) {
            /* Above PF limit: fixed employer PF amount, prorated by paid days. */
            $employerPf = round($employerPfFixedAmount * $fixedAmountPayableRatio, 2);
        } else {
            /* Within PF limit: employer PF formula base multiplied by percentage. */
            $employerPf = round($employerPfBase * ps_number($setting['emplr_pf_per']) / 100, 2);
        }
    }

    /* ---------------- Employer ESI: add only in CTC ---------------- */
    $employerEsi = 0;
    if ($flags['include_esi'] && ps_yes($setting['esi_setting'])) {
        $employerEsiGrossLimit = ps_number($setting['grs_lmt_emplr_esi']);
        $employerEsiFixedAmount = ps_number($setting['emplr_esi_limit']);

        if ($employerEsiGrossLimit > 0 && $originalMonthlyGross > $employerEsiGrossLimit) {
            /* Above ESI limit: fixed employer ESI amount, prorated by paid days. */
            $employerEsi = round($employerEsiFixedAmount * $fixedAmountPayableRatio, 2);
        } else {
            /* Within ESI limit: employer ESI formula base multiplied by percentage. */
            $employerEsi = round($employerEsiBase * ps_number($setting['emplr_esi_per']) / 100, 2);
        }
    }

    /* ============================================================
       Labour Welfare Fund (LWF)

       HLW = Yes is compulsory before any LWF is calculated.

       If monthly prorated gross is above salary_threshold:
       - Employee: fixed emp_welf_amt (example 35)
       - Employer: fixed emplr_welf_amt (example 70)

       If monthly prorated gross is salary_threshold or below:
       - Employee: gross x employee_percentage
       - Employer: exactly 2 x employee contribution

       Employee welfare is deducted from Net Salary.
       Employer welfare is added only in CTC.
       ============================================================ */
    $employeeWelfare = 0;
    $employerWelfare = 0;

    if (strtolower(trim($employee['hlw'])) === 'yes') {
        $welfareSalaryThreshold = ps_number($setting['salary_threshold']);
        $welfareEmployeePercentage = ps_number($setting['employee_percentage']);

        if ($welfareSalaryThreshold > 0 && $gross > $welfareSalaryThreshold) {
            /* Above threshold: use fixed employee and employer amounts. */
            $employeeWelfare = ps_number($setting['emp_welf_amt']);
            $employerWelfare = ps_number($setting['emplr_welf_amt']);
        } else {
            /* At or below threshold: use percentage and employer is double. */
            $employeeWelfare = round($gross * $welfareEmployeePercentage / 100, 2);
            $employerWelfare = round($employeeWelfare * 2, 2);
        }
    }
    $adminCharges = round($employerPfBase * ps_number($setting['admin_charges']) / 100, 2);
	
	
	
	$minimumWageForBonus = ps_bonus_minimum_wage(
    $db,
    $companyId,
    $employee,
    $dates['end']
	);


	/* ============================================================
   Employer Bonus Provision
   This is employer cost only. It does not reduce Net Salary.
   ============================================================ */

$employerBonusProvision = 0;

$fullMonthBonusBase = ps_number(
    $history['basic_salary']
);

$paidMonthBonusBase = ps_number(
    $amounts['basic_salary']
);

if (
    isset($setting['bonus_wage_base'])
    && $setting['bonus_wage_base'] === 'basic_vda'
) {
    $fullMonthBonusBase += ps_number(
        isset($history['vda']) ? $history['vda'] : 0
    );

    $paidMonthBonusBase += ps_number(
        isset($amounts['vda']) ? $amounts['vda'] : 0
    );
}

if (
    ps_yes($setting['bonus_applicable'])
    && $regularPaidDays > 0
) {
    $bonusEligibilityCeiling = ps_number(
        $setting['bonus_eligibility_ceiling']
    );

    $bonusCalculationCeiling = ps_number(
        $setting['bonus_calculation_ceiling']
    );
	
	/*
| When enabled, Bonus Act calculation ceiling will use
| higher of configured ceiling or applicable minimum Basic + VDA.
*/
if (
    ps_yes($setting['bonus_use_minimum_wage'])
    && !empty($minimumWageForBonus['found'])
    && ps_number($minimumWageForBonus['total_basic_vda'])
        > $bonusCalculationCeiling
) {
    $bonusCalculationCeiling = ps_number(
        $minimumWageForBonus['total_basic_vda']
    );
}

    $bonusRate = ps_number(
        $setting['bonus_min_rate']
    );

    $bonusProvisionFloor = ps_number(
        $setting['bonus_monthly_provision_floor']
    );

    /*
     * Eligibility is checked from full monthly Basic/VDA,
     * not from paid-days prorated value.
     */
    $isBonusEligible =
        $bonusEligibilityCeiling <= 0
        || $fullMonthBonusBase <= $bonusEligibilityCeiling;

    if ($isBonusEligible) {
        /*
         * Bonus is calculated on paid-days salary.
         * Ceiling is also paid-days prorated.
         */
        $bonusBaseForCalculation = $paidMonthBonusBase;

        if ($bonusCalculationCeiling > 0) {
            $proratedBonusCeiling =
                $bonusCalculationCeiling * $payRatio;

            $bonusBaseForCalculation = min(
                $bonusBaseForCalculation,
                $proratedBonusCeiling
            );
        }

        $employerBonusProvision = round(
            $bonusBaseForCalculation
            * $bonusRate
            / 100,
            2
        );

        /*
         * Example:
         * Floor = ₹100, paid ratio = 15/30
         * Minimum provision = ₹50
         */
        $proratedBonusFloor =
            $bonusProvisionFloor * $payRatio;

        if (
            $proratedBonusFloor > 0
            && $employerBonusProvision < $proratedBonusFloor
        ) {
            $employerBonusProvision = round(
                $proratedBonusFloor,
                2
            );
        }
    }
}





/* ============================================================
   Gratuity Monthly Provision
   This is employer cost only. It does not reduce Net Salary.
   ============================================================ */

$gratuityProvision = 0;

if (
    ps_yes($setting['gratuity_applicable'])
    && $setting['gratuity_provision_method']
        === 'monthly_provision'
    && $regularPaidDays > 0
) {
    $isGratuityProvisionAllowed = true;

    /*
     * If company selects "After Eligibility Completion",
     * gratuity provision starts only after service years complete.
     */
    if (
        $setting['gratuity_provision_start']
            === 'after_eligibility'
        && !empty($employee['join_date'])
    ) {
        $minimumServiceYears = ps_number(
            $setting['gratuity_min_service_years']
        );

        $eligibleFromDate = date(
            'Y-m-d',
            strtotime(
                $employee['join_date']
                . ' +'
                . $minimumServiceYears
                . ' years'
            )
        );

        if ($dates['end'] < $eligibleFromDate) {
            $isGratuityProvisionAllowed = false;
        }
    }

    if ($isGratuityProvisionAllowed) {
        $gratuityWageBase = ps_number(
            $amounts['basic_salary']
        );

        if (
            isset($setting['gratuity_wage_base'])
            && $setting['gratuity_wage_base']
                === 'basic_vda'
        ) {
            $gratuityWageBase += ps_number(
                isset($amounts['vda'])
                    ? $amounts['vda']
                    : 0
            );
        }

        $gratuityDays = ps_number(
            $setting['gratuity_days_per_year']
        );

        $gratuityDivisor = ps_number(
            $setting['gratuity_divisor']
        );

        if (
            $gratuityWageBase > 0
            && $gratuityDays > 0
            && $gratuityDivisor > 0
        ) {
            $gratuityProvision = round(
                (
                    $gratuityWageBase
                    * $gratuityDays
                    / $gratuityDivisor
                )
                / 12,
                2
            );
        }
    }
}

/* ================================================================
   Professional Tax deduction
   Gross salary range is checked from PT slab master.
   Employee branch slab is used first; HO-001 is fallback.
   ================================================================ */

$professionalTaxData = ps_professional_tax_amount(
    $db,
    $companyId,
    $branchCode,
    $gross,
    $dates["end"],
    isset($employee["gender"])
        ? $employee["gender"]
        : ""
);

$professionalTax = $professionalTaxData["amount"];
    $tds = 0;

    /* Default details are returned to salary_add_final.php for display/debug. */
    $tdsDetails = array(
        'regime' => $setting['tds_default_regime'] === 'old' ? 'old' : 'new',
        'declaration_used' => 'No',
        'annual_salary' => 0,
        'annual_basic' => 0,
        'annual_hra_received' => 0,
        'projection_months' => array(),
        'previous_employer_income' => 0,
        'other_income' => 0,
        'standard_deduction' => 0,
        'old_regime_deductions' => 0,
		'nps_deduction' => 0,
'home_loan_interest_deduction' => 0,
'hra_exemption' => 0,
        'annual_taxable_income' => 0,
        'tax_before_rebate' => 0,
        'rebate_amount' => 0,
        'cess_amount' => 0,
        'previous_employer_tds' => 0,
        'yearly_tds' => 0,
        'monthly_tds' => 0
    );

    if ($flags['include_tds'] && strtolower($setting['tds_set']) === 'yes') {

        /* First take company/branch default. */
        $regime = $setting['tds_default_regime'] === 'old' ? 'old' : 'new';

        /* Then check whether this employee has an approved FY declaration. */
        $tdsDeclaration = ps_employee_tds_declaration(
            $db,
            $companyId,
            $employee['sno'],
            $setting['tax_financial_year']
        );

        $declarationUsed = !empty($tdsDeclaration)
            && ps_number($tdsDeclaration['tds_applicable']) == 1;
			
			
			$tdsOpeningBalance = ps_employee_tds_opening_balance(
    $db,
    $companyId,
    $employee['sno'],
    $setting['tax_financial_year']
);

$openingGrossSalary = !empty($tdsOpeningBalance)
    ? ps_number($tdsOpeningBalance['opening_gross_salary'])
    : 0;

$openingTdsDeducted = !empty($tdsOpeningBalance)
    ? ps_number($tdsOpeningBalance['opening_tds_deducted'])
    : 0;

$openingPayrollFrom = !empty($tdsOpeningBalance)
    ? $tdsOpeningBalance['payroll_from_date']
    : '';

$openingPayrollTo = !empty($tdsOpeningBalance)
    ? $tdsOpeningBalance['payroll_to_date']
    : '';

        if ($declarationUsed) {
            $regime = $tdsDeclaration['tax_regime'] === 'old' ? 'old' : 'new';
        }
		elseif (
    !empty($tdsOpeningBalance)
    && isset($tdsOpeningBalance['tax_regime'])
) {
    $regime = $tdsOpeningBalance['tax_regime'] === 'old'
        ? 'old'
        : 'new';
}

        /*
           Build FY income month by month:
           - Previous saved salary = actual amount
           - Current selected month = live preview
           - Missing/future month = approved salary history estimate
        */
        $tdsProjection = ps_tds_annual_projection(
            $db,
            $companyId,
            $employee,
            $setting,
            $dates,
            array(
                'gross' => $gross,
                'basic' => $amounts['basic_salary'],
                'hra' => $amounts['hra']
            )
        );

        $annualSalary = $tdsProjection['annual_gross'];

/*
| Example:
| Projection ne April–August ka estimated salary add kiya hoga.
| Opening balance mein April–August ka actual gross already available hai.
| Isliye estimate minus karke actual opening gross add kar rahe hain.
*/
if (
    !empty($tdsOpeningBalance)
    && $openingPayrollFrom != ''
    && $openingPayrollTo != ''
) {
    $projectedOpeningGross =
        ps_tds_projection_gross_between(
            $tdsProjection['months'],
            $openingPayrollFrom,
            $openingPayrollTo
        );

    $annualSalary = round(
        max(
            0,
            $annualSalary
            - $projectedOpeningGross
            + $openingGrossSalary
        ),
        2
    );
}
        $annualBasic = $tdsProjection['annual_basic'];
        $annualHraReceived = $tdsProjection['annual_hra'];
        $previousEmployerIncome = $declarationUsed
            ? ps_number($tdsDeclaration['previous_employer_income']) : 0;
        $otherIncome = $declarationUsed
            ? ps_number($tdsDeclaration['other_income']) : 0;
        $previousEmployerTds = $declarationUsed
            ? ps_number($tdsDeclaration['previous_employer_tds']) : 0;

        $standardDeduction = $regime === 'old'
            ? ps_number($setting['tds_standard_deduction_old'])
            : ps_number($setting['tds_standard_deduction_new']);

        /*
           Only Old Regime allows these declaration deductions.
           Each amount is capped from payroll_settings, not from page input.
        */
$oldRegimeDeductions = 0;

$deduction80C = 0;
$deduction80DSelf = 0;
$deduction80DParents = 0;
$deduction80EE = 0;
$npsDeduction = 0;
$homeLoanInterestDeduction = 0;
$hraExemption = 0;

if ($declarationUsed && $regime === 'old') {

    /*
    |--------------------------------------------------------------
    | 80C Deduction
    |--------------------------------------------------------------
    */
    $deduction80C = min(
        ps_number($tdsDeclaration['section_80c_amount']),
        ps_number($setting['max_c'])
    );

    /*
    |--------------------------------------------------------------
    | 80D Self Deduction
    |--------------------------------------------------------------
    */
    $deduction80DSelf = min(
        ps_number($tdsDeclaration['section_80d_self_amount']),
        ps_number($setting['max_d'])
    );

    /*
    |--------------------------------------------------------------
    | 80D Parents Deduction
    |--------------------------------------------------------------
    */
    $deduction80DParents = min(
        ps_number($tdsDeclaration['section_80d_parents_amount']),
        ps_number($setting['max_d1'])
    );

    /*
    |--------------------------------------------------------------
    | 80EE Home Loan Deduction
    |--------------------------------------------------------------
    */
    $deduction80EE = min(
        ps_number($tdsDeclaration['section_80ee_amount']),
        ps_number($setting['max_ee'])
    );

    /*
    |--------------------------------------------------------------
    | NPS Deduction
    |
    | Employee declaration vs payroll setting limit:
    | whichever is lower will be deducted.
    |--------------------------------------------------------------
    */
    $npsDeduction = min(
        ps_number($tdsDeclaration['nps_amount']),
        isset($setting['tds_nps_limit'])
            ? ps_number($setting['tds_nps_limit'])
            : 0
    );

    /*
    |--------------------------------------------------------------
    | Home Loan Interest Deduction
    |--------------------------------------------------------------
    */
    $homeLoanInterestDeduction = min(
        ps_number($tdsDeclaration['home_loan_interest']),
        isset($setting['tds_home_loan_interest_limit'])
            ? ps_number($setting['tds_home_loan_interest_limit'])
            : 0
    );

    /*
    |--------------------------------------------------------------
    | HRA Exemption
    |
    | Lowest of:
    | 1. Actual annual HRA received
    | 2. Annual rent - 10% of annual basic
    | 3. 50% basic for Metro / 40% basic for Non-Metro
    |--------------------------------------------------------------
    */
    $annualRentPaid = ps_number($tdsDeclaration['annual_rent_paid']);

    $hraRentMinusBasic = $annualRentPaid - ($annualBasic * 10 / 100);

    if ($hraRentMinusBasic < 0) {
        $hraRentMinusBasic = 0;
    }

    $hraCityType = isset($setting['tds_hra_city_type'])
        ? $setting['tds_hra_city_type']
        : 'non_metro';

    if ($hraCityType == 'metro') {
        $hraBasicLimit = $annualBasic * 50 / 100;
    } else {
        $hraBasicLimit = $annualBasic * 40 / 100;
    }

    $hraExemption = min(
        $annualHraReceived,
        $hraRentMinusBasic,
        $hraBasicLimit
    );

    if ($hraExemption < 0) {
        $hraExemption = 0;
    }

    /*
    |--------------------------------------------------------------
    | Final Old Regime Deductions
    |--------------------------------------------------------------
    */
    $oldRegimeDeductions =
        $deduction80C
        + $deduction80DSelf
        + $deduction80DParents
        + $deduction80EE
        + $npsDeduction
        + $homeLoanInterestDeduction
        + $hraExemption;
}
		
		

        $annualTaxable = max(0,
            $annualSalary
            + $previousEmployerIncome
            + $otherIncome
            - $standardDeduction
            - $oldRegimeDeductions
        );

        $taxBeforeRebate = ps_tds_tax(
            $db,
            $companyId,
            $branchCode,
            $setting['tax_financial_year'],
            $regime,
            $annualTaxable
        );


		// echo '<pre>';

// print_r(array(
    // 'branch_used_for_salary' => $branchCode,
    // 'salary_month_end' => $dates['end'],

    // 'selected_setting_sno' => isset($setting['sno']) ? $setting['sno'] : '',
    // 'selected_setting_branch' => isset($setting['branch_code']) ? $setting['branch_code'] : '',
    // 'setting_effective_from' => isset($setting['effective_from']) ? $setting['effective_from'] : '',
    // 'setting_effective_to' => isset($setting['effective_to']) ? $setting['effective_to'] : '',

    // 'regime_used' => $regime,
    // 'annual_taxable_income' => $annualTaxable,
    // 'tax_before_rebate' => $taxBeforeRebate,

    // 'new_regime_rebate_limit_used' => isset($setting['tds_rebate_limit_new'])
        // ? $setting['tds_rebate_limit_new'] : 'NOT FOUND',

    // 'new_regime_rebate_amount_used' => isset($setting['tds_rebate_amount_new'])
        // ? $setting['tds_rebate_amount_new'] : 'NOT FOUND'
// ));

// echo '</pre>';
// exit;


        $rebateAmount = 0;
        if ($annualTaxable <= ps_number($setting['tds_rebate_limit_'.$regime])) {
            $rebateAmount = min(
                $taxBeforeRebate,
                ps_number($setting['tds_rebate_amount_'.$regime])
            );
        }

        $taxAfterRebate = max(0, $taxBeforeRebate - $rebateAmount);
		
		// echo '<pre>';

// print_r(array(
    // 'tax_before_rebate' => $taxBeforeRebate,
    // 'old_rebate_income_limit' => $setting['tds_rebate_limit_old'],
    // 'old_rebate_max_amount' => $setting['tds_rebate_amount_old'],
    // 'annual_taxable_income' => $annualTaxable,
    // 'actual_rebate_applied' => $rebateAmount,
    // 'tax_after_rebate' => $taxAfterRebate,
    // 'cess_amount' => $cessAmount,
    // 'final_yearly_tds' => $annualTax,
    // 'monthly_tds' => $tds
// ));

// echo '</pre>';
// exit;

        $cessAmount = $taxAfterRebate * ps_number($setting['tds_cess_percent']) / 100;
        $annualTax = max(
    0,
    $taxAfterRebate + $cessAmount
);

/*
| Declaration previous employer TDS + old payroll software TDS.
| Same amount dono jagah fill mat karna, warna double credit ho jayega.
*/
$totalPreviousTdsCredit =
    $previousEmployerTds
    + $openingTdsDeducted;

       $tds = ps_tds_monthly_amount(
    $db,
    $companyId,
    $employee['sno'],
    $dates['end'],
    $setting,
    $annualTax,
    $totalPreviousTdsCredit
);
		
		
		$tdsRecovery = ps_tds_recovery_details(
    $db,
    $companyId,
    $employee['sno'],
    $dates['end'],
    $setting,
    $annualTax,
    $totalPreviousTdsCredit
);



$annualOtherEarnings = max(
    0,
    $annualSalary - $annualBasic - $annualHraReceived
);

$tdsDetails = array(
    'financial_year' => $setting['tax_financial_year'],
    'regime' => $regime,
    'declaration_used' => $declarationUsed ? 'Yes' : 'No',

    /* Projected income */
    'annual_salary' => round($annualSalary, 2),
    'annual_basic' => round($annualBasic, 2),
    'annual_hra_received' => round($annualHraReceived, 2),
    'annual_other_earnings' => round($annualOtherEarnings, 2),
    'projection_months' => $tdsProjection['months'],

    /* Exemptions / other income */
    'section_10_exemption' => round($hraExemption, 2),
    'hra_exemption' => round($hraExemption, 2),
    'previous_employer_income' => round($previousEmployerIncome, 2),
    'other_income' => round($otherIncome, 2),

    /* Deductions */
    'standard_deduction' => round($standardDeduction, 2),
    'deduction_80c' => round($deduction80C, 2),
    'deduction_80d_self' => round($deduction80DSelf, 2),
    'deduction_80d_parents' => round($deduction80DParents, 2),
    'deduction_80ee' => round($deduction80EE, 2),
    'nps_deduction' => round($npsDeduction, 2),
    'home_loan_interest_deduction' => round($homeLoanInterestDeduction, 2),
    'chapter_via_deduction' => round(
        $oldRegimeDeductions - $hraExemption,
        2
    ),
    'old_regime_deductions' => round($oldRegimeDeductions, 2),

    /* Tax calculation */
    'annual_taxable_income' => round($annualTaxable, 2),
    'tax_before_rebate' => round($taxBeforeRebate, 2),
    'rebate_amount' => round($rebateAmount, 2),
    'surcharge_amount' => 0,
    'cess_amount' => round($cessAmount, 2),
    'previous_employer_tds' => round(
    $totalPreviousTdsCredit,
    2
),
    'yearly_tds' => round($annualTax, 2),

    /* Recovery */
    'tds_deducted_till_date' => round(
        $tdsRecovery['tds_deducted_till_date'],
        2
    ),
    'balance_tds' => round($tdsRecovery['balance_tds'], 2),
    'remaining_months' => (int)$tdsRecovery['remaining_months'],
    'monthly_tds' => round($tds, 2)
);
    }

    /* ============================================================
       STEP 7: Calculate formula-based net salary and final net salary
       ============================================================ */
    $amounts['employee_pf'] = $employeePf;
    $amounts['employee_esi'] = $employeeEsi;
    $amounts['employee_welfare'] = $employeeWelfare;
	$amounts['professional_tax'] = $professionalTax;
    $amounts['tds'] = $tds;
    $netBeforeOvertime = ps_sum_rules($rules, 'net_salary', $amounts);
    $net = round($netBeforeOvertime + $overtimePayment + $weeklyOffWorkPayment, 2);
    $amounts['employer_pf'] = $employerPf;
    $amounts['employer_esi'] = $employerEsi;
    $amounts['employer_welfare'] = $employerWelfare;
    $amounts['pf_admin_charge'] = $adminCharges;
	$amounts['employer_bonus_provision'] = $employerBonusProvision;
	$amounts['gratuity'] = $gratuityProvision;
    $ctc = ps_sum_rules($rules, 'ctc', $amounts);
    $amounts['overtime_payment'] = $overtimePayment;
    $amounts['weekly_off_work_payment'] = $weeklyOffWorkPayment;

    /* ============================================================
       STEP 8: Return every value needed by salary_add_final.php
       ============================================================ */
    return array(
        'employee'=>$employee, 'history'=>$history, 'setting'=>$setting, 'profile'=>$profile,'applied_shift'=>$employeeShift,
        'branch_code'=>$branchCode, 'dates'=>$dates, 'attendance'=>$attendance, 'leaves'=>$leaves,
        'flags'=>$flags, 'salary_setting'=>$personal, 'amounts'=>$amounts, 'tds_details'=>$tdsDetails,
        'gross_salary'=>$gross, 'net_salary'=>$net, 'net_salary_before_overtime'=>$netBeforeOvertime, 'ctc'=>$ctc,
        'total_deduction'=>round($gross - $netBeforeOvertime, 2), 'paid_days'=>round($paidDays, 2),
        'unpaid_days'=>round($unpaidDays, 2), 'unpaid_date_proof' => $unpaidDateProof,'weekly_off_days'=>$weeklyOffCount,
        'regular_paid_days'=>round($regularPaidDays, 2),
        'attendance_mode'=>$attendanceMode,
        'regular_working_days'=>$regularWorkingDays,
        'required_minutes_per_day'=>$requiredMinutesPerDay,
        'monthly_required_minutes'=>$monthlyRequiredMinutes,
        'monthly_worked_minutes'=>$monthlyWorkedMinutes,
        'sandwich'=>$sandwich,
        'overtime_paid_hours'=>$overtimePaidHours, 'overtime_days'=>$overtimeDays,
        'overtime_breakup'=>$overtimeBreakup,
        'weekly_off_work_days'=>$weeklyOffWorkDays,
        'weekly_off_work_payment'=>$weeklyOffWorkPayment,
        'weekly_off_work_breakup'=>$weeklyOffWorkBreakup,
        'overtime_raw_hours'=>round($attendance['raw_overtime_hours'], 2),
        'overtime_multiplier'=>$overtimeMultiplier,
        'holiday_days'=>$holidayCount, 'holiday_dates'=>$holidayDates
    );
}
?>
