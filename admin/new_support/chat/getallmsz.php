<?php

require_once './DBConnector.php';
 $user_sno= $_SESSION['user_sno']; 
if (isset($_GET['user_id'])) {
    $user_id = intval($_GET['user_id']);
    
    // Example: Fetch messages from the database
    // Assuming a database connection is already established
     $query = "SELECT * FROM goodpickborg_chat.chat WHERE `from` = '$user_id' and `to`='$user_sno'";
    $result = mysqli_query($conn, $query);

    // Check if messages are found
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
			//echo $row['msg'];
            echo "<p>{$row['msg']}</p>";
        }
    } else {
        echo "<p>No messages found.</p>";
    }
} else {
    echo "Invalid request.";
}
?>
