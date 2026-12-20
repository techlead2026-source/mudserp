<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {
	
	  // ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);

  visited($_SERVER['REMOTE_ADDR'], 'Visited:Admin/Manage Task Category Page ', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);


  

if (isset($_GET['search'])) {

    $aaa = "";

    if (!empty($_GET['keywords'])) {

        $search_keyword = mysqli_real_escape_string(
            $conn,
            trim($_GET['keywords'])
        );

        $search_flexible = str_replace(' ', '%', $search_keyword);

        $aaa .= " AND (
            company_name LIKE '%".$search_flexible."%'
            OR registered_office LIKE '%".$search_flexible."%'
            OR gstin LIKE '%".$search_flexible."%'
            OR state_code LIKE '%".$search_flexible."%'
        )";
    }
}



  //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
  //---------------------------------------------------------------// 
  /* ------------- */
  include_once("head.php");  /* ---------- */
  /* ------------- */
  include_once("header.php");  /* ---------- */
  /* ------------- */
  include_once("sidebar.php");  /* ---------- */
  //==============================================================// 

  
  ?>
  
  <style>
	
	@media screen and (max-width:700px){
		.content-header{
			margin-top:80px;
		}
		
	}
	

	
	</style>

<!----------------------- Start : Your page Content ----------------------->

