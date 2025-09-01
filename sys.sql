
-- Use the database
USE `disaster_network`;

-- Create the disaster_reports table with only the necessary fields
CREATE TABLE IF NOT EXISTS `disast_reports` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `disaster_type` varchar(20) NOT NULL,
  `reported_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;