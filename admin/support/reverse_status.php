<?php 

include_once('chklogin.php');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$redirect_id = isset($_GET['redirect_id']) ? intval($_GET['redirect_id']) : 0;

if ($id > 0) {

    // Get current record before update
    $query = "SELECT ticket_id, status_type,stage_number,last_status,cruent_status 
              FROM stage_status_log 
              WHERE id = '$id' 
              LIMIT 1";

    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        $ticket_id      = $row['ticket_id'];
        $old_status    = $row['status_type'];
        $stage_number    = $row['stage_number'];
        $last_status    = $row['last_status'];
        $cruent_status    = $row['cruent_status'];
        $new_status    = '1';

        // User who updated
        $updated_by = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

        // Update main record
        $update = "UPDATE stage_status_log 
                   SET status_type = '$new_status' 
                   WHERE id = '$id'";

        if (mysqli_query($conn, $update)) {
			if($cruent_status == 'HOLD FOR PAYMENT' || $cruent_status == 'UPDATE AGREEMENT' || $cruent_status == 'HOLD FOR STAMP PAPER'){
				 $update2 = "UPDATE stage_master_status 
                   SET stage$stage_number = '$last_status' 
                   WHERE cust_id = '$ticket_id' and company_id = '".$_SESSION['company_id']."'";
				mysqli_query($conn, $update2);
			}

            // Insert audit history
            $history = "INSERT INTO stage_status_log_history
                        (
                            stage_status_log_id,
                            ticket_id,
                            old_status_type,
                            new_status_type,
                            updated_by,
                            updated_at
                        )
                        VALUES
                        (
                            '$id',
                            '$ticket_id',
                            '$old_status',
                            '$new_status',
                            '$updated_by',
                            NOW()
                        )";

            mysqli_query($conn, $history);

            echo "<script>
                alert('Status Updated successfully');
                window.location.href='stage_status_log_admin.php?id=" . $redirect_id . "';
            </script>";

        } else {

            echo "<script>
                alert('Status update failed');
                history.back();
            </script>";
        }

    } else {

        echo "<script>
            alert('Record not found');
            history.back();
        </script>";
    }
}
?>