<?php 

include_once('../config.php');
	mysqli_set_charset($conn, 'utf8mb4'); 
	
	 $current_time = date('H:i'); 
	 
	  $qry_exist = "select * from mudsborg_ps_alert.email_key_ps where  company_id = '527'";
  $dataExist = mysqli_query($conn,$qry_exist);
 $dataExist = mysqli_fetch_assoc( $dataExist );
 
 
 
 
 //lead email campaign 
	 
	 

	$check = mysqli_query($conn, "SELECT push_email, company_id, company FROM user WHERE level='admin' AND push_email='Yes'") or die(mysqli_error());
						while ($info = mysqli_fetch_assoc($check)) {
    $company_id = $info['company_id'];
		$todays_date = date('Y-m-d'); 
     $qry_camp = "SELECT * FROM tbl_email_campaigns WHERE company_id='$company_id' AND campaign_type='Repeat' AND end_date >= '$todays_date'";    
    $rs_camp = mysqli_query($conn, $qry_camp);
    while ($row_cam = mysqli_fetch_assoc($rs_camp)) {
        $qry_lead_alert = "SELECT * FROM lead_email_repeat_campaign 
                           WHERE company_id='$company_id' and camp_id='".$row_cam['id']."' 
                           ORDER BY id DESC LIMIT 1";
        $rs_lead_alert = mysqli_query($conn, $qry_lead_alert);
        $row_lead_alert = mysqli_fetch_assoc($rs_lead_alert);

        $send_alert = 0;
        $today = date('Y-m-d');  

        if (empty($row_lead_alert)) {   
			$run_today = $row_cam['run_today'];
             $create_date = date('Y-m-d', strtotime($row_cam['created_at']));
			$days = $row_cam['days'];
			   $next_alert_date = date('Y-m-d', strtotime("$create_date +$days days"));
			   $trigger_time = date('H:i', strtotime($row_cam['trigger_time']));
			   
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
    
        } else {
            $last_alert_date = $row_lead_alert['date'];
            $days = $row_cam['days'];
$trigger_time = date('H:i', strtotime($row_cam['trigger_time']));
            $calculated_date = date('Y-m-d', strtotime("$last_alert_date +$days days"));

         if ($calculated_date <= $today && $current_time >= $trigger_time) {

    // same day duplicate email rokne ke liye
    if ($last_alert_date != $today) {
        $send_alert = 1;
    }
}
        }

        if ($send_alert == 1) { 
            
			$qry_insert_lead_alert= "INSERT INTO lead_email_repeat_campaign set camp_id='".$row_cam['id']."',campaign_type='Repeat',company_id='".$info['company_id']."',date='".date('Y-m-d')."'";
				mysqli_query($conn,$qry_insert_lead_alert); 
				
				
				 $qry_fetc_temp = "SELECT * FROM alerts_email_template WHERE sno='" . mysqli_real_escape_string($conn, $row_cam['temp_id']) . "'";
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
    $message = $row_temp['text'];
	
	$person_name      = isset($rowlead_k['person_name']) ? $rowlead_k['person_name'] : '';
$product_category = isset($rowlead_k['product_s'])   ? $rowlead_k['product_s']   : '';
$product_service  = isset($rowlead_k['product'])     ? $rowlead_k['product']     : '';
$lead_source      = isset($rowlead_k['source'])      ? $rowlead_k['source']      : '';
$lead_status      = isset($rowlead_k['status'])      ? $rowlead_k['status']      : '';

	
			$subject = $row_temp['subject'];

$subject = str_replace('#lead_name', $person_name, $subject);
$subject = str_replace('#product_category', $product_category, $subject);
$subject = str_replace('#product_service', $product_service, $subject);
$subject = str_replace('#lead_source', $lead_source, $subject);
$subject = str_replace('#lead_status', $lead_status, $subject);

	//$message = addslashes($message); 
   $message = str_replace('#lead_name', $person_name, $message);
    $message = str_replace('#product_category', $product_category, $message);
    $message = str_replace('#product_service', $product_service, $message);
    $message = str_replace('#lead_source', $lead_source, $message);
    $message = str_replace('#lead_status', $lead_status, $message);

   $email = isset($rowlead_k['email']) ? $rowlead_k['email'] : '';

    
	
	 if($dataExist['email_key']!='' && $email!=''){ 
		 leadofy_bulk_mail_api_camp(
    $dataExist['email_key'], 
    $subject,       
	$email, 
	'1', 
    nl2br($message),       
    '#', 
    'Muds', 
    'customercare@muds.co.in',
	'',
	'',
$company_id,
$row_cam['id']	
);

   
}
 
	}    
        }
    }
}




//retarget ke liye hain ye
// Get all companies with push_wttsup enabled
$current_time_rtg = date('H:i');

$companies_rtg = mysqli_query($conn, "SELECT push_email, company_id, company FROM user WHERE level='admin' AND push_email='Yes'") or die(mysqli_error());

