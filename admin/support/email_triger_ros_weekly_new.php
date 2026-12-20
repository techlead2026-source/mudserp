<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 mysql_* compat */ 





//die;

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

// die;




   

   $qrytransv = "select * from stage_master_status where stage7 != 'PAYMENT RECEIVED' and stage7 != 'ORIGNAL TICKET' and company_id='527'";
   $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
    // print_r($qrytransv);
    // die;
    
    while ($rowre = mysql_fetch_assoc($rstransv)) {


      	// die;
		
      

         $qrytransv2 = "
    SELECT * 
    FROM support_tktdetails 
    WHERE tkt_id = '" . $rowre['cust_id'] . "'
    AND TRIM(assign_to) != 'MUDSEX010'
    AND TRIM(assign_to) != 'Not Assigned'
    AND TRIM(assign_to) != ''
    AND assign_to IS NOT NULL
";

$rstransv2 = mysql_query($qrytransv2, $db) or die(mysql_error($db));
if (mysql_num_rows($rstransv2) == 0) {
    continue;
}

      $get_script_name = mysql_fetch_assoc($rstransv2); 
              if(strlen($get_script_name['sub_ticket'] > 3)){

				$ticket = $get_script_name['sub_ticket'];
				      }else{
				        $ticket = $get_script_name['tkt_id'].$get_script_name['sub_ticket'];
				      }
					  
					  
					   $assign_to = $get_script_name['assign_to'];
					  
					  $qry_user = "select display_username,email,ivr_mobile from user where userid='$assign_to' AND company_id='527'";
					  $rs_user = mysql_query($qry_user,$db);
					  $row_user = mysql_fetch_assoc($rs_user);
					  
					   $name = $row_user['display_username'];
					  $email = $row_user['email'];
					  $ivr_mobile = $row_user['ivr_mobile'];

      $qrytransv = "select * from stage_email_template where template_name = 'ROS weekly Update'  ";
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
				
				'{$RM_Name}'        => $name,
                '{$RM_Email}'        => $email,
                '{$RM_Contact}'        => $ivr_mobile,
              );

                  $message =  strtr($get_template['text'],$vars);

                  $subject =  strtr($get_template['subject'],$vars);
                  $to_email = $rowre['cust_email'];



                  // $to_email = 'saurabdahiya870@gmail.com';
                  // $to_email = 'techsupport1@muds.co.in';
                  $from_email = 'customercare@muds.co.in';
                  $company1 = $_SESSION['company_id'];

                      $created_date = date('Y-m-d'); 
                      $qrytransv = "INSERT INTO mudsborg_email_history.email_history_new SET ticket_id = '".$rowre['cust_id'] ."' , user_id = '".$_SESSION['user_id']."' ,date = '".$created_date."', type = 'ROS weekly Update' , status = 'Queued' ,company_id  = '527' , from_email = '".$from_email."', to_email = '".$to_email."' , message = '".$message."', subject = '".$subject."',mail_status = 0";
                    $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));
	
// echo "Successs";
                    // leadofy_mail_api('Yjk1MTFiM2JlZGQ0ZGNkYmJlOGY4YzA5ZjJkZmNkYmI=', $subject, $to_email, '1', $message, '#', $company1, $from_email, $company1, $from_email);
                    // leadofy_mail_api('YmJhYTVjOGQwYjBmMGNlMDEyMTZmNzI0ZTVmN2VkNjU=', $subject, $to_email, '1', $message, '#', $company1, $from_email, $company1, $from_email);
        }



          // visited($_SERVER['REMOTE_ADDR'], 'Support/AMC Dues Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);     


?>