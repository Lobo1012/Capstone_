-- DATABASE TABLES

-- This table stores information about the customers who use the venue reservation system.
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
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  fees float,
  balance float,
  last_request DATETIME NULL
);

-- This table stores information about the department users who use the venue reservation system.
CREATE TABLE department_users ( 
  department_id INT AUTO_INCREMENT PRIMARY KEY, 
  first_name VARCHAR(60) NOT NULL, 
  last_name VARCHAR(60) NOT NULL, 
  email VARCHAR(100) UNIQUE NOT NULL, 
  phone VARCHAR(30) UNIQUE NOT NULL, 
  password VARCHAR(255) NOT NULL,
  department_name VARCHAR(255) NOT NULL,
  role ENUM('admin', 'approver', 'department-head', 'outsider-renter') NOT NULL DEFAULT 'department-head', 
  status ENUM('active', 'inactive') NOT NULL DEFAULT 'active', 
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  last_request DATETIME NULL
);

-- This table stores information about the department users who use the venue reservation system.
CREATE TABLE approvers ( 
  approver_id INT AUTO_INCREMENT PRIMARY KEY, 
  first_name VARCHAR(60) NOT NULL, 
  last_name VARCHAR(60) NOT NULL, 
  email VARCHAR(100) UNIQUE NOT NULL, 
  phone VARCHAR(30) UNIQUE NOT NULL, 
  password VARCHAR(255) NOT NULL, 
  role ENUM('admin', 'approver', 'department-head', 'outsider-renter') NOT NULL DEFAULT 'approver', 
  status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP
);

-- This table stores information about the department users who use the venue reservation system.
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

-- This table stores information about the venue reservation requests made by customers.
CREATE TABLE customer_requests (
  request_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  customer_id INT,
  event_name VARCHAR(50) NOT NULL,
  organization VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  event_type VARCHAR(50) NOT NULL,
  venue_name VARCHAR(50) NOT NULL,
  event_started DATETIME NOT NULL,
  event_ended DATETIME DEFAULT NULL,
  venueTotal_fee DECIMAL(10,2),
  status ENUM('pending', 'approved', 'rejected', 'cancelled') NOT NULL DEFAULT 'pending',
  time_requested TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  time_approved TIMESTAMP NULL,
  time_rejected TIMESTAMP NULL,
  approve_token VARCHAR(50) NULL,
  approver_id INT
);

-- This table stores information about the confirmed venue reservations.
CREATE TABLE bookings (
  booking_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  customerRequest_id INT  NULL,
  deptRequest_id INT  NULL,
  customer_id INT  NULL,
  department_id INT  NULL,
  equipments VARCHAR(255) NOT NULL DEFAULT 'N/A',
  totalEquipmentFee DECIMAL(10,2) NULL,
  totalPaymetFee DECIMAL(10,2) NULL,
  paymentType_id INT NULL,
  paymentStatus_id INT NULL,
  bookingStatus_id INT NULL
);
-- This table stores information about the venue reservation requests made by departments.
CREATE TABLE department_requests (
  request_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  department_id INT,
  event_name VARCHAR(50) NOT NULL,
  organization VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  event_type VARCHAR(50) NOT NULL,
  venue_name VARCHAR(50) NOT NULL,
  event_started DATETIME NOT NULL,
  event_ended DATETIME DEFAULT NULL,
  status ENUM('pending', 'approved', 'rejected', 'cancelled') NOT NULL DEFAULT 'pending',
  time_requested TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  time_approved TIMESTAMP NULL,
  time_rejected TIMESTAMP NULL,
  approve_token VARCHAR(50) NULL,
  approver_id INT
);

-- This table stores information about the confirmed venue reservations.
CREATE TABLE schedule (
  schedule_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  booking_id INT,
  event_name VARCHAR(100) NOT NULL,
  event_type VARCHAR(50) NOT NULL,
  organization VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  venue_name VARCHAR(100) NOT NULL,
  event_started DATETIME NOT NULL,
  event_ended DATETIME NOT NULL,
  bookedBy VARCHAR(100) NOT NULL,
  role ENUM('department-head', 'outsider-renter') NOT NULL
);

-- This table stores information about the confirmed venue reservations.
CREATE TABLE customer_bills (
  bill_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  request_id INT,
  booking_id INT,
  total float
);

-- This table stores information about the bills that have been paid by customers.
CREATE TABLE payed_bills (
  billPay_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  bill_id_id INT,
  paymentType_id INT,
  payment_date TIMESTAMP
);

