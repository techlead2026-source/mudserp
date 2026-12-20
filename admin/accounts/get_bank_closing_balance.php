<?php

include_once('chklogin.php');

if ($val == 1) {

    $bank = isset($_POST['bank'])
        ? mysql_real_escape_string(trim($_POST['bank']))
        : '';

    if ($bank == '') {
        echo '0.00';
        exit;
    }

    $company = mysql_real_escape_string($_SESSION['company']);

    /*
    |----------------------------------------------------------
    | Get ERP Balance For Selected Bank
    | Same calculation as bank_reco.php
    |----------------------------------------------------------
    */

    $qry = "
        SELECT
            COALESCE(SUM(credit), 0) AS total_credit,
            COALESCE(SUM(debit), 0) AS total_debit
        FROM bank_trans
        WHERE company = '".$company."'
        AND bank = '".$bank."'
    ";

    $rs = mysql_query($qry, $db)
        or die(mysql_error($db));

    $row = mysql_fetch_assoc($rs);

    $total_credit = (float)$row['total_credit'];
    $total_debit  = (float)$row['total_debit'];

    // Same formula as Bank Reco Report
    $bank_balance = $total_debit - $total_credit;

    echo number_format($bank_balance, 2, '.', '');

    exit;
}
?>