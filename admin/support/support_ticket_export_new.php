<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
 
include_once('chklogin.php');
require_once('../config.php');

if ($val == 1) {
    ini_set('max_execution_time', 300); // Increase execution time
    ini_set('memory_limit', '512M');    // Increase memory limit

    // Define filename and path
    $filename = 'Ticket_Details_' . date('Y-m-d_H-i') . '.csv';
    $filepath = '/uploads/' . $filename;

    // Open file in write mode
    $file = fopen($filepath, 'w');

    // Write CSV headers
    $headers = [
        "S.No", "Ticket ID", "Customer Name", "AMC Contract", "Bill Amt", "Received Amt", "Customer Email", 
        "Customer Phone", "Department", "Category", "Service", "Subject", "Assign To", "Status", "Priority", 
        "Stage7", "Country Name", "State Name", "Date Opened", "Previous Follow Date", "Next Follow Date", "Company"
    ];
    fputcsv($file, $headers);

    // Get parameters
    $tkt_id = $_GET['tkt_id'] ?? '';
    $userid = $_GET['userid'] ?? '';
    $service = $_GET['service'] ?? '';
    $s_date = $_GET['s_date'] ?? '';
    $e_date = $_GET['e_date'] ?? date('Y-m-d');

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

    // Query ticket details in batches
    $batch_size = 1000; // Adjust based on performance
    $offset = 0;
    $i = 1;

    do {
        $qrytrans = "SELECT tkt_id, cust_id, department, category, service, subject, assign_to, status, level, 
                            country_name, state_name, date, prev_follow_up_date, next_follow_up_date 
                     FROM support_tktdetails 
                     WHERE $whereClause 
                     ORDER BY tkt_id DESC 
                     LIMIT $offset, $batch_size";
        $result = mysqli_query($conn, $qrytrans);
        $row_count = mysqli_num_rows($result);

        while ($row = mysqli_fetch_assoc($result)) {
            $customer_name = fetchCustomerName($row['cust_id']);
            $customer_phone = fetchCustomerPhone($row['cust_id']);
            $assign_to_cust = fetchAssignedUserName($row['assign_to']);
            $invoice_balance = fetchInvoiceBalance($row['tkt_id']);
            $bank_trans_balance = fetchBankTransBalance($row['tkt_id']);
            $amc_value = fetchAMCValue($customer_name, $row['tkt_id'], $row['sub_ticket']);
            $stage7 = fetchStageStatus($row['tkt_id']);

            $data = [
                $i, $row['tkt_id'], $customer_name, $amc_value, $invoice_balance, $bank_trans_balance, 
                $row['cust_id'], $customer_phone, $row['department'], $row['category'], $row['service'], 
                $row['subject'], $assign_to_cust, $row['status'], $row['level'], $stage7, 
                $row['country_name'], $row['state_name'], $row['date'], $row['prev_follow_up_date'], 
                $row['next_follow_up_date'], $_SESSION['company']
            ];
            fputcsv($file, $data);
            $i++;
        }

        $offset += $batch_size;
    } while ($row_count === $batch_size);

    fclose($file);

    // Provide link to download the file
    echo "Export complete. <a href='/download.php?file=$filename'>Download the file here</a>";
}

// Helper functions to fetch related data
function fetchCustomerName($cust_id) {
    global $conn;
    // Replace with a prepared statement or optimized query as needed
    $query = "SELECT name FROM customer WHERE email='$cust_id' LIMIT 1";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row ? $row['name'] : 'Unknown';
}

function fetchCustomerPhone($cust_id) {
    global $conn;
    $query = "SELECT contact FROM customer WHERE email='$cust_id' LIMIT 1";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row ? $row['contact'] : 'Unknown';
}

function fetchAssignedUserName($user_id) {
    global $conn;
    $query = "SELECT name FROM user WHERE userid='$user_id' LIMIT 1";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row ? $row['name'] : 'Not Assigned';
}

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
    $query = "SELECT credit FROM bank_trans_with_ticket WHERE ticket_id = '$tkt_id' AND company= '" . $_SESSION['company'] . "'";
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)) {
        $bank_trans_balance += $row['credit'];
    }
    return $bank_trans_balance;
}

function fetchAMCValue($customer_name, $tkt_id, $sub_ticket) {
    global $conn;
    $tkt_text_val = preg_replace("/[0-9]/", "", $tkt_id . $sub_ticket);
    if ($tkt_text_val) {
        $query = "SELECT receivable_amt FROM contract WHERE distributor = '$customer_name' AND sub_contract REGEXP '$tkt_text_val' AND company = '" . $_SESSION['company'] . "' ORDER BY sno DESC LIMIT 1";
        $result = mysqli_query($conn, $query);
        $row = mysqli_fetch_assoc($result);
        return $row ? $row['receivable_amt'] : '';
    }
    return '';
}

function fetchStageStatus($tkt_id) {
    global $conn;
    $query = "SELECT stage_number, cruеnt_status FROM stage_status_log WHERE ticket_id = '$tkt_id' ORDER BY id DESC LIMIT 1";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return ($row && $row['stage_number'] == '7') ? $row['cruent_status'] : '';
}
?>
