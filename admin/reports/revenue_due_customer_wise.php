<!DOCTYPE html>
<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */

include_once('chklogin.php');

if ($val == 1) {

    visited(
        $_SERVER['REMOTE_ADDR'],
        'Visited: Customer Wise Revenue Due Report',
        $_SERVER['REQUEST_URI'],
        isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : ''
    );

    $company_id = (int) $_SESSION['company_id'];
    $company = mysqli_real_escape_string($conn, $_SESSION['company']);

    function reportEscape($conn, $value)
    {
        return mysqli_real_escape_string($conn, trim($value));
    }

    function reportInList($conn, $values)
    {
        $clean = array();

        foreach ($values as $value) {
            if ($value !== '' && $value !== null) {
                $clean[] = "'" . mysqli_real_escape_string($conn, $value) . "'";
            }
        }

        return php8_count($clean) ? implode(',', array_unique($clean)) : "''";
    }

    function reportMoney($value)
    {
        return number_format((float) $value, 2, '.', '');
    }

    function reportTicketKey($ticket)
    {
        if (!empty($ticket['sub_ticket'])) {
            if ($ticket['sub_ticket'] == ' A') {
                return $ticket['tkt_id'] . $ticket['sub_ticket'];
            }

            return $ticket['sub_ticket'];
        }

        return $ticket['tkt_id'];
    }

    function reportIsDue($stage, $logs, $dates)
    {
        foreach ($logs as $log) {
            if (
                $stage == 'ISR Forms'
                && $log['stage_number'] == 2
                && in_array($log['cruent_status'], array(
                    'CUSTOMER PENDING',
                    'CP (7 Days)',
                    'CP (15 Days)',
                    'CP (30 Days)',
                    'CP (60 Days)'
                ))
            ) {
                return true;
            }

            if (
                $stage == 'RTA Confirmation'
                && $log['stage_number'] == 2
                && $log['cruent_status'] == 'DONE'
            ) {
                return true;
            }

            if (
                $stage == 'SRN Filing'
                && $log['stage_number'] == 2
                && $log['cruent_status'] == 'VR PENDING'
            ) {
                return true;
            }

            if (
                $stage == 'SRN Approved'
                && $log['stage_number'] == 3
                && $log['cruent_status'] == 'DONE'
            ) {
                return true;
            }
        }

        $day_map = array(
            'Within 30 Days'  => '30',
            'Within 60 Days'  => '60',
            'Within 90 Days'  => '90',
            'Within 120 Days' => '120',
            'Within 150 Days' => '150',
            'Within 180 Days' => '180'
        );

        if (isset($day_map[$stage])) {
            return date('Y-m-d') > $dates[$day_map[$stage]];
        }

        return false;
    }

    function reportAdd(&$target, $key, $amount)
    {
        if (!isset($target[$key])) {
            $target[$key] = 0;
        }

        $target[$key] += (float) $amount;
    }

    function reportEmptyTotals()
    {
        return array(
            'ticket_count' => 0,
            'agreement_shares' => 0,
            'rta_shares' => 0,
            'agreement_valuation' => 0,
            'rta_valuation' => 0,
            'amc_contract' => 0,
            'bill_amount' => 0,
            'received_amount' => 0,
            'expenses' => 0,
            'legal_due' => 0,
            'legal_received' => 0,
            'stamp_due' => 0,
            'stamp_received' => 0,
            'gazette_due' => 0,
            'gazette_received' => 0,
            'succession_due' => 0,
            'succession_received' => 0,
            'regulatory_receivable' => 0,
            'milestone_amount' => 0,
            'milestone_settlement' => 0,
            'milestone_due' => 0,
            'milestone_not_due' => 0,
            'milestone_received' => 0,
            'milestone_balance' => 0,
            'credit_note' => 0,
            'refund' => 0,
            'settlement_from' => 0,
            'settlement_to' => 0,
            'total_receivable' => 0,
            'final_payment_due' => 0,
            'payment_received' => 0
        );
    }

    $keyword = isset($_GET['keyword']) ? reportEscape($conn, $_GET['keyword']) : '';
    $customer_filter = isset($_GET['customer']) ? reportEscape($conn, $_GET['customer']) : '';
    $start_date_raw = isset($_GET['s_date']) ? trim($_GET['s_date']) : '';
    $end_date_raw = isset($_GET['e_date']) ? trim($_GET['e_date']) : '';
    $start_date = $start_date_raw != '' ? date('Y-m-d', strtotime($start_date_raw)) : '';
    $end_date = $end_date_raw != '' ? date('Y-m-d', strtotime($end_date_raw)) : '';
    $per_page = isset($_GET['r_page']) ? (int) $_GET['r_page'] : 15;
    $allowed_page_sizes = array(1000, 2000, 5000, 10000, 20000);

    if (!in_array($per_page, $allowed_page_sizes)) {
        $per_page = 15;
    }

    $where = " WHERE s.company_id = '$company_id' ";

    if ($customer_filter != '') {
        $where .= " AND s.cust_id = '$customer_filter' ";
    }

    if ($start_date != '') {
        $where .= " AND DATE(s.date) >= '$start_date' ";
    }

    if ($end_date != '') {
        $where .= " AND DATE(s.date) <= '$end_date' ";
    }

    if ($keyword != '') {
        $where .= " AND (
            c.name LIKE '%$keyword%'
            OR c.userid LIKE '%$keyword%'
            OR c.email LIKE '%$keyword%'
            OR c.contact LIKE '%$keyword%'
            OR s.tkt_id LIKE '%$keyword%'
            OR s.name_of_script LIKE '%$keyword%'
        ) ";
    }

    $customer_count_query = "
        SELECT COUNT(DISTINCT s.cust_id) AS total_customers
        FROM support_tktdetails s
        LEFT JOIN customer c
            ON c.email = s.cust_id
           AND c.company_id = s.company_id
        $where
    ";

    $customer_count_result = mysqli_query($conn, $customer_count_query)
        or die(mysqli_error($conn));
    $customer_count_row = mysqli_fetch_assoc($customer_count_result);
    $total_customers = (int) $customer_count_row['total_customers'];
    $total_pages = max(1, (int) ceil($total_customers / $per_page));
    $page = isset($_GET['p']) ? (int) $_GET['p'] : 1;
    $page = max(1, min($page, $total_pages));
    $offset = ($page - 1) * $per_page;

    $customer_page_query = "
        SELECT
            s.cust_id,
            COALESCE(NULLIF(c.name, ''), s.cust_id) AS customer_name,
            c.userid,
            c.contact,
            COUNT(*) AS ticket_count
        FROM support_tktdetails s
        LEFT JOIN customer c
            ON c.email = s.cust_id
           AND c.company_id = s.company_id
        $where
        GROUP BY s.cust_id, c.name, c.userid, c.contact
        ORDER BY customer_name ASC
        LIMIT $offset, $per_page
    ";

    $customer_page_result = mysqli_query($conn, $customer_page_query)
        or die(mysqli_error($conn));

    $customers = array();
    $customer_ids = array();

    while ($customer_row = mysqli_fetch_assoc($customer_page_result)) {
        $customer_row['totals'] = reportEmptyTotals();
        $customers[$customer_row['cust_id']] = $customer_row;
        $customer_ids[] = $customer_row['cust_id'];
    }

    $ticket_rows = array();
    $ticket_ids = array();
    $display_ticket_ids = array();
    $script_ids = array();

    if (php8_count($customer_ids)) {
        $customer_in = reportInList($conn, $customer_ids);
        $ticket_query = "
            SELECT s.*
            FROM support_tktdetails s
            WHERE s.company_id = '$company_id'
              AND s.cust_id IN ($customer_in)
        ";

        if ($start_date != '') {
            $ticket_query .= " AND DATE(s.date) >= '$start_date' ";
        }

        if ($end_date != '') {
            $ticket_query .= " AND DATE(s.date) <= '$end_date' ";
        }

        if ($keyword != '') {
            $ticket_query .= " AND (
                s.tkt_id LIKE '%$keyword%'
                OR s.name_of_script LIKE '%$keyword%'
                OR s.cust_id IN (
                    SELECT email FROM customer
                    WHERE company_id = '$company_id'
                      AND (
                          name LIKE '%$keyword%'
                          OR userid LIKE '%$keyword%'
                          OR email LIKE '%$keyword%'
                          OR contact LIKE '%$keyword%'
                      )
                )
            ) ";
        }

        $ticket_query .= " ORDER BY s.tkt_id DESC ";
        $ticket_result = mysqli_query($conn, $ticket_query) or die(mysqli_error($conn));

        while ($ticket = mysqli_fetch_assoc($ticket_result)) {
            $display_id = reportTicketKey($ticket);
            $ticket['_display_id'] = $display_id;
            $ticket_rows[] = $ticket;
            $ticket_ids[] = $ticket['tkt_id'];
            $display_ticket_ids[] = $display_id;

            if (!empty($ticket['script_id'])) {
                $script_ids[] = $ticket['script_id'];
            }
        }
    }

    /* All arrays below are preloaded once. No SQL query is run inside the ticket loop. */
    $stage_master = array();
    $stage_logs = array();
    $milestones = array();
    $regulatory_expenses = array();
    $settlements_by_ticket_stage = array();
    $settlement_from = array();
    $settlement_to = array();
    $received_by_ticket_stage = array();
    $received_by_ticket = array();
    $refund_by_ticket = array();
    $sales_by_ticket = array();
    $regulatory_due = array();
    $employee_expenses = array();
    $purchase_expenses = array();
    $credit_notes = array();
    $script_prices = array();
    $contracts = array();

    if (php8_count($ticket_ids)) {
        $ticket_in = reportInList($conn, $ticket_ids);
        $display_ticket_in = reportInList($conn, $display_ticket_ids);

        $query = "SELECT cust_id, no_of_shares_as_per_rta, stage1, stage2, stage3, stage4, stage5, stage6, stage7
                  FROM stage_master_status
                  WHERE company_id = '$company_id' AND cust_id IN ($ticket_in)";
        $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
        while ($data = mysqli_fetch_assoc($result)) {
            $stage_master[$data['cust_id']] = $data;
        }

        $query = "SELECT ticket_id, stage_number, cruent_status
                  FROM stage_status_log
                  WHERE status_type = '0' AND ticket_id IN ($ticket_in)
                  ORDER BY id ASC";
        $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
        while ($data = mysqli_fetch_assoc($result)) {
            $stage_logs[$data['ticket_id']][] = $data;
        }

        $query = "SELECT sub_ticket, milestone_stage, SUM(settlement_amount) AS amount
                  FROM milestone_adjustment
                  WHERE company_id = '$company_id'
                    AND admin_approval = '1'
                    AND sub_ticket IN ($display_ticket_in)
                  GROUP BY sub_ticket, milestone_stage";
        $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
        while ($data = mysqli_fetch_assoc($result)) {
            $settlements_by_ticket_stage[$data['sub_ticket']][$data['milestone_stage']] = (float) $data['amount'];
        }

        $query = "SELECT to_settlement_sub_tkt_id AS ticket_id, SUM(settlement_amount) AS amount
                  FROM milestone_adjustment
                  WHERE company_id = '$company_id'
                    AND admin_approval = '1'
                    AND execution = '1'
                    AND to_settlement_sub_tkt_id IN ($display_ticket_in)
                  GROUP BY to_settlement_sub_tkt_id";
        $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
        while ($data = mysqli_fetch_assoc($result)) {
            $settlement_from[$data['ticket_id']] = (float) $data['amount'];
        }

        $query = "SELECT sub_ticket AS ticket_id, SUM(settlement_amount) AS amount
                  FROM milestone_adjustment
                  WHERE company_id = '$company_id'
                    AND admin_approval = '1'
                    AND execution = '1'
                    AND to_settlement_sub_tkt_id IS NOT NULL
                    AND to_settlement_sub_tkt_id != ''
                    AND sub_ticket IN ($display_ticket_in)
                  GROUP BY sub_ticket";
        $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
        while ($data = mysqli_fetch_assoc($result)) {
            $settlement_to[$data['ticket_id']] = (float) $data['amount'];
        }

        $bank_tables = array('bank_trans_with_ticket', 'bank_trans_with_ticket_split');

        foreach ($bank_tables as $bank_table) {
            $query = "SELECT ticket_id, milestone_stage, credit, invoice_id
                      FROM $bank_table
                      WHERE company = '$company'
                        AND ticket_id IN ($display_ticket_in)";
            $result = mysqli_query($conn, $query) or die(mysqli_error($conn));

            while ($data = mysqli_fetch_assoc($result)) {
                $amount = (float) $data['credit'];

                if (strpos($data['invoice_id'], 'MMPL') !== false) {
                    $amount = $amount / 1.18;
                }

                reportAdd($received_by_ticket, $data['ticket_id'], $amount);

                if (!isset($received_by_ticket_stage[$data['ticket_id']])) {
                    $received_by_ticket_stage[$data['ticket_id']] = array();
                }

                reportAdd(
                    $received_by_ticket_stage[$data['ticket_id']],
                    $data['milestone_stage'],
                    $amount
                );
            }
        }

        $query = "SELECT ticket_id, SUM(debit) AS amount
                  FROM bank_trans_with_ticket
                  WHERE company_id = '$company_id'
                    AND credit_not_id IS NOT NULL
                    AND ticket_id IN ($display_ticket_in)
                  GROUP BY ticket_id";
        $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
        while ($data = mysqli_fetch_assoc($result)) {
            $refund_by_ticket[$data['ticket_id']] = (float) $data['amount'];
        }

        $query = "SELECT ticket_id, milestone_stage, SUM(credit) AS amount
                  FROM bank_trans_with_ticket
                  WHERE company_id = '$company_id'
                    AND ticket_id IN ($display_ticket_in)
                    AND milestone_stage IN ('Legal Heir', 'Stamp Paper', 'Sucession', 'Succession', 'Gazette')
                  GROUP BY ticket_id, milestone_stage";
        $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
        while ($data = mysqli_fetch_assoc($result)) {
            $regulatory_expenses[$data['ticket_id']][$data['milestone_stage']] = (float) $data['amount'];
        }

        $query = "SELECT ticket_id, SUM(amt - dis_amt) AS amount
                  FROM sales_pre
                  WHERE company_id = '$company_id' AND ticket_id IN ($display_ticket_in)
                  GROUP BY ticket_id";
        $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
        while ($data = mysqli_fetch_assoc($result)) {
            $sales_by_ticket[$data['ticket_id']] = (float) $data['amount'];
        }

        $query = "SELECT ticket_id, description, SUM(amt) AS amount
                  FROM sales_pre
                  WHERE company_id = '$company_id'
                    AND service = 'Regulatory expenses'
                    AND ticket_id IN ($display_ticket_in)
                  GROUP BY ticket_id, description";
        $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
        while ($data = mysqli_fetch_assoc($result)) {
            $description = strtolower($data['description']);
            $type = '';

            if (strpos($description, 'legal heir') !== false) {
                $type = 'legal';
            } elseif (strpos($description, 'stamp paper') !== false) {
                $type = 'stamp';
            } elseif (strpos($description, 'sucession') !== false || strpos($description, 'succession') !== false) {
                $type = 'succession';
            } elseif (strpos($description, 'gazette') !== false) {
                $type = 'gazette';
            }

            if ($type != '') {
                if (!isset($regulatory_due[$data['ticket_id']])) {
                    $regulatory_due[$data['ticket_id']] = array();
                }
                reportAdd($regulatory_due[$data['ticket_id']], $type, $data['amount']);
            }
        }

        $query = "SELECT ticket_id, SUM(total) AS amount
                  FROM emp_expenses
                  WHERE company = '$company'
                    AND expenses_type != 'Fixed Assets'
                    AND b_id = 0
                    AND ticket_id IN ($display_ticket_in)
                  GROUP BY ticket_id";
        $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
        while ($data = mysqli_fetch_assoc($result)) {
            $employee_expenses[$data['ticket_id']] = (float) $data['amount'];
        }

        $query = "SELECT ticket_id, SUM(amt) AS amount
                  FROM purchase_pre
                  WHERE company_id = '$company_id' AND ticket_id IN ($display_ticket_in)
                  GROUP BY ticket_id";
        $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
        while ($data = mysqli_fetch_assoc($result)) {
            $purchase_expenses[$data['ticket_id']] = (float) $data['amount'];
        }

        $query = "SELECT ticket_id, SUM(amt) AS amount
                  FROM credit_not_pre1
                  WHERE company_id = '$company_id' AND ticket_id IN ($display_ticket_in)
                  GROUP BY ticket_id";
        $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
        while ($data = mysqli_fetch_assoc($result)) {
            $credit_notes[$data['ticket_id']] = (float) $data['amount'];
        }
    }

    if (php8_count($script_ids)) {
        $script_in = reportInList($conn, $script_ids);

        $query = "SELECT agreement_id, milestone_date, milestone_stage, milestone_amount
                  FROM stage_milestone
                  WHERE agreement_id IN ($script_in)";
        $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
        while ($data = mysqli_fetch_assoc($result)) {
            $milestones[$data['agreement_id']][] = $data;
        }
    }

    $script_names = array();
    foreach ($ticket_rows as $ticket) {
        if (!empty($ticket['name_of_script'])) {
            $script_names[] = $ticket['name_of_script'];
        }
    }

    if (php8_count($script_names)) {
        $script_name_in = reportInList($conn, $script_names);
        $query = "SELECT script_namee, last_pricee
                  FROM script_master_bouns_year
                  WHERE script_namee IN ($script_name_in)";
        $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
        while ($data = mysqli_fetch_assoc($result)) {
            if (!isset($script_prices[$data['script_namee']])) {
                $script_prices[$data['script_namee']] = (float) $data['last_pricee'];
            }
        }
    }

    if (php8_count($customers)) {
        $customer_names = array();
        foreach ($customers as $customer) {
            $customer_names[] = $customer['customer_name'];
        }

        $customer_name_in = reportInList($conn, $customer_names);
        $query = "SELECT sno, distributor, sub_contract, receivable_amt
                  FROM contract
                  WHERE company = '$company'
                    AND distributor IN ($customer_name_in)
                  ORDER BY sno DESC";
        $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
        while ($data = mysqli_fetch_assoc($result)) {
            $contracts[$data['distributor']][] = $data;
        }
    }

    foreach ($ticket_rows as $ticket) {
        $customer_id = $ticket['cust_id'];

        if (!isset($customers[$customer_id])) {
            continue;
        }

        $display_id = $ticket['_display_id'];
        $master_id = $ticket['tkt_id'];
        $script_id = $ticket['script_id'];
        $share_price = isset($script_prices[$ticket['name_of_script']])
            ? $script_prices[$ticket['name_of_script']]
            : 0;
        $agreement_shares = (float) $ticket['no_of_shares'];
        $rta_shares = isset($stage_master[$master_id]['no_of_shares_as_per_rta'])
            ? (float) $stage_master[$master_id]['no_of_shares_as_per_rta']
            : 0;
        $agreement_valuation = $agreement_shares * $share_price;
        $rta_valuation = $rta_shares * $share_price;

        // $amc_value = 0;
        // $ticket_letters = trim(preg_replace('/[0-9]/', '', $display_id));
        // $customer_name = $customers[$customer_id]['customer_name'];

        // if ($ticket_letters != '' && isset($contracts[$customer_name])) {
            // foreach ($contracts[$customer_name] as $contract) {
                // if (preg_match('/' . preg_quote($ticket_letters, '/') . '/i', $contract['sub_contract'])) {
                    // $amc_value = (float) $contract['receivable_amt'];
                    // break;
                // }
            // }
        // }
		
		$amc_value = 0;

		$ticket_letters = strtoupper(
			preg_replace('/[0-9\s]+/', '', trim($display_id))
		);

		$customer_name = $customers[$customer_id]['customer_name'];

		if (
			$ticket_letters != ''
			&& preg_match('/^[A-Z]+$/', $ticket_letters)
			&& isset($contracts[$customer_name])
		) {

			$pattern = '/^[0-9\s]*'
					 . preg_quote($ticket_letters, '/')
					 . '[0-9\s]*$/iD';

			foreach ($contracts[$customer_name] as $contract) {

				if (preg_match($pattern, trim($contract['sub_contract']))) {

					$amc_value = (float) $contract['receivable_amt'];
					break;
				}
			}
		}

        $bill_amount = isset($sales_by_ticket[$display_id]) ? $sales_by_ticket[$display_id] : 0;
        $received_amount = isset($received_by_ticket[$display_id]) ? $received_by_ticket[$display_id] : 0;
        $refund = isset($refund_by_ticket[$display_id]) ? $refund_by_ticket[$display_id] : 0;
        $credit_note = isset($credit_notes[$display_id]) ? $credit_notes[$display_id] : 0;
        $from_amount = isset($settlement_from[$display_id]) ? $settlement_from[$display_id] : 0;
        $to_amount = isset($settlement_to[$display_id]) ? $settlement_to[$display_id] : 0;
        $expenses = (isset($employee_expenses[$display_id]) ? $employee_expenses[$display_id] : 0)
            + (isset($purchase_expenses[$display_id]) ? $purchase_expenses[$display_id] : 0);

        $due = isset($regulatory_due[$display_id]) ? $regulatory_due[$display_id] : array();
        $received_reg = isset($regulatory_expenses[$display_id]) ? $regulatory_expenses[$display_id] : array();
        $legal_due = isset($due['legal']) ? $due['legal'] : 0;
        $stamp_due = isset($due['stamp']) ? $due['stamp'] : 0;
        $gazette_due = isset($due['gazette']) ? $due['gazette'] : 0;
        $succession_due = isset($due['succession']) ? $due['succession'] : 0;
        $legal_received = isset($received_reg['Legal Heir']) ? $received_reg['Legal Heir'] : 0;
        $stamp_received = isset($received_reg['Stamp Paper']) ? $received_reg['Stamp Paper'] : 0;
        $gazette_received = isset($received_reg['Gazette']) ? $received_reg['Gazette'] : 0;
        $succession_received = 0;

        if (isset($received_reg['Sucession'])) {
            $succession_received += $received_reg['Sucession'];
        }
        if (isset($received_reg['Succession'])) {
            $succession_received += $received_reg['Succession'];
        }

        $regulatory_receivable = max(
            0,
            ($legal_due + $stamp_due + $gazette_due + $succession_due)
            - ($legal_received + $stamp_received + $gazette_received + $succession_received)
        );

        $milestone_amount = 0;
        $milestone_settlement = 0;
        $milestone_due = 0;
        $milestone_not_due = 0;
        $milestone_received = 0;
        $ticket_milestones = isset($milestones[$script_id]) ? $milestones[$script_id] : array();
        $ticket_logs = isset($stage_logs[$master_id]) ? $stage_logs[$master_id] : array();
        $dates = array(
            '30'  => date('Y-m-d', strtotime($ticket['date'] . ' +30 days')),
            '60'  => date('Y-m-d', strtotime($ticket['date'] . ' +60 days')),
            '90'  => date('Y-m-d', strtotime($ticket['date'] . ' +90 days')),
            '120' => date('Y-m-d', strtotime($ticket['date'] . ' +120 days')),
            '150' => date('Y-m-d', strtotime($ticket['date'] . ' +150 days')),
            '180' => date('Y-m-d', strtotime($ticket['date'] . ' +180 days'))
        );

        foreach ($ticket_milestones as $milestone) {
            $stage = $milestone['milestone_stage'];
            $original_amount = (float) $milestone['milestone_amount'];
            $settled = isset($settlements_by_ticket_stage[$display_id][$stage])
                ? $settlements_by_ticket_stage[$display_id][$stage]
                : 0;
            $received = isset($received_by_ticket_stage[$display_id][$stage])
                ? $received_by_ticket_stage[$display_id][$stage]
                : 0;
            $net_amount = max(0, $original_amount - $settled);
            $remaining = max(0, $net_amount - $received);

            $milestone_amount += $original_amount;
            $milestone_settlement += $settled;
            $milestone_received += $received;

            if ($remaining > 0) {
                if (reportIsDue($stage, $ticket_logs, $dates)) {
                    $milestone_due += $remaining;
                } else {
                    $milestone_not_due += $remaining;
                }
            }
        }

        $milestone_balance = max(0, $milestone_due - $milestone_received);
        $total_receivable = max(0, $amc_value - $received_amount - $refund);
        $final_payment_due = 0;
        $has_final_stage = false;

        foreach ($ticket_logs as $log) {
            if (
                $log['stage_number'] == 7
                && in_array($log['cruent_status'], array('LOC RECEIVED', 'CREDITED'))
            ) {
                $has_final_stage = true;
                break;
            }
        }

        if ($has_final_stage) {
            $final_settlement = isset($settlements_by_ticket_stage[$display_id]['Final Payment'])
                ? $settlements_by_ticket_stage[$display_id]['Final Payment']
                : 0;
            $final_payment_due = max(0, $amc_value - $received_amount - $final_settlement);
        }

        $row_values = array(
            'ticket_count' => 1,
            'agreement_shares' => $agreement_shares,
            'rta_shares' => $rta_shares,
            'agreement_valuation' => $agreement_valuation,
            'rta_valuation' => $rta_valuation,
            'amc_contract' => $amc_value,
            'bill_amount' => $bill_amount,
            'received_amount' => $received_amount,
            'expenses' => $expenses,
            'legal_due' => $legal_due,
            'legal_received' => $legal_received,
            'stamp_due' => $stamp_due,
            'stamp_received' => $stamp_received,
            'gazette_due' => $gazette_due,
            'gazette_received' => $gazette_received,
            'succession_due' => $succession_due,
            'succession_received' => $succession_received,
            'regulatory_receivable' => $regulatory_receivable,
            'milestone_amount' => $milestone_amount,
            'milestone_settlement' => $milestone_settlement,
            'milestone_due' => $milestone_due,
            'milestone_not_due' => $milestone_not_due,
            'milestone_received' => $milestone_received,
            'milestone_balance' => $milestone_balance,
            'credit_note' => $credit_note,
            'refund' => $refund,
            'settlement_from' => $from_amount,
            'settlement_to' => $to_amount,
            'total_receivable' => $total_receivable,
            'final_payment_due' => $final_payment_due,
            'payment_received' => $received_amount + $from_amount - $to_amount
        );

        foreach ($row_values as $key => $value) {
            reportAdd($customers[$customer_id]['totals'], $key, $value);
        }
    }

    $grand_totals = reportEmptyTotals();
    foreach ($customers as $customer) {
        foreach ($customer['totals'] as $key => $value) {
            reportAdd($grand_totals, $key, $value);
        }
    }

    $customer_options = '';
    $customer_query = "SELECT email, name FROM customer
                       WHERE company_id = '$company_id' AND email != ''
                       ORDER BY name";
    $customer_result = mysqli_query($conn, $customer_query) or die(mysqli_error($conn));
    while ($customer = mysqli_fetch_assoc($customer_result)) {
        $selected = $customer_filter == $customer['email'] ? ' selected' : '';
        $customer_options .= '<option value="' . htmlspecialchars($customer['email'], ENT_QUOTES) . '"' . $selected . '>'
            . htmlspecialchars($customer['name']) . '</option>';
    }

    $menu_active = 'list_ticket';
    include_once('head.php');
    include_once('header.php');
    include_once('sidebar.php');

    $query_params = $_GET;
    unset($query_params['p']);
    $page_url = '?' . http_build_query($query_params);
    $page_url .= php8_count($query_params) ? '&p=' : 'p=';
