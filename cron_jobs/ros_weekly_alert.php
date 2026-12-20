<?php 

	$config_link = $_SERVER['DOCUMENT_ROOT'].'/config.php';
	include($config_link);  
	$company_id = '527';


   $qrytransv = "select * from stage_master_status where stage7 != 'PAYMENT RECEIVED' and stage7 != 'ORIGNAL TICKET'  limit 10";
   $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
    
    while ($rowre = mysql_fetch_assoc($rstransv)){
		
		$qrytransv2 = "select * from support_tktdetails where tkt_id = '" . $rowre['cust_id'] . "'  ";
		$rstransv2 = mysql_query($qrytransv2, $db) or die(mysql_error($db));
		$get_script_name = mysql_fetch_assoc($rstransv2);
		
		if(strlen($get_script_name['sub_ticket'] > 3)){
			$ticket = $get_script_name['sub_ticket'];
		}else{
			$ticket = $get_script_name['tkt_id'].$get_script_name['sub_ticket'];
		}

		
				$to_email = $rowre['cust_email'];
				  
				$qry_customer = "select contact,name from customer where email = '$to_email'";
				$rs_customer = mysql_query($qry_customer, $db) or die(mysql_error($db));
				$customer = mysql_fetch_assoc($rs_customer);
				$mobile = $customer['contact'];
				
				if(empty($rowre['srn_number'])){
					$rowre['srn_number'] = '-';
				}
				
				$wh_message = [];
				$wh_message[] = preg_replace('/\s+/', ' ', $customer['name']);
				$wh_message[] = preg_replace('/\s+/', ' ', $ticket);
				$wh_message[] = preg_replace('/\s+/', ' ', $customer['name']);
				$wh_message[] = preg_replace('/\s+/', ' ', $get_script_name['name_of_script']);
				$wh_message[] = preg_replace('/\s+/', ' ', $rowre['stage1']);
				$wh_message[] = preg_replace('/\s+/', ' ', $rowre['stage2']);
				$wh_message[] = preg_replace('/\s+/', ' ', $rowre['stage3']);
				$wh_message[] = preg_replace('/\s+/', ' ', $rowre['stage4']);
				$wh_message[] = preg_replace('/\s+/', ' ', $rowre['srn_number']);
				$wh_message[] = preg_replace('/\s+/', ' ', $rowre['stage5']);
				$wh_message[] = preg_replace('/\s+/', ' ', $rowre['stage6']);
				$wh_message[] = preg_replace('/\s+/', ' ', $rowre['stage7']);
				$mobile = substr(trim($mobile), -10);
				$template_id = 'rosweeklyupdate';
				$type = '2';
				$count = 1;
				if (preg_match('/^\d{10}$/', $mobile)) {
					echo $mobile;
					echo "<br>";
					$mobile = 7082580811;
					// $mobile = 9179382686;
					send_whatsapp_msg($mobile,$template_id,$type,$wh_message);
					$count++; 
				}
	

        }     


function send_whatsapp_msg($number,$template_id,$type,$message){
	
		$conn = $GLOBALS['conn'];
		$interakt_key = 'Z0NCQzQ4SU5zTEI2YS02WWVQMHRLTnoyUWVtWGgwWjNwMU9pRDVlUzlDSTo=';	
		if($interakt_key){
			$my_date = date("Y-m-d H:i:s");
			
				$msz = "Dear $message[0] ,

						Greetings!!

						Hope you are doing well



						We are writing regarding the running assignment of Recovery of Shares. The purpose of this email is to update you on the status of an assignment.



						CURRENT STAGEWISE STATUS:



						Ticket Id: $message[1]

						Customer Name: $message[2]

						Name of the Company: $message[3]

						Stage I : $message[4]

						StageII : $message[5]

						Stage III : $message[6]

						Stage IV : $message[7]

						SRN : $message[8]

						Stage V : $message[9]

						Stage VI : $message[10]

						Stage VII : $message[11]



						We request you to support our executive for moving up the stages faster."; 

			$source_insert = "INSERT INTO mudsborg.chat_bot(message,type,status,create_message,customer_id,chat_type) VALUES('" . mysqli_real_escape_string($conn, $msz) . "','2','','".$my_date."','".$number."','ROS weekly Update')";
			
			$rs_source_insert = mysqli_query($conn, $source_insert);
			$last_id = mysqli_insert_id($conn);
			 
			$data = array(
			  'name' => $template_id,
			  'languageCode' => 'en',
			  "headerValues" => [
				"http://muds.co.in/wp-content/uploads/2022/02/logo.png"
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
?>