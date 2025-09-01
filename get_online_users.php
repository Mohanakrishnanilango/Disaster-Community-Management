<!-- <?php
session_start();

// Database configuration
$db_host = 'localhost';
$db_username = 'root';
$db_password = '';
$db_name = 'disaster_network';

// Create connection
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Remove inactive users (more than 5 minutes)
$remove_inactive = "DELETE FROM online_users WHERE last_activity < (NOW() - INTERVAL 5 MINUTE)";
$conn->query($remove_inactive);

// Get online users
$online_users = [];
$get_online = "SELECT username FROM online_users ORDER BY username";
$result = $conn->query($get_online);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $online_users[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($online_users);

$conn->close();
?> -->