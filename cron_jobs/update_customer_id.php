<?php
include_once('../config.php');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

mysqli_report(MYSQLI_REPORT_ERROR);

mysqli_autocommit($conn, FALSE);

try {

    /*====================================================
      Update support_tktdetails.customer_id
    ====================================================*/

    $ticket_count = 0;

    $qry = "SELECT tkt_id,cust_id
            FROM support_tktdetails
            WHERE company_id='527'
            AND (customer_id IS NULL OR customer_id='' OR customer_id='0')";

    $res = mysqli_query($conn, $qry);

    while ($row = mysqli_fetch_assoc($res)) {

        $ticket_count++;

        $qry2 = "SELECT sno
                 FROM customer
                 WHERE email='".mysqli_real_escape_string($conn,$row['cust_id'])."'
                 AND company_id='527'
                 LIMIT 1";

        $res2 = mysqli_query($conn, $qry2);

        if ($customer = mysqli_fetch_assoc($res2)) {

            mysqli_query($conn,"
                UPDATE support_tktdetails
                SET customer_id='".$customer['sno']."'
                WHERE tkt_id='".$row['tkt_id']."'
            ");

            echo "Support Ticket Updated : ".$row['tkt_id']."<br>";
        } else {

            echo "Support Customer Not Found : ".$row['cust_id']."<br>";
        }
    }


    /*====================================================
      Update contract.customer_id
    ====================================================*/

    $contract_count = 0;

    $qry = "SELECT sno,distributor
            FROM contract
            WHERE company='Muds Management Private Limited'
            AND (customer_id IS NULL OR customer_id='' OR customer_id='0')";

    $res = mysqli_query($conn, $qry);

    while ($row = mysqli_fetch_assoc($res)) {

        $contract_count++;

        // Exact match (NO TRIM)
        $qry2 = "SELECT sno
                 FROM customer
                 WHERE name='".mysqli_real_escape_string($conn,$row['distributor'])."'
                 AND company_id='527'
                 LIMIT 1";

        $res2 = mysqli_query($conn, $qry2);

        if ($customer = mysqli_fetch_assoc($res2)) {

            mysqli_query($conn,"
                UPDATE contract
                SET customer_id='".$customer['sno']."'
                WHERE sno='".$row['sno']."'
            ");

            echo "Contract Updated : ".$row['sno']."<br>";

        } else {

            echo "Contract Customer Not Found : '".htmlspecialchars($row['distributor'], ENT_QUOTES)."'<br>";
        }
    }


    mysqli_commit($conn);
    mysqli_autocommit($conn, TRUE);

    echo "<h3 style='color:green'>Transaction Committed Successfully.</h3>";

    echo "Support Tickets Processed : ".$ticket_count."<br>";
    echo "Contracts Processed : ".$contract_count;

} catch (Exception $e) {

    mysqli_rollback($conn);
    mysqli_autocommit($conn, TRUE);

    echo "<h3 style='color:red'>Transaction Rolled Back.</h3>";
    echo $e->getMessage();
}