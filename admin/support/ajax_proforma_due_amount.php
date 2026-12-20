<?php
ob_start();
require_once __DIR__ . '/chklogin.php';
ob_end_clean();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function sendProformaDueResponse($status, $data)
{
    http_response_code($status);
    echo json_encode($data);
    exit;
}

function proformaDueQuery($conn, $sql)
{
    $result = mysqli_query($conn, $sql);
    if ($result === false) {
        throw new RuntimeException(mysqli_error($conn));
    }

    return $result;
}

function getProformaDueAmount($conn, $ticket, $stage, $company, $company_id)
{
    $ticket_number = $ticket['tkt_id'];
    if ($ticket['sub_ticket']) {
        $ticket_number = $ticket['sub_ticket'] == ' A'
            ? $ticket_number . $ticket['sub_ticket']
            : $ticket['sub_ticket'];
    }

    $ticket_sql = mysqli_real_escape_string($conn, $ticket_number);
    $parent_sql = mysqli_real_escape_string($conn, $ticket['tkt_id']);
    $company_sql = mysqli_real_escape_string($conn, $company);
    $stage_sql = mysqli_real_escape_string($conn, $stage);
    $is_final = $stage === 'Final Payment';

    if ($is_final) {
        $final_status = proformaDueQuery($conn, "
            SELECT 1
            FROM stage_status_log
            WHERE ticket_id = '$parent_sql'
              AND stage_number = 7
              AND status_type = '0'
              AND cruent_status IN ('LOC RECEIVED', 'CREDITED')
            LIMIT 1
        ");
        if (!mysqli_fetch_row($final_status)) {
            return array('amount' => null, 'message' => 'Final Payment is not due. Stage 7 requires LOC RECEIVED or CREDITED.');
        }

        // Use the report's customer and contract lookup for Final Payment Dues.
        $amc_value = 0;
        $contract_sno = null;
        $contract_code = strtoupper(preg_replace('/[0-9\s]+/', '', trim($ticket_number)));
        if (preg_match('/^[A-Z]+$/', $contract_code)) {
            $customer_email_sql = mysqli_real_escape_string($conn, $ticket['cust_id']);
            $customer_result = proformaDueQuery($conn, "
                SELECT name
                FROM customer
                WHERE email = '$customer_email_sql'
                  AND company_id = $company_id
                LIMIT 1
            ");
            $report_customer = mysqli_fetch_assoc($customer_result);
            $customer_sql = mysqli_real_escape_string($conn, $report_customer ? $report_customer['name'] : '');
            $pattern = '^[0-9[:space:]]*' . $contract_code . '[0-9[:space:]]*$';
            $contract_result = proformaDueQuery($conn, "
                SELECT sno, receivable_amt
                FROM contract
                WHERE distributor = '$customer_sql'
                  AND company = '$company_sql'
                  AND UPPER(TRIM(sub_contract)) REGEXP '$pattern'
                ORDER BY sno DESC
                LIMIT 1
            ");
            $contract = mysqli_fetch_assoc($contract_result);
            if ($contract) {
                $amc_value = (float) $contract['receivable_amt'];
                $contract_sno = $contract['sno'];
            }
        }
    } else {
        if (empty($ticket['script_id'])) {
            return array('amount' => null, 'message' => 'The selected ticket has no linked agreement.');
        }

        $agreement_sql = mysqli_real_escape_string($conn, $ticket['script_id']);
        $milestone_result = proformaDueQuery($conn, "
            SELECT milestone_amount
            FROM stage_milestone
            WHERE agreement_id = '$agreement_sql'
              AND milestone_stage = '$stage_sql'
        ");
        if (mysqli_num_rows($milestone_result) === 0) {
            return array('amount' => null, 'message' => 'This milestone is not configured on the selected ticket agreement.');
        }

        $stage_rules = array(
            'ISR Forms' => array(2, array('CUSTOMER PENDING', 'CP (7 Days)', 'CP (15 Days)', 'CP (30 Days)', 'CP (60 Days)')),
            'RTA Confirmation' => array(2, array('DONE')),
            'SRN Filing' => array(2, array('VR PENDING')),
            'SRN Approved' => array(3, array('DONE'))
        );

        $is_due = false;
        if (isset($stage_rules[$stage])) {
            list($stage_number, $statuses) = $stage_rules[$stage];
            $status_result = proformaDueQuery($conn, "
                SELECT cruent_status
                FROM stage_status_log
                WHERE ticket_id = '$parent_sql'
                  AND stage_number = $stage_number
                  AND status_type = '0'
            ");
            while ($log = mysqli_fetch_assoc($status_result)) {
                if (in_array($log['cruent_status'], $statuses, true)) {
                    $is_due = true;
                    break;
                }
            }
        } elseif (preg_match('/^Within (30|60|90|120|150|180) Days$/D', $stage, $matches)) {
            $due_date = date('Y-m-d', strtotime($ticket['date'] . ' +' . $matches[1] . ' days'));
            $is_due = date('Y-m-d') > $due_date;
        }

        if (!$is_due) {
            return array('amount' => 0, 'message' => 'This milestone is not due yet.');
        }
    }

    $settlement_result = proformaDueQuery($conn, "
        SELECT COALESCE(SUM(settlement_amount), 0) AS amount
        FROM milestone_adjustment
        WHERE sub_ticket = '$ticket_sql'
          AND milestone_stage = '$stage_sql'
          AND admin_approval = '1'
          AND company_id = $company_id
    ");
    $settlement = mysqli_fetch_assoc($settlement_result);
    $settled_amount = (float) $settlement['amount'];

    $received = 0;
    $payment_stage_filter = $is_final ? '' : "AND milestone_stage = '$stage_sql'";
    foreach (array('bank_trans_with_ticket', 'bank_trans_with_ticket_split') as $table) {
        $payments = proformaDueQuery($conn, "
            SELECT credit, invoice_id
            FROM $table
            WHERE ticket_id = '$ticket_sql'
              AND company = '$company_sql'
              $payment_stage_filter
        ");
        while ($payment = mysqli_fetch_assoc($payments)) {
            $credit = (float) $payment['credit'];
            $received += strpos((string) $payment['invoice_id'], 'MMPL') !== false
                ? $credit / 1.18
                : $credit;
        }
    }

    if ($is_final) {
        return array(
            'amount' => round($amc_value - $received - $settled_amount, 2),
            'calculation' => array(
                'ticket_id' => $ticket['tkt_id'],
                'payment_ticket_id' => $ticket_number,
                'contract_sno' => $contract_sno,
                'amc_value' => $amc_value,
                'received_amount' => $received,
                'final_payment_settlement' => $settled_amount
            )
        );
    }

    $due = 0;
    while ($milestone = mysqli_fetch_assoc($milestone_result)) {
        $due += max(0, (float) $milestone['milestone_amount'] - $settled_amount - $received);
    }

    return array('amount' => round($due, 2));
}

function getProformaDueStages($conn, $ticket, $company, $company_id)
{
    $stages = array();
    if (!empty($ticket['script_id'])) {
        $agreement_sql = mysqli_real_escape_string($conn, $ticket['script_id']);
        $milestones = proformaDueQuery($conn, "
            SELECT DISTINCT milestone_stage
            FROM stage_milestone
            WHERE agreement_id = '$agreement_sql'
              AND milestone_stage IS NOT NULL
              AND milestone_stage <> ''
            ORDER BY milestone_stage
        ");
        while ($milestone = mysqli_fetch_assoc($milestones)) {
            $stages[] = $milestone['milestone_stage'];
        }
    }

    $stages[] = 'Final Payment';
    $due_stages = array();
    foreach (array_unique($stages) as $stage) {
        $due = getProformaDueAmount($conn, $ticket, $stage, $company, $company_id);
        if (isset($due['amount']) && $due['amount'] > 0) {
            $due_stages[] = $stage;
        }
    }

    return $due_stages;
}

if (empty($val) || $val != 1 || empty($_SESSION['company_id']) || empty($_SESSION['company'])) {
    sendProformaDueResponse(403, array('message' => 'Your session has expired. Log in and try again.'));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    sendProformaDueResponse(405, array('message' => 'Use POST for the due amount lookup.'));
}

$customer_sno = isset($_POST['customer_sno']) && is_string($_POST['customer_sno'])
    ? filter_var($_POST['customer_sno'], FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)))
    : false;
$parent_ticket = isset($_POST['parent_ticket']) && is_string($_POST['parent_ticket'])
    ? $_POST['parent_ticket']
    : '';
$stage = isset($_POST['stage']) && is_string($_POST['stage']) ? $_POST['stage'] : '';
$list_due_stages = isset($_POST['mode']) && $_POST['mode'] === 'due_stages';

if (!$customer_sno || $parent_ticket === '' || (!$list_due_stages && ($stage === '' || $stage === 'fresh'))) {
    sendProformaDueResponse(400, array('message' => 'Select a ticket and milestone stage.'));
}

try {
    if (!isset($conn) || !($conn instanceof mysqli)) {
        throw new RuntimeException('Database connection unavailable.');
    }

    $company_id = (int) $_SESSION['company_id'];
    $company_sql = mysqli_real_escape_string($conn, $_SESSION['company']);
    $parent_sql = mysqli_real_escape_string($conn, $parent_ticket);
    $ticket_result = proformaDueQuery($conn, "
        SELECT t.tkt_id, t.sub_ticket, t.script_id, t.date, t.cust_id
        FROM customer AS c
        INNER JOIN support_tktdetails AS t
            ON t.cust_id = c.email AND t.company_id = c.company_id
        WHERE c.sno = $customer_sno
          AND c.company_id = $company_id
          AND c.company = '$company_sql'
          AND t.tkt_id = '$parent_sql'
        LIMIT 1
    ");
    $ticket = mysqli_fetch_assoc($ticket_result);

    if (!$ticket) {
        sendProformaDueResponse(404, array('message' => 'The selected ticket could not be found for this customer.'));
    }

    $response = $list_due_stages
        ? array('due_stages' => getProformaDueStages($conn, $ticket, $_SESSION['company'], $company_id))
        : getProformaDueAmount($conn, $ticket, $stage, $_SESSION['company'], $company_id);
    sendProformaDueResponse(200, $response);
} catch (Exception $exception) {
    error_log('Proforma due lookup: ' . $exception->getMessage());
    sendProformaDueResponse(500, array('message' => 'The due amount could not be calculated. Try again.'));
}
