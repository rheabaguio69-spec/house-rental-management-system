-- MySQL schema for House Rental (with house_types and OTP)
CREATE DATABASE IF NOT EXISTS house_rental CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE house_rental;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS invoices;
DROP TABLE IF EXISTS tenants;
DROP TABLE IF EXISTS houses;
DROP TABLE IF EXISTS house_types;
DROP TABLE IF EXISTS password_resets;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','staff') DEFAULT 'admin',
  email VARCHAR(100),
  phone VARCHAR(20)
);

CREATE TABLE house_types (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) UNIQUE
);

CREATE TABLE houses (
  house_id INT AUTO_INCREMENT PRIMARY KEY,
  house_type VARCHAR(50) NOT NULL,
  status ENUM('available','occupied') DEFAULT 'available'
);

CREATE TABLE tenants (
  tenant_id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(50) NOT NULL,
  last_name VARCHAR(50) NOT NULL,
  email VARCHAR(100),
  phone VARCHAR(20),
  house_id INT NULL,
  registration_date DATE,
  FOREIGN KEY (house_id) REFERENCES houses(house_id) ON DELETE SET NULL
);

CREATE TABLE invoices (
  invoice_id INT AUTO_INCREMENT PRIMARY KEY,
  tenant_id INT NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  due_date DATE NOT NULL,
  status ENUM('unpaid','paid') DEFAULT 'unpaid',
  FOREIGN KEY (tenant_id) REFERENCES tenants(tenant_id) ON DELETE CASCADE
);

CREATE TABLE payments (
  payment_id INT AUTO_INCREMENT PRIMARY KEY,
  invoice_id INT NOT NULL,
  amount_paid DECIMAL(10,2) NOT NULL,
  payment_date DATE NOT NULL,
  FOREIGN KEY (invoice_id) REFERENCES invoices(invoice_id) ON DELETE CASCADE
);

CREATE TABLE password_resets (
  reset_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  otp_code VARCHAR(6) NOT NULL,
  expires_at DATETIME NOT NULL,
  used TINYINT(1) DEFAULT 0,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Seed admin user (username: admin, password: admin123)
INSERT INTO users(username, password, role, email, phone) VALUES
('admin', '$2y$10$1i7Wq6EVQwqvHfR2xwJ2Ue0m/6UoQJb2pZkWgEbfVf7yC9VjzeR3a', 'admin', 'admin@example.com', '09170000000');

-- Seed house types
INSERT INTO house_types(name) VALUES ('Studio'),('1BR'),('2BR');

-- Sample houses
INSERT INTO houses(house_type, status) VALUES
('Studio', 'available'),('1BR', 'available'),('2BR', 'available');

-- Sample tenant
INSERT INTO tenants(first_name,last_name,email,phone,house_id,registration_date) VALUES
('Juan','Dela Cruz','juan@example.com','09171234567',NULL, CURDATE());
