<?php

include_once('../config.php');

ignore_user_abort(true);
set_time_limit(0);

$company = 'Muds Management Private Limited';
$api_key = 'M2QwYjBjZTc5ZmM0ZDI0YTZjYjc3ZWJmMzYyMjIwZDg=';
 
$qry = "SELECT * FROM mudsborg_email_history.email_history_test
        WHERE mail_status = 0
        AND company_id = 527
        AND type != 'Auto Proforma Invoice'
        ORDER BY sno DESC
        LIMIT 5";

$result = mysqli_query($conn, $qry) or die(mysqli_error($conn));

$total_mail = 0;

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

        $sno        = (int)$row['sno'];
        $subject    = $row['subject'];
        $message    = $row['message'];
        $from_email = $row['from_email'];
        $to_email   = $row['to_email'];
        // $to_email   = 'techlead2026@gmail.com';
        $cc_email   = $row['cc_email'];

        // Prevent duplicate email sending
        $update = "UPDATE mudsborg_email_history.email_history_test
                   SET mail_status = 1,
                       status = 'Sending',
                       updated_at = NOW()
                   WHERE sno = '$sno'
                   AND mail_status = 0";

        mysqli_query($conn, $update) or die(mysqli_error($conn));

        if (mysqli_affected_rows($conn) > 0) {

            leadofy_mail_api(
                $api_key,
                $subject,
                $to_email,
                '1',
                $message,
                '#',
                $company,
                $from_email,
                $company,
                $from_email,
                $cc_email
            );

            $update_status = "UPDATE mudsborg_email_history.email_history_test
                              SET status = 'Delivered',
                                  updated_at = NOW()
                              WHERE sno = '$sno'";

            mysqli_query($conn, $update_status)
                or die(mysqli_error($conn));

            $total_mail++;

            echo "<b>Sno:</b> ".$sno."<br>";
            echo "<b>To:</b> ".htmlspecialchars($to_email)."<br>";
            echo "<b>CC:</b> ".htmlspecialchars($cc_email)."<br>";
            echo "<b>Subject:</b> ".htmlspecialchars($subject)."<br>";
            echo "<b>Status:</b> Submitted<br>";
            echo "<hr>";
        }
		// break;
    }

    echo "<b>Total Mail Submitted: ".$total_mail."</b>";

} else {

    echo "No Pending Email Found";

}

?>