-- This table stores information about the venues that are available for reservation.
CREATE TABLE venues (
  venue_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  venue_name VARCHAR(100) UNIQUE NOT NULL,
  description TEXT,
  image VARCHAR(250),
  price DECIMAL(10,2),
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- This table stores information about the different types of events that can be held at the venues.
CREATE TABLE eventTypes (
  eventType_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  eventType_name VARCHAR(100) UNIQUE NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- This table stores information about the different types of equipment that can be rented for events.
CREATE TABLE equipments (
  equipment_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  equipment_name VARCHAR(100) UNIQUE NOT NULL,
  image VARCHAR(250),
  price DECIMAL(10,2),
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Archive accounts
CREATE TABLE archive_accounts (
  account_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  account_type ENUM('admin', 'customer', 'department_user', 'approver') NOT NULL,
  username VARCHAR(100) NOT NULL DEFAULT 'N/A',
  first_name VARCHAR(60) NOT NULL DEFAULT 'N/A',
  last_name VARCHAR(60) NOT NULL DEFAULT 'N/A',
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  address VARCHAR(100) NOT NULL DEFAULT 'N/A',
  password VARCHAR(255) NOT NULL,
  department_name VARCHAR(100) NOT NULL DEFAULT 'N/A',
  status ENUM('active', 'inactive') NOT NULL DEFAULT 'inactive',
  fees float NULL DEFAULT 0,
  balance float NULL DEFAULT 0,
  last_request DATETIME NULL,
  archived_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Archive Bookings
CREATE TABLE archive_bookings (
  booking_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  event_name VARCHAR(100) NOT NULL,
  event_type VARCHAR(50) NOT NULL,
  organization VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  venue_name VARCHAR(100) NOT NULL,
  event_started DATETIME NOT NULL,
  event_ended DATETIME DEFAULT NULL,
  bookedBy VARCHAR(100) NOT NULL,
  role ENUM('department-head', 'outsider-renter') NOT NULL,
  archived_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- This table stores information about the different payment types that customers can use to pay their bills.
CREATE TABLE payment_types (
  paymentType_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  paymentType VARCHAR(100) UNIQUE NOT NULL
);

CREATE TABLE payment_status (
  paymentStatus_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  paymentStatus VARCHAR(100) UNIQUE NOT NULL
);

CREATE TABLE booking_status (
  bookingStatus_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  bookingStatus VARCHAR(100) UNIQUE NOT NULL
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

ALTER TABLE `bookings`
ADD CONSTRAINT FK_PaymentType
FOREIGN KEY (`paymentType_id`) REFERENCES `payment_types`(`paymentType_id`);

ALTER TABLE `bookings`
ADD CONSTRAINT FK_PaymentStatus
FOREIGN KEY (`paymentStatus_id`) REFERENCES `payment_status`(`paymentStatus_id`);

ALTER TABLE `bookings`
ADD CONSTRAINT FK_BookingStatus
FOREIGN KEY (`bookingStatus_id`) REFERENCES `booking_status`(`bookingStatus_id`);

ALTER TABLE `bookings`
ADD CONSTRAINT FK_DeptRequestID
FOREIGN KEY (`deptRequest_id`) REFERENCES `department_requests`(`request_id`);

ALTER TABLE `bookings`
ADD CONSTRAINT FK_customerRequestID
FOREIGN KEY (`customerRequest_id`) REFERENCES `customer_requests`(`request_id`);


ALTER TABLE `schedule`
ADD CONSTRAINT FK_BookingID
FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`booking_id`);


-- Admin Account --
-- Username: admin
-- Password: Admin.2023

INSERT INTO `admin` (`admin_id`, `username`, `email`, `phone`, `password`, `created_at`) VALUES
(1, 'admin', 'adminemail@gmail.com', '09596959669', '$2y$12$ibWgcqjQTaeEswb8bbmljOJSwaNIYiu57QxvrHag7y2S50z4vidyK', '2023-09-28 12:22:51');


INSERT INTO `payment_types` (`paymentType`)
VALUES 
('Cash'),
('GCash');

INSERT INTO `payment_status` (`paymentStatus`)
VALUES ('Paid in full'),
('Partially paid'),
('Unpaid');

INSERT INTO `booking_status` (`bookingStatus`)
VALUES ('Confirmed'),
('In Progress'),
('Completed');

