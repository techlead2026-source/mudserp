<?php
// echo "string"; die;

/*
|--------------------------------------------------------------------------
| Execution Time Tracking
|--------------------------------------------------------------------------
*/

$cron_script_start = microtime(true);
$cron_timing_rows = array();

/*
|--------------------------------------------------------------------------
| Common Function: Run URL and Record Execution Time
|--------------------------------------------------------------------------
*/

function runCronUrl($url)
{
    global $cron_timing_rows;

    $file_name = basename(parse_url($url, PHP_URL_PATH));
    $start_time = microtime(true);

    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 300);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    $curl_error_number = curl_errno($ch);

    $elapsed_seconds = microtime(true) - $start_time;

    curl_close($ch);

    $cron_timing_rows[] = array(
        'file' => $file_name,
        'url' => $url,
        'seconds' => $elapsed_seconds,
        'http_code' => $http_code,
        'error' => $curl_error_number ? $curl_error : ''
    );

    if (
        $curl_error_number ||
        $http_code < 200 ||
        $http_code >= 300
    ) {
        error_log(
            'Cron Error: ' .
            $url .
            ' - ' .
            $curl_error .
            ' HTTP Status: ' .
            $http_code
        );
    }

    return $response;
}

/*
|--------------------------------------------------------------------------
| Normal Sync Files - Every Minute
| Skip During Hourly Backup (58 to 05 Minutes)
|--------------------------------------------------------------------------
*/

$cron_urls = array(
    'https://mudserp.co.in/api/okr_integration_api/sync_employee.php',
    'https://mudserp.co.in/api/okr_integration_api/sync_users.php',
    'https://mudserp.co.in/api/okr_integration_api/sync_target.php',
    'https://mudserp.co.in/api/okr_integration_api/sync_task.php',
    'https://mudserp.co.in/api/okr_integration_api/sync_attendance.php',
    'https://mudserp.co.in/api/okr_integration_api/sync_revenue.php',
    'https://mudserp.co.in/api/okr_integration_api/sync_ivr_duration.php',
	'https://mudserp.co.in/cron_jobs/activate_scheduled_salary.php'
);

$india_time = new DateTime(
    'now',
    new DateTimeZone('Asia/Kolkata')
);

$current_minute = (int)$india_time->format('i');

/*
    Skip minutes:
    58, 59, 00, 01, 02, 03
*/

if ($current_minute >= 3 && $current_minute <= 58)
{
    foreach ($cron_urls as $url)
    {
        runCronUrl($url);
    }
}

/*
|--------------------------------------------------------------------------
| Lead Sync - Every 3 Minutes
|--------------------------------------------------------------------------
*/

$current_minute = (int)$india_time->format('i');

if ($current_minute % 3 == 0)
{
    $lead_url = 'https://mudserp.co.in/api/okr_integration_api/sync_lead.php';

    runCronUrl($lead_url);
	
	// this file hit 
	// $send_queue_mail =  'https://mudserp.co.in/cron_jobs/send_queued_mail.php';
	 // runCronUrl($send_queue_mail);
}

/*
|--------------------------------------------------------------------------
| Agreement Update - Daily at 8:10 AM
|--------------------------------------------------------------------------
*/

$india_time = new DateTime(
    'now',
    new DateTimeZone('Asia/Kolkata')
);

if ($india_time->format('H:i') === '05:20')
{
    $agreement_url = 'https://mudserp.co.in/cron_jobs/update_agreement.php';

    runCronUrl($agreement_url);
}

/*
|--------------------------------------------------------------------------
| Customer Pending Alert - Daily at 12:10 PM IST
|--------------------------------------------------------------------------
*/

$india_time = new DateTime(
    'now',
    new DateTimeZone('Asia/Kolkata')
);

if ($india_time->format('H:i') === '12:10')
{
    $cp_alert_url = 'https://mudserp.co.in/cron_jobs/send_cp_alert.php';

    runCronUrl($cp_alert_url);
}

if ($india_time->format('H:i') === '12:20')
{
    $cp_alert_url7 = 'https://mudserp.co.in/cron_jobs/send_cp7_alert.php';

    runCronUrl($cp_alert_url7);
}

if ($india_time->format('H:i') === '12:30')
{
    $cp_alert_url15 = 'https://mudserp.co.in/cron_jobs/send_cp15_alert.php';

    runCronUrl($cp_alert_url15);
}

if ($india_time->format('H:i') === '12:40')
{
    $cp_alert_url30 = 'https://mudserp.co.in/cron_jobs/send_cp30_alert.php';

    runCronUrl($cp_alert_url30);
}

if ($india_time->format('H:i') === '12:52')
{
    $cp_alert_url60 = 'https://mudserp.co.in/cron_jobs/send_cp60_alert.php';

    runCronUrl($cp_alert_url60);
}

/*
|--------------------------------------------------------------------------
| Update Revenue Due Master + Projection Date
| Daily at 10:30 PM IST
|--------------------------------------------------------------------------
*/

$india_time = new DateTime(
    'now',
    new DateTimeZone('Asia/Kolkata')
);

$current_hour = (int)$india_time->format('H');
$current_minute = (int)$india_time->format('i');

if ($current_hour == 22 && $current_minute == 30)
{
    $revenue_urls = array(
        'https://mudserp.co.in/cron_jobs/update_revenue_due_master.php',
        'https://mudserp.co.in/cron_jobs/update_projection_date.php'
    );

    foreach ($revenue_urls as $url)
    {
        runCronUrl($url);
    }
}

/*
|--------------------------------------------------------------------------
| Capture Facebook Leads - Every 5 Minutes
|--------------------------------------------------------------------------
*/

$india_time = new DateTime(
    'now',
    new DateTimeZone('Asia/Kolkata')
);

$current_minute = (int)$india_time->format('i');

// if ($current_minute % 5 == 0)
if ($current_minute % 30 == 0)
{
    $facebook_lead_url =
        'https://mudserp.co.in/cron_jobs/capture_facebook_leads.php';

    runCronUrl($facebook_lead_url);
}

if ($current_minute % 55 == 0)
{
    $update_previous_follow_up_date =
        'https://mudserp.co.in/cron_jobs/update_previous_follow_up_date.php';

    runCronUrl($update_previous_follow_up_date);
}

/*
|--------------------------------------------------------------------------
| Show Timing Report
|--------------------------------------------------------------------------
*/

$cron_total_seconds = microtime(true) - $cron_script_start;

echo "<pre>";
echo "Cron execution timing\n";
echo "------------------------------------------------------------\n";

foreach ($cron_timing_rows as $row)
{
    $line = $row['file'] .
        ' | ' . number_format($row['seconds'], 3) . ' seconds' .
        ' | HTTP ' . $row['http_code'];

    if ($row['error'] != '')
    {
        $line .= ' | Error: ' . $row['error'];
    }

    echo $line . "\n";

    error_log('Cron Timing: ' . $line);
}

echo "------------------------------------------------------------\n";
echo "Total cron file execution time: " .
    number_format($cron_total_seconds, 3) .
    " seconds\n";
echo "</pre>";

error_log(
    'Total cron file execution time: ' .
    number_format($cron_total_seconds, 3) .
    ' seconds'
);

?>