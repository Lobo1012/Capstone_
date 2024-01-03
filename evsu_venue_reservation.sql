SET time_zone = '+08:00';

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
  notification_type VARCHAR(50) NOT NULL,
  notification_message TEXT NOT NULL,
  is_viewed TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE cashier_notifications (
  notification_id INT AUTO_INCREMENT PRIMARY KEY,
  notification_type VARCHAR(50) NOT NULL,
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
  id INT AUTO_INCREMENT PRIMARY KEY,
  email varchar(250) NOT NULL,
  otp varchar(250) NOT NULL,
  expDate datetime NOT NULL
);

CREATE TABLE departments (
  dept_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  dept_name VARCHAR(100) UNIQUE NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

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

CREATE TABLE cashiers ( 
  cashier_id INT AUTO_INCREMENT PRIMARY KEY, 
  first_name VARCHAR(60) NOT NULL, 
  last_name VARCHAR(60) NOT NULL, 
  email VARCHAR(100) UNIQUE NOT NULL, 
  phone VARCHAR(30) UNIQUE NOT NULL,
  photo VARCHAR(255) NOT NULL DEFAULT 'N/A',
  password VARCHAR(255) NOT NULL, 
  role ENUM('admin', 'approver', 'cashier', 'department-head', 'outsider-renter') NOT NULL DEFAULT 'cashier', 
  status ENUM('active', 'inactive', 'pending', 'rejected') NOT NULL DEFAULT 'active', 
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admin (
  admin_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) UNIQUE NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  phone VARCHAR(30) UNIQUE NOT NULL,
  photo VARCHAR(255) NOT NULL DEFAULT 'N/A',
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'approver', 'cashier', 'department-head', 'operator') NOT NULL DEFAULT 'admin',
  status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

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
  approver VARCHAR(50) NULL
);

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
  approver VARCHAR(50) NULL
);

