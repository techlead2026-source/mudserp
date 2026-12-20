<?php 
echo "string"; die;
die;
$config_link = $_SERVER['DOCUMENT_ROOT'].'/config.php';
include($config_link);   
echo "string"; die;
die; 


$company_id = '527';
$cru_date = date("Y-m-d");

$tbl_cp_history = "SELECT * from tbl_cp_history where page_type='send_cp_alert' and send_date='$cru_date'";  
$cp_count_today= mysqli_query($conn,$tbl_cp_history); 
if(mysqli_num_rows($cp_count_today)>0){
	exit;
}

$qry_cp15 = "SELECT * FROM `stage_email_template` where sno ='29'";
			$rs_cp15 	= mysqli_query($conn,$qry_cp15);
			$rowre_cp15 = mysqli_fetch_assoc($rs_cp15);
			
			$subject = $rowre_cp15['subject'];
			$message3 = $rowre_cp15['text'];
			$sender_email = $rowre_cp15['sender_email'];



function send_whatsapp_msg($number,$template_id,$type,$message) { 
	// return true;
		$conn = $GLOBALS['conn'];
		// $qry = "SELECT intract_key FROM whatsapp_key";
		// $qra_rs= mysqli_query($conn,$qry);
		// $getintkey= mysqli_fetch_assoc($qra_rs);
		$interakt_key = 'Z0NCQzQ4SU5zTEI2YS02WWVQMHRLTnoyUWVtWGgwWjNwMU9pRDVlUzlDSTo=';
		
		if($interakt_key){
			
			$my_date = date("Y-m-d H:i:s");
			
					$msz = "Dear $message[0],
					
					Ticket ID : $message[1] 
					Company Name: $message[2]

					Greetings of the day!!

					We would like to inform you that there are few documents pending on Stage ** $message[3] from your end.

					Document Pending List: $message[4]

					Therefore you are requested to arrange the Document to expedite the process.

					Thanks & Regards,
					Customer Care Team,
					MUDS Management Pvt.Ltd.";    


			  $source_insert = "INSERT INTO mudsborg.chat_bot(message,type,status,create_message,customer_id,chat_type) VALUES('" . mysqli_real_escape_string($conn, $msz) . "','2','','".$my_date."','".$number."','CUSTOMER PENDING')";
			$rs_source_insert = mysqli_query($conn, $source_insert);
			 $last_id = mysqli_insert_id($conn);
			 
			$data = array(
			  'name' => $template_id,
			  'languageCode' => 'en',
			  "headerValues" => [
				"https://muds.co.in/wp-content/uploads/2022/02/logo.png"
			  ],
			  'bodyValues' => 
				$message
			  
			);
			$data = array(
			  'countryCode' => '+91',
			  'phoneNumber' => $number,
			  'callbackData' => '',
			  'type' => 'Template', 
			  'template' => $data
			);
			$payload = json_encode($data);

			$ch = curl_init('https://api.interakt.ai/v1/public/message/');
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLINFO_HEADER_OUT, true);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
			$header_data = array(
			  'Accept: application/json',
			  'Authorization: Basic '.$interakt_key
			);
			curl_setopt($ch, CURLOPT_HTTPHEADER, $header_data);
			$response = curl_exec($ch);
			// print_r($response); die;  
			$err = curl_error($ch);
			if ($err) {
			  echo "cURL Error #:" . $err;
			  return;
			} else {
			   $response_message = $response;
			}

			$d = array(
			  "name" => 'test',
			  "email" => ""
			);
			$dat = array(
			  "phoneNumber" => $number,
			  "countryCode" => "+91",
			  "traits" => $d,
			  "tags" => ["Muds"]
			);

			$payload = json_encode($dat);

			$ch = curl_init('https://api.interakt.ai/v1/public/track/users/');
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLINFO_HEADER_OUT, true);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
			$header_data = array(
			  'Accept: application/json',
			  'Authorization: Basic '.$interakt_key
			);
			curl_setopt($ch, CURLOPT_HTTPHEADER, $header_data);
			$response = curl_exec($ch);
			$err = curl_error($ch);
			if ($err) {
			  echo "cURL Error #:" . $err;
			} else {
			   $response;
			}
			
			$update_query = "UPDATE mudsborg.chat_bot 
							 SET response = '" . mysqli_real_escape_string($conn, $response_message) . "'
							 WHERE id = $last_id";

			$rs_update = mysqli_query($conn, $update_query);

		}
	}   
	
	
	
	$current_day = date('l');                                          
	//$current_day = 'Wednesday';        

	$stages_to_query = [];
	if ($current_day === 'Friday') {
		$stages_to_query = ['stage1', 'stage4', 'stage5'];
	} elseif ($current_day === 'Wednesday') {
		$stages_to_query = ['stage2'];
	} elseif ($current_day === 'Thursday') {
		$stages_to_query = ['stage3'];
	}


	if (empty($stages_to_query)) {
		echo "No stages to process today.";
		exit;
	}

	$stages_conditions = array_map(function ($stage) {
		return "stage_master_status.$stage = 'CUSTOMER PENDING'";
	}, $stages_to_query); 
	$where_clause = implode(' OR ', $stages_conditions);  

      
