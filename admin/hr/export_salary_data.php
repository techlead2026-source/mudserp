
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
		$title = "Salary Details";

		$file_type = "vnd.ms-excel";
		$file_ending = "xls";

		HEADER("Content-Type: application/$file_type");
		HEADER("Content-Disposition: attachment; filename=Bank_Details_File .$file_ending");
		HEADER("Pragma: no-cache");
		HEADER("Expires: 0");
		
		$aaa = $_POST['aaa']; 
		
		echo $_SESSION['company']."\n";
		echo "\t\t\t".$title."\n";


		echo "Sno" ."\t".
		"Debit Account Number (Mandatory)" ."\t".
		"Transaction Amount (Mandatory)" ."\t".
		"Transaction Currency (Non-Mandatory)" ."\t".
		"Beneficiary Name (Mandatory)" ."\t".
		"Beneficiary Account Number (Mandatory)" ."\t".
		"Beneficiary IFSC Code (Mandatory)" ."\t".
		"Transaction Date (Mandatory)" ."\t".
		"Payment Mode (Mandatory)" ."\t".
		"Customer Reference Number (Mandatory)" ."\t".
		"PRP Code" ."\t".
		"Department" ."\t".
		"Beneficiary Nickname/Code (Mandatory)" ."\t".
		"Bank Account Type (Non-Mandatory)" ."\t".
		"Debit Narration (Non-Mandatory)" ."\t".
		"Credit Narration (Non-Mandatory)" ."\t".
		"Beneficiary Address 1 (Non-Mandatory)" ."\t".
		"Beneficiary Address 2 (Non-Mandatory)" ."\t".
		"Beneficiary Address 3 (Non-Mandatory)" ."\t".
		"Beneficiary City (Non-Mandatory)" ."\t".
		"Beneficiary State (Non-Mandatory)" ."\t".
		"Beneficiary Pin Code (Non-Mandatory)" ."\t".
		"Beneficiary Bank Name (Non-Mandatory)" ."\t".
		"Beneficiary Email address 1 (Non-Mandatory)" ."\t".
		"Beneficiary Email address 2 (Non-Mandatory)" ."\t".
		"Beneficiary Mobile Number (Non-Mandatory)" ."\t".
		"Add Info1 (Non-Mandatory)" ."\t".
		"Add Info2 (Non-Mandatory)" ."\t".
		"Add Info3 (Non-Mandatory)" ."\t".
		"Add Info4 (Non-Mandatory)" ."\t".
		"Add Info5 (Non-Mandatory)" ."\t".
		"Add Info6 (Non-Mandatory)" ."\n";

		//$i=1; 
		$p=1; 
	  
		 $qry_salary="select * from salary $aaa order by date DESC"; 	
		$rs_salary = mysqli_query($conn, $qry_salary) or die (mysqli_error($conn));
		while ($row_salary = mysqli_fetch_array($rs_salary)){
			$qry_employee="select * from employee where eid = '".$row_salary['code']."' order by sno DESC"; 	
			$rs_employee = mysqli_query($conn, $qry_employee) or die (mysqli_error($conn));
			$row_employee = mysqli_fetch_assoc($rs_employee);
			
			
			$total_working_days = isset($row_salary['total_company_working_days']) ? (int)$row_salary['total_company_working_days'] : 0;
			$present_days = isset($row_salary['present_days']) ? (int)$row_salary['present_days'] : 0;
			$total_working_hrs = $total_working_days * 9;
			$total_present_hrs = $present_days * 9;
			$short_hrs = $total_working_hrs - $total_present_hrs;

			$after_11_punch = $row_salary['after_11_punch_count'] * 0.5;
			
			$crn = "SOHB".date('dmy').$p;

			echo $p."\t".
			"915020062381526"."\t".
			$row_salary['total_payable_salary']."\t".
			"INR"."\t".
			$row_salary['name']."\t".
			$row_salary['account_no']."\t".
			$row_salary['ifsc_code']."\t".
			date('Y-m-d')."\t".
			"IMPS"."\t".
			$crn."\t".
			$row_employee['prp_code']."\t".
			$row_employee['department']."\t".
			explode(' ', trim($row_salary['name']))[0]."\t".
			"Y"."\t".
			"NA"."\t".
			"NA"."\t".
			"NA"."\t".
			"NA"."\t".
			"NA"."\t".
			"NA"."\t".
			"NA"."\t".
			"123001"."\t".
			"NA"."\t".
			$row_employee['email']."\t".
			$row_employee['email']."\t".
			$row_employee['contact']."\t".
			"NA"."\t".
			"NA"."\t".
			"NA"."\t".
			"NA"."\t".
			"NA"."\t".
			"NA"."\n";

			$p++;
		}
	}
?> 


