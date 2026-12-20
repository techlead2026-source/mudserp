
<?php


ini_set('display_errors', 0);
ini_set('log_errors', 1);

ob_start();

include_once('chklogin.php');

if ($val == 1) {

  
	if($_SESSION['level'] == 'admin' || $_SESSION['level'] == 'admin_right'){

    visited(
        $_SERVER['REMOTE_ADDR'],
        'Visited:Lead Manager/Downloaded Call Activity Logs',
        $_SERVER['REQUEST_URI'],
        $_SERVER['HTTP_REFERER']
    );

    require_once('../config.php');

    /*
    |--------------------------------------------------------------------------
    | Date Filter
    |--------------------------------------------------------------------------
    */

    $s_date = '2020-01-01';

    $e_date = !empty($_REQUEST['to_date'])
        ? date('Y-m-d', strtotime($_REQUEST['to_date']))
        : date('Y-m-d');

    $company = mysql_real_escape_string($_SESSION['company']);

    /*
    |--------------------------------------------------------------------------
    | Excel Headers
    |--------------------------------------------------------------------------
    */

    $file_name = "Call_Activity_Logs_" . date('Y-m-d_H-i-s') . ".xls";
	
if (ob_get_length()) {
    ob_end_clean();
}


    header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
    header("Content-Disposition: attachment; filename=\"$file_name\"");
    header("Pragma: no-cache");
    header("Expires: 0");

    /*
    |--------------------------------------------------------------------------
    | Clean Excel Data
    |--------------------------------------------------------------------------
    */

    function cleanData($str)
    {
        $str = str_replace('"', '""', $str);
        return '"' . $str . '"';
    }

    /*
    |--------------------------------------------------------------------------
    | Fetch Call Activity Logs
    |--------------------------------------------------------------------------
    */

    $qrytrans = "
        SELECT
            lead_id,
            user_id,
            date,
            comment,
            recording_url
        FROM lead_logs_trans
        WHERE company = '$company'
        AND DATE(date) BETWEEN '$s_date' AND '$e_date'
        AND recording_url IS NOT NULL
        AND recording_url != ''
        ORDER BY date ASC, sno ASC
    ";

    $result1 = mysql_query($qrytrans);

    if (!$result1) {
        die("Query Error: " . mysql_error());
    }

    /*
    |--------------------------------------------------------------------------
    | Excel Content
    |--------------------------------------------------------------------------
    */

    echo cleanData("Lead ID") . "\t" .
         cleanData("Date & Time") . "\t" .
         cleanData("Call By") . "\t" .
         cleanData("Call Details") . "\t" .
         cleanData("Conversion Records") . "\n";

    while ($rowtrans = mysql_fetch_array($result1)) {

        /*
        |--------------------------------------------------------------------------
        | Call Details
        |--------------------------------------------------------------------------
        */

        $comment = trim($rowtrans['comment']);

        $comment = str_replace(
            array("<br>", "<br/>", "<br />", "\r", "\n", "\t"),
            " ",
            $comment
        );

        /*
        |--------------------------------------------------------------------------
        | Date & Time
        |--------------------------------------------------------------------------
        */

        $datetime = !empty($rowtrans['date'])
            ? date('d-m-Y H:i:s', strtotime($rowtrans['date']))
            : '';

        /*
        |--------------------------------------------------------------------------
        | Call By
        |--------------------------------------------------------------------------
        */

        $name = display_usernamebyuserid($rowtrans['user_id']);

        /*
        |--------------------------------------------------------------------------
        | Export Row
        |--------------------------------------------------------------------------
        */

        echo cleanData($rowtrans['lead_id']) . "\t" .
             cleanData($datetime) . "\t" .
             cleanData($name) . "\t" .
             cleanData($comment) . "\t" .
             cleanData($rowtrans['recording_url']) . "\n";
    }

    exit;
}
}
?>
