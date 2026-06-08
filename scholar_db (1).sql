-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 30, 2026 at 04:27 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `scholar_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(10) UNSIGNED NOT NULL,
  `username` varchar(60) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `username`, `full_name`, `email`, `password_hash`) VALUES
(1, 'admin', 'Admin User', 'admin@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- --------------------------------------------------------

--
-- Table structure for table `admin_sessions`
--

CREATE TABLE `admin_sessions` (
  `session_id` varchar(128) NOT NULL,
  `admin_id` int(10) UNSIGNED NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `application_id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `scholarship_id` int(10) UNSIGNED NOT NULL,
  `gpa_at_apply` decimal(4,2) DEFAULT NULL,
  `year_level` tinyint(3) UNSIGNED DEFAULT NULL,
  `academic_year` varchar(9) NOT NULL,
  `supporting_docs` varchar(255) DEFAULT NULL,
  `is_eligible` tinyint(1) DEFAULT NULL,
  `status` enum('pending','approved','rejected','withdrawn') DEFAULT 'pending',
  `evaluated_by` int(10) UNSIGNED DEFAULT NULL,
  `evaluated_at` datetime DEFAULT NULL,
  `remarks` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`application_id`, `student_id`, `scholarship_id`, `gpa_at_apply`, `year_level`, `academic_year`, `supporting_docs`, `is_eligible`, `status`, `evaluated_by`, `evaluated_at`, `remarks`) VALUES
