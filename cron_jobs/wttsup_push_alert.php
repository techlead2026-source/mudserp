<?php  require_once __DIR__.'/../mysql_compat.php'; /* PHP8 helpers */

include_once('../config.php');
	mysqli_set_charset($conn, 'utf8mb4'); 
	
	 $current_time = date('H:i'); 
	 
	 
	 
	 $check = mysqli_query($conn, "SELECT push_wttsup, company_id, company FROM user WHERE level='admin' AND push_wttsup='Yes'") or die(mysqli_error());
						while ($info = mysqli_fetch_assoc($check)) {
    $company_id = $info['company_id'];
		$todays_date = date('Y-m-d'); 
     $qry_camp = "SELECT * FROM tbl_wttsup_campaigns WHERE company_id='$company_id' AND campaign_type='Repeat' AND end_date >= '$todays_date'"; 
    $rs_camp = mysqli_query($conn, $qry_camp);
    while ($row_cam = mysqli_fetch_assoc($rs_camp)) {
        $qry_lead_alert = "SELECT * FROM lead_repeat_campaign 
                           WHERE company_id='$company_id' and camp_id='".$row_cam['id']."' 
                           ORDER BY id DESC LIMIT 1";
        $rs_lead_alert = mysqli_query($conn, $qry_lead_alert);
        $row_lead_alert = mysqli_fetch_assoc($rs_lead_alert);

        $send_alert = 0;
        $today = date('Y-m-d'); 

        if (empty($row_lead_alert)) {
             $run_today = $row_cam['run_today'];
             $create_date = date('Y-m-d', strtotime($row_cam['created_at']));
			 $trigger_time = date('H:i', strtotime($row_cam['trigger_time']));
			$days = $row_cam['days'];
			   $next_alert_date = date('Y-m-d', strtotime("$create_date +$days days"));
			   if($run_today==$today && $current_time >= $trigger_time){ 
				   // echo "yes runs"; die; 
				 $send_alert = 1;   
			   }
			    else if($next_alert_date == $today && $current_time >= $trigger_time) {
				$send_alert = 1; 
			}
			else {
        $send_alert = 0;
			} 
    
        } 
		
		else {
            $last_alert_date = $row_lead_alert['date'];
            $days = $row_cam['days'];
$trigger_time = date('H:i', strtotime($row_cam['trigger_time']));
            $calculated_date = date('Y-m-d', strtotime("$last_alert_date +$days days"));

         if ($calculated_date <= $today && $current_time >= $trigger_time) {

    // same day duplicate wa rokne ke liye
    if ($last_alert_date != $today) {
        $send_alert = 1;
    }
}
        }
		
		


        if ($send_alert == 1) {
// echo "string"; die;			
            
			$qry_insert_lead_alert= "INSERT INTO lead_repeat_campaign set camp_id='".$row_cam['id']."',campaign_type='Repeat',company_id='".$info['company_id']."',date='".date('Y-m-d')."'";
				mysqli_query($conn,$qry_insert_lead_alert); 
				
				
				 $qry_fetc_temp = "SELECT * FROM tbl_wttsup_automation_template WHERE id='" . mysqli_real_escape_string($conn, $row_cam['temp_id']) . "'";
    $rs_temp = mysqli_query($conn, $qry_fetc_temp);
    $row_temp = mysqli_fetch_assoc($rs_temp);
	
				
				
		
		
		
						$statuses_raw = $row_cam['lead_status_for_repeat'];
$statuses_arr = array_map('trim', explode(',', $statuses_raw));

$status_in_parts = [];   
$extra_blank_check = false;

foreach ($statuses_arr as $status) {
    if ($status === 'None') {
        $extra_blank_check = true;
    } else {
        $status_in_parts[] = "'" . mysqli_real_escape_string($conn, $status) . "'";
    }
}

$where_clause = "";

if (!empty($status_in_parts)) {
    $where_clause .= "status IN (" . implode(',', $status_in_parts) . ")";
}

if ($extra_blank_check) {
    if ($where_clause != "") {
        $where_clause .= " OR ";
    }
    $where_clause .= "(status IS NULL OR status = '')";
}

				
				 
				 $k_lead_qry = "SELECT * FROM lead_info 
         WHERE ($where_clause) AND product_s = '".mysqli_real_escape_string($conn,$row_cam['category'])."' 
		 AND FIND_IN_SET(product, '".mysqli_real_escape_string($conn,$row_cam['product'])."')
        AND company='".$info['company']."'";
    
    $k_lead_rs = mysqli_query($conn, $k_lead_qry) or die(mysqli_error($conn));
	while ($rowlead_k = mysqli_fetch_assoc($k_lead_rs)) {
		
		
   $template_vars = array(
    'lead_name'         => isset($rowlead_k['person_name']) ? $rowlead_k['person_name'] : '',
    'product_category' => isset($rowlead_k['product_s']) ? $rowlead_k['product_s'] : '',
    'product_service'  => isset($rowlead_k['product']) ? $rowlead_k['product'] : '',
    'lead_source'      => isset($rowlead_k['source']) ? $rowlead_k['source'] : '',
    'lead_status'      => isset($rowlead_k['status']) ? $rowlead_k['status'] : ''
);
$template_vars_json = json_encode($template_vars);

	$template_name =  $row_temp['name'];
	$mobile = $rowlead_k['contact'];             
	          
	      

	   
	 
// echo $message;	
	
	$source_insert = "INSERT INTO mudsborg_ps_alert.chat_bot_queue (message, type, status, create_message, customer_id, chat_type, company_id,	whatsapp_type,user_name) 
                              VALUES ('" . mysqli_real_escape_string($conn, $template_vars_json) . "', '2', 1, '".date("Y-m-d H:i:s")."', '".$mobile."', '".$row_cam['id']."', '".$info['company_id']."','interakt_whatsapp','$template_name')";
            $rs_source_insert = mysqli_query($conn, $source_insert);

   
}
 
            
        }
    }
}




