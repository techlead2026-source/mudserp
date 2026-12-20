<?php

include_once('chklogin.php');

if ($val == 1)
{
    require_once('../config.php');

    visited(
        $_SERVER['REMOTE_ADDR'],
        'Visited:Account Manager/Downloaded Banking Transactions With Tickets',
        $_SERVER['REQUEST_URI'],
        $_SERVER['HTTP_REFERER']
    );


    /*
    |--------------------------------------------------------------------------
    | CSV Headers
    |--------------------------------------------------------------------------
    */

    header('Content-Type: text/csv; charset=utf-8');
    header(
        'Content-Disposition: attachment; filename=Banking_Transactions_With_Tickets_' .
        date('Y-m-d_H-i-s') .
        '.csv'
    );

    header('Pragma: no-cache');
    header('Expires: 0');


    /*
    |--------------------------------------------------------------------------
    | Open CSV Output
    |--------------------------------------------------------------------------
    */

    $output = fopen('php://output', 'w');


    /*
    |--------------------------------------------------------------------------
    | UTF-8 BOM
    |--------------------------------------------------------------------------
    */

    fprintf(
        $output,
        chr(0xEF) .
        chr(0xBB) .
        chr(0xBF)
    );


    /*
    |--------------------------------------------------------------------------
    | Get Filters
    |--------------------------------------------------------------------------
    */

    $userid = isset($_GET['userid'])
        ? trim($_GET['userid'])
        : '';

    $bank = isset($_GET['bank'])
        ? trim($_GET['bank'])
        : '';

    $type = isset($_GET['type'])
        ? trim($_GET['type'])
        : '';

    $ticket_id = isset($_GET['t_id'])
        ? trim($_GET['t_id'])
        : '';

    $s_date = isset($_GET['s_date'])
        ? trim($_GET['s_date'])
        : '';

    $e_date = isset($_GET['e_date'])
        ? trim($_GET['e_date'])
        : '';


    /*
    |--------------------------------------------------------------------------
    | Default Financial Year Dates
    |--------------------------------------------------------------------------
    */

    if ($s_date == '' || $e_date == '')
    {
        if (date('m') > 3)
        {
            $year = date('Y');

            $default_s_date =
                $year . '-04-01';

            $default_e_date =
                date('Y-m-d');
        }
        else
        {
            $year =
                date('Y') - 1;

            $default_s_date =
                $year . '-04-01';

            $default_e_date =
                date('Y-m-d');
        }

        if ($s_date == '')
        {
            $s_date =
                $default_s_date;
        }

        if ($e_date == '')
        {
            $e_date =
                $default_e_date;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Normalize Dates
    |--------------------------------------------------------------------------
    */

    if ($s_date != '')
    {
        $s_date =
            date(
                'Y-m-d',
                strtotime($s_date)
            );
    }

    if ($e_date != '')
    {
        $e_date =
            date(
                'Y-m-d',
                strtotime($e_date)
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Build Conditions
    |--------------------------------------------------------------------------
    */

    $conditions = array();

    $conditions[] = "
        company = '" .
        mysqli_real_escape_string(
            $conn,
            $_SESSION['company']
        ) . "'
    ";

    $conditions[] = "
        date BETWEEN '" .
        mysqli_real_escape_string(
            $conn,
            $s_date
        ) . "'
        AND '" .
        mysqli_real_escape_string(
            $conn,
            $e_date
        ) . "'
    ";


    /*
    |--------------------------------------------------------------------------
    | Customer / Creditor / Debitor
    |--------------------------------------------------------------------------
    */

    if (
        $userid != '' &&
        $userid != '%%'
    )
    {
        $conditions[] = "
            name LIKE '%" .
            mysqli_real_escape_string(
                $conn,
                $userid
            ) . "%'
        ";
    }


    /*
    |--------------------------------------------------------------------------
    | Bank Filter
    |--------------------------------------------------------------------------
    */

    if (
        $bank != '' &&
        $bank != '%%'
    )
    {
        $conditions[] = "
            bank LIKE '%" .
            mysqli_real_escape_string(
                $conn,
                $bank
            ) . "%'
        ";
    }


    /*
    |--------------------------------------------------------------------------
    | Transaction Type Filter
    |--------------------------------------------------------------------------
    */

    if (
        $type != '' &&
        $type != '%%'
    )
    {
        $conditions[] = "
            t_type LIKE '" .
            mysqli_real_escape_string(
                $conn,
                $type
            ) . "%'
        ";
    }


    /*
    |--------------------------------------------------------------------------
    | Ticket ID Filter
    |--------------------------------------------------------------------------
    */

    if (
        $ticket_id != '' &&
        $ticket_id != '%%'
    )
    {
        $conditions[] = "
            ticket_id LIKE '%" .
            mysqli_real_escape_string(
                $conn,
                $ticket_id
            ) . "%'
        ";
    }


    $where =
        implode(
            ' AND ',
            $conditions
        );


    /*
    |--------------------------------------------------------------------------
    | Main Query
    |--------------------------------------------------------------------------
    */

    $qrytrans = "
        SELECT *
        FROM bank_trans_with_ticket
        WHERE $where
        ORDER BY date ASC, sno ASC
    ";

    $result1 = mysqli_query(
        $conn,
        $qrytrans
    ) or die(
        mysqli_error($conn)
    );


    /*
    |--------------------------------------------------------------------------
    | Title Rows
    |--------------------------------------------------------------------------
    */

    fputcsv(
        $output,
        array(
            $_SESSION['company']
        )
    );

    fputcsv(
        $output,
        array(
            'Banking Transactions With Tickets',
            'From',
            $s_date,
            'To',
            $e_date
        )
    );

    fputcsv(
        $output,
        array()
    );


    /*
    |--------------------------------------------------------------------------
    | CSV Column Header
    |--------------------------------------------------------------------------
    */

    fputcsv(
        $output,
        array(
            'SNo',
            'T-Type',
            'Ticket Id',
            'Invoice',
            'Milestone Stage',
            'Bank Name',
            'Date',
            'Mode',
            'Ref No',
            'Credit(Cr)',
            'Debit(Dr)',
            'Closing',
            'Account For',
            'Creditor/Debitor',
            'Amount(INR)',
            'Pending Amount'
        )
    );


    /*
    |--------------------------------------------------------------------------
    | Running Closing Balance
    |--------------------------------------------------------------------------
    */

    $closing = 0.00;

    $i = 1;


    /*
    |--------------------------------------------------------------------------
    | Totals
    |--------------------------------------------------------------------------
    */

    $total_credit = 0.00;
    $total_debit = 0.00;
    $total_amount = 0.00;
    $total_pending = 0.00;


    /*
    |--------------------------------------------------------------------------
    | Loop Records
    |--------------------------------------------------------------------------
    */

    while (
        $rowtrans =
        mysqli_fetch_assoc($result1)
    )
    {

        /*
        |--------------------------------------------------------------------------
        | Credit
        |
        | Same logic as banking_ticket.php
        |--------------------------------------------------------------------------
        */

        if (
            $rowtrans['t_type']
            == 'Sale-TDS'
        )
        {
            $credit_val =
                (float)$rowtrans['tds'];
        }
        else
        {
            $credit_val =
                (float)$rowtrans['credit'];
        }


        /*
        |--------------------------------------------------------------------------
        | Debit
        |--------------------------------------------------------------------------
        */

        $debit_val =
            (float)$rowtrans['debit'];


        /*
        |--------------------------------------------------------------------------
        | Closing
        |--------------------------------------------------------------------------
        */

        $closing1 =
            $credit_val -
            $debit_val;

        $closing =
            (float)$closing +
            $closing1;


        /*
        |--------------------------------------------------------------------------
        | Total Amount
        |--------------------------------------------------------------------------
        */

        $amount =
            isset($rowtrans['total_amount'])
            ? (float)$rowtrans['total_amount']
            : 0;


        /*
        |--------------------------------------------------------------------------
        | Pending Amount
        |
        | Same as current banking_ticket listing:
        |
        | ceil(total_amount - credit)
        |--------------------------------------------------------------------------
        */

        $pending_amount =
            ceil(
                $amount -
                (float)$rowtrans['credit']
            );


        /*
        |--------------------------------------------------------------------------
        | Totals
        |--------------------------------------------------------------------------
        */

        $total_credit +=
            $credit_val;

        $total_debit +=
            $debit_val;

        $total_amount +=
            $amount;

        $total_pending +=
            $pending_amount;


        /*
        |--------------------------------------------------------------------------
        | Clean Text
        |--------------------------------------------------------------------------
        */

        $transaction_type =
            str_replace(
                array("\r", "\n", "\t"),
                ' ',
                $rowtrans['t_type']
            );

        $milestone_stage =
            str_replace(
                array("\r", "\n", "\t"),
                ' ',
                $rowtrans['milestone_stage']
            );

        $bank_name =
            str_replace(
                array("\r", "\n", "\t"),
                ' ',
                $rowtrans['bank']
            );

        $reference_no =
            str_replace(
                array("\r", "\n", "\t"),
                ' ',
                $rowtrans['draft']
            );

        $account_for =
            str_replace(
                array("\r", "\n", "\t"),
                ' ',
                $rowtrans['service']
            );

        $creditor_debitor =
            str_replace(
                array("\r", "\n", "\t"),
                ' ',
                $rowtrans['name']
            );


        /*
        |--------------------------------------------------------------------------
        | CSV Row
        |--------------------------------------------------------------------------
        */

        fputcsv(
            $output,
            array(
                $i,

                $transaction_type,

                $rowtrans['ticket_id'],

                $rowtrans['invoice_id'],

                $milestone_stage,

                $bank_name,

                (
                    !empty($rowtrans['date'])
                    ? date(
                        'd-m-Y',
                        strtotime(
                            $rowtrans['date']
                        )
                    )
                    : ''
                ),

                $rowtrans['p_mode'],

                $reference_no,

                number_format(
                    $credit_val,
                    2,
                    '.',
                    ''
                ),

                number_format(
                    $debit_val,
                    2,
                    '.',
                    ''
                ),

                number_format(
                    $closing,
                    2,
                    '.',
                    ''
                ),

                $account_for,

                $creditor_debitor,

                number_format(
                    $amount,
                    2,
                    '.',
                    ''
                ),

                number_format(
                    $pending_amount,
                    2,
                    '.',
                    ''
                )
            )
        );


        $i++;
    }


    /*
    |--------------------------------------------------------------------------
    | Blank Line
    |--------------------------------------------------------------------------
    */

    fputcsv(
        $output,
        array()
    );


    /*
    |--------------------------------------------------------------------------
    | Total Row
    |--------------------------------------------------------------------------
    */

    fputcsv(
        $output,
        array(
            '',
            'TOTAL',
            '',
            '',
            '',
            '',
            '',
            '',
            '',

            number_format(
                $total_credit,
                2,
                '.',
                ''
            ),

            number_format(
                $total_debit,
                2,
                '.',
                ''
            ),

            number_format(
                $closing,
                2,
                '.',
                ''
            ),

            '',
            '',

            number_format(
                $total_amount,
                2,
                '.',
                ''
            ),

            number_format(
                $total_pending,
                2,
                '.',
                ''
            )
        )
    );


    /*
    |--------------------------------------------------------------------------
    | Close CSV
    |--------------------------------------------------------------------------
    */

    fclose($output);

    exit;
}

?>