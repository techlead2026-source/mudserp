<?php
include_once "chklogin.php";

if ($val != 1) {
    return;
}

require_once __DIR__ . '/letter_stage5_report_filters.php';

function writeStage5CsvRow($output, $cells)
{
    $quoted = array();

    foreach ($cells as $cell) {
        $value = (string) $cell;
        // Keep spreadsheet formula characters in user-entered text inert.
        if (preg_match('/^[\x00-\x20]*[=+@-]/', $value) && !is_numeric($value)) {
            $value = "'" . $value;
        }

        // Double embedded quotes and keep commas, tabs and line breaks inside the cell.
        $quoted[] = '"' . str_replace('"', '""', $value) . '"';
    }

    fwrite($output, implode(',', $quoted) . "\r\n");
}

function stage5ExportLookup($conn, $sql)
{
    $result = mysqli_query($conn, $sql);
    if ($result === false) {
        throw new RuntimeException(mysqli_error($conn));
    }

    $row = mysqli_fetch_assoc($result);
    mysqli_free_result($result);

    return $row ? $row : array();
}

$companyId = (int) $_SESSION['company_id'];
$filters = stage5ReportFilters($_GET);
$reportFrom = stage5ReportFrom($conn, $companyId, $filters);
$sql = "SELECT stage_master_status.*,
               support_tktdetails.tkt_id AS report_ticket_id,
               support_tktdetails.sub_ticket AS report_sub_ticket,
               support_tktdetails.name_of_script AS report_script_name,
               support_tktdetails.no_of_shares AS report_no_of_shares,
               support_tktdetails.drive_link AS report_drive_link,
               support_tktdetails.broker_name AS report_broker_name
        $reportFrom
        ORDER BY stage_master_status.id DESC";
$result = mysqli_query($conn, $sql);
if ($result === false) {
    error_log('Stage 5 download query failed: ' . mysqli_error($conn));
    http_response_code(500);
    exit('Stage 5 report could not be downloaded.');
}

$showContact = $_SESSION['user_id'] == 'Manish Gupta' || $_SESSION['user_id'] == 'MMPL';
$columns = array(
    'SNo', 'Orignal Ticket ID', 'Ticket ID', 'Customer Name', 'Script Name',
    'No Of Shares', 'Age of Claiment', 'Stage 1', 'Stage 2', 'Stage 3', 'Stage 4',
    'SRN Number', 'Claiment Name', 'RTA Name', 'RTA Email', 'Follio No',
    'Case Type', 'SRN Date', 'Documents Pending', 'Date of Receiving',
    'Documents Enclosed in Courier', 'Courier Inward', 'Courier Agency',
    'Date of Dispatch', 'Courier Outward to RTA', 'Courier POD',
    'Status Of POD', 'Date of delivered', 'Stage 5', 'Stage 6', 'Stage 7'
);
if ($showContact) {
    $columns[] = 'Mobile No';
    $columns[] = 'Email ID';
}
$columns[] = 'G suite link';
$columns[] = 'Broker Name';

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="Script Master Details Stage 5.csv"');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');
fwrite($output, "\xEF\xBB\xBF");
writeStage5CsvRow($output, $columns);

$i = 1;
while ($stage = mysqli_fetch_assoc($result)) {
    $originalTicketId = $stage['report_ticket_id'];
    $subTicket = $stage['report_sub_ticket'];
    $ticketId = $subTicket ? $subTicket : $originalTicketId;
    if ($subTicket == ' A') {
        $ticketId = $originalTicketId . $subTicket;
    }

    $customerEmail = mysqli_real_escape_string($conn, $stage['cust_email']);
    $customer = stage5ExportLookup($conn, "SELECT name, email, contact FROM customer
        WHERE email = '$customerEmail' AND company_id = $companyId");

    $rtaName = $stage['rta_name_stage5'];
    $rtaEmail = $stage['rta_email_stage5'];
    $useMasterName = empty($rtaName) || $rtaName == 'NA';
    $useMasterEmail = empty($rtaEmail) || $rtaEmail == 'NA';
    if ($useMasterName || $useMasterEmail) {
        $scriptName = mysqli_real_escape_string($conn, $stage['report_script_name']);
        $script = stage5ExportLookup($conn, "SELECT rta_name, rta_email FROM script_master
            WHERE script_name = '$scriptName'");
        if ($useMasterName) {
            $rtaName = isset($script['rta_name']) ? $script['rta_name'] : '';
        }
        if ($useMasterEmail) {
            $rtaEmail = isset($script['rta_email']) ? $script['rta_email'] : '';
        }
    }

    $folio = empty($stage['follio_no_stage5']) ? $stage['Folio_Number_Stage2'] : $stage['follio_no_stage5'];
    $age = $stage['age_of_claiment_stage5'];
    if (empty($age)) {
        $ticket = mysqli_real_escape_string($conn, $originalTicketId);
        $letter = stage5ExportLookup($conn, "SELECT age_1st FROM letter_stage2 WHERE ticket_id = '$ticket'");
        $age = isset($letter['age_1st']) ? $letter['age_1st'] : '';
    }

    $cells = array(
        $i,
        $originalTicketId,
        $ticketId,
        isset($customer['name']) ? $customer['name'] : '',
        preg_replace('/\s/', ' ', (string) $stage['report_script_name']),
        $stage['report_no_of_shares'],
        $age,
        $stage['stage1'],
        $stage['stage2'],
        $stage['stage3'],
        $stage['stage4'],
        $stage['srn_number'],
        $stage['Claiment_name_stage5'],
        $rtaName,
        $rtaEmail,
        $folio,
        $stage['Case_Type_Stage5'],
        $stage['srn_date'],
        $stage['stage_5_pending'],
        $stage['Date_of_Receiving_Stage5'],
        $stage['Documents_Enclosed_in_Courier_Stage5'],
        $stage['Courier_Inward_Stage5'],
        $stage['Courier_Agency_Stage5'],
        $stage['Date_of_Dispatch_Stage5'],
        $stage['Courier_Outward_to_RTA_Stage5'],
        $stage['Courier_POD_Stage5'],
        $stage['Status_Of_POD_Stagee5'],
        $stage['Date_of_delivered_Stage5'],
        $stage['stage5'],
        $stage['stage6'],
        $stage['stage7']
    );
    if ($showContact) {
        $cells[] = isset($customer['contact']) ? $customer['contact'] : '';
        $cells[] = isset($customer['email']) ? $customer['email'] : '';
    }
    $cells[] = $stage['report_drive_link'];
    $cells[] = preg_replace('/\s/', ' ', (string) $stage['report_broker_name']);

    writeStage5CsvRow($output, $cells);
    $i++;
}

mysqli_free_result($result);
fclose($output);
