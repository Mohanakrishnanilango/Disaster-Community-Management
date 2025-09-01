<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $community = $_POST['community'] ?? '';
    $message = $_POST['message'] ?? '';

    // Prepare the SQL statement
    $stmt = $conn->prepare("INSERT INTO contact_messages (`name`, `email`, `community`, `message`) VALUES (?, ?, ?, ?)");
    
    // Check if prepare failed
    if (!$stmt) {
        die("Prepare failed: " . $conn->error); // Show MySQL error
    }

    // Bind parameters
    if (!$stmt->bind_param("ssss", $name, $email, $community, $message)) {
        die("Bind failed: " . $stmt->error);
    }

    // Execute and check
    if ($stmt->execute()) {
        echo "success";
    } else {
        die("Execute failed: " . $stmt->error);
    }

    // Close resources
    $stmt->close();
    $conn->close();
}
?>
