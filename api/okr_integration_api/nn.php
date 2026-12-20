<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */

$config_link = $_SERVER['DOCUMENT_ROOT'].'/config.php';

include($config_link);


/* ============================================================
   API CONFIGURATION
============================================================ */

$revenue_api_url =
    'https://v1app.borgerp.com/api/okr/revenue.php';


$api_key =
    'OKR_LicAes7nLd8CrtPGy41YxBJVvScPT3XIBUI5KJEd';


/* ============================================================
   COMPANY CONFIGURATION
============================================================ */

$company_id = 527;

$company_name = 'Muds Management Private Limited';


/* ============================================================
   FINANCIAL YEAR

   April - March

   Current date ke according automatically FY niklega.

   Example:
   Sep 2026
   FY = 2026-04-01 to 2027-03-31
============================================================ */

$current_month = (int)date('n');

$current_year = (int)date('Y');


if ($current_month >= 4)
{
    $fy_start_year = $current_year;
    $fy_end_year = $current_year + 1;
}
else
{
    $fy_start_year = $current_year - 1;
    $fy_end_year = $current_year;
}


$fy_start_date =
    $fy_start_year.'-04-01';


$fy_end_date =
    $fy_end_year.'-03-31';


/* ============================================================
   MONTH ARRAYS

   Key = month number
============================================================ */

$financial_months = array(
    '04',
    '05',
    '06',
    '07',
    '08',
    '09',
    '10',
    '11',
    '12',
    '01',
    '02',
    '03'
);


/* ============================================================
   FINAL REVENUE PAYLOAD
============================================================ */

$revenue_achievement = array();


/* ============================================================
   GET ALL USERS

   IMPORTANT:

   user.userid API me jayega.

   user.sno internal source calculations ke liye use hoga.
============================================================ */

$qry_users = "
    SELECT
        sno,
        userid,
        display_username,
        name

    FROM user

    WHERE company_id = '".$company_id."'

      AND userid IS NOT NULL

      AND userid != ''

      AND user_status = 'Active'

    ORDER BY sno ASC
";


$rs_users = mysqli_query(
    $conn,
    $qry_users
) or die(mysqli_error($conn));


/* ============================================================
   LOOP ALL USERS
============================================================ */

