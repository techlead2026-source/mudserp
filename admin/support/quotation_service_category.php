<!DOCTYPE html>
<?php
include_once('chklogin.php');

if ($val==1)
{
    visited(
        $_SERVER['REMOTE_ADDR'],
        'Visited:Support Manager/List Quotation Service Categories',
        $_SERVER['REQUEST_URI'],
        $_SERVER['HTTP_REFERER']
    );

    // Delete
    if (!empty($_GET['del'])) {

        $id = mysqli_real_escape_string($conn, $_GET['del']);

        // Check if category is being used
        $qrycheck = "
            SELECT id
            FROM quotation_service_master
            WHERE category_id = '".$id."'
            AND company_id = '".$_SESSION['company_id']."'
            LIMIT 1
        ";

        $rscheck = mysqli_query($conn, $qrycheck) or die(mysqli_error($conn));

        if (mysqli_num_rows($rscheck) > 0) {

            print '<script>
                alert("Category cannot be deleted because services are mapped with it.");
                window.location.href="quotation_service_category.php?p=1";
            </script>';

        } else {

            $sqldel = "
                DELETE FROM quotation_service_category
                WHERE id = '".$id."'
                AND company_id = '".$_SESSION['company_id']."'
            ";

            mysqli_query($conn, $sqldel) or die(mysqli_error($conn));

            print '<script>
                alert("Category deleted successfully");
                window.location.href="quotation_service_category.php?p=1";
            </script>';
        }
    }

    $menu_active = "quotation_service_category";

    include_once("head.php");
    include_once("header.php");
    include_once("sidebar1.php");

    // Search
    if (isset($_GET['search'])) {

        $keyword = mysqli_real_escape_string(
            $conn,
            isset($_GET['keyword']) ? $_GET['keyword'] : ''
        );

        $agg = "
            WHERE category_name LIKE '%".$keyword."%'
            AND company_id = '".$_SESSION['company_id']."'
        ";

    } else {

        $agg = "
            WHERE company_id = '".$_SESSION['company_id']."'
        ";
    }
?>

<section class="content-header col-md-12">

    <div class="row">

        <?php

        $r_page = !empty($_GET['r_page'])
            ? (int)$_GET['r_page']
            : 15;

        $qrycount = "
            SELECT *
            FROM quotation_service_category
            ".$agg."
        ";

        $result1 = mysqli_query($conn, $qrycount) or die(mysqli_error($conn));

        $a = mysqli_num_rows($result1);

        $max = ceil($a / $r_page);

        if ($max < 1) {
            $max = 1;
        }

        $p = isset($_GET['p'])
            ? (int)$_GET['p']
            : 1;

        if ($p < 1) {
            $p = 1;
        }

        if ($p > $max) {
            $p = $max;
        }

        $s = ($p - 1) * $r_page;

        $start = $a > 0 ? $s + 1 : 0;
        $end = min($s + $r_page, $a);

        ?>

        <div class="col-md-12 pagination_new">

            <div class="col-md-5">

                <div class="col-md-3">

                    <a href="quotation_service_category.php?p=1&r_page=<?=$r_page;?>">
                        <i class="fa fa-fast-backward"></i>
                    </a>

                    &nbsp;&nbsp;&nbsp;&nbsp;

                    <?php if ($p > 1) { ?>

                        <a href="quotation_service_category.php?p=<?=$p-1;?>&r_page=<?=$r_page;?>">
                            <i class="fa fa-step-backward"></i>
                        </a>

                    <?php } ?>

                </div>

                <div class="col-md-6 text-center">

                    Page <?=$p;?> of <?=$max;?>
                    (Total Categories: <?=$a;?>)

                </div>

                <div class="col-md-3 text-right">

                    <?php if ($p < $max) { ?>

                        <a href="quotation_service_category.php?p=<?=$p+1;?>&r_page=<?=$r_page;?>">
                            <i class="fa fa-step-forward"></i>
                        </a>

                    <?php } ?>

                    &nbsp;&nbsp;&nbsp;&nbsp;

                    <a href="quotation_service_category.php?p=<?=$max;?>&r_page=<?=$r_page;?>">
                        <i class="fa fa-fast-forward"></i>
                    </a>

                </div>

            </div>

            <div class="col-md-7 text-right">

                <button
                    onclick="displaySubMenu()"
                    class="btn btn-primary btn-sm pull-right actn_btn"
                >
                    <i class="fa fa-plus"></i> Action
                </button>

                <ul
                    class="list-unstyled actn_btn_menu"
                    id="actn_btn_menu"
                >
                    <li class="cus-btn">
                        <a href="add_quotation_service_category.php">
                            <i class="fa fa-plus"></i>
                            Add Sub Service
                        </a>
                    </li>
                </ul>

            </div>

        </div>


        <div class="col-md-12">

            <section class="search">

                <form
                    method="get"
                    action="quotation_service_category.php"
                    id="search-box"
                >

                    <input
                        type="hidden"
                        name="p"
                        value="1"
                    >

                    <div class="col-md-3 no-padding-left">

                        <div class="form-group">

                            <input
                                type="text"
                                name="keyword"
                                class="form-control"
                                placeholder="Sub Service Name"
                                value="<?=isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '';?>"
                            >

                        </div>

                    </div>

                    <div class="col-md-2 no-padding-left">

                        <select
                            class="form-control select2"
                            name="r_page"
                        >

                            <option value="15" <?=$r_page==15?'selected':'';?>>
                                15 Records Per Page
                            </option>

                            <option value="30" <?=$r_page==30?'selected':'';?>>
                                30 Records Per Page
                            </option>

                            <option value="50" <?=$r_page==50?'selected':'';?>>
                                50 Records Per Page
                            </option>

                        </select>

                    </div>

                    <div class="col-md-2 no-padding-left">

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


<section class="cus-list">

    <div class="container-fluid">

        <div class="row">

            <div class="col-md-12">

                <div class="box box-primary">

                    <div class="box-header">

                        <div class="caption pull-left">

                            <h4 class="box-title">
                                Manage Quotation Sub Services
                            </h4>

                        </div>

                    </div>

                    <div class="box-body">

                        <div class="table-scrollable">

                            <table class="table table-hover table-bordered">

                                <thead>

                                    <tr>

                                        <th width="5%">#</th>

                                        <th>Service Name</th>
										
                                        <th>Sub Service Name</th>

                                        <th width="10%">Sort Order</th>

                                        <th width="10%">Status</th>

                                        <th width="8%">Action</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    <?php

                                    $qrylist = "
                                        SELECT *
                                        FROM quotation_service_category
                                        ".$agg."
                                        ORDER BY
                                            sort_order ASC,
                                            id DESC
                                        LIMIT ".$s.",".$r_page."
                                    ";

                                    $rslist = mysqli_query($conn, $qrylist)
                                        or die(mysqli_error($conn));

                                    $i = $s + 1;

                                    while ($row = mysqli_fetch_assoc($rslist))
                                    {
                                    ?>

                                        <tr>

                                            <td><?=$i;?></td>

                                            <td>
											<?php 
											
												$qryservice = "
													SELECT service
													FROM services
													WHERE sno = '".$row['service']."'
													";
												$rsservice = mysqli_query($conn, $qryservice)
													or die(mysqli_error($conn));
												$rowservice = mysqli_fetch_assoc($rsservice);
											
											?>
                                                <?=htmlspecialchars($rowservice['service']);?>
                                            </td>
											
                                            <td>
                                                <?=htmlspecialchars($row['category_name']);?>
                                            </td>

                                            <td>
                                                <?=$row['sort_order'];?>
                                            </td>

                                            <td>
                                                <?=$row['status'];?>
                                            </td>

                                            <td class="text-center">

                                                <span
                                                    onclick="displaySubMenu1('<?=$row['id'];?>')"
                                                    class="tbl_actn_btn"
                                                >
                                                    <i class="fa fa-ellipsis-v"></i>
                                                </span>

                                                <ul
                                                    class="list-unstyled tbl_actn_btn_menu"
                                                    id="tbl_actn_btn_menu<?=$row['id'];?>"
                                                >

                                                    <li>

                                                        <a
                                                            href="edit_quotation_service_category.php?id=<?=$row['id'];?>"
                                                        >
                                                            <i class="fa fa-pencil"></i>
                                                            Edit
                                                        </a>

                                                    </li>

                                                    <li>

                                                        <a
                                                            onclick="return confirm('Are you sure you want to delete this category?');"
                                                            href="quotation_service_category.php?del=<?=$row['id'];?>"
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

function displaySubMenu(){

    var x = document.getElementById("actn_btn_menu");

    if (x.style.display === "block") {

        $("#actn_btn_menu").slideUp("slow");

    } else {

        $("#actn_btn_menu").slideDown("slow");

    }
}

function displaySubMenu1(ids){

    var x = document.getElementById(
        "tbl_actn_btn_menu" + ids
    );

    if (x.style.display === "block") {

        $("#tbl_actn_btn_menu" + ids).slideUp("slow");

    } else {

        $(".tbl_actn_btn_menu").slideUp("slow");

        $("#tbl_actn_btn_menu" + ids).slideDown("slow");

    }
}

</script>

<?php
}
?>