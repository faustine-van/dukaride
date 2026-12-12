-- DukaRide database schema
-- Import this file in phpMyAdmin (Import tab) or run it in the SQL tab.

CREATE DATABASE IF NOT EXISTS dukaRideDb CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE dukaRideDb;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('merchant', 'rider') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- rider_id = NULL means "Any Available Rider" (open job)
CREATE TABLE IF NOT EXISTS jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    merchant_id INT NOT NULL,
    rider_id INT DEFAULT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    address VARCHAR(255) NOT NULL,
    item_description VARCHAR(255) NOT NULL,
    cod_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    cod_collected TINYINT(1) NOT NULL DEFAULT 0,
    status ENUM('Pending', 'Picked Up', 'On the Way', 'Delivered') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (merchant_id) REFERENCES users(id),
    FOREIGN KEY (rider_id) REFERENCES users(id)
);
