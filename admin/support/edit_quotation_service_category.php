<!DOCTYPE html>
<?php

include_once('chklogin.php');

if ($val==1)
{
    visited(
        $_SERVER['REMOTE_ADDR'],
        'Visited:Support Manager/Edit Quotation Service Category',
        $_SERVER['REQUEST_URI'],
        $_SERVER['HTTP_REFERER']
    );


    if (isset($_POST['submit']))
    {
        $id = mysqli_real_escape_string(
            $conn,
            $_POST['id']
        );

        $category_name = mysqli_real_escape_string(
            $conn,
            $_POST['category_name']
        );

        $sort_order = (int)$_POST['sort_order'];
        $service = (int)$_POST['service'];

        $status = mysqli_real_escape_string(
            $conn,
            $_POST['status']
        );


        // Duplicate category check
        $qrycheck = "
            SELECT id
            FROM quotation_service_category
            WHERE category_name = '".$category_name."'
            AND company_id = '".$_SESSION['company_id']."'
            AND id != '".$id."'
            LIMIT 1
        ";

        $rscheck = mysqli_query($conn, $qrycheck)
            or die(mysqli_error($conn));


        if (mysqli_num_rows($rscheck) > 0)
        {
            print '<script>
                alert("Sub Service already exists");
            </script>';
        }
        else
        {
            $qryupdate = "
                UPDATE quotation_service_category
                SET
                    category_name = '".$category_name."',
                    service = '".$service."',
                    sort_order = '".$sort_order."',
                    status = '".$status."',
                    updated_at = NOW()
                WHERE id = '".$id."'
                AND company_id = '".$_SESSION['company_id']."'
            ";

            mysqli_query($conn, $qryupdate)
                or die(mysqli_error($conn));

            print '<script>
                alert("Sub Service updated successfully");
                window.location.href="quotation_service_category.php?p=1";
            </script>';
        }
    }


    $id = isset($_GET['id'])
        ? mysqli_real_escape_string($conn, $_GET['id'])
        : 0;

    $qrycat = "
        SELECT *
        FROM quotation_service_category
        WHERE id = '".$id."'
        AND company_id = '".$_SESSION['company_id']."'
        LIMIT 1
    ";

    $rscat = mysqli_query($conn, $qrycat)
        or die(mysqli_error($conn));

    $rowcat1 = mysqli_fetch_assoc($rscat);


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
                            Update Quotation Sub Service

                        </div>

                    </div>

                    <div class="box-body">

                        <form
                            method="post"
                            action=""
                        >

                            <input
                                type="hidden"
                                name="id"
                                value="<?=$rowcat1['id'];?>"
                            >


                            <div class="row">
								
								
								<div class="col-md-6">
									<label> Service </label>
									<select name="service" class="form-control select2" required>
										<option value="">-- Select Service --</option>
										<?php
											$qryservice = "select sno, service from services where company_id='".$_SESSION['company_id']."' order by service ASC";
											$rsservice = mysqli_query($conn, $qryservice) or die(mysqli_error($conn));
											while ($rowservice = mysqli_fetch_array($rsservice))
											{
												$ss = $rowcat1['service']== $rowservice['sno'] ?'selected' : '';
												?>
												<option <?= $ss ?> value="<?=$rowservice['sno'];?>"><?=$rowservice['service'];?></option>
												<?php
											}
										?>
									</select>
								</div>

                                <div class="col-md-6">

                                    <label>
                                        Sub Service Name
                                    </label>

                                    <input
                                        type="text"
                                        name="category_name"
                                        class="form-control"
                                        value="<?=htmlspecialchars($rowcat1['category_name']);?>"
                                        required
                                    >

                                </div>


                                <div class="col-md-3">

                                    <label>
                                        Sort Order
                                    </label>

                                    <input
                                        type="number"
                                        name="sort_order"
                                        class="form-control"
                                        value="<?=$rowcat1['sort_order'];?>"
                                    >

                                </div>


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
                                            <?=$rowcat1['status']=='Active'?'selected':'';?>
                                        >
                                            Active
                                        </option>

                                        <option
                                            value="Inactive"
                                            <?=$rowcat1['status']=='Inactive'?'selected':'';?>
                                        >
                                            Inactive
                                        </option>

                                    </select>

                                </div>

                            </div>


                            <div
                                class="form-actions right"
                                style="text-align:right; margin-top:20px;"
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