while ($row_user_main = mysqli_fetch_assoc($rs_users))
{
    /* ========================================================
       CURRENT USER
    ======================================================== */

    $user_sno = (int)$row_user_main['sno'];

    $userid = trim(
        $row_user_main['userid']
    );


    if ($userid == '')
    {
        continue;
    }


    /* ========================================================
       GET EMPLOYEE JOIN DATE

       employee.eid = user.userid
    ======================================================== */

    $userid_sql = mysqli_real_escape_string(
        $conn,
        $userid
    );


    $company_name_sql = mysqli_real_escape_string(
        $conn,
        $company_name
    );


    $qry_employee = "
        SELECT
            join_date
        FROM employee

        WHERE company = '".$company."'

          AND eid = '".$userid_sql."'

        LIMIT 1
    ";


    $result_employee = mysqli_query(
        $conn,
        $qry_employee
    ) or die(mysqli_error($conn));


    if (
        mysqli_num_rows(
            $result_employee
        ) == 0
    )
    {
        /*
           Employee record nahi hai to skip.
        */

        continue;
    }


    $row_employee = mysqli_fetch_assoc(
        $result_employee
    );


    if (
        empty(
            $row_employee['join_date']
        ) ||
        $row_employee['join_date'] == '0000-00-00'
    )
    {
        $date_of_joining = $fy_start_date;
    }
    else
    {
        $date_of_joining = date(
            'Y-m-d',
            strtotime(
                $row_employee['join_date']
            )
        );
    }


    /* ========================================================
       REVENUE ARRAYS FOR THIS USER
    ======================================================== */

    $months = array(
        '04' => 0,
        '05' => 0,
        '06' => 0,
        '07' => 0,
        '08' => 0,
        '09' => 0,
        '10' => 0,
        '11' => 0,
        '12' => 0,
        '01' => 0,
        '02' => 0,
        '03' => 0
    );


    $credit_months = array(
        '04' => 0,
        '05' => 0,
        '06' => 0,
        '07' => 0,
        '08' => 0,
        '09' => 0,
        '10' => 0,
        '11' => 0,
        '12' => 0,
        '01' => 0,
        '02' => 0,
        '03' => 0
    );


    $milestone_months = array();

    $credit_ids = array();


    /* ========================================================
       CHECK WHETHER USER HAS OWN CREATED TICKETS
    ======================================================== */

    $qry_check = "
        SELECT
            tkt_id

        FROM support_tktdetails

        WHERE add_by = '".$user_sno."'

          AND DATE(date) >= '".$date_of_joining."'

          AND company_id = '".$company_id."'

        LIMIT 1
    ";


    $rs_check = mysqli_query(
        $conn,
        $qry_check
    ) or die(mysqli_error($conn));


    /* ========================================================
       CASE 1

       User created tickets himself.
    ======================================================== */

    if (
        mysqli_num_rows(
            $rs_check
        ) > 0
    )
    {
        $qry_tickets = "
            SELECT
                *

            FROM support_tktdetails

            WHERE add_by = '".$user_sno."'

              AND DATE(date) >= '".$date_of_joining."'

              AND company_id = '".$company_id."'
        ";
    }


    /* ========================================================
       CASE 2

       Revenue based on assigned tickets/invoices.
    ======================================================== */

    else
    {
        /* ====================================================
           GET USER INVOICES
        ==================================================== */

        $invoice_no = array();


        $qry_ii = "
            SELECT
                invoice_no

            FROM invoice

            WHERE order_by = '".$userid_sql."'
        ";


        $rs_li = mysqli_query(
            $conn,
            $qry_ii
        ) or die(mysqli_error($conn));


        while (
            $row_ii =
            mysqli_fetch_assoc($rs_li)
        )
        {
            if (
                isset(
                    $row_ii['invoice_no']
                ) &&
                trim(
                    $row_ii['invoice_no']
                ) != ''
            )
            {
                $invoice_no[] =
                    $row_ii['invoice_no'];
            }
        }


        /* ====================================================
           NO INVOICE = NO REVENUE
        ==================================================== */

        if (php8_count($invoice_no) == 0)
        {
            /*
               Still 0 values API me bhejne hain,
               isliye ticket query impossible condition rakhenge.
            */

            $qry_tickets = "
                SELECT
                    *
                FROM support_tktdetails
                WHERE 1 = 0
            ";
        }
        else
        {
            /* =================================================
               ESCAPE INVOICE NUMBERS
            ================================================= */

            $escaped_invoice_no = array();


            foreach (
                $invoice_no as $invoice_value
            )
            {
                $escaped_invoice_no[] =
                    "'".
                    mysqli_real_escape_string(
                        $conn,
                        $invoice_value
                    ).
                    "'";
            }


            $invoice_no_str =
                implode(
                    ',',
                    $escaped_invoice_no
                );


            /* =================================================
               GET SALES MAXIDS
            ================================================= */

            $maxid = array();


            $qry_sales_ass = "
                SELECT
                    maxid

                FROM sales

                WHERE invoice IN (
                    ".$invoice_no_str."
                )
            ";


            $rs_li_sales = mysqli_query(
                $conn,
                $qry_sales_ass
            ) or die(mysqli_error($conn));


            while (
                $row_sales =
                mysqli_fetch_assoc(
                    $rs_li_sales
                )
            )
            {
                if (
                    isset(
                        $row_sales['maxid']
                    ) &&
                    trim(
                        $row_sales['maxid']
                    ) != ''
                )
                {
                    $maxid[] =
                        $row_sales['maxid'];
                }
            }


            /* =================================================
               NO SALES MAXID
            ================================================= */

            if (php8_count($maxid) == 0)
            {
                $qry_tickets = "
                    SELECT
                        *
                    FROM support_tktdetails
                    WHERE 1 = 0
                ";
            }
            else
            {
                $escaped_maxid = array();


                foreach (
                    $maxid as $maxid_value
                )
                {
                    $escaped_maxid[] =
                        "'".
                        mysqli_real_escape_string(
                            $conn,
                            $maxid_value
                        ).
                        "'";
                }


                $maxid_str =
                    implode(
                        ',',
                        $escaped_maxid
                    );


                /* =============================================
                   GET SALES_PRE TICKET IDS
                ============================================= */

                $ticket_id_array = array();


                $qry_sales_pre_tkt = "
                    SELECT
                        ticket_id

                    FROM sales_pre

                    WHERE maxid IN (
                        ".$maxid_str."
                    )
                ";


                $qry_sales_pre1 = mysqli_query(
                    $conn,
                    $qry_sales_pre_tkt
                ) or die(mysqli_error($conn));


                while (
                    $row_sales_pre_1 =
                    mysqli_fetch_assoc(
                        $qry_sales_pre1
                    )
                )
                {
                    if (
                        isset(
                            $row_sales_pre_1[
                                'ticket_id'
                            ]
                        ) &&
                        trim(
                            $row_sales_pre_1[
                                'ticket_id'
                            ]
                        ) != ''
                    )
                    {
                        $ticket_id_array[] =
                            $row_sales_pre_1[
                                'ticket_id'
                            ];
                    }
                }


                /* =============================================
                   CONVERT FINAL TICKET IDS
                ============================================= */

                $final_tkt_ids = array();


                foreach (
                    $ticket_id_array as $ticket
                )
                {
                    $ticket = trim($ticket);


                    if ($ticket == '')
                    {
                        continue;
                    }


                    if (
                        substr(
                            $ticket,
                            -1
                        ) == 'A'
                    )
                    {
                        $parts = explode(
                            ' ',
                            $ticket
                        );


                        $final_tkt_ids[] =
                            $parts[0];
                    }
                    else
                    {
                        $ticket_sql =
                            mysqli_real_escape_string(
                                $conn,
                                $ticket
                            );


                        $qry_sub = "
                            SELECT
                                tkt_id

                            FROM support_tktdetails

                            WHERE sub_ticket =
                                '".$ticket_sql."'

                              AND company_id =
                                '".$company_id."'

                            LIMIT 1
                        ";


                        $rs_sub = mysqli_query(
                            $conn,
                            $qry_sub
                        ) or die(
                            mysqli_error($conn)
                        );


                        if (
                            $row_sub =
                            mysqli_fetch_assoc(
                                $rs_sub
                            )
                        )
                        {
                            $final_tkt_ids[] =
                                $row_sub[
                                    'tkt_id'
                                ];
                        }
                    }
                }


                $final_tkt_ids =
                    array_unique(
                        $final_tkt_ids
                    );


                /* =============================================
                   FINAL ASSIGNED TICKETS
                ============================================= */

                if (
                    php8_count(
                        $final_tkt_ids
                    ) == 0
                )
                {
                    $qry_tickets = "
                        SELECT *
                        FROM support_tktdetails
                        WHERE 1 = 0
                    ";
                }
                else
                {
                    $escaped_tickets =
                        array();


                    foreach (
                        $final_tkt_ids
                        as
                        $ticket_value
                    )
                    {
                        $escaped_tickets[] =
                            "'".
                            mysqli_real_escape_string(
                                $conn,
                                $ticket_value
                            ).
                            "'";
                    }


                    $tkt_id_str =
                        implode(
                            ',',
                            $escaped_tickets
                        );


                    $qry_tickets = "
                        SELECT
                            *

                        FROM support_tktdetails

                        WHERE assign_to =
                            '".$userid_sql."'

                          AND DATE(date) >=
                            '".$date_of_joining."'

                          AND tkt_id IN (
                            ".$tkt_id_str."
                          )

                          AND company_id =
                            '".$company_id."'
                    ";
                }
            }
        }
    }


    /* ========================================================
       GET TICKETS
    ======================================================== */

    $rs_tickets = mysqli_query(
        $conn,
        $qry_tickets
    ) or die(mysqli_error($conn));


    /* ========================================================
       LOOP TICKETS
    ======================================================== */

    while (
        $row_tickets =
        mysqli_fetch_assoc(
            $rs_tickets
        )
    )
    {
        /* ====================================================
           FINAL TICKET ID
        ==================================================== */

        if (
            isset(
                $row_tickets[
                    'sub_ticket'
                ]
            ) &&
            trim(
                $row_tickets[
                    'sub_ticket'
                ]
            ) != ''
        )
        {
            if (
                $row_tickets[
                    'sub_ticket'
                ] == ' A'
            )
            {
                $tkt_id = trim(
                    $row_tickets[
                        'tkt_id'
                    ].
                    $row_tickets[
                        'sub_ticket'
                    ]
                );
            }
            else
            {
                $tkt_id = trim(
                    $row_tickets[
                        'sub_ticket'
                    ]
                );
            }
        }
        else
        {
            $tkt_id = trim(
                $row_tickets[
                    'tkt_id'
                ]
            );
        }


        if ($tkt_id == '')
        {
            continue;
        }


        $tkt_id_sql =
            mysqli_real_escape_string(
                $conn,
                $tkt_id
            );


        /* ====================================================
           SALES REVENUE
        ==================================================== */

        $qry_sale_pre = "
            SELECT
                maxid,
                rate,
                milestone_stage

            FROM sales_pre

            WHERE ticket_id =
                '".$tkt_id_sql."'

              AND milestone_stage
                IS NOT NULL

              AND milestone_stage != ''

              AND milestone_stage NOT IN
              (
                'Legal Heir',
                'Stamp Paper',
                'Gazette',
                'Sucession'
              )
        ";


        $rs_sale_pre = mysqli_query(
            $conn,
            $qry_sale_pre
        ) or die(mysqli_error($conn));


        while (
            $row_sale_pre =
            mysqli_fetch_assoc(
                $rs_sale_pre
            )
        )
        {
            $sale_maxid =
                $row_sale_pre[
                    'maxid'
                ];


            $rate =
                (float)$row_sale_pre[
                    'rate'
                ];


            $stage =
                trim(
                    $row_sale_pre[
                        'milestone_stage'
                    ]
                );


            if ($stage == '')
            {
                $stage =
                    'NO MILESTONE';
            }


            /* =================================================
               INITIALIZE MILESTONE MONTH ARRAY
            ================================================= */

            if (
                !isset(
                    $milestone_months[
                        $stage
                    ]
                )
            )
            {
                $milestone_months[
                    $stage
                ] = array(
                    '04' => 0,
                    '05' => 0,
                    '06' => 0,
                    '07' => 0,
                    '08' => 0,
                    '09' => 0,
                    '10' => 0,
                    '11' => 0,
                    '12' => 0,
                    '01' => 0,
                    '02' => 0,
                    '03' => 0
                );
            }


            $sale_maxid_sql =
                mysqli_real_escape_string(
                    $conn,
                    $sale_maxid
                );


            /* =================================================
               GET SALE DATE
            ================================================= */

            $qry_sales = "
                SELECT
                    p_date

                FROM sales

                WHERE maxid =
                    '".$sale_maxid_sql."'

                  AND p_date >=
                    '".$fy_start_date."'

                  AND p_date <=
                    '".$fy_end_date."'

                  AND company =
                    '".$company_name_sql."'
            ";


            $rs_sales = mysqli_query(
                $conn,
                $qry_sales
            ) or die(mysqli_error($conn));


            while (
                $row_sales =
                mysqli_fetch_assoc(
                    $rs_sales
                )
            )
            {
                $sale_month = date(
                    'm',
                    strtotime(
                        $row_sales[
                            'p_date'
                        ]
                    )
                );


                if (
                    isset(
                        $months[
                            $sale_month
                        ]
                    )
                )
                {
                    $months[
                        $sale_month
                    ] += $rate;
                }


                if (
                    isset(
                        $milestone_months[
                            $stage
                        ][
                            $sale_month
                        ]
                    )
                )
                {
                    $milestone_months[
                        $stage
                    ][
                        $sale_month
                    ] += $rate;
                }
            }
        }
    }


    /* ========================================================
       GET FINAL PAYMENT PER MONTH
    ======================================================== */

    $final_payment_per_month = array(
        '04' => 0,
        '05' => 0,
        '06' => 0,
        '07' => 0,
        '08' => 0,
        '09' => 0,
        '10' => 0,
        '11' => 0,
        '12' => 0,
        '01' => 0,
        '02' => 0,
        '03' => 0
    );


    foreach (
        $milestone_months
        as
        $stage => $stage_data
    )
    {
        if (
            strtolower(
                trim($stage)
            ) == 'final payment'
        )
        {
            foreach (
                $stage_data
                as
                $month_no => $value
            )
            {
                $final_payment_per_month[
                    $month_no
                ] = (float)$value;
            }
        }
    }


    /* ========================================================
       EMPLOYEE EXPENSE

       First determine condition same as old code.
    ======================================================== */

    $qry_check_expense = "
        SELECT
            1

        FROM support_tktdetails

        WHERE add_by = '".$user_sno."'

          AND DATE(date) >=
            '".$date_of_joining."'

          AND company_id =
            '".$company_id."'

        LIMIT 1
    ";


    $rs_check_expense =
        mysqli_query(
            $conn,
            $qry_check_expense
        )
        or die(
            mysqli_error($conn)
        );


    if (
        mysqli_num_rows(
            $rs_check_expense
        ) > 0
    )
    {
        $condition =
            "s.add_by = '".$user_sno."'";
    }
    else
    {
        /*
           Assigned employee case.

           If no ticket array exists then impossible condition.
        */

        if (
            isset($tkt_id_str) &&
            trim($tkt_id_str) != ''
        )
        {
            $condition =
                "s.assign_to = '".$userid_sql."'
                 AND s.tkt_id IN (
                    ".$tkt_id_str."
                 )";
        }
        else
        {
            $condition = "1 = 0";
        }
    }


    /* ========================================================
       EMPLOYEE COMMISSION / FEES EXPENSE
    ======================================================== */

    $qry_emp_exp = "

        SELECT

            SUM(
                CASE
                    WHEN MONTH(p.p_date)=4
                    THEN pp.amt
                    ELSE 0
                END
            ) AS april,

            SUM(
                CASE
                    WHEN MONTH(p.p_date)=5
                    THEN pp.amt
                    ELSE 0
                END
            ) AS may,

            SUM(
                CASE
                    WHEN MONTH(p.p_date)=6
                    THEN pp.amt
                    ELSE 0
                END
            ) AS june,

            SUM(
                CASE
                    WHEN MONTH(p.p_date)=7
                    THEN pp.amt
                    ELSE 0
                END
            ) AS july,

            SUM(
                CASE
                    WHEN MONTH(p.p_date)=8
                    THEN pp.amt
                    ELSE 0
                END
            ) AS august,

            SUM(
                CASE
                    WHEN MONTH(p.p_date)=9
                    THEN pp.amt
                    ELSE 0
                END
            ) AS september,

            SUM(
                CASE
                    WHEN MONTH(p.p_date)=10
                    THEN pp.amt
                    ELSE 0
                END
            ) AS october,

            SUM(
                CASE
                    WHEN MONTH(p.p_date)=11
                    THEN pp.amt
                    ELSE 0
                END
            ) AS november,

            SUM(
                CASE
                    WHEN MONTH(p.p_date)=12
                    THEN pp.amt
                    ELSE 0
                END
            ) AS december,

            SUM(
                CASE
                    WHEN MONTH(p.p_date)=1
                    THEN pp.amt
                    ELSE 0
                END
            ) AS january,

            SUM(
                CASE
                    WHEN MONTH(p.p_date)=2
                    THEN pp.amt
                    ELSE 0
                END
            ) AS february,

            SUM(
                CASE
                    WHEN MONTH(p.p_date)=3
                    THEN pp.amt
                    ELSE 0
                END
            ) AS march

        FROM purchase_pre pp

        INNER JOIN purchase p
            ON pp.maxid = p.maxid

        INNER JOIN support_tktdetails s

            ON pp.ticket_id =

            CASE

                WHEN s.sub_ticket = ' A'
                THEN CONCAT(
                    s.tkt_id,
                    'A'
                )

                WHEN s.sub_ticket IS NULL
                     OR s.sub_ticket = ''
                THEN s.tkt_id

                ELSE s.sub_ticket

            END

        WHERE ".$condition."

          AND DATE(s.date) >=
            '".$date_of_joining."'

          AND pp.acc_n =
            'Commissions and fees'

          AND p.p_date >=
            '".$fy_start_date."'

          AND p.p_date <=
            '".$fy_end_date."'
    ";


    $result_emp_exp = mysqli_query(
        $conn,
        $qry_emp_exp
    ) or die(mysqli_error($conn));


    $row_emp_exp = mysqli_fetch_assoc(
        $result_emp_exp
    );


    /* ========================================================
       EXPENSE VALUES

       NULL => 0
    ======================================================== */

    $expense_months = array(

        '04' => isset(
            $row_emp_exp['april']
        )
        ? (float)$row_emp_exp['april']
        : 0,

        '05' => isset(
            $row_emp_exp['may']
        )
        ? (float)$row_emp_exp['may']
        : 0,

        '06' => isset(
            $row_emp_exp['june']
        )
        ? (float)$row_emp_exp['june']
        : 0,

        '07' => isset(
            $row_emp_exp['july']
        )
        ? (float)$row_emp_exp['july']
        : 0,

        '08' => isset(
            $row_emp_exp['august']
        )
        ? (float)$row_emp_exp['august']
        : 0,

        '09' => isset(
            $row_emp_exp['september']
        )
        ? (float)$row_emp_exp['september']
        : 0,

        '10' => isset(
            $row_emp_exp['october']
        )
        ? (float)$row_emp_exp['october']
        : 0,

        '11' => isset(
            $row_emp_exp['november']
        )
        ? (float)$row_emp_exp['november']
        : 0,

        '12' => isset(
            $row_emp_exp['december']
        )
        ? (float)$row_emp_exp['december']
        : 0,

        '01' => isset(
            $row_emp_exp['january']
        )
        ? (float)$row_emp_exp['january']
        : 0,

        '02' => isset(
            $row_emp_exp['february']
        )
        ? (float)$row_emp_exp['february']
        : 0,

        '03' => isset(
            $row_emp_exp['march']
        )
        ? (float)$row_emp_exp['march']
        : 0
    );


    /* ========================================================
       CALCULATE MONTHLY NET REVENUE

       Formula from existing report:

       Sales
       - Final Payment
       - Commissions and Fees

       = Revenue Achievement
    ======================================================== */

    foreach (
        $financial_months
        as
        $month_number
    )
    {
        $net_revenue =
            (float)$months[
                $month_number
            ]
            -
            (float)$final_payment_per_month[
                $month_number
            ]
            -
            (float)$expense_months[
                $month_number
            ];


        /* ====================================================
           YEAR FOR MONTH

           FY 2026-27:

           Apr-Dec => 2026
           Jan-Mar => 2027
        ==================================================== */

        if (
            (int)$month_number >= 4
        )
        {
            $revenue_year =
                $fy_start_year;
        }
        else
        {
            $revenue_year =
                $fy_end_year;
        }


        /* ====================================================
           ADD PAYLOAD RECORD

           userid = user.userid
        ==================================================== */

        $revenue_achievement[] =
            array(

                'userid' =>
                    $userid,

                'month' =>
                    (int)$month_number,

                'year' =>
                    (int)$revenue_year,

                'achievement_amount' =>
                    round(
                        $net_revenue,
                        2
                    )
            );
    }


    /*
       Reset variables which are user-specific
       and may have been created in assigned case.
    */

    unset($tkt_id_str);

}


