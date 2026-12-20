<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */



include_once('chklogin.php');
// if (!checkHRAccess($conn)) {
    // header("Location: u_index.php");
    // exit;
// }

if ($val == 1) {

    include_once('payroll_salary_functions.php');

    $companyId = (int)$_SESSION['company_id'];
    $companyName = isset($_SESSION['company']) ? $_SESSION['company'] : '';
    $company = isset($_SESSION['company']) ? $_SESSION['company'] : '';

    $pageError = '';
    $pageSuccess = '';

    $preview = array();

    $selectedEmployee = isset($_REQUEST['emp_sno'])
        ? (int)$_REQUEST['emp_sno']
        : 0;

    $selectedMonth = isset($_REQUEST['month'])
        ? (int)$_REQUEST['month']
        : (int)date('n', strtotime('-1 month'));

    $selectedYear = isset($_REQUEST['year'])
        ? (int)$_REQUEST['year']
        : (int)date('Y');


    $manualExtras = array(
        'incentive' => isset($_REQUEST['incentive']) && is_numeric($_REQUEST['incentive'])
            ? (float)$_REQUEST['incentive']
            : null,

        'arrears' => isset($_REQUEST['arrears']) && is_numeric($_REQUEST['arrears'])
            ? (float)$_REQUEST['arrears']
            : null,

        'performance_sharing' => isset($_REQUEST['performance_sharing']) && is_numeric($_REQUEST['performance_sharing'])
            ? (float)$_REQUEST['performance_sharing']
            : null,

        'other_deduction' => isset($_REQUEST['other_deduction']) && is_numeric($_REQUEST['other_deduction'])
            ? (float)$_REQUEST['other_deduction']
            : null
    );


    if ($selectedMonth < 1 || $selectedMonth > 12) {
        $selectedMonth = (int)date('n');
    }

    if ($selectedYear < 2020 || $selectedYear > 2100) {
        $selectedYear = (int)date('Y');
    }


    /*
     * Prepare / Preview Salary
     */
    if (
        $selectedEmployee > 0 &&
        (
            isset($_POST['preview_salary']) ||
            isset($_POST['save_salary'])
        )
    ) {

        $preview = ps_prepare_salary(
            $conn,
            $company,
            $selectedEmployee,
            $selectedYear,
            $selectedMonth,
            $manualExtras
        );


        if (!empty($preview['error'])) {
            $pageError = $preview['error'];
        }
    }


    /*
     * Save Salary
     */
    if (
        isset($_POST['save_salary']) &&
        empty($pageError) &&
        !empty($preview)
    ) {

        $salaryDate = $preview['dates']['end'];


        $alreadySaved = ps_one(
            $conn,
            "SELECT sno FROM salary
             WHERE company_id='" . $companyId . "'
             AND emp_sno='" . (int)$preview['employee']['sno'] . "'
             AND date >= '" . ps_sql($conn, $preview['dates']['start']) . "'
             AND date <= '" . ps_sql($conn, $salaryDate) . "'
             LIMIT 1"
        );


        if (!empty($alreadySaved)) {

            $pageError = 'Salary is already prepared for this employee and month. Edit the existing salary instead of creating a duplicate.';

        } else {

            $employee = $preview['employee'];
            $history = $preview['history'];
            $amount = $preview['amounts'];
            $attendance = $preview['attendance'];
            $leaves = $preview['leaves'];
            $settings = $preview['setting'];

            $monthLabel = date(
                'F, Y',
                strtotime($preview['dates']['start'])
            );


            $unpaidDeduction = round(
                ps_number($history['gross_monthly_salary'])
                * $preview['unpaid_days']
                / $preview['dates']['days'],
                2
            );

            /*
             * This snapshot keeps the proof of how this salary was prepared.
             * Future payroll-setting or formula changes will not change this
             * already prepared salary's audit details.
             */
            $calculationSnapshot = array(
			
                'branch_code' => $preview['branch_code'],
				'professional_tax' => ps_number($amount['professional_tax']),
                'salary_period_start' => $preview['dates']['start'],
                'salary_period_end' => $preview['dates']['end'],
                'salary_history_sno' => isset($history['sno']) ? (int)$history['sno'] : 0,
                'payroll_setting_sno' => isset($settings['sno']) ? (int)$settings['sno'] : 0,
                'formula_profile_id' => isset($preview['profile']['id']) ? (int)$preview['profile']['id'] : 0,
                'formula_profile_version' => isset($preview['profile']['version_no']) ? (int)$preview['profile']['version_no'] : 0,
                'attendance' => array(
                    'present_days' => ps_number($attendance['present_days']),
                    'half_days' => ps_number($attendance['half_days']),
                    'late_count' => ps_number($attendance['late_count']),
                    'early_count' => ps_number($attendance['early_count']),
                    'late_early_half_days' => ps_number($attendance['late_early_half_days']),
                    'after_11_half_days' => ps_number($attendance['after_11_half_days']),
                    'short_hours_minutes' => ps_number($attendance['short_hours_minutes']),
                    'short_hours_deduction_days' => ps_number($attendance['short_hours_deduction_days'])
                ),
                'leave' => $leaves,
                'sandwich' => isset($preview['sandwich']) ? $preview['sandwich'] : array(),
                'unpaid_date_proof' => isset($preview['unpaid_date_proof']) ? $preview['unpaid_date_proof'] : array(),
                'overtime_breakup' => isset($preview['overtime_breakup']) ? $preview['overtime_breakup'] : array(),
                'weekly_off_work_breakup' => isset($preview['weekly_off_work_breakup']) ? $preview['weekly_off_work_breakup'] : array()
            );

            $calculationSnapshotJson = json_encode($calculationSnapshot);
            if ($calculationSnapshotJson === false) {
                $calculationSnapshotJson = '';
            }

            $preparedBy = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
            $preparedAt = date('Y-m-d H:i:s');


            $salaryQuery = "INSERT INTO salary SET

                b_id='0',

                name='" . ps_sql(
                    $conn,
                    !empty($employee['full_name'])
                        ? $employee['full_name']
                        : $employee['name']
                ) . "',

                code='" . ps_sql($conn, $employee['eid']) . "',

                emp_sno='" . (int)$employee['sno'] . "',

                job_type='" . ps_sql($conn, $employee['p_type']) . "',

                bank='" . ps_sql($conn, $employee['bank_name']) . "',

                account_no='" . ps_sql($conn, $employee['acc_no']) . "',

                ifsc_code='" . ps_sql($conn, $employee['ifsc_code']) . "',

                location='" . ps_sql($conn, $employee['location']) . "',

                pan_number='" . ps_sql($conn, $preview['flags']['pan_number']) . "',

                department='" . ps_sql($conn, $employee['department']) . "',

                designation='" . ps_sql($conn, $employee['designation']) . "',

                una='" . ps_sql($conn, $employee['uan']) . "',

                pf_number='" . ps_sql($conn, $preview['flags']['pf_number']) . "',

                esi_number='" . ps_sql($conn, $preview['flags']['esi_number']) . "',

                date='" . ps_sql($conn, $salaryDate) . "',

                salary_period_start='" . ps_sql($conn, $preview['dates']['start']) . "',

                salary_period_end='" . ps_sql($conn, $preview['dates']['end']) . "',

                month='" . ps_sql($conn, $monthLabel) . "',

                branch_code='" . ps_sql($conn, $preview['branch_code']) . "',

                salary_history_sno='" . (int)$history['sno'] . "',

                payroll_setting_sno='" . (int)$settings['sno'] . "',

                formula_profile_id='" . (int)$preview['profile']['id'] . "',

                formula_profile_version='" . (int)$preview['profile']['version_no'] . "',

                basic='" . ps_number($amount['basic_salary']) . "',
				vda='" . ps_number($amount['vda']) . "',

                hra='" . ps_number($amount['hra']) . "',

                ea='" . ps_number($amount['education_allowance']) . "',

                ta='" . ps_number($amount['transport_allowance']) . "',

                bonus='" . ps_number($amount['medical_allowance']) . "',

                emp_tCompensatory='" . ps_number($amount['compensatory_allowance']) . "',

                vm1='" . ps_number($amount['advance_bonus']) . "',

                vm2='" . ps_number($amount['insurance_allowance']) . "',

                vm='" . ps_number($amount['other_allowance']) . "',

                mobile_allownce='" . ps_number($amount['mobile_allowance']) . "',

                incentive='" . ps_number($amount['incentive']) . "',

                pss='" . ps_number($amount['performance_sharing']) . "',

                arrears='" . ps_number($amount['arrears']) . "',

                gross_salary='" . ps_number($preview['gross_salary']) . "',

                employee_pf='" . ps_number($amount['employee_pf']) . "',

                employee_esi='" . ps_number($amount['employee_esi']) . "',

                pf='" . ps_number($amount['employee_pf']) . "',

                esi='" . ps_number($amount['employee_esi']) . "',

                tds='" . ps_number($amount['tds']) . "',
				
				professional_tax='" . ps_number($amount['professional_tax']) . "',

                other='" . ps_number($amount['other_deduction']) . "',

                npl='" . ps_number($unpaidDeduction) . "',

                total_d='" . ps_number($preview['total_deduction']) . "',

                total_deduction='" . ps_number($preview['total_deduction']) . "',

                nsbd='" . ps_number($preview['gross_salary']) . "',

                nsc='" . ps_number($preview['net_salary']) . "',

                net_salary='" . ps_number($preview['net_salary']) . "',

                net_salary_before_overtime='" . ps_number($preview['net_salary_before_overtime']) . "',

                total_payable_salary='" . ps_number($preview['net_salary']) . "',

                ctc='" . ps_number($preview['ctc']) . "',

                employer_pf='" . ps_number($amount['employer_pf']) . "',

                employer_esi='" . ps_number($amount['employer_esi']) . "',

                emp_welf_amt='" . ps_number($amount['employee_welfare']) . "',

                emplr_welf_amt='" . ps_number($amount['employer_welfare']) . "',
				
				employer_bonus_provision='" . ps_number(
				isset($amount['employer_bonus_provision'])
				? $amount['employer_bonus_provision']
				: 0
				) . "',

				gratuity_provision='" . ps_number(
				isset($amount['gratuity'])
				? $amount['gratuity']
				: 0
				) . "',

                admin_charges='" . ps_number($amount['pf_admin_charge']) . "',

                total_days_in_month='" . (int)$preview['dates']['days'] . "',

                total_company_working_days='" .
                    ($preview['dates']['days']
                    - $preview['weekly_off_days']
                    - $preview['holiday_days']) . "',

                holidays='" . ps_number($preview['holiday_days']) . "',

                tot_num_sundays='" . ps_number($preview['weekly_off_days']) . "',

                present_days='" .
                    ps_number(
                        $attendance['present_days']
                        + $attendance['half_days']
                    ) . "',

                deduction_days='" . ps_number($leaves['unpaid_leave']) . "',

                paid_leave='" . ps_number($leaves['paid_leave']) . "',

                total_overtime='" . ps_number($preview['overtime_paid_hours']) . "',

                overtime_payment='" . ps_number($amount['overtime_payment']) . "',

                weekly_off_work_payment='" . ps_number($amount['weekly_off_work_payment']) . "',

                total_paid_days='" . ps_number($preview['paid_days']) . "',

                regular_paid_days='" . ps_number($preview['regular_paid_days']) . "',

                unpaid_days='" . ps_number($preview['unpaid_days']) . "',

                overtime_Day='" . ps_number($preview['overtime_days']) . "',

                extra_punching='0',

                extra_working_payment='" .
                    ps_number(
                        $amount['overtime_payment']
                        + $amount['weekly_off_work_payment']
                    ) . "',

                after_11_punch_count='" . ps_number($attendance['after_11_half_days']) . "',

                short_hours='" . ps_number($attendance['short_hours_deduction_days']) . "',

                short_hrs='" . ps_number($attendance['short_hours_minutes']) . "',

                late_count='" . (int)$attendance['late_count'] . "',

                early_count='" . (int)$attendance['early_count'] . "',

                late_early_half_days='" . ps_number($attendance['late_early_half_days']) . "',

                sandwich_unpaid_days='" . ps_number($preview['sandwich']['sandwich_unpaid_days']) . "',

                calculation_snapshot='" . ps_sql($conn, $calculationSnapshotJson) . "',

                prepared_by='" . $preparedBy . "',

                prepared_at='" . $preparedAt . "',

                company='" . ps_sql($conn, $companyName) . "',

                company_id='" . $companyId . "',

                sal_gen='individual'";


            if (mysqli_query($conn, $salaryQuery)) {

    // Abhi insert hui salary ki ID
    $salarySno = mysqli_insert_id($conn);

    // Isi salary ka TDS snapshot save hoga
    $tdsSaved = ps_save_salary_tds_details(
        $conn,
        $salarySno,
        $companyId,
        $employee['sno'],
        $preview['tds_details']
    );

    if (!$tdsSaved) {
        $pageError = 'Salary saved, but TDS details could not be saved: ' . mysqli_error($conn);
    } else {
        $pageSuccess =
            'Salary prepared successfully. Net Salary: '
            . number_format($preview['net_salary'], 2);
    }

} else { 

                $pageError =
                    'Salary could not be saved: '
                    . mysqli_error($conn);
            }
        }
    }


    /*
     * Employee List
     */
    $employees = ps_rows(
        $conn,
        "SELECT sno,eid,name,full_name,p_type,location
         FROM employee
         WHERE company='" . $company . "'
         AND status NOT IN (
             'Resigned',
             'Terminated',
             'Absconded',
             ''
         )
         ORDER BY full_name,name"
    );


    include_once('head.php');
    include_once('header.php');
    include_once('sidebar.php');

