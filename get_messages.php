<?php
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

// Get last 50 messages
$messages = [];
$get_messages = "SELECT m.id, m.user_id, m.username, m.message, m.created_at 
                 FROM messages m 
                 ORDER BY m.created_at DESC 
                 LIMIT 50";
$result = $conn->query($get_messages);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
}
$messages = array_reverse($messages); // Show oldest first

header('Content-Type: application/json');
echo json_encode($messages);

$conn->close();
?>