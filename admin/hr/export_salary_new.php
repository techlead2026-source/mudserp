
<?php


// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

	include_once('chklogin.php');
	// require_once('../config.php');
	if ($val==1){
		$company = $_SESSION['company'];

		visited($_SERVER['REMOTE_ADDR'], 'Visited:Print Salary Downloaded Leads using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  


		$Use_Title = 1;
		$now_date = DATE('m-d-Y H:i');
		$title = "Salary Slip";

		$file_type = "vnd.ms-excel";
		$file_ending = "xls";

		HEADER("Content-Type: application/$file_type");
		HEADER("Content-Disposition: attachment; filename=SalarySlip .$file_ending");
		HEADER("Pragma: no-cache");
		HEADER("Expires: 0");
		
		$aaa = $_POST['aaa']; 
		
		echo $_SESSION['company']."\n";
		echo "\t\t\t".$title."\n";


		echo "sno" ."\t".
		"Reporting Manager" ."\t".
		"Employee ID" ."\t".
		"User ID" ."\t".
		"Employee Name" ."\t".
		"Employee Company" ."\t".
		"PRP Code" ."\t".
		"Department" ."\t".
		"Job Location" ."\t".
		"D.O.J" ."\t".
		"BANK NAME" ."\t".
		"Account No" ."\t".
		"IFSC Code" ."\t".
		"UAN" ."\t".
		"PF Number" ."\t".
		"ESI Number" ."\t".
		"Days in a Month" ."\t".
		"Basic" ."\t".
		"HRA" ."\t".
		"Transport Allowance" ."\t".
		"Education allowance" ."\t".
		"Medical Allowance" ."\t".
		"Advance Bonus" ."\t".
		"Insurance" ."\t".
		"Other Allowance" ."\t".
		"Statutory Bonus" ."\t".
		"Incentive" ."\t".
		"Performance Sharing Scheme" ."\t".
		"Arrears" ."\t".
		"Mobile Allownce" ."\t".
		"TDS" ."\t".
		"Other deduction" ."\t".
		"Gross Salary" ."\t".
		"PF EMP" ."\t".
		"ESIC EMP" ."\t".
		"State Welfare Employee Amount" ."\t".
		"State Welfare Employer Amount" ."\t".
		"Net Salary" ."\t".
		"PF Employer" ."\t".
		"ESI Employer" ."\t".
		"CTC" ."\t".
		
		"Total Company Days" ."\t".
		"Total Working Days Company" ."\t".
		"Total Company Holidays" ."\t".
		"Total Weekly Off" ."\t".
		"Total Attedance" ."\t".
		"Late Punching Days" ."\t".
		"Approved Paid Leave" ."\t".
		"After 11 Punch In" ."\t".
		"Short Working Hours" ."\t".
		"Over Time Paid Days" ."\t".
		"Over Time Paid Hours" ."\t".
	
		
		"Paid Days" ."\t".
		"Basic" ."\t".
		"HRA" ."\t".
		"Transport Allowance" ."\t".
		"Education allowance" ."\t".
		"Medical Allowance" ."\t".
		"Advance Bonus" ."\t".
		"Insurance" ."\t".
		"Other Allowance" ."\t".
		"Statutory Bonus" ."\t".
		"Incentive" ."\t".
		"Performance Sharing Scheme" ."\t".
		"Arrears" ."\t".
		"Mobile Allownce" ."\t".
		"TDS" ."\t".
		"Other deduction" ."\t".
		"Gross Salary" ."\t".
		"PF EMP" ."\t".
		"ESIC EMP" ."\t".
		"Net Salary" ."\t".
		"PF Employer" ."\t".
		"ESI Employer" ."\t".
		"CTC" ."\n";

		$i=1; 
	  
		$qry_salary="select * from salary $aaa  order by date DESC"; 	
		$rs_salary = mysqli_query($conn, $qry_salary) or die (mysqli_error($conn));
		while ($row_salary = mysqli_fetch_array($rs_salary)){
			
			 $qry_exp="select sno, p_type,designation,company_name from employee where name='".$row_salary['name']."' and company='".$_SESSION['company']."'";
	$rs_exp=mysql_query($qry_exp) or die(mysql_error($db));
	$row_exp=mysql_fetch_array($rs_exp);
			
			$total_working_days = isset($row_salary['total_company_working_days']) ? (int)$row_salary['total_company_working_days'] : 0;
$present_days = isset($row_salary['present_days']) ? (int)$row_salary['present_days'] : 0;
$total_working_hrs = $total_working_days * 9;
$total_present_hrs = $present_days * 9;
$short_hrs = $total_working_hrs - $total_present_hrs;

$after_11_punch = $row_salary['after_11_punch_count'] * 0.5;

			echo $i."\t".
			"\t".
			$row_salary['code']."\t".
			$row_salary['code']."\t".
			$row_salary['name']."\t".
			$row_exp['company_name']."\t".
			$row_salary['prp_code']."\t".
			$row_salary['department']."\t".
			$row_salary['location']."\t".
			"\t".
			$row_salary['bank']."\t".
			$row_salary['account_no']."\t".
			$row_salary['ifsc_code']."\t".
			$row_salary['una']."\t".
			$row_salary['pf_number']."\t".
			$row_salary['esi_number']."\t".
			$total_days_in_month."\t".
			$row_salary['basic']."\t".
			$row_salary['hra']."\t".
			$row_salary['ta']."\t".
			$row_salary['ea']."\t".
			$row_salary['bonus']."\t".
			$row_salary['emp_tVehicle_maintenance1']."\t".
			$row_salary['emp_tVehicle_maintenance2']."\t".
			$row_salary['emp_tVehicle_maintenance']."\t".
			$row_salary['emp_tCompensatory']."\t".
			$row_salary['incentive']."\t".
			$row_salary['pss']."\t".
			$row_salary['arrears']."\t".
			$row_salary['mobile_allownce']."\t".
			$row_salary['tds']."\t".
			$row_salary['other']."\t".
			$row_salary['gross_salary']."\t".
			$row_salary['employee_pf']."\t".
			$row_salary['employee_esi']."\t".
			$row_salary['emp_welf_amt']."\t".
			$row_salary['emplr_welf_amt']."\t".
			$row_salary['total_payable_salary']."\t".
			$row_salary['employer_pf']."\t".
			$row_salary['employer_esi']."\t".
			
			"\t".
			
			$row_salary['total_days_in_month']."\t".
$row_salary['total_company_working_days']."\t".
$row_salary['holidays']."\t".
$row_salary['tot_num_sundays']."\t".
$row_salary['present_days']."\t".
$row_salary['deduction_days']."\t".
$row_salary['paid_leave']."\t".
$after_11_punch."\t".
$row_salary['short_hrs']."\t".
$row_salary['overtime_Day']."\t".
$row_salary['total_overtime']."\t".



			$row_salary['total_paid_days']."\t".
			$basic1."\t".
			$hra1."\t".
			$ta1."\t".
			$eAllowance1."\t".
			$medAll1."\t".
			$advnceBonuce1."\t".
			$insurance1."\t".
			$other_all1."\t".
			$compAll1."\t".
			$incentive1."\t".
			$pss1."\t".
			$arrears1."\t".
			$mobile_allownce1."\t".
			$row_salary['tds']."\t".
			$row_salary['other']."\t".
			$gross_salary1."\t".

			$pf_employee1."\t".
			$esi_employee1."\t".

			$net_salary1."\t".

			$pf_employer1."\t".
			$esi_employer1."\t".

			$ctc1."\n";
			$i++; 
		}
	}
?> 


