<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */

$config_link = $_SERVER['DOCUMENT_ROOT'].'/config.php';
include($config_link);


/* ============================================================
   API CONFIGURATION
============================================================ */

$task_api_url = 'https://v1app.borgerp.com/api/okr/tasks.php';

$api_key = 'OKR_LicAes7nLd8CrtPGy41YxBJVvScPT3XIBUI5KJEd';

$company_id = 527;


/* ============================================================
   GET TASK DATA

   No JOIN
   No GROUP BY

   Normal task rows lenge.
============================================================ */

// $qry_task = "
    // SELECT
        // sno,
        // emp_id,
        // add_date,
        // status
    // FROM task_content
    // WHERE company_id = '".$company_id."'
      // AND emp_id IS NOT NULL
      // AND emp_id != ''
      // AND add_date IS NOT NULL
      // AND add_date != ''
    // ORDER BY sno ASC
// ";
// $rs_task = mysqli_query(
    // $conn,
    // $qry_task
// ) or die(mysqli_error($conn));


$current_year = date('Y');

$qry_task = "
    SELECT
        sno,
        emp_id,
        add_date,
        status
    FROM task_content
    WHERE company_id = '".$company_id."'
      AND DATE(add_date) BETWEEN '".$current_year."-01-01' AND '".$current_date."'
      AND emp_id IS NOT NULL
      AND emp_id != ''
      AND add_date IS NOT NULL
      AND add_date != ''
    ORDER BY sno ASC
";

$rs_task = mysqli_query(
    $conn,
    $qry_task
) or die(mysqli_error($conn));


/* ============================================================
   TASK SUMMARY ARRAY

   Structure:

   $task_summary[user_sno][year][month]

============================================================ */

$task_summary = array();


/* ============================================================
   LOOP TASKS
============================================================ */

while ($row_task = mysqli_fetch_assoc($rs_task))
{
    /* --------------------------------------------------------
       Task date
    -------------------------------------------------------- */

    $add_date = $row_task['add_date'];


    $timestamp = strtotime(
        $add_date
    );


    if ($timestamp === false)
    {
        continue;
    }


    /* --------------------------------------------------------
       Get month/year from add_date
    -------------------------------------------------------- */

    $task_month = (int)date(
        'n',
        $timestamp
    );


    $task_year = (int)date(
        'Y',
        $timestamp
    );


    /* --------------------------------------------------------
       Task Status
    -------------------------------------------------------- */

    $task_status = trim(
        $row_task['status']
    );


    /* --------------------------------------------------------
       emp_id can contain:

       48
       OR
       48,56,63

       So split it.
    -------------------------------------------------------- */

    $employee_ids = explode(
        ',',
        $row_task['emp_id']
    );


    /* ========================================================
       LOOP EMPLOYEES OF THIS TASK
    ======================================================== */

    foreach ($employee_ids as $emp_id)
    {
        $emp_id = trim(
            $emp_id
        );


        /* ----------------------------------------------------
           Invalid/blank employee
        ---------------------------------------------------- */

        if ($emp_id == '')
        {
            continue;
        }


        $emp_id = (int)$emp_id;


        if ($emp_id <= 0)
        {
            continue;
        }


        /* ====================================================
           OPTIONAL USER VERIFICATION

           No JOIN.

           task_Content.emp_id contains user.sno.
           Check that user actually exists for company 527.
        ==================================================== */

        $qry_user = "
            SELECT
                sno,
                userid,
                name
            FROM user
            WHERE sno = '".$emp_id."'
              AND company_id = '".$company_id."'
            LIMIT 1
        ";

        $rs_user = mysqli_query(
            $conn,
            $qry_user
        ) or die(mysqli_error($conn));


        /* ----------------------------------------------------
           User does not exist
        ---------------------------------------------------- */

        if (mysqli_num_rows($rs_user) == 0)
        {
            continue;
        }


        $row_user = mysqli_fetch_assoc(
            $rs_user
        );


        /*
            Users API me:

            source_user_id = source user.sno

            bheja gaya tha.

            Therefore same value Task API me jayegi.
        */

        $source_user_id = $row_user['sno'];


        /* ====================================================
           INITIALIZE USER/MONTH/YEAR
        ==================================================== */

        if (
            !isset(
                $task_summary[
                    $source_user_id
                ][
                    $task_year
                ][
                    $task_month
                ]
            )
        )
        {
            $task_summary[
                $source_user_id
            ][
                $task_year
            ][
                $task_month
            ] = array(

                'source_user_id' => $source_user_id,

                'month' => $task_month,

                'year' => $task_year,

                'total_task' => 0,

                'completed_task' => 0
            );
        }


        /* ====================================================
           TOTAL TASK +1
        ==================================================== */

        $task_summary[
            $source_user_id
        ][
            $task_year
        ][
            $task_month
        ][
            'total_task'
        ]++;


        /* ====================================================
           COMPLETED TASK +1

           Case insensitive:

           Completed
           completed
           COMPLETED

           sab accept honge.
        ==================================================== */

        if (
            strtolower($task_status)
            == 'completed'
        )
        {
            $task_summary[
                $source_user_id
            ][
                $task_year
            ][
                $task_month
            ][
                'completed_task'
            ]++;
        }
    }
}


/* ============================================================
   CONVERT SUMMARY TO SIMPLE ARRAY
============================================================ */

$tasks = array();


foreach ($task_summary as $user_data)
{
    foreach ($user_data as $year_data)
    {
        foreach ($year_data as $month_data)
        {
            $tasks[] = $month_data;
        }
    }
}


/* ============================================================
   NO DATA
============================================================ */

if (php8_count($tasks) == 0)
{
    echo 'No task data found.';

    exit;
}


/* ============================================================
   OPTIONAL:
   UNCOMMENT THIS FIRST IF YOU WANT TO CHECK DATA
============================================================ */

/*
echo '<pre>';

print_r($tasks);

echo '</pre>';

exit;
*/


/* ============================================================
   SPLIT INTO 500 RECORD BATCHES
============================================================ */

$batches = array_chunk(
    $tasks,
    500
);


/* ============================================================
   SEND TO TASK API
============================================================ */

foreach ($batches as $batch_number => $batch)
{
    /* --------------------------------------------------------
       API Payload
    -------------------------------------------------------- */

    $payload = array(
        'tasks' => $batch
    );


    $json_payload = json_encode(
        $payload
    );


    /* ========================================================
       CURL
    ======================================================== */

    $ch = curl_init();


    curl_setopt(
        $ch,
        CURLOPT_URL,
        $task_api_url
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
       EXECUTE API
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

        echo curl_error(
            $ch
        );

        echo '</pre>';


        curl_close(
            $ch
        );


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

    echo php8_count(
        $batch
    );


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