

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO admin VALUES("1","admin","evsueventvenuereservation@gmail.com","09596959669","N/A","$2y$12$6rXLZAVlHFA73vnWh380DeM5yeUnn7u1aOnqLkzwmg0XkaYHiJmmi","admin","active","2023-09-28 12:22:51","2023-12-29 11:46:22");



CREATE TABLE `admin_notifications` (
  `notification_id` int(11) NOT NULL AUTO_INCREMENT,
  `notification_type` varchar(50) NOT NULL,
  `notification_message` text NOT NULL,
  `is_viewed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`notification_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




CREATE TABLE `approver_notifications` (
  `notification_id` int(11) NOT NULL AUTO_INCREMENT,
  `notification_type` varchar(50) NOT NULL,
  `notification_message` text NOT NULL,
  `is_viewed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`notification_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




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
  `book_ref_number` varchar(10) NOT NULL,
  `transaction_date` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`booking_id`),
  UNIQUE KEY `book_ref_number` (`book_ref_number`),
  KEY `FK_CustomerBookingsRequestID` (`customerRequest_id`),
  KEY `FK_DepartmentBookingsRequestID` (`deptRequest_id`),
  CONSTRAINT `FK_CustomerBookingsRequestID` FOREIGN KEY (`customerRequest_id`) REFERENCES `customer_requests` (`request_id`),
  CONSTRAINT `FK_DepartmentBookingsRequestID` FOREIGN KEY (`deptRequest_id`) REFERENCES `department_requests` (`request_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




CREATE TABLE `cashier_notifications` (
  `notification_id` int(11) NOT NULL AUTO_INCREMENT,
  `notification_type` varchar(50) NOT NULL,
  `notification_message` text NOT NULL,
  `is_viewed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`notification_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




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
  `approver` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`request_id`),
  KEY `FK_CustomerRequests` (`customer_id`),
  CONSTRAINT `FK_CustomerRequests` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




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
  `approver` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`request_id`),
  KEY `FK_DepartmentRequests` (`department_id`),
  CONSTRAINT `FK_DepartmentRequests` FOREIGN KEY (`department_id`) REFERENCES `department_users` (`department_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




CREATE TABLE `departments` (
  `dept_id` int(11) NOT NULL AUTO_INCREMENT,
  `dept_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`dept_id`),
  UNIQUE KEY `dept_name` (`dept_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




CREATE TABLE `equipments` (
  `equipment_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`equipment_id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




CREATE TABLE `eventtypes` (
  `eventType_id` int(11) NOT NULL AUTO_INCREMENT,
  `eventType_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`eventType_id`),
  UNIQUE KEY `eventType_name` (`eventType_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




CREATE TABLE `gcashpayment` (
  `payment_id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `reference_number` varchar(255) NOT NULL,
  `transaction_date` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`payment_id`),
  UNIQUE KEY `reference_number` (`reference_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




CREATE TABLE `history` (
  `history_id` int(11) NOT NULL AUTO_INCREMENT,
  `role` enum('Admin','Approver','Cashier','Department','Customer') NOT NULL,
  `message` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`history_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `notification_type` varchar(50) NOT NULL,
  `notification_message` text NOT NULL,
  `is_viewed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`notification_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO page VALUES("1","EVRS","Book a Venue and Schedule efficiently","We are making landing page to make user friendly with good UX, This is test landing page only.","Lorem ipsum dolor sit amet consectetur, adipisicing elit. Reiciendis ex doloribus placeat libero excepturi ad quas delectus suscipit iure quasi.","N/A","N/A","N/A","2023-09-28 12:22:51");



CREATE TABLE `password_reset_temp` (
  `email` varchar(250) NOT NULL,
  `otp` varchar(250) NOT NULL,
  `expDate` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


