
<?php
include_once('chklogin.php');

if ($val == 1) {
	
	
	if($_SESSION['level'] == 'admin' || $_SESSION['level'] == 'admin_right'){

    // ini_set('display_errors', 1);
    // ini_set('display_startup_errors', 1);
    // error_reporting(E_ALL);

    visited(
        $_SERVER['REMOTE_ADDR'],
        'Visited:Lead Manager/Downloaded Lead Status History',
        $_SERVER['REQUEST_URI'],
        $_SERVER['HTTP_REFERER']
    );

    require_once('../config.php');

    /*
    |--------------------------------------------------------------------------
    | Export Date Filter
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

    $file_name = "Lead_Status_History_" . date('Y-m-d_H-i-s') . ".xls";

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
    | Fetch All Lead Status Change Logs
    |--------------------------------------------------------------------------
    */

    $qrytrans = "
        SELECT
            lead_id,
            user_id,
            date,
            comment
        FROM lead_logs_trans
        WHERE company = '$company'
        AND DATE(date) BETWEEN '$s_date' AND '$e_date'
        AND comment LIKE '%Lead status has been updated from%'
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

  //  echo "\xEF\xBB\xBF";

    echo cleanData("Lead ID") . "\t" .
         cleanData("Previous Status") . "\t" .
         cleanData("Updated Status") . "\t" .
         cleanData("Date & Time") . "\t" .
         cleanData("Updated By") . "\t" .
         cleanData("Comments") . "\n";

    while ($rowtrans = mysql_fetch_array($result1)) {

        $comment = trim($rowtrans['comment']);

        /*
        |--------------------------------------------------------------------------
        | Extract Previous Status and Updated Status
        |--------------------------------------------------------------------------
        */

        $previous_status = '';
        $updated_status = '';

        if (
            preg_match(
                '/Lead status has been updated from (.*?) to (.*)$/i',
                $comment,
                $matches
            )
        ) {
            $previous_status = trim($matches[1]);
            $updated_status = trim($matches[2]);
        }

        /*
        |--------------------------------------------------------------------------
        | Updated By
        |--------------------------------------------------------------------------
        */

        $name = display_usernamebyuserid($rowtrans['user_id']);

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
        | Clean Comments
        |--------------------------------------------------------------------------
        */

        $comment = str_replace(
            array("<br>", "<br/>", "<br />", "\r", "\n", "\t"),
            " ",
            $comment
        );

        /*
        |--------------------------------------------------------------------------
        | Export Row
        |--------------------------------------------------------------------------
        */

        echo cleanData($rowtrans['lead_id']) . "\t" .
             cleanData($previous_status) . "\t" .
             cleanData($updated_status) . "\t" .
             cleanData($datetime) . "\t" .
             cleanData($name) . "\t" .
             cleanData($comment) . "\n";
    }

    exit;
}
}
?>
