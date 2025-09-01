<?php
require 'db.php';

header('Content-Type: application/json');

try {
    $sql = "SELECT * FROM disast_reports ORDER BY reported_at DESC";
    $result = $conn->query($sql);

    if (!$result) {
        throw new Exception($conn->error);
    }

    $disasters = [];
    while($row = $result->fetch_assoc()) {
        $disasters[] = $row;
    }

    echo json_encode($disasters);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>