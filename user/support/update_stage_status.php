<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once "chklogin.php";

header("Content-Type: application/json; charset=UTF-8");

if (empty($val) || $val != 1 || empty($_SESSION['company_id'])
    || empty($_SESSION['company']) || !isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo json_encode(array('succes' => false, 'uom' => '', 'message' => 'Access denied.'));
    exit;
}

$addressChange = isset($_POST['action']) && $_POST['action'] === 'corresponding_address_change';
if (!$addressChange && !isset($_POST['data'])) {
    exit;
}

$ticket_id = isset($_POST['ticket_id']) && is_string($_POST['ticket_id'])
    ? trim($_POST['ticket_id']) : '';
$stageNumber = isset($_POST['stage']) && is_string($_POST['stage'])
    && preg_match('/^[1-8]$/D', $_POST['stage']) ? (int)$_POST['stage'] : 0;

if ($ticket_id === '' || (!$addressChange && (!$stageNumber || !is_string($_POST['data'])))) {
    http_response_code(400);
    echo json_encode(array('succes' => false, 'uom' => '', 'message' => 'Invalid ticket or stage.'));
    exit;
}

$companyId = (int)$_SESSION['company_id'];
$quote = function ($value) use ($conn) {
    return "'" . mysqli_real_escape_string($conn, (string)$value) . "'";
};
$query = function ($sql) use ($conn) {
    $result = mysqli_query($conn, $sql);
    if ($result === false) {
        throw new RuntimeException(mysqli_error($conn));
    }
    return $result;
};

$ticketSql = $quote($ticket_id);
$companySql = $quote($_SESSION['company']);
$userSql = $quote($_SESSION['user_id']);
$date = date('Y-m-d h:i:sa');
$dateSql = $quote($date);
$leadSync = 'not_applicable';
$transactionStarted = false;

