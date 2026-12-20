<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */

$config_link = $_SERVER['DOCUMENT_ROOT'].'/config.php';
include($config_link);



/* ============================================================
   CONFIGURATION
============================================================ */

$lead_api_url = 'https://v1app.borgerp.com/api/okr/leads.php';

$api_key = 'OKR_LicAes7nLd8CrtPGy41YxBJVvScPT3XIBUI5KJEd';


$company_id = 527;

$current_date = date('Y-m-d');


/* ============================================================
   PRELOAD ALL USERS - ONLY ONE SQL QUERY
============================================================ */

$user_map = array();

$qry_all_users = "
    SELECT sno, name, userid
    FROM user
    WHERE company_id = '".$company_id."'
      AND name IS NOT NULL
      AND name != ''
    ORDER BY sno ASC
";

$rs_all_users = mysqli_query($conn, $qry_all_users)
    or die(mysqli_error($conn));

while ($row_all_user = mysqli_fetch_assoc($rs_all_users))
{
    $user_name = $row_all_user['name'];

    if (!isset($user_map[$user_name]))
    {
        $user_map[$user_name] = $row_all_user;
    }
}

/* ============================================================
   GET LEADS

   NO JOIN
============================================================ */
$current_year = date('Y');

$qry_lead = "
    SELECT
        sno,
        assign_to,
        date,
        next_Call,
        status,
        dealsize
    FROM lead_info
    WHERE company = 'Muds Management Private Limited' AND date BETWEEN '".$current_year."-01-01' AND '".$current_date."'
      AND assign_to IS NOT NULL
      AND assign_to != ''
      AND date IS NOT NULL
      AND date != ''
    ORDER BY sno ASC
";

$rs_lead = mysqli_query(
    $conn,
    $qry_lead
) or die(mysqli_error($conn));


/* ============================================================
   SUMMARY ARRAY

   user -> year -> month
============================================================ */

$lead_summary = array();


/* ============================================================
   LOOP LEADS
============================================================ */

while ($row_lead = mysqli_fetch_assoc($rs_lead))
{
    /* ========================================================
       ASSIGNED USER NAME
    ======================================================== */

    $assign_to = trim(
        $row_lead['assign_to']
    );


    if ($assign_to == '')
    {
        continue;
    }


    /* ========================================================
       FIND USER

       NO JOIN

       assign_to contains user name
    ======================================================== */

    // $assign_to_sql = mysqli_real_escape_string(
        // $conn,
        // $assign_to
    // );


    // $qry_user = "
        // SELECT
            // sno,
            // name,
            // userid
        // FROM user
        // WHERE name = '".$assign_to_sql."'
          // AND company_id = '".$company_id."'
        // LIMIT 1
    // ";

    // $rs_user = mysqli_query(
        // $conn,
        // $qry_user
    // ) or die(mysqli_error($conn));


    /* ========================================================
       USER NOT FOUND
    ======================================================== */

    // if (mysqli_num_rows($rs_user) == 0)
    // {
        

        // continue;
    // }


    // $row_user = mysqli_fetch_assoc(
        // $rs_user
    // );


if (!isset($user_map[$assign_to]))
{
    continue;
}

$row_user = $user_map[$assign_to];

    /* ========================================================
       SOURCE USER ID

       Source software me user.sno ko hi Users API me
       source_user_id ke naam se bheja tha.
    ======================================================== */

    $source_user_id = $row_user['sno'];


    /* ========================================================
       GET MONTH / YEAR FROM ADD DATE
    ======================================================== */

    $add_timestamp = strtotime(
        $row_lead['date']
    );


    if ($add_timestamp === false)
    {
        continue;
    }


    $lead_month = (int)date(
        'n',
        $add_timestamp
    );


    $lead_year = (int)date(
        'Y',
        $add_timestamp
    );


    /* ========================================================
       STATUS
    ======================================================== */

    $lead_status = strtolower(
        trim($row_lead['status'])
    );


    /* ========================================================
       NEXT CALL DATE
    ======================================================== */

    $next_call_date = '';


    if (
        isset($row_lead['next_Call']) &&
        trim($row_lead['next_Call']) != ''
    )
    {
        $next_call_timestamp = strtotime(
            $row_lead['next_Call']
        );


        if ($next_call_timestamp !== false)
        {
            $next_call_date = date(
                'Y-m-d',
                $next_call_timestamp
            );
        }
    }


    /* ========================================================
       DEAL SIZE
    ======================================================== */

    $dealsize = 0;


    if (
        isset($row_lead['dealsize']) &&
        is_numeric($row_lead['dealsize'])
    )
    {
        $dealsize = (float)$row_lead['dealsize'];
    }


    /* ========================================================
       INITIALIZE MONTHLY RECORD
    ======================================================== */

    if (
        !isset(
            $lead_summary[
                $source_user_id
            ][
                $lead_year
            ][
                $lead_month
            ]
        )
    )
    {
        $lead_summary[
            $source_user_id
        ][
            $lead_year
        ][
            $lead_month
        ] = array(

            'source_user_id' => (string)$source_user_id,

            'month' => $lead_month,

            'year' => $lead_year,

            'total_leads' => 0,

            'converted_leads' => 0,

            'pending_followup_leads' => 0,

            'future_followup_leads' => 0,

            'dealsize' => 0
        );
    }


    /* ========================================================
       TOTAL LEADS
    ======================================================== */

    $lead_summary[
        $source_user_id
    ][
        $lead_year
    ][
        $lead_month
    ]['total_leads']++;


    /* ========================================================
       DEAL SIZE

       All leads ka dealsize sum hoga
    ======================================================== */

    $lead_summary[
        $source_user_id
    ][
        $lead_year
    ][
        $lead_month
    ]['dealsize'] += $dealsize;


    /* ========================================================
       CONVERTED LEADS
    ======================================================== */

   // if (
    // $lead_status == 'converted' ||
    // $lead_status == 'agreement prepared' ||
    // $lead_status == 'payment received'
// ) {
	
	 if ($lead_status == 'payment received'){
        $lead_summary[
            $source_user_id
        ][
            $lead_year
        ][
            $lead_month
        ]['converted_leads']++;


        /*
            Converted lead ko pending/future me
            count nahi karenge.
        */

        continue;
    }


    /* ========================================================
       NON-CONVERTED FOLLOWUP
    ======================================================== */

    if ($next_call_date != '')
    {
        /* ====================================================
           PENDING FOLLOW-UP

           next_Call <= today
           AND status != Converted
        ==================================================== */

        if ($next_call_date <= $current_date)
        {
            $lead_summary[
                $source_user_id
            ][
                $lead_year
            ][
                $lead_month
            ]['pending_followup_leads']++;
        }


        /* ====================================================
           FUTURE FOLLOW-UP

           next_Call > today
           AND status != Converted
        ==================================================== */

        elseif ($next_call_date > $current_date)
        {
            $lead_summary[
                $source_user_id
            ][
                $lead_year
            ][
                $lead_month
            ]['future_followup_leads']++;
        }
    }
}


