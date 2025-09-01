<?php
require 'db.php';

header('Content-Type: application/json');

try {
    // Validate input
    if (!isset($_POST['lat']) || !isset($_POST['lng']) || !isset($_POST['type'])) {
        throw new Exception('Missing required fields');
    }

    $lat = floatval($_POST['lat']);
    $lng = floatval($_POST['lng']);
    $type = trim($_POST['type']);

    // Basic validation
    if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
        throw new Exception('Invalid coordinates');
    }

    if (!in_array($type, ['Flood', 'Fire', 'Earthquake', 'Landslide'])) {
        throw new Exception('Invalid disaster type');
    }

    $sql = "INSERT INTO disast_reports (latitude, longitude, disaster_type) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("dds", $lat, $lng, $type);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Disaster report added']);
    } else {
        throw new Exception($conn->error);
    }
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>