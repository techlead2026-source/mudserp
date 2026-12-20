<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */

$config_link = $_SERVER['DOCUMENT_ROOT'].'/config.php';
include($config_link);


/* ============================================================
   API CONFIGURATION
============================================================ */

$attendance_api_url = 'https://v1app.borgerp.com/api/okr/attendance.php';

$api_key = 'OKR_LicAes7nLd8CrtPGy41YxBJVvScPT3XIBUI5KJEd';

$company_id = 527;


/* ============================================================
   HOLIDAY CACHE

   Structure:

   $holiday_cache[year][month][YYYY-MM-DD] = true
============================================================ */

$holiday_cache = array();


/* ============================================================
   WORKING DAYS CACHE

   Structure:

   $working_days_cache[year][month]
============================================================ */

$working_days_cache = array();


/* ============================================================
   GET ALL COMPANY HOLIDAYS

   leave table:

   company_id
   s_date
   e_date

   e_date blank hai to single-day holiday maana jayega.
============================================================ */

$qry_holidays = "
    SELECT
        s_date,
        e_date
    FROM `leave`
    WHERE company_id = '".$company_id."'
      AND s_date IS NOT NULL
      AND s_date != ''
    ORDER BY s_date ASC
";


$rs_holidays = mysqli_query(
    $conn,
    $qry_holidays
) or die(mysqli_error($conn));


while ($row_holiday = mysqli_fetch_assoc($rs_holidays))
{
    /* ========================================================
       HOLIDAY START DATE
    ======================================================== */

    $holiday_start_timestamp = strtotime(
        $row_holiday['s_date']
    );


    if ($holiday_start_timestamp === false)
    {
        continue;
    }


    /* ========================================================
       HOLIDAY END DATE

       e_date blank hai to same date.
    ======================================================== */

    if (
        isset($row_holiday['e_date']) &&
        trim($row_holiday['e_date']) != ''
    )
    {
        $holiday_end_timestamp = strtotime(
            $row_holiday['e_date']
        );


        if ($holiday_end_timestamp === false)
        {
            $holiday_end_timestamp =
                $holiday_start_timestamp;
        }
    }
    else
    {
        $holiday_end_timestamp =
            $holiday_start_timestamp;
    }


    /* ========================================================
       SAFETY

       End start se chhota hua to single date treat karo.
    ======================================================== */

    if (
        $holiday_end_timestamp <
        $holiday_start_timestamp
    )
    {
        $holiday_end_timestamp =
            $holiday_start_timestamp;
    }


    /* ========================================================
       EVERY DATE OF HOLIDAY RANGE SAVE
    ======================================================== */

    $current_holiday_timestamp =
        $holiday_start_timestamp;


    while (
        $current_holiday_timestamp <=
        $holiday_end_timestamp
    )
    {
        $holiday_date = date(
            'Y-m-d',
            $current_holiday_timestamp
        );


        $holiday_year = (int)date(
            'Y',
            $current_holiday_timestamp
        );


        $holiday_month = (int)date(
            'n',
            $current_holiday_timestamp
        );


        if (
            !isset(
                $holiday_cache[
                    $holiday_year
                ]
            )
        )
        {
            $holiday_cache[
                $holiday_year
            ] = array();
        }


        if (
            !isset(
                $holiday_cache[
                    $holiday_year
                ][
                    $holiday_month
                ]
            )
        )
        {
            $holiday_cache[
                $holiday_year
            ][
                $holiday_month
            ] = array();
        }


        $holiday_cache[
            $holiday_year
        ][
            $holiday_month
        ][
            $holiday_date
        ] = true;


        $current_holiday_timestamp = strtotime(
            '+1 day',
            $current_holiday_timestamp
        );
    }
}


/* ============================================================
   FUNCTION: GET TOTAL COMPANY WORKING DAYS

   Rules:

   1. Sunday excluded
   2. Company holiday excluded
   3. Sunday + holiday same date = only once exclude
   4. Past month = complete month
   5. Current month = today tak
============================================================ */

