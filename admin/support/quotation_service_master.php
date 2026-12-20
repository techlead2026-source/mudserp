<!DOCTYPE html>
<?php

include_once('chklogin.php');

if ($val == 1)
{

    visited(
        $_SERVER['REMOTE_ADDR'],
        'Visited:Support Manager/List Quotation Services',
        $_SERVER['REQUEST_URI'],
        $_SERVER['HTTP_REFERER']
    );


    /*
    |--------------------------------------------------------------------------
    | Delete Service
    |--------------------------------------------------------------------------
    */

    if (!empty($_GET['del']))
    {

        $id = mysqli_real_escape_string(
            $conn,
            $_GET['del']
        );


        $qrydel = "
            DELETE FROM quotation_service_master
            WHERE id = '".$id."'
            AND company_id = '".$_SESSION['company_id']."'
        ";


        mysqli_query(
            $conn,
            $qrydel
        ) or die(mysqli_error($conn));


        print '
            <script>
                alert("Service deleted successfully");
                window.location.href="quotation_service_master.php?p=1";
            </script>
        ';
    }


    $menu_active = "quotation_service_master";


    include_once("head.php");
    include_once("header.php");
    include_once("sidebar1.php");



    /*
    |--------------------------------------------------------------------------
    | Filters
    |--------------------------------------------------------------------------
    */

    $where = "
        WHERE qsm.company_id = '".$_SESSION['company_id']."'
    ";


    if (!empty($_GET['keyword']))
    {

        $keyword = mysqli_real_escape_string(
            $conn,
            $_GET['keyword']
        );


        $where .= "
            AND
            (
                qsm.service_name LIKE '%".$keyword."%'
                OR qsm.description LIKE '%".$keyword."%'
                OR qsm.price_text LIKE '%".$keyword."%'
                OR qsm.badge_text LIKE '%".$keyword."%'
                OR qsc.category_name LIKE '%".$keyword."%'
            )
        ";
    }


    if (!empty($_GET['category_id']))
    {

        $category_id = mysqli_real_escape_string(
            $conn,
            $_GET['category_id']
        );


        $where .= "
            AND qsm.category_id = '".$category_id."'
        ";
    }


    if (!empty($_GET['display_style']))
    {

        $display_style = mysqli_real_escape_string(
            $conn,
            $_GET['display_style']
        );


        $where .= "
            AND qsm.display_style = '".$display_style."'
        ";
    }


    if (!empty($_GET['status']))
    {

        $status = mysqli_real_escape_string(
            $conn,
            $_GET['status']
        );


        $where .= "
            AND qsm.status = '".$status."'
        ";
    }



    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    */

    $r_page = !empty($_GET['r_page'])
        ? (int)$_GET['r_page']
        : 15;


    $qrycount = "
        SELECT qsm.id

        FROM quotation_service_master qsm

        LEFT JOIN quotation_service_category qsc
            ON qsc.id = qsm.category_id

        ".$where."
    ";


    $rscount = mysqli_query(
        $conn,
        $qrycount
    ) or die(mysqli_error($conn));


    $a = mysqli_num_rows($rscount);


    $max = ceil(
        $a / $r_page
    );


    if ($max < 1)
    {
        $max = 1;
    }


    $p = isset($_GET['p'])
        ? (int)$_GET['p']
        : 1;


    if ($p < 1)
    {
        $p = 1;
    }


    if ($p > $max)
    {
        $p = $max;
    }


    $s = ($p - 1) * $r_page;

?>


<section
    class="content-header col-md-12"
    style="padding-bottom:10px"
>

    <div class="row">


        <!-- Pagination -->

        <div class="col-md-12 pagination_new">


            <div class="col-md-5">


                <div class="col-md-3">

                    <a href="quotation_service_master.php?p=1">

                        <i class="fa fa-fast-backward"></i>

                    </a>


                    &nbsp;&nbsp;&nbsp;&nbsp;


                    <?php if ($p > 1) { ?>

                        <a
                            href="quotation_service_master.php?p=<?php echo $p - 1; ?>"
                        >

                            <i class="fa fa-step-backward"></i>

                        </a>

                    <?php } ?>

                </div>


                <div class="col-md-6 text-center">

                    Page <?php echo $p; ?>
                    of <?php echo $max; ?>

                    (Total Services: <?php echo $a; ?>)

                </div>


                <div class="col-md-3 text-right">

                    <?php if ($p < $max) { ?>

                        <a
                            href="quotation_service_master.php?p=<?php echo $p + 1; ?>"
                        >

                            <i class="fa fa-step-forward"></i>

                        </a>

                    <?php } ?>


                    &nbsp;&nbsp;&nbsp;&nbsp;


                    <a
                        href="quotation_service_master.php?p=<?php echo $max; ?>"
                    >

                        <i class="fa fa-fast-forward"></i>

                    </a>

                </div>


            </div>



            <!-- Actions -->

            <div class="col-md-7 text-right">

                <button
                    onclick="displaySubMenu()"
                    class="btn btn-primary btn-sm pull-right actn_btn"
                >

                    <i class="fa fa-plus"></i>

                    Action

                </button>


                <ul
                    class="list-unstyled actn_btn_menu"
                    id="actn_btn_menu"
                >


                    <li class="cus-btn">

                        <a href="add_quotation_service_master.php">

                            <i class="fa fa-plus"></i>

                            Add Package

                        </a>

                    </li>


                    <li class="cus-btn">

                        <a href="quotation_service_category.php?p=1">

                            <i class="fa fa-list"></i>

                            Manage Sub Services

                        </a>

                    </li>


                </ul>

            </div>


        </div>



        <!-- Filters -->

        <div class="col-md-12">

            <section class="search">


                <form
                    method="get"
                    action="quotation_service_master.php"
                >


                    <input
                        type="hidden"
                        name="p"
                        value="1"
                    >


                    <!-- Search -->

                    <div class="col-md-3 no-padding-left">

                        <input
                            type="text"
                            name="keyword"
                            class="form-control"
                            placeholder="Service / Description / Badge"
                            value="<?php
                                echo isset($_GET['keyword'])
                                    ? htmlspecialchars($_GET['keyword'])
                                    : '';
                            ?>"
                        >

                    </div>



                    <!-- Category -->

                    <div class="col-md-3 no-padding-left">

                        <select
                            name="category_id"
                            class="form-control select2"
                        >

                            <option value="">
                                All Sub Services
                            </option>


                            <?php

                            $qrycat = "
                                SELECT
                                    id,
                                    category_name

                                FROM quotation_service_category

                                WHERE company_id = '".$_SESSION['company_id']."'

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
                                    isset($_GET['category_id']) &&
                                    $_GET['category_id'] == $rowcat['id']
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



                    <!-- Display Style -->

                    <div class="col-md-2 no-padding-left">

                        <select
                            name="display_style"
                            class="form-control"
                        >

                            <option value="">
                                All Styles
                            </option>


                            <option
                                value="normal"
                                <?php
                                echo isset($_GET['display_style']) &&
                                    $_GET['display_style'] == 'normal'
                                    ? 'selected'
                                    : '';
                                ?>
                            >
                                Normal
                            </option>


                            <option
                                value="package_card"
                                <?php
                                echo isset($_GET['display_style']) &&
                                    $_GET['display_style'] == 'package_card'
                                    ? 'selected'
                                    : '';
                                ?>
                            >
                                Package Card
                            </option>

                        </select>

                    </div>



                    <!-- Status -->

                    <div class="col-md-2 no-padding-left">

                        <select
                            name="status"
                            class="form-control"
                        >

                            <option value="">
                                All Status
                            </option>


                            <option
                                value="Active"
                                <?php
                                echo isset($_GET['status']) &&
                                    $_GET['status'] == 'Active'
                                    ? 'selected'
                                    : '';
                                ?>
                            >
                                Active
                            </option>


                            <option
                                value="Inactive"
                                <?php
                                echo isset($_GET['status']) &&
                                    $_GET['status'] == 'Inactive'
                                    ? 'selected'
                                    : '';
                                ?>
                            >
                                Inactive
                            </option>

                        </select>

                    </div>



                    <!-- Records -->

                    <div class="col-md-1 no-padding-left">

                        <select
                            name="r_page"
                            class="form-control"
                        >

                            <option
                                value="15"
                                <?php echo $r_page == 15 ? 'selected' : ''; ?>
                            >
                                15
                            </option>

                            <option
                                value="30"
                                <?php echo $r_page == 30 ? 'selected' : ''; ?>
                            >
                                30
                            </option>

                            <option
                                value="50"
                                <?php echo $r_page == 50 ? 'selected' : ''; ?>
                            >
                                50
                            </option>

                        </select>

                    </div>



                    <!-- Filter Button -->

                    <div class="col-md-1">

                        <input
                            type="submit"
                            name="search"
                            value="Filter"
                            class="btn blue"
                        >

                    </div>


                </form>


            </section>

        </div>


    </div>

</section>


<br>


<section class="cus-list">

    <div class="container-fluid">

        <div class="row">

            <div class="col-md-12">


                <div class="box box-primary">


                    <div class="box-header">

                        <h4 class="box-title">

                            Manage Quotation Package Master

                        </h4>

                    </div>



                    <div class="box-body">


                        <div class="table-responsive">


                            <table
                                class="table table-bordered table-hover"
                            >


                                <thead>

                                    <tr>

                                        <th>#</th>

                                        <th>Sub Service</th>

                                        <th>Registration / Licence / Package</th>

                                        <th>Description</th>

                                        <th>Our Fee</th>

                                        <th>Setup Fee</th>

                                        <th>Price Text</th>

                                        <th>Badge</th>

                                        <th>Timeline</th>

                                        <th>Type</th>

                                        <th>Display Style</th>

                                        <th>Status</th>

                                        <th>Action</th>

                                    </tr>

                                </thead>



                                <tbody>

                                <?php


                                $qrylist = "
                                    SELECT

                                        qsm.*,

                                        qsc.category_name

                                    FROM quotation_service_master qsm

                                    LEFT JOIN quotation_service_category qsc
                                        ON qsc.id = qsm.category_id

                                    ".$where."

                                    ORDER BY

                                        qsc.sort_order ASC,

                                        qsm.sort_order ASC,

                                        qsm.id DESC

                                    LIMIT ".$s.",".$r_page."
                                ";


                                $rslist = mysqli_query(
                                    $conn,
                                    $qrylist
                                ) or die(mysqli_error($conn));


                                $i = $s + 1;


                                while (
                                    $row =
                                    mysqli_fetch_assoc($rslist)
                                )
                                {

                                ?>

                                    <tr>


                                        <!-- Serial -->

                                        <td>

                                            <?php echo $i; ?>

                                        </td>



                                        <!-- Category -->

                                        <td>

                                            <?php
                                            echo htmlspecialchars(
                                                $row['category_name']
                                            );
                                            ?>

                                        </td>



                                        <!-- Service -->

                                        <td>

                                            <strong>

                                                <?php
                                                echo htmlspecialchars(
                                                    $row['service_name']
                                                );
                                                ?>

                                            </strong>

                                        </td>



                                        <!-- Description -->
									<td>
										<span
											data-toggle="tooltip"
											data-placement="top"
											title="<?php echo htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8'); ?>"
											style="cursor:pointer;"
										>
											<?php
											$description = $row['description'];

											echo nl2br(
												htmlspecialchars(
													mb_strlen($description, 'UTF-8') > 50
														? mb_substr($description, 0, 50, 'UTF-8') . '...'
														: $description,
													ENT_QUOTES,
													'UTF-8'
												)
											);
											?>
										</span>
									</td>



                                        <!-- Fee -->

                                        <td>

                                            <?php

                                            if (
                                                isset($row['fee']) &&
                                                $row['fee'] != ''
                                            )
                                            {

                                                echo '₹'.number_format(
                                                    $row['fee'],
                                                    2
                                                );

                                            }
                                            else
                                            {

                                                echo '-';

                                            }

                                            ?>

                                        </td>



                                        <!-- Setup Fee -->

                                        <td>

                                            <?php

                                            if (
                                                isset($row['setup_fee']) &&
                                                $row['setup_fee'] > 0
                                            )
                                            {

                                                echo '₹'.number_format(
                                                    $row['setup_fee'],
                                                    2
                                                );

                                            }
                                            else
                                            {

                                                echo '-';

                                            }

                                            ?>

                                        </td>



                                        <!-- Price Text -->

                                        <td>

                                            <?php

                                            if (
                                                !empty(
                                                    $row['price_text']
                                                )
                                            )
                                            {

                                                echo nl2br(
                                                    htmlspecialchars(
                                                        $row['price_text']
                                                    )
                                                );

                                            }
                                            else
                                            {

                                                echo '-';

                                            }

                                            ?>

                                        </td>



                                        <!-- Badge -->

                                        <td>

                                            <?php

                                            if (
                                                !empty(
                                                    $row['badge_text']
                                                )
                                            )
                                            {

                                                echo '
                                                    <span
                                                        class="label label-success"
                                                    >
                                                        '.htmlspecialchars(
                                                            $row['badge_text']
                                                        ).'
                                                    </span>
                                                ';

                                            }
                                            else
                                            {

                                                echo '-';

                                            }

                                            ?>

                                        </td>



                                        <!-- Timeline -->

                                        <td>

                                            <?php

                                            echo !empty($row['timeline'])
                                                ? htmlspecialchars(
                                                    $row['timeline']
                                                )
                                                : '-';

                                            ?>

                                        </td>



                                        <!-- Type -->

                                        <td>

                                            <?php

                                            echo !empty($row['service_type'])
                                                ? htmlspecialchars(
                                                    $row['service_type']
                                                )
                                                : '-';

                                            ?>

                                        </td>



                                        <!-- Display Style -->

                                        <td>

                                            <?php

                                            if (
                                                $row['display_style']
                                                == 'package_card'
                                            )
                                            {

                                                echo '
                                                    <span
                                                        class="label label-info"
                                                    >
                                                        Package Card
                                                    </span>
                                                ';

                                            }
                                            else
                                            {

                                                echo '
                                                    <span
                                                        class="label label-default"
                                                    >
                                                        Normal
                                                    </span>
                                                ';

                                            }

                                            ?>

                                        </td>



                                        <!-- Status -->

                                        <td>

                                            <?php

                                            if ($row['status'] == 'Active')
                                            {

                                                echo '
                                                    <span
                                                        class="label label-success"
                                                    >
                                                        Active
                                                    </span>
                                                ';

                                            }
                                            else
                                            {

                                                echo '
                                                    <span
                                                        class="label label-danger"
                                                    >
                                                        Inactive
                                                    </span>
                                                ';

                                            }

                                            ?>

                                        </td>



                                        <!-- Actions -->

                                        <td class="text-center">


                                            <span
                                                onclick="displaySubMenu1('<?php echo $row['id']; ?>')"
                                                class="tbl_actn_btn"
                                            >

                                                <i class="fa fa-ellipsis-v"></i>

                                            </span>


                                            <ul
                                                class="list-unstyled tbl_actn_btn_menu"
                                                id="tbl_actn_btn_menu<?php echo $row['id']; ?>"
                                            >


                                                <li>

                                                    <a
                                                        href="edit_quotation_service_master.php?id=<?php echo $row['id']; ?>"
                                                    >

                                                        <i class="fa fa-pencil"></i>

                                                        Edit

                                                    </a>

                                                </li>


                                                <li>

                                                    <a
                                                        onclick="return confirm('Are you sure you want to delete this service?');"
                                                        href="quotation_service_master.php?del=<?php echo $row['id']; ?>"
                                                    >

                                                        <i class="fa fa-trash"></i>

                                                        Delete

                                                    </a>

                                                </li>


                                            </ul>


                                        </td>


                                    </tr>


                                <?php

                                    $i++;

                                }

                                ?>


                                </tbody>


                            </table>


                        </div>


                    </div>


                </div>


            </div>


        </div>


    </div>


</section>


</div>


<?php include_once("footer.php"); ?>


<script type="text/javascript">


function displaySubMenu()
{

    var x =
        document.getElementById(
            "actn_btn_menu"
        );


    if (x.style.display === "block")
    {

        $("#actn_btn_menu")
            .slideUp("slow");

    }
    else
    {

        $("#actn_btn_menu")
            .slideDown("slow");

    }

}



function displaySubMenu1(ids)
{

    var x =
        document.getElementById(
            "tbl_actn_btn_menu" + ids
        );


    if (x.style.display === "block")
    {

        $("#tbl_actn_btn_menu" + ids)
            .slideUp("slow");

    }
    else
    {

        $(".tbl_actn_btn_menu")
            .slideUp("slow");


        $("#tbl_actn_btn_menu" + ids)
            .slideDown("slow");

    }

}


</script>


<?php
}
?>