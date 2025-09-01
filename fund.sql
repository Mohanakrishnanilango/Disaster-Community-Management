CREATE DATABASE IF NOT EXISTS disaster_network;

USE disaster_network;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    place VARCHAR(100) NOT NULL,
    pincode VARCHAR(10) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
-- Create the messages table
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    username VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Create the online_users table
CREATE TABLE IF NOT EXISTS online_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    username VARCHAR(100) NOT NULL,
    last_activity TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Funds table for donations
CREATE TABLE IF NOT EXISTS funds (
    id INT AUTO_INCREMENT PRIMARY KEY,
    amount DECIMAL(10,2) NOT NULL,
    donation_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    donor_id INT,
    FOREIGN KEY (donor_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Requests table for item requests
CREATE TABLE IF NOT EXISTS requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    item_name VARCHAR(255) NOT NULL,
    quantity INT NOT NULL,
    description TEXT,
    status ENUM('pending', 'fulfilled', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fulfilled_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Fund usage tracking table
CREATE TABLE IF NOT EXISTS fund_usage (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT,
    amount_used DECIMAL(10,2) NOT NULL,
    used_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE SET NULL
);

-- Sample data for testing
-- Insert a test admin user
INSERT INTO users (username, password, first_name, last_name, email, role) 
VALUES ('admin', '$2y$10$examplehashedpassword', 'Admin', 'User', 'admin@example.com', 'admin');

-- Insert a test regular user
INSERT INTO users (username, password, first_name, last_name, email) 
VALUES ('user1', '$2y$10$examplehashedpassword', 'John', 'Doe', 'john@example.com');

-- Insert sample donations
INSERT INTO funds (amount, donor_id) VALUES 
(100.00, 1),
(50.00, 2),
(250.00, 1),
(75.50, 2);

-- Insert sample requests
INSERT INTO requests (user_id, item_name, quantity, description) VALUES 
(2, 'Blankets', 10, 'Need blankets for displaced families'),
(2, 'Water Bottles', 50, 'Clean drinking water for shelter'),
(1, 'First Aid Kits', 5, 'Medical supplies for first responders');

-- Insert sample fund usage (for fulfilled requests)
INSERT INTO fund_usage (request_id, amount_used) VALUES 
(1, 150.00),
(2, 75.50);