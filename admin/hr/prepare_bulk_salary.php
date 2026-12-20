<?php 

include_once('chklogin.php');
include_once('salary_add_functions.php');
 
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);     

 // echo "<pre>";

if(isset($_POST['check_list'])){
	foreach($_POST['check_list'] as $emp_sno){
		
		$employee_data = selectSingleData('employee',['sno'=>$emp_sno,'company'=>$_SESSION['company']]);
		
		$emp_sno = $employee_data['sno'];
		$name = $employee_data['name'];
		$bank = $employee_data['bank_name'];
		$account_no = $employee_data['acc_no'];
		$ifsc_code = $employee_data['ifsc_code'];
		$pf_number = $employee_data['pf'];
		$esi_number = $employee_data['esi'];
		$location = $employee_data['location'];
		$designation = $employee_data['designation'];
		$uan = $employee_data['uan'];
		$pan = $employee_data['pan'];
		$department = $employee_data['department'];
		$job_type = $employee_data['p_type'];
		$emp_tCompensatory = $employee_data['emp_tCompensatory'];
		$eid = $employee_data['eid'];
		$b_salary = $employee_data['b_salary'];
		$mobile_allownce = $employee_data['mobile_allownce'];
		$pf = $employee_data['pf'];
		$tds = $employee_data['tds'];
		$ta = $employee_data['tds'];
		$prp_code = $employee_data['prp_code'];

		

	$data = [
		'name'              			=> $name,
		'prp_code'              		=> $prp_code,
		'emp_sno'              			=> $emp_sno,
		'bank'              			=> $bank,
		'account_no'        			=> $account_no,
		'ifsc_code'         			=> $ifsc_code,
		'pan_number'         			=> $pan,
		'department'         			=> $department,
		'emp_tCompensatory' 			=> $emp_tCompensatory,
		'code'              			=> $eid,
		'job_type'          			=> $job_type,
		'date'              			=> date('Y-m-d', strtotime($_POST['p_date'.$emp_sno])),
		'month'             			=> $_POST['month'.$emp_sno],
		'basic'             			=> $b_salary,
		'hra'               			=> $_POST['hra'.$emp_sno],
		'ea'                			=> $_POST['ea'.$emp_sno],
		'mobile_allownce'               => $mobile_allownce,
		'ta'                			=> $ta,
		'incentive'         			=> $_POST['incentive'.$emp_sno],
		'bonus'             			=> $_POST['bonus'.$emp_sno],
		'pss'               			=> $_POST['pss'.$emp_sno],
		'vm'                			=> $employee_data['emp_tVehicle_maintenance'],
		'vm1'               			=> $employee_data['emp_tVehicle_maintenance1'],
		'vm2'               			=> $employee_data['emp_tVehicle_maintenance2'],
		'arrears'           			=> $_POST['arrears'.$emp_sno],
		'nsbd'              			=> $_POST['nsbd'.$emp_sno],
		'nnpl'              			=> $_POST['nnpl'.$emp_sno],
		'npl'               			=> $_POST['npl'.$emp_sno],
		'pf'                			=> $pf,
		'tds'               			=> $tds,
		'esi'               			=> $_POST['esi'.$emp_sno],
		'other'             			=> $_POST['other'.$emp_sno],
		'total_d'           			=> $_POST['total_d'.$emp_sno],
		'nsc'               			=> $_POST['nsc'.$emp_sno],
		'remark'            			=> $_POST['remark'.$emp_sno],
		'gross_salary'            		=> $_POST['gross_salary'.$emp_sno],
		'employee_pf'           		=> $_POST['employee_pf'.$emp_sno],
		'employee_esi'            		=> $_POST['employee_esi'.$emp_sno],
		'employer_pf'           		=> $_POST['employer_pf'.$emp_sno],
		'employer_esi'            		=> $_POST['employer_esi'.$emp_sno],
		'emp_welf_amt'            		=> $_POST['emp_welf_amt'.$emp_sno],
		'emplr_welf_amt'            	=> $_POST['emplr_welf_amt'.$emp_sno],
		'total_days_in_month'           => $_POST['total_days_in_month'.$emp_sno],
		'total_company_working_days'    => $_POST['total_company_working_days'.$emp_sno],
		'holidays'            			=> $_POST['holidays'.$emp_sno],
		'tot_num_sundays'            	=> $_POST['tot_num_sundays'.$emp_sno],
		'present_days'            		=> $_POST['present_days'.$emp_sno],
		'deduction_days'            	=> $_POST['deduction_days'.$emp_sno],
		'paid_leave'            		=> $_POST['paid_leave'.$emp_sno],
		'total_overtime'            	=> $_POST['total_overtime'.$emp_sno],
		'total_paid_days'            	=> $_POST['total_paid_days'.$emp_sno],
		'overtime_Day'            		=> $_POST['overtime_Day'.$emp_sno],
		'extra_punching'            	=> $_POST['extra_punching'.$emp_sno],
		'admin_charges'            		=> $_POST['admin_charges'.$emp_sno],
		'after_11_punch_count'          => $_POST['after_11_punch_count'.$emp_sno],
		'short_hrs'            			=> $_POST['short_hours'.$emp_sno],
		'location'            			=> $location,
		'designation'            		=> $designation,
		'pf_number'            			=> $pf_number,
		'esi_number'            		=> $esi_number,
		'una'            				=> $uan,
		'total_payable_salary'          => $_POST['total_payable_salary'.$emp_sno],
		'company'           			=> $_SESSION['company'],
		'sal_gen'						=> 'bulk'
	]; 
	
	// print_r($data);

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
	
	$emp_name = $employee_data['name'];
	$emp_code = $employee_data['eid'];
	// $today = date('Y-m-d');
	 $today = date('Y-m-d', strtotime($_POST['p_date'.$emp_sno]));

	$data = [
		'salary_id' => $sid,
		'amount'    => $_POST['total_payable_salary'.$emp_sno],
		'date'      => $today,
		'acc_type'  => $row5p['name'],
		'acc_name'  => 'Salaries and Wages',
		'sal_gen'  	=> 'individual',
		'company'   => $_SESSION['company'],
		'company_id'   => $_SESSION['company_id'],
	];
	
	

	// Insert into table using your reusable function
	$insertId = insertData('profit_loss', $data);
	
	$month2 = $_POST['month'.$emp_sno];
		
		
	// Insert Into Ledger --------
	$data = [
		'ref_ids'            => $sid,
		'ref_type'           => 'Expenses',
		'name'               => "Salaries and Wages",
		'date_sdate'         => $today,
		'mode_invoice'       => 'Expenses',
		'ref_no'             => "Salary for the Month of ".$month2,
		'credit'             => 0,
		'debit_payable'      => $_POST['total_payable_salary'.$emp_sno],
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
			'amt'           => $_POST['total_payable_salary'.$emp_sno],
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
			'total'         => $_POST['total_payable_salary'.$emp_sno],
			'payment'       => "0.00",
			'tds'           => "0.00",
			'discount'      => "0.00",
			'od'            => $_POST['total_payable_salary'.$emp_sno],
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
		
	
		print'<script>alert ("Salary Prepared Successfully");</script>'; 
		print'<script>window.location="bulk_salary_add_new.php"</script>';
		
	}
	die;
}else{
	print'<script>alert ("Please Select at least one Employee");</script>'; 
	print'<script>history.back();</script>';
}



?>