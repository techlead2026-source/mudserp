<?php

$config_link = $_SERVER['DOCUMENT_ROOT'] . '/config.php';
include $config_link;

$company_id = '527';
$dry_run = false	;
$cru_date = date('Y-m-d');

$cp_history_result = mysqli_query(
    $conn,
    "SELECT 1 FROM tbl_cp_history
     WHERE page_type = 'send_cp_alert' AND send_date = '$cru_date'
     LIMIT 1"
) or die(mysqli_error($conn));

if (!$dry_run && mysqli_num_rows($cp_history_result) > 0) {
    exit;
}

$template_result = mysqli_query(
    $conn,
    "SELECT subject, text, sender_email FROM stage_email_template WHERE sno = '29'"
) or die(mysqli_error($conn));

$email_template = mysqli_fetch_assoc($template_result);
$original_subject = $email_template['subject'];
$original_message = $email_template['text'];
$sender_email = $email_template['sender_email'];

$current_day = date('l');
$current_year = (int)date('Y');
$current_month = (int)date('m');
$total_month_days = (int)date('t');
$current_date = (int)date('j');
$month_start = date('Y-m-01');
$month_end = date('Y-m-t');

$company_holidays = array();
$holiday_result = mysqli_query(
    $conn,
    "SELECT s_date, e_date
     FROM `leave`
     WHERE company_id = '$company_id'
       AND s_date <= '$month_end'
       AND e_date >= '$month_start'"
) or die(mysqli_error($conn));

while ($holiday_row = mysqli_fetch_assoc($holiday_result)) {
    $start_time = strtotime($holiday_row['s_date']);
    $end_time = strtotime($holiday_row['e_date']);

    if ($start_time === false || $end_time === false) {
        continue;
    }

    for ($time = $start_time; $time <= $end_time; $time = strtotime('+1 day', $time)) {
        $holiday_date = date('Y-m-d', $time);

        if ($holiday_date >= $month_start && $holiday_date <= $month_end) {
            $company_holidays[$holiday_date] = true;
        }
    }
}

$total_scheduled_days = 0;
$remaining_scheduled_days = 0;

for ($day = 1; $day <= $total_month_days; $day++) {
    $check_date = sprintf('%04d-%02d-%02d', $current_year, $current_month, $day);

    if ((int)date('w', strtotime($check_date)) === 0 || isset($company_holidays[$check_date])) {
        continue;
    }

    $total_scheduled_days++;

    if ($day >= $current_date) {
        $remaining_scheduled_days++;
    }
}

if ((int)date('w') === 0) {
    echo "Today is Sunday. customer pending alerts will not be processed.";
    exit;
}

if (isset($company_holidays[$cru_date])) {
    echo "Today is a company holiday. customer pending alerts will not be processed.";
    exit;
}

$document_columns = array(
    'stage1' => 'Documents_Pending_Stage1',
    'stage2' => 'stage_2_pending',
    'stage3' => 'stage_3_pending',
    'stage4' => 'stage_4_pending',
    'stage5' => 'stage_5_pending'
);

$ticket_mail_id_sql = "
    CASE
        WHEN t.sub_ticket IS NOT NULL AND t.sub_ticket != ''
        THEN CASE
            WHEN t.sub_ticket = ' A' THEN CONCAT(t.tkt_id, t.sub_ticket)
            ELSE t.sub_ticket
        END
        ELSE t.tkt_id
    END
";

$ticket_source_sql = "
    FROM stage_master_status AS s
    INNER JOIN support_tktdetails AS t ON t.tkt_id = s.cust_id
    WHERE s.company_id = '$company_id'
      AND t.company_id = '$company_id'
      AND TRIM(t.assign_to) != 'MUDSEX010'
      AND t.`date` >= '2024-01-01 00:00:00'
";

$pending_stage_conditions = array();
$stage_pending_counts = array();
$stage_mails_processed = array();
$mail_types = array();
$total_pending_alerts = 0;

