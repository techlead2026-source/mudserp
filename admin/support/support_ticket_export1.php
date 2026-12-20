<?php
include_once('chklogin.php');

if ($val == 1) {
    require_once('../config.php');
    ini_set('max_execution_time', 300); // Set timeout limit
    ini_set('memory_limit', '512M');    // Increase memory limit

    $Use_Title = 1;
    $now_date = DATE('m-d-Y H:i');
    $title = "Lead Details";
    $file_type = "vnd.ms-excel";
    $file_ending = "xls";

    header("Content-Type: application/$file_type");
    header("Content-Disposition: attachment; filename=Ticket_Details.$file_ending");
    header("Pragma: no-cache");
	$userid = logged_userdata('userid');

	if($userid == 'MMPL' || $userid == 'Manish Gupta'){
		echo "S.No\tTicket ID\tCustomer Name\tAMC Contract\tBill Amt\tReceived Amt\tCustomer Email\tCustomer Phone\tDepartment\tCategory\tService\tSubject\tAssign To\tStatus\tPriority\tStage7\tCountry Name\tState Name\tDate Opened\tPrevious Follow Date\tNext Follow Date\tCompany\n";
	}else{
		echo "S.No\tTicket ID\tCustomer Name\tAMC Contract\tBill Amt\tReceived Amt\tDepartment\tCategory\tService\tSubject\tAssign To\tStatus\tPriority\tStage7\tCountry Name\tState Name\tDate Opened\tPrevious Follow Date\tNext Follow Date\tCompany\n";
	}

    // Get input parameters with fallback values
    $tkt_id = isset($_GET['tkt_id']) ? $_GET['tkt_id'] : '';
    $userid = isset($_GET['userid']) ? $_GET['userid'] : '';
    $service = isset($_GET['service']) ? $_GET['service'] : '';
    $s_date = isset($_GET['s_date']) ? $_GET['s_date'] : '';
    $e_date = isset($_GET['e_date']) ? $_GET['e_date'] : date('Y-m-d');

    // Build the condition
    $conditions = ["company_id='" . $_SESSION['company_id'] . "'"];
    if ($s_date && $e_date) {
        $conditions[] = "date(date) BETWEEN '$s_date' AND '$e_date'";
    }
    if ($tkt_id) {
        $conditions[] = "tkt_id LIKE '%$tkt_id%'";
    }
    if ($service) {
        $conditions[] = "service LIKE '%" . mysqli_real_escape_string($conn, $service) . "%'";
    }
    if ($userid) {
        $conditions[] = "cust_id LIKE '%$userid%'";
    }
    $whereClause = implode(' AND ', $conditions);

    // Fetch ticket details
    $qrytrans = "SELECT tkt_id,sub_ticket, cust_id, department, category, service, subject, assign_to, status, level, country_name, state_name, date, prev_follow_up_date, next_follow_up_date FROM support_tktdetails WHERE $whereClause ORDER BY tkt_id DESC";
    $result1 = mysqli_query($conn, $qrytrans);

    // Fetch customer and user info in batches for optimization
    $customerData = [];
    $userData = [];

    // Collect Customer Data
    $qryCust = "SELECT email, name, contact FROM customer WHERE company='" . $_SESSION['company'] . "'";
    $resultCust = mysqli_query($conn, $qryCust);
    while ($rowCust = mysqli_fetch_assoc($resultCust)) {
        $customerData[$rowCust['email']] = ['name' => $rowCust['name'], 'contact' => $rowCust['contact']];
    }

    // Collect User Data
    $qryUser = "SELECT userid, name FROM user WHERE company='" . $_SESSION['company'] . "'";
    $resultUser = mysqli_query($conn, $qryUser);
    while ($rowUser = mysqli_fetch_assoc($resultUser)) {
        $userData[$rowUser['userid']] = $rowUser['name'];
    }

    // Loop through the ticket records
    $i = 1;
    while ($rowtrans = mysqli_fetch_assoc($result1)) {
        $cno = $rowtrans['tkt_id'];

        // Get customer and assigned user data from cached data
        $customer_name = isset($customerData[$rowtrans['cust_id']]['name']) ? $customerData[$rowtrans['cust_id']]['name'] : 'Unknown';
        $customer_phone = isset($customerData[$rowtrans['cust_id']]['contact']) ? $customerData[$rowtrans['cust_id']]['contact'] : 'Unknown';
        $assign_to_cust = isset($userData[$rowtrans['assign_to']]) ? $userData[$rowtrans['assign_to']] : 'Not Assigned';
		if ($rowtrans['sub_ticket']) {
			# code...
			if ($rowtrans['sub_ticket'] == ' A') {
				  $tkt_id = $rowtrans['tkt_id'].$rowtrans['sub_ticket'];
				  // $tkt_id = $rowtrans['tkt_id'];
			}else{

			 $tkt_id = $rowtrans['sub_ticket'];
			 // $tkt_id = $rowtrans['tkt_id'];
			}
		  }else{
			 $tkt_id = $rowtrans['tkt_id'];
		  }
		 
        // Fetch financial and AMC details
        $invoice_balance = fetchInvoiceBalance($tkt_id);
        $bank_trans_balance = fetchBankTransBalance($tkt_id);
        $amc_value = fetchAMCValue($customer_name, $tkt_id, $rowtrans['sub_ticket']);
        $stage7 = fetchStageStatus($tkt_id);
	
		if($userid == 'MMPL' || $userid == 'Manish Gupta'){
			echo "$i\t" . $tkt_id . "\t$customer_name\t$amc_value\t$invoice_balance\t$bank_trans_balance\t" . $rowtrans['cust_id'] . "\t$customer_phone\t" . $rowtrans['department'] . "\t" . $rowtrans['category'] . "\t" . $rowtrans['service'] . "\t" . $rowtrans['subject'] . "\t$assign_to_cust\t" . $rowtrans['status'] . "\t" . $rowtrans['level'] . "\t$stage7\t" . $rowtrans['country_name'] . "\t" . $rowtrans['state_name'] . "\t" . $rowtrans['date'] . "\t" . $rowtrans['prev_follow_up_date'] . "\t" . $rowtrans['next_follow_up_date'] . "\t" . $_SESSION['company'] . "\n";
		}else{
			echo "$i\t" . $tkt_id . "\t$customer_name\t$amc_value\t$invoice_balance\t$bank_trans_balance\t" .$rowtrans['department'] . "\t" . $rowtrans['category'] . "\t" . $rowtrans['service'] . "\t" . $rowtrans['subject'] . "\t$assign_to_cust\t" . $rowtrans['status'] . "\t" . $rowtrans['level'] . "\t$stage7\t" . $rowtrans['country_name'] . "\t" . $rowtrans['state_name'] . "\t" . $rowtrans['date'] . "\t" . $rowtrans['prev_follow_up_date'] . "\t" . $rowtrans['next_follow_up_date'] . "\t" . $_SESSION['company'] . "\n";
		}

        $i++;
        ob_flush();
        flush();
    }
}

