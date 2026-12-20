<!DOCTYPE html>
<?php

include_once('chklogin.php');

if ($val == 1)
{
    visited(
        $_SERVER['REMOTE_ADDR'],
        'Visited:Support Manager/Edit Quotation Service',
        $_SERVER['REQUEST_URI'],
        $_SERVER['HTTP_REFERER']
    );


    /*
    |--------------------------------------------------------------------------
    | Update Service
    |--------------------------------------------------------------------------
    */

    if (isset($_POST['submit']))
    {
        $id = mysqli_real_escape_string(
            $conn,
            $_POST['id']
        );


        $category_id = mysqli_real_escape_string(
            $conn,
            $_POST['category_id']
        );


        $service_name = mysqli_real_escape_string(
            $conn,
            $_POST['service_name']
        );


        $description = mysqli_real_escape_string(
            $conn,
            isset($_POST['description'])
                ? $_POST['description']
                : ''
        );


        /*
        |--------------------------------------------------------------------------
        | Pricing
        |--------------------------------------------------------------------------
        */

        $fee = !empty($_POST['fee'])
            ? (float)$_POST['fee']
            : 0;


        $setup_fee = !empty($_POST['setup_fee'])
            ? (float)$_POST['setup_fee']
            : 0;


        $price_text = mysqli_real_escape_string(
            $conn,
            isset($_POST['price_text'])
                ? $_POST['price_text']
                : ''
        );


        $badge_text = mysqli_real_escape_string(
            $conn,
            isset($_POST['badge_text'])
                ? $_POST['badge_text']
                : ''
        );


        /*
        |--------------------------------------------------------------------------
        | Display Style
        |--------------------------------------------------------------------------
        */

        $display_style = mysqli_real_escape_string(
            $conn,
            isset($_POST['display_style'])
                ? $_POST['display_style']
                : 'normal'
        );


        /*
        |--------------------------------------------------------------------------
        | Other Details
        |--------------------------------------------------------------------------
        */

        $timeline = mysqli_real_escape_string(
            $conn,
            isset($_POST['timeline'])
                ? $_POST['timeline']
                : ''
        );


        $service_type = mysqli_real_escape_string(
            $conn,
            isset($_POST['service_type'])
                ? $_POST['service_type']
                : ''
        );


        $sort_order = isset($_POST['sort_order'])
            ? (int)$_POST['sort_order']
            : 0;


        $status = mysqli_real_escape_string(
            $conn,
            isset($_POST['status'])
                ? $_POST['status']
                : 'Active'
        );


        /*
        |--------------------------------------------------------------------------
        | Duplicate Check
        |--------------------------------------------------------------------------
        */

        $qrycheck = "
            SELECT id

            FROM quotation_service_master

            WHERE category_id = '".$category_id."'

            AND service_name = '".$service_name."'

            AND company_id = '".$_SESSION['company_id']."'

            AND id != '".$id."'

            LIMIT 1
        ";


        $rscheck = mysqli_query(
            $conn,
            $qrycheck
        ) or die(mysqli_error($conn));


        if (mysqli_num_rows($rscheck) > 0)
        {
            print '
                <script>
                    alert("Package already exists in this category");
                </script>
            ';
        }
        else
        {

            /*
            |--------------------------------------------------------------------------
            | Update
            |--------------------------------------------------------------------------
            */

            $qryupdate = "
                UPDATE quotation_service_master

                SET

                    category_id = '".$category_id."',

                    service_name = '".$service_name."',

                    description = '".$description."',

                    fee = '".$fee."',

                    setup_fee = '".$setup_fee."',

                    price_text = '".$price_text."',

                    badge_text = '".$badge_text."',

                    display_style = '".$display_style."',

                    timeline = '".$timeline."',

                    service_type = '".$service_type."',

                    sort_order = '".$sort_order."',

                    status = '".$status."',

                    updated_at = NOW()

                WHERE id = '".$id."'

                AND company_id = '".$_SESSION['company_id']."'
            ";


            mysqli_query(
                $conn,
                $qryupdate
            ) or die(mysqli_error($conn));


            print '
                <script>

                    alert("Package updated successfully");

                    window.location.href =
                        "quotation_service_master.php?p=1";

                </script>
            ';
        }
    }



    /*
    |--------------------------------------------------------------------------
    | Get Service
    |--------------------------------------------------------------------------
    */

    $id = isset($_GET['id'])
        ? mysqli_real_escape_string(
            $conn,
            $_GET['id']
        )
        : 0;


    $qryservice = "
        SELECT *

        FROM quotation_service_master

        WHERE id = '".$id."'

        AND company_id = '".$_SESSION['company_id']."'

        LIMIT 1
    ";


    $rsservice = mysqli_query(
        $conn,
        $qryservice
    ) or die(mysqli_error($conn));


    $rowservice = mysqli_fetch_assoc(
        $rsservice
    );


    /*
     * Invalid ID / Service not found
     */

    if (!$rowservice)
    {
        print '
            <script>

                alert("Service not found");

                window.location.href =
                    "quotation_service_master.php?p=1";

            </script>
        ';

        exit;
    }



    /*
    |--------------------------------------------------------------------------
    | Includes
    |--------------------------------------------------------------------------
    */

    include_once("head.php");
    include_once("header.php");
    include_once("sidebar1.php");

?>


<section class="cus-list">

    <div class="container-fluid">

        <div class="row">

            <div class="col-md-12">


                <div class="box box-primary mar-t-20">


                    <div class="box-header">

                        <div class="caption pull-left">

                            <i class="fa fa-cogs"></i>

                            Update Quotation Package

                        </div>

                    </div>



                    <div class="box-body">


                        <form
                            role="form"
                            method="post"
                            action=""
                        >


                            <input
                                type="hidden"
                                name="id"
                                value="<?php echo $rowservice['id']; ?>"
                            >



                            <!-- ================================================= -->
                            <!-- Category + Service Name -->
                            <!-- ================================================= -->

                            <div class="row">


                                <!-- Category -->

                                <div class="col-md-6">

                                    <label>
                                        Sub Service
                                    </label>


                                    <select
                                        name="category_id"
                                        class="form-control select2"
                                        required
                                    >


                                        <option value="">
                                            -- Select Sub Service --
                                        </option>


                                        <?php

                                        $qrycat = "
                                            SELECT
                                                id,
                                                category_name

                                            FROM quotation_service_category

                                            WHERE company_id =
                                                '".$_SESSION['company_id']."'

                                            ORDER BY
                                                sort_order ASC,
                                                category_name ASC
                                        ";


                                        $rscat = mysqli_query(
                                            $conn,
                                            $qrycat
                                        ) or die(mysqli_error($conn));


                                        while (
                                            $rowcat =
                                            mysqli_fetch_assoc($rscat)
                                        )
                                        {

                                            $selected = '';

                                            if (
                                                $rowcat['id'] ==
                                                $rowservice['category_id']
                                            )
                                            {
                                                $selected = 'selected';
                                            }

                                        ?>


                                            <option
                                                value="<?php echo $rowcat['id']; ?>"
                                                <?php echo $selected; ?>
                                            >

                                                <?php
                                                echo htmlspecialchars(
                                                    $rowcat['category_name']
                                                );
                                                ?>

                                            </option>


                                        <?php
                                        }
                                        ?>


                                    </select>

                                </div>



                                <!-- Service Name -->

                                <div class="col-md-6">

                                    <label>
                                        Name of Registration / Licence / Package
                                    </label>


                                    <input
                                        type="text"
                                        name="service_name"
                                        class="form-control"
                                        placeholder="e.g. 01 — STARTER"
                                        value="<?php
                                            echo htmlspecialchars(
                                                $rowservice['service_name']
                                            );
                                        ?>"
                                        required
                                    >

                                </div>


                            </div>



                            <!-- ================================================= -->
                            <!-- Description -->
                            <!-- ================================================= -->

                            <div
                                class="row"
                                style="margin-top:20px;"
                            >

                                <div class="col-md-12">

                                    <label>
                                        Description
                                    </label>


                                    <textarea
                                        name="description"
                                        class="form-control"
                                        rows="3"
                                        placeholder="e.g. Up to 10 employees"
                                    ><?php
                                        echo htmlspecialchars(
                                            $rowservice['description']
                                        );
                                    ?></textarea>

                                </div>

                            </div>



                            <!-- ================================================= -->
                            <!-- Pricing -->
                            <!-- ================================================= -->

                            <div
                                class="row"
                                style="margin-top:20px;"
                            >


                                <!-- Our Fee -->

                                <div class="col-md-3">

                                    <label>
                                        Our Fee
                                    </label>


                                    <input
                                        type="number"
                                        step="0.01"
                                        name="fee"
                                        class="form-control"
                                        placeholder="49999"
                                        value="<?php
                                            echo htmlspecialchars(
                                                $rowservice['fee']
                                            );
                                        ?>"
                                    >

                                </div>



                                <!-- Setup Fee -->

                                <div class="col-md-3">

                                    <label>
                                        Setup Fee
                                    </label>


                                    <input
                                        type="number"
                                        step="0.01"
                                        name="setup_fee"
                                        class="form-control"
                                        placeholder="15000"
                                        value="<?php
                                            echo htmlspecialchars(
                                                $rowservice['setup_fee']
                                            );
                                        ?>"
                                    >

                                </div>



                                <!-- Price Text -->

                                <div class="col-md-3">

                                    <label>
                                        Price Text
                                    </label>


                                    <textarea
                                        name="price_text"
                                        class="form-control"
                                        rows="2"
                                        placeholder="₹49,999 / YR"
                                    ><?php
                                        echo htmlspecialchars(
                                            $rowservice['price_text']
                                        );
                                    ?></textarea>

                                </div>



                                <!-- Badge -->

                                <div class="col-md-3">

                                    <label>
                                        Badge Text
                                    </label>


                                    <input
                                        type="text"
                                        name="badge_text"
                                        class="form-control"
                                        placeholder="MOST POPULAR"
                                        value="<?php
                                            echo htmlspecialchars(
                                                $rowservice['badge_text']
                                            );
                                        ?>"
                                    >

                                </div>


                            </div>



                            <!-- ================================================= -->
                            <!-- Other Details -->
                            <!-- ================================================= -->

                            <div
                                class="row"
                                style="margin-top:20px;"
                            >


                                <!-- Display Style -->

                                <div class="col-md-3">

                                    <label>
                                        Display Style
                                    </label>


                                    <select
                                        name="display_style"
                                        class="form-control"
                                    >


                                        <option
                                            value="normal"
                                            <?php
                                            echo $rowservice['display_style']
                                                == 'normal'
                                                ? 'selected'
                                                : '';
                                            ?>
                                        >
                                            Normal
                                        </option>


                                        <option
                                            value="package_card"
                                            <?php
                                            echo $rowservice['display_style']
                                                == 'package_card'
                                                ? 'selected'
                                                : '';
                                            ?>
                                        >
                                            Package Card
                                        </option>


                                    </select>

                                </div>



                                <!-- Timeline -->

                                <div class="col-md-3">

                                    <label>
                                        Timeline
                                    </label>


                                    <input
                                        type="text"
                                        name="timeline"
                                        class="form-control"
                                        placeholder="3-5 days"
                                        value="<?php
                                            echo htmlspecialchars(
                                                $rowservice['timeline']
                                            );
                                        ?>"
                                    >

                                </div>



                                <!-- Service Type -->

                                <div class="col-md-3">

                                    <label>
                                        Type
                                    </label>


                                    <select
                                        name="service_type"
                                        class="form-control"
                                    >


                                        <option
                                            value=""
                                            <?php
                                            echo $rowservice['service_type']
                                                == ''
                                                ? 'selected'
                                                : '';
                                            ?>
                                        >
                                            Select Type
                                        </option>
										

                                        <option
                                            value="Add-on"
                                            <?php
                                            echo $rowservice['service_type']
                                                == 'Add-on'
                                                ? 'selected'
                                                : '';
                                            ?>
                                        >
                                            Add-on
                                        </option>


                                        <option
                                            value="Included"
                                            <?php
                                            echo $rowservice['service_type']
                                                == 'Included'
                                                ? 'selected'
                                                : '';
                                            ?>
                                        >
                                            Included
                                        </option>


                                        <option
                                            value="Optional"
                                            <?php
                                            echo $rowservice['service_type']
                                                == 'Optional'
                                                ? 'selected'
                                                : '';
                                            ?>
                                        >
                                            Optional
                                        </option>


                                        <option
                                            value="Package"
                                            <?php
                                            echo $rowservice['service_type']
                                                == 'Package'
                                                ? 'selected'
                                                : '';
                                            ?>
                                        >
                                            Package
                                        </option>


                                    </select>

                                </div>



                                <!-- Sort Order -->

                                <div class="col-md-3">

                                    <label>
                                        Sort Order
                                    </label>


                                    <input
                                        type="number"
                                        name="sort_order"
                                        class="form-control"
                                        value="<?php
                                            echo (int)$rowservice['sort_order'];
                                        ?>"
                                    >

                                </div>


                            </div>



                            <!-- ================================================= -->
                            <!-- Status -->
                            <!-- ================================================= -->

                            <div
                                class="row"
                                style="margin-top:20px;"
                            >


                                <div class="col-md-3">

                                    <label>
                                        Status
                                    </label>


                                    <select
                                        name="status"
                                        class="form-control"
                                    >


                                        <option
                                            value="Active"
                                            <?php
                                            echo $rowservice['status']
                                                == 'Active'
                                                ? 'selected'
                                                : '';
                                            ?>
                                        >
                                            Active
                                        </option>


                                        <option
                                            value="Inactive"
                                            <?php
                                            echo $rowservice['status']
                                                == 'Inactive'
                                                ? 'selected'
                                                : '';
                                            ?>
                                        >
                                            Inactive
                                        </option>


                                    </select>

                                </div>


                            </div>



                            <!-- ================================================= -->
                            <!-- Buttons -->
                            <!-- ================================================= -->

                            <div
                                class="form-actions right"
                                style="
                                    text-align:right;
                                    margin-top:20px;
                                "
                            >


                                <button
                                    type="submit"
                                    name="submit"
                                    class="btn btn-primary blue no-border-radius"
                                >

                                    Update

                                </button>


                                <button
                                    type="reset"
                                    class="btn default no-border-radius"
                                >

                                    Reset

                                </button>


                            </div>


                        </form>


                    </div>


                </div>


            </div>


        </div>


    </div>


</section>


</div>


<?php include_once("footer.php"); ?>


<?php
}
?>