foreach ($document_columns as $stage => $document_column) {
    $stage_number = substr($stage, 5);
    $mail_type = 'CUSTOMER PENDING Alert Stage' . $stage_number;
    $mail_types[$stage] = $mail_type;

    $stage_condition = "
        s.$stage = 'CUSTOMER PENDING'
        AND NULLIF(TRIM(s.$document_column), '') IS NOT NULL
        AND NOT EXISTS (
            SELECT 1
            FROM mudsborg_email_history.email_history AS eh
            WHERE eh.ticket_id = ($ticket_mail_id_sql)
              AND eh.company_id = '$company_id'
              AND eh.type = '$mail_type'
        )
    ";

    $pending_stage_conditions[] = "($stage_condition)";

    $count_result = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total_tickets $ticket_source_sql AND ($stage_condition)"
    ) or die(mysqli_error($conn));

    $count_row = mysqli_fetch_assoc($count_result);
    $stage_pending_counts[$stage] = (int)$count_row['total_tickets'];
    $stage_mails_processed[$stage] = 0;
    $total_pending_alerts += $stage_pending_counts[$stage];
}

$total_daily_limit = (int)ceil($total_pending_alerts / 15);
$total_processed = 0;

echo "Total Eligible Pending Alerts: " . $total_pending_alerts . "<br>";
echo "Remaining Days: " . $remaining_scheduled_days . "<br>";
echo "Today's Overall Limit: " . $total_daily_limit . "<br>";
echo "<hr><h3>CP15 Alert Schedule</h3>";
echo "Current Day: " . $current_day . "<br>";
echo "Total Scheduled Days This Month: " . $total_scheduled_days . "<br>";
echo "Remaining Scheduled Days This Month: " . $remaining_scheduled_days . "<br><hr>";

$pending_where_clause = implode(' OR ', $pending_stage_conditions);
$ticket_result = mysqli_query(
    $conn,
    "SELECT
        s.stage1, s.stage2, s.stage3, s.stage4, s.stage5,
        s.cust_id AS stage_customer_id,
        s.Documents_Pending_Stage1, s.stage_2_pending, s.stage_3_pending,
        s.stage_4_pending, s.stage_5_pending,
        t.*, t.cust_id AS ticket_customer_id
     $ticket_source_sql
       AND ($pending_where_clause)
     ORDER BY t.`date` ASC, t.tkt_id ASC"
) or die(mysqli_error($conn));

