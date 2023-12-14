

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(60) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `photo` varchar(255) NOT NULL DEFAULT 'N/A',
  `password` varchar(255) NOT NULL,
  `role` enum('admin','approver','cashier','department-head','operator') NOT NULL DEFAULT 'admin',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`admin_id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `phone` (`phone`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

INSERT INTO admin VALUES("1","admin","evsueventvenuereservation@gmail.com","09596959669","N/A","$2y$12$6rXLZAVlHFA73vnWh380DeM5yeUnn7u1aOnqLkzwmg0XkaYHiJmmi","admin","active","2023-09-28 12:22:51","2023-12-12 23:21:00");



CREATE TABLE `admin_notifications` (
  `notification_id` int(11) NOT NULL AUTO_INCREMENT,
  `notification_type` varchar(50) NOT NULL,
  `notification_message` text NOT NULL,
  `is_viewed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`notification_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4;

INSERT INTO admin_notifications VALUES("1","cashier account","New cashier account has been registered.","0","2023-12-13 07:49:37");
INSERT INTO admin_notifications VALUES("2","approver account","New approver account has been registered.","0","2023-12-13 07:50:23");
INSERT INTO admin_notifications VALUES("3","department account","New department account request has been registered.","0","2023-12-13 07:51:04");
INSERT INTO admin_notifications VALUES("4","customer account","New customer account has been registered.","0","2023-12-13 07:52:58");
INSERT INTO admin_notifications VALUES("5","customer request","New event reservation request from Benn Saludaga.","0","2023-12-13 07:55:10");
INSERT INTO admin_notifications VALUES("6","customer request","A reservation request from Benn Saludaga has been approved by Main Approver.","0","2023-12-13 07:58:36");
INSERT INTO admin_notifications VALUES("7","customer booking","New booking has been added from Benn Saludaga.","0","2023-12-13 07:59:48");
INSERT INTO admin_notifications VALUES("8","customer booking","Benn Saludaga Selected GCash payment for his/her booking.","0","2023-12-13 08:02:01");



CREATE TABLE `approver_notifications` (
  `notification_id` int(11) NOT NULL AUTO_INCREMENT,
  `notification_type` enum('customer request','department request') NOT NULL,
  `notification_message` text NOT NULL,
  `is_viewed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`notification_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

INSERT INTO approver_notifications VALUES("1","customer request","New event reservation request from Benn Saludaga.","1","2023-12-13 07:55:10");



CREATE TABLE `approvers` (
  `approver_id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(60) NOT NULL,
  `last_name` varchar(60) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `photo` varchar(255) NOT NULL DEFAULT 'N/A',
  `password` varchar(255) NOT NULL,
  `role` enum('admin','approver','department-head','outsider-renter') NOT NULL DEFAULT 'approver',
  `status` enum('active','inactive','pending','rejected') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`approver_id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `phone` (`phone`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

INSERT INTO approvers VALUES("1","Main","Approver","james@evsu.edu.ph","09459658996","N/A","$2y$12$sKPs7EMuoM7Hxb7wmLMqiO8E.L6zcFdcFMIGRRWmV2VAR3VrCSi56","approver","active","2023-12-13 07:50:23");



CREATE TABLE `archive_bookings` (
  `booking_id` int(11) NOT NULL AUTO_INCREMENT,
  `event_name` varchar(100) NOT NULL,
  `event_type` varchar(50) NOT NULL,
  `organization` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `venue_name` varchar(100) NOT NULL,
  `event_started` datetime NOT NULL,
  `event_ended` datetime DEFAULT NULL,
  `bookedBy` varchar(100) NOT NULL,
  `role` enum('department-head','outsider-renter') NOT NULL,
  `archived_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`booking_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;




CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL AUTO_INCREMENT,
  `customerRequest_id` int(11) DEFAULT NULL,
  `deptRequest_id` int(11) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `totalPaymentFee` decimal(10,2) DEFAULT NULL,
  `paymentType` enum('Cash','GCash','N/A') NOT NULL DEFAULT 'N/A',
  `paymentStatus` enum('Paid','Partially Paid','Unpaid','N/A','pending','processing','unverified','failed') NOT NULL DEFAULT 'N/A',
  `status` enum('pending','unscheduled','scheduled','cancelled','ongoing','ended') NOT NULL DEFAULT 'pending',
  `payment_date` timestamp NULL DEFAULT NULL,
  `role` enum('department-head','outsider-renter') NOT NULL,
  `transaction_date` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`booking_id`),
  KEY `FK_CustomerBookingsRequestID` (`customerRequest_id`),
  KEY `FK_DepartmentBookingsRequestID` (`deptRequest_id`),
  CONSTRAINT `FK_CustomerBookingsRequestID` FOREIGN KEY (`customerRequest_id`) REFERENCES `customer_requests` (`request_id`),
  CONSTRAINT `FK_DepartmentBookingsRequestID` FOREIGN KEY (`deptRequest_id`) REFERENCES `department_requests` (`request_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

