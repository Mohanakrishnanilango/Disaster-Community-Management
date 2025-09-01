<?php
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require __DIR__ . '/db.php';

// Create tables if they don't exist
$conn->query("CREATE TABLE IF NOT EXISTS funds (
    id INT AUTO_INCREMENT PRIMARY KEY,
    amount DECIMAL(10,2) NOT NULL,
    donation_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    donor_id INT,
    FOREIGN KEY (donor_id) REFERENCES users(id)
)");

$conn->query("CREATE TABLE IF NOT EXISTS requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    item_name VARCHAR(255) NOT NULL,
    quantity INT NOT NULL,
    description TEXT,
    status ENUM('pending', 'fulfilled', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fulfilled_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
)");

$conn->query("CREATE TABLE IF NOT EXISTS fund_usage (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT,
    amount_used DECIMAL(10,2) NOT NULL,
    used_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES requests(id)
)");

// Get total available funds
$funds_result = $conn->query("SELECT SUM(amount) as total FROM funds");
$total_funds = $funds_result->fetch_assoc()['total'] ?? 0;

// Get all used funds
$used_result = $conn->query("SELECT SUM(amount_used) as total FROM fund_usage");
$used_funds = $used_result->fetch_assoc()['total'] ?? 0;

$available_funds = $total_funds - $used_funds;

// Get all requests (not just pending) for the top display
$all_requests = [];
$all_requests_query = "SELECT r.*, u.name 
                      FROM requests r 
                      JOIN users u ON r.user_id = u.id
                      ORDER BY r.created_at DESC 
                      LIMIT 10";
$result = $conn->query($all_requests_query);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $all_requests[] = $row;
    }
}

// Handle donation submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['donate'])) {
    $amount = filter_var($_POST['amount'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $user_id = $_SESSION['user_id'];
    
    if ($amount > 0) {
        $stmt = $conn->prepare("INSERT INTO funds (amount, donor_id) VALUES (?, ?)");
        $stmt->bind_param("di", $amount, $user_id);
        
        if ($stmt->execute()) {
            $donation_success = "Thank you for your donation of $" . number_format($amount, 2);
            // Refresh funds data
            $funds_result = $conn->query("SELECT SUM(amount) as total FROM funds");
            $total_funds = $funds_result->fetch_assoc()['total'];
            $available_funds = $total_funds - $used_funds;
        } else {
            $donation_error = "Error processing donation: " . $conn->error;
        }
        $stmt->close();
    } else {
        $donation_error = "Please enter a valid donation amount";
    }
}

// Handle request submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['request_item'])) {
    $item_name = $conn->real_escape_string(trim($_POST['item_name']));
    $quantity = (int)$_POST['quantity'];
    $description = $conn->real_escape_string(trim($_POST['description']));
    $user_id = $_SESSION['user_id'];
    
    if (!empty($item_name) && $quantity > 0) {
        $stmt = $conn->prepare("INSERT INTO requests (user_id, item_name, quantity, description) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isis", $user_id, $item_name, $quantity, $description);
        
        if ($stmt->execute()) {
            $request_success = "Your request has been submitted successfully";
            // Refresh requests list
            $result = $conn->query($all_requests_query);
            $all_requests = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $all_requests[] = $row;
                }
            }
        } else {
            $request_error = "Error submitting request: " . $conn->error;
        }
        $stmt->close();
    } else {
        $request_error = "Please provide valid item details";
    }
}

// Handle request fulfillment (for admin)
if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['fulfill_request'])) {
        $request_id = (int)$_POST['request_id'];
        $amount_used = filter_var($_POST['amount_used'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
        
        if ($request_id > 0 && $amount_used > 0 && $amount_used <= $available_funds) {
            // Start transaction
            $conn->begin_transaction();
            
            try {
                // Update request status
                $stmt = $conn->prepare("UPDATE requests SET status = 'fulfilled', fulfilled_at = NOW() WHERE id = ?");
                $stmt->bind_param("i", $request_id);
                $stmt->execute();
                $stmt->close();
                
                // Record fund usage
                $stmt = $conn->prepare("INSERT INTO fund_usage (request_id, amount_used) VALUES (?, ?)");
                $stmt->bind_param("id", $request_id, $amount_used);
                $stmt->execute();
                $stmt->close();
                
                $conn->commit();
                $fulfill_success = "Request fulfilled successfully";
                // Refresh funds data
                $used_result = $conn->query("SELECT SUM(amount_used) as total FROM fund_usage");
                $used_funds = $used_result->fetch_assoc()['total'];
                $available_funds = $total_funds - $used_funds;
                // Refresh requests list
                $result = $conn->query($all_requests_query);
                $all_requests = [];
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $all_requests[] = $row;
                    }
                }
            } catch (Exception $e) {
                $conn->rollback();
                $fulfill_error = "Error fulfilling request: " . $e->getMessage();
            }
        } else {
            $fulfill_error = "Invalid amount or insufficient funds";
        }
    }
}

