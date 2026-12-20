
<?php
include_once('chklogin.php');

if ($val != 1) {
    die("Unauthorized Access");
}

require_once('../config.php');

ini_set('display_errors', 1);
error_reporting(E_ALL);

$updated_rows = 0;
$error_message = '';
$success_message = '';

/*
|--------------------------------------------------------------------------
| Update Only 100 Records Per Click
|--------------------------------------------------------------------------
*/

if (isset($_POST['update_records'])) {

   $qry_update = "
    UPDATE lead_logs_trans l

    INNER JOIN (
        SELECT sno
        FROM (
            SELECT l2.sno
            FROM lead_logs_trans l2

            INNER JOIN tbl_tata_ivr t2
                ON l2.recording_url = t2.recording_url

            WHERE l2.recording_url IS NOT NULL
            AND l2.recording_url != ''
            AND l2.call_status IS NULL
            AND t2.call_status IS NOT NULL

            ORDER BY l2.sno ASC
            LIMIT 100

        ) AS batch_records

    ) AS selected_records
        ON selected_records.sno = l.sno

    INNER JOIN tbl_tata_ivr t
        ON l.recording_url = t.recording_url

    SET l.call_status = t.call_status
";

    $result_update = mysql_query($qry_update);

    if ($result_update) {

        $updated_rows = mysql_affected_rows();

        $success_message = $updated_rows .
            " records updated successfully.";

        if ($updated_rows == 0) {
            $success_message =
                "No matching records found for update. " .
                "Please check whether records are already updated " .
                "or matching call_status is available.";
        }

    } else {

        $error_message = mysql_error();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Call Status</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            border: 1px solid #ddd;
            padding: 25px;
            border-radius: 5px;
        }

        .success {
            background: #dff0d8;
            color: #3c763d;
            padding: 12px;
            margin-bottom: 15px;
        }

        .error {
            background: #f2dede;
            color: #a94442;
            padding: 12px;
            margin-bottom: 15px;
        }

        .btn {
            background: #337ab7;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }

        .btn:hover {
            background: #286090;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Update Call Status</h2>

    <p>
        This page updates call_status in lead_logs_trans
        from tbl_tata_ivr using matching recording_url.
    </p>

    <p>
        <strong>Batch Size:</strong> 100 records per click
    </p>

    <?php if ($success_message != '') { ?>

        <div class="success">
            <?php echo htmlspecialchars($success_message); ?>
        </div>

    <?php } ?>

    <?php if ($error_message != '') { ?>

        <div class="error">
            <?php echo htmlspecialchars($error_message); ?>
        </div>

    <?php } ?>

    <form method="post"
          onsubmit="return confirm('Update maximum 100 records?');">

        <button type="submit"
                name="update_records"
                value="1"
                class="btn">

            Update Next 100 Records

        </button>

    </form>

    <?php if (isset($_POST['update_records'])) { ?>

        <hr>

        <h3>Last Batch Result</h3>

        <p>
            Records Updated:
            <strong><?php echo (int)$updated_rows; ?></strong>
        </p>

        <p>
            Click the button again to process the next batch.
        </p>

    <?php } ?>

</div>

</body>
</html>
