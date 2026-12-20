<?php
die;
// Install in the ERP admin directory. This preview only writes to email_history_test.
// Keep the existing test page accessible from CLI and browser.
if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
}
function piReminderTestError($message)
{
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, $message);
    } else {
        echo $message;
    }
}
// Monday/Friday strictly after the supplied calendar date.
function piNextReminderDate($date)
{
    $day = new DateTime(substr((string) $date, 0, 10));
    $weekday = (int) $day->format('N');
    $days = $weekday < 5 ? 5 - $weekday : 8 - $weekday;
    $day->modify('+' . $days . ' days');
    return $day->format('Y-m-d');
}

date_default_timezone_set('Asia/Kolkata');
$today = date('Y-m-d');
$maxReminders = 10;
// Preview the next scheduled run even when today is not Monday or Friday.
$scheduledDate = in_array(date('N'), array('1', '5'), true) ? $today : piNextReminderDate($today);
$companyId = 527;
$company = 'Muds Management Private Limited';
$root = dirname(__DIR__);
if (empty($_SERVER['DOCUMENT_ROOT'])) {
    $_SERVER['DOCUMENT_ROOT'] = $root;
}
require_once $root . '/config.php';
date_default_timezone_set('Asia/Kolkata');

if (!isset($conn) || !($conn instanceof mysqli) || !defined('SITE_URL')) {
    piReminderTestError("ERP database connection or SITE_URL is missing.\n");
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
$companySql = $quote($company);
$todaySql = $quote($scheduledDate);
$exitCode = 0;
$previewInsert = null;
$testUser = 'Auto PI Reminder Cron';
$testType = 'Auto Proforma Invoice Reminder';

try {
    $previewInsert = mysqli_prepare($conn, "
        INSERT INTO mudsborg_email_history.email_history_test
            (ticket_id, user_id, date, type, status, company_id, from_email, to_email, message, subject, mail_status)
        VALUES (?, ?, ?, ?, 'Queued', ?, ?, ?, ?, ?, 0)
    ");
    if (!$previewInsert) {
        throw new RuntimeException(mysqli_error($conn));
    }

    $templates = array();
    $templateRows = $query("
        SELECT sno, template_name, sender_email, subject, text
        FROM stage_email_template
        WHERE sno = 33 OR template_name LIKE 'Automatic_Invoice : Reminder %'
        ORDER BY sno DESC
    ");
    while ($template = mysqli_fetch_assoc($templateRows)) {
        if ((int) $template['sno'] === 33) {
            $templates[1] = $template;
        } elseif (preg_match('/^Automatic_Invoice : Reminder ([2-9]|[1-9][0-9]+)$/D', $template['template_name'], $match)
            && !isset($templates[(int) $match[1]])) {
            $templates[(int) $match[1]] = $template;
        }
    }
    if (!isset($templates[1])) {
        throw new RuntimeException('Reminder 1 template (ID 33) is missing.');
    }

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
          AND pi.s_date >= '1000-01-01' AND pi.s_date < $todaySql
          AND pre.ticket_id IS NOT NULL AND TRIM(pre.ticket_id) <> ''
        GROUP BY pi.sno, pi.invoice_no, pi.invoice_to, pi.s_date, pi.due_date, pi.total
        ORDER BY pi.sno
    ");

    $eligible = 0;
    $stored = 0;
    $paid = 0;
    $skipped = 0;
    $completed = 0;
    $notScheduledYet = 0;
    $failed = 0;
    while ($pi = mysqli_fetch_assoc($invoices)) {
        $piId = (int) $pi['sno'];
        $invoiceNo = trim((string) $pi['invoice_no']);
        $displayTicket = (string) $pi['display_ticket'];
        if ($piId <= 0 || $invoiceNo === '' || $displayTicket !== (string) $pi['last_display_ticket']) {
            $skipped++;
            continue;
        }

        $progress = mysqli_fetch_assoc($query("
            SELECT COALESCE(MAX(CASE WHEN status = 'Sent' THEN reminder_no ELSE 0 END), 0) AS last_sent,
                   MAX(CASE WHEN status = 'Sent' THEN reminder_date ELSE NULL END) AS last_sent_date,
                   MAX(CASE WHEN reminder_date = $todaySql OR status = 'Sending' THEN 1 ELSE 0 END) AS blocked
            FROM pi_reminder_send_history
            WHERE company_id = $companyId AND pi_id = $piId
        "));
        if ((int) $progress['blocked'] === 1) {
            $skipped++;
            continue;
        }
        $reminderNo = (int) $progress['last_sent'] + 1;
        if ($reminderNo > $maxReminders) {
            $completed++;
            continue;
        }

        $previousDate = !empty($progress['last_sent_date']) ? $progress['last_sent_date'] : $pi['s_date'];
        $nextReminderDate = piNextReminderDate($previousDate);
        if ($nextReminderDate > $scheduledDate) {
            $notScheduledYet++;
            continue;
        }

        // Compare tax-inclusive PI total to posted allocations for the linked tax invoice(s).
        $displaySql = $quote($displayTicket);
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
            $paid++;
            continue;
        }

        $baseTicket = substr($displayTicket, -2) === ' A' ? substr($displayTicket, 0, -2) : $displayTicket;
        $baseSql = $quote($baseTicket);
        $ticketRows = $query("
            SELECT t.tkt_id, t.cust_id, t.name_of_script, t.no_of_shares,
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
            $skipped++;
            continue;
        }

        $template = isset($templates[$reminderNo]) ? $templates[$reminderNo] : $templates[1];
        if (!isset($templates[$reminderNo])) {
            // Reuse the approved first template if a numbered template is not configured.
            $template['subject'] = preg_replace('/(\bREMINDER\s+)1\b/i', '${1}' . $reminderNo, (string) $template['subject']);
            $template['text'] = preg_replace('/(\bREMINDER\s+)1\b/i', '${1}' . $reminderNo, (string) $template['text']);
        }
        $templateId = (int) $template['sno'];
        $sender = trim((string) $template['sender_email']);
        if (!filter_var($sender, FILTER_VALIDATE_EMAIL)
            || trim((string) $template['subject']) === '' || trim((string) $template['text']) === '') {
            $failed++;
            piReminderTestError("PI $piId: reminder template $templateId has missing sender, subject or body.\n");
            continue;
        }

        $ticketSql = $quote($ticket['tkt_id']);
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
            piReminderTestError("PI $piId: invoice date is missing.\n");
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
            '{{Reminder_Number}}' => (string) $reminderNo,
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
        $eligible++;
        $ticketId = (string) $ticket['tkt_id'];
        if (!mysqli_stmt_bind_param($previewInsert, 'ssssissss',
            $ticketId, $testUser, $today, $testType, $companyId, $sender, $recipient, $body, $subject
        ) || !mysqli_stmt_execute($previewInsert)) {
            $failed++;
            piReminderTestError("PI $piId: preview insert failed: " . mysqli_stmt_error($previewInsert) . "\n");
            continue;
        }
        $stored++;
        echo "PI $invoiceNo | Reminder $reminderNo | Scheduled $scheduledDate | Due " . date('Y-m-d', $dueDate) . " | Balance INR " . number_format($outstanding, 2) . " | Preview stored\n";
    }

    echo "Test mode | Scheduled: $scheduledDate | Eligible: $eligible | Stored: $stored | Paid: $paid"
        . " | Skipped: $skipped | Completed 10: $completed | Not scheduled yet: $notScheduledYet | Failed: $failed\n";
    if ($failed) {
        $exitCode = 1;
    }
} catch (Exception $error) {
    piReminderTestError('PI reminder preview failed: ' . $error->getMessage() . "\n");
    $exitCode = 1;
}

if ($previewInsert) {
    mysqli_stmt_close($previewInsert);
}
exit($exitCode);
