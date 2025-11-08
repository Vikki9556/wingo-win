-- Live Data Selling Database Schema
-- Create Database
CREATE DATABASE IF NOT EXISTS live_data_selling;
USE live_data_selling;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    balance DECIMAL(10, 2) DEFAULT 0.00,
    total_earnings DECIMAL(10, 2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sessions Table
CREATE TABLE IF NOT EXISTS sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    session_id VARCHAR(20) UNIQUE NOT NULL,
    rate_per_mb DECIMAL(10, 2) NOT NULL,
    speed_mbs DECIMAL(10, 2) NOT NULL,
    target_mb DECIMAL(10, 2) NOT NULL,
    data_sold DECIMAL(10, 2) DEFAULT 0.00,
    earnings DECIMAL(10, 2) DEFAULT 0.00,
    progress DECIMAL(5, 2) DEFAULT 0.00,
    status ENUM('running', 'paused', 'stopped', 'completed') DEFAULT 'stopped',
    start_time TIMESTAMP NULL,
    end_time TIMESTAMP NULL,
    elapsed_time INT DEFAULT 0,
    update_interval INT DEFAULT 250,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Transactions Table
CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    session_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    data_mb DECIMAL(10, 2) NOT NULL,
    transaction_type ENUM('earning', 'withdrawal') DEFAULT 'earning',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE CASCADE
);

-- Insert Demo User
INSERT INTO users (username, email, password, balance) 
VALUES ('demo', 'demo@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0.00);
-- Password is 'password' (hashed with bcrypt)
