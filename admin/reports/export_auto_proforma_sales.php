<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
// A snapshot belongs to a single login, company and list request.
function autoPiSnapshotPath($token) {
    if (!is_string($token) || !preg_match('/^[a-f0-9]{32}$/D', $token) || session_id() === '') return false;
    $owner = array(session_id(), $_SESSION['company_id'], $_SESSION['company'],
        isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '', __DIR__, $token);
    return sys_get_temp_dir().'/merp_pi_'.hash('sha256',serialize($owner)).'.csv';
}

if (!defined('AUTO_PI_LIST_PRELOAD')) {
    ob_start();
    include_once('chklogin.php');
    if (empty($val) || $val != 1 || empty($_SESSION['company_id']) || empty($_SESSION['company'])) {
        http_response_code(403);
        exit;
    }
    $path = autoPiSnapshotPath(isset($_GET['snapshot']) ? $_GET['snapshot'] : '');
    if (session_id() !== '') session_write_close();
    while (ob_get_level()) { if (!ob_end_clean()) break; }
    header('Cache-Control: private, no-store');
    $fp = $path && !is_link($path) ? @fopen($path,'rb') : false;
    // A click while the writer is active waits for the same file.
    if (!$fp || !flock($fp, LOCK_SH) || filemtime($path) < time()-900 ||
        fread($fp,1) !== '1') {
        http_response_code(410);
        exit('CSV unavailable or expired. Refresh the invoice list and try again.');
    }
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="Auto_PI_'.date('Y-m-d').'.csv"');
    fpassthru($fp);
    fclose($fp);
    exit;
}

function autoPiBeginSnapshot() {
    $dir = sys_get_temp_dir();
    foreach ((array)glob($dir.'/merp_pi_*.csv') as $old) {
        if ($old && !is_link($old) && preg_match('/merp_pi_[a-f0-9]{64}\.csv$/D',$old)
            && @filemtime($old) < time()-900) @unlink($old);
    }
    $bytes = function_exists('random_bytes') ? random_bytes(16) :
        (function_exists('openssl_random_pseudo_bytes') ? openssl_random_pseudo_bytes(16) : false);
    if (!$bytes) return false;
    $token = bin2hex($bytes);
    $path = autoPiSnapshotPath($token);
    if (!$path) return false;
    $mask = umask(0077);
    $fp = @fopen($path,'x+b');
    umask($mask);
    if (!$fp || !flock($fp,LOCK_EX)) return false;
    fwrite($fp,'0');
    return array($token,$fp);
}

