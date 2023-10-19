-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Oct 19, 2023 at 10:52 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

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
  `id` int(11) NOT NULL,
  `username` varchar(60) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `email`, `phone`, `password`, `created_at`) VALUES
(1, 'admin', 'adminemail@gmail.com', '09596959669', '$2y$12$ibWgcqjQTaeEswb8bbmljOJSwaNIYiu57QxvrHag7y2S50z4vidyK', '2023-09-28 12:22:51');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `approvers`
--

INSERT INTO `approvers` (`approver_id`, `first_name`, `last_name`, `email`, `phone`, `password`, `role`, `status`, `created_at`) VALUES
(1, 'Approver', 'First', 'approver@evsu.edu.ph', '09195969449', 'Approver.2023', 'approver', 'active', '2023-10-15 02:14:12'),
(2, 'Kevin', 'Saludaga', 'saludaga@evsu.edu.ph', '09491959669', '$2y$12$d85sXJAZhMmKuH6ox6bFMOlMsCrXEWd59ZO26IMHP3mOata.9rsXa', 'approver', 'active', '2023-10-15 11:19:20'),
(3, 'james', 'lee', 'james@gmail.com', '09159689559', '$2y$12$sO.9BFvliZSJJFlYpHeGMunJzvYjNwWA9FV1z8sPQTxLhiSH4gT.O', 'approver', 'active', '2023-10-17 10:26:58'),
(4, 'Michael', 'Lobo', 'lobo@evsu.edu.ph', '09123456789', '$2y$12$T6d3eSXEHC0Z6z0lauXq/eoBEGMbGqaanEHlrCA89/L3pJS7XImd2', 'approver', 'active', '2023-10-18 11:31:31'),
(5, 'adhad', 'sajsvhas', 'test@gmail.com', '09987654321', '$2y$12$aB6vlRoGFXJH9Ws3k02IGuuINumrPIQFgzSw7bw2dK0eLtcLoZGmm', 'approver', 'active', '2023-10-18 14:53:10');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `event_name` varchar(100) NOT NULL,
  `organization` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `venue_name` varchar(100) NOT NULL,
  `event_started` datetime NOT NULL,
  `event_ended` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `event_name`, `organization`, `description`, `venue_name`, `event_started`, `event_ended`) VALUES
(1, 'IT Days', 'IT Org', 'asdasdasdsa', 'Basketball Court', '2023-10-07 08:13:00', '2023-10-08 16:13:00'),
(2, 'assa', 'sasa', 'zxzx', 'Covered Court', '2023-10-20 22:13:00', '2023-10-28 22:13:00'),
(3, 'ddsds', 'sddsd', 'dsdsds', 'Basketball Court', '2023-10-19 09:45:00', '2023-10-20 09:46:00'),
(4, 'xzxz', 'zczcz', 'czczc', 'Function Hall', '2023-10-19 00:54:00', '2023-10-20 09:54:00'),
(5, 'Test', 'dshdsjd', 'hvhj', 'Covered Court', '2023-10-19 12:00:00', '2023-10-20 00:00:00'),
(6, 'Hello', 'World', 'bnvbnv', 'Basketball Court', '2023-10-19 12:00:00', '2023-10-20 00:00:00'),
(7, 'Eesa', 'NSAs', 'HAslasjalsjaxxmzbxzmxbz', 'Basketball Court', '2023-10-19 12:00:00', '2023-10-20 00:00:00');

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
  `password` varchar(255) NOT NULL,
  `profile` varchar(255) DEFAULT NULL,
  `role` enum('admin','approver','department-head','outsider-renter') NOT NULL DEFAULT 'outsider-renter',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `first_name`, `last_name`, `email`, `phone`, `password`, `profile`, `role`, `status`, `created_at`) VALUES
(3, 'Kevin', 'Saludaga', 'kevin@gmail.com', '09456989559', '$2y$12$dlFlxXxm9fNLTe4KnmE.NevEGq3G8CuWt0XxWKN8vzO8cQGnQT.Wa', NULL, 'outsider-renter', 'active', '2023-10-14 10:01:46'),
(5, 'Allester', 'Corton', 'corton@gmail.com', '09495869229', '$2y$12$efj1yhWBrp3bSp3wpJzPKO91MkOtE70UexVbXEY7SOnqSZI6mbyMa', NULL, 'outsider-renter', 'active', '2023-10-14 13:06:15'),
(6, 'james', 'Kyut', 'james@gmail.com', '09259635996', '$2y$12$.1H5HB10aBf0U61VFj7aHuOpWz8rpILps1tOHxBIvR9LepG4zKB7W', NULL, 'outsider-renter', 'active', '2023-10-17 10:31:17'),
(7, 'Marvin', 'Condes', 'condes@gmail.com', '09492959668', '$2y$12$/uMzqN2o1uVjqAF83mWijOD92xMOT9bCPwP9dKG2yFGa3RX7oNyVS', NULL, 'outsider-renter', 'active', '2023-10-18 03:05:23'),
(8, 'Michael', 'Lobo', 'denniscate143@gmail.com', '09123456789', '$2y$12$TH0HLvP03j3087Do/djLSe83j4kw6hJKSV93AA4DXy3Yi5v/vgu2.', NULL, 'outsider-renter', 'active', '2023-10-18 03:11:55'),
(9, 'Michael', 'Lobo', 'denniskate143@gmail.com', '09098765432', '$2y$12$NvtDRPWe8Nhpotkqvp0pb.7jHnMhzmMLcMNQAiNrA5mxeQH7KXV4S', NULL, 'outsider-renter', 'active', '2023-10-18 14:10:14');