/* ============================================================
   NO DATA
============================================================ */

if (
    php8_count(
        $revenue_achievement
    ) == 0
)
{
    echo 'No revenue achievement data found.';

    exit;
}


/* ============================================================
   DEBUG

   API hit se pehle payload check karna ho to uncomment.
============================================================ */

/*

echo '<pre>';

print_r(
    $revenue_achievement
);

echo '</pre>';

exit;

*/


/* ============================================================
   API BATCHES

   Maximum 500 records per request.
============================================================ */

$batches = array_chunk(
    $revenue_achievement,
    500
);


/* ============================================================
   SEND TO BORG API
============================================================ */

foreach (
    $batches
    as
    $batch_number => $batch
)
{
    $payload = array(

        'revenue_achievement' =>
            $batch
    );


    $json_payload =
        json_encode(
            $payload
        );


    $ch = curl_init();


    curl_setopt(
        $ch,
        CURLOPT_URL,
        $revenue_api_url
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

        echo 'Batch '.
             ($batch_number + 1).
             ' Error';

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

    $http_code =
        curl_getinfo(
            $ch,
            CURLINFO_HTTP_CODE
        );


    curl_close($ch);


    /* ========================================================
       OUTPUT
    ======================================================== */

    echo '<hr>';


    echo '<h4>';

    echo 'Revenue Batch '.
         ($batch_number + 1);

    echo '</h4>';


    echo '<strong>Records Sent:</strong> ';

    echo php8_count($batch);


    echo '<br>';


    echo '<strong>HTTP Code:</strong> ';

    echo $http_code;


    echo '<pre>';


    $decoded_response =
        json_decode(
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
   FINAL SUMMARY
============================================================ */

echo '<hr>';

echo '<h3>';
echo 'Revenue Achievement Sync Completed';
echo '</h3>';


echo '<strong>Financial Year:</strong> ';

echo $fy_start_year.
     '-'.
     $fy_end_year;


echo '<br>';


echo '<strong>Total Revenue Records:</strong> ';

echo php8_count(
    $revenue_achievement
);


echo '<br>';


echo '<strong>Total API Batches:</strong> ';

echo php8_count(
    $batches
);

?>