<!-- Content Wrapper. Contains page content -->
<div style="min-height: 903px;" class="content-wrapper">
  
  <section class="content-header" >
  
    <h1>Invoice Company Master</h1>
	
    <ul class="nav navbar-nav navbar-right">
      <li class="cus-btn"><a id="open_srch" style=""><i class="fa fa-search"></i></a></li>
			
		<?PHP IF($_SESSION['ac_type'] !='free') { ?>
                <li class="bul-btn"><a data-toggle="modal" data-toggle="modal" data-target="#bulkmodal" href=""><i class="fa fa-plus"></i></a>
                    <!-- Download Modal -->
                    <div class="modal fade" id="bulkmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                        <div class="modal-dialog" role="document" style="">
                            <div class="modal-content">
                                <div class="modal-header buk-bg">
                                    <button type="button" class="close" style="padding-top: 25px" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    <h4 class="modal-title" id="myModalLabel" style="padding-top:25px">
										Add Invoice Company Details
									</h4>
                                </div>
						<?php

if (isset($_POST['company_add'])) {

    $company_id = (int)$_SESSION['company_id'];

    $company_name = mysqli_real_escape_string(
        $conn,
        trim($_POST['company_name'])
    );

    $short_company_name = mysqli_real_escape_string(
	
        $conn,
        trim($_POST['short_company_name'])
    );
	/*
|--------------------------------------------------------------------------
| Check Duplicate Short Company Name
|--------------------------------------------------------------------------
*/

$qryCheckShortCompany = "
    SELECT id
    FROM company_invoice_master
    WHERE company_id = '".$company_id."'
      AND LOWER(TRIM(short_company)) = LOWER(TRIM('".$short_company_name."'))
    LIMIT 1
";

$rsCheckShortCompany = mysqli_query(
    $conn,
    $qryCheckShortCompany
) or die(mysqli_error($conn));

if (mysqli_num_rows($rsCheckShortCompany) > 0) {

    echo "<script>
        alert('This Sub Company Name already exists.');
        history.back();
    </script>";

    exit;
}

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
	if ($status != 0 && $status != 1) {
    $status = 1;
}

    $created_by = isset($_SESSION['user_sno'])
        ? (int)$_SESSION['user_sno']
        : 0;


    /*
    |----------------------------------------------------------
    | Company Logo Upload
    |----------------------------------------------------------
    */

    $logo_name = '';

    if (
        isset($_FILES['company_logo']) &&
        $_FILES['company_logo']['error'] == 0 &&
        !empty($_FILES['company_logo']['name'])
    ) {

        $upload_dir = $_SERVER['DOCUMENT_ROOT']
            . '/storage/sub_company_logo/';

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }


        $original_name = $_FILES['company_logo']['name'];

        $tmp_name = $_FILES['company_logo']['tmp_name'];

        $extension = strtolower(
            pathinfo($original_name, PATHINFO_EXTENSION)
        );


        $allowed_extensions = array(
            'jpg',
            'jpeg',
            'png',
            'webp'
        );


        if (!in_array($extension, $allowed_extensions)) {

            echo "<script>
                alert('Invalid Logo File Type');
                window.location.href='company_invoice.php?p=1';
            </script>";

            exit;
        }


        /*
        | Generate Unique Logo Name
        */

        $logo_name =
            'company_logo_' .
            $company_id . '_' .
            time() . '.' .
            $extension;


        $upload_path = $upload_dir . $logo_name;


        /*
        | Upload File
        */
		

       if (!move_uploaded_file($tmp_name, $upload_path)) {

    $debug_message =
        "Logo Upload Failed\\n\\n" .
        "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "\\n" .
        "Upload Dir: " . $upload_dir . "\\n" .
        "Upload Path: " . $upload_path . "\\n" .
        "Folder Exists: " . (is_dir($upload_dir) ? 'YES' : 'NO') . "\\n" .
        "Folder Writable: " . (is_writable($upload_dir) ? 'YES' : 'NO') . "\\n" .
        "Temp File Exists: " . (file_exists($tmp_name) ? 'YES' : 'NO') . "\\n" .
        "Upload Error Code: " . $_FILES['company_logo']['error'];

    echo "<script>
        alert(" . json_encode($debug_message) . ");
        window.location.href='company_invoice.php?p=1';
    </script>";

    exit;
}
    }


    /* Optional Payment QR Upload */
    $payment_qr_name = '';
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
            if ($logo_name != '' && isset($upload_path) && is_file($upload_path)) {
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
    | Insert Company Invoice Master
    |----------------------------------------------------------
    */

    $logo_name_db = mysqli_real_escape_string(
        $conn,
        $logo_name
    );


    $qryInsert = "
    INSERT INTO company_invoice_master
    (
        company_id,
        company_name,
        short_company,
        registered_office,
		bank_details,
		gst_percent,
        gstin,
        state_code,
        status,
        logo,
        payment_qr,
        created_by,
        created_at
    )
    VALUES
    (
        '".$company_id."',
        '".$company_name."',
        '".$short_company_name."',
        '".$registered_office."',
		'".$bank_details."',
		'".$_POST['gst_percent']."',
        '".$gstin."',
        '".$state_code."',
        '".$status."',
        '".$logo_name_db."',
        '".$payment_qr_name_db."',
        '".$created_by."',
        NOW()
    )
";


    if (!mysqli_query($conn, $qryInsert)) {
        if ($payment_qr_upload_path != '' && is_file($payment_qr_upload_path)) {
            @unlink($payment_qr_upload_path);
        }
        if ($logo_name != '' && isset($upload_path) && is_file($upload_path)) {
            @unlink($upload_path);
        }
        die(mysqli_error($conn));
    }


    /*
    |----------------------------------------------------------
    | Activity Log
    |----------------------------------------------------------
    */

    visited(
        $_SERVER['REMOTE_ADDR'],
        'Added: Admin/Invoice Company Master',
        $_SERVER['REQUEST_URI'],
        isset($_SERVER['HTTP_REFERER'])
            ? $_SERVER['HTTP_REFERER']
            : ''
    );


    /*
    |----------------------------------------------------------
    | Success
    |----------------------------------------------------------
    */

    echo "<script>
        alert('Invoice Company Details Added Successfully');
        window.location.href='company_invoice.php?p=1';
    </script>";

    exit;
}

?>
								
                  <div class="modal-body mart15 text-left">

   <form
    class="form-horizontal"
    method="post"
    action="company_invoice.php?p=1"
    enctype="multipart/form-data"
>

        <div class="form-body padlr20">

            <div class="form-group row">

                <div class="col-md-12">

                    <label>Sub Company Name</label>

                    <input
                        type="text"
                        class="form-control"
                        name="company_name"
                        placeholder="Enter Company Name"
                        required
                    >

                </div>

            </div>
			  <div class="form-group row">

                <div class="col-md-12">

                    <label>Short Sub Company Name</label>

                    <input
                        type="text"
                        class="form-control"
                        name="short_company_name"
                        placeholder="Enter Short Company Name"
                        required
                    >

                </div>

            </div>


            <div class="form-group row">

                <div class="col-md-12">

                    <label>Registered Office / 	Billing Company</label>

                    <textarea
                        class="form-control"
                        name="registered_office"
                        rows="3"
                        placeholder="Enter Registered Office Address"
                        required
                    ></textarea>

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
                    ></textarea>

                </div>

            </div>


            <div class="form-group row">

                <div class="col-md-6">

                    <label>GSTIN</label>

                    <input
                        type="text"
                        class="form-control"
                        name="gstin"
                        placeholder="Enter GSTIN"
                        maxlength="20"
                    >

                </div>


					
					  <div class="col-md-6">

                    <label>GST(%)</label>

                    <input
                        type="number"
                        class="form-control"
                        name="gst_percent"
                        placeholder="Enter GST %"
                        step = "1">

                </div>



                <div class="col-md-6">

                    <label>State Code</label>

                    <input
                        type="text"
                        class="form-control"
                        name="state_code"
                        placeholder="Enter State Code"
                        maxlength="10"
                    >

                </div>

            </div>

			<div class="form-group row">

				<div class="col-md-6">

					<label>Company Logo</label>

					<input
						type="file"
						class="form-control"
						name="company_logo"
						id="company_logo"
						accept=".jpg,.jpeg,.png,.webp"
					>

					<small class="text-muted">
						Allowed: JPG, JPEG, PNG, WEBP
					</small>

				</div>
				<div class="col-md-6">

				<label>Status</label>

				<select
					name="status"
					class="form-control"
					required
				>
					<option value="1" selected>Active</option>
					<option value="0">Inactive</option>
				</select>

			</div>

			</div>
            <div class="form-group row">
                <div class="col-md-12">
                    <label for="payment_qr">Payment QR For Quotation</label>
                    <input type="file" class="form-control"
                           name="payment_qr" id="payment_qr"
                           accept=".jpg,.jpeg,.png,.webp">
                    <small class="text-muted">Allowed: JPG, JPEG, PNG, WEBP. Maximum size: 5 MB.</small>
                </div>
            </div>

            <div class="footer float-right">

                <input
                    class="btn btn-primary"
                    name="company_add"
                    type="submit"
                    value="Save"
                >

            </div>

        </div>

    </form>

</div>
                            </div>
                        </div>
                    </div>
                </li>
                <?php } ?>
				
        
		
    </ul>

    
  </section>
  <section class="tab-info">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12" id="hideshow">
          <form 
    class="form-horizontal" 
    method="post" 
    action="company_invoice.php?p=1"
    enctype="multipart/form-data"
