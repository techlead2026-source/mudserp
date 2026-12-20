<?php
require_once './DBConnector.php';
session_start();

if (!isset($_SESSION['rollno'])) {
    echo "User not logged in";
    exit;
}

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

$rollno = $_SESSION['rollno'];

if (isset($_GET['to']) && $_GET['to'] != "") {
    $to = $_GET['to'];

    // Fetch messages for both sender and receiver, sorted by time
    $sql = "SELECT * FROM goodpickborg_chat.`chat` 
            WHERE (`to` = '$to' AND `from` = '$rollno') 
               OR (`to` = '$rollno' AND `from` = '$to') 
            ORDER BY msgtime ASC";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row4msg = $result->fetch_assoc()) {
            $from = $row4msg['from'];
            $message = htmlspecialchars($row4msg['msg']); // Prevent XSS
            $msgTime = strtotime($row4msg['msgtime']);
            $msgTimeFormatted = date('H:i A, D M y', $msgTime);

            // Determine message alignment
            $classname = ($from == $rollno) ? "right-chat" : "left-chat";

            echo '<li class="' . $classname . '">
                    <div class="message-box">
                        <p>' . $message . '</p>
                        <div class="time-info">
                            <span class="fa fa-clock-o"></span> ' . $msgTimeFormatted . '
                        </div>
                    </div>
                  </li>';
        }
    } else {
        echo '<li><center><h3 class="bg-primary" style="padding:50px 10px; border-radius:5px;">
                No messages yet. Start a conversation!
              </h3></center></li>';
    }
} else {
    echo '<li><center><h3 class="bg-primary" style="padding:50px 10px; border-radius:5px;">
            Please select a user to start a conversation!
          </h3></center></li>';
}
?>
 