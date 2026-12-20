<!DOCTYPE html>
<?php
include_once "chklogin.php";

if ($val == 1) {

    visited(
        $_SERVER["REMOTE_ADDR"],
        "Visited:View sales report page",
        $_SERVER["REQUEST_URI"],
        $_SERVER["HTTP_REFERER"]
    );

    include_once "head.php";
    include_once "header.php";
    include_once "sidebar.php";

    function dbQuote($conn, $value)
    {
        return "'" . mysqli_real_escape_string($conn, (string)$value) . "'";
    }

    function generateFinancialYearOptions($startYear = 2015, $selectedYear = null)
    {
        $currentYear = date('Y');

        if ($selectedYear === null) {
            $selectedYear = $currentYear;
        }

        $options = "<option value=''>Please Select Year</option>\n";
        $selected = ($selectedYear == '1970') ? " selected='selected'" : "";
        $options .= "<option value='1970'" . $selected . ">All Data</option>\n";

        for ($year = $currentYear + 2; $year >= $startYear; $year--) {
            $nextYear = $year + 1;
            $selected = ($year == $selectedYear) ? " selected='selected'" : "";
            $options .= "<option value='" . $year . "'" . $selected . ">" . $year . "-" . $nextYear . "</option>\n";
        }

        return $options;
    }

    function isDue($stage, $row_stage_log, $dates)
    {
        switch ($stage) {
            case 'ISR Forms':
                foreach ($row_stage_log as $log) {
                    if (
                        $log['stage_number'] == 2 &&
                        in_array($log['cruent_status'], [
                            'CUSTOMER PENDING',
                            'CP (7 Days)',
                            'CP (15 Days)',
                            'CP (30 Days)',
                            'CP (60 Days)'
                        ])
                    ) {
                        return true;
                    }
                }
                return false;

            case 'RTA Confirmation':
                foreach ($row_stage_log as $log) {
                    if ($log['stage_number'] == 2 && $log['cruent_status'] == 'DONE') {
                        return true;
                    }
                }
                return false;

            case 'SRN Filing':
                foreach ($row_stage_log as $log) {
                    if ($log['stage_number'] == 2 && $log['cruent_status'] == 'VR PENDING') {
                        return true;
                    }
                }
                return false;

            case 'SRN Approved':
                foreach ($row_stage_log as $log) {
                    if ($log['stage_number'] == 3 && $log['cruent_status'] == 'DONE') {
                        return true;
                    }
                }
                return false;

            case 'Within 30 Days':
                return date('Y-m-d') > $dates['30'];
            case 'Within 60 Days':
                return date('Y-m-d') > $dates['60'];
            case 'Within 90 Days':
                return date('Y-m-d') > $dates['90'];
            case 'Within 120 Days':
                return date('Y-m-d') > $dates['120'];
            case 'Within 150 Days':
                return date('Y-m-d') > $dates['150'];
            case 'Within 180 Days':
                return date('Y-m-d') > $dates['180'];
            default:
                return false;
        }
    }

    function normalizeFinalTicketId($tkt_id, $sub_ticket)
    {
        if (!empty($sub_ticket)) {
            if (trim($sub_ticket) == 'A') {
                return $tkt_id . $sub_ticket;
            }
            return $sub_ticket;
        }

        return $tkt_id;
    }

    function initMonthBuckets($currentYears, $nextYears)
    {
        $monthWiseMilestone = [];
        $monthWiseFinal = [];
        $monthWiseFullPayment = [];

        for ($m = 4; $m <= 12; $m++) {
            $monthName = date('M Y', strtotime($currentYears . '-' . $m . '-01'));
            $monthWiseMilestone[$monthName] = 0;
            $monthWiseFinal[$monthName] = 0;
            $monthWiseFullPayment[$monthName] = 0;
        }

        for ($m = 1; $m <= 3; $m++) {
            $monthName = date('M Y', strtotime($nextYears . '-' . $m . '-01'));
            $monthWiseMilestone[$monthName] = 0;
            $monthWiseFinal[$monthName] = 0;
            $monthWiseFullPayment[$monthName] = 0;
        }

        return [$monthWiseMilestone, $monthWiseFinal, $monthWiseFullPayment];
    }

    function preloadCustomerMap($conn, $emails)
    {
        $map = [];
        if (empty($emails)) {
            return $map;
        }

        $in = implode(',', array_map(function ($value) use ($conn) {
            return dbQuote($conn, $value);
        }, array_values(array_unique($emails))));

        $sql = "SELECT email, name FROM customer WHERE email IN ($in)";
        $rs = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($rs)) {
            $map[$row['email']] = $row['name'];
        }

        return $map;
    }

    function preloadContracts($conn, $company, $distributors)
    {
        $map = [];
        if (empty($distributors)) {
            return $map;
        }

        $in = implode(',', array_map(function ($value) use ($conn) {
            return dbQuote($conn, $value);
        }, array_values(array_unique($distributors))));

        $sql = "
            SELECT sno, distributor, sub_contract, receivable_amt
            FROM contract
            WHERE company = " . dbQuote($conn, $company) . "
            AND distributor IN ($in)
            ORDER BY distributor ASC, sno DESC
        ";
        $rs = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($rs)) {
            $map[$row['distributor']][] = $row;
        }

        return $map;
    }

    function preloadMilestones($conn, $scriptIds)
    {
        $map = [];
        if (empty($scriptIds)) {
            return $map;
        }

        $in = implode(',', array_map(function ($value) use ($conn) {
            return dbQuote($conn, $value);
        }, array_values(array_unique($scriptIds))));

        $sql = "
            SELECT agreement_id, milestone_date, milestone_stage, milestone_amount
            FROM stage_milestone
            WHERE agreement_id IN ($in)
            ORDER BY milestone_date ASC, milestone_stage ASC
        ";
        $rs = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($rs)) {
            $map[$row['agreement_id']][] = [
                'milestone_date' => $row['milestone_date'],
                'milestone_stage' => $row['milestone_stage'],
                'milestone_amount' => $row['milestone_amount'],
            ];
        }

        return $map;
    }

    function preloadBankBalances($conn, $company, $ticketIds)
    {
        $map = [];
        if (empty($ticketIds)) {
            return $map;
        }

        $in = implode(',', array_map(function ($value) use ($conn) {
            return dbQuote($conn, $value);
        }, array_values(array_unique($ticketIds))));

        foreach (['bank_trans_with_ticket', 'bank_trans_with_ticket_split'] as $table) {
            $sql = "
                SELECT ticket_id, credit, invoice_id
                FROM $table
                WHERE company = " . dbQuote($conn, $company) . "
                AND ticket_id IN ($in)
            ";
            $rs = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($rs)) {
                $credit = floatval($row['credit']);
                if (strpos($row['invoice_id'], 'MMPL') !== false) {
                    $credit = $credit / 1.18;
                }
                if (!isset($map[$row['ticket_id']])) {
                    $map[$row['ticket_id']] = 0;
                }
                $map[$row['ticket_id']] += $credit;
            }
        }

        return $map;
    }

    function preloadReceivedAmounts($conn, $ticketIds)
    {
        $map = [];
        if (empty($ticketIds)) {
            return $map;
        }

        $in = implode(',', array_map(function ($value) use ($conn) {
            return dbQuote($conn, $value);
        }, array_values(array_unique($ticketIds))));

        foreach (['bank_trans_with_ticket', 'bank_trans_with_ticket_split'] as $table) {
            $sql = "
                SELECT ticket_id, milestone_stage, credit, invoice_id
                FROM $table
                WHERE ticket_id IN ($in)
            ";
            $rs = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($rs)) {
                $credit = floatval($row['credit']);
                if (strpos($row['invoice_id'], 'MMPL') !== false) {
                    $credit = $credit / 1.18;
                }
                if (!isset($map[$row['ticket_id']])) {
                    $map[$row['ticket_id']] = [];
                }
                if (!isset($map[$row['ticket_id']][$row['milestone_stage']])) {
                    $map[$row['ticket_id']][$row['milestone_stage']] = 0;
                }
                $map[$row['ticket_id']][$row['milestone_stage']] += $credit;
            }
        }

        return $map;
    }

    function preloadRefunds($conn, $companyId, $ticketIds)
    {
        $map = [];
        if (empty($ticketIds)) {
            return $map;
        }

        $in = implode(',', array_map(function ($value) use ($conn) {
            return dbQuote($conn, $value);
        }, array_values(array_unique($ticketIds))));

        $sql = "
            SELECT ticket_id, SUM(debit) AS refund_amt
            FROM bank_trans_with_ticket
            WHERE company_id = " . dbQuote($conn, $companyId) . "
            AND credit_not_id IS NOT NULL
            AND ticket_id IN ($in)
            GROUP BY ticket_id
        ";
        $rs = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($rs)) {
            $map[$row['ticket_id']] = floatval($row['refund_amt']);
        }

        return $map;
    }

    function preloadSettlements($conn, $companyId, $ticketIds)
    {
        $map = [];
        if (empty($ticketIds)) {
            return $map;
        }

        $in = implode(',', array_map(function ($value) use ($conn) {
            return dbQuote($conn, $value);
        }, array_values(array_unique($ticketIds))));

        $sql = "
            SELECT sub_ticket, milestone_stage, SUM(settlement_amount) AS settlement_amount
            FROM milestone_adjustment
            WHERE admin_approval = '1'
            AND sub_ticket IN ($in)
            GROUP BY sub_ticket, milestone_stage
        ";
        $rs = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($rs)) {
            $map[$row['sub_ticket']][$row['milestone_stage']] = floatval($row['settlement_amount']);
        }

        return $map;
    }

    function preloadFinalSettlements($conn, $companyId, $ticketIds)
    {
        $map = [];
        if (empty($ticketIds)) {
            return $map;
        }

        $in = implode(',', array_map(function ($value) use ($conn) {
            return dbQuote($conn, $value);
        }, array_values(array_unique($ticketIds))));

        $sql = "
            SELECT sub_ticket, SUM(settlement_amount) AS settlement_amount
            FROM milestone_adjustment
            WHERE milestone_stage = 'Final Payment'
            AND admin_approval = '1'
            AND company_id = " . dbQuote($conn, $companyId) . "
            AND sub_ticket IN ($in)
            GROUP BY sub_ticket
        ";
        $rs = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($rs)) {
            $map[$row['sub_ticket']] = floatval($row['settlement_amount']);
        }

        return $map;
    }

    function preloadStageLogs($conn, $ticketIds)
    {
        $map = [];
        $finalDue = [];
        if (empty($ticketIds)) {
            return [$map, $finalDue];
        }

        $in = implode(',', array_map(function ($value) use ($conn) {
            return dbQuote($conn, $value);
        }, array_values(array_unique($ticketIds))));

        $sql = "
            SELECT *
            FROM stage_status_log
            WHERE ticket_id IN ($in)
        ";
        $rs = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($rs)) {
            $map[$row['ticket_id']][] = $row;
            if (
                $row['stage_number'] == 7 &&
                $row['status_type'] == '0' &&
                in_array($row['cruent_status'], ['LOC RECEIVED', 'CREDITED'])
            ) {
                $finalDue[$row['ticket_id']] = true;
            }
        }

        return [$map, $finalDue];
    }

    function getCachedAMCData($customerName, $tkt_id, $script_id, $contractsByDistributor, $milestonesByAgreementId)
    {
        $amc_value = 0;
        $milestones = isset($milestonesByAgreementId[$script_id]) ? $milestonesByAgreementId[$script_id] : [];

        $tkt_text_val = trim(preg_replace("/[0-9]/", "", $tkt_id));
        if ($tkt_text_val !== '' && isset($contractsByDistributor[$customerName])) {
            $pattern = '/' . preg_quote($tkt_text_val, '/') . '/i';
            foreach ($contractsByDistributor[$customerName] as $contract) {
                if (@preg_match($pattern, $contract['sub_contract'])) {
                    $amc_value = floatval($contract['receivable_amt']);
                    break;
                }
            }
        }

        return [
            'amc_value' => $amc_value,
            'milestones' => $milestones,
        ];
    }

    function getSettlementFromCache($settlementMap, $ticketId, $stage)
    {
        return isset($settlementMap[$ticketId][$stage]) ? floatval($settlementMap[$ticketId][$stage]) : 0;
    }

    function getBankBalanceFromCache($bankBalanceMap, $ticketId)
    {
        return isset($bankBalanceMap[$ticketId]) ? floatval($bankBalanceMap[$ticketId]) : 0;
    }

    function getRefundFromCache($refundMap, $ticketId)
    {
        return isset($refundMap[$ticketId]) ? floatval($refundMap[$ticketId]) : 0;
    }

    function getReceivedFromCache($receivedMap, $ticketId, $stage)
    {
        return isset($receivedMap[$ticketId][$stage]) ? floatval($receivedMap[$ticketId][$stage]) : 0;
    }

    function getStageLogFromCache($stageLogMap, $ticketId)
    {
        return isset($stageLogMap[$ticketId]) ? $stageLogMap[$ticketId] : [];
    }

    if (isset($_GET['submit'])) {
        $currentYears = $_GET['select_year'];
        if ($currentYears == '1970') {
            $nextYears = date('Y') + 1;
        } else {
            $nextYears = $currentYears + 1;
        }
        visited($_SERVER['REMOTE_ADDR'], "Visited:MIS Report Management/Remarks MIS Report Page | Year Selected: " . $currentYears . "-" . $nextYears, $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
    } else {
        $currentMonth = date('n');
        if ($currentMonth >= 4) {
            $currentYears = date('Y');
            $nextYears = $currentYears + 1;
        } else {
            $currentYears = date('Y') - 1;
            $nextYears = $currentYears + 1;
        }
    }

    $current_year = date('Y');
    $selected_year = isset($_POST['select_year']) ? $_POST['select_year'] : $current_year;

    $currentMonth = date('n');
    $currentYear = date('Y');
    $defaultFY = ($currentMonth < 4) ? ($currentYear - 1) : $currentYear;
    $selectedYear = (isset($_GET['select_year']) && $_GET['select_year'] !== '') ? $_GET['select_year'] : $defaultFY;

    $companyId = $_SESSION['company_id'];
    $company = $_SESSION['company'];

    $selectedAssignTo = isset($_GET['assign_to']) ? $_GET['assign_to'] : '';
    $dateFrom = $currentYears . '-04-01';
    $dateTo = $nextYears . '-03-31';

    $qry_rows = "
        SELECT DISTINCT
            s.assign_to,
            r.tkt_id,
            r.payment_type,
            r.date AS revenue_date,
            s.cust_id,
            s.script_id,
            s.date,
            s.sub_ticket
        FROM revenue_due_master r
        INNER JOIN support_tktdetails s
            ON s.tkt_id = r.tkt_id
        WHERE s.company_id = " . dbQuote($conn, $companyId) . "
        AND r.company_id = " . dbQuote($conn, $companyId) . "
        AND s.assign_to != 'Not Assigned'
        AND DATE(r.date) BETWEEN " . dbQuote($conn, $dateFrom) . " AND " . dbQuote($conn, $dateTo) . "
        AND r.date IS NOT NULL
        AND r.date != '0000-00-00'
    ";

    if (!empty($selectedAssignTo)) {
        $qry_rows .= " AND s.assign_to = " . dbQuote($conn, $selectedAssignTo);
    }

    $qry_rows .= " ORDER BY s.assign_to ASC, r.tkt_id ASC, r.date ASC";

    $rs_rows = mysqli_query($conn, $qry_rows);

    $rowsByAssignee = [];
    $allOriginalTicketIds = [];
    $allFinalTicketIds = [];
    $allCustomerEmails = [];
    $allScriptIds = [];
    $allDistributors = [];

    while ($row = mysqli_fetch_assoc($rs_rows)) {
        $assignTo = $row['assign_to'];
        $paymentType = $row['payment_type'];
        $month_key = '';
        if (!empty($row['revenue_date'])) {
            $month_key = date('M Y', strtotime($row['revenue_date']));
        }

        $data = [
            'tkt_id'     => $row['tkt_id'],
            'cust_id'    => $row['cust_id'],
            'script_id'  => $row['script_id'],
            'sub_ticket' => $row['sub_ticket'],
            'date'       => $row['date'],
            'month_key'  => $month_key
        ];

        if (!isset($rowsByAssignee[$assignTo])) {
            $rowsByAssignee[$assignTo] = [
                'Milestone' => [],
                'Final' => [],
                'Full Payment Received' => []
            ];
        }

        if ($paymentType === 'Milestone') {
            $rowsByAssignee[$assignTo]['Milestone'][] = $data;
        } elseif ($paymentType === 'Final') {
            $rowsByAssignee[$assignTo]['Final'][] = $data;
        } elseif ($paymentType === 'Full Payment Received') {
            $rowsByAssignee[$assignTo]['Full Payment Received'][] = $data;
        }

        $allOriginalTicketIds[$row['tkt_id']] = $row['tkt_id'];
        $allFinalTicketIds[normalizeFinalTicketId($row['tkt_id'], $row['sub_ticket'])] = normalizeFinalTicketId($row['tkt_id'], $row['sub_ticket']);
        $allCustomerEmails[$row['cust_id']] = $row['cust_id'];
        $allScriptIds[$row['script_id']] = $row['script_id'];
    }

    $customerMap = preloadCustomerMap($conn, array_values($allCustomerEmails));

    foreach ($customerMap as $name) {
        $allDistributors[$name] = $name;
    }

    $contractsByDistributor = preloadContracts($conn, $company, array_values($allDistributors));
    $milestonesByAgreementId = preloadMilestones($conn, array_values($allScriptIds));
    $bankBalanceMap = preloadBankBalances($conn, $company, array_values($allFinalTicketIds));
    $receivedAmountMap = preloadReceivedAmounts($conn, array_values($allFinalTicketIds));
    $refundMap = preloadRefunds($conn, $companyId, array_values($allFinalTicketIds));
    $settlementMap = preloadSettlements($conn, $companyId, array_values($allFinalTicketIds));
    $finalSettlementMap = preloadFinalSettlements($conn, $companyId, array_values($allFinalTicketIds));
    list($stageLogMap, $finalDueMap) = preloadStageLogs($conn, array_values($allOriginalTicketIds));

    $payment_type = [];
    $qry_payment = "
        SELECT DISTINCT payment_type
        FROM revenue_due_master
        WHERE company_id = " . dbQuote($conn, $companyId) . "
        AND payment_type IS NOT NULL
        AND payment_type != ''
        ORDER BY payment_type
    ";
    $rs_payment = mysqli_query($conn, $qry_payment);
    while ($row_payment = mysqli_fetch_assoc($rs_payment)) {
        $payment_type[] = $row_payment['payment_type'];
    }
?>
    <!----------------------- Start : Your page Content ----------------------->
    <script>
        $(function() {
            $('#s_date').datepick({ dateFormat: 'dd-mm-yyyy' });
            $('#e_date').datepick({ dateFormat: 'dd-mm-yyyy' });
            $('#s_date').datepick();
            $('#e_date').datepick();
        });
    </script>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <style>
        .select2-container .select2-selection--single {
            height: 34px !important;
        }

        .table-remark {
            width: auto !important;
            display: inline-table;
        }

        .table-remark th,
        .table-remark td {
            white-space: nowrap;
        }

        .table-remark th:last-child,
        .table-remark td:last-child {
            width: 80px;
        }

        .milestone-row {
            background: #fff8e1;
        }

        .final-row {
            background: #e8f4ff;
        }

        .final-payment-row {
            background: #eafaf1;
        }
    </style>

    <div class="content-wrapper">
        <section class="content-header md_dvice">
            <div class="row">
                <div class="col-md-6 col-sm-5 col-xs-12">
                    <h1 style="float:left;">Expected Payment Projection</h1>
                </div>
            </div>

            <div class="row">
                <form class="mart15" method="get" action="payment_projection_backup.php" style="float:right; width:100%">
                    <div class="col-md-2">
                        <div class="form-group">
                            <select name="assign_to" class="form-control select2" required>
                                <option selected disabled>--Select RM--</option>
                                <?php
                                $qry_user = "SELECT userid, display_username FROM user WHERE company_id = " . dbQuote($conn, $companyId) . " AND LOWER(user_status) = 'active'";
                                $rs_user = mysqli_query($conn, $qry_user);
                                while ($row_user = mysqli_fetch_assoc($rs_user)) {
                                ?>
                                    <option value="<?php echo $row_user['userid']; ?>" <?php if (isset($_GET['assign_to']) && $_GET['assign_to'] == $row_user['userid']) {
                                                                                                echo 'selected';
                                                                                            } ?>><?php echo $row_user['display_username']; ?></option>
                                <?php } ?>
                                <option></option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                            <select name="select_year" class="form-control select2" required>
                                <?php
                                echo generateFinancialYearOptions(2015, $selectedYear);
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <button class="btn btn-primary" name="submit" type="submit">Submit</button>
                    </div>
                </form>
            </div>
        </section>

        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Expected Payment Projection (FY <?php echo $currentYears . "-" . $nextYears; ?>)
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div style="overflow-x:auto;white-space:nowrap;">
                                    <table class="table table-hover table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Assignee</th>
                                                <th>Stage</th>
                                                <th>Total</th>
                                                <?php
                                                for ($m = 4; $m <= 12; $m++) {
                                                    $monthName = date('M Y', strtotime($currentYears . '-' . $m . '-01'));
                                                ?>
                                                    <th><?php echo $monthName; ?></th>
                                                <?php }
                                                for ($m = 1; $m <= 3; $m++) {
                                                    $monthName = date('M Y', strtotime($nextYears . '-' . $m . '-01'));
                                                ?>
                                                    <th><?php echo $monthName; ?></th>
                                                <?php } ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $grand_milestone_total = 0;
                                            $grand_final_total = 0;
                                            $grand_full_payment_total = 0;

                                            foreach ($rowsByAssignee as $assign_to => $bucket) {
                                                list($monthWiseMilestone, $monthWiseFinal, $monthWiseFullPayment) = initMonthBuckets($currentYears, $nextYears);

                                                $milestone_tickets = $bucket['Milestone'];
                                                $final_tickets = $bucket['Final'];
                                                $full_payment_tickets = $bucket['Full Payment Received'];

                                                $milestone_total = 0;
                                                $total_bank_trans_balance = 0;
                                                $total_refund_amt = 0;

                                                foreach ($milestone_tickets as $row) {
                                                    $month_key = $row['month_key'];
                                                    $tkt_id = $row['tkt_id'];
                                                    $cust_id = $row['cust_id'];
                                                    $script_id = $row['script_id'];
                                                    $sub_ticket = $row['sub_ticket'];
                                                    $ticket_id = $row['tkt_id'];
                                                    $final_tkt_id = normalizeFinalTicketId($tkt_id, $sub_ticket);
                                                    $customer_name = isset($customerMap[$cust_id]) ? $customerMap[$cust_id] : '';
                                                    $bank_trans_blance = getBankBalanceFromCache($bankBalanceMap, $final_tkt_id);
                                                    $refund_amt = getRefundFromCache($refundMap, $final_tkt_id);

                                                    $datass = getCachedAMCData($customer_name, $final_tkt_id, $script_id, $contractsByDistributor, $milestonesByAgreementId);
                                                    $amc_value = floatval($datass['amc_value']);
                                                    $milestones123 = $datass['milestones'];

                                                    $milestone_total += $amc_value;
                                                    $total_bank_trans_balance += $bank_trans_blance;
                                                    $total_refund_amt += $refund_amt;

                                                    $original_date = $row['date'];
                                                    $after_30days = date('Y-m-d', strtotime($original_date . ' +30 days'));
                                                    $after_60days = date('Y-m-d', strtotime($original_date . ' +60 days'));
                                                    $after_90days = date('Y-m-d', strtotime($original_date . ' +90 days'));
                                                    $after_120days = date('Y-m-d', strtotime($original_date . ' +120 days'));
                                                    $after_150days = date('Y-m-d', strtotime($original_date . ' +150 days'));
                                                    $after_180days = date('Y-m-d', strtotime($original_date . ' +180 days'));

                                                    $dates = [
                                                        '30' => $after_30days,
                                                        '60' => $after_60days,
                                                        '90' => $after_90days,
                                                        '120' => $after_120days,
                                                        '150' => $after_150days,
                                                        '180' => $after_180days
                                                    ];

                                                    $milestone_amt_due = 0;
                                                    $row_stage_log = getStageLogFromCache($stageLogMap, $ticket_id);

                                                    foreach ($milestones123 as $milestone) {
                                                        $amount = floatval($milestone['milestone_amount']);
                                                        $stage = $milestone['milestone_stage'];
                                                        $settlement = getSettlementFromCache($settlementMap, $final_tkt_id, $stage);
                                                        $amount -= $settlement;
                                                        $received = getReceivedFromCache($receivedAmountMap, $final_tkt_id, $stage);
                                                        $amount -= $received;

                                                        if ($amount > 0) {
                                                            if (isDue($stage, $row_stage_log, $dates)) {
                                                                $milestone_amt_due += $amount;
                                                            }
                                                        }
                                                    }

                                                    $grand_milestone_total += $milestone_amt_due;

                                                    if (!empty($month_key)) {
                                                        $monthWiseMilestone[$month_key] += $milestone_amt_due;
                                                    }
                                                }

                                                $milestone_total = 0;
                                                $total_bank_trans_balance = 0;
                                                $total_settlement_amount = 0;
                                                $final_amount = 0;
                                                $valid_final_due = false;

                                                foreach ($final_tickets as $row) {
                                                    $month_key = $row['month_key'];
                                                    $tkt_id = $row['tkt_id'];
                                                    $cust_id = $row['cust_id'];
                                                    $script_id = $row['script_id'];
                                                    $sub_ticket = $row['sub_ticket'];
                                                    $final_tkt_id = normalizeFinalTicketId($tkt_id, $sub_ticket);
                                                    $customer_name = isset($customerMap[$cust_id]) ? $customerMap[$cust_id] : '';
                                                    $bank_trans_blance = getBankBalanceFromCache($bankBalanceMap, $final_tkt_id);
                                                    $settlement_amount_tkt = isset($finalSettlementMap[$final_tkt_id]) ? $finalSettlementMap[$final_tkt_id] : 0;

                                                    $datass = getCachedAMCData($customer_name, $final_tkt_id, $script_id, $contractsByDistributor, $milestonesByAgreementId);
                                                    $amc_value = floatval($datass['amc_value']);

                                                    $milestone_total += $amc_value;
                                                    $total_bank_trans_balance += $bank_trans_blance;
                                                    $total_settlement_amount += floatval($settlement_amount_tkt);

                                                    if (isset($finalDueMap[$tkt_id])) {
                                                        $valid_final_due = true;
                                                        $month_amount = $amc_value - $bank_trans_blance - floatval($settlement_amount_tkt);
                                                        if (!empty($month_key)) {
                                                            $monthWiseFinal[$month_key] += $month_amount;
                                                        }
                                                    }
                                                }

                                                if ($valid_final_due) {
                                                    $final_amount = $milestone_total - $total_bank_trans_balance - $total_settlement_amount;
                                                    $grand_final_total += $final_amount;
                                                }

                                                $total_bank_trans_balance = 0;
                                                foreach ($full_payment_tickets as $row) {
                                                    $month_key = $row['month_key'];
                                                    $tkt_id = $row['tkt_id'];
                                                    $sub_ticket = $row['sub_ticket'];
                                                    $final_tkt_id = normalizeFinalTicketId($tkt_id, $sub_ticket);
                                                    $bank_trans_blance = getBankBalanceFromCache($bankBalanceMap, $final_tkt_id);
                                                    $total_bank_trans_balance += $bank_trans_blance;

                                                    if (!empty($month_key)) {
                                                        $monthWiseFullPayment[$month_key] += $bank_trans_blance;
                                                    }
                                                }

                                                $grand_full_payment_total += $total_bank_trans_balance;
                                            ?>
                                                <tr class="milestone-row">
                                                    <td rowspan="3"><b><?php echo display_usernamebyuserid($assign_to); ?></b></td>
                                                    <td>
                                                        <span style="background:#ffc107;color:#000;padding:4px 10px;border-radius:20px;font-weight:bold;">Milestone</span>
                                                    </td>
                                                    <td><b><?php echo number_format(array_sum($monthWiseMilestone), 2); ?></b></td>
                                                    <?php
                                                    for ($m = 4; $m <= 12; $m++) {
                                                        $monthName = date('M Y', strtotime($currentYears . '-' . $m . '-01'));
                                                    ?>
                                                        <td><?php echo number_format($monthWiseMilestone[$monthName], 2); ?></td>
                                                    <?php }
                                                    for ($m = 1; $m <= 3; $m++) {
                                                        $monthName = date('M Y', strtotime($nextYears . '-' . $m . '-01'));
                                                    ?>
                                                        <td><?php echo number_format($monthWiseMilestone[$monthName], 2); ?></td>
                                                    <?php } ?>
                                                </tr>

                                                <tr class="final-row">
                                                    <td>
                                                        <span style="background:#007bff;color:#fff;padding:4px 10px;border-radius:20px;font-weight:bold;">Final</span>
                                                    </td>
                                                    <td><b><?php echo number_format(array_sum($monthWiseFinal), 2); ?></b></td>
                                                    <?php
                                                    for ($m = 4; $m <= 12; $m++) {
                                                        $monthName = date('M Y', strtotime($currentYears . '-' . $m . '-01'));
                                                    ?>
                                                        <td><?php echo number_format($monthWiseFinal[$monthName], 2); ?></td>
                                                    <?php }
                                                    for ($m = 1; $m <= 3; $m++) {
                                                        $monthName = date('M Y', strtotime($nextYears . '-' . $m . '-01'));
                                                    ?>
                                                        <td><?php echo number_format($monthWiseFinal[$monthName], 2); ?></td>
                                                    <?php } ?>
                                                </tr>

                                                <tr class="final-payment-row">
                                                    <td>
                                                        <span style="background:#28a745;color:#fff;padding:4px 10px;border-radius:20px;font-weight:bold;">Full Payment Received</span>
                                                    </td>
                                                    <td><b><?php echo number_format(array_sum($monthWiseFullPayment), 2); ?></b></td>
                                                    <?php
                                                    for ($m = 4; $m <= 12; $m++) {
                                                        $monthName = date('M Y', strtotime($currentYears . '-' . $m . '-01'));
                                                    ?>
                                                        <td><?php echo number_format($monthWiseFullPayment[$monthName], 2); ?></td>
                                                    <?php }
                                                    for ($m = 1; $m <= 3; $m++) {
                                                        $monthName = date('M Y', strtotime($nextYears . '-' . $m . '-01'));
                                                    ?>
                                                        <td><?php echo number_format($monthWiseFullPayment[$monthName], 2); ?></td>
                                                    <?php } ?>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <?php include_once "footer.php"; ?>
    <script src="js/leadScript.js"></script>

    <script>
        $(document).ready(function() {
            $('.select2').select2();
        });
    </script>

    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            var table = $('#lead_info').DataTable({
                scrollX: true,
                scrollCollapse: true,
                paging: true,
                pageLength: 30,
                lengthMenu: [30, 50, 80, 100],
                ordering: true,
                searching: true,
                fixedHeader: true
            });
        });
    </script>
<?php
}
?>
