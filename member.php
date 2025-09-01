<?php
session_start();
require 'db.php'; // Your database connection file

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize input
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Basic validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT email FROM community_members WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $error = "Email already registered";
        } else {
            // Hash password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            
            // Prepare member data
            $member_data = [
                'email' => $email,
                'password_hash' => $password_hash,
                'first_name' => htmlspecialchars($_POST['first_name']),
                'last_name' => htmlspecialchars($_POST['last_name']),
                'phone' => htmlspecialchars($_POST['phone']),
                'address' => htmlspecialchars($_POST['address']),
                'city' => htmlspecialchars($_POST['city']),
                'state' => htmlspecialchars($_POST['state']),
                'zip_code' => htmlspecialchars($_POST['zip_code']),
                'skills' => !empty($_POST['skills']) ? implode(', ', $_POST['skills']) : null,
                'availability' => $_POST['availability'] ?? null,
                'emergency_contact_name' => htmlspecialchars($_POST['emergency_contact_name']),
                'emergency_contact_phone' => htmlspecialchars($_POST['emergency_contact_phone']),
                'languages_spoken' => !empty($_POST['languages']) ? implode(', ', $_POST['languages']) : null,
                'has_transportation' => isset($_POST['has_transportation']) ? 1 : 0
            ];
            
            // Insert into database
            $columns = implode(', ', array_keys($member_data));
            $placeholders = ':' . implode(', :', array_keys($member_data));
            
            $sql = "INSERT INTO community_members ($columns) VALUES ($placeholders)";
            $stmt = $pdo->prepare($sql);
            
            if ($stmt->execute($member_data)) {
                // Set session variables
                $_SESSION['member_id'] = $pdo->lastInsertId();
                $_SESSION['email'] = $email;
                $_SESSION['first_name'] = $member_data['first_name'];
                $_SESSION['last_name'] = $member_data['last_name'];
                
                $success = "Registration successful! Welcome to our community.";
                // Redirect after 3 seconds
                header("Refresh:3; url=member_dashboard.php");
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Our Community | Disaster Response Network</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #0077b6;
            --secondary-blue: #00b4d8;
            --dark-blue: #03045e;
            --light-blue: #caf0f8;
            --emergency-red: #e63946;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        
        .registration-container {
            max-width: 900px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .registration-header {
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
            color: white;
            padding: 2rem;
        }
        
        .registration-form {
            background: white;
            padding: 2rem;
        }
        
        .form-section {
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #eee;
        }
        
        .form-section h3 {
            color: var(--primary-blue);
            margin-bottom: 1.5rem;
            font-weight: 600;
        }
        
        .skill-tag {
            display: inline-block;
            background-color: var(--light-blue);
            color: var(--dark-blue);
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            margin: 0.2rem;
            font-size: 0.9rem;
        }
        
        .availability-badge {
            background-color: #e3f2fd;
            color: var(--primary-blue);
        }
        
        .required-field::after {
            content: " *";
            color: var(--emergency-red);
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="registration-container mx-auto">
            <div class="registration-header text-center">
                <h1><i class="fas fa-hands-helping me-2"></i>Join Our Disaster Response Community</h1>
                <p class="lead">Your skills and time can make a difference when it matters most</p>
            </div>
            
            <div class="registration-form">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php else: ?>
                
                <form method="POST" action="join.php">
                    <!-- Personal Information Section -->
                    <div class="form-section">
                        <h3><i class="fas fa-user-circle me-2"></i>Personal Information</h3>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="first_name" class="form-label required-field">First Name</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" required
                                       value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="last_name" class="form-label required-field">Last Name</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" required
                                       value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label required-field">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" required
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label required-field">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" required
                                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Location Information -->
                    <div class="form-section">
                        <h3><i class="fas fa-map-marker-alt me-2"></i>Location Information</h3>
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="address" class="form-label required-field">Street Address</label>
                                <input type="text" class="form-control" id="address" name="address" required
                                       value="<?php echo htmlspecialchars($_POST['address'] ?? ''); ?>">
                            </div>
                            <div class="col-md-4">
                                <label for="city" class="form-label required-field">City</label>
                                <input type="text" class="form-control" id="city" name="city" required
                                       value="<?php echo htmlspecialchars($_POST['city'] ?? ''); ?>">
                            </div>
                            <div class="col-md-4">
                                <label for="state" class="form-label required-field">State/Province</label>
                                <input type="text" class="form-control" id="state" name="state" required
                                       value="<?php echo htmlspecialchars($_POST['state'] ?? ''); ?>">
                            </div>
                            <div class="col-md-4">
                                <label for="zip_code" class="form-label required-field">ZIP/Postal Code</label>
                                <input type="text" class="form-control" id="zip_code" name="zip_code" required
                                       value="<?php echo htmlspecialchars($_POST['zip_code'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Emergency Contact -->
                    <div class="form-section">
                        <h3><i class="fas fa-exclamation-triangle me-2"></i>Emergency Contact</h3>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="emergency_contact_name" class="form-label required-field">Contact Name</label>
                                <input type="text" class="form-control" id="emergency_contact_name" name="emergency_contact_name" required
                                       value="<?php echo htmlspecialchars($_POST['emergency_contact_name'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="emergency_contact_phone" class="form-label required-field">Contact Phone</label>
                                <input type="tel" class="form-control" id="emergency_contact_phone" name="emergency_contact_phone" required
                                       value="<?php echo htmlspecialchars($_POST['emergency_contact_phone'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Skills and Availability -->
                    <div class="form-section">
                        <h3><i class="fas fa-tools me-2"></i>Skills & Availability</h3>
                        
                        <div class="mb-4">
                            <label class="form-label">Select Your Skills</label>
                            <div class="row">
                                <?php 
                                $common_skills = [
                                    'First Aid/CPR', 'Medical Training', 'Search & Rescue', 
                                    'Construction', 'Carpentry', 'Plumbing', 'Electrical',
                                    'Counseling', 'Translation', 'Cooking', 'Driving',
                                    'HAM Radio', 'Wilderness Survival', 'Fire Safety'
                                ];
                                
                                foreach ($common_skills as $skill): ?>
                                <div class="col-md-4 col-6 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="skills[]" 
                                               id="skill_<?php echo preg_replace('/[^a-z0-9]/i', '_', strtolower($skill)); ?>" 
                                               value="<?php echo htmlspecialchars($skill); ?>"
                                               <?php echo (isset($_POST['skills']) && in_array($skill, $_POST['skills'])) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="skill_<?php echo preg_replace('/[^a-z0-9]/i', '_', strtolower($skill)); ?>">
                                            <?php echo $skill; ?>
                                        </label>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="mt-2">
                                <label for="other_skills" class="form-label">Other Skills (comma separated)</label>
                                <input type="text" class="form-control" id="other_skills" name="other_skills"
                                       value="<?php echo htmlspecialchars($_POST['other_skills'] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Availability</label>
                            <select class="form-select" name="availability" required>
                                <option value="">Select your general availability</option>
                                <option value="full-time" <?php echo (isset($_POST['availability']) && $_POST['availability'] == 'full-time') ? 'selected' : ''; ?>>Full-time</option>
                                <option value="part-time" <?php echo (isset($_POST['availability']) && $_POST['availability'] == 'part-time') ? 'selected' : ''; ?>>Part-time</option>
                                <option value="weekends" <?php echo (isset($_POST['availability']) && $_POST['availability'] == 'weekends') ? 'selected' : ''; ?>>Weekends only</option>
                                <option value="emergency" <?php echo (isset($_POST['availability']) && $_POST['availability'] == 'emergency') ? 'selected' : ''; ?>>Emergency response only</option>
                                <option value="on-call" <?php echo (isset($_POST['availability']) && $_POST['availability'] == 'on-call') ? 'selected' : ''; ?>>On-call basis</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Languages You Speak</label>
                            <input type="text" class="form-control" name="languages" 
                                   placeholder="English, Spanish, French, etc."
                                   value="<?php echo htmlspecialchars($_POST['languages'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="has_transportation" id="has_transportation" 
                                   <?php echo (isset($_POST['has_transportation'])) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="has_transportation">
                                I have reliable transportation
                            </label>
                        </div>
                    </div>
                    
                    <!-- Account Security -->
                    <div class="form-section">
                        <h3><i class="fas fa-lock me-2"></i>Account Security</h3>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label required-field">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                                <div class="form-text">Minimum 8 characters</div>
                            </div>
                            <div class="col-md-6">
                                <label for="confirm_password" class="form-label required-field">Confirm Password</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Terms and Submit -->
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="agree_terms" name="agree_terms" required>
                        <label class="form-check-label" for="agree_terms">
                            I agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">Terms of Service</a> and 
                            <a href="#" data-bs-toggle="modal" data-bs-target="#privacyModal">Privacy Policy</a>
                        </label>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-user-plus me-2"></i>Join Our Community
                        </button>
                    </div>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Terms Modal -->
    <div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="termsModalLabel">Terms of Service</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Terms content here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Privacy Modal -->
    <div class="modal fade" id="privacyModal" tabindex="-1" aria-labelledby="privacyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="privacyModalLabel">Privacy Policy</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Privacy content here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Client-side validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (password.length < 8) {
                alert('Password must be at least 8 characters long');
                e.preventDefault();
                return;
            }
            
            if (password !== confirmPassword) {
                alert('Passwords do not match');
                e.preventDefault();
                return;
            }
            
            if (!document.getElementById('agree_terms').checked) {
                alert('You must agree to the terms and conditions');
                e.preventDefault();
                return;
            }
        });
    </script>
</body>
</html>