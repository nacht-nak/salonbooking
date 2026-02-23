-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 20, 2026 at 07:57 AM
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
-- Database: `salon_booking`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('admin','staff') DEFAULT 'staff',
  `is_active` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `username`, `email`, `password_hash`, `full_name`, `phone`, `role`, `is_active`, `created_at`, `updated_at`, `last_login`) VALUES
(1, 'admin', 'admin@salon.com', '$2a$12$A43QfNr3MYYt1IuaTqFSjuytwYjsBVW1Yonkk3z3s8SYKcjZt8vyK', 'Admin User', '+1234567890', 'admin', 1, '2026-02-19 09:24:36', '2026-02-20 06:13:04', '2026-02-20 06:13:04');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `client_email` varchar(100) NOT NULL,
  `client_phone` varchar(20) NOT NULL,
  `service_id` int(11) NOT NULL,
  `booking_date` datetime NOT NULL,
  `status` enum('confirmed','completed','cancelled') DEFAULT 'confirmed',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `client_name`, `client_email`, `client_phone`, `service_id`, `booking_date`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(10, 'dsdsd', 'johnreyboaquina@gmail.com', '09454791000', 6, '2026-02-24 10:00:00', 'confirmed', NULL, '2026-02-19 10:47:54', '2026-02-19 10:47:54'),
(11, 'Dinah', 'johnreyboaquina@gmail.com', '09454791000', 3, '2026-02-24 09:45:00', 'confirmed', NULL, '2026-02-19 10:54:32', '2026-02-19 10:54:32'),
(12, 'Test User', 'johnreyboaquina@gmail.com', '+1234567890', 1, '2026-02-20 10:00:00', 'confirmed', NULL, '2026-02-19 10:57:40', '2026-02-19 10:57:40'),
(13, 'Dinah mae', 'johnreyboaquina@gmail.com', '09454791000', 12, '2026-02-24 10:00:00', 'confirmed', NULL, '2026-02-19 11:03:37', '2026-02-19 11:03:37'),
(14, 'john daniel', 'fdinahmae12@gmail.com', '09454791000', 15, '2026-02-20 16:00:00', 'confirmed', NULL, '2026-02-19 11:06:53', '2026-02-19 11:06:53'),
(15, 'JOHN REY T. BOAQUIÑA', 'johnreyboaquina@gmail.com', '09454791000', 15, '2026-03-06 10:00:00', 'confirmed', NULL, '2026-02-19 11:08:38', '2026-02-19 11:08:38'),
(16, 'ffffffffffffffff', 'johnreyboaquina@gmail.com', '09454791000', 3, '2026-03-06 09:00:00', 'confirmed', NULL, '2026-02-19 11:09:28', '2026-02-19 11:09:28'),
(17, 'ff', 'fdinahmae12@gmail.com', '09454791000', 4, '2026-03-06 09:45:00', 'confirmed', NULL, '2026-02-19 11:17:12', '2026-02-19 11:19:29'),
(18, 'Asom', 'johnreyboaquina@gmail.com', '09454791000', 4, '2026-03-06 12:00:00', 'confirmed', NULL, '2026-02-19 11:30:28', '2026-02-19 11:30:28'),
(19, 'dinahsdsds', 'fdinahmae12@gmail.com', '09454791000', 3, '2026-03-06 11:15:00', 'confirmed', NULL, '2026-02-19 11:31:44', '2026-02-19 11:31:44'),
(20, 'ro', 'romartablanza28@gmail.com', '+63324943288', 14, '2026-02-20 09:00:00', 'confirmed', NULL, '2026-02-20 01:14:07', '2026-02-20 01:14:07'),
(21, 'ESTELA MARIE E. LUMBO', 'ESTELALUMBO03@GMAIL.COM', '09058466698', 2, '2026-02-20 13:00:00', 'confirmed', NULL, '2026-02-20 02:09:47', '2026-02-20 02:09:47'),
(22, 'FFGDFG', 'tablanza1991@gmail.com', '+63324943288', 8, '2026-02-20 12:00:00', 'confirmed', NULL, '2026-02-20 03:20:20', '2026-02-20 03:20:20'),
(23, 'roar', 'tablanza1991@gmail.com', '+63324943288', 5, '2026-02-27 09:45:00', 'confirmed', NULL, '2026-02-20 03:53:24', '2026-02-20 03:53:24'),
(24, 'romar', 'romartablanza28@gmail.com', '+63324943288', 12, '2026-02-20 12:00:00', 'confirmed', NULL, '2026-02-20 04:03:03', '2026-02-20 04:03:03'),
(25, 'asdasd', 'davidxspncr13@gmail.com', '+63324943288', 8, '2026-02-20 09:00:00', 'cancelled', NULL, '2026-02-20 05:12:00', '2026-02-20 05:14:08'),
(26, 'ro', 'romartablanza28@gmail.com', '+63324943288', 5, '2026-02-21 09:45:00', 'confirmed', NULL, '2026-02-20 05:35:44', '2026-02-20 05:35:44'),
(27, 'ro', 'tablanza1991@gmail.com', '+63324943288', 10, '2026-02-21 09:45:00', 'confirmed', NULL, '2026-02-20 06:08:35', '2026-02-20 06:08:35');

-- --------------------------------------------------------

--
-- Table structure for table `email_log`
--

