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

// Check if user is logged in
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['user_name'];
    
    // Update user activity
    $update_online = "INSERT INTO online_users (user_id, username) VALUES (?, ?) 
                      ON DUPLICATE KEY UPDATE last_activity = CURRENT_TIMESTAMP";
    $stmt = $conn->prepare($update_online);
    $stmt->bind_param("is", $user_id, $username);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
?>