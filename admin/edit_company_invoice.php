<?php

include_once('chklogin.php');

if ($val == 1) {

    $id = isset($_GET['id'])
        ? (int)$_GET['id']
        : 0;

    $p = isset($_GET['p']) && (int)$_GET['p'] > 0
        ? (int)$_GET['p']
        : 1;


    /*
    |----------------------------------------------------------
    | Update Invoice Company
    |----------------------------------------------------------
    */

    if (isset($_POST['company_update'])) {

        $id = (int)$_POST['id'];

        $company_id = (int)$_SESSION['company_id'];

        $company_name = mysqli_real_escape_string(
            $conn,
            trim($_POST['company_name'])
        );

        $short_company_name = mysqli_real_escape_string(
            $conn,
            trim($_POST['short_company_name'])
        );

        $registered_office = mysqli_real_escape_string(
            $conn,
            trim($_POST['registered_office'])
        );

		  $bank_details = mysqli_real_escape_string(
            $conn,
            trim($_POST['bank_details'])
        );



        $gstin = mysqli_real_escape_string(
            $conn,
            trim($_POST['gstin'])
        );

        $state_code = mysqli_real_escape_string(
            $conn,
            trim($_POST['state_code'])
        );
		$status = isset($_POST['status'])
		? (int)$_POST['status']
		: 1;

        $updated_by = isset($_SESSION['user_sno'])
            ? (int)$_SESSION['user_sno']
            : 0;


        /*
        |----------------------------------------------------------
        | Get Existing Logo
        |----------------------------------------------------------
        */

        $old_logo = '';
        $old_payment_qr = '';

        $qryOldLogo = "
            SELECT logo, payment_qr
            FROM company_invoice_master
            WHERE id = '".$id."'
            AND company_id = '".$company_id."'
            LIMIT 1
        ";

        $rsOldLogo = mysqli_query($conn, $qryOldLogo)
            or die(mysqli_error($conn));

        if (mysqli_num_rows($rsOldLogo) > 0) {

            $rowOldLogo = mysqli_fetch_assoc($rsOldLogo);

            $old_logo = !empty($rowOldLogo['logo'])
                ? $rowOldLogo['logo']
                : '';
            $old_payment_qr = !empty($rowOldLogo['payment_qr'])
                ? $rowOldLogo['payment_qr']
                : '';
        } else {
            echo '<div class="alert alert-danger">Invoice company details not found.</div>';
            exit;
        }


        /*
        |----------------------------------------------------------
        | Default Logo
        |
        | New logo upload nahi hua to old logo same rahega
        |----------------------------------------------------------
        */

        $logo_name = $old_logo;


        /*
        |----------------------------------------------------------
        | Upload New Company Logo
        |----------------------------------------------------------
        */

        if (
            isset($_FILES['company_logo']) &&
            $_FILES['company_logo']['error'] == 0 &&
            !empty($_FILES['company_logo']['name'])
        ) {

            $upload_dir = $_SERVER['DOCUMENT_ROOT']
                . '/storage/sub_company_logo/';


            /*
            | Create folder if not exists
            */

            if (!is_dir($upload_dir)) {

                mkdir(
                    $upload_dir,
                    0775,
                    true
                );
            }


            /*
            | Check Folder Writable
            */

            if (!is_writable($upload_dir)) {

                die(
                    "Logo upload folder is not writable: "
                    . $upload_dir
                );
            }


            $original_name = $_FILES['company_logo']['name'];

            $tmp_name = $_FILES['company_logo']['tmp_name'];


            /*
            | Get Extension
            */

            $extension = strtolower(
                pathinfo(
                    $original_name,
                    PATHINFO_EXTENSION
                )
            );


            /*
            | Allowed Extensions
            */

            $allowed_extensions = array(
                'jpg',
                'jpeg',
                'png',
                'webp'
            );


            if (!in_array(
                $extension,
                $allowed_extensions
            )) {

                echo "
                <script>
                    alert('Invalid Logo File Type. Allowed: JPG, JPEG, PNG, WEBP');
                    history.back();
                </script>
                ";

                exit;
            }


            /*
            | Generate Unique Filename
            */

            $new_logo_name =
                'company_logo_' .
                $company_id . '_' .
                time() . '.' .
                $extension;


            $upload_path =
                $upload_dir .
                $new_logo_name;


            /*
            | Move Uploaded Logo
            */

            if (
                !move_uploaded_file(
                    $tmp_name,
                    $upload_path
                )
            ) {

                echo "
                <script>
                    alert('Logo Upload Failed');
                    history.back();
                </script>
                ";

                exit;
            }


            /*
            | New upload successful
            */

            $logo_name = $new_logo_name;



        }


        /* Optional Payment QR Upload */
        $payment_qr_name = $old_payment_qr;
        $payment_qr_upload_path = '';

        if (isset($_FILES['payment_qr']) &&
            $_FILES['payment_qr']['error'] != UPLOAD_ERR_NO_FILE) {

            $qr_error = '';
            $qr_file = $_FILES['payment_qr'];
            $qr_extension = strtolower(pathinfo($qr_file['name'], PATHINFO_EXTENSION));
            $qr_allowed_types = array(
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'webp' => 'image/webp'
            );

            if ($qr_file['error'] != UPLOAD_ERR_OK) {
                $qr_error = 'Payment QR upload failed. Please select the image again.';
            } elseif ($qr_file['size'] > 5 * 1024 * 1024) {
                $qr_error = 'Payment QR image must be 5 MB or smaller.';
            } elseif (!isset($qr_allowed_types[$qr_extension])) {
                $qr_error = 'Payment QR must be a JPG, JPEG, PNG or WEBP image.';
            } else {
                $qr_image_info = @getimagesize($qr_file['tmp_name']);
                if ($qr_image_info === false ||
                    !isset($qr_image_info['mime']) ||
                    $qr_image_info['mime'] != $qr_allowed_types[$qr_extension]) {
                    $qr_error = 'Please upload a valid Payment QR image.';
                }
            }

            if ($qr_error == '') {
                $qr_upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/storage/sub_company_payment_qr/';
                if (!is_dir($qr_upload_dir) &&
                    !mkdir($qr_upload_dir, 0755, true) && !is_dir($qr_upload_dir)) {
                    $qr_error = 'Unable to create the Payment QR upload folder.';
                } elseif (!is_writable($qr_upload_dir)) {
                    $qr_error = 'Payment QR upload folder is not writable.';
                } else {
                    $payment_qr_name = 'payment_qr_' . $company_id . '_' .
                        str_replace('.', '', uniqid('', true)) . '.' . $qr_extension;
                    $payment_qr_upload_path = $qr_upload_dir . $payment_qr_name;
                    if (!move_uploaded_file($qr_file['tmp_name'], $payment_qr_upload_path)) {
                        $qr_error = 'Unable to save the Payment QR image. Please try again.';
                    }
                }
            }

            if ($qr_error != '') {
                if ($logo_name != $old_logo && isset($upload_path) && is_file($upload_path)) {
                    @unlink($upload_path);
                }
                echo '<script>alert(' . json_encode($qr_error) .
                    '); window.location.href="company_invoice.php?p=1";</script>';
                exit;
            }
        }

        $payment_qr_name_db = mysqli_real_escape_string($conn, $payment_qr_name);


        /*
        |----------------------------------------------------------
        | Escape Logo Filename For Database
        |----------------------------------------------------------
        */

        $logo_name_db = mysqli_real_escape_string(
            $conn,
            $logo_name
        );


        /*
        |----------------------------------------------------------
        | Update Record
        |----------------------------------------------------------
        */

				$qryUpdate = "
			UPDATE company_invoice_master
			SET
				company_name = '".$company_name."',
				short_company = '".$short_company_name."',
				registered_office = '".$registered_office."',
				bank_details = '".$bank_details."',
				gst_percent = '".$_POST['gst_percent']."',
				gstin = '".$gstin."',
				state_code = '".$state_code."',
				status = '".$status."',
				logo = '".$logo_name_db."',
                payment_qr = '".$payment_qr_name_db."',
				updated_by = '".$updated_by."',
				updated_at = NOW()
			WHERE id = '".$id."'
			AND company_id = '".$company_id."'
			LIMIT 1
		";

        if (!mysqli_query($conn, $qryUpdate)) {
            if ($payment_qr_upload_path != '' && is_file($payment_qr_upload_path)) {
                @unlink($payment_qr_upload_path);
            }
            if ($logo_name != $old_logo && isset($upload_path) && is_file($upload_path)) {
                @unlink($upload_path);
            }
            die(mysqli_error($conn));
        }

        // Remove replaced images only after the record has been saved.
        if ($payment_qr_name != $old_payment_qr && $old_payment_qr != '') {
            $old_qr_path = $_SERVER['DOCUMENT_ROOT'] .
                '/storage/sub_company_payment_qr/' . basename($old_payment_qr);
            if (is_file($old_qr_path)) {
                @unlink($old_qr_path);
            }
        }
        if ($logo_name != $old_logo && $old_logo != '') {
            $old_logo_path = $_SERVER['DOCUMENT_ROOT'] .
                '/storage/sub_company_logo/' . basename($old_logo);
            if (is_file($old_logo_path)) {
                @unlink($old_logo_path);
            }
        }


        visited(
            $_SERVER['REMOTE_ADDR'],
            'Updated: Admin/Invoice Company Master',
            $_SERVER['REQUEST_URI'],
            isset($_SERVER['HTTP_REFERER'])
                ? $_SERVER['HTTP_REFERER']
                : ''
        );


        echo "
        <script>
            alert('Invoice Company Details Updated Successfully');
            window.parent.location.href='company_invoice.php?p=".$p."';
        </script>
        ";

        exit;
    }


    /*
    |----------------------------------------------------------
    | Get Existing Record
    |----------------------------------------------------------
    */

    $company_id = (int)$_SESSION['company_id'];

    $qryEdit = "
        SELECT *
        FROM company_invoice_master
        WHERE id = '".$id."'
        AND company_id = '".$company_id."'
		LIMIT 1
    ";

    $rsEdit = mysqli_query($conn, $qryEdit)
        or die(mysqli_error($conn));

    if (mysqli_num_rows($rsEdit) == 0) {

        echo "
        <div class='alert alert-danger'>
            Invoice company details not found.
        </div>
        ";

        exit;
    }

    $rowEdit = mysqli_fetch_assoc($rsEdit);

?>

<div class="modal-header buk-bg">

    <button
        type="button"
        class="close"
        data-dismiss="modal"
        aria-label="Close"
    >
        <span aria-hidden="true">&times;</span>
    </button>

    <h4
        class="modal-title"
        style="padding-top:25px;"
    >
        Edit Invoice Company Details
    </h4>

</div>


<div class="modal-body mart15 text-left">

    <form
        class="form-horizontal"
        method="post"
        action="edit_company_invoice.php?id=<?php echo $id; ?>&p=<?php echo $p; ?>"
        enctype="multipart/form-data"
    >

        <input
            type="hidden"
            name="id"
            value="<?php echo $rowEdit['id']; ?>"
        >


        <div class="form-body padlr20">


            <!-- Company Name -->

            <div class="form-group row">

                <div class="col-md-12">

                    <label>Sub Company Name</label>

                    <input
                        type="text"
                        class="form-control"
                        name="company_name"
                        value="<?php echo htmlspecialchars(
                            $rowEdit['company_name'],
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>"
                        required
                    >

                </div>

            </div>


            <!-- Short Company Name -->

            <div class="form-group row">

                <div class="col-md-12">

                    <label>Short Sub Company Name</label>

                    <input
                        type="text"
                        class="form-control"
                        name="short_company_name"
                        value="<?php echo htmlspecialchars(
                            $rowEdit['short_company'],
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>"
                        required
                    >

                </div>

            </div>


            <!-- Registered Office -->

            <div class="form-group row">

                <div class="col-md-12">

                    <label>Registered Office</label>

                    <textarea
                        class="form-control"
                        name="registered_office"
                        rows="3"
                        required
                    ><?php echo htmlspecialchars(
                        $rowEdit['registered_office'],
                        ENT_QUOTES,
                        'UTF-8'
                    ); ?></textarea>

                </div>

            </div>


			 <div class="form-group row">

                <div class="col-md-12">

                    <label>Bank Details</label>

                    <textarea
                        class="form-control"
                        name="bank_details"
                        rows="3"
                        placeholder="Enter Bank Details"
                        required
                    ><?php echo htmlspecialchars(
                        $rowEdit['bank_details'],
                        ENT_QUOTES,
                        'UTF-8'
                    ); ?></textarea>

                </div>

            </div>


            <div class="form-group row">

                <!-- GSTIN -->

                <div class="col-md-6">

                    <label>GSTIN</label>

                    <input
                        type="text"
                        class="form-control"
                        name="gstin"
                        maxlength="20"
                        value="<?php echo htmlspecialchars(
                            $rowEdit['gstin'],
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>"
                    >

                </div>
				
				 <div class="col-md-6">

                    <label>GST(%)</label>

                    <input
                        type="number"
                        class="form-control"
                        name="gst_percent"
                        placeholder="Enter GST %"
                        step = "1" value="<?php echo htmlspecialchars(
                            $rowEdit['gst_percent'],
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>">

                </div>


                <!-- State Code -->

                <div class="col-md-6">

                    <label>State Code</label>

                    <input
                        type="text"
                        class="form-control"
                        name="state_code"
                        maxlength="10"
                        value="<?php echo htmlspecialchars(
                            $rowEdit['state_code'],
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>"
                    >

                </div>

            </div>


            <!-- Company Logo -->

            <div class="form-group row">

                <div class="col-md-6">

                    <label>Company Logo</label>


                    <?php
                    /*
                    |--------------------------------------------------
                    | Existing Logo Preview
                    |--------------------------------------------------
                    */

                    if (!empty($rowEdit['logo'])) {
                    ?>

                        <div style="margin-bottom:10px;">

                            <img
                                src="/storage/sub_company_logo/<?php
                                    echo htmlspecialchars(
                                        $rowEdit['logo'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    );
                                ?>"
                                alt="Company Logo"
                                style="
                                    width:180px;
                                    height:auto;
                                    max-height:90px;
                                    object-fit:contain;
                                    border:1px solid #ddd;
                                    padding:5px;
                                "
                            >

                        </div>

                    <?php
                    }
                    ?>


                    <input
                        type="file"
                        class="form-control"
                        name="company_logo"
                        id="company_logo"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <small class="text-muted">
                        Allowed: JPG, JPEG, PNG, WEBP.
                        Leave blank to keep existing logo.
                    </small>

                </div>
					<div class="col-md-6">

					<label>Status</label>

					<select
						name="status"
						class="form-control"
						required
					>
						<option
							value="1"
							<?php echo ((int)$rowEdit['status'] === 1) ? 'selected' : ''; ?>
						>
							Active
						</option>

						<option
							value="0"
							<?php echo ((int)$rowEdit['status'] === 0) ? 'selected' : ''; ?>
						>
							Inactive
						</option>
					</select>

				</div>

            </div>






            <div class="form-group row">
                <div class="col-md-12">
                    <label for="payment_qr">Payment QR</label>
                    <?php if (!empty($rowEdit['payment_qr'])) {
                        $qr_preview_url = '/storage/sub_company_payment_qr/' .
                            rawurlencode(basename($rowEdit['payment_qr']));
                        $qr_preview_html = htmlspecialchars($qr_preview_url, ENT_QUOTES, 'UTF-8');
                    ?>
                        <div style="margin-bottom:10px;">
                            <a href="<?php echo $qr_preview_html; ?>" target="_blank"
                               rel="noopener noreferrer" title="View Payment QR">
                                <img src="<?php echo $qr_preview_html; ?>" alt="Payment QR"
                                     style="max-width:150px; max-height:150px; width:auto; height:auto; border:1px solid #ddd; padding:5px;">
                            </a>
                        </div>
                    <?php } else { ?>
                        <div class="text-muted" style="margin-bottom:10px;">No Payment QR uploaded.</div>
                    <?php } ?>
                    <input type="file" class="form-control" name="payment_qr"
                           id="payment_qr" accept=".jpg,.jpeg,.png,.webp">
                    <small class="text-muted">
                        Allowed: JPG, JPEG, PNG, WEBP. Maximum size: 5 MB.
                        Leave blank to keep the existing Payment QR.
                    </small>
                </div>
            </div>

            <div class="footer float-right">

                <button
                    type="button"
                    class="btn btn-default"
                    data-dismiss="modal"
                >
                    Cancel
                </button>

                <input
                    type="submit"
                    name="company_update"
                    class="btn btn-primary"
                    value="Update"
                >

            </div>


            <div style="clear:both;"></div>

        </div>

    </form>

</div>

<?php

} // end login check

?>
