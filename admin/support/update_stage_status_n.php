<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

include_once "chklogin.php";

header("Content-Type: application/json; charset=UTF-8");

if (empty($val) || $val != 1 || empty($_SESSION['company_id'])
    || empty($_SESSION['company']) || !isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo json_encode(array('succes' => false, 'uom' => '', 'message' => 'Access denied.'));
    exit;
}

$addressChange = isset($_POST['action']) && $_POST['action'] === 'corresponding_address_change';
$ticket_id = isset($_POST['ticket_id']) && is_string($_POST['ticket_id'])
    ? trim($_POST['ticket_id']) : '';
$stageNumber = isset($_POST['stage']) && is_string($_POST['stage'])
    && preg_match('/^[1-8]$/D', $_POST['stage']) ? (int)$_POST['stage'] : 0;

if ($ticket_id === '' || (!$addressChange && (!$stageNumber || !isset($_POST['data']) || !is_string($_POST['data'])))) {
    http_response_code(400);
    echo json_encode(array('succes' => false, 'uom' => '', 'message' => 'Invalid ticket or stage.'));
    exit;
}

$crediting = !$addressChange && $stageNumber === 7
    && strcasecmp(trim($_POST['data']), 'CREDITED') === 0;
$companyId = (int)$_SESSION['company_id'];
$quote = function ($value) use ($conn) {
    return "'" . mysqli_real_escape_string($conn, (string)$value) . "'";
};
$query = function ($sql) use ($conn) {
    $result = mysqli_query($conn, $sql);
    if ($result === false) {
        throw new RuntimeException(mysqli_error($conn), mysqli_errno($conn));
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
$saveStep = 'start_stage_transaction';

try {
    $query("START TRANSACTION");
    $transactionStarted = true;

    $saveStep = 'load_ticket_for_stage_update';
    // Check company ownership and serialize stage changes for the same ticket.
   $result = $query("
    SELECT tkt_id, name_of_script, script_id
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
        if ($crediting && (int)$ticket['script_id'] > 0) {
            $saveStep = 'validate_rta_shares';
            $agreementId = (int)$ticket['script_id'];
            $result = $query("
                SELECT a.muds_fee_option, s.no_of_shares_as_per_rta
                FROM agreement_variable AS a
                LEFT JOIN stage_master_status AS s
                    ON s.cust_id = $ticketSql AND s.company_id = $companyId
                WHERE a.sno = $agreementId
                LIMIT 1
            ");
            $rtaDetails = mysqli_fetch_assoc($result);
            mysqli_free_result($result);

            if ($rtaDetails && $rtaDetails['muds_fee_option'] != '1'
                && (float)$rtaDetails['no_of_shares_as_per_rta'] <= 0) {
                $query("ROLLBACK");
                http_response_code(422);
                echo json_encode(array(
                    'succes' => false,
                    'uom' => '',
                    'lead_sync' => $leadSync,
                    'message' => 'Stage 7 kept its previous status.',
                    'proforma' => array(
                        'status' => 'failed',
                        'step' => 'validate_rta_shares',
                        'message' => 'Number of shares as per RTA is missing.',
                        'invoices' => array()
                    )
                ));
                exit;
            }
        }

        $saveStep = 'save_stage_status';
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
	
	// Insert or update share price in Revenue Due Master
if (!$addressChange && !empty($ticket['name_of_script'])) {
    $saveStep = 'sync_revenue_due_share_price';

     $scriptNameSql = $quote(trim($ticket['name_of_script'])); 

    $priceResult = $query("
        SELECT last_pricee
        FROM script_master_bouns_year
        WHERE script_namee = $scriptNameSql
        LIMIT 1
    ");

    $priceRow = mysqli_fetch_assoc($priceResult);
    mysqli_free_result($priceResult);

    if ($priceRow
        && is_numeric($priceRow['last_pricee'])
        && $priceRow['last_pricee'] > 0) {

        $sharePriceSql = $quote($priceRow['last_pricee']);
        $sharePriceDateSql = $quote(date('Y-m-d'));

        // Check whether ticket already exists
        $checkResult = $query("
            SELECT 1
            FROM revenue_due_master
            WHERE tkt_id = $ticketSql
            AND company_id = $companyId
            LIMIT 1
        ");

        $recordExists = mysqli_num_rows($checkResult) > 0;
        mysqli_free_result($checkResult);

        if ($recordExists) {

            // Update only when existing share price is blank or zero
            $query("
                UPDATE revenue_due_master
                SET share_price = $sharePriceSql,
                    share_price_date = $sharePriceDateSql
                WHERE tkt_id = $ticketSql
                AND company_id = $companyId
                AND (
                    share_price IS NULL
                    OR TRIM(share_price) = ''
                    OR share_price = '0'
                    OR share_price = '0.00'
                )
            ");

        } else {

            // Insert new record
            $remarksSql = $quote(
                'Share price automatically captured on stage update'
            );

            $query("
                INSERT INTO revenue_due_master
                (
                    tkt_id,
                    company_id,
                    share_price,
                    share_price_date,
                    remarks
                )
                VALUES
                (
                    $ticketSql,
                    $companyId,
                    $sharePriceSql,
                    $sharePriceDateSql,
                    $remarksSql
                )
            ");
        }
    }
}

    $saveStep = 'commit_stage_status';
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
    error_log('Stage status save failed at ' . $saveStep . ' for company ' . $companyId
        . ', ticket ' . $ticket_id . ': ' . $e->getMessage());

    http_response_code(500);
    $failure = array(
        'succes' => false,
        'uom' => '',
        'lead_sync' => 'failed',
        'message' => 'Unable to save the stage change.'
    );
    if ($crediting) {
        $failure['proforma'] = array(
            'status' => 'not_started',
            'step' => $saveStep,
            'message' => 'The stage update failed before automatic PI generation could start.',
            'error_code' => (int)$e->getCode(),
            'invoices' => array()
        );
    }
    echo json_encode($failure);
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

$response = array(
    'succes' => true,
    'uom' => '',
    'lead_sync' => $leadSync
);

if ($crediting) {
    $generatorPath = __DIR__ . '/stage7_credited_proforma.php';
    if (is_readable($generatorPath)) {
        try {
            require_once $generatorPath;
            if (!function_exists('generateStage7CreditedProformas')) {
                throw new RuntimeException('The automatic PI generator function is missing.');
            }
            $response['proforma'] = generateStage7CreditedProformas(
                $conn,
                $ticket_id,
                $companyId,
                $_SESSION['company']
            );
        } catch (Exception $error) {
            $generatorError = $error;
        } catch (Throwable $error) {
            $generatorError = $error;
        }

        if (isset($generatorError)) {
            error_log('Stage 7 PI processing error for company ' . $companyId
                . ', ticket ' . $ticket_id . ': ' . $generatorError->getMessage());
            $response['proforma'] = array(
                'status' => 'unconfirmed',
                'step' => 'run_generator',
                'message' => 'The automatic PI process stopped unexpectedly. Check the PI listing and PHP error log for this ticket.',
                'invoices' => array()
            );
        }
    } else {
        $response['proforma'] = array(
            'status' => 'failed',
            'step' => 'load_generator',
            'message' => 'stage7_credited_proforma.php is missing or unreadable.',
            'invoices' => array()
        );
    }
}

echo json_encode($response);
