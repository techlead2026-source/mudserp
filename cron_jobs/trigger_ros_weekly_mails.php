<?php

date_default_timezone_set('Asia/Kolkata');

include_once('../config.php');

$company_id = '527';
$mail_count = 0;
$created_date = date('Y-m-d');

// Get email template
$qry_template = "
    SELECT *
    FROM stage_email_template
    WHERE template_name = 'ROS weekly Update'
    LIMIT 1
";

$rs_template = mysqli_query($conn, $qry_template)
    or die(mysqli_error($conn));

if (mysqli_num_rows($rs_template) == 0) {
    die('Email template not found.');
}

$get_template = mysqli_fetch_assoc($rs_template);

// Get eligible stage records
$qrytransv = "
    SELECT *
    FROM stage_master_status
    WHERE stage7 != 'PAYMENT RECEIVED'
    AND stage7 != 'ORIGNAL TICKET'
    AND company_id = '527'
";

$rstransv = mysqli_query($conn, $qrytransv)
    or die(mysqli_error($conn));

while ($rowre = mysqli_fetch_assoc($rstransv)) {

    $cust_id = mysqli_real_escape_string(
        $conn,
        $rowre['cust_id']
    );

    // Get ticket details
    $qrytransv2 = "
        SELECT *
        FROM support_tktdetails
        WHERE tkt_id = '$cust_id'
        AND company_id = '527'
        AND TRIM(assign_to) != 'MUDSEX010'
        AND TRIM(assign_to) != 'Not Assigned'
        AND TRIM(assign_to) != ''
        AND assign_to IS NOT NULL
    ";

    $rstransv2 = mysqli_query($conn, $qrytransv2)
        or die(mysqli_error($conn));

    if (mysqli_num_rows($rstransv2) == 0) {
        continue;
    }

    $get_script_name = mysqli_fetch_assoc($rstransv2);

    // Generate ticket number
    if (strlen($get_script_name['sub_ticket']) > 3) {

        $ticket = $get_script_name['sub_ticket'];

    } else {

        $ticket = $get_script_name['tkt_id']
                . $get_script_name['sub_ticket'];
    }

    // Get RM details
    $assign_to = mysqli_real_escape_string(
        $conn,
        $get_script_name['assign_to']
    );

    $qry_user = "
        SELECT display_username, email, ivr_mobile
        FROM user
        WHERE userid = '$assign_to'
        AND company_id = '527'
        LIMIT 1
    ";

    $rs_user = mysqli_query($conn, $qry_user)
        or die(mysqli_error($conn));

    $row_user = mysqli_fetch_assoc($rs_user);

    $name = isset($row_user['display_username'])
        ? $row_user['display_username'] : '';

    $email = isset($row_user['email'])
        ? $row_user['email'] : '';

    $ivr_mobile = isset($row_user['ivr_mobile'])
        ? $row_user['ivr_mobile'] : '';

    // Email template variables
    $vars = array(
        '{$ticket_id}'      => $ticket,
        '{$company_name}'   => $get_script_name['name_of_script'],
        '{$stage_status}'   => $rowre['stage'],
        '{$name}'           => $get_script_name['subject'],
        '{$stage_status_1}' => $rowre['stage1'],
        '{$stage_status_2}' => $rowre['stage2'],
        '{$stage_status_3}' => $rowre['stage3'],
        '{$stage_status_4}' => $rowre['stage4'],
        '{$stage_status_5}' => $rowre['stage5'],
        '{$stage_status_6}' => $rowre['stage6'],
        '{$stage_status_7}' => $rowre['stage7'],
        '{$srn_number}'     => $rowre['srn_number'],
        '{$POD}'            => $rowre['POD'],
        '{$Date}'           => $rowre['delivered'],
        '{$RM_Name}'        => $name,
        '{$RM_Email}'       => $email,
        '{$RM_Contact}'     => $ivr_mobile
    );

    // Generate email message and subject
    $message = strtr($get_template['text'], $vars);
    $subject = strtr($get_template['subject'], $vars);

    $to_email = $rowre['cust_email'];

    // Testing email
    // $to_email = 'techsupport1@muds.co.in';

    $from_email = 'customercare@muds.co.in';

    $user_id = isset($_SESSION['user_id'])
        ? $_SESSION['user_id'] : '';

    // Escape values for SQL
    $message_db = mysqli_real_escape_string($conn, $message);
    $subject_db = mysqli_real_escape_string($conn, $subject);
    $to_email_db = mysqli_real_escape_string($conn, $to_email);
    $from_email_db = mysqli_real_escape_string($conn, $from_email);
    $user_id_db = mysqli_real_escape_string($conn, $user_id);

    // Insert email into queue
    $qry_insert = "
        INSERT INTO mudsborg_email_history.email_history_new
        SET
            ticket_id = '$cust_id',
            user_id = '$user_id_db',
            `date` = '$created_date',
            `type` = 'ROS weekly Update',
            `status` = 'Queued',
            company_id = '527',
            from_email = '$from_email_db',
            to_email = '$to_email_db',
            message = '$message_db',
            subject = '$subject_db',
            mail_status = 0
    ";

    $rs_insert = mysqli_query($conn, $qry_insert)
        or die(mysqli_error($conn));

    if ($rs_insert) {

        $mail_count++;

        echo "<h3 style='color:green;'>
                Mail Queued Successfully
              </h3>";

        echo "<b>Insert ID:</b> "
            . mysqli_insert_id($conn) . "<br>";

        echo "<b>Ticket ID:</b> "
            . htmlspecialchars($ticket) . "<br>";

        echo "<b>Customer Name:</b> "
            . htmlspecialchars($get_script_name['subject']) . "<br>";

        echo "<b>Company Name:</b> "
            . htmlspecialchars($get_script_name['name_of_script']) . "<br>";

        echo "<b>From Email:</b> "
            . htmlspecialchars($from_email) . "<br>";

        echo "<b>To Email:</b> "
            . htmlspecialchars($to_email) . "<br>";

        echo "<b>Subject:</b> "
            . htmlspecialchars($subject) . "<br>";

        echo "<b>RM Name:</b> "
            . htmlspecialchars($name) . "<br>";

        echo "<b>RM Email:</b> "
            . htmlspecialchars($email) . "<br>";

        echo "<b>RM Contact:</b> "
            . htmlspecialchars($ivr_mobile) . "<br>";

        echo "<b>Total Mail Queued:</b> "
            . $mail_count . "<br>";

        echo "<hr>";
        echo "<h3>Email Preview</h3>";

        echo '<iframe sandbox=""
            style="width:100%;height:600px;border:1px solid #ddd;"
            srcdoc="' . htmlspecialchars(
                $message,
                ENT_QUOTES,
                'UTF-8'
            ) . '"></iframe>';

        // Stop after only one successful mail insert
        // break;
    }
}

if ($mail_count == 0) {

    echo "<h3 style='color:red;'>
            No Eligible Ticket Found.
          </h3>";
}

?>