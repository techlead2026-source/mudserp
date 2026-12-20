<?php
include_once('../config.php');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

mysqli_report(MYSQLI_REPORT_ERROR);

mysqli_autocommit($conn, FALSE);
	$ticket_count = 0;
	
try {

    $qrytrans = "SELECT *
					FROM support_tktdetails
					WHERE company_id = '527'
					  AND contract_status = '0'
					  AND sub_ticket IS NOT NULL
					  AND TRIM(sub_ticket) REGEXP '[A-Za-z]+$'
					ORDER BY tkt_id DESC
					LIMIT 5000;";

    $rstrans = mysqli_query($conn, $qrytrans);

    if (!$rstrans) {
        throw new Exception(mysqli_error($conn));
    }

    while ($row = mysqli_fetch_assoc($rstrans)) {
		$ticket_count++;

        /* ---------------- Ticket ID ---------------- */

        if (!empty($row['sub_ticket'])) {

            if (trim($row['sub_ticket']) == 'A') {
                $sub_ticket = $row['tkt_id'] . $row['sub_ticket'];
            } else {
                $sub_ticket = $row['sub_ticket'];
            }

        } else {

            $sub_ticket = $row['tkt_id'];
        }

        $ticket_id = $row['tkt_id'];

        /* ---------------- Customer ---------------- */

        $qry = "SELECT sno,name
                FROM customer
                WHERE email='".mysqli_real_escape_string($conn,$row['cust_id'])."'
                AND company_id='527'
                LIMIT 1";

        $res = mysqli_query($conn,$qry);

        if(!$res){
            throw new Exception(mysqli_error($conn));
        }

        $customer = mysqli_fetch_assoc($res);

        if(!$customer){

            echo "Customer Not Found : ".$row['cust_id']."<br>";
            continue;
        }

        $customer_name = $customer['name'];

        /* ---------------- Ticket Text ---------------- */

        $tkt_text_val = trim(preg_replace("/[0-9]/", "", $sub_ticket));

        if(empty($tkt_text_val)){

            echo "Invalid Ticket : ".$ticket_id."<br>";
            continue;
        }

        /* ---------------- Contract ---------------- */

        $qry = "SELECT sno,tkt_id
                FROM contract
                WHERE distributor='".mysqli_real_escape_string($conn,$customer_name)."'
                AND sub_contract REGEXP '".mysqli_real_escape_string($conn,$tkt_text_val)."'
                AND company='Muds Management Private Limited'
                ORDER BY sno DESC
                LIMIT 1";

        $res = mysqli_query($conn,$qry);

        if(!$res){
            throw new Exception(mysqli_error($conn));
        }

        $contract = mysqli_fetch_assoc($res);

        if(!$contract){

            echo "Contract Not Found : ".$ticket_id." | ".$customer_name."<br>";
            continue;
        }

        /* Skip if already linked with another ticket */

        if(!empty($contract['tkt_id']) && $contract['tkt_id'] != $ticket_id){

            echo "Already Linked : Contract Ticket ".$contract['tkt_id']."<br>";
            continue;
        }

        /* ---------------- Update Contract ---------------- */

        $qry = "UPDATE contract
                SET
                    tkt_id='".$ticket_id."'
                WHERE sno='".$contract['sno']."'";

        if(!mysqli_query($conn,$qry)){
            throw new Exception(mysqli_error($conn));
        }

        if(mysqli_affected_rows($conn) <= 0){

            echo "Contract Update Failed : ".$ticket_id."<br>";
            continue;
        }

        /* ---------------- Update Ticket ---------------- */

        $qry = "UPDATE support_tktdetails
                SET
                    contract_status='1'
                WHERE tkt_id='".$ticket_id."'";

        if(!mysqli_query($conn,$qry)){
            throw new Exception(mysqli_error($conn));
        }

        echo "Updated Ticket : ".$ticket_id."<br>";
		
		
    }

    mysqli_commit($conn);

    mysqli_autocommit($conn, TRUE);

    echo "<h3 style='color:green'>Transaction Committed Successfully.</h3>";

} catch (Exception $e) {

    mysqli_rollback($conn);

    mysqli_autocommit($conn, TRUE);

    echo "<h3 style='color:red'>Transaction Rolled Back.</h3>";
    echo "<b>Error :</b> ".$e->getMessage();
}
echo "Total ticket = $ticket_count";