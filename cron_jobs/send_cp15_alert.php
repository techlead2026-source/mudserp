<?php 
// echo "string"; die;
// die;
$config_link = $_SERVER['DOCUMENT_ROOT'].'/config.php';
include($config_link);  

// echo "string"; die;
// die;

 
$company_id = '527'; 
$dry_run = false;

$cru_date = date("Y-m-d");
$tbl_cp_history = "SELECT * from tbl_cp_history where page_type='send_cp15_alert' and send_date='$cru_date'";  
$cp_count_today= mysqli_query($conn,$tbl_cp_history); 
if (!$dry_run && mysqli_num_rows($cp_count_today) > 0) {
	//echo "<script>alert('Already updated today pls try again later');window.location.href='https://mudserp.co.in'</script>";
	exit;
}
	
	
	$qry_cp15 = "SELECT * FROM `stage_email_template` where sno ='29'";
			$rs_cp15 	= mysqli_query($conn,$qry_cp15);
			$rowre_cp15 = mysqli_fetch_assoc($rs_cp15);
			
			$original_subject = $rowre_cp15['subject'];
			$original_message = $rowre_cp15['text'];
			$sender_email = $rowre_cp15['sender_email'];
	
	$current_day = date('l');  
	

	
$current_year = date('Y');
$current_month = date('m');

$total_month_days = (int)date('t');
$current_date = (int)date('j');

$month_start = date('Y-m-01');
$month_end = date('Y-m-t');

$total_scheduled_days = 0;
$remaining_scheduled_days = 0;

$company_holidays = array();

/*
|--------------------------------------------------------------------------
| Get Company Holidays
|--------------------------------------------------------------------------
*/

$holiday_query = "
    SELECT s_date, e_date
    FROM `leave`
    WHERE company_id = '$company_id'
    AND s_date <= '$month_end'
    AND e_date >= '$month_start'
";

$holiday_result = mysqli_query($conn, $holiday_query)
    or die(mysqli_error($conn));

while ($holiday_row = mysqli_fetch_assoc($holiday_result)) {

    $start_time = strtotime($holiday_row['s_date']);
    $end_time = strtotime($holiday_row['e_date']);

    if ($start_time === false || $end_time === false) {
        continue;
    }

    // Store every holiday date only once
    for ($time = $start_time; $time <= $end_time; $time = strtotime('+1 day', $time)) {

        $holiday_date = date('Y-m-d', $time);

        if ($holiday_date >= $month_start && $holiday_date <= $month_end) {
            $company_holidays[$holiday_date] = true;
        }
    }
}

/*
|--------------------------------------------------------------------------
| Calculate Alert Days Excluding Sundays and Holidays
|--------------------------------------------------------------------------
*/

for ($day = 1; $day <= $total_month_days; $day++) {

    $check_date = sprintf(
        '%04d-%02d-%02d',
        $current_year,
        $current_month,
        $day
    );

    // Sunday = 0
    $day_number = (int)date('w', strtotime($check_date));

    // Skip Sunday
    if ($day_number == 0) {
        continue;
    }

    // Skip company holiday
    if (isset($company_holidays[$check_date])) {
        continue;
    }

    $total_scheduled_days++;

    if ($day >= $current_date) {
        $remaining_scheduled_days++;
    }
}




$today_date = date('Y-m-d');

if (date('w') == 0) {

    echo "Today is Sunday. CP (15 Days) alerts will not be processed.";
    exit;
}

if (isset($company_holidays[$today_date])) {

    echo "Today is a company holiday. CP (15 Days) alerts will not be processed.";
    exit;
}

// All five stages will be checked daily.
$stages_to_query = array(
    'stage1',
    'stage2',
    'stage3',
    'stage4',
    'stage5'
);

$stages_conditions = array_map(function ($stage) {
    return "stage_master_status.$stage = 'CP (15 Days)'";
}, $stages_to_query);

$where_clause = implode(' OR ', $stages_conditions);