function autoPiPrepareCsv($out,$fetch_all,$company,$company_id,$filtered,$invoice_by_sales,
    $pre_by_key,$find_matching_tickets,$agreement_by_sno,$customer_by_email,$customer_rows,$managers,
    $visiblePayments,$visibleFirst) {
    $get = function ($a,$k) { return isset($a[$k]) ? $a[$k] : ''; };
    $amount = function ($value) { return number_format((float)$value,2,'.',''); };
    $subCompanies = array();
    if ($filtered) {
        foreach ($fetch_all('SELECT id, company_name FROM company_invoice_master WHERE company_id = ?', 'i', array($company_id)) as $issuer) {
            $subCompanies[(int)$issuer['id']] = $issuer['company_name'];
        }
    }
    $columns = array('Sr. No.','Customer','First TI No.','Sub Company','Ticket','Fee Type','RM','Invoice Lines',
        'Final Due','Milestone Due','Invoice Amount','Payment Status',
        'Total Taxable Amount','IGST Amount','CGST Amount','SGST Amount','UTGST Amount',
        'CGST + SGST %','CGST + SGST Amount','Total Amount After Tax','Order By','Address');
    $csv = function ($values) use ($out) {
        $fields = array();
        foreach ($values as $value) {
            $text = str_replace(array("\r\n","\r","\n","\0"),array(' | ',' | ',' | ',''),(string)$value);
            if (preg_match('/^\s*[=+@-]/', $text) && !is_numeric($text)) $text = "'".$text;
            $fields[] = '"'.str_replace('"','""',$text).'"';
        }
        $rowText = implode(',',$fields)."\r\n";
        if (fwrite($out,$rowText) !== strlen($rowText)) throw new Exception('CSV write failed');
    };
    if (fwrite($out,"\xEF\xBB\xBF") !== 3) throw new Exception('CSV write failed');
    $csv($columns);
    $firstByCustomer = array();
    foreach ($filtered as $s) {
        if (isset($visibleFirst[$s['sno']])) $firstByCustomer[$s['customer']] = $visibleFirst[$s['sno']];
    }
    $serial = 0;
    $count = php8_count($filtered);
    for ($offset=0; $offset<$count; $offset+=1500) {
        $page_rows = array_slice($filtered,$offset,1500);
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

        // Resolve the first TI only once per distinct customer, even across batches.
        $needed = array();
        foreach ($rows as $sid=>$s) {
            if (!isset($firstByCustomer[$s['customer']]) && !isset($visiblePayments[$sid])) {
                $needed[$s['customer']] = $sid;
            }
        }
        if ($needed) {
            $page_ids = array_values($needed);
            $page_placeholders = implode(',', array_fill(0, php8_count($page_ids), '?'));
            // Separate joins allow indexes on either customer column.
            $tiSql = "SELECT ps.sno AS sale_id, ti.invoice_no, ti.s_date AS ti_date, ti.sno AS ti_id
                      FROM proforma_sales ps JOIN invoice ti ON ti.company=ps.company AND %s
                      WHERE ps.company=? AND ps.sno IN ($page_placeholders)
                        AND TRIM(ps.customer) <> '' AND TRIM(ti.invoice_no) <> ''";
            $tiArgs = array_merge(array($company), $page_ids);
            $customer_invoices = $fetch_all(
                sprintf($tiSql, 'ti.child_invoice_to=ps.customer').' UNION ALL '.
                sprintf($tiSql, "ti.invoice_to=ps.customer AND (ti.child_invoice_to IS NULL OR TRIM(ti.child_invoice_to)='')").
                " ORDER BY (ti_date IS NULL OR ti_date < '1000-01-01'), ti_date, ti_id",
                str_repeat('s'.str_repeat('i',php8_count($page_ids)),2),
                array_merge($tiArgs,$tiArgs)
            );
            foreach ($customer_invoices as $customer_invoice) {
                $pi_sale_id = (int) $customer_invoice['sale_id'];
                if (!isset($first_ti_by_sale[$pi_sale_id])) {
                    $first_ti_by_sale[$pi_sale_id] = $customer_invoice['invoice_no'];
                }
            }
        }

        foreach ($needed as $name=>$sid) $firstByCustomer[$name] = $get($first_ti_by_sale,$sid);
        $allRows = $rows;
        foreach ($rows as $sid=>$s) {
            $first_ti_by_sale[$sid] = $get($firstByCustomer,$s['customer']);
            if (isset($visiblePayments[$sid])) unset($rows[$sid]);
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


        $rows = $allRows;
        $payment_details += $visiblePayments;
        foreach ($rows as $sale_id => $sale) {
            $descriptions = array();
            $igst = $cgst = $sgst = $utgst = 0.0;
            $combinedRates = array();
            $gstType = strtoupper(str_replace(array(' ', '(', ')'), '', trim((string)$sale['gst_type'])));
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
                $description = trim((string)$line['description']);
                if ($description === '') $description = trim((string)$line['milestone_stage']);
                if ($description !== '') $descriptions[] = $description;
                if (!isset($line['customer']) || strcasecmp($line['customer'],$sale['customer']) === 0) {
                    if ($gstType === 'IGST') {
                        $igst += (float)$get($line,'igst_amt');
                    } elseif ($gstType === 'CGST+SGST') {
                        $rate = (float)$get($line,'cgst') + (float)$get($line,'sgst');
                        $combinedRates[$amount($rate)] = $amount($rate);
                        $cgst += (float)$get($line,'cgst_amt');
                        $sgst += (float)$get($line,'sgst_amt');
                    } elseif ($gstType === 'UTGST') {
                        $utgst += (float)$get($line,'utgst_amt');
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

            $h = $headers[$sale_id];
            $taxable = isset($h['amt']) ? $amount((float)$h['amt'] - (float)$get($sale,'inv_dis')) : '';
            $csv(array(
                ++$serial,
                $sale['customer'], $get($first_ti_by_sale,$sale_id), $get($subCompanies,(int)$get($h,'sub_company')), implode(', ',$row_tickets),
                implode(', ',$fee_types), $rm_label, implode(' | ',$descriptions),
                $has_final ? $amount($final_due) : '', $has_milestone ? $amount($milestone_due) : '',
                $amount($sale['total']), $payment_details[$sale_id]['status'],
                $taxable, $amount($igst), $amount($cgst), $amount($sgst), $amount($utgst),
                $combinedRates ? implode(' | ', $combinedRates) : '0.00', $amount($cgst + $sgst),
                $amount(isset($h['total']) ? $h['total'] : $sale['total']), $rm, implode(' | ',$addresses)
            ));
        }

    }
    if (!fflush($out) || !rewind($out) || fwrite($out,'1') !== 1 || !fflush($out)) {
        throw new Exception('CSV finalization failed');
    }
}
