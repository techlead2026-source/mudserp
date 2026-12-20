<?php 
include_once('chklogin.php');

if($val == 1){

    $ticket_id = $_REQUEST['ticket_id'];
    
    $created_date = date('Y-m-d');
   $qrytransv = "select * from stage_master_status where cust_id = '".$ticket_id."' and stage2 = 'RTA PENDING' and RTA_Email_Stage2 != '' and Date_of_delivered_Stage2 != ''  ";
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
              );

                  $message =  strtr($get_template['text'],$vars);

                  $subject =  strtr($get_template['subject'],$vars);
                  $to_email = $rowre['RTA_Email_Stage2'];
                  // $to_email = 'saurabdahiya870@gmail.com';
                  // $to_email = 'techsupport1@muds.co.in';
                  $from_email = 'recovery_shares@muds.co.in';
                  $company1 = $_SESSION['company_id'];
                    // leadofy_mail_api('Yjk1MTFiM2JlZGQ0ZGNkYmJlOGY4YzA5ZjJkZmNkYmI=', $subject, $to_email, '1', $message, '#', $company1, $from_email, $company1, $from_email);

                                 $created_date = date('Y-m-d');
     $qrytransv = "INSERT INTO email_history SET ticket_id = '".$ticket ."' , user_id = '".$_SESSION['user_id']."' ,date = '".$created_date."', type = 'RTA PENDING STAGE 2' , status = 'Queued' ,company_id  = '".$_SESSION['company_id']."' , from_email = '".$from_email."', to_email = '".$to_email."' , message = '".$message."', subject = '".$subject."',mail_status = 0";
                    $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));


        }



          visited($_SERVER['REMOTE_ADDR'], 'Support/AMC Dues Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);     

}

?>