/*
|--------------------------------------------------------------------------
| Stage-wise Pending Mail Conditions
|--------------------------------------------------------------------------
*/

$pending_stage_conditions = array();
$document_columns = array(
    'stage1' => 'Documents_Pending_Stage1',
    'stage2' => 'stage_2_pending',
    'stage3' => 'stage_3_pending',
    'stage4' => 'stage_4_pending',
    'stage5' => 'stage_5_pending'
);


foreach ($stages_to_query as $stage) {

    $stage_number = str_replace('stage', '', $stage);

   $mail_type = 'CP (15 Days) Alert Stage' . $stage_number;

    $document_column = $document_columns[$stage];

    $pending_stage_conditions[] = "
    (
        stage_master_status.$stage = 'CP (15 Days)'

        AND NULLIF(
            TRIM(stage_master_status.$document_column),
            ''
        ) IS NOT NULL

        AND NOT EXISTS (

                SELECT 1
                FROM mudsborg_email_history.email_history AS eh

                WHERE eh.ticket_id = (
                    CASE
                        WHEN support_tktdetails.sub_ticket IS NOT NULL
                             AND support_tktdetails.sub_ticket != ''
                        THEN
                            CASE
                                WHEN support_tktdetails.sub_ticket = ' A'
                                THEN CONCAT(
                                    support_tktdetails.tkt_id,
                                    support_tktdetails.sub_ticket
                                )
                                ELSE support_tktdetails.sub_ticket
                            END
                        ELSE support_tktdetails.tkt_id
                    END
                )

                AND eh.company_id = '$company_id'
                AND eh.type = '$mail_type'
            )
        )
    ";
}

$pending_where_clause = implode(' OR ', $pending_stage_conditions);

      
 $select_stage = 'stage_master_status.' .
    implode(', stage_master_status.', $stages_to_query);
 
 
/*
|--------------------------------------------------------------------------
| STEP 10: Stage-wise Pending Mail Count and Limit
|--------------------------------------------------------------------------
*/


$stage_pending_counts = array();
$stage_mails_processed = array();
$total_pending_alerts = 0;
$total_daily_limit = 0;
$total_processed = 0;



/*
| Count each active stage separately
*/



/*
|--------------------------------------------------------------------------
| Overall Pending Alerts and Daily Limit
|--------------------------------------------------------------------------
*/

foreach ($stages_to_query as $stage) {

    $stage_number = str_replace('stage', '', $stage);

    $mail_type = 'CP (15 Days) Alert Stage' . $stage_number;

    $document_column = $document_columns[$stage];

    $count_query = "
        SELECT COUNT(*) AS total_tickets

        FROM stage_master_status

        INNER JOIN support_tktdetails
            ON support_tktdetails.tkt_id = stage_master_status.cust_id

        WHERE
            stage_master_status.$stage = 'CP (15 Days)'

            AND NULLIF(
                TRIM(stage_master_status.$document_column),
                ''
            ) IS NOT NULL

            AND stage_master_status.company_id = '$company_id'

            AND support_tktdetails.company_id = '$company_id'

            AND TRIM(support_tktdetails.assign_to) != 'MUDSEX010'

            AND support_tktdetails.`date` >= '2024-01-01 00:00:00'

            AND NOT EXISTS (
                SELECT 1
                FROM mudsborg_email_history.email_history AS eh

                WHERE eh.ticket_id = (
                    CASE
                        WHEN support_tktdetails.sub_ticket IS NOT NULL
                             AND support_tktdetails.sub_ticket != ''
                        THEN
                            CASE
                                WHEN support_tktdetails.sub_ticket = ' A'
                                THEN CONCAT(
                                    support_tktdetails.tkt_id,
                                    support_tktdetails.sub_ticket
                                )
                                ELSE support_tktdetails.sub_ticket
                            END
                        ELSE support_tktdetails.tkt_id
                    END
                )

                AND eh.company_id = '$company_id'
                AND eh.type = '$mail_type'
            )
    ";

    $count_result = mysqli_query($conn, $count_query)
        or die(mysqli_error($conn));

    $count_row = mysqli_fetch_assoc($count_result);

    $stage_pending_counts[$stage] = (int)$count_row['total_tickets'];

    $stage_mails_processed[$stage] = 0;

    $total_pending_alerts += $stage_pending_counts[$stage];
}