if (mysqli_num_rows($ticket_result) > 0) {
    $mail_type_list = "'" . implode("', '", $mail_types) . "'";

    while ($ticket = mysqli_fetch_assoc($ticket_result)) {
        if ($total_processed >= $total_daily_limit) {
            break;
        }

        $ticket_id = $ticket['tkt_id'];

        if (!empty($ticket['sub_ticket'])) {
            $ticket_id = $ticket['sub_ticket'] == ' A'
                ? $ticket['tkt_id'] . $ticket['sub_ticket']
                : $ticket['sub_ticket'];
        }

        $ticket_mail_id = mysqli_real_escape_string($conn, (string)$ticket_id);
        $mail_result = mysqli_query(
            $conn,
            "SELECT type
             FROM mudsborg_email_history.email_history
             WHERE ticket_id = '$ticket_mail_id'
               AND company_id = '$company_id'
               AND type IN ($mail_type_list)"
        ) or die(mysqli_error($conn));

        $already_sent_stages = array();

        while ($mail_row = mysqli_fetch_assoc($mail_result)) {
            $already_sent_stages[$mail_row['type']] = true;
        }

        $customer_id = mysqli_real_escape_string($conn, (string)$ticket['ticket_customer_id']);
        $customer_result = mysqli_query(
            $conn,
            "SELECT name, email, contact
             FROM customer
             WHERE email = '$customer_id' AND company_id = '$company_id'
             ORDER BY sno DESC LIMIT 1"
        ) or die(mysqli_error($conn));

        $customer = mysqli_fetch_assoc($customer_result);
        $customer_name = isset($customer['name']) ? $customer['name'] : '';
        $to_email = isset($customer['email']) ? $customer['email'] : '';
        $mobile = isset($customer['contact']) ? trim($customer['contact']) : '';

        // Load the RM assigned to this ticket in the same company.
        $rm_user_id = mysqli_real_escape_string($conn, (string)$ticket['assign_to']);
        $rm_result = mysqli_query(
            $conn,
            "SELECT display_username, email, ivr_mobile
             FROM `user`
             WHERE userid = '$rm_user_id' AND company_id = '$company_id'
             LIMIT 1"
        ) or die(mysqli_error($conn));

        $rm = mysqli_fetch_assoc($rm_result);
        $rm_placeholders = array(
            '{$RM_Name}'    => isset($rm['display_username']) ? $rm['display_username'] : '',
            '{$RM_Email}'   => isset($rm['email']) ? $rm['email'] : '',
            '{$RM_Contact}' => isset($rm['ivr_mobile']) ? $rm['ivr_mobile'] : ''
        );

        $pending_documents = array();

        foreach ($document_columns as $stage => $document_column) {
            $pending_documents[$stage] = trim((string)$ticket[$document_column]);
        }

        if ($dry_run) {
            echo "<hr><h4>Ticket: " . htmlspecialchars($ticket_id) . "</h4>";
            echo "Customer: " . htmlspecialchars($customer_name) . "<br>";

            foreach ($pending_documents as $stage => $documents) {
                echo "<b>" . $stage . "</b>: ";

                if (empty($documents) || !isset($ticket[$stage]) || $ticket[$stage] != 'CUSTOMER PENDING') {
                    echo "SKIP - Stage/Documents condition failed";
                } elseif (isset($already_sent_stages[$mail_types[$stage]])) {
                    echo "SKIP - Already queued";
                } else {
                    echo "READY - Would queue alert";
                }

                echo "<br>Documents: " . htmlspecialchars($documents) . "<br>";
            }
        }

        $whatsapp_result = mysqli_query(
            $conn,
            "SELECT type, template_name
             FROM whatsapp_template
             WHERE type = 'customer_pending' AND company_id = '$company_id'"
        ) or die(mysqli_error($conn));
        $whatsapp_template = mysqli_fetch_assoc($whatsapp_result);

        foreach ($pending_documents as $stage => $documents) {
            if ($total_processed >= $total_daily_limit) {
                break;
            }

            $mail_type = $mail_types[$stage];

            if (empty($documents)
                || !isset($ticket[$stage])
                || $ticket[$stage] != 'CUSTOMER PENDING'
                || isset($already_sent_stages[$mail_type])) {
                continue;
            }

            $stage_number = substr($stage, 5);
            $script_name = (string)$ticket['name_of_script'];

            echo $stage . "<br>";

            if (!$dry_run) {
                send_whatsapp_msg(
                    $mobile,
                    $whatsapp_template['template_name'],
                    $whatsapp_template['type'],
                    array($customer_name, $ticket_id, $script_name, $stage_number, $documents, '15')
                );
            }

            $subject = str_replace(
                array('{Ticket ID}', '{Company Name}'),
                array($ticket_id, $script_name),
                $original_subject
            );

            $body_placeholders = array(
                '{Client Name}'            => $customer_name,
                '{Ticket ID}'              => $ticket_id,
                '{Company Name}'           => $script_name,
                '{Stage No.}'              => $stage_number,
                '{Pending Document List}'  => $documents
            );

            $message = str_replace(
                array_keys($body_placeholders),
                array_values($body_placeholders),
                $original_message
            );

            $subject = strtr($subject, $rm_placeholders);
            $message = strtr($message, $rm_placeholders);

            if (!$dry_run) {
                $safe_ticket_id = mysql_real_escape_string((string)$ticket_id, $db);
                $safe_user_id = mysql_real_escape_string(
                    isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '',
                    $db
                );
                $safe_from_email = mysql_real_escape_string((string)$sender_email, $db);
                $safe_to_email = mysql_real_escape_string((string)$to_email, $db);
                $safe_message = mysql_real_escape_string($message, $db);
                $safe_subject = mysql_real_escape_string($subject, $db);
                $created_date = date('Y-m-d');
				
				print_r($safe_message);

                $insert_email = "
                    INSERT INTO mudsborg_email_history.email_history
                    SET ticket_id = '$safe_ticket_id',
                        user_id = '$safe_user_id',
                        date = '$created_date',
                        type = '$mail_type',
                        status = 'Queued',
                        company_id = '$company_id',
                        from_email = '$safe_from_email',
                        to_email = '$safe_to_email',
                        message = '$safe_message',
                        subject = '$safe_subject',
                        mail_status = 0
                ";

                mysql_query($insert_email, $db) or die(mysql_error($db));
            }

            $stage_mails_processed[$stage]++;
            $total_processed++;
        }
    }

    echo "<hr><h3>CP15 Daily Alert Summary</h3>";
    echo "Current Date: " . date('d-m-Y') . "<br>";
    echo "Total Days in Month: " . $total_month_days . "<br>";
    echo "Remaining Days: " . $remaining_scheduled_days . "<br>";
    echo "Total Pending Alerts: " . $total_pending_alerts . "<br>";
    echo "Today's Daily Limit: " . $total_daily_limit . "<br>";
    echo "Total Processed: " . $total_processed . "<br><hr>";

    foreach ($stage_pending_counts as $stage => $pending_count) {
        echo "<b>Stage: " . $stage . "</b><br>";
        echo "Pending: " . $pending_count . "<br>";
        echo "Processed: " . $stage_mails_processed[$stage] . "<br><hr>";
    }
} else {
    echo "No records found!";
}

