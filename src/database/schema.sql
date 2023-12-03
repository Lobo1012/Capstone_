-- DATABASE TABLES
SET time_zone = '+08:00';

-- This table stores information about the customers who use the venue reservation system.
CREATE TABLE customers (
  customer_id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(60) NOT NULL,
  last_name VARCHAR(60) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  phone VARCHAR(30) UNIQUE NOT NULL,
  photo VARCHAR(255) NOT NULL DEFAULT 'N/A',
  address VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'approver', 'department-head', 'outsider-renter') NOT NULL DEFAULT 'outsider-renter',
  status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  last_request DATETIME NULL,
  otp INT NULL,
  is_verified tinyint(1) NOT NULL DEFAULT 0
);

-- This table stores information about the department users who use the venue reservation system.
CREATE TABLE department_users ( 
  department_id INT AUTO_INCREMENT PRIMARY KEY, 
  first_name VARCHAR(60) NOT NULL, 
  last_name VARCHAR(60) NOT NULL, 
  email VARCHAR(100) UNIQUE NOT NULL, 
  phone VARCHAR(30) UNIQUE NOT NULL,
  photo VARCHAR(255) NOT NULL DEFAULT 'N/A',
  password VARCHAR(255) NOT NULL,
  department_name VARCHAR(255) NOT NULL,
  role ENUM('admin', 'approver', 'department-head', 'outsider-renter') NOT NULL DEFAULT 'department-head', 
  status ENUM('active', 'inactive', 'pending', 'rejected') NOT NULL DEFAULT 'active', 
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  last_request DATETIME NULL
);

