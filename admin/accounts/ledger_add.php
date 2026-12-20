<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
    /*$qrytrans3p = "select * from bank_trans where 1 ORDER BY sno LIMIT 0, 10000";
    $result3p = mysql_query($qrytrans3p);
    while ($row3p = mysql_fetch_array($result3p)){
        $qrytrans = "select id from tbl_ledger where ref_ids = '".$row3p['sno']."' AND ref_type = 'Banking'";
        $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
        if( mysql_num_rows($rstrans)){

        } else {
            // Insert
            echo $sqlLedger = "INSERT INTO `tbl_ledger`(`ref_ids`, `ref_type`, `name`, `date_sdate`, `mode_invoice`, `ref_no`, `credit`, `debit_payable`, `account_for_remark`, `crdr_cstname`, `company`) 
                VALUES ('".$row3p['sno']."','Banking','".mysql_real_escape_string($row3p['bank'])."','".$row3p['date']."','".mysql_real_escape_string($row3p['p_mode'])."','".mysql_real_escape_string($row3p['draft'])."','".$row3p['credit']."', '".$row3p['debit']."', '" . mysql_real_escape_string($row3p['t_type']) . "','" . mysql_real_escape_string($row3p['name']) . "','" . $row3p['company'] . "')";
            $sqlLedgerRun = mysql_query($sqlLedger, $db) or die(mysql_error($db));
        }
        
        echo "<br>";
    }
    */

    //Purchase ---
    /*
    $qrytrans3p = "select * from purchase where 1 ORDER BY sno LIMIT 0, 1000";
    $result3p = mysql_query($qrytrans3p);
    while ($row3p = mysql_fetch_array($result3p)){
        $qrytrans = "select id from tbl_ledger where ref_ids = '".$row3p['sno']."' AND ref_type = 'Purchase'";
        $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
        if( mysql_num_rows($rstrans)){

        } else {
            // Insert
            echo $sqlLedger = "INSERT INTO `tbl_ledger`(`ref_ids`, `ref_type`, `name`, `date_sdate`, `mode_invoice`, `ref_no`, `credit`, `debit_payable`, `account_for_remark`, `crdr_cstname`, `company`) 
            VALUES ('".$row3p['sno']."','Purchase','".$row3p['s_type']."','".$row3p['p_date']."','Purchase','".mysql_real_escape_string($row3p['invoice'])."', '".mysql_real_escape_string($row3p['total'])."', '0', '" . mysql_real_escape_string($row3p['remark']) . "','" . mysql_real_escape_string($row3p['vendor']) . "','".$row3p['company']."')";
            //$sqlLedgerRun = mysql_query($sqlLedger, $db) or die(mysql_error($db));
        }
        
        echo "<br>";
    }
    */

    // Expenses
    $qrytrans3p = "select * from emp_expenses where 1 ORDER BY sno LIMIT 0, 5000";
    $result3p = mysql_query($qrytrans3p);
    while ($row3p = mysql_fetch_array($result3p)){
        $qrytrans = "select id from tbl_ledger where ref_ids = '".$row3p['sno']."' AND ref_type = 'Purchase'";
        $rstrans = mysql_query($qrytrans, $db) or die(mysql_error($db));
        if( mysql_num_rows($rstrans)){

        } else {
            // Insert
            echo $sqlLedger = "INSERT INTO `tbl_ledger`(`ref_ids`, `ref_type`, `name`, `date_sdate`, `mode_invoice`, `ref_no`, `credit`, `debit_payable`, `account_for_remark`, `crdr_cstname`, `company`) 
            VALUES ('".$row3p['sno']."','Expenses','".mysql_real_escape_string($row3p['type'])."','".$row3p['date']."','Expenses','".mysql_real_escape_string($row3p['voucher'])."', '".mysql_real_escape_string($row3p['total'])."', '0', '" . mysql_real_escape_string($row3p['remark']) . "','" . mysql_real_escape_string($row3p['emp_name']) . "','".$row3p['company']."')";
            $sqlLedgerRun = mysql_query($sqlLedger, $db) or die(mysql_error($db));

        }
        
        echo "<br>";
    }


}


?>