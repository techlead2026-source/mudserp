<?php 

include_once('../config.php');

// $tkt_ids = [];

// $qry_tktde = "SELECT DISTINCT(ticket_id) 
              // FROM bank_trans_with_ticket 
              // WHERE company_id = '527' 
              // AND ticket_id != 'array'";

// $rs_tkt = mysqli_query($conn,$qry_tktde);

// while($row_tkt = mysqli_fetch_assoc($rs_tkt)){
    
    // $tkt_ids[] = trim($row_tkt['ticket_id']);
// }


// $qry_tktde1 = "SELECT DISTINCT(ticket_id) 
               // FROM bank_trans_with_ticket_split 
               // WHERE company_id = '527'";

// $rs_tkt1 = mysqli_query($conn,$qry_tktde1);

// while($row_tkt1 = mysqli_fetch_assoc($rs_tkt1)){
    
    // $tkt_ids[] = trim($row_tkt1['ticket_id']);
// }


// $unique_tktids = array_unique($tkt_ids);


// $unique_tktids = array_filter($unique_tktids);



// foreach($unique_tktids as $ticket_no){

    // if(substr($ticket_no, -2) == ' A'){

        // $parts = explode(' ', $ticket_no);

        // $tkt_id = trim($parts[0]);
        // $sub_ticket = ' '.trim($parts[1]);

        // $qry_supporttkt = "
            // SELECT cust_id 
            // FROM support_tktdetails 
            // WHERE tkt_id = '".$tkt_id."'
            // AND sub_ticket = '".$sub_ticket."'
            // AND company_id ='".$_SESSION['company_id']."'
        // ";

    // }else{

        // $qry_supporttkt = "
            // SELECT cust_id 
            // FROM support_tktdetails 
            // WHERE sub_ticket = '".$ticket_no."'
            // AND company_id ='".$_SESSION['company_id']."'
        // ";
    // }

    // $rs_tkt = mysqli_query($conn,$qry_supporttkt);

    // if(mysqli_num_rows($rs_tkt) == 0){
        // continue;
    // }

    // $row_tkt = mysqli_fetch_assoc($rs_tkt);

    // $email = $row_tkt['cust_id'];

    // $qry_cust = "SELECT * 
                 // FROM customer 
                 // WHERE email = '$email' 
                 // AND company_id ='".$_SESSION['company_id']."'";

    // $rs_cust = mysqli_query($conn,$qry_cust);

    // if(mysqli_num_rows($rs_cust) == 0){
        // continue;
    // }

    // $row_cust = mysqli_fetch_assoc($rs_cust);

    // $email = $row_cust['email'];
    // $contact = $row_cust['contact'];

   
    // $qry_lead = "SELECT * 
                 // FROM lead_info 
                 // WHERE email = '$email' 
                 // AND contact = '$contact' AND status = 'Agreement Prepared'
                 // LIMIT 1";

    // $rs_lead = mysqli_query($conn,$qry_lead);

    // if(mysqli_num_rows($rs_lead) == 0){
        // continue;
    // }

    // $row_lead = mysqli_fetch_assoc($rs_lead);

    // $lead_sno = $row_lead['sno'];
    // $status = $row_lead['status'];

    
    // if($status == 'Payment Received'){
        // continue;
    // }


    // $qry_update = "UPDATE lead_info 
                   // SET status = 'Payment Received' 
                   // WHERE sno ='$lead_sno'";

    // mysqli_query($conn,$qry_update);

  
    // $qry_check = "SELECT sno 
                  // FROM lead_logs_trans 
                  // WHERE lead_id = '".$lead_sno."' 
                  // AND visits = 'Payment Received'
                  // LIMIT 1";

    // $rs_check = mysqli_query($conn, $qry_check);

    // if(mysqli_num_rows($rs_check) == 0){

        // $cnt_log = "Lead status has been updated from ".$status." to Payment Received";

        // $qryupdt1 = "INSERT INTO lead_logs_trans 
            // (visits, lead_id, user_id, comment, company) 
            // VALUES (
                // 'Payment Received',
                // '".$lead_sno."',
                // '".$_SESSION['user_id']."',
                // '".$cnt_log."',
                // '".$_SESSION['company']."'
            // )";

        // mysqli_query($conn, $qryupdt1);
    // }

    // echo "Updated Lead : ".$lead_sno." <br>";
// }


$qry ="UPDATE lead_info 
SET status = 'Payment Received'
WHERE sno IN (
    SELECT lead_id
    FROM lead_logs_trans
    WHERE comment LIKE '%Lead status has been updated from Payment Received to Repeat New Lead%'
    AND DATE(date) = '2026-05-29'
)";
mysqli_query($conn,$qry);
?>