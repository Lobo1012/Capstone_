-- Database Tables

CREATE TABLE customers (
  customer_id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(60) NOT NULL,
  last_name VARCHAR(60) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  phone VARCHAR(30) UNIQUE NOT NULL,
  address VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'approver', 'department-head', 'outsider-renter') NOT NULL DEFAULT 'outsider-renter',
  status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE department_users ( 
  department_id INT AUTO_INCREMENT PRIMARY KEY, 
  first_name VARCHAR(60) NOT NULL, 
  last_name VARCHAR(60) NOT NULL, 
  email VARCHAR(100) UNIQUE NOT NULL, 
  phone VARCHAR(30) UNIQUE NOT NULL, 
  password VARCHAR(255) NOT NULL,
  department_name VARCHAR(255) NOT NULL, 
  role ENUM('admin', 'approver', 'department-head', 'outsider-renter') NOT NULL DEFAULT 'department-head', 
  status ENUM('active', 'inactive') NOT NULL DEFAULT 'active', created_at TIMESTAMP 
  );

CREATE TABLE approvers ( 
  approver_id INT AUTO_INCREMENT PRIMARY KEY, 
  first_name VARCHAR(60) NOT NULL, 
  last_name VARCHAR(60) NOT NULL, 
  email VARCHAR(100) UNIQUE NOT NULL, 
  phone VARCHAR(30) UNIQUE NOT NULL, 
  password VARCHAR(255) NOT NULL, 
  role ENUM('admin', 'approver', 'department-head', 'outsider-renter') NOT NULL DEFAULT 'approver', 
  status ENUM('active', 'inactive') NOT NULL DEFAULT 'active', created_at TIMESTAMP
);

CREATE TABLE admin (
  admin_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) UNIQUE NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  phone VARCHAR(30) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'approver', 'department-head', 'outsider-renter') NOT NULL DEFAULT 'admin',
  status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE customer_requests (
  request_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  customer_id INT,
  organization VARCHAR(100) NOT NULL,
  venue_name VARCHAR(50) NOT NULL,
  purpose VARCHAR(255) NOT NULL,
  status ENUM('pending', 'approved', 'rejected', 'cancelled') NOT NULL DEFAULT 'pending',
  time_requested TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  time_approved TIMESTAMP,
  time_rejected TIMESTAMP,
  approver_id INT
);

CREATE TABLE department_requests (
  request_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  department_id INT,
  organization VARCHAR(100) NOT NULL,
  venue_name VARCHAR(50) NOT NULL,
  purpose VARCHAR(255) NOT NULL,
  status ENUM('pending', 'approved', 'rejected', 'cancelled') NOT NULL DEFAULT 'pending',
  time_requested TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  time_approved TIMESTAMP,
  time_rejected TIMESTAMP,
  approver_id INT
);

CREATE TABLE bookings (
  booking_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  event_name VARCHAR(100) NOT NULL,
  organization VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  venue_name VARCHAR(100) NOT NULL,
  event_started DATETIME NOT NULL,
  event_ended DATETIME DEFAULT NULL
);

CREATE TABLE venues (
  venue_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  venue_name VARCHAR(100) UNIQUE NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Table Foreign Keys

ALTER TABLE `customer_requests`
ADD CONSTRAINT FK_CustomerRequests
FOREIGN KEY (`customer_id`) REFERENCES `customers`(`customer_id`);

ALTER TABLE `customer_requests`
ADD CONSTRAINT FK_CustomerApprovers
FOREIGN KEY (`approver_id`) REFERENCES `approvers`(`approver_id`);

ALTER TABLE `department_requests`
ADD CONSTRAINT FK_DepartmentRequests
FOREIGN KEY (`department_id`) REFERENCES `department_users`(`department_id`);

ALTER TABLE `department_requests`
ADD CONSTRAINT FK_DeptApprovers
FOREIGN KEY (`approver_id`) REFERENCES `approvers`(`approver_id`);