function get_total_working_days(
    $year,
    $month,
    $holiday_cache,
    &$working_days_cache
)
{
    /* ========================================================
       CACHE CHECK
    ======================================================== */

    if (
        isset(
            $working_days_cache[
                $year
            ][
                $month
            ]
        )
    )
    {
        return $working_days_cache[
            $year
        ][
            $month
        ];
    }


    /* ========================================================
       MONTH START
    ======================================================== */

    $month_start = date(
        'Y-m-d',
        strtotime(
            $year.'-'.$month.'-01'
        )
    );


    /* ========================================================
       MONTH END
    ======================================================== */

    $month_end = date(
        'Y-m-t',
        strtotime(
            $month_start
        )
    );


    $today = date('Y-m-d');


    /* ========================================================
       CURRENT MONTH

       Future date ko working day me count nahi karenge.
    ======================================================== */

    if (
        $year == (int)date('Y') &&
        $month == (int)date('n')
    )
    {
        $working_end_date = $today;
    }
    else
    {
        $working_end_date = $month_end;
    }


    /* ========================================================
       FUTURE MONTH SAFETY

       Agar attendance me galat future date ho to 0.
    ======================================================== */

    if ($month_start > $today)
    {
        if (
            !isset(
                $working_days_cache[
                    $year
                ]
            )
        )
        {
            $working_days_cache[
                $year
            ] = array();
        }


        $working_days_cache[
            $year
        ][
            $month
        ] = 0;


        return 0;
    }


    /* ========================================================
       CALCULATE WORKING DAYS
    ======================================================== */

    $total_working_days = 0;


    $current_date = strtotime(
        $month_start
    );


    $last_date = strtotime(
        $working_end_date
    );


    while ($current_date <= $last_date)
    {
        $date_value = date(
            'Y-m-d',
            $current_date
        );


        /*
           date('N')

           Monday    = 1
           Tuesday   = 2
           Wednesday = 3
           Thursday  = 4
           Friday    = 5
           Saturday  = 6
           Sunday    = 7
        */

        $day_number = (int)date(
            'N',
            $current_date
        );


        /* ====================================================
           SUNDAY EXCLUDE
        ==================================================== */

        if ($day_number == 7)
        {
            $current_date = strtotime(
                '+1 day',
                $current_date
            );

            continue;
        }


        /* ====================================================
           COMPANY HOLIDAY EXCLUDE
        ==================================================== */

        if (
            isset(
                $holiday_cache[
                    $year
                ][
                    $month
                ][
                    $date_value
                ]
            )
        )
        {
            $current_date = strtotime(
                '+1 day',
                $current_date
            );

            continue;
        }


        /* ====================================================
           WORKING DAY
        ==================================================== */

        $total_working_days++;


        $current_date = strtotime(
            '+1 day',
            $current_date
        );
    }


    /* ========================================================
       SAVE WORKING DAYS CACHE
    ======================================================== */

    if (
        !isset(
            $working_days_cache[
                $year
            ]
        )
    )
    {
        $working_days_cache[
            $year
        ] = array();
    }


    $working_days_cache[
        $year
    ][
        $month
    ] = $total_working_days;


    return $total_working_days;
}





$current_year = date('Y');

// $qry_attendance = "
    // SELECT
        // empid,
        // YEAR(date) AS attendance_year,
        // MONTH(date) AS attendance_month,
        // COUNT(
            // DISTINCT DATE(date)
        // ) AS present_days

    // FROM attendance

    // WHERE company_id = '".$company_id."'

      // AND YEAR(date) = '".$current_year."'

      // AND empid IS NOT NULL
      // AND empid != ''

      // AND date IS NOT NULL
      // AND date != ''

    // GROUP BY
        // empid,
        // YEAR(date),
        // MONTH(date)

    // ORDER BY
        // attendance_year ASC,
        // attendance_month ASC,
        // empid ASC
// ";


$qry_attendance = "
    SELECT
        a.empid,
        YEAR(a.date) AS attendance_year,
        MONTH(a.date) AS attendance_month,

        (
            COUNT(
                DISTINCT DATE(a.date)
            )
            -
            (
                SELECT COUNT(DISTINCT DATE(rl.s_date)) * 0.5
                FROM request_leave rl
                WHERE rl.company_id = '527'
                  AND rl.user_id = a.empid
                  AND rl.type = 'HD-CL'
                  AND LOWER(TRIM(rl.status)) = 'approved'
                  AND YEAR(rl.s_date) = YEAR(a.date)
                  AND MONTH(rl.s_date) = MONTH(a.date)
                  AND EXISTS
                  (
                      SELECT 1
                      FROM attendance a2
                      WHERE a2.company_id = a.company_id
                        AND a2.empid = a.empid
                        AND DATE(a2.date) = DATE(rl.s_date)
                  )
            )
        ) AS present_days

    FROM attendance a

    WHERE a.company_id = '".$company_id."'

      AND YEAR(a.date) = '".$current_year."'

      AND a.empid IS NOT NULL
      AND a.empid != ''

      AND a.date IS NOT NULL
      AND a.date != ''

    GROUP BY
        a.empid,
        YEAR(a.date),
        MONTH(a.date)

    ORDER BY
        attendance_year ASC,
        attendance_month ASC,
        a.empid ASC
";

$rs_attendance = mysqli_query(
    $conn,
    $qry_attendance
) or die(mysqli_error($conn));


/* ============================================================
   FINAL API DATA
============================================================ */

$attendance_data = array();


/* ============================================================
   LOOP ATTENDANCE SUMMARY
============================================================ */

