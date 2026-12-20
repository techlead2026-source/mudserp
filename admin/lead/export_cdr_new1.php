<?php
include_once('chklogin.php');

if ($val == 1) {

require_once('../config.php');

// ✅ PERFORMANCE SETTINGS
ini_set('memory_limit', '-1');
set_time_limit(0);

// disable output buffering
while (ob_get_level()) ob_end_clean();

// ✅ CSV HEADERS
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename=lead_export_' . date('Ymd_His') . '.csv');

// open output stream
$output = fopen('php://output', 'w');

// ✅ CSV HEADER ROW
fputcsv($output, [
    'SNo','Lead ID','Tracking ID','Added By','Assign To','Contact No',
    'Reporting Date','Lead Status','Follow Up Date','Contact Person',
    'Company Name','Email ID','Product','Category','Source','Address',
    'State','City','Deal Size','Remark','Last Log','Second Last Log'
]);

// ================= SEARCH FILTER =================

$s_date = date('Y-m-d', strtotime($_REQUEST['s_date']));
$e_date = isset($_REQUEST['e_date']) ? date('Y-m-d', strtotime($_REQUEST['e_date'])) : date('Y-m-d');

$aaa = "";

if ($_REQUEST['submit'] == 'Search') {

    if ($s_date) {
        $aaa .= "li.date BETWEEN '".$s_date."' AND '".$e_date."' AND ";
    }

    if ($_REQUEST['source']) {
        $aaa .= "li.source='".$_REQUEST['source']."' AND ";
    }

    if ($_REQUEST['state']) {
        $aaa .= "li.state='".$_REQUEST['state']."' AND ";
    }

    $aaa .= "li.company='".$_SESSION['company']."'";

} else {
    $aaa .= "li.company='".$_SESSION['company']."'";
}

// ================= EXPORT LOGIC =================

$limit = 5000;
$offset = 0;
$i = 1;

while (true) {

    $query = "
    SELECT li.*,
           l1.comment AS last_comment,
           l2.comment AS second_last_comment
    FROM lead_info li

    LEFT JOIN lead_logs_trans l1 
      ON l1.sno = (
        SELECT sno FROM lead_logs_trans 
        WHERE lead_id = li.sno 
        ORDER BY sno DESC LIMIT 1
      )

    LEFT JOIN lead_logs_trans l2 
      ON l2.sno = (
        SELECT sno FROM lead_logs_trans 
        WHERE lead_id = li.sno 
        ORDER BY sno DESC LIMIT 1 OFFSET 1
      )

    WHERE $aaa
    LIMIT $offset, $limit
    ";

    $result = mysql_query($query);

    if (!$result || mysql_num_rows($result) == 0) {
        break;
    }

    while ($row = mysql_fetch_assoc($result)) {

        // clean text (remove line breaks)
        $address = str_replace(["\r","\n"], ' ', $row['address']);
        $remark  = str_replace(["\r","\n"], ' ', $row['remark']);
        $comment1 = str_replace(["\r","\n"], ' ', $row['last_comment']);
        $comment2 = str_replace(["\r","\n"], ' ', $row['second_last_comment']);

        fputcsv($output, [
            $i,
            $row['sno'],
            $row['sno'],
            $row['lead_adder'],
            $row['assign_to'],
            $row['contact'],
            $row['date'],
            $row['status'],
            $row['next_call'],
            $row['person_name'],
            $row['lead_company'],
            $row['email'],
            $row['product'],
            $row['product_s'],
            $row['source'],
            $address,
            $row['state'],
            $row['city'],
            $row['dealsize'],
            $remark,
            $comment1,
            $comment2
        ]);

        $i++;
    }

    // move to next chunk
    $offset += $limit;

    // flush to browser (instant download)
    fflush($output);
}

fclose($output);
exit;

}
?>