//retarget ke liye hain ye
// Get all companies with push_wttsup enabled
$current_time_rtg = date('H:i');

$companies_rtg = mysqli_query($conn, "SELECT push_wttsup, company_id, company FROM user WHERE level='admin' AND push_wttsup='Yes'") or die(mysqli_error());

while ($company_info_rtg = mysqli_fetch_assoc($companies_rtg)) {
    $company_id_rtg = $company_info_rtg['company_id'];
    $company_name_rtg = $company_info_rtg['company'];
    $today_date_rtg = date('Y-m-d');

    $campaigns_rtg = "SELECT * FROM tbl_wttsup_campaigns WHERE company_id='$company_id_rtg' AND campaign_type='Retarget' AND end_date >= '$today_date_rtg'";
    $campaigns_result_rtg = mysqli_query($conn, $campaigns_rtg);

    while ($campaign_row_rtg = mysqli_fetch_assoc($campaigns_result_rtg)) {

        $statuses_raw_rtg = $campaign_row_rtg['lead_status_for_repeat'];
        $statuses_array_rtg = array_map('trim', explode(',', $statuses_raw_rtg));
        $statuses_filtered_rtg = [];
        $include_blank_status_rtg = false;

        foreach ($statuses_array_rtg as $status_rtg) {
            if ($status_rtg === 'None') {
                $include_blank_status_rtg = true;
            } else {
                $statuses_filtered_rtg[] = "'" . mysqli_real_escape_string($conn, $status_rtg) . "'";
            }
        }

        $status_where_rtg = "";
        if (!empty($statuses_filtered_rtg)) {
            $status_where_rtg .= "n_status IN (" . implode(',', $statuses_filtered_rtg) . ")";
        }
        if ($include_blank_status_rtg) {
            if ($status_where_rtg != "") {
                $status_where_rtg .= " OR ";
            }
            $status_where_rtg .= "(n_status IS NULL OR n_status = '')";
        }
		
$category_rtg = mysqli_real_escape_string($conn, $campaign_row_rtg['category']);
$product_rtg  = mysqli_real_escape_string($conn, $campaign_row_rtg['product']);

        $qry_latest_status_rtg = "SELECT sll.* 
        FROM status_lead_logs sll
        INNER JOIN (
            SELECT lead_id, MAX(id) AS max_id
            FROM status_lead_logs
            WHERE company_id = $company_id_rtg
            GROUP BY lead_id
        ) latest ON sll.lead_id = latest.lead_id AND sll.id = latest.max_id
        WHERE sll.company_id = $company_id_rtg AND ($status_where_rtg) AND sll.category = '$category_rtg'
AND FIND_IN_SET(sll.product, '$product_rtg')";

        $result_latest_status_rtg = mysqli_query($conn, $qry_latest_status_rtg);
        while ($lead_row_rtg = mysqli_fetch_assoc($result_latest_status_rtg)) {
            
            $qry_prev_alert_rtg = "SELECT * FROM lead_repeat_campaign 
                WHERE company_id='$company_id_rtg' AND camp_id='" . $campaign_row_rtg['id'] . "' AND lead_id='" . $lead_row_rtg['lead_id'] . "' 
                ORDER BY id DESC LIMIT 1";
            $result_prev_alert_rtg = mysqli_query($conn, $qry_prev_alert_rtg);
            $prev_alert_row_rtg = mysqli_fetch_assoc($result_prev_alert_rtg);

            $should_send_rtg = 0;
            $trigger_time_rtg = date('H:i', strtotime($campaign_row_rtg['trigger_time']));
            $days_to_wait_rtg = $campaign_row_rtg['days'];

            if (empty($prev_alert_row_rtg)) {
                $lead_updated_date_rtg = date('Y-m-d', strtotime($lead_row_rtg['updated_at']));
                $next_alert_date_rtg = date('Y-m-d', strtotime("$lead_updated_date_rtg +$days_to_wait_rtg days"));
                if ($campaign_row_rtg['run_today'] == $today_date_rtg && $current_time_rtg >= $trigger_time_rtg) {
                    $should_send_rtg = 1;
                } elseif ($next_alert_date_rtg == $today_date_rtg && $current_time_rtg >= $trigger_time_rtg) {
                    $should_send_rtg = 1;
                }
            } 
			
			 else {
                 $last_alert_date_rtg = $prev_alert_row_rtg['date'];
    $calculated_next_date_rtg = date('Y-m-d', strtotime("$last_alert_date_rtg +$days_to_wait_rtg days"));

    if ($calculated_next_date_rtg <= $today_date_rtg && $current_time_rtg >= $trigger_time_rtg) {

        // same-day duplicate alert rokne ke liye
        if ($last_alert_date_rtg != $today_date_rtg) {
            $should_send_rtg = 1;
        }
    }
            }
			
			

            if ($should_send_rtg == 1) {
                $insert_alert_log_rtg = "INSERT INTO lead_repeat_campaign 
                    SET camp_id='" . $campaign_row_rtg['id'] . "', lead_id='" . $lead_row_rtg['lead_id'] . "', campaign_type='Retarget', 
                    company_id='$company_id_rtg', date='" . date('Y-m-d') . "'";
                mysqli_query($conn, $insert_alert_log_rtg);

                $template_query_rtg = "SELECT * FROM tbl_wttsup_automation_template WHERE id='" . mysqli_real_escape_string($conn, $campaign_row_rtg['temp_id']) . "'";
                $template_result_rtg = mysqli_query($conn, $template_query_rtg);
                $template_data_rtg = mysqli_fetch_assoc($template_result_rtg);
				
				$qry_lead_info= "select person_name,product_s,product,source,status,contact from lead_info where sno='".$lead_row_rtg['lead_id']."'";
				$lead_detail_result= mysqli_query($conn,$qry_lead_info);
				$row_lead_info= mysqli_fetch_assoc($lead_detail_result);

               $template_vars_rt = array(
    'lead_name'         => isset($row_lead_info['person_name']) ? $row_lead_info['person_name'] : '',
    'product_category' => isset($row_lead_info['product_s']) ? $row_lead_info['product_s'] : '',
    'product_service'  => isset($row_lead_info['product']) ? $row_lead_info['product'] : '',
    'lead_source'      => isset($row_lead_info['source']) ? $row_lead_info['source'] : '',
    'lead_status'      => isset($row_lead_info['status']) ? $row_lead_info['status'] : ''
);
$template_vars_json_rt = json_encode($template_vars_rt);

	$template_name =  $template_data_rtg['name'];
				
				
                $mobile_rtg = $row_lead_info['contact'];
				
				


                $insert_queue_rtg = "INSERT INTO mudsborg_ps_alert.chat_bot_queue 
                    (message, type, status, create_message, customer_id, chat_type, company_id, whatsapp_type,user_name) 
                    VALUES (
                        '" . mysqli_real_escape_string($conn, $template_vars_json_rt) . "', 
                        '2', 1, '" . date("Y-m-d H:i:s") . "', 
                        '$mobile_rtg', '" . $campaign_row_rtg['id'] . "', 
                        '$company_id_rtg', 'interakt_whatsapp','$template_name'
                    )";
                mysqli_query($conn, $insert_queue_rtg);
            }
        }
    }
}
	 
	 
	 
	 	if(1==1){ 
	$check = mysqli_query($conn, "SELECT deliver_wt_sms, company_id, company FROM user WHERE level = 'admin'") or die(mysqli_error($conn));
while ($info = mysqli_fetch_assoc($check)) {
    $company_id_admin = $info['company_id'];
    $limit = (int)$info['deliver_wt_sms']; 
	
	$qry_chatbot_queue= "select * from mudsborg_ps_alert.chat_bot_queue where company_id='$company_id_admin' AND chat_type NOT REGEXP '^[0-9]+$' order by id asc limit $limit";
	$rs_chatbot_queue= mysqli_query($conn,$qry_chatbot_queue);
while ($rowre_queue = mysqli_fetch_assoc($rs_chatbot_queue)) {
 $message_json = $row['message'];  

         
    $type = mysqli_real_escape_string($conn, $rowre_queue['chat_type']);
    $customer_id = $rowre_queue['customer_id'];
    $company_id = mysqli_real_escape_string($conn, $rowre_queue['company_id']);
    $template_name = mysqli_real_escape_string($conn, $rowre_queue['user_name']);
	
    send_whatsapp_msg_ps_alert_bulk(
    $customer_id,
    $template_name,
    $type,
    $message_json,
    $company_id
);

    $queue_id = $rowre_queue['id'];
    mysqli_query($conn, "DELETE FROM mudsborg_ps_alert.chat_bot_queue WHERE id='$queue_id'");
}  
}
	} 
	
	
	
	if (1 == 1) {

    // Step 1: Loop through each admin company and get deliver_wt_sms limit
    $check = mysqli_query($conn, "SELECT deliver_wt_sms, company_id, company FROM user WHERE level = 'admin'") or die(mysqli_error($conn));

    while ($info = mysqli_fetch_assoc($check)) {
        $company_id_admin = $info['company_id'];
        $limit = (int)$info['deliver_wt_sms'];
        if ($limit <= 0) continue;

        echo "<strong>Processing for company: {$info['company']}, Limit: $limit</strong><br>";

        // Step 2: Get all numeric chat_types (used like campaign ID)
        $qry_chatbot_queue = "SELECT DISTINCT chat_type 
                              FROM mudsborg_ps_alert.chat_bot_queue 
                              WHERE chat_type REGEXP '^[0-9]+$' AND company_id = '$company_id_admin'";
        $rs_chatbot_queue = mysqli_query($conn, $qry_chatbot_queue);

        while ($rowre_queue = mysqli_fetch_assoc($rs_chatbot_queue)) {
            $chat_type = $rowre_queue['chat_type'];

            // Step 3: For each chat_type, fetch $limit messages
            $wa_query = "SELECT * FROM mudsborg_ps_alert.chat_bot_queue  
                         WHERE chat_type = '$chat_type' AND company_id = '$company_id_admin' 
                         ORDER BY id ASC LIMIT $limit";
            $result = mysqli_query($conn, $wa_query);

            while ($row = mysqli_fetch_assoc($result)) {
                $queue_id     = $row['id'];
                $customer_id  = $row['customer_id'];
 $message_json = $row['message'];  



                $type         = mysqli_real_escape_string($conn, $row['chat_type']); // same as campaign
                $company_id   = mysqli_real_escape_string($conn, $row['company_id']);
                $template_name   = mysqli_real_escape_string($conn, $row['user_name']);

                // Send WhatsApp message using the default template
                send_whatsapp_msg_ps_alert_bulk(
    $customer_id,
    $template_name,
    $type,
   $message_json,
    $company_id
);


                // Delete after sending
                $del = mysqli_query($conn, "DELETE FROM mudsborg_ps_alert.chat_bot_queue WHERE id = '$queue_id'");

                if ($del) {
                    echo "✅ WhatsApp sent and deleted queue_id = $queue_id<br>";
                } else {
                    echo "❌ Failed to delete queue_id = $queue_id: " . mysqli_error($conn) . "<br>";
                }
            }
        }
    }
}




