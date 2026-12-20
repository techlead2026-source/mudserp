<?php 
include_once('chklogin.php');

if($val == 1){




    $ticket_id = $_REQUEST['ticket_id'];

    $created_date = date('Y-m-d');
   // $qrytransv = "select * from stage_master_status where stage5 = 'DONE' and stage6  = 'PVER PENDING' and srn_number != '' and rta_email_stage5  != '' and srn_date != '' limit 1,2 ";
   $qrytransv = "select * from stage_master_status where stage5 = 'DONE' and stage6  = 'PVER PENDING' and srn_number != '' and rta_email_stage5  != ''  limit 1,2 ";
                     $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
                     print_r($qrytransv);
      while ($rowre = mysql_fetch_assoc($rstransv)) {
        

 
            // $qrytransv = "INSERT INTO repat_mail SET ticket_id = '".$rowre['cust_id'] ."' , user_id = '".$_SESSION['user_id']."' ,first_time_hit = '".$created_date."',cruent_date = '".$created_date."',stage_master_id = '".$rowre['id']."', template_name = 'RTA PENDING STAGE 2' , company_id  = '".$_SESSION['company_id']."'  ";

      $qrytransv2 = "select * from support_tktdetails where tkt_id = '" . $rowre['cust_id'] . "'  ";
      $rstransv2 = mysql_query($qrytransv2, $db) or die(mysql_error($db));
      $get_script_name = mysql_fetch_assoc($rstransv2);
      if(strlen($get_script_name['sub_ticket'] > 3)){
            $ticket = $get_script_name['sub_ticket'];
      }else{
        $ticket = $get_script_name['tkt_id'].$get_script_name['sub_ticket'];
      }
      $qrytransv = "select * from stage_email_template where template_name = 'PVER PENDING'  ";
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
                '{$Folio_Number_stage5}'        => $rowre['follio_no_stage5'],
                '{$Claimant_Name_stage5}'        => $rowre['Claiment_name_stage5'],
                '{$POD_stage5}'        => $rowre['POD_Stage5'],
                '{$Date_of_Delivered_stage5}'        => $rowre['Date_of_delivered_Stage5'],
                '{$Case_type_stage5}'        => $rowre['Case_Type_Stage5'],
                '{$SRN_Number_stage5}'        => $rowre['srn_number'],
                '{$SRN_Date_stage5}'        => $rowre['srn_date'],
              );

                  $message =  strtr($get_template['text'],$vars);
                  
                  // print_r($message);
                  // die;

                  $subject =  strtr($get_template['subject'],$vars);
                  // $to_email = $rowre['rta_email_stage5'];
                  // $to_email = 'saurabdahiya870@gmail.com';
                  $to_email = 'techsupport1@muds.co.in';
                  $from_email = 'recovery_shares@muds.co.in';
                  $company1 = $_SESSION['company_id'];

                              $qrytransv = "INSERT INTO email_history SET ticket_id = '".$rowre['cust_id'] ."' , user_id = '".$_SESSION['user_id']."' ,date = '".$created_date."', type = 'Rejected SRN' , status = 'Delivered' ,company_id  = '".$_SESSION['company_id']."' , from_email = '".$from_email."', to_email = '".$to_email."' , message = '".$message."'  ";
                    // $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));
                    // print_r($qrytransv);          
                    // die;
                    // die();

                    leadofy_mail_api('Yjk1MTFiM2JlZGQ0ZGNkYmJlOGY4YzA5ZjJkZmNkYmI=', $subject, $to_email, '1', $message, '#', $company1, $from_email, $company1, $from_email);



                    // die;

        }



          visited($_SERVER['REMOTE_ADDR'], 'Support/AMC Dues Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);     

}

?>