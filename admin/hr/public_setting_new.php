<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');

/*
 * Enhanced Payroll Settings (PHP 5.4 compatible)
 * Complete payroll settings wizard.
 * All company and branch settings are stored in payroll_settings.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function payroll_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function payroll_post($key, $default) {
    return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
}

function payroll_number($key, $default, $min, $max, &$errors, $label) {
    $raw = payroll_post($key, '');
    if ($raw === '') {
        return (float)$default;
    }
    if (!is_numeric($raw)) {
        $errors[] = $label.' must be numeric.';
        return (float)$default;
    }
    $value = (float)$raw;
    if ($value < $min || $value > $max) {
        $errors[] = $label.' must be between '.$min.' and '.$max.'.';
        return (float)$default;
    }
    return $value;
}

function payroll_enum($key, $allowed, $default, &$errors, $label) {
    $value = payroll_post($key, $default);
    if (!in_array($value, $allowed, true)) {
        $errors[] = 'Invalid '.$label.'.';
        return $default;
    }
    return $value;
}

function payroll_sql($conn, $value) {
    return mysqli_real_escape_string($conn, (string)$value);
}

function payroll_hash_equals($known, $given) {
    $known = (string)$known;
    $given = (string)$given;
    if (strlen($known) !== strlen($given)) return false;
    $result = 0;
    for ($i = 0, $length = strlen($known); $i < $length; $i++) {
        $result |= ord($known[$i]) ^ ord($given[$i]);
    }
    return $result === 0;
}

function payroll_table_exists($conn, $table) {
    $safe = payroll_sql($conn, $table);
    $result = mysqli_query($conn, "SHOW TABLES LIKE '".$safe."'");
    return $result && mysqli_num_rows($result) > 0;
}

if (empty($_SESSION['payroll_csrf'])) {
    $_SESSION['payroll_csrf'] = sha1(uniqid(mt_rand(), true).session_id());
}

$payroll_errors = array();
$payroll_success = '';

 // ini_set('display_errors', '1');
 // ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);
     if ($val==1)
     {	$tday=date("Y-m-d");	$yday=date("Y-m-d",strtotime("-1 days"));

        $company_key = isset($_SESSION['company']) ? (string)$_SESSION['company'] : '';
        $company_id_key = isset($_SESSION['company_id']) ? (int)$_SESSION['company_id'] : 0;
        /* HO-001 is the payroll default branch for every company. */
        $payroll_default_branch_code = 'HO-001';
        $settings_level = isset($_REQUEST['settings_level']) && $_REQUEST['settings_level'] === 'branch' ? 'branch' : 'head_office';
        $scope_type = 'branch';
        $branch_code = $settings_level === 'branch' && isset($_REQUEST['branch_code'])
            ? trim($_REQUEST['branch_code'])
            : $payroll_default_branch_code;
        $tax_financial_year = isset($_REQUEST['tax_financial_year']) ? trim($_REQUEST['tax_financial_year']) : '';
        if (!preg_match('/^[0-9]{4}-[0-9]{2}$/', $tax_financial_year)) {
            $fy_start_year = ((int)date('n') >= 4) ? (int)date('Y') : ((int)date('Y') - 1);
            $tax_financial_year = $fy_start_year.'-'.substr((string)($fy_start_year + 1), -2);
        }

        /* Tables are created once through the supplied SQL/migration. This page
           only reads and saves settings; it never runs CREATE/ALTER queries. */

        /* Branches always come from branch_master for the logged-in company. */
        $payroll_branches = array();
        $branch_q = "SELECT DISTINCT branch_Code FROM branch_master
                     WHERE company_id='".(int)$company_id_key."'
                       AND branch_Code IS NOT NULL
                       AND branch_Code<>''
                     ORDER BY branch_Code";
        $branch_rs = @mysqli_query($conn, $branch_q);
        if ($branch_rs) {
            while ($branch_row = mysqli_fetch_assoc($branch_rs)) {
                $master_branch_code = (string)$branch_row['branch_Code'];
                $payroll_branches[$master_branch_code] = $master_branch_code;
            }
        }

        /* HO-001 is selected separately, so it is not shown as an override. */
        $payroll_override_branches = $payroll_branches;
        unset($payroll_override_branches[$payroll_default_branch_code]);

        if (!isset($payroll_branches[$payroll_default_branch_code])) {
            $payroll_errors[] = 'Head Office branch HO-001 was not found in Branch Master.';
        }
        if ($settings_level === 'branch' && ($branch_code === '' || !isset($payroll_override_branches[$branch_code]))) {
            $payroll_errors[] = 'Please select a valid branch override.';
            $settings_level = 'head_office';
            $branch_code = $payroll_default_branch_code;
        }
  	visited($_SERVER['REMOTE_ADDR'], 'Visited:HRMS Management/Manage Payroll Settings Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  
            /*     * ********************************
   
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
         
   //-- Payroll Settingss & Emp-Code Name Query 
//    $qrytra="select * from employee where company='".$_SESSION['company']."'  and p_type='Permanent' or  p_type='Trainee' or  p_type='Contract'  GROUP BY name ORDER BY name ASC" ;
   $qrytra2="select distinct(status) from employee where p_type !='Contract' and  company='".$_SESSION['company']."'" ;    
    $rstr2 = mysqli_query($conn,$qrytra2) or die (mysqli_error($conn));
    $status = '';
    while($rst2 = mysqli_fetch_assoc($rstr2))
    { 
        $status.='<option value="'.$rst2['status'].'">'.$rst2['status'].'</option>';
        
    }   
   $qrytra="select distinct(eid) from employee where p_type !='Contract' and  company='".$_SESSION['company']."'" ;    
    $rstr = mysqli_query($conn,$qrytra) or die (mysqli_error($conn));
    $employee = $ecode = '';
    while($rst = mysqli_fetch_assoc($rstr))
    { 
        $ecode.='<option value="'.$rst['eid'].'">'.$rst['eid'].'</option>';
        
    }   
    $qrytra_name="select distinct(name) from employee where p_type !='Contract' and  company='".$_SESSION['company']."'" ;
    $rstr_name = mysqli_query($conn,$qrytra_name) or die (mysqli_error($conn));
    while($rst_name = mysqli_fetch_assoc($rstr_name))
    {
        $employee.='<option value="'.$rst_name['name'].'">'.$rst_name['name'].'</option>'; 
        
    }
      
   //--- Date Updation
    $s_date = isset($_POST['s_date']) && $_POST['s_date'] !== '' ? date('Y-m-d',strtotime($_POST['s_date'])) : '';
    if(isset($_POST['e_date']) && $_POST['e_date'] !== '') {
        $e_date = date('Y-m-d',strtotime($_POST['e_date']));
    }else {
        $e_date = date('Y-m-d');
    }    
      
      
	/*     * ********************************
     * BEGIN Data form excel 
	 form
     * ******************************** */
    if (isset($_GET['L_id'])) {
        $excel_l_id = $_GET['L_id'];
    } else {
        $excel_l_id = '';
    }

    if (isset($_GET['lead_company'])) {
        $excel_lead_company = $_GET['lead_company'];
    } else {
        $excel_lead_company = '%%';
    }

    if (isset($_GET['product'])) {
        $excel_product = $_GET['product'];
    } else {
        $excel_product = '%%';
    }

    if (isset($_GET['s_date'])) {
        $excel_s_date = $_GET['s_date'];
    } else {
        $excel_s_date = '';
    }

    if (isset($_GET['e_date'])) {
        $excel_e_date = $_GET['e_date'];
    } else {
        $excel_e_date = date("Y-m-d");
    }

    /*     * ********************************
     * END Data form excel download form
     * ******************************** */
	
	
	?>

<style>
	.payroll-shell{background:#f4f7fb;padding:18px;border-radius:12px}
	.payroll-scope-card{background:#fff;border:1px solid #e3eaf3;padding:22px;margin:0;border-radius:10px;box-shadow:0 3px 14px rgba(35,55,80,.06)}
	.payroll-section-title{clear:both;background:#f7f9fc;border-left:4px solid #3b82f6;padding:12px 14px!important;margin:18px 0!important;font-weight:600;color:#20324a;border-radius:0 6px 6px 0}
	.payroll-help{display:block;color:#697386;font-size:12px;line-height:1.45;margin-top:5px}
	.payroll-required:after{content:' *';color:#d9534f}
	.payroll-slab-table th{background:#edf3fb;color:#334155}
	.payroll-slab-table input{min-width:110px}
	.payroll-alert-list{margin:0;padding-left:20px}
	.branch-note{margin-top:7px;color:#31708f}
	.payroll-wizard{margin:0 0 20px;background:#fff;border:1px solid #e3eaf3;border-radius:10px;padding:18px;box-shadow:0 3px 14px rgba(35,55,80,.06)}
	.payroll-progress-track{height:7px;background:#e8edf4;border-radius:10px;overflow:hidden;margin-bottom:16px}
	.payroll-progress-bar{height:100%;width:16.66%;background:linear-gradient(90deg,#2563eb,#4f8df7);transition:width .25s ease}
	.payroll-step-tabs{display:flex;gap:8px;justify-content:space-between;overflow-x:auto}
	.payroll-step-tab{border:0;background:transparent;color:#8793a6;text-align:center;min-width:105px;font-size:12px;padding:4px}
	.payroll-step-tab span{display:block;width:30px;height:30px;line-height:30px;border-radius:50%;background:#edf1f6;color:#667085;margin:0 auto 6px;font-weight:700}
	.payroll-step-tab.active{color:#1d4ed8;font-weight:600}.payroll-step-tab.active span{background:#2563eb;color:#fff}
	.payroll-step-tab.done{color:#15803d}.payroll-step-tab.done span{background:#22c55e;color:#fff}
	.payroll-step{display:none;background:#fff;border:1px solid #e3eaf3;border-radius:10px;padding:22px;margin-bottom:18px;box-shadow:0 3px 14px rgba(35,55,80,.06)}
	.payroll-step.active{display:block}.payroll-step:after{content:'';display:table;clear:both}
	.payroll-step-heading{margin:0 0 5px;color:#172b4d;font-size:22px;font-weight:600}
	.payroll-step-description{color:#667085;margin-bottom:18px;border-bottom:1px solid #edf0f4;padding-bottom:14px}
	.payroll-info-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin:12px 0 20px}
	.payroll-info-item{background:#f8fafc;border:1px solid #e6ebf2;border-radius:7px;padding:11px 12px;color:#475569;font-size:12px;line-height:1.45}
	.payroll-info-item strong{display:block;color:#1e3a5f;margin-bottom:2px}
	.payroll-actions{display:flex;align-items:center;justify-content:space-between;background:#fff;border-top:1px solid #e4e8ef;padding:16px 0 0;margin-top:10px;clear:both}
	.payroll-actions .btn{min-width:115px;border-radius:5px}
	.payroll-step-counter{color:#697386;font-size:13px}
	.hr_setiing .form-group{min-height:82px}.hr_setiing label.control-label{color:#344054;font-weight:600;font-size:12px}
	.hr_setiing .form-control{height:38px;border:1px solid #d5dce6;border-radius:5px;box-shadow:none}
	.hr_setiing .form-control:focus{border-color:#4f8df7;box-shadow:0 0 0 2px rgba(79,141,247,.12)}
	.select2-container--default .select2-selection--single {
		height: 38px !important;
	}
	@media screen and (max-width:768px){
		.hr_setiing h4 {
			width: 95%;
			margin-left: 10px;
		}
		.payroll-info-grid{grid-template-columns:1fr}.payroll-step-tabs{justify-content:flex-start}
		.payroll-step{padding:15px}.payroll-shell{padding:10px}
	}
	
	@media screen and (max-width: 768px) {
    .btn.blue, .btn.default {
        margin-right: 5px !important;
        margin-top: -18px !important;
    }
} 
</style>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li><a href="index.php">Human Resource</a></li>
            <li class="active">Manage Payroll Settings</li>
          </ol>        
        
        
        </section>
      
          <style>.form-control{height: 30px; }</style>
      
        <section class="content-header">        
       
          <h1>Manage Payroll Settings</h1> 
        
        </section>
      
             <?php
             $type_setting='';
             $btn_type='Submit';
             $esi='21000';
                $esi_per='1.75';
                $pf_per='12';
                $PF_val='12000';
                $annual_de='40000';
                $max_c='150000';
                $max_d='25000';
                $max_d1='25000';
                $max_ee='0';
				$tds_nps_limit = '0';
$tds_home_loan_interest_limit = '0';
$tds_hra_city_type = 'non_metro';
                $tds_set='No';
                $admin_charges='0';
                $salary_threshold='0';
                $employee_percentage='0';
                $pf_amount_limit='0';
                $cl=$cl1=$cl2='0';
                $pl=$pl1=$pl2='0';
                $sl=$sl1=$sl2='0';
                $lwp=$lwp1=$lwp2='0';
                $pal=$pal1=$pal2='0';
                $mal=$mal1=$mal2='0';
                $pf_condition='';
                $pf_setting='';
                $esi_condition='';
                $esi_setting='';
                $education_css='';
                $max_87A_limit='';
                $max_87A_amt='';
                $esi_amount_limitVal="0";
				$cl_limit='0';
				$Punch_in='';
				$Punch_out='';
				$Punch_limit='0';
				$overtime_appl='0';
				$atten_set='No';
				$manual_attendance='Deactivate';
				$sandwich_policy='No';
				$late_early_deduction='No';
				$attendance_mode='Day';
				$atten_by_bio='No';
				$weekly_off='';
				$attance_setting='';
				$grs_lmt_emplr_pf='0';
				$grs_lmt_emplr_esi='0';
				$emplr_pf_per='0';
				$emplr_esi_per='0';
				$emplr_esi_limit='0';
				$emplr_pf_limit='0';
				$late_early_count='No';
				$late_early_amt='0';
				$late_early_amt1='0';
				$emp_welf_amt='0';
				$emplr_welf_amt='0';
				
				/* Bonus settings default values */
				$bonus_applicable = 'No';
				$bonus_min_rate = '8.33';
				$bonus_max_rate = '20.00';
				$bonus_eligibility_ceiling = '21000';
				$bonus_calculation_ceiling = '7000';
				$bonus_use_minimum_wage = 'Yes';
				$bonus_monthly_provision_floor = '100';
				$bonus_wage_base = 'basic_vda';

				/* Gratuity settings default values */
				$gratuity_applicable = 'No';
				$gratuity_provision_method = 'monthly_provision';
				$gratuity_wage_base = 'basic_vda';
				$gratuity_days_per_year = '15';
				$gratuity_divisor = '26';
				$gratuity_min_service_years = '5';
				$gratuity_provision_start = 'date_of_joining';
				

				$leave_app='0';
				$after_11_punch_in = '';
				$pl_working_days = '';
				$pl_el_accrual_type='fixed';
				$pl_el_joining_days='0';
                $payroll_year_type = 'calendar_year';
                $payroll_year_start_month = '1';
                $leave_year_type = 'calendar_year';
                $leave_year_start_month = '1';
                $effective_from = date('Y-01-01');
                $effective_to = date('Y-12-31');
                $setting_status = 'active';
                $is_locked = '0';
                $payroll_setting_id = 0;
                $loaded_exact_setting = false;
                $loaded_row_data = array();

                /* Load the exact branch/tax-year record first. */
                $lookup_branch_code = $branch_code;
                $qrytrans = "SELECT * FROM payroll_settings
                             WHERE company_id='".(int)$company_id_key."'
                               AND branch_code='".payroll_sql($conn,$lookup_branch_code)."'
                               AND tax_financial_year='".payroll_sql($conn,$tax_financial_year)."'
                             ORDER BY sno DESC LIMIT 1";
                $rstrans = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
                if (mysqli_num_rows($rstrans) > 0) {
                    $loaded_exact_setting = true;
                } elseif ($settings_level === 'branch') {
                    /* A new branch starts with the HO-001 defaults. */
                    $qrytrans = "SELECT * FROM payroll_settings
                                 WHERE company_id='".(int)$company_id_key."'
                                   AND branch_code='".payroll_sql($conn,$payroll_default_branch_code)."'
                                   AND tax_financial_year='".payroll_sql($conn,$tax_financial_year)."'
                                   AND status='active'
                                 ORDER BY sno DESC LIMIT 1";
                    $rstrans = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
                } else {
                    /* One-time fallback for the old company-default row. Saving
                       creates a new HO-001 row and keeps the old data untouched. */
                    $qrytrans = "SELECT * FROM payroll_settings
                                 WHERE company_id='".(int)$company_id_key."'
                                   AND branch_code=''
                                   AND tax_financial_year='".payroll_sql($conn,$tax_financial_year)."'
                                 ORDER BY sno DESC LIMIT 1";
                    $rstrans = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
                }

                  while ($rowtrans = mysqli_fetch_array($rstrans)){
                      $loaded_row_data = $rowtrans;
                      $payroll_setting_id = $loaded_exact_setting ? (int)$rowtrans['sno'] : 0;
                      $type_setting = $loaded_exact_setting ? 'update' : '';
                      $btn_type = $loaded_exact_setting ? 'Update Now' : 'Save Settings';
                      if (!empty($rowtrans['payroll_year_type'])) $payroll_year_type = $rowtrans['payroll_year_type'];
                      if (!empty($rowtrans['payroll_year_start_month'])) $payroll_year_start_month = $rowtrans['payroll_year_start_month'];
                      if (!empty($rowtrans['leave_year_type'])) $leave_year_type = $rowtrans['leave_year_type'];
                      if (!empty($rowtrans['leave_year_start_month'])) $leave_year_start_month = $rowtrans['leave_year_start_month'];
                      if (!empty($rowtrans['effective_from'])) $effective_from = $rowtrans['effective_from'];
                      if (!empty($rowtrans['effective_to'])) $effective_to = $rowtrans['effective_to'];
                      if (!empty($rowtrans['status'])) $setting_status = $rowtrans['status'];
                      $is_locked = isset($rowtrans['is_locked']) ? (string)$rowtrans['is_locked'] : '0';
                      $esi=$rowtrans['esi'];
                      $esi_per=$rowtrans['esi_per'];
					   $admin_charges=$rowtrans['admin_charges'];
					   $salary_threshold=$rowtrans['salary_threshold'];
					   $employee_percentage=$rowtrans['employee_percentage'];
                      $pf_per=$rowtrans['pf_per'];
                      $pf_amount_limit = $rowtrans['pf_amount_limit'];
                      $esi_amount_limitVal = $rowtrans['esi_amount_limit'];
                      $annual_de=$rowtrans['annual_de'];
                      $max_c=$rowtrans['max_c'];
                      $max_d=$rowtrans['max_d'];
                      $max_d1=$rowtrans['max_d1'];
                      $tds_set=$rowtrans['tds_set'];
                      $PF_val=$rowtrans['PF_val'];
                      $education_css=$rowtrans['education_css'];
                      $max_ee=$rowtrans['max_ee'];
                      
					  $tds_nps_limit = isset($rowtrans['tds_nps_limit'])
    ? $rowtrans['tds_nps_limit']
    : '0';

$tds_home_loan_interest_limit = isset($rowtrans['tds_home_loan_interest_limit'])
    ? $rowtrans['tds_home_loan_interest_limit']
    : '0';

$tds_hra_city_type = isset($rowtrans['tds_hra_city_type'])
    ? $rowtrans['tds_hra_city_type']
    : 'non_metro';
	
                      $cl=$rowtrans['cl'];
                        $pl=$rowtrans['pl'];
                        $sl=$rowtrans['sl'];
                        $lwp=$rowtrans['lwp'];
                        $pal=$rowtrans['pal'];
                        $mal=$rowtrans['mal'];
                        
                      $cl1=$rowtrans['cl1'];
                        $pl1=$rowtrans['pl1'];
                        $sl1=$rowtrans['sl1'];
                        $lwp1=$rowtrans['lwp1'];
                        $pal1=$rowtrans['pal1'];
                        $mal1=$rowtrans['mal1'];
                        
                      $cl2=$rowtrans['cl2'];
                        $pl2=$rowtrans['pl2'];
                        $sl2=$rowtrans['sl2'];
                        $lwp2=$rowtrans['lwp2'];
                        $pal2=$rowtrans['pal2'];
                        $mal2=$rowtrans['mal2'];
                         $pf_condition=$rowtrans['pf_condition'];
                        $pf_setting=$rowtrans['pf_setting'];
                         $esi_condition=$rowtrans['esi_condition'];
                        $esi_setting=$rowtrans['esi_setting'];
                        $cl_limit=$rowtrans['cl_limit'];
                         $Punch_in=$rowtrans['Punch_in'];
                        $Punch_out=$rowtrans['Punch_out'];
                        $Punch_limit=$rowtrans['Punch_limit'];
                        $overtime_appl = $rowtrans['overtime_appl'];
                        $max_87A_limit=$rowtrans['max_87A_limit'];
                        $max_87A_amt=$rowtrans['max_87A_amt'];
                        $atten_set=$rowtrans['atten_set'];
                        $manual_attendance=$rowtrans['manual_attendance'];
                        $sandwich_policy=$rowtrans['sandwich_policy'];
                        $late_early_deduction=$rowtrans['late_early_deduction'];
                        $attendance_mode=$rowtrans['attendance_mode'];
                        $atten_by_bio = $rowtrans['atten_by_bio'];

                        $weekly_off=$rowtrans['weekly_off'];
                        $attance_setting = $rowtrans['attance_setting'];

                        $grs_lmt_emplr_pf=$rowtrans['grs_lmt_emplr_pf'];
                        $grs_lmt_emplr_esi = $rowtrans['grs_lmt_emplr_esi'];
                        $emplr_pf_per=$rowtrans['emplr_pf_per'];
                        $emplr_esi_per = $rowtrans['emplr_esi_per'];
                        $emplr_esi_limit = $rowtrans['emplr_esi_limit'];
                        $emplr_pf_limit = $rowtrans['emplr_pf_limit'];
                        $late_early_count = $rowtrans['late_early_count'];
                        $late_early_amt = $rowtrans['late_early_amt'];
                        $late_early_amt1 = $rowtrans['late_early_amt1'];

                        $emp_welf_amt = $rowtrans['emp_welf_amt'];
                        $emplr_welf_amt = $rowtrans['emplr_welf_amt'];
						
						/* Bonus settings */
							$bonus_applicable = isset($rowtrans['bonus_applicable'])
								&& $rowtrans['bonus_applicable'] !== ''
								? $rowtrans['bonus_applicable']
								: 'No';

							$bonus_min_rate = isset($rowtrans['bonus_min_rate'])
								? $rowtrans['bonus_min_rate']
								: '8.33';

							$bonus_max_rate = isset($rowtrans['bonus_max_rate'])
								? $rowtrans['bonus_max_rate']
								: '20.00';

							$bonus_eligibility_ceiling = isset($rowtrans['bonus_eligibility_ceiling'])
								? $rowtrans['bonus_eligibility_ceiling']
								: '21000';

							$bonus_calculation_ceiling = isset($rowtrans['bonus_calculation_ceiling'])
								? $rowtrans['bonus_calculation_ceiling']
								: '7000';

							$bonus_use_minimum_wage = isset($rowtrans['bonus_use_minimum_wage'])
								&& $rowtrans['bonus_use_minimum_wage'] !== ''
								? $rowtrans['bonus_use_minimum_wage']
								: 'Yes';

							$bonus_monthly_provision_floor = isset($rowtrans['bonus_monthly_provision_floor'])
								? $rowtrans['bonus_monthly_provision_floor']
								: '100';

							$bonus_wage_base = isset($rowtrans['bonus_wage_base'])
								&& $rowtrans['bonus_wage_base'] !== ''
								? $rowtrans['bonus_wage_base']
								: 'basic_vda';


							/* Gratuity settings */
							$gratuity_applicable = isset($rowtrans['gratuity_applicable'])
								&& $rowtrans['gratuity_applicable'] !== ''
								? $rowtrans['gratuity_applicable']
								: 'No';

							$gratuity_provision_method = isset($rowtrans['gratuity_provision_method'])
								&& $rowtrans['gratuity_provision_method'] !== ''
								? $rowtrans['gratuity_provision_method']
								: 'monthly_provision';

							$gratuity_wage_base = isset($rowtrans['gratuity_wage_base'])
								&& $rowtrans['gratuity_wage_base'] !== ''
								? $rowtrans['gratuity_wage_base']
								: 'basic_vda';

							$gratuity_days_per_year = isset($rowtrans['gratuity_days_per_year'])
								? $rowtrans['gratuity_days_per_year']
								: '15';

							$gratuity_divisor = isset($rowtrans['gratuity_divisor'])
								? $rowtrans['gratuity_divisor']
								: '26';

							$gratuity_min_service_years = isset($rowtrans['gratuity_min_service_years'])
								? $rowtrans['gratuity_min_service_years']
								: '5';

					$gratuity_provision_start = isset($rowtrans['gratuity_provision_start'])
						&& $rowtrans['gratuity_provision_start'] !== ''
						? $rowtrans['gratuity_provision_start']
						: 'date_of_joining';

	
                        $leave_app = $rowtrans['leave_app'];
						$after_11_punch_in = $rowtrans['after_11_punch_in'];
						$pl_working_days = $rowtrans['pl_working_days'];
						$pl_el_accrual_type = $rowtrans['pl_el_accrual_type'];
						$pl_el_joining_days = $rowtrans['pl_el_joining_days'];
                  }

                  /* Advanced TDS settings. Values remain editable because tax
                     rules can differ by financial year and company policy. */
                  $tds_default_regime = 'new';
                  $tds_calculation_method = 'projected';
                  $tds_rounding = 'nearest_rupee';
                  $tds_deduct_from = 'remaining_months';
                  $tds_standard_deduction_old = '0';
                  $tds_standard_deduction_new = '0';
                  $tds_professional_tax_exemption = 'Yes';
                  $tds_cess_percent = $education_css !== '' ? $education_css : '0';
                  $tds_rebate_limit_old = $max_87A_limit !== '' ? $max_87A_limit : '0';
                  $tds_rebate_amount_old = $max_87A_amt !== '' ? $max_87A_amt : '0';
                 $tds_rebate_limit_new = $max_87A_limit !== ''
					? $max_87A_limit
					: '0';

				$tds_rebate_amount_new = $max_87A_amt !== ''
					? $max_87A_amt
					: '0';
                  $tds_marginal_relief = 'Yes';
                  $tds_consider_previous_employer = 'Yes';
                  $tds_consider_other_income = 'Yes';
                  $tds_declaration_required = 'Yes';
                  $tds_proof_required = 'Yes';
                  $tds_lock_after_approval = 'Yes';
                  $tds_surcharge_json = '';

                  /* Advanced TDS fields are normal columns in payroll_settings. */
                  $advanced_tds_columns = array(
                      'tds_default_regime','tds_calculation_method','tds_rounding','tds_deduct_from',
                      'tds_standard_deduction_old','tds_standard_deduction_new','tds_professional_tax_exemption',
                      'tds_cess_percent','tds_rebate_limit_old','tds_rebate_amount_old','tds_rebate_limit_new',
                      'tds_rebate_amount_new','tds_marginal_relief','tds_consider_previous_employer',
                      'tds_consider_other_income','tds_declaration_required','tds_proof_required',
                      'tds_lock_after_approval'
                  );
                  foreach ($advanced_tds_columns as $advanced_tds_column) {
                      if (isset($loaded_row_data[$advanced_tds_column]) && $loaded_row_data[$advanced_tds_column] !== '') {
                          ${$advanced_tds_column} = $loaded_row_data[$advanced_tds_column];
                      }
                  }

                  $tds_slabs = array('old' => array(), 'new' => array());
                  if (payroll_table_exists($conn, 'payroll_tds_slabs')) {
                      $slab_q = "SELECT tax_regime,income_from,income_to,tax_rate FROM payroll_tds_slabs".
                          " WHERE company_id=".(int)$company_id_key.
                          " AND company_key='".payroll_sql($conn, $company_key)."'".
                          " AND scope_type='".payroll_sql($conn, $scope_type)."'".
                          " AND branch_id='".payroll_sql($conn, $branch_code)."'".
                          " AND financial_year='".payroll_sql($conn, $tax_financial_year)."'".
                          " ORDER BY tax_regime,sort_order,id";
                      $slab_rs = @mysqli_query($conn, $slab_q);
                      if ($slab_rs) {
                          while ($slab_row = mysqli_fetch_assoc($slab_rs)) {
                              $tds_slabs[$slab_row['tax_regime']][] = $slab_row;
                          }
                      }
                      if ($settings_level === 'branch' && empty($tds_slabs['old']) && empty($tds_slabs['new'])) {
                          $company_slab_q = "SELECT tax_regime,income_from,income_to,tax_rate FROM payroll_tds_slabs".
                              " WHERE company_id=".(int)$company_id_key." AND company_key='".payroll_sql($conn,$company_key)."'".
                              " AND scope_type='branch' AND branch_id='".payroll_sql($conn,$payroll_default_branch_code)."' AND financial_year='".payroll_sql($conn,$tax_financial_year)."'".
                              " ORDER BY tax_regime,sort_order,id";
                          $company_slab_rs = @mysqli_query($conn, $company_slab_q);
                          if ($company_slab_rs) while ($company_slab_row = mysqli_fetch_assoc($company_slab_rs)) {
                              $tds_slabs[$company_slab_row['tax_regime']][] = $company_slab_row;
                          }
                      } elseif ($settings_level === 'head_office' && empty($tds_slabs['old']) && empty($tds_slabs['new'])) {
                          /* Allow old company-level TDS slabs to be copied into
                             HO-001 the first time the new default is saved. */
                          $old_slab_q = "SELECT tax_regime,income_from,income_to,tax_rate FROM payroll_tds_slabs".
                              " WHERE company_id=".(int)$company_id_key." AND company_key='".payroll_sql($conn,$company_key)."'".
                              " AND scope_type='company' AND branch_id='' AND financial_year='".payroll_sql($conn,$tax_financial_year)."'".
                              " ORDER BY tax_regime,sort_order,id";
                          $old_slab_rs = @mysqli_query($conn, $old_slab_q);
                          if ($old_slab_rs) while ($old_slab_row = mysqli_fetch_assoc($old_slab_rs)) {
                              $tds_slabs[$old_slab_row['tax_regime']][] = $old_slab_row;
                          }
                      }
                  }
                 
                   if(isset($_POST['submit']))  {
                        if (!isset($_POST['payroll_csrf']) || !payroll_hash_equals($_SESSION['payroll_csrf'], $_POST['payroll_csrf'])) {
                            $payroll_errors[] = 'Your session token expired. Refresh the page and try again.';
                        }

                        $type_setting = payroll_post('type_setting', '');
                        $settings_level = payroll_enum('settings_level', array('head_office','branch'), 'head_office', $payroll_errors, 'settings level');
                        $scope_type = 'branch';
                        $branch_code = $settings_level === 'branch' ? payroll_post('branch_code', '') : $payroll_default_branch_code;
                        if ($settings_level === 'branch' && ($branch_code === '' || !isset($payroll_override_branches[$branch_code]))) {
                            $payroll_errors[] = 'Please select a valid branch override.';
                        }
                        $tax_financial_year = payroll_post('tax_financial_year', $tax_financial_year);
                        if (!preg_match('/^[0-9]{4}-[0-9]{2}$/', $tax_financial_year)) {
                            $payroll_errors[] = 'Tax financial year must be in YYYY-YY format, for example 2026-27.';
                        }
                        $payroll_year_type = payroll_enum('payroll_year_type', array('calendar_year','financial_year','custom'), 'calendar_year', $payroll_errors, 'payroll year type');
                        $payroll_year_start_month = (int)payroll_number('payroll_year_start_month', 1, 1, 12, $payroll_errors, 'payroll start month');
                        $leave_year_type = payroll_enum('leave_year_type', array('calendar_year','financial_year','custom'), 'calendar_year', $payroll_errors, 'leave year type');
                        $leave_year_start_month = (int)payroll_number('leave_year_start_month', 1, 1, 12, $payroll_errors, 'leave start month');
                        $effective_from = payroll_post('effective_from', '');
                        $effective_to = payroll_post('effective_to', '');
                        $setting_status = payroll_enum('setting_status', array('draft','active','inactive'), 'active', $payroll_errors, 'settings status');
                        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $effective_from) || !strtotime($effective_from)) $payroll_errors[] = 'Please enter a valid Effective From date.';
                        if ($effective_to !== '' && (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $effective_to) || !strtotime($effective_to))) $payroll_errors[] = 'Please enter a valid Effective To date.';
                        if ($effective_from !== '' && $effective_to !== '' && strtotime($effective_to) < strtotime($effective_from)) $payroll_errors[] = 'Effective To cannot be before Effective From.';

                        $esi = payroll_number('esi', $esi, 0, 999999999, $payroll_errors, 'Employee ESI gross limit');
                        $esi_per = payroll_number('esi_per', $esi_per, 0, 100, $payroll_errors, 'Employee ESI percentage');
                        $admin_charges = payroll_number('admin_charges', $admin_charges, 0, 100, $payroll_errors, 'PF administrative charges');
                        $pf_per = payroll_number('pf_per', $pf_per, 0, 100, $payroll_errors, 'Employee PF percentage');
                        $pf_amount_limit = payroll_number('pf_amount_limit', $pf_amount_limit, 0, 999999999, $payroll_errors, 'PF fixed amount');
                        $esi_amount_limit = payroll_number('esi_amount_limit', $esi_amount_limitVal, 0, 999999999, $payroll_errors, 'ESI fixed amount');
                        $esi_amount_limitVal = $esi_amount_limit;
                        $PF_val = payroll_number('PF_val', $PF_val, 0, 999999999, $payroll_errors, 'PF gross limit');
                        $annual_de = payroll_number('annual_de', $annual_de, 0, 999999999, $payroll_errors, 'Standard annual deduction');
                        $max_c = payroll_number('max_c', $max_c, 0, 999999999, $payroll_errors, '80C limit');
                        $max_d = payroll_number('max_d', $max_d, 0, 999999999, $payroll_errors, '80D self limit');
                        $max_d1 = payroll_number('max_d1', $max_d1, 0, 999999999, $payroll_errors, '80D parents limit');
                        $max_ee = payroll_number('max_ee', $max_ee, 0, 999999999, $payroll_errors, '80EE limit');
						
						$tds_nps_limit = payroll_number(
    'tds_nps_limit',
    $tds_nps_limit,
    0,
    999999999,
    $payroll_errors,
    'NPS deduction limit'
);

$tds_home_loan_interest_limit = payroll_number(
    'tds_home_loan_interest_limit',
    $tds_home_loan_interest_limit,
    0,
    999999999,
    $payroll_errors,
    'Home-loan interest limit'
);

$tds_hra_city_type = payroll_enum(
    'tds_hra_city_type',
    array('metro', 'non_metro'),
    'non_metro',
    $payroll_errors,
    'HRA city type'
);

                        $tds_set = payroll_enum('tds_set', array('Yes','No'), 'No', $payroll_errors, 'TDS applicability');
                        $pf_setting = payroll_enum('pf_setting', array('Yes','No'), 'No', $payroll_errors, 'PF applicability');
                        $esi_setting = payroll_enum('esi_setting', array('Yes','No'), 'No', $payroll_errors, 'ESI applicability');
                        $pf_condition = payroll_enum('pf_condition', array('condition1','condition2','condition3'), 'condition1', $payroll_errors, 'PF method');
                        $esi_condition = payroll_enum('esi_condition', array('condition1','condition2'), 'condition1', $payroll_errors, 'ESI method');

                        foreach (array('cl','pl','sl','lwp','pal','mal','cl1','pl1','sl1','lwp1','pal1','mal1','cl2','pl2','sl2','lwp2','pal2','mal2') as $leave_key) {
                            ${$leave_key} = payroll_number($leave_key, ${$leave_key}, 0, 31, $payroll_errors, strtoupper($leave_key).' monthly leave credit');
                        }
                        $cl_limit = payroll_number('cl_limit', $cl_limit, 0, 999, $payroll_errors, 'Maximum PL carry-forward');
                        $education_css = payroll_number('education_css', $education_css, 0, 100, $payroll_errors, 'Education cess');
                        $Punch_in = payroll_post('Punch_in', '');
                        $Punch_out = payroll_post('Punch_out', '');
                        if ($Punch_in !== '' && !preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/', $Punch_in)) $payroll_errors[] = 'Punch In must use HH:MM or HH:MM:SS.';
                        if ($Punch_out !== '' && !preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/', $Punch_out)) $payroll_errors[] = 'Punch Out must use HH:MM or HH:MM:SS.';
                        $Punch_limit = payroll_number('Punch_limit', $Punch_limit, 0, 1440, $payroll_errors, 'Punch limit');
                        $overtime_appl = payroll_number('overtime_appl', $overtime_appl, 0, 1000, $payroll_errors, 'Overtime setting');
                        $max_87A_limit = payroll_number('max_87A_limit', $max_87A_limit, 0, 999999999, $payroll_errors, '87A income limit');
                        $max_87A_amt = payroll_number('max_87A_amt', $max_87A_amt, 0, 999999999, $payroll_errors, '87A rebate amount');
                        $atten_set = payroll_enum('atten_set', array('Yes','No'), 'No', $payroll_errors, 'attendance applicability');
                        $manual_attendance = payroll_enum('manual_attendance', array('Activate','Deactivate'), 'Deactivate', $payroll_errors, 'manual attendance');
                        $sandwich_policy = payroll_enum('sandwich_policy', array('','Yes','No'), 'No', $payroll_errors, 'sandwich policy');
                        $late_early_deduction = payroll_enum('late_early_deduction', array('','Yes','No'), 'No', $payroll_errors, 'late/early deduction');
                        $atten_by_bio = payroll_enum('atten_by_bio', array('Yes','No'), 'No', $payroll_errors, 'biometric attendance');
                        $late_early_count = payroll_enum('late_early_count', array('','1','2','3','4','5','6','7','8','9','10'), '', $payroll_errors, 'late/early half-day count');
                        $attendance_mode = payroll_enum('attendance_mode', array('','working_hours','punch_time','monthly_hours'), '', $payroll_errors, 'attendance mode');
                        $late_early_amt = payroll_number('late_early_amt', $late_early_amt, 0, 999999999, $payroll_errors, 'Late/early amount');
                        $late_early_amt1 = payroll_number('late_early_amt1', $late_early_amt1, 0, 999999999, $payroll_errors, 'Late/early secondary amount');
                        $emp_welf_amt = payroll_number('emp_welf_amt', $emp_welf_amt, 0, 999999999, $payroll_errors, 'Employee welfare amount');
                        $emplr_welf_amt = payroll_number('emplr_welf_amt', $emplr_welf_amt, 0, 999999999, $payroll_errors, 'Employer welfare amount');
                        $salary_threshold = payroll_number('salary_threshold', $salary_threshold, 0, 999999999, $payroll_errors, 'Welfare salary threshold');
                        $employee_percentage = payroll_number('employee_percentage', $employee_percentage, 0, 100, $payroll_errors, 'Welfare employee percentage');
						
						/* ------------------------------------------------------------
   Bonus validation
------------------------------------------------------------ */

						$bonus_applicable = payroll_enum(
							'bonus_applicable',
							array('Yes', 'No'),
							$bonus_applicable,
							$payroll_errors,
							'Bonus applicable'
						);

						$bonus_min_rate = payroll_number(
							'bonus_min_rate',
							$bonus_min_rate,
							0,
							100,
							$payroll_errors,
							'Minimum bonus rate'
						);

						$bonus_max_rate = payroll_number(
							'bonus_max_rate',
							$bonus_max_rate,
							0,
							100,
							$payroll_errors,
							'Maximum bonus rate'
						);

						if ($bonus_max_rate < $bonus_min_rate) {
							$payroll_errors[] = 'Maximum bonus rate cannot be less than minimum bonus rate.';
						}

						$bonus_eligibility_ceiling = payroll_number(
							'bonus_eligibility_ceiling',
							$bonus_eligibility_ceiling,
							0,
							999999999,
							$payroll_errors,
							'Bonus eligibility ceiling'
						);

						$bonus_calculation_ceiling = payroll_number(
							'bonus_calculation_ceiling',
							$bonus_calculation_ceiling,
							0,
							999999999,
							$payroll_errors,
							'Bonus calculation ceiling'
						);

						$bonus_use_minimum_wage = payroll_enum(
							'bonus_use_minimum_wage',
							array('Yes', 'No'),
							$bonus_use_minimum_wage,
							$payroll_errors,
							'Use higher minimum wage'
						);

						$bonus_monthly_provision_floor = payroll_number(
							'bonus_monthly_provision_floor',
							$bonus_monthly_provision_floor,
							0,
							999999999,
							$payroll_errors,
							'Monthly bonus provision floor'
						);

						$bonus_wage_base = payroll_enum(
							'bonus_wage_base',
							array('basic', 'basic_vda'),
							$bonus_wage_base,
							$payroll_errors,
							'Bonus wage base'
						);


						/* ------------------------------------------------------------
						   Gratuity validation
						------------------------------------------------------------ */

					$gratuity_applicable = payroll_enum(
						'gratuity_applicable',
						array('Yes', 'No'),
						$gratuity_applicable,
						$payroll_errors,
						'Gratuity applicable'
					);

					$gratuity_provision_method = payroll_enum(
						'gratuity_provision_method',
						array('monthly_provision', 'exit_settlement_only'),
						$gratuity_provision_method,
						$payroll_errors,
						'Gratuity provision method'
					);

					$gratuity_wage_base = payroll_enum(
						'gratuity_wage_base',
						array('basic', 'basic_vda'),
						$gratuity_wage_base,
						$payroll_errors,
						'Gratuity wage base'
					);

					$gratuity_days_per_year = payroll_number(
						'gratuity_days_per_year',
						$gratuity_days_per_year,
						0,
						366,
						$payroll_errors,
						'Gratuity days per completed year'
					);

					$gratuity_divisor = payroll_number(
						'gratuity_divisor',
						$gratuity_divisor,
						1,
						366,
						$payroll_errors,
						'Gratuity divisor'
					);

					$gratuity_min_service_years = payroll_number(
						'gratuity_min_service_years',
						$gratuity_min_service_years,
						0,
						100,
						$payroll_errors,
						'Minimum gratuity service years'
					);

					$gratuity_provision_start = payroll_enum(
						'gratuity_provision_start',
						array('date_of_joining', 'after_eligibility'),
						$gratuity_provision_start,
						$payroll_errors,
						'Gratuity provision start'
					);

					



                        $leave_app_p = payroll_enum('leave_app', array('0','1'), '0', $payroll_errors, 'leave applicability');
                        $leave_app = $leave_app_p;
						$after_11_punch_in = payroll_enum('after_11_punch_in', array('Yes','No'), 'No', $payroll_errors, 'half day after 11 AM');
                        $pl_working_days = payroll_number('pl_working_days', $pl_working_days, 0, 366, $payroll_errors, 'PL working days');
                        $pl_el_accrual_type = payroll_enum('pl_el_accrual_type', array('fixed','working_days'), 'fixed', $payroll_errors, 'PL/EL accrual type');
                        $pl_el_joining_days = payroll_number('pl_el_joining_days', $pl_el_joining_days, 0, 366, $payroll_errors, 'PL joining days');

                        $tds_default_regime = payroll_enum('tds_default_regime', array('old','new'), 'new', $payroll_errors, 'default tax regime');
                        $tds_calculation_method = payroll_enum('tds_calculation_method', array('projected','actual'), 'projected', $payroll_errors, 'TDS calculation method');
                        $tds_rounding = payroll_enum('tds_rounding', array('nearest_rupee','floor','ceil','none'), 'nearest_rupee', $payroll_errors, 'TDS rounding');
                        $tds_deduct_from = payroll_enum('tds_deduct_from', array('remaining_months','current_month','manual'), 'remaining_months', $payroll_errors, 'TDS recovery method');
                        $tds_standard_deduction_old = payroll_number('tds_standard_deduction_old', $tds_standard_deduction_old, 0, 999999999, $payroll_errors, 'Old-regime standard deduction');
                        $tds_standard_deduction_new = payroll_number('tds_standard_deduction_new', $tds_standard_deduction_new, 0, 999999999, $payroll_errors, 'New-regime standard deduction');
                        $tds_professional_tax_exemption = payroll_enum('tds_professional_tax_exemption', array('Yes','No'), 'Yes', $payroll_errors, 'professional-tax exemption');
                        $tds_cess_percent = payroll_number('tds_cess_percent', $tds_cess_percent, 0, 100, $payroll_errors, 'TDS cess percentage');
                        $tds_rebate_limit_old = payroll_number('tds_rebate_limit_old', $tds_rebate_limit_old, 0, 999999999, $payroll_errors, 'Old-regime rebate limit');
                        $tds_rebate_amount_old = payroll_number('tds_rebate_amount_old', $tds_rebate_amount_old, 0, 999999999, $payroll_errors, 'Old-regime rebate amount');
                        $tds_rebate_limit_new = payroll_number('tds_rebate_limit_new', $tds_rebate_limit_new, 0, 999999999, $payroll_errors, 'New-regime rebate limit');
                        $tds_rebate_amount_new = payroll_number('tds_rebate_amount_new', $tds_rebate_amount_new, 0, 999999999, $payroll_errors, 'New-regime rebate amount');
                        foreach (array('tds_marginal_relief','tds_consider_previous_employer','tds_consider_other_income','tds_declaration_required','tds_proof_required','tds_lock_after_approval') as $yes_no_key) {
                            ${$yes_no_key} = payroll_enum($yes_no_key, array('Yes','No'), 'Yes', $payroll_errors, str_replace('_', ' ', $yes_no_key));
                        }

                        if ($pf_setting === 'Yes' && $pf_per <= 0) $payroll_errors[] = 'PF percentage must be greater than zero when PF is applicable.';
                        if ($esi_setting === 'Yes' && $esi_per <= 0) $payroll_errors[] = 'Employee ESI percentage must be greater than zero when ESI is applicable.';
                        if ($tds_set === 'Yes' && $tds_cess_percent < 0) $payroll_errors[] = 'TDS cess cannot be negative.';

                        $submitted_slabs = array('old' => array(), 'new' => array());
                        foreach (array('old','new') as $regime_key) {
                            $from_values = isset($_POST['slab_'.$regime_key.'_from']) && is_array($_POST['slab_'.$regime_key.'_from']) ? $_POST['slab_'.$regime_key.'_from'] : array();
                            $to_values = isset($_POST['slab_'.$regime_key.'_to']) && is_array($_POST['slab_'.$regime_key.'_to']) ? $_POST['slab_'.$regime_key.'_to'] : array();
                            $rate_values = isset($_POST['slab_'.$regime_key.'_rate']) && is_array($_POST['slab_'.$regime_key.'_rate']) ? $_POST['slab_'.$regime_key.'_rate'] : array();
                            $previous_to = null;
                            for ($slab_i = 0; $slab_i < php8_count($from_values); $slab_i++) {
                                if ($from_values[$slab_i] === '' && (!isset($rate_values[$slab_i]) || $rate_values[$slab_i] === '')) continue;
                                if (!is_numeric($from_values[$slab_i]) || !isset($rate_values[$slab_i]) || !is_numeric($rate_values[$slab_i])) {
                                    $payroll_errors[] = ucfirst($regime_key).' regime slab '.($slab_i + 1).' has an invalid amount or rate.';
                                    continue;
                                }
                                $slab_from = (float)$from_values[$slab_i];
                                $slab_to = isset($to_values[$slab_i]) && trim($to_values[$slab_i]) !== '' ? (float)$to_values[$slab_i] : null;
                                $slab_rate = (float)$rate_values[$slab_i];
                                if ($slab_from < 0 || $slab_rate < 0 || $slab_rate > 100 || ($slab_to !== null && $slab_to <= $slab_from)) {
                                    $payroll_errors[] = ucfirst($regime_key).' regime slab '.($slab_i + 1).' range/rate is invalid.';
                                    continue;
                                }
                                if ($previous_to !== null && $slab_from < $previous_to) {
                                    $payroll_errors[] = ucfirst($regime_key).' regime slabs overlap near row '.($slab_i + 1).'.';
                                }
                                $submitted_slabs[$regime_key][] = array('income_from'=>$slab_from,'income_to'=>$slab_to,'tax_rate'=>$slab_rate);
                                $previous_to = $slab_to;
                            }
                        }

                        $weekly_off_day = "";
                        if(isset($_POST['weekly_off'])){
                            $weekly_off = $_POST['weekly_off'];
                            foreach($weekly_off as $day){
                                if (in_array((string)$day, array('1','2','3','4','5','6','7','8','9','10','11','12','13','14'), true)) {
                                    $weekly_off_day .= $day.",";
                                }
                            }
                        }
                        $weekly_off_day = rtrim($weekly_off_day, ',');

                        $attance_setting_day = "";
                        if(isset($_POST['attance_setting'])){
                            $attance_setting = $_POST['attance_setting'];
                            foreach($attance_setting as $day){
                                if (in_array((string)$day, array('1','2','3'), true)) {
                                    $attance_setting_day .= $day.",";
                                }
                            }
                        }
                        $attance_setting_day = rtrim($attance_setting_day, ',');

                        $grs_lmt_emplr_pf = payroll_number('grs_lmt_emplr_pf', $grs_lmt_emplr_pf, 0, 999999999, $payroll_errors, 'Employer PF gross limit');
                        $grs_lmt_emplr_esi = payroll_number('grs_lmt_emplr_esi', $grs_lmt_emplr_esi, 0, 999999999, $payroll_errors, 'Employer ESI gross limit');
                        $emplr_pf_per = payroll_number('emplr_pf_per', $emplr_pf_per, 0, 100, $payroll_errors, 'Employer PF percentage');
                        $emplr_pf_limit = payroll_number('emplr_pf_limit', $emplr_pf_limit, 0, 999999999, $payroll_errors, 'Employer PF fixed amount');
                        $emplr_esi_per = payroll_number('emplr_esi_per', $emplr_esi_per, 0, 100, $payroll_errors, 'Employer ESI percentage');
                        $emplr_esi_limit = payroll_number('emplr_esi_limit', $emplr_esi_limit, 0, 999999999, $payroll_errors, 'Employer ESI fixed amount');

                      
                        if ($loaded_exact_setting && (string)$is_locked === '1') {
                            $payroll_errors[] = 'These payroll settings are locked and cannot be edited.';
                        }
						
						
/*
 * Top 87A fields are the main fields.
 * Copy their values into the advanced TDS fields.
 */
// $tds_rebate_limit_new  = $max_87A_limit;
// $tds_rebate_amount_new = $max_87A_amt;

/*
 * Keep old and new columns synchronized.
 */
// $tds_rebate_limit_old  = $max_87A_limit;
// $tds_rebate_amount_old = $max_87A_amt;

                        if (empty($payroll_errors)) {
                            $now_sql = date('Y-m-d H:i:s');
                            $current_user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;

                            /* Every form field maps directly to a payroll_settings column. */
                            $save_data = array(
                                'company_id'=>$company_id_key, 'branch_code'=>$branch_code, 'scope_type'=>$scope_type,
                                'tax_financial_year'=>$tax_financial_year, 'payroll_year_type'=>$payroll_year_type,
                                'payroll_year_start_month'=>$payroll_year_start_month, 'leave_year_type'=>$leave_year_type,
                                'leave_year_start_month'=>$leave_year_start_month, 'effective_from'=>$effective_from,
                                'effective_to'=>($effective_to === '' ? null : $effective_to), 'status'=>$setting_status,
                                'company'=>$company_key, 'esi'=>$esi, 'esi_per'=>$esi_per, 'admin_charges'=>$admin_charges,
                                'salary_threshold'=>$salary_threshold, 'employee_percentage'=>$employee_percentage,
                                'pf_per'=>$pf_per, 'pf_amount_limit'=>$pf_amount_limit, 'esi_amount_limit'=>$esi_amount_limit,
                                'PF_val'=>$PF_val, 'annual_de'=>$annual_de, 'max_c'=>$max_c, 'max_d'=>$max_d,
                                'max_d1'=>$max_d1, 'max_ee'=>$max_ee, 
								
								'tds_nps_limit'=>$tds_nps_limit,
								'tds_home_loan_interest_limit'=>$tds_home_loan_interest_limit,
								'tds_hra_city_type'=>$tds_hra_city_type,
								'tds_set'=>$tds_set,
                                'education_css'=>$education_css, 'max_87A_limit'=>$max_87A_limit, 'max_87A_amt'=>$max_87A_amt,
                                'cl'=>$cl, 'pl'=>$pl, 'sl'=>$sl, 'lwp'=>$lwp, 'pal'=>$pal, 'mal'=>$mal,
                                'cl1'=>$cl1, 'pl1'=>$pl1, 'sl1'=>$sl1, 'lwp1'=>$lwp1, 'pal1'=>$pal1, 'mal1'=>$mal1,
                                'cl2'=>$cl2, 'pl2'=>$pl2, 'sl2'=>$sl2, 'lwp2'=>$lwp2, 'pal2'=>$pal2, 'mal2'=>$mal2,
                                'pf_condition'=>$pf_condition, 'pf_setting'=>$pf_setting, 'esi_condition'=>$esi_condition,
                                'esi_setting'=>$esi_setting, 'cl_limit'=>$cl_limit, 'Punch_in'=>$Punch_in,
                                'Punch_out'=>$Punch_out, 'Punch_limit'=>$Punch_limit, 'overtime_appl'=>$overtime_appl,
                                'atten_set'=>$atten_set, 'manual_attendance'=>$manual_attendance,
                                'sandwich_policy'=>$sandwich_policy, 'late_early_deduction'=>$late_early_deduction,
                                'attendance_mode'=>$attendance_mode, 'atten_by_bio'=>$atten_by_bio,
                                'weekly_off'=>$weekly_off_day, 'attance_setting'=>$attance_setting_day,
                                'grs_lmt_emplr_pf'=>$grs_lmt_emplr_pf, 'grs_lmt_emplr_esi'=>$grs_lmt_emplr_esi,
                                'emplr_pf_per'=>$emplr_pf_per, 'emplr_pf_limit'=>$emplr_pf_limit,
                                'emplr_esi_per'=>$emplr_esi_per, 'emplr_esi_limit'=>$emplr_esi_limit,
                                'late_early_count'=>$late_early_count, 'late_early_amt'=>$late_early_amt,
                                'late_early_amt1'=>$late_early_amt1, 'emp_welf_amt'=>$emp_welf_amt,
                                'emplr_welf_amt'=>$emplr_welf_amt, 
								/* Bonus settings */
								'bonus_applicable' => $bonus_applicable,
								'bonus_min_rate' => $bonus_min_rate,
								'bonus_max_rate' => $bonus_max_rate,
								'bonus_eligibility_ceiling' => $bonus_eligibility_ceiling,
								'bonus_calculation_ceiling' => $bonus_calculation_ceiling,
								'bonus_use_minimum_wage' => $bonus_use_minimum_wage,
								'bonus_monthly_provision_floor' => $bonus_monthly_provision_floor,
								'bonus_wage_base' => $bonus_wage_base,

								/* Gratuity settings */
								'gratuity_applicable' => $gratuity_applicable,
								'gratuity_provision_method' => $gratuity_provision_method,
								'gratuity_wage_base' => $gratuity_wage_base,
								'gratuity_days_per_year' => $gratuity_days_per_year,
								'gratuity_divisor' => $gratuity_divisor,
								'gratuity_min_service_years' => $gratuity_min_service_years,
								'gratuity_provision_start' => $gratuity_provision_start,
								
								
								'leave_app'=>$leave_app_p,
                                'after_11_punch_in'=>$after_11_punch_in, 'pl_working_days'=>$pl_working_days,
                                'pl_el_accrual_type'=>$pl_el_accrual_type, 'pl_el_joining_days'=>$pl_el_joining_days,
                                'tds_default_regime'=>$tds_default_regime, 'tds_calculation_method'=>$tds_calculation_method,
                                'tds_rounding'=>$tds_rounding, 'tds_deduct_from'=>$tds_deduct_from,
                                'tds_standard_deduction_old'=>$tds_standard_deduction_old,
                                'tds_standard_deduction_new'=>$tds_standard_deduction_new,
                                'tds_professional_tax_exemption'=>$tds_professional_tax_exemption,
                                'tds_cess_percent'=>$tds_cess_percent, 'tds_rebate_limit_old'=>$tds_rebate_limit_old,
                                'tds_rebate_amount_old'=>$tds_rebate_amount_old, 'tds_rebate_limit_new'=>$tds_rebate_limit_new,
                                'tds_rebate_amount_new'=>$tds_rebate_amount_new, 'tds_marginal_relief'=>$tds_marginal_relief,
                                'tds_consider_previous_employer'=>$tds_consider_previous_employer,
                                'tds_consider_other_income'=>$tds_consider_other_income,
                                'tds_declaration_required'=>$tds_declaration_required,
                                'tds_proof_required'=>$tds_proof_required,
                                'tds_lock_after_approval'=>$tds_lock_after_approval,
                                'updated_by'=>$current_user_id, 'updated_at'=>$now_sql
                            );

                            if ($payroll_setting_id > 0) {
                                $update_parts = array();
                                foreach ($save_data as $column_name => $column_value) {
                                    $sql_value = is_null($column_value) ? 'NULL' : "'".payroll_sql($conn,$column_value)."'";
                                    $update_parts[] = "`".$column_name."`=".$sql_value;
                                }
                                $save_sql = "UPDATE payroll_settings SET ".implode(',', $update_parts)." WHERE sno=".(int)$payroll_setting_id." LIMIT 1";
                            } else {
                                $save_data['created_by'] = $current_user_id;
                                $save_data['created_at'] = $now_sql;
                                $insert_columns = array();
                                $insert_values = array();
                                foreach ($save_data as $column_name => $column_value) {
                                    $insert_columns[] = "`".$column_name."`";
                                    $insert_values[] = is_null($column_value) ? 'NULL' : "'".payroll_sql($conn,$column_value)."'";
                                }
                                $save_sql = "INSERT INTO payroll_settings (".implode(',', $insert_columns).") VALUES (".implode(',', $insert_values).")";
                            }

                            if (!mysqli_query($conn, $save_sql)) {
                                $payroll_errors[] = 'Unable to save payroll settings: '.mysqli_error($conn);
                            } else {
                                /* Slabs remain normalized in payroll_tds_slabs. */
                                $delete_slabs_sql = "DELETE FROM payroll_tds_slabs WHERE company_id=".(int)$company_id_key.
                                    " AND company_key='".payroll_sql($conn,$company_key)."' AND scope_type='".payroll_sql($conn,$scope_type)."'".
                                    " AND branch_id='".payroll_sql($conn,$branch_code)."' AND financial_year='".payroll_sql($conn,$tax_financial_year)."'";
                                mysqli_query($conn, $delete_slabs_sql);
                                foreach ($submitted_slabs as $save_regime => $save_slabs) {
                                    foreach ($save_slabs as $save_order => $save_slab) {
                                        $income_to_sql = $save_slab['income_to'] === null ? 'NULL' : "'".$save_slab['income_to']."'";
                                        $insert_slab_sql = "INSERT INTO payroll_tds_slabs
                                            (company_id,company_key,scope_type,branch_id,financial_year,tax_regime,income_from,income_to,tax_rate,sort_order)
                                            VALUES (".(int)$company_id_key.",'".payroll_sql($conn,$company_key)."','".payroll_sql($conn,$scope_type)."','".
                                            payroll_sql($conn,$branch_code)."','".payroll_sql($conn,$tax_financial_year)."','".$save_regime."','".
                                            $save_slab['income_from']."',".$income_to_sql.",'".$save_slab['tax_rate']."',".(int)$save_order.")";
                                        if (!mysqli_query($conn, $insert_slab_sql)) {
                                            $payroll_errors[] = 'Unable to save a TDS slab: '.mysqli_error($conn);
                                            break 2;
                                        }
                                    }
                                }
                            }

                            if (empty($payroll_errors)) {
                                visited($_SERVER['REMOTE_ADDR'], 'Added:HRMS Management/Added/Updated Manage Payroll Settings ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
								
								$returnStep = isset($_POST['return_step'])
    ? (int) $_POST['return_step']
    : 1;

if ($returnStep < 1 || $returnStep > 6) {
    $returnStep = 1;
}

                                $redirect_url =
    'public_setting_new.php?p=1'
    .'&settings_level='.urlencode($settings_level)
    .'&branch_code='.urlencode($branch_code)
    .'&tax_financial_year='.urlencode($tax_financial_year)
    .'&saved=1'
    .'&step='.$returnStep;
                                echo "<script>
	alert('Payroll settings saved successfully.');
	window.location.href = ".json_encode($redirect_url).";
</script>";
exit;
                                exit;
                            }
                        }
                   }
             ?>
    <!--Search Section Ends Here-->
      
      
      
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Manage Payroll Settings
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body form" style="display: block;"> 
                    
                      <form action="public_setting_new.php" method="post">
					  
					  <input
        type="hidden"
        name="return_step"
        id="payroll_return_step"
        value="1"
    >
	
	
                        <input type="hidden" name="type_setting" value="<?php echo payroll_h($type_setting); ?>">
                        <input type="hidden" name="payroll_csrf" value="<?php echo payroll_h($_SESSION['payroll_csrf']); ?>">
                        <?php if (!empty($payroll_errors)) { ?>
                        <div class="alert alert-danger"><strong>Please correct the following:</strong><ul class="payroll-alert-list">
                            <?php foreach ($payroll_errors as $payroll_error) { ?><li><?php echo payroll_h($payroll_error); ?></li><?php } ?>
                        </ul></div>
                        <?php } elseif (isset($_GET['saved']) && $_GET['saved'] == '1') { ?>
                        <div class="alert alert-success">Payroll settings saved successfully.</div>
                        <?php } ?>

                        <div class="payroll-shell">
                        <div class="payroll-wizard">
                            <div class="payroll-progress-track"><div class="payroll-progress-bar" id="payroll_progress_bar"></div></div>
                            <div class="payroll-step-tabs">
                                <button type="button" class="payroll-step-tab active" data-go-step="1"><span>1</span>Setup</button>
                                <button type="button" class="payroll-step-tab" data-go-step="2"><span>2</span>PF &amp; ESI</button>
                                <button type="button" class="payroll-step-tab" data-go-step="3"><span>3</span>Welfare</button>
                                <button type="button" class="payroll-step-tab" data-go-step="4"><span>4</span>TDS</button>
                                <button type="button" class="payroll-step-tab" data-go-step="5"><span>5</span>Leaves</button>
                                <button type="button" class="payroll-step-tab" data-go-step="6"><span>6</span>Attendance</button>
                            </div>
							
                        </div>

                        <div class="payroll-step active" data-step="1">
                        <h3 class="payroll-step-heading">Where should these settings apply?</h3>
                        <p class="payroll-step-description">HO-001 is the default payroll setup. Create an override only when another branch needs different rules.</p>
                        <div class="payroll-scope-card"><div class="row">
                            <div class="col-md-3"><div class="form-group">
                                <label class="control-label payroll-required">Settings Level</label>
                                <select name="settings_level" id="settings_level" class="form-control" required>
                                    <option value="head_office" <?php if ($settings_level === 'head_office') echo 'selected'; ?>>Head Office Default (HO-001)</option>
                                    <option value="branch" <?php if ($settings_level === 'branch') echo 'selected'; ?>>Other Branch Override</option>
                                </select>
                                <span class="payroll-help">Other branches use HO-001 settings until their own override is saved.</span>
                            </div></div>
                            <div class="col-md-3" id="branch_selector_wrap"><div class="form-group">
                                <label class="control-label">Branch</label>
                                <select name="branch_code" id="branch_code" class="form-control"><option value="">-- Select Branch --</option>
                                    <?php foreach ($payroll_override_branches as $payroll_branch_id => $payroll_branch_name) { ?>
                                    <option value="<?php echo payroll_h($payroll_branch_id); ?>" <?php if ((string)$branch_code === (string)$payroll_branch_id) echo 'selected'; ?>><?php echo payroll_h($payroll_branch_name); ?></option>
                                    <?php } ?>
                                </select>
                            </div></div>
                            <div class="col-md-3"><div class="form-group">
                                <label class="control-label payroll-required">TDS Tax Year</label>
                                <input type="text" name="tax_financial_year" id="tax_financial_year" class="form-control" maxlength="7" pattern="[0-9]{4}-[0-9]{2}" value="<?php echo payroll_h($tax_financial_year); ?>" placeholder="2026-27" required>
                                <span class="payroll-help">Income-tax/TDS cycle, format YYYY-YY.</span>
                            </div></div>
                            <div class="col-md-3"><div class="form-group">
                                <label class="control-label">Load Settings</label><br>
                                <button type="button" id="load_scope_settings" class="btn btn-info"><i class="fa fa-refresh"></i> Load Selected Setup</button>
                            </div></div>
                        </div>
                        <?php if ($settings_level === 'head_office') { ?>
                        <div class="branch-note"><i class="fa fa-info-circle"></i> Editing the default payroll setup for <strong>HO-001</strong>.</div>
                        <?php } else { ?>
                        <div class="branch-note"><i class="fa fa-info-circle"></i> Editing override for <strong><?php echo payroll_h(isset($payroll_override_branches[$branch_code]) ? $payroll_override_branches[$branch_code] : $branch_code); ?></strong>.</div>
                        <?php } ?>
                        <div class="row" style="margin-top:12px;">
                            <div class="col-md-3"><div class="form-group">
                                <label class="control-label payroll-required">Payroll Cycle</label>
                                <select name="payroll_year_type" id="payroll_year_type" class="form-control" required>
                                    <option value="calendar_year" <?php if($payroll_year_type==='calendar_year') echo 'selected'; ?>>January to December</option>
                                    <option value="financial_year" <?php if($payroll_year_type==='financial_year') echo 'selected'; ?>>April to March</option>
                                    <option value="custom" <?php if($payroll_year_type==='custom') echo 'selected'; ?>>Custom Cycle</option>
                                </select>
                                <span class="payroll-help">Used for payroll reports; monthly salary still runs month-wise.</span>
                            </div></div>
                            <div class="col-md-3"><div class="form-group">
                                <label class="control-label payroll-required">Payroll Start Month</label>
                                <select name="payroll_year_start_month" id="payroll_year_start_month" class="form-control" required>
                                    <?php $month_names=array(1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December'); foreach($month_names as $month_no=>$month_name){ ?>
                                    <option value="<?php echo $month_no; ?>" <?php if((int)$payroll_year_start_month===$month_no) echo 'selected'; ?>><?php echo $month_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div></div>
                            <div class="col-md-3"><div class="form-group">
                                <label class="control-label payroll-required">Leave Cycle</label>
                                <select name="leave_year_type" id="leave_year_type" class="form-control" required>
                                    <option value="calendar_year" <?php if($leave_year_type==='calendar_year') echo 'selected'; ?>>January to December</option>
                                    <option value="financial_year" <?php if($leave_year_type==='financial_year') echo 'selected'; ?>>April to March</option>
                                    <option value="custom" <?php if($leave_year_type==='custom') echo 'selected'; ?>>Custom Cycle</option>
                                </select>
                            </div></div>
                            <div class="col-md-3"><div class="form-group">
                                <label class="control-label payroll-required">Leave Start Month</label>
                                <select name="leave_year_start_month" id="leave_year_start_month" class="form-control" required>
                                    <?php foreach($month_names as $month_no=>$month_name){ ?>
                                    <option value="<?php echo $month_no; ?>" <?php if((int)$leave_year_start_month===$month_no) echo 'selected'; ?>><?php echo $month_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div></div>
                            <div class="col-md-3"><div class="form-group">
                                <label class="control-label payroll-required">Effective From</label>
                                <input type="date" name="effective_from" class="form-control" value="<?php echo payroll_h($effective_from); ?>" required>
                            </div></div>
                            <div class="col-md-3"><div class="form-group">
                                <label class="control-label">Effective To</label>
                                <input type="date" name="effective_to" class="form-control" value="<?php echo payroll_h($effective_to); ?>">
                                <span class="payroll-help">Leave blank when there is no planned end date.</span>
                            </div></div>
                            <div class="col-md-3"><div class="form-group">
                                <label class="control-label payroll-required">Status</label>
                                <select name="setting_status" class="form-control" required>
                                    <option value="draft" <?php if($setting_status==='draft') echo 'selected'; ?>>Draft</option>
                                    <option value="active" <?php if($setting_status==='active') echo 'selected'; ?>>Active</option>
                                    <option value="inactive" <?php if($setting_status==='inactive') echo 'selected'; ?>>Inactive</option>
                                </select>
                            </div></div>
                        </div>
                        </div>
                        </div>
                            <div class="row hr_setiing">
                                <div class="payroll-step" data-step="2">
                                <h3 class="payroll-step-heading">PF, ESI and basic statutory settings</h3>
                                <p class="payroll-step-description">Configure employee and employer contributions. Enter percentages as numbers, for example 12 for 12%.</p>
                         

                                    <h4 class="col-md-12">Employee ESI/PF Settings :----</h4>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">PF Applicable ( Select Yes / No)</label>
                                            <select name='pf_setting' class="form-control">
                                                <option value="Yes" <?php if($pf_setting =='Yes') { echo "selected"; } ?>> Yes</option>
                                                <option value="No" <?php if($pf_setting =='No') { echo "selected"; } ?>> No</option>
                                            </select>
                                        </div>
                                    </div>                                           
                                               
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">Set Method for PF Deduction </label>
                                            <select name='pf_condition' class="form-control">
                                                <option value="condition1" <?php if($pf_condition =='condition1') { echo "selected"; } ?>> Voluntary PF Deduction</option>
                                                <option value="condition2" <?php if($pf_condition =='condition2') { echo "selected"; } ?>> PF with Wage Ceiling Limit</option>
                                                <option value="condition3" <?php if($pf_condition =='condition3') { echo "selected"; } ?>> Mandatory PF Deduction</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">Monthly Gross Salary Limit for PF </label>
                                            <input step="0.01" min="0.00" name="PF_val"  class="form-control input-sm"  value="<?php echo $PF_val; ?>"  placeholder="" type="number">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">PF Applicable</label>
                                                    <input step="0.01" min="0.00" name="pf_amount_limit"  class="form-control input-sm"  value="<?php echo $pf_amount_limit; ?>"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">PF Applicable( %)</label>
                                                    <input step="0.01" min="0.00" name="pf_per"  class="form-control input-sm"  value="<?php echo $pf_per; ?>"  placeholder="" type="number">
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </div>
                                
                                
                                
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">ESI Applicable (Select Yes / No)</label>
                                            <select name='esi_setting' class="form-control">
                                                <option value="Yes" <?php if($esi_setting =='Yes') { echo "selected"; } ?>> Yes</option>
                                                <option value="No" <?php if($esi_setting =='No') { echo "selected"; } ?>> No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">Set Method for ESI Deduction</label>
                                            <select name='esi_condition' class="form-control">
                                                <option value="condition1" <?php if($esi_condition =='condition1') { echo "selected"; } ?>> Mandatory ESI Deduction</option>
                                                <option value="condition2" <?php if($esi_condition =='condition2') { echo "selected"; } ?>> Voluntary ESI Deduction</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">Monthly Gross Salary Limit for ESI</label>
                                            <input name="esi" id="esi" class="form-control input-sm" min="0"  value="<?php echo $esi; ?>"  placeholder="" type="number" required>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-3">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">ESI Applicable</label>
                                                    <input step="0.01" min="0.00" name="esi_amount_limit"  class="form-control input-sm"  value="<?php echo $esi_amount_limitVal; ?>"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">ESI Applicable(%)</label>
                                                    <input step="0.01" min="0.00" name="esi_per" class="form-control input-sm"  value="<?php echo $esi_per; ?>" placeholder="" type="number" >
                                                </div>
                                            </div>
	
                                        </div>
                                        
                                    </div>
									
									<div class="col-md-6">
									<div class="row">
									  <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="control-label">PF Administrative Charges(%)</label>
                                                    <input  name="admin_charges" class="form-control input-sm"  value="<?php echo $admin_charges; ?>" placeholder="" type="number" >
                                                </div>
                                            </div>
                                        </div>
                                        </div>

                                    <h4 class="col-md-12">Employer ESI/PF Settings :----</h4>
                                    
                                    
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">Monthly Gross Salary Limit for PF </label>
                                            <input step="0.01" min="0.00" name="grs_lmt_emplr_pf"  class="form-control input-sm"  value="<?php echo $grs_lmt_emplr_pf; ?>"  placeholder="" type="number">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">PF Applicable Amount</label>
                                            <input step="0.01" min="0.00" name="emplr_pf_limit"  class="form-control input-sm"  value="<?php echo $emplr_pf_limit; ?>"  placeholder="" type="number">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">PF Applicable Percentage ( %)</label>
                                            <input step="0.01" min="0.00" name="emplr_pf_per"  class="form-control input-sm"  value="<?php echo $emplr_pf_per; ?>"  placeholder="" type="number">
                                        </div>
                                    </div>

                                    <div class="col-md-12"></div>
                                
                                
                                    
                                    
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">Monthly Gross Salary Limit for ESI</label>
                                            <input name="grs_lmt_emplr_esi" id="grs_lmt_emplr_esi" class="form-control input-sm" min="0"  value="<?php echo $grs_lmt_emplr_esi; ?>"  placeholder="" type="number" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">ESI Applicable Amount</label>
                                            <input step="0.01" min="0.00" name="emplr_esi_limit" class="form-control input-sm"  value="<?php echo $emplr_esi_limit; ?>" placeholder="" type="number" >
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">ESI Applicable Percentage (%)</label>
                                            <input step="0.01" min="0.00" name="emplr_esi_per" class="form-control input-sm"  value="<?php echo $emplr_esi_per; ?>" placeholder="" type="number" >
                                        </div>
                                    </div>
									
									       <h4 class="col-md-12">Maximum PL Carry-Forward :----</h4>
                                    
                                            
                                                 
                                                                                  
                                   <!-- <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">Standard Annual Deduction</label>
                                            <input step="0.01" min="0.00" name="annual_de"  class="form-control input-sm" value="<?php echo $annual_de; ?>" placeholder="" type="number">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">Education CESS</label>
                                            <input step="0.01" min="0.00" name="education_css"  class="form-control input-sm" value="<?php echo $education_css; ?>" placeholder="" type="number">
                                        </div>
                                    </div>-->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="control-label">Max PL For Next Calender Year</label>
                                            <input step="0.01" min="0.00" name="cl_limit"  class="form-control input-sm" value="<?php echo $cl_limit; ?>" placeholder="" type="number">
                                        </div>
                                    </div>


                                    </div>
                                    <div class="payroll-step" data-step="3">
                                    <h3 class="payroll-step-heading">Labour Welfare Fund (LWF)</h3>
                                    <p class="payroll-step-description">Set the employee and employer welfare contribution. These values may differ by state or branch.</p>
                                    <div class="payroll-info-grid">
                                        <div class="payroll-info-item"><strong>Employee Amount</strong>Amount deducted from the employee salary where the fixed-amount rule applies.</div>
                                        <div class="payroll-info-item"><strong>Employer Amount</strong>Company contribution paid in addition to the employee deduction.</div>
                                        <div class="payroll-info-item"><strong>Salary Threshold</strong>The gross-salary boundary used to decide whether fixed amount or percentage logic applies.</div>
                                        <div class="payroll-info-item"><strong>Employee Contribution %</strong>Percentage applied on prorated gross when salary is within the configured threshold.</div>
                                    </div>
                                    <h4 class="col-md-12">State Labour Welfare Fund :----</h4>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>
                Employee Amount
                <small class="text-muted">(Salary &gt; ₹<?php echo $salary_threshold;?>)</small>
            </label>
          <input step="0.01" min="0.00" name="emp_welf_amt" class="form-control input-sm"  value="<?php echo $emp_welf_amt; ?>" placeholder="" type="number" >
        </div>
                                        </div>
                                  

                                    <div class="col-md-3">
                                        <div class="form-group">
                                           <label>
                Employer Amount
                <small class="text-muted">(Salary &gt; ₹<?php echo $salary_threshold;?>)</small>
            </label>
        <input step="0.01" min="0.00" name="emplr_welf_amt" class="form-control input-sm"  value="<?php echo $emplr_welf_amt; ?>" placeholder="" type="number" >
                                        </div>
                                    </div>
									
									    <div class="col-md-3">
        <div class="form-group">
            <label>
                Monthly Prorated Gross Salary
                <small class="text-muted">(Below this salary)</small>
            </label>
            <input type="number" class="form-control" name="salary_threshold" value="<?php echo $salary_threshold;?>">
        </div>
    </div>
	
	    <div class="col-md-3">
        <div class="form-group">
           <label>
    Employee Contribution (%)
    <small class="text-muted">
        (Applicable on Prorated Gross Salary ≤ ₹<?php echo $salary_threshold;?>. Employer contribution will be calculated automatically as 2× the Employee contribution.)
    </small>
</label>

<input type="number"
       step="0.01"
       class="form-control"
       name="employee_percentage"
       placeholder="0.50" value="<?php echo $employee_percentage;?>">
        </div>
    </div>
	
	
									<hr>

<h3 class="payroll-step-heading">
    Bonus &amp; Gratuity Provision Settings
</h3>

<p class="text-muted" style="margin-bottom:20px;">
    Bonus and gratuity are employer-side provisions. These do not reduce employee net salary.
</p>

<h4 class="col-md-12">Bonus Settings :----</h4>

<div class="col-md-3">
    <div class="form-group">
        <label>Bonus Applicable</label>
        <select name="bonus_applicable" class="form-control">
            <option value="Yes" <?php if ($bonus_applicable === 'Yes') echo 'selected'; ?>>Yes</option>
            <option value="No" <?php if ($bonus_applicable !== 'Yes') echo 'selected'; ?>>No</option>
        </select>
    </div>
</div>

<div class="col-md-3">
    <div class="form-group">
        <label>Minimum Bonus Rate (%)</label>
        <input type="number" min="0" max="100" step="0.01"
               name="bonus_min_rate"
               class="form-control input-sm"
               value="<?php echo payroll_h($bonus_min_rate); ?>"
               placeholder="Example: 8.33">
    </div>
</div>

<div class="col-md-3">
    <div class="form-group">
        <label>Maximum Bonus Rate (%)</label>
        <input type="number" min="0" max="100" step="0.01"
               name="bonus_max_rate"
               class="form-control input-sm"
               value="<?php echo payroll_h($bonus_max_rate); ?>"
               placeholder="Example: 20">
    </div>
</div>

<div class="col-md-3">
    <div class="form-group">
        <label>Bonus Eligibility Ceiling / Month</label>
        <input type="number" min="0" step="0.01"
               name="bonus_eligibility_ceiling"
               class="form-control input-sm"
               value="<?php echo payroll_h($bonus_eligibility_ceiling); ?>"
               placeholder="Example: 21000">
    </div>
</div>

<div class="col-md-3">
    <div class="form-group">
        <label>Bonus Calculation Ceiling / Month</label>
        <input type="number" min="0" step="0.01"
               name="bonus_calculation_ceiling"
               class="form-control input-sm"
               value="<?php echo payroll_h($bonus_calculation_ceiling); ?>"
               placeholder="Example: 7000">
    </div>
</div>

<div class="col-md-3">
    <div class="form-group">
        <label>Use Higher Minimum Wage</label>
        <select name="bonus_use_minimum_wage" class="form-control">
            <option value="Yes" <?php if ($bonus_use_minimum_wage === 'Yes') echo 'selected'; ?>>Yes</option>
            <option value="No" <?php if ($bonus_use_minimum_wage !== 'Yes') echo 'selected'; ?>>No</option>
        </select>
    </div>
</div>

<div class="col-md-3">
    <div class="form-group">
        <label>Monthly Bonus Provision Floor</label>
        <input type="number" min="0" step="0.01"
               name="bonus_monthly_provision_floor"
               class="form-control input-sm"
               value="<?php echo payroll_h($bonus_monthly_provision_floor); ?>"
               placeholder="Example: 100">
    </div>
</div>

<div class="col-md-3">
    <div class="form-group">
        <label>Bonus Wage Base</label>
        <select name="bonus_wage_base" class="form-control">
            <option value="basic"
                <?php if ($bonus_wage_base === 'basic') echo 'selected'; ?>>
                Basic Salary Only
            </option>
            <option value="basic_vda"
                <?php if ($bonus_wage_base === 'basic_vda') echo 'selected'; ?>>
                Basic Salary + VDA
            </option>
        </select>
    </div>
</div>

<div class="clearfix"></div>

<h4 class="col-md-12">Gratuity Settings :----</h4>

<div class="col-md-3">
    <div class="form-group">
        <label>Gratuity Applicable</label>
        <select name="gratuity_applicable" class="form-control">
            <option value="Yes" <?php if ($gratuity_applicable === 'Yes') echo 'selected'; ?>>Yes</option>
            <option value="No" <?php if ($gratuity_applicable !== 'Yes') echo 'selected'; ?>>No</option>
        </select>
    </div>
</div>

<div class="col-md-3">
    <div class="form-group">
        <label>Gratuity Provision Method</label>
        <select name="gratuity_provision_method" class="form-control">
            <option value="monthly_provision"
                <?php if ($gratuity_provision_method === 'monthly_provision') echo 'selected'; ?>>
                Monthly Provision
            </option>
            <option value="exit_settlement_only"
                <?php if ($gratuity_provision_method === 'exit_settlement_only') echo 'selected'; ?>>
                Only at Exit Settlement
            </option>
        </select>
    </div>
</div>

<div class="col-md-3">
    <div class="form-group">
        <label>Gratuity Wage Base</label>
        <select name="gratuity_wage_base" class="form-control">
            <option value="basic"
                <?php if ($gratuity_wage_base === 'basic') echo 'selected'; ?>>
                Basic Salary Only
            </option>
            <option value="basic_vda"
                <?php if ($gratuity_wage_base === 'basic_vda') echo 'selected'; ?>>
                Basic Salary + VDA
            </option>
        </select>
    </div>
</div>

<div class="col-md-3">
    <div class="form-group">
        <label>Gratuity Days Per Completed Year</label>
        <input type="number" min="0" step="0.01"
               name="gratuity_days_per_year"
               class="form-control input-sm"
               value="<?php echo payroll_h($gratuity_days_per_year); ?>"
               placeholder="Example: 15">
    </div>
</div>

<div class="col-md-3">
    <div class="form-group">
        <label>Gratuity Divisor</label>
        <input type="number" min="1" step="0.01"
               name="gratuity_divisor"
               class="form-control input-sm"
               value="<?php echo payroll_h($gratuity_divisor); ?>"
               placeholder="Example: 26">
    </div>
</div>

<div class="col-md-3">
    <div class="form-group">
        <label>Minimum Service Years</label>
        <input type="number" min="0" step="0.01"
               name="gratuity_min_service_years"
               class="form-control input-sm"
               value="<?php echo payroll_h($gratuity_min_service_years); ?>"
               placeholder="Example: 5">
    </div>
</div>

<div class="col-md-3">
    <div class="form-group">
        <label>Start Provision From</label>
        <select name="gratuity_provision_start" class="form-control">
            <option value="date_of_joining"
                <?php if ($gratuity_provision_start === 'date_of_joining') echo 'selected'; ?>>
                Date of Joining
            </option>
            <option value="after_eligibility"
                <?php if ($gratuity_provision_start === 'after_eligibility') echo 'selected'; ?>>
                After Eligibility Completion
            </option>
        </select>
    </div>
</div>



<div class="clearfix"></div>
   
                                    </div>
                                    <div class="payroll-step" data-step="4">
                                    <h3 class="payroll-step-heading">Income Tax / TDS Settings</h3>
                                    <p class="payroll-step-description">These settings control how annual taxable income and monthly TDS are calculated. Configure them financial-year wise after confirming the applicable tax rules.</p>
                                    <div class="payroll-info-grid">
                                        <div class="payroll-info-item"><strong>TDS Applicable</strong>If No, the payroll will not calculate salary TDS for this company/branch.</div>
                                        <div class="payroll-info-item"><strong>Default Tax Regime</strong>The regime selected automatically for employees who have not made their own selection.</div>
                                        <div class="payroll-info-item"><strong>Projected Annual Income</strong>Actual salary already paid plus estimated salary for remaining months is used to estimate annual tax.</div>
                                        <div class="payroll-info-item"><strong>Actual Income Till Date</strong>Tax is based only on income processed so far; normally projection is better for regular monthly payroll.</div>
                                        <div class="payroll-info-item"><strong>Monthly Recovery Method</strong>Decides whether remaining annual tax is divided across remaining months, recovered now, or entered manually.</div>
                                        <div class="payroll-info-item"><strong>Standard Deduction</strong>Fixed deduction from salary income allowed under the selected regime for that financial year.</div>
                                        <div class="payroll-info-item"><strong>80C Maximum Limit</strong>Maximum eligible deduction for configured 80C investments in the old regime.</div>
                                        <div class="payroll-info-item"><strong>80D Self / Parents</strong>Separate maximum medical-insurance deductions for self/family and parents under the old regime.</div>
                                        <div class="payroll-info-item"><strong>80EE Maximum Limit</strong>Configured maximum eligible home-loan interest deduction under the relevant section/rule.</div>
                                        <div class="payroll-info-item"><strong>87A Rebate</strong>Tax rebate up to the configured amount when taxable income is within the configured limit.</div>
                                        <div class="payroll-info-item"><strong>Cess %</strong>Health and education cess applied after income tax and surcharge calculations.</div>
                                        <div class="payroll-info-item"><strong>Marginal Relief</strong>Reduces exceptional tax increase near a surcharge/rebate threshold when legally applicable.</div>
                                        <div class="payroll-info-item"><strong>TDS Rounding</strong>Controls whether the final monthly TDS is rounded to nearest rupee, up, down, or left unrounded.</div>
                                        <div class="payroll-info-item"><strong>Previous Employer Income</strong>Includes salary and TDS declared from an employee's previous employer in annual projection.</div>
                                        <div class="payroll-info-item"><strong>Other Declared Income</strong>Includes employee-declared taxable income such as interest or house-property income where applicable.</div>
                                        <div class="payroll-info-item"><strong>Declaration / Proof Required</strong>Controls whether deductions can be claimed only after employee declaration and supporting documents.</div>
                                        <div class="payroll-info-item"><strong>Tax Slabs</strong>Income From and Income To define each range; Rate % is applied to income falling within that range. Leave the last Income To blank.</div>
                                    </div>
                                    <h4 class="col-md-12">TDS Exemptions Settings :----</h4>
                                              
                                               <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">TDS Applicable (Select Yes / No)</label>
                                                  <select name='tds_set' class="form-control">
                                                      <option value="Yes" <?php if($tds_set =='Yes') { echo "selected"; } ?>> Yes</option>
                                                      <option value="No" <?php if($tds_set =='No') { echo "selected"; } ?>> No</option>
                                                  </select>
                                                </div>
                                            </div>
                                 
                                               <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Max 80 C Deduction Limit</label>
                                                  <input step="0.01" min="0.00" name="max_c"   class="form-control input-sm" value="<?php echo $max_c;?>" placeholder="" type="number">
                                                </div>
                                            </div>
                                
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label"> 80 D Deduction Limit for Self</label>
                                                  <input step="0.01" min="0.00" name="max_d"   class="form-control input-sm" value="<?php echo $max_d;?>" placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">80 D Deduction Limit for Parents</label>
                                                  <input step="0.01" min="0.00" name="max_d1"   class="form-control input-sm" value="<?php echo $max_d1;?>" placeholder="" type="number">
                                                </div>
                                            </div> 
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">Max 80 EE Deduction Limit</label>
                                                  <input step="0.01" min="0.00" name="max_ee"   class="form-control input-sm" value="<?php echo $max_ee;?>" placeholder="" type="number">
                                                </div>
                                            </div> 
											
											
<div class="col-md-3">
    <div class="form-group">
        <label class="control-label">NPS Deduction Limit (Old Regime)</label>

        <input
            step="0.01"
            min="0.00"
            name="tds_nps_limit"
            class="form-control input-sm"
            value="<?php echo $tds_nps_limit; ?>"
            placeholder="Example: 50000"
            type="number"
        >

        <span class="payroll-help">
            The employee's declared NPS amount cannot exceed this limit.
        </span>
    </div>
</div>

<div class="col-md-3">
    <div class="form-group">
        <label class="control-label">Home Loan Interest Limit (Old Regime)</label>

        <input
            step="0.01"
            min="0.00"
            name="tds_home_loan_interest_limit"
            class="form-control input-sm"
            value="<?php echo $tds_home_loan_interest_limit; ?>"
            placeholder="Example: 200000"
            type="number"
        >

        <span class="payroll-help">
            The employee's declared home-loan interest cannot exceed this limit.
        </span>
    </div>
</div>

<div class="col-md-3">
    <div class="form-group">
        <label class="control-label">HRA City Type (Old Regime)</label>

        <select name="tds_hra_city_type" class="form-control">
            <option value="metro" <?php if ($tds_hra_city_type == 'metro') { echo 'selected'; } ?>>
                Metro (50% of Basic)
            </option>

            <option value="non_metro" <?php if ($tds_hra_city_type == 'non_metro') { echo 'selected'; } ?>>
                Non-Metro (40% of Basic)
            </option>
        </select>

        <span class="payroll-help">
            Used with actual HRA received and the employee's annual rent declaration.
        </span>
    </div>
</div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">87A Tax Rebate Gross Salary Limit</label>
                                                  <input step="0.01" min="0.00" name="max_87A_limit"   class="form-control input-sm" value="<?php echo $max_87A_limit;?>" placeholder="" type="number">
                                                </div>
                                            </div> 
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                  <label class="control-label">87A Tax Rebate Amount</label>
                                                  <input step="0.01" min="0.00" name="max_87A_amt"   class="form-control input-sm" value="<?php echo $max_87A_amt;?>" placeholder="" type="number">
                                                </div>
                                            </div> 

                                            <h4 class="col-md-12 payroll-section-title">Advanced TDS Setup (Financial-Year Wise)</h4>
                                            <div class="col-md-3"><div class="form-group">
                                                <label>Default Tax Regime</label>
                                                <select name="tds_default_regime" class="form-control">
                                                    <option value="new" <?php if ($tds_default_regime === 'new') echo 'selected'; ?>>New Regime</option>
                                                    <option value="old" <?php if ($tds_default_regime === 'old') echo 'selected'; ?>>Old Regime</option>
                                                </select>
                                            </div></div>
                                            <div class="col-md-3"><div class="form-group">
                                                <label>Calculation Method</label>
                                                <select name="tds_calculation_method" class="form-control">
                                                    <option value="projected" <?php if ($tds_calculation_method === 'projected') echo 'selected'; ?>>Projected Annual Income</option>
                                                    <option value="actual" <?php if ($tds_calculation_method === 'actual') echo 'selected'; ?>>Actual Income Till Date</option>
                                                </select>
                                            </div></div>
                                            <div class="col-md-3"><div class="form-group">
                                                <label>Monthly Recovery Method</label>
                                                <select name="tds_deduct_from" class="form-control">
                                                    <option value="remaining_months" <?php if ($tds_deduct_from === 'remaining_months') echo 'selected'; ?>>Balance / Remaining Months</option>
                                                    <option value="current_month" <?php if ($tds_deduct_from === 'current_month') echo 'selected'; ?>>Full Balance in Current Month</option>
                                                    <option value="manual" <?php if ($tds_deduct_from === 'manual') echo 'selected'; ?>>Manual Amount</option>
                                                </select>
                                            </div></div>
                                            <div class="col-md-3"><div class="form-group">
                                                <label>TDS Rounding</label>
                                                <select name="tds_rounding" class="form-control">
                                                    <option value="nearest_rupee" <?php if ($tds_rounding === 'nearest_rupee') echo 'selected'; ?>>Nearest Rupee</option>
                                                    <option value="floor" <?php if ($tds_rounding === 'floor') echo 'selected'; ?>>Round Down</option>
                                                    <option value="ceil" <?php if ($tds_rounding === 'ceil') echo 'selected'; ?>>Round Up</option>
                                                    <option value="none" <?php if ($tds_rounding === 'none') echo 'selected'; ?>>No Rounding</option>
                                                </select>
                                            </div></div>

                                            <div class="col-md-3"><div class="form-group"><label>Old Regime Standard Deduction</label><input type="number" min="0" step="0.01" name="tds_standard_deduction_old" class="form-control" value="<?php echo payroll_h($tds_standard_deduction_old); ?>"></div></div>
                                            <div class="col-md-3"><div class="form-group"><label>New Regime Standard Deduction</label><input type="number" min="0" step="0.01" name="tds_standard_deduction_new" class="form-control" value="<?php echo payroll_h($tds_standard_deduction_new); ?>"></div></div>
                                            <div class="col-md-3"><div class="form-group"><label>Health &amp; Education Cess (%)</label><input type="number" min="0" max="100" step="0.01" name="tds_cess_percent" class="form-control" value="<?php echo payroll_h($tds_cess_percent); ?>"></div></div>
                                            <div class="col-md-3"><div class="form-group"><label>Professional Tax Deductible</label><select name="tds_professional_tax_exemption" class="form-control"><option value="Yes" <?php if($tds_professional_tax_exemption==='Yes') echo 'selected'; ?>>Yes</option><option value="No" <?php if($tds_professional_tax_exemption==='No') echo 'selected'; ?>>No</option></select></div></div>

                                            <div class="col-md-3"><div class="form-group"><label>Old Regime 87A Income Limit</label><input type="number" min="0" step="0.01" name="tds_rebate_limit_old" class="form-control" value="<?php echo payroll_h($tds_rebate_limit_old); ?>"></div></div>
                                            <div class="col-md-3"><div class="form-group"><label>Old Regime 87A Rebate</label><input type="number" min="0" step="0.01" name="tds_rebate_amount_old" class="form-control" value="<?php echo payroll_h($tds_rebate_amount_old); ?>"></div></div>
                                            <div class="col-md-3"><div class="form-group"><label>New Regime 87A Income Limit</label><input type="number" min="0" step="0.01" name="tds_rebate_limit_new" class="form-control" value="<?php echo payroll_h($tds_rebate_limit_new); ?>"></div></div>
                                            <div class="col-md-3"><div class="form-group"><label>New Regime 87A Rebate</label><input type="number" min="0" step="0.01" name="tds_rebate_amount_new" class="form-control" value="<?php echo payroll_h($tds_rebate_amount_new); ?>"></div></div>

                                            <?php
                                            $tds_yes_no_fields = array(
                                                'tds_marginal_relief'=>'Marginal Relief',
                                                'tds_consider_previous_employer'=>'Previous Employer Income',
                                                'tds_consider_other_income'=>'Other Declared Income',
                                                'tds_declaration_required'=>'Investment Declaration Required',
                                                'tds_proof_required'=>'Investment Proof Required',
                                                'tds_lock_after_approval'=>'Lock TDS After Approval'
                                            );
                                            foreach ($tds_yes_no_fields as $tds_field_name => $tds_field_label) { ?>
                                            <div class="col-md-2"><div class="form-group"><label><?php echo payroll_h($tds_field_label); ?></label><select name="<?php echo payroll_h($tds_field_name); ?>" class="form-control"><option value="Yes" <?php if (${$tds_field_name} === 'Yes') echo 'selected'; ?>>Yes</option><option value="No" <?php if (${$tds_field_name} === 'No') echo 'selected'; ?>>No</option></select></div></div>
                                            <?php } ?>

                                            <div class="col-md-12"><div class="alert alert-info"><strong>Important:</strong> Enter the tax slabs applicable to the selected financial year. Legal slab values are intentionally not hard-coded so a future financial-year change does not require code changes.</div></div>
                                            <?php foreach (array('old'=>'Old Regime','new'=>'New Regime') as $regime_code => $regime_label) { ?>
                                            <div class="col-md-6">
                                                <h4><?php echo payroll_h($regime_label); ?> Slabs</h4>
                                                <div class="table-responsive"><table class="table table-bordered payroll-slab-table" data-regime="<?php echo $regime_code; ?>">
                                                    <thead><tr><th>Income From</th><th>Income To<br><small>Blank = No Limit</small></th><th>Rate %</th><th></th></tr></thead>
                                                    <tbody>
                                                    <?php
                                                    $regime_rows = !empty($tds_slabs[$regime_code]) ? $tds_slabs[$regime_code] : array(array('income_from'=>'0','income_to'=>'','tax_rate'=>'0'));
                                                    foreach ($regime_rows as $slab_row) { ?>
                                                        <tr>
                                                            <td><input type="number" min="0" step="0.01" name="slab_<?php echo $regime_code; ?>_from[]" class="form-control" value="<?php echo payroll_h($slab_row['income_from']); ?>" required></td>
                                                            <td><input type="number" min="0" step="0.01" name="slab_<?php echo $regime_code; ?>_to[]" class="form-control" value="<?php echo payroll_h($slab_row['income_to']); ?>"></td>
                                                            <td><input type="number" min="0" max="100" step="0.0001" name="slab_<?php echo $regime_code; ?>_rate[]" class="form-control" value="<?php echo payroll_h($slab_row['tax_rate']); ?>" required></td>
                                                            <td><button type="button" class="btn btn-danger btn-xs remove-slab"><i class="fa fa-trash"></i></button></td>
                                                        </tr>
                                                    <?php } ?>
                                                    </tbody>
                                                </table></div>
                                                <button type="button" class="btn btn-default btn-sm add-slab" data-regime="<?php echo $regime_code; ?>"><i class="fa fa-plus"></i> Add Slab</button>
                                            </div>
                                            <?php } ?>
                                            <div class="col-md-12"><hr></div>
                                            
                                              
                                             </div>
                                             <div class="payroll-step" data-step="5">
                                             <h3 class="payroll-step-heading">Leave and PL/EL Rules</h3>
                                             <p class="payroll-step-description">Set monthly leave credits separately for permanent employees, contract employees and trainees.</p>
                                             <div class="payroll-info-grid">
                                                <div class="payroll-info-item"><strong>CL / SL / PL-EL</strong>Casual, Sick and Privilege/Earned leave credited per month.</div>
                                                <div class="payroll-info-item"><strong>LWP</strong>Leave Without Pay; normally this is not a paid leave balance.</div>
                                                <div class="payroll-info-item"><strong>PAL / MAL</strong>Paternity and maternity leave credit/configuration values.</div>
                                                <div class="payroll-info-item"><strong>Working Days for 1 PL/EL</strong>When working-day accrual is selected, one PL/EL is earned after these eligible working days.</div>
                                             </div>
                                             <h4 class="col-md-12">Set Leave Credit Per Month for Employee on Roll :---- </h4>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">CL</label>
                                                    <input step="0.01" min="0.00" name="cl" value="<?php echo $cl;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">PL/EL</label>
                                                    <input step="0.01" min="0.00" name="pl" value="<?php echo $pl;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">SL</label>
                                                    <input step="0.01" min="0.00" name="sl" value="<?php echo $sl;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">LWP</label>
                                                    <input step="0.01" min="0.00" name="lwp" value="<?php echo $lwp;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">PAL</label>
                                                    <input step="0.01" min="0.00" name="pal" value="<?php echo $pal;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">MAL</label>
                                                    <input step="0.01" min="0.00" name="mal" value="<?php echo $mal;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                             <h4 class="col-md-12">Set Leave Credit Per Month for Contract Employee :----</h4>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">CL</label>
                                                    <input step="0.01" min="0.00" name="cl1" value="<?php echo $cl1;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">PL/EL</label>
                                                    <input step="0.01" min="0.00" name="pl1" value="<?php echo $pl1;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">SL</label>
                                                    <input step="0.01" min="0.00" name="sl1" value="<?php echo $sl1;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">LWP</label>
                                                    <input step="0.01" min="0.00" name="lwp1" value="<?php echo $lwp1;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">PAL</label>
                                                    <input step="0.01" min="0.00" name="pal1" value="<?php echo $pal1;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">MAL</label>
                                                    <input step="0.01" min="0.00" name="mal1" value="<?php echo $mal1;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            
                                             <h4 class="col-md-12">Set Leave Credit Per Month for Trainees :----</h4>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">CL</label>
                                                    <input step="0.01" min="0.00" name="cl2" value="<?php echo $cl2;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">PL/EL</label>
                                                    <input step="0.01" min="0.00" name="pl2" value="<?php echo $pl2;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">SL</label>
                                                    <input step="0.01" min="0.00" name="sl2" value="<?php echo $sl2;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">LWP</label>
                                                    <input step="0.01" min="0.00" name="lwp2" value="<?php echo $lwp2;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">PAL</label>
                                                    <input step="0.01" min="0.00" name="pal2" value="<?php echo $pal2;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="control-label">MAL</label>
                                                    <input step="0.01" min="0.00" name="mal2" value="<?php echo $mal2;?>"  class="form-control input-sm"  placeholder="" type="number">
                                                </div>
                                            </div>
											
											
											
								   <h4 class="col-md-12">PL/EL Credit Settings :----</h4>

<div class="col-md-3">
    <div class="form-group">
        <label class="control-label">PL/EL Accrual Type</label>

        <select name="pl_el_accrual_type" id="pl_el_accrual_type" class="form-control input-sm">
            <option value="fixed"
                <?php echo (isset($pl_el_accrual_type) && $pl_el_accrual_type == 'fixed') ? 'selected' : ''; ?>>
                Fixed annual no of annual PL/EL
            </option>

            <option value="working_days"
                <?php echo (isset($pl_el_accrual_type) && $pl_el_accrual_type == 'working_days') ? 'selected' : ''; ?>>
                PL/EL as per working days
            </option>
        </select>
    </div>
</div>


<div class="col-md-2" id="pl_working_days_div">
    <div class="form-group">
        <label class="control-label">Working Days for 1 PL/EL</label>

        <input
            step="1"
            min="0"
            name="pl_working_days"
            value="<?php echo isset($pl_working_days) ? payroll_h($pl_working_days) : 0; ?>"
            class="form-control input-sm"
            placeholder=""
            type="number"
        >
    </div>
</div>


<div class="col-md-3" id="pl_el_joining_days_div">
    <div class="form-group">
        <label class="control-label">Minimum Days from Joining for PL/EL Accrual</label>

        <input type="number"
               name="pl_el_joining_days"
               id="pl_el_joining_days"
               class="form-control input-sm"
               min="0"
               step="1"
               value="<?php echo isset($pl_el_joining_days) ? (int)$pl_el_joining_days : 0; ?>"
               placeholder="e.g. 240">

        <span class="help-block">
            PL/EL accrual will start after these days from joining.
        </span>
    </div>
</div>




<script>
$(document).ready(function () {

    function togglePLWorkingDays() {

        var accrualType = $('#pl_el_accrual_type').val();

        if (accrualType === 'working_days') {

            $('#pl_working_days_div').show();
            $('#pl_el_joining_days_div').show();

        } else {

            $('#pl_working_days_div').hide();
            $('#pl_el_joining_days_div').hide();

        }
    }


    // Page load
    togglePLWorkingDays();


    // Dropdown change
    $('#pl_el_accrual_type').on('change', function () {

        togglePLWorkingDays();

    });

});
</script>
                                             </div>
                                             <div class="payroll-step" data-step="6">
                                <h3 class="payroll-step-heading">Attendance, Weekly Off and Salary Days</h3>
                                <p class="payroll-step-description">Configure punch rules, late/early deductions, overtime, weekly offs and which attendance days are paid.</p>
                                <div class="payroll-info-grid">
                                    <div class="payroll-info-item"><strong>Punch In / Punch Out</strong>Standard shift time in 24-hour HH:MM format.</div>
                                    <div class="payroll-info-item"><strong>Relaxation Time</strong>Grace minutes allowed before late/early rules start applying.</div>
                                    <div class="payroll-info-item"><strong>Attendance Mode</strong>Choose whether attendance is evaluated from daily working hours, punch time, or monthly hours.</div>
                                    <div class="payroll-info-item"><strong>Sandwich Policy</strong>If enabled, leave between weekly offs/holidays may also affect payable days according to your payroll rule.</div>
                                    <div class="payroll-info-item"><strong>Short Hours / Overtime Multiplier</strong>Multiplier used while calculating deduction or overtime payment from time difference.</div>
                                    <div class="payroll-info-item"><strong>Salary with Attendance</strong>If enabled, paid days and attendance directly affect monthly payable salary.</div>
                                </div>
                                <h4 class="col-md-12">Attendance Settings :----</h4>
                                <?php
                                $to_time = strtotime($Punch_in);
                                $from_time = strtotime($Punch_out);
                                //echo round(abs($to_time - $from_time) / 60,2). " minute";
                                $work_min = round(abs($to_time - $from_time) / 60,2);
                                $work_hour = $work_min / 60;
                                $work_min = $work_min % 60;
                                $work_hour = (int)$work_hour;
                                $work_min = (int)$work_min;
                                $work_hour = $work_hour.':'.$work_min;
                                ?>
								
								      <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">Manual Attendance by Employee</label>
                                        <select name='manual_attendance' class="form-control">
										<option selected disabled>--select--</option>
                                            <option value="Activate" <?php if($manual_attendance =='Activate') { echo "selected"; } ?>> Activate</option>
                                            <option value="Deactivate" <?php if($manual_attendance =='Deactivate') { echo "selected"; } ?>> Deactivate</option>
                                        </select>
                                    </div>
                                </div>
								
								
                          <div class="col-md-3">
    <div class="form-group">
        <label class="control-label">Punch In (24 Hrs Clock)</label>

        <input
            type="time"
            name="Punch_in"
            id="Punch_in"
            class="form-control input-sm"
            value="<?php echo $Punch_in; ?>"
            onchange="calculateWorkingHours();"
            oninput="calculateWorkingHours();"
        >
    </div>
</div>

<div class="col-md-3">
    <div class="form-group">
        <label class="control-label">Punch Out (24 Hrs Clock)</label>

        <input
            type="time"
            name="Punch_out"
            id="Punch_out"
            class="form-control input-sm"
            value="<?php echo $Punch_out; ?>"
            onchange="calculateWorkingHours();"
            oninput="calculateWorkingHours();"
        >
    </div>
</div>

<div class="col-md-3">
    <div class="form-group">
        <label class="control-label">Working Hrs</label>

        <input
            type="text"
            name="work_hour"
            id="work_hour"
            class="form-control input-sm"
            value="<?php echo $work_hour; ?>"
            readonly
        >
    </div>
</div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                      <label class="control-label">Late/Early Relaxation Time <small>(in Minutes)</small></label>
                                      <input step="0" min="0" name="Punch_limit"  class="form-control input-sm"  value="<?php echo $Punch_limit; ?>"  placeholder="" type="number">
                                    </div>
                                </div> 
                                <div class="col-md-3">
                                    <div class="form-group">
                                      <label class="control-label">Short/Less Working Hours Multiplier</label>
                                      <input step="0.01" min="0.00" name="late_early_amt"  class="form-control input-sm"  value="<?php echo $late_early_amt; ?>"  placeholder="1.1" type="number">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                      <label class="control-label">Over Time Multiplier(Extra Time)</label>
                                      <input step="0.01" min="0.00" name="late_early_amt1"  class="form-control input-sm"  value="<?php echo $late_early_amt1; ?>"  placeholder="1.1" type="number">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">Attendance By Biometric</label>
                                        <select name='atten_by_bio' class="form-control">
                                            <option value="No" <?php if($atten_by_bio =='No') { echo "selected"; } ?>> No</option>
                                            <option value="Yes" <?php if($atten_by_bio =='Yes') { echo "selected"; } ?>> Yes</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">Late/Early for Half Day</label>
                                        <select name='late_early_count' class="form-control">
                                            <option value=""> Late/Early For Half Day</option>
                                            <option value="1" <?php if($late_early_count =='1') { echo "selected"; } ?>> 1 Late/Early</option>
                                            <option value="2" <?php if($late_early_count =='2') { echo "selected"; } ?>> 2 Late/Early</option>
                                            <option value="3" <?php if($late_early_count =='3') { echo "selected"; } ?>> 3 Late/Early</option>
                                            <option value="4" <?php if($late_early_count =='4') { echo "selected"; } ?>> 4 Late/Early</option>
                                            <option value="5" <?php if($late_early_count =='5') { echo "selected"; } ?>> 5 Late/Early</option>
                                            <option value="6" <?php if($late_early_count =='6') { echo "selected"; } ?>> 6 Late/Early</option>
                                            <option value="7" <?php if($late_early_count =='7') { echo "selected"; } ?>> 7 Late/Early</option>
                                            <option value="8" <?php if($late_early_count =='8') { echo "selected"; } ?>> 8 Late/Early</option>
                                            <option value="9" <?php if($late_early_count =='9') { echo "selected"; } ?>> 9 Late/Early</option>
                                            <option value="10" <?php if($late_early_count =='10') { echo "selected"; } ?>> 10 Late/Early</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                      <label class="control-label">Overtime Applicable After <small>(in Minutes)</small></label>
                                      <input step="0.01" min="0.00" name="overtime_appl"  class="form-control input-sm"  value="<?php echo $overtime_appl; ?>"  placeholder="" type="number">
                                    </div>
                                </div>
								
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">Sandwitch Policy</label>
                                        <select name='sandwich_policy' class="form-control">
                                            <option value="" <?php if($sandwich_policy =='') { echo "selected"; } ?>> Select</option>
                                            <option value="Yes" <?php if($sandwich_policy =='Yes') { echo "selected"; } ?>> Yes</option>
                                            <option value="No" <?php if($sandwich_policy =='No') { echo "selected"; } ?>> No</option>
                                        </select>
                                    </div>
                                </div>
								
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">Late/Early Deduction</label>
                                        <select name='late_early_deduction' class="form-control">
                                            <option value="" <?php if($late_early_deduction =='') { echo "selected"; } ?>> Select</option>
                                            <option value="Yes" <?php if($late_early_deduction =='Yes') { echo "selected"; } ?>> Yes</option>
                                            <option value="No" <?php if($late_early_deduction =='No') { echo "selected"; } ?>> No</option>
                                        </select>
                                    </div>
                                </div> 
								<div class="col-md-3">
    <div class="form-group">
        <label class="control-label">Apply Half Day after 11 AM Punch-in</label>
        <select name='after_11_punch_in' class="form-control">
            <option value="Yes" <?php if($after_11_punch_in =='Yes') { echo "selected"; } ?>> Yes</option>
            <option value="No" <?php if($after_11_punch_in =='No') { echo "selected"; } ?>> No</option>
        </select>
    </div>
</div>

								
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">Attendance Mode</label>
                                        <select name='attendance_mode' class="form-control">
                                            <option value="" <?php if($attendance_mode =='') { echo "selected"; } ?>> Select</option>
                                            <option value="working_hours" <?php if($attendance_mode =='working_hours') { echo "selected"; } ?>> Working hours</option>
                                            <option value="punch_time" <?php if($attendance_mode =='punch_time') { echo "selected"; } ?>> Punch Time</option>
											<option value="monthly_hours" <?php if($attendance_mode =='monthly_hours') { echo "selected"; } ?>> Monthly Hours</option>
                                        </select>
                                    </div>
                                </div>
								
								<div class="clearfix"></div>
 								
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label">Salary with Att,Leave,Holiday Calendar </label>
                                        <select name='atten_set' class="form-control">
                                            <option value="Yes" <?php if($atten_set =='Yes') { echo "selected"; } ?>> Yes</option>
                                            <option value="No" <?php if($atten_set =='No') { echo "selected"; } ?>> No</option>
                                        </select>
                                    </div>
                                </div>


                                <h4 class="col-md-12">Weekly Off Settings :----</h4>
								<!--------------------------------->
							<?php
if (!is_array($weekly_off)) {
    $weekly_off = explode(",", $weekly_off);
}

if (!is_array($attance_setting)) {
    $attance_setting = explode(",", $attance_setting);
}
?>
								<div class="col-md-12">
									<div class="col-md-2">
									<div class="form-group clearfix">
										<div class="icheck-primary d-inline">
										<input type="checkbox" id="Sunday" value="7" name="weekly_off[]" <?php if( in_array('7', $weekly_off)){  echo "checked"; } ?>>
										<label for="Sunday">
										Sunday
										</label>
										</div>
									</div>
									</div>
									<div class="col-md-2">
									<div class="form-group clearfix">
										<div class="icheck-primary d-inline">
										<input type="checkbox" id="Monday" value="1" name="weekly_off[]" <?php if( in_array('1', $weekly_off)){  echo "checked"; } ?>>
										<label for="Monday">
										Monday
										</label>
										</div>
									</div>
									</div>
									<div class="col-md-2">
									<div class="form-group clearfix">
										<div class="icheck-primary d-inline">
										<input type="checkbox" id="Tuesday" value="2" name="weekly_off[]" <?php if( in_array('2', $weekly_off)){  echo "checked"; } ?>>
										<label for="Tuesday">
										Tuesday
										</label>
										</div>
									</div>
									</div>
									<div class="col-md-2">
									<div class="form-group clearfix">
										<div class="icheck-primary d-inline">
										<input type="checkbox" id="Wednesday" value="3" name="weekly_off[]" <?php if( in_array('3', $weekly_off)){  echo "checked"; } ?>>
										<label for="Wednesday">
										Wednesday
										</label>
										</div>
									</div>
									</div>
									<div class="col-md-2">
									<div class="form-group clearfix">
										<div class="icheck-primary d-inline">
										<input type="checkbox" id="Thursday" value="4" name="weekly_off[]" <?php if( in_array('4', $weekly_off)){  echo "checked"; } ?>>
										<label for="Thursday">
										Thursday
										</label>
										</div>
									</div>
									</div>
									<div class="col-md-2">
									<div class="form-group clearfix">
										<div class="icheck-primary d-inline">
										<input type="checkbox" id="Friday" value="5" name="weekly_off[]" <?php if( in_array('5', $weekly_off)){  echo "checked"; } ?>>
										<label for="Friday">
										Friday
										</label>
										</div>
									</div>
									</div>
									<div class="col-md-2">
									<div class="form-group clearfix">
										<div class="icheck-primary d-inline">
										<input type="checkbox" id="Saturday" value="6" name="weekly_off[]" <?php if( in_array('6', $weekly_off)){  echo "checked"; } ?>>
										<label for="Saturday">
										Saturday
										</label>
										</div>
									</div>
									</div>
									<div class="col-md-2">
									<div class="form-group clearfix">
										<div class="icheck-primary d-inline">
										<input type="checkbox" id="Saturday1" value="8" name="weekly_off[]" <?php if( in_array('8', $weekly_off)){  echo "checked"; } ?>>
										<label for="Saturday1">
										2&4 Saturday
										</label>
										</div>
									</div>
									</div>
									<div class="col-md-2">
									<div class="form-group clearfix">
										<div class="icheck-primary d-inline">
										<input type="checkbox" id="Saturday2" value="9" name="weekly_off[]" <?php if( in_array('9', $weekly_off)){  echo "checked"; } ?>>
										<label for="Saturday2">
										1&3 Saturday
										</label>
										</div>
									</div>
									</div>
									<div class="col-md-2">
									<div class="form-group clearfix">
										<div class="icheck-primary d-inline">
										<input type="checkbox" id="Saturday2" value="10" name="weekly_off[]" <?php if( in_array('10', $weekly_off)){  echo "checked"; } ?>>
										<label for="Saturday2">
										1st Saturday
										</label>
										</div>
									</div>
									</div>
									<div class="col-md-2">
									<div class="form-group clearfix">
										<div class="icheck-primary d-inline">
										<input type="checkbox" id="Saturday2" value="11" name="weekly_off[]" <?php if( in_array('11', $weekly_off)){  echo "checked"; } ?>>
										<label for="Saturday2">
										2nd Saturday
										</label>
										</div>
									</div>
									</div>
									<div class="col-md-2">
									<div class="form-group clearfix">
										<div class="icheck-primary d-inline">
										<input type="checkbox" id="Saturday2" value="12" name="weekly_off[]" <?php if( in_array('12', $weekly_off)){  echo "checked"; } ?>>
										<label for="Saturday2">
										3rd Saturday
										</label>
										</div>
									</div>
									</div>
									<div class="col-md-2">
									<div class="form-group clearfix">
										<div class="icheck-primary d-inline">
										<input type="checkbox" id="Saturday2" value="13" name="weekly_off[]" <?php if( in_array('13', $weekly_off)){  echo "checked"; } ?>>
										<label for="Saturday2">
										4th Saturday
										</label>
										</div>
									</div>
									</div>
									<div class="col-md-2">
									<div class="form-group clearfix">
										<div class="icheck-primary d-inline">
										<input type="checkbox" id="Saturday2" value="14" name="weekly_off[]" <?php if( in_array('14', $weekly_off)){  echo "checked"; } ?>>
										<label for="Saturday2">
										5th Saturday
										</label>
										</div>
									</div>
									</div>
								</div>


								<h4 class="col-md-12">Attendance Settings</h4>
								<div class="col-md-12">
									<div class="col-md-3">
									<div class="form-group clearfix">
										<div class="icheck-primary d-inline">
										<input type="checkbox" id="holidays" value="1" name="attance_setting[]" <?php if( in_array('1', $attance_setting)){  echo "checked"; } ?>>
										<label for="holidays">
											Include Company Holidays
										</label>
										</div>
									</div>
									</div>
									<div class="col-md-3">
									<div class="form-group clearfix">
										<div class="icheck-primary d-inline">
										<input type="checkbox" id="holidays1" value="2" name="attance_setting[]" <?php if( in_array('2', $attance_setting)){  echo "checked"; } ?>>
										<label for="holidays1">
											Include Weekly Off
										</label>
										</div>
									</div>
									</div>

									<div class="col-md-3">
									<div class="form-group clearfix">
										<div class="icheck-primary d-inline">
										<input type="checkbox" id="holidays2" value="3" name="attance_setting[]" <?php if( in_array('3', $attance_setting)){  echo "checked"; } ?>>
										<label for="holidays2">
											Compensation Leave
										</label>
										</div>
									</div>
									</div>
									
								</div>

								<h4 class="col-md-12">Leave Applicable</h4>
								<div class="col-md-12">
									<div class="col-md-2">
										<div class="form-group">
											<label class="control-label">Applicable</label>
											<select class="form-control" name="leave_app">
												<option value="0">Applicable Credit Limit</option>
												<option <?php if($leave_app == '1'){ echo "selected";} ?> value="1">Applicable Opening Balance</option>
											</select>
										</div>
									</div>
								</div>



								<!--------------------------------->
							</div>
							</div>
						<div class="payroll-actions">
                            <button type="button" id="payroll_prev" class="btn btn-default"><i class="fa fa-arrow-left"></i> Previous</button>
                            <span class="payroll-step-counter" id="payroll_step_counter">Step 1 of 6</span>
                          <div>

    <button type="button" id="payroll_next" class="btn btn-primary">
        Next <i class="fa fa-arrow-right"></i>
    </button>

    <button
        type="submit"
        id="payroll_save_next"
        name="submit"
        value="1"
        class="btn btn-info" onclick="
    document.getElementById('payroll_return_step').value =
        Math.min((window.payrollCurrentStep || 1) + 1, 6);
"
    >
        <i class="fa fa-save"></i>
        Save &amp; Next
    </button>

    <button
        type="submit"
        id="payroll_save"
        name="submit"
        class="btn btn-success"
        style="display:none;"
    >
        <i class="fa fa-save"></i>
        Save Payroll Settings
    </button>

</div>
						</div>
                        </div>
                      </form>  
       
                  </div>
              
              </div>
		 </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
        
        
		</section>
        
    
    
    <!-- Important Note about page -->

		<!-- /Important Note about page --> 
    
    
    <!--END TAB INFO-->
        
        
   
          </div>
        </section>
    
    
    
    <script>
function calculateWorkingHours() {

    var punchIn = document.getElementById('Punch_in').value;
    var punchOut = document.getElementById('Punch_out').value;

    if (punchIn === '' || punchOut === '') {
        document.getElementById('work_hour').value = '';
        return;
    }

    var inParts = punchIn.split(':');
    var outParts = punchOut.split(':');

    var inMinutes = (parseInt(inParts[0], 10) * 60) + parseInt(inParts[1], 10);
    var outMinutes = (parseInt(outParts[0], 10) * 60) + parseInt(outParts[1], 10);

    /* Night shift: Punch Out next day */
    if (outMinutes < inMinutes) {
        outMinutes = outMinutes + (24 * 60);
    }

    var totalMinutes = outMinutes - inMinutes;
    var hours = Math.floor(totalMinutes / 60);
    var minutes = totalMinutes % 60;

    if (hours < 10) {
        hours = '0' + hours;
    }

    if (minutes < 10) {
        minutes = '0' + minutes;
    }

    document.getElementById('work_hour').value = hours + ':' + minutes;
}

/* Edit page open hote hi existing time ka Working Hrs dikhao */
document.addEventListener('DOMContentLoaded', function () {
    calculateWorkingHours();
});
</script>
    
<!-- End : Your page Content -->
<script>
(function () {
    function byId(id) { return document.getElementById(id); }
    var currentStep = 1;
    var totalSteps = 6;

    function validateStep(stepNumber) {
        var step = document.querySelector('.payroll-step[data-step="' + stepNumber + '"]');
        if (!step) return true;
        var fields = step.querySelectorAll('input,select,textarea');
        for (var i = 0; i < fields.length; i++) {
            if (fields[i].disabled || fields[i].type === 'hidden') continue;
            if (fields[i].checkValidity && !fields[i].checkValidity()) {
                if (fields[i].reportValidity) fields[i].reportValidity();
                else {
                    alert('Please complete the required field: ' + (fields[i].name || 'field'));
                    fields[i].focus();
                }
                return false;
            }
        }
        return true;
    }

    function showStep(stepNumber) {
        if (stepNumber < 1 || stepNumber > totalSteps) return;
        currentStep = stepNumber;
		window.payrollCurrentStep = currentStep;
        var steps = document.querySelectorAll('.payroll-step');
        var tabs = document.querySelectorAll('.payroll-step-tab');
        for (var i = 0; i < steps.length; i++) {
            var stepValue = parseInt(steps[i].getAttribute('data-step'), 10);
            steps[i].className = steps[i].className.replace(/\s*active/g, '');
            if (stepValue === currentStep) steps[i].className += ' active';
        }
        for (var j = 0; j < tabs.length; j++) {
            var tabValue = parseInt(tabs[j].getAttribute('data-go-step'), 10);
            tabs[j].className = 'payroll-step-tab' + (tabValue === currentStep ? ' active' : (tabValue < currentStep ? ' done' : ''));
        }
        byId('payroll_progress_bar').style.width = ((currentStep / totalSteps) * 100) + '%';
        byId('payroll_step_counter').innerHTML = 'Step ' + currentStep + ' of ' + totalSteps;
        byId('payroll_prev').style.visibility = currentStep === 1 ? 'hidden' : 'visible';
        byId('payroll_next').style.display = currentStep === totalSteps ? 'none' : 'inline-block';
        byId('payroll_save').style.display = currentStep === totalSteps ? 'inline-block' : 'none';
		
		if (byId('payroll_save_next')) {
    byId('payroll_save_next').style.display =
        currentStep === totalSteps
            ? 'none'
            : 'inline-block';
}

        window.scrollTo(0, document.querySelector('.payroll-wizard').getBoundingClientRect().top + window.pageYOffset - 80);
    }

    var nextButton = byId('payroll_next');
    var previousButton = byId('payroll_prev');
	
	var saveNextButton = byId(
    'payroll_save_next'
);

var saveButton = byId(
    'payroll_save'
);

/*
| Save & Next:
| Current step validate hoga,
| successful save ke baad next step open hoga.
*/
if (saveNextButton) {

    saveNextButton.onclick = function (event) {

        if (!validateStep(currentStep)) {
            event.preventDefault();
            return false;
        }

        var nextStep = currentStep + 1;

        if (nextStep > totalSteps) {
            nextStep = totalSteps;
        }

        byId('payroll_return_step').value = nextStep;
    };
}

/*
| Final Save:
| Save hone ke baad final Attendance step par hi rahega.
*/
if (saveButton) {

    saveButton.onclick = function () {
        byId('payroll_return_step').value = totalSteps;
    };
}


    if (nextButton) nextButton.onclick = function () { if (validateStep(currentStep)) showStep(currentStep + 1); };
    if (previousButton) previousButton.onclick = function () { showStep(currentStep - 1); };
    var wizardTabs = document.querySelectorAll('.payroll-step-tab');
    for (var wizardIndex = 0; wizardIndex < wizardTabs.length; wizardIndex++) {
        wizardTabs[wizardIndex].onclick = function () {
            var requestedStep = parseInt(this.getAttribute('data-go-step'), 10);
            if (requestedStep <= currentStep || validateStep(currentStep)) showStep(requestedStep);
        };
    }
    function updateBranchVisibility() {
        var scope = byId('settings_level');
        var wrap = byId('branch_selector_wrap');
        var branch = byId('branch_code');
        if (!scope || !wrap || !branch) return;
        var isBranch = scope.value === 'branch';
        wrap.style.display = isBranch ? 'block' : 'none';
        branch.required = isBranch;
        if (!isBranch) branch.value = '';
    }

    var scopeSelect = byId('settings_level');
    if (scopeSelect) scopeSelect.onchange = updateBranchVisibility;
    updateBranchVisibility();

    function syncCycleMonth(typeId, monthId) {
        var typeField = byId(typeId);
        var monthField = byId(monthId);
        if (!typeField || !monthField) return;
        typeField.onchange = function () {
            if (this.value === 'calendar_year') monthField.value = '1';
            if (this.value === 'financial_year') monthField.value = '4';
        };
    }
    syncCycleMonth('payroll_year_type', 'payroll_year_start_month');
    syncCycleMonth('leave_year_type', 'leave_year_start_month');

    var loadButton = byId('load_scope_settings');
    if (loadButton) loadButton.onclick = function () {
        var scope = byId('settings_level').value;
        var branch = byId('branch_code').value;
        var fy = byId('tax_financial_year').value;
        if (scope === 'branch' && !branch) {
            alert('Please select a branch.');
            return;
        }
        if (!/^[0-9]{4}-[0-9]{2}$/.test(fy)) {
            alert('Enter financial year in YYYY-YY format, for example 2026-27.');
            return;
        }
        window.location = 'public_setting_new.php?p=1&settings_level=' + encodeURIComponent(scope) + '&branch_code=' + encodeURIComponent(branch) + '&tax_financial_year=' + encodeURIComponent(fy);
    };

    var addButtons = document.querySelectorAll('.add-slab');
    for (var i = 0; i < addButtons.length; i++) {
        addButtons[i].onclick = function () {
            var regime = this.getAttribute('data-regime');
            var table = document.querySelector('table[data-regime="' + regime + '"] tbody');
            var row = document.createElement('tr');
            row.innerHTML = '<td><input type="number" min="0" step="0.01" name="slab_' + regime + '_from[]" class="form-control" required></td>' +
                '<td><input type="number" min="0" step="0.01" name="slab_' + regime + '_to[]" class="form-control"></td>' +
                '<td><input type="number" min="0" max="100" step="0.0001" name="slab_' + regime + '_rate[]" class="form-control" required></td>' +
                '<td><button type="button" class="btn btn-danger btn-xs remove-slab"><i class="fa fa-trash"></i></button></td>';
            table.appendChild(row);
        };
    }

    document.addEventListener('click', function (event) {
        var target = event.target;
        while (target && target !== document && (!target.className || String(target.className).indexOf('remove-slab') === -1)) target = target.parentNode;
        if (target && target !== document && String(target.className).indexOf('remove-slab') !== -1) {
            var body = target.parentNode.parentNode.parentNode;
            if (body.rows.length <= 1) {
                alert('At least one slab row is required.');
                return;
            }
            target.parentNode.parentNode.parentNode.removeChild(target.parentNode.parentNode);
        }
    });

    var form = document.querySelector('form[action="public_setting_new.php"]');
    if (form) form.onsubmit = function () {
        if (byId('settings_level').value === 'branch' && !byId('branch_code').value) {
            alert('Please select a branch.');
            return false;
        }
        return confirm('Save payroll settings for the selected scope and financial year?');
    };
    var initialPayrollStep = <?php

$initialPayrollStep = isset($_GET['step'])
    ? (int) $_GET['step']
    : 1;

if (
    $initialPayrollStep < 1
    || $initialPayrollStep > 6
) {
    $initialPayrollStep = 1;
}

echo $initialPayrollStep;

?>;

showStep(initialPayrollStep);
})();
</script>
 <?php include_once("footer.php"); ?>


<?php
}

	 ?>
