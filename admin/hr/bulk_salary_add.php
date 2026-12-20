<!DOCTYPE html>
<?php
include_once('chklogin.php');

// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

if ($val == 1) {
	
$company_id = $_SESSION['company_id'];
$company = $_SESSION['company'];

    // visited(
        // $_SERVER['REMOTE_ADDR'],
        // 'Visited:Account Manager/Payroll/Prepare Salary Page',
        // $_SERVER['REQUEST_URI'],
        // $_SERVER['HTTP_REFERER']
    // );
	visited($_SERVER['REMOTE_ADDR'], 'Visited:Human Resource/Manage Payroll', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
?>
<html lang="en">
<head>
<style>

.table-fix {
    max-height: 450px;
    overflow: auto;
}

/* ===== Sticky header ===== */
.table-fix thead th {
    position: sticky;
    top: 0;
    z-index: 5;
    background: #f4f6f9;
    box-shadow: inset 0 -1px 0 #ddd; /* bottom border */
}

/* ===== 1st column ===== */
.table-fix th:nth-child(1),
.table-fix td:nth-child(1) {
    position: sticky;
    left: 0;
    z-index: 4;
    background: #fff;
    box-shadow: inset -1px 0 0 #ddd; /* right border */
}

/* ===== 2nd column ===== */
.table-fix th:nth-child(2),
.table-fix td:nth-child(2) {
    position: sticky;
    left: 60px; /* width of col 1 */ 
    z-index: 4;
    background: #fff;
    box-shadow:
        inset -1px 0 0 #ddd; /* right border */
}

/* Header + fixed columns overlap */
.table-fix thead th:nth-child(1),
.table-fix thead th:nth-child(2) {
    z-index: 6;
    background: #f4f6f9;
}

/* Keep layout stable */
.table-fix th,
.table-fix td {
    white-space: nowrap;
}

/* ===== Alternate Row Color ===== */
.table-fix tbody tr:nth-child(odd) {
    background-color: #e8e8e8;
}

.table-fix tbody tr:nth-child(even) {
    background-color: #ffffff;
}

/* 🔥 VERY IMPORTANT: make sticky cells inherit row color */
.table-fix tbody tr:nth-child(odd) td:nth-child(1),
.table-fix tbody tr:nth-child(odd) td:nth-child(2) {
    background-color: #e8e8e8;
}
 
 
.table-fix tbody td:nth-child(n+5):nth-child(n) {
    text-align: right;
}

.table-fix thead th:nth-last-child(-n+9),
.table-fix tbody td:nth-last-child(-n+9) {
    min-width: 200px;
}

</style>
</head>
<body>
<?php
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//
    include_once("head.php");
    include_once("header.php");
    include_once("sidebar.php");
    include_once("salary_add_functions.php");
    //==============================================================//

//============================COMMON DETAILS START===========================//

// ===== HR Setting For Flat/Percentage ---
	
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
// ===== HR Setting For Flat/Percentage #END ---
$query2 = "select * from employee where status != 'Resigned' AND status != 'Terminated' AND status != '' AND company='".$_SESSION['company']."' ORDER BY name ASC ";
$result2 = mysqli_query($conn,$query2) or die (mysqli_error($conn));
$employees = '';
while($row2 = mysqli_fetch_assoc($result2)){
	$employees .= '<option value="'.$row2['sno'].'">'.$row2['name'].'</option>';
}

//============================COMMON DETAILS END  ===========================//
?>


<div class="content-wrapper" style="min-height: 903px;">

    <section class="content-bar">
        <ol class="breadcrumb">
            <li>
                <a href="../index.php">
                    <i class="fa fa-home"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="index.php">Human Resource</a>
            </li>
            <li class="active">Employee Attendance Detail</li>
        </ol>
    </section>

    <section class="content-header">
        <h1>Employee Attendance Detail</h1>
    </section>

    <section class="tab-info">
        <div class="container-fluid">
            <div class="row">

                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-gift"></i> Employee Attendance Detail
                            </div>
                        </div>
                        <div class="portlet-body form">
                            <div class="form-body">

                                <form method="get" action="bulk_salary_add.php?p=1" class="horizontal-form">

                                    <div class="col-md-10">
                                        <div class="form-group">
											
											<?php
												
												$month = isset($_REQUEST['months']) ? $_REQUEST['months'] : null;
												$year = isset($_REQUEST['years']) ? $_REQUEST['years'] : null;

												if (empty($month) || empty($year)) {
													// Get current date using PHP 5.4 compatible methods
													$currentMonth = date('m');
													$currentYear = date('Y');

													// If current month is January, set to December of last year
													if ($currentMonth == '01') {
														$month = '12'; // December
														$year = $currentYear - 1; // Last year
													} else {
														// Otherwise, set to the last month
														$month = str_pad($currentMonth - 1, 2, '0', STR_PAD_LEFT);
														$year = $currentYear;
													}
												}
												if(isset($_REQUEST['limit']) && $_REQUEST['limit'] != ''){
													$limits = $_REQUEST['limit'];
												}else{
													$limits = '0,50';
												}
												
											?>
 
                                            <div class="col-md-2">
                                                <select class="form-control" name="months" required>
                                                    <option value="">-Months Name-</option>
                                                    <?php
                                                    for ($i = 1; $i <= 12; $i++) {
                                                        $monthName = date('F', mktime(0, 0, 0, $i, 10));
                                                        $a = ($i == $month) ? 'selected' : '';
                                                        $m_val = sprintf("%02d", $i);
                                                        echo "<option $a value='$m_val'>$monthName</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <div class="col-md-2">
                                                <select class="form-control" name="years" required>
                                                    <option value="">-Years-</option>
                                                    <?php
                                                    $cr_yr = date('Y');
                                                    $pr_yr = $cr_yr - 7;

                                                    for ($ii = $pr_yr; $ii <= $cr_yr; $ii++) {
                                                        $a1 = ($ii == $year) ? 'selected' : '';
                                                        echo "<option $a1 value='$ii'>$ii</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
											
                                            <div class="col-md-2">
                                                <select class="form-control" name="limit" required>
                                                    <option value="limit">-Select No of Employees-</option>
                                                    <option <?= ($limits == '0,50') ? 'selected' : ''?> value="0,50">1 - 50</option>
                                                    <option <?= ($limits == '51,50') ? 'selected' : ''?> value="50,50">51 - 100</option>
                                                    <option <?= ($limits == '100,50') ? 'selected' : ''?> value="100,50">101 - 150</option>
                                                    <option <?= ($limits == '150,50') ? 'selected' : ''?> value="150,50">151 - 200</option>
                                                    <option <?= ($limits == '200,50') ? 'selected' : ''?> value="200,50">201 - 250</option>
                                                    <option <?= ($limits == '250,50') ? 'selected' : ''?> value="250,50">251 - 300</option>
                                                    <option <?= ($limits == '300,50') ? 'selected' : ''?> value="300,50">301 - 350</option>
                                                    <option <?= ($limits == '350,50') ? 'selected' : ''?> value="350,400">351 - 400</option>
                                                    <option <?= ($limits == '400,50') ? 'selected' : ''?> value="400,50">401 - 450</option>
                                                    <option <?= ($limits == '450,50') ? 'selected' : ''?> value="450,50">451 - 500</option>
                                                </select>
                                            </div>
											
											
                                            <div class="col-md-2">
												 <select class="form-control select2" name="company_name">
													<?php echo fetchCompanyDropdown(); ?>
												</select>
											</div>
											
                                            <div class="col-md-4">
												<select class="form-control select2" name="emp_sno">
													<option value="">Select Employee</option>
													<?= $employees;?>
												</select>
											</div>
											
                                        </div>
                                    </div>

                                    <div class="form-group col-md-2">
                                        <input
                                            type="submit"
                                            name="submit_user"
                                            value="Submit"
                                            class="btn btn-primary btn-block"
                                        >
                                    </div>

                                </form>

                                <div class="clearfix"></div>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- SECOND SECTION -->

                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-gift"></i> Paid Days Detail
                            </div>
                        </div>
						

                        <div class="portlet-body form">
							<button onclick="exportExcel()">Export Excel</button>
						
                                    <form method="post" action="prepare_bulk_salary.php?p=1" class="horizontal-form" style="padding-top:1px;">
                                        <div class="form-body">
											<div class="row">

												<div class="table-responsive table-fix">
													<table class="table table-bordered" id="lead_info">
														<thead>
															<tr>
																<th style="min-width:60px" ><input type="checkbox" id="setall"> All</th>
																<th>Employee Name</th>
																<th>Employee Code</th>
																<th>Employee Company</th>
																<th>Designation</th>
																<th>PRP code</th>
																<!--<th>Job Type</th> -->
																<th>Status</th>
																<th>Department</th>
																<th>Joining Date</th>
																<th>Resigned Date</th>
																<!--<th>Basic Salary</th>
																<th>HRA</th>
																<th>Transport Allowance</th>
																<th>Education allowance</th>
																<th>Medical Allowance</th>
																<th>Mobile Allowance</th>
																<th>Advance Bonus</th>
																<th>Insurance</th>
																<th>Other Allowance</th>
																<th>Statutory Bonus</th>
																<th>Gross Salary</th>
																<th>Employee PF Amount</th>
																<th>Employee ESI Amount</th>
																<th>Employer PF Amount</th>
																<th>Employer ESI Amount</th>
																<th>Employee SLW Fund</th>
																<th>Employer SLW Fund</th>
																<th>Admin Charges</th>-->
																<th>Leave Opening</th>
																<th>Opening CL</th>
																<th>Opening PL</th>
																<th>Opening SL</th>
																<th>Opening LWP</th>
																<th>Opening PAL</th>
																<th>Opening MAL</th>
																<th>Leave Availed</th>
																<th>Availed CL</th>
																<th>Availed PL</th>
																<th>Availed SL</th>
																<th>Availed LWP</th>
																<th>Availed PAL</th>
																<th>Availed MAL</th>
																<th>Leave Closing</th>
																<th>Closing CL</th>
																<th>Closing PL</th>
																<th>Closing SL</th>
																<th>Closing LWP</th>
																<th>Closing PAL</th>
																<th>Closing MAL</th>
																
																<th>Total Month Days</th>
																<th>Total Company Working Days</th>
																<th>Total Punching Attendance</th>
																<th>Total Company Holidays</th>
																<th>Total Weekly Off</th>
																
																<th>Approved Paid Leave</th>
																<th>Over Time Paid Days</th>
																<th>Extra Punching Days</th>
																<th>Short Punching Days</th>
																<th>Late Punching Days(After Relaxation)</th>
																<th>Late Punching Days(After 11 AM)</th>
																<th>Full Absent</th>
																<th>Less than 4 hour, Miss punch </th>
																<th>Less Than 8 hours</th>
																
																<th>Sunday Sandwich</th>
																<th>Total Salary Days</th>
																<th>No Paid Days</th>
																<th>Action</th>
																<!--<th>Incentive</th>
																<th>Performance Sharing Scheme</th>
																<th>Arrears</th>
																<th>TDS / Tax Deduction</th>
																<th>Other Deduction</th>
																<th>Net Salary Before Deductions</th>
																<th>No Paid Leaves Deduction</th>
																<th>Total Deduction</th>
																<th>Net Salary</th>-->
															</tr>
														</thead>
														<tbody>
															<?php 
																if(isset($_REQUEST['limit']) && $_REQUEST['limit'] != ''){
																	$limit = $_REQUEST['limit'];
																}else{
																	$limit = '0,50';
																}
																
																if(isset($_REQUEST['emp_sno']) && $_REQUEST['emp_sno'] != ''){
																	$emp_sno = " AND sno = ".$_REQUEST['emp_sno'];
																}
																
																
																if(isset($_REQUEST['company_name']) && $_REQUEST['company_name'] != ''){
																	$company_name = " AND company_name = '".$_REQUEST['company_name']."'";
																}
																
																$ago_one_month =  date("Y-m-01", strtotime("first day of last month"));
																
																 // $query11 = "select * from employee where status != 'Resigned' AND status != 'Terminated' AND status != '' AND company='".$_SESSION['company']."' $emp_sno ORDER BY name ASC ";
																// echo $query11 = "select * from employee where  status != '' AND company='".$_SESSION['company']."' and (reg_date >= '$ago_one_month' OR reg_date IS NULL) $emp_sno ORDER BY name ASC ";
																$query11 = "
																	SELECT * 
																	FROM employee 
																	WHERE company = '".$_SESSION['company']."' 
																	$emp_sno
																	$company_name
																	AND (
																		(status NOT IN ('Resigned', 'Terminated', '')) 
																		OR 
																		(status = 'Resigned' AND reg_date >= '$ago_one_month')
																	)
																	ORDER BY name ASC
																	";
																
																$result11 = mysqli_query($conn,$query11) or die (mysqli_error($conn));
																$employee='';
																$ecode='';
																$i = 1;
																
																$month = isset($_REQUEST['months']) ? $_REQUEST['months'] : null;
																$year = isset($_REQUEST['years']) ? $_REQUEST['years'] : null;

																if (empty($month) || empty($year)) {
																	// Get current date using PHP 5.4 compatible methods
																	$currentMonth = date('m');
																	$currentYear = date('Y');

																	// If current month is January, set to December of last year
																	if ($currentMonth == '01') {
																		$month = '12'; // December
																		$year = $currentYear - 1; // Last year
																	} else {
																		// Otherwise, set to the last month
																		$month = str_pad($currentMonth - 1, 2, '0', STR_PAD_LEFT);
																		$year = $currentYear;
																	}
																}

																// echo "Month: $month, Year: $year";
																$salary_month_year = $year.'-'.$month;
			
																$month_name = date("F", mktime(0, 0, 0, $month, 10)); 
																$total_days_in_month = cal_days_in_month(CAL_GREGORIAN, $month, $year);
																
																
																
																  $aaa="company='".$_SESSION['company']."'";
																	$qrytrans="select * from public_settings where ".$aaa;  //	
																		$rstrans = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));

																		while ($rowtrans = mysqli_fetch_array($rstrans)){
																			$btn_type='Update Now';
																			$esi=$rowtrans['esi'];
																			$esi_per=$rowtrans['esi_per'];
																			$pf_per=$rowtrans['pf_per'];
																			$annual_de=$rowtrans['annual_de']; 
																			$max_c=$rowtrans['max_c'];
																			$max_d=$rowtrans['max_d'];
																			$max_d1=$rowtrans['max_d1'];
																			$max_ee=$rowtrans['max_ee'];
																			$tds_set=$rowtrans['tds_set'];
																			$atten_set = $rowtrans['atten_set'];
																			$weekly_off = $rowtrans['weekly_off'];
																			$sandwich_policy = $rowtrans['sandwich_policy'];
																			$late_early_deduction = $rowtrans['late_early_deduction'];
																			$Punch_limit = $rowtrans['Punch_limit'];
																			$late_early_count = $rowtrans['late_early_count'];
																			$attendance_mode = $rowtrans['attendance_mode'];
																			$cl_limit = $rowtrans['cl_limit'];
																			$overtime_appl = $rowtrans['overtime_appl'];
																			$late_early_amt1 = $rowtrans['late_early_amt1'];
																			
																			$PF_val=$rowtrans['PF_val'];
																			$pf_condition=$rowtrans['pf_condition'];
																			$pf_setting=$rowtrans['pf_setting'];
																			$esi_condition=$rowtrans['esi_condition'];
																			$esi_setting=$rowtrans['esi_setting'];
																			$education_css=$rowtrans['education_css'];
																			$Punch_in=$rowtrans['Punch_in'];
																			$Punch_out=$rowtrans['Punch_out'];
																			$emp_welf_amt=$rowtrans['emp_welf_amt'];
																			$emplr_welf_amt=$rowtrans['emplr_welf_amt'];
																			$admin_charges=$rowtrans['admin_charges'];
																			$after_11_punch_in = $rowtrans['after_11_punch_in'];
																		}
																		
																		// Standard company timing
																		$min_working_hours = round((strtotime($Punch_out) - strtotime($Punch_in)) / 3600, 2); // company total hours
																		
																
																while($employee_data = mysqli_fetch_assoc($result11)){
																	$emp_sno = $employee_data['sno'];
																	$month_start_date 	= $year."-".$month."-01";
																	$month_end_date		= date("Y-m-t", strtotime($month_start_date));
																	$empname  			= $employee_data['name'];
																	
																	// $employee_data = selectSingleData('employee',['sno'=>$employee_data['name'],'company'=>$_SESSION['company']]);
																	// print_r($employee_data); 

																	$emp_code 			= $employee_data['eid'];
																	$emp_company 			= $employee_data['company_name'];
																	$emp_sno 			= $employee_data['sno'];
																	$emp_joining_date 	= $employee_data['join_date'];
																	$emp_reg_date 		= $employee_data['reg_date'];
																	
																	$employee_sal_setting = selectSingleData('employee_sal_setting',['emp_id'=>$emp_sno,'company_id'=>$_SESSION['company_id']]);
																	
																	$fixed_salary 		= $employee_sal_setting['fixed_salary'];
																	$inc_extra 			= $employee_sal_setting['inc_extra'];
																	$inc_late 			= $employee_sal_setting['inc_late'];
																		$e_tds_set = $employee_data['e_tds_set'];
																		$hra = get_hra($employee_data['sno'],$employee_data['hra'],$employee_data['b_salary'],$hra_type,$e_tds_set);

																		if($edu_all_type == '0'){
																			$eAllowance = $employee_data['b_salary']*$employee_data['ea']/100;
																		}else{
																			$eAllowance = $employee_data['ea'];
																		} 
																		
																		//---------------------------------------------------//
																		$gross_amount = gross_amount_without_bonus($emp_sno,$salary_month_year);
																		//---------------------------------------------------//
																		
																		if($after_11_punch_in == 'Yes'){
																		$after_11_punch_count		= get_after_11_punch_count($emp_code,$month_start_date,$month_end_date);  
																			}
																			else{
																				$after_11_punch_count = 0;
																			}
																		
																		//---------------------------------------------------//
																		$include_pf = "";
																			$include_esi = "";
																			$pan_number = "";
																			$esi_number = "";
																			$pf_number = "";
																			$employee_pf_esi_pan = selectSingleData('employee_pf_esi_pan',['emp_id'=>$emp_sno,'company_id'=>$_SESSION['company_id']]);
																			 
																			$include_pf = $employee_pf_esi_pan['include_pf'];
																			$include_esi = $employee_pf_esi_pan['include_esi'];
																			$pan_number = $employee_pf_esi_pan['pan_number'];
																			$esi_number = $employee_pf_esi_pan['esi_number'];
																			$pf_number = $employee_pf_esi_pan['pf_number'];
																			
																			
																			
																			$tot_num_sundays = getMonthlyWeekoffCount($emp_code,$month,$year,$emp_joining_date,$emp_reg_date,$weekly_off,$sandwich_policy);
																			$tot_sandwitch_days = 0 ;
																			$abbsent = 0;
																			$abbsent = getMonthlyAbsentCount($emp_code, $month, $year, $emp_joining_date, $emp_reg_date, $weekly_off);
																			
																			$lessthan8hrs = 0;
																			$lessthan8hrs = getMonthlyHalfDayCount($emp_code, $month, $year);
																			$lessthan8hrs = $lessthan8hrs*0.5;
																			
																			$tot_sandwitch_days = getMonthly_sandwitch_days($emp_code,$month,$year,$emp_joining_date,$emp_reg_date,$weekly_off,$sandwich_policy);
																			
																			$holidays = getMonthlyHolidayCount($month, $year, $emp_joining_date, $emp_reg_date);
																			$total_attendance		= get_attendance($emp_code,$month_start_date,$month_end_date,$late_early_deduction,$Punch_limit,$late_early_count,$attendance_mode,$Punch_in,$Punch_out,$inc_late,$inc_extra,$overtime_appl);  
																			
																			$total_company_working_days = $total_days_in_month - $tot_num_sundays - $holidays;
																			
																			$present_days = $total_punching_days = $short_hours = $half_days = $half_days_t = $absent_days = $late_count = $early_count = $deduction_days = $total_payable_days = $total_overtime = $short_days = 0;
																			
																			$present_days = $total_attendance['present_days'];
																			$total_punching_days = $total_attendance['total_punching_days'];
																			$short_hours = $total_attendance['short_hours'];
																			$half_days_t = $half_days = $total_attendance['half_days'];
																			$half_days = $half_days*0.5;
																			$absent_days = $total_attendance['absent_days'];
																			$late_count = $total_attendance['late_count'];
																			$early_count = $total_attendance['early_count'];
																			$deduction_days = $total_attendance['deduction_days'];
																			$total_payable_days = $total_attendance['total_payable_days'];
																			$total_overtime = $total_attendance['total_overtime'];
																			
																			// print_r($total_attendance);
																			 
																			$overtime_Day = 0;
																			if($total_overtime > 0){
																				$total_overtime = $total_overtime * $late_early_amt1;
																				$overtime_Day = round(($total_overtime / $min_working_hours),2);
																			}
																			$total_paid_days = $total_unpaid_days = $paid_leave = 0;
																			$paid_leave = get_paid_leaves($conn,$emp_code,$year,$month,$cl_limit); 
																			// die;
																			if($employee_data['fixed_salary'] == '1'){ 
																				$total_paid_days = $total_days_in_month; 
																				$total_unpaid_days = $total_days_in_month - $total_paid_days;
																			}else{
																				$total_paid_days = $total_payable_days + $holidays + $tot_num_sundays + $paid_leave - ($after_11_punch_count * 0.5);
																				$total_unpaid_days = $total_days_in_month - $total_paid_days;
																				
																			}
																			// echo $paid_leave;
																			
																			
																			$total_unpaid_days = max(0, $total_unpaid_days);
																			$total_paid_days = $total_paid_days + $overtime_Day;
																			
																//==============================================================//
																				if($inc_extra == '1'){
																					if($total_paid_days > $total_days_in_month){
																						$extra_day = ($total_paid_days - $total_days_in_month);
																						$overtime_Day += $extra_day;
																						$total_overtime += $extra_day*$min_working_hours;
																						$total_paid_days = $total_days_in_month; 
																					}
																				}else{
																					if($total_paid_days > $total_days_in_month){
																						$total_paid_days = $total_days_in_month; 
																					}
																				}
																				
																//==============================================================//
																		//---------------------------------------------------//
																		//--------------PF Calculation START---------------//
																		$per_day_amt = $gross_amount/$total_days_in_month;
																		$net_payable_amt = round($total_paid_days * $per_day_amt,2);
																		// echo $net_payable_amt;
																		// echo $gross_amount;
																		
																		$total_sal_deds = 0;
																		$pf_employee_amt = 0;
																		$esi_employee_amount = 0;
																		$pf_employer_amt = 0;
																		$esi_employer_amount = 0;
																		$total_emp_welf_amt_pd = 0;
																		$total_emplr_welf_amt_pd = 0;
																		$emp_admin_charges = 0;
																		
																		
																		
																		if($include_pf == '1'){
																			$pf_employee_amt = pf_employee_amount($emp_sno,$salary_month_year,$gross_amount); 
																			$per_day_emp_pf = $pf_employee_amt/$total_days_in_month;
																			$pf_employee_amt = round($total_paid_days * $per_day_emp_pf,2);
																			$pf_employee_amt =  round($pf_employee_amt,2);
																			
																			$total_sal_deds += $pf_employee_amt;
																		}else{
																			$pf_employee_amt =  "0.00";
																		}  $pf_employee_amt;
																		//--------------PF Calculation END-----------------//
																		//--------------ESI Calculation START-----------------//
																		if($include_esi == '1'){
																			$esi_employee_amount = esi_employee_amount($emp_sno,$salary_month_year,$gross_amount); 
																			$esi_employee_amount = round($esi_employee_amount,2);
																			$total_sal_deds += $esi_employee_amount; 
																		} else {
																			$esi_employee_amount = $esi_employee_amount = "0.00";
																		}
																		//--------------ESI Calculation END-----------------//
																		
																		//--------------EMPLOYER PF Calculation STATRT-----------------//
																		
																		if($include_pf == '1'){
																			$pf_employer_amt = pf_employer_amount($emp_sno,$salary_month_year,$gross_amount); 
																			$per_day_empr_pf = $pf_employer_amt/$total_days_in_month;
																			$pf_employer_amt = round($total_paid_days * $per_day_empr_pf,2);
																			$pf_employer_amt =  round($pf_employer_amt,2);
																			$total_sal_deds += $pf_employer_amt;
																		}else{
																			$pf_employer_amt =  "0.00";
																		} 
																		//--------------EMPLOYER PF Calculation END-----------------//
																		
																		//--------------ESI Calculation START-----------------//
																		
																		if($include_esi == '1'){
																			$esi_employer_amount = esi_employer_amount($emp_sno,$salary_month_year,$gross_amount); 
																			$esi_employer_amount = round($esi_employer_amount,2);
																			$total_sal_deds += $esi_employer_amount; 
																		} else {
																			$esi_employer_amount = $esi_employer_amount = "0.00";
																		}

																		//--------------ESI Calculation END-----------------//
																		
																		
																		//--------------EMPLOYEE SLWF Calculation START-----------------//
																		
																		$emp_welf_amt_per_day = $emp_welf_amt/$total_days_in_month;
																		$total_emp_welf_amt_pd = round($total_paid_days * $emp_welf_amt_per_day,2);
																		
																		//--------------EMPLOYEE SLWF Calculation END-----------------//
																		
																		//--------------EMPLOYER SLWF Calculation START-----------------//
																		$emplr_welf_amt_per_day = $emplr_welf_amt/$total_days_in_month;
																		$total_emplr_welf_amt_pd = round($total_paid_days * $emplr_welf_amt_per_day,2);
																		//--------------EMPLOYER SLWF Calculation END-----------------//
																		
																		if($include_pf == '1'){
																			$emp_admin_charges = $admin_charges;
																		}else{
																			$emp_admin_charges = 0.00;
																		}
																		
																		// if($present_days < $total_punching_days){
																			// $total_punching_days = 
																		// }
																		
																		$extra_punching = 0;
																		$total_punching = $present_days + $half_days;
																		if($inc_extra == '1'){ 
																			if($total_punching > $total_company_working_days){
																				$extra_punching = $total_punching - $total_company_working_days;
																				$total_punching = $total_company_working_days;
																			}
																		}else{
																			if($total_punching > $total_company_working_days){
																				$total_punching = $total_company_working_days;
																			}
																		}
																		
																		//======================Leave summary======================//
																		                           $re_days=0; 
																			$emp_id = $employee_data['sno'];
															
																			// Opening Balannce  
																			$opening_cl = $opening_pl = $opening_sl = $opening_lwp = $opening_pal = $opening_mal = 0; 

																			$cl = $pl = $sl = $lwp = $pal = $mal = $pl_last_year =0;
																			$cl_dr = $pl_dr = $sl_dr = $lwp_dr = $pal_dr = $mal_dr = $pl_last_year_dr =0;

																			if(!empty($month)){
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
																				
																				$last_date_prv_month = date("$yrs-$mnts-d", strtotime("last day of this month"));
																				$curr_month_one = date("$yrs-$curr_mnts-01");
																				// $curr_month_last = date("$yrs-$curr_mnts-d", strtotime("last day of this month"));
																				$curr_month_last = date('Y-m-d', strtotime("last day of $yrs-$curr_mnts"));
																				
																				$prev_yrs_frst = date("$prev_yrs-01-01");
																				$prev_yrs_last = date("$prev_yrs-12-31");
																			} else {
																				$prev_yrs = date("Y",strtotime("-1 year"));
																				$stat_date_year = date('Y-01-01');
																				$last_date_prv_month = date('Y-m-d', strtotime('last day of previous month'));
																				$curr_month_one = date("Y-m-01");
																				$curr_month_last = date("Y-m-d");
																				$prev_yrs_frst = date("$prev_yrs-01-01");
																				$prev_yrs_last = date("$prev_yrs-12-31");
																			}

																			// Last Year pl get
																			$qrytran_2="select pl_cr, pl_dr from `leave_details` where `company_id` = '".$_SESSION['company_id']."' AND emp_id ='$emp_id' and (leave_months >= '$prev_yrs_frst' AND leave_months <= '$prev_yrs_last'  )";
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
																			// $qrytran_2="select * from `leave_details` where `company_id` = '".$_SESSION['company_id']."' AND emp_id ='$emp_id' and (leave_months >= '$stat_date_year' AND leave_months <= '$last_date_prv_month'  )";
																			// $rstran_s2 = $conn->query($qrytran_2);
																			// while ($row2 = $rstran_s2->fetch_assoc()) { 
																				// $cl +=$row2['cl_cr']; 
																				// $pl +=$row2['pl_cr']; 
																				// $sl +=$row2['sl_cr']; 
																				// $lwp +=$row2['lwp_cr']; 
																				// $pal +=$row2['pal_cr']; 
																				// $mal +=$row2['mal_cr'];
																				// $cl_dr +=$row2['cl_dr']; 
																				// $pl_dr +=$row2['pl_dr']; 
																				// $sl_dr +=$row2['sl_dr']; 
																				// $lwp_dr +=$row2['lwp_dr']; 
																				// $pal_dr +=$row2['pal_dr']; 
																				// $mal_dr +=$row2['mal_dr']; 
																			// }
																			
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
																			// Current month leave
																			$cl1 = $pl1 = $sl1 = $lwp1 = $pal1 = $mal1 = "0";
																			$cl_dr1 = $pl_dr1 = $sl_dr1 = $lwp_dr1 = $pal_dr1 = $mal_dr1 = "0";
																			$qrytran_21="select * from `leave_details` where 1 AND `company_id` = '".$_SESSION['company_id']."' AND emp_id ='$emp_id' and (leave_months >= '$curr_month_one' AND leave_months <= '$curr_month_last' ) ";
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
																			//====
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
																		//======================Leave summary======================//
																	$total_opening = 0;
																	$total_avail = 0;
																	$total_opening = $opening_cl+$opening_pl+$opening_sl+$opening_lwp+$opening_pal+$opening_mal;
																	$total_avail = $cl_dr1 + $pl_dr1 + $sl_dr1 + $lwp_dr1 + $pal_dr1 + $mal_dr1;
																	
																	
																	
																	$closing = $total_opening - $total_avail;
																	
																		
																	echo "<tr>";
																		echo "<td><input type='checkbox' name='check_list[]' value=".$employee_data['sno']." style='height:13px;'> $i</td>";
																		echo "<td>".$employee_data['name']."</td>";
																		echo "<td>".$employee_data['eid']."</td>";
																		echo "<td>".$emp_company."</td>";
																		echo "<td>".$employee_data['designation']."</td>";
																		echo "<td>".$employee_data['prp_code']."</td>";
																		// echo "<td>".$employee_data['p_type']."</td>";
																		echo "<td>".$employee_data['status']."</td>";
																		echo "<td>".$employee_data['department']."</td>";
																		echo "<td>".$employee_data['join_date']."</td>";
																		echo "<td>".$employee_data['reg_date']."</td>";
																		
																		// echo "<td>".number_format((float)$employee_data['b_salary'],2, '.', '')."</td>";
																		// echo "<td>".number_format((float)$hra,2, '.', '')."</td>";
																		// echo "<td>".number_format((float)$employee_data['ta'],2, '.', '')."</td>";
																		// echo "<td>".number_format((float)$eAllowance,2, '.', '')."</td>";
																		// echo "<td>".number_format((float)$employee_data['emp_tBouns'],2, '.', '')."</td>";
																		// echo "<td>".number_format((float)$employee_data['mobile_allownce'],2, '.', '')."</td>";
																		// echo "<td>".number_format((float)$employee_data['emp_tVehicle_maintenance1'],2, '.', '')."</td>";
																		// echo "<td>".number_format((float)$employee_data['emp_tVehicle_maintenance2'],2, '.', '')."</td>";
																		// echo "<td>".number_format((float)$employee_data['emp_tVehicle_maintenance'],2, '.', '')."</td>";
																		// echo "<td>".number_format((float)$employee_data['emp_tCompensatory'],2, '.', '')."</td>";

																		// echo "<td>".number_format((float)$gross_amount,2, '.', '')."</td>"; 

																		// echo "<td>".number_format((float)$pf_employee_amt,2, '.', '')."</td>";
																		// echo "<td>".number_format((float)$esi_employee_amount,2, '.', '')."</td>";
																		// echo "<td>".number_format((float)$pf_employer_amt,2, '.', '')."</td>";
																		// echo "<td>".number_format((float)$esi_employer_amount,2, '.', '')."</td>";
																		// echo "<td>".number_format((float)$total_emp_welf_amt_pd,2, '.', '')."</td>";
																		// echo "<td>".number_format((float)$total_emplr_welf_amt_pd,2, '.', '')."</td>";
																		// echo "<td>".number_format((float)$emp_admin_charges,2, '.', '')."</td>";
																		
																		
																		echo "<td><b>".$total_opening."</b></td>";
																		echo "<td>".$opening_cl."</td>";
																		echo "<td>".$opening_pl."</td>";
																		echo "<td>".$opening_sl."</td>";
																		echo "<td>".$opening_lwp."</td>";
																		echo "<td>".$opening_pal."</td>";
																		echo "<td>".$opening_mal."</td>";
																		
																		
																		echo "<td><b>".$total_avail."</b></td>";
																		echo "<td>".$cl_dr1."</td>";
																		echo "<td>".$pl_dr1."</td>";
																		echo "<td>".$sl_dr1."</td>";
																		echo "<td>".$lwp_dr1."</td>";
																		echo "<td>".$pal_dr1."</td>";
																		echo "<td>".$mal_dr1."</td>";
																		
																		
																		echo "<td><b>".$closing."</b></td>";
																		echo "<td>".($opening_cl - $cl_dr1)."</td>";
																		echo "<td>".($opening_pl - $pl_dr1)."</td>";
																		echo "<td>".($opening_sl - $sl_dr1)."</td>";
																		echo "<td>".($opening_lwp - $lwp_dr1)."</td>";
																		echo "<td>".($opening_pal - $pal_dr1)."</td>";
																		echo "<td>".($opening_mal - $mal_dr1)."</td>";
																		
																		echo "<td>$total_days_in_month</td>";
																		echo "<td>$total_company_working_days</td>";
																		echo "<td>$total_punching</td>";
																		echo "<td>$holidays</td>";
																		echo "<td>$tot_num_sundays</td>";
																		
																		echo "<td>$paid_leave</td>";
																		echo "<td>$overtime_Day ($total_overtime Hours)</td>";
																		echo "<td>$extra_punching</td>";
																		if($short_hours > 0){
																			$short_days = $short_hours/$min_working_hours;
																		}else{
																			$short_hours = 0; 
																		}
																		echo "<td> ".round($short_days,2)." (".round($short_hours,2)." Hours) </td>";
																		echo "<td>$deduction_days ($late_count Days)</td>";
																		echo "<td>" . ($after_11_punch_count * 0.5) . "</td>";
																		
																		echo "<td>$abbsent</td>";
																		echo "<td>$absent_days</td>";
																		echo "<td>$lessthan8hrs</td>";
																		echo "<td>$tot_sandwitch_days</td>";
																		echo "<td>$total_paid_days</td>";
																		echo "<td>".round($total_unpaid_days,2)."</td>";
																		
																		?>
																		<td> 
																			
																			
																			<a href="request.php?empcode=<?= $employee_data['eid']?>&leave_type=&s_date=<?= $curr_month_one?>&e_date=<?= $curr_month_last?>&submit=Search&p=1" class="btn btn-default btn-xs" title="Leaves" target="_blank"><i class="fa fa-file"></i></a>
																			
																			
																			<a href="attendance.php?empcode=<?= $employee_data['eid']?>&empname=<?= $employee_data['name']?>&s_date=<?= $curr_month_one?>&p=1&e_date=<?= $curr_month_last?>&inc_m_punch=&submit=Search" class="btn btn-default btn-xs" title="Attendance List" target="_blank"><i class="fa fa-list"></i></a>
																			
																			<a href="emp_calendar.php?s_date=<?= $curr_month_one?>&amp;emp=<?= $employee_data['sno']?>&amp;emp_code=<?= $employee_data['eid']?>" class="btn btn-default btn-xs" title="View" target="_blank"><i class="fa fa-eye"></i></a>
																			
																			
																			
																		</td>
																		<?PHP
																		
																		$per_day_amount = $net_salary_before_deduction = $no_paid_leaves_amount = $total_deduction = $net_salary = 0;
																		
																		$per_day_amount = $gross_amount/$total_days_in_month;
																		$net_salary_before_deduction = $gross_amount;
																		$no_paid_leaves_amount = $per_day_amount*$total_unpaid_days;
																		$no_paid_leaves_amount = round($no_paid_leaves_amount,2);
																		
																		$net_salary_before_deduction = round($net_salary_before_deduction,2);
																		
																		// $total_deduction = $pf_employee_amt+$esi_employee_amount+$total_emp_welf_amt_pd+$emp_admin_charges + $no_paid_leaves_amount;
																		
																		$total_deduction = $pf_employee_amt+$esi_employee_amount+$total_emp_welf_amt_pd + $no_paid_leaves_amount;
																		
																		// echo $pf_employee_amt."<br>";
																		// echo $esi_employee_amount."<br>";
																		// echo $emp_welf_amt."<br>";
																		// echo $emp_admin_charges."<br>";
																		// echo $no_paid_leaves_amount."<br>";
																		
																		$total_deduction = round($total_deduction,2); 
																		
																		$net_salary = $net_salary_before_deduction - $total_deduction; 
																		if($net_salary < 0){
																			$net_salary = 0.00;
																		}
																		
																		
																		// echo "<td><input class='form-control' id='incentive$emp_sno' type='number' step='0.01' oninput='calculate($emp_sno)' name='incentive$emp_sno' value='0.00' /></td>";
																		// echo "<td><input class='form-control' id='pss$emp_sno' type='number' step='0.01' oninput='calculate($emp_sno)' name='pss$emp_sno' value='0.00' /></td>"; 
																		// echo "<td><input class='form-control' id='arrears$emp_sno' type='number' step='0.01' oninput='calculate($emp_sno)' name='arrears$emp_sno' value='0.00' /></td>";
																		// echo "<td><input class='form-control' id='' type='number' step='0.01' name='tds$emp_sno' readonly /></td>";
																		// echo "<td><input class='form-control' id='other$emp_sno' type='number' step='0.01' oninput='calculate($emp_sno)' name='other$emp_sno' value='0.00' /></td>";
																		// echo "<td><input class='form-control' id='' type='number' step='0.01' name='nsbd$emp_sno' readonly value='".$gross_amount."' /></td>";
																		// echo "<td><input class='form-control' id='' type='number' step='0.01' name='npl$emp_sno' readonly value='".$no_paid_leaves_amount."'/></td>";  
																		// echo "<td><input class='form-control' id='total_d$emp_sno' type='number' step='0.01' name='total_d$emp_sno' readonly value='".$total_deduction."'/></td>";
																		// echo "<input class='form-control' id='total_deduction$emp_sno' type='hidden' step='0.01' name='total_deduction$emp_sno' readonly value='".$total_deduction."'/>";
																		// echo "<input class='form-control' id='net_salary$emp_sno' type='hidden' step='0.01' name='net_salary$emp_sno' readonly value='".$net_salary."'/>";
																		// echo "<td><input class='form-control' id='total_payable_salary$emp_sno' type='number' step='0.01' name='total_payable_salary$emp_sno' readonly value='".$net_salary."' /></td>";
																		
																		
																		// if(isset($month)){
																			// $sel_date = date($year.'-'.$month.'-d', strtotime('last day of last month'));
																		// } else {
																			// $sel_date = date('Y-m-d');
																		// }
																		$sel_date = '';
																		if (!empty($year) && !empty($month)) {

																			$date = strtotime($year . '-' . $month . '-01');
																			$sel_date = date('Y-m-t', $date);  // t = last day of month

																			

																		}  
																		
																		echo "<td hidden=''>";
																		
																			echo "<input type='text' name='hra$emp_sno' value='".$hra."' />"; 
																			echo "<input type='text' name='p_date$emp_sno' value='".$sel_date."' />"; 
																			echo "<input type='text' name='month$emp_sno' value='".$month_name.",".$year."' />"; 
																			echo "<input type='text' name='ea$emp_sno' value='".$eAllowance."' />"; 
																			
																			echo "<input type='text' name='tds$emp_sno' value='0' />"; 
																			
																		
																			echo "<input type='text' name='employee_pf$emp_sno' value='".$pf_employee_amt."' />"; 
																			echo "<input type='text' name='nsc$emp_sno' value='".$net_salary."' />"; 
																			echo "<input type='text' name='gross_salary$emp_sno' value='".$gross_amount."' />"; 
																			echo "<input type='text' name='employee_esi$emp_sno' value='".$esi_employee_amount."' />"; 
																			echo "<input type='text' name='employer_pf$emp_sno' value='".$pf_employer_amt."' />"; 
																			echo "<input type='text' name='employer_esi$emp_sno' value='".$esi_employer_amount."' />"; 
																			echo "<input type='text' name='emp_welf_amt$emp_sno' value='".$total_emp_welf_amt_pd."' />"; 
																			echo "<input type='text' name='emplr_welf_amt$emp_sno' value='".$total_emplr_welf_amt_pd."' />"; 
																			echo "<input type='text' name='total_days_in_month$emp_sno' value='".$total_days_in_month."' />"; 
																			echo "<input type='text' name='total_company_working_days$emp_sno' value='".$total_company_working_days."' />"; 
																			echo "<input type='text' name='holidays$emp_sno' value='".$holidays."' />"; 
																			echo "<input type='text' name='tot_num_sundays$emp_sno' value='".$tot_num_sundays."' />"; 
																			echo "<input type='text' name='present_days$emp_sno' value='".$total_punching."' />"; 
																			echo "<input type='text' name='deduction_days$emp_sno' value='".$deduction_days."' />"; 
																			echo "<input type='text' name='paid_leave$emp_sno' value='".$paid_leave."' />"; 
																			echo "<input type='text' name='total_overtime$emp_sno' value='".$total_overtime."' />"; 
																			echo "<input type='text' name='total_paid_days$emp_sno' value='".$total_paid_days."' />"; 
																			echo "<input type='text' name='nnpl$emp_sno' value='".$total_unpaid_days."' />"; 
																			echo "<input type='text' name='overtime_Day$emp_sno' value='".$overtime_Day."' />"; 
																			echo "<input type='text' name='extra_punching$emp_sno' value='".$extra_punching."' />"; 
																			echo "<input type='text' name='admin_charges$emp_sno' value='".$emp_admin_charges."' />";   
																			echo "<input type='text' name='after_11_punch_count$emp_sno' value='".$after_11_punch_count."' />";   
																			echo "<input type='text' name='short_hours$emp_sno' value='".$short_hours."' />";   
																		echo "</td>";
																		
																	echo "</tr>";
																	$i++; 
																}
															?>
														</tbody>
													</table>
												</div>
												</div>

												<!--<div class="form-actions right" style="text-align:right;">
													
													<input type="submit" name="submit" value="Prepare Salary" class="btn blue no-border-radius">
												</div> -->
												

                                            </div>

										</form>
									
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

</div>

<?php include_once("footer.php"); ?>

<script type="text/javascript">
$(document).ready(function(){
	$('#setall').click(function() {
		var checkedStatus = this.checked;
		$('#lead_info tbody tr').find('td input[name="check_list[]"]').each(function() {
			$(this).prop('checked', checkedStatus);
		});
	});
});



function calculate(sno) {
    var incentive = parseFloat($('#incentive' + sno).val()) || 0;
    var pss = parseFloat($('#pss' + sno).val()) || 0; // Assuming this should be a different field
    var arrears = parseFloat($('#arrears' + sno).val()) || 0; // Assuming this should be a different field
    var other = parseFloat($('#other' + sno).val()) || 0;
    var total_d = parseFloat($('#total_deduction' + sno).val()) || 0;
    var total_payable_salary = parseFloat($('#net_salary' + sno).val()) || 0;

    var total_deduction = other + total_d;
    var net_salary = (total_payable_salary + incentive + pss + arrears) - other;

    // Round the results to 2 decimal places and update the values
    $('#total_d' + sno).val(total_deduction.toFixed(2)); 
    $('#total_payable_salary' + sno).val(net_salary.toFixed(2));
}
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
function exportExcel() {
    var table = document.getElementById("lead_info");

    var wb = XLSX.utils.table_to_book(table, { sheet: "Salary Report" });

    XLSX.writeFile(wb, "Salary_Report.xlsx");
}
</script>
<!--
<script>
function exportExcel() {

    var table = document.getElementById("lead_info");

    var wb = XLSX.utils.table_to_book(table, {
        sheet: "Salary Report"
    });

    var ws = wb.Sheets["Salary Report"];

    // Get AK column cells from table
    var rows = table.querySelectorAll("tr");

    rows.forEach(function(row, index) {

        // AK = column 37 (A=1, AK=37)
        var td = row.cells[41];

        if (td) {

            var excelRow = index + 1;
            var cellRef = "AO" + excelRow;

            ws[cellRef] = {
                t: "s",
                v: td.innerText.trim()
            };
        }
    });

    XLSX.writeFile(wb, "Salary_Report.xlsx");
}
</script>
-->
</body>
</html>
<?php
}
?>
