<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */

$config_link = $_SERVER['DOCUMENT_ROOT'].'/config.php';
include($config_link);

/* ============================================================
   API CONFIGURATION
============================================================ */

$company_id = 527;

$ivr_api_url = 'https://v1app.borgerp.com/api/okr/ivr_duration.php';

// Set the active integration API key before running.
$api_key = 'OKR_LicAes7nLd8CrtPGy41YxBJVvScPT3XIBUI5KJEd';

if ($api_key == '' || trim($api_key) == '')
{
    die('Please configure your active OKR API key first.');
}

mysqli_set_charset($conn, 'utf8mb4');

/* ============================================================
   GET EMPLOYEE MONTHLY IVR DURATION

   Employee: user.userid
   IVR mobile: user.ivr_mobile
   IVR match: tbl_tata_ivr.test OR tbl_tata_ivr.exective_no
   Duration: answered calls only, in seconds

   LEFT JOIN allows months with IVR logs but zero answered
   calls to be synced as zero.
============================================================ */

$month_start = date('Y-m-01');

$next_month_start = date(
    'Y-m-01',
    strtotime('+1 month')
);



$qry_ivr = "
    SELECT
        u.userid,
        YEAR(t.test_date) AS ivr_year,
        MONTH(t.test_date) AS ivr_month,
        COALESCE(
            SUM(
                CASE
                    WHEN LOWER(TRIM(t.call_status)) = 'answered'
                    THEN GREATEST(COALESCE(t.duration, 0), 0)
                    ELSE 0
                END
            ),
            0
        ) AS total_duration_seconds

    FROM user u

    INNER JOIN tbl_tata_ivr t
        ON t.company_id = u.company_id
       AND (
            t.test = TRIM(u.ivr_mobile)
            OR t.exective_no = TRIM(u.ivr_mobile)
       )

    WHERE u.company_id = '".$company_id."'
      AND u.userid IS NOT NULL
      AND TRIM(u.userid) != ''
      AND u.ivr_mobile IS NOT NULL
      AND TRIM(u.ivr_mobile) != ''

      AND t.test_date >= '".$month_start."'
      AND t.test_date < '".$next_month_start."'

    GROUP BY
        u.userid,
        YEAR(t.test_date),
        MONTH(t.test_date)

    ORDER BY
        ivr_year ASC,
        ivr_month ASC,
        u.userid ASC
";


$rs_ivr = mysqli_query(
    $conn,
    $qry_ivr
) or die('IVR Query Error: '.mysqli_error($conn));

/* ============================================================
   BUILD API RECORDS
============================================================ */

$ivr_data = array();

while ($row_ivr = mysqli_fetch_assoc($rs_ivr))
{
    $userid = trim($row_ivr['userid']);

    $month = (int)$row_ivr['ivr_month'];

    $year = (int)$row_ivr['ivr_year'];

    $total_duration_seconds = (int)$row_ivr['total_duration_seconds'];

    if (
        $userid == '' ||
        $month < 1 ||
        $month > 12 ||
        $year < 2000 ||
        $year > 2100
    )
    {
        continue;
    }

    $ivr_data[] = array(
        'userid' => $userid,
        'month' => $month,
        'year' => $year,
        'total_duration_seconds' => $total_duration_seconds
    );
}

if (php8_count($ivr_data) == 0)
{
    die('No employee-wise monthly IVR records found.');
}

/* ============================================================
   SEND API IN BATCHES OF 500
============================================================ */

$batches = array_chunk(
    $ivr_data,
    500
);

$total_batches = php8_count($batches);

$total_records_sent = 0;

foreach ($batches as $batch_number => $batch)
{
    $payload = array(
        'ivr_duration' => $batch
    );

    $json_payload = json_encode($payload);

    if ($json_payload === false)
    {
        echo '<h4>Batch '.($batch_number + 1).' JSON Error</h4>';
        continue;
    }

    $ch = curl_init();

    curl_setopt(
        $ch,
        CURLOPT_URL,
        $ivr_api_url
    );

    curl_setopt(
        $ch,
        CURLOPT_POST,
        true
    );

    curl_setopt(
        $ch,
        CURLOPT_POSTFIELDS,
        $json_payload
    );

    curl_setopt(
        $ch,
        CURLOPT_HTTPHEADER,
        array(
            'Content-Type: application/json',
            'X-API-KEY: '.$api_key
        )
    );

    curl_setopt(
        $ch,
        CURLOPT_RETURNTRANSFER,
        true
    );

    curl_setopt(
        $ch,
        CURLOPT_CONNECTTIMEOUT,
        30
    );

    curl_setopt(
        $ch,
        CURLOPT_TIMEOUT,
        120
    );

    $response = curl_exec($ch);

    $http_code = curl_getinfo(
        $ch,
        CURLINFO_HTTP_CODE
    );

    $curl_error = '';

    if ($response === false)
    {
        $curl_error = curl_error($ch);
    }

    curl_close($ch);

    echo '<hr>';
    echo '<h4>IVR Batch '.($batch_number + 1).' of '.$total_batches.'</h4>';
    echo '<strong>Records in batch:</strong> '.php8_count($batch).'<br>';
    echo '<strong>HTTP Code:</strong> '.(int)$http_code.'<br>';

    if ($response === false)
    {
        echo '<strong>cURL Error:</strong> '.htmlspecialchars($curl_error).'<br>';
        continue;
    }

    $total_records_sent += php8_count($batch);

    echo '<strong>API Response:</strong><pre>';

    $decoded_response = json_decode(
        $response,
        true
    );

    if (is_array($decoded_response))
    {
        echo htmlspecialchars(print_r($decoded_response, true));
    }
    else
    {
        echo htmlspecialchars($response);
    }

    echo '</pre>';
}

/* ============================================================
   FINAL SUMMARY
============================================================ */

echo '<hr>';
echo '<h3>IVR Duration Sync Completed</h3>';
echo '<strong>Total Monthly Records:</strong> '.php8_count($ivr_data).'<br>';
echo '<strong>Total API Batches:</strong> '.$total_batches.'<br>';
echo '<strong>Records Sent:</strong> '.$total_records_sent.'<br>';

?>