while (
    $row_attendance =
    mysqli_fetch_assoc($rs_attendance)
)
{
    /* ========================================================
       ATTENDANCE EMPLOYEE ID

       attendance.empid directly API me eid ke naam se jayega.
    ======================================================== */

    $eid = trim(
        $row_attendance['empid']
    );


    if ($eid == '')
    {
        continue;
    }


    /* ========================================================
       YEAR
    ======================================================== */

    $year = (int)$row_attendance[
        'attendance_year'
    ];


    /* ========================================================
       MONTH
    ======================================================== */

    $month = (int)$row_attendance[
        'attendance_month'
    ];


    /* ========================================================
       PRESENT DAYS

       Same date par multiple punch ho to bhi
       COUNT DISTINCT DATE ki wajah se 1 day count hoga.
    ======================================================== */

    $present_days = (float)$row_attendance[
        'present_days'
    ];


    /* ========================================================
       INVALID MONTH / YEAR
    ======================================================== */

    if (
        $month < 1 ||
        $month > 12 ||
        $year < 2000 ||
        $year > 2100
    )
    {
        continue;
    }


    /* ========================================================
       GET COMPANY WORKING DAYS

       Sunday minus
       +
       Company holidays minus
    ======================================================== */

    $total_working_days =
        get_total_working_days(
            $year,
            $month,
            $holiday_cache,
            $working_days_cache
        );


    /* ========================================================
       ADD API RECORD
    ======================================================== */

    $attendance_data[] = array(

        'eid' => $eid,

        'month' => $month,

        'year' => $year,

        'total_working_days' =>
            $total_working_days,

        'present_days' =>
            $present_days

    );
}


/* ============================================================
   NO ATTENDANCE
============================================================ */

if (php8_count($attendance_data) == 0)
{
    echo 'No attendance data found.';

    exit;
}


/* ============================================================
   OPTIONAL DEBUG

   Agar pehle API hit kiye bina data check karna hai,
   temporarily uncomment kar dena.
============================================================ */

/*

echo '<pre>';

echo 'Total Attendance Summary Records: ';
echo count($attendance_data);

echo "\n\n";

print_r($attendance_data);

echo '</pre>';

exit;

*/


/* ============================================================
   CREATE API BATCHES

   Important:

   500 raw attendance rows nahi.

   500 summarized employee/month/year records
   ek API request me jayenge.
============================================================ */

$batches = array_chunk(
    $attendance_data,
    500
);


/* ============================================================
   TOTAL COUNTERS
============================================================ */

$total_batches = php8_count($batches);

$total_records_sent = 0;


/* ============================================================
   SEND EACH BATCH TO BORG
============================================================ */

foreach (
    $batches as
    $batch_number => $batch
)
{
    /* ========================================================
       PAYLOAD
    ======================================================== */

    $payload = array(
        'attendance' => $batch
    );


    $json_payload = json_encode(
        $payload
    );


    /* ========================================================
       JSON ERROR
    ======================================================== */

    if ($json_payload === false)
    {
        echo '<h4>';

        echo 'Batch '.($batch_number + 1);

        echo ' JSON Error';

        echo '</h4>';


        continue;
    }


    /* ========================================================
       CURL START
    ======================================================== */

    $ch = curl_init();


    curl_setopt(
        $ch,
        CURLOPT_URL,
        $attendance_api_url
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
       API CALL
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

        echo 'Batch '.($batch_number + 1);

        echo ' Error';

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
       RECORD COUNT
    ======================================================== */

    $records_sent = php8_count(
        $batch
    );


    $total_records_sent +=
        $records_sent;


    /* ========================================================
       SHOW BATCH RESULT
    ======================================================== */

    echo '<hr>';


    echo '<h4>';

    echo 'Attendance Batch ';
    echo ($batch_number + 1);
    echo ' of ';
    echo $total_batches;

    echo '</h4>';


    echo '<strong>Records Sent:</strong> ';

    echo $records_sent;


    echo '<br>';


    echo '<strong>HTTP Code:</strong> ';

    echo $http_code;


    echo '<br>';


    /* ========================================================
       API RESPONSE
    ======================================================== */

    echo '<strong>API Response:</strong>';


    echo '<pre>';


    $decoded_response = json_decode(
        $response,
        true
    );


    if (
        is_array(
            $decoded_response
        )
    )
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


/* ============================================================
   FINAL SOURCE SYNC SUMMARY
============================================================ */

echo '<hr>';


echo '<h3>';
echo 'Attendance Sync Completed';
echo '</h3>';


echo '<strong>Total Summary Records:</strong> ';

echo php8_count(
    $attendance_data
);


echo '<br>';


echo '<strong>Total API Batches:</strong> ';

echo $total_batches;


echo '<br>';


echo '<strong>Total Records Sent:</strong> ';

echo $total_records_sent;


echo '<br>';

?>