try {
    $query("START TRANSACTION");
    $transactionStarted = true;

    // Check company ownership and serialize stage changes for the same ticket.
    $result = $query("
        SELECT tkt_id
        FROM support_tktdetails
        WHERE tkt_id = $ticketSql AND company_id = $companyId
        FOR UPDATE
    ");
    $ticket = mysqli_fetch_assoc($result);
    mysqli_free_result($result);

    if (!$ticket) {
        $query("ROLLBACK");
        http_response_code(404);
        echo json_encode(array('succes' => false, 'uom' => '', 'message' => 'Ticket not found.'));
        exit;
    }

    if ($addressChange) {
        $oldAddress = isset($_POST['old_address']) && is_string($_POST['old_address'])
            ? trim($_POST['old_address']) : '';
        $newAddress = isset($_POST['new_address']) && is_string($_POST['new_address'])
            ? trim($_POST['new_address']) : '';

        if ($oldAddress !== $newAddress) {
            $oldAddressSql = $quote($oldAddress);
            $newAddressSql = $quote($newAddress);
            $commentSql = $quote("Corresponding Address changed from '$oldAddress' to '$newAddress'");
            $query("
                INSERT INTO stage_status_log
                    (ticket_id, cruent_updated, created_by, comment,
                     corresponding_address_old, corresponding_address_new)
                VALUES ($ticketSql, $dateSql, $userSql, $commentSql,
                        $oldAddressSql, $newAddressSql)
            ");
        }
    } else {
        $custom_data = $_POST['data'];
        $statusSql = $quote($custom_data);
        $stageColumn = 'stage' . $stageNumber;

        if ($stageNumber === 8) {
            $query("
                UPDATE support_tktdetails
                SET add_by = $statusSql
                WHERE tkt_id = $ticketSql AND company_id = $companyId
            ");
        }

        $result = $query("
            SELECT cruent_status, new_del_date
            FROM stage_status_log
            WHERE ticket_id = $ticketSql
              AND stage_number = $stageNumber
              AND cruent_status IS NOT NULL
              AND TRIM(cruent_status) <> ''
            ORDER BY id DESC
            LIMIT 1
        ");
        $previousStage = mysqli_fetch_assoc($result);
        mysqli_free_result($result);

        $lastStatusSql = $quote($previousStage ? $previousStage['cruent_status'] : 'NA');
        $oldDeliverySql = $quote(!empty($previousStage['new_del_date'])
            ? $previousStage['new_del_date'] : '0000-00-00');
        $newDeliverySql = $quote(!empty($_POST['Date_of_del']) && is_string($_POST['Date_of_del'])
            ? $_POST['Date_of_del'] : '0000-00-00');
        $courierSql = $quote(isset($_POST['cor']) && is_string($_POST['cor']) ? $_POST['cor'] : '');
        $podSql = $quote(isset($_POST['pod']) && is_string($_POST['pod']) ? $_POST['pod'] : '');

        $query("
            INSERT INTO stage_status_log
                (stage_number, last_status, cruent_status, cruent_updated,
                 ticket_id, old_del_date, new_del_date, courier_outward_rta, pod, created_by)
            VALUES
                ($stageNumber, $lastStatusSql, $statusSql, $dateSql,
                 $ticketSql, $oldDeliverySql, $newDeliverySql, $courierSql, $podSql, $userSql)
        ");

        $result = $query("
            SELECT 1
            FROM stage_master_status
            WHERE cust_id = $ticketSql AND company_id = $companyId
            LIMIT 1
        ");
        $stageExists = mysqli_num_rows($result) > 0;
        mysqli_free_result($result);

        if ($stageExists) {
            $query("
                UPDATE stage_master_status
                SET $stageColumn = $statusSql
                WHERE cust_id = $ticketSql AND company_id = $companyId
            ");
        } else {
            $query("
                INSERT INTO stage_master_status ($stageColumn, cust_id, company_id)
                VALUES ($statusSql, $ticketSql, $companyId)
            ");
        }

        if ($stageNumber === 7 && strcasecmp(trim($custom_data), 'Incorporated') === 0) {
            $result = $query("
                SELECT l.sno, l.status
                FROM support_tktdetails AS t
                INNER JOIN customer AS c
                    ON c.email = t.cust_id AND c.company_id = t.company_id
                INNER JOIN lead_info AS l
                    ON l.email = TRIM(c.email) AND l.contact = TRIM(c.contact)
                WHERE t.tkt_id = $ticketSql
                  AND t.company_id = $companyId
                  AND l.company = $companySql
                  AND TRIM(c.email) <> ''
                  AND TRIM(c.contact) <> ''
                  AND (l.status IS NULL OR l.status NOT IN ('Repeat New Lead', 'Duplicate Lead'))
                ORDER BY l.sno DESC
                FOR UPDATE
            ");

            // Several customer rows can point to the same lead.
            $leads = array();
            while ($lead = mysqli_fetch_assoc($result)) {
                $leads[$lead['sno']] = $lead['status'];
            }
            mysqli_free_result($result);

            if (php8_count($leads) === 0) {
                $leadSync = 'no_matching_lead';
            } elseif (php8_count($leads) > 1) {
                $leadSync = 'multiple_matching_leads';
            } else {
                reset($leads);
                $leadSql = $quote(key($leads));
                $oldStatus = trim((string)current($leads));

                if (current($leads) === 'Incorporated') {
                    $leadSync = 'already_incorporated';
                } else {
                    $commentSql = $quote('Lead status has been updated from '
                        . ($oldStatus === '' ? 'Blank' : $oldStatus) . ' to Incorporated');

                    $query("
                        UPDATE lead_info
                        SET status = 'Incorporated'
                        WHERE sno = $leadSql AND company = $companySql
                    ");
                    $query("
                        INSERT INTO lead_logs_trans (visits, lead_id, user_id, comment, company)
                        VALUES ('Incorporated', $leadSql, $userSql, $commentSql, $companySql)
                    ");
                    $leadSync = 'updated';
                }
            }
        }
    }

    $query("COMMIT");
    $transactionStarted = false;
} catch (Exception $e) {
    if ($transactionStarted) {
        try {
            $query("ROLLBACK");
        } catch (Exception $rollbackError) {
            error_log('Stage status rollback failed: ' . $rollbackError->getMessage());
        }
    }
    error_log('Stage status save failed: ' . $e->getMessage());

    http_response_code(500);
    echo json_encode(array(
        'succes' => false,
        'uom' => '',
        'lead_sync' => 'failed',
        'message' => 'Unable to save the stage change.'
    ));
    exit;
}

if (!$addressChange && $stageNumber === 6 && $custom_data === 'APPROVED') {
    $triggerPath = __DIR__ . '/email_triger_stage_6_approved.php';
    if (is_file($triggerPath)) {
        // A local include does not pass URL query parameters.
        $hadTicketParam = array_key_exists('ticket_id', $_GET);
        $oldTicketParam = $hadTicketParam ? $_GET['ticket_id'] : null;
        $_GET['ticket_id'] = $ticket_id;

        ob_start();
        include_once $triggerPath;
        ob_end_clean();

        if ($hadTicketParam) {
            $_GET['ticket_id'] = $oldTicketParam;
        } else {
            unset($_GET['ticket_id']);
        }
    }
}

echo json_encode(array('succes' => true, 'uom' => '', 'lead_sync' => $leadSync));