if (!$dry_run) {
    mysqli_query(
        $conn,
        "INSERT INTO tbl_cp_history (page_type, send_date)
         VALUES ('send_cp_alert', '$cru_date')"
    ) or die(mysqli_error($conn));
}

function send_whatsapp_msg($number, $template_id, $type, $message)
{
    if (isset($GLOBALS['dry_run']) && $GLOBALS['dry_run'] === true) {
        return false;
    }

    $conn = $GLOBALS['conn'];
    $interakt_key = defined('INTERAKT_API_KEY') ? INTERAKT_API_KEY : getenv('INTERAKT_API_KEY');

    if (!$interakt_key) {
        error_log('CP15 WhatsApp: INTERAKT_API_KEY is missing.');
        return false;
    }

    $created_at = date('Y-m-d H:i:s');
    $log_message = "Dear $message[0] ,

                Ticket ID : $message[1]
                Company Name: $message[2]
                Stage: $message[3]
                Greetings of the day!!

                As per your last conversation with your RM(Relationship Manager) , you had mentioned that you would be providing $message[4] documents within $message[5] days. However, we have not yet received the required documents from your end.
                Please provide the requested documents at your earliest convenience";

    $safe_log_message = mysqli_real_escape_string($conn, $log_message);
    $safe_number = mysqli_real_escape_string($conn, (string)$number);

    mysqli_query(
        $conn,
        "INSERT INTO mudsborg.chat_bot
         (message, type, status, create_message, customer_id, chat_type)
         VALUES ('$safe_log_message', '2', '', '$created_at', '$safe_number', 'CUSTOMER PENDING')"
    );

    $last_id = (int)mysqli_insert_id($conn);

    $headers = array(
        'Accept: application/json',
        'Authorization: Basic ' . $interakt_key
    );

    $message_payload = array(
        'countryCode' => '+91',
        'phoneNumber' => $number,
        'callbackData' => '',
        'type' => 'Template',
        'template' => array(
            'name' => $template_id,
            'languageCode' => 'en',
            'headerValues' => array('https://muds.co.in/wp-content/uploads/2022/02/logo.png'),
            'bodyValues' => $message
        )
    );

    $ch = curl_init('https://api.interakt.ai/v1/public/message/');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLINFO_HEADER_OUT, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($message_payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    $response_message = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        echo "cURL Error #:" . $error;
        return;
    }

    $tracking_payload = array(
        'phoneNumber' => $number,
        'countryCode' => '+91',
        'traits' => array('name' => 'test', 'email' => ''),
        'tags' => array('Muds')
    );

    $ch = curl_init('https://api.interakt.ai/v1/public/track/users/');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLINFO_HEADER_OUT, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($tracking_payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        echo "cURL Error #:" . $error;
    }

    $safe_response = mysqli_real_escape_string($conn, (string)$response_message);
    mysqli_query(
        $conn,
        "UPDATE mudsborg.chat_bot SET response = '$safe_response' WHERE id = $last_id"
    );
}
