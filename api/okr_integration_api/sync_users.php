<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */
$config_link = $_SERVER['DOCUMENT_ROOT'].'/config.php';
include($config_link);


/* ============================================================
   API CONFIGURATION
============================================================ */

$user_api_url = 'https://v1app.borgerp.com/api/okr/users.php';

$api_key = 'OKR_LicAes7nLd8CrtPGy41YxBJVvScPT3XIBUI5KJEd';


/* ============================================================
   GET ACTIVE USERS FROM SOURCE SOFTWARE
============================================================ */

$qry_user = "
    SELECT
        sno,
        name,
        mobile,
		display_username,
        email,
        userid,
        designation
    FROM user
    WHERE company_id = '527'
      AND LOWER(user_status) = 'active'
    ORDER BY sno ASC
";

$rs_user = mysqli_query(
    $conn,
    $qry_user
) or die(mysqli_error($conn));


$users = array();


while ($row = mysqli_fetch_assoc($rs_user))
{
    $users[] = array(

        /*
            Source software ki unique user primary ID
        */
        'source_user_id' => $row['sno'],

        /*
            User name
        */
        'name' => $row['name'],
        'display_username' => $row['display_username'],

        /*
            Contact / Mobile
        */
        'contact' => $row['mobile'],

        /*
            Email
        */
        'email' => $row['email'],

        /*
            ERP User ID / Employee Code
        */
        'userid' => $row['userid'],

        /*
            Designation
        */
        'designation' => $row['designation']
    );
}


/* ============================================================
   NO USERS FOUND
============================================================ */

if (php8_count($users) == 0)
{
    echo 'No active users found.';
    exit;
}


/* ============================================================
   SPLIT INTO BATCHES OF 500
============================================================ */

$batches = array_chunk(
    $users,
    500
);


/* ============================================================
   SEND EACH BATCH
============================================================ */

foreach ($batches as $batch_number => $batch)
{
    $payload = array(
        'users' => $batch
    );


    $json_payload = json_encode(
        $payload
    );


    $ch = curl_init();


    curl_setopt(
        $ch,
        CURLOPT_URL,
        $user_api_url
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