/* ============================================================
   CONVERT TO SIMPLE ARRAY
============================================================ */

$leads = array();


foreach ($lead_summary as $user_data)
{
    foreach ($user_data as $year_data)
    {
        foreach ($year_data as $month_data)
        {
            $leads[] = $month_data;
        }
    }
}


/* ============================================================
   NO DATA
============================================================ */

if (php8_count($leads) == 0)
{
    echo 'No lead data found.';

    exit;
}


/* ============================================================
   DEBUG

   Pehle output check karna ho to uncomment karo.
============================================================ */

/*
echo '<pre>';

print_r($leads);

echo '</pre>';

exit;
*/


/* ============================================================
   MAX 500 PER REQUEST
============================================================ */

$batches = array_chunk(
    $leads,
    500
);


/* ============================================================
   SEND API
============================================================ */

foreach ($batches as $batch_number => $batch)
{
    $payload = array(
        'leads' => $batch
    );


    $json_payload = json_encode(
        $payload
    );


    $ch = curl_init();


    curl_setopt(
        $ch,
        CURLOPT_URL,
        $lead_api_url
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


    $response = curl_exec(
        $ch
    );


    /* ========================================================
       CURL ERROR
    ======================================================== */

    if ($response === false)
    {
        echo '<h4>';
        echo 'Batch '.($batch_number + 1).' Error';
        echo '</h4>';

        echo '<pre>';

        echo curl_error(
            $ch
        );

        echo '</pre>';


        curl_close(
            $ch
        );


        continue;
    }


    $http_code = curl_getinfo(
        $ch,
        CURLINFO_HTTP_CODE
    );


    curl_close(
        $ch
    );


    /* ========================================================
       RESPONSE
    ======================================================== */

    echo '<h4>';
    echo 'Batch '.($batch_number + 1);
    echo '</h4>';

    echo '<strong>Records Sent:</strong> ';
    echo php8_count($batch);

    echo '<br>';

    echo '<strong>HTTP Code:</strong> ';
    echo $http_code;


    echo '<pre>';


    $decoded_response = json_decode(
        $response,
        true
    );


    if (is_array($decoded_response))
    {
        print_r(
            $decoded_response
        );
    }
    else
    {
        echo htmlspecialchars(
            $response
        );
    }


    echo '</pre>';
}

?>