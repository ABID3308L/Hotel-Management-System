-- Run this file ONCE if hotel_relax database was imported before the plain-text staff password update.
USE hotel_relax;

ALTER TABLE users MODIFY COLUMN password_hash VARCHAR(255) NULL;
ALTER TABLE users ADD COLUMN password VARCHAR(255) NULL;

INSERT INTO users (full_name, username, email, password_hash, password, role)
VALUES ('Hotel Administrator', 'admin', 'admin@hotelrelax.local', NULL, 'Admin@123', 'admin')
ON DUPLICATE KEY UPDATE full_name=VALUES(full_name), password_hash=NULL, password=VALUES(password), role=VALUES(role);

INSERT INTO users (full_name, username, email, password_hash, password, role)
VALUES ('Front Desk Receptionist', 'receptionist', 'receptionist@hotelrelax.local', NULL, 'Reception@123', 'receptionist')
ON DUPLICATE KEY UPDATE full_name=VALUES(full_name), password_hash=NULL, password=VALUES(password), role=VALUES(role);

INSERT INTO users (full_name, username, email, password_hash, password, role)
VALUES ('Housekeeping Staff', 'housekeeping', 'housekeeping@hotelrelax.local', NULL, 'House@123', 'housekeeping')
ON DUPLICATE KEY UPDATE full_name=VALUES(full_name), password_hash=NULL, password=VALUES(password), role=VALUES(role);
