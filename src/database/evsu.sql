-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 30, 2023 at 04:02 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `evsu_venue_reservation`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(60) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','approver','department-head','outsider-renter') NOT NULL DEFAULT 'admin',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `username`, `email`, `phone`, `password`, `role`, `status`, `created_at`) VALUES
(1, 'admin', 'adminemail@gmail.com', '09596959669', '$2y$12$ibWgcqjQTaeEswb8bbmljOJSwaNIYiu57QxvrHag7y2S50z4vidyK', 'admin', 'active', '2023-09-28 04:22:51');

-- --------------------------------------------------------

--
-- Table structure for table `approvers`
--

CREATE TABLE `approvers` (
  `approver_id` int(11) NOT NULL,
  `first_name` varchar(60) NOT NULL,
  `last_name` varchar(60) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','approver','department-head','outsider-renter') NOT NULL DEFAULT 'approver',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- --------------------------------------------------------

--
-- Table structure for table `archive_accounts`
--

CREATE TABLE `archive_accounts` (
  `account_id` int(11) NOT NULL,
  `account_type` enum('admin','customer','department_user','approver') NOT NULL,
  `username` varchar(100) NOT NULL DEFAULT 'N/A',
  `first_name` varchar(60) NOT NULL DEFAULT 'N/A',
  `last_name` varchar(60) NOT NULL DEFAULT 'N/A',
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `address` varchar(100) NOT NULL DEFAULT 'N/A',
  `password` varchar(255) NOT NULL,
  `department_name` varchar(100) NOT NULL DEFAULT 'N/A',
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `fees` float DEFAULT 0,
  `balance` float DEFAULT 0,
  `last_request` datetime DEFAULT NULL,
  `archived_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `archive_bookings`
--

CREATE TABLE `archive_bookings` (
  `booking_id` int(11) NOT NULL,
  `event_name` varchar(100) NOT NULL,
  `event_type` varchar(50) NOT NULL,
  `organization` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `venue_name` varchar(100) NOT NULL,
  `event_started` datetime NOT NULL,
  `event_ended` datetime DEFAULT NULL,
  `bookedBy` varchar(100) NOT NULL,
  `role` enum('department-head','outsider-renter') NOT NULL,
  `archived_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `customerRequest_id` int(11) DEFAULT NULL,
  `deptRequest_id` int(11) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `equipments` varchar(255) NOT NULL DEFAULT 'N/A',
  `totalEquipmentFee` decimal(10,2) DEFAULT NULL,
  `venueTotal_fee` decimal(10,2) DEFAULT NULL,
  `paymentType_id` int(11) DEFAULT NULL,
  `paymentStatus_id` int(11) DEFAULT NULL,
  `status` enum('pending','approved','rejected','cancelled','scheduled') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `first_name` varchar(60) NOT NULL,
  `last_name` varchar(60) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `address` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','approver','department-head','outsider-renter') NOT NULL DEFAULT 'outsider-renter',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `fees` float DEFAULT NULL,
  `balance` float DEFAULT NULL,
  `last_request` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- --------------------------------------------------------

--
-- Table structure for table `customer_bills`
--

CREATE TABLE `customer_bills` (
  `bill_id` int(11) NOT NULL,
  `request_id` int(11) DEFAULT NULL,
  `booking_id` int(11) DEFAULT NULL,
  `total` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `customer_requests`
--

CREATE TABLE `customer_requests` (
  `request_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `event_name` varchar(50) NOT NULL,
  `organization` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `event_type` varchar(50) NOT NULL,
  `venue_name` varchar(50) NOT NULL,
  `event_started` datetime NOT NULL,
  `event_ended` datetime DEFAULT NULL,
  `venueTotal_fee` decimal(10,2) DEFAULT NULL,
  `status` enum('pending','approved','rejected','cancelled','scheduled') NOT NULL DEFAULT 'pending',
  `time_requested` timestamp NOT NULL DEFAULT current_timestamp(),
  `time_approved` timestamp NULL DEFAULT NULL,
  `time_rejected` timestamp NULL DEFAULT NULL,
  `approve_token` varchar(50) DEFAULT NULL,
  `approver_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- --------------------------------------------------------

--
-- Table structure for table `department_requests`
--

CREATE TABLE `department_requests` (
  `request_id` int(11) NOT NULL,
  `department_id` int(11) DEFAULT NULL,
  `event_name` varchar(50) NOT NULL,
  `organization` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `event_type` varchar(50) NOT NULL,
  `venue_name` varchar(50) NOT NULL,
  `event_started` datetime NOT NULL,
  `event_ended` datetime DEFAULT NULL,
  `status` enum('pending','approved','rejected','cancelled','scheduled') NOT NULL DEFAULT 'pending',
  `time_requested` timestamp NOT NULL DEFAULT current_timestamp(),
  `time_approved` timestamp NULL DEFAULT NULL,
  `time_rejected` timestamp NULL DEFAULT NULL,
  `approve_token` varchar(50) DEFAULT NULL,
  `approver_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- --------------------------------------------------------

--
-- Table structure for table `department_users`
--

CREATE TABLE `department_users` (
  `department_id` int(11) NOT NULL,
  `first_name` varchar(60) NOT NULL,
  `last_name` varchar(60) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL,
  `department_name` varchar(255) NOT NULL,
  `role` enum('admin','approver','department-head','outsider-renter') NOT NULL DEFAULT 'department-head',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_request` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- --------------------------------------------------------

--
-- Table structure for table `equipments`
--

CREATE TABLE `equipments` (
  `equipment_id` int(11) NOT NULL,
  `equipment_name` varchar(100) NOT NULL,
  `image` varchar(250) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- --------------------------------------------------------

--
-- Table structure for table `eventtypes`
--

CREATE TABLE `eventtypes` (
  `eventType_id` int(11) NOT NULL,
  `eventType_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- --------------------------------------------------------

--
-- Table structure for table `payed_bills`
--

CREATE TABLE `payed_bills` (
  `billPay_id` int(11) NOT NULL,
  `bill_id_id` int(11) DEFAULT NULL,
  `paymentType_id` int(11) DEFAULT NULL,
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `payment_status`
--

CREATE TABLE `payment_status` (
  `paymentStatus_id` int(11) NOT NULL,
  `paymentStatus` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `payment_status`
--

INSERT INTO `payment_status` (`paymentStatus_id`, `paymentStatus`) VALUES
(1, 'Paid in full'),
(2, 'Partially paid'),
(3, 'Unpaid');

-- --------------------------------------------------------

--
-- Table structure for table `payment_types`
--

CREATE TABLE `payment_types` (
  `paymentType_id` int(11) NOT NULL,
  `paymentType` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `payment_types`
--

INSERT INTO `payment_types` (`paymentType_id`, `paymentType`) VALUES
(1, 'Cash'),
(2, 'GCash');

-- --------------------------------------------------------

--
-- Table structure for table `schedule`
--

CREATE TABLE `schedule` (
  `schedule_id` int(11) NOT NULL,
  `booking_id` int(11) DEFAULT NULL,
  `event_name` varchar(100) NOT NULL,
  `event_type` varchar(50) NOT NULL,
  `organization` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `venue_name` varchar(100) NOT NULL,
  `event_started` datetime NOT NULL,
  `event_ended` datetime NOT NULL,
  `bookedBy` varchar(100) NOT NULL,
  `role` enum('department-head','outsider-renter') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- --------------------------------------------------------

--
-- Table structure for table `venues`
--

CREATE TABLE `venues` (
  `venue_id` int(11) NOT NULL,
  `venue_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(250) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- Indexes for table `approvers`
--
ALTER TABLE `approvers`
  ADD PRIMARY KEY (`approver_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- Indexes for table `archive_accounts`
--
ALTER TABLE `archive_accounts`
  ADD PRIMARY KEY (`account_id`);

--
-- Indexes for table `archive_bookings`
--
ALTER TABLE `archive_bookings`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `FK_PaymentType` (`paymentType_id`),
  ADD KEY `FK_PaymentStatus` (`paymentStatus_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- Indexes for table `customer_bills`
--
ALTER TABLE `customer_bills`
  ADD PRIMARY KEY (`bill_id`);

--
-- Indexes for table `customer_requests`
--
ALTER TABLE `customer_requests`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `FK_CustomerRequests` (`customer_id`),
  ADD KEY `FK_CustomerApprovers` (`approver_id`);

--
-- Indexes for table `department_requests`
--
ALTER TABLE `department_requests`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `FK_DepartmentRequests` (`department_id`),
  ADD KEY `FK_DeptApprovers` (`approver_id`);

--
-- Indexes for table `department_users`
--
ALTER TABLE `department_users`
  ADD PRIMARY KEY (`department_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- Indexes for table `equipments`
--
ALTER TABLE `equipments`
  ADD PRIMARY KEY (`equipment_id`),
  ADD UNIQUE KEY `equipment_name` (`equipment_name`);

--
-- Indexes for table `eventtypes`
--
ALTER TABLE `eventtypes`
  ADD PRIMARY KEY (`eventType_id`),
  ADD UNIQUE KEY `eventType_name` (`eventType_name`);

--
-- Indexes for table `payed_bills`
--
ALTER TABLE `payed_bills`
  ADD PRIMARY KEY (`billPay_id`);

--
-- Indexes for table `payment_status`
--
ALTER TABLE `payment_status`
  ADD PRIMARY KEY (`paymentStatus_id`),
  ADD UNIQUE KEY `paymentStatus` (`paymentStatus`);

--
-- Indexes for table `payment_types`
--
ALTER TABLE `payment_types`
  ADD PRIMARY KEY (`paymentType_id`),
  ADD UNIQUE KEY `paymentType` (`paymentType`);

--
-- Indexes for table `schedule`
--
ALTER TABLE `schedule`
  ADD PRIMARY KEY (`schedule_id`),
  ADD KEY `FK_BookingID` (`booking_id`);

--
-- Indexes for table `venues`
--
ALTER TABLE `venues`
  ADD PRIMARY KEY (`venue_id`),
  ADD UNIQUE KEY `venue_name` (`venue_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `approvers`
--
ALTER TABLE `approvers`
  MODIFY `approver_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `archive_accounts`
--
ALTER TABLE `archive_accounts`
  MODIFY `account_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `archive_bookings`
--
ALTER TABLE `archive_bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customer_bills`
--
ALTER TABLE `customer_bills`
  MODIFY `bill_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_requests`
--
ALTER TABLE `customer_requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `department_requests`
--
ALTER TABLE `department_requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `department_users`
--
ALTER TABLE `department_users`
  MODIFY `department_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `equipments`
--
ALTER TABLE `equipments`
  MODIFY `equipment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `eventtypes`
--
ALTER TABLE `eventtypes`
  MODIFY `eventType_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `payed_bills`
--
ALTER TABLE `payed_bills`
  MODIFY `billPay_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_status`
--
ALTER TABLE `payment_status`
  MODIFY `paymentStatus_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `payment_types`
--
ALTER TABLE `payment_types`
  MODIFY `paymentType_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `schedule`
--
ALTER TABLE `schedule`
  MODIFY `schedule_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `venues`
--
ALTER TABLE `venues`
  MODIFY `venue_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `FK_DeptRequestID` FOREIGN KEY (`deptRequest_id`) REFERENCES `department_requests` (`request_id`),
  ADD CONSTRAINT `FK_PaymentStatus` FOREIGN KEY (`paymentStatus_id`) REFERENCES `payment_status` (`paymentStatus_id`),
  ADD CONSTRAINT `FK_PaymentType` FOREIGN KEY (`paymentType_id`) REFERENCES `payment_types` (`paymentType_id`),
  ADD CONSTRAINT `FK_customerRequestID` FOREIGN KEY (`customerRequest_id`) REFERENCES `customer_requests` (`request_id`);

--
-- Constraints for table `customer_requests`
--
ALTER TABLE `customer_requests`
  ADD CONSTRAINT `FK_CustomerApprovers` FOREIGN KEY (`approver_id`) REFERENCES `approvers` (`approver_id`),
  ADD CONSTRAINT `FK_CustomerRequests` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`);

--
-- Constraints for table `department_requests`
--
ALTER TABLE `department_requests`
  ADD CONSTRAINT `FK_DepartmentRequests` FOREIGN KEY (`department_id`) REFERENCES `department_users` (`department_id`),
  ADD CONSTRAINT `FK_DeptApprovers` FOREIGN KEY (`approver_id`) REFERENCES `approvers` (`approver_id`);

--
-- Constraints for table `schedule`
--
ALTER TABLE `schedule`
  ADD CONSTRAINT `FK_BookingID` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
