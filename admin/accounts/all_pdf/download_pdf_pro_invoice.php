<?php
require_once __DIR__ . '/../../config.php';
date_default_timezone_set('Asia/Calcutta');

function proformaPdfFail($status, $message)
{
    http_response_code($status);
    header('Content-Type: text/plain; charset=UTF-8');
    exit($message);
}

function proformaPdfText($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function proformaPdfMultiline($value)
{
    $text = preg_replace('/<br\s*\/?\s*>|<\/(?:p|div|li)>/i', "\n", (string) $value);
    $text = html_entity_decode(strip_tags($text), ENT_QUOTES, 'UTF-8');

    return nl2br(proformaPdfText(trim($text)));
}

function proformaPdfLocalImage($configuredPath, $fallback)
{
    $root = realpath(__DIR__ . '/../../..');
    if ($root === false) {
        return '';
    }

    $path = parse_url(trim((string) $configuredPath), PHP_URL_PATH);
    $candidates = array();
    if (is_string($path) && $path !== '') {
        if ($path[0] === '/') {
            $candidates[] = $root . $path;
        } else {
            $candidates[] = dirname(__DIR__) . '/' . $path;
            $candidates[] = dirname(dirname(__DIR__)) . '/' . $path;
            $candidates[] = $root . '/' . $path;
        }
    }
    if ($fallback !== '') {
        $candidates[] = $root . '/' . ltrim($fallback, '/');
    }

    foreach ($candidates as $candidate) {
        $resolved = realpath($candidate);
        if ($resolved !== false && strpos($resolved, $root . DIRECTORY_SEPARATOR) === 0
            && is_file($resolved) && is_readable($resolved)
            && preg_match('/\.(?:png|jpe?g|gif)$/i', $resolved)) {
            return $resolved;
        }
    }

    return '';
}

$encodedInvoice = isset($_GET['nid']) && is_string($_GET['nid']) ? $_GET['nid'] : '';
$encodedCompany = isset($_GET['company']) && is_string($_GET['company']) ? $_GET['company'] : '';
if ($encodedInvoice === '' || $encodedCompany === '' || strlen($encodedInvoice) > 344 || strlen($encodedCompany) > 1024) {
    proformaPdfFail(400, 'Invalid invoice link.');
}
$invoiceNo = base64_decode($encodedInvoice, true);
$company = base64_decode($encodedCompany, true);
if ($invoiceNo === false || $company === false || trim($invoiceNo) === '' || trim($company) === ''
    || preg_match('/[\x00-\x1F\x7F]/', $invoiceNo . $company)) {
    proformaPdfFail(400, 'Invalid invoice link.');
}

if (isset($conn) && $conn instanceof mysqli) {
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
    $fetch = 'mysqli_fetch_assoc';
} elseif (function_exists('mysql_query') && isset($db) && (is_resource($db) || $db instanceof mysqli)) {
    $quote = function ($value) use ($db) {
        return "'" . mysql_real_escape_string((string) $value, $db) . "'";
    };
    $query = function ($sql) use ($db) {
        $result = mysql_query($sql, $db);
        if ($result === false) {
            throw new RuntimeException(mysql_error($db));
        }
        return $result;
    };
    $fetch = 'mysql_fetch_assoc';
} else {
    proformaPdfFail(500, 'Invoice PDF is temporarily unavailable.');
}

try {
    $invoiceSql = $quote($invoiceNo);
    $companySql = $quote($company);
    $invoice = $fetch($query("
        SELECT * FROM proforma_invoice
        WHERE invoice_no = $invoiceSql AND company = $companySql
        ORDER BY sno DESC LIMIT 1
    "));
    if (!$invoice) {
        proformaPdfFail(404, 'Invoice not found.');
    }

    $saleId = (int) $invoice['sales_id'];
    $sale = $fetch($query("
        SELECT * FROM proforma_sales
        WHERE sno = $saleId AND company = $companySql
        LIMIT 1
    "));
    if (!$sale) {
        proformaPdfFail(404, 'Invoice not found.');
    }

    $admin = $fetch($query("
        SELECT sno, company_id, address, logo, stamp, bank_details, inv_cnt, inv_mail, add_loc
        FROM `user`
        WHERE level = 'admin' AND company = $companySql AND company_id > 0
        ORDER BY sno ASC LIMIT 1
    "));
    if (!$admin) {
        throw new RuntimeException('Invoice company settings could not be resolved.');
    }

    $companyId = (int) $admin['company_id'];
    $customerNameSql = $quote($invoice['invoice_to']);
    $customer = $fetch($query("
        SELECT address FROM customer
        WHERE name = $customerNameSql AND company_id = $companyId
        ORDER BY sno DESC LIMIT 1
    "));
    $companyInfo = $fetch($query("SELECT currency FROM company_info WHERE company_id = $companyId LIMIT 1"));
    $currency = $companyInfo && trim($companyInfo['currency']) !== ''
        ? html_entity_decode($companyInfo['currency'], ENT_QUOTES, 'UTF-8') : 'INR';

    $sellerName = $company;
    $sellerAddress = $admin['address'];
    $bankDetails = $admin['bank_details'];
    $logo = proformaPdfLocalImage($admin['logo'], 'admin/images/logo' . (int) $admin['sno'] . '.jpg');
    $stamp = !empty($admin['stamp'])
        ? proformaPdfLocalImage('', 'admin/images/stamp' . (int) $admin['sno'] . '.jpg') : '';

    $subCompanyId = (int) $invoice['sub_company'];
    if ($subCompanyId > 0) {
        $subCompany = $fetch($query("
            SELECT company_name, registered_office, bank_details, logo
            FROM company_invoice_master
            WHERE id = $subCompanyId AND company_id = $companyId LIMIT 1
        "));
        if ($subCompany) {
            if (trim((string) $subCompany['company_name']) !== '') {
                $sellerName = $subCompany['company_name'];
            }
            if (trim((string) $subCompany['registered_office']) !== '') {
                $sellerAddress = $subCompany['registered_office'];
            }
            $bankDetails = $subCompany['bank_details'];
            if (!empty($subCompany['logo'])) {
                $subLogo = proformaPdfLocalImage('/storage/sub_company_logo/' . basename($subCompany['logo']), '');
                if ($subLogo !== '') {
                    $logo = $subLogo;
                }
            }
        }
    }

    $sessionSql = $quote($sale['session_id']);
    $maxIdSql = $quote($sale['maxid']);
    $lineCustomerSql = $quote($sale['customer']);
    $lineResult = $query("
        SELECT * FROM proforma_pre
        WHERE company_id = $companyId AND session_id = $sessionSql
          AND maxid = $maxIdSql AND customer = $lineCustomerSql
    ");
    $lines = array();
    while ($line = $fetch($lineResult)) {
        $lines[] = $line;
    }
    if (!$lines) {
        throw new RuntimeException('The invoice has no matching saved line items.');
    }

    $rm = trim((string) $invoice['order_by']);
    if ($rm !== '') {
        $rmSql = $quote($rm);
        $assignee = $fetch($query("
            SELECT display_username FROM `user`
            WHERE userid = $rmSql AND company_id = $companyId
            ORDER BY sno DESC LIMIT 1
        "));
        if ($assignee && trim((string) $assignee['display_username']) !== '') {
            $rm = $assignee['display_username'];
        }
    }

    $taxTypes = $sale['gst_type'] === 'IGST' ? array('igst' => 'IGST')
        : ($sale['gst_type'] === 'UTGST' ? array('utgst' => 'UTGST') : array('cgst' => 'CGST', 'sgst' => 'SGST'));
    $taxTotals = array_fill_keys(array_keys($taxTypes), 0);
    $showQuantity = $invoice['invoice_type'] !== 'Service';
    $showDiscount = (float) $sale['inv_dis'] > 0;
    $dateText = function ($value) {
        $value = trim((string) $value);
        if ($value === '' || substr($value, 0, 10) === '0000-00-00') {
            return '';
        }
        $timestamp = strtotime($value);
        return $timestamp === false ? '' : date('d/m/Y', $timestamp);
    };
    $money = function ($value) {
        return number_format((float) $value, 2);
    };

    set_time_limit(60);
    require_once __DIR__ . '/../../mpdf/mpdf.php';
    $mpdf = new mPDF('utf-8', 'A4', '', '', 10, 10, 8, 12, 0, 5);
    $mpdf->SetDisplayMode('fullpage');
    $mpdf->SetTitle('Proforma Invoice ' . $invoice['invoice_no']);
    $mpdf->SetFooter('{PAGENO}');

    ob_start();
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<style>
body { font-family: sans-serif; font-size: 9pt; color: #222; }
h1 { font-size: 15pt; text-align: center; text-transform: uppercase; margin: 9px 0 12px; }
table { width: 100%; border-collapse: collapse; }
.meta td, .items th, .items td, .summary td { border: 1px solid #d2d2d2; padding: 5px; vertical-align: top; }
.items th { background: #f3f3f3; text-align: center; }
.right { text-align: right; }
.center { text-align: center; }
.muted { color: #555; }
</style>
</head>
<body>
<?php if ($logo !== '') { ?>
    <img src="<?php echo proformaPdfText($logo); ?>" style="max-width:42mm; max-height:20mm;">
<?php } ?>
<h1>Proforma Invoice</h1>
<table class="meta">
    <tr>
        <td width="54%">
            <?php if ($admin['add_loc'] !== 'bottom') { ?>
                <strong>M/S <?php echo proformaPdfText($sellerName); ?></strong><br>
                <?php echo proformaPdfMultiline($sellerAddress); ?>
            <?php } ?>
        </td>
        <td>
            <strong>Proforma Invoice No.</strong> <?php echo proformaPdfText($invoice['invoice_no']); ?><br>
            <strong>Invoice Date</strong> <?php echo $dateText($invoice['s_date']); ?><br>
            <?php if ($dateText($invoice['due_date']) !== '') { ?>
                <strong>Due Date</strong> <?php echo $dateText($invoice['due_date']); ?><br>
            <?php } ?>
            <?php if (trim((string) $invoice['purchase_no']) !== '') { ?>
                <strong>Purchase Order</strong> <?php echo proformaPdfText($invoice['purchase_no']); ?><br>
            <?php } ?>
            <?php if ($rm !== '') { ?>
                <strong>Ordered By</strong> <?php echo proformaPdfText($rm); ?>
            <?php } ?>
        </td>
    </tr>
    <tr>
        <td colspan="2">
            <strong>Invoice To</strong><br>
            M/S <?php echo proformaPdfText($invoice['invoice_to']); ?><br>
            <?php echo $customer ? proformaPdfMultiline($customer['address']) : ''; ?>
        </td>
    </tr>
</table>
<br>
<table class="items">
    <thead>
        <tr>
            <th>No.</th>
            <th>Particulars</th>
            <th>Description / Ticket</th>
            <th>Milestone Stage</th>
            <th>HSN/SAC</th>
            <?php if ($showQuantity) { ?><th>Qty.</th><th>UOM</th><th>Rate</th><?php } ?>
            <th>Amount (<?php echo proformaPdfText($currency); ?>)</th>
            <?php if ($showDiscount) { ?><th>Discount</th><?php } ?>
            <?php foreach ($taxTypes as $taxLabel) { ?><th><?php echo $taxLabel; ?><br>Rate / Amt.</th><?php } ?>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($lines as $index => $line) {
        $lineTax = 0;
    ?>
        <tr>
            <td class="center"><?php echo $index + 1; ?></td>
            <td><?php echo proformaPdfText($line['service']); ?></td>
            <td>
                <?php echo proformaPdfMultiline($line['description']); ?>
                <?php if (!empty($line['ticket_id'])) { ?><br><span class="muted">Ticket ID: <?php echo proformaPdfText($line['ticket_id']); ?></span><?php } ?>
            </td>
            <td><?php echo proformaPdfText($line['milestone_stage']); ?></td>
            <td><?php echo proformaPdfText($line['hsn']); ?></td>
            <?php if ($showQuantity) { ?>
                <td class="right"><?php echo proformaPdfText($line['unit']); ?></td>
                <td><?php echo proformaPdfText($line['uom']); ?></td>
                <td class="right"><?php echo $money($line['rate']); ?></td>
            <?php } ?>
            <td class="right"><?php echo $money($line['amt']); ?></td>
            <?php if ($showDiscount) { ?><td class="right"><?php echo $money($line['dis_amt']); ?></td><?php } ?>
            <?php foreach ($taxTypes as $taxKey => $taxLabel) {
                $taxAmount = (float) $line[$taxKey . '_amt'];
                $taxTotals[$taxKey] += $taxAmount;
                $lineTax += $taxAmount;
            ?>
                <td class="right"><?php echo proformaPdfText($line[$taxKey]); ?>%<br><?php echo $money($taxAmount); ?></td>
            <?php } ?>
            <td class="right"><?php echo $money((float) $line['amt'] + $lineTax - (float) $line['dis_amt']); ?></td>
        </tr>
    <?php } ?>
    </tbody>
</table>
<br>
<table class="summary">
    <tr>
        <td width="54%">
            <?php if ($bankDetails !== '') { ?>
                <strong>Bank Details</strong><br>
                <?php echo proformaPdfMultiline($bankDetails); ?>
            <?php } ?>
        </td>
        <td>
            <strong>Tax Summary</strong><br>
            Total Taxable Amount: <?php echo $money((float) $invoice['amt'] - (float) $sale['inv_dis']); ?><br>
            <?php foreach ($taxTypes as $taxKey => $taxLabel) { ?>
                <?php echo $taxLabel; ?> Amount: <?php echo $money($taxTotals[$taxKey]); ?><br>
            <?php } ?>
            <strong>Total Amount After Tax: <?php echo proformaPdfText($currency); ?> <?php echo $money($invoice['total']); ?></strong>
        </td>
    </tr>
    <?php if (!empty($invoice['inwords']) || !empty($invoice['mode'])) { ?>
        <tr>
            <td colspan="2">
                <?php if (!empty($invoice['inwords'])) { ?><strong>Amount in Words:</strong> <?php echo proformaPdfText($invoice['inwords']); ?><br><?php } ?>
                <?php if (!empty($invoice['mode'])) { ?><strong>Payment Mode:</strong> <?php echo proformaPdfText($invoice['mode']); ?><?php } ?>
            </td>
        </tr>
    <?php } ?>
    <?php if (!empty($invoice['inv_note']) || $stamp !== '') { ?>
        <tr>
            <td>
                <?php if (!empty($invoice['inv_note'])) { ?>
                    <strong>Terms and Conditions</strong><br>
                    <?php echo proformaPdfMultiline($invoice['inv_note']); ?>
                <?php } ?>
            </td>
            <td class="right">
                <?php if ($stamp !== '') { ?><img src="<?php echo proformaPdfText($stamp); ?>" style="max-width:40mm;"><?php } ?>
            </td>
        </tr>
    <?php } ?>
</table>
<p class="center muted">
    <?php if ($admin['add_loc'] === 'bottom') { ?>
        M/S <?php echo proformaPdfText($sellerName); ?><br>
        <?php echo proformaPdfMultiline($sellerAddress); ?><br>
    <?php } ?>
    <?php if (!empty($admin['inv_cnt'])) { ?>Ph- <?php echo proformaPdfText($admin['inv_cnt']); ?> &nbsp;<?php } ?>
    <?php if (!empty($admin['inv_mail'])) { ?>Email- <?php echo proformaPdfText($admin['inv_mail']); ?><br><?php } ?>
    This is a computer-generated Proforma Invoice.
</p>
</body>
</html>
<?php
    $html = ob_get_clean();
    $mpdf->WriteHTML($html);
    $filename = 'Proforma-Invoice-' . preg_replace('/[^A-Za-z0-9._-]+/', '-', $invoice['invoice_no']) . '.pdf';
    $mpdf->Output($filename, 'D');
} catch (Exception $error) {
    error_log('Proforma PDF generation failed: ' . $error->getMessage());
    proformaPdfFail(500, 'Invoice PDF is temporarily unavailable.');
}
exit;
