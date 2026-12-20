<!DOCTYPE html>
<?php

include_once('chklogin.php');

if ($val==1)
{
    visited(
        $_SERVER['REMOTE_ADDR'],
        'Visited:Support Manager/Add Quotation Service Category',
        $_SERVER['REQUEST_URI'],
        $_SERVER['HTTP_REFERER']
    );


    if (isset($_POST['submit']))
    {
        if (!empty($_POST['category_name']))
        {
            $category_name = mysqli_real_escape_string(
                $conn,
                $_POST['category_name']
            );

            $sort_order = isset($_POST['sort_order'])
                ? (int)$_POST['sort_order']
                : 0;
			
			$service = isset($_POST['service'])
                ? (int)$_POST['service']
                : '';

            $status = mysqli_real_escape_string(
                $conn,
                $_POST['status']
            );


            // Duplicate check
            $qrycheck = "
                SELECT id
                FROM quotation_service_category
                WHERE category_name = '".$category_name."'
                AND company_id = '".$_SESSION['company_id']."'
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
                $qryinsert = "
                    INSERT INTO quotation_service_category
                    (
                        category_name,
                        service,
                        sort_order,
                        status,
                        company_id,
                        created_at
                    )
                    VALUES
                    (
                        '".$category_name."',
                        '".$service."',
                        '".$sort_order."',
                        '".$status."',
                        '".$_SESSION['company_id']."',
                        NOW()
                    )
                ";

                mysqli_query($conn, $qryinsert)
                    or die(mysqli_error($conn));

                print '<script>
                    alert("Sub Service saved successfully");
                    window.location.href="quotation_service_category.php?p=1";
                </script>';
            }
        }
        else
        {
            print '<script>
                alert("Please enter Sub Service Name");
            </script>';
        }
    }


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
                            Add Quotation Sub Service

                        </div>

                    </div>

                    <div class="box-body">

                        <form
                            method="post"
                            action=""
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
												?>
												<option value="<?=$rowservice['sno'];?>"><?=$rowservice['service'];?></option>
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
                                        placeholder="BUSINESS / TRADE REGISTRATIONS"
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
                                        value="0"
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

                                        <option value="Active">
                                            Active
                                        </option>

                                        <option value="Inactive">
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