<!DOCTYPE html>
<?php
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);      
include_once('chklogin.php');
/* ------------- */ include_once("salary_add_functions.php"); 	
if ($val==1){
	
if (isset($_POST['submit'])){
	$employee = selectSingleData('employee',['sno'=>$_POST['emp_sno'],'company'=>$_SESSION['company']]);
	$emp_sno = $employee['sno'];
	$bank = $employee['bank_name'];
	$account_no = $employee['acc_no'];
	$ifsc_code = $employee['ifsc_code'];
	$pf_number = $employee['pf'];
	$esi_number = $employee['esi'];
	$location = $employee['location'];
	$designation = $employee['designation'];
	$uan = $employee['uan'];
	$pan = $employee['pan'];
	$department = $employee['department'];
	
	$pf = $_POST['pf'];
	$tds = $_POST['tds']; 
	$month2 =$_POST['monthNames']; 
	
//	echo $month2; die;

	 $last_date = date('Y-m-t', strtotime(str_replace(',', ' ', $month2)));
 
	$data = [
		'name'              			=> $_POST['userid'],
		'emp_sno'              			=> $emp_sno,
		'bank'              			=> $bank,
		'account_no'        			=> $account_no,
		'ifsc_code'         			=> $ifsc_code,
		'pan_number'         			=> $pan,
		'department'         			=> $department,
		'emp_tCompensatory' 			=> $_POST['emp_tCompensatory'],
		'code'              			=> $_POST['ecode'],
		'job_type'          			=> $_POST['job'],
		'date'              			=> $last_date,
		'month'             			=> $month2,
		'basic'             			=> $_POST['basic'],
		'hra'               			=> $_POST['hra'],
		'ea'                			=> $_POST['e_all'],
		'mobile_allownce'               => $_POST['mobile_allownce'],
		'ta'                			=> $_POST['t_all'],
		'incentive'         			=> $_POST['incentive'],
		'bonus'             			=> $_POST['bonus'],
		'pss'               			=> $_POST['pss'],
		'vm'                			=> $_POST['vehicle'],
		'vm1'               			=> $_POST['vehicle1'],
		'vm2'               			=> $_POST['vehicle2'],
		'arrears'           			=> $_POST['arrears'],
		'nsbd'              			=> $_POST['nsbd'],
		'nnpl'              			=> $_POST['nnpl'],
		'npl'               			=> $_POST['npl'],
		'pf'                			=> $pf,
		'tds'               			=> $tds,
		'esi'               			=> $_POST['esi'],
		'other'             			=> $_POST['other'],
		'total_d'           			=> $_POST['total_d'],
		'nsc'               			=> $_POST['nsc'],
		'remark'            			=> $_POST['remark'],
		'gross_salary'            		=> $_POST['gross_salary'],
		'employee_pf'           		=> $_POST['employee_pf'],
		'employee_esi'            		=> $_POST['employee_esi'],
		'employer_pf'           		=> $_POST['employer_pf'],
		'employer_esi'            		=> $_POST['employer_esi'],
		'emp_welf_amt'            		=> $_POST['emp_welf_amt'],
		'emplr_welf_amt'            	=> $_POST['emplr_welf_amt'],
		'total_days_in_month'           => $_POST['total_days_in_month'],
		'total_company_working_days'    => $_POST['total_company_working_days'],
		'holidays'            			=> $_POST['holidays'],
		'tot_num_sundays'            	=> $_POST['tot_num_sundays'],
		'present_days'            		=> $_POST['present_days'],
		'deduction_days'            	=> $_POST['deduction_days'],
		'paid_leave'            		=> $_POST['paid_leave'],
		'total_overtime'            	=> $_POST['total_overtime'],
		'total_paid_days'            	=> $_POST['total_paid_days'],
		'overtime_Day'            		=> $_POST['overtime_Day'],
		'extra_punching'            	=> $_POST['extra_punching'],
		'admin_charges'            		=> $_POST['admin_charges'],
		'after_11_punch_count'          => $_POST['after_11_punch_count'],
		'short_hrs'          			=> $_POST['short_hours'],
		'location'            			=> $location,
		'designation'            		=> $designation,
		'pf_number'            			=> $pf_number,
		'esi_number'            		=> $esi_number,
		'una'            				=> $uan,
		'total_payable_salary'          => $_POST['total_payable_salary'],
		'company'           			=> $_SESSION['company']
	]; 
	
	// print_r($data);
	// Use your function to insert
	
	$insertId = insertData('salary', $data);

	
	$sid = $insertId;					
		

	$qry5p="select * from account_type where sno='14'";
	$rs5p = mysqli_query($conn,$qry5p) or die (mysqli_error($conn));
	$row5p = mysqli_fetch_assoc($rs5p);
	
	if($row5p['name'] == 'Bank'){
		$pro_type = 'debit';
	}else{
		$pro_type = 'amount';
	}	
	
	$emp_name = $employee['name'];
	$emp_code = $employee['eid'];
	// $today = date('Y-m-d');
	$today = $last_date;

	$data = [
		'salary_id' => $sid,
		'amount'    => $_POST['total_payable_salary'],
		'date'      => $today,
		'acc_type'  => $row5p['name'],
		'acc_name'  => $_POST['acc_n'],
		'sal_gen'  	=> 'individual',
		'company'   => $_SESSION['company'],
		'company_id'   => $_SESSION['company_id'],
	];
	
	

	// Insert into table using your reusable function
	$insertId = insertData('profit_loss', $data);
	
	
	
	
// Insert Into Ledger --------
$data = [
    'ref_ids'            => $sid,
    'ref_type'           => 'Expenses',
    'name'               => "Salaries and Wages",
    'date_sdate'         => $today,
    'mode_invoice'       => 'Expenses',
    'ref_no'             => "Salary for the Month of ".$month2,
    'credit'             => 0,
    'debit_payable'      => $_POST['total_payable_salary'],
    'account_for_remark' => "Salary for the Month of ".$month2,
    'crdr_cstname'       => $emp_name,
    'company_id'         => $_SESSION['company_id'],
    'company'            => $_SESSION['company']
];

$ledgerId = insertData('tbl_ledger', $data);

// Insert Into Ledger --------

	
	
	if($sid != ''){
	
	$data = [
		'b_id'          => "0",
		'eid'           => $emp_code,
		'type'          => "Salaries and Wages",
		'expenses_type' => "Expenses",
		'gst_type'      => "(CGST + SGST)",
		'emp_name'      => $emp_name,
		'emp_code'      => $emp_code,
		'rate'          => "0.000",
		'unit'          => "0",
		'amt'           => $_POST['total_payable_salary'],
		'cgst'          => "0.00",
		'cgst_amt'      => "0.00",
		'sgst'          => "0.00",
		'sgst_amt'      => "0.00",
		'igst'          => "0.00",
		'igst_amt'      => "0.00",
		'utgst'         => "0.00",
		'utgst_amt'     => "0.00",
		'percent'       => "0.00",
		'samt'          => "0.00",
		'total'         => $_POST['total_payable_salary'],
		'payment'       => "0.00",
		'tds'           => "0.00",
		'discount'      => "0.00",
		'od'            => $_POST['total_payable_salary'],
		'status'        => "Pending",
		'date'          => $today,
		'remark'        => "Salary for the Month of ".$month2,
		'approve'       => $_SESSION['user_id'],
		'voucher'       => "Salary for the Month of ".$month2,
		'company'       => $_SESSION['company'],
		'pro_service'   => "Recovery Of Shares",
		'sel_acc_t'     => "MUDS MANAGAMENT PRIVATE LIMITED",
		'ticket_id'     => "33643 A",
		'company_emp'   => "MMPL",
		'salary_id'     => $sid,
	];

	$insertId = insertData('emp_expenses', $data);
	}

	if($insertId){
	visited($_SERVER['REMOTE_ADDR'], 'Visited:Payroll/Salary Prepared', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 	


		print'<script>alert ("This Salary prepared successfully");</script>'; 
			print'<script>window.location="salary.php?p=1";</script>';
	 
	}else{
		print'<script>alert ("Please try again");</script>';   
	}
}

		
	visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Payroll/Prepare Salary Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 
		
	//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
	//---------------------------------------------------------------// 
	/* ------------- */   include_once("head.php");  /* ---------- */

	/* ------------- */   include_once("header.php"); 
	/* ---------- */
	/* ------------- */   include_once("sidebar.php");
	/* ---------- */
	
	/* ------------- */ //include_once("sal_cal.php"); 
	/* ---------- */
    //==============================================================//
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


// print_r($_POST);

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
            $emp_hlw=$rowtrans['hlw'];
            $admin_charges=$rowtrans['admin_charges'];
            $after_11_punch_in=$rowtrans['after_11_punch_in'];
			
            $salary_threshold=$rowtrans['salary_threshold'];
            $employee_percentage=$rowtrans['employee_percentage'];
        }
		
		// Standard company timing
		$min_working_hours = round((strtotime($Punch_out) - strtotime($Punch_in)) / 3600, 2); // company total hours

   	 $qryacc_t="select * from account_type";
      $rsacc_t = mysqli_query($conn,$qryacc_t) or die (mysqli_error($conn));
      $acc_t='';
	  while($rowacc_t = mysqli_fetch_assoc($rsacc_t))
      {
          $acc_t.='<option title="'.$rowacc_t['tooltip'].'" value="'.$rowacc_t['sno'].'">'.$rowacc_t['name'].'</option>';
	  }

      //========================
      // $employee_per="";
      // $qrytra="select sno, name, eid, p_type from employee where p_type !='contract' AND p_type != 'Trainee' AND p_type != 'DailyWages' AND status != 'Resigned' AND status != 'Terminated' and status != 'Absconded' AND status != '' AND company='".$_SESSION['company']."' ORDER BY name ASC";
	  
	  $qrytra = "
		SELECT sno, name, eid, p_type
		FROM employee
		WHERE p_type NOT IN ('contract', 'Trainee', 'DailyWages')
		AND status != ''
		AND company = '".$_SESSION['company']."'
		AND (
			status NOT IN ('Terminated', 'Absconded')
			OR (
				status = 'Resigned'
				AND reg_date <= DATE_SUB(CURDATE(), INTERVAL 2 MONTH)
			)
		)
		ORDER BY name ASC
		";

      $rstr = mysqli_query($conn,$qrytra) or die (mysqli_error($conn));
      $employee_per.='<option value=""> <b>----- Permanent Employee -----</b></option>';
      while($rst = mysqli_fetch_assoc($rstr)){
          $employee_per.='<option value="'.$rst['sno'].'">'.$rst['name'].' -('.$rst['eid'].')'.'</option>';
      }
      $employee_contract="";
      $qrytra="select sno, name, eid, p_type from employee where p_type ='contract' AND status != 'Resigned' AND status != 'Terminated' and status != 'Absconded' AND status != '' AND company='".$_SESSION['company']."' ORDER BY name ASC";
      $rstr = mysqli_query($conn,$qrytra) or die (mysqli_error($conn));
      $employee_contract.='<option value=""> ----- Contract Employee -----</option>';
      while($rst = mysqli_fetch_assoc($rstr)){
          $employee_contract.='<option value="'.$rst['sno'].'">'.$rst['name'].' -('.$rst['eid'].')'.'</option>';
      }

      $employee_trainee="";
      $qrytra="select sno, name, eid, p_type from employee where p_type = 'Trainee' AND status != 'Resigned' AND status != 'Terminated' and status != 'Absconded' AND status != '' AND company='".$_SESSION['company']."' ORDER BY name ASC";
      $rstr = mysqli_query($conn,$qrytra) or die (mysqli_error($conn));
      $employee_trainee.='<option value=""> ----- Trainee Employee -----</option>';
      while($rst = mysqli_fetch_assoc($rstr)){
          $employee_trainee.='<option value="'.$rst['sno'].'">'.$rst['name'].' -('.$rst['eid'].')'.'</option>';
      }  
      $employee_reg="";
      $qrytra="select sno, name, eid, p_type from employee where  status = 'Resigned' AND status != 'Terminated' AND status != '' AND company='".$_SESSION['company']."' ORDER BY name ASC";
      $rstr = mysqli_query($conn,$qrytra) or die (mysqli_error($conn));
      $employee_reg.='<option value=""> ----- Resigned Employee -----</option>';
      while($rst = mysqli_fetch_assoc($rstr)){
          $employee_reg.='<option value="'.$rst['sno'].'">'.$rst['name'].' -('.$rst['eid'].')'.'</option>';
      }
      $employee_daily="";
      $qrytra="select sno, name, eid, p_type from employee where p_type = 'DailyWages' AND status != 'Resigned' AND status != 'Terminated' AND status != '' AND company='".$_SESSION['company']."' ORDER BY name ASC";
      $rstr = mysqli_query($conn,$qrytra) or die (mysqli_error($conn));
      $employee_daily.='<option value=""> ----- Daily Wages Employee -----</option>';
      while($rst = mysqli_fetch_assoc($rstr)){
          $employee_daily.='<option value="'.$rst['sno'].'">'.$rst['name'].' -('.$rst['eid'].')'.'</option>';
      }
      //========================
      
   

	
	 
        $date_c = date('Y-m');
        $date_c2 = date('Y-m-d');
		
			$total_company_working_days = '';
			$total_comapany_holiday = '';
			$total_weekly_off = '';
		
		if(isset($_POST['submit_user'])){
			
			$month    			= $_POST['months'];
			$year     			= $_POST['years'];
			
			$salary_month_year = $year.'-'.$month;
			
			$month_name = date("F", mktime(0, 0, 0, $month, 10)); 
			$total_days_in_month = cal_days_in_month(CAL_GREGORIAN, $month, $year);
			
			$month_start_date 	= $year."-".$month."-01";
			$month_end_date		= date("Y-m-t", strtotime($month_start_date));
			$empname  			= $_POST['empname'];
			
			$employee_data = selectSingleData('employee',['sno'=>$_POST['empname'],'company'=>$_SESSION['company']]);
			// print_r($employee_data); 

			$emp_code 			= $employee_data['eid'];
			$hlw 			= $employee_data['hlw'];
			$emp_sno 			= $employee_data['sno'];
			$emp_joining_date 	= $employee_data['join_date'];
			$emp_reg_date 		= $employee_data['reg_date'];
			
			$employee_sal_setting = selectSingleData('employee_sal_setting',['emp_id'=>$emp_sno,'company_id'=>$_SESSION['company_id']]);
			
			$fixed_salary 		= $employee_sal_setting['fixed_salary'];
			$inc_extra 			= $employee_sal_setting['inc_extra'];
			$inc_late 			= $employee_sal_setting['inc_late'];
			// $ind_weekly_off 	= $employee_sal_setting['ind_weekly_off'];
			
			// if($ind_weekly_off != ''){
				// $weekly_off = $ind_weekly_off;
			// }  
			
						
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
			$holidays = getMonthlyHolidayCount($month, $year, $emp_joining_date, $emp_reg_date);
			$total_attendance		= get_attendance($emp_code,$month_start_date,$month_end_date,$late_early_deduction,$Punch_limit,$late_early_count,$attendance_mode,$Punch_in,$Punch_out,$inc_late,$inc_extra,$overtime_appl); 

				if($after_11_punch_in == 'Yes'){
			$after_11_punch_count		= get_after_11_punch_count($emp_code,$month_start_date,$month_end_date);  
				}
				else{
					$after_11_punch_count = 0;
				}
 
			$present_days = $total_attendance['present_days'];
			$total_punching_days = $total_attendance['total_punching_days'];
			$short_hours = $total_attendance['short_hours'];
			$half_days = $total_attendance['half_days'];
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
			
			$paid_leave = get_paid_leaves($conn,$emp_code,$year,$month,$cl_limit); 
			// die;
			if($employee_data['fixed_salary'] == '1'){ 
				$total_paid_days = $total_days_in_month; 
				$total_unpaid_days = $total_days_in_month - $total_paid_days;
			}else{
				$total_paid_days = $total_payable_days + $holidays + $tot_num_sundays + $paid_leave - ($after_11_punch_count * 0.5);
				$total_unpaid_days = $total_days_in_month - $total_paid_days;
			}
			
//echo $total_unpaid_days; die;
			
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
			
			$total_company_working_days = $total_days_in_month - $tot_num_sundays - $holidays;
			  
			
			if (!empty($emp_reg_date)){
				$reg_date = date('m', strtotime($emp_reg_date));
			}else{
				$reg_date = "s";
			}

			//if($reg_date == "s"){
			if(1==1){

				if($edu_all_type == '0'){
					$eAllowance = $employee_data['b_salary']*$employee_data['ea']/100;
				}else{
					$eAllowance = $employee_data['ea'];
				} 
					
				$leave 		=  get_leave($emp_code,$month_start_date,$month_end_date);
				
				
				$total_holi = 0;
				$date_c = $_POST['years']."-".$_POST['months']; //date('Y-m');
				$a_date = $_POST['years']."-".$_POST['months']."-".date('d');

				$date_c2 =date("Y-m-t", strtotime($a_date));
				$total_holiday_cnt=$working_day =0;
				$total_hr =  get_working_hr1($conn,$employee_data['eid'],$a_date);
				$year = $_POST['years'];
				$month = $_POST['months']; 

				$total_sun =  find_sun($a_date,$conn);
				//       echo $abbe;

				$total_holiday_cnt =$total_holi+$total_sun;
				$total_day = date("t", strtotime($a_date));
				$total_wk_day = $total_day - $total_holiday_cnt;
				//        -------------Working HR
				$to_time = strtotime($Punch_in);
				$from_time = strtotime($Punch_out);
				$work_min1 = round(abs($to_time - $from_time) / 60,2);
				$work_hour = $work_min1 / 60;
				$work_min = $work_min1 % 60;
				$work_hour = (int)$work_hour;
				$work_min = (int)$work_min;
				$work_hour = $work_hour.'.'.$work_min;

				$total_wk_hr 	=	$total_wk_day*$work_hour;
				$total_wk_min 	=	$total_wk_day*$work_min;

				$total_working_day = $total_hr/$work_hour;

				$total_wk_min1 = $total_wk_min / 60;
				$total_wk_min1 =(int)$total_wk_min1;

				// $total_wk_day = $total_wk_day+$total_holiday_cnt;
				$total_wk_day = $total_working_day+$total_holiday_cnt;

				$month_work_hour =$total_wk_hr+$total_wk_min1;
				
				
				//======================SALARY CALCULATION START=================//
				
				
				$gross_amount = gross_amount_without_bonus($emp_sno,$salary_month_year); 
		
				// $net_payable_amt = net_payable($emp_sno, $salary_month_year, $gross_amount, $pf_employee_amt, $esi_employee_amt);
				//======================SALARY CALCULATION END=================// 
				
				
				
				
			}else{
				$reg_date = date('F-Y', strtotime($employee_data['reg_date']));
				print'<script>alert ("Employee has resigned in the month of '.$reg_date.' . Pls prepare Salary for this  Employee before Resignation month only !!");</script>'; 
				print'<script>window.location="salary_add.php?p=1";</script>';
			}
		}
	  

	 
	 ?>
<html lang="en">
  <head>
  <style>
.form-group { text-align:left; }
</style>


  </head>
  <body>
	 
  
  <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			<li><a href="index.php">Human Resource</a></li>
            <li class="active">Prepare Salary</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Prepare Salary</h1>
		  
        </section>
  
      
      
 
      
   
      <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              
                <div id="home" onmouseover="subtract();" class="tab-pane fade in active">
                  <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow">
                      <div class="portlet-title">
                        <div class="caption">
                          <i class="fa fa-gift"></i>Prepare Salary
                        </div>
                      </div>


                      <div class="portlet-body form">
            
                      <!-- BEGIN FORM-->
                      
                    
                      <div class="form-body">
                            <div class="row">   <form method="post" action="salary_add.php?p=1" class="horizontal-form">
                              <div class="col-md-4">
                                <div class="form-group">
                                    <select name="empname" id="empname" class="form-control no-border-radius select2" required><option value="">-- Select Employee Name --</option>
                                        <?php echo $employee_per; ?>
                                        <?php echo $employee_contract; ?>
                                        <?php echo $employee_trainee; ?>
                                        <?php //echo $employee_reg; ?>
                                        <?php //echo $employee_daily; ?>
                                    </select>
                                
                                </div>
                              </div>
                                 <div class="col-md-4">
                                <div class="form-group">
                                    <!--<label class="col-md-12">Select Salary Month</label>-->
                                   
									  <select class="form-control select2" name="months"  required="">
										<option value="%%">-Months Name-</option>
																<?php 
																 
										  for($i=1;$i<=12;$i++) {
										  $monthName = date('F', mktime(0, 0, 0, $i, 10));
										  if($i == date('m')-1) { $a='selected';} else { $a=''; }
										  $m_val =sprintf("%02d", $i);
										echo "<option $a value='$m_val'>$monthName</option>";
											} ?>
									  </select>
                                    
			    				<!--<input type="text" name="myDate" id="myDate" class="form-control no-border-radius monthYearPicker" placeholder="Select Salary Month" autocomplete="off" required>-->
 
                                    </div>
                            </div> 
                                 <div class="col-md-4">
                                <div class="form-group">
                                    <!--<label class="col-md-12">Select Salary Month</label>-->
                                   
									   <select class="form-control select2" name="years" required="">
                                           <?php echo generateYearOptions(); ?>
                                        </select>
                                    
			    				<!--<input type="text" name="myDate" id="myDate" class="form-control no-border-radius monthYearPicker" placeholder="Select Salary Month" autocomplete="off" required>-->
 
                                    </div>
                            </div> 
                              <!--/span-->
         
                        <!-----Submit Botton-->                      
									
									<div class="form-group col-md-4">
			    						<input type="submit" name="submit_user" value="Submit" class="btn btn-primary btn-block">
			    					</div>
			
<!------Second Form----->						
                            
						</form>
                                <div class="clearfix"></div>
                      <?php $e_tds_set =$employee_data['e_tds_set'];
                      $actual_rent_paid_date =$employee_data['actual_rent_paid_date'];
                      if($actual_rent_paid_date){
                        $actual_rent_paid_date = $actual_rent_paid_date;
                      }else{
                        $actual_rent_paid_date = 0;
                      }
                      // echo "abc";
                      // print_r($employee_data);

                      if($actual_rent_paid_date>4){
                         // $tds_time = $actual_rent_paid_date-4;
                          $tds_time = 16-$actual_rent_paid_date;
                        }else{
                        //   $tds_time = 16-$actual_rent_paid_date;
                           $tds_time = 4-$actual_rent_paid_date;
                        }
                        $incentive =$arrears=$pss=$other_deduction=0;
                        $emp_id =$employee_data['sno'];
                         $aaa="sal_month like '%" . $date_c . "%'";
                     $qrytrans="select * from `salary_extra_val` where emp_sno='".$emp_id."' and $aaa";              
                    $rstr = mysqli_query($conn,$qrytrans) or die (mysqli_error($conn));
                    while($rowtrans = mysqli_fetch_assoc($rstr))
                      {
                        $incentive = $rowtrans['incentive']; 
                        $arrears = $rowtrans['arrears']; 
                        $pss = $rowtrans['pss']; 
                        $other_deduction = $rowtrans['other_deduction']; 

                      }
                        ?>
				<style>
				.la_sty{
					font-weight: 400;
					padding-right: 10px;
				}
				</style>
				
		<form method="post" action="salary_add.php?p=1" class="horizontal-form" style="padding-top: 18px;">
			<div class="form-body">
				<div class="row">
					<div class="col-md-3">
						<div class="form-group">
							<label class="la_sty">Name : </label><?php echo $employee_data['name']; ?>
							<input type="hidden" name="userid" id="userid" class="form-control no-border-radius" readonly="true" placeholder="Employee Name" value="<?php echo $employee_data['name']; ?>" required>
						</div>                              
					</div>                
                        
					<div class="col-md-3">                    
						<div class="form-group">                         
							<label class="la_sty">Employee Code: </label><?php echo $employee_data['eid']; ?>
							<input type="hidden" name="ecode" id="ecode" class="form-control no-border-radius" readonly="true" placeholder="Employee Code" value="<?php echo $employee_data['eid']; ?>" required />
							<input type="hidden" name="emp_sno" id="emp_sno" class="form-control no-border-radius" readonly="true" value="<?php echo $emp_sno; ?>" required />
						</div>                              
					</div>

					<div class="col-md-3">                    
						<div class="form-group">                         
							<label class="la_sty">Employee Company: </label><?php echo $employee_data['company_name']; ?>
						</div>                              
					</div>						
					
					<div class="col-md-3">                    
						<div class="form-group">                         
							<label class="la_sty">Designation: </label><?php echo $employee_data['designation']; ?>
						</div>                              
					</div>	
					
					
					
					<div class="col-md-3">
						<div class="form-group">
							<label class="la_sty">Job Type: </label>
							<?php echo $employee_data['p_type']; ?>
							<input type="hidden" name="job" id="job" class="form-control no-border-radius" readonly="true" placeholder="Job Type" value="<?php echo $employee_data['p_type']; ?>" required />

						</div>
					</div> 	
                            
                            <!-----Span-->
<!--- Calculate date from joining ------>
<?php
$jDate = $employee_data['join_date'];

$JoingDate = !empty($employee_data['join_date']) ? strtotime($employee_data['join_date']) : null;
$reg_date  = !empty($employee_data['reg_date'])  ? strtotime($employee_data['reg_date'])  : null;

// print_r($reg_date);  
// die;
$reg_date1=date("Y-F",$reg_date);
$JoingDateName=date("d",$JoingDate);
$JoingMonthName=date("F",$JoingDate);
$JoingMonthName1=date("Y-F",$JoingDate);
$day_before = date( 'Y-m-d', strtotime( $jDate . ' -1 day' ) );
$day_first = date( 'Y-m-01', strtotime( $jDate ) );





?> 

<!-----Calculate date from joining #END ------>
                            
                            
					<div class="col-md-3">
						<div class="form-group" style="    margin-bottom: 20PX;">
							<label class="la_sty">Month:</label> <?php echo $month_name; ?>,<?php echo $year; ?>
							<input type="hidden" class="form-control" name="monthNames" value="<?php echo $month_name; ?>,<?php echo $year; ?>" readonly="" />
							<input type="hidden" class="form-control" value="<?php echo $year; ?>" readonly="" />
						</div>
					</div> 
					
					<div class="col-md-3">
						<div class="form-group">
							<label class="la_sty">Basic Salary: </label><?php echo $employee_data['b_salary']; ?>
							<input type="hidden" name="basic" id="basic" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" readonly="true" title="Basic Salary" placeholder="Basic Salary" value="<?php echo sprintf("%.2f",$employee_data['b_salary']); ?>" required />
						</div>                              
					</div>


                            
					<div class="col-md-3">
						<div class="form-group">
							<label class="la_sty">HRA : </label>
							<?php 
								$con_d_q1=0;
								$emp_id = $employee_data['sno']; 
								$hra = $employee_data['hra'];
								$b_salary_12 =$employee_data['b_salary']*12;
								$basicSalary_1 = $employee_data['b_salary'];
								if($hra_type == '0'){
									$con_d1 = $b_salary_12*$employee_data['hra']/100; 
								}else{
									$con_d1 = $employee_data['hra']; 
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
									echo   $hr_val1 =sprintf ("%.2f", $hr_val/12 );
								}else{
									echo $hr_val1 = $hr_val;
								}
							?>
							<input type="hidden" name="hra" id="hra" class="form-control no-border-radius" readonly="true" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" title="HRA (House Rent Allowance)" value="<?php echo $hr_val1; ?>" required>
						</div>
					</div>
								
					<div class="col-md-3">
						<div class="form-group">
							<label class="la_sty">Transport Allowance :</label><?php echo $employee_data['ta']; ?>
							<input type="hidden" name="t_all" id="t_all" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" readonly="true" title="Transport Allowance" value="<?php echo $employee_data['ta']; ?>" required>
						</div>
					</div>

					<div class="col-md-3">
						<div class="form-group">
							<label class="la_sty">Education allowance :</label><?php echo $eall=$eAllowance; ?>
							<input type="hidden" name="e_all" id="e_all" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" readonly="true" title="Education allowance" value="<?php echo sprintf("%.2f",$eAllowance); ?>" required>
						</div>
					</div>
					
					<div class="col-md-3">
						<div class="form-group">
							<label class="la_sty">Medical Allowance :</label><?php echo sprintf ("%.2f", $employee_data['emp_tBouns'] ); ?>
							<input type="hidden" step="0.01" name="bonus"  value="<?php echo $employee_data['emp_tBouns']; ?>" readonly="" id="bonus" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" placeholder="Medical Allowance" autocomplete="off" required>
						</div>
					</div>
							   
					<div class="col-md-3">
						<div class="form-group">
							<label class="la_sty">Mobile Allowance :</label><?php echo sprintf ("%.2f", $employee_data['mobile_allownce'] ); ?>
							<input type="hidden" step="0.01" name="mobile_allownce"  value="<?php echo $employee_data['mobile_allownce'] ? $employee_data['mobile_allownce'] : 0; ?>" readonly="" id="mobile_allownce" class="form-control no-border-radius"  placeholder="Mobile Allowance" autocomplete="off" >
						</div>
					</div>
							   
							   
					<div class="col-md-3">
						<div class="form-group">
							<label class="la_sty">Advance Bonus:</label><?php echo $employee_data['emp_tVehicle_maintenance1']; ?>
							<input type="hidden" step="0.01" name="vehicle1"  value="<?php echo $employee_data['emp_tVehicle_maintenance1']; ?>" readonly="" id="vehicle1" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" placeholder="Special Allowance" required>
						</div>
					</div>
					<div class="col-md-3">
						<div class="form-group">
							<label class="la_sty">Insurance:</label><?php echo $employee_data['emp_tVehicle_maintenance2']; ?>
							<input type="hidden" step="0.01" name="vehicle2"  value="<?php echo $employee_data['emp_tVehicle_maintenance2']; ?>" readonly="" id="vehicle2" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" placeholder="Special Allowance" required>
						</div>
					</div>
					<div class="col-md-3">
						<div class="form-group">
							<label class="la_sty">Other Allowance:</label><?php echo $employee_data['emp_tVehicle_maintenance']; ?>
							<input type="hidden" step="0.01" name="vehicle"  value="<?php echo $employee_data['emp_tVehicle_maintenance']; ?>" readonly="" id="vehicle" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" placeholder="Special Allowance" required>
						</div>
					</div>
					<div class="col-md-3">
						<div class="form-group">
							<label class="la_sty">Statutory Bonus:</label><?php echo $employee_data['emp_tCompensatory']; ?>
							<input type="hidden" step="0.01" name="emp_tCompensatory"  value="<?php echo $employee_data['emp_tCompensatory']; ?>" readonly="" id="emp_tCompensatory" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" placeholder="Compensatory" >
						</div>
					</div>
					
					
					
					<div class="col-md-3">
						<div class="form-group">
							<label class="la_sty">Gross Salary:</label><?php echo $gross_amount; ?>
							<input type="hidden" step="0.01" name="gross_salary"  value="<?php echo $gross_amount; ?>" readonly="" id="gross_salary" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" > 
						</div>
					</div>
					
					<div class="clearfix"></div> 
					
					
					<div class="col-md-3">
						<div class="form-group">
							<label class="la_sty">PF Employee Amount : </label>
							<?php
								$per_day_amt = $gross_amount/$total_days_in_month;
								$net_payable_amt = round($total_paid_days * $per_day_amt,2);
								// echo $net_payable_amt;
								// echo $gross_amount;
								$total_sal_deds = 0;
								if($include_pf == '1'){
									$pf_employee_amt = pf_employee_amount($emp_sno,$salary_month_year,$gross_amount); 
									$per_day_emp_pf = $pf_employee_amt/$total_days_in_month;
									$pf_employee_amt = round($total_paid_days * $per_day_emp_pf,2);
									$pf_employee_amt =  round($pf_employee_amt,2);
									
									$total_sal_deds += $pf_employee_amt;
								}else{
									$pf_employee_amt =  "0.00";
								} echo $pf_employee_amt;
							?>
							<input type="hidden" step="0.01" name="employee_pf" id="employee_pf" value="<?php  echo $pf_employee_amt?>" readonly=""  class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off"  >
						</div>
					</div> 
					
					<div class="col-md-3">
						<div class="form-group">
							<label class="la_sty">ESI Employee Amount : </label>
							<?php 
								if($include_esi == '1'){
									$qry_t11 = "SELECT total_sal,b_salary FROM employee WHERE sno='$emp_sno'";
					$rs_t11 = mysqli_query($conn, $qry_t11);
					$row_t11 = mysqli_fetch_assoc($rs_t11);

					$gross_salary_tot11 = (float)$row_t11['total_sal'];
					

					if ($total_days_in_month > 0) {
						$per_day_amount11 = round($gross_salary_tot11 / $total_days_in_month, 2);
						
					} else {
						$per_day_amount11 = 0;
		
					}
					//echo $per_day_amount;
					 $this_employee_month_amt_gr = $total_paid_days * $per_day_amount11;
					 
								  //$esi_employee_amount = esi_employee_amount($emp_sno,$salary_month_year,$gross_amount); 
								  $esi_employee_amount = esi_employee_amount($emp_sno,$salary_month_year,$this_employee_month_amt_gr); 
								  $esi_employee_amount = round($esi_employee_amount,2);
								  $total_sal_deds += $esi_employee_amount; 
								} else {
								  $esi_employee_amount = $esi_employee_amount = "0.00";
								}
								echo $esi_employee_amount;
							?>
							<input type="hidden" step="0.01" name="employee_esi"  value="<?php echo $esi_employee_amount ;?>" readonly="" id="employee_esi" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" >
						</div>
					</div>
					
					
					<div class="col-md-3">
						<div class="form-group">
							<label class="la_sty">PF Employer Amount : </label>
							<?php
								
								$total_sal_deds = 0;
								if($include_pf == '1'){
									$pf_employer_amt = pf_employer_amount($emp_sno,$salary_month_year,$gross_amount); 
									$per_day_empr_pf = $pf_employer_amt/$total_days_in_month;
									$pf_employer_amt = round($total_paid_days * $per_day_empr_pf,2);
									$pf_employer_amt =  round($pf_employer_amt,2);
									$total_sal_deds += $pf_employer_amt;
								}else{
									$pf_employer_amt =  "0.00";
								} echo $pf_employer_amt;
							?>
							<input type="hidden" step="0.01" name="employer_pf" id="employer_pf" value="<?php  echo $pf_employer_amt?>" readonly=""  class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off"  >
						</div>
					</div> 
					
					<div class="col-md-3">
						<div class="form-group">
							<label class="la_sty">ESI Employer Amount : </label>
							<?php 
								if($include_esi == '1'){
									$qry_t11 = "SELECT total_sal,b_salary FROM employee WHERE sno='$emp_sno'";
					$rs_t11 = mysqli_query($conn, $qry_t11);
					$row_t11 = mysqli_fetch_assoc($rs_t11);

					$gross_salary_tot11 = (float)$row_t11['total_sal'];
					

					if ($total_days_in_month > 0) {
						$per_day_amount11 = round($gross_salary_tot11 / $total_days_in_month, 2);
						
					} else {
						$per_day_amount11 = 0;
		
					}
					//echo $per_day_amount;
					 $this_employee_month_amt_gr = $total_paid_days * $per_day_amount11;
					 
								  $esi_employer_amount = esi_employer_amount($emp_sno,$salary_month_year,$this_employee_month_amt_gr); 
								  $esi_employer_amount = round($esi_employer_amount,2);
								  $total_sal_deds += $esi_employer_amount; 
								} else {
								  $esi_employer_amount = $esi_employer_amount = "0.00";
								}
								echo $esi_employer_amount;
							?>
							<input type="hidden" step="0.01" name="employer_esi"  value="<?php echo $esi_employer_amount ;?>" readonly="" id="employer_esi" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" >
						</div>
					</div>
					<div class="clearfix"></div> 
					
					
					<?php 
					//new 
					
					$qry_t = "SELECT total_sal,b_salary FROM employee WHERE sno='$emp_sno'";
					$rs_t = mysqli_query($conn, $qry_t);
					$row_t = mysqli_fetch_assoc($rs_t);

					$gross_salary_tot = (float)$row_t['total_sal'];
					$basic_salary_tot = (float)$row_t['b_salary'];

					if ($total_days_in_month > 0) {
						$per_day_amount = round($gross_salary_tot / $total_days_in_month, 2);
						$per_day_basic_amount = round($basic_salary_tot / $total_days_in_month, 2);
					} else {
						$per_day_amount = 0;
						$per_day_basic_amount = 0;
					}
					//echo $per_day_amount;
					 $this_employee_month_amt = $total_paid_days * $per_day_amount;
					  $this_employee_month_basic_amt = $total_paid_days * $per_day_basic_amount;
					 // echo $salary_threshold;
					 // echo $employee_percentage;
					 
					?>
					<div class="col-md-3">
						<div class="form-group">
							<label class="la_sty">Employee State Labour Welfare Fund :</label>
							<?php 
								//$hlw = 'Yes';
								// if($hlw == 'Yes'){
								  // if ($this_employee_month_amt > $salary_threshold) {
								// $emp_welf_amt = $emp_welf_amt/$total_days_in_month;
									// $emp_welf_amt = round($total_paid_days * $emp_welf_amt,2);
								// }
								// else{
									 // $emp_welf_amt = round(($this_employee_month_amt * $employee_percentage) / 100, 2);
								// }
								// }
								// else{
									 // $emp_welf_amt = 0;
								// }
?>
								<span id="emp_welf_amt_text"><?php echo number_format($emp_welf_amt,2); ?></span>
							<input type="hidden" step="0.01" name="emp_welf_amt"  value="<?php echo $emp_welf_amt ;?>" readonly="" id="emp_welf_amt" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" >
							
							<input type="hidden"  value="<?php echo $emp_welf_amt ;?>" readonly="" id="emp_welf_amt" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" >
							
							
						</div>
					</div>
					
					<div class="col-md-3">
						<div class="form-group">
							<label class="la_sty">Employer State Labour Welfare Fund:</label>
							<?php 
							
							// if ($this_employee_month_amt > $salary_threshold) {
								// $emplr_welf_amt = $emplr_welf_amt/$total_days_in_month;
									// $emplr_welf_amt = round($total_paid_days * $emplr_welf_amt,2);
							// }
							// else{
								// $employer_percentage = $employee_percentage*2;
							// $emplr_welf_amt = round(($this_employee_month_amt * $employer_percentage) / 100, 2);
							// }
							
							
									?>
								<span id="emplr_welf_amt_text"><?php echo number_format($emplr_welf_amt,2); ?></span>
							<input type="hidden" step="0.01" name="emplr_welf_amt"  value="<?php echo $emplr_welf_amt ;?>" readonly="" id="emplr_welf_amt" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" >
						</div>
					</div>
					
					<div class="col-md-3">
						<div class="form-group">
							<label class="la_sty">Admin Charges :</label>
							<?php 
							//$this_employee_month_basic_amt
								if($include_pf == '1'){
								$admin_charges = round(($this_employee_month_basic_amt * $admin_charges) / 100, 2);
							}else{
								$admin_charges = 0.00;
							}
								echo $admin_charges;
							?>
							<input type="hidden" step="0.01" name="admin_charges"  value="<?php echo $admin_charges ;?>" readonly="" id="admin_charges" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" autocomplete="off" >
						</div>
					</div>
					
					<div class="clearfix"></div> 
					
					<?php if($employee_data['fixed_salary'] == '1' || strtolower($atten_set) == 'no'){?>
					 <div class="col-md-3">
						<div class="form-group">
							<label >Fixed Salary </label> 
						</div>
					</div>
					<?php }else{?>
							
					 <div class="col-md-3">
						<div class="form-group">
							<label >Total Month Days : <?= $total_days_in_month ?></label> 
							<input type="hidden" name="total_days_in_month" value="<?= $total_days_in_month?>" id="total_days_in_month">
						</div>
					</div>
					 <div class="col-md-3">
						<div class="form-group">
							<label >Total Working Days Company : <?= $total_company_working_days ?></label> 
							<input type="hidden" name="total_company_working_days" value="<?= $total_company_working_days?>" id="total_company_working_days">
						</div>
					</div>
					
					 <div class="col-md-3">
						<div class="form-group">
							<label >Total Company Holidays : <?= $holidays ?></label>  
							<input type="hidden" name="holidays" value="<?= $holidays?>" id="holidays">
						</div>
					</div>
					
					 <div class="col-md-3">
						<div class="form-group">
							<label >Total Weekly Off : <?= $tot_num_sundays ?></label>  
							<input type="hidden" name="tot_num_sundays" value="<?= $tot_num_sundays?>" id="tot_num_sundays">
						</div>
					</div>
					
					<?php if($present_days < $total_punching_days){?>
					
					 <div class="col-md-3">
						<div class="form-group">
						
						<label >Total Punching : <?= $total_punching_days;?></label> 
						
						
						</div>
					</div> 						
					<?php }?>
					
					 <div class="col-md-3">
						<div class="form-group">
							<?php 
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
							?>
							<label >Total Attendance : 
							
							<?= $total_punching?>
							
							</label>  
							

							<input type="hidden" name="present_days" value="<?= $total_punching ?>" id="present_days">
							
							<input type="hidden" name="extra_punching" value="<?= $extra_punching ?>" id="extra_punching">
						</div>
					</div> 
					<?php 
						if($extra_punching > 0){
					?>
					 <div class="col-md-3">
						<div class="form-group">
							<label >Extra Punching Days: <?= $extra_punching?></label>  
						</div>
					</div>
					<?php }?>
					 <?php if($short_hours > 0){?>
					 <div class="col-md-3">
						<div class="form-group">
						<?php $short_days = $short_hours/$min_working_hours;?>
							<label >Short Punching Days : <?= round($short_days,2)?> (<?= round($short_hours,2)?> Hrs.)</label>  
							<input type="hidden" name="short_hours" value="<?= $short_hours?>" id="short_hours">
						</div>
					</div>
					 <?php }?>
					
					 <div class="col-md-3">
						<div class="form-group">
							<label >Late Punching Days(After Relaxation) : <?= $deduction_days?>(<?= $late_count?>)</label>  
							<input type="hidden" name="deduction_days" value="<?= $deduction_days?>" id="deduction_days">
						</div>
					</div>
					
					
					 <div class="col-md-3">
						<div class="form-group">
						
							<label >Late Punching Days(After 11 AM) : <?= $after_11_punch_count * 0.5?>(<?= $after_11_punch_count?>)</label>  
							<input type="hidden" name="after_11_punch_count" value="<?= $after_11_punch_count?>" id="after_11_punch_count">
							
						</div>
					</div>   
					
					 <div class="col-md-3">
						<div class="form-group">
							<label >Approved Paid Leave : <?= $paid_leave?></label>  
							<input type="hidden" name="paid_leave" value="<?= $paid_leave?>" id="paid_leave">
						</div>
					</div>
					
					 <div class="col-md-3">
						<div class="form-group">
							
							<label >Over Time Paid Days : <?= $overtime_Day ? $overtime_Day : 0?> (<?= $total_overtime?> Hours)</label>   
							<input type="hidden" name="total_overtime" value="<?= $total_overtime?>" id="total_overtime">
							<input type="hidden" name="overtime_Day" value="<?= $overtime_Day?>" id="overtime_Day">
						</div>
					</div>
					<?php }?> 
					<!-- 
					 <div class="col-md-3">
						<div class="form-group">
							<label >Leave without Pays : <?= $total_unpaid_days  ?></label> 
						</div>
					</div>
					--> 
					
					<?php 
					$short_hrs = $employee_data['short_hrs'];
					if($short_hrs == 'No'){
					$total_paid_days = 	(float)$total_paid_days + (float)$short_days;
					
					$total_unpaid_days = (float)$total_unpaid_days - (float)$short_days;
					}
					$total_unpaid_days = round($total_unpaid_days,2);
					
					 
					// echo $total_unpaid_days;
					// echo round($short_days); 
					
					?>
					<input type="hidden" step="0.01" max="31" name="nnpl" id="nnpl" class="form-control no-border-radius" placeholder="Number of No Paid Leaves" onkeyup="divide();multiply();sum();subtract();" value="<?php echo $total_unpaid_days; ?>" autocomplete="off" required>
					<?php
						$total_paid_days = round($total_paid_days,2);
					
					?>
					<input type="hidden" step="0.01" max="31" name="total_paid_days" id="total_paid_days" class="form-control no-border-radius" placeholder="Number of Paid Days" onkeyup="divide();multiply();sum();subtract();" value="<?php echo $total_paid_days; ?>" autocomplete="off" required> 
			    					</div>
                          </div>
                           
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Total Salary Days :</label> 
                                    <?php echo $total_paid_days;?>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label >No Paid Leaves :</label> 
                                     <?php echo $total_unpaid_days; ?>
                                </div>
                            </div>
							
							
                            <div class="clearfix"></div>
                          
								<?php
									if(isset($_POST['months'])){
										$sel_date = date($_POST['years'].'-'.$_POST['months'].'-d', strtotime('last day of last month'));
									} else {
										$sel_date = date('Y-m-d');
									}
								?>


								<input type="hidden" name="p_date" id="s_date_id" class="form-control no-border-radius" value="<?=$sel_date; ?>" placeholder="Select Date" autocomplete="off" required >
			    					
                             
                    
                              <div class="col-md-3">
                                <div class="form-group">
										<label>Incentive</label>
                                        <input type="number" step="0.01" name="incentive" value="<?php if($incentive>0){ echo $incentive; } ?>" id="incentive" class="form-control no-border-radius lwf-extra incentive" onkeyup="divide();multiply();sum();subtract();" placeholder="Incentive" autocomplete="off" required>
			    					</div>
                              </div> 

                              <div class="col-md-3">
                                <div class="form-group">
										<label>Performance Sharing Scheme</label>
			    						<input type="number" step="0.01" name="pss"  value="<?php echo $pss;?>" id="pss" class="form-control no-border-radius lwf-extra pss" onkeyup="divide();multiply();sum();subtract();" placeholder="Performance Sharing Scheme" autocomplete="off" required>
			    					</div>
                               </div>  <!-----Span-->
									
							                 <div class="col-md-3">
                                <div class="form-group">
										<label>Arrears</label>
			    						<input type="number" step="0.01"  value="<?php echo $arrears;?>" name="arrears" id="arrears" class="form-control no-border-radius lwf-extra arrears" onkeyup="divide();multiply();sum();subtract();" placeholder="Arrears" autocomplete="off" required>
			    					</div>
                                </div>
								
					
		<input type="hidden" id="prorated_gross_salary" value="<?php echo round($this_employee_month_amt,2); ?>">
		<input type="hidden" id="final_gross_salary" name="final_gross_salary">
		<input type="hidden" id="hlw" value="<?php echo $hlw; ?>">
		<input type="hidden" id="salary_threshold" value="<?php echo $salary_threshold; ?>">
		<input type="hidden" id="max_emp_welf_amt" value="<?php echo $emp_welf_amt; ?>">
		<input type="hidden" id="max_emplr_welf_amt" value="<?php echo $emplr_welf_amt; ?>">
		<input type="hidden" id="employee_percentage" value="<?php echo $employee_percentage; ?>">
		<input type="hidden" id="total_days_in_month" value="<?php echo $total_days_in_month; ?>">
		<input type="hidden" id="total_paid_days" value="<?php echo $total_paid_days; ?>">
		<input type="hidden" id="fixed_emp_welf_amt" value="<?php echo $emp_welf_amt; ?>">
		<input type="hidden" id="fixed_emplr_welf_amt" value="<?php echo $emplr_welf_amt; ?>">

								<?php
									$pf_net_val = "0";
									$e_esi_setting = $employee_data['e_esi_setting'] ? $employee_data['e_esi_setting'] : '';
								?>
                                                
									<input type="hidden" step="0.01" max="100"  value="<?php echo $pf_net_val;?>" name="pf" id="pf" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();add();" placeholder="PF Deduction %" autocomplete="off" readonly="">
			    				
												<?php
                                                       
													  // echo $e_esi_setting
													if($e_esi_setting == '1')  {
													   if($esi_setting == 'Yes') {
															$esi_max_d = $esi;
														   if($esi_condition=='condition2'){
																 $total_sal1 =$basicSalary_1; 
																$esi_net_val = $total_sal1*$esi_per/100;
															}else{
																$total_sal1 =$basicSalary_1;
																if($total_sal>$esi_max_d){
																	$total_sal1 = 0;
																}
																$esi_net_val = $total_sal1*$esi_per/100;
															}
															 $esi_net_val = sprintf ("%.2f", $esi_net_val );
														}
													}
													
                                                ?>
								<input type="hidden" step="0.01" name="esi"  value="<?php echo $esi_net_val ? $esi_net_val : 0.00; ?>" id="esi" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();add();" autocomplete="off" placeholder="ESI Deduction" readonly="">
  					
              
                            
                            
                            	 <div class="col-md-3">
                                <div class="form-group">
                                     <?php 
          $tds_net_val=$net_tds_net=0; 
              if($e_tds_set =='Yes') {                                              
            
                    $qry5ddc ="select * from individual_setting where ser_type='80c' and company_id='".$_SESSION['company_id']."' and emp_id ='".$emp_id."' ";	
                    $rs5ddc = mysqli_query($conn,$qry5ddc) or die (mysqli_error($conn));
                    while ($row_data = mysqli_fetch_array($rs5ddc)) {
                         $total_80c+=$row_data['val_name'];
                    }
                    $qry5ddc ="select * from individual_setting where ser_type='80d' and company_id='".$_SESSION['company_id']."' and emp_id ='".$emp_id."' ";	
                    $rs5ddc = mysqli_query($conn,$qry5ddc) or die (mysqli_error($conn));
                    while ($row_data = mysqli_fetch_array($rs5ddc)) {
                         $total_80d+=$row_data['val_name'];
                    }
                    $qry5ddc ="select * from individual_setting where ser_type='80d1' and company_id='".$_SESSION['company_id']."' and emp_id ='".$emp_id."' ";	
                    $rs5ddc = mysqli_query($conn,$qry5ddc) or die (mysqli_error($conn));
                    while ($row_data = mysqli_fetch_array($rs5ddc)) {
                        $total_80d1+=$row_data['val_name'];  
                        } 
                    $qry5ddc ="select sum(val_name) as tol_val_d2 from individual_setting where ser_type='80ee' and company_id='".$_SESSION['company_id']."' and emp_id ='".$emp_id."' ";	
                    $rs5ddc = mysqli_query($conn,$qry5ddc) or die (mysqli_error($conn));
                    while ($row_data = mysqli_fetch_array($rs5ddc)) {
                        $total_80ee=$row_data['tol_val_d2'];
                    }
                        
                    if($tds_set == 'Yes') {
                        if($employee_data['total_sal']>0){   
//                                                         echo $total_gross = $employee_data['total_sal']*12; //echo"KKR :";
                            $tBouns =sprintf ("%.2f", $employee_data['emp_tBouns']);
                    $tVehicle_maintenance =sprintf ("%.2f", $employee_data['emp_tVehicle_maintenance']);
                    $tVehicle_maintenance1 =sprintf ("%.2f", $employee_data['emp_tVehicle_maintenance1']);
                    $tVehicle_maintenance2 =sprintf ("%.2f", $employee_data['emp_tVehicle_maintenance2']);
                    $tCompensatory =sprintf ("%.2f", $employee_data['emp_tCompensatory']);
                    $hra =$employee_data['hra'];//$_POST['empname'];
                    $ta =$employee_data['ta'];
                    if($edu_all_type == '0'){
                        $ea =$basicSalary_1*$employee_data['ea']/100;
                      } else {
                        $ea = $employee_data['ea'];
                      }
                    
                    $ea =sprintf ("%.2f", $ea);
//                                                        echo "<pre>$basicSalary_1 KKR1 $con_d_q1 KKR2 $tBouns KKR3 $tVehicle_maintenance KKR4 $tCompensatory KKR5 $ea KKR6 $ta KKR</pre>";
               $total_sal =$basicSalary_1+$con_d_q1+$tBouns+$tVehicle_maintenance+$tVehicle_maintenance1+$tVehicle_maintenance2+$tCompensatory+$ea+$ta;
              $total_gross =  $total_sal*12;  
            $hr_80c=  min(array($total_80c,$max_c));    
            $hr_80d=  min(array($total_80d,$max_d));    
            $hr_80d1=  min(array($total_80d1,$max_d1)); 
             $hr_80ee=  min(array($total_80ee,$max_ee));   
//           echo "<pre>$hr_80c KKR1 $hr_80d KKR2 $hr_80d1 KKR3 $hr_val </pre>";
             $to_val_e= $hr_80c+$hr_80d+$hr_80d1+$hr_80ee+$hr_val+$annual_de;
//           echo "RRW";
             $total_g_Va = $total_gross-$to_val_e;                                           
//           $tds_max_val=$total_g_Va-250000;                                                          
                                                      
                                                }
                                            }
                                             if($e_tds_set == 'Yes') {
                                                    if($tds_set == 'Yes') {
                                                         $tds_max_val=$total_g_Va-250000;  
                                                        if($tds_max_val>0) {
                                                            if($employee_data['total_sal']>0){                                       
                                                                if($tds_max_val>750000){
                                                                    $tds_net_val = $tds_max_val*30/100;
                                                                }elseif($tds_max_val>250000){
                                                                     $tds_net_val = $tds_max_val*20/100;
                                                                }else{
                                                                    $tds_net_val = $tds_max_val*5/100; 
                                                                } 
                                                            }
                                                        }
                                                    }
                                                $education_css_val =$tds_net_val*$education_css/100;                                       
                                                }
//                                            echo $tds_net_val; echo "KKR";
//                                           echo  $education_css_val ;//=$tds_net_val*$education_css/100; 
//                                            $education_css_val = sprintf ("%.2f", $education_css_val );
                                            $net_tds_net = $tds_net_val+$education_css_val;
//                                            echo $tds_time;
                                           $net_tds_net = $net_tds_net/$tds_time;
                                            $net_tds_net = sprintf ("%.2f", $net_tds_net );
                                          }
                                        ?>
										<label>TDS / Tax Deduction  </label>

                    
										<?php if($employee_data['p_type'] == 'Contract'){ ?>
											<!--
                      <input type="number" step="0.01" max="100"  value="<?php echo ($employee_data['tds_percentage']/100)*$employee_data['total_sal']; ?>" name="tds" id="tds" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();add();" placeholder="TDS / Tax Deduction %" autocomplete="off" readonly="">
                      -->
                      
											<input type="number" step="0.01" max="100"  value="0" name="tds" id="tds" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();add();" placeholder="TDS / Tax Deduction %" autocomplete="off" readonly="">
                    
										<?php } else { ?>
                      
											<input type="number" step="0.01" max="100"  value="<?php echo $net_tds_net; ?>" name="tds" id="tds" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();add();" placeholder="TDS / Tax Deduction %" autocomplete="off" readonly="">
                      
										<?php } ?>
			    					</div>
                                       </div>  <!-----Span-->
                                     
									 <div class="col-md-3">
                                <div class="form-group">
										<label>Other Deduction <?php // echo sprintf ("%.2f", $annual_de/12);?></label>
                                        <input type="number" step="0.01" name="other"  value="<?php echo $other_deduction; ?>" id="other" class="form-control no-border-radius" onkeyup="divide();multiply();sum();subtract();" placeholder="Other Deduction" autocomplete="off" >
			    					</div>
                           </div> 
							<div class="col-md-3">
								<div class="form-group">
									<label>Net Salary Before Deductions</label>
									<input type="text" name="nsbd" id="nsbd" class="form-control no-border-radius" readonly="true" placeholder="Net Salary Before Deductions" required>
									
									<input type="hidden" name="without_bonus" id="without_bonus" class="form-control no-border-radius" readonly="true" placeholder="">
										
								</div>
							</div>  
						   
                                  <div class="col-md-3">
                                <div class="form-group">
										<label>No Paid Leaves Deduction</label>
			    						<input type="text" name="npl" id="npl" class="form-control no-border-radius" readonly="true" autocomplete="off" placeholder="No Paid Leaves Deduction" required>
			    					</div>
                              </div>  
                            
                            
							<div class="col-md-3">
								<div class="form-group">
										<label>Total Deduction</label>
							<input type="number" name="total_d" id="total_d" class="form-control no-border-radius" readonly="true" placeholder="Total deduction" required readonly="true" />
								</div>
							</div>  
							<div class="col-md-3">
								<div class="form-group">
										<label>Net Salary </label>
			    						<input type="text" name="total_payable_salary" id="total_payable_salary" class="form-control no-border-radius" readonly="true" placeholder="Net Salary" required> 
										
								</div>
							</div> 
								
						
							<input type="hidden" name="nsc" id="nsc" class="form-control no-border-radius" readonly="true" placeholder="Net Payable Salary" value="0" required>
			    					
							<div class="col-md-3" style="display:none">
								<input type="hidden" name="acc_t" value="14" />
								<input type="hidden" name="acc_n" value="Salaries and Wages" />
                                <div class="form-group">
									<label>PF, TDS/TAX, ESI Total amount</label>
									<input type="text" name="pte" id="pte" class="form-control no-border-radius" readonly="true" placeholder="PF, TDS/TAX, ESI Total amount" value="0" required>
								</div>
							</div> 
							
							<div class="col-md-3" style="display:none;">
								<input type="hidden" name="acc_tt" value="8" />
								<input type="hidden" name="acc_nt" value="Payroll liabilities" />
                                <div class="form-group">
									<label>Remark</label>
									<input type="text" name="remark" id="remark" class="form-control no-border-radius" placeholder="Remark">
								</div>
							</div>
                         </div> 
						 
                         <?php if($employee_data['name']) {?>
                            <div class="form-actions right" style="text-align:right;">
								<input type="submit" name="submit" value="Prepare Salary" class="btn blue no-border-radius">
								<input type="reset" name="reset" value="Reset" class="btn default no-border-radius">
                            </div>
                         <?php } ?>
						 
						</div>
					</form>
	    		</div>
    		</div>
			
    	</div>

    </div>
           
                </section>
	</div>
            <script>
$(function() {
$('#s_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date_id').datepick();
$('#startdate').datepick({dateFormat: 'dd-mm-yyyy'});
$('#startdate').datepick();
$('#e_date_id').datepick();
});
</script>
                    
     <?php include_once ('footer.php');?>  

	 <script>
function showUser(str) {
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("acc_n").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getuser.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>


<script>
function showTax(str) {
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("acc_nt").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","getuser.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>
	
	<script>
            <?php
            $mon_days = date('t');
            if($_POST['months']) {
            $r_months =$_POST['months'];
            $r_years = $_POST['years'];
            $mon_days = cal_days_in_month(CAL_GREGORIAN, $r_months, $r_years);
            }
            
            
            ?>
                multiply();
function multiply() {
            var txtFirstNumberValue = document.getElementById('nnpl').value;
			console.log('txtFirstNumberValue'+txtFirstNumberValue);
            var txtSecondNumberValue = document.getElementById('without_bonus').value;
            var txttotal_d = document.getElementById('total_d').value;
            var n_vall = (txtSecondNumberValue - txttotal_d);
            var n_vall = parseFloat(n_vall);
//            var result = txtFirstNumberValue * n_vall/31;
            var dayss = <?php echo $mon_days?>;
            //var result = txtFirstNumberValue * n_vall/dayss;

            /* My Calculation ===*/
            var perdaySal = (txtSecondNumberValue/dayss);
            var totlDed = (perdaySal*txtFirstNumberValue);
            /* My Calculation ===*/

            var result = parseFloat(totlDed);
            
            if (!isNaN(result)) {
                 var nqq = result.toFixed(2);
                document.getElementById('npl').value = nqq;
            }  
        }

</script>
	
	<script>
function divide() {
            var basic = document.getElementById('basic').value;
            var hra = document.getElementById('hra').value;
			var ea = document.getElementById('e_all').value;
            var ta = document.getElementById('t_all').value;
            var bonus = document.getElementById('bonus').value;
            var mobile_allownce = document.getElementById('mobile_allownce').value;
            var vm = document.getElementById('vehicle').value;
            var vm1 = document.getElementById('vehicle1').value;
            var vm2 = document.getElementById('vehicle2').value;
			var employee_pf = document.getElementById('employee_pf').value;
			var employee_esi = document.getElementById('employee_esi').value;
			
			// var employer_pf = document.getElementById('employer_pf').value;
			// var employer_esi = document.getElementById('employer_esi').value;
			
			var employer_pf = 0;
			var employer_esi = 0;
			
			var emp_welf_amt = document.getElementById('emp_welf_amt').value;
			// var emplr_welf_amt = document.getElementById('emplr_welf_amt').value;
			var emplr_welf_amt = 0;
			// var admin_charges = document.getElementById('admin_charges').value;
			var admin_charges = 0;
			 
			var arr = document.getElementById('arrears').value;
			var emp_tCompensatory = document.getElementById('emp_tCompensatory').value;
			
			var incentive = document.getElementById('incentive').value;
			var pss = document.getElementById('pss').value;
			var other = document.getElementById('other').value;

			
			var total_deduction = (parseFloat(employer_pf) || 0) + (parseFloat(employer_esi) || 0) + (parseFloat(employee_pf) || 0) + (parseFloat(employee_esi) || 0) + (parseFloat(other) || 0) + (parseFloat(emp_welf_amt) || 0) + (parseFloat(emplr_welf_amt) || 0) + (parseFloat(admin_charges) || 0); 
			
			
			var total_paid_days = document.getElementById('total_paid_days').value;
			var overtime_Day = document.getElementById('overtime_Day').value;
			
			total_paid_days = (parseFloat(total_paid_days) || 0) + (parseFloat(overtime_Day) || 0);
			
			
			var total_days_in_month = document.getElementById('total_days_in_month').value;

			 
			var result = 
			  (parseFloat(basic) || 0) +
			  (parseFloat(emp_tCompensatory) || 0) +
			  (parseFloat(hra) || 0) +
			  (parseFloat(ea) || 0) +
			  (parseFloat(ta) || 0) +
			  (parseFloat(bonus) || 0) +
			  (parseFloat(vm) || 0) +
			  (parseFloat(vm1) || 0) +
			  (parseFloat(vm2) || 0) +
			  (parseFloat(mobile_allownce) || 0);

			console.log("result:", result.toFixed(2));

			
			console.log("result:", result);
			
			var res = (parseFloat(basic) || 0) + (parseFloat(emp_tCompensatory) || 0) + (parseFloat(hra) || 0) + (parseFloat(ea) || 0) + (parseFloat(ta) || 0) + (parseFloat(bonus) || 0)  + (parseFloat(vm) || 0) + (parseFloat(vm1) || 0) + (parseFloat(vm2) || 0) + (parseFloat(mobile_allownce) || 0);
			
			console.log("res:", res); 
			 
		
		if (!isNaN(res)) {
            var nqq11 = res.toFixed(2);
                document.getElementById('without_bonus').value = nqq11;
            }
			
			
        
		
			if (!isNaN(result)) {
				var nqq1 = result.toFixed(2);
                document.getElementById('nsbd').value = nqq1;
				var per_day_salary = nqq1/total_days_in_month;
				var total_payable_salary = total_paid_days*per_day_salary;
				console.log(total_payable_salary);
				total_payable_salary = total_payable_salary - parseFloat(total_deduction); 
				
				
				$extra_amount = 
				  (parseFloat(incentive) || 0) +
				  (parseFloat(pss) || 0) +
				  (parseFloat(arr) || 0) ;
				 
				 total_payable_salary = total_payable_salary+$extra_amount; 
				 
                document.getElementById('total_payable_salary').value = total_payable_salary.toFixed(2);
            }
        }

      
        
</script>

<script>
function sum() {
			var basic = document.getElementById('basic').value;
			
			var txtFirstNumberValue = document.getElementById('npl').value;
//            var txtSecondNumberValue = document.getElementById('pf').value * basic / 100;
			var txtThirdNumberValue = document.getElementById('tds').value;// * basic / 100;
			
            var txtSecondNumberValue = document.getElementById('employee_pf').value;
			var txtFifthNumberValue = document.getElementById('employee_esi').value;
			
            // var txtSecondNumberValue1 = document.getElementById('employer_pf').value;
			// var txtFifthNumberValue1 = document.getElementById('employer_esi').value;
            var txtSecondNumberValue1 = 0;
			var txtFifthNumberValue1 = 0; 
			
            var emp_welf_amt = document.getElementById('emp_welf_amt').value;
			
			// var emplr_welf_amt = document.getElementById('emplr_welf_amt').value;
			var emplr_welf_amt = 0;
			// var admin_charges = document.getElementById('admin_charges').value;
			var admin_charges = 0;
			
            var txtFourthNumberValue = document.getElementById('other').value;
			
            console.table({
				"NPL": txtFirstNumberValue,
				"Employee PF": txtSecondNumberValue,
				"TDS": txtThirdNumberValue,
				"Employer PF": txtSecondNumberValue1,
				"Employer ESI": txtFifthNumberValue1,
				"Other Deduction": txtFourthNumberValue,
				"Employee ESI": txtFifthNumberValue,
				"Employee Welfare": emp_welf_amt,
				"Employer Welfare": emplr_welf_amt,
				"Admin Charges": admin_charges
			});

			var result =
				(parseFloat(txtFirstNumberValue) || 0) +
				(parseFloat(txtSecondNumberValue) || 0) +
				(parseFloat(txtThirdNumberValue) || 0) +
				(parseFloat(txtSecondNumberValue1) || 0) +
				(parseFloat(txtFifthNumberValue1) || 0) +
				(parseFloat(txtFourthNumberValue) || 0) +
				(parseFloat(txtFifthNumberValue) || 0) +
				(parseFloat(emp_welf_amt) || 0) +
				(parseFloat(emplr_welf_amt) || 0) +
				(parseFloat(admin_charges) || 0);

			console.log("TOTAL DEDUCTION:", result.toFixed(2));
       
        if (!isNaN(result)) {
			console.log('TOTAL DEDUCTION'+result);
             var nqq2 = result.toFixed(2);  
                document.getElementById('total_d').value = nqq2; 
            }
        }
</script>
<?php if($employee_data['p_type'] == 'Contract'){ ?>
<script>

function subtract() {
            var first = document.getElementById('nsbd').value;  
            var second = document.getElementById('total_d').value;
			var npl = document.getElementById('npl').value;
            var emp_tCompensatory = document.getElementById('emp_tCompensatory').value;
//            var result =emp_tCompensatory + first - second;
            var result =first - second;
			
			var result1 = first - npl;
			
            if (!isNaN(result)) {
                var nqq3 = result.toFixed(2);
				
				var tds1 = result1.toFixed(2);
			
						
				var tds_deduction_per = (<?=$employee_data['tds_percentage'];?>/100);
				var tds_final = (tds_deduction_per * tds1).toFixed(2); 
				document.getElementById('tds').value = tds_final;
			
                document.getElementById('nsc').value = nqq3; 
                
            }
            add();
            sum()
            
        }

</script>
<?php } else { ?>
<script>
function subtract() {
            var first = document.getElementById('nsbd').value;  
            var second = document.getElementById('total_d').value;
            var emp_tCompensatory = document.getElementById('emp_tCompensatory').value;
//            var result =emp_tCompensatory + first - second;
            var result =first - second;
			
            if (!isNaN(result)) {
                var nqq3 = result.toFixed(2);
				        document.getElementById('nsc').value = nqq3;                
            }
            add();

        }

</script>
<?php  } ?>
<script>

function add() {
            var first = document.getElementById('pf').value;
            var second = document.getElementById('tds').value;
			var basic = document.getElementById('basic').value;
			var pf = first;
//			var pf = first * basic / 100;
			var tds = second; //second * basic / 100;
			var esi = document.getElementById('esi').value * 1;
            var result = parseFloat(pf) + parseFloat(tds) + parseFloat(esi);
//            alert(result);
            if (!isNaN(result)) {
                 var nqq4 = result.toFixed(2); 
                document.getElementById('pte').value = nqq4;
            }
        }




/*         commented by nirmal on 28-07-2026 ===============
function calculateLWFGross() {

    // Prorated Gross
    var prorated = parseFloat($("#prorated_gross_salary").val()) || 0;

    // Extra Earnings
    var incentive = parseFloat($("#incentive").val()) || 0;
    var pss       = parseFloat($("#pss").val()) || 0;
    var arrears   = parseFloat($("#arrears").val()) || 0;

    // Final Gross
    var finalGross = prorated + incentive + pss + arrears;

    $("#final_gross_salary").val(finalGross.toFixed(2));

    // Common Values
    var hlw         = $("#hlw").val();
    var threshold   = parseFloat($("#salary_threshold").val()) || 17500;
    var percentage  = parseFloat($("#employee_percentage").val()) || 0;
    var totalDays   = parseFloat($("#total_days_in_month").val()) || 0;
    var paidDays    = parseFloat($("#total_paid_days").val()) || 0;

    // ==========================
       Employee Welfare
    ========================== //

    var empWelfare = 0;

    if (hlw == "Yes") {

        var fixedEmp = parseFloat($("#fixed_emp_welf_amt").val()) || 0;

        if (finalGross > threshold) {

            empWelfare = (fixedEmp / totalDays) * paidDays;

        } else {

            empWelfare = (finalGross * percentage) / 100;

        }

    } else {

        empWelfare = 0;

    }

    empWelfare = parseFloat(empWelfare).toFixed(2);

    $("#emp_welf_amt").val(empWelfare);
    $("#emp_welf_amt_text").text(empWelfare);


    // ==========================
       Employer Welfare
       (HLW does NOT affect Employer)
    ========================== //

    var emplrWelfare = 0;
    var fixedEmployer = parseFloat($("#fixed_emplr_welf_amt").val()) || 0;

    if (finalGross > threshold) {

        emplrWelfare = (fixedEmployer / totalDays) * paidDays;

    } else {

        var employerPercentage = percentage * 2;

        emplrWelfare = (finalGross * employerPercentage) / 100;

    }

    emplrWelfare = parseFloat(emplrWelfare).toFixed(2);

    $("#emplr_welf_amt").val(emplrWelfare);
    $("#emplr_welf_amt_text").text(emplrWelfare);

}
*/ 

function calculateLWFGross() {

    // Prorated Gross
    var nsbd = parseFloat($("#nsbd").val()) || 0;
    var npl = parseFloat($("#npl").val()) || 0;
	
	var prorated = nsbd - npl;
    
    var finalGross = prorated ;

    $("#final_gross_salary").val(finalGross.toFixed(2));

    // Common Values
    var hlw         = $("#hlw").val();
    var threshold   = parseFloat($("#salary_threshold").val()) || 17500;
    var percentage  = parseFloat($("#employee_percentage").val()) || 0;
    var totalDays   = parseFloat($("#total_days_in_month").val()) || 0;
    var paidDays    = parseFloat($("#total_paid_days").val()) || 0;
    var max_emp_welf_amt    = parseFloat($("#max_emp_welf_amt").val()) || 0;
    var max_emplr_welf_amt    = parseFloat($("#max_emplr_welf_amt").val()) || 0;

    /* ==========================
       Employee Welfare
    ========================== */

    var empWelfare = 0;

    if (hlw == "Yes") {

        var fixedEmp = parseFloat($("#fixed_emp_welf_amt").val()) || 0;

        if (finalGross > threshold) {

            empWelfare = max_emp_welf_amt;

        } else {

            empWelfare = (finalGross * percentage) / 100;

        }

    } else {

        empWelfare = 0;

    }

    empWelfare = parseFloat(empWelfare).toFixed(2);

    $("#emp_welf_amt").val(empWelfare);
    $("#emp_welf_amt_text").text(empWelfare);


    /* ==========================
       Employer Welfare
       (HLW does NOT affect Employer)
    ========================== */

    var emplrWelfare = 0;
	
	if (hlw == "Yes") {
		
		var fixedEmployer = parseFloat($("#fixed_emplr_welf_amt").val()) || 0;

		if (finalGross > threshold) {

			emplrWelfare = max_emplr_welf_amt;

		} else {

			var employerPercentage = percentage * 2;

			emplrWelfare = (finalGross * employerPercentage) / 100;

		}
		
	}

    emplrWelfare = parseFloat(emplrWelfare).toFixed(2);

    $("#emplr_welf_amt").val(emplrWelfare);
    $("#emplr_welf_amt_text").text(emplrWelfare);

}

// Trigger on change
$(document).on("keyup change", ".lwf-extra", function () {
    calculateLWFGross();
});

// Initial Call
// $(document).ready(function () {
    // calculateLWFGross();
// });


$(document).ready(function () {
    setTimeout(function () {
        $("#incentive").val("0");
        $("#incentive").keyup();
		
    }, 1000);
});


$(document).ready(function () {
    setTimeout(function () {
       calculateLWFGross();
		
    }, 1500);
});


$(document).ready(function () {
    setTimeout(function () {
        $("#incentive").val("0");
        $("#incentive").keyup();
		
    }, 2000);
});




</script>

  </body>
</html>
<?php
}
	 ?>