function send_whatsapp_msg_ps_alert_bulk($number, $template_name, $type, $message, $company_id)
{
    $conn = $GLOBALS['conn'];

    /* ---------------- Phone Split ---------------- */
    $contact_array = splitPhoneNumber($number);
    $number        = $contact_array['phone_number'];
    $country_code  = $contact_array['country_code'];

    /* ---------------- Fetch WhatsApp Key ---------------- */
    $qry = "SELECT intract_key, scan_whatsapp, status, bearer_token, channel_id 
            FROM mudsborg_ps_alert.whatsapp_key_ps 
            WHERE company_id = ?";
    $stmt = $conn->prepare($qry);
    $stmt->bind_param('s', $company_id);
    $stmt->execute();
    $stmt->bind_result($intract_key, $scan_whatsapp, $status, $bearer_token, $channel_id);
    $stmt->fetch();
    $stmt->close();

    /* ---------------- Only Interakt ---------------- */
    if ($status != 'interakt' || empty($intract_key)) {
        return false;
    }

  /* ---------------- Fetch Template Mapping ---------------- */

$template_name_safe = mysqli_real_escape_string($conn, $template_name);
$company_id_safe = mysqli_real_escape_string($conn, $company_id);

$qry_template = "
    SELECT variable_count, variable_mapping
    FROM tbl_wttsup_automation_template
    WHERE name = '$template_name_safe'
    AND company_id = '$company_id_safe'
    LIMIT 1
";

$rs_template = mysqli_query($conn, $qry_template);

if (!$rs_template || mysqli_num_rows($rs_template) == 0) {
    error_log("WhatsApp template mapping not found: " . $template_name);
    return false;
}

$row_template = mysqli_fetch_assoc($rs_template);

$variable_count = (int)$row_template['variable_count'];

$variable_mapping = json_decode(
    $row_template['variable_mapping'],
    true
);

if (!is_array($variable_mapping)) {
    $variable_mapping = array();
}

/* ---------------- Decode Queue Message ---------------- */

$data = json_decode($message, true);

if (!is_array($data)) {
    error_log("Invalid WhatsApp message JSON: " . $template_name);
    return false;
}

/* ---------------- Build Dynamic Parameters ---------------- */

$params = array();

if ($variable_count < 0 ||
    $variable_count > 5 ||
    php8_count($variable_mapping) != $variable_count) {

    error_log("Invalid WhatsApp variable mapping: " . $template_name);
    return false;
}

$allowed_vars = array(
    'lead_name',
    'product_category',
    'product_service',
    'lead_source',
    'lead_status'
);

foreach ($variable_mapping as $variable_name) {

    if (!in_array($variable_name, $allowed_vars, true)) {
        error_log("Unknown WhatsApp variable: " . $variable_name);
        return false;
    }

    $params[] = isset($data[$variable_name])
        ? (string)$data[$variable_name]
        : '';
}

    /* ---------------- Insert into chat_bot ---------------- */
    $my_date = date("Y-m-d H:i:s");

    $insert_chat = "INSERT INTO mudsborg_ps_alert.chat_bot
        (message, type, status, create_message, customer_id, chat_type, company_id, whatsapp_type)
        VALUES (
            '".mysqli_real_escape_string($conn, $message)."',
            '2',
            1,
            '".$my_date."',
            '".$number."',
            '".mysqli_real_escape_string($conn, $type)."',
            '".mysqli_real_escape_string($conn, $company_id)."',
            'interakt'
        )";

    mysqli_query($conn, $insert_chat);
    $last_id = mysqli_insert_id($conn);

    /* ---------------- Interakt Payload ---------------- */
    $payload_data = array(
        'countryCode'  => $country_code,
        'phoneNumber'  => $number,
        'callbackData' => '',
        'type'         => 'Template',
        'template'     => array(
            'name'         => $template_name, // TEMPLATE NAME
            'languageCode'=> 'en',
            'bodyValues'  => $params           // MAX 5 VARIABLES
        )
    );

    $payload = json_encode($payload_data);

    /* ---------------- CURL Call ---------------- */
    $ch = curl_init('https://api.interakt.ai/v1/public/message/');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Accept: application/json',
        'Authorization: Basic ' . $intract_key,
        'Content-Type: application/json'
    ));

    $response = curl_exec($ch);
    $curl_err = curl_error($ch);
    curl_close($ch);

    if ($curl_err) {
        $response = $curl_err;
    }

    /* ---------------- Update Response ---------------- */
    $update = "UPDATE mudsborg_ps_alert.chat_bot
               SET response = '".mysqli_real_escape_string($conn, $response)."'
               WHERE id = '".$last_id."'";
    mysqli_query($conn, $update);

    return true;
}
  