/*
|--------------------------------------------------------------------------
| Calculate Overall Daily Email Limit
|--------------------------------------------------------------------------
*/

$total_daily_limit = (int)ceil(
    $total_pending_alerts / 15
);

echo "Total Eligible Pending Alerts: " . $total_pending_alerts . "<br>";

echo "Remaining Days: " . $remaining_scheduled_days . "<br>";

echo "Today's Overall Limit: " . $total_daily_limit . "<br>";



/*
|--------------------------------------------------------------------------
| Testing Output
|--------------------------------------------------------------------------
*/

echo "<hr>";
echo "<h3>CP15 Alert Schedule</h3>";

echo "Current Day: " . $current_day . "<br>";

echo "Total Scheduled Days This Month: " . $total_scheduled_days . "<br>";

echo "Remaining Scheduled Days: " . $remaining_scheduled_days . "<br>";

echo "<hr>";

  // $qrytrans = "SELECT $select_stage,cust_id,Documents_Pending_Stage1,stage_2_pending,stage_3_pending,stage_4_pending,stage_5_pending FROM stage_master_status 
             // WHERE $where_clause and company_id='$company_id' limit 2";    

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
    ($pending_where_clause)
    AND stage_master_status.company_id = '$company_id'
    AND support_tktdetails.company_id = '$company_id'
    AND TRIM(support_tktdetails.assign_to) != 'MUDSEX010'
    AND support_tktdetails.`date` >= '2024-01-01 00:00:00'

ORDER BY
    support_tktdetails.`date` ASC,
    support_tktdetails.tkt_id ASC ";  			 			 

$rstrans = mysqli_query($conn, $qrytrans) or die(mysqli_error($conn));  
$rmByUserId = array();
// echo mysqli_num_rows($rstrans);  die;  
            