>
		  
		   <div class="col-md-2 no-padd-rht">
              <div class="form-group">
               <input
    type="text"
    class="form-control"
    name="keywords"
    placeholder="Search Company / GSTIN / State Code"
>
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                <input type="submit" name="search" value="Search" class="btn blue">
				 <a href="<?php echo basename($_SERVER['PHP_SELF']); ?>"
				   class="btn btn-default">
					<i class="fa fa-refresh"></i> Reset
				</a>
              </div>
            </div>
          </form>
        </div>
        <div class="col-md-12 col-sm-12 col-xs-12">
          <div class="portlet box yellow">
            <div class="portlet-title">
              <div class="caption pull-left">
                <i class="fa fa-cubes"></i>
               Company Invoice Master
              </div>
            </div>
            <div class="portlet-body">
              <div class="table-scrollable">
                <table class="table table-hover">
                 <thead>
					<tr>
						<th>S.no</th>
						<th>Sub Company Name</th>
						<th>Short Name</th>
						<th>Registered Office / Billing Company</th>
						<th>GSTIN</th>
						<th>GST(%)</th>
						<th>State Code</th>
						<th>Logo</th>
                        <th>Payment QR</th>
						<th>Action</th>
					</tr>
				</thead>
                  <tbody>

                    <?php
					 $d=1;
                      $qrytrans = "
    SELECT *
    FROM company_invoice_master
    WHERE company_id = '".$_SESSION['company_id']."'
    $aaa
    ORDER BY id DESC