function splitPhoneNumber($input_number, $default_country_code = '+91') {
		$known_country_codes = [ '+1', '+7', '+20', '+27', '+30', '+31', '+32', '+33', '+34', '+36',
			'+39', '+40', '+41', '+43', '+44', '+45', '+46', '+47', '+48', '+49', '+51', '+52', '+53',
			'+54', '+55', '+56', '+57', '+58', '+60', '+61', '+62', '+63', '+64', '+65', '+66', '+81',
			'+82', '+84', '+86', '+90', '+91', '+92', '+93', '+94', '+95', '+98', '+211', '+212',
			'+213', '+216', '+218', '+220', '+221', '+222', '+223', '+224', '+225', '+226', '+227',
			'+228', '+229', '+230', '+231', '+232', '+233', '+234', '+235', '+236', '+237', '+238',
			'+239', '+240', '+241', '+242', '+243', '+244', '+245', '+246', '+247', '+248', '+249',
			'+250', '+251', '+252', '+253', '+254', '+255', '+256', '+257', '+258', '+260', '+261',
			'+262', '+263', '+264', '+265', '+266', '+267', '+268', '+269', '+290', '+291', '+297',
			'+298', '+299', '+350', '+351', '+352', '+353', '+354', '+355', '+356', '+357', '+358',
			'+359', '+370', '+371', '+372', '+373', '+374', '+375', '+376', '+377', '+378', '+379',
			'+380', '+381', '+382', '+383', '+385', '+386', '+387', '+389', '+420', '+421', '+423',
			'+500', '+501', '+502', '+503', '+504', '+505', '+506', '+507', '+508', '+509', '+590',
			'+591', '+592', '+593', '+594', '+595', '+596', '+597', '+598', '+599', '+670', '+672',
			'+673', '+674', '+675', '+676', '+677', '+678', '+679', '+680', '+681', '+682', '+683',
			'+685', '+686', '+687', '+688', '+689', '+690', '+691', '+692', '+850', '+851', '+852',
			'+853', '+855', '+856', '+870', '+871', '+872', '+873', '+874', '+878', '+880', '+881',
			'+882', '+883', '+886', '+888', '+960', '+961', '+962', '+963', '+964', '+965', '+966',
			'+967', '+968', '+970', '+971', '+972', '+973', '+974', '+975', '+976', '+977', '+979',
			'+992', '+993', '+994', '+995', '+996', '+998'
		];

		$number = preg_replace('/\s+/', '', $input_number); // remove spaces
		$number = ltrim($number, '+');
		
		// ✅ Remove leading zero for local numbers like 09876543210
		if (substr($number, 0, 1) === '0') {
			$number = substr($number, 1);
		}
		
		// ✅ Step 1: If exactly 10 digits, assume it's a local number (like India)
		if (preg_match('/^\d{10}$/', $number)) {
			return ['country_code' => $default_country_code, 'phone_number' => $number];
		}

		// ✅ Step 2: Try to detect valid country code from list
		usort($known_country_codes, function($a, $b) {
			return strlen($b) - strlen($a); // longest first
		});

		foreach ($known_country_codes as $code) {
			$clean_code = ltrim($code, '+');
			if (strpos($number, $clean_code) === 0) {
				$local_number = substr($number, strlen($clean_code));
				return ['country_code' => '+' . $clean_code, 'phone_number' => $local_number];
			}
		}

		// Step 3: fallback
		return ['country_code' => $default_country_code, 'phone_number' => $number];
	}
	
?>