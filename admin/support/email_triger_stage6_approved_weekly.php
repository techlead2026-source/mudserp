<?php 
include_once('chklogin.php');

if($val == 1){


  $ticket_id = $_REQUEST['ticket_id'];

   $qrytransv = "select * from stage_master_status where cust_id = '".$ticket_id."' and stage6 = 'APPROVED'  ";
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
               $qrytransv = "select * from stage_email_template where template_name = 'APPROVED'  ";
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
                 '{$srn_date}'        => $rowre['srn_date'],
                '{$POD}'        => $rowre['POD'],
                '{$Date}'        => $rowre['delivered'],
              );

                  $message =  strtr($get_template['text'],$vars);

                  $subject =  strtr($get_template['subject'],$vars);
                  $to_email = $rowre['cust_email'];
                  // $to_email = 'saurabdahiya870@gmail.com';
                  // $to_email = 'techsupport1@muds.co.in';
                  $from_email = 'customercare@muds.co.in';
                  $company1 = $_SESSION['company_id'];
                  
            
                    //   $qrytransv = "INSERT INTO email_history SET ticket_id = '".$rowre['cust_id'] ."' , user_id = '".$_SESSION['user_id']."' ,date = '".date('Y-m-d H:i:s')."', type = 'APPROVED' , status = 'Delivered' ,company_id  = '".$_SESSION['company_id']."' , from_email = '".$from_email."', to_email = '".$to_email."' , message = '".$message."'  ";
                    // $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));



                      $created_date = date('Y-m-d');
                      $qrytransv = "INSERT INTO mudsborg_email_history.email_history SET ticket_id = '".$ticket ."' , user_id = '".$_SESSION['user_id']."' ,date = '".$created_date."', type = 'APPROVED Stage 6' , status = 'Queued' ,company_id  = '".$_SESSION['company_id']."' , from_email = '".$from_email."', to_email = '".$to_email."' , message = '".$message."'  ";
                    $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));



                    // leadofy_mail_api('YmJhYTVjOGQwYjBmMGNlMDEyMTZmNzI0ZTVmN2VkNjU=', $subject, $to_email, '1', $message, '#', $company1, $from_email, $company1, $from_email);
        }



          visited($_SERVER['REMOTE_ADDR'], 'Support/AMC Dues Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);     

}

?>