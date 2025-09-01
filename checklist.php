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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Missing Persons - Disaster Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .person-card {
            transition: transform 0.3s;
            margin-bottom: 20px;
            height: 100%;
        }
        .person-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .missing-badge {
            background-color: #dc3545;
        }
        .found-badge {
            background-color: #28a745;
        }
        .form-section {
            background-color: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            margin-top: 30px;
        }
        .person-img-container {
            width: 100%;
            height: 350px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f0f0f0;
        }
        .person-img {
            height: 100%;
            width: auto;
            object-fit: contain;
        }
        .card-body {
            display: flex;
            flex-direction: column;
        }
        .card-text {
            flex-grow: 1;
        }
        .contact-info {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
        }
        .face-highlight {
            border: 3px solid #ffc107;
            box-shadow: 0 0 15px rgba(255, 193, 7, 0.5);
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h1 class="text-center mb-5">Missing Persons Registry</h1>
        
        <div class="alert alert-info">
            <h4>Readiness Checklist</h4>
            <ul>
                <li>Verify all information before submitting</li>
                <li>Include clear face photos if available</li>
                <li>Provide as much detail as possible about last known location</li>
                <li>Keep contact information updated</li>
            </ul>
        </div>

        <h2 class="mb-4">Currently Missing Persons</h2>
        <div class="row">
            <?php
            $stmt = $conn->prepare("SELECT * FROM missing_persons WHERE status = 'missing' ORDER BY reported_at DESC");
            $stmt->execute();
            $missingPersons = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (count($missingPersons) > 0) {
                foreach ($missingPersons as $person) {
                    echo '<div class="col-md-4">
                        <div class="card person-card">
                            <div class="person-img-container face-highlight">
                                <img src="'.($person['photo_path'] ? 'uploads/'.$person['photo_path'] : 'https://via.placeholder.com/400x400?text=No+Face+Photo').'" 
                                     class="person-img" 
                                     alt="Face of '.htmlspecialchars($person['full_name']).'"
                                     onerror="this.src=\'https://via.placeholder.com/400x400?text=Image+Not+Available\'">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">'.htmlspecialchars($person['full_name']).'</h5>
                                <div class="card-text">
                                    <p><strong>Age:</strong> '.htmlspecialchars($person['age'] ?? 'Unknown').'</p>
                                    <p><strong>Gender:</strong> '.htmlspecialchars($person['gender'] ?? 'Unknown').'</p>
                                    <p><strong>Last seen:</strong> '.htmlspecialchars($person['last_seen_location']).'</p>
                                    <p><strong>Date:</strong> '.date('M j, Y', strtotime($person['last_seen_date'])).'</p>
                                    <p><strong>Description:</strong> '.htmlspecialchars($person['description'] ?? 'Not provided').'</p>
                                </div>
                                <div class="contact-info">
                                    <p><strong>Contact Person:</strong> '.htmlspecialchars($person['contact_name']).'</p>
                                    <p><strong>Phone:</strong> <a href="tel:'.htmlspecialchars($person['contact_phone']).'">'.htmlspecialchars($person['contact_phone']).'</a></p>
                                    <p><strong>Relation:</strong> '.htmlspecialchars($person['contact_relation']).'</p>
                                </div>
                                <span class="badge missing-badge mt-2">MISSING</span>
                            </div>
                        </div>
                    </div>';
                }
            } else {
                echo '<div class="col-12">
                    <div class="alert alert-warning">No missing persons records found.</div>
                </div>';
            }
            ?>
        </div>

        <!-- Rest of your form section remains the same -->
        <div class="form-section">
            <h2 class="mb-4">Report a Missing Person</h2>
            <form action="submit_report.php" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6">
                        <h4>Missing Person Details</h4>
                        <div class="mb-3">
                            <label for="full_name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control" id="full_name" name="full_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="age" class="form-label">Age</label>
                            <input type="number" class="form-control" id="age" name="age">
                        </div>
                        <div class="mb-3">
                            <label for="gender" class="form-label">Gender</label>
                            <select class="form-select" id="gender" name="gender">
                                <option value="">Select</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="last_seen_location" class="form-label">Last Seen Location *</label>
                            <input type="text" class="form-control" id="last_seen_location" name="last_seen_location" required>
                        </div>
                        <div class="mb-3">
                            <label for="last_seen_date" class="form-label">Last Seen Date *</label>
                            <input type="date" class="form-control" id="last_seen_date" name="last_seen_date" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Physical Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h4>Reporter Information</h4>
                        <div class="mb-3">
                            <label for="contact_name" class="form-label">Your Name *</label>
                            <input type="text" class="form-control" id="contact_name" name="contact_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="contact_phone" class="form-label">Your Phone Number *</label>
                            <input type="tel" class="form-control" id="contact_phone" name="contact_phone" required>
                        </div>
                        <div class="mb-3">
                            <label for="contact_relation" class="form-label">Your Relation to Missing Person *</label>
                            <input type="text" class="form-control" id="contact_relation" name="contact_relation" required>
                        </div>
                        <div class="mb-3">
                            <label for="photo" class="form-label">Clear Face Photo *</label>
                            <input type="file" class="form-control" id="photo" name="photo" accept="image/*" required>
                            <small class="text-muted">Please upload a clear front-facing photo of the missing person</small>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Submit Report</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Simple face detection highlight (visual effect only)
        document.querySelectorAll('.person-img').forEach(img => {
            img.addEventListener('load', function() {
                this.parentElement.classList.add('face-loaded');
            });
        });
    </script>
</body>
</html>