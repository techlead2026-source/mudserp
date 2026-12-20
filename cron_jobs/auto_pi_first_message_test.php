<?php
// Install in the ERP admin directory. This preview only writes to email_history_test.
// Keep the existing test page accessible from CLI and browser.
if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);
$piStep = 'startup';
$piDone = false;
$piReserve = str_repeat('x', 65536);
function piTrace527($stage) {
    global $piStep;
    $piStep = $stage;
    error_log('[AUTO-PI-TEST] ' . $stage);
}
function piStop527() {
    global $piStep, $piDone, $piReserve;
    $piReserve = null;
    if ($piDone) return;
    $last = error_get_last();
    $info = "Stopped during $piStep (PHP " . PHP_VERSION . ")";
    if ($last && in_array($last['type'], array(E_ERROR,E_PARSE,E_COMPILE_ERROR,E_USER_ERROR,E_RECOVERABLE_ERROR))) {
        $info .= ' in ' . basename($last['file']) . ' line ' . $last['line'];
        error_log('[AUTO-PI-TEST] ' . $last['message']);
    }
    error_log('[AUTO-PI-TEST] ' . $info);
    if (!headers_sent() && PHP_SAPI !== 'cli') {
        header('Content-Type: text/plain; charset=UTF-8');
        if (function_exists('http_response_code')) http_response_code(200);
    }
    echo PHP_EOL . $info . ". See PHP error_log for [AUTO-PI-TEST]." . PHP_EOL;
}
register_shutdown_function('piStop527');
piTrace527('startup PHP ' . PHP_VERSION);
if (!extension_loaded('mysqli')) exit("Missing mysqli extension.\n");
function piFirstTestError($message)
{
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, $message);
    } else {
        echo $message;
    }
}
date_default_timezone_set('Asia/Kolkata');
$companyId = 527;
$company = 'Muds Management Private Limited';
$root = dirname(__DIR__);
if (empty($_SERVER['DOCUMENT_ROOT'])) {
    $_SERVER['DOCUMENT_ROOT'] = $root;
}
piTrace527('locating config.php');
if (!is_file($root . '/config.php') && is_file($_SERVER['DOCUMENT_ROOT'] . '/config.php')) {
    $root = rtrim($_SERVER['DOCUMENT_ROOT'], '/');
}
if (!is_readable($root . '/config.php')) {
    exit("Missing config.php. Install this file directly inside /admin/.");
}
piTrace527('loading config.php');
try {
    require_once $root . '/config.php';
} catch (Exception $e) {
    error_log('[AUTO-PI-TEST] ' . $e->getMessage());
    exit("Config exception. Check PHP error_log.\n");
}
piTrace527('checking mysqli and SITE_URL');
date_default_timezone_set('Asia/Kolkata');
$today = date('Y-m-d');
$companyId = 527;
$company = 'Muds Management Private Limited';
date_default_timezone_set('Asia/Kolkata');

