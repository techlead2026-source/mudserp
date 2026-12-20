<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
include_once 'chklogin.php';

if (empty($val) || $val != 1 || empty($_SESSION['company'])) {
    exit;
}

function letterDetailsHtml($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$columns = array(
    'sno' => 'S.No.',
    'ticket_id' => 'TICKET ID',
    'CERTIFICATE_no1' => 'CERTIFICATE NO 1',
    'CERTIFICATE_no2' => 'CERTIFICATE NO 2',
    'CERTIFICATE_no3' => 'CERTIFICATE NO 3',
    'CERTIFICATE_no4' => 'CERTIFICATE NO 4',
    'CERTIFICATE_no5' => 'CERTIFICATE NO 5',
    'DISTINCTIVE_NO_FROM1' => 'DISTINCTIVE NO FROM 1',
    'DISTINCTIVE_NO_FROM2' => 'DISTINCTIVE NO FROM 2',
    'DISTINCTIVE_NO_FROM3' => 'DISTINCTIVE NO FROM 3',
    'DISTINCTIVE_NO_FROM4' => 'DISTINCTIVE NO FROM 4',
    'DISTINCTIVE_NO_FROM5' => 'DISTINCTIVE NO FROM 5',
    'DISTINCTIVE_no_to1' => 'DISTINCTIVE NO TO 1',
    'DISTINCTIVE_no_to2' => 'DISTINCTIVE NO TO 2',
    'DISTINCTIVE_no_to3' => 'DISTINCTIVE NO TO 3',
    'DISTINCTIVE_no_to4' => 'DISTINCTIVE NO TO 4',
    'DISTINCTIVE_no_to5' => 'DISTINCTIVE NO TO 5',
    'SHARES_COVERED_UNDER_CERTIFICATE_no1' => 'SHARES COVERED UNDER CERTIFICATE NO 1',
    'SHARES_COVERED_UNDER_CERTIFICATE_no2' => 'SHARES COVERED UNDER CERTIFICATE NO 2',
    'SHARES_COVERED_UNDER_CERTIFICATE_no3' => 'SHARES COVERED UNDER CERTIFICATE NO 3',
    'SHARES_COVERED_UNDER_CERTIFICATE_no4' => 'SHARES COVERED UNDER CERTIFICATE NO 4',
    'SHARES_COVERED_UNDER_CERTIFICATE_no5' => 'SHARES COVERED UNDER CERTIFICATE NO 5',
    'RTA_REFERENCE_DATE' => 'RTA REFERENCE DATE',
    '1ST_LEGAL_HEIR' => '1ST LEGAL HEIR',
    '2nd_LEGAL_HEIR' => '2ND LEGAL HEIR',
    '3rd_LEGAL_HEIR' => '3RD LEGAL HEIR',
    '4th_LEGAL_HEIR' => '4TH LEGAL HEIR',
    '5th_LEGAL_HEIR' => '5TH LEGAL HEIR',
    '6th_LEGAL_HEIR' => '6TH LEGAL HEIR',
    'age_of_1st_legal_hair' => 'AGE OF 1ST LEGAL HEIR',
    'age_of_2nd_legal_hair' => 'AGE OF 2ND LEGAL HEIR',
    'age_of_3rd_legal_hair' => 'AGE OF 3RD LEGAL HEIR',
    'age_of_4th_legal_hair' => 'AGE OF 4TH LEGAL HEIR',
    'age_of_5th_legal_hair' => 'AGE OF 5TH LEGAL HEIR',
    'age_of_6th_legal_hair' => 'AGE OF 6TH LEGAL HEIR',
    'relation_with_deceased_of_heir_1' => 'RELATION WITH DECEASED OF 1ST HEIR',
    'relation_with_deceased_of_heir_2' => 'RELATION WITH DECEASED OF 2ND HEIR',
    'relation_with_deceased_of_heir_3' => 'RELATION WITH DECEASED OF 3RD HEIR',
    'relation_with_deceased_of_heir_4' => 'RELATION WITH DECEASED OF 4TH HEIR',
    'relation_with_deceased_of_heir_5' => 'RELATION WITH DECEASED OF 5TH HEIR',
    'relation_with_deceased_of_heir_6' => 'RELATION WITH DECEASED OF 6TH HEIR',
    'address_of_legal_heir1' => 'ADDRESS OF 1ST LEGAL HEIR',
    'address_of_legal_heir2' => 'ADDRESS OF 2ND LEGAL HEIR',
    'address_of_legal_heir3' => 'ADDRESS OF 3RD LEGAL HEIR',
    'address_of_legal_heir4' => 'ADDRESS OF 4TH LEGAL HEIR',
    'address_of_legal_heir5' => 'ADDRESS OF 5TH LEGAL HEIR',
    'address_of_legal_heir6' => 'ADDRESS OF 6TH LEGAL HEIR',
    '1st_date_of_death' => '1ST DATE OF DEATH',
    '2nd_date_of_death' => '2ND DATE OF DEATH',
    '1st_place_of_death' => '1ST PLACE OF DEATH',
    '2nd_place_of_death' => '2ND PLACE OF DEATH',
    'UNPAID_DIVIDEND' => 'UNPAID DIVIDEND',
    'IEPF_DIVIDEND' => 'IEPF DIVIDEND',
    'no_of_shares_transfer_to_iepf' => 'NO OF SHARES TRANSFER TO IEPF',
    'no_of_shares_lost' => 'NO OF SHARES LOST',
    'FINANCIAL_YEARS_FOR_IEPF' => 'FINANCIAL YEARS FOR IEPF DIVIDEND',
    '1st_holder_name' => '1ST HOLDER NAME',
    'caring_of_1stholder' => 'CARE OF 1ST HOLDER',
    'age_1st' => 'AGE 1ST',
    'adress_1st' => '1ST HOLDER ADDRESS',
    'pan_1st' => 'PAN 1ST',
    '2nd_holder_name' => '2ND HOLDER NAME',
    'caring_of_2stholder' => 'CARE OF 2ND HOLDER',
    'age_2nd' => 'AGE 2ND',
    'adress_2nd' => '2ND HOLDER ADDRESS',
    'pan_2nd' => 'PAN 2ND',
    '3rd_holder_name' => '3RD HOLDER NAME',
    'caring_of_3stholder' => 'CARE OF 3RD HOLDER',
    'age_3rd' => 'AGE 3RD',
    'adress_3rd' => '3RD HOLDER ADDRESS',
    'pan_3rd' => 'PAN 3RD',
    'aadhar' => 'AADHAAR',
    'mobile_no' => 'MOBILE NO',
    'email_id' => 'EMAIL ID',
    'new_cml' => 'NEW CML',
    'company_name' => 'SHARE COMPANY NAME',
    'register_office_address' => 'REGISTER OFFICE ADDRESS',
    'number_of_shares' => 'NUMBER OF SHARES',
    'folio_old_cml' => 'FOLIO OLD CML',
    'rta_name' => 'RTA NAME',
    'rta_adrees' => 'RTA ADDRESS',
    'rta_phone' => 'RTA PHONE',
    'rta_mail' => 'RTA MAIL',
    'bank_name' => 'BANK NAME',
    'branch' => 'BRANCH',
    'bank_address' => 'BANK ADDRESS',
    'ifsc' => 'IFSC',
    'account_no' => 'ACCOUNT NO',
    '1st_decesaed_name' => '1ST DECEASED NAME',
    '2nd_decesaed_name' => '2ND DECEASED NAME',
    'type_of_case' => 'TYPE OF CASE',
    'company' => 'ERP COMPANY',
    'created_by' => 'CREATED BY',
    'sub_ticket' => 'SUB TICKET',
    'broker_name' => 'BROKER NAME',
    'document_recved' => 'DOCUMENT RECEIVED',
    'document_pending' => 'DOCUMENT PENDING',
    'case_summary' => 'CASE SUMMARY',
    'remarks' => 'REMARKS',
    'Inward' => 'INWARD',
    'Agency' => 'AGENCY',
    'Handed' => 'HANDED',
    'Outward' => 'OUTWARD',
    'POD' => 'POD',
    'delivered' => 'DELIVERED',
    'old_address' => 'OLD ADDRESS',
    'old_name' => 'OLD NAME',
    'adhar_card_name' => 'AADHAAR CARD NAME',
    'share_certifacte_name' => 'SHARE CERTIFICATE NAME',
    'bank_name_holder' => 'BANK NAME HOLDER',
    'cml_holder_name' => 'CML HOLDER NAME',
    'pin_code' => 'PIN CODE',
);
$filterLabels = array('userid' => 'Customer Name', 'service' => 'Product / Service', 'assign_to' => 'Assignee');
for ($stage = 1; $stage <= 7; $stage++) {
    $filterLabels['stage' . $stage] = 'Stage ' . $stage;
}

$filters = array();
foreach (array_merge(array('ticket_id'), array_keys($filterLabels)) as $key) {
    $filters[$key] = isset($_GET[$key]) && is_string($_GET[$key]) ? trim($_GET[$key]) : '';
}
$pageSize = isset($_GET['r_page']) && is_string($_GET['r_page'])
    && in_array($_GET['r_page'], array('15', '30', '50'), true) ? (int)$_GET['r_page'] : 15;
$requestedPage = isset($_GET['p']) && is_string($_GET['p']) ? max(1, (int)$_GET['p']) : 1;
$companyId = isset($_SESSION['company_id']) ? (int)$_SESSION['company_id'] : 0;
if ($companyId <= 0) {
    exit;
}
$company = mysqli_real_escape_string($conn, $_SESSION['company']);
$quote = function ($value) use ($conn) {
    return "'" . mysqli_real_escape_string($conn, $value) . "'";
};

$where = "d.company = '$company'";
if ($filters['ticket_id'] !== '') {
    $prefix = strtr($filters['ticket_id'], array('!' => '!!', '%' => '!%', '_' => '!_'));
    $pattern = $quote($prefix . '%');
    $where .= " AND (d.ticket_id LIKE $pattern ESCAPE '!' OR d.sub_ticket LIKE $pattern ESCAPE '!')";
}
$ticketConditions = array();
foreach (array('service', 'assign_to') as $field) {
    if ($filters[$field] !== '') {
        $ticketConditions[] = "t.$field = " . $quote($filters[$field]);
    }
}
$stageConditions = array();
if ($filters['userid'] !== '') {
    $stageConditions[] = 't.cust_id = ' . $quote($filters['userid']);
}
for ($stage = 1; $stage <= 7; $stage++) {
    $key = 'stage' . $stage;
    if ($filters[$key] !== '') {
        $stageConditions[] = "s.$key = " . $quote($filters[$key]);
    }
}
if ($ticketConditions || $stageConditions) {
    $where .= " AND EXISTS (SELECT 1 FROM support_tktdetails t
        WHERE t.company_id = $companyId AND t.tkt_id = d.ticket_id
          AND (d.sub_ticket IS NULL OR d.sub_ticket = '' OR t.sub_ticket = d.sub_ticket)";
    if ($ticketConditions) {
        $where .= ' AND ' . implode(' AND ', $ticketConditions);
    }
    if ($stageConditions) {
        $where .= " AND EXISTS (SELECT 1 FROM stage_master_status s
            WHERE s.company_id = t.company_id AND s.cust_id = t.tkt_id
              AND s.cust_email = t.cust_id AND " . implode(' AND ', $stageConditions) . ')';
    }
    $where .= ')';
}

$options = array();
$optionQueries = array(
    'userid' => "SELECT email AS value, name AS label FROM customer
        WHERE company_id = $companyId AND email <> '' ORDER BY name",
    'service' => "SELECT product AS value, product AS label FROM products WHERE company = '$company'
        UNION SELECT service AS value, service AS label FROM services WHERE company = '$company' ORDER BY label",
    'assign_to' => "SELECT userid AS value, display_username AS label FROM user
        WHERE company_id = $companyId AND userid <> '' ORDER BY display_username"
);
$loadFailed = false;
foreach ($optionQueries as $key => $sql) {
    $optionResult = mysqli_query($conn, $sql);
    if (!$optionResult) {
        error_log('Letter details filter: ' . mysqli_error($conn));
        $loadFailed = true;
        continue;
    }
    while ($option = mysqli_fetch_assoc($optionResult)) {
        $options[$key][$option['value']] = $option['label'] !== '' && $option['label'] !== null
            ? $option['label'] : $option['value'];
    }
    mysqli_free_result($optionResult);
}
$stageResult = mysqli_query($conn, "SELECT cfg.stage, cfg.text FROM stage_status cfg
    INNER JOIN (SELECT MAX(id) AS id FROM stage_status WHERE company_id = $companyId
        AND stage BETWEEN 1 AND 7 GROUP BY stage) latest ON latest.id = cfg.id
    WHERE cfg.company_id = $companyId");
if ($stageResult) {
    while ($row = mysqli_fetch_assoc($stageResult)) {
        foreach ((array)json_decode($row['text'], true) as $value) {
            if (is_string($value) && $value !== '') {
                $options['stage' . (int)$row['stage']][$value] = $value;
            }
        }
    }
    mysqli_free_result($stageResult);
} else {
    error_log('Letter details stages: ' . mysqli_error($conn));
    $loadFailed = true;
}

$countResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM letter_stage2 d WHERE $where");
$total = 0;
if ($countResult) {
    $countRow = mysqli_fetch_assoc($countResult);
    $total = (int)$countRow['total'];
    mysqli_free_result($countResult);
} else {
    error_log('Letter details count: ' . mysqli_error($conn));
    $loadFailed = true;
}
$lastPage = max(1, (int)ceil($total / $pageSize));
$page = min($requestedPage, $lastPage);
$offset = ($page - 1) * $pageSize;

$rows = array();
if (!$loadFailed && $total > 0) {
    $result = mysqli_query($conn, "SELECT d.* FROM letter_stage2 d
        WHERE $where ORDER BY d.sno DESC LIMIT $offset, $pageSize");
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        mysqli_free_result($result);
    } else {
        error_log('Letter details query: ' . mysqli_error($conn));
        $loadFailed = true;
    }
}
$pageUrl = function ($targetPage) use ($filters, $pageSize) {
    $params = $filters;
    $params['p'] = $targetPage;
    $params['r_page'] = $pageSize;
    return letterDetailsHtml('letter_stage3_details.php?' . http_build_query($params));
};

include_once 'head.php';
include_once 'header.php';
include_once 'sidebar.php';
?>
<style>
    .letter-details-scroll { overflow: auto; max-height: 70vh; }
    .letter-details-scroll th { white-space: nowrap; }
    .letter-details-scroll td { min-width: 115px; max-width: 340px; overflow-wrap: break-word; white-space: pre-wrap; }
    .letter-details-scroll td:first-child { min-width: 55px; }
    .letter-details-actions { margin: 12px 0 0; }
</style>

<div class="container-fluid" style="min-height: 903px;">
    <section class="content-bar">
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i> Home</a></li>
            <li><a href="customers.php?p=1"><i class="fa fa-user"></i> Service Desk</a></li>
            <li class="active">Stage 3 - Letter Details</li>
        </ol>
    </section>

    <section class="content-header"><h1>Stage 3 - Letter Details</h1></section>
	
	 <section class="search">
                    <form class="row" method="get" action="letter_stage3_details.php" id="search-box">
                        <input type="hidden" name="p" value="1">
                        <div class="col-md-2">
                            <div class="form-group">
                                <input class="form-control" type="text" name="ticket_id" aria-label="Ticket ID"
                                       placeholder="Ticket ID" maxlength="250" value="<?php echo letterDetailsHtml($filters['ticket_id']); ?>">
                            </div>
                        </div>
                        
                        <div class="col-md-2">
                            <div class="form-group">
                                <select class="form-control select2" name="r_page" aria-label="Records per page">
                                    <?php foreach (array(15, 30, 50) as $size) { ?>
                                    <option value="<?php echo $size; ?>"<?php echo $pageSize === $size ? ' selected' : ''; ?>>
                                        <?php echo $size; ?> Records Per Page
                                    </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn blue">Filter</button>
                            <a class="btn btn-default" href="letter_stage3_details.php">Reset</a>
                        </div>
                    </form>
                </section>

    <section class="user-info">
        <div class="portlet box yellow">
            <div class="portlet-title">
                <div class="caption"><i class="fa fa-user"></i> Stage 3 - Letter Details</div>
            </div>
			
            <div class="portlet-body">
               

                <?php if ($loadFailed) { ?>
                    <div class="alert alert-danger letter-details-actions">Unable to load letter details.</div>
                <?php } else { ?>
                    <div class="table-scrollable letter-details-scroll letter-details-actions">
                        <table class="table table-bordered table-striped table-hover order-list">
                            <thead class="portlet-title">
                                <tr>
                                    <?php foreach ($columns as $field => $label) { ?>
                                    <th scope="col">
                                        <?php echo letterDetailsHtml($label); ?>
                                        <small style="display:block; margin-top:3px; font-size:11px; font-weight:normal; text-transform:none;">
                                            <?php echo letterDetailsHtml($field); ?>
                                        </small>
                                    </th>
                                    <?php } ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rows as $row) { ?>
                                <tr>
                                    <?php foreach ($columns as $field => $label) { ?>
                                    <td><?php echo letterDetailsHtml(isset($row[$field]) ? $row[$field] : ''); ?></td>
                                    <?php } ?>
                                </tr>
                                <?php } ?>
                                <?php if (empty($rows)) { ?>
                                <tr><td colspan="<?php echo php8_count($columns); ?>">No letter details found.</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="row letter-details-actions">
                        <div class="col-sm-5 dataTables_info">
                            Showing <?php echo $rows ? $offset + 1 : 0; ?>
                            to <?php echo $rows ? $offset + php8_count($rows) : 0; ?>
                            of <?php echo $total; ?> entries
                        </div>
                        <div class="col-sm-7 text-right">
                            <?php if ($lastPage > 1) { ?>
                            <ul class="pagination">
                                <?php if ($page > 1) { ?>
                                <li><a href="<?php echo $pageUrl(1); ?>" title="First"><i class="fa fa-angle-double-left"></i></a></li>
                                <li><a href="<?php echo $pageUrl($page - 1); ?>" title="Previous"><i class="fa fa-angle-left"></i></a></li>
                                <?php } ?>
                                <?php for ($number = max(1, $page - 4); $number <= min($lastPage, $page + 4); $number++) { ?>
                                <li<?php echo $number === $page ? ' class="active"' : ''; ?>><a href="<?php echo $pageUrl($number); ?>"><?php echo $number; ?></a></li>
                                <?php } ?>
                                <?php if ($page < $lastPage) { ?>
                                <li><a href="<?php echo $pageUrl($page + 1); ?>" title="Next"><i class="fa fa-angle-right"></i></a></li>
                                <li><a href="<?php echo $pageUrl($lastPage); ?>" title="Last"><i class="fa fa-angle-double-right"></i></a></li>
                                <?php } ?>
                            </ul>
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>
</div>

<?php include_once 'footer.php'; ?>
 