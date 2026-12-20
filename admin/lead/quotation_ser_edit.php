<!DOCTYPE html>
<?php

include_once('chklogin.php');

if ($val == 1)
{
    visited(
        $_SERVER['REMOTE_ADDR'],
        'Visited:Edit Quotation Page',
        $_SERVER['REQUEST_URI'],
        $_SERVER['HTTP_REFERER']
    );


    /*
    |--------------------------------------------------------------------------
    | Logged In User
    |--------------------------------------------------------------------------
    */

    $qryuser = "
        SELECT *
        FROM user
        WHERE userid = '".mysql_real_escape_string($_SESSION['user_id'])."'
        AND company = '".mysql_real_escape_string($_SESSION['company'])."'
        LIMIT 1
    ";

    $rsuser = mysql_query($qryuser)
        or die(mysql_error($db));

    $rowuser = mysql_fetch_assoc($rsuser);


    /*
    |--------------------------------------------------------------------------
    | Admin Quotation Settings
    |--------------------------------------------------------------------------
    */

    $qrynote = "
        SELECT *
        FROM user
        WHERE level = 'admin'
        AND company = '".mysql_real_escape_string($_SESSION['company'])."'
        LIMIT 1
    ";

    $rsnote = mysql_query($qrynote)
        or die(mysql_error($db));

    $rownote = mysql_fetch_assoc($rsnote);


    /*
    |--------------------------------------------------------------------------
    | Quotation ID
    |--------------------------------------------------------------------------
    */

    $quotation_id = '';

    if (isset($_GET['id']) && $_GET['id'] != '')
    {
        $quotation_id = mysql_real_escape_string($_GET['id']);
    }

    if (isset($_POST['sno']) && $_POST['sno'] != '')
    {
        $quotation_id = mysql_real_escape_string($_POST['sno']);
    }


    /*
    |--------------------------------------------------------------------------
    | Existing Quotation
    |--------------------------------------------------------------------------
    */

    $qryquote = "
        SELECT *
        FROM lead_quotepro
        WHERE sno = '".$quotation_id."'
        AND company = '".mysql_real_escape_string($_SESSION['company'])."'
        LIMIT 1
    ";

    $rsquote = mysql_query($qryquote)
        or die(mysql_error($db));

    $rowquote = mysql_fetch_assoc($rsquote);


    /*
    |--------------------------------------------------------------------------
    | Existing Sub Company
    |--------------------------------------------------------------------------
    */

    $sub_company_name = '';

    if (
        isset($rowquote['sub_company']) &&
        $rowquote['sub_company'] != ''
    )
    {
        $qry_sub_company = "
            SELECT
                company_name,
                short_company
            FROM company_invoice_master
            WHERE id = '".mysql_real_escape_string($rowquote['sub_company'])."'
            AND company_id = '".mysql_real_escape_string($_SESSION['company_id'])."'
            LIMIT 1
        ";

        $rs_sub_company = mysql_query($qry_sub_company, $db)
            or die(mysql_error($db));

        if ($row_sub_company = mysql_fetch_assoc($rs_sub_company))
        {
            $sub_company_name = trim($row_sub_company['company_name']);

            if ($sub_company_name == '')
            {
                $sub_company_name = trim($row_sub_company['short_company']);
            }
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Lead Details
    |--------------------------------------------------------------------------
    */

    $qrylead = "
        SELECT *
        FROM lead_info
        WHERE sno = '".mysql_real_escape_string($rowquote['lead_id'])."'
        LIMIT 1
    ";

    $rslead = mysql_query($qrylead)
        or die(mysql_error($db));

    $rowlead = mysql_fetch_assoc($rslead);


    /*
    |--------------------------------------------------------------------------
    | Company Services
    |--------------------------------------------------------------------------
    */

    $ser = '';

    $qrypro = "
        SELECT
            sno,
            service
        FROM services
        WHERE company_id = '".mysql_real_escape_string($_SESSION['company_id'])."'
        ORDER BY service ASC
    ";

    $rspro = mysql_query($qrypro, $db)
        or die(mysql_error($db));

    while ($rowpro = mysql_fetch_assoc($rspro))
    {
        $ser .= '
            <option value="'.$rowpro['sno'].'">
                '.htmlspecialchars($rowpro['service'], ENT_QUOTES).'
            </option>
        ';
    }


    /*
    |--------------------------------------------------------------------------
    | Update Quotation
    |--------------------------------------------------------------------------
    */

    if (isset($_POST['submit']))
    {
        if (!empty($_POST['chk']))
        {
            /*
            |--------------------------------------------------------------------------
            | Update Quotation Header
            |--------------------------------------------------------------------------
            */

            $chk_cat = isset($_POST['chk_cat']) ? $_POST['chk_cat'] : '';
            $chk_com = isset($_POST['chk_com']) ? $_POST['chk_com'] : '';
            $chk_ser = isset($_POST['chk_ser']) ? $_POST['chk_ser'] : '';
            $chk_quo = isset($_POST['chk_quo']) ? $_POST['chk_quo'] : '';

            $qry_quote = "
                UPDATE lead_quotepro
                SET
                    e_sub = '".mysql_real_escape_string($_POST['e_sub'])."',
                    e_cc = '".mysql_real_escape_string($_POST['e_cc'])."',
                    e_text = '".mysql_real_escape_string($_POST['e_text'])."',
                    q_note = '".mysql_real_escape_string($_POST['q_note'])."',
                    chk_cat = '".mysql_real_escape_string($chk_cat)."',
                    chk_com = '".mysql_real_escape_string($chk_com)."',
                    chk_ser = '".mysql_real_escape_string($chk_ser)."',
                    chk_quo = '".mysql_real_escape_string($chk_quo)."'
                WHERE sno = '".mysql_real_escape_string($_POST['sno'])."'
                AND company = '".mysql_real_escape_string($_SESSION['company'])."'
            ";

            mysql_query($qry_quote, $db)
                or die(mysql_error($db));


            /*
            |--------------------------------------------------------------------------
            | Delete Old Quotation Rows
            |--------------------------------------------------------------------------
            */

            $querydlt = "
                DELETE FROM lead_quotepro_trans
                WHERE q_id = '".mysql_real_escape_string($_POST['sno'])."'
                AND company = '".mysql_real_escape_string($_SESSION['company'])."'
            ";

            mysql_query($querydlt, $db)
                or die(mysql_error($db));


            /*
            |--------------------------------------------------------------------------
            | Re-insert Selected Rows
            |--------------------------------------------------------------------------
            |
            | chk[] ka value actual row index hai.
            |--------------------------------------------------------------------------
            */

            $tamount = 0;

            foreach ($_POST['chk'] as $selected)
            {
                $i = (int)$selected;

                $service_id = isset($_POST['main_service'][$i])
                    ? mysql_real_escape_string($_POST['main_service'][$i])
                    : '';

                $quotation_category_id = isset($_POST['quotation_category'][$i])
                    ? mysql_real_escape_string($_POST['quotation_category'][$i])
                    : '';

                $quotation_service_id = isset($_POST['quotation_service_id'][$i])
                    ? mysql_real_escape_string($_POST['quotation_service_id'][$i])
                    : '';

                $service_name = isset($_POST['service'][$i])
                    ? mysql_real_escape_string($_POST['service'][$i])
                    : '';

                $description = isset($_POST['description'][$i])
                    ? mysql_real_escape_string($_POST['description'][$i])
                    : '';

                $price = isset($_POST['price'][$i])
                    ? (float)$_POST['price'][$i]
                    : 0;

                $quantity = isset($_POST['quantity'][$i])
                    ? (float)$_POST['quantity'][$i]
                    : 0;

                $tax = isset($_POST['tax'][$i])
                    ? (float)$_POST['tax'][$i]
                    : 0;

                $subtotal = $price * $quantity;

                $samt = ($subtotal * $tax) / 100;

                $amount = $subtotal + $samt;

                $tamount += $amount;


                $qry_trans = "
                    INSERT INTO lead_quotepro_trans
                    (
                        q_id,
                        product,
                        service_id,
                        quotation_category_id,
                        quotation_service_id,
                        description,
                        price,
                        quantity,
                        tax_prst,
                        samt,
                        amount,
                        company
                    )
                    VALUES
                    (
                        '".mysql_real_escape_string($_POST['sno'])."',
                        '".$service_name."',
                        '".$service_id."',
                        '".$quotation_category_id."',
                        '".$quotation_service_id."',
                        '".$description."',
                        '".mysql_real_escape_string($price)."',
                        '".mysql_real_escape_string($quantity)."',
                        '".mysql_real_escape_string($tax)."',
                        '".mysql_real_escape_string($samt)."',
                        '".mysql_real_escape_string($amount)."',
                        '".mysql_real_escape_string($_SESSION['company'])."'
                    )
                ";

                mysql_query($qry_trans, $db)
                    or die(mysql_error($db));
            }


            /*
            |--------------------------------------------------------------------------
            | Update Total
            |--------------------------------------------------------------------------
            */

            $query = "
                UPDATE lead_quotepro
                SET total = '".mysql_real_escape_string($tamount)."'
                WHERE sno = '".mysql_real_escape_string($_POST['sno'])."'
                AND company = '".mysql_real_escape_string($_SESSION['company'])."'
            ";

            mysql_query($query, $db)
                or die(mysql_error($db));


            print '
                <script>
                    alert("Quotation successfully Edited");
                    window.location.href = "quotation_list.php?p=1";
                </script>
            ';

            exit;
        }
        else
        {
            print '
                <script>
                    alert("Please select at least one row for quotation.");
                </script>
            ';
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Existing Quotation Transactions
    |--------------------------------------------------------------------------
    */

    $quotation_rows = array();

    $qrytrans = "
        SELECT *
        FROM lead_quotepro_trans
        WHERE q_id = '".mysql_real_escape_string($rowquote['sno'])."'
        AND company = '".mysql_real_escape_string($_SESSION['company'])."'
        ORDER BY sno ASC
    ";

    $rstrans = mysql_query($qrytrans, $db)
        or die(mysql_error($db));

    while ($rowtrans = mysql_fetch_assoc($rstrans))
    {
        $quotation_rows[] = $rowtrans;
    }


    /*
    |--------------------------------------------------------------------------
    | Header Files
    |--------------------------------------------------------------------------
    */

    include_once("head.php");
    include_once("header.php");
    include_once("sidebar.php");


    /*
    |--------------------------------------------------------------------------
    | Checkbox States
    |--------------------------------------------------------------------------
    */

    $chk_cat = ($rowquote['chk_cat'] == 'yes') ? 'checked' : '';
    $chk_com = ($rowquote['chk_com'] == 'yes') ? 'checked' : '';
    $chk_ser = ($rowquote['chk_ser'] == 'yes') ? 'checked' : '';
    $chk_quo = ($rowquote['chk_quo'] == 'yes') ? 'checked' : '';

?>

<div style="min-height:903px;" class="content-wrapper">

    <section class="content-bar">

        <ol class="breadcrumb">

            <li>
                <a href="../index.php">
                    <i class="fa fa-home"></i>
                    Dashboard
                </a>
            </li>

            <li>
                <a href="index.php">
                    Marketing & Sales
                </a>
            </li>

            <li>
                <a href="quotation_list.php?p=1">
                    View Quotation
                </a>
            </li>

            <li class="active">
                Update Quotation
            </li>

        </ol>

    </section>


    <section class="content-header">

        <h1>
            Update Quotation
        </h1>

    </section>


    <div class="col-md-12 col-sm-12 col-xs-12">

        <div class="portlet box yellow no-border-radius pull-left">

            <div class="portlet-title">

                <div class="caption">

                    <i class="fa fa-gift"></i>

                    Update quotation details

                </div>

            </div>


            <div class="portlet-body form">

                <form
                    class="horizontal-form"
                    method="post"
                    action=""
                    id="quotationForm"
                >

                    <div class="form-body">

						
                        <!-- Sub Company -->

                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label class="control-label">
                                        Sub Company
                                    </label>

                                    <div class="input-group">

                                        <span class="input-group-addon">

                                            <i class="fa fa-building"></i>

                                        </span>

                                        <input
                                            type="text"
                                            class="form-control"
                                            readonly
                                            value="<?php echo htmlspecialchars($sub_company_name, ENT_QUOTES, 'UTF-8'); ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="sub_company"
                                            value="<?php echo htmlspecialchars($rowquote['sub_company'], ENT_QUOTES, 'UTF-8'); ?>"
                                        >

                                    </div>

                                </div>

                            </div>

                        </div>
						
                        <!-- Quotation Number -->

                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label class="control-label">
                                        Quotation Number
                                    </label>

                                    <div class="input-group">

                                        <span class="input-group-addon">

                                            <i class="fa fa-list-ol"></i>

                                        </span>

                                        <input
                                            type="text"
                                            name="q_no"
                                            id="q_no"
                                            class="form-control"
                                            readonly
                                            value="<?php echo htmlspecialchars($rowquote['q_no'], ENT_QUOTES); ?>"
                                            required
                                        >

                                        <input
                                            type="hidden"
                                            name="id"
                                            id="id"
                                            value="<?php echo htmlspecialchars($rowquote['lead_id'], ENT_QUOTES); ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="sno"
                                            id="sno"
                                            value="<?php echo htmlspecialchars($rowquote['sno'], ENT_QUOTES); ?>"
                                        >

                                    </div>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="form-group">

                                    <label class="control-label">
                                        Product/Service Category
                                    </label>

                                    <div class="input-group">

                                        <span class="input-group-addon">

                                            <i class="fa fa-tag"></i>

                                        </span>

                                        <input
                                            type="text"
                                            name="product_s"
                                            id="product_s"
                                            class="form-control"
                                            readonly
                                            value="<?php echo htmlspecialchars($rowquote['category'], ENT_QUOTES); ?>"
                                            required
                                        >

                                    </div>

                                </div>

                            </div>

                        </div>




                        <!-- Lead -->

                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label class="control-label">
                                        Company Name
                                    </label>

                                    <div class="input-group">

                                        <span class="input-group-addon">

                                            <i class="fa fa-building"></i>

                                        </span>

                                        <input
                                            type="text"
                                            name="lead_company"
                                            class="form-control"
                                            readonly
                                            value="<?php echo htmlspecialchars($rowlead['lead_company'], ENT_QUOTES); ?>"
                                        >

                                    </div>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="form-group">

                                    <label class="control-label">
                                        Contact Person
                                    </label>

                                    <div class="input-group">

                                        <span class="input-group-addon">

                                            <i class="fa fa-user"></i>

                                        </span>

                                        <input
                                            type="text"
                                            name="person_name"
                                            class="form-control"
                                            readonly
                                            value="<?php echo htmlspecialchars($rowlead['person_name'], ENT_QUOTES); ?>"
                                        >

                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- Email -->

                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label class="control-label">
                                        Email Id(To)
                                    </label>

                                    <div class="input-group">

                                        <span class="input-group-addon">

                                            <i class="fa fa-envelope"></i>

                                        </span>

                                        <input
                                            type="text"
                                            name="e_to"
                                            class="form-control"
                                            readonly
                                            value="<?php echo htmlspecialchars($rowlead['email'], ENT_QUOTES); ?>"
                                        >

                                    </div>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="form-group">

                                    <label class="control-label">
                                        Email Id(CC)
                                    </label>

                                    <div class="input-group">

                                        <span class="input-group-addon">

                                            <i class="fa fa-envelope-o"></i>

                                        </span>

                                        <input
                                            type="text"
                                            name="e_cc"
                                            class="form-control"
                                            value="<?php echo htmlspecialchars($rowquote['e_cc'], ENT_QUOTES); ?>"
                                            placeholder="Email Id(CC)"
                                        >

                                    </div>

                                </div>

                            </div>

                        </div>


                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label class="control-label">
                                        Email Subject
                                    </label>

                                    <div class="input-group">

                                        <span class="input-group-addon">

                                            <i class="fa fa-envelope"></i>

                                        </span>

                                        <input
                                            type="text"
                                            name="e_sub"
                                            class="form-control"
                                            value="<?php echo htmlspecialchars($rowquote['e_sub'], ENT_QUOTES); ?>"
                                            placeholder="Email Subject"
                                        >

                                    </div>

                                </div>

                            </div>

                        </div>


                        <!-- Quotation Display Settings -->

                        <div class="row">

                            <div class="col-md-12">

                                <h3 class="form-section">

                                    Uncheck the corresponding checkbox of item's that you don't want in quotation

                                </h3>

                            </div>

                        </div>


                        <div class="row">

                            <div class="col-md-12">

                                <div class="col-md-3 col-sm-3 col-xs-6">

                                    <input
                                        type="checkbox"
                                        name="chk_com"
                                        value="yes"
                                        <?php echo $chk_com; ?>
                                    >

                                    <label>
                                        Commercials
                                    </label>

                                </div>


                                <div class="col-md-3 col-sm-3 col-xs-6">

                                    <input
                                        type="checkbox"
                                        name="chk_cat"
                                        value="yes"
                                        <?php echo $chk_cat; ?>
                                    >

                                    <label>
                                        Category Description
                                    </label>

                                </div>


                                <div class="col-md-3 col-sm-3 col-xs-6">

                                    <input
                                        type="checkbox"
                                        name="chk_ser"
                                        value="yes"
                                        <?php echo $chk_ser; ?>
                                    >

                                    <label>
                                        Product/Service Description
                                    </label>

                                </div>


                                <div class="col-md-3 col-sm-3 col-xs-6">

                                    <input
                                        type="checkbox"
                                        name="chk_quo"
                                        value="yes"
                                        <?php echo $chk_quo; ?>
                                    >

                                    <label>
                                        Quotation Notes
                                    </label>

                                </div>

                            </div>

                        </div>


                        <!-- Row Actions -->

                        <div class="row">

                            <div class="col-md-12 mart15 mar-bot7">

                                <input
                                    type="button"
                                    class="btn blue no-border-radius"
                                    value="Add Row"
                                    onclick="addRow()"
                                >

                                <input
                                    type="button"
                                    class="btn red no-border-radius"
                                    value="Delete Row"
                                    onclick="deleteRow()"
                                >

                            </div>

                        </div>


                        <!-- Quotation Items -->

                        <div class="row">

                            <div class="col-md-12">

                                <div class="table-scrollable">

                                    <table
                                        id="dataTable"
                                        class="table table-hover table-bordered"
                                    >

                                        <thead>

                                            <tr>

                                                <th style="width1:5%;">
                                                    Select
                                                </th>

                                                <th style="width1:15%;">
                                                    Service
                                                </th>

                                                <th style="width1:15%;">
                                                    Sub Service
                                                </th>

                                                <th style="width1:20%;">
                                                    Package name
                                                </th>

                                                <th style="width1:20%;">
                                                    Description
                                                </th>

                                                <th style="width1:12%;">
                                                    Price (<?php echo $currency; ?>)
                                                </th>

                                                <th style="width1:10%;">
                                                    Quantity
                                                </th>

                                                <th style="width1:10%;">
                                                    GST %
                                                </th>

                                                <th style="width1:13%;">
                                                    Total Amount (<?php echo $currency; ?>)
                                                </th>

                                            </tr>

                                        </thead>


                                        <tbody id="quotationRows">

                                        <?php if (!empty($quotation_rows)) { ?>

                                            <?php foreach ($quotation_rows as $row_index => $rowtrans) { ?>

                                                <?php

                                                $existing_service_id = isset($rowtrans['service_id'])
                                                    ? $rowtrans['service_id']
                                                    : '';

                                                $existing_category_id = isset($rowtrans['quotation_category_id'])
                                                    ? $rowtrans['quotation_category_id']
                                                    : '';

                                                $existing_quotation_service_id = isset($rowtrans['quotation_service_id'])
                                                    ? $rowtrans['quotation_service_id']
                                                    : '';

                                                /*
                                                 * Backward compatibility:
                                                 * old quotation rows me IDs blank ho sakte hain.
                                                 * Product name available rahega.
                                                 */

                                                ?>

                                                <tr
                                                    class="quotation-row"
                                                    data-existing-service-id="<?php echo htmlspecialchars($existing_service_id, ENT_QUOTES); ?>"
                                                    data-existing-category-id="<?php echo htmlspecialchars($existing_category_id, ENT_QUOTES); ?>"
                                                    data-existing-quotation-service-id="<?php echo htmlspecialchars($existing_quotation_service_id, ENT_QUOTES); ?>"
                                                    data-existing-product="<?php echo htmlspecialchars($rowtrans['product'], ENT_QUOTES); ?>"
                                                >

                                                    <td>

                                                        <input
                                                            type="checkbox"
                                                            name="chk[]"
                                                            value="<?php echo $row_index; ?>"
                                                            class="row-checkbox"
                                                            checked
                                                        >

                                                    </td>


                                                    <!-- SERVICE -->

                                                    <td>

                                                        <select
                                                            name="main_service[]"
                                                            class="form-control input-sm select2 quotation-main-service"
                                                            required
                                                        >

                                                            <option value="">
                                                                Select Service
                                                            </option>

                                                            <?php

                                                            $qry_edit_service = "
                                                                SELECT
                                                                    sno,
                                                                    service
                                                                FROM services
                                                                WHERE company_id = '".mysql_real_escape_string($_SESSION['company_id'])."'
                                                                ORDER BY service ASC
                                                            ";

                                                            $rs_edit_service = mysql_query($qry_edit_service, $db)
                                                                or die(mysql_error($db));

                                                            while ($row_edit_service = mysql_fetch_assoc($rs_edit_service))
                                                            {
                                                                $selected_service = '';

                                                                if (
                                                                    $existing_service_id != '' &&
                                                                    $existing_service_id == $row_edit_service['sno']
                                                                )
                                                                {
                                                                    $selected_service = 'selected';
                                                                }

                                                                echo '
                                                                    <option
                                                                        value="'.htmlspecialchars($row_edit_service['sno'], ENT_QUOTES).'"
                                                                        '.$selected_service.'
                                                                    >
                                                                        '.htmlspecialchars($row_edit_service['service'], ENT_QUOTES).'
                                                                    </option>
                                                                ';
                                                            }

                                                            ?>

                                                        </select>

                                                    </td>


                                                    <!-- CATEGORY -->

                                                    <td>

                                                        <select
                                                            name="quotation_category[]"
                                                            class="form-control input-sm select2 quotation-category"
                                                            required
                                                        >

                                                            <option value="">
                                                                Select Sub Service
                                                            </option>

                                                            <?php

                                                            if ($existing_service_id != '')
                                                            {
                                                                $qry_edit_category = "
                                                                    SELECT
                                                                        id,
                                                                        category_name
                                                                    FROM quotation_service_category
                                                                    WHERE service = '".mysql_real_escape_string($existing_service_id)."'
                                                                    AND company_id = '".mysql_real_escape_string($_SESSION['company_id'])."'
                                                                    AND status = 'Active'
                                                                    ORDER BY sort_order ASC, category_name ASC
                                                                ";

                                                                $rs_edit_category = mysql_query($qry_edit_category, $db)
                                                                    or die(mysql_error($db));

                                                                while ($row_edit_category = mysql_fetch_assoc($rs_edit_category))
                                                                {
                                                                    $selected_category = '';

                                                                    if (
                                                                        $existing_category_id != '' &&
                                                                        $existing_category_id == $row_edit_category['id']
                                                                    )
                                                                    {
                                                                        $selected_category = 'selected';
                                                                    }

                                                                    echo '
                                                                        <option
                                                                            value="'.htmlspecialchars($row_edit_category['id'], ENT_QUOTES).'"
                                                                            '.$selected_category.'
                                                                        >
                                                                            '.htmlspecialchars($row_edit_category['category_name'], ENT_QUOTES).'
                                                                        </option>
                                                                    ';
                                                                }
                                                            }

                                                            ?>

                                                        </select>

                                                    </td>


                                                    <!-- QUOTATION SERVICE -->

                                                    <td>

                                                        <select
                                                            name="service[]"
                                                            class="form-control input-sm select2 quotation-service"
                                                            required
                                                        >

                                                            <option value="">
                                                                Select Package name
                                                            </option>

                                                            <?php

                                                            if ($existing_category_id != '')
                                                            {
                                                                $qry_edit_qservice = "
                                                                    SELECT
                                                                        id,
                                                                        service_name,
                                                                        description,
                                                                        fee
                                                                    FROM quotation_service_master
                                                                    WHERE category_id = '".mysql_real_escape_string($existing_category_id)."'
                                                                    AND company_id = '".mysql_real_escape_string($_SESSION['company_id'])."'
                                                                    AND status = 'Active'
                                                                    ORDER BY service_name ASC
                                                                ";

                                                                $rs_edit_qservice = mysql_query($qry_edit_qservice, $db)
                                                                    or die(mysql_error($db));

                                                                while ($row_edit_qservice = mysql_fetch_assoc($rs_edit_qservice))
                                                                {
                                                                    $selected_qservice = '';

                                                                    if (
                                                                        $existing_quotation_service_id != '' &&
                                                                        $existing_quotation_service_id == $row_edit_qservice['id']
                                                                    )
                                                                    {
                                                                        $selected_qservice = 'selected';
                                                                    }
                                                                    elseif (
                                                                        $existing_quotation_service_id == '' &&
                                                                        $rowtrans['product'] == $row_edit_qservice['service_name']
                                                                    )
                                                                    {
                                                                        $selected_qservice = 'selected';
                                                                    }

                                                                    echo '
                                                                        <option
                                                                            value="'.htmlspecialchars($row_edit_qservice['service_name'], ENT_QUOTES).'"
                                                                            data-id="'.htmlspecialchars($row_edit_qservice['id'], ENT_QUOTES).'"
                                                                            data-description="'.htmlspecialchars($row_edit_qservice['description'], ENT_QUOTES).'"
                                                                            data-fee="'.htmlspecialchars($row_edit_qservice['fee'], ENT_QUOTES).'"
                                                                            '.$selected_qservice.'
                                                                        >
                                                                            '.htmlspecialchars($row_edit_qservice['service_name'], ENT_QUOTES).'
                                                                        </option>
                                                                    ';
                                                                }
                                                            }
                                                            elseif ($rowtrans['product'] != '')
                                                            {
                                                                /*
                                                                 * Old row fallback.
                                                                 */
                                                                echo '
                                                                    <option
                                                                        value="'.htmlspecialchars($rowtrans['product'], ENT_QUOTES).'"
                                                                        selected
                                                                    >
                                                                        '.htmlspecialchars($rowtrans['product'], ENT_QUOTES).'
                                                                    </option>
                                                                ';
                                                            }

                                                            ?>

                                                        </select>

                                                        <input
                                                            type="hidden"
                                                            name="quotation_service_id[]"
                                                            class="quotation-service-id"
                                                            value="<?php echo htmlspecialchars($existing_quotation_service_id, ENT_QUOTES); ?>"
                                                        >

                                                    </td>


                                                    <!-- DESCRIPTION -->

                                                    <td>

                                                        <textarea
                                                            name="description[]"
                                                            class="form-control input-sm quotation-description"
                                                            style="height:60px;"
                                                            required
                                                        ><?php echo htmlspecialchars($rowtrans['description']); ?></textarea>

                                                    </td>


                                                    <!-- PRICE -->

                                                    <td>

                                                        <input
                                                            type="number"
                                                            name="price[]"
                                                            class="form-control input-sm quotation-price"
                                                            value="<?php echo htmlspecialchars($rowtrans['price'], ENT_QUOTES); ?>"
                                                            min="0"
                                                            step="0.01"
                                                            required
                                                        >

                                                    </td>

                                                    <!-- QUANTITY -->

                                                    <td>

                                                        <input
                                                            type="number"
                                                            name="quantity[]"
                                                            class="form-control input-sm quotation-quantity"
                                                            value="<?php echo (isset($rowtrans['quantity']) && (float)$rowtrans['quantity'] > 0) ? htmlspecialchars($rowtrans['quantity'], ENT_QUOTES) : '1'; ?>"
                                                            min="0.01"
                                                            step="0.01"
                                                            required
                                                        >

                                                    </td>


                                                    <!-- GST -->

                                                    <td>

                                                        <input
                                                            type="number"
                                                            name="tax[]"
                                                            class="form-control input-sm quotation-tax"
                                                            value="<?php echo htmlspecialchars($rowtrans['tax_prst'], ENT_QUOTES); ?>"
                                                            min="0"
                                                            step="0.01"
                                                            required
                                                        >

                                                    </td>

                                                    <td>

                                                        <input
                                                            type="text"
                                                            class="form-control input-sm quotation-row-total"
                                                            value="0.00"
                                                            readonly
                                                        >

                                                    </td>

                                                </tr>

                                            <?php } ?>

                                        <?php } else { ?>

                                            <tr class="quotation-row">

                                                <td>

                                                    <input
                                                        type="checkbox"
                                                        name="chk[]"
                                                        value="0"
                                                        class="row-checkbox"
                                                        checked
                                                    >

                                                </td>


                                                <td>

                                                    <select
                                                        name="main_service[]"
                                                        class="form-control input-sm select2 quotation-main-service"
                                                        required
                                                    >

                                                        <option value="">
                                                            Select Service
                                                        </option>

                                                        <?php echo $ser; ?>

                                                    </select>

                                                </td>


                                                <td>

                                                    <select
                                                        name="quotation_category[]"
                                                        class="form-control input-sm select2 quotation-category"
                                                        required
                                                    >

                                                        <option value="">
                                                            Select Category
                                                        </option>

                                                    </select>

                                                </td>


                                                <td>

                                                    <select
                                                        name="service[]"
                                                        class="form-control input-sm select2 quotation-service"
                                                        required
                                                    >

                                                        <option value="">
                                                            Select Quotation Service
                                                        </option>

                                                    </select>

                                                    <input
                                                        type="hidden"
                                                        name="quotation_service_id[]"
                                                        class="quotation-service-id"
                                                        value=""
                                                    >

                                                </td>


                                                <td>

                                                    <textarea
                                                        name="description[]"
                                                        class="form-control input-sm quotation-description"
                                                        style="height:60px;"
                                                        required
                                                    ></textarea>

                                                </td>


                                                <td>

                                                    <input
                                                        type="number"
                                                        name="price[]"
                                                        class="form-control input-sm quotation-price"
                                                        min="0"
                                                        step="0.01"
                                                        required
                                                    >

                                                </td>

                                                <td>

                                                    <input
                                                        type="number"
                                                        name="quantity[]"
                                                        class="form-control input-sm quotation-quantity"
                                                        value="1"
                                                        min="0.01"
                                                        step="0.01"
                                                        required
                                                    >

                                                </td>

                                                <td>

                                                    <input
                                                        type="number"
                                                        name="tax[]"
                                                        class="form-control input-sm quotation-tax"
                                                        value="0"
                                                        min="0"
                                                        step="0.01"
                                                        required
                                                    >

                                                </td>

                                                <td>

                                                    <input
                                                        type="text"
                                                        class="form-control input-sm quotation-row-total"
                                                        value="0.00"
                                                        readonly
                                                    >

                                                </td>

                                            </tr>

                                        <?php } ?>

                                        </tbody>

                                        <tfoot>
                                            <tr>
                                                <th colspan="8" style="text-align:right;">
                                                    Grand Total (<?php echo $currency; ?>)
                                                </th>
                                                <th>
                                                    <input
                                                        type="text"
                                                        id="quotationGrandTotal"
                                                        class="form-control input-sm"
                                                        value="0.00"
                                                        readonly
                                                    >
                                                </th>
                                            </tr>
                                        </tfoot>

                                    </table>

                                </div>

                            </div>

                        </div>


                        <!-- Notes -->

                        <div class="row">

                            <div class="col-md-6">

                                <div class="portlet box yellow">

                                    <div class="portlet-title">

                                        <div class="caption">

                                            <i class="fa fa-gift"></i>

                                            Quotation Notes

                                        </div>

                                    </div>


                                    <div class="portlet-body form">

                                        <textarea
                                            name="q_note"
                                            id="q_note"
                                            class="form-control no-border"
                                            rows="6"
                                            placeholder="Quotation Notes"
                                            required
                                        ><?php echo htmlspecialchars($rowquote['q_note']); ?></textarea>

                                    </div>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="portlet box yellow">

                                    <div class="portlet-title">

                                        <div class="caption">

                                            <i class="fa fa-envelope-o"></i>

                                            Email Text

                                        </div>

                                    </div>


                                    <div class="portlet-body form">

                                        <textarea
                                            name="e_text"
                                            id="e_text"
                                            class="form-control no-border"
                                            rows="6"
                                            placeholder="Email Text"
                                            required
                                        ><?php echo htmlspecialchars($rowquote['e_text']); ?></textarea>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    <div
                        class="form-actions left"
                        style="text-align:right;"
                    >

                        <button
                            class="btn blue no-border-radius"
                            type="submit"
                            name="submit"
                        >
                            Update Quotation
                        </button>

                        <button
                            class="btn default no-border-radius"
                            type="reset"
                        >
                            Reset
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>


<!--
|--------------------------------------------------------------------------
| Row Template
|--------------------------------------------------------------------------
-->

<script type="text/template" id="quotationRowTemplate">

<tr class="quotation-row">

    <td>

        <input
            type="checkbox"
            name="chk[]"
            value=""
            class="row-checkbox"
            checked
        >

    </td>


    <td>

        <select
            name="main_service[]"
            class="form-control input-sm select2 quotation-main-service"
            required
        >

            <option value="">
                Select Service
            </option>

            <?php echo $ser; ?>

        </select>

    </td>


    <td>

        <select
            name="quotation_category[]"
            class="form-control input-sm select2 quotation-category"
            required
        >

            <option value="">
                Select Category
            </option>

        </select>

    </td>


    <td>

        <select
            name="service[]"
            class="form-control input-sm select2 quotation-service"
            required
        >

            <option value="">
                Select Quotation Service
            </option>

        </select>

        <input
            type="hidden"
            name="quotation_service_id[]"
            class="quotation-service-id"
            value=""
        >

    </td>


    <td>

        <textarea
            name="description[]"
            class="form-control input-sm quotation-description"
            style="height:60px;"
            required
        ></textarea>

    </td>


    <td>

        <input
            type="number"
            name="price[]"
            class="form-control input-sm quotation-price"
            min="0"
            step="0.01"
            required
        >

    </td>

    <td>

        <input
            type="number"
            name="quantity[]"
            class="form-control input-sm quotation-quantity"
            value="1"
            min="0.01"
            step="0.01"
            required
        >

    </td>

    <td>

        <input
            type="number"
            name="tax[]"
            class="form-control input-sm quotation-tax"
            value="0"
            min="0"
            step="0.01"
            required
        >

    </td>

    <td>

        <input
            type="text"
            class="form-control input-sm quotation-row-total"
            value="0.00"
            readonly
        >

    </td>

</tr>

</script>


<script type="text/javascript">

/*
|--------------------------------------------------------------------------
| Initialize Select2
|--------------------------------------------------------------------------
*/

function initializeSelect2(container)
{
    if (typeof $.fn.select2 !== 'undefined')
    {
        if (container)
        {
            $(container)
                .find('select.select2')
                .each(function()
                {
                    if (!$(this).hasClass('select2-hidden-accessible'))
                    {
                        $(this).select2({
                            width1: '100%'
                        });
                    }
                });
        }
        else
        {
            $('select.select2')
                .each(function()
                {
                    if (!$(this).hasClass('select2-hidden-accessible'))
                    {
                        $(this).select2({
                            width1: '100%'
                        });
                    }
                });
        }
    }
}


/*
|--------------------------------------------------------------------------
| Re-index Rows
|--------------------------------------------------------------------------
*/

function reindexRows()
{
    $('#quotationRows tr.quotation-row').each(function(index)
    {
        $(this)
            .find('.row-checkbox')
            .val(index);
    });
}

function calculateQuotationTotals()
{
    var grandTotal = 0;

    $('#quotationRows tr.quotation-row').each(function()
    {
        var row = $(this);
        var price = parseFloat(row.find('.quotation-price').val()) || 0;
        var quantity = parseFloat(row.find('.quotation-quantity').val()) || 0;
        var tax = parseFloat(row.find('.quotation-tax').val()) || 0;

        var subtotal = price * quantity;
        var gstAmount = (subtotal * tax) / 100;
        var rowTotal = subtotal + gstAmount;

        row.find('.quotation-row-total').val(rowTotal.toFixed(2));

        if (row.find('.row-checkbox').is(':checked'))
        {
            grandTotal += rowTotal;
        }
    });

    $('#quotationGrandTotal').val(grandTotal.toFixed(2));
}

$(document).on(
    'input change',
    '.quotation-price, .quotation-quantity, .quotation-tax, .row-checkbox',
    function()
    {
        calculateQuotationTotals();
    }
);


/*
|--------------------------------------------------------------------------
| Add Row
|--------------------------------------------------------------------------
*/

function addRow()
{
    var template = $('#quotationRowTemplate').html();

    $('#quotationRows').append(template);

    var newRow = $('#quotationRows tr.quotation-row').last();

    initializeSelect2(newRow);

    reindexRows();

    calculateQuotationTotals();
}


/*
|--------------------------------------------------------------------------
| Delete Row
|--------------------------------------------------------------------------
*/

function deleteRow()
{
    var totalRows =
        $('#quotationRows tr.quotation-row').length;

    var selectedRows =
        $('#quotationRows .row-checkbox:checked')
        .closest('tr');


    if (selectedRows.length == 0)
    {
        alert('Please select row(s) to delete.');

        return;
    }


    if (selectedRows.length >= totalRows)
    {
        alert('Cannot delete all the rows.');

        return;
    }


    selectedRows.each(function()
    {
        $(this)
            .find('select.select2')
            .each(function()
            {
                if (
                    typeof $.fn.select2 !== 'undefined' &&
                    $(this).hasClass('select2-hidden-accessible')
                )
                {
                    $(this).select2('destroy');
                }
            });


        $(this).remove();
    });


    reindexRows();

    calculateQuotationTotals();
}


/*
|--------------------------------------------------------------------------
| Main Service Change
|--------------------------------------------------------------------------
*/

$(document).on(
    'change',
    '.quotation-main-service',
    function()
    {
        var row = $(this).closest('tr');

        var serviceId = $(this).val();

        var categoryDropdown = row.find('.quotation-category');

        var quotationServiceDropdown = row.find('.quotation-service');


        categoryDropdown
            .empty()
            .append('<option value="">Loading...</option>')
            .trigger('change.select2');


        quotationServiceDropdown
            .empty()
            .append('<option value="">Select Quotation Service</option>')
            .trigger('change.select2');


        row.find('.quotation-service-id').val('');

        row.find('.quotation-description').val('');

        row.find('.quotation-price').val('');

        calculateQuotationTotals();


        if (serviceId == '')
        {
            categoryDropdown
                .empty()
                .append('<option value="">Select Category</option>')
                .trigger('change.select2');

            return;
        }


        $.ajax({

            url: 'get_quotation_categories.php',

            type: 'POST',

            dataType: 'json',

            data: {
                service_id: serviceId
            },

            success: function(response)
            {
                categoryDropdown.empty();

                categoryDropdown.append(
                    $('<option>', {
                        value: '',
                        text: 'Select Category'
                    })
                );


                if (
                    response.status === true &&
                    response.data &&
                    response.data.length > 0
                )
                {
                    $.each(
                        response.data,
                        function(index, item)
                        {
                            categoryDropdown.append(
                                $('<option>', {
                                    value: item.id,
                                    text: item.category_name
                                })
                            );
                        }
                    );
                }


                categoryDropdown.trigger('change.select2');
            },

            error: function()
            {
                categoryDropdown
                    .empty()
                    .append('<option value="">Unable to load categories</option>')
                    .trigger('change.select2');
            }

        });
    }
);


/*
|--------------------------------------------------------------------------
| Category Change
|--------------------------------------------------------------------------
*/

$(document).on(
    'change',
    '.quotation-category',
    function()
    {
        var row = $(this).closest('tr');

        var categoryId = $(this).val();

        var quotationServiceDropdown = row.find('.quotation-service');


        quotationServiceDropdown
            .empty()
            .append('<option value="">Loading...</option>')
            .trigger('change.select2');


        row.find('.quotation-service-id').val('');

        row.find('.quotation-description').val('');

        row.find('.quotation-price').val('');

        calculateQuotationTotals();


        if (categoryId == '')
        {
            quotationServiceDropdown
                .empty()
                .append('<option value="">Select Quotation Service</option>')
                .trigger('change.select2');

            return;
        }


        $.ajax({

            url: 'get_quotation_services.php',

            type: 'POST',

            dataType: 'json',

            data: {
                category_id: categoryId
            },

            success: function(response)
            {
                quotationServiceDropdown.empty();

                quotationServiceDropdown.append(
                    $('<option>', {
                        value: '',
                        text: 'Select Quotation Service'
                    })
                );


                if (
                    response.status === true &&
                    response.data &&
                    response.data.length > 0
                )
                {
                    $.each(
                        response.data,
                        function(index, item)
                        {
                            var option = $('<option>', {
                                value: item.service_name,
                                text: item.service_name
                            });


                            option.attr(
                                'data-id',
                                item.id
                            );


                            option.attr(
                                'data-description',
                                item.description
                            );


                            option.attr(
                                'data-fee',
                                item.fee
                            );


                            quotationServiceDropdown.append(option);
                        }
                    );
                }
                else
                {
                    quotationServiceDropdown.append(
                        $('<option>', {
                            value: '',
                            text: 'No quotation service found'
                        })
                    );
                }


                quotationServiceDropdown.trigger('change.select2');
            },

            error: function()
            {
                quotationServiceDropdown
                    .empty()
                    .append('<option value="">Unable to load services</option>')
                    .trigger('change.select2');
            }

        });
    }
);


/*
|--------------------------------------------------------------------------
| Quotation Service Change
|--------------------------------------------------------------------------
*/

$(document).on(
    'change',
    '.quotation-service',
    function(e)
    {
        var row = $(this).closest('tr');

        var selectedOption = $(this).find('option:selected');

        var quotationServiceId = selectedOption.attr('data-id');

        var description = selectedOption.attr('data-description');

        var fee = selectedOption.attr('data-fee');


        if (typeof quotationServiceId === 'undefined')
        {
            quotationServiceId = '';
        }

        if (typeof description === 'undefined')
        {
            description = '';
        }

        if (typeof fee === 'undefined')
        {
            fee = '';
        }


        row
            .find('.quotation-service-id')
            .val(quotationServiceId);


        /*
         * Edit page par page-load ke time existing description/price
         * overwrite nahi karna.
         *
         * Sirf actual user change par auto-fill hoga.
         */
        if (e && e.originalEvent)
        {
            row
                .find('.quotation-description')
                .val(description);

            row
                .find('.quotation-price')
                .val(fee);

            calculateQuotationTotals();
        }
    }
);


/*
|--------------------------------------------------------------------------
| Form Submit Safety
|--------------------------------------------------------------------------
|
| Disabled/unselected row arrays ko checkbox index ke saath sync rakho.
|--------------------------------------------------------------------------
*/

$('#quotationForm').on('submit', function()
{
    reindexRows();

    calculateQuotationTotals();
});


/*
|--------------------------------------------------------------------------
| On Page Load
|--------------------------------------------------------------------------
*/

$(document).ready(function()
{
    initializeSelect2();

    reindexRows();

    calculateQuotationTotals();
});

</script>


<?php include_once("footer.php"); ?>

<?php
}
?>
