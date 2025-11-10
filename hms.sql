-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2024 at 07:57 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hms`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `updationDate` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `updationDate`) VALUES
(1, 'admin', 'admin123', '09-11-2016 11:42:05 AM');

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `id` int(11) NOT NULL,
  `branch` varchar(20) DEFAULT NULL,
  `purpose` varchar(50) DEFAULT NULL,
  `dentistId` int(11) DEFAULT NULL,
  `userId` int(11) DEFAULT NULL,
  `appointmentFees` int(11) DEFAULT NULL,
  `appointmentDate` varchar(255) DEFAULT NULL,
  `appointmentTime` varchar(255) DEFAULT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment` text NOT NULL,
  `postingDate` timestamp NULL DEFAULT current_timestamp(),
  `userStatus` int(11) DEFAULT NULL,
  `dentistStatus` int(11) DEFAULT NULL,
  `updationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`id`, `branch`, `purpose`, `dentistId`, `userId`, `appointmentFees`, `appointmentDate`, `appointmentTime`, `payment_method`, `payment`, `postingDate`, `userStatus`, `dentistStatus`, `updationDate`) VALUES
(9, 'Marilao 2', 'Teeth Whitening', 18, 9, 500, '2024-11-20', '9:15 PM', '', '', '2024-11-16 13:10:00', 1, 1, NULL),
(27, 'Main', 'Fillings', 2, 1, 300, '2024-11-25', '6:45 PM', '', '', '2024-11-25 10:36:20', 1, 1, NULL),
(36, 'Main', 'Fillings', 2, 1, 300, '2024-11-25', '7:15 PM', '', '', '2024-11-25 12:02:45', 1, 1, NULL),
(37, 'Main', 'Scaling and Root Planing', 2, 1, 300, '2024-11-25', '3:15 PM', '', '', '2024-11-25 12:03:54', 1, 1, NULL),
(41, 'Main', 'Scaling and Root Planing', 2, 1, 300, '2024-11-28', '1:30 PM', 'Gcash', 'images/payment_receipts/674488890bc5c_Spirits.png', '2024-11-26 06:38:03', 1, 1, NULL),
(42, 'Main', 'Dental Consultation', 2, 9, 300, '2024-11-26', '12:30 PM', 'Gcash', 'images/payment_receipts/67454b3392e8c_LOGO1.png', '2024-11-26 06:39:16', 1, 1, NULL),
(43, 'Main', 'Scaling and Root Planing', 2, 14, 300, '2024-11-26', '2:45 PM', 'Gcash', 'images/payment_receipts/674570a84f3b2_8.png', '2024-11-26 06:56:18', 1, 1, NULL),
(44, 'Main', 'Scaling and Root Planing', 2, 9, 300, '2024-11-26', '3:30 PM', 'Gcash', 'images/payment_receipts/6745793933351_ndxk.png', '2024-11-26 08:16:13', 1, 1, NULL),
(45, 'Main', 'Fillings', 2, 1, 300, '2024-11-26', '3:45 PM', 'Gcash', 'images/payment_receipts/6745797a73494_Andreaarancon1221_front.png', '2024-11-26 08:34:53', 1, 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cancelled`
--