// Get pending requests for admin section
$pending_requests = [];
if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') {
    $pending_query = "SELECT r.*, u.name
                     FROM requests r 
                     JOIN users u ON r.user_id = u.id 
                     WHERE r.status = 'pending' 
                     ORDER BY r.created_at DESC";
    $result = $conn->query($pending_query);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $pending_requests[] = $row;
        }
    }
}

// Get recent donations
$donations = [];
$donations_query = "SELECT f.*, u.name 
                   FROM funds f 
                   JOIN users u ON f.donor_id = u.id 
                   ORDER BY f.donation_date DESC 
                   LIMIT 5";
$result = $conn->query($donations_query);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $donations[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fundraising - Disaster Network</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2a4365;
            --primary-dark: #1e365b;
            --secondary: #e53e3e;
            --accent: #f6ad55;
            --light: #f7fafc;
            --dark: #1a202c;
            --gray: #718096;
            --gray-light: #e2e8f0;
            --success: #48bb78;
            --success-light: #c6f6d5;
            --danger: #f56565;
            --danger-light: #fed7d7;
            --warning: #ed8936;
            --warning-light: #feebc8;
            --info: #4299e1;
            --info-light: #bee3f8;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --radius: 0.25rem;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f0f2f5;
            color: var(--dark);
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Navbar */
        .navbar {
            background-color: white;
            box-shadow: var(--shadow);
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand i {
            color: var(--secondary);
        }

        .nav-links {
            display: flex;
            gap: 20px;
        }

        .nav-links a {
            color: var(--dark);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }

        .nav-links a:hover {
            color: var(--secondary);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* Fundraising Header */
        .funds-header {
            background-color: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 30px;
            margin: 20px 0;
            text-align: center;
        }

        .funds-amount {
            font-size: 3rem;
            font-weight: bold;
            color: var(--primary);
            margin: 10px 0;
        }

        .funds-label {
            font-size: 1.2rem;
            color: var(--gray);
        }

        /* Cards */
        .card {
            background-color: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 20px;
            margin-bottom: 20px;
        }

        .card-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--primary);
            border-bottom: 2px solid var(--gray-light);
            padding-bottom: 10px;
        }

        /* Forms */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--gray-light);
            border-radius: var(--radius);
            font-size: 1rem;
            transition: var(--transition);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(42, 67, 101, 0.1);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        /* Buttons */
        .btn {
            padding: 12px 25px;
            border-radius: var(--radius);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: none;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-success {
            background-color: var(--success);
            color: white;
        }

        .btn-success:hover {
            background-color: #38a169;
            transform: translateY(-2px);
        }

        .btn-danger {
            background-color: var(--danger);
            color: white;
        }

        .btn-danger:hover {
            background-color: #e53e3e;
            transform: translateY(-2px);
        }

        /* Alerts */
        .alert {
            padding: 15px;
            border-radius: var(--radius);
            margin-bottom: 20px;
        }

        .alert-success {
            background-color: var(--success-light);
            color: #276749;
            border-left: 4px solid var(--success);
        }

        .alert-danger {
            background-color: var(--danger-light);
            color: #9b2c2c;
            border-left: 4px solid var(--danger);
        }

        .alert-warning {
            background-color: var(--warning-light);
            color: #9c4221;
            border-left: 4px solid var(--warning);
        }

        .alert-info {
            background-color: var(--info-light);
            color: #2c5282;
            border-left: 4px solid var(--info);
        }

        /* Tables */
        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th, .table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--gray-light);
        }

        .table th {
            background-color: var(--primary);
            color: white;
        }

        .table tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .table tr:hover {
            background-color: #f1f5f9;
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-success {
            background-color: var(--success-light);
            color: #276749;
        }

        .badge-warning {
            background-color: var(--warning-light);
            color: #9c4221;
        }

        .badge-danger {
            background-color: var(--danger-light);
            color: #9b2c2c;
        }

        /* Grid Layout */
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        /* Funds status box */
        .funds-status {
            margin-top: 30px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: var(--radius);
            border-left: 4px solid var(--primary);
        }

        .funds-status h4 {
            color: var(--primary);
            margin-bottom: 10px;
        }

        .funds-display {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .funds-available {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary);
        }

        .funds-detail {
            text-align: center;
        }

        .funds-detail .amount {
            font-size: 1rem;
            font-weight: 600;
        }

        .funds-detail .label {
            font-size: 0.8rem;
            color: var(--gray);
        }

        @media (max-width: 768px) {
            .grid {
                grid-template-columns: 1fr;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }

            .funds-display {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .funds-detail {
                text-align: left;
                width: 100%;
                display: flex;
                justify-content: space-between;
            }
        }
        .requested-items {
            background-color: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .requested-items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        
        .request-item-card {
            border: 1px solid var(--gray-light);
            border-radius: var(--radius);
            padding: 15px;
            transition: var(--transition);
        }
        
        .request-item-card:hover {
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transform: translateY(-3px);
        }
        
        .request-item-name {
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 5px;
        }
        
        .request-item-quantity {
            color: var(--secondary);
            font-weight: 600;
        }
        
        .request-item-user {
            font-size: 0.9rem;
            color: var(--gray);
            margin-top: 5px;
        }
        
        .request-item-date {
            font-size: 0.8rem;
            color: var(--gray);
            margin-top: 5px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-top: 5px;
        }
        
        .status-pending {
            background-color: var(--warning-light);
            color: var(--warning);
        }
        
        .status-fulfilled {
            background-color: var(--success-light);
            color: var(--success);
        }
        
        .status-rejected {
            background-color: var(--danger-light);
            color: var(--danger);
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="brand">
            <i class="fas fa-people-carry"></i>
            Disaster Network
        </a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
            <a href="services.php">Resources</a>
            <a href="news.php">Alerts</a>
            <a href="chat.php">Community</a>
            <a href="fundraising.php" class="active">Fundraising</a>
        </div>
        <div class="user-info">
            <span><?php echo htmlspecialchars($_SESSION['name']); ?></span>
            <div class="user-avatar">
                <?php echo strtoupper(substr($_SESSION['name'], 0, 1)); ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Funds Available Section -->
        <div class="funds-header">
            <div class="funds-label">Total Funds Available</div>
            <div class="funds-amount"><?php echo number_format($available_funds, 2); ?></div>
            <div class="funds-details">
                <span>Total Donations: <?php echo number_format($total_funds, 2); ?></span> • 
                <span>Funds Used: <?php echo number_format($used_funds, 2); ?></span>
            </div>
        </div>

        <!-- Requested Items Display at the Top -->
        <div class="requested-items">
            <h3 class="card-title">Recently Requested Items</h3>
            <?php if (!empty($all_requests)): ?>
                <div class="requested-items-grid">
                    <?php foreach ($all_requests as $request): ?>
                        <div class="request-item-card">
                            <div class="request-item-name"><?php echo htmlspecialchars($request['item_name']); ?></div>
                            <div class="request-item-quantity">Quantity: <?php echo $request['quantity']; ?></div>
                            <?php if (!empty($request['description'])): ?>
                                <div class="request-item-desc" style="margin-top: 5px; font-size: 0.9rem;">
                                    <?php echo htmlspecialchars($request['description']); ?>
                                </div>
                            <?php endif; ?>
                            <div class="request-item-user">
                                Requested by: <?php echo htmlspecialchars($request['name']); ?>
                            </div>
                            <div class="request-item-date">
                                <?php echo date('M j, Y', strtotime($request['created_at'])); ?>
                            </div>
                            <div class="status-badge status-<?php echo $request['status']; ?>">
                                <?php echo ucfirst($request['status']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info">No requests have been submitted yet.</div>
            <?php endif; ?>
        </div>

        <div class="grid">
            <!-- Donation Form -->
            <div class="card">
                <h3 class="card-title">Make a Donation</h3>
                
                <?php if (isset($donation_success)): ?>
                    <div class="alert alert-success"><?php echo $donation_success; ?></div>
                <?php elseif (isset($donation_error)): ?>
                    <div class="alert alert-danger"><?php echo $donation_error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="fundraising.php">
                    <div class="form-group">
                        <label for="amount" class="form-label">Donation Amount ($)</label>
                        <input type="number" id="amount" name="amount" class="form-control" min="1" step="0.01" required>
                    </div>
                    
                    <button type="submit" name="donate" class="btn btn-primary">Donate Now</button>
                </form>
                
                <?php if (!empty($donations)): ?>
                    <h4 style="margin-top: 30px; color: var(--primary);">Recent Donations</h4>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Donor</th>
                                <th>Amount</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($donations as $donation): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($donation['name']); ?></td>
                                    <td><?php echo number_format($donation['amount'], 2); ?></td>
                                    <td><?php echo date('M j, Y', strtotime($donation['donation_date'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

            <!-- Request Form -->
            <div class="card">
                <h3 class="card-title">Request Needed Items</h3>
                
                <?php if (isset($request_success)): ?>
                    <div class="alert alert-success"><?php echo $request_success; ?></div>
                <?php elseif (isset($request_error)): ?>
                    <div class="alert alert-danger"><?php echo $request_error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="fundraising.php">
                    <div class="form-group">
                        <label for="item_name" class="form-label">Item Name</label>
                        <input type="text" id="item_name" name="item_name" class="form-control" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="quantity" class="form-label">Quantity</label>
                            <input type="number" id="quantity" name="quantity" class="form-control" min="1" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description" class="form-label">Description (Why you need this)</label>
                        <textarea id="description" name="description" class="form-control" rows="3"></textarea>
                    </div>
                    
                    <button type="submit" name="request_item" class="btn btn-success">Submit Request</button>
                </form>
            </div>
        </div>

        <!-- Pending Requests (Admin Only) -->
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
            <div class="card">
                <h3 class="card-title">Pending Requests</h3>
                
                <?php if (isset($fulfill_success)): ?>
                    <div class="alert alert-success"><?php echo $fulfill_success; ?></div>
                <?php elseif (isset($fulfill_error)): ?>
                    <div class="alert alert-danger"><?php echo $fulfill_error; ?></div>
                <?php endif; ?>
                
                <?php if (!empty($pending_requests)): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Requested By</th>
                                <th>Item</th>
                                <th>Quantity</th>
                                <th>Description</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pending_requests as $request): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($request['name']); ?></td>
                                    <td><?php echo htmlspecialchars($request['item_name']); ?></td>
                                    <td><?php echo $request['quantity']; ?></td>
                                    <td><?php echo htmlspecialchars($request['description']); ?></td>
                                    <td><?php echo date('M j, Y', strtotime($request['created_at'])); ?></td>
                                    <td>
                                        <form method="POST" action="fundraising.php" style="display: inline;">
                                            <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                            <div class="form-row">
                                                <div class="form-group" style="margin-bottom: 0;">
                                                    <input type="number" name="amount_used" class="form-control" 
                                                           placeholder="Amount $" min="0.01" step="0.01" required
                                                           style="width: 120px; display: inline-block;">
                                                </div>
                                                <button type="submit" name="fulfill_request" class="btn btn-success">
                                                    Fulfill
                                                </button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-info">No pending requests at this time.</div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    <center>
        <h1>For More  Clearity Pay Amount</h1>
        <img src="QR.jpg" alt="Pay QR CODE " >
    </center>

    <script>
        // Simple form validation
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const inputs = this.querySelectorAll('[required]');
                let isValid = true;
                
                inputs.forEach(input => {
                    if (!input.value.trim()) {
                        input.style.borderColor = 'var(--danger)';
                        isValid = false;
                    } else {
                        input.style.borderColor = '';
                    }
                });
                
                if (!isValid) {
                    e.preventDefault();
                    alert('Please fill in all required fields');
                }
            });
        });

        // Format currency input
        document.getElementById('amount')?.addEventListener('blur', function() {
            if (this.value) {
                this.value = parseFloat(this.value).toFixed(2);
            }
        });
    </script>
</body>
</html>