?>

<style>
:root{--ps-primary:#2563eb;--ps-primary-dark:#1d4ed8;--ps-text:#111827;--ps-muted:#64748b;--ps-border:#e2e8f0;--ps-bg:#f5f7fb}
.salary-input{
	margin-top:20px;
}
.content-wrapper{min-height:calc(100vh - 50px)!important;background:var(--ps-bg)!important}.content-bar{padding:16px 24px 0!important}.content-bar .breadcrumb{margin:0!important;padding:0!important;background:transparent!important;font-size:13px}.content-bar .breadcrumb,.content-bar .breadcrumb a,.content-bar .breadcrumb .active{color:var(--ps-text)!important}.content-header{display:flex!important;align-items:center!important;margin:20px 0!important;padding:0 24px!important;background:transparent!important}.content-header h1{display:inline-flex;align-items:center;margin:0!important;color:var(--ps-text)!important;font-size:25px!important;font-weight:700!important}.content-header h1:before{width:5px;height:27px;margin-right:11px;border-radius:8px;background:var(--ps-primary);content:''}
.salary-page{padding:0 24px 30px!important}.salary-page .portlet{margin:0 0 18px!important;overflow:hidden;border:1px solid var(--ps-border)!important;border-radius:14px!important;background:#fff!important;box-shadow:0 3px 15px rgba(15,23,42,.05)!important}.salary-page .portlet-title{display:flex;align-items:center;justify-content:space-between;min-height:62px!important;padding:0 18px!important;border:0!important;border-bottom:1px solid #edf1f5!important;background:#fff!important}.salary-page .portlet-title .caption{color:var(--ps-text)!important;font-size:15px!important;font-weight:700!important}.salary-page .portlet-title .caption i{margin-right:8px;color:var(--ps-primary)!important}.salary-page .portlet-body{padding:0!important;background:#fff!important}.salary-page .form-body>form{margin:0!important;padding:15px 15px 0!important}.salary-page .form-group{margin-bottom:15px!important}.salary-page label,.salary-page .salary-input label{display:block;margin:0 0 6px;color:var(--ps-text);font-size:14px;font-weight:600}.salary-page .form-control,.salary-page .salary-input input{width:100%;height:38px!important;margin:0!important;border:1px solid #dbe2ea!important;border-radius:7px!important;box-shadow:none!important;color:var(--ps-text)!important;font-size:12px!important}.salary-page .form-control:focus,.salary-page .salary-input input:focus{border-color:#93c5fd!important;box-shadow:0 0 0 2px rgba(37,99,235,.08)!important}.salary-page .btn-primary{height:38px;border:1px solid var(--ps-primary);border-radius:7px;background:var(--ps-primary);font-size:12px;font-weight:600}.salary-page .btn-primary:hover{border-color:var(--ps-primary-dark);background:var(--ps-primary-dark)}.salary-page .salary-stat{min-height:72px;margin:0 0 12px;padding:11px 13px;border:1px solid #e8edf3;border-radius:8px;background:#fff}.salary-page .salary-stat strong{display:block;margin-top:3px;color:var(--ps-text);font-size:15px}.salary-page .salary-stat span{color:var(--ps-muted);font-size:14px}.salary-page .salary-value{color:var(--ps-text)}.salary-page .readonly-box{background:#f8fafc}.salary-page .pay-error,.salary-page .pay-success{margin:0 0 18px;padding:13px 15px;border-radius:8px;font-size:13px}.salary-page .pay-error{border:1px solid #fecdd3;background:#fff1f2;color:#9f1239}.salary-page .pay-success{border:1px solid #a7f3d0;background:#ecfdf5;color:#065f46}.salary-page .section-help,.salary-page .summary-line{color:var(--ps-muted);font-size:14px}.salary-page .table{margin-bottom:0!important}.salary-page .table th{border-color:var(--ps-border)!important;background:#f8fafc!important;color:var(--ps-text)!important;font-size:11px!important;text-transform:uppercase}.salary-page .table td{border-color:#eef2f5!important;color:var(--ps-text)!important;font-size:13px!important}.salary-page .table-striped>tbody>tr:nth-of-type(odd){background:#fff}.salary-page .table-striped>tbody>tr:hover{background:#f8fbff}
@media(max-width:767px){.content-bar{padding:12px 14px 0!important}.content-header{margin:15px 0!important;padding:0 14px!important}.content-header h1{font-size:21px!important}.salary-page{padding:0 14px 25px!important}.salary-page .form-body>form{padding:14px 12px 0!important}.salary-page [class*='col-md-3']{margin-bottom:8px}}
</style>


<div class="content-wrapper">

    <section class="content-bar">

        <!-- <ol class="breadcrumb">

            <li>
                <a href="../index.php">
                    <i class="fa fa-home"></i>
                    Dashboard
                </a>
            </li>

            <li>
                Human Resource
            </li>

            <li class="active">
                Prepare Salary
            </li>

        </ol> --> 

    </section>


    <section class="content-header">
        <h1>Prepare Salary</h1>
    </section>


    <section class="salary-page">


        <?php if ($pageError !== '') { ?>

            <div class="pay-error">
                <?php
                echo htmlspecialchars(
                    $pageError,
                    ENT_QUOTES,
                    'UTF-8'
                );
                ?>
            </div>

        <?php } ?>


        <?php if ($pageSuccess !== '') { ?>

            <div class="pay-success">
                <?php
                echo htmlspecialchars(
                    $pageSuccess,
                    ENT_QUOTES,
                    'UTF-8'
                );
                ?>
            </div>

        <?php } ?>


        <!-- Prepare Salary -->

        <div class="portlet box yellow">

            <div class="portlet-title">

                <div class="caption">
                    <i class="fa fa-calendar"></i>
                    Prepare Salary
                </div>

            </div>


            <div class="portlet-body form">

                <div class="form-body">

                    <form method="post">

                        <div class="row">


<div class="form-group col-md-3">

                                <label>
                                     Select Location/Branch
                                </label>
							<select class="form-control search_list input-circle-right select2" name="emp_location" id="emp_location" onchange="getemp(this.value)">
								<option value="">--Select Branch--</option>

								<?php 
								$qry_b = "SELECT * 
										  FROM branch_master 
										  WHERE company_id='".$_SESSION['company_id']."' 
										  AND branch_code IS NOT NULL 
										  AND branch_code != '' 
										  ORDER BY branch_code";

								$rs_b = mysqli_query($conn, $qry_b);

								while($row_b = mysqli_fetch_assoc($rs_b)){
								?>
									<option value="<?php echo $row_b['id']; ?>">
										<?php echo htmlspecialchars($row_b['branch_code']); ?>
									</option>
								<?php
								}
								?>
							</select>
							</div>
                            <!-- Employee -->

                            <div class="form-group col-md-3">

                                <label>
                                     Employee Name
                                </label>

                                <select
                                    class="form-control search_list select2"
                                    name="emp_sno" id="empname"
                                    required
                                >

                                    <option value="">
                                        -- Select Employee --
                                    </option>


                                   

                                </select>

                            </div>


                            <!-- Salary Month -->

                            <div class="form-group col-md-3">

                                <label>
                                    Salary Month
                                </label>

                                <select
                                    class="form-control select2"
                                    name="month"
                                    required
                                >

                                    <?php for ($i = 1; $i <= 12; $i++) { ?>

                                        <option
                                            value="<?php echo $i; ?>"
                                            <?php
                                            echo $selectedMonth === $i
                                                ? 'selected'
                                                : '';
                                            ?>
                                        >

                                            <?php
                                            echo date(
                                                'F',
                                                mktime(0, 0, 0, $i, 1)
                                            );
                                            ?>

                                        </option>

                                    <?php } ?>

                                </select>

                            </div>


                            <!-- Salary Year -->

                            <div class="form-group col-md-3">

                                <label>
                                    Salary Year
                                </label>

                                <input
                                    class="form-control"
                                    type="number"
                                    name="year"
                                    value="<?php echo $selectedYear; ?>"
                                    min="2020"
                                    max="2100"
                                    required
                                >

                            </div>


                            <!-- Submit -->

                            <div class="form-group col-md-3">

                                <label>
                                    &nbsp;
                                </label>

                                <button
                                    type="submit"
                                    name="preview_salary"
                                    value="1"
                                    class="btn btn-primary btn-block"
                                >
                                    Submit / Calculate
                                </button>

                            </div>


                        </div>

                    </form>

                </div>

            </div>

        </div>


        <?php

        if (
            !empty($preview) &&
            empty($pageError)
        ) {

            $emp = $preview['employee'];
            $hist = $preview['history'];
            $amt = $preview['amounts'];
            $att = $preview['attendance'];
            $lev = $preview['leaves'];
			


	$lateCount = isset($att['late_count']) ? (int)$att['late_count'] : 0;
$earlyCount = isset($att['early_count']) ? (int)$att['early_count'] : 0;
$lateEarlyEventCount = isset($att['late_early_event_count']) ? (int)$att['late_early_event_count'] : 0;

$lateEarlyHalfDays = isset($att['late_early_half_days'])
    ? (float)$att['late_early_half_days']
    : 0;

$afterElevenHalfDays = isset($att['after_11_half_days'])
    ? (float)$att['after_11_half_days']
    : 0;

$lateEarlyDetails = isset($att['late_early_details'])
    ? $att['late_early_details']
    : array();

$halfDayDetails = isset($att['half_day_details'])
    ? $att['half_day_details']
    : array();
	
	
	$attendanceMode = isset($preview['attendance_mode'])
    ? $preview['attendance_mode']
    : 'working_hours';

$monthlyRequiredMinutes = isset($preview['monthly_required_minutes'])
    ? (int)$preview['monthly_required_minutes']
    : 0;

$monthlyWorkedMinutes = isset($preview['monthly_worked_minutes'])
    ? (int)$preview['monthly_worked_minutes']
    : 0;

$sandwich = isset($preview['sandwich'])
    ? $preview['sandwich']
    : array();

$sandwichUnpaidDays = isset($sandwich['sandwich_unpaid_days'])
    ? (float)$sandwich['sandwich_unpaid_days']
    : 0;

$sandwichBlocks = isset($sandwich['sandwich_blocks'])
    ? $sandwich['sandwich_blocks']
    : array();

$sandwichDates = isset($sandwich['sandwich_dates'])
    ? $sandwich['sandwich_dates']
    : array();
	
	
	/* =========================================================
   APPLIED SHIFT DETAILS FOR SALARY PREVIEW
   ========================================================= */

$appliedShift = isset($preview['applied_shift'])
    ? $preview['applied_shift']
    : array();

$shiftName = !empty($appliedShift['shift_name'])
    ? $appliedShift['shift_name']
    : 'Branch Default Shift';

$shiftCode = !empty($appliedShift['shift_code'])
    ? $appliedShift['shift_code']
    : '';

$shiftPunchIn = !empty($preview['setting']['Punch_in'])
    ? date('h:i A', strtotime($preview['setting']['Punch_in']))
    : '-';

$shiftPunchOut = !empty($preview['setting']['Punch_out'])
    ? date('h:i A', strtotime($preview['setting']['Punch_out']))
    : '-';

$requiredShiftMinutes = isset($preview['required_minutes_per_day'])
    ? (int)$preview['required_minutes_per_day']
    : 0;

$requiredShiftHours = $requiredShiftMinutes > 0
    ? round($requiredShiftMinutes / 60, 2) . ' Hours'
    : '-';

            $extraIncentive =
                $manualExtras['incentive'] === null
                    ? $amt['incentive']
                    : $manualExtras['incentive'];


            $extraArrears =
                $manualExtras['arrears'] === null
                    ? $amt['arrears']
                    : $manualExtras['arrears'];


            $extraPss =
                $manualExtras['performance_sharing'] === null
                    ? $amt['performance_sharing']
                    : $manualExtras['performance_sharing'];


            $extraOther =
                $manualExtras['other_deduction'] === null
                    ? $amt['other_deduction']
                    : $manualExtras['other_deduction'];

        ?>


            <!-- Salary Details -->

            <div class="portlet box" style="background:#C49F47;">

                <div class="portlet-title">

                    <div class="caption">
                        <i class="fa fa-user"></i>
                        Salary Details
                    </div>

                </div>


                <div class="portlet-body">

                    <div class="container-fluid">
                    <div class="row">


                        <div class="col-md-3 salary-stat">

                            <span>Name</span>

                            <strong>
                                <?php
                                echo htmlspecialchars(
                                    !empty($emp['full_name'])
                                        ? $emp['full_name']
                                        : $emp['name'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                );
                                ?>
                            </strong>

                        </div>

                        <div class="col-md-3 salary-stat">

                            <span>Weekly Off / Holiday Worked</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $preview['weekly_off_work_days'],
                                    2
                                );
                                ?> Day(s)
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>Eligible Overtime Hours</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $preview['overtime_raw_hours'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>Overtime Multiplier</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $preview['overtime_multiplier'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>Employee Code</span>

                            <strong>
                                <?php
                                echo htmlspecialchars(
                                    $emp['eid'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>Location / Branch</span>

                            <strong>
                                <?php
                                echo htmlspecialchars(
                                    $preview['branch_code'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>Job Type</span>

                            <strong>
                                <?php
                                echo htmlspecialchars(
                                    $emp['p_type'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>Month</span>

                            <strong>
                                <?php
                                echo date(
                                    'F, Y',
                                    strtotime($preview['dates']['start'])
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>Basic Salary</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $amt['basic_salary'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>
						
						
						<div class="col-md-3 salary-stat">

						<span>VDA</span>

						<strong>
							<?php
							echo number_format(
								isset($amt['vda']) ? $amt['vda'] : 0,
								2
							);
							?>
						</strong>

						</div>


                        <div class="col-md-3 salary-stat">

                            <span>HRA</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $amt['hra'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>Transport Allowance</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $amt['transport_allowance'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>Education Allowance</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $amt['education_allowance'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>Medical Allowance</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $amt['medical_allowance'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>Mobile Allowance</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $amt['mobile_allowance'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>Advance Bonus</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $amt['advance_bonus'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>Insurance</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $amt['insurance_allowance'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>Other Allowance</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $amt['other_allowance'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>Compensatory Allowance</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $amt['compensatory_allowance'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>Gross Salary</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $preview['gross_salary'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>PF Employee</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $amt['employee_pf'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>
						
						
						


                        <div class="col-md-3 salary-stat">

                            <span>ESI Employee</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $amt['employee_esi'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>PF Employer</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $amt['employer_pf'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>ESI Employer</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $amt['employer_esi'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>
						
						
						<div class="col-md-3 salary-stat">

    <span>Applied Shift</span>

    <strong>
        <?php
        echo htmlspecialchars(
            $shiftName,
            ENT_QUOTES,
            'UTF-8'
        );

        if ($shiftCode != '') {
            echo ' (' .
                htmlspecialchars(
                    $shiftCode,
                    ENT_QUOTES,
                    'UTF-8'
                ) .
                ')';
        }
        ?>
    </strong>

</div>


<div class="col-md-3 salary-stat">

    <span>Shift Timing</span>

    <strong>
        <?php
        echo $shiftPunchIn . ' to ' . $shiftPunchOut;
        ?>
    </strong>

</div>


<div class="col-md-3 salary-stat">

    <span>Required Working Hours</span>

    <strong>
        <?php
        echo $requiredShiftHours;
        ?>
    </strong>

</div>


                        <div class="col-md-3 salary-stat">

                            <span>Employee Welfare</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $amt['employee_welfare'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>Employer Welfare</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $amt['employer_welfare'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>
						
						
						<div class="col-md-3 salary-stat">

    <span>Employer Bonus Provision</span>

    <strong>
        <?php
        echo number_format(
            isset($amt['employer_bonus_provision'])
                ? $amt['employer_bonus_provision']
                : 0,
            2
        );
        ?>
    </strong>

</div>


<div class="col-md-3 salary-stat">

    <span>Gratuity Provision</span>

    <strong>
        <?php
        echo number_format(
            isset($amt['gratuity'])
                ? $amt['gratuity']
                : 0,
            2
        );
        ?>
    </strong>

</div>


                        <div class="col-md-3 salary-stat">

                            <span>Admin Charges</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $amt['pf_admin_charge'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>Applied Formula</span>

                            <strong>
                                <?php
                                echo htmlspecialchars(
                                    $preview['profile']['profile_name'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                );
                                ?>
                            </strong>

                        </div>


                    </div>
                    </div>

                </div>

            </div>


            <!-- Attendance and Leave Summary -->

            <div class="portlet box yellow">

                <div class="portlet-title">

                    <div class="caption">
                        <i class="fa fa-calendar"></i>
                        Attendance and Leave Summary
                    </div>

                </div>


                <div class="portlet-body">

                    <div class="container-fluid">
                    <div class="row">


                        <div class="col-md-3 salary-stat">

                            <span>Total Month Days</span>

                            <strong>
                                <?php
                                echo (int)$preview['dates']['days'];
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>Company Working Days</span>

                            <strong>
                                <?php

                                echo
                                    (int)$preview['dates']['days']
                                    - (int)$preview['weekly_off_days']
                                    - (int)$preview['holiday_days'];

                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>Company Holidays</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $preview['holiday_days'],
                                    0
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>Weekly Off</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $preview['weekly_off_days'],
                                    0
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>Present (Punching)</span>

                            <strong>
                                <?php

                                echo number_format(
                                    $att['present_days']
                                    + $att['half_days'],
                                    2
                                );

                                ?>
                            </strong>

                        </div>


                    <div class="col-md-3 salary-stat">
    <span>Late Coming</span>
    <strong><?php echo $lateCount; ?></strong>
</div>

<div class="col-md-3 salary-stat">
    <span>Early Leaving</span>
    <strong><?php echo $earlyCount; ?></strong>
</div>

<div class="col-md-3 salary-stat">
    <span>Late / Early Total</span>
    <strong><?php echo $lateEarlyEventCount; ?></strong>
</div>

<div class="col-md-3 salary-stat">
    <span>Late / Early Half Days</span>
    <strong><?php echo number_format($lateEarlyHalfDays, 2); ?></strong>
</div>

<div class="col-md-3 salary-stat">
    <span>After 11 AM Half Days</span>
    <strong><?php echo number_format($afterElevenHalfDays, 2); ?></strong>
</div>


                        <div class="col-md-3 salary-stat">

                            <span>Approved Paid Leave</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $lev['paid_leave'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>Overtime (Paid Hours)</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $preview['overtime_paid_hours'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>




                        <div class="col-md-3 salary-stat">

                            <span>Total Salary Days</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $preview['paid_days'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>


                        <div class="col-md-3 salary-stat">

                            <span>No Paid Days</span>

                            <strong>
                                <?php
                                echo number_format(
                                    $preview['unpaid_days'],
                                    2
                                );
                                ?>
                            </strong>

                        </div>
						
						
						<div class="col-md-3 salary-stat">
    <span>Attendance Mode</span>
    <strong>
        <?php echo ucwords(str_replace('_', ' ', $attendanceMode)); ?>
    </strong>
</div>

<div class="col-md-3 salary-stat">
    <span>Sandwich Unpaid Days</span>
    <strong><?php echo number_format($sandwichUnpaidDays, 2); ?></strong>
</div>

<?php if ($attendanceMode === 'monthly_hours') { ?>

<div class="col-md-3 salary-stat">
    <span>Monthly Required Hours</span>
    <strong><?php echo number_format($monthlyRequiredMinutes / 60, 2); ?></strong>
</div>

<div class="col-md-3 salary-stat">
    <span>Monthly Worked Hours</span>
    <strong><?php echo number_format($monthlyWorkedMinutes / 60, 2); ?></strong>
</div>

<?php } ?>


                    </div>
                    </div>

                </div>

            </div>




<?php
if (
    isset($preview['overtime_breakup'])
    && is_array($preview['overtime_breakup'])
    && php8_count($preview['overtime_breakup']) > 0
) {
?>

<!--<div class="portlet box blue">

    <div class="portlet-title">
        <div class="caption">
            <i class="fa fa-clock-o"></i>
            Overtime Date-wise Breakup
        </div>
    </div>

    <div class="portlet-body">

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Total Worked</th>
                        <th>Required Working</th>
                        <th>Extra Time</th>
                        <th>Eligible Overtime</th>
                        <th>Paid Overtime Hours</th>
                        <th>Overtime Amount</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $total_paid_overtime_hours = 0;
                    $total_overtime_amount = 0;

                    foreach ($preview['overtime_breakup'] as $overtime_row) {

                        $worked_minutes = (int)$overtime_row['worked_minutes'];
                        $required_minutes = (int)$overtime_row['required_minutes'];
                        $extra_minutes = (int)$overtime_row['extra_minutes'];

                        $worked_hours = floor($worked_minutes / 60);
                        $worked_balance_minutes = $worked_minutes % 60;

                        $required_hours = floor($required_minutes / 60);
                        $required_balance_minutes = $required_minutes % 60;

                        $extra_hours = floor($extra_minutes / 60);
                        $extra_balance_minutes = $extra_minutes % 60;

                        $total_paid_overtime_hours += (float)$overtime_row['paid_hours'];
                        $total_overtime_amount += (float)$overtime_row['amount'];
                    ?>

                    <tr>
                        <td>
                            <?php
                            echo date(
                                'd-M-Y',
                                strtotime($overtime_row['date'])
                            );
                            ?>
                        </td>

                        <td>
                            <?php
                            echo $worked_hours . ' Hr ' . $worked_balance_minutes . ' Min';
                            ?>
                        </td>

                        <td>
                            <?php
                            echo $required_hours . ' Hr ' . $required_balance_minutes . ' Min';
                            ?>
                        </td>

                        <td>
                            <?php
                            echo $extra_hours . ' Hr ' . $extra_balance_minutes . ' Min';
                            ?>
                        </td>

                        <td>
                            <?php
                            echo number_format(
                                $overtime_row['extra_hours'],
                                2
                            );
                            ?>
                        </td>

                        <td>
                            <?php
                            echo number_format(
                                $overtime_row['paid_hours'],
                                2
                            );
                            ?>
                        </td>

                        <td>
                            ₹ <?php
                            echo number_format(
                                $overtime_row['amount'],
                                2
                            );
                            ?>
                        </td>
                    </tr>

                    <?php } ?>

                </tbody>

                <tfoot>
                    <tr class="info">
                        <th colspan="5" class="text-right">
                            Total Overtime
                        </th>

                        <th>
                            <?php
                            echo number_format(
                                $total_paid_overtime_hours,
                                2
                            );
                            ?> Hours
                        </th>

                        <th>
                            ₹ <?php
                            echo number_format(
                                $total_overtime_amount,
                                2
                            );
                            ?>
                        </th>
                    </tr>
                </tfoot>

            </table>

        </div>

    </div>

</div>
--!>
<?php
}
?>



<?php
if (
    isset($preview['unpaid_date_proof'])
    && is_array($preview['unpaid_date_proof'])
    && php8_count($preview['unpaid_date_proof']) > 0
) {
?>
<!--<div class="portlet box red" style="margin-top:15px;">
    <div class="portlet-title">
        <div class="caption">
            <i class="fa fa-calendar-times-o"></i>
            Unpaid Days Date-wise Proof
        </div>
    </div>

    <div class="portlet-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th style="width:80px;">Sr. No.</th>
                    <th>Date</th>
                    <th style="width:150px;">Unpaid Day</th>
                    <th>Reason</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $unpaid_sr_no = 1;

                foreach (
                    $preview['unpaid_date_proof']
                    as $unpaid_row
                ) {
                ?>
                <tr>
                    <td><?php echo $unpaid_sr_no; ?></td>

                    <td>
                        <?php
                        echo date(
                            'd-m-Y (l)',
                            strtotime($unpaid_row['date'])
                        );
                        ?>
                    </td>

                    <td>
                        <?php
                        echo number_format(
                            $unpaid_row['unpaid_day'],
                            2
                        );
                        ?>
                    </td>

                    <td>
                        <?php echo $unpaid_row['reason']; ?>
                    </td>
                </tr>
                <?php
                    $unpaid_sr_no++;
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
-->
<?php
}
?>


<?php if (!empty($lateEarlyDetails) || !empty($halfDayDetails)) { ?>

    <!--<hr>

    <h4>Late / Early and Half Day Proof</h4>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Punch In</th>
                    <th>Punch Out</th>
                    <th>Late</th>
                    <th>Early</th>
                    <th>Half Day</th>
                    <th>Reason</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $proofDates = array_unique(
                    array_merge(
                     array_keys($lateEarlyDetails),
array_keys($halfDayDetails),
array_keys($sandwichDates)
                    )
                );

                sort($proofDates);

                foreach ($proofDates as $proofDate) {

                    $lateData = isset($lateEarlyDetails[$proofDate])
                        ? $lateEarlyDetails[$proofDate]
                        : array();

                    $halfDayReason = isset($halfDayDetails[$proofDate])
                        ? $halfDayDetails[$proofDate]
                        : '';
						
						$sandwichReason = isset($sandwichDates[$proofDate])
    ? 'Sandwich policy unpaid day'
    : '';
                ?>
                    <tr>
                        <td>
                            <?php echo date('d-m-Y (l)', strtotime($proofDate)); ?>
                        </td>

                        <td>
                            <?php
                            echo !empty($lateData['punch_in'])
                                ? $lateData['punch_in']
                                : '-';
                            ?>
                        </td>

                        <td>
                            <?php
                            echo !empty($lateData['punch_out'])
                                ? $lateData['punch_out']
                                : '-';
                            ?>
                        </td>

                        <td>
                            <?php echo !empty($lateData['late']) ? 'Yes' : 'No'; ?>
                        </td>

                        <td>
                            <?php echo !empty($lateData['early']) ? 'Yes' : 'No'; ?>
                        </td>

                        <td>
                            <?php
                            echo !empty($lateData['deduction_applied'])
                                || $halfDayReason != ''
                                ? 'Yes'
                                : 'No';
                            ?>
                        </td>

                        <td>
                            <?php
                       
echo $sandwichReason !== ''
    ? $sandwichReason
    : (
        $halfDayReason !== ''
            ? $halfDayReason
            : 'Late / early counted only'
    );
?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <p class="summary-line">
        Relaxation Time:
        <?php echo (int)$preview['setting']['Punch_limit']; ?> minutes
        &nbsp; | &nbsp;
        Half Day After:
        <?php echo (int)$preview['setting']['late_early_count']; ?>
        late / early events
    </p>-->

<?php } ?>
            <!-- Adjustments and Final Salary -->

            <div class="portlet box green">

                <div class="portlet-title">

                    <div class="caption">
                        <i class="fa fa-edit"></i>
                        Adjustments and Final Salary
                    </div>

                </div>


                <div class="portlet-body form" style="margin-top:-40px !important;">

                    <div class="form-body" >


                        <form method="post">

                            <input
                                type="hidden"
                                name="emp_sno"
                                value="<?php echo $selectedEmployee; ?>"
                            >

                            <input
                                type="hidden"
                                name="month"
                                value="<?php echo $selectedMonth; ?>"
                            >

                            <input
                                type="hidden"
                                name="year"
                                value="<?php echo $selectedYear; ?>"
                            >


                            <div class="row" style="">


                                <!-- Incentive -->

                                <div class="col-md-3 salary-input">

                                    <label>
                                        Incentive
                                    </label>

                                    <input
                                        class="form-control"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        id="salary_incentive"
                                        name="incentive"
                                        value="<?php echo $extraIncentive; ?>"
                                    >

                                </div>


                                <!-- Performance Sharing -->

                                <div class="col-md-3 salary-input">

                                    <label>
                                        Performance Sharing Scheme
                                    </label>

                                    <input
                                        class="form-control"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        id="salary_performance_sharing"
                                        name="performance_sharing"
                                        value="<?php echo $extraPss; ?>"
                                    >

                                </div>


                                <!-- Arrears -->

                                <div class="col-md-3 salary-input">

                                    <label>
                                        Arrears
                                    </label>

                                    <input
                                        class="form-control"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        id="salary_arrears"
                                        name="arrears"
                                        value="<?php echo $extraArrears; ?>"
                                    >

                                </div>

					<!-- Professional Tax -->

<div class="col-md-3 salary-input">

    <label>
        Professional Tax
    </label>

    <input
        class="form-control readonly-box"
        type="text"
        readonly
        value="<?php
        echo number_format(
            ps_number($amt['professional_tax']),
            2
        );
        ?>"
    >

</div>

                                <!-- TDS -->

                                <div class="col-md-3 salary-input">

                                    <label>
                                        TDS / Tax Deduction
                                    </label>

                                    <input
                                        class="form-control readonly-box"
                                        type="text"
                                        readonly
                                        value="<?php
                                        echo number_format(
                                            $amt['tds'],
                                            2
                                        );
                                        ?>"
                                    >

                                </div>


                                <!-- Other Deduction -->

                                <div class="col-md-3 salary-input">

                                    <label>
                                        Other Deduction
                                    </label>

                                    <input
                                        class="form-control"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        id="salary_other_deduction"
                                        name="other_deduction"
                                        value="<?php echo $extraOther; ?>"
                                    >

                                </div>


                                <!-- Overtime Amount : auto calculated -->

                                <div class="col-md-3 salary-input">

                                    <label>
                                        Overtime Payment
                                    </label>

                                    <input
                                        class="form-control readonly-box"
                                        type="text"
                                        readonly
                                        
                                        value="<?php
                                        echo number_format(
                                            $amt['overtime_payment'],
                                            2
                                        );
                                        ?>"
                                    >

                                </div>


                                <!-- No Paid Leave Deduction -->

                                <div class="col-md-3 salary-input">

                                    <label>
                                        Weekly Off / Holiday Work Payment
                                    </label>

                                    <input
                                        class="form-control readonly-box"
                                        type="text"
                                        readonly
                                        value="<?php
                                        echo number_format(
                                            $amt['weekly_off_work_payment'],
                                            2
                                        );
                                        ?>"
                                    >

                                </div>

                                <!-- No Paid Leave Deduction -->

                                <div class="col-md-3 salary-input">

                                    <label>
                                        No Paid Leave Deduction
                                    </label>

                                    <input
                                        class="form-control readonly-box"
                                        type="text"
                                        readonly
                                        value="<?php

                                        echo number_format(
                                            $preview['unpaid_days']
                                            * ps_number(
                                                $hist['gross_monthly_salary']
                                            )
                                            / $preview['dates']['days'],
                                            2
                                        );

                                        ?>"
                                    >

                                </div>


                                <!-- Net Salary Before Deductions -->

                                <div class="col-md-3 salary-input">

                                    <label>
                                        Net Salary Before Deductions
                                    </label>

                                    <input
                                        class="form-control readonly-box"
                                        type="text"
                                        readonly
                                        value="<?php
                                        echo number_format(
                                            $preview['gross_salary'],
                                            2
                                        );
                                        ?>"
                                    >

                                </div>


                                <!-- Net Salary -->

                                <div class="col-md-3 salary-input">

                                    <label>
                                        Net Salary
                                    </label>

                                    <input
                                        class="form-control readonly-box"
                                        type="text" id="final_net_salary"
                                        readonly
                                        value="<?php
                                        echo number_format(
                                            $preview['net_salary'],
                                            2
                                        );
                                        ?>"
                                    >

                                </div>


                            </div>


                            <br>


                        </form>


                        <!-- Save Salary -->

                        <form
                            method="post"
                            style="margin-top:10px"
                        >

                            <input
                                type="hidden"
                                name="emp_sno"
                                value="<?php echo $selectedEmployee; ?>"
                            >

                            <input
                                type="hidden"
                                name="month"
                                value="<?php echo $selectedMonth; ?>"
                            >

                            <input
                                type="hidden"
                                name="year"
                                value="<?php echo $selectedYear; ?>"
                            >

                            <input
                                type="hidden"
                                name="incentive"
                                id="save_incentive"
                                value="<?php echo $extraIncentive; ?>"
                            >

                            <input
                                type="hidden"
                                name="arrears"
                                id="save_arrears"
                                value="<?php echo $extraArrears; ?>"
                            >

                            <input
                                type="hidden"
                                name="performance_sharing"
                                id="save_performance_sharing"
                                value="<?php echo $extraPss; ?>"
                            >

                            <input
                                type="hidden"
                                name="other_deduction"
                                id="save_other_deduction"
                                value="<?php echo $extraOther; ?>"
                            >


                            <button
                                type="submit"
                                name="save_salary"
                                value="1"
                                class="btn btn-success" style="float:right;margin-bottom:20px;"
                                onclick="return confirm('Prepare this salary?');"
                            >
                                Prepare Salary
                            </button>

                        </form>


                        <div class="summary-line">

                            Branch setup:
                            <?php

                            echo htmlspecialchars(
                                $preview['branch_code'],
                                ENT_QUOTES,
                                'UTF-8'
                            );

                            ?>.

                            Salary Structure must be approved and active for this month.

                        </div>


                    </div>

                </div>

            </div>


        <?php } ?>


    </section>

</div>


<script>
function getemp(branch_id) {

    var employeeDropdown = $('#empname');

    // Branch select nahi hai
    if (branch_id == '') {
        employeeDropdown.html('<option value="">-Employee Code-</option>');
        employeeDropdown.val('').trigger('change');
        return;
    }

    $.ajax({
        url: 'get_employee_by_branch_new.php',
        type: 'POST',
        data: {
            branch_id: branch_id
        },
        beforeSend: function() {
            employeeDropdown.html('<option value="">Loading...</option>');
            employeeDropdown.val('').trigger('change');
        },
        success: function(response) {

            employeeDropdown.html(response);

            // Select2 refresh
            employeeDropdown.val('').trigger('change');
        },
        error: function() {
            employeeDropdown.html(
                '<option value="">Unable to load employees</option>'
            );
            employeeDropdown.val('').trigger('change');
        }
    });
}

/*
 * Live adjustment calculation.
 * The server has already calculated the base salary, PF, ESI, leave deduction
 * and overtime. Here only the four manual adjustment inputs are changed.
 */
function salaryNumber(value) {
    value = parseFloat(value);
    return isNaN(value) ? 0 : value;
}

var salaryBaseNet = <?php
if (!empty($preview) && isset($preview['net_salary'])) {
    echo json_encode(
        round(
            $preview['net_salary']
            - $extraIncentive
            - $extraPss
            - $extraArrears
            + $extraOther,
            2
        )
    );
} else {
    echo '0';
}
?>;

function updateSalaryNetLive() {
    var incentive = salaryNumber($('#salary_incentive').val());
    var performanceSharing = salaryNumber($('#salary_performance_sharing').val());
    var arrears = salaryNumber($('#salary_arrears').val());
    var otherDeduction = salaryNumber($('#salary_other_deduction').val());

    var finalNet = salaryBaseNet
        + incentive
        + performanceSharing
        + arrears
        - otherDeduction;

    $('#final_net_salary').val(finalNet.toFixed(2));

    /* Keep Prepare Salary form values same as live values. */
    $('#save_incentive').val(incentive.toFixed(2));
    $('#save_performance_sharing').val(performanceSharing.toFixed(2));
    $('#save_arrears').val(arrears.toFixed(2));
    $('#save_other_deduction').val(otherDeduction.toFixed(2));
}

$(document).ready(function() {
    $('#salary_incentive, #salary_performance_sharing, #salary_arrears, #salary_other_deduction').on('input change', function() {
        updateSalaryNetLive();
    });
});
</script>
<script>
$(document).ready(function () {
    var $branch = $('#emp_location');

    if ($branch.find('option[value="1"]').length) {
        $branch.val('1').trigger('change');
    }
});
</script>

<?php


include_once('footer.php');

}




?>