if ($rstrans && mysqli_num_rows($rstrans) > 0) {
	
	 // $count=1;
    while ($rowtrans = mysqli_fetch_assoc($rstrans)) {
       
	   if ($total_processed >= $total_daily_limit) {
    break;
}
		
		/*
|--------------------------------------------------------------------------
| STEP 8: Stage-wise Email Sending Control
|--------------------------------------------------------------------------
*/

$ticket_mail_id = '';

if (!empty($rowtrans['sub_ticket'])) {

    if ($rowtrans['sub_ticket'] == ' A') {

        $ticket_mail_id = $rowtrans['tkt_id'] . $rowtrans['sub_ticket'];

    } else {

        $ticket_mail_id = $rowtrans['sub_ticket'];

    }

} else {

    $ticket_mail_id = $rowtrans['tkt_id'];

}

$ticket_mail_id = mysqli_real_escape_string($conn, $ticket_mail_id);

$already_sent_stages = array();

$check_mail_query = "
    SELECT type
    FROM mudsborg_email_history.email_history
    WHERE ticket_id = '$ticket_mail_id'
    AND company_id = '$company_id'
    AND type IN (
        'CP (15 Days) Alert Stage1',
        'CP (15 Days) Alert Stage2',
        'CP (15 Days) Alert Stage3',
        'CP (15 Days) Alert Stage4',
        'CP (15 Days) Alert Stage5'
    )
";

$check_mail_result = mysqli_query($conn, $check_mail_query)
    or die(mysqli_error($conn));

while ($mail_row = mysqli_fetch_assoc($check_mail_result)) {

    $already_sent_stages[$mail_row['type']] = true;

}

		 // echo $count++;
        // Fetching ticket details
        // $cus = "WHERE tkt_id='" . $rowtrans['stage_customer_id'] . "' AND company_id = '" . $company_id . "'";
         // $qry_name = "SELECT * FROM support_tktdetails $cus"; 
	
        // $rs_name = mysqli_query($conn, $qry_name);
        // $row_name = mysqli_fetch_assoc($rs_name);


			$row_name = $rowtrans;

        // Reuse the assigned user's details across tickets and stages in this run.
        $rmUserId = trim((string) $row_name['assign_to']);
        if (!isset($rmByUserId[$rmUserId])) {
            $rmByUserId[$rmUserId] = array(
                'display_username' => '',
                'email'            => '',
                'ivr_mobile'       => ''
            );

            if ($rmUserId !== '' && strcasecmp($rmUserId, 'Not Assigned') !== 0) {
                $safeRmUserId = mysqli_real_escape_string($conn, $rmUserId);
                $rmQuery = "
                    SELECT display_username, email, ivr_mobile
                    FROM `user`
                    WHERE userid = '$safeRmUserId'
                      AND company_id = '$company_id'
                    ORDER BY sno DESC
                    LIMIT 1
                ";
                $rmResult = mysqli_query($conn, $rmQuery);

                if ($rmResult) {
                    $rmRow = mysqli_fetch_assoc($rmResult);
                    if ($rmRow) {
                        $rmByUserId[$rmUserId] = $rmRow;
                    }
                    mysqli_free_result($rmResult);
                } else {
                    error_log('CP7 relationship manager lookup failed: ' . mysqli_error($conn));
                }
            }
        }

        $rmDetails = $rmByUserId[$rmUserId];
        $rmVariables = array(
            '{$RM_Name}'    => (string) $rmDetails['display_username'],
            '{$RM_Email}'   => (string) $rmDetails['email'],
            '{$RM_Contact}' => (string) $rmDetails['ivr_mobile']
        );
        $rmHtmlVariables = array_map(function ($value) {
            return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }, $rmVariables);

        $ticketSubject = strtr($original_subject, $rmVariables);
        $ticketMessage = strtr($original_message, $rmHtmlVariables);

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
       $cus1 = "WHERE email='" . $row_name['cust_id'] . "' AND company_id = '" . $company_id . "' order by sno desc limit 1";
        $qry_name1 = "SELECT * FROM customer $cus1";
        $rs_name1 = mysqli_query($conn, $qry_name1);
        $row_name1 = mysqli_fetch_assoc($rs_name1);
        $customer_name = $row_name1['name'];
        $to_email = $row_name1['email'];
        // $to_email = 'goodpicktechteam@gmail.com';
        $contact = $row_name1['contact'];
		
		// print_r($contact); die;

        // Fetching stage data
        // $sql_ticket = "SELECT * FROM stage_master_status WHERE cust_id = '" . $row_name['tkt_id'] . "'";
        // $data = mysqli_query($conn, $sql_ticket);
        // $row_stage_get = mysqli_fetch_assoc($data);


         // $Documents_Pending_Stage1 = $row_stage_get['Documents_Pending_Stage1'];
        // $Documents_Pending_Stage2 = $row_stage_get['stage_2_pending'];
        // $Documents_Pending_Stage3 = $row_stage_get['stage_3_pending'];
       // $Documents_Pending_Stage4 = $row_stage_get['stage_4_pending'];
       // $Documents_Pending_Stage5 = $row_stage_get['stage_5_pending'];    
	   
	   
	   /*
|--------------------------------------------------------------------------
| Get Pending Documents From Current Ticket
|--------------------------------------------------------------------------
*/

$Documents_Pending_Stage1 = trim((string)$rowtrans['Documents_Pending_Stage1']);

$Documents_Pending_Stage2 = trim((string)$rowtrans['stage_2_pending']);

$Documents_Pending_Stage3 = trim((string)$rowtrans['stage_3_pending']);

$Documents_Pending_Stage4 = trim((string)$rowtrans['stage_4_pending']);

$Documents_Pending_Stage5 = trim((string)$rowtrans['stage_5_pending']);



if ($dry_run) {

    echo "<hr>";
    echo "<h4>Ticket: " . htmlspecialchars($ticket_mail_id) . "</h4>";

    echo "Customer: " . htmlspecialchars($customer_name) . "<br>";

    $test_docs = array(
        'stage1' => $Documents_Pending_Stage1,
        'stage2' => $Documents_Pending_Stage2,
        'stage3' => $Documents_Pending_Stage3,
        'stage4' => $Documents_Pending_Stage4,
        'stage5' => $Documents_Pending_Stage5
    );

    foreach ($stages_to_query as $test_stage) {

        $test_number = str_replace('stage', '', $test_stage);
        $test_type = 'CP (15 Days) Alert Stage' . $test_number;

        $is_pending = (
            isset($rowtrans[$test_stage]) &&
            $rowtrans[$test_stage] == 'CP (15 Days)' &&
            !empty($test_docs[$test_stage])
        );

        $already_queued = isset($already_sent_stages[$test_type]);
$within_limit = (
    $total_processed < $total_daily_limit
);

        echo "<b>" . $test_stage . "</b>: ";

        if (!$is_pending) {
            echo "SKIP - Stage/Documents condition failed";
        } elseif ($already_queued) {
            echo "SKIP - Already queued";
        } elseif (!$within_limit) {
            echo "SKIP - Daily limit reached";
        } else {
            echo "READY - Would queue alert";
        }

        echo "<br>";
        echo "Documents: " . htmlspecialchars($test_docs[$test_stage]) . "<br>";
    }
}

        // Check for each stage and send WhatsApp message accordingly
        $qry_chk = "SELECT * FROM whatsapp_template WHERE type = 'customer_pending' AND company_id = '$company_id'";
        $rs_chk = mysqli_query($conn, $qry_chk) or die(mysqli_error($conn));
        $row_chk = mysqli_fetch_assoc($rs_chk);
        $type = $row_chk['type']; 
        $messages = trim($row_chk['content']);
        $template_name = $row_chk['template_name'];

		//  $mobile = $contact;    
		// $mobile = 9896788759;     
		// $mobile = '9179382686';                          
		//$mobile = 7080524368;                          
		 $mobile = trim($contact);   


			

      if(isset($rowtrans['stage1'])){
       if (
    $Documents_Pending_Stage1
    && $rowtrans['stage1'] == 'CP (15 Days)'
    && !isset($already_sent_stages['CP (15 Days) Alert Stage1'])
    && $total_processed < $total_daily_limit
) {
	
		$subject = $ticketSubject;
        $message3 = $ticketMessage;
			
			echo "stage1<br>";
            $messages = [$customer_name,$tkt_id,$row_name['name_of_script'], '1', $Documents_Pending_Stage1,'15'];
			
			if (!$dry_run) {
            send_whatsapp_msg($mobile, $template_name, $type, $messages);
			}
			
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
			
			//echo $message3;
		



			$from_email = $sender_email;
				$created_date = date('Y-m-d'); 
				
				/*
| Escape email data for MySQL
*/

$safe_tkt_id = mysql_real_escape_string($tkt_id, $db);

$safe_user_id = mysql_real_escape_string(
    isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '',
    $db
);

$safe_from_email = mysql_real_escape_string($from_email, $db);

$safe_to_email = mysql_real_escape_string($to_email, $db);

$safe_message = mysql_real_escape_string($message3, $db);

//print_r($safe_message);
// die;

$safe_subject = mysql_real_escape_string($subject, $db);

                      $qrytransv = "
    INSERT INTO mudsborg_email_history.email_history
    SET
        ticket_id = '$safe_tkt_id',
        user_id = '$safe_user_id',
        date = '$created_date',
        type = 'CP (15 Days) Alert Stage1',
        status = 'Queued',
        company_id = '$company_id',
        from_email = '$safe_from_email',
        to_email = '$safe_to_email',
        message = '$safe_message',
        subject = '$safe_subject',
        mail_status = 0
";
                    if ($dry_run) {
    $rstransv1 = true;
} else {
    $rstransv1 = mysql_query($qrytransv, $db)
        or die(mysql_error($db));
}
					
if ($rstransv1) {
    $stage_mails_processed['stage1']++;
    $total_processed++;
}
			
        } 
	  }
	  
	  
	  if(isset($rowtrans['stage2'])){
       if (
    $Documents_Pending_Stage2
    && $rowtrans['stage2'] == 'CP (15 Days)'
    && !isset($already_sent_stages['CP (15 Days) Alert Stage2'])
&& $total_processed < $total_daily_limit
) {
	
			 $subject = $ticketSubject;
			$message3 = $ticketMessage;
			echo "stage2<br>";
            $messages = [$customer_name, $tkt_id,$row_name['name_of_script'],'2', $Documents_Pending_Stage2,'15'];
			if (!$dry_run) {
           send_whatsapp_msg($mobile, $template_name, $type, $messages);
			}
		   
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

/*
|--------------------------------------------------------------------------
| Stage 2 - Escape Email Data
|--------------------------------------------------------------------------
*/

$safe_tkt_id = mysql_real_escape_string($tkt_id, $db);

$safe_user_id = mysql_real_escape_string(
    isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '',
    $db
);

$safe_from_email = mysql_real_escape_string($from_email, $db);

$safe_to_email = mysql_real_escape_string($to_email, $db);

$safe_message = mysql_real_escape_string($message3, $db);
//print_r($safe_message);

$safe_subject = mysql_real_escape_string($subject, $db);

 // echo $safe_subject;


/*
|--------------------------------------------------------------------------
| Stage 2 - Insert Email History
|--------------------------------------------------------------------------
*/

$qrytransv = "
    INSERT INTO mudsborg_email_history.email_history
    SET
        ticket_id = '$safe_tkt_id',
        user_id = '$safe_user_id',
        date = '$created_date',
        type = 'CP (15 Days) Alert Stage2',
        status = 'Queued',
        company_id = '$company_id',
        from_email = '$safe_from_email',
        to_email = '$safe_to_email',
        message = '$safe_message',
        subject = '$safe_subject',
        mail_status = 0
";

if ($dry_run) {
    $rstransv1 = true;
} else {
    $rstransv1 = mysql_query($qrytransv, $db)
        or die(mysql_error($db));
}

if ($rstransv1) {
    $stage_mails_processed['stage2']++;
    $total_processed++;
}
			
			
        }
	  }
	  
	  if(isset($rowtrans['stage3'])){
         if (
    $Documents_Pending_Stage3
    && $rowtrans['stage3'] == 'CP (15 Days)'
    && !isset($already_sent_stages['CP (15 Days) Alert Stage3'])
&& $total_processed < $total_daily_limit
) {
	
			 $subject = $ticketSubject;
        $message3 = $ticketMessage;
			echo "stage3<br>";
            $messages = [$customer_name, $tkt_id,$row_name['name_of_script'],'3', $Documents_Pending_Stage3,'15'];
			if (!$dry_run) {
             send_whatsapp_msg($mobile, $template_name, $type, $messages);
			}
			 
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

/*
|--------------------------------------------------------------------------
| Stage 3 - Escape Email Data
|--------------------------------------------------------------------------
*/

$safe_tkt_id = mysql_real_escape_string($tkt_id, $db);

$safe_user_id = mysql_real_escape_string(
    isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '',
    $db
);

$safe_from_email = mysql_real_escape_string($from_email, $db);
$safe_to_email = mysql_real_escape_string($to_email, $db);
$safe_message = mysql_real_escape_string($message3, $db);
$safe_subject = mysql_real_escape_string($subject, $db);
//print_r($safe_message);
/*
|--------------------------------------------------------------------------
| Stage 3 - Insert Email History
|--------------------------------------------------------------------------
*/

$qrytransv = "
    INSERT INTO mudsborg_email_history.email_history
    SET
        ticket_id = '$safe_tkt_id',
        user_id = '$safe_user_id',
        date = '$created_date',
        type = 'CP (15 Days) Alert Stage3',
        status = 'Queued',
        company_id = '$company_id',
        from_email = '$safe_from_email',
        to_email = '$safe_to_email',
        message = '$safe_message',
        subject = '$safe_subject',
        mail_status = 0
";

if ($dry_run) {
    $rstransv1 = true;
} else {
    $rstransv1 = mysql_query($qrytransv, $db)
        or die(mysql_error($db));
}

if ($rstransv1) {
    $stage_mails_processed['stage3']++;
    $total_processed++;
}
			
        }
	  }
	  
	  if(isset($rowtrans['stage4'])){
        if (
    $Documents_Pending_Stage4
    && $rowtrans['stage4'] == 'CP (15 Days)'
    && !isset($already_sent_stages['CP (15 Days) Alert Stage4'])
&& $total_processed < $total_daily_limit
) {
	
			 $subject = $ticketSubject;
        $message3 = $ticketMessage;
			echo "stage4<br>";
            $messages = [$customer_name,$tkt_id,$row_name['name_of_script'], '4', $Documents_Pending_Stage4,'15'];
			if (!$dry_run) {
             send_whatsapp_msg($mobile, $template_name, $type, $messages);
			}
			 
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

/*
|--------------------------------------------------------------------------
| Stage 4 - Escape Email Data
|--------------------------------------------------------------------------
*/

$safe_tkt_id = mysql_real_escape_string($tkt_id, $db);

$safe_user_id = mysql_real_escape_string(
    isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '',
    $db
);

$safe_from_email = mysql_real_escape_string($from_email, $db);
$safe_to_email = mysql_real_escape_string($to_email, $db);
$safe_message = mysql_real_escape_string($message3, $db);
//print_r($safe_message);
$safe_subject = mysql_real_escape_string($subject, $db);

/*
|--------------------------------------------------------------------------
| Stage 4 - Insert Email History
|--------------------------------------------------------------------------
*/

$qrytransv = "
    INSERT INTO mudsborg_email_history.email_history
    SET
        ticket_id = '$safe_tkt_id',
        user_id = '$safe_user_id',
        date = '$created_date',
        type = 'CP (15 Days) Alert Stage4',
        status = 'Queued',
        company_id = '$company_id',
        from_email = '$safe_from_email',
        to_email = '$safe_to_email',
        message = '$safe_message',
        subject = '$safe_subject',
        mail_status = 0
";

if ($dry_run) {
    $rstransv1 = true;
} else {
    $rstransv1 = mysql_query($qrytransv, $db)
        or die(mysql_error($db));
}

if ($rstransv1) {
    $stage_mails_processed['stage4']++;
    $total_processed++;
}
			
        }
	  }
	  
	  if(isset($rowtrans['stage5'])){
        if (
    $Documents_Pending_Stage5
    && $rowtrans['stage5'] == 'CP (15 Days)'
    && !isset($already_sent_stages['CP (15 Days) Alert Stage5'])
	&& $total_processed < $total_daily_limit
) {
	
			 $subject = $ticketSubject;
        $message3 = $ticketMessage;
			echo "stage5<br>";
            $messages = [$customer_name, $tkt_id,$row_name['name_of_script'],'5', $Documents_Pending_Stage5,'15'];
			if (!$dry_run) {
             send_whatsapp_msg($mobile, $template_name, $type, $messages);  
			}
			 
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

/*
|--------------------------------------------------------------------------
| Stage 5 - Escape Email Data
|--------------------------------------------------------------------------
*/

$safe_tkt_id = mysql_real_escape_string($tkt_id, $db);

$safe_user_id = mysql_real_escape_string(
    isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '',
    $db
);

$safe_from_email = mysql_real_escape_string($from_email, $db);
$safe_to_email = mysql_real_escape_string($to_email, $db);
$safe_message = mysql_real_escape_string($message3, $db);
print_r($safe_message);
$safe_subject = mysql_real_escape_string($subject, $db);

/*
|--------------------------------------------------------------------------
| Stage 5 - Insert Email History
|--------------------------------------------------------------------------
*/

$qrytransv = "
    INSERT INTO mudsborg_email_history.email_history
    SET
        ticket_id = '$safe_tkt_id',
        user_id = '$safe_user_id',
        date = '$created_date',
        type = 'CP (15 Days) Alert Stage5',
        status = 'Queued',
        company_id = '$company_id',
        from_email = '$safe_from_email',
        to_email = '$safe_to_email',
        message = '$safe_message',
        subject = '$safe_subject',
        mail_status = 0
";

if ($dry_run) {
    $rstransv1 = true;
} else {
    $rstransv1 = mysql_query($qrytransv, $db)
        or die(mysql_error($db));
}

		if ($rstransv1) {
			$stage_mails_processed['stage5']++;
			$total_processed++;
		}
			
        }
	  }
		
    }
	
	
echo "<hr>";
echo "<h3>CP15 Daily Alert Summary</h3>";

echo "Current Date: " . date('d-m-Y') . "<br>";
echo "Total Days in Month: " . $total_month_days . "<br>";
echo "Remaining Days: " . $remaining_scheduled_days . "<br>";

echo "Total Pending Alerts: " . $total_pending_alerts . "<br>";
echo "Today's Daily Limit: " . $total_daily_limit . "<br>";
echo "Total Processed: " . $total_processed . "<br>";

echo "<hr>";

foreach ($stages_to_query as $stage) {

    echo "<b>Stage: " . $stage . "</b><br>";

    echo "Pending: " . $stage_pending_counts[$stage] . "<br>";

    echo "Processed: " . $stage_mails_processed[$stage] . "<br>";

    echo "<hr>";
}
	
	} else {
    echo "No records found!";
}