CREATE TABLE `cancelled` (
  `id` int(11) NOT NULL,
  `branch` varchar(20) DEFAULT NULL,
  `purpose` varchar(50) DEFAULT NULL,
  `dentistId` int(11) DEFAULT NULL,
  `userId` int(11) DEFAULT NULL,
  `appointmentFees` int(11) DEFAULT NULL,
  `appointmentDate` varchar(255) DEFAULT NULL,
  `appointmentTime` varchar(255) DEFAULT NULL,
  `reason` text NOT NULL,
  `postingDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `cancelled`
--

INSERT INTO `cancelled` (`id`, `branch`, `purpose`, `dentistId`, `userId`, `appointmentFees`, `appointmentDate`, `appointmentTime`, `reason`, `postingDate`) VALUES
(3, 'Marilao 2', 'Fillings', 14, 1, 200, '2024-11-25', '2:45 PM', '', '2024-11-23 08:04:42'),
(5, 'Main', 'Cleaning', 2, 1, 2000, '2024-11-14', '5:38 AM', 'try', '2024-11-23 08:34:37'),
(6, 'Main', 'Extraction', 2, 1, 1200, '2024-11-12', '10:12 AM', 'test', '2024-11-25 10:49:59'),
(7, 'Main', 'Dental Cleanings and Exams', 2, 1, 300, '2024-11-12', '6:45 PM', 'test', '2024-11-25 12:04:05'),
(8, 'Marilao 2', 'Fillings', 17, 1, 400, '2024-11-22', '12:00 PM', 'test', '2024-11-25 14:33:21'),
(9, 'Main', 'Dental Implants', 2, 10, 300, '2024-11-26', '5:00 PM', 'test', '2024-11-26 08:55:13'),
(10, 'Main', 'Braces and Orthodontics ', 2, 10, 300, '2024-11-26', '5:00 PM', 'test again', '2024-11-26 08:57:02'),
(11, 'Main', 'Fillings', 2, 1, 300, '2024-11-28', '1:30 PM', 'test', '2024-11-27 01:41:32'),
(12, 'Main', 'Scaling and Root Planing', 2, 1, 300, '2024-11-26', '5:15 PM', 'wrong appointment', '2024-11-28 05:30:22');

-- --------------------------------------------------------

--
-- Table structure for table `clinicbranch`
--

CREATE TABLE `clinicbranch` (
  `id` int(100) NOT NULL,
  `branchName` varchar(50) NOT NULL,
  `branchAdd` varchar(250) NOT NULL,
  `creationDate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updationDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clinicbranch`
--

INSERT INTO `clinicbranch` (`id`, `branchName`, `branchAdd`, `creationDate`, `updationDate`) VALUES
(1, 'Main', 'Km 21 Mc Artur Highway, Marilao, Bulacan', '2024-11-22 17:42:02', '2024-11-14 09:29:48'),
(2, 'Marilao 2', 'Patubig, Marilao, Bulacan', '2024-11-14 10:32:17', '2024-11-14 10:16:41'),
(3, 'Meycauayan', 'Sto. Nino, Meycauayan', '2024-11-16 12:51:48', '2024-11-16 12:51:48'),
(4, 'Bocaue', 'Batia, Bocaue', '2024-11-16 12:52:53', '2024-11-16 12:52:21'),
(5, 'Sta. Maria', 'Pulong Buhangin, Sta. Maria', '2024-11-16 12:57:01', '2024-11-16 12:56:42'),
(6, 'Balagtas', 'San Juan', '2024-11-25 01:48:41', '2024-11-25 01:48:41'),
(7, 'San Jose', 'Brgy. Citrus', '2024-11-28 05:45:53', '2024-11-28 05:45:53');

-- --------------------------------------------------------

--
-- Table structure for table `clinicservices`
--

CREATE TABLE `clinicservices` (
  `id` int(11) NOT NULL,
  `services` varchar(255) DEFAULT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp(),
  `updationDate` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `clinicservices`
--

INSERT INTO `clinicservices` (`id`, `services`, `creationDate`, `updationDate`) VALUES
(1, 'Dental Cleanings and Exams', '2024-11-11 06:37:25', '2024-11-14 07:48:57'),
(2, 'Fillings', '2024-11-11 06:38:12', '2024-11-14 07:49:24'),
(3, 'Tooth Extractions', '2024-11-11 06:38:48', '2024-11-14 07:50:10'),
(4, 'Crowns and Bridges', '2024-11-11 06:39:26', '2024-11-14 07:50:37'),
(5, 'Root Canal Therapy', '2024-11-11 06:39:51', '2024-11-14 07:51:20'),
(6, 'Teeth Whitening', '2024-11-11 06:40:08', '2024-11-14 07:51:46'),
(7, 'Dental Implants', '2024-11-11 06:41:18', '2024-11-14 07:52:20'),
(8, 'Braces and Orthodontics ', '2024-11-11 07:37:39', '2024-11-14 07:54:04'),
(9, 'Scaling and Root Planing', '2024-11-11 08:07:53', '2024-11-14 07:53:40'),
(10, 'Dental Consultation', '2024-11-11 07:54:13', '2024-11-14 11:13:44');

-- --------------------------------------------------------

--
-- Table structure for table `completed`
--

CREATE TABLE `completed` (
  `id` int(11) NOT NULL,
  `branch` varchar(20) DEFAULT NULL,
  `purpose` varchar(50) DEFAULT NULL,
  `dentistId` int(11) DEFAULT NULL,
  `userId` int(11) DEFAULT NULL,
  `appointmentFees` int(11) DEFAULT NULL,
  `appointmentDate` varchar(255) DEFAULT NULL,
  `appointmentTime` varchar(255) DEFAULT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment` text NOT NULL,
  `postingDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `completed`
--

INSERT INTO `completed` (`id`, `branch`, `purpose`, `dentistId`, `userId`, `appointmentFees`, `appointmentDate`, `appointmentTime`, `payment_method`, `payment`, `postingDate`) VALUES
(1, 'Main', 'Fillings', 2, 1, 300, '2024-11-21', '11:15 AM', '', '', '2024-11-25 15:36:22'),
(2, 'Main', 'Braces and Orthodontics ', 2, 1, 300, '2024-11-28', '2:45 PM', '', '', '2024-11-25 15:36:49'),
(3, 'Main', 'Root Canal Therapy', 2, 17, 300, '2024-11-28', '1:45 PM', 'Gcash', 'images/payment_receipts/6747ff58d1b75_8.png', '2024-11-28 05:31:59');

-- --------------------------------------------------------

--
-- Table structure for table `dentists`
--

CREATE TABLE `dentists` (
  `id` int(11) NOT NULL,
  `branchDeployment` varchar(255) DEFAULT NULL,
  `dentName` varchar(255) DEFAULT NULL,
  `dentAdd` longtext DEFAULT NULL,
  `dentFees` varchar(255) DEFAULT NULL,
  `dentContact` bigint(11) DEFAULT NULL,
  `dentEmail` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp(),
  `updationDate` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `dentists`
--

INSERT INTO `dentists` (`id`, `branchDeployment`, `dentName`, `dentAdd`, `dentFees`, `dentContact`, `dentEmail`, `password`, `creationDate`, `updationDate`) VALUES
(2, 'Main', 'Demo', 'Balagtas, Bulacan', '300', 852888888, 'test@demo.com', 'cc03e747a6afbbcbf8be7668acfebee5', '2024-11-13 22:08:58', '2024-11-16 03:39:46'),
(14, 'Marilao 2', 'Trial', '1111', '200', 456321987, 'trial@demo.com', 'e10adc3949ba59abbe56e057f20f883e', '2024-11-15 06:36:16', '0000-00-00 00:00:00'),
(15, 'Main', 'Cj Napoles', 'Loma de Gato, Marilao', '150', 9546218745, 'cj@dentist.com', 'feee747cd0e43e8b89f682f20e9b7e10', '2024-11-16 04:15:33', '2024-11-16 04:15:33'),
(16, 'Main', 'Julius Ramos', 'Balagtas, Bulacan', '500', 9541268541, 'julius@dentist.com', '28cdff2f2134b747f777c70aab914eb6', '2024-11-16 04:19:51', '2024-11-16 04:19:51'),
(17, 'Marilao 2', 'Jevin Reyes', 'Prenza, Marilao', '400', 9487514752, 'jevin@gmail.com', '44a31a88797a286c6bd4513c1d60b44c', '2024-11-16 04:21:46', '2024-11-16 04:21:46'),
(18, 'Marilao 2', 'Elay Tandingan', 'Prenza, Marilao', '500', 9634587512, 'elay@dentist.com', '3e143ecb14347edfdbc054e0a56755af', '2024-11-16 12:18:57', '2024-11-16 12:18:57'),
(19, 'Meycauayan', 'Harvey', 'San Jose del Monte', '150', 9654128715, 'harvey@dentist.com', '1e4e8e7c3567e6cd39c10ff0a42b3639', '2024-11-20 05:18:19', '2024-11-20 05:18:19'),
(20, 'Balagtas', 'Hans', 'prenza', '150', 9654128719, 'hans@gmail.com', '26b9ce22ca7d293747b81d9789d9f8e5', '2024-11-28 05:42:28', '2024-11-28 05:42:28');

-- --------------------------------------------------------

--
-- Table structure for table `dentistslog`
--

CREATE TABLE `dentistslog` (
  `id` int(11) NOT NULL,
  `uid` int(11) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `userip` binary(16) DEFAULT NULL,
  `loginTime` timestamp NULL DEFAULT current_timestamp(),
  `logout` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `dentistslog`
--

INSERT INTO `dentistslog` (`id`, `uid`, `username`, `userip`, `loginTime`, `logout`, `status`) VALUES
(20, 7, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2020-07-05 01:50:01', NULL, 1),
(29, 7, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-13 06:35:57', '13-11-2024 12:06:57 PM', 1),
(30, 7, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-14 01:47:30', NULL, 1),
(31, 2, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-14 07:56:18', '14-11-2024 01:26:59 PM', 1),
(34, 2, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-14 08:28:55', '14-11-2024 02:05:27 PM', 1),
(35, 2, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-14 08:51:07', '14-11-2024 02:23:02 PM', 1),
(36, 2, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-15 06:31:14', NULL, 1),
(37, 14, 'trial@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-15 06:38:07', NULL, 1),
(38, 14, 'trial@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-15 07:12:22', NULL, 1),
(39, 14, 'trial@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-15 07:16:09', NULL, 1),
(40, 2, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-15 07:25:49', NULL, 1),
(41, 2, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-15 07:50:57', NULL, 1),
(42, 2, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-15 08:11:01', NULL, 1),
(43, 2, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-15 08:29:00', NULL, 1),
(44, 2, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-15 08:34:18', NULL, 1),
(45, 2, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-15 14:03:52', NULL, 1),
(46, 18, 'elay@dentist.com', 0x3a3a3100000000000000000000000000, '2024-11-16 13:14:18', NULL, 1),
(47, NULL, 'elay@dentist@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-18 01:57:10', NULL, 0),
(48, 18, 'elay@dentist.com', 0x3a3a3100000000000000000000000000, '2024-11-18 01:57:27', NULL, 1),
(49, 18, 'elay@dentist.com', 0x3a3a3100000000000000000000000000, '2024-11-18 03:59:08', NULL, 1),
(50, 18, 'elay@dentist.com', 0x3a3a3100000000000000000000000000, '2024-11-18 04:25:52', NULL, 1),
(51, 2, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-18 04:35:27', NULL, 1),
(52, 18, 'elay@dentist.com', 0x3a3a3100000000000000000000000000, '2024-11-20 05:30:19', NULL, 1),
(53, 18, 'elay@dentist.com', 0x3a3a3100000000000000000000000000, '2024-11-23 03:20:27', NULL, 1),
(54, 18, 'elay@dentist.com', 0x3a3a3100000000000000000000000000, '2024-11-23 07:16:53', NULL, 1),
(55, NULL, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-23 08:39:37', NULL, 0),
(56, NULL, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-23 08:39:44', NULL, 0),
(57, 2, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-23 08:39:58', NULL, 1),
(58, 2, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-27 01:16:15', NULL, 1),
(59, 2, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-27 01:16:15', NULL, 1),
(60, 2, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-27 02:44:50', NULL, 1),
(61, 2, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-28 05:33:00', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `newappointment`
--

CREATE TABLE `newappointment` (
  `id` int(11) NOT NULL,
  `branch` varchar(20) DEFAULT NULL,
  `purpose` varchar(50) DEFAULT NULL,
  `dentistId` int(11) DEFAULT NULL,
  `userId` int(11) DEFAULT NULL,
  `appointmentFees` int(11) DEFAULT NULL,
  `appointmentDate` varchar(255) DEFAULT NULL,
  `appointmentTime` varchar(255) DEFAULT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment` text NOT NULL,
  `postingDate` timestamp NULL DEFAULT current_timestamp(),
  `userStatus` int(11) DEFAULT NULL,
  `dentistStatus` int(11) DEFAULT NULL,
  `updationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `newappointment`
--

INSERT INTO `newappointment` (`id`, `branch`, `purpose`, `dentistId`, `userId`, `appointmentFees`, `appointmentDate`, `appointmentTime`, `payment_method`, `payment`, `postingDate`, `userStatus`, `dentistStatus`, `updationDate`) VALUES
(16, 'Main', 'Teeth Whitening', 2, 1, 300, '2024-11-28', '2:00 PM', 'Gcash', 'images/payment_receipts/6746b3e6b97ac_doppopoet_front.png', '2024-11-27 05:53:42', 1, 1, NULL),
(17, 'Main', 'Teeth Whitening', 2, 17, 300, '2024-11-28', '1:30 PM', 'Gcash', 'images/payment_receipts/6747fe4322212_8.png', '2024-11-28 05:23:15', 1, 1, NULL),
(19, 'Main', 'Braces and Orthodontics ', 2, 18, 300, '2024-11-30', '3:00 PM', 'Gcash', 'images/payment_receipts/674ab5d259920_sleeve pantoc es.png', '2024-11-30 06:50:58', 1, 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `schedule_settings`
--

CREATE TABLE `schedule_settings` (
  `meta_field` text NOT NULL,
  `meta_value` text NOT NULL,
  `date_create` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedule_settings`
--

INSERT INTO `schedule_settings` (`meta_field`, `meta_value`, `date_create`) VALUES
('day_schedule', 'Monday,Tuesday,Wednesday,Thursday,Friday', '2024-11-25 09:47:08'),
('morning_schedule', '07:00-11:30', '2024-11-23 01:36:19'),
('afternoon_schedule', '13:00-18:00', '2024-11-23 01:36:19');

-- --------------------------------------------------------

--
-- Table structure for table `staffs`
--

CREATE TABLE `staffs` (
  `id` int(11) NOT NULL,
  `branchDeployment` varchar(255) DEFAULT NULL,
  `staffName` varchar(255) DEFAULT NULL,
  `staffAdd` longtext DEFAULT NULL,
  `staffContact` bigint(11) DEFAULT NULL,
  `staffEmail` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp(),
  `updationDate` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `staffs`
--

INSERT INTO `staffs` (`id`, `branchDeployment`, `staffName`, `staffAdd`, `staffContact`, `staffEmail`, `password`, `creationDate`, `updationDate`) VALUES
(15, 'Main', 'Kim', 'Pantoc, Meycauayan', 87954612301, 'kim@staff.com', '98467a817e2ff8c8377c1bf085da7138', '2024-11-15 15:19:13', '2024-11-15 15:19:13'),
(16, 'Marilao 2', 'Kenneth', 'Loma de Gato, Marilao', 45612354789, 'kenneth@staff.com', '8d86149d97362c08c7448f32d5cb15e6', '2024-11-15 15:20:17', '2024-11-15 15:20:17'),
(17, 'Main', 'Paolo Moreno', 'Villa Roma 7, Lambakin, Marilao', 9854175269, 'paolo@staff.com', 'ae0b6d846dd953d212f4ec63c4d990e7', '2024-11-16 04:39:14', '2024-11-16 04:39:14'),
(18, 'Marilao 2', 'Mathew Emnacen', 'Loma de Gato, Marilao', 9251763584, 'emnacen@staff.com', '45018355b3e57a0a040a68f171c214b7', '2024-11-16 04:40:45', '2024-11-16 04:40:45'),
(19, 'Main', 'Grace Maguate', 'Northville 4B, Lambakin, Marilao', 9417854261, 'grace@staff.com', '8ff861bcfd87bd85e9b207ea74cb6596', '2024-11-16 04:42:02', '2024-11-16 04:42:02'),
(21, 'Main', 'Julius Ramos', 'Loma ', 9417854263, 'julius@gmail.com', '28cdff2f2134b747f777c70aab914eb6', '2024-11-28 05:40:38', '2024-11-28 05:40:38');

-- --------------------------------------------------------

--
-- Table structure for table `tblcontactus`
--

CREATE TABLE `tblcontactus` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `contactno` bigint(12) DEFAULT NULL,
  `message` mediumtext DEFAULT NULL,
  `PostingDate` timestamp NULL DEFAULT current_timestamp(),
  `AdminRemark` mediumtext DEFAULT NULL,
  `LastupdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `IsRead` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblcontactus`
--

INSERT INTO `tblcontactus` (`id`, `fullname`, `email`, `contactno`, `message`, `PostingDate`, `AdminRemark`, `LastupdationDate`, `IsRead`) VALUES
(1, 'test user', 'test@gmail.com', 2523523522523523, ' This is sample text for the test.', '2019-06-29 19:03:08', 'Test Admin Remark', '2019-06-30 12:55:23', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tblmedicalhistory`
--

CREATE TABLE `tblmedicalhistory` (
  `ID` int(10) NOT NULL,
  `PatientID` int(10) DEFAULT NULL,
  `dentistname` varchar(100) DEFAULT NULL,
  `service` varchar(200) DEFAULT NULL,
  `toothAffected` varchar(200) NOT NULL,
  `diagnosis` varchar(100) DEFAULT NULL,
  `treatmentPlan` varchar(200) DEFAULT NULL,
  `MedicalPres` mediumtext DEFAULT NULL,
  `CreationDate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblmedicalhistory`
--

INSERT INTO `tblmedicalhistory` (`ID`, `PatientID`, `dentistname`, `service`, `toothAffected`, `diagnosis`, `treatmentPlan`, `MedicalPres`, `CreationDate`) VALUES
(1, 1, NULL, 'Cleaning', 'None', 'Plaque', 'Deep cleaning', 'N/A', '2024-11-14 02:08:24'),
(2, 1, NULL, 'Extraction', 'Molar (18)', 'Decay', 'Extraction', 'Pain reliever', '2024-11-14 02:12:31'),
(8, 1, NULL, '', 'Molar', 'Slightly Decay', 'Brush 3x a day', 'asddfg', '2024-11-15 08:32:21'),
(9, 1, NULL, 'Cleaning', 'Molar', 'Slightly Decay', 'Brush 3x a day', 'asdasdsa', '2024-11-15 08:34:37'),
(10, 1, NULL, 'Fillings', 'Molar', 'Slightly Decay', 'Brush 3x a day', 'asdsFA', '2024-11-15 08:35:47'),
(11, 9, NULL, 'Fillings', 'Ngipin sa Harap', 'Decay', 'Brush din pay may time', 'Mefenamic', '2024-11-18 02:13:33'),
(12, 9, NULL, 'Tooth Extractions', 'Molar', 'Slightly Decay', 'Brush 3x a day', 'Anti Biotic\r\nMefenamic', '2024-11-20 05:36:10'),
(13, 9, NULL, 'Fillings', 'Molar', 'Slightly Decay', 'Drink Water', 'Water', '2024-11-20 05:40:27'),
(14, 1, NULL, 'Fillings', 'Molar', 'Slightly Decay', 'Brush 3x a day', 'mag toothbrush', '2024-11-28 05:34:50');

-- --------------------------------------------------------

--
-- Table structure for table `tblpatient`
--

CREATE TABLE `tblpatient` (
  `ID` int(10) NOT NULL,
  `DentId` int(10) DEFAULT NULL,
  `PatientName` varchar(200) DEFAULT NULL,
  `PatientContno` bigint(10) DEFAULT NULL,
  `PatientEmail` varchar(200) DEFAULT NULL,
  `PatientGender` varchar(50) DEFAULT NULL,
  `PatientAdd` mediumtext DEFAULT NULL,
  `PatientAge` int(10) DEFAULT NULL,
  `PatientMedhis` mediumtext DEFAULT NULL,
  `CreationDate` timestamp NULL DEFAULT current_timestamp(),
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tblpatient`
--

INSERT INTO `tblpatient` (`ID`, `DentId`, `PatientName`, `PatientContno`, `PatientEmail`, `PatientGender`, `PatientAdd`, `PatientAge`, `PatientMedhis`, `CreationDate`, `UpdationDate`) VALUES
(1, 2, 'Jhames Andrew Macabata', 9651234567, 'test@gmail.com', 'Male', 'Lambakin, Marilao, Bulacan', 22, '', '2024-11-13 21:38:06', '2024-11-15 07:39:19');

-- --------------------------------------------------------

--
-- Table structure for table `userlog`
--

CREATE TABLE `userlog` (
  `id` int(11) NOT NULL,
  `uid` int(11) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `userip` binary(16) DEFAULT NULL,
  `loginTime` timestamp NULL DEFAULT current_timestamp(),
  `logout` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `userlog`
--

INSERT INTO `userlog` (`id`, `uid`, `username`, `userip`, `loginTime`, `logout`, `status`) VALUES
(24, 2, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2020-07-05 01:50:24', NULL, 1),
(25, NULL, 'serbermz2020@gmail.com', 0x3a3a3100000000000000000000000000, '2020-07-05 02:09:18', NULL, 0),
(26, NULL, 'serbermz2020@gmail.com', 0x3a3a3100000000000000000000000000, '2020-07-05 02:11:05', NULL, 0),
(27, NULL, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2020-07-05 02:11:24', NULL, 0),
(28, NULL, 'serbermz2020@gmail.com', 0x3a3a3100000000000000000000000000, '2020-07-05 02:11:46', NULL, 0),
(29, 2, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2020-07-05 02:12:00', NULL, 1),
(30, 2, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-13 06:30:04', '13-11-2024 12:05:26 PM', 1),
(31, 2, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-13 13:36:04', NULL, 1),
(32, NULL, 'test', 0x3a3a3100000000000000000000000000, '2024-11-13 13:42:08', NULL, 0),
(33, 2, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-13 13:42:21', NULL, 1),
(34, 2, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-14 01:48:02', NULL, 1),
(35, 2, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-14 02:46:39', NULL, 1),
(36, 2, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-14 02:50:49', NULL, 1),
(37, 2, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-14 02:54:18', NULL, 1),
(38, 2, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-14 08:04:50', '14-11-2024 01:44:04 PM', 1),
(39, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-15 01:51:36', NULL, 1),
(40, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-15 02:21:04', '15-11-2024 07:54:00 AM', 1),
(41, NULL, 'admin', 0x3a3a3100000000000000000000000000, '2024-11-15 02:25:45', NULL, 0),
(42, NULL, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-15 02:26:08', NULL, 0),
(43, NULL, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-15 02:27:28', NULL, 0),
(44, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-15 03:16:19', '15-11-2024 08:47:30 AM', 1),
(45, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-15 03:21:30', '15-11-2024 08:51:33 AM', 1),
(46, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-15 03:22:02', '15-11-2024 08:53:45 AM', 1),
(47, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-15 03:24:50', '15-11-2024 08:54:55 AM', 1),
(48, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-15 03:25:36', '15-11-2024 08:55:39 AM', 1),
(49, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-15 03:28:52', '15-11-2024 08:59:00 AM', 1),
(50, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-15 09:17:01', NULL, 1),
(51, NULL, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-15 09:27:18', NULL, 0),
(52, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-15 09:27:39', '15-11-2024 03:00:42 PM', 1),
(53, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-15 09:55:56', '15-11-2024 03:59:05 PM', 1),
(54, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-15 14:02:53', '15-11-2024 07:33:35 PM', 1),
(55, 9, 'ryan@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-16 02:39:37', '16-11-2024 08:10:03 AM', 1),
(56, 11, 'patrick@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-16 02:41:26', '16-11-2024 08:16:46 AM', 1),
(57, 12, 'joshua@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-16 02:49:52', '16-11-2024 08:26:52 AM', 1),
(58, 9, 'ryan@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-16 02:57:06', '16-11-2024 08:53:02 AM', 1),
(59, 10, 'ryan@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-16 03:23:11', '16-11-2024 08:54:33 AM', 1),
(60, 11, 'patrick@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-16 03:24:46', '16-11-2024 08:58:44 AM', 1),
(61, 9, 'jhames@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-16 13:06:53', '16-11-2024 06:44:04 PM', 1),
(62, 9, 'jhames@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-18 01:49:48', '18-11-2024 07:26:52 AM', 1),
(63, NULL, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-18 04:10:13', NULL, 0),
(64, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-18 04:10:20', '18-11-2024 09:55:44 AM', 1),
(65, NULL, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-20 05:25:04', NULL, 0),
(66, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-20 05:25:11', '20-11-2024 11:00:00 AM', 1),
(67, NULL, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-23 02:12:03', NULL, 0),
(68, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-23 02:12:11', NULL, 1),
(69, NULL, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-23 05:56:55', NULL, 0),
(70, NULL, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-23 05:57:02', NULL, 0),
(71, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-23 05:57:08', NULL, 1),
(72, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-23 06:30:36', '23-11-2024 12:17:29 PM', 1),
(73, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-23 06:47:37', '23-11-2024 12:44:16 PM', 1),
(74, 9, 'jhames@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-23 07:00:50', NULL, 1),
(75, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-23 07:14:28', '23-11-2024 12:46:17 PM', 1),
(76, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-23 07:18:06', '23-11-2024 01:56:20 PM', 1),
(77, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-23 08:26:30', NULL, 1),
(78, NULL, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-25 01:31:26', NULL, 0),
(79, NULL, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-25 01:31:48', NULL, 0),
(80, NULL, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-25 01:32:06', NULL, 0),
(81, NULL, 'test@demo.com', 0x3a3a3100000000000000000000000000, '2024-11-25 01:32:19', NULL, 0),
(82, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-25 01:32:38', '25-11-2024 07:13:18 AM', 1),
(83, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-25 01:55:43', NULL, 1),
(84, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-25 06:30:35', '25-11-2024 12:01:53 PM', 1),
(85, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-25 10:13:30', NULL, 1),
(86, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-25 12:27:36', '25-11-2024 06:32:37 PM', 1),
(87, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-25 13:02:46', '25-11-2024 06:45:23 PM', 1),
(88, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-25 13:15:30', '25-11-2024 08:03:27 PM', 1),
(89, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-25 14:47:49', NULL, 1),
(90, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-25 16:18:40', NULL, 1),
(91, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-26 02:30:37', NULL, 1),
(92, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-26 04:10:36', '26-11-2024 09:41:04 AM', 1),
(93, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-26 04:11:11', NULL, 1),
(94, 9, 'jhames@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-26 04:14:02', NULL, 1),
(95, 9, 'jhames@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-26 06:46:28', NULL, 1),
(96, 9, 'jhames@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-26 06:51:03', '26-11-2024 12:21:54 PM', 1),
(97, 9, 'jhames@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-26 06:53:15', '26-11-2024 12:23:38 PM', 1),
(98, 14, 'albert@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-26 06:53:55', '26-11-2024 12:24:41 PM', 1),
(99, 9, 'jhames@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-26 07:23:32', '26-11-2024 01:01:34 PM', 1),
(100, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-26 07:31:42', '26-11-2024 01:21:09 PM', 1),
(101, 10, 'ryan@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-26 08:54:21', '26-11-2024 02:24:53 PM', 1),
(102, 10, 'ryan@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-26 08:56:07', '26-11-2024 02:26:37 PM', 1),
(103, NULL, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-26 09:08:18', NULL, 0),
(104, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-26 09:08:26', '26-11-2024 02:42:18 PM', 1),
(105, 11, 'patrick@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-26 09:14:38', NULL, 1),
(106, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-27 05:49:55', '27-11-2024 11:23:48 AM', 1),
(107, 1, 'test@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-28 05:13:08', '28-11-2024 10:43:49 AM', 1),
(108, NULL, 'harvey@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-28 05:18:34', NULL, 0),
(109, 17, 'harvey@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-28 05:18:41', '28-11-2024 10:58:12 AM', 1),
(110, 18, 'kenneth@gmail.com', 0x3a3a3100000000000000000000000000, '2024-11-30 06:50:27', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullName` varchar(255) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `address` longtext DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `contact` bigint(11) NOT NULL,
  `medhistory` varchar(250) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `regDate` timestamp NULL DEFAULT current_timestamp(),
  `updationDate` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullName`, `birthdate`, `address`, `city`, `gender`, `contact`, `medhistory`, `email`, `password`, `regDate`, `updationDate`) VALUES
(1, 'Test User', NULL, 'Bulacan, Philippines', 'Marilao', 'Male', 9652877366, NULL, 'test@gmail.com', 'f925916e2754e5e03f75dd58a5733251', '2024-11-10 08:34:39', '2024-11-18 04:11:40'),
(9, 'Jhames Macabata', NULL, 'Northville 4, Lambakin', 'Marilao', 'Male', 9207866094, NULL, 'jhames@gmail.com', 'be8154c883989659d2207944e6dc988b', '2024-11-16 02:37:29', '2024-11-18 02:43:00'),
(10, 'Ryan Lazona', NULL, 'St. Michael, Ibayo', 'Marilao', 'Male', 9874512654, NULL, 'ryan@gmail.com', 'bd410624ee16dc9e3e23bc68700c43ab', '2024-11-16 02:39:02', '2024-11-16 03:24:01'),
(11, 'Patrick Buenaventura', NULL, 'Deca Homes, Abangan Sur', 'Marilao', 'Male', 9974512754, NULL, 'patrick@gmail.com', '7cc2ae164fbe5a3b4fb70c2ecf667fe2', '2024-11-16 02:41:03', '2024-11-16 03:25:13'),
(12, 'Joshua Manzano', NULL, 'Villa Estrella, Sta Rosa 2', 'Marilao', 'Male', 7845696452, NULL, 'joshua@gmail.com', '1799a385299601a9b4de7a58911e982e', '2024-11-16 02:49:39', '2024-11-16 02:56:27'),
(13, 'Jomari Encepto', NULL, 'SVD Compound, Lias', 'Marilao', 'Male', 9541732458, NULL, 'jomari@gmail.com', '653525044ec872ff7d934135d9806091', '2024-11-16 04:46:37', '2024-11-16 04:46:37'),
(14, 'Albert Gonzaga', NULL, 'Saog', 'Marilao', 'Male', 9475812357, NULL, 'albert@gmail.com', '73503e6f479c632ebfebc6e58a3cd335', '2024-11-16 04:57:41', '2024-11-18 02:43:12'),
(17, 'Harvey Pardico', '1999-06-28', 'Loma de Gato', 'Marilao', 'Male', 9541287452, 'N/A', 'harvey@gmail.com', '5fd1914aae9d64fff2b4caefa5096e03', '2024-11-28 05:17:11', '2024-11-28 05:18:16'),
(18, 'Kenneth', '2001-08-08', 'Loma de Gato', 'Marilao', 'Male', 902147563248, 'N/A', 'kenneth@gmail.com', '8d86149d97362c08c7448f32d5cb15e6', '2024-11-30 06:50:13', '2024-11-30 06:50:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cancelled`
--
ALTER TABLE `cancelled`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clinicbranch`
--
ALTER TABLE `clinicbranch`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clinicservices`
--
ALTER TABLE `clinicservices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `completed`
--
ALTER TABLE `completed`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dentists`
--
ALTER TABLE `dentists`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dentistslog`
--
ALTER TABLE `dentistslog`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newappointment`
--
ALTER TABLE `newappointment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staffs`
--
ALTER TABLE `staffs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblcontactus`
--
ALTER TABLE `tblcontactus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblmedicalhistory`
--
ALTER TABLE `tblmedicalhistory`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tblpatient`
--
ALTER TABLE `tblpatient`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `userlog`
--
ALTER TABLE `userlog`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `cancelled`
--
ALTER TABLE `cancelled`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `clinicbranch`
--
ALTER TABLE `clinicbranch`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `clinicservices`
--
ALTER TABLE `clinicservices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `completed`
--
ALTER TABLE `completed`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `dentists`
--
ALTER TABLE `dentists`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `dentistslog`
--
ALTER TABLE `dentistslog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `newappointment`
--
ALTER TABLE `newappointment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `staffs`
--
ALTER TABLE `staffs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tblcontactus`
--
ALTER TABLE `tblcontactus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tblmedicalhistory`
--
ALTER TABLE `tblmedicalhistory`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tblpatient`
--
ALTER TABLE `tblpatient`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `userlog`
--
ALTER TABLE `userlog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