";

$result1 = mysqli_query($conn, $qrytrans);
                      $a = mysqli_num_rows($result1);
                      $max = ceil($a / 15);
                      if (isset($_GET['p'])) {
                        if ($_GET['p'] < 1) {
                          $p = 1;
                        } else {
                          $p = $_REQUEST['p'];
                        }
                      } else {
                        $p = 1;
                      }

                      if ($p >= $max) {
                        if ($p == 1) {
                          $q = $r = 1;
                        } else {
                          $q = $p - 1;
                          $r = $p;
                        }
                      } elseif ($p == "1") {
                        $q = $p;
                        $r = $p;
                      } else {
                        $q = $p - 1;
                        $r = $p;
                      }

                      $s = ($p - 1) * 15;
                      $t = ($r * 15);
					  
					 
                      $i = 1;
                      $o = 0;
                      while ($rowtrans = mysqli_fetch_array($result1)) {
                        $j = (($_REQUEST['p'] - 1) * 15) + $i;
						
						
                      
                      
$edit = "
    <a
        class='btn btn-default btn-xs edit-company-btn'
        data-toggle='modal'
        data-backdrop='static'
        data-keyboard='false'
        data-target='#viewmodal'
        href='edit_company_invoice.php?id=".$rowtrans['id']."&p=".$_REQUEST['p']."'
        title='Edit'
    >
        <i class='fa fa-pencil'></i>
    </a>
";

//$delete = "
  //  <a
    //    href='delete_company_invoice.php?del=".$rowtrans['id']."'
      //  onclick=\"return confirm('Are you sure you want to delete these company details?');\"
        //class='btn btn-default btn-xs'
        //title='Delete'
   // >
     //   <i class='fa fa-trash'></i>
   // </a>
//";


echo '<tr>';

echo "<td>".$i++."</td>";

echo "<td>".$rowtrans['company_name']."</td>";
echo "<td>".$rowtrans['short_company']."</td>";

echo "<td>".$rowtrans['registered_office']."</td>";

echo "<td>".$rowtrans['gstin']."</td>";
echo "<td>".$rowtrans['gst_percent']."</td>";

echo "<td>".$rowtrans['state_code']."</td>";

echo "<td><img src='".SITE_URL_live."/storage/sub_company_logo/".$rowtrans['logo']."' style='max-width:150px; max-height:150px; width:auto; height:auto;' /></td>";


echo '<td>';
if (!empty($rowtrans['payment_qr'])) {
    $payment_qr_url = rtrim(SITE_URL_live, '/') .
        '/storage/sub_company_payment_qr/' . rawurlencode(basename($rowtrans['payment_qr']));
    $payment_qr_url_html = htmlspecialchars($payment_qr_url, ENT_QUOTES, 'UTF-8');
    echo '<a href="' . $payment_qr_url_html . '" target="_blank" rel="noopener noreferrer" title="View Payment QR">'
       . '<img src="' . $payment_qr_url_html . '" alt="Payment QR" '
       . 'style="max-width:120px; max-height:120px; width:auto; height:auto;" /></a>';
} else {
    echo '<span class="text-muted">Not uploaded</span>';
}
echo '</td>';

echo "<td>".$edit.$delete."</td>";

echo '</tr>';
                          ?>

                          <?php

                      }
                      ?>
                  </tbody>
                </table>
              </div>
			  
		<div class="modal fade" id="viewmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-lg" role="document" style="margin-top:80px">
    <div class="modal-content">
      <!-- modal body -->
    </div>
  </div>