if (!isset($conn) || !($conn instanceof mysqli) || !defined('SITE_URL')) {
    piFirstTestError("ERP database connection or SITE_URL is missing.\n");
    exit(1);
}
$quote = function ($value) use ($conn) {
    return "'" . mysqli_real_escape_string($conn, (string) $value) . "'";
};
$query = function ($sql) use ($conn) {
    $result = mysqli_query($conn, $sql);
    if ($result === false) {
        throw new RuntimeException(mysqli_error($conn));
    }
    return $result;
};
piTrace527('checking connection');
$companySql = $quote($company);
$exitCode = 0;
$previewInsert = null;
$testUser = 'Auto PI First';
$locked = false;
try {
    piTrace527("acquiring lock");
    $lock = mysqli_fetch_row($query("SELECT GET_LOCK('mmpl_first_pi_test_527', 5)"));
    if ((int)$lock[0] !== 1) {
        throw new RuntimeException('Another first message job is running. Retry later.');
    }
    $locked = true;
    piTrace527('preparing insert');
        $ccColumn = '';
    $columns = $query("SHOW COLUMNS FROM mudsborg_email_history.email_history_test");
    while ($col = mysqli_fetch_assoc($columns)) {
        $available[strtolower($col['Field'])] = true;
    }
    foreach (array('cc_email', 'cc', 'email_cc', 'cc_mail', 'ccemail') as $candidate) {
        if (isset($available[$candidate])) {
            $ccColumn = $candidate;
            break;
        }
    }
    if ($ccColumn === '') {
        exit("Missing CC column in email_history_test. Add cc_email TEXT NULL first.");
    }
    $previewInsert = mysqli_prepare($conn, "
        INSERT INTO mudsborg_email_history.email_history_test
            (ticket_id, user_id, date, type, status, company_id, from_email, to_email, `$ccColumn`, message, subject, mail_status)
        VALUES (?, ?, ?, ?, 'Queued', ?, ?, ?, ?, ?, ?, 0)
    ");
    if (!$previewInsert) {
        throw new RuntimeException(mysqli_error($conn));
    }

    piTrace527('loading template');
        $templateRows = $query("
        SELECT sno, template_name, sender_email, subject, text
        FROM stage_email_template
        WHERE template_name = 'Automatic_Invoice'
        ORDER BY sno DESC LIMIT 1
    ");
    $template = mysqli_fetch_assoc($templateRows);
    if (!$template) {
        throw new RuntimeException('Automatic_Invoice template missing.');
    }
    $tomorrowSql = $quote(date('Y-m-d', strtotime('+1 day')));
    piTrace527('matching PI');
        $invoices = $query("
        SELECT pi.sno, pi.invoice_no, pi.invoice_to, pi.s_date, pi.due_date, pi.total,
               MIN(pre.ticket_id) AS display_ticket, MAX(pre.ticket_id) AS last_display_ticket
        FROM proforma_invoice AS pi
        INNER JOIN proforma_sales AS sale
            ON sale.sno = pi.sales_id AND sale.invoice = pi.invoice_no AND sale.company = pi.company
        INNER JOIN proforma_pre AS pre
            ON pre.maxid = sale.maxid AND pre.session_id = sale.session_id
           AND pre.company_id = $companyId
        WHERE pi.company = $companySql AND pi.is_auto_pi = 1
          AND pi.s_date >= '1000-01-01' AND pi.s_date < $tomorrowSql
          AND pre.ticket_id IS NOT NULL AND TRIM(pre.ticket_id) <> ''
        GROUP BY pi.sno, pi.invoice_no, pi.invoice_to, pi.s_date, pi.due_date, pi.total
        ORDER BY pi.sno
    ");

    if (!mysqli_num_rows($invoices)) {
        echo "No matching Auto PIs. Check company, date, sale and ticket mapping.\n";
    }
    $eligible = 0;
    $stored = 0;
    $paid = 0;
    $skipped = 0;
    $duplicates = 0;
    $failed = 0;
    while ($pi = mysqli_fetch_assoc($invoices)) {
        $piId = (int) $pi['sno'];
        $invoiceNo = trim((string) $pi['invoice_no']);
        $piLabel = $invoiceNo !== '' ? "PI $invoiceNo" : "PI (ID $piId)";
        $displayTicket = (string) $pi['display_ticket'];
        if ($piId <= 0 || $invoiceNo === '' || $displayTicket !== (string) $pi['last_display_ticket']) {
            echo "$piLabel | Invoice number or ticket mapping mismatch.\n";
            $skipped++;
            continue;
        }

        // Compare tax-inclusive PI total to posted allocations for the linked tax invoice(s).
        $displaySql = $quote($displayTicket);
        piTrace527('checking payments');
        $payment = mysqli_fetch_assoc($query("
            SELECT COALESCE(SUM(COALESCE(b.credit, 0) - COALESCE(b.debit, 0)), 0) AS received
            FROM bank_trans_with_ticket AS b
            WHERE b.company_id = $companyId AND b.company = $companySql AND b.ticket_id = $displaySql
              AND b.invoice_id IN (
                  SELECT ti.invoice_no FROM invoice AS ti
                  WHERE ti.source_pi_id = $piId AND ti.company = $companySql
              )
        "));
        $invoiceTotal = round((float) $pi['total'], 2);
        $amountPaid = max(0, round((float) $payment['received'], 2));
        $outstanding = max(0, round($invoiceTotal - $amountPaid, 2));
        if ($outstanding <= 0) {
            echo "$piLabel | No outstanding balance.\n";
            $paid++;
            continue;
        }

        $baseTicket = substr($displayTicket, -2) === ' A' ? substr($displayTicket, 0, -2) : $displayTicket;
        $baseSql = $quote($baseTicket);
        piTrace527('matching ticket');
        $ticketRows = $query("
            SELECT t.tkt_id, t.cust_id, t.assign_to, t.name_of_script, t.no_of_shares,
                   s.stage7, s.no_of_shares_as_per_rta
            FROM support_tktdetails AS t
            LEFT JOIN stage_master_status AS s
                ON s.cust_id = t.tkt_id AND s.company_id = t.company_id
            WHERE t.company_id = $companyId
              AND (
                  (t.sub_ticket = $displaySql AND t.sub_ticket NOT IN ('', '0', ' A'))
                  OR (
                      t.tkt_id = $baseSql
                      AND CASE
                          WHEN t.sub_ticket = ' A' THEN CONCAT(t.tkt_id, t.sub_ticket)
                          WHEN t.sub_ticket IS NULL OR t.sub_ticket IN ('', '0') THEN CONCAT(t.tkt_id)
                          ELSE t.sub_ticket
                      END = $displaySql
                  )
              )
            LIMIT 2
        ");
        $ticket = mysqli_fetch_assoc($ticketRows);
        $recipient = $ticket ? trim((string) $ticket['cust_id']) : '';
        if (!$ticket || mysqli_num_rows($ticketRows) !== 1 || strtoupper(trim((string) $ticket['stage7'])) !== 'CREDITED'
            || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            echo "$piLabel | " . (!$ticket ? 'Ticket missing' : (mysqli_num_rows($ticketRows) !== 1 ? 'Multiple ticket matches' :
                (strtoupper(trim((string)$ticket['stage7'])) !== 'CREDITED' ? 'Stage 7 is not CREDITED' : 'Invalid customer email'))) . PHP_EOL;
            $skipped++;
            continue;
        }

        $testType = 'Auto Proforma Invoice';
        $typeSql = $quote($testType);
        $legacySql = $quote('First PI #' . $piId);
        $marker = '<!--first-pi-' . $piId . '-->';
        $markerSql = $quote($marker);
        $ticketSql = $quote($ticket['tkt_id']);
        $numberPattern = $quote('(^|[^0-9])' . preg_quote($invoiceNo) . '([^0-9]|$)');
        $linkSql = $quote('nid=' . base64_encode($invoiceNo) . '&');
        piTrace527('checking duplicates');
        $existing = $query("
            SELECT 1 FROM mudsborg_email_history.email_history_test
            WHERE company_id = $companyId AND (
                type = $legacySql OR (type = $typeSql AND (
                    LOCATE($markerSql, message) > 0 OR (ticket_id = $ticketSql AND (
                        subject REGEXP $numberPattern OR message REGEXP $numberPattern
                        OR LOCATE($linkSql, message) > 0
                    ))
                ))
            ) LIMIT 1
        ");
        if (mysqli_num_rows($existing)) {
            echo "$piLabel | Already stored.\n";
            $duplicates++;
            continue;
        }
        piTrace527('loading RM email');
        $rmId = $quote(trim((string)$ticket['assign_to']));
        $rmRows = $query("SELECT DISTINCT TRIM(email) AS email FROM `user`
                          WHERE company_id = $companyId AND userid = $rmId
                          AND userid <> '' AND TRIM(email) <> '' LIMIT 2");
        $ccList = array('payment@muds.co.in');
        $rm = mysqli_fetch_assoc($rmRows);
        if ($rm && mysqli_num_rows($rmRows) === 1 && filter_var($rm['email'], FILTER_VALIDATE_EMAIL)) {
            if (strcasecmp($rm['email'], $ccList[0]) !== 0 && strcasecmp($rm['email'], $recipient) !== 0) {
                $ccList[] = $rm['email'];
            }
        } else {
            echo "$piLabel | Missing, invalid or ambiguous RM email. Only Payment included in CC.\n";
        }
        $ccEmail = implode(',', $ccList);

        $templateId = (int) $template['sno'];
        $sender = trim((string) $template['sender_email']);
        if (!filter_var($sender, FILTER_VALIDATE_EMAIL)
            || trim((string) $template['subject']) === '' || trim((string) $template['text']) === '') {
            $failed++;
            piFirstTestError("$piLabel | first message template $templateId has missing sender, subject or body.\n");
            continue;
        }

        $ticketSql = $quote($ticket['tkt_id']);
        piTrace527('loading valuation');
        $priceRow = mysqli_fetch_assoc($query("
            SELECT share_price FROM revenue_due_master
            WHERE tkt_id = $ticketSql AND company_id = $companyId LIMIT 1
        "));
        $sharePrice = $priceRow ? (float) $priceRow['share_price'] : 0;
        $rtaShares = (float) $ticket['no_of_shares_as_per_rta'];
        $shares = $rtaShares > 0 ? $rtaShares : (float) $ticket['no_of_shares'];
        $invoiceDate = strtotime((string) $pi['s_date']);
        if ($invoiceDate === false) {
            $skipped++;
            piFirstTestError("$piLabel | invoice date is missing.\n");
            continue;
        }
        $dueDate = strtotime(date('Y-m-d', $invoiceDate) . ' +3 days');

        $pdfUrl = rtrim(SITE_URL, '/') . '/admin/accounts/all_pdf/download_pdf_pro_invoice.php?'
            . http_build_query(array('nid' => base64_encode($invoiceNo), 'company' => base64_encode($company)));
        $values = array(
            '{{Ticket_ID}}' => $displayTicket,
            '{{Customer_Name}}' => (string) $pi['invoice_to'],
            '{{Script_Name}}' => (string) $ticket['name_of_script'],
            '{{No_of_Shares}}' => $shares > 0 ? number_format($shares, 0) : '—',
            '{{Valuation_as_per_RTA}}' => $rtaShares > 0 && $sharePrice > 0 ? number_format($rtaShares * $sharePrice, 2) : '—',
            '{{Invoice_Number}}' => $invoiceNo,
            '{{Invoice_Date}}' => date('d-M-Y', $invoiceDate),
            '{{Due_Date}}' => date('d-M-Y', $dueDate),
            '{{Invoice_Amount}}' => number_format($outstanding, 2),
            '{{Invoice_Total}}' => number_format($invoiceTotal, 2),
            '{{Paid_Amount}}' => number_format($amountPaid, 2),
            '{{Download_Link}}' => $pdfUrl
        );
        $subject = strtr((string) $template['subject'], $values);
        $body = strtr((string) $template['text'], array_map(function ($value) {
            return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }, $values));

        $safeUrl = htmlspecialchars($pdfUrl, ENT_QUOTES, 'UTF-8');
        $button = '<br><a href="' . $safeUrl . '" download target="_blank" '
            . 'style="display:inline-block;margin:10px 0;background:#1565c0;color:#ffffff;'
            . 'padding:10px 22px;border-radius:5px;text-decoration:none;font:bold 14px Arial,sans-serif;">'
            . 'Download</a><br>';
        // Allow formatting tags and non-breaking spaces between words.
        $gap = '(?:\\s|&nbsp;|&#160;|\\x{00a0}|<[^>]+>)*';
        $pattern = '~\\battached' . $gap . 'with' . $gap . 'this' . $gap . 'email\\b'
            . '(?:' . $gap . '\\.)?~iu';
        if (strpos($body, $safeUrl) !== false) {
            // Template already contains the download link.
        } elseif (preg_match($pattern, $body, $match, PREG_OFFSET_CAPTURE)) {
            $offset = $match[0][1] + strlen($match[0][0]);
            $body = substr_replace($body, $button, $offset, 0);
        } elseif (stripos($body, '</body>') !== false) {
            $body = substr_replace($body, $button, stripos($body, '</body>'), 0);
        } else {
            $body .= $button;
        }
        $body = $marker . $body;
        $eligible++;
        $ticketId = (string) $ticket['tkt_id'];
        piTrace527('saving preview');
        if (!mysqli_stmt_bind_param($previewInsert, 'ssssisssss',
            $ticketId, $testUser, $today, $testType, $companyId, $sender, $recipient, $ccEmail, $body, $subject
        ) || !mysqli_stmt_execute($previewInsert)) {
            $failed++;
            piFirstTestError("$piLabel | preview insert failed: " . mysqli_stmt_error($previewInsert) . "\n");
            continue;
        }
        $stored++;
        echo "PI $invoiceNo | First message stored\n";
    }
    echo "Test mode | Eligible: $eligible | Stored: $stored | Already stored: $duplicates"
        . " | Paid: $paid | Skipped: $skipped | Failed: $failed\n";
    if ($failed) {
        $exitCode = 1;
    }
} catch (Error $error) {
    error_log($error->getMessage());
    piFirstTestError("PHP error while $piStep. Check server log.\n");
    $exitCode = 1;
} catch (Exception $error) {
    error_log('[AUTO-PI-TEST] ' . $error->getMessage());
    piFirstTestError("Failed while $piStep (code " . $error->getCode() . "). Check PHP error_log.\n");
    $exitCode = 1;
}
{
    if ($locked) {
        mysqli_query($conn, "SELECT RELEASE_LOCK('mmpl_first_pi_test_527')");
    }
}

if ($previewInsert) {
    mysqli_stmt_close($previewInsert);
}
piTrace527('finished code ' . $exitCode);
$piDone = true;
exit($exitCode);