CREATE TABLE notifications (
  notification_id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NULL,
  department_id INT NULL,
  notification_type VARCHAR(50) NOT NULL,
  notification_message TEXT NOT NULL,
  is_viewed TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE approver_notifications (
  notification_id INT AUTO_INCREMENT PRIMARY KEY,
  notification_type ENUM('customer request', 'department request') NOT NULL,
  notification_message TEXT NOT NULL,
  is_viewed TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admin_notifications (
  notification_id INT AUTO_INCREMENT PRIMARY KEY,
  notification_type VARCHAR(50) NOT NULL,
  notification_message TEXT NOT NULL,
  is_viewed TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS `password_reset_temp` (
  email varchar(250) NOT NULL,
  otp varchar(250) NOT NULL,
  expDate datetime NOT NULL
);

-- EVSU departments table
CREATE TABLE departments (
  dept_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  dept_name VARCHAR(100) UNIQUE NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- This table stores information about the department users who use the venue reservation system.
CREATE TABLE approvers ( 
  approver_id INT AUTO_INCREMENT PRIMARY KEY, 
  first_name VARCHAR(60) NOT NULL, 
  last_name VARCHAR(60) NOT NULL, 
  email VARCHAR(100) UNIQUE NOT NULL, 
  phone VARCHAR(30) UNIQUE NOT NULL,
  photo VARCHAR(255) NOT NULL DEFAULT 'N/A',
  password VARCHAR(255) NOT NULL, 
  role ENUM('admin', 'approver', 'department-head', 'outsider-renter') NOT NULL DEFAULT 'approver', 
  status ENUM('active', 'inactive', 'pending', 'rejected') NOT NULL DEFAULT 'active', 
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- This table stores information about the department users who use the venue reservation system.
CREATE TABLE admin (
  admin_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) UNIQUE NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  phone VARCHAR(30) UNIQUE NOT NULL,
  photo VARCHAR(255) NOT NULL DEFAULT 'N/A',
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'approver', 'department-head', 'outsider-renter') NOT NULL DEFAULT 'admin',
  status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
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
  event_duration VARCHAR(50) NOT NULL,
  venueTotal_fee DECIMAL(10,2),
  equipments VARCHAR(255) NOT NULL DEFAULT 'N/A',
  totalEquipmentFee DECIMAL(10,2) NULL,
  totalPaymentFee DECIMAL(10,2) NULL,
  status ENUM('pending', 'approved', 'rejected', 'cancelled','scheduled') NOT NULL DEFAULT 'pending',
  time_requested TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  time_approved TIMESTAMP NULL,
  time_rejected TIMESTAMP NULL,
  approve_token VARCHAR(50) NULL,
  approver_id INT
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
  equipments VARCHAR(255) NOT NULL DEFAULT 'N/A',
  status ENUM('pending', 'approved', 'rejected', 'cancelled','scheduled') NOT NULL DEFAULT 'pending',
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
  totalPaymentFee DECIMAL(10,2),
  paymentType ENUM('Cash', 'GCash', 'N/A') NOT NULL DEFAULT 'N/A',
  paymentStatus ENUM('Paid', 'Partially Paid', 'Unpaid', 'N/A', 'pending') NOT NULL DEFAULT 'N/A',
  status ENUM('pending','unscheduled','scheduled','cancelled', 'ongoing', 'ended') NOT NULL DEFAULT 'pending',
  payment_date TIMESTAMP NULL,
  -- transaction_id VARCHAR(50) UNIQUE, -- Adjust the length based on your requirements
  role ENUM('department-head', 'outsider-renter') NOT NULL,
  transaction_date TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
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
  role ENUM('department-head', 'outsider-renter') NOT NULL,
  status ENUM('unscheduled','scheduled','cancelled', 'ongoing', 'ended') NOT NULL DEFAULT 'scheduled',
  date_scheduled TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- This table stores information about the venues that are available for reservation.
CREATE TABLE venues (
  venue_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  venue_name VARCHAR(100) NOT NULL,
  price DECIMAL(10,2),
  description TEXT NULL,
  photo VARCHAR(255) NOT NULL DEFAULT 'N/A',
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
  name VARCHAR(100) UNIQUE NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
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

-- System page info
CREATE TABLE page (
  page_id int AUTO_INCREMENT PRIMARY KEY NOT NULL,
  brand VARCHAR(50) NOT NULL,
  title VARCHAR(50) NOT NULL,
  hero VARCHAR(100) NOT NULL,
  about TEXT NOT NULL,
  brand_photo VARCHAR(255) NOT NULL,
  about_photo_a VARCHAR(255) NOT NULL,
  about_photo_b VARCHAR(255) NOT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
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
ADD CONSTRAINT FK_CustomerBookingsRequestID
FOREIGN KEY (`customerRequest_id`) REFERENCES `customer_requests`(`request_id`);

ALTER TABLE `bookings`
ADD CONSTRAINT FK_DepartmentBookingsRequestID
FOREIGN KEY (`deptRequest_id`) REFERENCES `department_requests`(`request_id`);

ALTER TABLE `schedule`
ADD CONSTRAINT FK_BookingID
FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`booking_id`);

-- [ Admin Account ]
-- Username: admin
-- Password: Admin@1234

-- [ Admin Real Email ]
-- Email: evsueventvenuereservation@gmail.com
-- Password: EVSU@everdevsystem2023

-- Insert admin default account
INSERT INTO `admin` (`admin_id`, `username`, `email`, `phone`, `password`, `created_at`) 
VALUES (1, 'admin', 'evsueventvenuereservation@gmail.com', '09596959669', '$2y$12$6rXLZAVlHFA73vnWh380DeM5yeUnn7u1aOnqLkzwmg0XkaYHiJmmi', '2023-09-28 12:22:51');

-- Insert page default data.
INSERT INTO `page` (`page_id`, `brand`, `title`, `hero`, `about`, `brand_photo`, `about_photo_a`, `about_photo_b`, `updated_at`)
VALUES (1, 'EVRS', 'Book a Venue and Schedule efficiently', 'We are making landing page to make user friendly with good UX, This is test landing page only.', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Reiciendis ex doloribus placeat libero excepturi ad quas delectus suscipit iure quasi.', 'N/A', 'N/A', 'N/A', '2023-09-28 12:22:51');


-- Event Scheduler 
SET GLOBAL event_scheduler="ON";

-- Ongoing events
CREATE EVENT ongoing_events
ON SCHEDULE EVERY 1 MINUTE
DO
UPDATE `schedule` SET status = 'ongoing' WHERE event_started <= CURRENT_TIMESTAMP AND event_ended >= CURRENT_TIMESTAMP;

-- Ongoing bookings
CREATE EVENT ongoing_bookings
ON SCHEDULE EVERY 1 MINUTE
DO
UPDATE `bookings`
  SET status = 'ongoing'
  WHERE booking_id IN (
    SELECT booking_id
    FROM `schedule`
    WHERE status = 'ongoing'
  );

-- Ended events
CREATE EVENT ended_events
ON SCHEDULE EVERY 1 MINUTE
DO
UPDATE schedule
SET status = 'ended'
WHERE event_ended < CURRENT_TIMESTAMP;

-- Ended bookings
CREATE EVENT ended_bookings
ON SCHEDULE EVERY 1 MINUTE
DO
UPDATE `bookings`
  SET status = 'ended'
  WHERE booking_id IN (
    SELECT booking_id
    FROM `schedule`
    WHERE status = 'ended'
  );



