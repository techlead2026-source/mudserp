<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 mysql_* compat */ 

if(1 == 1){

  
date_default_timezone_set("Asia/Calcutta");

$HOST = "localhost";
$USER = "gsumer";
$PASS = "Kp_Sumer@09876";

($db = mysql_connect($HOST, $USER, $PASS)) or die(mysql_error($db));
mysql_select_db("mudsborg", $db) or die(mysql_error($db));

$servername = "localhost";

//$username = "birkhera";
//$password = "Kp_G00d@210502";
$username = "gsumer";
$password = "Kp_Sumer@09876";
$dbname = "mudsborg";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


    $created_date = date('Y-m-d');
   $qrytransv = "select * from stage_master_status where stage5 = 'RTA PENDING' and rta_email_stage5 != '' and Date_of_delivered_Stage5 != '' ";
                     $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));

      while ($rowre = mysql_fetch_assoc($rstransv)) {

      $qrytransv2 = "select * from support_tktdetails where tkt_id = '" . $rowre['cust_id'] . "'  ";
      $rstransv2 = mysql_query($qrytransv2, $db) or die(mysql_error($db));
      $get_script_name = mysql_fetch_assoc($rstransv2);
      if(strlen($get_script_name['sub_ticket'] > 3)){
            $ticket = $get_script_name['sub_ticket'];
      }else{
        $ticket = $get_script_name['tkt_id'].$get_script_name['sub_ticket'];
      }
      $qrytransv = "select * from stage_email_template where template_name = 'RTA PENDING STAGE 5'  ";
                    $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));
                    $get_template = mysql_fetch_assoc($rstransv1);
               $vars = array(
                '{$ticket_id}'       => $ticket,
                '{$company_name}'        => $get_script_name['name_of_script'],
                '{$stage_status}'        => $rowre['stage'],
                '{$name}'        => $get_script_name['subject'],
                '{$stage_status_1}'        => $rowre['stage1'],
                '{$stage_status_2}'        => $rowre['stage2'],
                '{$stage_status_3}'        => $rowre['stage3'],
                '{$stage_status_4}'        => $rowre['stage4'],
                '{$stage_status_5}'        => $rowre['stage5'],
                '{$stage_status_6}'        => $rowre['stage6'],
                '{$stage_status_7}'        => $rowre['stage7'],
                '{$srn_number}'        => $rowre['srn_number'],
                '{$POD}'        => $rowre['POD'],
                '{$Date}'        => $rowre['delivered'],
                '{$Folio_Number_stage5}'        => $rowre['follio_no_stage5'],
                '{$Claimant_Name_stage5}'        => $rowre['Claiment_name_stage5'],
                '{$POD_stage5}'        => $rowre['POD_Stage5'],
                '{$Date_of_Delivered_stage5}'        => $rowre['Date_of_delivered_Stage5'],
                '{$Case_type_stage5}'        => $rowre['Case_Type_Stage5'],
              );

                  $message =  strtr($get_template['text'],$vars);

                  $subject =  strtr($get_template['subject'],$vars);
                  $to_email = $rowre['rta_email_stage5'];
                  $from_email = 'recovery_shares@muds.co.in';
                  $company1 = $_SESSION['company_id'];
                
                  $qrytransv = "INSERT INTO mudsborg_email_history.email_history SET ticket_id = '".$rowre['cust_id'] ."' , user_id = '".$_SESSION['user_id']."' ,date = '".$created_date."', type = 'RTA PENDING STAGE 5' , status = 'Queued' ,company_id  = '".$_SESSION['company_id']."' , from_email = '".$from_email."', to_email = '".$to_email."' , message = '".$message."', subject = '".$subject."',mail_status = 0";
                    $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));

        }






        // Stage 2 Rta Pending  


         $qrytransv = "select * from stage_master_status where stage2 = 'RTA PENDING' and RTA_Email_Stage2 != '' and Date_of_delivered_Stage2 != ''  ";
                     $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
      while ($rowre = mysql_fetch_assoc($rstransv)) {
      $qrytransv2 = "select * from support_tktdetails where tkt_id = '" . $rowre['cust_id'] . "'  ";
      $rstransv2 = mysql_query($qrytransv2, $db) or die(mysql_error($db));
      $get_script_name = mysql_fetch_assoc($rstransv2);
      if(strlen($get_script_name['sub_ticket'] > 3)){
            $ticket = $get_script_name['sub_ticket'];
      }else{
        $ticket = $get_script_name['tkt_id'].$get_script_name['sub_ticket'];
      }
      $qrytransv = "select * from stage_email_template where template_name = 'RTA PENDING STAGE 2'  ";
                    $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));
                    $get_template = mysql_fetch_assoc($rstransv1);
              // $date = date('Y-m-d');
               $vars = array(
                '{$ticket_id}'       => $ticket,
                '{$company_name}'        => $get_script_name['name_of_script'],
                '{$stage_status}'        => $rowre['stage'],
                '{$name}'        => $get_script_name['subject'],
                '{$stage_status_1}'        => $rowre['stage1'],
                '{$stage_status_2}'        => $rowre['stage2'],
                '{$stage_status_3}'        => $rowre['stage3'],
                '{$stage_status_4}'        => $rowre['stage4'],
                '{$stage_status_5}'        => $rowre['stage5'],
                '{$stage_status_6}'        => $rowre['stage6'],
                '{$stage_status_7}'        => $rowre['stage7'],
                '{$srn_number}'        => $rowre['srn_number'],
                '{$POD}'        => $rowre['POD'],
                '{$Date}'        => $rowre['delivered'],
                '{$Folio_Number_stage2}'        => $rowre['Folio_Number_Stage2'],
                '{$Claimant_Name_stage2}'        => $rowre['Claimant_name'],
                '{$POD_stage2}'        => $rowre['POD_Stage2'],
                '{$Date_of_Delivered_stage2}'        => $rowre['Date_of_delivered_Stage2'],
                '{$Case_type_stage_2}'        => $rowre['Case_Type_Stage2'],
              );

                  $message =  strtr($get_template['text'],$vars);
                  $subject =  strtr($get_template['subject'],$vars);
                  $to_email = $rowre['RTA_Email_Stage2'];
                  $from_email = 'recovery_shares@muds.co.in';
                  $company1 = $_SESSION['company_id'];

                    $qrytransv = "INSERT INTO mudsborg_email_history.email_history SET ticket_id = '".$rowre['cust_id'] ."' , user_id = '".$_SESSION['user_id']."' ,date = '".$created_date."', type = 'RTA PENDING STAGE 2' , status = 'Queued' ,company_id  = '".$_SESSION['company_id']."' , from_email = '".$from_email."', to_email = '".$to_email."' , message = '".$message."', subject = '".$subject."',mail_status = 0";


                    $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));

        }