INSERT INTO bookings VALUES("1","1","","1","","3100.00","GCash","Paid","scheduled","","outsider-renter","2023-12-13 07:59:48");



CREATE TABLE `cashier_notifications` (
  `notification_id` int(11) NOT NULL AUTO_INCREMENT,
  `notification_type` varchar(100) NOT NULL,
  `notification_message` text NOT NULL,
  `is_viewed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`notification_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

INSERT INTO cashier_notifications VALUES("3","customer payment","Benn Saludaga Updated his/her GCash Reference Number.","0","2023-12-13 12:36:31");



CREATE TABLE `cashiers` (
  `cashier_id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(60) NOT NULL,
  `last_name` varchar(60) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `photo` varchar(255) NOT NULL DEFAULT 'N/A',
  `password` varchar(255) NOT NULL,
  `role` enum('admin','approver','cashier','department-head','outsider-renter') NOT NULL DEFAULT 'cashier',
  `status` enum('active','inactive','pending','rejected') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`cashier_id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `phone` (`phone`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

INSERT INTO cashiers VALUES("1","Main","Cashier","cashier@evsu.edu.ph","09195948559","N/A","$2y$12$OMLNTKryLDyg00XWjmyjJOWwQm4ORLTI1p7tPaSKkmmqtRs5FYLDa","cashier","active","2023-12-13 07:49:37");



CREATE TABLE `customer_requests` (
  `request_id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) DEFAULT NULL,
  `event_name` varchar(50) NOT NULL,
  `organization` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `event_type` varchar(50) NOT NULL,
  `venue_name` varchar(50) NOT NULL,
  `event_started` datetime NOT NULL,
  `event_ended` datetime DEFAULT NULL,
  `event_duration` varchar(50) NOT NULL,
  `venueTotal_fee` decimal(10,2) DEFAULT NULL,
  `equipments` varchar(255) NOT NULL DEFAULT 'N/A',
  `totalEquipmentFee` decimal(10,2) DEFAULT NULL,
  `totalPaymentFee` decimal(10,2) DEFAULT NULL,
  `status` enum('pending','approved','rejected','cancelled','scheduled') NOT NULL DEFAULT 'pending',
  `time_requested` timestamp NOT NULL DEFAULT current_timestamp(),
  `time_approved` timestamp NULL DEFAULT NULL,
  `time_rejected` timestamp NULL DEFAULT NULL,
  `approve_token` varchar(50) DEFAULT NULL,
  `approver_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`request_id`),
  KEY `FK_CustomerRequests` (`customer_id`),
  KEY `FK_CustomerApprovers` (`approver_id`),
  CONSTRAINT `FK_CustomerApprovers` FOREIGN KEY (`approver_id`) REFERENCES `approvers` (`approver_id`),
  CONSTRAINT `FK_CustomerRequests` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

INSERT INTO customer_requests VALUES("1","1","Acquaintance","IT Org.","This is a sample description only.","Team Building","Covered court (Day-Time)","2023-12-20 06:00:00","2023-12-20 16:00:00","10.00","2000.00","Sound System,Lightings,Sport Equipments","1100.00","3100.00","approved","2023-12-13 07:55:10","2023-12-13 00:58:31","","","1");



CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(60) NOT NULL,
  `last_name` varchar(60) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `photo` varchar(255) NOT NULL DEFAULT 'N/A',
  `address` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','approver','department-head','outsider-renter') NOT NULL DEFAULT 'outsider-renter',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_request` datetime DEFAULT NULL,
  `otp` int(11) DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`customer_id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `phone` (`phone`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

INSERT INTO customers VALUES("1","Benn","Saludaga","kevzkie213@gmail.com","09456325658","N/A","punta ormoc city","$2y$12$Lq5Ryj6IpWYMafE75P8YHOsEdpYXN2e0p7RBnYOTlXyciAe05b/4i","outsider-renter","active","2023-12-13 07:52:58","2023-12-13 07:55:10","","1");



CREATE TABLE `department_requests` (
  `request_id` int(11) NOT NULL AUTO_INCREMENT,
  `department_id` int(11) DEFAULT NULL,
  `event_name` varchar(50) NOT NULL,
  `organization` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `event_type` varchar(50) NOT NULL,
  `venue_name` varchar(50) NOT NULL,
  `event_started` datetime NOT NULL,
  `event_ended` datetime DEFAULT NULL,
  `equipments` varchar(255) NOT NULL DEFAULT 'N/A',
  `status` enum('pending','approved','rejected','cancelled','scheduled') NOT NULL DEFAULT 'pending',
  `time_requested` timestamp NOT NULL DEFAULT current_timestamp(),
  `time_approved` timestamp NULL DEFAULT NULL,
  `time_rejected` timestamp NULL DEFAULT NULL,
  `approve_token` varchar(50) DEFAULT NULL,
  `approver_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`request_id`),
  KEY `FK_DepartmentRequests` (`department_id`),
  KEY `FK_DeptApprovers` (`approver_id`),
  CONSTRAINT `FK_DepartmentRequests` FOREIGN KEY (`department_id`) REFERENCES `department_users` (`department_id`),
  CONSTRAINT `FK_DeptApprovers` FOREIGN KEY (`approver_id`) REFERENCES `approvers` (`approver_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;




CREATE TABLE `department_users` (
  `department_id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(60) NOT NULL,
  `last_name` varchar(60) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `photo` varchar(255) NOT NULL DEFAULT 'N/A',
  `password` varchar(255) NOT NULL,
  `department_name` varchar(255) NOT NULL,
  `role` enum('admin','approver','department-head','outsider-renter') NOT NULL DEFAULT 'department-head',
  `status` enum('active','inactive','pending','rejected') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_request` datetime DEFAULT NULL,
  PRIMARY KEY (`department_id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `phone` (`phone`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

INSERT INTO department_users VALUES("1","Kevin","Saludaga","kevin.saludaga@evsu.edu.ph","09125463569","N/A","$2y$12$ZwpUHxJtvdRYr/QpB2X3xOFUCirBa2BlPP4rzuqPPyoXHK0z1knVe","Computer Studies","department-head","active","2023-12-13 07:51:04","");



CREATE TABLE `departments` (
  `dept_id` int(11) NOT NULL AUTO_INCREMENT,
  `dept_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`dept_id`),
  UNIQUE KEY `dept_name` (`dept_name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

INSERT INTO departments VALUES("1","Computer Studies","2023-12-13 07:44:21","2023-12-13 07:44:21");
INSERT INTO departments VALUES("2","Technology ","2023-12-13 07:44:30","2023-12-13 07:44:30");
INSERT INTO departments VALUES("3","Engineering","2023-12-13 07:44:42","2023-12-13 07:44:42");



CREATE TABLE `equipments` (
  `equipment_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`equipment_id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

INSERT INTO equipments VALUES("1","Sound System","400.00","2023-12-13 07:48:34");
INSERT INTO equipments VALUES("2","Lightings","200.00","2023-12-13 07:48:44");
INSERT INTO equipments VALUES("3","Sport Equipments","500.00","2023-12-13 07:48:55");



CREATE TABLE `eventtypes` (
  `eventType_id` int(11) NOT NULL AUTO_INCREMENT,
  `eventType_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`eventType_id`),
  UNIQUE KEY `eventType_name` (`eventType_name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;

INSERT INTO eventtypes VALUES("1","Orientation","2023-12-13 07:43:47");
INSERT INTO eventtypes VALUES("2","Team Building","2023-12-13 07:43:53");
INSERT INTO eventtypes VALUES("3","Sport","2023-12-13 07:43:59");
INSERT INTO eventtypes VALUES("4","Convention","2023-12-13 07:44:06");



CREATE TABLE `gcashpayment` (
  `payment_id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `reference_number` varchar(255) NOT NULL,
  `transaction_date` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`payment_id`),
  UNIQUE KEY `reference_number` (`reference_number`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

INSERT INTO gcashpayment VALUES("1","1","1","7004355678539","2023-12-13 08:02:01");



CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `notification_type` varchar(50) NOT NULL,
  `notification_message` text NOT NULL,
  `is_viewed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`notification_id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4;

INSERT INTO notifications VALUES("17","1","","Booking payment status set to Processing","We apologize for any inconvenience this may cause. If you have any questions or concerns, please don't hesitate to contact us.","0","2023-12-14 10:12:30");
INSERT INTO notifications VALUES("18","1","","Your Booking has been scheduled!","Please download and print the Contract PDF in 'My Bookings' page.","0","2023-12-14 10:45:23");



CREATE TABLE `page` (
  `page_id` int(11) NOT NULL AUTO_INCREMENT,
  `brand` varchar(50) NOT NULL,
  `title` varchar(50) NOT NULL,
  `hero` varchar(100) NOT NULL,
  `about` text NOT NULL,
  `brand_photo` varchar(255) NOT NULL,
  `about_photo_a` varchar(255) NOT NULL,
  `about_photo_b` varchar(255) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`page_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

INSERT INTO page VALUES("1","EVRS","Book a Venue and Schedule efficiently","We are making landing page to make user friendly with good UX, This is test landing page only.","Lorem ipsum dolor sit amet consectetur, adipisicing elit. Reiciendis ex doloribus placeat libero excepturi ad quas delectus suscipit iure quasi.","N/A","N/A","N/A","2023-09-28 12:22:51");



CREATE TABLE `password_reset_temp` (
  `email` varchar(250) NOT NULL,
  `otp` varchar(250) NOT NULL,
  `expDate` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;




CREATE TABLE `schedule` (
  `schedule_id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) DEFAULT NULL,
  `event_name` varchar(100) NOT NULL,
  `event_type` varchar(50) NOT NULL,
  `organization` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `venue_name` varchar(100) NOT NULL,
  `event_started` datetime NOT NULL,
  `event_ended` datetime NOT NULL,
  `bookedBy` varchar(100) NOT NULL,
  `role` enum('department-head','outsider-renter') NOT NULL,
  `status` enum('unscheduled','scheduled','cancelled','ongoing','ended') NOT NULL DEFAULT 'scheduled',
  `date_scheduled` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`schedule_id`),
  KEY `FK_BookingID` (`booking_id`),
  CONSTRAINT `FK_BookingID` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

INSERT INTO schedule VALUES("1","1","Acquaintance","Team Building","IT Org.","This is a sample description only.","Covered court (Day-Time)","2023-12-20 06:00:00","2023-12-20 16:00:00","Benn Saludaga","outsider-renter","scheduled","2023-12-13 08:02:01");



CREATE TABLE `venues` (
  `venue_id` int(11) NOT NULL AUTO_INCREMENT,
  `venue_name` varchar(100) NOT NULL,
  `address` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `main_photo` varchar(255) NOT NULL DEFAULT 'N/A',
  `photo_1` varchar(255) NOT NULL DEFAULT 'N/A',
  `photo_2` varchar(255) NOT NULL DEFAULT 'N/A',
  `photo_3` varchar(255) NOT NULL DEFAULT 'N/A',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`venue_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;

INSERT INTO venues VALUES("1","Covered court (Day-Time)","Punta, Ormoc City","09456975122","200.00","This venue is available from 6 AM to 5 PM","65787be17610d.jpg","65787be176efe.jpg","65787be179364.jpg","65787be179d1c.jpg","2023-12-12 23:27:29");
INSERT INTO venues VALUES("2","Function Hall","Punta, Ormoc City","09154625669","200.00","This venue is available from 6 AM to 5 PM.","6578f137de304.jpg","6578f137e2b1c.jpg","6578f137e3712.jpg","6578f137e5c16.jpg","2023-12-13 07:48:07");

