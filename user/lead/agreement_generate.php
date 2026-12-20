<?php

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);

include('chklogin.php');

/*
|----------------------------------------------------------
| Validate Selected IDs
|----------------------------------------------------------
*/

if (
    empty($_POST['script_ids']) ||
    !is_array($_POST['script_ids'])
) {
    die("No scripts selected.");
}

$scriptIds = $_POST['script_ids'];


/*
|----------------------------------------------------------
| Get and Validate Sub Company
|----------------------------------------------------------
*/

$sub_company = isset($_POST['sub_company'])
    ? intval($_POST['sub_company'])
    : 0;

if ($sub_company <= 0) {
    die("Please select Sub Company.");
}


/*
|----------------------------------------------------------
| Variables
|----------------------------------------------------------
*/ 

$openOldAgreement = false;
$agreementIds = array();
$customer_id = 0;


/*
|----------------------------------------------------------
| Update All Selected Records
|----------------------------------------------------------
*/

foreach ($scriptIds as $id) {

    $id = intval($id);

    if ($id <= 0) {
        continue;
    }

    /*
    | Get Quotation ID for This Record
    */

    $quotation_id = isset($_POST['quotation_id'.$id])
        ? intval($_POST['quotation_id'.$id])
        : 0;

    /*
    | Get Agreement Details
    */

    $query = mysql_query("
        SELECT *
        FROM agreement_variable
        WHERE sno = '".$id."'
        LIMIT 1
    ") or die(mysql_error());

    $row = mysql_fetch_assoc($query);

    if (!$row) {
        continue;
    }

    /*
    | Update Quotation ID and Sub Company
    */

    mysql_query("
        UPDATE agreement_variable
        SET
            quotation_id = '".$quotation_id."',
            sub_company = '".$sub_company."'
        WHERE sno = '".$id."'
    ") or die(mysql_error());

    /*
    | Store Agreement ID and Customer ID
    */

    $agreementIds[] = $row['sno'];
    $customer_id = $row['cust_id'];

    /*
    | Check Agreement Type
    | Do Not Stop the Loop
    */

    if (trim($row['shares']) == 'Recovery Of Shares') {
        $openOldAgreement = true;
    }
}


/*
|----------------------------------------------------------
| Validate Available Records
|----------------------------------------------------------
*/

if (empty($agreementIds)) {
    die("No valid agreement records found.");
}


/*
|----------------------------------------------------------
| Open Agreement After All Updates
|----------------------------------------------------------
*/

$ids = implode(',', array_unique($agreementIds));

if ($openOldAgreement) {

    header(
        "Location: agreement1.php?customer_id=".$customer_id."&p=1&ids=".$ids
    );

    exit;

} else {

    header(
        "Location: agreement_new.php?customer_id=".$customer_id."&ids=".$ids
    );

    exit;
}

?>