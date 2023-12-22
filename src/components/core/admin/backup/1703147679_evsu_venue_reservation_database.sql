

CREATE TABLE `admin` (
  `admin_id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(60) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `photo` varchar(255) NOT NULL DEFAULT 'N/A',
  `password` varchar(255) NOT NULL,
  `role` enum('admin','approver','cashier','department-head','operator') NOT NULL DEFAULT 'admin',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`admin_id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `phone` (`phone`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO admin VALUES("1","admin","evsueventvenuereservation@gmail.com","09596959669","N/A","$2y$12$6rXLZAVlHFA73vnWh380DeM5yeUnn7u1aOnqLkzwmg0XkaYHiJmmi","admin","active","2023-09-28 12:22:51","2023-12-20 11:56:35");
INSERT INTO admin VALUES("2","Evergreen","evergreen@evsu.edu.ph","09513666254","N/A","$2y$12$jT4QKmwyW7rkUmI9w5afFe54i6fk.H84neg.jA9JgsmaPVW3k4qXC","admin","active","2023-12-21 16:13:51","2023-12-21 16:13:51");



CREATE TABLE `admin_notifications` (
  `notification_id` int NOT NULL AUTO_INCREMENT,
  `notification_type` varchar(50) NOT NULL,
  `notification_message` text NOT NULL,
  `is_viewed` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`notification_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO admin_notifications VALUES("1","department account","New department account request has been registered.","1","2023-12-20 13:57:12");
INSERT INTO admin_notifications VALUES("2","admin account","New admin account has been registered.","1","2023-12-21 16:13:51");



CREATE TABLE `approver_notifications` (
  `notification_id` int NOT NULL AUTO_INCREMENT,
  `notification_type` varchar(50) NOT NULL,
  `notification_message` text NOT NULL,
  `is_viewed` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`notification_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;




CREATE TABLE `approvers` (
  `approver_id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(60) NOT NULL,
  `last_name` varchar(60) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `photo` varchar(255) NOT NULL DEFAULT 'N/A',
  `password` varchar(255) NOT NULL,
  `role` enum('admin','approver','department-head','outsider-renter') NOT NULL DEFAULT 'approver',
  `status` enum('active','inactive','pending','rejected') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`approver_id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `phone` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;




CREATE TABLE `archive_bookings` (
  `booking_id` int NOT NULL AUTO_INCREMENT,
  `event_name` varchar(100) NOT NULL,
  `event_type` varchar(50) NOT NULL,
  `organization` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `venue_name` varchar(100) NOT NULL,
  `event_started` datetime NOT NULL,
  `event_ended` datetime DEFAULT NULL,
  `bookedBy` varchar(100) NOT NULL,
  `role` enum('department-head','outsider-renter') NOT NULL,
  `archived_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`booking_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;




CREATE TABLE `bookings` (
  `booking_id` int NOT NULL AUTO_INCREMENT,
  `customerRequest_id` int DEFAULT NULL,
  `deptRequest_id` int DEFAULT NULL,
  `customer_id` int DEFAULT NULL,
  `department_id` int DEFAULT NULL,
  `totalPaymentFee` decimal(10,2) DEFAULT NULL,
  `paymentType` enum('Cash','GCash','N/A') NOT NULL DEFAULT 'N/A',
  `paymentStatus` enum('Paid','Partially Paid','Unpaid','N/A','pending','processing','unverified','failed') NOT NULL DEFAULT 'N/A',
  `status` enum('pending','unscheduled','scheduled','cancelled','ongoing','ended') NOT NULL DEFAULT 'pending',
  `payment_date` timestamp NULL DEFAULT NULL,
  `role` enum('department-head','outsider-renter') NOT NULL,
  `transaction_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`booking_id`),
  KEY `FK_CustomerBookingsRequestID` (`customerRequest_id`),
  KEY `FK_DepartmentBookingsRequestID` (`deptRequest_id`),
  CONSTRAINT `FK_CustomerBookingsRequestID` FOREIGN KEY (`customerRequest_id`) REFERENCES `customer_requests` (`request_id`),
  CONSTRAINT `FK_DepartmentBookingsRequestID` FOREIGN KEY (`deptRequest_id`) REFERENCES `department_requests` (`request_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;




CREATE TABLE `cashier_notifications` (
  `notification_id` int NOT NULL AUTO_INCREMENT,
  `notification_type` varchar(50) NOT NULL,
  `notification_message` text NOT NULL,
  `is_viewed` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`notification_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;




CREATE TABLE `cashiers` (
  `cashier_id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(60) NOT NULL,
  `last_name` varchar(60) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `photo` varchar(255) NOT NULL DEFAULT 'N/A',
  `password` varchar(255) NOT NULL,
  `role` enum('admin','approver','cashier','department-head','outsider-renter') NOT NULL DEFAULT 'cashier',
  `status` enum('active','inactive','pending','rejected') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`cashier_id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `phone` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;




CREATE TABLE `customer_requests` (
  `request_id` int NOT NULL AUTO_INCREMENT,
  `customer_id` int DEFAULT NULL,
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
  `time_requested` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `time_approved` timestamp NULL DEFAULT NULL,
  `time_rejected` timestamp NULL DEFAULT NULL,
  `approve_token` varchar(50) DEFAULT NULL,
  `approver_id` int DEFAULT NULL,
  PRIMARY KEY (`request_id`),
  KEY `FK_CustomerRequests` (`customer_id`),
  KEY `FK_CustomerApprovers` (`approver_id`),
  CONSTRAINT `FK_CustomerApprovers` FOREIGN KEY (`approver_id`) REFERENCES `approvers` (`approver_id`),
  CONSTRAINT `FK_CustomerRequests` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;




CREATE TABLE `customers` (
  `customer_id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(60) NOT NULL,
  `last_name` varchar(60) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `photo` varchar(255) NOT NULL DEFAULT 'N/A',
  `address` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','approver','department-head','outsider-renter') NOT NULL DEFAULT 'outsider-renter',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `last_request` datetime DEFAULT NULL,
  `otp` int DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`customer_id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `phone` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;




CREATE TABLE `department_requests` (
  `request_id` int NOT NULL AUTO_INCREMENT,
  `department_id` int DEFAULT NULL,
  `event_name` varchar(50) NOT NULL,
  `organization` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `event_type` varchar(50) NOT NULL,
  `venue_name` varchar(50) NOT NULL,
  `event_started` datetime NOT NULL,
  `event_ended` datetime DEFAULT NULL,
  `equipments` varchar(255) NOT NULL DEFAULT 'N/A',
  `status` enum('pending','approved','rejected','cancelled','scheduled') NOT NULL DEFAULT 'pending',
  `time_requested` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `time_approved` timestamp NULL DEFAULT NULL,
  `time_rejected` timestamp NULL DEFAULT NULL,
  `approve_token` varchar(50) DEFAULT NULL,
  `approver_id` int DEFAULT NULL,
  PRIMARY KEY (`request_id`),
  KEY `FK_DepartmentRequests` (`department_id`),
  KEY `FK_DeptApprovers` (`approver_id`),
  CONSTRAINT `FK_DepartmentRequests` FOREIGN KEY (`department_id`) REFERENCES `department_users` (`department_id`),
  CONSTRAINT `FK_DeptApprovers` FOREIGN KEY (`approver_id`) REFERENCES `approvers` (`approver_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;




CREATE TABLE `department_users` (
  `department_id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(60) NOT NULL,
  `last_name` varchar(60) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `photo` varchar(255) NOT NULL DEFAULT 'N/A',
  `password` varchar(255) NOT NULL,
  `department_name` varchar(255) NOT NULL,
  `role` enum('admin','approver','department-head','outsider-renter') NOT NULL DEFAULT 'department-head',
  `status` enum('active','inactive','pending','rejected') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `last_request` datetime DEFAULT NULL,
  PRIMARY KEY (`department_id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `phone` (`phone`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO department_users VALUES("1","Allester","Corton","allester.corton@evsu.edu.ph","09513666254","N/A","$2y$12$Y4EqiTABJSIw3Y5DM/gVaOrhxh0wCFHBvnZHcJF3pZ7Op76CcqxRu","Computer Studies","department-head","active","2023-12-20 13:57:12","");



CREATE TABLE `departments` (
  `dept_id` int NOT NULL AUTO_INCREMENT,
  `dept_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`dept_id`),
  UNIQUE KEY `dept_name` (`dept_name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO departments VALUES("1","Computer Studies","2023-12-20 13:24:29","2023-12-20 13:24:29");
INSERT INTO departments VALUES("2","Engineering","2023-12-20 13:24:34","2023-12-20 13:24:34");
INSERT INTO departments VALUES("3","Education","2023-12-20 13:24:38","2023-12-20 13:24:38");



CREATE TABLE `equipments` (
  `equipment_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`equipment_id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO equipments VALUES("1","Chairs","200.00","2023-12-20 13:38:10");
INSERT INTO equipments VALUES("2","Lightings","1200.00","2023-12-20 13:38:20");
INSERT INTO equipments VALUES("3","Sound System","2000.00","2023-12-20 13:38:29");



CREATE TABLE `eventtypes` (
  `eventType_id` int NOT NULL AUTO_INCREMENT,
  `eventType_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`eventType_id`),
  UNIQUE KEY `eventType_name` (`eventType_name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO eventtypes VALUES("1","Sports","2023-12-20 13:23:52");
INSERT INTO eventtypes VALUES("2","Conference","2023-12-20 13:24:02");
INSERT INTO eventtypes VALUES("3","Intramurals","2023-12-20 13:24:07");
INSERT INTO eventtypes VALUES("4","Weddings","2023-12-20 13:24:19");



CREATE TABLE `gcashpayment` (
  `payment_id` int NOT NULL AUTO_INCREMENT,
  `booking_id` int NOT NULL,
  `customer_id` int NOT NULL,
  `reference_number` varchar(255) NOT NULL,
  `transaction_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`payment_id`),
  UNIQUE KEY `reference_number` (`reference_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;




CREATE TABLE `history` (
  `history_id` int NOT NULL AUTO_INCREMENT,
  `role` enum('Admin','Approver','Cashier','Department','Customer') NOT NULL,
  `message` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`history_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO history VALUES("1","Admin","New admin account registered.","2023-12-21 16:13:51");



CREATE TABLE `notifications` (
  `notification_id` int NOT NULL AUTO_INCREMENT,
  `customer_id` int DEFAULT NULL,
  `department_id` int DEFAULT NULL,
  `notification_type` varchar(50) NOT NULL,
  `notification_message` text NOT NULL,
  `is_viewed` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`notification_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;




CREATE TABLE `page` (
  `page_id` int NOT NULL AUTO_INCREMENT,
  `brand` varchar(50) NOT NULL,
  `title` varchar(50) NOT NULL,
  `hero` varchar(100) NOT NULL,
  `about` text NOT NULL,
  `brand_photo` varchar(255) NOT NULL,
  `about_photo_a` varchar(255) NOT NULL,
  `about_photo_b` varchar(255) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`page_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO page VALUES("1","EVRS","EVSU Venue Reservations","EVSU Venues: Seamless online booking for your next event!","EVSU Venue Reservations is committed to providing a transparent and reliable experience for everyone. Our platform displays clear pricing information, detailed venue descriptions, and real-time availability. We're also dedicated to ensuring a smooth booking process, from initial inquiry to event completion.

We believe that access to space fosters collaboration, creativity, and connection. EVSU Venue Reservations is more than just a booking platform – it's a bridge between people and possibilities. So, whether you're a student planning a club meeting, a local business hosting a workshop, or a family gathering for a special occasion, let us help you find your perfect space.

Start exploring today and discover why EVSU Venue Reservations is your gateway to unforgettable events and meaningful connections.","6582a5541a2a8.jpg","N/A","N/A","2023-12-20 16:30:58");



CREATE TABLE `password_reset_temp` (
  `email` varchar(250) NOT NULL,
  `otp` varchar(250) NOT NULL,
  `expDate` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;




CREATE TABLE `schedule` (
  `schedule_id` int NOT NULL AUTO_INCREMENT,
  `booking_id` int DEFAULT NULL,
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
  `date_scheduled` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`schedule_id`),
  KEY `FK_BookingID` (`booking_id`),
  CONSTRAINT `FK_BookingID` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;




CREATE TABLE `venues` (
  `venue_id` int NOT NULL AUTO_INCREMENT,
  `venue_name` varchar(100) NOT NULL,
  `address` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `description` text,
  `main_photo` varchar(255) NOT NULL DEFAULT 'N/A',
  `photo_1` varchar(255) NOT NULL DEFAULT 'N/A',
  `photo_2` varchar(255) NOT NULL DEFAULT 'N/A',
  `photo_3` varchar(255) NOT NULL DEFAULT 'N/A',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`venue_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO venues VALUES("1","Basketball Court (day time)","Osmeña St, Ormoc, Leyte","09513666254","200.00","Only available from 6:00 AM to 5:00 PM.","65827b9a8229a.jpg","65827b9a83b82.jpg","65827b9a8451a.jpg","65827b9a84ef9.jpg","2023-12-20 13:28:58");
INSERT INTO venues VALUES("2","Formula 1","Monza, Italy","09222397111","50000.00","Temple of Speed.","6582a2ba4ce71.jpg","6582a2ba4e5b6.jpg","6582a2ba4f270.jpg","6582a2ba4fd48.jpg","2023-12-20 16:15:54");