-- --------------------------------------------------------

--
-- Table structure for table `customer_requests`
--

CREATE TABLE `customer_requests` (
  `request_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `organization` varchar(100) NOT NULL,
  `venue_name` varchar(50) NOT NULL,
  `purpose` varchar(255) NOT NULL,
  `status` enum('pending','approved','rejected','cancelled') NOT NULL DEFAULT 'pending',
  `time_requested` timestamp NOT NULL DEFAULT current_timestamp(),
  `time_approved` timestamp NULL DEFAULT NULL,
  `time_rejected` timestamp NULL DEFAULT NULL,
  `approver_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_requests`
--

INSERT INTO `customer_requests` (`request_id`, `customer_id`, `organization`, `venue_name`, `purpose`, `status`, `time_requested`, `time_approved`, `time_rejected`, `approver_id`) VALUES
(1, 3, 'LGBT', 'Covered Court', 'Acquaintance', 'pending', '2023-10-17 11:09:41', NULL, NULL, NULL),
(2, 3, 'Test', 'Function Halls', 'Test', 'pending', '2023-10-17 13:37:28', NULL, NULL, NULL),
(3, 6, 'Test2', 'Basketball Court', 'Test purpose', 'pending', '2023-10-18 06:55:04', NULL, NULL, NULL),
(4, 9, 'jkhdzd', 'Function Hall', 'dsdsds', 'pending', '2023-10-18 14:12:37', NULL, NULL, NULL),
(5, 9, 'ssds', 'Function Hall', 'dsds', 'pending', '2023-10-18 15:24:39', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `deleted_users`
--

CREATE TABLE `deleted_users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(60) NOT NULL,
  `last_name` varchar(60) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL,
  `deleted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `department_requests`
--

CREATE TABLE `department_requests` (
  `request_id` int(11) NOT NULL,
  `department_id` int(11) DEFAULT NULL,
  `organization` varchar(100) NOT NULL,
  `venue_name` varchar(50) NOT NULL,
  `purpose` varchar(255) NOT NULL,
  `status` enum('pending','approved','rejected','cancelled') NOT NULL DEFAULT 'pending',
  `time_requested` timestamp NOT NULL DEFAULT current_timestamp(),
  `time_approved` timestamp NULL DEFAULT NULL,
  `time_rejected` timestamp NULL DEFAULT NULL,
  `approver_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `department_requests`
--

INSERT INTO `department_requests` (`request_id`, `department_id`, `organization`, `venue_name`, `purpose`, `status`, `time_requested`, `time_approved`, `time_rejected`, `approver_id`) VALUES
(1, 4, 'Units', 'Covered Court', 'I.T Days', 'pending', '2023-10-17 13:39:57', NULL, NULL, NULL);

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
  `role` enum('admin','approver','department-head','outsider-renter') DEFAULT 'department-head',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `department_users`
--

INSERT INTO `department_users` (`department_id`, `first_name`, `last_name`, `email`, `phone`, `password`, `department_name`, `role`, `status`, `created_at`) VALUES
(4, 'Kevin', 'Saludaga', 'kevin@evsu.edu.ph', '09197959667', '$2y$12$GGKfmy1LqJxPkgJReSwVC.b7Vm4B40ASvt849NsSX0s3OX3phxTKy', 'Computer Studies Department', 'department-head', 'active', '2023-10-18 04:55:02'),
(5, 'Jhon', 'Doe', 'jhon@evsu.edu.ph', '09492959668', '$2y$12$O0rP9KPTrQrCLMdY5iTVOOQySg7RAHmf6GWmbOovSgjuhff7DAGWO', 'Engineering Department', 'department-head', 'active', '2023-10-18 04:24:43'),
(6, 'Michael', 'Lobo', 'denniskate143@evsu.edu.ph', '09123456789', '$2y$12$gra/CvTUe.neX8vVJ8Fso.Hh61qyEh4e8saRyrtvloYP7TVEEkvJG', 'Industrial Technology Department', 'department-head', 'active', '2023-10-18 04:49:58');

-- --------------------------------------------------------

--
-- Table structure for table `venues`
--

CREATE TABLE `venues` (
  `id` int(11) NOT NULL,
  `venue_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `venues`
--

INSERT INTO `venues` (`id`, `venue_name`, `created_at`) VALUES
(1, 'Covered Court', '2023-09-28 07:57:03'),
(2, 'Function Hall', '2023-09-28 07:57:24'),
(10, 'Basketball Court', '2023-10-18 03:43:08'),
(11, 'IT building', '2023-10-19 08:31:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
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
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `customer_requests`
--
ALTER TABLE `customer_requests`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `FK_CustomerRequests` (`customer_id`),
  ADD KEY `FK_CustomerApprovers` (`approver_id`);

--
-- Indexes for table `deleted_users`
--
ALTER TABLE `deleted_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`);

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
-- Indexes for table `venues`
--
ALTER TABLE `venues`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `venue_name` (`venue_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `approvers`
--
ALTER TABLE `approvers`
  MODIFY `approver_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `customer_requests`
--
ALTER TABLE `customer_requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `deleted_users`
--
ALTER TABLE `deleted_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `department_requests`
--
ALTER TABLE `department_requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `department_users`
--
ALTER TABLE `department_users`
  MODIFY `department_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `venues`
--
ALTER TABLE `venues`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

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
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
