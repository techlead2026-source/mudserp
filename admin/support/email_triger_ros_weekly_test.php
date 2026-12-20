<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 mysql_* compat */ 


error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1); 




function leadofy_mail_api(
    $api_key,
    $subject,
    $emails,
    $type,
    $template,
    $url,
    $sender_name,
    $sender_email,
    $reply_name = "",
    $reply_email = ""
) {   
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "http://bulkmail.smsby2.in/api.html");
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10); // Timeout set to 10 seconds
    $payload = [
        "api_key" => $api_key,
        "subject" => $subject,
        "sender_name" => $sender_name,
        "sender_email" => $sender_email,
        "reply_name" => $reply_name,
        "reply_email" => $reply_email,
        "emails" => $emails,
        "type" => $type,
        "template" => $template,
        "url" => $url,
    ];
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
    $response = curl_exec($ch);
    print_r($response);
    curl_close($ch);
}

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

   // $qrytransv = "select * from stage_master_status where stage7 != 'PAYMENT RECEIVED' and stage7 != 'ORIGNAL TICKET' limit 8454,10055    ";
   $qrytransv = "select * from stage_master_status where stage7 != 'PAYMENT RECEIVED' and stage7 != 'ORIGNAL TICKET' and company_id='527' limit 1";
   $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
    
    // die;
    while ($rowre = mysql_fetch_assoc($rstransv)) {

    // print_r($rowre);
 
      	// die;
      
          // $qrytransv2 = "select * from support_tktdetails where tkt_id = '" . $rowre['cust_id'] . "'  ";
          $qrytransv2 = "select * from support_tktdetails where tkt_id = '" . $rowre['cust_id'] . "'  ";
      $rstransv2 = mysql_query($qrytransv2, $db) or die(mysql_error($db));
      $get_script_name = mysql_fetch_assoc($rstransv2); 
              if(strlen($get_script_name['sub_ticket'] > 3)){

				$ticket = $get_script_name['sub_ticket'];
				      }else{
				        $ticket = $get_script_name['tkt_id'].$get_script_name['sub_ticket'];
				      }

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
              );

                  $message =  strtr($get_template['text'],$vars);

                  $subject =  strtr($get_template['subject'],$vars);
                  $to_email = $rowre['cust_email'];



                  // $to_email = 'saurabdahiya870@gmail.com';
                  // $to_email = 'techsupport1@muds.co.in';
                  $to_email = 'sanyokta@borgerp.com';
                  $to_email = 'shweta@muds.co.in';
                  $from_email = 'customercare@muds.co.in';
                  $company1 = "MUDS MANAGEMENT";

                      $created_date = date('Y-m-d'); 
                      // $qrytransv = "INSERT INTO mudsborg_email_history.email_history_new SET ticket_id = '".$rowre['cust_id'] ."' , user_id = '".$_SESSION['user_id']."' ,date = '".$created_date."', type = 'ROS weekly Update' , status = 'Queued' ,company_id  = '527' , from_email = '".$from_email."', to_email = '".$to_email."' , message = '".$message."', subject = '".$subject."',mail_status = 0";
                    // $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));
	print_r($message);

                    $response = leadofy_mail_api('M2QwYjBjZTc5ZmM0ZDI0YTZjYjc3ZWJmMzYyMjIwZDg=', $subject, $to_email, '1', $message, '#', $company1, $from_email, $company1, $from_email);
					print_r($response);
					echo "Successs";
                    // leadofy_mail_api('YmJhYTVjOGQwYjBmMGNlMDEyMTZmNzI0ZTVmN2VkNjU=', $subject, $to_email, '1', $message, '#', $company1, $from_email, $company1, $from_email);
        }



          // visited($_SERVER['REMOTE_ADDR'], 'Support/AMC Dues Added', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);     


?>