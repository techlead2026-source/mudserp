<!DOCTYPE html>
<?php

include_once('chklogin.php');

if ($val == 1)
{

    visited(
        $_SERVER['REMOTE_ADDR'],
        'Visited:Edit Custom Source Page',
        $_SERVER['REQUEST_URI'],
        $_SERVER['HTTP_REFERER']
    );


    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//
    //---------------------------------------------------------------//
    /*-------------*/ include_once("head.php");    /*----------*/
    /*-------------*/ include_once("header.php");  /*----------*/
    /*-------------*/ include_once("sidebar.php"); /*----------*/
    //==============================================================//


    /*
    |--------------------------------------------------------------------------
    | Employee List
    |--------------------------------------------------------------------------
    */

    $qrycat = "
        SELECT *
        FROM user
        WHERE company = '" . mysql_real_escape_string($_SESSION['company']) . "'
        AND lead = 'yes'
        ORDER BY name
    ";

    $rscat = mysql_query($qrycat, $db)
        or die(mysql_error($db));

    $emp_list = '';

    while ($rowcat = mysql_fetch_assoc($rscat))
    {
        $emp_list .= '
            <option value="' . $rowcat['sno'] . '">
                ' . $rowcat['name'] . '
                [' . $rowcat['lead_source'] . ']
                [' . $rowcat['lead_bal'] . ']
            </option>
        ';
    }


    /*
    |--------------------------------------------------------------------------
    | Product / Service List
    |--------------------------------------------------------------------------
    */

    $ser = '<option value="">-- Select Product/Service --</option>';


    $qryser = "
        SELECT *
        FROM services
        WHERE company = '" . mysql_real_escape_string($_SESSION['company']) . "'
        ORDER BY service ASC
    ";

    $rsser = mysql_query($qryser, $db)
        or die(mysql_error($db));

    while ($rowser = mysql_fetch_assoc($rsser))
    {
        $ser .= '
            <option value="' . htmlspecialchars($rowser['service']) . '">
                ' . htmlspecialchars($rowser['service']) . '
            </option>
        ';
    }


    $qrypro = "
        SELECT *
        FROM products
        WHERE company = '" . mysql_real_escape_string($_SESSION['company']) . "'
        ORDER BY product ASC
    ";

    $rspro = mysql_query($qrypro, $db)
        or die(mysql_error($db));

    while ($rowpro = mysql_fetch_assoc($rspro))
    {
        $ser .= '
            <option value="' . htmlspecialchars($rowpro['product']) . '">
                ' . htmlspecialchars($rowpro['product']) . '
            </option>
        ';
    }



    /*
    |--------------------------------------------------------------------------
    | Update Existing Lead Assignment
    |--------------------------------------------------------------------------
    */

    if (isset($_POST['update_lead']))
    {

        $source_name = isset($_POST['source_name'])
            ? mysql_real_escape_string($_POST['source_name'])
            : '';

        $emp_sno = isset($_POST['emp_name'])
            ? mysql_real_escape_string($_POST['emp_name'])
            : '';

        $lead_bal = isset($_POST['lead_bal'])
            ? mysql_real_escape_string($_POST['lead_bal'])
            : '';

        $sno_assign = isset($_POST['sno_assign'])
            ? mysql_real_escape_string($_POST['sno_assign'])
            : '';

        $product = isset($_POST['product'])
            ? mysql_real_escape_string($_POST['product'])
            : '';


        $query1 = "
            UPDATE assign_lead_autoo
            SET
                Balance = '" . $lead_bal . "',
                product = '" . $product . "'
            WHERE id = '" . $sno_assign . "'
            AND company_id = '" . mysql_real_escape_string($_SESSION['company_id']) . "'
        ";

        mysql_query($query1, $db)
            or die(mysql_error($db));


        print '<script>
            alert("Edit Lead Source Assign Successfully");
        </script>';

        print '<script>
            window.location="emp_lead_assign.php?p=1";
        </script>';

        exit;
    }



    /*
    |--------------------------------------------------------------------------
    | Add New Employee Source Assignment
    |--------------------------------------------------------------------------
    */

    if (isset($_POST['submit_1']))
    {

        $source_name = isset($_POST['source_name'])
            ? mysql_real_escape_string($_POST['source_name'])
            : '';

        $emp_sno = isset($_POST['emp_name'])
            ? mysql_real_escape_string($_POST['emp_name'])
            : '';

        $lead_bal = isset($_POST['lead_bal'])
            ? mysql_real_escape_string($_POST['lead_bal'])
            : '';

        $product = isset($_POST['product'])
            ? mysql_real_escape_string($_POST['product'])
            : '';


        /*
        | Get Employee
        */

        $qrycat = "
            SELECT *
            FROM user
            WHERE company = '" . mysql_real_escape_string($_SESSION['company']) . "'
            AND sno = '" . $emp_sno . "'
            LIMIT 1
        ";

        $rscat = mysql_query($qrycat, $db)
            or die(mysql_error($db));

        $rscat = mysql_fetch_assoc($rscat);


        $date = date('Y:m-d h:i:sa');


        $query_dpt = "
            INSERT INTO assign_lead_autoo
            (
                emp_name,
                emp_userid,
                Source,
                Balance,
                assign_by,
                created_date,
                status,
                product,
                company_id
            )
            VALUES
            (
                '" . mysql_real_escape_string($rscat['name']) . "',
                '" . mysql_real_escape_string($rscat['userid']) . "',
                '" . $source_name . "',
                '" . $lead_bal . "',
                '" . $emp_sno . "',
                '" . mysql_real_escape_string($date) . "',
                '1',
                '" . $product . "',
                '" . mysql_real_escape_string($_SESSION['company_id']) . "'
            )
        ";

        mysql_query($query_dpt, $db)
            or die(mysql_error($db));


        print '<script>
            alert("Lead Source Assign Successfully");
        </script>';

        print '<script>
            window.location="emp_lead_assign.php?p=1";
        </script>';

        exit;
    }



    /*
    |--------------------------------------------------------------------------
    | Save Custom Lead Source
    |--------------------------------------------------------------------------
    */

    if (isset($_POST['submit']))
    {

        $field_name = isset($_REQUEST['field-name'])
            ? $_REQUEST['field-name']
            : '';

        $input_type = isset($_REQUEST['input-type'])
            ? $_REQUEST['input-type']
            : '';

        $custom = isset($_REQUEST['custom'])
            ? $_REQUEST['custom']
            : array();

        $display_custom = isset($_REQUEST['display_custom'])
            ? $_REQUEST['display_custom']
            : array();


        if ($custom)
        {
            $custom_data = json_encode($custom);
        }
        else
        {
            $custom_data = '';
        }


        if (
            !empty($custom)
            &&
            is_array($custom)
            &&
            is_array($display_custom)
        )
        {

            $assoc_custom = array();

            foreach ($custom as $i => $key)
            {
                if (isset($display_custom[$i]))
                {
                    $assoc_custom[$key] = $display_custom[$i];
                }
            }

            $display_data = json_encode($assoc_custom);
        }
        else
        {
            $display_data = '';
        }


        $comp_id = $_SESSION['company_id'];


        $qrycat = "
            SELECT *
            FROM custom_lead_source
            WHERE company_id = '" . mysql_real_escape_string($_SESSION['company_id']) . "'
        ";

        $rscat = mysql_query($qrycat, $db)
            or die(mysql_error($db));

        $rowre = mysql_fetch_assoc($rscat);


        if ($rowre)
        {

            $query = "
                UPDATE custom_lead_source
                SET
                    field_name = '" . mysql_real_escape_string($field_name) . "',
                    status_data = '" . mysql_real_escape_string($custom_data) . "',
                    display_status_data = '" . mysql_real_escape_string($display_data) . "'
                WHERE company_id = '" . mysql_real_escape_string($comp_id) . "'
            ";
        }
        else
        {

            $query = "
                INSERT INTO custom_lead_source
                (
                    field_name,
                    status_data,
                    company_id
                )
                VALUES
                (
                    '" . mysql_real_escape_string($field_name) . "',
                    '" . mysql_real_escape_string($custom_data) . "',
                    '" . mysql_real_escape_string($comp_id) . "'
                )
            ";
        }


        mysql_query($query, $db)
            or die(mysql_error($db));


        print '<script>
            alert("Edit Custom Source Successfully");
        </script>';

        print '<script>
            window.location="emp_lead_assign.php?p=1";
        </script>';

        exit;
    }



    /*
    |--------------------------------------------------------------------------
    | FILTER VALUES
    |--------------------------------------------------------------------------
    */

    $filter_emp_name = isset($_GET['filter_emp_name'])
        ? mysql_real_escape_string(trim($_GET['filter_emp_name']))
        : '';


    $filter_source = isset($_GET['filter_source'])
        ? mysql_real_escape_string(trim($_GET['filter_source']))
        : '';


    $filter_product = isset($_GET['filter_product'])
        ? mysql_real_escape_string(trim($_GET['filter_product']))
        : '';

?>

<html lang="en">

<body>

<div
    style="min-height: 903px;"
    class="content-wrapper"
>

    <section class="content-bar">

        <ol class="breadcrumb">

            <li>
                <a href="index.php">
                    <i class="fa fa-home"></i>
                    Dashboard
                </a>
            </li>

            <li class="active">
                <a>Edit Custom Source</a>
            </li>

        </ol>

    </section>


    <section class="content-header">

        <h1>
            Edit Custom Source
        </h1>

    </section>


    <div class="container-fluid">

        <div class="row">

            <div class="col-xs-12 col-sm-12 col-md-12">

                <div class="portlet box yellow">

                    <div class="portlet-title">

                        <div class="caption">

                            <i class="fa fa-gears"></i>

                            Edit Custom Source

                        </div>

                    </div>


                    <div class="portlet-body form">

                        <div class="col-md-12">


                            <!--
                            ==========================================================
                            ADD NEW ASSIGNMENT FORM
                            ==========================================================
                            -->

                            <form
                                role="form"
                                method="post"
                                action="emp_lead_assign.php"
                                enctype="multipart/form-data"
                            >


                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label class="control-label">
                                            Employee List
                                        </label>

                                        <select
                                            class="form-control no-border-radius select2"
                                            name="emp_name"
                                            required
                                        >

                                            <option value="">
                                                Select Employee Name
                                            </option>

                                            <?php echo $emp_list; ?>

                                        </select>

                                    </div>

                                </div>


                                <?php

                                /*
                                |--------------------------------------------------------------------------
                                | Custom Source Dropdown
                                |--------------------------------------------------------------------------
                                */

                                $qrycat = "
                                    SELECT *
                                    FROM custom_lead_source
                                    WHERE company_id = '" . mysql_real_escape_string($_SESSION['company_id']) . "'
                                ";

                                $rscat = mysql_query($qrycat, $db)
                                    or die(mysql_error($db));


                                while ($row_cat = mysql_fetch_assoc($rscat))
                                {

                                    $df = json_decode(
                                        $row_cat['status_data']
                                    );

                                    $dsd = json_decode(
                                        $row_cat['display_status_data']
                                    );

                                ?>

                                    <div class="col-md-4">

                                        <div class="form-group">

                                            <label class="control-label">

                                                <?php
                                                echo htmlspecialchars(
                                                    $row_cat['field_name']
                                                );
                                                ?>

                                            </label>


                                            <select
                                                class="form-control no-border-radius select2"
                                                name="source_name"
                                                required
                                            >

                                                <option value="">

                                                    Select

                                                    <?php
                                                    echo htmlspecialchars(
                                                        $row_cat['field_name']
                                                    );
                                                    ?>

                                                </option>


                                                <?php

                                                if (is_array($df))
                                                {

                                                    foreach ($df as $re)
                                                    {

                                                        echo '
                                                            <option value="' .
                                                            htmlspecialchars($re) .
                                                            '">' .
                                                            htmlspecialchars($re) .
                                                            '</option>
                                                        ';
                                                    }
                                                }

                                                ?>

                                            </select>

                                        </div>

                                    </div>

                                <?php
                                }
                                ?>



                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label class="control-label">
                                            Product/Service
                                        </label>

                                        <select
                                            class="form-control no-border-radius select2"
                                            name="product"
                                            required
                                        >

                                            <?php echo $ser; ?>

                                        </select>

                                    </div>

                                </div>



                                <div class="col-md-4">

                                    <div class="form-group">

                                        <label class="control-label">
                                            Lead Balance
                                        </label>

                                        <input
                                            class="form-control"
                                            type="text"
                                            name="lead_bal"
                                            value=""
                                            required
                                        >

                                    </div>

                                </div>


                                <div class="form-group col-md-4">

                                    <label style="width:100%;">
                                        &nbsp;<br>
                                    </label>

                                    <input
                                        type="submit"
                                        name="submit_1"
                                        value="Assign Source"
                                        class="btn blue no-border-radius"
                                    >

                                </div>


                            </form>


                            <div class="clearfix"></div>


                            <hr>


                            <!--
                            ==========================================================
                            FILTER FORM
                            ==========================================================
                            -->

                            <form
                                method="GET"
                                action="emp_lead_assign.php"
                            >

                                <input
                                    type="hidden"
                                    name="p"
                                    value="1"
                                >


                                <div class="row">


                                    <!-- Employee Filter -->

                                    <div class="col-md-3">

                                        <div class="form-group">

                                            <label>
                                                Employee List
                                            </label>

                                            <select
                                                name="filter_emp_name"
                                                class="form-control no-border-radius select2"
                                            >

                                                <option value="">
                                                    All Employees
                                                </option>


                                                <?php

                                                $qry_filter_emp = "
                                                    SELECT DISTINCT emp_name
                                                    FROM assign_lead_autoo
                                                    WHERE company_id = '" . mysql_real_escape_string($_SESSION['company_id']) . "'
                                                    AND emp_name IS NOT NULL
                                                    AND emp_name != ''
                                                    ORDER BY emp_name ASC
                                                ";

                                                $rs_filter_emp = mysql_query(
                                                    $qry_filter_emp,
                                                    $db
                                                ) or die(mysql_error($db));


                                                while (
                                                    $row_filter_emp =
                                                    mysql_fetch_assoc($rs_filter_emp)
                                                )
                                                {

                                                    $selected = '';

                                                    if (
                                                        $filter_emp_name ==
                                                        $row_filter_emp['emp_name']
                                                    )
                                                    {
                                                        $selected = 'selected';
                                                    }

                                                ?>

                                                    <option
                                                        value="<?php echo htmlspecialchars($row_filter_emp['emp_name']); ?>"
                                                        <?php echo $selected; ?>
                                                    >

                                                        <?php
                                                        echo htmlspecialchars(
                                                            $row_filter_emp['emp_name']
                                                        );
                                                        ?>

                                                    </option>

                                                <?php
                                                }
                                                ?>

                                            </select>

                                        </div>

                                    </div>



                                    <!-- Source Filter -->

                                    <div class="col-md-3">

                                        <div class="form-group">

                                            <label>
                                                Source Address
                                            </label>

                                            <select
                                                name="filter_source"
                                                class="form-control no-border-radius select2"
                                            >

                                                <option value="">
                                                    All Sources
                                                </option>


                                                <?php

                                                $qry_filter_source = "
                                                    SELECT DISTINCT Source
                                                    FROM assign_lead_autoo
                                                    WHERE company_id = '" . mysql_real_escape_string($_SESSION['company_id']) . "'
                                                    AND Source IS NOT NULL
                                                    AND Source != ''
                                                    ORDER BY Source ASC
                                                ";

                                                $rs_filter_source = mysql_query(
                                                    $qry_filter_source,
                                                    $db
                                                ) or die(mysql_error($db));


                                                while (
                                                    $row_filter_source =
                                                    mysql_fetch_assoc($rs_filter_source)
                                                )
                                                {

                                                    $selected = '';

                                                    if (
                                                        $filter_source ==
                                                        $row_filter_source['Source']
                                                    )
                                                    {
                                                        $selected = 'selected';
                                                    }

                                                ?>

                                                    <option
                                                        value="<?php echo htmlspecialchars($row_filter_source['Source']); ?>"
                                                        <?php echo $selected; ?>
                                                    >

                                                        <?php
                                                        echo htmlspecialchars(
                                                            $row_filter_source['Source']
                                                        );
                                                        ?>

                                                    </option>

                                                <?php
                                                }
                                                ?>

                                            </select>

                                        </div>

                                    </div>



                                    <!-- Product Filter -->

                                    <div class="col-md-3">

                                        <div class="form-group">

                                            <label>
                                                Product
                                            </label>

                                            <select
                                                name="filter_product"
                                                class="form-control no-border-radius select2"
                                            >

                                                <option value="">
                                                    All Products
                                                </option>


                                                <?php

                                                $qry_filter_product = "
                                                    SELECT DISTINCT product
                                                    FROM assign_lead_autoo
                                                    WHERE company_id = '" . mysql_real_escape_string($_SESSION['company_id']) . "'
                                                    AND product IS NOT NULL
                                                    AND product != ''
                                                    ORDER BY product ASC
                                                ";

                                                $rs_filter_product = mysql_query(
                                                    $qry_filter_product,
                                                    $db
                                                ) or die(mysql_error($db));


                                                while (
                                                    $row_filter_product =
                                                    mysql_fetch_assoc($rs_filter_product)
                                                )
                                                {

                                                    $selected = '';

                                                    if (
                                                        $filter_product ==
                                                        $row_filter_product['product']
                                                    )
                                                    {
                                                        $selected = 'selected';
                                                    }

                                                ?>

                                                    <option
                                                        value="<?php echo htmlspecialchars($row_filter_product['product']); ?>"
                                                        <?php echo $selected; ?>
                                                    >

                                                        <?php
                                                        echo htmlspecialchars(
                                                            $row_filter_product['product']
                                                        );
                                                        ?>

                                                    </option>

                                                <?php
                                                }
                                                ?>

                                            </select>

                                        </div>

                                    </div>



                                    <!-- Buttons -->

                                    <div class="col-md-3">

                                        <div class="form-group">

                                            <label style="width:100%;">
                                                &nbsp;
                                            </label>


                                            <button
                                                type="submit"
                                                class="btn btn-primary no-border-radius"
                                            >

                                                <i class="fa fa-filter"></i>

                                                Filter

                                            </button>


                                            <a
                                                href="emp_lead_assign.php?p=1"
                                                class="btn btn-default no-border-radius"
                                            >

                                                <i class="fa fa-refresh"></i>

                                                Reset

                                            </a>

                                        </div>

                                    </div>


                                </div>

                            </form>



                            <!--
                            ==========================================================
                            ASSIGNMENT TABLE
                            ==========================================================
                            -->

                            <div class="table-responsive">

                                <table class="table table-bordered table-striped">

                                    <thead>

                                        <tr>

                                            <th>
                                                Sno
                                            </th>

                                            <th>
                                                Employee List
                                            </th>

                                            <th>
                                                Source Address
                                            </th>

                                            <th>
                                                Product
                                            </th>

                                            <th>
                                                Lead Balance
                                            </th>

                                            <th>
                                                Action
                                            </th>

                                        </tr>

                                    </thead>


                                    <tbody>


                                    <?php

                                    /*
                                    |--------------------------------------------------------------------------
                                    | Create Filter WHERE Conditions
                                    |--------------------------------------------------------------------------
                                    */

                                    $where_filter = '';


                                    if ($filter_emp_name != '')
                                    {

                                        $where_filter .= "
                                            AND emp_name = '" .
                                            mysql_real_escape_string(
                                                $filter_emp_name
                                            ) .
                                            "'
                                        ";
                                    }


                                    if ($filter_source != '')
                                    {

                                        $where_filter .= "
                                            AND Source = '" .
                                            mysql_real_escape_string(
                                                $filter_source
                                            ) .
                                            "'
                                        ";
                                    }


                                    if ($filter_product != '')
                                    {

                                        $where_filter .= "
                                            AND product = '" .
                                            mysql_real_escape_string(
                                                $filter_product
                                            ) .
                                            "'
                                        ";
                                    }



                                    /*
                                    |--------------------------------------------------------------------------
                                    | Assignment List Query
                                    |--------------------------------------------------------------------------
                                    */

                                    $qrycat = "
                                        SELECT *
                                        FROM assign_lead_autoo
                                        WHERE company_id = '" .
                                        mysql_real_escape_string(
                                            $_SESSION['company_id']
                                        ) .
                                        "'

                                        AND Balance != '0'

                                        " . $where_filter . "

                                        ORDER BY
                                            Source ASC,
                                            emp_name ASC
                                    ";


                                    $rscat = mysql_query($qrycat, $db)
                                        or die(mysql_error($db));


                                    $i = 0;


                                    while (
                                        $rowcat =
                                        mysql_fetch_assoc($rscat)
                                    )
                                    {

                                        $i++;



                                        /*
                                        |--------------------------------------------------------------------------
                                        | Product / Service Dropdown for Edit Row
                                        |--------------------------------------------------------------------------
                                        */

                                        $sers = '
                                            <option value="">
                                                -- Select Product/Service --
                                            </option>
                                        ';



                                        /*
                                        | Services
                                        */

                                        $qrysers = "
                                            SELECT *
                                            FROM services
                                            WHERE company = '" .
                                            mysql_real_escape_string(
                                                $_SESSION['company']
                                            ) .
                                            "'
                                            ORDER BY service ASC
                                        ";

                                        $rssers = mysql_query(
                                            $qrysers,
                                            $db
                                        ) or die(mysql_error($db));


                                        while (
                                            $rowsers =
                                            mysql_fetch_assoc($rssers)
                                        )
                                        {

                                            if (
                                                $rowcat['product'] ==
                                                $rowsers['service']
                                            )
                                            {
                                                $ss = 'selected';
                                            }
                                            else
                                            {
                                                $ss = '';
                                            }


                                            $sers .= '
                                                <option
                                                    ' . $ss . '
                                                    value="' .
                                                    htmlspecialchars(
                                                        $rowsers['service']
                                                    ) .
                                                    '"
                                                >
                                                    ' .
                                                    htmlspecialchars(
                                                        $rowsers['service']
                                                    ) .
                                                    '
                                                </option>
                                            ';
                                        }



                                        /*
                                        | Products
                                        */

                                        $qrypros = "
                                            SELECT *
                                            FROM products
                                            WHERE company = '" .
                                            mysql_real_escape_string(
                                                $_SESSION['company']
                                            ) .
                                            "'
                                            ORDER BY product ASC
                                        ";

                                        $rspros = mysql_query(
                                            $qrypros,
                                            $db
                                        ) or die(mysql_error($db));


                                        while (
                                            $rowpros =
                                            mysql_fetch_assoc($rspros)
                                        )
                                        {

                                            if (
                                                $rowcat['product'] ==
                                                $rowpros['product']
                                            )
                                            {
                                                $ss = 'selected';
                                            }
                                            else
                                            {
                                                $ss = '';
                                            }


                                            $sers .= '
                                                <option
                                                    ' . $ss . '
                                                    value="' .
                                                    htmlspecialchars(
                                                        $rowpros['product']
                                                    ) .
                                                    '"
                                                >
                                                    ' .
                                                    htmlspecialchars(
                                                        $rowpros['product']
                                                    ) .
                                                    '
                                                </option>
                                            ';
                                        }

                                    ?>


                                        <tr>


                                            <form
                                                action="emp_lead_assign.php"
                                                method="POST"
                                            >


                                                <td>

                                                    <?php echo $i; ?>

                                                </td>


                                                <td>

                                                    <?php
                                                    echo htmlspecialchars(
                                                        $rowcat['emp_name']
                                                    );
                                                    ?>

                                                </td>


                                                <td>

                                                    <?php
                                                    echo htmlspecialchars(
                                                        $rowcat['Source']
                                                    );
                                                    ?>

                                                </td>


                                                <td>

                                                    <select
                                                        class="form-control no-border-radius select2"
                                                        name="product"
                                                        required
                                                    >

                                                        <?php
                                                        echo $sers;
                                                        ?>

                                                    </select>

                                                </td>


                                                <td>

                                                    <input
                                                        type="text"
                                                        class="form-control"
                                                        name="lead_bal"
                                                        value="<?php echo htmlspecialchars($rowcat['Balance']); ?>"
                                                    >


                                                    <input
                                                        type="hidden"
                                                        name="source_name"
                                                        value="<?php echo htmlspecialchars($rowcat['Source']); ?>"
                                                    >

                                                </td>


                                                <input
                                                    type="hidden"
                                                    name="emp_name"
                                                    value="<?php echo htmlspecialchars($rowcat['assign_by']); ?>"
                                                >


                                                <input
                                                    type="hidden"
                                                    name="sno_assign"
                                                    value="<?php echo htmlspecialchars($rowcat['id']); ?>"
                                                >


                                                <td>

                                                    <input
                                                        type="submit"
                                                        value="Submit"
                                                        class="btn btn-primary"
                                                        name="update_lead"
                                                    >

                                                </td>


                                            </form>


                                        </tr>


                                    <?php
                                    }


                                    /*
                                    |--------------------------------------------------------------------------
                                    | No Data Found
                                    |--------------------------------------------------------------------------
                                    */

                                    if ($i == 0)
                                    {
                                    ?>

                                        <tr>

                                            <td
                                                colspan="6"
                                                class="text-center"
                                            >

                                                <strong>
                                                    No Record Found
                                                </strong>

                                            </td>

                                        </tr>

                                    <?php
                                    }
                                    ?>


                                    </tbody>

                                </table>

                            </div>


                        </div>


                        <div class="clearfix"></div>


                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<?php
include_once('footer.php');
?>


</body>

</html>


<?php
}
?>


