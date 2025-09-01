-- Database creation
CREATE DATABASE IF NOT EXISTS disaster_network;
USE disaster_network;

-- Table creation with reporter authentication fields
CREATE TABLE IF NOT EXISTS missing_persons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    age INT,
    gender VARCHAR(20),
    last_seen_location VARCHAR(255) NOT NULL,
    last_seen_date DATE NOT NULL,
    description TEXT,
    contact_name VARCHAR(100) NOT NULL,
    contact_phone VARCHAR(20) NOT NULL,
    contact_relation VARCHAR(50) NOT NULL,
    photo_path VARCHAR(255),
    status ENUM('missing', 'found') DEFAULT 'missing',
    reported_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reporter_email VARCHAR(100) NOT NULL,
    verification_code VARCHAR(32) NOT NULL,
    is_verified BOOLEAN DEFAULT FALSE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;