while ($company_info_rtg = mysqli_fetch_assoc($companies_rtg)) {
    $company_id_rtg = $company_info_rtg['company_id'];
    $company_name_rtg = $company_info_rtg['company'];
    $today_date_rtg = date('Y-m-d');

    $campaigns_rtg = "SELECT * FROM tbl_email_campaigns WHERE company_id='$company_id_rtg' AND campaign_type='Retarget' AND end_date >= '$today_date_rtg'";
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
            
            $qry_prev_alert_rtg = "SELECT * FROM lead_email_repeat_campaign 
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
            } else {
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
                $insert_alert_log_rtg = "INSERT INTO lead_email_repeat_campaign 
                    SET camp_id='" . $campaign_row_rtg['id'] . "', lead_id='" . $lead_row_rtg['lead_id'] . "', campaign_type='Retarget', 
                    company_id='$company_id_rtg', date='" . date('Y-m-d') . "'";
                mysqli_query($conn, $insert_alert_log_rtg);

                 $template_query_rtg = "SELECT * FROM alerts_email_template WHERE sno='" . mysqli_real_escape_string($conn, $campaign_row_rtg['temp_id']) . "'";
                $template_result_rtg = mysqli_query($conn, $template_query_rtg);
                $template_data_rtg = mysqli_fetch_assoc($template_result_rtg);
				
				$qry_lead_info= "select person_name,product_s,product,source,status,contact,email from lead_info where sno='".$lead_row_rtg['lead_id']."'";
				$lead_detail_result= mysqli_query($conn,$qry_lead_info);
				$row_lead_info= mysqli_fetch_assoc($lead_detail_result);

                
				
				$final_message_rtg = isset($template_data_rtg['text']) ? $template_data_rtg['text'] : '';
$person_name       = isset($row_lead_info['person_name']) ? $row_lead_info['person_name'] : '';
$product_category  = isset($row_lead_info['product_s'])   ? $row_lead_info['product_s']   : '';
$product_service   = isset($row_lead_info['product'])     ? $row_lead_info['product']     : '';
$lead_source       = isset($row_lead_info['source'])      ? $row_lead_info['source']      : '';
$lead_status       = isset($row_lead_info['status'])      ? $row_lead_info['status']      : '';


$subject = $template_data_rtg['subject'];

$subject = str_replace('#lead_name', $person_name, $subject);
$subject = str_replace('#product_category', $product_category, $subject);
$subject = str_replace('#product_service', $product_service, $subject);
$subject = str_replace('#lead_source', $lead_source, $subject);
$subject = str_replace('#lead_status', $lead_status, $subject);

$final_message_rtg = str_replace('#lead_name', $person_name, $final_message_rtg);
$final_message_rtg = str_replace('#product_category', $product_category, $final_message_rtg);
$final_message_rtg = str_replace('#product_service', $product_service, $final_message_rtg);
$final_message_rtg = str_replace('#lead_source', $lead_source, $final_message_rtg);
$final_message_rtg = str_replace('#lead_status', $lead_status, $final_message_rtg);
$email_rtg = isset($row_lead_info['email']) ? $row_lead_info['email'] : '';


                	 if($dataExist['email_key']!='' && $email_rtg!=''){ 
		 leadofy_bulk_mail_api_camp(
    $dataExist['email_key'], 
    $subject,       
	$email_rtg, 
	'1', 
    nl2br($final_message_rtg),       
    '#', 
    'Muds', 
    'customercare@muds.co.in',
	'',
	'',
$company_id_rtg,
$campaign_row_rtg['id']	
);

   
}
            }
        }
    }
}









	 
// Mail hit campaign
$check = mysqli_query($conn, "SELECT deliver_email_sms, company_id, company FROM user WHERE level='admin' AND company_id = '527' ") or die(mysqli_error($conn));