<script
    language="JavaScript"
    type="text/javascript"
>

$(document).ready(function()
{

    $("a.delete").click(function(e)
    {

        if (!confirm('Are you sure?'))
        {
            e.preventDefault();
            return false;
        }

        return true;

    });

});

</script>


<script type="text/javascript">

function check_priority()
{

    var check_priority = $('#input-sort-order').val();

    var dt = "check_priority=" + check_priority;


    $.ajax({

        url: 'check_priority.php',

        type: 'GET',

        cache: false,

        contentType: false,

        crossDomain: true,

        processData: false,

        data: dt,


        success: function(result)
        {

            if (result.priority == 'FALSE')
            {

                $('#priority_msg').html(
                    result.priority_msg
                );

                $('#input-sort-order').val('');

            }
            else
            {

                $('#priority_msg').html(
                    result.priority_msg
                );

            }

        },


        error: function(e)
        {

            alert(
                JSON.stringify(e)
            );

        }

    });

}


$('select[name=\'input-type\']').on(
    'change',
    function()
    {

        if (
            this.value == 'select'
            ||
            this.value == 'radio'
            ||
            this.value == 'checkbox'
        )
        {

            $('#custom-field-value').show();

            $('#display-value').hide();

        }
        else
        {

            $('#custom-field-value').hide();

            $('#display-value').show();

        }


        if (this.value == 'date')
        {

            $('#display-value > div').html(
                '<div class="input-group1 date">' +
                '<input type="text" name="value" value="' +
                $('#input-value').val() +
                '" placeholder="Value" data-date-format="YYYY-MM-DD" id="input-value" class="form-control" />' +
                '<span class="input-group-btn">' +
                '<button type="button" class="btn btn-default">' +
                '<i class="fa fa-calendar"></i>' +
                '</button>' +
                '</span>' +
                '</div>'
            );

        }
        else if (this.value == 'time')
        {

            $('#display-value > div').html(
                '<div class="input-group1 time">' +
                '<input type="text" name="value" value="' +
                $('#input-value').val() +
                '" placeholder="Value" data-date-format="HH:mm" id="input-value" class="form-control" />' +
                '<span class="input-group-btn">' +
                '<button type="button" class="btn btn-default">' +
                '<i class="fa fa-calendar"></i>' +
                '</button>' +
                '</span>' +
                '</div>'
            );

        }
        else if (this.value == 'datetime')
        {

            $('#display-value > div').html(
                '<div class="input-group1 datetime">' +
                '<input type="text" name="value" value="' +
                $('#input-value').val() +
                '" placeholder="Value" data-date-format="YYYY-MM-DD HH:mm" id="input-value" class="form-control" />' +
                '<span class="input-group-btn">' +
                '<button type="button" class="btn btn-default">' +
                '<i class="fa fa-calendar"></i>' +
                '</button>' +
                '</span>' +
                '</div>'
            );

        }
        else if (this.value == 'textarea')
        {

            $('#display-value > div').html(
                '<textarea name="value" placeholder="Value" id="input-value" class="form-control">' +
                $('#input-value').val() +
                '</textarea>'
            );

        }
        else
        {

            $('#display-value > div').html(
                '<input type="text" name="value" value="' +
                $('#input-value').val() +
                '" placeholder="Value" id="input-value" class="form-control" />'
            );

        }

    }
);


$('select[name=\'type\']').trigger('change');


var custom_field_value_row = 0;


function addCustomFieldValue()
{

    html = '<tr id="custom' +
        custom_field_value_row +
        '">';


    html +=
        '<td class="text-left">' +
        '<div class="input-group1">' +
        '<input type="text" name="display_custom[]" value="" placeholder="Display Value Name" class="form-control" />' +
        '</div>' +
        '</td>';


    html +=
        '<td class="text-left">' +
        '<div class="input-group1">' +
        '<input type="text" name="custom[]" value="" placeholder="Item Value Name" class="form-control" />' +
        '</div>' +
        '</td>';


    html +=
        '<td class="text-left">' +
        '<button type="button" onclick="$(\'#custom' +
        custom_field_value_row +
        '\').remove();" data-toggle="tooltip" title="Remove" class="btn btn-danger">' +
        '<i class="fa fa-minus-circle"></i>' +
        '</button>' +
        '</td>';


    html += '</tr>';


    $('#custom-field-value tbody').append(html);


    custom_field_value_row++;

}

</script>