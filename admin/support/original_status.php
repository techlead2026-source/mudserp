<?php 

include_once('chklogin.php');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$redirect_id = isset($_GET['redirect_id']) ? intval($_GET['redirect_id']) : 0;

if ($id > 0) {

    // Get existing record before update
    $query = "SELECT ticket_id, status_type 
              FROM stage_status_log 
              WHERE id = '$id' 
              LIMIT 1";

    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        $ticket_id   = $row['ticket_id'];
        $old_status  = $row['status_type'];
        $new_status  = '0';

        // Logged-in user
        $updated_by = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

        // Update status
        $update = "UPDATE stage_status_log 
                   SET status_type = '$new_status' 
                   WHERE id = '$id'";

        if (mysqli_query($conn, $update)) {

            // Save history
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