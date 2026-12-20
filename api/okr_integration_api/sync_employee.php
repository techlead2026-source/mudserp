<?php

$config_link = $_SERVER['DOCUMENT_ROOT'].'/config.php';
include($config_link);

/* ============================================================
   API CONFIGURATION
============================================================ */

$employee_api_url = 'https://v1app.borgerp.com/api/okr/employees.php';

$api_key = 'OKR_LicAes7nLd8CrtPGy41YxBJVvScPT3XIBUI5KJEd';


/* ============================================================
   GET EMPLOYEES FROM SOURCE SOFTWARE
============================================================ */

$qry_employee = "
    SELECT
        sno,
        eid,
        name,
        full_name,
        dob,
        gender,
        join_date,
        designation,
        department,
        status,
        contact,
        email
    FROM employee where company ='Muds Management Private Limited' AND status NOT IN ('Resigned', 'Terminated', 'Absconded')
    ORDER BY sno ASC
";

$rs_employee = mysqli_query(
    $conn,
    $qry_employee
) or die(mysqli_error($conn));


$employees = array();


while ($row = mysqli_fetch_assoc($rs_employee))
{
    $full_name = trim($row['full_name']);


    $employees[] = array(

        'employee_id' => $row['sno'],

        'eid' => $row['eid'],

        'name' => $row['name'],

        'full_name' => $full_name,

        'dob' => $row['dob'],

        'gender' => $row['gender'],

        'join_date' => $row['join_date'],

        'designation' => $row['designation'],

        'department' => $row['department'],

        'status' => $row['status'],

        'contact' => $row['contact'],

        'email' => $row['email']
    );
}


/* ============================================================
   SPLIT INTO BATCHES
============================================================ */

$batches = array_chunk(
    $employees,
    500
);


/* ============================================================
   SEND EACH BATCH
============================================================ */

foreach ($batches as $batch_number => $batch)
{
    $payload = array(
        'employees' => $batch
    );


    $json_payload = json_encode(
        $payload
    );


    $ch = curl_init();


    curl_setopt(
        $ch,
        CURLOPT_URL,
        $employee_api_url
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


    if ($response === false)
    {
        echo 'Batch '.($batch_number + 1).' Error: ';
        echo curl_error($ch);
        echo '<br>';

        curl_close($ch);

        continue;
    }


    $http_code = curl_getinfo(
        $ch,
        CURLINFO_HTTP_CODE
    );


    curl_close(
        $ch
    );


    echo '<h4>';
    echo 'Batch '.($batch_number + 1);
    echo '</h4>';


    echo '<strong>HTTP Code:</strong> ';
    echo $http_code;


    echo '<pre>';
    print_r(
        json_decode($response, true)
    );
    echo '</pre>';
}