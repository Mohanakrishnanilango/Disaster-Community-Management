<?php
$host = 'localhost';
$dbname = 'disaster_network';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Create uploads directory if it doesn't exist
if (!file_exists('uploads')) {
    mkdir('uploads', 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process form data
    $full_name = $_POST['full_name'];
    $age = $_POST['age'] ?: null;
    $gender = $_POST['gender'] ?: null;
    $last_seen_location = $_POST['last_seen_location'];
    $last_seen_date = $_POST['last_seen_date'];
    $description = $_POST['description'] ?: null;
    $contact_name = $_POST['contact_name'];
    $contact_phone = $_POST['contact_phone'];
    $contact_relation = $_POST['contact_relation'];
    
    $photo_path = null;
    
    // Handle file upload
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $file_ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $file_name = uniqid() . '.' . $file_ext;
        $target_path = 'uploads/' . $file_name;
        
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_path)) {
            $photo_path = $file_name;
        }
    }
    
    try {
        $stmt = $conn->prepare("INSERT INTO missing_persons (
            full_name, age, gender, last_seen_location, last_seen_date, 
            description, contact_name, contact_phone, contact_relation, photo_path
        ) VALUES (
            :full_name, :age, :gender, :last_seen_location, :last_seen_date, 
            :description, :contact_name, :contact_phone, :contact_relation, :photo_path
        )");
        
        $stmt->bindParam(':full_name', $full_name);
        $stmt->bindParam(':age', $age);
        $stmt->bindParam(':gender', $gender);
        $stmt->bindParam(':last_seen_location', $last_seen_location);
        $stmt->bindParam(':last_seen_date', $last_seen_date);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':contact_name', $contact_name);
        $stmt->bindParam(':contact_phone', $contact_phone);
        $stmt->bindParam(':contact_relation', $contact_relation);
        $stmt->bindParam(':photo_path', $photo_path);
        
        $stmt->execute();
        
        header('Location: index.php?success=1');
        exit();
    } catch(PDOException $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    header('Location: index.php');
    exit();
}
?>