// $qrytrans = "SELECT stage1,stage2,stage3,stage4,stage5,cust_id,Documents_Pending_Stage1,stage_2_pending,stage_3_pending,stage_4_pending,stage_5_pending FROM stage_master_status 
             // WHERE stage1 = 'CUSTOMER PENDING' 
             // OR stage2 = 'CUSTOMER PENDING' 
             // OR stage3 = 'CUSTOMER PENDING' 
             // OR stage4 = 'CUSTOMER PENDING' 
             // OR stage5 = 'CUSTOMER PENDING' 
             // ORDER BY id desc limit 20";  

 $select_stage= implode(',',$stages_to_query);

 // echo $qrytrans = "SELECT $select_stage,cust_id,Documents_Pending_Stage1,stage_2_pending,stage_3_pending,stage_4_pending,stage_5_pending FROM stage_master_status 
             // WHERE $where_clause and company_id='527' limit 4";  die;     


 $qrytrans = "
    SELECT 
        $select_stage,
        stage_master_status.cust_id AS stage_customer_id,
        stage_master_status.Documents_Pending_Stage1,
        stage_master_status.stage_2_pending,
        stage_master_status.stage_3_pending,
        stage_master_status.stage_4_pending,
        stage_master_status.stage_5_pending,
        support_tktdetails.*,support_tktdetails.cust_id AS ticket_customer_id
    FROM 
        stage_master_status
    INNER JOIN 
        support_tktdetails 
    ON 
        support_tktdetails.tkt_id = stage_master_status.cust_id
    WHERE 
        $where_clause and stage_master_status.company_id='527' 
        
   
"; 

		  	 

