<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */

function mudsFeeCorrectionResponse($asJson, $status, $message, $values = array())
{
    http_response_code($status);
    if ($asJson) {
        ob_clean();
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(array_merge(array('message' => $message), $values));
    } else {
        echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    }
    exit;
}

function mudsFeeCorrectionQuery($conn, $sql, $types, $values)
{
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        throw new RuntimeException(mysqli_error($conn));
    }

    $params = array($stmt, $types);
    foreach (array_keys($values) as $key) {
        $params[] = &$values[$key];
    }
    if (!call_user_func_array('mysqli_stmt_bind_param', $params) || !mysqli_stmt_execute($stmt)) {
        $message = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        throw new RuntimeException($message);
    }

    if (mysqli_stmt_field_count($stmt) === 0) {
        mysqli_stmt_close($stmt);
        return array();
    }

    $result = mysqli_stmt_get_result($stmt);
    if (!$result) {
        $message = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        throw new RuntimeException($message);
    }
    $rows = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    mysqli_free_result($result);
    mysqli_stmt_close($stmt);
    return $rows;
}

function mudsFeeCorrectionHtml($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function mudsFeeCorrectionAuthorize($conn, $val, $asJson)
{
    if (empty($val) || $val != 1 || empty($_SESSION['company_id']) || !isset($_SESSION['user_id'])) {
        mudsFeeCorrectionResponse($asJson, 403, 'Please log in to continue.');
    }

    $companyId = (int) $_SESSION['company_id'];
    $admin = mudsFeeCorrectionQuery($conn, "
        SELECT 1 FROM `user`
        WHERE company_id = ? AND userid = ? AND ( LOWER(TRIM(level)) = 'admin' OR LOWER(TRIM(level)) = 'admin_right' )
        LIMIT 1
    ", 'is', array($companyId, (string) $_SESSION['user_id']));
    if (!$admin) {
        mudsFeeCorrectionResponse($asJson, 403, 'Company administrator access is required.');
    }
    return $companyId;
}

if (defined('MUDS_FEE_CORRECTION_VIEW')) {
    return;
}

ob_start();
require_once __DIR__ . '/chklogin.php';

$method = isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : '';
$isSave = $method === 'POST';
$customerLookup = $method === 'GET' && isset($_GET['customer_options']) && $_GET['customer_options'] === '1';
if (!$isSave && !$customerLookup) {
    header('Allow: GET, POST');
    mudsFeeCorrectionResponse(true, 405, 'Use the correction page to search customers or save an agreement.');
}

try {
    $companyId = mudsFeeCorrectionAuthorize($conn, $val, true);

    if ($customerLookup) {
        $term = isset($_GET['term']) && is_string($_GET['term']) ? trim($_GET['term']) : '';
        $lookupPage = isset($_GET['lookup_page']) && is_string($_GET['lookup_page'])
            ? filter_var($_GET['lookup_page'], FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)))
            : false;
        $lookupPage = $lookupPage === false ? 1 : min($lookupPage, (int) floor(PHP_INT_MAX / 20));
        $lookupOffset = ($lookupPage - 1) * 20;
        $termCustomerId = filter_var($term, FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));

        $customers = mudsFeeCorrectionQuery($conn, "
            SELECT c.sno, c.name
            FROM customer AS c
            WHERE c.company_id = ?
              AND (? = '' OR LOCATE(?, c.name) > 0 OR c.sno = ?)
              AND EXISTS (SELECT 1 FROM agreement_variable AS a WHERE a.cust_id = c.sno)
            ORDER BY c.name, c.sno
            LIMIT 21 OFFSET $lookupOffset
        ", 'issi', array($companyId, $term, $term, $termCustomerId === false ? 0 : $termCustomerId));

        $results = array();
        foreach (array_slice($customers, 0, 20) as $customer) {
            $results[] = array(
                'id' => (string) $customer['sno'],
                'text' => $customer['name'] . ' (#' . $customer['sno'] . ')'
            );
        }
        mudsFeeCorrectionResponse(true, 200, '', array(
            'results' => $results,
            'pagination' => array('more' => php8_count($customers) > 20)
        ));
    }

    if ($isSave) {
        $fields = array('token', 'agreement_id', 'fee_type', 'percentage', 'previous_fee_type', 'previous_percentage');
        foreach ($fields as $field) {
            if (!isset($_POST[$field]) || !is_string($_POST[$field])) {
                mudsFeeCorrectionResponse(true, 400, 'Invalid update request.');
            }
        }

        $token = isset($_SESSION['muds_fee_correction_token']) ? $_SESSION['muds_fee_correction_token'] : '';
        $tokenMatches = $token !== '' && (function_exists('hash_equals')
            ? hash_equals($token, $_POST['token']) : $token === $_POST['token']);
        if (!$tokenMatches) {
            mudsFeeCorrectionResponse(true, 403, 'Please reload this page before saving.');
        }

        $agreementId = filter_var($_POST['agreement_id'], FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
        $feeType = $_POST['fee_type'];
        if ($agreementId === false || !in_array($feeType, array('1', '2'), true)) {
            mudsFeeCorrectionResponse(true, 422, 'Select Fixed or Percentage.');
        }

        $percentage = $feeType === '2' ? trim($_POST['percentage']) : '';
        if ($feeType === '2' && !preg_match('/^[0-9]+(?:\.[0-9]+)?$/D', $percentage)) {
            mudsFeeCorrectionResponse(true, 422, 'Enter a number without the % sign.');
        }

        // Match the values last seen by this editor so another tab cannot overwrite a newer save.
        mudsFeeCorrectionQuery($conn, "
            UPDATE agreement_variable AS a
            INNER JOIN customer AS c ON c.sno = a.cust_id AND c.company_id = ?
            SET a.muds_fee_option = ?, a.percentage = ?
            WHERE a.sno = ?
              AND CAST(COALESCE(a.muds_fee_option, '') AS BINARY) = CAST(? AS BINARY)
              AND CAST(COALESCE(a.percentage, '') AS BINARY) = CAST(? AS BINARY)
        ", 'ississ', array($companyId, $feeType, $percentage, $agreementId, $_POST['previous_fee_type'], $_POST['previous_percentage']));

        $saved = mudsFeeCorrectionQuery($conn, "
            SELECT a.muds_fee_option, a.percentage
            FROM agreement_variable AS a
            INNER JOIN customer AS c ON c.sno = a.cust_id AND c.company_id = ?
            WHERE a.sno = ?
            LIMIT 1
        ", 'ii', array($companyId, $agreementId));
        if (!$saved) {
            mudsFeeCorrectionResponse(true, 404, 'Agreement was not found in this company.');
        }

        $savedFee = (string) $saved[0]['muds_fee_option'];
        $savedPercentage = (string) $saved[0]['percentage'];
        // A numeric column may return normalized decimal precision.
        $samePercentage = $savedPercentage === $percentage
            || ($feeType === '2' && is_numeric($savedPercentage) && (float) $savedPercentage === (float) $percentage);
        if ($savedFee !== $feeType || !$samePercentage) {
            mudsFeeCorrectionResponse(true, 409, 'The agreement changed or the value could not be saved exactly. Reload and review it.');
        }

        mudsFeeCorrectionResponse(true, 200, 'Saved.', array('fee_type' => $savedFee, 'percentage' => $savedPercentage));
    }

} catch (Exception $error) {
    error_log('Muds fee correction AJAX: ' . $error->getMessage());
    mudsFeeCorrectionResponse(true, 500, 'The agreement data could not be processed.');
}