(1, 1, 1, 1.45, 3, '2024-2025', 'docs/reyes_maria_docs.pdf', 0, 'approved', 1, '2025-01-15 09:30:00', 'Meets all criteria. Approved.'),
(2, 2, 2, 2.10, 2, '2024-2025', 'docs/cruz_juan_docs.pdf', 0, 'approved', 1, '2025-01-16 10:00:00', 'Financial need verified. Approved.'),
(4, 4, 1, 1.75, 4, '2024-2025', 'docs/lim_carlos_docs.pdf', 0, 'approved', 1, '2025-01-17 11:00:00', 'Outstanding academic record.'),
(5, 5, 2, 2.90, 1, '2024-2025', 'docs/villanueva_sofia_docs.pdf', 0, 'rejected', 1, '2025-01-18 14:00:00', 'GPA below minimum requirement of 3.00.'),
(6, 6, 1, 3.00, 3, '2024-2025', 'docs/santos_miguel_docs.pdf', 0, 'rejected', 1, '2025-01-19 09:00:00', 'GPA does not meet 3.50 minimum.'),
(7, 7, 1, 2.95, 2, '2024-2025', 'docs/flores_isabelle_docs.pdf', 0, 'pending', NULL, NULL, NULL),
(9, 9, 2, 2.20, 1, '2024-2025', 'docs/torres_camille_docs.pdf', 0, 'withdrawn', NULL, NULL, 'Student withdrew the application.'),
(15, 2, 3, 2.00, NULL, '2022-2023', NULL, 1, 'approved', NULL, NULL, ''),
(16, 13, 4, 2.00, 4, '2026-2027', 'uploads/1775924716_13_IT-211-Activity-No.-3-PHP-2nd-Sem-25-261.pdf', 1, 'pending', NULL, NULL, NULL),
(17, 13, 3, 2.00, 4, '2026-2027', '', 1, 'rejected', NULL, NULL, ''),
(18, 13, 1, 2.00, 4, '2026-2027', '', 1, 'approved', NULL, NULL, ''),
(19, 15, 1, 3.10, 1, '2026-2027', NULL, 1, 'approved', NULL, NULL, NULL),
(20, 15, 2, 3.10, 1, '2026-2027', NULL, 1, 'pending', NULL, NULL, NULL),
(21, 16, 2, 3.40, 2, '2026-2027', NULL, 1, 'approved', NULL, NULL, NULL),
(22, 16, 3, 3.40, 2, '2026-2027', NULL, 1, 'pending', NULL, NULL, NULL),
(23, 17, 1, 3.00, 3, '2026-2027', NULL, 1, 'pending', NULL, NULL, NULL),
(24, 17, 4, 3.00, 3, '2026-2027', NULL, 1, 'approved', NULL, NULL, NULL),
(25, 18, 3, 3.60, 1, '2026-2027', NULL, 1, 'approved', NULL, NULL, NULL),
(26, 18, 5, 3.60, 1, '2026-2027', NULL, 1, 'pending', NULL, NULL, NULL),
(27, 19, 1, 2.90, 2, '2026-2027', NULL, 1, 'rejected', NULL, NULL, NULL),
(28, 19, 2, 2.90, 2, '2026-2027', NULL, 1, 'pending', NULL, NULL, NULL),
(29, 20, 3, 3.20, 3, '2026-2027', NULL, 1, 'approved', NULL, NULL, NULL),
(30, 20, 4, 3.20, 3, '2026-2027', NULL, 1, 'pending', NULL, NULL, NULL),
(31, 21, 1, 3.50, 4, '2026-2027', NULL, 1, 'approved', NULL, NULL, NULL),
(32, 21, 5, 3.50, 4, '2026-2027', NULL, 1, 'pending', NULL, NULL, NULL),
(33, 22, 2, 3.00, 2, '2026-2027', NULL, 1, 'pending', NULL, NULL, NULL),
(34, 22, 3, 3.00, 2, '2026-2027', NULL, 1, 'approved', NULL, NULL, NULL),
(35, 23, 4, 3.70, 3, '2026-2027', NULL, 1, 'approved', NULL, NULL, NULL),
(36, 23, 1, 3.70, 3, '2026-2027', NULL, 1, 'pending', NULL, NULL, NULL),
(37, 24, 2, 3.10, 1, '2026-2027', NULL, 1, 'pending', NULL, NULL, NULL),
(38, 24, 5, 3.10, 1, '2026-2027', NULL, 1, 'approved', NULL, NULL, NULL),
(39, 25, 3, 3.20, 2, '2026-2027', NULL, 1, 'pending', NULL, NULL, NULL),
(40, 25, 4, 3.20, 2, '2026-2027', NULL, 1, 'approved', NULL, NULL, NULL),
(41, 26, 1, 3.30, 3, '2026-2027', NULL, 1, 'pending', NULL, NULL, NULL),
(42, 26, 2, 3.30, 3, '2026-2027', NULL, 1, 'approved', NULL, NULL, NULL),
(43, 27, 5, 3.40, 4, '2026-2027', NULL, 1, 'approved', NULL, NULL, NULL),
(44, 27, 3, 3.40, 4, '2026-2027', NULL, 1, 'pending', NULL, NULL, NULL),
(45, 28, 2, 3.00, 1, '2026-2027', NULL, 1, 'rejected', NULL, NULL, NULL),
(46, 28, 4, 3.00, 1, '2026-2027', NULL, 1, 'pending', NULL, NULL, NULL),
(47, 29, 1, 3.50, 2, '2026-2027', NULL, 1, 'approved', NULL, NULL, NULL),
(48, 29, 3, 3.50, 2, '2026-2027', NULL, 1, 'pending', NULL, NULL, NULL),
(49, 30, 2, 3.20, 3, '2026-2027', NULL, 1, 'pending', NULL, NULL, NULL),
(50, 30, 5, 3.20, 3, '2026-2027', NULL, 1, 'approved', NULL, NULL, NULL),
(51, 31, 4, 3.60, 4, '2026-2027', NULL, 1, 'approved', NULL, NULL, NULL),
(52, 31, 1, 3.60, 4, '2026-2027', NULL, 1, 'pending', NULL, NULL, NULL),
(53, 32, 3, 3.10, 2, '2026-2027', NULL, 1, 'pending', NULL, NULL, NULL),
(54, 32, 2, 3.10, 2, '2026-2027', NULL, 1, 'rejected', NULL, NULL, NULL),
(55, 33, 5, 3.40, 3, '2026-2027', NULL, 1, 'approved', NULL, NULL, NULL),
(56, 33, 4, 3.40, 3, '2026-2027', NULL, 1, 'pending', NULL, NULL, NULL),
(57, 34, 1, 3.30, 1, '2026-2027', NULL, 1, 'pending', NULL, NULL, NULL),
(58, 34, 2, 3.30, 1, '2026-2027', NULL, 1, 'rejected', NULL, NULL, NULL),
(59, 13, 8, 2.00, NULL, '2022-2023', NULL, 1, 'pending', NULL, NULL, NULL),
(60, 35, 14, 1.00, 4, '2026-2027', 'C:/xampp/htdocs/SCHOLAR_DB/Student/Scholarship/uploads/1776036685_35_670428235_929131263366684_7791063295972023873_n-removebg-preview.png', 1, 'pending', NULL, NULL, NULL),
(61, 36, 14, 1.00, 2, '2026-2027', 'C:/xampp/htdocs/SCHOLAR_DB/Student/Scholarship/uploads/1776037082_36_671543235_1740646330635477_2653731579246699317_n.jpg', 1, 'rejected', NULL, NULL, ''),
(62, 36, 7, 1.25, NULL, '2026-2027', NULL, 1, 'approved', NULL, NULL, NULL),
(63, 36, 12, 1.25, NULL, '2026-2027', NULL, 1, 'approved', NULL, NULL, ''),
(64, 37, 14, 1.00, 2, '2026-2027', '', 1, 'pending', NULL, NULL, NULL),
(65, 37, 3, 1.00, 2, '2026-2027', '', 1, 'pending', NULL, NULL, NULL),
(66, 37, 1, 1.00, 2, '2026-2027', '', 1, 'pending', NULL, NULL, NULL),
(67, 37, 17, 1.00, 2, '2026-2027', 'C:/xampp/htdocs/SCHOLAR_DB/Student/Scholarship/uploads/1776048266_37_GregorioLorreine_puni.pdf', 1, 'pending', NULL, NULL, NULL),
(68, 41, 1, 1.00, 4, '2026-2027', 'C:/xampp/htdocs/SCHOLAR_DB/Student/Scholarship/uploads/1776050018_41_GregorioLorreine_puni.pdf', 1, 'approved', NULL, NULL, ''),
(69, 41, 17, 2.00, NULL, '2025-2026', NULL, 1, 'pending', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `application_tracking`
--

CREATE TABLE `application_tracking` (
  `log_id` int(10) UNSIGNED NOT NULL,
  `application_id` int(10) UNSIGNED NOT NULL,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `old_status` enum('pending','approved','rejected','withdrawn') DEFAULT NULL,
  `new_status` enum('pending','approved','rejected','withdrawn') DEFAULT NULL,
  `changed_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `application_tracking`
--

INSERT INTO `application_tracking` (`log_id`, `application_id`, `updated_by`, `old_status`, `new_status`, `changed_at`) VALUES
(1, 1, NULL, NULL, 'pending', '2025-01-10 08:00:00'),
(2, 1, 1, 'pending', 'approved', '2025-01-15 09:30:00'),
(3, 2, NULL, NULL, 'pending', '2025-01-11 09:00:00'),
(4, 2, 1, 'pending', 'approved', '2025-01-16 10:00:00'),
(6, 4, NULL, NULL, 'pending', '2025-01-12 11:00:00'),
(7, 4, 1, 'pending', 'approved', '2025-01-17 11:00:00'),
(8, 5, NULL, NULL, 'pending', '2025-01-13 08:00:00'),
(9, 5, 1, 'pending', 'rejected', '2025-01-18 14:00:00'),
(10, 6, NULL, NULL, 'pending', '2025-01-13 09:00:00'),
(11, 6, 1, 'pending', 'rejected', '2025-01-19 09:00:00'),
(12, 7, NULL, NULL, 'pending', '2025-01-14 10:00:00'),
(14, 9, NULL, NULL, 'pending', '2025-01-14 12:00:00'),
(15, 9, NULL, 'pending', 'withdrawn', '2025-01-20 08:00:00'),
(24, 15, NULL, NULL, 'pending', '2026-04-10 18:02:41'),
(25, 16, NULL, NULL, 'pending', '2026-04-12 00:25:16'),
(26, 17, NULL, NULL, 'pending', '2026-04-12 22:28:00'),
(27, 18, NULL, NULL, 'pending', '2026-04-13 05:42:14'),
(28, 59, NULL, NULL, 'pending', '2026-04-13 07:26:50'),
(29, 60, NULL, NULL, 'pending', '2026-04-13 07:31:25'),
(30, 61, NULL, NULL, 'pending', '2026-04-13 07:38:02'),
(31, 62, NULL, NULL, 'pending', '2026-04-13 07:39:28'),
(32, 63, NULL, NULL, 'pending', '2026-04-13 07:40:15'),
(33, 63, 1, 'rejected', 'approved', '2026-04-13 07:40:43'),
(34, 63, 1, 'approved', 'rejected', '2026-04-13 07:40:57'),
(35, 63, 1, 'rejected', 'approved', '2026-04-13 07:41:11'),
(36, 63, 1, 'approved', 'pending', '2026-04-13 07:41:49'),
(37, 63, 1, 'pending', 'approved', '2026-04-13 07:42:18'),
(38, 63, 1, 'approved', 'rejected', '2026-04-13 07:42:40'),
(39, 63, 1, 'rejected', 'approved', '2026-04-13 07:42:52'),
(40, 63, 1, 'approved', 'rejected', '2026-04-13 07:44:11'),
(41, 63, 1, 'rejected', 'approved', '2026-04-13 07:45:43'),
(42, 61, 1, 'approved', 'rejected', '2026-04-13 07:45:54'),
(43, 64, NULL, NULL, 'pending', '2026-04-13 09:50:10'),
(44, 65, NULL, NULL, 'pending', '2026-04-13 09:50:26'),
(45, 66, NULL, NULL, 'pending', '2026-04-13 10:12:30'),
(46, 67, NULL, NULL, 'pending', '2026-04-13 10:44:26'),
(47, 68, NULL, NULL, 'pending', '2026-04-13 11:13:38'),
(48, 69, NULL, NULL, 'pending', '2026-04-13 11:28:40');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(10) UNSIGNED NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `course_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `course_code`, `course_name`) VALUES
(1, 'BSCS', 'Bachelor of Science in Computer Science'),
(2, 'BSIT', 'Bachelor of Science in Information Technology'),
(3, 'BSECE', 'Bachelor of Science in Electronics and Communications Engineering'),
(4, 'BSMATH', 'Bachelor of Science in Mathematics'),
(5, 'BSBA', 'Bachelor of Science in Business Administration'),
(6, 'BSACC', 'Bachelor of Science in Accountancy'),
(7, 'BSENT', 'Bachelor of Science in Entrepreneurship'),
(8, 'BSHM', 'Bachelor of Science in Hospitality Management'),
(9, 'BSTM', 'Bachelor of Science in Tourism Management'),
(10, 'BSPSY', 'Bachelor of Science in Psychology'),
(11, 'BSED', 'Bachelor of Secondary Education'),
(12, 'BEED', 'Bachelor of Elementary Education'),
(13, 'BSBIO', 'Bachelor of Science in Biology'),
(14, 'BSCHEM', 'Bachelor of Science in Chemistry'),
(15, 'BSPHY', 'Bachelor of Science in Physics'),
(16, 'BSSTAT', 'Bachelor of Science in Statistics'),
(17, 'BSCE', 'Bachelor of Science in Civil Engineering'),
(18, 'BSME', 'Bachelor of Science in Mechanical Engineering'),
(19, 'BSEE', 'Bachelor of Science in Electrical Engineering'),
(20, 'BSARCH', 'Bachelor of Science in Architecture'),
(21, 'BSIS', 'Bachelor of Science in Information Systems'),
(22, 'BSDS', 'Bachelor of Science in Data Science'),
(23, 'BSGAME', 'Bachelor of Science in Game Development'),
(24, 'BSCYBER', 'Bachelor of Science in Cybersecurity');

-- --------------------------------------------------------

--
-- Table structure for table `scholarships`
--

CREATE TABLE `scholarships` (
  `scholarship_id` int(10) UNSIGNED NOT NULL,
  `scholarship_name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `min_gpa` decimal(4,2) DEFAULT NULL,
  `max_gpa` decimal(4,2) DEFAULT NULL,
  `slots_available` int(10) UNSIGNED DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `scholarships`
--

INSERT INTO `scholarships` (`scholarship_id`, `scholarship_name`, `description`, `min_gpa`, `max_gpa`, `slots_available`, `amount`, `start_date`, `end_date`) VALUES
(1, 'Academic Excellence', 'For students with high GPA', 2.50, 1.00, 5, 15000.00, '2025-06-01', '2026-04-23'),
(2, 'Need-Based', 'For students with financial need', 2.50, 1.00, 15, 10000.00, '2025-06-01', '2025-08-31'),
(3, 'STEM Scholars', 'For STEM course students', 3.00, 1.00, 2, 12000.00, '2026-03-31', '2026-04-17'),
(4, 'Donation', 'Donated.', 3.00, 1.00, 24, 2300.00, '2026-04-10', '2026-04-13'),
(5, 'Extracurricular', 'Extra-curricular activities', 3.00, 1.00, 35, 5000.00, '2026-04-05', '2026-04-08'),
(6, 'Presidential Scholar', 'For students with exceptional academic performance and leadership qualities', 1.75, 1.00, 20, 25000.00, '2025-06-01', '2025-08-31'),
(7, 'Dean\'s List Award', 'Recognition for students consistently achieving Dean\'s List status', 2.00, 1.00, 29, 8000.00, '2025-06-01', '2025-08-31'),
(8, 'Athletic Excellence', 'For student-athletes who excel in both sports and academics', 2.25, 1.25, 15, 12000.00, '2025-06-01', '2025-08-31'),
(9, 'Community Service Scholar', 'For students with outstanding community service contributions', 2.50, 1.50, 25, 10000.00, '2025-06-01', '2025-08-31'),
(10, 'Indigenous Student Support', 'Support for indigenous students pursuing higher education', 2.75, 1.75, 10, 15000.00, '2025-06-01', '2025-08-31'),
(11, 'Single Parent Scholar', 'Financial assistance for students who are single parents', 2.50, 1.50, 12, 18000.00, '2025-06-01', '2025-08-31'),
(12, 'First Generation Scholar', 'For students who are first in their family to attend college', 2.25, 1.25, 17, 14000.00, '2025-06-01', '2025-08-31'),
(13, 'STEM Excellence', 'For outstanding students in Science, Technology, Engineering, and Mathematics', 1.85, 1.00, 22, 22000.00, '2025-06-01', '2025-08-31'),
(14, 'Arts and Humanities', 'For students excelling in arts, literature, and humanities', 2.00, 1.00, 12, 11000.00, '2025-06-01', '2025-08-31'),
(15, 'Financial Need Grant', 'Need-based scholarship for students with financial challenges', 2.75, 1.50, 40, 7000.00, '2025-06-01', '2025-08-31'),
(16, 'Leadership Grant', 'For students with leadership roles', 3.00, 1.00, 20, 8000.00, '2026-06-01', '2026-08-31'),
(17, 'Community Service Scholarship', 'For active community volunteers', 2.75, 1.00, 14, 7000.00, '2026-06-01', '2026-08-31'),
(18, 'Tech Innovators Grant', 'For IT and CS students', 3.20, 1.00, 12, 12000.00, '2026-06-01', '2026-08-31'),
(19, 'Women in STEM', 'Supporting female STEM students', 3.00, 1.00, 10, 15000.00, '2026-06-01', '2026-08-31'),
(20, 'Research Excellence Grant', 'For students engaged in research', 3.30, 1.00, 8, 18000.00, '2026-06-01', '2026-08-31');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(10) UNSIGNED NOT NULL,
  `student_no` varchar(20) NOT NULL,
  `last_name` varchar(60) NOT NULL,
  `first_name` varchar(60) NOT NULL,
  `middle_name` varchar(60) DEFAULT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `course_id` int(10) UNSIGNED DEFAULT NULL,
  `year_level` tinyint(1) UNSIGNED DEFAULT NULL,
  `gpa` decimal(4,2) DEFAULT NULL,
  `contact_no` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `student_no`, `last_name`, `first_name`, `middle_name`, `email`, `password_hash`, `course_id`, `year_level`, `gpa`, `contact_no`, `address`) VALUES
(1, '2021-00001', 'Reyes', 'Maria', 'Santos', 'maria.reyes@student.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 3, 3.85, '09171234501', 'Quezon City, Metro Manila'),
(2, '2021-00002', 'Cruz', 'Juan', 'Dela', 'juan.cruz@student.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 2, 3.10, '09171234502', 'Caloocan City, Metro Manila'),
(3, '2022-00003', 'Garcia', 'Ana', 'Lopez', 'ana.garcia@student.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 1, 3.60, '09171234503', 'Marikina City, Metro Manila'),
(4, '2020-00004', 'Lim', 'Carlos', 'Tan', 'carlos.lim@student.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 4, 4, 3.75, '09171234504', 'Pasig City, Metro Manila'),
(5, '2023-00005', 'Villanueva', 'Sofia', 'Mendoza', 'sofia.villanueva@student.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 1, 2.90, '09171234505', 'Taguig City, Metro Manila'),
(6, '2021-00006', 'Santos', 'Miguel', 'Rivera', 'miguel.santos@student.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 3, 3.40, '09171234506', 'Mandaluyong City, Metro Manila'),
(7, '2022-00007', 'Flores', 'Isabelle', 'Castillo', 'isabelle.flores@student.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 2, 3.95, '09171234507', 'San Juan City, Metro Manila'),
(8, '2020-00008', 'Ramos', 'Jerome', 'Aquino', 'jerome.ramos@student.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 4, 4, 3.55, '09171234508', 'Muntinlupa City, Metro Manila'),
(9, '2023-00009', 'Torres', 'Camille', 'Bautista', 'camille.torres@student.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 1, 3.20, '09171234509', 'Paranaque City, Metro Manila'),
(10, '2021-00010', 'Navarro', 'Patrick', 'Gonzales', 'patrick.navarro@student.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 3, 3.65, '09171234510', 'Las Pinas City, Metro Manila'),
(13, '2929019476', 'Hermosoria', 'juls', 'ewan', 'hermoJuls@gmail.com', '$2y$10$bwMGDPqIfaJxHAqucrXRHehxesgmxD3eqhTSrSpzvATpSHa.H3RXW', 3, 4, 2.00, '09104811470', 'S. Lopez St.'),
(14, '5374927433', 'lololololo', 'testing', 'heheaasd', 'LaylaT@gmail.com', '$2y$10$5.MdQN4NwaIuefeyj2pnbeMFjfhCGEO1hhxpf9BXnX18gDk9Z07/m', 3, 2, 2.00, '09835674842', 'ayoko, na, saEarth'),
(15, '2024-20001', 'Alvarez', 'Kevin', 'Santos', 'kevin.alvarez@student.edu', 'hash', 1, 1, 3.10, '09170000101', 'Quezon City'),
(16, '2024-20002', 'Bautista', 'Lara', 'Reyes', 'lara.bautista@student.edu', 'hash', 2, 2, 3.40, '09170000102', 'Manila'),
(17, '2024-20003', 'Castillo', 'Marco', 'Lopez', 'marco.castillo@student.edu', 'hash', 3, 3, 3.00, '09170000103', 'Pasig'),
(18, '2024-20004', 'Domingo', 'Nina', 'Cruz', 'nina.domingo@student.edu', 'hash', 4, 1, 3.60, '09170000104', 'Taguig'),
(19, '2024-20005', 'Espino', 'Ralph', 'Garcia', 'ralph.espino@student.edu', 'hash', 5, 2, 2.90, '09170000105', 'Makati'),
(20, '2024-20006', 'Fernandez', 'Ivy', 'Torres', 'ivy.fernandez@student.edu', 'hash', 6, 3, 3.20, '09170000106', 'Pasay'),
(21, '2024-20007', 'Gutierrez', 'Paul', 'Rivera', 'paul.gutierrez@student.edu', 'hash', 7, 4, 3.50, '09170000107', 'Marikina'),
(22, '2024-20008', 'Hernandez', 'Kate', 'Flores', 'kate.hernandez@student.edu', 'hash', 8, 2, 3.00, '09170000108', 'Mandaluyong'),
(23, '2024-20009', 'Ignacio', 'Leo', 'Ramos', 'leo.ignacio@student.edu', 'hash', 9, 3, 3.70, '09170000109', 'Caloocan'),
(24, '2024-20010', 'Jimenez', 'Rose', 'Diaz', 'rose.jimenez@student.edu', 'hash', 10, 1, 3.10, '09170000110', 'Paranaque'),
(25, '2024-20011', 'Luna', 'Mark', 'Perez', 'mark.luna@student.edu', 'hash', 11, 2, 3.20, '09170000111', 'Navotas'),
(26, '2024-20012', 'Mendoza', 'Ella', 'Castro', 'ella.mendoza@student.edu', 'hash', 12, 3, 3.30, '09170000112', 'Malabon'),
(27, '2024-20013', 'Navarro', 'Kyle', 'Tan', 'kyle.navarro@student.edu', 'hash', 13, 4, 3.40, '09170000113', 'San Juan'),
(28, '2024-20014', 'Ortega', 'Anne', 'Lim', 'anne.ortega@student.edu', 'hash', 14, 1, 3.00, '09170000114', 'Las Pinas'),
(29, '2024-20015', 'Padilla', 'Sean', 'Yu', 'sean.padilla@student.edu', 'hash', 15, 2, 3.50, '09170000115', 'Valenzuela'),
(30, '2024-20016', 'Quintos', 'Mia', 'Sy', 'mia.quintos@student.edu', 'hash', 16, 3, 3.20, '09170000116', 'Taguig'),
(31, '2024-20017', 'Ramos', 'Jake', 'Go', 'jake.ramos@student.edu', 'hash', 17, 4, 3.60, '09170000117', 'Pasig'),
(32, '2024-20018', 'Salazar', 'Dana', 'Chua', 'dana.salazar@student.edu', 'hash', 18, 2, 3.10, '09170000118', 'Manila'),
(33, '2024-20019', 'Torres', 'Ivan', 'Dy', 'ivan.torres@student.edu', 'hash', 19, 3, 3.40, '09170000119', 'Quezon City'),
(34, '2024-20020', 'Uy', 'Clara', 'Tan', 'clara.uy@student.edu', 'hash', 20, 1, 3.30, '09170000120', 'Makati'),
(35, '4765098231', 'lopez', 'Sero', 'Mariano', 'Mariano@gmail.com', '$2y$10$b/XJYi8uDmc2U7/TNO33zen5u8GTfxWVswBZBG2zH1FqOR1vzEcAC', 9, 4, 1.00, '09107866453', 'Earth, PH'),
(36, '2025898971', 'Co', 'Vid', 'Haha', 'CoVid@email.com', '$2y$10$wsjaROnwLeTno2bhPfVLu.5xpXdawCOFFMtRorGywc5CLPy/33IGi', 17, 2, 1.00, '09672853214', 'sa mundong ginagalawan'),
(37, '2024106157', 'Fernando', 'Jana Bianca', 'Castillo', 'fernandojanabianca@gmail.com', '$2y$10$dhm.zGqaXKKQL0tnVA9/geala854ZyV.9M3A/R.hfZKHI/4HSPDbC', 2, 2, 1.00, '09156120369', 'none none'),
(38, '2025009164', 'test', 'test ko to', 'mic test', 'mictest@gmail.com', '$2y$10$e3okjeVuQZNUbyUsPCSFeefLcylPXeDMQAXhusnpfeXxPlQwSApoK', 14, 2, 2.00, '09675342123', 'sa earth'),
(39, '1234567890', 'mamai', 'mama', 'mic test', 'mamao@gmail.com', '$2y$10$f8qlEuzU8wIOAMJJDJAQ7.IrJK5hPdEHrXQ0Qlkq46TeDEJ0BOGjO', 1, 2, 2.00, '092642849', 'bulacan'),
(40, '0987654321', 'papamo', 'papa', '', 'papa@gmail.com', '$2y$10$uPz4VTiLq6RiTLTI0olp8.4jaRh0P0Gi21THGT9qs9K6DlrKFHnQm', 24, 3, 2.00, '098765', 'nilacan'),
(41, '202410915', 'Atienza', 'Krisha', 'gfghj', 'atienza@gmail.com', '$2y$10$iocyFkHRFxOFiZMhixhtiuRTWTxo51pMP4mM9agx.NvDxv9WSz.Ee', 13, 4, 1.00, '0976567', 'hgfghjk'),
(42, '123456789', 'Francisco', 'Aquier', '', 'aquir@gmail.com', '$2y$10$3Kfbi5.gf3L2fPaxHaq/uODnI4ZrYg4pHoTmG2HVIwbNoj8CLpRRK', 20, 3, 2.00, '095561752', 'bulacan');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `admin_sessions`
--
ALTER TABLE `admin_sessions`
  ADD PRIMARY KEY (`session_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`application_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `scholarship_id` (`scholarship_id`),
  ADD KEY `evaluated_by` (`evaluated_by`);

--
-- Indexes for table `application_tracking`
--
ALTER TABLE `application_tracking`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `application_id` (`application_id`),
  ADD KEY `changed_by` (`updated_by`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD UNIQUE KEY `uq_course_code` (`course_code`);

--
-- Indexes for table `scholarships`
--
ALTER TABLE `scholarships`
  ADD PRIMARY KEY (`scholarship_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD KEY `course_id` (`course_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `application_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `application_tracking`
--
ALTER TABLE `application_tracking`
  MODIFY `log_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `scholarships`
--
ALTER TABLE `scholarships`
  MODIFY `scholarship_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_sessions`
--
ALTER TABLE `admin_sessions`
  ADD CONSTRAINT `admin_sessions_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`admin_id`) ON DELETE CASCADE;

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `applications_ibfk_2` FOREIGN KEY (`scholarship_id`) REFERENCES `scholarships` (`scholarship_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `applications_ibfk_3` FOREIGN KEY (`evaluated_by`) REFERENCES `admins` (`admin_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `application_tracking`
--
ALTER TABLE `application_tracking`
  ADD CONSTRAINT `application_tracking_ibfk_1` FOREIGN KEY (`application_id`) REFERENCES `applications` (`application_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `application_tracking_ibfk_2` FOREIGN KEY (`updated_by`) REFERENCES `admins` (`admin_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
