<?php
include_once('chklogin.php');
if ($val == 1) {

    visited($_SERVER['REMOTE_ADDR'], 'Visited:Lead Manager/Downloaded Leads using Export CDR', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
    require_once('../config.php');

    // Force Excel download
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Lead_Data.xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    // Clean data
    function cleanData($str) {
        $str = str_replace('"', '""', $str);
        return '"' . $str . '"';
    }

    // Dealsize fetcher (unchanged)
    function get_dealsize($lead_id, $conn) {
        $idd = $lead_id;
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "http://rosapp.mudserp.co.in/user/research/reserch_convert_lead_data.php?id=".$idd."&company_id=527",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_FOLLOWLOCATION => true,
        ));
        $response = curl_exec($curl);
        curl_close($curl);

        $response = json_decode($response, true);
        if (!$response || !is_array($response)) return 0;

        $valuation_result = 0;
        foreach ($response as $row) {
            $row = json_decode($row, true);
            if (!isset($row['company_name'], $row['no_of_shares'])) continue;

            $qry = "SELECT last_pricee 
                    FROM script_master_bouns_year 
                    WHERE script_namee = '".mysqli_real_escape_string($conn, $row['company_name'])."' 
                    LIMIT 1";
            $res = mysqli_query($conn, $qry);
            if ($res && mysqli_num_rows($res) > 0) {
                $data = mysqli_fetch_assoc($res);
                $valuation_result += $row['no_of_shares'] * $data['last_pricee'];
            }
        }
        return (int)$valuation_result;
    }

    // === Build WHERE clause ===
    $aaa = "company='" . $_SESSION['company'] . "'";
    if (!empty($_REQUEST['s_date']) && !empty($_REQUEST['e_date'])) {
        $s_date = date('Y-m-d', strtotime($_REQUEST['s_date']));
        $e_date = date('Y-m-d', strtotime($_REQUEST['e_date']));
        $aaa .= " AND date BETWEEN '$s_date' AND '$e_date'";
    }

    if (!empty($_REQUEST['product'])) {
        $aaa .= " AND product LIKE '%" . mysqli_real_escape_string($conn, $_REQUEST['product']) . "%'";
    }

    // Query all leads
    $qry = "SELECT * FROM lead_info WHERE $aaa ORDER BY date DESC";
    $result = mysqli_query($conn, $qry);

    // Stream output
    $out = fopen("php://output", "w");

    // Header row
    fputcsv($out, [
        "SNo","Lead ID","Tracking ID","Added By","Assign To","Contact No","Reporting Date",
        "Lead Status","Follow Up Date","Contact Person","Company Name","Email ID",
        "Product/Service","Category","Lead Source","Address","State","City",
        "Deal Size","Valuation","Remark"
    ], "\t");

    $i = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        $valuation = get_dealsize($row['sno'], $conn);

        // Clean fields
        $remarks = ($row['lead_adder'] == 'Telephony') ? "" : $row['remark'];
        $address = str_replace(["\r","\n"], " ", $row['address']);

        fputcsv($out, [
            $i,
            $row['sno'],
            $row['sno'], // Tracking ID? adjust if different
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
            $valuation,
            $remarks
        ], "\t");

        $i++;
        if ($i % 200 == 0) flush(); // stream every 200 rows
    }
    fclose($out);
}
?> 
