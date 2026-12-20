<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
$config_link = $_SERVER['DOCUMENT_ROOT'].'/config.php';
include($config_link);


/* ============================================================
   API CONFIGURATION
============================================================ */

$target_api_url = 'https://v1app.borgerp.com/api/okr/targets.php';
$api_key = 'OKR_LicAes7nLd8CrtPGy41YxBJVvScPT3XIBUI5KJEd';


/* ============================================================
   GET TARGET DATA
============================================================ */

// $qry_target = "
    // SELECT
        // sno,
        // emp_id,
        // month,
        // Year,
        // fixed_target_amt,
        // variable_target_amt
    // FROM emp_target
    // WHERE company_id = '527'
    // ORDER BY sno ASC
// ";

// $rs_target = mysqli_query(
    // $conn,
    // $qry_target
// ) or die(mysqli_error($conn));


$current_year  = date('Y');
$current_month = date('n');

$qry_target = "
    SELECT
        sno,
        emp_id,
        month,
        Year,
        fixed_target_amt,
        variable_target_amt
    FROM emp_target
    WHERE company_id = '527'
      AND Year = '".$current_year."'
      AND month BETWEEN 1 AND '".$current_month."'
    ORDER BY sno ASC
";

$rs_target = mysqli_query(
    $conn,
    $qry_target
) or die(mysqli_error($conn));


/* ============================================================
   TARGET ARRAY
============================================================ */

$targets = array();


/* ============================================================
   LOOP TARGET DATA
============================================================ */

while ($row_target = mysqli_fetch_assoc($rs_target))
{
    $emp_id = (int)$row_target['emp_id'];


    /* ========================================================
       FIND USER FROM USER TABLE

       emp_target.emp_id = user.sno
    ======================================================== */

    $qry_user = "
        SELECT
            sno,
            userid,
            name
        FROM user
        WHERE sno = '".$emp_id."'
          AND company_id = '527'
        LIMIT 1
    ";

    $rs_user = mysqli_query(
        $conn,
        $qry_user
    ) or die(mysqli_error($conn));


    /* ========================================================
       USER NOT FOUND
    ======================================================== */

    if (mysqli_num_rows($rs_user) == 0)
    {
        echo 'User not found for emp_id: '.$emp_id;
        echo '<br>';

        continue;
    }


    /* ========================================================
       USER FOUND
    ======================================================== */

    $row_user = mysqli_fetch_assoc(
        $rs_user
    );


    /*
        Users sync me:

        source_user_id = user.sno

        bheja tha.

        Isliye target API me bhi same user.sno jayega.
    */

    $source_user_id = $row_user['sno'];


    /* ========================================================
       PREPARE TARGET DATA
    ======================================================== */

    $targets[] = array(

        'source_user_id' => $source_user_id,

        'month' => (int)$row_target['month'],

        'year' => (int)$row_target['Year'],

        'fixed_target_amt' => (float)$row_target['fixed_target_amt'],

        'variable_target_amt' => (float)$row_target['variable_target_amt']
    );
}


/* ============================================================
   NO TARGET DATA
============================================================ */

if (php8_count($targets) == 0)
{
    echo 'No target data found.';
    exit;
}


/* ============================================================
   SPLIT INTO BATCHES OF 500
============================================================ */

$batches = array_chunk(
    $targets,
    500
);


/* ============================================================
   SEND EACH BATCH TO API
============================================================ */

foreach ($batches as $batch_number => $batch)
{
    $payload = array(
        'targets' => $batch
    );


    $json_payload = json_encode(
        $payload
    );


    /* ========================================================
       CURL START
    ======================================================== */

    $ch = curl_init();


    curl_setopt(
        $ch,
        CURLOPT_URL,
        $target_api_url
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


    /* ========================================================
       CALL API
    ======================================================== */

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
        echo curl_error($ch);
        echo '</pre>';

        curl_close($ch);

        continue;
    }


    /* ========================================================
       HTTP CODE
    ======================================================== */

    $http_code = curl_getinfo(
        $ch,
        CURLINFO_HTTP_CODE
    );


    curl_close(
        $ch
    );


    /* ========================================================
       SHOW RESPONSE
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