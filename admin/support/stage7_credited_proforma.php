<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
// Include this file from the authenticated stage update handler after its COMMIT.
function stage7PiWords($n) {
    $small = explode(' ', 'Zero One Two Three Four Five Six Seven Eight Nine Ten Eleven Twelve Thirteen Fourteen Fifteen Sixteen Seventeen Eighteen Nineteen');
    $tens = explode(' ', 'Zero Ten Twenty Thirty Forty Fifty Sixty Seventy Eighty Ninety');
    if ($n < 20) return $small[$n];
    foreach (array(10000000=>'Crore', 100000=>'Lakh', 1000=>'Thousand', 100=>'Hundred', 10=>'') as $base=>$label) {
        if ($n >= $base) {
            $count = (int)floor($n / $base);
            $prefix = $base == 10 ? $tens[$count] : stage7PiWords($count) . ' ' . $label;
            return $prefix . ($n % $base ? ' ' . stage7PiWords($n % $base) : '');
        }
    }
}

function stage7PiQuery($conn, $sql)
{
    $result = mysqli_query($conn, $sql);
    if ($result === false) {
        throw new RuntimeException(mysqli_error($conn), mysqli_errno($conn));
    }

    return $result;
}

function stage7PiMilestoneIsDue($stage, $stageLogs, $ticketDate, &$reason = null)
{
    $rules = array(
        'ISR Forms' => array(2, array('CUSTOMER PENDING', 'CP (7 Days)', 'CP (15 Days)', 'CP (30 Days)', 'CP (60 Days)')),
        'RTA Confirmation' => array(2, array('DONE')),
        'SRN Filing' => array(2, array('VR PENDING')),
        'SRN Approved' => array(3, array('DONE'))
    );

    if (isset($rules[$stage])) {
        list($stageNumber, $statuses) = $rules[$stage];
        foreach ($statuses as $status) {
            if (isset($stageLogs[$stageNumber][$status])) {
                return true;
            }
        }
        $reason = 'Stage ' . $stageNumber . ' has no qualifying status history ('
            . implode(', ', $statuses) . ').';
        return false;
    }

    if (preg_match('/^Within (30|60|90|120|150|180) Days$/D', $stage, $match)) {
        $dueTimestamp = strtotime($ticketDate . ' +' . $match[1] . ' days');

        if ($dueTimestamp === false) {
            $reason = 'The milestone due date could not be calculated from the ticket date.';
            return false;
        }

        $dueDate = date('Y-m-d', $dueTimestamp);
        if (date('Y-m-d') > $dueDate) {
            return true;
        }

        $reason = 'The milestone becomes eligible after ' . $dueDate . '.';
        return false;
    }

    $reason = 'This milestone has no automatic due rule.';
    return false;
}

