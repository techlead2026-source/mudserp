<?PHP require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php'); 

if ($val == 1) {
    visited($_SERVER['REMOTE_ADDR'], 'Visited:Human Resource/Manage Attendance and Ivr detail', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
	 // For Weekly Off / Company Holidays
         $qrytrans = "select attance_setting,weekly_off,Punch_in,Punch_out,attendance_mode from public_settings where company='" . $_SESSION['company'] . "'";
        $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
        while ($rowtrans = mysql_fetch_array($rstrans)) {
            $attance_setting = $rowtrans['attance_setting'];
            $company_punch_in = $rowtrans['Punch_in'];
            $company_punch_out = $rowtrans['Punch_out'];
            $attendance_mode = $rowtrans['attendance_mode'];
            $weekly_off = $rowtrans['weekly_off'];
        }
		
		$company_in_ts  = strtotime($company_punch_in);
		$company_out_ts = strtotime($company_punch_out);
				
		// Total company working time
		$company_work_seconds = $company_out_ts - $company_in_ts;
		$company_work_hours   = round($company_work_seconds / 3600, 2);
		

        // Employee and month filters for the day-wise attendance report.
        $company_id_filter = (int) $_SESSION['company_id'];
        $company_name_filter = mysqli_real_escape_string($conn, $_SESSION['company']);

        $selectedMonth = isset($_GET['month']) ? (int) $_GET['month'] : (int) date('n');
        $selectedYear = isset($_GET['year']) ? (int) $_GET['year'] : (int) date('Y');

        if ($selectedMonth < 1 || $selectedMonth > 12) {
            $selectedMonth = (int) date('n');
        }
        if ($selectedYear < 2000 || $selectedYear > 2100) {
            $selectedYear = (int) date('Y');
        }

        $selectedEmpCode = isset($_GET['empcode']) ? trim($_GET['empcode']) : '';
        $selectedEmpName = isset($_GET['empname']) ? trim($_GET['empname']) : '';
        $reportKeyword = '';
        if (isset($_REQUEST['c_search']) && isset($_REQUEST['keyword'])) {
            $reportKeyword = trim($_REQUEST['keyword']);
        }

        $monthStart = sprintf('%04d-%02d-01', $selectedYear, $selectedMonth);
        $nextMonthStart = date('Y-m-01', strtotime($monthStart . ' +1 month'));
        $monthEnd = date('Y-m-d', strtotime($nextMonthStart . ' -1 day'));
        $daysInMonth = (int) date('t', strtotime($monthStart));

        // Keep the existing employee picker used by the Add Attendance modal.
        $qrytra = "SELECT name, eid FROM employee
                   WHERE eid <> '' 
						 AND status NOT IN ('Resigned', 'Terminated', '')
						 AND company = '" . $company_name_filter . "'
                   ORDER BY name";
        $rstr = mysqli_query($conn, $qrytra) or die(mysqli_error($conn));
        $emp_name = '';
        while ($rst = mysqli_fetch_assoc($rstr)) {
            $emp_name .= '<option value="' . htmlspecialchars($rst['eid'], ENT_QUOTES, 'UTF-8') . '">' .
                         htmlspecialchars($rst['name'], ENT_QUOTES, 'UTF-8') . ' (' .
                         htmlspecialchars($rst['eid'], ENT_QUOTES, 'UTF-8') . ')</option>';
        }

        // All active employees remain available in both report filter dropdowns.
        $activeEmployeeWhere = "company = '" . $company_name_filter . "'
                                AND eid <> ''
                                AND status NOT IN ('Resigned', 'Terminated', '')";

        $filterEmployeeQuery = "SELECT eid, name
                                FROM employee
                                WHERE " . $activeEmployeeWhere . "
                                ORDER BY name, eid";
        $filterEmployeeResult = mysqli_query($conn, $filterEmployeeQuery) or die(mysqli_error($conn));

        $ecode = '';
        $employee = '';
        while ($filterEmployeeRow = mysqli_fetch_assoc($filterEmployeeResult)) {
            $safeCode = htmlspecialchars($filterEmployeeRow['eid'], ENT_QUOTES, 'UTF-8');
            $safeName = htmlspecialchars($filterEmployeeRow['name'], ENT_QUOTES, 'UTF-8');
            $selectedCodeAttr = ($filterEmployeeRow['eid'] == $selectedEmpCode) ? ' selected="selected"' : '';
            $selectedNameAttr = ($filterEmployeeRow['name'] == $selectedEmpName) ? ' selected="selected"' : '';

            $ecode .= '<option value="' . $safeCode . '"' . $selectedCodeAttr . '>' . $safeCode . '</option>';
            $employee .= '<option value="' . $safeName . '"' . $selectedNameAttr . '>' . $safeName . '</option>';
        }

        // Apply the selected code/name only to the report rows, not the dropdown option lists.
        $employeeWhere = $activeEmployeeWhere;
        if ($selectedEmpCode !== '') {
            $employeeWhere .= " AND eid = '" . mysqli_real_escape_string($conn, $selectedEmpCode) . "'";
        }
        if ($selectedEmpName !== '') {
            $employeeWhere .= " AND name = '" . mysqli_real_escape_string($conn, $selectedEmpName) . "'";
        }
        if ($reportKeyword !== '') {
            $keywordEsc = mysqli_real_escape_string($conn, $reportKeyword);
            $employeeWhere .= " AND (eid LIKE '%" . $keywordEsc . "%' OR name LIKE '%" . $keywordEsc . "%')";
        }

        $employeeQuery = "SELECT eid, name, sno, designation
                          FROM employee
                          WHERE " . $employeeWhere . "
                          ORDER BY name, eid";
        $employeeResult = mysqli_query($conn, $employeeQuery) or die(mysqli_error($conn));

        $reportEmployees = array();
        $employeeIds = array();
        while ($employeeRow = mysqli_fetch_assoc($employeeResult)) {
            $reportEmployees[] = $employeeRow;
            $employeeIds[] = $employeeRow['eid'];
        }

        $employeeIdsSql = '';
        if (php8_count($employeeIds) > 0) {
            $quotedEmployeeIds = array();
            foreach ($employeeIds as $employeeId) {
                $quotedEmployeeIds[] = "'" . mysqli_real_escape_string($conn, $employeeId) . "'";
            }
            $employeeIdsSql = implode(',', $quotedEmployeeIds);
        }

        // Keep existing attendance summary calculations scoped to selected month and employees.
        $aaa = "company_id = '" . $company_id_filter . "'
                AND date >= '" . $monthStart . "'
                AND date < '" . $nextMonthStart . "'";
        if ($employeeIdsSql !== '') {
            $aaa .= " AND empid IN (" . $employeeIdsSql . ")";
        } else {
            $aaa .= " AND 1 = 0";
        }

    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /*-------------*/
    include_once("head.php");        /*----------*/
    /*-------------*/
    include_once("header.php");     /*----------*/
    /*-------------*/
    include_once("sidebar.php");     /*----------*/
    //==============================================================// 

?>

    <!----------------------- Start : Your page Content ----------------------->


    <style>
        .mar_btm {
            margin-bottom: 0px;
        }
    </style>
    <html>

    <head>

    </head>

    <body>


    </body>

    </html>
    <div style="min-height: 903px;" class="content-wrapper">
       

        <section class="content-header">
            <h1>Attendance Management & Talk Time </h1>
		</section>

    <!--Search Section Starts Here-->
    <section class="tab-info">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <form class="mart15" method="GET" action="attendance_ivr.php">
                        <div class="col-md-2 no-padd-rht">
                            <div class="form-group">
                                <select class="form-control select2" name="empcode" id="empcode">
                                    <option value="">-Employee Code-</option>
                                    <?php echo $ecode; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 no-padd-rht">
                            <div class="form-group">
                                <select class="form-control select2" name="empname" id="empname">
                                    <option value="">-Employee Name-</option>
                                    <?php echo $employee; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 no-padd-rht">
                            <div class="form-group">
                                <select class="form-control" name="month" id="month">
                                    <?php
                                    for ($monthOption = 1; $monthOption <= 12; $monthOption++) {
                                        $monthValue = sprintf('%02d', $monthOption);
                                        $monthLabel = date('F', mktime(0, 0, 0, $monthOption, 1));
                                        $monthSelected = ($monthOption == $selectedMonth) ? 'selected="selected"' : '';
                                        echo '<option value="' . $monthValue . '" ' . $monthSelected . '>' . $monthLabel . '</option>';
                                    }
                                    ?>
                                </select> 
                            </div>
                        </div>
                        <div class="col-md-2 no-padd-rht">
                            <div class="form-group">
                                <select class="form-control" name="year" id="year">
                                    <?php
                                    $currentYearOption = (int) date('Y');
                                    for ($yearOption = $currentYearOption - 7; $yearOption <= $currentYearOption + 1; $yearOption++) {
                                        $yearSelected = ($yearOption == $selectedYear) ? 'selected="selected"' : '';
                                        echo '<option value="' . $yearOption . '" ' . $yearSelected . '>' . $yearOption . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="submit" name="filter" value="Search" class="btn blue">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <!--Search Section Ends Here-->


    <!--------Table Section Start----->
    <section class="tab-info">
        <div class="container-fluid">
            <div class="row">

                <div id="home" class="tab-pane fade in active">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-gift"></i>Attendance Management
                                </div>
                                <div class="tools pull-right">

                                        <!---------------------Total Attendance Hrs---------------------------->
                                        <?php
										$total_seconds = 0;
										$total_working_days = 0;
										$total_punching_days = 0;
										
										$total_hrs_query = "SELECT punch_in, punch_out FROM attendance WHERE $aaa";
										$rs_total_hrs_query = mysqli_query($conn, $total_hrs_query);
										while ($row = mysqli_fetch_assoc($rs_total_hrs_query)) { 
											if (!empty($row['punch_in']) && !empty($row['punch_out'])) { 
												$in = strtotime($row['punch_in']); 
												$out = strtotime($row['punch_out']); 
												if ($out > $in) { 
													$worked_seconds = ($out - $in); 
													$worked_hours = $worked_seconds / 3600;  

													$total_seconds += $worked_seconds;
													
													if ($worked_hours >= 4 && $worked_hours < 8) {
														$total_punching_days += 0.5;
													}elseif ($worked_hours >= 8) {
														$total_punching_days += 1;
													}else{
													}
													
													if ($worked_hours >= 8) { 
														$total_working_days += 1; 
													} elseif ($worked_hours >= 4) { 
														$total_working_days += 0.5; 
													} 
												} 
											} 
										}
										
										
										
											
											
											$emp_work_hours = round($total_seconds/3600,2);
											
											$total_working_seconds = $total_working_days* $company_work_seconds;
											$short_seconds = $total_working_seconds - $total_seconds;
											$short_hours = $short_seconds/3600; 
											
											// Derived attendance from hours
											$calculatedAttendance = $emp_work_hours / 9;

											// HARD CAP by punching days
											
											$finalAttendance = min($calculatedAttendance, $total_punching_days);
											 round($finalAttendance,2);
                                        ?>
                                        <!---------------------- Total Attance Hrs #END---------------------------->
                                    <span > Total Working Days: 
									 <?php // echo  round($total_working_days,2); ?>
									 <?=  round($finalAttendance,2);?>
                                    </span>
									
									<?php 
									$total_working_mins = "SELECT SUM(work_minute) as total_mins FROM attendance WHERE $aaa";
									$rs_total_working_mins = mysqli_query($conn, $total_working_mins);
									$row = mysqli_fetch_assoc($rs_total_working_mins);
									$total_minutes = $row['total_mins'] ? $row['total_mins'] : 0;
									$total_hours = floor($total_minutes / 60);
									$remaining_minutes = $total_minutes % 60;
									$total_working_time = sprintf("%02d:%02d", $total_hours, $remaining_minutes);
									?>
                                   |
									 <span > Total Working Hrs: 
									 <?php echo $total_working_time; ?>
                                    </span>
									<?php if($short_hours > 0){?>
									|
									 <span > Short Working Hrs: 
									 <?=   round($short_hours,2)?>
                                    </span>
									<?php } ?>
									
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>

                                </div>
                            </div>
                            <!----Close Portlet Title--->


                            <div class="portlet-body" style="display: block;">
                                <div class="table-scrollable" style="overflow-x:scroll;">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>sno</th>
                                                <th>Emp Id</th>
                                                <th>Name</th>
                                                <th>Designation</th>
                                                <th>Date</th>
                                                <th>Punch-in</th>
                                                <th>Punch-out</th>
                                                <th>Work Hour</th>
                                                <th>Answered Calls</th>
                                                <th>Missed Calls</th>
                                                <th>Talk Time</th>
                                                <th>Action</th>

                                            </tr>
                                        </thead>
                                        <tbody>


                                        <?php
                                        $pageSize = 31;
                                        $reportRows = array();
                                        $attendanceByKey = array();
                                        $ivrByKey = array();

                                        if (php8_count($employeeIds) > 0) {
                                            $attendanceQuery = "
                                                SELECT *
                                                FROM attendance
                                                WHERE company_id = '" . $company_id_filter . "'
                                                  AND date >= '" . $monthStart . "'
                                                  AND date < '" . $nextMonthStart . "'
                                                  AND empid IN (" . $employeeIdsSql . ")
                                                ORDER BY date ASC, id ASC
                                            ";
                                            $attendanceResult = mysqli_query($conn, $attendanceQuery) or die(mysqli_error($conn));
                                            while ($attendanceRow = mysqli_fetch_assoc($attendanceResult)) {
                                                $attendanceKey = $attendanceRow['empid'] . '|' . $attendanceRow['date'];
                                                if (!isset($attendanceByKey[$attendanceKey])) {
                                                    $attendanceByKey[$attendanceKey] = $attendanceRow;
                                                }
                                            }

                                            $ivrQuery = "
                                                SELECT
                                                    u.userid,
                                                    DATE(t.test_date) AS ivr_date,
                                                    SUM(
                                                        CASE
                                                            WHEN LOWER(TRIM(t.call_status)) = 'answered'
                                                            THEN GREATEST(COALESCE(t.duration, 0), 0)
                                                            ELSE 0
                                                        END
                                                    ) AS total_duration_seconds,
                                                    SUM(
                                                        CASE
                                                            WHEN LOWER(TRIM(t.call_status)) = 'answered'
                                                            THEN 1
                                                            ELSE 0
                                                        END
                                                    ) AS answered_calls,
                                                    SUM(
                                                        CASE
                                                            WHEN LOWER(TRIM(t.call_status)) = 'missed'
                                                            THEN 1
                                                            ELSE 0
                                                        END
                                                    ) AS missed_calls
                                                FROM user u
                                                INNER JOIN tbl_tata_ivr t
                                                    ON t.company_id = u.company_id
                                                   AND (
                                                        t.test = TRIM(u.ivr_mobile)
                                                        OR t.exective_no = TRIM(u.ivr_mobile)
                                                   )
                                                WHERE u.company_id = '" . $company_id_filter . "'
                                                  AND u.userid IN (" . $employeeIdsSql . ")
                                                  AND u.ivr_mobile IS NOT NULL
                                                  AND TRIM(u.ivr_mobile) <> ''
                                                  AND t.test_date >= '" . $monthStart . "'
                                                  AND t.test_date < '" . $nextMonthStart . "'
                                                GROUP BY u.userid, DATE(t.test_date)
                                            ";
                                            $ivrResult = mysqli_query($conn, $ivrQuery) or die(mysqli_error($conn));
                                            while ($ivrRow = mysqli_fetch_assoc($ivrResult)) {
                                                $ivrKey = $ivrRow['userid'] . '|' . $ivrRow['ivr_date'];
                                                $ivrByKey[$ivrKey] = $ivrRow;
                                            }

                                            foreach ($reportEmployees as $reportEmployee) {
                                                for ($dayNumber = 1; $dayNumber <= $daysInMonth; $dayNumber++) {
                                                    $reportDate = sprintf(
                                                        '%04d-%02d-%02d',
                                                        $selectedYear,
                                                        $selectedMonth,
                                                        $dayNumber
                                                    );
                                                    $reportKey = $reportEmployee['eid'] . '|' . $reportDate;
                                                    $reportRows[] = array(
                                                        'employee' => $reportEmployee,
                                                        'date' => $reportDate,
                                                        'attendance' => isset($attendanceByKey[$reportKey]) ? $attendanceByKey[$reportKey] : null,
                                                        'ivr' => isset($ivrByKey[$reportKey]) ? $ivrByKey[$reportKey] : null
                                                    );
                                                }
                                            }
                                        }

                                        $a = php8_count($reportRows);
                                        $max = max(1, (int) ceil($a / $pageSize));
                                        $p = isset($_GET['p']) ? (int) $_GET['p'] : 1;
                                        if ($p < 1) {
                                            $p = 1;
                                        }
                                        if ($p > $max) {
                                            $p = $max;
                                        }
                                        $s = ($p - 1) * $pageSize;
                                        $pageRows = array_slice($reportRows, $s, $pageSize);

                                        $pageWorkMinutes = 0;
                                        $pageAnsweredCalls = 0;
                                        $pageMissedCalls = 0;
                                        $pageTalkSeconds = 0;
                                        $rowNumber = $s;

                                        foreach ($pageRows as $pageRow) {
                                            $rowNumber++;
                                            $employeeRow = $pageRow['employee'];
                                            $attendanceRow = $pageRow['attendance'];
                                            $ivrRow = $pageRow['ivr'];
                                            $reportDate = $pageRow['date'];

                                            $answeredCalls = $ivrRow ? (int) $ivrRow['answered_calls'] : 0;
                                            $missedCalls = $ivrRow ? (int) $ivrRow['missed_calls'] : 0;
                                            $talkSeconds = $ivrRow ? (int) $ivrRow['total_duration_seconds'] : 0;

                                            $pageAnsweredCalls += $answeredCalls;
                                            $pageMissedCalls += $missedCalls;
                                            $pageTalkSeconds += $talkSeconds;

                                            if ($attendanceRow) {
                                                $workMinutes = isset($attendanceRow['work_minute']) ? (int) $attendanceRow['work_minute'] : 0;
                                                if ($workMinutes <= 0 && !empty($attendanceRow['punch_in']) && !empty($attendanceRow['punch_out'])) {
                                                    $workMinutes = (int) round(abs(strtotime($attendanceRow['punch_out']) - strtotime($attendanceRow['punch_in'])) / 60);
                                                }
                                                $pageWorkMinutes += $workMinutes;
                                            }

                                            $talkHours = floor($talkSeconds / 3600);
                                            $talkMins = floor(($talkSeconds % 3600) / 60);
                                            $talkSecs = $talkSeconds % 60;
                                            $talkTime = sprintf('%02d:%02d:%02d', $talkHours, $talkMins, $talkSecs);

                                            $attendanceId = $attendanceRow ? (int) $attendanceRow['id'] : 0;
                                            $rowToken = $rowNumber;
                                            $safeEmpId = htmlspecialchars($employeeRow['eid'], ENT_QUOTES, 'UTF-8');
                                            $safeEmpName = htmlspecialchars($employeeRow['name'], ENT_QUOTES, 'UTF-8');
                                            $safeDesignation = htmlspecialchars($employeeRow['designation'], ENT_QUOTES, 'UTF-8');
                                            $punchInValue = ($attendanceRow && !empty($attendanceRow['punch_in']))
                                                ? date('H:i', strtotime($attendanceRow['punch_in']))
                                                : '';
                                            $punchOutValue = ($attendanceRow && !empty($attendanceRow['punch_out']))
                                                ? date('H:i', strtotime($attendanceRow['punch_out']))
                                                : '';
                                            $workHourValue = ($attendanceRow && isset($attendanceRow['work_hour']))
                                                ? htmlspecialchars($attendanceRow['work_hour'], ENT_QUOTES, 'UTF-8')
                                                : '';

                                            $pageViewUrl = "emp_calendar.php?s_date=" . date('Y-m', strtotime($reportDate)) .
                                                "-01&emp=" . (int) $employeeRow['sno'] . "&emp_code=" . urlencode($employeeRow['eid']);
                                            $pageViewLogs = "aten_logs.php?s_date=" . urlencode($reportDate) .
                                                "&emp_code=" . urlencode($employeeRow['eid']);
                                            $talkTimeLogs = "talktimelogs.php?s_date=" . urlencode($reportDate) .
                                                "&emp_code=" . urlencode($employeeRow['eid']);

                                            echo '<tr id="row' . $rowToken . '">';
                                            echo '<td>' . $rowNumber . '</td>';
                                            echo '<td>' . $safeEmpId;
                                            if ($attendanceRow) {
                                                echo '<input type="hidden" value="' . $attendanceId . '" id="id' . $rowToken . '">';
                                            }
                                            echo '</td>';
                                            echo '<td>' . $safeEmpName . '</td>';
                                            echo '<td>' . $safeDesignation . '</td>';
                                            echo '<td><input class="wd120" type="date" readonly="readonly" name="date' . $rowToken . '" id="date' . $rowToken . '" value="' . $reportDate . '"></td>';

                                            if ($attendanceRow) {
                                                echo '<td><input class="wd15" type="time" readonly="readonly" name="punch_in' . $rowToken . '" id="punch_in' . $rowToken . '" value="' . $punchInValue . '"></td>';
                                                echo '<td><input class="wd15" type="time" readonly="readonly" name="punch_out' . $rowToken . '" id="punch_out' . $rowToken . '" value="' . $punchOutValue . '"></td>';
                                                echo '<td><span class="wd20" name="work_hour' . $rowToken . '" id="work_hour' . $rowToken . '">' . $workHourValue . '</span></td>';
                                            } else {
                                                echo '<td></td><td></td><td></td>';
                                            } 

                                            echo '<td>' . $answeredCalls . '</td>';
                                            echo '<td>' . $missedCalls . '</td>';
                                            echo '<td>' . $talkTime . '</td>';

                                            echo '<td style="width:120px;">';
                                            
                                            echo '<a href="' . $pageViewUrl . '" class="btn btn-default btn-xs" title="View"><i class="fa fa-eye"></i></a>';
                                            echo '<a href="' . $pageViewLogs . '" class="btn btn-default btn-xs" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-target="#viewlogs" title="Attendance Logs"><i class="fa fa-file-text"></i></a>';
                                            echo '<a href="' . $talkTimeLogs . '" class="btn btn-default btn-xs" data-toggle="modal" data-backdrop="static" data-keyboard="false" data-target="#talktimelogs" title="View Tata IVR Talk Time Logs"><i class="fa fa-history"></i></a>';
                                            echo '</td>';
                                            echo '</tr>';
                                        }

                                        $totalWorkHours = floor($pageWorkMinutes / 60);
                                        $totalWorkRemainder = $pageWorkMinutes % 60;
                                        $totalWorkDisplay = sprintf('%02d:%02d', $totalWorkHours, $totalWorkRemainder);

                                        $totalTalkHours = floor($pageTalkSeconds / 3600);
                                        $totalTalkMinutes = floor(($pageTalkSeconds % 3600) / 60);
                                        $totalTalkRemainder = $pageTalkSeconds % 60;
                                        $totalTalkDisplay = sprintf('%02d:%02d:%02d', $totalTalkHours, $totalTalkMinutes, $totalTalkRemainder);

                                        echo '<tr class="info"><td colspan="7" style="text-align:right;"><strong>Page Total</strong></td>';
                                        echo '<td><strong>' . $totalWorkDisplay . '</strong></td>';
                                        echo '<td><strong>' . $pageAnsweredCalls . '</strong></td>';
                                        echo '<td><strong>' . $pageMissedCalls . '</strong></td>';
                                        echo '<td><strong>' . $totalTalkDisplay . '</strong></td><td></td></tr>';
                                        ?>
                                        </tbody>
                                    </table>

                                </div>
                                <!----Portlet Table --->
								
								
								                        <div class="modal fade" id="viewlogs" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document" style="width: 900px;">
                                        <div class="modal-content">

                                        </div>
                                    </div>
                                </div>
								
								
								
								<!-- Talk Time Logs Modal -->
								<div class="modal fade" id="talktimelogs" tabindex="-1" role="dialog"
									 aria-labelledby="talkTimeLogsLabel" aria-hidden="true">

									<div class="modal-dialog" role="document" style="width: 900px;">
										<div class="modal-content">

										</div>
									</div>
								</div>

                                <div class="row">
                                    <div class="col-md-5 col-sm-12">
                                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                                            <?php
                                            $start = ($a > 0) ? ($s + 1) : 0;
                                            $end = min($s + $pageSize, $a);
                                            echo "Showing " . $start . " to " . $end . " of " . $a . " entries";
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-md-7 col-sm-12">
                                        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                                            <ul style="visibility: visible;" class="pagination">
                                                <?php
                                                $filterParams = array(
                                                    'empcode' => $selectedEmpCode,
                                                    'empname' => $selectedEmpName,
                                                    'month' => sprintf('%02d', $selectedMonth),
                                                    'year' => $selectedYear
                                                );
                                                $pageUrl = 'attendance_ivr.php?';
                                                $filterQuery = http_build_query($filterParams);
                                                $makePageUrl = function ($pageNumber) use ($pageUrl, $filterQuery) {
                                                    return $pageUrl . $filterQuery . '&p=' . (int) $pageNumber;
                                                };

                                                echo "<li class='prev'><a href='" . htmlspecialchars($makePageUrl(1), ENT_QUOTES, 'UTF-8') . "' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
                                                if ($p > 1) {
                                                    echo "<li class='prev'><a href='" . htmlspecialchars($makePageUrl($p - 1), ENT_QUOTES, 'UTF-8') . "' title='Prev'><i class='fa fa-angle-left'></i></a></li>";
                                                }

                                                for ($pageNumber = 1; $pageNumber <= $max; $pageNumber++) {
                                                    if ($pageNumber >= ($p - 4) && $pageNumber <= ($p + 4)) {
                                                        $active = ($pageNumber == $p) ? 'active' : '';
                                                        echo "<li class='" . $active . "'><a href='" .
                                                            htmlspecialchars($makePageUrl($pageNumber), ENT_QUOTES, 'UTF-8') . "'>" .
                                                            $pageNumber . "</a></li>";
                                                    }
                                                }

                                                if ($p < $max) {
                                                    echo "<li class='next'><a href='" . htmlspecialchars($makePageUrl($p + 1), ENT_QUOTES, 'UTF-8') . "' title='Next'><i class='fa fa-angle-right'></i></a></li>";
                                                }
                                                echo "<li class='next'><a href='" . htmlspecialchars($makePageUrl($max), ENT_QUOTES, 'UTF-8') . "' title='Last'><i class='fa fa-angle-double-right'></i></a></li>";
                                                ?>
                                            </ul>
                                        </div>
                                    </div>

                                </div>



                            </div>
                            <!-----Close Portletbody---->


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>






    </div>
    <!----Close Main Height----->
    <?php include_once("footer.php"); ?>
    <script>
        $(function() {
            $('#startdate').datepick({
                dateFormat: 'dd-mm-yyyy'
            });
            $('#startdate').datepick();
            $('#a_date').datepick({
                dateFormat: 'dd-mm-yyyy'
            });
            $('#a_date').datepick();
        });
    </script>
    <!--------------------starts : SELECT  --------------->
    <script src="plugins/ang/select/select2.full.min.js"></script>
    <!---------- Ends : SELECT2 LIST LIBRARY ----------------->

    <script type="text/javascript">
        //----------- STarts : SELECT  ==============
        $(".select2").select2();
        $(function() {
            var data = [
                [{
                    id: 0,
                    text: 'black'
                }, {
                    id: 1,
                    text: 'blue'
                }],
                [{
                    id: 0,
                    text: '9'
                }, {
                    id: 1,
                    text: '10'
                }]
            ];

            $('.select2').select2().on('change', function() {
                $('#value').select2({
                    data: data[$(this).val()]
                });
            }).trigger('change');

        });
        //----------- Ends : SELECT  ================
        //----------- Starts : PF/ESI  ==============

        //----------- Ends : PF/ESI  ==============
    </script>




<?php
    //----------- STarts : SELECT  ==============
    if ($dprt != "") {
        echo '<script>$("#emp_dprt").select2().select2("val","' . $dprt . '");</script>';
    }
    if ($grade != "") {
        echo '<script>$("#emp_grade").select2().select2("val","' . $grade . '");</script>';
    }
    //----------- Ends : SELECT  ================
    ///----------- Main Closing of chklgn
}
?>