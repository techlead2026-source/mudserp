<!DOCTYPE html>
<?php

include_once('chklogin.php');

if ($val == 1)
{

    visited(
        $_SERVER['REMOTE_ADDR'],
        'Visited:Support Manager/Add Quotation Service',
        $_SERVER['REQUEST_URI'],
        $_SERVER['HTTP_REFERER']
    );


    /*
    |--------------------------------------------------------------------------
    | Save Service
    |--------------------------------------------------------------------------
    */

    if (isset($_POST['submit']))
    {

        if (
            !empty($_POST['category_id']) &&
            !empty($_POST['service_name'])
        )
        {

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


            $display_style = mysqli_real_escape_string(
                $conn,
                isset($_POST['display_style'])
                    ? $_POST['display_style']
                    : 'normal'
            );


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
                | Insert Service
                |--------------------------------------------------------------------------
                */

                $qryinsert = "
                    INSERT INTO quotation_service_master
                    (
                        category_id,
                        service_name,
                        description,
                        fee,
                        setup_fee,
                        price_text,
                        badge_text,
                        display_style,
                        timeline,
                        service_type,
                        sort_order,
                        status,
                        company_id,
                        created_at
                    )
                    VALUES
                    (
                        '".$category_id."',
                        '".$service_name."',
                        '".$description."',
                        '".$fee."',
                        '".$setup_fee."',
                        '".$price_text."',
                        '".$badge_text."',
                        '".$display_style."',
                        '".$timeline."',
                        '".$service_type."',
                        '".$sort_order."',
                        '".$status."',
                        '".$_SESSION['company_id']."',
                        NOW()
                    )
                ";


                mysqli_query(
                    $conn,
                    $qryinsert
                ) or die(mysqli_error($conn));


                print '
                    <script>
                        alert("Package saved successfully");
                        window.location.href="quotation_service_master.php?p=1";
                    </script>
                ';

            }

        }
        else
        {

            print '
                <script>
                    alert("Please enter required details");
                </script>
            ';

        }

    }



    /*
    |--------------------------------------------------------------------------
    | Layout Includes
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

                            Add Quotation Package

                        </div>

                    </div>



                    <div class="box-body">


                        <form
                            role="form"
                            method="post"
                            action=""
                        >


                            <!-- Row 1 -->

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

                                            WHERE company_id = '".$_SESSION['company_id']."'
                                            AND status = 'Active'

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

                                        ?>

                                            <option
                                                value="<?php echo $rowcat['id']; ?>"
                                                <?php
                                                echo isset($_POST['category_id']) &&
                                                    $_POST['category_id'] == $rowcat['id']
                                                    ? 'selected'
                                                    : '';
                                                ?>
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
                                            echo isset($_POST['service_name'])
                                                ? htmlspecialchars($_POST['service_name'])
                                                : '';
                                        ?>"
                                        required
                                    >

                                </div>


                            </div>



                            <!-- Description -->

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
                                        echo isset($_POST['description'])
                                            ? htmlspecialchars($_POST['description'])
                                            : '';
                                    ?></textarea>

                                </div>

                            </div>



                            <!-- Pricing -->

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
                                            echo isset($_POST['fee'])
                                                ? htmlspecialchars($_POST['fee'])
                                                : '';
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
                                            echo isset($_POST['setup_fee'])
                                                ? htmlspecialchars($_POST['setup_fee'])
                                                : '';
                                        ?>"
                                    >

                                </div>



                                <!-- Price Text -->

                                <div class="col-md-3">

                                    <label>
                                        Price Text
                                    </label>

                                    <input
                                        type="text"
                                        name="price_text"
                                        class="form-control"
                                        placeholder="₹49,999 / YR"
                                        value="<?php
                                            echo isset($_POST['price_text'])
                                                ? htmlspecialchars($_POST['price_text'])
                                                : '';
                                        ?>"
                                    >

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
                                            echo isset($_POST['badge_text'])
                                                ? htmlspecialchars($_POST['badge_text'])
                                                : '';
                                        ?>"
                                    >

                                </div>


                            </div>



                            <!-- Other Details -->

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
                                            echo isset($_POST['display_style']) &&
                                                $_POST['display_style'] == 'normal'
                                                ? 'selected'
                                                : '';
                                            ?>
                                        >
                                            Normal
                                        </option>


                                        <option
                                            value="package_card"
                                            <?php
                                            echo isset($_POST['display_style']) &&
                                                $_POST['display_style'] == 'package_card'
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
                                            echo isset($_POST['timeline'])
                                                ? htmlspecialchars($_POST['timeline'])
                                                : '';
                                        ?>"
                                    >

                                </div>



                                <!-- Type -->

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
                                            echo isset($_POST['service_type']) &&
                                                $_POST['service_type'] == 'Select Type'
                                                ? 'selected'
                                                : '';
                                            ?>
                                        >  Select Type
                                        </option>
										
                                        <option
                                            value="Add-on"
                                            <?php
                                            echo isset($_POST['service_type']) &&
                                                $_POST['service_type'] == 'Add-on'
                                                ? 'selected'
                                                : '';
                                            ?>
                                        >
                                            Add-on
                                        </option>


                                        <option
                                            value="Included"
                                            <?php
                                            echo isset($_POST['service_type']) &&
                                                $_POST['service_type'] == 'Included'
                                                ? 'selected'
                                                : '';
                                            ?>
                                        >
                                            Included
                                        </option>


                                        <option
                                            value="Optional"
                                            <?php
                                            echo isset($_POST['service_type']) &&
                                                $_POST['service_type'] == 'Optional'
                                                ? 'selected'
                                                : '';
                                            ?>
                                        >
                                            Optional
                                        </option>


                                        <option
                                            value="Package"
                                            <?php
                                            echo isset($_POST['service_type']) &&
                                                $_POST['service_type'] == 'Package'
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
                                            echo isset($_POST['sort_order'])
                                                ? (int)$_POST['sort_order']
                                                : 0;
                                        ?>"
                                    >

                                </div>


                            </div>



                            <!-- Status -->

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
                                            echo !isset($_POST['status']) ||
                                                $_POST['status'] == 'Active'
                                                ? 'selected'
                                                : '';
                                            ?>
                                        >
                                            Active
                                        </option>


                                        <option
                                            value="Inactive"
                                            <?php
                                            echo isset($_POST['status']) &&
                                                $_POST['status'] == 'Inactive'
                                                ? 'selected'
                                                : '';
                                            ?>
                                        >
                                            Inactive
                                        </option>

                                    </select>

                                </div>

                            </div>



                            <!-- Actions -->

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

                                    Save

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