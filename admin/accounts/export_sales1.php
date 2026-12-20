<?php

include_once('chklogin.php');

// echo "<pre>";
// print_r($_GET);
// die;
if ($val == 1)
{
    visited(
        $_SERVER['REMOTE_ADDR'],
        'Visited:Account Manager/Downloaded Product Wise Sales CSV',
        $_SERVER['REQUEST_URI'],
        $_SERVER['HTTP_REFERER']
    );

    require_once('../config.php');


    /*
    |--------------------------------------------------------------------------
    | CSV Headers
    |--------------------------------------------------------------------------
    */

    header('Content-Type: text/csv; charset=utf-8');
    header(
        'Content-Disposition: attachment; filename=Product_Wise_Sales_' .
        date('Y-m-d_H-i-s') .
        '.csv'
    );

    header('Pragma: no-cache');
    header('Expires: 0');


    /*
    |--------------------------------------------------------------------------
    | Open Output
    |--------------------------------------------------------------------------
    */

    $output = fopen('php://output', 'w');


    /*
    |--------------------------------------------------------------------------
    | UTF-8 BOM
    | Excel me text properly open hoga
    |--------------------------------------------------------------------------
    */

    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));


    /*
    |--------------------------------------------------------------------------
    | Date Range
    |--------------------------------------------------------------------------
    */

    $current_month = (int)date('m');
    $current_year  = (int)date('Y');

    if ($current_month <= 3)
    {
        $fy_start_year = $current_year - 1;
        $fy_end_year   = $current_year;
    }
    else
    {
        $fy_start_year = $current_year;
        $fy_end_year   = $current_year + 1;
    }

    // Standard Financial Year
    $s_date = $fy_start_year . '-04-01';
    $e_date = $fy_end_year . '-03-31';


    /*
    |--------------------------------------------------------------------------
    | Requested Dates
    |--------------------------------------------------------------------------
    */

    if (
        isset($_REQUEST['s_date']) &&
        $_REQUEST['s_date'] != ''
    )
    {
        $s_date = date(
            'Y-m-d',
            strtotime($_REQUEST['s_date'])
        );
    }

    if (
        isset($_REQUEST['e_date']) &&
        $_REQUEST['e_date'] != ''
    )
    {
        $e_date = date(
            'Y-m-d',
            strtotime($_REQUEST['e_date'])
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Filters
    |--------------------------------------------------------------------------
    */

    $customer = isset($_REQUEST['userid'])
        ? trim($_REQUEST['userid'])
        : '';

    $sale_id = isset($_REQUEST['s_id'])
        ? trim($_REQUEST['s_id'])
        : '';

    $ticket_id = isset($_REQUEST['ticket_id'])
        ? trim($_REQUEST['ticket_id'])
        : '';

    $service = isset($_REQUEST['service'])
        ? trim($_REQUEST['service'])
        : '';

    $cashinv = isset($_REQUEST['cashinv'])
        ? trim($_REQUEST['cashinv'])
        : '';

    $sub_company = isset($_REQUEST['sub_company'])
        ? (int)$_REQUEST['sub_company']
        : 0;

    $order_by_filter = isset($_REQUEST['order_by'])
        ? trim($_REQUEST['order_by'])
        : '';


    /*
    |--------------------------------------------------------------------------
    | Main Sales Conditions
    |--------------------------------------------------------------------------
    */

    $conditions = array();

    $conditions[] = "
        s.company = '" .
        mysqli_real_escape_string(
            $conn,
            $_SESSION['company']
        ) . "'
    ";

    $conditions[] = "
        s.p_date BETWEEN '" .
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

    $conditions[] = "s.b_id = 0";


    /*
    |--------------------------------------------------------------------------
    | Customer Filter
    |--------------------------------------------------------------------------
    */

    if ($customer != '')
    {
        $conditions[] = "
            s.customer LIKE '%" .
            mysqli_real_escape_string(
                $conn,
                $customer
            ) . "%'
        ";
    }


    /*
    |--------------------------------------------------------------------------
    | Sales ID Filter
    |--------------------------------------------------------------------------
    */

    if ($sale_id != '')
    {
        $conditions[] = "
            s.sno LIKE '%" .
            mysqli_real_escape_string(
                $conn,
                $sale_id
            ) . "%'
        ";
    }


    /*
    |--------------------------------------------------------------------------
    | Cash / Invoice Filter
    |--------------------------------------------------------------------------
    |
    | cashinv = 1 => CASH
    | cashinv = 2 => Invoice
    |--------------------------------------------------------------------------
    */

    if ($cashinv == '1')
    {
        $conditions[] = "s.customer = 'CASH'";
    }
    elseif ($cashinv == '2')
    {
        $conditions[] = "s.customer <> 'CASH'";
    }


    /*
    |--------------------------------------------------------------------------
    | Ticket Filter
    |--------------------------------------------------------------------------
    */

    if ($ticket_id != '')
    {
        $conditions[] = "
            EXISTS
            (
                SELECT 1
                FROM sales_pre sp_ticket
                WHERE sp_ticket.maxid = s.maxid
                  AND sp_ticket.company_id = '" .
                    (int)$_SESSION['company_id'] . "'
                  AND sp_ticket.ticket_id LIKE '" .
                    mysqli_real_escape_string(
                        $conn,
                        $ticket_id
                    ) . "%'
            )
        ";
    }


    /*
    |--------------------------------------------------------------------------
    | Product / Service Filter
    |
    | Important:
    | sales.service = Multiple ho sakta hai.
    | Isliye actual product filter sales_pre se hoga.
    |--------------------------------------------------------------------------
    */

    if ($service != '')
    {
        $conditions[] = "
            EXISTS
            (
                SELECT 1
                FROM sales_pre sp_service
                WHERE sp_service.maxid = s.maxid
                  AND sp_service.company_id = '" .
                    (int)$_SESSION['company_id'] . "'
                  AND sp_service.service LIKE '%" .
                    mysqli_real_escape_string(
                        $conn,
                        $service
                    ) . "%'
            )
        ";
    }


    /*
    |--------------------------------------------------------------------------
    | Sub Company Filter
    |--------------------------------------------------------------------------
    */

    if ($sub_company > 0)
    {
        $conditions[] = "
            EXISTS
            (
                SELECT 1
                FROM invoice inv_sub
                WHERE inv_sub.invoice_no = s.invoice
                  AND inv_sub.company = s.company
                  AND inv_sub.sub_company = '" .
                    $sub_company . "'
            )
        ";
    }


    /*
    |--------------------------------------------------------------------------
    | Order By Filter
    |--------------------------------------------------------------------------
    */

    if ($order_by_filter != '')
    {
        $conditions[] = "
            EXISTS
            (
                SELECT 1
                FROM invoice inv_order
                WHERE inv_order.invoice_no = s.invoice
                  AND inv_order.company = s.company
                  AND inv_order.order_by = '" .
                    mysqli_real_escape_string(
                        $conn,
                        $order_by_filter
                    ) . "'
            )
        ";
    }


    $where = implode(
        ' AND ',
        $conditions
    );
	// print_r($conditions);
	// die;

    /*
    |--------------------------------------------------------------------------
    | CSV Header
    |--------------------------------------------------------------------------
    */

    fputcsv(
        $output,
        array(
            'SNo',
            'Sale ID',
            'Date',
            'Invoice No',
            'Ticket ID',
            'Milestone Stage',

            'Customer Name',
            'Sub Company',
            'GST No',

            'Product / Service',
            'Description',

            'HSN / SAC',
            'Quantity',
            'UOM',
            'Rate',

            'Taxable Value',

            'Discount %',
            'Discount Amount',

            'GST Type',

            'IGST %',
            'IGST Amount',

            'CGST %',
            'CGST Amount',

            'SGST %',
            'SGST Amount',

            'UTGST %',
            'UTGST Amount',

            'Total GST Amount',
            'Line Total',

            'Invoice Total',

            'Type',
            'Order By'
        )
    );


    /*
    |--------------------------------------------------------------------------
    | Main Sales Query
    |--------------------------------------------------------------------------
    */

    $qry_sales = "
        SELECT
            s.*
        FROM sales s
        WHERE $where
        ORDER BY
            s.p_date DESC,
            s.sno ASC
    ";

    $rs_sales = mysqli_query(
        $conn,
        $qry_sales
    ) or die(mysqli_error($conn));


    $i = 1;


    /*
    |--------------------------------------------------------------------------
    | Loop Sales
    |--------------------------------------------------------------------------
    */

    while (
        $row_sales =
        mysqli_fetch_assoc($rs_sales)
    )
    {

        /*
        |--------------------------------------------------------------------------
        | Customer GST
        |--------------------------------------------------------------------------
        */

        $customer_gst = '';

        $qry_customer = "
            SELECT
                gst
            FROM customer
            WHERE name = '" .
                mysqli_real_escape_string(
                    $conn,
                    $row_sales['customer']
                ) . "'
              AND company = '" .
                mysqli_real_escape_string(
                    $conn,
                    $_SESSION['company']
                ) . "'
            LIMIT 1
        ";

        $rs_customer = mysqli_query(
            $conn,
            $qry_customer
        ) or die(mysqli_error($conn));

        if (
            $row_customer =
            mysqli_fetch_assoc($rs_customer)
        )
        {
            $customer_gst =
                $row_customer['gst'];
        }


        /*
        |--------------------------------------------------------------------------
        | Invoice Details
        |--------------------------------------------------------------------------
        */

        $invoice_order_by = '';
        $invoice_sub_company = 0;

        $qry_invoice = "
            SELECT
                order_by,
                sub_company
            FROM invoice
            WHERE invoice_no = '" .
                mysqli_real_escape_string(
                    $conn,
                    $row_sales['invoice']
                ) . "'
              AND company = '" .
                mysqli_real_escape_string(
                    $conn,
                    $_SESSION['company']
                ) . "'
            LIMIT 1
        ";

        $rs_invoice = mysqli_query(
            $conn,
            $qry_invoice
        ) or die(mysqli_error($conn));

        if (
            $row_invoice =
            mysqli_fetch_assoc($rs_invoice)
        )
        {
            $invoice_order_by =
                $row_invoice['order_by'];

            $invoice_sub_company =
                (int)$row_invoice['sub_company'];
        }


        /*
        |--------------------------------------------------------------------------
        | Order By Name
        |--------------------------------------------------------------------------
        */

        $order_by = '';

        if ($invoice_order_by != '')
        {
            $order_by =
                display_usernamebyuserid(
                    $invoice_order_by
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Sub Company Name
        |--------------------------------------------------------------------------
        */

        $sub_company_name = '';

        if ($invoice_sub_company > 0)
        {
            $qry_sub_company = "
                SELECT
                    short_company
                FROM company_invoice_master
                WHERE id = '" .
                    $invoice_sub_company . "'
                  AND company_id = '" .
                    (int)$_SESSION['company_id'] . "'
                LIMIT 1
            ";

            $rs_sub_company = mysqli_query(
                $conn,
                $qry_sub_company
            ) or die(mysqli_error($conn));

            if (
                $row_sub_company =
                mysqli_fetch_assoc(
                    $rs_sub_company
                )
            )
            {
                $sub_company_name =
                    $row_sub_company[
                        'short_company'
                    ];
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Product Wise Rows
        |
        | IMPORTANT:
        | maxid exact match hoga.
        | Purane code me:
        |
        | maxid = '123%'
        |
        | galat tha.
        |--------------------------------------------------------------------------
        */

        $product_condition = '';

        if ($service != '')
        {
            $product_condition = "
                AND sp.service LIKE '%" .
                    mysqli_real_escape_string(
                        $conn,
                        $service
                    ) . "%'
            ";
        }

        if ($ticket_id != '')
        {
            $product_condition .= "
                AND sp.ticket_id LIKE '" .
                    mysqli_real_escape_string(
                        $conn,
                        $ticket_id
                    ) . "%'
            ";
        }


        $qry_products = "
            SELECT
                sp.*
            FROM sales_pre sp
            WHERE sp.maxid = '" .
                mysqli_real_escape_string(
                    $conn,
                    $row_sales['maxid']
                ) . "'
              AND sp.company_id = '" .
                (int)$_SESSION['company_id'] . "'

              $product_condition

            ORDER BY sp.sno ASC
        ";

        $rs_products = mysqli_query(
            $conn,
            $qry_products
        ) or die(mysqli_error($conn));


        /*
        |--------------------------------------------------------------------------
        | Loop Product / Service Rows
        |--------------------------------------------------------------------------
        */

        while (
            $row_product =
            mysqli_fetch_assoc($rs_products)
        )
        {

            /*
            |--------------------------------------------------------------------------
            | Base Product Values
            |--------------------------------------------------------------------------
            */

            $qty = isset(
                $row_product['unit']
            )
                ? (float)$row_product['unit']
                : 0;

            $rate = isset(
                $row_product['rate']
            )
                ? (float)$row_product['rate']
                : 0;

            $taxable_value = isset(
                $row_product['amt']
            )
                ? (float)$row_product['amt']
                : 0;

            $discount_percent = isset(
                $row_product['dis_prsnt']
            )
                ? (float)$row_product['dis_prsnt']
                : 0;

            $discount_amount = isset(
                $row_product['dis_amt']
            )
                ? (float)$row_product['dis_amt']
                : 0;


            /*
            |--------------------------------------------------------------------------
            | GST Values
            |--------------------------------------------------------------------------
            */

            $igst_percent = isset(
                $row_product['igst']
            )
                ? (float)$row_product['igst']
                : 0;

            $igst_amount = isset(
                $row_product['igst_amt']
            )
                ? (float)$row_product['igst_amt']
                : 0;


            $cgst_percent = isset(
                $row_product['cgst']
            )
                ? (float)$row_product['cgst']
                : 0;

            $cgst_amount = isset(
                $row_product['cgst_amt']
            )
                ? (float)$row_product['cgst_amt']
                : 0;


            $sgst_percent = isset(
                $row_product['sgst']
            )
                ? (float)$row_product['sgst']
                : 0;

            $sgst_amount = isset(
                $row_product['sgst_amt']
            )
                ? (float)$row_product['sgst_amt']
                : 0;


            $utgst_percent = isset(
                $row_product['utgst']
            )
                ? (float)$row_product['utgst']
                : 0;

            $utgst_amount = isset(
                $row_product['utgst_amt']
            )
                ? (float)$row_product['utgst_amt']
                : 0;


            /*
            |--------------------------------------------------------------------------
            | Total GST
            |--------------------------------------------------------------------------
            */

            $total_gst_amount =
                $igst_amount +
                $cgst_amount +
                $sgst_amount +
                $utgst_amount;


            /*
            |--------------------------------------------------------------------------
            | Line Total
            |
            | Same concept:
            | taxable + tax - discount
            |--------------------------------------------------------------------------
            */

            $line_total =
                $taxable_value +
                $total_gst_amount -
                $discount_amount;


            /*
            |--------------------------------------------------------------------------
            | Milestone Stage
            |
            | Product row me milestone_stage already sales_pre me stored hai.
            |--------------------------------------------------------------------------
            */

            $milestone_stage = isset(
                $row_product['milestone_stage']
            )
                ? $row_product['milestone_stage']
                : '';


            /*
            |--------------------------------------------------------------------------
            | Export Product Row
            |--------------------------------------------------------------------------
            */

            fputcsv(
                $output,
                array(
                    $i,

                    $row_sales['sno'],

                    date(
                        'd-M-Y',
                        strtotime(
                            $row_sales['p_date']
                        )
                    ),

                    $row_sales['invoice'],

                    $row_product['ticket_id'],

                    $milestone_stage,

                    $row_sales['customer'],

                    $sub_company_name,

                    $customer_gst,

                    $row_product['service'],

                    $row_product['description'],

                    $row_product['hsn'],

                    number_format(
                        $qty,
                        2,
                        '.',
                        ''
                    ),

                    $row_product['uom'],

                    number_format(
                        $rate,
                        2,
                        '.',
                        ''
                    ),

                    number_format(
                        $taxable_value,
                        2,
                        '.',
                        ''
                    ),

                    number_format(
                        $discount_percent,
                        2,
                        '.',
                        ''
                    ),

                    number_format(
                        $discount_amount,
                        2,
                        '.',
                        ''
                    ),

                    $row_sales['gst_type'],

                    number_format(
                        $igst_percent,
                        2,
                        '.',
                        ''
                    ),

                    number_format(
                        $igst_amount,
                        2,
                        '.',
                        ''
                    ),

                    number_format(
                        $cgst_percent,
                        2,
                        '.',
                        ''
                    ),

                    number_format(
                        $cgst_amount,
                        2,
                        '.',
                        ''
                    ),

                    number_format(
                        $sgst_percent,
                        2,
                        '.',
                        ''
                    ),

                    number_format(
                        $sgst_amount,
                        2,
                        '.',
                        ''
                    ),

                    number_format(
                        $utgst_percent,
                        2,
                        '.',
                        ''
                    ),

                    number_format(
                        $utgst_amount,
                        2,
                        '.',
                        ''
                    ),

                    number_format(
                        $total_gst_amount,
                        2,
                        '.',
                        ''
                    ),

                    number_format(
                        $line_total,
                        2,
                        '.',
                        ''
                    ),

                    number_format(
                        (float)$row_sales['total'],
                        2,
                        '.',
                        ''
                    ),

                    $row_sales['s_type'],

                    $order_by
                )
            );


            $i++;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Close File
    |--------------------------------------------------------------------------
    */

    fclose($output);

    exit;
}
?>