// Helper functions to fetch related data
function fetchInvoiceBalance($tkt_id) {
    global $conn;
    $invoice_balance = 0;
    $query = "SELECT amt, cgst_amt, sgst_amt, igst_amt, dis_amt FROM sales_pre WHERE ticket_id = '$tkt_id' AND company_id= '" . $_SESSION['company_id'] . "'";
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)) {
        $invoice_balance += ($row['amt'] + $row['cgst_amt'] + $row['sgst_amt'] + $row['igst_amt']) - $row['dis_amt'];
    }
    return $invoice_balance;
}

function fetchBankTransBalance($tkt_id) {
    global $conn;

    $bank_trans_balance = 0;
    $company = $_SESSION['company'];

    // First table
    $query1 = "SELECT credit FROM bank_trans_with_ticket 
               WHERE ticket_id = '$tkt_id' AND company = '$company'";
    $result1 = mysqli_query($conn, $query1);

    while ($row = mysqli_fetch_assoc($result1)) {
        $bank_trans_balance += (float)$row['credit'];
    }

    // Second table (split)
    $query2 = "SELECT credit FROM bank_trans_with_ticket_split 
               WHERE ticket_id = '$tkt_id' AND company = '$company'";
    $result2 = mysqli_query($conn, $query2);

    while ($row2 = mysqli_fetch_assoc($result2)) {
        $bank_trans_balance += (float)$row2['credit'];
    }

    return $bank_trans_balance;
}


function fetchAMCValue($customer_name, $tkt_id, $sub_ticket) {
    global $conn;
    $amc_value = '';
     $tkt_text_val = trim(preg_replace("/[0-9]/", "", $tkt_id));
    if ($tkt_text_val) { 
		$query = "SELECT receivable_amt FROM contract WHERE distributor = '$customer_name' AND sub_contract REGEXP '$tkt_text_val' AND company = '" . $_SESSION['company'] . "' ORDER BY sno DESC LIMIT 1";
        $result = mysqli_query($conn,$query);
        $row = mysqli_fetch_assoc($result);
        $amc_value = $row ? $row['receivable_amt'] : '';
    }
    return $amc_value;
}

function fetchStageStatus($tkt_id) {
    global $conn;
    $query = "SELECT stage_number, cruеnt_status FROM stage_status_log WHERE status_type = '0' AND ticket_id = '$tkt_id' ORDER BY id DESC LIMIT 1";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return ($row && $row['stage_number'] == '7') ? $row['cruent_status'] : '';
}
?>