?>

<style>
.customer-report-wrapper {
    width: 100%;
    overflow: auto;
    max-height: 900px;
}
.customer-report {
    border-collapse: separate;
    border-spacing: 0;
    min-width: 4200px;
}
.customer-report th,
.customer-report td {
    white-space: nowrap;
    padding: 8px;
    border: 1px solid #ddd;
    text-align: right;
}
.customer-report th {
    position: sticky;
    top: 0;
    z-index: 5;
    background: #f5f5f5;
}
.customer-report th:first-child,
.customer-report td:first-child {
    position: sticky;
    left: 0;
    z-index: 6;
    min-width: 230px;
    text-align: left;
    background: #fff;
}
.customer-report thead th:first-child {
    z-index: 10;
    background: #f5f5f5;
}
.customer-report tfoot td {
    position: sticky;
    bottom: 0;
    z-index: 4;
    font-weight: bold;
    background: #d9edf7;
}
.customer-report tfoot td:first-child {
    z-index: 7;
    background: #d9edf7;
}
.report-summary {
    margin-bottom: 15px;
}
</style>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Customer Wise Revenue Due Report</h1>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-body">
                <form method="get" action="revenue_due_customer_wise.php" class="row">
                    <input type="hidden" name="p" value="1">

                    <div class="col-md-2">
                        <div class="form-group">
                            <input type="text" name="keyword" class="form-control"
                                   placeholder="Customer / ticket / script"
                                   value="<?php echo htmlspecialchars(isset($_GET['keyword']) ? $_GET['keyword'] : ''); ?>">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <select name="customer" class="form-control select2">
                                <option value="">All Customers</option>
                                <?php echo $customer_options; ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                            <input type="date" name="s_date" class="form-control"
                                   value="<?php echo htmlspecialchars($start_date_raw); ?>">
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                            <input type="date" name="e_date" class="form-control"
                                   value="<?php echo htmlspecialchars($end_date_raw); ?>">
                        </div>
                    </div>

                    <div class="col-md-1">
                        <div class="form-group">
                            <select name="r_page" class="form-control">
                                <?php foreach ($allowed_page_sizes as $size) { ?>
                                    <option value="<?php echo $size; ?>" <?php echo $per_page == $size ? 'selected' : ''; ?>>
                                        <?php echo $size; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="revenue_due_customer_wise.php" class="btn btn-default">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Total Customers: <?php echo $total_customers; ?></h3>
            </div>

            <div class="box-body">
                <div class="report-summary">
                    Showing page <?php echo $page; ?> of <?php echo $total_pages; ?>.
                    The totals row covers the customers visible on this page after filters.
                </div>

                <div class="customer-report-wrapper">
                    <table class="customer-report">
                        <thead>
                            <tr>
                                <th style="width:15%">Customer</th>
                                <th>Tickets</th>
                                <th>Agreement Shares</th>
                                <th>RTA Shares</th>
                                <th>Agreement Valuation</th>
                                <th>RTA Valuation</th>
                                <th>AMC Contract</th>
                                <th>Bill Amount</th>
                                <th>Received Amount</th>
                                <th>Expenses</th>
                                <th>Legal Heir Due</th>
                                <th>Legal Heir Received</th>
                                <th>Stamp Paper Due</th>
                                <th>Stamp Paper Received</th>
                                <th>Gazette Due</th>
                                <th>Gazette Received</th>
                                <th>Succession Due</th>
                                <th>Succession Received</th>
                                <th>Regulatory Receivable</th>
                                <th>Milestone Amount</th>
                                <th>Milestone Settlement</th>
                                <th>Milestone Due</th>
                                <th>Milestone Not Due</th>
                                <th>Milestone Received</th>
                                <th>Milestone Balance</th>
                                <th>Credit Note</th>
                                <th>Refund</th>
                                <th>Settlement From Script</th>
                                <th>Settlement To Script</th>
                                <th>Total Balance Receivable</th>
                                <th>Final Payment Due</th>
                                <th>Payment Received Till Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!php8_count($customers)) { ?>
                                <tr>
                                    <td colspan="32" style="text-align:center;">No data found.</td>
                                </tr>
                            <?php } ?>

                            <?php foreach ($customers as $customer) { $t = $customer['totals']; ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($customer['customer_name']); ?></strong><br>
                                        <small>
                                            <?php echo htmlspecialchars($customer['userid']); ?>
                                            <?php echo $customer['contact'] != '' ? ' | ' . htmlspecialchars($customer['contact']) : ''; ?>
                                        </small>
                                    </td>
                                    <td><?php echo (int) $t['ticket_count']; ?></td>
                                    <?php
                                    foreach ($t as $key => $value) {
                                        if ($key == 'ticket_count') {
                                            continue;
                                        }
                                    ?>
                                        <td><?php echo reportMoney($value); ?></td>
                                    <?php } ?>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td>PAGE GRAND TOTAL</td>
                                <td><?php echo (int) $grand_totals['ticket_count']; ?></td>
                                <?php
                                foreach ($grand_totals as $key => $value) {
                                    if ($key == 'ticket_count') {
                                        continue;
                                    }
                                ?>
                                    <td><?php echo reportMoney($value); ?></td>
                                <?php } ?>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="text-center" style="margin-top:15px;">
                    <ul class="pagination" style="margin:0;">
                        <li class="<?php echo $page <= 1 ? 'disabled' : ''; ?>">
                            <a href="<?php echo $page <= 1 ? '#' : $page_url . ($page - 1); ?>">Previous</a>
                        </li>
                        <li class="active"><a href="#"><?php echo $page; ?> / <?php echo $total_pages; ?></a></li>
                        <li class="<?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                            <a href="<?php echo $page >= $total_pages ? '#' : $page_url . ($page + 1); ?>">Next</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</div>

<?php
    include_once('footer.php');
}
?>
