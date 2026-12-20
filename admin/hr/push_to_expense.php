<?php 
 
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);   

include_once('chklogin.php');
if ($val==1){
	$id = $_REQUEST['id'];
	if($id != ''){
	$salary = selectSingleData('salary', ['sno'=> $id ,'company' => $_SESSION['company']] );
	$sid = $salary['sno'];
	$month2 = $salary['month'];

	$employee = selectSingleData('employee',['sno'=>$salary['emp_sno'],'company'=>$_SESSION['company']]);
		
	print_r($employee);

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
	$today = $salary['date'];

	$data = [
		'salary_id' => $sid,
		'amount'    => $salary['total_payable_salary'],
		'date'      => $today,
		'acc_type'  => $row5p['name'],
		'acc_name'  => "Salaries and Wages",
		'sal_gen'  	=> $salary['sal_gen'],
		'company'   => $_SESSION['company'],
		'company_id'   => $_SESSION['company_id'],
	];
	// print_r($data);
	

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
    'debit_payable'      => $salary['total_payable_salary'],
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
		'amt'           => $salary['total_payable_salary'],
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
		'total'         => $salary['total_payable_salary'],
		'payment'       => "0.00",
		'tds'           => "0.00",
		'discount'      => "0.00",
		'od'            => $salary['total_payable_salary'],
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
	if($insertId){
		echo 'success';
	}else{
		echo 'fail';
	}
	print_r($insertId);
	}
	}


}
?>