// Rta Customer Pending         



       // $created_date = date('Y-m-d');
   // $qrytransv = "select * from stage_master_status where stage2 = 'RTA CUSTOMER PENDING' and RTA_Email_Stage2 != '' ";
                     // $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
      // while ($rowre = mysql_fetch_assoc($rstransv)) {
        
      // $qrytransv2 = "select * from support_tktdetails where tkt_id = '" . $rowre['cust_id'] . "'  ";
      // $rstransv2 = mysql_query($qrytransv2, $db) or die(mysql_error($db));
      // $get_script_name = mysql_fetch_assoc($rstransv2);
      // if(strlen($get_script_name['sub_ticket'] > 3)){
            // $ticket = $get_script_name['sub_ticket'];
      // }else{
        // $ticket = $get_script_name['tkt_id'].$get_script_name['sub_ticket'];
      // }
      // $qrytransv = "select * from stage_email_template where template_name = 'RTA Customer Pending'  ";
                    // $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));
                    // $get_template = mysql_fetch_assoc($rstransv1);
               // $date = date('Y-m-d'); ye line pahle se hi comment thi jab ye functional tha tab bhi so jab bhi is code ko active karna ho to is line ko comment kren
               // $vars = array(
                // '{$ticket_id}'       => $ticket,
                // '{$company_name}'        => $get_script_name['name_of_script'],
                // '{$stage_status}'        => $rowre['stage'],
                // '{$name}'        => $get_script_name['subject'],
                // '{$stage_status_1}'        => $rowre['stage1'],
                // '{$stage_status_2}'        => $rowre['stage2'],
                // '{$stage_status_3}'        => $rowre['stage3'],
                // '{$stage_status_4}'        => $rowre['stage4'],
                // '{$stage_status_5}'        => $rowre['stage5'],
                // '{$stage_status_6}'        => $rowre['stage6'],
                // '{$stage_status_7}'        => $rowre['stage7'],
                // '{$srn_number}'        => $rowre['srn_number'],
                // '{$POD}'        => $rowre['POD'],
                // '{$Date}'        => $rowre['delivered'],
                // '{$Folio_Number_stage2}'        => $rowre['Folio_Number_Stage2'],
                // '{$Claimant_Name_stage2}'        => $rowre['Claimant_name'],
                // '{$POD_stage2}'        => $rowre['POD_Stage2'],
                // '{$Date_of_Delivered_stage2}'        => $rowre['Date_of_delivered_Stage2'],
              // );

                  // $message =  strtr($get_template['text'],$vars);
                  // $subject =  strtr($get_template['subject'],$vars);
                  // $to_email = $rowre['RTA_Email_Stage2'];
                  // $from_email = 'recovery_shares@muds.co.in';
                  // $company1 = $_SESSION['company_id'];

                       // $created_date = date('Y-m-d');
                    // $qrytransv = "INSERT INTO mudsborg_email_history.email_history SET ticket_id = '".$rowre['cust_id'] ."' , user_id = '".$_SESSION['user_id']."' ,date = '".$created_date."', type = 'RTA CUSTOMER PENDING' , status = 'Queued' ,company_id  = '".$_SESSION['company_id']."' , from_email = '".$from_email."', to_email = '".$to_email."' , message = '".$message."', subject = '".$subject."',mail_status = 0";
                    // $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));


                    
                 // leadofy_mail_api('Yjk1MTFiM2JlZGQ0ZGNkYmJlOGY4YzA5ZjJkZmNkYmI=', $subject, $to_email, '1', $message, '#', $company1, $from_email, $company1, $from_email); ye line pahle se hi comment thi jab ye functional tha tab bhi so jab bhi is code ko active karna ho to is line ko comment kren



                    

        // }











}

?>