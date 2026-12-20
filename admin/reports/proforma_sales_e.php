<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once 'chklogin.php';
if ($val != 1 || empty($_SESSION['company_id']) || empty($_SESSION['company'])) {
    exit;
}

function piHtml($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function piQuote($value) {
    global $conn;
    return "'" . mysqli_real_escape_string($conn, (string)$value) . "'";
}

function piQuery($sql) {
    global $conn;
    $result = mysqli_query($conn, $sql);
    if (!$result) {
        throw new RuntimeException(mysqli_error($conn));
    }
    return $result;
}

function piRows($sql) {
    $result = piQuery($sql);
    $rows = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[$row['sno']] = $row;
    }
    return $rows;
}

function piUpdate($table, $values, $where) {
    $set = array();
    foreach ($values as $column => $value) {
        $set[] = "`$column` = " . piQuote($value);
    }
    piQuery("UPDATE $table SET " . implode(', ', $set) . " WHERE $where");
}

function piCheck($ok, $message) {
    if (!$ok) {
        throw new InvalidArgumentException($message);
    }
}

function piField($data, $key) {
    piCheck(isset($data[$key]) && is_string($data[$key]), 'Incomplete form. Reload and retry.');
    return $data[$key];
}

function piWords($n) {
    $small = explode(' ', 'Zero One Two Three Four Five Six Seven Eight Nine Ten Eleven Twelve Thirteen Fourteen Fifteen Sixteen Seventeen Eighteen Nineteen');
    $tens = explode(' ', 'Zero Ten Twenty Thirty Forty Fifty Sixty Seventy Eighty Ninety');
    if ($n < 20) return $small[$n];
    foreach (array(10000000=>'Crore', 100000=>'Lakh', 1000=>'Thousand', 100=>'Hundred', 10=>'') as $base=>$label) {
        if ($n >= $base) {
            $count = (int)floor($n / $base);
            $prefix = $base == 10 ? $tens[$count] : piWords($count) . ' ' . $label;
            return $prefix . ($n % $base ? ' ' . piWords($n % $base) : '');
        }
    }
}

function piMoney($paise) {
    return number_format($paise / 100, 2, '.', '');
}

