<?php

include_once('chklogin.php');

if ($val == 1) {

    $id = isset($_GET['del'])
        ? (int)$_GET['del']
        : 0;

    $company_id = (int)$_SESSION['company_id'];


    if ($id > 0) {

        /*
        |----------------------------------------------------------
        | Check Record Exists
        |----------------------------------------------------------
        */

        $qryCheck = "
            SELECT id
            FROM company_invoice_master
            WHERE id = '".$id."'
            AND company_id = '".$company_id."'
            LIMIT 1
        ";

        $rsCheck = mysqli_query($conn, $qryCheck)
            or die(mysqli_error($conn));


        if (mysqli_num_rows($rsCheck) > 0) {

            /*
            |----------------------------------------------------------
            | Delete Record
            |----------------------------------------------------------
            */

            $qryDelete = "
                DELETE FROM company_invoice_master
                WHERE id = '".$id."'
                AND company_id = '".$company_id."'
                LIMIT 1
            ";

            mysqli_query($conn, $qryDelete)
                or die(mysqli_error($conn));


            visited(
                $_SERVER['REMOTE_ADDR'],
                'Deleted: Admin/Invoice Company Master',
                $_SERVER['REQUEST_URI'],
                isset($_SERVER['HTTP_REFERER'])
                    ? $_SERVER['HTTP_REFERER']
                    : ''
            );


            echo "
            <script>
                alert('Invoice Company Details Deleted Successfully');
                window.location.href='company_invoice.php?p=1';
            </script>
            ";

        } else {

            echo "
            <script>
                alert('Invoice Company Details Not Found');
                window.location.href='company_invoice.php?p=1';
            </script>
            ";
        }

    } else {

        echo "
        <script>
            alert('Invalid Invoice Company ID');
            window.location.href='company_invoice.php?p=1';
        </script>
        ";
    }

}
?>