function stage7PiQueueEmail($conn, $ticketId, $companyId, $company, $invoice)
{
    $invoiceNo = $invoice['invoice_no'];
    $recipient = $invoice['recipient'];
    $customerName = $invoice['name'];
    $scriptName = $invoice['script_name'];
    // Production emails go to the ticket customer.
    $dryRun = false;
    if ($dryRun) {
        $recipient = 'techlead2026@gmail.com';
    }

    $recipient = trim((string) $recipient);
    if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
        return array(
            'status' => 'skipped',
            'message' => $dryRun ? 'The dry-run recipient address is invalid.'
                : 'The ticket customer has no valid email address.'
        );
    }

    $quote = function ($value) use ($conn) {
        return "'" . mysqli_real_escape_string($conn, (string) $value) . "'";
    };
    $companyId = (int) $companyId;
    $ticketSql = $quote($ticketId);
    $companySql = $quote($company);
    $mailType = 'Auto Proforma Invoice';
    $typeSql = $quote($mailType);
    $templateNameSql = $quote('Automatic_Invoice');
    $templateResult = stage7PiQuery($conn, "
        SELECT text, subject FROM stage_email_template
        WHERE template_name = $templateNameSql
        LIMIT 1
    ");
    $template = mysqli_fetch_assoc($templateResult);
    if (!$template || trim((string) $template['text']) === '' || trim((string) $template['subject']) === '') {
        return array('status' => 'failed', 'message' => 'The Automatic_Invoice email template is missing or incomplete.');
    }

    $recipientSql = $quote($recipient);
    $senderResult = stage7PiQuery($conn, "
        SELECT b_email FROM `user`
        WHERE company = $companySql AND level = 'admin'
          AND b_email IS NOT NULL AND TRIM(b_email) <> ''
        ORDER BY sno ASC LIMIT 1
    ");
    $admin = mysqli_fetch_assoc($senderResult);
    $sender = $admin ? trim($admin['b_email']) : '';
    if (!filter_var($sender, FILTER_VALIDATE_EMAIL)) {
        $sender = 'no-reply@borgsoftware.com';
    }

    $baseUrl = SITE_URL;
    $downloadUrl = $baseUrl . '/admin/accounts/all_pdf/download_pdf_pro_invoice.php?' . http_build_query(array(
        'nid' => base64_encode((string) $invoiceNo),
        'company' => base64_encode((string) $company)
    ));
    $rtaShares = (int) $invoice['rta_shares'];
    $shares = $rtaShares > 0 ? $rtaShares : (int) $invoice['agreement_shares'];
	
	
    // $rtaValuation = '—';
    // if ($rtaShares > 0 && $invoice['report_script_name'] !== '') {
        // $scriptSql = $quote($invoice['report_script_name']);
        // $priceResult = stage7PiQuery($conn, "
            // SELECT last_pricee
            // FROM script_master_bouns_year
            // WHERE script_namee = $scriptSql
            // LIMIT 1
        // ");
        // $price = mysqli_fetch_assoc($priceResult);
        // if ($price && is_numeric($price['last_pricee'])) {
          
            // $rtaValuation = number_format($rtaShares * (int) $price['last_pricee'], 2);
        // }
    // }
	
	$rtaValuation = '—';

$priceResult = stage7PiQuery($conn, "
    SELECT share_price
    FROM revenue_due_master
    WHERE tkt_id = $ticketSql
    AND company_id = $companyId
    LIMIT 1
");

$price = mysqli_fetch_assoc($priceResult);

$sharePrice = $price
    ? (float)$price['share_price']
    : 0;

if ($rtaShares > 0) {
    $rtaValuation = number_format(
        round($rtaShares * $sharePrice, 2),
        2
    );
}

    $values = array(
        '{$invoice_no}' => (string) $invoiceNo,
        '{$ticket_id}' => (string) $ticketId,
        '{$company_name}' => (string) $company,
        '{$customer_name}' => (string) $customerName,
        '{$name}' => (string) $customerName,
        '{$download_link}' => $downloadUrl,
        '{{Customer_Name}}' => (string) $customerName,
        '{{Invoice_Number}}' => (string) $invoiceNo,
        '{{Script_Name}}' => (string) $scriptName,
        '{{Ticket_ID}}' => (string) $ticketId,
        '{{No_of_Shares}}' => $shares > 0 ? number_format($shares) : '—',
        '{{Valuation_as_per_RTA}}' => $rtaValuation,
        '{{Invoice_Date}}' => date('d-M-Y', strtotime($invoice['invoice_date'])),
        '{{Invoice_Amount}}' => number_format((float) $invoice['invoice_amount'], 2),
        '{{Due_Date}}' => date('d-M-Y', strtotime($invoice['due_date'])),
        '{{Download_Link}}' => $downloadUrl
    );
    $templateSubject = preg_replace('/^\s*\[DRY RUN\]\s*/i', '', (string) $template['subject']);
    // Repair dash text saved with the wrong encoding in existing templates.
    $templateSubject = str_replace(array('â€“', 'â€”'), array('–', '—'), $templateSubject);
    $subject = strtr($templateSubject, $values);
    $htmlValues = array_map(function ($value) {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }, $values);
    $body = (string) $template['text'];
    $message = strtr($body, $htmlValues);
    if (strpos($body, '{$download_link}') === false && strpos($body, '{{Download_Link}}') === false) {
        $message .= '<p><a href="' . $htmlValues['{$download_link}'] . '">Download Invoice</a></p>';
    }

    // The company numbering lock remains held during this lookup and insert.
    // Use the invoice link as the identity so a template subject can be shared by all invoices.
    $invoiceLinkSql = $quote($htmlValues['{$download_link}']);
    $existing = stage7PiQuery($conn, "
        SELECT 1
        FROM mudsborg_email_history.email_history
        WHERE company_id = $companyId AND ticket_id = $ticketSql
          AND type = $typeSql AND to_email = $recipientSql
          AND LOCATE($invoiceLinkSql, message) > 0
        LIMIT 1
    ");
    if (mysqli_fetch_row($existing)) {
        return array('status' => 'already_queued', 'dry_run' => $dryRun);
    }

    $userId = isset($_SESSION['user_id']) ? (string) $_SESSION['user_id'] : '';
    // Dry run overrides only To. The queue keeps the requested CC recipients.
    $ccEmail = 'payment@muds.co.in';
    $assignedUser = isset($invoice['assign_to']) ? trim((string) $invoice['assign_to']) : '';
    if ($assignedUser !== '') {
        $assignedUserSql = $quote($assignedUser);
        $assigneeRows = stage7PiQuery($conn, "
            SELECT DISTINCT TRIM(email) AS email
            FROM `user`
            WHERE company_id = $companyId AND userid = $assignedUserSql
              AND TRIM(email) <> ''
            LIMIT 2
        ");
        if (mysqli_num_rows($assigneeRows) === 1) {
            $assignee = mysqli_fetch_assoc($assigneeRows);
            $email = $assignee['email'];
            if (filter_var($email, FILTER_VALIDATE_EMAIL) && strcasecmp($email, $ccEmail) !== 0) {
                $ccEmail .= ',' . $email;
            }
        }
    }

    $queueDate = date('Y-m-d');
    $statement = mysqli_prepare($conn, "
        INSERT INTO mudsborg_email_history.email_history
            (ticket_id, user_id, date, type, status, company_id, from_email, to_email, cc_email, message, subject, mail_status)
        VALUES (?, ?, ?, ?, 'Queued', ?, ?, ?, ?, ?, ?, 0)
    ");
    if ($statement === false) {
        throw new RuntimeException(mysqli_error($conn), mysqli_errno($conn));
    }

    try {
        if (!mysqli_stmt_bind_param($statement, 'ssssisssss',
            $ticketId, $userId, $queueDate, $mailType, $companyId, $sender, $recipient, $ccEmail, $message, $subject
        ) || !mysqli_stmt_execute($statement)) {
            throw new RuntimeException(mysqli_stmt_error($statement), mysqli_stmt_errno($statement));
        }
    } catch (Exception $error) {
        mysqli_stmt_close($statement);
        throw $error;
    }
    mysqli_stmt_close($statement);

    return array(
        'status' => 'queued',
        'dry_run' => $dryRun,
        'message' => 'The proforma invoice email was queued.'
    );
}

function stage7PiRecordSent($conn, $ticketSql, $companyId, $actorSql)
{
    $tables = stage7PiQuery($conn, "
        SELECT TABLE_NAME FROM information_schema.TABLES
        WHERE TABLE_SCHEMA = DATABASE() AND ENGINE = 'InnoDB'
          AND TABLE_NAME IN ('stage_master_status', 'stage_status_log')
    ");
    if (mysqli_num_rows($tables) !== 2) {
        throw new RuntimeException('Both stage tables must support rollback (InnoDB).');
    }

    stage7PiQuery($conn, 'START TRANSACTION');
    try {
        $rows = stage7PiQuery($conn, "
            SELECT stage7 FROM stage_master_status
            WHERE company_id = $companyId AND cust_id = $ticketSql FOR UPDATE
        ");
        if (mysqli_num_rows($rows) !== 1) {
            throw new RuntimeException('Missing or ambiguous Stage 7 record.');
        }
        $row = mysqli_fetch_assoc($rows);
        if (strtoupper(trim($row['stage7'])) !== 'CREDITED') {
            stage7PiQuery($conn, 'ROLLBACK');
            return array('status' => 'skipped', 'message' => 'Stage 7 is no longer CREDITED.');
        }
        $oldSql = "'" . mysqli_real_escape_string($conn, $row['stage7']) . "'";
        stage7PiQuery($conn, "
            UPDATE stage_master_status SET stage7 = 'INVOICE SENT'
            WHERE company_id = $companyId AND cust_id = $ticketSql
              AND UPPER(TRIM(stage7)) = 'CREDITED'
        ");
        if (mysqli_affected_rows($conn) !== 1) {
            throw new RuntimeException('Stage 7 update failed.');
        }
        stage7PiQuery($conn, "
            INSERT INTO stage_status_log
                (ticket_id, stage_number, last_status, cruent_status, cruent_updated, created_by, status_type)
            VALUES ($ticketSql, 7, $oldSql, 'INVOICE SENT', NOW(), $actorSql, '0')
        ");
        stage7PiQuery($conn, 'COMMIT');
        return array('status' => 'updated', 'stage7' => 'INVOICE SENT');
    } catch (Exception $error) {
        stage7PiQuery($conn, 'ROLLBACK');
        throw $error;
    }
}

function generateStage7CreditedProformas($conn, $ticketId, $companyId, $company)
{
    $companyId = (int) $companyId;
    $query = function ($sql) use ($conn) {
        return stage7PiQuery($conn, $sql);
    };
    $quote = function ($value) use ($conn) {
        return "'" . mysqli_real_escape_string($conn, (string) $value) . "'";
    };
    $ticketSql = $quote($ticketId);
    $companySql = $quote($company);
    $lockSql = $quote('stage7-pi-' . sha1($company));
    $lockHeld = false;
    $step = 'start_transaction';
    $reasons = array();
    $mailJob = null;

    $generate = function () use ($conn, $query, $quote, $ticketSql, $companyId, $companySql, $lockSql, &$lockHeld, &$step, &$reasons, &$mailJob) {
        $step = 'load_ticket';
        $result = $query("
            SELECT tkt_id, sub_ticket, cust_id, script_id, service, assign_to, date, no_of_shares, name_of_script
            FROM support_tktdetails
            WHERE tkt_id = $ticketSql AND company_id = $companyId
            FOR UPDATE
        ");
        $ticket = mysqli_fetch_assoc($result);
        if (!$ticket) {
            throw new DomainException('Ticket not found for the current company.');
        }

        $step = 'check_stage7';
        $result = $query("
            SELECT no_of_shares_as_per_rta FROM stage_master_status
            WHERE cust_id = $ticketSql AND company_id = $companyId
              AND UPPER(TRIM(stage7)) = 'CREDITED'
            LIMIT 1
        ");
        $stage7 = mysqli_fetch_assoc($result);
        if (!$stage7) {
            return array(
                'status' => 'stage_changed',
                'step' => $step,
                'message' => 'Stage 7 is no longer CREDITED for this ticket.',
                'invoices' => array()
            );
        }
		
        $scriptId = (int) $ticket['script_id'];
        $step = 'load_fee_details';
        $result = $query("
            SELECT muds_fee_option, percentage
            FROM agreement_variable
            WHERE sno = $scriptId
            LIMIT 1
        ");
        $feeDetails = mysqli_fetch_assoc($result);
        $isPercentageFee = $feeDetails && $feeDetails['muds_fee_option'] != '1';
        $percentage = $isPercentageFee ? (float) $feeDetails['percentage'] : 0;
        $rtaShares = (float) $stage7['no_of_shares_as_per_rta'];
        if ($isPercentageFee && $rtaShares <= 0) {
            $step = 'validate_rta_shares';
            throw new DomainException('Number of shares as per RTA is missing.');
        }

        $displayTicket = $ticket['tkt_id'];
        if ($ticket['sub_ticket']) {
            $displayTicket = $ticket['sub_ticket'] == ' A'
                ? $displayTicket . $ticket['sub_ticket']
                : $ticket['sub_ticket'];
        }
        $displayTicketSql = $quote($displayTicket);

        $step = 'load_stage_logs';
        $result = $query("
            SELECT stage_number, cruent_status
            FROM stage_status_log
            WHERE ticket_id = $ticketSql AND status_type = '0'
        ");
        $stageLogs = array();
        while ($log = mysqli_fetch_assoc($result)) {
            $stageLogs[(int) $log['stage_number']][$log['cruent_status']] = true;
        }

        $emailSql = $quote($ticket['cust_id']);
        $step = 'load_customer_agreement';
        $result = $query("
            SELECT c.name, c.email, c.tin, a.sno AS agreement_sno, a.shares,
                   a.name_of_script, a.sub_company
            FROM customer AS c
            LEFT JOIN agreement_variable AS a ON a.sno = $scriptId AND a.cust_id = c.sno
            WHERE c.email = $emailSql AND c.company_id = $companyId
            ORDER BY a.sno DESC, c.sno DESC
            LIMIT 1
        ");
        $customer = mysqli_fetch_assoc($result);
        if (!$customer || ($scriptId > 0 && !$customer['agreement_sno'])) {
            throw new DomainException('Ticket customer or linked agreement not found.');
        }

        // The report qualifies Final Payment using Stage 7 history for the original ticket.
        $step = 'check_final_payment_status';
        $result = $query("
            SELECT 1
            FROM stage_status_log
            WHERE ticket_id = $ticketSql AND stage_number = 7
              AND cruent_status IN ('LOC RECEIVED', 'CREDITED')
            LIMIT 1
        ");
        $finalPaymentEligible = (bool) mysqli_fetch_row($result);

        $amcValue = 0;
        if ($finalPaymentEligible && $isPercentageFee) {
            if ($percentage > 0) {
                $step = 'load_share_price';
                $result = $query("
                    SELECT share_price
                    FROM revenue_due_master
                    WHERE tkt_id = $ticketSql AND company_id = $companyId
                    LIMIT 1
                ");
                $priceRow = mysqli_fetch_assoc($result);
                $sharePrice = $priceRow ? (float) $priceRow['share_price'] : 0;
                if ($sharePrice <= 0) {
                    throw new DomainException('Share price is missing in Revenue Due Master.');
                }

                $valuationAsPerRta = round($sharePrice * $rtaShares, 2);
                $amcValue = round($valuationAsPerRta * $percentage / 100, 2);
            }
            if ($amcValue <= 0) {
                $reasons[] = 'Final Payment: the RTA-based AMC contract value is zero or negative.';
                $finalPaymentEligible = false;
            }
        } elseif ($finalPaymentEligible) {
            $step = 'load_final_payment_contract';
            $ticketLetters = strtoupper(preg_replace('/[0-9\s]+/', '', trim($displayTicket)));
            if (preg_match('/^[A-Z]+$/D', $ticketLetters)) {
                $customerNameSql = $quote($customer['name']);
                $contractPatternSql = $quote('^[0-9[:space:]]*' . $ticketLetters . '[0-9[:space:]]*$');
                $result = $query("
                    SELECT receivable_amt
                    FROM contract
                    WHERE distributor = $customerNameSql AND company = $companySql
                      AND UPPER(TRIM(sub_contract)) REGEXP $contractPatternSql
                    ORDER BY sno DESC
                    LIMIT 1
                ");
                $contract = mysqli_fetch_assoc($result);
                $amcValue = $contract ? (float) $contract['receivable_amt'] : 0;
            }

            if ($amcValue <= 0) {
                $reasons[] = 'Final Payment: no positive AMC contract receivable was found for this customer and ticket.';
                $finalPaymentEligible = false;
            }
        } else {
            $reasons[] = 'Final Payment: there is no LOC RECEIVED or CREDITED entry in Stage 7 history.';
        }

        $step = 'load_milestones';
        $result = $query("
            SELECT milestone_stage, milestone_amount
            FROM stage_milestone WHERE agreement_id = $scriptId AND $scriptId > 0
        ");
        $milestoneRows = array();
        while ($milestone = mysqli_fetch_assoc($result)) {
            $stage = $milestone['milestone_stage'];
            if (strcasecmp(trim((string) $stage), 'Final Payment') === 0) {
                continue;
            }
            $reason = '';
            if (stage7PiMilestoneIsDue($stage, $stageLogs, $ticket['date'], $reason)) {
                $milestoneRows[] = $milestone;
            } else {
                $reasons[] = ($stage === '' || $stage === null ? 'Unnamed milestone' : $stage) . ': ' . $reason;
            }
        }

        if (!$milestoneRows && !$finalPaymentEligible) {
            return array(
                'status' => 'no_due_above_1000',
                'step' => $step,
                'message' => 'No milestone or Final Payment is eligible for automatic PI.',
                'reasons' => array_values(array_unique($reasons)),
                'invoices' => array()
            );
        }

        $step = 'load_settlements';
        $result = $query("
            SELECT milestone_stage, SUM(settlement_amount) AS amount,
                   SUM(CASE WHEN milestone_stage = 'Final Payment' THEN settlement_amount ELSE 0 END) AS final_amount
            FROM milestone_adjustment
            WHERE sub_ticket = $displayTicketSql AND admin_approval = '1'
              AND company_id = $companyId
            GROUP BY milestone_stage
        ");
        $settlements = array();
        $finalSettlement = 0;
        while ($settlement = mysqli_fetch_assoc($result)) {
            $settlements[strtolower(trim($settlement['milestone_stage']))] = (float) $settlement['amount'];
            $finalSettlement += (float) $settlement['final_amount'];
        }
        $receivedByStage = array();
		$totalReceivedAmount = 0;
        foreach (array('bank_trans_with_ticket', 'bank_trans_with_ticket_split') as $table) {
            $step = 'load_payments_' . $table;
            $result = $query("
                SELECT credit, invoice_id, milestone_stage
                FROM $table
                WHERE ticket_id = $displayTicketSql AND company = $companySql
            ");
            while ($payment = mysqli_fetch_assoc($result)) {
                $stageKey = strtolower(trim($payment['milestone_stage']));
                $credit = (float) $payment['credit'];
                if (strpos((string) $payment['invoice_id'], 'MMPL') !== false) {
                    $credit /= 1.18;
                }
				$totalReceivedAmount += $credit;
                if (!isset($receivedByStage[$stageKey])) {
                    $receivedByStage[$stageKey] = 0;
                }
                $receivedByStage[$stageKey] += $credit;
            }
        }

        $dueByStage = array();
        $milestoneAmounts = array();
        foreach ($milestoneRows as $milestone) {
            $stage = $milestone['milestone_stage'];
            $stageKey = strtolower(trim($stage));
            $settled = isset($settlements[$stageKey]) ? $settlements[$stageKey] : 0;
            $received = isset($receivedByStage[$stageKey]) ? $receivedByStage[$stageKey] : 0;
            $outstanding = max(0, (float) $milestone['milestone_amount'] - $settled - $received);
            if (!isset($dueByStage[$stage])) {
                $dueByStage[$stage] = 0;
                $milestoneAmounts[$stage] = 0;
            }
            $dueByStage[$stage] += $outstanding;
            $milestoneAmounts[$stage] += (float) $milestone['milestone_amount'];
        }

        $reportFinalDue = 0;
        if ($finalPaymentEligible) {
            $reportFinalDue = round($amcValue - $totalReceivedAmount - $finalSettlement, 2);
            if ($reportFinalDue <= 1000) {
                $reasons[] = 'Final Payment: outstanding INR ' . number_format($reportFinalDue, 2)
                    . ' does not exceed INR 1,000'
                    . ($isPercentageFee ? ' (RTA-based AMC contract INR ' : ' (AMC contract INR ')
                    . number_format($amcValue, 2)
                    . ', payments INR ' . number_format($totalReceivedAmount, 2)
                    . ', approved Final Payment settlement INR ' . number_format($finalSettlement, 2) . ').';
            }
        }

        $outstandingByMilestone = $dueByStage;
        $step = 'check_minimum_due';
        foreach ($dueByStage as $stage => $amount) {
            $due = round($amount, 2);
            if ($due > 1000) {
                $dueByStage[$stage] = $due;
                continue;
            }

            unset($dueByStage[$stage]);
            if ($milestoneAmounts[$stage] <= 0) {
                $detail = 'the configured milestone amount is blank, zero or negative';
            } else {
                $stageKey = strtolower(trim($stage));
                $detail = 'milestone amount INR ' . number_format($milestoneAmounts[$stage], 2)
                    . ', payments INR ' . number_format(isset($receivedByStage[$stageKey]) ? $receivedByStage[$stageKey] : 0, 2)
                    . ', approved settlements INR ' . number_format(isset($settlements[$stageKey]) ? $settlements[$stageKey] : 0, 2);
            }
            $reasons[] = $stage . ': outstanding INR ' . number_format($due, 2) . ' (' . $detail . ').';
        }
        if (!$dueByStage && $reportFinalDue <= 1000) {
            return array(
                'status' => 'no_due_above_1000',
                'step' => $step,
                'message' => 'Automatic PI requires an outstanding amount above INR 1,000 for a milestone, including Final Payment.',
                'reasons' => array_values(array_unique($reasons)),
                'invoices' => array()
            );
        }

        $step = 'check_existing_proformas';
        $result = $query("
            SELECT LOWER(TRIM(pre.milestone_stage)) AS milestone_stage, sale.invoice AS invoice_no,
                   SUM(COALESCE(pre.amt, 0) - COALESCE(pre.dis_amt, 0)) AS billed_amount,
                   MAX(CASE
                       WHEN sale.remark = 'Automatically generated on Stage 7 CREDITED'
                            OR EXISTS (
                                SELECT 1 FROM proforma_invoice AS auto_pi
                                WHERE auto_pi.sales_id = sale.sno
                                  AND auto_pi.invoice_no = sale.invoice
                                  AND auto_pi.company = sale.company
                                  AND auto_pi.is_auto_pi = 1
                            )
                       THEN 1 ELSE 0
                   END) AS is_auto_pi
            FROM proforma_pre AS pre
            INNER JOIN proforma_sales AS sale
                ON sale.maxid = pre.maxid AND sale.session_id = pre.session_id
            WHERE pre.company_id = $companyId AND pre.ticket_id = $displayTicketSql
              AND sale.company = $companySql
              AND EXISTS (
                  SELECT 1 FROM proforma_invoice AS pi
                  WHERE pi.sales_id = sale.sno AND pi.invoice_no = sale.invoice
                    AND pi.company = sale.company
              )
            GROUP BY LOWER(TRIM(pre.milestone_stage)), sale.invoice
        ");
        $existingStages = array();
        $existingAutoStages = array();
        $billedByStage = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $stageKey = $row['milestone_stage'];
            $existingStages[$stageKey][] = $row['invoice_no'];
            if ((int) $row['is_auto_pi'] === 1) {
                $existingAutoStages[$stageKey][] = $row['invoice_no'];
            }
            if (!isset($billedByStage[$stageKey])) {
                $billedByStage[$stageKey] = 0;
            }
            $billedByStage[$stageKey] += (float) $row['billed_amount'];
        }
        if ($reportFinalDue > 0) {
            $dueByStage['Final Payment'] = $reportFinalDue;
            if (!isset($existingAutoStages['final payment'])) {
                // The report balance already includes earlier milestone dues. Allocate those once.
                $allocatedDue = 0;
                foreach ($outstandingByMilestone as $stage => $amount) {
                    $stageKey = strtolower(trim($stage));
                    if (isset($dueByStage[$stage]) && !isset($existingAutoStages[$stageKey])) {
                        // An eligible milestone will be billed again when its previous PI was manual.
                        $allocatedDue += round($amount, 2);
                    } elseif (isset($billedByStage[$stageKey])) {
                        // Existing PI lines reserve only the amount billed, up to the current milestone due.
                        $allocatedDue += round(min($amount, max(0, $billedByStage[$stageKey])), 2);
                    }
                }

                $step = 'allocate_final_payment_due';
                $finalPaymentDue = round($reportFinalDue - $allocatedDue, 2);
                if ($finalPaymentDue < 0) {
                    throw new DomainException(
                        'Earlier milestone dues of INR ' . number_format($allocatedDue, 2)
                        . ' exceed the Final Payment report balance of INR ' . number_format($reportFinalDue, 2) . '.'
                    );
                }
                if ($finalPaymentDue > 1000) {
                    $dueByStage['Final Payment'] = $finalPaymentDue;
                } else {
                    unset($dueByStage['Final Payment']);
                    $reasons[] = 'Final Payment: remaining outstanding INR '
                        . number_format($finalPaymentDue, 2)
                        . ' after allocating earlier milestones does not exceed INR 1,000.';
                }
            }
        }

        if (!$dueByStage) {
            return array(
                'status' => 'no_due_above_1000',
                'step' => 'check_minimum_due',
                'message' => 'No milestone has an outstanding amount above INR 1,000.',
                'reasons' => array_values(array_unique($reasons)),
                'invoices' => array()
            );
        }

        $step = 'check_existing_proformas';
        foreach (array_keys($dueByStage) as $stage) {
            $stageKey = strtolower(trim($stage));
            if (isset($existingAutoStages[$stageKey])) {
                $reasons[] = $stage . ': existing automatic PI ' . implode(', ', $existingAutoStages[$stageKey]) . '.';
                unset($dueByStage[$stage]);
            }
        }
        if (!$dueByStage) {
            return array(
                'status' => 'already_generated',
                'step' => $step,
                'message' => 'All billable milestones already have an automatic proforma invoice.',
                'reasons' => array_values(array_unique($reasons)),
                'invoices' => array()
            );
        }

        // Verify row locking and transaction support before opening the invoice writes.
        $step = 'check_table_engines';
        $engines = array(
            'support_tktdetails' => 'missing',
            'proforma_pre' => 'missing',
            'proforma_sales' => 'missing',
            'proforma_invoice' => 'missing'
        );
        $result = $query("
            SELECT TABLE_NAME AS table_name, ENGINE AS table_engine
            FROM information_schema.TABLES
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME IN ('support_tktdetails','proforma_pre','proforma_sales','proforma_invoice')
        ");
        while ($row = mysqli_fetch_assoc($result)) {
            $engines[$row['table_name']] = $row['table_engine'] ? $row['table_engine'] : 'unknown';
        }
        $unsupported = array();
        foreach ($engines as $tableName => $engine) {
            if (strcasecmp($engine, 'InnoDB') !== 0) {
                $unsupported[] = $tableName . ' (' . $engine . ')';
            }
        }
        if ($unsupported) {
            throw new DomainException('Automatic PI requires InnoDB. Check ' . implode(', ', $unsupported) . '.');
        }

        $nameSql = $quote($customer['name']);
        $step = 'load_first_ti_company';
        $firstTi = mysqli_fetch_assoc($query("
            SELECT invoice_no FROM invoice
            WHERE company = $companySql AND TRIM(invoice_no) <> ''
              AND (child_invoice_to = $nameSql
                   OR ((child_invoice_to IS NULL OR TRIM(child_invoice_to) = '') AND invoice_to = $nameSql))
            ORDER BY (s_date IS NULL OR s_date < '1000-01-01'), s_date, sno LIMIT 1
        "));
        $parts = explode('/', $firstTi ? $firstTi['invoice_no'] : '', 2);
        $prefix = strtoupper(trim($parts[0]));
        $matches = array();
        $mmpl = array();
        $companies = $query("
            SELECT id, short_company FROM company_invoice_master
            WHERE company_id = $companyId AND TRIM(short_company) <> ''
        ");
        while ($entry = mysqli_fetch_assoc($companies)) {
            $code = strtoupper(trim($entry['short_company']));
            if ($prefix !== '' && $code === $prefix) {
                $matches[] = (int) $entry['id'];
            }
            if ($code === 'MMPL') {
                $mmpl[] = (int) $entry['id'];
            }
        }
        if (php8_count($matches) === 1) {
            $subCompany = $matches[0];
        } else {
            $step = 'load_mmpl_company';
            if (php8_count($mmpl) !== 1 || $mmpl[0] <= 0) {
                throw new DomainException('A unique MMPL entry is required in company_invoice_master.');
            }
            $subCompany = $mmpl[0];
        }

        $gstPercent = 18;
        if ($subCompany > 0) {
            $step = 'load_billing_company_gst';
            $result = $query("
                SELECT gst_percent FROM company_invoice_master
                WHERE id = $subCompany AND company_id = $companyId LIMIT 1
            ");
            $subCompanyRow = mysqli_fetch_assoc($result);
            if (!$subCompanyRow || !is_numeric($subCompanyRow['gst_percent'])) {
                throw new DomainException('GST percentage is missing for the selected billing company.');
            }
            $gstPercent = (float) $subCompanyRow['gst_percent'];
        }
        $isLocalGst = (int) $customer['tin'] === 6;
        $gstTypeSql = $quote($isLocalGst ? '(CGST + SGST)' : 'IGST');
        $step = 'load_service';
        $service = !empty($customer['shares']) ? $customer['shares'] : $ticket['service'];
        if ($service === '') {
            throw new DomainException('A service is required for the proforma invoice.');
        }
        $serviceSql = $quote($service);
        $result = $query("SELECT sac, category FROM services WHERE service = $serviceSql AND company = $companySql LIMIT 1");
        $serviceDetails = mysqli_fetch_assoc($result);

        $assigneeSql = $quote($ticket['assign_to']);
        $hsnSql = $quote($serviceDetails ? $serviceDetails['sac'] : '');
        $categorySql = $quote($serviceDetails ? $serviceDetails['category'] : '');
        $invoiceDate = date('Y-m-d');
        $dueDate = date('Y-m-d', strtotime($invoiceDate . ' +3 days'));
        $todaySql = $quote($invoiceDate);
        $dueDateSql = $quote($dueDate);
        $remarkSql = $quote('Automatically generated on Stage 7 CREDITED');

        // The manual PI form uses the company admin's invoice note.
        $step = 'load_invoice_note';
        $result = $query("
            SELECT inv_note
            FROM `user`
            WHERE company = $companySql AND level = 'admin'
              AND inv_note IS NOT NULL AND TRIM(inv_note) <> ''
            ORDER BY sno ASC
            LIMIT 1
        ");
        $adminNote = mysqli_fetch_assoc($result);
        $invoiceNoteSql = $quote($adminNote ? $adminNote['inv_note'] : '');

        $step = 'lock_invoice_numbering';
        $result = $query("SELECT GET_LOCK($lockSql, 10)");
        $lock = mysqli_fetch_row($result);
        if ((int) $lock[0] !== 1) {
            throw new DomainException('Automatic proforma invoice numbering is busy.');
        }
        $lockHeld = true;

        $step = 'allocate_invoice_number';
        $result = $query("
            SELECT invoice_no FROM proforma_invoice WHERE company = $companySql
            ORDER BY sno DESC LIMIT 1 FOR UPDATE
        ");
        $lastInvoice = mysqli_fetch_assoc($result);
        $invoiceNumber = $lastInvoice ? (int) $lastInvoice['invoice_no'] : 0;
        do {
            $invoiceNo = '000' . ++$invoiceNumber;
            $invoiceNoSql = $quote($invoiceNo);
            $result = $query("
                SELECT 1 FROM proforma_invoice
                WHERE company = $companySql AND invoice_no = $invoiceNoSql
                LIMIT 1 FOR UPDATE
            ");
        } while (mysqli_fetch_row($result));

        $invoiceSessionSql = $quote( substr(sha1(uniqid('stage7-pi-', true)), 0, 18));
        $description = 'Ticket ' . $displayTicket;
        if (!empty($customer['name_of_script'])) {
            $description .= ' - ' . $customer['name_of_script'];
        }

        $lines = array();
        $netTotal = 0;
        $taxTotal = 0;
        foreach ($dueByStage as $stage => $amount) {
            $tax = round($amount * $gstPercent / 100, 2);
            $lines[] = array('stage' => $stage, 'amount' => $amount, 'tax' => $tax);
            $netTotal += $amount;
            $taxTotal += $tax;
        }
        $netTotal = round($netTotal, 2);
        $taxTotal = round($taxTotal, 2);
        $total = round($netTotal + $taxTotal, 2);
        $paise = (int) round($total * 100);
        $words = 'Rupees ' . stage7PiWords((int) floor($paise / 100));
        if ($paise % 100) {
            $words .= ' and ' . stage7PiWords($paise % 100) . ' Paise';
        }
        $inwordsSql = $quote($words . ' Only');
        $lineCount = php8_count($lines);
        $rate = $lineCount === 1 ? $netTotal : 0;
        $headerDescriptionSql = $quote($description . ($lineCount === 1 ? ' - ' . $lines[0]['stage'] : ' - Multiple milestones'));

        $step = 'insert_proforma_sales';
        $query("
            INSERT INTO proforma_sales
                (customer,s_type,gst_type,service,invoice,p_date,due_date,rate,unit,amt,
                 percent,samt,total,od,status,remark,description,inv_dis_pr,inv_dis,company,
                 category,maxid,session_id)
            VALUES ($nameSql,'Service',$gstTypeSql,$serviceSql,$invoiceNoSql,$todaySql,$dueDateSql,
                    $rate,$lineCount,$netTotal,$gstPercent,$taxTotal,$total,$total,'Pending',$remarkSql,
                    $headerDescriptionSql,0,0,$companySql,$categorySql,0,$invoiceSessionSql)
        ");
        $saleId = (int) mysqli_insert_id($conn);
        if ($saleId <= 0) {
            throw new DomainException('No sales ID was allocated for the proforma.');
        }
        $step = 'link_proforma_sales';
        $query("UPDATE proforma_sales SET maxid = $saleId WHERE sno = $saleId");

        foreach ($lines as $line) {
            $stageSql = $quote($line['stage']);
            $descriptionSql = $quote($description . ' - ' . $line['stage']);
            $amount = $line['amount'];
            $tax = $line['tax'];
            if ($isLocalGst) {
                $halfRate = $gstPercent / 2;
                $cgstAmount = round($tax / 2, 2);
                $sgstAmount = round($tax - $cgstAmount, 2);
                $taxColumns = 'cgst,cgst_amt,sgst,sgst_amt';
                $taxValues = "$halfRate,$cgstAmount,$halfRate,$sgstAmount";
            } else {
                $taxColumns = 'igst,igst_amt';
                $taxValues = "$gstPercent,$tax";
            }

            $step = 'insert_proforma_pre';
            $query("
                INSERT INTO proforma_pre
                    (ticket_id,customer,hsn,uom,s_type,service,category,description,rate,unit,
                     amt,$taxColumns,dis_prsnt,dis_amt,maxid,session_id,company_id,inv_for,milestone_stage)
                VALUES ($displayTicketSql,$nameSql,$hsnSql,'','Service',$serviceSql,$categorySql,
                        $descriptionSql,$amount,1,$amount,$taxValues,0,0,$saleId,
                        $invoiceSessionSql,$companyId,'other',$stageSql)
            ");
        }

        $step = 'insert_proforma_invoice';
        $query("
            INSERT INTO proforma_invoice
                (invoice_no,sales_id,invoice_type,invoice_to,inv_note,s_date,due_date,purchase_no,
                 order_by,company,sub_company,amt,samt,credit,total,inwords,mode,e_note,e_cc,is_auto_pi)
            VALUES ($invoiceNoSql,$saleId,'Service',$nameSql,$invoiceNoteSql,$todaySql,$dueDateSql,'',$assigneeSql,
                    $companySql,$subCompany,$netTotal,$taxTotal,0,$total,$inwordsSql,'','','','1')
        "); 

        $mailJob = array(
            'invoice_no' => $invoiceNo,
            'recipient' => $customer['email'],
            'assign_to' => $ticket['assign_to'],
            'name' => $customer['name'],
            'script_name' => !empty($customer['name_of_script'])
                ? $customer['name_of_script'] : $ticket['name_of_script'],
            'report_script_name' => trim((string) $ticket['name_of_script']),
            'agreement_shares' => $ticket['no_of_shares'],
            'rta_shares' => $stage7['no_of_shares_as_per_rta'],
            'invoice_date' => $invoiceDate,
            'due_date' => $dueDate,
            'invoice_amount' => $total
        );
        return array(
            'status' => 'generated',
            'message' => 'Proforma invoice generated.',
            'reasons' => array_values(array_unique($reasons)),
            'invoices' => array(array('invoice_no' => $invoiceNo, 'lines' => $lines))
        );
    };

    $transactionStarted = false;
    try {
        $query('START TRANSACTION');
        $transactionStarted = true;
        $response = $generate();
        $step = 'commit';
        $query('COMMIT');
    } catch (Exception $exception) {
        error_log('Stage 7 automatic proforma failed at ' . $step
            . ' for company ' . $companyId . ', ticket ' . $ticketSql
            . ': ' . $exception->getMessage());
        if ($transactionStarted) {
            try {
                $query('ROLLBACK');
            } catch (Exception $rollbackError) {
                error_log('Stage 7 automatic proforma rollback failed: ' . $rollbackError->getMessage());
            }
        }

        $response = array(
            'status' => 'failed',
            'step' => $step,
            'message' => $exception instanceof DomainException
                ? $exception->getMessage()
                : 'Database operation failed during automatic PI generation. Check the PHP error log for details.',
            'reasons' => array_values(array_unique($reasons)),
            'invoices' => array()
        );
        if ($exception->getCode() > 0) {
            $response['error_code'] = (int) $exception->getCode();
        }
    }

    if ($response['status'] === 'generated' && $mailJob) {
        try {
            $response['email'] = stage7PiQueueEmail(
                $conn, $ticketId, $companyId, $company, $mailJob
            );
        } catch (Exception $mailError) {
            error_log('Stage 7 proforma email queue failed for company ' . $companyId
                . ', ticket ' . $ticketSql . ', invoice ' . $mailJob['invoice_no']
                . ': ' . $mailError->getMessage());
            $response['email'] = array(
                'status' => 'failed',
                'message' => 'The PI was saved, but its email could not be queued.'
            ); 
        }
    }

    // Only a newly queued customer email advances the stage. Never change it for a test.
    if (isset($response['email']['status']) && $response['email']['status'] === 'queued'
        && isset($response['email']['dry_run']) && !$response['email']['dry_run']) {
        try {
            $actorSql = $quote($_SESSION['user_id']);
            $response['stage_update'] = stage7PiRecordSent($conn, $ticketSql, $companyId, $actorSql);
        } catch (Exception $stageError) {
            error_log('Stage 7 INVOICE SENT failed for ticket ' . $ticketSql . ': ' . $stageError->getMessage());
            $response['stage_update'] = array(
                'status' => 'failed',
                'message' => 'PI saved and email queued. Stage 7 and its log could not be saved.'
            );
        }
    }

    if ($lockHeld) {
        try {
            $query("SELECT RELEASE_LOCK($lockSql)");
        } catch (Exception $releaseError) {
            error_log('Stage 7 automatic proforma lock release failed: ' . $releaseError->getMessage());
        }
    }

    return $response;
} 
 
