<?php require_once __DIR__.'/../mysql_compat.php'; /* PHP8 mysql_* compat */
// exit;
// Database connection settings
$servername = "localhost";
$username = "teamdb"; // Adjust accordingly
$password = "Td@987&%1"; // Adjust accordingly

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to check for sleeping processes across all databases
$sql = "SHOW PROCESSLIST";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1'>";
    echo "<tr><th>Id</th><th>User</th><th>Host</th><th>DB</th><th>Command</th><th>Time</th><th>State</th><th>Info</th></tr>";
    while($row = $result->fetch_assoc()) {
        if ($row['Command'] === 'Sleep' && $row['Time'] > 10) { // Check if process is sleeping for more than 30 seconds
            // Kill the query
            $killQuery = "KILL " . $row['Id'];
            $conn->query($killQuery);
            
            // Display the killed query details
            echo "<tr style='background-color: #f8d7da;'>";
            echo "<td>{$row['Id']}</td>";
            echo "<td>{$row['User']}</td>";
            echo "<td>{$row['Host']}</td>";
            echo "<td>" . ($row['db'] ? $row['db'] : 'NULL') . "</td>";
            echo "<td>{$row['Command']}</td>";
            echo "<td>{$row['Time']}</td>";
            echo "<td>{$row['State']}</td>";
            echo "<td>{$row['Info']}</td>";
            echo "</tr>";
        }
    }
    echo "</table>";
} else {
    echo "No sleep processes found.";
}

$conn->close();
?>