</div>

              <!-- Pagination code starts-->
              <div class="row">
                <div class="col-md-5 col-sm-12">
                  <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                    <?php $start = $s + 1;
                      if ($a > $start + 15) {
                        $end = $start + 14;
                      } else {
                        $end = $a;
                      }
                      echo "Showing $start to $end of $a entries"; ?>
                  </div>
                </div>
                <div class="col-md-7 col-sm-12">
                  <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                    <ul style="visibility: visible;" class="pagination">
                      <?php
                        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$change = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

                        $pag = 'p=' . $_REQUEST['p'];
                        $lop = $_REQUEST['p'] - 1;
                        $pop = $_REQUEST['p'] + 1;
                        $amla = 'p=' . $lop;
                        $amlp = 'p=' . $pop;
                        $frt = 'p=1';
                        $lst = 'p=' . $max;

                        echo "<li class='prev'><a href='" . str_replace($pag, $frt, $change) . "' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
                        if ($_REQUEST['p'] > 1) {

                          echo "<li class='prev'><a href='" . str_replace($pag, $amla, $change) . "' title='Prev'><i class='fa fa-angle-left'></i></a></li>";
                        }
                        for ($i = 1; $i <= $max; $i++) {
                          if ($i >= ($_REQUEST['p'] - 4) && $i <= ($_REQUEST['p'] + 4)) {
                            $pag = 'p=' . $_REQUEST['p'];
                            $aml = 'p=' . $i;
                            if ($i == $_REQUEST['p']) {
                              $active = 'active';
                            } else {
                              $active = '';
                            }
                            echo "<li class=$active><a href='" . str_replace($pag, $aml, $change) . "'>";
                            echo $i;

                            echo "</a></li>";
                          }
                        }

                        if ($_REQUEST['p'] < $max) {
                          echo "<li class='next'><a href='" . str_replace($pag, $amlp, $change) . "' title='Next'><i class='fa fa-angle-right'></i></a></li>";
                        }

                        echo "<li class='next'><a href='" . str_replace($pag, $lst, $change) . "' title='Last'><i class='fa fa-angle-double-right'></i></a></li>";
                        ?>
                    </ul>
                  </div>
                </div>
              </div>
              <!-- Pagination code ends -->
            </div>
          </div>
        </div>
      </div>
  </section>
</div>
<!----------------------- End : Your page Content ---------------------->
<?php include_once("footer.php"); ?>
<script type="text/javascript">
  $(document).ready(function() {
        $("#tip1").attr("aria-hidden", "true");
        $("#tip2").attr("aria-hidden", "true");
        $("#tip1").addClass("hidden");
        $("#tip2").addClass("hidden");
</script>
<?php
} //end of check login if condition
?>


<script>
$(document).ready(function () {

    /*
    |--------------------------------------------------------------------------
    | Search Box Toggle
    |--------------------------------------------------------------------------
    */
    $('#open_srch').on('click', function (e) {

        e.preventDefault();

        $('#search_box').slideToggle();

    });


    /*
    |--------------------------------------------------------------------------
    | Keep Search Box Open If Any Filter Applied
    |--------------------------------------------------------------------------
    */
    <?php if (
        !empty($search_company_name) ||
        !empty($search_gstin) ||
        !empty($search_state_code)
    ) { ?>

        $('#search_box').show();

    <?php } ?>


    /*
    |--------------------------------------------------------------------------
    | Optional: Close Search Box
    |--------------------------------------------------------------------------
    */
    $('#close_srch').on('click', function (e) {

        e.preventDefault();

        $('#search_box').slideUp();

    });

});
</script>
<script>
$(document).on('hidden.bs.modal', '#viewmodal', function () {

    $(this).removeData('bs.modal');

    $(this).find('.modal-content').html('');
});
</script>

<script>
$(document).on('click', '.edit-company-btn', function(e) {

    e.preventDefault();

    var url = $(this).attr('href');

    $('#viewmodal .modal-content').html(
        '<div style="padding:30px;text-align:center;">Loading...</div>'
    );

    $('#viewmodal .modal-content').load(url);

    $('#viewmodal').modal({
        backdrop: 'static',
        keyboard: false
    });
});


$(document).on('hidden.bs.modal', '#viewmodal', function() {

    $('#viewmodal .modal-content').html('');

    $(this).removeData('bs.modal');
});
</script>