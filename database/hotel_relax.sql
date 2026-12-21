CREATE DATABASE IF NOT EXISTS hotel_relax CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hotel_relax;

CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(120) NOT NULL,
 username VARCHAR(50) NOT NULL UNIQUE,
 email VARCHAR(120) NULL UNIQUE,
 phone VARCHAR(25) NULL,
 password_hash VARCHAR(255) NULL,
 password VARCHAR(255) NULL,
 role ENUM('admin','receptionist','guest','housekeeping') NOT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS guests (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NULL,
 full_name VARCHAR(120) NOT NULL,
 email VARCHAR(120) NOT NULL,
 phone VARCHAR(25) NULL,
 nationality VARCHAR(80) NULL,
 national_id VARCHAR(80) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);
CREATE TABLE IF NOT EXISTS rooms (
 id INT AUTO_INCREMENT PRIMARY KEY,
 room_number VARCHAR(20) NOT NULL UNIQUE,
 room_type VARCHAR(80) NULL,
 floor_no VARCHAR(20) NULL,
 status VARCHAR(40) DEFAULT 'available',
 cleaning_status VARCHAR(40) DEFAULT 'clean',
 notes TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS bookings (
 id INT AUTO_INCREMENT PRIMARY KEY,
 guest_id INT NULL,
 room_id INT NULL,
 checkin_date DATE NULL,
 checkout_date DATE NULL,
 guests_count INT DEFAULT 1,
 total_price DECIMAL(10,2) DEFAULT 0,
 status VARCHAR(40) DEFAULT 'pending',
 details_json LONGTEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (guest_id) REFERENCES guests(id) ON DELETE SET NULL,
 FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE SET NULL
);
CREATE TABLE IF NOT EXISTS payments (
 id INT AUTO_INCREMENT PRIMARY KEY,
 booking_id INT NULL,
 amount DECIMAL(10,2) NOT NULL DEFAULT 0,
 payment_method VARCHAR(40) NULL,
 status VARCHAR(40) DEFAULT 'recorded',
 details_json LONGTEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS service_requests (
 id INT AUTO_INCREMENT PRIMARY KEY,
 guest_id INT NULL,
 booking_id VARCHAR(50) NULL,
 service_type VARCHAR(100) NULL,
 description TEXT NULL,
 status VARCHAR(40) DEFAULT 'pending',
 details_json LONGTEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS reviews (
 id INT AUTO_INCREMENT PRIMARY KEY,
 guest_id INT NULL,
 booking_id VARCHAR(50) NULL,
 rating TINYINT NULL,
 review_text TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS room_types (
 id INT AUTO_INCREMENT PRIMARY KEY,
 type_name VARCHAR(100) NOT NULL,
 base_price DECIMAL(10,2) DEFAULT 0,
 max_guests INT DEFAULT 1,
 description TEXT NULL,
 image_path VARCHAR(255) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS announcements (
 id INT AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(180) NOT NULL,
 content TEXT NOT NULL,
 valid_until DATE NULL,
 status VARCHAR(40) DEFAULT 'active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS pricing_rules (
 id INT AUTO_INCREMENT PRIMARY KEY,
 rule_name VARCHAR(150) NOT NULL,
 room_type_id INT NULL,
 start_date DATE NULL,
 end_date DATE NULL,
 price_per_night DECIMAL(10,2) DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS staff_profiles (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NULL,
 full_name VARCHAR(120) NOT NULL,
 role_name VARCHAR(50) NOT NULL,
 email VARCHAR(120) NULL,
 phone VARCHAR(25) NULL,
 is_active TINYINT(1) DEFAULT 1,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);
CREATE TABLE IF NOT EXISTS housekeeping_tasks (
 id INT AUTO_INCREMENT PRIMARY KEY,
 room_number VARCHAR(30) NULL,
 task_type VARCHAR(100) NULL,
 priority VARCHAR(30) NULL,
 scheduled_date DATE NULL,
 assigned_to VARCHAR(100) NULL,
 status VARCHAR(40) DEFAULT 'pending',
 details_json LONGTEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS maintenance_requests (
 id INT AUTO_INCREMENT PRIMARY KEY,
 room_id VARCHAR(30) NULL,
 severity VARCHAR(40) NULL,
 description TEXT NULL,
 status VARCHAR(40) DEFAULT 'pending',
 details_json LONGTEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS housekeeping_reports (
 id INT AUTO_INCREMENT PRIMARY KEY,
 report_date DATE NULL,
 tasks_assigned INT DEFAULT 0,
 completed_tasks INT DEFAULT 0,
 pending_tasks INT DEFAULT 0,
 rooms_ready INT DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- Role-specific activity tables: every submitted role form is stored here as JSON.
CREATE TABLE IF NOT EXISTS admin_records (
 id INT AUTO_INCREMENT PRIMARY KEY, form_name VARCHAR(180) NOT NULL, data_json LONGTEXT NOT NULL, submitted_by INT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS receptionist_records (
 id INT AUTO_INCREMENT PRIMARY KEY, form_name VARCHAR(180) NOT NULL, data_json LONGTEXT NOT NULL, submitted_by INT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS guest_records (
 id INT AUTO_INCREMENT PRIMARY KEY, form_name VARCHAR(180) NOT NULL, data_json LONGTEXT NOT NULL, submitted_by INT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS housekeeping_records (
 id INT AUTO_INCREMENT PRIMARY KEY, form_name VARCHAR(180) NOT NULL, data_json LONGTEXT NOT NULL, submitted_by INT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Demo staff accounts. These local-demo passwords are intentionally plain text.
-- Guest accounts are not seeded here; Guest signup continues to use password_hash().
INSERT INTO users (full_name, username, email, password_hash, password, role)
VALUES ('Hotel Administrator', 'admin', 'admin@hotelrelax.local', NULL, 'Admin@123', 'admin')
ON DUPLICATE KEY UPDATE full_name=VALUES(full_name), password_hash=NULL, password=VALUES(password), role=VALUES(role);

INSERT INTO users (full_name, username, email, password_hash, password, role)
VALUES ('Front Desk Receptionist', 'receptionist', 'receptionist@hotelrelax.local', NULL, 'Reception@123', 'receptionist')
ON DUPLICATE KEY UPDATE full_name=VALUES(full_name), password_hash=NULL, password=VALUES(password), role=VALUES(role);

INSERT INTO users (full_name, username, email, password_hash, password, role)
VALUES ('Housekeeping Staff', 'housekeeping', 'housekeeping@hotelrelax.local', NULL, 'House@123', 'housekeeping')
ON DUPLICATE KEY UPDATE full_name=VALUES(full_name), password_hash=NULL, password=VALUES(password), role=VALUES(role);