while ($info = mysqli_fetch_assoc($check)) {
    $company_id = $info['company_id'];
    $limit = (int)$info['deliver_email_sms'];

    // Skip if no limit or company ID
    if ($limit <= 0 || empty($company_id)) continue;

     $query = "SELECT * FROM mudsborg_ps_alert.email_history_bulk_camp  
              WHERE status = 'Pending' AND mail_status = 0 
              AND (camp_id IS NULL OR camp_id = 0) AND company_id = '$company_id'   
              ORDER BY sno ASC LIMIT $limit";

    $result = $conn->query($query);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {

            $company_id = $row['company_id'];

            $key_query = "SELECT * FROM mudsborg_ps_alert.email_key_ps 
                          WHERE company_id = '$company_id' LIMIT 1"; 
            $key_result = $conn->query($key_query);

            if ($key_result && $key_result->num_rows > 0) {
                $key_row = $key_result->fetch_assoc();
                $api_key = $key_row['email_key'];

                // Get email fields
                 $subject        = $row['subject'];
                $emails         = $row['to_email'];
                $type           = $row['type'];
                $template       = $row['message'];
                $url            = $row['url'];
                $sender_name    = $row['sender_name'];
                $sender_email   = $row['sender_email'];
                $reply_name     = $row['reply_name'];
                $reply_email    = $row['reply_email'];
                $sno            = $row['sno'];

                // 💡 Trigger API first so you can store response
                $response = leadofy_mail_api(
                    $api_key, $subject, $emails, $type,
                    $template, $url, $sender_name,
                    $sender_email, $reply_name, $reply_email
                );

                // Update the row
                $update_query = "UPDATE mudsborg_ps_alert.email_history_bulk_camp 
                                 SET status = 'Delivered', 
                                     mail_status = 1, 
                                     leadofy_api_key = '".mysqli_real_escape_string($conn, $api_key)."',
                                     response = '".mysqli_real_escape_string($conn, $response)."', 
                                     updated_at = NOW() 
                                 WHERE sno = $sno";
                $rstransv1 = mysqli_query($conn, $update_query);

                if ($rstransv1) {
                    echo "Mail sent and record updated successfully for sno=$sno<br>";
                } else {
                    echo "❌ Error updating record sno=$sno: " . mysqli_error($conn) . "<br>";
                }

            } else {
                echo "⚠️ API key not found for company_id = $company_id. Mail not triggered.<br>";
            }
        }
    } else {
        echo "ℹ️ No pending emails found for company_id = $company_id<br>";
    }
}




// get all distinct camp_ids with pending status
$check = mysqli_query($conn, "SELECT deliver_email_sms, company_id, company FROM user WHERE level = 'admin' AND company_id = '527'") or die(mysqli_error($conn));

while ($info = mysqli_fetch_assoc($check)) {
    $company_id = $info['company_id'];
    $limit = (int)$info['deliver_email_sms']; // Dynamic limit

    $camp_query = "SELECT DISTINCT camp_id 
                   FROM mudsborg_ps_alert.email_history_bulk_camp 
                   WHERE camp_id IS NOT NULL AND camp_id != '' AND status = 'Pending'";

    $camp_result = $conn->query($camp_query);

    if ($camp_result->num_rows > 0) {
        while ($camp_row = $camp_result->fetch_assoc()) {
            $camp_id = $camp_row['camp_id'];

            // Step 2: Fetch $limit pending emails for this camp_id
            $email_query = "SELECT * FROM mudsborg_ps_alert.email_history_bulk_camp  
                            WHERE camp_id = '$camp_id' AND status = 'Pending' AND mail_status = 0 AND company_id = '$company_id' 
                            ORDER BY sno ASC LIMIT $limit";
            $result = $conn->query($email_query);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $company_id = $row['company_id'];

                    // Step 2.1: Get API key
                    $key_query = "SELECT email_key FROM mudsborg_ps_alert.email_key_ps 
                                  WHERE company_id = '$company_id' LIMIT 1"; 
                    $key_result = $conn->query($key_query);

                    if ($key_result->num_rows > 0) {
                        $key_row = $key_result->fetch_assoc();
                        $api_key = $key_row['email_key'];  

                        // Prepare email data
                        $subject        = $row['subject'];
                        $emails         = $row['to_email'];
                        $type           = $row['type'];
                        $template       = $row['message'];
                        $url            = $row['url'];
                        $sender_name    = $row['sender_name'];
                        $sender_email   = $row['sender_email'];
                        $reply_name     = $row['reply_name'];
                        $reply_email    = $row['reply_email'];
                        $sno            = $row['sno'];

                        // Step 3: Send mail
                        $response = leadofy_mail_api(
                            $api_key, $subject, $emails, $type,
                            $template, $url, $sender_name,
                            $sender_email, $reply_name, $reply_email
                        );

                        // Step 4: Update after sending
                        $update_query = "UPDATE mudsborg_ps_alert.email_history_bulk_camp 
                                         SET status = 'Delivered', 
                                             mail_status = 1, 
                                             leadofy_api_key = '".mysqli_real_escape_string($conn, $api_key)."',
                                             response = '".mysqli_real_escape_string($conn, $response)."', 
                                             updated_at = NOW() 
                                         WHERE sno = $sno";
                        $rstransv1 = mysqli_query($conn, $update_query);

                        if (!$rstransv1) {
                            echo "❌ Error updating record sno=$sno: " . mysqli_error($conn) . "<br>";
                        } else {
                            echo "✅ Mail sent successfully for sno=$sno<br>";
                        }

                    } else {
                        echo "⚠️ API key not found for company_id = $company_id. Mail not triggered.<br>";
                    }
                }
            } else {
                echo "ℹ️ No pending mails found for camp_id = $camp_id<br>";
            }
        }
    } else {
        echo "ℹ️ No campaigns found with pending emails.<br>";
    }
}

?>