CREATE TABLE `email_log` (
  `id` int(11) NOT NULL,
  `to_email` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `status` varchar(50) DEFAULT NULL,
  `method` varchar(100) DEFAULT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `email_log`
--

INSERT INTO `email_log` (`id`, `to_email`, `subject`, `status`, `method`, `timestamp`) VALUES
(1, 'johnreyboaquina@gmail.com', 'Salon Booking System - Notification Test', 'failed', 'PHP mail() returned false', '2026-02-19 09:53:32'),
(2, 'johnreyboaquina@gmail.com', 'Salon Booking System - Notification Test', 'failed', 'PHP mail() - Failed', '2026-02-19 09:54:02'),
(3, 'johnreyboaquina@gmail.com', 'Debug Test', 'test', 'CLI Test', '2026-02-19 09:54:19'),
(4, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP mail() - Failed', '2026-02-19 09:56:20'),
(5, 'info@salon.com', 'New Booking - JOHN REY T. BOAQUIÑA', 'failed', 'PHP mail() - Failed', '2026-02-19 09:56:22'),
(6, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP mail() - Failed', '2026-02-19 09:56:24'),
(7, 'info@salon.com', 'New Booking - JOHN REY T. BOAQUIÑA', 'failed', 'PHP mail() - Failed', '2026-02-19 09:56:26'),
(8, 'johnreyboaquina@gmail.com', 'Salon Booking System - Notification Test', 'failed', 'PHP mail() - Failed', '2026-02-19 09:56:28'),
(9, 'johnreyboaquina@gmail.com', 'Salon Booking System - Notification Test', 'failed', 'PHP mail() - Failed', '2026-02-19 09:56:30'),
(10, 'johnreyboaquina@gmail.com', 'Queue Test', 'failed', 'PHP mail() - Failed', '2026-02-19 09:56:32'),
(11, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP mail() - Failed', '2026-02-19 09:56:34'),
(12, 'info@salon.com', 'New Booking - JOHN REY T. BOAQUIÑA', 'failed', 'PHP mail() - Failed', '2026-02-19 09:56:36'),
(13, 'johnreyboaquina@gmail.com', 'Booking Status Update - Premium Salon', 'failed', 'PHP mail() - Failed', '2026-02-19 09:57:33'),
(14, 'johnreyboaquina@gmail.com', 'Salon Booking System - Notification Test', 'failed', 'PHP mail() - Failed', '2026-02-19 09:57:35'),
(15, 'johnreyboaquina@gmail.com', 'Salon Booking System - Notification Test', 'failed', 'PHP mail() - Failed', '2026-02-19 09:57:37'),
(16, 'johnreyboaquina@gmail.com', 'Queue Test', 'failed', 'PHP mail() - Failed', '2026-02-19 09:57:39'),
(17, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP mail() - Failed', '2026-02-19 09:57:41'),
(18, 'info@salon.com', 'New Booking - JOHN REY T. BOAQUIÑA', 'failed', 'PHP mail() - Failed', '2026-02-19 09:57:44'),
(19, 'johnreyboaquina@gmail.com', 'Booking Status Update - Premium Salon', 'failed', 'PHP mail() - Failed', '2026-02-19 09:57:46'),
(20, 'johnreyboaquina@gmail.com', 'Debug Test', 'test', 'CLI Test', '2026-02-19 10:15:42'),
(21, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:16:49'),
(22, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:16:51'),
(23, 'johnreyboaquina@gmail.com', 'Queue Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:16:53'),
(24, 'johnreyboaquina@gmail.com', 'Booking Status Update - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:16:55'),
(25, 'johnreyboaquina@gmail.com', 'Queue Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:16:57'),
(26, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:16:59'),
(27, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:17:01'),
(28, 'johnreyboaquina@gmail.com', 'Backup Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:19:23'),
(29, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:42:48'),
(30, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:42:50'),
(31, 'johnreyboaquina@gmail.com', 'Queue Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:42:52'),
(32, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:42:54'),
(33, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:42:56'),
(34, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:42:58'),
(35, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:43:00'),
(36, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:47:56'),
(37, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:47:58'),
(38, 'johnreyboaquina@gmail.com', 'Queue Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:48:00'),
(39, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:48:02'),
(40, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:48:04'),
(41, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:48:06'),
(42, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:48:08'),
(43, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:54:34'),
(44, 'info@salon.com', 'New Booking - Dinah', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:54:36'),
(45, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:54:38'),
(46, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:54:40'),
(47, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:54:42'),
(48, 'info@salon.com', 'New Booking - Dinah', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:54:44'),
(49, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:56:10'),
(50, 'info@salon.com', 'New Booking - Dinah', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:56:12'),
(51, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:57:42'),
(52, 'info@salon.com', 'New Booking - Test User', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:57:44'),
(53, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:57:46'),
(54, 'info@salon.com', 'New Booking - Test User', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:57:48'),
(55, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:57:50'),
(56, 'info@salon.com', 'New Booking - Test User', 'failed', 'PHP-mail()-returned-false', '2026-02-19 10:57:52'),
(57, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:00:38'),
(58, 'info@salon.com', 'New Booking - JOHN REY T. BOAQUIÑA', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:00:40'),
(59, 'johnreyboaquina@gmail.com', 'Salon Booking System - Notification Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:00:42'),
(60, 'johnreyboaquina@gmail.com', 'Salon Booking System - Notification Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:00:44'),
(61, 'johnreyboaquina@gmail.com', 'Queue Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:00:46'),
(62, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:00:48'),
(63, 'info@salon.com', 'New Booking - JOHN REY T. BOAQUIÑA', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:00:50'),
(64, 'johnreyboaquina@gmail.com', 'Booking Status Update - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:00:52'),
(65, 'johnreyboaquina@gmail.com', 'Queue Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:00:54'),
(66, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:00:56'),
(67, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:01:04'),
(68, 'info@salon.com', 'New Booking - JOHN REY T. BOAQUIÑA', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:01:06'),
(69, 'johnreyboaquina@gmail.com', 'Salon Booking System - Notification Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:01:08'),
(70, 'johnreyboaquina@gmail.com', 'Salon Booking System - Notification Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:01:11'),
(71, 'johnreyboaquina@gmail.com', 'Queue Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:01:13'),
(72, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:01:15'),
(73, 'info@salon.com', 'New Booking - JOHN REY T. BOAQUIÑA', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:01:17'),
(74, 'johnreyboaquina@gmail.com', 'Booking Status Update - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:01:19'),
(75, 'johnreyboaquina@gmail.com', 'Queue Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:01:21'),
(76, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:01:23'),
(77, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:01:30'),
(78, 'info@salon.com', 'New Booking - JOHN REY T. BOAQUIÑA', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:01:32'),
(79, 'johnreyboaquina@gmail.com', 'Salon Booking System - Notification Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:01:34'),
(80, 'johnreyboaquina@gmail.com', 'Salon Booking System - Notification Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:01:36'),
(81, 'johnreyboaquina@gmail.com', 'Queue Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:01:38'),
(82, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:01:40'),
(83, 'info@salon.com', 'New Booking - JOHN REY T. BOAQUIÑA', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:01:42'),
(84, 'johnreyboaquina@gmail.com', 'Booking Status Update - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:01:44'),
(85, 'johnreyboaquina@gmail.com', 'Queue Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:01:46'),
(86, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:01:49'),
(87, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:03:39'),
(88, 'info@salon.com', 'New Booking - Dinah mae', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:03:41'),
(89, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:03:43'),
(90, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:03:45'),
(91, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:03:47'),
(92, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:03:49'),
(93, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:03:51'),
(94, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:03:53'),
(95, 'info@salon.com', 'New Booking - Dinah', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:03:55'),
(96, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:03:57'),
(97, 'info@salon.com', 'New Booking - Test User', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:03:59'),
(98, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:04:01'),
(99, 'fdinahmae12@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:06:55'),
(100, 'info@salon.com', 'New Booking - john daniel', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:06:57'),
(101, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:06:59'),
(102, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:07:01'),
(103, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:07:03'),
(104, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:07:05'),
(105, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:07:07'),
(106, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:07:09'),
(107, 'info@salon.com', 'New Booking - Dinah', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:07:11'),
(108, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:07:13'),
(109, 'info@salon.com', 'New Booking - Test User', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:07:15'),
(110, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:07:17'),
(111, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:08:40'),
(112, 'info@salon.com', 'New Booking - JOHN REY T. BOAQUIÑA', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:08:42'),
(113, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:08:44'),
(114, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:08:46'),
(115, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:08:48'),
(116, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:08:50'),
(117, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:08:52'),
(118, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:08:54'),
(119, 'info@salon.com', 'New Booking - Dinah', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:08:56'),
(120, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:08:58'),
(121, 'info@salon.com', 'New Booking - Test User', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:09:00'),
(122, 'info@salon.com', 'New Booking - Dinah mae', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:09:02'),
(123, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:09:30'),
(124, 'info@salon.com', 'New Booking - ffffffffffffffff', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:09:32'),
(125, 'info@salon.com', 'New Booking - Dinah mae', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:09:34'),
(126, 'fdinahmae12@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:09:36'),
(127, 'info@salon.com', 'New Booking - john daniel', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:09:39'),
(128, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:09:41'),
(129, 'info@salon.com', 'New Booking - JOHN REY T. BOAQUIÑA', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:09:43'),
(130, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:09:45'),
(131, 'info@salon.com', 'New Booking - ffffffffffffffff', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:09:47'),
(132, 'fdinahmae12@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:17:14'),
(133, 'info@salon.com', 'New Booking - ff', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:17:16'),
(134, 'fdinahmae12@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:17:18'),
(135, 'info@salon.com', 'New Booking - john daniel', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:17:20'),
(136, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:17:22'),
(137, 'info@salon.com', 'New Booking - JOHN REY T. BOAQUIÑA', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:17:24'),
(138, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:17:26'),
(139, 'info@salon.com', 'New Booking - ffffffffffffffff', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:17:28'),
(140, 'fdinahmae12@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:17:30'),
(141, 'info@salon.com', 'New Booking - ff', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:17:32'),
(142, 'fdinahmae12@gmail.com', 'Booking Status Update - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:19:31'),
(143, 'fdinahmae12@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:19:33'),
(144, 'info@salon.com', 'New Booking - ff', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:19:35'),
(145, 'fdinahmae12@gmail.com', 'Booking Status Update - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:19:37'),
(146, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:21:59'),
(147, 'info@salon.com', 'New Booking - JOHN REY T. BOAQUIÑA', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:01'),
(148, 'johnreyboaquina@gmail.com', 'Salon Booking System - Notification Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:03'),
(149, 'johnreyboaquina@gmail.com', 'Salon Booking System - Notification Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:05'),
(150, 'johnreyboaquina@gmail.com', 'Queue Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:07'),
(151, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:09'),
(152, 'info@salon.com', 'New Booking - JOHN REY T. BOAQUIÑA', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:11'),
(153, 'johnreyboaquina@gmail.com', 'Booking Status Update - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:13'),
(154, 'johnreyboaquina@gmail.com', 'Queue Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:15'),
(155, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:17'),
(156, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:23'),
(157, 'info@salon.com', 'New Booking - JOHN REY T. BOAQUIÑA', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:25'),
(158, 'johnreyboaquina@gmail.com', 'Salon Booking System - Notification Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:27'),
(159, 'johnreyboaquina@gmail.com', 'Salon Booking System - Notification Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:29'),
(160, 'johnreyboaquina@gmail.com', 'Queue Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:31'),
(161, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:33'),
(162, 'info@salon.com', 'New Booking - JOHN REY T. BOAQUIÑA', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:35'),
(163, 'johnreyboaquina@gmail.com', 'Booking Status Update - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:37'),
(164, 'johnreyboaquina@gmail.com', 'Queue Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:39'),
(165, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:41'),
(166, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:43'),
(167, 'info@salon.com', 'New Booking - JOHN REY T. BOAQUIÑA', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:45'),
(168, 'johnreyboaquina@gmail.com', 'Salon Booking System - Notification Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:47'),
(169, 'johnreyboaquina@gmail.com', 'Salon Booking System - Notification Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:49'),
(170, 'johnreyboaquina@gmail.com', 'Queue Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:51'),
(171, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:53'),
(172, 'info@salon.com', 'New Booking - JOHN REY T. BOAQUIÑA', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:55'),
(173, 'johnreyboaquina@gmail.com', 'Booking Status Update - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:57'),
(174, 'johnreyboaquina@gmail.com', 'Queue Test', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:22:59'),
(175, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:23:01'),
(176, 'info@salon.com', 'New Booking - dsdsd', 'sent', 'PHPMailer-debug', '2026-02-19 11:26:29'),
(177, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:26:53'),
(178, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:26:55'),
(179, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:26:57'),
(180, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:26:59'),
(181, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:27:01'),
(182, 'info@salon.com', 'New Booking - Dinah', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:27:03'),
(183, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:27:05'),
(184, 'info@salon.com', 'New Booking - Test User', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:27:07'),
(185, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:27:09'),
(186, 'fdinahmae12@gmail.com', 'Booking Status Update - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:27:12'),
(187, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:27:21'),
(188, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:27:23'),
(189, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:27:25'),
(190, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:27:27'),
(191, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:27:29'),
(192, 'info@salon.com', 'New Booking - Dinah', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:27:31'),
(193, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:27:33'),
(194, 'info@salon.com', 'New Booking - Test User', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:27:35'),
(195, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:27:37'),
(196, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:28:01'),
(197, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:28:03'),
(198, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:28:05'),
(199, 'info@salon.com', 'New Booking - dsdsd', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:28:07'),
(200, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:28:09'),
(201, 'info@salon.com', 'New Booking - Dinah', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:28:11'),
(202, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:28:13'),
(203, 'info@salon.com', 'New Booking - Test User', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:28:16'),
(204, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'failed', 'PHP-mail()-returned-false', '2026-02-19 11:28:18'),
(205, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', 'sent', 'PHPMailer-Gmail', '2026-02-19 11:30:33'),
(206, 'info@salon.com', 'New Booking - Asom', 'sent', 'PHPMailer-Gmail', '2026-02-19 11:30:36'),
(207, 'fdinahmae12@gmail.com', 'Booking Confirmation - Premium Salon', 'sent', 'PHPMailer-Gmail', '2026-02-19 11:31:48'),
(208, 'info@salon.com', 'New Booking - dinahsdsds', 'sent', 'PHPMailer-Gmail', '2026-02-19 11:31:52'),
(209, 'romartablanza28@gmail.com', 'Booking Confirmation - Premium Salon', 'sent', 'PHPMailer-Gmail', '2026-02-20 01:14:10'),
(210, 'info@salon.com', 'New Booking - ro', 'sent', 'PHPMailer-Gmail', '2026-02-20 01:14:15'),
(211, 'ESTELALUMBO03@GMAIL.COM', 'Booking Confirmation - Premium Salon', 'sent', 'PHPMailer-Gmail', '2026-02-20 02:09:51'),
(212, 'info@salon.com', 'New Booking - ESTELA MARIE E. LUMBO', 'sent', 'PHPMailer-Gmail', '2026-02-20 02:09:55'),
(213, 'tablanza1991@gmail.com', 'Booking Confirmation - Premium Salon', 'sent', 'PHPMailer-Gmail', '2026-02-20 03:20:23'),
(214, 'info@salon.com', 'New Booking - FFGDFG', 'sent', 'PHPMailer-Gmail', '2026-02-20 03:20:27'),
(215, 'tablanza1991@gmail.com', 'Booking Confirmation - Premium Salon', 'sent', 'PHPMailer-Gmail', '2026-02-20 03:53:29'),
(216, 'info@salon.com', 'New Booking - roar', 'sent', 'PHPMailer-Gmail', '2026-02-20 03:53:33'),
(217, 'romartablanza28@gmail.com', 'Booking Confirmation - Premium Salon', 'sent', 'PHPMailer-Gmail', '2026-02-20 04:03:07'),
(218, 'info@salon.com', 'New Booking - romar', 'sent', 'PHPMailer-Gmail', '2026-02-20 04:03:10'),
(219, 'davidxspncr13@gmail.com', 'Booking Confirmation - Premium Salon', 'sent', 'PHPMailer-Gmail', '2026-02-20 05:12:04'),
(220, 'info@salon.com', 'New Booking - asdasd', 'sent', 'PHPMailer-Gmail', '2026-02-20 05:12:08'),
(221, 'davidxspncr13@gmail.com', 'Booking Status Update - Premium Salon', 'sent', 'PHPMailer-Gmail', '2026-02-20 05:14:04'),
(222, 'davidxspncr13@gmail.com', 'Booking Status Update - Premium Salon', 'sent', 'PHPMailer-Gmail', '2026-02-20 05:14:11'),
(223, 'romartablanza28@gmail.com', 'Booking Confirmation - Premium Salon', 'sent', 'PHPMailer-Gmail', '2026-02-20 05:35:48'),
(224, 'info@salon.com', 'New Booking - ro', 'sent', 'PHPMailer-Gmail', '2026-02-20 05:35:52'),
(225, 'tablanza1991@gmail.com', 'Booking Confirmation - Premium Salon', 'sent', 'PHPMailer-Gmail', '2026-02-20 06:08:40'),
(226, 'info@salon.com', 'New Booking - ro', 'sent', 'PHPMailer-Gmail', '2026-02-20 06:08:44');

-- --------------------------------------------------------

--
-- Table structure for table `email_queue`
--

CREATE TABLE `email_queue` (
  `id` int(11) NOT NULL,
  `to_email` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `body` longtext NOT NULL,
  `priority` enum('low','normal','high') DEFAULT 'normal',
  `status` enum('pending','sent','failed') DEFAULT 'pending',
  `attempts` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `sent_at` timestamp NULL DEFAULT NULL,
  `error_message` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `email_queue`
--

INSERT INTO `email_queue` (`id`, `to_email`, `subject`, `body`, `priority`, `status`, `attempts`, `created_at`, `sent_at`, `error_message`) VALUES
(1, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\'>\r\n        <div style=\'background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\'>\r\n            <h2 style=\'color: #333; text-align: center;\'>Booking Confirmation</h2>\r\n            <p style=\'color: #666; font-size: 14px;\'>Dear JOHN REY T. BOAQUIÑA,</p>\r\n            \r\n            <p style=\'color: #666; font-size: 14px;\'>Thank you for booking with us! Your appointment has been confirmed.</p>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-left: 4px solid #8b5cf6; margin: 20px 0;\'>\r\n                <h3 style=\'color: #333; margin: 0 0 10px 0;\'>Booking Details</h3>\r\n                <p style=\'margin: 5px 0;\'><strong>Booking ID:</strong> #6</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Service:</strong> Eyebrow Threading</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Date:</strong> 2026-02-21</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Time:</strong> 09:00</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Price:</strong> $15.00</p>\r\n            </div>\r\n            \r\n            <div style=\'background-color: #f0f0f0; padding: 15px; border-radius: 4px; margin: 20px 0;\'>\r\n                <h4 style=\'color: #333; margin: 0 0 10px 0;\'>Salon Information</h4>\r\n                <p style=\'margin: 5px 0;\'><strong>Premium Salon</strong></p>\r\n                <p style=\'margin: 5px 0;\'>📞 +1 (555) 123-4567</p>\r\n                <p style=\'margin: 5px 0;\'>📧 info@salon.com</p>\r\n            </div>\r\n            \r\n            <p style=\'color: #999; font-size: 12px; margin-top: 20px;\'>\r\n                Please arrive 10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.\r\n            </p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 09:51:18', NULL, 'send failed after max attempts'),
(2, 'info@salon.com', 'New Booking - JOHN REY T. BOAQUIÑA', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'background-color: white; padding: 20px; border-radius: 8px;\'>\r\n            <h2 style=\'color: #333;\'>New Booking Received</h2>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-radius: 4px;\'>\r\n                <p><strong>Client Name:</strong> JOHN REY T. BOAQUIÑA</p>\r\n                <p><strong>Email:</strong> johnreyboaquina@gmail.com</p>\r\n                <p><strong>Phone:</strong> 09454791000</p>\r\n                <p><strong>Service:</strong> Eyebrow Threading</p>\r\n                <p><strong>Date:</strong> 2026-02-21</p>\r\n                <p><strong>Time:</strong> 09:00</p>\r\n            </div>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 09:51:20', NULL, 'send failed after max attempts'),
(3, 'johnreyboaquina@gmail.com', 'Salon Booking System - Notification Test', '<h2>Email Notification System Test</h2>\r\n<p>This is a test of your email notification system.</p>\r\n<p><strong>System Info:</strong></p>\r\n<ul>\r\n    <li>Salon: Premium Salon</li>\r\n    <li>Email: info@salon.com</li>\r\n    <li>Test Time: 2026-02-19 10:53:30</li>\r\n</ul>\r\n<p>If you received this email, your email notification system is working!</p>', 'high', 'failed', 3, '2026-02-19 09:53:30', NULL, 'send failed after max attempts'),
(4, 'johnreyboaquina@gmail.com', 'Salon Booking System - Notification Test', '<h2>Email Notification System Test</h2>\r\n<p>This is a test of your email notification system.</p>\r\n<p><strong>System Info:</strong></p>\r\n<ul>\r\n    <li>Salon: Premium Salon</li>\r\n    <li>Email: info@salon.com</li>\r\n    <li>Test Time: 2026-02-19 10:54:00</li>\r\n</ul>\r\n<p>If you received this email, your email notification system is working!</p>', 'high', 'failed', 3, '2026-02-19 09:54:00', NULL, 'send failed after max attempts'),
(5, 'johnreyboaquina@gmail.com', 'Queue Test', '<h1>Test</h1>', 'high', 'failed', 3, '2026-02-19 09:54:19', NULL, 'send failed after max attempts'),
(6, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\'>\r\n        <div style=\'background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\'>\r\n            <h2 style=\'color: #333; text-align: center;\'>Booking Confirmation</h2>\r\n            <p style=\'color: #666; font-size: 14px;\'>Dear JOHN REY T. BOAQUIÑA,</p>\r\n            \r\n            <p style=\'color: #666; font-size: 14px;\'>Thank you for booking with us! Your appointment has been confirmed.</p>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-left: 4px solid #8b5cf6; margin: 20px 0;\'>\r\n                <h3 style=\'color: #333; margin: 0 0 10px 0;\'>Booking Details</h3>\r\n                <p style=\'margin: 5px 0;\'><strong>Booking ID:</strong> #7</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Service:</strong> Hair Cut</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Date:</strong> 2026-02-21</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Time:</strong> 09:30</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Price:</strong> $25.00</p>\r\n            </div>\r\n            \r\n            <div style=\'background-color: #f0f0f0; padding: 15px; border-radius: 4px; margin: 20px 0;\'>\r\n                <h4 style=\'color: #333; margin: 0 0 10px 0;\'>Salon Information</h4>\r\n                <p style=\'margin: 5px 0;\'><strong>Premium Salon</strong></p>\r\n                <p style=\'margin: 5px 0;\'>📞 +1 (555) 123-4567</p>\r\n                <p style=\'margin: 5px 0;\'>📧 info@salon.com</p>\r\n            </div>\r\n            \r\n            <p style=\'color: #999; font-size: 12px; margin-top: 20px;\'>\r\n                Please arrive 10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.\r\n            </p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 09:56:18', NULL, 'send failed after max attempts'),
(7, 'info@salon.com', 'New Booking - JOHN REY T. BOAQUIÑA', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'background-color: white; padding: 20px; border-radius: 8px;\'>\r\n            <h2 style=\'color: #333;\'>New Booking Received</h2>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-radius: 4px;\'>\r\n                <p><strong>Client Name:</strong> JOHN REY T. BOAQUIÑA</p>\r\n                <p><strong>Email:</strong> johnreyboaquina@gmail.com</p>\r\n                <p><strong>Phone:</strong> 09454791000</p>\r\n                <p><strong>Service:</strong> Hair Cut</p>\r\n                <p><strong>Date:</strong> 2026-02-21</p>\r\n                <p><strong>Time:</strong> 09:30</p>\r\n            </div>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 09:56:20', NULL, 'send failed after max attempts'),
(8, 'johnreyboaquina@gmail.com', 'Booking Status Update - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'padding: 20px;\'>\r\n            <h2 style=\'color: #333;\'>Booking Status Update</h2>\r\n            <p>Dear JOHN REY T. BOAQUIÑA,</p>\r\n            <p>Your appointment is confirmed.</p>\r\n            <p><strong>Service:</strong> Hair Cut</p>\r\n            <p><strong>Booking ID:</strong> #7</p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 09:57:31', NULL, 'send failed after max attempts'),
(9, 'johnreyboaquina@gmail.com', 'Queue Test', '<h1>Test</h1>', 'high', 'failed', 3, '2026-02-19 10:15:42', NULL, 'send failed after max attempts'),
(10, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\'>\r\n        <div style=\'background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\'>\r\n            <h2 style=\'color: #333; text-align: center;\'>Booking Confirmation</h2>\r\n            <p style=\'color: #666; font-size: 14px;\'>Dear dsdsd,</p>\r\n            \r\n            <p style=\'color: #666; font-size: 14px;\'>Thank you for booking with us! Your appointment has been confirmed.</p>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-left: 4px solid #8b5cf6; margin: 20px 0;\'>\r\n                <h3 style=\'color: #333; margin: 0 0 10px 0;\'>Booking Details</h3>\r\n                <p style=\'margin: 5px 0;\'><strong>Booking ID:</strong> #8</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Service:</strong> Massage Therapy</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Date:</strong> 2026-02-21</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Time:</strong> 16:00</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Price:</strong> $65.00</p>\r\n            </div>\r\n            \r\n            <div style=\'background-color: #f0f0f0; padding: 15px; border-radius: 4px; margin: 20px 0;\'>\r\n                <h4 style=\'color: #333; margin: 0 0 10px 0;\'>Salon Information</h4>\r\n                <p style=\'margin: 5px 0;\'><strong>Premium Salon</strong></p>\r\n                <p style=\'margin: 5px 0;\'>📞 +1 (555) 123-4567</p>\r\n                <p style=\'margin: 5px 0;\'>📧 info@salon.com</p>\r\n            </div>\r\n            \r\n            <p style=\'color: #999; font-size: 12px; margin-top: 20px;\'>\r\n                Please arrive 10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.\r\n            </p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 10:16:47', NULL, 'send failed after max attempts'),
(11, 'info@salon.com', 'New Booking - dsdsd', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'background-color: white; padding: 20px; border-radius: 8px;\'>\r\n            <h2 style=\'color: #333;\'>New Booking Received</h2>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-radius: 4px;\'>\r\n                <p><strong>Client Name:</strong> dsdsd</p>\r\n                <p><strong>Email:</strong> johnreyboaquina@gmail.com</p>\r\n                <p><strong>Phone:</strong> 09454791000</p>\r\n                <p><strong>Service:</strong> Massage Therapy</p>\r\n                <p><strong>Date:</strong> 2026-02-21</p>\r\n                <p><strong>Time:</strong> 16:00</p>\r\n            </div>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'sent', 0, '2026-02-19 10:16:49', '2026-02-19 11:26:29', NULL),
(12, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\'>\r\n        <div style=\'background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\'>\r\n            <h2 style=\'color: #333; text-align: center;\'>Booking Confirmation</h2>\r\n            <p style=\'color: #666; font-size: 14px;\'>Dear dsdsd,</p>\r\n            \r\n            <p style=\'color: #666; font-size: 14px;\'>Thank you for booking with us! Your appointment has been confirmed.</p>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-left: 4px solid #8b5cf6; margin: 20px 0;\'>\r\n                <h3 style=\'color: #333; margin: 0 0 10px 0;\'>Booking Details</h3>\r\n                <p style=\'margin: 5px 0;\'><strong>Booking ID:</strong> #9</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Service:</strong> Massage Therapy</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Date:</strong> 2026-02-24</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Time:</strong> 13:00</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Price:</strong> $65.00</p>\r\n            </div>\r\n            \r\n            <div style=\'background-color: #f0f0f0; padding: 15px; border-radius: 4px; margin: 20px 0;\'>\r\n                <h4 style=\'color: #333; margin: 0 0 10px 0;\'>Salon Information</h4>\r\n                <p style=\'margin: 5px 0;\'><strong>Premium Salon</strong></p>\r\n                <p style=\'margin: 5px 0;\'>📞 +1 (555) 123-4567</p>\r\n                <p style=\'margin: 5px 0;\'>📧 info@salon.com</p>\r\n            </div>\r\n            \r\n            <p style=\'color: #999; font-size: 12px; margin-top: 20px;\'>\r\n                Please arrive 10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.\r\n            </p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 10:42:46', NULL, 'send failed after max attempts'),
(13, 'info@salon.com', 'New Booking - dsdsd', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'background-color: white; padding: 20px; border-radius: 8px;\'>\r\n            <h2 style=\'color: #333;\'>New Booking Received</h2>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-radius: 4px;\'>\r\n                <p><strong>Client Name:</strong> dsdsd</p>\r\n                <p><strong>Email:</strong> johnreyboaquina@gmail.com</p>\r\n                <p><strong>Phone:</strong> 09454791000</p>\r\n                <p><strong>Service:</strong> Massage Therapy</p>\r\n                <p><strong>Date:</strong> 2026-02-24</p>\r\n                <p><strong>Time:</strong> 13:00</p>\r\n            </div>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 10:42:48', NULL, 'send failed after max attempts'),
(14, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\'>\r\n        <div style=\'background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\'>\r\n            <h2 style=\'color: #333; text-align: center;\'>Booking Confirmation</h2>\r\n            <p style=\'color: #666; font-size: 14px;\'>Dear dsdsd,</p>\r\n            \r\n            <p style=\'color: #666; font-size: 14px;\'>Thank you for booking with us! Your appointment has been confirmed.</p>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-left: 4px solid #8b5cf6; margin: 20px 0;\'>\r\n                <h3 style=\'color: #333; margin: 0 0 10px 0;\'>Booking Details</h3>\r\n                <p style=\'margin: 5px 0;\'><strong>Booking ID:</strong> #10</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Service:</strong> Gel Manicure</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Date:</strong> 2026-02-24</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Time:</strong> 10:00</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Price:</strong> $50.00</p>\r\n            </div>\r\n            \r\n            <div style=\'background-color: #f0f0f0; padding: 15px; border-radius: 4px; margin: 20px 0;\'>\r\n                <h4 style=\'color: #333; margin: 0 0 10px 0;\'>Salon Information</h4>\r\n                <p style=\'margin: 5px 0;\'><strong>Premium Salon</strong></p>\r\n                <p style=\'margin: 5px 0;\'>📞 +1 (555) 123-4567</p>\r\n                <p style=\'margin: 5px 0;\'>📧 info@salon.com</p>\r\n            </div>\r\n            \r\n            <p style=\'color: #999; font-size: 12px; margin-top: 20px;\'>\r\n                Please arrive 10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.\r\n            </p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 10:47:54', NULL, 'send failed after max attempts'),
(15, 'info@salon.com', 'New Booking - dsdsd', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'background-color: white; padding: 20px; border-radius: 8px;\'>\r\n            <h2 style=\'color: #333;\'>New Booking Received</h2>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-radius: 4px;\'>\r\n                <p><strong>Client Name:</strong> dsdsd</p>\r\n                <p><strong>Email:</strong> johnreyboaquina@gmail.com</p>\r\n                <p><strong>Phone:</strong> 09454791000</p>\r\n                <p><strong>Service:</strong> Gel Manicure</p>\r\n                <p><strong>Date:</strong> 2026-02-24</p>\r\n                <p><strong>Time:</strong> 10:00</p>\r\n            </div>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 10:47:56', NULL, 'send failed after max attempts'),
(16, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\'>\r\n        <div style=\'background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\'>\r\n            <h2 style=\'color: #333; text-align: center;\'>Booking Confirmation</h2>\r\n            <p style=\'color: #666; font-size: 14px;\'>Dear Dinah,</p>\r\n            \r\n            <p style=\'color: #666; font-size: 14px;\'>Thank you for booking with us! Your appointment has been confirmed.</p>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-left: 4px solid #8b5cf6; margin: 20px 0;\'>\r\n                <h3 style=\'color: #333; margin: 0 0 10px 0;\'>Booking Details</h3>\r\n                <p style=\'margin: 5px 0;\'><strong>Booking ID:</strong> #11</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Service:</strong> Hair Styling</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Date:</strong> 2026-02-24</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Time:</strong> 09:45</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Price:</strong> $45.00</p>\r\n            </div>\r\n            \r\n            <div style=\'background-color: #f0f0f0; padding: 15px; border-radius: 4px; margin: 20px 0;\'>\r\n                <h4 style=\'color: #333; margin: 0 0 10px 0;\'>Salon Information</h4>\r\n                <p style=\'margin: 5px 0;\'><strong>Premium Salon</strong></p>\r\n                <p style=\'margin: 5px 0;\'>📞 +1 (555) 123-4567</p>\r\n                <p style=\'margin: 5px 0;\'>📧 info@salon.com</p>\r\n            </div>\r\n            \r\n            <p style=\'color: #999; font-size: 12px; margin-top: 20px;\'>\r\n                Please arrive 10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.\r\n            </p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 10:54:32', NULL, 'send failed after max attempts'),
(17, 'info@salon.com', 'New Booking - Dinah', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'background-color: white; padding: 20px; border-radius: 8px;\'>\r\n            <h2 style=\'color: #333;\'>New Booking Received</h2>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-radius: 4px;\'>\r\n                <p><strong>Client Name:</strong> Dinah</p>\r\n                <p><strong>Email:</strong> johnreyboaquina@gmail.com</p>\r\n                <p><strong>Phone:</strong> 09454791000</p>\r\n                <p><strong>Service:</strong> Hair Styling</p>\r\n                <p><strong>Date:</strong> 2026-02-24</p>\r\n                <p><strong>Time:</strong> 09:45</p>\r\n            </div>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 10:54:34', NULL, 'send failed after max attempts'),
(18, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\'>\r\n        <div style=\'background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\'>\r\n            <h2 style=\'color: #333; text-align: center;\'>Booking Confirmation</h2>\r\n            <p style=\'color: #666; font-size: 14px;\'>Dear Test User,</p>\r\n            \r\n            <p style=\'color: #666; font-size: 14px;\'>Thank you for booking with us! Your appointment has been confirmed.</p>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-left: 4px solid #8b5cf6; margin: 20px 0;\'>\r\n                <h3 style=\'color: #333; margin: 0 0 10px 0;\'>Booking Details</h3>\r\n                <p style=\'margin: 5px 0;\'><strong>Booking ID:</strong> #12</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Service:</strong> Hair Cut</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Date:</strong> 2026-02-20</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Time:</strong> 10:00</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Price:</strong> $25.00</p>\r\n            </div>\r\n            \r\n            <div style=\'background-color: #f0f0f0; padding: 15px; border-radius: 4px; margin: 20px 0;\'>\r\n                <h4 style=\'color: #333; margin: 0 0 10px 0;\'>Salon Information</h4>\r\n                <p style=\'margin: 5px 0;\'><strong>Premium Salon</strong></p>\r\n                <p style=\'margin: 5px 0;\'>📞 +1 (555) 123-4567</p>\r\n                <p style=\'margin: 5px 0;\'>📧 info@salon.com</p>\r\n            </div>\r\n            \r\n            <p style=\'color: #999; font-size: 12px; margin-top: 20px;\'>\r\n                Please arrive 10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.\r\n            </p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 10:57:40', NULL, 'send failed after max attempts'),
(19, 'info@salon.com', 'New Booking - Test User', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'background-color: white; padding: 20px; border-radius: 8px;\'>\r\n            <h2 style=\'color: #333;\'>New Booking Received</h2>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-radius: 4px;\'>\r\n                <p><strong>Client Name:</strong> Test User</p>\r\n                <p><strong>Email:</strong> johnreyboaquina@gmail.com</p>\r\n                <p><strong>Phone:</strong> +1234567890</p>\r\n                <p><strong>Service:</strong> Hair Cut</p>\r\n                <p><strong>Date:</strong> 2026-02-20</p>\r\n                <p><strong>Time:</strong> 10:00</p>\r\n            </div>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 10:57:42', NULL, 'send failed after max attempts'),
(20, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\'>\r\n        <div style=\'background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\'>\r\n            <h2 style=\'color: #333; text-align: center;\'>Booking Confirmation</h2>\r\n            <p style=\'color: #666; font-size: 14px;\'>Dear Dinah mae,</p>\r\n            \r\n            <p style=\'color: #666; font-size: 14px;\'>Thank you for booking with us! Your appointment has been confirmed.</p>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-left: 4px solid #8b5cf6; margin: 20px 0;\'>\r\n                <h3 style=\'color: #333; margin: 0 0 10px 0;\'>Booking Details</h3>\r\n                <p style=\'margin: 5px 0;\'><strong>Booking ID:</strong> #13</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Service:</strong> Eyelash Extensions</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Date:</strong> 2026-02-24</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Time:</strong> 10:00</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Price:</strong> $70.00</p>\r\n            </div>\r\n            \r\n            <div style=\'background-color: #f0f0f0; padding: 15px; border-radius: 4px; margin: 20px 0;\'>\r\n                <h4 style=\'color: #333; margin: 0 0 10px 0;\'>Salon Information</h4>\r\n                <p style=\'margin: 5px 0;\'><strong>Premium Salon</strong></p>\r\n                <p style=\'margin: 5px 0;\'>📞 +1 (555) 123-4567</p>\r\n                <p style=\'margin: 5px 0;\'>📧 info@salon.com</p>\r\n            </div>\r\n            \r\n            <p style=\'color: #999; font-size: 12px; margin-top: 20px;\'>\r\n                Please arrive 10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.\r\n            </p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 11:03:37', NULL, 'send failed after max attempts'),
(21, 'info@salon.com', 'New Booking - Dinah mae', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'background-color: white; padding: 20px; border-radius: 8px;\'>\r\n            <h2 style=\'color: #333;\'>New Booking Received</h2>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-radius: 4px;\'>\r\n                <p><strong>Client Name:</strong> Dinah mae</p>\r\n                <p><strong>Email:</strong> johnreyboaquina@gmail.com</p>\r\n                <p><strong>Phone:</strong> 09454791000</p>\r\n                <p><strong>Service:</strong> Eyelash Extensions</p>\r\n                <p><strong>Date:</strong> 2026-02-24</p>\r\n                <p><strong>Time:</strong> 10:00</p>\r\n            </div>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 11:03:39', NULL, 'send failed after max attempts'),
(22, 'fdinahmae12@gmail.com', 'Booking Confirmation - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\'>\r\n        <div style=\'background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\'>\r\n            <h2 style=\'color: #333; text-align: center;\'>Booking Confirmation</h2>\r\n            <p style=\'color: #666; font-size: 14px;\'>Dear john daniel,</p>\r\n            \r\n            <p style=\'color: #666; font-size: 14px;\'>Thank you for booking with us! Your appointment has been confirmed.</p>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-left: 4px solid #8b5cf6; margin: 20px 0;\'>\r\n                <h3 style=\'color: #333; margin: 0 0 10px 0;\'>Booking Details</h3>\r\n                <p style=\'margin: 5px 0;\'><strong>Booking ID:</strong> #14</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Service:</strong> Massage Therapy</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Date:</strong> 2026-02-20</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Time:</strong> 16:00</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Price:</strong> $65.00</p>\r\n            </div>\r\n            \r\n            <div style=\'background-color: #f0f0f0; padding: 15px; border-radius: 4px; margin: 20px 0;\'>\r\n                <h4 style=\'color: #333; margin: 0 0 10px 0;\'>Salon Information</h4>\r\n                <p style=\'margin: 5px 0;\'><strong>Premium Salon</strong></p>\r\n                <p style=\'margin: 5px 0;\'>📞 +1 (555) 123-4567</p>\r\n                <p style=\'margin: 5px 0;\'>📧 info@salon.com</p>\r\n            </div>\r\n            \r\n            <p style=\'color: #999; font-size: 12px; margin-top: 20px;\'>\r\n                Please arrive 10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.\r\n            </p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 11:06:53', NULL, 'send failed after max attempts'),
(23, 'info@salon.com', 'New Booking - john daniel', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'background-color: white; padding: 20px; border-radius: 8px;\'>\r\n            <h2 style=\'color: #333;\'>New Booking Received</h2>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-radius: 4px;\'>\r\n                <p><strong>Client Name:</strong> john daniel</p>\r\n                <p><strong>Email:</strong> fdinahmae12@gmail.com</p>\r\n                <p><strong>Phone:</strong> 09454791000</p>\r\n                <p><strong>Service:</strong> Massage Therapy</p>\r\n                <p><strong>Date:</strong> 2026-02-20</p>\r\n                <p><strong>Time:</strong> 16:00</p>\r\n            </div>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 11:06:55', NULL, 'send failed after max attempts'),
(24, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\'>\r\n        <div style=\'background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\'>\r\n            <h2 style=\'color: #333; text-align: center;\'>Booking Confirmation</h2>\r\n            <p style=\'color: #666; font-size: 14px;\'>Dear JOHN REY T. BOAQUIÑA,</p>\r\n            \r\n            <p style=\'color: #666; font-size: 14px;\'>Thank you for booking with us! Your appointment has been confirmed.</p>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-left: 4px solid #8b5cf6; margin: 20px 0;\'>\r\n                <h3 style=\'color: #333; margin: 0 0 10px 0;\'>Booking Details</h3>\r\n                <p style=\'margin: 5px 0;\'><strong>Booking ID:</strong> #15</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Service:</strong> Massage Therapy</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Date:</strong> 2026-03-06</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Time:</strong> 10:00</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Price:</strong> $65.00</p>\r\n            </div>\r\n            \r\n            <div style=\'background-color: #f0f0f0; padding: 15px; border-radius: 4px; margin: 20px 0;\'>\r\n                <h4 style=\'color: #333; margin: 0 0 10px 0;\'>Salon Information</h4>\r\n                <p style=\'margin: 5px 0;\'><strong>Premium Salon</strong></p>\r\n                <p style=\'margin: 5px 0;\'>📞 +1 (555) 123-4567</p>\r\n                <p style=\'margin: 5px 0;\'>📧 info@salon.com</p>\r\n            </div>\r\n            \r\n            <p style=\'color: #999; font-size: 12px; margin-top: 20px;\'>\r\n                Please arrive 10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.\r\n            </p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 11:08:38', NULL, 'send failed after max attempts'),
(25, 'info@salon.com', 'New Booking - JOHN REY T. BOAQUIÑA', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'background-color: white; padding: 20px; border-radius: 8px;\'>\r\n            <h2 style=\'color: #333;\'>New Booking Received</h2>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-radius: 4px;\'>\r\n                <p><strong>Client Name:</strong> JOHN REY T. BOAQUIÑA</p>\r\n                <p><strong>Email:</strong> johnreyboaquina@gmail.com</p>\r\n                <p><strong>Phone:</strong> 09454791000</p>\r\n                <p><strong>Service:</strong> Massage Therapy</p>\r\n                <p><strong>Date:</strong> 2026-03-06</p>\r\n                <p><strong>Time:</strong> 10:00</p>\r\n            </div>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 11:08:40', NULL, 'send failed after max attempts'),
(26, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\'>\r\n        <div style=\'background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\'>\r\n            <h2 style=\'color: #333; text-align: center;\'>Booking Confirmation</h2>\r\n            <p style=\'color: #666; font-size: 14px;\'>Dear ffffffffffffffff,</p>\r\n            \r\n            <p style=\'color: #666; font-size: 14px;\'>Thank you for booking with us! Your appointment has been confirmed.</p>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-left: 4px solid #8b5cf6; margin: 20px 0;\'>\r\n                <h3 style=\'color: #333; margin: 0 0 10px 0;\'>Booking Details</h3>\r\n                <p style=\'margin: 5px 0;\'><strong>Booking ID:</strong> #16</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Service:</strong> Hair Styling</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Date:</strong> 2026-03-06</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Time:</strong> 09:00</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Price:</strong> $45.00</p>\r\n            </div>\r\n            \r\n            <div style=\'background-color: #f0f0f0; padding: 15px; border-radius: 4px; margin: 20px 0;\'>\r\n                <h4 style=\'color: #333; margin: 0 0 10px 0;\'>Salon Information</h4>\r\n                <p style=\'margin: 5px 0;\'><strong>Premium Salon</strong></p>\r\n                <p style=\'margin: 5px 0;\'>📞 +1 (555) 123-4567</p>\r\n                <p style=\'margin: 5px 0;\'>📧 info@salon.com</p>\r\n            </div>\r\n            \r\n            <p style=\'color: #999; font-size: 12px; margin-top: 20px;\'>\r\n                Please arrive 10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.\r\n            </p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 11:09:28', NULL, 'send failed after max attempts'),
(27, 'info@salon.com', 'New Booking - ffffffffffffffff', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'background-color: white; padding: 20px; border-radius: 8px;\'>\r\n            <h2 style=\'color: #333;\'>New Booking Received</h2>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-radius: 4px;\'>\r\n                <p><strong>Client Name:</strong> ffffffffffffffff</p>\r\n                <p><strong>Email:</strong> johnreyboaquina@gmail.com</p>\r\n                <p><strong>Phone:</strong> 09454791000</p>\r\n                <p><strong>Service:</strong> Hair Styling</p>\r\n                <p><strong>Date:</strong> 2026-03-06</p>\r\n                <p><strong>Time:</strong> 09:00</p>\r\n            </div>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 11:09:30', NULL, 'send failed after max attempts'),
(28, 'fdinahmae12@gmail.com', 'Booking Confirmation - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\'>\r\n        <div style=\'background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\'>\r\n            <h2 style=\'color: #333; text-align: center;\'>Booking Confirmation</h2>\r\n            <p style=\'color: #666; font-size: 14px;\'>Dear ff,</p>\r\n            \r\n            <p style=\'color: #666; font-size: 14px;\'>Thank you for booking with us! Your appointment has been confirmed.</p>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-left: 4px solid #8b5cf6; margin: 20px 0;\'>\r\n                <h3 style=\'color: #333; margin: 0 0 10px 0;\'>Booking Details</h3>\r\n                <p style=\'margin: 5px 0;\'><strong>Booking ID:</strong> #17</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Service:</strong> Manicure</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Date:</strong> 2026-03-06</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Time:</strong> 09:45</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Price:</strong> $35.00</p>\r\n            </div>\r\n            \r\n            <div style=\'background-color: #f0f0f0; padding: 15px; border-radius: 4px; margin: 20px 0;\'>\r\n                <h4 style=\'color: #333; margin: 0 0 10px 0;\'>Salon Information</h4>\r\n                <p style=\'margin: 5px 0;\'><strong>Premium Salon</strong></p>\r\n                <p style=\'margin: 5px 0;\'>📞 +1 (555) 123-4567</p>\r\n                <p style=\'margin: 5px 0;\'>📧 info@salon.com</p>\r\n            </div>\r\n            \r\n            <p style=\'color: #999; font-size: 12px; margin-top: 20px;\'>\r\n                Please arrive 10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.\r\n            </p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 11:17:12', NULL, 'send failed after max attempts'),
(29, 'info@salon.com', 'New Booking - ff', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'background-color: white; padding: 20px; border-radius: 8px;\'>\r\n            <h2 style=\'color: #333;\'>New Booking Received</h2>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-radius: 4px;\'>\r\n                <p><strong>Client Name:</strong> ff</p>\r\n                <p><strong>Email:</strong> fdinahmae12@gmail.com</p>\r\n                <p><strong>Phone:</strong> 09454791000</p>\r\n                <p><strong>Service:</strong> Manicure</p>\r\n                <p><strong>Date:</strong> 2026-03-06</p>\r\n                <p><strong>Time:</strong> 09:45</p>\r\n            </div>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 11:17:14', NULL, 'send failed after max attempts'),
(30, 'fdinahmae12@gmail.com', 'Booking Status Update - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'padding: 20px;\'>\r\n            <h2 style=\'color: #333;\'>Booking Status Update</h2>\r\n            <p>Dear ff,</p>\r\n            <p>Your appointment is confirmed.</p>\r\n            <p><strong>Service:</strong> Manicure</p>\r\n            <p><strong>Booking ID:</strong> #17</p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'failed', 3, '2026-02-19 11:19:29', NULL, 'send failed after max attempts'),
(31, 'johnreyboaquina@gmail.com', 'Booking Confirmation - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\'>\r\n        <div style=\'background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\'>\r\n            <h2 style=\'color: #333; text-align: center;\'>Booking Confirmation</h2>\r\n            <p style=\'color: #666; font-size: 14px;\'>Dear Asom,</p>\r\n            \r\n            <p style=\'color: #666; font-size: 14px;\'>Thank you for booking with us! Your appointment has been confirmed.</p>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-left: 4px solid #8b5cf6; margin: 20px 0;\'>\r\n                <h3 style=\'color: #333; margin: 0 0 10px 0;\'>Booking Details</h3>\r\n                <p style=\'margin: 5px 0;\'><strong>Booking ID:</strong> #18</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Service:</strong> Manicure</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Date:</strong> 2026-03-06</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Time:</strong> 12:00</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Price:</strong> $35.00</p>\r\n            </div>\r\n            \r\n            <div style=\'background-color: #f0f0f0; padding: 15px; border-radius: 4px; margin: 20px 0;\'>\r\n                <h4 style=\'color: #333; margin: 0 0 10px 0;\'>Salon Information</h4>\r\n                <p style=\'margin: 5px 0;\'><strong>Premium Salon</strong></p>\r\n                <p style=\'margin: 5px 0;\'>📞 +1 (555) 123-4567</p>\r\n                <p style=\'margin: 5px 0;\'>📧 info@salon.com</p>\r\n            </div>\r\n            \r\n            <p style=\'color: #999; font-size: 12px; margin-top: 20px;\'>\r\n                Please arrive 10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.\r\n            </p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'sent', 0, '2026-02-19 11:30:28', '2026-02-19 11:30:33', NULL),
(32, 'info@salon.com', 'New Booking - Asom', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'background-color: white; padding: 20px; border-radius: 8px;\'>\r\n            <h2 style=\'color: #333;\'>New Booking Received</h2>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-radius: 4px;\'>\r\n                <p><strong>Client Name:</strong> Asom</p>\r\n                <p><strong>Email:</strong> johnreyboaquina@gmail.com</p>\r\n                <p><strong>Phone:</strong> 09454791000</p>\r\n                <p><strong>Service:</strong> Manicure</p>\r\n                <p><strong>Date:</strong> 2026-03-06</p>\r\n                <p><strong>Time:</strong> 12:00</p>\r\n            </div>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'sent', 0, '2026-02-19 11:30:33', '2026-02-19 11:30:36', NULL),
(33, 'fdinahmae12@gmail.com', 'Booking Confirmation - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\'>\r\n        <div style=\'background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\'>\r\n            <h2 style=\'color: #333; text-align: center;\'>Booking Confirmation</h2>\r\n            <p style=\'color: #666; font-size: 14px;\'>Dear dinahsdsds,</p>\r\n            \r\n            <p style=\'color: #666; font-size: 14px;\'>Thank you for booking with us! Your appointment has been confirmed.</p>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-left: 4px solid #8b5cf6; margin: 20px 0;\'>\r\n                <h3 style=\'color: #333; margin: 0 0 10px 0;\'>Booking Details</h3>\r\n                <p style=\'margin: 5px 0;\'><strong>Booking ID:</strong> #19</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Service:</strong> Hair Styling</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Date:</strong> 2026-03-06</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Time:</strong> 11:15</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Price:</strong> $45.00</p>\r\n            </div>\r\n            \r\n            <div style=\'background-color: #f0f0f0; padding: 15px; border-radius: 4px; margin: 20px 0;\'>\r\n                <h4 style=\'color: #333; margin: 0 0 10px 0;\'>Salon Information</h4>\r\n                <p style=\'margin: 5px 0;\'><strong>Premium Salon</strong></p>\r\n                <p style=\'margin: 5px 0;\'>📞 +1 (555) 123-4567</p>\r\n                <p style=\'margin: 5px 0;\'>📧 info@salon.com</p>\r\n            </div>\r\n            \r\n            <p style=\'color: #999; font-size: 12px; margin-top: 20px;\'>\r\n                Please arrive 10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.\r\n            </p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'sent', 0, '2026-02-19 11:31:44', '2026-02-19 11:31:48', NULL),
(34, 'info@salon.com', 'New Booking - dinahsdsds', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'background-color: white; padding: 20px; border-radius: 8px;\'>\r\n            <h2 style=\'color: #333;\'>New Booking Received</h2>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-radius: 4px;\'>\r\n                <p><strong>Client Name:</strong> dinahsdsds</p>\r\n                <p><strong>Email:</strong> fdinahmae12@gmail.com</p>\r\n                <p><strong>Phone:</strong> 09454791000</p>\r\n                <p><strong>Service:</strong> Hair Styling</p>\r\n                <p><strong>Date:</strong> 2026-03-06</p>\r\n                <p><strong>Time:</strong> 11:15</p>\r\n            </div>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'sent', 0, '2026-02-19 11:31:48', '2026-02-19 11:31:52', NULL),
(35, 'romartablanza28@gmail.com', 'Booking Confirmation - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\'>\r\n        <div style=\'background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\'>\r\n            <h2 style=\'color: #333; text-align: center;\'>Booking Confirmation</h2>\r\n            <p style=\'color: #666; font-size: 14px;\'>Dear ro,</p>\r\n            \r\n            <p style=\'color: #666; font-size: 14px;\'>Thank you for booking with us! Your appointment has been confirmed.</p>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-left: 4px solid #8b5cf6; margin: 20px 0;\'>\r\n                <h3 style=\'color: #333; margin: 0 0 10px 0;\'>Booking Details</h3>\r\n                <p style=\'margin: 5px 0;\'><strong>Booking ID:</strong> #20</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Service:</strong> Waxing - Full Body</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Date:</strong> 2026-02-20</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Time:</strong> 09:00</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Price:</strong> $120.00</p>\r\n            </div>\r\n            \r\n            <div style=\'background-color: #f0f0f0; padding: 15px; border-radius: 4px; margin: 20px 0;\'>\r\n                <h4 style=\'color: #333; margin: 0 0 10px 0;\'>Salon Information</h4>\r\n                <p style=\'margin: 5px 0;\'><strong>Premium Salon</strong></p>\r\n                <p style=\'margin: 5px 0;\'>📞 +1 (555) 123-4567</p>\r\n                <p style=\'margin: 5px 0;\'>📧 info@salon.com</p>\r\n            </div>\r\n            \r\n            <p style=\'color: #999; font-size: 12px; margin-top: 20px;\'>\r\n                Please arrive 10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.\r\n            </p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'sent', 0, '2026-02-20 01:14:07', '2026-02-20 01:14:11', NULL),
(36, 'info@salon.com', 'New Booking - ro', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'background-color: white; padding: 20px; border-radius: 8px;\'>\r\n            <h2 style=\'color: #333;\'>New Booking Received</h2>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-radius: 4px;\'>\r\n                <p><strong>Client Name:</strong> ro</p>\r\n                <p><strong>Email:</strong> romartablanza28@gmail.com</p>\r\n                <p><strong>Phone:</strong> +63324943288</p>\r\n                <p><strong>Service:</strong> Waxing - Full Body</p>\r\n                <p><strong>Date:</strong> 2026-02-20</p>\r\n                <p><strong>Time:</strong> 09:00</p>\r\n            </div>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'sent', 0, '2026-02-20 01:14:11', '2026-02-20 01:14:15', NULL);
INSERT INTO `email_queue` (`id`, `to_email`, `subject`, `body`, `priority`, `status`, `attempts`, `created_at`, `sent_at`, `error_message`) VALUES
(37, 'ESTELALUMBO03@GMAIL.COM', 'Booking Confirmation - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\'>\r\n        <div style=\'background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\'>\r\n            <h2 style=\'color: #333; text-align: center;\'>Booking Confirmation</h2>\r\n            <p style=\'color: #666; font-size: 14px;\'>Dear ESTELA MARIE E. LUMBO,</p>\r\n            \r\n            <p style=\'color: #666; font-size: 14px;\'>Thank you for booking with us! Your appointment has been confirmed.</p>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-left: 4px solid #8b5cf6; margin: 20px 0;\'>\r\n                <h3 style=\'color: #333; margin: 0 0 10px 0;\'>Booking Details</h3>\r\n                <p style=\'margin: 5px 0;\'><strong>Booking ID:</strong> #21</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Service:</strong> Hair Coloring</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Date:</strong> 2026-02-20</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Time:</strong> 13:00</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Price:</strong> $60.00</p>\r\n            </div>\r\n            \r\n            <div style=\'background-color: #f0f0f0; padding: 15px; border-radius: 4px; margin: 20px 0;\'>\r\n                <h4 style=\'color: #333; margin: 0 0 10px 0;\'>Salon Information</h4>\r\n                <p style=\'margin: 5px 0;\'><strong>Premium Salon</strong></p>\r\n                <p style=\'margin: 5px 0;\'>📞 +1 (555) 123-4567</p>\r\n                <p style=\'margin: 5px 0;\'>📧 info@salon.com</p>\r\n            </div>\r\n            \r\n            <p style=\'color: #999; font-size: 12px; margin-top: 20px;\'>\r\n                Please arrive 10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.\r\n            </p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'sent', 0, '2026-02-20 02:09:47', '2026-02-20 02:09:51', NULL),
(38, 'info@salon.com', 'New Booking - ESTELA MARIE E. LUMBO', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'background-color: white; padding: 20px; border-radius: 8px;\'>\r\n            <h2 style=\'color: #333;\'>New Booking Received</h2>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-radius: 4px;\'>\r\n                <p><strong>Client Name:</strong> ESTELA MARIE E. LUMBO</p>\r\n                <p><strong>Email:</strong> ESTELALUMBO03@GMAIL.COM</p>\r\n                <p><strong>Phone:</strong> 09058466698</p>\r\n                <p><strong>Service:</strong> Hair Coloring</p>\r\n                <p><strong>Date:</strong> 2026-02-20</p>\r\n                <p><strong>Time:</strong> 13:00</p>\r\n            </div>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'sent', 0, '2026-02-20 02:09:51', '2026-02-20 02:09:55', NULL),
(39, 'tablanza1991@gmail.com', 'Booking Confirmation - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\'>\r\n        <div style=\'background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\'>\r\n            <h2 style=\'color: #333; text-align: center;\'>Booking Confirmation</h2>\r\n            <p style=\'color: #666; font-size: 14px;\'>Dear FFGDFG,</p>\r\n            \r\n            <p style=\'color: #666; font-size: 14px;\'>Thank you for booking with us! Your appointment has been confirmed.</p>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-left: 4px solid #8b5cf6; margin: 20px 0;\'>\r\n                <h3 style=\'color: #333; margin: 0 0 10px 0;\'>Booking Details</h3>\r\n                <p style=\'margin: 5px 0;\'><strong>Booking ID:</strong> #22</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Service:</strong> Acne Facial</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Date:</strong> 2026-02-20</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Time:</strong> 12:00</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Price:</strong> $55.00</p>\r\n            </div>\r\n            \r\n            <div style=\'background-color: #f0f0f0; padding: 15px; border-radius: 4px; margin: 20px 0;\'>\r\n                <h4 style=\'color: #333; margin: 0 0 10px 0;\'>Salon Information</h4>\r\n                <p style=\'margin: 5px 0;\'><strong>Premium Salon</strong></p>\r\n                <p style=\'margin: 5px 0;\'>📞 +1 (555) 123-4567</p>\r\n                <p style=\'margin: 5px 0;\'>📧 info@salon.com</p>\r\n            </div>\r\n            \r\n            <p style=\'color: #999; font-size: 12px; margin-top: 20px;\'>\r\n                Please arrive 10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.\r\n            </p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'sent', 0, '2026-02-20 03:20:20', '2026-02-20 03:20:23', NULL),
(40, 'info@salon.com', 'New Booking - FFGDFG', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'background-color: white; padding: 20px; border-radius: 8px;\'>\r\n            <h2 style=\'color: #333;\'>New Booking Received</h2>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-radius: 4px;\'>\r\n                <p><strong>Client Name:</strong> FFGDFG</p>\r\n                <p><strong>Email:</strong> tablanza1991@gmail.com</p>\r\n                <p><strong>Phone:</strong> +63324943288</p>\r\n                <p><strong>Service:</strong> Acne Facial</p>\r\n                <p><strong>Date:</strong> 2026-02-20</p>\r\n                <p><strong>Time:</strong> 12:00</p>\r\n            </div>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'sent', 0, '2026-02-20 03:20:23', '2026-02-20 03:20:27', NULL),
(41, 'tablanza1991@gmail.com', 'Booking Confirmation - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\'>\r\n        <div style=\'background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\'>\r\n            <h2 style=\'color: #333; text-align: center;\'>Booking Confirmation</h2>\r\n            <p style=\'color: #666; font-size: 14px;\'>Dear roar,</p>\r\n            \r\n            <p style=\'color: #666; font-size: 14px;\'>Thank you for booking with us! Your appointment has been confirmed.</p>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-left: 4px solid #8b5cf6; margin: 20px 0;\'>\r\n                <h3 style=\'color: #333; margin: 0 0 10px 0;\'>Booking Details</h3>\r\n                <p style=\'margin: 5px 0;\'><strong>Booking ID:</strong> #23</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Service:</strong> Pedicure</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Date:</strong> 2026-02-27</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Time:</strong> 09:45</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Price:</strong> $40.00</p>\r\n            </div>\r\n            \r\n            <div style=\'background-color: #f0f0f0; padding: 15px; border-radius: 4px; margin: 20px 0;\'>\r\n                <h4 style=\'color: #333; margin: 0 0 10px 0;\'>Salon Information</h4>\r\n                <p style=\'margin: 5px 0;\'><strong>Premium Salon</strong></p>\r\n                <p style=\'margin: 5px 0;\'>📞 +1 (555) 123-4567</p>\r\n                <p style=\'margin: 5px 0;\'>📧 info@salon.com</p>\r\n            </div>\r\n            \r\n            <p style=\'color: #999; font-size: 12px; margin-top: 20px;\'>\r\n                Please arrive 10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.\r\n            </p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'sent', 0, '2026-02-20 03:53:24', '2026-02-20 03:53:29', NULL),
(42, 'info@salon.com', 'New Booking - roar', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'background-color: white; padding: 20px; border-radius: 8px;\'>\r\n            <h2 style=\'color: #333;\'>New Booking Received</h2>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-radius: 4px;\'>\r\n                <p><strong>Client Name:</strong> roar</p>\r\n                <p><strong>Email:</strong> tablanza1991@gmail.com</p>\r\n                <p><strong>Phone:</strong> +63324943288</p>\r\n                <p><strong>Service:</strong> Pedicure</p>\r\n                <p><strong>Date:</strong> 2026-02-27</p>\r\n                <p><strong>Time:</strong> 09:45</p>\r\n            </div>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'sent', 0, '2026-02-20 03:53:29', '2026-02-20 03:53:33', NULL),
(43, 'romartablanza28@gmail.com', 'Booking Confirmation - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\'>\r\n        <div style=\'background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\'>\r\n            <h2 style=\'color: #333; text-align: center;\'>Booking Confirmation</h2>\r\n            <p style=\'color: #666; font-size: 14px;\'>Dear romar,</p>\r\n            \r\n            <p style=\'color: #666; font-size: 14px;\'>Thank you for booking with us! Your appointment has been confirmed.</p>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-left: 4px solid #8b5cf6; margin: 20px 0;\'>\r\n                <h3 style=\'color: #333; margin: 0 0 10px 0;\'>Booking Details</h3>\r\n                <p style=\'margin: 5px 0;\'><strong>Booking ID:</strong> #24</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Service:</strong> Eyelash Extensions</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Date:</strong> 2026-02-20</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Time:</strong> 12:00</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Price:</strong> $70.00</p>\r\n            </div>\r\n            \r\n            <div style=\'background-color: #f0f0f0; padding: 15px; border-radius: 4px; margin: 20px 0;\'>\r\n                <h4 style=\'color: #333; margin: 0 0 10px 0;\'>Salon Information</h4>\r\n                <p style=\'margin: 5px 0;\'><strong>Premium Salon</strong></p>\r\n                <p style=\'margin: 5px 0;\'>📞 +1 (555) 123-4567</p>\r\n                <p style=\'margin: 5px 0;\'>📧 info@salon.com</p>\r\n            </div>\r\n            \r\n            <p style=\'color: #999; font-size: 12px; margin-top: 20px;\'>\r\n                Please arrive 10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.\r\n            </p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'sent', 0, '2026-02-20 04:03:03', '2026-02-20 04:03:07', NULL),
(44, 'info@salon.com', 'New Booking - romar', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'background-color: white; padding: 20px; border-radius: 8px;\'>\r\n            <h2 style=\'color: #333;\'>New Booking Received</h2>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-radius: 4px;\'>\r\n                <p><strong>Client Name:</strong> romar</p>\r\n                <p><strong>Email:</strong> romartablanza28@gmail.com</p>\r\n                <p><strong>Phone:</strong> +63324943288</p>\r\n                <p><strong>Service:</strong> Eyelash Extensions</p>\r\n                <p><strong>Date:</strong> 2026-02-20</p>\r\n                <p><strong>Time:</strong> 12:00</p>\r\n            </div>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'sent', 0, '2026-02-20 04:03:07', '2026-02-20 04:03:10', NULL),
(45, 'davidxspncr13@gmail.com', 'Booking Confirmation - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\'>\r\n        <div style=\'background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\'>\r\n            <h2 style=\'color: #333; text-align: center;\'>Booking Confirmation</h2>\r\n            <p style=\'color: #666; font-size: 14px;\'>Dear asdasd,</p>\r\n            \r\n            <p style=\'color: #666; font-size: 14px;\'>Thank you for booking with us! Your appointment has been confirmed.</p>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-left: 4px solid #8b5cf6; margin: 20px 0;\'>\r\n                <h3 style=\'color: #333; margin: 0 0 10px 0;\'>Booking Details</h3>\r\n                <p style=\'margin: 5px 0;\'><strong>Booking ID:</strong> #25</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Service:</strong> Acne Facial</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Date:</strong> 2026-02-20</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Time:</strong> 09:00</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Price:</strong> $55.00</p>\r\n            </div>\r\n            \r\n            <div style=\'background-color: #f0f0f0; padding: 15px; border-radius: 4px; margin: 20px 0;\'>\r\n                <h4 style=\'color: #333; margin: 0 0 10px 0;\'>Salon Information</h4>\r\n                <p style=\'margin: 5px 0;\'><strong>Premium Salon</strong></p>\r\n                <p style=\'margin: 5px 0;\'>📞 +1 (555) 123-4567</p>\r\n                <p style=\'margin: 5px 0;\'>📧 info@salon.com</p>\r\n            </div>\r\n            \r\n            <p style=\'color: #999; font-size: 12px; margin-top: 20px;\'>\r\n                Please arrive 10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.\r\n            </p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'sent', 0, '2026-02-20 05:12:00', '2026-02-20 05:12:04', NULL),
(46, 'info@salon.com', 'New Booking - asdasd', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'background-color: white; padding: 20px; border-radius: 8px;\'>\r\n            <h2 style=\'color: #333;\'>New Booking Received</h2>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-radius: 4px;\'>\r\n                <p><strong>Client Name:</strong> asdasd</p>\r\n                <p><strong>Email:</strong> davidxspncr13@gmail.com</p>\r\n                <p><strong>Phone:</strong> +63324943288</p>\r\n                <p><strong>Service:</strong> Acne Facial</p>\r\n                <p><strong>Date:</strong> 2026-02-20</p>\r\n                <p><strong>Time:</strong> 09:00</p>\r\n            </div>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'sent', 0, '2026-02-20 05:12:04', '2026-02-20 05:12:08', NULL),
(47, 'davidxspncr13@gmail.com', 'Booking Status Update - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'padding: 20px;\'>\r\n            <h2 style=\'color: #333;\'>Booking Status Update</h2>\r\n            <p>Dear asdasd,</p>\r\n            <p>Your appointment has been cancelled.</p>\r\n            <p><strong>Service:</strong> Acne Facial</p>\r\n            <p><strong>Booking ID:</strong> #25</p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'sent', 0, '2026-02-20 05:13:59', '2026-02-20 05:14:04', NULL),
(48, 'davidxspncr13@gmail.com', 'Booking Status Update - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'padding: 20px;\'>\r\n            <h2 style=\'color: #333;\'>Booking Status Update</h2>\r\n            <p>Dear asdasd,</p>\r\n            <p>Your appointment has been cancelled.</p>\r\n            <p><strong>Service:</strong> Acne Facial</p>\r\n            <p><strong>Booking ID:</strong> #25</p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'sent', 0, '2026-02-20 05:14:08', '2026-02-20 05:14:11', NULL),
(49, 'romartablanza28@gmail.com', 'Booking Confirmation - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\'>\r\n        <div style=\'background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\'>\r\n            <h2 style=\'color: #333; text-align: center;\'>Booking Confirmation</h2>\r\n            <p style=\'color: #666; font-size: 14px;\'>Dear ro,</p>\r\n            \r\n            <p style=\'color: #666; font-size: 14px;\'>Thank you for booking with us! Your appointment has been confirmed.</p>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-left: 4px solid #8b5cf6; margin: 20px 0;\'>\r\n                <h3 style=\'color: #333; margin: 0 0 10px 0;\'>Booking Details</h3>\r\n                <p style=\'margin: 5px 0;\'><strong>Booking ID:</strong> #26</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Service:</strong> Pedicure</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Date:</strong> 2026-02-21</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Time:</strong> 09:45</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Price:</strong> $40.00</p>\r\n            </div>\r\n            \r\n            <div style=\'background-color: #f0f0f0; padding: 15px; border-radius: 4px; margin: 20px 0;\'>\r\n                <h4 style=\'color: #333; margin: 0 0 10px 0;\'>Salon Information</h4>\r\n                <p style=\'margin: 5px 0;\'><strong>Premium Salon</strong></p>\r\n                <p style=\'margin: 5px 0;\'>📞 +1 (555) 123-4567</p>\r\n                <p style=\'margin: 5px 0;\'>📧 info@salon.com</p>\r\n            </div>\r\n            \r\n            <p style=\'color: #999; font-size: 12px; margin-top: 20px;\'>\r\n                Please arrive 10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.\r\n            </p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'sent', 0, '2026-02-20 05:35:44', '2026-02-20 05:35:48', NULL),
(50, 'info@salon.com', 'New Booking - ro', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'background-color: white; padding: 20px; border-radius: 8px;\'>\r\n            <h2 style=\'color: #333;\'>New Booking Received</h2>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-radius: 4px;\'>\r\n                <p><strong>Client Name:</strong> ro</p>\r\n                <p><strong>Email:</strong> romartablanza28@gmail.com</p>\r\n                <p><strong>Phone:</strong> +63324943288</p>\r\n                <p><strong>Service:</strong> Pedicure</p>\r\n                <p><strong>Date:</strong> 2026-02-21</p>\r\n                <p><strong>Time:</strong> 09:45</p>\r\n            </div>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'sent', 0, '2026-02-20 05:35:48', '2026-02-20 05:35:52', NULL),
(51, 'tablanza1991@gmail.com', 'Booking Confirmation - Premium Salon', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;\'>\r\n        <div style=\'background-color: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);\'>\r\n            <h2 style=\'color: #333; text-align: center;\'>Booking Confirmation</h2>\r\n            <p style=\'color: #666; font-size: 14px;\'>Dear ro,</p>\r\n            \r\n            <p style=\'color: #666; font-size: 14px;\'>Thank you for booking with us! Your appointment has been confirmed.</p>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-left: 4px solid #8b5cf6; margin: 20px 0;\'>\r\n                <h3 style=\'color: #333; margin: 0 0 10px 0;\'>Booking Details</h3>\r\n                <p style=\'margin: 5px 0;\'><strong>Booking ID:</strong> #27</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Service:</strong> Hair Spa</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Date:</strong> 2026-02-21</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Time:</strong> 09:45</p>\r\n                <p style=\'margin: 5px 0;\'><strong>Price:</strong> $50.00</p>\r\n            </div>\r\n            \r\n            <div style=\'background-color: #f0f0f0; padding: 15px; border-radius: 4px; margin: 20px 0;\'>\r\n                <h4 style=\'color: #333; margin: 0 0 10px 0;\'>Salon Information</h4>\r\n                <p style=\'margin: 5px 0;\'><strong>Premium Salon</strong></p>\r\n                <p style=\'margin: 5px 0;\'>📞 +1 (555) 123-4567</p>\r\n                <p style=\'margin: 5px 0;\'>📧 info@salon.com</p>\r\n            </div>\r\n            \r\n            <p style=\'color: #999; font-size: 12px; margin-top: 20px;\'>\r\n                Please arrive 10 minutes early. If you need to reschedule or cancel, please contact us as soon as possible.\r\n            </p>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'sent', 0, '2026-02-20 06:08:35', '2026-02-20 06:08:40', NULL),
(52, 'info@salon.com', 'New Booking - ro', '\r\n    <html>\r\n    <body style=\'font-family: Arial, sans-serif;\'>\r\n        <div style=\'background-color: white; padding: 20px; border-radius: 8px;\'>\r\n            <h2 style=\'color: #333;\'>New Booking Received</h2>\r\n            \r\n            <div style=\'background-color: #f9f9f9; padding: 15px; border-radius: 4px;\'>\r\n                <p><strong>Client Name:</strong> ro</p>\r\n                <p><strong>Email:</strong> tablanza1991@gmail.com</p>\r\n                <p><strong>Phone:</strong> +63324943288</p>\r\n                <p><strong>Service:</strong> Hair Spa</p>\r\n                <p><strong>Date:</strong> 2026-02-21</p>\r\n                <p><strong>Time:</strong> 09:45</p>\r\n            </div>\r\n        </div>\r\n    </body>\r\n    </html>\r\n    ', 'high', 'sent', 0, '2026-02-20 06:08:40', '2026-02-20 06:08:44', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `service_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `duration` int(11) NOT NULL COMMENT 'Duration in minutes',
  `price` decimal(10,2) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `is_active` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `image` varchar(255) DEFAULT NULL COMMENT 'Filename of the uploaded service photo (stored in uploads/services/)',
  `image_original` varchar(255) DEFAULT NULL COMMENT 'Original filename as uploaded by the admin',
  `image_mime` varchar(100) DEFAULT NULL COMMENT 'MIME type, e.g. image/jpeg',
  `image_size` int(10) UNSIGNED DEFAULT NULL COMMENT 'File size in bytes',
  `image_uploaded_at` datetime DEFAULT NULL COMMENT 'Timestamp when the image was last uploaded',
  `image_uploaded_by` int(10) UNSIGNED DEFAULT NULL COMMENT 'Admin user ID who uploaded the image'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`service_id`, `name`, `description`, `duration`, `price`, `category`, `is_active`, `created_at`, `updated_at`, `image`, `image_original`, `image_mime`, `image_size`, `image_uploaded_at`, `image_uploaded_by`) VALUES
(1, 'Hair Cut', 'Professional hair cutting service with consultation', 30, 25.00, 'Hair', 1, '2026-02-19 09:24:36', '2026-02-19 09:24:36', NULL, NULL, NULL, NULL, NULL, NULL),
(2, 'Hair Coloring', 'Full head color treatment with premium products', 60, 60.00, 'Hair', 0, '2026-02-19 09:24:36', '2026-02-20 06:41:27', NULL, NULL, NULL, NULL, NULL, NULL),
(3, 'Hair Styling', 'Professional styling for special occasions', 45, 45.00, 'Hair', 1, '2026-02-19 09:24:36', '2026-02-19 09:24:36', NULL, NULL, NULL, NULL, NULL, NULL),
(4, 'Manicure', 'Professional nail care and polish application', 45, 35.00, 'Nails', 1, '2026-02-19 09:24:36', '2026-02-19 09:24:36', NULL, NULL, NULL, NULL, NULL, NULL),
(5, 'Pedicure', 'Premium foot care and nail treatment', 45, 40.00, 'Nails', 1, '2026-02-19 09:24:36', '2026-02-19 09:24:36', NULL, NULL, NULL, NULL, NULL, NULL),
(6, 'Gel Manicure', 'Long-lasting gel nail treatment', 60, 50.00, 'Nails', 1, '2026-02-19 09:24:36', '2026-02-19 09:24:36', NULL, NULL, NULL, NULL, NULL, NULL),
(7, 'Facial Treatment', 'Complete facial rejuvenation and cleansing', 60, 75.00, 'Facial', 1, '2026-02-19 09:24:36', '2026-02-19 09:24:36', NULL, NULL, NULL, NULL, NULL, NULL),
(8, 'Acne Facial', 'Specialized acne treatment facial', 45, 55.00, '', 1, '2026-02-19 09:24:36', '2026-02-20 06:10:38', 'service_1771567838_6236.png', NULL, NULL, NULL, NULL, NULL),
(9, 'Anti-Aging Facial', 'Advanced anti-aging treatment', 60, 85.00, '', 1, '2026-02-19 09:24:36', '2026-02-20 06:10:50', 'service_1771567850_9381.png', NULL, NULL, NULL, NULL, NULL),
(10, 'Hair Spa', 'Deep conditioning and scalp treatment', 45, 50.00, '', 1, '2026-02-19 09:24:36', '2026-02-20 06:03:45', 'service_1771567425_3126.png', NULL, NULL, NULL, NULL, NULL),
(11, 'Eyebrow Threading', 'Professional eyebrow shaping and threading', 20, 15.00, 'Threading', 1, '2026-02-19 09:24:36', '2026-02-19 09:24:36', NULL, NULL, NULL, NULL, NULL, NULL),
(12, 'Eyelash Extensions', 'Semi-permanent eyelash extension application', 60, 70.00, 'Extensions', 1, '2026-02-19 09:24:36', '2026-02-19 09:24:36', NULL, NULL, NULL, NULL, NULL, NULL),
(13, 'Bridal Package', 'Complete bridal makeup and hair styling', 120, 200.00, 'Bridal', 1, '2026-02-19 09:24:36', '2026-02-19 09:24:36', NULL, NULL, NULL, NULL, NULL, NULL),
(14, 'Waxing - Full Body', 'Complete body waxing service', 90, 120.00, 'Waxing', 1, '2026-02-19 09:24:36', '2026-02-19 09:24:36', NULL, NULL, NULL, NULL, NULL, NULL),
(15, 'Massage Therapy', 'Relaxing full-body massage', 60, 65.00, 'Massage', 1, '2026-02-19 09:24:36', '2026-02-19 09:24:36', NULL, NULL, NULL, NULL, NULL, NULL),
(16, 'dsdsd', 'dfsdf', 30, 1234.00, 'dfsdf', 0, '2026-02-20 00:44:58', '2026-02-20 01:01:54', NULL, NULL, NULL, NULL, NULL, NULL),
(17, 'hair', '', 30, 100.00, 'Hair', 1, '2026-02-20 05:52:33', '2026-02-20 05:52:33', NULL, NULL, NULL, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_admin_role` (`role`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_booking_date` (`booking_date`),
  ADD KEY `idx_client_email` (`client_email`),
  ADD KEY `idx_service_id` (`service_id`),
  ADD KEY `idx_booking_service` (`service_id`,`booking_date`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `email_log`
--
ALTER TABLE `email_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_to_email` (`to_email`),
  ADD KEY `idx_timestamp` (`timestamp`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `email_queue`
--
ALTER TABLE `email_queue`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created` (`created_at`),
  ADD KEY `idx_priority` (`priority`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`service_id`),
  ADD KEY `idx_category` (`category`),
  ADD KEY `idx_active` (`is_active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `email_log`
--
ALTER TABLE `email_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=227;

--
-- AUTO_INCREMENT for table `email_queue`
--
ALTER TABLE `email_queue`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`service_id`) REFERENCES `services` (`service_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