$insert_history = "
    INSERT INTO tbl_cp_history
    (page_type, send_date)
    VALUES
    ('send_cp15_alert', '$cru_date')
";

if (!$dry_run) {
    mysqli_query($conn, $insert_history)
        or die(mysqli_error($conn));
}


function send_whatsapp_msg($number,$template_id,$type,$message) {
	// return null;
	// exit;
	if (isset($GLOBALS['dry_run']) && $GLOBALS['dry_run'] === true) {
        return false;
    }
	
		$conn = $GLOBALS['conn'];
		$interakt_key = 'Z0NCQzQ4SU5zTEI2YS02WWVQMHRLTnoyUWVtWGgwWjNwMU9pRDVlUzlDSTo=';	
		if($interakt_key){
			$my_date = date("Y-m-d H:i:s");
			
				$msz = "Dear $message[0] ,

				Ticket ID : $message[1]
				Company Name: $message[2]
				Stage: $message[3]
				Greetings of the day!!

				As per your last conversation with your RM(Relationship Manager) , you had mentioned that you would be providing $message[4] documents within $message[5] days. However, we have not yet received the required documents from your end.
				Please provide the requested documents at your earliest convenience"; 

			$source_insert = "INSERT INTO mudsborg.chat_bot(message,type,status,create_message,customer_id,chat_type) VALUES('" . mysqli_real_escape_string($conn, $msz) . "','2','','".$my_date."','".$number."','CP (15 Days)')";
			
			$rs_source_insert = mysqli_query($conn, $source_insert);
			$last_id = mysqli_insert_id($conn);
			 
			$data1 = array(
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
			  'template' => $data1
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


	
	
 
	
	


	
	
 
	
	