// All monetary aggregates use integer paise. Preview and save share this calculation.
function piCalculate($items, $gst, $before) {
    $amount = $tax = $discount = 0;
    $lines = array();
    foreach ($items as $key => $item) {
        foreach (array('rate','unit','tax','dis_prsnt') as $field) {
            $value = piField($item, $field);
            piCheck(is_numeric($value) && $value >= 0 && is_finite((float)$value), 'Enter valid non-negative rates, units and percentages.');
        }
        piCheck($item['tax'] <= 100 && $item['dis_prsnt'] <= 100, 'Percentages must be between 0 and 100.');
        $base = round($item['rate'] * $item['unit'] * 100);
        if ($before) {
            $off = round($base * $item['dis_prsnt'] / 100);
            $gstAmount = round(($base - $off) * $item['tax'] / 100);
        } else {
            $gstAmount = round($base * $item['tax'] / 100);
            $off = round(($base + $gstAmount) * $item['dis_prsnt'] / 100);
        }
        $amount += $base;
        $tax += $gstAmount;
        $discount += $off;
        piCheck($amount + $tax < 9007199254740991, 'Amount exceeds the supported range.');
        $line = array('amt'=>piMoney($base), 'dis_amt'=>piMoney($off));
        if ($gst === 'IGST' || $gst === 'UTGST') {
            $column = strtolower($gst);
            $line[$column] = $item['tax'];
            $line[$column . '_amt'] = piMoney($gstAmount);
        } else {
            $line['cgst'] = $line['sgst'] = $item['tax'] / 2;
            $line['cgst_amt'] = piMoney(floor($gstAmount / 2));
            $line['sgst_amt'] = piMoney(ceil($gstAmount / 2));
        }
        $lines[$key] = array('values'=>$line, 'gst'=>piMoney($gstAmount), 'total'=>piMoney($base + $gstAmount - $off));
    }
    $total = $amount + $tax - $discount;
    $words = 'Rupees ' . piWords((int)floor($total / 100));
    if ($total % 100) $words .= ' and ' . piWords($total % 100) . ' Paise';
    return array('lines'=>$lines, 'amt'=>piMoney($amount), 'samt'=>piMoney($tax),
        'inv_dis'=>piMoney($discount), 'total'=>piMoney($total), 'inwords'=>$words . ' Only');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$company = piQuote($_SESSION['company']);
$cid = (int)$_SESSION['company_id'];
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
$preview = $post && isset($_POST['preview']);
$lock = $post && !$preview ? ' FOR UPDATE' : '';
$before = isset($before_dis_gst) && $before_dis_gst === 'Yes';
if (empty($_SESSION['pi_edit_token'])) {
    $_SESSION['pi_edit_token'] = bin2hex(openssl_random_pseudo_bytes(32));
}
$token = $_SESSION['pi_edit_token'];
if ($preview) header('Content-Type: application/json');
try {
    if ($post) piCheck(piField($_POST, 'token') === $token, 'Session expired. Reload the page.');
    if ($lock) piQuery('START TRANSACTION');
    $saleWhere = "sno=$id AND company=$company";
    $sale = mysqli_fetch_assoc(piQuery("SELECT * FROM proforma_sales WHERE $saleWhere $lock"));
    piCheck($sale, 'Proforma sale not found.');
    $oldName = piQuote($sale['customer']);
    $oldNo = piQuote($sale['invoice']);
    $headers = piRows("SELECT * FROM proforma_invoice WHERE company=$company AND
        (sales_id=$id OR ((sales_id IS NULL OR sales_id=0) AND invoice_no=$oldNo AND invoice_to=$oldName))
        ORDER BY sno $lock");
    piCheck(php8_count($headers) === 1, 'Could not identify a unique proforma invoice.');
    $header = reset($headers);
    $group = "company_id=$cid AND session_id=" . piQuote($sale['session_id']) . " AND maxid=" . piQuote($sale['maxid']);
    $items = piRows("SELECT * FROM proforma_pre WHERE $group AND customer=$oldName ORDER BY sno $lock");
    piCheck($items, 'No existing items found for this invoice.');
    $gst = $sale['gst_type'];
    // Legacy invoices may predate the company discount setting.
    if (!isset($before_dis_gst)) {
        foreach ($items as $stored) {
            $base = (float)$stored['amt'];
            $percent = (float)$stored['dis_prsnt'];
            if ($base <= 0 || $percent <= 0) continue;
            $storedTax = $gst === 'IGST' || $gst === 'UTGST'
                ? (float)$stored[strtolower($gst).'_amt']
                : (float)$stored['cgst_amt'] + (float)$stored['sgst_amt'];
            if ($storedTax <= 0) continue;
            $discount = (float)$stored['dis_amt'];
            $before = abs($discount - $base * $percent / 100) < abs($discount - ($base + $storedTax) * $percent / 100);
            break;
        }
    }
    $subs = piRows("SELECT id AS sno, short_company, gst_percent FROM company_invoice_master
        WHERE company_id=$cid AND TRIM(short_company)<>'' ORDER BY short_company, id");
    $first = mysqli_fetch_assoc(piQuery("SELECT invoice_no FROM invoice
        WHERE company=$company AND TRIM(invoice_no)<>''
          AND (child_invoice_to=$oldName
               OR ((child_invoice_to IS NULL OR TRIM(child_invoice_to)='') AND invoice_to=$oldName))
        ORDER BY (s_date IS NULL OR s_date<'1000-01-01'), s_date, sno LIMIT 1"));
    $firstNo = $first ? trim($first['invoice_no']) : '';
    $prefix = strtoupper(trim(explode('/', $firstNo, 2)[0]));
    $matches = array();
    foreach ($subs as $subId=>$entry) {
        if (strtoupper(trim($entry['short_company'])) === $prefix) $matches[] = $subId;
    }
    $matched = php8_count($matches) === 1;
    $sub = $matched ? $matches[0] : (int)$header['sub_company'];
    if (!isset($subs[$sub])) $sub = '';
    $version = hash('sha256', serialize(array($sale, $header, $items, $before, $subs, $firstNo)));
    if ($post) {
        piCheck(piField($_POST,'version') === $version, 'Invoice or GST settings changed. Reload before editing.');
        piCheck(isset($_POST['items']) && is_array($_POST['items']) && array_keys($_POST['items']) === array_keys($items), 'The existing item list must remain complete.');
        $sub = piField($_POST,'sub_company');
    }
    $validRate = isset($subs[$sub]) && is_numeric($subs[$sub]['gst_percent'])
        && $subs[$sub]['gst_percent'] >= 0 && $subs[$sub]['gst_percent'] <= 100;
    $rateMessage = 'Select a sub company with a valid GST percentage.';
    if ($post) piCheck($validRate, $rateMessage);
    $gstRate = $validRate ? (string)$subs[$sub]['gst_percent'] : '';
    $edits = array();
    foreach ($items as $key=>$stored) {
        $edit = $stored;
        foreach (array('unit','rate','dis_prsnt') as $field) {
            $edit[$field] = is_numeric($stored[$field]) ? (string)$stored[$field] : '0';
        }
        if ($post) {
            foreach (array('description','ticket_id','milestone_stage','dis_prsnt') as $field) {
                $edit[$field] = piField($_POST['items'][$key],$field);
            }
        }
        $edit['tax'] = $gstRate;
        $edits[$key] = $edit;
    }
    $calc = $validRate ? piCalculate($edits, $gst, $before) : null;
    if ($preview) {
        echo json_encode($calc + array('gstRate'=>$gstRate));
        exit;
    }
    $customer = $oldName;
    $tickets = array(''=>'Select Ticket');
    $result = piQuery("SELECT DISTINCT t.tkt_id,t.sub_ticket,t.name_of_script FROM customer c
        JOIN stage_master_status m ON m.cust_email=c.email AND m.company_id=$cid
        JOIN support_tktdetails t ON t.tkt_id=m.cust_id AND t.company_id=m.company_id
        WHERE c.company=$company AND c.name=$customer");
    while ($t = mysqli_fetch_assoc($result)) {
        $ticket = empty($t['sub_ticket']) ? $t['tkt_id'] : ($t['sub_ticket'] === ' A' ? $t['tkt_id'].' A' : $t['sub_ticket']);
        $tickets[$ticket] = $ticket . ' (' . $t['name_of_script'] . ')';
    }
    if ($post) {
        $headerId = (int)$header['sno'];
        $due = piField($_POST,'due_date');
        piCheck(preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D',$due,$parts) && checkdate($parts[2],$parts[3],$parts[1]), 'Enter a valid due date.');
        foreach ($items as $key=>$old) {
            $edit = $edits[$key];
            $values = $calc['lines'][$key]['values'];
            foreach (array('description','dis_prsnt','ticket_id','milestone_stage') as $field) {
                $values[$field] = piField($edit,$field);
            }
            $ticket = $values['ticket_id'];
            piCheck(isset($tickets[$ticket]) || $ticket === (string)$old['ticket_id'], 'Select a ticket for this customer or clear the ticket.');
            piUpdate('proforma_pre',$values,"sno=".(int)$key." AND $group AND customer=$oldName");
        }
        $summary = array('due_date'=>$due,'remark'=>piField($_POST,'remark'),'samt'=>$calc['samt'],
            'amt'=>$calc['amt'],'inv_dis'=>$calc['inv_dis'],'total'=>$calc['total'],'od'=>$calc['total'],'status'=>'Pending');
        $one = reset($edits);
        foreach (array('description','percent','inv_dis_pr') as $field) {
            $source = $field === 'percent' ? 'tax' : ($field === 'inv_dis_pr' ? 'dis_prsnt' : $field);
            $summary[$field] = php8_count($items) === 1 ? $one[$source] : 'Multiple';
        }
        piUpdate('proforma_sales',$summary,$saleWhere);
        piUpdate('proforma_invoice',array('due_date'=>$due,'sub_company'=>$sub,'amt'=>$calc['amt'],'samt'=>$calc['samt'],
            'total'=>$calc['total'],'inwords'=>$calc['inwords'],
            'purchase_no'=>piField($_POST,'purchase_no'),'e_cc'=>piField($_POST,'e_cc')),
            "sno=$headerId AND company=$company");
        piQuery('COMMIT');
        visited($_SERVER['REMOTE_ADDR'], 'Edited proforma invoice '.$id, $_SERVER['REQUEST_URI'], isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '');
        echo '<script>alert("Invoice updated successfully");window.location.replace(window.location.pathname + window.location.search);</script>';
        exit;
    }
} catch (Exception $error) {
    if ($lock) mysqli_rollback($conn);
    error_log($error->getMessage());
    $message = $error instanceof InvalidArgumentException ? $error->getMessage() : 'Unable to process invoice. Check the database log.';
    if ($preview) echo json_encode(array('error'=>$message));
    else echo piHtml($message) . ' <button onclick="history.back()">Back</button>';
    exit;
}

function piOptions($options, $current) {
    if (!isset($options[$current])) $options[$current] = $current;
    foreach ($options as $key=>$label) {
        $selected = (string)$key === (string)$current ? ' selected' : '';
        echo '<option value="'.piHtml($key).'"'.$selected.'>'.piHtml($label).'</option>';
    }
}
$stages = array(''=>'Select Milestone','fresh'=>'Fresh');
foreach (array('ISR Forms','RTA Confirmation','SRN Filing','SRN Approved','Within 30 Days','Within 60 Days',
    'Within 90 Days','Within 120 Days','Within 150 Days','Within 180 Days','Final Payment','Legal Heir','Stamp Paper','Gazette','Sucession') as $stage) {
    $stages[$stage] = $stage;
}
$subOptions = array(''=>'Select Sub Company');
foreach ($subs as $entry) $subOptions[$entry['sno']] = $entry['short_company'];
$initial = $calc;
visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Edit Invoice', $_SERVER['REQUEST_URI'], isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '');
?>
<!DOCTYPE html>
<?php
include_once 'head.php';
include_once 'header.php';
include_once 'sidebar.php';
?>
<style>
#piEdit label {display:block;font-weight:600;margin-bottom:14px}
#piEdit .form-control {font-weight:400;margin-top:4px}
#piEdit fieldset {border:1px solid #ddd;padding:15px;margin-bottom:16px}
#piEdit legend {width:auto;font-size:16px;margin:0;padding:0 8px;border:0}
#piEdit .summary {background:#f4f7fa;padding:14px 0;margin-bottom:15px}
#piEdit output {font-weight:600;color:#234566}
</style>
<div class="content-wrapper">
<section class="content-bar"><ol class="breadcrumb">
<li><a href="../index.php">Dashboard</a></li>
<?php if ($_SESSION['product_type']==='ERP') { ?>
<li><a href="index.php">Accounting &amp; Finance</a></li>
<li><a href="auto_proforma_sales.php">Manage Proforma Invoices</a></li>
<?php } ?>
<li class="active">Edit Proforma Invoice</li>
</ol></section>
<section class="content-header"><h1>Edit Proforma Invoice</h1></section>
<section class="content">
<div class="box box-warning"><div class="box-body">
<form method="post" id="piEdit">
<input type="hidden" name="token" value="<?=piHtml($token)?>">
<input type="hidden" name="version" value="<?=$version?>">
<div class="row">
<label class="col-sm-3">Customer Name
<input class="form-control" readonly value="<?=piHtml($sale['customer'])?>"></label>
<label class="col-sm-3">Sub Company
<select class="form-control" name="sub_company" required><?php piOptions($subOptions,$sub); ?></select></label>
<?php foreach (array('invoice'=>'Invoice No.', 'p_date'=>'Invoice Date','due_date'=>'Due Date','order_by'=>'Order By','purchase_no'=>'Purchase No.','e_cc'=>'Email CC') as $key=>$label) {
    $dateField = $key==='p_date' || $key==='due_date';
    $value = isset($sale[$key]) && ($dateField || $key==='invoice') ? $sale[$key] : $header[$key];
?>
<label class="col-sm-3"><?=$label?>
<input class="form-control" type="<?=$dateField?'date':'text'?>" name="<?=$key?>" value="<?=piHtml($dateField ? substr($value,0,10) : $value)?>" <?=in_array($key,array('invoice','order_by','p_date'))?'readonly':($dateField?'required':'')?>></label>
<?php } ?>
</div>
<p class="text-muted">First TI: <?=piHtml($firstNo !== '' ? $firstNo : '—')?><?php if ($firstNo === '') { ?> · No tax invoice found. Check the sub company.<?php } elseif (!$matched) { ?> · Prefix could not be matched uniquely. Check the sub company.<?php } ?></p>
<?php $index=0; foreach ($items as $key=>$item) {
    $prefix = 'items['.(int)$key.']';
    $line = $validRate ? $initial['lines'][$key] : null;
?>
<fieldset data-line="<?=(int)$key?>">
<legend>Item <?=++$index?></legend>
<div class="row">
<?php foreach (array('category'=>'Category','service'=>'Product / Service','hsn'=>'HSN / SAC','uom'=>'UOM') as $field=>$label) {
?>
<label class="col-sm-3"><?=$label?><input class="form-control" readonly value="<?=piHtml($item[$field])?>"></label>
<?php } ?>
</div>
<div class="row">
<label class="col-sm-6">Description<textarea class="form-control" rows="2" name="<?=$prefix?>[description]"><?=piHtml($item['description'])?></textarea></label>
<label class="col-sm-3">Ticket<select class="form-control ticket" name="<?=$prefix?>[ticket_id]"><?php piOptions($tickets,(string)$item['ticket_id']); ?></select></label>
<label class="col-sm-3">Milestone<select class="form-control" name="<?=$prefix?>[milestone_stage]"><?php piOptions($stages,(string)$item['milestone_stage']); ?></select></label>
</div>
<div class="row">
<?php foreach (array('rate'=>'Rate (₹)','unit'=>'Units','tax'=>($gst==='IGST'||$gst==='UTGST'?$gst:'CGST + SGST').' %','dis_prsnt'=>'Discount %') as $field=>$label) { ?>
<label class="col-sm-3"><?=piHtml($label)?><input type="number" step="any" min="0" <?=$field==='tax'||$field==='dis_prsnt'?'max="100"':''?> required class="form-control" name="<?=$prefix?>[<?=$field?>]" value="<?=piHtml($edits[$key][$field])?>" <?=$field==='dis_prsnt'?'':'readonly'?>></label>
<?php } ?>
</div>
<div class="row">
<?php foreach (array('amt'=>'Price','dis_amt'=>'Discount','gst'=>'GST','total'=>'Line Total') as $field=>$label) { ?>
<div class="col-sm-3"><?=$label?> (₹)<output data-field="<?=$field?>"><?=$line ? (isset($line[$field])?$line[$field]:$line['values'][$field]) : '—'?></output></div>
<?php } ?>
</div>
</fieldset>
<?php } ?>
<div class="summary">
<div class="row" style="margin:0">
<?php foreach (array('amt'=>'Price','inv_dis'=>'Discount Amount','samt'=>'GST','total'=>'Total Price') as $field=>$label) { ?>
<div class="col-sm-3"><?=$label?> (₹)<output id="<?=$field?>"><?=$initial?$initial[$field]:'—'?></output></div>
<?php } ?>
<div class="col-sm-12"><output id="inwords"><?=$initial?$initial['inwords']:'—'?></output></div>
</div></div>
<label>Remarks<textarea class="form-control" name="remark"><?=piHtml($sale['remark'])?></textarea></label>
<p id="piMessage" class="text-danger" role="alert"><?=$validRate?'':piHtml($rateMessage)?></p>
<div class="text-right">
<button type="reset" class="btn btn-default">Reset</button>
<button type="submit" <?=$validRate?'':'disabled'?> class="btn btn-primary">Save Changes</button>
</div>
</form></div></div></section></div>
<?php include_once 'footer.php'; ?>
<script>
(function () {
    const form = document.getElementById('piEdit');
    const message = document.getElementById('piMessage');
    const save = form.querySelector('[type=submit]');
    let timer, revision = 0;
    function schedule() {
        const request = ++revision;
        clearTimeout(timer);
        save.disabled = true;
        message.textContent = 'Updating…';
        form.querySelectorAll('output').forEach(output => output.textContent = '—');
        form.querySelectorAll('input[name$="[tax]"]').forEach(input => input.value = '');
        timer = setTimeout(async function () {
            try {
                const data = new FormData(form);
                data.set('preview','1');

                const response = await fetch(location.href, {method:'POST', body:data});
                const result = await response.json();
                if (request !== revision) return;
                if (result.error) throw new Error(result.error);
                form.querySelectorAll('input[name$="[tax]"]').forEach(input => input.value = result.gstRate);
                form.querySelectorAll('[data-line]').forEach(row => {
                    const line = result.lines[row.dataset.line];
                    row.querySelectorAll('output').forEach(output => {
                        const field = output.dataset.field;
                        output.textContent = line[field] || line.values[field];
                    });
                });
                ['amt','inv_dis','samt','total','inwords'].forEach(field => {
                    document.getElementById(field).textContent = result[field];
                });
                message.textContent = '';
                save.disabled = false;
            } catch (error) {
                if (request === revision) message.textContent = error.message;
            }
        },180);
    }
    form.addEventListener('input', event => {
        if (event.target.type === 'number') schedule();
    });
    form.elements.sub_company.addEventListener('change', schedule);
    form.addEventListener('reset', () => setTimeout(schedule, 0));
    form.addEventListener('submit', event => {
        if (save.disabled) event.preventDefault();
        else save.disabled = true;
    });
})();
</script>
