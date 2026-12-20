<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once('chklogin.php');
echo "<!DOCTYPE html>\n";
if (!empty($val) && $val == 1 && !empty($_SESSION['company']) && !empty($_SESSION['company_id'])) {

    $escape = function ($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    };

    // ---- Simple, fixed-shape prepared statement helper (PHP 5.4 safe) ----
    // Every query below has a KNOWN, fixed number of parameters, so no
    // dynamic binding tricks are needed — just call mysqli_stmt_bind_param()
    // directly with the right type string.
    $fetch_all = function ($sql, $types = '', $bind_values = array()) use ($conn) {
        if ($bind_values) {
            $stmt = mysqli_prepare($conn, $sql);
            if (!$stmt) {
                if (defined('AUTO_PI_LIST_PRELOAD')) throw new Exception(mysqli_error($conn));
                die(mysqli_error($conn));
            }
            $refs = array($stmt, $types);
            foreach ($bind_values as $key => $val) {
                $refs[] = &$bind_values[$key];
            }
            call_user_func_array('mysqli_stmt_bind_param', $refs);
            if (!mysqli_stmt_execute($stmt)) {
                if (defined('AUTO_PI_LIST_PRELOAD')) throw new Exception(mysqli_stmt_error($stmt));
                die(mysqli_stmt_error($stmt));
            }
            $result = mysqli_stmt_get_result($stmt);
        } else {
            $result = mysqli_query($conn, $sql);
            if (!$result) {
                if (defined('AUTO_PI_LIST_PRELOAD')) throw new Exception(mysqli_error($conn));
                die(mysqli_error($conn));
            }
        }
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    };

    $filters = array();
    foreach (array('q', 'dues', 'rm', 'fee_type', 's_date', 'e_date') as $field) {
        $filters[$field] = isset($_GET[$field]) && is_string($_GET[$field]) ? trim($_GET[$field]) : '';
    }
    $company = $_SESSION['company'];
    $company_id = (int) $_SESSION['company_id'];
    $year = (int) date('Y');
    $start_year = (int) date('m') <= 3 ? $year - 1 : $year;
    $s_date = $start_year . '-03-31';
   // $e_date = ($start_year + 1) . '-04-01';
   $e_date = date('Y-m-d');
    $start_filter = $filters['s_date'] !== '' ? strtotime($filters['s_date']) : false;
    $end_filter = $filters['e_date'] !== '' ? strtotime($filters['e_date']) : false;
    if ($start_filter !== false) {
        $s_date = date('Y-m-d', $start_filter);
    }
    if ($end_filter !== false) {
        $e_date = date('Y-m-d', $end_filter);
    }

    if (isset($_SERVER['REMOTE_ADDR'], $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER'])) {
        visited($_SERVER['REMOTE_ADDR'], 'Visited:Auto Proforma Invoices', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
    }
    include_once 'head.php';
    include_once 'header.php';
    include_once 'sidebar.php';

    $has_search  = $filters['q'] !== '';
    $has_dues    = in_array($filters['dues'], array('final', 'milestone'), true);
    $has_fee_type = in_array($filters['fee_type'], array('fixed', 'variable'), true);

    /* ===================================================================
     * STEP 1 — Load every table this page needs, scoped to this company,
     * into plain PHP arrays. No joins, no EXISTS, no dynamic SQL.
     * =================================================================== */

    // Does this schema have the is_auto_pi column yet?
    $col_check = mysqli_query($conn, "SHOW COLUMNS FROM proforma_invoice WHERE Field = 'is_auto_pi'");
    $has_is_auto_pi_column = $col_check && mysqli_num_rows($col_check) > 0;

    // Candidate sales: company + not-a-bundle + date range. This is the
    // only query that NEEDS to filter in SQL (pulling the whole sales
    // table into PHP would be wasteful) — everything else below is small,
    // company-scoped reference data.
    $sales = $fetch_all(
        "SELECT * FROM proforma_sales WHERE company = ? AND b_id = 0 AND p_date BETWEEN ? AND ?",
        'sss',
        array($company, $s_date, $e_date)
    );

    // proforma_invoice for this company → indexed by sales_id.
    $invoice_by_sales = array();
    $invoice_rows = $fetch_all(
        "SELECT * FROM proforma_invoice WHERE company = ? ORDER BY sno DESC",
        's',
        array($company)
    );
    foreach ($invoice_rows as $inv) {
        $invoice_by_sales[(int) $inv['sales_id']][] = $inv;
    }

    // proforma_pre for this company → indexed by "maxid|session_id".
    $pre_by_key = array();
    $pre_rows = $fetch_all(
        "SELECT * FROM proforma_pre WHERE company_id = ?",
        'i',
        array($company_id)
    );
    foreach ($pre_rows as $pre) {
        $pre_by_key[$pre['maxid'] . '|' . $pre['session_id']][] = $pre;
    }

    // support_tktdetails for this company → indexed two ways, matching the
    // two ways a proforma_pre line's ticket_id can reference a ticket.
    $tkt_by_tktid = array();
    $tkt_by_subticket = array();
    $tkt_rows = $fetch_all(
        "SELECT * FROM support_tktdetails WHERE company_id = ?",
        'i',
        array($company_id)
    );
    foreach ($tkt_rows as $st) {
        $tkt_by_tktid[(string) $st['tkt_id']][] = $st;
        $sub = (string) $st['sub_ticket'];
        if ($sub !== '') {
            $tkt_by_subticket[$sub][] = $st;
        }
    }

    // agreement_variable — small lookup table, not company-scoped in the
    // original query either, so fetch all of it.
    $agreement_by_sno = array();
    $agreement_rows = $fetch_all("SELECT * FROM agreement_variable");
    foreach ($agreement_rows as $ag) {
        $agreement_by_sno[(string) $ag['sno']] = $ag;
    }

    // customer for this company → indexed by email (used for ticket address).
    $customer_by_email = array();
    $customer_rows = $fetch_all(
        "SELECT * FROM customer WHERE company_id = ?",
        'i',
        array($company_id)
    );
    foreach ($customer_rows as $cust) {
        $customer_by_email[(string) $cust['email']] = $cust;
    }

    // Relationship managers (unchanged from before).
    $managers = array();
    $manager_rows = $fetch_all(
        "SELECT userid, display_username FROM `user` WHERE company_id = ? AND userid <> '' ORDER BY sno DESC",
        'i',
        array($company_id)
    );
    foreach ($manager_rows as $manager) {
        $key = $manager['userid'];
        if (!isset($managers[$key])) {
            $managers[$key] = trim((string) $manager['display_username']) !== '' ? $manager['display_username'] : $key;
        }
    }
    if ($filters['rm'] !== '' && !isset($managers[$filters['rm']])) {
        $managers[$filters['rm']] = $filters['rm'];
    }
    asort($managers);

    /* ===================================================================
     * STEP 2 — Helper functions: the matching rules, translated 1:1 from
     * the original SQL into plain PHP, operating on the arrays above.
     * =================================================================== */

    // A proforma_pre line's ticket_id can reference support_tktdetails
    // either as the "parent" ticket (tkt_id, optionally with a sub_ticket
    // suffix) or directly as a sub_ticket value. Same two rules the
    // original SQL used, just written as array lookups instead of a join.
    $find_matching_tickets = function ($line_ticket_id) use ($tkt_by_tktid, $tkt_by_subticket) {
        $matches = array();
        if ($line_ticket_id === '') {
            return $matches;
        }
        $parts = explode(' ', $line_ticket_id, 2);
        $tkt_id_part = $parts[0];
        if (isset($tkt_by_tktid[$tkt_id_part])) {
            foreach ($tkt_by_tktid[$tkt_id_part] as $st) {
                $sub = (string) $st['sub_ticket'];
                if ($sub === ' A') {
                    $expected = $st['tkt_id'] . $sub;
                } elseif (trim($sub) === '') {
                    $expected = (string) $st['tkt_id'];
                } else {
                    $expected = $sub;
                }
                if ($line_ticket_id === $expected) {
                    $matches[] = $st;
                }
            }
        }
        if (isset($tkt_by_subticket[$line_ticket_id])) {
            foreach ($tkt_by_subticket[$line_ticket_id] as $st) {
                $sub = (string) $st['sub_ticket'];
                if ($sub !== ' A' && trim($sub) !== '') {
                    $matches[] = $st;
                }
            }
        }
        return $matches;
    };

    $sale_is_auto_pi = function ($sale, $invoices_for_sale) use ($has_is_auto_pi_column) {
        if ($has_is_auto_pi_column) {
            foreach ($invoices_for_sale as $inv) {
                if ((string) $inv['is_auto_pi'] === '1') {
                    return true;
                }
            }
        }
        if ($sale['remark'] === 'Automatically generated on Stage 7 CREDITED' && php8_count($invoices_for_sale) > 0) {
            return true;
        }
        return false;
    };

    $sale_matches_rm = function ($invoices_for_sale, $sale_invoice_no, $rm_filter) {
        foreach ($invoices_for_sale as $inv) {
            if ($inv['invoice_no'] === $sale_invoice_no && (string) $inv['order_by'] === $rm_filter) {
                return true;
            }
        }
        return false;
    };

    $sale_matches_sub_company = function ($invoices_for_sale, $sub_company_id) {
        foreach ($invoices_for_sale as $inv) {
            if ((int) $inv['sub_company'] === $sub_company_id) {
                return true;
            }
        }
        return false;
    };

    // Does ANY ticket matching this line satisfy the fee-type / script-name
    // conditions? (Mirrors the two EXISTS blocks + ticket_condition in the
    // original SQL.)
    $ticket_matches_line = function ($line) use (
        $find_matching_tickets, $agreement_by_sno, $has_fee_type, $has_search, $filters
    ) {
        $line_ticket_id = trim((string) $line['ticket_id']);
        $matched = $find_matching_tickets($line_ticket_id);
        foreach ($matched as $st) {
            if ($has_fee_type) {
                $agreement = isset($agreement_by_sno[(string) $st['script_id']]) ? $agreement_by_sno[(string) $st['script_id']] : null;
                if ($agreement === null) {
                    continue; // INNER JOIN semantics: no agreement row => excluded
                }
                $fee_ok = ($filters['fee_type'] === 'fixed')
                    ? ((string) $agreement['muds_fee_option'] === '1')
                    : ((string) $agreement['muds_fee_option'] !== '1');
                if (!$fee_ok) {
                    continue;
                }
                if ($has_search) {
                    $script_ok = stripos((string) $st['name_of_script'], $filters['q']) !== false;
                    if (!$script_ok) {
                        continue;
                    }
                }
                return true;
            } else {
                // Only reached when has_search is true.
                if (stripos((string) $st['name_of_script'], $filters['q']) !== false) {
                    return true;
                }
            }
        }
        return false;
    };

    $line_search_ok = function ($line, $header_search_result) use ($filters) {
        if ($header_search_result) {
            return true;
        }
        if (stripos((string) $line['ticket_id'], $filters['q']) !== false) {
            return true;
        }
        if (stripos((string) $line['description'], $filters['q']) !== false) {
            return true;
        }
        return false;
    };

    // A single line must satisfy ALL active line-level filters at once
    // (dues AND search/fee-type together) — same as the original's
    // $line_conditions implode(' AND ', ...).
    $line_satisfies_all = function ($line, $header_search_result) use (
        $has_dues, $has_search, $has_fee_type, $filters, $line_search_ok, $ticket_matches_line
    ) {
        if ($has_dues) {
            $stage = strtolower(trim((string) $line['milestone_stage']));
            $dues_ok = ($filters['dues'] === 'final')
                ? ($stage === 'final payment')
                : ($stage !== '' && $stage !== 'final payment');
            if (!$dues_ok) {
                return false;
            }
        }
        if ($has_search || $has_fee_type) {
            if ($has_fee_type) {
                if (!$ticket_matches_line($line)) {
                    return false;
                }
            } else {
                // !has_fee_type, so has_search must be true here.
                $ok = $line_search_ok($line, $header_search_result) || $ticket_matches_line($line);
                if (!$ok) {
                    return false;
                }
            }
        }
        return true;
    };

    /* ===================================================================
     * STEP 3 — Filter the candidate sales in PHP.
     * =================================================================== */

    $filtered = array();
    foreach ($sales as $sale) {
        $sale_id = (int) $sale['sno'];
        $invoices_for_sale = isset($invoice_by_sales[$sale_id]) ? $invoice_by_sales[$sale_id] : array();

        if (!$sale_is_auto_pi($sale, $invoices_for_sale)) {
            continue;
        }

        // Legacy GET-param filters (this page's own form doesn't submit
        // these, but kept for parity with the original query).
        if (isset($_GET['search'])) {
            if (isset($_GET['s_id']) && $_GET['s_id'] !== '' && stripos((string) $sale['sno'], $_GET['s_id']) === false) {
                continue;
            }
            if (isset($_GET['userid']) && $_GET['userid'] !== '' && stripos((string) $sale['customer'], $_GET['userid']) === false) {
                continue;
            }
            if (isset($_GET['service']) && $_GET['service'] !== '' && stripos((string) $sale['service'], $_GET['service']) === false) {
                continue;
            }
            if (isset($_GET['sub_company']) && is_string($_GET['sub_company']) && $_GET['sub_company'] !== '') {
                if (!$sale_matches_sub_company($invoices_for_sale, (int) $_GET['sub_company'])) {
                    continue;
                }
            }
        }

        if ($filters['rm'] !== '' && !$sale_matches_rm($invoices_for_sale, $sale['invoice'], $filters['rm'])) {
            continue;
        }

        if ($has_dues || $has_search || $has_fee_type) {
            $pre_key = $sale['maxid'] . '|' . $sale['session_id'];
            $pre_lines = isset($pre_by_key[$pre_key]) ? $pre_by_key[$pre_key] : array();

            $header_search_result = $has_search && (
                stripos((string) $sale['customer'], $filters['q']) !== false ||
                stripos((string) $sale['invoice'], $filters['q']) !== false
            );

            $any_line_matches = false;
            foreach ($pre_lines as $line) {
                if ($line_satisfies_all($line, $header_search_result)) {
                    $any_line_matches = true;
                    break;
                }
            }

            if ($has_dues || $has_fee_type) {
                if (!$any_line_matches) {
                    continue;
                }
            } else {
                // Only has_search was active.
                if (!($header_search_result || $any_line_matches)) {
                    continue;
                }
            }
        }

        $filtered[] = $sale;
    }

    /* ===================================================================
     * STEP 4 — Totals, sort, paginate (all in PHP now — no second query).
     * =================================================================== */

    $invoice_count = php8_count($filtered);
    $total_amount = 0.0;
    $total_gst = 0.0;
    foreach ($filtered as $s) {
        $total_amount += (float) $s['total'];
        $total_gst += (float) $s['samt'];
    }

    usort($filtered, function ($a, $b) {
        $cmp = strcmp($b['p_date'], $a['p_date']);
        if ($cmp !== 0) {
            return $cmp;
        }
        return (int) $b['sno'] - (int) $a['sno'];
    });

    $last_page = max(1, (int) ceil($invoice_count / 15));
    $page = isset($_GET['p']) && is_scalar($_GET['p']) ? (int) $_GET['p'] : 1;
    $page = min($last_page, max(1, $page));
    $offset = ($page - 1) * 15;
    $page_rows = array_slice($filtered, $offset, 15);

    /* ===================================================================
     * STEP 5 — Resolve display-only data (tickets/addresses/fee types)
     * only for the 15 rows actually shown on this page.
     * =================================================================== */

    $rows = array();
    $lines = array();
    $headers = array();
    $tickets = array();
    foreach ($page_rows as $sale) {
        $sale_id = (int) $sale['sno'];
        $rows[$sale_id] = $sale;

        $invoices_for_sale = isset($invoice_by_sales[$sale_id]) ? $invoice_by_sales[$sale_id] : array();
        if ($invoices_for_sale) {
            $headers[$sale_id] = $invoices_for_sale[0]; // already ORDER BY sno DESC
        }

        $pre_key = $sale['maxid'] . '|' . $sale['session_id'];
        $sale_lines = isset($pre_by_key[$pre_key]) ? $pre_by_key[$pre_key] : array();
        $lines[$sale_id] = $sale_lines;

        foreach ($sale_lines as $line) {
            $ticket_key = trim((string) $line['ticket_id']);
            if ($ticket_key === '' || isset($tickets[$ticket_key])) {
                continue;
            }
            $matched = $find_matching_tickets($ticket_key);
            if (!$matched) {
                continue;
            }
            $st = $matched[0];
            $agreement = isset($agreement_by_sno[(string) $st['script_id']]) ? $agreement_by_sno[(string) $st['script_id']] : null;
            $customer = isset($customer_by_email[(string) $st['cust_id']]) ? $customer_by_email[(string) $st['cust_id']] : null;
            $tickets[$ticket_key] = array(
                'tkt_id' => $st['tkt_id'],
                'script_name' => isset($st['name_of_script']) ? $st['name_of_script'] : '',
                'sub_ticket' => $st['sub_ticket'],
                'agreement_id' => $agreement ? $agreement['sno'] : null,
                'muds_fee_option' => $agreement ? $agreement['muds_fee_option'] : null,
                'address' => $customer ? $customer['address'] : '',
            );
        }
    }

    // First TI across the customer's full history, including parent-billed TIs.
    $first_ti_by_sale = array();
    if ($rows) {
        $page_ids = array_keys($rows);
        $page_placeholders = implode(',', array_fill(0, php8_count($page_ids), '?'));
        $customer_invoices = $fetch_all(
            "SELECT ps.sno AS sale_id, ti.invoice_no
             FROM proforma_sales ps
             JOIN invoice ti ON ti.company = ps.company
                AND (ti.child_invoice_to = ps.customer
                     OR ((ti.child_invoice_to IS NULL OR TRIM(ti.child_invoice_to) = '')
                         AND ti.invoice_to = ps.customer))
             WHERE ps.company = ? AND ps.sno IN ($page_placeholders)
               AND TRIM(ps.customer) <> '' AND TRIM(ti.invoice_no) <> ''
             ORDER BY (ti.s_date IS NULL OR ti.s_date < '1000-01-01'), ti.s_date, ti.sno",
            's' . str_repeat('i', php8_count($page_ids)),
            array_merge(array($company), $page_ids)
        );
        foreach ($customer_invoices as $customer_invoice) {
            $pi_sale_id = (int) $customer_invoice['sale_id'];
            if (!isset($first_ti_by_sale[$pi_sale_id])) {
                $first_ti_by_sale[$pi_sale_id] = $customer_invoice['invoice_no'];
            }
        }
    }

    // Load linked tax invoices and receipts only for the PI rows on this page.
    $payment_details = array();
    $sale_by_pi_id = array();
    $payment_ticket_keys = array();
    foreach ($rows as $sale_id => $sale) {
        $payment_details[$sale_id] = array(
            'tax_invoices' => array(),
            'transactions' => array(),
            'received' => 0.0,
            'refund' => 0.0
        );

        $sale_headers = isset($invoice_by_sales[$sale_id]) ? $invoice_by_sales[$sale_id] : array();
        foreach ($sale_headers as $pi_header) {
            if ((string) $pi_header['invoice_no'] === (string) $sale['invoice']
                && (int) $pi_header['sno'] > 0) {
                $sale_by_pi_id[(int) $pi_header['sno']] = $sale_id;
            }
        }

        foreach ($lines[$sale_id] as $line) {
            $ticket_key = strtoupper(trim((string) $line['ticket_id']));
            if ($ticket_key !== '') {
                $payment_ticket_keys[$sale_id][$ticket_key] = true;
            }
        }
    }

    $sale_by_ti_number = array();
    $ti_numbers = array();
    if ($sale_by_pi_id) {
        $pi_ids = array_keys($sale_by_pi_id);
        $pi_id_placeholders = implode(',', array_fill(0, php8_count($pi_ids), '?'));
        $tax_invoices = $fetch_all(
            "SELECT sno, source_pi_id, invoice_no, s_date, total
             FROM invoice
             WHERE company = ? AND source_pi_id IN ($pi_id_placeholders)
             ORDER BY s_date, sno",
            's' . str_repeat('i', php8_count($pi_ids)),
            array_merge(array($company), $pi_ids)
        );
        foreach ($tax_invoices as $ti) {
            $sale_id = $sale_by_pi_id[(int) $ti['source_pi_id']];
            $ti_key = strtoupper(trim((string) $ti['invoice_no']));
            $payment_details[$sale_id]['tax_invoices'][] = $ti;
            if ($ti_key !== '') {
                $ti_numbers[$ti_key] = (string) $ti['invoice_no'];
                $sale_by_ti_number[$ti_key][$sale_id] = true;
            }
        }
    }

    if ($ti_numbers) {
        $invoice_placeholders = implode(',', array_fill(0, php8_count($ti_numbers), '?'));
        $transactions = $fetch_all(
            "SELECT invoice_id, ticket_id, milestone_stage, date, credit, debit
             FROM bank_trans_with_ticket
             WHERE company_id = ? AND company = ?
               AND invoice_id IN ($invoice_placeholders)
               AND (credit <> 0 OR debit <> 0)
             ORDER BY date, invoice_id, ticket_id",
            'is' . str_repeat('s', php8_count($ti_numbers)),
            array_merge(array($company_id, $company), array_values($ti_numbers))
        );
        foreach ($transactions as $transaction) {
            $ti_key = strtoupper(trim((string) $transaction['invoice_id']));
            $ticket_key = strtoupper(trim((string) $transaction['ticket_id']));
            if (!isset($sale_by_ti_number[$ti_key])) {
                continue;
            }
            foreach (array_keys($sale_by_ti_number[$ti_key]) as $sale_id) {
                if (!isset($payment_ticket_keys[$sale_id][$ticket_key])) {
                    continue;
                }
                $payment_details[$sale_id]['transactions'][] = $transaction;
                $payment_details[$sale_id]['received'] += (float) $transaction['credit'];
                $payment_details[$sale_id]['refund'] += (float) $transaction['debit'];
            }
        }
    }

    foreach ($payment_details as $sale_id => &$details) {
        $details['paid'] = max(0, round($details['received'] - $details['refund'], 2));
        $details['remaining'] = max(0, round((float) $rows[$sale_id]['total'] - $details['paid'], 2));
        if ($details['remaining'] <= 0) {
            $details['status'] = 'Paid';
            $details['label_class'] = 'success';
        } elseif ($details['paid'] > 0) {
            $details['status'] = 'Partially Paid';
            $details['label_class'] = 'warning';
        } else {
            $details['status'] = 'Unpaid';
            $details['label_class'] = 'danger';
        }
    }
    unset($details);

    define('AUTO_PI_LIST_PRELOAD',true);
    require_once __DIR__.'/export_auto_proforma_sales.php';
    $piSnapshot = autoPiBeginSnapshot();
    $page_url = function ($next_page) use ($escape) {
        $params = $_GET;
        $params['p'] = $next_page;
        return $escape('auto_proforma_sales.php?' . http_build_query($params));
    };
    $money = function ($amount) {
        return number_format((float) $amount, 2);
    };
?>
<div class="content-wrapper">
    
    <section class="content-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
        <h1>Auto Proforma Invoices</h1>
        <?php if ($piSnapshot) { ?>
        <a id="autoPiCsvDownload" style="display:inline-block;background:#008548;color:#fff;padding:9px 16px;border-radius:4px;font-weight:600;white-space:nowrap;text-decoration:none" href="export_auto_proforma_sales.php?snapshot=<?php echo $piSnapshot[0]; ?>" title="All filtered invoices."><i class="fa fa-download"></i> Export CSV</a>
        <?php } else { ?>
        <span class="text-danger">CSV preload unavailable. Check the PHP session and temporary folder.</span>
        <?php } ?>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-body">
                <form class="row" method="get" action="auto_proforma_sales.php">
                    <input type="hidden" name="p" value="1">
                    <div class="col-md-3 col-sm-6 form-group">
                        <label for="q">Search</label>
                        <input class="form-control" id="q" name="q" type="text" value="<?php echo $escape($filters['q']); ?>" placeholder="Customer, ticket, script or invoice">
                    </div>
                    <div class="col-md-2 col-sm-6 form-group">
                        <label for="dues">Dues</label>
                        <select class="form-control" name="dues" id="dues">
                            <option value="">Final + Milestone</option>
                            <option value="final"<?php if ($filters['dues'] === 'final') echo ' selected'; ?>>Final Payment</option>
                            <option value="milestone"<?php if ($filters['dues'] === 'milestone') echo ' selected'; ?>>Milestone</option>
                        </select>
                    </div>
                    <div class="col-md-2 col-sm-6 form-group">
                        <label for="rm">Relationship Manager</label>
                        <select class="form-control select2" name="rm" id="rm">
                            <option value="">All RMs</option>
                            <?php foreach ($managers as $userid => $manager_name) { ?>
                                <option value="<?php echo $escape($userid); ?>"<?php if ((string) $userid === $filters['rm']) echo ' selected'; ?>><?php echo $escape($manager_name); ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-2 col-sm-6 form-group">
                        <label for="fee_type">Fee Type</label>
                        <select class="form-control" name="fee_type" id="fee_type">
                            <option value="">All</option>
                            <option value="fixed"<?php if ($filters['fee_type'] === 'fixed') echo ' selected'; ?>>Fixed</option>
                            <option value="variable"<?php if ($filters['fee_type'] === 'variable') echo ' selected'; ?>>Variable</option>
                        </select>
                    </div>
                    <div class="col-md-3 col-sm-6 form-group">
                        <label for="s_date">Invoice Date Range</label>
                        <div class="input-group">
                            <input class="form-control" type="text" name="s_date" id="s_date" aria-label="From date" value="<?php echo date('d-m-Y', strtotime($s_date)); ?>">
                            <span class="input-group-addon">to</span>
                            <input class="form-control" type="text" name="e_date" id="e_date" aria-label="To date" value="<?php echo date('d-m-Y', strtotime($e_date)); ?>">
                        </div>
                    </div>
                    <div class="col-xs-12 form-group">
                        <button class="btn btn-primary" type="submit">Search</button>
                        <a class="btn btn-default" href="auto_proforma_sales.php">Reset</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>First TI No.</th>
                                <th>Ticket</th>
                                <th>Fee Type</th>
                                <th>RM</th>
                                <th>Invoice Lines</th>
                                <th class="text-right">Final Due</th>
                                <th class="text-right">Milestone Due</th>
                                <th class="text-right">Invoice Amount</th>
                                <th>Payment Status</th>
                                <th>Address</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!$rows) { ?>
                            <tr><td colspan="12" class="text-center">No auto proforma invoices found.</td></tr>
                        <?php } ?>
                        <?php foreach ($rows as $sale_id => $sale) {
                            $sale_lines = isset($lines[$sale_id]) ? $lines[$sale_id] : array();
                            $row_tickets = array();
                            $fee_types = array();
                            $addresses = array();
                            $final_due = 0;
                            $milestone_due = 0;
                            $has_final = false;
                            $has_milestone = false;
                            foreach ($sale_lines as $line) {
                                $ticket_key = trim((string) $line['ticket_id']);
                                if ($ticket_key !== '') {
                                    $row_tickets[$ticket_key] = $ticket_key;
                                }
                                if (isset($tickets[$ticket_key])) {
                                    $ticket = $tickets[$ticket_key];
                                    if ($ticket['agreement_id'] !== null) {
                                        $fee = (string) $ticket['muds_fee_option'] === '1' ? 'Fixed' : 'Variable';
                                        $fee_types[$fee] = $fee;
                                    }
                                    $address = trim((string) $ticket['address']);
                                    if ($address !== '') {
                                        $addresses[$address] = $address;
                                    }
                                }
                                $stage = strtolower(trim((string) $line['milestone_stage']));
                                if ($stage === 'final payment') {
                                    $final_due += (float) $line['amt'];
                                    $has_final = true;
                                } elseif ($stage !== '') {
                                    $milestone_due += (float) $line['amt'];
                                    $has_milestone = true;
                                }
                            }
                            $rm = isset($headers[$sale_id]) ? $headers[$sale_id]['order_by'] : '';
                            $rm_label = isset($managers[$rm]) ? $managers[$rm] : $rm;
                        ?>
                            <tr>
                                <td><strong><?php echo $escape($sale['customer']); ?></strong><br>
                                    PI <?php echo $escape($sale['invoice']); ?>
                                </td>
                                <td><?php echo isset($first_ti_by_sale[$sale_id]) ? $escape($first_ti_by_sale[$sale_id]) : '&mdash;'; ?></td>
                                <td><?php echo $row_tickets ? $escape(implode(', ', $row_tickets)) : '&mdash;'; ?></td>
                                <td><?php echo $fee_types ? $escape(implode(', ', $fee_types)) : '&mdash;'; ?></td>
                                <td><?php echo $rm_label !== '' ? $escape($rm_label) : '&mdash;'; ?></td>
                                <td>
                                    <?php if ($sale_lines) { ?>
                                        <ul class="list-unstyled">
                                        <?php foreach ($sale_lines as $line) {
                                            $description = trim((string) $line['description']);
                                            if ($description === '') {
                                                $description = trim((string) $line['milestone_stage']);
                                            }
                                            if ($description === '') {
                                                continue;
                                            }
                                        ?>
                                            <li>&bull; <?php echo $escape($description); ?></li>
                                        <?php } ?>
                                        </ul>
                                    <?php } else { ?>&mdash;<?php } ?>
                                </td>
                                <td class="text-right"><?php echo $has_final ? $money($final_due) : '&mdash;'; ?></td>
                                <td class="text-right"><?php echo $has_milestone ? $money($milestone_due) : '&mdash;'; ?></td>
                                <td class="text-right"><strong><?php echo $money($sale['total']); ?></strong></td>
                                <td>
                                    <button type="button" class="btn btn-xs btn-<?php echo $payment_details[$sale_id]['label_class']; ?>"
                                            data-toggle="modal" data-target="#payment-details-<?php echo $sale_id; ?>"
                                            title="View payment details"><?php echo $escape($payment_details[$sale_id]['status']); ?></button>
                                </td>
                                <td><?php echo $addresses ? nl2br($escape(implode("\n", $addresses))) : '&mdash;'; ?></td>
                                <td>
                                    <div class="btn-group btn-group-xs" role="group" aria-label="Invoice actions">
                                        <a class="btn btn-default" href="proforma_sales_e.php?id=<?php echo $sale_id; ?>" title="Edit" target="_blank" rel="noopener"  aria-label="Edit"><i class="fa fa-pencil"  aria-hidden="true"></i></a>
                                        <a class="btn btn-default" href="print_proforma_invoice.php?nid=<?php echo $sale_id; ?>" target="_blank" rel="noopener" title="Print" aria-label="Print"><i class="fa fa-print" aria-hidden="true"></i></a>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
                <p>Showing <?php echo $invoice_count ? $offset + 1 : 0; ?>–<?php echo min($offset + 15, $invoice_count); ?> of <?php echo $invoice_count; ?> invoices
                    &nbsp;|&nbsp; Total GST <?php echo $money($total_gst); ?>
                    &nbsp;|&nbsp; Total Invoice Amount <?php echo $money($total_amount); ?></p>
                <?php if ($last_page > 1) { ?>
                    <nav aria-label="Pagination">
                        <ul class="pagination pagination-sm">
                        <?php if ($page > 1) { ?><li><a href="<?php echo $page_url($page - 1); ?>">Previous</a></li><?php } ?>
                        <?php for ($n = max(1, $page - 4); $n <= min($last_page, $page + 4); $n++) { ?>
                            <li<?php if ($n === $page) echo ' class="active"'; ?>><a href="<?php echo $page_url($n); ?>"><?php echo $n; ?></a></li>
                        <?php } ?>
                        <?php if ($page < $last_page) { ?><li><a href="<?php echo $page_url($page + 1); ?>">Next</a></li><?php } ?>
                        </ul>
                    </nav>
                <?php } ?>
            </div>
        </div>
    </section>
    <?php foreach ($payment_details as $sale_id => $details) { ?>
        <div class="modal fade" id="payment-details-<?php echo $sale_id; ?>" tabindex="-1"
             role="dialog" aria-labelledby="payment-title-<?php echo $sale_id; ?>">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="payment-title-<?php echo $sale_id; ?>">
                            Payment details for PI <?php echo $escape($rows[$sale_id]['invoice']); ?>
                        </h4>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-4"><strong>PI Amount</strong><p><?php echo $money($rows[$sale_id]['total']); ?></p></div>
                            <div class="col-sm-4"><strong>Paid Amount</strong><p><?php echo $money($details['paid']); ?></p></div>
                            <div class="col-sm-4"><strong>Unpaid Amount</strong><p><?php echo $money($details['remaining']); ?></p></div>
                        </div>
                        <h4>Linked Tax Invoices</h4>
                        <?php if ($details['tax_invoices']) { ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-condensed">
                                    <thead><tr><th>TI Number</th><th>TI Date</th><th class="text-right">TI Amount</th></tr></thead>
                                    <tbody>
                                    <?php foreach ($details['tax_invoices'] as $ti) { ?>
                                        <tr>
                                            <td><?php echo $escape($ti['invoice_no']); ?></td>
                                            <td><?php echo $escape($ti['s_date']); ?></td>
                                            <td class="text-right"><?php echo $money($ti['total']); ?></td>
                                        </tr>
                                    <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php } else { ?>
                            <p class="text-muted">No tax invoice is linked to this PI.</p>
                        <?php } ?>

                        <h4>Bank Transactions</h4>
                        <?php if ($details['transactions']) { ?>
                            <p>Bank received <strong><?php echo $money($details['received']); ?></strong>
                               &nbsp;|&nbsp; Refunded <strong><?php echo $money($details['refund']); ?></strong></p>
                            <div class="table-responsive">
                                <table class="table table-bordered table-condensed">
                                    <thead>
                                        <tr><th>Payment Date</th><th>TI Number</th><th>Ticket</th><th>Milestone</th>
                                            <th class="text-right">Received</th><th class="text-right">Refunded</th></tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($details['transactions'] as $transaction) { ?>
                                        <tr>
                                            <td><?php echo $escape($transaction['date']); ?></td>
                                            <td><?php echo $escape($transaction['invoice_id']); ?></td>
                                            <td><?php echo $escape($transaction['ticket_id']); ?></td>
                                            <td><?php echo $escape($transaction['milestone_stage']); ?></td>
                                            <td class="text-right"><?php echo $money($transaction['credit']); ?></td>
                                            <td class="text-right"><?php echo $money($transaction['debit']); ?></td>
                                        </tr>
                                    <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php } else { ?>
                            <p class="text-muted">No matching bank transactions were found.</p>
                        <?php } ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-label="Invoice preview">
        <div class="modal-dialog modal-md" role="document"><div class="modal-content"></div></div>
    </div>
</div>
<script>
$(function () {
    if ($.fn.datepick) {
        $('#s_date, #e_date').datepick({dateFormat: 'dd-mm-yyyy'});
    }
    // if ($.fn.select2) {
        // $('#rm').select2();
    // }
    $('#myModal').on('hidden.bs.modal', function () {
        $(this).removeData('bs.modal');
    });
});
</script>
<?php
    if ($piSnapshot) {
        $preparePi = function () use ($piSnapshot,$fetch_all,$company,$company_id,$filtered,$invoice_by_sales,
            $pre_by_key,$find_matching_tickets,$agreement_by_sno,$customer_by_email,$customer_rows,$managers,
            $payment_details,$first_ti_by_sale) {
            if (function_exists('set_time_limit')) @set_time_limit(0);
            try {
                autoPiPrepareCsv($piSnapshot[1],$fetch_all,$company,$company_id,$filtered,$invoice_by_sales,
                    $pre_by_key,$find_matching_tickets,$agreement_by_sno,$customer_by_email,$customer_rows,
                    $managers,$payment_details,$first_ti_by_sale);
            } catch (Exception $ex) {
                error_log('Auto PI preload: '.$ex->getMessage());
            }
            fclose($piSnapshot[1]);
        };
    }
    include_once 'footer.php';
    if ($piSnapshot) {
        if (session_id() !== '') session_write_close();
        if (function_exists('fastcgi_finish_request')) fastcgi_finish_request();
        else { if (ob_get_level()) @ob_flush(); flush(); }
        $preparePi();
    }
} ?>

