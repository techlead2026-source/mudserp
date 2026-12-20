<?php
include_once('chklogin.php');

if (!isset($_POST['ticket_id']) || $_POST['ticket_id'] == '') {
    die('Ticket ID is missing.');
}

$ticketId = mysql_real_escape_string($_POST['ticket_id'], $db);
$company = mysql_real_escape_string($_SESSION['company'], $db);
$companyId = (int) $_SESSION['company_id'];

$grandTotal = 0;

/*
|--------------------------------------------------------------------------
| Expenses list
|--------------------------------------------------------------------------
*/
$query1 = "
    SELECT
        sno,
        ticket_id,
        voucher,
        type,
        emp_name,
        `date`,
        total,
        pro_service,
        sel_acc_t
    FROM emp_expenses
    WHERE company = '".$company."'
      AND expenses_type != 'Fixed Assets'
      AND b_id = 0
      AND ticket_id = '".$ticketId."'
";

$result1 = mysql_query($query1, $db) or die(mysql_error($db));

echo '<h4>Expenses</h4>';
echo '<div style="overflow-x:auto;">';
echo '<table class="table table-bordered table-striped">';
echo '<thead>
        <tr>
            <th>Exp-id</th>
            <th>Bill/Voucher No.</th>
            <th>Expense Account Name</th>
            <th>Payee Name</th>
            <th>Date</th>
            <th>Net Payable</th>
            <th>Account To</th>
        </tr>
      </thead>';
echo '<tbody>';

$expenseCount = 0;

while ($row = mysql_fetch_assoc($result1)) {
    $expenseCount++;
    $grandTotal += (float) $row['total'];

    $expenseDate = '';
    if (!empty($row['date'])) {
        $expenseDate = date('d-m-Y', strtotime($row['date']));
    }

    echo '<tr>';
    echo '<td>'.htmlspecialchars($row['sno'], ENT_QUOTES).'</td>';
    echo '<td>'.htmlspecialchars($row['voucher'], ENT_QUOTES).'</td>';
    echo '<td>'.htmlspecialchars($row['type'], ENT_QUOTES).'</td>';
    echo '<td>'.htmlspecialchars($row['emp_name'], ENT_QUOTES).'</td>';
    echo '<td>'.htmlspecialchars($expenseDate, ENT_QUOTES).'</td>';
    echo '<td>'.number_format((float) $row['total'], 2).'</td>';
    echo '<td>'.htmlspecialchars($row['sel_acc_t'], ENT_QUOTES).'</td>';
    echo '</tr>';
}

if ($expenseCount == 0) {
    echo '<tr><td colspan="9">No expense records found.</td></tr>';
}

echo '</tbody></table>';
echo '</div>';

/*
|--------------------------------------------------------------------------
| Purchase details from purchase_pre
|--------------------------------------------------------------------------
*/
$query2 = "
    SELECT
        pp.sno,
        pp.ticket_id,
        pp.acc_n,
        pp.amt,
        pp.vendor,
        pp.maxid,
        pp.description,
        p.sno AS purchase_id
    FROM purchase_pre AS pp
    INNER JOIN purchase AS p
        ON p.maxid = pp.maxid
    WHERE pp.company_id = '".$companyId."'
      AND pp.ticket_id = '".$ticketId."'
";

$result2 = mysql_query($query2, $db) or die(mysql_error($db));

echo '<h4>Purchase Details</h4>';
echo '<div style="overflow-x:auto;">';
echo '<table class="table table-bordered table-striped">';
echo '<thead>
        <tr>
            <th>Purchase ID</th>
            <th>Vendor Name</th>
            <th>Account Name</th>
            <th>Amount</th>
            <th>Description</th>
        </tr>
      </thead>';
echo '<tbody>';

$purchaseCount = 0;

while ($row = mysql_fetch_assoc($result2)) {
    $purchaseCount++;
    $grandTotal += (float) $row['amt'];

    echo '<tr>';
    echo '<td>'.htmlspecialchars($row['purchase_id'], ENT_QUOTES).'</td>';
    echo '<td>'.htmlspecialchars($row['vendor'], ENT_QUOTES).'</td>';
    echo '<td>'.htmlspecialchars($row['acc_n'], ENT_QUOTES).'</td>';
    echo '<td>'.number_format((float) $row['amt'], 2).'</td>';
    echo '<td>'.htmlspecialchars($row['description'], ENT_QUOTES).'</td>';
    echo '</tr>';
}

if ($purchaseCount == 0) {
    echo '<tr><td colspan="5">No purchase records found.</td></tr>';
}

echo '</tbody></table>';
echo '</div>';

echo '<h4>Total Expense: '.number_format($grandTotal, 2).'</h4>';
?>