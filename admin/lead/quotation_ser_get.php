<!DOCTYPE html>
<?php

include_once('chklogin.php');

if ($val == 1)
{

    visited(
        $_SERVER['REMOTE_ADDR'],
        'Visited:Generate Quotation Page',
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


    $prefix = '';

    if (!empty($rownote['quo_prefix']))
    {
        $prefix = $rownote['quo_prefix']."/";
    }


    /*
    |--------------------------------------------------------------------------
    | Lead Details
    |--------------------------------------------------------------------------
    */

    $lead_id = isset($_GET['id'])
        ? mysql_real_escape_string($_GET['id'])
        : '';

    if (isset($_POST['id']) && $_POST['id'] != '')
    {
        $lead_id = mysql_real_escape_string($_POST['id']);
    }


    $qrylead = "
        SELECT *
        FROM lead_info
        WHERE sno = '".$lead_id."'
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
    | Generate Quotation
    |--------------------------------------------------------------------------
    */

    if (isset($_POST['submit']))
    {

        $q_no = mysql_real_escape_string($_POST['q_no']);

        $queryck = "
            SELECT sno
            FROM lead_quotepro
            WHERE company = '".mysql_real_escape_string($_SESSION['company'])."'
            AND q_no = '".$q_no."'
            LIMIT 1
        ";

        $rstrans = mysql_query($queryck, $db)
            or die(mysql_error($db));

        $num = mysql_num_rows($rstrans);


        if ($num == 0)
        {

            if (!empty($_POST['chk']))
            {

                /*
                |--------------------------------------------------------------------------
                | Insert Quotation Header
                |--------------------------------------------------------------------------
                */

                $qry_quote = "
                    INSERT INTO lead_quotepro
                    (
                        lead_id,
                        q_no,
                        q_adder,
                        q_type,
                        category,
                        e_sub,
                        e_cc,
                        e_text,
                        q_note,
                        chk_cat,
                        chk_com,
                        chk_ser,
                        chk_quo,
                        sub_company,
                        company
                    )
                    VALUES
                    (
                        '".mysql_real_escape_string($_POST['id'])."',
                        '".mysql_real_escape_string($_POST['q_no'])."',
                        '".mysql_real_escape_string($rowuser['name'])."',
                        'service',
                        '".mysql_real_escape_string($_POST['product_s'])."',
                        '".mysql_real_escape_string($_POST['e_sub'])."',
                        '".mysql_real_escape_string($_POST['e_cc'])."',
                        '".mysql_real_escape_string($_POST['e_text'])."',
                        '".mysql_real_escape_string($_POST['q_note'])."',
                        '".mysql_real_escape_string(isset($_POST['chk_cat']) ? $_POST['chk_cat'] : '')."',
                        '".mysql_real_escape_string(isset($_POST['chk_com']) ? $_POST['chk_com'] : '')."',
                        '".mysql_real_escape_string(isset($_POST['chk_ser']) ? $_POST['chk_ser'] : '')."',
                        '".mysql_real_escape_string(isset($_POST['chk_quo']) ? $_POST['chk_quo'] : '')."',
                        '".mysql_real_escape_string($_POST['sub_company'])."',
                        '".mysql_real_escape_string($_SESSION['company'])."'
                    )
                ";

                $row_quote = mysql_query($qry_quote, $db)
                    or die(mysql_error($db));


                /*
                |--------------------------------------------------------------------------
                | Get Quotation ID
                |--------------------------------------------------------------------------
                |
                | mysql_insert_id() MAX(sno) se safer hai.
                |
                */

                $q_id = mysql_insert_id($db);


                /*
                |--------------------------------------------------------------------------
                | Insert Selected Rows
                |--------------------------------------------------------------------------
                */

                $tamount = 0;


                foreach ($_POST['chk'] as $selected)
                {

                    /*
                     * Checkbox value actual row index hai.
                     * Isliye beech ki row unchecked hone par bhi wrong row save nahi hogi.
                     */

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
                            '".mysql_real_escape_string($q_id)."',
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
                    WHERE sno = '".mysql_real_escape_string($q_id)."'
                    AND company = '".mysql_real_escape_string($_SESSION['company'])."'
                ";

                mysql_query($query, $db)
                    or die(mysql_error($db));


                print '
                    <script>
                        alert("Quotation successfully Generated");
						window.location.href="quotation_list.php?p=1";
                    </script>
                ';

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
        else
        {

            print '
                <script>
                    alert("Quotation No ('.htmlspecialchars($_POST['q_no'], ENT_QUOTES).') already generated.");
                </script>
            ';
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Header Files
    |--------------------------------------------------------------------------
    */

    include_once("head.php");
    include_once("header.php");
    include_once("sidebar.php");

?>

<div style="min-height:903px;" class="content-wrapper">

    <section class="content-bar">

        <ol class="breadcrumb">

            <?php if ($_SESSION['product_type'] == 'ERP') { ?>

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
                    <a href="lead.php?p=1">
                        View All Leads
                    </a>
                </li>

                <li class="active">
                    Create Quotation
                </li>

            <?php } else { ?>

                <li>
                    <a href="../index.php">
                        <i class="fa fa-home"></i>
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="lead.php?p=1">
                        View All Leads
                    </a>
                </li>

                <li class="active">
                    Create Quotation
                </li>

            <?php } ?>

        </ol>

    </section>


    <section class="content-header">

        <h1>
            Create Quotation
        </h1>

    </section>


    <div class="col-md-12 col-sm-12 col-xs-12">

        <div class="portlet box yellow no-border-radius pull-left">

            <div class="portlet-title">

                <div class="caption">

                    <i class="fa fa-gift"></i>

                    Enter quotation details

                </div>

            </div>


            <?php

            /*
            |--------------------------------------------------------------------------
            | Last Quotation Number
            |--------------------------------------------------------------------------
            */

            $inv = '';

            $invoice = "
                SELECT q_no
                FROM lead_quotepro
                WHERE company = '".mysql_real_escape_string($_SESSION['company'])."'
                ORDER BY sno DESC
                LIMIT 1
            ";

            $invoice1 = mysql_query($invoice)
                or die(mysql_error($db));

            if ($invoice2 = mysql_fetch_assoc($invoice1))
            {
                $inv = $invoice2['q_no'];
            }


            $total_inv_cnt = 1;

            $qry_inv_cnt = "
                SELECT sno
                FROM lead_quotepro
                WHERE company = '".mysql_real_escape_string($_SESSION['company'])."'
            ";

            $rs_inv_cnt = mysql_query($qry_inv_cnt, $db)
                or die(mysql_error($db));

            $total_inv_cnt += mysql_num_rows($rs_inv_cnt);

            ?>


            <div class="portlet-body form">

                <form
                    class="horizontal-form"
                    method="post"
                    action=""
                    id="quotationForm"
                >

                    <div class="form-body">


                        <!-- Quotation Number -->
						<div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label class="control-label">

                                        <b>
                                            Sub Company
                                        </b>

                                    </label>

                                    <div class="input-group">

                                        <span class="input-group-addon">

                                            <i class="fa fa-list-ol"></i>

                                        </span>
										
										<?php
											/** sub company */
											$qry_invoice_company = "
												SELECT id, company_id, short_company
												FROM company_invoice_master
												WHERE company_id = '".(int)$_SESSION['company_id']."'
												  AND short_company IS NOT NULL
												  AND short_company != ''
												  AND status = 1
												ORDER BY short_company ASC
											";

											$rs_invoice_company = mysqli_query($conn, $qry_invoice_company)
												or die(mysqli_error($conn));

										?>
										<select
											name="sub_company"
											id="sub_company"
											required
											class="form-control no-border-radius"
										>
											<option value="">Select Sub Company</option>

											<?php
											while ($row_invoice_company = mysqli_fetch_assoc($rs_invoice_company)) {
											?>
												<option value="<?php echo $row_invoice_company['id']; ?>">
													<?php echo htmlspecialchars($row_invoice_company['short_company']); ?>
												</option>
											<?php
											}
											?>

										</select>
                                    </div>

                                </div>

                            </div>
						</div>
							
                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label class="control-label">

                                        <b>
                                            Last Quotation Number:
                                            <?php echo htmlspecialchars($inv); ?>
                                        </b>

                                    </label>

                                    <div class="input-group">

                                        <span class="input-group-addon">

                                            <i class="fa fa-list-ol"></i>

                                        </span>

                                        <input
                                            type="text"
                                            name="q_no"
                                            id="q_no"
                                            value="<?php echo $prefix.str_pad($total_inv_cnt, 5, '0', STR_PAD_LEFT); ?>"
                                            class="form-control"
                                            placeholder="Quotation Number"
                                            required
                                        >

                                        <input
                                            type="hidden"
                                            name="id"
                                            id="id"
                                            value="<?php echo htmlspecialchars($lead_id); ?>"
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
                                            value="<?php echo htmlspecialchars($rowlead['product_s']); ?>"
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
                                            value="<?php echo htmlspecialchars($rowlead['lead_company']); ?>"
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
                                            value="<?php echo htmlspecialchars($rowlead['person_name']); ?>"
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
                                            value="<?php echo htmlspecialchars($rowlead['email']); ?>"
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
                                        checked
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
                                        checked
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
                                        checked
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
                                        checked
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

                                <div class="table-scrollable table-responsive">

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
												
												
                                                <th style="width1:12%;">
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

                                                        <?php echo $ser; ?>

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
                                                            Select Package
                                                        </option>

                                                    </select>

                                                    <input
                                                        type="hidden"
                                                        name="quotation_service_id[]"
                                                        class="quotation-service-id"
                                                        value=""
                                                    >

                                                </td>


                                                <!-- DESCRIPTION -->

                                                <td>

                                                    <textarea
                                                        name="description[]"
                                                        class="form-control input-sm quotation-description"
                                                        style="height:60px;"
                                                        required
                                                    ></textarea>

                                                </td>


                                                <!-- PRICE -->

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


                                                <!-- GST -->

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
                                            style="color:grey;"
                                            placeholder="Quotation Notes"
                                            required
                                        ><?php echo isset($rownote['quo_note']) ? $rownote['quo_note'] : ''; ?></textarea>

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
                                            style="color:grey;"
                                            required
                                        >Dear Sir/Madam,<br><br>
Refer our conversation and references, Please find the attached quote for your kind consideration.
<br>Waiting for quick reply.<br>
Thanks<br><br>
Regards<br></textarea>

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
                            Generate Quotation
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
|
| Add Row me existing Select2 DOM clone nahi karenge.
| Fresh HTML template use karenge.
|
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
|
| Bahut important:
| Checkbox ka value row array index ke equal rahega.
|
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


    /*
     * Select2 ko destroy karke row remove karna cleaner hai.
     */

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

        var row =
            $(this).closest('tr');


        var serviceId =
            $(this).val();


        var categoryDropdown =
            row.find('.quotation-category');


        var quotationServiceDropdown =
            row.find('.quotation-service');


        /*
         * Reset Category
         */

        categoryDropdown
            .empty()
            .append(
                '<option value="">Loading...</option>'
            )
            .trigger('change.select2');


        /*
         * Reset Quotation Service
         */

        quotationServiceDropdown
            .empty()
            .append(
                '<option value="">Select Quotation Service</option>'
            )
            .trigger('change.select2');


        row.find('.quotation-service-id').val('');

        row.find('.quotation-description').val('');

        row.find('.quotation-price').val('');

        calculateQuotationTotals();


        if (serviceId == '')
        {

            categoryDropdown
                .empty()
                .append(
                    '<option value="">Select Category</option>'
                )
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
                    .append(
                        '<option value="">Unable to load categories</option>'
                    )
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

        var row =
            $(this).closest('tr');


        var categoryId =
            $(this).val();


        var quotationServiceDropdown =
            row.find('.quotation-service');


        quotationServiceDropdown
            .empty()
            .append(
                '<option value="">Loading...</option>'
            )
            .trigger('change.select2');


        row.find('.quotation-service-id').val('');

        row.find('.quotation-description').val('');

        row.find('.quotation-price').val('');

        calculateQuotationTotals();


        if (categoryId == '')
        {

            quotationServiceDropdown
                .empty()
                .append(
                    '<option value="">Select Quotation Service</option>'
                )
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

                            /*
                             * VALUE service_name rakha hai because existing
                             * lead_quotepro_trans.product me service name
                             * ja raha tha.
                             */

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
                    .append(
                        '<option value="">Unable to load services</option>'
                    )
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
    function()
    {

        var row =
            $(this).closest('tr');


        var selectedOption =
            $(this).find('option:selected');


        var quotationServiceId =
            selectedOption.attr('data-id');


        var description =
            selectedOption.attr('data-description');


        var fee =
            selectedOption.attr('data-fee');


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


        row
            .find('.quotation-description')
            .val(description);


        row
            .find('.quotation-price')
            .val(fee);

        calculateQuotationTotals();

    }
);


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
