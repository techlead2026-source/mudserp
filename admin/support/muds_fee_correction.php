<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
require_once __DIR__ . '/chklogin.php';
define('MUDS_FEE_CORRECTION_VIEW', true);
require_once __DIR__ . '/ajax_muds_fee_correction.php';

try {
    $companyId = mudsFeeCorrectionAuthorize($conn, $val, false);

    if (empty($_SESSION['muds_fee_correction_token'])) {
        if (function_exists('random_bytes')) {
            $tokenBytes = random_bytes(32);
        } else {
            $strong = false;
            $tokenBytes = openssl_random_pseudo_bytes(32, $strong);
            if ($tokenBytes === false || !$strong) {
                throw new RuntimeException('Unable to generate a form token.');
            }
        }
        $_SESSION['muds_fee_correction_token'] = bin2hex($tokenBytes);
    }

    $search = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
    $customerId = isset($_GET['customer_id']) && is_string($_GET['customer_id'])
        ? filter_var($_GET['customer_id'], FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)))
        : false;
    $selectedCustomerName = '';
    if ($customerId !== false) {
        $selectedCustomer = mudsFeeCorrectionQuery($conn, "
            SELECT name FROM customer WHERE company_id = ? AND sno = ? LIMIT 1
        ", 'ii', array($companyId, $customerId));
        $selectedCustomerName = $selectedCustomer
            ? $selectedCustomer[0]['name'] . ' (#' . $customerId . ')'
            : 'Customer #' . $customerId;
    }
    $feeFilter = isset($_GET['muds_fee']) && is_string($_GET['muds_fee'])
        && strpos($_GET['muds_fee'], 'value:') === 0 ? $_GET['muds_fee'] : '';
    $showAll = isset($_GET['view']) && $_GET['view'] === 'all';
    $before = isset($_GET['before']) && is_string($_GET['before'])
        ? filter_var($_GET['before'], FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)))
        : false;
    $where = array('c.company_id = ?');
    $types = 'i';
    $values = array($companyId);
    if (!$showAll) {
        $where[] = "(
            COALESCE(a.muds_fee_option, '') NOT IN ('1', '2')
            OR (a.muds_fee_option = '2' AND COALESCE(a.percentage, '') NOT REGEXP '^[0-9]+([.][0-9]+)?$')
            OR (a.muds_fee_option = '1' AND COALESCE(a.percentage, '') <> ''
                AND a.percentage NOT REGEXP '^[0-9]+([.][0-9]+)?$')
        )";
    }
    if ($search !== '') {
        if (ctype_digit($search)) {
            $where[] = 'a.sno = ?';
            $types .= 's';
            $values[] = $search;
        } else {
            $where[] = '(c.name LIKE ? OR a.name_of_script LIKE ?)';
            $types .= 'ss';
            $values[] = '%' . $search . '%';
            $values[] = '%' . $search . '%';
        }
    }

    if ($customerId !== false) {
        $where[] = 'c.sno = ?';
        $types .= 'i';
        $values[] = $customerId;
    }
    if ($feeFilter !== '') {
        $where[] = "CAST(COALESCE(a.muds_fee_option, '') AS BINARY) = CAST(? AS BINARY)";
        $types .= 's';
        $values[] = substr($feeFilter, strlen('value:'));
    }

    $feeOptions = mudsFeeCorrectionQuery($conn, "
        SELECT DISTINCT CAST(COALESCE(a.muds_fee_option, '') AS BINARY) AS stored_fee
        FROM agreement_variable AS a
        INNER JOIN customer AS c ON c.sno = a.cust_id
        WHERE c.company_id = ?
        ORDER BY stored_fee
    ", 'i', array($companyId));

    // The total covers all matching agreements, regardless of the current page cursor.
    $countRows = mudsFeeCorrectionQuery($conn, "
        SELECT COUNT(*) AS total
        FROM agreement_variable AS a
        INNER JOIN customer AS c ON c.sno = a.cust_id
        WHERE " . implode(' AND ', $where) . "
    ", $types, $values);
    $matchingTotal = (int) $countRows[0]['total'];

    if ($before !== false) {
        $where[] = 'a.sno < ?';
        $types .= 'i';
        $values[] = $before;
    }

    $agreements = mudsFeeCorrectionQuery($conn, "
        SELECT a.sno, c.name AS customer_name, a.name_of_script, a.muds_fee_option, a.percentage
        FROM agreement_variable AS a
        INNER JOIN customer AS c ON c.sno = a.cust_id
        WHERE " . implode(' AND ', $where) . "
        ORDER BY a.sno DESC
        LIMIT 51
    ", $types, $values);
    $hasNext = php8_count($agreements) > 50;
    if ($hasNext) {
        array_pop($agreements);
    }
} catch (Exception $error) {
    error_log('Muds fee correction: ' . $error->getMessage());
    mudsFeeCorrectionResponse(false, 500, 'The agreement data could not be processed.');
}

$pageUrl = function ($beforeId = null) use ($search, $showAll, $customerId, $feeFilter) {
    $params = array(
        'q' => $search,
        'view' => $showAll ? 'all' : 'correction',
        'customer_id' => $customerId === false ? '' : $customerId,
        'muds_fee' => $feeFilter
    );
    if ($beforeId !== null) {
        $params['before'] = (int) $beforeId;
    }
    return mudsFeeCorrectionHtml('?' . http_build_query($params));
};
?>
<!DOCTYPE html>
<?php
include_once 'head.php';
include_once 'header.php';
include_once 'sidebar.php';
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<div class="">
    <section class="content-header"><h1>Muds Fee Correction</h1></section>
    <section class="content">
        <div class="box box-primary">
            <div class="box-body">
                <form method="get" class="form-inline" style="margin-bottom: 15px;">
                    <label for="fee-search" class="sr-only">Search agreements</label>
                    <input id="fee-search" name="q" class="form-control" type="search"
                           placeholder="Agreement ID, customer or script" value="<?php echo mudsFeeCorrectionHtml($search); ?>">
                    <label for="fee-customer" class="sr-only">Customer</label>
                    <select id="fee-customer" name="customer_id" class="form-control" style="width: 240px;">
                        <option value=""></option>
                        <?php if ($customerId !== false) { ?>
                            <option value="<?php echo $customerId; ?>" selected><?php echo mudsFeeCorrectionHtml($selectedCustomerName); ?></option>
                        <?php } ?>
                    </select>
                    <label for="fee-filter" class="sr-only">Muds Fee</label>
                    <select id="fee-filter" name="muds_fee" class="form-control">
                        <option value="">All Muds Fee values</option>
                        <?php foreach ($feeOptions as $option) {
                            $storedFee = (string) $option['stored_fee'];
                            $optionValue = 'value:' . $storedFee;
                            $optionLabel = $storedFee;
                            if ($storedFee === '1') {
                                $optionLabel = '1 - Fixed';
                            } elseif ($storedFee === '2') {
                                $optionLabel = '2 - Percentage';
                            } elseif ($storedFee === '') {
                                $optionLabel = 'Blank';
                            } else {
                                $optionLabel .= ' (Stored)';
                            }
                        ?>
                            <option value="<?php echo mudsFeeCorrectionHtml($optionValue); ?>"<?php if ($feeFilter === $optionValue) echo ' selected'; ?>>
                                <?php echo mudsFeeCorrectionHtml($optionLabel); ?>
                            </option>
                        <?php } ?>
                    </select>
                    <label for="fee-view" class="sr-only">Agreement view</label>
                    <select id="fee-view" name="view" class="form-control">
                        <option value="correction"<?php if (!$showAll) echo ' selected'; ?>>Needs correction</option>
                        <option value="all"<?php if ($showAll) echo ' selected'; ?>>All agreements</option>
                    </select>
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
                <p><strong>Total matching agreements:</strong> <?php echo number_format($matchingTotal); ?></p>
                <input type="hidden" id="fee-form-token" value="<?php echo mudsFeeCorrectionHtml($_SESSION['muds_fee_correction_token']); ?>">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="muds-fee-table">
                        <thead>
                            <tr><th>Agreement ID</th><th>Customer</th><th>Script</th><th>Old Values</th>
                                <th>Fee Type</th><th>Percentage (%)</th><th>Update</th></tr>
                        </thead>
                        <tbody>
                        <?php if (!$agreements) { ?>
                            <tr><td colspan="7" class="text-center">No agreements found.</td></tr>
                        <?php } ?>
                        <?php foreach ($agreements as $agreement) {
                            $oldFee = (string) $agreement['muds_fee_option'];
                            $oldPercentage = (string) $agreement['percentage'];
                            $inputPercentage = '';
                            if (preg_match('/^([0-9]+(?:\.[0-9]+)?)\s*%?$/D', trim($oldPercentage), $parts)) {
                                $inputPercentage = $parts[1];
                            }
                        ?>
                            <tr class="fee-edit-row" data-id="<?php echo (int) $agreement['sno']; ?>"
                                data-saved-fee="<?php echo mudsFeeCorrectionHtml($oldFee); ?>"
                                data-saved-percentage="<?php echo mudsFeeCorrectionHtml($oldPercentage); ?>">
                                <td><?php echo (int) $agreement['sno']; ?></td>
                                <td><?php echo mudsFeeCorrectionHtml($agreement['customer_name']); ?></td>
                                <td><?php echo mudsFeeCorrectionHtml($agreement['name_of_script']); ?></td>
                                <td><strong>Fee type</strong> <?php echo $oldFee === '' ? '&mdash;' : mudsFeeCorrectionHtml($oldFee); ?><br>
                                    <strong>Percentage</strong> <?php echo $oldPercentage === '' ? '&mdash;' : mudsFeeCorrectionHtml($oldPercentage); ?></td>
                                <td>
                                    <select class="form-control fee-type" aria-label="New fee type">
                                        <option value=""<?php if ($oldFee !== '1' && $oldFee !== '2') echo ' selected'; ?>>Select fee type</option>
                                        <option value="1"<?php if ($oldFee === '1') echo ' selected'; ?>>1 - Fixed</option>
                                        <option value="2"<?php if ($oldFee === '2') echo ' selected'; ?>>2 - Percentage</option>
                                    </select>
                                </td>
                                <td><input type="number" min="0" step="any" class="form-control fee-percentage"
                                           aria-label="New percentage" value="<?php echo mudsFeeCorrectionHtml($inputPercentage); ?>"
                                           <?php if ($oldFee !== '2') echo ' disabled'; ?>></td>
                                <td>
                                    <button type="button" class="btn btn-default btn-sm fee-save">Save</button>
                                    <span class="fee-feedback" role="status" aria-live="polite"></span>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
                <?php if ($before !== false || $hasNext) { ?>
                    <nav aria-label="Agreement pages">
                        <ul class="pager">
                            <?php if ($before !== false) { ?><li><a href="<?php echo $pageUrl(); ?>">First page</a></li><?php } ?>
                            <?php if ($hasNext) {
                                $lastAgreement = end($agreements);
                            ?><li><a href="<?php echo $pageUrl($lastAgreement['sno']); ?>">Next</a></li><?php } ?>
                        </ul>
                    </nav>
                <?php } ?>
            </div>
        </div>
    </section>
</div>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(function () {
    var $table = $('#muds-fee-table');
    if ($.fn.select2) {
        $('#fee-customer').select2({
            placeholder: 'Select a customer',
            allowClear: true,
            width: 'resolve',
            ajax: {
                url: 'ajax_muds_fee_correction.php',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {customer_options: '1', term: params.term || '', lookup_page: params.page || 1};
                }
            }
        });
    }

    function setFeedback($row, message, cssClass) {
        $row.find('.fee-feedback').removeClass('text-danger text-success text-muted')
            .addClass(cssClass).text(message);
    }

    function saveRow($row) {
        var $type = $row.find('.fee-type');
        var $percentage = $row.find('.fee-percentage');
        var $button = $row.find('.fee-save');
        var fee = $type.val();
        var percentage = fee === '2' ? $.trim($percentage.val()) : '';

        if (fee !== '1' && fee !== '2') {
            setFeedback($row, 'Select a fee type.', 'text-danger');
            return;
        }
        if (fee === '2' && !/^[0-9]+(?:\.[0-9]+)?$/.test(percentage)) {
            setFeedback($row, 'Enter a number without the % sign.', 'text-danger');
            return;
        }

        $type.add($percentage).add($button).prop('disabled', true);
        setFeedback($row, 'Saving…', 'text-muted');
        $.ajax({
            url: 'ajax_muds_fee_correction.php',
            type: 'POST',
            dataType: 'json',
            data: {
                token: $('#fee-form-token').val(),
                agreement_id: $row.attr('data-id'),
                fee_type: fee,
                percentage: percentage,
                previous_fee_type: $row.attr('data-saved-fee'),
                previous_percentage: $row.attr('data-saved-percentage')
            },
            success: function (response) {
                $row.attr('data-saved-fee', response.fee_type);
                $row.attr('data-saved-percentage', response.percentage);
                $type.val(response.fee_type);
                $percentage.val(response.percentage);
                setFeedback($row, response.message, 'text-success');
            },
            error: function (xhr) {
                var response = xhr.responseJSON;
                setFeedback($row, response && response.message ? response.message : 'Unable to save. Try again.', 'text-danger');
            },
            complete: function () {
                $type.add($button).prop('disabled', false);
                $percentage.prop('disabled', $type.val() !== '2');
            }
        });
    }

    $table.on('change', '.fee-type', function () {
        var $row = $(this).closest('tr');
        var $percentage = $row.find('.fee-percentage');
        $percentage.prop('disabled', this.value !== '2');
        setFeedback($row, '', 'text-muted');
        if (this.value === '2') {
            $percentage.focus();
        }
    });
    $table.on('change', '.fee-percentage', function () {
        setFeedback($(this).closest('tr'), '', 'text-muted');
    });
    $table.on('click', '.fee-save', function () {
        saveRow($(this).closest('tr'));
    });
});
</script>
<?php include_once 'footer.php'; ?>
