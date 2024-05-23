SET time_zone = '+08:00';

CREATE TABLE admin (
  admin_id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(60) NOT NULL, 
  middle_initial VARCHAR(10) NOT NULL, 
  last_name VARCHAR(60) NOT NULL, 
  username VARCHAR(60) UNIQUE NOT NULL,
  email VARCHAR(254) UNIQUE NOT NULL,
  phone VARCHAR(40) UNIQUE NOT NULL,
  photo VARCHAR(255) NOT NULL DEFAULT 'N/A',
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'operator') NOT NULL DEFAULT 'admin',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE cashiers ( 
  cashier_id INT AUTO_INCREMENT PRIMARY KEY, 
  first_name VARCHAR(60) NOT NULL, 
  last_name VARCHAR(60) NOT NULL, 
  email VARCHAR(254) UNIQUE NOT NULL, 
  phone VARCHAR(40) UNIQUE NOT NULL,
  photo VARCHAR(255) NOT NULL DEFAULT 'N/A',
  password VARCHAR(255) NOT NULL, 
  role ENUM('cashier') DEFAULT 'cashier',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE department_users ( 
  department_id INT AUTO_INCREMENT PRIMARY KEY, 
  first_name VARCHAR(60) NOT NULL, 
  last_name VARCHAR(60) NOT NULL, 
  email VARCHAR(254) UNIQUE NOT NULL, 
  phone VARCHAR(40) UNIQUE NOT NULL,
  photo VARCHAR(255) NOT NULL DEFAULT 'N/A',
  password VARCHAR(255) NOT NULL,
  department_name VARCHAR(100) NOT NULL,
  role ENUM('department-head') DEFAULT 'department-head', 
  last_request DATETIME NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE office_users ( 
  office_id INT AUTO_INCREMENT PRIMARY KEY, 
  first_name VARCHAR(60) NOT NULL, 
  last_name VARCHAR(60) NOT NULL, 
  email VARCHAR(254) UNIQUE NOT NULL, 
  phone VARCHAR(40) UNIQUE NOT NULL,
  photo VARCHAR(255) NOT NULL DEFAULT 'N/A',
  password VARCHAR(255) NOT NULL,
  office_name VARCHAR(100) NOT NULL,
  role ENUM('office-head') DEFAULT 'office-head', 
  last_request DATETIME NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE customers (
  customer_id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(60) NOT NULL,
  last_name VARCHAR(60) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  phone VARCHAR(40) UNIQUE NOT NULL,
  photo VARCHAR(255) NOT NULL DEFAULT 'N/A',
  address VARCHAR(150) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('outsider-renter') DEFAULT 'outsider-renter',
  last_request DATETIME NULL,
  otp INT NULL,
  is_verified tinyint(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE notifications (
  notification_id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NULL,
  department_id INT NULL,
  office_id INT NULL,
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

CREATE TABLE offices (
  office_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  office_name VARCHAR(100) UNIQUE NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE venues (
  venue_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  venue_name VARCHAR(255) NOT NULL,
  location VARCHAR(255) NOT NULL,
  contact VARCHAR(255) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  capacity VARCHAR(255) NOT NULL DEFAULT 'N/A',
  area VARCHAR(255) NOT NULL DEFAULT 'N/A',
  amenities VARCHAR(255) NOT NULL DEFAULT 'N/A',
  restrictions VARCHAR(255) NOT NULL DEFAULT 'N/A',
  description TEXT NULL,
  status VARCHAR(100) NOT NULL,
  main_photo VARCHAR(255) NOT NULL DEFAULT 'N/A',
  photo_1 VARCHAR(255) NOT NULL DEFAULT 'N/A',
  photo_2 VARCHAR(255) NOT NULL DEFAULT 'N/A',
  photo_3 VARCHAR(255) NOT NULL DEFAULT 'N/A',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE eventTypes (
  eventType_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  eventType_name VARCHAR(100) UNIQUE NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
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
  role ENUM('Admin', 'Approver', 'Cashier' ,'Department', 'Office', 'Customer') NOT NULL,
  message VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bookings (
  booking_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  customer_id INT NULL,
  department_id INT NULL,
  office_id INT NULL,
  event_name VARCHAR(50) NOT NULL,
  organization VARCHAR(100) NOT NULL DEFAULT 'N/A',
  description TEXT NOT NULL,
  event_type VARCHAR(50) NOT NULL,
  venue_name VARCHAR(50) NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  total_days INT NULL,
  event_duration VARCHAR(50) NOT NULL,
  headcount INT NULL,
  status ENUM('pending','unscheduled','scheduled','cancelled', 'ongoing', 'ended') NOT NULL,
  role ENUM('department-head', 'office-head', 'outsider-renter') NOT NULL,
  venueTotal_fee DECIMAL(10,2),
  totalPaymentFee DECIMAL(10,2),
  paymentType ENUM('Cash', 'GCash', 'N/A', 'Paypal', 'Maya') NOT NULL DEFAULT 'N/A',
  paymentStatus ENUM('paid', 'unpaid', 'N/A', 'pending', 'failed') NOT NULL DEFAULT 'N/A',
  payment_date TIMESTAMP NULL,
  book_ref_number VARCHAR(10) NOT NULL UNIQUE,
  qr_code VARCHAR(50) NOT NULL DEFAULT 'N/A',
  transaction_date TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP, 
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  preparation_time INT NULL,
  venue_id INT NULL
);

CREATE TABLE schedule (
  schedule_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  booking_id INT NULL,
  school_event_id INT NULL,
  event_name VARCHAR(50) NOT NULL,
  organization VARCHAR(100) NOT NULL DEFAULT 'N/A',
  description TEXT NOT NULL,
  event_type VARCHAR(50) NOT NULL,
  venue_name VARCHAR(50) NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  status ENUM('pending','unscheduled','scheduled','cancelled', 'ongoing', 'ended') NOT NULL,
  role ENUM('department-head', 'office-head','outsider-renter', 'school') NOT NULL,
  date_scheduled TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, 
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  preparation_time INT NULL
);

CREATE TABLE school_events (
  school_event_id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
  event_name VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  event_type VARCHAR(50) NOT NULL,
  venue_name VARCHAR(100) NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  total_days INT NULL,
  event_duration VARCHAR(50) NOT NULL,
  role ENUM('school') DEFAULT 'school',
  status ENUM('unscheduled','scheduled','cancelled', 'ongoing', 'ended') NOT NULL DEFAULT 'scheduled',
  book_ref_number VARCHAR(10) NOT NULL UNIQUE,
  date_scheduled TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  preparation_time INT NULL
);

CREATE TABLE terms_and_conditions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(100) NOT NULL,
  description TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, 
  last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

ALTER TABLE `bookings`
ADD CONSTRAINT FK_CustomerBookings
FOREIGN KEY (`customer_id`) REFERENCES `customers`(`customer_id`);

ALTER TABLE `bookings`
ADD CONSTRAINT FK_DepartmentBookings
FOREIGN KEY (`department_id`) REFERENCES `department_users`(`department_id`);

ALTER TABLE `bookings`
ADD CONSTRAINT FK_OfficeBookings
FOREIGN KEY (`office_id`) REFERENCES `office_users`(`office_id`);

ALTER TABLE `schedule`
ADD CONSTRAINT FK_BookingID
FOREIGN KEY (`booking_id`) REFERENCES `bookings`(`booking_id`);

ALTER TABLE `schedule`
ADD CONSTRAINT FK_SchoolEventID
FOREIGN KEY (`school_event_id`) REFERENCES `school_events`(`school_event_id`);

INSERT INTO `admin` (`admin_id`, `first_name`, `middle_initial`, `last_name`, `username`, `email`, `phone`, `password`) 
VALUES (1, 'Jude Alexes', 'M.', 'Ramas', 'admin', 'judealexes.ramas@evsu.edu.ph', '639224689057', '$2y$12$6rXLZAVlHFA73vnWh380DeM5yeUnn7u1aOnqLkzwmg0XkaYHiJmmi');

INSERT INTO `page` (`page_id`, `brand`, `title`, `hero`, `about`, `brand_photo`, `about_photo_a`, `about_photo_b`)
VALUES (1, 'Venue Booking', 'Book a Venue and Schedule efficiently', 'Streamline your event planning. Book spaces with ease and manage events efficiently.', "Say goodbye to booking chaos and hello to streamlined event planning! This system is your one-stop shop for securing the perfect space for any school activity or external event. Whether you're a department hosting a workshop, a club planning a fundraiser, or an external organization looking for a unique venue, we cater to all your needs. For school departments: Enjoy free and effortless booking through our user-friendly platform. Find available spaces, reserve instantly, and manage event details seamlessly. No more juggling phone calls or wading through emails; all the power is in your hands. For external event organizers: We offer a convenient and accessible booking experience with both online and walk-in options. Secure your desired space with our fast and secure GCash online payment gateway. Simply enter your GCash reference number and GCash transaction screenshots during checkout for verification. Enjoy a familiar and efficient process designed to make booking your event a breeze!", 'N/A', 'N/A', 'N/A');