CREATE TABLE bookings (
  booking_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  customerRequest_id INT  NULL,
  deptRequest_id INT  NULL,
  customer_id INT  NULL,
  department_id INT  NULL,
  totalPaymentFee DECIMAL(10,2),
  paymentType ENUM('Cash', 'GCash', 'N/A', 'Pay Later') NOT NULL DEFAULT 'N/A',
  paymentStatus ENUM('Paid', 'To be followed', 'Unpaid', 'N/A', 'pending', 'processing', 'unverified', 'failed') NOT NULL DEFAULT 'N/A',
  status ENUM('pending','unscheduled','scheduled','cancelled', 'ongoing', 'ended') NOT NULL DEFAULT 'pending',
  payment_date TIMESTAMP NULL,
  role ENUM('department-head', 'outsider-renter') NOT NULL,
  book_ref_number VARCHAR(10) NOT NULL UNIQUE,
  official_id INT NOT NULL DEFAULT 1,
  transaction_date TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE gcashPayment (
  payment_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  booking_id INT NOT NULL,
  customer_id INT NOT NULL,
  screenshot VARCHAR(255) NOT NULL DEFAULT 'N/A',
  reference_number VARCHAR(255) NOT NULL UNIQUE,
  transaction_date TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
);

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

CREATE TABLE venues (
  venue_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  venue_name VARCHAR(100) NOT NULL,
  address VARCHAR(100) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  price DECIMAL(10,2),
  description TEXT NULL,
  main_photo VARCHAR(255) NOT NULL DEFAULT 'N/A',
  photo_1 VARCHAR(255) NOT NULL DEFAULT 'N/A',
  photo_2 VARCHAR(255) NOT NULL DEFAULT 'N/A',
  photo_3 VARCHAR(255) NOT NULL DEFAULT 'N/A',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE eventTypes (
  eventType_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  eventType_name VARCHAR(100) UNIQUE NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE equipments (
  equipment_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  name VARCHAR(100) UNIQUE NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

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

CREATE TABLE page (
  page_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  brand VARCHAR(50) NOT NULL,
  title VARCHAR(50) NOT NULL,
  hero VARCHAR(100) NOT NULL,
  about TEXT NOT NULL,
  brand_photo VARCHAR(255) NOT NULL,
  about_photo_a VARCHAR(255) NOT NULL,
  about_photo_b VARCHAR(255) NOT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE history (
  history_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  role ENUM('Admin', 'Approver', 'Cashier' ,'Department', 'Customer') NOT NULL,
  message VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE gcash (
  gcash_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  gcash_number VARCHAR(30) UNIQUE NOT NULL,
  gcash_qr VARCHAR(255) NOT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE officials (
  official_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  igp VARCHAR(100) NOT NULL,
  campus_director VARCHAR(100) NOT NULL,
  recommending_approval VARCHAR(100) NOT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

ALTER TABLE `customer_requests`
ADD CONSTRAINT FK_CustomerRequests
FOREIGN KEY (`customer_id`) REFERENCES `customers`(`customer_id`);

ALTER TABLE `department_requests`
ADD CONSTRAINT FK_DepartmentRequests
FOREIGN KEY (`department_id`) REFERENCES `department_users`(`department_id`);

ALTER TABLE `bookings`
ADD CONSTRAINT FK_CustomerBookingsRequestID
FOREIGN KEY (`customerRequest_id`) REFERENCES `customer_requests`(`request_id`);

ALTER TABLE `bookings`
ADD CONSTRAINT FK_DepartmentBookingsRequestID
FOREIGN KEY (`deptRequest_id`) REFERENCES `department_requests`(`request_id`);

ALTER TABLE `schedule`
ADD CONSTRAINT FK_BookingID
FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`booking_id`);

INSERT INTO `admin` (`admin_id`, `username`, `email`, `phone`, `password`) 
VALUES (1, 'admin', 'evsueventvenuereservation@gmail.com', '09596959669', '$2y$12$6rXLZAVlHFA73vnWh380DeM5yeUnn7u1aOnqLkzwmg0XkaYHiJmmi');

INSERT INTO `page` (`page_id`, `brand`, `title`, `hero`, `about`, `brand_photo`, `about_photo_a`, `about_photo_b`)
VALUES (1, 'EVRS', 'Book a Venue and Schedule efficiently', 'Streamline your event planning. Book spaces with ease and manage events efficiently.', "Say goodbye to booking chaos and hello to streamlined event planning! This system is your one-stop shop for securing the perfect space for any school activity or external event. Whether you're a department hosting a workshop, a club planning a fundraiser, or an external organization looking for a unique venue, we cater to all your needs. For school departments: Enjoy free and effortless booking through our user-friendly platform. Find available spaces, reserve instantly, and manage event details seamlessly. No more juggling phone calls or wading through emails; all the power is in your hands. For external event organizers: We offer a convenient and accessible booking experience with both online and walk-in options. Secure your desired space with our fast and secure GCash online payment gateway. Simply enter your GCash reference number and GCash transaction screenshots during checkout for verification. Enjoy a familiar and efficient process designed to make booking your event a breeze!", 'N/A', 'N/A', 'N/A');

INSERT INTO `gcash` (gcash_id, gcash_number, gcash_qr)
VALUES (1, '09619602740', '65901c053e86c.jpg');

INSERT INTO `officials` (official_id, igp, campus_director, recommending_approval)
VALUES (1, 'Engr. JUDE ALEXES M. RAMAS, Ph.D.', 'DR. JEFFREY V. OCAY', 'DR. RUSTICO B. BADILLA, MAEd');

SET GLOBAL event_scheduler="ON";

CREATE EVENT ongoing_events
ON SCHEDULE EVERY 1 MINUTE
DO
UPDATE `schedule` SET status = 'ongoing' WHERE event_started <= CURRENT_TIMESTAMP AND event_ended >= CURRENT_TIMESTAMP;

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

CREATE EVENT ended_events
ON SCHEDULE EVERY 1 MINUTE
DO
UPDATE schedule
SET status = 'ended'
WHERE event_ended < CURRENT_TIMESTAMP;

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