$rstrans = mysqli_query($conn, $qrytrans) or die(mysqli_error($conn));  
// echo mysqli_num_rows($rstrans);  die;              
if ($rstrans && mysqli_num_rows($rstrans) > 0) {
	
	 // $count=1;
    while ($rowtrans = mysqli_fetch_assoc($rstrans)) {
		// print_r($rowtrans);  
		 // echo $count++;
        // Fetching ticket details
        $cus = "WHERE tkt_id='" . $rowtrans['stage_customer_id'] . "'";
         $qry_name = "SELECT * FROM support_tktdetails $cus"; 
	
        $rs_name = mysqli_query($conn, $qry_name);
        $row_name = mysqli_fetch_assoc($rs_name);

        // Dynamically determine ticket ID based on sub_ticket
        if ($row_name['sub_ticket']) {
            if ($row_name['sub_ticket'] == ' A') {
                $tkt_id = $row_name['tkt_id'] . $row_name['sub_ticket'];
            } else {
                $tkt_id = $row_name['sub_ticket'];
            }
        } else {
            $tkt_id = $row_name['tkt_id'];
        }

        // Fetching customer details
        $cus1 = "WHERE email='" . $row_name['cust_id'] . "' and company_id='527' order by sno desc limit 1";
       $qry_name1 = "SELECT * FROM customer $cus1";
        $rs_name1 = mysqli_query($conn, $qry_name1);
        $row_name1 = mysqli_fetch_assoc($rs_name1);
        $customer_name = $row_name1['name'];
        $to_email = $row_name1['email'];
        $contact = $row_name1['contact'];
		
	 // print_r($contact); die;

        // Fetching stage data
        $sql_ticket = "SELECT * FROM stage_master_status WHERE cust_id = '" . $row_name['tkt_id'] . "'";
        $data = mysqli_query($conn, $sql_ticket);
        $row_stage_get = mysqli_fetch_assoc($data);

        // Fetching document pending data for all stages
         $Documents_Pending_Stage1 = $row_stage_get['Documents_Pending_Stage1'];
        $Documents_Pending_Stage2 = $row_stage_get['stage_2_pending'];
        $Documents_Pending_Stage3 = $row_stage_get['stage_3_pending'];
       $Documents_Pending_Stage4 = $row_stage_get['stage_4_pending'];
       $Documents_Pending_Stage5 = $row_stage_get['stage_5_pending'];    

        // Check for each stage and send WhatsApp message accordingly
        $qry_chk = "SELECT * FROM whatsapp_template WHERE type = 'customer_pending' AND company_id = '" . $company_id . "'";
        $rs_chk = mysqli_query($conn, $qry_chk) or die(mysqli_error($conn));
        $row_chk = mysqli_fetch_assoc($rs_chk);
        $type = $row_chk['type']; 
        $messages = trim($row_chk['content']);
        $template_name = $row_chk['template_name'];

      //  $mobile = $contact;    
  // $mobile = 9896788759;     
//$mobile = 8273626984;                          
  $mobile = trim($contact);                             

      if(isset($rowtrans['stage1'])){
        if ($Documents_Pending_Stage1 && $rowtrans['stage1']=='CUSTOMER PENDING') {
			
			// echo "stage1<br>";
            $messages = [$customer_name,$tkt_id,$row_name['name_of_script'], '1', $Documents_Pending_Stage1];
            send_whatsapp_msg($mobile, $template_name, $type, $messages);
			
			$subject = str_replace(
			array('{Ticket ID}', '{Company Name}'),
			array($tkt_id, $row_name['name_of_script']),
			$subject
		);
			
		
			$replace = array(
				'{Client Name}'           => $customer_name,
				'{Ticket ID}'             => $tkt_id,
				'{Company Name}'          => $row_name['name_of_script'],
				'{Stage No.}'             => '1',
				'{Pending Document List}' => $Documents_Pending_Stage1
			);

			$message3 = str_replace(
				array_keys($replace),
				array_values($replace),
				$message3
			);
		



			$from_email = $sender_email;
				$created_date = date('Y-m-d'); 
                      $qrytransv = "INSERT INTO mudsborg_email_history.email_history SET ticket_id = '".$tkt_id ."' , user_id = '".$_SESSION['user_id']."' ,date = '".$created_date."', type = 'CUSTOMER PENDING Alert Stage1' , status = 'Queued' ,company_id  = '527' , from_email = '".$from_email."', to_email = '".$to_email."' , message = '".$message3."', subject = '".$subject."',mail_status = 0";
                    $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));
			
        } 
	  }
	  if(isset($rowtrans['stage2'])){
        if ($Documents_Pending_Stage2 && $rowtrans['stage2']=='CUSTOMER PENDING') {
			// echo "stage2<br>";
            $messages = [$customer_name, $tkt_id,$row_name['name_of_script'],'2', $Documents_Pending_Stage2];
           send_whatsapp_msg($mobile, $template_name, $type, $messages);
		   
	$subject = str_replace(
			array('{Ticket ID}', '{Company Name}'),
			array($tkt_id, $row_name['name_of_script']),
			$subject
		);
			
		
			$replace = array(
				'{Client Name}'           => $customer_name,
				'{Ticket ID}'             => $tkt_id,
				'{Company Name}'          => $row_name['name_of_script'],
				'{Stage No.}'             => '2',
				'{Pending Document List}' => $Documents_Pending_Stage2
			);

			$message3 = str_replace(
				array_keys($replace),
				array_values($replace),
				$message3
			);
		



			$from_email = $sender_email;
				$created_date = date('Y-m-d'); 
                      $qrytransv = "INSERT INTO mudsborg_email_history.email_history SET ticket_id = '".$tkt_id ."' , user_id = '".$_SESSION['user_id']."' ,date = '".$created_date."', type = 'CUSTOMER PENDING Alert Stage2' , status = 'Queued' ,company_id  = '527' , from_email = '".$from_email."', to_email = '".$to_email."' , message = '".$message3."', subject = '".$subject."',mail_status = 0";
                    $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));
			
        }
	  }
	  
	  if(isset($rowtrans['stage3'])){
         if  ($Documents_Pending_Stage3 && $rowtrans['stage3']=='CUSTOMER PENDING') {
			// echo "stage3<br>";
            $messages = [$customer_name, $tkt_id,$row_name['name_of_script'],'3', $Documents_Pending_Stage3];
             send_whatsapp_msg($mobile, $template_name, $type, $messages);
			 
			 $subject = str_replace(
			array('{Ticket ID}', '{Company Name}'),
			array($tkt_id, $row_name['name_of_script']),
			$subject
		);
			
		
			$replace = array(
				'{Client Name}'           => $customer_name,
				'{Ticket ID}'             => $tkt_id,
				'{Company Name}'          => $row_name['name_of_script'],
				'{Stage No.}'             => '3',
				'{Pending Document List}' => $Documents_Pending_Stage3
			);

			$message3 = str_replace(
				array_keys($replace),
				array_values($replace),
				$message3
			);
		



			$from_email = $sender_email;
				$created_date = date('Y-m-d'); 
                      $qrytransv = "INSERT INTO mudsborg_email_history.email_history SET ticket_id = '".$tkt_id ."' , user_id = '".$_SESSION['user_id']."' ,date = '".$created_date."', type = 'CUSTOMER PENDING Alert Stage3' , status = 'Queued' ,company_id  = '527' , from_email = '".$from_email."', to_email = '".$to_email."' , message = '".$message3."', subject = '".$subject."',mail_status = 0";
                    $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));
			
        }
	  }
	  
	  if(isset($rowtrans['stage4'])){
         if  ($Documents_Pending_Stage4 && $rowtrans['stage4']=='CUSTOMER PENDING') {
			// echo "stage4<br>";
            $messages = [$customer_name,$tkt_id,$row_name['name_of_script'], '4', $Documents_Pending_Stage4];
             send_whatsapp_msg($mobile, $template_name, $type, $messages);
			 
			  $subject = str_replace(
			array('{Ticket ID}', '{Company Name}'),
			array($tkt_id, $row_name['name_of_script']),
			$subject
		);
			
		
			$replace = array(
				'{Client Name}'           => $customer_name,
				'{Ticket ID}'             => $tkt_id,
				'{Company Name}'          => $row_name['name_of_script'],
				'{Stage No.}'             => '4',
				'{Pending Document List}' => $Documents_Pending_Stage4
			);

			$message3 = str_replace(
				array_keys($replace),
				array_values($replace),
				$message3
			);
		



			$from_email = $sender_email;
				$created_date = date('Y-m-d'); 
                      $qrytransv = "INSERT INTO mudsborg_email_history.email_history SET ticket_id = '".$tkt_id ."' , user_id = '".$_SESSION['user_id']."' ,date = '".$created_date."', type = 'CUSTOMER PENDING Alert Stage4' , status = 'Queued' ,company_id  = '527' , from_email = '".$from_email."', to_email = '".$to_email."' , message = '".$message3."', subject = '".$subject."',mail_status = 0";
                    $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));
			
        }
	  }
	  
	  if(isset($rowtrans['stage5'])){
         if  ($Documents_Pending_Stage5 && $rowtrans['stage5']=='CUSTOMER PENDING') {
			// echo "stage5<br>";
            $messages = [$customer_name, $tkt_id,$row_name['name_of_script'],'5', $Documents_Pending_Stage5];
             send_whatsapp_msg($mobile, $template_name, $type, $messages); 

	 $subject = str_replace(
				array('{Ticket ID}', '{Company Name}'),
				array($tkt_id, $row_name['name_of_script']),
				$subject
			);
			
		
			$replace = array(
				'{Client Name}'           => $customer_name,
				'{Ticket ID}'             => $tkt_id,
				'{Company Name}'          => $row_name['name_of_script'],
				'{Stage No.}'             => '5',
				'{Pending Document List}' => $Documents_Pending_Stage5
			);

			$message3 = str_replace(
				array_keys($replace),
				array_values($replace),
				$message3
			);
		



			$from_email = $sender_email;
				$created_date = date('Y-m-d'); 
                      $qrytransv = "INSERT INTO mudsborg_email_history.email_history SET ticket_id = '".$tkt_id ."' , user_id = '".$_SESSION['user_id']."' ,date = '".$created_date."', type = 'CUSTOMER PENDING Alert Stage5' , status = 'Queued' ,company_id  = '527' , from_email = '".$from_email."', to_email = '".$to_email."' , message = '".$message3."', subject = '".$subject."',mail_status = 0";
                    $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));				 			 
			
        }
	  }
	  
	  
	 
		
    }
	
	 $insert_history = "INSERT INTO tbl_cp_history (page_type, send_date) VALUES ('send_cp_alert', '$cru_date')";
        mysqli_query($conn, $insert_history); 
		
} else {
	echo "No records found!";  
}
?>


	
	
 
	
	